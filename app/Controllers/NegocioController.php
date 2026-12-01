<?php
namespace Vitrina\Controllers;

use RuntimeException;
use Throwable;
use Vitrina\Core\Controlador;
use Vitrina\Core\Respuesta;
use Vitrina\Models\Interaccion;
use Vitrina\Models\Meta;
use Vitrina\Models\Negocio;
use Vitrina\Models\Usuario;
use Vitrina\Services\Correo;
use Vitrina\Services\LectorHoja;

/*
 * Base de datos de negocios: importar un Excel, filtrar, enviar campañas por WhatsApp o correo,
 * registrar quién respondió (prospectos) y pasarlos a Clientes.
 */
final class NegocioController extends Controlador
{
    const MAX_IMPORTAR_MB = 15;
    const LOTE_CORREOS = 25;

    /* Nombres de columna que se reconocen al importar (ya normalizados: minúsculas, sin tildes). */
    const COLUMNAS = [
        'nombre' => ['nombre', 'nombre del negocio', 'nombre negocio', 'negocio', 'empresa', 'razon social', 'establecimiento', 'comercio', 'local', 'name', 'business', 'business name', 'full name', 'nombre completo', 'first name'],
        'tipo' => ['tipo', 'tipo de negocio', 'tipo negocio', 'categoria', 'sector', 'actividad', 'rubro', 'category', 'type'],
        'zona' => ['zona', 'barrio', 'distrito', 'urbanizacion', 'area', 'zone', 'neighborhood'],
        'ciudad' => ['ciudad', 'municipio', 'localidad', 'poblacion', 'city', 'town'],
        'direccion' => ['direccion', 'domicilio', 'calle', 'address', 'ubicacion'],
        'telefono' => ['telefono', 'tel', 'tlf', 'movil', 'celular', 'whatsapp', 'phone', 'phone number', 'numero', 'numero de telefono', 'telefono movil'],
        'correo' => ['correo', 'correo electronico', 'email', 'e mail', 'mail'],
        'web' => ['web', 'sitio web', 'pagina web', 'website', 'url', 'pagina'],
        'instagram' => ['instagram', 'ig', 'redes', 'redes sociales'],
        'contacto' => ['contacto', 'persona de contacto', 'responsable', 'dueno', 'propietario', 'encargado'],
        'notas' => ['notas', 'nota', 'observaciones', 'comentarios', 'comentario'],
        'respuesta' => ['respuesta', 'respondio', 'ultimo mensaje', 'mensaje recibido', 'reply', 'last input text', 'last message', 'last text input'],
    ];

    /* ---------------------------------------------------------------- lectura */
    public function listar()
    {
        $this->auth->requerirUsuario();
        $m = new Negocio($this->db);
        Respuesta::json([
            'ahora' => ahora(),
            'negocios' => $m->listar(),
            'importaciones' => $m->importaciones(),
            'campanas' => $m->campanas(),
            'envios' => $m->envios(),
            'correoActivo' => (new Correo($this->db))->estaActivo(),
        ]);
    }

