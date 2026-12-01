<?php
/*
 * Vitrina de Proyectos · VDN Value
 * Página del panel. Todo el trabajo lo hace assets/js/app.js hablando con api.php.
 */
header_remove('X-Powered-By');
header('Content-Type: text/html; charset=utf-8');
header('Cache-Control: no-cache');
header('X-Content-Type-Options: nosniff');
header('X-Frame-Options: SAMEORIGIN');
header('Referrer-Policy: same-origin');

/* ?v= cambia cuando cambia el archivo, así el navegador nunca usa una copia vieja. */
function vt_asset($ruta)
{
    $archivo = __DIR__ . '/' . $ruta;
    return htmlspecialchars($ruta . '?v=' . (is_file($archivo) ? filemtime($archivo) : '0'), ENT_QUOTES, 'UTF-8');
}
?><!DOCTYPE html>
<html lang="es">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
<meta name="robots" content="noindex, nofollow">
<title>Vitrina de Proyectos · VDN Value</title>
<link rel="icon" href="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 32 32'%3E%3Crect width='32' height='32' rx='8' fill='%2312151A'/%3E%3Cpath d='M8.5 9.5 16 23l7.5-13.5' fill='none' stroke='%23fff' stroke-width='3.4' stroke-linecap='round' stroke-linejoin='round'/%3E%3C/svg%3E">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Instrument+Sans:wght@400;500;600;700&family=JetBrains+Mono:wght@400;500;600&family=Schibsted+Grotesk:wght@600;700;800&display=swap">
<link rel="stylesheet" href="<?php echo vt_asset('assets/css/app.css'); ?>">
<link rel="stylesheet" href="<?php echo vt_asset('assets/css/contenido.css'); ?>">
<link rel="stylesheet" href="<?php echo vt_asset('assets/css/negocios.css'); ?>">
<link rel="stylesheet" href="<?php echo vt_asset('assets/css/tareas.css'); ?>">
</head>
<body>

<header class="top">
  <div class="top-in">
    <a class="brand" href="#" id="marca" aria-label="Vitrina de Proyectos de VDN Value, inicio">
      <span class="logo" role="img" aria-label="VDN Value"></span>
      <span class="brand-div" aria-hidden="true"></span>
      <span class="brand-name">Vitrina</span>
      <span class="brand-sub">proyectos html</span>
    </a>
    <nav class="seg nav-sec" id="navSec" aria-label="Secciones" hidden>
      <span class="ind" aria-hidden="true"></span>
      <button type="button" data-seccion="proyectos" aria-pressed="true"><span data-ic="board"></span><span class="lbl">Proyectos</span><span class="nb" id="nbProyectos" hidden></span></button>
      <button type="button" data-seccion="clientes" aria-pressed="false"><span data-ic="users"></span><span class="lbl">Clientes</span><span class="nb" id="nbClientes" hidden></span></button>
      <button type="button" data-seccion="ventas" aria-pressed="false"><span data-ic="embudo"></span><span class="lbl">Ventas</span></button>
      <button type="button" data-seccion="contenido" aria-pressed="false"><span data-ic="calendario"></span><span class="lbl">Contenido</span></button>
    </nav>
    <span class="conn" id="conn" role="status"><span class="t">Conectando…</span></span>
    <div class="run" id="topRun" hidden></div>
    <button type="button" class="me" id="btnYo" aria-haspopup="menu" aria-expanded="false" aria-controls="menuYo" aria-label="Tu cuenta"></button>
  </div>
</header>
<div class="banner" id="banner" hidden><div class="banner-in"><span data-ic="alert"></span><span id="bannerTxt"></span></div></div>

<main class="wrap" id="tablero">
  <div class="dash-grid">
    <div class="ventana" id="principal">
      <section class="hero" id="hero" aria-label="Resumen del equipo">
        <div class="hero-art" aria-hidden="true">
          <svg viewBox="0 0 132 104" fill="none">
            <defs>
              <linearGradient id="haFrente" x1="0" y1="0" x2="0" y2="1"><stop offset="0" style="stop-color:var(--surface)"/><stop offset="1" style="stop-color:var(--surface-2)"/></linearGradient>
              <linearGradient id="haAtras" x1="0" y1="0" x2="0" y2="1"><stop offset="0" style="stop-color:color-mix(in oklab, var(--st-revision) 28%, var(--surface))"/><stop offset="1" style="stop-color:color-mix(in oklab, var(--st-revision) 46%, var(--surface))"/></linearGradient>
              <linearGradient id="haAzul" x1="0" y1="0" x2="0" y2="1"><stop offset="0" style="stop-color:color-mix(in oklab, var(--st-progreso) 60%, #fff)"/><stop offset="1" style="stop-color:var(--st-progreso)"/></linearGradient>
              <linearGradient id="haMorado" x1="0" y1="0" x2="0" y2="1"><stop offset="0" style="stop-color:color-mix(in oklab, var(--st-revision) 60%, #fff)"/><stop offset="1" style="stop-color:var(--st-revision)"/></linearGradient>
              <linearGradient id="haVerde" x1="0" y1="0" x2="0" y2="1"><stop offset="0" style="stop-color:color-mix(in oklab, var(--st-terminado) 60%, #fff)"/><stop offset="1" style="stop-color:var(--st-terminado)"/></linearGradient>
            </defs>
            <ellipse cx="62" cy="98" rx="50" ry="5" style="fill:rgb(18 21 26 / .13)"/>
            <rect x="36" y="4" width="88" height="66" rx="14" fill="url(#haAtras)"/>
            <rect x="36.5" y="4.5" width="87" height="65" rx="13.5" style="stroke:rgb(255 255 255 / .5)"/>
            <rect x="8" y="18" width="96" height="74" rx="15" fill="url(#haFrente)" style="stroke:var(--line-2)"/>
            <path d="M8.5 33.5h95" style="stroke:var(--line)"/>
            <circle cx="19" cy="26" r="2.4" style="fill:var(--st-ajustes)"/>
            <circle cx="27" cy="26" r="2.4" style="fill:var(--line-2)"/>
            <circle cx="35" cy="26" r="2.4" style="fill:var(--line-2)"/>
            <rect x="17" y="41" width="32" height="42" rx="8" fill="url(#haAzul)"/>
            <rect x="20.5" y="44.5" width="25" height="5" rx="2.5" style="fill:rgb(255 255 255 / .4)"/>
            <rect x="55" y="41" width="40" height="18" rx="7" fill="url(#haMorado)"/>
            <rect x="58.5" y="44.5" width="22" height="4" rx="2" style="fill:rgb(255 255 255 / .4)"/>
            <rect x="55" y="64" width="40" height="19" rx="7" fill="url(#haVerde)"/>
            <rect x="58.5" y="67.5" width="16" height="4" rx="2" style="fill:rgb(255 255 255 / .4)"/>
            <g class="ha-brillos">
              <path d="M114 74l2.2 5.3 5.3 2.2-5.3 2.2-2.2 5.3-2.2-5.3-5.3-2.2 5.3-2.2z" style="fill:var(--st-ajustes)"/>
              <path d="M125 62l1.2 2.8 2.8 1.2-2.8 1.2-1.2 2.8-1.2-2.8-2.8-1.2 2.8-1.2z" style="fill:var(--st-progreso)"/>
            </g>
          </svg>
        </div>
        <div class="hero-tx">
          <h2 class="hero-t" id="heroT">Hola <span aria-hidden="true">👋</span></h2>
          <p class="hero-s" id="heroS">Cargando los proyectos del equipo…</p>
          <div class="row hero-acc">
            <button type="button" class="btn btn-ink" id="btnSubir" hidden><span data-ic="plus"></span><span class="btn-label">Nuevo proyecto</span></button>
            <span id="heroExtra"></span>
          </div>
        </div>
        <div class="hero-chip" id="heroChip" hidden></div>
      </section>
      <section class="sum" aria-label="Resumen por estado">
        <div class="states" id="estados" role="group" aria-label="Filtrar por estado"></div>
      </section>
      <div class="toolbar">
        <label class="search"><span data-ic="search"></span><input id="buscar" type="search" placeholder="Buscar proyecto" aria-label="Buscar proyecto" autocomplete="off"><kbd aria-hidden="true" title="Atajo: tecla /">/</kbd></label>
        <div class="who-filter" id="filtroQuien" role="group" aria-label="Filtrar por encargado"></div>
        <div class="seg" id="segVista" role="group" aria-label="Vista">
          <span class="ind" aria-hidden="true"></span>
          <button type="button" data-vista="tablero" aria-pressed="true"><span data-ic="board"></span>Tablero</button>
          <button type="button" data-vista="lista" aria-pressed="false"><span data-ic="list"></span>Lista</button>
          <button type="button" data-vista="tareas" aria-pressed="false"><span data-ic="tareas"></span>Tareas</button>
        </div>
      </div>
      <div class="dash-main" id="vistaProyectos"><div class="skel"></div></div>
    </div>
    <aside class="side" id="lateral" aria-label="Equipo"></aside>
  </div>
