<?php
namespace Vitrina\Controllers;

use Throwable;
use Vitrina\Core\Controlador;
use Vitrina\Core\Respuesta;
use Vitrina\Models\Cliente;
use Vitrina\Models\CrmColecciones;
use Vitrina\Models\Interaccion;
use Vitrina\Models\Mensaje;
use Vitrina\Models\Meta;
use Vitrina\Models\Oportunidad;
use Vitrina\Models\PortalEnlace;
use Vitrina\Models\PortalSesion;
use Vitrina\Models\Proyecto;

/* CRM: clientes, historial, seguimientos, oportunidades y plantillas. */
final class CrmController extends Controlador
{
    private function coleccion()
    {
        $defs = CrmColecciones::definiciones();
        $col = (string) $this->campo('col', '');
        if (!isset($defs[$col])) {
            Respuesta::error('Colección no válida.');
        }
        return [$col, $defs[$col]];
    }

    public function guardar()
    {
        $u = $this->auth->requerirUsuario();
        list($col, $def) = $this->coleccion();
        $campos = is_array($this->campo('campos')) ? $this->campo('campos') : [];
        $id = (string) $this->campo('id', '');
        $fila = $id !== '' ? CrmColecciones::buscar($this->db, $def['tabla'], $id) : false;
        $nuevo = $this->campo('nuevo') && !$fila;
        if (!$nuevo && !$fila) {
            Respuesta::error('Ese registro ya no existe.', 404);
        }
        if (!$nuevo && $col === 'interacciones') {
            Respuesta::error('El historial no se puede editar. Borra el registro y crea otro.', 400);
        }
        if ($nuevo && !preg_match('/^[a-z][a-z0-9]{6,40}$/', $id)) {
            $id = nuevoId($def['pref']);
        }
        $vals = [];
        foreach ($def['campos'] as $k => $d) {
            if (array_key_exists($k, $campos)) {
                $vals[$d['col']] = CrmColecciones::valor($this->db, $d, $campos[$k]);
            }
        }
        foreach ($def['campos'] as $k => $d) {
            if (!empty($d['req']) && ($nuevo || array_key_exists($d['col'], $vals)) && (!isset($vals[$d['col']]) || $vals[$d['col']] === '' || $vals[$d['col']] === null)) {
                Respuesta::error($d['req']);
            }
        }
        $t = ahora();
        $clientes = new Cliente($this->db);
        $historial = new Interaccion($this->db);
        $this->db->beginTransaction();
        try {
            if ($nuevo) {
                foreach ($def['campos'] as $k => $d) {
                    if (!array_key_exists($d['col'], $vals) && array_key_exists('def', $d)) {
                        $vals[$d['col']] = $d['def'];
                    }
                }
                if ($col === 'interacciones') {
                    $vals['fecha'] = min(isset($vals['fecha']) && $vals['fecha'] > 0 ? $vals['fecha'] : $t, $t + 60000);
                    $vals['usuario'] = $u['id'];
                    $vals['creado'] = $t;
                }
                if ($col === 'oportunidades') {
                    $vals['etapa_desde'] = $t;
                    $vals['cerrada_en'] = in_array($vals['etapa'], ['ganado', 'perdido'], true) ? $t : null;
                }
                if ($col === 'recordatorios' && !empty($vals['hecho'])) {
                    $vals['hecho_en'] = $t;
                    $vals['hecho_por'] = $u['id'];
                }
                if ($def['auditoria']) {
                    $vals['creado_por'] = $u['id'];
                    $vals['creado'] = $t;
                    $vals['actualizado'] = $t;
                }
                $vals = array_merge(['id' => $id], $vals);
                CrmColecciones::insertar($this->db, $def['tabla'], $vals);
                if ($col === 'interacciones') {
                    $clientes->tocarContacto($vals['cliente_id'], $vals['fecha']);
                }
                if ($col === 'oportunidades') {
                    $historial->registrar($vals['cliente_id'], 'sistema', 'Nueva oportunidad: «' . $vals['titulo'] . '»' . (!empty($vals['valor']) ? ' por ' . fmtValor($vals['valor'], $vals['moneda']) : '') . '.', $u['id']);
                    if ($vals['etapa'] === 'ganado') {
                        $clientes->marcarComoCliente($vals['cliente_id'], $t);
                    }
                }
            } else {
                if ($col === 'oportunidades' && isset($vals['etapa']) && $vals['etapa'] !== $fila['etapa']) {
                    $vals['etapa_desde'] = $t;
                    $vals['cerrada_en'] = in_array($vals['etapa'], ['ganado', 'perdido'], true) ? $t : null;
                    $historial->registrar($fila['cliente_id'], 'sistema', '«' . (isset($vals['titulo']) ? $vals['titulo'] : $fila['titulo']) . '» pasó a ' . Oportunidad::ETAPAS[$vals['etapa']] . '.', $u['id']);
                    if ($vals['etapa'] === 'ganado') {
                        $clientes->marcarComoCliente($fila['cliente_id'], $t);
                    }
                } elseif ($col === 'oportunidades') {
                    unset($vals['etapa']);
                }
                if ($col === 'recordatorios' && array_key_exists('hecho', $vals)) {
                    $vals['hecho_en'] = $vals['hecho'] ? $t : null;
                    $vals['hecho_por'] = $vals['hecho'] ? $u['id'] : null;
                }
                if ($vals) {
                    $vals['actualizado'] = $t;
                    CrmColecciones::actualizar($this->db, $def['tabla'], $id, $vals);
                }
            }
            (new Meta($this->db))->marcarCambio();
            $this->db->commit();
        } catch (Throwable $e) {
            $this->db->rollBack();
            throw $e;
        }
        Respuesta::json(['ok' => true, 'id' => $id]);
    }

