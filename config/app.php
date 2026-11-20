<?php
/*
 * Configuración del panel. Los valores salen del archivo .env;
 * aquí solo se definen los valores por defecto.
 */
use Vitrina\Core\Env;

$host = Env::get('DB_HOST', 'localhost');
$puerto = Env::get('DB_PORT', '');
$dsn = Env::get('DB_DSN', '');
if ($dsn === '') {
    $dsn = 'mysql:host=' . $host . ($puerto !== '' ? ';port=' . $puerto : '') . ';dbname=' . Env::get('DB_DATABASE', '') . ';charset=utf8mb4';
}
$usuario = Env::get('DB_USERNAME', '');
$clave = Env::get('DB_PASSWORD', '');

/* Correo desde el .env (opcional). Si MAIL_MODE está vacío, se configura en el panel. */
$correo = null;
if (in_array(Env::get('MAIL_MODE', ''), ['smtp', 'mail', 'apagado'], true)) {
    $correo = [
        'modo' => Env::get('MAIL_MODE'),
        'host' => Env::get('MAIL_HOST', ''),
        'puerto' => (int) Env::get('MAIL_PORT', 465),
        'seguridad' => Env::get('MAIL_ENCRYPTION', 'ssl'),
        'usuario' => Env::get('MAIL_USERNAME', ''),
        'clave' => Env::get('MAIL_PASSWORD', ''),
        'remitente' => Env::get('MAIL_FROM_ADDRESS', ''),
        'nombre' => Env::get('MAIL_FROM_NAME', 'VDN Value'),
        'verificar' => Env::get('MAIL_VERIFY_PEER', '1') !== '0',
    ];
}

return [
    'app' => [
        // Dirección pública del panel (con / al final). Los enlaces de los correos la usan.
        'url' => Env::get('APP_URL', ''),
        // Clave para cifrar datos guardados (contraseña del correo). No la cambies después de configurar el correo.
        'key' => Env::get('APP_KEY', ''),
    ],
    'correo' => $correo,
    'db' => [
        'dsn' => $dsn,
        'usuario' => $usuario === '' ? null : $usuario,
        'clave' => $clave === '' ? null : $clave,
    ],
    'zona_horaria' => Env::get('APP_TIMEZONE', 'America/Bogota'),
    'max_archivo_mb' => (int) Env::get('UPLOAD_MAX_MB', 100),
    'sesion' => [
        'cookie' => Env::get('SESSION_COOKIE', 'vitrina_sesion'),
        'dias' => (int) Env::get('SESSION_DAYS', 30),
    ],
    'acceso' => [
        // Por usuario: tras N fallos se bloquea; cada fallo extra duplica la espera hasta el máximo.
        'max_intentos' => (int) Env::get('LOGIN_MAX_ATTEMPTS', 5),
        'bloqueo_segundos' => (int) Env::get('LOGIN_LOCK_SECONDS', 60),
        'bloqueo_max_segundos' => (int) Env::get('LOGIN_LOCK_MAX_SECONDS', 900),
        // Por conexión (IP): fallos permitidos dentro de la ventana, sin importar el usuario.
        'ip_max_intentos' => (int) Env::get('LOGIN_IP_MAX_ATTEMPTS', 20),
        'ip_ventana_segundos' => (int) Env::get('LOGIN_IP_WINDOW_SECONDS', 900),
    ],
];