</main>

<main class="wrap seccion" id="crm" hidden aria-label="Clientes">
  <div class="dash-grid">
    <div class="ventana" id="crmPrincipal">
      <section class="crm-head">
        <div class="crm-head-tx">
          <div class="nb-sub" role="group" aria-label="Clientes o base de datos"><button type="button" data-seccion="clientes" aria-pressed="true"><span data-ic="users"></span>Mis clientes</button><button type="button" data-seccion="negocios" aria-pressed="false"><span data-ic="base"></span>Base de datos<span class="nb-n" data-nb-total hidden></span></button></div>
          <h1 class="crm-t">Clientes</h1><p class="crm-s" id="crmS">Cargando clientes…</p>
        </div>
        <div class="row">
          <button type="button" class="btn" data-accion="plantillas" title="Plantillas de mensajes"><span data-ic="plantilla"></span><span class="btn-label">Plantillas</span></button>
          <button type="button" class="btn btn-ink" data-accion="nuevo-cliente" title="Agregar un cliente"><span data-ic="plus"></span><span class="btn-label">Nuevo cliente</span></button>
        </div>
      </section>
      <section class="sum" aria-label="Resumen de clientes"><div class="states states-4" id="crmKpis" role="group" aria-label="Filtrar clientes"></div></section>
      <div class="toolbar">
        <label class="search"><span data-ic="search"></span><input id="crmBuscar" type="search" placeholder="Buscar por nombre, contacto, teléfono o correo" aria-label="Buscar cliente" autocomplete="off"></label>
        <select class="select select-sm" id="crmPais" aria-label="País"></select>
        <select class="select select-sm" id="crmEmpresa" aria-label="Empresa VDN"></select>
        <select class="select select-sm" id="crmSector" aria-label="Sector"></select>
        <select class="select select-sm" id="crmOrden" aria-label="Ordenar"></select>
        <div class="who-filter" id="crmQuien" role="group" aria-label="Filtrar por encargado"></div>
      </div>
      <div class="dash-main" id="crmLista"><div class="skel"></div></div>
    </div>
    <aside class="side" id="crmLateral" aria-label="Seguimientos">
      <section class="sec">
        <h2><span class="sq" style="--c:var(--st-ajustes)"><span data-ic="campana"></span></span>Seguimientos<span class="badge" id="crmRecN">0</span></h2>
        <div class="seg seg-sm" id="segMios" role="group" aria-label="Qué seguimientos ver"><span class="ind" aria-hidden="true"></span><button type="button" data-mios="0" aria-pressed="true">Todos</button><button type="button" data-mios="1" aria-pressed="false">Solo míos</button></div>
        <ul class="plist" id="crmRecs"></ul>
      </section>
      <section class="sec">
        <h2><span class="sq" style="--c:var(--st-revision)"><span data-ic="chat"></span></span>Contactos recientes</h2>
        <ul class="plist" id="crmRecientes"></ul>
      </section>
      <section class="sec" id="crmMsgSec" hidden>
        <h2><span class="sq" style="--c:var(--m5)"><span data-ic="mundo"></span></span>Mensajes de clientes<span class="badge" id="crmMsgN">0</span></h2>
        <ul class="plist" id="crmMsgs"></ul>
      </section>
    </aside>
  </div>
</main>

<main class="wrap seccion" id="negocios" hidden aria-label="Base de datos de negocios">
  <div class="dash-grid">
    <div class="ventana" id="nbPrincipal">
      <section class="crm-head">
        <div class="crm-head-tx">
          <div class="nb-sub" role="group" aria-label="Clientes o base de datos"><button type="button" data-seccion="clientes" aria-pressed="false"><span data-ic="users"></span>Mis clientes</button><button type="button" data-seccion="negocios" aria-pressed="true"><span data-ic="base"></span>Base de datos<span class="nb-n" data-nb-total hidden></span></button></div>
          <h1 class="crm-t">Base de datos</h1><p class="crm-s" id="nbS">Cargando la base de datos…</p>
        </div>
        <div class="row">
          <button type="button" class="btn" data-accion="plantillas" title="Plantillas de mensajes"><span data-ic="plantilla"></span><span class="btn-label">Plantillas</span></button>
          <button type="button" class="btn btn-ink" data-nb="importar" title="Importar negocios desde un Excel o CSV"><span data-ic="upload"></span><span class="btn-label">Importar Excel</span></button>
        </div>
      </section>
      <div class="nb-sub nb-tabs" id="nbTabs" role="group" aria-label="Vista de la base de datos">
        <button type="button" data-nb="tab" data-tab="negocios" aria-pressed="true"><span data-ic="base"></span>Negocios<span class="nb-n" id="nbTabNegN" hidden></span></button>
        <button type="button" data-nb="tab" data-tab="envios" aria-pressed="false"><span data-ic="enviar"></span>Envíos<span class="nb-n nb-n-warn" id="nbTabEnvN" hidden></span></button>
        <button type="button" data-nb="tab" data-tab="prospectos" aria-pressed="false"><span data-ic="estrella"></span>Prospectos<span class="nb-n nb-n-ok" id="nbTabProN" hidden></span></button>
      </div>
      <section class="sum" aria-label="Resumen"><div class="states states-4" id="nbKpis" role="group" aria-label="Filtrar"></div></section>
      <div class="toolbar" id="nbToolbar">
        <label class="search"><span data-ic="search"></span><input id="nbBuscar" type="search" placeholder="Buscar" aria-label="Buscar" autocomplete="off"></label>
        <select class="select select-sm" id="nbZona" aria-label="Zona" data-solo="negocios"></select>
        <select class="select select-sm" id="nbTipo" aria-label="Tipo de negocio" data-solo="negocios"></select>
        <select class="select select-sm" id="nbContacto" aria-label="Contacto" data-solo="negocios"></select>
        <select class="select select-sm" id="nbEstado" aria-label="Estado" data-solo="negocios"></select>
        <select class="select select-sm" id="nbCampana" aria-label="Campaña" data-solo="envios" hidden></select>
        <select class="select select-sm" id="nbEstadoEnv" aria-label="Estado del envío" data-solo="envios" hidden></select>
        <select class="select select-sm" id="nbEstadoPro" aria-label="Estado del prospecto" data-solo="prospectos" hidden></select>
      </div>
      <div class="dash-main nb-main" id="nbLista"><div class="skel"></div></div>
    </div>
    <aside class="side" id="nbLateral" aria-label="Campañas e importaciones"></aside>
  </div>
