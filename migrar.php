<?php
/*
 * Paso único: convierte los datos del panel anterior (versión MVC, esquema 6)
 * al formato de esta versión (esquema 7) sin perder nada.
 *
 *  - Tareas: descripcion → detalle, encargado → asignado (mismos datos).
 *  - Base de datos de negocios: cada negocio pasa a vt_negocios (datos en JSON)
 *    y lo que cambió el equipo (estado, notas, contacto, respuesta) a vt_bd_estados.
 *    Cada importación anterior pasa a ser un lote.
 *  - Campañas y envíos del formato anterior: si están vacíos se borran y se crean
 *    con el formato nuevo; si tienen datos se guardan como vt_campanas_mvc / vt_envios_mvc.
 *  - Las tablas viejas de negocios quedan como copia: vt_negocios_mvc y vt_importaciones.
 *
 * Se puede abrir varias veces: lo que ya está convertido no se vuelve a tocar.
 * Al terminar, BORRA este archivo del hosting.
 */
header('Content-Type: text/html; charset=utf-8');
header('X-Robots-Tag: noindex');

$archivoConfig = __DIR__ . '/config.php';
if (!is_file($archivoConfig) || !is_file(__DIR__ . '/esquema.php')) {
    exit('Faltan config.php o esquema.php en esta carpeta.');
}
$CFG = require $archivoConfig;
require_once __DIR__ . '/esquema.php';
date_default_timezone_set(isset($CFG['zona_horaria']) ? $CFG['zona_horaria'] : 'America/Bogota');

try {
    $db = new PDO($CFG['db_dsn'], isset($CFG['db_usuario']) ? $CFG['db_usuario'] : null, isset($CFG['db_clave']) ? $CFG['db_clave'] : null, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false,
    ]);
} catch (Throwable $e) {
    exit('No se pudo conectar con la base de datos. Revisa config.php.');
}
if ($db->getAttribute(PDO::ATTR_DRIVER_NAME) !== 'mysql') {
    exit('Este paso solo es para MySQL.');
}

/* ------------------------------------------------------------ utilidades */
function hayTabla(PDO $db, $t)
{
    $st = $db->prepare('SELECT COUNT(*) FROM information_schema.TABLES WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = ?');
    $st->execute([$t]);
    return (int) $st->fetchColumn() > 0;
}
function hayColumna(PDO $db, $t, $c)
{
    $st = $db->prepare('SELECT COUNT(*) FROM information_schema.COLUMNS WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = ? AND COLUMN_NAME = ?');
    $st->execute([$t, $c]);
    return (int) $st->fetchColumn() > 0;
}
function hayIndice(PDO $db, $t, $c)
{
    $st = $db->prepare('SELECT COUNT(*) FROM information_schema.STATISTICS WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = ? AND COLUMN_NAME = ? AND SEQ_IN_INDEX = 1');
    $st->execute([$t, $c]);
    return (int) $st->fetchColumn() > 0;
}
function contar(PDO $db, $t)
{
    return (int) $db->query('SELECT COUNT(*) FROM ' . $t)->fetchColumn();
}
function meta(PDO $db, $clave)
{
    $st = $db->prepare('SELECT valor FROM vt_meta WHERE clave = ?');
    $st->execute([$clave]);
    $v = $st->fetchColumn();
    return $v === false ? null : $v;
}

/* Las mismas reglas que usa el importador del panel (index.php), para que al volver
   a importar un Excel cada negocio conserve su id y no se dupliquen. */
