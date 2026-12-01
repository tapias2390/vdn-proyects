<?php
namespace Vitrina\Core;

use PDO;
use Throwable;

/*
 * Actualización automática: si faltan las tablas del CRM o del portal
 * (instalación anterior), se crean sin tocar los datos.
 */
final class Migracion
{
    public static function asegurar(PDO $db)
    {
        try {
            $version = (int) $db->query("SELECT valor FROM vt_meta WHERE clave = 'esquema'")->fetchColumn();
        } catch (Throwable $e) {
            $version = 0;
        }
        require_once VT_APP . '/Install/esquema.php';
        if ($version >= VT_VERSION_ESQUEMA) {
            return;
        }
        try {
            vt_migrar($db, $db->getAttribute(PDO::ATTR_DRIVER_NAME) === 'sqlite' ? 'sqlite' : 'mysql');
        } catch (Throwable $e) {
            error_log('Vitrina, actualización de tablas: ' . $e->getMessage());
            Respuesta::error('No se pudieron crear las tablas nuevas del panel. Revisa que el usuario de MySQL tenga todos los privilegios.', 503, 'migracion');
        }
    }
}