    /* ---------------------------------------------------------------- importar Excel / CSV */
    public function importar()
    {
        $u = $this->auth->requerirUsuario();
        $nombre = texto($this->peticion->query('nombre'), 200);
        $ciudad = texto($this->peticion->query('ciudad'), 80);
        $pais = in_array($this->peticion->query('pais'), ['ES', 'CO', 'OT'], true) ? $this->peticion->query('pais') : 'ES';
        if ($nombre === '' || !preg_match('/\.(xlsx|xlsm|xls|csv|txt)$/i', $nombre)) {
            Respuesta::error('Elige un archivo de Excel (.xlsx) o .csv.');
        }
        $crudo = file_get_contents('php://input', false, null, 0, self::MAX_IMPORTAR_MB * 1048576 + 1);
        if ($crudo === false || $crudo === '') {
            Respuesta::error('El archivo llegó vacío.');
        }
        if (strlen($crudo) > self::MAX_IMPORTAR_MB * 1048576) {
            Respuesta::error('El archivo supera ' . self::MAX_IMPORTAR_MB . ' MB.', 413);
        }
        $tmp = tempnam(sys_get_temp_dir(), 'vtx');
        file_put_contents($tmp, $crudo);
        unset($crudo);
        try {
            $filas = LectorHoja::leer($tmp, $nombre);
        } catch (RuntimeException $e) {
            Respuesta::error($e->getMessage());
        } finally {
            @unlink($tmp);
        }
        list($cab, $mapa) = self::buscarCabecera($filas);
        if (!isset($mapa['nombre'])) {
            Respuesta::error('No encontré la columna con el nombre del negocio. La primera fila del Excel debe tener títulos como: Nombre, Tipo, Zona, Ciudad, Teléfono, Correo.');
        }

        $m = new Negocio($this->db);
        $t = ahora();
        $impId = nuevoId('m');
        $indice = [];
        foreach ($m->listar() as $n) {
            foreach (Negocio::claves($n) as $k) {
                $indice[$k] = $n['id'];
            }
        }
        $res = ['filas' => 0, 'nuevos' => 0, 'actualizados' => 0, 'omitidos' => 0];
        $this->db->beginTransaction();
        try {
            for ($i = $cab + 1, $total = count($filas); $i < $total; $i++) {
                $f = $filas[$i];
                $d = [];
                foreach ($mapa as $campo => $col) {
                    $d[$campo] = isset($f[$col]) ? trim((string) $f[$col]) : '';
                }
                if (implode('', $d) === '') {
                    continue;
                }
                $res['filas']++;
                if ($d['nombre'] === '') {
                    $res['omitidos']++;
                    continue;
                }
                $vals = [];
                foreach (Negocio::CAMPOS as $k => $c) {
                    if (isset($d[$k]) && $d[$k] !== '') {
                        $vals[$c[0]] = texto($d[$k], $c[1]);
                    }
                }
                if (isset($vals['correo']) && !correoValido($vals['correo'])) {
                    unset($vals['correo']);
                }
                if (!isset($vals['ciudad']) && $ciudad !== '') {
                    $vals['ciudad'] = $ciudad;
                }
                $respuesta = isset($d['respuesta']) ? texto($d['respuesta'], 2000) : '';
                $existente = null;
                foreach (Negocio::claves(['telefono' => isset($vals['telefono']) ? $vals['telefono'] : '', 'correo' => isset($vals['correo']) ? $vals['correo'] : '', 'nombre' => $vals['nombre'], 'zona' => isset($vals['zona']) ? $vals['zona'] : '']) as $k) {
                    if (isset($indice[$k])) {
                        $existente = $indice[$k];
                        break;
                    }
                }
                if ($existente) {
                    $fila = $m->buscar($existente);
                    if (!$fila) {
                        $res['omitidos']++;
                        continue;
                    }
                    $cambios = [];
                    foreach ($vals as $col => $v) {
                        if ($col !== 'nombre' && trim((string) $fila[$col]) === '') {
                            $cambios[$col] = $v;
                        }
                    }
                    if ($respuesta !== '' && $respuesta !== (string) $fila['respuesta']) {
                        $cambios['respuesta'] = $respuesta;
                        $cambios['respondio_en'] = $t;
                        if (in_array($fila['estado'], ['nuevo', 'contactado'], true)) {
                            $cambios['estado'] = 'respondio';
                        }
                    }
                    if ($cambios) {
                        $m->actualizar($existente, $cambios);
                        $res['actualizados']++;
                    } else {
                        $res['omitidos']++;
                    }
                    continue;
                }
                $id = nuevoId('n');
                $vals = array_merge(['id' => $id, 'pais' => $pais], $vals, [
                    'estado' => $respuesta !== '' ? 'respondio' : 'nuevo',
                    'respuesta' => $respuesta !== '' ? $respuesta : null,
                    'respondio_en' => $respuesta !== '' ? $t : null,
                    'importacion_id' => $impId, 'creado_por' => $u['id'], 'creado' => $t, 'actualizado' => $t,
                ]);
                $m->insertar($vals);
                foreach (Negocio::claves($vals) as $k) {
                    $indice[$k] = $id;
                }
                $res['nuevos']++;
            }
            if ($res['filas'] === 0) {
                throw new RuntimeException('El archivo no tiene filas con datos debajo de los títulos.');
            }
            if ($res['nuevos'] + $res['actualizados'] > 0) $m->registrarImportacion(['id' => $impId, 'archivo' => $nombre, 'ciudad' => $ciudad, 'filas' => $res['filas'], 'nuevos' => $res['nuevos'],
                'actualizados' => $res['actualizados'], 'omitidos' => $res['omitidos'], 'creado_por' => $u['id'], 'creado' => $t]);
            $this->db->commit();
        } catch (RuntimeException $e) {
            $this->db->rollBack();
            Respuesta::error($e->getMessage());
        } catch (Throwable $e) {
            $this->db->rollBack();
            throw $e;
        }
        $columnas = [];
        foreach ($mapa as $campo => $col) {
            $columnas[$campo] = isset($filas[$cab][$col]) ? $filas[$cab][$col] : '';
        }
        Respuesta::json(['ok' => true, 'resumen' => $res, 'columnas' => $columnas]);
    }

