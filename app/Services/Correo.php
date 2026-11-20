<?php
namespace Vitrina\Services;

use PDO;
use RuntimeException;
use Throwable;
use Vitrina\Core\Config;
use Vitrina\Models\Ajuste;

/*
 * Envío de correos: SMTP propio (sin librerías) o mail() de PHP.
 * La configuración sale del .env (MAIL_*) o, si no está, de la que guarda
 * un administrador en el panel (contraseña cifrada en vt_ajustes).
 */
final class Correo
{
    private $db;
    private $ajustes;

    public function __construct(PDO $db)
    {
        $this->db = $db;
        $this->ajustes = new Ajuste($db);
    }

    public function config()
    {
        $env = Config::get('correo');
        if (is_array($env)) {
            $c = $env;
            $c['desdeConfig'] = true;
        } else {
            $c = json_decode((string) $this->ajustes->get('correo'), true);
            if (!is_array($c)) {
                $c = [];
            }
            $c['clave'] = !empty($c['claveCifrada']) ? Cifrado::descifrar($c['claveCifrada']) : '';
            $c['desdeConfig'] = false;
        }
        return array_merge(['modo' => 'apagado', 'host' => '', 'puerto' => 465, 'seguridad' => 'ssl', 'usuario' => '', 'clave' => '', 'remitente' => '', 'nombre' => 'VDN Value', 'verificar' => true], $c);
    }

    public static function activo(array $c)
    {
        return in_array($c['modo'], ['smtp', 'mail'], true) && correoValido($c['remitente']) && ($c['modo'] !== 'smtp' || $c['host'] !== '');
    }

    public function estaActivo()
    {
        return self::activo($this->config());
    }

    public static function limpiarCabecera($s)
    {
        return trim(str_replace(["\r", "\n"], ' ', (string) $s));
    }

    private static function cabeceraUtf8($s)
    {
        return '=?UTF-8?B?' . base64_encode(self::limpiarCabecera($s)) . '?=';
    }

    private static function html($texto, $boton, $enlace, $firma)
    {
        $e = function ($s) { return htmlspecialchars((string) $s, ENT_QUOTES, 'UTF-8'); };
        $parrafos = '';
        foreach (preg_split('/\n{2,}/', trim($texto)) as $p) {
            $parrafos .= '<p style="margin:0 0 14px;font-size:15px;line-height:1.55;color:#262b33">' . nl2br($e($p)) . '</p>';
        }
        $btn = $enlace ? '<p style="margin:22px 0 8px"><a href="' . $e($enlace) . '" style="display:inline-block;background:#12151a;color:#ffffff;text-decoration:none;font-weight:600;font-size:15px;padding:12px 22px;border-radius:999px">' . $e($boton) . '</a></p><p style="margin:0 0 14px;font-size:12px;color:#646e7c;word-break:break-all">' . $e($enlace) . '</p>' : '';
        return '<!doctype html><html><body style="margin:0;background:#e8ebf0;padding:24px 12px;font-family:-apple-system,Segoe UI,Roboto,Helvetica,Arial,sans-serif">'
            . '<div style="max-width:560px;margin:0 auto;background:#ffffff;border-radius:22px;padding:28px 26px;border:1px solid #dee2e8">'
            . '<p style="margin:0 0 18px;font-weight:800;font-size:18px;letter-spacing:-.02em;color:#12151a">' . $e($firma) . '</p>'
            . $parrafos . $btn
            . '</div><p style="text-align:center;font-size:11px;color:#8a93a1;margin:14px 0 0">Enviado desde la Vitrina de proyectos de ' . $e($firma) . '.</p></body></html>';
    }

    private static function mime(array $c, $para, $asunto, $texto, $html, $responderA)
    {
        $limite = 'vt' . bin2hex(random_bytes(12));
        $dominio = substr(strrchr($c['remitente'], '@'), 1);
        $cab = [
            'Date: ' . date('r'),
            'From: ' . self::cabeceraUtf8($c['nombre'] !== '' ? $c['nombre'] : 'VDN Value') . ' <' . $c['remitente'] . '>',
            'To: <' . $para . '>',
            'Subject: ' . self::cabeceraUtf8($asunto),
            'Message-ID: <' . bin2hex(random_bytes(12)) . '@' . $dominio . '>',
            'MIME-Version: 1.0',
            'Content-Type: multipart/alternative; boundary="' . $limite . '"',
        ];
        if ($responderA && correoValido($responderA)) {
            $cab[] = 'Reply-To: <' . $responderA . '>';
        }
        $cuerpo = '--' . $limite . "\r\nContent-Type: text/plain; charset=UTF-8\r\nContent-Transfer-Encoding: base64\r\n\r\n" . chunk_split(base64_encode($texto))
            . '--' . $limite . "\r\nContent-Type: text/html; charset=UTF-8\r\nContent-Transfer-Encoding: base64\r\n\r\n" . chunk_split(base64_encode($html))
            . '--' . $limite . "--\r\n";
        return [$cab, $cuerpo];
    }

