<?php
namespace Vitrina\Models;

/* Tabla vt_portal_sesiones: sesiones del cliente en su portal (token guardado como SHA-256). */
final class PortalSesion extends Modelo
{
    public function crear($tokenHash, $clienteId, $enlaceHash, $t, $expira)
    {
        $this->db->prepare('DELETE FROM vt_portal_sesiones WHERE expira < ?')->execute([$t]);
        $this->db->prepare('INSERT INTO vt_portal_sesiones (token, cliente_id, enlace, creada, expira, visto) VALUES (?, ?, ?, ?, ?, ?)')->execute([$tokenHash, $clienteId, $enlaceHash, $t, $expira, $t]);
    }

    /* Sesión + datos del cliente. El enlace debe seguir existiendo (si se revoca, la sesión muere). */
    public function buscarPorToken($tokenHash)
    {
        $st = $this->db->prepare('SELECT s.token, s.expira, s.visto, s.enlace, c.* FROM vt_portal_sesiones s JOIN vt_clientes c ON c.id = s.cliente_id JOIN vt_portal_enlaces e ON e.token = s.enlace WHERE s.token = ?');
        $st->execute([$tokenHash]);
        return $st->fetch();
    }

    public function marcarVisto($tokenHash)
    {
        $this->db->prepare('UPDATE vt_portal_sesiones SET visto = ? WHERE token = ?')->execute([ahora(), $tokenHash]);
    }

    public function borrar($tokenHash)
    {
        $this->db->prepare('DELETE FROM vt_portal_sesiones WHERE token = ?')->execute([$tokenHash]);
    }

    /* Último momento en que el cliente abrió su portal. */
    public function ultimoVisto($clienteId)
    {
        $st = $this->db->prepare('SELECT MAX(visto) FROM vt_portal_sesiones WHERE cliente_id = ?');
        $st->execute([(string) $clienteId]);
        $v = $st->fetchColumn();
        return $v ? (int) $v : null;
    }
}
