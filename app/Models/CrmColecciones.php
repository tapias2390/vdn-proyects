<?php
namespace Vitrina\Models;

use PDO;
use Vitrina\Core\Respuesta;

/*
 * Colecciones del CRM que el panel guarda con crmGuardar / crmBorrar.
 * Solo los campos de esta lista llegan a la base: los nombres de tabla y columna
 * nunca salen de lo que manda el navegador.
 */
final class CrmColecciones
{
    public static function definiciones()
    {
        return [
            'clientes' => ['tabla' => 'vt_clientes', 'pref' => 'c', 'auditoria' => true, 'campos' => [
                'nombre' => ['col' => 'nombre', 'tipo' => 'texto', 'max' => 160, 'req' => 'Escribe el nombre del cliente.'],
                'contacto' => ['col' => 'contacto', 'tipo' => 'texto', 'max' => 120],
                'cargo' => ['col' => 'cargo', 'tipo' => 'texto', 'max' => 80],
                'telefono' => ['col' => 'telefono', 'tipo' => 'texto', 'max' => 40],
                'correo' => ['col' => 'correo', 'tipo' => 'correo'],
                'pais' => ['col' => 'pais', 'tipo' => 'enum', 'valores' => ['CO', 'ES', 'OT'], 'def' => 'CO'],
                'ciudad' => ['col' => 'ciudad', 'tipo' => 'texto', 'max' => 80],
                'empresaVdn' => ['col' => 'empresa_vdn', 'tipo' => 'enum', 'valores' => ['value', 'brands', 'valley'], 'def' => 'value'],
                'tipo' => ['col' => 'tipo', 'tipo' => 'enum', 'valores' => ['prospecto', 'cliente', 'inactivo'], 'def' => 'prospecto'],
                'sector' => ['col' => 'sector', 'tipo' => 'enumnull', 'valores' => ['salud', 'startups', 'retail', 'construccion', 'otro']],
                'origen' => ['col' => 'origen', 'tipo' => 'enumnull', 'valores' => ['instagram', 'tiktok', 'anuncios', 'referido', 'web', 'whatsapp', 'otro']],
                'encargado' => ['col' => 'encargado', 'tipo' => 'usuario'],
                'web' => ['col' => 'web', 'tipo' => 'texto', 'max' => 200],
                'notas' => ['col' => 'notas', 'tipo' => 'texto', 'max' => 4000],
                'avisos' => ['col' => 'avisos', 'tipo' => 'bool', 'def' => 1],
            ]],
            'interacciones' => ['tabla' => 'vt_interacciones', 'pref' => 'i', 'auditoria' => false, 'campos' => [
                'clienteId' => ['col' => 'cliente_id', 'tipo' => 'cliente', 'req' => 'Elige el cliente.'],
                'tipo' => ['col' => 'tipo', 'tipo' => 'enum', 'valores' => ['llamada', 'reunion', 'whatsapp', 'correo', 'nota'], 'def' => 'nota'],
                'texto' => ['col' => 'texto', 'tipo' => 'texto', 'max' => 4000, 'req' => 'Escribe qué pasó en el contacto.'],
                'fecha' => ['col' => 'fecha', 'tipo' => 'ms'],
            ]],
            'recordatorios' => ['tabla' => 'vt_recordatorios', 'pref' => 'r', 'auditoria' => true, 'campos' => [
                'clienteId' => ['col' => 'cliente_id', 'tipo' => 'cliente', 'req' => 'Elige el cliente.'],
                'texto' => ['col' => 'texto', 'tipo' => 'texto', 'max' => 255, 'req' => 'Escribe qué hay que hacer.'],
                'fecha' => ['col' => 'fecha', 'tipo' => 'fecha', 'req' => 'Elige la fecha del seguimiento.'],
                'hora' => ['col' => 'hora', 'tipo' => 'hora'],
                'encargado' => ['col' => 'encargado', 'tipo' => 'usuario'],
                'hecho' => ['col' => 'hecho', 'tipo' => 'bool', 'def' => 0],
            ]],
            'oportunidades' => ['tabla' => 'vt_oportunidades', 'pref' => 'o', 'auditoria' => true, 'campos' => [
                'clienteId' => ['col' => 'cliente_id', 'tipo' => 'cliente', 'req' => 'Elige el cliente.'],
                'titulo' => ['col' => 'titulo', 'tipo' => 'texto', 'max' => 160, 'req' => 'Escribe qué se le vende.'],
                'etapa' => ['col' => 'etapa', 'tipo' => 'enum', 'valores' => ['nuevo', 'contactado', 'propuesta', 'negociacion', 'ganado', 'perdido'], 'def' => 'nuevo'],
                'valor' => ['col' => 'valor', 'tipo' => 'decimal'],
                'moneda' => ['col' => 'moneda', 'tipo' => 'enum', 'valores' => ['EUR', 'COP', 'USD'], 'def' => 'EUR'],
                'empresaVdn' => ['col' => 'empresa_vdn', 'tipo' => 'enum', 'valores' => ['value', 'brands', 'valley'], 'def' => 'value'],
                'encargado' => ['col' => 'encargado', 'tipo' => 'usuario'],
                'cierre' => ['col' => 'cierre', 'tipo' => 'fecha'],
                'motivo' => ['col' => 'motivo', 'tipo' => 'texto', 'max' => 255],
                'notas' => ['col' => 'notas', 'tipo' => 'texto', 'max' => 2000],
            ]],
            'plantillas' => ['tabla' => 'vt_plantillas', 'pref' => 'l', 'auditoria' => true, 'campos' => [
                'nombre' => ['col' => 'nombre', 'tipo' => 'texto', 'max' => 80, 'req' => 'Escribe el nombre de la plantilla.'],
                'canal' => ['col' => 'canal', 'tipo' => 'enum', 'valores' => ['ambos', 'whatsapp', 'correo'], 'def' => 'ambos'],
                'asunto' => ['col' => 'asunto', 'tipo' => 'texto', 'max' => 200],
                'texto' => ['col' => 'texto', 'tipo' => 'texto', 'max' => 4000, 'req' => 'Escribe el mensaje de la plantilla.'],
            ]],
        ];
    }

