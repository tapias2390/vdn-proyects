<?php
/*
 * Vitrina de Proyectos · VDN Value
 * Servidor del panel: sesión, proyectos, tareas y avisos, notas, horas, versiones, archivos,
 * CRM (clientes, seguimientos, ventas), portal del cliente, mensajes, correos,
 * base de datos de negocios, campañas por WhatsApp, correo y ManyChat, y prospectos.
 * Requiere PHP 7.3 o superior con PDO MySQL. Toda la información vive en MySQL;
 * los archivos de los proyectos se guardan en la carpeta datos/archivos.
 */

error_reporting(E_ALL);
ini_set('display_errors', '0');
header('Content-Type: application/json; charset=utf-8');
header('X-Content-Type-Options: nosniff');
header('Cache-Control: no-store');
header('Referrer-Policy: same-origin');

define('VT_DIR_DATOS', __DIR__ . '/datos');
define('VT_DIR_ARCHIVOS', VT_DIR_DATOS . '/archivos');
define('VT_DIR_TMP', VT_DIR_DATOS . '/tmp');
define('VT_DIAS_SESION', 30);
define('VT_COOKIE', 'vitrina_sesion');
$VT_ESTADOS = ['pendiente', 'progreso', 'revision', 'ajustes', 'terminado'];
$VT_PRIORIDADES = ['baja', 'media', 'alta'];
define('VT_COOKIE_PORTAL', 'vitrina_portal');
define('VT_DIAS_PORTAL', 30);

/* ---------------------------------------------------------------- utilidades */
function responder($datos, $codigo = 200)
{
    http_response_code($codigo);
    echo json_encode($datos, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    exit;
}
function fallo($mensaje, $codigo = 400, $clave = null)
{
    $r = ['error' => $mensaje];
    if ($clave !== null) {
        $r['codigo'] = $clave;
    }
    responder($r, $codigo);
}
function ahora()
{
    return (int) round(microtime(true) * 1000);
}
function nuevoId($prefijo)
{
    return $prefijo . bin2hex(random_bytes(8));
}
function texto($valor, $max)
{
    $v = trim(is_scalar($valor) ? (string) $valor : '');
    return function_exists('mb_substr') ? mb_substr($v, 0, $max, 'UTF-8') : substr($v, 0, $max);
}
function minusculas($v)
{
    return function_exists('mb_strtolower') ? mb_strtolower($v, 'UTF-8') : strtolower($v);
}
function normUsuario($u)
{
    $u = minusculas(trim(is_scalar($u) ? (string) $u : ''));
    return strtr($u, ['á' => 'a', 'é' => 'e', 'í' => 'i', 'ó' => 'o', 'ú' => 'u', 'ü' => 'u', 'ñ' => 'n']);
}
function esSha($s)
{
    return is_string($s) && preg_match('/^[a-f0-9]{64}$/', $s) === 1;
}
function esFecha($s)
{
    return is_string($s) && preg_match('/^\d{4}-\d{2}-\d{2}$/', $s) === 1;
}
function rutaArchivo($sha)
{
    return VT_DIR_ARCHIVOS . '/' . substr($sha, 0, 2) . '/' . $sha;
}
function claveAleatoria()
{
    $abc = 'abcdefghijkmnpqrstuvwxyzABCDEFGHJKLMNPQRSTUVWXYZ23456789';
    $c = '';
    for ($i = 0; $i < 12; $i++) {
        $c .= $abc[random_int(0, strlen($abc) - 1)];
    }
    return substr($c, 0, 4) . '-' . substr($c, 4, 4) . '-' . substr($c, 8, 4);
}
function limpiarTemporales()
{
    foreach (glob(VT_DIR_TMP . '/*.part') ?: [] as $f) {
        if (is_file($f) && filemtime($f) < time() - 86400) {
            @unlink($f);
        }
    }
}

/* ------------------------------------------------------------- configuración */
$archivoConfig = __DIR__ . '/config.php';
if (!is_file($archivoConfig)) {
    fallo('El panel aún no está instalado. Abre instalar.php para configurarlo.', 503, 'sin_instalar');
}
$CFG = require $archivoConfig;
date_default_timezone_set(isset($CFG['zona_horaria']) ? $CFG['zona_horaria'] : 'America/Bogota');

/* Todas las llamadas del panel llevan esta cabecera: otro sitio no puede enviarla.
   Las excepciones: el enlace para darse de baja de una campaña (se abre desde el correo)
   y el aviso de respuestas de ManyChat (lo envía ManyChat con su clave secreta). */
$esPublica = isset($_GET['accion']) && in_array($_GET['accion'], ['baja', 'manychat', 'contenidoArchivo'], true); // Contenido: vídeos e imágenes se piden sin la cabecera
if (!$esPublica && (isset($_SERVER['HTTP_X_VITRINA']) ? $_SERVER['HTTP_X_VITRINA'] : '') !== '1') {
    fallo('Solicitud no válida.', 403);
}

try {
    $db = new PDO($CFG['db_dsn'], isset($CFG['db_usuario']) ? $CFG['db_usuario'] : null, isset($CFG['db_clave']) ? $CFG['db_clave'] : null, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false,
    ]);
} catch (Throwable $e) {
    error_log('Vitrina, conexión a la base de datos: ' . $e->getMessage());
    fallo('No se pudo conectar con la base de datos MySQL. Revisa los datos de config.php.', 503, 'sin_bd');
}
if ($db->getAttribute(PDO::ATTR_DRIVER_NAME) === 'sqlite') {
    $db->exec('PRAGMA busy_timeout = 5000');
}

/* Actualización automática: si faltan las tablas del CRM o del portal, se crean sin tocar los datos. */
try {
    $versionEsquema = (int) $db->query("SELECT valor FROM vt_meta WHERE clave = 'esquema'")->fetchColumn();
} catch (Throwable $e) {
    $versionEsquema = 0;
}
if ($versionEsquema < 8) {
    if (!is_file(__DIR__ . '/esquema.php')) {
        fallo('Falta el archivo esquema.php. Súbelo a la carpeta del panel junto con api.php.', 503, 'sin_esquema');
    }
    require_once __DIR__ . '/esquema.php';
    if (!defined('VT_VERSION_ESQUEMA') || VT_VERSION_ESQUEMA < 8) {
        fallo('El archivo esquema.php es de una versión anterior. Sube el esquema.php nuevo junto con api.php.', 503, 'esquema_viejo');
    }
    try {
        vt_migrar($db, $db->getAttribute(PDO::ATTR_DRIVER_NAME) === 'sqlite' ? 'sqlite' : 'mysql');
    } catch (Throwable $e) {
        error_log('Vitrina, actualización de tablas: ' . $e->getMessage());
        fallo('No se pudieron crear las tablas nuevas del panel. Revisa que el usuario de MySQL tenga todos los privilegios.', 503, 'migracion');
    }
}