    private static function smtp(array $c, $para, array $cab, $cuerpo)
    {
        $host = $c['host'];
        $puerto = (int) $c['puerto'] ?: 465;
        $seg = in_array($c['seguridad'], ['ssl', 'tls', 'ninguna'], true) ? $c['seguridad'] : 'ssl';
        $verificar = !isset($c['verificar']) || $c['verificar'];
        $ctx = stream_context_create(['ssl' => ['verify_peer' => $verificar, 'verify_peer_name' => $verificar, 'allow_self_signed' => !$verificar, 'SNI_enabled' => true, 'peer_name' => $host]]);
        $fp = @stream_socket_client(($seg === 'ssl' ? 'ssl://' : 'tcp://') . $host . ':' . $puerto, $errno, $errstr, 12, STREAM_CLIENT_CONNECT, $ctx);
        if (!$fp) {
            throw new RuntimeException('No se pudo conectar con el servidor de correo ' . $host . ':' . $puerto . ($errstr ? ' (' . $errstr . ')' : '') . '.');
        }
        stream_set_timeout($fp, 20);
        $leer = function () use ($fp) {
            $r = '';
            while (($l = fgets($fp, 2048)) !== false) {
                $r .= $l;
                if (strlen($l) < 4 || $l[3] !== '-') {
                    break;
                }
            }
            return $r;
        };
        $cmd = function ($linea, $esperado) use ($fp, $leer) {
            if ($linea !== null) {
                fwrite($fp, $linea . "\r\n");
            }
            $r = $leer();
            $cod = (int) substr($r, 0, 3);
            if (!in_array($cod, (array) $esperado, true)) {
                throw new RuntimeException('El servidor de correo respondió: ' . trim(preg_replace('/\s+/', ' ', $r)));
            }
            return $r;
        };
        try {
            $cmd(null, 220);
            $yo = preg_replace('/[^A-Za-z0-9.\-]/', '', isset($_SERVER['SERVER_NAME']) ? $_SERVER['SERVER_NAME'] : 'localhost') ?: 'localhost';
            $ehlo = $cmd('EHLO ' . $yo, 250);
            if ($seg === 'tls') {
                $cmd('STARTTLS', 220);
                $metodo = STREAM_CRYPTO_METHOD_TLS_CLIENT;
                if (defined('STREAM_CRYPTO_METHOD_TLSv1_2_CLIENT')) {
                    $metodo |= STREAM_CRYPTO_METHOD_TLSv1_2_CLIENT;
                }
                if (defined('STREAM_CRYPTO_METHOD_TLSv1_3_CLIENT')) {
                    $metodo |= STREAM_CRYPTO_METHOD_TLSv1_3_CLIENT;
                }
                if (!@stream_socket_enable_crypto($fp, true, $metodo)) {
                    throw new RuntimeException('No se pudo cifrar la conexión con el servidor de correo (STARTTLS).');
                }
                $ehlo = $cmd('EHLO ' . $yo, 250);
            }
            if ($c['usuario'] !== '') {
                if (preg_match('/AUTH[ =][^\r\n]*LOGIN/i', $ehlo) || !preg_match('/AUTH[ =][^\r\n]*PLAIN/i', $ehlo)) {
                    $cmd('AUTH LOGIN', 334);
                    $cmd(base64_encode($c['usuario']), 334);
                    $cmd(base64_encode($c['clave']), 235);
                } else {
                    $cmd('AUTH PLAIN ' . base64_encode("\0" . $c['usuario'] . "\0" . $c['clave']), 235);
                }
            }
            $cmd('MAIL FROM:<' . $c['remitente'] . '>', 250);
            $cmd('RCPT TO:<' . $para . '>', [250, 251]);
            $cmd('DATA', 354);
            fwrite($fp, implode("\r\n", $cab) . "\r\n\r\n" . $cuerpo . "\r\n.\r\n");
            $cmd(null, 250);
            try {
                $cmd('QUIT', 221);
            } catch (Throwable $e) {
                /* algunos servidores cierran sin responder */
            }
        } finally {
            fclose($fp);
        }
    }

    /* Envía un correo. Devuelve 'enviado', 'apagado' o lanza una excepción con el motivo. */
    public function enviar($para, $asunto, $texto, $boton = '', $enlace = '', $firma = 'VDN Value', $responderA = null)
    {
        $c = $this->config();
        if (!self::activo($c)) {
            return 'apagado';
        }
        if (!correoValido($para)) {
            throw new RuntimeException('El correo del destinatario no es válido.');
        }
        $cuerpoTexto = $texto . ($enlace ? "\n\n" . $boton . ': ' . $enlace : '');
        list($cab, $cuerpo) = self::mime($c, $para, $asunto, $cuerpoTexto, self::html($texto, $boton, $enlace, $firma), $responderA);
        try {
            if ($c['modo'] === 'mail') {
                $sinPara = array_values(array_filter($cab, function ($h) { return stripos($h, 'To:') !== 0 && stripos($h, 'Subject:') !== 0; }));
                if (!function_exists('mail') || !@mail($para, self::cabeceraUtf8($asunto), $cuerpo, implode("\r\n", $sinPara), '-f' . $c['remitente'])) {
                    throw new RuntimeException('La función mail() de PHP no pudo enviar el correo.');
                }
            } else {
                self::smtp($c, $para, $cab, $cuerpo);
            }
            $this->ajustes->set('correo_estado', json_encode(['ok' => ahora()]));
            return 'enviado';
        } catch (Throwable $e) {
            $this->ajustes->set('correo_estado', json_encode(['error' => $e->getMessage(), 'fecha' => ahora()], JSON_UNESCAPED_UNICODE));
            error_log('Vitrina, correo: ' . $e->getMessage());
            throw $e;
        }
    }

    /* Un aviso que no debe frenar lo demás: si falla, queda registrado y sigue. */
    public function avisar($para, $asunto, $texto, $boton = '', $enlace = '', $firma = 'VDN Value', $responderA = null)
    {
        try {
            return $this->enviar($para, $asunto, $texto, $boton, $enlace, $firma, $responderA);
        } catch (Throwable $e) {
            return 'error';
        }
    }
}