</main>

<main class="wrap seccion" id="ventas" hidden aria-label="Ventas">
  <div class="ventana" id="ventasPrincipal">
    <section class="crm-head">
      <div class="crm-head-tx"><h1 class="crm-t">Embudo de ventas</h1><p class="crm-s" id="ventasS">Cargando oportunidades…</p></div>
      <div class="row"><button type="button" class="btn btn-ink" data-accion="nueva-oport" title="Crear una oportunidad"><span data-ic="plus"></span><span class="btn-label">Nueva oportunidad</span></button></div>
    </section>
    <section class="sum" aria-label="Resumen de ventas"><div class="states states-4" id="ventasKpis"></div></section>
    <div class="toolbar">
      <label class="search"><span data-ic="search"></span><input id="ventasBuscar" type="search" placeholder="Buscar oportunidad o cliente" aria-label="Buscar oportunidad" autocomplete="off"></label>
      <select class="select select-sm" id="ventasEmpresa" aria-label="Empresa VDN"></select>
      <div class="who-filter" id="ventasQuien" role="group" aria-label="Filtrar por encargado"></div>
    </div>
    <div class="dash-main" id="ventasTablero"><div class="skel"></div></div>
  </div>
</main>

<main class="wrap seccion" id="contenido" hidden aria-label="Contenido">
  <div class="dash-grid">
    <div class="ventana" id="ctPrincipal">
      <section class="crm-head">
        <div class="crm-head-tx"><h1 class="crm-t">Contenido</h1><p class="crm-s" id="ctS">Cargando el contenido…</p></div>
        <div class="row">
          <select class="select select-sm" id="ctMes" aria-label="Mes"></select>
          <button type="button" class="btn" id="ctSincronizar" data-ct="sincronizar" title="Leer los reels, portadas y textos de datos/contenido/&lt;mes&gt;/"><span data-ic="refresh"></span><span class="btn-label">Leer carpeta</span></button>
          <button type="button" class="btn btn-ink" data-ct="nueva" title="Agregar un carrusel, historia o reel que aún no tiene archivos"><span data-ic="plus"></span><span class="btn-label">Agregar pieza</span></button>
        </div>
      </section>
      <section class="sum" aria-label="Resumen del contenido"><div class="states states-4" id="ctKpis"></div></section>
      <div class="toolbar">
        <label class="search"><span data-ic="search"></span><input id="ctBuscar" type="search" placeholder="Buscar por pieza, titular, texto o palabra clave" aria-label="Buscar pieza" autocomplete="off"></label>
        <select class="select select-sm" id="ctCuenta" aria-label="Cuenta"></select>
        <select class="select select-sm" id="ctFormato" aria-label="Formato"><option value="">Todos los formatos</option></select>
        <select class="select select-sm" id="ctEstado" aria-label="Estado"><option value="">Todos los estados</option></select>
      </div>
      <div class="dash-main ct-lista" id="ctLista"><div class="skel"></div></div>
    </div>
    <aside class="side" id="ctLateral" aria-label="Palabras clave y documentos"></aside>
  </div>
</main>

<main class="wrap pt-main" id="portal" hidden aria-label="Tus proyectos">
  <section class="pt-hero" id="ptHero">
    <h1 id="ptT">Tus proyectos</h1>
    <p id="ptS">Cargando…</p>
    <div class="pt-pie"><button type="button" class="btn btn-sm" id="ptSalir" hidden><span data-ic="logout"></span>Salir</button></div>
  </section>
  <div id="ptLista"><div class="skel" style="height:180px"></div></div>
</main>

