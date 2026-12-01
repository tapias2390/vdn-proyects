<?php
namespace Vitrina\Controllers;

use Vitrina\Core\Controlador;
use Vitrina\Core\Respuesta;
use Vitrina\Models\Meta;
use Vitrina\Models\Publicacion;
use Vitrina\Services\Contenido\Almacen;
use Vitrina\Services\Contenido\LectorCalendario;
use Vitrina\Services\Contenido\LectorTextos;
use Vitrina\Services\Contenido\Sincronizador;
use Vitrina\Services\Contenido\Transmisor;

/*
 * Sección Contenido: calendario de reels, carruseles e historias de cada mes.
 * Los archivos viven en datos/contenido/<AAAA-MM>/<Cuenta>/ y el estado de cada pieza en vt_publicaciones.
 */
final class ContenidoController extends Controlador
{
    private static $config = null;

    private function config()
    {
        if (self::$config === null) {
            self::$config = require VT_RAIZ . '/config/contenido.php';
        }
        return self::$config;
    }

    /* [clave => [nombre, color…]] → [[id, nombre, color…], …] en el orden de la configuración. */
    private static function lista(array $mapa)
    {
        $out = [];
        foreach ($mapa as $id => $d) {
            $out[] = array_merge(['id' => $id], $d);
        }
        return $out;
    }

    private function almacen()
    {
        return new Almacen($this->config());
    }

    private function mesPedido($valor)
    {
        $mes = is_string($valor) ? $valor : '';
        if (!Almacen::mesValido($mes)) {
            Respuesta::error('Mes no válido. Usa el formato AAAA-MM.');
        }
        return $mes;
    }

    public function listar()
    {
        $this->auth->requerirUsuario();
        $almacen = $this->almacen();
        $meses = $almacen->meses();
        $pedido = $this->peticion->query('mes');
        $mes = Almacen::mesValido($pedido) ? $pedido : (in_array(date('Y-m'), $meses, true) ? date('Y-m') : ($meses ? $meses[0] : date('Y-m')));
        $publicaciones = array_map(function ($p) use ($almacen, $mes) {
            $p['videoOk'] = $p['video'] ? $almacen->existe($mes, $p['cuenta'] . '/' . $p['video']) : false;
            $p['portadaOk'] = $p['portada'] ? $almacen->existe($mes, $p['cuenta'] . '/' . $p['portada']) : false;
            return $p;
        }, (new Publicacion($this->db))->listar($mes));
        $cuentas = [];
        foreach ($this->config()['cuentas'] as $carpeta => $c) {
            $cuentas[] = ['id' => $carpeta, 'nombre' => $c['nombre'], 'usuario' => $c['usuario'], 'publicaDesde' => isset($c['publica_desde']) ? $c['publica_desde'] : $c['usuario'], 'horaEs' => $c['hora_es'], 'horaCo' => $c['hora_co'], 'colaborador' => $c['colaborador'], 'color' => $c['color']];
        }
        Respuesta::json([
            'meses' => $meses,
            'mes' => $mes,
            'carpeta' => in_array($mes, $meses, true),
            'cuentasEnCarpeta' => $almacen->cuentasDelMes($mes),
            'cuentas' => $cuentas,
            'formatos' => self::lista($this->config()['formatos']),
            'estados' => self::lista($this->config()['estados']),
            'publicaciones' => $publicaciones,
            'documentos' => $almacen->documentos($mes),
        ]);
    }

    public function sincronizar()
    {
        $u = $this->auth->requerirUsuario();
        $mes = $this->mesPedido($this->campo('mes'));
        $almacen = $this->almacen();
        if (!in_array($mes, $almacen->meses(), true)) {
            Respuesta::error('No existe la carpeta datos/contenido/' . $mes . '. Sube ahí los archivos del mes.', 404);
        }
        $resumen = (new Sincronizador($almacen, new LectorTextos(), new LectorCalendario($this->config()), new Publicacion($this->db), $this->config()['formatos']))->sincronizar($mes, $u['id']);
        (new Meta($this->db))->marcarCambio();
        Respuesta::json(['ok' => true, 'resumen' => $resumen]);
    }

