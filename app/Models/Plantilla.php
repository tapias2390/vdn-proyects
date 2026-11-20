<?php
namespace Vitrina\Models;

/* Tabla vt_plantillas: mensajes guardados para WhatsApp y correo. */
final class Plantilla extends Modelo
{
    public function listar()
    {
        return array_map([self::class, 'mapear'], $this->db->query('SELECT * FROM vt_plantillas ORDER BY nombre')->fetchAll());
    }

    public static function mapear($r)
    {
        return ['id' => $r['id'], 'nombre' => $r['nombre'], 'canal' => $r['canal'], 'asunto' => (string) $r['asunto'], 'texto' => $r['texto'], 'creadoPor' => $r['creado_por'], 'creado' => (int) $r['creado'], 'actualizado' => (int) $r['actualizado']];
    }
}