    /* La fila de títulos es, entre las 10 primeras, la que más columnas conocidas tiene. */
    private static function buscarCabecera(array $filas)
    {
        $mejor = [-1, []];
        foreach (array_slice($filas, 0, 10, true) as $i => $f) {
            $mapa = [];
            foreach ($f as $col => $titulo) {
                $t = Negocio::normal($titulo);
                if ($t === '') {
                    continue;
                }
                foreach (self::COLUMNAS as $campo => $alias) {
                    if (!isset($mapa[$campo]) && in_array($t, $alias, true)) {
                        $mapa[$campo] = $col;
                        continue 2;
                    }
                }
                foreach (self::COLUMNAS as $campo => $alias) {
                    if (isset($mapa[$campo])) {
                        continue;
                    }
                    foreach ($alias as $a) {
                        if (strlen($a) >= 4 && strpos($t, $a) !== false) {
                            $mapa[$campo] = $col;
                            continue 3;
                        }
                    }
                }
            }
            if (count($mapa) > count($mejor[1])) {
                $mejor = [$i, $mapa];
            }
        }
        return $mejor[0] < 0 ? [0, []] : $mejor;
    }

    /* ---------------------------------------------------------------- editar negocios */
    public function guardar()
    {
        $u = $this->auth->requerirUsuario();
        $m = new Negocio($this->db);
        $id = (string) $this->campo('id', '');
        $campos = is_array($this->campo('campos')) ? $this->campo('campos') : [];
        $fila = $id !== '' ? $m->buscar($id) : false;
        if ($id !== '' && !$fila) {
            Respuesta::error('Ese negocio ya no existe.', 404);
        }
        $vals = [];
        foreach (Negocio::CAMPOS as $k => $c) {
            if (array_key_exists($k, $campos)) {
                $v = texto($campos[$k], $c[1]);
                $vals[$c[0]] = $v === '' ? null : $v;
            }
        }
        if (array_key_exists('pais', $campos)) {
            $vals['pais'] = in_array($campos['pais'], ['ES', 'CO', 'OT'], true) ? $campos['pais'] : 'ES';
        }
        if (array_key_exists('estado', $campos) && in_array($campos['estado'], Negocio::ESTADOS, true)) {
            $vals['estado'] = $campos['estado'];
        }
        if (array_key_exists('respuesta', $campos)) {
            $r = texto($campos['respuesta'], 2000);
            $vals['respuesta'] = $r === '' ? null : $r;
            if ($r !== '' && (!$fila || $r !== (string) $fila['respuesta'])) {
                $vals['respondio_en'] = ahora();
            }
        }
        if (!empty($vals['correo']) && !correoValido($vals['correo'])) {
            Respuesta::error('El correo no es válido.');
        }
        if ((!$fila || array_key_exists('nombre', $vals)) && empty($vals['nombre'])) {
            Respuesta::error('Escribe el nombre del negocio.');
        }
        if ($fila) {
            $m->actualizar($id, $vals);
        } else {
            $t = ahora();
            $id = nuevoId('n');
            $m->insertar(array_merge(['id' => $id, 'pais' => 'ES', 'estado' => 'nuevo'], $vals, ['creado_por' => $u['id'], 'creado' => $t, 'actualizado' => $t]));
        }
        Respuesta::json(['ok' => true, 'negocio' => Negocio::mapear($m->buscar($id))]);
    }

    /* Cambia el estado de varios negocios a la vez (p. ej. descartar). */
    public function estado()
    {
        $this->auth->requerirUsuario();
        $estado = (string) $this->campo('estado', '');
        if (!in_array($estado, Negocio::ESTADOS, true) || $estado === 'cliente') {
            Respuesta::error('Estado no válido.');
        }
        $m = new Negocio($this->db);
        foreach ($this->ids() as $id) {
            $m->actualizar($id, ['estado' => $estado]);
        }
        Respuesta::json(['ok' => true]);
    }

    public function borrar()
    {
        $this->auth->requerirAdmin();
        (new Negocio($this->db))->borrar($this->ids());
        Respuesta::json(['ok' => true]);
    }