<section class="detail" id="detalle" hidden aria-label="Proyecto">
  <header class="d-head">
    <button type="button" class="btn btn-ghost btn-sm" id="dVolver"><span data-ic="back"></span>Proyectos</button>
    <input class="d-name" id="dNombre" maxlength="120" aria-label="Nombre del proyecto" autocomplete="off">
    <span class="pill demo-tag" style="--c: var(--warn)">Ejemplo · no se guarda</span>
    <div class="d-ctrls">
      <label class="ctl ctl-estado" id="dEstadoCtl"><span class="dot"></span><select id="dEstado" aria-label="Estado"></select></label>
      <label class="ctl"><span class="av av-sm" id="dEncAv"></span><select id="dEncargado" aria-label="Encargado"></select></label>
      <span class="d-due" id="dEntrega"></span>
      <span class="live" id="dLive" hidden></span>
      <button type="button" class="btn btn-sm" id="dNuevaVersion" data-accion="subir-version" title="Subir otra versión del proyecto (.zip)" hidden><span data-ic="upload"></span>Nueva versión</button>
    </div>
  </header>
  <div class="d-body">
    <div class="stage">
      <div class="v-bar">
        <label class="addr" title="Página del proyecto"><span data-ic="file"></span><select id="vPagina" aria-label="Página del proyecto"></select></label>
        <div class="seg seg-sm" id="vDisp" role="group" aria-label="Tamaño de pantalla">
          <span class="ind" aria-hidden="true"></span>
          <button type="button" data-disp="escritorio" title="Escritorio · 1440 × 900"><span data-ic="monitor"></span><span>Escritorio</span></button>
          <button type="button" data-disp="tablet" title="Tablet · 820 × 1180"><span data-ic="tablet"></span><span>Tablet</span></button>
          <button type="button" data-disp="movil" title="Móvil · 390 × 844"><span data-ic="phone"></span><span>Móvil</span></button>
          <button type="button" data-disp="libre" title="Ocupar todo el espacio, sin escala"><span data-ic="fit"></span><span>Libre</span></button>
        </div>
        <span class="zoom" id="vZoom"></span>
        <select class="select select-sm" id="vVersion" aria-label="Versión" hidden></select>
        <button type="button" class="btn btn-sm probs" id="vProblemas" hidden></button>
        <button type="button" class="btn btn-ghost btn-sm btn-icon" id="vDescargar" title="Descargar esta versión (.zip)" aria-label="Descargar esta versión como .zip" hidden><span data-ic="descargar"></span></button>
        <button type="button" class="btn btn-ghost btn-sm btn-icon" id="vRecargar" title="Recargar la vista previa" aria-label="Recargar la vista previa"><span data-ic="refresh"></span></button>
        <button type="button" class="btn btn-ghost btn-sm btn-icon" id="vAmpliar" title="Ampliar la vista previa" aria-label="Ampliar la vista previa"><span data-ic="expand"></span></button>
      </div>
      <div class="v-pop" id="vPop" hidden></div>
      <div class="v-stage" id="vStage">
        <div class="v-msg" id="vMsg" hidden></div>
        <div class="dev" id="vBox" hidden></div>
      </div>
    </div>
    <aside class="desk" aria-label="Seguimiento del proyecto">
      <div class="tabs" role="tablist">
        <span class="ind" aria-hidden="true"></span>
        <button type="button" class="tab" role="tab" data-tab="notas" aria-selected="true" aria-controls="tp-notas">Notas <span class="n" id="nNotas">0</span></button>
        <button type="button" class="tab" role="tab" data-tab="tareas" aria-selected="false" aria-controls="tp-tareas">Tareas <span class="n" id="nTareas">0</span></button>
        <button type="button" class="tab" role="tab" data-tab="tiempo" aria-selected="false" aria-controls="tp-tiempo">Tiempo <span class="n" id="nTiempo">0 h</span></button>
        <button type="button" class="tab" role="tab" data-tab="detalles" aria-selected="false" aria-controls="tp-detalles">Detalles</button>
        <button type="button" class="tab" role="tab" data-tab="historial" aria-selected="false" aria-controls="tp-historial">Historial</button>
        <button type="button" class="tab" role="tab" data-tab="archivos" aria-selected="false" aria-controls="tp-archivos">Archivos</button>
      </div>
      <div class="tab-panel" id="tp-tareas" role="tabpanel" hidden></div>
      <div class="tab-panel" id="tp-notas" role="tabpanel">
        <div class="composer">
          <textarea class="textarea" id="nTexto" placeholder="Escribe una nota para el equipo. Ctrl + Enter para guardar." aria-label="Nueva nota"></textarea>
          <div class="row">
            <label class="check" id="nCtxWrap"><input type="checkbox" id="nCtx" checked> Sobre <code id="nCtxTxt"></code></label>
            <button type="button" class="btn btn-ink btn-sm" id="nGuardar">Agregar nota</button>
          </div>
        </div>
        <div class="row" style="justify-content: space-between">
          <h3 class="sec-t" id="nTitulo">Pendientes</h3>
          <label class="check"><input type="checkbox" id="nVerResueltas"> Mostrar resueltas</label>
        </div>
        <div class="notes" id="nLista"></div>
      </div>
      <div class="tab-panel" id="tp-tiempo" role="tabpanel" hidden>
        <div id="tCrono"></div>
        <div id="tResumen"></div>
        <form class="time-form" id="tForm">
          <h3 class="sec-t full">Agregar horas a mano</h3>
          <label class="field"><span>Horas</span><input class="input" id="tHoras" type="number" min="0.25" max="24" step="0.25" placeholder="1.5" required></label>
          <label class="field"><span>Fecha</span><input class="input" id="tFecha" type="date" required></label>
          <label class="field"><span>Quién</span><select class="select" id="tQuien"></select></label>
          <label class="field"><span>¿En qué?</span><input class="input" id="tNota" maxlength="140" placeholder="Maquetación del inicio"></label>
          <div class="full row" style="justify-content: flex-end"><button class="btn btn-sm" type="submit"><span data-ic="plus"></span>Agregar</button></div>
        </form>
        <div><h3 class="sec-t">Registros <span class="n" id="tCuenta"></span></h3><ul class="entries" id="tLista"></ul></div>
      </div>
      <div class="tab-panel" id="tp-detalles" role="tabpanel" hidden>
        <div class="field"><span>Cliente</span><div class="fila-sel"><select class="select" id="fCli" aria-label="Cliente del proyecto"></select><button type="button" class="btn btn-sm" id="fCliVer" data-accion="ver-cliente-proyecto" hidden>Ver ficha</button></div></div>
        <label class="field"><span>Descripción</span><textarea class="textarea" id="fDesc" maxlength="2000" placeholder="Alcance, enlaces útiles…"></textarea></label>
        <div class="grid2">
          <label class="field"><span>Prioridad</span><select class="select" id="fPrio"></select></label>
          <label class="field"><span>Fecha de entrega</span><input class="input" id="fEntrega" type="date"></label>
          <label class="field"><span>Horas estimadas</span><input class="input" id="fHoras" type="number" min="0" step="0.5" placeholder="Sin estimar"></label>
          <label class="field"><span>Página de inicio</span><select class="select" id="fInicio"></select></label>
        </div>
        <dl class="kv" id="fInfo"></dl>
        <div class="danger-zone" id="fBorrar" hidden></div>
      </div>
      <div class="tab-panel" id="tp-historial" role="tabpanel" hidden>
        <div class="row" style="justify-content: space-between"><h3 class="sec-t">Versiones</h3><button type="button" class="btn btn-sm" id="hSubir" hidden><span data-ic="upload"></span>Subir nueva versión</button></div>
        <ul class="versions" id="hVersiones"></ul>
        <h3 class="sec-t">Actividad</h3>
        <ul class="acts" id="hActividad"></ul>
      </div>
      <div class="tab-panel" id="tp-archivos" role="tabpanel" hidden>
        <div id="aResumen" class="muted"></div>
        <ul class="files" id="aLista"></ul>
      </div>
    </aside>
    <aside class="desk pt-desk" id="ptDesk" aria-label="Revisión del proyecto" hidden>
      <div id="ptVer"></div>
      <section class="caja pt-chat" id="ptChat"><h3 class="sec-t">Conversación con el equipo</h3><div class="notes pt-msgs" id="ptMsgs" aria-live="polite"></div></section>
      <form class="composer" id="fPtMsg" novalidate><textarea class="textarea" id="ptTexto" maxlength="4000" placeholder="Escribe al equipo. Ctrl + Enter para enviar." aria-label="Mensaje para el equipo"></textarea><div class="row" style="justify-content:flex-end"><button type="submit" class="btn btn-ink btn-sm"><span data-ic="enviar"></span>Enviar</button></div></form>
    </aside>
  </div>
</section>

<div class="modal" id="mSubir" hidden role="dialog" aria-modal="true" aria-labelledby="mSubirT">
  <div class="sheet">
    <div class="sheet-h"><h2 id="mSubirT">Subir proyecto</h2><button type="button" class="btn btn-ghost btn-icon btn-sm" data-cerrar aria-label="Cerrar"><span data-ic="x"></span></button></div>
    <div class="sheet-b">
      <label class="drop" id="sDrop">
        <input type="file" id="sArchivo" accept=".zip,application/zip,application/x-zip-compressed" style="position:absolute;width:1px;height:1px;opacity:0">
        <span data-ic="box"></span>
        <strong id="sDropT">Arrastra aquí el .zip del proyecto</strong>
        <span class="muted" id="sDropS">o haz clic para elegirlo. Debe tener al menos un archivo .html.</span>
      </label>
      <div id="sZip" hidden></div>
      <div id="sCampos" class="sheet-b" style="padding: 0">
        <label class="field"><span>Nombre del proyecto</span><input class="input" id="sNombre" maxlength="120" required placeholder="Landing Team Gossa"></label>
        <div class="field"><span>Encargado</span><div class="who-pick" id="sEncargado"></div></div>
        <label class="field"><span>Cliente</span><select class="select" id="sCliente"></select></label>
        <div class="grid2">
          <label class="field"><span>Estado</span><select class="select" id="sEstado"></select></label>
          <label class="field"><span>Prioridad</span><select class="select" id="sPrio"></select></label>
          <label class="field"><span>Fecha de entrega</span><input class="input" id="sEntrega" type="date"></label>
          <label class="field"><span>Horas estimadas</span><input class="input" id="sHoras" type="number" min="0" step="0.5" placeholder="Opcional"></label>
        </div>
        <label class="field"><span>Descripción</span><textarea class="textarea" id="sDesc" maxlength="2000" placeholder="Cliente, alcance, enlaces útiles… (opcional)"></textarea></label>
      </div>
      <label class="field" id="sCambiosWrap" hidden><span>¿Qué cambió en esta versión?</span><textarea class="textarea" id="sCambios" maxlength="600" placeholder="Opcional. Queda en el historial y como nota."></textarea></label>
      <p class="muted" id="sEspacio" style="margin:0;font-size:12px" hidden></p>
    </div>
    <div class="sheet-f">
      <div class="estado" id="sEstadoTxt"></div>
      <button type="button" class="btn" data-cerrar id="sCancelar">Cancelar</button>
      <button type="button" class="btn btn-ink" id="sEnviar">Crear proyecto</button>
    </div>
  </div>
</div>

<div class="login" id="login" hidden>
  <form class="login-card" id="fLogin" novalidate>
    <span class="logo" role="img" aria-label="VDN Value"></span>
    <div><h1>Vitrina de proyectos</h1><p>Entra con tu usuario del equipo.</p></div>
    <label class="field"><span>Usuario</span><input class="input" id="lUsuario" name="username" autocomplete="username" autocapitalize="none" spellcheck="false" placeholder="nicolas"></label>
    <label class="field"><span>Contraseña</span><span class="pass"><input class="input" id="lClave" name="password" type="password" autocomplete="current-password"><button type="button" class="btn btn-ghost btn-sm btn-icon" id="lVer" aria-label="Mostrar la contraseña" title="Mostrar la contraseña"><span data-ic="eye"></span></button></span></label>
    <div class="login-err" id="lError" role="alert"></div>
    <button class="btn btn-ink" type="submit" id="lEntrar">Entrar</button>
    <p class="login-foot">¿Olvidaste tu contraseña? Pide a un administrador del panel que la restablezca.</p>
  </form>