    /* Cambia estado, fecha, notas o textos de una pieza. */
    public function actualizar()
    {
        $u = $this->auth->requerirUsuario();
        $publicaciones = new Publicacion($this->db);
        $p = $publicaciones->buscar($this->campo('id', ''));
        if (!$p) {
            Respuesta::error('Esa pieza ya no existe.', 404);
        }
        $c = is_array($this->campo('campos')) ? $this->campo('campos') : [];
        $cfg = $this->config();
        $vals = [];
        if (array_key_exists('estado', $c)) {
            if (!is_string($c['estado']) || !array_key_exists($c['estado'], $cfg['estados'])) {
                Respuesta::error('Estado no válido.');
            }
            $vals['estado'] = $c['estado'];
            $vals['publicado_en'] = $c['estado'] === 'publicado' ? ahora() : null;
            $vals['publicado_por'] = $c['estado'] === 'publicado' ? $u['id'] : null;
        }
        if (array_key_exists('fecha', $c)) {
            if ($c['fecha'] !== null && $c['fecha'] !== '' && !esFecha($c['fecha'])) {
                Respuesta::error('Fecha no válida.');
            }
            $vals['fecha'] = esFecha($c['fecha']) ? $c['fecha'] : null;
            $vals['fecha_manual'] = 1;
        }
        if (array_key_exists('formato', $c)) {
            if (!is_string($c['formato']) || !array_key_exists($c['formato'], $cfg['formatos'])) {
                Respuesta::error('Formato no válido.');
            }
            if ($c['formato'] !== $p['formato'] && $publicaciones->existePieza($p['mes'], $p['cuenta'], $c['formato'], $p['pieza'])) {
                Respuesta::error('Ya existe ' . $p['pieza'] . ' con ese formato en la misma cuenta.', 409);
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
        (new Meta($this->db))->marcarCambio();
        Respuesta::json(['ok' => true, 'publicacion' => Publicacion::mapear($publicaciones->buscar($p['id']))]);
    }

    /* Pieza que aún no tiene archivos (carrusel, historia, reel por grabar). */
    public function crear()
    {
        $this->auth->requerirUsuario();
        $cfg = $this->config();
        $mes = $this->mesPedido($this->campo('mes'));
        $cuenta = (string) $this->campo('cuenta', '');
        if (!array_key_exists($cuenta, $cfg['cuentas'])) {
            Respuesta::error('Cuenta no válida.');
        }
        $pieza = strtoupper(texto($this->campo('pieza', ''), 20));
        if (!preg_match('/^[A-Z0-9][A-Z0-9 ._-]{0,19}$/', $pieza)) {
            Respuesta::error('Escribe el código de la pieza, por ejemplo K2 o C1.');
        }
        $publicaciones = new Publicacion($this->db);
        $formato = is_string($this->campo('formato')) && array_key_exists($this->campo('formato'), $cfg['formatos']) ? $this->campo('formato') : 'carrusel';
        $estado = is_string($this->campo('estado')) && array_key_exists($this->campo('estado'), $cfg['estados']) ? $this->campo('estado') : 'pendiente';
        if ($publicaciones->existePieza($mes, $cuenta, $formato, $pieza)) {
            Respuesta::error('Ya existe ' . $pieza . ' (' . $cfg['formatos'][$formato]['nombre'] . ') en esa cuenta este mes.', 409);
        }
        $fecha = esFecha($this->campo('fecha')) ? $this->campo('fecha') : null;
        $palabra = texto($this->campo('palabra', ''), 20);
        $id = $publicaciones->crearManual([
            'mes' => $mes, 'cuenta' => $cuenta, 'pieza' => $pieza, 'formato' => $formato, 'fecha' => $fecha,
            'palabra' => $palabra === '' ? null : strtoupper($palabra), 'titular' => texto($this->campo('titular', ''), 200),
            'texto' => texto($this->campo('texto', ''), 4000), 'hashtags' => texto($this->campo('hashtags', ''), 400),
            'estado' => $estado, 'notas' => texto($this->campo('notas', ''), 2000),
        ]);
        (new Meta($this->db))->marcarCambio();
        Respuesta::json(['ok' => true, 'id' => $id]);
    }

    public function borrar()
    {
        $this->auth->requerirUsuario();
        $publicaciones = new Publicacion($this->db);
        $p = $publicaciones->buscar($this->campo('id', ''));
        if (!$p) {
            Respuesta::json(['ok' => true]);
        }
        if ($p['origen'] !== 'manual') {
            Respuesta::error('Esta pieza viene de la carpeta del mes. Para quitarla, bórrala de la carpeta y vuelve a sincronizar.', 409);
        }
        $publicaciones->borrar($p['id']);
        (new Meta($this->db))->marcarCambio();
        Respuesta::json(['ok' => true]);
    }

    /*
     * Ver o descargar un archivo del mes (vídeo, portada, PDF).
     * Se pide desde <video>/<img>/<a>, que no pueden enviar la cabecera X-Vitrina:
     * por eso la ruta no la exige, pero sí sesión del equipo y petición del mismo sitio.
     */
    public function archivo()
    {
        $this->auth->requerirUsuario();
        $ruta = $this->almacen()->rutaSegura((string) $this->peticion->query('mes'), (string) $this->peticion->query('ruta'));
        if ($ruta === null) {
            Respuesta::error('No se encontró el archivo.', 404);
        }
        (new Transmisor())->enviar($ruta, (string) $this->peticion->query('descargar') === '1');
    }
}