function limpiarTx($v, $max = 500)
{
    $t = trim(preg_replace('/\s+/u', ' ', (string) $v));
    return mb_substr($t, 0, $max, 'UTF-8');
}
function capitalizar($t)
{
    $t = limpiarTx($t);
    return $t === '' ? '' : mb_strtoupper(mb_substr($t, 0, 1, 'UTF-8'), 'UTF-8') . mb_substr($t, 1, null, 'UTF-8');
}
function normTxt($t)
{
    $t = mb_strtolower((string) $t, 'UTF-8');
    if (class_exists('Normalizer')) {
        $t = Normalizer::normalize($t, Normalizer::FORM_D);
        return preg_replace('/[\x{0300}-\x{036F}]/u', '', $t);
    }
    return strtr($t, ['á' => 'a', 'à' => 'a', 'ä' => 'a', 'â' => 'a', 'ã' => 'a', 'é' => 'e', 'è' => 'e', 'ë' => 'e', 'ê' => 'e',
        'í' => 'i', 'ì' => 'i', 'ï' => 'i', 'î' => 'i', 'ó' => 'o', 'ò' => 'o', 'ö' => 'o', 'ô' => 'o', 'õ' => 'o',
        'ú' => 'u', 'ù' => 'u', 'ü' => 'u', 'û' => 'u', 'ñ' => 'n', 'ç' => 'c']);
}
function claveTx($t)
{
    return trim(preg_replace('/[^a-z0-9]+/', ' ', normTxt($t)));
}
function hashTx($t, $semilla)
{
    $h = $semilla & 0xFFFFFFFF;
    $n = strlen($t);
    for ($i = 0; $i < $n; $i++) {
        $h = (($h ^ ord($t[$i])) * 16777619) & 0xFFFFFFFF;
    }
    return base_convert((string) $h, 10, 36);
}
function idNegocio($clave)
{
    return 'n' . hashTx($clave, 2166136261) . hashTx($clave, 1315423911);
}
function numeroIntl($txt, $pais)
{
    $s = trim((string) $txt);
    $d = preg_replace('/\D/', '', $s);
    if ($d === '') {
        return '';
    }
    if (substr($s, 0, 1) === '+') {
        /* ya trae el indicativo */
    } elseif (substr($d, 0, 2) === '00') {
        $d = substr($d, 2);
    } elseif ($pais === 'ES' && strlen($d) === 9) {
        $d = '34' . $d;
    } elseif ($pais === 'CO' && strlen($d) === 10) {
        $d = '57' . $d;
    }
    $l = strlen($d);
    return ($l < 8 || $l > 15) ? '' : $d;
}
function esMovil($d)
{
    if (strlen($d) === 11 && substr($d, 0, 2) === '34') {
        return (bool) preg_match('/^[67]/', substr($d, 2));
    }
    if (strlen($d) === 12 && substr($d, 0, 2) === '57') {
        return substr($d, 2, 1) === '3';
    }
    return false;
}
function telefonosDe($texto, $pais)
{
    $out = [];
    foreach (preg_split('/[\/;,|]|\s+o\s+|\s+y\s+/i', (string) $texto) as $parte) {
        if (!preg_match('/\+?\d[\d\s().-]{6,}\d/', $parte, $m)) {
            continue;
        }
        $d = numeroIntl(str_replace(['(', ')'], ' ', $m[0]), $pais);
        if ($d === '') {
            continue;
        }
        $wa = (bool) preg_match('/whats\s*app|wa\.me/i', $parte);
        if (isset($out[$d])) {
            $out[$d]['wa'] = $out[$d]['wa'] || $wa;
            continue;
        }
        $out[$d] = ['d' => $d, 'movil' => esMovil($d), 'wa' => $wa];
    }
    return array_values($out);
}
function whatsappDe($tels)
{
    foreach ($tels as $x) {
        if ($x['wa']) {
            return $x['d'];
        }
    }
    foreach ($tels as $x) {
        if ($x['movil']) {
            return $x['d'];
        }
    }
    return '';
}
function primerCorreo($t)
{
    return preg_match('/[A-Za-z0-9._%+-]+@[A-Za-z0-9-]+(\.[A-Za-z0-9-]+)*\.[A-Za-z]{2,}/', (string) $t, $m) ? substr(strtolower($m[0]), 0, 160) : '';
}
function urlWeb($t)
{
    $u = limpiarTx($t, 300);
    if ($u === '' || preg_match('/\s/', $u)) {
        return '';
    }
    if (preg_match('#^http://#i', $u)) {
        $u = 'https://' . substr($u, 7);
    } elseif (!preg_match('#^https://#i', $u)) {
        if (!preg_match('#^(www\.)?[a-z0-9-]+(\.[a-z0-9-]+)*\.[a-z]{2,}(/\S*)?$#i', $u)) {
            return '';
        }
        $u = 'https://' . $u;
    }
    return preg_match('#^https://[^\s/?\#]+\.[^\s/?\#]+#i', $u) ? $u : '';
}
function usuarioIg($t)
{
    $s = limpiarTx($t, 200);
    if ($s === '') {
        return '';
    }
    if (preg_match('#instagram\.com/([A-Za-z0-9._]{1,30})#i', $s, $m)) {
        return in_array(strtolower($m[1]), ['p', 'reel', 'explore', 'stories'], true) ? '' : $m[1];
    }
    return preg_match('/^@?([A-Za-z0-9._]{1,30})$/', $s, $a) ? $a[1] : '';
}
function urlFacebook($t)
{
    $u = urlWeb($t);
    return preg_match('#^https://([a-z0-9-]+\.)*(facebook|fb)\.com/#i', $u) ? $u : '';
}
/* Un negocio del panel anterior con el formato del importador nuevo. */
function negocioNuevo(array $r, $localidadLote)
{
    $nombre = limpiarTx($r['nombre'], 160);
    if ($nombre === '') {
        return null;
    }
    $pais = preg_match('/^[A-Z]{2}$/', (string) $r['pais']) ? $r['pais'] : 'ES';
    $localidad = limpiarTx($r['ciudad'], 80);
    if ($localidad === '') {
        $localidad = limpiarTx($localidadLote, 80);
    }
    $telefono = limpiarTx($r['telefono'], 120);
    $tels = telefonosDe($telefono, $pais);
    $contacto = limpiarTx($r['contacto'], 120);
    $web = urlWeb($r['web']);
    $fb = urlFacebook($r['instagram']);
    if ($fb === '' && urlFacebook($r['web']) !== '') {
        $fb = urlFacebook($r['web']);
        $web = '';
    }
    $ig = usuarioIg($r['instagram']);
    $wa = whatsappDe($tels);
    $correo = primerCorreo($r['correo']);
    $telsD = [];
    foreach ($tels as $x) {
        $telsD[] = substr($x['d'], 0, 15);
    }
    return [
        'id' => idNegocio(claveTx($nombre) . '|' . claveTx($localidad)),
        'nombre' => $nombre,
        'categoria' => capitalizar(limpiarTx($r['tipo'], 80)) ?: 'Sin tipo',
        'sector' => '',
        'direccion' => limpiarTx($r['direccion'], 240),
        'localidad' => $localidad,
        'zona' => limpiarTx($r['zona'], 80),
        'pais' => $pais,
        'telefono' => $telefono,
        'telefonos' => array_slice(array_values(array_unique($telsD)), 0, 6),
        'whatsapp' => strlen($wa) >= 8 ? $wa : '',
        'email' => filter_var($correo, FILTER_VALIDATE_EMAIL) ? $correo : '',
        'web' => $web,
        'instagram' => $ig,
        'facebook' => $fb,
        'otras' => $contacto !== '' ? limpiarTx('Contacto: ' . $contacto, 400) : '',
        'fuente' => '',
        'notasFuente' => '',
        'verificar' => false,
    ];
}
/* Cuando dos negocios viejos son el mismo (mismo nombre y localidad): se completan los datos. */
function juntarDatos(array $a, array $b)
{
    foreach ($b as $k => $v) {
        if ($k === 'telefonos') {
            $a[$k] = array_slice(array_values(array_unique(array_merge($a[$k], $v))), 0, 6);
        } elseif (($a[$k] === '' || $a[$k] === 'Sin tipo') && $v !== '' && $v !== 'Sin tipo') {
            $a[$k] = $v;
        }
    }
    return $a;
}
$ORDEN_ESTADO = ['nuevo' => 0, 'contactado' => 1, 'respondio' => 2, 'interesado' => 3, 'descartado' => 1, 'baja' => 1, 'cliente' => 4];

