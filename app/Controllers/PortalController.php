<?php
namespace Vitrina\Controllers;

use Vitrina\Core\Controlador;
use Vitrina\Core\Respuesta;
use Vitrina\Models\Actividad;
use Vitrina\Models\Cliente;
use Vitrina\Models\Interaccion;
use Vitrina\Models\Mensaje;
use Vitrina\Models\Meta;
use Vitrina\Models\PortalEnlace;
use Vitrina\Models\PortalSesion;
use Vitrina\Models\Proyecto;
use Vitrina\Models\Usuario;
use Vitrina\Models\Version;
use Vitrina\Services\Avisos;
use Vitrina\Services\Limitador;
use Vitrina\Services\Portal;

/* Portal del cliente: lo que hace el cliente con su enlace privado. */
final class PortalController extends Controlador
{
    /** @var Portal */
    private $portal;

    public function __construct($db, $peticion)
    {
        parent::__construct($db, $peticion);
        $this->portal = new Portal($db);
    }

    private function proyectoDelCliente($id, $clienteId)
    {
        $p = (new Proyecto($this->db))->buscarDelCliente($id, $clienteId);
        if (!$p) {
            Respuesta::error('No se encontró ese proyecto.', 404);
        }
        return $p;
    }

    /* Cambia el enlace (#acceso=...) por una sesión con cookie HttpOnly. */
    public function entrar()
    {
        $tok = (string) $this->campo('token', '');
        $t = ahora();
        /* Límite por IP: frena a quien intente adivinar enlaces. */
        $ip = new Limitador('portal|' . (isset($_SERVER['REMOTE_ADDR']) ? $_SERVER['REMOTE_ADDR'] : ''));
        if ($ip->segundosBloqueado(30, 900) > 0) {
            Respuesta::error('Demasiados intentos desde esta conexión. Espera unos minutos.', 429);
        }
        $enlaces = new PortalEnlace($this->db);
        $fila = preg_match('/^[A-Za-z0-9_\-]{30,64}$/', $tok) ? $enlaces->buscarPorToken($tok) : false;
        if (!$fila || ($fila['expira'] !== null && (int) $fila['expira'] < $t)) {
            $ip->registrarFallo(900);
            usleep(300000);
            Respuesta::error('Este enlace no es válido o ya venció. Pide uno nuevo al equipo.', 403, 'enlace');
        }
        $ses = bin2hex(random_bytes(32));
        $exp = $t + Portal::DIAS * 86400000;
        if ($fila['expira'] !== null) {
            $exp = min($exp, max((int) $fila['expira'], $t + 86400000));
        }
        (new PortalSesion($this->db))->crear(hash('sha256', $ses), $fila['cliente_id'], $fila['token'], $t, $exp);
        $enlaces->registrarUso($fila['token'], $t);
        Portal::ponerCookie($ses, intdiv($exp, 1000));
        Respuesta::json(['ok' => true, 'cliente' => $fila['nombre'], 'contacto' => (string) $fila['contacto']]);
    }

    public function datos()
    {
        $pc = $this->portal->requerir();
        $v = (new Meta($this->db))->versionDatos();
        $pedida = $this->peticion->query('v');
        if ($pedida !== null && (string) $pedida === (string) $v) {
            Respuesta::json(['sinCambios' => true, 'v' => $v, 'ahora' => ahora()]);
        }
        $mensajes = new Mensaje($this->db);
        $usuarios = new Usuario($this->db);
        $proyectos = [];
        foreach ((new Proyecto($this->db))->listarDelCliente($pc['id']) as $r) {
            $p = Proyecto::mapear($r);
            $sinLeer = $mensajes->sinLeerCliente($r['id']);
            $a = $p['version'] ? $mensajes->aprobacion($r['id'], $p['version']['id']) : false;
            $proyectos[] = ['id' => $p['id'], 'nombre' => $p['nombre'], 'estado' => $p['estado'], 'entrega' => $p['entrega'], 'encargado' => $p['encargado'] ? $usuarios->nombre($p['encargado']) : null,
                'paginaInicio' => $p['paginaInicio'], 'version' => $p['version'] ? ['id' => $p['version']['id'], 'n' => $p['version']['n'], 'fecha' => $p['version']['fecha'], 'entrada' => $p['version']['entrada']] : null,
                'actualizado' => $p['actualizado'], 'sinLeer' => $sinLeer,
                'aprobacion' => $a ? ['tipo' => $a['tipo'], 'fecha' => (int) $a['fecha'], 'versionN' => entero($a['version_n'])] : null];
        }
        Respuesta::json(['v' => $v, 'ahora' => ahora(), 'cliente' => ['nombre' => $pc['nombre'], 'contacto' => (string) $pc['contacto'], 'empresa' => Avisos::firma($pc['empresa_vdn'])], 'proyectos' => $proyectos]);
    }