    public function borrarImportacion()
    {
        $this->auth->requerirAdmin();
        $n = (new Negocio($this->db))->borrarImportacion((string) $this->campo('id', ''));
        Respuesta::json(['ok' => true, 'borrados' => $n]);
    }

    private function ids()
    {
        $ids = $this->campo('ids');
        if (!is_array($ids) || !$ids) {
            Respuesta::error('Elige al menos un negocio.');
        }
        return array_values(array_unique(array_filter(array_map(function ($x) { return is_string($x) && preg_match('/^[a-z0-9]{4,40}$/', $x) ? $x : null; }, $ids))));
    }

    /* ---------------------------------------------------------------- campañas */
    public function crearCampana()
    {
        $u = $this->auth->requerirUsuario();
        $canal = $this->campo('canal') === 'correo' ? 'correo' : 'whatsapp';
        $via = in_array($this->campo('via'), ['manual', 'smtp', 'manychat'], true) ? $this->campo('via') : 'manual';
        if ($canal === 'whatsapp' && $via === 'smtp') {
            $via = 'manual';
        }
        if ($canal === 'correo' && $via === 'smtp' && !(new Correo($this->db))->estaActivo()) {
            Respuesta::error('El correo del panel está apagado. Actívalo en «Correo del panel» o elige enviarlo tú mismo.', 409, 'correo_apagado');
        }
        $nombre = texto($this->campo('nombre', ''), 120);
        $asunto = texto($this->campo('asunto', ''), 200);
        $plantilla = texto($this->campo('texto', ''), 4000);
        if ($nombre === '') {
            Respuesta::error('Ponle un nombre a la campaña.');
        }
        if ($plantilla === '') {
            Respuesta::error('Escribe el mensaje de la campaña.');
        }
        if ($canal === 'correo' && $asunto === '') {
            Respuesta::error('Escribe el asunto del correo.');
        }
        $m = new Negocio($this->db);
        $t = ahora();
        $cid = nuevoId('k');
        $creados = 0;
        $sinDato = 0;
        $this->db->beginTransaction();
        try {
            $m->crearCampana(['id' => $cid, 'nombre' => $nombre, 'canal' => $canal, 'via' => $via, 'asunto' => $asunto, 'texto' => $plantilla, 'creado_por' => $u['id'], 'creado' => $t]);
            foreach ($this->ids() as $nid) {
                $n = $m->buscar($nid);
                if (!$n || $n['estado'] === 'descartado') {
                    continue;
                }
                $destino = $canal === 'correo' ? (string) $n['correo'] : (string) $n['telefono'];
                if ($canal === 'correo' ? !correoValido($destino) : strlen(preg_replace('/\D/', '', $destino)) < 7) {
                    $sinDato++;
                    continue;
                }
                $m->crearEnvio(['id' => nuevoId('e'), 'campana_id' => $cid, 'negocio_id' => $nid, 'canal' => $canal, 'destino' => $destino,
                    'mensaje' => self::rellenar($plantilla, $n, $u), 'creado' => $t + $creados]);
                $creados++;
            }
            if (!$creados) {
                throw new RuntimeException($canal === 'correo' ? 'Ninguno de los negocios elegidos tiene un correo válido.' : 'Ninguno de los negocios elegidos tiene teléfono.');
            }
            $this->db->commit();
        } catch (RuntimeException $e) {
            $this->db->rollBack();
            Respuesta::error($e->getMessage());
        } catch (Throwable $e) {
            $this->db->rollBack();
            throw $e;
        }
        Respuesta::json(['ok' => true, 'id' => $cid, 'envios' => $creados, 'sinDato' => $sinDato]);
    }

    /* {negocio} {nombre} {zona} {ciudad} {tipo} {yo} {equipo}; {empresa} = {negocio}, como en las plantillas del CRM. */
    private static function rellenar($txt, array $n, array $u)
    {
        $contacto = trim((string) $n['contacto']);
        $vars = [
            '{negocio}' => $n['nombre'], '{empresa}' => $n['nombre'],
            '{nombre}' => $contacto !== '' ? preg_split('/\s+/', $contacto)[0] : $n['nombre'],
            '{zona}' => (string) ($n['zona'] ?: $n['ciudad']), '{ciudad}' => (string) ($n['ciudad'] ?: $n['zona']),
            '{tipo}' => minusculas((string) $n['tipo']), '{yo}' => $u['nombre'], '{equipo}' => 'VDN Value',
        ];
        return trim(preg_replace("/\n{3,}/", "\n\n", strtr($txt, $vars)));
    }

