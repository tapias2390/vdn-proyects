<?php
namespace Vitrina\Models;

/* Tabla vt_meta: contador de cambios que usa el panel para saber si recargar. */
final class Meta extends Modelo
{
    public function marcarCambio()
    {
        $this->db->exec("UPDATE vt_meta SET valor = valor + 1 WHERE clave = 'cambios'");
    }

    /* Evita mandar muchos correos seguidos sobre lo mismo. */
    public function avisoPermitido($clave, $minutos)
    {
        $k = substr('av_' . $clave, 0, 40);
        $st = $this->db->prepare('SELECT valor FROM vt_meta WHERE clave = ?');
        $st->execute([$k]);
        $v = $st->fetchColumn();
        $t = ahora();
        if ($v !== false && (int) $v > $t - $minutos * 60000) {
            return false;
        }
        if ($v === false) {
            $this->db->prepare('INSERT INTO vt_meta (clave, valor) VALUES (?, ?)')->execute([$k, $t]);
        } else {
            $this->db->prepare('UPDATE vt_meta SET valor = ? WHERE clave = ?')->execute([$t, $k]);
        }
        return true;
    }

    public function versionDatos()
    {
        return (int) $this->db->query("SELECT valor FROM vt_meta WHERE clave = 'cambios'")->fetchColumn();
    }
}