</div>

<div class="menu" id="menuYo" hidden role="menu" aria-label="Tu cuenta">
  <div class="who" id="menuWho"></div>
  <button type="button" role="menuitem" data-accion="clave"><span data-ic="key"></span>Cambiar mi contraseña</button>
  <button type="button" role="menuitem" data-accion="mi-correo"><span data-ic="correo"></span>Mi correo para avisos</button>
  <button type="button" role="menuitem" data-accion="correo-ajustes" id="menuCorreo" hidden><span data-ic="campana"></span>Correo del panel</button>
  <button type="button" role="menuitem" data-accion="accesos" id="menuAccesos" hidden><span data-ic="users"></span>Accesos del equipo</button>
  <button type="button" role="menuitem" data-accion="salir"><span data-ic="logout"></span>Cerrar sesión</button>
</div>

<div class="modal" id="mCorreo" hidden role="dialog" aria-modal="true" aria-labelledby="mCorreoT">
  <form class="sheet" id="fCorreo" novalidate>
    <div class="sheet-h"><h2 id="mCorreoT">Correo del panel</h2><button type="button" class="btn btn-ghost btn-icon btn-sm" data-cerrar aria-label="Cerrar"><span data-ic="x"></span></button></div>
    <div class="sheet-b">
      <p class="muted" style="margin:0;font-size:13px">Con esto el panel envía solo los avisos: al cliente, cuando su proyecto está listo para revisar o le escriben; y al equipo, cuando un cliente responde, aprueba o pide cambios. Usa una cuenta de correo de tu dominio (cPanel → Cuentas de correo).</p>
      <p class="mm-aviso" id="ceEstado" hidden></p>
      <label class="field"><span>Cómo se envían</span><select class="select" id="ceModo"><option value="apagado">Apagado: no se envían correos</option><option value="smtp">Con una cuenta de correo (SMTP, recomendado)</option><option value="mail">Con mail() de PHP del hosting</option></select></label>
      <div class="grid2" id="ceSmtp">
        <label class="field"><span>Servidor de correo</span><input class="input" id="ceHost" placeholder="mail.tudominio.com" autocomplete="off" spellcheck="false"></label>
        <div class="grid2" style="gap:10px"><label class="field"><span>Puerto</span><input class="input" id="cePuerto" type="number" min="1" max="65535" value="465"></label><label class="field"><span>Seguridad</span><select class="select" id="ceSeg"><option value="ssl">SSL</option><option value="tls">STARTTLS</option><option value="ninguna">Ninguna</option></select></label></div>
        <label class="field"><span>Usuario</span><input class="input" id="ceUsuario" placeholder="avisos@tudominio.com" autocomplete="off" spellcheck="false"></label>
        <label class="field"><span>Contraseña</span><input class="input" id="ceClave" type="password" autocomplete="new-password"></label>
        <label class="check full"><input type="checkbox" id="ceVerificar" checked> Verificar el certificado del servidor</label>
        <p class="muted full" style="margin:0;font-size:12px">La contraseña se guarda cifrada en la base de datos y no se vuelve a mostrar. En cPanel suele ser: servidor mail.tudominio.com, puerto 465 y SSL.</p>
      </div>
      <div class="grid2">
        <label class="field"><span>Correo que envía</span><input class="input" id="ceRemitente" type="email" placeholder="avisos@tudominio.com" spellcheck="false"></label>
        <label class="field"><span>Nombre que ve quien recibe</span><input class="input" id="ceNombre" maxlength="80" placeholder="VDN Value"></label>
      </div>
      <div class="fila-sel" style="align-items:flex-end"><label class="field" style="flex:1"><span>Enviar una prueba a</span><input class="input" id="cePrueba" type="email" placeholder="tu@correo.com" spellcheck="false"></label><button type="button" class="btn" data-accion="correo-probar">Enviar prueba</button></div>
      <div class="login-err" id="ceError" role="alert"></div>
    </div>
    <div class="sheet-f"><button type="button" class="btn" data-cerrar>Cancelar</button><button type="submit" class="btn btn-ink" id="ceGuardar">Guardar</button></div>
  </form>
</div>

<div class="modal" id="mMiCorreo" hidden role="dialog" aria-modal="true" aria-labelledby="mMiCorreoT">
  <form class="sheet sheet-sm" id="fMiCorreo" novalidate>
    <div class="sheet-h"><h2 id="mMiCorreoT">Mi correo para avisos</h2><button type="button" class="btn btn-ghost btn-icon btn-sm" data-cerrar aria-label="Cerrar"><span data-ic="x"></span></button></div>
    <div class="sheet-b">
      <p class="muted" style="margin:0;font-size:13px">Te escribimos aquí cuando un cliente responda, apruebe o pida cambios en un proyecto a tu cargo. Si el proyecto no tiene encargado, el aviso va a los administradores. Déjalo vacío si no quieres avisos.</p>
      <label class="field"><span>Correo</span><input class="input" id="mcCorreo" type="email" autocomplete="email" placeholder="tu@vdnvalue.com" spellcheck="false"></label>
      <div class="login-err" id="mcError" role="alert"></div>
    </div>
    <div class="sheet-f"><button type="button" class="btn" data-cerrar>Cancelar</button><button type="submit" class="btn btn-ink">Guardar</button></div>
  </form>
</div>

<div class="modal" id="mClave" hidden role="dialog" aria-modal="true" aria-labelledby="mClaveT">
  <form class="sheet sheet-sm" id="fClave" novalidate>
    <div class="sheet-h"><h2 id="mClaveT">Cambiar mi contraseña</h2><button type="button" class="btn btn-ghost btn-icon btn-sm" data-cerrar aria-label="Cerrar"><span data-ic="x"></span></button></div>
    <div class="sheet-b">
      <input id="cUsuario" name="username" autocomplete="username" hidden>
      <label class="field"><span>Contraseña actual</span><input class="input" id="cActual" type="password" autocomplete="current-password"></label>
      <label class="field"><span>Contraseña nueva</span><input class="input" id="cNueva" type="password" autocomplete="new-password"></label>
      <label class="field"><span>Repite la contraseña nueva</span><input class="input" id="cRepite" type="password" autocomplete="new-password"></label>
      <p class="muted" style="margin:0;font-size:12px">Mínimo 8 caracteres. Al cambiarla se cierra tu sesión en otros navegadores.</p>
      <div class="login-err" id="cError" role="alert"></div>
    </div>
    <div class="sheet-f"><button type="button" class="btn" data-cerrar>Cancelar</button><button type="submit" class="btn btn-ink" id="cGuardar">Guardar contraseña</button></div>
  </form>
</div>

<div class="modal" id="mAccesos" hidden role="dialog" aria-modal="true" aria-labelledby="mAccesosT">
  <div class="sheet sheet-sm">
    <div class="sheet-h"><h2 id="mAccesosT">Accesos del equipo</h2><button type="button" class="btn btn-ghost btn-icon btn-sm" data-cerrar aria-label="Cerrar"><span data-ic="x"></span></button></div>
    <div class="sheet-b">
      <p class="muted" style="margin:0;font-size:12.5px">Restablecer crea una contraseña nueva y cierra la sesión de esa persona. Compártela por un canal privado.</p>
      <ul class="accs" id="accLista"></ul>
      <div id="accNueva" hidden></div>
    </div>
  </div>
