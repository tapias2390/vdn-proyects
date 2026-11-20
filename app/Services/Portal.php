<?php
namespace Vitrina\Services;

use PDO;
use Vitrina\Core\Respuesta;
use Vitrina\Models\PortalSesion;

/* Sesión del cliente en su portal (cookie propia, aparte de la del equipo). */
final class Portal
{
    const COOKIE = 'vitrina_portal';
    const DIAS = 30;

    private $db;
    private static $cache = false;

    public function __construct(PDO $db)
    {
        $this->db = $db;
    }

    public static function ponerCookie($valor, $expira)
    {
        if (PHP_VERSION_ID >= 70300) {
            setcookie(self::COOKIE, $valor, ['expires' => $expira, 'path' => Auth::rutaCookie(), 'secure' => Auth::esHttps(), 'httponly' => true, 'samesite' => 'Lax']);
        } else {
            setcookie(self::COOKIE, $valor, $expira, Auth::rutaCookie() . '; samesite=Lax', '', Auth::esHttps(), true);
        }
    }

    public static function tokenCookie()
    {
        $tok = isset($_COOKIE[self::COOKIE]) ? $_COOKIE[self::COOKIE] : '';
        return is_string($tok) && preg_match('/^[a-f0-9]{64}$/', $tok) ? $tok : '';
    }

    /* Fila del cliente con sesión abierta, o null. */
    public function actual()
    {
        if (self::$cache !== false) {
            return self::$cache;
        }
        self::$cache = null;
        $tok = self::tokenCookie();
        if ($tok === '') {
            return null;
        }
        $h = hash('sha256', $tok);
        $sesiones = new PortalSesion($this->db);
        $r = $sesiones->buscarPorToken($h);
        if (!$r || (int) $r['expira'] < ahora()) {
            return null;
        }
        if ((int) $r['visto'] < ahora() - 60000) {
            $sesiones->marcarVisto($h);
        }
        self::$cache = $r;
        return self::$cache;
    }

    public function requerir()
    {
        $p = $this->actual();
        if (!$p) {
            Respuesta::error('El enlace de tu portal ya no es válido. Pide uno nuevo al equipo.', 403, 'portal');
        }
        return $p;
    }

    public function resumen()
    {
        $p = $this->actual();
        return $p ? ['cliente' => $p['nombre'], 'contacto' => (string) $p['contacto']] : null;
    }
}
