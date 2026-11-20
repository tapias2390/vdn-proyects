<?php
namespace Vitrina\Models;

use PDO;

/*
 * Tabla vt_portal_enlaces: enlaces privados del portal del cliente.
 * Solo se guarda el SHA-256 del enlace: sin el enlace original nadie entra.
 */
final class PortalEnlace extends Modelo
{
    /* Crea un enlace y devuelve el token en claro (se muestra una sola vez). */
    public function crear($clienteId, $por, $dias, $origen)
    {
        $t = ahora();
        $this->db->prepare('DELETE FROM vt_portal_enlaces WHERE expira IS NOT NULL AND expira < ?')->execute([$t]);
        $tok = tokenAleatorio();
        $this->db->prepare('INSERT INTO vt_portal_enlaces (token, cliente_id, creado, creado_por, expira, ultimo_uso, usos, origen) VALUES (?, ?, ?, ?, ?, NULL, 0, ?)')
            ->execute([hash('sha256', $tok), $clienteId, $t, $por, $dias > 0 ? $t + $dias * 86400000 : null, $origen]);
        return $tok;
    }

    /* Enlace + nombre del cliente, buscado por el token en claro. */
    public function buscarPorToken($tok)
    {
        $st = $this->db->prepare('SELECT e.*, c.nombre, c.contacto FROM vt_portal_enlaces e JOIN vt_clientes c ON c.id = e.cliente_id WHERE e.token = ?');
        $st->execute([hash('sha256', $tok)]);
        return $st->fetch();
    }

    public function registrarUso($tokenHash, $t)
    {
        $this->db->prepare('UPDATE vt_portal_enlaces SET ultimo_uso = ?, usos = usos + 1 WHERE token = ?')->execute([$t, $tokenHash]);
    }

    public function activosDe($clienteId)
    {
        $st = $this->db->prepare('SELECT * FROM vt_portal_enlaces WHERE cliente_id = ? AND (expira IS NULL OR expira > ?) ORDER BY creado DESC');
        $st->execute([$clienteId, ahora()]);
        return array_map(function ($r) {
            return ['id' => substr($r['token'], 0, 12), 'creado' => (int) $r['creado'], 'creadoPor' => $r['creado_por'], 'expira' => entero($r['expira']), 'ultimoUso' => entero($r['ultimo_uso']), 'usos' => (int) $r['usos'], 'origen' => $r['origen']];
        }, $st->fetchAll());
    }

    /* Hashes de los enlaces del cliente; con $prefijo (12 hex) solo ese. */
    public function hashesDe($clienteId, $prefijo = null)
    {
        if ($prefijo) {
            $st = $this->db->prepare('SELECT token FROM vt_portal_enlaces WHERE cliente_id = ? AND token LIKE ?');
            $st->execute([$clienteId, $prefijo . '%']);
        } else {
            $st = $this->db->prepare('SELECT token FROM vt_portal_enlaces WHERE cliente_id = ?');
            $st->execute([$clienteId]);
        }
        return $st->fetchAll(PDO::FETCH_COLUMN);
    }

    /* Borra el enlace y cierra las sesiones que se abrieron con él. */
    public function revocar($tokenHash)
    {
        $this->db->prepare('DELETE FROM vt_portal_sesiones WHERE enlace = ?')->execute([$tokenHash]);
        $this->db->prepare('DELETE FROM vt_portal_enlaces WHERE token = ?')->execute([$tokenHash]);
    }

    public function borrarPorToken($tok)
    {
        $this->db->prepare('DELETE FROM vt_portal_enlaces WHERE token = ?')->execute([hash('sha256', $tok)]);
    }
}
