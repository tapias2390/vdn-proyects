<?php
namespace Vitrina\Controllers;

use Vitrina\Core\Controlador;
use Vitrina\Core\Respuesta;
use Vitrina\Models\Mensaje;
use Vitrina\Models\Meta;
use Vitrina\Models\PortalSesion;
use Vitrina\Models\Usuario;
use Vitrina\Services\Avisos;

/* Conversación de cada proyecto con su cliente (lado del equipo). */
final class MensajeController extends Controlador
{
    public function listar()
    {
        $this->auth->requerirUsuario();
        $p = $this->proyectoOFallar($this->peticion->query('proyecto') !== null ? $this->peticion->query('proyecto') : '');
        Respuesta::json([
            'mensajes' => array_map([Mensaje::class, 'mapear'], (new Mensaje($this->db))->deProyecto($p['id'])),
            'visto' => (new PortalSesion($this->db))->ultimoVisto($p['cliente_id']),
        ]);
    }

    public function enviar()
    {
        $u = $this->auth->requerirUsuario();
        $p = $this->proyectoOFallar($this->campo('proyectoId', ''));
        if (empty($p['cliente_id'])) {
            Respuesta::error('Este proyecto no tiene cliente. Vincúlalo en Detalles.');
        }
        $cli = $this->clienteOFallar($p['cliente_id']);
        $txt = texto($this->campo('texto', ''), 4000);
        if ($txt === '') {
            Respuesta::error('Escribe el mensaje.');
        }
        $mensajes = new Mensaje($this->db);
        $id = nuevoId('x');
        $mensajes->crear([
            'id' => $id, 'proyecto_id' => $p['id'], 'cliente_id' => $cli['id'], 'autor_tipo' => 'equipo', 'autor' => $u['id'], 'tipo' => 'texto',
            'version_id' => null, 'version_n' => null, 'texto' => $txt, 'fecha' => ahora(), 'leido_equipo' => 1, 'leido_cliente' => 0,
        ]);
        $mensajes->marcarLeidosPorEquipo($p['id']);
        (new Meta($this->db))->marcarCambio();
        $quien = (new Usuario($this->db))->nombre($u['id']);
        $correo = (new Avisos($this->db))->cliente($cli, 'm_' . $p['id'], 10, 'Nuevo mensaje sobre ' . $p['nombre'], "Hola {nombre},\n\n" . $quien . ' te escribió sobre ' . $p['nombre'] . ":\n\n«" . $txt . "»", 'Responder en tu portal');
        Respuesta::json(['id' => $id, 'correo' => $correo]);
    }

    public function marcarLeidos()
    {
        $this->auth->requerirUsuario();
        $p = $this->proyectoOFallar($this->campo('proyectoId', ''));
        if ((new Mensaje($this->db))->marcarLeidosPorEquipo($p['id'], true)) {
            (new Meta($this->db))->marcarCambio();
        }
        Respuesta::json(['ok' => true]);
    }
}