    public function borrar()
    {
        $u = $this->auth->requerirUsuario();
        list($col, $def) = $this->coleccion();
        $id = (string) $this->campo('id', '');
        $fila = CrmColecciones::buscar($this->db, $def['tabla'], $id);
        if (!$fila) {
            Respuesta::json(['ok' => true]);
        }
        if ($col === 'clientes' && !$u['esAdmin']) {
            Respuesta::error('Solo un administrador puede eliminar clientes.', 403, 'admin');
        }
        if ($col === 'interacciones' && !$u['esAdmin'] && ($fila['usuario'] !== $u['id'] || in_array($fila['tipo'], ['sistema', 'portal'], true))) {
            Respuesta::error('Solo quien lo registró puede borrarlo.', 403);
        }
        if (($col === 'oportunidades' || $col === 'plantillas') && !$u['esAdmin'] && $fila['creado_por'] !== $u['id'] && (!isset($fila['encargado']) || $fila['encargado'] !== $u['id'])) {
            Respuesta::error('Solo quien lo creó o un administrador puede borrarlo.', 403);
        }
        $this->db->beginTransaction();
        try {
            if ($col === 'clientes') {
                (new Cliente($this->db))->borrarRelacionados($id);
                (new Proyecto($this->db))->quitarCliente($id);
            }
            CrmColecciones::borrar($this->db, $def['tabla'], $id);
            (new Meta($this->db))->marcarCambio();
            $this->db->commit();
        } catch (Throwable $e) {
            $this->db->rollBack();
            throw $e;
        }
        Respuesta::json(['ok' => true]);
    }

    /* Ficha del cliente: historial completo, enlaces del portal y estado de cada conversación. */
    public function cliente()
    {
        $this->auth->requerirUsuario();
        $cli = $this->clienteOFallar($this->peticion->query('id') !== null ? (string) $this->peticion->query('id') : '');
        $mensajes = new Mensaje($this->db);
        $hilos = [];
        foreach ((new Proyecto($this->db))->idsDelCliente($cli['id']) as $pid) {
            $m = $mensajes->ultimo($pid);
            $hilos[$pid] = ['ultimo' => $m ? Mensaje::mapear($m) : null, 'sinLeer' => $mensajes->sinLeerEquipo($pid)];
        }
        Respuesta::json([
            'interacciones' => (new Interaccion($this->db))->deCliente($cli['id']),
            'enlaces' => (new PortalEnlace($this->db))->activosDe($cli['id']),
            'visto' => (new PortalSesion($this->db))->ultimoVisto($cli['id']),
            'hilos' => (object) $hilos,
        ]);
    }
}
