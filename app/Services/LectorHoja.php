<?php
namespace Vitrina\Services;

use RuntimeException;
use ZipArchive;

/*
 * Lee la primera hoja de un Excel (.xlsx) o un .csv y devuelve sus filas como listas de textos.
 * Sin librerías: un .xlsx es un .zip con XML dentro (ZipArchive + SimpleXML vienen con PHP).
 */
final class LectorHoja
{
    const MAX_FILAS = 20000;

    /** @return array<int, array<int, string>> */
    public static function leer($ruta, $nombre)
    {
        $ext = strtolower(pathinfo((string) $nombre, PATHINFO_EXTENSION));
        $inicio = (string) file_get_contents($ruta, false, null, 0, 4);
        if ($ext === 'xls' && substr($inicio, 0, 2) !== 'PK') {
            throw new RuntimeException('Ese Excel es del formato antiguo (.xls). Ábrelo y guárdalo como .xlsx o .csv.');
        }
        if (substr($inicio, 0, 2) === 'PK') {
            return self::xlsx($ruta);
        }
        return self::csv($ruta);
    }

    private static function xlsx($ruta)
    {
        if (!class_exists('ZipArchive')) {
            throw new RuntimeException('El servidor no puede abrir archivos .xlsx (falta la extensión zip de PHP). Guarda el Excel como .csv y vuelve a importarlo.');
        }
        $zip = new ZipArchive();
        if ($zip->open($ruta) !== true) {
            throw new RuntimeException('No se pudo abrir el Excel. Revisa que el archivo no esté dañado.');
        }
        try {
            $compartidos = [];
            $xml = $zip->getFromName('xl/sharedStrings.xml');
            if ($xml !== false) {
                $sx = self::xml($xml);
                foreach ($sx->si as $si) {
                    $compartidos[] = self::textoSi($si);
                }
            }
            $hoja = self::rutaPrimeraHoja($zip);
            $xml = $zip->getFromName($hoja);
            if ($xml === false) {
                throw new RuntimeException('El Excel no tiene hojas con datos.');
            }
            $sx = self::xml($xml);
            $filas = [];
            if (!isset($sx->sheetData)) {
                return [];
            }
            foreach ($sx->sheetData->row as $row) {
                $fila = [];
                foreach ($row->c as $c) {
                    $ref = (string) $c['r'];
                    $col = $ref !== '' ? self::indiceColumna($ref) : count($fila);
                    $t = (string) $c['t'];
                    if ($t === 's') {
                        $i = (int) $c->v;
                        $v = isset($compartidos[$i]) ? $compartidos[$i] : '';
                    } elseif ($t === 'inlineStr') {
                        $v = self::textoSi($c->is);
                    } elseif ($t === 'b') {
                        $v = (string) $c->v === '1' ? 'Sí' : 'No';
                    } else {
                        $v = self::numero((string) $c->v);
                    }
                    $fila[$col] = trim($v);
                }
                if ($fila) {
                    $max = max(array_keys($fila));
                    $llena = [];
                    for ($i = 0; $i <= $max; $i++) {
                        $llena[] = isset($fila[$i]) ? $fila[$i] : '';
                    }
                    $filas[] = $llena;
                }
                if (count($filas) >= self::MAX_FILAS) {
                    break;
                }
            }
            return $filas;
        } finally {
            $zip->close();
        }
    }

    private static function xml($texto)
    {
        $prev = libxml_use_internal_errors(true);
        $sx = simplexml_load_string($texto, 'SimpleXMLElement', LIBXML_NONET | LIBXML_COMPACT);
        libxml_use_internal_errors($prev);
        if ($sx === false) {
            throw new RuntimeException('El Excel tiene un formato que no se pudo leer.');
        }
        return $sx;
    }

    /* La primera hoja según workbook.xml (no siempre es sheet1.xml). */
    private static function rutaPrimeraHoja(ZipArchive $zip)
    {
        $wb = $zip->getFromName('xl/workbook.xml');
        $rels = $zip->getFromName('xl/_rels/workbook.xml.rels');
        if ($wb !== false && $rels !== false) {
            $w = self::xml($wb);
            $r = self::xml($rels);
            $hojas = $w->sheets ? $w->sheets->sheet : [];
            foreach ($hojas as $h) {
                $rid = (string) $h->attributes('http://schemas.openxmlformats.org/officeDocument/2006/relationships')['id'];
                foreach ($r->Relationship as $rel) {
                    if ((string) $rel['Id'] === $rid) {
                        $t = ltrim((string) $rel['Target'], '/');
                        return strpos($t, 'xl/') === 0 ? $t : 'xl/' . $t;
                    }
                }
                break;
            }
        }
        return 'xl/worksheets/sheet1.xml';
    }

    private static function textoSi($si)
    {
        if (isset($si->t)) {
            return (string) $si->t;
        }
        $s = '';
        foreach ($si->r as $r) {
            $s .= (string) $r->t;
        }
        return $s;
    }

    /* "AB12" → 27 */
    private static function indiceColumna($ref)
    {
        $letras = preg_replace('/[^A-Z]/', '', strtoupper($ref));
        $n = 0;
        for ($i = 0, $l = strlen($letras); $i < $l; $i++) {
            $n = $n * 26 + (ord($letras[$i]) - 64);
        }
        return max(0, $n - 1);
    }

    /* Los teléfonos llegan como números: 34612345678, o 3.4612345678E10. */
    private static function numero($v)
    {
        if ($v === '') {
            return '';
        }
        if (is_numeric($v) && stripos($v, 'e') !== false) {
            return sprintf('%.0f', (float) $v);
        }
        if (is_numeric($v) && strpos($v, '.') !== false && (float) $v == floor((float) $v)) {
            return sprintf('%.0f', (float) $v);
        }
        return $v;
    }

    private static function csv($ruta)
    {
        $txt = (string) file_get_contents($ruta);
        if (substr($txt, 0, 3) === "\xEF\xBB\xBF") {
            $txt = substr($txt, 3);
        } elseif (substr($txt, 0, 2) === "\xFF\xFE" && function_exists('mb_convert_encoding')) {
            $txt = mb_convert_encoding(substr($txt, 2), 'UTF-8', 'UTF-16LE');
        }
        if (function_exists('mb_check_encoding') && !mb_check_encoding($txt, 'UTF-8')) {
            $txt = function_exists('mb_convert_encoding') ? mb_convert_encoding($txt, 'UTF-8', 'Windows-1252') : utf8_encode($txt);
        }
        $lineas = preg_split('/\r\n|\r|\n/', $txt, 2);
        $primera = isset($lineas[0]) ? $lineas[0] : '';
        $sep = ',';
        $mejor = -1;
        foreach ([';', ',', "\t", '|'] as $s) {
            $n = substr_count($primera, $s);
            if ($n > $mejor) {
                $mejor = $n;
                $sep = $s;
            }
        }
        $fp = fopen('php://temp', 'r+');
        fwrite($fp, $txt);
        rewind($fp);
        $filas = [];
        while (($f = fgetcsv($fp, 0, $sep, '"', '\\')) !== false) {
            if ($f === [null]) {
                continue;
            }
            $filas[] = array_map(function ($x) { return trim((string) $x); }, $f);
            if (count($filas) >= self::MAX_FILAS) {
                break;
            }
        }
        fclose($fp);
        return $filas;
    }
}
