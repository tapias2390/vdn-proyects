<?php
namespace Vitrina\Models;

/* Tabla vt_mensajes: conversación de cada proyecto entre el equipo y el cliente. */
final class Mensaje extends Modelo
{
    public function crear(array $d)
    {
        $this->db->prepare('INSERT INTO vt_mensajes (id, proyecto_id, cliente_id, autor_tipo, autor, tipo, version_id, version_n, texto, fecha, leido_equipo, leido_cliente) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)')
            ->execute([$d['id'], $d['proyecto_id'], $d['cliente_id'], $d['autor_tipo'], $d['autor'], $d['tipo'], $d['version_id'], $d['version_n'], $d['texto'], $d['fecha'], $d['leido_equipo'], $d['leido_cliente']]);
    }

    public function deProyecto($proyectoId)
    {
        $st = $this->db->prepare('SELECT * FROM vt_mensajes WHERE proyecto_id = ? ORDER BY fecha, id');
        $st->execute([$proyectoId]);
        return $st->fetchAll();
    }

    public function ultimo($proyectoId)
    {
        $st = $this->db->prepare('SELECT * FROM vt_mensajes WHERE proyecto_id = ? ORDER BY fecha DESC LIMIT 1');
        $st->execute([$proyectoId]);
        return $st->fetch();
    }

    /* Mensajes del cliente que el equipo no ha leído, por proyecto. */
    public function noLeidosEquipo()
    {
        $n = [];
        foreach ($this->db->query("SELECT proyecto_id, COUNT(*) AS n FROM vt_mensajes WHERE autor_tipo = 'cliente' AND leido_equipo = 0 GROUP BY proyecto_id")->fetchAll() as $r) {
            $n[$r['proyecto_id']] = (int) $r['n'];
        }
        return $n;
    }

    public function sinLeerEquipo($proyectoId)
    {
        $st = $this->db->prepare("SELECT COUNT(*) FROM vt_mensajes WHERE proyecto_id = ? AND autor_tipo = 'cliente' AND leido_equipo = 0");
        $st->execute([$proyectoId]);
        return (int) $st->fetchColumn();
    }

    public function sinLeerCliente($proyectoId)
    {
        $st = $this->db->prepare("SELECT COUNT(*) FROM vt_mensajes WHERE proyecto_id = ? AND autor_tipo = 'equipo' AND leido_cliente = 0");
        $st->execute([$proyectoId]);
        return (int) $st->fetchColumn();
    }

    /* Marca como leídos los mensajes del otro lado. Devuelve cuántos cambiaron. */
    public function marcarLeidosPorEquipo($proyectoId, $soloNuevos = false)
    {
        $st = $this->db->prepare("UPDATE vt_mensajes SET leido_equipo = 1 WHERE proyecto_id = ? AND autor_tipo = 'cliente'" . ($soloNuevos ? ' AND leido_equipo = 0' : ''));
        $st->execute([$proyectoId]);
        return $st->rowCount();
    }

    public function marcarLeidosPorCliente($proyectoId, $soloNuevos = false)
    {
        $st = $this->db->prepare("UPDATE vt_mensajes SET leido_cliente = 1 WHERE proyecto_id = ? AND autor_tipo = 'equipo'" . ($soloNuevos ? ' AND leido_cliente = 0' : ''));
        $st->execute([$proyectoId]);
        return $st->rowCount();
    }

    /* Última aprobación o pedido de cambios del cliente sobre una versión. */
    public function aprobacion($proyectoId, $versionId)
    {
        $st = $this->db->prepare("SELECT tipo, fecha, version_n, texto FROM vt_mensajes WHERE proyecto_id = ? AND version_id = ? AND tipo IN ('aprobado', 'cambios') ORDER BY fecha DESC LIMIT 1");
        $st->execute([$proyectoId, $versionId]);
        return $st->fetch();
    }

    public static function mapear($r)
    {
        return ['id' => $r['id'], 'proyectoId' => $r['proyecto_id'], 'autorTipo' => $r['autor_tipo'], 'autor' => (string) $r['autor'], 'tipo' => $r['tipo'],
            'versionN' => entero($r['version_n']), 'texto' => $r['texto'], 'fecha' => (int) $r['fecha'], 'leidoEquipo' => (int) $r['leido_equipo'] === 1, 'leidoCliente' => (int) $r['leido_cliente'] === 1];
    }
}