</div>

<div class="cajon" id="dCliente" hidden role="dialog" aria-modal="true" aria-labelledby="dcNombre">
  <div class="cajon-velo" data-cerrar-cliente></div>
  <section class="cajon-panel">
    <header class="dc-head">
      <span id="dcAv"></span>
      <div class="dc-tx"><h2 id="dcNombre"></h2><p id="dcSub" class="muted"></p><div class="row" id="dcPills"></div></div>
      <button type="button" class="btn btn-ghost btn-sm btn-icon" data-accion="editar-cliente" title="Editar cliente" aria-label="Editar cliente"><span data-ic="lapiz"></span></button>
      <button type="button" class="btn btn-ghost btn-sm btn-icon" data-cerrar-cliente title="Cerrar" aria-label="Cerrar la ficha"><span data-ic="x"></span></button>
    </header>
    <div class="dc-acciones" id="dcAcciones"></div>
    <div class="tabs" id="dcTabs" role="tablist" aria-label="Ficha del cliente"></div>
    <div class="dc-panel" id="dcPanel"><div class="dc-grid" id="dcA"></div><div class="dc-grid" id="dcB"></div></div>
  </section>
</div>

<div class="modal" id="mCliente" hidden role="dialog" aria-modal="true" aria-labelledby="mClienteT">
  <form class="sheet" id="fCliente" novalidate>
    <div class="sheet-h"><h2 id="mClienteT">Nuevo cliente</h2><button type="button" class="btn btn-ghost btn-icon btn-sm" data-cerrar aria-label="Cerrar"><span data-ic="x"></span></button></div>
    <div class="sheet-b">
      <label class="field"><span>Empresa o nombre del cliente</span><input class="input" id="kNombre" maxlength="140" placeholder="Clínica Dental Sonrisa" autocomplete="off"></label>
      <div class="grid2">
        <label class="field"><span>Persona de contacto</span><input class="input" id="kContacto" maxlength="100" placeholder="Laura Gómez" autocomplete="off"></label>
        <label class="field"><span>Cargo</span><input class="input" id="kCargo" maxlength="80" placeholder="Gerente" autocomplete="off"></label>
        <label class="field"><span>Teléfono o WhatsApp</span><input class="input" id="kTelefono" type="tel" maxlength="40" placeholder="300 123 4567" autocomplete="off"></label>
        <label class="field"><span>Correo</span><input class="input" id="kCorreo" type="email" maxlength="160" placeholder="laura@clinica.com" autocomplete="off"></label>
        <label class="field"><span>País</span><select class="select" id="kPais"></select></label>
        <label class="field"><span>Ciudad</span><input class="input" id="kCiudad" maxlength="80" placeholder="Bogotá" autocomplete="off"></label>
        <label class="field"><span>Empresa VDN</span><select class="select" id="kEmpresa"></select></label>
        <label class="field"><span>Tipo</span><select class="select" id="kTipo"></select></label>
        <label class="field"><span>Sector</span><select class="select" id="kSector"></select></label>
        <label class="field"><span>¿Cómo llegó?</span><select class="select" id="kOrigen"></select></label>
      </div>
      <div class="field"><span>Encargado</span><div class="who-pick" id="kEncargado"></div></div>
      <label class="field"><span>Sitio web o Instagram</span><input class="input" id="kWeb" maxlength="200" placeholder="@clinicasonrisa o https://…" autocomplete="off"></label>
      <label class="field"><span>Notas</span><textarea class="textarea" id="kNotas" maxlength="4000" placeholder="Qué necesita, presupuesto, cómo prefiere que le escriban…"></textarea></label>
      <p class="mm-aviso" id="kDuplicado" hidden></p>
      <div class="login-err" id="kError" role="alert"></div>
    </div>
    <div class="sheet-f"><div class="estado" id="kBorrarW"></div><button type="button" class="btn" data-cerrar>Cancelar</button><button type="submit" class="btn btn-ink" id="kGuardar">Guardar cliente</button></div>
  </form>
</div>

<div class="modal" id="mOport" hidden role="dialog" aria-modal="true" aria-labelledby="mOportT">
  <form class="sheet" id="fOport" novalidate>
    <div class="sheet-h"><h2 id="mOportT">Nueva oportunidad</h2><button type="button" class="btn btn-ghost btn-icon btn-sm" data-cerrar aria-label="Cerrar"><span data-ic="x"></span></button></div>
    <div class="sheet-b">
      <p class="mm-aviso" id="oSinClientes" hidden>Primero agrega un cliente. <button type="button" class="linklike" data-accion="nuevo-cliente-desde-oport">Agregar cliente</button></p>
      <label class="field"><span>Cliente</span><select class="select" id="oCliente"></select></label>
      <label class="field"><span>¿Qué se le vende?</span><input class="input" id="oTitulo" maxlength="140" placeholder="Landing page y gestión de Instagram" autocomplete="off"></label>
      <div class="grid2">
        <label class="field"><span>Etapa</span><select class="select" id="oEtapa"></select></label>
        <label class="field"><span>Empresa VDN</span><select class="select" id="oEmpresa"></select></label>
        <label class="field"><span>Valor</span><input class="input" id="oValor" type="number" min="0" step="any" inputmode="decimal" placeholder="0"></label>
        <label class="field"><span>Moneda</span><select class="select" id="oMoneda"></select></label>
        <label class="field"><span>Cierre estimado</span><input class="input" id="oCierre" type="date"></label>
        <label class="field"><span>Encargado</span><select class="select" id="oQuien"></select></label>
      </div>
      <label class="field" id="oMotivoW" hidden><span>Motivo de la pérdida</span><input class="input" id="oMotivo" maxlength="200" placeholder="Precio, eligió otra agencia, no respondió…" autocomplete="off"></label>
      <label class="field"><span>Notas</span><textarea class="textarea" id="oNotas" maxlength="2000" placeholder="Alcance, condiciones, enlaces útiles…"></textarea></label>
      <div class="login-err" id="oError" role="alert"></div>
    </div>
    <div class="sheet-f"><div class="estado" id="oBorrarW"></div><button type="button" class="btn" data-cerrar>Cancelar</button><button type="submit" class="btn btn-ink" id="oGuardar">Guardar</button></div>
  </form>
</div>

<div class="modal" id="mMensaje" hidden role="dialog" aria-modal="true" aria-labelledby="mMensajeT">
  <div class="sheet">
    <div class="sheet-h"><h2 id="mMensajeT">Escribir al cliente</h2><button type="button" class="btn btn-ghost btn-icon btn-sm" data-cerrar aria-label="Cerrar"><span data-ic="x"></span></button></div>
    <div class="sheet-b">
      <div class="row" style="justify-content: space-between">
        <div class="seg" id="mmCanal" role="group" aria-label="Canal"><span class="ind" aria-hidden="true"></span><button type="button" data-canal="whatsapp" aria-pressed="true"><span data-ic="chat"></span>WhatsApp</button><button type="button" data-canal="correo" aria-pressed="false"><span data-ic="correo"></span>Correo</button></div>
        <p class="mm-para" id="mmPara"></p>
      </div>
      <p class="mm-aviso" id="mmAviso" hidden></p>
      <div class="grid2">
        <label class="field"><span>Plantilla</span><select class="select" id="mmPlantilla"></select></label>
        <label class="field" id="mmProyectoW"><span>Proyecto</span><select class="select" id="mmProyecto"></select></label>
      </div>
      <label class="field" id="mmAsuntoW"><span>Asunto</span><input class="input" id="mmAsunto" maxlength="200" autocomplete="off"></label>
      <label class="field"><span>Mensaje</span><textarea class="textarea" id="mmTexto" maxlength="4000" placeholder="Escribe el mensaje o elige una plantilla."></textarea></label>
      <div id="mmExtra"></div>
      <label class="check"><input type="checkbox" id="mmRegistrar" checked> Guardar el mensaje en el historial del cliente</label>
    </div>
    <div class="sheet-f">
      <button type="button" class="btn btn-ghost btn-sm" data-accion="plantillas"><span data-ic="plantilla"></span>Plantillas</button>
      <div class="mm-acc" id="mmAcc" style="margin-left: auto"></div>
    </div>
  </div>
