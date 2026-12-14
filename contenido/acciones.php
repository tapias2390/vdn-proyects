<?php
/*
 * Sección Contenido (módulo aparte): calendario de reels, carruseles e historias de cada mes.
 * Los archivos viven en datos/contenido/<AAAA-MM>/<Cuenta>/ y el estado de cada pieza en vt_publicaciones.
 *
 * api.php lo incluye para las acciones que empiezan por «contenido» (dos líneas, marcadas
 * con «Contenido» en api.php). Usa las funciones de api.php: requerirUsuario, responder,
 * fallo, texto, esFecha, ahora, marcarCambio.
 */
use Vitrina\Models\Publicacion;
use Vitrina\Services\Contenido\Almacen;
use Vitrina\Services\Contenido\LectorCalendario;
use Vitrina\Services\Contenido\LectorTextos;
use Vitrina\Services\Contenido\Sincronizador;
use Vitrina\Services\Contenido\Transmisor;

if (!defined('VT_DIR_DATOS') || !isset($db)) {
    http_response_code(404);
    exit;
}
foreach (['FechaCorta', 'Almacen', 'LectorTextos', 'LectorCalendario', 'Publicacion', 'Sincronizador', 'Transmisor'] as $clase) {
    require_once __DIR__ . '/lib/' . $clase . '.php';
}

function ctConfig()
{
    static $c = null;
    if ($c === null) {
        $c = require __DIR__ . '/config.php';
    }
    return $c;
}
/* [clave => [nombre, color…]] → [[id, nombre, color…], …] en el orden de la configuración. */
function ctLista(array $mapa)
{
    $out = [];
    foreach ($mapa as $id => $d) {
        $out[] = array_merge(['id' => $id], $d);
    }
    return $out;
}
function ctMes($valor)
{
    $mes = is_string($valor) ? $valor : '';
    if (!Almacen::mesValido($mes)) {
        fallo('Mes no válido. Usa el formato AAAA-MM.');
    }
    return $mes;
}
function ctCampo($E, $k, $def = null)
{
    return is_array($E) && array_key_exists($k, $E) ? $E[$k] : $def;
}
/* Los archivos se piden desde <video>/<img>/<a>, que no envían la cabecera X-Vitrina:
   se exige que la petición venga de este mismo sitio. */
function ctMismoOrigen()
{
    $sitio = isset($_SERVER['HTTP_SEC_FETCH_SITE']) ? strtolower((string) $_SERVER['HTTP_SEC_FETCH_SITE']) : '';
    if ($sitio !== '' && $sitio !== 'same-origin' && $sitio !== 'none') {
        return false;
    }
    if (!isset($_SERVER['HTTP_ORIGIN'])) {
        return true;
    }
    $o = parse_url((string) $_SERVER['HTTP_ORIGIN']);
    if (!is_array($o) || empty($o['host'])) {
        return false;
    }
    $origen = preg_replace('/:(80|443)$/', '', strtolower($o['host']) . (isset($o['port']) ? ':' . $o['port'] : ''));
    $host = preg_replace('/:(80|443)$/', '', strtolower(isset($_SERVER['HTTP_HOST']) ? (string) $_SERVER['HTTP_HOST'] : ''));
    return $origen === $host;
}
/* La tabla existe en el panel anterior; en una instalación nueva se crea aquí. */
function ctAsegurarTabla($db)
{
    $db->exec("CREATE TABLE IF NOT EXISTS vt_publicaciones (
        id VARCHAR(40) NOT NULL PRIMARY KEY, mes VARCHAR(7) NOT NULL, cuenta VARCHAR(60) NOT NULL, pieza VARCHAR(20) NOT NULL,
        formato VARCHAR(12) NOT NULL DEFAULT 'reel', fecha VARCHAR(10) NULL, fecha_manual TINYINT NOT NULL DEFAULT 0,
        palabra VARCHAR(20) NULL, titular VARCHAR(200) NULL, texto TEXT NULL, hashtags VARCHAR(400) NULL,
        video VARCHAR(300) NULL, portada VARCHAR(300) NULL, origen VARCHAR(10) NOT NULL DEFAULT 'carpeta',
        estado VARCHAR(12) NOT NULL DEFAULT 'listo', publicado_en BIGINT NULL, publicado_por VARCHAR(40) NULL,
        notas TEXT NULL, creado BIGINT NOT NULL, actualizado BIGINT NOT NULL,
        UNIQUE KEY vt_publicaciones_pieza (mes, cuenta, formato, pieza), KEY vt_publicaciones_fecha (mes, fecha)
    ) DEFAULT CHARSET=utf8mb4");
}