/* ------------------------------------------------------------ diagnóstico */
$pendiente = [];
if (hayTabla($db, 'vt_tareas') && (hayColumna($db, 'vt_tareas', 'descripcion') || hayColumna($db, 'vt_tareas', 'encargado'))) {
    $pendiente[] = 'Tareas: ' . contar($db, 'vt_tareas') . ' (se renombran descripcion → detalle y encargado → asignado).';
}
if (hayTabla($db, 'vt_negocios') && hayColumna($db, 'vt_negocios', 'correo')) {
    $pendiente[] = 'Negocios: ' . contar($db, 'vt_negocios') . ' (pasan al formato nuevo; la tabla vieja queda como vt_negocios_mvc).';
}
if (hayTabla($db, 'vt_negocios_mvc') && meta($db, 'migrado_mvc') === null) {
    $pendiente[] = 'Negocios guardados en vt_negocios_mvc por convertir.';
}
if (hayTabla($db, 'vt_envios') && hayColumna($db, 'vt_envios', 'enviado_en')) {
    $pendiente[] = 'Campañas (' . contar($db, 'vt_campanas') . ') y envíos (' . contar($db, 'vt_envios') . ') del formato anterior.';
}

$ejecutar = $_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['convertir']);
$hecho = [];
$error = '';

