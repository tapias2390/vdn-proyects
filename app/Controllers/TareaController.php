<?php
namespace Vitrina\Controllers;

use Throwable;
use Vitrina\Core\Controlador;
use Vitrina\Core\Respuesta;
use Vitrina\Models\Actividad;
use Vitrina\Models\Meta;
use Vitrina\Models\Proyecto;
use Vitrina\Models\Tarea;
use Vitrina\Models\Usuario;

/* Tareas de los proyectos: crear, editar, moverlas de columna y borrarlas. Cada cambio queda en la actividad. */
final class TareaController extends Controlador
{
    public function guardar()
    {
        $u = $this->auth->requerirUsuario();
        $m = new Tarea($this->db);
        $id = (string) $this->campo('id', '');
        $fila = $id !== '' ? $m->buscar($id) : false;
        if ($id !== '' && !$fila) {
            Respuesta::error('Esa tarea ya no existe.', 404);
        }
        $c = is_array($this->campo('campos')) ? $this->campo('campos') : [];
        $v = [];
        if (array_key_exists('titulo', $c)) {
            $v['titulo'] = texto($c['titulo'], 200);
            if ($v['titulo'] === '') {
                Respuesta::error('Escribe qué hay que hacer.');
            }
        }
        if (array_key_exists('proyectoId', $c)) {
            $p = (new Proyecto($this->db))->buscar((string) $c['proyectoId']);
            if (!$p) {
                Respuesta::error('Elige el proyecto de la tarea.');
            }
            $v['proyecto_id'] = $p['id'];
        }
        if (array_key_exists('descripcion', $c)) {
            $d = texto($c['descripcion'], 4000);
            $v['descripcion'] = $d === '' ? null : $d;
        }
        if (array_key_exists('estado', $c) && in_array($c['estado'], Tarea::ESTADOS, true)) {
            $v['estado'] = $c['estado'];
        }
        if (array_key_exists('prioridad', $c) && in_array($c['prioridad'], Tarea::PRIORIDADES, true)) {
            $v['prioridad'] = $c['prioridad'];
        }
        if (array_key_exists('encargado', $c)) {
            $e = normUsuario($c['encargado']);
            $v['encargado'] = $e !== '' && (new Usuario($this->db))->existe($e) ? $e : null;
        }
        if (array_key_exists('vence', $c)) {
            $v['vence'] = esFecha($c['vence']) ? $c['vence'] : null;
        }
        $t = ahora();
        $act = new Actividad($this->db);
        $this->db->beginTransaction();
        try {
            if (!$fila) {
                if (empty($v['titulo'])) {
                    Respuesta::error('Escribe qué hay que hacer.');
                }
                if (empty($v['proyecto_id'])) {
                    Respuesta::error('Elige el proyecto de la tarea.');
                }
                $id = nuevoId('t');
                $v = array_merge(['estado' => 'pendiente', 'prioridad' => 'media', 'encargado' => null], $v);
                if ($v['estado'] === 'hecha') {
                    $v['hecha_en'] = $t;
                    $v['hecha_por'] = $u['id'];
                }
                $m->crear(array_merge(['id' => $id], $v, ['orden' => $t, 'creado_por' => $u['id'], 'creado' => $t, 'actualizado' => $t]));
                $act->registrar($v['proyecto_id'], $u['id'], 'tarea', ['a' => $v['encargado'], 'detalle' => $v['titulo']]);
            } else {
                if (isset($v['estado']) && $v['estado'] !== $fila['estado']) {
                    $v['hecha_en'] = $v['estado'] === 'hecha' ? $t : null;
                    $v['hecha_por'] = $v['estado'] === 'hecha' ? $u['id'] : null;
                    $v['orden'] = $t;
                    $act->registrar(isset($v['proyecto_id']) ? $v['proyecto_id'] : $fila['proyecto_id'], $u['id'], 'tarea_estado', ['a' => $v['estado'], 'detalle' => isset($v['titulo']) ? $v['titulo'] : $fila['titulo']]);
                } else {
                    unset($v['estado']);
                }
                if (array_key_exists('encargado', $v) && $v['encargado'] !== $fila['encargado'] && $v['encargado']) {
                    $act->registrar(isset($v['proyecto_id']) ? $v['proyecto_id'] : $fila['proyecto_id'], $u['id'], 'tarea_asignada', ['a' => $v['encargado'], 'detalle' => isset($v['titulo']) ? $v['titulo'] : $fila['titulo']]);
                }
                if ($v) {
                    $m->actualizar($id, $v);
                }
            }
            (new Meta($this->db))->marcarCambio();
            $this->db->commit();
        } catch (Throwable $e) {
            $this->db->rollBack();
            throw $e;
        }
        Respuesta::json(['ok' => true, 'tarea' => Tarea::mapear($m->buscar($id))]);
    }

    public function borrar()
    {
        $u = $this->auth->requerirUsuario();
        $m = new Tarea($this->db);
        $fila = $m->buscar((string) $this->campo('id', ''));
        if (!$fila) {
            Respuesta::json(['ok' => true]);
        }
        if (!$u['esAdmin'] && $fila['creado_por'] !== $u['id'] && $fila['encargado'] !== $u['id']) {
            Respuesta::error('Solo quien creó la tarea, su encargado o un administrador puede borrarla.', 403);
        }
        $m->borrar($fila['id']);
        (new Meta($this->db))->marcarCambio();
        Respuesta::json(['ok' => true]);
    }
}
