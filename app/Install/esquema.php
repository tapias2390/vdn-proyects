<?php
/*
 * Vitrina de Proyectos · VDN Value
 * Tablas del panel. Lo usan instalar.php (instalación nueva) y api.php
 * (app/Core/Migracion.php: actualización automática sin tocar los datos).
 * "mysql" para el hosting; "sqlite" solo para pruebas locales.
 */

if (!defined('VT_VERSION_ESQUEMA')) {
    define('VT_VERSION_ESQUEMA', 2);
}

function vt_esquema($dialecto)
{
    $mysql = $dialecto === 'mysql';
    $auto = $mysql ? 'id BIGINT NOT NULL AUTO_INCREMENT PRIMARY KEY' : 'id INTEGER PRIMARY KEY AUTOINCREMENT';
    $tablas = [
        'vt_meta' => [['clave VARCHAR(40) NOT NULL PRIMARY KEY', 'valor BIGINT NOT NULL DEFAULT 0'], []],
        'vt_usuarios' => [[
            'id VARCHAR(40) NOT NULL PRIMARY KEY', 'nombre VARCHAR(80) NOT NULL', 'clave_hash VARCHAR(255) NOT NULL',
            'es_admin TINYINT NOT NULL DEFAULT 0', 'sello VARCHAR(32) NOT NULL', 'fallos INT NOT NULL DEFAULT 0',
            'bloqueado_hasta BIGINT NOT NULL DEFAULT 0', 'actualizado BIGINT NOT NULL DEFAULT 0', 'correo VARCHAR(160) NULL',
        ], []],
        'vt_sesiones' => [[
            'token CHAR(64) NOT NULL PRIMARY KEY', 'usuario VARCHAR(40) NOT NULL', 'sello VARCHAR(32) NOT NULL',
            'creada BIGINT NOT NULL', 'expira BIGINT NOT NULL',
        ], [['usuario', false]]],
        'vt_proyectos' => [[
            'id VARCHAR(40) NOT NULL PRIMARY KEY', 'nombre VARCHAR(160) NOT NULL', 'descripcion TEXT NULL',
            'estado VARCHAR(20) NOT NULL', 'estado_desde BIGINT NULL', 'encargado VARCHAR(40) NULL',
            "prioridad VARCHAR(10) NOT NULL DEFAULT 'media'", 'entrega VARCHAR(10) NULL', 'horas_estimadas DECIMAL(8,2) NULL',
            'pagina_inicio VARCHAR(500) NULL', 'version_id VARCHAR(40) NULL', 'creado_por VARCHAR(40) NULL',
            'creado BIGINT NOT NULL', 'actualizado BIGINT NOT NULL', 'cliente_id VARCHAR(40) NULL',
        ], []],
        'vt_versiones' => [[
            'id VARCHAR(40) NOT NULL PRIMARY KEY', 'proyecto_id VARCHAR(40) NOT NULL', 'n INT NOT NULL',
            'entrada VARCHAR(500) NOT NULL', 'paginas MEDIUMTEXT NULL', 'nombre_zip VARCHAR(200) NULL',
            'subido_por VARCHAR(40) NULL', 'fecha BIGINT NOT NULL', 'bytes BIGINT NOT NULL DEFAULT 0',
            'archivos INT NOT NULL DEFAULT 0', 'omitidos MEDIUMTEXT NULL',
        ], [['proyecto_id, n', true]]],
        'vt_version_archivos' => [[
            $auto, 'version_id VARCHAR(40) NOT NULL', 'ruta VARCHAR(500) NOT NULL', 'sha CHAR(64) NOT NULL',
            'mime VARCHAR(100) NOT NULL', 'tamano BIGINT NOT NULL DEFAULT 0',
        ], [['version_id', false], ['sha', false]]],
        'vt_notas' => [[
            'id VARCHAR(40) NOT NULL PRIMARY KEY', 'proyecto_id VARCHAR(40) NOT NULL', 'autor VARCHAR(40) NOT NULL',
            'texto TEXT NOT NULL', 'creada BIGINT NOT NULL', 'resuelta TINYINT NOT NULL DEFAULT 0',
            'resuelta_por VARCHAR(40) NULL', 'resuelta_en BIGINT NULL', 'pagina VARCHAR(500) NULL',
            'version_id VARCHAR(40) NULL', 'version_n INT NULL',
        ], [['proyecto_id', false]]],
        'vt_tiempos' => [[
            'id VARCHAR(40) NOT NULL PRIMARY KEY', 'proyecto_id VARCHAR(40) NOT NULL', 'miembro VARCHAR(40) NOT NULL',
            'minutos INT NOT NULL', 'fecha VARCHAR(10) NOT NULL', 'inicio BIGINT NULL', 'fin BIGINT NULL',
            'nota VARCHAR(255) NULL', "origen VARCHAR(20) NOT NULL DEFAULT 'manual'", 'creado BIGINT NOT NULL',
            'por VARCHAR(40) NULL',
        ], [['proyecto_id', false]]],
        'vt_actividad' => [[
            $auto, 'proyecto_id VARCHAR(40) NOT NULL', 'usuario VARCHAR(40) NULL', 'tipo VARCHAR(20) NOT NULL',
            'de VARCHAR(40) NULL', 'a VARCHAR(60) NULL', 'n INT NULL', 'detalle VARCHAR(400) NULL', 'fecha BIGINT NOT NULL',
        ], [['proyecto_id, fecha', false], ['fecha', false]]],
        'vt_cronometros' => [[
            'miembro VARCHAR(40) NOT NULL PRIMARY KEY', 'proyecto_id VARCHAR(40) NOT NULL', 'inicio BIGINT NOT NULL',
        ], []],
        /* ---- CRM ---- */
        'vt_clientes' => [[
            'id VARCHAR(40) NOT NULL PRIMARY KEY', 'nombre VARCHAR(160) NOT NULL', 'contacto VARCHAR(120) NULL', 'cargo VARCHAR(80) NULL',
            'telefono VARCHAR(40) NULL', 'correo VARCHAR(160) NULL', "pais VARCHAR(2) NOT NULL DEFAULT 'CO'", 'ciudad VARCHAR(80) NULL',
            "empresa_vdn VARCHAR(10) NOT NULL DEFAULT 'value'", "tipo VARCHAR(12) NOT NULL DEFAULT 'prospecto'", 'sector VARCHAR(20) NULL',
            'origen VARCHAR(20) NULL', 'encargado VARCHAR(40) NULL', 'web VARCHAR(200) NULL', 'notas TEXT NULL',
            'avisos TINYINT NOT NULL DEFAULT 1', 'ultimo_contacto BIGINT NULL', 'creado_por VARCHAR(40) NULL',
            'creado BIGINT NOT NULL', 'actualizado BIGINT NOT NULL',
        ], []],
        'vt_interacciones' => [[
            'id VARCHAR(40) NOT NULL PRIMARY KEY', 'cliente_id VARCHAR(40) NOT NULL', 'tipo VARCHAR(12) NOT NULL', 'texto TEXT NOT NULL',
            'fecha BIGINT NOT NULL', 'usuario VARCHAR(40) NULL', 'creado BIGINT NOT NULL',
        ], [['cliente_id, fecha', false], ['fecha', false]]],
        'vt_recordatorios' => [[
            'id VARCHAR(40) NOT NULL PRIMARY KEY', 'cliente_id VARCHAR(40) NOT NULL', 'texto VARCHAR(255) NOT NULL', 'fecha VARCHAR(10) NOT NULL',
            'hora VARCHAR(5) NULL', 'encargado VARCHAR(40) NULL', 'hecho TINYINT NOT NULL DEFAULT 0', 'hecho_en BIGINT NULL',
            'hecho_por VARCHAR(40) NULL', 'creado_por VARCHAR(40) NULL', 'creado BIGINT NOT NULL', 'actualizado BIGINT NOT NULL',
        ], [['cliente_id', false]]],
        'vt_oportunidades' => [[
            'id VARCHAR(40) NOT NULL PRIMARY KEY', 'cliente_id VARCHAR(40) NOT NULL', 'titulo VARCHAR(160) NOT NULL',
            "etapa VARCHAR(12) NOT NULL DEFAULT 'nuevo'", 'valor DECIMAL(14,2) NULL', "moneda VARCHAR(3) NOT NULL DEFAULT 'EUR'",
            "empresa_vdn VARCHAR(10) NOT NULL DEFAULT 'value'", 'encargado VARCHAR(40) NULL', 'cierre VARCHAR(10) NULL',
            'motivo VARCHAR(255) NULL', 'notas TEXT NULL', 'etapa_desde BIGINT NULL', 'cerrada_en BIGINT NULL',
            'creado_por VARCHAR(40) NULL', 'creado BIGINT NOT NULL', 'actualizado BIGINT NOT NULL',
        ], [['cliente_id', false]]],
        'vt_plantillas' => [[
            'id VARCHAR(40) NOT NULL PRIMARY KEY', 'nombre VARCHAR(80) NOT NULL', "canal VARCHAR(10) NOT NULL DEFAULT 'ambos'",
            'asunto VARCHAR(200) NULL', 'texto TEXT NOT NULL', 'creado_por VARCHAR(40) NULL', 'creado BIGINT NOT NULL', 'actualizado BIGINT NOT NULL',
        ], []],
        /* ---- Portal del cliente ---- */
        'vt_mensajes' => [[
            'id VARCHAR(40) NOT NULL PRIMARY KEY', 'proyecto_id VARCHAR(40) NOT NULL', 'cliente_id VARCHAR(40) NOT NULL',
            'autor_tipo VARCHAR(8) NOT NULL', 'autor VARCHAR(120) NULL', "tipo VARCHAR(10) NOT NULL DEFAULT 'texto'",
            'version_id VARCHAR(40) NULL', 'version_n INT NULL', 'texto TEXT NOT NULL', 'fecha BIGINT NOT NULL',
            'leido_equipo TINYINT NOT NULL DEFAULT 0', 'leido_cliente TINYINT NOT NULL DEFAULT 0',
        ], [['proyecto_id, fecha', false], ['cliente_id', false]]],
        'vt_portal_enlaces' => [[
            'token CHAR(64) NOT NULL PRIMARY KEY', 'cliente_id VARCHAR(40) NOT NULL', 'creado BIGINT NOT NULL', 'creado_por VARCHAR(40) NULL',
            'expira BIGINT NULL', 'ultimo_uso BIGINT NULL', 'usos INT NOT NULL DEFAULT 0', "origen VARCHAR(10) NOT NULL DEFAULT 'manual'",
        ], [['cliente_id', false]]],
        'vt_portal_sesiones' => [[
            'token CHAR(64) NOT NULL PRIMARY KEY', 'cliente_id VARCHAR(40) NOT NULL', 'enlace CHAR(64) NOT NULL',
            'creada BIGINT NOT NULL', 'expira BIGINT NOT NULL', 'visto BIGINT NULL',
        ], [['cliente_id', false], ['enlace', false]]],
        'vt_ajustes' => [['clave VARCHAR(40) NOT NULL PRIMARY KEY', 'valor TEXT NULL'], []],
    ];
    $sql = [];
    foreach ($tablas as $tabla => $def) {
        $columnas = $def[0];
        $aparte = [];
        foreach ($def[1] as $i => $ix) {
            $nombre = 'ix_' . substr($tabla, 3) . '_' . ($i + 1);
            if ($mysql) {
                $columnas[] = ($ix[1] ? 'UNIQUE KEY ' : 'KEY ') . $nombre . ' (' . $ix[0] . ')';
            } else {
                $aparte[] = 'CREATE ' . ($ix[1] ? 'UNIQUE ' : '') . 'INDEX IF NOT EXISTS ' . $nombre . ' ON ' . $tabla . ' (' . $ix[0] . ')';
            }
        }
        $sql[] = 'CREATE TABLE IF NOT EXISTS ' . $tabla . " (\n  " . implode(",\n  ", $columnas) . "\n)" . ($mysql ? ' ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci' : '');
        foreach ($aparte as $s) {
            $sql[] = $s;
        }
    }
    return $sql;
}

