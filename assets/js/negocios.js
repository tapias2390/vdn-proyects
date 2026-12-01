'use strict';
/* =====================================================================
   Clientes › Base de datos: negocios importados de Excel, campañas por
   WhatsApp o correo, envíos y prospectos (los que respondieron).
   Habla con api.php (acciones negocios*, campana*, envio*, negocio*).
   Se registra en window.VT_MODULOS como la sección "negocios"; usa las
   utilidades globales de app.js (api, esc, ic, morph, MOV, toast…).
   ===================================================================== */
(function () {
  const ESTADOS = [
    { id: 'nuevo', nombre: 'Sin contactar', color: 'var(--st-pendiente)' },
    { id: 'contactado', nombre: 'Contactado', color: 'var(--st-progreso)' },
    { id: 'respondio', nombre: 'Respondió', color: 'var(--ok)' },
    { id: 'interesado', nombre: 'Interesado', color: 'var(--st-revision)' },
    { id: 'cliente', nombre: 'Ya cliente', color: 'var(--st-terminado)' },
    { id: 'descartado', nombre: 'Descartado', color: 'var(--danger)' },
  ];
  const EST_ENVIO = [
    { id: 'pendiente', nombre: 'Pendiente', color: 'var(--st-ajustes)' },
    { id: 'enviado', nombre: 'Enviado', color: 'var(--st-progreso)' },
    { id: 'fallo', nombre: 'Falló', color: 'var(--danger)' },
  ];
  const PROSPECTO = ['respondio', 'interesado', 'cliente'];
  const VIAS = { manual: 'uno a uno', smtp: 'correo del panel', manychat: 'ManyChat' };
  const LOTE = 200;

  const NB = {
    datos: null, cargando: false, error: '', entro: false, tab: 'negocios', limite: LOTE,
    sel: new Set(), abierto: null, resp: null, enviando: null,
    f: { q: '', zona: '', tipo: '', contacto: '', estado: '' },
    fe: { q: '', campana: '', estado: '' },
    fp: { q: '', estado: '' },
  };

  /* ---------------------------------------------------------------- datos */
  async function cargar(silencioso) {
    if (NB.cargando) return;
    NB.cargando = true; if (!silencioso) NB.error = '';
    try {
      const d = await api('negocios');
      const des = (Number(d.ahora) || Date.now()) - Date.now();
      const loc = (ms) => (ms ? Number(ms) - des : ms);
      d.negocios.forEach((n) => { n.creado = loc(n.creado); n.actualizado = loc(n.actualizado); n.respondioEn = loc(n.respondioEn); n.contactadoEn = loc(n.contactadoEn); });
      d.envios.forEach((e) => { e.creado = loc(e.creado); e.enviadoEn = loc(e.enviadoEn); });
      d.campanas.forEach((c) => { c.creado = loc(c.creado); });
      d.importaciones.forEach((i) => { i.creado = loc(i.creado); });
      d.porId = new Map(d.negocios.map((n) => [n.id, n]));
      d.campPorId = new Map(d.campanas.map((c) => [c.id, c]));
      NB.datos = d; NB.error = '';
      for (const id of [...NB.sel]) if (!d.porId.has(id)) NB.sel.delete(id);
    } catch (e) {
      if (!silencioso || !NB.datos) NB.error = mensajeError(e);
    } finally {
      NB.cargando = false;
      pintar(); pintarEnClientes();
    }
  }
  const neg = (id) => NB.datos && NB.datos.porId.get(id);
  const camp = (id) => NB.datos && NB.datos.campPorId.get(id);
  const estadoDe = (id) => ESTADOS.find((e) => e.id === id) || ESTADOS[0];
  const pill = (e) => `<span class="pill" style="--c:${e.color}"><span class="dot"></span>${esc(e.nombre)}</span>`;
  const tieneWa = (n) => soloDigitos(n.telefono).length >= 7;
  const tieneCorreo = (n) => correoValido(n.correo);
  const lugar = (n) => [n.tipo, n.zona || n.ciudad].filter(Boolean).join(' · ') || 'Sin tipo ni zona';
  const plural = (n, a, b) => `${n} ${n === 1 ? a : b}`;
  const avN = (n) => `<span class="av av-cli nb-av" aria-hidden="true">${esc(iniciales(n.nombre))}</span>`;
  function waDe(n, texto) { const num = waNumero(n.telefono, n.pais || 'ES'); return num ? `https://wa.me/${num}${texto ? '?text=' + encodeURIComponent(texto) : ''}` : ''; }
  function rel(ms) { return ms ? fmtRel(ms) : '—'; }
  function enviosDeCamp(cid) { return NB.datos.envios.filter((e) => e.campanaId === cid); }
  function respuestasDeCamp(cid) { return NB.datos.negocios.filter((n) => n.respuestaCampana === cid && n.respuesta).length; }
  function opts(lista, actual, vacio) { return (vacio != null ? `<option value="">${esc(vacio)}</option>` : '') + lista.map((x) => `<option value="${esc(x.id)}"${x.id === actual ? ' selected' : ''}>${esc(x.nombre)}</option>`).join(''); }
  function setSel(el, html) { if (el._html !== html) { el._html = html; el.innerHTML = html; } }
  function unicos(campo) {
    const m = new Map();
    for (const n of NB.datos.negocios) { const v = String(n[campo] || '').trim(); if (v) m.set(normTxt(v), m.get(normTxt(v)) || v); }
    return [...m.values()].sort((a, b) => a.localeCompare(b, 'es'));
  }

  /* ---------------------------------------------------------------- filtros */
  function negociosFiltrados() {
    const f = NB.f, q = normTxt(f.q.trim()), qd = soloDigitos(f.q);
    return NB.datos.negocios.filter((n) =>
      (!f.zona || normTxt(n.zona || n.ciudad) === normTxt(f.zona)) &&
      (!f.tipo || normTxt(n.tipo) === normTxt(f.tipo)) &&
      (!f.estado || n.estado === f.estado) &&
      (!f.contacto || (f.contacto === 'wa' ? tieneWa(n) : f.contacto === 'correo' ? tieneCorreo(n) : f.contacto === 'nuevo' ? n.estado === 'nuevo' : !tieneWa(n) && !tieneCorreo(n))) &&
      (!q || normTxt([n.nombre, n.tipo, n.zona, n.ciudad, n.direccion, n.contacto, n.correo, n.notas].join(' ')).includes(q) || (qd.length >= 4 && soloDigitos(n.telefono).includes(qd))));
  }
  function prospectos() { return NB.datos.negocios.filter((n) => PROSPECTO.includes(n.estado) || (n.respuesta && n.estado !== 'descartado')); }
  function prospectosFiltrados() {
    const f = NB.fp, q = normTxt(f.q.trim());
    return prospectos().filter((n) => (!f.estado || n.estado === f.estado) && (!q || normTxt([n.nombre, n.respuesta, n.tipo, n.zona].join(' ')).includes(q)))
      .sort((a, b) => (b.respondioEn || 0) - (a.respondioEn || 0));
  }
  function enviosFiltrados() {
    const f = NB.fe, q = normTxt(f.q.trim());
    return NB.datos.envios.filter((e) => {
      if (f.campana && e.campanaId !== f.campana) return false;
      if (f.estado && e.estado !== f.estado) return false;
      if (!q) return true;
      const n = neg(e.negocioId), c = camp(e.campanaId);
      return normTxt([n && n.nombre, c && c.nombre, e.destino].join(' ')).includes(q);
    }).sort((a, b) => {
      const pa = a.estado === 'pendiente' ? 0 : 1, pb = b.estado === 'pendiente' ? 0 : 1;
      if (pa !== pb) return pa - pb;
      return pa === 0 ? a.creado - b.creado : (b.enviadoEn || b.creado) - (a.enviadoEn || a.creado);
    });
  }

  /* ---------------------------------------------------------------- piezas de la vista */
  function kpi(k) {
    const anillo = k.pct != null ? `<svg class="kpi-ring" viewBox="0 0 36 36" aria-hidden="true"><circle class="pista" cx="18" cy="18" r="15.9155" pathLength="100"></circle><circle class="valor" cx="18" cy="18" r="15.9155" pathLength="100" stroke-dasharray="${k.pct} 100" opacity="${k.pct ? 1 : 0}"></circle></svg>` : '';
    return `<button type="button" class="kpi" style="--c:${k.color}" data-k="nbk-${k.id}" data-nb-kpi="${k.id}" aria-pressed="${!!k.activo}" title="${esc(k.titulo || '')}">
      <span class="kpi-ic">${ic(k.icono)}</span>${anillo}
      <span class="kpi-l">${esc(k.nombre)}</span>
      <span class="kpi-n">${Math.round(k.n).toLocaleString('es-CO')}</span>
      <span class="kpi-d${k.sube ? ' sube' : ''}">${k.sube ? ic('arriba') : ''}${esc(k.delta)}</span></button>`;
  }
  function kpisNegocios() {
    const ns = NB.datos.negocios, t = ns.length || 1, f = NB.f;
    const wa = ns.filter(tieneWa).length, co = ns.filter(tieneCorreo).length, nuevos = ns.filter((n) => n.estado === 'nuevo').length;
    const sin = ns.filter((n) => !tieneWa(n) && !tieneCorreo(n)).length;
    return [
      { id: 'todos', nombre: 'Negocios', icono: 'maletin', color: 'var(--st-progreso)', n: ns.length, delta: `${plural(unicos('zona').length, 'zona', 'zonas')} · ${plural(unicos('tipo').length, 'tipo', 'tipos')}`, activo: !f.contacto, titulo: 'Ver todos' },
      { id: 'wa', nombre: 'Con WhatsApp', icono: 'chat', color: 'var(--ok)', n: wa, pct: Math.round(wa / t * 100), delta: `${Math.round(wa / t * 100)} % tiene teléfono`, activo: f.contacto === 'wa', titulo: 'Solo con teléfono' },
      { id: 'correo', nombre: 'Con correo', icono: 'correo', color: 'var(--st-revision)', n: co, pct: Math.round(co / t * 100), delta: sin ? `${sin} sin teléfono ni correo` : 'Todos tienen contacto', activo: f.contacto === 'correo', titulo: 'Solo con correo' },
      { id: 'nuevo', nombre: 'Sin contactar', icono: 'enviar', color: 'var(--st-ajustes)', n: nuevos, pct: Math.round(nuevos / t * 100), delta: nuevos ? 'Aún no les escribimos' : 'Ya escribimos a todos', activo: f.contacto === 'nuevo', titulo: 'Solo los que no hemos contactado' },
    ].map(kpi).join('');
  }
  function kpisProspectos() {
    const ps = prospectos(), t = ps.length || 1, semana = Date.now() - 7 * 86400000, f = NB.fp.estado;
    const por = ps.filter((n) => n.estado === 'respondio').length, int = ps.filter((n) => n.estado === 'interesado').length, cli = ps.filter((n) => n.estado === 'cliente').length;
    const nuevos = ps.filter((n) => (n.respondioEn || 0) >= semana).length;
    return [
      { id: 'p-todos', nombre: 'Prospectos', icono: 'estrella', color: 'var(--st-progreso)', n: ps.length, delta: `${nuevos} esta semana`, sube: nuevos > 0, activo: !f, titulo: 'Ver todos los que respondieron' },
      { id: 'p-respondio', nombre: 'Por atender', icono: 'back', color: 'var(--ok)', n: por, pct: Math.round(por / t * 100), delta: 'Respondieron y nadie los gestionó', activo: f === 'respondio' },
      { id: 'p-interesado', nombre: 'Interesados', icono: 'check', color: 'var(--st-terminado)', n: int, pct: Math.round(int / t * 100), delta: 'Quieren saber más', activo: f === 'interesado' },
      { id: 'p-cliente', nombre: 'Ya clientes', icono: 'users', color: 'var(--st-revision)', n: cli, pct: Math.round(cli / t * 100), delta: 'Pasaron a Clientes', activo: f === 'cliente' },
    ].map(kpi).join('');
  }
  function kpisEnvios() {
    const es = NB.datos.envios, t = es.length || 1, f = NB.fe.estado;
    const env = es.filter((e) => e.estado === 'enviado').length, pen = es.filter((e) => e.estado === 'pendiente').length, fal = es.filter((e) => e.estado === 'fallo').length;
    const resp = NB.datos.negocios.filter((n) => n.respuestaCampana && n.respuesta).length;
    return [
      { id: 'e-todos', nombre: 'Envíos', icono: 'enviar', color: 'var(--st-progreso)', n: es.length, delta: plural(NB.datos.campanas.length, 'campaña', 'campañas'), activo: !f },
      { id: 'e-pendiente', nombre: 'Pendientes', icono: 'clock', color: 'var(--st-ajustes)', n: pen, pct: Math.round(pen / t * 100), delta: pen ? 'Falta enviarlos' : 'Nada pendiente', activo: f === 'pendiente' },
      { id: 'e-enviado', nombre: 'Enviados', icono: 'check', color: 'var(--ok)', n: env, pct: Math.round(env / t * 100), delta: `${resp} ${resp === 1 ? 'respondió' : 'respondieron'}`, activo: f === 'enviado' },
      { id: 'e-fallo', nombre: 'Fallidos', icono: 'alert', color: 'var(--danger)', n: fal, pct: Math.round(fal / t * 100), delta: fal ? 'Revisa el correo o el teléfono' : 'Ninguno', activo: f === 'fallo' },
    ].map(kpi).join('');
  }

  function filaNegocio(n) {
    const e = estadoDe(n.estado), sel = NB.sel.has(n.id), wa = waDe(n);
    const cont = [tieneWa(n) ? `<span class="nb-dato" title="${esc(n.telefono)}">${ic('telefono')}${esc(n.telefono)}</span>` : '', tieneCorreo(n) ? `<span class="nb-dato" title="${esc(n.correo)}">${ic('correo')}${esc(n.correo)}</span>` : ''].join('') || '<span class="muted">Sin contacto</span>';
    return `<article class="nb-fila nb-neg${sel ? ' sel' : ''}" data-k="nbn-${esc(n.id)}" data-nb-abrir="${esc(n.id)}" tabindex="0" aria-label="${esc(n.nombre)}" style="--c:${e.color}">
      <label class="nb-check" title="Seleccionar"><input type="checkbox" data-nb-sel="${esc(n.id)}"${sel ? ' checked' : ''} aria-label="Seleccionar ${esc(n.nombre)}"></label>
      <div class="cli-n">${avN(n)}<span><b>${esc(n.nombre)}</b><span class="sub">${esc(lugar(n))}</span></span></div>
      <div class="nb-cont">${cont}</div>
      <span class="nb-cuando">${n.contactadoEn ? esc(rel(n.contactadoEn)) : '<span class="muted">Nunca</span>'}</span>
      <span>${pill(e)}</span>
      <span class="nb-acc">${wa ? `<a class="btn btn-ghost btn-icon btn-sm" href="${esc(wa)}" target="_blank" rel="noopener" title="Abrir WhatsApp" aria-label="Abrir WhatsApp con ${esc(n.nombre)}">${ic('chat')}</a>` : ''}<button type="button" class="btn btn-ghost btn-icon btn-sm" data-nb-abrir="${esc(n.id)}" title="Editar" aria-label="Editar ${esc(n.nombre)}">${ic('lapiz')}</button></span>
    </article>`;
  }
  function filaProspecto(n) {
    const e = estadoDe(n.estado), c = camp(n.respuestaCampana);
    const origen = c ? `${c.nombre} · ${c.canal === 'correo' ? 'Correo' : 'WhatsApp'}` : n.importacionId ? 'Venía en el Excel importado' : 'Registrado a mano';
    const acc = n.estado === 'cliente' && n.clienteId
      ? `<button type="button" class="btn btn-sm" data-abrir-cliente="${esc(n.clienteId)}">${ic('users')}Ver cliente</button>`
      : `<button type="button" class="btn btn-sm" data-nb="a-cliente" data-id="${esc(n.id)}">${ic('plus')}A Clientes</button>`;
    return `<article class="nb-fila nb-pro" data-k="nbp-${esc(n.id)}" style="--c:${e.color}">
      <div class="cli-n">${avN(n)}<span><b>${esc(n.nombre)}</b><span class="sub">${esc(lugar(n))}</span></span></div>
      <div class="nb-resp"><b>${n.respuesta ? `“${esc(n.respuesta)}”` : '<span class="muted">Sin texto</span>'}</b><span class="sub">${esc(origen)}</span></div>
      <span class="nb-cuando">${esc(rel(n.respondioEn))}</span>
      <span>${pill(e)}</span>
      <span class="nb-acc"><button type="button" class="btn btn-ghost btn-icon btn-sm" data-nb="respuesta" data-id="${esc(n.id)}" title="Registrar respuesta o cambiar estado" aria-label="Respuesta de ${esc(n.nombre)}">${ic('chat')}</button>${acc}</span>
    </article>`;
  }
  function filaEnvio(e) {
    const n = neg(e.negocioId), c = camp(e.campanaId), est = EST_ENVIO.find((x) => x.id === e.estado) || EST_ENVIO[0];
    if (!n) return '';
    const abrir = e.canal === 'whatsapp'
      ? (waDe(n) ? `<a class="btn btn-sm" href="${esc(waDe(n, e.mensaje))}" target="_blank" rel="noopener" data-nb-abrio="${esc(e.id)}">${ic('chat')}WhatsApp</a>` : '')
      : `<a class="btn btn-sm" href="${esc(enlaceMailto(e.destino, c ? c.asunto : '', e.mensaje))}" data-nb-abrio="${esc(e.id)}">${ic('correo')}Correo</a>`;
    const marcar = e.estado === 'pendiente'
      ? `<button type="button" class="btn btn-ghost btn-icon btn-sm" data-nb="envio-marcar" data-id="${esc(e.id)}" data-estado="enviado" title="Marcar como enviado" aria-label="Marcar como enviado">${ic('check')}</button>`
      : `<button type="button" class="btn btn-ghost btn-icon btn-sm" data-nb="envio-marcar" data-id="${esc(e.id)}" data-estado="pendiente" title="Volver a pendiente" aria-label="Volver a pendiente">${ic('restaurar')}</button>`;
    return `<article class="nb-fila nb-env" data-k="nbe-${esc(e.id)}" style="--c:${est.color}">
      <div class="cli-n">${avN(n)}<span><b>${esc(n.nombre)}</b><span class="sub">${esc(e.destino)}</span></span></div>
      <div class="nb-resp"><b>${esc(c ? c.nombre : 'Campaña borrada')}</b><span class="sub" title="${esc(e.mensaje)}">${esc(String(e.mensaje || '').slice(0, 80))}${String(e.mensaje || '').length > 80 ? '…' : ''}</span></div>
      <span class="nb-cuando">${e.enviadoEn ? esc(rel(e.enviadoEn)) : '—'}</span>
      <span>${pill(est)}${e.error ? `<span class="sub nb-err" title="${esc(e.error)}">${esc(e.error.slice(0, 40))}</span>` : ''}</span>
      <span class="nb-acc">${marcar}<button type="button" class="btn btn-ghost btn-icon btn-sm" data-nb="respuesta" data-id="${esc(n.id)}" data-camp="${esc(e.campanaId)}" title="Registrar respuesta" aria-label="Registrar respuesta">${ic('back')}</button>${abrir}</span>
    </article>`;
  }

  function cab(cols, cls) { return `<div class="nb-fila nb-cab ${cls}" data-k="nbcab-${cls}" aria-hidden="true">${cols.map((c) => `<span>${c}</span>`).join('')}</div>`; }
  function vacio(k, icono, color, titulo, texto, boton) { return `<div class="empty-big" data-k="${k}"><span class="sq" style="--c:${color}">${ic(icono)}</span><h3>${esc(titulo)}</h3><p>${texto}</p>${boton || ''}</div>`; }

  function vistaNegocios() {
    if (!NB.datos.negocios.length) return vacio('nb-vacio', 'maletin', 'var(--st-progreso)', 'Aún no hay negocios', 'Importa tu Excel con los negocios: una fila por negocio y títulos como <b>Nombre, Tipo, Zona, Ciudad, Teléfono, Correo</b>. Si viene de ManyChat con una columna <b>Respuesta</b>, los que respondieron pasan directo a Prospectos.', `<div class="row" style="justify-content:center"><button type="button" class="btn btn-ink" data-nb="importar">${ic('upload')}Importar Excel</button><button type="button" class="btn" data-nb="nuevo">${ic('plus')}Agregar a mano</button></div>`);
    const lista = negociosFiltrados(), ver = lista.slice(0, NB.limite);
    const todosSel = lista.length > 0 && lista.every((n) => NB.sel.has(n.id));
    const barra = NB.sel.size ? `<div class="nb-barra" data-k="nb-barra"><b>${plural(NB.sel.size, 'negocio seleccionado', 'negocios seleccionados')}</b>
      <span class="row"><button type="button" class="btn btn-sm btn-ink" data-nb="campana">${ic('enviar')}Enviar campaña</button><button type="button" class="btn btn-sm" data-nb="descartar">${ic('blocked')}Descartar</button>${S.esAdmin ? `<button type="button" class="btn btn-sm btn-danger" data-nb="borrar-sel">${ic('trash')}Eliminar</button>` : ''}<button type="button" class="btn btn-sm btn-ghost" data-nb="limpiar-sel">Quitar selección</button></span></div>` : '';
    const linea = `<div class="nb-linea" data-k="nb-linea"><span><b>${lista.length}</b> ${lista.length === 1 ? 'negocio' : 'negocios'}${lista.length !== NB.datos.negocios.length ? ` de ${NB.datos.negocios.length}` : ''}</span>
      <span class="row">${lista.length ? `<button type="button" class="btn btn-sm btn-ghost" data-nb="sel-todos">${todosSel ? 'Quitar todos' : `Seleccionar ${lista.length === 1 ? 'este' : `los ${lista.length}`}`}</button>` : ''}<button type="button" class="btn btn-sm btn-ghost" data-nb="nuevo">${ic('plus')}Negocio</button><button type="button" class="btn btn-sm btn-ghost" data-nb="csv-negocios">${ic('descargar')}CSV</button></span></div>`;
    if (!lista.length) return barra + linea + '<p class="empty-small" data-k="nb-nada">Ningún negocio coincide con el filtro.</p>';
    return barra + linea + `<div class="cli-lista nb-lista" data-k="nb-lista">${cab([`<input type="checkbox" data-nb="sel-todos-check"${todosSel ? ' checked' : ''} aria-label="Seleccionar todos">`, 'Negocio', 'Contacto', 'Contactado', 'Estado', ''], 'nb-neg')}${ver.map(filaNegocio).join('')}</div>` +
      (lista.length > ver.length ? `<div class="nb-mas" data-k="nb-mas"><button type="button" class="btn btn-sm" data-nb="mas">Ver ${Math.min(LOTE, lista.length - ver.length)} más (quedan ${lista.length - ver.length})</button></div>` : '');
  }
  function vistaProspectos() {
    const todos = prospectos();
    if (!todos.length) return vacio('nbp-vacio', 'estrella', 'var(--st-progreso)', 'Aún no hay prospectos', 'Aquí llegan los negocios que respondieron a una campaña. Registra la respuesta desde <b>Envíos</b>, o importa el Excel de ManyChat con la columna <b>Respuesta</b>.', '');
    const lista = prospectosFiltrados();
    const linea = `<div class="nb-linea" data-k="nbp-linea"><span><b>${lista.length}</b> ${lista.length === 1 ? 'prospecto' : 'prospectos'}</span><span class="row"><button type="button" class="btn btn-sm btn-ghost" data-nb="csv-prospectos">${ic('descargar')}CSV</button></span></div>`;
    if (!lista.length) return linea + '<p class="empty-small" data-k="nbp-nada">Ningún prospecto coincide con el filtro.</p>';
    return linea + `<div class="cli-lista nb-lista" data-k="nbp-lista">${cab(['Negocio', 'Respuesta', 'Cuándo', 'Estado', ''], 'nb-pro')}${lista.map(filaProspecto).join('')}</div>`;
  }
  function vistaEnvios() {
    if (!NB.datos.campanas.length) return vacio('nbe-vacio', 'enviar', 'var(--st-progreso)', 'Aún no hay envíos', 'En <b>Negocios</b>, marca los que quieras (o filtra y pulsa <b>Seleccionar</b>) y luego <b>Enviar campaña</b>. Puedes enviarla por WhatsApp uno a uno, por el correo del panel o descargar la lista para ManyChat.', `<button type="button" class="btn btn-ink" data-nb="tab" data-tab="negocios">${ic('maletin')}Ir a Negocios</button>`);
    const c = camp(NB.fe.campana);
    let panel = '';
    if (c) {
      const es = enviosDeCamp(c.id), pen = es.filter((e) => e.estado === 'pendiente').length, env = es.filter((e) => e.estado === 'enviado').length;
      const btns = [];
      if (pen && c.canal === 'whatsapp' && c.via !== 'manychat') btns.push(`<button type="button" class="btn btn-sm btn-ink" data-nb="siguiente" data-id="${esc(c.id)}">${ic('chat')}Enviar el siguiente por WhatsApp</button>`);
      if (pen && c.canal === 'correo' && c.via === 'smtp') btns.push(`<button type="button" class="btn btn-sm btn-ink" data-nb="enviar-correos" data-id="${esc(c.id)}"${NB.enviando ? ' disabled' : ''}>${ic('enviar')}${NB.enviando === c.id ? 'Enviando…' : `Enviar ${plural(pen, 'correo', 'correos')}`}</button>`);
      if (pen && c.canal === 'correo' && c.via === 'manual') btns.push(`<button type="button" class="btn btn-sm btn-ink" data-nb="siguiente" data-id="${esc(c.id)}">${ic('correo')}Abrir el siguiente correo</button>`);
      btns.push(`<button type="button" class="btn btn-sm" data-nb="csv-campana" data-id="${esc(c.id)}">${ic('descargar')}${c.via === 'manychat' ? 'Lista para ManyChat' : 'CSV'}</button>`);
      if (pen) btns.push(`<button type="button" class="btn btn-sm" data-nb="marcar-todos" data-id="${esc(c.id)}">${ic('check')}Marcar ${pen === 1 ? 'el pendiente' : `los ${pen} pendientes`} como enviados</button>`);
      btns.push(`<button type="button" class="btn btn-sm btn-ghost btn-danger" data-nb="borrar-campana" data-id="${esc(c.id)}">${ic('trash')}Borrar campaña</button>`);
      panel = `<div class="nb-camp-panel" data-k="nbe-panel-${esc(c.id)}"><div><b>${esc(c.nombre)}</b><span class="sub">${c.canal === 'correo' ? 'Correo' : 'WhatsApp'} · ${esc(VIAS[c.via] || c.via)} · ${env} de ${es.length} enviados · ${plural(respuestasDeCamp(c.id), 'respuesta', 'respuestas')}</span>${c.asunto ? `<span class="sub">Asunto: ${esc(c.asunto)}</span>` : ''}</div><div class="row">${btns.join('')}</div></div>`;
    }
    const lista = enviosFiltrados();
    const linea = `<div class="nb-linea" data-k="nbe-linea"><span><b>${lista.length}</b> ${lista.length === 1 ? 'envío' : 'envíos'}</span></div>`;
    if (!lista.length) return panel + linea + '<p class="empty-small" data-k="nbe-nada">Ningún envío coincide con el filtro.</p>';
    return panel + linea + `<div class="cli-lista nb-lista" data-k="nbe-lista">${cab(['Negocio', 'Campaña y mensaje', 'Enviado', 'Estado', ''], 'nb-env')}${lista.slice(0, 500).map(filaEnvio).join('')}</div>`;
  }

  function lateral() {
    if (!NB.datos) return '<div class="sec-skel" data-k="nbl-ph"></div>';
    const cs = NB.datos.campanas;
    const conPend = cs.filter((c) => enviosDeCamp(c.id).some((e) => e.estado === 'pendiente')).length;
    const liCamp = (c) => {
      const es = enviosDeCamp(c.id), env = es.filter((e) => e.estado === 'enviado').length, r = respuestasDeCamp(c.id), pct = es.length ? Math.round(env / es.length * 100) : 0;
      const color = c.canal === 'correo' ? 'var(--st-revision)' : 'var(--ok)';
      return `<li data-k="nbc-${esc(c.id)}" data-nb="ver-campana" data-id="${esc(c.id)}"><span class="sq" style="--c:${color}">${ic(c.canal === 'correo' ? 'correo' : 'chat')}</span><span class="tx"><b>${esc(c.nombre)}</b><br><span class="sub">${env} de ${es.length} por ${c.canal === 'correo' ? 'correo' : 'WhatsApp'}${c.via === 'manychat' ? ' (ManyChat)' : ''}${r ? ` · <b class="nb-ok">${r} ${r === 1 ? 'respondió' : 'respondieron'}</b>` : ''} · ${esc(rel(c.creado))}</span><span class="nb-prog" style="--c:${color}"><i style="width:${pct}%"></i></span></span><span class="r">${pct === 100 ? `<span class="nb-ok">${ic('check')}</span>` : `${pct} %`}</span></li>`;
    };
    const liImp = (i) => `<li data-k="nbi-${esc(i.id)}" class="nb-imp"><span class="sq" style="--c:var(--st-terminado)">${ic('file')}</span><span class="tx"><b>${esc(i.archivo)}</b><br><span class="sub">${plural(i.nuevos, 'negocio nuevo', 'negocios nuevos')}${i.actualizados ? ` · ${i.actualizados} actualizados` : ''}${i.ciudad ? ` · ${esc(i.ciudad)}` : ''} · ${esc(rel(i.creado))}${i.creadoPor ? ` · ${esc(nombre(i.creadoPor))}` : ''}</span></span>${S.esAdmin ? `<button type="button" class="btn btn-ghost btn-icon btn-sm" data-nb="borrar-imp" data-id="${esc(i.id)}" title="Borrar la importación y sus negocios" aria-label="Borrar importación ${esc(i.archivo)}">${ic('trash')}</button>` : '<span></span>'}</li>`;
    return `<section class="sec" data-k="nbl-camp"><h2><span class="sq" style="--c:var(--ok)">${ic('enviar')}</span>Campañas<span class="badge" title="Campañas con envíos pendientes">${conPend}</span></h2>
        <ul class="plist nb-plist">${cs.map(liCamp).join('') || '<li class="vacio" data-k="nbc-0">Selecciona negocios y pulsa <b>Enviar campaña</b>.</li>'}</ul></section>
      <section class="sec" data-k="nbl-imp"><h2><span class="sq" style="--c:var(--st-terminado)">${ic('file')}</span>Importaciones</h2>
        <ul class="plist nb-plist">${NB.datos.importaciones.map(liImp).join('') || '<li class="vacio" data-k="nbi-0">Aún no se ha importado ningún Excel.</li>'}</ul></section>`;
  }

  function resumen() {
    if (NB.error) return esc(NB.error);
    if (!NB.datos) return 'Cargando la base de datos…';
    const ns = NB.datos.negocios;
    if (!ns.length) return 'Importa el Excel con los negocios para filtrarlos y enviarles una campaña por WhatsApp o correo.';
    const ciudades = unicos('ciudad');
    return `<b>${ns.length.toLocaleString('es-CO')}</b> ${ns.length === 1 ? 'negocio' : 'negocios'}${ciudades.length === 1 ? ` de ${esc(ciudades[0])}` : ciudades.length > 1 ? ` en ${ciudades.length} ciudades` : ''}. Filtra por zona, tipo de negocio y contacto, y envía una campaña por WhatsApp o correo.`;
  }

  function pintarToolbar() {
    const t = NB.tab;
    $$('#nbToolbar [data-solo]').forEach((el) => { el.hidden = el.dataset.solo !== t; });
    const b = $('#nbBuscar'), ph = t === 'negocios' ? 'Buscar por nombre, tipo, zona, teléfono o correo' : t === 'envios' ? 'Buscar negocio o campaña' : 'Buscar prospecto o lo que respondió';
    if (b.placeholder !== ph) { b.placeholder = ph; b.setAttribute('aria-label', ph); }
    const val = t === 'negocios' ? NB.f.q : t === 'envios' ? NB.fe.q : NB.fp.q;
    if (document.activeElement !== b && b.value !== val) b.value = val;
    if (!NB.datos) return;
    setSel($('#nbZona'), opts(unicos('zona').concat(unicos('ciudad').filter((c) => !unicos('zona').some((z) => normTxt(z) === normTxt(c)))).map((z) => ({ id: z, nombre: z })), NB.f.zona, 'Todas las zonas'));
    setSel($('#nbTipo'), opts(unicos('tipo').map((z) => ({ id: z, nombre: z })), NB.f.tipo, 'Todos los tipos'));
    setSel($('#nbContacto'), opts([{ id: 'wa', nombre: 'Con WhatsApp' }, { id: 'correo', nombre: 'Con correo' }, { id: 'nuevo', nombre: 'Sin contactar' }, { id: 'sin', nombre: 'Sin teléfono ni correo' }], NB.f.contacto, 'Cualquier contacto'));
    setSel($('#nbEstado'), opts(ESTADOS, NB.f.estado, 'Todos los estados'));
    setSel($('#nbCampana'), opts(NB.datos.campanas.map((c) => ({ id: c.id, nombre: c.nombre })), NB.fe.campana, 'Todas las campañas'));
    setSel($('#nbEstadoEnv'), opts(EST_ENVIO, NB.fe.estado, 'Todos los envíos'));
    const ps = prospectos();
    setSel($('#nbEstadoPro'), `<option value="">Todos los estados (${ps.length})</option>` + ESTADOS.filter((e) => PROSPECTO.includes(e.id) || e.id === 'descartado').map((e) => `<option value="${e.id}"${e.id === NB.fp.estado ? ' selected' : ''}>${esc(e.nombre)} (${ps.filter((n) => n.estado === e.id).length})</option>`).join(''));
  }

  function pintarTabs() {
    const n = NB.datos;
    $$('#nbTabs [data-tab]').forEach((b) => b.setAttribute('aria-pressed', String(b.dataset.tab === NB.tab)));
    const pros = n ? prospectos().length : 0, pen = n ? n.envios.filter((e) => e.estado === 'pendiente').length : 0;
    const a = $('#nbTabProN'); a.hidden = !pros; a.textContent = pros;
    const b = $('#nbTabEnvN'); b.hidden = !pen; b.textContent = pen; b.title = pen ? `${pen} pendientes de enviar` : '';
    const c = $('#nbTabNegN'); c.hidden = !n || !n.negocios.length; c.textContent = n ? n.negocios.length : '';
  }

  /* El contador «Base de datos N» también se ve en la pestaña de Mis clientes. */
  function pintarEnClientes() {
    const n = NB.datos ? NB.datos.negocios.length : 0;
    $$('[data-nb-total]').forEach((el) => { el.hidden = !n; el.textContent = n ? String(n) : ''; });
  }
  function enClientes() { if (!NB.datos && !NB.cargando && !NB.error && S.yo && !S.sinDb) cargar(true); pintarEnClientes(); }

  function pintar() {
    const main = $('#negocios'); if (!main || main.hidden) return;
    if (!NB.datos && !NB.cargando && !NB.error) cargar();
    const s = $('#nbS'), txt = resumen();
    if (s._html !== txt) { s._html = txt; s.innerHTML = txt; }
    pintarTabs(); pintarToolbar(); pintarEnClientes();
    const anima = NB.entro && typeof seccionVisible === 'function' && seccionVisible('negocios');
    const k = !NB.datos ? [0, 1, 2, 3].map((i) => `<div class="kpi-skel" data-k="nbkpi-ph-${i}" aria-hidden="true"></div>`).join('') : NB.tab === 'negocios' ? kpisNegocios() : NB.tab === 'envios' ? kpisEnvios() : kpisProspectos();
    morph($('#nbKpis'), k, { animar: anima });
    const cont = $('#nbLista');
    let html;
    if (NB.error && !NB.datos) html = `<p class="empty-small" data-k="nb-error">${esc(NB.error)}</p>`;
    else if (!NB.datos) html = '<div class="skel" data-k="nb-skel"></div>';
    else html = NB.tab === 'negocios' ? vistaNegocios() : NB.tab === 'envios' ? vistaEnvios() : vistaProspectos();
    if (cont.querySelector('.skel') && NB.datos) cont.innerHTML = '';
    morph(cont, html, { animar: anima, alEntrar: (el, i) => MOV.fila(el, i * CASCADA.filas) });
    morph($('#nbLateral'), lateral(), { animar: anima });
    if (NB.abierto && !$('#mNbNegocio').hidden) pintarHistorial();
  }

  function entrada(delay) {
    NB.entro = true;
    MOV.cardIn($('#negocios .crm-head'), delay, $$('#negocios .crm-head-tx > *, #negocios .crm-head .row > *'), 0.1, CASCADA.interior);
    MOV.blurIn($('#nbTabs'), delay + 0.08);
    $$('#nbKpis .kpi').forEach((k, i) => MOV.cardIn(k, delay + 0.1 + i * CASCADA.tarjetas, ['.kpi-ic', '.kpi-l', '.kpi-n', '.kpi-d'].map((x) => k.querySelector(x)).filter(Boolean), 0.13, CASCADA.interior));
    MOV.blurIn($('#nbToolbar'), delay + 0.3);
    $$('#nbLista > *').slice(0, 10).forEach((el, i) => MOV.fila(el, delay + 0.36 + i * CASCADA.filas));
    MOV.gelatina($('#nbLateral'), delay);
  }

  /* ---------------------------------------------------------------- CSV */
  function descargarCsv(nombreArchivo, filas) {
    const csv = '﻿' + filas.map((f) => f.map((v) => { const s = String(v == null ? '' : v); return /[";\n\r]/.test(s) ? `"${s.replace(/"/g, '""')}"` : s; }).join(';')).join('\r\n');
    const a = document.createElement('a');
    a.href = URL.createObjectURL(new Blob([csv], { type: 'text/csv;charset=utf-8' }));
    a.download = nombreArchivo; document.body.appendChild(a); a.click();
    setTimeout(() => { URL.revokeObjectURL(a.href); a.remove(); }, 500);
  }
  const fechaCsv = (ms) => (ms ? new Date(ms).toLocaleString('es-ES') : '');

  /* ---------------------------------------------------------------- importar */
  function abrirImportar() {
    $('#fNbImportar').reset();
    $('#niError').textContent = ''; $('#niResultado').hidden = true; $('#niResultado').innerHTML = '';
    const ciudades = NB.datos ? unicos('ciudad') : [];
    $('#niCiudad').value = ciudades.length === 1 ? ciudades[0] : '';
    $('#niArchivoN').textContent = 'Ningún archivo elegido';
    $('#niGuardar').disabled = false; $('#niGuardar').textContent = 'Importar';
    abrirModal('#mNbImportar');
  }
  async function importar(e) {
    e.preventDefault();
    const f = $('#niArchivo').files[0];
    if (!f) { $('#niError').textContent = 'Elige el archivo de Excel (.xlsx) o .csv.'; return; }
    if (f.size > 15 * 1048576) { $('#niError').textContent = 'El archivo supera 15 MB.'; return; }
    const b = $('#niGuardar'); b.disabled = true; b.textContent = 'Importando…'; $('#niError').textContent = '';
    try {
      const r = await api('negociosImportar', { query: { nombre: f.name, ciudad: $('#niCiudad').value.trim(), pais: $('#niPais').value }, cuerpo: f });
      const s = r.resumen, cols = Object.entries(r.columnas).map(([k, v]) => `<code>${esc(v)}</code> → ${esc(k)}`).join(', ');
      $('#niResultado').innerHTML = `<b>Listo: ${plural(s.nuevos, 'negocio nuevo', 'negocios nuevos')}</b>${s.actualizados ? `, ${s.actualizados} actualizados` : ''}${s.omitidos ? ` y ${s.omitidos} omitidos (repetidos o sin nombre)` : ''} de ${plural(s.filas, 'fila', 'filas')}.<br><span class="muted">Columnas leídas: ${cols}</span>`;
      $('#niResultado').hidden = false;
      b.textContent = 'Importar otro'; b.disabled = false;
      $('#niArchivo').value = ''; $('#niArchivoN').textContent = 'Ningún archivo elegido';
      toast(`Se importaron ${plural(s.nuevos, 'negocio', 'negocios')}${s.actualizados ? ` y se actualizaron ${s.actualizados}` : ''}.`);
      NB.tab = 'negocios';
      await cargar();
    } catch (err) { $('#niError').textContent = mensajeError(err); b.disabled = false; b.textContent = 'Importar'; }
  }

  /* ---------------------------------------------------------------- campaña */
  const VARS = '{negocio} {nombre} {zona} {tipo} {yo}';
  function plantillasDe(canal) { return (typeof todasPlantillas === 'function' ? todasPlantillas() : []).filter((p) => p.canal === 'ambos' || p.canal === canal); }
  function destinatarios(canal) { return [...NB.sel].map(neg).filter((n) => n && n.estado !== 'descartado' && (canal === 'correo' ? tieneCorreo(n) : tieneWa(n))); }
  function abrirCampana() {
    if (!NB.sel.size) { toast('Primero marca los negocios a los que quieres escribir.'); return; }
    $('#fNbCampana').reset(); $('#ncError').textContent = '';
    const hoy = new Date().toLocaleDateString('es-ES', { day: 'numeric', month: 'short' });
    const z = NB.f.zona || NB.f.tipo;
    $('#ncNombre').value = `${z ? z + ' · ' : ''}${hoy}`;
    const wa = destinatarios('whatsapp').length, co = destinatarios('correo').length;
    $('#ncCanal').value = wa >= co ? 'whatsapp' : 'correo';
    cambiarCanal(true);
    abrirModal('#mNbCampana');
    setTimeout(() => $('#ncNombre').select(), 40);
  }
  function cambiarCanal(inicial) {
    const canal = $('#ncCanal').value, activo = NB.datos && NB.datos.correoActivo;
    $('#ncVia').innerHTML = canal === 'whatsapp'
      ? '<option value="manual">Uno a uno: se abre cada chat de WhatsApp con el mensaje escrito</option><option value="manychat">Con ManyChat: descargo la lista y la subo allí</option>'
      : `<option value="smtp"${activo ? '' : ' disabled'}>Desde el correo del panel (se envían solos)${activo ? '' : ' · apagado'}</option><option value="manual">Uno a uno desde mi programa de correo</option><option value="manychat">Con ManyChat: descargo la lista y la subo allí</option>`;
    $('#ncVia').value = canal === 'correo' && activo ? 'smtp' : 'manual';
    $('#ncAsuntoW').hidden = canal !== 'correo';
    const pls = plantillasDe(canal);
    $('#ncPlantilla').innerHTML = '<option value="">Escribir mi propio mensaje</option>' + pls.map((p) => `<option value="${esc(p.id)}">${esc(p.nombre)}</option>`).join('');
    if (inicial || !$('#ncTexto').value.trim()) {
      $('#ncTexto').value = canal === 'whatsapp'
        ? 'Hola {nombre}, ¿qué tal? Soy {yo}, de VDN Value. Vimos {negocio} en {zona} y tenemos algunas ideas para conseguirles más clientes con redes y una web que venda. ¿Te cuento en 2 minutos?'
        : 'Hola {nombre},\n\nSoy {yo}, de VDN Value. Vimos {negocio} en {zona} y creemos que podemos ayudaros a conseguir más clientes con redes sociales y una web que venda.\n\n¿Os viene bien una llamada corta esta semana?\n\nUn saludo,\n{yo}';
      if (!$('#ncAsunto').value.trim()) $('#ncAsunto').value = 'Ideas para {negocio}';
    }
    previaCampana();
  }
  function rellenarNb(txt, n) {
    const c = String(n.contacto || '').trim();
    const v = { negocio: n.nombre, empresa: n.nombre, nombre: c ? c.split(/\s+/)[0] : n.nombre, zona: n.zona || n.ciudad || '', ciudad: n.ciudad || n.zona || '', tipo: String(n.tipo || '').toLowerCase(), yo: nombre(S.yo), equipo: 'VDN Value' };
    return String(txt || '').replace(/\{(negocio|empresa|nombre|zona|ciudad|tipo|yo|equipo)\}/g, (m, k) => v[k]).replace(/\n{3,}/g, '\n\n').trim();
  }
  function previaCampana() {
    const canal = $('#ncCanal').value, ds = destinatarios(canal), fuera = NB.sel.size - ds.length;
    $('#ncInfo').innerHTML = `Se creará para <b>${plural(ds.length, 'negocio', 'negocios')}</b>${fuera ? ` · ${fuera} de los elegidos no ${fuera === 1 ? 'tiene' : 'tienen'} ${canal === 'correo' ? 'correo' : 'teléfono'} o ${fuera === 1 ? 'está descartado' : 'están descartados'}` : ''}.`;
    const n = ds[0];
    $('#ncPrevia').innerHTML = n ? `<span class="muted">Así lo verá ${esc(n.nombre)}:</span>${canal === 'correo' ? `<b>${esc(rellenarNb($('#ncAsunto').value, n))}</b>` : ''}<span class="nb-burbuja">${esc(rellenarNb($('#ncTexto').value, n))}</span>` : '<span class="muted">Ninguno de los elegidos tiene ' + (canal === 'correo' ? 'correo.' : 'teléfono.') + '</span>';
  }
  async function crearCampana(e) {
    e.preventDefault();
    const canal = $('#ncCanal').value, ds = destinatarios(canal);
    if (!ds.length) { $('#ncError').textContent = canal === 'correo' ? 'Ninguno de los elegidos tiene correo.' : 'Ninguno de los elegidos tiene teléfono.'; return; }
    const b = $('#ncGuardar'); b.disabled = true; $('#ncError').textContent = '';
    try {
      const via = $('#ncVia').value;
      const r = await api('campanaCrear', { datos: { nombre: $('#ncNombre').value.trim(), canal, via, asunto: $('#ncAsunto').value.trim(), texto: $('#ncTexto').value, ids: ds.map((n) => n.id) } });
      cerrarModal('#mNbCampana');
      NB.sel.clear(); NB.tab = 'envios'; NB.fe = { q: '', campana: r.id, estado: '' };
      toast(`Campaña creada con ${plural(r.envios, 'envío', 'envíos')}.${via === 'manychat' ? ' Descarga la lista para ManyChat.' : via === 'smtp' ? ' Enviando los correos…' : ' Pulsa «Enviar el siguiente» para ir uno a uno.'}`);
      await cargar();
      if (via === 'smtp') enviarCorreos(r.id);
    } catch (err) { $('#ncError').textContent = mensajeError(err); } finally { b.disabled = false; }
  }
  async function enviarCorreos(cid) {
    if (NB.enviando) return;
    NB.enviando = cid; pintar();
    let ok = 0, fal = 0;
    try {
      for (let i = 0; i < 200; i++) {
        const r = await api('campanaEnviar', { datos: { id: cid } });
        ok += r.enviados; fal += r.fallos;
        if (!r.quedan || (!r.enviados && !r.fallos)) break;
        await cargar(true);
      }
      toast(`Se enviaron ${plural(ok, 'correo', 'correos')}${fal ? `; ${fal} fallaron (revisa la dirección)` : ''}.`);
    } catch (err) { toast(mensajeError(err)); } finally { NB.enviando = null; await cargar(true); }
  }
  /* Abre el siguiente pendiente (WhatsApp o correo) y lo marca como enviado. */
  async function siguiente(cid) {
    const c = camp(cid); if (!c) return;
    const e = enviosDeCamp(cid).filter((x) => x.estado === 'pendiente').sort((a, b) => a.creado - b.creado)[0];
    if (!e) { toast('No quedan envíos pendientes en esta campaña.'); return; }
    const n = neg(e.negocioId);
    const url = c.canal === 'whatsapp' ? waDe(n, e.mensaje) : enlaceMailto(e.destino, c.asunto, e.mensaje);
    if (!url) { toast(`${n ? n.nombre : 'Ese negocio'} no tiene un teléfono válido.`); return; }
    window.open(url, c.canal === 'whatsapp' ? '_blank' : '_self', 'noopener');
    await marcarEnvio(e.id, 'enviado', true);
  }
  async function marcarEnvio(id, estado, silencioso) {
    const e = NB.datos.envios.find((x) => x.id === id);
    if (e) { e.estado = estado; e.enviadoEn = estado === 'pendiente' ? null : Date.now(); pintar(); }
    try { await api('envioMarcar', { datos: { id, estado } }); if (!silencioso && estado === 'enviado') toast('Marcado como enviado.'); } catch (err) { toast(mensajeError(err)); }
    cargar(true);
  }

  /* ---------------------------------------------------------------- negocio (editar / nuevo) */
  const CAMPOS = ['nombre', 'tipo', 'zona', 'ciudad', 'direccion', 'telefono', 'correo', 'web', 'instagram', 'contacto', 'notas', 'respuesta'];
  function abrirNegocio(id) {
    const n = id ? neg(id) : null;
    NB.abierto = n ? n.id : null;
    $('#fNbNegocio').reset(); $('#nnError').textContent = '';
    $('#mNbNegocioT').textContent = n ? n.nombre : 'Nuevo negocio';
    for (const k of CAMPOS) $('#nn_' + k).value = n ? n[k] || '' : '';
    $('#nn_pais').value = n ? n.pais || 'ES' : 'ES';
    $('#nn_estado').innerHTML = opts(ESTADOS.filter((e) => e.id !== 'cliente' || (n && n.estado === 'cliente')), n ? n.estado : 'nuevo');
    if (!n && NB.datos) { const c = unicos('ciudad'); if (c.length === 1) $('#nn_ciudad').value = c[0]; }
    $('#nnBorrarW').innerHTML = n && S.esAdmin ? `<button type="button" class="btn btn-danger btn-sm" data-nb="borrar-uno">${ic('trash')}Eliminar</button>` : '';
    const wa = n && waDe(n);
    $('#nnAcciones').innerHTML = n ? [wa ? `<a class="btn btn-sm" href="${esc(wa)}" target="_blank" rel="noopener">${ic('chat')}WhatsApp</a>` : '', tieneCorreo(n) ? `<a class="btn btn-sm" href="${esc(enlaceMailto(n.correo, '', ''))}">${ic('correo')}Correo</a>` : '', tieneWa(n) ? `<a class="btn btn-sm" href="tel:+${esc(waNumero(n.telefono, n.pais || 'ES'))}">${ic('telefono')}Llamar</a>` : '',
      n.estado === 'cliente' && n.clienteId ? `<button type="button" class="btn btn-sm" data-abrir-cliente="${esc(n.clienteId)}">${ic('users')}Ver cliente</button>` : `<button type="button" class="btn btn-sm" data-nb="a-cliente" data-id="${esc(n.id)}">${ic('plus')}Pasar a Clientes</button>`].join('') : '';
    pintarHistorial();
    abrirModal('#mNbNegocio');
    setTimeout(() => { if (!n) $('#nn_nombre').focus(); }, 40);
  }
  function pintarHistorial() {
    const box = $('#nnHistorial'), n = NB.abierto && neg(NB.abierto);
    if (!n) { box.hidden = true; box.innerHTML = ''; return; }
    const es = NB.datos.envios.filter((e) => e.negocioId === n.id);
    box.hidden = !es.length;
    box.innerHTML = es.length ? `<h3 class="sec-t">Envíos a este negocio</h3><ul class="plist">${es.map((e) => { const c = camp(e.campanaId); return `<li data-k="nnh-${esc(e.id)}"><span class="sq" style="--c:${e.canal === 'correo' ? 'var(--st-revision)' : 'var(--ok)'}">${ic(e.canal === 'correo' ? 'correo' : 'chat')}</span><span class="tx"><b>${esc(c ? c.nombre : 'Campaña')}</b><br><span class="sub">${esc((EST_ENVIO.find((x) => x.id === e.estado) || EST_ENVIO[0]).nombre)}${e.enviadoEn ? ' · ' + esc(rel(e.enviadoEn)) : ''}</span></span><span class="r"></span></li>`; }).join('')}</ul>` : '';
  }
  async function guardarNegocio(e) {
    e.preventDefault();
    const campos = {};
    for (const k of CAMPOS) campos[k] = $('#nn_' + k).value.trim();
    campos.pais = $('#nn_pais').value; campos.estado = $('#nn_estado').value;
    if (!campos.nombre) { $('#nnError').textContent = 'Escribe el nombre del negocio.'; return; }
    if (campos.correo && !correoValido(campos.correo)) { $('#nnError').textContent = 'El correo no es válido.'; return; }
    const b = $('#nnGuardar'); b.disabled = true;
    try {
      await api('negocioGuardar', { datos: { id: NB.abierto || '', campos } });
      cerrarModal('#mNbNegocio'); toast(NB.abierto ? 'Negocio guardado.' : 'Negocio agregado.');
      await cargar(true);
    } catch (err) { $('#nnError').textContent = mensajeError(err); } finally { b.disabled = false; }
  }

  /* ---------------------------------------------------------------- respuesta */
  function abrirRespuesta(id, campId) {
    const n = neg(id); if (!n) return;
    NB.resp = { id, camp: campId || n.respuestaCampana || '' };
    $('#mNbRespT').textContent = n.nombre;
    $('#nrSub').textContent = lugar(n);
    $('#nrTexto').value = n.respuesta || '';
    $('#nrEstado').innerHTML = opts([{ id: 'respondio', nombre: 'Respondió · por atender' }, { id: 'interesado', nombre: 'Interesado · quiere saber más' }, { id: 'descartado', nombre: 'No le interesa · descartar' }], ['interesado', 'descartado'].includes(n.estado) ? n.estado : 'respondio');
    $('#nrCampana').innerHTML = opts(NB.datos.campanas.map((c) => ({ id: c.id, nombre: c.nombre })), NB.resp.camp, 'Sin campaña');
    $('#nrError').textContent = '';
    abrirModal('#mNbRespuesta');
    setTimeout(() => $('#nrTexto').focus(), 40);
  }
  async function guardarRespuesta(e) {
    e.preventDefault();
    const b = $('#nrGuardar'); b.disabled = true;
    try {
      await api('negocioRespuesta', { datos: { id: NB.resp.id, respuesta: $('#nrTexto').value.trim(), estado: $('#nrEstado').value, campanaId: $('#nrCampana').value } });
      cerrarModal('#mNbRespuesta'); toast('Respuesta guardada. Está en Prospectos.');
      await cargar(true);
    } catch (err) { $('#nrError').textContent = mensajeError(err); } finally { b.disabled = false; }
  }

  async function aCliente(id, boton) {
    const n = neg(id); if (!n) return;
    if (boton) boton.disabled = true;
    try {
      const r = await api('negocioACliente', { datos: { id } });
      toast(r.yaEstaba ? `${n.nombre} ya estaba en Clientes.` : `${n.nombre} pasó a Clientes como prospecto.`);
      if (!$('#mNbNegocio').hidden) cerrarModal('#mNbNegocio');
      await cargar(true);
      if (typeof refrescar === 'function') refrescar();
    } catch (err) { toast(mensajeError(err)); if (boton) boton.disabled = false; }
  }

  /* Confirmación en el propio botón: el primer clic pregunta, el segundo hace. */
  function confirmar(boton, texto) {
    if (boton._seguro && Date.now() - boton._seguro < 4000) return true;
    boton._seguro = Date.now(); boton._txt = boton._txt || boton.innerHTML;
    boton.innerHTML = esc(texto);
    setTimeout(() => { if (boton.isConnected && boton._txt) { boton.innerHTML = boton._txt; boton._seguro = 0; } }, 4000);
    return false;
  }

  /* ---------------------------------------------------------------- acciones */
  const ACC = {
    tab: (b) => { NB.tab = b.dataset.tab; NB.limite = LOTE; pintar(); },
    importar: () => abrirImportar(),
    nuevo: () => abrirNegocio(null),
    campana: () => abrirCampana(),
    mas: () => { NB.limite += LOTE; pintar(); },
    'limpiar-sel': () => { NB.sel.clear(); pintar(); },
    'sel-todos': () => { const l = negociosFiltrados(); const todos = l.every((n) => NB.sel.has(n.id)); l.forEach((n) => (todos ? NB.sel.delete(n.id) : NB.sel.add(n.id))); pintar(); },
    descartar: async () => { const ids = [...NB.sel]; try { await api('negociosEstado', { datos: { ids, estado: 'descartado' } }); NB.sel.clear(); toast(`${plural(ids.length, 'negocio descartado', 'negocios descartados')}.`); await cargar(true); } catch (err) { toast(mensajeError(err)); } },
    'borrar-sel': async (b) => { if (!confirmar(b, `¿Eliminar ${NB.sel.size}? Pulsa otra vez`)) return; const ids = [...NB.sel]; try { await api('negociosBorrar', { datos: { ids } }); NB.sel.clear(); toast(`Se eliminaron ${plural(ids.length, 'negocio', 'negocios')}.`); await cargar(true); } catch (err) { toast(mensajeError(err)); } },
    'borrar-uno': async (b) => { if (!confirmar(b, '¿Seguro? Pulsa otra vez')) return; try { await api('negociosBorrar', { datos: { ids: [NB.abierto] } }); cerrarModal('#mNbNegocio'); toast('Negocio eliminado.'); await cargar(true); } catch (err) { toast(mensajeError(err)); } },
    'borrar-imp': async (b) => { const i = NB.datos.importaciones.find((x) => x.id === b.dataset.id); if (!i) return; if (!confirmar(b, '¿Borrar?')) { toast(`Pulsa otra vez para borrar «${i.archivo}» y sus negocios (los que ya son clientes se quedan).`); return; } try { const r = await api('importacionBorrar', { datos: { id: i.id } }); toast(`Se borró la importación y ${plural(r.borrados, 'negocio', 'negocios')}.`); await cargar(true); } catch (err) { toast(mensajeError(err)); } },
    'ver-campana': (b) => { NB.tab = 'envios'; NB.fe = { q: '', campana: b.dataset.id, estado: '' }; pintar(); },
    siguiente: (b) => siguiente(b.dataset.id),
    'enviar-correos': (b) => enviarCorreos(b.dataset.id),
    'marcar-todos': async (b) => { try { const r = await api('campanaMarcar', { datos: { id: b.dataset.id } }); toast(`${plural(r.marcados, 'envío marcado', 'envíos marcados')} como enviados.`); await cargar(true); } catch (err) { toast(mensajeError(err)); } },
    'borrar-campana': async (b) => { if (!confirmar(b, '¿Borrar? Pulsa otra vez')) return; try { await api('campanaBorrar', { datos: { id: b.dataset.id } }); NB.fe.campana = ''; toast('Campaña borrada.'); await cargar(true); } catch (err) { toast(mensajeError(err)); } },
    'envio-marcar': (b) => marcarEnvio(b.dataset.id, b.dataset.estado),
    respuesta: (b) => abrirRespuesta(b.dataset.id, b.dataset.camp),
    'a-cliente': (b) => aCliente(b.dataset.id, b),
    'csv-negocios': () => descargarCsv('negocios.csv', [['Nombre', 'Tipo', 'Zona', 'Ciudad', 'Dirección', 'Teléfono', 'Correo', 'Web', 'Instagram', 'Contacto', 'Estado', 'Respuesta', 'Notas']].concat(negociosFiltrados().map((n) => [n.nombre, n.tipo, n.zona, n.ciudad, n.direccion, n.telefono, n.correo, n.web, n.instagram, n.contacto, estadoDe(n.estado).nombre, n.respuesta, n.notas]))),
    'csv-prospectos': () => descargarCsv('prospectos.csv', [['Nombre', 'Tipo', 'Zona', 'Teléfono', 'Correo', 'Respuesta', 'Campaña', 'Cuándo', 'Estado']].concat(prospectosFiltrados().map((n) => { const c = camp(n.respuestaCampana); return [n.nombre, n.tipo, n.zona || n.ciudad, n.telefono, n.correo, n.respuesta, c ? c.nombre : '', fechaCsv(n.respondioEn), estadoDe(n.estado).nombre]; }))),
    'csv-campana': (b) => {
      const c = camp(b.dataset.id); if (!c) return;
      const filas = enviosDeCamp(c.id).map((e) => { const n = neg(e.negocioId) || {}; return [n.nombre, c.canal === 'whatsapp' ? '+' + waNumero(n.telefono, n.pais || 'ES') : '', c.canal === 'correo' ? e.destino : n.correo, n.tipo, n.zona || n.ciudad, e.mensaje, e.estado]; });
      descargarCsv(`campana-${normTxt(c.nombre).replace(/[^a-z0-9]+/g, '-')}.csv`, [['Nombre', 'Teléfono', 'Correo', 'Tipo', 'Zona', 'Mensaje', 'Estado']].concat(filas));
      if (c.via === 'manychat') toast('Sube el CSV a ManyChat (Contactos › Importar) y, cuando lo envíes, pulsa «Marcar como enviados».');
    },
  };

  function filtrarKpi(id) {
    if (NB.tab === 'negocios') NB.f.contacto = id === 'todos' || NB.f.contacto === id ? '' : id;
    else if (NB.tab === 'prospectos') { const e = id.slice(2); NB.fp.estado = e === 'todos' || NB.fp.estado === e ? '' : e; }
    else { const e = id.slice(2); NB.fe.estado = e === 'todos' || NB.fe.estado === e ? '' : e; }
    NB.limite = LOTE; pintar();
  }

  function init() {
    $$('#negocios [data-ic], #mNbImportar [data-ic], #mNbCampana [data-ic], #mNbNegocio [data-ic], #mNbRespuesta [data-ic]').forEach((el) => { el.outerHTML = ic(el.dataset.ic); });
    document.addEventListener('click', (e) => {
      const t = e.target; if (!t.closest) return;
      if (!t.closest('#negocios, #mNbImportar, #mNbCampana, #mNbNegocio, #mNbRespuesta')) return;
      const k = t.closest('[data-nb-kpi]'); if (k) { filtrarKpi(k.dataset.nbKpi); return; }
      const ab = t.closest('[data-nb-abrio]');
      if (ab) { const env = NB.datos && NB.datos.envios.find((x) => x.id === ab.dataset.nbAbrio); if (env && env.estado === 'pendiente') marcarEnvio(env.id, 'enviado', true); return; }
      const a = t.closest('[data-nb]');
      if (a && a.dataset.nb === 'sel-todos-check') { ACC['sel-todos'](); return; }
      if (a && ACC[a.dataset.nb]) { if (!a.disabled) ACC[a.dataset.nb](a, e); return; }
      const s = t.closest('[data-nb-sel]');
      if (s) { if (s.checked) NB.sel.add(s.dataset.nbSel); else NB.sel.delete(s.dataset.nbSel); pintar(); return; }
      if (t.closest('a, button, input, select, textarea, label')) return;
      const fila = t.closest('[data-nb-abrir]');
      if (fila) abrirNegocio(fila.dataset.nbAbrir);
    });
    document.addEventListener('click', (e) => { const b = e.target.closest && e.target.closest('#negocios button[data-nb-abrir]'); if (b) abrirNegocio(b.dataset.nbAbrir); });
    document.addEventListener('keydown', (e) => {
      if ((e.key === 'Enter' || e.key === ' ') && e.target.matches && e.target.matches('article[data-nb-abrir]')) { e.preventDefault(); abrirNegocio(e.target.dataset.nbAbrir); }
      if (e.key === 'Escape') ['#mNbImportar', '#mNbCampana', '#mNbNegocio', '#mNbRespuesta'].forEach((s) => { const m = $(s); if (m && !m.hidden) cerrarModal(s); });
    });
    $('#nbBuscar').addEventListener('input', (e) => { const v = e.target.value; if (NB.tab === 'negocios') NB.f.q = v; else if (NB.tab === 'envios') NB.fe.q = v; else NB.fp.q = v; NB.limite = LOTE; pintar(); });
    const sel = (id, fn) => $(id).addEventListener('change', (e) => { fn(e.target.value); NB.limite = LOTE; pintar(); });
    sel('#nbZona', (v) => { NB.f.zona = v; }); sel('#nbTipo', (v) => { NB.f.tipo = v; }); sel('#nbContacto', (v) => { NB.f.contacto = v; }); sel('#nbEstado', (v) => { NB.f.estado = v; });
    sel('#nbCampana', (v) => { NB.fe.campana = v; }); sel('#nbEstadoEnv', (v) => { NB.fe.estado = v; }); sel('#nbEstadoPro', (v) => { NB.fp.estado = v; });
    $('#niArchivo').addEventListener('change', (e) => { const f = e.target.files[0]; $('#niArchivoN').textContent = f ? `${f.name} · ${fmtBytes(f.size)}` : 'Ningún archivo elegido'; $('#niError').textContent = ''; });
    const zona = $('#niZona');
    ['dragover', 'dragenter'].forEach((ev) => zona.addEventListener(ev, (e) => { e.preventDefault(); zona.classList.add('over'); }));
    ['dragleave', 'drop'].forEach((ev) => zona.addEventListener(ev, () => zona.classList.remove('over')));
    zona.addEventListener('drop', (e) => { e.preventDefault(); const f = e.dataTransfer.files[0]; if (f) { const dt = new DataTransfer(); dt.items.add(f); $('#niArchivo').files = dt.files; $('#niArchivo').dispatchEvent(new Event('change')); } });
    $('#fNbImportar').addEventListener('submit', importar);
    $('#fNbCampana').addEventListener('submit', crearCampana);
    $('#fNbNegocio').addEventListener('submit', guardarNegocio);
    $('#fNbRespuesta').addEventListener('submit', guardarRespuesta);
    $('#ncCanal').addEventListener('change', () => cambiarCanal(false));
    $('#ncPlantilla').addEventListener('change', (e) => { const p = plantillasDe($('#ncCanal').value).find((x) => x.id === e.target.value); if (p) { $('#ncTexto').value = p.texto; if (p.asunto) $('#ncAsunto').value = p.asunto; } previaCampana(); });
    ['#ncTexto', '#ncAsunto'].forEach((s) => $(s).addEventListener('input', previaCampana));
    $('#ncVars').textContent = VARS;
    ['#mNbImportar', '#mNbCampana', '#mNbNegocio', '#mNbRespuesta'].forEach((s) => { const m = $(s); m.addEventListener('click', (e) => { if (e.target === m || e.target.closest('[data-cerrar]')) cerrarModal(s); }); });
    // Mientras la sección está abierta, se pone al día sola (otro miembro pudo importar o registrar respuestas).
    setInterval(() => { if (typeof seccionVisible === 'function' && seccionVisible('negocios') && !document.hidden && $$('.modal').every((m) => m.hidden)) cargar(true); }, 30000);
  }

  window.VT_MODULOS = window.VT_MODULOS || {};
  window.VT_MODULOS.negocios = {
    main: '#negocios',
    partes: () => [$('#negocios .crm-head'), $('#nbTabs'), $('#nbKpis'), $('#nbToolbar'), $('#nbLista'), $('#nbLateral')],
    pintar,
    entrada,
    init,
    enClientes,
  };
})();
