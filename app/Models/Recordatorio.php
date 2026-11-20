<?php
namespace Vitrina\Models;

/* Tabla vt_recordatorios: seguimientos con fecha. */
final class Recordatorio extends Modelo
{
    /* Pendientes y los hechos en los últimos 60 días. */
    public function vigentes()
    {
        $st = $this->db->prepare('SELECT * FROM vt_recordatorios WHERE hecho = 0 OR hecho_en > ? ORDER BY fecha');
        $st->execute([ahora() - 60 * 86400000]);
        return array_map([self::class, 'mapear'], $st->fetchAll());
    }

    public static function mapear($r)
    {
        return ['id' => $r['id'], 'clienteId' => $r['cliente_id'], 'texto' => $r['texto'], 'fecha' => $r['fecha'], 'hora' => (string) $r['hora'], 'encargado' => $r['encargado'],
            'hecho' => (int) $r['hecho'] === 1, 'hechoEn' => entero($r['hecho_en']), 'hechoPor' => $r['hecho_por'], 'creadoPor' => $r['creado_por'], 'creado' => (int) $r['creado'], 'actualizado' => (int) $r['actualizado']];
    }
}