/* Columnas que se agregaron después de la primera versión (tabla => [columna => definición]). */
function vt_columnas_nuevas()
{
    return [
        'vt_usuarios' => ['correo' => 'VARCHAR(160) NULL'],
        'vt_proyectos' => ['cliente_id' => 'VARCHAR(40) NULL'],
    ];
}

function vt_tiene_columna(PDO $db, $tabla, $columna)
{
    try {
        $db->query('SELECT ' . $columna . ' FROM ' . $tabla . ' LIMIT 0');
        return true;
    } catch (Throwable $e) {
        return false;
    }
}

/* Crea lo que falte sin tocar los datos: tablas nuevas, columnas nuevas y la versión del esquema. */
function vt_migrar(PDO $db, $dialecto)
{
    foreach (vt_esquema($dialecto) as $sql) {
        $db->exec($sql);
    }
    foreach (vt_columnas_nuevas() as $tabla => $cols) {
        foreach ($cols as $col => $def) {
            if (vt_tiene_columna($db, $tabla, $col)) {
                continue;
            }
            try {
                $db->exec('ALTER TABLE ' . $tabla . ' ADD COLUMN ' . $col . ' ' . $def);
            } catch (Throwable $e) {
                if (!vt_tiene_columna($db, $tabla, $col)) {
                    throw $e;
                }
            }
        }
    }
    $hay = $db->prepare('SELECT COUNT(*) FROM vt_meta WHERE clave = ?');
    $ins = $db->prepare('INSERT INTO vt_meta (clave, valor) VALUES (?, ?)');
    foreach (['cambios' => 1, 'esquema' => VT_VERSION_ESQUEMA] as $clave => $valor) {
        $hay->execute([$clave]);
        $n = (int) $hay->fetchColumn();
        $hay->closeCursor();
        if ($n === 0) {
            $ins->execute([$clave, $valor]);
        }
    }
    $db->prepare("UPDATE vt_meta SET valor = ? WHERE clave = 'esquema' AND valor < ?")->execute([VT_VERSION_ESQUEMA, VT_VERSION_ESQUEMA]);
}