</div>

<div class="modal" id="mPlantillas" hidden role="dialog" aria-modal="true" aria-labelledby="mPlantillasT">
  <div class="sheet" style="width: min(860px, 100%)">
    <div class="sheet-h"><h2 id="mPlantillasT">Plantillas de mensajes</h2><button type="button" class="btn btn-sm" data-accion="pl-nueva"><span data-ic="plus"></span>Nueva</button><button type="button" class="btn btn-ghost btn-icon btn-sm" data-cerrar aria-label="Cerrar"><span data-ic="x"></span></button></div>
    <div class="sheet-b"><div class="pl-grid"><ul class="pl-lista" id="plLista"></ul><form class="pl-ed" id="fPlantilla" novalidate></form></div></div>
  </div>
</div>

<div class="modal" id="mContenido" hidden role="dialog" aria-modal="true" aria-labelledby="mContenidoT">
  <form class="sheet ct-sheet" id="fContenido" novalidate>
    <div class="sheet-h"><h2 id="mContenidoT">Pieza</h2><button type="button" class="btn btn-ghost btn-icon btn-sm" data-cerrar aria-label="Cerrar"><span data-ic="x"></span></button></div>
    <div class="sheet-b">
      <p class="muted" id="mcSub" style="margin:-6px 0 0;font-size:13px"></p>
      <div class="ct-detalle">
        <div class="ct-media" id="mcVideo"></div>
        <div class="ct-campos">
          <div class="grid2">
            <label class="field"><span>Estado</span><select class="select" id="mcEstado"></select></label>
            <label class="field"><span>Día</span><input class="input" id="mcFecha" type="date"></label>
            <label class="field"><span>Palabra clave</span><input class="input" id="mcPalabra" maxlength="20" autocomplete="off"></label>
            <div class="field"><span>Archivos</span><div class="row" id="mcDescargas"></div></div>
          </div>
          <label class="field"><span>Texto del post</span><textarea class="textarea" id="mcTexto" maxlength="4000" rows="7"></textarea></label>
          <label class="field"><span>Hashtags</span><input class="input" id="mcHashtags" maxlength="400" autocomplete="off"></label>
          <div class="row"><button type="button" class="btn btn-sm" data-ct="copiar"><span data-ic="copy"></span>Copiar texto y hashtags</button><button type="button" class="btn btn-sm" data-ct="publicado"><span data-ic="check"></span>Marcar como publicado</button><span class="muted" id="mcPublicado" style="font-size:12px"></span></div>
          <label class="field"><span>Notas del equipo</span><textarea class="textarea" id="mcNotas" maxlength="2000" rows="2" placeholder="Por ejemplo: salió a las 08:00, revisar comentarios…"></textarea></label>
        </div>
      </div>
    </div>
    <div class="sheet-f"><div class="estado" id="mcBorrarW"></div><button type="button" class="btn" data-cerrar>Cancelar</button><button type="submit" class="btn btn-ink" id="mcGuardar">Guardar</button></div>
  </form>
</div>

<div class="modal" id="mPieza" hidden role="dialog" aria-modal="true" aria-labelledby="mPiezaT">
  <form class="sheet sheet-sm" id="fPieza" novalidate>
    <div class="sheet-h"><h2 id="mPiezaT">Agregar pieza</h2><button type="button" class="btn btn-ghost btn-icon btn-sm" data-cerrar aria-label="Cerrar"><span data-ic="x"></span></button></div>
    <div class="sheet-b">
      <p class="muted" style="margin:0;font-size:13px">Para carruseles, historias o reels que todavía no tienen archivos en la carpeta.</p>
      <div class="grid2">
        <label class="field"><span>Cuenta</span><select class="select" id="npCuenta"></select></label>
        <label class="field"><span>Código</span><input class="input" id="npPieza" maxlength="20" placeholder="K2" autocomplete="off"></label>
        <label class="field"><span>Formato</span><select class="select" id="npFormato"></select></label>
        <label class="field"><span>Día</span><input class="input" id="npFecha" type="date"></label>
        <label class="field"><span>Palabra clave</span><input class="input" id="npPalabra" maxlength="20" placeholder="MARCA" autocomplete="off"></label>
        <label class="field"><span>Titular</span><input class="input" id="npTitular" maxlength="200" placeholder="Un logo no es una marca" autocomplete="off"></label>
      </div>
      <label class="field"><span>Notas</span><textarea class="textarea" id="npNotas" maxlength="2000" rows="2"></textarea></label>
      <div class="login-err" id="npError" role="alert"></div>
    </div>
    <div class="sheet-f"><button type="button" class="btn" data-cerrar>Cancelar</button><button type="submit" class="btn btn-ink" id="npGuardar">Agregar</button></div>
  </form>
</div>

<div class="modal" id="mNbImportar" hidden role="dialog" aria-modal="true" aria-labelledby="mNbImportarT">
  <form class="sheet sheet-sm" id="fNbImportar" novalidate>
    <div class="sheet-h"><h2 id="mNbImportarT">Importar negocios</h2><button type="button" class="btn btn-ghost btn-icon btn-sm" data-cerrar aria-label="Cerrar"><span data-ic="x"></span></button></div>
    <div class="sheet-b">
      <label class="nb-drop" id="niZona"><input type="file" id="niArchivo" accept=".xlsx,.xlsm,.csv,.txt,.xls,application/vnd.openxmlformats-officedocument.spreadsheetml.sheet,text/csv"><span data-ic="upload"></span><b>Elige o arrastra el Excel</b><span class="muted" id="niArchivoN">Ningún archivo elegido</span></label>
      <p class="muted nb-ayuda">Una fila por negocio. La primera fila lleva los títulos: <b>Nombre</b>, Tipo, Zona, Ciudad, Dirección, Teléfono, Correo, Web, Instagram, Contacto, Notas. Si viene de ManyChat con una columna <b>Respuesta</b>, esos negocios pasan a Prospectos. Los repetidos (mismo teléfono, correo o nombre y zona) no se duplican: se completan.</p>
      <div class="grid2">
        <label class="field"><span>Ciudad (si el Excel no la trae)</span><input class="input" id="niCiudad" maxlength="80" placeholder="Benalmádena" autocomplete="off"></label>
        <label class="field"><span>País de los teléfonos</span><select class="select" id="niPais"><option value="ES">España (+34)</option><option value="CO">Colombia (+57)</option><option value="OT">Otro (con indicativo)</option></select></label>
      </div>
      <p class="nb-ok-box" id="niResultado" hidden></p>
      <div class="login-err" id="niError" role="alert"></div>
    </div>
    <div class="sheet-f"><button type="button" class="btn" data-cerrar>Cerrar</button><button type="submit" class="btn btn-ink" id="niGuardar">Importar</button></div>
  </form>
</div>

