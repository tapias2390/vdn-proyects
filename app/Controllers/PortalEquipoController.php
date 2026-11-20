<?php
namespace Vitrina\Controllers;

use Throwable;
use Vitrina\Core\Controlador;
use Vitrina\Core\Respuesta;
use Vitrina\Models\Cliente;
use Vitrina\Models\Interaccion;
use Vitrina\Models\Meta;
use Vitrina\Models\PortalEnlace;
use Vitrina\Models\Usuario;
use Vitrina\Services\Avisos;
use Vitrina\Services\Correo;

/* Portal del cliente, lado del equipo: enlaces, invitaciones y correos al cliente. */
final class PortalEquipoController extends Controlador
{
    public function crearEnlace()
    {
        $u = $this->auth->requerirUsuario();
        $cli = $this->clienteOFallar($this->campo('clienteId', ''));
        $d = $this->campo('dias');
        $dias = $d !== null && is_numeric($d) ? max(0, min(365, (int) $d)) : 0;
        $tok = (new PortalEnlace($this->db))->crear($cli['id'], $u['id'], $dias, 'manual');
        (new Interaccion($this->db))->registrar($cli['id'], 'sistema', 'Se creó un enlace al portal del cliente' . ($dias ? ' (vence en ' . $dias . ' días)' : '') . '.', $u['id']);
        (new Meta($this->db))->marcarCambio();
        Respuesta::json(['token' => $tok, 'url' => urlPanel() . '#acceso=' . $tok]);
    }

    public function revocar()
    {
        $u = $this->auth->requerirUsuario();
        $cli = $this->clienteOFallar($this->campo('clienteId', ''));
        $e = $this->campo('enlace');
        $uno = $e !== null && preg_match('/^[a-f0-9]{12}$/', (string) $e) ? (string) $e : null;
        $enlaces = new PortalEnlace($this->db);
        $toks = $enlaces->hashesDe($cli['id'], $uno);
        foreach ($toks as $tk) {
            $enlaces->revocar($tk);
        }
        if ($toks) {
            (new Interaccion($this->db))->registrar($cli['id'], 'sistema', $uno ? 'Se revocó un enlace al portal.' : 'Se revocaron todos los enlaces al portal.', $u['id']);
            (new Meta($this->db))->marcarCambio();
        }
        Respuesta::json(['ok' => true, 'revocados' => count($toks)]);
    }

    public function invitar()
    {
        $u = $this->auth->requerirUsuario();
        $cli = $this->clienteOFallar($this->campo('clienteId', ''));
        if (!correoValido((string) $cli['correo'])) {
            Respuesta::error('Este cliente no tiene un correo válido. Agrégalo en Editar cliente.');
        }
        $correo = new Correo($this->db);
        if (!$correo->estaActivo()) {
            Respuesta::error('Los correos automáticos están apagados. Un administrador puede activarlos en «Correo del panel».', 409, 'correo_apagado');
        }
        $enlaces = new PortalEnlace($this->db);
        $tok = $enlaces->crear($cli['id'], $u['id'], 30, 'invitacion');
        $firma = Avisos::firma($cli['empresa_vdn']);
        $usuarios = new Usuario($this->db);
        $yo = $usuarios->nombre($u['id']);
        $miCorreo = $usuarios->correoDe($u['id']);
        try {
            $correo->enviar($cli['correo'], 'Tu portal de proyectos con ' . $firma, 'Hola ' . primerNombre($cli) . ",\n\nPreparamos un espacio para que veas tus proyectos con " . $firma . ", nos dejes comentarios y apruebes cada versión.\n\nEl enlace es personal y vence en 30 días. Si vence, te mandamos otro.\n\n" . $yo . ' · ' . $firma, 'Entrar a mi portal', urlPanel() . '#acceso=' . $tok, $firma, $miCorreo ?: null);
        } catch (Throwable $e) {
            $enlaces->borrarPorToken($tok);
            Respuesta::error('No se pudo enviar el correo: ' . $e->getMessage(), 502, 'correo_error');
        }
        (new Interaccion($this->db))->registrar($cli['id'], 'correo', 'Invitación al portal enviada a ' . $cli['correo'] . '.', $u['id']);
        (new Cliente($this->db))->tocarContacto($cli['id'], ahora());
        (new Meta($this->db))->marcarCambio();
        Respuesta::json(['ok' => true]);
    }

    /* Correo libre al cliente desde el panel (con la cuenta configurada). */
    public function enviarCorreo()
    {
        $u = $this->auth->requerirUsuario();
        $cli = $this->clienteOFallar($this->campo('clienteId', ''));
        $asunto = texto($this->campo('asunto', ''), 200);
        $txt = texto($this->campo('texto', ''), 8000);
        if ($asunto === '' || $txt === '') {
            Respuesta::error('Escribe el asunto y el mensaje.');
        }
        if (!correoValido((string) $cli['correo'])) {
            Respuesta::error('Este cliente no tiene un correo válido.');
        }
        $correo = new Correo($this->db);
        if (!$correo->estaActivo()) {
            Respuesta::error('Los correos automáticos están apagados. Un administrador puede activarlos en «Correo del panel».', 409, 'correo_apagado');
        }
        $miCorreo = (new Usuario($this->db))->correoDe($u['id']);
        try {
            $correo->enviar($cli['correo'], $asunto, $txt, '', '', Avisos::firma($cli['empresa_vdn']), $miCorreo ?: null);
        } catch (Throwable $e) {
            Respuesta::error('No se pudo enviar el correo: ' . $e->getMessage(), 502, 'correo_error');
        }
        if ($this->campo('registrar')) {
            (new Interaccion($this->db))->registrar($cli['id'], 'correo', $asunto . "\n\n" . $txt, $u['id']);
            (new Cliente($this->db))->tocarContacto($cli['id'], ahora());
        }
        (new Meta($this->db))->marcarCambio();
        Respuesta::json(['ok' => true]);
    }
}