/* ------------------------------------------------------------------- sesión */
function rutaCookie()
{
    $d = str_replace('\\', '/', dirname(isset($_SERVER['SCRIPT_NAME']) ? $_SERVER['SCRIPT_NAME'] : '/'));
    return rtrim($d, '/') . '/';
}
function esHttps()
{
    return (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off')
        || (isset($_SERVER['HTTP_X_FORWARDED_PROTO']) && $_SERVER['HTTP_X_FORWARDED_PROTO'] === 'https')
        || (isset($_SERVER['SERVER_PORT']) && (string) $_SERVER['SERVER_PORT'] === '443');
}
function ponerCookie($valor, $expira)
{
    if (PHP_VERSION_ID >= 70300) {
        setcookie(VT_COOKIE, $valor, ['expires' => $expira, 'path' => rutaCookie(), 'secure' => esHttps(), 'httponly' => true, 'samesite' => 'Lax']);
    } else {
        setcookie(VT_COOKIE, $valor, $expira, rutaCookie() . '; samesite=Lax', '', esHttps(), true);
    }
}
function abrirSesion($db, $usuario, $sello)
{
    $tok = bin2hex(random_bytes(32));
    $t = ahora();
    $exp = $t + VT_DIAS_SESION * 86400000;
    $db->prepare('INSERT INTO vt_sesiones (token, usuario, sello, creada, expira) VALUES (?, ?, ?, ?, ?)')
        ->execute([hash('sha256', $tok), $usuario, $sello, $t, $exp]);
    ponerCookie($tok, intdiv($exp, 1000));
}
function usuarioActual($db)
{
    static $cache = false;
    if ($cache !== false) {
        return $cache;
    }
    $cache = null;
    $tok = isset($_COOKIE[VT_COOKIE]) ? $_COOKIE[VT_COOKIE] : '';
    if (!is_string($tok) || !preg_match('/^[a-f0-9]{64}$/', $tok)) {
        return null;
    }
    $st = $db->prepare('SELECT s.usuario, s.sello AS sello_sesion, s.expira, u.nombre, u.es_admin, u.sello, u.correo, u.activo FROM vt_sesiones s JOIN vt_usuarios u ON u.id = s.usuario WHERE s.token = ?');
    $st->execute([hash('sha256', $tok)]);
    $r = $st->fetch();
    if (!$r || (int) $r['expira'] < ahora() || !hash_equals((string) $r['sello'], (string) $r['sello_sesion']) || (int) $r['activo'] === 0) {
        return null;
    }
    $cache = ['id' => $r['usuario'], 'nombre' => $r['nombre'], 'esAdmin' => (int) $r['es_admin'] === 1, 'correo' => (string) $r['correo']];
    return $cache;
}
function requerirUsuario($db)
{
    $u = usuarioActual($db);
    if (!$u) {
        fallo('Tu sesión terminó. Vuelve a entrar.', 401, 'sesion');
    }
    return $u;
}
function requerirAdmin($db)
{
    $u = requerirUsuario($db);
    if (!$u['esAdmin']) {
        fallo('Solo un administrador puede hacer esto.', 403, 'admin');
    }
    return $u;
}

/* -------------------------------------------------------------------- datos */
function marcarCambio($db)
{
    $db->exec("UPDATE vt_meta SET valor = valor + 1 WHERE clave = 'cambios'");
}
function versionDatos($db)
{
    return (int) $db->query("SELECT valor FROM vt_meta WHERE clave = 'cambios'")->fetchColumn();
}
function existeUsuario($db, $id)
{
    static $ids = null;
    if ($ids === null) {
        $ids = $db->query('SELECT id FROM vt_usuarios')->fetchAll(PDO::FETCH_COLUMN);
    }
    return is_string($id) && in_array($id, $ids, true);
}
function proyecto($db, $id)
{
    $st = $db->prepare('SELECT * FROM vt_proyectos WHERE id = ?');
    $st->execute([(string) $id]);
    $p = $st->fetch();
    if (!$p) {
        fallo('Ese proyecto ya no existe.', 404);
    }
    return $p;
}
/* ---- v8: personas, áreas, tareas diarias y documentos de las tareas ---- */
function usuarioActivo($db, $id)
{
    if (!is_string($id) || $id === '') {
        return false;
    }
    $st = $db->prepare('SELECT activo FROM vt_usuarios WHERE id = ?');
    $st->execute([$id]);
    $a = $st->fetchColumn();
    return $a !== false && (int) $a === 1;
}
function mapUsuario($r, $yo)
{
    $ver = $yo && ($yo['esAdmin'] || $yo['id'] === $r['id']);
    return [
        'id' => $r['id'], 'nombre' => $r['nombre'], 'apellido' => (string) $r['apellido'], 'cargo' => (string) $r['cargo'], 'area' => (string) $r['area'],
        'esAdmin' => (int) $r['es_admin'] === 1, 'activo' => (int) $r['activo'] === 1, 'color' => entero($r['color']), 'creado' => entero($r['creado']),
        'actualizado' => (int) $r['actualizado'], 'correo' => $ver ? (string) $r['correo'] : '',
    ];
}
function datosUsuarios($db, $yo)
{
    $filas = $db->query('SELECT id, nombre, apellido, cargo, area, es_admin, activo, color, creado, actualizado, correo FROM vt_usuarios ORDER BY id')->fetchAll();
    return array_map(function ($r) use ($yo) {
        return mapUsuario($r, $yo);
    }, $filas);
}
function areasDe($db)
{
    $st = $db->prepare('SELECT valor FROM vt_ajustes WHERE clave = ?');
    $st->execute(['areas']);
    $l = json_decode((string) $st->fetchColumn(), true);
    if (!is_array($l)) {
        return [];
    }
    return array_values(array_filter($l, function ($a) {
        return is_array($a) && isset($a['id'], $a['nombre']) && is_string($a['id']) && is_string($a['nombre']);
    }));
}
function apoyoDe($t)
{
    $l = json_decode((string) (isset($t['apoyo']) ? $t['apoyo'] : ''), true);
    return is_array($l) ? array_values(array_filter($l, 'is_string')) : [];
}
function participa($t, $uid)
{
    return $t['asignado'] === $uid || in_array($uid, apoyoDe($t), true);
}
/* Una tarea diaria (sin proyecto) la ven quienes participan, quien la creó y los administradores. */
function puedeVerTarea($t, $u)
{
    return (string) $t['proyecto_id'] !== '' || $u['esAdmin'] || participa($t, $u['id']) || $t['creado_por'] === $u['id'];
}
function minutosTarea($db, $id)
{
    $st = $db->prepare('SELECT COALESCE(SUM(minutos), 0) FROM vt_tiempos WHERE tarea_id = ?');
    $st->execute([$id]);
    return (int) $st->fetchColumn();
}
function mapArchivoTarea($r)
{
    return ['id' => $r['id'], 'tareaId' => $r['tarea_id'], 'tipo' => $r['tipo'], 'nombre' => $r['nombre'], 'mime' => (string) $r['mime'], 'bytes' => (int) $r['tamano'], 'sha' => $r['sha'], 'por' => $r['por'], 'fecha' => (int) $r['fecha']];
}
function datosArchivosTarea($db, array $tareas)
{
    $ids = array_flip(array_column($tareas, 'id'));
    $l = [];
    foreach ($db->query('SELECT * FROM vt_tarea_archivos ORDER BY fecha')->fetchAll() as $r) {
        if (isset($ids[$r['tarea_id']])) {
            $l[] = mapArchivoTarea($r);
        }
    }
    return $l;
}
/* Borra el archivo de datos/ si ya no lo usa ninguna versión ni ninguna tarea. */
function borrarSiHuerfano($db, $sha)
{
    if (!esSha($sha)) {
        return false;
    }
    $st = $db->prepare('SELECT (SELECT COUNT(*) FROM vt_version_archivos WHERE sha = ?) + (SELECT COUNT(*) FROM vt_tarea_archivos WHERE sha = ?)');
    $st->execute([$sha, $sha]);
    return (int) $st->fetchColumn() === 0 && @unlink(rutaArchivo($sha));
}
function borrarArchivosDeTareas($db, array $ids)
{
    if (!$ids) {
        return;
    }
    $marcas = implode(',', array_fill(0, count($ids), '?'));
    $st = $db->prepare('SELECT DISTINCT sha FROM vt_tarea_archivos WHERE tarea_id IN (' . $marcas . ')');
    $st->execute(array_values($ids));
    $shas = $st->fetchAll(PDO::FETCH_COLUMN);
    $db->prepare('DELETE FROM vt_tarea_archivos WHERE tarea_id IN (' . $marcas . ')')->execute(array_values($ids));
    foreach ($shas as $s) {
        borrarSiHuerfano($db, $s);
    }
}
function quedaOtroAdmin($db, $sin)
{
    $st = $db->prepare('SELECT COUNT(*) FROM vt_usuarios WHERE es_admin = 1 AND activo = 1 AND id <> ?');
    $st->execute([$sin]);
    return (int) $st->fetchColumn() > 0;
}
function colorLibre($db)
{
    $usados = array_map('intval', $db->query('SELECT color FROM vt_usuarios WHERE activo = 1 AND color IS NOT NULL')->fetchAll(PDO::FETCH_COLUMN));
    for ($c = 6; $c <= 12; $c++) {
        if (!in_array($c, $usados, true)) {
            return $c;
        }
    }
    return 6 + ((int) $db->query('SELECT COUNT(*) FROM vt_usuarios')->fetchColumn() % 7);
}
function registrar($db, $proyectoId, $usuario, $tipo, $extra = [])
{
    $db->prepare('INSERT INTO vt_actividad (proyecto_id, usuario, tipo, de, a, n, detalle, fecha) VALUES (?, ?, ?, ?, ?, ?, ?, ?)')->execute([
        $proyectoId, $usuario, $tipo,
        isset($extra['de']) ? texto($extra['de'], 40) : null,
        isset($extra['a']) ? texto($extra['a'], 60) : null,
        isset($extra['n']) ? (int) $extra['n'] : null,
        isset($extra['detalle']) ? texto($extra['detalle'], 400) : null,
        ahora(),
    ]);
}
function entero($v)
{
    return $v === null ? null : (int) $v;
}
function mapProyecto($r)
{
    $p = [
        'id' => $r['id'], 'nombre' => $r['nombre'], 'descripcion' => (string) $r['descripcion'],
        'estado' => $r['estado'], 'estadoDesde' => entero($r['estado_desde']), 'encargado' => $r['encargado'],
        'prioridad' => $r['prioridad'], 'entrega' => $r['entrega'],
        'horasEstimadas' => $r['horas_estimadas'] === null ? null : (float) $r['horas_estimadas'],
        'paginaInicio' => $r['pagina_inicio'], 'creadoPor' => $r['creado_por'], 'clienteId' => isset($r['cliente_id']) ? $r['cliente_id'] : null,
        'creado' => (int) $r['creado'], 'actualizado' => (int) $r['actualizado'], 'version' => null,
    ];
    if (!empty($r['v_id'])) {
        $p['version'] = ['id' => $r['v_id'], 'n' => (int) $r['v_n'], 'entrada' => $r['v_entrada'], 'archivos' => (int) $r['v_archivos'], 'bytes' => (int) $r['v_bytes'], 'fecha' => (int) $r['v_fecha'], 'por' => $r['v_por'], 'nombreZip' => $r['v_zip']];
    }
    return $p;
}
function mapNota($r)
{
    return ['id' => $r['id'], 'proyectoId' => $r['proyecto_id'], 'autor' => $r['autor'], 'texto' => $r['texto'], 'creada' => (int) $r['creada'], 'resuelta' => (int) $r['resuelta'] === 1, 'resueltaPor' => $r['resuelta_por'], 'resueltaEn' => entero($r['resuelta_en']), 'pagina' => $r['pagina'], 'versionId' => $r['version_id'], 'versionN' => entero($r['version_n'])];
}
function mapTiempo($r)
{
    return ['id' => $r['id'], 'proyectoId' => (string) $r['proyecto_id'] !== '' ? $r['proyecto_id'] : null, 'tareaId' => isset($r['tarea_id']) && (string) $r['tarea_id'] !== '' ? $r['tarea_id'] : null, 'miembro' => $r['miembro'], 'minutos' => (int) $r['minutos'], 'fecha' => $r['fecha'], 'inicio' => entero($r['inicio']), 'fin' => entero($r['fin']), 'nota' => (string) $r['nota'], 'origen' => $r['origen'], 'creado' => (int) $r['creado'], 'por' => $r['por']];
}
function mapActividad($r)
{
    return ['id' => (string) $r['id'], 'proyectoId' => $r['proyecto_id'], 'usuario' => $r['usuario'], 'tipo' => $r['tipo'], 'de' => $r['de'], 'a' => $r['a'], 'n' => entero($r['n']), 'detalle' => $r['detalle'], 'fecha' => (int) $r['fecha']];
}
/* Menos de 30 segundos es un clic por error y no se guarda; más de 12 horas se marca como cronómetro olvidado. */
function detenerCronoDe($db, $miembro, $fecha, $minimo = 30)
{
    $st = $db->prepare('SELECT * FROM vt_cronometros WHERE miembro = ?');
    $st->execute([$miembro]);
    $c = $st->fetch();
    if (!$c) {
        return null;
    }
    $inicio = (int) $c['inicio'];
    $fin = ahora();
    $seg = (int) floor(($fin - $inicio) / 1000);
    $min = $seg >= $minimo ? min(720, max(1, (int) round($seg / 60))) : 0;
    $pid = (string) $c['proyecto_id'];
    $tid = isset($c['tarea_id']) && (string) $c['tarea_id'] !== '' ? $c['tarea_id'] : null;
    $tiempo = null;
    if ($min >= 1) {
        $id = nuevoId('t');
        $dia = esFecha($fecha) ? $fecha : date('Y-m-d', intdiv($inicio, 1000));
        $nota = $seg > 43200 ? 'Cronómetro olvidado: revisa estas horas' : '';
        $db->prepare('INSERT INTO vt_tiempos (id, proyecto_id, tarea_id, miembro, minutos, fecha, inicio, fin, nota, origen, creado, por) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)')
            ->execute([$id, $pid, $tid, $miembro, $min, $dia, $inicio, $fin, $nota, 'cronometro', $fin, $miembro]);
        $tiempo = ['id' => $id, 'proyectoId' => $pid !== '' ? $pid : null, 'tareaId' => $tid, 'miembro' => $miembro, 'minutos' => $min, 'fecha' => $dia, 'inicio' => $inicio, 'fin' => $fin, 'nota' => $nota, 'origen' => 'cronometro', 'creado' => $fin, 'por' => $miembro];
    }
    $db->prepare('DELETE FROM vt_cronometros WHERE miembro = ?')->execute([$miembro]);
    return ['minutos' => $min, 'segundos' => $seg, 'proyectoId' => $pid !== '' ? $pid : null, 'tareaId' => $tid, 'tiempo' => $tiempo];
}

/* ================================================================== CRM, portal del cliente y correo */
$VT_ETAPAS = ['nuevo' => 'Nuevo', 'contactado' => 'Contactado', 'propuesta' => 'Propuesta', 'negociacion' => 'Negociación', 'ganado' => 'Ganado', 'perdido' => 'Perdido'];
$VT_EMPRESAS = ['value' => 'VDN Value', 'brands' => 'VDN Brands', 'valley' => 'VDN Valley'];
$VT_CRM = [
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
        'origen' => ['col' => 'origen', 'tipo' => 'enumnull', 'valores' => ['instagram', 'tiktok', 'anuncios', 'referido', 'web', 'whatsapp', 'base', 'otro']],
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

function correoValido($c)
{
    return is_string($c) && strlen($c) <= 160 && filter_var($c, FILTER_VALIDATE_EMAIL) !== false && strpbrk($c, "\r\n<>\"',;") === false;
}
function cliente($db, $id)
{
    $st = $db->prepare('SELECT * FROM vt_clientes WHERE id = ?');
    $st->execute([(string) $id]);
    $c = $st->fetch();
    if (!$c) {
        fallo('Ese cliente ya no existe.', 404);
    }
    return $c;
}
function crmValor($db, $d, $v)
{
    switch ($d['tipo']) {
        case 'texto':
            return texto($v, $d['max']);
        case 'correo':
            $s = texto($v, 160);
            if ($s !== '' && !correoValido($s)) {
                fallo('El correo no es válido.');
            }
            return $s === '' ? null : $s;
        case 'enum':
            return in_array($v, $d['valores'], true) ? $v : $d['def'];
        case 'enumnull':
            return in_array($v, $d['valores'], true) ? $v : null;
        case 'usuario':
            $u = normUsuario($v);
            return existeUsuario($db, $u) ? $u : null;
        case 'cliente':
            return cliente($db, $v)['id'];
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
function mapCliente($r)
{
    return ['id' => $r['id'], 'nombre' => $r['nombre'], 'contacto' => (string) $r['contacto'], 'cargo' => (string) $r['cargo'], 'telefono' => (string) $r['telefono'],
        'correo' => (string) $r['correo'], 'pais' => $r['pais'], 'ciudad' => (string) $r['ciudad'], 'empresaVdn' => $r['empresa_vdn'], 'tipo' => $r['tipo'],
        'sector' => $r['sector'], 'origen' => $r['origen'], 'encargado' => $r['encargado'], 'web' => (string) $r['web'], 'notas' => (string) $r['notas'],
        'avisos' => (int) $r['avisos'] === 1, 'ultimoContacto' => entero($r['ultimo_contacto']), 'creadoPor' => $r['creado_por'], 'creado' => (int) $r['creado'], 'actualizado' => (int) $r['actualizado']];
}
function mapInteraccion($r)
{
    return ['id' => $r['id'], 'clienteId' => $r['cliente_id'], 'tipo' => $r['tipo'], 'texto' => $r['texto'], 'fecha' => (int) $r['fecha'], 'usuario' => $r['usuario'], 'creado' => (int) $r['creado']];
}
function mapRecordatorio($r)
{
    return ['id' => $r['id'], 'clienteId' => $r['cliente_id'], 'texto' => $r['texto'], 'fecha' => $r['fecha'], 'hora' => (string) $r['hora'], 'encargado' => $r['encargado'],
        'hecho' => (int) $r['hecho'] === 1, 'hechoEn' => entero($r['hecho_en']), 'hechoPor' => $r['hecho_por'], 'creadoPor' => $r['creado_por'], 'creado' => (int) $r['creado'], 'actualizado' => (int) $r['actualizado']];
}
function mapOportunidad($r)
{
    return ['id' => $r['id'], 'clienteId' => $r['cliente_id'], 'titulo' => $r['titulo'], 'etapa' => $r['etapa'], 'valor' => $r['valor'] === null ? null : (float) $r['valor'],
        'moneda' => $r['moneda'], 'empresaVdn' => $r['empresa_vdn'], 'encargado' => $r['encargado'], 'cierre' => $r['cierre'], 'motivo' => (string) $r['motivo'],
        'notas' => (string) $r['notas'], 'etapaDesde' => entero($r['etapa_desde']), 'cerradaEn' => entero($r['cerrada_en']), 'creadoPor' => $r['creado_por'],
        'creado' => (int) $r['creado'], 'actualizado' => (int) $r['actualizado']];
}
function mapPlantilla($r)
{
    return ['id' => $r['id'], 'nombre' => $r['nombre'], 'canal' => $r['canal'], 'asunto' => (string) $r['asunto'], 'texto' => $r['texto'], 'creadoPor' => $r['creado_por'], 'creado' => (int) $r['creado'], 'actualizado' => (int) $r['actualizado']];
}
function mapMensaje($r)
{
    return ['id' => $r['id'], 'proyectoId' => $r['proyecto_id'], 'autorTipo' => $r['autor_tipo'], 'autor' => (string) $r['autor'], 'tipo' => $r['tipo'],
        'versionN' => entero($r['version_n']), 'texto' => $r['texto'], 'fecha' => (int) $r['fecha'], 'leidoEquipo' => (int) $r['leido_equipo'] === 1, 'leidoCliente' => (int) $r['leido_cliente'] === 1];
}
function registrarInteraccion($db, $clienteId, $tipo, $texto, $usuario, $fecha = null)
{
    $t = ahora();
    $db->prepare('INSERT INTO vt_interacciones (id, cliente_id, tipo, texto, fecha, usuario, creado) VALUES (?, ?, ?, ?, ?, ?, ?)')
        ->execute([nuevoId('i'), $clienteId, $tipo, texto($texto, 4000), $fecha === null ? $t : (int) $fecha, $usuario, $t]);
}
function tocarContacto($db, $clienteId, $fecha)
{
    $db->prepare('UPDATE vt_clientes SET ultimo_contacto = ?, actualizado = ? WHERE id = ? AND (ultimo_contacto IS NULL OR ultimo_contacto < ?)')->execute([$fecha, ahora(), $clienteId, $fecha]);
}
function fmtValor($v, $moneda)
{
    return number_format((float) $v, 0, ',', '.') . ' ' . $moneda;
}
function ajuste($db, $clave)
{
    $st = $db->prepare('SELECT valor FROM vt_ajustes WHERE clave = ?');
    $st->execute([$clave]);
    $v = $st->fetchColumn();
    return $v === false ? null : $v;
}
function ponerAjuste($db, $clave, $valor)
{
    $db->prepare('DELETE FROM vt_ajustes WHERE clave = ?')->execute([$clave]);
    if ($valor !== null) {
        $db->prepare('INSERT INTO vt_ajustes (clave, valor) VALUES (?, ?)')->execute([$clave, $valor]);
    }
}
/* Evita mandar muchos correos seguidos sobre lo mismo. */
function avisoPermitido($db, $clave, $minutos)
{
    $k = substr('av_' . $clave, 0, 40);
    $st = $db->prepare('SELECT valor FROM vt_meta WHERE clave = ?');
    $st->execute([$k]);
    $v = $st->fetchColumn();
    $t = ahora();
    if ($v !== false && (int) $v > $t - $minutos * 60000) {
        return false;
    }
    if ($v === false) {
        $db->prepare('INSERT INTO vt_meta (clave, valor) VALUES (?, ?)')->execute([$k, $t]);
    } else {
        $db->prepare('UPDATE vt_meta SET valor = ? WHERE clave = ?')->execute([$t, $k]);
    }
    return true;
}

/* ------------------------------------------------------------ portal: enlaces y sesión */
function urlPanel()
{
    $host = isset($_SERVER['HTTP_HOST']) ? (string) $_SERVER['HTTP_HOST'] : '';
    if (!preg_match('/^[A-Za-z0-9.\-]+(:\d{1,5})?$/', $host)) {
        $host = isset($_SERVER['SERVER_NAME']) ? (string) $_SERVER['SERVER_NAME'] : 'localhost';
    }
    return (esHttps() ? 'https://' : 'http://') . $host . rutaCookie();
}
function tokenAleatorio()
{
    return rtrim(strtr(base64_encode(random_bytes(32)), '+/', '-_'), '=');
}
function crearEnlacePortal($db, $clienteId, $por, $dias, $origen)
{
    $t = ahora();
    $db->prepare('DELETE FROM vt_portal_enlaces WHERE expira IS NOT NULL AND expira < ?')->execute([$t]);
    $tok = tokenAleatorio();
    $db->prepare('INSERT INTO vt_portal_enlaces (token, cliente_id, creado, creado_por, expira, ultimo_uso, usos, origen) VALUES (?, ?, ?, ?, ?, NULL, 0, ?)')
        ->execute([hash('sha256', $tok), $clienteId, $t, $por, $dias > 0 ? $t + $dias * 86400000 : null, $origen]);
    return $tok;
}
function ponerCookiePortal($valor, $expira)
{
    if (PHP_VERSION_ID >= 70300) {
        setcookie(VT_COOKIE_PORTAL, $valor, ['expires' => $expira, 'path' => rutaCookie(), 'secure' => esHttps(), 'httponly' => true, 'samesite' => 'Lax']);
    } else {
        setcookie(VT_COOKIE_PORTAL, $valor, $expira, rutaCookie() . '; samesite=Lax', '', esHttps(), true);
    }
}
function portalActual($db)
{
    static $cache = false;
    if ($cache !== false) {
        return $cache;
    }
    $cache = null;
    $tok = isset($_COOKIE[VT_COOKIE_PORTAL]) ? $_COOKIE[VT_COOKIE_PORTAL] : '';
    if (!is_string($tok) || !preg_match('/^[a-f0-9]{64}$/', $tok)) {
        return null;
    }
    $h = hash('sha256', $tok);
    $st = $db->prepare('SELECT s.token, s.expira, s.visto, s.enlace, c.* FROM vt_portal_sesiones s JOIN vt_clientes c ON c.id = s.cliente_id JOIN vt_portal_enlaces e ON e.token = s.enlace WHERE s.token = ?');
    $st->execute([$h]);
    $r = $st->fetch();
    if (!$r || (int) $r['expira'] < ahora()) {
        return null;
    }
    if ((int) $r['visto'] < ahora() - 60000) {
        $db->prepare('UPDATE vt_portal_sesiones SET visto = ? WHERE token = ?')->execute([ahora(), $h]);
    }
    $cache = $r;
    return $cache;
}
function requerirPortal($db)
{
    $p = portalActual($db);
    if (!$p) {
        fallo('El enlace de tu portal ya no es válido. Pide uno nuevo al equipo.', 403, 'portal');
    }
    return $p;
}
function proyectoDelCliente($db, $id, $clienteId)
{
    $st = $db->prepare('SELECT * FROM vt_proyectos WHERE id = ? AND cliente_id = ?');
    $st->execute([(string) $id, $clienteId]);
    $p = $st->fetch();
    if (!$p) {
        fallo('No se encontró ese proyecto.', 404);
    }
    return $p;
}
function nombreMiembro($db, $id)
{
    static $n = null;
    if ($n === null) {
        $n = [];
        foreach ($db->query('SELECT id, nombre FROM vt_usuarios')->fetchAll() as $u) {
            $n[$u['id']] = $u['nombre'];
        }
    }
    return isset($n[$id]) ? $n[$id] : 'El equipo';
}

/* ------------------------------------------------------------ correo: SMTP propio o mail() */
function claveCifrado($CFG)
{
    return hash('sha256', 'vitrina-correo|' . (isset($CFG['db_clave']) ? $CFG['db_clave'] : '') . '|' . (isset($CFG['db_dsn']) ? $CFG['db_dsn'] : ''), true);
}
function cifrar($texto, $CFG)
{
    if (!function_exists('openssl_encrypt')) {
        return null;
    }
    $iv = random_bytes(12);
    $tag = '';
    $c = openssl_encrypt($texto, 'aes-256-gcm', claveCifrado($CFG), OPENSSL_RAW_DATA, $iv, $tag);
    return $c === false ? null : base64_encode($iv . $tag . $c);
}
function descifrar($b64, $CFG)
{
    $d = base64_decode((string) $b64, true);
    if ($d === false || strlen($d) < 29 || !function_exists('openssl_decrypt')) {
        return '';
    }
    $t = openssl_decrypt(substr($d, 28), 'aes-256-gcm', claveCifrado($CFG), OPENSSL_RAW_DATA, substr($d, 0, 12), substr($d, 12, 16));
    return $t === false ? '' : $t;
}
function cfgCorreo($db, $CFG)
{
    if (isset($CFG['correo']) && is_array($CFG['correo'])) {
        $c = $CFG['correo'];
        $c['desdeConfig'] = true;
    } else {
        $c = json_decode((string) ajuste($db, 'correo'), true);
        if (!is_array($c)) {
            $c = [];
        }
        $c['clave'] = !empty($c['claveCifrada']) ? descifrar($c['claveCifrada'], $CFG) : '';
        $c['desdeConfig'] = false;
    }
    return array_merge(['modo' => 'apagado', 'host' => '', 'puerto' => 465, 'seguridad' => 'ssl', 'usuario' => '', 'clave' => '', 'remitente' => '', 'nombre' => 'VDN Value', 'verificar' => true, 'porHora' => 50], $c);
}
function correoActivo($c)
{
    return in_array($c['modo'], ['smtp', 'mail'], true) && correoValido($c['remitente']) && ($c['modo'] !== 'smtp' || $c['host'] !== '');
}
function limpiarCabecera($s)
{
    return trim(str_replace(["\r", "\n"], ' ', (string) $s));
}
function cabeceraUtf8($s)
{
    return '=?UTF-8?B?' . base64_encode(limpiarCabecera($s)) . '?=';
}
function htmlCorreo($texto, $boton, $enlace, $firma)
{
    $e = function ($s) { return htmlspecialchars((string) $s, ENT_QUOTES, 'UTF-8'); };
    $parrafos = '';
    foreach (preg_split('/\n{2,}/', trim($texto)) as $p) {
        $parrafos .= '<p style="margin:0 0 14px;font-size:15px;line-height:1.55;color:#262b33">' . nl2br($e($p)) . '</p>';
    }
    $btn = $enlace ? '<p style="margin:22px 0 8px"><a href="' . $e($enlace) . '" style="display:inline-block;background:#12151a;color:#ffffff;text-decoration:none;font-weight:600;font-size:15px;padding:12px 22px;border-radius:999px">' . $e($boton) . '</a></p><p style="margin:0 0 14px;font-size:12px;color:#646e7c;word-break:break-all">' . $e($enlace) . '</p>' : '';
    return '<!doctype html><html><body style="margin:0;background:#e8ebf0;padding:24px 12px;font-family:-apple-system,Segoe UI,Roboto,Helvetica,Arial,sans-serif">'
        . '<div style="max-width:560px;margin:0 auto;background:#ffffff;border-radius:22px;padding:28px 26px;border:1px solid #dee2e8">'
        . '<p style="margin:0 0 18px;font-weight:800;font-size:18px;letter-spacing:-.02em;color:#12151a">' . $e($firma) . '</p>'
        . $parrafos . $btn
        . '</div><p style="text-align:center;font-size:11px;color:#8a93a1;margin:14px 0 0">Enviado desde la Vitrina de proyectos de ' . $e($firma) . '.</p></body></html>';
}
function mensajeMime($c, $para, $asunto, $texto, $html, $responderA)
{
    $limite = 'vt' . bin2hex(random_bytes(12));
    $dominio = substr(strrchr($c['remitente'], '@'), 1);
    $cab = [
        'Date: ' . date('r'),
        'From: ' . cabeceraUtf8($c['nombre'] !== '' ? $c['nombre'] : 'VDN Value') . ' <' . $c['remitente'] . '>',
        'To: <' . $para . '>',
        'Subject: ' . cabeceraUtf8($asunto),
        'Message-ID: <' . bin2hex(random_bytes(12)) . '@' . $dominio . '>',
        'MIME-Version: 1.0',
        'Content-Type: multipart/alternative; boundary="' . $limite . '"',
    ];
    if ($responderA && correoValido($responderA)) {
        $cab[] = 'Reply-To: <' . $responderA . '>';
    }
    $cuerpo = '--' . $limite . "\r\nContent-Type: text/plain; charset=UTF-8\r\nContent-Transfer-Encoding: base64\r\n\r\n" . chunk_split(base64_encode($texto))
        . '--' . $limite . "\r\nContent-Type: text/html; charset=UTF-8\r\nContent-Transfer-Encoding: base64\r\n\r\n" . chunk_split(base64_encode($html))
        . '--' . $limite . "--\r\n";
    return [$cab, $cuerpo];
}
function smtpEnviar($c, $para, $cab, $cuerpo)
{
    $host = $c['host'];
    $puerto = (int) $c['puerto'] ?: 465;
    $seg = in_array($c['seguridad'], ['ssl', 'tls', 'ninguna'], true) ? $c['seguridad'] : 'ssl';
    $verificar = !isset($c['verificar']) || $c['verificar'];
    $ctx = stream_context_create(['ssl' => ['verify_peer' => $verificar, 'verify_peer_name' => $verificar, 'allow_self_signed' => !$verificar, 'SNI_enabled' => true, 'peer_name' => $host]]);
    $fp = @stream_socket_client(($seg === 'ssl' ? 'ssl://' : 'tcp://') . $host . ':' . $puerto, $errno, $errstr, 12, STREAM_CLIENT_CONNECT, $ctx);
    if (!$fp) {
        throw new RuntimeException('No se pudo conectar con el servidor de correo ' . $host . ':' . $puerto . ($errstr ? ' (' . $errstr . ')' : '') . '.');
    }
    stream_set_timeout($fp, 20);
    $leer = function () use ($fp) {
        $r = '';
        while (($l = fgets($fp, 2048)) !== false) {
            $r .= $l;
            if (strlen($l) < 4 || $l[3] !== '-') {
                break;
            }
        }
        return $r;
    };
    $cmd = function ($linea, $esperado) use ($fp, $leer) {
        if ($linea !== null) {
            fwrite($fp, $linea . "\r\n");
        }
        $r = $leer();
        $cod = (int) substr($r, 0, 3);
        if (!in_array($cod, (array) $esperado, true)) {
            throw new RuntimeException('El servidor de correo respondió: ' . trim(preg_replace('/\s+/', ' ', $r)));
        }
        return $r;
    };
    try {
        $cmd(null, 220);
        $yo = preg_replace('/[^A-Za-z0-9.\-]/', '', isset($_SERVER['SERVER_NAME']) ? $_SERVER['SERVER_NAME'] : 'localhost') ?: 'localhost';
        $ehlo = $cmd('EHLO ' . $yo, 250);
        if ($seg === 'tls') {
            $cmd('STARTTLS', 220);
            $metodo = STREAM_CRYPTO_METHOD_TLS_CLIENT;
            if (defined('STREAM_CRYPTO_METHOD_TLSv1_2_CLIENT')) {
                $metodo |= STREAM_CRYPTO_METHOD_TLSv1_2_CLIENT;
            }
            if (defined('STREAM_CRYPTO_METHOD_TLSv1_3_CLIENT')) {
                $metodo |= STREAM_CRYPTO_METHOD_TLSv1_3_CLIENT;
            }
            if (!@stream_socket_enable_crypto($fp, true, $metodo)) {
                throw new RuntimeException('No se pudo cifrar la conexión con el servidor de correo (STARTTLS).');
            }
            $ehlo = $cmd('EHLO ' . $yo, 250);
        }
        if ($c['usuario'] !== '') {
            if (preg_match('/AUTH[ =][^\r\n]*LOGIN/i', $ehlo) || !preg_match('/AUTH[ =][^\r\n]*PLAIN/i', $ehlo)) {
                $cmd('AUTH LOGIN', 334);
                $cmd(base64_encode($c['usuario']), 334);
                $cmd(base64_encode($c['clave']), 235);
            } else {
                $cmd('AUTH PLAIN ' . base64_encode("\0" . $c['usuario'] . "\0" . $c['clave']), 235);
            }
        }
        $cmd('MAIL FROM:<' . $c['remitente'] . '>', 250);
        $cmd('RCPT TO:<' . $para . '>', [250, 251]);
        $cmd('DATA', 354);
        fwrite($fp, implode("\r\n", $cab) . "\r\n\r\n" . $cuerpo . "\r\n.\r\n");
        $cmd(null, 250);
        try {
            $cmd('QUIT', 221);
        } catch (Throwable $e) {
            /* algunos servidores cierran sin responder */
        }
    } finally {
        fclose($fp);
    }
}
/* Envía un correo. Devuelve 'enviado', 'apagado' o lanza una excepción con el motivo. */
function enviarCorreoA($db, $CFG, $para, $asunto, $texto, $boton = '', $enlace = '', $firma = 'VDN Value', $responderA = null)
{
    $c = cfgCorreo($db, $CFG);
    if (!correoActivo($c)) {
        return 'apagado';
    }
    if (!correoValido($para)) {
        throw new RuntimeException('El correo del destinatario no es válido.');
    }
    $cuerpoTexto = $texto . ($enlace ? "\n\n" . $boton . ': ' . $enlace : '');
    list($cab, $cuerpo) = mensajeMime($c, $para, $asunto, $cuerpoTexto, htmlCorreo($texto, $boton, $enlace, $firma), $responderA);
    try {
        if ($c['modo'] === 'mail') {
            $sinPara = array_values(array_filter($cab, function ($h) { return stripos($h, 'To:') !== 0 && stripos($h, 'Subject:') !== 0; }));
            if (!function_exists('mail') || !@mail($para, cabeceraUtf8($asunto), $cuerpo, implode("\r\n", $sinPara), '-f' . $c['remitente'])) {
                throw new RuntimeException('La función mail() de PHP no pudo enviar el correo.');
            }
        } else {
            smtpEnviar($c, $para, $cab, $cuerpo);
        }
        ponerAjuste($db, 'correo_estado', json_encode(['ok' => ahora()]));
        return 'enviado';
    } catch (Throwable $e) {
        ponerAjuste($db, 'correo_estado', json_encode(['error' => $e->getMessage(), 'fecha' => ahora()], JSON_UNESCAPED_UNICODE));
        error_log('Vitrina, correo: ' . $e->getMessage());
        throw $e;
    }
}
/* Un aviso que no debe frenar lo demás: si falla, queda registrado y sigue. */
function avisar($db, $CFG, $para, $asunto, $texto, $boton = '', $enlace = '', $firma = 'VDN Value', $responderA = null)
{
    try {
        return enviarCorreoA($db, $CFG, $para, $asunto, $texto, $boton, $enlace, $firma, $responderA);
    } catch (Throwable $e) {
        return 'error';
    }
}
function correosEquipo($db, $proyecto)
{
    $lista = [];
    if (!empty($proyecto['encargado'])) {
        $st = $db->prepare('SELECT correo FROM vt_usuarios WHERE id = ?');
        $st->execute([$proyecto['encargado']]);
        $c = $st->fetchColumn();
        if ($c && correoValido($c)) {
            $lista[] = $c;
        }
    }
    if (!$lista) {
        foreach ($db->query('SELECT correo FROM vt_usuarios WHERE es_admin = 1')->fetchAll(PDO::FETCH_COLUMN) as $c) {
            if ($c && correoValido($c)) {
                $lista[] = $c;
            }
        }
    }
    return array_values(array_unique($lista));
}
function primerNombre($cli)
{
    $t = trim((string) $cli['contacto']);
    return $t !== '' ? preg_split('/\s+/', $t)[0] : $cli['nombre'];
}
/* Avisa al cliente por correo (si lo tiene activado) con un enlace nuevo a su portal. */
function avisarCliente($db, $CFG, $cli, $clave, $minutos, $asunto, $texto, $boton)
{
    global $VT_EMPRESAS;
    if (!(int) $cli['avisos'] || !correoValido((string) $cli['correo']) || !correoActivo(cfgCorreo($db, $CFG))) {
        return 'apagado';
    }
    if ($clave && !avisoPermitido($db, $clave, $minutos)) {
        return 'esperando';
    }
    $tok = crearEnlacePortal($db, $cli['id'], null, 30, 'correo');
    $firma = isset($VT_EMPRESAS[$cli['empresa_vdn']]) ? $VT_EMPRESAS[$cli['empresa_vdn']] : 'VDN Value';
    $r = avisar($db, $CFG, $cli['correo'], $asunto, str_replace('{nombre}', primerNombre($cli), $texto), $boton, urlPanel() . '#acceso=' . $tok, $firma);
    if ($r === 'enviado') {
        registrarInteraccion($db, $cli['id'], 'sistema', 'Correo automático: «' . $asunto . '».', null);
    }
    return $r;
}
function datosCrm($db, $CFG)
{
    $t = ahora();
    $noLeidos = [];
    foreach ($db->query("SELECT proyecto_id, COUNT(*) AS n FROM vt_mensajes WHERE autor_tipo = 'cliente' AND leido_equipo = 0 GROUP BY proyecto_id")->fetchAll() as $r) {
        $noLeidos[$r['proyecto_id']] = (int) $r['n'];
    }
    $st = $db->prepare('SELECT * FROM vt_recordatorios WHERE hecho = 0 OR hecho_en > ? ORDER BY fecha');
    $st->execute([$t - 60 * 86400000]);
    return [
        'clientes' => array_map('mapCliente', $db->query('SELECT * FROM vt_clientes ORDER BY actualizado DESC')->fetchAll()),
        'interacciones' => array_map('mapInteraccion', $db->query('SELECT * FROM vt_interacciones ORDER BY fecha DESC LIMIT 400')->fetchAll()),
        'recordatorios' => array_map('mapRecordatorio', $st->fetchAll()),
        'oportunidades' => array_map('mapOportunidad', $db->query('SELECT * FROM vt_oportunidades ORDER BY actualizado DESC')->fetchAll()),
        'plantillas' => array_map('mapPlantilla', $db->query('SELECT * FROM vt_plantillas ORDER BY nombre')->fetchAll()),
        'noLeidos' => (object) $noLeidos,
        'correo' => ['activo' => correoActivo(cfgCorreo($db, $CFG)), 'porHora' => porHora(cfgCorreo($db, $CFG))],
        'manychat' => resumenManychat($db, $CFG),
    ];
}
function portalResumen($db)
{
    $p = portalActual($db);
    return $p ? ['cliente' => $p['nombre'], 'contacto' => (string) $p['contacto']] : null;
}

/* ================================================================== Base de datos de negocios y campañas */
$VT_ESTADOS_BD = ['nuevo', 'contactado', 'respondio', 'interesado', 'descartado', 'baja', 'cliente'];
define('VT_MAX_DEST', 1000);

function marcarCambioBd($db)
{
    $db->exec("UPDATE vt_meta SET valor = valor + 1 WHERE clave = 'bd'");
}
function versionBd($db)
{
    return (int) $db->query("SELECT valor FROM vt_meta WHERE clave = 'bd'")->fetchColumn();
}
function soloDigitos($v)
{
    return preg_replace('/\D+/', '', is_scalar($v) ? (string) $v : '');
}
function urlHttps($v, $max = 300)
{
    $u = texto($v, $max);
    return preg_match('#^https://[^\s<>"\']+$#i', $u) ? $u : '';
}
function campo($a, $k, $def = '')
{
    return is_array($a) && isset($a[$k]) ? $a[$k] : $def;
}
/* Texto que cumple un patrón, o el valor por defecto. */
function campoSi($a, $k, $patron, $def)
{
    $v = campo($a, $k, null);
    return is_string($v) && preg_match($patron, $v) ? $v : $def;
}
/* Un negocio que llega del panel: solo los campos conocidos, cada uno con su tamaño máximo. */
function limpiarNegocio($n)
{
    if (!is_array($n)) {
        return null;
    }
    $id = campoSi($n, 'id', '/^n[a-z0-9]{4,38}$/', null);
    $nombre = texto(campo($n, 'nombre'), 200);
    if (!$id || $nombre === '') {
        return null;
    }
    $tels = [];
    if (is_array(campo($n, 'telefonos', null))) {
        foreach (array_slice($n['telefonos'], 0, 6) as $t) {
            $d = substr(soloDigitos($t), 0, 15);
            if (strlen($d) >= 6) {
                $tels[] = $d;
            }
        }
    }
    $wa = substr(soloDigitos(campo($n, 'whatsapp')), 0, 15);
    $email = texto(campo($n, 'email'), 160);
    $ig = texto(campo($n, 'instagram'), 60);
    $pais = campoSi($n, 'pais', '/^[A-Z]{2}$/', 'ES');
    return [
        'id' => $id, 'nombre' => $nombre,
        'categoria' => texto(campo($n, 'categoria'), 120), 'sector' => texto(campo($n, 'sector'), 120),
        'direccion' => texto(campo($n, 'direccion'), 300), 'localidad' => texto(campo($n, 'localidad'), 100),
        'zona' => texto(campo($n, 'zona'), 100), 'pais' => $pais,
        'telefono' => texto(campo($n, 'telefono'), 160), 'telefonos' => array_values(array_unique($tels)),
        'whatsapp' => strlen($wa) >= 8 ? $wa : '',
        'email' => correoValido($email) ? $email : '',
        'web' => urlHttps(campo($n, 'web')),
        'instagram' => preg_match('/^[A-Za-z0-9._]{1,60}$/', $ig) ? $ig : '',
        'facebook' => urlHttps(campo($n, 'facebook')),
        'otras' => texto(campo($n, 'otras'), 400), 'fuente' => texto(campo($n, 'fuente'), 300),
        'notasFuente' => texto(campo($n, 'notasFuente'), 500), 'verificar' => !empty($n['verificar']),
    ];
}
function sqlNegocios()
{
    return 'SELECT n.id, n.lote_id, n.datos, e.estado, e.zona AS e_zona, e.notas, e.ultimo_contacto, e.cliente_id, e.respuesta, e.respuesta_texto, e.respuesta_via, e.respuesta_campana FROM vt_negocios n LEFT JOIN vt_bd_estados e ON e.negocio_id = n.id';
}
/* Los datos del archivo más lo que cambia el equipo (estado, zona, notas, último contacto). */
function mapNegocio($r)
{
    $n = json_decode((string) $r['datos'], true);
    if (!is_array($n)) {
        return null;
    }
    $n['id'] = $r['id'];
    $n['lote'] = $r['lote_id'];
    if (!isset($n['telefonos']) || !is_array($n['telefonos'])) {
        $n['telefonos'] = [];
    }
    if ($r['estado'] !== null) {
        $n['estado'] = $r['estado'];
    }
    if ($r['e_zona'] !== null && $r['e_zona'] !== '') {
        $n['zona'] = $r['e_zona'];
    }
    if ($r['notas'] !== null) {
        $n['notas'] = $r['notas'];
    }
    if ($r['ultimo_contacto'] !== null) {
        $n['ultimoContacto'] = (int) $r['ultimo_contacto'];
    }
    if ($r['cliente_id'] !== null) {
        $n['clienteId'] = $r['cliente_id'];
    }
    /* Respondió a una campaña: es un prospecto. */
    if (isset($r['respuesta']) && $r['respuesta'] !== null) {
        $n['respuesta'] = (int) $r['respuesta'];
        $n['respuestaTexto'] = (string) $r['respuesta_texto'];
        $n['respuestaVia'] = $r['respuesta_via'] ? $r['respuesta_via'] : 'manual';
        $n['respuestaCampana'] = $r['respuesta_campana'];
    }
    return $n;
}
function negocioCompleto($db, $id)
{
    $st = $db->prepare(sqlNegocios() . ' WHERE n.id = ?');
    $st->execute([(string) $id]);
    $r = $st->fetch();
    return $r ? mapNegocio($r) : null;
}
function mapCampana($r)
{
    return [
        'id' => $r['id'], 'nombre' => $r['nombre'], 'canal' => $r['canal'], 'empresaVdn' => $r['empresa_vdn'], 'asunto' => (string) $r['asunto'],
        'texto' => $r['texto'], 'filtro' => (string) $r['filtro'], 'total' => (int) $r['total'], 'enviados' => (int) $r['enviados'],
        'saltados' => (int) $r['saltados'] + (int) $r['errores'], 'errores' => (int) $r['errores'], 'estado' => $r['estado'],
        'creada' => (int) $r['creada'], 'actualizado' => (int) $r['actualizado'], 'por' => $r['por'],
        'via' => isset($r['via']) && $r['via'] ? $r['via'] : 'panel', 'respuestas' => isset($r['respuestas']) ? (int) $r['respuestas'] : 0,
    ];
}
function campana($db, $id)
{
    $st = $db->prepare('SELECT * FROM vt_campanas WHERE id = ?');
    $st->execute([(string) $id]);
    $c = $st->fetch();
    if (!$c) {
        fallo('Esa campaña ya no existe.', 404);
    }
    return $c;
}
function porHora($c)
{
    $n = isset($c['porHora']) && is_numeric($c['porHora']) ? (int) $c['porHora'] : 50;
    return max(1, min(1000, $n));
}
function datosBd($db, $CFG)
{
    $bajas = array_flip($db->query("SELECT destino FROM vt_bajas WHERE canal = 'correo'")->fetchAll(PDO::FETCH_COLUMN));
    $negocios = [];
    foreach ($db->query(sqlNegocios())->fetchAll() as $r) {
        $n = mapNegocio($r);
        if (!$n) {
            continue;
        }
        if (!empty($n['email']) && isset($bajas[destinoBaja('correo', $n['email'])])) {
            $n['bajaCorreo'] = true;
        }
        $negocios[] = $n;
    }
    $lotes = array_map(function ($r) {
        return ['id' => $r['id'], 'nombre' => $r['nombre'], 'localidad' => (string) $r['localidad'], 'pais' => $r['pais'], 'filas' => (int) $r['filas'],
            'nuevos' => (int) $r['nuevos'], 'actualizados' => (int) $r['actualizados'], 'listo' => (int) $r['listo'] === 1, 'fecha' => (int) $r['fecha'], 'por' => $r['por']];
    }, $db->query('SELECT * FROM vt_bd_lotes ORDER BY fecha')->fetchAll());
    $campanas = array_map('mapCampana', $db->query('SELECT * FROM vt_campanas ORDER BY actualizado DESC LIMIT 200')->fetchAll());
    $c = cfgCorreo($db, $CFG);
    return ['v' => versionBd($db), 'lotes' => $lotes, 'negocios' => $negocios, 'campanas' => $campanas, 'correo' => ['activo' => correoActivo($c), 'porHora' => porHora($c)]];
}
/* Estado del negocio (lo que cambia el equipo): se crea la primera vez y después se actualiza.
   Solo se tocan las columnas que llegan en $campos. */
function guardarEstadoBd($db, $id, $campos, $usuario)
{
    static $columnas = ['estado', 'zona', 'notas', 'ultimo_contacto', 'cliente_id', 'respuesta', 'respuesta_texto', 'respuesta_via', 'respuesta_campana', 'mc_wa', 'mc_correo'];
    $st = $db->prepare('SELECT COUNT(*) FROM vt_bd_estados WHERE negocio_id = ?');
    $st->execute([$id]);
    $hay = (int) $st->fetchColumn() > 0;
    $st->closeCursor();
    if (!$hay) {
        try {
            $db->prepare("INSERT INTO vt_bd_estados (negocio_id, estado, actualizado, por) VALUES (?, 'nuevo', ?, ?)")->execute([$id, ahora(), $usuario]);
        } catch (Throwable $x) {
            /* otra persona lo creó en ese mismo momento: se actualiza */
        }
    }
    $set = ['actualizado = ?', 'por = ?'];
    $vals = [ahora(), $usuario];
    foreach ($campos as $k => $v) {
        if (in_array($k, $columnas, true)) {
            $set[] = $k . ' = ?';
            $vals[] = $v;
        }
    }
    $vals[] = $id;
    $db->prepare('UPDATE vt_bd_estados SET ' . implode(', ', $set) . ' WHERE negocio_id = ?')->execute($vals);
}
/* Al enviarle algo: pasa a «Contactado» (si estaba sin contactar) y se anota la fecha. */
function marcarContactado($db, $n, $usuario)
{
    $estado = isset($n['estado']) ? $n['estado'] : 'nuevo';
    guardarEstadoBd($db, $n['id'], ['estado' => $estado === 'nuevo' ? 'contactado' : $estado, 'ultimo_contacto' => ahora()], $usuario);
}
/* Respondió a una campaña: pasa a «Respondió» (si nadie lo había gestionado) y queda en Prospectos.
   Devuelve ['nuevo' => true] solo la primera vez que responde a esa campaña. */
function registrarRespuesta($db, $nid, $cid, $txt, $via, $usuario, $cuando = null)
{
    $n = negocioCompleto($db, $nid);
    if (!$n) {
        return null;
    }
    $t = $cuando ? min((int) $cuando, ahora()) : ahora();
    $nuevo = empty($n['respuesta']);
    if ($cid) {
        $st = $db->prepare('UPDATE vt_envios SET respuesta = ? WHERE campana_id = ? AND negocio_id = ? AND respuesta IS NULL');
        $st->execute([$t, $cid, $nid]);
        if ($st->rowCount() > 0) {
            $nuevo = true;
            $db->prepare('UPDATE vt_campanas SET respuestas = (SELECT COUNT(*) FROM vt_envios WHERE campana_id = ? AND respuesta IS NOT NULL) WHERE id = ?')->execute([$cid, $cid]);
        }
    }
    $campos = [];
    if ($nuevo) {
        $campos = ['respuesta' => $t, 'respuesta_via' => $via];
        if ($cid) {
            $campos['respuesta_campana'] = $cid;
        }
        if (in_array(isset($n['estado']) ? $n['estado'] : 'nuevo', ['nuevo', 'contactado'], true)) {
            $campos['estado'] = 'respondio';
        }
    }
    if ($txt !== '') {
        $campos['respuesta_texto'] = texto($txt, 500);
    }
    if ($campos) {
        guardarEstadoBd($db, $nid, $campos, $usuario);
        marcarCambioBd($db);
    }
    return ['nuevo' => $nuevo, 'negocio' => $n];
}
function destinoBaja($canal, $destino)
{
    return $canal === 'correo' ? minusculas(trim((string) $destino)) : soloDigitos($destino);
}
function estaDeBaja($db, $canal, $destino)
{
    $st = $db->prepare('SELECT COUNT(*) FROM vt_bajas WHERE canal = ? AND destino = ?');
    $st->execute([$canal, destinoBaja($canal, $destino)]);
    return (int) $st->fetchColumn() > 0;
}
function anotarBaja($db, $canal, $destino, $origen)
{
    $d = destinoBaja($canal, $destino);
    if ($d === '' || estaDeBaja($db, $canal, $d)) {
        return;
    }
    try {
        $db->prepare('INSERT INTO vt_bajas (canal, destino, fecha, origen) VALUES (?, ?, ?, ?)')->execute([$canal, $d, ahora(), $origen]);
    } catch (Throwable $e) {
        /* ya estaba */
    }
}
function recalcularCampana($db, $cid)
{
    $st = $db->prepare('SELECT estado, COUNT(*) AS n FROM vt_envios WHERE campana_id = ? GROUP BY estado');
    $st->execute([$cid]);
    $k = ['enviado' => 0, 'saltado' => 0, 'baja' => 0, 'error' => 0, 'pendiente' => 0, 'enviando' => 0];
    foreach ($st->fetchAll() as $r) {
        $k[$r['estado']] = (int) $r['n'];
    }
    $pend = $k['pendiente'] + $k['enviando'];
    $db->prepare('UPDATE vt_campanas SET enviados = ?, saltados = ?, errores = ?, estado = ?, actualizado = ? WHERE id = ?')
        ->execute([$k['enviado'], $k['saltado'] + $k['baja'], $k['error'], $pend || $k['error'] ? 'activa' : 'terminada', ahora(), $cid]);
    return ['enviados' => $k['enviado'], 'pendientes' => $pend, 'errores' => $k['error']];
}
/* Variables del mensaje, igual que en el panel. */
function rellenarNegocio($txt, $n, $yo, $equipo)
{
    $zona = (string) campo($n, 'zona');
    $loc = (string) campo($n, 'localidad');
    $v = [
        'negocio' => $n['nombre'], 'nombre' => $n['nombre'], 'empresa' => $n['nombre'], 'categoria' => minusculas((string) campo($n, 'categoria')),
        'zona' => $zona !== '' ? $zona : $loc, 'localidad' => $loc !== '' ? $loc : $zona, 'web' => (string) campo($n, 'web'), 'yo' => $yo, 'equipo' => $equipo,
    ];
    $t = preg_replace_callback('/\{(negocio|nombre|empresa|categoria|zona|localidad|web|yo|equipo)\}/', function ($m) use ($v) {
        return (string) $v[$m[1]];
    }, (string) $txt);
    $t = preg_replace('/[ \t]+\n/', "\n", $t);
    $t = preg_replace('/\n{3,}/', "\n\n", $t);
    return trim($t);
}
/* Correo de campaña: sencillo y personal, con el enlace para darse de baja al pie. */
function htmlCorreoCampana($texto, $firma, $urlBaja)
{
    $e = function ($s) {
        return htmlspecialchars((string) $s, ENT_QUOTES, 'UTF-8');
    };
    $parrafos = '';
    foreach (preg_split('/\n{2,}/', trim($texto)) as $p) {
        $parrafos .= '<p style="margin:0 0 14px;font-size:15px;line-height:1.55;color:#262b33">' . nl2br($e($p)) . '</p>';
    }
    return '<!doctype html><html><body style="margin:0;background:#ffffff;padding:20px 12px;font-family:-apple-system,Segoe UI,Roboto,Helvetica,Arial,sans-serif">'
        . '<div style="max-width:560px;margin:0 auto">' . $parrafos . '</div>'
        . '<p style="max-width:560px;margin:24px auto 0;font-size:11.5px;line-height:1.5;color:#8a93a1">Si prefieres no recibir más correos de ' . $e($firma)
        . ', <a href="' . $e($urlBaja) . '" style="color:#646e7c">date de baja aquí</a>.</p></body></html>';
}
function enviarCorreoCampana($c, $para, $asunto, $texto, $firma, $urlBaja, $responderA)
{
    $c['nombre'] = $firma;
    $pie = "\n\n—\nSi prefieres no recibir más correos de " . $firma . ', date de baja aquí: ' . $urlBaja;
    list($cab, $cuerpo) = mensajeMime($c, $para, $asunto, $texto . $pie, htmlCorreoCampana($texto, $firma, $urlBaja), $responderA);
    $cab[] = 'List-Unsubscribe: <' . $urlBaja . '>';
    $cab[] = 'List-Unsubscribe-Post: List-Unsubscribe=One-Click';
    if ($c['modo'] === 'mail') {
        $sinPara = array_values(array_filter($cab, function ($h) {
            return stripos($h, 'To:') !== 0 && stripos($h, 'Subject:') !== 0;
        }));
        if (!function_exists('mail') || !@mail($para, cabeceraUtf8($asunto), $cuerpo, implode("\r\n", $sinPara), '-f' . $c['remitente'])) {
            throw new RuntimeException('La función mail() de PHP no pudo enviar el correo.');
        }
        return;
    }
    smtpEnviar($c, $para, $cab, $cuerpo);
}
function paginaSimple($titulo, $parrafo, $extra = '')
{
    $e = function ($s) {
        return htmlspecialchars((string) $s, ENT_QUOTES, 'UTF-8');
    };
    return '<!doctype html><html lang="es"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><meta name="robots" content="noindex">'
        . '<title>' . $e($titulo) . '</title><style>body{margin:0;min-height:100vh;display:grid;place-items:center;background:#eef0f4;color:#12151a;font:16px/1.5 -apple-system,Segoe UI,Roboto,Helvetica,Arial,sans-serif;padding:20px;box-sizing:border-box}'
        . 'main{max-width:440px;background:#fff;border:1px solid #dee2e8;border-radius:22px;padding:28px 26px;box-shadow:0 18px 40px -24px rgba(18,21,26,.35)}h1{margin:0 0 10px;font-size:22px;letter-spacing:-.02em}p{margin:0 0 16px;color:#3a414c}'
        . 'button{font:600 15px/1 inherit;border:0;border-radius:999px;background:#12151a;color:#fff;padding:13px 22px;cursor:pointer}@media (prefers-color-scheme:dark){body{background:#0f1115;color:#eef0f4}main{background:#191c22;border-color:#2a2f38}p{color:#b7bdc7}button{background:#eef0f4;color:#12151a}}</style></head>'
        . '<body><main><h1>' . $e($titulo) . '</h1><p>' . $e($parrafo) . '</p>' . $extra . '</main></body></html>';
}
/* Enlace para darse de baja (se abre desde el correo, sin sesión): pide confirmar y lo anota. */
function paginaBaja($db, $metodo)
{
    global $VT_EMPRESAS;
    header('Content-Type: text/html; charset=utf-8');
    header("Content-Security-Policy: default-src 'none'; style-src 'unsafe-inline'; form-action 'self'; base-uri 'none'; frame-ancestors 'none'");
    header('X-Frame-Options: DENY');
    $tok = isset($_GET['t']) ? (string) $_GET['t'] : '';
    $env = null;
    if (preg_match('/^[A-Za-z0-9_-]{40,64}$/', $tok)) {
        $st = $db->prepare('SELECT e.negocio_id, e.destino, c.empresa_vdn FROM vt_envios e LEFT JOIN vt_campanas c ON c.id = e.campana_id WHERE e.token_baja = ?');
        $st->execute([hash('sha256', $tok)]);
        $env = $st->fetch() ?: null;
    }
    if (!$env) {
        http_response_code(404);
        echo paginaSimple('Enlace no válido', 'Este enlace para darse de baja no es válido o ya no existe. Si no quieres recibir más correos, responde al mensaje y te quitamos de la lista.');
        exit;
    }
    $firma = isset($VT_EMPRESAS[(string) $env['empresa_vdn']]) ? $VT_EMPRESAS[$env['empresa_vdn']] : 'VDN Value';
    if ($metodo === 'POST') {
        anotarBaja($db, 'correo', $env['destino'], 'enlace');
        guardarEstadoBd($db, $env['negocio_id'], ['estado' => 'baja'], null);
        marcarCambioBd($db);
        echo paginaSimple('Listo, te diste de baja', 'No volverás a recibir correos de ' . $firma . ' en ' . $env['destino'] . '.');
        exit;
    }
    if (estaDeBaja($db, 'correo', $env['destino'])) {
        echo paginaSimple('Ya estás de baja', 'No volverás a recibir correos de ' . $firma . ' en ' . $env['destino'] . '.');
        exit;
    }
    $accion = htmlspecialchars('api.php?accion=baja&t=' . rawurlencode($tok), ENT_QUOTES, 'UTF-8');
    echo paginaSimple('¿Darte de baja?', 'Dejarás de recibir correos de ' . $firma . ' en ' . $env['destino'] . '.', '<form method="post" action="' . $accion . '"><button type="submit">Sí, darme de baja</button></form>');
    exit;
}

/* ================================================================== ManyChat: campañas por WhatsApp o correo y respuestas */
/* La clave de la API y la del webhook se guardan cifradas (como la contraseña del correo) y nunca vuelven al navegador. */
define('VT_MC_API', 'https://api.manychat.com');

/* Fallo general (clave rechazada, sin conexión, ManyChat caído): frena la campaña. */
class McGeneral extends RuntimeException
{
}
/* ManyChat pidió esperar (demasiadas llamadas seguidas). */
class McEspera extends McGeneral
{
}

function cfgManychat($db, $CFG)
{
    $m = json_decode((string) ajuste($db, 'manychat'), true);
    if (!is_array($m)) {
        $m = [];
    }
    $m = array_merge(['activo' => false, 'claveCifrada' => '', 'flujoWa' => null, 'flujoCorreo' => null, 'campos' => [], 'etiqueta' => '', 'consentimiento' => '', 'porHora' => 60, 'webhookCifrado' => '', 'pagina' => ''], $m);
    if (!is_array($m['campos'])) {
        $m['campos'] = [];
    }
    return $m;
}
function mcClave($m, $CFG)
{
    return !empty($m['claveCifrada']) ? descifrar($m['claveCifrada'], $CFG) : '';
}
function mcFlujo($m, $canal)
{
    $f = $canal === 'whatsapp' ? $m['flujoWa'] : $m['flujoCorreo'];
    return is_array($f) && !empty($f['ns']) ? $f : null;
}
function mcPorHora($m)
{
    $n = isset($m['porHora']) && is_numeric($m['porHora']) ? (int) $m['porHora'] : 60;
    return max(1, min(1000, $n));
}
function mcActivo($m, $CFG)
{
    return !empty($m['activo']) && (mcFlujo($m, 'whatsapp') || mcFlujo($m, 'correo')) && mcClave($m, $CFG) !== '';
}
/* Lo que el panel necesita para ofrecer ManyChat al crear una campaña (sin claves). */
function resumenManychat($db, $CFG)
{
    $m = cfgManychat($db, $CFG);
    if (!mcActivo($m, $CFG)) {
        return null;
    }
    $wa = mcFlujo($m, 'whatsapp');
    $co = mcFlujo($m, 'correo');
    return ['activo' => true, 'whatsapp' => $wa ? $wa['nombre'] : null, 'correo' => $co ? $co['nombre'] : null,
        'campos' => array_keys(array_filter($m['campos'])), 'etiqueta' => (string) $m['etiqueta'], 'porHora' => mcPorHora($m)];
}
function mcUrlWebhook($m, $CFG)
{
    $sec = !empty($m['webhookCifrado']) ? descifrar($m['webhookCifrado'], $CFG) : '';
    return $sec !== '' ? urlPanel() . 'api.php?accion=manychat&clave=' . rawurlencode($sec) : '';
}
/* Los id de ManyChat son números: se envían como número si caben. */
function mcId($id)
{
    $id = (string) $id;
    return ctype_digit($id) && strlen($id) < 19 ? (int) $id : $id;
}
function mcMensajeError($j, $codigo)
{
    $partes = [];
    if (isset($j['message']) && is_string($j['message'])) {
        $partes[] = $j['message'];
    }
    $recorrer = function ($x) use (&$recorrer, &$partes) {
        if (is_string($x)) {
            $partes[] = $x;
            return;
        }
        if (is_array($x)) {
            foreach ($x as $k => $v) {
                if ($k === 'message' || is_int($k) || is_array($v)) {
                    $recorrer($v);
                }
            }
        }
    };
    if (isset($j['details'])) {
        $recorrer($j['details']);
    }
    $partes = array_values(array_unique(array_filter(array_map('trim', $partes))));
    return 'ManyChat: ' . texto($partes ? implode(' · ', array_slice($partes, 0, 3)) : 'error (HTTP ' . $codigo . ').', 240);
}
/* Una llamada a la API de ManyChat. Devuelve «data» o lanza una excepción con un motivo claro. */
function mcLlamar($CFG, $clave, $metodo, $ruta, $datos = null)
{
    $base = isset($CFG['manychat_api']) && is_string($CFG['manychat_api']) && $CFG['manychat_api'] !== '' ? rtrim($CFG['manychat_api'], '/') : VT_MC_API;
    $url = $base . $ruta;
    $cab = ['Authorization: Bearer ' . $clave, 'Accept: application/json'];
    $cuerpo = null;
    if ($metodo === 'POST') {
        $cuerpo = json_encode($datos === null ? new stdClass() : $datos, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
        $cab[] = 'Content-Type: application/json';
    } elseif ($datos) {
        $url .= '?' . http_build_query($datos);
    }
    $codigo = 0;
    if (function_exists('curl_init')) {
        $ch = curl_init($url);
        curl_setopt_array($ch, [CURLOPT_RETURNTRANSFER => true, CURLOPT_TIMEOUT => 20, CURLOPT_CONNECTTIMEOUT => 8, CURLOPT_HTTPHEADER => $cab, CURLOPT_CUSTOMREQUEST => $metodo, CURLOPT_FOLLOWLOCATION => false]);
        if ($cuerpo !== null) {
            curl_setopt($ch, CURLOPT_POSTFIELDS, $cuerpo);
        }
        $resp = curl_exec($ch);
        $codigo = (int) curl_getinfo($ch, CURLINFO_RESPONSE_CODE);
        $falla = curl_error($ch);
        curl_close($ch);
        if ($resp === false) {
            throw new McGeneral('No se pudo conectar con ManyChat (' . texto($falla, 120) . '). Revisa que el hosting permita conexiones salientes.');
        }
    } else {
        $ctx = stream_context_create(['http' => ['method' => $metodo, 'header' => implode("\r\n", $cab), 'content' => $cuerpo === null ? '' : $cuerpo, 'timeout' => 20, 'ignore_errors' => true, 'follow_location' => 0]]);
        $resp = @file_get_contents($url, false, $ctx);
        if ($resp === false) {
            throw new McGeneral('No se pudo conectar con ManyChat. Revisa que el hosting permita conexiones salientes.');
        }
        $lineas = isset($http_response_header) && is_array($http_response_header) ? $http_response_header : [];
        if (isset($lineas[0]) && preg_match('#\s(\d{3})(\s|$)#', $lineas[0], $mm)) {
            $codigo = (int) $mm[1];
        }
    }
    $j = json_decode((string) $resp, true);
    if ($codigo === 401 || $codigo === 403) {
        throw new McGeneral('ManyChat rechazó la clave de la API. Revisa que esté bien copiada y que la cuenta tenga el plan Pro.');
    }
    if ($codigo === 429) {
        throw new McEspera('ManyChat pidió esperar: demasiados envíos seguidos.');
    }
    if (!is_array($j)) {
        throw new McGeneral('ManyChat respondió algo inesperado (HTTP ' . $codigo . '). Inténtalo en unos minutos.');
    }
    if ((isset($j['status']) ? $j['status'] : '') !== 'success') {
        $msg = mcMensajeError($j, $codigo);
        if ($codigo >= 500) {
            throw new McGeneral($msg);
        }
        throw new RuntimeException($msg);
    }
    return isset($j['data']) ? $j['data'] : null;
}
function mcPausa()
{
    usleep(110000);
}
function mcBuscar($CFG, $clave, $canal, $destino)
{
    $q = $canal === 'whatsapp' ? ['phone' => '+' . $destino] : ['email' => $destino];
    try {
        $r = mcLlamar($CFG, $clave, 'GET', '/fb/subscriber/findBySystemField', $q);
    } catch (McGeneral $e) {
        throw $e;
    } catch (RuntimeException $e) {
        return '';
    }
    if (is_array($r) && isset($r['id'])) {
        return (string) $r['id'];
    }
    if (is_array($r) && isset($r[0]) && is_array($r[0]) && isset($r[0]['id'])) {
        return (string) $r[0]['id'];
    }
    return '';
}
/* El contacto del negocio en ManyChat: el que ya guardamos, uno nuevo, o el que ya existía allí.
   Devuelve [id, si ya estaba guardado]. */
function mcContacto($db, $CFG, $m, $clave, $canal, $n, $destino, $usuario)
{
    $col = $canal === 'whatsapp' ? 'mc_wa' : 'mc_correo';
    $st = $db->prepare('SELECT ' . $col . ' FROM vt_bd_estados WHERE negocio_id = ?');
    $st->execute([$n['id']]);
    $id = (string) $st->fetchColumn();
    $st->closeCursor();
    if ($id !== '') {
        return [$id, true];
    }
    $datos = ['first_name' => texto($n['nombre'], 60), 'last_name' => ''];
    if ($canal === 'whatsapp') {
        $datos['whatsapp_phone'] = '+' . $destino;
    } else {
        $datos['email'] = $destino;
        $datos['has_opt_in_email'] = true;
    }
    if (trim((string) $m['consentimiento']) !== '') {
        $datos['consent_phrase'] = texto($m['consentimiento'], 250);
    }
    try {
        $r = mcLlamar($CFG, $clave, 'POST', '/fb/subscriber/createSubscriber', $datos);
        $id = is_array($r) && isset($r['id']) ? (string) $r['id'] : '';
    } catch (McGeneral $e) {
        throw $e;
    } catch (RuntimeException $e) {
        if (!preg_match('/already|exist/i', $e->getMessage())) {
            throw $e;
        }
        mcPausa();
        $id = mcBuscar($CFG, $clave, $canal, $destino);
        if ($id === '') {
            throw new RuntimeException('Ese contacto ya existe en ManyChat, pero no se encontró por su ' . ($canal === 'whatsapp' ? 'teléfono' : 'correo') . '.');
        }
    }
    if ($id === '') {
        throw new RuntimeException('ManyChat no devolvió el contacto creado.');
    }
    guardarEstadoBd($db, $n['id'], [$col => $id], $usuario);
    return [$id, false];
}
/* Un negocio de la campaña: contacto, datos del negocio, etiqueta y el flujo. Devuelve el id del contacto. */
function mcEnviarUno($db, $CFG, $m, $clave, $cam, $n, $destino, $usuario)
{
    $zona = (string) campo($n, 'zona');
    $vals = ['negocio' => texto($n['nombre'], 200), 'zona' => $zona !== '' ? $zona : (string) campo($n, 'localidad'), 'categoria' => (string) campo($n, 'categoria')];
    for ($intento = 0; ; $intento++) {
        list($id, $guardado) = mcContacto($db, $CFG, $m, $clave, $cam['canal'], $n, $destino, $usuario);
        try {
            foreach ($m['campos'] as $k => $campoMc) {
                if (!is_string($campoMc) || $campoMc === '' || !isset($vals[$k]) || $vals[$k] === '') {
                    continue;
                }
                mcPausa();
                mcLlamar($CFG, $clave, 'POST', '/fb/subscriber/setCustomFieldByName', ['subscriber_id' => mcId($id), 'field_name' => $campoMc, 'field_value' => $vals[$k]]);
            }
            if ((string) $m['etiqueta'] !== '') {
                mcPausa();
                try {
                    mcLlamar($CFG, $clave, 'POST', '/fb/subscriber/addTagByName', ['subscriber_id' => mcId($id), 'tag_name' => $m['etiqueta']]);
                } catch (McGeneral $e) {
                    throw $e;
                } catch (RuntimeException $e) {
                    /* la etiqueta solo sirve para ordenar en ManyChat: no frena el envío */
                }
            }
            mcPausa();
            mcLlamar($CFG, $clave, 'POST', '/fb/sending/sendFlow', ['subscriber_id' => mcId($id), 'flow_ns' => $cam['flujo']]);
            return $id;
        } catch (McGeneral $e) {
            throw $e;
        } catch (RuntimeException $e) {
            /* El contacto guardado ya no está en ManyChat (lo borraron allí): se crea de nuevo, una vez. */
            if ($intento === 0 && $guardado && preg_match('/subscriber|contact|user/i', $e->getMessage()) && preg_match('/not found|not exist|doesn.t exist|deleted|no existe/i', $e->getMessage())) {
                guardarEstadoBd($db, $n['id'], [$cam['canal'] === 'whatsapp' ? 'mc_wa' : 'mc_correo' => null], $usuario);
                mcPausa();
                continue;
            }
            throw $e;
        }
    }
}
function mcFechaMs($v)
{
    if (is_numeric($v)) {
        $n = (int) $v;
        return $n > 100000000000 ? $n : $n * 1000;
    }
    $t = is_string($v) && $v !== '' ? strtotime($v) : false;
    return $t ? $t * 1000 : 0;
}
/* Turno para revisar respuestas: si dos paneles preguntan a la vez, solo uno llama a ManyChat. */
function mcTomarTurno($db, $ventana)
{
    $t = ahora();
    $st = $db->prepare("UPDATE vt_meta SET valor = ? WHERE clave = 'mc_revision' AND valor < ?");
    $st->execute([$t, $t - $ventana]);
    if ($st->rowCount() > 0) {
        return true;
    }
    if ((int) $db->query("SELECT COUNT(*) FROM vt_meta WHERE clave = 'mc_revision'")->fetchColumn()) {
        return false;
    }
    try {
        $db->prepare("INSERT INTO vt_meta (clave, valor) VALUES ('mc_revision', ?)")->execute([$t]);
        return true;
    } catch (Throwable $e) {
        return false;
    }
}
function metaValor($db, $clave)
{
    $st = $db->prepare('SELECT valor FROM vt_meta WHERE clave = ?');
    $st->execute([$clave]);
    $v = $st->fetchColumn();
    return $v === false ? null : (int) $v;
}
function ponerMeta($db, $clave, $valor)
{
    if (metaValor($db, $clave) === null) {
        $db->prepare('INSERT INTO vt_meta (clave, valor) VALUES (?, ?)')->execute([$clave, (int) $valor]);
    } else {
        $db->prepare('UPDATE vt_meta SET valor = ? WHERE clave = ?')->execute([(int) $valor, $clave]);
    }
}
/* El negocio de un contacto de ManyChat: por su id, su WhatsApp o su correo. */
function mcNegocioDe($db, $sid, $wa, $email)
{
    if ($sid !== '') {
        $st = $db->prepare('SELECT negocio_id FROM vt_bd_estados WHERE mc_wa = ? OR mc_correo = ? LIMIT 1');
        $st->execute([$sid, $sid]);
        $x = $st->fetchColumn();
        if ($x) {
            return $x;
        }
        $st = $db->prepare('SELECT negocio_id FROM vt_envios WHERE mc_id = ? ORDER BY fecha DESC LIMIT 1');
        $st->execute([$sid]);
        $x = $st->fetchColumn();
        if ($x) {
            return $x;
        }
    }
    /* Con el mismo móvil o correo en varios negocios, gana el que recibió algo por ManyChat. */
    if (strlen($wa) >= 8) {
        $st = $db->prepare('SELECT n.id FROM vt_negocios n LEFT JOIN vt_envios e ON e.negocio_id = n.id AND e.auto = 2 WHERE n.whatsapp = ? ORDER BY e.fecha IS NULL, e.fecha DESC LIMIT 1');
        $st->execute([$wa]);
        $x = $st->fetchColumn();
        if ($x) {
            return $x;
        }
    }
    if (correoValido($email)) {
        $st = $db->prepare('SELECT n.id FROM vt_negocios n LEFT JOIN vt_envios e ON e.negocio_id = n.id AND e.auto = 2 WHERE LOWER(n.email) = ? ORDER BY e.fecha IS NULL, e.fecha DESC LIMIT 1');
        $st->execute([minusculas($email)]);
        $x = $st->fetchColumn();
        if ($x) {
            return $x;
        }
    }
    return null;
}
function esPalabraBaja($txt)
{
    return preg_match('/^\s*(baja|stop|parar|unsubscribe|darme de baja|no me escrib\w*( m[aá]s)?)\s*[.!]*\s*$/iu', (string) $txt) === 1;
}
/* Lo que llega de ManyChat (acción «Solicitud externa» con los datos completos del contacto). */
function mcWebhook($db, $CFG, $P)
{
    $c = $P;
    foreach (['contacto', 'contact', 'subscriber', 'suscriptor', 'data', 'datos'] as $k) {
        if (isset($P[$k]) && is_array($P[$k])) {
            $c = $P[$k];
            break;
        }
    }
    $sid = substr(soloDigitos(campo($c, 'id', campo($c, 'subscriber_id', campo($P, 'subscriber_id', '')))), 0, 30);
    $wa = substr(soloDigitos(campo($c, 'whatsapp_phone', campo($c, 'phone', campo($P, 'telefono', '')))), 0, 15);
    $email = minusculas(texto(campo($c, 'email', campo($P, 'correo', '')), 160));
    $txt = '';
    foreach ([campo($P, 'texto', null), campo($P, 'text', null), campo($P, 'mensaje', null), campo($P, 'message', null), campo($c, 'last_input_text', null)] as $x) {
        if (is_string($x) && trim($x) !== '') {
            $txt = texto($x, 500);
            break;
        }
    }
    $nid = mcNegocioDe($db, $sid, $wa, $email);
    if (!$nid) {
        return ['ok' => true, 'encontrado' => false];
    }
    /* La campaña: el último envío a ese contacto (primero los de ManyChat). */
    $st = $db->prepare("SELECT campana_id FROM vt_envios WHERE negocio_id = ? AND estado = 'enviado' ORDER BY auto = 2 DESC, fecha DESC LIMIT 1");
    $st->execute([$nid]);
    $cid = (string) $st->fetchColumn();
    if (esPalabraBaja($txt)) {
        $n = negocioCompleto($db, $nid);
        if (strlen($wa) < 8 && $n && !empty($n['whatsapp'])) {
            $wa = (string) $n['whatsapp'];
        }
        if (strlen($wa) >= 8) {
            anotarBaja($db, 'whatsapp', $wa, 'respuesta');
        }
        if (correoValido($email)) {
            anotarBaja($db, 'correo', $email, 'respuesta');
        }
        guardarEstadoBd($db, $nid, ['estado' => 'baja'], null);
        marcarCambioBd($db);
        return ['ok' => true, 'encontrado' => true, 'baja' => true];
    }
    registrarRespuesta($db, $nid, $cid !== '' ? $cid : null, $txt, 'manychat', null);
    avisarProspectos($db, $CFG);
    return ['ok' => true, 'encontrado' => true];
}
/* Correo al equipo con el listado de prospectos nuevos (como mucho uno cada 3 minutos).
   Se recuerda a quién ya se avisó (negocio y momento de su respuesta), así nadie se repite ni se pierde. */
function avisarProspectos($db, $CFG)
{
    global $VT_EMPRESAS;
    $avisados = json_decode((string) ajuste($db, 'pro_avisados'), true);
    $avisados = is_array($avisados) ? $avisados : [];
    $ya = array_flip($avisados);
    $st = $db->prepare("SELECT e.negocio_id, e.respuesta, e.respuesta_texto, e.respuesta_campana, n.nombre, n.datos FROM vt_bd_estados e JOIN vt_negocios n ON n.id = e.negocio_id WHERE e.respuesta > ? AND e.respuesta_via = 'manychat' AND e.estado = 'respondio' ORDER BY e.respuesta LIMIT 300");
    $st->execute([ahora() - 7 * 86400000]);
    $filas = [];
    foreach ($st->fetchAll() as $f) {
        if (!isset($ya[$f['negocio_id'] . ':' . $f['respuesta']])) {
            $filas[] = $f;
        }
    }
    if (!$filas) {
        return 'nada';
    }
    $anotar = function () use ($db, $avisados, $filas) {
        foreach ($filas as $f) {
            $avisados[] = $f['negocio_id'] . ':' . $f['respuesta'];
        }
        ponerAjuste($db, 'pro_avisados', json_encode(array_slice($avisados, -1000)));
    };
    if (!correoActivo(cfgCorreo($db, $CFG))) {
        $anotar();
        return 'apagado';
    }
    if (!avisoPermitido($db, 'prospectos', 3)) {
        return 'esperando';
    }
    $anotar();
    $filas = array_slice($filas, -40);
    $cams = [];
    $para = [];
    $empresa = 'value';
    $stC = $db->prepare('SELECT c.nombre, c.empresa_vdn, u.correo FROM vt_campanas c LEFT JOIN vt_usuarios u ON u.id = c.por WHERE c.id = ?');
    $lineas = [];
    foreach ($filas as $f) {
        $cid = (string) $f['respuesta_campana'];
        if ($cid !== '' && !array_key_exists($cid, $cams)) {
            $stC->execute([$cid]);
            $cams[$cid] = $stC->fetch() ?: null;
            $stC->closeCursor();
            if ($cams[$cid]) {
                $empresa = $cams[$cid]['empresa_vdn'];
                if ($cams[$cid]['correo'] && correoValido($cams[$cid]['correo'])) {
                    $para[$cams[$cid]['correo']] = true;
                }
            }
        }
        $d = json_decode((string) $f['datos'], true);
        $lugar = is_array($d) ? trim((string) campo($d, 'zona')) : '';
        if ($lugar === '' && is_array($d)) {
            $lugar = trim((string) campo($d, 'localidad'));
        }
        $l = '• ' . $f['nombre'] . ($lugar !== '' ? ' · ' . $lugar : '');
        if ((string) $f['respuesta_texto'] !== '') {
            $l .= "\n  «" . texto($f['respuesta_texto'], 200) . '»';
        }
        if ($cid !== '' && $cams[$cid]) {
            $l .= "\n  Campaña: " . $cams[$cid]['nombre'];
        }
        $lineas[] = $l;
    }
    if (!$para) {
        foreach ($db->query('SELECT correo FROM vt_usuarios WHERE es_admin = 1')->fetchAll(PDO::FETCH_COLUMN) as $c) {
            if ($c && correoValido($c)) {
                $para[$c] = true;
            }
        }
    }
    if (!$para) {
        return 'sin_correo';
    }
    $total = (int) $db->query("SELECT COUNT(*) FROM vt_bd_estados WHERE estado = 'respondio' AND respuesta IS NOT NULL")->fetchColumn();
    $k = count($filas);
    $asunto = $k === 1 ? $filas[0]['nombre'] . ' respondió a tu campaña' : $k . ' negocios respondieron a tus campañas';
    $texto = "Hola:\n\n" . ($k === 1 ? 'Este negocio respondió por ManyChat y ya está en Prospectos:' : 'Estos negocios respondieron por ManyChat y ya están en Prospectos:') . "\n\n"
        . implode("\n\n", $lineas) . "\n\n" . ($total > $k ? 'En total tienes ' . $total . ' prospectos por atender.' : 'Escríbeles pronto, mientras el interés está fresco.');
    $firma = isset($VT_EMPRESAS[$empresa]) ? $VT_EMPRESAS[$empresa] : 'VDN Value';
    foreach (array_keys($para) as $c) {
        avisar($db, $CFG, $c, $asunto, $texto, 'Ver prospectos', urlPanel() . '#prospectos', $firma);
    }
    return 'enviado';
}

/* ================================================================== Tareas de los proyectos */
$VT_ESTADOS_TAREA = ['pendiente', 'curso', 'revision', 'hecha'];

function mapTarea($r)
{
    return [
        'id' => $r['id'], 'proyectoId' => (string) $r['proyecto_id'] !== '' ? $r['proyecto_id'] : null, 'titulo' => $r['titulo'], 'detalle' => (string) $r['detalle'],
        'funcion' => isset($r['funcion']) && (string) $r['funcion'] !== '' ? (string) $r['funcion'] : null, 'asignado' => $r['asignado'],
        'estado' => $r['estado'], 'prioridad' => $r['prioridad'], 'vence' => $r['vence'], 'orden' => (float) $r['orden'], 'creadoPor' => $r['creado_por'],
        'creado' => (int) $r['creado'], 'actualizado' => (int) $r['actualizado'], 'hechaEn' => entero($r['hecha_en']), 'hechaPor' => $r['hecha_por'],
        'area' => isset($r['area']) && (string) $r['area'] !== '' ? (string) $r['area'] : null, 'apoyo' => apoyoDe($r),
    ];
}
function datosTareas($db, $u = null)
{
    $filas = $db->query("SELECT t.* FROM vt_tareas t LEFT JOIN vt_proyectos p ON p.id = t.proyecto_id WHERE t.proyecto_id = '' OR p.id IS NOT NULL ORDER BY t.orden, t.creado")->fetchAll();
    if ($u) {
        $filas = array_values(array_filter($filas, function ($t) use ($u) {
            return puedeVerTarea($t, $u);
        }));
    }
    return array_map('mapTarea', $filas);
}
function tareaFila($db, $id)
{
    $st = $db->prepare('SELECT * FROM vt_tareas WHERE id = ?');
    $st->execute([(string) $id]);
    $t = $st->fetch();
    if (!$t) {
        fallo('Esa tarea ya no existe.', 404);
    }
    return $t;
}
/* Una tarea de un listado (el de «Nuevo proyecto» o uno importado): un texto, o { titulo, funcion, asignado, vence,
   prioridad, estado, detalle }. Lo que no sea válido queda con su valor por defecto. */
function tareaImportada($db, $x)
{
    global $VT_ESTADOS_TAREA, $VT_PRIORIDADES;
    if (is_string($x)) {
        $x = ['titulo' => $x];
    }
    if (!is_array($x)) {
        return null;
    }
    $titulo = texto(preg_replace('/\s+/u', ' ', preg_replace('/^\s*(?:[-*•·]|\d+[.)])\s+/u', '', (string) campo($x, 'titulo', ''))), 160);
    if ($titulo === '') {
        return null;
    }
    $asig = campo($x, 'asignado', null);
    $estado = campo($x, 'estado', 'pendiente');
    $prio = campo($x, 'prioridad', 'media');
    $vence = campo($x, 'vence', null);
    $funcion = texto(preg_replace('/\s+/u', ' ', (string) campo($x, 'funcion', '')), 80);
    return [
        'titulo' => $titulo, 'funcion' => $funcion !== '' ? $funcion : null,
        'asignado' => is_string($asig) && usuarioActivo($db, $asig) ? $asig : null,
        'estado' => in_array($estado, $VT_ESTADOS_TAREA, true) ? $estado : 'pendiente',
        'prioridad' => in_array($prio, $VT_PRIORIDADES, true) ? $prio : 'media',
        'vence' => is_string($vence) && esFecha($vence) ? $vence : null,
        'detalle' => texto(campo($x, 'detalle', ''), 2000),
    ];
}
/* Varias tareas de una vez: al final de su columna, en el orden del listado, sin repetidas (mismo título y función)
   y como mucho 500. Las que no dicen quién quedan para $asigDef. Devuelve las que se crearon. */
function insertarTareas($db, $pid, $lista, $asigDef, $usuario)
{
    if (is_string($lista)) {
        $lista = preg_split('/\r?\n/', $lista);
    }
    if (!is_array($lista)) {
        return [];
    }
    $st = $db->prepare('SELECT MAX(orden) FROM vt_tareas WHERE proyecto_id = ?');
    $st->execute([$pid]);
    $t = ahora();
    $tope = max((float) $t, (float) $st->fetchColumn());
    $ins = $db->prepare('INSERT INTO vt_tareas (id, proyecto_id, titulo, detalle, funcion, asignado, estado, prioridad, vence, orden, creado_por, creado, actualizado, hecha_en, hecha_por) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)');
    $def = is_string($asigDef) && usuarioActivo($db, $asigDef) ? $asigDef : null;
    $out = [];
    $vistos = [];
    foreach (array_slice(array_values($lista), 0, 600) as $x) {
        $f = tareaImportada($db, $x);
        if (!$f) {
            continue;
        }
        $k = minusculas($f['titulo']) . '|' . minusculas((string) $f['funcion']);
        if (isset($vistos[$k])) {
            continue;
        }
        $vistos[$k] = true;
        if ($f['asignado'] === null) {
            $f['asignado'] = $def;
        }
        $i = count($out);
        $f['id'] = nuevoId('k');
        $hecha = $f['estado'] === 'hecha';
        $ins->execute([$f['id'], $pid, $f['titulo'], $f['detalle'], $f['funcion'], $f['asignado'], $f['estado'], $f['prioridad'], $f['vence'],
            $tope + ($i + 1) * 1024, $usuario, $t + $i, $t + $i, $hecha ? $t + $i : null, $hecha ? $usuario : null]);
        $out[] = $f;
        if (count($out) >= 500) {
            break;
        }
    }
    return $out;
}
/* A cada responsable, un aviso en la campana: el de la tarea si es una sola, o uno con cuántas son. */
function avisarImportadas($db, $pid, $creadas, $usuario)
{
    $por = [];
    foreach ($creadas as $f) {
        if ($f['asignado'] !== null && $f['asignado'] !== $usuario) {
            $por[$f['asignado']][] = $f;
        }
    }
    foreach ($por as $para => $l) {
        if (count($l) === 1) {
            crearAviso($db, $para, $usuario, 'asignada', $l[0]['id'], $pid, $l[0]['titulo'], 1, $l[0]['vence']);
        } else {
            crearAviso($db, $para, $usuario, 'varias', null, $pid, $l[0]['titulo'], count($l));
        }
    }
    return $por;
}
/* Las tareas escritas al crear el proyecto: una por línea o un listado con funciones (lo lee el navegador). */
function crearTareasIniciales($db, $pid, $asignado, $lista, $usuario)
{
    $creadas = insertarTareas($db, $pid, $lista, $asignado, $usuario);
    if (!$creadas) {
        return 0;
    }
    registrar($db, $pid, $usuario, 'tarea', ['de' => 'varias', 'n' => count($creadas), 'a' => (string) $asignado]);
    avisarImportadas($db, $pid, $creadas, $usuario);
    return count($creadas);
}
function fechaLarga($iso)
{
    $m = ['enero', 'febrero', 'marzo', 'abril', 'mayo', 'junio', 'julio', 'agosto', 'septiembre', 'octubre', 'noviembre', 'diciembre'];
    $p = explode('-', (string) $iso);
    return count($p) === 3 ? (int) $p[2] . ' de ' . $m[max(0, min(11, (int) $p[1] - 1))] : (string) $iso;
}
/* Aviso en la campana de alguien del equipo (nunca a uno mismo). Sus avisos viejos se borran solos. */
function crearAviso($db, $para, $de, $tipo, $tareaId, $pid, $titulo, $n = 1, $vence = null)
{
    if (!is_string($para) || $para === '' || $para === $de || !existeUsuario($db, $para)) {
        return;
    }
    $t = ahora();
    $db->prepare('INSERT INTO vt_avisos (id, para, de, tipo, tarea_id, proyecto_id, titulo, n, vence, creado, leido) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, NULL)')
        ->execute([nuevoId('v'), $para, $de, $tipo, $tareaId, $pid, texto((string) $titulo, 200), max(1, (int) $n), esFecha($vence) ? $vence : null, $t]);
    $db->prepare('DELETE FROM vt_avisos WHERE para = ? AND (creado < ? OR (leido IS NOT NULL AND creado < ?))')->execute([$para, $t - 180 * 86400000, $t - 60 * 86400000]);
}
function mapAviso($r)
{
    return [
        'id' => $r['id'], 'para' => $r['para'], 'de' => $r['de'], 'tipo' => $r['tipo'], 'tareaId' => $r['tarea_id'], 'proyectoId' => $r['proyecto_id'],
        'titulo' => $r['titulo'], 'n' => (int) $r['n'], 'vence' => $r['vence'], 'creado' => (int) $r['creado'], 'leido' => entero($r['leido']),
    ];
}
/* Los últimos avisos de una persona (la campana del panel). */
function datosAvisos($db, $uid)
{
    $st = $db->prepare('SELECT * FROM vt_avisos WHERE para = ? ORDER BY creado DESC LIMIT 40');
    $st->execute([(string) $uid]);
    return array_map('mapAviso', $st->fetchAll());
}
/* Correo a quien le asignaron la tarea o a quien le piden apoyo (si no es quien la creó y tiene correo para avisos). */
function avisarTarea($db, $CFG, $t, $p, $de, $id, $para = null, $tipo = 'asignada')
{
    $para = $para === null ? $t['asignado'] : $para;
    if (empty($para) || $para === $de) {
        return null;
    }
    $st = $db->prepare('SELECT correo FROM vt_usuarios WHERE id = ?');
    $st->execute([$para]);
    $c = (string) $st->fetchColumn();
    if (!correoValido($c)) {
        return null;
    }
    $que = $tipo === 'apoyo' ? ' te pidió apoyo en una tarea' . ($p ? ' de ' . $p['nombre'] : ' diaria') : ' te asignó una tarea' . ($p ? ' en ' . $p['nombre'] : ' diaria');
    $texto = 'Hola, ' . nombreMiembro($db, $para) . ":\n\n" . nombreMiembro($db, $de) . $que . ":\n\n«" . $t['titulo'] . '»'
        . ($t['vence'] ? "\n" . ($p ? 'Fecha límite: ' : 'Día: ') . fechaLarga($t['vence']) : '') . ($t['prioridad'] === 'alta' ? "\nPrioridad alta" : '')
        . ((string) $t['detalle'] !== '' ? "\n\n" . texto($t['detalle'], 800) : '');
    return avisar($db, $CFG, $c, ($tipo === 'apoyo' ? 'Te piden apoyo: ' : 'Nueva tarea: ') . texto($t['titulo'], 90), $texto, 'Abrir la tarea', urlPanel() . '#tarea-' . $id);
}
/* Un solo correo por persona con las tareas importadas que le tocaron (si tiene correo para avisos). */
function correoImportadas($db, $CFG, $p, $para, $lista, $de)
{
    if (count($lista) === 1) {
        return avisarTarea($db, $CFG, $lista[0], $p, $de, $lista[0]['id']);
    }
    $st = $db->prepare('SELECT correo FROM vt_usuarios WHERE id = ?');
    $st->execute([$para]);
    $c = (string) $st->fetchColumn();
    if (!correoValido($c)) {
        return null;
    }
    $lineas = [];
    foreach (array_slice($lista, 0, 15) as $f) {
        $lineas[] = '• ' . $f['titulo'] . ($f['vence'] ? ' (fecha límite: ' . fechaLarga($f['vence']) . ')' : '') . ($f['funcion'] ? ' · ' . $f['funcion'] : '');
    }
    $texto = 'Hola, ' . nombreMiembro($db, $para) . ":\n\n" . nombreMiembro($db, $de) . ' te asignó ' . count($lista) . ' tareas en ' . $p['nombre'] . ":\n\n"
        . implode("\n", $lineas) . (count($lista) > 15 ? "\n… y " . (count($lista) - 15) . ' más.' : '');
    return avisar($db, $CFG, $c, count($lista) . ' tareas nuevas en ' . texto($p['nombre'], 80), $texto, 'Ver mis tareas', urlPanel() . '#mis-tareas');
}

/* ---------------------------------------------------------------- solicitud */
$accion = isset($_GET['accion']) ? (string) $_GET['accion'] : '';
$metodo = isset($_SERVER['REQUEST_METHOD']) ? $_SERVER['REQUEST_METHOD'] : 'GET';
$soloPost = ['entrar', 'salir', 'cambiarClave', 'restablecerClave', 'crearProyecto', 'actualizarProyecto', 'borrarProyecto', 'crearVersion', 'crearNota', 'resolverNota', 'borrarNota', 'crearTiempo', 'borrarTiempo', 'iniciarCrono', 'detenerCrono', 'archivosExistentes', 'subirParte', 'crmGuardar', 'crmBorrar', 'enviarMensaje', 'marcarLeidos', 'portalCrearEnlace', 'portalRevocar', 'portalInvitar', 'enviarCorreo', 'correoGuardar', 'correoProbar', 'miCorreo', 'portalEntrar', 'portalEnviar', 'portalLeidos', 'portalSalir', 'restaurarVersion', 'registrarDescarga', 'bdImportar', 'bdBorrarLote', 'bdGuardar', 'campanaCrear', 'campanaMarcar', 'campanaEnviar', 'campanaReintentar', 'campanaBorrar', 'bdGuardarVarios', 'bdRespuesta', 'manychatProbar', 'manychatGuardar', 'manychatRevisar', 'tareaGuardar', 'tareaBorrar', 'avisosLeer', 'tareasImportar', 'usuarioCrear', 'usuarioGuardar', 'areasGuardar', 'tareaArchivoGuardar', 'tareaArchivoBorrar'];
if (in_array($accion, $soloPost, true) && $metodo !== 'POST') {
    fallo('Método no permitido.', 405);
}
$E = [];
if ($metodo === 'POST' && !in_array($accion, ['subirParte', 'baja', 'manychat'], true)) {
    $crudo = file_get_contents('php://input');
    $E = $crudo === '' ? [] : json_decode($crudo, true);
    if (!is_array($E)) {
        fallo('Datos no válidos.');
    }
}

/* Contenido: la sección de redes vive en la carpeta contenido/ (módulo aparte del panel). */
if (strpos($accion, 'contenido') === 0 && is_file(__DIR__ . '/contenido/acciones.php')) {
    require __DIR__ . '/contenido/acciones.php';
}

try {
    switch ($accion) {

        case 'estado':
            responder(['usuario' => usuarioActual($db), 'portal' => portalResumen($db), 'maxArchivoMb' => (int) (isset($CFG['max_archivo_mb']) ? $CFG['max_archivo_mb'] : 100), 'ahora' => ahora()]);

        case 'entrar':
            $id = normUsuario(isset($E['usuario']) ? $E['usuario'] : '');
            $clave = isset($E['clave']) && is_string($E['clave']) ? $E['clave'] : '';
            if ($id === '' || $clave === '') {
                fallo('Escribe tu usuario y tu contraseña.');
            }
            $st = $db->prepare('SELECT * FROM vt_usuarios WHERE id = ?');
            $st->execute([$id]);
            $fila = $st->fetch();
            $t = ahora();
            if ($fila && (int) $fila['bloqueado_hasta'] > $t) {
                fallo('Demasiados intentos. Espera ' . (int) ceil(((int) $fila['bloqueado_hasta'] - $t) / 1000) . ' segundos.', 429);
            }
            if (!$fila || !password_verify($clave, $fila['clave_hash'])) {
                if ($fila) {
                    $f = (int) $fila['fallos'] + 1;
                    $db->prepare('UPDATE vt_usuarios SET fallos = ?, bloqueado_hasta = ? WHERE id = ?')->execute([$f >= 5 ? 0 : $f, $f >= 5 ? $t + 60000 : 0, $id]);
                }
                usleep(250000);
                fallo('Usuario o contraseña incorrectos.', 401);
            }
            if ((int) $fila['activo'] === 0) {
                usleep(250000);
                fallo('Ese usuario ya no tiene acceso. Pide ayuda a un administrador.', 401);
            }
            $db->prepare('UPDATE vt_usuarios SET fallos = 0, bloqueado_hasta = 0 WHERE id = ?')->execute([$id]);
            if (password_needs_rehash($fila['clave_hash'], PASSWORD_DEFAULT)) {
                $db->prepare('UPDATE vt_usuarios SET clave_hash = ? WHERE id = ?')->execute([password_hash($clave, PASSWORD_DEFAULT), $id]);
            }
            $db->prepare('DELETE FROM vt_sesiones WHERE expira < ?')->execute([$t]);
            abrirSesion($db, $id, $fila['sello']);
            responder(['usuario' => ['id' => $id, 'nombre' => $fila['nombre'], 'esAdmin' => (int) $fila['es_admin'] === 1]]);

        case 'salir':
            $tok = isset($_COOKIE[VT_COOKIE]) ? $_COOKIE[VT_COOKIE] : '';
            if (is_string($tok) && preg_match('/^[a-f0-9]{64}$/', $tok)) {
                $db->prepare('DELETE FROM vt_sesiones WHERE token = ?')->execute([hash('sha256', $tok)]);
            }
            ponerCookie('', 1);
            responder(['ok' => true]);

        case 'cambiarClave':
            $u = requerirUsuario($db);
            $actual = isset($E['actual']) && is_string($E['actual']) ? $E['actual'] : '';
            $nueva = isset($E['nueva']) && is_string($E['nueva']) ? $E['nueva'] : '';
            if (strlen($nueva) < 8) {
                fallo('La contraseña nueva debe tener al menos 8 caracteres.');
            }
            if (strlen($nueva) > 72) {
                fallo('La contraseña nueva puede tener máximo 72 caracteres.');
            }
            $st = $db->prepare('SELECT clave_hash FROM vt_usuarios WHERE id = ?');
            $st->execute([$u['id']]);
            if (!password_verify($actual, (string) $st->fetchColumn())) {
                fallo('La contraseña actual no es correcta.');
            }
            $sello = bin2hex(random_bytes(8));
            $db->prepare('UPDATE vt_usuarios SET clave_hash = ?, sello = ?, actualizado = ? WHERE id = ?')->execute([password_hash($nueva, PASSWORD_DEFAULT), $sello, ahora(), $u['id']]);
            $db->prepare('DELETE FROM vt_sesiones WHERE usuario = ?')->execute([$u['id']]);
            abrirSesion($db, $u['id'], $sello);
            marcarCambio($db);
            responder(['ok' => true]);

        case 'restablecerClave':
            $adm = requerirAdmin($db);
            $id = normUsuario(isset($E['usuario']) ? $E['usuario'] : '');
            if (!existeUsuario($db, $id)) {
                fallo('Ese usuario no existe.', 404);
            }
            $clave = claveAleatoria();
            $sello = bin2hex(random_bytes(8));
            $db->prepare('UPDATE vt_usuarios SET clave_hash = ?, sello = ?, actualizado = ?, fallos = 0, bloqueado_hasta = 0 WHERE id = ?')->execute([password_hash($clave, PASSWORD_DEFAULT), $sello, ahora(), $id]);
            $db->prepare('DELETE FROM vt_sesiones WHERE usuario = ?')->execute([$id]);
            if ($id === $adm['id']) {
                abrirSesion($db, $id, $sello);
            }
            marcarCambio($db);
            responder(['clave' => $clave]);

        case 'datos':
            $u = requerirUsuario($db);
            $v = versionDatos($db);
            if (isset($_GET['v']) && (string) $_GET['v'] === (string) $v) {
                responder(['sinCambios' => true, 'v' => $v, 'ahora' => ahora(), 'yo' => $u, 'bdV' => versionBd($db), 'avisos' => datosAvisos($db, $u['id'])]);
            }
            $proyectos = array_map('mapProyecto', $db->query('SELECT p.*, v.id AS v_id, v.n AS v_n, v.entrada AS v_entrada, v.archivos AS v_archivos, v.bytes AS v_bytes, v.fecha AS v_fecha, v.subido_por AS v_por, v.nombre_zip AS v_zip FROM vt_proyectos p LEFT JOIN vt_versiones v ON v.id = p.version_id')->fetchAll());
            $notas = array_map('mapNota', $db->query('SELECT * FROM vt_notas ORDER BY creada')->fetchAll());
            $tiempos = array_map('mapTiempo', $db->query('SELECT * FROM vt_tiempos ORDER BY creado')->fetchAll());
            $actividad = array_map('mapActividad', $db->query('SELECT * FROM vt_actividad ORDER BY fecha DESC, id DESC LIMIT 60')->fetchAll());
            $cronos = [];
            foreach ($db->query('SELECT * FROM vt_cronometros')->fetchAll() as $c) {
                $cronos[$c['miembro']] = ['proyectoId' => (string) $c['proyecto_id'] !== '' ? $c['proyecto_id'] : null, 'tareaId' => isset($c['tarea_id']) && (string) $c['tarea_id'] !== '' ? $c['tarea_id'] : null, 'inicio' => (int) $c['inicio']];
            }
            $usuarios = datosUsuarios($db, $u);
            $tareasV = datosTareas($db, $u);
            $espacio = (int) $db->query('SELECT COALESCE(SUM(t), 0) FROM (SELECT MAX(tamano) AS t FROM vt_version_archivos GROUP BY sha) x')->fetchColumn();
            responder(array_merge(['v' => $v, 'ahora' => ahora(), 'yo' => $u, 'proyectos' => $proyectos, 'notas' => $notas, 'tiempos' => $tiempos, 'actividad' => $actividad, 'cronometros' => (object) $cronos, 'usuarios' => $usuarios, 'espacio' => $espacio], datosCrm($db, $CFG), ['bdV' => versionBd($db), 'tareas' => $tareasV, 'areas' => areasDe($db), 'archivosTarea' => datosArchivosTarea($db, $tareasV), 'avisos' => datosAvisos($db, $u['id'])]));

        case 'detalle':
            requerirUsuario($db);
            $id = isset($_GET['id']) ? (string) $_GET['id'] : '';
            $st = $db->prepare('SELECT id, n, entrada, paginas, nombre_zip, subido_por, fecha, bytes, archivos FROM vt_versiones WHERE proyecto_id = ? ORDER BY n DESC');
            $st->execute([$id]);
            $versiones = array_map(function ($r) {
                $pag = json_decode((string) $r['paginas'], true);
                return ['id' => $r['id'], 'n' => (int) $r['n'], 'entrada' => $r['entrada'], 'paginas' => is_array($pag) ? $pag : [], 'nombreZip' => $r['nombre_zip'], 'subidoPor' => $r['subido_por'], 'fecha' => (int) $r['fecha'], 'bytes' => (int) $r['bytes'], 'archivos' => (int) $r['archivos']];
            }, $st->fetchAll());
            $st = $db->prepare('SELECT * FROM vt_actividad WHERE proyecto_id = ? ORDER BY fecha DESC, id DESC LIMIT 200');
            $st->execute([$id]);
            responder(['versiones' => $versiones, 'actividad' => array_map('mapActividad', $st->fetchAll())]);

        case 'version':
            $lectorEquipo = usuarioActual($db);
            $lectorPortal = $lectorEquipo ? null : portalActual($db);
            if (!$lectorEquipo && !$lectorPortal) {
                fallo('Tu sesión terminó. Vuelve a entrar.', 401, 'sesion');
            }
            $id = isset($_GET['id']) ? (string) $_GET['id'] : '';
            $st = $db->prepare('SELECT * FROM vt_versiones WHERE id = ?');
            $st->execute([$id]);
            $v = $st->fetch();
            if (!$v) {
                fallo('No se encontró esa versión.', 404);
            }
            if ($lectorPortal) {
                $st = $db->prepare('SELECT COUNT(*) FROM vt_proyectos WHERE id = ? AND cliente_id = ?');
                $st->execute([$v['proyecto_id'], $lectorPortal['id']]);
                if (!(int) $st->fetchColumn()) {
                    fallo('No se encontró esa versión.', 404);
                }
            }
            $st = $db->prepare('SELECT ruta, sha, mime, tamano FROM vt_version_archivos WHERE version_id = ? ORDER BY ruta');
            $st->execute([$id]);
            $archivos = array_map(function ($r) {
                return ['p' => $r['ruta'], 'sha' => $r['sha'], 'm' => $r['mime'], 's' => (int) $r['tamano']];
            }, $st->fetchAll());
            $pag = json_decode((string) $v['paginas'], true);
            $omit = json_decode((string) $v['omitidos'], true);
            responder(['id' => $v['id'], 'proyectoId' => $v['proyecto_id'], 'n' => (int) $v['n'], 'entrada' => $v['entrada'], 'paginas' => is_array($pag) ? $pag : [], 'nombreZip' => $v['nombre_zip'], 'subidoPor' => $v['subido_por'], 'fecha' => (int) $v['fecha'], 'bytes' => (int) $v['bytes'], 'omitidos' => is_array($omit) ? $omit : [], 'archivos' => $archivos]);

        case 'archivo':
            $lectorEquipo = usuarioActual($db);
            $lectorPortal = $lectorEquipo ? null : portalActual($db);
            if (!$lectorEquipo && !$lectorPortal) {
                fallo('Tu sesión terminó. Vuelve a entrar.', 401, 'sesion');
            }
            $sha = isset($_GET['sha']) ? (string) $_GET['sha'] : '';
            if (!esSha($sha)) {
                fallo('Archivo no válido.');
            }
            if ($lectorPortal) {
                $st = $db->prepare('SELECT COUNT(*) FROM vt_version_archivos a JOIN vt_versiones v ON v.id = a.version_id JOIN vt_proyectos p ON p.id = v.proyecto_id WHERE a.sha = ? AND p.cliente_id = ?');
                $st->execute([$sha, $lectorPortal['id']]);
                if (!(int) $st->fetchColumn()) {
                    fallo('No se encontró el archivo.', 404);
                }
            }
            $ruta = rutaArchivo($sha);
            if (!is_file($ruta)) {
                fallo('No se encontró el archivo.', 404);
            }
            if (ini_get('zlib.output_compression')) {
                ini_set('zlib.output_compression', 'Off');
            }
            while (ob_get_level() > 0) {
                ob_end_clean();
            }
            header('Content-Type: application/octet-stream');
            header('Content-Length: ' . filesize($ruta));
            header('Content-Disposition: attachment; filename="' . $sha . '"');
            header('Content-Security-Policy: sandbox');
            header('Cache-Control: private, max-age=31536000, immutable');
            readfile($ruta);
            exit;

        case 'archivosExistentes':
            requerirUsuario($db);
            $shas = isset($E['shas']) && is_array($E['shas']) ? array_slice($E['shas'], 0, 3000) : [];
            $existentes = [];
            foreach ($shas as $s) {
                if (esSha($s) && is_file(rutaArchivo($s))) {
                    $existentes[] = $s;
                }
            }
            responder(['existentes' => $existentes]);

        case 'subirParte':
            requerirUsuario($db);
            $sha = isset($_GET['sha']) ? (string) $_GET['sha'] : '';
            $off = isset($_GET['off']) ? (int) $_GET['off'] : -1;
            $total = isset($_GET['total']) ? (int) $_GET['total'] : -1;
            $tk = isset($_GET['tk']) ? (string) $_GET['tk'] : '';
            $maxMb = (int) (isset($CFG['max_archivo_mb']) ? $CFG['max_archivo_mb'] : 100);
            if (!esSha($sha) || $off < 0 || $total < 0 || !preg_match('/^[a-z0-9]{6,24}$/', $tk)) {
                fallo('Parte no válida.');
            }
            if ($total > $maxMb * 1048576) {
                fallo('El archivo supera el máximo de ' . $maxMb . ' MB.', 413);
            }
            $destino = rutaArchivo($sha);
            if (is_file($destino)) {
                responder(['listo' => true]);
            }
            if (!is_dir(VT_DIR_TMP) && !@mkdir(VT_DIR_TMP, 0755, true)) {
                fallo('No se pudo crear la carpeta temporal en datos/.', 500);
            }
            if (mt_rand(1, 40) === 1) {
                limpiarTemporales();
            }
            $tmp = VT_DIR_TMP . '/' . $sha . '.' . $tk . '.part';
            clearstatcache();
            $actual = is_file($tmp) ? filesize($tmp) : 0;
            if ($off !== 0 && $off !== $actual) {
                fallo('Parte fuera de orden.', 409);
            }
            $antes = $off === 0 ? 0 : $actual;
            /* La parte llega como cuerpo binario o, si el firewall del hosting lo bloquea, como formulario. */
            $origen = 'php://input';
            $esperado = isset($_SERVER['CONTENT_LENGTH']) ? (int) $_SERVER['CONTENT_LENGTH'] : -1;
            if (isset($_FILES['parte'])) {
                $parte = $_FILES['parte'];
                if (!is_array($parte) || !isset($parte['error']) || $parte['error'] !== UPLOAD_ERR_OK || !is_uploaded_file($parte['tmp_name'])) {
                    fallo('La parte del archivo no llegó completa al servidor.', 500);
                }
                $origen = $parte['tmp_name'];
                $esperado = (int) $parte['size'];
            }
            $entrada = fopen($origen, 'rb');
            $salida = fopen($tmp, $off === 0 ? 'wb' : 'ab');
            if (!$entrada || !$salida) {
                fallo('No se pudo guardar la parte del archivo en datos/tmp.', 500);
            }
            $escritos = stream_copy_to_stream($entrada, $salida, $total - $off + 1);
            fclose($entrada);
            fclose($salida);
            clearstatcache(true, $tmp);
            $tam = is_file($tmp) ? filesize($tmp) : 0;
            if ($escritos === false || ($esperado >= 0 && $tam < $antes + min($esperado, $total - $off))) {
                @unlink($tmp);
                fallo('El servidor no pudo guardar el archivo completo. Revisa el espacio libre del hosting.', 507, 'espacio');
            }
            if ($tam > $total) {
                @unlink($tmp);
                fallo('El archivo llegó con un tamaño incorrecto. Vuelve a subirlo.', 422);
            }
            if ($tam < $total) {
                responder(['listo' => false, 'recibido' => $tam]);
            }
            if (hash_file('sha256', $tmp) !== $sha) {
                @unlink($tmp);
                fallo('El archivo llegó dañado. Vuelve a subirlo.', 422);
            }
            $carpeta = dirname($destino);
            if (!is_dir($carpeta) && !@mkdir($carpeta, 0755, true)) {
                @unlink($tmp);
                fallo('No se pudo crear la carpeta de archivos en datos/.', 500);
            }
            if (!@rename($tmp, $destino)) {
                @unlink($tmp);
                if (!is_file($destino)) {
                    fallo('No se pudo guardar el archivo.', 500);
                }
            }
            responder(['listo' => true]);

        case 'crearProyecto':
            /* v8: los proyectos solo los crean los administradores */
            $u = requerirAdmin($db);
            $nombre = texto(isset($E['nombre']) ? $E['nombre'] : '', 120);
            if ($nombre === '') {
                fallo('Escribe un nombre para el proyecto.');
            }
            $estado = isset($E['estado']) && in_array($E['estado'], $VT_ESTADOS, true) ? $E['estado'] : 'progreso';
            $prioridad = isset($E['prioridad']) && in_array($E['prioridad'], $VT_PRIORIDADES, true) ? $E['prioridad'] : 'media';
            $enc = normUsuario(isset($E['encargado']) ? $E['encargado'] : '');
            $horas = isset($E['horasEstimadas']) && is_numeric($E['horasEstimadas']) && $E['horasEstimadas'] > 0 ? round((float) $E['horasEstimadas'], 2) : null;
            $id = nuevoId('p');
            $t = ahora();
            $cliId = null;
            if (!empty($E['clienteId']) && is_string($E['clienteId'])) {
                $st = $db->prepare('SELECT id FROM vt_clientes WHERE id = ?');
                $st->execute([$E['clienteId']]);
                $cliId = $st->fetchColumn() ?: null;
            }
            $db->prepare('INSERT INTO vt_proyectos (id, nombre, descripcion, estado, estado_desde, encargado, prioridad, entrega, horas_estimadas, pagina_inicio, version_id, creado_por, creado, actualizado, cliente_id) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, NULL, NULL, ?, ?, ?, ?)')->execute([
                $id, $nombre, texto(isset($E['descripcion']) ? $E['descripcion'] : '', 2000), $estado, $t,
                existeUsuario($db, $enc) ? $enc : null, $prioridad,
                isset($E['entrega']) && esFecha($E['entrega']) ? $E['entrega'] : null, $horas, $u['id'], $t, $t, $cliId,
            ]);
            registrar($db, $id, $u['id'], 'creado');
            $nTareas = crearTareasIniciales($db, $id, existeUsuario($db, $enc) ? $enc : null, campo($E, 'tareas', []), $u['id']);
            marcarCambio($db);
            responder(['id' => $id, 'tareas' => $nTareas]);

        case 'actualizarProyecto':
            $u = requerirUsuario($db);
            $p = proyecto($db, isset($E['id']) ? $E['id'] : '');
            $c = isset($E['campos']) && is_array($E['campos']) ? $E['campos'] : [];
            $set = [];
            $vals = [];
            $logs = [];
            if (array_key_exists('nombre', $c)) {
                $n = texto($c['nombre'], 120);
                if ($n !== '' && $n !== $p['nombre']) {
                    $set[] = 'nombre = ?';
                    $vals[] = $n;
                }
            }
            if (array_key_exists('descripcion', $c)) {
                $set[] = 'descripcion = ?';
                $vals[] = texto($c['descripcion'], 2000);
            }
            if (array_key_exists('estado', $c) && in_array($c['estado'], $VT_ESTADOS, true) && $c['estado'] !== $p['estado']) {
                $set[] = 'estado = ?';
                $vals[] = $c['estado'];
                $set[] = 'estado_desde = ?';
                $vals[] = ahora();
                $logs[] = ['estado', ['de' => $p['estado'], 'a' => $c['estado']]];
            }
            if (array_key_exists('encargado', $c)) {
                $e = normUsuario($c['encargado']);
                $e = existeUsuario($db, $e) ? $e : null;
                if ($e !== $p['encargado']) {
                    $set[] = 'encargado = ?';
                    $vals[] = $e;
                    $logs[] = ['encargado', ['a' => $e === null ? '' : $e]];
                }
            }
            if (array_key_exists('prioridad', $c) && in_array($c['prioridad'], $VT_PRIORIDADES, true) && $c['prioridad'] !== $p['prioridad']) {
                $set[] = 'prioridad = ?';
                $vals[] = $c['prioridad'];
                $logs[] = ['prioridad', ['a' => $c['prioridad']]];
            }
            if (array_key_exists('entrega', $c)) {
                $f = esFecha($c['entrega']) ? $c['entrega'] : null;
                if ($f !== $p['entrega']) {
                    $set[] = 'entrega = ?';
                    $vals[] = $f;
                    $logs[] = ['entrega', ['a' => $f === null ? '' : $f]];
                }
            }
            if (array_key_exists('horasEstimadas', $c)) {
                $set[] = 'horas_estimadas = ?';
                $vals[] = is_numeric($c['horasEstimadas']) && $c['horasEstimadas'] > 0 ? round((float) $c['horasEstimadas'], 2) : null;
            }
            if (array_key_exists('paginaInicio', $c)) {
                $set[] = 'pagina_inicio = ?';
                $vals[] = is_string($c['paginaInicio']) && $c['paginaInicio'] !== '' ? texto($c['paginaInicio'], 500) : null;
            }
            $cidFinal = $p['cliente_id'];
            if (array_key_exists('clienteId', $c)) {
                $cid = null;
                if (is_string($c['clienteId']) && $c['clienteId'] !== '') {
                    $st = $db->prepare('SELECT id FROM vt_clientes WHERE id = ?');
                    $st->execute([$c['clienteId']]);
                    $cid = $st->fetchColumn() ?: null;
                }
                if ($cid !== $p['cliente_id']) {
                    $set[] = 'cliente_id = ?';
                    $vals[] = $cid;
                    $logs[] = ['cliente', ['a' => $cid === null ? '' : $cid]];
                }
                $cidFinal = $cid;
            }
            if (!$set) {
                responder(['ok' => true]);
            }
            $set[] = 'actualizado = ?';
            $vals[] = ahora();
            $vals[] = $p['id'];
            $db->prepare('UPDATE vt_proyectos SET ' . implode(', ', $set) . ' WHERE id = ?')->execute($vals);
            foreach ($logs as $l) {
                registrar($db, $p['id'], $u['id'], $l[0], $l[1]);
            }
            $correo = null;
            if (array_key_exists('estado', $c) && $c['estado'] === 'revision' && $p['estado'] !== 'revision' && $cidFinal) {
                $st = $db->prepare('SELECT * FROM vt_clientes WHERE id = ?');
                $st->execute([$cidFinal]);
                $cliR = $st->fetch();
                $st = $db->prepare('SELECT n FROM vt_versiones WHERE id = ?');
                $st->execute([(string) $p['version_id']]);
                $vn = (int) $st->fetchColumn();
                if ($cliR) {
                    $correo = avisarCliente($db, $CFG, $cliR, 'r_' . $p['id'], 30, $p['nombre'] . ' está listo para revisar', "Hola {nombre},\n\nYa puedes revisar " . $p['nombre'] . ($vn ? ' (versión v' . $vn . ')' : '') . ".\n\nAhí puedes dejarnos comentarios o aprobar la versión.", 'Revisar el proyecto');
                }
            }
            marcarCambio($db);
            responder(['ok' => true, 'correo' => $correo]);

        case 'borrarProyecto':
            requerirAdmin($db);
            $p = proyecto($db, isset($E['id']) ? $E['id'] : '');
            $st = $db->prepare('SELECT DISTINCT a.sha FROM vt_version_archivos a JOIN vt_versiones v ON v.id = a.version_id WHERE v.proyecto_id = ?');
            $st->execute([$p['id']]);
            $shas = $st->fetchAll(PDO::FETCH_COLUMN);
            $stT = $db->prepare('SELECT id FROM vt_tareas WHERE proyecto_id = ?');
            $stT->execute([$p['id']]);
            $idsT = $stT->fetchAll(PDO::FETCH_COLUMN);
            $db->beginTransaction();
            try {
                $db->prepare('DELETE FROM vt_version_archivos WHERE version_id IN (SELECT id FROM vt_versiones WHERE proyecto_id = ?)')->execute([$p['id']]);
                foreach (['vt_versiones', 'vt_notas', 'vt_tiempos', 'vt_actividad', 'vt_cronometros', 'vt_mensajes', 'vt_tareas', 'vt_avisos'] as $tabla) {
                    $db->prepare('DELETE FROM ' . $tabla . ' WHERE proyecto_id = ?')->execute([$p['id']]);
                }
                $db->prepare('DELETE FROM vt_proyectos WHERE id = ?')->execute([$p['id']]);
                marcarCambio($db);
                $db->commit();
            } catch (Throwable $e) {
                $db->rollBack();
                throw $e;
            }
            borrarArchivosDeTareas($db, $idsT);
            $borrados = 0;
            foreach ($shas as $s) {
                if (borrarSiHuerfano($db, $s)) {
                    $borrados++;
                }
            }
            responder(['ok' => true, 'archivosBorrados' => $borrados]);

        case 'crearVersion':
            $u = requerirUsuario($db);
            $p = proyecto($db, isset($E['proyectoId']) ? $E['proyectoId'] : '');
            $lista = isset($E['archivos']) && is_array($E['archivos']) ? $E['archivos'] : [];
            if (!$lista) {
                fallo('La versión no tiene archivos.');
            }
            if (count($lista) > 3000) {
                fallo('La versión tiene demasiados archivos (máximo 3.000).');
            }
            $rutas = [];
            $limpia = [];
            $faltan = [];
            $total = 0;
            foreach ($lista as $f) {
                if (!is_array($f)) {
                    continue;
                }
                $ruta = texto(isset($f['p']) ? $f['p'] : '', 500);
                $sha = isset($f['sha']) ? (string) $f['sha'] : '';
                if ($ruta === '' || !esSha($sha) || isset($rutas[$ruta])) {
                    continue;
                }
                if (!is_file(rutaArchivo($sha))) {
                    $faltan[] = $ruta;
                    continue;
                }
                $tam = isset($f['s']) ? max(0, (int) $f['s']) : 0;
                $rutas[$ruta] = true;
                $total += $tam;
                $limpia[] = [$ruta, $sha, texto(isset($f['m']) ? $f['m'] : 'application/octet-stream', 100), $tam];
            }
            if ($faltan) {
                fallo('Faltan archivos por subir: ' . implode(', ', array_slice($faltan, 0, 5)), 409);
            }
            $entrada = texto(isset($E['entrada']) ? $E['entrada'] : '', 500);
            if (!isset($rutas[$entrada])) {
                fallo('La página de inicio no está entre los archivos.');
            }
            $paginas = [];
            foreach (isset($E['paginas']) && is_array($E['paginas']) ? $E['paginas'] : [] as $x) {
                if (is_string($x) && isset($rutas[$x])) {
                    $paginas[] = $x;
                }
            }
            $omitidos = [];
            foreach (isset($E['omitidos']) && is_array($E['omitidos']) ? array_slice($E['omitidos'], 0, 60) : [] as $o) {
                if (is_array($o)) {
                    $omitidos[] = ['p' => texto(isset($o['p']) ? $o['p'] : '', 300), 'r' => texto(isset($o['r']) ? $o['r'] : '', 160)];
                }
            }
            $cambios = texto(isset($E['cambios']) ? $E['cambios'] : '', 600);
            $nombreZip = texto(isset($E['nombreZip']) ? $E['nombreZip'] : '', 200);
            $vid = nuevoId('m');
            $t = ahora();
            $db->beginTransaction();
            try {
                $st = $db->prepare('SELECT COALESCE(MAX(n), 0) FROM vt_versiones WHERE proyecto_id = ?');
                $st->execute([$p['id']]);
                $n = (int) $st->fetchColumn() + 1;
                $db->prepare('INSERT INTO vt_versiones (id, proyecto_id, n, entrada, paginas, nombre_zip, subido_por, fecha, bytes, archivos, omitidos) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)')->execute([
                    $vid, $p['id'], $n, $entrada, json_encode($paginas, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES), $nombreZip, $u['id'], $t, $total, count($limpia), json_encode($omitidos, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES),
                ]);
                $ins = $db->prepare('INSERT INTO vt_version_archivos (version_id, ruta, sha, mime, tamano) VALUES (?, ?, ?, ?, ?)');
                foreach ($limpia as $f) {
                    $ins->execute([$vid, $f[0], $f[1], $f[2], $f[3]]);
                }
                $db->prepare('UPDATE vt_proyectos SET version_id = ?, pagina_inicio = NULL, actualizado = ? WHERE id = ?')->execute([$vid, $t, $p['id']]);
                if ($n > 1 || $cambios !== '') {
                    registrar($db, $p['id'], $u['id'], 'version', ['n' => $n, 'detalle' => $cambios]);
                }
                if ($cambios !== '') {
                    $db->prepare('INSERT INTO vt_notas (id, proyecto_id, autor, texto, creada, resuelta, pagina, version_id, version_n) VALUES (?, ?, ?, ?, ?, 0, ?, ?, ?)')
                        ->execute([nuevoId('n'), $p['id'], $u['id'], 'Versión v' . $n . ': ' . $cambios, $t + 1, $entrada, $vid, $n]);
                }
                marcarCambio($db);
                $db->commit();
            } catch (Throwable $e) {
                $db->rollBack();
                throw $e;
            }
            responder(['version' => ['id' => $vid, 'n' => $n, 'entrada' => $entrada, 'archivos' => count($limpia), 'bytes' => $total, 'fecha' => $t, 'por' => $u['id'], 'nombreZip' => $nombreZip]]);

        case 'crearNota':
            $u = requerirUsuario($db);
            $p = proyecto($db, isset($E['proyectoId']) ? $E['proyectoId'] : '');
            $txt = texto(isset($E['texto']) ? $E['texto'] : '', 4000);
            if ($txt === '') {
                fallo('Escribe la nota.');
            }
            $id = nuevoId('n');
            $db->prepare('INSERT INTO vt_notas (id, proyecto_id, autor, texto, creada, resuelta, pagina, version_id, version_n) VALUES (?, ?, ?, ?, ?, 0, ?, ?, ?)')->execute([
                $id, $p['id'], $u['id'], $txt, ahora(),
                !empty($E['pagina']) ? texto($E['pagina'], 500) : null,
                !empty($E['versionId']) ? texto($E['versionId'], 40) : null,
                isset($E['versionN']) && is_numeric($E['versionN']) ? (int) $E['versionN'] : null,
            ]);
            marcarCambio($db);
            responder(['id' => $id]);

        case 'resolverNota':
            $u = requerirUsuario($db);
            $r = !empty($E['resuelta']);
            $db->prepare('UPDATE vt_notas SET resuelta = ?, resuelta_por = ?, resuelta_en = ? WHERE id = ?')->execute([$r ? 1 : 0, $r ? $u['id'] : null, $r ? ahora() : null, isset($E['id']) ? (string) $E['id'] : '']);
            marcarCambio($db);
            responder(['ok' => true]);

        case 'borrarNota':
            $u = requerirUsuario($db);
            $id = isset($E['id']) ? (string) $E['id'] : '';
            $st = $db->prepare('SELECT autor FROM vt_notas WHERE id = ?');
            $st->execute([$id]);
            $autor = $st->fetchColumn();
            if ($autor === false) {
                responder(['ok' => true]);
            }
            if ($autor !== $u['id'] && !$u['esAdmin']) {
                fallo('Solo quien escribió la nota puede borrarla.', 403);
            }
            $db->prepare('DELETE FROM vt_notas WHERE id = ?')->execute([$id]);
            marcarCambio($db);
            responder(['ok' => true]);

        case 'crearTiempo':
            $u = requerirUsuario($db);
            /* v8: el tiempo puede ser de una tarea (si es una tarea diaria, no tiene proyecto) */
            $tid = texto(campo($E, 'tareaId', ''), 40);
            if ($tid !== '') {
                $tt = tareaFila($db, $tid);
                if (!puedeVerTarea($tt, $u)) {
                    fallo('Esa tarea ya no existe.', 404);
                }
                $pid = (string) $tt['proyecto_id'];
            } else {
                $p = proyecto($db, isset($E['proyectoId']) ? $E['proyectoId'] : '');
                $pid = $p['id'];
                $tid = null;
            }
            $miembro = normUsuario(isset($E['miembro']) ? $E['miembro'] : '');
            if (!existeUsuario($db, $miembro)) {
                $miembro = $u['id'];
            }
            $min = (int) round(isset($E['minutos']) && is_numeric($E['minutos']) ? (float) $E['minutos'] : 0);
            if ($min < 1 || $min > 1440) {
                fallo('Escribe las horas trabajadas, entre 0,25 y 24.');
            }
            $id = nuevoId('t');
            $db->prepare('INSERT INTO vt_tiempos (id, proyecto_id, tarea_id, miembro, minutos, fecha, inicio, fin, nota, origen, creado, por) VALUES (?, ?, ?, ?, ?, ?, NULL, NULL, ?, ?, ?, ?)')->execute([
                $id, $pid, $tid, $miembro, $min, isset($E['fecha']) && esFecha($E['fecha']) ? $E['fecha'] : date('Y-m-d'),
                texto(isset($E['nota']) ? $E['nota'] : '', 140), 'manual', ahora(), $u['id'],
            ]);
            marcarCambio($db);
            responder(['id' => $id]);

        case 'borrarTiempo':
            $u = requerirUsuario($db);
            $id = isset($E['id']) ? (string) $E['id'] : '';
            $st = $db->prepare('SELECT miembro, por FROM vt_tiempos WHERE id = ?');
            $st->execute([$id]);
            $fila = $st->fetch();
            if (!$fila) {
                responder(['ok' => true]);
            }
            if ($fila['miembro'] !== $u['id'] && $fila['por'] !== $u['id'] && !$u['esAdmin']) {
                fallo('Solo puedes borrar tus propias horas.', 403);
            }
            $db->prepare('DELETE FROM vt_tiempos WHERE id = ?')->execute([$id]);
            marcarCambio($db);
            responder(['ok' => true]);

        case 'iniciarCrono':
            $u = requerirUsuario($db);
            $tid = texto(campo($E, 'tareaId', ''), 40);
            if ($tid !== '') {
                $tt = tareaFila($db, $tid);
                if (!puedeVerTarea($tt, $u)) {
                    fallo('Esa tarea ya no existe.', 404);
                }
                $pid = (string) $tt['proyecto_id'];
            } else {
                $p = proyecto($db, isset($E['proyectoId']) ? $E['proyectoId'] : '');
                $pid = $p['id'];
                $tid = null;
            }
            $previo = detenerCronoDe($db, $u['id'], isset($E['fecha']) ? $E['fecha'] : null);
            $inicio = ahora();
            $db->prepare('DELETE FROM vt_cronometros WHERE miembro = ?')->execute([$u['id']]);
            $db->prepare('INSERT INTO vt_cronometros (miembro, proyecto_id, tarea_id, inicio) VALUES (?, ?, ?, ?)')->execute([$u['id'], $pid, $tid, $inicio]);
            marcarCambio($db);
            responder(['inicio' => $inicio, 'previo' => $previo]);

        case 'detenerCrono':
            $u = requerirUsuario($db);
            $minimo = isset($E['minimo']) && is_numeric($E['minimo']) ? max(0, min(30, (int) $E['minimo'])) : 30;
            $r = detenerCronoDe($db, $u['id'], isset($E['fecha']) ? $E['fecha'] : null, $minimo);
            marcarCambio($db);
            responder($r ? $r : ['minutos' => 0, 'segundos' => 0, 'proyectoId' => null, 'tareaId' => null, 'tiempo' => null]);


        /* ============================================================== CRM */
        case 'crmGuardar':
            $u = requerirUsuario($db);
            $col = isset($E['col']) ? (string) $E['col'] : '';
            if (!isset($VT_CRM[$col])) {
                fallo('Colección no válida.');
            }
            $def = $VT_CRM[$col];
            $campos = isset($E['campos']) && is_array($E['campos']) ? $E['campos'] : [];
            $id = isset($E['id']) ? (string) $E['id'] : '';
            $fila = false;
            if ($id !== '') {
                $st = $db->prepare('SELECT * FROM ' . $def['tabla'] . ' WHERE id = ?');
                $st->execute([$id]);
                $fila = $st->fetch();
            }
            $nuevo = !empty($E['nuevo']) && !$fila;
            if (!$nuevo && !$fila) {
                fallo('Ese registro ya no existe.', 404);
            }
            if (!$nuevo && $col === 'interacciones') {
                fallo('El historial no se puede editar. Borra el registro y crea otro.', 400);
            }
            if ($nuevo && !preg_match('/^[a-z][a-z0-9]{6,40}$/', $id)) {
                $id = nuevoId($def['pref']);
            }
            $vals = [];
            foreach ($def['campos'] as $k => $d) {
                if (array_key_exists($k, $campos)) {
                    $vals[$d['col']] = crmValor($db, $d, $campos[$k]);
                }
            }
            foreach ($def['campos'] as $k => $d) {
                if (!empty($d['req']) && ($nuevo || array_key_exists($d['col'], $vals)) && (!isset($vals[$d['col']]) || $vals[$d['col']] === '' || $vals[$d['col']] === null)) {
                    fallo($d['req']);
                }
            }
            $t = ahora();
            $db->beginTransaction();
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
                    $db->prepare('INSERT INTO ' . $def['tabla'] . ' (' . implode(', ', array_keys($vals)) . ') VALUES (' . implode(', ', array_fill(0, count($vals), '?')) . ')')->execute(array_values($vals));
                    if ($col === 'interacciones') {
                        tocarContacto($db, $vals['cliente_id'], $vals['fecha']);
                    }
                    if ($col === 'oportunidades') {
                        registrarInteraccion($db, $vals['cliente_id'], 'sistema', 'Nueva oportunidad: «' . $vals['titulo'] . '»' . ($vals['valor'] ? ' por ' . fmtValor($vals['valor'], $vals['moneda']) : '') . '.', $u['id']);
                        if ($vals['etapa'] === 'ganado') {
                            $db->prepare("UPDATE vt_clientes SET tipo = 'cliente', actualizado = ? WHERE id = ? AND tipo <> 'cliente'")->execute([$t, $vals['cliente_id']]);
                        }
                    }
                } else {
                    if ($col === 'oportunidades' && isset($vals['etapa']) && $vals['etapa'] !== $fila['etapa']) {
                        $vals['etapa_desde'] = $t;
                        $vals['cerrada_en'] = in_array($vals['etapa'], ['ganado', 'perdido'], true) ? $t : null;
                        registrarInteraccion($db, $fila['cliente_id'], 'sistema', '«' . (isset($vals['titulo']) ? $vals['titulo'] : $fila['titulo']) . '» pasó a ' . $VT_ETAPAS[$vals['etapa']] . '.', $u['id']);
                        if ($vals['etapa'] === 'ganado') {
                            $db->prepare("UPDATE vt_clientes SET tipo = 'cliente', actualizado = ? WHERE id = ? AND tipo <> 'cliente'")->execute([$t, $fila['cliente_id']]);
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
                        $db->prepare('UPDATE ' . $def['tabla'] . ' SET ' . implode(', ', array_map(function ($c) { return $c . ' = ?'; }, array_keys($vals))) . ' WHERE id = ?')->execute(array_merge(array_values($vals), [$id]));
                    }
                }
                marcarCambio($db);
                $db->commit();
            } catch (Throwable $e) {
                $db->rollBack();
                throw $e;
            }
            responder(['ok' => true, 'id' => $id]);

        case 'crmBorrar':
            $u = requerirUsuario($db);
            $col = isset($E['col']) ? (string) $E['col'] : '';
            if (!isset($VT_CRM[$col])) {
                fallo('Colección no válida.');
            }
            $tabla = $VT_CRM[$col]['tabla'];
            $id = isset($E['id']) ? (string) $E['id'] : '';
            $st = $db->prepare('SELECT * FROM ' . $tabla . ' WHERE id = ?');
            $st->execute([$id]);
            $fila = $st->fetch();
            if (!$fila) {
                responder(['ok' => true]);
            }
            if ($col === 'clientes' && !$u['esAdmin']) {
                fallo('Solo un administrador puede eliminar clientes.', 403, 'admin');
            }
            if ($col === 'interacciones' && !$u['esAdmin'] && ($fila['usuario'] !== $u['id'] || in_array($fila['tipo'], ['sistema', 'portal'], true))) {
                fallo('Solo quien lo registró puede borrarlo.', 403);
            }
            if (($col === 'oportunidades' || $col === 'plantillas') && !$u['esAdmin'] && $fila['creado_por'] !== $u['id'] && (!isset($fila['encargado']) || $fila['encargado'] !== $u['id'])) {
                fallo('Solo quien lo creó o un administrador puede borrarlo.', 403);
            }
            $db->beginTransaction();
            try {
                if ($col === 'clientes') {
                    foreach (['vt_interacciones', 'vt_recordatorios', 'vt_oportunidades', 'vt_mensajes', 'vt_portal_sesiones', 'vt_portal_enlaces'] as $tb) {
                        $db->prepare('DELETE FROM ' . $tb . ' WHERE cliente_id = ?')->execute([$id]);
                    }
                    $db->prepare('UPDATE vt_proyectos SET cliente_id = NULL WHERE cliente_id = ?')->execute([$id]);
                }
                $db->prepare('DELETE FROM ' . $tabla . ' WHERE id = ?')->execute([$id]);
                marcarCambio($db);
                $db->commit();
            } catch (Throwable $e) {
                $db->rollBack();
                throw $e;
            }
            responder(['ok' => true]);

        case 'crmCliente':
            requerirUsuario($db);
            $cli = cliente($db, isset($_GET['id']) ? (string) $_GET['id'] : '');
            $st = $db->prepare('SELECT * FROM vt_interacciones WHERE cliente_id = ? ORDER BY fecha DESC, creado DESC LIMIT 500');
            $st->execute([$cli['id']]);
            $inter = array_map('mapInteraccion', $st->fetchAll());
            $st = $db->prepare('SELECT * FROM vt_portal_enlaces WHERE cliente_id = ? AND (expira IS NULL OR expira > ?) ORDER BY creado DESC');
            $st->execute([$cli['id'], ahora()]);
            $enlaces = array_map(function ($r) {
                return ['id' => substr($r['token'], 0, 12), 'creado' => (int) $r['creado'], 'creadoPor' => $r['creado_por'], 'expira' => entero($r['expira']), 'ultimoUso' => entero($r['ultimo_uso']), 'usos' => (int) $r['usos'], 'origen' => $r['origen']];
            }, $st->fetchAll());
            $st = $db->prepare('SELECT MAX(visto) FROM vt_portal_sesiones WHERE cliente_id = ?');
            $st->execute([$cli['id']]);
            $visto = $st->fetchColumn();
            $hilos = [];
            $st = $db->prepare('SELECT id FROM vt_proyectos WHERE cliente_id = ?');
            $st->execute([$cli['id']]);
            $ult = $db->prepare('SELECT * FROM vt_mensajes WHERE proyecto_id = ? ORDER BY fecha DESC LIMIT 1');
            $sin = $db->prepare("SELECT COUNT(*) FROM vt_mensajes WHERE proyecto_id = ? AND autor_tipo = 'cliente' AND leido_equipo = 0");
            foreach ($st->fetchAll(PDO::FETCH_COLUMN) as $pid) {
                $ult->execute([$pid]);
                $m = $ult->fetch();
                $sin->execute([$pid]);
                $hilos[$pid] = ['ultimo' => $m ? mapMensaje($m) : null, 'sinLeer' => (int) $sin->fetchColumn()];
            }
            responder(['interacciones' => $inter, 'enlaces' => $enlaces, 'visto' => $visto ? (int) $visto : null, 'hilos' => (object) $hilos]);

        /* ============================================================== Mensajes con el cliente */
        case 'mensajes':
            requerirUsuario($db);
            $p = proyecto($db, isset($_GET['proyecto']) ? $_GET['proyecto'] : '');
            $st = $db->prepare('SELECT * FROM vt_mensajes WHERE proyecto_id = ? ORDER BY fecha, id');
            $st->execute([$p['id']]);
            $st2 = $db->prepare('SELECT MAX(visto) FROM vt_portal_sesiones WHERE cliente_id = ?');
            $st2->execute([(string) $p['cliente_id']]);
            $visto = $st2->fetchColumn();
            responder(['mensajes' => array_map('mapMensaje', $st->fetchAll()), 'visto' => $visto ? (int) $visto : null]);

        case 'enviarMensaje':
            $u = requerirUsuario($db);
            $p = proyecto($db, isset($E['proyectoId']) ? $E['proyectoId'] : '');
            if (empty($p['cliente_id'])) {
                fallo('Este proyecto no tiene cliente. Vincúlalo en Detalles.');
            }
            $cli = cliente($db, $p['cliente_id']);
            $txt = texto(isset($E['texto']) ? $E['texto'] : '', 4000);
            if ($txt === '') {
                fallo('Escribe el mensaje.');
            }
            $t = ahora();
            $id = nuevoId('x');
            $db->prepare('INSERT INTO vt_mensajes (id, proyecto_id, cliente_id, autor_tipo, autor, tipo, version_id, version_n, texto, fecha, leido_equipo, leido_cliente) VALUES (?, ?, ?, ?, ?, ?, NULL, NULL, ?, ?, 1, 0)')
                ->execute([$id, $p['id'], $cli['id'], 'equipo', $u['id'], 'texto', $txt, $t]);
            $db->prepare("UPDATE vt_mensajes SET leido_equipo = 1 WHERE proyecto_id = ? AND autor_tipo = 'cliente'")->execute([$p['id']]);
            marcarCambio($db);
            $correo = avisarCliente($db, $CFG, $cli, 'm_' . $p['id'], 10, 'Nuevo mensaje sobre ' . $p['nombre'], "Hola {nombre},\n\n" . nombreMiembro($db, $u['id']) . ' te escribió sobre ' . $p['nombre'] . ":\n\n«" . $txt . "»", 'Responder en tu portal');
            responder(['id' => $id, 'correo' => $correo]);

        case 'marcarLeidos':
            requerirUsuario($db);
            $p = proyecto($db, isset($E['proyectoId']) ? $E['proyectoId'] : '');
            $st = $db->prepare("UPDATE vt_mensajes SET leido_equipo = 1 WHERE proyecto_id = ? AND autor_tipo = 'cliente' AND leido_equipo = 0");
            $st->execute([$p['id']]);
            if ($st->rowCount()) {
                marcarCambio($db);
            }
            responder(['ok' => true]);

        /* ============================================================== Portal: lado del equipo */
        case 'portalCrearEnlace':
            $u = requerirUsuario($db);
            $cli = cliente($db, isset($E['clienteId']) ? $E['clienteId'] : '');
            $dias = isset($E['dias']) && is_numeric($E['dias']) ? max(0, min(365, (int) $E['dias'])) : 0;
            $tok = crearEnlacePortal($db, $cli['id'], $u['id'], $dias, 'manual');
            registrarInteraccion($db, $cli['id'], 'sistema', 'Se creó un enlace al portal del cliente' . ($dias ? ' (vence en ' . $dias . ' días)' : '') . '.', $u['id']);
            marcarCambio($db);
            responder(['token' => $tok, 'url' => urlPanel() . '#acceso=' . $tok]);

        case 'portalRevocar':
            $u = requerirUsuario($db);
            $cli = cliente($db, isset($E['clienteId']) ? $E['clienteId'] : '');
            $uno = isset($E['enlace']) && preg_match('/^[a-f0-9]{12}$/', (string) $E['enlace']) ? (string) $E['enlace'] : null;
            if ($uno) {
                $st = $db->prepare('SELECT token FROM vt_portal_enlaces WHERE cliente_id = ? AND token LIKE ?');
                $st->execute([$cli['id'], $uno . '%']);
                $toks = $st->fetchAll(PDO::FETCH_COLUMN);
            } else {
                $st = $db->prepare('SELECT token FROM vt_portal_enlaces WHERE cliente_id = ?');
                $st->execute([$cli['id']]);
                $toks = $st->fetchAll(PDO::FETCH_COLUMN);
            }
            foreach ($toks as $tk) {
                $db->prepare('DELETE FROM vt_portal_sesiones WHERE enlace = ?')->execute([$tk]);
                $db->prepare('DELETE FROM vt_portal_enlaces WHERE token = ?')->execute([$tk]);
            }
            if ($toks) {
                registrarInteraccion($db, $cli['id'], 'sistema', $uno ? 'Se revocó un enlace al portal.' : 'Se revocaron todos los enlaces al portal.', $u['id']);
                marcarCambio($db);
            }
            responder(['ok' => true, 'revocados' => count($toks)]);

        case 'portalInvitar':
            $u = requerirUsuario($db);
            $cli = cliente($db, isset($E['clienteId']) ? $E['clienteId'] : '');
            if (!correoValido((string) $cli['correo'])) {
                fallo('Este cliente no tiene un correo válido. Agrégalo en Editar cliente.');
            }
            if (!correoActivo(cfgCorreo($db, $CFG))) {
                fallo('Los correos automáticos están apagados. Un administrador puede activarlos en «Correo del panel».', 409, 'correo_apagado');
            }
            $tok = crearEnlacePortal($db, $cli['id'], $u['id'], 30, 'invitacion');
            $firma = isset($VT_EMPRESAS[$cli['empresa_vdn']]) ? $VT_EMPRESAS[$cli['empresa_vdn']] : 'VDN Value';
            $yo = nombreMiembro($db, $u['id']);
            $st = $db->prepare('SELECT correo FROM vt_usuarios WHERE id = ?');
            $st->execute([$u['id']]);
            $miCorreo = (string) $st->fetchColumn();
            try {
                enviarCorreoA($db, $CFG, $cli['correo'], 'Tu portal de proyectos con ' . $firma, 'Hola ' . primerNombre($cli) . ",\n\nPreparamos un espacio para que veas tus proyectos con " . $firma . ", nos dejes comentarios y apruebes cada versión.\n\nEl enlace es personal y vence en 30 días. Si vence, te mandamos otro.\n\n" . $yo . ' · ' . $firma, 'Entrar a mi portal', urlPanel() . '#acceso=' . $tok, $firma, $miCorreo ?: null);
            } catch (Throwable $e) {
                $db->prepare('DELETE FROM vt_portal_enlaces WHERE token = ?')->execute([hash('sha256', $tok)]);
                fallo('No se pudo enviar el correo: ' . $e->getMessage(), 502, 'correo_error');
            }
            registrarInteraccion($db, $cli['id'], 'correo', 'Invitación al portal enviada a ' . $cli['correo'] . '.', $u['id']);
            tocarContacto($db, $cli['id'], ahora());
            marcarCambio($db);
            responder(['ok' => true]);

        case 'enviarCorreo':
            $u = requerirUsuario($db);
            $cli = cliente($db, isset($E['clienteId']) ? $E['clienteId'] : '');
            $asunto = texto(isset($E['asunto']) ? $E['asunto'] : '', 200);
            $txt = texto(isset($E['texto']) ? $E['texto'] : '', 8000);
            if ($asunto === '' || $txt === '') {
                fallo('Escribe el asunto y el mensaje.');
            }
            if (!correoValido((string) $cli['correo'])) {
                fallo('Este cliente no tiene un correo válido.');
            }
            if (!correoActivo(cfgCorreo($db, $CFG))) {
                fallo('Los correos automáticos están apagados. Un administrador puede activarlos en «Correo del panel».', 409, 'correo_apagado');
            }
            $firma = isset($VT_EMPRESAS[$cli['empresa_vdn']]) ? $VT_EMPRESAS[$cli['empresa_vdn']] : 'VDN Value';
            $st = $db->prepare('SELECT correo FROM vt_usuarios WHERE id = ?');
            $st->execute([$u['id']]);
            $miCorreo = (string) $st->fetchColumn();
            try {
                enviarCorreoA($db, $CFG, $cli['correo'], $asunto, $txt, '', '', $firma, $miCorreo ?: null);
            } catch (Throwable $e) {
                fallo('No se pudo enviar el correo: ' . $e->getMessage(), 502, 'correo_error');
            }
            if (!empty($E['registrar'])) {
                registrarInteraccion($db, $cli['id'], 'correo', $asunto . "\n\n" . $txt, $u['id']);
                tocarContacto($db, $cli['id'], ahora());
            }
            marcarCambio($db);
            responder(['ok' => true]);

        /* ============================================================== Correo: ajustes */
        case 'correoAjustes':
            requerirAdmin($db);
            $c = cfgCorreo($db, $CFG);
            $estado = json_decode((string) ajuste($db, 'correo_estado'), true);
            responder(['modo' => $c['modo'], 'host' => $c['host'], 'puerto' => (int) $c['puerto'], 'seguridad' => $c['seguridad'], 'usuario' => $c['usuario'],
                'tieneClave' => $c['clave'] !== '', 'remitente' => $c['remitente'], 'nombre' => $c['nombre'], 'verificar' => (bool) $c['verificar'],
                'desdeConfig' => $c['desdeConfig'], 'activo' => correoActivo($c), 'estado' => is_array($estado) ? $estado : null, 'cifrado' => function_exists('openssl_encrypt'), 'porHora' => porHora($c)]);

        case 'correoGuardar':
            requerirAdmin($db);
            if (isset($CFG['correo']) && is_array($CFG['correo'])) {
                fallo('El correo está configurado en config.php. Cámbialo ahí.', 409);
            }
            $modo = isset($E['modo']) && in_array($E['modo'], ['apagado', 'smtp', 'mail'], true) ? $E['modo'] : 'apagado';
            $remitente = texto(isset($E['remitente']) ? $E['remitente'] : '', 160);
            if ($modo !== 'apagado' && !correoValido($remitente)) {
                fallo('Escribe el correo que envía los avisos (por ejemplo avisos@tudominio.com).');
            }
            $host = texto(isset($E['host']) ? $E['host'] : '', 160);
            if ($modo === 'smtp' && !preg_match('/^[A-Za-z0-9.\-]+$/', $host)) {
                fallo('Escribe el servidor de correo (por ejemplo mail.tudominio.com).');
            }
            $previo = json_decode((string) ajuste($db, 'correo'), true);
            $cifrada = is_array($previo) && !empty($previo['claveCifrada']) ? $previo['claveCifrada'] : '';
            if (isset($E['clave']) && is_string($E['clave']) && $E['clave'] !== '') {
                $cifrada = cifrar($E['clave'], $CFG);
                if ($cifrada === null) {
                    fallo('Tu hosting no tiene la extensión openssl de PHP para guardar la contraseña cifrada. Actívala en cPanel o configura el correo en config.php.', 409);
                }
            }
            $cfg = [
                'modo' => $modo, 'host' => $host, 'puerto' => isset($E['puerto']) && is_numeric($E['puerto']) ? max(1, min(65535, (int) $E['puerto'])) : 465,
                'seguridad' => isset($E['seguridad']) && in_array($E['seguridad'], ['ssl', 'tls', 'ninguna'], true) ? $E['seguridad'] : 'ssl',
                'usuario' => texto(isset($E['usuario']) ? $E['usuario'] : '', 160), 'claveCifrada' => $cifrada, 'remitente' => $remitente,
                'nombre' => limpiarCabecera(texto(isset($E['nombre']) ? $E['nombre'] : 'VDN Value', 80)) ?: 'VDN Value', 'verificar' => !isset($E['verificar']) || !empty($E['verificar']),
                'porHora' => isset($E['porHora']) && is_numeric($E['porHora']) ? max(1, min(1000, (int) $E['porHora'])) : 50,
            ];
            ponerAjuste($db, 'correo', json_encode($cfg, JSON_UNESCAPED_UNICODE));
            marcarCambio($db);
            responder(['ok' => true, 'activo' => correoActivo(cfgCorreo($db, $CFG))]);

        case 'correoProbar':
            $u = requerirAdmin($db);
            $para = texto(isset($E['para']) ? $E['para'] : '', 160);
            if (!correoValido($para)) {
                fallo('Escribe un correo válido para la prueba.');
            }
            try {
                $r = enviarCorreoA($db, $CFG, $para, 'Prueba de correo de la Vitrina', 'Hola ' . nombreMiembro($db, $u['id']) . ",\n\nSi lees esto, los correos automáticos del panel funcionan.", '', '', 'VDN Value');
            } catch (Throwable $e) {
                fallo('No se pudo enviar: ' . $e->getMessage(), 502, 'correo_error');
            }
            if ($r === 'apagado') {
                fallo('Los correos están apagados. Elige SMTP o mail() y guarda primero.', 409, 'correo_apagado');
            }
            responder(['ok' => true]);

        case 'miCorreo':
            $u = requerirUsuario($db);
            $c = texto(isset($E['correo']) ? $E['correo'] : '', 160);
            if ($c !== '' && !correoValido($c)) {
                fallo('Ese correo no es válido.');
            }
            $db->prepare('UPDATE vt_usuarios SET correo = ? WHERE id = ?')->execute([$c === '' ? null : $c, $u['id']]);
            marcarCambio($db);
            responder(['ok' => true]);

        /* ============================================================== Portal: lado del cliente */
        case 'portalEntrar':
            $tok = isset($E['token']) ? (string) $E['token'] : '';
            $t = ahora();
            $fila = false;
            if (preg_match('/^[A-Za-z0-9_\-]{30,64}$/', $tok)) {
                $st = $db->prepare('SELECT e.*, c.nombre, c.contacto FROM vt_portal_enlaces e JOIN vt_clientes c ON c.id = e.cliente_id WHERE e.token = ?');
                $st->execute([hash('sha256', $tok)]);
                $fila = $st->fetch();
            }
            if (!$fila || ($fila['expira'] !== null && (int) $fila['expira'] < $t)) {
                usleep(300000);
                fallo('Este enlace no es válido o ya venció. Pide uno nuevo al equipo.', 403, 'enlace');
            }
            $ses = bin2hex(random_bytes(32));
            $exp = $t + VT_DIAS_PORTAL * 86400000;
            if ($fila['expira'] !== null) {
                $exp = min($exp, max((int) $fila['expira'], $t + 86400000));
            }
            $db->prepare('DELETE FROM vt_portal_sesiones WHERE expira < ?')->execute([$t]);
            $db->prepare('INSERT INTO vt_portal_sesiones (token, cliente_id, enlace, creada, expira, visto) VALUES (?, ?, ?, ?, ?, ?)')->execute([hash('sha256', $ses), $fila['cliente_id'], $fila['token'], $t, $exp, $t]);
            $db->prepare('UPDATE vt_portal_enlaces SET ultimo_uso = ?, usos = usos + 1 WHERE token = ?')->execute([$t, $fila['token']]);
            ponerCookiePortal($ses, intdiv($exp, 1000));
            responder(['ok' => true, 'cliente' => $fila['nombre'], 'contacto' => (string) $fila['contacto']]);

        case 'portalDatos':
            $pc = requerirPortal($db);
            $v = versionDatos($db);
            if (isset($_GET['v']) && (string) $_GET['v'] === (string) $v) {
                responder(['sinCambios' => true, 'v' => $v, 'ahora' => ahora()]);
            }
            $st = $db->prepare('SELECT p.*, v.id AS v_id, v.n AS v_n, v.entrada AS v_entrada, v.archivos AS v_archivos, v.bytes AS v_bytes, v.fecha AS v_fecha, v.subido_por AS v_por, v.nombre_zip AS v_zip FROM vt_proyectos p LEFT JOIN vt_versiones v ON v.id = p.version_id WHERE p.cliente_id = ? ORDER BY p.actualizado DESC');
            $st->execute([$pc['id']]);
            $apr = $db->prepare("SELECT tipo, fecha, version_n, texto FROM vt_mensajes WHERE proyecto_id = ? AND version_id = ? AND tipo IN ('aprobado', 'cambios') ORDER BY fecha DESC LIMIT 1");
            $sin = $db->prepare("SELECT COUNT(*) FROM vt_mensajes WHERE proyecto_id = ? AND autor_tipo = 'equipo' AND leido_cliente = 0");
            $proyectos = [];
            foreach ($st->fetchAll() as $r) {
                $p = mapProyecto($r);
                $sin->execute([$r['id']]);
                $a = false;
                if ($p['version']) {
                    $apr->execute([$r['id'], $p['version']['id']]);
                    $a = $apr->fetch();
                }
                $proyectos[] = ['id' => $p['id'], 'nombre' => $p['nombre'], 'estado' => $p['estado'], 'entrega' => $p['entrega'], 'encargado' => $p['encargado'] ? nombreMiembro($db, $p['encargado']) : null,
                    'paginaInicio' => $p['paginaInicio'], 'version' => $p['version'] ? ['id' => $p['version']['id'], 'n' => $p['version']['n'], 'fecha' => $p['version']['fecha'], 'entrada' => $p['version']['entrada']] : null,
                    'actualizado' => $p['actualizado'], 'sinLeer' => (int) $sin->fetchColumn(),
                    'aprobacion' => $a ? ['tipo' => $a['tipo'], 'fecha' => (int) $a['fecha'], 'versionN' => entero($a['version_n'])] : null];
            }
            responder(['v' => $v, 'ahora' => ahora(), 'cliente' => ['nombre' => $pc['nombre'], 'contacto' => (string) $pc['contacto'], 'empresa' => isset($VT_EMPRESAS[$pc['empresa_vdn']]) ? $VT_EMPRESAS[$pc['empresa_vdn']] : 'VDN Value'], 'proyectos' => $proyectos]);

        case 'portalMensajes':
            $pc = requerirPortal($db);
            $p = proyectoDelCliente($db, isset($_GET['proyecto']) ? $_GET['proyecto'] : '', $pc['id']);
            $st = $db->prepare('SELECT * FROM vt_mensajes WHERE proyecto_id = ? ORDER BY fecha, id');
            $st->execute([$p['id']]);
            $lista = array_map(function ($r) use ($db) {
                return ['id' => $r['id'], 'mio' => $r['autor_tipo'] === 'cliente', 'autor' => $r['autor_tipo'] === 'equipo' ? nombreMiembro($db, $r['autor']) : (string) $r['autor'], 'tipo' => $r['tipo'], 'versionN' => entero($r['version_n']), 'texto' => $r['texto'], 'fecha' => (int) $r['fecha']];
            }, $st->fetchAll());
            responder(['mensajes' => $lista]);

        case 'portalEnviar':
            $pc = requerirPortal($db);
            $p = proyectoDelCliente($db, isset($E['proyectoId']) ? $E['proyectoId'] : '', $pc['id']);
            $tipo = isset($E['tipo']) && in_array($E['tipo'], ['texto', 'aprobado', 'cambios'], true) ? $E['tipo'] : 'texto';
            $txt = texto(isset($E['texto']) ? $E['texto'] : '', 4000);
            $vid = null;
            $vn = null;
            if ($tipo !== 'texto') {
                if (empty($p['version_id'])) {
                    fallo('Este proyecto todavía no tiene una versión para revisar.');
                }
                $st = $db->prepare('SELECT id, n FROM vt_versiones WHERE id = ? AND proyecto_id = ?');
                $st->execute([isset($E['versionId']) ? (string) $E['versionId'] : $p['version_id'], $p['id']]);
                $ver = $st->fetch();
                if (!$ver) {
                    fallo('Esa versión ya no está disponible. Recarga la página.', 409);
                }
                $vid = $ver['id'];
                $vn = (int) $ver['n'];
                if ($tipo === 'cambios' && $txt === '') {
                    fallo('Cuéntanos qué cambios necesitas.');
                }
                if ($tipo === 'aprobado' && $txt === '') {
                    $txt = 'Aprobé la versión v' . $vn . '.';
                }
            } elseif ($txt === '') {
                fallo('Escribe tu mensaje.');
            }
            $t = ahora();
            $autor = trim((string) $pc['contacto']) !== '' ? (string) $pc['contacto'] : $pc['nombre'];
            $db->prepare('INSERT INTO vt_mensajes (id, proyecto_id, cliente_id, autor_tipo, autor, tipo, version_id, version_n, texto, fecha, leido_equipo, leido_cliente) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 0, 1)')
                ->execute([nuevoId('x'), $p['id'], $pc['id'], 'cliente', texto($autor, 120), $tipo, $vid, $vn, $txt, $t]);
            $db->prepare("UPDATE vt_mensajes SET leido_cliente = 1 WHERE proyecto_id = ? AND autor_tipo = 'equipo'")->execute([$p['id']]);
            tocarContacto($db, $pc['id'], $t);
            if ($tipo !== 'texto') {
                registrarInteraccion($db, $pc['id'], 'portal', ($tipo === 'aprobado' ? 'Aprobó la versión v' . $vn . ' de «' . $p['nombre'] . '».' : 'Pidió cambios en la v' . $vn . ' de «' . $p['nombre'] . '»: ' . $txt), null, $t);
                registrar($db, $p['id'], null, $tipo === 'aprobado' ? 'aprobado' : 'cambios', ['n' => $vn, 'detalle' => $tipo === 'cambios' ? $txt : '']);
            }
            marcarCambio($db);
            $asunto = $tipo === 'aprobado' ? $pc['nombre'] . ' aprobó ' . $p['nombre'] . ' (v' . $vn . ')' : ($tipo === 'cambios' ? $pc['nombre'] . ' pidió cambios en ' . $p['nombre'] . ' (v' . $vn . ')' : $pc['nombre'] . ' escribió sobre ' . $p['nombre']);
            if ($tipo !== 'texto' || avisoPermitido($db, 'e_' . $p['id'], 10)) {
                foreach (correosEquipo($db, $p) as $para) {
                    avisar($db, $CFG, $para, $asunto, $autor . ' (' . $pc['nombre'] . ') escribió sobre ' . $p['nombre'] . ":\n\n«" . $txt . '»', 'Abrir en la Vitrina', urlPanel() . '#proyecto-' . $p['id'], 'Vitrina · VDN Value', correoValido((string) $pc['correo']) ? $pc['correo'] : null);
                }
            }
            responder(['ok' => true]);

        case 'portalLeidos':
            $pc = requerirPortal($db);
            $p = proyectoDelCliente($db, isset($E['proyectoId']) ? $E['proyectoId'] : '', $pc['id']);
            $st = $db->prepare("UPDATE vt_mensajes SET leido_cliente = 1 WHERE proyecto_id = ? AND autor_tipo = 'equipo' AND leido_cliente = 0");
            $st->execute([$p['id']]);
            if ($st->rowCount()) {
                marcarCambio($db);
            }
            responder(['ok' => true]);

        case 'portalSalir':
            $tok = isset($_COOKIE[VT_COOKIE_PORTAL]) ? $_COOKIE[VT_COOKIE_PORTAL] : '';
            if (is_string($tok) && preg_match('/^[a-f0-9]{64}$/', $tok)) {
                $db->prepare('DELETE FROM vt_portal_sesiones WHERE token = ?')->execute([hash('sha256', $tok)]);
            }
            ponerCookiePortal('', 1);
            responder(['ok' => true]);

        /* ============================================================== Versiones: volver a una anterior y descargas */
        case 'restaurarVersion':
            $u = requerirUsuario($db);
            $p = proyecto($db, isset($E['proyectoId']) ? $E['proyectoId'] : '');
            $st = $db->prepare('SELECT id, n FROM vt_versiones WHERE id = ? AND proyecto_id = ?');
            $st->execute([isset($E['versionId']) ? (string) $E['versionId'] : '', $p['id']]);
            $ver = $st->fetch();
            if (!$ver) {
                fallo('Esa versión ya no existe.', 404);
            }
            if ($ver['id'] !== $p['version_id']) {
                $db->prepare('UPDATE vt_proyectos SET version_id = ?, pagina_inicio = NULL, actualizado = ? WHERE id = ?')->execute([$ver['id'], ahora(), $p['id']]);
                registrar($db, $p['id'], $u['id'], 'restaurar', ['n' => (int) $ver['n']]);
                marcarCambio($db);
            }
            responder(['ok' => true, 'version' => ['id' => $ver['id'], 'n' => (int) $ver['n']]]);

        case 'registrarDescarga':
            $u = requerirUsuario($db);
            $p = proyecto($db, isset($E['proyectoId']) ? $E['proyectoId'] : '');
            $st = $db->prepare('SELECT n FROM vt_versiones WHERE id = ? AND proyecto_id = ?');
            $st->execute([isset($E['versionId']) ? (string) $E['versionId'] : '', $p['id']]);
            $n = $st->fetchColumn();
            if ($n === false) {
                fallo('Esa versión ya no existe.', 404);
            }
            registrar($db, $p['id'], $u['id'], 'descarga', ['n' => (int) $n]);
            marcarCambio($db);
            responder(['ok' => true]);

        case 'bdDatos':
            requerirUsuario($db);
            responder(datosBd($db, $CFG));

        case 'bdImportar':
            $u = requerirUsuario($db);
            $k = (int) campo($E, 'k', 0);
            $total = (int) campo($E, 'total', 1);
            if ($total < 1 || $total > 500 || $k < 0 || $k >= $total) {
                fallo('Datos no válidos.');
            }
            $lista = is_array(campo($E, 'negocios', null)) ? $E['negocios'] : [];
            if (count($lista) > 2000) {
                fallo('Demasiados negocios en una sola parte.');
            }
            $L = is_array(campo($E, 'lote', null)) ? $E['lote'] : [];
            if ($k === 0) {
                $loteId = nuevoId('bl');
                $nombreLote = texto(campo($L, 'nombre'), 200);
                $db->prepare('INSERT INTO vt_bd_lotes (id, nombre, localidad, pais, filas, nuevos, actualizados, listo, fecha, por) VALUES (?, ?, ?, ?, 0, ?, ?, 0, ?, ?)')->execute([
                    $loteId, $nombreLote !== '' ? $nombreLote : 'Importación', texto(campo($L, 'localidad'), 100),
                    campoSi($L, 'pais', '/^[A-Z]{2}$/', 'ES'),
                    max(0, (int) campo($L, 'nuevos', 0)), max(0, (int) campo($L, 'actualizados', 0)), ahora(), $u['id'],
                ]);
            } else {
                $loteId = texto(campo($E, 'loteId'), 40);
                $st = $db->prepare('SELECT COUNT(*) FROM vt_bd_lotes WHERE id = ? AND listo = 0');
                $st->execute([$loteId]);
                if (!(int) $st->fetchColumn()) {
                    fallo('Esa importación ya no está en curso. Vuelve a importar el archivo.', 409);
                }
            }
            $ins = $db->prepare('REPLACE INTO vt_negocios (id, lote_id, nombre, email, whatsapp, datos, actualizado) VALUES (?, ?, ?, ?, ?, ?, ?)');
            $t = ahora();
            $n = 0;
            $db->beginTransaction();
            foreach ($lista as $x) {
                $neg = limpiarNegocio($x);
                if (!$neg) {
                    continue;
                }
                $ins->execute([$neg['id'], $loteId, $neg['nombre'], $neg['email'] !== '' ? $neg['email'] : null, $neg['whatsapp'] !== '' ? $neg['whatsapp'] : null, json_encode($neg, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES), $t]);
                $n++;
            }
            $db->prepare('UPDATE vt_bd_lotes SET filas = filas + ? WHERE id = ?')->execute([$n, $loteId]);
            $db->commit();
            if ($k === $total - 1) {
                foreach (is_array(campo($E, 'reemplazar', null)) ? $E['reemplazar'] : [] as $viejo) {
                    if (is_string($viejo) && $viejo !== $loteId) {
                        $db->prepare('DELETE FROM vt_negocios WHERE lote_id = ?')->execute([$viejo]);
                        $db->prepare('DELETE FROM vt_bd_lotes WHERE id = ?')->execute([$viejo]);
                    }
                }
                $db->prepare('UPDATE vt_bd_lotes SET listo = 1, fecha = ? WHERE id = ?')->execute([ahora(), $loteId]);
                marcarCambioBd($db);
            }
            responder(['ok' => true, 'loteId' => $loteId, 'guardados' => $n]);

        case 'bdBorrarLote':
            requerirAdmin($db);
            $id = texto(campo($E, 'id'), 40);
            $db->prepare('DELETE FROM vt_negocios WHERE lote_id = ?')->execute([$id]);
            $db->prepare('DELETE FROM vt_bd_lotes WHERE id = ?')->execute([$id]);
            marcarCambioBd($db);
            responder(['ok' => true]);

        case 'bdGuardar':
            $u = requerirUsuario($db);
            $id = texto(campo($E, 'id'), 40);
            $st = $db->prepare('SELECT COUNT(*) FROM vt_negocios WHERE id = ?');
            $st->execute([$id]);
            if (!(int) $st->fetchColumn()) {
                fallo('Ese negocio ya no está en la base de datos.', 404);
            }
            $c = is_array(campo($E, 'campos', null)) ? $E['campos'] : [];
            $set = [];
            if (array_key_exists('estado', $c)) {
                if (!in_array($c['estado'], $VT_ESTADOS_BD, true)) {
                    fallo('Estado no válido.');
                }
                $set['estado'] = $c['estado'];
            }
            if (array_key_exists('zona', $c)) {
                $z = texto($c['zona'], 100);
                $set['zona'] = $z !== '' ? $z : null;
            }
            if (array_key_exists('notas', $c)) {
                $set['notas'] = texto($c['notas'], 2000);
            }
            if (array_key_exists('ultimoContacto', $c)) {
                $set['ultimo_contacto'] = ahora();
            }
            if (array_key_exists('clienteId', $c)) {
                $cid = null;
                if (is_string($c['clienteId']) && $c['clienteId'] !== '') {
                    $st = $db->prepare('SELECT id FROM vt_clientes WHERE id = ?');
                    $st->execute([$c['clienteId']]);
                    $cid = $st->fetchColumn() ?: null;
                }
                $set['cliente_id'] = $cid;
            }
            if ($set) {
                guardarEstadoBd($db, $id, $set, $u['id']);
                marcarCambioBd($db);
            }
            responder(['ok' => true]);

        case 'bdNegocio':
            requerirUsuario($db);
            $st = $db->prepare("SELECT campana_id, estado, fecha FROM vt_envios WHERE negocio_id = ? AND estado NOT IN ('pendiente', 'enviando') ORDER BY fecha DESC LIMIT 50");
            $st->execute([isset($_GET['id']) ? (string) $_GET['id'] : '']);
            responder(['envios' => array_map(function ($r) {
                return ['campanaId' => $r['campana_id'], 'estado' => $r['estado'], 'fecha' => (int) $r['fecha']];
            }, $st->fetchAll())]);

        /* Varios negocios a la vez: solo el estado (los clientes no cambian). */
        case 'bdGuardarVarios':
            $u = requerirUsuario($db);
            $ids = is_array(campo($E, 'ids', null)) ? array_slice($E['ids'], 0, VT_MAX_DEST) : [];
            $estado = campo(campo($E, 'campos', []), 'estado', null);
            if (!in_array($estado, $VT_ESTADOS_BD, true) || $estado === 'cliente') {
                fallo('Estado no válido.');
            }
            $st = $db->prepare('SELECT e.estado FROM vt_negocios n LEFT JOIN vt_bd_estados e ON e.negocio_id = n.id WHERE n.id = ?');
            $hechos = 0;
            $db->beginTransaction();
            foreach ($ids as $id) {
                if (!is_string($id)) {
                    continue;
                }
                $st->execute([$id]);
                $r = $st->fetch();
                $st->closeCursor();
                if (!$r || $r['estado'] === 'cliente') {
                    continue;
                }
                guardarEstadoBd($db, $id, ['estado' => $estado], $u['id']);
                $hechos++;
            }
            $db->commit();
            if ($hechos) {
                marcarCambioBd($db);
            }
            responder(['ok' => true, 'n' => $hechos]);

        /* Marcado a mano: respondió (con la campaña, o la del último envío que recibió). */
        case 'bdRespuesta':
            $u = requerirUsuario($db);
            $nid = texto(campo($E, 'negocioId'), 40);
            $cid = texto(campo($E, 'campanaId'), 40);
            if ($cid !== '') {
                $st = $db->prepare('SELECT COUNT(*) FROM vt_envios WHERE campana_id = ? AND negocio_id = ?');
                $st->execute([$cid, $nid]);
                if (!(int) $st->fetchColumn()) {
                    $cid = '';
                }
            }
            if ($cid === '') {
                $st = $db->prepare("SELECT campana_id FROM vt_envios WHERE negocio_id = ? AND estado = 'enviado' ORDER BY fecha DESC LIMIT 1");
                $st->execute([$nid]);
                $cid = (string) $st->fetchColumn();
            }
            $r = registrarRespuesta($db, $nid, $cid !== '' ? $cid : null, texto(campo($E, 'texto'), 500), 'manual', $u['id']);
            if (!$r) {
                fallo('Ese negocio ya no está en la base de datos.', 404);
            }
            responder(['ok' => true, 'campanaId' => $cid !== '' ? $cid : null]);

        /* Todo lo enviado, de todas las campañas, con su estado (para la vista Envíos). */
        case 'bdEnvios':
            requerirUsuario($db);
            $out = [];
            foreach ($db->query('SELECT e.campana_id, e.negocio_id, e.destino, e.estado, e.fecha, e.error, e.respuesta FROM vt_envios e JOIN vt_campanas c ON c.id = e.campana_id ORDER BY c.creada DESC, e.orden LIMIT 20000')->fetchAll() as $r) {
                $x = ['c' => $r['campana_id'], 'n' => $r['negocio_id'], 'd' => $r['destino'], 'e' => $r['estado'], 'f' => $r['fecha'] === null ? 0 : (int) $r['fecha']];
                if ($r['respuesta'] !== null) {
                    $x['r'] = (int) $r['respuesta'];
                }
                if ($r['error'] !== null && $r['error'] !== '') {
                    $x['er'] = $r['error'];
                }
                $out[] = $x;
            }
            responder(['v' => versionBd($db), 'envios' => $out]);

        case 'campanaCrear':
            $u = requerirUsuario($db);
            $canal = campo($E, 'canal');
            if (!in_array($canal, ['whatsapp', 'correo'], true)) {
                fallo('Elige si la campaña es por WhatsApp o por correo.');
            }
            /* Por ManyChat el mensaje es el flujo elegido en «ManyChat»: lo pone el servidor. */
            $via = campo($E, 'via') === 'manychat' ? 'manychat' : 'panel';
            $flujo = null;
            if ($via === 'manychat') {
                $mc = cfgManychat($db, $CFG);
                $f = mcActivo($mc, $CFG) ? mcFlujo($mc, $canal) : null;
                if (!$f) {
                    fallo('ManyChat no tiene un flujo de ' . ($canal === 'whatsapp' ? 'WhatsApp' : 'correo') . '. Un administrador lo elige en «ManyChat».', 409, 'mc_apagado');
                }
                $flujo = $f['ns'];
                $E['texto'] = 'Flujo de ManyChat: ' . $f['nombre'];
                $E['asunto'] = '';
            }
            $textoC = texto(campo($E, 'texto'), 3000);
            if ($textoC === '') {
                fallo('Escribe el mensaje.');
            }
            $asunto = $canal === 'correo' && $via === 'panel' ? limpiarCabecera(texto(campo($E, 'asunto'), 200)) : '';
            if ($canal === 'correo' && $via === 'panel' && $asunto === '') {
                fallo('Escribe el asunto del correo.');
            }
            $empresa = isset($VT_EMPRESAS[(string) campo($E, 'empresaVdn')]) ? $E['empresaVdn'] : 'value';
            $dest = is_array(campo($E, 'destinatarios', null)) ? $E['destinatarios'] : [];
            if (count($dest) > VT_MAX_DEST) {
                fallo('Una campaña llega a ' . VT_MAX_DEST . ' negocios como máximo. Filtra un poco más.');
            }
            $ids = [];
            foreach ($dest as $d) {
                if (is_string(campo($d, 'n', null))) {
                    $ids[$d['n']] = true;
                }
            }
            $filas = [];
            $vistos = [];
            $st = $db->prepare('SELECT n.email, n.whatsapp, e.estado FROM vt_negocios n LEFT JOIN vt_bd_estados e ON e.negocio_id = n.id WHERE n.id = ?');
            foreach (array_keys($ids) as $nid) {
                $st->execute([$nid]);
                $r = $st->fetch();
                $st->closeCursor();
                if (!$r || in_array((string) $r['estado'], ['baja', 'descartado', 'cliente'], true)) {
                    continue;
                }
                $destino = (string) ($canal === 'correo' ? $r['email'] : $r['whatsapp']);
                $clave = destinoBaja($canal, $destino);
                if ($destino === '' || isset($vistos[$clave]) || estaDeBaja($db, $canal, $destino)) {
                    continue;
                }
                $vistos[$clave] = true;
                $filas[] = [$nid, count($filas), $destino];
            }
            if (!$filas) {
                fallo('Ningún negocio de este filtro puede recibir la campaña.');
            }
            $id = nuevoId('bc');
            $t = ahora();
            $db->beginTransaction();
            $db->prepare('INSERT INTO vt_campanas (id, nombre, canal, empresa_vdn, asunto, texto, filtro, total, enviados, saltados, errores, estado, creada, actualizado, por, via, flujo, respuestas) VALUES (?, ?, ?, ?, ?, ?, ?, ?, 0, 0, 0, ?, ?, ?, ?, ?, ?, 0)')
                ->execute([$id, texto(campo($E, 'nombre'), 160) ?: 'Campaña', $canal, $empresa, $asunto, $textoC, texto(campo($E, 'filtro'), 300), count($filas), 'activa', $t, $t, $u['id'], $via, $flujo]);
            $ins = $db->prepare("INSERT INTO vt_envios (campana_id, negocio_id, orden, destino, estado) VALUES (?, ?, ?, ?, 'pendiente')");
            foreach ($filas as $f) {
                $ins->execute([$id, $f[0], $f[1], $f[2]]);
            }
            $db->commit();
            marcarCambioBd($db);
            responder(['ok' => true, 'id' => $id, 'total' => count($filas)]);

        case 'campanaDatos':
            requerirUsuario($db);
            $cam = campana($db, isset($_GET['id']) ? (string) $_GET['id'] : '');
            $st = $db->prepare('SELECT negocio_id, destino, estado, fecha, por, error, respuesta FROM vt_envios WHERE campana_id = ? ORDER BY orden');
            $st->execute([$cam['id']]);
            $destinatarios = [];
            $envios = [];
            foreach ($st->fetchAll() as $r) {
                $destinatarios[] = ['n' => $r['negocio_id'], 'd' => $r['destino']];
                if ($r['estado'] !== 'pendiente' && $r['estado'] !== 'enviando') {
                    $envios[] = ['negocioId' => $r['negocio_id'], 'estado' => $r['estado'], 'fecha' => (int) $r['fecha'], 'por' => $r['por'], 'error' => (string) $r['error'], 'respuesta' => $r['respuesta'] === null ? 0 : (int) $r['respuesta']];
                }
            }
            responder(['campana' => mapCampana($cam), 'destinatarios' => $destinatarios, 'envios' => $envios]);

        case 'campanaMarcar':
            $u = requerirUsuario($db);
            $cam = campana($db, campo($E, 'campanaId'));
            $nid = texto(campo($E, 'negocioId'), 40);
            $estado = campo($E, 'estado');
            if (!in_array($estado, ['enviado', 'saltado', 'baja', 'pendiente'], true)) {
                fallo('Estado no válido.');
            }
            $st = $db->prepare('SELECT * FROM vt_envios WHERE campana_id = ? AND negocio_id = ?');
            $st->execute([$cam['id'], $nid]);
            $env = $st->fetch();
            if (!$env) {
                fallo('Ese negocio no está en la campaña.', 404);
            }
            if ((int) $env['auto'] > 0 && in_array($env['estado'], ['enviado', 'enviando'], true)) {
                fallo((int) $env['auto'] === 2 ? 'Ese mensaje ya salió por ManyChat.' : 'Ese correo ya salió desde el servidor.', 409);
            }
            $db->prepare('UPDATE vt_envios SET estado = ?, fecha = ?, por = ?, error = NULL WHERE campana_id = ? AND negocio_id = ?')
                ->execute([$estado, $estado === 'pendiente' ? null : ahora(), $estado === 'pendiente' ? null : $u['id'], $cam['id'], $nid]);
            $n = negocioCompleto($db, $nid);
            if ($n && $estado === 'enviado') {
                marcarContactado($db, $n, $u['id']);
            }
            if ($n && $estado === 'baja') {
                guardarEstadoBd($db, $nid, ['estado' => 'baja'], $u['id']);
            }
            $res = recalcularCampana($db, $cam['id']);
            marcarCambioBd($db);
            responder(['ok' => true, 'pendientes' => $res['pendientes']]);

        /* Correos (SMTP) o ManyChat: salen desde el servidor, pocos por llamada y con un máximo por hora. */
        case 'campanaEnviar':
            $u = requerirUsuario($db);
            $cam = campana($db, campo($E, 'campanaId'));
            $esMc = $cam['via'] === 'manychat';
            if (!$esMc && $cam['canal'] !== 'correo') {
                fallo('Esta campaña es de WhatsApp: se envía uno por uno desde el panel.');
            }
            if ($esMc) {
                $mc = cfgManychat($db, $CFG);
                $mcClave = mcClave($mc, $CFG);
                if (empty($mc['activo']) || $mcClave === '') {
                    fallo('ManyChat está apagado. Un administrador lo activa en «ManyChat».', 409, 'mc_apagado');
                }
                if (empty($cam['flujo'])) {
                    fallo('Esta campaña no tiene flujo de ManyChat.', 409);
                }
                $limite = mcPorHora($mc);
            } else {
                $cc = cfgCorreo($db, $CFG);
                if (!correoActivo($cc)) {
                    fallo('El correo del panel está apagado. Un administrador lo activa en «Correo del panel».', 409, 'correo_apagado');
                }
                $limite = porHora($cc);
                $responderA = isset($u['correo']) && correoValido((string) $u['correo']) ? $u['correo'] : null;
            }
            if (function_exists('set_time_limit')) {
                @set_time_limit(90);
            }
            $db->prepare("UPDATE vt_envios SET estado = 'error', error = ? WHERE campana_id = ? AND estado = 'enviando' AND fecha < ?")
                ->execute(['No se confirmó el envío. Revisa si llegó antes de reintentar.', $cam['id'], ahora() - 900000]);
            $firma = isset($VT_EMPRESAS[$cam['empresa_vdn']]) ? $VT_EMPRESAS[$cam['empresa_vdn']] : 'VDN Value';
            $yo = nombreMiembro($db, $u['id']);
            $auto = $esMc ? 2 : 1;
            $maxLlamada = $esMc ? 8 : 10;
            $hechos = [];
            $error = null;
            $esperar = 0;
            $seguidos = 0;
            $t0 = microtime(true);
            $cupo = $db->prepare("SELECT COUNT(*) AS n, MIN(fecha) AS primero FROM vt_envios WHERE auto = ? AND estado IN ('enviado', 'enviando') AND fecha > ?");
            $sig = $db->prepare("SELECT * FROM vt_envios WHERE campana_id = ? AND estado = 'pendiente' ORDER BY orden LIMIT 1");
            $tomar = $db->prepare("UPDATE vt_envios SET estado = 'enviando', auto = ?, fecha = ?, por = ?, token_baja = ? WHERE campana_id = ? AND negocio_id = ? AND estado = 'pendiente'");
            $fin = $db->prepare('UPDATE vt_envios SET estado = ?, fecha = ?, error = ?, mc_id = ? WHERE campana_id = ? AND negocio_id = ?');
            $soltar = $db->prepare("UPDATE vt_envios SET estado = 'pendiente', auto = 0, fecha = NULL, por = NULL, token_baja = NULL WHERE campana_id = ? AND negocio_id = ?");
            while (count($hechos) < $maxLlamada && microtime(true) - $t0 < 20) {
                $cupo->execute([$auto, ahora() - 3600000]);
                $q = $cupo->fetch();
                $cupo->closeCursor();
                if ((int) $q['n'] >= $limite) {
                    $esperar = max(5000, (int) $q['primero'] + 3600000 - ahora() + 1000);
                    break;
                }
                $sig->execute([$cam['id']]);
                $env = $sig->fetch();
                $sig->closeCursor();
                if (!$env) {
                    break;
                }
                $tok = $esMc ? null : tokenAleatorio();
                $tomar->execute([$auto, ahora(), $u['id'], $tok === null ? null : hash('sha256', $tok), $cam['id'], $env['negocio_id']]);
                if ($tomar->rowCount() !== 1) {
                    continue;
                }
                $n = negocioCompleto($db, $env['negocio_id']);
                $saltar = null;
                if (!$n || in_array(isset($n['estado']) ? $n['estado'] : 'nuevo', ['baja', 'descartado', 'cliente'], true)) {
                    $saltar = 'saltado';
                } elseif (estaDeBaja($db, $cam['canal'], $env['destino'])) {
                    $saltar = 'baja';
                }
                if ($saltar) {
                    $fin->execute([$saltar, ahora(), null, null, $cam['id'], $env['negocio_id']]);
                    $hechos[] = ['negocioId' => $env['negocio_id'], 'estado' => $saltar, 'fecha' => ahora(), 'error' => ''];
                    continue;
                }
                try {
                    $mcId = null;
                    if ($esMc) {
                        $mcId = mcEnviarUno($db, $CFG, $mc, $mcClave, $cam, $n, $env['destino'], $u['id']);
                    } else {
                        enviarCorreoCampana($cc, $env['destino'], rellenarNegocio($cam['asunto'], $n, $yo, $firma), rellenarNegocio($cam['texto'], $n, $yo, $firma), $firma, urlPanel() . 'api.php?accion=baja&t=' . $tok, $responderA);
                    }
                    $fin->execute(['enviado', ahora(), null, $mcId, $cam['id'], $env['negocio_id']]);
                    marcarContactado($db, $n, $u['id']);
                    $hechos[] = ['negocioId' => $env['negocio_id'], 'estado' => 'enviado', 'fecha' => ahora(), 'error' => ''];
                    $seguidos = 0;
                } catch (Throwable $e) {
                    $msg = texto($e->getMessage(), 280);
                    error_log('Vitrina, campaña: ' . $e->getMessage());
                    /* ManyChat pidió esperar: este negocio vuelve a la cola y se sigue en un minuto. */
                    if ($e instanceof McEspera) {
                        $soltar->execute([$cam['id'], $env['negocio_id']]);
                        $esperar = 60000;
                        break;
                    }
                    $fin->execute(['error', ahora(), $msg, null, $cam['id'], $env['negocio_id']]);
                    $hechos[] = ['negocioId' => $env['negocio_id'], 'estado' => 'error', 'fecha' => ahora(), 'error' => $msg];
                    ponerAjuste($db, $esMc ? 'manychat_estado' : 'correo_estado', json_encode(['error' => $e->getMessage(), 'fecha' => ahora()], JSON_UNESCAPED_UNICODE));
                    /* Un número o correo que ManyChat no acepta no frena la campaña; un fallo general, sí. */
                    $seguidos++;
                    if (!$esMc || $e instanceof McGeneral || $seguidos >= 3) {
                        $error = ($esMc && $seguidos >= 3 && !($e instanceof McGeneral) ? 'Fallaron 3 envíos seguidos. ' : 'No se pudo enviar a ' . $env['destino'] . '. ') . $msg;
                        break;
                    }
                }
            }
            if ($hechos && !$error && $seguidos === 0) {
                ponerAjuste($db, $esMc ? 'manychat_estado' : 'correo_estado', json_encode(['ok' => ahora()]));
            }
            $res = recalcularCampana($db, $cam['id']);
            if ($hechos) {
                marcarCambioBd($db);
            }
            responder(['ok' => true, 'envios' => $hechos, 'pendientes' => $res['pendientes'], 'errores' => $res['errores'], 'esperar' => $esperar, 'error' => $error, 'porHora' => $limite, 'via' => $esMc ? 'manychat' : 'panel']);

        case 'campanaReintentar':
            requerirUsuario($db);
            $cam = campana($db, campo($E, 'campanaId'));
            $db->prepare("UPDATE vt_envios SET estado = 'pendiente', error = NULL, fecha = NULL WHERE campana_id = ? AND estado = 'error'")->execute([$cam['id']]);
            $res = recalcularCampana($db, $cam['id']);
            marcarCambioBd($db);
            responder(['ok' => true, 'pendientes' => $res['pendientes']]);

        case 'campanaBorrar':
            requerirUsuario($db);
            $cam = campana($db, campo($E, 'id'));
            /* Los correos que ya salieron conservan su enlace para darse de baja. */
            $db->prepare("DELETE FROM vt_envios WHERE campana_id = ? AND NOT (auto = 1 AND estado = 'enviado' AND token_baja IS NOT NULL)")->execute([$cam['id']]);
            $db->prepare('DELETE FROM vt_campanas WHERE id = ?')->execute([$cam['id']]);
            marcarCambioBd($db);
            responder(['ok' => true]);

        case 'baja':
            paginaBaja($db, $metodo);

        case 'manychatAjustes':
            requerirAdmin($db);
            $m = cfgManychat($db, $CFG);
            $clave = mcClave($m, $CFG);
            responder([
                'activo' => !empty($m['activo']), 'tieneClave' => $clave !== '', 'claveFin' => $clave !== '' ? substr($clave, -4) : '',
                'flujoWa' => mcFlujo($m, 'whatsapp'), 'flujoCorreo' => mcFlujo($m, 'correo'), 'campos' => (object) $m['campos'],
                'etiqueta' => (string) $m['etiqueta'], 'consentimiento' => (string) $m['consentimiento'], 'porHora' => mcPorHora($m),
                'pagina' => (string) $m['pagina'], 'webhook' => mcUrlWebhook($m, $CFG), 'estado' => json_decode((string) ajuste($db, 'manychat_estado'), true),
                'openssl' => function_exists('openssl_encrypt'),
            ]);

        /* Prueba la clave y trae los flujos, campos y etiquetas de la cuenta. No guarda nada. */
        case 'manychatProbar':
            requerirAdmin($db);
            $clave = texto(campo($E, 'clave'), 300);
            if ($clave === '') {
                $clave = mcClave(cfgManychat($db, $CFG), $CFG);
            }
            if ($clave === '') {
                fallo('Pega la clave de la API de ManyChat.');
            }
            if (!preg_match('/^[\x21-\x7e]{10,300}$/', $clave)) {
                fallo('Esa clave no parece válida: cópiala completa desde ManyChat → Settings → API.');
            }
            if (function_exists('set_time_limit')) {
                @set_time_limit(45);
            }
            try {
                $pag = mcLlamar($CFG, $clave, 'GET', '/fb/page/getInfo');
                mcPausa();
                $fl = mcLlamar($CFG, $clave, 'GET', '/fb/page/getFlows');
                mcPausa();
                $cp = mcLlamar($CFG, $clave, 'GET', '/fb/page/getCustomFields');
                mcPausa();
                $et = mcLlamar($CFG, $clave, 'GET', '/fb/page/getTags');
            } catch (Throwable $e) {
                fallo($e->getMessage(), 400);
            }
            $carpetas = [];
            foreach (is_array($fl) && isset($fl['folders']) && is_array($fl['folders']) ? $fl['folders'] : [] as $f) {
                if (is_array($f) && isset($f['id'])) {
                    $carpetas[(string) $f['id']] = texto(campo($f, 'name'), 80);
                }
            }
            $flujos = [];
            foreach (is_array($fl) && isset($fl['flows']) && is_array($fl['flows']) ? $fl['flows'] : [] as $f) {
                if (is_array($f) && !empty($f['ns'])) {
                    $car = (string) campo($f, 'folder_id', '');
                    $flujos[] = ['ns' => texto($f['ns'], 120), 'nombre' => texto(campo($f, 'name'), 160) ?: texto($f['ns'], 120), 'carpeta' => isset($carpetas[$car]) ? $carpetas[$car] : ''];
                }
            }
            $campos = [];
            foreach (is_array($cp) ? $cp : [] as $f) {
                if (is_array($f) && isset($f['name'])) {
                    $campos[] = ['nombre' => texto($f['name'], 100), 'tipo' => texto(campo($f, 'type'), 20)];
                }
            }
            $etiquetas = [];
            foreach (is_array($et) ? $et : [] as $f) {
                if (is_array($f) && isset($f['name'])) {
                    $etiquetas[] = texto($f['name'], 100);
                }
            }
            $nombrePag = is_array($pag) ? texto(campo($pag, 'name'), 160) : '';
            responder(['pagina' => $nombrePag, 'pro' => is_array($pag) && array_key_exists('is_pro', $pag) ? (bool) $pag['is_pro'] : null, 'flujos' => $flujos, 'campos' => $campos, 'etiquetas' => $etiquetas]);

        case 'manychatGuardar':
            requerirAdmin($db);
            $m = cfgManychat($db, $CFG);
            if (!function_exists('openssl_encrypt')) {
                fallo('El hosting no tiene OpenSSL, así que la clave no se puede guardar cifrada. Pide a soporte que lo active.', 500);
            }
            if (!empty($E['quitar'])) {
                $m['claveCifrada'] = '';
                $m['activo'] = false;
                $m['pagina'] = '';
                ponerAjuste($db, 'manychat', json_encode($m, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES));
                ponerAjuste($db, 'manychat_estado', null);
                marcarCambio($db);
                responder(['ok' => true, 'activo' => false, 'manychat' => null]);
            }
            $clave = texto(campo($E, 'clave'), 300);
            if ($clave !== '') {
                if (!preg_match('/^[\x21-\x7e]{10,300}$/', $clave)) {
                    fallo('Esa clave no parece válida: cópiala completa desde ManyChat → Settings → API.');
                }
                $cif = cifrar($clave, $CFG);
                if ($cif === null) {
                    fallo('No se pudo cifrar la clave en el servidor.', 500);
                }
                $m['claveCifrada'] = $cif;
            }
            $leerFlujo = function ($x) {
                if (!is_array($x)) {
                    return null;
                }
                $ns = texto(campo($x, 'ns'), 120);
                $nom = texto(campo($x, 'nombre'), 160);
                return preg_match('/^[A-Za-z0-9_:.\-]{3,120}$/', $ns) ? ['ns' => $ns, 'nombre' => $nom !== '' ? $nom : $ns] : null;
            };
            $m['flujoWa'] = $leerFlujo(campo($E, 'flujoWa', null));
            $m['flujoCorreo'] = $leerFlujo(campo($E, 'flujoCorreo', null));
            $campos = [];
            foreach (['negocio', 'zona', 'categoria'] as $k) {
                $v = texto(campo(campo($E, 'campos', []), $k), 100);
                if ($v !== '') {
                    $campos[$k] = $v;
                }
            }
            $m['campos'] = $campos;
            $m['etiqueta'] = texto(campo($E, 'etiqueta'), 100);
            $m['consentimiento'] = texto(campo($E, 'consentimiento'), 250);
            $m['porHora'] = max(1, min(1000, (int) campo($E, 'porHora', 60)));
            $pag = texto(campo($E, 'pagina'), 160);
            if ($pag !== '') {
                $m['pagina'] = $pag;
            }
            $m['activo'] = !empty($E['activo']);
            if ($m['activo']) {
                if (empty($m['claveCifrada'])) {
                    fallo('Pega la clave de la API de ManyChat.');
                }
                if (!$m['flujoWa'] && !$m['flujoCorreo']) {
                    fallo('Elige al menos un flujo: el de WhatsApp o el de correo.');
                }
                if ($m['flujoCorreo'] && $m['consentimiento'] === '') {
                    fallo('Para enviar correos por ManyChat, escribe la frase de consentimiento.');
                }
            }
            if (empty($m['webhookCifrado']) || !empty($E['nuevoWebhook'])) {
                $cif = cifrar(tokenAleatorio(), $CFG);
                if ($cif === null) {
                    fallo('No se pudo crear la dirección para las respuestas.', 500);
                }
                $m['webhookCifrado'] = $cif;
            }
            ponerAjuste($db, 'manychat', json_encode($m, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES));
            marcarCambio($db);
            responder(['ok' => true, 'activo' => mcActivo($m, $CFG), 'manychat' => resumenManychat($db, $CFG), 'webhook' => mcUrlWebhook($m, $CFG)]);

        /* Pregunta a ManyChat si respondieron los contactos de los últimos envíos (14 días). */
        case 'manychatRevisar':
            requerirUsuario($db);
            $m = cfgManychat($db, $CFG);
            $clave = mcClave($m, $CFG);
            if (empty($m['activo']) || $clave === '') {
                responder(['ok' => true, 'revisados' => 0, 'nuevos' => [], 'apagado' => true]);
            }
            $forzar = !empty($E['forzar']);
            if (!mcTomarTurno($db, $forzar ? 15000 : 90000)) {
                responder(['ok' => true, 'revisados' => 0, 'nuevos' => [], 'ocupado' => true]);
            }
            if (function_exists('set_time_limit')) {
                @set_time_limit(60);
            }
            $t = ahora();
            $st = $db->prepare("SELECT campana_id, negocio_id, mc_id, fecha FROM vt_envios WHERE auto = 2 AND estado = 'enviado' AND respuesta IS NULL AND mc_id IS NOT NULL AND fecha > ? AND (mc_revisado IS NULL OR mc_revisado < ?) ORDER BY COALESCE(mc_revisado, 0), fecha DESC LIMIT 40");
            $st->execute([$t - 14 * 86400000, $t - ($forzar ? 60000 : 600000)]);
            $grupos = [];
            foreach ($st->fetchAll() as $r) {
                $grupos[$r['mc_id']][] = $r;
            }
            $grupos = array_slice($grupos, 0, 25, true);
            $marcar = $db->prepare('UPDATE vt_envios SET mc_revisado = ? WHERE campana_id = ? AND negocio_id = ?');
            $nuevos = [];
            $revisados = 0;
            $error = null;
            foreach ($grupos as $sid => $filas) {
                if ($revisados) {
                    mcPausa();
                }
                try {
                    $info = mcLlamar($CFG, $clave, 'GET', '/fb/subscriber/getInfo', ['subscriber_id' => (string) $sid]);
                } catch (McGeneral $e) {
                    $error = $e->getMessage();
                    break;
                } catch (RuntimeException $e) {
                    $info = null;
                }
                $revisados++;
                foreach ($filas as $r) {
                    $marcar->execute([ahora(), $r['campana_id'], $r['negocio_id']]);
                }
                $cuando = is_array($info) ? mcFechaMs(campo($info, 'last_interaction', '')) : 0;
                if (!$cuando) {
                    continue;
                }
                /* La respuesta es al envío más reciente que salió antes de esa interacción. */
                $elegido = null;
                foreach ($filas as $r) {
                    if ((int) $r['fecha'] + 2000 < $cuando && (!$elegido || (int) $r['fecha'] > (int) $elegido['fecha'])) {
                        $elegido = $r;
                    }
                }
                if (!$elegido) {
                    continue;
                }
                $txt = texto(campo($info, 'last_input_text', ''), 500);
                if (esPalabraBaja($txt)) {
                    $n = negocioCompleto($db, $elegido['negocio_id']);
                    if ($n && !empty($n['whatsapp'])) {
                        anotarBaja($db, 'whatsapp', $n['whatsapp'], 'respuesta');
                    }
                    guardarEstadoBd($db, $elegido['negocio_id'], ['estado' => 'baja'], null);
                    marcarCambioBd($db);
                    continue;
                }
                $res = registrarRespuesta($db, $elegido['negocio_id'], $elegido['campana_id'], $txt, 'manychat', null, $cuando);
                if ($res && $res['nuevo']) {
                    $nuevos[] = ['negocioId' => $elegido['negocio_id'], 'nombre' => $res['negocio']['nombre']];
                }
            }
            if ($error) {
                ponerAjuste($db, 'manychat_estado', json_encode(['error' => $error, 'fecha' => ahora()], JSON_UNESCAPED_UNICODE));
            }
            avisarProspectos($db, $CFG);
            responder(['ok' => true, 'revisados' => $revisados, 'nuevos' => $nuevos, 'error' => $error]);

        /* Webhook de ManyChat: llega sin sesión ni cabecera del panel, con la clave secreta en la dirección. */
        case 'manychat':
            $m = cfgManychat($db, $CFG);
            $sec = !empty($m['webhookCifrado']) ? descifrar($m['webhookCifrado'], $CFG) : '';
            $dada = isset($_GET['clave']) && is_string($_GET['clave']) ? $_GET['clave'] : '';
            if ($sec === '' || $dada === '' || !hash_equals($sec, $dada)) {
                fallo('No autorizado.', 403);
            }
            if ($metodo !== 'POST') {
                responder(['ok' => true, 'listo' => true, 'mensaje' => 'La dirección para las respuestas de ManyChat funciona. ManyChat debe enviarle un POST.']);
            }
            $crudo = (string) file_get_contents('php://input');
            if (strlen($crudo) > 300000) {
                fallo('Datos demasiado grandes.', 413);
            }
            $P = json_decode($crudo, true);
            if (!is_array($P)) {
                $P = [];
                parse_str($crudo, $P);
            }
            responder(mcWebhook($db, $CFG, is_array($P) ? $P : []));

        /* Crear (sin id) o cambiar (con id) una tarea. Al cambiarla, solo se tocan los campos que llegan. */
        case 'tareaGuardar':
            $u = requerirUsuario($db);
            $id = texto(campo($E, 'id'), 40);
            $t0 = $id !== '' ? tareaFila($db, $id) : null;
            if ($t0 && !puedeVerTarea($t0, $u)) {
                fallo('Esa tarea ya no existe.', 404);
            }
            /* Sin proyecto es una tarea diaria: proyecto_id queda vacío y la fecha es el día en que toca. */
            $pidPedido = $t0 ? (string) $t0['proyecto_id'] : texto((string) campo($E, 'proyectoId', ''), 40);
            $p = $pidPedido !== '' ? proyecto($db, $pidPedido) : null;
            $f = $t0 ? $t0 : ['titulo' => '', 'detalle' => '', 'funcion' => null, 'asignado' => null, 'apoyo' => '[]', 'area' => null, 'estado' => 'pendiente', 'prioridad' => 'media', 'vence' => null, 'hecha_en' => null, 'hecha_por' => null];
            if (!$t0 || array_key_exists('titulo', $E)) {
                $f['titulo'] = texto(preg_replace('/\s+/u', ' ', (string) campo($E, 'titulo')), 160);
                if ($f['titulo'] === '') {
                    fallo('Escribe la tarea.');
                }
            }
            if (array_key_exists('detalle', $E)) {
                $f['detalle'] = texto($E['detalle'], 2000);
            }
            if (!$t0 || array_key_exists('funcion', $E)) {
                $fn = texto(preg_replace('/\s+/u', ' ', (string) campo($E, 'funcion', '')), 80);
                $f['funcion'] = $fn !== '' && $p ? $fn : null;
            }
            if (array_key_exists('asignado', $E)) {
                $f['asignado'] = is_string($E['asignado']) && (usuarioActivo($db, $E['asignado']) || ($t0 && $E['asignado'] === $t0['asignado'])) ? $E['asignado'] : null;
            }
            if (array_key_exists('apoyo', $E)) {
                $antes = $t0 ? apoyoDe($t0) : [];
                $ap = [];
                foreach (is_array($E['apoyo']) ? array_slice($E['apoyo'], 0, 30) : [] as $x) {
                    if (is_string($x) && !in_array($x, $ap, true) && (usuarioActivo($db, $x) || in_array($x, $antes, true))) {
                        $ap[] = $x;
                    }
                }
                $f['apoyo'] = json_encode($ap);
            }
            $f['apoyo'] = json_encode(array_values(array_filter(apoyoDe($f), function ($x) use ($f) {
                return $x !== $f['asignado'];
            })));
            if (array_key_exists('area', $E)) {
                $ar = texto((string) campo($E, 'area', ''), 40);
                $f['area'] = $ar !== '' ? $ar : null;
            }
            if (array_key_exists('estado', $E)) {
                if (!in_array($E['estado'], $VT_ESTADOS_TAREA, true)) {
                    fallo('Estado no válido.');
                }
                $f['estado'] = $E['estado'];
            }
            if (array_key_exists('prioridad', $E)) {
                if (!in_array($E['prioridad'], $VT_PRIORIDADES, true)) {
                    fallo('Prioridad no válida.');
                }
                $f['prioridad'] = $E['prioridad'];
            }
            if (array_key_exists('vence', $E)) {
                $f['vence'] = esFecha($E['vence']) ? $E['vence'] : null;
            }
            if (!$p && !esFecha((string) $f['vence'])) {
                $f['vence'] = date('Y-m-d');
            }
            /* Orden de la tarjeta en el tablero del proyecto (puede quedar entre otras dos, con decimales). */
            if (array_key_exists('orden', $E) && is_numeric($E['orden']) && is_finite((float) $E['orden'])) {
                $f['orden'] = (float) $E['orden'];
            }
            /* Para entregarla (En revisión) o terminarla (Hecha) hace falta tiempo registrado. Un administrador puede
               cerrar sin tiempo la tarea de otra persona (no una en la que él participa). */
            if (in_array($f['estado'], ['revision', 'hecha'], true) && (!$t0 || $t0['estado'] !== $f['estado'])) {
                if (participa($f, $u['id']) || !$u['esAdmin']) {
                    if ($t0) {
                        $cr = $db->prepare('SELECT tarea_id FROM vt_cronometros WHERE miembro = ?');
                        $cr->execute([$u['id']]);
                        if ((string) $cr->fetchColumn() === $id) {
                            detenerCronoDe($db, $u['id'], null, 0);
                        }
                    }
                    if (!$t0 || minutosTarea($db, $id) < 1) {
                        fallo('Registra el tiempo que le dedicaste antes de entregar o terminar esta tarea.', 409, 'falta_tiempo');
                    }
                }
            }
            $t = ahora();
            if ($f['estado'] === 'hecha' && (!$t0 || $t0['estado'] !== 'hecha')) {
                $f['hecha_en'] = $t;
                $f['hecha_por'] = $u['id'];
            } elseif ($f['estado'] !== 'hecha') {
                $f['hecha_en'] = null;
                $f['hecha_por'] = null;
            }
            $aviso = null;
            $pid = $p ? $p['id'] : '';
            if (!$t0) {
                $id = nuevoId('k');
                $db->prepare('INSERT INTO vt_tareas (id, proyecto_id, titulo, detalle, funcion, asignado, apoyo, area, estado, prioridad, vence, orden, creado_por, creado, actualizado, hecha_en, hecha_por) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)')
                    ->execute([$id, $pid, $f['titulo'], $f['detalle'], $f['funcion'], $f['asignado'], $f['apoyo'], $f['area'], $f['estado'], $f['prioridad'], $f['vence'], isset($f['orden']) ? $f['orden'] : $t, $u['id'], $t, $t, $f['hecha_en'], $f['hecha_por']]);
                if ($p) {
                    registrar($db, $p['id'], $u['id'], 'tarea', ['de' => 'creada', 'a' => (string) $f['asignado'], 'detalle' => $f['titulo']]);
                }
                crearAviso($db, $f['asignado'], $u['id'], 'asignada', $id, $p ? $p['id'] : null, $f['titulo'], 1, $f['vence']);
                $aviso = avisarTarea($db, $CFG, $f, $p, $u['id'], $id);
                $nuevosApoyo = apoyoDe($f);
            } else {
                $db->prepare('UPDATE vt_tareas SET titulo = ?, detalle = ?, funcion = ?, asignado = ?, apoyo = ?, area = ?, estado = ?, prioridad = ?, vence = ?, orden = ?, actualizado = ?, hecha_en = ?, hecha_por = ? WHERE id = ?')
                    ->execute([$f['titulo'], $f['detalle'], $f['funcion'], $f['asignado'], $f['apoyo'], $f['area'], $f['estado'], $f['prioridad'], $f['vence'], (float) $f['orden'], $t, $f['hecha_en'], $f['hecha_por'], $id]);
                if ($f['asignado'] !== $t0['asignado']) {
                    if ($p) {
                        registrar($db, $p['id'], $u['id'], 'tarea', ['de' => 'asignada', 'a' => (string) $f['asignado'], 'detalle' => $f['titulo']]);
                    }
                    crearAviso($db, $f['asignado'], $u['id'], 'asignada', $id, $p ? $p['id'] : null, $f['titulo'], 1, $f['vence']);
                    $aviso = avisarTarea($db, $CFG, $f, $p, $u['id'], $id);
                }
                if ($f['estado'] !== $t0['estado'] && $p) {
                    registrar($db, $p['id'], $u['id'], 'tarea', $f['estado'] === 'hecha' ? ['de' => 'hecha', 'detalle' => $f['titulo']] : ['de' => 'estado', 'a' => $f['estado'], 'detalle' => $f['titulo']]);
                }
                $nuevosApoyo = array_values(array_diff(apoyoDe($f), apoyoDe($t0)));
            }
            /* A quien le piden apoyo le llega un aviso (y un correo, si tiene). */
            foreach ($nuevosApoyo as $x) {
                crearAviso($db, $x, $u['id'], 'apoyo', $id, $p ? $p['id'] : null, $f['titulo'], 1, $f['vence']);
                avisarTarea($db, $CFG, $f, $p, $u['id'], $id, $x, 'apoyo');
            }
            marcarCambio($db);
            responder(['ok' => true, 'id' => $id, 'tarea' => mapTarea(tareaFila($db, $id)), 'correo' => $aviso]);

        /* ---- v8: personas y áreas ---- */
        case 'usuarioCrear':
            $adm = requerirAdmin($db);
            $id = normUsuario(campo($E, 'id', ''));
            if (!preg_match('/^[a-z0-9][a-z0-9._-]{1,29}$/', $id)) {
                fallo('El usuario va en minúsculas, sin espacios ni tildes: de 2 a 30 letras, números, punto o guion.');
            }
            $st = $db->prepare('SELECT COUNT(*) FROM vt_usuarios WHERE id = ?');
            $st->execute([$id]);
            if ((int) $st->fetchColumn()) {
                fallo('Ese usuario ya existe. Elige otro.', 409);
            }
            $nombre = texto(preg_replace('/\s+/u', ' ', (string) campo($E, 'nombre', '')), 80);
            if ($nombre === '') {
                fallo('Escribe el nombre.');
            }
            $correo = texto(campo($E, 'correo', ''), 160);
            if ($correo !== '' && !correoValido($correo)) {
                fallo('Ese correo no es válido.');
            }
            $area = texto((string) campo($E, 'area', ''), 40);
            $clave = claveAleatoria();
            $t = ahora();
            $db->prepare('INSERT INTO vt_usuarios (id, nombre, apellido, cargo, area, clave_hash, es_admin, activo, color, sello, fallos, bloqueado_hasta, actualizado, creado, correo) VALUES (?, ?, ?, ?, ?, ?, ?, 1, ?, ?, 0, 0, ?, ?, ?)')
                ->execute([$id, $nombre, texto(preg_replace('/\s+/u', ' ', (string) campo($E, 'apellido', '')), 80), texto(preg_replace('/\s+/u', ' ', (string) campo($E, 'cargo', '')), 80), $area !== '' ? $area : null,
                    password_hash($clave, PASSWORD_DEFAULT), campo($E, 'rol', '') === 'admin' ? 1 : 0, colorLibre($db), bin2hex(random_bytes(8)), $t, $t, $correo !== '' ? $correo : null]);
            marcarCambio($db);
            responder(['ok' => true, 'clave' => $clave, 'usuarios' => datosUsuarios($db, $adm)]);

        case 'usuarioGuardar':
            $u = requerirUsuario($db);
            $id = normUsuario(campo($E, 'id', ''));
            $st = $db->prepare('SELECT * FROM vt_usuarios WHERE id = ?');
            $st->execute([$id]);
            $fila = $st->fetch();
            if (!$fila) {
                fallo('Esa persona no existe.', 404);
            }
            if ($id !== $u['id'] && !$u['esAdmin']) {
                fallo('Solo un administrador puede cambiar los datos de otra persona.', 403, 'admin');
            }
            $c = [];
            foreach (['nombre' => 80, 'apellido' => 80, 'cargo' => 80] as $k => $max) {
                if (array_key_exists($k, $E)) {
                    $c[$k] = texto(preg_replace('/\s+/u', ' ', (string) $E[$k]), $max);
                }
            }
            if (isset($c['nombre']) && $c['nombre'] === '') {
                fallo('Escribe el nombre.');
            }
            /* El área, el tipo de usuario, el acceso y el correo los cambia un administrador. */
            if ($u['esAdmin']) {
                if (array_key_exists('area', $E)) {
                    $ar = texto((string) $E['area'], 40);
                    $c['area'] = $ar !== '' ? $ar : null;
                }
                if (array_key_exists('rol', $E)) {
                    $c['es_admin'] = $E['rol'] === 'admin' ? 1 : 0;
                }
                if (array_key_exists('activo', $E)) {
                    $c['activo'] = $E['activo'] ? 1 : 0;
                }
                if (array_key_exists('correo', $E)) {
                    $co = texto($E['correo'], 160);
                    if ($co !== '' && !correoValido($co)) {
                        fallo('Ese correo no es válido.');
                    }
                    $c['correo'] = $co !== '' ? $co : null;
                }
            }
            if (isset($c['activo']) && !$c['activo'] && $id === $u['id']) {
                fallo('No puedes quitarte el acceso a ti mismo.');
            }
            $dejaAdmin = (int) $fila['es_admin'] === 1 && ((isset($c['es_admin']) && !$c['es_admin']) || (isset($c['activo']) && !$c['activo']));
            if ($dejaAdmin && !quedaOtroAdmin($db, $id)) {
                fallo('Debe quedar al menos un administrador con acceso.');
            }
            if ($c) {
                $c['actualizado'] = ahora();
                $sets = implode(', ', array_map(function ($k) {
                    return $k . ' = ?';
                }, array_keys($c)));
                $db->prepare('UPDATE vt_usuarios SET ' . $sets . ' WHERE id = ?')->execute(array_merge(array_values($c), [$id]));
                if (isset($c['activo']) && !$c['activo']) {
                    $db->prepare('DELETE FROM vt_sesiones WHERE usuario = ?')->execute([$id]);
                }
                marcarCambio($db);
            }
            responder(['ok' => true, 'usuarios' => datosUsuarios($db, $u)]);

        case 'areasGuardar':
            requerirAdmin($db);
            $lista = campo($E, 'areas', []);
            if (!is_array($lista) || count($lista) > 40) {
                fallo('Las áreas no son válidas.');
            }
            $areas = [];
            $vistos = [];
            foreach ($lista as $a) {
                $aid = is_array($a) ? texto(campo($a, 'id', ''), 40) : '';
                $anom = is_array($a) ? texto(preg_replace('/\s+/u', ' ', (string) campo($a, 'nombre', '')), 60) : '';
                if (!preg_match('/^[a-z0-9][a-z0-9-]{0,39}$/', $aid) || $anom === '' || isset($vistos[$aid])) {
                    fallo('Cada área necesita un nombre.');
                }
                $vistos[$aid] = true;
                $areas[] = ['id' => $aid, 'nombre' => $anom];
            }
            $v = json_encode($areas, JSON_UNESCAPED_UNICODE);
            $st = $db->prepare('SELECT COUNT(*) FROM vt_ajustes WHERE clave = ?');
            $st->execute(['areas']);
            $hay = (int) $st->fetchColumn();
            $st->closeCursor();
            if ($hay) {
                $db->prepare('UPDATE vt_ajustes SET valor = ? WHERE clave = ?')->execute([$v, 'areas']);
            } else {
                $db->prepare('INSERT INTO vt_ajustes (clave, valor) VALUES (?, ?)')->execute(['areas', $v]);
            }
            marcarCambio($db);
            responder(['ok' => true, 'areas' => $areas]);

        /* ---- v8: documentos (los adjunta quien crea o edita la tarea) y entregables (los sube quien la hace) ---- */
        case 'tareaArchivoGuardar':
            $u = requerirUsuario($db);
            $t0 = tareaFila($db, texto(campo($E, 'tareaId'), 40));
            if (!puedeVerTarea($t0, $u)) {
                fallo('Esa tarea ya no existe.', 404);
            }
            $tipo = campo($E, 'tipo', 'doc') === 'entregable' ? 'entregable' : 'doc';
            if ($tipo === 'entregable' && !participa($t0, $u['id']) && !$u['esAdmin'] && !empty($t0['asignado'])) {
                fallo('Los entregables los sube quien hace la tarea o quien la apoya.', 403);
            }
            $sha = (string) campo($E, 'sha', '');
            if (!esSha($sha) || !is_file(rutaArchivo($sha))) {
                fallo('El archivo no llegó completo. Vuelve a subirlo.', 422);
            }
            $nombreA = texto(str_replace(['/', '\\', "\0"], '-', (string) campo($E, 'nombre', 'archivo')), 200);
            $aid = nuevoId('f');
            $fila = ['id' => $aid, 'tarea_id' => $t0['id'], 'tipo' => $tipo, 'nombre' => $nombreA !== '' ? $nombreA : 'archivo', 'mime' => texto(campo($E, 'mime', ''), 120), 'tamano' => (int) filesize(rutaArchivo($sha)), 'sha' => $sha, 'por' => $u['id'], 'fecha' => ahora()];
            $db->prepare('INSERT INTO vt_tarea_archivos (id, tarea_id, tipo, nombre, mime, tamano, sha, por, fecha) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)')->execute(array_values($fila));
            marcarCambio($db);
            responder(['ok' => true, 'archivo' => mapArchivoTarea($fila)]);

        case 'tareaArchivoBorrar':
            $u = requerirUsuario($db);
            $st = $db->prepare('SELECT * FROM vt_tarea_archivos WHERE id = ?');
            $st->execute([texto(campo($E, 'id'), 40)]);
            $a = $st->fetch();
            if (!$a) {
                responder(['ok' => true]);
            }
            if ($a['por'] !== $u['id'] && !$u['esAdmin']) {
                fallo('Solo quien subió el archivo o un administrador puede quitarlo.', 403);
            }
            $db->prepare('DELETE FROM vt_tarea_archivos WHERE id = ?')->execute([$a['id']]);
            borrarSiHuerfano($db, $a['sha']);
            marcarCambio($db);
            responder(['ok' => true]);

        case 'tareaBorrar':
            $u = requerirUsuario($db);
            $t0 = tareaFila($db, texto(campo($E, 'id'), 40));
            if (!puedeVerTarea($t0, $u)) {
                fallo('Esa tarea ya no existe.', 404);
            }
            if ($t0['creado_por'] !== $u['id'] && !$u['esAdmin']) {
                fallo('Solo quien creó la tarea o un administrador puede eliminarla.', 403);
            }
            $db->prepare('DELETE FROM vt_tareas WHERE id = ?')->execute([$t0['id']]);
            $db->prepare('DELETE FROM vt_avisos WHERE tarea_id = ?')->execute([$t0['id']]);
            borrarArchivosDeTareas($db, [$t0['id']]);
            if ((string) $t0['proyecto_id'] !== '') {
                registrar($db, $t0['proyecto_id'], $u['id'], 'tarea', ['de' => 'borrada', 'detalle' => $t0['titulo']]);
            }
            marcarCambio($db);
            responder(['ok' => true]);

        /* Importar un listado de tareas a un proyecto existente o a uno nuevo: todo o nada. */
        case 'tareasImportar':
            $u = requerirUsuario($db);
            $lista = campo($E, 'tareas', []);
            if (!is_array($lista) || !$lista) {
                fallo('No llegó ninguna tarea.');
            }
            if (count($lista) > 500) {
                fallo('Son demasiadas tareas: importa hasta 500 de una vez.');
            }
            $nuevo = campo($E, 'nuevo', null);
            $p = null;
            $nombreP = '';
            $enc = null;
            if (is_array($nuevo)) {
                if (!$u['esAdmin']) {
                    fallo('Solo un administrador puede crear proyectos.', 403, 'admin');
                }
                $nombreP = texto(preg_replace('/\s+/u', ' ', (string) campo($nuevo, 'nombre', '')), 120);
                if ($nombreP === '') {
                    fallo('Escribe el nombre del proyecto nuevo.');
                }
                $enc = normUsuario(campo($nuevo, 'encargado', ''));
                $enc = existeUsuario($db, $enc) ? $enc : null;
            } else {
                $p = proyecto($db, texto(campo($E, 'proyectoId'), 40));
            }
            $db->beginTransaction();
            try {
                if (!$p) {
                    $pid = nuevoId('p');
                    $t = ahora();
                    $db->prepare('INSERT INTO vt_proyectos (id, nombre, descripcion, estado, estado_desde, encargado, prioridad, entrega, horas_estimadas, pagina_inicio, version_id, creado_por, creado, actualizado) VALUES (?, ?, ?, ?, ?, ?, ?, NULL, NULL, NULL, NULL, ?, ?, ?)')
                        ->execute([$pid, $nombreP, '', 'pendiente', $t, $enc, 'media', $u['id'], $t, $t]);
                    registrar($db, $pid, $u['id'], 'creado');
                    $p = proyecto($db, $pid);
                }
                $creadas = insertarTareas($db, $p['id'], $lista, null, $u['id']);
                if (!$creadas) {
                    $db->rollBack();
                    fallo('Ninguna de las tareas tiene título.');
                }
                registrar($db, $p['id'], $u['id'], 'tarea', ['de' => 'importadas', 'n' => count($creadas)]);
                $por = avisarImportadas($db, $p['id'], $creadas, $u['id']);
                marcarCambio($db);
                $db->commit();
            } catch (Throwable $e) {
                if ($db->inTransaction()) {
                    $db->rollBack();
                }
                throw $e;
            }
            $correos = 0;
            foreach ($por as $para => $l) {
                if (correoImportadas($db, $CFG, $p, $para, $l, $u['id']) === 'enviado') {
                    $correos++;
                }
            }
            responder(['ok' => true, 'proyectoId' => $p['id'], 'n' => count($creadas), 'correos' => $correos]);

        /* Los avisos de quien entró (la campana los pide también con la pestaña en segundo plano). */
        case 'avisos':
            $u = requerirUsuario($db);
            responder(['avisos' => datosAvisos($db, $u['id']), 'ahora' => ahora()]);

        /* Marcar como leídos los avisos indicados (o todos). Solo los propios. */
        case 'avisosLeer':
            $u = requerirUsuario($db);
            $t = ahora();
            if (campo($E, 'todos', false) === true) {
                $db->prepare('UPDATE vt_avisos SET leido = ? WHERE para = ? AND leido IS NULL')->execute([$t, $u['id']]);
            } else {
                $ids = campo($E, 'ids', []);
                $ids = is_array($ids) ? array_values(array_unique(array_filter(array_slice($ids, 0, 200), function ($x) {
                    return is_string($x) && $x !== '' && strlen($x) <= 40;
                }))) : [];
                if ($ids) {
                    $marcas = implode(', ', array_fill(0, count($ids), '?'));
                    $db->prepare("UPDATE vt_avisos SET leido = ? WHERE para = ? AND leido IS NULL AND id IN ($marcas)")->execute(array_merge([$t, $u['id']], $ids));
                }
            }
            responder(['ok' => true]);

        default:
            fallo('Acción desconocida.', 404);
    }
} catch (Throwable $e) {
    error_log('Vitrina, error en "' . $accion . '": ' . $e->getMessage() . ' en ' . $e->getFile() . ':' . $e->getLine());
    fallo('Ocurrió un error en el servidor. Inténtalo de nuevo.', 500);
}
