<?php
namespace Vitrina\Models;

/* Tabla vt_tareas: tareas de cada proyecto (por hacer → en curso → en revisión → hecha). */
final class Tarea extends Modelo
{
    const ESTADOS = ['pendiente', 'curso', 'revision', 'hecha'];
    const NOMBRES = ['pendiente' => 'Por hacer', 'curso' => 'En curso', 'revision' => 'En revisión', 'hecha' => 'Hecha'];
    const PRIORIDADES = ['baja', 'media', 'alta'];

    /* Las abiertas todas; las hechas, solo las de los últimos 60 días (el tablero no necesita el archivo entero). */
    public function listar()
    {
        $st = $this->db->prepare("SELECT * FROM vt_tareas WHERE estado <> 'hecha' OR hecha_en IS NULL OR hecha_en >= ? ORDER BY orden, creado");
        $st->execute([ahora() - 60 * 86400000]);
        return array_map([self::class, 'mapear'], $st->fetchAll());
    }

    public function buscar($id)
    {
        $st = $this->db->prepare('SELECT * FROM vt_tareas WHERE id = ?');
        $st->execute([(string) $id]);
        return $st->fetch();
    }

    public function crear(array $v)
    {
        $this->db->prepare('INSERT INTO vt_tareas (' . implode(', ', array_keys($v)) . ') VALUES (' . implode(', ', array_fill(0, count($v), '?')) . ')')->execute(array_values($v));
    }

    public function actualizar($id, array $v)
    {
        $v['actualizado'] = ahora();
        $this->db->prepare('UPDATE vt_tareas SET ' . implode(', ', array_map(function ($c) { return $c . ' = ?'; }, array_keys($v))) . ' WHERE id = ?')->execute(array_merge(array_values($v), [$id]));
    }

    public function borrar($id)
    {
        $this->db->prepare('DELETE FROM vt_tareas WHERE id = ?')->execute([$id]);
    }

    public static function mapear($r)
    {
        return ['id' => $r['id'], 'proyectoId' => $r['proyecto_id'], 'titulo' => $r['titulo'], 'descripcion' => (string) $r['descripcion'],
            'estado' => $r['estado'], 'prioridad' => $r['prioridad'], 'encargado' => $r['encargado'], 'vence' => $r['vence'],
            'hechaEn' => entero($r['hecha_en']), 'hechaPor' => $r['hecha_por'], 'orden' => (int) $r['orden'],
            'creadoPor' => $r['creado_por'], 'creado' => (int) $r['creado'], 'actualizado' => (int) $r['actualizado']];
    }
}