$ctPost = ['contenidoSincronizar', 'contenidoActualizar', 'contenidoCrear', 'contenidoBorrar'];
if (in_array($accion, $ctPost, true) && $metodo !== 'POST') {
    fallo('Método no permitido.', 405);
}

try {
    $cfg = ctConfig();
    $almacen = new Almacen($cfg);
    $publicaciones = new Publicacion($db);

    switch ($accion) {
        case 'contenido':
            requerirUsuario($db);
            ctAsegurarTabla($db);
            $meses = $almacen->meses();
            $pedido = isset($_GET['mes']) ? (string) $_GET['mes'] : '';
            $mes = Almacen::mesValido($pedido) ? $pedido : (in_array(date('Y-m'), $meses, true) ? date('Y-m') : ($meses ? $meses[0] : date('Y-m')));
            $lista = array_map(function ($p) use ($almacen, $mes) {
                $p['videoOk'] = $p['video'] ? $almacen->existe($mes, $p['cuenta'] . '/' . $p['video']) : false;
                $p['portadaOk'] = $p['portada'] ? $almacen->existe($mes, $p['cuenta'] . '/' . $p['portada']) : false;
                return $p;
            }, $publicaciones->listar($mes));
            $cuentas = [];
            foreach ($cfg['cuentas'] as $carpeta => $c) {
                $cuentas[] = ['id' => $carpeta, 'nombre' => $c['nombre'], 'usuario' => $c['usuario'], 'publicaDesde' => isset($c['publica_desde']) ? $c['publica_desde'] : $c['usuario'],
                    'horaEs' => $c['hora_es'], 'horaCo' => $c['hora_co'], 'colaborador' => $c['colaborador'], 'color' => $c['color']];
            }
            responder([
                'meses' => $meses,
                'mes' => $mes,
                'carpeta' => in_array($mes, $meses, true),
                'cuentasEnCarpeta' => $almacen->cuentasDelMes($mes),
                'cuentas' => $cuentas,
                'formatos' => ctLista($cfg['formatos']),
                'estados' => ctLista($cfg['estados']),
                'publicaciones' => $lista,
                'documentos' => $almacen->documentos($mes),
            ]);

        case 'contenidoSincronizar':
            $u = requerirUsuario($db);
            ctAsegurarTabla($db);
            $mes = ctMes(ctCampo($E, 'mes'));
            if (!in_array($mes, $almacen->meses(), true)) {
                fallo('No existe la carpeta datos/contenido/' . $mes . '. Sube ahí los archivos del mes.', 404);
            }
            $resumen = (new Sincronizador($almacen, new LectorTextos(), new LectorCalendario($cfg), $publicaciones, $cfg['formatos']))->sincronizar($mes, $u['id']);
            marcarCambio($db);
            responder(['ok' => true, 'resumen' => $resumen]);

        /* Cambia estado, fecha, notas o textos de una pieza. */
        case 'contenidoActualizar':
            $u = requerirUsuario($db);
            $p = $publicaciones->buscar((string) ctCampo($E, 'id', ''));
            if (!$p) {
                fallo('Esa pieza ya no existe.', 404);
            }
            $c = is_array(ctCampo($E, 'campos')) ? $E['campos'] : [];
            $vals = [];
            if (array_key_exists('estado', $c)) {
                if (!is_string($c['estado']) || !array_key_exists($c['estado'], $cfg['estados'])) {
                    fallo('Estado no válido.');
                }
                $vals['estado'] = $c['estado'];
                $vals['publicado_en'] = $c['estado'] === 'publicado' ? ahora() : null;
                $vals['publicado_por'] = $c['estado'] === 'publicado' ? $u['id'] : null;
            }
            if (array_key_exists('fecha', $c)) {
                if ($c['fecha'] !== null && $c['fecha'] !== '' && !esFecha($c['fecha'])) {
                    fallo('Fecha no válida.');
                }
                $vals['fecha'] = esFecha($c['fecha']) ? $c['fecha'] : null;
                $vals['fecha_manual'] = 1;
            }
            if (array_key_exists('formato', $c)) {
                if (!is_string($c['formato']) || !array_key_exists($c['formato'], $cfg['formatos'])) {
                    fallo('Formato no válido.');
                }
                if ($c['formato'] !== $p['formato'] && $publicaciones->existePieza($p['mes'], $p['cuenta'], $c['formato'], $p['pieza'])) {
                    fallo('Ya existe ' . $p['pieza'] . ' con ese formato en la misma cuenta.', 409);
                }
                $vals['formato'] = $c['formato'];
            }
            foreach (['palabra' => 20, 'titular' => 200, 'hashtags' => 400, 'texto' => 4000, 'notas' => 2000] as $campo => $max) {
                if (array_key_exists($campo, $c)) {
                    $v = texto($c[$campo], $max);
                    $vals[$campo] = $campo === 'palabra' ? ($v === '' ? null : strtoupper($v)) : $v;
                }
            }
            $publicaciones->actualizar($p['id'], $vals);
            marcarCambio($db);
            responder(['ok' => true, 'publicacion' => Publicacion::mapear($publicaciones->buscar($p['id']))]);

        /* Pieza que aún no tiene archivos (carrusel, historia, reel por grabar). */
        case 'contenidoCrear':
            requerirUsuario($db);
            ctAsegurarTabla($db);
            $mes = ctMes(ctCampo($E, 'mes'));
            $cuenta = (string) ctCampo($E, 'cuenta', '');
            if (!array_key_exists($cuenta, $cfg['cuentas'])) {
                fallo('Cuenta no válida.');
            }
            $pieza = strtoupper(texto(ctCampo($E, 'pieza', ''), 20));
            if (!preg_match('/^[A-Z0-9][A-Z0-9 ._-]{0,19}$/', $pieza)) {
                fallo('Escribe el código de la pieza, por ejemplo K2 o C1.');
            }
            $f = ctCampo($E, 'formato');
            $formato = is_string($f) && array_key_exists($f, $cfg['formatos']) ? $f : 'carrusel';
            $es = ctCampo($E, 'estado');
            $estado = is_string($es) && array_key_exists($es, $cfg['estados']) ? $es : 'pendiente';
            if ($publicaciones->existePieza($mes, $cuenta, $formato, $pieza)) {
                fallo('Ya existe ' . $pieza . ' (' . $cfg['formatos'][$formato]['nombre'] . ') en esa cuenta este mes.', 409);
            }
            $fecha = esFecha(ctCampo($E, 'fecha')) ? $E['fecha'] : null;
            $palabra = texto(ctCampo($E, 'palabra', ''), 20);
            $id = $publicaciones->crearManual([
                'mes' => $mes, 'cuenta' => $cuenta, 'pieza' => $pieza, 'formato' => $formato, 'fecha' => $fecha,
                'palabra' => $palabra === '' ? null : strtoupper($palabra), 'titular' => texto(ctCampo($E, 'titular', ''), 200),
                'texto' => texto(ctCampo($E, 'texto', ''), 4000), 'hashtags' => texto(ctCampo($E, 'hashtags', ''), 400),
                'estado' => $estado, 'notas' => texto(ctCampo($E, 'notas', ''), 2000),
            ]);
            marcarCambio($db);
            responder(['ok' => true, 'id' => $id]);

        case 'contenidoBorrar':
            requerirUsuario($db);
            $p = $publicaciones->buscar((string) ctCampo($E, 'id', ''));
            if (!$p) {
                responder(['ok' => true]);
            }
            if ($p['origen'] !== 'manual') {
                fallo('Esta pieza viene de la carpeta del mes. Para quitarla, bórrala de la carpeta y vuelve a sincronizar.', 409);
            }
            $publicaciones->borrar($p['id']);
            marcarCambio($db);
            responder(['ok' => true]);

        /* Ver o descargar un archivo del mes (vídeo, portada, PDF). */
        case 'contenidoArchivo':
            if (!ctMismoOrigen()) {
                fallo('Solicitud no válida.', 403);
            }
            requerirUsuario($db);
            $ruta = $almacen->rutaSegura(isset($_GET['mes']) ? (string) $_GET['mes'] : '', isset($_GET['ruta']) ? (string) $_GET['ruta'] : '');
            if ($ruta === null) {
                fallo('No se encontró el archivo.', 404);
            }
            (new Transmisor())->enviar($ruta, isset($_GET['descargar']) && (string) $_GET['descargar'] === '1');
            exit;

        default:
            fallo('Acción desconocida.', 404);
    }
} catch (Throwable $e) {
    error_log('Vitrina, contenido: ' . $e->getMessage());
    fallo('No se pudo completar la acción de Contenido.', 500);
}
