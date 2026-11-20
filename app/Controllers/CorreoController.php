<?php
namespace Vitrina\Controllers;

use Throwable;
use Vitrina\Core\Config;
use Vitrina\Core\Controlador;
use Vitrina\Core\Respuesta;
use Vitrina\Models\Ajuste;
use Vitrina\Models\Meta;
use Vitrina\Models\Usuario;
use Vitrina\Services\Cifrado;
use Vitrina\Services\Correo;

/* Ajustes del correo de los avisos y el correo de cada miembro. */
final class CorreoController extends Controlador
{
    public function ajustes()
    {
        $this->auth->requerirAdmin();
        $c = (new Correo($this->db))->config();
        $estado = json_decode((string) (new Ajuste($this->db))->get('correo_estado'), true);
        Respuesta::json(['modo' => $c['modo'], 'host' => $c['host'], 'puerto' => (int) $c['puerto'], 'seguridad' => $c['seguridad'], 'usuario' => $c['usuario'],
            'tieneClave' => $c['clave'] !== '', 'remitente' => $c['remitente'], 'nombre' => $c['nombre'], 'verificar' => (bool) $c['verificar'],
            'desdeConfig' => $c['desdeConfig'], 'activo' => Correo::activo($c), 'estado' => is_array($estado) ? $estado : null, 'cifrado' => Cifrado::disponible()]);
    }

    public function guardar()
    {
        $this->auth->requerirAdmin();
        if (is_array(Config::get('correo'))) {
            Respuesta::error('El correo está configurado en el archivo .env. Cámbialo ahí.', 409);
        }
        $m = $this->campo('modo');
        $modo = in_array($m, ['apagado', 'smtp', 'mail'], true) ? $m : 'apagado';
        $remitente = texto($this->campo('remitente', ''), 160);
        if ($modo !== 'apagado' && !correoValido($remitente)) {
            Respuesta::error('Escribe el correo que envía los avisos (por ejemplo avisos@tudominio.com).');
        }
        $host = texto($this->campo('host', ''), 160);
        if ($modo === 'smtp' && !preg_match('/^[A-Za-z0-9.\-]+$/', $host)) {
            Respuesta::error('Escribe el servidor de correo (por ejemplo mail.tudominio.com).');
        }
        $ajustes = new Ajuste($this->db);
        $previo = json_decode((string) $ajustes->get('correo'), true);
        $cifrada = is_array($previo) && !empty($previo['claveCifrada']) ? $previo['claveCifrada'] : '';
        $clave = $this->campo('clave');
        if (is_string($clave) && $clave !== '') {
            $cifrada = Cifrado::cifrar($clave);
            if ($cifrada === null) {
                Respuesta::error('Tu hosting no tiene la extensión openssl de PHP para guardar la contraseña cifrada. Actívala en cPanel o configura el correo en el archivo .env.', 409);
            }
        }
        $p = $this->campo('puerto');
        $s = $this->campo('seguridad');
        $cfg = [
            'modo' => $modo, 'host' => $host, 'puerto' => $p !== null && is_numeric($p) ? max(1, min(65535, (int) $p)) : 465,
            'seguridad' => in_array($s, ['ssl', 'tls', 'ninguna'], true) ? $s : 'ssl',
            'usuario' => texto($this->campo('usuario', ''), 160), 'claveCifrada' => $cifrada, 'remitente' => $remitente,
            'nombre' => Correo::limpiarCabecera(texto($this->campo('nombre', 'VDN Value'), 80)) ?: 'VDN Value',
            'verificar' => !isset($this->peticion->cuerpo['verificar']) || !empty($this->peticion->cuerpo['verificar']),
        ];
        $ajustes->set('correo', json_encode($cfg, JSON_UNESCAPED_UNICODE));
        (new Meta($this->db))->marcarCambio();
        Respuesta::json(['ok' => true, 'activo' => (new Correo($this->db))->estaActivo()]);
    }

    public function probar()
    {
        $u = $this->auth->requerirAdmin();
        $para = texto($this->campo('para', ''), 160);
        if (!correoValido($para)) {
            Respuesta::error('Escribe un correo válido para la prueba.');
        }
        try {
            $r = (new Correo($this->db))->enviar($para, 'Prueba de correo de la Vitrina', 'Hola ' . (new Usuario($this->db))->nombre($u['id']) . ",\n\nSi lees esto, los correos automáticos del panel funcionan.", '', '', 'VDN Value');
        } catch (Throwable $e) {
            Respuesta::error('No se pudo enviar: ' . $e->getMessage(), 502, 'correo_error');
        }
        if ($r === 'apagado') {
            Respuesta::error('Los correos están apagados. Elige SMTP o mail() y guarda primero.', 409, 'correo_apagado');
        }
        Respuesta::json(['ok' => true]);
    }

    public function miCorreo()
    {
        $u = $this->auth->requerirUsuario();
        $c = texto($this->campo('correo', ''), 160);
        if ($c !== '' && !correoValido($c)) {
            Respuesta::error('Ese correo no es válido.');
        }
        (new Usuario($this->db))->ponerCorreo($u['id'], $c === '' ? null : $c);
        (new Meta($this->db))->marcarCambio();
        Respuesta::json(['ok' => true]);
    }
}
