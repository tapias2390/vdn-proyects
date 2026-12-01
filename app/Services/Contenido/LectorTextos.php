<?php
namespace Vitrina\Services\Contenido;

/*
 * Lee el archivo «Textos-de-publicacion-*.txt» que acompaña a los reels:
 *
 *   ==================================
 *   B1 · mar 1 dic · Palabra clave: MARCA
 *   Vídeo: Reels/VDN-Brands-B1-El-logo-de-35.mp4
 *   Portada: Portadas/B1-portada.jpg  (titular: «Uno de los logos…»)
 *
 *   Texto del post:
 *   …
 *
 *   #branding #logo …
 *
 * No toca disco ni base de datos: recibe el texto y devuelve las piezas.
 */
final class LectorTextos
{
    /*
     * $mes (AAAA-MM) da el año: «lun 30 nov» en la carpeta 2026-12 es 2026-11-30
     * y «vie 1 ene» en la carpeta 2026-12 es 2027-01-01.
     */
    public function leer($contenido, $mes)
    {
        $contenido = str_replace(["\r\n", "\r"], "\n", (string) $contenido);
        if (strncmp($contenido, "\xEF\xBB\xBF", 3) === 0) {
            $contenido = substr($contenido, 3);
        }
        $piezas = [];
        foreach (preg_split('/^={10,}\s*$/m', $contenido) as $bloque) {
            $p = $this->bloque($bloque, $mes);
            if ($p) {
                $piezas[$p['pieza']] = $p;
            }
        }
        return array_values($piezas);
    }

    private function bloque($bloque, $mes)
    {
        $lineas = explode("\n", trim($bloque));
        if (!$lineas || !preg_match('/^([A-Z]{1,3}\d{1,3})\s*·\s*(.+)$/u', trim($lineas[0]), $m)) {
            return null;
        }
        $pieza = $m[1];
        $resto = $m[2];
        $palabra = null;
        if (preg_match('/Palabra clave:\s*([A-ZÁÉÍÓÚÑ]+)/u', $resto, $pm)) {
            $palabra = $pm[1];
        }
        $p = ['pieza' => $pieza, 'fecha' => FechaCorta::aIso($resto, $mes), 'palabra' => $palabra, 'video' => null, 'portada' => null, 'titular' => null, 'texto' => '', 'hashtags' => ''];
        $enTexto = false;
        $texto = [];
        foreach (array_slice($lineas, 1) as $l) {
            $t = trim($l);
            if (!$enTexto && preg_match('/^V[ií]deo:\s*(.+)$/u', $t, $x)) {
                $p['video'] = trim($x[1]);
            } elseif (!$enTexto && preg_match('/^Portada:\s*(\S+)(?:\s*\(titular:\s*«(.+)»\))?/u', $t, $x)) {
                $p['portada'] = trim($x[1]);
                $p['titular'] = isset($x[2]) ? trim($x[2]) : null;
            } elseif (preg_match('/^Texto del post:\s*$/u', $t)) {
                $enTexto = true;
            } elseif ($enTexto && $t !== '' && $t[0] === '#') {
                $p['hashtags'] = $t;
            } elseif ($enTexto) {
                $texto[] = $l;
            }
        }
        $p['texto'] = trim(implode("\n", $texto));
        return $p;
    }
}