<div class="modal" id="mNbCampana" hidden role="dialog" aria-modal="true" aria-labelledby="mNbCampanaT">
  <form class="sheet" id="fNbCampana" novalidate>
    <div class="sheet-h"><h2 id="mNbCampanaT">Enviar campaña</h2><button type="button" class="btn btn-ghost btn-icon btn-sm" data-cerrar aria-label="Cerrar"><span data-ic="x"></span></button></div>
    <div class="sheet-b">
      <div class="grid2">
        <label class="field"><span>Nombre de la campaña</span><input class="input" id="ncNombre" maxlength="120" autocomplete="off"></label>
        <label class="field"><span>Canal</span><select class="select" id="ncCanal"><option value="whatsapp">WhatsApp</option><option value="correo">Correo</option></select></label>
        <label class="field full"><span>Cómo se envía</span><select class="select" id="ncVia"></select></label>
        <label class="field full"><span>Plantilla</span><select class="select" id="ncPlantilla"></select></label>
      </div>
      <label class="field" id="ncAsuntoW"><span>Asunto</span><input class="input" id="ncAsunto" maxlength="200" autocomplete="off"></label>
      <label class="field"><span>Mensaje</span><textarea class="textarea" id="ncTexto" maxlength="4000" rows="6"></textarea></label>
      <p class="muted nb-ayuda">Se cambian solos por cada negocio: <code id="ncVars"></code></p>
      <div class="nb-previa" id="ncPrevia"></div>
      <p class="mm-aviso" id="ncInfo"></p>
      <div class="login-err" id="ncError" role="alert"></div>
    </div>
    <div class="sheet-f"><button type="button" class="btn" data-cerrar>Cancelar</button><button type="submit" class="btn btn-ink" id="ncGuardar">Crear campaña</button></div>
  </form>
</div>

<div class="modal" id="mNbNegocio" hidden role="dialog" aria-modal="true" aria-labelledby="mNbNegocioT">
  <form class="sheet" id="fNbNegocio" novalidate>
    <div class="sheet-h"><h2 id="mNbNegocioT">Negocio</h2><button type="button" class="btn btn-ghost btn-icon btn-sm" data-cerrar aria-label="Cerrar"><span data-ic="x"></span></button></div>
    <div class="sheet-b">
      <div class="row" id="nnAcciones"></div>
      <label class="field"><span>Nombre del negocio</span><input class="input" id="nn_nombre" maxlength="160" placeholder="Bar Las Palmeras" autocomplete="off"></label>
      <div class="grid2">
        <label class="field"><span>Tipo de negocio</span><input class="input" id="nn_tipo" maxlength="80" placeholder="Restaurante" autocomplete="off"></label>
        <label class="field"><span>Zona</span><input class="input" id="nn_zona" maxlength="80" placeholder="Arroyo de la Miel" autocomplete="off"></label>
        <label class="field"><span>Ciudad</span><input class="input" id="nn_ciudad" maxlength="80" placeholder="Benalmádena" autocomplete="off"></label>
        <label class="field"><span>País</span><select class="select" id="nn_pais"><option value="ES">España</option><option value="CO">Colombia</option><option value="OT">Otro</option></select></label>
        <label class="field"><span>Teléfono o WhatsApp</span><input class="input" id="nn_telefono" type="tel" maxlength="40" placeholder="612 345 678" autocomplete="off"></label>
        <label class="field"><span>Correo</span><input class="input" id="nn_correo" type="email" maxlength="160" autocomplete="off"></label>
        <label class="field"><span>Persona de contacto</span><input class="input" id="nn_contacto" maxlength="120" autocomplete="off"></label>
        <label class="field"><span>Dirección</span><input class="input" id="nn_direccion" maxlength="200" autocomplete="off"></label>
        <label class="field"><span>Web</span><input class="input" id="nn_web" maxlength="200" autocomplete="off"></label>
        <label class="field"><span>Instagram</span><input class="input" id="nn_instagram" maxlength="120" placeholder="@negocio" autocomplete="off"></label>
        <label class="field"><span>Estado</span><select class="select" id="nn_estado"></select></label>
      </div>
      <label class="field"><span>Lo que respondió</span><textarea class="textarea" id="nn_respuesta" maxlength="2000" rows="2" placeholder="Si respondió a una campaña, escríbelo aquí"></textarea></label>
      <label class="field"><span>Notas</span><textarea class="textarea" id="nn_notas" maxlength="4000" rows="2"></textarea></label>
      <div id="nnHistorial" hidden></div>
      <div class="login-err" id="nnError" role="alert"></div>
    </div>
    <div class="sheet-f"><div class="estado" id="nnBorrarW"></div><button type="button" class="btn" data-cerrar>Cancelar</button><button type="submit" class="btn btn-ink" id="nnGuardar">Guardar</button></div>
  </form>
</div>

<div class="modal" id="mNbRespuesta" hidden role="dialog" aria-modal="true" aria-labelledby="mNbRespT">
  <form class="sheet sheet-sm" id="fNbRespuesta" novalidate>
    <div class="sheet-h"><h2 id="mNbRespT">Respuesta</h2><button type="button" class="btn btn-ghost btn-icon btn-sm" data-cerrar aria-label="Cerrar"><span data-ic="x"></span></button></div>
    <div class="sheet-b">
      <p class="muted" id="nrSub" style="margin:0;font-size:13px"></p>
      <label class="field"><span>¿Qué respondió?</span><textarea class="textarea" id="nrTexto" maxlength="2000" rows="3" placeholder="“Sí, cuéntenme”"></textarea></label>
      <div class="grid2">
        <label class="field"><span>Estado</span><select class="select" id="nrEstado"></select></label>
        <label class="field"><span>Respondió a</span><select class="select" id="nrCampana"></select></label>
      </div>
      <div class="login-err" id="nrError" role="alert"></div>
    </div>
    <div class="sheet-f"><button type="button" class="btn" data-cerrar>Cancelar</button><button type="submit" class="btn btn-ink" id="nrGuardar">Guardar</button></div>
  </form>
</div>

<div class="modal" id="mTarea" hidden role="dialog" aria-modal="true" aria-labelledby="mTareaT">
  <form class="sheet sheet-sm" id="fTarea" novalidate>
    <div class="sheet-h"><h2 id="mTareaT">Nueva tarea</h2><button type="button" class="btn btn-ghost btn-icon btn-sm" data-cerrar aria-label="Cerrar"><span data-ic="x"></span></button></div>
    <div class="sheet-b">
      <label class="field"><span>¿Qué hay que hacer?</span><input class="input" id="taTitulo" maxlength="200" placeholder="Fotos del equipo" autocomplete="off"></label>
      <label class="field"><span>Proyecto</span><select class="select" id="taProyecto"></select></label>
      <div class="field"><span>Encargado</span><div class="who-pick" id="taEncargado"></div></div>
      <div class="grid2">
        <label class="field"><span>Fecha límite</span><input class="input" id="taVence" type="date"></label>
        <label class="field"><span>Prioridad</span><select class="select" id="taPrio"></select></label>
        <label class="field full"><span>Columna</span><select class="select" id="taEstado"></select></label>
      </div>
      <label class="field"><span>Detalles</span><textarea class="textarea" id="taDesc" maxlength="4000" rows="3" placeholder="Opcional: enlaces, textos, qué revisar…"></textarea></label>
      <p class="muted" id="taCreada" style="margin:0;font-size:12px"></p>
      <div class="login-err" id="taError" role="alert"></div>
    </div>
    <div class="sheet-f"><div class="estado" id="taBorrarW"></div><button type="button" class="btn" data-cerrar>Cancelar</button><button type="submit" class="btn btn-ink" id="taGuardar">Guardar</button></div>
  </form>
</div>

<div class="capa-fantasma" id="capaFantasma" aria-hidden="true"></div>
<div class="toasts" id="toasts" aria-live="polite"></div>

<script src="<?php echo vt_asset('assets/js/contenido.js'); ?>"></script>
<script src="<?php echo vt_asset('assets/js/negocios.js'); ?>"></script>
<script src="<?php echo vt_asset('assets/js/tareas.js'); ?>"></script>
<script src="<?php echo vt_asset('assets/js/app.js'); ?>"></script>
</body>
</html>