    public function mensajes()
    {
        $pc = $this->portal->requerir();
        $p = $this->proyectoDelCliente($this->peticion->query('proyecto') !== null ? $this->peticion->query('proyecto') : '', $pc['id']);
        $usuarios = new Usuario($this->db);
        $lista = array_map(function ($r) use ($usuarios) {
            return ['id' => $r['id'], 'mio' => $r['autor_tipo'] === 'cliente', 'autor' => $r['autor_tipo'] === 'equipo' ? $usuarios->nombre($r['autor']) : (string) $r['autor'], 'tipo' => $r['tipo'], 'versionN' => entero($r['version_n']), 'texto' => $r['texto'], 'fecha' => (int) $r['fecha']];
        }, (new Mensaje($this->db))->deProyecto($p['id']));
        Respuesta::json(['mensajes' => $lista]);
    }

    /* El cliente escribe, aprueba la versión o pide cambios. */
    public function enviar()
    {
        $pc = $this->portal->requerir();
        $p = $this->proyectoDelCliente($this->campo('proyectoId', ''), $pc['id']);
        $tipo = in_array($this->campo('tipo'), ['texto', 'aprobado', 'cambios'], true) ? $this->campo('tipo') : 'texto';
        $txt = texto($this->campo('texto', ''), 4000);
        $vid = null;
        $vn = null;
        if ($tipo !== 'texto') {
            if (empty($p['version_id'])) {
                Respuesta::error('Este proyecto todavía no tiene una versión para revisar.');
            }
            $pedida = $this->campo('versionId');
            $ver = (new Version($this->db))->buscarDeProyecto($pedida !== null ? (string) $pedida : $p['version_id'], $p['id']);
            if (!$ver) {
                Respuesta::error('Esa versión ya no está disponible. Recarga la página.', 409);
            }
            $vid = $ver['id'];
            $vn = (int) $ver['n'];
            if ($tipo === 'cambios' && $txt === '') {
                Respuesta::error('Cuéntanos qué cambios necesitas.');
            }
            if ($tipo === 'aprobado' && $txt === '') {
                $txt = 'Aprobé la versión v' . $vn . '.';
            }
        } elseif ($txt === '') {
            Respuesta::error('Escribe tu mensaje.');
        }
        $t = ahora();
        $autor = trim((string) $pc['contacto']) !== '' ? (string) $pc['contacto'] : $pc['nombre'];
        $mensajes = new Mensaje($this->db);
        $mensajes->crear([
            'id' => nuevoId('x'), 'proyecto_id' => $p['id'], 'cliente_id' => $pc['id'], 'autor_tipo' => 'cliente', 'autor' => texto($autor, 120), 'tipo' => $tipo,
            'version_id' => $vid, 'version_n' => $vn, 'texto' => $txt, 'fecha' => $t, 'leido_equipo' => 0, 'leido_cliente' => 1,
        ]);
        $mensajes->marcarLeidosPorCliente($p['id']);
        (new Cliente($this->db))->tocarContacto($pc['id'], $t);
        if ($tipo !== 'texto') {
            (new Interaccion($this->db))->registrar($pc['id'], 'portal', ($tipo === 'aprobado' ? 'Aprobó la versión v' . $vn . ' de «' . $p['nombre'] . '».' : 'Pidió cambios en la v' . $vn . ' de «' . $p['nombre'] . '»: ' . $txt), null, $t);
            (new Actividad($this->db))->registrar($p['id'], null, $tipo === 'aprobado' ? 'aprobado' : 'cambios', ['n' => $vn, 'detalle' => $tipo === 'cambios' ? $txt : '']);
        }
        $meta = new Meta($this->db);
        $meta->marcarCambio();
        $asunto = $tipo === 'aprobado' ? $pc['nombre'] . ' aprobó ' . $p['nombre'] . ' (v' . $vn . ')' : ($tipo === 'cambios' ? $pc['nombre'] . ' pidió cambios en ' . $p['nombre'] . ' (v' . $vn . ')' : $pc['nombre'] . ' escribió sobre ' . $p['nombre']);
        if ($tipo !== 'texto' || $meta->avisoPermitido('e_' . $p['id'], 10)) {
            (new Avisos($this->db))->equipo($p, $asunto, $autor . ' (' . $pc['nombre'] . ') escribió sobre ' . $p['nombre'] . ":\n\n«" . $txt . '»', urlPanel() . '#proyecto-' . $p['id'], correoValido((string) $pc['correo']) ? $pc['correo'] : null);
        }
        Respuesta::json(['ok' => true]);
    }

    public function leidos()
    {
        $pc = $this->portal->requerir();
        $p = $this->proyectoDelCliente($this->campo('proyectoId', ''), $pc['id']);
        if ((new Mensaje($this->db))->marcarLeidosPorCliente($p['id'], true)) {
            (new Meta($this->db))->marcarCambio();
        }
        Respuesta::json(['ok' => true]);
    }

    public function salir()
    {
        $tok = Portal::tokenCookie();
        if ($tok !== '') {
            (new PortalSesion($this->db))->borrar(hash('sha256', $tok));
        }
        Portal::ponerCookie('', 1);
        Respuesta::json(['ok' => true]);
    }
}