if ($ejecutar && $pendiente) {
    try {
        /* 1. Tareas */
        foreach ([['descripcion', 'detalle', 'TEXT NULL'], ['encargado', 'asignado', 'VARCHAR(40) NULL']] as $c) {
            list($viejo, $nuevo, $tipo) = $c;
            if (!hayColumna($db, 'vt_tareas', $viejo)) {
                continue;
            }
            if (!hayColumna($db, 'vt_tareas', $nuevo)) {
                $db->exec("ALTER TABLE vt_tareas CHANGE $viejo $nuevo $tipo");
            } else {
                /* El panel nuevo ya creó la columna: se copian los datos y se quita la vieja. */
                $db->exec("UPDATE vt_tareas SET $nuevo = $viejo WHERE ($nuevo IS NULL OR $nuevo = '') AND $viejo IS NOT NULL");
                $db->exec("ALTER TABLE vt_tareas DROP COLUMN $viejo");
            }
            $hecho[] = "Tareas: $viejo → $nuevo.";
        }
        if (!hayIndice($db, 'vt_tareas', 'asignado')) {
            $db->exec('CREATE INDEX vt_tareas_asignado ON vt_tareas (asignado)');
        }

        /* 2. Campañas y envíos del formato anterior */
        if (hayTabla($db, 'vt_envios') && hayColumna($db, 'vt_envios', 'enviado_en')) {
            if (contar($db, 'vt_envios') === 0 && contar($db, 'vt_campanas') === 0) {
                $db->exec('DROP TABLE vt_envios');
                $db->exec('DROP TABLE vt_campanas');
                $hecho[] = 'Campañas y envíos vacíos: se crean de nuevo con el formato nuevo.';
            } else {
                $db->exec('RENAME TABLE vt_envios TO vt_envios_mvc, vt_campanas TO vt_campanas_mvc');
                $hecho[] = 'Campañas y envíos anteriores guardados como vt_campanas_mvc y vt_envios_mvc.';
            }
        }

        /* 3. Negocios: la tabla vieja se aparta para crear la nueva */
        if (hayColumna($db, 'vt_negocios', 'correo')) {
            if (hayTabla($db, 'vt_negocios_mvc')) {
                throw new RuntimeException('Ya existe vt_negocios_mvc y vt_negocios sigue en el formato anterior. Revisa las dos tablas antes de seguir.');
            }
            $db->exec('RENAME TABLE vt_negocios TO vt_negocios_mvc');
        }

        /* 4. Tablas y columnas nuevas (lo mismo que hace el panel al abrirse) */
        vt_migrar($db, 'mysql');
        $hecho[] = 'Tablas nuevas creadas (esquema ' . VT_VERSION_ESQUEMA . ').';

        /* 5. Negocios al formato nuevo */
        if (hayTabla($db, 'vt_negocios_mvc') && meta($db, 'migrado_mvc') === null) {
            $t = (int) round(microtime(true) * 1000);
            $imps = [];
            if (hayTabla($db, 'vt_importaciones')) {
                foreach ($db->query('SELECT * FROM vt_importaciones ORDER BY creado') as $i) {
                    $imps[$i['id']] = $i;
                }
            }
            $negocios = [];
            $estados = [];
            $lotes = [];
            $paises = [];
            $juntados = 0;
            $sinNombre = 0;
            foreach ($db->query('SELECT * FROM vt_negocios_mvc ORDER BY creado, id') as $r) {
                $lote = ($r['importacion_id'] && isset($imps[$r['importacion_id']])) ? $r['importacion_id'] : 'bl_anteriores';
                $n = negocioNuevo($r, $lote !== 'bl_anteriores' ? $imps[$lote]['ciudad'] : '');
                if (!$n) {
                    $sinNombre++;
                    continue;
                }
                $id = $n['id'];
                $estado = isset($ORDEN_ESTADO[$r['estado']]) ? $r['estado'] : 'nuevo';
                $e = [
                    'estado' => $estado,
                    'notas' => trim((string) $r['notas']),
                    'ultimo_contacto' => $r['contactado_en'] !== null ? (int) $r['contactado_en'] : null,
                    'cliente_id' => $r['cliente_id'] ?: null,
                    'actualizado' => (int) $r['actualizado'],
                    'respuesta' => $r['respondio_en'] !== null ? (int) $r['respondio_en'] : null,
                    'respuesta_texto' => $r['respondio_en'] !== null ? mb_substr(trim((string) $r['respuesta']), 0, 500, 'UTF-8') : null,
                    'respuesta_campana' => $r['respondio_en'] !== null ? ($r['respuesta_campana'] ?: null) : null,
                ];
                if (isset($negocios[$id])) {
                    $juntados++;
                    $negocios[$id]['datos'] = juntarDatos($negocios[$id]['datos'], $n);
                    $a = $estados[$id];
                    if ($ORDEN_ESTADO[$e['estado']] > $ORDEN_ESTADO[$a['estado']]) {
                        $a['estado'] = $e['estado'];
                    }
                    if ($e['notas'] !== '' && strpos($a['notas'], $e['notas']) === false) {
                        $a['notas'] = trim($a['notas'] . "\n" . $e['notas']);
                    }
                    foreach (['ultimo_contacto', 'respuesta'] as $k) {
                        if ($e[$k] !== null && ($a[$k] === null || $e[$k] > $a[$k])) {
                            $a[$k] = $e[$k];
                            if ($k === 'respuesta') {
                                $a['respuesta_texto'] = $e['respuesta_texto'];
                                $a['respuesta_campana'] = $e['respuesta_campana'];
                            }
                        }
                    }
                    $a['cliente_id'] = $a['cliente_id'] ?: $e['cliente_id'];
                    $a['actualizado'] = max($a['actualizado'], $e['actualizado']);
                    $estados[$id] = $a;
                    continue;
                }
                $negocios[$id] = ['lote' => $lote, 'datos' => $n, 'actualizado' => (int) $r['actualizado']];
                $estados[$id] = $e;
                $lotes[$lote] = isset($lotes[$lote]) ? $lotes[$lote] + 1 : 1;
                $paises[$lote][$n['pais']] = isset($paises[$lote][$n['pais']]) ? $paises[$lote][$n['pais']] + 1 : 1;
            }

            $db->beginTransaction();
            $insL = $db->prepare('REPLACE INTO vt_bd_lotes (id, nombre, localidad, pais, filas, nuevos, actualizados, listo, fecha, por) VALUES (?, ?, ?, ?, ?, ?, ?, 1, ?, ?)');
            foreach ($lotes as $lid => $filas) {
                arsort($paises[$lid]);
                $pais = key($paises[$lid]);
                if ($lid === 'bl_anteriores') {
                    $insL->execute([$lid, 'Negocios del panel anterior', null, $pais, $filas, $filas, 0, $t, null]);
                } else {
                    $i = $imps[$lid];
                    $insL->execute([$lid, mb_substr((string) $i['archivo'], 0, 200, 'UTF-8'), $i['ciudad'] ?: null, $pais, $filas, $filas, 0, (int) $i['creado'], $i['creado_por']]);
                }
            }
            $insN = $db->prepare('REPLACE INTO vt_negocios (id, lote_id, nombre, email, whatsapp, datos, actualizado) VALUES (?, ?, ?, ?, ?, ?, ?)');
            $insE = $db->prepare('REPLACE INTO vt_bd_estados (negocio_id, estado, zona, notas, ultimo_contacto, cliente_id, actualizado, por, respuesta, respuesta_texto, respuesta_via, respuesta_campana) VALUES (?, ?, NULL, ?, ?, ?, ?, NULL, ?, ?, ?, ?)');
            $conEstado = 0;
            foreach ($negocios as $id => $x) {
                $d = $x['datos'];
                $insN->execute([$id, $x['lote'], $d['nombre'], $d['email'] !== '' ? $d['email'] : null, $d['whatsapp'] !== '' ? $d['whatsapp'] : null,
                    json_encode($d, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES), $x['actualizado']]);
                $e = $estados[$id];
                if ($e['estado'] !== 'nuevo' || $e['notas'] !== '' || $e['ultimo_contacto'] !== null || $e['cliente_id'] !== null || $e['respuesta'] !== null) {
                    $insE->execute([$id, $e['estado'], $e['notas'] !== '' ? $e['notas'] : null, $e['ultimo_contacto'], $e['cliente_id'], $e['actualizado'],
                        $e['respuesta'], $e['respuesta_texto'], $e['respuesta'] !== null ? 'manual' : null, $e['respuesta_campana']]);
                    $conEstado++;
                }
            }
            $db->prepare('INSERT INTO vt_meta (clave, valor) VALUES (?, ?)')->execute(['migrado_mvc', (string) $t]);
            $db->exec("UPDATE vt_meta SET valor = valor + 1 WHERE clave IN ('bd', 'cambios')");
            $db->commit();
            $hecho[] = 'Negocios convertidos: ' . count($negocios) . ' en ' . count($lotes) . ' lote(s); ' . $conEstado . ' con estado, notas o respuesta.'
                . ($juntados ? " $juntados repetidos (mismo nombre y localidad) se juntaron en uno." : '')
                . ($sinNombre ? " $sinNombre sin nombre se omitieron." : '');
        }
    } catch (Throwable $e) {
        if ($db->inTransaction()) {
            $db->rollBack();
        }
        $error = $e->getMessage();
    }
}

