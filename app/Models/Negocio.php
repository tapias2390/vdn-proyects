<?php
namespace Vitrina\Models;

/*
 * Base de datos de negocios (vt_negocios) con sus importaciones de Excel,
 * campañas por WhatsApp o correo (vt_campanas) y cada envío (vt_envios).
 *
 * Estados de un negocio: nuevo → contactado → respondio (por atender) → interesado → cliente,
 * o descartado. Los "prospectos" son los que respondieron (respondio, interesado o cliente).
 */
final class Negocio extends Modelo
{
    const ESTADOS = ['nuevo', 'contactado', 'respondio', 'interesado', 'cliente', 'descartado'];
    const ESTADOS_ENVIO = ['pendiente', 'enviado', 'fallo'];

    /* Campos editables: clave del panel => [columna, máximo]. */
    const CAMPOS = [
        'nombre' => ['nombre', 160], 'tipo' => ['tipo', 80], 'zona' => ['zona', 80], 'ciudad' => ['ciudad', 80],
        'direccion' => ['direccion', 200], 'telefono' => ['telefono', 40], 'correo' => ['correo', 160], 'web' => ['web', 200],
        'instagram' => ['instagram', 120], 'contacto' => ['contacto', 120], 'notas' => ['notas', 4000],
    ];

    /* ---------------------------------------------------------------- negocios */
    public function listar()
    {
        return array_map([self::class, 'mapear'], $this->db->query('SELECT * FROM vt_negocios ORDER BY nombre')->fetchAll());
    }

    public function buscar($id)
    {
        $st = $this->db->prepare('SELECT * FROM vt_negocios WHERE id = ?');
        $st->execute([(string) $id]);
        return $st->fetch();
    }

    public function insertar(array $v)
    {
        $this->db->prepare('INSERT INTO vt_negocios (' . implode(', ', array_keys($v)) . ') VALUES (' . implode(', ', array_fill(0, count($v), '?')) . ')')->execute(array_values($v));
    }

    public function actualizar($id, array $v)
    {
        if (!$v) {
            return;
        }
        $v['actualizado'] = ahora();
        $this->db->prepare('UPDATE vt_negocios SET ' . implode(', ', array_map(function ($c) { return $c . ' = ?'; }, array_keys($v))) . ' WHERE id = ?')->execute(array_merge(array_values($v), [$id]));
    }

    public function borrar(array $ids)
    {
        foreach (array_chunk($ids, 200) as $parte) {
            $in = implode(', ', array_fill(0, count($parte), '?'));
            $this->db->prepare('DELETE FROM vt_envios WHERE negocio_id IN (' . $in . ')')->execute($parte);
            $this->db->prepare('DELETE FROM vt_negocios WHERE id IN (' . $in . ')')->execute($parte);
        }
    }

    /* Claves para no repetir negocios al importar: teléfono, correo y nombre + zona. */
    public static function claves(array $n)
    {
        $k = [];
        $tel = preg_replace('/\D/', '', (string) (isset($n['telefono']) ? $n['telefono'] : ''));
        if (strlen($tel) >= 7) {
            $k[] = 't:' . substr($tel, -9);
        }
        $c = minusculas(trim((string) (isset($n['correo']) ? $n['correo'] : '')));
        if ($c !== '') {
            $k[] = 'c:' . $c;
        }
        $nom = self::normal(isset($n['nombre']) ? $n['nombre'] : '');
        if ($nom !== '') {
            $k[] = 'n:' . $nom . '|' . self::normal(isset($n['zona']) ? $n['zona'] : '');
        }
        return $k;
    }

    public static function normal($t)
    {
        $t = minusculas(trim((string) $t));
        $t = strtr($t, ['á' => 'a', 'é' => 'e', 'í' => 'i', 'ó' => 'o', 'ú' => 'u', 'ü' => 'u', 'ñ' => 'n', 'à' => 'a', 'è' => 'e', 'ò' => 'o', 'ç' => 'c']);
        return trim(preg_replace('/[^a-z0-9]+/', ' ', $t));
    }

    public static function mapear($r)
    {
        return [
            'id' => $r['id'], 'nombre' => $r['nombre'], 'tipo' => (string) $r['tipo'], 'zona' => (string) $r['zona'], 'ciudad' => (string) $r['ciudad'],
            'pais' => $r['pais'], 'direccion' => (string) $r['direccion'], 'telefono' => (string) $r['telefono'], 'correo' => (string) $r['correo'],
            'web' => (string) $r['web'], 'instagram' => (string) $r['instagram'], 'contacto' => (string) $r['contacto'], 'notas' => (string) $r['notas'],
            'estado' => $r['estado'], 'respuesta' => (string) $r['respuesta'], 'respondioEn' => entero($r['respondio_en']),
            'respuestaCampana' => $r['respuesta_campana'], 'contactadoEn' => entero($r['contactado_en']), 'clienteId' => $r['cliente_id'],
            'importacionId' => $r['importacion_id'], 'creadoPor' => $r['creado_por'], 'creado' => (int) $r['creado'], 'actualizado' => (int) $r['actualizado'],
        ];
    }

    /* ---------------------------------------------------------------- importaciones */
    public function importaciones()
    {
        return array_map(function ($r) {
            return ['id' => $r['id'], 'archivo' => $r['archivo'], 'ciudad' => (string) $r['ciudad'], 'filas' => (int) $r['filas'], 'nuevos' => (int) $r['nuevos'],
                'actualizados' => (int) $r['actualizados'], 'omitidos' => (int) $r['omitidos'], 'creadoPor' => $r['creado_por'], 'creado' => (int) $r['creado']];
        }, $this->db->query('SELECT * FROM vt_importaciones ORDER BY creado DESC')->fetchAll());
    }