    /* Envía por el correo del panel un lote de los correos pendientes de la campaña (el panel repite hasta terminar). */
    public function enviarCampana()
    {
        $u = $this->auth->requerirUsuario();
        $m = new Negocio($this->db);
        $c = $m->buscarCampana((string) $this->campo('id', ''));
        if (!$c) {
            Respuesta::error('Esa campaña ya no existe.', 404);
        }
        if ($c['canal'] !== 'correo') {
            Respuesta::error('Solo las campañas por correo se envían desde el panel.');
        }
        $correo = new Correo($this->db);
        if (!$correo->estaActivo()) {
            Respuesta::error('El correo del panel está apagado. Un administrador puede activarlo en «Correo del panel».', 409, 'correo_apagado');
        }
        @set_time_limit(120);
        $miCorreo = (new Usuario($this->db))->correoDe($u['id']);
        $ok = 0;
        $fallos = 0;
        foreach ($m->pendientesDe($c['id'], self::LOTE_CORREOS) as $e) {
            try {
                $correo->enviar($e['destino'], $c['asunto'], $e['mensaje'], '', '', 'VDN Value', $miCorreo ?: null);
                $m->marcarEnvio($e['id'], 'enviado', $u['id']);
                $ok++;
            } catch (Throwable $err) {
                $m->marcarEnvio($e['id'], 'fallo', $u['id'], texto($err->getMessage(), 250));
                $fallos++;
            }
        }
        $quedan = count($m->pendientesDe($c['id'], 1000000));
        Respuesta::json(['ok' => true, 'enviados' => $ok, 'fallos' => $fallos, 'quedan' => $quedan]);
    }

    /* Marca como enviados todos los pendientes (p. ej. tras subir la lista a ManyChat). */
    public function marcarCampana()
    {
        $u = $this->auth->requerirUsuario();
        $m = new Negocio($this->db);
        $c = $m->buscarCampana((string) $this->campo('id', ''));
        if (!$c) {
            Respuesta::error('Esa campaña ya no existe.', 404);
        }
        $n = 0;
        foreach ($m->pendientesDe($c['id'], 1000000) as $e) {
            $m->marcarEnvio($e['id'], 'enviado', $u['id']);
            $n++;
        }
        Respuesta::json(['ok' => true, 'marcados' => $n]);
    }

    public function borrarCampana()
    {
        $u = $this->auth->requerirUsuario();
        $m = new Negocio($this->db);
        $c = $m->buscarCampana((string) $this->campo('id', ''));
        if (!$c) {
            Respuesta::json(['ok' => true]);
        }
        if (!$u['esAdmin'] && $c['creado_por'] !== $u['id']) {
            Respuesta::error('Solo quien creó la campaña o un administrador puede borrarla.', 403);
        }
        $m->borrarCampana($c['id']);
        Respuesta::json(['ok' => true]);
    }

    public function marcarEnvio()
    {
        $u = $this->auth->requerirUsuario();
        $m = new Negocio($this->db);
        $e = $m->buscarEnvio((string) $this->campo('id', ''));
        if (!$e) {
            Respuesta::error('Ese envío ya no existe.', 404);
        }
        $estado = (string) $this->campo('estado', '');
        if (!in_array($estado, Negocio::ESTADOS_ENVIO, true)) {
            Respuesta::error('Estado no válido.');
        }
        $m->marcarEnvio($e['id'], $estado, $u['id']);
        Respuesta::json(['ok' => true]);
    }

    /* ---------------------------------------------------------------- respuestas y prospectos */
    public function respuesta()
    {
        $this->auth->requerirUsuario();
        $m = new Negocio($this->db);
        $n = $m->buscar((string) $this->campo('id', ''));
        if (!$n) {
            Respuesta::error('Ese negocio ya no existe.', 404);
        }
        $texto = texto($this->campo('respuesta', ''), 2000);
        $estado = in_array($this->campo('estado'), ['respondio', 'interesado', 'descartado'], true) ? $this->campo('estado') : 'respondio';
        if ($texto === '' && $estado === 'respondio') {
            Respuesta::error('Escribe lo que respondió.');
        }
        $vals = ['estado' => $n['estado'] === 'cliente' ? 'cliente' : $estado];
        if ($texto !== '') {
            $vals['respuesta'] = $texto;
            $vals['respondio_en'] = ahora();
        }
        $campana = (string) $this->campo('campanaId', '');
        if ($campana === '' && empty($n['respuesta_campana'])) {
            $ult = $m->ultimoEnvioA($n['id']);
            $campana = $ult ? $ult['campana_id'] : '';
        }
        if ($campana !== '') {
            $vals['respuesta_campana'] = $campana;
        }
        $m->actualizar($n['id'], $vals);
        Respuesta::json(['ok' => true, 'negocio' => Negocio::mapear($m->buscar($n['id']))]);
    }

