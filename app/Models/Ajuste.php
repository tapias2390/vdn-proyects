<?php
namespace Vitrina\Models;

/* Tabla vt_ajustes: ajustes del panel guardados en la base (por ejemplo, el correo). */
final class Ajuste extends Modelo
{
    public function get($clave)
    {
        $st = $this->db->prepare('SELECT valor FROM vt_ajustes WHERE clave = ?');
        $st->execute([$clave]);
        $v = $st->fetchColumn();
        return $v === false ? null : $v;
    }

    public function set($clave, $valor)
    {
        $this->db->prepare('DELETE FROM vt_ajustes WHERE clave = ?')->execute([$clave]);
        if ($valor !== null) {
            $this->db->prepare('INSERT INTO vt_ajustes (clave, valor) VALUES (?, ?)')->execute([$clave, $valor]);
        }
    }
}
