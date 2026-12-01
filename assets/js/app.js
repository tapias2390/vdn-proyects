'use strict';

/* =====================================================================
   Datos fijos
   ===================================================================== */
const MIEMBROS = [
  { id: 'david', nombre: 'David' },
  { id: 'oscar', nombre: 'Oscar' },
  { id: 'nicolas', nombre: 'Nicolas' },
  { id: 'yhonatan', nombre: 'Yhonatan' },
  { id: 'alejandro', nombre: 'Alejandro' },
];
MIEMBROS.forEach((m, i) => { m.color = `var(--m${i + 1})`; m.ini = m.nombre[0]; });
const MI = Object.fromEntries(MIEMBROS.map(m => [m.id, m]));
const ESTADOS = [
  { id: 'pendiente', nombre: 'Por iniciar' },
  { id: 'progreso', nombre: 'En progreso' },
  { id: 'revision', nombre: 'En revisión' },
  { id: 'ajustes', nombre: 'Ajustes' },
  { id: 'terminado', nombre: 'Terminado' },
];
const ES = Object.fromEntries(ESTADOS.map(e => [e.id, e]));
const PRIOS = [{ id: 'baja', nombre: 'Baja' }, { id: 'media', nombre: 'Media' }, { id: 'alta', nombre: 'Alta' }];
const PR = Object.fromEntries(PRIOS.map(p => [p.id, p]));
const DISP = {
  escritorio: { w: 1440, h: 900, bezel: 0 },
  tablet: { w: 820, h: 1180, bezel: 12 },
  movil: { w: 390, h: 844, bezel: 11 },
  libre: { w: 0, h: 0, bezel: 0 },
};
const MAX_ARCHIVOS = 1800;

const ICONOS = {
  back: '<path d="M19 12H5M12 19l-7-7 7-7"/>',
  upload: '<path d="M12 16V4M7 9l5-5 5 5M5 20h14"/>',
  play: '<path class="f" d="M8 5.5v13l11-6.5z"/>',
  stop: '<rect class="f" x="6.5" y="6.5" width="11" height="11" rx="1.5"/>',
  clock: '<circle cx="12" cy="12" r="9"/><path d="M12 7v5l3.2 2"/>',
  note: '<path d="M20 15a2 2 0 0 1-2 2H8l-4 4V5a2 2 0 0 1 2-2h12a2 2 0 0 1 2 2z"/>',
  refresh: '<path d="M20 11.5a8 8 0 1 0-2.4 5.7M20 4.5v7h-7"/>',
  expand: '<path d="M15 3h6v6M9 21H3v-6M21 3l-7 7M3 21l7-7"/>',
  shrink: '<path d="M4 14h6v6M20 10h-6V4M14 10l7-7M3 21l7-7"/>',
  monitor: '<rect x="2.5" y="4" width="19" height="12.5" rx="2"/><path d="M8.5 20.5h7M12 16.5v4"/>',
  tablet: '<rect x="5" y="2.5" width="14" height="19" rx="2.2"/><path d="M11 18h2"/>',
  phone: '<rect x="7" y="2.5" width="10" height="19" rx="2.2"/><path d="M11 18h2"/>',
  fit: '<path d="M3 8V5a2 2 0 0 1 2-2h3M16 3h3a2 2 0 0 1 2 2v3M21 16v3a2 2 0 0 1-2 2h-3M8 21H5a2 2 0 0 1-2-2v-3"/>',
  alert: '<path d="M12 3.5l9 16H3z"/><path d="M12 10v4.2M12 17.2v.1"/>',
  check: '<path d="M5 12.5l4.5 4.5L19 7.5"/>',
  file: '<path d="M14 3H6.5A1.5 1.5 0 0 0 5 4.5v15A1.5 1.5 0 0 0 6.5 21h11a1.5 1.5 0 0 0 1.5-1.5V8z"/><path d="M14 3v5h5"/>',
  trash: '<path d="M4 7h16M9.5 7V4.5h5V7M6.5 7l1 13h9l1-13"/>',
  external: '<path d="M7 17L17 7M9 7h8v8"/>',
  plus: '<path d="M12 5v14M5 12h14"/>',
  x: '<path d="M6 6l12 12M18 6L6 18"/>',
  search: '<circle cx="11" cy="11" r="6.5"/><path d="M20 20l-4.2-4.2"/>',
  box: '<path d="M21 8l-9-5-9 5 9 5z"/><path d="M3 8v8.5l9 5 9-5V8M12 13v8.5"/>',
  board: '<rect x="3" y="4" width="5" height="16" rx="1.2"/><rect x="10" y="4" width="5" height="11" rx="1.2"/><rect x="17" y="4" width="4" height="7" rx="1.2"/>',
  list: '<path d="M9 6h12M9 12h12M9 18h12M4 6h.01M4 12h.01M4 18h.01"/>',
  info: '<circle cx="12" cy="12" r="9"/><path d="M12 11v5.5M12 7.6v.1"/>',
  blocked: '<circle cx="12" cy="12" r="9"/><path d="M5.7 5.7l12.6 12.6"/>',
  code: '<path d="M8 8l-4 4 4 4M16 8l4 4-4 4M13.5 5l-3 14"/>',
  ver: '<path d="M4 7h16M4 12h10M4 17h7"/>',
  user: '<circle cx="12" cy="8" r="4"/><path d="M4.5 20.5a7.5 7.5 0 0 1 15 0"/>',
  eye: '<path d="M2.5 12s3.5-6.5 9.5-6.5S21.5 12 21.5 12 18 18.5 12 18.5 2.5 12 2.5 12z"/><circle cx="12" cy="12" r="2.8"/>',
  eyeOff: '<path d="M3.5 3.5l17 17M10.4 5.6A9.6 9.6 0 0 1 12 5.5c6 0 9.5 6.5 9.5 6.5a16.4 16.4 0 0 1-3.1 3.9M6.7 6.8C4 8.5 2.5 12 2.5 12s3.5 6.5 9.5 6.5c1.6 0 3-.4 4.3-1M10 10a2.8 2.8 0 0 0 4 4"/>',
  key: '<circle cx="7.5" cy="15.5" r="4"/><path d="M10.4 12.6L20 3M16.5 6.5l3 3"/>',
  logout: '<path d="M9 21H5.5A1.5 1.5 0 0 1 4 19.5v-15A1.5 1.5 0 0 1 5.5 3H9M16 17l5-5-5-5M21 12H9"/>',
  users: '<circle cx="9" cy="8" r="3.5"/><path d="M2.5 20a6.5 6.5 0 0 1 13 0M15.5 4.6a3.5 3.5 0 0 1 0 6.8M18.5 20a6.5 6.5 0 0 0-2.6-5.2"/>',
  copy: '<rect x="9" y="9" width="12" height="12" rx="2"/><path d="M5 15H4.5A1.5 1.5 0 0 1 3 13.5v-9A1.5 1.5 0 0 1 4.5 3h9A1.5 1.5 0 0 1 15 4.5V5"/>',
  inbox: '<path d="M3.5 13.5h4.6l1.6 2.6h4.6l1.6-2.6h4.6"/><path d="M6 5.5h12l2.5 8V18a1.5 1.5 0 0 1-1.5 1.5H5A1.5 1.5 0 0 1 3.5 18v-4.5z"/>',
  rayo: '<path d="M13 3 5.5 13.2h5.8L10.6 21l7.9-10.4h-5.8z"/>',
  sliders: '<path d="M4 7h9M17 7h3M4 17h3M11 17h9"/><circle cx="15" cy="7" r="2"/><circle cx="9" cy="17" r="2"/>',
  arriba: '<path d="M12 19V5M6 11l6-6 6 6"/>',
  calendario: '<rect x="3.5" y="5" width="17" height="15.5" rx="3"/><path d="M3.5 10h17M8 3v4M16 3v4"/>',
  pulso: '<path d="M3 12h4l2.5-6 5 12 2.5-6h4"/>',
  tareas: '<path d="M10 6.5h10M10 12h10M10 17.5h10"/><path d="M3.5 6.5l1.5 1.5 2.5-3M3.5 12l1.5 1.5 2.5-3M3.5 17.5l1.5 1.5 2.5-3"/>',
  base: '<ellipse cx="12" cy="5.5" rx="7.5" ry="2.8"/><path d="M4.5 5.5v13c0 1.5 3.4 2.8 7.5 2.8s7.5-1.3 7.5-2.8v-13M4.5 12c0 1.5 3.4 2.8 7.5 2.8s7.5-1.3 7.5-2.8"/>',
};
const ic = (n, c = '') => `<svg class="ic ${c}" viewBox="0 0 24 24" aria-hidden="true">${ICONOS[n] || ''}</svg>`;

/* =====================================================================
   Utilidades
   ===================================================================== */
const $ = (s, r = document) => r.querySelector(s);
const $$ = (s, r = document) => Array.from(r.querySelectorAll(s));
const esc = (s) => String(s == null ? '' : s).replace(/[&<>"']/g, c => ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c]));
const sleep = (ms) => new Promise(r => setTimeout(r, ms));
function lsGet(k, d) { try { const v = localStorage.getItem(k); return v == null ? d : v; } catch (e) { return d; } }
function lsSet(k, v) { try { localStorage.setItem(k, v); } catch (e) { /* sin almacenamiento local */ } }
function nuevoId(p) { return p + Date.now().toString(36) + Math.random().toString(36).slice(2, 9); }
function hoyISO(d = new Date()) { return `${d.getFullYear()}-${String(d.getMonth() + 1).padStart(2, '0')}-${String(d.getDate()).padStart(2, '0')}`; }
function aFecha(iso) { const [y, m, d] = String(iso).split('-').map(Number); return new Date(y, (m || 1) - 1, d || 1); }
function diasHasta(iso) { return Math.round((aFecha(iso) - aFecha(hoyISO())) / 86400000); }
const MESES = ['ene', 'feb', 'mar', 'abr', 'may', 'jun', 'jul', 'ago', 'sep', 'oct', 'nov', 'dic'];
function fmtDia(iso) { const d = aFecha(iso); const y = d.getFullYear() !== new Date().getFullYear() ? ` ${d.getFullYear()}` : ''; return `${d.getDate()} ${MESES[d.getMonth()]}${y}`; }
function fmtFecha(ms) { const d = new Date(ms); const y = d.getFullYear() !== new Date().getFullYear() ? ` ${d.getFullYear()}` : ''; return `${d.getDate()} ${MESES[d.getMonth()]}${y}, ${String(d.getHours()).padStart(2, '0')}:${String(d.getMinutes()).padStart(2, '0')}`; }
function fmtRel(ms) {
  if (!ms) return '';
  const s = (Date.now() - ms) / 1000;
  if (s < 50) return 'hace un momento';
  const m = s / 60; if (m < 60) return `hace ${Math.round(m)} min`;
  const h = m / 60; if (h < 24) return `hace ${Math.round(h)} h`;
  const d = h / 24; if (d < 7) return `hace ${Math.round(d)} ${Math.round(d) === 1 ? 'día' : 'días'}`;
  return fmtFecha(ms);
}
function fmtDur(min) { min = Math.round(min || 0); const h = Math.floor(min / 60), m = min % 60; if (!h) return `${m} min`; if (!m) return `${h} h`; return `${h} h ${m} min`; }
function fmtH(min) { const h = Math.round(((min || 0) / 60) * 10) / 10; return `${h.toLocaleString('es-CO')} h`; }
function fmtReloj(ms) { const t = Math.max(0, Math.floor(ms / 1000)); return [Math.floor(t / 3600), Math.floor((t % 3600) / 60), t % 60].map(n => String(n).padStart(2, '0')).join(':'); }
function fmtBytes(b) { b = b || 0; if (b < 1024) return `${b} B`; if (b < 1048576) return `${Math.round(b / 1024)} KB`; if (b < 1073741824) return `${(b / 1048576).toFixed(1).replace('.', ',')} MB`; return `${(b / 1073741824).toFixed(1).replace('.', ',')} GB`; }
function inicioSemanaISO() { const d = new Date(); const dia = (d.getDay() + 6) % 7; d.setDate(d.getDate() - dia); return hoyISO(d); }
function av(id, cls = '') { const m = MI[id]; if (!m) return `<span class="av av-none ${cls}" aria-hidden="true">?</span>`; return `<span class="av ${cls}" style="--m:${m.color}" aria-hidden="true">${esc(m.ini)}</span>`; }
function nombre(id) { return (MI[id] && MI[id].nombre) || 'Alguien'; }
async function pool(items, n, fn, alto) {
  let i = 0;
  const trabajador = async () => { while (i < items.length) { if (alto && alto()) return; const k = i++; await fn(items[k], k); } };
  await Promise.all(Array.from({ length: Math.min(n, items.length) }, trabajador));
}
function mensajeError(e) {
  if (e && e.name === 'QuotaExceededError') return 'El navegador se quedó sin memoria para este proyecto.';
  return (e && e.message) || 'Algo salió mal.';
}

/* =====================================================================
   Movimiento. Resortes y transiciones con la Web Animations API del
   navegador (sin librerías), con los valores del MOTION_SPEC:
   todo entra de desenfocado a nítido, en cascada y con física suave.
   ===================================================================== */
const RM = window.matchMedia ? matchMedia('(prefers-reduced-motion: reduce)') : { matches: false };
const reducido = () => RM.matches;
function curvaBezier(x1, y1, x2, y2) {
  const cx = 3 * x1, bx = 3 * (x2 - x1) - cx, ax = 1 - cx - bx;
  const cy = 3 * y1, by = 3 * (y2 - y1) - cy, ay = 1 - cy - by;
  const sx = (t) => ((ax * t + bx) * t + cx) * t, sy = (t) => ((ay * t + by) * t + cy) * t, dx = (t) => (3 * ax * t + 2 * bx) * t + cx;
  return (x) => {
    if (x <= 0) return 0;
    if (x >= 1) return 1;
    let t = x;
    for (let i = 0; i < 8; i++) { const e = sx(t) - x; if (Math.abs(e) < 1e-6) return sy(t); const d = dx(t); if (Math.abs(d) < 1e-6) break; t -= e / d; }
    let a = 0, b = 1;
    t = x;
    for (let i = 0; i < 40 && b - a > 1e-6; i++) { if (sx(t) < x) a = t; else b = t; t = (a + b) / 2; }
    return sy(t);
  };
}
const EASE = {
  out: { css: 'cubic-bezier(.22,1,.36,1)', fn: curvaBezier(0.22, 1, 0.36, 1) }, // entradas: fade, blur, desplazamientos
  outExpo: { css: 'cubic-bezier(.16,1,.3,1)', fn: curvaBezier(0.16, 1, 0.3, 1) }, // contadores, barras, líneas
  inOut: { css: 'cubic-bezier(.65,0,.35,1)', fn: curvaBezier(0.65, 0, 0.35, 1) }, // salidas
};
const RESORTE = {
  indicador: { stiffness: 500, damping: 26, mass: 1 }, // píldora activa: sobrepasa ~10 % a los ~170 ms
  rebote: { stiffness: 100, damping: 11, mass: 1 }, // objetos que suben con rebote
  gelatina: { stiffness: 350, damping: 8, mass: 1 }, // panel lateral al cargar (solo escalas pequeñas)
  hover: { stiffness: 400, damping: 22, mass: 1 },
  pop: { stiffness: 260, damping: 22, mass: 1 }, // aparece sin rebote visible
  suave: { stiffness: 322, damping: 36, mass: 1 }, // amortiguado crítico: ventanas y reacomodos
};
const CASCADA = { nav: 0.06, tarjetas: 0.065, interior: 0.07, items: 0.045, filas: 0.04, chat: 0.05, salida: 0.035 };

/* Resorte amortiguado (solución exacta), muestreado a 60 cuadros por segundo. */
const memoResortes = new Map();
function muestrasResorte(r, tol = 0.002) {
  const clave = `${r.stiffness}|${r.damping}|${r.mass || 1}|${tol}`;
  if (memoResortes.has(clave)) return memoResortes.get(clave);
  const k = r.stiffness, c = r.damping, m = r.mass || 1;
  const w0 = Math.sqrt(k / m), z = c / (2 * Math.sqrt(k * m));
  let x;
  if (z < 1) {
    const wd = w0 * Math.sqrt(1 - z * z);
    x = (t) => 1 - Math.exp(-z * w0 * t) * (Math.cos(wd * t) + ((z * w0) / wd) * Math.sin(wd * t));
  } else if (z === 1) {
    x = (t) => 1 - Math.exp(-w0 * t) * (1 + w0 * t);
  } else {
    const s = Math.sqrt(z * z - 1), r1 = -w0 * (z - s), r2 = -w0 * (z + s), c1 = r2 / (r1 - r2), c2 = -1 - c1;
    x = (t) => 1 + c1 * Math.exp(r1 * t) + c2 * Math.exp(r2 * t);
  }
  const dt = 1 / 60, v = [0];
  for (let i = 1, quietos = 0; i < 240; i++) {
    const p = x(i * dt);
    v.push(p);
    if (Math.abs(1 - p) < tol && Math.abs(p - v[i - 1]) < tol) { if (++quietos >= 2) break; } else quietos = 0;
  }
  v[v.length - 1] = 1;
  const res = { v, dur: (v.length - 1) * dt * 1000 };
  memoResortes.set(clave, res);
  return res;
}
/* El hover usa CSS: el resorte se convierte en una curva linear() cuando el navegador la entiende. */
function curvaCSS(r, puntos = 40) {
  const s = muestrasResorte(r, 0.003), paso = Math.max(1, Math.floor(s.v.length / puntos));
  const vals = [];
  for (let i = 0; i < s.v.length; i += paso) vals.push(+s.v[i].toFixed(4));
  if (vals[vals.length - 1] !== 1) vals.push(1);
  return { css: `linear(${vals.join(', ')})`, dur: Math.round(s.dur) };
}
try {
  if (window.CSS && CSS.supports('transition-timing-function', 'linear(0, 0.5, 1)')) {
    const h = curvaCSS(RESORTE.hover);
    document.documentElement.style.setProperty('--resorte-hover', h.css);
    document.documentElement.style.setProperty('--dur-hover', h.dur + 'ms');
  }
} catch (e) { /* se queda la curva cubic-bezier del CSS */ }

const CANALES = { transform: ['x', 'y', 'scale', 'rotate'], opacity: ['opacity'], filter: ['blur'], clipPath: ['clip'], width: ['w'], strokeDashoffset: ['dash'] };
const BASE = { x: 0, y: 0, scale: 1, rotate: 0, opacity: 1, blur: 0, dash: 0 };
function valorCanal(canal, e) {
  switch (canal) {
    case 'transform': return `translate(${(+e.x).toFixed(2)}px, ${(+e.y).toFixed(2)}px) scale(${(+e.scale).toFixed(4)}) rotate(${(+e.rotate).toFixed(2)}deg)`;
    case 'opacity': return String(+(+e.opacity).toFixed(4));
    case 'filter': return `blur(${Math.max(0, +e.blur).toFixed(2)}px)`;
    case 'clipPath': return e.clip;
    case 'width': return (+e.w).toFixed(2) + 'px';
    default: return String(e.dash);
  }
}
function estadoCanal(ks, fuente, otra) {
  const e = {};
  for (const k of CANALES.transform.concat(['opacity', 'blur', 'clip', 'w', 'dash'])) {
    if (!ks.includes(k)) continue;
    e[k] = k in fuente ? fuente[k] : (k in BASE ? BASE[k] : otra[k]);
  }
  for (const k of CANALES.transform) if (!(k in e)) e[k] = BASE[k];
  return e;
}
const vivas = new WeakMap();
/* animar(el, desde, hasta, opciones): cada canal (transform, opacity, filter…) es una animación propia.
   opciones: { dur, ease, delay, resorte, tol, por: { canal: {…} }, siempre, alFinal(el) }.
   Al terminar se cancela la animación: el elemento vuelve a su estilo normal (sin filter residual). */
function animar(el, de, a, op = {}) {
  if (!el || typeof el.animate !== 'function') return Promise.resolve();
  const red = reducido();
  const mias = vivas.get(el) || {};
  const promesas = [];
  for (const [canal, claves] of Object.entries(CANALES)) {
    const ks = claves.filter((k) => k in de || k in a);
    if (!ks.length) continue;
    if (red && canal !== 'opacity' && !op.siempre) continue;
    const cfg = Object.assign({}, op, (op.por && op.por[canal]) || {});
    const d = canal === 'transform' ? estadoCanal(CANALES.transform, de, a) : estadoCanal(ks, de, a);
    const h = canal === 'transform' ? estadoCanal(CANALES.transform, a, de) : estadoCanal(ks, a, de);
    let marcos, tiempo;
    if (cfg.resorte && !red && canal !== 'clipPath') {
      const s = muestrasResorte(cfg.resorte, cfg.tol);
      marcos = s.v.map((p) => {
        const e = {};
        for (const k in d) e[k] = typeof d[k] === 'number' ? d[k] + (h[k] - d[k]) * p : h[k];
        return { [canal]: valorCanal(canal, e) };
      });
      tiempo = { duration: s.dur, easing: 'linear' };
    } else {
      marcos = [{ [canal]: valorCanal(canal, d) }, { [canal]: valorCanal(canal, h) }];
      const dur = red ? Math.min(cfg.dur || 0.15, 0.15) : (cfg.dur || (cfg.resorte ? 0.3 : 0.35));
      tiempo = { duration: dur * 1000, easing: red ? 'ease' : (EASE[cfg.ease] || EASE.out).css };
    }
    tiempo.delay = red ? 0 : Math.max(0, cfg.delay || 0) * 1000;
    tiempo.fill = 'both';
    if (mias[canal]) mias[canal].cancel();
    let anim;
    try { anim = el.animate(marcos, tiempo); } catch (e) { continue; }
    mias[canal] = anim;
    promesas.push(anim.finished.then(() => anim, () => null));
  }
  vivas.set(el, mias);
  return Promise.all(promesas).then((anims) => {
    const hechas = anims.filter(Boolean);
    if (op.alFinal && hechas.length === promesas.length) op.alFinal(el);
    if (!op.mantener) for (const an of hechas) { an.cancel(); for (const c in mias) if (mias[c] === an) delete mias[c]; }
    return hechas.length === promesas.length;
  });
}
function detener(el) { const m = el && vivas.get(el); if (m) { for (const c in m) m[c].cancel(); vivas.delete(el); } }

/* Variantes del spec (sección 3). */
const MOV = {
  blurIn: (el, delay = 0) => animar(el, { opacity: 0, y: 12, scale: 0.98, blur: 10 }, { opacity: 1, y: 0, scale: 1, blur: 0 }, { dur: 0.45, ease: 'out', delay }),
  blurInSm: (el, delay = 0) => animar(el, { opacity: 0, y: 6, blur: 6 }, { opacity: 1, y: 0, blur: 0 }, { dur: 0.35, ease: 'out', delay }),
  /* Tarjeta que además orquesta a sus hijos (icono → label → valor → delta → gráfico). */
  cardIn(el, delay = 0, hijos = [], childDelay = 0.13, gap = CASCADA.interior) {
    hijos.forEach((h, i) => MOV.blurInSm(h, delay + childDelay + i * gap));
    return animar(el, { opacity: 0, y: 12, scale: 0.97, blur: 10 }, { opacity: 1, y: 0, scale: 1, blur: 0 }, { dur: 0.45, ease: 'out', delay });
  },
  riseIn: (el, delay = 0) => animar(el, { opacity: 0, y: 48, scale: 0.92, blur: 8 }, { opacity: 1, y: 0, scale: 1, blur: 0 }, { delay, por: { transform: { resorte: RESORTE.rebote }, opacity: { dur: 0.3 }, filter: { dur: 0.35 } } }),
  growIn: (el, delay = 0) => animar(el, { opacity: 0, y: 16, scale: 0.75, blur: 10 }, { opacity: 1, y: 0, scale: 1, blur: 0 }, { delay, por: { transform: { resorte: RESORTE.pop }, opacity: { dur: 0.25 }, filter: { dur: 0.3 } } }),
  gelatina: (el, delay = 0) => animar(el, { scale: 0.95 }, { scale: 1 }, { delay, resorte: RESORTE.gelatina, tol: 0.01 }),
  /* mantener: el elemento queda invisible hasta que quien lo oculta llama a detener(el). */
  salida: (el, delay = 0, alFinal, mantener = false) => animar(el, { opacity: 1, scale: 1, blur: 0 }, { opacity: 0, scale: 0.98, blur: 8 }, { dur: 0.25, ease: 'inOut', delay, alFinal, mantener }),
  /* Regreso simétrico de lo que salió (mismo camino, al revés). */
  vuelta: (el, delay = 0) => animar(el, { opacity: 0, scale: 0.98, blur: 8 }, { opacity: 1, scale: 1, blur: 0 }, { dur: 0.4, ease: 'out', delay }),
  fila: (el, delay = 0) => animar(el, { opacity: 0, y: 10, blur: 8 }, { opacity: 1, y: 0, blur: 0 }, { dur: 0.4, ease: 'out', delay }),
  burbuja: (el, delay = 0) => animar(el, { opacity: 0, scale: 0.8, blur: 8 }, { opacity: 1, scale: 1, blur: 0 }, { delay, por: { transform: { resorte: RESORTE.indicador }, opacity: { dur: 0.25 }, filter: { dur: 0.3 } } }),
  titulo: (el, delay = 0) => animar(el, { opacity: 0, y: 8, blur: 4 }, { opacity: 1, y: 0, blur: 0 }, { dur: 0.3, ease: 'out', delay }),
  cruce: (el) => animar(el, { opacity: 0.55, blur: 4 }, { opacity: 1, blur: 0 }, { dur: 0.25, ease: 'out' }),
  pop: (el, delay = 0) => animar(el, { scale: 0.6 }, { scale: 1 }, { delay, resorte: RESORTE.pop, tol: 0.004 }),
  relleno: (el, delay = 0, dur = 0.7) => animar(el, { clip: 'inset(0 100% 0 0 round 999px)' }, { clip: 'inset(0 0% 0 0 round 999px)' }, { dur, ease: 'outExpo', delay }),
  dibujo: (el, delay = 0) => animar(el, { dash: 1, opacity: 0 }, { dash: 0, opacity: 1 }, { delay, por: { strokeDashoffset: { dur: 0.7, ease: 'out' }, opacity: { dur: 0.15 } } }),
  aro: (el, desde, delay = 0) => animar(el, { dash: desde }, { dash: 0 }, { dur: 0.9, ease: 'outExpo', delay }),
  /* Ventanas y popovers: se materializan (escala + blur juntos) y salen por el mismo camino. */
  materializar: (el, delay = 0) => animar(el, { opacity: 0, y: 8, scale: 0.96, blur: 8 }, { opacity: 1, y: 0, scale: 1, blur: 0 }, { delay, por: { transform: { resorte: RESORTE.suave, tol: 0.003 }, opacity: { dur: 0.22 }, filter: { dur: 0.28 } } }),
  desmaterializar: (el, alFinal, mantener = false) => animar(el, { opacity: 1, scale: 1, blur: 0 }, { opacity: 0, scale: 0.97, blur: 6 }, { dur: 0.18, ease: 'inOut', alFinal, mantener }),
  fundir: (el, de, a, dur = 0.22, delay = 0, alFinal) => animar(el, { opacity: de }, { opacity: a }, { dur, ease: de < a ? 'out' : 'inOut', delay, alFinal }),
};
function cascada(els, variante, delay = 0, gap = CASCADA.tarjetas) {
  els.forEach((el, i) => variante(el, delay + i * gap));
}
/* Badges y contadores fuera de un morph: si el número cambia, hace pop. */
function ponerTexto(el, txt) {
  if (!el || el.textContent === txt) return;
  const habia = el.textContent !== '';
  el.textContent = txt;
  if (habia) MOV.pop(el);
}

/* Number ticker: cuenta con curva expo-out; si el dato cambia, anima desde el valor que se ve. */
function formatoDe(el) {
  if (el && el.getAttribute('data-fmt') === 'h') return (v) => fmtH(v);
  if (el && el.getAttribute('data-fmt') === 'pct') return (v) => Math.round(v) + ' %';
  return (v) => Math.round(v).toLocaleString('es-CO');
}
function contar(el, hasta, op = {}) {
  if (!el) return;
  const formato = op.formato || formatoDe(el);
  cancelAnimationFrame(el._raf || 0);
  const desde = op.desde != null ? op.desde : (el._v != null ? el._v : 0);
  el._v = hasta;
  if (reducido() || desde === hasta) { el.textContent = formato(hasta); return; }
  const dur = (op.dur || 1.1) * 1000, t0 = performance.now() + (op.delay || 0) * 1000;
  el.textContent = formato(desde);
  const paso = (ahora) => {
    const t = Math.min(1, Math.max(0, (ahora - t0) / dur));
    el.textContent = formato(desde + (hasta - desde) * EASE.outExpo.fn(t));
    if (t < 1) el._raf = requestAnimationFrame(paso);
  };
  el._raf = requestAnimationFrame(paso);
}

/* Indicador activo compartido (como layoutId): una sola píldora viaja entre opciones con resorte,
   arranca desde donde se ve en ese instante y adapta su ancho al de la nueva opción. */
function moverIndicador(cont, activo, animarlo = true) {
  const ind = cont && cont.querySelector(':scope > .ind');
  if (!ind) return;
  if (!activo || !activo.offsetWidth) { ind.style.opacity = '0'; ind._pos = null; return; }
  const x = activo.offsetLeft, y = activo.offsetTop, w = activo.offsetWidth, h = activo.offsetHeight;
  const prev = ind._pos;
  if (prev && prev.x === x && prev.y === y && prev.w === w && prev.h === h) return;
  let cx = x, cy = y, cw = w;
  if (prev) {
    const corre = ind._anim && ind._anim.playState === 'running';
    if (corre) {
      const cs = getComputedStyle(ind);
      try { const mx = new DOMMatrixReadOnly(cs.transform === 'none' ? undefined : cs.transform); cx = mx.m41; cy = mx.m42; } catch (e) { cx = prev.x; cy = prev.y; }
      cw = parseFloat(cs.width) || prev.w;
      ind._anim.cancel();
    } else { cx = prev.x; cy = prev.y; cw = prev.w; }
  }
  ind.style.width = w + 'px';
  ind.style.height = h + 'px';
  ind.style.transform = `translate(${x}px, ${y}px)`;
  ind.style.opacity = '1';
  ind._pos = { x, y, w, h };
  if (!animarlo || !prev || (Math.abs(cx - x) < 0.5 && Math.abs(cy - y) < 0.5 && Math.abs(cw - w) < 0.5)) return;
  let marcos, tiempo;
  if (reducido()) {
    marcos = [{ transform: `translate(${cx}px, ${cy}px)`, width: cw + 'px' }, { transform: `translate(${x}px, ${y}px)`, width: w + 'px' }];
    tiempo = { duration: 150, easing: 'ease' };
  } else {
    const s = muestrasResorte(RESORTE.indicador, 0.002);
    marcos = s.v.map((p) => ({ transform: `translate(${(cx + (x - cx) * p).toFixed(2)}px, ${(cy + (y - cy) * p).toFixed(2)}px)`, width: Math.max(8, cw + (w - cw) * p).toFixed(2) + 'px' }));
    tiempo = { duration: s.dur, easing: 'linear' };
  }
  try { ind._anim = ind.animate(marcos, tiempo); } catch (e) { /* sin animación */ }
}
const vigiaIndicadores = typeof ResizeObserver === 'function' ? new ResizeObserver((ents) => {
  for (const en of ents) { const c = en.target; moverIndicador(c, c.querySelector('[aria-pressed="true"], [aria-selected="true"]'), false); }
}) : null;

/* Morph: actualiza el HTML de una zona sin reemplazar lo que no cambió. Así no se repiten las
   entradas al volver a pintar; lo nuevo entra, lo que se mueve viaja (FLIP) y lo que se va se difumina. */
function claveDe(n) { return n.nodeType === 1 ? n.getAttribute('data-k') : null; }
function morph(raiz, html, op = {}) {
  const tpl = document.createElement('template');
  tpl.innerHTML = html;
  let anima = op.animar !== false;
  /* Si las claves no cambian (mismo orden), no hay nada que entre, salga o viaje: no se mide nada. */
  if (anima) {
    const claves = (r) => Array.from(r.querySelectorAll('[data-k]'), (el) => el.getAttribute('data-k')).join('|');
    if (claves(tpl.content) === claves(raiz)) anima = 'igual';
  }
  const antes = new Map();
  if (anima === true) for (const el of raiz.querySelectorAll('[data-k]')) antes.set(el.getAttribute('data-k'), { el, r: el.getBoundingClientRect() });
  const ctx = { numeros: [], pops: [] };
  morphHijos(raiz, tpl.content, ctx);
  for (const [el, v] of ctx.numeros) {
    if (anima && el._v != null && el._v !== v) contar(el, v, { dur: 0.8 });
    else if (el._v !== v || !el._raf) { cancelAnimationFrame(el._raf || 0); el._raf = 0; el._v = v; el.textContent = formatoDe(el)(v); }
  }
  if (!anima) return { nuevos: [] };
  for (const el of ctx.pops) MOV.pop(el);
  if (anima !== true) return { nuevos: [] };
  const despues = new Map();
  for (const el of raiz.querySelectorAll('[data-k]')) despues.set(el.getAttribute('data-k'), el);
  if (!reducido()) {
    for (const [k, el] of despues) {
      const a = antes.get(k);
      if (!a || el.hasAttribute('data-quieto')) continue;
      const r = el.getBoundingClientRect();
      const dx = a.r.left - r.left, dy = a.r.top - r.top;
      if ((Math.abs(dx) > 1 || Math.abs(dy) > 1) && r.width) animar(el, { x: dx, y: dy }, { x: 0, y: 0 }, { resorte: RESORTE.indicador, tol: 0.003 });
    }
  }
  const nuevos = [];
  for (const [k, el] of despues) if (!antes.has(k)) nuevos.push(el);
  const tope = nuevos.filter((el) => !nuevos.some((o) => o !== el && o.contains(el)));
  if (op.alEntrar) tope.forEach((el, i) => op.alEntrar(el, i));
  if (op.alSalir !== false) {
    const idos = [];
    for (const [k, a] of antes) if (!despues.has(k) && !a.el.isConnected) idos.push(a);
    for (const a of idos) if (!idos.some((o) => o !== a && o.el.contains(a.el))) fantasma(a.el, a.r);
  }
  return { nuevos: tope };
}
function morphHijos(pv, pn, ctx) {
  const viejos = Array.from(pv.childNodes);
  const porClave = new Map();
  for (const n of viejos) { const k = claveDe(n); if (k) porClave.set(k, n); }
  const libres = viejos.filter((n) => !claveDe(n));
  let li = 0;
  const destino = [];
  for (const nn of Array.from(pn.childNodes)) {
    const k = claveDe(nn);
    let usado = null;
    if (k) {
      const v = porClave.get(k);
      if (v && v.nodeName === nn.nodeName) { porClave.delete(k); usado = v; }
    } else {
      let j = li;
      while (j < libres.length && (libres[j].nodeType !== nn.nodeType || libres[j].nodeName !== nn.nodeName)) j++;
      if (j < libres.length) { usado = libres[j]; li = j + 1; }
    }
    if (usado) { morphNodo(usado, nn, ctx); destino.push(usado); } else destino.push(nn);
  }
  const quedan = new Set(destino);
  for (const n of viejos) if (!quedan.has(n)) n.remove();
  for (let i = 0; i < destino.length; i++) {
    const n = destino[i];
    if (pv.childNodes[i] !== n) pv.insertBefore(n, pv.childNodes[i] || null);
  }
  for (const n of destino) if (n.nodeType === 1 && !n._morf) { const nums = n.matches('[data-num]') ? [n] : n.querySelectorAll('[data-num]'); for (const x of nums) { x._v = +x.getAttribute('data-num'); } }
}
function morphNodo(v, n, ctx) {
  if (v.nodeType !== 1) { if (v.nodeValue !== n.nodeValue) v.nodeValue = n.nodeValue; return; }
  v._morf = true;
  const popAntes = v.hasAttribute('data-pop') ? v.textContent : null;
  for (let i = v.attributes.length - 1; i >= 0; i--) { const at = v.attributes[i]; if (!n.hasAttribute(at.name)) v.removeAttribute(at.name); }
  for (const at of n.attributes) if (v.getAttribute(at.name) !== at.value) v.setAttribute(at.name, at.value);
  if (v.nodeName === 'INPUT' && (v.type === 'checkbox' || v.type === 'radio')) v.checked = n.hasAttribute('checked');
  if (v.hasAttribute('data-num')) { ctx.numeros.push([v, +v.getAttribute('data-num')]); return; }
  morphHijos(v, n, ctx);
  if (v.nodeName === 'SELECT' && document.activeElement !== v) { const o = Array.from(v.options).find((x) => x.hasAttribute('selected')); if (o) v.value = o.value; }
  if (popAntes != null && popAntes !== v.textContent) ctx.pops.push(v);
}
/* Lo que sale de una zona se copia en una capa fija y se difumina ahí, sin mover a los demás. */
function fantasma(el, r) {
  const capa = document.getElementById('capaFantasma');
  if (!capa || !r || !r.width || !r.height || reducido() || /^(TR|TD|TH|TBODY|THEAD|OPTION)$/.test(el.tagName)) return;
  if (r.bottom < 0 || r.top > innerHeight) return;
  const g = el.cloneNode(true);
  g.removeAttribute('data-k');
  g.removeAttribute('id');
  g.querySelectorAll('[id], [data-k]').forEach((x) => { x.removeAttribute('id'); x.removeAttribute('data-k'); });
  g.setAttribute('aria-hidden', 'true');
  g.classList.add('fantasma');
  Object.assign(g.style, { position: 'fixed', left: r.left + 'px', top: r.top + 'px', width: r.width + 'px', height: r.height + 'px', margin: '0', pointerEvents: 'none' });
  capa.appendChild(g);
  MOV.salida(g, 0, () => g.remove());
  setTimeout(() => g.remove(), 900);
}

const ANIM = { listo: false, firma: '', retiro: 0, cierre: null };

/* =====================================================================
   Estado
   ===================================================================== */
const S = {
  yo: null, esAdmin: false, usuarios: new Map(), yoCorreo: '', portal: false,
  conectado: false, sinDb: false, sinInstalar: false, motivo: '', cargando: true, desconexion: false,
  puedeEscribir: true, puedeSubir: false, puedeBorrar: false,
  v: null, desfase: 0, maxArchivoMb: 50, espacio: 0,
  proyectos: new Map(), notas: [], tiempos: [], actividad: [], cronos: new Map(),
  vista: ['lista', 'tareas'].includes(lsGet('vitrina.vista', 'tablero')) ? lsGet('vitrina.vista', 'tablero') : 'tablero',
  filtro: { q: '', quien: null, estado: null },
  detalle: null, tab: 'notas', verResueltas: false,
  detActividad: [], detVersiones: [], detToken: 0,
};

/* =====================================================================
   Lector de .zip (sin librerías: DecompressionStream del navegador)
   ===================================================================== */
const CP850 = 'ÇüéâäàåçêëèïîìÄÅÉæÆôöòûùÿÖÜø£Ø×ƒáíóúñÑªº¿®¬½¼¡«»░▒▓│┤ÁÂÀ©╣║╗╝¢¥┐└┴┬├─┼ãÃ╚╔╩╦╠═╬¤ðÐÊËÈıÍÎÏ┘┌█▄¦Ì▀ÓßÔÒõÕµþÞÚÛÙýÝ¯´­±‗¾¶§÷¸°¨·¹³²■ ';
function nombreZip(b, utf8) {
  if (utf8) return new TextDecoder('utf-8').decode(b);
  try { return new TextDecoder('utf-8', { fatal: true }).decode(b); } catch (e) { /* no es UTF-8 */ }
  let s = ''; for (const c of b) s += c < 128 ? String.fromCharCode(c) : CP850[c - 128]; return s;
}
async function leerZip(file) {
  const buf = new Uint8Array(await file.arrayBuffer());
  const dv = new DataView(buf.buffer, buf.byteOffset, buf.byteLength);
  let eocd = -1;
  for (let i = buf.length - 22; i >= Math.max(0, buf.length - 22 - 65535); i--) { if (dv.getUint32(i, true) === 0x06054b50) { eocd = i; break; } }
  if (eocd < 0) throw new Error('Ese archivo no parece un .zip válido.');
  let total = dv.getUint16(eocd + 10, true), cdOff = dv.getUint32(eocd + 16, true);
  if (total === 0xFFFF || cdOff === 0xFFFFFFFF) {
    const loc = eocd - 20;
    if (loc >= 0 && dv.getUint32(loc, true) === 0x07064b50) {
      const z64 = Number(dv.getBigUint64(loc + 8, true));
      if (dv.getUint32(z64, true) === 0x06064b50) { total = Number(dv.getBigUint64(z64 + 32, true)); cdOff = Number(dv.getBigUint64(z64 + 48, true)); }
    }
  }
  const entradas = [];
  let p = cdOff;
  for (let i = 0; i < total; i++) {
    if (p + 46 > buf.length || dv.getUint32(p, true) !== 0x02014b50) break;
    const flags = dv.getUint16(p + 8, true), metodo = dv.getUint16(p + 10, true);
    let csize = dv.getUint32(p + 20, true), usize = dv.getUint32(p + 24, true);
    const nlen = dv.getUint16(p + 28, true), xlen = dv.getUint16(p + 30, true), clen = dv.getUint16(p + 32, true);
    let lho = dv.getUint32(p + 42, true);
    const nb = buf.subarray(p + 46, p + 46 + nlen), extra = buf.subarray(p + 46 + nlen, p + 46 + nlen + xlen);
    let nombre = null;
    for (let q = 0; q + 4 <= extra.length;) {
      const id = extra[q] | (extra[q + 1] << 8), sz = extra[q + 2] | (extra[q + 3] << 8);
      const cuerpo = extra.subarray(q + 4, q + 4 + sz);
      if (id === 0x0001) {
        const bv = new DataView(cuerpo.buffer, cuerpo.byteOffset, cuerpo.byteLength); let o = 0;
        if (usize === 0xFFFFFFFF && o + 8 <= sz) { usize = Number(bv.getBigUint64(o, true)); o += 8; }
        if (csize === 0xFFFFFFFF && o + 8 <= sz) { csize = Number(bv.getBigUint64(o, true)); o += 8; }
        if (lho === 0xFFFFFFFF && o + 8 <= sz) { lho = Number(bv.getBigUint64(o, true)); }
      } else if (id === 0x7075 && sz > 5) {
        try { nombre = new TextDecoder('utf-8', { fatal: true }).decode(cuerpo.subarray(5)); } catch (e) { /* ignorar */ }
      }
      q += 4 + sz;
    }
    if (nombre == null) nombre = nombreZip(nb, flags & 0x800);
    entradas.push({ nombre, flags, metodo, csize, usize, lho });
    p += 46 + nlen + xlen + clen;
  }
  if (!entradas.length) throw new Error('El .zip está vacío o dañado.');
  return { buf, dv, entradas };
}
async function extraerZip(z, e) {
  const p = e.lho;
  if (z.dv.getUint32(p, true) !== 0x04034b50) throw new Error('Entrada dañada en el .zip: ' + e.nombre);
  const ini = p + 30 + z.dv.getUint16(p + 26, true) + z.dv.getUint16(p + 28, true);
  const datos = z.buf.subarray(ini, ini + e.csize);
  if (e.metodo === 0) return datos.slice();
  if (e.metodo === 8) {
    const out = await new Response(new Blob([datos]).stream().pipeThrough(new DecompressionStream('deflate-raw'))).arrayBuffer();
    return new Uint8Array(out);
  }
  throw new Error('Compresión no compatible en ' + e.nombre);
}

const TIPOS = {
  html: 'text/html', htm: 'text/html', xhtml: 'text/html', css: 'text/css', js: 'text/javascript', mjs: 'text/javascript', cjs: 'text/javascript',
  json: 'application/json', map: 'application/json', webmanifest: 'application/manifest+json', txt: 'text/plain', md: 'text/markdown', csv: 'text/csv', xml: 'application/xml',
  svg: 'image/svg+xml', png: 'image/png', jpg: 'image/jpeg', jpeg: 'image/jpeg', gif: 'image/gif', webp: 'image/webp', avif: 'image/avif', ico: 'image/x-icon', bmp: 'image/bmp',
  mp4: 'video/mp4', m4v: 'video/mp4', webm: 'video/webm', ogv: 'video/ogg', mov: 'video/quicktime', mp3: 'audio/mpeg', wav: 'audio/wav', ogg: 'audio/ogg', m4a: 'audio/mp4', aac: 'audio/aac',
  woff2: 'font/woff2', woff: 'font/woff', ttf: 'font/ttf', otf: 'font/otf', eot: 'application/vnd.ms-fontobject', pdf: 'application/pdf',
  wasm: 'application/wasm', glb: 'model/gltf-binary', gltf: 'model/gltf+json', jsx: 'text/plain', ts: 'text/plain', tsx: 'text/plain', vue: 'text/plain', scss: 'text/plain', sass: 'text/plain', less: 'text/plain',
};
const esHtml = (p) => /\.(x?html?)$/i.test(p);
const dirDe = (p) => { const i = String(p).lastIndexOf('/'); return i < 0 ? '' : String(p).slice(0, i + 1); };
function mimeDe(path) { const m = /\.([a-z0-9]+)$/i.exec(path); return (m && TIPOS[m[1].toLowerCase()]) || 'application/octet-stream'; }
function decodificar(u8) {
  if (u8.length >= 3 && u8[0] === 0xEF && u8[1] === 0xBB && u8[2] === 0xBF) return new TextDecoder('utf-8').decode(u8.subarray(3));
  if (u8.length >= 2 && u8[0] === 0xFF && u8[1] === 0xFE) return new TextDecoder('utf-16le').decode(u8.subarray(2));
  if (u8.length >= 2 && u8[0] === 0xFE && u8[1] === 0xFF) return new TextDecoder('utf-16be').decode(u8.subarray(2));
  try { return new TextDecoder('utf-8', { fatal: true }).decode(u8); } catch (e) { /* otra codificación */ }
  const cab = new TextDecoder('windows-1252').decode(u8.subarray(0, 2048));
  const m = /charset\s*=\s*["']?([\w-]+)/i.exec(cab);
  if (m) { try { return new TextDecoder(m[1]).decode(u8); } catch (e) { /* etiqueta desconocida */ } }
  return new TextDecoder('windows-1252').decode(u8);
}
function ordenPaginas(a, b) {
  const da = a.split('/').length, db = b.split('/').length;
  const ia = /(^|\/)index\.html?$/i.test(a) ? 0 : 1, ib = /(^|\/)index\.html?$/i.test(b) ? 0 : 1;
  return da - db || ia - ib || a.localeCompare(b);
}
function elegirEntrada(archivos, paginas) {
  const raiz = paginas.find(p => /^index\.html?$/i.test(p));
  if (raiz) {
    const txt = decodificar(archivos.find(f => f.p === raiz).bytes);
    if (/<script[^>]+src=["']\/?src\/main\.[jt]sx?["']/i.test(txt)) {
      const build = paginas.find(p => /^(dist|build|out)\/index\.html?$/i.test(p));
      if (build) return build;
    }
    return raiz;
  }
  const idx = paginas.filter(p => /(^|\/)index\.html?$/i.test(p)).sort(ordenPaginas);
  return idx[0] || paginas[0];
}
function tituloDe(f) {
  if (!f) return '';
  try { return new DOMParser().parseFromString(decodificar(f.bytes), 'text/html').title.trim().slice(0, 120); } catch (e) { return ''; }
}
async function prepararZip(file, alAvanzar) {
  if (typeof DecompressionStream === 'undefined') throw new Error('Este navegador no puede abrir archivos .zip. Actualízalo a una versión reciente.');
  if (file.size > 250 * 1048576) throw new Error('El .zip pesa más de 250 MB. Quita videos o carpetas que no se usen y vuelve a intentarlo.');
  const z = await leerZip(file);
  const omitidos = [];
  let lista = [];
  for (const e of z.entradas) {
    let n = e.nombre.replace(/\\/g, '/').replace(/^\/+/, '');
    try { n = n.normalize('NFC'); } catch (x) { /* sin normalizar */ }
    if (!n || n.endsWith('/')) continue;
    if (/(^|\/)(__MACOSX|\.git|\.svn|\.idea|\.vscode)\//.test(n) || /(^|\/)(\.DS_Store|Thumbs\.db|desktop\.ini)$/i.test(n) || /(^|\/)\._[^/]*$/.test(n)) continue;
    if (e.flags & 1) { omitidos.push({ p: n, r: 'protegido con contraseña' }); continue; }
    if (e.metodo !== 0 && e.metodo !== 8) { omitidos.push({ p: n, r: 'compresión no compatible' }); continue; }
    lista.push({ e, p: n });
  }
  if (!lista.length) throw new Error('El .zip no tiene archivos que se puedan usar.');
  while (lista.length && lista.every(x => x.p.includes('/'))) {
    const primero = lista[0].p.split('/')[0] + '/';
    if (!lista.every(x => x.p.startsWith(primero))) break;
    lista = lista.map(x => ({ ...x, p: x.p.slice(primero.length) }));
  }
  const usaNodeModules = lista.some(x => /\.html?$/i.test(x.p) && !x.p.includes('node_modules/') && false);
  const tieneHtml = lista.some(x => /\.html?$/i.test(x.p) && !/(^|\/)node_modules\//.test(x.p));
  if (!tieneHtml) throw new Error('El .zip no tiene ningún archivo .html.');
  const archivos = [];
  let total = 0, hechos = 0;
  const nm = lista.filter(x => /(^|\/)node_modules\//.test(x.p));
  let incluirNm = usaNodeModules;
  if (nm.length) {
    for (const x of lista) {
      if (!/\.html?$/i.test(x.p) || /(^|\/)node_modules\//.test(x.p)) continue;
      const b = await extraerZip(z, x.e);
      if (/node_modules\//.test(decodificar(b))) { incluirNm = true; break; }
    }
  }
  for (const x of lista) {
    if (!incluirNm && /(^|\/)node_modules\//.test(x.p)) continue;
    if (x.e.usize > 64 * 1048576) { omitidos.push({ p: x.p, r: 'pesa más de 64 MB' }); continue; }
    const bytes = await extraerZip(z, x.e);
    archivos.push({ p: x.p, bytes, m: mimeDe(x.p), s: bytes.length });
    total += bytes.length;
    hechos++;
    if (alAvanzar && hechos % 10 === 0) alAvanzar(hechos, lista.length);
  }
  if (nm.length && !incluirNm) omitidos.push({ p: 'node_modules/', r: `${nm.length} archivos de dependencias que las páginas no usan` });
  if (archivos.length > MAX_ARCHIVOS) throw new Error(`El proyecto tiene ${archivos.length} archivos. El máximo es ${MAX_ARCHIVOS}. Quita carpetas que no se usen.`);
  const paginas = archivos.filter(f => esHtml(f.p) && !/(^|\/)node_modules\//.test(f.p)).map(f => f.p).sort(ordenPaginas);
  const entrada = elegirEntrada(archivos, paginas);
  return { nombreZip: file.name, archivos, paginas, entrada, titulo: tituloDe(archivos.find(f => f.p === entrada)), total, omitidos };
}
function mapaArchivos(archivos) {
  const files = new Map();
  for (const f of archivos) files.set(f.p, { blob: new Blob([f.bytes], { type: f.m }), m: f.m, s: f.s });
  return files;
}

/* =====================================================================
   Motor de vista previa (corre DENTRO del iframe aislado)
   Recibe los archivos del .zip, reescribe las rutas de HTML/CSS/JS
   y escribe la página. No usa nada de esta página.
   ===================================================================== */
function zipfsEngine() {
  var empezado = false;
  window.addEventListener('message', function (ev) {
    if (ev.source !== window.parent || empezado) return;
    var d = ev.data;
    if (!d || d.type !== 'zipfs:load') return;
    empezado = true;
    construir(d).catch(function (err) {
      window.parent.postMessage({ type: 'zipfs:fatal', message: String((err && err.message) || err) }, '*');
    });
  });
  window.parent.postMessage({ type: 'zipfs:ready' }, '*');

  async function construir(d) {
    function post(type, data) { try { window.parent.postMessage(Object.assign({}, data || {}, { type: 'zipfs:' + type }), '*'); } catch (e) {} }
    function each(list, fn) { Array.prototype.forEach.call(list, fn); }
    var files = new Map(), lower = new Map(), texts = new Map(), missing = new Set();
    d.files.forEach(function (f) { files.set(f.p, f); lower.set(f.p.toLowerCase(), f.p); });
    var EXT = /^(?:[a-z][a-z0-9+.\-]*:|\/\/)/i;
    var TXT = /\.(x?html?|css|m?js|cjs|svg)$/i;
    var FONT = /^(font\/|application\/(font|x-font|vnd\.ms-fontobject))/;
    var MEDIA = /^(image|video|audio)\//;
    var SVGNS = 'http://www.w3.org/2000/svg';

    function decodeText(u8) {
      if (u8.length >= 3 && u8[0] === 0xEF && u8[1] === 0xBB && u8[2] === 0xBF) return new TextDecoder('utf-8').decode(u8.subarray(3));
      try { return new TextDecoder('utf-8', { fatal: true }).decode(u8); } catch (e) {}
      var head = new TextDecoder('windows-1252').decode(u8.subarray(0, 2048));
      var m = /charset\s*=\s*["']?([\w-]+)/i.exec(head);
      if (m) { try { return new TextDecoder(m[1]).decode(u8); } catch (e) {} }
      return new TextDecoder('windows-1252').decode(u8);
    }
    await Promise.all(d.files.map(function (f) {
      if (!TXT.test(f.p)) return null;
      return f.b.arrayBuffer().then(function (buf) { texts.set(f.p, decodeText(new Uint8Array(buf))); });
    }));

    function probeScript(src) {
      return new Promise(function (res) {
        var done = false, s = document.createElement('script');
        window.__zfProbe = 0;
        function fin() { if (!done) { done = true; res(window.__zfProbe === 1); } }
        s.onload = fin; s.onerror = fin; setTimeout(fin, 2500);
        try { s.src = src; } catch (e) { return res(false); }
        document.head.appendChild(s);
      });
    }
    function probeImg() {
      return new Promise(function (res) {
        var bin = atob('R0lGODlhAQABAIAAAAAAAP///yH5BAEAAAAALAAAAAABAAEAAAIBRAA7'), u8 = new Uint8Array(bin.length), done = false;
        for (var i = 0; i < bin.length; i++) u8[i] = bin.charCodeAt(i);
        var img = new Image();
        function fin(v) { if (!done) { done = true; res(v); } }
        img.onload = function () { fin(true); }; img.onerror = function () { fin(false); }; setTimeout(function () { fin(false); }, 2500);
        img.src = URL.createObjectURL(new Blob([u8], { type: 'image/gif' }));
      });
    }
    var pr = d.probe && typeof d.probe === 'object' ? d.probe : null;
    var blobJs = pr ? !!pr.blobJs : await probeScript(URL.createObjectURL(new Blob(['window.__zfProbe=1;'], { type: 'text/javascript' })));
    var dataJs = pr ? !!pr.dataJs : (blobJs ? false : await probeScript('data:text/javascript,window.__zfProbe%3D1%3B'));
    var blobImg = pr ? !!pr.blobImg : await probeImg();

    function toDataUrl(f) { return new Promise(function (res, rej) { var r = new FileReader(); r.onload = function () { res(r.result); }; r.onerror = function () { rej(r.error); }; r.readAsDataURL(new Blob([f.b], { type: f.m })); }); }
    var dataUrls = new Map(), objUrls = new Map();
    await Promise.all(d.files.filter(function (f) { return FONT.test(f.m) || (!blobImg && MEDIA.test(f.m)); }).map(function (f) { return toDataUrl(f).then(function (u) { dataUrls.set(f.p, u); }); }));
    function objUrl(key, make) { var u = objUrls.get(key); if (!u) { u = URL.createObjectURL(make()); objUrls.set(key, u); } return u; }
    function assetUrl(p) { return dataUrls.get(p) || objUrl('a:' + p, function () { var f = files.get(p); return new Blob([f.b], { type: f.m }); }); }
    function jsUrl(p) { return objUrl('j:' + p, function () { return new Blob([texts.get(p) || ''], { type: 'text/javascript;charset=utf-8' }); }); }

    function dirname(p) { var i = p.lastIndexOf('/'); return i < 0 ? '' : p.slice(0, i + 1); }
    function norm(p) { var out = []; p.split('/').forEach(function (s) { if (!s || s === '.') return; if (s === '..') out.pop(); else out.push(s); }); return out.join('/'); }
    function find(p) { if (!p) return null; if (files.has(p)) return p; return lower.get(p.toLowerCase()) || null; }
    function hashOnly(sfx) { var i = (sfx || '').indexOf('#'); return i < 0 ? '' : sfx.slice(i); }
    var siteRoot = typeof d.root === 'string' ? d.root : '';
    function resolveRef(raw, baseDir, quiet) {
      if (raw == null) return null;
      var s = String(raw).trim();
      if (!s || s.charAt(0) === '#' || EXT.test(s)) return null;
      var cut = s.search(/[?#]/), clean = cut < 0 ? s : s.slice(0, cut), sfx = cut < 0 ? '' : s.slice(cut);
      try { clean = decodeURIComponent(clean); } catch (e) {}
      try { clean = clean.normalize('NFC'); } catch (e) {}
      clean = clean.replace(/\\/g, '/');
      var rooted = clean.charAt(0) === '/';
      var dirLike = clean === '' || /\/$/.test(clean);
      /* Rutas "/algo": desde la carpeta de la página de inicio (p. ej. dist/), luego la raíz del .zip y las carpetas superiores */
      var bases = rooted ? [siteRoot, ''] : [baseDir, ''];
      if (rooted) { var parts = baseDir.split('/').filter(Boolean); for (var k = parts.length; k > 0; k--) bases.push(parts.slice(0, k).join('/') + '/'); }
      var seen = {};
      for (var i = 0; i < bases.length; i++) {
        var b = bases[i];
        if (seen[b]) continue; seen[b] = 1;
        var full = norm(b + clean);
        var cands = dirLike ? [full ? full + '/index.html' : 'index.html', full ? full + '/index.htm' : 'index.htm'] : [full, full + '.html', full + '/index.html'];
        for (var j = 0; j < cands.length; j++) { var h = find(cands[j]); if (h) return { path: h, suffix: sfx }; }
      }
      if (rooted) { var f2 = norm(clean); if (f2.indexOf('/') > 0) { var h2 = find(f2.slice(f2.indexOf('/') + 1)); if (h2) return { path: h2, suffix: sfx }; } }
      if (!quiet) missing.add(clean.slice(0, 200));
      return null;
    }

    var URL_RE = /url\(\s*(?:"([^"]*)"|'([^']*)'|([^)"'\s][^)]*?))\s*\)/gi;
    var IMPORT_RE = /@import\s+(?:url\(\s*)?(?:"([^"]*)"|'([^']*)'|([^\s"';)]+))\s*\)?\s*([^;]*);/gi;
    function cssUrls(css, baseDir) {
      return String(css).replace(URL_RE, function (m, a, b, c) {
        var ref = a != null ? a : (b != null ? b : c);
        if (!ref || /^\s*(data:|blob:|#|about:)/i.test(ref)) return m;
        var r = resolveRef(ref, baseDir);
        return r ? 'url("' + assetUrl(r.path) + hashOnly(r.suffix) + '")' : m;
      });
    }
    function processCss(css, baseDir, depth) {
      depth = depth || 0;
      var parts = [];
      var outer = String(css).replace(IMPORT_RE, function (m, a, b, c, media) {
        var ref = a != null ? a : (b != null ? b : c);
        var r = resolveRef(ref, baseDir, true);
        if (!r || depth > 6 || !texts.has(r.path)) return m;
        var inner = processCss(texts.get(r.path), dirname(r.path), depth + 1);
        media = (media || '').trim();
        parts.push(media && !/^all$/i.test(media) ? '@media ' + media + '{\n' + inner + '\n}' : inner);
        return '\u0000ZIPFS' + (parts.length - 1) + '\u0000';
      });
      outer = cssUrls(outer, baseDir).replace(/\u0000ZIPFS(\d+)\u0000/g, function (m, i) { return parts[+i]; });
      if (depth === 0) {
        var hoisted = [];
        outer = outer.replace(/@charset\s+[^;]+;/gi, '').replace(IMPORT_RE, function (m) { hoisted.push(m); return ''; });
        outer = (hoisted.length ? hoisted.join('\n') + '\n' : '') + outer;
        outer = outer.replace(/<\/(style)/gi, '<\\/$1');
      }
      return outer;
    }

    var MOD_RE = /(\bimport\s*(?:[\w$*{}\s,]+?\s*from\s*)?|\bexport\s*(?:\*\s*(?:as\s+[\w$]+\s*)?|\{[^}]*\}\s*)from\s*)(["'])([^"'\n]+)\2/g;
    var DYN_RE = /(\bimport\s*\(\s*)(["'])([^"'\n]+)\2(\s*\))/g;
    var modSrc = new Map(), modRefs = new Set();
    function spec(s, baseDir) { if (!/^\.{0,2}\//.test(s)) return s; var r = resolveRef(s, baseDir); if (!r) return s; modRefs.add(r.path); return '@zipfs/' + r.path; }
    function rewriteModule(code, baseDir) {
      return String(code).replace(MOD_RE, function (m, pre, q, s) { return pre + q + spec(s, baseDir) + q; })
        .replace(DYN_RE, function (m, pre, q, s, post) { return pre + q + spec(s, baseDir) + q + post; });
    }
    function modSource(p) { if (!modSrc.has(p)) modSrc.set(p, rewriteModule(texts.get(p) || '', dirname(p))); return modSrc.get(p); }
    function modUrl(p) {
      if (blobJs) return objUrl('m:' + p, function () { return new Blob([modSource(p)], { type: 'text/javascript;charset=utf-8' }); });
      return 'data:text/javascript;charset=utf-8,' + encodeURIComponent(modSource(p));
    }
    function safeJs(code) { return String(code).replace(/<\/(script)/gi, '<\\/$1').replace(/<\!--/g, '<\\!--'); }

    /* Si la página no permite scripts blob: ni data:, los módulos ES se convierten
       a scripts clásicos que se registran en un cargador propio (window.__zipfsDefine). */
    var modFallback = !(blobJs || dataJs);
    var userMap = null;
    function baseDirUrl() { var b = String(document.baseURI || '').replace(/[?#].*$/, ''); return b.slice(0, b.lastIndexOf('/') + 1); }
    function userResolve(spec) {
      if (!userMap || !userMap.imports) return null;
      if (typeof userMap.imports[spec] === 'string') return userMap.imports[spec];
      var best = null;
      Object.keys(userMap.imports).forEach(function (k) { if (k.slice(-1) === '/' && spec.indexOf(k) === 0 && (!best || k.length > best.length)) best = k; });
      return best ? userMap.imports[best] + spec.slice(best.length) : null;
    }
    function specToId(spec, baseDir) {
      if (/^\.{0,2}\//.test(spec)) { var r = resolveRef(spec, baseDir, true); return r ? { id: r.path } : null; }
      if (EXT.test(spec)) return { url: spec };
      var m = userResolve(spec);
      if (m) { if (EXT.test(m)) return { url: m }; var r2 = resolveRef(m, baseDir, true); return r2 ? { id: r2.path } : null; }
      return null;
    }
    var IMP_STMT = /\bimport\s*(?:([\w$]+)\s*(?:,\s*)?)?(?:\*\s*as\s+([\w$]+)\s*)?(?:\{([^}]*)\}\s*)?from\s*(["'])([^"'\n]+)\4\s*;?|\bimport\s*(["'])([^"'\n]+)\6\s*;?/g;
    function esmToDefine(code, id, baseDir) {
      var deps = [], ext = [], exp = [], n = 0;
      var meta = baseDirUrl() + id.slice(4).replace(/#m\d+$/, '');
      function key(spec, dynamic) {
        var t = specToId(spec, baseDir);
        if (!t) return JSON.stringify(spec);
        if (t.url) { if (!dynamic && ext.indexOf(t.url) < 0) ext.push(t.url); return JSON.stringify(t.url); }
        if (deps.indexOf('zip:' + t.id) < 0) deps.push('zip:' + t.id);
        return JSON.stringify('zip:' + t.id);
      }
      function list(txt, fn) { String(txt).split(',').forEach(function (part) { part = part.trim(); if (!part) return; var mm = part.split(/\s+as\s+/); fn(mm[0].trim(), (mm[1] || mm[0]).trim()); }); }
      var out = String(code)
        .replace(/\bimport\.meta\.url\b/g, JSON.stringify(meta))
        .replace(/\bimport\.meta\b/g, '({url:' + JSON.stringify(meta) + '})')
        .replace(/\bimport\s*\(\s*(["'])([^"'\n]+)\1\s*\)/g, function (m, q, s) { return '__imp(' + key(s, true) + ')'; })
        .replace(/\bimport\s*\(/g, '__imp(')
        .replace(IMP_STMT, function (m, def, ns, named, q, src, q2, src2) {
          if (src2 != null) return '__req(' + key(src2) + ');';
          var v = '__i' + (n++), s = 'const ' + v + '=__req(' + key(src) + ');';
          if (def) s += 'const ' + def + '=' + v + '.default;';
          if (ns) s += 'const ' + ns + '=' + v + ';';
          if (named) list(named, function (a, b) { s += 'const ' + b + '=' + v + '[' + JSON.stringify(a) + '];'; });
          return s;
        })
        .replace(/\bexport\s*\*\s*as\s+([\w$]+)\s*from\s*(["'])([^"'\n]+)\2\s*;?/g, function (m, ns, q, src) { var k = key(src); return '__def(__exp,' + JSON.stringify(ns) + ',function(){return __req(' + k + ');});'; })
        .replace(/\bexport\s*\*\s*from\s*(["'])([^"'\n]+)\1\s*;?/g, function (m, q, src) { return '__star(__exp,__req(' + key(src) + '));'; })
        .replace(/\bexport\s*\{([^}]*)\}\s*from\s*(["'])([^"'\n]+)\2\s*;?/g, function (m, names, q, src) {
          var v = '__r' + (n++), s = 'const ' + v + '=__req(' + key(src) + ');';
          list(names, function (a, b) { s += '__def(__exp,' + JSON.stringify(b) + ',function(){return ' + v + '[' + JSON.stringify(a) + '];});'; });
          return s;
        })
        .replace(/\bexport\s*\{([^}]*)\}\s*;?/g, function (m, names) { list(names, function (a, b) { exp.push([b, a]); }); return ''; })
        .replace(/\bexport\s+default\s+(async\s+function\s*\*?|function\s*\*?|class)\s+([\w$]+)/g, function (m, kw, name) { exp.push(['default', name]); return kw + ' ' + name; })
        .replace(/\bexport\s+default\s+/g, '__exp.default=')
        .replace(/\bexport\s+(async\s+function\s*\*?|function\s*\*?|class|const|let|var)\s+([\w$]+)/g, function (m, kw, name) { exp.push([name, name]); return kw + ' ' + name; });
      var head = exp.map(function (e) { return '__def(__exp,' + JSON.stringify(e[0]) + ',function(){return ' + e[1] + ';});'; }).join('');
      return { text: '__zipfsDefine(' + JSON.stringify(id) + ',function(__req,__exp,__imp,__def,__star){"use strict";' + head + '\n' + out + '\n});', deps: deps, ext: ext };
    }

    var ASSETY = /\.(png|jpe?g|gif|webp|avif|svg|bmp|ico|mp4|webm|ogv|mp3|wav|ogg|m4a|json|pdf|woff2?|ttf|otf)(?:[?#].*)?$/i;
    function buildPage(path) {
      var dir = dirname(path);
      var doc = new DOMParser().parseFromString(texts.get(path) || '', 'text/html');
      var baseEl = doc.querySelector('base[href]');
      if (baseEl) { var bh = String(baseEl.getAttribute('href') || '').trim(); if (bh && !EXT.test(bh)) { var nd = norm(bh.charAt(0) === '/' ? bh : dir + bh); dir = nd ? nd + '/' : ''; } }
      each(doc.querySelectorAll('base'), function (el) { el.remove(); });
      each(doc.querySelectorAll('meta[http-equiv]'), function (el) { var v = String(el.getAttribute('http-equiv') || '').toLowerCase(); if (v === 'refresh' || v === 'content-security-policy') el.remove(); });

      function rw(el, attr) { var v = el.getAttribute(attr); if (v == null || /^\s*(data:|blob:)/i.test(v)) return; var r = resolveRef(v, dir); if (r) el.setAttribute(attr, assetUrl(r.path) + hashOnly(r.suffix)); }
      function rwSet(el, attr) {
        var v = el.getAttribute(attr); if (!v || /data:/i.test(v)) return;
        el.setAttribute(attr, v.split(',').map(function (part) { var m = part.trim().match(/^(\S+)(\s+.*)?$/); if (!m) return part; var r = resolveRef(m[1], dir); return (r ? assetUrl(r.path) : m[1]) + (m[2] || ''); }).join(', '));
      }
      var sprites = new Set();
      function inlineUse(el) {
        var attr = el.hasAttribute('href') ? 'href' : 'xlink:href';
        var v = el.getAttribute(attr); if (!v || v.charAt(0) === '#') return;
        var r = resolveRef(v, dir); if (!r) return;
        var frag = hashOnly(r.suffix); if (!frag) { el.setAttribute(attr, assetUrl(r.path)); return; }
        if (!sprites.has(r.path) && texts.has(r.path)) {
          sprites.add(r.path);
          var holder = doc.createElement('div');
          holder.setAttribute('style', 'position:absolute;width:0;height:0;overflow:hidden');
          holder.setAttribute('aria-hidden', 'true');
          holder.innerHTML = texts.get(r.path).replace(/<\?xml[^>]*>/i, '').replace(/<!DOCTYPE[^>]*>/i, '');
          var host = doc.body || doc.documentElement;
          host.insertBefore(holder, host.firstChild);
        }
        el.setAttribute(attr, frag);
      }
      each(doc.querySelectorAll('*'), function (el) {
        var tag = String(el.localName).toLowerCase();
        if (el.hasAttribute('style')) el.setAttribute('style', cssUrls(el.getAttribute('style'), dir));
        if (tag === 'img' || tag === 'source') { rw(el, 'src'); rwSet(el, 'srcset'); }
        else if (tag === 'video') { rw(el, 'src'); rw(el, 'poster'); }
        else if (tag === 'audio' || tag === 'track' || tag === 'embed') rw(el, 'src');
        else if (tag === 'input' && String(el.getAttribute('type')).toLowerCase() === 'image') rw(el, 'src');
        else if (tag === 'object') rw(el, 'data');
        else if (tag === 'image' || tag === 'feimage') { rw(el, 'href'); rw(el, 'xlink:href'); }
        else if (tag === 'use') inlineUse(el);
        for (var j = 0; j < el.attributes.length; j++) {
          var at = el.attributes[j];
          if (at.name.indexOf('data-') === 0 && ASSETY.test(at.value) && !/^\s*(data:|blob:)/i.test(at.value)) {
            var r = resolveRef(at.value, dir, true);
            if (r) el.setAttribute(at.name, assetUrl(r.path) + hashOnly(r.suffix));
          }
        }
      });

      each(doc.querySelectorAll('link[href]'), function (el) {
        var rel = ' ' + String(el.getAttribute('rel') || '').toLowerCase() + ' ';
        var as = String(el.getAttribute('as') || '').toLowerCase();
        var sheet = rel.indexOf(' stylesheet ') >= 0 || (rel.indexOf(' preload ') >= 0 && as === 'style');
        var icon = rel.indexOf('icon') >= 0;
        var r = resolveRef(el.getAttribute('href'), dir, !sheet && !icon);
        if (!r) return;
        if (sheet) {
          if (rel.indexOf(' alternate ') >= 0 || !texts.has(r.path)) { el.remove(); return; }
          var st = doc.createElement('style');
          var media = el.getAttribute('media');
          if (media && !(el.hasAttribute('onload') && /^print$/i.test(media.trim()))) st.setAttribute('media', media);
          st.setAttribute('data-zipfs', r.path);
          st.textContent = processCss(texts.get(r.path) || '', dirname(r.path));
          el.setAttribute('data-zipfs-href', r.path);
          el.removeAttribute('href'); el.removeAttribute('onload'); el.removeAttribute('integrity');
          el.setAttribute('rel', 'stylesheet');
          el.parentNode.insertBefore(st, el.nextSibling);
        } else if (icon) el.setAttribute('href', assetUrl(r.path));
        else el.remove();
      });
      each(doc.querySelectorAll('style'), function (el) { if (!el.hasAttribute('data-zipfs')) el.textContent = processCss(el.textContent, dir); });

      var endQueue = [], moduleUsed = false, modEntries = [], inlineN = 0;
      userMap = null;
      each(doc.querySelectorAll('script[type="importmap" i]'), function (el) {
        try { var m = JSON.parse(el.textContent || '{}'); userMap = userMap ? { imports: Object.assign({}, userMap.imports, m.imports), scopes: Object.assign({}, userMap.scopes, m.scopes) } : m; } catch (e) {}
        el.remove();
      });
      each(doc.querySelectorAll('script'), function (el) {
        var type = String(el.getAttribute('type') || '').trim().toLowerCase();
        var classic = !type || /^(text|application)\/(x-)?(java|ecma)script$/.test(type);
        var isMod = type === 'module';
        var src = el.getAttribute('src');
        if (src == null) {
          if (isMod) {
            moduleUsed = true;
            if (modFallback) { modEntries.push({ id: 'zip:' + path + '#m' + (inlineN++), code: el.textContent, base: dir }); el.remove(); }
            else el.textContent = safeJs(rewriteModule(el.textContent, dir));
          }
          return;
        }
        var r = resolveRef(src, dir, !classic && !isMod);
        if (!r) {
          if (classic && !blobJs && el.hasAttribute('defer') && !el.hasAttribute('async')) { el.removeAttribute('defer'); el.remove(); endQueue.push(el); }
          return;
        }
        el.removeAttribute('integrity');
        if (isMod) {
          moduleUsed = true;
          if (modFallback) { modEntries.push({ id: 'zip:' + r.path }); el.remove(); }
          else { modRefs.add(r.path); el.setAttribute('src', modUrl(r.path)); }
          return;
        }
        if (!classic) return;
        if (blobJs) { el.setAttribute('src', jsUrl(r.path)); return; }
        var later = el.hasAttribute('defer') || el.hasAttribute('async');
        ['src', 'defer', 'async', 'crossorigin'].forEach(function (a) { el.removeAttribute(a); });
        el.textContent = safeJs(texts.get(r.path) || '') + '\n//# sourceURL=' + encodeURI(r.path);
        if (later) { el.remove(); endQueue.push(el); }
      });
      if (modFallback && modEntries.length) {
        var defined = new Map();
        var defineMod = function (id, code, base) {
          if (defined.has(id)) return;
          var t = esmToDefine(code, id, base);
          defined.set(id, t);
          var s = doc.createElement('script');
          s.textContent = safeJs(t.text) + '\n//# sourceURL=' + encodeURI(id.slice(4));
          endQueue.push(s);
          t.deps.forEach(function (dep) { var p = dep.slice(4); if (texts.has(p)) defineMod(dep, texts.get(p), dirname(p)); });
        };
        var allExt = function (id, seen, acc) {
          if (seen.has(id)) return acc; seen.add(id);
          var t = defined.get(id); if (!t) return acc;
          t.ext.forEach(function (u) { if (acc.indexOf(u) < 0) acc.push(u); });
          t.deps.forEach(function (dd) { allExt(dd, seen, acc); });
          return acc;
        };
        modEntries.forEach(function (m) { var p = m.id.slice(4); defineMod(m.id, m.code != null ? m.code : (texts.get(p) || ''), m.base != null ? m.base : dirname(p)); });
        modEntries.forEach(function (m) { var run = doc.createElement('script'); run.textContent = '__zipfsRun(' + JSON.stringify(m.id) + ',' + JSON.stringify(allExt(m.id, new Set(), [])) + ');'; endQueue.push(run); });
      }
      var head = doc.head;
      if ((moduleUsed && !modFallback) || userMap) {
        var imports = {}, userLocal = {};
        if (userMap && userMap.imports) Object.keys(userMap.imports).forEach(function (k) {
          var v = userMap.imports[k], r = typeof v === 'string' ? resolveRef(v, dir, true) : null;
          if (r && !modFallback) { modRefs.add(r.path); userLocal[k] = r.path; } else imports[k] = v;
        });
        if (!modFallback) {
          var cola = Array.from(modRefs), hechos = new Set();
          while (cola.length) { var mp = cola.shift(); if (hechos.has(mp) || !texts.has(mp)) continue; hechos.add(mp); modSource(mp); modRefs.forEach(function (q) { if (!hechos.has(q)) cola.push(q); }); }
          hechos.forEach(function (p) { imports['@zipfs/' + p] = modUrl(p); });
          Object.keys(userLocal).forEach(function (k) { imports[k] = modUrl(userLocal[k]); });
        }
        var im = doc.createElement('script');
        im.setAttribute('type', 'importmap');
        im.textContent = JSON.stringify({ imports: imports, scopes: (userMap && userMap.scopes) || {} }).replace(/</g, '\\u003c');
        head.insertBefore(im, head.firstChild);
      }
      var shim = doc.createElement('script');
      shim.textContent = '(' + d.shim + ')();';
      head.insertBefore(shim, head.firstChild);
      endQueue.forEach(function (el) { doc.body.appendChild(el); });
      var dt = doc.doctype;
      var dtTxt = dt ? '<!DOCTYPE ' + dt.name + (dt.publicId ? ' PUBLIC "' + dt.publicId + '"' + (dt.systemId ? ' "' + dt.systemId + '"' : '') : (dt.systemId ? ' SYSTEM "' + dt.systemId + '"' : '')) + '>' : '';
      return { html: dtTxt + doc.documentElement.outerHTML, dir: dir };
    }

    var built = buildPage(d.page);
    var Z = {
      files: files, page: d.page, dir: built.dir, hash: d.hash || '', storage: d.storage || {},
      post: post, assetUrl: assetUrl, hashOnly: hashOnly, blobJs: blobJs,
      resolve: function (raw) { return resolveRef(raw, Z.dir, true); },
      resolveFrom: function (raw, baseDir) { return resolveRef(raw, baseDir, true); },
      lookup: function (raw) {
        if (raw == null) return null;
        var s = String(raw).trim();
        if (!s || /^(blob|data|javascript|mailto|tel|sms|about):/i.test(s)) return null;
        if (EXT.test(s)) {
          var base = String(document.baseURI || '').replace(/[?#].*$/, '');
          var bdir = base.slice(0, base.lastIndexOf('/') + 1);
          var om = /^[a-z][a-z0-9+.\-]*:\/\/[^\/]+/i.exec(bdir), origin = om ? om[0] : '';
          if (/^\/\//.test(s)) s = (base.split(':')[0] || 'https') + ':' + s;
          if (bdir && s.indexOf(bdir) === 0) s = s.slice(bdir.length);
          else if (origin && s.indexOf(origin + '/') === 0) s = s.slice(origin.length);
          else return null;
        }
        return resolveRef(s, Z.dir, true);
      },
      cssUrls: function (t) { return cssUrls(t, Z.dir); },
      cssFile: function (p) { return processCss(texts.get(p) || '', dirname(p)); },
      jsText: function (p) { return texts.get(p); },
      jsUrl: jsUrl
    };
    try { Object.defineProperty(window, '__zipfs', { value: Z, configurable: true, enumerable: false }); } catch (e) { window.__zipfs = Z; }
    post('built', { mode: blobJs ? 'blob' : (dataJs ? 'data' : 'inline'), probe: { blobJs: blobJs, dataJs: dataJs, blobImg: blobImg }, missing: Array.from(missing).slice(0, 80) });
    document.open();
    document.write(built.html);
    document.close();
  }
}

/* Se inyecta como primer script de cada página del proyecto. */
function zipfsShim() {
  var Z = window.__zipfs;
  if (!Z) return;
  var post = Z.post, SVGNS = 'http://www.w3.org/2000/svg';
  function desc(x) { try { if (x && x.message) return String(x.message); if (typeof x === 'object') return JSON.stringify(x).slice(0, 300); return String(x); } catch (e) { return String(x); } }
  function abs(u) { try { return new URL(String(u), document.baseURI).href; } catch (e) { return String(u); } }

  /* Almacenamiento: el iframe aislado no tiene localStorage ni cookies propias */
  try {
    var memStore = function (seed, onChange) {
      var data = Object.assign(Object.create(null), seed || {});
      var api = {
        getItem: function (k) { k = String(k); return k in data ? data[k] : null; },
        setItem: function (k, v) { data[String(k)] = String(v); onChange(data); },
        removeItem: function (k) { delete data[String(k)]; onChange(data); },
        clear: function () { Object.keys(data).forEach(function (k) { delete data[k]; }); onChange(data); },
        key: function (i) { return Object.keys(data)[i] || null; }
      };
      return new Proxy(api, {
        get: function (t, k) { if (k === 'length') return Object.keys(data).length; if (k in t) return t[k]; return typeof k === 'string' && k in data ? data[k] : undefined; },
        set: function (t, k, v) { if (k in t) return true; data[String(k)] = String(v); onChange(data); return true; },
        deleteProperty: function (t, k) { delete data[String(k)]; onChange(data); return true; },
        has: function (t, k) { return k in t || k in data; },
        ownKeys: function () { return Object.keys(data); },
        getOwnPropertyDescriptor: function (t, k) { return k in data ? { value: data[k], enumerable: true, configurable: true, writable: true } : undefined; }
      });
    };
    var pendiente = false;
    var local = memStore(Z.storage.local, function (data) {
      if (pendiente) return;
      pendiente = true;
      Promise.resolve().then(function () { pendiente = false; post('storage', { local: Object.assign({}, data) }); });
    });
    var session = memStore(null, function () {});
    Object.defineProperty(window, 'localStorage', { configurable: true, enumerable: true, get: function () { return local; } });
    Object.defineProperty(window, 'sessionStorage', { configurable: true, enumerable: true, get: function () { return session; } });
    var jar = Object.assign(Object.create(null), Z.storage.cookies || {});
    Object.defineProperty(document, 'cookie', {
      configurable: true,
      get: function () { return Object.keys(jar).map(function (k) { return k + '=' + jar[k]; }).join('; '); },
      set: function (v) {
        var raw = String(v), first = raw.split(';')[0], i = first.indexOf('=');
        if (i < 0) return;
        var k = first.slice(0, i).trim();
        if (/max-age=\s*-?0\b|expires=[^;]*1970/i.test(raw)) delete jar[k]; else jar[k] = first.slice(i + 1).trim();
        post('storage', { cookies: Object.assign({}, jar) });
      }
    });
  } catch (e) {}

  /* history solo acepta cambios de #hash en un iframe srcdoc */
  try {
    ['pushState', 'replaceState'].forEach(function (k) {
      var o = history[k];
      history[k] = function (st, t) { try { return o.apply(history, arguments); } catch (e) { try { return o.call(history, st, t); } catch (e2) {} } };
    });
  } catch (e) {}

  /* Avisos para el panel */
  var budget = 60;
  function report(type, data) { if (budget-- > 0) post(type, data); }
  window.addEventListener('error', function (e) {
    var el = e.target;
    if (el && el !== window && el.nodeType === 1) {
      var u = el.getAttribute('src') || el.getAttribute('href') || el.getAttribute('data');
      if (u && !/^\s*(blob|data):/i.test(u)) report('missing', { url: String(u).slice(0, 300) });
      return;
    }
    report('error', { message: String(e.message || 'Error'), file: String(e.filename || '').replace(/^[a-z]+:\/\/[^\/]+\//i, '').slice(0, 120), line: e.lineno || 0 });
  }, true);
  window.addEventListener('unhandledrejection', function (e) { report('error', { message: 'Promesa sin manejar: ' + desc(e.reason) }); });
  try {
    ['error', 'warn'].forEach(function (lvl) {
      var o = console[lvl];
      console[lvl] = function () { try { report('console', { level: lvl, message: Array.prototype.map.call(arguments, desc).join(' ').slice(0, 500) }); } catch (x) {} return o.apply(console, arguments); };
    });
  } catch (e) {}
  document.addEventListener('securitypolicyviolation', function (e) {
    var u = String(e.blockedURI || '');
    if (u && Z.lookup(u)) return;
    report('blocked', { url: u.slice(0, 300), what: String(e.effectiveDirective || e.violatedDirective || '') });
  });
  window.alert = function (m) { post('alert', { message: String(m == null ? '' : m).slice(0, 500) }); };
  window.confirm = function (m) { post('alert', { message: String(m == null ? '' : m).slice(0, 500) }); return true; };
  window.prompt = function (m, v) { post('alert', { message: String(m == null ? '' : m).slice(0, 500) }); return v == null ? '' : String(v); };
  window.open = function (u) { if (u) post('external', { url: abs(u) }); return null; };

  /* Rutas del proyecto → archivos del .zip */
  function mapUrl(v) { if (v == null) return v; var s = String(v); if (/^\s*(blob:|data:|#)/i.test(s)) return v; var r = Z.resolve(s); return r ? Z.assetUrl(r.path) + Z.hashOnly(r.suffix) : v; }
  function mapSet(v) { if (!v || /data:/i.test(v)) return v; return String(v).split(',').map(function (part) { var m = part.trim().match(/^(\S+)(\s+.*)?$/); return m ? mapUrl(m[1]) + (m[2] || '') : part; }).join(', '); }
  function mapCss(v) { return typeof v === 'string' && /url\(/i.test(v) ? Z.cssUrls(v) : v; }
  var setAttr = Element.prototype.setAttribute, getAttr = Element.prototype.getAttribute;
  function runLater(el) {
    var p = el.__zipfsCode; if (!p) return; el.__zipfsCode = null;
    var s = document.createElement('script');
    s.textContent = (Z.jsText(p) || '') + '\n//# sourceURL=' + encodeURI(p);
    (document.head || document.documentElement).appendChild(s);
    setTimeout(function () { el.dispatchEvent(new Event('load')); }, 0);
  }
  function scriptSrc(el, v, set) {
    var r = Z.resolve(v);
    if (!r || !/\.(m?js|cjs)$/i.test(r.path) || Z.jsText(r.path) == null) return set(el, v);
    if (Z.blobJs) return set(el, Z.jsUrl(r.path));
    el.__zipfsCode = r.path;
    if (el.isConnected) runLater(el);
  }
  function applyCss(el) {
    var p = el.__zipfsCss; if (!p || !el.parentNode) return; el.__zipfsCss = null;
    var st = el.nextElementSibling;
    if (!st || st.localName !== 'style' || !st.hasAttribute('data-zipfs')) { st = document.createElement('style'); setAttr.call(st, 'data-zipfs', p); el.parentNode.insertBefore(st, el.nextSibling); }
    st.textContent = Z.cssFile(p);
    var media = getAttr.call(el, 'media'); if (media) setAttr.call(st, 'media', media);
    setTimeout(function () { el.dispatchEvent(new Event('load')); }, 0);
  }
  function linkHref(el, v, set) {
    var r = Z.resolve(v);
    if (r && /\.css$/i.test(r.path)) { setAttr.call(el, 'data-zipfs-href', r.path); el.__zipfsCss = r.path; if (el.isConnected) applyCss(el); return; }
    if (r && /icon/i.test(String(getAttr.call(el, 'rel') || ''))) return set(el, Z.assetUrl(r.path));
    return set(el, v);
  }
  function hook(proto, prop, fn) {
    var dsc = proto && Object.getOwnPropertyDescriptor(proto, prop);
    if (!dsc || !dsc.set) return;
    Object.defineProperty(proto, prop, { configurable: true, enumerable: dsc.enumerable, get: dsc.get, set: function (v) { return fn.call(this, v, dsc.set); } });
  }
  function plain(map) { return function (v, set) { return set.call(this, map(v)); }; }
  try {
    hook(HTMLImageElement.prototype, 'src', plain(mapUrl));
    hook(HTMLImageElement.prototype, 'srcset', plain(mapSet));
    hook(HTMLSourceElement.prototype, 'src', plain(mapUrl));
    hook(HTMLSourceElement.prototype, 'srcset', plain(mapSet));
    hook(HTMLMediaElement.prototype, 'src', plain(mapUrl));
    hook(HTMLVideoElement.prototype, 'poster', plain(mapUrl));
    hook(HTMLScriptElement.prototype, 'src', function (v, set) { return scriptSrc(this, v, function (el, x) { set.call(el, x); }); });
    hook(HTMLLinkElement.prototype, 'href', function (v, set) { return linkHref(this, v, function (el, x) { set.call(el, x); }); });
    Element.prototype.setAttribute = function (name, value) {
      var n = String(name).toLowerCase(), tag = this.localName;
      try {
        if (n === 'src' && tag === 'script') return scriptSrc(this, value, function (el, x) { setAttr.call(el, 'src', x); });
        if (n === 'href' && tag === 'link') return linkHref(this, value, function (el, x) { setAttr.call(el, 'href', x); });
        if (n === 'src' || n === 'poster' || (n === 'data' && tag === 'object') || ((n === 'href' || n === 'xlink:href') && this.namespaceURI === SVGNS)) value = mapUrl(value);
        else if (n === 'srcset') value = mapSet(value);
        else if (n === 'style') value = mapCss(String(value));
      } catch (e) {}
      return setAttr.call(this, name, value);
    };
    var cssProto = Object.getPrototypeOf(document.documentElement.style);
    ['background', 'backgroundImage', 'background-image', 'borderImage', 'borderImageSource', 'listStyle', 'listStyleImage', 'maskImage', 'webkitMaskImage', 'content', 'cssText'].forEach(function (p) {
      var proto = cssProto, dsc = null;
      while (proto && !(dsc = Object.getOwnPropertyDescriptor(proto, p))) proto = Object.getPrototypeOf(proto);
      if (dsc && dsc.set) Object.defineProperty(proto, p, { configurable: true, enumerable: dsc.enumerable, get: dsc.get, set: function (v) { return dsc.set.call(this, mapCss(v)); } });
    });
    var setProp = CSSStyleDeclaration.prototype.setProperty;
    CSSStyleDeclaration.prototype.setProperty = function (n, v, pr) { return setProp.call(this, n, mapCss(v), pr); };
    var insRule = CSSStyleSheet.prototype.insertRule;
    CSSStyleSheet.prototype.insertRule = function (rule, i) { return insRule.call(this, mapCss(rule), i); };
    var NativeAudio = window.Audio;
    if (NativeAudio) { window.Audio = function (src) { var a = new NativeAudio(); if (src !== undefined) a.src = src; return a; }; window.Audio.prototype = NativeAudio.prototype; }
  } catch (e) {}

  /* Elementos que el proyecto crea o cambia después de cargar */
  var ATTRS = ['src', 'srcset', 'poster', 'style', 'href'];
  function fixAttr(el, a) {
    if (!el || el.nodeType !== 1) return;
    var tag = el.localName;
    if (tag === 'script' || tag === 'link' || tag === 'a' || tag === 'area' || tag === 'iframe' || tag === 'base') return;
    if (a === 'href' && el.namespaceURI !== SVGNS) return;
    var v = getAttr.call(el, a); if (v == null) return;
    var nv = a === 'style' ? mapCss(v) : (a === 'srcset' ? mapSet(v) : mapUrl(v));
    if (nv !== v) setAttr.call(el, a, nv);
  }
  function visit(el) {
    if (el.__zipfsCode) runLater(el);
    if (el.__zipfsCss) applyCss(el);
    if (el.localName === 'style' && !el.hasAttribute('data-zipfs') && !el.__zipfsSeen) {
      el.__zipfsSeen = true;
      var t = el.textContent; if (/url\(/i.test(t)) { var nt = Z.cssUrls(t); if (nt !== t) el.textContent = nt; }
    }
    for (var i = 0; i < ATTRS.length; i++) if (el.hasAttribute(ATTRS[i])) fixAttr(el, ATTRS[i]);
  }
  try {
    new MutationObserver(function (recs) {
      for (var i = 0; i < recs.length; i++) {
        var r = recs[i];
        if (r.type === 'attributes') { fixAttr(r.target, r.attributeName); continue; }
        for (var j = 0; j < r.addedNodes.length; j++) {
          var n = r.addedNodes[j];
          if (n.nodeType !== 1) continue;
          visit(n);
          if (n.firstElementChild) { var all = n.querySelectorAll('[src],[srcset],[poster],[style],style,image,use,script,link'); for (var k = 0; k < all.length; k++) visit(all[k]); }
        }
      }
    }).observe(document, { subtree: true, childList: true, attributes: true, attributeFilter: ATTRS });
  } catch (e) {}

  /* fetch y XMLHttpRequest a archivos del .zip */
  try {
    var nativeFetch = window.fetch;
    if (nativeFetch) window.fetch = function (input, init) {
      try {
        var raw = typeof input === 'string' ? input : (input && typeof input.url === 'string' ? input.url : String(input));
        var method = String((init && init.method) || (input && input.method) || 'GET').toUpperCase();
        var r = method === 'GET' || method === 'HEAD' ? (Z.resolve(raw) || Z.lookup(raw)) : null;
        if (r) { var f = Z.files.get(r.path); return Promise.resolve(new Response(method === 'HEAD' ? null : f.b, { status: 200, statusText: 'OK', headers: { 'Content-Type': f.m } })); }
      } catch (e) {}
      return nativeFetch.apply(this, arguments);
    };
    var XP = XMLHttpRequest.prototype, xOpen = XP.open, xSend = XP.send;
    XP.open = function (method, url) {
      var r = null;
      try { if (!method || /^(get|head)$/i.test(method)) r = Z.resolve(url) || Z.lookup(url); } catch (e) {}
      this.__zipfs = r;
      if (r) { var args = Array.prototype.slice.call(arguments); args[1] = 'data:text/plain,'; args[2] = true; return xOpen.apply(this, args); }
      return xOpen.apply(this, arguments);
    };
    XP.send = function () {
      var r = this.__zipfs;
      if (!r) return xSend.apply(this, arguments);
      var xhr = this, f = Z.files.get(r.path), rt = xhr.responseType || '';
      f.b.arrayBuffer().then(function (buf) {
        var text = null, resp;
        if (rt === 'arraybuffer') resp = buf;
        else if (rt === 'blob') resp = f.b;
        else {
          text = new TextDecoder().decode(buf);
          if (rt === 'json') { try { resp = JSON.parse(text); } catch (e) { resp = null; } }
          else if (rt === 'document') resp = new DOMParser().parseFromString(text, /xml/.test(f.m) ? 'application/xml' : 'text/html');
          else resp = text;
        }
        function def(k, v) { try { Object.defineProperty(xhr, k, { configurable: true, get: function () { return v; } }); } catch (e) {} }
        def('readyState', 4); def('status', 200); def('statusText', 'OK'); def('response', resp); def('responseURL', '');
        if (rt === '' || rt === 'text') def('responseText', text);
        if (rt === 'document') def('responseXML', resp);
        xhr.getResponseHeader = function (h) { return /^content-type$/i.test(h) ? f.m : null; };
        xhr.getAllResponseHeaders = function () { return 'content-type: ' + f.m + '\r\n'; };
        xhr.dispatchEvent(new Event('readystatechange'));
        var n = buf.byteLength;
        ['load', 'loadend'].forEach(function (t) { xhr.dispatchEvent(new ProgressEvent(t, { lengthComputable: true, loaded: n, total: n })); });
      });
    };
  } catch (e) {}

  /* Cargador de módulos ES convertidos (cuando la página no admite scripts blob: ni data:) */
  try {
    var MODS = Object.create(null), DONE = Object.create(null);
    var defGet = function (o, k, g) { try { Object.defineProperty(o, k, { enumerable: true, configurable: true, get: g }); } catch (e) {} };
    var star = function (o, src) { Object.keys(src).forEach(function (k) { if (k !== 'default' && !Object.prototype.hasOwnProperty.call(o, k)) defGet(o, k, function () { return src[k]; }); }); };
    var makeImp = function (base) {
      return function (spec) {
        var s = String(spec);
        return new Promise(function (res, rej) {
          try {
            if (MODS[s] || DONE[s]) return res(modReq(s));
            if (s.indexOf('zip:') !== 0 && !/^(https?:)?\/\//i.test(s)) {
              var dir = base.slice(4).replace(/#m\d+$/, ''); dir = dir.slice(0, dir.lastIndexOf('/') + 1);
              var r = Z.resolveFrom(s, dir);
              if (r && MODS['zip:' + r.path]) return res(modReq('zip:' + r.path));
            }
            if (/^(https?:)?\/\//i.test(s)) return import(s).then(res, rej);
            rej(new Error('Módulo no disponible en la vista previa: ' + s));
          } catch (e) { rej(e); }
        });
      };
    };
    var modReq = function (id) {
      if (DONE[id]) return DONE[id];
      var fn = MODS[id];
      if (!fn) throw new Error('Módulo no disponible en la vista previa: ' + id);
      var exp = DONE[id] = {};
      fn(modReq, exp, makeImp(id), defGet, star);
      return exp;
    };
    window.__zipfsDefine = function (id, fn) { MODS[id] = fn; };
    window.__zipfsRun = function (id, ext) {
      if (!ext || !ext.length) { modReq(id); return; }
      Promise.all(ext.map(function (u) { return import(u).then(function (ns) { DONE[u] = ns; }); }))
        .then(function () { modReq(id); })
        .catch(function (e) { setTimeout(function () { throw e; }); });
    };
  } catch (e) {}

  /* Enlaces, anclas, formularios y navegación */
  function goHash(id) {
    if (!id) { try { window.scrollTo({ top: 0, behavior: 'smooth' }); } catch (e) { window.scrollTo(0, 0); } return; }
    var dec = id; try { dec = decodeURIComponent(id); } catch (e) {}
    var t = document.getElementById(dec) || document.getElementsByName(dec)[0];
    var y0 = window.scrollY;
    try { location.hash = id; } catch (e) {}
    if (t) {
      try { t.scrollIntoView(); } catch (e) {}
      setTimeout(function () { if (window.scrollY === y0 && Math.abs(t.getBoundingClientRect().top) > 4) { try { t.scrollIntoView(); } catch (e) {} } }, 80);
    }
  }
  function navTo(r) {
    var hash = Z.hashOnly(r.suffix).slice(1);
    if (r.path === Z.page) { goHash(hash); return; }
    if (/\.(x?html?)$/i.test(r.path)) post('nav', { path: r.path, hash: hash });
    else post('file', { path: r.path });
  }
  window.addEventListener('click', function (e) {
    if (e.defaultPrevented || e.button !== 0) return;
    var a = e.target && e.target.closest ? e.target.closest('a[href], area[href]') : null;
    if (!a) return;
    var raw = String(a.getAttribute('href') || '').trim();
    if (/^javascript:/i.test(raw)) return;
    e.preventDefault();
    if (!raw) return;
    if (raw.charAt(0) === '#') { goHash(raw.slice(1)); return; }
    if (/^(mailto|tel|sms|whatsapp):/i.test(raw)) { post('external', { url: raw }); return; }
    var local = Z.resolve(raw) || (/^([a-z][a-z0-9+.\-]*:)?\/\//i.test(raw) ? Z.lookup(abs(raw)) : null);
    if (local) { navTo(local); return; }
    if (/^([a-z][a-z0-9+.\-]*:)?\/\//i.test(raw)) { post('external', { url: abs(raw) }); return; }
    post('missing', { url: raw.slice(0, 300) });
  });
  window.addEventListener('submit', function (e) {
    if (e.defaultPrevented) return;
    e.preventDefault();
    var f = e.target, action = f && f.getAttribute ? String(f.getAttribute('action') || '') : '';
    var r = action ? Z.resolve(action) : null;
    if (r && /\.html?$/i.test(r.path) && String(f.method || 'get').toLowerCase() === 'get') { navTo(r); return; }
    post('form', { action: action.slice(0, 300) });
  });
  try {
    if (window.navigation && typeof navigation.addEventListener === 'function') {
      navigation.addEventListener('navigate', function (e) {
        try {
          if (e.hashChange || e.downloadRequest || !e.cancelable) return;
          if (e.navigationType === 'reload' || e.navigationType === 'traverse') return;
          var url = String((e.destination && e.destination.url) || '');
          if (/^about:srcdoc/i.test(url)) return;
          var base = String(document.baseURI || '').replace(/#.*$/, '');
          e.preventDefault();
          if (url.replace(/#.*$/, '') === base) { goHash(url.indexOf('#') >= 0 ? url.slice(url.indexOf('#') + 1) : ''); return; }
          var r = Z.lookup(url);
          if (r) navTo(r); else if (/^https?:/i.test(url)) post('external', { url: url });
        } catch (x) {}
      });
    }
  } catch (e) {}

  function sendTitle() { post('title', { title: String(document.title || '') }); }
  document.addEventListener('DOMContentLoaded', function () { sendTitle(); if (Z.hash) goHash(Z.hash); });
  window.addEventListener('load', function () { sendTitle(); post('loaded', {}); });
}

const SHIM_SRC = zipfsShim.toString();
const LOADER = '<!doctype html><html><head><meta charset="utf-8"><style>html,body{margin:0;height:100%;background:#fff}body{display:grid;place-items:center;font:13px system-ui,sans-serif;color:#7a8290}</style></head><body><div>Abriendo el proyecto…</div><script>(' + zipfsEngine.toString() + ')();<\/script></body></html>';

/* =====================================================================
   Visor (lado del panel)
   ===================================================================== */
const almacenProyecto = new Map();
const V = {
  iframe: null, files: null, lista: [], paginas: [], pagina: '', hash: '', clave: '', manifiesto: null, verId: null,
  arrancado: false, temporizador: 0, problemas: [], vistos: new Set(), titulo: '', modo: '',
  disp: DISP[lsGet('vitrina.disp', '')] ? lsGet('vitrina.disp', '') : (window.innerWidth < 760 ? 'movil' : 'escritorio'),
  init() {
    this.stage = $('#vStage'); this.box = $('#vBox'); this.msg = $('#vMsg');
    new ResizeObserver(() => this.ajustar()).observe(this.stage);
    window.addEventListener('message', (ev) => {
      if (!this.iframe || ev.source !== this.iframe.contentWindow) return;
      const d = ev.data;
      if (!d || typeof d.type !== 'string' || d.type.indexOf('zipfs:') !== 0) return;
      this.recibir(d.type.slice(6), d);
    });
    $('#vDisp').addEventListener('click', (e) => {
      const b = e.target.closest('[data-disp]'); if (!b) return;
      const viejo = $('#vDisp [aria-pressed="true"]');
      this.disp = b.dataset.disp; lsSet('vitrina.disp', this.disp); this.pintarBarra(); this.ajustar();
      if (viejo !== b) { MOV.cruce(b); if (viejo) MOV.cruce(viejo); if (this.iframe && !this.box.hidden) MOV.materializar(this.box); }
    });
    $('#vPagina').addEventListener('change', (e) => this.ir(e.target.value));
    $('#vRecargar').addEventListener('click', () => { if (this.files) this.ir(this.pagina, this.hash); });
    $('#vAmpliar').addEventListener('click', () => { const d = $('#detalle'); d.classList.toggle('expand'); this.pintarBarra(); requestAnimationFrame(() => this.ajustar()); });
    $('#vProblemas').addEventListener('click', (e) => { e.stopPropagation(); const p = $('#vPop'); if (p.hidden || p._cerrando) { this.pintarProblemas(); abrirPopover(p); } else cerrarPopover(p); });
    document.addEventListener('click', (e) => { const p = $('#vPop'); if (!p.hidden && !p.contains(e.target)) cerrarPopover(p); });
    if (vigiaIndicadores) vigiaIndicadores.observe($('#vDisp'));
    this.pintarBarra();
  },
  limpiar() {
    clearTimeout(this.temporizador); clearTimeout(this.tRevelar); this.nuevo = false; this.box.style.opacity = '';
    if (this.iframe) { this.iframe.remove(); this.iframe = null; }
    this.files = null; this.lista = []; this.paginas = []; this.manifiesto = null; this.verId = null;
    this.box.hidden = true; $('#vPop').hidden = true;
  },
  mensaje(html) { this.msg.innerHTML = html; this.msg.hidden = false; },
  cargando(txt) { this.box.hidden = true; this.mensaje(`<div class="v-card"><div class="spinner" aria-hidden="true"></div><p>${esc(txt)}</p></div>`); },
  error(txt) { this.box.hidden = true; this.mensaje(`<div class="v-card">${ic('alert')}<h3>No se pudo mostrar</h3><p>${esc(txt)}</p></div>`); },
  vacio() {
    if (this.iframe) { this.iframe.remove(); this.iframe = null; }
    this.files = null; this.box.hidden = true;
    this.mensaje(`<div class="v-card">${ic('box')}<h3>Este proyecto aún no tiene archivos</h3><p>Sube el .zip con el HTML del proyecto para verlo aquí.</p>${S.puedeSubir ? '<button type="button" class="btn btn-ink btn-sm" data-accion="subir-version">Subir .zip</button>' : ''}</div>`);
    this.pintarBarra();
  },
  cargar({ files, paginas, pagina, hash, clave, manifiesto, verId, raiz }) {
    this.files = files; this.paginas = paginas.filter(p => files.has(p)); this.clave = clave || ''; this.manifiesto = manifiesto || null; this.verId = verId || null;
    this.raiz = typeof raiz === 'string' ? raiz : dirDe(pagina || '');
    this.lista = Array.from(files, ([p, f]) => ({ p, b: f.blob, m: f.m }));
    this.nuevo = !reducido();
    if (this.nuevo) this.box.style.opacity = '0';
    if (!almacenProyecto.has(this.clave)) almacenProyecto.set(this.clave, { local: {}, cookies: {} });
    this.ir(files.has(pagina) ? pagina : this.paginas[0], hash);
  },
  ir(pagina, hash) {
    if (!this.files || !this.files.has(pagina)) return;
    this.pagina = pagina; this.hash = hash || ''; this.titulo = ''; this.problemas = []; this.vistos = new Set(); this.arrancado = false;
    clearTimeout(this.temporizador);
    if (this.iframe) this.iframe.remove();
    const f = document.createElement('iframe');
    f.setAttribute('sandbox', 'allow-scripts allow-forms');
    f.setAttribute('title', 'Vista previa de ' + pagina);
    f.setAttribute('referrerpolicy', 'no-referrer');
    f.srcdoc = LOADER;
    f.style.opacity = '0';
    this.box.appendChild(f);
    this.iframe = f;
    this.msg.hidden = true; this.box.hidden = false;
    this.temporizador = setTimeout(() => { if (!this.arrancado) this.error('La vista previa no arrancó. Recarga la página del panel o prueba en Chrome, Edge o Firefox recientes.'); }, 9000);
    this.ajustar(); this.pintarBarra(); pintarDetalleContexto();
  },
  recibir(t, d) {
    switch (t) {
      case 'ready':
        this.arrancado = true; clearTimeout(this.temporizador);
        this.iframe.contentWindow.postMessage({ type: 'zipfs:load', files: this.lista, page: this.pagina, hash: this.hash, root: this.raiz || '', probe: this.probe, storage: almacenProyecto.get(this.clave) || {}, shim: SHIM_SRC }, '*');
        clearTimeout(this.tRevelar); this.tRevelar = setTimeout(() => this.revelar(), 1500);
        break;
      case 'built':
        this.modo = String(d.mode || '');
        if (d.probe && typeof d.probe === 'object') this.probe = { blobJs: !!d.probe.blobJs, dataJs: !!d.probe.dataJs, blobImg: !!d.probe.blobImg };
        if (Array.isArray(d.missing)) d.missing.forEach(u => this.problema('missing', String(u)));
        this.revelar();
        break;
      case 'title': this.titulo = String(d.title || '').slice(0, 140); this.pintarBarra(); break;
      case 'nav': { const p = String(d.path || ''); if (this.files && this.files.has(p) && esHtml(p)) this.ir(p, String(d.hash || '').slice(0, 200)); break; }
      case 'external': avisoExterno(String(d.url || '')); break;
      case 'file': { const p = String(d.path || ''); if (this.files && this.files.has(p)) toast(`La página enlaza al archivo ${p}. Lo ves en la pestaña Archivos.`); break; }
      case 'form': toast('Se envió un formulario dentro de la vista previa. Aquí no se manda a ningún lado.'); break;
      case 'alert': toast('La página mostró un aviso: «' + String(d.message || '').slice(0, 220) + '»'); break;
      case 'storage': {
        const a = almacenProyecto.get(this.clave); if (!a) break;
        try { if (d.local && typeof d.local === 'object' && JSON.stringify(d.local).length < 400000) a.local = d.local; if (d.cookies && typeof d.cookies === 'object' && JSON.stringify(d.cookies).length < 20000) a.cookies = d.cookies; } catch (e) { /* ignorar */ }
        break;
      }
      case 'missing': this.problema('missing', String(d.url || '')); break;
      case 'blocked': this.problema('blocked', String(d.url || ''), String(d.what || '')); break;
      case 'error': this.problema('error', String(d.message || ''), d.file ? `${String(d.file)}${d.line ? ':' + (Number(d.line) || '') : ''}` : ''); break;
      case 'console': if (d.level === 'error') this.problema('console', String(d.message || '')); break;
      case 'fatal': this.error('El motor de vista previa falló: ' + String(d.message || '')); break;
    }
  },
  /* La página entra con un fundido cuando ya está armada; una versión nueva además se materializa. */
  revelar() {
    clearTimeout(this.tRevelar);
    const f = this.iframe;
    if (!f || f.style.opacity !== '0') return;
    MOV.fundir(f, 0, 1, 0.22, 0, () => { f.style.opacity = ''; });
    if (this.nuevo) { this.nuevo = false; this.box.style.opacity = ''; MOV.materializar(this.box); }
  },
  problema(tipo, texto, extra = '') {
    texto = texto.slice(0, 300);
    if (!texto || (tipo === 'blocked' && /^(inline|eval)$/.test(texto))) return;
    const k = tipo + '|' + texto;
    if (this.vistos.has(k) || this.problemas.length >= 80) return;
    this.vistos.add(k); this.problemas.push({ tipo, texto, extra });
    this.pintarBarra();
    if (!$('#vPop').hidden) this.pintarProblemas();
  },
  pintarProblemas() {
    const grupos = { missing: [], externo: [], error: [] };
    for (const p of this.problemas) {
      if (p.tipo === 'missing') (/^(https?:)?\/\//i.test(p.texto) ? grupos.externo : grupos.missing).push(p);
      else if (p.tipo === 'blocked') grupos.externo.push(p);
      else grupos.error.push(p);
    }
    let h = '';
    if (grupos.missing.length) h += `<h4>No están en el .zip</h4><ul>${grupos.missing.map(p => `<li>${ic('file')}<span class="mono">${esc(p.texto)}</span></li>`).join('')}</ul>`;
    if (grupos.error.length) h += `<h4>Errores de JavaScript</h4><ul>${grupos.error.map(p => `<li>${ic('code')}<span>${esc(p.texto)}${p.extra ? ` <small class="mono">${esc(p.extra)}</small>` : ''}</span></li>`).join('')}</ul>`;
    if (grupos.externo.length) h += `<h4>Recursos externos que no cargan aquí</h4><ul>${grupos.externo.map(p => `<li>${ic('blocked')}<span class="mono">${esc(p.texto)}</span></li>`).join('')}</ul><p class="muted" style="margin:0">Dentro de la vista previa solo cargan los archivos del .zip, Google Fonts y scripts de cdnjs, jsDelivr, unpkg, cdn.tailwindcss.com y code.jquery.com. En la web publicada sí cargarán.</p>`;
    if (!h) h = '<p class="muted" style="margin:0">No se detectaron problemas en esta página.</p>';
    $('#vPop').innerHTML = h;
  },
  pintarBarra() {
    const sel = $('#vPagina');
    const opciones = this.paginas.length ? this.paginas : [];
    sel.innerHTML = opciones.map(p => `<option value="${esc(p)}"${p === this.pagina ? ' selected' : ''}>${esc(p)}</option>`).join('') || '<option>Sin páginas</option>';
    sel.disabled = !this.files;
    sel.title = this.titulo ? `${this.pagina} · ${this.titulo}` : this.pagina;
    $$('#vDisp [data-disp]').forEach(b => b.setAttribute('aria-pressed', String(b.dataset.disp === this.disp)));
    moverIndicador($('#vDisp'), $('#vDisp [aria-pressed="true"]'), !$('#detalle').hidden);
    const exp = $('#detalle').classList.contains('expand');
    const ba = $('#vAmpliar'); ba.innerHTML = ic(exp ? 'shrink' : 'expand'); ba.title = exp ? 'Reducir la vista previa' : 'Ampliar la vista previa'; ba.setAttribute('aria-label', ba.title);
    const bp = $('#vProblemas');
    const n = this.problemas.length, errores = this.problemas.filter(p => p.tipo === 'error' || p.tipo === 'console').length;
    bp.hidden = !this.files;
    bp.classList.toggle('err', errores > 0);
    bp.innerHTML = n ? `${ic('alert')}${n} ${n === 1 ? 'aviso' : 'avisos'}` : `${ic('check')}Sin avisos`;
    if (!n) bp.classList.remove('probs'); else bp.classList.add('probs');
  },
  ajustar() {
    if (!this.iframe || this.box.hidden) return;
    const r = this.stage.getBoundingClientRect();
    const d = DISP[this.disp];
    this.box.className = 'dev dev-' + this.disp;
    if (!d.w || r.width < 40) {
      Object.assign(this.box.style, { left: '0px', top: '0px', width: r.width + 'px', height: r.height + 'px', borderWidth: '0px' });
      Object.assign(this.iframe.style, { width: r.width + 'px', height: r.height + 'px', transform: 'none' });
      $('#vZoom').textContent = '100%';
      return;
    }
    const pad = r.width < 600 ? 10 : 18, bz = d.bezel;
    const s = Math.max(0.1, Math.min(1, (r.width - pad * 2 - bz * 2) / d.w, (r.height - pad * 2 - bz * 2) / d.h));
    const bw = Math.round(d.w * s) + bz * 2, bh = Math.round(d.h * s) + bz * 2;
    Object.assign(this.box.style, { left: Math.round((r.width - bw) / 2) + 'px', top: Math.max(pad, Math.round((r.height - bh) / 2)) + 'px', width: bw + 'px', height: bh + 'px', borderWidth: bz + 'px' });
    Object.assign(this.iframe.style, { width: d.w + 'px', height: d.h + 'px', transform: `scale(${s})` });
    $('#vZoom').textContent = Math.round(s * 100) + '%';
  },
};
function avisoExterno(url) {
  url = url.slice(0, 500);
  if (/^https?:\/\//i.test(url)) toast({ texto: 'La página quiere abrir un enlace externo:', enlace: url });
  else if (/^(mailto|tel|sms|whatsapp):/i.test(url)) toast('La página quiere abrir: ' + url);
}

/* =====================================================================
   Avisos flotantes
   ===================================================================== */
function toast(m) {
  const o = typeof m === 'string' ? { texto: m } : m;
  const el = document.createElement('div');
  el.className = 'toast';
  const tx = document.createElement('div'); tx.className = 'tx'; tx.textContent = o.texto;
  if (o.enlace) { const a = document.createElement('a'); a.href = o.enlace; a.target = '_blank'; a.rel = 'noopener noreferrer'; a.textContent = (o.enlace.length > 70 ? o.enlace.slice(0, 70) + '…' : o.enlace) + ' ↗'; tx.appendChild(a); }
  const x = document.createElement('button'); x.type = 'button'; x.setAttribute('aria-label', 'Cerrar aviso'); x.innerHTML = ic('x');
  x.addEventListener('click', () => quitarToast(el));
  el.append(tx, x);
  const cont = $('#toasts'); cont.appendChild(el);
  while (cont.children.length > 4) cont.firstElementChild.remove();
  animar(el, { opacity: 0, y: 14, scale: 0.96, blur: 6 }, { opacity: 1, y: 0, scale: 1, blur: 0 }, { por: { transform: { resorte: RESORTE.pop }, opacity: { dur: 0.2 }, filter: { dur: 0.25 } } });
  setTimeout(() => quitarToast(el), o.enlace ? 9000 : 6000);
}
function quitarToast(el) {
  if (!el.isConnected || el._yendo) return;
  el._yendo = true;
  MOV.desmaterializar(el, () => el.remove());
  setTimeout(() => el.remove(), 600);
}

/* =====================================================================
   Conexión con el servidor (api.php y la base de datos MySQL)
   ===================================================================== */
const API = 'api.php';
class ErrorApi extends Error {
  constructor(mensaje, estado, datos) { super(mensaje); this.estado = estado || 0; this.datos = datos || null; this.codigo = (datos && datos.codigo) || ''; }
}
function textoErrorHttp(st) {
  if (st === 404) return 'No se encontró el archivo api.php en el servidor. Revisa que se hayan subido todos los archivos del panel.';
  if (st === 403) return 'El servidor rechazó la solicitud (error 403). Si pasa al subir un .zip, pide al hosting revisar ModSecurity para esta carpeta.';
  if (st === 413) return 'El servidor rechazó el envío por tamaño (error 413).';
  if (st === 500) return 'El servidor tuvo un error (500). Revisa el registro de errores de PHP en el cPanel.';
  if (st === 502 || st === 503 || st === 504) return `El servidor no está disponible (error ${st}). Inténtalo en un momento.`;
  return `El servidor respondió con un error (${st}).`;
}
async function api(accion, { datos, query, cuerpo, formulario } = {}) {
  const qs = new URLSearchParams(Object.assign({ accion }, query || {}));
  const init = { method: 'GET', headers: { 'X-Vitrina': '1' }, credentials: 'same-origin', cache: 'no-store' };
  if (datos !== undefined) { init.method = 'POST'; init.headers['Content-Type'] = 'application/json'; init.body = JSON.stringify(datos); }
  else if (cuerpo !== undefined) { init.method = 'POST'; init.headers['Content-Type'] = 'application/octet-stream'; init.body = cuerpo; }
  else if (formulario !== undefined) { init.method = 'POST'; init.body = formulario; }
  let res;
  try { res = await fetch(API + '?' + qs.toString(), init); } catch (e) { throw new ErrorApi('No hay conexión con el servidor. Revisa tu internet e inténtalo de nuevo.', 0); }
  let j = null;
  try { j = await res.json(); } catch (e) { j = null; }
  if (res.ok && j && typeof j === 'object' && !j.error) return j;
  const msg = (j && j.error) || (res.ok ? 'api.php no respondió como se esperaba. Revisa que el hosting tenga PHP 7.3 o superior.' : textoErrorHttp(res.status));
  const err = new ErrorApi(msg, res.ok ? 500 : res.status, j);
  if (res.status === 401 && accion !== 'entrar') sesionTerminada(msg);
  throw err;
}
/* Las horas del servidor se pasan a la hora de este computador, por si los relojes no coinciden. */
function aLocal(ms) { return ms ? Number(ms) - S.desfase : ms; }
let sondeo = 0, sondeando = false, otraVez = false;
async function conectar() {
  let est;
  try { est = await api('estado'); } catch (e) {
    S.cargando = false;
    if (S.portal) { portalSinServidor(); setTimeout(conectar, 8000); return; }
    if (e.codigo === 'sin_instalar') { S.sinInstalar = true; modoSinDatos(e.message); return; }
    if (e.estado === 0) { S.desconexion = true; pintar(); setTimeout(conectar, 8000); return; }
    modoSinDatos(e.message);
    return;
  }
  S.sinDb = false; S.sinInstalar = false; S.desconexion = false; S.motivo = ''; S.conectado = true;
  S.maxArchivoMb = Number(est.maxArchivoMb) || 50;
  S.desfase = (Number(est.ahora) || Date.now()) - Date.now();
  /* Un enlace del portal (#acceso=…) abre la vista del cliente, aunque haya una sesión del equipo. */
  if (TOKEN_PORTAL) { iniciarPortal(TOKEN_PORTAL); return; }
  if (est.usuario) entrarComo(est.usuario);
  else if (est.portal) iniciarPortal(null);
  else { S.cargando = false; mostrarLogin(); pintar(); }
}
function modoSinDatos(motivo) {
  S.sinDb = true; S.cargando = false; S.conectado = false; S.motivo = motivo || '';
  S.puedeEscribir = false; S.puedeSubir = false;
  ocultarLogin();
  pintar();
}
function entrarComo(u) {
  if (!u || !MI[u.id]) { mostrarLogin('Ese usuario no está en la lista del equipo.'); return; }
  S.yo = u.id; S.esAdmin = !!u.esAdmin; S.yoCorreo = u.correo || '';
  S.puedeEscribir = true; S.puedeSubir = true; S.puedeBorrar = S.esAdmin;
  lsSet('vitrina.usuario', u.id);
  ocultarLogin();
  delete $('#tQuien').dataset.tocado;
  if (S.v == null) S.cargando = true;
  pintar();
  refrescar();
  programarSondeo();
}
function aplicarDatos(j) {
  S.v = j.v;
  S.proyectos = new Map((j.proyectos || []).map(p => {
    p.creado = aLocal(p.creado); p.actualizado = aLocal(p.actualizado); p.estadoDesde = aLocal(p.estadoDesde);
    if (p.version) p.version.fecha = aLocal(p.version.fecha);
    return [p.id, p];
  }));
  S.notas = (j.notas || []).map(n => Object.assign(n, { creada: aLocal(n.creada), resueltaEn: aLocal(n.resueltaEn) }));
  S.tiempos = (j.tiempos || []).map(t => Object.assign(t, { creado: aLocal(t.creado), inicio: aLocal(t.inicio), fin: aLocal(t.fin) }));
  S.actividad = (j.actividad || []).map(a => Object.assign(a, { fecha: aLocal(a.fecha) }));
  if (window.VT_TAREAS) VT_TAREAS.aplicar(j);
  S.cronos = new Map(Object.entries(j.cronometros || {}).filter(([q]) => MI[q]).map(([q, c]) => [q, { proyectoId: c.proyectoId, inicio: aLocal(c.inicio) }]));
  S.usuarios = new Map((j.usuarios || []).map(u => [u.id, Object.assign(u, { actualizado: aLocal(u.actualizado) })]));
  S.espacio = Number(j.espacio) || 0;
  if (S.abrirPendiente && S.proyectos.has(S.abrirPendiente)) { const id = S.abrirPendiente; S.abrirPendiente = null; irAProyecto(id); }
  if (S.detalle && S.detalle !== '__ejemplo') cargarDetalle(S.detalle);
  if (!$('#mAccesos').hidden) pintarAccesos();
  crmAplicar(j);
  aplicarRuta();
}
async function refrescar() {
  if (!S.yo) return;
  if (sondeando) { otraVez = true; return; }
  sondeando = true;
  try {
    const j = await api('datos', { query: S.v == null ? {} : { v: S.v } });
    if (!S.yo) return;
    S.desfase = (Number(j.ahora) || Date.now()) - Date.now();
    if (j.yo) { S.esAdmin = !!j.yo.esAdmin; S.puedeBorrar = S.esAdmin; S.yoCorreo = j.yo.correo || ''; }
    const antes = S.desconexion || S.cargando;
    S.desconexion = false; S.cargando = false;
    if (!j.sinCambios) aplicarDatos(j);
    if (!j.sinCambios || antes) pintar();
  } catch (e) {
    if (e.estado !== 401 && !S.desconexion) { S.desconexion = true; S.cargando = false; pintar(); }
  } finally {
    sondeando = false;
    if (otraVez && S.yo) { otraVez = false; refrescar(); }
  }
}
function programarSondeo() {
  clearTimeout(sondeo);
  sondeo = setTimeout(() => { if (S.yo && !document.hidden) refrescar(); if (S.yo) programarSondeo(); }, S.desconexion ? 10000 : 5000);
}
async function guardar(fn) {
  if (S.sinDb) { toast('El panel no está conectado al servidor. Este cambio no se puede guardar.'); return false; }
  if (!S.yo) { mostrarLogin(); return false; }
  try {
    const r = await fn();
    refrescar();
    return r || true;
  } catch (e) {
    if (e && e.estado === 401) return false;
    console.error(e);
    toast(mensajeError(e));
    S.v = null; refrescar();
    return false;
  }
}

/* =====================================================================
   Acciones sobre proyectos
   ===================================================================== */
function cambiarCampo(pid, campos) {
  const p = S.proyectos.get(pid); if (!p) return false;
  const ahora = Date.now();
  if ('estado' in campos && campos.estado !== p.estado) p.estadoDesde = ahora;
  Object.assign(p, campos, { actualizado: ahora });
  pintar();
  return guardar(() => api('actualizarProyecto', { datos: { id: pid, campos } }));
}
function cambiarEstado(pid, estado) {
  const p = S.proyectos.get(pid);
  if (!p || p.estado === estado || !ES[estado]) return;
  return cambiarCampo(pid, { estado });
}
function cambiarEncargado(pid, quien) {
  const p = S.proyectos.get(pid);
  if (!p || (p.encargado || '') === (quien || '')) return;
  return cambiarCampo(pid, { encargado: quien || null });
}
async function iniciarCrono(pid) {
  if (!S.yo) { mostrarLogin(); return; }
  const previo = S.cronos.get(S.yo);
  S.cronos.set(S.yo, { proyectoId: pid, inicio: Date.now() });
  pintar();
  const r = await guardar(() => api('iniciarCrono', { datos: { proyectoId: pid, fecha: previo ? hoyISO(new Date(previo.inicio)) : hoyISO() } }));
  if (r && r.previo && r.previo.minutos >= 1) toast(`Se registraron ${fmtDur(r.previo.minutos)} en ${S.proyectos.get(r.previo.proyectoId)?.nombre || 'el otro proyecto'}.`);
}
async function detenerCrono() {
  const c = S.cronos.get(S.yo); if (!c) return;
  S.cronos.delete(S.yo);
  pintar();
  const r = await guardar(() => api('detenerCrono', { datos: { fecha: hoyISO(new Date(c.inicio)) } }));
  if (!r) return;
  const minutos = Number(r.minutos) || 0;
  if (minutos < 1) toast('El cronómetro corrió menos de un minuto. No se registró tiempo.');
  else if (minutos > 600) toast(`Se guardaron ${fmtDur(minutos)}. Si el cronómetro quedó encendido por olvido, borra el registro y agrégalo a mano.`);
  else toast(`Se registraron ${fmtDur(minutos)} en ${S.proyectos.get(r.proyectoId || c.proyectoId)?.nombre || 'el proyecto'}.`);
}
async function borrarProyecto(pid) {
  const p = S.proyectos.get(pid); if (!p) return;
  const ok = await guardar(() => api('borrarProyecto', { datos: { id: pid } }));
  if (ok) { cerrarDetalle(); toast(`Se eliminó «${p.nombre}».`); }
}

/* =====================================================================
   Subida de archivos al servidor. Cada archivo se identifica por su
   SHA-256: si ya está en el hosting, no se vuelve a subir.
   ===================================================================== */
const K256 = new Uint32Array([
  0x428a2f98, 0x71374491, 0xb5c0fbcf, 0xe9b5dba5, 0x3956c25b, 0x59f111f1, 0x923f82a4, 0xab1c5ed5, 0xd807aa98, 0x12835b01, 0x243185be, 0x550c7dc3, 0x72be5d74, 0x80deb1fe, 0x9bdc06a7, 0xc19bf174,
  0xe49b69c1, 0xefbe4786, 0x0fc19dc6, 0x240ca1cc, 0x2de92c6f, 0x4a7484aa, 0x5cb0a9dc, 0x76f988da, 0x983e5152, 0xa831c66d, 0xb00327c8, 0xbf597fc7, 0xc6e00bf3, 0xd5a79147, 0x06ca6351, 0x14292967,
  0x27b70a85, 0x2e1b2138, 0x4d2c6dfc, 0x53380d13, 0x650a7354, 0x766a0abb, 0x81c2c92e, 0x92722c85, 0xa2bfe8a1, 0xa81a664b, 0xc24b8b70, 0xc76c51a3, 0xd192e819, 0xd6990624, 0xf40e3585, 0x106aa070,
  0x19a4c116, 0x1e376c08, 0x2748774c, 0x34b0bcb5, 0x391c0cb3, 0x4ed8aa4a, 0x5b9cca4f, 0x682e6ff3, 0x748f82ee, 0x78a5636f, 0x84c87814, 0x8cc70208, 0x90befffa, 0xa4506ceb, 0xbef9a3f7, 0xc67178f2,
]);
/* SHA-256 en JavaScript, para cuando el panel se abre sin HTTPS (ahí el navegador no ofrece crypto.subtle). */
function sha256js(datos) {
  const n = datos.length, largo = Math.ceil((n + 9) / 64) * 64;
  const m = new Uint8Array(largo);
  m.set(datos); m[n] = 0x80;
  const dv = new DataView(m.buffer);
  dv.setUint32(largo - 8, Math.floor(n / 0x20000000)); dv.setUint32(largo - 4, (n * 8) >>> 0);
  const h = new Uint32Array([0x6a09e667, 0xbb67ae85, 0x3c6ef372, 0xa54ff53a, 0x510e527f, 0x9b05688c, 0x1f83d9ab, 0x5be0cd19]);
  const w = new Uint32Array(64);
  for (let i = 0; i < largo; i += 64) {
    for (let t = 0; t < 16; t++) w[t] = dv.getUint32(i + t * 4);
    for (let t = 16; t < 64; t++) {
      const x = w[t - 15], y = w[t - 2];
      w[t] = (w[t - 16] + (((x >>> 7) | (x << 25)) ^ ((x >>> 18) | (x << 14)) ^ (x >>> 3)) + w[t - 7] + (((y >>> 17) | (y << 15)) ^ ((y >>> 19) | (y << 13)) ^ (y >>> 10))) | 0;
    }
    let a = h[0], b = h[1], c = h[2], d = h[3], e = h[4], f = h[5], g = h[6], k = h[7];
    for (let t = 0; t < 64; t++) {
      const t1 = (k + (((e >>> 6) | (e << 26)) ^ ((e >>> 11) | (e << 21)) ^ ((e >>> 25) | (e << 7))) + ((e & f) ^ (~e & g)) + K256[t] + w[t]) | 0;
      const t2 = ((((a >>> 2) | (a << 30)) ^ ((a >>> 13) | (a << 19)) ^ ((a >>> 22) | (a << 10))) + ((a & b) ^ (a & c) ^ (b & c))) | 0;
      k = g; g = f; f = e; e = (d + t1) | 0; d = c; c = b; b = a; a = (t1 + t2) | 0;
    }
    h[0] += a; h[1] += b; h[2] += c; h[3] += d; h[4] += e; h[5] += f; h[6] += g; h[7] += k;
  }
  return Array.from(h, x => x.toString(16).padStart(8, '0')).join('');
}
async function sha256(u8) {
  if (window.isSecureContext && window.crypto && crypto.subtle) {
    try { const r = await crypto.subtle.digest('SHA-256', u8); return Array.from(new Uint8Array(r), b => b.toString(16).padStart(2, '0')).join(''); } catch (e) { /* sigue con la versión en JavaScript */ }
  }
  return sha256js(u8);
}
const PARTE = 1024 * 1024;
const fichaSubida = () => Math.random().toString(36).slice(2, 10) + Date.now().toString(36);
/* Algunos firewalls de hosting (ModSecurity) rechazan cuerpos binarios: entonces se envía como formulario. */
let modoFormulario = false;
async function enviarParte(query, parte) {
  if (!modoFormulario) {
    try { return await api('subirParte', { query, cuerpo: parte }); } catch (e) {
      if (![403, 406, 415, 501].includes(e.estado)) throw e;
      modoFormulario = true;
    }
  }
  const fd = new FormData();
  fd.append('parte', parte, 'parte.bin');
  return api('subirParte', { query, formulario: fd });
}
async function subirUnArchivo(f, alAvanzar, alto) {
  const total = f.bytes.length;
  let tk = fichaSubida(), off = 0, fallos = 0, reinicios = 0;
  for (;;) {
    if (alto()) return;
    const fin = Math.min(total, off + PARTE);
    try {
      const r = await enviarParte({ sha: f.h, off, total, tk }, new Blob([f.bytes.subarray(off, fin)]));
      if (r.listo) { alAvanzar(total); return; }
      const rec = Number(r.recibido);
      if (!(rec > off)) throw new ErrorApi('El servidor no recibió la parte del archivo.', 500);
      off = rec; fallos = 0;
      alAvanzar(off);
    } catch (e) {
      if (e.estado === 409 && reinicios < 2) { reinicios++; off = 0; tk = fichaSubida(); alAvanzar(0); continue; }
      if ([0, 500, 502, 503, 504].includes(e.estado) && fallos < 3) { fallos++; await sleep(700 * fallos); continue; }
      throw e;
    }
  }
}
async function subirVersion(z, alAvanzar, cancelado) {
  const max = S.maxArchivoMb * 1048576;
  const omitidos = z.omitidos.slice(), archivos = [];
  let n = 0;
  for (const f of z.archivos) {
    if (cancelado()) return null;
    n++;
    if (f.s > max) { omitidos.push({ p: f.p, r: `pesa más de ${S.maxArchivoMb} MB` }); continue; }
    if (!f.h) f.h = await sha256(f.bytes);
    archivos.push(f);
    if (n % 25 === 0) { alAvanzar('revisar', n, z.archivos.length); await sleep(0); }
  }
  if (!archivos.length) throw new Error('Ningún archivo del .zip se puede guardar.');
  const unicos = new Map();
  for (const f of archivos) if (!unicos.has(f.h)) unicos.set(f.h, f);
  const shas = [...unicos.keys()], existentes = new Set();
  for (let i = 0; i < shas.length; i += 1000) {
    const r = await api('archivosExistentes', { datos: { shas: shas.slice(i, i + 1000) } });
    (r.existentes || []).forEach(x => existentes.add(x));
  }
  const faltan = [...unicos.values()].filter(f => !existentes.has(f.h));
  const total = faltan.reduce((t, f) => t + f.s, 0);
  const hecho = new Map();
  let fallo = null;
  const alto = () => !!fallo || cancelado();
  alAvanzar('subir', 0, total, faltan.length);
  await pool(faltan, 3, async (f) => {
    if (alto()) return;
    try { await subirUnArchivo(f, (b) => { hecho.set(f.h, b); alAvanzar('subir', [...hecho.values()].reduce((a, x) => a + x, 0), total, faltan.length); }, alto); }
    catch (e) { if (!fallo) fallo = e; }
  }, alto);
  if (cancelado()) return null;
  if (fallo) throw fallo;
  return { archivos: archivos.map(f => ({ p: f.p, sha: f.h, m: f.m, s: f.s })), omitidos, subidos: faltan.length };
}

/* =====================================================================
   Versiones guardadas → archivos para el visor
   ===================================================================== */
const cacheVer = new Map();
function guardarEnCache(mid, valor) {
  cacheVer.delete(mid); cacheVer.set(mid, valor);
  while (cacheVer.size > 4) cacheVer.delete(cacheVer.keys().next().value);
}
async function bajarArchivo(sha) {
  let res;
  try { res = await fetch(API + '?accion=archivo&sha=' + encodeURIComponent(sha), { headers: { 'X-Vitrina': '1' }, credentials: 'same-origin' }); }
  catch (e) { throw new ErrorApi('No hay conexión con el servidor.', 0); }
  if (res.status === 401) { sesionTerminada(); throw new ErrorApi('Tu sesión terminó.', 401); }
  if (!res.ok) throw new ErrorApi('HTTP ' + res.status, res.status);
  return res.blob();
}
function obtenerVersion(mid, alAvanzar) {
  if (cacheVer.has(mid)) { const v = cacheVer.get(mid); guardarEnCache(mid, v); return v; }
  const pr = (async () => {
    const m = await api('version', { query: { id: mid } });
    const lista = m.archivos || [];
    const files = new Map(), faltan = [], porSha = new Map();
    let hechos = 0;
    await pool(lista, 6, async (f) => {
      try {
        if (!porSha.has(f.sha)) porSha.set(f.sha, bajarArchivo(f.sha));
        const blob = await porSha.get(f.sha);
        files.set(f.p, { blob: new Blob([blob], { type: f.m }), m: f.m, s: f.s });
      } catch (e) { faltan.push(f.p); }
      hechos++; if (alAvanzar) alAvanzar(hechos, lista.length);
    });
    if (!files.size) throw new Error('No se pudo descargar ningún archivo de esta versión.');
    return { files, paginas: (m.paginas || []).filter(p => files.has(p)), entrada: m.entrada, manifiesto: m, faltan };
  })();
  guardarEnCache(mid, pr);
  pr.catch(() => cacheVer.delete(mid));
  return pr;
}
let tokenVisor = 0;
async function verVersion(p, mid, pagina, hash) {
  const id = mid || (p.version && p.version.id);
  if (!id) { V.limpiar(); V.vacio(); pintarArchivos(); return; }
  const token = ++tokenVisor;
  V.limpiar(); V.cargando('Descargando los archivos del proyecto…');
  try {
    const ver = await obtenerVersion(id, (h, t) => { if (token === tokenVisor && h % 5 === 0) V.cargando(`Descargando los archivos del proyecto… ${h} de ${t}`); });
    if (token !== tokenVisor || S.detalle !== p.id) return;
    const base = p.paginaInicio && ver.files.has(p.paginaInicio) ? p.paginaInicio : ver.entrada;
    const inicio = pagina && ver.files.has(pagina) ? pagina : base;
    V.cargar({ files: ver.files, paginas: ver.paginas.length ? ver.paginas : [...ver.files.keys()].filter(esHtml), pagina: inicio, hash, clave: p.id, manifiesto: ver.manifiesto, verId: id, raiz: dirDe(base) });
    ver.faltan.slice(0, 20).forEach(x => V.problema('missing', x));
  } catch (e) {
    if (token === tokenVisor) V.error(mensajeError(e));
  }
  pintarArchivos(); pintarVersionesSelect();
}

/* =====================================================================
   Pintar el tablero
   ===================================================================== */
let pendiente = false;
function pintar() {
  if (pendiente) return;
  pendiente = true;
  requestAnimationFrame(() => { pendiente = false; pintarTodo(); });
}
function pintarTodo() {
  if (S.portal) return;
  pintarCabecera(); pintarBanner();
  if (C.seccion === 'proyectos') { pintarHero(); pintarResumen(); pintarProyectos(); pintarLateral(); }
  pintarCrm();
  if (S.detalle && S.detalle !== '__ejemplo') pintarDetalle();
  if (window.VT_TAREAS && S.detalle && S.detalle !== '__ejemplo') VT_TAREAS.pintarDetalle();
  entradaInicial();
}
function agregados() {
  const minutos = new Map(), pend = new Map();
  for (const t of S.tiempos) minutos.set(t.proyectoId, (minutos.get(t.proyectoId) || 0) + (Number(t.minutos) || 0));
  for (const n of S.notas) if (!n.resuelta) pend.set(n.proyectoId, (pend.get(n.proyectoId) || 0) + 1);
  return { minutos, pend };
}
function cronosDe(pid) { return [...S.cronos].filter(([, c]) => c.proyectoId === pid); }
function infoEntrega(p) {
  if (!p.entrega) return null;
  if (p.estado === 'terminado') return { txt: `Entrega ${fmtDia(p.entrega)}`, cls: '' };
  const d = diasHasta(p.entrega);
  if (d < 0) return { txt: `Vencido hace ${-d} ${d === -1 ? 'día' : 'días'}`, cls: 'late' };
  if (d === 0) return { txt: 'Vence hoy', cls: 'late' };
  if (d === 1) return { txt: 'Vence mañana', cls: 'soon' };
  if (d <= 3) return { txt: `Vence en ${d} días`, cls: 'soon' };
  return { txt: `Entrega ${fmtDia(p.entrega)}`, cls: '' };
}
function pintarCabecera() {
  const y = $('#btnYo');
  y.hidden = !S.yo;
  y.innerHTML = S.yo ? `${av(S.yo)}<span class="nm">${esc(nombre(S.yo))}</span>` : '';
  const cn = $('#conn');
  let estado = ['', 'Conectando…', 'Conectando con el servidor del panel.'];
  if (S.sinInstalar) estado = ['off', 'Sin instalar', 'Abre instalar.php para conectar la base de datos MySQL.'];
  else if (S.sinDb) estado = ['off', 'Sin servidor', S.motivo || 'No se pudo conectar con api.php.'];
  else if (S.desconexion) estado = ['warn', 'Reconectando…', 'El servidor no responde por ahora. Lo que ves puede no estar al día.'];
  else if (S.conectado && S.yo && !S.cargando) estado = ['ok', 'Base de datos conectada', 'Proyectos, notas, horas y archivos se guardan en la base de datos MySQL del hosting. El panel se actualiza solo cada pocos segundos.'];
  cn.className = 'conn ' + estado[0]; cn.querySelector('.t').textContent = estado[1]; cn.title = estado[2]; cn.setAttribute('aria-label', estado[1]);
  const run = $('#topRun');
  const c = S.yo && S.cronos.get(S.yo);
  if (c) {
    const p = S.proyectos.get(c.proyectoId);
    run.hidden = false;
    run.innerHTML = `<span class="clock" data-desde="${Number(c.inicio)}">${fmtReloj(Date.now() - c.inicio)}</span><button type="button" class="linklike" data-abrir="${esc(c.proyectoId)}">${esc(p ? p.nombre : 'Proyecto')}</button><button type="button" class="btn btn-sm btn-ghost" data-accion="detener" title="Detener y guardar el tiempo">${ic('stop')}Detener</button>`;
  } else run.hidden = true;
}
function pintarBanner() {
  let txt = '';
  if (S.sinInstalar) txt = 'El panel aún no está instalado. Abre instalar.php en esta misma carpeta para conectar la base de datos MySQL. Mientras tanto puedes probar un .zip, pero no se guardará.';
  else if (S.sinDb) txt = (S.motivo || 'No se pudo conectar con el servidor del panel.') + ' Puedes probar un .zip, pero no se guardará.';
  else if (S.desconexion) txt = 'No hay conexión con el servidor. Lo que ves puede no estar al día. El panel reintenta solo.';
  $('#banner').hidden = !txt; $('#bannerTxt').textContent = txt;
}
const ICONO_ESTADO = { pendiente: 'inbox', progreso: 'rayo', revision: 'eye', ajustes: 'sliders', terminado: 'check' };
function entradasSemana(estado) {
  const desde = Date.now() - 7 * 86400000;
  return S.actividad.filter(a => a.tipo === 'estado' && a.a === estado && (a.fecha || 0) >= desde && S.proyectos.has(a.proyectoId)).length;
}
function pintarResumen() {
  /* En la vista Tareas, los contadores son de tareas (abiertas, vencidas, de la semana, hechas). */
  const enTareas = S.vista === 'tareas' && window.VT_TAREAS && !S.sinDb;
  $('#estados').classList.toggle('states-4', !!enTareas);
  if (enTareas) {
    morph($('#estados'), VT_TAREAS.kpisHtml(), { animar: ANIM.listo && tableroVisible() });
    morph($('#filtroQuien'), MIEMBROS.map(m => `<button type="button" data-filtro-quien="${m.id}" aria-pressed="${S.filtro.quien === m.id}" title="Solo tareas de ${esc(m.nombre)}" aria-label="Solo tareas de ${esc(m.nombre)}" style="--m:${m.color}">${av(m.id)}</button>`).join(''), { animar: false });
    $$('[data-vista]').forEach(b => b.setAttribute('aria-pressed', String(b.dataset.vista === S.vista)));
    moverIndicador($('#segVista'), $('#segVista [aria-pressed="true"]'), ANIM.listo);
    return;
  }
  const base = [...S.proyectos.values()].filter(p => !S.filtro.quien || p.encargado === S.filtro.quien);
  const total = base.length;
  const esperando = S.cargando && !S.sinDb && !S.proyectos.size;
  morph($('#estados'), esperando ? ESTADOS.map((e, i) => `<div class="kpi-skel" data-k="kpi-ph-${i}" aria-hidden="true"></div>`).join('') : ESTADOS.map(e => {
    const n = base.filter(p => (p.estado || 'pendiente') === e.id).length;
    const pct = total ? Math.round(n / total * 100) : 0;
    const sem = entradasSemana(e.id);
    return `<button type="button" class="kpi st-${e.id}" data-k="kpi-${e.id}" data-filtro-estado="${e.id}" aria-pressed="${S.filtro.estado === e.id}" title="Ver solo «${esc(e.nombre)}»">
      <span class="kpi-ic">${ic(ICONO_ESTADO[e.id])}</span>
      <svg class="kpi-ring" viewBox="0 0 36 36" aria-hidden="true"><circle class="pista" cx="18" cy="18" r="15.9155" pathLength="100"></circle><circle class="valor" cx="18" cy="18" r="15.9155" pathLength="100" stroke-dasharray="${pct} 100" data-pct="${pct}" opacity="${pct ? 1 : 0}"></circle></svg>
      <span class="kpi-l">${esc(e.nombre)}</span>
      <span class="kpi-n" data-num="${n}">${n}</span>
      ${sem ? `<span class="kpi-d sube">${ic('arriba')}${sem} ${sem === 1 ? 'entró' : 'entraron'} esta semana</span>` : `<span class="kpi-d">${total ? pct + ' % del total' : 'Sin proyectos'}</span>`}
    </button>`;
  }).join(''), { animar: ANIM.listo && tableroVisible() });
  morph($('#filtroQuien'), MIEMBROS.map(m => `<button type="button" data-filtro-quien="${m.id}" aria-pressed="${S.filtro.quien === m.id}" title="Solo proyectos de ${esc(m.nombre)}" aria-label="Solo proyectos de ${esc(m.nombre)}" style="--m:${m.color}">${av(m.id)}</button>`).join(''), { animar: false });
  $$('[data-vista]').forEach(b => b.setAttribute('aria-pressed', String(b.dataset.vista === S.vista)));
  moverIndicador($('#segVista'), $('#segVista [aria-pressed="true"]'), ANIM.listo);
}
function saludoHora() { const h = new Date().getHours(); return h < 5 ? 'Buenas noches' : h < 12 ? 'Buenos días' : h < 19 ? 'Buenas tardes' : 'Buenas noches'; }
function listaY(p) { return p.length < 2 ? p.join('') : p.slice(0, -1).join(', ') + ' y ' + p[p.length - 1]; }
/* El saludo resume el tablero con datos reales: revisiones, entregas, notas y lo que lleva cada quien. */
function resumenHero() {
  const activos = [...S.proyectos.values()].filter(p => p.estado !== 'terminado');
  const cuantos = (n, uno, varios) => `<b>${n} ${n === 1 ? uno : varios}</b>`;
  const rev = activos.filter(p => p.estado === 'revision').length, aju = activos.filter(p => p.estado === 'ajustes').length;
  const semana = activos.filter(p => p.entrega && diasHasta(p.entrega) >= 0 && diasHasta(p.entrega) <= 7).length;
  const vencidas = activos.filter(p => p.entrega && diasHasta(p.entrega) < 0).length;
  const notas = S.notas.filter(n => !n.resuelta && S.proyectos.has(n.proyectoId)).length;
  const equipo = [];
  if (rev) equipo.push(`${cuantos(rev, 'proyecto', 'proyectos')} en revisión`);
  if (aju) equipo.push(`${cuantos(aju, 'proyecto', 'proyectos')} en ajustes`);
  if (semana) equipo.push(`${cuantos(semana, 'entrega', 'entregas')} en los próximos 7 días`);
  if (vencidas) equipo.push(cuantos(vencidas, 'entrega vencida', 'entregas vencidas'));
  if (notas) equipo.push(cuantos(notas, 'nota pendiente', 'notas pendientes'));
  let txt = equipo.length ? `Hay ${listaY(equipo)}.` : 'Todo al día: no hay revisiones ni entregas pendientes.';
  const mios = S.yo ? activos.filter(p => p.encargado === S.yo).length : 0;
  if (mios) txt += ` Tú llevas ${cuantos(mios, 'proyecto activo', 'proyectos activos')}.`;
  if (window.VT_TAREAS) txt += VT_TAREAS.resumenHero();
  txt += crmResumenHero();
  return txt;
}
function pintarHero() {
  const t = $('#heroT'), s = $('#heroS'), b = $('#btnSubir'), extra = $('#heroExtra'), chip = $('#heroChip');
  let titulo, sub, etiqueta = 'Nuevo proyecto', ejemplo = false;
  if (S.sinDb) {
    titulo = 'Prueba un proyecto';
    sub = 'Elige un .zip con el HTML de un proyecto y la Vitrina lo abre aquí mismo.';
    etiqueta = 'Probar un .zip'; ejemplo = true;
  } else {
    titulo = `${saludoHora()}${S.yo ? ', ' + esc(nombre(S.yo)) : ''} <span aria-hidden="true">👋</span>`;
    if (S.cargando && !S.proyectos.size) sub = 'Cargando los proyectos del equipo…';
    else if (!S.proyectos.size) { sub = 'Aún no hay proyectos. Sube el .zip de un proyecto HTML: la Vitrina lo abre aquí mismo para que el equipo lo revise, deje notas y lleve el estado, el encargado y las horas.'; etiqueta = 'Crear el primer proyecto'; ejemplo = true; }
    else sub = resumenHero();
  }
  if (t._html !== titulo) { t._html = titulo; t.innerHTML = titulo; }
  if (s._html !== sub) { const habia = s._html != null; s._html = sub; s.innerHTML = sub; if (habia && ANIM.listo && tableroVisible()) MOV.cruce(s); }
  b.hidden = !(S.puedeSubir && S.puedeEscribir) && !S.sinDb;
  b.querySelector('.btn-label').textContent = etiqueta;
  const ej = ejemplo ? '<button type="button" class="btn" data-accion="ejemplo">Ver un proyecto de ejemplo</button>' : '';
  if (extra._html !== ej) { extra._html = ej; extra.innerHTML = ej; }
  const ult = S.proyectos.size ? feedReciente(1)[0] : null;
  chip.hidden = !ult;
  if (ult) {
    const nuevo = chip._k && chip._k !== ult.k;
    chip.innerHTML = `${avQuien(ult.quien, ult.pid, 'av-sm')}<span class="tx">${ult.html} · ${esc(fmtRel(ult.f))}</span>`;
    chip._k = ult.k;
    if (nuevo && ANIM.listo && tableroVisible()) MOV.growIn(chip);
  }
}

function filtrados() {
  const q = S.filtro.q.trim().toLowerCase();
  return [...S.proyectos.values()]
    .filter(p => !S.filtro.quien || p.encargado === S.filtro.quien)
    .filter(p => !q || String(p.nombre || '').toLowerCase().includes(q) || String(p.descripcion || '').toLowerCase().includes(q) || (p.clienteId && C.clientes.has(p.clienteId) && String(C.clientes.get(p.clienteId).nombre).toLowerCase().includes(q)))
    .sort((a, b) => (b.actualizado || 0) - (a.actualizado || 0));
}
function tarjeta(p, ag) {
  const min = ag.minutos.get(p.id) || 0, est = Number(p.horasEstimadas) || 0;
  const pend = ag.pend.get(p.id) || 0;
  const ent = infoEntrega(p);
  const vivos = cronosDe(p.id);
  const pct = est ? Math.min(100, (min / 60) / est * 100) : 0;
  const prio = p.prioridad && p.prioridad !== 'media' ? `<span class="tag prio-${esc(p.prioridad)}">Prioridad ${esc((PR[p.prioridad] || PR.media).nombre.toLowerCase())}</span>` : '';
  return `<article class="card st-${esc(p.estado || 'pendiente')}" data-k="card-${esc(p.id)}" data-abrir="${esc(p.id)}" ${S.puedeEscribir ? 'draggable="true"' : ''} tabindex="0" aria-label="${esc(p.nombre)}">
    <div class="card-top"><h4 class="card-t">${esc(p.nombre || 'Sin nombre')}</h4>${p.version ? `<span class="ver">v${Number(p.version.n) || 1}</span>` : ''}</div>
    ${p.descripcion ? `<p class="card-d">${esc(p.descripcion)}</p>` : ''}
    ${p.clienteId && C.clientes.has(p.clienteId) ? `<span class="card-cli">${ic('maletin')}<span>${esc(C.clientes.get(p.clienteId).nombre)}</span></span>` : ''}
    <div class="meta"><span>${av(p.encargado, 'av-sm')}${esc(p.encargado ? nombre(p.encargado) : 'Sin encargado')}</span>${ent ? `<span class="tag ${ent.cls}">${esc(ent.txt)}</span>` : ''}${prio}</div>
    ${(min || est) ? `<div class="card-time"><div class="meter${est && min / 60 > est ? ' over' : ''}"><i style="width:${est ? pct : 100}%"></i></div><span>${fmtH(min)}${est ? ' / ' + esc(String(est).replace('.', ',')) + ' h' : ''}</span></div>` : ''}
    ${(pend || vivos.length) ? `<div class="meta">${pend ? `<span>${ic('note')}${pend} ${pend === 1 ? 'nota pendiente' : 'notas pendientes'}</span>` : ''}${vivos.map(([q]) => `<span class="live">${esc(nombre(q))}</span>`).join('')}</div>` : ''}
  </article>`;
}
function htmlTablero(lista, ag) {
  const cols = S.filtro.estado ? ESTADOS.filter(e => e.id === S.filtro.estado) : ESTADOS;
  return `<div class="board-scroll"><div class="board" style="--cols:${cols.length}">${cols.map(e => {
    const items = lista.filter(p => (p.estado || 'pendiente') === e.id);
    const min = items.reduce((t, p) => t + (ag.minutos.get(p.id) || 0), 0);
    return `<section class="col st-${e.id}" data-k="col-${e.id}" aria-label="${esc(e.nombre)}"><header class="col-h"><span class="dot"></span><h3>${esc(e.nombre)}</h3>${min ? `<span class="hrs" title="Horas registradas">${fmtH(min)}</span>` : ''}<span class="count" data-pop>${items.length}</span></header><div class="col-b" data-soltar="${e.id}">${items.map(p => tarjeta(p, ag)).join('') || `<p class="col-empty" data-k="vacio-${e.id}">${S.proyectos.size ? 'Nada aquí' : 'Sin proyectos'}</p>`}</div></section>`;
  }).join('')}</div></div>`;
}
function htmlLista(lista, ag) {
  const filas = lista.filter(p => !S.filtro.estado || (p.estado || 'pendiente') === S.filtro.estado);
  return `<div class="table-wrap"><table><thead><tr><th>Proyecto</th><th>Estado</th><th>Encargado</th><th>Entrega</th><th>Horas</th><th>Notas</th><th>Versión</th><th>Actualizado</th></tr></thead><tbody>${filas.map(p => {
    const ent = infoEntrega(p), min = ag.minutos.get(p.id) || 0, est = Number(p.horasEstimadas) || 0, pend = ag.pend.get(p.id) || 0;
    return `<tr data-k="row-${esc(p.id)}" data-abrir="${esc(p.id)}"><td><span class="t">${esc(p.nombre)}</span>${p.clienteId && C.clientes.has(p.clienteId) ? `<span class="sub">${esc(C.clientes.get(p.clienteId).nombre)}</span>` : ''}</td>
      <td>${S.puedeEscribir ? `<select class="select select-sm" data-estado-de="${esc(p.id)}" aria-label="Estado de ${esc(p.nombre)}">${ESTADOS.map(e => `<option value="${e.id}"${(p.estado || 'pendiente') === e.id ? ' selected' : ''}>${esc(e.nombre)}</option>`).join('')}</select>` : `<span class="pill st-${esc(p.estado || 'pendiente')}"><span class="dot"></span>${esc((ES[p.estado] || ES.pendiente).nombre)}</span>`}</td>
      <td><span class="who">${av(p.encargado, 'av-sm')}${esc(p.encargado ? nombre(p.encargado) : '—')}</span></td>
      <td class="${ent ? ent.cls : ''}">${ent ? esc(ent.txt) : '—'}</td>
      <td class="num">${fmtH(min)}${est ? ' / ' + esc(String(est).replace('.', ',')) + ' h' : ''}</td>
      <td class="num">${pend || '—'}</td>
      <td class="num">${p.version ? 'v' + (Number(p.version.n) || 1) : '—'}</td>
      <td class="muted">${esc(fmtRel(p.actualizado))}</td></tr>`;
  }).join('') || '<tr data-k="row-vacio"><td colspan="8" class="muted">Ningún proyecto coincide con el filtro.</td></tr>'}</tbody></table></div>`;
}
function pintarProyectos() {
  const cont = $('#vistaProyectos');
  if (S.cargando && !S.proyectos.size && !S.sinDb) { if (!cont.querySelector('.skel')) cont.innerHTML = '<div class="skel" aria-label="Cargando proyectos"></div>'; return; }
  const ag = agregados(), lista = filtrados();
  const enLista = S.vista === 'lista' && S.proyectos.size;
  const enTareas = S.vista === 'tareas' && window.VT_TAREAS && !S.sinDb;
  const html = enTareas ? VT_TAREAS.vistaHtml() : enLista ? htmlLista(lista, ag) : htmlTablero(lista, ag);
  const firma = (enTareas ? 'tareas' : enLista ? 'lista' : 'tablero') + '|' + (S.filtro.estado || '');
  const anima = ANIM.listo && tableroVisible();
  const cambio = ANIM.firma && ANIM.firma !== firma;
  ANIM.firma = firma;
  const habiaSkel = !!cont.querySelector('.skel');
  if (habiaSkel) cont.innerHTML = '';
  if (anima && cambio && !habiaSkel) { transicionVista(cont, html); return; }
  morph(cont, html, { animar: anima && !habiaSkel, alEntrar: entrarElemento });
}

function textoActividad(a) {
  const p = S.proyectos.get(a.proyectoId);
  const pn = `<b>${esc(p ? p.nombre : 'un proyecto')}</b>`;
  const quien = esc(nombre(a.usuario));
  if (window.VT_TAREAS && String(a.tipo).indexOf('tarea') === 0) { const tx = VT_TAREAS.textoActividad(a, quien, pn); if (tx) return tx; }
  switch (a.tipo) {
    case 'creado': return `${quien} creó ${pn}`;
    case 'estado': return `${quien} movió ${pn} a ${esc((ES[a.a] || {}).nombre || a.a)}`;
    case 'encargado': return a.a ? `${quien} asignó ${pn} a ${esc(nombre(a.a))}` : `${quien} quitó el encargado de ${pn}`;
    case 'version': return `${quien} subió la versión v${Number(a.n) || '?'} de ${pn}${a.detalle ? ': «' + esc(String(a.detalle).slice(0, 80)) + '»' : ''}`;
    case 'entrega': return a.a ? `${quien} puso la entrega de ${pn} el ${esc(fmtDia(a.a))}` : `${quien} quitó la fecha de entrega de ${pn}`;
    case 'prioridad': return `${quien} cambió la prioridad de ${pn} a ${esc((PR[a.a] || {}).nombre || a.a)}`;
    case 'cliente': return actividadCliente(a, quien, pn);
    case 'descarga': return `${quien} descargó la v${Number(a.n) || '?'} de ${pn}`;
    case 'restaurar': return `${quien} volvió a la v${Number(a.n) || '?'} de ${pn}`;
    case 'aprobado': return `El cliente aprobó la v${Number(a.n) || '?'} de ${pn}`;
    case 'cambios': return `El cliente pidió cambios en la v${Number(a.n) || '?'} de ${pn}${a.detalle ? ': «' + esc(String(a.detalle).slice(0, 80)) + '»' : ''}`;
    default: return `${quien} actualizó ${pn}`;
  }
}
function feedReciente(n) {
  const items = [];
  for (const a of S.actividad) if (a.tipo !== 'descarga') items.push({ k: 'a' + (a.id || (a.fecha + a.tipo + a.usuario)), f: a.fecha, pid: a.proyectoId, quien: a.usuario, html: textoActividad(a) });
  for (const x of S.notas) { const p = S.proyectos.get(x.proyectoId); items.push({ k: 'n' + x.id, f: x.creada, pid: x.proyectoId, quien: x.autor, html: `${esc(nombre(x.autor))} comentó en <b>${esc(p ? p.nombre : 'un proyecto')}</b>: «${esc(String(x.texto || '').slice(0, 70))}${String(x.texto || '').length > 70 ? '…' : ''}»` }); }
  for (const t of S.tiempos) { const p = S.proyectos.get(t.proyectoId); items.push({ k: 't' + t.id, f: t.creado || t.fin || 0, pid: t.proyectoId, quien: t.miembro, html: `${esc(nombre(t.miembro))} registró ${esc(fmtDur(t.minutos))} en <b>${esc(p ? p.nombre : 'un proyecto')}</b>` }); }
  return items.filter(i => S.proyectos.has(i.pid)).sort((a, b) => (b.f || 0) - (a.f || 0)).slice(0, n);
}
function rutaSuave(pts, alto) {
  if (!pts.length) return '';
  const f = (v) => v.toFixed(1), y = (v) => Math.min(alto - 1, Math.max(1, v));
  let d = `M${f(pts[0][0])} ${f(pts[0][1])}`;
  for (let i = 0; i < pts.length - 1; i++) {
    const p0 = pts[i - 1] || pts[i], p1 = pts[i], p2 = pts[i + 1], p3 = pts[i + 2] || p2;
    d += ` C${f(p1[0] + (p2[0] - p0[0]) / 6)} ${f(y(p1[1] + (p2[1] - p0[1]) / 6))} ${f(p2[0] - (p3[0] - p1[0]) / 6)} ${f(y(p2[1] - (p3[1] - p1[1]) / 6))} ${f(p2[0])} ${f(p2[1])}`;
  }
  return d;
}
function semanaHtml() {
  const lunes = inicioSemanaISO(), hoy = hoyISO();
  const dias = Array.from({ length: 7 }, (_, i) => { const d = aFecha(lunes); d.setDate(d.getDate() + i); return hoyISO(d); });
  const porM = new Map(MIEMBROS.map(m => [m.id, 0])), porDia = dias.map(() => 0);
  for (const t of S.tiempos) {
    if (t.fecha < lunes) continue;
    const v = Number(t.minutos) || 0, i = dias.indexOf(t.fecha);
    if (i >= 0) porDia[i] += v;
    if (porM.has(t.miembro)) porM.set(t.miembro, porM.get(t.miembro) + v);
  }
  const hoyI = Math.max(0, dias.indexOf(hoy));
  for (const [quien, c] of S.cronos) { const v = Math.max(0, (Date.now() - c.inicio) / 60000); if (porM.has(quien)) porM.set(quien, porM.get(quien) + v); porDia[hoyI] += v; }
  const total = [...porM.values()].reduce((a, b) => a + b, 0);
  const max = Math.max(60, ...porM.values());
  let spark = '';
  if (total > 0) {
    const W = 280, H = 44, maxD = Math.max(60, ...porDia);
    const pts = porDia.slice(0, hoyI + 1).map((v, i) => [6 + i * ((W - 12) / 6), H - 5 - (v / maxD) * (H - 12)]);
    if (pts.length === 1) pts.unshift([1, pts[0][1]]);
    const linea = rutaSuave(pts, H), u = pts[pts.length - 1];
    const area = `${linea} L${u[0].toFixed(1)} ${H} L${pts[0][0].toFixed(1)} ${H} Z`;
    spark = `<svg class="spark" data-k="spark" viewBox="0 0 ${W} ${H}" preserveAspectRatio="none" aria-hidden="true"><defs><linearGradient id="sparkFill" x1="0" y1="0" x2="0" y2="1"><stop offset="0" style="stop-color:var(--st-progreso);stop-opacity:.24"></stop><stop offset="1" style="stop-color:var(--st-progreso);stop-opacity:0"></stop></linearGradient></defs><path class="area" d="${area}"></path><path class="linea" d="${linea}" pathLength="1" stroke-dasharray="1 1"></path></svg>
      <div class="spark-dias" aria-hidden="true">${['L', 'M', 'M', 'J', 'V', 'S', 'D'].map((l, i) => `<span${i === hoyI ? ' class="hoy"' : ''}>${l}</span>`).join('')}</div>`;
  }
  return `<section class="sec week" data-k="sec-semana"><h2><span class="sq" style="--c:var(--st-progreso)">${ic('clock')}</span>Horas de esta semana<span class="tot" data-num="${Math.round(total)}" data-fmt="h">${fmtH(total)}</span></h2>${spark}<div class="week-rows">${MIEMBROS.map(m => {
    const v = porM.get(m.id);
    return `<div class="week-row" data-k="sem-${m.id}" title="${esc(m.nombre)}: ${esc(fmtDur(v))}">${av(m.id, 'av-sm')}<div class="bar" style="--m:${m.color}"><i style="width:${(v / max * 100).toFixed(1)}%"></i></div><span class="v">${fmtH(v)}</span></div>`;
  }).join('')}</div></section>`;
}
function pintarLateral() {
  if (S.cargando && !S.sinDb && !S.proyectos.size) { morph($('#lateral'), '<div class="sec-skel" data-k="lat-ph" aria-hidden="true"></div>', { animar: false }); return; }
  const vivos = [...S.cronos].filter(([, c]) => S.proyectos.has(c.proyectoId));
  const proximas = [...S.proyectos.values()].filter(p => p.entrega && p.estado !== 'terminado' && diasHasta(p.entrega) <= 7).sort((a, b) => a.entrega.localeCompare(b.entrega));
  const feed = feedReciente(8);
  morph($('#lateral'), semanaHtml() + (window.VT_TAREAS && !S.sinDb ? VT_TAREAS.lateralHtml() : '') + `
    <section class="sec" data-k="sec-vivos"><h2><span class="sq" style="--c:var(--ok)">${ic('rayo')}</span>Trabajando ahora<span class="badge" data-pop>${vivos.length}</span></h2><ul class="plist">${vivos.map(([q, c]) => `<li data-k="vivo-${q}" data-abrir="${esc(c.proyectoId)}">${av(q, 'av-sm')}<span class="tx"><b>${esc(nombre(q))}</b><br><span class="sub">${esc(S.proyectos.get(c.proyectoId).nombre)}</span></span><span class="r" data-desde="${Number(c.inicio)}">${fmtReloj(Date.now() - c.inicio)}</span></li>`).join('') || '<li class="vacio" data-k="vivo-0">Nadie tiene el cronómetro encendido.</li>'}</ul></section>
    <section class="sec" data-k="sec-entregas"><h2><span class="sq" style="--c:var(--st-ajustes)">${ic('calendario')}</span>Entregas próximas<span class="badge" data-pop>${proximas.length}</span></h2><ul class="plist">${proximas.map(p => { const e = infoEntrega(p); return `<li data-k="ent-${esc(p.id)}" data-abrir="${esc(p.id)}">${av(p.encargado, 'av-sm')}<span class="tx"><b>${esc(p.nombre)}</b><br><span class="sub ${e.cls}">${esc(e.txt)}</span></span><span class="pill st-${esc(p.estado || 'pendiente')}"><span class="dot"></span>${esc((ES[p.estado] || ES.pendiente).nombre)}</span></li>`; }).join('') || '<li class="vacio" data-k="ent-0">Nada vence en los próximos 7 días.</li>'}</ul></section>
    <section class="sec" data-k="sec-act"><h2><span class="sq" style="--c:var(--st-revision)">${ic('pulso')}</span>Actividad reciente</h2><ul class="plist">${feed.map(i => `<li data-k="act-${esc(i.k)}" data-abrir="${esc(i.pid)}">${avQuien(i.quien, i.pid, 'av-sm')}<span class="tx">${i.html}<br><span class="sub">${esc(fmtRel(i.f))}</span></span><span></span></li>`).join('') || '<li class="vacio" data-k="act-0">Aquí aparecen las notas, las horas y los cambios del equipo.</li>'}</ul></section>`, { animar: ANIM.listo && tableroVisible(), alEntrar: (el, i) => MOV.blurInSm(el, i * CASCADA.items) });
}

/* =====================================================================
   Detalle de un proyecto
   ===================================================================== */
function rutaActual() { const m = /^#proyecto-([A-Za-z0-9]+)$/.exec(location.hash); return m ? m[1] : null; }
function aplicarRuta() {
  if (S.portal) return;
  const id = rutaActual();
  if (id) { if (S.proyectos.has(id)) { if (C.cliente) cerrarCliente(true); abrirDetalle(id); } else if (!S.cargando && S.conectado) { location.hash = hashDe(C.seccion); } return; }
  if (S.detalle && S.detalle !== '__ejemplo') cerrarDetalle(true);
  crmRuta(location.hash.slice(1));
}
function irAProyecto(id) { if (!S.proyectos.has(id)) return; if (location.hash === '#proyecto-' + id) abrirDetalle(id); else location.hash = 'proyecto-' + id; }
async function cargarDetalle(pid) {
  const token = ++S.detToken;
  try {
    const j = await api('detalle', { query: { id: pid } });
    if (token !== S.detToken || S.detalle !== pid) return;
    S.detVersiones = (j.versiones || []).map(v => Object.assign(v, { fecha: aLocal(v.fecha) }));
    S.detActividad = (j.actividad || []).map(a => Object.assign(a, { fecha: aLocal(a.fecha) }));
    pintarHistorial(); pintarVersionesSelect(); pintarDetalles(); pintarNotas(); pintarDetalleContexto();
  } catch (e) { /* se vuelve a intentar con el próximo cambio */ }
}
function abrirDetalle(id) {
  if (S.detalle === id) return;
  const el = $('#detalle');
  const desdeTablero = tableroVisible();
  S.detalle = id; S.ultimaVersionVista = null; C.hiloPid = null; C.hilo = null;
  cancelarCierreDetalle();
  ['#nLista', '#tLista', '#hVersiones', '#hActividad'].forEach(x => { $(x).innerHTML = ''; });
  el.hidden = false; el.classList.remove('demo');
  document.body.classList.add('con-detalle');
  $('#nTexto').value = '';
  S.detVersiones = []; S.detActividad = [];
  cargarDetalle(id);
  pintarDetalle(true);
  if (window.VT_TAREAS) VT_TAREAS.pintarDetalle();
  const p = S.proyectos.get(id);
  S.ultimaVersionVista = p.version ? p.version.id : null;
  verVersion(p);
  selTab(S.tab);
  animarAbrirDetalle(desdeTablero);
}
function cerrarDetalle(desdeRuta) {
  S.detToken++;
  S.detalle = null; tokenVisor++;
  document.body.classList.remove('con-detalle');
  if (!desdeRuta && rutaActual()) { const v = C.volverA; C.volverA = null; location.hash = v ? v.slice(1) : hashDe(C.seccion); }
  animarCerrarDetalle(() => { V.limpiar(); const d = $('#detalle'); d.hidden = true; d.classList.remove('expand', 'demo'); });
  volverTablero();
  pintar();
}
function selTab(t) {
  const antes = S.tab, visible = !$('#detalle').hidden;
  S.tab = t;
  if (t === 'tareas' && window.VT_TAREAS) VT_TAREAS.pintarDetalle();
  $$('#detalle .tab').forEach(b => b.setAttribute('aria-selected', String(b.dataset.tab === t)));
  $$('#detalle .tab-panel').forEach(p => { p.hidden = p.id !== 'tp-' + t; });
  const act = $(`#detalle .tab[data-tab="${t}"]`);
  moverIndicador($('#detalle .tabs'), act, visible);
  if (antes !== t && visible) {
    MOV.cruce(act);
    const viejo = $(`#detalle .tab[data-tab="${antes}"]`);
    if (viejo) MOV.cruce(viejo);
    cascada(Array.from($('#tp-' + t).children).filter(x => !x.hidden), MOV.blurInSm, 0, CASCADA.items);
  }
}
function pintarDetalle(inicial) {
  const p = S.proyectos.get(S.detalle);
  if (!p) { if (!S.cargando) { toast('Ese proyecto ya no existe.'); cerrarDetalle(); } return; }
  const n = $('#dNombre'); if (document.activeElement !== n) n.value = p.nombre || '';
  n.readOnly = !S.puedeEscribir;
  const est = $('#dEstado');
  est.innerHTML = ESTADOS.map(e => `<option value="${e.id}">${esc(e.nombre)}</option>`).join(''); est.value = p.estado || 'pendiente'; est.disabled = !S.puedeEscribir;
  $('#dEstadoCtl').className = 'ctl ctl-estado st-' + (p.estado || 'pendiente');
  const enc = $('#dEncargado');
  enc.innerHTML = '<option value="">Sin encargado</option>' + MIEMBROS.map(m => `<option value="${m.id}">${esc(m.nombre)}</option>`).join(''); enc.value = p.encargado || ''; enc.disabled = !S.puedeEscribir;
  $('#dEncAv').outerHTML = av(p.encargado, 'av-sm').replace('class="av', 'id="dEncAv" class="av');
  const ent = infoEntrega(p);
  $('#dEntrega').className = 'd-due ' + (ent ? ent.cls : ''); $('#dEntrega').textContent = ent ? ent.txt : '';
  const vivos = cronosDe(p.id);
  $('#dLive').hidden = !vivos.length; $('#dLive').textContent = vivos.map(([q]) => nombre(q)).join(', ') + (vivos.length ? (vivos.length === 1 ? ' trabajando' : ' trabajando') : '');
  const ag = agregados();
  const pend = ag.pend.get(p.id) || 0;
  ponerTexto($('#nNotas'), String(pend)); ponerTexto($('#nTiempo'), fmtH(ag.minutos.get(p.id) || 0));
  if (!inicial && p.version && p.version.id !== S.ultimaVersionVista) {
    const siguiendo = !V.verId || V.verId === S.ultimaVersionVista;
    S.ultimaVersionVista = p.version.id;
    const nueva = !S.detVersiones.length || Number(p.version.n) >= Math.max(...S.detVersiones.map(v => Number(v.n) || 0));
    if (siguiendo) { verVersion(p); if (p.version.por !== S.yo && nueva) toast(`${nombre(p.version.por)} subió la versión v${p.version.n}.`); else if (!nueva && S.restaurando !== p.version.id) toast(`La versión actual ahora es la v${p.version.n}.`); }
  }
  pintarNotas(); pintarTiempo(); pintarDetalles(); pintarHistorial(); pintarVersionesSelect(); pintarDetalleContexto();
  $('#hSubir').hidden = !(S.puedeSubir && S.puedeEscribir);
  $('#dNuevaVersion').hidden = !(S.puedeSubir && S.puedeEscribir);
}
function pintarDetalleContexto() {
  const ver = S.detVersiones.find(v => v.id === V.verId);
  const ok = !!V.files && S.detalle && S.detalle !== '__ejemplo';
  $('#nCtxWrap').hidden = !ok;
  if (ok) $('#nCtxTxt').textContent = `${V.pagina}${ver ? ' · v' + ver.n : ''}`;
}
function pintarVersionesSelect() {
  const vd = $('#vDescargar'); if (vd) vd.hidden = !(V.verId && S.detalle && S.detalle !== '__ejemplo');
  const sel = $('#vVersion');
  const vs = S.detVersiones;
  sel.hidden = vs.length < 2 || S.detalle === '__ejemplo';
  if (sel.hidden) return;
  const p = S.proyectos.get(S.detalle);
  sel.innerHTML = vs.map(v => `<option value="${esc(v.id)}">v${Number(v.n) || 1} · ${p && p.version && p.version.id === v.id ? 'actual' : esc(fmtDia(hoyISO(new Date(v.fecha))))}</option>`).join('');
  if (V.verId) sel.value = V.verId;
}
function pintarNotas() {
  const pid = S.detalle;
  const todas = S.notas.filter(n => n.proyectoId === pid).sort((a, b) => (b.creada || 0) - (a.creada || 0));
  const pend = todas.filter(n => !n.resuelta);
  const lista = S.verResueltas ? todas : pend;
  $('#nTitulo').textContent = S.verResueltas ? `Todas las notas (${todas.length})` : `Pendientes (${pend.length})`;
  $('#nVerResueltas').checked = S.verResueltas;
  $('#nTexto').disabled = !S.puedeEscribir; $('#nGuardar').disabled = !S.puedeEscribir;
  const vers = new Map(S.detVersiones.map(v => [v.id, v]));
  morph($('#nLista'), lista.map(n => {
    const v = n.versionId && vers.get(n.versionId);
    const ctx = n.pagina ? `<button type="button" class="ctx" data-ctx-pagina="${esc(n.pagina)}" data-ctx-version="${esc(n.versionId || '')}" title="Abrir esta página en la vista previa">${esc(n.pagina)}${v ? ' · v' + Number(v.n) : (n.versionN ? ' · v' + Number(n.versionN) : '')}</button>` : '';
    return `<article class="nota${n.autor === S.yo ? ' mia' : ''}${n.resuelta ? ' resuelta' : ''}" data-k="nota-${esc(n.id)}" style="--m:${MI[n.autor] ? MI[n.autor].color : 'var(--muted)'}">
      <div class="nota-h">${av(n.autor, 'av-sm')}<b>${esc(nombre(n.autor))}</b><time title="${esc(fmtFecha(n.creada))}">${esc(fmtRel(n.creada))}</time>${ctx}</div>
      <p class="nota-t">${esc(n.texto)}</p>
      <div class="nota-f"><label class="check"><input type="checkbox" data-resolver="${esc(n.id)}"${n.resuelta ? ' checked' : ''}${S.puedeEscribir ? '' : ' disabled'}> Resuelta${n.resuelta && n.resueltaPor ? ` por ${esc(nombre(n.resueltaPor))}` : ''}</label>${S.puedeEscribir && (n.autor === S.yo || S.esAdmin) ? `<button type="button" class="linklike" data-borrar-nota="${esc(n.id)}">Eliminar</button>` : ''}</div>
    </article>`;
  }).join('') || `<p class="empty-small" data-k="notas-vacio">${todas.length ? 'No hay notas pendientes.' : 'Todavía no hay notas. Revisa la vista previa y deja la primera.'}</p>`, { animar: !$('#detalle').hidden, alEntrar: (el, i) => (el.classList.contains('nota') ? MOV.burbuja(el, i * CASCADA.chat) : MOV.blurInSm(el)) });
}
async function agregarNota() {
  const t = $('#nTexto'); const texto = t.value.trim();
  if (!texto) { t.focus(); return; }
  const pid = S.detalle;
  const ver = S.detVersiones.find(v => v.id === V.verId);
  const datos = { proyectoId: pid, texto: texto.slice(0, 4000) };
  if ($('#nCtx').checked && V.files && !$('#nCtxWrap').hidden) Object.assign(datos, { pagina: V.pagina, versionId: V.verId || null, versionN: ver ? ver.n : null });
  $('#nGuardar').disabled = true;
  const r = await guardar(() => api('crearNota', { datos }));
  $('#nGuardar').disabled = false;
  if (!r) return;
  t.value = '';
  if (r.id && !S.notas.some(n => n.id === r.id)) { S.notas.push(Object.assign({ id: r.id, autor: S.yo, creada: Date.now(), resuelta: false }, datos)); pintar(); }
}
function pintarTiempo() {
  const pid = S.detalle; if (!pid) return;
  const p = S.proyectos.get(pid);
  const mio = S.yo && S.cronos.get(S.yo);
  const otros = cronosDe(pid).filter(([q]) => q !== S.yo);
  let h;
  if (!S.puedeEscribir) h = `<div class="timer"><p>El cronómetro necesita permiso para registrar horas.</p></div>`;
  else if (mio && mio.proyectoId === pid) h = `<div class="timer corriendo"><div class="clock-big" data-desde="${Number(mio.inicio)}">${fmtReloj(Date.now() - mio.inicio)}</div><p>Tu cronómetro corre en este proyecto desde las ${esc(fmtFecha(mio.inicio).split(', ')[1])}.</p><div class="row"><button type="button" class="btn btn-ink" data-accion="detener">${ic('stop')}Detener y guardar</button></div></div>`;
  else if (mio) h = `<div class="timer"><div class="clock-big">00:00:00</div><p>Tu cronómetro corre en «${esc((S.proyectos.get(mio.proyectoId) || {}).nombre || 'otro proyecto')}» (<span data-desde="${Number(mio.inicio)}">${fmtReloj(Date.now() - mio.inicio)}</span>). Si lo pasas aquí, ese tiempo se guarda primero.</p><div class="row"><button type="button" class="btn btn-ink" data-accion="iniciar">${ic('play')}Pasar el cronómetro aquí</button></div></div>`;
  else h = `<div class="timer"><div class="clock-big">00:00:00</div><p>${S.yo ? `Registra el tiempo de <b>${esc(nombre(S.yo))}</b> en este proyecto.` : 'Elige tu usuario para usar el cronómetro.'}</p><div class="row"><button type="button" class="btn btn-ink" data-accion="iniciar">${ic('play')}Iniciar cronómetro</button></div></div>`;
  if (otros.length) h += `<p class="muted" style="margin:0;font-size:12.5px">${otros.map(([q, c]) => `<span class="live">${esc(nombre(q))}</span> trabajando · <span class="mono" data-desde="${Number(c.inicio)}">${fmtReloj(Date.now() - c.inicio)}</span>`).join('<br>')}</p>`;
  $('#tCrono').innerHTML = h;
  const regs = S.tiempos.filter(t => t.proyectoId === pid).sort((a, b) => String(b.fecha).localeCompare(String(a.fecha)) || (b.creado || 0) - (a.creado || 0));
  const total = regs.reduce((s, t) => s + (Number(t.minutos) || 0), 0);
  const est = Number(p.horasEstimadas) || 0;
  const porM = MIEMBROS.map(m => [m, regs.filter(t => t.miembro === m.id).reduce((s, t) => s + (Number(t.minutos) || 0), 0)]).filter(([, v]) => v > 0);
  const maxM = Math.max(1, ...porM.map(([, v]) => v));
  $('#tResumen').innerHTML = `<div class="totals"><div class="stat"><span>Registrado</span><b>${fmtH(total)}</b></div><div class="stat"><span>Estimado</span><b>${est ? esc(String(est).replace('.', ',')) + ' h' : '—'}</b></div></div>
    ${est ? `<div class="meter${total / 60 > est ? ' over' : ''}" style="margin-top:10px" title="${Math.round(total / 60 / est * 100)}% de lo estimado"><i style="width:${Math.min(100, total / 60 / est * 100)}%"></i></div>` : ''}
    ${porM.length ? `<div class="per" style="margin-top:12px">${porM.map(([m, v]) => `<div class="week-row">${av(m.id, 'av-sm')}<div class="bar" style="--m:${m.color}"><i style="width:${(v / maxM * 100).toFixed(1)}%"></i></div><span class="v">${fmtH(v)}</span></div>`).join('')}</div>` : ''}`;
  $('#tCuenta').textContent = regs.length || '';
  morph($('#tLista'), regs.map(t => `<li data-k="t-${esc(t.id)}">${av(t.miembro, 'av-sm')}<span><span>${esc(nombre(t.miembro))} · ${esc(fmtDia(t.fecha))}</span>${t.nota ? `<br><span class="sub">${esc(t.nota)}</span>` : (t.origen === 'cronometro' ? '<br><span class="sub">Cronómetro</span>' : '')}</span><span class="dur">${esc(fmtDur(t.minutos))}</span>${S.puedeEscribir && (t.miembro === S.yo || t.por === S.yo || S.esAdmin) ? `<button type="button" class="x-btn" data-borrar-tiempo="${esc(t.id)}" title="Eliminar registro" aria-label="Eliminar registro">${ic('trash')}</button>` : '<span></span>'}</li>`).join('') || '<li style="display:block;border:0" class="muted" data-k="t-0">Aún no hay horas registradas.</li>', { animar: !$('#detalle').hidden, alEntrar: (el, i) => MOV.fila(el, i * CASCADA.filas) });
  const q = $('#tQuien');
  if (!q.options.length) { q.innerHTML = MIEMBROS.map(m => `<option value="${m.id}">${esc(m.nombre)}</option>`).join(''); }
  if (document.activeElement !== q && S.yo && !q.dataset.tocado) q.value = S.yo;
  const f = $('#tFecha'); if (!f.value) f.value = hoyISO();
  $$('#tForm input, #tForm select, #tForm button').forEach(x => { x.disabled = !S.puedeEscribir; });
}
function pintarDetalles() {
  const p = S.proyectos.get(S.detalle); if (!p) return;
  const setv = (el, v) => { if (document.activeElement !== el) el.value = v; el.disabled = !S.puedeEscribir; };
  const prio = $('#fPrio'); if (!prio.options.length) prio.innerHTML = PRIOS.map(x => `<option value="${x.id}">${esc(x.nombre)}</option>`).join('');
  setv($('#fDesc'), p.descripcion || ''); setv(prio, p.prioridad || 'media'); setv($('#fEntrega'), p.entrega || ''); setv($('#fHoras'), p.horasEstimadas == null ? '' : p.horasEstimadas);
  const fc = $('#fCli');
  const opcCli = '<option value="">Sin cliente</option>' + [...C.clientes.values()].sort((a, b) => String(a.nombre).localeCompare(String(b.nombre), 'es')).map(c => `<option value="${esc(c.id)}">${esc(c.nombre)}</option>`).join('') + (p.clienteId && !C.clientes.has(p.clienteId) ? `<option value="${esc(p.clienteId)}">${C.listo ? 'Cliente eliminado' : 'Cargando…'}</option>` : '');
  if (fc._html !== opcCli && document.activeElement !== fc) { fc._html = opcCli; fc.innerHTML = opcCli; }
  setv(fc, p.clienteId || '');
  $('#fCliVer').hidden = !(p.clienteId && C.clientes.has(p.clienteId));
  const ini = $('#fInicio');
  const actual = S.detVersiones.find(v => p.version && v.id === p.version.id);
  const pags = actual ? actual.paginas : (V.paginas || []);
  ini.innerHTML = pags.length ? pags.map(x => `<option value="${esc(x)}">${esc(x)}</option>`).join('') : '<option value="">Sin páginas</option>';
  setv(ini, p.paginaInicio && pags.includes(p.paginaInicio) ? p.paginaInicio : (actual ? actual.entrada : (pags[0] || '')));
  ini.disabled = !S.puedeEscribir || !pags.length;
  $('#fInfo').innerHTML = `<dt>Creado</dt><dd>${esc(nombre(p.creadoPor))} · ${esc(fmtFecha(p.creado))}</dd><dt>Actualizado</dt><dd>${esc(fmtRel(p.actualizado))}</dd>${p.estadoDesde ? `<dt>En este estado</dt><dd>${esc(fmtRel(p.estadoDesde).replace('hace ', 'desde hace '))}</dd>` : ''}${p.version ? `<dt>Versión actual</dt><dd>v${Number(p.version.n)} · ${esc(p.version.nombreZip || '')} · ${Number(p.version.archivos) || 0} archivos · ${esc(fmtBytes(p.version.bytes))}</dd>` : ''}`;
  const bz = $('#fBorrar');
  bz.hidden = !(S.puedeBorrar && S.puedeEscribir);
  if (!bz.hidden && !bz.dataset.confirmando) bz.innerHTML = `<p>Eliminar el proyecto borra sus versiones, archivos, notas y horas.</p><div class="row"><button type="button" class="btn btn-danger btn-sm" data-accion="borrar-pedir">${ic('trash')}Eliminar proyecto</button></div>`;
}
function pintarHistorial() {
  const p = S.proyectos.get(S.detalle); if (!p) return;
  morph($('#hVersiones'), S.detVersiones.map(v => { const actual = p.version && p.version.id === v.id, cambios = cambiosDe(v), n = Number(v.n) || 1; return `<li data-k="v-${esc(v.id)}" class="${actual ? 'actual' : ''}"><span class="vn">v${n}</span><span class="v-tx"><span>${esc(v.nombreZip || 'proyecto.zip')} · ${Number(v.archivos)} archivos · ${esc(fmtBytes(v.bytes))}${actual ? ' · <b class="v-act">Actual</b>' : ''}</span><br><span class="sub">${esc(nombre(v.subidoPor))} · ${esc(fmtFecha(v.fecha))}</span>${cambios ? `<span class="v-cambios">${esc(cambios)}</span>` : ''}</span><span class="v-acc"><button type="button" class="btn btn-sm${V.verId === v.id ? ' btn-ink' : ''}" data-ver-version="${esc(v.id)}">${V.verId === v.id ? 'Viendo' : 'Ver'}</button><button type="button" class="btn btn-sm btn-icon" data-descargar-version="${esc(v.id)}" title="Descargar la v${n} (.zip)" aria-label="Descargar la v${n} como .zip">${ic('descargar')}</button>${!actual && S.puedeEscribir ? `<button type="button" class="btn btn-sm btn-icon" data-restaurar-version="${esc(v.id)}" title="Volver a la v${n}" aria-label="Volver a la v${n}">${ic('restaurar')}</button>` : ''}</span></li>`; }).join('') || '<li style="display:block;border:0" class="muted" data-k="v-0">Este proyecto aún no tiene versiones.</li>', { animar: !$('#detalle').hidden, alEntrar: (el, i) => MOV.blurInSm(el, i * CASCADA.items) });
  morph($('#hActividad'), S.detActividad.map(a => `<li data-k="h-${esc(a.id || (a.fecha + a.tipo + a.usuario))}">${avQuien(a.usuario, a.proyectoId, 'av-sm')}<span>${textoActividad(a)}<br><span class="sub">${esc(fmtFecha(a.fecha))}</span></span></li>`).join('') || '<li class="muted" style="display:block" data-k="h-0">Sin actividad todavía.</li>', { animar: !$('#detalle').hidden, alEntrar: (el, i) => MOV.blurInSm(el, i * CASCADA.items) });
}
function pintarArchivos() {
  const m = V.manifiesto;
  if (!V.files) { $('#aResumen').textContent = 'No hay archivos cargados.'; $('#aLista').innerHTML = ''; return; }
  const items = [...V.files].map(([p, f]) => ({ p, s: f.s })).sort((a, b) => a.p.localeCompare(b.p));
  const total = items.reduce((s, x) => s + (x.s || 0), 0);
  $('#aResumen').textContent = `${items.length} archivos · ${fmtBytes(total)}${m && m.nombreZip ? ' · ' + m.nombreZip : ''}`;
  let dirAnt = null, h = '';
  for (const it of items) {
    const i = it.p.lastIndexOf('/'), dir = i < 0 ? '' : it.p.slice(0, i + 1), base = i < 0 ? it.p : it.p.slice(i + 1);
    if (dir !== dirAnt) { if (dir) h += `<li class="dir"><span>${esc(dir)}</span><span></span></li>`; dirAnt = dir; }
    h += `<li><span>${esHtml(it.p) ? `<button type="button" class="linklike" data-abrir-pagina="${esc(it.p)}" title="Ver esta página">${esc(base)}</button>` : esc(base)}</span><span class="sz">${esc(fmtBytes(it.s))}</span></li>`;
  }
  if (m && m.omitidos && m.omitidos.length) h += `<li class="dir"><span>No se guardaron</span><span></span></li>` + m.omitidos.map(o => `<li><span>${esc(o.p)}</span><span class="sz">${esc(o.r)}</span></li>`).join('');
  $('#aLista').innerHTML = h;
}

/* =====================================================================
   Proyecto de ejemplo (no se guarda)
   ===================================================================== */
function archivosEjemplo() {
  const svgIcono = (forma, color) => `<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 40 40"><rect width="40" height="40" rx="10" fill="${color}" opacity=".15"/>${forma.replace(/C/g, color)}</svg>`;
  const t = {
    'index.html': `<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Estudio Cordillera</title>
<link rel="stylesheet" href="css/estilos.css">
<script src="js/main.js" defer><\/script>
</head>
<body>
<header class="nav"><img src="img/logo.svg" alt="Cordillera" width="132" height="32"><nav><a href="#servicios">Servicios</a><a href="#contacto">Contacto</a><a href="nosotros.html">Nosotros</a></nav><button id="tema" type="button">Cambiar tema</button></header>
<section class="hero"><h1>Sitios que se sienten rápidos</h1><p>Proyecto de ejemplo para la Vitrina: estilos con @import, imágenes, JavaScript diferido, datos JSON, varias páginas y anclas.</p><a class="cta" href="#contacto">Hablemos</a></section>
<section id="servicios"><h2>Servicios</h2><div id="lista" class="grid"></div></section>
<section id="contacto"><h2>Contacto</h2><form id="form"><input name="correo" type="email" placeholder="tu@correo.com" required><button>Enviar</button></form><p id="ok" hidden>¡Gracias! Te escribimos pronto.</p></section>
<footer>© <span id="anio"></span> Estudio Cordillera · <a href="nosotros.html#equipo">Equipo</a></footer>
</body>
</html>`,
    'nosotros.html': `<!DOCTYPE html>
<html lang="es">
<head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>Nosotros · Estudio Cordillera</title><link rel="stylesheet" href="css/estilos.css"></head>
<body>
<header class="nav"><a href="index.html"><img src="img/logo.svg" alt="Cordillera" width="132" height="32"></a><nav><a href="index.html#servicios">Servicios</a><a href="index.html#contacto">Contacto</a></nav></header>
<section class="hero corto"><h1>Nosotros</h1><p>Un equipo pequeño que diseña y construye sitios web.</p></section>
<section id="equipo"><h2>Equipo</h2><div class="grid"><div class="tarjeta"><h3>Dirección</h3><p>Estrategia y relación con clientes.</p></div><div class="tarjeta"><h3>Desarrollo</h3><p>Maquetación, rendimiento y accesibilidad.</p></div></div></section>
<footer><a href="index.html">Volver al inicio</a></footer>
</body>
</html>`,
    'css/base.css': `*{box-sizing:border-box}body{margin:0}img{max-width:100%;display:block}html{scroll-behavior:smooth}`,
    'css/estilos.css': `@import url("base.css");
:root{--tinta:#1d2733;--acento:#e4572e;--fondo:#fbfaf7}
html[data-tema="oscuro"]{--tinta:#eef1f5;--fondo:#141a22}
body{font-family:system-ui,-apple-system,"Segoe UI",sans-serif;color:var(--tinta);background:var(--fondo);transition:background .3s}
.nav{display:flex;align-items:center;gap:24px;padding:18px 6vw}
.nav nav{display:flex;gap:18px;margin-left:auto}
.nav a{color:inherit;text-decoration:none;font-weight:600}
.hero{padding:12vh 6vw 16vh;background:url("../img/montanas.svg") bottom center/100% 45% no-repeat,linear-gradient(#ffe8d6,var(--fondo))}
html[data-tema="oscuro"] .hero{background:url("../img/montanas.svg") bottom center/100% 45% no-repeat,linear-gradient(#26303d,var(--fondo))}
.hero.corto{padding:8vh 6vw 12vh}
.hero h1{font-size:clamp(2.2rem,6vw,4.4rem);line-height:1;max-width:12ch;margin:0 0 16px}
.hero p{max-width:46ch;font-size:1.1rem}
.cta{display:inline-block;margin-top:18px;padding:12px 20px;background:var(--acento);color:#fff;border-radius:999px;text-decoration:none;font-weight:700}
section{padding:64px 6vw}
.grid{display:grid;grid-template-columns:repeat(auto-fit,minmax(220px,1fr));gap:16px}
.tarjeta{padding:20px;border:1px solid rgba(0,0,0,.08);border-radius:14px;background:rgba(255,255,255,.7)}
html[data-tema="oscuro"] .tarjeta{background:rgba(255,255,255,.04);border-color:rgba(255,255,255,.12)}
form{display:flex;gap:8px;flex-wrap:wrap}
input{padding:12px 14px;border-radius:10px;border:1px solid #c9ced6;min-width:240px}
button{padding:12px 18px;border-radius:10px;border:0;background:var(--tinta);color:var(--fondo);font-weight:700;cursor:pointer}
footer{padding:32px 6vw;opacity:.75}
@media (max-width:640px){.nav nav{display:none}}`,
    'js/main.js': `document.getElementById('anio').textContent = new Date().getFullYear();
var guardado = localStorage.getItem('tema');
if (guardado) document.documentElement.dataset.tema = guardado;
document.getElementById('tema').addEventListener('click', function () {
  var nuevo = document.documentElement.dataset.tema === 'oscuro' ? 'claro' : 'oscuro';
  document.documentElement.dataset.tema = nuevo;
  localStorage.setItem('tema', nuevo);
});
fetch('data/servicios.json').then(function (r) { return r.json(); }).then(function (lista) {
  document.getElementById('lista').innerHTML = lista.map(function (s) {
    return '<article class="tarjeta"><img src="img/' + s.icono + '" alt="" width="40" height="40"><h3>' + s.nombre + '</h3><p>' + s.texto + '</p></article>';
  }).join('');
});
document.getElementById('form').addEventListener('submit', function (e) {
  e.preventDefault();
  document.getElementById('ok').hidden = false;
});`,
    'data/servicios.json': JSON.stringify([
      { nombre: 'Diseño web', texto: 'Sitios claros que guían a cada visitante.', icono: 'icono-1.svg' },
      { nombre: 'Desarrollo', texto: 'HTML, CSS y JavaScript sin peso de más.', icono: 'icono-2.svg' },
      { nombre: 'Mantenimiento', texto: 'Cambios rápidos y medición mes a mes.', icono: 'icono-3.svg' },
    ], null, 2),
    'img/logo.svg': '<svg xmlns="http://www.w3.org/2000/svg" width="132" height="32" viewBox="0 0 132 32"><path d="M2 28 12 10l6 9 6-11 10 20z" fill="#e4572e"/><text x="42" y="22" font-family="system-ui, sans-serif" font-size="15" font-weight="700" fill="#7a8796">Cordillera</text></svg>',
    'img/montanas.svg': '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1200 300" preserveAspectRatio="none"><path d="M0 300V210l160-90 140 80 170-120 170 130 160-80 180 90 220-110v190z" fill="#f4b393" opacity=".6"/><path d="M0 300v-50l220-80 200 80 180-90 220 100 180-70 200 50v60z" fill="#e4572e" opacity=".35"/></svg>',
    'img/icono-1.svg': svgIcono('<circle cx="20" cy="20" r="9" fill="C"/>', '#e4572e'),
    'img/icono-2.svg': svgIcono('<rect x="11" y="11" width="18" height="18" rx="4" fill="C"/>', '#2f72e4'),
    'img/icono-3.svg': svgIcono('<path d="M20 10l10 18H10z" fill="C"/>', '#1d9460'),
  };
  const files = new Map();
  for (const [p, txt] of Object.entries(t)) { const m = mimeDe(p); const blob = new Blob([txt], { type: m }); files.set(p, { blob, m, s: blob.size }); }
  return files;
}
function abrirVistaSinGuardar(files, paginas, entrada, titulo, clave) {
  if (S.detalle && S.detalle !== '__ejemplo') cerrarDetalle();
  const desdeTablero = tableroVisible();
  S.detalle = '__ejemplo';
  cancelarCierreDetalle();
  const el = $('#detalle'); el.hidden = false; el.classList.add('demo');
  document.body.classList.add('con-detalle');
  $('#dNombre').value = titulo; $('#dNombre').readOnly = true;
  $('#vVersion').hidden = true;
  V.limpiar();
  V.cargar({ files, paginas, pagina: entrada, clave: clave || '__ejemplo', raiz: dirDe(entrada) });
  pintarArchivos();
  animarAbrirDetalle(desdeTablero);
}
function abrirEjemplo() { abrirVistaSinGuardar(archivosEjemplo(), ['index.html', 'nosotros.html'], 'index.html', 'Estudio Cordillera'); }

/* =====================================================================
   Ventana de subida
   ===================================================================== */
const Sub = {
  modo: 'nuevo', pid: null, zip: null, ocupado: false, cancelado: false, foco: null,
  abrir(modo, pid) {
    if (!S.sinDb && !S.yo) { mostrarLogin(); return; }
    this.modo = modo; this.pid = pid || null; this.zip = null; this.ocupado = false; this.cancelado = false;
    this.foco = document.activeElement;
    const nuevo = modo === 'nuevo';
    $('#mSubirT').textContent = S.sinDb ? 'Probar un proyecto' : (nuevo ? 'Nuevo proyecto' : `Nueva versión · ${(S.proyectos.get(pid) || {}).nombre || ''}`);
    $('#sCampos').hidden = !nuevo || S.sinDb;
    $('#sCambiosWrap').hidden = nuevo;
    $('#sEnviar').textContent = S.sinDb ? 'Ver vista previa' : (nuevo ? 'Crear proyecto' : 'Subir versión');
    $('#sZip').hidden = true; $('#sZip').innerHTML = '';
    $('#sDropT').textContent = 'Arrastra aquí el .zip del proyecto';
    $('#sDropS').textContent = nuevo && !S.sinDb ? 'o haz clic para elegirlo. También puedes crear el proyecto ahora y subir el .zip después.' : 'o haz clic para elegirlo. Debe tener al menos un archivo .html.';
    $('#sArchivo').value = '';
    $('#sNombre').value = ''; $('#sDesc').value = ''; $('#sEntrega').value = ''; $('#sHoras').value = ''; $('#sCambios').value = '';
    $('#sEstado').innerHTML = ESTADOS.map(e => `<option value="${e.id}">${esc(e.nombre)}</option>`).join(''); $('#sEstado').value = 'progreso';
    $('#sPrio').innerHTML = PRIOS.map(x => `<option value="${x.id}">${esc(x.nombre)}</option>`).join(''); $('#sPrio').value = 'media';
    $('#sEncargado').innerHTML = MIEMBROS.map(m => `<label style="--m:${m.color}"><input type="radio" name="sEnc" value="${m.id}"${m.id === S.yo ? ' checked' : ''}>${av(m.id)}${esc(m.nombre)}</label>`).join('');
    $('#sCliente').innerHTML = '<option value="">Sin cliente</option>' + [...C.clientes.values()].sort((a, b) => String(a.nombre).localeCompare(String(b.nombre), 'es')).map(c => `<option value="${esc(c.id)}">${esc(c.nombre)}</option>`).join('');
    $('#sCliente').value = C.subirPara && C.clientes.has(C.subirPara) ? C.subirPara : ''; C.subirPara = null;
    this.estado('');
    this.habilitar();
    $('#sEspacio').hidden = S.sinDb;
    $('#sEspacio').textContent = `Los archivos del panel ocupan ${fmtBytes(S.espacio)} en el hosting. Cada archivo del .zip puede pesar hasta ${S.maxArchivoMb} MB.`;
    abrirModal('#mSubir');
    setTimeout(() => (nuevo && !S.sinDb ? $('#sNombre') : $('#sDrop')).focus(), 30);
  },
  cerrar() {
    if (this.ocupado) { this.cancelado = true; this.estado('Cancelando…'); return; }
    cerrarModal('#mSubir'); if (this.foco && this.foco.focus) this.foco.focus();
  },
  estado(html, progreso) {
    $('#sEstadoTxt').innerHTML = (html ? `<span>${html}</span>` : '') + (progreso != null ? `<div class="progress" role="progressbar" aria-valuemin="0" aria-valuemax="100" aria-valuenow="${Math.round(progreso)}"><i style="width:${progreso}%"></i></div>` : '');
  },
  habilitar() {
    const nuevo = this.modo === 'nuevo';
    const puede = !this.ocupado && (S.sinDb ? !!this.zip : (nuevo ? true : !!this.zip));
    $('#sEnviar').disabled = !puede;
    $$('#mSubir input, #mSubir select, #mSubir textarea').forEach(x => { x.disabled = this.ocupado; });
    $('#sCancelar').textContent = this.ocupado ? 'Cancelar subida' : 'Cancelar';
  },
  async elegir(file) {
    if (!file || this.ocupado) return;
    if (!/\.zip$/i.test(file.name) && !/zip/.test(file.type)) { this.estado('<span class="late">Elige un archivo .zip.</span>'); return; }
    this.ocupado = true; this.habilitar(); this.zip = null;
    this.estado('Leyendo el .zip…', 5);
    try {
      const z = await prepararZip(file, (h, t) => this.estado(`Leyendo el .zip… ${h} de ${t} archivos`, Math.min(95, h / t * 100)));
      this.zip = z;
      $('#sDropT').textContent = 'Cambiar el .zip';
      $('#sDropS').textContent = file.name;
      $('#sZip').hidden = false;
      $('#sZip').innerHTML = `<div class="zipcard"><div class="zt">${ic('box')}${esc(z.nombreZip)}</div><div class="zs">${z.archivos.length} archivos · ${esc(fmtBytes(z.total))} · ${z.paginas.length} ${z.paginas.length === 1 ? 'página' : 'páginas'}</div>
        <label class="field"><span>Página de inicio</span><select class="select" id="sInicio">${z.paginas.map(p => `<option value="${esc(p)}"${p === z.entrada ? ' selected' : ''}>${esc(p)}</option>`).join('')}</select></label>
        ${z.omitidos.length ? `<ul class="warns">${z.omitidos.slice(0, 8).map(o => `<li>${esc(o.p)}: ${esc(o.r)}</li>`).join('')}${z.omitidos.length > 8 ? `<li>y ${z.omitidos.length - 8} más</li>` : ''}</ul>` : ''}</div>`;
      $('#sInicio').addEventListener('change', (e) => { this.zip.entrada = e.target.value; });
      if (this.modo === 'nuevo' && !$('#sNombre').value.trim()) $('#sNombre').value = z.titulo || file.name.replace(/\.zip$/i, '').replace(/[-_]+/g, ' ');
      this.estado('');
    } catch (e) {
      this.estado(`<span class="late">${esc(mensajeError(e))}</span>`);
    }
    this.ocupado = false; this.habilitar();
  },
  async enviar() {
    if (this.ocupado) return;
    if (S.sinDb) {
      if (!this.zip) return;
      const z = this.zip; cerrarModal('#mSubir');
      abrirVistaSinGuardar(mapaArchivos(z.archivos), z.paginas, z.entrada, z.titulo || z.nombreZip, 'local:' + z.nombreZip);
      return;
    }
    const nuevo = this.modo === 'nuevo';
    const nombreP = $('#sNombre').value.trim();
    if (nuevo && !nombreP) { $('#sNombre').focus(); this.estado('<span class="late">Escribe un nombre para el proyecto.</span>'); return; }
    if (!nuevo && !this.zip) return;
    this.ocupado = true; this.cancelado = false; this.habilitar();
    let pid = nuevo ? null : this.pid;
    const z = this.zip;
    try {
      let res = null;
      if (z) {
        this.estado('Revisando los archivos…', 1);
        res = await subirVersion(z, (fase, a, b, n) => {
          if (fase === 'revisar') this.estado(`Revisando los archivos… ${a} de ${b}`, Math.max(1, Math.min(8, a / b * 8)));
          else if (!b) this.estado('Los archivos ya estaban en el servidor.', 95);
          else this.estado(`Subiendo ${n} ${n === 1 ? 'archivo' : 'archivos'} · ${fmtBytes(a)} de ${fmtBytes(b)}`, 8 + Math.min(87, a / b * 87));
        }, () => this.cancelado);
        if (!res) { this.ocupado = false; this.habilitar(); this.estado('Se canceló la subida.'); return; }
        if (!res.archivos.some(f => esHtml(f.p))) throw new Error('No se pudo guardar ningún archivo .html del proyecto.');
      }
      this.estado('Guardando…', 97);
      if (nuevo) {
        const enc = ($('input[name="sEnc"]:checked') || {}).value || S.yo;
        const horas = parseFloat(String($('#sHoras').value).replace(',', '.'));
        const r = await api('crearProyecto', { datos: {
          nombre: nombreP.slice(0, 120), descripcion: $('#sDesc').value.trim().slice(0, 2000), estado: $('#sEstado').value,
          encargado: MI[enc] ? enc : null, prioridad: $('#sPrio').value, entrega: $('#sEntrega').value || null,
          horasEstimadas: isFinite(horas) && horas > 0 ? horas : null, clienteId: $('#sCliente').value || null,
        } });
        pid = r.id;
        /* Si algo falla después de aquí, el siguiente intento sube la versión a este proyecto en vez de crear otro. */
        this.modo = 'version'; this.pid = pid;
      }
      let version = null;
      if (res) {
        const entrada = res.archivos.some(f => f.p === z.entrada) ? z.entrada : res.archivos.find(f => esHtml(f.p)).p;
        const paginas = z.paginas.filter(p => res.archivos.some(f => f.p === p));
        const cambios = nuevo ? '' : $('#sCambios').value.trim().slice(0, 600);
        const r = await api('crearVersion', { datos: { proyectoId: pid, entrada, paginas, archivos: res.archivos, omitidos: res.omitidos.slice(0, 60), cambios, nombreZip: z.nombreZip.slice(0, 160) } });
        version = r.version;
        version.fecha = aLocal(version.fecha);
        if (S.detalle === pid) S.ultimaVersionVista = version.id;
        const rutas = new Set(res.archivos.map(f => f.p));
        guardarEnCache(version.id, Promise.resolve({ files: mapaArchivos(z.archivos.filter(f => rutas.has(f.p))), paginas, entrada, manifiesto: { nombreZip: z.nombreZip, omitidos: res.omitidos }, faltan: [] }));
      }
      this.ocupado = false;
      cerrarModal('#mSubir');
      toast(nuevo ? `Se creó «${nombreP}».` : `Se subió la versión v${version ? version.n : ''}.`);
      if (nuevo) S.abrirPendiente = pid;
      await refrescar();
      if (nuevo && S.abrirPendiente === pid && S.proyectos.has(pid)) { S.abrirPendiente = null; irAProyecto(pid); }
      if (!nuevo && version && S.detalle === pid) { const p = S.proyectos.get(pid); if (p) verVersion(Object.assign({}, p, { version })); }
    } catch (e) {
      console.error(e);
      this.ocupado = false; this.habilitar();
      const creado = nuevo && pid;
      if (creado) { $('#mSubirT').textContent = `Nueva versión · ${nombreP}`; $('#sCampos').hidden = true; refrescar(); }
      this.estado(`<span class="late">${esc(mensajeError(e))}${creado ? ' El proyecto ya quedó creado: vuelve a intentarlo para subir sus archivos.' : ''}</span>`);
    }
  },
};

/* =====================================================================
   Versiones: descargar como .zip, volver a una versión anterior e historial.
   El .zip se arma en el navegador (sin librerías): deflate con CompressionStream
   cuando conviene, y sin comprimir para imágenes, fuentes y videos.
   ===================================================================== */
Object.assign(ICONOS, {
  descargar: '<path d="M12 4v12M7 11l5 5 5-5M5 20h14"/>',
  restaurar: '<path d="M4 12a8 8 0 1 0 2.4-5.7M4 4.5v4.8h4.8"/><path d="M12 8v4l2.8 1.8"/>',
});
const CRC_TABLA = (() => { const t = new Uint32Array(256); for (let n = 0; n < 256; n++) { let c = n; for (let k = 0; k < 8; k++) c = c & 1 ? 0xEDB88320 ^ (c >>> 1) : c >>> 1; t[n] = c >>> 0; } return t; })();
function crc32(u8) { let c = 0xFFFFFFFF; for (let i = 0; i < u8.length; i++) c = CRC_TABLA[(c ^ u8[i]) & 0xFF] ^ (c >>> 8); return (c ^ 0xFFFFFFFF) >>> 0; }
const YA_COMPRIMIDO = /\.(png|jpe?g|gif|webp|avif|ico|woff2?|mp4|webm|mov|mp3|ogg|m4a|zip|gz|br|pdf)$/i;
async function desinflar(u8) {
  if (typeof CompressionStream !== 'function') return null;
  try { return new Uint8Array(await new Response(new Blob([u8]).stream().pipeThrough(new CompressionStream('deflate-raw'))).arrayBuffer()); } catch (e) { return null; }
}
/* files: Map(ruta → { blob }). Devuelve un Blob .zip con nombres UTF-8. */
async function crearZip(files, alAvanzar) {
  const enc = new TextEncoder(), partes = [], central = [];
  const d = new Date();
  const hora = (d.getHours() << 11) | (d.getMinutes() << 5) | Math.floor(d.getSeconds() / 2);
  const fecha = ((Math.max(1980, d.getFullYear()) - 1980) << 9) | ((d.getMonth() + 1) << 5) | d.getDate();
  let offset = 0, n = 0;
  for (const [ruta, f] of files) {
    const datos = new Uint8Array(await f.blob.arrayBuffer());
    const nombreB = enc.encode(ruta.replace(/^\/+/, ''));
    const crc = crc32(datos);
    let metodo = 0, cuerpo = datos;
    if (datos.length > 256 && !YA_COMPRIMIDO.test(ruta)) { const z = await desinflar(datos); if (z && z.length < datos.length) { metodo = 8; cuerpo = z; } }
    const lh = new DataView(new ArrayBuffer(30));
    lh.setUint32(0, 0x04034b50, true); lh.setUint16(4, 20, true); lh.setUint16(6, 0x0800, true); lh.setUint16(8, metodo, true);
    lh.setUint16(10, hora, true); lh.setUint16(12, fecha, true); lh.setUint32(14, crc, true);
    lh.setUint32(18, cuerpo.length, true); lh.setUint32(22, datos.length, true); lh.setUint16(26, nombreB.length, true); lh.setUint16(28, 0, true);
    partes.push(lh.buffer, nombreB, cuerpo);
    const ch = new DataView(new ArrayBuffer(46));
    ch.setUint32(0, 0x02014b50, true); ch.setUint16(4, 20, true); ch.setUint16(6, 20, true); ch.setUint16(8, 0x0800, true); ch.setUint16(10, metodo, true);
    ch.setUint16(12, hora, true); ch.setUint16(14, fecha, true); ch.setUint32(16, crc, true); ch.setUint32(20, cuerpo.length, true); ch.setUint32(24, datos.length, true);
    ch.setUint16(28, nombreB.length, true); ch.setUint32(42, offset, true);
    central.push(ch.buffer, nombreB);
    offset += 30 + nombreB.length + cuerpo.length;
    n++;
    if (alAvanzar && n % 10 === 0) { alAvanzar(n, files.size); await sleep(0); }
  }
  const tamCentral = central.reduce((t, x) => t + x.byteLength, 0);
  const fin = new DataView(new ArrayBuffer(22));
  fin.setUint32(0, 0x06054b50, true); fin.setUint16(8, n, true); fin.setUint16(10, n, true); fin.setUint32(12, tamCentral, true); fin.setUint32(16, offset, true);
  return new Blob([...partes, ...central, fin.buffer], { type: 'application/zip' });
}
function nombreArchivo(t) { return String(t || 'proyecto').normalize('NFD').replace(/[̀-ͯ]/g, '').replace(/[^A-Za-z0-9]+/g, '-').replace(/^-+|-+$/g, '').toLowerCase().slice(0, 60) || 'proyecto'; }
function vInfo(p, vid) {
  const v = S.detVersiones.find(x => x.id === vid);
  if (v) return v;
  return p && p.version && p.version.id === vid ? { id: vid, n: p.version.n, entrada: p.version.entrada, fecha: p.version.fecha, nombreZip: p.version.nombreZip, archivos: p.version.archivos, bytes: p.version.bytes, subidoPor: p.version.por, paginas: [] } : null;
}
let descargando = false;
async function descargarVersion(pid, vid) {
  const p = S.proyectos.get(pid);
  if (!p || !vid || descargando) return;
  const v = vInfo(p, vid);
  descargando = true;
  const btns = $$(`[data-descargar-version="${vid}"], #vDescargar`);
  btns.forEach(b => { b.disabled = true; });
  toast(`Preparando el .zip de la v${v ? v.n : '?'}…`);
  try {
    const ver = await obtenerVersion(vid);
    if (ver.faltan && ver.faltan.length) toast(`${ver.faltan.length} ${ver.faltan.length === 1 ? 'archivo no se pudo descargar' : 'archivos no se pudieron descargar'} y no van en el .zip.`);
    const zip = await crearZip(ver.files);
    const nombreZip = `${nombreArchivo(p.nombre)}-v${v ? v.n : 1}.zip`;
    const ok = await guardarArchivo(nombreZip, zip);
    if (ok) registrarDescarga(p, v);
  } catch (e) {
    console.error(e);
    toast('No se pudo preparar el .zip: ' + mensajeError(e));
  } finally {
    descargando = false;
    btns.forEach(b => { b.disabled = false; });
  }
}
async function restaurarVersion(pid, vid) {
  const p = S.proyectos.get(pid), v = vInfo(p, vid);
  if (!p || !v || (p.version && p.version.id === vid)) return;
  S.restaurando = vid;
  setTimeout(() => { if (S.restaurando === vid) S.restaurando = null; }, 8000);
  const ok = await guardarRestauracion(p, v);
  if (!ok) return;
  toast(`La v${v.n} es otra vez la versión actual. Las demás siguen en el historial.`);
  if (S.detalle === pid) verVersion(S.proyectos.get(pid) || p, vid);
}
/* Qué cambió en cada versión: sale del historial del proyecto. */
function cambiosDe(v) {
  const a = S.detActividad.find(x => x.tipo === 'version' && Number(x.n) === Number(v.n) && x.detalle);
  return a ? a.detalle : '';
}

/* ===== VERSIONES · DATOS (versión del hosting) ===== */
async function guardarArchivo(nombre, blob) {
  const url = URL.createObjectURL(blob);
  const a = document.createElement('a');
  a.href = url; a.download = nombre; a.rel = 'noopener'; a.style.display = 'none';
  document.body.appendChild(a); a.click(); a.remove();
  setTimeout(() => URL.revokeObjectURL(url), 60000);
  return true;
}
function registrarDescarga(p, v) {
  if (!S.yo || !v || S.portal) return;
  api('registrarDescarga', { datos: { proyectoId: p.id, versionId: v.id } }).then(() => { refrescar(); if (S.detalle === p.id) cargarDetalle(p.id); }).catch(() => null);
}
function guardarRestauracion(p, v) {
  const antes = p.version;
  p.version = { id: v.id, n: v.n, entrada: v.entrada, archivos: v.archivos, bytes: v.bytes, fecha: v.fecha, por: v.subidoPor || null, nombreZip: v.nombreZip || '' };
  p.paginaInicio = null;
  pintar();
  return guardar(() => api('restaurarVersion', { datos: { proyectoId: p.id, versionId: v.id } })).then((r) => {
    if (!r) { p.version = antes; pintar(); return false; }
    if (S.detalle === p.id) cargarDetalle(p.id);
    return true;
  });
}
/* ===== VERSIONES · FIN DATOS ===== */

function versionesClick(e, t) {
  const dv = t.closest('[data-descargar-version]');
  if (dv) { descargarVersion(S.detalle, dv.dataset.descargarVersion); return true; }
  const rv = t.closest('[data-restaurar-version]');
  if (rv) { restaurarVersion(S.detalle, rv.dataset.restaurarVersion); return true; }
  if (t.closest('#vDescargar')) { descargarVersion(S.detalle, V.verId); return true; }
  return false;
}
/* =====================================================================
   CRM. Clientes, seguimiento, embudo de ventas, plantillas y mensajes.
   VDN trabaja en Colombia y España: teléfonos con +57 o +34, valores en € o COP.
   ===================================================================== */
const PAISES = [
  { id: 'CO', nombre: 'Colombia', pref: '57', bandera: '🇨🇴', moneda: 'COP' },
  { id: 'ES', nombre: 'España', pref: '34', bandera: '🇪🇸', moneda: 'EUR' },
  { id: 'OT', nombre: 'Otro país', pref: '', bandera: '🌎', moneda: 'USD' },
];
const EMPRESAS_VDN = [{ id: 'value', nombre: 'VDN Value' }, { id: 'brands', nombre: 'VDN Brands' }, { id: 'valley', nombre: 'VDN Valley' }];
const SECTORES = [
  { id: 'salud', nombre: 'Clínicas, estética y despachos' },
  { id: 'startups', nombre: 'Startups y emprendedores' },
  { id: 'retail', nombre: 'Restaurantes, retail y franquicias' },
  { id: 'construccion', nombre: 'Construcción, reformas e inmobiliarias' },
  { id: 'otro', nombre: 'Otro sector' },
];
const ORIGENES = [
  { id: 'instagram', nombre: 'Instagram' }, { id: 'tiktok', nombre: 'TikTok' }, { id: 'anuncios', nombre: 'Anuncios (Meta o TikTok)' },
  { id: 'referido', nombre: 'Referido' }, { id: 'web', nombre: 'Sitio web' }, { id: 'whatsapp', nombre: 'WhatsApp' }, { id: 'otro', nombre: 'Otro' },
];
const TIPOS_CLI = [{ id: 'prospecto', nombre: 'Prospecto' }, { id: 'cliente', nombre: 'Cliente' }, { id: 'inactivo', nombre: 'Inactivo' }];
const ETAPAS = [
  { id: 'nuevo', nombre: 'Nuevo' }, { id: 'contactado', nombre: 'Contactado' }, { id: 'propuesta', nombre: 'Propuesta' },
  { id: 'negociacion', nombre: 'Negociación' }, { id: 'ganado', nombre: 'Ganado' }, { id: 'perdido', nombre: 'Perdido' },
];
const ABIERTAS = ['nuevo', 'contactado', 'propuesta', 'negociacion'];
const MONEDAS = ['EUR', 'COP', 'USD'];
const TIPOS_INTER = [
  { id: 'llamada', nombre: 'Llamada', ic: 'telefono' }, { id: 'reunion', nombre: 'Reunión', ic: 'users' },
  { id: 'whatsapp', nombre: 'WhatsApp', ic: 'chat' }, { id: 'correo', nombre: 'Correo', ic: 'correo' }, { id: 'nota', nombre: 'Nota', ic: 'note' },
];
const porId = (l) => Object.fromEntries(l.map(x => [x.id, x]));
const PA = porId(PAISES), EV = porId(EMPRESAS_VDN), SE = porId(SECTORES), OG = porId(ORIGENES), TC = porId(TIPOS_CLI), ET = porId(ETAPAS);
const TI = porId([...TIPOS_INTER, { id: 'sistema', nombre: 'Automático', ic: 'rayo' }, { id: 'portal', nombre: 'Portal del cliente', ic: 'mundo' }]);
const VARIABLES = ['{nombre}', '{empresa}', '{proyecto}', '{enlace}', '{yo}', '{equipo}'];
const PLANTILLAS_BASE = [
  { id: 'base-primer', nombre: 'Primer contacto', canal: 'whatsapp', asunto: '', texto: 'Hola {nombre}, ¿cómo estás? Soy {yo}, de {equipo}. Vimos {empresa} y creemos que podemos ayudarte a conseguir más clientes con una web y unas redes que vendan. ¿Te viene bien una llamada de 15 minutos esta semana?' },
  { id: 'base-propuesta', nombre: 'Seguimiento de propuesta', canal: 'ambos', asunto: 'Tu propuesta de {equipo}', texto: 'Hola {nombre}, ¿pudiste revisar la propuesta que te enviamos? Si tienes dudas, las resolvemos en una llamada corta. Quedo atento.\n\n{yo} · {equipo}' },
  { id: 'base-revision', nombre: 'Proyecto listo para revisar', canal: 'ambos', asunto: '{proyecto} está listo para revisar', texto: 'Hola {nombre}, ya puedes revisar {proyecto}.\n\n{enlace}\n\nAhí puedes dejarnos comentarios o aprobar la versión. ¡Gracias!\n\n{yo} · {equipo}' },
  { id: 'base-bienvenida', nombre: 'Bienvenida', canal: 'ambos', asunto: 'Bienvenido a {equipo}', texto: 'Hola {nombre}, gracias por confiar en {equipo}. Desde hoy {yo} es tu contacto directo. Te escribimos con los próximos pasos y quedamos atentos a lo que necesites.' },
  { id: 'base-pago', nombre: 'Recordatorio de pago', canal: 'ambos', asunto: 'Pago pendiente de {proyecto}', texto: 'Hola {nombre}, te escribo para recordarte el pago pendiente de {proyecto}. Si ya lo hiciste, ignora este mensaje. ¡Gracias!\n\n{yo} · {equipo}' },
];

Object.assign(ICONOS, {
  telefono: '<path d="M5.5 3.5h3.2l1.8 4.6-2.3 1.4a11 11 0 0 0 6.3 6.3l1.4-2.3 4.6 1.8v3.2a2 2 0 0 1-2.1 2A16.5 16.5 0 0 1 3.5 5.6a2 2 0 0 1 2-2.1z"/>',
  chat: '<path d="M20.5 11.5a8.5 8.5 0 0 1-12.4 7.6L3.5 20.5l1.4-4.4a8.5 8.5 0 1 1 15.6-4.6z"/>',
  correo: '<rect x="3" y="5" width="18" height="14" rx="2.5"/><path d="M3.8 7.2l8.2 5.8 8.2-5.8"/>',
  embudo: '<path d="M3.5 5h17l-6.5 7.6V19l-4 1.6v-8z"/>',
  lapiz: '<path d="M4 20h4L19.4 8.6a2.1 2.1 0 0 0-4-4L4 16z"/><path d="M13.6 6.4l4 4"/>',
  plantilla: '<rect x="4" y="3.5" width="16" height="17" rx="2.5"/><path d="M8 8h8M8 12h8M8 16h5"/>',
  campana: '<path d="M6 16.5V11a6 6 0 1 1 12 0v5.5l1.5 1.8h-15z"/><path d="M10 20.5a2 2 0 0 0 4 0"/>',
  enlace: '<path d="M10 14a4.5 4.5 0 0 0 6.4 0l3-3a4.5 4.5 0 0 0-6.4-6.4l-1 1"/><path d="M14 10a4.5 4.5 0 0 0-6.4 0l-3 3a4.5 4.5 0 0 0 6.4 6.4l1-1"/>',
  enviar: '<path d="M21 3L10.5 13.5M21 3l-6.5 18-4-7.5-7.5-4z"/>',
  mundo: '<circle cx="12" cy="12" r="9"/><path d="M3 12h18M12 3a14 14 0 0 1 0 18M12 3a14 14 0 0 0 0 18"/>',
  maletin: '<rect x="3" y="7" width="18" height="13" rx="2.5"/><path d="M9 7V5.5A1.5 1.5 0 0 1 10.5 4h3A1.5 1.5 0 0 1 15 5.5V7M3 12.5h18"/>',
  estrella: '<path d="M12 3.5l2.6 5.3 5.9.9-4.3 4.1 1 5.8L12 16.9l-5.2 2.7 1-5.8-4.3-4.1 5.9-.9z"/>',
  trofeo: '<path d="M8 4h8v5a4 4 0 0 1-8 0zM8 6H4.5a3 3 0 0 0 3.5 4M16 6h3.5a3 3 0 0 1-3.5 4M12 13v4M8.5 20.5h7M10 17h4"/>',
  porcentaje: '<path d="M18.5 5.5l-13 13"/><circle cx="7.5" cy="7.5" r="2.5"/><circle cx="16.5" cy="16.5" r="2.5"/>',
  moneda: '<circle cx="12" cy="12" r="9"/><path d="M14.8 9.3c-.5-.9-1.6-1.5-2.8-1.5-1.6 0-2.8.8-2.8 2.1s1.2 1.7 2.8 2.1 2.8 1 2.8 2.2-1.2 2.1-2.8 2.1c-1.3 0-2.4-.6-2.9-1.5M12 6v1.8M12 16.3V18"/>',
});

/* Estado del CRM (aparte de S, para que las dos versiones lo compartan tal cual). */
const C = {
  clientes: new Map(), interacciones: [], recordatorios: [], oportunidades: new Map(), plantillas: [],
  listo: false, seccion: 'proyectos', cliente: null, ctab: 'resumen', detInter: null, unsubCli: null, volverA: null, rutaInicial: true,
  filtro: { q: '', pais: '', empresa: '', sector: '', quien: null, kpi: null, orden: lsGet('vitrina.crmOrden', 'seguimiento') },
  fv: { q: '', empresa: '', quien: null },
  soloMios: lsGet('vitrina.soloMios', '0') === '1',
  entro: { clientes: false, ventas: false },
};
/* Ganchos para la versión del hosting (portal del cliente, mensajes y correos). */
const CRM_X = { portal: false, tabs: [], pintarTab: {}, init: null, avisos: () => 0, lateral: null, accionesMensaje: null, filaCliente: null, resolverEnlace: null, despuesPintar: null };

/* ---------------------------------------------------------------- utilidades del CRM */
function normTxt(t) { return String(t || '').toLowerCase().normalize('NFD').replace(/[̀-ͯ]/g, ''); }
function soloDigitos(t) { return String(t || '').replace(/\D/g, ''); }
function iniciales(t) {
  const p = String(t || '').trim().split(/\s+/).filter(Boolean);
  if (!p.length) return '?';
  return (p[0][0] + (p.length > 1 ? p[p.length - 1][0] : (p[0][1] || ''))).toUpperCase();
}
function colorEmpresa(e) { return e === 'brands' ? 'var(--st-revision)' : e === 'valley' ? 'var(--st-terminado)' : 'var(--st-progreso)'; }
function avCli(c, cls = '') { return `<span class="av av-cli ${cls}" style="--m:${colorEmpresa(c && c.empresaVdn)}" aria-hidden="true">${esc(iniciales(c ? c.nombre : '?'))}</span>`; }
function nombreCliente(id) { const c = C.clientes.get(id); return c ? c.nombre : 'un cliente'; }
function primerNombre(c) { const t = String(c.contacto || '').trim(); return t ? t.split(/\s+/)[0] : c.nombre; }
function equipoDe(c) { return (EV[c && c.empresaVdn] || EV.value).nombre; }
function opciones(lista, actual, vacio) { return (vacio != null ? `<option value="">${esc(vacio)}</option>` : '') + lista.map(x => `<option value="${esc(x.id)}"${x.id === actual ? ' selected' : ''}>${esc(x.nombre)}</option>`).join(''); }
const FMT_MON = {}, FMT_CORTO = {};
function fmtDinero(v, mon) {
  const m = MONEDAS.includes(mon) ? mon : 'EUR';
  if (!FMT_MON[m]) { try { FMT_MON[m] = new Intl.NumberFormat(m === 'EUR' ? 'es-ES' : 'es-CO', { style: 'currency', currency: m, maximumFractionDigits: 0 }); } catch (e) { FMT_MON[m] = { format: (x) => Math.round(x).toLocaleString('es-CO') + ' ' + m }; } }
  return FMT_MON[m].format(Number(v) || 0);
}
function fmtCorto(v, mon) {
  const m = MONEDAS.includes(mon) ? mon : 'EUR';
  if (Math.abs(v) < 100000) return fmtDinero(v, m);
  if (!FMT_CORTO[m]) { try { FMT_CORTO[m] = new Intl.NumberFormat(m === 'EUR' ? 'es-ES' : 'es-CO', { style: 'currency', currency: m, notation: 'compact', maximumFractionDigits: 1 }); } catch (e) { FMT_CORTO[m] = FMT_MON[m]; } }
  return FMT_CORTO[m].format(Number(v) || 0);
}
function sumas(lista) {
  const m = new Map();
  for (const o of lista) { const v = Number(o.valor) || 0; if (!v) continue; const mon = MONEDAS.includes(o.moneda) ? o.moneda : 'EUR'; m.set(mon, (m.get(mon) || 0) + v); }
  return m;
}
function fmtSumas(m, corto) { return MONEDAS.filter(x => m.has(x)).map(x => corto ? fmtCorto(m.get(x), x) : fmtDinero(m.get(x), x)).join(' · '); }
/* WhatsApp necesita el número con indicativo: 300 123 4567 en Colombia → 573001234567; 612 345 678 en España → 34612345678. */
function waNumero(tel, pais) {
  const crudo = String(tel || '').trim();
  let d = soloDigitos(crudo);
  if (!d) return '';
  if (crudo.startsWith('+')) return d;
  if (d.startsWith('00')) return d.slice(2);
  const pref = (PA[pais] || PA.CO).pref;
  if (pais === 'ES' && d.length === 9) return '34' + d;
  if ((pais || 'CO') === 'CO' && d.length === 10) return '57' + d;
  if (pref && d.startsWith(pref) && d.length >= pref.length + 8) return d;
  return pref ? pref + d : d;
}
function correoValido(x) { return /^[^\s@<>()"',;:]+@[^\s@<>()"',;:]+\.[^\s@<>()"',;:]{2,}$/.test(String(x || '').trim()); }
function enlaceWa(c, texto) { const n = waNumero(c.telefono, c.pais); return n ? `https://wa.me/${n}${texto ? '?text=' + encodeURIComponent(texto) : ''}` : ''; }
function enlaceTel(c) { const n = waNumero(c.telefono, c.pais); return n ? 'tel:+' + n : ''; }
function enlaceMailto(para, asunto, texto) { return `mailto:${encodeURIComponent(para).replace(/%40/g, '@')}?subject=${encodeURIComponent(asunto || '')}&body=${encodeURIComponent(texto || '')}`; }
function enlaceGmail(para, asunto, texto) { return 'https://mail.google.com/mail/?view=cm&fs=1&to=' + encodeURIComponent(para) + '&su=' + encodeURIComponent(asunto || '') + '&body=' + encodeURIComponent(texto || ''); }
function enlaceOutlook(para, asunto, texto) { return 'https://outlook.office.com/mail/deeplink/compose?to=' + encodeURIComponent(para) + '&subject=' + encodeURIComponent(asunto || '') + '&body=' + encodeURIComponent(texto || ''); }
function ahoraLocal(ms = Date.now()) { const d = new Date(ms); return `${hoyISO(d)}T${String(d.getHours()).padStart(2, '0')}:${String(d.getMinutes()).padStart(2, '0')}`; }
function oportunidadesDe(cid) { return [...C.oportunidades.values()].filter(o => o.clienteId === cid); }
function proyectosDe(cid) { return [...S.proyectos.values()].filter(p => p.clienteId === cid); }
function momentoRec(r) {
  const base = aFecha(r.fecha).getTime();
  const m = /^(\d{1,2}):(\d{2})$/.exec(r.hora || '');
  return base + (m ? (Number(m[1]) * 60 + Number(m[2])) * 60000 : 86399000);
}
function estadoRec(r) {
  if (r.hecho) return 'hecho';
  const d = diasHasta(r.fecha);
  if (d < 0) return 'vencido';
  if (d === 0) return r.hora && momentoRec(r) < Date.now() ? 'vencido' : 'hoy';
  return d <= 7 ? 'pronto' : 'luego';
}
function textoRec(r) {
  if (r.hecho) return 'Hecho';
  const d = diasHasta(r.fecha), h = r.hora ? ' · ' + r.hora : '';
  if (d < 0) return `Vencido hace ${-d} ${d === -1 ? 'día' : 'días'}`;
  if (d === 0) return (r.hora && momentoRec(r) < Date.now() ? 'Vencido hoy' : 'Hoy') + h;
  if (d === 1) return 'Mañana' + h;
  return fmtDia(r.fecha) + h;
}
function claseRec(r) { const e = estadoRec(r); return e === 'vencido' ? 'late' : e === 'hoy' ? 'soon' : ''; }
function pendientesDe(cid) { return C.recordatorios.filter(r => r.clienteId === cid && !r.hecho).sort((a, b) => momentoRec(a) - momentoRec(b)); }
function proxRec(cid) { return pendientesDe(cid)[0] || null; }
function urgentes(soloMios) { return C.recordatorios.filter(r => !r.hecho && C.clientes.has(r.clienteId) && (!soloMios || r.encargado === S.yo) && ['vencido', 'hoy'].includes(estadoRec(r))); }
function infoCierre(o) {
  if (o.etapa === 'ganado') return o.cerradaEn ? { txt: 'Ganada ' + fmtDia(hoyISO(new Date(o.cerradaEn))), cls: '' } : null;
  if (o.etapa === 'perdido') return o.motivo ? { txt: String(o.motivo).slice(0, 40), cls: '' } : null;
  if (!o.cierre) return null;
  const d = diasHasta(o.cierre);
  if (d < 0) return { txt: `Cierre vencido hace ${-d} ${d === -1 ? 'día' : 'días'}`, cls: 'late' };
  if (d === 0) return { txt: 'Cierra hoy', cls: 'soon' };
  if (d <= 7) return { txt: `Cierra en ${d} ${d === 1 ? 'día' : 'días'}`, cls: 'soon' };
  return { txt: 'Cierre ' + fmtDia(o.cierre), cls: '' };
}
function todasPlantillas() { return [...PLANTILLAS_BASE.map(p => Object.assign({ base: true }, p)), ...C.plantillas.slice().sort((a, b) => String(a.nombre).localeCompare(String(b.nombre), 'es'))]; }
function rellenar(txt, ctx) {
  return String(txt || '').replace(/\{(nombre|empresa|proyecto|enlace|yo|equipo)\}/g, (m, k) => (ctx[k] == null ? m : ctx[k])).replace(/\n{3,}/g, '\n\n');
}

/* ===== CRM · DATOS (versión del hosting: api.php y MySQL) ===== */
const PREFIJO = { clientes: 'c', interacciones: 'i', recordatorios: 'r', oportunidades: 'o', plantillas: 'l' };
function crmFilaLocal(col, f) {
  for (const k of ['creado', 'actualizado', 'ultimoContacto', 'fecha', 'hechoEn', 'etapaDesde', 'cerradaEn']) if (k in f && f[k] != null && !(col === 'recordatorios' && k === 'fecha')) f[k] = aLocal(f[k]);
  return f;
}
function crmAplicar(j) {
  C.clientes = new Map((j.clientes || []).map(c => [c.id, crmFilaLocal('clientes', c)]));
  C.interacciones = (j.interacciones || []).map(i => crmFilaLocal('interacciones', i));
  C.recordatorios = (j.recordatorios || []).map(r => crmFilaLocal('recordatorios', r));
  C.oportunidades = new Map((j.oportunidades || []).map(o => [o.id, crmFilaLocal('oportunidades', o)]));
  C.plantillas = (j.plantillas || []).map(x => crmFilaLocal('plantillas', x));
  C.noLeidos = new Map(Object.entries(j.noLeidos || {}).map(([k, v]) => [k, Number(v) || 0]));
  C.correoActivo = !!(j.correo && j.correo.activo);
  C.listo = true;
  if (C.cliente && CRM._recargarCli) CRM._recargarCli();
  if (!$('#mPlantillas').hidden) pintarPlantillas();
  hostingTrasDatos();
}
function localMapa(col) { return col === 'clientes' ? C.clientes : col === 'oportunidades' ? C.oportunidades : null; }
function localObtener(col, id) { const m = localMapa(col); if (m) return m.get(id); return Array.isArray(C[col]) ? C[col].find(x => x.id === id) : null; }
function localPoner(col, fila) {
  const m = localMapa(col);
  if (m) m.set(fila.id, fila); else if (Array.isArray(C[col])) C[col].unshift(fila);
  if (col === 'interacciones') {
    if (C.cliente === fila.clienteId && C.detInter) C.detInter.unshift(fila);
    const c = C.clientes.get(fila.clienteId);
    if (c && fila.fecha > (Number(c.ultimoContacto) || 0)) c.ultimoContacto = fila.fecha;
  }
}
function localQuitar(col, id) {
  const m = localMapa(col);
  if (m) m.delete(id); else if (Array.isArray(C[col])) C[col] = C[col].filter(x => x.id !== id);
  if (col === 'interacciones' && C.detInter) C.detInter = C.detInter.filter(x => x.id !== id);
}
const CRM = {
  _recargarCli: null,
  historial(cid, cb) {
    let vivo = true;
    const cargar = async () => {
      try {
        const r = await api('crmCliente', { query: { id: cid } });
        if (!vivo) return;
        C.ficha = { id: cid, enlaces: (r.enlaces || []).map(e => Object.assign(e, { creado: aLocal(e.creado), ultimoUso: aLocal(e.ultimoUso), expira: aLocal(e.expira) })), visto: aLocal(r.visto), hilos: r.hilos || {} };
        cb((r.interacciones || []).map(i => crmFilaLocal('interacciones', i)));
      } catch (e) { if (vivo && !C.detInter) cb([]); }
    };
    CRM._recargarCli = cargar;
    C.hiloPid = null; C.hilo = null;
    cargar();
    return () => { vivo = false; C.nuevoEnlace = null; if (CRM._recargarCli === cargar) CRM._recargarCli = null; };
  },
  async crear(col, datos) {
    const id = nuevoId(PREFIJO[col] || 'x'), ahora = Date.now();
    const fila = Object.assign({ id, creado: ahora, actualizado: ahora, creadoPor: S.yo }, datos);
    if (col === 'interacciones') { fila.usuario = S.yo; fila.fecha = Number(datos.fecha) || ahora; }
    localPoner(col, fila);
    pintar();
    const r = await guardar(() => api('crmGuardar', { datos: { col, id, nuevo: true, campos: datos } }));
    if (!r) { localQuitar(col, id); pintar(); return null; }
    return r.id || id;
  },
  async actualizar(col, id, campos) {
    const f = localObtener(col, id);
    if (f) { Object.assign(f, campos, { actualizado: Date.now() }); if (col === 'recordatorios' && 'hecho' in campos) { f.hechoEn = campos.hecho ? Date.now() : null; f.hechoPor = campos.hecho ? S.yo : null; } pintar(); }
    return !!(await guardar(() => api('crmGuardar', { datos: { col, id, campos } })));
  },
  async borrar(col, id) { localQuitar(col, id); pintar(); return !!(await guardar(() => api('crmBorrar', { datos: { col, id } }))); },
  registrar(datos) { return CRM.crear('interacciones', { clienteId: datos.clienteId, tipo: datos.tipo, texto: datos.texto, fecha: Number(datos.fecha) || Date.now() }).then(id => !!id); },
  cambiarEtapa(oid, etapa) {
    const o = C.oportunidades.get(oid);
    if (!o || o.etapa === etapa || !ET[etapa]) return Promise.resolve(false);
    const ahora = Date.now();
    Object.assign(o, { etapa, etapaDesde: ahora, cerradaEn: etapa === 'ganado' || etapa === 'perdido' ? ahora : null, actualizado: ahora });
    if (etapa === 'ganado') { const c = C.clientes.get(o.clienteId); if (c) c.tipo = 'cliente'; }
    pintar();
    return guardar(() => api('crmGuardar', { datos: { col: 'oportunidades', id: oid, campos: { etapa } } })).then(r => !!r);
  },
  borrarCliente(cid) { C.clientes.delete(cid); pintar(); return guardar(() => api('crmBorrar', { datos: { col: 'clientes', id: cid } })).then(r => !!r); },
};
/* ===== CRM · FIN DATOS ===== */

/* ---------------------------------------------------------------- secciones y rutas */
const SECCIONES = { proyectos: '#tablero', clientes: '#crm', ventas: '#ventas' };
/* Secciones extra registradas por módulos (p. ej. assets/js/contenido.js) en window.VT_MODULOS:
   { main, partes(), pintar(), entrada(delay), init() }. Así una sección nueva no toca este archivo. */
const MODULOS = window.VT_MODULOS || {};
for (const [k, m] of Object.entries(MODULOS)) SECCIONES[k] = m.main;
function mainDe(sec) { return $(SECCIONES[sec] || '#tablero'); }
function partesSeccion(sec = C.seccion) {
  if (MODULOS[sec]) return MODULOS[sec].partes().filter(Boolean);
  if (sec === 'clientes') return [$('#crm .crm-head'), $('#crmKpis'), $('#crm .toolbar'), $('#crmLista'), $('#crmLateral')].filter(Boolean);
  if (sec === 'ventas') return [$('#ventas .crm-head'), $('#ventasKpis'), $('#ventas .toolbar'), $('#ventasTablero')].filter(Boolean);
  return [$('#hero'), $('#estados'), $('#principal .toolbar'), $('#vistaProyectos'), $('#lateral')].filter(Boolean);
}
function seccionVisible(sec) { return C.seccion === sec && !S.detalle && !loginVisible() && !mainDe(sec).classList.contains('retirado'); }
function animaCrm(sec) { return C.entro[sec] && !C.pintandoSeccion && seccionVisible(sec); }
function hashDe(sec) { return sec === 'proyectos' ? '' : sec; }
function irRuta(h) { if (location.hash.slice(1) === h) aplicarRuta(); else location.hash = h; }
/* Las rutas son nombres simples: #clientes, #ventas, #cliente-<id> y #proyecto-<id>. */
function crmRuta(h) {
  const m = /^cliente-([A-Za-z0-9]+)$/.exec(h);
  let sec = h === 'clientes' || h === 'ventas' || MODULOS[h] ? h : (m ? C.seccion : 'proyectos');
  if (m && C.rutaInicial && C.seccion === 'proyectos') sec = 'clientes';
  const inicial = C.rutaInicial;
  C.rutaInicial = false;
  irSeccion(sec, inicial);
  if (m) {
    if (C.clientes.has(m[1])) { C.espera = null; abrirCliente(m[1]); }
    else if (C.espera && C.espera.id === m[1] && Date.now() - C.espera.t < 8000) { /* llega con la siguiente actualización */ }
    else if (C.listo) location.hash = hashDe(C.seccion);
  } else if (C.cliente) cerrarCliente(true);
}
function irSeccion(sec, sinAnimar) {
  if (!SECCIONES[sec]) sec = 'proyectos';
  if (C.seccion === sec) { pintarNav(); return false; }
  const antes = C.seccion, viejo = mainDe(antes), nuevo = mainDe(sec);
  const anima = !sinAnimar && !reducido() && !S.detalle && !loginVisible() && !viejo.hidden && !viejo.classList.contains('retirado');
  if (anima) salidaSeccion(antes);
  C.seccion = sec;
  clearTimeout(ANIM.retiro);
  partesSeccion(antes).forEach(detener);
  viejo.hidden = true; viejo.classList.remove('retirado');
  nuevo.hidden = false; nuevo.classList.remove('retirado');
  if (anima && window.scrollY > 0) window.scrollTo({ top: 0 });
  pintarNav(true);
  C.pintandoSeccion = true;
  try { pintarTodo(); } finally { C.pintandoSeccion = false; }
  if (!S.detalle && !loginVisible() && !sinAnimar) entradaSeccion(sec, anima ? 0.1 : 0);
  return true;
}
/* Lo que sale se copia en la capa fija y se difumina en orden; lo nuevo entra en cascada encima (se solapan). */
function salidaSeccion(sec) {
  const capa = $('#capaFantasma'); if (!capa) return;
  partesSeccion(sec).filter(p => p.offsetParent !== null).forEach((p, i) => {
    const r = p.getBoundingClientRect();
    if (!r.width || !r.height || r.bottom < 0 || r.top > innerHeight) return;
    const g = p.cloneNode(true);
    g.removeAttribute('id'); g.removeAttribute('data-k');
    g.querySelectorAll('[id], [data-k]').forEach(x => { x.removeAttribute('id'); x.removeAttribute('data-k'); });
    g.setAttribute('aria-hidden', 'true'); g.classList.add('fantasma');
    Object.assign(g.style, { position: 'fixed', left: r.left + 'px', top: r.top + 'px', width: r.width + 'px', height: r.height + 'px', margin: '0', pointerEvents: 'none', overflow: 'hidden' });
    capa.appendChild(g);
    MOV.salida(g, i * CASCADA.salida, () => g.remove());
    setTimeout(() => g.remove(), 900);
  });
}
function entradaSeccion(sec, delay = 0) {
  if (sec === 'proyectos') {
    if (!ANIM.listo) { entradaInicial(); return; }
    partesSeccion('proyectos').forEach((el, i) => {
      if (el.id === 'vistaProyectos') entradaVista(el, delay + 0.2);
      else if (el.id === 'lateral') MOV.gelatina(el, delay);
      else MOV.cardIn(el, delay + i * CASCADA.tarjetas);
    });
    $$('#estados .kpi-n').forEach((n, i) => contar(n, +n.dataset.num, { desde: 0, delay: delay + 0.15 + i * CASCADA.tarjetas }));
    requestAnimationFrame(() => moverIndicador($('#segVista'), $('#segVista [aria-pressed="true"]'), false));
    return;
  }
  C.entro[sec] = true;
  if (MODULOS[sec]) { MODULOS[sec].entrada(delay); return; }
  const pre = sec === 'clientes' ? '#crm' : '#ventas';
  MOV.cardIn($(pre + ' .crm-head'), delay, $$(pre + ' .crm-head-tx > *, ' + pre + ' .crm-head .row > *'), 0.1, CASCADA.interior);
  $$((sec === 'clientes' ? '#crmKpis' : '#ventasKpis') + ' .kpi').forEach((k, i) => {
    const d = delay + 0.1 + i * CASCADA.tarjetas;
    MOV.cardIn(k, d, ['.kpi-ic', '.kpi-l', '.kpi-n', '.kpi-d'].map(x => k.querySelector(x)).filter(Boolean), 0.13, CASCADA.interior);
    const n = k.querySelector('.kpi-n'); if (n && n.dataset.num) contar(n, +n.dataset.num, { desde: 0, delay: d + 0.08 });
  });
  MOV.blurIn($(pre + ' .toolbar'), delay + 0.3);
  if (sec === 'clientes') {
    const filas = $$('#crmLista .cli, #crmLista .empty-big, #crmLista .empty-small');
    filas.slice(0, 14).forEach((el, i) => MOV.fila(el, delay + 0.36 + i * CASCADA.filas));
    const cab = $('#crmLista .cli-cab'); if (cab) MOV.blurInSm(cab, delay + 0.34);
    const lat = $('#crmLateral');
    MOV.gelatina(lat, delay);
    $$('#crmLateral .sec > h2, #crmLateral .seg, #crmLateral .plist > li').forEach((el, i) => MOV.blurInSm(el, delay + 0.1 + Math.min(i, 14) * CASCADA.nav));
    requestAnimationFrame(() => moverIndicador($('#segMios'), $('#segMios [aria-pressed="true"]'), false));
  } else {
    const cont = $('#ventasTablero');
    if (cont.querySelector('.col')) entradaVista(cont, delay + 0.36); else Array.from(cont.children).forEach((x, i) => MOV.blurIn(x, delay + 0.36 + i * CASCADA.tarjetas));
  }
}
function pintarNav(animarlo) {
  const nav = $('#navSec'); if (!nav) return;
  const ver = !!S.yo && !S.sinDb;
  if (nav.hidden === ver) nav.hidden = !ver;
  /* Base de datos (negocios) es una pestaña dentro de Clientes: la barra marca Clientes. */
  const enNav = C.seccion === 'negocios' ? 'clientes' : C.seccion;
  $$('#navSec [data-seccion]').forEach(b => b.setAttribute('aria-pressed', String(b.dataset.seccion === enNav)));
  if (ver) moverIndicador(nav, $(`#navSec [data-seccion="${enNav}"]`), animarlo !== false && !reducido());
  const nt = window.VT_TAREAS && S.yo ? VT_TAREAS.avisos() : 0, nbp = $('#nbProyectos');
  if (nbp) { nbp.hidden = !nt; if (nt) ponerTexto(nbp, String(nt)); nbp.title = nt ? `${nt} ${nt === 1 ? 'tarea tuya vencida o para hoy' : 'tareas tuyas vencidas o para hoy'}` : ''; }
  const n = urgentes(true).length + (CRM_X.avisos() || 0);
  const nb = $('#nbClientes');
  if (nb) { nb.hidden = !n; if (n) ponerTexto(nb, String(n > 99 ? '99+' : n)); nb.title = n ? `${n} ${n === 1 ? 'aviso' : 'avisos'}: seguimientos para hoy o vencidos${CRM_X.portal ? ' y mensajes de clientes' : ''}` : ''; }
}
function pintarCrm() {
  pintarNav(false);
  if (C.seccion === 'clientes') { pintarClientes(); if (MODULOS.negocios) MODULOS.negocios.enClientes(); }
  if (C.seccion === 'ventas') pintarVentas();
  if (MODULOS[C.seccion]) MODULOS[C.seccion].pintar();
  if ((C.seccion === 'clientes' || C.seccion === 'ventas') && !C.pintandoSeccion && !C.entro[C.seccion] && seccionVisible(C.seccion) && (C.listo || S.sinDb)) entradaSeccion(C.seccion);
  if (C.cliente) pintarCliente();
  if (CRM_X.despuesPintar) CRM_X.despuesPintar();
}

/* ---------------------------------------------------------------- Clientes */
function clientesFiltrados() {
  const f = C.filtro, q = normTxt(f.q.trim()), qd = soloDigitos(f.q);
  let lista = [...C.clientes.values()];
  if (f.pais) lista = lista.filter(c => (c.pais || 'CO') === f.pais);
  if (f.empresa) lista = lista.filter(c => (c.empresaVdn || 'value') === f.empresa);
  if (f.sector) lista = lista.filter(c => c.sector === f.sector);
  if (f.quien) lista = lista.filter(c => c.encargado === f.quien);
  if (f.kpi === 'prospecto' || f.kpi === 'cliente') lista = lista.filter(c => (c.tipo || 'prospecto') === f.kpi);
  if (f.kpi === 'contactados') { const desde = Date.now() - 7 * 86400000; lista = lista.filter(c => (Number(c.ultimoContacto) || 0) >= desde); }
  if (f.kpi === 'seguimientos') lista = lista.filter(c => { const r = proxRec(c.id); return r && ['vencido', 'hoy'].includes(estadoRec(r)); });
  if (q) lista = lista.filter(c => normTxt([c.nombre, c.contacto, c.correo, c.ciudad, c.web, c.notas].join(' ')).includes(q) || (qd.length >= 4 && soloDigitos(c.telefono).includes(qd)));
  const prox = (c) => { const r = proxRec(c.id); return r ? momentoRec(r) : Infinity; };
  const orden = {
    seguimiento: (a, b) => prox(a) - prox(b) || (b.actualizado || 0) - (a.actualizado || 0),
    reciente: (a, b) => (b.actualizado || 0) - (a.actualizado || 0),
    contacto: (a, b) => (Number(b.ultimoContacto) || 0) - (Number(a.ultimoContacto) || 0),
    nombre: (a, b) => String(a.nombre).localeCompare(String(b.nombre), 'es'),
  }[f.orden] || ((a, b) => (b.actualizado || 0) - (a.actualizado || 0));
  return lista.sort(orden);
}
function kpiHtml(k) {
  const tag = k.filtro ? 'button' : 'div';
  const fmt = k.fmt === 'pct' ? `${Math.round(k.n)} %` : Math.round(k.n).toLocaleString('es-CO');
  const anillo = k.pct != null ? `<svg class="kpi-ring" viewBox="0 0 36 36" aria-hidden="true"><circle class="pista" cx="18" cy="18" r="15.9155" pathLength="100"></circle><circle class="valor" cx="18" cy="18" r="15.9155" pathLength="100" stroke-dasharray="${k.pct} 100" data-pct="${k.pct}" opacity="${k.pct ? 1 : 0}"></circle></svg>` : '';
  return `<${tag}${k.filtro ? ' type="button"' : ''} class="kpi${k.filtro ? '' : ' kpi-est'}" style="--c:${k.color}" data-k="kpi-${k.id}"${k.filtro ? ` data-filtro-cli="${k.id}" aria-pressed="${C.filtro.kpi === k.id}" title="${esc(k.titulo || '')}"` : ''}>
    <span class="kpi-ic">${ic(k.icono)}</span>${anillo}
    <span class="kpi-l">${esc(k.nombre)}</span>
    <span class="kpi-n" data-num="${Math.round(k.n)}"${k.fmt ? ` data-fmt="${k.fmt}"` : ''}>${fmt}</span>
    <span class="kpi-d${k.sube ? ' sube' : ''}">${k.sube ? ic('arriba') : ''}${esc(k.delta)}</span>
  </${tag}>`;
}
function kpisClientes() {
  const todos = [...C.clientes.values()], semana = Date.now() - 7 * 86400000;
  const prospectos = todos.filter(c => (c.tipo || 'prospecto') === 'prospecto');
  const clientes = todos.filter(c => c.tipo === 'cliente');
  const nuevos = prospectos.filter(c => (c.creado || 0) >= semana).length;
  const conProy = clientes.filter(c => proyectosDe(c.id).some(p => p.estado !== 'terminado')).length;
  const contactos = C.interacciones.filter(i => i.tipo !== 'sistema' && (i.fecha || 0) >= semana && C.clientes.has(i.clienteId));
  const distintos = new Set(contactos.map(i => i.clienteId)).size;
  const urg = urgentes(false), venc = urg.filter(r => estadoRec(r) === 'vencido').length;
  const total = todos.length || 1;
  return [
    { id: 'prospecto', nombre: 'Prospectos', icono: 'estrella', color: 'var(--st-progreso)', n: prospectos.length, pct: Math.round(prospectos.length / total * 100), filtro: true, titulo: 'Ver solo prospectos', sube: nuevos > 0, delta: nuevos ? `${nuevos} ${nuevos === 1 ? 'nuevo' : 'nuevos'} esta semana` : (todos.length ? `de ${todos.length} en total` : 'Aún no hay clientes') },
    { id: 'cliente', nombre: 'Clientes', icono: 'maletin', color: 'var(--st-terminado)', n: clientes.length, pct: Math.round(clientes.length / total * 100), filtro: true, titulo: 'Ver solo clientes', delta: conProy ? `${conProy} con proyectos en curso` : 'Sin proyectos en curso' },
    { id: 'contactados', nombre: 'Contactos esta semana', icono: 'chat', color: 'var(--st-revision)', n: contactos.length, filtro: true, titulo: 'Ver a quién se contactó esta semana', delta: distintos ? `con ${distintos} ${distintos === 1 ? 'cliente' : 'clientes'}` : 'Nadie contactado todavía' },
    { id: 'seguimientos', nombre: 'Seguimientos para hoy', icono: 'campana', color: venc ? 'var(--danger)' : 'var(--st-ajustes)', n: urg.length, filtro: true, titulo: 'Ver clientes con seguimiento para hoy o vencido', delta: venc ? `${venc} ${venc === 1 ? 'vencido' : 'vencidos'}` : (urg.length ? 'Todos son de hoy' : 'Todo al día') },
  ];
}
function resumenClientes() {
  if (!C.listo && !S.sinDb) return 'Cargando clientes…';
  if (!C.clientes.size) return 'Guarda aquí a tus prospectos y clientes de Colombia y España: datos, llamadas, reuniones, seguimientos y lo que se les vende.';
  const mios = urgentes(true).length, abiertas = [...C.oportunidades.values()].filter(o => ABIERTAS.includes(o.etapa));
  const partes = [];
  if (mios) partes.push(`tienes <b>${mios} ${mios === 1 ? 'seguimiento' : 'seguimientos'}</b> para hoy`);
  if (abiertas.length) partes.push(`hay <b>${abiertas.length} ${abiertas.length === 1 ? 'oportunidad abierta' : 'oportunidades abiertas'}</b>${sumas(abiertas).size ? ' por ' + esc(fmtSumas(sumas(abiertas), true)) : ''}`);
  const t = partes.length ? partes.join(' y ') + '.' : 'Todo al día con los clientes.';
  return t.charAt(0).toUpperCase() + t.slice(1);
}
function filaCliente(c) {
  const tipo = TC[c.tipo] || TC.prospecto, p = PA[c.pais] || PA.CO, r = proxRec(c.id);
  const sm = fmtSumas(sumas(oportunidadesDe(c.id).filter(o => ABIERTAS.includes(o.etapa))), true);
  const extra = CRM_X.filaCliente ? CRM_X.filaCliente(c) : '';
  const sub = [c.contacto, (SE[c.sector] || {}).nombre].filter(Boolean).join(' · ') || equipoDe(c);
  return `<article class="cli" data-k="cli-${esc(c.id)}" data-abrir-cliente="${esc(c.id)}" tabindex="0" aria-label="${esc(c.nombre)}">${extra}
    <div class="cli-n">${avCli(c)}<span><b>${esc(c.nombre)}</b><span class="sub">${esc(sub)}</span></span></div>
    <span class="pill tipo-${tipo.id}"><span class="dot"></span>${esc(tipo.nombre)}</span>
    <span class="lugar">${p.bandera} ${esc(c.ciudad || p.nombre)}</span>
    <span class="enc" title="${esc(c.encargado ? 'Encargado: ' + nombre(c.encargado) : 'Sin encargado')}">${av(c.encargado, 'av-sm')}</span>
    <span class="cuando">${c.ultimoContacto ? esc(fmtRel(Number(c.ultimoContacto))) : 'Sin contacto'}</span>
    <span class="seguir">${r ? `<span class="tag ${claseRec(r)}" title="${esc(r.texto)}">${ic('campana')}${esc(textoRec(r))}</span>` : '<span class="muted" style="font-size:12px">Sin seguimiento</span>'}</span>
    <span class="valor${sm ? '' : ' vacio'}">${esc(sm || '—')}</span>
  </article>`;
}
function vacioGrande(k, icono, color, titulo, texto, boton) {
  return `<div class="empty-big" data-k="${k}"><span class="sq" style="--c:${color}">${ic(icono)}</span><h3>${esc(titulo)}</h3><p>${esc(texto)}</p>${boton || ''}</div>`;
}
function pintarClientes() {
  const s = $('#crmS'), txt = resumenClientes();
  if (s._html !== txt) { const habia = s._html != null; s._html = txt; s.innerHTML = txt; if (habia && animaCrm('clientes')) MOV.cruce(s); }
  $$('#crm [data-accion="nuevo-cliente"]').forEach(b => { b.hidden = !S.puedeEscribir; });
  morph($('#crmKpis'), !C.listo && !S.sinDb ? [0, 1, 2, 3].map(i => `<div class="kpi-skel" data-k="ckpi-ph-${i}" aria-hidden="true"></div>`).join('') : kpisClientes().map(kpiHtml).join(''), { animar: animaCrm('clientes') });
  morph($('#crmQuien'), MIEMBROS.map(m => `<button type="button" data-filtro-cq="${m.id}" aria-pressed="${C.filtro.quien === m.id}" title="Solo clientes de ${esc(m.nombre)}" aria-label="Solo clientes de ${esc(m.nombre)}" style="--m:${m.color}">${av(m.id)}</button>`).join(''), { animar: false });
  const lista = clientesFiltrados();
  let html;
  if (!C.listo && !S.sinDb) html = '<div class="skel" data-k="cli-skel" aria-label="Cargando clientes"></div>';
  else if (!C.clientes.size) html = vacioGrande('cli-vacio', 'users', 'var(--st-progreso)', 'Aún no hay clientes', 'Agrega el primero: sus datos de contacto, de dónde llegó y quién lo atiende. Después registra llamadas, reuniones y seguimientos.', S.puedeEscribir ? `<button type="button" class="btn btn-ink" data-accion="nuevo-cliente">${ic('plus')}Agregar el primer cliente</button>` : '');
  else if (!lista.length) html = '<p class="empty-small" data-k="cli-nada">Ningún cliente coincide con el filtro.</p>';
  else html = `<div class="cli-lista" data-k="cli-lista"><div class="cli-cab" data-k="cli-cab" aria-hidden="true"><span>Cliente</span><span>Tipo</span><span>Lugar</span><span></span><span>Último contacto</span><span>Seguimiento</span><span class="der">En juego</span></div>${lista.map(filaCliente).join('')}</div>`;
  const cont = $('#crmLista');
  if (cont.querySelector('.skel') && !html.includes('cli-skel')) cont.innerHTML = '';
  morph(cont, html, { animar: animaCrm('clientes'), alEntrar: (el, i) => MOV.fila(el, i * CASCADA.filas) });
  pintarLateralCrm();
}
function liRec(r) {
  const c = C.clientes.get(r.clienteId);
  return `<li class="rec-li" data-k="rec-${esc(r.id)}" data-abrir-cliente="${esc(r.clienteId)}"><input type="checkbox" data-rec-hecho="${esc(r.id)}" aria-label="Marcar «${esc(r.texto)}» como hecho"${S.puedeEscribir ? '' : ' disabled'}><span class="tx"><b>${esc(r.texto)}</b><br><span class="sub">${esc(c ? c.nombre : '')} · <span class="${claseRec(r)}">${esc(textoRec(r))}</span></span></span>${av(r.encargado, 'av-sm')}</li>`;
}
function liInter(i) {
  const t = TI[i.tipo] || TI.nota;
  return `<li data-k="ci-${esc(i.id)}" data-abrir-cliente="${esc(i.clienteId)}"><span class="sq ti-${esc(i.tipo)}">${ic(t.ic)}</span><span class="tx"><b>${esc(nombreCliente(i.clienteId))}</b> · ${esc(t.nombre)}<br><span class="sub">${esc(String(i.texto || '').slice(0, 70))}${String(i.texto || '').length > 70 ? '…' : ''}</span></span><span class="r">${esc(fmtRel(i.fecha))}</span></li>`;
}
function pintarLateralCrm() {
  const pend = C.recordatorios.filter(r => !r.hecho && C.clientes.has(r.clienteId) && (!C.soloMios || r.encargado === S.yo)).sort((a, b) => momentoRec(a) - momentoRec(b));
  const ver = pend.filter(r => estadoRec(r) !== 'luego').slice(0, 14);
  const urg = pend.filter(r => ['vencido', 'hoy'].includes(estadoRec(r))).length;
  const anima = animaCrm('clientes');
  ponerTexto($('#crmRecN'), String(urg));
  $$('#segMios [data-mios]').forEach(b => b.setAttribute('aria-pressed', String((b.dataset.mios === '1') === C.soloMios)));
  moverIndicador($('#segMios'), $('#segMios [aria-pressed="true"]'), anima);
  morph($('#crmRecs'), ver.map(liRec).join('') || `<li class="vacio" data-k="rec-0">${pend.length ? 'Nada pendiente para esta semana.' : 'Sin seguimientos pendientes.'}</li>`, { animar: anima, alEntrar: (el, i) => MOV.blurInSm(el, i * CASCADA.items) });
  const recientes = C.interacciones.filter(i => i.tipo !== 'sistema' && C.clientes.has(i.clienteId)).slice(0, 8);
  morph($('#crmRecientes'), recientes.map(liInter).join('') || '<li class="vacio" data-k="ci-0">Aquí aparecen las llamadas, reuniones y mensajes con clientes.</li>', { animar: anima, alEntrar: (el, i) => MOV.blurInSm(el, i * CASCADA.items) });
  if (CRM_X.lateral) CRM_X.lateral(anima);
}

/* ---------------------------------------------------------------- Ventas */
function oportunidadesFiltradas() {
  const f = C.fv, q = normTxt(f.q.trim());
  return [...C.oportunidades.values()]
    .filter(o => !f.empresa || (o.empresaVdn || 'value') === f.empresa)
    .filter(o => !f.quien || o.encargado === f.quien)
    .filter(o => !q || normTxt([o.titulo, nombreCliente(o.clienteId), o.notas].join(' ')).includes(q));
}
function kpisVentas() {
  const todas = [...C.oportunidades.values()];
  const abiertas = todas.filter(o => ABIERTAS.includes(o.etapa || 'nuevo'));
  const ini = new Date(); ini.setDate(1); ini.setHours(0, 0, 0, 0);
  const ganadasMes = todas.filter(o => o.etapa === 'ganado' && (o.cerradaEn || 0) >= ini.getTime());
  const hace90 = Date.now() - 90 * 86400000;
  const g90 = todas.filter(o => o.etapa === 'ganado' && (o.cerradaEn || 0) >= hace90).length, p90 = todas.filter(o => o.etapa === 'perdido' && (o.cerradaEn || 0) >= hace90).length;
  const tasa = g90 + p90 ? Math.round(g90 / (g90 + p90) * 100) : 0;
  const proximas = abiertas.filter(o => o.cierre && diasHasta(o.cierre) >= 0 && diasHasta(o.cierre) <= 30);
  const vencidas = abiertas.filter(o => o.cierre && diasHasta(o.cierre) < 0).length;
  return [
    { id: 'abiertas', nombre: 'Oportunidades abiertas', icono: 'embudo', color: 'var(--st-progreso)', n: abiertas.length, delta: fmtSumas(sumas(abiertas), true) || 'Sin valor estimado' },
    { id: 'ganadas', nombre: 'Ganadas este mes', icono: 'trofeo', color: 'var(--st-terminado)', n: ganadasMes.length, sube: ganadasMes.length > 0, delta: fmtSumas(sumas(ganadasMes), true) || 'Ninguna todavía' },
    { id: 'tasa', nombre: 'Tasa de cierre · 90 días', icono: 'porcentaje', color: 'var(--st-revision)', n: tasa, fmt: 'pct', pct: tasa, delta: g90 + p90 ? `${g90} ganadas de ${g90 + p90} cerradas` : 'Aún no hay cierres' },
    { id: 'proximas', nombre: 'Cierres en 30 días', icono: 'calendario', color: vencidas ? 'var(--danger)' : 'var(--st-ajustes)', n: proximas.length, delta: vencidas ? `${vencidas} con fecha vencida` : (proximas.length ? fmtSumas(sumas(proximas), true) || 'Sin valor estimado' : 'Nada cierra pronto') },
  ];
}
function resumenVentas() {
  if (!C.listo && !S.sinDb) return 'Cargando oportunidades…';
  if (!C.oportunidades.size) return 'Lleva cada venta de nuevo a ganado: arrastra las tarjetas entre etapas y mira cuánto hay en juego en euros y en pesos.';
  const ab = [...C.oportunidades.values()].filter(o => ABIERTAS.includes(o.etapa || 'nuevo'));
  const mias = S.yo ? ab.filter(o => o.encargado === S.yo).length : 0;
  let t = ab.length ? `Hay <b>${ab.length} ${ab.length === 1 ? 'oportunidad abierta' : 'oportunidades abiertas'}</b>${sumas(ab).size ? ' por <b>' + esc(fmtSumas(sumas(ab))) + '</b>' : ''}.` : 'No hay oportunidades abiertas.';
  if (mias) t += ` Tú llevas <b>${mias}</b>.`;
  return t;
}
function tarjetaOport(o) {
  const c = C.clientes.get(o.clienteId), v = Number(o.valor) || 0, ci = infoCierre(o);
  return `<article class="card deal et-${esc(o.etapa || 'nuevo')}" data-k="deal-${esc(o.id)}" data-oport="${esc(o.id)}"${S.puedeEscribir ? ' draggable="true"' : ''} tabindex="0" aria-label="${esc(o.titulo || 'Oportunidad')}">
    <div class="card-top"><h4 class="card-t">${esc(o.titulo || 'Sin título')}</h4><span class="empresa">${esc(equipoDe(o).replace('VDN ', ''))}</span></div>
    <div class="deal-cli">${avCli(c, 'av-sm')}<span>${esc(c ? c.nombre : 'Cliente eliminado')}</span></div>
    <div class="deal-v${v ? '' : ' vacio'}">${v ? esc(fmtDinero(v, o.moneda)) : 'Sin valor'}</div>
    <div class="meta"><span>${av(o.encargado, 'av-sm')}${esc(o.encargado ? nombre(o.encargado) : 'Sin encargado')}</span>${ci ? `<span class="tag ${ci.cls}">${esc(ci.txt)}</span>` : ''}</div>
  </article>`;
}
function pintarVentas() {
  const s = $('#ventasS'), txt = resumenVentas();
  if (s._html !== txt) { const habia = s._html != null; s._html = txt; s.innerHTML = txt; if (habia && animaCrm('ventas')) MOV.cruce(s); }
  $$('#ventas [data-accion="nueva-oport"]').forEach(b => { b.hidden = !S.puedeEscribir; });
  morph($('#ventasKpis'), !C.listo && !S.sinDb ? [0, 1, 2, 3].map(i => `<div class="kpi-skel" data-k="vkpi-ph-${i}" aria-hidden="true"></div>`).join('') : kpisVentas().map(kpiHtml).join(''), { animar: animaCrm('ventas') });
  morph($('#ventasQuien'), MIEMBROS.map(m => `<button type="button" data-filtro-vq="${m.id}" aria-pressed="${C.fv.quien === m.id}" title="Solo oportunidades de ${esc(m.nombre)}" aria-label="Solo oportunidades de ${esc(m.nombre)}" style="--m:${m.color}">${av(m.id)}</button>`).join(''), { animar: false });
  const lista = oportunidadesFiltradas();
  let html;
  if (!C.listo && !S.sinDb) html = '<div class="skel" data-k="v-skel" aria-label="Cargando oportunidades"></div>';
  else if (!C.oportunidades.size) html = vacioGrande('v-vacio', 'embudo', 'var(--st-revision)', 'Aún no hay oportunidades', C.clientes.size ? 'Crea una por cada venta en curso: qué se le vende, cuánto vale y cuándo esperas cerrarla.' : 'Primero agrega un cliente. Después crea una oportunidad por cada venta en curso.', S.puedeEscribir ? `<button type="button" class="btn btn-ink" data-accion="${C.clientes.size ? 'nueva-oport' : 'nuevo-cliente'}">${ic('plus')}${C.clientes.size ? 'Crear la primera oportunidad' : 'Agregar un cliente'}</button>` : '');
  else html = `<div class="board-scroll" data-k="v-scroll"><div class="board" style="--cols:${ETAPAS.length}">${ETAPAS.map(e => {
    const items = lista.filter(o => (o.etapa || 'nuevo') === e.id).sort((a, b) => (b.actualizado || 0) - (a.actualizado || 0));
    const sm = fmtSumas(sumas(items), true);
    return `<section class="col et-${e.id}" data-k="vcol-${e.id}" aria-label="${esc(e.nombre)}"><header class="col-h dos"><span class="dot"></span><h3>${esc(e.nombre)}</h3><span class="count" data-pop>${items.length}</span><span class="sumas">${esc(sm || ' ')}</span></header><div class="col-b" data-soltar-etapa="${e.id}">${items.map(tarjetaOport).join('') || `<p class="col-empty" data-k="vvacio-${e.id}">Nada aquí</p>`}</div></section>`;
  }).join('')}</div></div>`;
  const cont = $('#ventasTablero');
  if (cont.querySelector('.skel') && !html.includes('v-skel')) cont.innerHTML = '';
  morph(cont, html, { animar: animaCrm('ventas'), alEntrar: entrarElemento });
}
function moverOport(id, etapa) {
  const o = C.oportunidades.get(id);
  if (!o || o.etapa === etapa) return;
  CRM.cambiarEtapa(id, etapa).then((ok) => {
    if (!ok) return;
    if (etapa === 'ganado') toast(`¡Ganada! «${o.titulo}»${C.clientes.get(o.clienteId) ? ' · ' + nombreCliente(o.clienteId) + ' ya es cliente.' : ''}`);
    else if (etapa === 'perdido') toast('Se movió a Perdido. Abre la tarjeta para anotar el motivo.');
  });
}

/* ---------------------------------------------------------------- Ficha del cliente (cajón) */
const TABS_CLIENTE = [{ id: 'resumen', nombre: 'Resumen' }, { id: 'historial', nombre: 'Historial' }, { id: 'ventas', nombre: 'Ventas' }, { id: 'proyectos', nombre: 'Proyectos' }];
function tabsCliente() { return TABS_CLIENTE.concat(CRM_X.tabs || []); }
function irACliente(id, desde) { if (desde) C.volverA = desde; irRuta('cliente-' + id); }
function abrirCliente(id) {
  const c = C.clientes.get(id); if (!c) return;
  const el = $('#dCliente');
  const abierto = !el.hidden && !el._cerrando;
  if (C.cliente === id && abierto) { pintarCliente(); return; }
  const otro = abierto && C.cliente && C.cliente !== id;
  C.cliente = id; C.detInter = null;
  if (C.unsubCli) C.unsubCli();
  C.unsubCli = CRM.historial(id, (lista) => { if (C.cliente === id) { C.detInter = lista; pintarPanelCliente(); } });
  if (!tabsCliente().some(t => t.id === C.ctab)) C.ctab = 'resumen';
  clearTimeout(el._cierre); el._cerrando = false; el.style.pointerEvents = '';
  el.hidden = false; document.body.classList.add('con-cajon');
  limpiarPanelCliente();
  pintarCliente(true);
  if (otro) { MOV.cruce($('#dCliente .cajon-panel')); }
  else animarCajon(true);
  setTimeout(() => { if (C.cliente === id && !el.contains(document.activeElement)) { const b = el.querySelector('[data-cerrar-cliente].btn'); if (b) b.focus({ preventScroll: true }); } }, 60);
}
function cerrarCliente(desdeRuta) {
  if (!C.cliente) return;
  C.cliente = null; C.detInter = null;
  if (C.unsubCli) { C.unsubCli(); C.unsubCli = null; }
  document.body.classList.remove('con-cajon');
  animarCajon(false);
  if (!desdeRuta) {
    const volver = C.volverA; C.volverA = null;
    if (volver && volver !== location.hash) location.hash = volver.slice(1);
    else if (/^#cliente-/.test(location.hash)) location.hash = hashDe(C.seccion);
  }
}
function animarCajon(abrir) {
  const el = $('#dCliente'), velo = el.querySelector('.cajon-velo'), panel = el.querySelector('.cajon-panel');
  detener(velo); detener(panel);
  if (abrir) {
    MOV.fundir(velo, 0, 1, 0.22);
    animar(panel, { x: 56, opacity: 0, blur: 8 }, { x: 0, opacity: 1, blur: 0 }, { por: { transform: { resorte: RESORTE.suave, tol: 0.003 }, opacity: { dur: 0.22 }, filter: { dur: 0.3 } } });
    cascada($$('#dCliente .dc-head > *, #dCliente .dc-acciones > *'), MOV.blurInSm, 0.08, 0.03);
    MOV.blurInSm($('#dcTabs'), 0.16);
    cascada($$('#dcPanel > div > *').slice(0, 10), MOV.blurInSm, 0.22, CASCADA.items);
    requestAnimationFrame(() => moverIndicador($('#dcTabs'), $('#dcTabs [aria-selected="true"]'), false));
    return;
  }
  el._cerrando = true; el.style.pointerEvents = 'none';
  const listo = () => { if (!el._cerrando) return; el._cerrando = false; el.hidden = true; el.style.pointerEvents = ''; detener(velo); detener(panel); };
  animar(panel, { x: 0, opacity: 1, blur: 0 }, { x: 56, opacity: 0, blur: 6 }, { dur: 0.26, ease: 'inOut', mantener: true });
  MOV.fundir(velo, 1, 0, 0.24, 0.04, listo);
  el._cierre = setTimeout(listo, 700);
}
function pintarCliente(inicial) {
  const c = C.clientes.get(C.cliente);
  if (!c) { if (C.listo) { cerrarCliente(); toast('Ese cliente ya no existe.'); } return; }
  const tipo = TC[c.tipo] || TC.prospecto, p = PA[c.pais] || PA.CO;
  const avw = $('#dcAv'), avh = avCli(c, 'av-lg');
  if (avw._html !== avh) { avw._html = avh; avw.innerHTML = avh; }
  $('#dcNombre').textContent = c.nombre;
  $('#dcSub').textContent = [c.contacto, c.cargo].filter(Boolean).join(' · ') || 'Sin persona de contacto';
  const pills = `<span class="pill tipo-${tipo.id}"><span class="dot"></span>${esc(tipo.nombre)}</span><span class="tag">${esc(equipoDe(c))}</span><span class="tag">${p.bandera} ${esc([c.ciudad, p.nombre].filter(Boolean).join(', '))}</span>`;
  const pw = $('#dcPills'); if (pw._html !== pills) { pw._html = pills; pw.innerHTML = pills; }
  $('#dCliente [data-accion="editar-cliente"]').hidden = !S.puedeEscribir;
  const tel = enlaceTel(c), num = waNumero(c.telefono, c.pais), mail = correoValido(c.correo);
  const acc = `<button type="button" class="btn" data-accion="mensaje-wa"${num ? '' : ' disabled title="Agrega un teléfono para escribir por WhatsApp"'}>${ic('chat')}WhatsApp</button>`
    + `<button type="button" class="btn" data-accion="mensaje-correo"${mail ? '' : ' disabled title="Agrega un correo para escribirle"'}>${ic('correo')}Correo</button>`
    + (tel ? `<a class="btn" href="${esc(tel)}" data-registrar-llamada>${ic('telefono')}Llamar</a>` : `<button type="button" class="btn" disabled title="Agrega un teléfono">${ic('telefono')}Llamar</button>`)
    + (S.puedeEscribir ? `<button type="button" class="btn" data-accion="registrar-contacto">${ic('plus')}Registrar contacto</button>` : '');
  const aw = $('#dcAcciones'); if (aw._html !== acc) { aw._html = acc; aw.innerHTML = acc; }
  const cuenta = { historial: C.detInter ? C.detInter.length : null, ventas: oportunidadesDe(c.id).length, proyectos: proyectosDe(c.id).length };
  for (const t of tabsCliente()) {
    const n = t.contar ? t.contar(c) : cuenta[t.id];
    const el = $(`#dcTabs [data-ctab="${t.id}"] .n`);
    if (el) { el.hidden = n == null; if (n != null) ponerTexto(el, String(n)); }
  }
  $$('#dcTabs [data-ctab]').forEach(b => b.setAttribute('aria-selected', String(b.dataset.ctab === C.ctab)));
  moverIndicador($('#dcTabs'), $(`#dcTabs [data-ctab="${C.ctab}"]`), !inicial);
  pintarPanelCliente(inicial);
}
/* Al vaciar el panel también se olvida qué pestaña tenía pintada su parte fija. */
function limpiarPanelCliente() { for (const id of ['#dcA', '#dcB']) { const el = $(id); el.innerHTML = ''; el._tab = null; } }
function selCTab(t) {
  if (!tabsCliente().some(x => x.id === t)) return;
  const antes = C.ctab;
  C.ctab = t;
  $$('#dcTabs [data-ctab]').forEach(b => b.setAttribute('aria-selected', String(b.dataset.ctab === t)));
  moverIndicador($('#dcTabs'), $(`#dcTabs [data-ctab="${t}"]`), true);
  if (antes === t) return;
  const act = $(`#dcTabs [data-ctab="${t}"]`), viejo = $(`#dcTabs [data-ctab="${antes}"]`);
  MOV.cruce(act); if (viejo) MOV.cruce(viejo);
  limpiarPanelCliente();
  pintarPanelCliente(true);
  $('#dcPanel').scrollTop = 0;
  cascada($$('#dcPanel > div > *').slice(0, 10), MOV.blurInSm, 0, CASCADA.items);
}
/* Cada pestaña tiene una parte fija (formularios: no se repintan mientras escribes) y una viva (listas con morph). */
function pintarPanelCliente(inicial) {
  const c = C.clientes.get(C.cliente); if (!c) return;
  const t = C.ctab, A = $('#dcA'), B = $('#dcB');
  const pinta = (el, html, fijo) => {
    if (fijo) { if (el._tab !== t + '|' + c.id) { el._tab = t + '|' + c.id; el.innerHTML = html; } return; }
    el._tab = null;
    morph(el, html, { animar: !inicial && !$('#dCliente').hidden, alEntrar: (x, i) => MOV.blurInSm(x, i * CASCADA.items) });
  };
  if (CRM_X.pintarTab[t]) { CRM_X.pintarTab[t](c, A, B, pinta, inicial); return; }
  if (t === 'resumen') { pinta(A, htmlResumen(c), false); pinta(B, S.puedeEscribir ? htmlFormRec(c) : '', true); rellenarQuien('#rQuien', c.encargado || S.yo); }
  else if (t === 'historial') { pinta(A, S.puedeEscribir ? htmlFormInter() : '', true); pinta(B, htmlHistorial(c), false); const f = $('#iFecha'); if (f && !f.value) f.value = ahoraLocal(); }
  else if (t === 'ventas') { pinta(A, S.puedeEscribir ? `<div class="row" style="justify-content:space-between"><h3 class="sec-t">Oportunidades</h3><button type="button" class="btn btn-sm" data-accion="nueva-oport-cliente">${ic('plus')}Nueva oportunidad</button></div>` : '<h3 class="sec-t">Oportunidades</h3>', true); pinta(B, htmlVentasCliente(c), false); }
  else if (t === 'proyectos') { pinta(A, htmlProyectosCliente(c), false); pinta(B, S.puedeEscribir ? htmlVincular() : '', true); rellenarVincular(c); }
}
function rellenarQuien(sel, actual) {
  const s = $(sel); if (!s || document.activeElement === s || s.options.length) return;
  s.innerHTML = MIEMBROS.map(m => `<option value="${m.id}"${m.id === actual ? ' selected' : ''}>${esc(m.nombre)}</option>`).join('');
}
function htmlResumen(c) {
  const p = PA[c.pais] || PA.CO, abiertas = oportunidadesDe(c.id).filter(o => ABIERTAS.includes(o.etapa || 'nuevo'));
  const pend = pendientesDe(c.id), hechos = C.recordatorios.filter(r => r.clienteId === c.id && r.hecho).sort((a, b) => (b.hechoEn || 0) - (a.hechoEn || 0)).slice(0, 3);
  const num = waNumero(c.telefono, c.pais);
  const fila = (k, v) => v ? `<dt>${esc(k)}</dt><dd>${v}</dd>` : '';
  const web = String(c.web || '').trim();
  const webHtml = web ? (/^https?:\/\//i.test(web) ? `<a href="${esc(web)}" target="_blank" rel="noopener noreferrer">${esc(web.replace(/^https?:\/\//i, ''))}</a>` : (/^@[\w.]{2,30}$/.test(web) ? `<a href="https://instagram.com/${esc(web.slice(1))}" target="_blank" rel="noopener noreferrer">${esc(web)}</a>` : esc(web))) : '';
  return `<div class="stats3" data-k="r-stats">
      <div class="stat"><span>Último contacto</span><b>${esc(c.ultimoContacto ? fmtRel(Number(c.ultimoContacto)) : 'Nunca')}</b></div>
      <div class="stat"><span>En juego</span><b>${esc(fmtSumas(sumas(abiertas), true) || '—')}</b></div>
      <div class="stat"><span>Proyectos</span><b>${proyectosDe(c.id).length}</b></div>
    </div>
    <section class="caja" data-k="r-seg"><h3 class="sec-t">Seguimientos <span class="n">${pend.length || ''}</span></h3>
      <ul class="recs">${pend.map(r => `<li class="rec" data-k="rr-${esc(r.id)}"><input type="checkbox" data-rec-hecho="${esc(r.id)}" aria-label="Marcar como hecho"${S.puedeEscribir ? '' : ' disabled'}><span class="tx"><b>${esc(r.texto)}</b><br><span class="sub"><span class="${claseRec(r)}">${esc(textoRec(r))}</span> · ${esc(nombre(r.encargado))}</span></span>${av(r.encargado, 'av-sm')}${S.puedeEscribir ? `<button type="button" class="x-btn" data-borrar-rec="${esc(r.id)}" title="Borrar seguimiento" aria-label="Borrar seguimiento">${ic('x')}</button>` : '<span></span>'}</li>`).join('')}${hechos.map(r => `<li class="rec hecho" data-k="rr-${esc(r.id)}"><input type="checkbox" checked data-rec-hecho="${esc(r.id)}" aria-label="Marcar como pendiente"${S.puedeEscribir ? '' : ' disabled'}><span class="tx"><b>${esc(r.texto)}</b><br><span class="sub">Hecho por ${esc(nombre(r.hechoPor))}${r.hechoEn ? ' · ' + esc(fmtRel(r.hechoEn)) : ''}</span></span><span></span><span></span></li>`).join('') || '<li class="muted" data-k="rr-0" style="font-size:12.5px;padding:4px 6px">Sin seguimientos. Agrega uno abajo para no perder el hilo.</li>'}</ul>
    </section>
    <section class="caja" data-k="r-datos"><h3 class="sec-t">Datos</h3><dl class="kv">
      ${fila('Teléfono', c.telefono ? `${esc(c.telefono)}${num ? ` <span class="muted">· +${esc(num)}</span>` : ''}` : '')}
      ${fila('Correo', c.correo ? esc(c.correo) : '')}
      ${fila('País', `${p.bandera} ${esc(p.nombre)}${c.ciudad ? ' · ' + esc(c.ciudad) : ''}`)}
      ${fila('Sector', SE[c.sector] ? esc(SE[c.sector].nombre) : '')}
      ${fila('Llegó por', OG[c.origen] ? esc(OG[c.origen].nombre) : '')}
      ${fila('Encargado', c.encargado ? `${av(c.encargado, 'av-sm')} ${esc(nombre(c.encargado))}` : '')}
      ${fila('Web', webHtml)}
      ${fila('Creado', `${esc(nombre(c.creadoPor))} · ${esc(fmtFecha(c.creado))}`)}
    </dl></section>
    ${c.notas ? `<section class="caja" data-k="r-notas"><h3 class="sec-t">Notas</h3><p class="nota-cli">${esc(c.notas)}</p></section>` : ''}`;
}
function htmlFormRec() {
  return `<form class="caja rec-form" id="fRec" novalidate>
    <h3 class="sec-t full">Nuevo seguimiento</h3>
    <input class="input full" id="rTexto" maxlength="200" placeholder="Llamar para revisar la propuesta" aria-label="Qué hay que hacer">
    <input class="input" id="rFecha" type="date" aria-label="Fecha" value="${hoyISO(new Date(Date.now() + 86400000))}">
    <input class="input" id="rHora" type="time" aria-label="Hora (opcional)">
    <select class="select" id="rQuien" aria-label="Quién lo hace"></select>
    <div class="row"><button class="btn btn-sm" type="submit">${ic('plus')}Agregar</button></div>
  </form>`;
}
function htmlFormInter() {
  return `<form class="caja hist-form" id="fInter" novalidate>
    <div class="chips" role="radiogroup" aria-label="Tipo de contacto">${TIPOS_INTER.map((t, i) => `<label class="ti-${t.id}"><input type="radio" name="iTipo" value="${t.id}"${i === 0 ? ' checked' : ''}>${ic(t.ic)}${esc(t.nombre)}</label>`).join('')}</div>
    <textarea class="textarea" id="iTexto" maxlength="4000" placeholder="¿Qué hablaron? Acuerdos, dudas y próximos pasos. Ctrl + Enter para guardar." aria-label="Qué pasó"></textarea>
    <div class="fila2">
      <label class="field"><span>Cuándo</span><input class="input" id="iFecha" type="datetime-local"></label>
      <label class="field"><span>Seguimiento (opcional)</span><input class="input" id="iSeguir" type="date"></label>
    </div>
    <div class="row"><span class="muted" style="font-size:12px">Si pones fecha de seguimiento, queda en tus pendientes.</span><button class="btn btn-ink btn-sm" type="submit">${ic('plus')}Registrar</button></div>
  </form>`;
}
function htmlHistorial(c) {
  if (!C.detInter) return '<div class="skel" data-k="h-skel" style="height:160px"></div>';
  if (!C.detInter.length) return '<p class="empty-small" data-k="h-0">Todavía no hay contactos registrados con este cliente.</p>';
  return `<ul class="hist" data-k="h-lista">${C.detInter.map(i => {
    const t = TI[i.tipo] || TI.nota;
    const puede = S.puedeEscribir && i.tipo !== 'sistema' && i.tipo !== 'portal' && (i.usuario === S.yo || S.puedeBorrar);
    return `<li data-k="hi-${esc(i.id)}"><span class="sq ti-${esc(i.tipo)}">${ic(t.ic)}</span><span class="tx"><p>${esc(i.texto)}</p><span class="sub">${i.usuario ? av(i.usuario, 'av-sm') + esc(nombre(i.usuario)) + ' · ' : ''}${esc(t.nombre)} · ${esc(fmtFecha(i.fecha))}</span></span>${puede ? `<button type="button" class="x-btn" data-borrar-inter="${esc(i.id)}" title="Borrar del historial" aria-label="Borrar del historial">${ic('x')}</button>` : '<span></span>'}</li>`;
  }).join('')}</ul>`;
}
function htmlVentasCliente(c) {
  const ops = oportunidadesDe(c.id).sort((a, b) => (ABIERTAS.includes(b.etapa) - ABIERTAS.includes(a.etapa)) || (b.actualizado || 0) - (a.actualizado || 0));
  if (!ops.length) return '<ul class="mini" data-k="vc-l"><li class="vacio" data-k="vc-0">Sin oportunidades con este cliente.</li></ul>';
  return `<ul class="mini" data-k="vc-l">${ops.map(o => { const e = ET[o.etapa] || ET.nuevo, ci = infoCierre(o); return `<li class="et-${e.id}" data-k="vc-${esc(o.id)}" data-oport="${esc(o.id)}"><span class="tx"><b>${esc(o.titulo)}</b><span class="sub">${esc(equipoDe(o))}${ci ? ' · ' + esc(ci.txt) : ''}</span></span><span class="der"><span class="pill et-${e.id}"><span class="dot"></span>${esc(e.nombre)}</span><span class="monto">${Number(o.valor) ? esc(fmtDinero(o.valor, o.moneda)) : ''}</span></span></li>`; }).join('')}</ul>`;
}
function htmlProyectosCliente(c) {
  const ps = proyectosDe(c.id).sort((a, b) => (b.actualizado || 0) - (a.actualizado || 0));
  return `<h3 class="sec-t" data-k="pc-t">Proyectos del cliente</h3><ul class="mini" data-k="pc-l">${ps.map(p => `<li class="st-${esc(p.estado || 'pendiente')}" data-k="pc-${esc(p.id)}" data-abrir-proyecto-cli="${esc(p.id)}"><span class="tx"><b>${esc(p.nombre)}</b><span class="sub">${esc(p.encargado ? nombre(p.encargado) : 'Sin encargado')}${p.version ? ' · v' + Number(p.version.n) : ''} · ${esc(fmtRel(p.actualizado))}</span></span><span class="der"><span class="pill st-${esc(p.estado || 'pendiente')}"><span class="dot"></span>${esc((ES[p.estado] || ES.pendiente).nombre)}</span></span></li>`).join('') || '<li class="vacio" data-k="pc-0">Este cliente aún no tiene proyectos.</li>'}</ul>`;
}
function htmlVincular() {
  return `<div class="caja"><h3 class="sec-t">Vincular un proyecto</h3><div class="vincular"><select class="select" id="kpProy" aria-label="Proyecto sin cliente"></select><button type="button" class="btn btn-sm" data-accion="vincular-proyecto">Vincular</button></div><div class="row">${S.puedeSubir ? `<button type="button" class="btn btn-sm" data-accion="proyecto-cliente">${ic('upload')}Crear proyecto para este cliente</button>` : ''}</div></div>`;
}
function rellenarVincular() {
  const s = $('#kpProy'); if (!s || document.activeElement === s) return;
  const libres = [...S.proyectos.values()].filter(p => !p.clienteId || !C.clientes.has(p.clienteId)).sort((a, b) => String(a.nombre).localeCompare(String(b.nombre), 'es'));
  const html = libres.length ? libres.map(p => `<option value="${esc(p.id)}">${esc(p.nombre)}</option>`).join('') : '<option value="">No hay proyectos sin cliente</option>';
  if (s._html !== html) { s._html = html; s.innerHTML = html; }
  s.disabled = !libres.length;
}

/* ---------------------------------------------------------------- Ventana: cliente nuevo o editar */
const FK = { id: null, trasGuardar: null };
function abrirFormCliente(id, trasGuardar) {
  if (!S.puedeEscribir) { toast('Solo tienes acceso de lectura en este panel.'); return; }
  const c = id ? C.clientes.get(id) : null;
  FK.id = c ? c.id : null; FK.trasGuardar = trasGuardar || null;
  $('#mClienteT').textContent = c ? 'Editar cliente' : 'Nuevo cliente';
  $('#kGuardar').textContent = c ? 'Guardar cambios' : 'Guardar cliente';
  const v = (k, d = '') => (c && c[k] != null ? c[k] : d);
  $('#kNombre').value = v('nombre'); $('#kContacto').value = v('contacto'); $('#kCargo').value = v('cargo');
  $('#kTelefono').value = v('telefono'); $('#kCorreo').value = v('correo'); $('#kCiudad').value = v('ciudad');
  $('#kWeb').value = v('web'); $('#kNotas').value = v('notas');
  $('#kPais').innerHTML = opciones(PAISES, v('pais', 'CO'));
  $('#kEmpresa').innerHTML = opciones(EMPRESAS_VDN, v('empresaVdn', 'value'));
  $('#kTipo').innerHTML = opciones(TIPOS_CLI, v('tipo', 'prospecto'));
  $('#kSector').innerHTML = opciones(SECTORES, v('sector', ''), 'Sin definir');
  $('#kOrigen').innerHTML = opciones(ORIGENES, v('origen', ''), 'Sin definir');
  const enc = v('encargado', S.yo);
  $('#kEncargado').innerHTML = MIEMBROS.map(m => `<label style="--m:${m.color}"><input type="radio" name="kEnc" value="${m.id}"${m.id === enc ? ' checked' : ''}>${av(m.id)}${esc(m.nombre)}</label>`).join('');
  $('#kError').textContent = ''; $('#kDuplicado').hidden = true;
  const bz = $('#kBorrarW');
  bz.innerHTML = c && S.puedeBorrar ? `<button type="button" class="btn btn-danger btn-sm" data-accion="borrar-cliente-pedir">${ic('trash')}Eliminar</button>` : '';
  abrirModal('#mCliente');
  setTimeout(() => $('#kNombre').focus(), 30);
}
function duplicadoDe(datos) {
  const tel = waNumero(datos.telefono, datos.pais), mail = String(datos.correo || '').trim().toLowerCase();
  for (const c of C.clientes.values()) {
    if (c.id === FK.id) continue;
    if (tel && tel.length >= 8 && waNumero(c.telefono, c.pais) === tel) return { c, por: 'ese teléfono' };
    if (mail && String(c.correo || '').trim().toLowerCase() === mail) return { c, por: 'ese correo' };
  }
  return null;
}
async function guardarFormCliente(e) {
  e.preventDefault();
  const datos = {
    nombre: $('#kNombre').value.trim().slice(0, 140), contacto: $('#kContacto').value.trim().slice(0, 100), cargo: $('#kCargo').value.trim().slice(0, 80),
    telefono: $('#kTelefono').value.trim().slice(0, 40), correo: $('#kCorreo').value.trim().slice(0, 160), pais: $('#kPais').value,
    ciudad: $('#kCiudad').value.trim().slice(0, 80), empresaVdn: $('#kEmpresa').value, tipo: $('#kTipo').value, sector: $('#kSector').value || null,
    origen: $('#kOrigen').value || null, encargado: ($('#kEncargado input:checked') || {}).value || null, web: $('#kWeb').value.trim().slice(0, 200), notas: $('#kNotas').value.trim().slice(0, 4000),
  };
  if (!datos.nombre) { $('#kError').textContent = 'Escribe el nombre de la empresa o del cliente.'; $('#kNombre').focus(); return; }
  if (datos.correo && !correoValido(datos.correo)) { $('#kError').textContent = 'Revisa el correo: parece incompleto.'; $('#kCorreo').focus(); return; }
  const dup = duplicadoDe(datos), aviso = $('#kDuplicado');
  if (dup && aviso.dataset.ok !== dup.c.id) {
    aviso.hidden = false; aviso.dataset.ok = dup.c.id;
    aviso.innerHTML = `Ya existe <b>${esc(dup.c.nombre)}</b> con ${esc(dup.por)}. Pulsa guardar otra vez si es otro cliente, o <button type="button" class="linklike" data-abrir-cliente="${esc(dup.c.id)}">abre su ficha</button>.`;
    return;
  }
  $('#kError').textContent = '';
  const b = $('#kGuardar'); b.disabled = true;
  let id = FK.id;
  try {
    if (id) { if (!(await CRM.actualizar('clientes', id, datos))) return; }
    else { id = await CRM.crear('clientes', Object.assign({ ultimoContacto: null }, datos)); if (!id) return; }
  } finally { b.disabled = false; delete aviso.dataset.ok; }
  cerrarModal('#mCliente');
  const tras = FK.trasGuardar; FK.trasGuardar = null;
  if (tras) tras(id);
  else if (!FK.id) { toast(`Se agregó «${datos.nombre}».`); C.espera = { id, t: Date.now() }; irACliente(id); }
}

/* ---------------------------------------------------------------- Ventana: oportunidad */
const FO = { id: null };
function abrirOport(id, preset = {}) {
  const o = id ? C.oportunidades.get(id) : null;
  if (!o && !S.puedeEscribir) return;
  FO.id = o ? o.id : null;
  const v = (k, d = '') => (o && o[k] != null ? o[k] : (preset[k] != null ? preset[k] : d));
  const cli = C.clientes.get(v('clienteId'));
  $('#mOportT').textContent = o ? 'Oportunidad' : 'Nueva oportunidad';
  const clientes = [...C.clientes.values()].sort((a, b) => String(a.nombre).localeCompare(String(b.nombre), 'es'));
  $('#oSinClientes').hidden = clientes.length > 0;
  $('#oCliente').innerHTML = clientes.map(c => `<option value="${esc(c.id)}"${c.id === v('clienteId') ? ' selected' : ''}>${esc(c.nombre)}</option>`).join('');
  $('#oTitulo').value = v('titulo');
  $('#oEtapa').innerHTML = opciones(ETAPAS, v('etapa', 'nuevo'));
  $('#oEmpresa').innerHTML = opciones(EMPRESAS_VDN, v('empresaVdn', (cli && cli.empresaVdn) || 'value'));
  $('#oValor').value = v('valor', '') || '';
  const monDef = (PA[(cli && cli.pais) || 'CO'] || PA.CO).moneda;
  $('#oMoneda').innerHTML = MONEDAS.map(m => `<option value="${m}"${m === v('moneda', monDef) ? ' selected' : ''}>${m}</option>`).join('');
  $('#oCierre').value = v('cierre');
  $('#oQuien').innerHTML = MIEMBROS.map(m => `<option value="${m.id}"${m.id === v('encargado', (cli && cli.encargado) || S.yo) ? ' selected' : ''}>${esc(m.nombre)}</option>`).join('');
  $('#oMotivo').value = v('motivo'); $('#oNotas').value = v('notas');
  $('#oMotivoW').hidden = $('#oEtapa').value !== 'perdido';
  $('#oError').textContent = '';
  const soloVer = !S.puedeEscribir;
  $$('#fOport input, #fOport select, #fOport textarea').forEach(x => { x.disabled = soloVer || (!clientes.length && x.id !== 'oTitulo'); });
  $('#oGuardar').hidden = soloVer; $('#oGuardar').disabled = !clientes.length;
  $('#oBorrarW').innerHTML = o && S.puedeEscribir && (S.puedeBorrar || o.creadoPor === S.yo || o.encargado === S.yo) ? `<button type="button" class="btn btn-danger btn-sm" data-accion="borrar-oport-pedir">${ic('trash')}Eliminar</button>` : (o && cli ? `<button type="button" class="linklike" data-abrir-cliente="${esc(cli.id)}">Ver ficha de ${esc(cli.nombre)}</button>` : '');
  abrirModal('#mOport');
  setTimeout(() => $(clientes.length ? (o ? '#oTitulo' : (preset.clienteId ? '#oTitulo' : '#oCliente')) : '#oSinClientes button').focus(), 30);
}
async function guardarOport(e) {
  e.preventDefault();
  const valor = parseFloat(String($('#oValor').value).replace(',', '.'));
  const datos = {
    clienteId: $('#oCliente').value, titulo: $('#oTitulo').value.trim().slice(0, 140), etapa: $('#oEtapa').value, empresaVdn: $('#oEmpresa').value,
    valor: isFinite(valor) && valor > 0 ? Math.round(valor * 100) / 100 : null, moneda: $('#oMoneda').value, cierre: $('#oCierre').value || null,
    encargado: $('#oQuien').value || null, motivo: $('#oEtapa').value === 'perdido' ? $('#oMotivo').value.trim().slice(0, 200) : '', notas: $('#oNotas').value.trim().slice(0, 2000),
  };
  if (!C.clientes.has(datos.clienteId)) { $('#oError').textContent = 'Elige el cliente.'; return; }
  if (!datos.titulo) { $('#oError').textContent = 'Escribe qué se le vende.'; $('#oTitulo').focus(); return; }
  const b = $('#oGuardar'); b.disabled = true;
  try {
    if (FO.id) {
      const o = C.oportunidades.get(FO.id);
      const etapa = datos.etapa; delete datos.etapa;
      if (!(await CRM.actualizar('oportunidades', FO.id, datos))) return;
      if (o && etapa !== o.etapa) await CRM.cambiarEtapa(FO.id, etapa);
    } else {
      const cerrada = datos.etapa === 'ganado' || datos.etapa === 'perdido';
      if (!(await CRM.crear('oportunidades', Object.assign({ etapaDesde: Date.now(), cerradaEn: cerrada ? Date.now() : null }, datos)))) return;
      if (datos.etapa === 'ganado') { const c = C.clientes.get(datos.clienteId); if (c && c.tipo !== 'cliente') CRM.actualizar('clientes', c.id, { tipo: 'cliente' }); }
    }
  } finally { b.disabled = false; }
  cerrarModal('#mOport');
}

/* ---------------------------------------------------------------- Escribir al cliente (WhatsApp o correo) */
const MM = { cid: null, canal: 'whatsapp' };
function abrirMensaje(cid, canal) {
  const c = C.clientes.get(cid); if (!c) return;
  MM.cid = cid;
  MM.canal = canal || (waNumero(c.telefono, c.pais) ? 'whatsapp' : 'correo');
  $('#mMensajeT').textContent = 'Escribir a ' + c.nombre;
  const pls = todasPlantillas();
  $('#mmPlantilla').innerHTML = '<option value="">Sin plantilla</option>' + pls.map(p => `<option value="${esc(p.id)}">${esc(p.nombre)}</option>`).join('');
  const ps = proyectosDe(cid).sort((a, b) => (b.actualizado || 0) - (a.actualizado || 0));
  $('#mmProyectoW').hidden = !ps.length;
  $('#mmProyecto').innerHTML = ps.map(p => `<option value="${esc(p.id)}">${esc(p.nombre)}</option>`).join('');
  $('#mmAsunto').value = ''; $('#mmTexto').value = '';
  $('#mmRegistrar').checked = true; $('#mmRegistrar').disabled = !S.puedeEscribir;
  pintarCanalMM(false);
  abrirModal('#mMensaje');
  requestAnimationFrame(() => moverIndicador($('#mmCanal'), $('#mmCanal [aria-pressed="true"]'), false));
  setTimeout(() => $('#mmTexto').focus(), 40);
}
function contextoMM(c) {
  const p = S.proyectos.get($('#mmProyecto').value);
  return { nombre: primerNombre(c), empresa: c.nombre, proyecto: p ? p.nombre : 'tu proyecto', enlace: CRM_X.resolverEnlace ? null : '', yo: S.yo ? nombre(S.yo) : 'el equipo', equipo: equipoDe(c) };
}
function aplicarPlantillaMM() {
  const c = C.clientes.get(MM.cid), pl = todasPlantillas().find(p => p.id === $('#mmPlantilla').value);
  if (!c || !pl) return;
  const ctx = contextoMM(c);
  $('#mmAsunto').value = rellenar(pl.asunto || '', ctx).slice(0, 200);
  $('#mmTexto').value = rellenar(pl.texto, ctx).slice(0, 4000);
  const av2 = $('#mmAviso');
  if (/\{enlace\}/.test(pl.texto + pl.asunto) && !CRM_X.resolverEnlace && av2.hidden) { av2.hidden = false; av2.textContent = 'El enlace al portal del cliente existe en la versión del hosting. Aquí puedes pegar el enlace que quieras compartir.'; }
  actualizarEnlacesMM();
}
function pintarCanalMM(animarlo) {
  const c = C.clientes.get(MM.cid); if (!c) return;
  $$('#mmCanal [data-canal]').forEach(b => b.setAttribute('aria-pressed', String(b.dataset.canal === MM.canal)));
  moverIndicador($('#mmCanal'), $(`#mmCanal [data-canal="${MM.canal}"]`), animarlo);
  const wa = MM.canal === 'whatsapp', num = waNumero(c.telefono, c.pais), mail = correoValido(c.correo);
  $('#mmAsuntoW').hidden = wa;
  $('#mmPara').innerHTML = wa ? (num ? `Para <b>+${esc(num)}</b>` : '') : (mail ? `Para <b>${esc(c.correo)}</b>` : '');
  const falta = wa ? (num ? '' : 'Este cliente no tiene teléfono. Agrégalo en «Editar cliente» para escribirle por WhatsApp.') : (mail ? '' : 'Este cliente no tiene un correo válido. Agrégalo en «Editar cliente».');
  const av2 = $('#mmAviso'); av2.hidden = !falta; av2.textContent = falta;
  const acc = wa
    ? `<button type="button" class="btn" data-accion="mm-copiar">${ic('copy')}Copiar</button><a class="btn btn-ink" id="mmIrWa" data-mm-ir="whatsapp" target="_blank" rel="noopener noreferrer">${ic('chat')}Abrir WhatsApp</a>`
    : `<button type="button" class="btn" data-accion="mm-copiar">${ic('copy')}Copiar</button><a class="btn" id="mmIrGmail" data-mm-ir="correo" target="_blank" rel="noopener noreferrer">Gmail</a><a class="btn" id="mmIrOutlook" data-mm-ir="correo" target="_blank" rel="noopener noreferrer">Outlook</a><a class="btn${CRM_X.accionesMensaje ? '' : ' btn-ink'}" id="mmIrMail" data-mm-ir="correo" target="_blank" rel="noopener noreferrer">${ic('correo')}App de correo</a>${CRM_X.accionesMensaje ? CRM_X.accionesMensaje(c) : ''}`;
  $('#mmAcc').innerHTML = acc;
  actualizarEnlacesMM();
}
function pendienteEnlace() { return /\{enlace\}/.test($('#mmTexto').value + ' ' + $('#mmAsunto').value); }
function actualizarEnlacesMM() {
  const c = C.clientes.get(MM.cid); if (!c) return;
  const texto = $('#mmTexto').value, asunto = $('#mmAsunto').value, falta = !texto.trim() || pendienteEnlace();
  const pon = (sel, href) => { const a = $(sel); if (!a) return; if (href && !falta) { a.href = href; a.removeAttribute('aria-disabled'); } else { a.removeAttribute('href'); a.setAttribute('aria-disabled', 'true'); } };
  if (MM.canal === 'whatsapp') pon('#mmIrWa', enlaceWa(c, texto));
  else {
    const ok = correoValido(c.correo) ? c.correo.trim() : '';
    pon('#mmIrGmail', ok && enlaceGmail(ok, asunto, texto)); pon('#mmIrOutlook', ok && enlaceOutlook(ok, asunto, texto)); pon('#mmIrMail', ok && enlaceMailto(ok, asunto, texto));
  }
  const nota = $('#mmEnlaceNota');
  if (nota) nota.hidden = !pendienteEnlace();
}
/* Al abrir WhatsApp o el correo, el mensaje queda en el historial del cliente (si la casilla está marcada). */
function registrarEnvioMM(canal) {
  const c = C.clientes.get(MM.cid); if (!c) return;
  if ($('#mmRegistrar').checked && S.puedeEscribir) {
    const asunto = $('#mmAsunto').value.trim(), texto = $('#mmTexto').value.trim();
    CRM.registrar({ clienteId: c.id, tipo: canal, texto: (canal === 'correo' && asunto ? asunto + '\n\n' : '') + texto }).then(ok => { if (ok) toast('Quedó en el historial del cliente.'); });
  }
  setTimeout(() => cerrarModal('#mMensaje'), 150);
}

/* ---------------------------------------------------------------- Plantillas */
const PL = { id: null, campo: 'plTexto' };
function abrirPlantillas(id) {
  PL.id = id || PL.id || PLANTILLAS_BASE[0].id;
  pintarPlantillas();
  abrirModal('#mPlantillas');
}
function pintarPlantillas() {
  const todas = todasPlantillas();
  if (!todas.some(p => p.id === PL.id)) PL.id = todas[0].id;
  morph($('#plLista'), todas.map(p => `<li data-k="pl-${esc(p.id)}"><button type="button" data-plantilla="${esc(p.id)}" aria-current="${p.id === PL.id}"><b>${esc(p.nombre)}</b><span class="sub">${p.base ? 'Incluida' : 'Del equipo'} · ${p.canal === 'whatsapp' ? 'WhatsApp' : p.canal === 'correo' ? 'Correo' : 'WhatsApp y correo'}</span></button></li>`).join(''), { animar: !$('#mPlantillas').hidden, alEntrar: (el, i) => MOV.blurInSm(el, i * CASCADA.items) });
  const p = todas.find(x => x.id === PL.id), f = $('#fPlantilla');
  if (f._id === PL.id && f._v === (p.actualizado || 0)) return;
  f._id = PL.id; f._v = p.actualizado || 0;
  const editable = !p.base && S.puedeEscribir && (p.creadoPor === S.yo || S.puedeBorrar || true);
  const ro = editable ? '' : ' readonly';
  f.innerHTML = `${p.base ? '<p class="pl-base">Esta plantilla viene incluida. Duplícala para cambiarla.</p>' : ''}
    <label class="field"><span>Nombre</span><input class="input" id="plNombre" maxlength="80" value="${esc(p.nombre)}"${ro}></label>
    <label class="field"><span>Para</span><select class="select" id="plCanal"${editable ? '' : ' disabled'}>${[['ambos', 'WhatsApp y correo'], ['whatsapp', 'WhatsApp'], ['correo', 'Correo']].map(([k, n]) => `<option value="${k}"${p.canal === k ? ' selected' : ''}>${n}</option>`).join('')}</select></label>
    <label class="field"><span>Asunto del correo</span><input class="input" id="plAsunto" maxlength="200" value="${esc(p.asunto || '')}"${ro}></label>
    <label class="field"><span>Mensaje</span><textarea class="textarea" id="plTexto" maxlength="4000" rows="8"${ro}>${esc(p.texto)}</textarea></label>
    ${editable ? `<div class="vars">Variables: ${VARIABLES.map(x => `<button type="button" data-var="${x}">${x}</button>`).join('')}</div>` : `<div class="vars">Variables: ${VARIABLES.map(x => `<code>${x}</code>`).join(' ')}</div>`}
    <div class="row" style="justify-content:flex-end">${p.base ? (S.puedeEscribir ? `<button type="button" class="btn btn-sm" data-accion="pl-duplicar">${ic('copy')}Duplicar para editar</button>` : '') : `${editable ? `<button type="button" class="btn btn-danger btn-sm" data-accion="pl-borrar">${ic('trash')}Eliminar</button><button type="submit" class="btn btn-ink btn-sm">Guardar plantilla</button>` : ''}`}</div>`;
}
async function guardarPlantilla(e) {
  e.preventDefault();
  const p = C.plantillas.find(x => x.id === PL.id); if (!p) return;
  const datos = { nombre: $('#plNombre').value.trim().slice(0, 80) || 'Plantilla', canal: $('#plCanal').value, asunto: $('#plAsunto').value.trim().slice(0, 200), texto: $('#plTexto').value.trim().slice(0, 4000) };
  if (!datos.texto) { toast('Escribe el mensaje de la plantilla.'); return; }
  if (await CRM.actualizar('plantillas', p.id, datos)) { toast('Plantilla guardada.'); $('#fPlantilla')._v = -1; }
}
async function nuevaPlantilla(base) {
  const datos = base ? { nombre: base.nombre + ' (copia)', canal: base.canal, asunto: base.asunto || '', texto: base.texto } : { nombre: 'Plantilla nueva', canal: 'ambos', asunto: '', texto: 'Hola {nombre}, ' };
  const id = await CRM.crear('plantillas', datos);
  if (id) { PL.id = id; $('#fPlantilla')._id = null; setTimeout(() => { pintarPlantillas(); const n = $('#plNombre'); if (n) { n.focus(); n.select(); } }, 60); }
}

/* ---------------------------------------------------------------- Acciones y eventos */
const ACCIONES_CRM = {
  'nuevo-cliente': () => abrirFormCliente(null),
  'editar-cliente': () => C.cliente && abrirFormCliente(C.cliente),
  'plantillas': () => abrirPlantillas(),
  'nueva-oport': () => abrirOport(null),
  'nueva-oport-cliente': () => C.cliente && abrirOport(null, { clienteId: C.cliente }),
  'mensaje-wa': () => C.cliente && abrirMensaje(C.cliente, 'whatsapp'),
  'mensaje-correo': () => C.cliente && abrirMensaje(C.cliente, 'correo'),
  'registrar-contacto': () => { selCTab('historial'); setTimeout(() => { const t = $('#iTexto'); if (t) t.focus(); }, 80); },
  'vincular-proyecto': () => { const pid = $('#kpProy') && $('#kpProy').value; if (pid && C.cliente) cambiarCampo(pid, { clienteId: C.cliente }, { tipo: 'cliente', a: C.cliente }); },
  'proyecto-cliente': () => { if (!C.cliente) return; C.subirPara = C.cliente; Sub.abrir('nuevo'); },
  'ver-cliente-proyecto': () => { const p = S.proyectos.get(S.detalle); if (p && p.clienteId && C.clientes.has(p.clienteId)) irACliente(p.clienteId, '#proyecto-' + p.id); },
  'nuevo-cliente-desde-oport': () => { cerrarModal('#mOport'); abrirFormCliente(null, (id) => abrirOport(null, { clienteId: id })); },
  'borrar-cliente-pedir': () => {
    const c = C.clientes.get(FK.id); if (!c) return;
    $('#kBorrarW').innerHTML = `<span><b>¿Eliminar «${esc(c.nombre)}»?</b> Se borran su historial, seguimientos y oportunidades. Sus proyectos quedan sin cliente.</span><span class="row"><button type="button" class="btn btn-sm" data-accion="borrar-cliente-no">No</button><button type="button" class="btn btn-sm btn-danger btn-ink" data-accion="borrar-cliente-si">Sí, eliminar</button></span>`;
  },
  'borrar-cliente-no': () => { $('#kBorrarW').innerHTML = `<button type="button" class="btn btn-danger btn-sm" data-accion="borrar-cliente-pedir">${ic('trash')}Eliminar</button>`; },
  'borrar-cliente-si': async () => {
    const c = C.clientes.get(FK.id); if (!c) return;
    if (await CRM.borrarCliente(c.id)) { cerrarModal('#mCliente'); if (C.cliente === c.id) cerrarCliente(); toast(`Se eliminó «${c.nombre}».`); }
  },
  'borrar-oport-pedir': () => { $('#oBorrarW').innerHTML = `<span><b>¿Eliminar esta oportunidad?</b></span><span class="row"><button type="button" class="btn btn-sm" data-accion="borrar-oport-no">No</button><button type="button" class="btn btn-sm btn-danger btn-ink" data-accion="borrar-oport-si">Sí, eliminar</button></span>`; },
  'borrar-oport-no': () => { $('#oBorrarW').innerHTML = `<button type="button" class="btn btn-danger btn-sm" data-accion="borrar-oport-pedir">${ic('trash')}Eliminar</button>`; },
  'borrar-oport-si': async () => { if (FO.id && (await CRM.borrar('oportunidades', FO.id))) { cerrarModal('#mOport'); toast('Se eliminó la oportunidad.'); } },
  'mm-copiar': (b) => { const asunto = $('#mmAsunto').value.trim(), t = $('#mmTexto').value; if (!t.trim()) return toast('Escribe el mensaje primero.'); copiar((MM.canal === 'correo' && asunto ? asunto + '\n\n' : '') + t, b); },
  'pl-nueva': () => nuevaPlantilla(null),
  'pl-duplicar': () => nuevaPlantilla(todasPlantillas().find(p => p.id === PL.id)),
  'pl-borrar': async () => { const id = PL.id; if (await CRM.borrar('plantillas', id)) { PL.id = PLANTILLAS_BASE[0].id; $('#fPlantilla')._id = null; toast('Se eliminó la plantilla.'); setTimeout(pintarPlantillas, 60); } },
};
function crmClick(e, t) {
  const sb = t.closest('[data-seccion]');
  if (sb) { C.volverA = null; if (C.cliente) cerrarCliente(true); irRuta(hashDe(sb.dataset.seccion)); return true; }
  const ac = t.closest('[data-accion]');
  if (ac && ACCIONES_CRM[ac.dataset.accion]) { if (!ac.disabled) ACCIONES_CRM[ac.dataset.accion](ac, e); return true; }
  const ir = t.closest('[data-mm-ir]');
  if (ir) { if (!ir.getAttribute('href')) { e.preventDefault(); toast(pendienteEnlace() ? 'Primero crea el enlace del portal o quita {enlace} del mensaje.' : 'Escribe el mensaje primero.'); return true; } registrarEnvioMM(ir.dataset.mmIr); return true; }
  const ll = t.closest('[data-registrar-llamada]');
  if (ll) { if (S.puedeEscribir) setTimeout(() => { selCTab('historial'); const tx = $('#iTexto'); if (tx) { tx.placeholder = '¿Cómo fue la llamada? Escribe un resumen.'; } }, 400); return false; }
  if (t.closest('input, select, textarea')) return false;
  const cc = t.closest('[data-cerrar-cliente]');
  if (cc) { cerrarCliente(); return true; }
  const ab = t.closest('[data-abrir-cliente]');
  if (ab) { if (t.closest('.modal')) { const m = t.closest('.modal'); cerrarModal('#' + m.id); } irACliente(ab.dataset.abrirCliente); return true; }
  const ap = t.closest('[data-abrir-proyecto-cli]');
  if (ap) { const cid = C.cliente; cerrarCliente(true); C.volverA = cid ? '#cliente-' + cid : null; irAProyecto(ap.dataset.abrirProyectoCli); return true; }
  const ct = t.closest('[data-ctab]');
  if (ct) { selCTab(ct.dataset.ctab); return true; }
  const fk = t.closest('[data-filtro-cli]');
  if (fk) { C.filtro.kpi = C.filtro.kpi === fk.dataset.filtroCli ? null : fk.dataset.filtroCli; pintar(); return true; }
  const fq = t.closest('[data-filtro-cq]');
  if (fq) { C.filtro.quien = C.filtro.quien === fq.dataset.filtroCq ? null : fq.dataset.filtroCq; pintar(); return true; }
  const fv = t.closest('[data-filtro-vq]');
  if (fv) { C.fv.quien = C.fv.quien === fv.dataset.filtroVq ? null : fv.dataset.filtroVq; pintar(); return true; }
  const mi = t.closest('[data-mios]');
  if (mi) { C.soloMios = mi.dataset.mios === '1'; lsSet('vitrina.soloMios', C.soloMios ? '1' : '0'); pintar(); return true; }
  const op = t.closest('[data-oport]');
  if (op) { abrirOport(op.dataset.oport); return true; }
  const bi = t.closest('[data-borrar-inter]');
  if (bi) { CRM.borrar('interacciones', bi.dataset.borrarInter); return true; }
  const br = t.closest('[data-borrar-rec]');
  if (br) { CRM.borrar('recordatorios', br.dataset.borrarRec); return true; }
  const cn = t.closest('#mmCanal [data-canal]');
  if (cn) { if (MM.canal !== cn.dataset.canal) { MM.canal = cn.dataset.canal; MOV.cruce(cn); pintarCanalMM(true); } return true; }
  const pl = t.closest('[data-plantilla]');
  if (pl) { if (PL.id !== pl.dataset.plantilla) { PL.id = pl.dataset.plantilla; pintarPlantillas(); cascada($$('#fPlantilla > *'), MOV.blurInSm, 0, 0.03); } return true; }
  const vr = t.closest('[data-var]');
  if (vr) { const el = $('#' + PL.campo) || $('#plTexto'); if (el && !el.readOnly) { const a = el.selectionStart ?? el.value.length, b = el.selectionEnd ?? a; el.setRangeText(vr.dataset.var, a, b, 'end'); el.focus(); } return true; }
  return false;
}
function crmChange(e, t) {
  if (t.matches('[data-rec-hecho]')) {
    const r = C.recordatorios.find(x => x.id === t.dataset.recHecho); if (!r) return true;
    CRM.actualizar('recordatorios', r.id, t.checked ? { hecho: true, hechoEn: Date.now(), hechoPor: S.yo } : { hecho: false, hechoEn: null, hechoPor: null }).then(ok => { if (ok && t.checked) toast('Seguimiento hecho.'); });
    return true;
  }
  const filtros = { crmPais: 'pais', crmEmpresa: 'empresa', crmSector: 'sector' };
  if (filtros[t.id]) { C.filtro[filtros[t.id]] = t.value; pintar(); return true; }
  if (t.id === 'crmOrden') { C.filtro.orden = t.value; lsSet('vitrina.crmOrden', t.value); pintar(); return true; }
  if (t.id === 'ventasEmpresa') { C.fv.empresa = t.value; pintar(); return true; }
  if (t.id === 'mmPlantilla') { aplicarPlantillaMM(); return true; }
  if (t.id === 'mmProyecto') { if ($('#mmPlantilla').value) aplicarPlantillaMM(); return true; }
  if (t.id === 'oEtapa') { $('#oMotivoW').hidden = t.value !== 'perdido'; return true; }
  if (t.id === 'oCliente') { const c = C.clientes.get(t.value); if (c && !FO.id) { $('#oEmpresa').value = c.empresaVdn || 'value'; $('#oMoneda').value = (PA[c.pais] || PA.CO).moneda; } return true; }
  if (t.id === 'kPais' && !FK.id) return true;
  return false;
}
function crmEscape() {
  for (const id of ['mPlantillas', 'mMensaje', 'mOport', 'mCliente', 'mCorreo', 'mMiCorreo']) { const m = $('#' + id); if (m && !m.hidden && !m._cerrando) { cerrarModal('#' + id); return true; } }
  if (C.cliente && !$('#dCliente').hidden) { cerrarCliente(); return true; }
  return false;
}
async function enviarInter(e) {
  e.preventDefault();
  const c = C.clientes.get(C.cliente); if (!c) return;
  const texto = $('#iTexto').value.trim();
  if (!texto) { $('#iTexto').focus(); toast('Escribe qué pasó en el contacto.'); return; }
  const tipo = ($('#fInter input[name="iTipo"]:checked') || {}).value || 'nota';
  const f = $('#iFecha').value ? new Date($('#iFecha').value).getTime() : Date.now();
  const seguir = $('#iSeguir').value;
  const b = $('#fInter button[type="submit"]'); b.disabled = true;
  try {
    if (!(await CRM.registrar({ clienteId: c.id, tipo, texto: texto.slice(0, 4000), fecha: isFinite(f) ? Math.min(f, Date.now() + 60000) : Date.now() }))) return;
    if (seguir) await CRM.crear('recordatorios', { clienteId: c.id, texto: ('Seguimiento: ' + texto.split('\n')[0]).slice(0, 200), fecha: seguir, hora: '', encargado: S.yo, hecho: false });
    $('#iTexto').value = ''; $('#iSeguir').value = ''; $('#iFecha').value = ahoraLocal();
    toast(seguir ? 'Contacto registrado con seguimiento.' : 'Contacto registrado.');
  } finally { b.disabled = false; }
}
async function enviarRec(e) {
  e.preventDefault();
  const c = C.clientes.get(C.cliente); if (!c) return;
  const texto = $('#rTexto').value.trim(), fecha = $('#rFecha').value;
  if (!texto) { $('#rTexto').focus(); toast('Escribe qué hay que hacer.'); return; }
  if (!fecha) { $('#rFecha').focus(); toast('Elige la fecha del seguimiento.'); return; }
  const ok = await CRM.crear('recordatorios', { clienteId: c.id, texto: texto.slice(0, 200), fecha, hora: $('#rHora').value || '', encargado: $('#rQuien').value || S.yo, hecho: false });
  if (ok) { $('#rTexto').value = ''; $('#rHora').value = ''; toast('Seguimiento agregado.'); }
}
function crmEnlazar() {
  /* Pestañas de la ficha: las básicas y las que agregue la versión del hosting. */
  $('#dcTabs').innerHTML = '<span class="ind" aria-hidden="true"></span>' + tabsCliente().map(t => `<button type="button" class="tab" role="tab" data-ctab="${t.id}" aria-selected="${t.id === C.ctab}">${esc(t.nombre)} <span class="n" hidden></span></button>`).join('');
  $('#crmPais').innerHTML = opciones(PAISES, '', 'Todos los países');
  $('#crmEmpresa').innerHTML = opciones(EMPRESAS_VDN, '', 'Las 3 empresas');
  $('#crmSector').innerHTML = opciones(SECTORES, '', 'Todos los sectores');
  $('#crmOrden').innerHTML = [['seguimiento', 'Próximo seguimiento'], ['reciente', 'Actualizados'], ['contacto', 'Último contacto'], ['nombre', 'Nombre']].map(([k, n]) => `<option value="${k}"${C.filtro.orden === k ? ' selected' : ''}>${n}</option>`).join('');
  $('#ventasEmpresa').innerHTML = opciones(EMPRESAS_VDN, '', 'Las 3 empresas');
  if (vigiaIndicadores) ['#navSec', '#dcTabs', '#mmCanal', '#segMios'].forEach(x => { const el = $(x); if (el) vigiaIndicadores.observe(el); });
  $('#crmBuscar').addEventListener('input', (e) => { C.filtro.q = e.target.value; pintar(); });
  $('#ventasBuscar').addEventListener('input', (e) => { C.fv.q = e.target.value; pintar(); });
  $('#fCliente').addEventListener('submit', guardarFormCliente);
  $('#fOport').addEventListener('submit', guardarOport);
  $('#fPlantilla').addEventListener('submit', guardarPlantilla);
  $('#fPlantilla').addEventListener('focusin', (e) => { if (e.target.id === 'plTexto' || e.target.id === 'plAsunto') PL.campo = e.target.id; });
  $('#mMensaje').addEventListener('input', (e) => { if (e.target.id === 'mmTexto' || e.target.id === 'mmAsunto') actualizarEnlacesMM(); });
  ['#mCliente', '#mOport', '#mMensaje', '#mPlantillas'].forEach(s => { const m = $(s); m.addEventListener('click', (e) => { if (e.target === m) cerrarModal(s); }); });
  document.addEventListener('submit', (e) => { if (e.target.id === 'fInter') enviarInter(e); else if (e.target.id === 'fRec') enviarRec(e); });
  document.addEventListener('keydown', (e) => {
    if (e.key === 'Enter' && (e.ctrlKey || e.metaKey) && e.target.id === 'iTexto') { e.preventDefault(); $('#fInter').requestSubmit(); }
    if ((e.key === 'Enter' || e.key === ' ') && e.target.matches && e.target.matches('.cli[data-abrir-cliente], .deal[data-oport]')) { e.preventDefault(); e.target.click(); }
  });
  $('#fCliente').addEventListener('change', (e) => { if (e.target.id === 'kTelefono' || e.target.id === 'kCorreo') delete $('#kDuplicado').dataset.ok; });
  /* Arrastrar oportunidades entre etapas */
  const vt = $('#ventasTablero');
  vt.addEventListener('dragstart', (e) => { const c = e.target.closest('.deal'); if (!c) return; e.dataTransfer.setData('text/plain', 'oport:' + c.dataset.oport); e.dataTransfer.effectAllowed = 'move'; c.classList.add('dragging'); });
  vt.addEventListener('dragend', (e) => { const c = e.target.closest('.deal'); if (c) c.classList.remove('dragging'); $$('#ventasTablero .col-b.over').forEach(x => x.classList.remove('over')); });
  vt.addEventListener('dragover', (e) => { const z = e.target.closest('[data-soltar-etapa]'); if (!z) return; e.preventDefault(); e.dataTransfer.dropEffect = 'move'; $$('#ventasTablero .col-b.over').forEach(x => { if (x !== z) x.classList.remove('over'); }); z.classList.add('over'); });
  vt.addEventListener('dragleave', (e) => { const z = e.target.closest('[data-soltar-etapa]'); if (z && !z.contains(e.relatedTarget)) z.classList.remove('over'); });
  vt.addEventListener('drop', (e) => { const z = e.target.closest('[data-soltar-etapa]'); if (!z) return; e.preventDefault(); z.classList.remove('over'); const d = e.dataTransfer.getData('text/plain'); if (d.indexOf('oport:') === 0) moverOport(d.slice(6), z.dataset.soltarEtapa); });
  if (CRM_X.init) CRM_X.init();
}
/* El saludo del tablero también recuerda los seguimientos con clientes. */
function crmResumenHero() {
  const n = urgentes(true).length;
  return n ? ` Tienes <b>${n} ${n === 1 ? 'seguimiento' : 'seguimientos'}</b> con clientes para hoy.` : '';
}
function actividadCliente(a, quien, pn) { return a.a ? `${quien} vinculó ${pn} con <b>${esc(nombreCliente(a.a))}</b>` : `${quien} quitó el cliente de ${pn}`; }
/* Avatar de quien hizo algo: un miembro del equipo o, si vino del portal, el cliente del proyecto. */
function avQuien(usuario, pid, cls) {
  if (!usuario && pid) { const p = S.proyectos.get(pid), c = p && p.clienteId && C.clientes.get(p.clienteId); if (c) return avCli(c, cls); }
  return av(usuario, cls);
}

/* =====================================================================
   Portal del cliente, mensajes y correos (lado del equipo)
   ===================================================================== */
CRM_X.portal = true;
CRM_X.resolverEnlace = true;
Object.assign(C, { noLeidos: new Map(), noLeidosAntes: null, correoActivo: false, ficha: null, hiloPid: null, hilo: null, nuevoEnlace: null });
/* Al cerrar sesión no queda nada del CRM en la página. */
function crmOlvidar() {
  if (C.cliente) cerrarCliente(true);
  Object.assign(C, { clientes: new Map(), interacciones: [], recordatorios: [], oportunidades: new Map(), plantillas: [], listo: false, noLeidos: new Map(), noLeidosAntes: null, ficha: null, hiloPid: null, hilo: null, nuevoEnlace: null });
}
function noLeidosCliente(cid) { let n = 0; for (const p of proyectosDe(cid)) n += C.noLeidos.get(p.id) || 0; return n; }
function totalNoLeidos() { let n = 0; for (const [pid, k] of C.noLeidos) if (S.proyectos.has(pid)) { const p = S.proyectos.get(pid); if (p.clienteId && C.clientes.has(p.clienteId)) n += k; } return n; }
CRM_X.avisos = totalNoLeidos;
CRM_X.filaCliente = (c) => (noLeidosCliente(c.id) ? '<span class="nmsg" title="Mensajes sin leer"></span>' : '');
CRM_X.tabs = [
  { id: 'portal', nombre: 'Portal', contar: (c) => (C.ficha && C.ficha.id === c.id ? C.ficha.enlaces.length : null) },
  { id: 'mensajes', nombre: 'Mensajes', contar: (c) => noLeidosCliente(c.id) || null },
];
CRM_X.accionesMensaje = (c) => (C.correoActivo && correoValido(c.correo) ? `<button type="button" class="btn btn-ink" data-accion="mm-enviar">${ic('enviar')}Enviar desde el panel</button>` : '');
function urlPortal(tok) { return location.origin + location.pathname + '#acceso=' + tok; }
function fmtVence(ms) { if (!ms) return 'no vence'; const d = Math.ceil((ms - Date.now()) / 86400000); return d <= 0 ? 'vence hoy' : d === 1 ? 'vence mañana' : `vence en ${d} días`; }

/* ---- Pestaña Portal de la ficha ---- */
CRM_X.pintarTab.portal = (c, A, B, pinta) => {
  const f = C.ficha && C.ficha.id === c.id ? C.ficha : null;
  const nuevo = C.nuevoEnlace && C.nuevoEnlace.cid === c.id ? C.nuevoEnlace : null;
  const wa = nuevo ? enlaceWa(c, `Hola ${primerNombre(c)}, aquí puedes ver tus proyectos con ${equipoDe(c)}, dejarnos comentarios y aprobar cada versión: ${nuevo.url}`) : '';
  pinta(A, `<section class="caja" data-k="pt-info"><h3 class="sec-t">Portal del cliente</h3><p class="nota-cli">${esc(c.nombre)} entra con un enlace privado: ve sus proyectos en vivo, comenta y aprueba cada versión. No necesita usuario ni contraseña.</p>
      <p class="muted" style="margin:0;font-size:12.5px">${f ? (f.visto ? 'Último ingreso: ' + esc(fmtRel(f.visto)) + '.' : 'Aún no ha entrado al portal.') : 'Cargando…'}</p></section>
    ${nuevo ? `<section class="caja pt-nuevo" data-k="pt-nuevo-${esc(nuevo.url.slice(-8))}"><h3 class="sec-t">Enlace nuevo</h3><div class="secret"><span class="v">${esc(nuevo.url)}</span><button type="button" class="btn btn-sm" data-copiar="${esc(nuevo.url)}">${ic('copy')}Copiar</button></div><div class="row">${wa ? `<a class="btn btn-sm" href="${esc(wa)}" target="_blank" rel="noopener noreferrer" data-wa-enlace>${ic('chat')}Enviar por WhatsApp</a>` : ''}</div><p class="muted" style="margin:0;font-size:12px">Este enlace solo se muestra ahora. Cópialo o envíalo. Es personal: quien lo tenga entra al portal de ${esc(c.nombre)}.</p></section>` : ''}
    <section class="caja" data-k="pt-enlaces"><h3 class="sec-t">Enlaces activos <span class="n">${f ? f.enlaces.length : ''}</span></h3>
      <ul class="mini">${f && f.enlaces.length ? f.enlaces.map(e => `<li data-k="pe-${esc(e.id)}" style="cursor:default"><span class="tx"><b>${e.origen === 'correo' ? 'Enviado en un aviso por correo' : e.origen === 'invitacion' ? 'Invitación por correo' : 'Creado por ' + esc(nombre(e.creadoPor))}</b><span class="sub">${esc(fmtRel(e.creado))} · ${e.usos ? `usado ${e.usos} ${e.usos === 1 ? 'vez' : 'veces'}, la última ${esc(fmtRel(e.ultimoUso))}` : 'sin usar'} · ${esc(fmtVence(e.expira))}</span></span><span class="der">${S.puedeEscribir ? `<button type="button" class="btn btn-sm btn-danger" data-accion="portal-revocar" data-enlace="${esc(e.id)}">Revocar</button>` : ''}</span></li>`).join('') : `<li class="vacio" data-k="pe-0">${f ? 'No hay enlaces activos.' : 'Cargando…'}</li>`}</ul></section>`, false);
  const puedeInvitar = C.correoActivo && correoValido(c.correo);
  pinta(B, S.puedeEscribir ? `<section class="caja"><h3 class="sec-t">Dar acceso</h3>
      <div class="row"><button type="button" class="btn btn-ink btn-sm" data-accion="portal-crear">${ic('enlace')}Crear enlace</button><button type="button" class="btn btn-sm" data-accion="portal-invitar"${puedeInvitar ? '' : ' disabled'}>${ic('correo')}Invitar por correo</button><button type="button" class="btn btn-sm btn-danger" data-accion="portal-revocar-todos">Revocar todos</button></div>
      ${puedeInvitar ? '' : `<p class="muted" style="margin:0;font-size:12px">${!correoValido(c.correo) ? 'Para invitar por correo, agrega el correo del cliente.' : 'Para invitar por correo, un administrador debe activar «Correo del panel».'}</p>`}
      <label class="check"><input type="checkbox" id="ptAvisos"${c.avisos !== false ? ' checked' : ''}> Avisarle por correo cuando su proyecto esté listo para revisar o le escribamos</label>
    </section>` : '', true);
  const av2 = $('#ptAvisos'); if (av2 && document.activeElement !== av2) av2.checked = c.avisos !== false;
};

/* ---- Hilos de mensajes (ficha del cliente y pestaña Cliente del proyecto) ---- */
async function cargarHilo(pid, silencioso) {
  if (!pid) return;
  C.hiloPid = pid;
  try {
    const r = await api('mensajes', { query: { proyecto: pid } });
    if (C.hiloPid !== pid) return;
    C.hilo = { pid, mensajes: (r.mensajes || []).map(m => Object.assign(m, { fecha: aLocal(m.fecha) })), visto: aLocal(r.visto) };
    const sin = C.noLeidos.get(pid) || 0;
    if (sin) { C.noLeidos.set(pid, 0); api('marcarLeidos', { datos: { proyectoId: pid } }).then(() => refrescar()).catch(() => null); }
    if (C.cliente) pintarPanelCliente(); else pintar();
    pintarTabClienteProyecto();
    pintarNav(false);
    const lista = document.querySelector('#dcPanel .hilo, #tp-cliente .hilo');
    if (lista && !silencioso) lista.scrollTop = lista.scrollHeight;
  } catch (e) { if (!silencioso) toast(mensajeError(e)); }
}
function burbuja(m, c) {
  const equipo = m.autorTipo === 'equipo';
  const badge = m.tipo === 'aprobado' ? `<span class="pill" style="--c:var(--ok)">${ic('check')}Aprobó la v${Number(m.versionN) || '?'}</span>` : m.tipo === 'cambios' ? `<span class="pill" style="--c:var(--warn)">${ic('lapiz')}Pidió cambios · v${Number(m.versionN) || '?'}</span>` : '';
  return `<div class="nota${equipo ? ' mia' : ''}" style="--m:${equipo ? (MI[m.autor] || {}).color || 'var(--muted)' : colorEmpresa(c && c.empresaVdn)}" data-k="msg-${esc(m.id)}"><div class="nota-h">${equipo ? av(m.autor, 'av-sm') : avCli(c, 'av-sm')}<b>${esc(equipo ? nombre(m.autor) : m.autor || (c ? c.contacto || c.nombre : 'Cliente'))}</b><time>${esc(fmtRel(m.fecha))}</time>${badge}</div><p class="nota-t">${esc(m.texto)}</p></div>`;
}
function htmlHilo(pid, c) {
  if (!C.hilo || C.hilo.pid !== pid) return '<div class="skel" data-k="hilo-skel" style="height:120px"></div>';
  const ms = C.hilo.mensajes;
  if (!ms.length) return `<p class="empty-small" data-k="hilo-0">Aún no hay mensajes. Lo que escribas aquí lo ve ${esc(c ? c.contacto || c.nombre : 'el cliente')} en su portal.</p>`;
  const ultEquipo = [...ms].reverse().find(m => m.autorTipo === 'equipo');
  const visto = ultEquipo && ultEquipo.leidoCliente;
  return `<div class="notes hilo" data-k="hilo-${esc(pid)}">${ms.map(m => burbuja(m, c)).join('')}${visto ? '<p class="visto" data-k="hilo-visto">Visto por el cliente</p>' : ''}</div>`;
}
function htmlComposerHilo(id) {
  return `<form class="composer caja" id="${id}" novalidate><textarea class="textarea" id="${id}Texto" maxlength="4000" placeholder="Escribe al cliente. Ctrl + Enter para enviar." aria-label="Mensaje al cliente"></textarea><div class="row"><span class="muted" style="font-size:12px" id="${id}Ayuda"></span><button type="submit" class="btn btn-ink btn-sm">${ic('enviar')}Enviar</button></div></form>`;
}
CRM_X.pintarTab.mensajes = (c, A, B, pinta) => {
  const ps = proyectosDe(c.id).sort((a, b) => ((C.noLeidos.get(b.id) || 0) - (C.noLeidos.get(a.id) || 0)) || (b.actualizado || 0) - (a.actualizado || 0));
  if (!ps.length) { pinta(A, '<p class="empty-small" data-k="msg-sinp">Este cliente aún no tiene proyectos. Vincula uno en la pestaña Proyectos para conversar con él desde su portal.</p>', false); pinta(B, '', true); return; }
  if (!ps.some(p => p.id === C.hiloPid)) { const q = C.hiloQuiere && ps.find(p => p.id === C.hiloQuiere); C.hiloQuiere = null; C.hilo = null; cargarHilo((q || ps[0]).id); }
  pinta(A, `<div class="hilos" data-k="hilos">${ps.map(p => { const n = C.noLeidos.get(p.id) || 0; return `<button type="button" class="chip-hilo${p.id === C.hiloPid ? ' activo' : ''}" data-accion="hilo" data-pid="${esc(p.id)}" data-k="h-${esc(p.id)}">${esc(p.nombre)}${n ? `<span class="nb">${n}</span>` : ''}</button>`; }).join('')}</div>${htmlHilo(C.hiloPid, c)}`, false);
  pinta(B, S.puedeEscribir ? htmlComposerHilo('fMsg') : '', true);
  const ay = $('#fMsgAyuda'); if (ay) ay.textContent = C.correoActivo && c.avisos !== false && correoValido(c.correo) ? 'Le avisamos por correo.' : 'Lo verá cuando entre a su portal.';
};
/* ---- Pestaña Cliente en el proyecto ---- */
function aprobacionActual(p) {
  if (!C.hilo || C.hilo.pid !== p.id || !p.version) return null;
  return [...C.hilo.mensajes].reverse().find(m => (m.tipo === 'aprobado' || m.tipo === 'cambios') && Number(m.versionN) === Number(p.version.n)) || null;
}
function pintarTabClienteProyecto() {
  const panel = $('#tp-cliente'); if (!panel || panel.hidden) return;
  const p = S.proyectos.get(S.detalle); if (!p) return;
  const c = p.clienteId ? C.clientes.get(p.clienteId) : null;
  const A = $('#pcA'), B = $('#pcB');
  if (!c) {
    morph(A, `<p class="empty-small" data-k="pc-sin">Este proyecto no tiene cliente. Vincúlalo en Detalles: así puede verlo en su portal, aprobarlo y escribirte.</p>`, { animar: false });
    B.innerHTML = ''; B._pid = null; return;
  }
  if (C.hiloPid !== p.id) { C.hilo = null; cargarHilo(p.id); }
  const ap = aprobacionActual(p);
  const estado = !p.version ? 'Aún no hay una versión para que el cliente revise.' : ap ? (ap.tipo === 'aprobado' ? `Aprobó la v${p.version.n} ${fmtRel(ap.fecha)}.` : `Pidió cambios en la v${p.version.n} ${fmtRel(ap.fecha)}.`) : `La v${p.version.n} todavía no tiene respuesta del cliente.`;
  morph(A, `<section class="caja" data-k="pc-cab"><div class="row" style="justify-content:space-between"><span class="row">${avCli(c)}<b>${esc(c.nombre)}</b></span><button type="button" class="btn btn-sm" data-accion="ver-cliente-proyecto">Ver ficha</button></div><p class="nota-cli"><span class="pill" style="--c:${ap ? (ap.tipo === 'aprobado' ? 'var(--ok)' : 'var(--warn)') : 'var(--muted)'}"><span class="dot"></span>${esc(estado)}</span></p></section>${htmlHilo(p.id, c)}`, { animar: true, alEntrar: (el, i) => MOV.blurInSm(el, i * CASCADA.items) });
  if (B._pid !== p.id) { B._pid = p.id; B.innerHTML = S.puedeEscribir ? htmlComposerHilo('fMsgP') : ''; }
  const ay = $('#fMsgPAyuda'); if (ay) ay.textContent = C.correoActivo && c.avisos !== false && correoValido(c.correo) ? 'Le avisamos por correo.' : 'Lo verá cuando entre a su portal.';
  const n = $('#nCliMsg'); if (n) { const k = C.noLeidos.get(p.id) || 0; n.hidden = !k; ponerTexto(n, String(k)); }
}
async function enviarMensajeHilo(form) {
  const pid = form.id === 'fMsgP' ? S.detalle : C.hiloPid;
  const ta = form.querySelector('textarea'), texto = ta.value.trim();
  if (!pid || !texto) { ta.focus(); return; }
  const b = form.querySelector('button[type="submit"]'); b.disabled = true;
  try {
    const r = await guardar(() => api('enviarMensaje', { datos: { proyectoId: pid, texto } }));
    if (!r) return;
    ta.value = '';
    if (r.correo === 'enviado') toast('Mensaje enviado. Le avisamos por correo.');
    else if (r.correo === 'error') toast('Mensaje enviado. No se pudo avisar por correo: revisa «Correo del panel».');
    await cargarHilo(pid);
  } finally { b.disabled = false; }
}
/* ---- Mensajes en el panel lateral de Clientes ---- */
CRM_X.lateral = (anima) => {
  const sec = $('#crmMsgSec'); if (!sec) return;
  const items = [...C.noLeidos].filter(([pid, n]) => n && S.proyectos.has(pid)).map(([pid, n]) => ({ p: S.proyectos.get(pid), n })).filter(x => x.p.clienteId && C.clientes.has(x.p.clienteId));
  sec.hidden = false;
  ponerTexto($('#crmMsgN'), String(items.reduce((t, x) => t + x.n, 0)));
  morph($('#crmMsgs'), items.map(({ p, n }) => `<li data-k="cm-${esc(p.id)}" data-accion="abrir-hilo" data-pid="${esc(p.id)}">${avCli(C.clientes.get(p.clienteId), 'av-sm')}<span class="tx"><b>${esc(nombreCliente(p.clienteId))}</b><br><span class="sub">${esc(p.nombre)}</span></span><span class="badge" style="background:var(--danger);color:#fff">${n}</span></li>`).join('') || '<li class="vacio" data-k="cm-0">Aquí aparecen los mensajes nuevos de tus clientes.</li>', { animar: anima, alEntrar: (el, i) => MOV.blurInSm(el, i * CASCADA.items) });
};
CRM_X.despuesPintar = () => { if (S.detalle && S.tab === 'cliente') pintarTabClienteProyecto(); };
function hostingTrasDatos() {
  const antes = C.noLeidosAntes;
  C.noLeidosAntes = new Map(C.noLeidos);
  if (antes) for (const [pid, n] of C.noLeidos) {
    if (n > (antes.get(pid) || 0) && !(C.hiloPid === pid && (C.ctab === 'mensajes' || (S.detalle === pid && S.tab === 'cliente')))) {
      const p = S.proyectos.get(pid);
      if (p && p.clienteId && C.clientes.has(p.clienteId)) toast(`${nombreCliente(p.clienteId)} escribió sobre «${p.nombre}».`);
    }
  }
  const verHilo = C.hiloPid && ((C.cliente && C.ctab === 'mensajes') || (S.detalle === C.hiloPid && S.tab === 'cliente'));
  if (verHilo) cargarHilo(C.hiloPid, true);
}

/* ---- Correo: ajustes del panel y correo de cada miembro ---- */
async function abrirAjustesCorreo() {
  cerrarMenu();
  if (!S.esAdmin) return;
  $('#ceError').textContent = ''; $('#ceEstado').hidden = true;
  abrirModal('#mCorreo');
  try {
    const r = await api('correoAjustes');
    $('#ceModo').value = r.modo; $('#ceHost').value = r.host || ''; $('#cePuerto').value = r.puerto || 465; $('#ceSeg').value = r.seguridad || 'ssl';
    $('#ceUsuario').value = r.usuario || ''; $('#ceClave').value = ''; $('#ceClave').placeholder = r.tieneClave ? 'Guardada · escribe otra para cambiarla' : 'Contraseña de la cuenta de correo';
    $('#ceRemitente').value = r.remitente || ''; $('#ceNombre').value = r.nombre || 'VDN Value'; $('#ceVerificar').checked = r.verificar !== false;
    $('#cePrueba').value = S.yoCorreo || '';
    const est = $('#ceEstado');
    if (r.desdeConfig) { est.hidden = false; est.textContent = 'El correo está configurado en el archivo .env (MAIL_...). Para cambiarlo, edita ese archivo.'; }
    else if (r.estado && r.estado.error) { est.hidden = false; est.textContent = 'Último error: ' + r.estado.error; }
    else if (r.estado && r.estado.ok) { est.hidden = false; est.textContent = 'Último correo enviado ' + fmtRel(aLocal(r.estado.ok)) + '.'; }
    $$('#fCorreo input, #fCorreo select').forEach(x => { x.disabled = !!r.desdeConfig && x.id !== 'cePrueba'; });
    $('#ceGuardar').disabled = !!r.desdeConfig;
    modoCorreoUI();
  } catch (e) { $('#ceError').textContent = mensajeError(e); }
}
function modoCorreoUI() { $('#ceSmtp').hidden = $('#ceModo').value !== 'smtp'; }
function datosCorreoUI() {
  return { modo: $('#ceModo').value, host: $('#ceHost').value.trim(), puerto: Number($('#cePuerto').value) || 465, seguridad: $('#ceSeg').value, usuario: $('#ceUsuario').value.trim(), clave: $('#ceClave').value, remitente: $('#ceRemitente').value.trim(), nombre: $('#ceNombre').value.trim(), verificar: $('#ceVerificar').checked };
}
async function guardarAjustesCorreo(e) {
  e.preventDefault();
  $('#ceError').textContent = '';
  const b = $('#ceGuardar'); b.disabled = true;
  try {
    const r = await api('correoGuardar', { datos: datosCorreoUI() });
    C.correoActivo = !!r.activo;
    cerrarModal('#mCorreo');
    toast(r.activo ? 'Correo del panel guardado. Los avisos automáticos están activos.' : 'Correo del panel guardado. Los avisos están apagados.');
    refrescar();
  } catch (err) { $('#ceError').textContent = mensajeError(err); } finally { b.disabled = false; }
}
async function probarCorreo(btn) {
  const para = $('#cePrueba').value.trim();
  if (!correoValido(para)) { $('#ceError').textContent = 'Escribe a qué correo mandar la prueba.'; return; }
  $('#ceError').textContent = '';
  btn.disabled = true; const txt = btn.textContent; btn.textContent = 'Enviando…';
  try {
    if (!$('#ceGuardar').disabled) await api('correoGuardar', { datos: datosCorreoUI() });
    await api('correoProbar', { datos: { para } });
    toast('Correo de prueba enviado a ' + para + '.');
    refrescar();
  } catch (err) { $('#ceError').textContent = mensajeError(err); } finally { btn.disabled = false; btn.textContent = txt; }
}
function abrirMiCorreo() {
  cerrarMenu();
  $('#mcCorreo').value = S.yoCorreo || ''; $('#mcError').textContent = '';
  abrirModal('#mMiCorreo');
  setTimeout(() => $('#mcCorreo').focus(), 40);
}
async function guardarMiCorreo(e) {
  e.preventDefault();
  const v = $('#mcCorreo').value.trim();
  if (v && !correoValido(v)) { $('#mcError').textContent = 'Ese correo no es válido.'; return; }
  try { await api('miCorreo', { datos: { correo: v } }); S.yoCorreo = v; cerrarModal('#mMiCorreo'); toast(v ? 'Te avisaremos en ' + v + '.' : 'Ya no recibirás avisos por correo.'); refrescar(); } catch (err) { $('#mcError').textContent = mensajeError(err); }
}

Object.assign(ACCIONES_CRM, {
  'portal-crear': async () => {
    const c = C.clientes.get(C.cliente); if (!c) return;
    const r = await guardar(() => api('portalCrearEnlace', { datos: { clienteId: c.id, dias: 0 } }));
    if (!r) return;
    C.nuevoEnlace = { cid: c.id, url: urlPortal(r.token) };
    if (CRM._recargarCli) CRM._recargarCli();
    pintarPanelCliente();
    copiar(C.nuevoEnlace.url, null);
  },
  'portal-invitar': async (b) => {
    const c = C.clientes.get(C.cliente); if (!c) return;
    b.disabled = true;
    const r = await guardar(() => api('portalInvitar', { datos: { clienteId: c.id } }));
    b.disabled = false;
    if (r) { toast(`Invitación enviada a ${c.correo}.`); if (CRM._recargarCli) CRM._recargarCli(); }
  },
  'portal-revocar': async (b) => {
    const c = C.clientes.get(C.cliente); if (!c) return;
    const r = await guardar(() => api('portalRevocar', { datos: { clienteId: c.id, enlace: b.dataset.enlace } }));
    if (r) { toast('Enlace revocado. Ya no sirve para entrar.'); if (C.nuevoEnlace && C.nuevoEnlace.cid === c.id) C.nuevoEnlace = null; if (CRM._recargarCli) CRM._recargarCli(); }
  },
  'portal-revocar-todos': async (b) => {
    const c = C.clientes.get(C.cliente); if (!c) return;
    if (!b.dataset.seguro) { b.dataset.seguro = '1'; b.textContent = '¿Seguro? Pulsa otra vez'; setTimeout(() => { if (b.isConnected) { delete b.dataset.seguro; b.textContent = 'Revocar todos'; } }, 4000); return; }
    const r = await guardar(() => api('portalRevocar', { datos: { clienteId: c.id } }));
    if (r) { toast(r.revocados ? `Se revocaron ${r.revocados} ${r.revocados === 1 ? 'enlace' : 'enlaces'}. El cliente ya no puede entrar.` : 'No había enlaces activos.'); C.nuevoEnlace = null; delete b.dataset.seguro; b.textContent = 'Revocar todos'; if (CRM._recargarCli) CRM._recargarCli(); }
  },
  'hilo': (b) => { if (C.hiloPid !== b.dataset.pid) { C.hiloPid = b.dataset.pid; C.hilo = null; pintarPanelCliente(); cargarHilo(b.dataset.pid); } },
  'abrir-hilo': (b) => { const p = S.proyectos.get(b.dataset.pid); if (!p || !p.clienteId) return; C.ctab = 'mensajes'; C.hiloQuiere = p.id; irACliente(p.clienteId); },
  'mm-enviar': async (b) => {
    const c = C.clientes.get(MM.cid); if (!c) return;
    const asunto = $('#mmAsunto').value.trim(), texto = $('#mmTexto').value.trim();
    if (pendienteEnlace()) { toast('Primero crea el enlace del portal o quita {enlace} del mensaje.'); return; }
    if (!asunto || !texto) { toast('Escribe el asunto y el mensaje.'); return; }
    b.disabled = true;
    const r = await guardar(() => api('enviarCorreo', { datos: { clienteId: c.id, asunto, texto, registrar: $('#mmRegistrar').checked } }));
    b.disabled = false;
    if (r) { toast(`Correo enviado a ${c.correo}.`); cerrarModal('#mMensaje'); if (CRM._recargarCli) CRM._recargarCli(); }
  },
  'mm-enlace': async () => {
    const c = C.clientes.get(MM.cid); if (!c) return;
    const r = await guardar(() => api('portalCrearEnlace', { datos: { clienteId: c.id, dias: 0 } }));
    if (!r) return;
    const url = urlPortal(r.token);
    $('#mmTexto').value = $('#mmTexto').value.split('{enlace}').join(url);
    $('#mmAsunto').value = $('#mmAsunto').value.split('{enlace}').join(url);
    actualizarEnlacesMM();
    toast('Enlace del portal creado y puesto en el mensaje.');
  },
  'mi-correo': () => abrirMiCorreo(),
  'correo-ajustes': () => abrirAjustesCorreo(),
  'correo-probar': (b) => probarCorreo(b),
});
CRM_X.init = () => {
  /* Pestaña «Cliente» dentro del proyecto */
  const tabs = $('#detalle .tabs'), hist = $('#detalle .tab[data-tab="historial"]');
  if (tabs && hist && !$('#detalle .tab[data-tab="cliente"]')) {
    hist.insertAdjacentHTML('beforebegin', '<button type="button" class="tab" role="tab" data-tab="cliente" aria-selected="false" aria-controls="tp-cliente">Cliente <span class="n" id="nCliMsg" hidden>0</span></button>');
    $('#tp-historial').insertAdjacentHTML('beforebegin', '<div class="tab-panel" id="tp-cliente" role="tabpanel" hidden><div class="dc-grid" id="pcA"></div><div id="pcB"></div></div>');
  }
  $('#mmExtra').innerHTML = `<p class="mm-aviso" id="mmEnlaceNota" hidden>El mensaje tiene <code>{enlace}</code>. <button type="button" class="linklike" data-accion="mm-enlace">Crear el enlace del portal</button> para ponerlo en su lugar.</p>`;
  document.addEventListener('click', (e) => {
    if (!e.target.closest) return;
    if (e.target.closest('#detalle .tab[data-tab="cliente"]')) { if (C.hiloPid === S.detalle) cargarHilo(S.detalle, true); pintarTabClienteProyecto(); }
    if (e.target.closest('#dcTabs [data-ctab="mensajes"]') && C.hiloPid) cargarHilo(C.hiloPid, true);
  });
  document.addEventListener('submit', (e) => { if (e.target.id === 'fMsg' || e.target.id === 'fMsgP') { e.preventDefault(); enviarMensajeHilo(e.target); } });
  document.addEventListener('keydown', (e) => { if (e.key === 'Enter' && (e.ctrlKey || e.metaKey) && (e.target.id === 'fMsgTexto' || e.target.id === 'fMsgPTexto')) { e.preventDefault(); enviarMensajeHilo(e.target.form); } });
  document.addEventListener('change', (e) => { if (e.target.id === 'ptAvisos' && C.cliente) CRM.actualizar('clientes', C.cliente, { avisos: e.target.checked }).then(ok => { if (ok) toast(e.target.checked ? 'Le avisaremos por correo.' : 'Ya no le avisaremos por correo.'); }); });
  $('#fCorreo').addEventListener('submit', guardarAjustesCorreo);
  $('#ceModo').addEventListener('change', modoCorreoUI);
  $('#ceSeg').addEventListener('change', (e) => { const p = $('#cePuerto'); if (e.target.value === 'ssl' && (p.value === '587' || p.value === '25')) p.value = 465; if (e.target.value === 'tls' && (p.value === '465' || p.value === '25')) p.value = 587; });
  $('#fMiCorreo').addEventListener('submit', guardarMiCorreo);
  ['#mCorreo', '#mMiCorreo'].forEach(s => { const m = $(s); m.addEventListener('click', (e) => { if (e.target === m) cerrarModal(s); }); });
};
/* =====================================================================
   Portal del cliente: lo que ve el cliente con su enlace privado.
   Solo ve sus proyectos; puede comentar y aprobar cada versión.
   ===================================================================== */
const TOKEN_PORTAL = (/^#acceso=([A-Za-z0-9_-]{30,64})$/.exec(location.hash) || [])[1] || null;
const PT = { v: null, cliente: null, proyectos: new Map(), msgs: [], sondeo: 0, abierto: null, verVista: null };
const ESTADO_CLIENTE = { pendiente: 'Por iniciar', progreso: 'En desarrollo', revision: 'Listo para revisar', ajustes: 'Haciendo ajustes', terminado: 'Terminado' };
async function apiPortal(accion, op) {
  try { return await api(accion, op); } catch (e) {
    if (e.estado === 403 && (e.codigo === 'portal' || e.codigo === 'enlace')) portalVencido();
    throw e;
  }
}
/* La vista del cliente se prepara antes de hablar con el servidor, para que no asome el panel del equipo. */
function prepararPortal() {
  S.portal = true; S.cargando = false;
  document.body.classList.add('modo-portal');
  $('#login').hidden = true; document.body.classList.remove('con-login');
  ['#tablero', '#crm', '#ventas', '#negocios', '#contenido'].forEach(x => { const el = $(x); if (el) el.hidden = true; });
  $('#portal').hidden = false;
  const v = $('#dVolver'); if (v && v.lastChild && v.lastChild.nodeType === 3) v.lastChild.nodeValue = 'Mis proyectos';
}
async function iniciarPortal(token) {
  prepararPortal();
  if (token) {
    try { history.replaceState(null, '', location.pathname + location.search); } catch (e) { location.hash = ''; }
    try { await api('portalEntrar', { datos: { token } }); } catch (e) {
      if (e.estado === 0) { portalSinServidor(); setTimeout(() => iniciarPortal(token), 8000); return; }
      portalVencido(); return;
    }
  }
  $('#ptSalir').hidden = false;
  await portalRefrescar(true);
  clearInterval(PT.sondeo);
  PT.sondeo = setInterval(() => { if (!document.hidden && S.portal && !PT.cerrado) portalRefrescar(); }, 8000);
}
function portalAviso(titulo, texto) {
  clearInterval(PT.sondeo);
  PT.cerrado = true;
  if (PT.abierto) portalCerrar(true);
  $('#ptSalir').hidden = true;
  $('#ptT').textContent = titulo;
  $('#ptS').textContent = texto;
  $('#ptLista').innerHTML = '';
}
function portalVencido() { portalAviso('Este enlace ya no funciona', 'Puede que haya vencido o que el equipo lo haya cambiado. Pídele uno nuevo a la persona que te lo envió.'); }
function portalSinServidor() {
  $('#ptT').textContent = 'No pudimos cargar tus proyectos';
  $('#ptS').textContent = 'El servidor no responde por ahora. Lo intentamos de nuevo en unos segundos.';
}
async function portalRefrescar(inicial) {
  let j;
  try { j = await apiPortal('portalDatos', { query: PT.v == null ? {} : { v: PT.v } }); } catch (e) {
    if (inicial && e.estado !== 403) portalSinServidor();
    return;
  }
  S.desfase = (Number(j.ahora) || Date.now()) - Date.now();
  if (j.sinCambios) return;
  PT.v = j.v; PT.cliente = j.cliente;
  PT.proyectos = new Map((j.proyectos || []).map(p => { p.actualizado = aLocal(p.actualizado); if (p.version) p.version.fecha = aLocal(p.version.fecha); if (p.aprobacion) p.aprobacion.fecha = aLocal(p.aprobacion.fecha); return [p.id, p]; }));
  S.proyectos = new Map(PT.proyectos);
  pintarPortal(inicial);
  if (PT.abierto) {
    const p = PT.proyectos.get(PT.abierto);
    if (!p) { portalCerrar(); return; }
    if (p.version && PT.verVista !== p.version.id) { PT.verVista = p.version.id; verVersion(p); toast(`Hay una versión nueva: v${p.version.n}.`); }
    pintarPtVer();
    cargarMsgsPortal(true);
  }
}
function aprobacionDe(p) { return p.aprobacion && p.version && Number(p.aprobacion.versionN) === Number(p.version.n) ? p.aprobacion : null; }
function tarjetaPortal(p) {
  const ap = aprobacionDe(p);
  const est = ap ? (ap.tipo === 'aprobado' ? `<span class="tag" style="color:var(--ok)">${ic('check')}Aprobaste la v${Number(p.version.n)}</span>` : `<span class="tag soon">${ic('lapiz')}Pediste cambios</span>`) : (p.estado === 'revision' && p.version ? '<span class="tag soon">Te toca revisarlo</span>' : '');
  return `<article class="card st-${esc(p.estado || 'pendiente')}" data-k="pt-${esc(p.id)}" data-pt-abrir="${esc(p.id)}" tabindex="0" role="button" aria-label="Abrir ${esc(p.nombre)}">
    <div class="card-top"><h4 class="card-t">${esc(p.nombre)}</h4>${p.version ? `<span class="ver">v${Number(p.version.n)}</span>` : ''}</div>
    <div class="meta"><span class="pill st-${esc(p.estado || 'pendiente')}"><span class="dot"></span>${esc(ESTADO_CLIENTE[p.estado] || 'En desarrollo')}</span>${p.sinLeer ? `<span class="tag soon">${ic('chat')}${p.sinLeer} ${p.sinLeer === 1 ? 'mensaje nuevo' : 'mensajes nuevos'}</span>` : ''}</div>
    <div class="meta">${p.version ? `<span>Actualizado ${esc(fmtRel(p.version.fecha))}</span>` : '<span>Aún sin versión para revisar</span>'}${est}</div>
  </article>`;
}
function pintarPortal(inicial) {
  const c = PT.cliente || {};
  const nombreC = String(c.contacto || '').trim().split(/\s+/)[0] || '';
  $('#ptT').textContent = nombreC ? `Hola, ${nombreC}` : (c.nombre || 'Tus proyectos');
  const lista = [...PT.proyectos.values()].sort((a, b) => ((b.estado === 'revision') - (a.estado === 'revision')) || (b.actualizado || 0) - (a.actualizado || 0));
  const rev = lista.filter(p => p.estado === 'revision' && p.version && !aprobacionDe(p)).length;
  $('#ptS').innerHTML = lista.length
    ? `Estos son los proyectos de <b>${esc(c.nombre || '')}</b> con ${esc(c.empresa || 'VDN Value')}. Ábrelos para verlos en vivo, dejarnos comentarios o aprobar cada versión.${rev ? ` Tienes <b>${rev} ${rev === 1 ? 'proyecto listo' : 'proyectos listos'}</b> para revisar.` : ''}`
    : `Aquí verás los proyectos de <b>${esc(c.nombre || '')}</b> con ${esc(c.empresa || 'VDN Value')}.`;
  const cont = $('#ptLista');
  if (cont.querySelector('.skel')) cont.innerHTML = '';
  morph(cont, lista.length
    ? `<div class="pt-grid" data-k="pt-grid">${lista.map(tarjetaPortal).join('')}</div>`
    : '<div class="pt-vacio" data-k="pt-vacio"><b>Todavía no hay proyectos para revisar</b><span>Cuando el equipo tenga algo listo para ti, aparecerá en esta página.</span></div>', { animar: !inicial, alEntrar: (el, i) => MOV.blurIn(el, i * CASCADA.tarjetas) });
  if (inicial) {
    MOV.cardIn($('#ptHero'), 0.05, [$('#ptT'), $('#ptS'), $('#ptHero .pt-pie')], 0.12);
    $$('#ptLista .card, #ptLista .pt-vacio').forEach((el, i) => MOV.blurIn(el, 0.25 + i * CASCADA.tarjetas));
  }
}
function portalAbrir(pid) {
  const p = PT.proyectos.get(pid); if (!p) return;
  PT.abierto = pid; S.detalle = pid; PT.msgs = []; PT.verVista = p.version ? p.version.id : null;
  const det = $('#detalle');
  cancelarCierreDetalle();
  det.hidden = false; det.classList.add('portal'); det.classList.remove('demo');
  document.body.classList.add('con-detalle');
  $('#dNombre').value = p.nombre; $('#dNombre').readOnly = true;
  $('#ptDesk').hidden = false;
  $('#ptMsgs').innerHTML = ''; $('#ptTexto').value = '';
  $('#ptVer')._html = null;
  pintarPtVer(true);
  verVersion(p);
  cargarMsgsPortal();
  animarAbrirDetalle(false);
  MOV.cardIn($('#ptDesk'), 0.27, [$('#ptVer'), $('#ptChat'), $('#fPtMsg')], 0.12, CASCADA.items);
}
function portalCerrar(rapido) {
  PT.abierto = null; S.detalle = null; tokenVisor++;
  document.body.classList.remove('con-detalle');
  const fin = () => { V.limpiar(); const d = $('#detalle'); d.hidden = true; d.classList.remove('expand', 'portal'); $('#ptDesk').hidden = true; };
  if (rapido) fin(); else animarCerrarDetalle(fin);
}
/* La caja de revisión no se repinta mientras el cliente escribe los cambios que pide. */
function pintarPtVer(forzar) {
  const p = PT.proyectos.get(PT.abierto); if (!p) return;
  const box = $('#ptVer');
  const escribiendo = !forzar && (($('#ptCambios') && !$('#ptCambios').hidden) || (document.activeElement && document.activeElement.id === 'ptCambiosTxt'));
  if (escribiendo) return;
  let html;
  if (!p.version) html = '<section class="caja"><h3 class="sec-t">Revisión</h3><p class="nota-cli">Todavía no hay una versión para revisar. Te avisamos cuando esté lista.</p></section>';
  else {
    const ap = aprobacionDe(p), aprobada = ap && ap.tipo === 'aprobado';
    const estado = ap ? (aprobada ? `Aprobaste esta versión ${fmtRel(ap.fecha)}. ¡Gracias!` : `Pediste cambios ${fmtRel(ap.fecha)}. El equipo ya está en eso; te avisamos cuando haya una versión nueva.`) : 'Revísala con calma. Si está bien, apruébala. Si algo no te convence, pide cambios.';
    html = `<section class="caja pt-aprob${aprobada ? ' pt-aprobada' : ''}"><div class="row"><span class="ver">v${Number(p.version.n)}</span><b>Versión actual</b><span class="muted" style="font-size:12.5px">${esc(fmtRel(p.version.fecha))}</span></div>
      <p class="nota-cli">${esc(estado)}</p>
      ${aprobada ? '' : `<div class="row" id="ptBotones"><button type="button" class="btn btn-ink" data-pt="aprobar">${ic('check')}Aprobar esta versión</button><button type="button" class="btn" data-pt="cambios">${ic('lapiz')}Pedir cambios</button></div>
      <div class="pt-cambios" id="ptCambios" hidden><textarea class="textarea" id="ptCambiosTxt" maxlength="4000" placeholder="Cuéntanos qué hay que cambiar: textos, colores, secciones…" aria-label="Cambios que necesitas"></textarea><div class="row" style="justify-content:flex-end"><button type="button" class="btn btn-sm" data-pt="cambios-no">Cancelar</button><button type="button" class="btn btn-sm btn-ink" data-pt="cambios-si">Enviar cambios</button></div></div>`}</section>`;
  }
  if (box._html !== html) { box._html = html; box.innerHTML = html; }
}
async function cargarMsgsPortal(silencioso) {
  const pid = PT.abierto; if (!pid) return;
  try {
    const r = await apiPortal('portalMensajes', { query: { proyecto: pid } });
    if (PT.abierto !== pid) return;
    PT.msgs = (r.mensajes || []).map(m => Object.assign(m, { fecha: aLocal(m.fecha) }));
    const c = PT.cliente || {};
    const html = PT.msgs.length ? PT.msgs.map(m => {
      const badge = m.tipo === 'aprobado' ? `<span class="pill" style="--c:var(--ok)">${ic('check')}Aprobada la v${Number(m.versionN) || '?'}</span>` : m.tipo === 'cambios' ? `<span class="pill" style="--c:var(--warn)">${ic('lapiz')}Cambios · v${Number(m.versionN) || '?'}</span>` : '';
      return `<div class="nota${m.mio ? ' mia' : ''}" style="--m:${m.mio ? 'var(--st-progreso)' : 'var(--st-revision)'}" data-k="pm-${esc(m.id)}"><div class="nota-h"><b>${esc(m.mio ? 'Tú' : m.autor)}</b><time>${esc(fmtRel(m.fecha))}</time>${badge}</div><p class="nota-t">${esc(m.texto)}</p></div>`;
    }).join('') : `<p class="empty-small" data-k="pm-0">¿Dudas o comentarios? Escríbenos aquí. El equipo de ${esc(c.empresa || 'VDN Value')} te responde en este mismo lugar.</p>`;
    const cont = $('#ptMsgs'), abajo = cont.scrollHeight - cont.scrollTop - cont.clientHeight < 60;
    morph(cont, html, { animar: !!silencioso, alEntrar: (el) => MOV.burbuja(el) });
    if (!silencioso || abajo) cont.scrollTop = cont.scrollHeight;
    const p = PT.proyectos.get(pid);
    if (p && p.sinLeer) { p.sinLeer = 0; apiPortal('portalLeidos', { datos: { proyectoId: pid } }).catch(() => null); }
  } catch (e) { if (!silencioso && e.estado !== 403) toast(mensajeError(e)); }
}
async function enviarPortal(tipo, texto) {
  const p = PT.proyectos.get(PT.abierto); if (!p) return false;
  try {
    await apiPortal('portalEnviar', { datos: { proyectoId: p.id, tipo, texto, versionId: p.version ? p.version.id : null } });
    const a = document.activeElement; if (a && $('#ptVer').contains(a)) a.blur();
    PT.v = null;
    await portalRefrescar();
    pintarPtVer(true);
    await cargarMsgsPortal();
    return true;
  } catch (e) { if (e.estado !== 403) toast(mensajeError(e)); return false; }
}
function enlazarPortal() {
  document.addEventListener('click', async (e) => {
    if (!S.portal) return;
    const t = e.target;
    const ab = t.closest('[data-pt-abrir]');
    if (ab) { portalAbrir(ab.dataset.ptAbrir); return; }
    const b = t.closest('[data-pt]');
    if (!b || b.disabled) return;
    const a = b.dataset.pt;
    if (a === 'aprobar') { b.disabled = true; const ok = await enviarPortal('aprobado', ''); if (b.isConnected) b.disabled = false; if (ok) toast('¡Gracias! Le avisamos al equipo que aprobaste esta versión.'); }
    if (a === 'cambios') { $('#ptBotones').hidden = true; $('#ptCambios').hidden = false; $('#ptCambiosTxt').focus(); }
    if (a === 'cambios-no') { $('#ptCambios').hidden = true; $('#ptBotones').hidden = false; }
    if (a === 'cambios-si') {
      const tx = $('#ptCambiosTxt').value.trim();
      if (!tx) { $('#ptCambiosTxt').focus(); toast('Cuéntanos qué hay que cambiar.'); return; }
      b.disabled = true;
      const ok = await enviarPortal('cambios', tx);
      if (b.isConnected) b.disabled = false;
      if (ok) toast('Listo. El equipo ya recibió los cambios que pediste.');
    }
  });
  document.addEventListener('keydown', (e) => {
    if (!S.portal) return;
    if ((e.key === 'Enter' || e.key === ' ') && e.target.matches && e.target.matches('[data-pt-abrir]')) { e.preventDefault(); portalAbrir(e.target.dataset.ptAbrir); }
    if (e.key === 'Enter' && (e.ctrlKey || e.metaKey) && e.target.id === 'ptTexto') { e.preventDefault(); $('#fPtMsg').requestSubmit(); }
  });
  $('#fPtMsg').addEventListener('submit', async (e) => {
    e.preventDefault();
    const ta = $('#ptTexto'), tx = ta.value.trim();
    if (!tx) { ta.focus(); return; }
    const b = $('#fPtMsg button[type="submit"]'); b.disabled = true;
    if (await enviarPortal('texto', tx)) ta.value = '';
    b.disabled = false;
  });
  $('#ptSalir').addEventListener('click', async () => {
    try { await api('portalSalir', { datos: {} }); } catch (e) { /* igual se cierra aquí */ }
    portalAviso('Saliste de tu portal', 'Para volver a entrar, usa el enlace que te envió el equipo.');
  });
}

/* =====================================================================
   Ventanas, usuario y eventos
   ===================================================================== */
function abrirModal(sel) {
  const m = $(sel), sh = m.querySelector('.sheet');
  clearTimeout(m._cierre); m._cerrando = false; m.style.pointerEvents = '';
  detener(m); if (sh) detener(sh);
  m.hidden = false; document.body.classList.add('con-modal');
  MOV.fundir(m, 0, 1, 0.2);
  if (sh) MOV.materializar(sh);
}
function cerrarModal(sel) {
  const m = $(sel);
  if (m.hidden || m._cerrando) return;
  const sh = m.querySelector('.sheet');
  const fin = () => {
    if (!m._cerrando) return;
    m._cerrando = false; m.hidden = true; m.style.pointerEvents = '';
    detener(m); if (sh) detener(sh);
    if ($$('.modal').every(x => x.hidden)) document.body.classList.remove('con-modal');
  };
  m._cerrando = true; m.style.pointerEvents = 'none';
  if (sh) MOV.desmaterializar(sh, null, true);
  MOV.fundir(m, 1, 0, 0.2, 0.02, fin);
  m._cierre = setTimeout(fin, 600);
}
/* Popovers (menú de cuenta, avisos de la vista previa): nacen desde su botón y se van por el mismo camino. */
function abrirPopover(m) {
  clearTimeout(m._cierre); m._cerrando = false; m.style.pointerEvents = '';
  detener(m); m.hidden = false;
  MOV.materializar(m);
}
function cerrarPopover(m) {
  if (!m || m.hidden || m._cerrando) return;
  m._cerrando = true; m.style.pointerEvents = 'none';
  const fin = () => { if (!m._cerrando) return; m._cerrando = false; m.hidden = true; m.style.pointerEvents = ''; detener(m); };
  MOV.desmaterializar(m, fin, true);
  m._cierre = setTimeout(fin, 500);
}
function loginVisible() { const l = $('#login'); return !l.hidden && !l._saliendo; }
function mostrarCapaLogin() {
  const l = $('#login'), era = l.hidden || l._saliendo;
  clearTimeout(l._cierre); l._saliendo = false; l.style.pointerEvents = '';
  detener(l); detener(l.querySelector('.login-card'));
  l.hidden = false; document.body.classList.add('con-login');
  if (era) { const c = l.querySelector('.login-card'); MOV.cardIn(c, 0.05, Array.from(c.children).filter(x => !x.hidden), 0.14, 0.05); }
}
function ocultarCapaLogin() {
  const l = $('#login');
  document.body.classList.remove('con-login');
  if (l.hidden || l._saliendo) return;
  l._saliendo = true; l.style.pointerEvents = 'none';
  const fin = () => { if (!l._saliendo) return; l._saliendo = false; l.hidden = true; l.style.pointerEvents = ''; detener(l); detener(l.querySelector('.login-card')); };
  animar(l.querySelector('.login-card'), { scale: 1, blur: 0 }, { scale: 0.97, blur: 8 }, { dur: 0.35, ease: 'inOut', mantener: true });
  MOV.fundir(l, 1, 0, 0.3, 0.05, fin);
  l._cierre = setTimeout(fin, 800);
  pintar();
}

/* =====================================================================
   Transiciones del tablero (carga inicial, vistas, abrir y cerrar proyecto)
   ===================================================================== */
function tableroVisible() { return C.seccion === 'proyectos' && !S.detalle && !loginVisible() && !$('#tablero').classList.contains('retirado'); }
const partesTablero = () => partesSeccion(C.seccion);
function entrarElemento(el, i = 0) {
  if (el.classList.contains('card')) { MOV.blurIn(el, i * CASCADA.items); const m = el.querySelector('.meter i'); if (m) MOV.relleno(m, 0.25 + i * CASCADA.items); }
  else if (el.tagName === 'TR') MOV.fila(el, i * CASCADA.filas);
  else if (el.classList.contains('col')) MOV.cardIn(el, i * CASCADA.tarjetas);
  else MOV.blurIn(el, i * CASCADA.items);
}
/* Kanban: columnas cada 65 ms, tarjetas cada 45 ms dentro de su columna; la barra se llena después. Lista: filas cada 40 ms. */
function entradaVista(cont, delay = 0) {
  const cols = $$('.col', cont);
  if (cols.length) {
    cols.forEach((col, i) => {
      const d = delay + i * CASCADA.tarjetas;
      MOV.cardIn(col, d, [col.querySelector('.col-h')], 0.08);
      $$('.col-b > *', col).forEach((card, j) => {
        const dc = d + 0.15 + j * CASCADA.items;
        if (j < 6) MOV.blurIn(card, dc); else MOV.fila(card, dc);
        const m = card.querySelector('.meter i');
        if (m) MOV.relleno(m, dc + 0.25);
      });
    });
    return;
  }
  const tw = $('.table-wrap', cont);
  if (tw) {
    MOV.blurIn(tw, delay);
    $$('tbody tr', tw).slice(0, 12).forEach((tr, i) => MOV.fila(tr, delay + 0.1 + i * CASCADA.filas));
    return;
  }
  Array.from(cont.children).forEach((x, i) => MOV.blurIn(x, delay + i * CASCADA.tarjetas));
}
/* Cambio de vista o de filtro de estado: lo viejo se difumina en su sitio mientras lo nuevo entra en cascada. */
function transicionVista(cont, html) {
  const r = cont.getBoundingClientRect(), capa = $('#capaFantasma');
  if (capa && !reducido() && r.height && r.bottom > 0 && r.top < innerHeight) {
    const g = document.createElement('div');
    g.className = 'fantasma';
    g.setAttribute('aria-hidden', 'true');
    g.innerHTML = cont.innerHTML;
    g.querySelectorAll('[data-k], [id]').forEach(x => { x.removeAttribute('data-k'); x.removeAttribute('id'); });
    Object.assign(g.style, { position: 'fixed', left: r.left + 'px', top: r.top + 'px', width: r.width + 'px', margin: '0', pointerEvents: 'none' });
    capa.appendChild(g);
    const sc = cont.querySelector('.board-scroll'), gsc = g.querySelector('.board-scroll');
    if (sc && gsc) gsc.scrollLeft = sc.scrollLeft;
    const partes = Array.from(g.querySelectorAll('.col, .table-wrap'));
    (partes.length ? partes : [g]).forEach((el, i) => MOV.salida(el, i * CASCADA.salida, null, true));
    setTimeout(() => g.remove(), 260 + partes.length * 35 + 120);
  }
  cont.innerHTML = html;
  entradaVista(cont, 0.2);
}
/* Carga inicial (~1,3 s, una vez): panel lateral gelatina → saludo → KPIs que cuentan → barra → tablero en cascada. */
function entradaInicial() {
  if (ANIM.listo || (S.cargando && !S.sinDb) || !tableroVisible()) return;
  ANIM.listo = true;
  ANIM.t0 = performance.now();
  const lat = $('#lateral');
  MOV.gelatina(lat, 0);
  $$('#lateral .sec > h2, #lateral .spark, #lateral .spark-dias, #lateral .week-row, #lateral .plist > li').forEach((el, i) => MOV.blurInSm(el, 0.1 + Math.min(i, 16) * CASCADA.nav));
  const linea = $('#lateral .spark .linea'); if (linea) MOV.dibujo(linea, 0.3);
  $$('#lateral .week-row .bar i').forEach((b, i) => MOV.relleno(b, 0.45 + i * CASCADA.nav));
  const tot = $('#lateral .tot[data-num]'); if (tot) contar(tot, +tot.dataset.num, { desde: 0, delay: 0.3 });
  MOV.cardIn($('#hero'), 0.12, [$('#heroT'), $('#heroS'), $('#hero .hero-acc')], 0.18, CASCADA.interior);
  MOV.riseIn($('#hero .hero-art'), 0.45);
  const brillos = $('#hero .ha-brillos'); if (brillos) MOV.growIn(brillos, 0.97);
  const chip = $('#heroChip'); if (chip && !chip.hidden) MOV.blurInSm(chip, 0.32);
  $$('#estados .kpi').forEach((k, i) => {
    const d = 0.265 + i * CASCADA.tarjetas;
    MOV.cardIn(k, d, ['.kpi-ic', '.kpi-l', '.kpi-n', '.kpi-d'].map(x => k.querySelector(x)).filter(Boolean), 0.13, CASCADA.interior);
    const n = k.querySelector('.kpi-n'); if (n) contar(n, +n.dataset.num, { desde: 0, delay: 0.35 + i * CASCADA.tarjetas });
    const aro = k.querySelector('.kpi-ring .valor'); if (aro && +aro.dataset.pct) MOV.aro(aro, +aro.dataset.pct, d + 0.13 + 4 * CASCADA.interior);
  });
  MOV.blurIn($('#principal .toolbar'), 0.46);
  moverIndicador($('#segVista'), $('#segVista [aria-pressed="true"]'), false);
  entradaVista($('#vistaProyectos'), 0.53);
}
function retirarTablero() {
  clearTimeout(ANIM.retiro);
  const partes = partesTablero();
  partes.forEach((el, i) => MOV.salida(el, i * CASCADA.salida, null, true));
  const main = mainDe(C.seccion);
  ANIM.retiro = setTimeout(() => { main.classList.add('retirado'); partes.forEach(detener); }, 450);
}
function volverTablero() {
  clearTimeout(ANIM.retiro);
  const tab = mainDe(C.seccion);
  const estaba = tab.classList.contains('retirado') || partesTablero().some(el => { const m = vivas.get(el); return m && Object.keys(m).length; });
  tab.classList.remove('retirado');
  if (!(C.seccion === 'proyectos' ? ANIM.listo : C.entro[C.seccion]) || !estaba) return;
  partesTablero().forEach((el, i) => MOV.vuelta(el, 0.12 + i * CASCADA.tarjetas));
}
/* Abrir proyecto: el tablero se difumina en orden de lectura y el proyecto se materializa encima (se solapan). */
function animarAbrirDetalle(desdeTablero) {
  const det = $('#detalle');
  MOV.fundir(det, 0, 1, 0.25);
  MOV.titulo($('#dNombre'), 0.05);
  cascada($$('#detalle .d-head > :not(#dNombre)').filter(x => !x.hidden && x.offsetParent !== null), MOV.blurInSm, 0.08, 0.04);
  MOV.cardIn($('#detalle .stage'), 0.2, [$('#detalle .v-bar')], 0.1);
  const desk = $('#detalle .desk');
  if (desk && desk.offsetParent !== null) {
    const panel = $('#tp-' + S.tab);
    MOV.cardIn(desk, 0.27, [$('#detalle .tabs')].concat(panel ? Array.from(panel.children).filter(x => !x.hidden) : []), 0.12, CASCADA.items);
  }
  requestAnimationFrame(() => { moverIndicador($('#detalle .tabs'), $('#detalle .tab[aria-selected="true"]'), false); moverIndicador($('#vDisp'), $('#vDisp [aria-pressed="true"]'), false); });
  if (desdeTablero) retirarTablero();
}
function animarCerrarDetalle(fin) {
  const det = $('#detalle');
  if (det.hidden) { fin(); return; }
  const partes = [$('#detalle .d-head'), $('#detalle .stage'), $('#detalle .desk')].filter(x => x && x.offsetParent !== null);
  const token = ANIM.cierre = {};
  const cerrar = () => {
    if (ANIM.cierre !== token) return;
    ANIM.cierre = null;
    fin();
    det.style.pointerEvents = '';
    partes.forEach(detener); detener(det);
  };
  det.style.pointerEvents = 'none';
  partes.forEach((el, i) => MOV.salida(el, i * CASCADA.salida, null, true));
  MOV.fundir(det, 1, 0, 0.25, 0.1, cerrar);
  setTimeout(cerrar, 900);
}
function cancelarCierreDetalle() {
  if (!ANIM.cierre) return;
  ANIM.cierre = null;
  const det = $('#detalle');
  det.style.pointerEvents = '';
  detener(det);
  [$('#detalle .d-head'), $('#detalle .stage'), $('#detalle .desk')].forEach(detener);
}
/* =====================================================================
   Inicio de sesión. El servidor guarda las contraseñas cifradas
   (password_hash de PHP) y la sesión viaja en una cookie HttpOnly.
   ===================================================================== */
function normUsuario(t) { return String(t || '').trim().toLowerCase().normalize('NFD').replace(/[̀-ͯ]/g, ''); }
function mostrarLogin(msg) {
  if (S.sinDb) return;
  $$('.modal').forEach(m => { m.hidden = true; }); document.body.classList.remove('con-modal');
  cerrarMenu();
  mostrarCapaLogin();
  $('#lError').textContent = msg || '';
  const u = $('#lUsuario');
  if (!u.value) u.value = lsGet('vitrina.usuario', '');
  setTimeout(() => (normUsuario(u.value) ? $('#lClave') : u).focus(), 30);
}
function ocultarLogin() { ocultarCapaLogin(); }
function olvidarSesion() {
  S.yo = null; S.esAdmin = false; S.puedeSubir = false; S.puedeBorrar = false; S.v = null; S.yoCorreo = '';
  clearTimeout(sondeo);
  if (S.detalle) cerrarDetalle();
  crmOlvidar();
}
function sesionTerminada(msg) {
  if (S.portal) { portalVencido(); return; }
  if (!S.yo) return;
  olvidarSesion();
  mostrarLogin(msg || 'Tu sesión terminó. Vuelve a entrar.');
  pintar();
}
async function cerrarSesion() {
  try { await api('salir', { datos: {} }); } catch (e) { /* la sesión se cierra aquí de todos modos */ }
  olvidarSesion();
  mostrarLogin('');
  pintar();
}
async function entrar(e) {
  e.preventDefault();
  const err = $('#lError'), btn = $('#lEntrar');
  const u = normUsuario($('#lUsuario').value), clave = $('#lClave').value;
  if (!u || !clave) { err.textContent = 'Escribe tu usuario y tu contraseña.'; return; }
  btn.disabled = true; btn.textContent = 'Verificando…'; err.textContent = '';
  try {
    const r = await api('entrar', { datos: { usuario: u, clave } });
    $('#lClave').value = '';
    entrarComo(r.usuario);
  } catch (x) {
    err.textContent = x.message || 'No se pudo entrar.';
    $('#lClave').select();
  } finally {
    btn.disabled = false; btn.textContent = 'Entrar';
  }
}
function cerrarMenu() { const m = $('#menuYo'); if (m) cerrarPopover(m); const b = $('#btnYo'); if (b) b.setAttribute('aria-expanded', 'false'); }
function alternarMenu() {
  const m = $('#menuYo');
  if (!m.hidden && !m._cerrando) return cerrarMenu();
  if (!S.yo) return mostrarLogin();
  $('#menuWho').innerHTML = `${av(S.yo)}<span><b>${esc(nombre(S.yo))}</b><br><span class="muted" style="font-size:12px">Usuario: ${esc(S.yo)}${S.esAdmin ? ' · administrador' : ''}</span></span>`;
  $('#menuAccesos').hidden = !S.esAdmin;
  $('#menuCorreo').hidden = !S.esAdmin;
  const r = $('#btnYo').getBoundingClientRect();
  m.style.top = Math.round(r.bottom + 6) + 'px';
  m.style.right = Math.max(8, Math.round(document.documentElement.clientWidth - r.right)) + 'px';
  abrirPopover(m); $('#btnYo').setAttribute('aria-expanded', 'true');
  m.querySelector('button').focus();
}
function abrirClave() {
  cerrarMenu();
  $('#fClave').reset(); $('#cUsuario').value = S.yo || ''; $('#cError').textContent = '';
  abrirModal('#mClave');
  setTimeout(() => $('#cActual').focus(), 30);
}
async function cambiarClave(e) {
  e.preventDefault();
  const err = $('#cError'), btn = $('#cGuardar');
  const actual = $('#cActual').value, nueva = $('#cNueva').value, repite = $('#cRepite').value;
  err.textContent = '';
  if (!actual) { err.textContent = 'Escribe tu contraseña actual.'; return; }
  if (nueva.length < 8) { err.textContent = 'La contraseña nueva debe tener al menos 8 caracteres.'; return; }
  if (nueva.length > 72) { err.textContent = 'La contraseña nueva puede tener máximo 72 caracteres.'; return; }
  if (nueva !== repite) { err.textContent = 'Las dos contraseñas nuevas no coinciden.'; return; }
  btn.disabled = true; btn.textContent = 'Guardando…';
  try {
    await api('cambiarClave', { datos: { actual, nueva } });
    cerrarModal('#mClave');
    toast('Tu contraseña cambió. Se cerró tu sesión en los otros navegadores.');
    refrescar();
  } catch (x) {
    if (x.estado !== 401) err.textContent = x.message;
  } finally {
    btn.disabled = false; btn.textContent = 'Guardar contraseña';
  }
}
function abrirAccesos() { cerrarMenu(); $('#accNueva').hidden = true; pintarAccesos(); abrirModal('#mAccesos'); }
function pintarAccesos() {
  $('#accLista').innerHTML = MIEMBROS.map(m => {
    const a = S.usuarios.get(m.id);
    const desde = !a ? 'sin acceso' : (a.actualizado ? 'contraseña del ' + fmtFecha(a.actualizado) : 'con contraseña');
    return `<li>${av(m.id)}<span><b>${esc(m.nombre)}</b>${a && a.esAdmin ? ' <span class="muted" style="font-size:12px">· administrador</span>' : ''}<br><span class="sub">Usuario: ${esc(m.id)} · ${esc(desde)}</span></span><button type="button" class="btn btn-sm" data-restablecer="${m.id}"${a ? '' : ' disabled'}>Restablecer</button></li>`;
  }).join('');
}
async function restablecer(u, boton) {
  if (!MI[u]) return;
  if (boton.dataset.seguro !== '1') { boton.dataset.seguro = '1'; boton.textContent = '¿Seguro?'; boton.classList.add('btn-danger'); return; }
  boton.disabled = true; boton.textContent = 'Creando…';
  let r;
  try { r = await api('restablecerClave', { datos: { usuario: u } }); } catch (x) {
    if (x.estado !== 401) toast(x.message);
    pintarAccesos();
    return;
  }
  refrescar();
  pintarAccesos();
  const box = $('#accNueva'); box.hidden = false;
  box.innerHTML = `<p style="margin:0 0 8px;font-size:13px"><b>Nueva contraseña de ${esc(nombre(u))}</b> (usuario <code>${esc(u)}</code>). No se vuelve a mostrar. Su sesión se cerró en todos los navegadores.</p><div class="secret"><span class="v">${esc(r.clave)}</span><button type="button" class="btn btn-sm" data-copiar="${esc(r.clave)}">${ic('copy')}Copiar</button></div>`;
}
function copiar(texto, el) {
  const ok = () => toast('Copiado.');
  const seleccionar = () => { const v = el && el.closest('.secret') && el.closest('.secret').querySelector('.v'); if (v) { const r = document.createRange(); r.selectNodeContents(v); const sel = getSelection(); sel.removeAllRanges(); sel.addRange(r); } toast('Selecciona el texto y cópialo con Ctrl + C.'); };
  try { navigator.clipboard.writeText(texto).then(ok, seleccionar); } catch (e) { seleccionar(); }
}

function enlazar() {
  $$('[data-ic]').forEach(el => { el.outerHTML = ic(el.dataset.ic); });
  if (vigiaIndicadores) ['#segVista', '#detalle .tabs'].forEach(x => vigiaIndicadores.observe($(x)));
  $('#marca').addEventListener('click', (e) => { e.preventDefault(); if (S.portal) { if (PT.abierto) portalCerrar(); return; } if (S.detalle) cerrarDetalle(); });
  $('#btnYo').addEventListener('click', (e) => { e.stopPropagation(); alternarMenu(); });
  $('#fLogin').addEventListener('submit', entrar);
  $('#fClave').addEventListener('submit', cambiarClave);
  $('#lVer').addEventListener('click', () => { const i = $('#lClave'), ver = i.type === 'password'; i.type = ver ? 'text' : 'password'; const b = $('#lVer'); b.innerHTML = ic(ver ? 'eyeOff' : 'eye'); b.title = ver ? 'Ocultar la contraseña' : 'Mostrar la contraseña'; b.setAttribute('aria-label', b.title); i.focus(); });
  $('#btnSubir').addEventListener('click', () => Sub.abrir('nuevo'));
  $('#buscar').addEventListener('input', (e) => { S.filtro.q = e.target.value; pintar(); });

  document.addEventListener('click', (e) => {
    const t = e.target;
    if (!$('#menuYo').hidden && !t.closest('#menuYo')) cerrarMenu();
    if (crmClick(e, t) || versionesClick(e, t)) return;
    const acc = t.closest('[data-accion]');
    if (acc) {
      const a = acc.dataset.accion;
      if (a === 'clave') return abrirClave();
      if (a === 'accesos') return abrirAccesos();
      if (a === 'salir') return cerrarSesion();
      if (a === 'subir') return Sub.abrir('nuevo');
      if (a === 'ejemplo') return abrirEjemplo();
      if (a === 'detener') return detenerCrono();
      if (a === 'iniciar') return S.detalle && iniciarCrono(S.detalle);
      if (a === 'subir-version') return S.detalle && S.detalle !== '__ejemplo' && Sub.abrir('version', S.detalle);
      if (a === 'borrar-pedir') { const bz = $('#fBorrar'); bz.dataset.confirmando = '1'; bz.innerHTML = `<p><b>¿Eliminar «${esc((S.proyectos.get(S.detalle) || {}).nombre)}»?</b> Se borran sus versiones, archivos, notas y horas. No se puede deshacer.</p><div class="row"><button type="button" class="btn btn-sm" data-accion="borrar-no">Cancelar</button><button type="button" class="btn btn-sm btn-danger btn-ink" data-accion="borrar-si">Sí, eliminar</button></div>`; return; }
      if (a === 'borrar-no') { delete $('#fBorrar').dataset.confirmando; return pintarDetalles(); }
      if (a === 'borrar-si') { delete $('#fBorrar').dataset.confirmando; return borrarProyecto(S.detalle); }
    }
    const rs = t.closest('[data-restablecer]');
    if (rs) return restablecer(rs.dataset.restablecer, rs);
    const cpy = t.closest('[data-copiar]');
    if (cpy) return copiar(cpy.dataset.copiar, cpy);
    const fe = t.closest('[data-filtro-estado]');
    if (fe) { S.filtro.estado = S.filtro.estado === fe.dataset.filtroEstado ? null : fe.dataset.filtroEstado; return pintar(); }
    const fq = t.closest('[data-filtro-quien]');
    if (fq) { S.filtro.quien = S.filtro.quien === fq.dataset.filtroQuien ? null : fq.dataset.filtroQuien; return pintar(); }
    const vb = t.closest('[data-vista]');
    if (vb) {
      const cambia = S.vista !== vb.dataset.vista;
      if (cambia) {
        /* La píldora responde en el mismo clic; el contenido cambia en el siguiente cuadro. */
        const viejo = $('#segVista [aria-pressed="true"]');
        if (viejo) viejo.setAttribute('aria-pressed', 'false');
        vb.setAttribute('aria-pressed', 'true');
        moverIndicador($('#segVista'), vb, ANIM.listo);
        MOV.cruce(vb); if (viejo) MOV.cruce(viejo);
      }
      S.vista = vb.dataset.vista; lsSet('vitrina.vista', S.vista);
      /* La píldora arranca en este cuadro; el cambio de contenido, más pesado, entra en el siguiente. */
      if (cambia && ANIM.listo && !reducido()) { requestAnimationFrame(() => pintar()); return; }
      return pintar();
    }
    if (t.closest('select, input, label.check')) return;
    const ab = t.closest('[data-abrir]');
    if (ab) return irAProyecto(ab.dataset.abrir);
    const vv = t.closest('[data-ver-version]');
    if (vv) { const p = S.proyectos.get(S.detalle); if (p) { verVersion(p, vv.dataset.verVersion); pintarHistorial(); } return; }
    const cp = t.closest('[data-ctx-pagina]');
    if (cp) {
      const p = S.proyectos.get(S.detalle); const pag = cp.dataset.ctxPagina, vid = cp.dataset.ctxVersion;
      if (p && vid && vid !== V.verId && S.detVersiones.some(v => v.id === vid)) verVersion(p, vid, pag);
      else if (V.files && V.files.has(pag)) V.ir(pag);
      return;
    }
    const ap = t.closest('[data-abrir-pagina]');
    if (ap) { V.ir(ap.dataset.abrirPagina); return; }
    const bn = t.closest('[data-borrar-nota]');
    if (bn) { const id = bn.dataset.borrarNota; S.notas = S.notas.filter(n => n.id !== id); pintar(); return guardar(() => api('borrarNota', { datos: { id } })); }
    const bt = t.closest('[data-borrar-tiempo]');
    if (bt) { const id = bt.dataset.borrarTiempo; S.tiempos = S.tiempos.filter(x => x.id !== id); pintar(); return guardar(() => api('borrarTiempo', { datos: { id } })); }
    const tb = t.closest('#detalle .tab');
    if (tb) return selTab(tb.dataset.tab);
    if (t.closest('[data-cerrar]')) { const m = t.closest('.modal'); if (m && m.id === 'mSubir') Sub.cerrar(); else if (m) cerrarModal('#' + m.id); }
  });
  document.addEventListener('keydown', (e) => {
    if (e.key === 'Escape') {
      if (!$('#menuYo').hidden) { cerrarMenu(); return $('#btnYo').focus(); }
      if (!$('#mSubir').hidden) return Sub.cerrar();
      if (!$('#mClave').hidden) return cerrarModal('#mClave');
      if (!$('#mAccesos').hidden) return cerrarModal('#mAccesos');
      if (crmEscape()) return;
      if (!$('#vPop').hidden && !$('#vPop')._cerrando) { cerrarPopover($('#vPop')); return; }
      if ($('#detalle').classList.contains('expand')) { $('#detalle').classList.remove('expand'); V.pintarBarra(); return requestAnimationFrame(() => V.ajustar()); }
    }
    if ((e.key === 'Enter' || e.key === ' ') && e.target.matches && e.target.matches('.card[data-abrir]')) { e.preventDefault(); irAProyecto(e.target.dataset.abrir); }
    if (e.key === '/' && !e.ctrlKey && !e.metaKey && !e.altKey && !(e.target.closest && e.target.closest('input, textarea, select, [contenteditable]')) && tableroVisible() && $$('.modal').every(m => m.hidden)) { e.preventDefault(); $('#buscar').focus(); }
  });
  document.addEventListener('change', (e) => {
    const t = e.target;
    if (crmChange(e, t)) return;
    if (t.matches('[data-estado-de]')) return cambiarEstado(t.dataset.estadoDe, t.value);
    if (t.matches('[data-resolver]')) {
      const id = t.dataset.resolver, n = S.notas.find(x => x.id === id);
      if (n) { Object.assign(n, t.checked ? { resuelta: true, resueltaPor: S.yo, resueltaEn: Date.now() } : { resuelta: false, resueltaPor: null, resueltaEn: null }); pintar(); }
      return guardar(() => api('resolverNota', { datos: { id, resuelta: t.checked } }));
    }
  });

  /* Arrastrar tarjetas entre columnas */
  const vista = $('#vistaProyectos');
  vista.addEventListener('dragstart', (e) => { const c = e.target.closest('.card'); if (!c) return; e.dataTransfer.setData('text/plain', c.dataset.abrir); e.dataTransfer.effectAllowed = 'move'; c.classList.add('dragging'); });
  vista.addEventListener('dragend', (e) => { const c = e.target.closest('.card'); if (c) c.classList.remove('dragging'); $$('.col-b.over').forEach(x => x.classList.remove('over')); });
  vista.addEventListener('dragover', (e) => { const z = e.target.closest('[data-soltar]'); if (!z) return; e.preventDefault(); e.dataTransfer.dropEffect = 'move'; $$('.col-b.over').forEach(x => { if (x !== z) x.classList.remove('over'); }); z.classList.add('over'); });
  vista.addEventListener('dragleave', (e) => { const z = e.target.closest('[data-soltar]'); if (z && !z.contains(e.relatedTarget)) z.classList.remove('over'); });
  vista.addEventListener('drop', (e) => { const z = e.target.closest('[data-soltar]'); if (!z) return; e.preventDefault(); z.classList.remove('over'); const id = e.dataTransfer.getData('text/plain'); if (id) cambiarEstado(id, z.dataset.soltar); });

  /* Detalle */
  $('#dVolver').addEventListener('click', () => (S.portal ? portalCerrar() : cerrarDetalle()));
  $('#dEstado').addEventListener('change', (e) => cambiarEstado(S.detalle, e.target.value));
  $('#dEncargado').addEventListener('change', (e) => cambiarEncargado(S.detalle, e.target.value));
  $('#dNombre').addEventListener('keydown', (e) => { if (e.key === 'Enter') e.target.blur(); });
  $('#dNombre').addEventListener('change', (e) => { const v = e.target.value.trim(); const p = S.proyectos.get(S.detalle); if (p && v && v !== p.nombre) cambiarCampo(S.detalle, { nombre: v.slice(0, 120) }); else if (p) e.target.value = p.nombre; });
  $('#nGuardar').addEventListener('click', agregarNota);
  $('#nTexto').addEventListener('keydown', (e) => { if (e.key === 'Enter' && (e.ctrlKey || e.metaKey)) { e.preventDefault(); agregarNota(); } });
  $('#nVerResueltas').addEventListener('change', (e) => { S.verResueltas = e.target.checked; pintarNotas(); });
  $('#tQuien').addEventListener('change', (e) => { e.target.dataset.tocado = '1'; });
  $('#tForm').addEventListener('submit', async (e) => {
    e.preventDefault();
    const h = parseFloat(String($('#tHoras').value).replace(',', '.'));
    if (!(h > 0 && h <= 24)) { $('#tHoras').focus(); toast('Escribe las horas trabajadas, entre 0,25 y 24.'); return; }
    const quien = $('#tQuien').value, fecha = $('#tFecha').value || hoyISO();
    const datos = { proyectoId: S.detalle, miembro: MI[quien] ? quien : S.yo, minutos: Math.round(h * 60), fecha, nota: $('#tNota').value.trim().slice(0, 140) };
    const r = await guardar(() => api('crearTiempo', { datos }));
    if (!r) return;
    $('#tHoras').value = ''; $('#tNota').value = '';
    if (r.id && !S.tiempos.some(x => x.id === r.id)) { S.tiempos.push(Object.assign({ id: r.id, origen: 'manual', creado: Date.now(), por: S.yo }, datos)); pintar(); }
  });
  const guardarDesc = () => { const p = S.proyectos.get(S.detalle); const v = $('#fDesc').value.trim().slice(0, 2000); if (p && v !== (p.descripcion || '')) cambiarCampo(S.detalle, { descripcion: v }); };
  $('#fDesc').addEventListener('change', guardarDesc);
  $('#fPrio').addEventListener('change', (e) => cambiarCampo(S.detalle, { prioridad: e.target.value }));
  $('#fEntrega').addEventListener('change', (e) => cambiarCampo(S.detalle, { entrega: e.target.value || null }));
  $('#fHoras').addEventListener('change', (e) => { const h = parseFloat(String(e.target.value).replace(',', '.')); cambiarCampo(S.detalle, { horasEstimadas: isFinite(h) && h > 0 ? h : null }); });
  $('#fInicio').addEventListener('change', (e) => { cambiarCampo(S.detalle, { paginaInicio: e.target.value || null }); if (V.files && V.files.has(e.target.value)) V.ir(e.target.value); });
  $('#vVersion').addEventListener('change', (e) => { const p = S.proyectos.get(S.detalle); if (p) verVersion(p, e.target.value); });
  $('#hSubir').addEventListener('click', () => Sub.abrir('version', S.detalle));

  /* Subida */
  const drop = $('#sDrop'), input = $('#sArchivo');
  input.addEventListener('change', () => Sub.elegir(input.files && input.files[0]));
  drop.addEventListener('dragover', (e) => { e.preventDefault(); drop.classList.add('over'); });
  drop.addEventListener('dragleave', () => drop.classList.remove('over'));
  drop.addEventListener('drop', (e) => { e.preventDefault(); drop.classList.remove('over'); Sub.elegir(e.dataTransfer.files && e.dataTransfer.files[0]); });
  $('#sEnviar').addEventListener('click', () => Sub.enviar());
  $('#mSubir').addEventListener('click', (e) => { if (e.target === $('#mSubir')) Sub.cerrar(); });
  window.addEventListener('dragover', (e) => { if (e.dataTransfer && [...e.dataTransfer.types].includes('Files')) e.preventDefault(); });
  window.addEventListener('drop', (e) => {
    if (!e.dataTransfer || !e.dataTransfer.files || !e.dataTransfer.files.length || e.target.closest('#sDrop')) return;
    e.preventDefault();
    const f = e.dataTransfer.files[0];
    if (!/\.zip$/i.test(f.name)) return;
    if (S.detalle && S.detalle !== '__ejemplo') Sub.abrir('version', S.detalle); else Sub.abrir('nuevo');
    if (!$('#mSubir').hidden) Sub.elegir(f);
  });

  window.addEventListener('hashchange', aplicarRuta);
  setInterval(() => { const ahora = Date.now(); $$('[data-desde]').forEach(el => { el.textContent = fmtReloj(ahora - Number(el.dataset.desde)); }); }, 1000);
  setInterval(() => { if (!document.hidden) pintar(); }, 60000);
  document.addEventListener('visibilitychange', () => { if (!document.hidden && S.yo) { refrescar(); programarSondeo(); } });
  $('#fCli').addEventListener('change', (e) => { const v = e.target.value || null; const p = S.proyectos.get(S.detalle); if (p && (p.clienteId || null) !== v) cambiarCampo(S.detalle, { clienteId: v }, { tipo: 'cliente', a: v || '' }); });
  crmEnlazar();
}

V.init();
enlazar();
enlazarPortal();
Object.values(MODULOS).forEach((m) => { if (m.init) m.init(); });
if (window.VT_TAREAS) VT_TAREAS.init();
if (TOKEN_PORTAL) prepararPortal(); else crmRuta(location.hash.slice(1));
pintar();
conectar().catch((e) => { console.error(e); modoSinDatos(mensajeError(e)); });