    public function registrarImportacion(array $v)
    {
        $this->db->prepare('INSERT INTO vt_importaciones (id, archivo, ciudad, filas, nuevos, actualizados, omitidos, creado_por, creado) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)')
            ->execute([$v['id'], $v['archivo'], $v['ciudad'], $v['filas'], $v['nuevos'], $v['actualizados'], $v['omitidos'], $v['creado_por'], $v['creado']]);
    }

    /* Borra la importación y los negocios que trajo, salvo los que ya pasaron a clientes. Devuelve cuántos borró. */
    public function borrarImportacion($id)
    {
        $st = $this->db->prepare("SELECT id FROM vt_negocios WHERE importacion_id = ? AND estado <> 'cliente'");
        $st->execute([$id]);
        $ids = $st->fetchAll(\PDO::FETCH_COLUMN);
        $this->borrar($ids);
        $this->db->prepare('UPDATE vt_negocios SET importacion_id = NULL WHERE importacion_id = ?')->execute([$id]);
        $this->db->prepare('DELETE FROM vt_importaciones WHERE id = ?')->execute([$id]);
        return count($ids);
    }

    /* ---------------------------------------------------------------- campañas y envíos */
    public function campanas()
    {
        return array_map(function ($r) {
            return ['id' => $r['id'], 'nombre' => $r['nombre'], 'canal' => $r['canal'], 'via' => $r['via'], 'asunto' => (string) $r['asunto'],
                'texto' => $r['texto'], 'creadoPor' => $r['creado_por'], 'creado' => (int) $r['creado'], 'actualizado' => (int) $r['actualizado']];
        }, $this->db->query('SELECT * FROM vt_campanas ORDER BY creado DESC')->fetchAll());
    }

    public function buscarCampana($id)
    {
        $st = $this->db->prepare('SELECT * FROM vt_campanas WHERE id = ?');
        $st->execute([(string) $id]);
        return $st->fetch();
    }

    public function crearCampana(array $v)
    {
        $this->db->prepare('INSERT INTO vt_campanas (id, nombre, canal, via, asunto, texto, creado_por, creado, actualizado) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)')
            ->execute([$v['id'], $v['nombre'], $v['canal'], $v['via'], $v['asunto'], $v['texto'], $v['creado_por'], $v['creado'], $v['creado']]);
    }

    public function borrarCampana($id)
    {
        $this->db->prepare('DELETE FROM vt_envios WHERE campana_id = ?')->execute([$id]);
        $this->db->prepare('DELETE FROM vt_campanas WHERE id = ?')->execute([$id]);
        $this->db->prepare('UPDATE vt_negocios SET respuesta_campana = NULL WHERE respuesta_campana = ?')->execute([$id]);
    }

    public function crearEnvio(array $v)
    {
        $this->db->prepare('INSERT INTO vt_envios (id, campana_id, negocio_id, canal, destino, mensaje, estado, creado) VALUES (?, ?, ?, ?, ?, ?, ?, ?)')
            ->execute([$v['id'], $v['campana_id'], $v['negocio_id'], $v['canal'], $v['destino'], $v['mensaje'], 'pendiente', $v['creado']]);
    }

    public function envios()
    {
        return array_map([self::class, 'mapearEnvio'], $this->db->query('SELECT * FROM vt_envios ORDER BY creado DESC LIMIT 5000')->fetchAll());
    }

    public function buscarEnvio($id)
    {
        $st = $this->db->prepare('SELECT * FROM vt_envios WHERE id = ?');
        $st->execute([(string) $id]);
        return $st->fetch();
    }

    public function pendientesDe($campanaId, $limite)
    {
        $st = $this->db->prepare("SELECT * FROM vt_envios WHERE campana_id = ? AND estado = 'pendiente' ORDER BY creado LIMIT " . (int) $limite);
        $st->execute([$campanaId]);
        return $st->fetchAll();
    }

    public function marcarEnvio($id, $estado, $usuario, $error = null)
    {
        $t = $estado === 'pendiente' ? null : ahora();
        $this->db->prepare('UPDATE vt_envios SET estado = ?, enviado_en = ?, enviado_por = ?, error = ? WHERE id = ?')
            ->execute([$estado, $t, $estado === 'pendiente' ? null : $usuario, $error, $id]);
        if ($estado === 'enviado') {
            $env = $this->buscarEnvio($id);
            if ($env) {
                $this->db->prepare("UPDATE vt_negocios SET estado = CASE WHEN estado = 'nuevo' THEN 'contactado' ELSE estado END, contactado_en = ?, actualizado = ? WHERE id = ?")
                    ->execute([$t, $t, $env['negocio_id']]);
            }
        }
    }

    /* El último envío hecho a un negocio (para saber a qué campaña respondió). */
    public function ultimoEnvioA($negocioId)
    {
        $st = $this->db->prepare("SELECT * FROM vt_envios WHERE negocio_id = ? AND estado = 'enviado' ORDER BY enviado_en DESC LIMIT 1");
        $st->execute([$negocioId]);
        return $st->fetch();
    }

    public static function mapearEnvio($r)
    {
        return ['id' => $r['id'], 'campanaId' => $r['campana_id'], 'negocioId' => $r['negocio_id'], 'canal' => $r['canal'], 'destino' => (string) $r['destino'],
            'mensaje' => (string) $r['mensaje'], 'estado' => $r['estado'], 'error' => (string) $r['error'], 'enviadoEn' => entero($r['enviado_en']),
            'enviadoPor' => $r['enviado_por'], 'creado' => (int) $r['creado']];
    }
}
