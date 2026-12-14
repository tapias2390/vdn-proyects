<?php
namespace Vitrina\Models;

/*
 * Tabla vt_publicaciones: una fila por pieza de contenido (reel, carrusel, historia) de un mes.
 * Lo que viene de la carpeta (texto, archivos, palabra clave) se actualiza al sincronizar;
 * lo que decide el equipo (estado, notas, fecha elegida a mano) se conserva.
 */
final class Publicacion
{
    /** @var \PDO */
    private $db;

    public function __construct(\PDO $db)
    {
        $this->db = $db;
    }
    public function listar($mes)
    {
        $st = $this->db->prepare('SELECT * FROM vt_publicaciones WHERE mes = ? ORDER BY (fecha IS NULL), fecha, cuenta, pieza');
        $st->execute([$mes]);
        return array_map([self::class, 'mapear'], $st->fetchAll());
    }

    public function buscar($id)
    {
        $st = $this->db->prepare('SELECT * FROM vt_publicaciones WHERE id = ?');
        $st->execute([(string) $id]);
        return $st->fetch();
    }

    /* Una pieza es única por mes + cuenta + formato + código (el carrusel C5 y el reel C5 son distintas). */
    private function buscarPieza($mes, $cuenta, $formato, $pieza)
    {
        $st = $this->db->prepare('SELECT * FROM vt_publicaciones WHERE mes = ? AND cuenta = ? AND formato = ? AND pieza = ?');
        $st->execute([$mes, $cuenta, $formato, $pieza]);
        return $st->fetch();
    }

    /*
     * Guarda una pieza leída de la carpeta o del calendario. Devuelve 'nueva' o 'actualizada'.
     * $p: pieza, formato, fecha, palabra, titular, texto, hashtags,
     *     video y portada (null si el archivo no está en la carpeta: el panel nunca pide un archivo que no existe),
     *     estadoInicial y notasIniciales (solo al crearla; después manda lo que decida el equipo).
     */
    public function guardarSincronizada($mes, $cuenta, array $p)
    {
        $t = ahora();
        $fila = $this->buscarPieza($mes, $cuenta, $p['formato'], $p['pieza']);
        if (!$fila) {
            $this->db->prepare('INSERT INTO vt_publicaciones (id, mes, cuenta, pieza, formato, fecha, fecha_manual, palabra, titular, texto, hashtags, video, portada, origen, estado, publicado_en, publicado_por, notas, creado, actualizado) VALUES (?, ?, ?, ?, ?, ?, 0, ?, ?, ?, ?, ?, ?, ?, ?, NULL, NULL, ?, ?, ?)')
                ->execute([nuevoId('u'), $mes, $cuenta, $p['pieza'], $p['formato'], $p['fecha'], $p['palabra'], $p['titular'], $p['texto'], $p['hashtags'], $p['video'], $p['portada'], 'carpeta', $p['estadoInicial'], $p['notasIniciales'], $t, $t]);
            return 'nueva';
        }
        $fecha = (int) $fila['fecha_manual'] === 1 ? $fila['fecha'] : ($p['fecha'] !== null ? $p['fecha'] : $fila['fecha']);
        // Si llegó el vídeo de un reel que seguía «por hacer», pasa a «listo» (el resto de estados no se tocan).
        $estado = $fila['estado'] === 'pendiente' && $p['video'] && !$fila['video'] ? 'listo' : $fila['estado'];
        $notas = (string) $fila['notas'] !== '' ? $fila['notas'] : $p['notasIniciales'];
        $this->db->prepare('UPDATE vt_publicaciones SET fecha = ?, palabra = COALESCE(?, palabra), titular = COALESCE(?, titular), texto = ?, hashtags = ?, video = ?, portada = ?, estado = ?, notas = ?, origen = ?, actualizado = ? WHERE id = ?')
            ->execute([$fecha, $p['palabra'], $p['titular'], $p['texto'] !== '' ? $p['texto'] : $fila['texto'], $p['hashtags'] !== '' ? $p['hashtags'] : $fila['hashtags'],
                $p['video'], $p['portada'], $estado, $notas, 'carpeta', $t, $fila['id']]);
        return 'actualizada';
    }

    /* Pieza creada a mano (p. ej. un carrusel que aún no tiene archivos). */
    public function crearManual(array $d)
    {
        $id = nuevoId('u');
        $t = ahora();
        $this->db->prepare('INSERT INTO vt_publicaciones (id, mes, cuenta, pieza, formato, fecha, fecha_manual, palabra, titular, texto, hashtags, video, portada, origen, estado, publicado_en, publicado_por, notas, creado, actualizado) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, NULL, NULL, ?, ?, NULL, NULL, ?, ?, ?)')
            ->execute([$id, $d['mes'], $d['cuenta'], $d['pieza'], $d['formato'], $d['fecha'], $d['fecha'] ? 1 : 0, $d['palabra'], $d['titular'], $d['texto'], $d['hashtags'], 'manual', $d['estado'], $d['notas'], $t, $t]);
        return $id;
    }

    public function existePieza($mes, $cuenta, $formato, $pieza)
    {
        return (bool) $this->buscarPieza($mes, $cuenta, $formato, $pieza);
    }

    /* $campos ya validados: columna => valor. */
    public function actualizar($id, array $campos)
    {
        if (!$campos) {
            return;
        }
        $campos['actualizado'] = ahora();
        $this->db->prepare('UPDATE vt_publicaciones SET ' . implode(', ', array_map(function ($c) { return $c . ' = ?'; }, array_keys($campos))) . ' WHERE id = ?')
            ->execute(array_merge(array_values($campos), [$id]));
    }

    public function borrar($id)
    {
        $this->db->prepare('DELETE FROM vt_publicaciones WHERE id = ?')->execute([$id]);
    }

    public static function mapear($r)
    {
        return ['id' => $r['id'], 'mes' => $r['mes'], 'cuenta' => $r['cuenta'], 'pieza' => $r['pieza'], 'formato' => $r['formato'],
            'fecha' => $r['fecha'], 'fechaManual' => (int) $r['fecha_manual'] === 1, 'palabra' => $r['palabra'], 'titular' => (string) $r['titular'],
            'texto' => (string) $r['texto'], 'hashtags' => (string) $r['hashtags'], 'video' => $r['video'], 'portada' => $r['portada'],
            'origen' => $r['origen'], 'estado' => $r['estado'], 'publicadoEn' => entero($r['publicado_en']), 'publicadoPor' => $r['publicado_por'],
            'notas' => (string) $r['notas'], 'creado' => (int) $r['creado'], 'actualizado' => (int) $r['actualizado']];
    }
}
