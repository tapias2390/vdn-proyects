<?php
namespace Vitrina\Models;

/* Tabla vt_interacciones: historial de contactos con cada cliente. */
final class Interaccion extends Modelo
{
    public function registrar($clienteId, $tipo, $texto, $usuario, $fecha = null)
    {
        $t = ahora();
        $this->db->prepare('INSERT INTO vt_interacciones (id, cliente_id, tipo, texto, fecha, usuario, creado) VALUES (?, ?, ?, ?, ?, ?, ?)')
            ->execute([nuevoId('i'), $clienteId, $tipo, texto($texto, 4000), $fecha === null ? $t : (int) $fecha, $usuario, $t]);
    }

    public function recientes($limite = 400)
    {
        return array_map([self::class, 'mapear'], $this->db->query('SELECT * FROM vt_interacciones ORDER BY fecha DESC LIMIT ' . (int) $limite)->fetchAll());
    }

    public function deCliente($clienteId, $limite = 500)
    {
        $st = $this->db->prepare('SELECT * FROM vt_interacciones WHERE cliente_id = ? ORDER BY fecha DESC, creado DESC LIMIT ' . (int) $limite);
        $st->execute([$clienteId]);
        return array_map([self::class, 'mapear'], $st->fetchAll());
    }

    public static function mapear($r)
    {
        return ['id' => $r['id'], 'clienteId' => $r['cliente_id'], 'tipo' => $r['tipo'], 'texto' => $r['texto'], 'fecha' => (int) $r['fecha'], 'usuario' => $r['usuario'], 'creado' => (int) $r['creado']];
    }
}