/* ------------------------------------------------------------ página */
$esc = function ($s) { return htmlspecialchars((string) $s, ENT_QUOTES, 'UTF-8'); };
?><!DOCTYPE html>
<html lang="es"><head><meta charset="utf-8"><meta name="robots" content="noindex"><title>Convertir datos del panel</title>
<style>body{font:16px/1.5 system-ui,sans-serif;max-width:720px;margin:40px auto;padding:0 16px;color:#1d1d1f}li{margin:4px 0}
.ok{color:#0a7d32}.err{color:#b3261e}button{font:inherit;padding:10px 18px;border-radius:8px;border:0;background:#1d1d1f;color:#fff;cursor:pointer}</style></head>
<body>
<h1>Convertir los datos del panel anterior</h1>
<?php if ($error !== ''): ?>
<p class="err"><strong>No se completó:</strong> <?= $esc($error) ?></p><p>No se ha perdido nada: los cambios a medias de los negocios se deshicieron. Copia este mensaje y envíalo.</p>
<?php endif; ?>
<?php if ($hecho): ?>
<h2 class="ok">Hecho</h2><ul><?php foreach ($hecho as $h): ?><li><?= $esc($h) ?></li><?php endforeach; ?></ul>
<?php endif; ?>
<?php if (!$ejecutar && $pendiente): ?>
<p>Se va a convertir:</p><ul><?php foreach ($pendiente as $p): ?><li><?= $esc($p) ?></li><?php endforeach; ?></ul>
<p>Antes, exporta la base de datos en phpMyAdmin como copia de seguridad.</p>
<form method="post"><button name="convertir" value="1">Convertir ahora</button></form>
<?php elseif (!$pendiente && $error === ''): ?>
<p class="ok">Los datos ya están en el formato nuevo. <strong>Borra migrar.php del hosting</strong> y abre el panel.</p>
<?php endif; ?>
</body></html>
