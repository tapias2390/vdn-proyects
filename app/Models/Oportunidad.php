<?php
namespace Vitrina\Models;

/* Tabla vt_oportunidades: el embudo de ventas. */
final class Oportunidad extends Modelo
{
    const ETAPAS = ['nuevo' => 'Nuevo', 'contactado' => 'Contactado', 'propuesta' => 'Propuesta', 'negociacion' => 'Negociación', 'ganado' => 'Ganado', 'perdido' => 'Perdido'];

    public function listar()
    {
        return array_map([self::class, 'mapear'], $this->db->query('SELECT * FROM vt_oportunidades ORDER BY actualizado DESC')->fetchAll());
    }

    public static function mapear($r)
    {
        return ['id' => $r['id'], 'clienteId' => $r['cliente_id'], 'titulo' => $r['titulo'], 'etapa' => $r['etapa'], 'valor' => $r['valor'] === null ? null : (float) $r['valor'],
            'moneda' => $r['moneda'], 'empresaVdn' => $r['empresa_vdn'], 'encargado' => $r['encargado'], 'cierre' => $r['cierre'], 'motivo' => (string) $r['motivo'],
            'notas' => (string) $r['notas'], 'etapaDesde' => entero($r['etapa_desde']), 'cerradaEn' => entero($r['cerrada_en']), 'creadoPor' => $r['creado_por'],
            'creado' => (int) $r['creado'], 'actualizado' => (int) $r['actualizado']];
    }
}