    /* Valida y convierte un valor según el tipo del campo. */
    public static function valor(PDO $db, array $d, $v)
    {
        switch ($d['tipo']) {
            case 'texto':
                return texto($v, $d['max']);
            case 'correo':
                $s = texto($v, 160);
                if ($s !== '' && !correoValido($s)) {
                    Respuesta::error('El correo no es válido.');
                }
                return $s === '' ? null : $s;
            case 'enum':
                return in_array($v, $d['valores'], true) ? $v : $d['def'];
            case 'enumnull':
                return in_array($v, $d['valores'], true) ? $v : null;
            case 'usuario':
                $u = normUsuario($v);
                return (new Usuario($db))->existe($u) ? $u : null;
            case 'cliente':
                $c = (new Cliente($db))->buscar($v);
                if (!$c) {
                    Respuesta::error('Ese cliente ya no existe.', 404);
                }
                return $c['id'];
            case 'fecha':
                return esFecha($v) ? $v : null;
            case 'hora':
                return is_string($v) && preg_match('/^([01]\d|2[0-3]):[0-5]\d$/', $v) ? $v : '';
            case 'bool':
                return empty($v) ? 0 : 1;
            case 'ms':
                return is_numeric($v) ? (int) $v : null;
            case 'decimal':
                return is_numeric($v) && $v > 0 && $v < 1e12 ? round((float) $v, 2) : null;
        }
        return null;
    }

    public static function buscar(PDO $db, $tabla, $id)
    {
        $st = $db->prepare('SELECT * FROM ' . $tabla . ' WHERE id = ?');
        $st->execute([$id]);
        return $st->fetch();
    }

    public static function insertar(PDO $db, $tabla, array $vals)
    {
        $db->prepare('INSERT INTO ' . $tabla . ' (' . implode(', ', array_keys($vals)) . ') VALUES (' . implode(', ', array_fill(0, count($vals), '?')) . ')')->execute(array_values($vals));
    }

    public static function actualizar(PDO $db, $tabla, $id, array $vals)
    {
        $db->prepare('UPDATE ' . $tabla . ' SET ' . implode(', ', array_map(function ($c) { return $c . ' = ?'; }, array_keys($vals))) . ' WHERE id = ?')->execute(array_merge(array_values($vals), [$id]));
    }

    public static function borrar(PDO $db, $tabla, $id)
    {
        $db->prepare('DELETE FROM ' . $tabla . ' WHERE id = ?')->execute([$id]);
    }
}
