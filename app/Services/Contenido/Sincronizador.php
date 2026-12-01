<?php
namespace Vitrina\Services\Contenido;

use Vitrina\Models\Publicacion;

/*
 * Pone al día la base de datos con lo que hay en la carpeta del mes. Junta tres fuentes:
 *  1. El archivo de textos de cada cuenta (fecha, palabra, texto, hashtags, archivos de cada reel).
 *  2. Los vídeos de Reels/ que no figuran en ese archivo (por el código del nombre: «…-B9-…»).
 *  3. El calendario del mes (también lo que aún no tiene archivos: carruseles, historias, reels por grabar).
 * Una pieza se identifica por cuenta + formato + código (el carrusel C5 y el reel C5 son piezas distintas).
 * Lo que el equipo cambió en el panel (estado, notas, fecha elegida a mano) se conserva.
 */
final class Sincronizador
{
    const CODIGO = '/(?:^|[-_ ])([A-Z]{1,3}\d{1,3})(?:[-_ .]|$)/';

    private $almacen;
    private $textos;
    private $calendario;
    private $publicaciones;
    private $formatos;

    public function __construct(Almacen $almacen, LectorTextos $textos, LectorCalendario $calendario, Publicacion $publicaciones, array $formatos)
    {
        $this->almacen = $almacen;
        $this->textos = $textos;
        $this->calendario = $calendario;
        $this->publicaciones = $publicaciones;
        $this->formatos = $formatos;
    }

    public function sincronizar($mes, $usuario)
    {
        $resumen = ['nuevas' => 0, 'actualizadas' => 0, 'sinArchivo' => 0, 'cuentas' => [], 'avisos' => []];
        $cal = ['piezas' => [], 'avisos' => []];
        $archivoCal = $this->almacen->archivoCalendario($mes);
        if ($archivoCal) {
            $cal = $this->calendario->leer((string) file_get_contents($archivoCal), $mes);
            $resumen['avisos'] = array_map(function ($a) use ($archivoCal) { return basename($archivoCal) . ', ' . $a; }, $cal['avisos']);
        }
        $cuentas = $this->almacen->cuentasDelMes($mes);
        foreach ($cal['piezas'] as $c) {
            if (!in_array($c['cuenta'], $cuentas, true)) {
                $cuentas[] = $c['cuenta'];
            }
        }
        foreach ($cuentas as $cuenta) {
            $piezas = $this->piezasDeCuenta($mes, $cuenta, array_filter($cal['piezas'], function ($c) use ($cuenta) { return $c['cuenta'] === $cuenta; }));
            foreach ($piezas as $p) {
                if ($this->llevaVideo($p['formato']) && !$p['video']) {
                    $resumen['sinArchivo']++;
                }
                $r = $this->publicaciones->guardarSincronizada($mes, $cuenta, $p);
                $resumen[$r === 'nueva' ? 'nuevas' : 'actualizadas']++;
            }
            $resumen['cuentas'][$cuenta] = count($piezas);
        }
        return $resumen;
    }

    private function llevaVideo($formato)
    {
        return !empty($this->formatos[$formato]['video']);
    }

    private function piezasDeCuenta($mes, $cuenta, array $delCalendario)
    {
        $videos = $this->almacen->listar($mes, $cuenta, 'Reels', ['mp4', 'mov', 'webm']);
        $portadas = $this->almacen->listar($mes, $cuenta, 'Portadas', ['jpg', 'jpeg', 'png', 'webp']);
        $piezas = [];

        // 1. Archivo de textos: son reels.
        $txt = $this->almacen->archivoTextos($mes, $cuenta);
        if ($txt) {
            foreach ($this->textos->leer((string) file_get_contents($txt), $mes) as $p) {
                $p['formato'] = 'reel';
                $piezas['reel|' . $p['pieza']] = $p;
            }
        }
        // 2. Vídeos sueltos de Reels/ con un código que no está en el archivo de textos.
        foreach ($videos as $video) {
            $codigo = self::codigo($video);
            if ($codigo !== null && !isset($piezas['reel|' . $codigo])) {
                $piezas['reel|' . $codigo] = ['pieza' => $codigo, 'formato' => 'reel', 'fecha' => null, 'palabra' => null, 'video' => null, 'portada' => null, 'titular' => null, 'texto' => '', 'hashtags' => ''];
            }
        }
        // 3. Calendario: completa lo anterior (fecha, titular, palabra) y agrega lo que aún no tiene archivos.
        foreach ($delCalendario as $c) {
            $k = $c['formato'] . '|' . $c['pieza'];
            if (!isset($piezas[$k])) {
                $piezas[$k] = ['pieza' => $c['pieza'], 'formato' => $c['formato'], 'fecha' => null, 'palabra' => null, 'video' => null, 'portada' => null, 'titular' => null, 'texto' => '', 'hashtags' => ''];
            }
            $p = &$piezas[$k];
            $p['fecha'] = $p['fecha'] ?: $c['fecha'];
            $p['palabra'] = $p['palabra'] ?: $c['palabra'];
            $p['titular'] = $c['titular'] ?: $p['titular'];
            $p['estadoInicial'] = $c['estado'];
            $p['notasIniciales'] = $c['notas'];
            unset($p);
        }

        // Archivos: solo se guarda una ruta si el archivo existe; si el nombre del texto no coincide, se busca por código.
        foreach ($piezas as $k => $p) {
            $video = $p['video'] && $this->almacen->existe($mes, $cuenta . '/' . $p['video']) ? $p['video'] : null;
            $portada = $p['portada'] && $this->almacen->existe($mes, $cuenta . '/' . $p['portada']) ? $p['portada'] : null;
            if ($this->llevaVideo($p['formato'])) {
                $video = $video ?: self::porCodigo($videos, $p['pieza']);
                $portada = $portada ?: self::porCodigo($portadas, $p['pieza']);
            }
            $piezas[$k]['video'] = $video;
            $piezas[$k]['portada'] = $portada;
            if (!isset($piezas[$k]['estadoInicial']) || $piezas[$k]['estadoInicial'] === null) {
                $piezas[$k]['estadoInicial'] = $this->llevaVideo($p['formato']) && $video ? 'listo' : 'pendiente';
            }
            $piezas[$k]['notasIniciales'] = isset($piezas[$k]['notasIniciales']) ? $piezas[$k]['notasIniciales'] : '';
        }
        return array_values($piezas);
    }

    private static function codigo($ruta)
    {
        return preg_match(self::CODIGO, basename($ruta), $m) ? $m[1] : null;
    }

    /* Primer archivo cuyo nombre lleva el código exacto (B1 no confunde con B10). */
    private static function porCodigo(array $rutas, $codigo)
    {
        foreach ($rutas as $r) {
            if (self::codigo($r) === $codigo) {
                return $r;
            }
        }
        return null;
    }
}
