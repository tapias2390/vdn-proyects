<?php
namespace Vitrina\Services;

use Vitrina\Core\Config;

/*
 * Cifrado AES-256-GCM para datos guardados en la base (la contraseña del correo).
 * La clave sale de APP_KEY del .env. Si no hay APP_KEY (instalación anterior),
 * se deriva de los datos de MySQL, como hacía la versión original.
 */
final class Cifrado
{
    private static function clave()
    {
        $app = (string) Config::get('app.key', '');
        if ($app !== '') {
            return hash('sha256', 'vitrina-correo|' . $app, true);
        }
        return hash('sha256', 'vitrina-correo|' . (string) Config::get('db.clave') . '|' . (string) Config::get('db.dsn'), true);
    }

    public static function disponible()
    {
        return function_exists('openssl_encrypt');
    }

    public static function cifrar($texto)
    {
        if (!self::disponible()) {
            return null;
        }
        $iv = random_bytes(12);
        $tag = '';
        $c = openssl_encrypt($texto, 'aes-256-gcm', self::clave(), OPENSSL_RAW_DATA, $iv, $tag);
        return $c === false ? null : base64_encode($iv . $tag . $c);
    }

    public static function descifrar($b64)
    {
        $d = base64_decode((string) $b64, true);
        if ($d === false || strlen($d) < 29 || !function_exists('openssl_decrypt')) {
            return '';
        }
        $t = openssl_decrypt(substr($d, 28), 'aes-256-gcm', self::clave(), OPENSSL_RAW_DATA, substr($d, 0, 12), substr($d, 12, 16));
        return $t === false ? '' : $t;
    }
}
