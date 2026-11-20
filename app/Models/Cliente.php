<?php
namespace Vitrina\Models;

/* Tabla vt_clientes (CRM). */
final class Cliente extends Modelo
{
    public function buscar($id)
    {
        $st = $this->db->prepare('SELECT * FROM vt_clientes WHERE id = ?');
        $st->execute([(string) $id]);
        return $st->fetch();
    }

    public function existe($id)
    {
        $st = $this->db->prepare('SELECT id FROM vt_clientes WHERE id = ?');
        $st->execute([$id]);
        return $st->fetchColumn() ?: null;
    }

    public function listar()
    {
        return array_map([self::class, 'mapear'], $this->db->query('SELECT * FROM vt_clientes ORDER BY actualizado DESC')->fetchAll());
    }

    /* Guarda la fecha del último contacto si es más reciente que la que había. */
    public function tocarContacto($clienteId, $fecha)
    {
        $this->db->prepare('UPDATE vt_clientes SET ultimo_contacto = ?, actualizado = ? WHERE id = ? AND (ultimo_contacto IS NULL OR ultimo_contacto < ?)')->execute([$fecha, ahora(), $clienteId, $fecha]);
    }

    /* Una oportunidad ganada convierte al prospecto en cliente. */
    public function marcarComoCliente($clienteId, $t)
    {
        $this->db->prepare("UPDATE vt_clientes SET tipo = 'cliente', actualizado = ? WHERE id = ? AND tipo <> 'cliente'")->execute([$t, $clienteId]);
    }

    /* Borra todo lo que cuelga del cliente (no sus proyectos: quedan sin cliente). */
    public function borrarRelacionados($clienteId)
    {
        foreach (['vt_interacciones', 'vt_recordatorios', 'vt_oportunidades', 'vt_mensajes', 'vt_portal_sesiones', 'vt_portal_enlaces'] as $tabla) {
            $this->db->prepare('DELETE FROM ' . $tabla . ' WHERE cliente_id = ?')->execute([$clienteId]);
        }
    }

    public static function mapear($r)
    {
        return ['id' => $r['id'], 'nombre' => $r['nombre'], 'contacto' => (string) $r['contacto'], 'cargo' => (string) $r['cargo'], 'telefono' => (string) $r['telefono'],
            'correo' => (string) $r['correo'], 'pais' => $r['pais'], 'ciudad' => (string) $r['ciudad'], 'empresaVdn' => $r['empresa_vdn'], 'tipo' => $r['tipo'],
            'sector' => $r['sector'], 'origen' => $r['origen'], 'encargado' => $r['encargado'], 'web' => (string) $r['web'], 'notas' => (string) $r['notas'],
            'avisos' => (int) $r['avisos'] === 1, 'ultimoContacto' => entero($r['ultimo_contacto']), 'creadoPor' => $r['creado_por'], 'creado' => (int) $r['creado'], 'actualizado' => (int) $r['actualizado']];
    }
}
