'use strict';
/* =====================================================================
   Tareas de los proyectos: vista «Tareas» del tablero (Por hacer → En curso →
   En revisión → Hecha), «Tareas abiertas» en el lateral, el resumen del saludo,
   el aviso en la barra y la pestaña Tareas del detalle de cada proyecto.
   app.js llama a window.VT_TAREAS; aquí se usan sus utilidades globales
   (S, api, esc, ic, av, morph, toast, abrirModal…) cuando ya existen.
   ===================================================================== */
(function () {
  const COLS = [
    { id: 'pendiente', nombre: 'Por hacer', st: 'pendiente' },
    { id: 'curso', nombre: 'En curso', st: 'progreso' },
    { id: 'revision', nombre: 'En revisión', st: 'revision' },
    { id: 'hecha', nombre: 'Hecha', st: 'terminado' },
  ];
  const COL = Object.fromEntries(COLS.map((c) => [c.id, c]));
  const TA = { filtro: '', abierta: null, proyecto: null };

  const todas = () => (typeof S !== 'undefined' && S.tareas) || [];
  const vivas = () => todas().filter((t) => S.proyectos.has(t.proyectoId));
  const abiertas = () => vivas().filter((t) => t.estado !== 'hecha');
  const porId = (id) => todas().find((t) => t.id === id);
  const plural = (n, a, b) => `${n} ${n === 1 ? a : b}`;
  const nombreProy = (pid) => { const p = S.proyectos.get(pid); return p ? p.nombre : 'Proyecto'; };

  function vencimiento(t) {
    if (!t.vence || t.estado === 'hecha') return null;
    const d = diasHasta(t.vence);
    if (d < 0) return { txt: `Vencida hace ${-d} ${d === -1 ? 'día' : 'días'}`, cls: 'late', n: d };
    if (d === 0) return { txt: 'Vence hoy', cls: 'late', n: d };
    if (d === 1) return { txt: 'Vence mañana', cls: 'soon', n: d };
    if (d <= 7) return { txt: `Vence en ${d} días`, cls: 'soon', n: d };
    return { txt: 'Vence ' + fmtDia(t.vence), cls: '', n: d };
  }
  const vencida = (t) => t.estado !== 'hecha' && t.vence && diasHasta(t.vence) < 0;
  const paraHoy = (t) => t.estado !== 'hecha' && t.vence && diasHasta(t.vence) === 0;
  const estaSemana = (t) => t.estado !== 'hecha' && t.vence && diasHasta(t.vence) >= 0 && diasHasta(t.vence) <= 7;
  const hechaReciente = (t) => t.estado === 'hecha' && (t.hechaEn || 0) >= Date.now() - 7 * 86400000;

  /* ---------------------------------------------------------------- datos */
  function aplicar(j) {
    S.tareas = (j.tareas || []).map((t) => Object.assign(t, { creado: aLocal(t.creado), actualizado: aLocal(t.actualizado), hechaEn: aLocal(t.hechaEn) }));
  }
  async function guardar(id, campos) {
    const r = await api('tareaGuardar', { datos: { id: id || '', campos } });
    const t = Object.assign(r.tarea, { creado: aLocal(r.tarea.creado), actualizado: aLocal(r.tarea.actualizado), hechaEn: aLocal(r.tarea.hechaEn) });
    const i = todas().findIndex((x) => x.id === t.id);
    if (i >= 0) S.tareas[i] = t; else (S.tareas = S.tareas || []).push(t);
    pintar();
    if (typeof refrescar === 'function') refrescar();
    return t;
  }
  async function mover(id, estado) {
    const t = porId(id); if (!t || t.estado === estado) return;
    const antes = t.estado;
    t.estado = estado; t.hechaEn = estado === 'hecha' ? Date.now() : null; t.orden = Date.now();
    pintar();
    try { await guardar(id, { estado }); if (estado === 'hecha') toast(`«${t.titulo}» hecha.`); }
    catch (e) { t.estado = antes; pintar(); toast(mensajeError(e)); }
  }

  /* ---------------------------------------------------------------- filtros del tablero */
  function filtradas() {
    const q = normTxt((S.filtro.q || '').trim());
    return vivas().filter((t) =>
      (!S.filtro.quien || t.encargado === S.filtro.quien) &&
      (!q || normTxt([t.titulo, t.descripcion, nombreProy(t.proyectoId)].join(' ')).includes(q)) &&
      (TA.filtro === 'vencidas' ? vencida(t) : TA.filtro === 'semana' ? estaSemana(t) : TA.filtro === 'hechas' ? t.estado === 'hecha' : TA.filtro === 'abiertas' ? t.estado !== 'hecha' : true));
  }

  /* ---------------------------------------------------------------- piezas */
  function kpi(k) {
    const anillo = k.pct != null ? `<svg class="kpi-ring" viewBox="0 0 36 36" aria-hidden="true"><circle class="pista" cx="18" cy="18" r="15.9155" pathLength="100"></circle><circle class="valor" cx="18" cy="18" r="15.9155" pathLength="100" stroke-dasharray="${k.pct} 100" data-pct="${k.pct}" opacity="${k.pct ? 1 : 0}"></circle></svg>` : '';
    return `<button type="button" class="kpi" style="--c:${k.color}" data-k="tkpi-${k.id}" data-filtro-tarea="${k.id}" aria-pressed="${TA.filtro === k.id}" title="${esc(k.titulo)}">
      <span class="kpi-ic">${ic(k.icono)}</span>${anillo}<span class="kpi-l">${esc(k.nombre)}</span>
      <span class="kpi-n" data-num="${k.n}">${k.n}</span><span class="kpi-d">${esc(k.delta)}</span></button>`;
  }
  function kpisHtml() {
    const base = vivas().filter((t) => !S.filtro.quien || t.encargado === S.filtro.quien);
    const ab = base.filter((t) => t.estado !== 'hecha'), t0 = ab.length || 1;
    const ven = ab.filter(vencida).length, sem = ab.filter(estaSemana).length, hechas = base.filter(hechaReciente).length;
    const totalHechas = base.filter((t) => t.estado === 'hecha').length;
    return [
      { id: 'abiertas', nombre: 'Abiertas', icono: 'tareas', color: 'var(--st-progreso)', n: ab.length, delta: `${totalHechas} hechas en total`, titulo: 'Ver solo las abiertas' },
      { id: 'vencidas', nombre: 'Vencidas', icono: 'alert', color: 'var(--danger)', n: ven, pct: Math.round(ven / t0 * 100), delta: ven ? 'Ya pasó su fecha límite' : 'Ninguna vencida', titulo: 'Ver solo las vencidas' },
      { id: 'semana', nombre: 'Para esta semana', icono: 'calendario', color: 'var(--st-ajustes)', n: sem, pct: Math.round(sem / t0 * 100), delta: 'Vencen en los próximos 7 días', titulo: 'Ver las que vencen esta semana' },
      { id: 'hechas', nombre: 'Hechas', icono: 'check', color: 'var(--st-terminado)', n: hechas, delta: 'En los últimos 7 días', titulo: 'Ver las hechas' },
    ].map(kpi).join('');
  }
  function tarjeta(t) {
    const v = vencimiento(t), hecha = t.estado === 'hecha';
    const prio = t.prioridad === 'alta' ? '<span class="tag prio-alta">Alta</span>' : t.prioridad === 'baja' ? '<span class="tag">Baja</span>' : '';
    return `<article class="card tarea st-${COL[t.estado].st}${v && v.n < 0 ? ' t-vencida' : ''}${hecha ? ' t-hecha' : ''}" data-k="tar-${esc(t.id)}" data-tarea="${esc(t.id)}" ${S.puedeEscribir ? 'draggable="true"' : ''} tabindex="0" aria-label="${esc(t.titulo)}">
      <div class="card-top"><h4 class="card-t">${esc(t.titulo)}</h4></div>
      <span class="card-cli t-proy" data-abrir="${esc(t.proyectoId)}" title="Abrir el proyecto">${ic('board')}<span>${esc(nombreProy(t.proyectoId))}</span></span>
      <div class="meta"><span>${av(t.encargado, 'av-sm')}${esc(t.encargado ? nombre(t.encargado) : 'Sin encargado')}</span>${hecha ? `<span class="muted">${esc(fmtRel(t.hechaEn || t.actualizado))}</span>` : ''}${v ? `<span class="tag ${v.cls}">${esc(v.txt)}</span>` : ''}${hecha ? '' : prio}</div>
    </article>`;
  }
  function orden(a, b) {
    if (a.estado === 'hecha') return (b.hechaEn || 0) - (a.hechaEn || 0);
    const va = a.vence || '9999', vb = b.vence || '9999';
    return va.localeCompare(vb) || ({ alta: 0, media: 1, baja: 2 }[a.prioridad] - { alta: 0, media: 1, baja: 2 }[b.prioridad]) || a.orden - b.orden;
  }
  function vistaHtml() {
    const lista = filtradas(), ab = lista.filter((t) => t.estado !== 'hecha'), ven = ab.filter(vencida).length;
    const linea = `<div class="t-linea" data-k="t-linea"><span><b>${ab.length}</b> ${ab.length === 1 ? 'tarea abierta' : 'tareas abiertas'}${ven ? ` · <span class="late">${ven} ${ven === 1 ? 'vencida' : 'vencidas'}</span>` : ''}</span>${S.puedeEscribir ? `<button type="button" class="btn btn-ink btn-sm" data-tarea-nueva>${ic('plus')}Nueva tarea</button>` : ''}</div>`;
    if (!S.proyectos.size) return linea + `<div class="empty-big" data-k="t-sinproy"><span class="sq" style="--c:var(--st-progreso)">${ic('tareas')}</span><h3>Primero crea un proyecto</h3><p>Las tareas van dentro de un proyecto. Pulsa «Nuevo proyecto» arriba y después agrega sus tareas.</p></div>`;
    const cols = TA.filtro === 'hechas' ? COLS.filter((c) => c.id === 'hecha') : TA.filtro && TA.filtro !== 'hechas' ? COLS.filter((c) => c.id !== 'hecha') : COLS;
    return linea + `<div class="board-scroll"><div class="board" style="--cols:${cols.length}">${cols.map((c) => {
      const items = lista.filter((t) => t.estado === c.id).sort(orden);
      return `<section class="col st-${c.st}" data-k="tcol-${c.id}" aria-label="${esc(c.nombre)}"><header class="col-h"><span class="dot"></span><h3>${esc(c.nombre)}</h3><span class="count" data-pop>${items.length}</span></header><div class="col-b" data-soltar-tarea="${c.id}">${items.map(tarjeta).join('') || `<p class="col-empty" data-k="tvacio-${c.id}">${vivas().length ? 'Nada aquí' : 'Sin tareas'}</p>`}</div></section>`;
    }).join('')}</div></div>`;
  }
  function lateralHtml() {
    const ab = abiertas(), max = Math.max(1, ...MIEMBROS.map((m) => ab.filter((t) => t.encargado === m.id).length));
    return `<section class="sec" data-k="sec-tareas"><h2><span class="sq" style="--c:var(--st-terminado)">${ic('tareas')}</span>Tareas abiertas<span class="tot">${ab.length}</span></h2><div class="week-rows">${MIEMBROS.map((m) => {
      const mias = ab.filter((t) => t.encargado === m.id), ven = mias.filter(vencida).length;
      return `<button type="button" class="week-row t-row" data-k="tsem-${m.id}" data-tarea-quien="${m.id}" title="Ver las tareas de ${esc(m.nombre)}">${av(m.id, 'av-sm')}<div class="bar" style="--m:${m.color}"><i style="width:${(mias.length / max * 100).toFixed(1)}%"></i></div><span class="v">${mias.length}${ven ? ` · <span class="late">${ven}</span>` : ''}</span></button>`;
    }).join('')}</div></section>`;
  }
  /* Frase para el saludo: «Tienes 2 tareas abiertas (1 vencida, 1 para hoy).» */
  function resumenHero() {
    if (!S.yo) return '';
    const mias = abiertas().filter((t) => t.encargado === S.yo);
    if (!mias.length) return '';
    const v = mias.filter(vencida).length, h = mias.filter(paraHoy).length;
    const extra = [v ? `<b>${v} ${v === 1 ? 'vencida' : 'vencidas'}</b>` : '', h ? `${h} para hoy` : ''].filter(Boolean).join(', ');
    return ` Tienes <b>${plural(mias.length, 'tarea abierta', 'tareas abiertas')}</b>${extra ? ` (${extra})` : ''}.`;
  }
  /* Número del aviso en «Proyectos»: mis tareas vencidas o para hoy. */
  function avisos() { return S.yo ? abiertas().filter((t) => t.encargado === S.yo && (vencida(t) || paraHoy(t))).length : 0; }

  function textoActividad(a, quien, pn) {
    const tt = `«${esc(String(a.detalle || '').slice(0, 80))}»`;
    if (a.tipo === 'tarea') return `${quien} creó la tarea ${tt} en ${pn}${a.a ? ` para ${esc(nombre(a.a))}` : ''}`;
    if (a.tipo === 'tarea_estado') return a.a === 'hecha' ? `${quien} terminó la tarea ${tt} de ${pn}` : `${quien} movió la tarea ${tt} de ${pn} a ${esc((COL[a.a] || {}).nombre || a.a)}`;
    if (a.tipo === 'tarea_asignada') return `${quien} asignó la tarea ${tt} de ${pn} a ${esc(nombre(a.a))}`;
    return null;
  }

  /* Pestaña Tareas del detalle del proyecto. */
  function detalleHtml(pid) {
    const ts = vivas().filter((t) => t.proyectoId === pid);
    const ab = ts.filter((t) => t.estado !== 'hecha').sort(orden), he = ts.filter((t) => t.estado === 'hecha').sort(orden);
    const li = (t) => { const v = vencimiento(t); return `<li class="t-li${t.estado === 'hecha' ? ' t-hecha' : ''}" data-k="dt-${esc(t.id)}" data-tarea="${esc(t.id)}"><input type="checkbox" data-tarea-check="${esc(t.id)}"${t.estado === 'hecha' ? ' checked' : ''}${S.puedeEscribir ? '' : ' disabled'} aria-label="Marcar «${esc(t.titulo)}» como hecha"><span class="tx"><b>${esc(t.titulo)}</b><br><span class="sub">${esc(COL[t.estado].nombre)} · ${esc(t.encargado ? nombre(t.encargado) : 'Sin encargado')}${v ? ` · <span class="${v.cls}">${esc(v.txt)}</span>` : ''}</span></span>${av(t.encargado, 'av-sm')}</li>`; };
    return `${S.puedeEscribir ? `<form class="t-rapida" id="fTareaRapida" novalidate><input class="input" id="trTitulo" maxlength="200" placeholder="Nueva tarea para este proyecto…" aria-label="Nueva tarea" autocomplete="off"><button type="submit" class="btn btn-ink btn-sm">${ic('plus')}Agregar</button></form>` : ''}
      <ul class="plist t-plist">${ab.map(li).join('') || '<li class="vacio">Sin tareas abiertas.</li>'}</ul>
      ${he.length ? `<h3 class="sec-t" style="margin-top:6px">Hechas<span class="n">${he.length}</span></h3><ul class="plist t-plist">${he.map(li).join('')}</ul>` : ''}`;
  }
  function pintarDetalle() {
    const panel = document.getElementById('tp-tareas'); if (!panel || !S.detalle) return;
    const n = abiertas().filter((t) => t.proyectoId === S.detalle).length;
    const nn = document.getElementById('nTareas'); if (nn) nn.textContent = n;
    if (panel.contains(document.activeElement) && document.activeElement.id === 'trTitulo') {
      const lista = panel.querySelectorAll('.t-plist'); if (lista.length) { const tmp = document.createElement('div'); tmp.innerHTML = detalleHtml(S.detalle); const nuevas = tmp.querySelectorAll('.t-plist'); lista.forEach((l, i) => { if (nuevas[i]) l.innerHTML = nuevas[i].innerHTML; }); }
      return;
    }
    const html = detalleHtml(S.detalle);
    if (panel._html !== html) { panel._html = html; panel.innerHTML = html; }
  }

  function pintar() { if (typeof pintarTodo === 'function') pintarTodo(); pintarDetalle(); }

  /* ---------------------------------------------------------------- ventana de tarea */
  function abrir(id, proyectoId) {
    const t = id ? porId(id) : null;
    TA.abierta = t ? t.id : null;
    $('#fTarea').reset(); $('#taError').textContent = '';
    $('#mTareaT').textContent = t ? 'Editar tarea' : 'Nueva tarea';
    const proys = [...S.proyectos.values()].filter((p) => p.estado !== 'terminado' || (t && t.proyectoId === p.id)).sort((a, b) => String(a.nombre).localeCompare(String(b.nombre), 'es'));
    const pidDef = t ? t.proyectoId : proyectoId || (S.detalle && S.proyectos.has(S.detalle) ? S.detalle : (proys[0] || {}).id);
    $('#taProyecto').innerHTML = proys.map((p) => `<option value="${esc(p.id)}"${p.id === pidDef ? ' selected' : ''}>${esc(p.nombre)}</option>`).join('');
    $('#taEstado').innerHTML = COLS.map((c) => `<option value="${c.id}">${esc(c.nombre)}</option>`).join('');
    $('#taPrio').innerHTML = PRIOS.map((p) => `<option value="${p.id}">${esc(p.nombre)}</option>`).join('');
    $('#taEncargado').innerHTML = `<label><input type="radio" name="taEnc" value=""${t && !t.encargado ? ' checked' : ''}><span class="av av-none av-sm" aria-hidden="true">–</span>Nadie</label>` + MIEMBROS.map((m) => `<label style="--m:${m.color}"><input type="radio" name="taEnc" value="${m.id}"${(t ? t.encargado === m.id : (S.filtro.quien || S.yo) === m.id) ? ' checked' : ''}>${av(m.id)}${esc(m.nombre)}</label>`).join('');
    $('#taTitulo').value = t ? t.titulo : '';
    $('#taDesc').value = t ? t.descripcion : '';
    $('#taEstado').value = t ? t.estado : 'pendiente';
    $('#taPrio').value = t ? t.prioridad : 'media';
    $('#taVence').value = t && t.vence ? t.vence : '';
    $('#taBorrarW').innerHTML = t ? `<button type="button" class="btn btn-danger btn-sm" data-tarea-borrar>${ic('trash')}Eliminar</button>` : '';
    $('#taCreada').textContent = t ? `Creada por ${nombre(t.creadoPor)} ${fmtRel(t.creado)}${t.estado === 'hecha' && t.hechaPor ? ` · hecha por ${nombre(t.hechaPor)}` : ''}` : '';
    $$('#fTarea input, #fTarea select, #fTarea textarea').forEach((x) => { x.disabled = !S.puedeEscribir; });
    abrirModal('#mTarea');
    setTimeout(() => { if (!t) $('#taTitulo').focus(); }, 40);
  }
  async function enviar(e) {
    e.preventDefault();
    const enc = $('#fTarea input[name="taEnc"]:checked');
    const campos = { titulo: $('#taTitulo').value.trim(), proyectoId: $('#taProyecto').value, descripcion: $('#taDesc').value.trim(), estado: $('#taEstado').value, prioridad: $('#taPrio').value, encargado: enc ? enc.value : '', vence: $('#taVence').value || '' };
    if (!campos.titulo) { $('#taError').textContent = 'Escribe qué hay que hacer.'; return; }
    if (!campos.proyectoId) { $('#taError').textContent = 'Elige el proyecto.'; return; }
    const b = $('#taGuardar'); b.disabled = true;
    try {
      const nueva = !TA.abierta, antes = TA.abierta && porId(TA.abierta);
      await guardar(TA.abierta, campos);
      cerrarModal('#mTarea');
      if (nueva) toast(campos.encargado && campos.encargado !== S.yo ? `Tarea asignada a ${nombre(campos.encargado)}.` : 'Tarea creada.');
      else if (antes && campos.encargado && antes.encargado !== campos.encargado) toast(`Tarea asignada a ${nombre(campos.encargado)}.`);
      else toast('Tarea guardada.');
    } catch (err) { $('#taError').textContent = mensajeError(err); } finally { b.disabled = false; }
  }

  /* ---------------------------------------------------------------- eventos */
  function init() {
    document.addEventListener('click', async (e) => {
      const t = e.target; if (!t.closest) return;
      const f = t.closest('[data-filtro-tarea]');
      if (f) { TA.filtro = TA.filtro === f.dataset.filtroTarea || f.dataset.filtroTarea === 'abiertas' && TA.filtro === 'abiertas' ? '' : f.dataset.filtroTarea; pintar(); return; }
      if (t.closest('[data-tarea-nueva]')) { abrir(null); return; }
      const q = t.closest('[data-tarea-quien]');
      if (q) { S.filtro.quien = S.filtro.quien === q.dataset.tareaQuien ? null : q.dataset.tareaQuien; if (S.vista !== 'tareas') { S.vista = 'tareas'; lsSet('vitrina.vista', 'tareas'); } pintar(); return; }
      if (t.closest('[data-tarea-borrar]')) {
        const b = t.closest('[data-tarea-borrar]');
        if (!b._seguro) { b._seguro = 1; b.textContent = '¿Seguro? Pulsa otra vez'; setTimeout(() => { if (b.isConnected) { b._seguro = 0; b.innerHTML = `${ic('trash')}Eliminar`; } }, 4000); return; }
        const id = TA.abierta;
        try { await api('tareaBorrar', { datos: { id } }); S.tareas = todas().filter((x) => x.id !== id); cerrarModal('#mTarea'); toast('Tarea eliminada.'); pintar(); } catch (err) { toast(mensajeError(err)); }
        return;
      }
      const chk = t.closest('[data-tarea-check]');
      if (chk) { mover(chk.dataset.tareaCheck, chk.checked ? 'hecha' : 'pendiente'); return; }
      if (t.closest('[data-abrir]')) return;
      const card = t.closest('[data-tarea]');
      if (card && !t.closest('#mTarea')) { abrir(card.dataset.tarea); return; }
      const m = $('#mTarea'); if (m && !m.hidden && (t === m || t.closest('#mTarea [data-cerrar]'))) cerrarModal('#mTarea');
    });
    document.addEventListener('keydown', (e) => {
      if ((e.key === 'Enter' || e.key === ' ') && e.target.matches && e.target.matches('article[data-tarea]')) { e.preventDefault(); abrir(e.target.dataset.tarea); }
      if (e.key === 'Escape') { const m = $('#mTarea'); if (m && !m.hidden) cerrarModal('#mTarea'); }
    });
    document.addEventListener('submit', async (e) => {
      if (e.target.id !== 'fTareaRapida') return;
      e.preventDefault();
      const inp = $('#trTitulo'), titulo = inp.value.trim(); if (!titulo || !S.detalle) return;
      inp.disabled = true;
      try { await guardar(null, { titulo, proyectoId: S.detalle, encargado: S.yo }); inp.value = ''; } catch (err) { toast(mensajeError(err)); } finally { inp.disabled = false; inp.focus(); }
    });
    $('#fTarea').addEventListener('submit', enviar);
    const vista = $('#vistaProyectos');
    vista.addEventListener('dragstart', (e) => { const c = e.target.closest && e.target.closest('[data-tarea]'); if (!c) return; e.dataTransfer.setData('text/plain', 'tarea:' + c.dataset.tarea); e.dataTransfer.effectAllowed = 'move'; c.classList.add('dragging'); });
    vista.addEventListener('dragend', () => { $$('#vistaProyectos .dragging').forEach((x) => x.classList.remove('dragging')); $$('#vistaProyectos .col-b.over').forEach((x) => x.classList.remove('over')); });
    vista.addEventListener('dragover', (e) => { const z = e.target.closest && e.target.closest('[data-soltar-tarea]'); if (!z) return; e.preventDefault(); e.dataTransfer.dropEffect = 'move'; $$('#vistaProyectos .col-b.over').forEach((x) => { if (x !== z) x.classList.remove('over'); }); z.classList.add('over'); });
    vista.addEventListener('drop', (e) => { const z = e.target.closest && e.target.closest('[data-soltar-tarea]'); if (!z) return; e.preventDefault(); z.classList.remove('over'); const d = e.dataTransfer.getData('text/plain'); if (d.indexOf('tarea:') === 0) mover(d.slice(6), z.dataset.soltarTarea); });
  }

  window.VT_TAREAS = { aplicar, kpisHtml, vistaHtml, lateralHtml, resumenHero, avisos, textoActividad, pintarDetalle, abrir, init };
})();