    /* Crea el cliente en el CRM con los datos del negocio y su respuesta. */
    public function aCliente()
    {
        $u = $this->auth->requerirUsuario();
        $m = new Negocio($this->db);
        $n = $m->buscar((string) $this->campo('id', ''));
        if (!$n) {
            Respuesta::error('Ese negocio ya no existe.', 404);
        }
        if (!empty($n['cliente_id'])) {
            $st = $this->db->prepare('SELECT id FROM vt_clientes WHERE id = ?');
            $st->execute([$n['cliente_id']]);
            if ($st->fetchColumn()) {
                Respuesta::json(['ok' => true, 'clienteId' => $n['cliente_id'], 'yaEstaba' => true]);
            }
        }
        $ult = $m->ultimoEnvioA($n['id']);
        $camp = $n['respuesta_campana'] ? $m->buscarCampana($n['respuesta_campana']) : ($ult ? $m->buscarCampana($ult['campana_id']) : false);
        $canal = $camp ? $camp['canal'] : ($ult ? $ult['canal'] : '');
        $notas = trim(implode("\n", array_filter([
            implode(' · ', array_filter([$n['tipo'] ? 'Tipo: ' . $n['tipo'] : '', $n['zona'] ? 'Zona: ' . $n['zona'] : '', $n['direccion'] ? 'Dirección: ' . $n['direccion'] : ''])),
            $n['respuesta'] ? 'Respondió' . ($camp ? ' a «' . $camp['nombre'] . '»' : '') . ': «' . $n['respuesta'] . '»' : '',
            (string) $n['notas'],
        ])));
        $t = ahora();
        $cid = nuevoId('c');
        $this->db->beginTransaction();
        try {
            $vals = [
                'id' => $cid, 'nombre' => texto($n['nombre'], 160), 'contacto' => $n['contacto'] ?: null, 'telefono' => $n['telefono'] ?: null,
                'correo' => correoValido((string) $n['correo']) ? $n['correo'] : null, 'pais' => $n['pais'] ?: 'ES',
                'ciudad' => texto(implode(', ', array_filter([$n['zona'], $n['ciudad'] !== $n['zona'] ? $n['ciudad'] : ''])), 80) ?: null,
                'empresa_vdn' => 'value', 'tipo' => 'prospecto', 'origen' => $canal === 'whatsapp' ? 'whatsapp' : 'otro',
                'encargado' => $u['id'], 'web' => texto($n['web'] ?: $n['instagram'], 200) ?: null, 'notas' => $notas ?: null,
                'avisos' => 1, 'ultimo_contacto' => $n['respondio_en'] ?: null, 'creado_por' => $u['id'], 'creado' => $t, 'actualizado' => $t,
            ];
            $this->db->prepare('INSERT INTO vt_clientes (' . implode(', ', array_keys($vals)) . ') VALUES (' . implode(', ', array_fill(0, count($vals), '?')) . ')')->execute(array_values($vals));
            $hist = new Interaccion($this->db);
            $hist->registrar($cid, 'sistema', 'Llegó desde la base de datos de negocios' . ($camp ? ' (campaña «' . $camp['nombre'] . '»)' : '') . '.', $u['id']);
            if ($n['respuesta']) {
                $hist->registrar($cid, $canal === 'correo' ? 'correo' : 'whatsapp', 'Respondió: «' . $n['respuesta'] . '»', $u['id'], $n['respondio_en'] ? (int) $n['respondio_en'] : null);
            }
            $m->actualizar($n['id'], ['estado' => 'cliente', 'cliente_id' => $cid]);
            (new Meta($this->db))->marcarCambio();
            $this->db->commit();
        } catch (Throwable $e) {
            $this->db->rollBack();
            throw $e;
        }
        Respuesta::json(['ok' => true, 'clienteId' => $cid]);
    }
}
