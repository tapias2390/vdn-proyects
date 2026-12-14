'use strict';
/* =====================================================================
   Sección Contenido: calendario de reels, carruseles e historias del mes.
   Lee datos/contenido/<AAAA-MM>/<Cuenta>/ a través de api.php (acciones contenido*).
   Se registra en window.VT_MODULOS; app.js la pinta y anima como al resto de secciones.
   Usa las utilidades globales de app.js (api, esc, ic, morph, MOV, toast, abrirModal…),
   que existen cuando se llaman estas funciones (después de cargar app.js).
   ===================================================================== */
(function () {
  // Estados, formatos y cuentas llegan de la API (config/contenido.php): aquí no se repiten nombres ni colores.
  const DIAS = ['dom', 'lun', 'mar', 'mié', 'jue', 'vie', 'sáb'];

  const CT = {
    mes: null, datos: null, cargando: false, error: '', entro: false, abierta: null,
    filtro: { q: '', cuenta: '', estado: '', formato: '' },
  };

  /* ---------------------------------------------------------------- datos */
  function urlArchivo(ruta, descargar) {
    return 'api.php?' + new URLSearchParams({ accion: 'contenidoArchivo', mes: CT.datos.mes, ruta, ...(descargar ? { descargar: '1' } : {}) }).toString();
  }
  function cuentaDe(id) { return (CT.datos && CT.datos.cuentas.find((c) => c.id === id)) || { id, nombre: id, usuario: '', horaEs: '', horaCo: '', color: 'var(--muted)' }; }
  function porId(id) { return CT.datos && CT.datos.publicaciones.find((p) => p.id === id); }
  function estadoDe(id) { return (CT.datos && CT.datos.estados.find((e) => e.id === id)) || { id, nombre: id, color: 'var(--muted)' }; }
  function formatoDe(id) { return (CT.datos && CT.datos.formatos.find((f) => f.id === id)) || { id, nombre: id, plural: id, video: false }; }
  function llevaVideo(p) { return !!formatoDe(p.formato).video; }
  /* Quién sube el post y a quién se invita: «desde @vdnconsulting.value · invitar a @vdnbrands». */
  function comoPublicar(c) { return [c.publicaDesde && c.publicaDesde !== c.usuario ? `desde ${c.publicaDesde}` : '', c.colaborador ? `invitar a ${c.colaborador}` : ''].filter(Boolean).join(' · '); }

  async function cargar(mes) {
    CT.cargando = true; CT.error = '';
    try {
      const d = await api('contenido', { query: mes ? { mes } : {} });
      CT.datos = d; CT.mes = d.mes;
    } catch (e) {
      CT.error = mensajeError(e);
    } finally {
      CT.cargando = false;
      pintar();
    }
  }

  async function sincronizar(boton) {
    if (!CT.datos) return;
    boton.disabled = true;
    try {
      const r = await api('contenidoSincronizar', { datos: { mes: CT.datos.mes } });
      const s = r.resumen;
      toast(`Carpeta leída: ${s.nuevas} ${s.nuevas === 1 ? 'pieza nueva' : 'piezas nuevas'} y ${s.actualizadas} ${s.actualizadas === 1 ? 'actualizada' : 'actualizadas'}.${s.sinArchivo ? ` A ${s.sinArchivo} les falta el vídeo en la carpeta.` : ''}`);
      await cargar(CT.datos.mes);
    } catch (e) { toast(mensajeError(e)); } finally { boton.disabled = false; }
  }

  async function guardar(id, campos) {
    const r = await api('contenidoActualizar', { datos: { id, campos } });
    const i = CT.datos.publicaciones.findIndex((p) => p.id === id);
    if (i >= 0) CT.datos.publicaciones[i] = Object.assign({}, CT.datos.publicaciones[i], r.publicacion);
    pintar();
    return r.publicacion;
  }

  /* ---------------------------------------------------------------- utilidades de vista */
  function fechaLarga(iso) {
    if (!iso) return 'Sin día';
    const d = aFecha(iso), n = diasHasta(iso);
    const rel = n === 0 ? 'Hoy · ' : n === 1 ? 'Mañana · ' : n === -1 ? 'Ayer · ' : '';
    return `${rel}${DIAS[d.getDay()]} ${fmtDia(iso)}`;
  }
  function filtradas() {
    if (!CT.datos) return [];
    const f = CT.filtro, q = normTxt(f.q.trim());
    return CT.datos.publicaciones.filter((p) =>
      (!f.cuenta || p.cuenta === f.cuenta) && (!f.estado || p.estado === f.estado) && (!f.formato || p.formato === f.formato) &&
      (!q || normTxt([p.pieza, p.titular, p.texto, p.palabra, p.hashtags, p.notas].join(' ')).includes(q)));
  }
  function pill(estado) { const e = estadoDe(estado); return `<span class="pill" style="--c:${e.color}"><span class="dot"></span>${esc(e.nombre)}</span>`; }

  /* ---------------------------------------------------------------- pintar */
  function resumen() {
    if (CT.error) return esc(CT.error);
    if (!CT.datos) return 'Cargando el contenido…';
    const ps = CT.datos.publicaciones;
    if (!ps.length) return CT.datos.carpeta ? 'La carpeta del mes está lista. Pulsa <b>Leer carpeta</b> para traer los reels, portadas y textos.' : `Sube los archivos a <code>datos/contenido/${esc(CT.datos.mes)}/</code> (una carpeta por cuenta) y pulsa <b>Leer carpeta</b>.`;
    const hoy = hoyISO(), deHoy = ps.filter((p) => p.fecha === hoy && p.estado !== 'publicado').length;
    const semana = ps.filter((p) => p.fecha && diasHasta(p.fecha) >= 0 && diasHasta(p.fecha) <= 6 && p.estado !== 'publicado').length;
    let t = deHoy ? `Hoy toca publicar <b>${deHoy} ${deHoy === 1 ? 'pieza' : 'piezas'}</b>.` : 'Hoy no hay nada pendiente de publicar.';
    if (semana) t += ` En los próximos 7 días: <b>${semana}</b>.`;
    return t;
  }
  function kpis() {
    const ps = CT.datos.publicaciones, total = ps.length || 1;
    const listas = ps.filter((p) => p.estado === 'listo' || p.estado === 'programado').length;
    const pub = ps.filter((p) => p.estado === 'publicado').length;
    const porHacer = ps.filter((p) => p.estado === 'pendiente').length;
    const sinDia = ps.filter((p) => !p.fecha).length;
    const sinArchivo = ps.filter((p) => llevaVideo(p) && !p.videoOk).length;
    return [
      { id: 'ct-total', nombre: 'Piezas del mes', icono: 'calendario', color: 'var(--st-progreso)', n: ps.length, delta: (() => { const n = CT.datos.cuentas.filter((c) => ps.some((p) => p.cuenta === c.id)).length; return `${n} ${n === 1 ? 'cuenta' : 'cuentas'}`; })() },
      { id: 'ct-listas', nombre: 'Listas para publicar', icono: 'rayo', color: 'var(--st-revision)', n: listas, pct: Math.round(listas / total * 100), delta: porHacer ? `${porHacer} por hacer` : 'Nada por hacer' },
      { id: 'ct-pub', nombre: 'Publicadas', icono: 'check', color: 'var(--st-terminado)', n: pub, pct: Math.round(pub / total * 100), sube: pub > 0, delta: `de ${ps.length}` },
      { id: 'ct-alertas', nombre: 'Por revisar', icono: 'alert', color: sinDia || sinArchivo ? 'var(--st-ajustes)' : 'var(--ok)', n: sinDia + sinArchivo, delta: [sinDia ? `${sinDia} sin día` : '', sinArchivo ? `${sinArchivo} sin vídeo` : ''].filter(Boolean).join(' · ') || 'Todo en orden' },
    ].map(kpiHtml).join('');
  }
  function fila(p) {
    const c = cuentaDe(p.cuenta);
    const mini = p.portadaOk ? `<img class="ct-mini" src="${esc(urlArchivo(p.cuenta + '/' + p.portada))}" alt="" loading="lazy">` : `<span class="ct-mini ct-mini-vacia">${ic(llevaVideo(p) ? 'play' : 'file')}</span>`;
    const avisos = [llevaVideo(p) && !p.videoOk ? '<span class="tag soon">Falta el vídeo</span>' : '', !p.fecha ? '<span class="tag soon">Sin día</span>' : ''].join('');
    return `<article class="ct-fila" data-k="ct-${esc(p.id)}" data-ct-abrir="${esc(p.id)}" tabindex="0" aria-label="${esc(p.pieza + ' ' + (p.titular || ''))}" style="--c:${c.color}">
      ${mini}
      <div class="ct-info">
        <div class="ct-top"><span class="ver">${esc(p.pieza)}</span><span class="tag">${esc(formatoDe(p.formato).nombre)}</span><span class="ct-cuenta">${esc(c.usuario || c.nombre)} · ${esc(c.horaCo)} Co / ${esc(c.horaEs)} Es</span></div>
        <b class="ct-tit">${esc(p.titular || p.texto.split('\n')[0] || 'Sin título')}</b>
        <span class="ct-sub">${p.palabra ? `<span class="tag">Palabra: ${esc(p.palabra)}</span>` : ''}${avisos}${p.notas ? `<span class="ct-nota">${esc(p.notas)}</span>` : ''}</span>
      </div>
      <div class="ct-estado">${pill(p.estado)}</div>
    </article>`;
  }
  function lista() {
    if (CT.error) return `<p class="empty-small" data-k="ct-error">${esc(CT.error)}</p>`;
    if (!CT.datos) return '<div class="skel" data-k="ct-skel"></div>';
    const ps = filtradas();
    if (!CT.datos.publicaciones.length) {
      return `<div class="empty-big" data-k="ct-vacio"><span class="sq" style="--c:var(--st-progreso)">${ic('calendario')}</span><h3>${CT.datos.carpeta ? 'Falta leer la carpeta' : 'Aún no hay contenido para este mes'}</h3>
        <p>Los archivos van en <code>datos/contenido/${esc(CT.datos.mes)}/</code>, con una carpeta por cuenta (${CT.datos.cuentas.map((c) => `<code>${esc(c.id)}</code>`).join(', ')}) que tenga <code>Reels/</code>, <code>Portadas/</code> y su archivo <code>Textos-de-publicacion-….txt</code>. El calendario completo del mes (también lo que aún no tiene archivos) va en <code>Calendario-….txt</code>, en la raíz del mes.</p>
        ${CT.datos.carpeta ? `<button type="button" class="btn btn-ink" data-ct="sincronizar">${ic('refresh')}Leer carpeta</button>` : ''}</div>`;
    }
    if (!ps.length) return '<p class="empty-small" data-k="ct-nada">Ninguna pieza coincide con el filtro.</p>';
    const grupos = new Map();
    for (const p of ps) { const k = p.fecha || 'sin-dia'; if (!grupos.has(k)) grupos.set(k, []); grupos.get(k).push(p); }
    return Array.from(grupos, ([k, items]) => `<section class="ct-dia${k !== 'sin-dia' && diasHasta(k) === 0 ? ' hoy' : ''}${k !== 'sin-dia' && diasHasta(k) < 0 ? ' pasado' : ''}" data-k="ctd-${k}">
      <h3 class="sec-t">${esc(k === 'sin-dia' ? 'Sin día asignado' : fechaLarga(k))}<span class="n">${items.length}</span></h3>
      ${items.sort((a, b) => cuentaDe(a.cuenta).horaCo.localeCompare(cuentaDe(b.cuenta).horaCo)).map(fila).join('')}</section>`).join('');
  }
  function lateral() {
    if (!CT.datos) return '<div class="sec-skel" data-k="ctl-ph"></div>';
    const palabras = new Map();
    for (const p of CT.datos.publicaciones) {
      if (!p.palabra) continue;
      const k = p.palabra, a = palabras.get(k) || { n: 0, primera: null, cuentas: new Set() };
      a.n++; a.cuentas.add(cuentaDe(p.cuenta).usuario);
      if (p.fecha && (!a.primera || p.fecha < a.primera)) a.primera = p.fecha;
      palabras.set(k, a);
    }
    const ordenadas = Array.from(palabras).sort((x, y) => String(x[1].primera || '9').localeCompare(String(y[1].primera || '9')));
    const docs = CT.datos.documentos;
    return `<section class="sec" data-k="ctl-palabras"><h2><span class="sq" style="--c:var(--st-ajustes)">${ic('chat')}</span>Palabras clave<span class="badge">${ordenadas.length}</span></h2>
        <p class="muted" style="margin:0 4px 8px;font-size:12px">Cada una necesita su respuesta automática (ManyChat) activa antes de su primer post.</p>
        <ul class="plist ct-plist">${ordenadas.map(([k, a]) => `<li data-k="ctp-${esc(k)}"><span class="tx"><b>${esc(k)}</b> · ${a.n} ${a.n === 1 ? 'pieza' : 'piezas'}<br><span class="sub ${a.primera && diasHasta(a.primera) <= 1 ? 'soon' : ''}">Primera: ${esc(a.primera ? fechaLarga(a.primera) : 'sin día')} · ${esc(Array.from(a.cuentas).join(', '))}</span></span></li>`).join('') || '<li class="vacio" data-k="ctp-0">Sin palabras clave este mes.</li>'}</ul></section>
      <section class="sec" data-k="ctl-docs"><h2><span class="sq" style="--c:var(--st-revision)">${ic('file')}</span>Documentos<span class="badge">${docs.length}</span></h2>
        <ul class="plist ct-plist">${docs.map((d) => `<li data-k="ctdoc-${esc(d.ruta)}"><span class="tx"><a href="${esc(urlArchivo(d.ruta))}" target="_blank" rel="noopener"><b>${esc(d.nombre)}</b></a><br><span class="sub">${esc(d.ruta.split('/').slice(0, -1).join('/') || 'Raíz')} · ${esc(fmtBytes(d.bytes))}</span></span></li>`).join('') || '<li class="vacio" data-k="ctdoc-0">Sin documentos PDF en la carpeta del mes.</li>'}</ul></section>`;
  }
  function pintarFiltros() {
    if (!CT.datos) return;
    const mesSel = $('#ctMes'), meses = Array.from(new Set([CT.datos.mes].concat(CT.datos.meses))).sort().reverse();
    const htmlMes = meses.map((m) => `<option value="${esc(m)}"${m === CT.datos.mes ? ' selected' : ''}>${esc(nombreMes(m))}</option>`).join('');
    if (mesSel._html !== htmlMes) { mesSel._html = htmlMes; mesSel.innerHTML = htmlMes; }
    const cs = $('#ctCuenta'), htmlC = '<option value="">Todas las cuentas</option>' + CT.datos.cuentas.map((c) => `<option value="${esc(c.id)}"${c.id === CT.filtro.cuenta ? ' selected' : ''}>${esc(c.usuario || c.nombre)}</option>`).join('');
    if (cs._html !== htmlC) { cs._html = htmlC; cs.innerHTML = htmlC; }
    const fs = $('#ctFormato'), htmlF = '<option value="">Todos los formatos</option>' + CT.datos.formatos.map((f) => `<option value="${esc(f.id)}"${f.id === CT.filtro.formato ? ' selected' : ''}>${esc(f.plural || f.nombre)}</option>`).join('');
    if (fs._html !== htmlF) { fs._html = htmlF; fs.innerHTML = htmlF; }
    const es = $('#ctEstado'), htmlE = '<option value="">Todos los estados</option>' + CT.datos.estados.map((e) => `<option value="${esc(e.id)}"${e.id === CT.filtro.estado ? ' selected' : ''}>${esc(e.nombre)}</option>`).join('');
    if (es._html !== htmlE) { es._html = htmlE; es.innerHTML = htmlE; }
  }
  function nombreMes(m) { const [y, mm] = m.split('-').map(Number); return new Date(y, mm - 1, 1).toLocaleDateString('es-CO', { month: 'long', year: 'numeric' }); }

  function pintar() {
    const main = $('#contenido'); if (!main || main.hidden) return;
    if (!CT.datos && !CT.cargando && !CT.error) { cargar(CT.mes); }
    const s = $('#ctS'), txt = resumen();
    if (s._html !== txt) { s._html = txt; s.innerHTML = txt; }
    pintarFiltros();
    const anima = CT.entro && typeof seccionVisible === 'function' && seccionVisible('contenido');
    morph($('#ctKpis'), CT.datos ? kpis() : [0, 1, 2, 3].map((i) => `<div class="kpi-skel" data-k="ctkpi-ph-${i}" aria-hidden="true"></div>`).join(''), { animar: anima });
    const cont = $('#ctLista');
    if (cont.querySelector('.skel') && CT.datos) cont.innerHTML = '';
    morph(cont, lista(), { animar: anima, alEntrar: (el, i) => MOV.fila(el, i * CASCADA.filas) });
    morph($('#ctLateral'), lateral(), { animar: anima });
    $('#ctSincronizar').disabled = !(CT.datos && CT.datos.carpeta);
    if (CT.abierta && !$('#mContenido').hidden) pintarDetalle();
  }

  function entrada(delay) {
    CT.entro = true;
    MOV.cardIn($('#contenido .crm-head'), delay, $$('#contenido .crm-head-tx > *, #contenido .crm-head .row > *'), 0.1, CASCADA.interior);
    $$('#ctKpis .kpi').forEach((k, i) => MOV.cardIn(k, delay + 0.1 + i * CASCADA.tarjetas, ['.kpi-ic', '.kpi-l', '.kpi-n', '.kpi-d'].map((x) => k.querySelector(x)).filter(Boolean), 0.13, CASCADA.interior));
    MOV.blurIn($('#contenido .toolbar'), delay + 0.3);
    $$('#ctLista > *').slice(0, 10).forEach((el, i) => MOV.fila(el, delay + 0.36 + i * CASCADA.filas));
    MOV.gelatina($('#ctLateral'), delay);
  }

  /* ---------------------------------------------------------------- detalle de una pieza */
  function abrir(id) {
    const p = porId(id); if (!p) return;
    CT.abierta = id;
    $('#mcVideo').innerHTML = '';
    pintarDetalle(true);
    abrirModal('#mContenido');
  }
  function pintarDetalle(inicial) {
    const p = porId(CT.abierta); if (!p) return;
    const c = cuentaDe(p.cuenta);
    $('#mContenidoT').textContent = `${p.pieza} · ${p.titular || formatoDe(p.formato).nombre}`;
    const como = comoPublicar(c);
    $('#mcSub').innerHTML = `${esc(c.usuario || c.nombre)} · ${esc(formatoDe(p.formato).nombre)} · ${esc(fechaLarga(p.fecha))} · ${esc(c.horaCo)} Colombia / ${esc(c.horaEs)} España${como ? ` · ${esc(como)}` : ''}`;
    if (inicial) {
      const vid = $('#mcVideo');
      if (p.videoOk) vid.innerHTML = `<video controls preload="metadata" playsinline src="${esc(urlArchivo(p.cuenta + '/' + p.video))}"${p.portadaOk ? ` poster="${esc(urlArchivo(p.cuenta + '/' + p.portada))}"` : ''}></video>`;
      else if (p.portadaOk) vid.innerHTML = `<img src="${esc(urlArchivo(p.cuenta + '/' + p.portada))}" alt="Portada de ${esc(p.pieza)}">`;
      else vid.innerHTML = `<div class="ct-sin-media">${ic(llevaVideo(p) ? 'play' : 'file')}<p>${llevaVideo(p) ? 'El vídeo aún no está en la carpeta del mes.' : 'Esta pieza todavía no tiene archivos.'}</p></div>`;
      $('#mcEstado').innerHTML = CT.datos.estados.map((e) => `<option value="${esc(e.id)}">${esc(e.nombre)}</option>`).join('');
      $('#mcEstado').value = p.estado;
      $('#mcFecha').value = p.fecha || '';
      $('#mcPalabra').value = p.palabra || '';
      $('#mcTexto').value = p.texto || '';
      $('#mcHashtags').value = p.hashtags || '';
      $('#mcNotas').value = p.notas || '';
      const desc = [];
      if (p.videoOk) desc.push(`<a class="btn btn-sm" href="${esc(urlArchivo(p.cuenta + '/' + p.video, true))}">${ic('descargar')}Vídeo</a>`);
      if (p.portadaOk) desc.push(`<a class="btn btn-sm" href="${esc(urlArchivo(p.cuenta + '/' + p.portada, true))}">${ic('descargar')}Portada</a>`);
      $('#mcDescargas').innerHTML = desc.join('');
      $('#mcBorrarW').innerHTML = p.origen === 'manual' ? `<button type="button" class="btn btn-danger btn-sm" data-ct="borrar">${ic('trash')}Eliminar</button>` : '<span class="muted" style="font-size:12px">Viene de la carpeta del mes.</span>';
    }
    $('#mcPublicado').textContent = p.estado === 'publicado' && p.publicadoEn ? `Publicado ${fmtRel(aLocal(p.publicadoEn))}${p.publicadoPor ? ' · ' + nombre(p.publicadoPor) : ''}` : '';
  }
  async function guardarDetalle(e) {
    e.preventDefault();
    const p = porId(CT.abierta); if (!p) return;
    const campos = {};
    const nuevo = { estado: $('#mcEstado').value, fecha: $('#mcFecha').value || '', palabra: $('#mcPalabra').value.trim(), texto: $('#mcTexto').value, hashtags: $('#mcHashtags').value.trim(), notas: $('#mcNotas').value };
    if (nuevo.estado !== p.estado) campos.estado = nuevo.estado;
    if (nuevo.fecha !== (p.fecha || '')) campos.fecha = nuevo.fecha;
    if (nuevo.palabra.toUpperCase() !== (p.palabra || '')) campos.palabra = nuevo.palabra;
    for (const k of ['texto', 'hashtags', 'notas']) if (nuevo[k] !== (p[k] || '')) campos[k] = nuevo[k];
    if (!Object.keys(campos).length) { cerrarModal('#mContenido'); return; }
    const b = $('#mcGuardar'); b.disabled = true;
    try { await guardar(p.id, campos); toast(`${p.pieza} guardada.`); cerrarModal('#mContenido'); } catch (err) { toast(mensajeError(err)); } finally { b.disabled = false; }
  }

  /* ---------------------------------------------------------------- pieza nueva (sin archivos) */
  function abrirNueva() {
    if (!CT.datos) return;
    $('#fPieza').reset();
    $('#npCuenta').innerHTML = CT.datos.cuentas.map((c) => `<option value="${esc(c.id)}">${esc(c.usuario || c.nombre)}</option>`).join('');
    // Por defecto, el primer formato sin vídeo propio (lo habitual al crear a mano: un carrusel o una historia).
    const porDefecto = (CT.datos.formatos.find((f) => !f.video) || CT.datos.formatos[0] || {}).id;
    $('#npFormato').innerHTML = CT.datos.formatos.map((f) => `<option value="${esc(f.id)}"${f.id === porDefecto ? ' selected' : ''}>${esc(f.nombre)}</option>`).join('');
    $('#npError').textContent = '';
    abrirModal('#mPieza');
    setTimeout(() => $('#npPieza').focus(), 40);
  }
  async function crearPieza(e) {
    e.preventDefault();
    const datos = { mes: CT.datos.mes, cuenta: $('#npCuenta').value, pieza: $('#npPieza').value.trim(), formato: $('#npFormato').value, fecha: $('#npFecha').value || null, palabra: $('#npPalabra').value.trim(), titular: $('#npTitular').value.trim(), notas: $('#npNotas').value.trim() };
    if (!datos.pieza) { $('#npError').textContent = 'Escribe el código de la pieza, por ejemplo K2.'; return; }
    const b = $('#npGuardar'); b.disabled = true;
    try { await api('contenidoCrear', { datos }); cerrarModal('#mPieza'); toast(`Se agregó ${datos.pieza.toUpperCase()}.`); await cargar(CT.datos.mes); } catch (err) { $('#npError').textContent = mensajeError(err); } finally { b.disabled = false; }
  }

  /* ---------------------------------------------------------------- eventos */
  function init() {
    $$('#contenido [data-ic], #mContenido [data-ic], #mPieza [data-ic]').forEach((el) => { el.outerHTML = ic(el.dataset.ic); });
    document.addEventListener('click', async (e) => {
      const t = e.target;
      if (!t.closest) return;
      const ab = t.closest('[data-ct-abrir]');
      if (ab) { abrir(ab.dataset.ctAbrir); return; }
      const a = t.closest('[data-ct]');
      if (!a) return;
      const acc = a.dataset.ct;
      if (acc === 'sincronizar') sincronizar(a);
      else if (acc === 'nueva') abrirNueva();
      else if (acc === 'copiar') { const p = porId(CT.abierta); if (p) copiar([$('#mcTexto').value.trim(), $('#mcHashtags').value.trim()].filter(Boolean).join('\n\n'), a); }
      else if (acc === 'publicado') { const p = porId(CT.abierta); if (p) { try { await guardar(p.id, { estado: 'publicado' }); toast(`${p.pieza} marcada como publicada.`); cerrarModal('#mContenido'); } catch (err) { toast(mensajeError(err)); } } }
      else if (acc === 'borrar') { const p = porId(CT.abierta); if (p) { try { await api('contenidoBorrar', { datos: { id: p.id } }); cerrarModal('#mContenido'); await cargar(CT.datos.mes); } catch (err) { toast(mensajeError(err)); } } }
    });
    document.addEventListener('keydown', (e) => { if ((e.key === 'Enter' || e.key === ' ') && e.target.matches && e.target.matches('[data-ct-abrir]')) { e.preventDefault(); abrir(e.target.dataset.ctAbrir); } });
    $('#ctMes').addEventListener('change', (e) => cargar(e.target.value));
    $('#ctBuscar').addEventListener('input', (e) => { CT.filtro.q = e.target.value; pintar(); });
    $('#ctCuenta').addEventListener('change', (e) => { CT.filtro.cuenta = e.target.value; pintar(); });
    $('#ctEstado').addEventListener('change', (e) => { CT.filtro.estado = e.target.value; pintar(); });
    $('#ctFormato').addEventListener('change', (e) => { CT.filtro.formato = e.target.value; pintar(); });
    $('#fContenido').addEventListener('submit', guardarDetalle);
    $('#fPieza').addEventListener('submit', crearPieza);
    ['#mContenido', '#mPieza'].forEach((s) => { const m = $(s); m.addEventListener('click', (e) => { if (e.target === m || e.target.closest('[data-cerrar]')) { if (s === '#mContenido') { const v = $('#mcVideo video'); if (v) v.pause(); } cerrarModal(s); } }); });
    document.addEventListener('keydown', (e) => { if (e.key === 'Escape') ['#mContenido', '#mPieza'].forEach((s) => { const m = $(s); if (m && !m.hidden) { const v = $('#mcVideo video'); if (v) v.pause(); cerrarModal(s); } }); });
  }

  window.VT_MODULOS = window.VT_MODULOS || {};
  window.VT_MODULOS.contenido = {
    main: '#contenido',
    partes: () => [$('#contenido .crm-head'), $('#ctKpis'), $('#contenido .toolbar'), $('#ctLista'), $('#ctLateral')],
    pintar,
    entrada,
    init,
  };
})();
