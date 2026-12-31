<!DOCTYPE html>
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
<style>
:root { color-scheme: light; padding-top: env(safe-area-inset-top, 0px); padding-bottom: env(safe-area-inset-bottom, 0px); }
body { margin: 0; font: 14px/1.45 system-ui, -apple-system, "Segoe UI", Roboto, sans-serif; }
img { max-width: 100%; }
[hidden] { display: none !important; }
/* Layout: un lienzo con paneles flotantes (clay + glass). Cabecera de vidrio, ventana principal con saludo, estados y tablero; panel lateral del equipo. Al abrir un proyecto, un escenario (vista previa en vivo) junto a un escritorio (notas, tiempo, detalles). */
:root {
  --bg: #E8EBF0;
  --window: #F6F7F9;
  --surface: #FFFFFF;
  --surface-2: #F1F3F6;
  --sunken: #E5E8ED;
  --line: #DEE2E8;
  --line-2: #C9D0D9;
  --fg: #12151A;
  --fg-2: #39404B;
  --muted: #646E7C;
  --ink: #12151A;
  --on-ink: #FFFFFF;
  --focus: #3B66F5;
  --link: #2950D6;
  --danger: #C23030;
  --warn: #A85F00;
  --ok: #18834F;
  --st-pendiente: #7D8796;
  --st-progreso: #2F72E4;
  --st-revision: #8A55D3;
  --st-ajustes: #D46A0C;
  --st-terminado: #1D9460;
  --m1: #D9480F; --m2: #0B7C8C; --m3: #6741D9; --m4: #2B8A3E; --m5: #C2255C;
  --stage: #DCE0E7;
  --stage-dot: #C4CAD5;
  --bezel: #1A1D23;
  --glass: rgb(255 255 255 / .66);
  --glass-line: rgb(255 255 255 / .72);
  --hl: inset 0 1px 0 rgb(255 255 255 / .8);
  --clay: inset 0 -3px 6px rgb(0 0 0 / .16), inset 0 2px 3px rgb(255 255 255 / .5);
  --nav-hover: rgb(18 21 26 / .055);
  --row-hover: rgb(18 21 26 / .035);
  --track: var(--sunken);
  --shadow: 0 1px 2px rgb(18 21 26 / .06), 0 8px 20px -14px rgb(18 21 26 / .3);
  --shadow-panel: 0 28px 60px -34px rgb(18 21 26 / .34), 0 2px 8px -4px rgb(18 21 26 / .07);
  --shadow-lg: 0 30px 70px -24px rgb(18 21 26 / .4), 0 4px 14px -6px rgb(18 21 26 / .12);
  --font-ui: "Instrument Sans", system-ui, -apple-system, "Segoe UI", Roboto, sans-serif;
  --font-display: "Schibsted Grotesk", "Instrument Sans", system-ui, -apple-system, sans-serif;
  --font-mono: "JetBrains Mono", ui-monospace, SFMono-Regular, Menlo, Consolas, monospace;
  --r-panel: 30px; --r-card: 22px; --r-tile: 18px; --r-icon: 13px; --r-sm: 12px; --r: 16px; --r-lg: 22px;
  --ease-out: cubic-bezier(.22, 1, .36, 1);
  --ease-expo: cubic-bezier(.16, 1, .3, 1);
  --ease-inout: cubic-bezier(.65, 0, .35, 1);
  --resorte-hover: cubic-bezier(.34, 1.45, .64, 1);
  --dur-hover: 480ms;
  --logo-filter: none;
}
@media (prefers-color-scheme: dark) {
  :root:not([data-theme="light"]) {
    --bg: #0A0C10; --window: #111419; --surface: #181C23; --surface-2: #1D222A; --sunken: #242A34; --line: #262C36; --line-2: #353C48;
    --fg: #E8EAEE; --fg-2: #C3C8D1; --muted: #8E97A5; --ink: #E8EAEE; --on-ink: #0D0F13;
    --focus: #6E8DFF; --link: #8EA8FF; --danger: #EF6B6B; --warn: #E3A33B; --ok: #43C08A;
    --st-pendiente: #8E98A7; --st-progreso: #5B93F0; --st-revision: #A880E6; --st-ajustes: #EE9440; --st-terminado: #3DB881;
    --m1: #F0753E; --m2: #2CB1C2; --m3: #9277F0; --m4: #55B86A; --m5: #E85C8E;
    --stage: #07090C; --stage-dot: #1B1F27; --bezel: #2A2E36;
    --glass: rgb(22 26 33 / .62); --glass-line: rgb(255 255 255 / .07);
    --hl: inset 0 1px 0 rgb(255 255 255 / .06);
    --clay: inset 0 -3px 6px rgb(0 0 0 / .32), inset 0 2px 3px rgb(255 255 255 / .2);
    --nav-hover: rgb(255 255 255 / .06); --row-hover: rgb(255 255 255 / .035);
    --shadow: 0 1px 2px rgb(0 0 0 / .4), 0 10px 24px -14px rgb(0 0 0 / .7);
    --shadow-panel: 0 30px 70px -34px rgb(0 0 0 / .85), 0 2px 10px -4px rgb(0 0 0 / .5);
    --shadow-lg: 0 30px 80px -24px rgb(0 0 0 / .9), 0 4px 16px -6px rgb(0 0 0 / .6);
    --logo-filter: invert(1);
    color-scheme: dark;
  }
}
:root[data-theme="dark"] {
  --bg: #0A0C10; --window: #111419; --surface: #181C23; --surface-2: #1D222A; --sunken: #242A34; --line: #262C36; --line-2: #353C48;
  --fg: #E8EAEE; --fg-2: #C3C8D1; --muted: #8E97A5; --ink: #E8EAEE; --on-ink: #0D0F13;
  --focus: #6E8DFF; --link: #8EA8FF; --danger: #EF6B6B; --warn: #E3A33B; --ok: #43C08A;
  --st-pendiente: #8E98A7; --st-progreso: #5B93F0; --st-revision: #A880E6; --st-ajustes: #EE9440; --st-terminado: #3DB881;
  --m1: #F0753E; --m2: #2CB1C2; --m3: #9277F0; --m4: #55B86A; --m5: #E85C8E;
  --stage: #07090C; --stage-dot: #1B1F27; --bezel: #2A2E36;
  --glass: rgb(22 26 33 / .62); --glass-line: rgb(255 255 255 / .07);
  --hl: inset 0 1px 0 rgb(255 255 255 / .06);
  --clay: inset 0 -3px 6px rgb(0 0 0 / .32), inset 0 2px 3px rgb(255 255 255 / .2);
  --nav-hover: rgb(255 255 255 / .06); --row-hover: rgb(255 255 255 / .035);
  --shadow: 0 1px 2px rgb(0 0 0 / .4), 0 10px 24px -14px rgb(0 0 0 / .7);
  --shadow-panel: 0 30px 70px -34px rgb(0 0 0 / .85), 0 2px 10px -4px rgb(0 0 0 / .5);
  --shadow-lg: 0 30px 80px -24px rgb(0 0 0 / .9), 0 4px 16px -6px rgb(0 0 0 / .6);
  --logo-filter: invert(1);
  color-scheme: dark;
}

* { box-sizing: border-box; }
html { -webkit-text-size-adjust: 100%; }
body { background: var(--bg); color: var(--fg); font: 14px/1.45 var(--font-ui); -webkit-font-smoothing: antialiased; -webkit-tap-highlight-color: transparent; }
body.con-detalle, body.con-modal { overflow: hidden; }
body::before { content: ""; position: fixed; inset: 0 0 auto; height: env(safe-area-inset-top, 0px); z-index: 25; background: var(--bg); }
button, input, select, textarea { font: inherit; color: inherit; }
button { cursor: pointer; touch-action: manipulation; }
:focus-visible { outline: 2px solid var(--focus); outline-offset: 2px; }
h1, h2, h3, h4 { text-wrap: balance; }
.muted { color: var(--muted); }
.mono { font-family: var(--font-mono); }
code { font: 500 12px var(--font-mono); background: var(--sunken); border-radius: 6px; padding: 1px 6px; }
.ic { width: 16px; height: 16px; flex: none; fill: none; stroke: currentColor; stroke-width: 1.8; stroke-linecap: round; stroke-linejoin: round; }
.ic .f { fill: currentColor; stroke: none; }
.num { font-variant-numeric: tabular-nums; }

/* ---------- Botones y campos (píldoras) ---------- */
.btn { display: inline-flex; align-items: center; justify-content: center; gap: 7px; height: 38px; padding: 0 16px; border-radius: 999px; border: 1px solid var(--line-2); background: var(--surface); color: var(--fg); font-weight: 600; font-size: 13.5px; letter-spacing: -.005em; white-space: nowrap; text-decoration: none; box-shadow: var(--hl), 0 1px 2px rgb(18 21 26 / .06); transition: transform .18s var(--ease-out), background-color .15s, box-shadow .2s, border-color .15s, filter .15s; }
.btn:active { transform: scale(.97); transition-duration: 80ms; }
.btn-ink { background: var(--ink); color: var(--on-ink); border-color: transparent; box-shadow: inset 0 1px 0 rgb(255 255 255 / .2), 0 10px 22px -12px rgb(18 21 26 / .6); }
.btn-ghost { border-color: transparent; background: transparent; box-shadow: none; }
.btn-danger { color: var(--danger); border-color: color-mix(in srgb, var(--danger) 40%, var(--line)); }
.btn-danger.btn-ink { background: var(--danger); color: #fff; border-color: transparent; }
.btn-sm { height: 32px; padding: 0 12px; font-size: 12.5px; }
.btn-icon { width: 38px; padding: 0; }
.btn-sm.btn-icon { width: 32px; }
.btn-icon:active { transform: scale(.92); }
.btn[disabled] { opacity: .5; cursor: not-allowed; transform: none; }
@media (hover: hover) {
  .btn:hover { transform: translateY(-1px); background: var(--surface-2); }
  .btn-ink:hover { background: var(--ink); filter: brightness(1.12); }
  .btn-ghost:hover { background: var(--nav-hover); }
  .btn-icon:hover { transform: scale(1.05); }
  .btn[disabled]:hover { transform: none; }
}
.linklike { border: 0; background: none; padding: 0; color: var(--link); font-weight: 600; font-size: inherit; text-align: left; }
.linklike:hover { text-decoration: underline; }

.field { display: grid; gap: 6px; min-width: 0; }
.field > span { font-size: 12px; font-weight: 600; color: var(--fg-2); letter-spacing: .01em; }
.input, .select, .textarea { width: 100%; min-width: 0; height: 40px; padding: 0 14px; border: 1px solid var(--line-2); border-radius: 999px; background: var(--surface); box-shadow: inset 0 1px 2px rgb(18 21 26 / .05); transition: border-color .15s, box-shadow .2s; }
.textarea { height: auto; min-height: 88px; padding: 10px 14px; border-radius: 18px; resize: vertical; line-height: 1.45; }
.input:focus, .select:focus, .textarea:focus { outline: none; border-color: var(--focus); box-shadow: 0 0 0 4px color-mix(in srgb, var(--focus) 18%, transparent); }
.select-sm { height: 32px; font-size: 12.5px; width: auto; padding: 0 10px; }
.grid2 { display: grid; grid-template-columns: 1fr 1fr; gap: 12px; }
.check { display: inline-flex; align-items: center; gap: 7px; font-size: 12.5px; color: var(--fg-2); cursor: pointer; }
.check input { width: 16px; height: 16px; accent-color: var(--ink); }

/* ---------- Avatares, estados y píldoras ---------- */
.av { --m: var(--muted); display: inline-grid; place-items: center; width: 24px; height: 24px; border-radius: 50%; background: color-mix(in srgb, var(--m) 16%, var(--surface)); color: color-mix(in srgb, var(--m) 82%, var(--fg)); box-shadow: inset 0 0 0 1.5px color-mix(in srgb, var(--m) 50%, transparent); font: 700 11px/1 var(--font-ui); flex: none; }
.av-sm { width: 20px; height: 20px; font-size: 9.5px; }
.av-lg { width: 46px; height: 46px; font-size: 18px; box-shadow: inset 0 0 0 2px color-mix(in srgb, var(--m) 55%, transparent); }
.av-none { --m: var(--line-2); color: var(--muted); }
.dot { width: 8px; height: 8px; border-radius: 50%; background: var(--c, var(--muted)); flex: none; box-shadow: 0 0 0 3px color-mix(in srgb, var(--c, var(--muted)) 18%, transparent); }
.st-pendiente { --c: var(--st-pendiente); }
.st-progreso { --c: var(--st-progreso); }
.st-revision { --c: var(--st-revision); }
.st-ajustes { --c: var(--st-ajustes); }
.st-terminado { --c: var(--st-terminado); }
.pill { display: inline-flex; align-items: center; gap: 6px; height: 24px; padding: 0 10px; border-radius: 999px; background: color-mix(in srgb, var(--c, var(--muted)) 13%, var(--surface)); color: color-mix(in srgb, var(--c, var(--muted)) 78%, var(--fg)); font-weight: 600; font-size: 11.5px; white-space: nowrap; }
.pill .dot { width: 6px; height: 6px; box-shadow: none; }
.ver { font: 600 10.5px/1 var(--font-mono); color: var(--muted); background: var(--surface-2); border: 1px solid var(--line); border-radius: 999px; padding: 4px 7px; white-space: nowrap; }
.late { color: var(--danger); font-weight: 600; }
.soon { color: var(--warn); font-weight: 600; }
.prio-alta { color: var(--danger); font-weight: 600; }
.prio-baja { color: var(--muted); }
.tag { display: inline-flex; align-items: center; height: 20px; padding: 0 8px; border-radius: 999px; font-size: 11px; font-weight: 600; background: var(--surface-2); color: var(--fg-2); }
.tag.late, .tag.prio-alta { background: color-mix(in srgb, var(--danger) 11%, var(--surface)); color: var(--danger); }
.tag.soon { background: color-mix(in srgb, var(--warn) 13%, var(--surface)); color: var(--warn); }
.live { display: inline-flex; align-items: center; gap: 6px; color: var(--ok); font-weight: 600; font-size: 12px; }
.live::before { content: ""; width: 7px; height: 7px; border-radius: 50%; background: currentColor; box-shadow: 0 0 0 3px color-mix(in srgb, currentColor 20%, transparent); animation: pulso 1.8s ease-in-out infinite; }
@keyframes pulso { 0%, 100% { opacity: 1; } 50% { opacity: .35; } }
.meter { height: 5px; border-radius: 999px; background: var(--track); overflow: hidden; }
.meter i { display: block; height: 100%; background: color-mix(in srgb, var(--c, var(--fg-2)) 85%, var(--fg)); border-radius: 999px; transition: width .6s var(--ease-expo); }
.meter.over i { background: var(--danger); }
.sq { --c: var(--fg-2); display: inline-grid; place-items: center; flex: none; width: 28px; height: 28px; border-radius: 10px; color: #fff; background: linear-gradient(160deg, color-mix(in oklab, var(--c) 72%, #fff), var(--c) 70%); box-shadow: var(--clay), 0 6px 14px -7px color-mix(in oklab, var(--c) 75%, transparent); }
.sq .ic { width: 15px; height: 15px; stroke-width: 2; }
.badge { min-width: 22px; height: 22px; padding: 0 7px; border-radius: 999px; display: inline-grid; place-items: center; font: 600 11px/1 var(--font-mono); font-variant-numeric: tabular-nums; color: var(--fg-2); background: var(--surface-2); box-shadow: inset 0 0 0 1px var(--line); }

/* ---------- Cabecera de vidrio ---------- */
.top { position: sticky; top: calc(env(safe-area-inset-top, 0px) + 12px); z-index: 20; margin: 12px max(16px, env(safe-area-inset-right, 0px)) 0 max(16px, env(safe-area-inset-left, 0px)); }
.top-in { max-width: 1640px; margin: 0 auto; display: flex; align-items: center; gap: 12px; padding: 8px 8px 8px 18px; border-radius: 24px; background: var(--glass); -webkit-backdrop-filter: blur(20px) saturate(180%); backdrop-filter: blur(20px) saturate(180%); border: 1px solid var(--glass-line); box-shadow: var(--hl), var(--shadow-panel); }
.brand { display: flex; align-items: center; gap: 12px; color: var(--fg); text-decoration: none; min-width: 0; }
.logo { display: block; flex: none; height: 22px; width: 111px; background: url("data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAAAjUAAABwCAYAAADmH4FuAAA8NklEQVR42u19edQcVdH+0z2ThIQshJCEYEjCqgQIKIgICAoICCqgIIsogijigp/bx6IC4oai8FN+gigIIoKCIIjIpgiI7BIXEBJWAQ0JS8hCQvJOd39/VNWZ4tp9u2fp6eW9dc6c5N1mum/XrftU1VNVHpw4SRYfQAhgGoAPAlgDQATAU78T8e89DeB8t2ROnJReJgMYy3vbFA9AC8BCAENuqZxUTTy3BE4s0gAQANgOwB38dZL8A8BWDHKcOHFSPlsve/McAHsyaNF7OuSvFwI4FMCTyrFx4qQS0nRL4CSDtAAsATAhJlITsuFb7pbJiZNKyAwAG1h+vhaAkW6ZnDhQ46TOXl6DXyao8RjU+G6ZnDiphKxmZyTAf0dqfAArXcTViQM1Tpw4ceKkKk6Kr/hwMHh0zkFxgioTQZ04ceLEiRMnThyoceLEiRMnTpw4caDGiRMnTpw4ceLEgRonTpw4ceLEiRMHapw4ceLEiRMnDtQ4ceLEiRMnTpw4UOPEiRMnTpw4ceJAjRMnTpw4ceLEiQM1Tpw4ceLEiRMHapw4ceLEiRMnThyoceLEiRMnTpw4gZv95MSJEydOnDjBsJ1T5sV8P0LC0FUHapw4ceLEiRMnKFkWyQNNkk+aGN/gn4UO1Dhx4sSJEydOygpoBKhMALApgNcDWAvAiwD+DuARAItjft+BGidOnDhx4sRJKaQBis5MBvBJAAcBeG3M7z0O4AIAPwKwyAQ2TpzYFAwAtgHwEtqhvki9JDx4F+Jzn06cOEEpuAkiV/GebSXs5f8A2MQVkzgp6LzZBcDDSi9DfgXq//KzxwDsoXXVKawTJ06cOHHiBAWnnAIAOwO4AhSdGWIAI2RhX/0/4p9vCOBqAPvw7/oO1Dhx4sSJEydOigQ0EYAZAC4CMIkBzghL4MXjn7cArAHgJ/z3kUY+Sa86L2TSy6VRnDhx4sSJEwwkNRoB+DSAmQxUGsjeliYAMAXAcQJqopRXXRcxtLwip2dOnDhx4sTJQNJO6wP4AJ+9fpeg6AAAGzcBjFaHeBTzy6/UFBVOAzAWr2ZMR6CQ1lIAC5y+OXHixIkTJ7nLG0EVTwGyR2lMYDQFwE5NAKcB2EFINjF/cCiARxNADypaLnY0gM+BcnE6zRYAGAngRFC5mPy+EydOnDhx4iQf2YrxRS/UjwjA5k0A/wRwrOUX/wfAJ2pwwEvKaQyAj6FdsmjKEgC3Oh1z4sSJEydOBiKjVRall3EKs3wAvwLwIAOW1fxvACqXCgC8AxQWCitOoBX+0E4AtgCRkTSPRr6+BtTYx3dRGidOnDhx4iR3ifr09883AbwAqvPeXNWC69bDGwB4Jygd0+TDv4oi3JlDFGPaj0F65xUM3jyjFj8rYbvbv0NJB5ZlGl6W85rqSrgyEsizVihWkfTvl/C+vARdsv3ucCi8yKqL4TC5z7I/67jq5qhgHZ7fI7iRvxOqDDYHRWbMjrHScfJGEIG2qmXecs3rgUjA5kOS+7yX7xMF3KefMrZC6vLNl62Ov9njfVS9o7CXsqaNmPVspJQPut5OGHbVGc0uyItJ+tMsqG2E6yiMYV823VDnWy863Oij/op+zQGwSnUNjjp4SbfhFWCiMEDppxtAXfk0WUemYL4dROS5T6Vxqlg2djiAcTGkaLmfSxncDYo/5CsPJlQpvk0AzAKlyTbh1zQGZfqaPQALQZVaj/LrPgBPgQZ+tZRC+yWLNsj1vAXA9qDUpx+DvpsAfs73mCXnanoXLf76tWgPRtuM13IGaGCa1vllAJ7mz3sYNDztcV7PJQnPrigZB6rgS5PnWa+rJOtaDKfoxVJ+5TEdODRatAPAeL6uiaDhelPRTs2b3L1/AXiZdeZF0HyaJTG66tegjYQHYG0Ao2JoClKiOwTKCoQVr5ody89/KEY/Iz47FvMBW7ZJ10ItabLuTgE1ulsHwHTjzPP5bFnIz+0FAM/EZGp6tYNiex8GcDuAXfkzOplLKRVTdwP4S1Md4BcwqIFh5OX/HwNwVAUjNWJkxoPq2M0QV8gL+CyIXzSIKi9BzRp07AJgLwDbAtiSFS6LrMUH9lvV9xYA+Cs/5J8z2AmMCjCUoBIt5GdybMrv3s33lMZz8tTzBoCNAbyP1+b1vHmzrOf6xveGGNzcBeDXAG5TIKGpjMagDewM1lk/oXKgxZ7Z1wH8tAJkfzngdwFwriViGoAqFz8P4Mo+pcX1ASAyBsCOoNbts3m9ZzCQ8TpIez/PQPkRUGHG7QDuYdATKD1qVfSgHwXgLFBZ7pAR1RL7+iiAw/hwrOLwQbHXR4KKZ1bERD2kevZktrtF3ac0kdX6tA6A3ZlTujmDmOm8j9LkFQY3jzP4uItt4JPq/hrKCegU1DTYqT2NndxGB5VQkbL73wGwUm/mCWy4zbCkDklOq2AKShDfvurezBRbyKAOfQozpymbyKa8Qf6q0n/6uuQVpDQLFATeigkpL+ODeG+8mi/lF5x+EoPwTb7mlcY9tzgc2eJITtqzaRg9Dy7he49b0yBlTfV6xj2XR/m5zTQ+3yvA0N6fITx7R4Fp1W7SnZdnuKeFvP4euk+ReDGpoOkg3t3lDKRbCZ8/xK9WzGtIvZL+9j8AzgFFwUd2yCUqS/rJU5Urd6c8r8c5ylXVlJbsn69n0M1jC7pP065PB025vomjR1EC9SJNj+P+bimoSvgYo5LY7/K+5W9OUrrYsqSiQuO8+7a55nLwf8VQbvPgP9r4/SrxaX6esJHl9aacAZs+dGcBOAPAcwkKFnSYU4xijNNQzL3eCGDPhGsqCtR8i/9+tYXr9GbL9epDbSaI6D0UsxZhD+sZJgCcpwF8lcE+ejxgu9WnI/j6dOViYACziIGhV+IDRa5rQ46a6gpM/ZL7/EGPTogJZrYD8EM+fG2Gv9Ocf2gA5Li9fQuoRfyohGurAqi5NaaCVj/DB0Epj6qDmlP4fl6x6ObHB3yfnrEPNuPI2eMJgLpTPQ4tTl4ESq2ez84ketBhuYdTE86yVsI+OkPxSz1TOTdijzmJMHwnb7wGv/ySv+QaZ7ASRgmb+DYF1Lyc8poA8BpGlC8ZShb2eOhmUchAfd5P0U6x2JSv7KBGX/vh7Fnr6wpzWs/QOBCe5s/HAKJ9JgiYwZ8fJhyY8r0fl/xAkTX7jNJTG2jfskuQZv7NDqAU1gpjTwY57kutQ/qZ3QNgv5yiNnmDmj+lvOdDNQE1X8lgrz4xwPvUn/FaAGcbxTBDOdnCUAEO+d4KPlte36UO67353gxR6H+CUppIOrvlG79OiNbIRtyxggqZFIGSB/LxnA4j/X4fAPCYsQGCnIBMZAk1yv+fYsWBBcyVGdT46n2+HwMSB7GegbGmV7BjMKhopqzHjyxAQNbiBZUuK+uhMhLA3xL2qv7e9T16ghKZuTzGHgx6T0YxaeMfg8io/bRJDtTUC9To6MxYvq4XC9JlE9ysZJs8tcuojfzuKD6jvgPgWs40XAfi3hwIYM2492/GkPR+CODdiCfk+Bx+u5A/MCqo38wmIBJfkLJYHivaoQnv0+QNfE2P3QyTCKsBKI98BihPD9Ufp9EhmSrqQ7+ShrqG9UEk028D+CKvU1UIfHKdEwD8EpRSCzKUcJvVblHKpvIyekkCHt7Dh+XRAH6nCLx57RMhyV0IIjA2Ywh2oocT+frOLOFz1o0x51gOhEilksMOyLWesQ4n8MEzRj0fr0cg2kuL94ZRQXIUqGDg/eyNunEtTuLsXwBgNz5f5hjnS3OAeuyrPRyCyMefArA/gC8A+IVx3VmuwQdxKq/gV0N9RitmLawbfyyoLNjGP6nDS+7tvByiNGKQdweRSiMjBdQLL8Z2P6s7+H19LZcp1OuVPFIjazsZxEVIS1XErVGYMby6OoWsFiVE/loAPtsh4OwVRP/JEuFoqWc0uoSEYdGzS2JSe6aePYZ2ZaDfYbO0twCY22NUT/OrVhs6Eqjvre4h9D+koqk798k+uUhNPSI1DRWQOFldx1CXXK8hQ19DZSe71eHQsMlnsQPaqR57Cb3BGrYebM2Y0qrloBzzNpZISVQS8m8vXSBlcc/vY5TGU2XHR/PDHNHB5NHQeB95mKtAedKVrCzLGISM4tcERseNhPfyLN5xyKG8EQAO5s/ySto3Q65rJICLQKW/QYpXEqr7bag1Wg7qGxKCSmsjXlOfvfk1jZLNMIOhaqoeSN8FlVGeiHb5epTjkNazOdIRWcrntwMRhm8p0TMWT2sjdgKS9rdc629BxMQs0QtfPY/jQZUVa3TozYYxdqSRka+T9j42PZJo6lWgysW7XMTGRWj4+a8HannwTmXDO9Vl36KvjQQdDzNyZTxlCwHgk6A+dx8GtTXoJGLTirEJQZZyZ33RHoCfATgO1NvFDEfVocOkGLq7QV2E+5Ei0JO+vwSqikFGQBN3YM4F8GdQX4CHQWTQFxnYvMxgZjyoAdsM9qw2AzHQdzRSI4Glckj6L+wH4hgcAiJ8lbH0V3rQnAHq6WNr0mSu6RCAm0Fk94dBzdGe5vd4nn9/Mq/HBnygbAHgDaCy2xEZwY0GiyfwNZ+QI7CR97uF72lmTHNJvX5HAPhjiZ6vp4D1ZMszlQM9qxMivz8WxDk6pIP9CKOvk5ZnQZU8z4CqSwK0m5ONAZXRRhxNmgzqlbQxqDkdjB5CzQzXPxHAT0BphgUldjic5B/NDBgcXMy2KchYQh2ny6tBqc15oH4zy/i1gCNqE1ifN2R7uJXR0yZUgZC0jEWLo6S/B6VUb++iL1M0iBLoKr8kNPbRPoZ2pU/J9xL64dhC2fL1EwBOB7HHx2ckPCJm2ulsPkj/2gExuaVIir4K8aFE6ScA+FBKuNVc03+A8robdZlnbjBg/BzaJNYsz1dfx4k5k4flfc+y7FlNGN6sJOXdnmpy90CG9NmNGXVM7msaOwad7Ecz1L4AREw+FsRbmGb0lUmTsQx0dgP1ZJprjKQJM6bJr1NjPDyXfsJwSj+JvX89O2JZz2WzkGEBqBDo/QxUxnegw7PY8biYnadOC17kOhaDugYPtDWMLOBOGS44TGjaU4ZXGpfkaVCJda/Kp8PRX+ugnFjnHO8HpavGJcwmaqhwoWeEsDUAacRc26FslKOUzaDzoJ9HuxqlDKBmR9WscLHlMNDfe4CjEs2E+TvmmnpGeqEZ87cNECF3fgI3yca/ODjHcm/R320T1tFcz+NL0m9KrnufjPyv92ZYQ181HpvbAeeqFdM75lP8PllmsYm+jMgAPvYC8diiDAeU3pef7UGHHKipJqhpqNlIT2bUZ9Oxu4tB+QyLU6T1WP8/TiZxQODmDltotFRfm50HaYM0YfjOGkZr5F5+0qdDRh7K8RkJW7qfyEJQvnGtGCa51yOvR7+H8GUeTvEQ5dpWKaUrA6jZgd/7eos+Bupnpxnh/l7W1IsJ8U4GlSyGGYFNBEoZbjEAo/5HS88aiVbMVTOjvBKAml9lIAjPV+MJ/JRDdhqyFzvozw1A3Vf3UIRqxPS/ykr+9gz9MXVwP7QbpAUZbMYStLsod8MrdKCmWqBG/n5LFaEJMjgAoXLsDjLmw3Wqx3E6DFVyvR+ov1LUwfVFICrFLnk4ek3LsLjlII7F9ogf3CXDFJ8cULMxdJh721yVbHoxpMmz+pCrEz7KQaAuiGGKhxYqZbocwP/y+mlyYNiH+4+MZzwEKqu7CUSWPDaBX6CJuOdztG5RCYzQEhApbk+VR0bMQLNFoHLYa5QhavW4pno9JYrzHK/hzSCC7jQLR0I4I2NAjal2B5G++11W3VCddt9qIQxHALbm6NeNBXI05HpnczjaSyEIX83rnpSL99QgzGs5VN/KQCKXSOc9HGm9xjjIetGfpNYB8hyu4ijtz9iJsHGhIk4XfIEdId9xazAcyrZfw7Z7egZ9DtQcpW+C2jcsMYoYwj7osNjBVazD1zGQOw7EJbPx1uS+JoKqHd/GDkvubSbEQExVDX3CBPS9Pm+2CfxvkS+5hjfygieh2Fv7jKKXZkCp8rNVxgDHxoBKfrWSvRfErUjyZCW8eTbas5SKiNTIe+/G7x8mjPCIQHyXLQa0prrP0JYpfBBzTc/MKQ3lq9Dw/JQGdqEa3uoXXMb9xQwh9VWg1KMtsuSrrqqPZYiaBqoL6imKX+DlNKbA5lROw6tbP9g88OfR5kQ1XKSmlpEanQb/XcYUpfz8XqNBbp620IyabsZnaxYOm77eNQfF8ZOF+HHCosoF71lCBTzVMsMqApFNe8nnicKNU6G3LCTcBaps1S9gc2tDuAXiB5hGRs+NrVhZlxYIan6e0mH2ARBLf9A8kRFqXtGDKXqg13SHnIy73PvpGdJ0i9Wa+QURhNcAEbnTCMLXdvi+63LEJUqxA/9QzwIFRZxFhw7K0AVWgN/Xu2xB70BNNUCN7OPTMoBz7ej9FO20e3OAqWVPrc9ojhZn4dmIPv9oULa7odqJx81BkYW82kCERb2E+Lk2qEzNNGaBmhY7rUdkKGvznQxeZqg4AVsUONE57vonI5k3pZ/v7IJAjY2EFiiguEWBh5IGiQszeNsRqKSxkYNxl/fbWs0yCi3G95SCCMMSCXmn5Rr1dR7YwfPVPLKT1HuY/17J+o8BRmZs3u4I1V6ilTIz6gnVzMxzoKZWoEaT54cyABo5e75bMDg37/fLGTmmsmaHD0I3BCysoUJKQzHKuow9+aKVVR7kgQlpCvn6nD5M9wWozDht6F1LGYnXlWzCeUOFvu+OMUhyXyvYM3yqQFCTBBBWqEhhkesqn70biBCcpdz8yJwMkDyDGzLMUHqgi8Oxn8bv2gxRmodAKbVOnBDPqDR6yrBfVygicBn2o1zDtzsgnu/Rw5o4UFNOUCNn7hSkpyP1552eofnjIEG66MWXMtIyQta5GYMAZbLZjkkZCPmNgg2EFzOQcyhhAbftoXW9jgrdkyHdEIGIWjsVjKDTgM16CZtI7uF5vHqyeNGgZlD9X7rZKyemeNuSa74fVJXQ7zEKEgXcN+U65Lm9a8DGUEe2llicArm+U7vcOzrVugGIJG8CmkaJ9qHH3mqU4tkGakZfJ/fgQE35QY08yzNSMgA6QnNGCaKNtr13UgaOjazbpYO4FzG4E1nRzQ0nF/MI2rk8r0BQswmo426Sgey1k6o8qI+k5AxF6V5Bu7dGE+XtVAkQd+aFLuZ8DBrUtNSzXLMEqby40sfbM6ahPpiDkZf3God2s8CW5XD87YD3bcPgvdlSty+DmiZ6fRgWORJUGTe+hAerXMs7OtD/B0FR9E7Kyx2oKS+o8VX7jOUpdrilODSDmi/XC4n4/2XY66Inuw9CR+TNz0ww1PL1ewpUWDFcX08hBh7eY/Mqj43iPEsvEP353ymAtNXL+h2RANbCkoAaTbZ9UwkNpKzjmxhc26IQISjtlwegEAD9jQwdhpeAKoYGsZaeAlzzMnB+rujT+vg9zo4blN4clGG/harPx5wuuEYO1JQT1HiqZ1OWCOtcUOrYK/F6SsRmFNrp8DAlAnkPr3XXQK2TKbcXsqEG/rs/gh45EBVUzz8ebUJhZPSiaIBaO9/UwzVKr4jDQOWlUcL66blSJ/LfBSXvKSG9Xy4A9Q7wY/oSoEQzuy7k9c29t0EPM8UuVT1qkgzYViBuRNTnVIh85oUg3lEjRv88NpzjFdgfRGsBgPrSbBrTQ8q8h4v6ZLRDI81T1r04uYP7mcj6U5d5fBjmc50kFbyfpV+R6O0yULZgicXGoCQ946Qlw0dBmQBYbGIEah9ysOV87QuokQt4EMBtalKoCXp2BfFVogHnqn1FnNtQgRhTEa5lD6TRhRLIgk8A8OkMjYqGQKMGVleoSZYcMMeBuld6JQQMHnuoZ5Q08qWb9J0KCiMnAYqAPZj9c7gXWav5oCFySQNb5XP350MyyPmAlM/7mOWapHHXg6BRBVEf909Q4unzYIOeNoXYUz/fpCBH0kl/n708vyPV+eRZnKavgTpmN0sMaOKCCsdbbJ2n9vonQdSCsBvb6Gc01NI597IYwyebbATak3CLiDIcnABY5HsX9OClycG0N3uYaUp3Ptplu0FFNpc852dAbPqyebSC3H8FGvfgl3RDyzU9CeoaneSZiE7ti3YXTj8Hjs/5FsMg+vk6NWTOy7mDsHQz9lIO+CvZE62C4e7VKQsArIP24NYsresBShuK/fXgpKrPP+KAwF6WoICAg3vZqfMrdLaIbTsPlC3xLTYRoDYy26dEcnsCNVBtyX8BKo9Muqh9QSHUYEAhUV8NOtxbjXgwD5ibAfxF5fQ6PRzEezzI8ITjQMFLAL5a8jB3mvJdCJrwXRbgIGs7BEpJVMFQeaDGla2EaJ3oxzQAb8kx9PtHEGE4yQjKdRxjAWD9lANBnJo4GyHA9RVQw0XUHNDo9d8LFGkOMkS6fdX0cU0Xqam0yD79MIj4nRadOFGdx1HF9NwDdRBfZTkfdbQGeaWf9O+u4GiNuaDihW0ESgMNiofhKT7P6ASuD0AdC6MeCMIRgI0VcGpYPPSzQWkur4IGWedsv1EyVr1MM/9zhhB9WaI1cwHcYaQM4u7rXTmtV5Of5eUZjM2OIOJplIND4qloxGEW+yDrdjmootIbBlEa4QN+uYNKPj3GZrTDBZWWEERr2N9yJotjdBPaFJCqOsz3gqq2bHvbA82E2rSbFFQ3xutn7EklkUkH5fHJokxRChGXm38cxMzvBdl6IALXiISQmBwELylyY5U9Bw80pGxeSQ4WUexLK0KMFOD7CtoDEm3plp1A/Jqoz7oj63YZqCO0jd+zBoD357S+miA8IwE46Xu/ZBgQYD3lMH1LGXC/A0drKj83uPRTJaWpprVPtZwtEjT4PqrF00xyms/l+4izRxJRngBqcdBxtbLfxWH3EKg8y4shDANUzrrzAAjDDUUQnmVBdL8B8GwPuXkJh+2fgkI9PsDml5jv0cmBvByUhio6BaBTEjdXyIDL3rgG9gokgGYVzckR1DwCmsidRhg+KCd+j3zm0SkEYR8Ujbu9ounbTpvtBaCp2x/rkhQ50kVqUPXUkw8aiZAUfRabMBfUU8pPmFKPikSlPN7jN1gCDZHqBj6C79fLC9QI6fZS5VVERoloE8D7cj584ngu+kCI1Aj283s4mOX+NgSln2BB0hF7xFFNNpscyEsLJmsKYLybAWNVeBaij/MYVCAB1IQAxoCIcXl1ufVAKdikdKKA8JmqxNzrs/PxRhAR1nYNABHBl3dZpViF6ExT9eT4Jmg0QthFF9VIdUt2gsoSxNcFkYTTzuMf1+i+0+5HbOCOAF7TKZbwuzxgrmJDbYbBfFXRMU3lAvPi0ryOUW4UU8YdgdJOD/QIamRxJ1kAiwciUN9UAb5H1ucsZbV3leSa7gcRzJoVAo6yEa/PENGZnRNgk7W6h9cwjd9zVE4pxwM4qtCypG+Xo00QrvoeMhuQ+aqp2mxQi4njO0g52aI1TqqpFwCwOQNTG3F+CYgOgBo5zHeBqCFxWQ2xUeNAlVDIk1MjHtwqAL+0eHzTQaTavKI18p4fTghTy3WeZ8yh6PYBbGOAOsSQG6/jdfFrpnzXlyAVprvvRhU0XDdbrl30ZTM+9PtdnitruEQBhqSokfB7+tVvSrzRiWiPC7E1FfstOwd1SD35ioMnkZm1QZWRd7B9TEvzRQ7UoM6pJwDYwfKsAzWcdkFNiPNSmv6csou2ZnxvGwRRWOQiEM/BS7iYT6R4hb0ShMdzRCipV8wjAP7QQ/Mu3X9ndgaAdltNCXs3FdwHwwOlwO6sYImv6N0ToCokG69mJh/+yLEZ31Wg5oWNlJTu+/t4HR4opbVRSqfUAO2eOn6FiL4+vxpGCknmv41ikHgWKBX5JRAJMkwBjVlTgBs5fFBpULON5SyW53872tQO1ChKdXuK8+QpBytXUCOG6V8ArlZcGvM956Dd0MvPgSC8LyhsZxrKSJF2n+shNy8Lvw6S56BIePBlAH+vWXdPuY9nQGHCIr2EJezBV2195VoXq+sPE3hb0/iwyxPUPJ5C0BN5N4gw3Gv6WByKT1k+L1BT7+8oEXD1FFhp8IHSZCdnhLq/UM0kk7k2o0HFEifzet8L6ruxjvodP0Oaf1mGtWjASZWrTLdO4WquBJGE69SzKVApqJcTIrOyHtPZ2ctMpO/WYAkD+2LlcUQxhurQPhtp8SaboA7C5mLoJm0X9ymMvSYvbJTSjv7fNd18SwoEbJEa0VHVKJgHmnky37KGIXv0kwZwLedYjKOUjm4ASo/0Oh07AoXXt015fhGIIJxUJTYI8OIb96sHqAZs71psW2Ta8CgA6wHYAlSpcQKAXwN4FBThPAXALsYgwjRCcIvX4Ndok7ujHlNUTsoZqdgUyfO+5Lk+D+qg3lBnb9VfnsqmLEpZq4lqcKvfSZ18txUpN4OIuFsa4VL58L1BfSme6lOZs2zwTQHslkAQlrDW3D5FF6arioVGguI9BupR49cITUvzthZvKmQImeclj8XMSanaGi7IcAjNVCHZvDqX3gfqrv3GhHSQfP1xUEl/0IPRBmh0yqiE8Lns3xdAvWm8ARKEfeWcRTE8lfU5erYGX/d0vo9pANYCVa1M4t+bmWBLA/VZjYzPpwnqAn0kqATe63YGjhOUvfJpJtpRv6TnO4+BTV3ldlB1sZluFVs/kh2HzE5ts8f6+hVsjE6LqYKScrX9AXyvz8b5SDYw5maX6zpHocFejeQ0y4LKPS8w5kzVzaP4V0GRElnfx2uwhgszrOH4AQCslaCOnmm56m1AKZTbugDrAk6moF2d6FtC8L8F9ZLKG7TqhneSNhrHh8s2HFXZmr3nMfxqqFLsLCF1He1pZHwuofqcHwL4LD8nl1qqt2ysIpNJdmERqA+bX7OzRc7ml1Ii2A12KNBpR8NeDpzLQaWJE4yH46kS0bP6GKWZhPg+OLIA8zmCFPVJCaZnyGf/q6ahYLmfF42UwqDBzfIarOGiDITAjTGY8Q1XAjiJQUeYMKBW0se39fC890S7XLVhWZ8LDMCBHAdqyvu/GcQd2k1Nx84SSQnVHtCvRg+tExrsjZ+AdsWmByKY172zMoZx+mktCyncV/y2t9dUByTtjpQhnpMHEanRUZHH2UgeiVeHmOUCtgBVP9zQY+REJoW/h4FGHEFYQNYLKuzfq6yd4XdWot4M/X+DSIvjCgJuT9Wgsmx1hrULBmBEfFBk8RpQSwSbA7EP77VnOvQUxUgfYwHBcqDfASIJ5+UUeEZaa1cAx4FK18cY0RLPomdenyqzIrUm0iD01wwy5xtpsVfc+V9rULNOBr0fy6/hLGt1QpTudYP6CkisMtCWp7yaw/tgsGQ+zYEWgvAqULfjflbqtFJAXQjg6ZqT9lYX3AxtSQ2A4ZOWid0YMGjzQOXTYUqH4ekgAmwn1yb3tx2AN1jIxvK9y1SqJcohxC2AZUdQSfsf2Mkaw88jMBrk+TFRGK8POhCoz5LPuBHAO0FFD/NV+jpS4zMcGbi+MiXDYR0Ng1ca+FvbKMzJFdRId9CbAPwzBkzIBbwN1E+h25kyYpxmI5kgHAH4PdqVMmGfUXWawcIwGL6HgltrowbtwcsAsoQwfBf+uyWDuec67TclunIY2gThpA7Ci0ADcvOIUglAGA3i/N0IagMRKuDQzIG3EsWUensqzfQcqNJrZwY0NykwFcTMBHOgBrWe0J11P9X5ldUxHJihFYN3gYUMNJW9kV7lcIunKx2EizhAomESLnWCWqQUpe3BRZb0kBicOexIZNlXst+ngSKqSX8jxvxqEF+r31wa4c/MBnXEPk5FZvwu5iylkXx1yXdcU74VAH4H4H9AA38PBI1wGVLgK+6AG6qZ3jlw5qQS3qPmsiyMAR3iCX0AVJ4V9kAQPgDJ033nAbi1AJDho/45z5YzSLXzED0QF+4/lqo9AQGHdQhu38mOTGghRodoD5v1cwA024N4fDsrgnCzg8NXR1tCI/JippJ0cz4wUHuYHb3DALwewLtAVaBPGMAqGCbOxDpocyOcOMlNmn0cn/4saB7UsapBngYlrwX1rblKGZ5OCMLvBdWrJ+XVrgR1bm32eTS7nzKuwe+0jr6CMhHEZ3JSr2jNcyDC8MdSdH8vUBXTEyl7V2zBURYQ3FK9WP7WZ/6b7P23cRRoXAft5eOAj5ehKu9ZEJH6GV6fv/N9PZJwfWENp4/b1spTTUzXqIGd9Af8XnXVl074rMGgQY1W0qtADaNGGmFtATmHA/hNB16/7iD8HsNwauP8MoggnEcr6UUZolRjUO+00xQ2SC5aU7/KtnMBfNRCGJb08d4AfpAhQrIz2gRhm05dAaru6ZcTIhVDWwH4BQOaIMXG6ZRIQ9mPxWxTHuKvHwcVISxj4PISKMK1FERifymhUsmszmyhvofPyzVOY+uIWj8cWF1VmgZu/GFc0i97d1wRoEZCsbeBOvm+yQA1UtmwG6jE++8ZozUS5dnKQhD2ANwC4B85zSdalGHi6EY1BzUTDXDqpD6zZx4EEez3SOgnI3vwGFBjuLQ9e4ja2w1LhOjKPnYQlmtcFxQtnpKh+3WgGt4BNAX+NhDX5f4uxp74RvXScPGwPRD3Z4Fl+nuLHb+JqH7KdnwOVZ2eZX/O4z06Yhg6lTJQ+vYiQI1Gs+eD8tlxPxsHIsn9vYMHJCXhTUsTrzybdz1h4emIMk5V9+jVSPnkwJntMEAtQU2TD6QrGNTYQuSbg5qAXR/Ts0YiOtNBfJooxVD/gg/Bfo1OEWfmDFCaOy3lFKi09rUAzmQgsyxhf3sWIIVhBmLi0o0RsvXqmlzx+x0Ne4f5fkZqZK/cCeAIZ66yc2X9HD7wMsS3PBclOEyNOEgzViGIXPaeGEUSgvBDoN4TeQGJRaDQs29Zv81Y2aMa8Wq8mEiUq4KqnyfkgdLGT1gIw8I3+TDSCcKvSSAIy/58BTRTyuuznh7KUaIwpXuxRIvuBaXU9gMVGCxTJd5eQnl2GDOVOxzmaVlZ66czOH+bVrxadGyfQc3TGVKSW7pp7CiM9CSofRmoVNQk+Aiin8WGJO1BNRQImmappLgClNNu9tlTEsVbDCL9xaW2PHVPU2t68K8Nmofj2rXX19NexMAmLQ35FtAoBxM4SGj+Q5Y9IE7Ibejf1HfZf2sB+LoxvsD2Nz8AsDvaPWIaKk0SOO5YT1GHRkIKCmoMSFThDsDrW2aZdbpm/2SH2bYmU/HqSkJvmL4KawgmwOVqRQKMYvpTHKl+5llSWaNAZdxmmFq8reVo98cJc1LmxaqSIUq4zgZoQGCdAI0o0yYgclzkIjW15tacn9AozyQMvzvB+dhLDcn0LLbhl/w5/eggLO/5GXYsQkvaSyIqnwbwSRDJt6GiLg7I9A5qhlLOlG0qHqmZg/5wW/Q8uOdTAPtkdip1qm84vgoDNS0V2r07ZqikPJS38IMKU9I6W4MGz4VGjlxu9AZQZUIeBOFIGV6bZynX+o4+DtEsk8Ha23U1rf2hFIHSuNdbyLsCXo5iwx4YAOJARRD2LDOnru5TB2EBWpNBaaco5f58ACcC+D7bEn8YdAIfJKiZrw5oW6RmWkUj2p6KWPczbXpbglOuHfvtnZoV27o9YsR+bswAOE+1Lj/QclhGKoc/0qIUP8FgWvjfp8iHSRt2V/Zk6xDRkOsfBRpq6KT+hOEQxIdLS/VsBiIMQ5H3Z6FNELallGXYrN+n1BP4WjaxFBEIoPo5gG+p0u/QPfq+RvqeAUW1bTIKNIOraqnsSDnj/baxd2fgIu3C52DLRcuLAzUAtQV/IiaK4iuuzLiYkLEYz6kA9rcQhB8AlV/m2X5bPLl7QWWoSV5IBCr127smpC5J920H4HWOJIzhQBiWPfuYhTAsKZyjjb2wL0dMwoQ5T+J1Xoj+z805wsJxEEDzJIDPOR3OlZcVoh3RRkJZt8/OX5VAjdj3mQzo+2UL5T3uN7ICMKKjEYAdQFEuz+lwcaDGB9Xg/zwmtCZKsh7aYw/8mAd5AIiYleRR/RLtioUo5w27UCmfrYfBwWoURB2U772gpnvOQxgeHYZf4GhKmr3YGVTiLdGRIywRSklHybBZr48E4emgnliehUsD0HiChRaw5uat9ceR/UOG+9kBwARQNN+rUHXXzqA+O1EOabsHLRSKCG1uqaMAFDg52FOjC5bHoFCTMBwqwxTwQfq+mHHjYnyXoh0qH5SRusSyCcVT2QVElgwrXCkk9zIZwEGu6gnDbR7UT5RXnUTglzYLEaiKaE5MqtnsY/JTNcAx6pPd2gHUfj9K4PE0GMz8LCfeXd5AYUTF+Gx3pBDFQ1DPqy3V5PIqtLUA2n2cgj6BMeGJvoD2zEKkDHOe4Ao2igM1cqjPBaWIEJOCCkGD3rZTYEUM4DaMjMOYDsIRqIPw/D4178oqf2QF9CwpqFGgMDcqnrOXFMO6FQdoTjqXR0DzoJLIvL5qiDkSFJ30EvptCKh5CpTa6lcHYV9Vo6QRfm9R+zasUH+oNdhJqgKoiVSj0r+ktL8YAUpXVqGoQu5jBtqFII0c+Ei/tby3XMOGaPPWnD0uANRoNPlDC2F4TSMiI0p+qCUM6wE4e4BoNVQpqGtSqkMi3rDbV1T5fNVu/mPOK8BwTEEB7bRxHICXXhkbAPg82qRhP4UgvKSPqSfZf6/LcOhfUTEdFkdtDxCpNqhAREN0ZyWSq3m0jryfow5VSdPvD2BSDtcrrQRuZic9soBBAPgEaNyEs8sFgBqt1L8HkQ9Ng6ab662tSIhrs/cXRxD2OPrz55wJwklo+WJlZCLL5v4Ke7FeBQ1qBOA4tDvDus2DYZeCuoUjNmlVSiexnthsySuglFYetmXNlDEGABUURBV7BiMBHK+aAlZhD8o1Xg97pWgIKuv+QAVS2xEoYvaRHHlOPoDVAM6zgH7hgr0ZwAdd9Lw4UCMH/Aq0qx6CGAQ6SYEYATkTYw5UQae/AfF0mgM0VgKobmVPxLP0rAnYyzpQVWpVRRdaoNTfUW7jDFtQI4ThSzPoyyjLHhRezg2Wjty9HJ5rsrcPS8XVi8g2PRolmkocgaamv7lie1Bs3Z9BnXIjC/E1AvEpy8wRkWdxEIgHlPezuArU58e3lHeLw+loAQWBGi2/YkOZRBg+ApRrHQlKR3kxHYSbbKQuKSg/LryBczJGO04DlQFWAdiINzga1JxsrCvjxnAv776Aoyx+l1U6kka5UjXlRJ/n8ExMuYYVGWbroERVNi0+QL9UQU5epNb8IkuEqaH4lO8p6eEsujsO1IHaG4Aj8SgDm6SzTb4/C5QJiFQq2MkAQY0c6A+DiLZeQofhOQC24n+3j8kjRyqVNb8gUCOb79d8L0kERbm26QDOqkAI2VOdYE8FVZSYQMyVEmLYNVN7knW9m+6/slceU4Y6yGEm28IUUv54VUFUBULqSNC4iqkV5eTJs7kUNI/PS+nCfgooUh+UzD7K8ziSwVc4gKwGQFPmX7FEa3x1XQdZqhQdqBmQkpwX05hOjN1IUI71oykg4NyClV+iNd9Uxj+yeF3v4o1bZrKfpJ3eDyJ+xm1g5w1gWE5evqTHA+cXoPYLXg7AeDVHBWyH0nhQ+XnZbbAcYueyUxdWtIGnUA7+g/Yk9jClquhLJWtYKs7qxiDO2CB4hWJzH0K7sCayRNSbAP4/gI1KfrZ4dY8mjQLlWvUAOT1o7kUQe94cZCW/ey+ItFX0IesrbyQy7iXp2o9AO0+LkuWNAWA3Xv9QPQ/9bOaBhq9Fxs/1Pd7V4XMRD/pb/PerY9avxf++ucKdmuWad1f3mLSGp5eEPCnGcxyAfxjPIutrRY5dUHWVVpLuBIq7UVZCqq4KPbXDdZb7Oz7j/XkGfyPus+Q9/wMaPdHNusnvb6psSpyNDEF9i1aCSpXLYB8laj0KwLVd6L387ie6WDs5/F8DGg4aWM4W+Zy/gKJ6qAjFoVaRmgZoxHocw1tudqICLXGhuctAoblGwekQidCcAAp/21Jhcq/ngVjrUhXglSiHvwcbOZOfIGu8DJRGW+0CGBhure+XgfhwnRglSTNdA+IJ5GkgH8pgx95X4giN2I6vAvhyhSM0cRyR+Qw6vRRAtwZHqDbIiXvVTZTmeNDIm0FGQSRa828GuLYebMJLegOosnBUybhJvgpkfADtBpl+HcPZGymPP4hB7kke7Av8t2VBpHI/H1QDPMMEVC3fX4V2/50iOTa6k+duIG5C3POQr88GzTxZ6iI1wyZSo3V0FqiCKOogghAoMNHM0Wjuo3QkTNh3L6PdwdYvWYS0AeJRJNm/KkZqNGCbCZrMbrs3+cy7QWNxitrnYo8O5nVpJdjyMKdIjV67JqhqMC0TIJ/3S1CRRxmiXQ11Hz/g67tBOc21AzYeqNdL1rBewEr0ixIuiNzPzzLcT6jCsF+KUYBBe4cCyJZaAE3Ikah1+FBwoGZ4gRp9EF6gwHuWg3YeqDopL/Au77k2OzxRwmEj+nNJSfTHV9ewHoCrjf0W1QTU6LX+eAbdkc/9PYgHNchnpZ28fUBp0yiGIhEC+BeA6yz2vl+gBqDUrS19Z37mLXh1Ksor0FleE9RwU5z5CMCNBYPWXENSb+1g48pG37Vknpa+n0lo8w6CDPcSgfg46xlEwbyvtanAxLdiDIp+iQH6FP/NdqBqBgdqhheokVTp29k4tVIOX7mPUwfwvETX0pwKuaZDDL0btK1oGh1qH+mSq1QVUCOH3FhQf6+0e5Wf/VEdfiMGtDcBGhi5JCVq/U1QMUWavfpEnwDh4ep9s0SI/sG2GgOeraVB1By0m+MGMde3cUn5pT0vwNwMCFR+dn9K59AyAJttkZxWM4GN/PxR0EgFrcj9RNie4RkCwE7KwIQp3u216nq2caBm2EZqpH/RfRkP4ZXKcHkDWNfdUmyJ6PmLSo8GwWuL238bgnq4RBlsRZQRQJYV1OjP3JTtR5jxnv7Gh6M+nL2cogoNAF9U1xUkpFOXMUA7cQCgRuv3dzPuO7nuZeyMNo1zJe/II0Cdl59PWEe5/gcBbF6nqlozJJkFuX++5MhOG9ehDMbIvO9LQIQv88DvdiP7MR7OJgDOBBGt07xaCbPOUn/vQM3wBDX6+k9IOYhF9y8aUPhbQMM4EB8jzBCteQbAnjGRqH4fls2Y/Xe62kO9ApqqgBqtPx/KwD/U1/QSgM/ERA57BQrahswBDVqNMqQwT+S/+dqAQI3o90hQF/0s6V/9PH8H4I3G+/VL383nMAftdJPtfJHvPw3gbXXh2IhCTWcDk7S55XsLQQRhr+Q3rzdukNFo6Tz6SyAW+5tYiRETwUl7xSFyATOLMhhTfT378N+PdKBm2IMaeabrIpkwrDlj7xqgEyJru18Gboom7H8N7REL5h7zkMwF8oyXuf+0jAawNYgsuShhn6VFc19O2a9VADU6KnJah9ysCMCf2B6NsthEL8Oz0fc/FdQ/7MWUZyLrcyeoSstDu/Q+b1Cjn9lotInDrQxgWNZvCevf5pYzJUnf49bSXMeZoJTcix1ww4Rjc2uB/J/cDNF5lockD+XyCh1muiJqqIN8ubnBf8/hw226vO8tQE0MrzA2XlqFllzrp9Wh1HCgZtiDGm1cf5ig1/L1AyCi5yANla+mcWch7Mv/54Im0U/K0BgvK+9tLICdAZwM4PaYfR5mOJDk+q8EcIwFAFQF1OioQxPUlC8LsDFTin8AcDQfpN3KW9nJeyZDVEGA+gugQgmRrwwQ1Oj3WBdExciyduZ9DXEE9QBFxE7Td9vv7AMaF7QiwzrGnXXz8kxBNQtspX0BqCldw9Lf5Xs5dSNFTiMhGqw8L4N6L0zK0OugqR66B0pj7cYo+xlQDvIvIGLhCwCeUmuyNoD1QamibVhRZhqGOlShx6TnIb0lvsxr3ixBzwgnKBV3LAAR3I9SHXA9wzBdCqqSaw545pIPSlPvyF54Us8OT+n71myYj2NP/FoA97DXuYwPrTCBQzCKvefxvN+2BY0Xmc1R6NHG8EYvg60NVVTjIgY0u9WEUBmpbuwfATWY250PuWZKVEyewa78+g+D59+DmrnOY51rGT221mQ7uDU/mzcCeJ3qhRZayLSRstufARFcR4P4YihoPM+zoJTNJWj30LE5Dw2lf01Qv5gPgLicd7G+z2V9X5qg76PU4Ng3gHqa7Qhq8eFnWEdzPZugVPFhfB1+HuOOmgU9JIAY0veg3RbcNx7i3fyKKjYMsMle479Bc1xmqwdva0TlqfeIWJEmMFB5X5dDCdNIYqEy1CeDwvJ+H+f0OEFtpnd7vB/vBBHOA6MnxXIAP+1yVlQ/mr09wUDgMgVePEs6RKIms/gl1VFPscFdAuqxot9jOoAxfFiuyy8kTCjPSnDVBn+IHYtvq4O5bjrUYnt2Dmh+UZTSOM43dGo9fu2hfmcRO5L6DJmRcNC2MtrFJqj9xkVqNl6Ra+ezTh4MoiocYPws7VyR+96YX4fx9xcwMBR9FyA0jfV8hsGv7GQdTaf6Zr7+5/ICNCgJB8UMp8n/j61w6Zfc3xTQUMCs5MC48GugcpVJL/P3OmnpHSoytmmEXfrJpZ/M+/iMcQ+6F0yRTSVlzY7usPdLkNKSPsrYfyroot+M/swHAexiEJgPrAFROOk5NUCNPTu1jXE2Mevz6ST9d4bBIxlRUPopae1OiimZ7uZM6eY86vSMiUCzqsYMwr75BYYjAWJoP8abOFAI+VkGA15F0Zx4sYtAPSk+y2E+X21MZMxD28hwXsLvpSFn8W7/BSor/456Bm4itxNb9O9iUBdqT3lhq9Fu0OcXPNrhXAD/a0QG0AGPQB+cLeNlGvVu9p+Oxvq8dt8H8T1uVeAxqnnULwBVwR6roixZ7E+cTYw7UBHzfLyUZyLRtW+wzdagqWxrdyqIIP+40pmgizMlSd8D4969Ds8YGW76bxDP9JMgDk7uZ7pf8HyQRQBuMgyTdB98uuIhKp3zPBPAW0CleZ4KZ4YDNvqBUszrQDn7a9Ce1O3ESZpRfA7tDt8t1p0HAdxWsBMSKUN6Ooi7sULxe6IOq3WkNFu/Gj30k4oMh8Jjp+6tIHL+c8ou1N2xiJQdOgvU3PFetS6drkGco9fJtUgq5WUQefyL6lqikvKTfLbdO4PSvmGX+pOk793oeaRsggciu+8EapDpD2o9/RI8nPOUMZIbP79CBOGsiPWfHBU5BMAdRj4yT4ATGGSuR0Dh0b05StaoW27TSe724kK0h8sCNLhwlYpEFmlTAlVlszuAv6p0TlGORGh4urewHdgHxFHShzmGEU9LDuI7GdydDIpoNwbwvELFfRIC69tBkT6/5OBSF3f8G0TjeLc6VzSPJhrAtbQM7szfQZyd9wJ4kr8XDrcswM3qpu9RPBoP9ToQdN+B97F3O2TkIFtdDLeLy322jDz1cyAC4nodgFrNqVms3lvzeeR67+yBUxPyoWhyhaQMti6cmlUpa3h6BRpSSUOwm1ivnkebMOuVEIBNBDVOW2Lw9oIe9lgWDodZdrscNOtpd6X7Sf23RGfqyKlJc643A0W2l/fZLkYJz2YxgC+AyvFtNqYMnBpbOg4gzspH0B7bk5e+6zNGf/8JUDuSSSn6XWuJ27zHoIazISxDLHcB9f94JMNGTHrZZoP8CRROXbuLQZoNNQZieYqi39slqDk9QwfVHWoAat6ewah8twKgRvblR/mazyvB5Pksh+WGvL5PJRxGQwaXIAsxv5Wy/1aBeDIngUYFIOMebKh5REHCSw6q47oANVfyNa9OeM9nBgxqEFP2vjGovcRDFkLvUAzfyXw2Qwkk5Hns5M3K6OSJvTqF3/uVmM9czT/7eAH7uGGs5YGg9NTLPeq7qedxz+I6PrfHFTisudCS7jjC8M0cpprEC+TVOFQVKAQbsNG7lSMoW4JypO9gI7iGCif6GUOqK0F9HH7L4cjbebPFlUdmlRZ7NEFMqayUFC7tcj1Wqj4TzYRSxjrwfYZ4DZuWNVxZgfuQZ3EZqAXA1YY+o4SkVA9EqPwciMOxJxv9N7N32+iyGaEpqzkieh+A6/nfv/Gz18Y+zLhWIzKUOo/sYl3GxIwM0O85tgBgrfkYMhvv0xwFfBOAvUDpunXVGJlOdWExny+/Ybu4QN13lDHVNSph7Xp9Jv0+Vy7n1+tZzw8B9ZrpVN/jdP0VjgZdC+K/3mkpwUdRnUKL9vxaHK2YCqoWagyj/LIfc3D7DPA2BfW5kQZ7cuiPBzUIk434FHtXD4BImy8aoLDXyiYvw8TcyDDe3c5jSQIEUQ2eczODYQoqRBo+ANQEbXEFHBHhlOl9Ng3U0G1bjgysC5oQPSXFNi5kw/48g5hHQZHWuwDM5wgNeth/spazVRQ7br+NALXP/3OH638QO1CrjPuURm1LQJykFwt8rnHPq8lrsgM/r1mgCPRotpeS4l8BakGxDFRJ+zCIM3MfRy66eS5yJu0C4iMujbFbETuiV6EduY4KjBCbQG0aqHmeNCJ8DSg9O0U5W3r9W6zjS0CFO0/yff2J/29WRgVlan9etLGPQO39R4C6HGIYlhb7qtor7COHJ3Rl2k5ysh1RhbltcQZ4Ah+OU1JIzxrUrE5JB7j9l68d8xlIxIGa1Zay5gj1L5DwUiIna/ErDdQs5X8rccb8H8nSqiJ1CbLqAAAAAElFTkSuQmCC") left center / contain no-repeat; filter: var(--logo-filter); }
.brand-div { width: 1px; height: 22px; background: var(--line-2); flex: none; }
.brand-name { font: 700 17px/1 var(--font-display); letter-spacing: -.02em; }
.brand-sub { font: 500 10.5px/1 var(--font-mono); color: var(--muted); text-transform: uppercase; letter-spacing: .09em; white-space: nowrap; }
.conn { display: inline-flex; align-items: center; gap: 7px; height: 28px; padding: 0 11px 0 10px; border-radius: 999px; background: var(--nav-hover); font-size: 12px; font-weight: 500; color: var(--muted); white-space: nowrap; margin-right: auto; margin-left: 4px; }
.conn::before { content: ""; width: 7px; height: 7px; border-radius: 50%; background: var(--c, var(--line-2)); box-shadow: 0 0 0 3px color-mix(in srgb, var(--c, var(--line-2)) 22%, transparent); flex: none; }
.conn.ok { --c: var(--ok); }
.conn.warn { --c: var(--warn); }
.conn.off { --c: var(--danger); }
.run { display: inline-flex; align-items: center; gap: 8px; height: 38px; padding: 0 5px 0 13px; border-radius: 999px; background: color-mix(in srgb, var(--ok) 11%, var(--surface)); border: 1px solid color-mix(in srgb, var(--ok) 30%, var(--line)); font-size: 12.5px; min-width: 0; box-shadow: var(--hl); }
.run .clock { font: 600 12.5px var(--font-mono); font-variant-numeric: tabular-nums; color: var(--ok); }
.run .linklike { color: var(--fg); max-width: 22ch; overflow: hidden; text-overflow: ellipsis; white-space: nowrap; }
.me { display: inline-flex; align-items: center; gap: 8px; height: 38px; padding: 0 14px 0 7px; border-radius: 999px; border: 1px solid var(--line-2); background: var(--surface); font-weight: 600; font-size: 13px; box-shadow: var(--hl), 0 1px 2px rgb(18 21 26 / .06); transition: transform .18s var(--ease-out), background-color .15s; }
.me:active { transform: scale(.96); }
@media (hover: hover) { .me:hover { background: var(--surface-2); } }
.banner { margin: 10px max(16px, env(safe-area-inset-right, 0px)) 0 max(16px, env(safe-area-inset-left, 0px)); }
.banner-in { max-width: 1640px; margin: 0 auto; display: flex; gap: 10px; align-items: center; padding: 10px 16px; border-radius: 18px; background: color-mix(in srgb, var(--warn) 11%, var(--surface)); border: 1px solid color-mix(in srgb, var(--warn) 28%, var(--line)); color: var(--fg); font-size: 13px; box-shadow: var(--hl); }

/* ---------- Ventana principal y panel lateral ---------- */
.wrap { max-width: 1672px; margin: 0 auto; padding: 14px max(16px, env(safe-area-inset-right, 0px)) 48px max(16px, env(safe-area-inset-left, 0px)); }
.dash-grid { display: grid; grid-template-columns: minmax(0, 1fr) 320px; gap: 16px; align-items: start; }
.ventana { min-width: 0; display: grid; gap: 18px; padding: 18px; border-radius: var(--r-panel); background: var(--window); border: 1px solid var(--glass-line); box-shadow: var(--hl), var(--shadow-panel); }
.dash-main { min-width: 0; display: grid; gap: 12px; }
.row { display: flex; flex-wrap: wrap; gap: 8px; align-items: center; }

/* Saludo con base 3D */
.hero { --c: var(--st-progreso); position: relative; overflow: hidden; display: grid; grid-template-columns: auto minmax(0, 1fr); gap: 22px; align-items: center; padding: 20px 26px 27px 18px; border-radius: var(--r-card); background: linear-gradient(118deg, color-mix(in oklab, var(--st-progreso) 15%, var(--surface)) 0%, color-mix(in oklab, var(--st-revision) 11%, var(--surface)) 58%, color-mix(in oklab, var(--st-terminado) 10%, var(--surface)) 100%); border: 1px solid var(--glass-line); box-shadow: inset 0 -7px 0 color-mix(in oklab, var(--st-progreso) 20%, transparent), var(--hl), 0 18px 40px -24px color-mix(in oklab, var(--st-progreso) 55%, transparent); }
.hero-art { width: 132px; height: 104px; transform-origin: 50% 100%; }
.hero-art svg { display: block; width: 100%; height: 100%; overflow: visible; }
.hero-tx { min-width: 0; display: grid; gap: 6px; justify-items: start; }
.hero-t { margin: 0; font: 700 clamp(21px, 2.1vw, 27px)/1.1 var(--font-display); letter-spacing: -.025em; }
.hero-s { margin: 0 0 6px; color: var(--fg-2); font-size: 14.5px; max-width: 62ch; }
.hero-s b { color: var(--fg); font-weight: 700; font-variant-numeric: tabular-nums; }
.hero-acc { margin-top: 2px; }
.hero-chip { position: absolute; top: 14px; right: 16px; display: inline-flex; align-items: center; gap: 8px; max-width: min(46%, 380px); height: 32px; padding: 0 12px 0 6px; border-radius: 999px; background: var(--glass); -webkit-backdrop-filter: blur(16px) saturate(170%); backdrop-filter: blur(16px) saturate(170%); border: 1px solid var(--glass-line); box-shadow: var(--hl), 0 10px 24px -14px rgb(18 21 26 / .45); font-size: 12px; color: var(--fg-2); transform-origin: 100% 0; }
.hero-chip .tx { min-width: 0; overflow: hidden; text-overflow: ellipsis; white-space: nowrap; }
.hero-chip b { color: var(--fg); font-weight: 600; }

/* Estados como KPIs */
.sum { display: grid; gap: 12px; }
.states { display: grid; grid-template-columns: repeat(5, minmax(0, 1fr)); gap: 12px; }
.kpi { --c: var(--muted); position: relative; display: grid; grid-template-columns: minmax(0, 1fr) auto; grid-template-areas: "ic ring" "l l" "n n" "d d"; align-items: start; gap: 0 8px; min-width: 0; padding: 14px 14px 13px; border-radius: 20px; text-align: left; border: 1px solid var(--glass-line); background: var(--surface); box-shadow: var(--hl), 0 14px 30px -18px color-mix(in oklab, var(--c) 55%, transparent), 0 2px 6px -2px rgb(18 21 26 / .07); transition: transform var(--dur-hover) var(--resorte-hover), box-shadow .3s var(--ease-out), background-color .2s; }
.kpi-ic { grid-area: ic; width: 38px; height: 38px; border-radius: var(--r-icon); display: grid; place-items: center; color: #fff; margin-bottom: 10px; background: linear-gradient(160deg, color-mix(in oklab, var(--c) 70%, #fff), var(--c) 72%); box-shadow: var(--clay), 0 8px 16px -8px color-mix(in oklab, var(--c) 80%, transparent); }
.kpi-ic .ic { width: 18px; height: 18px; stroke-width: 2; }
.kpi-ring { grid-area: ring; width: 32px; height: 32px; transform: rotate(-90deg); }
.kpi-ring circle { fill: none; stroke-width: 4; stroke-linecap: round; }
.kpi-ring .pista { stroke: var(--track); }
.kpi-ring .valor { stroke: var(--c); }
.kpi-l { grid-area: l; font-size: 12.5px; font-weight: 600; color: var(--muted); white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
.kpi-n { grid-area: n; font: 700 30px/1.08 var(--font-display); letter-spacing: -.035em; font-variant-numeric: tabular-nums; }
.kpi-d { grid-area: d; display: flex; align-items: center; gap: 4px; margin-top: 2px; font-size: 11.5px; color: var(--muted); white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
.kpi-d.sube { color: color-mix(in oklab, var(--c) 82%, var(--fg)); font-weight: 600; }
.kpi-d .ic { width: 12px; height: 12px; stroke-width: 2.4; }
.kpi[aria-pressed="true"] { background: color-mix(in oklab, var(--c) 8%, var(--surface)); box-shadow: 0 0 0 2px var(--c), var(--hl), 0 16px 34px -18px color-mix(in oklab, var(--c) 70%, transparent); }
.kpi:active { transform: scale(.98); transition-duration: 90ms; }
@media (hover: hover) { .kpi:hover { transform: translateY(-5px); box-shadow: var(--hl), 0 22px 40px -18px color-mix(in oklab, var(--c) 62%, transparent), 0 4px 10px -4px rgb(18 21 26 / .1); } .kpi[aria-pressed="true"]:hover { box-shadow: 0 0 0 2px var(--c), var(--hl), 0 22px 40px -18px color-mix(in oklab, var(--c) 70%, transparent); } }

/* Barra de herramientas */
.toolbar { display: flex; flex-wrap: wrap; gap: 10px; align-items: center; }
.search { flex: 1 1 240px; display: flex; align-items: center; gap: 9px; height: 40px; padding: 0 6px 0 14px; background: var(--surface); border: 1px solid var(--line); border-radius: 999px; color: var(--muted); min-width: 0; box-shadow: inset 0 1px 3px rgb(18 21 26 / .06); transition: border-color .15s, box-shadow .2s; }
.search:focus-within { border-color: var(--focus); box-shadow: 0 0 0 4px color-mix(in srgb, var(--focus) 16%, transparent); }
.search input { border: 0; outline: 0; background: transparent; flex: 1; min-width: 0; color: var(--fg); }
.search kbd { font: 600 11px/1 var(--font-mono); color: var(--muted); background: var(--surface-2); border: 1px solid var(--line); border-radius: 8px; padding: 5px 8px; }
.search:focus-within kbd { opacity: 0; }
.who-filter { display: flex; gap: 4px; align-items: center; }
.who-filter button { border: 0; background: none; padding: 2px; border-radius: 50%; opacity: .55; transition: opacity .15s, transform .18s var(--ease-out); }
.who-filter button:active { transform: scale(.92); }
.who-filter button[aria-pressed="true"] { opacity: 1; }
.who-filter button[aria-pressed="true"] .av { box-shadow: 0 0 0 2px var(--window), 0 0 0 4px var(--m); }
@media (hover: hover) { .who-filter button:hover { opacity: .9; transform: scale(1.05); } }
.seg { position: relative; isolation: isolate; display: inline-flex; gap: 2px; padding: 4px; border-radius: 999px; background: var(--surface-2); border: 1px solid var(--line); box-shadow: inset 0 1px 2px rgb(18 21 26 / .06); flex: none; }
.ind { position: absolute; left: 0; top: 0; z-index: 0; border-radius: 999px; background: var(--surface); box-shadow: var(--hl), 0 6px 16px -8px rgb(18 21 26 / .4), 0 1px 2px rgb(18 21 26 / .1); pointer-events: none; opacity: 0; }
.seg button { position: relative; z-index: 1; border: 0; background: none; height: 32px; padding: 0 14px; border-radius: 999px; display: inline-flex; align-items: center; gap: 6px; color: var(--muted); font-weight: 600; font-size: 12.5px; transition: color .25s var(--ease-out), background-color .15s, transform .15s var(--ease-out); }
.seg button[aria-pressed="true"] { color: var(--fg); }
.seg button:active { transform: scale(.95); }
@media (hover: hover) { .seg button:not([aria-pressed="true"]):hover { color: var(--fg-2); background: var(--nav-hover); } }

/* Tablero kanban */
.board-scroll { overflow-x: auto; margin: -6px -4px 0; padding: 6px 4px 8px; }
.board { display: grid; grid-template-columns: repeat(var(--cols, 5), minmax(200px, 1fr)); gap: 12px; }
.col { --c: var(--muted); display: flex; flex-direction: column; min-width: 0; min-height: 240px; border-radius: 24px; background: color-mix(in oklab, var(--c) 4%, var(--surface-2)); border: 1px solid var(--line); box-shadow: var(--hl); }
.col-h { display: flex; align-items: center; gap: 8px; padding: 13px 14px 8px; }
.col-h h3 { margin: 0; font: 700 13px var(--font-ui); letter-spacing: -.005em; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
.col-h .count { margin-left: auto; min-width: 24px; height: 22px; padding: 0 7px; border-radius: 999px; display: inline-grid; place-items: center; font: 600 11.5px/1 var(--font-mono); font-variant-numeric: tabular-nums; color: color-mix(in oklab, var(--c) 78%, var(--fg)); background: color-mix(in oklab, var(--c) 14%, var(--surface)); }
.col-h .hrs { font: 500 11px var(--font-mono); color: var(--muted); white-space: nowrap; }
.col-b { padding: 4px 8px 10px; display: grid; gap: 9px; align-content: start; flex: 1; border-radius: 0 0 24px 24px; transition: background-color .15s; }
.col-b.over { background: color-mix(in oklab, var(--c) 10%, transparent); outline: 2px dashed color-mix(in oklab, var(--c) 55%, transparent); outline-offset: -6px; }
.col-empty { margin: 0; padding: 18px 8px; text-align: center; color: var(--muted); font-size: 12.5px; }
.card { --c: var(--muted); position: relative; display: grid; gap: 8px; min-width: 0; padding: 12px 13px; border-radius: 18px; background: var(--surface); border: 1px solid var(--glass-line); box-shadow: var(--hl), 0 12px 26px -18px color-mix(in oklab, var(--c) 60%, transparent), 0 1px 3px rgb(18 21 26 / .07); cursor: pointer; transition: transform var(--dur-hover) var(--resorte-hover), box-shadow .3s var(--ease-out); }
.card:active { transform: scale(.98); transition-duration: 90ms; }
.card.dragging { opacity: .45; }
@media (hover: hover) { .card:hover { transform: translateY(-4px); box-shadow: var(--hl), 0 20px 38px -18px color-mix(in oklab, var(--c) 65%, transparent), 0 4px 10px -4px rgb(18 21 26 / .1); } }
.card-top { display: flex; align-items: flex-start; gap: 8px; }
.card-t { margin: 0; font: 600 14px/1.3 var(--font-ui); letter-spacing: -.005em; flex: 1; min-width: 0; overflow-wrap: anywhere; }
.card-d { margin: 0; color: var(--muted); font-size: 12.5px; display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden; }
.meta { display: flex; flex-wrap: wrap; align-items: center; gap: 6px 10px; font-size: 12px; color: var(--muted); }
.meta > span { display: inline-flex; align-items: center; gap: 5px; }
.card-time { display: grid; grid-template-columns: minmax(0, 1fr) auto; align-items: center; gap: 8px; font: 500 11.5px var(--font-mono); color: var(--muted); font-variant-numeric: tabular-nums; }

/* Lista */
.table-wrap { overflow-x: auto; border: 1px solid var(--glass-line); border-radius: var(--r-card); background: var(--surface); box-shadow: var(--hl), var(--shadow); }
table { width: 100%; border-collapse: collapse; min-width: 820px; }
th, td { text-align: left; padding: 11px 14px; border-bottom: 1px solid var(--line); vertical-align: middle; font-size: 13px; }
th { font: 600 11px var(--font-ui); text-transform: uppercase; letter-spacing: .07em; color: var(--muted); background: transparent; white-space: nowrap; }
tbody tr:last-child td { border-bottom: 0; }
tbody tr { cursor: pointer; transition: background-color .15s; }
tbody tr:hover { background: var(--row-hover); }
td.num { font: 500 12.5px var(--font-mono); font-variant-numeric: tabular-nums; white-space: nowrap; }
td .t { font-weight: 600; }
td .who { display: inline-flex; align-items: center; gap: 6px; white-space: nowrap; }

/* Panel lateral del equipo */
.side { min-width: 0; display: grid; align-content: start; padding: 6px; border-radius: 28px; background: var(--window); border: 1px solid var(--glass-line); box-shadow: var(--hl), var(--shadow-panel); transform-origin: 50% 100%; }
.sec { padding: 12px 10px 8px; min-width: 0; }
.sec + .sec { border-top: 1px solid var(--line); }
.sec > h2 { margin: 0 0 8px; padding: 0 4px; font: 700 13px var(--font-ui); letter-spacing: -.005em; display: flex; align-items: center; gap: 9px; }
.sec > h2 .badge, .sec > h2 .tot { margin-left: auto; }
.sec > h2 .tot { font: 700 17px var(--font-display); letter-spacing: -.02em; color: var(--fg); font-variant-numeric: tabular-nums; }
.spark { display: block; width: 100%; height: 44px; margin: 0 0 8px; overflow: visible; }
.spark .linea { fill: none; stroke: var(--st-progreso); stroke-width: 2.2; stroke-linecap: round; stroke-linejoin: round; }
.spark .area { fill: url(#sparkFill); }
.spark .hoy { fill: var(--surface); stroke: var(--st-progreso); stroke-width: 2; }
.spark-dias { display: grid; grid-template-columns: repeat(7, 1fr); margin: -4px 0 10px; font: 500 10px var(--font-mono); color: var(--muted); text-align: center; }
.spark-dias .hoy { color: var(--fg); font-weight: 700; }
.week { display: grid; gap: 8px; align-content: start; }
.week-rows { display: grid; gap: 7px; padding: 0 4px; }
.week-row { display: grid; grid-template-columns: 20px minmax(0, 1fr) 52px; align-items: center; gap: 9px; }
.bar { height: 7px; border-radius: 999px; background: var(--track); overflow: hidden; }
.bar i { display: block; height: 100%; border-radius: 999px; background: linear-gradient(90deg, color-mix(in oklab, var(--m) 70%, #fff), var(--m)); min-width: 0; transition: width .6s var(--ease-expo); }
.week-row .v { text-align: right; font: 500 11.5px var(--font-mono); color: var(--muted); font-variant-numeric: tabular-nums; }
.plist { list-style: none; margin: 0; padding: 0; display: grid; gap: 1px; }
.plist li { position: relative; padding: 8px 8px; border-radius: 14px; display: grid; grid-template-columns: 22px minmax(0, 1fr) auto; gap: 9px; align-items: start; font-size: 12.5px; cursor: pointer; transition: background-color .15s, transform .15s var(--ease-out); }
.plist li:active { transform: scale(.97); }
@media (hover: hover) { .plist li:hover { background: var(--nav-hover); } }
.plist li.vacio { cursor: default; display: block; color: var(--muted); }
.plist li.vacio:hover { background: none; }
.plist li.vacio:active { transform: none; }
.plist .tx { min-width: 0; overflow-wrap: anywhere; }
.plist .tx b { font-weight: 600; }
.plist .sub { color: var(--muted); font-size: 11.5px; }
.plist .r { font: 500 11.5px var(--font-mono); color: var(--muted); white-space: nowrap; font-variant-numeric: tabular-nums; }

/* ---------- Detalle de proyecto ---------- */
.detail { position: fixed; inset: 0; z-index: 30; background: var(--bg); display: flex; flex-direction: column; gap: 12px; padding: calc(env(safe-area-inset-top, 0px) + 12px) max(12px, env(safe-area-inset-right, 0px)) calc(env(safe-area-inset-bottom, 0px) + 12px) max(12px, env(safe-area-inset-left, 0px)); }
.d-head { display: flex; flex-wrap: wrap; align-items: center; gap: 8px 12px; padding: 8px 10px; border-radius: 24px; background: var(--glass); -webkit-backdrop-filter: blur(20px) saturate(180%); backdrop-filter: blur(20px) saturate(180%); border: 1px solid var(--glass-line); box-shadow: var(--hl), var(--shadow-panel); }
.d-name { font: 700 21px/1.2 var(--font-display); letter-spacing: -.025em; border: 1px solid transparent; background: transparent; border-radius: 12px; padding: 5px 9px; min-width: 0; flex: 1 1 240px; color: var(--fg); transition: border-color .15s, background-color .15s; }
.d-name:hover { border-color: var(--line); }
.d-name:focus { border-color: var(--focus); outline: none; background: var(--surface); }
.d-ctrls { display: flex; flex-wrap: wrap; align-items: center; gap: 8px; }
.ctl { position: relative; display: inline-flex; align-items: center; gap: 7px; height: 34px; padding: 0 10px 0 11px; border: 1px solid var(--line-2); border-radius: 999px; background: var(--surface); font-weight: 600; font-size: 12.5px; box-shadow: var(--hl); }
.ctl select { border: 0; background: transparent; font-weight: 600; outline: none; padding-right: 2px; max-width: 150px; }
.ctl:focus-within { border-color: var(--focus); }
.ctl-estado { background: color-mix(in srgb, var(--c, var(--muted)) 12%, var(--surface)); border-color: color-mix(in srgb, var(--c, var(--muted)) 40%, var(--line)); transition: background-color .3s, border-color .3s; }
.d-due { font-size: 12.5px; color: var(--muted); }
.d-body { flex: 1; min-height: 0; display: grid; grid-template-columns: minmax(0, 1fr) 420px; gap: 12px; }
.detail.expand .d-body { grid-template-columns: minmax(0, 1fr); }
.detail.expand .desk, .detail.demo .desk, .detail.demo .d-ctrls { display: none; }
.detail.demo .d-body { grid-template-columns: minmax(0, 1fr); }
.stage { display: flex; flex-direction: column; min-width: 0; min-height: 0; position: relative; border-radius: 28px; overflow: hidden; background: var(--surface); border: 1px solid var(--glass-line); box-shadow: var(--hl), var(--shadow-panel); }
.v-bar { display: flex; flex-wrap: wrap; gap: 8px; align-items: center; padding: 9px 10px 9px 12px; background: var(--surface); border-bottom: 1px solid var(--line); }
.addr { display: flex; align-items: center; gap: 7px; flex: 1 1 200px; min-width: 0; height: 34px; padding: 0 6px 0 12px; background: var(--surface-2); border: 1px solid var(--line); border-radius: 999px; color: var(--muted); box-shadow: inset 0 1px 2px rgb(18 21 26 / .05); }
.addr:focus-within { border-color: var(--focus); }
.addr select { border: 0; background: transparent; font: 500 12.5px var(--font-mono); color: var(--fg); min-width: 0; flex: 1; outline: 0; height: 30px; }
.seg-sm { padding: 3px; }
.seg-sm button { height: 28px; padding: 0 11px; }
.zoom { font: 500 11.5px var(--font-mono); color: var(--muted); min-width: 4ch; text-align: right; font-variant-numeric: tabular-nums; }
.probs { color: var(--warn); border-color: color-mix(in srgb, var(--warn) 45%, var(--line)); }
.probs.err { color: var(--danger); border-color: color-mix(in srgb, var(--danger) 45%, var(--line)); }
.v-stage { flex: 1; min-height: 0; position: relative; overflow: hidden; background-color: var(--stage); background-image: radial-gradient(var(--stage-dot) 1px, transparent 1.3px); background-size: 16px 16px; }
.dev { position: absolute; overflow: hidden; background: #fff; border: 0 solid var(--bezel); box-shadow: var(--shadow-lg); }
.dev iframe { position: absolute; top: 0; left: 0; border: 0; background: #fff; transform-origin: 0 0; display: block; }
.dev-escritorio { border-radius: 12px; }
.dev-tablet { border-radius: 26px; }
.dev-movil { border-radius: 40px; }
.dev-libre { box-shadow: none; border-radius: 0; }
.v-msg { position: absolute; inset: 0; display: grid; place-items: center; padding: 24px; text-align: center; z-index: 2; }
.v-card { background: var(--surface); border: 1px solid var(--glass-line); border-radius: var(--r-card); padding: 24px 26px; max-width: 440px; display: grid; gap: 10px; justify-items: center; box-shadow: var(--hl), var(--shadow-lg); }
.v-card h3 { margin: 0; font: 700 17px var(--font-display); letter-spacing: -.02em; }
.v-card p { margin: 0; color: var(--fg-2); font-size: 13px; }
.spinner { width: 22px; height: 22px; border-radius: 50%; border: 2.5px solid var(--line-2); border-top-color: var(--fg); animation: giro .8s linear infinite; }
@keyframes giro { to { transform: rotate(360deg); } }
.v-pop { position: absolute; z-index: 5; right: 12px; top: 58px; width: min(480px, calc(100% - 24px)); max-height: 60%; overflow: auto; background: var(--surface); border: 1px solid var(--line); border-radius: 20px; box-shadow: var(--shadow-lg); padding: 14px 16px; display: grid; gap: 8px; font-size: 12.5px; transform-origin: 100% 0; }
.v-pop h4 { margin: 0; font: 700 13px var(--font-ui); }
.v-pop ul { margin: 0; padding: 0; list-style: none; display: grid; gap: 6px; }
.v-pop li { display: grid; grid-template-columns: 16px minmax(0, 1fr); gap: 8px; overflow-wrap: anywhere; }
.v-pop li small { color: var(--muted); }
.demo-tag { display: none; }
.detail.demo .demo-tag { display: inline-flex; }

.desk { display: flex; flex-direction: column; min-height: 0; min-width: 0; border-radius: 28px; overflow: hidden; background: var(--surface); border: 1px solid var(--glass-line); box-shadow: var(--hl), var(--shadow-panel); }
.tabs { position: relative; isolation: isolate; display: flex; gap: 0; margin: 10px 8px 0; padding: 4px; border-radius: 999px; background: var(--surface-2); border: 1px solid var(--line); overflow-x: auto; flex: none; scrollbar-width: none; }
.tabs::-webkit-scrollbar { display: none; }
.tab { position: relative; z-index: 1; flex: 1 0 auto; justify-content: center; border: 0; background: none; height: 32px; padding: 0 9px; border-radius: 999px; font-weight: 600; font-size: 12px; color: var(--muted); white-space: nowrap; display: inline-flex; gap: 6px; align-items: center; transition: color .25s var(--ease-out), background-color .15s, transform .15s var(--ease-out); }
.tab:active { transform: scale(.95); }
.tab[aria-selected="true"] { color: var(--fg); }
@media (hover: hover) { .tab:not([aria-selected="true"]):hover { color: var(--fg-2); background: var(--nav-hover); } }
.tab .n { font: 600 10px/1 var(--font-mono); background: var(--surface); border-radius: 999px; padding: 3px 6px; color: var(--fg-2); box-shadow: inset 0 0 0 1px var(--line); font-variant-numeric: tabular-nums; }
.tab-panel { flex: 1; min-height: 0; overflow-y: auto; padding: 14px; display: grid; gap: 14px; align-content: start; }
.sec-t { margin: 0; font: 700 11.5px var(--font-ui); text-transform: uppercase; letter-spacing: .08em; color: var(--muted); display: flex; align-items: center; gap: 8px; }
.sec-t .n { margin-left: auto; text-transform: none; letter-spacing: 0; font: 500 11.5px var(--font-mono); }

/* Notas como burbujas: crecen desde su esquina */
.composer { display: grid; gap: 8px; }
.composer .row { justify-content: space-between; }
.notes { display: grid; gap: 10px; }
.nota { --m: var(--muted); justify-self: start; width: min(100%, 92%); padding: 10px 12px; display: grid; gap: 6px; background: var(--surface-2); border: 1px solid var(--line); border-radius: 18px 18px 18px 6px; transform-origin: 0% 100%; }
.nota.mia { justify-self: end; background: color-mix(in oklab, var(--m) 9%, var(--surface)); border-color: color-mix(in oklab, var(--m) 24%, var(--line)); border-radius: 18px 18px 6px 18px; transform-origin: 100% 100%; }
.nota.resuelta { opacity: .74; }
.nota.resuelta .nota-t { color: var(--muted); }
.nota-h { display: flex; align-items: center; gap: 8px; flex-wrap: wrap; font-size: 12.5px; }
.nota-h b { font-weight: 600; }
.nota-h time { color: var(--muted); font-size: 12px; }
.ctx { margin-left: auto; border: 1px solid var(--line-2); background: var(--surface); border-radius: 999px; padding: 2px 9px; font: 500 11px var(--font-mono); color: var(--fg-2); max-width: 100%; overflow: hidden; text-overflow: ellipsis; white-space: nowrap; transition: border-color .15s, color .15s; }
.ctx:hover { border-color: var(--focus); color: var(--fg); }
.nota-t { margin: 0; white-space: pre-wrap; overflow-wrap: anywhere; font-size: 13.5px; }
.nota-f { display: flex; align-items: center; gap: 12px; }
.nota-f .linklike { color: var(--muted); font-weight: 500; font-size: 12px; }
.nota-f .linklike:hover { color: var(--danger); }
.empty-small { margin: 0; padding: 18px; text-align: center; color: var(--muted); font-size: 12.5px; border: 1px dashed var(--line-2); border-radius: 18px; }

.timer { display: grid; gap: 10px; padding: 16px; border-radius: 20px; background: var(--surface-2); border: 1px solid var(--line); box-shadow: var(--hl); }
.timer .clock-big { font: 600 32px/1 var(--font-mono); font-variant-numeric: tabular-nums; letter-spacing: -.03em; }
.timer.corriendo { border-color: color-mix(in srgb, var(--ok) 40%, var(--line)); background: color-mix(in srgb, var(--ok) 8%, var(--surface)); box-shadow: var(--hl), 0 14px 30px -20px color-mix(in srgb, var(--ok) 70%, transparent); }
.timer.corriendo .clock-big { color: var(--ok); }
.timer p { margin: 0; font-size: 12.5px; color: var(--fg-2); }
.totals { display: grid; grid-template-columns: 1fr 1fr; gap: 10px; }
.stat { border: 1px solid var(--line); border-radius: 16px; padding: 11px 13px; display: grid; gap: 3px; background: var(--surface); box-shadow: var(--hl); }
.stat span { font-size: 11.5px; color: var(--muted); font-weight: 600; }
.stat b { font: 700 19px var(--font-display); letter-spacing: -.02em; font-variant-numeric: tabular-nums; }
.per { display: grid; gap: 7px; }
.time-form { display: grid; grid-template-columns: 96px minmax(0, 1fr); gap: 8px; }
.time-form .full { grid-column: 1 / -1; }
.entries { list-style: none; margin: 0; padding: 0; display: grid; gap: 2px; }
.entries li { display: grid; grid-template-columns: 22px minmax(0, 1fr) auto auto; gap: 8px; align-items: center; padding: 8px 6px; border-radius: 12px; font-size: 12.5px; transition: background-color .15s; }
.entries li:hover { background: var(--row-hover); }
.entries .dur { font: 600 12px var(--font-mono); font-variant-numeric: tabular-nums; }
.entries .sub { color: var(--muted); font-size: 11.5px; overflow-wrap: anywhere; }
.x-btn { border: 0; background: none; color: var(--muted); padding: 4px; border-radius: 999px; display: inline-grid; transition: color .15s, background-color .15s, transform .15s var(--ease-out); }
.x-btn:hover { color: var(--danger); background: var(--sunken); }
.x-btn:active { transform: scale(.9); }

.kv { display: grid; grid-template-columns: auto minmax(0, 1fr); gap: 7px 14px; font-size: 12.5px; margin: 0; }
.kv dt { color: var(--muted); }
.kv dd { margin: 0; overflow-wrap: anywhere; }
.danger-zone { border: 1px solid color-mix(in srgb, var(--danger) 30%, var(--line)); background: color-mix(in srgb, var(--danger) 4%, var(--surface)); border-radius: 18px; padding: 13px; display: grid; gap: 8px; }
.danger-zone p { margin: 0; font-size: 12.5px; color: var(--fg-2); }
.versions, .acts, .files { list-style: none; margin: 0; padding: 0; display: grid; }
.versions li { display: grid; grid-template-columns: 40px minmax(0, 1fr) auto; gap: 10px; align-items: center; padding: 9px 6px; border-radius: 14px; font-size: 12.5px; transition: background-color .15s; }
.versions li:hover { background: var(--row-hover); }
.versions .vn { font: 700 12px var(--font-mono); display: inline-grid; place-items: center; height: 26px; border-radius: 999px; background: var(--surface-2); box-shadow: inset 0 0 0 1px var(--line); }
.versions .sub { color: var(--muted); font-size: 11.5px; }
.versions li.actual .vn { background: color-mix(in srgb, var(--ok) 14%, var(--surface)); color: color-mix(in srgb, var(--ok) 80%, var(--fg)); box-shadow: inset 0 0 0 1px color-mix(in srgb, var(--ok) 35%, transparent); }
.acts li { display: grid; grid-template-columns: 22px minmax(0, 1fr); gap: 8px; padding: 7px 2px; font-size: 12.5px; }
.acts .sub { color: var(--muted); font-size: 11.5px; }
.files li { display: grid; grid-template-columns: minmax(0, 1fr) auto; gap: 10px; padding: 6px 6px; border-radius: 10px; font: 12px var(--font-mono); align-items: center; }
.files li:not(.dir):hover { background: var(--row-hover); }
.files li.dir { padding-top: 12px; font-weight: 600; color: var(--muted); }
.files li .sz { color: var(--muted); font-variant-numeric: tabular-nums; }
.files .linklike { font: 500 12px var(--font-mono); overflow-wrap: anywhere; }

/* ---------- Ventanas, menú, avisos ---------- */
.modal { position: fixed; inset: 0; z-index: 50; display: grid; place-items: center; padding: max(16px, env(safe-area-inset-top, 0px)) max(16px, env(safe-area-inset-right, 0px)) max(16px, env(safe-area-inset-bottom, 0px)) max(16px, env(safe-area-inset-left, 0px)); background: rgb(9 11 15 / .42); -webkit-backdrop-filter: blur(6px); backdrop-filter: blur(6px); }
.sheet { width: min(660px, 100%); max-height: 100%; overflow: auto; background: var(--surface); border: 1px solid var(--glass-line); border-radius: 28px; box-shadow: var(--hl), var(--shadow-lg); display: flex; flex-direction: column; }
.sheet-sm { width: min(460px, 100%); }
.sheet-h { display: flex; align-items: center; gap: 10px; padding: 20px 22px 4px; }
.sheet-h h2 { margin: 0; font: 700 20px var(--font-display); letter-spacing: -.025em; margin-right: auto; }
.sheet-b { padding: 10px 22px 18px; display: grid; gap: 14px; }
.sheet-f { display: flex; align-items: center; gap: 10px; justify-content: flex-end; flex-wrap: wrap; padding: 13px 22px; border-top: 1px solid var(--line); position: sticky; bottom: 0; background: var(--surface); }
.sheet-f .estado { margin-right: auto; font-size: 12.5px; color: var(--muted); min-width: 0; flex: 1 1 160px; display: grid; gap: 6px; }
.drop { display: grid; place-items: center; gap: 6px; text-align: center; padding: 26px 16px; border: 1.5px dashed var(--line-2); border-radius: 22px; background: var(--surface-2); cursor: pointer; color: var(--fg-2); transition: border-color .15s, background-color .15s, transform .2s var(--ease-out); }
.drop:hover, .drop.over { border-color: var(--focus); background: color-mix(in srgb, var(--focus) 7%, var(--surface)); }
.drop.over { transform: scale(1.01); }
.drop:focus-within { outline: 2px solid var(--focus); outline-offset: 2px; }
.drop strong { font-size: 14px; color: var(--fg); }
.drop .ic { width: 22px; height: 22px; color: var(--muted); }
.zipcard { border: 1px solid var(--line); border-radius: 18px; padding: 13px 15px; display: grid; gap: 8px; background: var(--surface); box-shadow: var(--hl); }
.zipcard .zt { display: flex; align-items: center; gap: 8px; font-weight: 600; overflow-wrap: anywhere; }
.zipcard .zs { font: 500 12px var(--font-mono); color: var(--muted); }
.warns { margin: 0; padding-left: 18px; font-size: 12px; color: var(--warn); display: grid; gap: 2px; }
.who-pick { display: flex; flex-wrap: wrap; gap: 6px; }
.who-pick label { --m: var(--muted); position: relative; display: inline-flex; align-items: center; gap: 6px; padding: 3px 12px 3px 3px; border: 1px solid var(--line-2); border-radius: 999px; font-weight: 600; font-size: 12.5px; cursor: pointer; transition: border-color .15s, background-color .15s, transform .15s var(--ease-out); }
.who-pick label:active { transform: scale(.96); }
.who-pick input { position: absolute; opacity: 0; pointer-events: none; }
.who-pick label:has(input:checked) { border-color: var(--m); background: color-mix(in srgb, var(--m) 12%, var(--surface)); }
.who-pick label:has(input:focus-visible) { outline: 2px solid var(--focus); outline-offset: 2px; }
.progress { height: 6px; border-radius: 999px; background: var(--track); overflow: hidden; }
.progress i { display: block; height: 100%; width: 0; border-radius: 999px; background: var(--focus); transition: width .25s var(--ease-out); }
body.con-login { overflow: hidden; }
.login { position: fixed; inset: 0; z-index: 70; overflow-y: auto; display: grid; place-items: center; background: radial-gradient(1200px 600px at 20% 0%, color-mix(in oklab, var(--st-progreso) 10%, transparent), transparent 70%), radial-gradient(900px 500px at 100% 100%, color-mix(in oklab, var(--st-revision) 9%, transparent), transparent 70%), var(--bg); padding: max(16px, env(safe-area-inset-top, 0px)) max(16px, env(safe-area-inset-right, 0px)) max(16px, env(safe-area-inset-bottom, 0px)) max(16px, env(safe-area-inset-left, 0px)); }
.login-card { width: min(410px, 100%); background: var(--surface); border: 1px solid var(--glass-line); border-radius: 30px; box-shadow: var(--hl), var(--shadow-lg); padding: 32px 28px 24px; display: grid; gap: 16px; }
.login-card .logo { height: 32px; width: 162px; margin-bottom: 6px; }
.login-card h1 { margin: 0 0 3px; font: 700 23px var(--font-display); letter-spacing: -.03em; }
.login-card p { margin: 0; color: var(--fg-2); font-size: 13px; }
.login-card .btn-ink { height: 42px; }
.login-err { color: var(--danger); font-size: 12.5px; font-weight: 600; min-height: 1.2em; }
.login-err:empty { display: none; }
.login-foot { font-size: 12px; color: var(--muted) !important; }
.pass { position: relative; display: block; }
.pass .input { padding-right: 44px; }
.pass .btn { position: absolute; right: 4px; top: 4px; color: var(--muted); box-shadow: none; }
.setup { border: 1px dashed var(--line-2); border-radius: 18px; padding: 12px; display: grid; gap: 10px; }
.menu { position: fixed; z-index: 45; min-width: 250px; padding: 6px; display: grid; border-radius: 20px; background: color-mix(in srgb, var(--surface) 88%, transparent); -webkit-backdrop-filter: blur(24px) saturate(180%); backdrop-filter: blur(24px) saturate(180%); border: 1px solid var(--glass-line); box-shadow: var(--hl), var(--shadow-lg); transform-origin: 100% 0; }
.menu .who { display: flex; gap: 10px; align-items: center; padding: 8px 10px 10px; margin-bottom: 4px; border-bottom: 1px solid var(--line); font-size: 13px; }
.menu button { display: flex; align-items: center; gap: 9px; border: 0; background: none; padding: 10px 10px; border-radius: 13px; text-align: left; font-size: 13px; font-weight: 500; color: var(--fg); transition: background-color .15s, transform .15s var(--ease-out); }
.menu button:hover, .menu button:focus-visible { background: var(--nav-hover); }
.menu button:active { transform: scale(.97); }
.accs { list-style: none; margin: 0; padding: 0; display: grid; }
.accs li { display: grid; grid-template-columns: 26px minmax(0, 1fr) auto; gap: 10px; align-items: center; padding: 10px 2px; border-bottom: 1px solid var(--line); font-size: 13px; }
.accs li:last-child { border-bottom: 0; }
.accs .sub { color: var(--muted); font-size: 11.5px; }
.secret { display: flex; align-items: center; gap: 8px; padding: 8px 8px 8px 14px; border-radius: 999px; background: var(--surface-2); border: 1px dashed var(--line-2); font: 600 14px var(--font-mono); letter-spacing: .02em; overflow-wrap: anywhere; }
.secret .v { flex: 1; min-width: 0; user-select: all; }
.toasts { position: fixed; right: max(16px, env(safe-area-inset-right, 0px)); bottom: calc(16px + env(safe-area-inset-bottom, 0px)); z-index: 80; display: grid; gap: 8px; width: min(400px, calc(100% - 32px)); }
.toast { background: var(--ink); color: var(--on-ink); border-radius: 20px; padding: 11px 10px 11px 16px; box-shadow: inset 0 1px 0 rgb(255 255 255 / .14), var(--shadow-lg); display: flex; gap: 10px; align-items: flex-start; font-size: 13px; transform-origin: 100% 100%; }
.toast .tx { flex: 1; min-width: 0; overflow-wrap: anywhere; }
.toast a { color: inherit; font-weight: 700; display: block; margin-top: 3px; }
.toast button { border: 0; background: none; color: inherit; opacity: .7; padding: 3px; border-radius: 999px; display: inline-grid; }
.toast button:hover { opacity: 1; background: rgb(255 255 255 / .12); }
.skel { height: 260px; border-radius: 24px; background: linear-gradient(90deg, var(--surface-2), var(--sunken), var(--surface-2)); background-size: 200% 100%; animation: brillo 1.4s linear infinite; }
@keyframes brillo { to { background-position: -200% 0; } }
.kpi-skel, .sec-skel { border-radius: 20px; border: 1px solid var(--glass-line); background: linear-gradient(90deg, var(--surface), var(--surface-2), var(--surface)); background-size: 200% 100%; animation: brillo 1.4s linear infinite; }
.kpi-skel { min-height: 124px; }
.sec-skel { height: 440px; margin: 4px; border-radius: 24px; }
.capa-fantasma { position: fixed; inset: 0; z-index: 31; pointer-events: none; overflow: hidden; }
.fantasma { z-index: 1; }

/* ---------- Accesibilidad: menos movimiento, menos transparencia, más contraste ---------- */
@media (prefers-reduced-motion: reduce) {
  .live::before, .skel, .kpi-skel, .sec-skel { animation: none; }
  .kpi-ring .valor, .spark .linea, .spark .area, .meter i, .bar i, .progress i { transition: none !important; }
  .spinner { animation-duration: 2.4s; }
  .btn, .me, .kpi, .card, .seg button, .tab, .plist li, .who-filter button, .x-btn, .menu button, .drop, .who-pick label { transition-property: background-color, color, border-color, box-shadow, opacity !important; }
  .btn:hover, .btn:active, .me:active, .kpi:hover, .kpi:active, .card:hover, .card:active, .seg button:active, .tab:active, .plist li:active, .who-filter button:hover, .who-filter button:active, .drop.over { transform: none !important; }
}
@media (prefers-reduced-transparency: reduce) {
  .top-in, .d-head, .hero-chip, .menu { background: var(--surface); -webkit-backdrop-filter: none; backdrop-filter: none; }
  .modal { -webkit-backdrop-filter: none; backdrop-filter: none; background: rgb(9 11 15 / .6); }
}
@media (prefers-contrast: more) {
  :root { --line: #A9B1BD; --line-2: #8B95A3; --glass-line: #A9B1BD; }
  .top-in, .d-head, .hero-chip, .menu { background: var(--surface); }
}

/* ---------- Pantallas medianas y pequeñas ---------- */
@media (max-width: 1360px) { .seg-sm button > span { display: none; } .seg-sm button { padding: 0 10px; } }
@media (max-width: 1279px) {
  .dash-grid { grid-template-columns: minmax(0, 1fr); }
  .side { grid-template-columns: repeat(auto-fit, minmax(260px, 1fr)); transform-origin: 50% 0; }
  .sec + .sec { border-top: 0; }
}
@media (max-width: 1100px) { .states { grid-template-columns: repeat(3, minmax(0, 1fr)); } }
@media (max-width: 1023px) {
  .detail { display: block; overflow-y: auto; }
  .d-head { position: sticky; top: 0; z-index: 3; }
  .d-body { display: block; margin-top: 12px; }
  .stage { height: 72vh; height: 72dvh; min-height: 440px; }
  .detail.expand .stage { height: calc(100vh - 96px); height: calc(100dvh - 96px); }
  .desk { margin-top: 12px; min-height: 60vh; }
  .tab-panel { overflow: visible; }
}
@media (max-width: 860px) {
  .brand-sub { display: none; }
  .conn .t { display: none; }
  .conn { padding: 0 9px; }
  .hero { grid-template-columns: minmax(0, 1fr); padding: 18px 18px 25px; }
  .hero-art { display: none; }
  .hero-chip { position: static; max-width: 100%; justify-self: start; order: -1; }
  .ventana { padding: 12px; border-radius: 26px; gap: 14px; }
}
@media (max-width: 560px) {
  .top { margin-inline: 10px; }
  .top-in { padding: 6px 6px 6px 14px; gap: 8px; }
  .wrap { padding-inline: 10px; }
  .ventana { padding: 10px; border-radius: 24px; }
  .states { grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 10px; }
  .states > :last-child:nth-child(odd) { grid-column: span 2; }
  .kpi-n { font-size: 26px; }
  .grid2 { grid-template-columns: minmax(0, 1fr); }
  .top-in .btn-label { display: none; }
  .logo { height: 18px; width: 91px; }
  .brand { gap: 9px; }
  .brand-div { height: 18px; }
  .brand-name { font-size: 15px; }
  .me .nm { display: none; }
  .me { padding: 0 6px; }
  .run .linklike { display: none; }
  .zoom { display: none; }
  .detail { padding-inline: 8px; }
  .search kbd { display: none; }
}

.col-h .hrs { margin-left: auto; }
.col-h .hrs + .count { margin-left: 0; }
#heroExtra { display: contents; }
#tablero.retirado { visibility: hidden; }
.ha-brillos { transform-box: fill-box; transform-origin: 50% 100%; }
.kpi-ring .valor { transition: stroke-dasharray .6s var(--ease-expo); }
.spark .linea, .spark .area { transition: d .6s var(--ease-expo); }
/* Los colores de estado van al final: así ganan sobre el valor por defecto de cada componente. */
.st-pendiente { --c: var(--st-pendiente); }
.st-progreso { --c: var(--st-progreso); }
.st-revision { --c: var(--st-revision); }
.st-ajustes { --c: var(--st-ajustes); }
.st-terminado { --c: var(--st-terminado); }

/* =====================================================================
   CRM: secciones Clientes y Ventas, ficha del cliente, mensajes y plantillas
   ===================================================================== */
/* Navegación entre secciones: la misma píldora que viaja en el resto del panel */
.nav-sec { margin-left: 6px; }
.nav-sec button { height: 30px; padding: 0 13px; }
.nav-sec .nb { min-width: 18px; height: 18px; padding: 0 5px; border-radius: 999px; display: inline-grid; place-items: center; font: 700 10px/1 var(--font-mono); font-variant-numeric: tabular-nums; color: #fff; background: var(--danger); box-shadow: 0 0 0 2px var(--surface-2); }
.seccion[hidden] { display: none !important; }
.seccion.retirado { visibility: hidden; }

/* Cabecera de sección */
.crm-head { display: flex; flex-wrap: wrap; align-items: center; gap: 12px 16px; padding: 4px 4px 0 6px; }
.crm-head-tx { flex: 1 1 320px; min-width: 0; display: grid; gap: 4px; }
.crm-t { margin: 0; font: 700 clamp(21px, 2.1vw, 27px)/1.1 var(--font-display); letter-spacing: -.025em; }
.crm-s { margin: 0; color: var(--fg-2); font-size: 14px; max-width: 70ch; }
.crm-s b { color: var(--fg); font-weight: 700; font-variant-numeric: tabular-nums; }
.states-4 { grid-template-columns: repeat(4, minmax(0, 1fr)); }
.kpi-est { cursor: default; }
.kpi-est .kpi-d { white-space: normal; }
@media (hover: hover) { .kpi-est:hover { transform: none; box-shadow: var(--hl), var(--shadow); } }
.kpi-est:active { transform: none; }
.kpi-n small { font: 600 15px var(--font-display); letter-spacing: -.01em; color: var(--muted); margin-left: 2px; }

/* Colores por tipo de cliente, etapa de venta y tipo de contacto */
.tipo-prospecto { --c: var(--st-progreso); }
.tipo-cliente { --c: var(--st-terminado); }
.tipo-inactivo { --c: var(--st-pendiente); }
.et-nuevo { --c: var(--st-pendiente); }
.et-contactado { --c: var(--st-progreso); }
.et-propuesta { --c: var(--st-revision); }
.et-negociacion { --c: var(--st-ajustes); }
.et-ganado { --c: var(--st-terminado); }
.et-perdido { --c: var(--danger); }
.ti-llamada { --c: var(--st-progreso); }
.ti-reunion { --c: var(--st-revision); }
.ti-whatsapp { --c: var(--st-terminado); }
.ti-correo { --c: var(--st-ajustes); }
.ti-nota { --c: var(--st-pendiente); }
.ti-sistema { --c: var(--fg-2); }
.ti-portal { --c: var(--m5); }

/* Avatar de cliente: cuadrado redondeado, para no confundirlo con el equipo */
.av-cli { border-radius: 9px; font-weight: 700; letter-spacing: -.02em; }
.av-cli.av-sm { border-radius: 7px; }
.av-cli.av-lg { border-radius: 15px; width: 52px; height: 52px; font-size: 18px; }

/* Lista de clientes */
.cli-lista { display: grid; gap: 0; border: 1px solid var(--glass-line); border-radius: var(--r-card); background: var(--surface); box-shadow: var(--hl), var(--shadow); overflow: hidden; }
.cli, .cli-cab { display: grid; grid-template-columns: minmax(0, 2.3fr) 104px minmax(0, 1fr) 46px minmax(0, 1fr) minmax(0, 1.25fr) minmax(0, 1fr); gap: 12px; align-items: center; padding: 11px 16px; }
.cli-cab { font: 600 11px var(--font-ui); text-transform: uppercase; letter-spacing: .07em; color: var(--muted); border-bottom: 1px solid var(--line); padding-block: 10px; }
.cli { position: relative; cursor: pointer; border-bottom: 1px solid var(--line); transition: background-color .15s; font-size: 13px; }
.cli:last-child { border-bottom: 0; }
.cli:active { background: var(--nav-hover); }
@media (hover: hover) { .cli:hover { background: var(--row-hover); } }
.cli:focus-visible { outline-offset: -2px; }
.cli-n { display: grid; grid-template-columns: 32px minmax(0, 1fr); gap: 10px; align-items: center; min-width: 0; }
.cli-n .av { width: 32px; height: 32px; font-size: 12px; }
.cli-n b { display: block; font-weight: 600; font-size: 13.5px; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
.cli .sub { display: block; color: var(--muted); font-size: 12px; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
.cli .lugar { min-width: 0; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; color: var(--fg-2); }
.cli .cuando { color: var(--muted); font-size: 12.5px; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
.cli .valor { font: 600 12.5px var(--font-mono); font-variant-numeric: tabular-nums; text-align: right; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
.cli .valor.vacio { color: var(--muted); font-weight: 500; }
.cli-cab .der { text-align: right; }
.cli .seguir { min-width: 0; }
.cli .seguir .tag { max-width: 100%; overflow: hidden; text-overflow: ellipsis; white-space: nowrap; display: inline-flex; }
.cli .nmsg { position: absolute; left: 8px; top: 50%; width: 7px; height: 7px; margin-top: -3.5px; border-radius: 50%; background: var(--danger); box-shadow: 0 0 0 3px color-mix(in srgb, var(--danger) 20%, transparent); }
.empty-big { display: grid; justify-items: center; gap: 10px; text-align: center; padding: 38px 20px; border: 1.5px dashed var(--line-2); border-radius: var(--r-card); background: var(--surface); color: var(--fg-2); }
.empty-big h3 { margin: 0; font: 700 18px var(--font-display); letter-spacing: -.02em; color: var(--fg); }
.empty-big p { margin: 0; max-width: 52ch; font-size: 13.5px; }
.empty-big .sq { width: 44px; height: 44px; border-radius: 15px; }
.empty-big .sq .ic { width: 20px; height: 20px; }

/* Embudo de ventas */
.col-h .sumas { display: block; width: 100%; margin-top: 2px; font: 500 11px var(--font-mono); color: var(--muted); white-space: nowrap; overflow: hidden; text-overflow: ellipsis; font-variant-numeric: tabular-nums; }
.col-h.dos { flex-wrap: wrap; row-gap: 0; }
.deal .deal-cli { display: flex; align-items: center; gap: 7px; font-size: 12.5px; color: var(--fg-2); min-width: 0; }
.deal .deal-cli span:last-child { overflow: hidden; text-overflow: ellipsis; white-space: nowrap; }
.deal .deal-v { font: 700 17px/1.15 var(--font-display); letter-spacing: -.02em; font-variant-numeric: tabular-nums; }
.deal .deal-v.vacio { font: 500 12.5px var(--font-ui); color: var(--muted); letter-spacing: 0; }
.col.et-perdido .deal { opacity: .82; }
.empresa { font: 600 10.5px/1 var(--font-mono); text-transform: uppercase; letter-spacing: .06em; color: var(--muted); white-space: nowrap; }

/* Cliente en las tarjetas de proyecto */
.card-cli { display: inline-flex; align-items: center; gap: 6px; font-size: 12px; font-weight: 600; color: var(--fg-2); min-width: 0; }
.card-cli span { overflow: hidden; text-overflow: ellipsis; white-space: nowrap; }
.card-cli .ic { width: 13px; height: 13px; color: var(--muted); }
td .sub { display: block; color: var(--muted); font-size: 12px; }

/* Ficha del cliente: cajón lateral que entra y sale por la derecha */
body.con-cajon { overflow: hidden; }
.cajon { position: fixed; inset: 0; z-index: 30; display: flex; justify-content: flex-end; }
.cajon-velo { position: absolute; inset: 0; background: rgb(9 11 15 / .28); -webkit-backdrop-filter: blur(3px); backdrop-filter: blur(3px); }
.cajon-panel { position: relative; width: min(600px, 100%); height: 100%; display: flex; flex-direction: column; background: var(--window); border-left: 1px solid var(--glass-line); box-shadow: var(--shadow-lg); border-radius: 30px 0 0 30px; overflow: hidden; padding-top: env(safe-area-inset-top, 0px); padding-bottom: env(safe-area-inset-bottom, 0px); padding-right: env(safe-area-inset-right, 0px); }
.dc-head { display: grid; grid-template-columns: auto minmax(0, 1fr) auto auto; gap: 14px; align-items: start; padding: 20px 18px 12px 22px; }
.dc-tx { min-width: 0; display: grid; gap: 4px; }
.dc-tx h2 { margin: 0; font: 700 22px/1.15 var(--font-display); letter-spacing: -.025em; overflow-wrap: anywhere; }
.dc-tx p { margin: 0; font-size: 13px; }
.dc-tx .row { margin-top: 4px; gap: 6px; }
.dc-acciones { display: flex; flex-wrap: wrap; gap: 8px; padding: 0 22px 6px; }
.dc-acciones .btn { height: 34px; padding: 0 13px; font-size: 12.5px; }
.cajon .tabs { margin: 8px 18px 0; }
.dc-panel { flex: 1; min-height: 0; overflow-y: auto; padding: 16px 22px 26px; display: grid; gap: 16px; align-content: start; }
.dc-grid { display: grid; gap: 16px; }
.caja { display: grid; gap: 10px; padding: 14px; border-radius: 20px; background: var(--surface); border: 1px solid var(--glass-line); box-shadow: var(--hl), var(--shadow); min-width: 0; }
.caja > h3 { margin: 0; }
.stats3 { display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 10px; }
.stats3 .stat b { font-size: 16px; overflow: hidden; text-overflow: ellipsis; white-space: nowrap; }
.nota-cli { margin: 0; white-space: pre-wrap; overflow-wrap: anywhere; font-size: 13.5px; color: var(--fg-2); }

/* Historial de contactos */
.chips { display: flex; flex-wrap: wrap; gap: 6px; }
.chips label { position: relative; display: inline-flex; align-items: center; gap: 6px; height: 30px; padding: 0 12px 0 9px; border: 1px solid var(--line-2); border-radius: 999px; font-weight: 600; font-size: 12.5px; cursor: pointer; background: var(--surface); transition: background-color .15s, border-color .15s, transform .18s var(--ease-out); }
.chips label .ic { width: 14px; height: 14px; color: color-mix(in oklab, var(--c, var(--muted)) 80%, var(--fg)); }
.chips label:active { transform: scale(.96); }
.chips input { position: absolute; opacity: 0; pointer-events: none; }
.chips label:has(input:checked) { border-color: var(--c, var(--muted)); background: color-mix(in oklab, var(--c, var(--muted)) 12%, var(--surface)); }
.chips label:has(input:focus-visible) { outline: 2px solid var(--focus); outline-offset: 2px; }
.hist-form { display: grid; gap: 10px; }
.hist-form .row { justify-content: space-between; }
.hist-form .fila2 { display: grid; grid-template-columns: minmax(0, 1fr) minmax(0, 1fr); gap: 10px; }
.hist { list-style: none; margin: 0; padding: 0; display: grid; gap: 2px; }
.hist li { display: grid; grid-template-columns: 30px minmax(0, 1fr) auto; gap: 10px; align-items: start; padding: 9px 6px; border-radius: 14px; transition: background-color .15s; }
.hist li:hover { background: var(--row-hover); }
.hist .sq { width: 30px; height: 30px; border-radius: 10px; }
.hist .tx { min-width: 0; display: grid; gap: 3px; }
.hist .tx p { margin: 0; white-space: pre-wrap; overflow-wrap: anywhere; font-size: 13px; }
.hist .tx .sub { color: var(--muted); font-size: 11.5px; display: flex; flex-wrap: wrap; align-items: center; gap: 4px 8px; }
.hist .tx .sub .av { margin-right: -2px; }

/* Seguimientos */
.recs { list-style: none; margin: 0; padding: 0; display: grid; gap: 2px; }
.rec { display: grid; grid-template-columns: 20px minmax(0, 1fr) auto auto; gap: 9px; align-items: start; padding: 8px 6px; border-radius: 13px; font-size: 12.5px; transition: background-color .15s; }
.rec:hover { background: var(--row-hover); }
.rec input[type="checkbox"] { width: 17px; height: 17px; margin: 1px 0 0; accent-color: var(--ok); cursor: pointer; }
.rec .tx { min-width: 0; overflow-wrap: anywhere; }
.rec .tx b { font-weight: 600; }
.rec .sub { color: var(--muted); font-size: 11.5px; }
.rec.hecho .tx { color: var(--muted); text-decoration: line-through; }
.rec-form { display: grid; grid-template-columns: minmax(0, 1fr) 150px; gap: 8px; }
.rec-form .full { grid-column: 1 / -1; }
.rec-form .row { justify-content: flex-end; }
.plist li.rec-li { grid-template-columns: 20px minmax(0, 1fr) auto; }
.plist li.rec-li input { width: 17px; height: 17px; margin: 1px 0 0; accent-color: var(--ok); cursor: pointer; }

/* Proyectos y oportunidades dentro de la ficha */
.mini { list-style: none; margin: 0; padding: 0; display: grid; gap: 8px; }
.mini li { display: grid; grid-template-columns: minmax(0, 1fr) auto; gap: 10px; align-items: center; padding: 11px 13px; border-radius: 16px; background: var(--surface); border: 1px solid var(--glass-line); box-shadow: var(--hl), 0 8px 18px -14px color-mix(in oklab, var(--c, var(--muted)) 60%, transparent); cursor: pointer; transition: transform .18s var(--ease-out); }
.mini li:active { transform: scale(.98); }
@media (hover: hover) { .mini li:hover { transform: translateY(-2px); } }
.mini li.vacio { display: block; cursor: default; color: var(--muted); font-size: 12.5px; box-shadow: none; background: transparent; border-style: dashed; border-color: var(--line-2); text-align: center; }
.mini li.vacio:hover, .mini li.vacio:active { transform: none; }
.mini .tx { min-width: 0; display: grid; gap: 2px; }
.mini .tx b { font-weight: 600; font-size: 13.5px; overflow: hidden; text-overflow: ellipsis; white-space: nowrap; }
.mini .tx .sub { color: var(--muted); font-size: 12px; }
.mini .der { display: grid; justify-items: end; gap: 4px; }
.mini .monto { font: 700 14px var(--font-display); font-variant-numeric: tabular-nums; letter-spacing: -.01em; }
.vincular { display: grid; grid-template-columns: minmax(0, 1fr) auto; gap: 8px; }

/* Escribir al cliente */
.mm-para { margin: 0; font-size: 13px; color: var(--fg-2); display: flex; flex-wrap: wrap; align-items: center; gap: 6px 8px; }
.mm-para b { font-family: var(--font-mono); font-weight: 600; font-size: 12.5px; color: var(--fg); overflow-wrap: anywhere; }
.mm-aviso { margin: 0; padding: 10px 13px; border-radius: 14px; font-size: 12.5px; background: color-mix(in srgb, var(--warn) 10%, var(--surface)); border: 1px solid color-mix(in srgb, var(--warn) 26%, var(--line)); color: var(--fg-2); }
.mm-acc { display: flex; flex-wrap: wrap; gap: 8px; justify-content: flex-end; }
.mm-acc .btn[aria-disabled="true"] { opacity: .5; pointer-events: none; }
#mmTexto { min-height: 170px; }
.vars { display: flex; flex-wrap: wrap; gap: 6px; align-items: center; font-size: 12px; color: var(--muted); }
.vars button { border: 1px solid var(--line-2); background: var(--surface-2); border-radius: 999px; padding: 3px 9px; font: 500 11.5px var(--font-mono); color: var(--fg-2); transition: border-color .15s, transform .15s var(--ease-out); }
.vars button:hover { border-color: var(--focus); color: var(--fg); }
.vars button:active { transform: scale(.95); }

/* Plantillas */
.pl-grid { display: grid; grid-template-columns: 220px minmax(0, 1fr); gap: 16px; align-items: start; }
.pl-lista { list-style: none; margin: 0; padding: 0; display: grid; gap: 4px; }
.pl-lista li button { width: 100%; display: grid; gap: 2px; text-align: left; border: 1px solid transparent; background: none; padding: 9px 11px; border-radius: 14px; transition: background-color .15s, border-color .15s; }
.pl-lista li button:hover { background: var(--nav-hover); }
.pl-lista li button[aria-current="true"] { background: var(--surface-2); border-color: var(--line); box-shadow: var(--hl); }
.pl-lista b { font-size: 13px; font-weight: 600; }
.pl-lista .sub { font-size: 11.5px; color: var(--muted); }
.pl-ed { display: grid; gap: 12px; min-width: 0; }
.pl-base { margin: 0; font-size: 12.5px; color: var(--muted); }

/* Pantallas pequeñas */
@media (max-width: 1279px) { .cli, .cli-cab { grid-template-columns: minmax(0, 2.2fr) 100px minmax(0, 1fr) 40px minmax(0, 1.2fr) minmax(0, 1fr); } .cli .valor, .cli-cab .der { display: none; } }
@media (max-width: 1100px) { .states-4 { grid-template-columns: repeat(2, minmax(0, 1fr)); } }
@media (max-width: 980px) {
  .top-in { flex-wrap: wrap; }
  .nav-sec { order: 10; flex: 1 1 100%; margin: 2px 0 0; display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); }
  .nav-sec button { justify-content: center; }
}
@media (max-width: 860px) {
  .cli-cab { display: none; }
  .cli { grid-template-columns: minmax(0, 1fr) auto; grid-template-areas: "n tipo" "seg seg"; row-gap: 6px; padding: 12px 14px; }
  .cli > .cli-n { grid-area: n; }
  .cli > .pill { grid-area: tipo; }
  .cli > .seguir { grid-area: seg; padding-left: 42px; }
  .cli > .lugar, .cli > .enc, .cli > .cuando, .cli > .valor { display: none; }
  .cajon-panel { border-radius: 0; width: 100%; border-left: 0; }
  .pl-grid { grid-template-columns: minmax(0, 1fr); }
}
@media (max-width: 560px) {
  .crm-head .btn-label { display: none; }
  .crm-head .btn { width: 38px; padding: 0; }
  .states-4 { gap: 10px; }
  .dc-head { padding: 16px 12px 10px 16px; gap: 10px; }
  .dc-acciones { padding: 0 16px 6px; }
  .dc-acciones .btn { flex: 1 1 auto; }
  .cajon .tabs { margin: 8px 12px 0; }
  .dc-panel { padding: 14px 14px 24px; }
  .stats3 { grid-template-columns: minmax(0, 1fr); }
  .rec-form, .hist-form .fila2 { grid-template-columns: minmax(0, 1fr); }
  .nav-sec .lbl { font-size: 12px; }
}
@media (prefers-reduced-motion: reduce) {
  .cli, .mini li, .chips label { transition-property: background-color, color, border-color, box-shadow, opacity !important; }
  .mini li:hover, .mini li:active, .chips label:active { transform: none !important; }
}
@media (prefers-reduced-transparency: reduce) { .cajon-velo { -webkit-backdrop-filter: none; backdrop-filter: none; background: rgb(9 11 15 / .5); } }

.tag .ic { width: 12px; height: 12px; margin-right: 4px; stroke-width: 2.2; }
.plist .sq { width: 22px; height: 22px; border-radius: 7px; }
.plist .sq .ic { width: 12px; height: 12px; }
#segMios { margin: 0 4px 6px; }
#segMios button { height: 26px; padding: 0 12px; font-size: 12px; }
.fila-sel { display: grid; grid-template-columns: minmax(0, 1fr) auto; gap: 8px; }

/* Historial de versiones */
.versions .v-tx { min-width: 0; }
.versions .v-acc { display: flex; gap: 6px; align-items: center; }
.versions .v-act { color: var(--ok); font-weight: 700; }
.versions .v-cambios { display: block; margin-top: 5px; padding: 6px 9px; border-radius: 10px; background: var(--surface-2); color: var(--fg-2); font-size: 12px; white-space: pre-wrap; overflow-wrap: anywhere; }
.v-bar .addr { flex-basis: 150px; }

/* =====================================================================
   Base de datos de negocios y campañas
   ===================================================================== */
.sub-sec { justify-self: start; margin-bottom: 4px; padding: 3px; }
.sub-sec button { height: 30px; padding: 0 13px; gap: 7px; }
.sub-sec button .ic { width: 15px; height: 15px; }
.sub-sec .n-base { font: 600 10.5px/1 var(--font-mono); font-variant-numeric: tabular-nums; color: var(--muted); }
.sub-sec [aria-pressed="true"] .n-base { color: inherit; opacity: .7; }
#base .toolbar .select-sm { flex: 1 1 170px; max-width: 250px; min-width: 0; text-overflow: ellipsis; }
.bd-filtros { display: flex; flex-wrap: wrap; align-items: center; gap: 6px; margin-top: -4px; }
.bd-chip { display: inline-flex; align-items: center; gap: 7px; height: 30px; padding: 0 11px 0 9px; border-radius: 999px; border: 1px solid var(--line-2); background: var(--surface); color: var(--fg-2); font: 600 12.5px var(--font-ui); cursor: pointer; transition: background-color .15s, border-color .15s, color .15s, transform .18s var(--ease-out); }
.bd-chip .ic { width: 14px; height: 14px; color: color-mix(in oklab, var(--c, var(--muted)) 82%, var(--fg)); }
.bd-chip .n { font: 500 11px var(--font-mono); font-variant-numeric: tabular-nums; color: var(--muted); }
.bd-chip:active { transform: scale(.96); }
.bd-chip[aria-pressed="true"] { border-color: var(--c, var(--muted)); background: color-mix(in oklab, var(--c, var(--muted)) 12%, var(--surface)); color: var(--fg); }
.bd-chip[aria-pressed="true"] .n { color: var(--fg-2); }
@media (hover: hover) { .bd-chip[aria-pressed="false"]:hover { background: var(--nav-hover); } }
.bd-limpiar { margin-left: 4px; font-size: 12.5px; }
.bd-res { display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: 8px 12px; padding: 2px 4px; }
.bd-res-tx { margin: 0; font-size: 13.5px; color: var(--fg-2); }
.bd-res-tx b { color: var(--fg); font-variant-numeric: tabular-nums; }
.bd-res .row { gap: 6px; }
.cli.bd-fila, .cli-cab.bd-cab { grid-template-columns: minmax(0, 2.4fr) minmax(0, 1.25fr) 136px minmax(0, 1.15fr) minmax(0, .85fr); }
.bd-fila .lugar { font-size: 12.5px; }
.bd-con { display: inline-flex; gap: 4px; }
.bd-ic { width: 22px; height: 22px; border-radius: 7px; display: inline-grid; place-items: center; color: var(--muted); opacity: .32; }
.bd-ic .ic { width: 13px; height: 13px; }
.bd-ic.on { opacity: 1; background: color-mix(in oklab, var(--c) 13%, var(--surface)); color: color-mix(in oklab, var(--c) 80%, var(--fg)); }
.bd-ic.k-wa { --c: var(--ok); } .bd-ic.k-tel { --c: var(--st-progreso); } .bd-ic.k-correo { --c: var(--st-revision); } .bd-ic.k-web { --c: var(--st-terminado); } .bd-ic.k-ig { --c: var(--m5); }
.estado-c { display: inline-flex; flex-wrap: wrap; align-items: center; gap: 6px; min-width: 0; }
.bd-mas { justify-self: center; margin-top: 12px; }
.bd-barra { display: block; height: 4px; margin-top: 6px; border-radius: 999px; background: var(--surface-2); box-shadow: inset 0 0 0 1px var(--line); overflow: hidden; }
.bd-barra i { display: block; height: 100%; border-radius: inherit; background: var(--ok); transition: width .5s var(--ease-out); }
.bd-barra.grande { height: 8px; margin-top: 10px; }
#bdLateral .plist li .btn-icon { width: 30px; height: 30px; flex: none; }
#bdLateral .plist .r .ic { width: 15px; height: 15px; color: var(--ok); }

/* Ficha del negocio */
.bd-datos { margin: 0; display: grid; gap: 9px; }
.bd-dato { display: grid; grid-template-columns: 116px minmax(0, 1fr); gap: 10px; align-items: baseline; font-size: 13px; }
.bd-dato dt { color: var(--muted); font-size: 12px; font-weight: 600; }
.bd-dato dd { margin: 0; min-width: 0; overflow-wrap: anywhere; color: var(--fg); display: flex; flex-wrap: wrap; align-items: center; gap: 4px 8px; }
.bd-dato dd .btn-icon { width: 26px; height: 26px; margin: -4px 0; }
.bd-dato a { color: var(--fg); text-decoration: underline; text-decoration-color: var(--line-2); text-underline-offset: 3px; }
.bd-tel { display: inline-flex; align-items: center; gap: 6px; font-variant-numeric: tabular-nums; }
#dnPills .pill .ic { width: 12px; height: 12px; }

/* Importar */
.imp-paso2 { display: grid; gap: 14px; }
#dNegocio .dc-head { grid-template-columns: auto minmax(0, 1fr) auto; }
.imp-arch { display: flex; flex-wrap: wrap; align-items: center; gap: 8px 12px; }
.imp-arch b { font-size: 14px; overflow-wrap: anywhere; }
.imp-arch .ic { width: 18px; height: 18px; color: var(--st-terminado); }
.imp-cols summary { cursor: pointer; font-size: 13px; font-weight: 600; color: var(--fg-2); }
.imp-cols[open] summary { margin-bottom: 10px; }
#impCols { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 10px 12px; }
.imp-stats .stat b { font-size: 22px; font-variant-numeric: tabular-nums; }
.imp-det { margin: 0; font-size: 12.5px; }
.imp-zonas { display: flex; flex-wrap: wrap; gap: 6px; }
.imp-zonas .pill .ic { width: 12px; height: 12px; }

/* Campañas */
.cp-dest { gap: 6px; }
.cp-n { font: 700 20px/1.1 var(--font-display); letter-spacing: -.02em; font-variant-numeric: tabular-nums; }
.cp-nombres { margin: 0; font-size: 12.5px; }
.cp-prev { margin: 0; padding: 12px 14px; border-radius: 16px; background: var(--surface-2); border: 1px solid var(--line); font: 13px/1.5 var(--font-ui); color: var(--fg-2); white-space: pre-wrap; overflow-wrap: anywhere; max-height: 210px; overflow: auto; }
.cp-nota { margin: 0; font-size: 12.5px; }
.cp-dest .row b { white-space: nowrap; }
.en-cab { display: grid; gap: 2px; }
.en-cuenta { font: 600 12.5px var(--font-mono); font-variant-numeric: tabular-nums; }
.en-det { margin: 6px 0 0; font-size: 12.5px; }
.en-actual { gap: 12px; }
.en-quien { display: grid; grid-template-columns: 36px minmax(0, 1fr) auto; gap: 10px; align-items: center; }
.en-quien .av { width: 36px; height: 36px; }
.en-quien b { display: block; font-size: 15px; }
.en-quien .sub { display: block; font-size: 12px; color: var(--muted); }
.en-dest { margin: 0; display: inline-flex; align-items: center; gap: 7px; font: 600 13.5px var(--font-mono); font-variant-numeric: tabular-nums; color: var(--fg); }
.en-dest .ic { width: 15px; height: 15px; color: var(--muted); }
.en-lista summary { cursor: pointer; font-size: 12.5px; font-weight: 600; color: var(--fg-2); padding: 4px 0; }
.en-lista .mini { max-height: 260px; overflow-y: auto; margin-top: 8px; padding: 2px; }
.en-lista li { cursor: pointer; }
.en-lista li.actual { outline: 2px solid var(--focus); outline-offset: -2px; }
.en-e { font: 600 11px var(--font-ui); white-space: nowrap; color: var(--muted); }
.en-e.e-enviado { color: var(--ok); } .en-e.e-baja, .en-e.e-error { color: var(--danger); }
.en-fin h3 { margin: 0; font: 700 18px var(--font-display); letter-spacing: -.02em; }
#enPie { justify-content: flex-end; }
#enPie .btn-ink { min-width: 170px; justify-content: center; }

@media (max-width: 1279px) { .cli.bd-fila, .cli-cab.bd-cab { grid-template-columns: minmax(0, 2.2fr) minmax(0, 1.2fr) 130px minmax(0, 1.1fr); } .bd-fila > .cuando, .bd-cab > span:last-child { display: none; } }
@media (max-width: 860px) {
  .cli.bd-fila { grid-template-columns: minmax(0, 1fr) auto; grid-template-areas: "n e" "c c"; }
  .bd-fila > .cli-n { grid-area: n; }
  .bd-fila > .estado-c { grid-area: e; justify-content: flex-end; }
  .bd-fila > .bd-con { grid-area: c; padding-left: 74px; }
  .bd-fila > .lugar { display: none; }
  #impCols { grid-template-columns: minmax(0, 1fr); }
}
@media (max-width: 560px) {
  .bd-res { flex-direction: column; align-items: stretch; }
  .bd-res .row { justify-content: stretch; }
  .bd-res .row .btn { flex: 1 1 auto; }
  .bd-dato { grid-template-columns: minmax(0, 1fr); gap: 2px; }
  #enPie .btn-label { display: none; }
  #enPie .btn-ink { min-width: 0; flex: 1 1 100%; order: -1; }
}

/* Vistas: Negocios, Envíos y Prospectos */
.bd-vista, .cp-mensaje { display: contents; }
.bd-vistas { justify-self: start; }
.bd-vistas button { gap: 7px; }
.bd-vistas .n-v { min-width: 18px; height: 18px; padding: 0 5px; border-radius: 999px; display: inline-grid; place-items: center; font: 700 10.5px/1 var(--font-mono); font-variant-numeric: tabular-nums; background: var(--surface-2); color: var(--muted); }
.bd-vistas .n-v.nuevo { background: var(--ok); color: #fff; }

/* Casillas para elegir varios negocios */
.bd-fila .cli-n { grid-template-columns: 22px 32px minmax(0, 1fr); }
.bd-cab .cli-n { display: flex; align-items: center; gap: 10px; }
.bd-check { position: relative; display: inline-grid; place-items: center; width: 22px; height: 22px; flex: none; cursor: pointer; }
.bd-check input { position: absolute; inset: 0; width: 100%; height: 100%; margin: 0; opacity: 0; cursor: pointer; }
.bd-check span { width: 18px; height: 18px; border-radius: 6px; border: 1.5px solid var(--line-2); background: var(--surface); display: grid; place-items: center; transition: background-color .15s, border-color .15s, transform .18s var(--ease-out); }
.bd-check input:checked + span, .bd-check input:indeterminate + span { background: var(--fg); border-color: var(--fg); }
.bd-check input:checked + span::after { content: ""; width: 9px; height: 5px; border: 2px solid var(--bg); border-top: 0; border-right: 0; transform: translateY(-1px) rotate(-45deg); }
.bd-check input:indeterminate + span::after { content: ""; width: 9px; height: 2px; border-radius: 1px; background: var(--bg); }
.bd-check input:focus-visible + span { outline: 2px solid var(--focus); outline-offset: 2px; }
.bd-check:active span { transform: scale(.88); }
@media (hover: hover) { .bd-check:hover span { border-color: var(--muted); } }
.cli.bd-fila.sel { background: color-mix(in oklab, var(--st-progreso) 7%, var(--surface)); }

/* Barra de la selección */
.bd-sel { position: fixed; z-index: 45; left: 0; right: 0; bottom: max(16px, env(safe-area-inset-bottom, 0px)); margin: 0 auto; width: max-content; max-width: calc(100% - 32px); display: flex; flex-wrap: wrap; align-items: center; justify-content: center; gap: 8px 14px; padding: 8px 8px 8px 16px; border-radius: 22px; background: color-mix(in oklab, var(--window) 88%, transparent); -webkit-backdrop-filter: blur(18px) saturate(1.5); backdrop-filter: blur(18px) saturate(1.5); border: 1px solid var(--glass-line); box-shadow: var(--hl), 0 18px 44px -18px rgba(10, 12, 16, .42); }
.bd-sel-in { display: contents; }
.bd-sel-tx { margin: 0; font-size: 13px; color: var(--fg-2); }
.bd-sel-tx b { color: var(--fg); font-variant-numeric: tabular-nums; }
.bd-sel-acc { display: flex; flex-wrap: wrap; align-items: center; gap: 6px; }
.bd-sel-acc .n { font: 600 11px var(--font-mono); font-variant-numeric: tabular-nums; color: var(--muted); margin-left: 3px; }
.bd-est-menu { position: absolute; bottom: calc(100% + 8px); left: 0; min-width: 196px; display: grid; padding: 6px; border-radius: 16px; background: var(--surface); border: 1px solid var(--glass-line); box-shadow: var(--hl), var(--shadow-panel); }
.bd-est-menu button { display: flex; align-items: center; gap: 9px; padding: 9px 10px; border: 0; border-radius: 10px; background: none; font: 500 13.5px var(--font-ui); color: var(--fg); text-align: left; cursor: pointer; }
.bd-est-menu button:hover, .bd-est-menu button:focus-visible { background: var(--nav-hover); outline: none; }
.bd-est-menu .dot { width: 9px; height: 9px; border-radius: 50%; flex: none; }
body.con-sel #base { padding-bottom: 96px; }

/* Envíos y Prospectos */
.cli.env-fila, .cli-cab.env-cab { grid-template-columns: minmax(0, 2fr) minmax(0, 1.7fr) 112px minmax(0, 1.1fr) 124px; }
.cli.pro-fila, .cli-cab.pro-cab { grid-template-columns: minmax(0, 2fr) minmax(0, 1.7fr) 112px minmax(0, 1.1fr) 164px; }
.env-camp, .pro-msg { display: grid; gap: 3px; min-width: 0; justify-items: start; }
.env-camp .pill .ic { width: 12px; height: 12px; }
.env-camp .sub, .pro-msg .sub { max-width: 100%; font-size: 12px; color: var(--muted); white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
.pro-msg q { max-width: 100%; font-size: 13px; color: var(--fg); display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden; overflow-wrap: anywhere; }
.pro-msg .muted { font-size: 12.5px; }
.env-acc { display: inline-flex; align-items: center; justify-content: flex-end; gap: 6px; }
.env-err { flex-basis: 100%; max-width: 100%; font-size: 11.5px; color: var(--danger); white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
.cli.pro-fila.nuevo::before { content: ""; position: absolute; left: 0; top: 10px; bottom: 10px; width: 3px; border-radius: 0 3px 3px 0; background: var(--ok); }
.bd-resp { color: var(--ok); font-weight: 600; }
.bd-respuesta { border-color: color-mix(in oklab, var(--ok) 35%, var(--line)); }
.bd-respuesta .sec-t { display: flex; align-items: center; gap: 7px; color: var(--ok); }
.bd-respuesta .sec-t .ic { width: 16px; height: 16px; }
.bd-cita { margin: 0; padding: 10px 14px; border-left: 3px solid var(--ok); border-radius: 0 12px 12px 0; background: color-mix(in oklab, var(--ok) 8%, var(--surface)); font-size: 14px; color: var(--fg); white-space: pre-wrap; overflow-wrap: anywhere; }

/* Campaña por ManyChat */
.cp-mc { gap: 10px; }
.cp-mc-canal { gap: 6px; }
.cp-mc-canal .btn[aria-pressed="true"] { background: var(--fg); border-color: var(--fg); color: var(--bg); }
.cp-mc-flujo { margin: 0; display: flex; flex-wrap: wrap; align-items: center; gap: 8px; font-size: 13.5px; }
.cp-mc-flujo .ic { width: 16px; height: 16px; color: var(--st-progreso); }

@media (max-width: 1279px) { .cli.env-fila, .cli-cab.env-cab { grid-template-columns: minmax(0, 1.9fr) minmax(0, 1.6fr) 96px minmax(0, 1fr) 116px; } .cli.pro-fila, .cli-cab.pro-cab { grid-template-columns: minmax(0, 1.9fr) minmax(0, 1.6fr) 96px minmax(0, 1fr) 150px; } }
@media (max-width: 860px) {
  .cli.env-fila, .cli.pro-fila { grid-template-columns: minmax(0, 1fr) auto; grid-template-areas: "n e" "c c" "a a"; row-gap: 6px; }
  .env-fila > .cli-n, .pro-fila > .cli-n { grid-area: n; }
  .env-fila > .estado-c, .pro-fila > .estado-c { grid-area: e; justify-content: flex-end; }
  .env-fila > .env-camp, .pro-fila > .pro-msg { grid-area: c; padding-left: 42px; }
  .env-fila > .cuando, .pro-fila > .cuando { display: none; }
  .env-fila > .env-acc, .pro-fila > .env-acc { grid-area: a; padding-left: 42px; justify-content: flex-start; }
  .env-acc:empty { display: none; }
  .bd-sel { padding: 8px 10px; gap: 6px 10px; }
  .bd-sel .btn-label { display: none; }
}
.en-lista .env-err { display: block; }
/* =====================================================================
   Tareas de los proyectos
   ===================================================================== */
/* En la tarjeta del proyecto */
.card-tareas { display: grid; grid-template-columns: auto minmax(0, 1fr) auto; align-items: center; gap: 8px; font: 500 11.5px var(--font-mono); color: var(--muted); font-variant-numeric: tabular-nums; }
.card-tareas .ct-n { display: inline-flex; align-items: center; gap: 4px; }
.card-tareas .ic { width: 13px; height: 13px; }
.card-tareas .late { font: 600 11px var(--font-ui); }
td.ta-celda { white-space: nowrap; }

/* Pestaña Tareas del proyecto */
.tab .n.late { background: color-mix(in srgb, var(--danger) 12%, var(--surface)); color: var(--danger); box-shadow: inset 0 0 0 1px color-mix(in srgb, var(--danger) 30%, transparent); }
.ta-avance { display: grid; gap: 8px; padding: 12px 14px 13px; border-radius: 18px; background: var(--surface-2); border: 1px solid var(--line); }
.ta-avance-t { display: flex; align-items: baseline; justify-content: space-between; gap: 8px; font-size: 13px; }
.ta-avance-t span { font: 600 12px var(--font-mono); color: var(--muted); font-variant-numeric: tabular-nums; }
.ta-avance .meter { height: 7px; }
.ta-chips { display: flex; flex-wrap: wrap; gap: 6px; }
.ta-chips .pill { height: 22px; font-size: 11.5px; padding: 0 9px; }
.ta-chips .pill .ic { width: 12px; height: 12px; }
.ta-nueva { display: grid; gap: 8px; }
.ta-nueva-f { display: grid; grid-template-columns: minmax(0, 1fr) minmax(0, 1fr) auto; gap: 8px; align-items: center; }
.ta-nueva-f .input { height: 34px; font-size: 13px; padding-inline: 12px; min-width: 0; }
.ta-nueva-f .select { min-width: 0; }
.ta-lista { display: grid; gap: 6px; align-content: start; }
.ta-fila { --c: var(--muted); display: grid; grid-template-columns: 22px minmax(0, 1fr) auto; align-items: center; gap: 10px; padding: 9px 10px 9px 11px; border-radius: 16px; background: var(--surface); border: 1px solid var(--line); box-shadow: inset 3px 0 0 color-mix(in oklab, var(--c) 70%, transparent); transition: background-color .15s, opacity .2s; }
.ta-fila.vencida { box-shadow: inset 3px 0 0 var(--danger); background: color-mix(in srgb, var(--danger) 4%, var(--surface)); }
.ta-fila.hecha { opacity: .72; }
.ta-fila.hecha .ta-tx b { text-decoration: line-through; text-decoration-color: color-mix(in srgb, var(--fg) 40%, transparent); color: var(--fg-2); }
.ta-check { position: relative; display: grid; place-items: center; width: 22px; height: 22px; cursor: pointer; }
.ta-check input { position: absolute; inset: 0; z-index: 1; width: 100%; height: 100%; margin: 0; opacity: 0; cursor: pointer; }
.ta-check span { display: grid; place-items: center; width: 20px; height: 20px; border-radius: 7px; border: 1.5px solid var(--line-2); background: var(--surface); color: transparent; transition: background-color .15s, border-color .15s, color .15s, transform .15s var(--ease-out); }
.ta-check span .ic { width: 13px; height: 13px; stroke-width: 2.6; }
.ta-check input:checked + span { background: var(--st-terminado); border-color: var(--st-terminado); color: #fff; }
.ta-check input:focus-visible + span { outline: 2px solid var(--focus, var(--st-progreso)); outline-offset: 2px; }
.ta-check:active span { transform: scale(.9); }
.ta-tx { display: grid; gap: 2px; min-width: 0; padding: 0; border: 0; background: none; text-align: left; font: inherit; color: inherit; cursor: pointer; }
.ta-tx b { font-weight: 600; font-size: 13.5px; line-height: 1.3; overflow-wrap: anywhere; }
.ta-tx .sub { display: flex; flex-wrap: wrap; align-items: center; gap: 2px 6px; font-size: 11.5px; color: var(--muted); }
.ta-tx .sub .av { width: 16px; height: 16px; font-size: 8.5px; }
.ta-tx .sub > span:first-child, .ta-tx .sub { line-height: 1.5; }
.ta-tx .sub .ic { width: 12px; height: 12px; }
.ta-tx .sep { opacity: .5; }
.ta-estado { appearance: none; -webkit-appearance: none; height: 26px; max-width: 112px; padding: 0 10px; border-radius: 999px; border: 0; font: 600 11.5px var(--font-ui); background: color-mix(in srgb, var(--c) 14%, var(--surface)); color: color-mix(in srgb, var(--c) 78%, var(--fg)); cursor: pointer; text-overflow: ellipsis; }
.ta-estado:disabled { cursor: default; }
.ta-estado:focus-visible { outline: 2px solid var(--c); outline-offset: 2px; }
.ta-ver-hechas { justify-self: start; margin: 6px 2px 2px; font-size: 12.5px; }
.ta-todo { display: flex; align-items: center; gap: 8px; margin: 0; padding: 12px 14px; border-radius: 16px; background: color-mix(in srgb, var(--st-terminado) 9%, var(--surface)); color: color-mix(in srgb, var(--st-terminado) 80%, var(--fg)); font-weight: 600; font-size: 13px; }
.ta-todo .ic { width: 16px; height: 16px; }
@media (hover: hover) { .ta-fila:hover { background: var(--surface-2); } .ta-tx:hover b { text-decoration: underline; text-decoration-color: color-mix(in srgb, var(--fg) 30%, transparent); text-underline-offset: 2px; } }

/* Vista Tareas */
.states.ta-kpis { grid-template-columns: repeat(4, minmax(0, 1fr)); }
.ta-cab { display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: 10px; margin: 0 2px 12px; }
.ta-res { margin: 0; max-width: 72ch; font-size: 13.5px; color: var(--fg-2); }
.ta-board { grid-template-columns: repeat(var(--cols, 4), minmax(220px, 1fr)); }
.ta-col .col-h .dot { background: var(--c); }
.ta-card { --c: var(--muted); position: relative; display: grid; gap: 7px; min-width: 0; padding: 11px 12px 12px; border-radius: 18px; background: var(--surface); border: 1px solid var(--glass-line); box-shadow: var(--hl), 0 12px 26px -18px color-mix(in oklab, var(--c) 60%, transparent), 0 1px 3px rgb(18 21 26 / .07); cursor: pointer; transition: transform var(--dur-hover, .2s) var(--resorte-hover, ease), box-shadow var(--dur-hover, .2s), opacity .2s; }
.ta-card:active { transform: scale(.98); transition-duration: 90ms; }
.ta-card.dragging { opacity: .45; }
.ta-card.vencida { box-shadow: inset 0 0 0 1.5px color-mix(in srgb, var(--danger) 45%, transparent), var(--hl), 0 12px 26px -18px color-mix(in srgb, var(--danger) 60%, transparent); }
.ta-card.hecha .ta-card-t { color: var(--fg-2); text-decoration: line-through; text-decoration-color: color-mix(in srgb, var(--fg) 35%, transparent); }
.ta-card:focus-visible { outline: 2px solid var(--c); outline-offset: 2px; }
.ta-card-t { margin: 0; font: 600 13.5px/1.35 var(--font-ui); overflow-wrap: anywhere; }
.ta-card-p { justify-self: start; display: inline-flex; align-items: center; gap: 5px; max-width: 100%; padding: 0; border: 0; background: none; font: 500 12px var(--font-ui); color: var(--muted); cursor: pointer; text-align: left; }
.ta-card-p span { overflow: hidden; text-overflow: ellipsis; white-space: nowrap; }
.ta-card-p .ic { flex: none; width: 13px; height: 13px; }
.ta-card .meta { font-size: 11.5px; }
.ta-mas { padding: 6px 8px 2px; font-size: 11.5px; }
@media (hover: hover) {
  .ta-card:hover { transform: translateY(-3px); box-shadow: var(--hl), 0 20px 38px -18px color-mix(in oklab, var(--c) 65%, transparent), 0 4px 10px -4px rgb(18 21 26 / .1); }
  .ta-card-p:hover { color: var(--fg); text-decoration: underline; text-underline-offset: 2px; }
}

/* Carga del equipo en el lateral */
.ta-row { width: 100%; border: 0; background: none; padding: 3px 4px; margin: -3px -4px; border-radius: 10px; font: inherit; color: inherit; cursor: pointer; text-align: left; transition: background-color .15s; box-sizing: content-box; }
.ta-row .v b { font-weight: 700; }
.ta-sin { margin: 8px 4px 0; font-size: 12px; color: var(--muted); }
@media (hover: hover) { .ta-row:hover { background: var(--nav-hover); } }

@media (max-width: 1100px) { .states.ta-kpis { grid-template-columns: repeat(2, minmax(0, 1fr)); } }
@media (max-width: 560px) {
  .states.ta-kpis > :last-child:nth-child(odd) { grid-column: auto; }
  .ta-nueva-f { grid-template-columns: minmax(0, 1fr) minmax(0, 1fr); }
  .ta-nueva-f .btn { grid-column: 1 / -1; justify-content: center; }
  .ta-estado { max-width: 96px; padding: 0 8px; }
}
@media (prefers-reduced-motion: reduce) { .ta-card, .ta-check span, .ta-fila { transition: none; } }

/* Pestañas del proyecto: un poco más juntas y, si no caben, un desvanecido indica que hay más */
#detalle .tabs .tab { padding: 0 8px; }
#detalle .tabs.mas-der { -webkit-mask-image: linear-gradient(to right, #000 calc(100% - 36px), transparent); mask-image: linear-gradient(to right, #000 calc(100% - 36px), transparent); }
#detalle .tabs.mas-izq { -webkit-mask-image: linear-gradient(to left, #000 calc(100% - 36px), transparent); mask-image: linear-gradient(to left, #000 calc(100% - 36px), transparent); }
#detalle .tabs.mas-izq.mas-der { -webkit-mask-image: linear-gradient(to right, transparent, #000 36px, #000 calc(100% - 36px), transparent); mask-image: linear-gradient(to right, transparent, #000 36px, #000 calc(100% - 36px), transparent); }
/* =====================================================================
   Mis tareas, avisos y tablero del proyecto
   ===================================================================== */
/* Cumplimiento: a tiempo, tarde y vencida (pasos validados para daltonismo; siempre van con texto). */
:root { --cu-ok: #1D9460; --cu-tarde: #BF8A00; --cu-ven: #C23030; }
@media (prefers-color-scheme: dark) { :root:not([data-theme="light"]) { --cu-ok: #30A46F; --cu-tarde: #C28F17; --cu-ven: #E5566A; } }
:root[data-theme="dark"] { --cu-ok: #30A46F; --cu-tarde: #C28F17; --cu-ven: #E5566A; }

/* ---------------------------------------------------------------- Mis tareas */
.mt-quien { display: flex; gap: 6px; overflow-x: auto; padding: 2px; margin: -6px -2px -4px; scrollbar-width: none; }
.mt-quien::-webkit-scrollbar { display: none; }
.mt-chip { --m: var(--muted); display: inline-flex; align-items: center; gap: 6px; flex: none; height: 34px; padding: 0 12px 0 6px; border-radius: 999px; border: 1px solid var(--line-2); background: var(--surface); font: 600 12.5px var(--font-ui); color: var(--fg-2); cursor: pointer; transition: background-color .15s, border-color .15s, color .15s, transform .15s var(--ease-out); }
.mt-chip > .ic { width: 16px; height: 16px; margin-left: 4px; }
.mt-chip .n { min-width: 18px; height: 18px; padding: 0 5px; border-radius: 999px; display: inline-grid; place-items: center; font: 700 10.5px/1 var(--font-mono); font-variant-numeric: tabular-nums; background: var(--surface-2); color: var(--fg-2); box-shadow: inset 0 0 0 1px var(--line); }
.mt-chip .n.late { background: color-mix(in srgb, var(--danger) 13%, var(--surface)); color: var(--danger); box-shadow: inset 0 0 0 1px color-mix(in srgb, var(--danger) 30%, transparent); }
.mt-chip[aria-pressed="true"] { background: var(--ink); border-color: transparent; color: var(--on-ink); }
.mt-chip[aria-pressed="true"] .n { background: color-mix(in srgb, var(--on-ink) 18%, transparent); color: inherit; box-shadow: none; }
.mt-chip:active { transform: scale(.96); }
.mt-chip:focus-visible { outline: 2px solid var(--focus); outline-offset: 2px; }
@media (hover: hover) { .mt-chip:not([aria-pressed="true"]):hover { background: var(--surface-2); color: var(--fg); } }
#mtKpis { grid-template-columns: repeat(4, minmax(0, 1fr)); }
#mtLista { display: grid; gap: 16px; align-content: start; }
.mt-grupo { display: grid; gap: 6px; }
.mt-gt { display: flex; align-items: center; gap: 8px; margin: 0 4px 2px; font: 700 12.5px var(--font-ui); letter-spacing: -.005em; color: var(--fg-2); }
.mt-gt .dot { width: 8px; height: 8px; border-radius: 50%; background: var(--c); flex: none; }
.mt-gt .n { font: 600 11px var(--font-mono); font-variant-numeric: tabular-nums; color: var(--muted); }
.mt-items { display: grid; gap: 6px; }
.mt-fila .mt-tx { display: grid; gap: 3px; min-width: 0; }
.mt-fila .mt-tx .ta-tx { display: block; }
.mt-fila .sub { display: flex; flex-wrap: wrap; align-items: center; gap: 3px 6px; font-size: 11.5px; line-height: 1.5; color: var(--muted); }
.mt-fila .sub .av { width: 16px; height: 16px; font-size: 8.5px; }
.mt-fila .sub .sep { opacity: .5; }
.mt-fila .sub .late { color: var(--danger); font-weight: 600; }
.mt-fila .sub .soon { color: color-mix(in srgb, var(--cu-tarde) 80%, var(--fg)); font-weight: 600; }
.mt-proy, .mt-quien-n { display: inline-flex; align-items: center; gap: 4px; min-width: 0; }
.mt-proy { max-width: 240px; padding: 0; border: 0; background: none; font: 600 11.5px var(--font-ui); color: var(--fg-2); cursor: pointer; }
.mt-proy span { overflow: hidden; text-overflow: ellipsis; white-space: nowrap; }
.mt-proy .ic { flex: none; width: 12px; height: 12px; }
.mt-fila .mt-quien { display: inline-flex; align-items: center; gap: 4px; }
.mt-cump { display: inline-flex; align-items: center; gap: 3px; height: 18px; padding: 0 7px; border-radius: 999px; font: 700 10.5px var(--font-ui); white-space: nowrap; }
.mt-cump .ic { width: 11px; height: 11px; stroke-width: 2.6; }
.mt-cump.ok { background: color-mix(in srgb, var(--cu-ok) 14%, var(--surface)); color: color-mix(in srgb, var(--cu-ok) 82%, var(--fg)); }
.mt-cump.tarde { background: color-mix(in srgb, var(--cu-tarde) 18%, var(--surface)); color: color-mix(in srgb, var(--cu-tarde) 72%, var(--fg)); }
.mt-mas { justify-self: start; margin: 2px 6px; font-size: 12.5px; }
@media (hover: hover) { .mt-proy:hover { color: var(--fg); text-decoration: underline; text-underline-offset: 2px; } }
/* Cumplimiento del equipo */
.mt-per { margin: -2px 4px 10px; font-size: 12px; color: var(--muted); }
.mt-vacio { margin: 2px 8px 0; font-size: 12.5px; line-height: 1.5; color: var(--fg-2); max-width: 46ch; }
.mt-cu-filas { display: grid; gap: 2px; }
.mt-cu { display: grid; grid-template-columns: 20px minmax(0, 1fr) auto; grid-template-areas: "av n pct" "av bar bar" "av d d"; align-items: center; gap: 4px 9px; width: 100%; padding: 8px 8px 9px; border: 0; border-radius: 14px; background: none; text-align: left; font: inherit; color: inherit; cursor: pointer; transition: background-color .15s; }
.mt-cu > .av { grid-area: av; align-self: start; }
.mt-cu-n { grid-area: n; min-width: 0; overflow: hidden; text-overflow: ellipsis; white-space: nowrap; font-size: 13px; font-weight: 600; }
.mt-cu-n .muted { font-weight: 500; }
.mt-cu-pct { grid-area: pct; font: 700 13px var(--font-mono); font-variant-numeric: tabular-nums; }
.mt-barra { grid-area: bar; display: flex; gap: 2px; height: 6px; min-width: 0; }
.mt-barra:empty { border-radius: 999px; background: var(--track); }
.mt-barra i { flex: 1 1 0; min-width: 4px; border-radius: 3px; }
.mt-barra i.ok, .mt-ley i.ok { background: var(--cu-ok); }
.mt-barra i.tarde, .mt-ley i.tarde { background: var(--cu-tarde); }
.mt-barra i.ven, .mt-ley i.ven { background: var(--cu-ven); }
.mt-cu-d { grid-area: d; font-size: 11.5px; color: var(--muted); font-variant-numeric: tabular-nums; }
.mt-cu[aria-pressed="true"] { background: var(--nav-hover); box-shadow: inset 0 0 0 1px var(--line-2); }
.mt-cu:focus-visible { outline: 2px solid var(--focus); outline-offset: -2px; }
@media (hover: hover) { .mt-cu:hover { background: var(--nav-hover); } }
.mt-ley { display: flex; flex-wrap: wrap; gap: 6px 14px; margin: 10px 8px 0; font-size: 11.5px; color: var(--muted); }
.mt-ley span { display: inline-flex; align-items: center; gap: 6px; }
.mt-ley i { width: 10px; height: 10px; border-radius: 3px; }
.mt-ayuda { margin: 12px 8px 4px; font-size: 11.5px; line-height: 1.5; color: var(--muted); max-width: 46ch; }
.mt-ayuda b { color: var(--fg-2); font-weight: 600; }
.ta-cab .row { display: flex; flex-wrap: wrap; gap: 8px; }
@media (max-width: 1100px) { #mtKpis { grid-template-columns: repeat(2, minmax(0, 1fr)); } }

/* ---------------------------------------------------------------- navegación con «Mis tareas» */
.nav-sec .lbl-c { display: none; }
@media (max-width: 980px) { .nav-sec { grid-template-columns: repeat(4, minmax(0, 1fr)); } }
@media (max-width: 560px) {
  .nav-sec button { padding: 0 4px; gap: 4px; min-width: 0; }
  .nav-sec button > .ic { display: none; }
  .nav-sec .lbl { overflow: hidden; text-overflow: ellipsis; white-space: nowrap; }
  .nav-sec .lbl-l { display: none; }
  .nav-sec .lbl-c { display: inline; }
}

/* ---------------------------------------------------------------- campana y avisos */
.campana-btn { position: relative; display: inline-grid; place-items: center; flex: none; width: 38px; height: 38px; padding: 0; border-radius: 50%; border: 1px solid var(--line-2); background: var(--surface); color: var(--fg-2); box-shadow: var(--hl), 0 1px 2px rgb(18 21 26 / .06); transition: transform .18s var(--ease-out), background-color .15s, color .15s; }
.campana-btn .ic { width: 18px; height: 18px; transform-origin: 50% 12%; }
.campana-btn:active { transform: scale(.94); }
.campana-btn[aria-expanded="true"] { background: var(--surface-2); color: var(--fg); }
.campana-btn:focus-visible { outline: 2px solid var(--focus); outline-offset: 2px; }
.campana-btn .nb { position: absolute; top: -5px; right: -5px; min-width: 18px; height: 18px; padding: 0 5px; border-radius: 999px; display: inline-grid; place-items: center; font: 700 10px/1 var(--font-mono); font-variant-numeric: tabular-nums; color: #fff; background: var(--danger); box-shadow: 0 0 0 2px var(--surface); }
@media (hover: hover) { .campana-btn:hover { background: var(--surface-2); color: var(--fg); } }
.av-panel { position: fixed; z-index: 46; width: min(380px, calc(100vw - 16px)); max-height: min(72vh, 560px); display: grid; grid-template-rows: auto minmax(0, 1fr) auto; overflow: hidden; border-radius: 22px; background: color-mix(in srgb, var(--surface) 90%, transparent); -webkit-backdrop-filter: blur(24px) saturate(180%); backdrop-filter: blur(24px) saturate(180%); border: 1px solid var(--glass-line); box-shadow: var(--hl), var(--shadow-lg); transform-origin: 100% 0; }
.av-cab { display: flex; align-items: center; justify-content: space-between; gap: 10px; padding: 14px 16px 10px; border-bottom: 1px solid var(--line); }
.av-cab h2 { margin: 0; font: 700 15px var(--font-display); letter-spacing: -.01em; }
.av-cab .linklike { font-size: 12.5px; }
.av-lista { overflow-y: auto; overscroll-behavior: contain; padding: 6px; display: grid; gap: 2px; align-content: start; }
.av-item { display: grid; grid-template-columns: 20px minmax(0, 1fr) 8px; gap: 10px; align-items: start; width: 100%; padding: 10px; border: 0; border-radius: 14px; background: none; text-align: left; font: inherit; color: inherit; cursor: pointer; transition: background-color .15s, transform .15s var(--ease-out); }
.av-item.nuevo { background: color-mix(in srgb, var(--st-progreso) 8%, transparent); }
.av-item:active { transform: scale(.985); }
.av-item:focus-visible { outline: 2px solid var(--focus); outline-offset: -2px; }
.av-tx { display: grid; gap: 2px; min-width: 0; }
.av-t { font-size: 13px; line-height: 1.4; overflow-wrap: anywhere; }
.av-s { font-size: 11.5px; color: var(--muted); }
.av-s .late { color: var(--danger); font-weight: 600; }
.av-s .soon { color: color-mix(in srgb, var(--cu-tarde) 80%, var(--fg)); font-weight: 600; }
.av-punto { width: 8px; height: 8px; margin-top: 6px; border-radius: 50%; background: var(--st-progreso); }
.av-vacio { display: grid; justify-items: center; gap: 8px; margin: 0; padding: 30px 20px; text-align: center; font-size: 13px; color: var(--muted); }
.av-vacio .ic { width: 22px; height: 22px; }
.av-pie { display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: 8px 12px; padding: 10px 16px 12px; border-top: 1px solid var(--line); font-size: 12.5px; }
.av-pie .linklike { font-size: 12.5px; }
.av-nav { font-size: 12px; color: var(--muted); }
@media (hover: hover) { .av-item:hover { background: var(--nav-hover); } }
@media (prefers-reduced-transparency: reduce) { .av-panel { -webkit-backdrop-filter: none; backdrop-filter: none; background: var(--surface); } }
.toast .toast-btn { opacity: 1; flex: none; align-self: center; height: 28px; padding: 0 12px; border-radius: 999px; background: color-mix(in srgb, var(--on-ink) 16%, transparent); font: 600 12px var(--font-ui); white-space: nowrap; }
.toast .toast-btn:hover { background: color-mix(in srgb, var(--on-ink) 26%, transparent); }

/* ---------------------------------------------------------------- vista previa o tablero */
.v-modo { flex: none; }
.v-modo[hidden] { display: none; }
.v-modo button > span { display: inline !important; }
.v-modo .v-modo-n:empty { display: none !important; }
.v-modo .v-modo-n { min-width: 22px; height: 18px; padding: 0 6px; border-radius: 999px; display: inline-grid !important; place-items: center; font: 600 10.5px/1 var(--font-mono); font-variant-numeric: tabular-nums; color: var(--fg-2); background: color-mix(in srgb, var(--fg) 8%, transparent); }
.v-modo .v-modo-n.late { color: var(--danger); background: color-mix(in srgb, var(--danger) 12%, transparent); }
.stage.modo-tablero .v-bar > :not(.v-modo):not(.tl-herr):not(#vAmpliar) { display: none !important; }
.stage.modo-tablero .v-stage, .stage.modo-tablero .v-pop { display: none !important; }
.tl-herr { display: flex; align-items: center; gap: 14px; margin-left: auto; min-width: 0; }
.tl-herr[hidden] { display: none; }
.tl-avance { display: inline-flex; align-items: center; gap: 8px; font: 600 11.5px var(--font-mono); font-variant-numeric: tabular-nums; color: var(--muted); white-space: nowrap; }
.tl-avance .meter { display: block; width: 72px; }
.tl-herr .who-filter .av { width: 24px; height: 24px; }
.v-tablero { flex: 1; min-height: 0; box-sizing: border-box; padding: 14px; overflow-x: auto; overflow-y: hidden; overscroll-behavior-x: contain; background-color: var(--stage); background-image: radial-gradient(var(--stage-dot) 1px, transparent 1.3px); background-size: 16px 16px; }
.v-tablero.arrastrando-fondo { cursor: grabbing; user-select: none; -webkit-user-select: none; }
.tl-cols { display: grid; grid-template-columns: repeat(4, minmax(224px, 320px)); grid-template-rows: minmax(0, 1fr); gap: 12px; align-items: start; height: 100%; }
.tl-col { --c: var(--muted); min-width: 0; display: flex; flex-direction: column; max-height: 100%; min-height: 0; border-radius: 16px; background: color-mix(in oklab, var(--c) 6%, var(--surface-2)); border: 1px solid var(--line); box-shadow: var(--hl), 0 1px 2px rgb(18 21 26 / .06); transition: box-shadow .15s, background-color .15s; }
.tl-col:has(.arr-sobre) { background: color-mix(in oklab, var(--c) 12%, var(--surface-2)); box-shadow: 0 0 0 2px color-mix(in oklab, var(--c) 45%, transparent); }
.tl-col-h { display: flex; align-items: center; gap: 8px; padding: 11px 12px 7px 14px; }
.tl-col-h .dot { width: 8px; height: 8px; border-radius: 50%; background: var(--c); flex: none; }
.tl-col-h h3 { margin: 0; font: 700 13px var(--font-ui); letter-spacing: -.005em; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
.tl-col-h .count { margin-left: auto; min-width: 24px; height: 20px; padding: 0 7px; border-radius: 999px; display: inline-grid; place-items: center; font: 600 11px/1 var(--font-mono); font-variant-numeric: tabular-nums; color: color-mix(in oklab, var(--c) 78%, var(--fg)); background: color-mix(in oklab, var(--c) 14%, var(--surface)); }
.tl-cards { flex: 0 1 auto; min-height: 12px; overflow-y: auto; overscroll-behavior: contain; display: grid; gap: 8px; align-content: start; padding: 2px 8px 4px; scrollbar-width: thin; }
.tl-card { position: relative; display: grid; gap: 6px; min-width: 0; padding: 9px 10px 8px 11px; border-radius: 12px; background: var(--surface); border: 1px solid var(--glass-line); box-shadow: 0 1px 0 rgb(18 21 26 / .1), 0 1px 3px rgb(18 21 26 / .06); cursor: pointer; touch-action: manipulation; user-select: none; -webkit-user-select: none; -webkit-touch-callout: none; transition: box-shadow .18s, background-color .15s; }
.tl-card:focus-visible { outline: 2px solid var(--focus); outline-offset: 2px; }
.tl-t { margin: 0; font: 500 13.5px/1.38 var(--font-ui); overflow-wrap: anywhere; }
.tl-card.hecha .tl-t { color: var(--fg-2); }
.tl-ets { display: flex; flex-wrap: wrap; gap: 4px; }
.tl-et { display: inline-flex; align-items: center; height: 18px; padding: 0 8px; border-radius: 6px; font: 700 10.5px var(--font-ui); }
.tl-et.alta { background: color-mix(in srgb, var(--cu-ven) 15%, var(--surface)); color: color-mix(in srgb, var(--cu-ven) 85%, var(--fg)); }
.tl-et.baja { background: color-mix(in srgb, var(--st-pendiente) 16%, var(--surface)); color: color-mix(in srgb, var(--st-pendiente) 70%, var(--fg)); }
.tl-pie { display: flex; flex-wrap: wrap; align-items: center; gap: 6px; min-height: 20px; }
.tl-fecha { display: inline-flex; align-items: center; gap: 4px; height: 20px; padding: 0 7px; border-radius: 6px; font: 600 11px var(--font-ui); white-space: nowrap; color: var(--fg-2); background: var(--surface-2); box-shadow: inset 0 0 0 1px var(--line); }
.tl-fecha .ic { width: 12px; height: 12px; stroke-width: 2.2; }
.tl-fecha.pronto { color: color-mix(in srgb, var(--cu-tarde) 70%, var(--fg)); background: color-mix(in srgb, var(--cu-tarde) 16%, var(--surface)); box-shadow: none; }
.tl-fecha.ven { color: #fff; background: var(--cu-ven); box-shadow: none; }
.tl-fecha.ok { color: #fff; background: var(--cu-ok); box-shadow: none; }
.tl-fecha.tarde { color: color-mix(in srgb, var(--cu-tarde) 70%, var(--fg)); background: color-mix(in srgb, var(--cu-tarde) 20%, var(--surface)); box-shadow: none; }
.tl-ico { display: inline-grid; color: var(--muted); }
.tl-ico .ic { width: 14px; height: 14px; }
.tl-av { margin-left: auto; display: inline-grid; }
.tl-vacia { margin: 0; padding: 10px 6px 8px; text-align: center; font-size: 12px; color: var(--muted); }
.tl-cards:has(.arr-hueco) .tl-vacia { display: none; }
.tl-anadir { display: flex; align-items: center; gap: 6px; margin: 2px 6px 8px; padding: 8px 9px; border: 0; border-radius: 10px; background: none; color: var(--muted); font: 600 13px var(--font-ui); text-align: left; cursor: pointer; transition: background-color .15s, color .15s; }
.tl-anadir .ic { width: 15px; height: 15px; }
.tl-comp { display: grid; gap: 8px; margin: 4px 8px 8px; }
.tl-comp .textarea { min-height: 64px; padding: 9px 11px; border-radius: 12px; resize: none; font-size: 13.5px; box-shadow: 0 1px 0 rgb(18 21 26 / .08); }
.tl-comp-f { display: flex; align-items: center; gap: 6px; }
.tl-comp-f .select { flex: 1 1 auto; min-width: 0; }
@media (hover: hover) {
  .tl-card:hover { box-shadow: 0 0 0 1.5px color-mix(in oklab, var(--c) 55%, transparent), 0 6px 16px -8px rgb(18 21 26 / .3); }
  .tl-anadir:hover { background: color-mix(in srgb, var(--fg) 7%, transparent); color: var(--fg); }
}

/* ---------------------------------------------------------------- arrastrar tarjetas */
.arr-hueco { background: color-mix(in srgb, var(--fg) 8%, transparent) !important; border-color: transparent !important; box-shadow: inset 0 0 0 1.5px color-mix(in srgb, var(--fg) 10%, transparent) !important; }
.arr-hueco > * { visibility: hidden; }
.arr-fantasma { position: fixed !important; left: 0; top: 0; z-index: 90; margin: 0 !important; pointer-events: none; box-sizing: border-box; rotate: 3deg; scale: 1.03; box-shadow: 0 20px 44px -14px rgb(18 21 26 / .5), 0 4px 12px rgb(18 21 26 / .16) !important; animation: arr-levantar .18s var(--ease-out); will-change: transform; }
@keyframes arr-levantar { from { rotate: 0deg; scale: 1; } }
body.arrastrando, body.arrastrando * { cursor: grabbing !important; user-select: none !important; -webkit-user-select: none !important; }
.col-b.arr-sobre { background: color-mix(in oklab, var(--c) 10%, transparent); outline: 2px dashed color-mix(in oklab, var(--c) 55%, transparent); outline-offset: -6px; }
.ta-card { touch-action: manipulation; user-select: none; -webkit-user-select: none; -webkit-touch-callout: none; }

@media (max-width: 1100px) { .stage.modo-tablero .tl-herr .tl-avance span { display: none; } }
@media (max-width: 760px) {
  .tl-cols { grid-template-columns: repeat(4, min(272px, 78vw)); }
  .tl-col { scroll-snap-align: start; }
  .v-tablero { scroll-snap-type: x proximity; scroll-padding-inline: 14px; }
  body.arrastrando .v-tablero { scroll-snap-type: none; }
  .tl-herr { gap: 10px; }
}
@media (prefers-reduced-motion: reduce) {
  .arr-fantasma { animation: none; rotate: 0deg; scale: 1; }
  .tl-card, .tl-col, .mt-chip, .mt-cu, .av-item { transition: none; }
}
/* =====================================================================
   Importar tareas y funciones
   ===================================================================== */
/* Etiqueta de función: el nombre en tinta de texto; el color va en el punto y en un fondo suave. */
.fx { --fx: var(--muted); position: relative; display: inline-block; max-width: 100%; height: 20px; padding: 0 8px 0 18px; border-radius: 6px; vertical-align: middle; overflow: hidden; text-overflow: ellipsis; white-space: nowrap; font: 600 11px/20px var(--font-ui); letter-spacing: 0; color: var(--fg); background: color-mix(in srgb, var(--fx) 13%, var(--surface)); box-shadow: inset 0 0 0 1px color-mix(in srgb, var(--fx) 22%, transparent); }
.fx::before { content: ""; position: absolute; left: 7px; top: 50%; width: 7px; height: 7px; margin-top: -3.5px; border-radius: 50%; background: var(--fx); }
.tl-et.fx { display: inline-block; height: 18px; line-height: 18px; padding: 0 7px 0 16px; font-weight: 650; font-size: 10.5px; max-width: 100%; }
.tl-et.fx::before { left: 6px; width: 6px; height: 6px; margin-top: -3px; }
.ta-fila .sub .fx, .mt-fila .sub .fx { max-width: 220px; }
.ta-card .tl-ets { margin-bottom: -2px; }
@media (prefers-contrast: more) { .fx { background: var(--surface); box-shadow: inset 0 0 0 1px var(--fg-2); } }
@media (forced-colors: active) { .fx::before { forced-color-adjust: none; } }

/* ---------------------------------------------------------------- tablero: filtro por función e importar */
.tl-fx { max-width: 210px; min-width: 0; text-overflow: ellipsis; }
.tl-fx[hidden] { display: none; }
.tl-fx.activo { border-color: color-mix(in srgb, var(--fx) 55%, var(--line-2)); background-color: color-mix(in srgb, var(--fx) 9%, var(--surface)); color: var(--fg); font-weight: 600; }
.tl-imp[hidden] { display: none; }
.tl-imp .ic { width: 16px; height: 16px; }
@media (max-width: 1100px) { .tl-imp .tl-imp-l { display: none; } .tl-fx { max-width: 160px; } }
/* En el teléfono se importa desde la pestaña Tareas: así la barra del tablero cabe en una línea. */
@media (max-width: 560px) {
  .tl-imp { display: none !important; }
  .stage.modo-tablero .tl-herr { flex: 1 1 200px; }
  .tl-fx { flex: 1 1 60px; min-width: 64px; max-width: 170px; }
}

/* ---------------------------------------------------------------- pestaña Tareas y Nuevo proyecto */
.ta-imp { display: flex; justify-content: flex-start; margin: -4px 0 2px; }
.ta-imp[hidden] { display: none; }
.ta-imp .linklike { display: inline-flex; align-items: center; gap: 6px; font-size: 12.5px; }
.ta-imp .ic { width: 15px; height: 15px; }
.s-tareas-ayuda { margin: -4px 0 0; font-size: 12px; color: var(--muted); text-wrap: pretty; }
.s-tareas-n { margin: 0; font-size: 12.5px; color: var(--fg-2); display: flex; align-items: center; gap: 6px; }
.s-tareas-n .ic { width: 15px; height: 15px; color: var(--cu-ok); flex: none; }
.s-tareas-n[hidden] { display: none; }

/* ---------------------------------------------------------------- ventana Importar tareas */
.sheet-imp { width: min(1060px, 100%); }
.imt-b { grid-template-columns: minmax(0, 1fr) minmax(0, 1.08fr); align-items: start; gap: 18px 24px; }
.imt-col { min-width: 0; display: grid; gap: 12px; align-content: start; }
.imt-ayuda { border-radius: 16px; background: var(--surface-2); box-shadow: inset 0 0 0 1px var(--line); }
.imt-ayuda summary { display: flex; align-items: center; gap: 8px; min-height: 42px; padding: 0 14px; cursor: pointer; list-style: none; font: 600 13px var(--font-ui); color: var(--fg); border-radius: 16px; }
.imt-ayuda summary::-webkit-details-marker { display: none; }
.imt-ayuda summary::after { content: ""; margin-left: auto; width: 7px; height: 7px; border-right: 1.6px solid var(--muted); border-bottom: 1.6px solid var(--muted); transform: rotate(45deg) translateY(-2px); transition: transform .2s var(--ease-out); }
.imt-ayuda[open] summary::after { transform: rotate(225deg) translateY(-1px); }
.imt-ayuda summary .ic { width: 17px; height: 17px; color: var(--focus); }
.imt-ayuda summary:focus-visible { outline: 2px solid var(--focus); outline-offset: 2px; }
.imt-pasos { margin: 0; padding: 0 16px 14px 34px; display: grid; gap: 10px; font-size: 13px; line-height: 1.5; color: var(--fg-2); }
.imt-pasos li::marker { font: 700 12px var(--font-mono); color: var(--muted); }
.imt-pasos li > span { display: block; text-wrap: pretty; }
.imt-prompt { margin: 8px 0 8px; padding: 10px 12px; max-height: 190px; overflow: auto; border-radius: 12px; background: var(--surface); box-shadow: inset 0 0 0 1px var(--line); font: 500 11.5px/1.55 var(--font-mono); color: var(--fg); white-space: pre-wrap; overflow-wrap: anywhere; user-select: text; -webkit-user-select: text; }
.imt-pasos .btn .ic { width: 15px; height: 15px; }
.imt-fuente { display: grid; gap: 8px; padding: 0; border-radius: 18px; transition: box-shadow .15s, background-color .15s; }
.imt-fuente.over { background: color-mix(in srgb, var(--focus) 6%, transparent); box-shadow: 0 0 0 2px color-mix(in srgb, var(--focus) 55%, transparent); }
.imt-lbl { font: 600 12.5px var(--font-ui); color: var(--fg-2); }
.imt-texto { min-height: 240px; resize: vertical; font: 500 12.5px/1.55 var(--font-mono); tab-size: 2; }
.imt-texto::placeholder { color: color-mix(in srgb, var(--muted) 85%, transparent); }
.imt-arch { display: flex; flex-wrap: wrap; align-items: center; gap: 6px 10px; }
.imt-subir { position: relative; cursor: pointer; }
.imt-subir input { position: absolute; width: 1px; height: 1px; opacity: 0; pointer-events: none; }
.imt-subir:focus-within { outline: 2px solid var(--focus); outline-offset: 2px; }
.imt-subir .ic { width: 15px; height: 15px; }
.imt-arch-n { font: 600 12.5px var(--font-ui); color: var(--fg); min-width: 0; overflow-wrap: anywhere; }
.imt-arch-n:empty { display: none; }
.imt-formatos { flex-basis: 100%; font-size: 12px; color: var(--muted); }
.imt-dest { display: grid; gap: 12px; }
.imt-dest .grid2[hidden], .imt-dest .field[hidden] { display: none; }
.imt-res { margin: 2px 0 0; font-size: 13px; line-height: 1.55; color: var(--fg-2); text-wrap: pretty; }
.imt-res b { color: var(--fg); }
.imt-prev { display: grid; gap: 10px; max-height: min(52vh, 560px); overflow: auto; overscroll-behavior: contain; padding: 2px; margin: -2px; scrollbar-width: thin; }
.imt-prev[hidden] { display: none; }
.imt-g { border-radius: 14px; background: var(--surface); box-shadow: inset 0 0 0 1px var(--line); overflow: hidden; }
.imt-gh { display: flex; align-items: center; gap: 9px; min-height: 40px; padding: 6px 12px; background: var(--surface-2); border-bottom: 1px solid var(--line); cursor: pointer; }
.imt-gh .fx { font-size: 12px; height: 22px; line-height: 22px; }
.imt-gh .n { margin-left: auto; font: 600 11px var(--font-mono); font-variant-numeric: tabular-nums; color: var(--muted); }
.imt-sinf { font: 600 12px var(--font-ui); color: var(--muted); }
.imt-l { list-style: none; margin: 0; padding: 4px 0; }
.imt-t { display: grid; gap: 4px; padding: 7px 12px 7px 12px; }
.imt-t + .imt-t { border-top: 1px solid color-mix(in srgb, var(--line) 70%, transparent); }
.imt-t label { display: flex; align-items: flex-start; gap: 9px; cursor: pointer; }
.imt-t input, .imt-gh input { flex: none; width: 16px; height: 16px; margin: 1px 0 0; accent-color: var(--ink); }
.imt-tt { font: 500 13px/1.4 var(--font-ui); color: var(--fg); overflow-wrap: anywhere; }
.imt-t.fuera .imt-tt { color: var(--muted); text-decoration: line-through; text-decoration-color: color-mix(in srgb, var(--muted) 60%, transparent); }
.imt-t.fuera .imt-cs { opacity: .55; }
.imt-cs { display: flex; flex-wrap: wrap; gap: 4px; padding-left: 25px; }
.imt-c { display: inline-flex; align-items: center; gap: 4px; height: 20px; padding: 0 7px; border-radius: 6px; font: 600 11px var(--font-ui); color: var(--fg-2); background: var(--surface-2); box-shadow: inset 0 0 0 1px var(--line); white-space: nowrap; }
.imt-c .ic { width: 12px; height: 12px; }
.imt-c .av { width: 15px; height: 15px; font-size: 8px; margin-left: -3px; }
.imt-c.late { color: color-mix(in srgb, var(--cu-ven) 85%, var(--fg)); background: color-mix(in srgb, var(--cu-ven) 12%, var(--surface)); box-shadow: none; }
.imt-c.soon { color: color-mix(in srgb, var(--cu-tarde) 70%, var(--fg)); background: color-mix(in srgb, var(--cu-tarde) 15%, var(--surface)); box-shadow: none; }
.imt-c.ok { color: color-mix(in srgb, var(--cu-ok) 75%, var(--fg)); background: color-mix(in srgb, var(--cu-ok) 13%, var(--surface)); box-shadow: none; }
.imt-c.muted { color: var(--muted); }
.sheet-imp .sheet-f { gap: 10px; }
.imt-err { margin-right: auto; min-width: 0; flex: 1 1 220px; }
.imt-err:empty { display: block; }
@media (hover: hover) {
  .imt-ayuda summary:hover { background: color-mix(in srgb, var(--fg) 4%, transparent); }
  .imt-t:hover { background: var(--row-hover); }
}
@media (max-width: 860px) {
  .imt-b { grid-template-columns: minmax(0, 1fr); }
  .imt-prev { max-height: none; overflow: visible; }
  .imt-texto { min-height: 180px; }
}
@media (max-width: 560px) {
  .imt-dest .grid2 { grid-template-columns: minmax(0, 1fr); }
  .imt-pasos { padding-left: 30px; padding-right: 12px; }
}
@media (prefers-reduced-motion: reduce) {
  .imt-ayuda summary::after, .imt-fuente { transition: none; }
}
/* =====================================================================
   Hosting: mensajes con el cliente, portal del cliente y correo
   ===================================================================== */
.hilos { display: flex; flex-wrap: wrap; gap: 6px; }
.chip-hilo { display: inline-flex; align-items: center; gap: 7px; height: 30px; max-width: 100%; padding: 0 12px; border-radius: 999px; border: 1px solid var(--line); background: var(--surface); color: var(--fg-2); font: 600 12.5px var(--font-ui); cursor: pointer; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; transition: background-color .15s, color .15s; }
.chip-hilo.activo { background: var(--ink); border-color: var(--ink); color: var(--on-ink); }
.chip-hilo .nb { min-width: 18px; height: 18px; padding: 0 5px; border-radius: 999px; display: inline-grid; place-items: center; font: 700 10px/1 var(--font-mono); font-variant-numeric: tabular-nums; color: #fff; background: var(--danger); }
@media (hover: hover) { .chip-hilo:not(.activo):hover { background: var(--nav-hover); } }
.hilo { max-height: min(460px, 56vh); overflow-y: auto; overscroll-behavior: contain; padding: 2px 2px 6px; }
.hilo .visto, .pt-msgs .visto { margin: 0; justify-self: end; font-size: 11.5px; color: var(--muted); }
.nota .pill { height: 20px; font-size: 11px; padding: 0 8px; }
.nota .pill .ic { width: 12px; height: 12px; }
.pt-nuevo { border-color: color-mix(in srgb, var(--ok) 30%, var(--line)); background: color-mix(in srgb, var(--ok) 6%, var(--surface)); }
.pt-nuevo .secret { font-size: 12px; letter-spacing: 0; border-radius: 16px; }
.mm-aviso code { font-size: 12px; }
.grid2 > .full { grid-column: 1 / -1; }

/* ---- Portal del cliente ---- */
body.modo-portal #navSec, body.modo-portal #conn, body.modo-portal #topRun, body.modo-portal #btnYo, body.modo-portal #banner { display: none !important; }
body.modo-portal .brand { pointer-events: none; }
.pt-main { display: grid; gap: 18px; max-width: 1180px; margin-inline: auto; padding-bottom: 48px; }
.pt-hero { position: relative; overflow: hidden; display: grid; gap: 10px; padding: 26px 28px 30px; border-radius: var(--r-card); background: linear-gradient(118deg, color-mix(in oklab, var(--st-progreso) 15%, var(--surface)) 0%, color-mix(in oklab, var(--st-revision) 11%, var(--surface)) 58%, color-mix(in oklab, var(--st-terminado) 10%, var(--surface)) 100%); border: 1px solid var(--glass-line); box-shadow: inset 0 -7px 0 color-mix(in oklab, var(--st-progreso) 20%, transparent), var(--hl), 0 18px 40px -24px color-mix(in oklab, var(--st-progreso) 55%, transparent); }
.pt-hero h1 { margin: 0; font: 700 clamp(24px, 3.4vw, 34px)/1.1 var(--font-display); letter-spacing: -.025em; text-wrap: balance; }
.pt-hero p { margin: 0; max-width: 64ch; color: var(--fg-2); font-size: 14.5px; line-height: 1.5; }
.pt-hero .pt-pie { display: flex; flex-wrap: wrap; align-items: center; gap: 10px; margin-top: 4px; }
.pt-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(min(100%, 280px), 1fr)); gap: 14px; }
.pt-grid .card { padding: 16px 16px 15px; gap: 11px; }
.pt-grid .card-t { font-size: 15.5px; }
.pt-grid .card .tag .ic { margin-right: 4px; }
.pt-vacio { display: grid; justify-items: start; gap: 6px; padding: 26px; border: 1.5px dashed var(--line-2); border-radius: var(--r-card); background: var(--surface); color: var(--fg-2); }
#detalle.portal .d-ctrls, #detalle.portal .demo-tag, #detalle.portal .desk:not(#ptDesk), #detalle.portal #vVersion, #detalle.portal #vDescargar, #detalle.portal #vProblemas { display: none !important; }
#detalle.portal .d-name { pointer-events: none; }
.pt-desk { padding: 14px; gap: 12px; }
.pt-desk > * { flex: none; }
.pt-desk .pt-chat { flex: 1 1 auto; min-height: 220px; display: flex; flex-direction: column; gap: 10px; }
.pt-msgs { flex: 1; min-height: 120px; overflow-y: auto; overscroll-behavior: contain; align-content: start; padding: 2px; }
.pt-aprob .row { gap: 8px; }
.pt-aprob .row b { font-weight: 600; }
.pt-cambios { display: grid; gap: 8px; }
.pt-cambios .textarea { min-height: 96px; }
.pt-aprobada { border-color: color-mix(in srgb, var(--ok) 32%, var(--line)); background: color-mix(in srgb, var(--ok) 7%, var(--surface)); }
@media (max-width: 1023px) {
  .pt-desk .pt-chat { min-height: 0; }
  .pt-msgs { max-height: 52vh; }
}
@media (max-width: 560px) {
  .pt-hero { padding: 20px 18px 24px; }
}
/* Con la pestaña «Cliente», las seis pestañas del proyecto caben en el panel. */
#detalle .tabs:has(.tab[data-tab="cliente"]) { margin-inline: 6px; padding: 3px; }
#detalle .tabs:has(.tab[data-tab="cliente"]) .tab { padding: 0 5px; gap: 4px; }

/* ---- ManyChat ---- */
.mch-pag { margin: 0; font-size: 12.5px; }
.mch-pag:empty { display: none; }
.mch-mas { border: 1px solid var(--line); border-radius: 14px; padding: 10px 14px; background: var(--surface); }
.mch-mas summary { cursor: pointer; font: 600 13px var(--font-ui); color: var(--fg-2); }
.mch-hook { display: grid; gap: 8px; }
.mch-hook p { margin: 0; font-size: 12.5px; line-height: 1.5; }
.mch-hook .secret { font-size: 12px; letter-spacing: 0; border-radius: 16px; }
.mch-hook .linklike { justify-self: start; font-size: 12.5px; }
.en-resp { display: flex; flex-wrap: wrap; align-items: center; gap: 6px; margin: 8px 0 0; font-size: 13px; color: var(--ok); }
.en-resp .ic { width: 15px; height: 15px; }

/* ---------------------------------------------------------------- equipo: personas, áreas, diarias y productividad */
:root { --m6: #1971C2; --m7: #E67700; --m8: #0CA678; --m9: #AE3EC9; --m10: #5C940D; --m11: #D6336C; --m12: #3B5BDB; }
@media (prefers-color-scheme: dark) { :root:not([data-theme="light"]) { --m6: #4DABF7; --m7: #FFA94D; --m8: #38D9A9; --m9: #DA77F2; --m10: #94D82D; --m11: #F06595; --m12: #748FFC; } }
:root[data-theme="dark"] { --m6: #4DABF7; --m7: #FFA94D; --m8: #38D9A9; --m9: #DA77F2; --m10: #94D82D; --m11: #F06595; --m12: #748FFC; }
@media (max-width: 980px) { .nav-sec { grid-template-columns: repeat(6, minmax(0, 1fr)); } }
@media (max-width: 680px) { .nav-sec { grid-template-columns: repeat(3, minmax(0, 1fr)); } }
.av-md { width: 34px; height: 34px; font-size: 13px; }
.kt-sheet { width: min(640px, 100%); }
.sheet-xs { width: min(440px, 100%); }

/* desplegable de personas con buscador */
.cb { position: relative; min-width: 0; }
.cb-btn { width: 100%; min-width: 0; height: 44px; display: flex; align-items: center; gap: 9px; padding: 0 12px 0 7px; border: 1px solid var(--line-2); border-radius: 999px; background: var(--surface); box-shadow: inset 0 1px 2px rgb(18 21 26 / .04); color: var(--fg); font: inherit; text-align: left; cursor: pointer; transition: border-color .15s, background-color .15s, box-shadow .15s; }
.cb-btn:disabled { cursor: default; opacity: .75; }
.cb-btn:focus-visible, .cb-add:focus-visible { outline: 2px solid var(--focus); outline-offset: 2px; }
.cb-btn[aria-expanded="true"] { border-color: color-mix(in srgb, var(--st-progreso) 55%, var(--line-2)); box-shadow: 0 0 0 3px color-mix(in srgb, var(--st-progreso) 16%, transparent); }
.cb-tx { display: grid; min-width: 0; line-height: 1.25; }
.cb-tx b { font-weight: 600; font-size: 13px; overflow: hidden; text-overflow: ellipsis; white-space: nowrap; }
.cb-tx small { font-size: 11.5px; color: var(--muted); overflow: hidden; text-overflow: ellipsis; white-space: nowrap; }
.cb-tu { color: var(--muted); font-weight: 500; }
.cb-chev { width: 16px; height: 16px; margin-left: auto; flex: none; color: var(--muted); transition: transform .2s var(--ease-out); }
.cb-btn[aria-expanded="true"] .cb-chev { transform: rotate(180deg); }
.cb-chips { display: flex; flex-wrap: wrap; align-items: center; gap: 6px; min-height: 44px; padding: 6px; border: 1px solid var(--line-2); border-radius: 22px; background: var(--surface); box-shadow: inset 0 1px 2px rgb(18 21 26 / .04); }
.cb-chip { --m: var(--muted); display: inline-flex; align-items: center; gap: 5px; height: 30px; max-width: 100%; padding: 0 3px 0 4px; border-radius: 999px; background: color-mix(in srgb, var(--m) 11%, var(--surface)); box-shadow: inset 0 0 0 1px color-mix(in srgb, var(--m) 26%, transparent); font: 600 12px var(--font-ui); }
.cb-chip > span:not(.av) { overflow: hidden; text-overflow: ellipsis; white-space: nowrap; }
.cb-x { display: inline-grid; place-items: center; width: 22px; height: 22px; border: 0; border-radius: 50%; background: none; color: var(--muted); cursor: pointer; }
.cb-x .ic { width: 12px; height: 12px; }
.cb-add { display: inline-flex; align-items: center; gap: 5px; height: 30px; padding: 0 11px 0 8px; border: 1px dashed var(--line-2); border-radius: 999px; background: none; color: var(--fg-2); font: 600 12px var(--font-ui); cursor: pointer; }
.cb-add .ic { width: 14px; height: 14px; }
.cb-nadie { padding: 0 8px; font-size: 12.5px; color: var(--muted); }
@media (hover: hover) { .cb-btn:not(:disabled):hover { border-color: color-mix(in srgb, var(--fg) 25%, var(--line-2)); } .cb-x:hover { background: var(--row-hover); color: var(--fg); } .cb-add:hover { background: var(--surface-2); color: var(--fg); } }
#cbPop { z-index: 76; position: fixed; display: grid; grid-template-rows: auto minmax(0, 1fr); gap: 4px; max-height: min(380px, 70vh); padding: 6px; }
#cbPop .search { flex: none; height: 38px; }
.cb-l { list-style: none; margin: 0; padding: 0; overflow: auto; overscroll-behavior: contain; display: grid; align-content: start; gap: 1px; }
.cb-op { display: flex; align-items: center; gap: 10px; min-width: 0; padding: 7px 8px; border-radius: 13px; cursor: pointer; }
.cb-op.activo { background: color-mix(in srgb, var(--st-progreso) 10%, var(--surface)); }
.cb-op[aria-selected="true"] .cb-tx b { color: color-mix(in srgb, var(--st-progreso) 70%, var(--fg)); }
.cb-ok { margin-left: auto; display: inline-grid; color: var(--st-progreso); }
.cb-ok .ic { width: 16px; height: 16px; stroke-width: 2.6; }
.cb-mas { display: inline-grid; place-items: center; flex: none; width: 24px; height: 24px; border-radius: 50%; border: 1.5px dashed var(--line-2); color: var(--fg-2); }
.cb-mas .ic { width: 13px; height: 13px; }
.cb-crear { border-top: 1px solid var(--line); border-radius: 0 0 13px 13px; margin-top: 3px; padding-top: 9px; }
.cb-vacio { padding: 14px 10px; color: var(--muted); font-size: 12.5px; text-align: center; }

/* medidor de tiempo debajo del título */
.kt-medidor { display: grid; gap: 8px; padding: 10px 12px; border-radius: 18px; background: color-mix(in srgb, var(--st-progreso) 6%, var(--surface)); border: 1px solid color-mix(in srgb, var(--st-progreso) 20%, var(--line)); }
.kt-med-in { display: grid; grid-template-columns: auto minmax(0, 1fr) auto; align-items: center; gap: 10px; }
.kt-med-ic { display: grid; place-items: center; width: 34px; height: 34px; border-radius: 12px; background: color-mix(in srgb, var(--st-progreso) 14%, var(--surface)); color: color-mix(in srgb, var(--st-progreso) 85%, var(--fg)); }
.kt-med-ic .ic { width: 18px; height: 18px; }
.kt-med-tx { display: grid; gap: 1px; min-width: 0; }
.kt-med-tx b { font-size: 13.5px; font-variant-numeric: tabular-nums; }
.kt-med-tx span { font-size: 12px; color: var(--fg-2); }
.kt-med-reloj { font: 700 16px var(--font-mono); letter-spacing: .02em; }
.kt-med-acc { display: flex; flex-wrap: wrap; gap: 6px; justify-content: flex-end; }
.kt-med-acc .btn .ic { width: 14px; height: 14px; }
.kt-med-in.falta .kt-med-ic { background: color-mix(in srgb, var(--cu-tarde) 18%, var(--surface)); color: color-mix(in srgb, var(--cu-tarde) 80%, var(--fg)); }
.kt-medidor:has(.falta) { background: color-mix(in srgb, var(--cu-tarde) 8%, var(--surface)); border-color: color-mix(in srgb, var(--cu-tarde) 32%, var(--line)); }
.kt-medidor:has(.corriendo) { background: color-mix(in srgb, var(--ok) 8%, var(--surface)); border-color: color-mix(in srgb, var(--ok) 32%, var(--line)); }
.kt-med-in.corriendo .kt-med-ic { background: color-mix(in srgb, var(--ok) 16%, var(--surface)); color: color-mix(in srgb, var(--ok) 85%, var(--fg)); animation: pulsoCrono 1.8s var(--ease-inout) infinite; }
@keyframes pulsoCrono { 0%, 100% { box-shadow: 0 0 0 0 color-mix(in srgb, var(--ok) 40%, transparent); } 50% { box-shadow: 0 0 0 6px color-mix(in srgb, var(--ok) 0%, transparent); } }
@media (prefers-reduced-motion: reduce) { .kt-med-in.corriendo .kt-med-ic { animation: none; } .cb-chev { transition: none; } }
.kt-med-regs summary { cursor: pointer; font-size: 12px; font-weight: 600; color: var(--link); width: max-content; }
.kt-med-regs .entries { margin-top: 6px; }
.kt-mano { display: grid; gap: 8px; padding: 10px; border-radius: 18px; border: 1px dashed var(--line-2); background: var(--surface); }
.kt-mano-g { display: grid; grid-template-columns: 110px 160px minmax(0, 1fr); gap: 8px; }
.kt-mano-f { display: flex; align-items: center; gap: 8px; justify-content: flex-end; flex-wrap: wrap; }
.kt-mano-f .login-err { margin-right: auto; }

/* documentos y entregables */
.kt-docs { display: grid; gap: 10px; }
.kt-doc { display: grid; gap: 8px; padding: 10px 12px; border-radius: 18px; border: 1px solid var(--line); background: var(--surface); }
.kt-doc-h { display: flex; align-items: center; justify-content: space-between; gap: 8px; }
.kt-doc-h .n { font: 600 11px var(--font-mono); color: var(--muted); letter-spacing: 0; }
.kt-subir { position: relative; cursor: pointer; }
.kt-subir input { position: absolute; width: 1px; height: 1px; opacity: 0; pointer-events: none; }
.kt-subir:focus-within { outline: 2px solid var(--focus); outline-offset: 2px; }
.kt-subir .ic { width: 14px; height: 14px; }
.kt-files { list-style: none; margin: 0; padding: 0; display: grid; gap: 4px; }
.kt-file { display: grid; grid-template-columns: 30px minmax(0, 1fr) auto; align-items: center; gap: 9px; padding: 6px 6px 6px 7px; border-radius: 13px; background: var(--surface-2); }
.kt-file.cola { background: none; border: 1px dashed var(--line-2); }
.kt-file-ic { display: grid; place-items: center; width: 30px; height: 30px; border-radius: 10px; background: var(--surface); color: var(--fg-2); }
.kt-file-ic .ic { width: 15px; height: 15px; }
.kt-file-tx { display: grid; min-width: 0; line-height: 1.3; }
.kt-file-tx > .linklike, .kt-file-tx > b { font-size: 13px; overflow: hidden; text-overflow: ellipsis; white-space: nowrap; }
.kt-file-tx small { font-size: 11px; color: var(--muted); overflow: hidden; text-overflow: ellipsis; white-space: nowrap; }
.kt-file-tx small .linklike { font-size: 11px; }
.kt-doc-vacio { margin: 0; font-size: 12.5px; color: var(--muted); }
.kt-subiendo { display: flex; align-items: center; gap: 8px; margin: 0; font-size: 12.5px; color: var(--fg-2); }
.kt-subiendo .spinner { width: 15px; height: 15px; border-width: 2px; }
.x-btn.seguro { color: var(--danger); background: color-mix(in srgb, var(--danger) 12%, transparent); }

/* lo que se suma a la línea de una tarea */
.ta-area { --fx: var(--muted); display: inline-flex; align-items: center; height: 18px; padding: 0 7px; border-radius: 999px; background: color-mix(in srgb, var(--fx) 12%, var(--surface)); color: color-mix(in srgb, var(--fx) 78%, var(--fg)); font: 600 10.5px var(--font-ui); white-space: nowrap; }
.ta-apoyo { display: inline-flex; align-items: center; }
.ta-apoyo .av { box-shadow: 0 0 0 1.5px var(--surface), inset 0 0 0 1.5px color-mix(in srgb, var(--m) 50%, transparent); }
.ta-apoyo .av + .av { margin-left: -5px; }
.ta-apoyo-mas { margin-left: 3px; font: 700 10px var(--font-mono); color: var(--muted); }
.ta-min, .ta-docs { display: inline-flex; align-items: center; gap: 3px; font-variant-numeric: tabular-nums; white-space: nowrap; }
.ta-apoyo-tag { display: inline-flex; align-items: center; height: 18px; padding: 0 7px; border-radius: 999px; background: color-mix(in srgb, var(--st-revision) 14%, var(--surface)); color: color-mix(in srgb, var(--st-revision) 78%, var(--fg)); font: 700 10.5px var(--font-ui); white-space: nowrap; }
.mt-diaria { cursor: default; }
.tl-pie .ta-min, .tl-pie .ta-docs, .ta-card .meta .ta-min, .ta-card .meta .ta-docs { font-size: 11px; color: var(--muted); }
.tl-pie .ta-min .ic, .tl-pie .ta-docs .ic, .ta-card .meta .ic { width: 12px; height: 12px; }

/* tareas diarias */
.di-semana { display: flex; align-items: center; gap: 6px; min-width: 0; }
.di-dias { flex: 1; min-width: 0; display: grid; grid-template-columns: repeat(7, minmax(0, 1fr)); gap: 6px; }
.di-dia { display: grid; justify-items: center; gap: 3px; min-width: 0; padding: 8px 2px 8px; border-radius: 16px; border: 1px solid var(--line); background: var(--surface); color: var(--fg); font: inherit; cursor: pointer; transition: background-color .15s, color .15s, border-color .15s, transform .15s var(--ease-out); }
.di-dn { font: 600 10.5px var(--font-ui); letter-spacing: .05em; text-transform: uppercase; color: var(--muted); }
.di-num { font: 700 19px/1 var(--font-display); font-variant-numeric: tabular-nums; letter-spacing: -.02em; }
.di-pt { display: block; width: 58%; height: 4px; border-radius: 999px; background: var(--track); overflow: hidden; }
.di-pt i { display: block; height: 100%; border-radius: 999px; background: var(--st-terminado); }
.di-dia.hoy { border-color: color-mix(in srgb, var(--st-progreso) 50%, var(--line)); }
.di-dia.hoy .di-dn { color: color-mix(in srgb, var(--st-progreso) 80%, var(--fg)); }
.di-dia[aria-pressed="true"] { background: var(--ink); border-color: transparent; color: var(--on-ink); }
.di-dia[aria-pressed="true"] .di-dn { color: color-mix(in srgb, var(--on-ink) 72%, transparent); }
.di-dia[aria-pressed="true"] .di-pt { background: color-mix(in srgb, var(--on-ink) 22%, transparent); }
.di-dia:active { transform: scale(.95); }
.di-dia:focus-visible { outline: 2px solid var(--focus); outline-offset: 2px; }
@media (hover: hover) { .di-dia:not([aria-pressed="true"]):hover { background: var(--surface-2); } }
.di-flecha .ic { width: 18px; height: 18px; }
.di-hoy { flex: none; }
.di-rapida { display: flex; gap: 8px; align-items: center; }
.di-rapida .input { flex: 1; }
.di-rapida .btn .ic { width: 15px; height: 15px; }
.di-acc { display: flex; align-items: center; gap: 6px; }
.di-crono { display: inline-flex; align-items: center; gap: 5px; height: 26px; padding: 0 9px; border-radius: 999px; border: 1px solid var(--line-2); background: var(--surface); color: var(--fg-2); font: 600 11.5px var(--font-ui); cursor: pointer; }
.di-crono .ic { width: 12px; height: 12px; }
.di-crono.on { background: color-mix(in srgb, var(--ok) 13%, var(--surface)); border-color: color-mix(in srgb, var(--ok) 38%, var(--line)); color: color-mix(in srgb, var(--ok) 80%, var(--fg)); }
.di-crono .mono { font-variant-numeric: tabular-nums; }
.di-crono:focus-visible { outline: 2px solid var(--focus); outline-offset: 2px; }
@media (hover: hover) { .di-crono:not(.on):hover { background: var(--surface-2); color: var(--fg); } }
.di-fila.corriendo { box-shadow: inset 3px 0 0 var(--ok); }
.di-res-n { display: flex; align-items: baseline; gap: 8px; padding: 0 4px; }
.di-res-n b { font: 700 30px/1 var(--font-display); letter-spacing: -.03em; font-variant-numeric: tabular-nums; }
.di-res-n span { color: var(--fg-2); font-size: 13px; }
.di-res .meter { margin: 10px 4px 12px; --c: var(--st-terminado); }
.di-res-l { list-style: none; margin: 0; padding: 0 4px; display: grid; gap: 7px; font-size: 13px; }
.di-res-l li { display: flex; align-items: center; justify-content: space-between; gap: 8px; }
.di-res-l li span { display: inline-flex; align-items: center; gap: 6px; color: var(--fg-2); }
.di-res-l .ic { width: 14px; height: 14px; }
.di-res-l b { font-variant-numeric: tabular-nums; }
.di-sem-f { grid-template-columns: 34px minmax(0, 1fr) 40px; }
.di-sem-d { font: 600 11.5px var(--font-ui); color: var(--muted); }
.di-sem-f.sel .di-sem-d { color: var(--fg); }
#diLista { display: grid; gap: 16px; align-content: start; }

/* equipo */
.eq-ventana { gap: 16px; }
.eq-bar { display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: 10px 14px; }
.eq-bar .sub-sec { margin: 0; }
.eq-tool { flex: 1 1 320px; justify-content: flex-end; }
.eq-tool .search { max-width: 440px; }
.eq-areas { display: grid; grid-template-columns: repeat(auto-fill, minmax(min(100%, 300px), 1fr)); gap: 14px; align-items: start; }
.eq-area { --c: var(--muted); display: grid; gap: 8px; padding: 12px; border-radius: var(--r-card); background: var(--surface); border: 1px solid var(--line); box-shadow: var(--hl), inset 0 3px 0 color-mix(in srgb, var(--c) 70%, transparent); min-width: 0; }
.eq-area-h { display: flex; align-items: center; gap: 8px; padding: 2px 4px 4px; }
.eq-area-h h3 { margin: 0; font: 700 14.5px var(--font-display); letter-spacing: -.01em; }
.eq-cuenta { margin-left: auto; font-size: 12px; color: var(--muted); }
.eq-dot { flex: none; width: 10px; height: 10px; border-radius: 50%; background: var(--c); box-shadow: 0 0 0 3px color-mix(in srgb, var(--c) 18%, transparent); }
.eq-gente { display: grid; gap: 2px; }
.eq-p { display: grid; grid-template-columns: 34px minmax(0, 1fr) auto; align-items: center; gap: 10px; width: 100%; padding: 7px 8px; border: 0; border-radius: 14px; background: none; color: inherit; font: inherit; text-align: left; cursor: pointer; transition: background-color .15s, transform .15s var(--ease-out); }
.eq-p-tx { display: grid; min-width: 0; line-height: 1.3; }
.eq-p-tx b { font-size: 13.5px; font-weight: 600; overflow: hidden; text-overflow: ellipsis; white-space: nowrap; }
.eq-p-tx small { font-size: 12px; color: var(--muted); overflow: hidden; text-overflow: ellipsis; white-space: nowrap; }
.eq-p-r { display: flex; align-items: center; gap: 6px; }
.eq-p.inactiva { opacity: .62; }
.eq-p:active { transform: scale(.985); }
.eq-p:focus-visible { outline: 2px solid var(--focus); outline-offset: 1px; }
@media (hover: hover) { .eq-p:hover { background: var(--row-hover); } }
.eq-rol { display: inline-flex; align-items: center; height: 20px; padding: 0 8px; border-radius: 999px; background: color-mix(in srgb, var(--st-revision) 14%, var(--surface)); color: color-mix(in srgb, var(--st-revision) 78%, var(--fg)); font: 700 10.5px var(--font-ui); white-space: nowrap; }
.eq-rol.trab { background: var(--surface-2); color: var(--fg-2); }
.eq-rol.off { background: color-mix(in srgb, var(--danger) 11%, var(--surface)); color: color-mix(in srgb, var(--danger) 80%, var(--fg)); }
.eq-n { min-width: 22px; height: 22px; padding: 0 6px; border-radius: 999px; display: inline-grid; place-items: center; font: 700 11px/1 var(--font-mono); font-variant-numeric: tabular-nums; background: var(--surface-2); color: var(--fg-2); }
.eq-n.late { background: color-mix(in srgb, var(--danger) 13%, var(--surface)); color: var(--danger); }
.eq-vacia { margin: 0; padding: 12px; border: 1px dashed var(--line-2); border-radius: 14px; color: var(--muted); font-size: 12.5px; text-align: center; }

/* ventana de una persona */
.pe-sheet { width: min(640px, 100%); }
.pe-cab { display: flex; align-items: center; gap: 14px; min-width: 0; }
.pe-cab-tx { display: grid; gap: 3px; min-width: 0; }
.pe-cab-tx b { font: 700 18px/1.2 var(--font-display); letter-spacing: -.015em; overflow-wrap: anywhere; }
.pe-cab-tx > span { font-size: 13px; color: var(--fg-2); }
.pe-pills { display: flex; flex-wrap: wrap; gap: 6px; margin-top: 2px; }
.pe-acc { display: flex; flex-wrap: wrap; gap: 8px; }
.pe-acc .btn .ic { width: 14px; height: 14px; }
.pe-clave { display: grid; gap: 8px; padding: 10px 12px; border-radius: 16px; background: color-mix(in srgb, var(--st-ajustes) 9%, var(--surface)); border: 1px solid color-mix(in srgb, var(--st-ajustes) 28%, var(--line)); }
.pe-clave p { margin: 0; font-size: 13px; }
.pe-datos { display: grid; grid-template-columns: repeat(auto-fill, minmax(min(100%, 124px), 1fr)); gap: 10px 16px; margin: 0; padding: 12px; border-radius: 16px; background: var(--surface-2); }
.pe-datos div { display: grid; gap: 2px; min-width: 0; }
.pe-datos dt { font: 600 10.5px var(--font-ui); letter-spacing: .06em; text-transform: uppercase; color: var(--muted); }
.pe-datos dd { margin: 0; font-size: 13.5px; font-weight: 600; overflow-wrap: anywhere; }
.pe-datos dd.muted { font-weight: 500; }
.pe-kpis { display: grid; grid-template-columns: repeat(auto-fit, minmax(min(100%, 112px), 1fr)); gap: 8px; }
.pe-kpi { display: grid; gap: 2px; padding: 10px 12px; border-radius: 16px; border: 1px solid var(--line); background: var(--surface); }
.pe-kpi b { font: 700 21px/1.1 var(--font-display); letter-spacing: -.02em; font-variant-numeric: tabular-nums; }
.pe-kpi span { font-size: 11.5px; color: var(--muted); }
.pe-kpi.ok b { color: color-mix(in srgb, var(--cu-ok) 85%, var(--fg)); }
.pe-kpi.mal b { color: var(--danger); }
.pe-tabs { display: flex; gap: 6px; overflow-x: auto; scrollbar-width: none; padding: 2px; margin: 0 -2px; }
.pe-tabs::-webkit-scrollbar { display: none; }
.pe-tabs button { display: inline-flex; align-items: center; gap: 6px; flex: none; height: 32px; padding: 0 12px; border-radius: 999px; border: 1px solid var(--line-2); background: var(--surface); color: var(--fg-2); font: 600 12.5px var(--font-ui); cursor: pointer; }
.pe-tabs .n { font: 700 10.5px var(--font-mono); color: var(--muted); }
.pe-tabs button[aria-selected="true"] { background: var(--ink); border-color: transparent; color: var(--on-ink); }
.pe-tabs button[aria-selected="true"] .n { color: color-mix(in srgb, var(--on-ink) 70%, transparent); }
.pe-tabs button:focus-visible { outline: 2px solid var(--focus); outline-offset: 2px; }
.pe-lista { display: grid; gap: 5px; }
.pe-t { --c: var(--muted); display: grid; grid-template-columns: 9px minmax(0, 1fr) auto; align-items: center; gap: 10px; width: 100%; padding: 8px 10px; border-radius: 14px; border: 1px solid var(--line); background: var(--surface); color: inherit; font: inherit; text-align: left; cursor: pointer; }
.pe-t .dot { width: 8px; height: 8px; border-radius: 50%; background: var(--c); }
.pe-t-tx { display: grid; gap: 1px; min-width: 0; }
.pe-t-tx b { font-size: 13px; font-weight: 600; overflow-wrap: anywhere; }
.pe-t-tx small { font-size: 11.5px; color: var(--muted); }
.pe-t-tx small .late { color: var(--danger); }
.pe-t:focus-visible { outline: 2px solid var(--focus); outline-offset: 1px; }
@media (hover: hover) { .pe-t:hover { background: var(--surface-2); } }
.mt-cump.ven { background: color-mix(in srgb, var(--cu-ven) 13%, var(--surface)); color: color-mix(in srgb, var(--cu-ven) 82%, var(--fg)); }
.pe-ok { display: flex; align-items: flex-start; gap: 8px; margin: 0; font-size: 13.5px; }
.pe-ok .ic { flex: none; width: 18px; height: 18px; margin-top: 1px; color: var(--cu-ok); stroke-width: 2.6; }
.pe-acceso { display: flex; align-items: center; gap: 10px; font-size: 13px; color: var(--fg-2); }
.pe-acceso code { font: 600 14px var(--font-mono); color: var(--fg); padding: 4px 10px; border-radius: 9px; background: var(--surface-2); }
.pe-ayuda { margin: 0; font-size: 12.5px; color: var(--muted); }
#peListo { display: grid; gap: 12px; }

/* productividad */
.pr-kpis { grid-template-columns: repeat(4, minmax(0, 1fr)); }
.pr-tabla { display: grid; gap: 5px; }
.pr-fila { display: grid; grid-template-columns: minmax(0, 2.3fr) repeat(5, minmax(54px, .7fr)) minmax(130px, 1.4fr); align-items: center; gap: 10px; width: 100%; padding: 8px 12px; border-radius: 16px; border: 1px solid var(--line); background: var(--surface); color: inherit; font: inherit; text-align: left; cursor: pointer; transition: background-color .15s, transform .15s var(--ease-out); }
.pr-cab { padding: 0 12px; border: 0; background: none; cursor: default; font: 700 10.5px var(--font-ui); letter-spacing: .06em; text-transform: uppercase; color: var(--muted); }
.pr-p { display: flex; align-items: center; gap: 10px; min-width: 0; }
.pr-p-tx { display: grid; min-width: 0; line-height: 1.3; }
.pr-p-tx b { font-size: 13.5px; font-weight: 600; overflow: hidden; text-overflow: ellipsis; white-space: nowrap; }
.pr-p-tx small { font-size: 11.5px; color: var(--muted); overflow: hidden; text-overflow: ellipsis; white-space: nowrap; }
.pr-c { font: 700 14px var(--font-mono); font-variant-numeric: tabular-nums; }
.pr-c.ok { color: color-mix(in srgb, var(--cu-ok) 85%, var(--fg)); }
.pr-c.mal { color: var(--danger); }
.pr-pct { display: flex; align-items: center; gap: 8px; min-width: 0; }
.pr-barra { flex: 1; height: 6px; border-radius: 999px; background: var(--track); overflow: hidden; }
.pr-barra i { display: block; height: 100%; border-radius: 999px; background: var(--cu-ok); transition: width .6s var(--ease-expo); }
.pr-pct b { min-width: 42px; text-align: right; font: 700 12px var(--font-mono); font-variant-numeric: tabular-nums; }
button.pr-fila:active { transform: scale(.992); }
button.pr-fila:focus-visible { outline: 2px solid var(--focus); outline-offset: 1px; }
@media (hover: hover) { button.pr-fila:hover { background: var(--surface-2); } }
@media (max-width: 1100px) { .pr-kpis { grid-template-columns: repeat(2, minmax(0, 1fr)); } }
@media (max-width: 860px) {
  .pr-cab { display: none; }
  .pr-fila { grid-template-columns: repeat(5, minmax(0, 1fr)); gap: 8px 10px; padding: 10px 12px; }
  .pr-p, .pr-pct { grid-column: 1 / -1; }
  .pr-c::before { content: attr(data-l); display: block; font: 600 10px var(--font-ui); letter-spacing: .02em; color: var(--muted); white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
}
@media (max-width: 480px) { .pr-fila { grid-template-columns: repeat(3, minmax(0, 1fr)); } }
.pr-sheet { width: min(780px, 100%); }
.pr-sheet .sheet-h h2 { flex: 1; min-width: 0; }
.pr-sheet .sheet-h .select { margin-left: auto; }
@media (max-width: 560px) { .pr-sheet .sheet-h { flex-wrap: wrap; } .pr-sheet .sheet-h .select { order: 3; margin-left: 0; } }
.pd-kpis { grid-template-columns: repeat(auto-fit, minmax(min(100%, 104px), 1fr)); }
.pd-graf { display: grid; gap: 10px; padding: 12px 12px 8px; border-radius: 18px; border: 1px solid var(--line); background: var(--surface); }
.pd-g-h { display: flex; align-items: center; justify-content: space-between; gap: 10px; }
.pd-max { font: 500 11px var(--font-mono); color: var(--muted); white-space: nowrap; }
.pd-barras { position: relative; display: flex; align-items: flex-end; gap: 2px; height: 150px; padding-bottom: 18px; }
.pd-barras::after { content: ""; position: absolute; left: 0; right: 0; bottom: 18px; height: 1px; background: var(--line); }
.pd-b { position: relative; flex: 1 1 0; min-width: 0; height: 100%; display: flex; flex-direction: column; justify-content: flex-end; }
.pd-b i { display: block; width: 100%; border-radius: 4px 4px 0 0; background: var(--st-progreso); transition: height .5s var(--ease-expo), opacity .15s; }
.pd-b span { position: absolute; left: 50%; bottom: -17px; transform: translateX(-50%); font: 500 10px var(--font-ui); color: var(--muted); white-space: nowrap; }
@media (hover: hover) { .pd-barras:hover .pd-b:not(:hover) i { opacity: .55; } }
.pd-proys { display: grid; gap: 8px; }
.pd-pr { grid-template-columns: minmax(0, 150px) minmax(0, 1fr) 52px; }
.pd-pr-n { font-size: 12.5px; overflow: hidden; text-overflow: ellipsis; white-space: nowrap; }

/* tiempo para entregar, áreas y editor de personas */
.tt-tx { margin: 0; font-size: 14px; line-height: 1.45; }
.tt-ayuda { margin: 0; font-size: 12px; color: var(--muted); }
.ar-lista { list-style: none; margin: 0; padding: 0; display: grid; gap: 6px; }
.ar-lista li { display: grid; grid-template-columns: 10px minmax(0, 1fr) auto auto; align-items: center; gap: 8px; }
.ar-lista .ar-vacia { display: block; color: var(--muted); font-size: 12.5px; }
.ar-n { font-size: 11.5px; color: var(--muted); white-space: nowrap; }
.ar-nueva { display: flex; gap: 8px; }
.ar-nueva .btn .ic { width: 14px; height: 14px; }
@media (max-width: 560px) {
  .kt-med-in { grid-template-columns: auto minmax(0, 1fr); }
  .kt-med-acc { grid-column: 1 / -1; justify-content: flex-start; }
  .kt-mano-g { grid-template-columns: minmax(0, 1fr) minmax(0, 1fr); }
  .kt-mano-nota { grid-column: 1 / -1; }
  .di-semana { gap: 2px; }
  .di-dias { gap: 3px; }
  .di-dia { padding: 7px 0; border-radius: 13px; }
  .di-num { font-size: 16px; }
  .di-flecha { width: 30px; }
  .di-acc .ta-estado { max-width: 92px; }
  .eq-tool { flex-basis: 100%; }
  .eq-tool .search { max-width: none; }
  .pe-cab .av-lg { width: 40px; height: 40px; font-size: 15px; }
}
/* Eliminar proyectos: papelera en la tarjeta y en la fila, botón en el proyecto y ventana de confirmación */
.proy-del { flex: none; display: inline-grid; place-items: center; width: 28px; height: 28px; margin: -4px -5px -4px 0; padding: 0; border: 0; border-radius: 999px; background: transparent; color: var(--muted); cursor: pointer; transition: color .15s, background-color .15s, opacity .2s, transform .12s var(--ease-out); }
.proy-del .ic { width: 15px; height: 15px; }
.proy-del:hover, .proy-del:focus-visible { color: var(--danger); background: color-mix(in srgb, var(--danger) 12%, transparent); opacity: 1; }
.proy-del:focus-visible { outline: 2px solid var(--focus); outline-offset: 1px; }
.proy-del:active { transform: scale(.88); }
@media (hover: hover) { .card .proy-del, tbody tr .proy-del { opacity: .5; } .card:hover .proy-del, .card:focus-within .proy-del, tbody tr:hover .proy-del, tbody tr:focus-within .proy-del { opacity: 1; } }
.card:has(.proy-del:active) { transform: none; }
.th-del, .td-del { width: 1%; padding-left: 2px !important; padding-right: 8px !important; text-align: right; }
.td-del .proy-del { margin: 0; }
.d-borrar { color: var(--muted); }
.d-borrar:hover, .d-borrar:focus-visible { color: var(--danger); background: color-mix(in srgb, var(--danger) 10%, transparent); }
.bp-sheet .sheet-h { gap: 10px; }
.bp-ic { flex: none; display: inline-grid; place-items: center; width: 34px; height: 34px; border-radius: 12px; background: color-mix(in srgb, var(--danger) 13%, var(--surface)); color: var(--danger); }
.bp-ic .ic { width: 17px; height: 17px; }
.bp-tx { margin: 0; font-size: 14px; line-height: 1.45; overflow-wrap: anywhere; }
.bp-lista { list-style: none; margin: 0; padding: 4px 0; display: grid; border: 1px solid var(--line); border-radius: 14px; background: var(--surface-2); }
.bp-lista li { display: flex; align-items: center; gap: 10px; padding: 7px 12px; font-size: 13px; line-height: 1.35; color: var(--fg-2); }
.bp-li-ic { display: inline-flex; flex: none; color: var(--muted); }
.bp-nota { margin: 0; font-size: 12.5px; color: var(--muted); }
.bp-aviso { margin: 0; font-size: 12.5px; font-weight: 600; color: var(--danger); }
</style>
<!-- Contenido: módulo aparte (carpeta contenido/) -->
<link rel="stylesheet" href="contenido/contenido.css">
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
      <button type="button" data-seccion="proyectos" aria-pressed="true"><span data-ic="board"></span><span class="lbl">Proyectos</span></button>
      <button type="button" data-seccion="tareas" aria-pressed="false"><span data-ic="tareas"></span><span class="lbl"><span class="lbl-l">Mis tareas</span><span class="lbl-c">Tareas</span></span><span class="nb" id="nbTareas" hidden></span></button>
      <button type="button" data-seccion="diarias" aria-pressed="false"><span data-ic="sol"></span><span class="lbl">Diarias</span><span class="nb" id="nbDiarias" hidden></span></button>
      <button type="button" data-seccion="clientes" aria-pressed="false"><span data-ic="users"></span><span class="lbl">Clientes</span><span class="nb" id="nbClientes" hidden></span></button>
      <button type="button" data-seccion="ventas" aria-pressed="false"><span data-ic="embudo"></span><span class="lbl">Ventas</span></button>
      <button type="button" data-seccion="contenido" aria-pressed="false"><span data-ic="calendario"></span><span class="lbl">Contenido</span></button>
      <button type="button" data-seccion="equipo" aria-pressed="false"><span data-ic="equipo"></span><span class="lbl">Equipo</span></button>
    </nav>
    <span class="conn" id="conn" role="status"><span class="t">Conectando…</span></span>
    <div class="run" id="topRun" hidden></div>
    <button type="button" class="campana-btn" id="btnAvisos" hidden aria-haspopup="dialog" aria-expanded="false" aria-controls="panelAvisos" aria-label="Avisos" title="Avisos"><span data-ic="campana"></span><span class="nb" id="nbAvisos" hidden></span></button>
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
            <button type="button" class="btn" id="btnImportar" data-accion="imt-abrir" hidden title="Crea las tareas de un proyecto a partir de un listado: pegado, Word, Excel o CSV"><span data-ic="importar"></span><span class="btn-label">Importar tareas</span></button>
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

<main class="wrap seccion" id="misTareas" hidden aria-label="Mis tareas">
  <div class="dash-grid">
    <div class="ventana" id="mtPrincipal">
      <section class="crm-head">
        <div class="crm-head-tx"><h1 class="crm-t" id="mtTitulo">Mis tareas</h1><p class="crm-s" id="mtS">Cargando tareas…</p></div>
        <div class="row">
          <button type="button" class="btn" data-accion="mt-tablero" title="Las tareas de todo el equipo en columnas por estado"><span data-ic="board"></span><span class="btn-label">Tablero del equipo</span></button>
          <button type="button" class="btn btn-ink" id="mtNueva" data-accion="mt-nueva" title="Crear una tarea"><span data-ic="plus"></span><span class="btn-label">Nueva tarea</span></button>
        </div>
      </section>
      <div class="mt-quien" id="mtQuien" role="group" aria-label="Ver las tareas de"></div>
      <section class="sum" aria-label="Resumen de las tareas"><div class="states states-4" id="mtKpis" role="group" aria-label="Filtrar las tareas"></div></section>
      <div class="toolbar">
        <label class="search"><span data-ic="search"></span><input id="mtBuscar" type="search" placeholder="Buscar tarea o proyecto" aria-label="Buscar tarea" autocomplete="off"></label>
        <select class="select select-sm" id="mtProyecto" aria-label="Proyecto"></select>
        <select class="select select-sm" id="mtPeriodo" aria-label="Periodo del cumplimiento"></select>
      </div>
      <div class="dash-main" id="mtLista"><div class="skel"></div></div>
    </div>
    <aside class="side" id="mtLateral" aria-label="Cumplimiento del equipo"></aside>
  </div>
</main>

<main class="wrap seccion" id="diarias" hidden aria-label="Tareas diarias">
  <div class="dash-grid">
    <div class="ventana" id="diPrincipal">
      <section class="crm-head">
        <div class="crm-head-tx"><h1 class="crm-t" id="diTitulo">Tareas diarias</h1><p class="crm-s" id="diS">Cargando tareas…</p></div>
        <div class="row">
          <select class="select select-sm" id="diQuien" aria-label="De quién son las tareas" hidden></select>
          <button type="button" class="btn btn-ink" id="diNueva" data-accion="di-nueva" title="Una tarea diaria con todos sus datos"><span data-ic="plus"></span><span class="btn-label">Nueva tarea diaria</span></button>
        </div>
      </section>
      <div class="di-semana" id="diSemana"></div>
      <form class="di-rapida" id="diForm" autocomplete="off">
        <input class="input" id="diTexto" maxlength="160" placeholder="Escribe una tarea para este día y pulsa Enter" aria-label="Nueva tarea diaria">
        <button type="submit" class="btn btn-ink"><span data-ic="plus"></span><span class="btn-label">Añadir</span></button>
      </form>
      <div class="dash-main" id="diLista"><div class="skel"></div></div>
    </div>
    <aside class="side" id="diLateral" aria-label="Resumen del día"></aside>
  </div>
</main>

<main class="wrap seccion" id="equipo" hidden aria-label="Equipo">
  <div class="ventana eq-ventana">
    <section class="crm-head">
      <div class="crm-head-tx"><h1 class="crm-t" id="eqTitulo">Equipo</h1><p class="crm-s" id="eqS">Las personas del equipo por área.</p></div>
      <div class="row">
        <button type="button" class="btn" id="eqAreasBtn" data-accion="eq-areas" hidden title="Crear, renombrar o quitar áreas"><span data-ic="areas"></span><span class="btn-label">Áreas</span></button>
        <button type="button" class="btn btn-ink" id="eqNueva" data-accion="eq-nueva" hidden title="Crear el usuario de una persona nueva"><span data-ic="plus"></span><span class="btn-label">Nueva persona</span></button>
      </div>
    </section>
    <div class="eq-bar">
      <nav class="seg sub-sec" id="eqSub" aria-label="Vista del equipo">
        <span class="ind" aria-hidden="true"></span>
        <button type="button" data-eq-vista="personas" aria-pressed="true"><span data-ic="equipo"></span><span>Personas</span></button>
        <button type="button" data-eq-vista="productividad" aria-pressed="false"><span data-ic="barras"></span><span id="eqSubProd">Productividad</span></button>
      </nav>
      <div class="toolbar eq-tool" id="eqToolP"><label class="search"><span data-ic="search"></span><input id="eqBuscar" type="search" placeholder="Buscar por nombre, cargo o área" aria-label="Buscar persona" autocomplete="off"></label></div>
      <div class="toolbar eq-tool" id="eqToolR" hidden><select class="select select-sm" id="prPer" aria-label="Periodo"></select><select class="select select-sm" id="prArea" aria-label="Área"></select></div>
    </div>
    <div id="eqCuerpo" class="eq-cuerpo"></div>
  </div>
</main>

<main class="wrap seccion" id="crm" hidden aria-label="Clientes">
  <div class="dash-grid">
    <div class="ventana" id="crmPrincipal">
      <section class="crm-head">
        <div class="crm-head-tx"><div class="seg sub-sec" role="group" aria-label="Ver mis clientes o la base de datos"><span class="ind" aria-hidden="true"></span><button type="button" data-sub="clientes" aria-pressed="true"><span data-ic="users"></span>Mis clientes</button><button type="button" data-sub="base" aria-pressed="false"><span data-ic="base"></span>Base de datos<span class="n-base" hidden></span></button></div><h1 class="crm-t">Clientes</h1><p class="crm-s" id="crmS">Cargando clientes…</p></div>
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

<main class="wrap seccion" id="base" hidden aria-label="Base de datos">
  <div class="dash-grid">
    <div class="ventana" id="basePrincipal">
      <section class="crm-head">
        <div class="crm-head-tx"><div class="seg sub-sec" role="group" aria-label="Ver mis clientes o la base de datos"><span class="ind" aria-hidden="true"></span><button type="button" data-sub="clientes" aria-pressed="false"><span data-ic="users"></span>Mis clientes</button><button type="button" data-sub="base" aria-pressed="true"><span data-ic="base"></span>Base de datos<span class="n-base" hidden></span></button></div><h1 class="crm-t">Base de datos</h1><p class="crm-s" id="bdS">Cargando negocios…</p></div>
        <div class="row">
          <button type="button" class="btn" data-accion="plantillas" title="Plantillas de mensajes"><span data-ic="plantilla"></span><span class="btn-label">Plantillas</span></button>
          <button type="button" class="btn btn-ink" data-accion="bd-importar" title="Importar negocios desde un Excel o un CSV"><span data-ic="upload"></span><span class="btn-label">Importar Excel</span></button>
        </div>
      </section>
      <div class="seg bd-vistas" id="bdVistas" role="group" aria-label="Ver negocios, envíos o prospectos" hidden><span class="ind" aria-hidden="true"></span><button type="button" data-vista-bd="negocios" aria-pressed="true"><span data-ic="base"></span>Negocios</button><button type="button" data-vista-bd="envios" aria-pressed="false"><span data-ic="enviar"></span>Envíos</button><button type="button" data-vista-bd="prospectos" aria-pressed="false"><span data-ic="estrella"></span>Prospectos<span class="n-v" id="bdNPro" hidden></span></button></div>
      <div class="bd-vista" id="bdVNeg">
        <section class="sum" aria-label="Resumen de la base de datos"><div class="states states-4" id="bdKpis" role="group" aria-label="Filtrar la base de datos"></div></section>
        <div class="toolbar">
          <label class="search"><span data-ic="search"></span><input id="bdBuscar" type="search" placeholder="Buscar negocio, calle, teléfono o correo" aria-label="Buscar en la base de datos" autocomplete="off"></label>
          <select class="select select-sm" id="bdLoc" aria-label="Localización"></select>
          <select class="select select-sm" id="bdTipo" aria-label="Tipo de negocio"></select>
          <select class="select select-sm" id="bdEstado" aria-label="Estado"></select>
        </div>
        <div class="bd-filtros" id="bdChips" role="group" aria-label="Filtrar por datos de contacto"></div>
        <div class="bd-res" id="bdRes" hidden></div>
        <div class="dash-main" id="bdLista"><div class="skel"></div></div>
      </div>
      <div class="bd-vista" id="bdVEnv" hidden>
        <section class="sum" aria-label="Resumen de los envíos"><div class="states states-4" id="envKpis" role="group" aria-label="Filtrar los envíos"></div></section>
        <div class="toolbar">
          <label class="search"><span data-ic="search"></span><input id="envBuscar" type="search" placeholder="Buscar negocio, teléfono, correo o campaña" aria-label="Buscar en los envíos" autocomplete="off"></label>
          <select class="select select-sm" id="envCampana" aria-label="Campaña"></select>
          <select class="select select-sm" id="envEstado" aria-label="Estado del envío"></select>
        </div>
        <div class="bd-res" id="envRes" hidden></div>
        <div class="dash-main" id="envLista"><div class="skel"></div></div>
      </div>
      <div class="bd-vista" id="bdVPro" hidden>
        <section class="sum" aria-label="Resumen de los prospectos"><div class="states states-4" id="proKpis" role="group" aria-label="Filtrar los prospectos"></div></section>
        <div class="toolbar">
          <label class="search"><span data-ic="search"></span><input id="proBuscar" type="search" placeholder="Buscar prospecto o lo que respondió" aria-label="Buscar en los prospectos" autocomplete="off"></label>
          <select class="select select-sm" id="proEstado" aria-label="Estado del prospecto"></select>
        </div>
        <div class="bd-res" id="proRes" hidden></div>
        <div class="dash-main" id="proLista"></div>
      </div>
    </div>
    <aside class="side" id="bdLateral" aria-label="Campañas e importaciones">
      <section class="sec">
        <h2><span class="sq" style="--c:var(--ok)"><span data-ic="enviar"></span></span>Campañas<span class="badge" id="bdCampN">0</span></h2>
        <ul class="plist" id="bdCampanas"></ul>
      </section>
      <section class="sec">
        <h2><span class="sq" style="--c:var(--st-terminado)"><span data-ic="file"></span></span>Importaciones</h2>
        <ul class="plist" id="bdLotes"></ul>
      </section>
    </aside>
  </div>
  <div class="bd-sel" id="bdSel" role="region" aria-label="Negocios seleccionados" hidden><div class="bd-sel-in" id="bdSelIn"></div><div class="bd-est-menu" id="bdEstMenu" role="menu" aria-label="Cambiar el estado de los seleccionados" hidden></div></div>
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

<!-- Contenido: sección y ventanas -->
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
      <button type="button" class="btn btn-sm btn-ghost d-borrar" id="dBorrar" data-accion="proy-borrar" title="Eliminar este proyecto" hidden><span data-ic="trash"></span><span class="btn-label">Eliminar</span></button>
    </div>
  </header>
  <div class="d-body">
    <div class="stage">
      <div class="v-bar">
        <div class="seg seg-sm v-modo" id="vModo" role="group" aria-label="Qué ver del proyecto" hidden><span class="ind" aria-hidden="true"></span><button type="button" data-modo-v="vista" aria-pressed="true" title="La vista previa del proyecto"><span data-ic="eye"></span><span>Vista previa</span></button><button type="button" data-modo-v="tablero" aria-pressed="false" title="Las tareas del proyecto en columnas por estado"><span data-ic="board"></span><span>Tablero</span><span class="v-modo-n" id="vModoN"></span></button></div>
        <div class="tl-herr" id="tlHerr" hidden><div class="who-filter" id="tlQuien" role="group" aria-label="Ver las tarjetas de"></div><select class="select select-sm tl-fx" id="tlFuncion" aria-label="Ver las tarjetas de la función" hidden></select><span class="tl-avance" id="tlAvance"></span><button type="button" class="btn btn-sm btn-ghost tl-imp" id="tlImportar" data-accion="imt-abrir" hidden title="Importar un listado de tareas a este proyecto"><span data-ic="importar"></span><span class="tl-imp-l">Importar</span></button></div>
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
      <div class="v-tablero" id="vTablero" hidden><div class="tl-cols" id="tlCols"></div></div>
    </div>
    <aside class="desk" aria-label="Seguimiento del proyecto">
      <div class="tabs" role="tablist">
        <span class="ind" aria-hidden="true"></span>
        <button type="button" class="tab" role="tab" data-tab="tareas" aria-selected="true" aria-controls="tp-tareas">Tareas <span class="n" id="nTareas">0</span></button>
        <button type="button" class="tab" role="tab" data-tab="notas" aria-selected="false" aria-controls="tp-notas">Notas <span class="n" id="nNotas">0</span></button>
        <button type="button" class="tab" role="tab" data-tab="tiempo" aria-selected="false" aria-controls="tp-tiempo">Tiempo <span class="n" id="nTiempo">0 h</span></button>
        <button type="button" class="tab" role="tab" data-tab="detalles" aria-selected="false" aria-controls="tp-detalles">Detalles</button>
        <button type="button" class="tab" role="tab" data-tab="historial" aria-selected="false" aria-controls="tp-historial">Historial</button>
        <button type="button" class="tab" role="tab" data-tab="archivos" aria-selected="false" aria-controls="tp-archivos">Archivos</button>
      </div>
      <div class="tab-panel" id="tp-tareas" role="tabpanel">
        <div id="taResumen"></div>
        <form class="ta-nueva" id="taForm" autocomplete="off">
          <input class="input" id="taTitulo" maxlength="160" placeholder="Nueva tarea · Enter para agregar" aria-label="Nueva tarea">
          <div class="ta-nueva-f">
            <select class="select select-sm" id="taAsignado" aria-label="Asignar a"></select>
            <input class="input" id="taVence" type="date" aria-label="Fecha límite (opcional)" title="Fecha límite (opcional)">
            <button class="btn btn-ink btn-sm" type="submit"><span data-ic="plus"></span>Agregar</button>
          </div>
        </form>
        <div class="ta-imp" id="taImp" hidden><button type="button" class="linklike" data-accion="imt-abrir"><span data-ic="importar"></span>Importar un listado de tareas</button></div>
        <div class="ta-lista" id="taLista"></div>
      </div>
      <div class="tab-panel" id="tp-notas" role="tabpanel" hidden>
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
    <div class="sheet-h"><h2 id="mSubirT">Nuevo proyecto</h2><button type="button" class="btn btn-ghost btn-icon btn-sm" data-cerrar aria-label="Cerrar"><span data-ic="x"></span></button></div>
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
        <label class="field"><span>Tareas (opcional)</span><textarea class="textarea" id="sTareas" rows="3" maxlength="40000" placeholder="Diseño del inicio&#10;Maquetar el formulario&#10;Revisión con el cliente"></textarea></label>
        <p class="s-tareas-ayuda">Una por línea. Si pegas un listado con funciones (títulos) y tareas (viñetas), cada tarea queda con su función. Las que no dicen quién quedan para el encargado.</p>
        <p class="s-tareas-n" id="sTareasN" hidden></p>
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

<div class="modal" id="mTarea" hidden role="dialog" aria-modal="true" aria-labelledby="mTareaT">
  <form class="sheet sheet-sm kt-sheet" id="fTarea" novalidate>
    <div class="sheet-h"><h2 id="mTareaT">Tarea</h2><button type="button" class="btn btn-ghost btn-icon btn-sm" data-cerrar aria-label="Cerrar"><span data-ic="x"></span></button></div>
    <div class="sheet-b">
      <label class="field"><span>Proyecto</span><select class="select" id="ktProyecto"></select></label>
      <label class="field"><span>Tarea</span><input class="input" id="ktTitulo" maxlength="160" placeholder="Maquetar el formulario de contacto"></label>
      <div class="kt-medidor" id="ktMedidor" hidden aria-live="polite"></div>
      <div class="kt-mano" id="ktMano" hidden>
        <div class="kt-mano-g">
          <label class="field"><span>Horas</span><input class="input" id="ktmHoras" inputmode="decimal" placeholder="1,5" autocomplete="off"></label>
          <label class="field"><span>Día</span><input class="input" id="ktmFecha" type="date"></label>
          <label class="field kt-mano-nota"><span>Nota (opcional)</span><input class="input" id="ktmNota" maxlength="140" placeholder="Qué hiciste" autocomplete="off"></label>
        </div>
        <div class="kt-mano-f"><span class="login-err" id="ktmError" role="alert"></span><button type="button" class="btn btn-sm" data-accion="kt-mano">Cancelar</button><button type="button" class="btn btn-sm btn-ink" id="ktmGuardar" data-accion="kt-mano-guardar">Registrar</button></div>
      </div>
      <div class="grid2">
        <label class="field" id="ktFuncionW"><span>Función (opcional)</span><input class="input" id="ktFuncion" maxlength="80" list="ktFunciones" autocomplete="off" placeholder="Carrito, Pagos, Diseño…"><datalist id="ktFunciones"></datalist></label>
        <label class="field"><span>Área</span><select class="select" id="ktArea"></select></label>
      </div>
      <div class="grid2">
        <div class="field"><span id="ktAsignadoL">Asignar a</span><div class="cb" id="ktAsignado" role="group" aria-labelledby="ktAsignadoL"></div></div>
        <div class="field"><span id="ktApoyoL">Apoyo (opcional)</span><div class="cb cb-multi" id="ktApoyo" role="group" aria-labelledby="ktApoyoL"></div></div>
      </div>
      <div class="grid2">
        <label class="field"><span>Estado</span><select class="select" id="ktEstado"></select></label>
        <label class="field"><span>Prioridad</span><select class="select" id="ktPrio"></select></label>
        <label class="field"><span id="ktVenceL">Fecha límite</span><input class="input" id="ktVence" type="date"></label>
      </div>
      <label class="field"><span>Detalle (opcional)</span><textarea class="textarea" id="ktDetalle" maxlength="2000" rows="3" placeholder="Qué hay que hacer, enlaces y cuándo se da por hecha."></textarea></label>
      <div class="kt-docs" id="ktDocs"></div>
      <div class="row" style="justify-content:space-between;gap:8px"><p class="muted" id="ktInfo" style="margin:0;font-size:12px"></p><button type="button" class="linklike" data-accion="ta-ir-proyecto" id="ktIrProyecto" hidden>Ir al proyecto</button></div>
      <div class="login-err" id="ktError" role="alert"></div>
    </div>
    <div class="sheet-f"><button type="button" class="btn btn-ghost btn-sm" data-accion="ta-borrar" id="ktBorrar" style="margin-right:auto" hidden>Eliminar</button><button type="button" class="btn" data-cerrar>Cancelar</button><button type="submit" class="btn btn-ink" id="ktGuardar">Guardar</button></div>
  </form>
</div>

<div class="modal" id="mPersona" hidden role="dialog" aria-modal="true" aria-labelledby="mPersonaT">
  <div class="sheet pe-sheet">
    <div class="sheet-h"><h2 id="mPersonaT">Persona</h2><button type="button" class="btn btn-ghost btn-icon btn-sm" data-cerrar aria-label="Cerrar" style="margin-left:auto"><span data-ic="x"></span></button></div>
    <div class="sheet-b" id="pBody"></div>
  </div>
</div>

<div class="modal" id="mProd" hidden role="dialog" aria-modal="true" aria-labelledby="mProdT">
  <div class="sheet pr-sheet">
    <div class="sheet-h"><h2 id="mProdT">Productividad</h2><select class="select select-sm" id="pdPer" aria-label="Periodo"></select><button type="button" class="btn btn-ghost btn-icon btn-sm" data-cerrar aria-label="Cerrar"><span data-ic="x"></span></button></div>
    <div class="sheet-b" id="pdBody"></div>
  </div>
</div>

<div class="modal" id="mAreas" hidden role="dialog" aria-modal="true" aria-labelledby="mAreasT">
  <form class="sheet sheet-xs" id="fAreas" novalidate autocomplete="off">
    <div class="sheet-h"><h2 id="mAreasT">Áreas de la empresa</h2><button type="button" class="btn btn-ghost btn-icon btn-sm" data-cerrar aria-label="Cerrar" style="margin-left:auto"><span data-ic="x"></span></button></div>
    <div class="sheet-b">
      <p class="pe-ayuda">Cada persona y cada tarea pueden tener un área. En Equipo se ve una tarjeta por área. Si quitas un área, sus personas quedan «Sin área».</p>
      <ul class="ar-lista" id="arLista"></ul>
      <div class="ar-nueva"><input class="input" id="arNueva" maxlength="60" placeholder="Nueva área: Finanzas, Soporte…" aria-label="Nombre del área nueva"><button type="button" class="btn" data-accion="ar-agregar"><span data-ic="plus"></span>Agregar</button></div>
      <div class="login-err" id="arError" role="alert"></div>
    </div>
    <div class="sheet-f"><button type="button" class="btn" data-cerrar>Cancelar</button><button type="submit" class="btn btn-ink" id="arGuardar">Guardar áreas</button></div>
  </form>
</div>

<div class="modal" id="mPersonaEd" hidden role="dialog" aria-modal="true" aria-labelledby="mPersonaEdT">
  <form class="sheet sheet-sm" id="fPersonaEd" novalidate autocomplete="off">
    <div class="sheet-h"><h2 id="mPersonaEdT">Nueva persona</h2><button type="button" class="btn btn-ghost btn-icon btn-sm" data-cerrar aria-label="Cerrar" style="margin-left:auto"><span data-ic="x"></span></button></div>
    <div class="sheet-b" id="peCampos">
      <p class="pe-ayuda" id="peAyuda" hidden></p>
      <div class="grid2"><label class="field"><span>Nombre</span><input class="input" id="peNombre" maxlength="80" autocomplete="off"></label><label class="field"><span>Apellido</span><input class="input" id="peApellido" maxlength="80" autocomplete="off"></label></div>
      <label class="field"><span>Cargo</span><input class="input" id="peCargo" maxlength="80" placeholder="Diseñadora UX, Desarrollador back…" autocomplete="off"></label>
      <div class="grid2" id="peAdmin">
        <label class="field"><span>Área</span><select class="select" id="peArea"></select></label>
        <label class="field"><span>Tipo de usuario</span><select class="select" id="peRol"><option value="trabajador">Trabajador</option><option value="admin">Administrador</option></select></label>
      </div>
      <label class="field" id="peUsuarioW"><span>Usuario para entrar</span><input class="input mono" id="peUsuario" maxlength="30" autocapitalize="off" autocomplete="off" spellcheck="false" placeholder="maria"></label>
      <label class="field" id="peCorreoW" hidden><span>Correo para los avisos (opcional)</span><input class="input" id="peCorreo" type="email" maxlength="160" autocomplete="off" placeholder="nombre@empresa.com"></label>
      <p class="pe-ayuda">Un <b>administrador</b> crea proyectos, personas y áreas, y ve las tareas, los entregables y la productividad de todos. Un <b>trabajador</b> ve sus tareas y su productividad.</p>
      <div class="login-err" id="peError" role="alert"></div>
    </div>
    <div class="sheet-b" id="peListo" hidden></div>
    <div class="sheet-f"><button type="button" class="btn" data-cerrar id="peCancelar">Cancelar</button><button type="submit" class="btn btn-ink" id="peGuardar">Crear persona</button></div>
  </form>
</div>

<div class="modal" id="mTiempoTarea" hidden role="dialog" aria-modal="true" aria-labelledby="mTiempoTareaT">
  <form class="sheet sheet-xs" id="fTiempoTarea" novalidate autocomplete="off">
    <div class="sheet-h"><h2 id="mTiempoTareaT">¿Cuánto tiempo le dedicaste?</h2><button type="button" class="btn btn-ghost btn-icon btn-sm" data-cerrar aria-label="Cerrar" style="margin-left:auto"><span data-ic="x"></span></button></div>
    <div class="sheet-b">
      <p class="tt-tx" id="ttTexto"></p>
      <div class="grid2"><label class="field"><span>Horas</span><input class="input" id="ttHoras" inputmode="decimal" placeholder="1,5" autocomplete="off"></label><label class="field"><span>Día</span><input class="input" id="ttFecha" type="date"></label></div>
      <label class="field"><span>Nota (opcional)</span><input class="input" id="ttNota" maxlength="140" placeholder="Qué hiciste" autocomplete="off"></label>
      <p class="tt-ayuda">Escribe las horas con decimales: 0,5 es media hora y 1,25 es una hora y cuarto.</p>
      <div class="login-err" id="ttError" role="alert"></div>
    </div>
    <div class="sheet-f"><button type="button" class="btn" data-cerrar>Cancelar</button><button type="submit" class="btn btn-ink" id="ttOk">Guardar y terminar</button></div>
  </form>
</div>

<div class="modal" id="mBorrarProy" hidden role="dialog" aria-modal="true" aria-labelledby="mBorrarProyT" aria-describedby="bpTexto">
  <form class="sheet sheet-xs bp-sheet" id="fBorrarProy" novalidate autocomplete="off">
    <div class="sheet-h"><span class="bp-ic" aria-hidden="true"><span data-ic="trash"></span></span><h2 id="mBorrarProyT">Eliminar proyecto</h2><button type="button" class="btn btn-ghost btn-icon btn-sm" data-cerrar aria-label="Cerrar" style="margin-left:auto"><span data-ic="x"></span></button></div>
    <div class="sheet-b">
      <p class="bp-tx" id="bpTexto">Vas a eliminar <b id="bpNombre"></b> con todo lo que tiene:</p>
      <ul class="bp-lista" id="bpLista"></ul>
      <p class="bp-nota" id="bpCliente" hidden></p>
      <p class="bp-aviso">Esto no se puede deshacer.</p>
      <div class="login-err" id="bpError" role="alert"></div>
    </div>
    <div class="sheet-f"><button type="button" class="btn" data-cerrar id="bpCancelar">Cancelar</button><button type="submit" class="btn btn-danger btn-ink" id="bpOk">Eliminar proyecto</button></div>
  </form>
</div>

<div class="menu cb-pop" id="cbPop" role="dialog" aria-label="Elegir persona" hidden>
  <label class="search"><span data-ic="search"></span><input id="cbQ" type="search" autocomplete="off" role="combobox" aria-controls="cbL" aria-expanded="true" aria-autocomplete="list" aria-label="Buscar persona"></label>
  <ul class="cb-l" id="cbL" role="listbox" aria-label="Personas"></ul>
</div>

<div class="modal" id="mImpTareas" hidden role="dialog" aria-modal="true" aria-labelledby="mImpTareasT">
  <form class="sheet sheet-imp" id="fImpTareas" novalidate autocomplete="off">
    <div class="sheet-h"><h2 id="mImpTareasT">Importar tareas</h2><button type="button" class="btn btn-ghost btn-icon btn-sm" data-cerrar aria-label="Cerrar"><span data-ic="x"></span></button></div>
    <div class="sheet-b imt-b">
      <div class="imt-col">
        <details class="imt-ayuda" id="imtAyuda">
          <summary><span data-ic="info"></span><span id="imtAyudaT">¿Cómo traigo el listado?</span></summary>
          <ol class="imt-pasos">
            <li><span id="imtPaso1">En el chat donde armaste el plan, envía estas instrucciones:</span>
              <pre class="imt-prompt" id="imtPrompt"></pre>
              <button type="button" class="btn btn-sm" data-accion="imt-copiar"><span data-ic="copy"></span><span class="btn-label">Copiar las instrucciones</span></button></li>
            <li><span>Copia la respuesta y pégala abajo. Si te dio un archivo (.md, .docx, .xlsx o .csv), súbelo.</span></li>
            <li><span>Revisa la vista previa, quita lo que no quieras y pulsa Importar.</span></li>
          </ol>
        </details>
        <div class="imt-fuente" id="imtFuente">
          <label class="imt-lbl" for="imtTexto">Listado de funciones y tareas</label>
          <textarea class="textarea imt-texto" id="imtTexto" rows="10" spellcheck="false" placeholder="Pega aquí el listado. Por ejemplo:&#10;&#10;# Tienda online&#10;## Carrito&#10;- Agregar productos al carrito @oscar (30/06/2027) !alta&#10;- Calcular el costo del envío&#10;## Pagos&#10;- Conectar la pasarela de pagos @david"></textarea>
          <div class="imt-arch">
            <label class="btn btn-sm imt-subir"><input type="file" id="imtArchivo" accept=".md,.markdown,.txt,.csv,.tsv,.json,.docx,.xlsx,.xlsm"><span data-ic="upload"></span>Subir archivo</label>
            <span class="imt-arch-n" id="imtArchivoN"></span>
            <button type="button" class="btn btn-ghost btn-icon btn-sm" id="imtQuitar" data-accion="imt-quitar-archivo" title="Quitar el archivo" aria-label="Quitar el archivo" hidden><span data-ic="x"></span></button>
            <span class="imt-formatos">Markdown, Word, Excel, CSV o JSON. También puedes soltarlo aquí.</span>
          </div>
        </div>
      </div>
      <div class="imt-col">
        <div class="imt-dest">
          <label class="field"><span>Importar en</span><select class="select" id="imtProyecto"></select></label>
          <div class="grid2" id="imtNuevoF">
            <label class="field"><span>Nombre del proyecto</span><input class="input" id="imtNombre" maxlength="120" placeholder="Se toma del título del listado"></label>
            <label class="field"><span>Encargado</span><select class="select" id="imtEnc"></select></label>
          </div>
          <div class="grid2">
            <label class="field"><span>Si una tarea no dice quién</span><select class="select" id="imtAsig"></select></label>
            <label class="field" id="imtSubF" hidden><span>Los subpuntos son</span><select class="select" id="imtSub"><option value="detalle">El detalle de su tarea</option><option value="tareas">Tareas aparte</option></select></label>
          </div>
        </div>
        <p class="imt-res" id="imtRes" aria-live="polite"></p>
        <div class="imt-prev" id="imtPrev" hidden></div>
      </div>
    </div>
    <div class="sheet-f"><div class="login-err imt-err" id="imtError" role="alert"></div><button type="button" class="btn" data-cerrar>Cancelar</button><button type="submit" class="btn btn-ink" id="imtImportar" disabled>Importar</button></div>
  </form>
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

<div class="av-panel" id="panelAvisos" hidden role="dialog" aria-label="Avisos">
  <div class="av-cab"><h2>Avisos</h2><button type="button" class="linklike" data-accion="av-leer-todo" id="avLeerTodo" hidden>Marcar todo como leído</button></div>
  <div class="av-lista" id="avLista"></div>
  <div class="av-pie"><button type="button" class="linklike" data-accion="av-mis-tareas">Ver mis tareas</button><span class="av-nav" id="avNav"></span></div>
</div>
<div class="menu" id="menuYo" hidden role="menu" aria-label="Tu cuenta">
  <div class="who" id="menuWho"></div>
  <button type="button" role="menuitem" data-accion="mi-perfil"><span data-ic="user"></span>Mi perfil</button>
  <button type="button" role="menuitem" data-accion="clave"><span data-ic="key"></span>Cambiar mi contraseña</button>
  <button type="button" role="menuitem" data-accion="mi-correo"><span data-ic="correo"></span>Mi correo para avisos</button>
  <button type="button" role="menuitem" data-accion="correo-ajustes" id="menuCorreo" hidden><span data-ic="campana"></span>Correo del panel</button>
  <button type="button" role="menuitem" data-accion="mc-ajustes" id="menuManychat" hidden><span data-ic="bot"></span>ManyChat</button>
  <button type="button" role="menuitem" data-accion="accesos" id="menuAccesos" hidden><span data-ic="users"></span>Accesos del equipo</button>
  <button type="button" role="menuitem" data-accion="salir"><span data-ic="logout"></span>Cerrar sesión</button>
</div>

<div class="modal" id="mCorreo" hidden role="dialog" aria-modal="true" aria-labelledby="mCorreoT">
  <form class="sheet" id="fCorreo" novalidate>
    <div class="sheet-h"><h2 id="mCorreoT">Correo del panel</h2><button type="button" class="btn btn-ghost btn-icon btn-sm" data-cerrar aria-label="Cerrar"><span data-ic="x"></span></button></div>
    <div class="sheet-b">
      <p class="muted" style="margin:0;font-size:13px">Con esto el panel envía solo los avisos (al cliente, cuando su proyecto está listo para revisar o le escriben; al equipo, cuando un cliente responde, aprueba o pide cambios) y las campañas de correo de la base de datos. Usa una cuenta de correo de tu dominio (cPanel → Cuentas de correo).</p>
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
      <div class="grid2">
        <label class="field"><span>Correos de campaña por hora (máximo)</span><input class="input" id="cePorHora" type="number" min="1" max="1000" step="1" value="50"></label>
        <p class="muted" style="margin:0;font-size:12px;align-self:end">Los hostings limitan cuántos correos salen por hora. Pregunta el tuyo a soporte de mi.com.co y pon aquí un número menor.</p>
      </div>
      <div class="fila-sel" style="align-items:flex-end"><label class="field" style="flex:1"><span>Enviar una prueba a</span><input class="input" id="cePrueba" type="email" placeholder="tu@correo.com" spellcheck="false"></label><button type="button" class="btn" data-accion="correo-probar">Enviar prueba</button></div>
      <div class="login-err" id="ceError" role="alert"></div>
    </div>
    <div class="sheet-f"><button type="button" class="btn" data-cerrar>Cancelar</button><button type="submit" class="btn btn-ink" id="ceGuardar">Guardar</button></div>
  </form>
</div>

<div class="modal" id="mManychat" hidden role="dialog" aria-modal="true" aria-labelledby="mManychatT">
  <form class="sheet" id="fManychat" novalidate>
    <div class="sheet-h"><h2 id="mManychatT">ManyChat</h2><button type="button" class="btn btn-ghost btn-icon btn-sm" data-cerrar aria-label="Cerrar"><span data-ic="x"></span></button></div>
    <div class="sheet-b">
      <p class="muted" style="margin:0;font-size:13px">Con ManyChat, las campañas de la base de datos salen solas por WhatsApp o por correo, y quien responde pasa a Prospectos. La API de ManyChat necesita el plan Pro.</p>
      <p class="mm-aviso" id="mchEstado" hidden></p>
      <label class="check"><input type="checkbox" id="mchActivo"> Enviar campañas por ManyChat</label>
      <div class="fila-sel" style="align-items:flex-end"><label class="field"><span>Clave de la API (ManyChat → Settings → API)</span><input class="input" id="mchClave" type="password" autocomplete="off" spellcheck="false" placeholder="Pégala aquí"></label><button type="button" class="btn" data-accion="mc-conectar">Conectar</button></div>
      <p class="muted mch-pag" id="mchPagina" aria-live="polite"></p>
      <div class="grid2">
        <label class="field"><span>Flujo para WhatsApp</span><select class="select" id="mchFlujoWa"></select></label>
        <label class="field"><span>Flujo para correo</span><select class="select" id="mchFlujoCorreo"></select></label>
      </div>
      <p class="muted" style="margin:0;font-size:12px">Para escribir por WhatsApp a quien no te ha escrito antes, el flujo debe empezar con una plantilla aprobada por WhatsApp.</p>
      <details class="mch-mas">
        <summary>Datos del negocio en ManyChat (opcional)</summary>
        <p class="muted" style="margin:8px 0 10px;font-size:12px">Elige en qué campo de ManyChat se guarda cada dato, para usarlo en el flujo (por ejemplo, el nombre del negocio en la plantilla).</p>
        <div class="grid2">
          <label class="field"><span>Nombre del negocio</span><select class="select" id="mchCampoNegocio"></select></label>
          <label class="field"><span>Zona</span><select class="select" id="mchCampoZona"></select></label>
          <label class="field"><span>Tipo de negocio</span><select class="select" id="mchCampoCategoria"></select></label>
          <label class="field"><span>Etiqueta para estos contactos</span><select class="select" id="mchEtiqueta"></select></label>
        </div>
      </details>
      <div class="grid2">
        <label class="field" id="mchConsentW" hidden><span>Frase de consentimiento (correo)</span><input class="input" id="mchConsent" maxlength="250" placeholder="Cómo aceptó recibir tus correos"></label>
        <label class="field"><span>Envíos por hora (máximo)</span><input class="input" id="mchPorHora" type="number" min="1" max="1000" step="1" value="60"></label>
      </div>
      <section class="caja mch-hook">
        <b>Respuestas al instante (opcional)</b>
        <p class="muted">Sin esto, el panel pregunta a ManyChat cada 3 minutos quién respondió. Para que lleguen al instante: en ManyChat, en el paso que recibe la respuesta, agrega la acción «External Request», método POST, esta dirección y, en el cuerpo, «Add Full Contact Data».</p>
        <div class="secret"><span class="v" id="mchHook">Se crea al guardar.</span><button type="button" class="btn btn-sm" data-accion="mc-copiar-hook" id="mchHookCopiar"><span data-ic="copy"></span>Copiar</button></div>
        <button type="button" class="linklike" data-accion="mc-nuevo-hook">Crear otra dirección</button>
      </section>
      <div class="login-err" id="mchError" role="alert"></div>
    </div>
    <div class="sheet-f"><button type="button" class="btn btn-ghost btn-sm" data-accion="mc-desconectar" id="mchQuitar" style="margin-right:auto" hidden>Desconectar</button><button type="button" class="btn" data-cerrar>Cancelar</button><button type="submit" class="btn btn-ink" id="mchGuardar">Guardar</button></div>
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

<div class="cajon" id="dNegocio" hidden role="dialog" aria-modal="true" aria-labelledby="dnNombre">
  <div class="cajon-velo" data-cerrar-negocio></div>
  <section class="cajon-panel">
    <header class="dc-head">
      <span id="dnAv"></span>
      <div class="dc-tx"><h2 id="dnNombre"></h2><p id="dnSub" class="muted"></p><div class="row" id="dnPills"></div></div>
      <button type="button" class="btn btn-ghost btn-sm btn-icon" data-cerrar-negocio title="Cerrar" aria-label="Cerrar la ficha del negocio"><span data-ic="x"></span></button>
    </header>
    <div class="dc-acciones" id="dnAcciones"></div>
    <div class="dc-panel" id="dnPanel"></div>
  </section>
</div>

<div class="modal" id="mImportar" hidden role="dialog" aria-modal="true" aria-labelledby="mImportarT">
  <form class="sheet" id="fImportar" novalidate>
    <div class="sheet-h"><h2 id="mImportarT">Importar negocios</h2><button type="button" class="btn btn-ghost btn-icon btn-sm" data-cerrar aria-label="Cerrar"><span data-ic="x"></span></button></div>
    <div class="sheet-b">
      <label class="drop" id="impDrop">
        <input type="file" id="impArchivo" accept=".xlsx,.xlsm,.csv,.tsv,.txt,application/vnd.openxmlformats-officedocument.spreadsheetml.sheet,text/csv" style="position:absolute;width:1px;height:1px;opacity:0">
        <span data-ic="file"></span>
        <strong>Arrastra aquí el Excel o el CSV</strong>
        <span class="muted">o haz clic para elegirlo. La primera fila debe tener los títulos: nombre, tipo, dirección, teléfono, correo, web…</span>
      </label>
      <div class="imp-paso2" id="impPaso2" hidden>
        <div class="imp-arch"><span data-ic="file"></span><b id="impNombre"></b><button type="button" class="linklike" data-accion="bd-otro-archivo">Elegir otro archivo</button></div>
        <label class="field" id="impHojaW" hidden><span>Hoja</span><select class="select" id="impHoja"></select></label>
        <div class="grid2">
          <label class="field"><span>Localidad</span><input class="input" id="impLocalidad" maxlength="80" placeholder="Benalmádena" autocomplete="off" list="impLocs"></label>
          <label class="field"><span>País</span><select class="select" id="impPais"></select></label>
        </div>
        <datalist id="impLocs"></datalist>
        <details class="imp-cols"><summary>Columnas del archivo</summary><div id="impCols"></div></details>
        <div class="imp-res" id="impRes"></div>
      </div>
      <div class="login-err" id="impError" role="alert"></div>
    </div>
    <div class="sheet-f"><button type="button" class="btn" data-cerrar>Cancelar</button><button type="submit" class="btn btn-ink" id="impOk" disabled>Importar</button></div>
  </form>
</div>

<div class="modal" id="mCampana" hidden role="dialog" aria-modal="true" aria-labelledby="mCampanaT">
  <form class="sheet" id="fCampana" novalidate style="width: min(720px, 100%)">
    <div class="sheet-h"><h2 id="mCampanaT">Nueva campaña</h2><button type="button" class="btn btn-ghost btn-icon btn-sm" data-cerrar aria-label="Cerrar"><span data-ic="x"></span></button></div>
    <div class="sheet-b">
      <div class="seg" id="cpCanal" role="group" aria-label="Canal de la campaña" style="justify-self: start"><span class="ind" aria-hidden="true"></span><button type="button" data-canal-cp="whatsapp" aria-pressed="true"><span data-ic="chat"></span>WhatsApp</button><button type="button" data-canal-cp="correo" aria-pressed="false"><span data-ic="correo"></span>Correo</button><button type="button" data-canal-cp="manychat" aria-pressed="false"><span data-ic="bot"></span>ManyChat</button></div>
      <div class="caja cp-dest" id="cpDest" aria-live="polite"></div>
      <label class="check"><input type="checkbox" id="cpRecientes" checked> No incluir a los contactados en los últimos 30 días <span class="muted" id="cpRecientesN"></span></label>
      <div class="caja cp-mc" id="cpMc" hidden></div>
      <div class="cp-mensaje" id="cpMensaje">
        <div class="grid2">
          <label class="field"><span>Plantilla</span><select class="select" id="cpPlantilla"></select></label>
          <label class="field"><span>Firma como</span><select class="select" id="cpEmpresa"></select></label>
        </div>
        <label class="field" id="cpAsuntoW" hidden><span>Asunto</span><input class="input" id="cpAsunto" maxlength="200" autocomplete="off"></label>
        <label class="field"><span>Mensaje</span><textarea class="textarea" id="cpTexto" maxlength="3000" rows="7"></textarea></label>
        <div class="vars" id="cpVars"></div>
        <div class="field"><span>Así lo verá <b id="cpPrevN"></b></span><pre class="cp-prev" id="cpPrev"></pre></div>
      </div>
      <label class="field"><span>Nombre de la campaña</span><input class="input" id="cpNombre" maxlength="120" autocomplete="off"></label>
      <p class="muted cp-nota" id="cpNota"></p>
      <div class="login-err" id="cpError" role="alert"></div>
    </div>
    <div class="sheet-f"><button type="button" class="btn" data-cerrar>Cancelar</button><button type="submit" class="btn btn-ink" id="cpOk">Crear y empezar</button></div>
  </form>
</div>

<div class="modal" id="mEnvio" hidden role="dialog" aria-modal="true" aria-labelledby="mEnvioT">
  <div class="sheet" style="width: min(640px, 100%)">
    <div class="sheet-h"><h2 id="mEnvioT">Campaña</h2><button type="button" class="btn btn-ghost btn-icon btn-sm" data-cerrar aria-label="Cerrar"><span data-ic="x"></span></button></div>
    <div class="sheet-b" id="enCuerpo"></div>
    <div class="sheet-f" id="enPie"></div>
  </div>
</div>

<div class="capa-fantasma" id="capaFantasma" aria-hidden="true"></div>
<div class="toasts" id="toasts" aria-live="polite"></div>

<script src="contenido/contenido.js"></script>
<script>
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
function nombre(id) { return (MI[id] && (MI[id].corto || MI[id].nombre)) || 'Alguien'; }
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
  vista: lsGet('vitrina.vista', 'tablero') === 'lista' ? 'lista' : 'tablero',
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
  let bt = null;
  if (o.boton) { bt = document.createElement('button'); bt.type = 'button'; bt.className = 'toast-btn'; bt.textContent = o.boton.texto; bt.addEventListener('click', () => { quitarToast(el); o.boton.fn(); }); }
  el.append(tx, ...(bt ? [bt] : []), x);
  const cont = $('#toasts'); cont.appendChild(el);
  while (cont.children.length > 4) cont.firstElementChild.remove();
  animar(el, { opacity: 0, y: 14, scale: 0.96, blur: 6 }, { opacity: 1, y: 0, scale: 1, blur: 0 }, { por: { transform: { resorte: RESORTE.pop }, opacity: { dur: 0.2 }, filter: { dur: 0.25 } } });
  setTimeout(() => quitarToast(el), o.enlace || o.boton ? 9000 : 6000);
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
  if (!u || !u.id) { mostrarLogin('Ese usuario no está en la lista del equipo.'); return; }
  if (!MI[u.id]) aplicarPersonas([...Object.values(MI), { id: u.id, nombre: u.nombre || u.id, rol: u.esAdmin ? 'admin' : 'trabajador' }]);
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
  PERSONAS.aplicar(j);
  S.proyectos = new Map((j.proyectos || []).map(p => {
    p.creado = aLocal(p.creado); p.actualizado = aLocal(p.actualizado); p.estadoDesde = aLocal(p.estadoDesde);
    if (p.version) p.version.fecha = aLocal(p.version.fecha);
    return [p.id, p];
  }));
  S.notas = (j.notas || []).map(n => Object.assign(n, { creada: aLocal(n.creada), resueltaEn: aLocal(n.resueltaEn) }));
  S.tiempos = (j.tiempos || []).map(t => Object.assign(t, { creado: aLocal(t.creado), inicio: aLocal(t.inicio), fin: aLocal(t.fin) }));
  S.actividad = (j.actividad || []).map(a => Object.assign(a, { fecha: aLocal(a.fecha) }));
  S.cronos = new Map(Object.entries(j.cronometros || {}).map(([q, c]) => [q, { proyectoId: c.proyectoId || null, tareaId: c.tareaId || null, inicio: aLocal(c.inicio) }]));
  S.usuarios = new Map((j.usuarios || []).map(u => [u.id, Object.assign(u, { actualizado: aLocal(u.actualizado) })]));
  S.espacio = Number(j.espacio) || 0;
  if (S.abrirPendiente && S.proyectos.has(S.abrirPendiente)) { const id = S.abrirPendiente; S.abrirPendiente = null; irAProyecto(id); }
  if (S.detalle && S.detalle !== '__ejemplo') cargarDetalle(S.detalle);
  if (!$('#mAccesos').hidden) pintarAccesos();
  TAREAS.aplicar(j);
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
    AVISOS.aplicar(j);
    if (!j.sinCambios || antes) pintar();
    if (j.bdV != null && j.bdV !== BD.v) BD.cargar();
  } catch (e) {
    if (e.estado !== 401 && !S.desconexion) { S.desconexion = true; S.cargando = false; pintar(); }
  } finally {
    sondeando = false;
    if (otraVez && S.yo) { otraVez = false; refrescar(); }
  }
}
function programarSondeo() {
  clearTimeout(sondeo);
  sondeo = setTimeout(() => { if (S.yo && !document.hidden) refrescar(); else if (S.yo) AVISOS.revisarOculto(); if (S.yo) programarSondeo(); }, S.desconexion ? 10000 : 5000);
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
async function borrarProyecto(pid) {
  const p = S.proyectos.get(pid); if (!p) return;
  const ok = await guardar(() => api('borrarProyecto', { datos: { id: pid } }));
  if (ok) { if (S.detalle === pid) cerrarDetalle(); S.proyectos.delete(pid); toast(`Se eliminó «${p.nombre}».`); pintar(); }
  return ok;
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
  olvidarFunciones();
  pintarCabecera(); pintarBanner();
  if (C.seccion === 'proyectos') { pintarHero(); pintarResumen(); pintarProyectos(); pintarLateral(); }
  pintarCrm();
  if (S.detalle && S.detalle !== '__ejemplo') pintarDetalle();
  pintarEquipoTodo();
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
  pintarAvisos();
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
    run.innerHTML = `<span class="clock" data-desde="${Number(c.inicio)}">${fmtReloj(Date.now() - c.inicio)}</span>${botonCrono(c)}<button type="button" class="btn btn-sm btn-ghost" data-accion="detener" title="Detener y guardar el tiempo">${ic('stop')}Detener</button>`;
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
  const base = [...S.proyectos.values()].filter(p => !S.filtro.quien || p.encargado === S.filtro.quien);
  const total = base.length;
  const esperando = S.cargando && !S.sinDb && !S.proyectos.size;
  const vt = S.vista === 'tareas' && S.proyectos.size && !esperando;
  $('#estados').classList.toggle('ta-kpis', !!vt);
  if (vt) morph($('#estados'), kpisTareasHtml(), { animar: ANIM.listo && tableroVisible() });
  else morph($('#estados'), esperando ? ESTADOS.map((e, i) => `<div class="kpi-skel" data-k="kpi-ph-${i}" aria-hidden="true"></div>`).join('') : ESTADOS.map(e => {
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
  morph($('#filtroQuien'), MIEMBROS.map(m => `<button type="button" data-filtro-quien="${m.id}" aria-pressed="${S.filtro.quien === m.id}" title="Solo ${S.vista === 'tareas' ? 'tareas' : 'proyectos'} de ${esc(m.nombre)}" aria-label="Solo ${S.vista === 'tareas' ? 'tareas' : 'proyectos'} de ${esc(m.nombre)}" style="--m:${m.color}">${av(m.id)}</button>`).join(''), { animar: false });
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
  const tVenc = S.tareas.filter(t => tareaVencida(t) && S.proyectos.has(t.proyectoId)).length;
  if (tVenc) equipo.push(cuantos(tVenc, 'tarea vencida', 'tareas vencidas'));
  let txt = equipo.length ? `Hay ${listaY(equipo)}.` : 'Todo al día: no hay revisiones ni entregas pendientes.';
  const mios = S.yo ? activos.filter(p => p.encargado === S.yo).length : 0;
  if (mios) txt += ` Tú llevas ${cuantos(mios, 'proyecto activo', 'proyectos activos')}.`;
  txt += tareasResumenHero() + crmResumenHero();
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
    else if (!S.proyectos.size) { sub = 'Aún no hay proyectos. Crea el primero: repártelo en tareas con responsable y fecha, y sube su .zip para que el equipo lo revise aquí mismo, deje notas y lleve el estado y las horas.'; etiqueta = 'Crear el primer proyecto'; ejemplo = true; }
    else sub = resumenHero();
  }
  if (t._html !== titulo) { t._html = titulo; t.innerHTML = titulo; }
  if (s._html !== sub) { const habia = s._html != null; s._html = sub; s.innerHTML = sub; if (habia && ANIM.listo && tableroVisible()) MOV.cruce(s); }
  b.hidden = !(S.puedeSubir && S.puedeEscribir && esAdmin()) && !S.sinDb;
  $('#btnImportar').hidden = S.sinDb || !S.yo || !S.puedeEscribir || !(S.puedeSubir || S.proyectos.size);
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
    <div class="card-top"><h4 class="card-t">${esc(p.nombre || 'Sin nombre')}</h4>${p.version ? `<span class="ver">v${Number(p.version.n) || 1}</span>` : ''}${puedeBorrarProyecto() ? botonBorrarProy(p) : ''}</div>
    ${p.descripcion ? `<p class="card-d">${esc(p.descripcion)}</p>` : ''}
    ${p.clienteId && C.clientes.has(p.clienteId) ? `<span class="card-cli">${ic('maletin')}<span>${esc(C.clientes.get(p.clienteId).nombre)}</span></span>` : ''}
    <div class="meta"><span>${av(p.encargado, 'av-sm')}${esc(p.encargado ? nombre(p.encargado) : 'Sin encargado')}</span>${ent ? `<span class="tag ${ent.cls}">${esc(ent.txt)}</span>` : ''}${prio}</div>
    ${(min || est) ? `<div class="card-time"><div class="meter${est && min / 60 > est ? ' over' : ''}"><i style="width:${est ? pct : 100}%"></i></div><span>${fmtH(min)}${est ? ' / ' + esc(String(est).replace('.', ',')) + ' h' : ''}</span></div>` : ''}
    ${tareasTarjeta(p)}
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
  const filas = lista.filter(p => !S.filtro.estado || (p.estado || 'pendiente') === S.filtro.estado), bp = puedeBorrarProyecto();
  return `<div class="table-wrap"><table><thead><tr><th>Proyecto</th><th>Estado</th><th>Encargado</th><th>Entrega</th><th>Horas</th><th>Tareas</th><th>Notas</th><th>Versión</th><th>Actualizado</th>${bp ? '<th class="th-del" aria-label="Eliminar"></th>' : ''}</tr></thead><tbody>${filas.map(p => {
    const ent = infoEntrega(p), min = ag.minutos.get(p.id) || 0, est = Number(p.horasEstimadas) || 0, pend = ag.pend.get(p.id) || 0;
    return `<tr data-k="row-${esc(p.id)}" data-abrir="${esc(p.id)}"><td><span class="t">${esc(p.nombre)}</span>${p.clienteId && C.clientes.has(p.clienteId) ? `<span class="sub">${esc(C.clientes.get(p.clienteId).nombre)}</span>` : ''}</td>
      <td>${S.puedeEscribir ? `<select class="select select-sm" data-estado-de="${esc(p.id)}" aria-label="Estado de ${esc(p.nombre)}">${ESTADOS.map(e => `<option value="${e.id}"${(p.estado || 'pendiente') === e.id ? ' selected' : ''}>${esc(e.nombre)}</option>`).join('')}</select>` : `<span class="pill st-${esc(p.estado || 'pendiente')}"><span class="dot"></span>${esc((ES[p.estado] || ES.pendiente).nombre)}</span>`}</td>
      <td><span class="who">${av(p.encargado, 'av-sm')}${esc(p.encargado ? nombre(p.encargado) : '—')}</span></td>
      <td class="${ent ? ent.cls : ''}">${ent ? esc(ent.txt) : '—'}</td>
      <td class="num">${fmtH(min)}${est ? ' / ' + esc(String(est).replace('.', ',')) + ' h' : ''}</td>
      <td class="num ta-celda">${tareasCelda(p)}</td>
      <td class="num">${pend || '—'}</td>
      <td class="num">${p.version ? 'v' + (Number(p.version.n) || 1) : '—'}</td>
      <td class="muted">${esc(fmtRel(p.actualizado))}</td>${bp ? `<td class="td-del">${botonBorrarProy(p)}</td>` : ''}</tr>`;
  }).join('') || '<tr data-k="row-vacio"><td colspan="${bp ? 10 : 9}" class="muted">Ningún proyecto coincide con el filtro.</td></tr>'}</tbody></table></div>`;
}
function pintarProyectos() {
  if (ARR.estado && ARR.estado.op.global) return;
  const cont = $('#vistaProyectos');
  if (S.cargando && !S.proyectos.size && !S.sinDb) { if (!cont.querySelector('.skel')) cont.innerHTML = '<div class="skel" aria-label="Cargando proyectos"></div>'; return; }
  const ag = agregados(), lista = filtrados();
  const enLista = S.vista === 'lista' && S.proyectos.size, enTareas = S.vista === 'tareas' && S.proyectos.size;
  const html = enTareas ? htmlTareas() : enLista ? htmlLista(lista, ag) : htmlTablero(lista, ag);
  const firma = enTareas ? 'tareas|' + T.filtro : (enLista ? 'lista' : 'tablero') + '|' + (S.filtro.estado || '');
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
  switch (a.tipo) {
    case 'creado': return `${quien} creó ${pn}`;
    case 'estado': return `${quien} movió ${pn} a ${esc((ES[a.a] || {}).nombre || a.a)}`;
    case 'encargado': return a.a ? `${quien} asignó ${pn} a ${esc(nombre(a.a))}` : `${quien} quitó el encargado de ${pn}`;
    case 'version': return `${quien} subió la versión v${Number(a.n) || '?'} de ${pn}${a.detalle ? ': «' + esc(String(a.detalle).slice(0, 80)) + '»' : ''}`;
    case 'entrega': return a.a ? `${quien} puso la entrega de ${pn} el ${esc(fmtDia(a.a))}` : `${quien} quitó la fecha de entrega de ${pn}`;
    case 'prioridad': return `${quien} cambió la prioridad de ${pn} a ${esc((PR[a.a] || {}).nombre || a.a)}`;
    case 'cliente': return actividadCliente(a, quien, pn);
    case 'tarea': return textoTarea(a, quien, pn);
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
  const vivos = [...S.cronos].filter(([, c]) => S.proyectos.has(c.proyectoId) || (!!c.tareaId && S.tareas.some(x => x.id === c.tareaId)));
  const proximas = [...S.proyectos.values()].filter(p => p.entrega && p.estado !== 'terminado' && diasHasta(p.entrega) <= 7).sort((a, b) => a.entrega.localeCompare(b.entrega));
  const feed = feedReciente(8);
  morph($('#lateral'), semanaHtml() + tareasLateralHtml() + `
    <section class="sec" data-k="sec-vivos"><h2><span class="sq" style="--c:var(--ok)">${ic('rayo')}</span>Trabajando ahora<span class="badge" data-pop>${vivos.length}</span></h2><ul class="plist">${vivos.map(([q, c]) => `<li data-k="vivo-${q}" ${c.proyectoId && S.proyectos.has(c.proyectoId) ? `data-abrir="${esc(c.proyectoId)}"` : `data-ta-abrir="${esc(c.tareaId)}"`}>${av(q, 'av-sm')}<span class="tx"><b>${esc(nombre(q))}</b><br><span class="sub">${esc(dondeCrono(c))}</span></span><span class="r" data-desde="${Number(c.inicio)}">${fmtReloj(Date.now() - c.inicio)}</span></li>`).join('') || '<li class="vacio" data-k="vivo-0">Nadie tiene el cronómetro encendido.</li>'}</ul></section>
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
  ['#nLista', '#tLista', '#hVersiones', '#hActividad', '#taLista', '#tlCols', '#tlQuien', '#tlAvance'].forEach(x => { $(x).innerHTML = ''; });
  T.verHechas = false; $('#taTitulo').value = ''; $('#taVence').value = '';
  TL.modoProyecto = TL.abrirEnTablero === id ? 'tablero' : null; TL.abrirEnTablero = null; TL.quien = null; TL.funcion = null; TL.componer = null;
  el.hidden = false; el.classList.remove('demo');
  document.body.classList.add('con-detalle');
  $('#nTexto').value = '';
  S.detVersiones = []; S.detActividad = [];
  cargarDetalle(id);
  pintarDetalle(true);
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
  $$('#detalle .tab').forEach(b => b.setAttribute('aria-selected', String(b.dataset.tab === t)));
  $$('#detalle .tab-panel').forEach(p => { p.hidden = p.id !== 'tp-' + t; });
  const act = $(`#detalle .tab[data-tab="${t}"]`);
  moverIndicador($('#detalle .tabs'), act, visible);
  verPestana(act);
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
  pintarTareasProyecto(); pintarTableroProyecto(); pintarNotas(); pintarTiempo(); pintarDetalles(); pintarHistorial(); pintarVersionesSelect(); pintarDetalleContexto();
  $('#hSubir').hidden = !(S.puedeSubir && S.puedeEscribir);
  $('#dNuevaVersion').hidden = !(S.puedeSubir && S.puedeEscribir);
  $('#dBorrar').hidden = !puedeBorrarProyecto() || S.detalle === '__ejemplo';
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
  morph($('#tLista'), regs.map(t => `<li data-k="t-${esc(t.id)}">${av(t.miembro, 'av-sm')}<span><span>${esc(nombre(t.miembro))} · ${esc(fmtDia(t.fecha))}</span>${subTiempo(t)}</span><span class="dur">${esc(fmtDur(t.minutos))}</span>${S.puedeEscribir && (t.miembro === S.yo || t.por === S.yo || S.esAdmin) ? `<button type="button" class="x-btn" data-borrar-tiempo="${esc(t.id)}" title="Eliminar registro" aria-label="Eliminar registro">${ic('trash')}</button>` : '<span></span>'}</li>`).join('') || '<li style="display:block;border:0" class="muted" data-k="t-0">Aún no hay horas registradas.</li>', { animar: !$('#detalle').hidden, alEntrar: (el, i) => MOV.fila(el, i * CASCADA.filas) });
  const q = $('#tQuien');
  { const o = MIEMBROS.map(m => `<option value="${m.id}">${esc(m.completo)}</option>`).join(''); if (q._o !== o) { const v = q.value; q._o = o; q.innerHTML = o; if (v && MI[v]) q.value = v; } }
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
  bz.hidden = !puedeBorrarProyecto() || S.detalle === '__ejemplo';
  const bzh = `<p>Eliminar el proyecto borra su vista previa, sus versiones, tareas, documentos, notas y horas.</p><div class="row"><button type="button" class="btn btn-danger btn-sm" data-accion="proy-borrar">${ic('trash')}Eliminar proyecto</button></div>`;
  if (!bz.hidden && bz._h !== bzh) { bz._h = bzh; bz.innerHTML = bzh; }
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
  pintarTableroProyecto();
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
    if (!S.sinDb && modo === 'nuevo' && !esAdmin()) { toast('Solo un administrador puede crear proyectos.'); return; }
    this.modo = modo; this.pid = pid || null; this.zip = null; this.ocupado = false; this.cancelado = false;
    this.foco = document.activeElement;
    const nuevo = modo === 'nuevo';
    $('#mSubirT').textContent = S.sinDb ? 'Probar un proyecto' : (nuevo ? 'Nuevo proyecto' : `Nueva versión · ${(S.proyectos.get(pid) || {}).nombre || ''}`);
    $('#sCampos').hidden = !nuevo || S.sinDb;
    $('#sCambiosWrap').hidden = nuevo;
    $('#sEnviar').textContent = S.sinDb ? 'Ver vista previa' : (nuevo ? 'Crear proyecto' : 'Subir versión');
    $('#sZip').hidden = true; $('#sZip').innerHTML = '';
    $('#sDropT').textContent = nuevo && !S.sinDb ? 'Arrastra aquí el .zip del proyecto (opcional)' : 'Arrastra aquí el .zip del proyecto';
    $('#sDropS').textContent = nuevo && !S.sinDb ? 'o haz clic para elegirlo. Si aún no lo tienes, crea el proyecto y súbelo después como nueva versión.' : 'o haz clic para elegirlo. Debe tener al menos un archivo .html.';
    $('#sArchivo').value = '';
    $('#sNombre').value = ''; $('#sDesc').value = ''; $('#sEntrega').value = ''; $('#sHoras').value = ''; $('#sCambios').value = ''; $('#sTareas').value = ''; $('#sTareasN').hidden = true;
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
          horasEstimadas: isFinite(horas) && horas > 0 ? horas : null, clienteId: $('#sCliente').value || null, tareas: tareasDeTexto($('#sTareas').value),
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
  { id: 'referido', nombre: 'Referido' }, { id: 'web', nombre: 'Sitio web' }, { id: 'whatsapp', nombre: 'WhatsApp' }, { id: 'base', nombre: 'Base de datos' }, { id: 'otro', nombre: 'Otro' },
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
  entro: { clientes: false, ventas: false, base: false },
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
  if (j.correo && j.correo.porHora) BD.porHora = Number(j.correo.porHora) || 50;
  C.manychat = j.manychat && j.manychat.activo ? j.manychat : null;
  if (C.manychat && !MCR.t) programarRevisionMc(20000);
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
const SECCIONES = { proyectos: '#tablero', tareas: '#misTareas', diarias: '#diarias', clientes: '#crm', base: '#base', ventas: '#ventas', equipo: '#equipo' };
/* Secciones extra registradas por módulos (p. ej. contenido/contenido.js) en window.VT_MODULOS:
   { main, partes(), pintar(), entrada(delay), init() }. */
const MODULOS = window.VT_MODULOS || {};
for (const [k, m] of Object.entries(MODULOS)) SECCIONES[k] = m.main;
function mainDe(sec) { return $(SECCIONES[sec] || '#tablero'); }
function partesSeccion(sec = C.seccion) {
  if (MODULOS[sec]) return MODULOS[sec].partes().filter(Boolean);
  if (sec === 'clientes') return [$('#crm .crm-head'), $('#crmKpis'), $('#crm .toolbar'), $('#crmLista'), $('#crmLateral')].filter(Boolean);
  if (sec === 'ventas') return [$('#ventas .crm-head'), $('#ventasKpis'), $('#ventas .toolbar'), $('#ventasTablero')].filter(Boolean);
  if (sec === 'base') return partesBase();
  if (sec === 'diarias') return [$('#diarias .crm-head'), $('#diSemana'), $('#diForm'), $('#diLista'), $('#diLateral')].filter(Boolean);
  if (sec === 'equipo') return [$('#equipo .ventana')].filter(Boolean);
  if (sec === 'tareas') return [$('#misTareas .crm-head'), $('#mtQuien'), $('#mtKpis'), $('#misTareas .toolbar'), $('#mtLista'), $('#mtLateral')].filter(Boolean);
  return [$('#hero'), $('#estados'), $('#principal .toolbar'), $('#vistaProyectos'), $('#lateral')].filter(Boolean);
}
function seccionVisible(sec) { return C.seccion === sec && !S.detalle && !loginVisible() && !mainDe(sec).classList.contains('retirado'); }
function animaCrm(sec) { return C.entro[sec] && !C.pintandoSeccion && seccionVisible(sec); }
/* La base de datos guarda su vista en la dirección: #base (Negocios), #envios o #prospectos. */
function hashDe(sec) { return sec === 'proyectos' ? '' : sec === 'tareas' ? 'mis-tareas' : sec === 'equipo' && EQ.vista === 'productividad' ? 'productividad' : sec === 'base' && B.vista !== 'negocios' ? B.vista : sec; }
function irRuta(h) { if (location.hash.slice(1) === h) aplicarRuta(); else location.hash = h; }
/* Las rutas son nombres simples: #clientes, #base, #ventas, #cliente-<id> y #proyecto-<id>. */
function crmRuta(h) {
  const m = /^cliente-([A-Za-z0-9]+)$/.exec(h);
  /* #envios y #prospectos abren la base de datos en esa vista (los correos de aviso enlazan a #prospectos). */
  const vb = h === 'base' ? 'negocios' : h === 'envios' || h === 'prospectos' ? h : null;
  const cambiaVista = !!vb && B.vista !== vb;
  if (cambiaVista) B.vista = vb;
  const mt = /^tarea-([A-Za-z0-9]+)$/.exec(h);
  const vistaEq = h === 'productividad' ? 'productividad' : h === 'equipo' ? 'personas' : null, cambiaEq = !!vistaEq && EQ.vista !== vistaEq;
  if (vistaEq) EQ.vista = vistaEq;
  let sec = vb ? 'base' : h === 'clientes' || h === 'ventas' || h === 'diarias' || h === 'equipo' || MODULOS[h] ? h : h === 'productividad' ? 'equipo' : h === 'mis-tareas' || mt ? 'tareas' : (m ? C.seccion : 'proyectos');
  if (m && C.rutaInicial && C.seccion === 'proyectos') sec = 'clientes';
  const inicial = C.rutaInicial;
  C.rutaInicial = false;
  if (!irSeccion(sec, inicial) && ((cambiaVista && C.seccion === 'base') || (cambiaEq && C.seccion === 'equipo'))) pintar();
  if (mt) abrirTareaRuta(mt[1]);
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
  if (sec === 'base') { entradaBase(delay); return; }
  if (MODULOS[sec]) { MODULOS[sec].entrada(delay); return; }
  if (sec === 'tareas') { entradaMisTareas(delay); return; }
  if (sec === 'diarias') { entradaDiarias(delay); return; }
  if (sec === 'equipo') { entradaEquipo(delay); return; }
  C.entro[sec] = true;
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
  /* La base de datos vive dentro de Clientes: la pestaña de arriba sigue en Clientes. */
  const sec = C.seccion === 'base' ? 'clientes' : C.seccion;
  $$('#navSec [data-seccion]').forEach(b => b.setAttribute('aria-pressed', String(b.dataset.seccion === sec)));
  if (ver) moverIndicador(nav, $(`#navSec [data-seccion="${sec}"]`), animarlo !== false && !reducido());
  const n = urgentes(true).length + (CRM_X.avisos() || 0);
  const nb = $('#nbClientes');
  if (nb) { nb.hidden = !n; if (n) ponerTexto(nb, String(n > 99 ? '99+' : n)); nb.title = n ? `${n} ${n === 1 ? 'aviso' : 'avisos'}: seguimientos para hoy o vencidos${CRM_X.portal ? ' y mensajes de clientes' : ''}` : ''; }
  tareasNav();
  diariasNav();
}
function pintarCrm() {
  pintarNav(false);
  if (C.seccion === 'clientes') pintarClientes();
  if (C.seccion === 'ventas') pintarVentas();
  if (C.seccion === 'tareas') pintarMisTareas();
  if (C.seccion === 'diarias') pintarDiarias();
  if (C.seccion === 'equipo') pintarEquipo();
  if (MODULOS[C.seccion]) MODULOS[C.seccion].pintar();
  if (C.seccion === 'base') pintarBase(); else if (C.seccion === 'clientes') pintarSubSec();
  const cargado = C.seccion === 'base' ? B.listo || S.sinDb : C.seccion === 'tareas' || C.seccion === 'diarias' || C.seccion === 'equipo' ? T.cargadas || S.sinDb : C.listo || S.sinDb;
  if (C.seccion !== 'proyectos' && !C.pintandoSeccion && !C.entro[C.seccion] && seccionVisible(C.seccion) && cargado) entradaSeccion(C.seccion);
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
  return `<div class="caja"><h3 class="sec-t">Vincular un proyecto</h3><div class="vincular"><select class="select" id="kpProy" aria-label="Proyecto sin cliente"></select><button type="button" class="btn btn-sm" data-accion="vincular-proyecto">Vincular</button></div><div class="row">${S.puedeSubir && esAdmin() ? `<button type="button" class="btn btn-sm" data-accion="proyecto-cliente">${ic('upload')}Crear proyecto para este cliente</button>` : ''}</div></div>`;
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
  bdEnlazar();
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
   Base de datos de negocios: columnas, limpieza y localización.
   Todo aquí es puro (sin pantalla) para poder probarlo aparte.
   ===================================================================== */
const CAMPOS_BD = [
  { id: 'nombre', nombre: 'Nombre del negocio', claves: ['negocio', 'nombre', 'nombre del negocio', 'nombre comercial', 'empresa', 'razon social', 'comercio', 'establecimiento', 'name', 'business'] },
  { id: 'categoria', nombre: 'Tipo de negocio', claves: ['categoria', 'tipo de negocio', 'tipo', 'actividad', 'rubro', 'giro', 'category', 'type'] },
  { id: 'sector', nombre: 'Sector', claves: ['sector', 'industria', 'industry'] },
  { id: 'direccion', nombre: 'Dirección', claves: ['direccion', 'domicilio', 'ubicacion', 'address'] },
  { id: 'telefono', nombre: 'Teléfono', claves: ['telefono', 'telefonos', 'tel', 'movil', 'celular', 'phone'] },
  { id: 'whatsapp', nombre: 'WhatsApp', claves: ['whatsapp', 'whats app', 'wa'] },
  { id: 'email', nombre: 'Correo', claves: ['email', 'e mail', 'correo', 'correo electronico', 'mail'] },
  { id: 'web', nombre: 'Sitio web', claves: ['sitio web', 'web', 'pagina web', 'website', 'url'] },
  { id: 'instagram', nombre: 'Instagram', claves: ['instagram', 'ig'] },
  { id: 'facebook', nombre: 'Facebook', claves: ['facebook', 'fb'] },
  { id: 'otras', nombre: 'Otras redes', claves: ['otras redes', 'redes', 'redes sociales', 'otros contactos'] },
  { id: 'localidad', nombre: 'Localidad', claves: ['localidad', 'ciudad', 'municipio', 'poblacion', 'city', 'town'] },
  { id: 'zona', nombre: 'Zona o barrio', claves: ['zona', 'barrio', 'distrito', 'comuna', 'localidad zona', 'area'] },
  { id: 'fuente', nombre: 'Fuente', claves: ['fuente', 'source'] },
  { id: 'notas', nombre: 'Notas', claves: ['notas', 'nota', 'observaciones', 'comentarios', 'notes'] },
];
/* Zonas que conocemos por su nombre o su código postal. La primera que aparece en la dirección gana. */
const LOCALIDADES_BD = [
  {
    clave: 'benalmadena', nombre: 'Benalmádena', pais: 'ES', zonas: [
      { zona: 'Arroyo de la Miel', claves: ['arroyo de la miel', 'parque de la paloma'], cp: ['29631'] },
      { zona: 'Benalmádena Pueblo', claves: ['benalmadena pueblo'], cp: ['29639'] },
      { zona: 'Benalmádena Costa', claves: ['benalmadena costa', 'puerto marina', 'puerto deportivo', 'torrequebrada', 'solymar', 'carvajal', 'torremuelle', 'malapesquera', 'bil bil', 'bil-bil', 'santa ana', 'benal beach', 'benal-beach'], cp: ['29630'] },
    ],
  },
];
const ESTADOS_BD = [
  { id: 'nuevo', nombre: 'Sin contactar', color: 'var(--st-pendiente)' },
  { id: 'contactado', nombre: 'Contactado', color: 'var(--st-progreso)' },
  { id: 'respondio', nombre: 'Respondió', color: 'var(--ok)' },
  { id: 'interesado', nombre: 'Interesado', color: 'var(--st-terminado)' },
  { id: 'descartado', nombre: 'No interesado', color: 'var(--muted)' },
  { id: 'baja', nombre: 'No contactar', color: 'var(--danger)' },
  { id: 'cliente', nombre: 'Ya es cliente', color: 'var(--st-revision)' },
];
const EB = Object.fromEntries(ESTADOS_BD.map(x => [x.id, x]));

function limpiarTx(v, max) { return String(v == null ? '' : v).replace(/\s+/g, ' ').trim().slice(0, max || 500); }
function capitalizar(t) { t = limpiarTx(t); return t ? t.charAt(0).toLocaleUpperCase('es') + t.slice(1) : ''; }
function claveTx(t) { return normTxt(t).replace(/[^a-z0-9]+/g, ' ').trim(); }

/* Qué columna del archivo va a cada campo: primero el nombre exacto, después el que lo contiene. */
function mapearColumnas(cabecera) {
  const cols = cabecera.map(claveTx), usado = new Set(), mapa = {};
  for (const exacto of [true, false]) {
    for (const c of CAMPOS_BD) {
      if (mapa[c.id] != null) continue;
      for (const cl of c.claves) {
        const i = cols.findIndex((h, k) => h && !usado.has(k) && (exacto ? h === cl : (h.startsWith(cl + ' ') || h.endsWith(' ' + cl))));
        if (i >= 0) { mapa[c.id] = i; usado.add(i); break; }
      }
    }
  }
  return mapa;
}
/* La fila de títulos es la primera (de las 10 primeras) donde aparece el nombre del negocio. */
function filaTitulos(filas) {
  for (let i = 0; i < Math.min(filas.length, 10); i++) {
    const m = mapearColumnas(filas[i] || []);
    if (m.nombre != null && Object.keys(m).length >= 2) return i;
  }
  return -1;
}

/* Identificador estable: el mismo negocio de la misma localidad tiene siempre el mismo id,
   así volver a importar el archivo actualiza los datos y conserva el estado y las notas. */
function hashTx(t, semilla) {
  let h = semilla >>> 0;
  for (let i = 0; i < t.length; i++) { h ^= t.charCodeAt(i); h = Math.imul(h, 16777619) >>> 0; }
  return h.toString(36);
}
function idNegocio(clave) { return 'n' + hashTx(clave, 2166136261) + hashTx(clave, 1315423911); }

/* Teléfonos en formato internacional (solo dígitos): 34612345678, 573001234567. */
function numeroIntl(txt, pais) {
  const s = String(txt || '').trim();
  let d = s.replace(/\D/g, '');
  if (!d) return '';
  if (s.startsWith('+')) { /* ya trae el indicativo */ } else if (d.startsWith('00')) d = d.slice(2);
  else if (pais === 'ES' && d.length === 9) d = '34' + d;
  else if (pais === 'CO' && d.length === 10) d = '57' + d;
  if (d.length < 8 || d.length > 15) return '';
  return d;
}
/* En España los móviles empiezan por 6 o 7; en Colombia por 3. Solo a esos se les escribe por WhatsApp. */
function esMovil(d) {
  if (d.length === 11 && d.startsWith('34')) return /^[67]/.test(d.slice(2));
  if (d.length === 12 && d.startsWith('57')) return d.charAt(2) === '3';
  return false;
}
function telefonosDe(texto, pais) {
  const out = [];
  for (const parte of String(texto || '').split(/[\/;,|]|\s+o\s+|\s+y\s+/i)) {
    const m = parte.match(/\+?\d[\d\s().-]{6,}\d/);
    if (!m) continue;
    const d = numeroIntl(m[0].replace(/[()]/g, ' '), pais);
    if (!d) continue;
    const wa = /whats\s*app|wa\.me/i.test(parte);
    const ya = out.find(x => x.d === d);
    if (ya) { ya.wa = ya.wa || wa; continue; }
    out.push({ d, movil: esMovil(d), wa });
  }
  return out;
}
/* WhatsApp: el número que el archivo marca como WhatsApp; si no hay, el primer móvil. */
function whatsappDe(tels, otras) {
  const marcado = tels.find(x => x.wa) || otras.find(x => x.wa);
  if (marcado) return marcado.d;
  const movil = tels.find(x => x.movil);
  return movil ? movil.d : '';
}
function verTelefono(d) {
  if (d.length === 11 && d.startsWith('34')) return '+34 ' + d.slice(2, 5) + ' ' + d.slice(5, 8) + ' ' + d.slice(8);
  if (d.length === 12 && d.startsWith('57')) return '+57 ' + d.slice(2, 5) + ' ' + d.slice(5, 8) + ' ' + d.slice(8);
  return '+' + d;
}
function primerCorreo(t) { const m = String(t || '').match(/[A-Za-z0-9._%+-]+@[A-Za-z0-9-]+(\.[A-Za-z0-9-]+)*\.[A-Za-z]{2,}/); return m ? m[0].toLowerCase().slice(0, 160) : ''; }
/* Solo se enlaza a https://; un dominio suelto (www.algo.es) se completa con https://. */
function urlWeb(t) {
  let u = limpiarTx(t, 300);
  if (!u || /\s/.test(u)) return '';
  if (/^http:\/\//i.test(u)) u = 'https://' + u.slice(7);
  else if (!/^https:\/\//i.test(u)) { if (!/^(www\.)?[a-z0-9-]+(\.[a-z0-9-]+)*\.[a-z]{2,}(\/\S*)?$/i.test(u)) return ''; u = 'https://' + u; }
  return /^https:\/\/[^\s/?#]+\.[^\s/?#]+/i.test(u) ? u : '';
}
function usuarioIg(t) {
  const s = limpiarTx(t, 200);
  if (!s) return '';
  const m = /instagram\.com\/([A-Za-z0-9._]{1,30})/i.exec(s);
  if (m) return ['p', 'reel', 'explore', 'stories'].includes(m[1].toLowerCase()) ? '' : m[1];
  const a = /^@?([A-Za-z0-9._]{1,30})$/.exec(s);
  return a ? a[1] : '';
}
function urlFacebook(t) { const u = urlWeb(t); return /^https:\/\/([a-z0-9-]+\.)*(facebook|fb)\.com\//i.test(u) ? u : ''; }

function localidadConocida(nombre) { const k = claveTx(nombre); return LOCALIDADES_BD.find(l => l.clave === k) || null; }
function zonaDe(direccion, localidad) {
  const l = localidadConocida(localidad);
  if (!l) return '';
  const t = ' ' + claveTx(direccion) + ' ';
  let mejor = null;
  for (const z of l.zonas) for (const c of z.claves) {
    const i = t.indexOf(' ' + claveTx(c) + ' ');
    if (i >= 0 && (!mejor || i < mejor.i)) mejor = { i, zona: z.zona };
  }
  if (mejor) return mejor.zona;
  const cp = (String(direccion || '').match(/\b\d{5}\b/) || [])[0];
  const z = cp && l.zonas.find(x => x.cp.includes(cp));
  return z ? z.zona : '';
}
const GENERICAS_BD = new Set(['negocios', 'negocio', 'base', 'datos', 'bd', 'lista', 'listado', 'clientes', 'empresas', 'contactos', 'directorio', 'prospectos', 'leads', 'de', 'del', 'la', 'el', 'los', 'las', 'en', 'y', 'final', 'copia', 'nuevo', 'xlsx', 'csv', 'xls']);
function detectarLocalidad(archivo, direcciones) {
  const t = ' ' + claveTx(archivo) + ' ';
  for (const l of LOCALIDADES_BD) if (t.includes(' ' + l.clave + ' ')) return l.nombre;
  const cuenta = new Map();
  for (const d of direcciones) { const c = ' ' + claveTx(d) + ' '; for (const l of LOCALIDADES_BD) if (c.includes(' ' + l.clave + ' ')) cuenta.set(l.nombre, (cuenta.get(l.nombre) || 0) + 1); }
  const top = [...cuenta].sort((a, b) => b[1] - a[1])[0];
  if (top) return top[0];
  const palabras = claveTx(String(archivo || '').replace(/\.[a-z0-9]+$/i, '')).split(' ').filter(w => w && !GENERICAS_BD.has(w) && !/\d/.test(w));
  return palabras.length ? palabras.map(capitalizar).join(' ') : '';
}
function detectarPais(localidad, telefonos) {
  const l = localidadConocida(localidad);
  if (l) return l.pais;
  let es = 0, co = 0;
  for (const t of telefonos) {
    const s = String(t || ''), d = s.replace(/\D/g, '');
    if (/^\s*\+?\s*34/.test(s) || (d.length === 9 && /^[6789]/.test(d))) es++;
    if (/^\s*\+?\s*57/.test(s) || (d.length === 10 && d.startsWith('3'))) co++;
  }
  return es > co ? 'ES' : co ? 'CO' : 'ES';
}

/* Una fila del archivo convertida en negocio. Devuelve null si no tiene nombre. */
function normalizarNegocio(f, lote) {
  const nombre = limpiarTx(f.nombre, 160);
  if (!nombre) return null;
  const pais = lote.pais || 'ES';
  const localidad = limpiarTx(f.localidad, 80) || lote.localidad || '';
  const direccion = limpiarTx(f.direccion, 240);
  const telefono = limpiarTx(f.telefono, 120);
  const otras = limpiarTx(f.otras, 400);
  const tels = telefonosDe(telefono, pais);
  const telsOtras = [...telefonosDe(f.whatsapp, pais).map(x => Object.assign(x, { wa: true })), ...telefonosDe(otras, pais).filter(x => x.wa)];
  const notasFuente = limpiarTx(f.notas, 400);
  const clave = claveTx(nombre) + '|' + claveTx(localidad);
  return {
    id: idNegocio(clave), nombre, categoria: capitalizar(limpiarTx(f.categoria, 80)) || 'Sin tipo', sector: capitalizar(limpiarTx(f.sector, 80)),
    direccion, localidad, zona: limpiarTx(f.zona, 80) || zonaDe(direccion, localidad), pais,
    telefono, telefonos: tels.map(x => x.d), whatsapp: whatsappDe(tels, telsOtras),
    email: primerCorreo(f.email), web: urlWeb(f.web), instagram: usuarioIg(f.instagram), facebook: urlFacebook(f.facebook),
    otras, fuente: limpiarTx(f.fuente, 300), notasFuente, verificar: /verificar|comprobar|sin confirmar|dato antiguo|fuente antigua/i.test(notasFuente),
  };
}
/* Filas (arrays) + mapa de columnas → negocios sin repetir. */
function negociosDeFilas(filas, mapa, lote) {
  const vistos = new Map();
  let vacias = 0;
  for (const fila of filas) {
    const f = {};
    /* Un CSV exportado por el panel se puede volver a importar tal cual. */
    for (const c of CAMPOS_BD) if (mapa[c.id] != null) f[c.id] = String(fila[mapa[c.id]] == null ? '' : fila[mapa[c.id]]).replace(/^="(.*)"$/, '$1').replace(/^'(?=[=+\-@])/, '');
    const n = normalizarNegocio(f, lote);
    if (!n) { if (fila.some(x => limpiarTx(x))) vacias++; continue; }
    const ya = vistos.get(n.id);
    if (ya) { for (const k of Object.keys(n)) if (!ya[k] && n[k]) ya[k] = n[k]; continue; }
    vistos.set(n.id, n);
  }
  return { negocios: [...vistos.values()], sinNombre: vacias };
}
/* Para pasar un negocio a Clientes: el sector del CRM que más se parece. */
function sectorCrm(n) {
  const t = claveTx((n.sector || '') + ' ' + (n.categoria || ''));
  if (/inmobiliari|reforma|constru|arquitect|interiorism/.test(t)) return 'construccion';
  if (/restaura|\bbar\b|cafeter|heladeri|comercio|tienda|moda|alimentaci|panaderi|chiringuito|brunch|gourmet|ferreteri|floristeri|joyeri|libreri|optica|herbolari|dietetic|artesan|centro comercial|retail|franquicia/.test(t)) return 'retail';
  if (/salud|clinica|dental|medic|fisio|psicolog|estetica|belleza|peluquer|barberi|unas|spa|masaje|bienestar|yoga|veterinari|abogad|gestori|asesori|depilaci|maquillaje|tatuaje/.test(t)) return 'salud';
  return 'otro';
}
/* Texto de una campaña con los datos de cada negocio. */
function rellenarBd(txt, n, ctx) {
  const v = {
    negocio: n.nombre, nombre: n.nombre, empresa: n.nombre, categoria: String(n.categoria || '').toLocaleLowerCase('es'),
    zona: n.zona || n.localidad || '', localidad: n.localidad || n.zona || '', web: n.web || '', yo: ctx.yo || '', equipo: ctx.equipo || '',
  };
  return String(txt || '').replace(/\{(negocio|nombre|empresa|categoria|zona|localidad|web|yo|equipo)\}/g, (m, k) => v[k]).replace(/[ \t]+\n/g, '\n').replace(/\n{3,}/g, '\n\n').trim();
}
/* CSV: separador , ; o tabulador (el que más aparezca en la primera línea) y comillas dobles. */
function leerCsv(texto) {
  const t = String(texto || '').replace(/^﻿/, '');
  const primera = t.split(/\r?\n/, 1)[0] || '';
  const sep = [';', ',', '\t'].map(s => [s, primera.split(s).length]).sort((a, b) => b[1] - a[1])[0][0];
  const filas = [];
  let fila = [], campo = '', comillas = false;
  for (let i = 0; i < t.length; i++) {
    const ch = t[i];
    if (comillas) {
      if (ch === '"') { if (t[i + 1] === '"') { campo += '"'; i++; } else comillas = false; } else campo += ch;
    } else if (ch === '"' && campo === '') comillas = true;
    else if (ch === sep) { fila.push(campo); campo = ''; }
    else if (ch === '\n' || ch === '\r') { if (ch === '\r' && t[i + 1] === '\n') i++; fila.push(campo); filas.push(fila); fila = []; campo = ''; }
    else campo += ch;
  }
  if (campo || fila.length) { fila.push(campo); filas.push(fila); }
  return filas.filter(f => f.some(x => String(x).trim()));
}
/* Para Excel: un teléfono con + se guarda como texto (si no, Excel lo toma por fórmula) y
   ninguna celda que venga del archivo puede empezar como fórmula (=, +, -, @). */
function celdaSegura(v) {
  const s = String(v == null ? '' : v);
  if (/^\+\d[\d\s().-]{5,}$/.test(s)) return '="' + s + '"';
  return /^[=+\-@\t\r]/.test(s) ? "'" + s : s;
}
function csvDe(filas) {
  const celda = (v) => { const s = celdaSegura(v); return /[";\n\r]/.test(s) ? '"' + s.replace(/"/g, '""') + '"' : s; };
  return '﻿' + filas.map(f => f.map(celda).join(';')).join('\r\n') + '\r\n';
}
/* =====================================================================
   Base de datos (dentro de Clientes): negocios importados de Excel o CSV.
   Se filtran por localización, correo, teléfono, WhatsApp y tipo de negocio;
   al filtro (o a los negocios seleccionados) se le envía una campaña por WhatsApp,
   por correo o, en el hosting, por ManyChat. Envíos y Prospectos muestran el resultado.
   ===================================================================== */
Object.assign(ICONOS, {
  base: '<ellipse cx="12" cy="5.8" rx="7.5" ry="2.8"/><path d="M4.5 5.8v12.4c0 1.5 3.4 2.8 7.5 2.8s7.5-1.3 7.5-2.8V5.8M4.5 12c0 1.5 3.4 2.8 7.5 2.8s7.5-1.3 7.5-2.8"/>',
  pin: '<path d="M12 21s-6.5-5.6-6.5-11a6.5 6.5 0 0 1 13 0c0 5.4-6.5 11-6.5 11z"/><circle cx="12" cy="10" r="2.4"/>',
  camara: '<rect x="3.5" y="6.5" width="17" height="13" rx="3.5"/><path d="M9 6.5l1.3-2h3.4l1.3 2"/><circle cx="12" cy="13" r="3.3"/>',
  saltar: '<path d="M6 6l8 6-8 6zM17.5 6v12"/>',
  volver: '<path d="M18 6l-8 6 8 6zM6.5 6v12"/>',
  pausa: '<path d="M8.5 5.5v13M15.5 5.5v13"/>',
});
const PLANTILLAS_BD = [
  { id: 'bd-wa', nombre: 'Presentación por WhatsApp', canal: 'whatsapp', asunto: '', texto: 'Hola, equipo de {negocio}. Soy {yo}, de {equipo}. Ayudamos a negocios de {zona} a conseguir más clientes con su web, sus redes y anuncios bien medidos.\n\n¿Les puedo enviar 2 o 3 ideas concretas para {negocio}, sin compromiso?\n\nSi prefieren no recibir más mensajes, respondan BAJA.' },
  { id: 'bd-correo', nombre: 'Presentación por correo', canal: 'correo', asunto: 'Ideas para conseguir más clientes en {negocio}', texto: 'Hola, equipo de {negocio}:\n\nSoy {yo}, de {equipo}. Trabajamos con negocios de {localidad} para que los encuentren en Google, en Instagram y con anuncios bien medidos.\n\nHemos visto {negocio} y se nos ocurren 2 o 3 mejoras concretas. ¿Les parece si se las enviamos, sin compromiso?\n\nUn saludo,\n{yo}\n{equipo}' },
  { id: 'bd-seguimiento', nombre: 'Seguimiento', canal: 'ambos', asunto: '¿Pudieron ver nuestras ideas para {negocio}?', texto: 'Hola de nuevo, equipo de {negocio}. Les escribí hace unos días con unas ideas para atraer más clientes. Si les interesa, lo vemos en una llamada de 15 minutos. Si no, no les molesto más.\n\n{yo} · {equipo}' },
];
const VARIABLES_BD = ['{negocio}', '{categoria}', '{zona}', '{localidad}', '{yo}', '{equipo}'];
const CHIPS_BD = [
  { id: 'wa', nombre: 'Con WhatsApp', ic: 'chat', color: 'var(--ok)', f: (n) => !!n.whatsapp },
  { id: 'tel', nombre: 'Con teléfono', ic: 'telefono', color: 'var(--st-progreso)', f: (n) => n.telefonos.length > 0 },
  { id: 'correo', nombre: 'Con correo', ic: 'correo', color: 'var(--st-revision)', f: (n) => !!n.email },
  { id: 'web', nombre: 'Con web', ic: 'mundo', color: 'var(--st-terminado)', f: (n) => !!n.web },
  { id: 'ig', nombre: 'Con Instagram', ic: 'camara', color: 'var(--m5)', f: (n) => !!n.instagram },
  { id: 'verificar', nombre: 'Por verificar', ic: 'alert', color: 'var(--warn)', f: (n) => !!n.verificar },
];
const CHB = Object.fromEntries(CHIPS_BD.map(x => [x.id, x]));
const COLORES_SECTOR = ['var(--st-progreso)', 'var(--st-revision)', 'var(--st-terminado)', 'var(--st-ajustes)', 'var(--m1)', 'var(--m2)', 'var(--m3)', 'var(--m4)', 'var(--m5)'];
const MAX_DEST = 1000;

/* Estado de la base de datos (aparte de C y de S). */
const B = {
  listo: false, negocios: new Map(), lotes: new Map(), campanas: new Map(),
  filtro: { q: '', loc: '', sector: '', cat: '', estado: '', chips: new Set() },
  ver: 120, abierto: null, imp: null, cp: null, run: null,
  /* Selección de varios negocios y vistas de la sección (Negocios, Envíos, Prospectos). */
  sel: new Set(), vista: 'negocios', envios: new Map(),
  envFiltro: { q: '', campana: '', estado: '' }, proFiltro: { q: '', estado: '' }, verEnv: 120, verPro: 120,
};
/* Ganchos para el hosting: correos que salen solos desde el servidor. */
const BD_X = { correoAuto: () => false, notaCorreo: () => '', pintarRun: null, trasCrear: null, servidorMarca: false, manychat: () => null, revisar: null, abrirManychat: null };

function colorSector(t) { let h = 0; for (const ch of String(t || '')) h = (h * 31 + ch.charCodeAt(0)) >>> 0; return COLORES_SECTOR[h % COLORES_SECTOR.length]; }
function avNegocio(n, cls = '') { return `<span class="av av-cli ${cls}" style="--m:${colorSector(n.sector || n.categoria)}" aria-hidden="true">${esc(iniciales(n.nombre))}</span>`; }
function estadoDe(n) { return EB[n.estado] || EB.nuevo; }
function lugarDe(n) { return n.zona || (n.localidad ? n.localidad + ' · sin zona' : 'Sin zona'); }
function contactadoReciente(n, dias = 30) { return Number(n.ultimoContacto) > Date.now() - dias * 86400000; }
function equipoBd(e) { return (EV[e] || EV.value).nombre; }
function miNombre() { return (MI[S.yo] && MI[S.yo].nombre) || 'el equipo'; }
const COLA_BD = new Map();
/* Una escritura a la vez por documento: las siguientes esperan su turno. */
function enCola(clave, fn) {
  const antes = COLA_BD.get(clave) || Promise.resolve();
  const p = antes.then(fn, fn);
  COLA_BD.set(clave, p.catch(() => null));
  return p;
}

/* ===== BD · DATOS (versión del hosting: api.php y MySQL) ===== */
/* Los negocios se piden con bdDatos solo cuando cambia su versión (bdV llega en cada consulta de datos). */
const BD = {
  v: null, cargando: false, otra: false, porHora: 50, recargarEnvios: null,
  envLista: null, envV: null, envCargando: false,
  suscribir() {},
  async cargar() {
    if (!S.yo || S.portal) return;
    if (BD.cargando) { BD.otra = true; return; }
    BD.cargando = true;
    try {
      const j = await api('bdDatos');
      if (!S.yo) return;
      BD.v = j.v;
      BD.porHora = Number(j.correo && j.correo.porHora) || 50;
      B.lotes = new Map((j.lotes || []).map(l => [l.id, Object.assign(l, { fecha: aLocal(l.fecha) })]));
      const antesN = B.listo ? B.negocios : null;
      B.negocios = new Map((j.negocios || []).map(n => [n.id, Object.assign(n, { telefonos: n.telefonos || [], ultimoContacto: aLocal(n.ultimoContacto) }, n.respuesta ? { respuesta: aLocal(n.respuesta) } : {})]));
      /* Quien respondió por ManyChat desde la última carga: se avisa aquí mismo. */
      if (antesN) avisoProspectos([...B.negocios.values()].filter(n => n.respuesta && n.respuestaVia === 'manychat' && !(antesN.get(n.id) || {}).respuesta));
      const antes = B.campanas;
      B.campanas = new Map((j.campanas || []).map(c => {
        const v = antes.get(c.id);
        if (v && v.destinatarios) c.destinatarios = v.destinatarios;
        return [c.id, Object.assign(c, { creada: aLocal(c.creada), actualizado: aLocal(c.actualizado) })];
      }));
      B.listo = true;
      bdTrasCambio();
    } catch (e) {
      if (e.estado !== 401) console.error(e);
    } finally {
      BD.cargando = false;
      if (BD.otra) { BD.otra = false; BD.cargar(); }
    }
  },
  async importar(lote, negocios, reemplazar, alAvanzar) {
    /* En partes pequeñas, para que ningún envío choque con los límites del hosting. */
    const partes = [];
    let actual = [], tam = 0;
    for (const n of negocios) {
      const j = JSON.stringify(n).length + 1;
      if (actual.length && (tam + j > 90000 || actual.length >= 400)) { partes.push(actual); actual = []; tam = 0; }
      actual.push(n); tam += j;
    }
    if (actual.length) partes.push(actual);
    let loteId = null;
    const r = await guardar(async () => {
      for (let k = 0; k < partes.length; k++) {
        const res = await api('bdImportar', { datos: { k, total: partes.length, loteId, lote, negocios: partes[k], reemplazar: k === partes.length - 1 ? reemplazar || [] : [] } });
        loteId = res.loteId;
        if (alAvanzar) alAvanzar(k + 1, partes.length);
      }
      return { ok: true };
    });
    if (!r) return null;
    await BD.cargar();
    return loteId;
  },
  borrarLote(id) { return guardar(() => api('bdBorrarLote', { datos: { id } })); },
  guardarEstado(id, campos) { return guardar(() => api('bdGuardar', { datos: { id, campos } })); },
  /* Varios negocios a la vez, en tandas de 200. */
  async guardarVarios(ids, campos, alAvanzar) {
    let ok = 0;
    for (let i = 0; i < ids.length; i += 200) {
      const r = await guardar(() => api('bdGuardarVarios', { datos: { ids: ids.slice(i, i + 200), campos } }));
      if (r) ok += Number(r.n) || 0;
      if (alAvanzar) alAvanzar(Math.min(i + 200, ids.length), ids.length);
    }
    return ok;
  },
  /* Respondió (marcado a mano): el servidor lo une a la campaña y lo pasa a Prospectos. */
  async marcarRespuesta(nid, info) {
    const r = await guardar(() => api('bdRespuesta', { datos: { negocioId: nid, campanaId: (info && info.campanaId) || '', texto: (info && info.texto) || '' } }));
    if (r && r.campanaId) { const n = B.negocios.get(nid); if (n) n.respuestaCampana = r.campanaId; }
    if (r) BD.envV = null;
    return !!r;
  },
  /* Envíos de todas las campañas: se piden cuando cambia la base y alguien mira la vista Envíos. */
  listaEnvios() { return BD.envLista || []; },
  enviosListos() { if (BD.envV !== BD.v && !BD.envCargando && S.yo) BD.cargarEnvios(); return BD.envLista != null; },
  async cargarEnvios() {
    BD.envCargando = true;
    const v = BD.v;
    try {
      const r = await api('bdEnvios');
      if (!S.yo) return;
      BD.envLista = (r.envios || []).map(x => {
        const c = B.campanas.get(x.c);
        return { campanaId: x.c, negocioId: x.n, destino: x.d, estado: x.e, fecha: x.f ? aLocal(x.f) : (c ? c.creada : 0), respuesta: x.r ? aLocal(x.r) : 0, error: x.er || '', via: c && c.via === 'manychat' ? 'manychat' : 'panel' };
      });
    } catch (e) {
      if (e.estado !== 401) console.error(e);
      if (!BD.envLista) BD.envLista = [];
    } finally {
      BD.envV = v; BD.envCargando = false;
      if (S.yo && C.seccion === 'base' && vistaBd() === 'envios') pintar();
    }
  },
  async crearCampana(c) {
    const r = await guardar(() => api('campanaCrear', { datos: { nombre: c.nombre, canal: c.canal, via: c.via || 'panel', empresaVdn: c.empresaVdn, asunto: c.asunto, texto: c.texto, filtro: c.filtro, destinatarios: c.destinatarios } }));
    if (!r || !r.id) return null;
    await BD.cargar();
    return r.id;
  },
  actualizarCampana() { return Promise.resolve(true); },
  borrarCampana(id) { return guardar(() => api('campanaBorrar', { datos: { id } })); },
  /* Mientras la campaña está abierta, su avance se consulta cada pocos segundos. */
  envios(cid, cb) {
    let vivo = true, t = 0, firma = null;
    const cargar = async () => {
      clearTimeout(t);
      try {
        const r = await api('campanaDatos', { query: { id: cid } });
        if (!vivo) return;
        const cr = Object.assign(r.campana, { creada: aLocal(r.campana.creada), actualizado: aLocal(r.campana.actualizado), destinatarios: r.destinatarios || [] });
        const c = B.campanas.get(cid);
        if (c) Object.assign(c, cr); else B.campanas.set(cid, cr);
        const envios = (r.envios || []).map(v => Object.assign(v, { campanaId: cid, fecha: aLocal(v.fecha), respuesta: v.respuesta ? aLocal(v.respuesta) : 0 }));
        const f = JSON.stringify(envios.map(v => v.negocioId + ':' + v.estado + ':' + (v.respuesta ? 1 : 0)));
        if (f !== firma) { firma = f; cb(envios); }
      } catch (e) { if (vivo && e.estado === 404) cb([]); }
      if (vivo) t = setTimeout(cargar, 6000);
    };
    cargar();
    BD.recargarEnvios = cargar;
    return () => { vivo = false; clearTimeout(t); if (BD.recargarEnvios === cargar) BD.recargarEnvios = null; };
  },
  async enviosDe(nid) {
    try { const r = await api('bdNegocio', { query: { id: nid } }); return (r.envios || []).map(v => Object.assign(v, { fecha: aLocal(v.fecha) })); } catch (e) { return []; }
  },
  marcarEnvio(cid, nid, estado) {
    return guardar(() => api('campanaMarcar', { datos: { campanaId: cid, negocioId: nid, estado } }));
  },
};
/* Al cerrar sesión no queda nada de la base de datos en la página. */
function bdOlvidar() {
  if (B.run) cerrarRun();
  Object.assign(B, { listo: false, negocios: new Map(), lotes: new Map(), campanas: new Map(), abierto: null, imp: null, cp: null, sel: new Set(), envios: new Map() });
  Object.assign(BD, { v: null, envLista: null, envV: null });
  C.manychat = null;
  clearTimeout(MCR.t); MCR.t = 0;
  pausarCampana();
}
/* ===== BD · FIN DATOS ===== */

function bdArmar() {
  if (!BD.listo()) return;
  B.negocios = BD.armar();
  B.listo = true;
  bdTrasCambio();
}
function bdTrasCambio() {
  pintar();
  if (B.abierto && !$('#dNegocio').hidden) pintarNegocio();
  if (B.run && !$('#mEnvio').hidden) pintarEnvio();
}

/* ---------------------------------------------------------------- filtros */
function pasaLoc(n, loc) {
  if (!loc) return true;
  if (loc.startsWith('L:')) return n.localidad === loc.slice(2);
  if (loc.startsWith('Z:')) { const [l, z] = loc.slice(2).split('|'); return n.localidad === l && (n.zona || '') === z; }
  return true;
}
const CONTACTADOS = ['contactado', 'respondio', 'interesado', 'cliente'];
function pasaEstado(n, e) { if (!e) return true; if (e === 'contactados') return CONTACTADOS.includes(n.estado); return (n.estado || 'nuevo') === e; }
function pasaTexto(n, q, qd) {
  if (!q) return true;
  if (qd.length >= 5 && (n.telefonos.some(t => t.includes(qd)) || String(n.whatsapp).includes(qd))) return true;
  return normTxt([n.nombre, n.categoria, n.sector, n.direccion, n.zona, n.email, n.web, n.instagram, n.notas, n.notasFuente].join(' ')).includes(q);
}
/* Los negocios que pasan todos los filtros menos `sin` (para contar cada opción con los demás filtros puestos). */
function negociosFiltrados(sin) {
  const f = B.filtro, q = normTxt(f.q.trim()), qd = soloDigitos(f.q);
  const out = [];
  for (const n of B.negocios.values()) {
    if (sin !== 'loc' && !pasaLoc(n, f.loc)) continue;
    if (sin !== 'tipo' && f.sector && n.sector !== f.sector) continue;
    if (sin !== 'tipo' && f.cat && n.categoria !== f.cat) continue;
    if (sin !== 'estado' && !pasaEstado(n, f.estado)) continue;
    if (!pasaTexto(n, q, qd)) continue;
    let ok = true;
    for (const c of f.chips) if (c !== sin && CHB[c] && !CHB[c].f(n)) { ok = false; break; }
    if (ok) out.push(n);
  }
  return out;
}
function ordenNegocios(a, b) {
  const p = (x) => x.estado === 'respondio' || x.estado === 'interesado' ? 0 : x.estado === 'baja' || x.estado === 'descartado' ? 2 : 1, pa = p(a), pb = p(b);
  return pa - pb || a.nombre.localeCompare(b.nombre, 'es');
}
function contarPor(lista, fn) { const m = new Map(); for (const x of lista) { const k = fn(x); m.set(k, (m.get(k) || 0) + 1); } return m; }
function hayFiltro() { const f = B.filtro; return !!(f.q.trim() || f.loc || f.sector || f.cat || f.estado || f.chips.size); }
function textoFiltro(sinChip) {
  const f = B.filtro, p = [];
  if (f.loc.startsWith('L:')) p.push(f.loc.slice(2));
  if (f.loc.startsWith('Z:')) { const [l, z] = f.loc.slice(2).split('|'); p.push(z ? z : l + ' sin zona'); }
  if (f.cat) p.push(f.cat); else if (f.sector) p.push(f.sector);
  if (f.estado) p.push(f.estado === 'contactados' ? 'Contactados' : estadoDe({ estado: f.estado }).nombre);
  for (const c of f.chips) if (CHB[c] && c !== sinChip) p.push(CHB[c].nombre);
  if (f.q.trim()) p.push('«' + f.q.trim() + '»');
  return p.join(' · ') || 'Toda la base';
}
function destinatarios(lista, canal) {
  const ok = [], fuera = { baja: 0, descartado: 0, cliente: 0, sin: 0, repetido: 0 }, vistos = new Set();
  for (const n of lista) {
    const d = canal === 'whatsapp' ? n.whatsapp : n.email;
    if (!d) { fuera.sin++; continue; }
    if (n.estado === 'baja' || (canal === 'correo' && n.bajaCorreo)) { fuera.baja++; continue; }
    if (n.estado === 'descartado') { fuera.descartado++; continue; }
    if (n.estado === 'cliente') { fuera.cliente++; continue; }
    /* Un mismo correo o móvil recibe la campaña una sola vez. */
    const k = String(d).toLowerCase();
    if (vistos.has(k)) { fuera.repetido++; continue; }
    vistos.add(k);
    ok.push(n);
  }
  return { ok, fuera };
}

/* ---------------------------------------------------------------- pintar la sección */
function kpiBdHtml(k) {
  const anillo = k.pct != null ? `<svg class="kpi-ring" viewBox="0 0 36 36" aria-hidden="true"><circle class="pista" cx="18" cy="18" r="15.9155" pathLength="100"></circle><circle class="valor" cx="18" cy="18" r="15.9155" pathLength="100" stroke-dasharray="${k.pct} 100" data-pct="${k.pct}" opacity="${k.pct ? 1 : 0}"></circle></svg>` : '';
  return `<button type="button" class="kpi" style="--c:${k.color}" data-k="bkpi-${k.id}" data-kpi-bd="${k.id}" aria-pressed="${!!k.activo}" title="${esc(k.titulo)}">
    <span class="kpi-ic">${ic(k.icono)}</span>${anillo}
    <span class="kpi-l">${esc(k.nombre)}</span>
    <span class="kpi-n" data-num="${Math.round(k.n)}">${Math.round(k.n).toLocaleString('es-CO')}</span>
    <span class="kpi-d">${esc(k.delta)}</span>
  </button>`;
}
function kpisBd() {
  const t = [...B.negocios.values()], n = t.length, pc = (x) => (n ? Math.round(x / n * 100) : 0);
  const wa = t.filter(x => x.whatsapp).length, co = t.filter(x => x.email).length;
  const cont = t.filter(x => CONTACTADOS.includes(x.estado)).length, resp = t.filter(x => x.respuesta).length;
  const locs = [...new Set(t.map(x => x.localidad).filter(Boolean))];
  return [
    { id: 'todos', nombre: 'Negocios', n, color: 'var(--st-progreso)', icono: 'base', delta: locs.length ? (locs.length === 1 ? locs[0] : locs.length + ' localidades') : 'Importa tu primer Excel', titulo: 'Ver toda la base, sin filtros', activo: false },
    { id: 'wa', nombre: 'Con WhatsApp', n: wa, pct: pc(wa), color: 'var(--ok)', icono: 'chat', delta: pc(wa) + ' % de la base', titulo: 'Solo los que tienen WhatsApp', activo: B.filtro.chips.has('wa') },
    { id: 'correo', nombre: 'Con correo', n: co, pct: pc(co), color: 'var(--st-revision)', icono: 'correo', delta: pc(co) + ' % de la base', titulo: 'Solo los que tienen correo', activo: B.filtro.chips.has('correo') },
    { id: 'contactados', nombre: 'Contactados', n: cont, pct: pc(cont), color: 'var(--st-terminado)', icono: 'enviar', delta: resp ? `${resp} ${resp === 1 ? 'respondió' : 'respondieron'}` : 'Aún sin respuestas', titulo: 'Solo los que ya contactamos', activo: B.filtro.estado === 'contactados' },
  ];
}
function opcionesLoc() {
  const base = negociosFiltrados('loc'), porLoc = new Map();
  for (const n of base) { const l = n.localidad || ''; if (!porLoc.has(l)) porLoc.set(l, []); porLoc.get(l).push(n); }
  const locsTodas = [...new Set([...B.negocios.values()].map(n => n.localidad || ''))].sort((a, b) => a.localeCompare(b, 'es'));
  let html = `<option value="">Toda la base (${base.length})</option>`;
  for (const l of locsTodas) {
    const ns = porLoc.get(l) || [], zonas = contarPor(ns, n => n.zona || '');
    const todasZ = [...new Set([...B.negocios.values()].filter(n => (n.localidad || '') === l).map(n => n.zona || ''))].sort((a, b) => (a === '') - (b === '') || a.localeCompare(b, 'es'));
    html += `<optgroup label="${esc(l || 'Sin localidad')}"><option value="L:${esc(l)}"${B.filtro.loc === 'L:' + l ? ' selected' : ''}>Todo ${esc(l || 'sin localidad')} (${ns.length})</option>`;
    for (const z of todasZ) { const v = 'Z:' + l + '|' + z; html += `<option value="${esc(v)}"${B.filtro.loc === v ? ' selected' : ''}>${esc(z || 'Sin zona definida')} (${zonas.get(z) || 0})</option>`; }
    html += '</optgroup>';
  }
  return html;
}
/* Tipo de negocio: cada sector agrupa sus categorías (como la localidad agrupa sus zonas). */
function opcionesTipo() {
  const base = negociosFiltrados('tipo'), f = B.filtro;
  const cS = contarPor(base, n => n.sector || ''), cC = contarPor(base, n => (n.sector || '') + '|' + n.categoria);
  const mapa = new Map();
  for (const n of B.negocios.values()) { const s = n.sector || ''; if (!mapa.has(s)) mapa.set(s, new Set()); if (n.categoria) mapa.get(s).add(n.categoria); }
  const sel = f.cat ? 'C:' + f.sector + '|' + f.cat : f.sector ? 'S:' + f.sector : '';
  let html = `<option value="">Todos los tipos de negocio (${base.length})</option>`;
  for (const s of [...mapa.keys()].sort((a, b) => (a === '') - (b === '') || a.localeCompare(b, 'es'))) {
    const cats = [...mapa.get(s)].sort((a, b) => (cC.get(s + '|' + b) || 0) - (cC.get(s + '|' + a) || 0) || a.localeCompare(b, 'es'));
    html += `<optgroup label="${esc(s || 'Sin sector')}">${s ? `<option value="S:${esc(s)}"${sel === 'S:' + s ? ' selected' : ''}>Todo ${esc(s)} (${cS.get(s) || 0})</option>` : ''}`;
    html += cats.map(c => { const v = 'C:' + s + '|' + c; return `<option value="${esc(v)}"${sel === v ? ' selected' : ''}>${esc(c)} (${cC.get(s + '|' + c) || 0})</option>`; }).join('') + '</optgroup>';
  }
  return html;
}
function opcionesEstado() {
  const base = negociosFiltrados('estado'), c = contarPor(base, n => n.estado || 'nuevo');
  const cont = CONTACTADOS.reduce((a, k) => a + (c.get(k) || 0), 0);
  return `<option value="">Todos los estados</option><option value="contactados"${B.filtro.estado === 'contactados' ? ' selected' : ''}>Contactados (${cont})</option>` + ESTADOS_BD.map(e => `<option value="${e.id}"${B.filtro.estado === e.id ? ' selected' : ''}>${esc(e.nombre)} (${c.get(e.id) || 0})</option>`).join('');
}
function ponerOpciones(sel, html) { if (sel._html !== html && document.activeElement !== sel) { sel._html = html; sel.innerHTML = html; } }
function icoContacto(n) {
  return [['wa', 'chat', 'WhatsApp', !!n.whatsapp], ['tel', 'telefono', 'Teléfono', n.telefonos.length > 0], ['correo', 'correo', 'Correo', !!n.email], ['web', 'mundo', 'Web', !!n.web], ['ig', 'camara', 'Instagram', !!n.instagram]]
    .map(([k, i, t, on]) => `<span class="bd-ic${on ? ' on' : ''} k-${k}" title="${on ? t : 'Sin ' + t.toLowerCase()}">${ic(i)}</span>`).join('');
}
function filaNegocio(n) {
  const e = estadoDe(n);
  const sel = B.sel.has(n.id);
  return `<article class="cli bd-fila${sel ? ' sel' : ''}" data-k="bn-${esc(n.id)}" data-abrir-negocio="${esc(n.id)}" tabindex="0" aria-label="${esc(n.nombre)}">
    <div class="cli-n"><label class="bd-check" data-sel-bd="${esc(n.id)}" title="Seleccionar"><input type="checkbox"${sel ? ' checked' : ''} aria-label="Seleccionar ${esc(n.nombre)}"><span aria-hidden="true"></span></label>${avNegocio(n)}<span><b>${esc(n.nombre)}</b><span class="sub">${esc([n.categoria, n.sector].filter(Boolean).join(' · '))}</span></span></div>
    <span class="lugar">${esc(lugarDe(n))}</span>
    <span class="bd-con" aria-label="${esc(['WhatsApp', 'teléfono', 'correo', 'web', 'Instagram'].filter((x, i) => [n.whatsapp, n.telefonos.length, n.email, n.web, n.instagram][i]).join(', ') || 'Sin datos de contacto')}">${icoContacto(n)}</span>
    <span class="estado-c"><span class="pill" style="--c:${e.color}"><span class="dot"></span>${esc(e.nombre)}</span>${n.verificar ? `<span class="tag soon" title="${esc(n.notasFuente || 'Dato por verificar')}">Verificar</span>` : ''}</span>
    <span class="cuando">${n.ultimoContacto ? esc(fmtRel(Number(n.ultimoContacto))) : '—'}</span>
  </article>`;
}
function resumenBd(lista) {
  if (!B.listo) return 'Cargando negocios…';
  if (!B.negocios.size) return 'Aquí guardas los negocios que quieres conseguir como clientes. Importa un Excel y filtra por zona, tipo de negocio y datos de contacto.';
  const n = B.negocios.size, locs = [...new Set([...B.negocios.values()].map(x => x.localidad).filter(Boolean))];
  return `<b>${n.toLocaleString('es-CO')}</b> negocios${locs.length === 1 ? ' de ' + esc(locs[0]) : locs.length ? ' en ' + locs.length + ' localidades' : ''}. Filtra por zona, tipo de negocio y contacto, y envía una campaña por WhatsApp o correo.`;
}
function pintarSubSec() {
  for (const s of $$('.sub-sec')) {
    s.querySelectorAll('[data-sub]').forEach(b => b.setAttribute('aria-pressed', String(b.dataset.sub === (C.seccion === 'base' ? 'base' : 'clientes'))));
    if (s.offsetParent !== null) moverIndicador(s, s.querySelector('[aria-pressed="true"]'), false);
  }
  for (const nb of $$('.sub-sec .n-base')) { nb.hidden = !B.negocios.size; if (B.negocios.size) ponerTexto(nb, B.negocios.size.toLocaleString('es-CO')); }
}
function pintarBase() {
  pintarSubSec();
  const anima = animaCrm('base');
  pintarVistasBd();
  const lista = negociosFiltrados().sort(ordenNegocios);
  const s = $('#bdS'), txt = resumenBd(lista);
  if (s._html !== txt) { const habia = s._html != null; s._html = txt; s.innerHTML = txt; if (habia && anima) MOV.cruce(s); }
  $$('#base [data-accion="bd-importar"]').forEach(b => { b.hidden = !S.puedeEscribir; });
  if (vistaBd() !== 'negocios') {
    if (vistaBd() === 'envios') pintarEnvios(anima); else pintarProspectos(anima);
    pintarLateralBd(anima); pintarSelBd();
    return;
  }
  morph($('#bdKpis'), !B.listo && !S.sinDb ? [0, 1, 2, 3].map(i => `<div class="kpi-skel" data-k="bkpi-ph-${i}" aria-hidden="true"></div>`).join('') : kpisBd().map(kpiBdHtml).join(''), { animar: anima });
  ponerOpciones($('#bdLoc'), opcionesLoc());
  ponerOpciones($('#bdTipo'), opcionesTipo());
  ponerOpciones($('#bdEstado'), opcionesEstado());
  const base = (c) => negociosFiltrados(c).filter(CHB[c].f).length;
  morph($('#bdChips'), CHIPS_BD.map(c => `<button type="button" class="bd-chip" style="--c:${c.color}" data-chip-bd="${c.id}" data-k="bch-${c.id}" aria-pressed="${B.filtro.chips.has(c.id)}">${ic(c.ic)}${esc(c.nombre)}<span class="n">${base(c.id)}</span></button>`).join('') + (hayFiltro() ? '<button type="button" class="linklike bd-limpiar" data-accion="bd-limpiar" data-k="bch-limpiar">Quitar filtros</button>' : ''), { animar: false });
  const wa = destinatarios(lista, 'whatsapp').ok.length, co = destinatarios(lista, 'correo').ok.length;
  const res = $('#bdRes');
  res.hidden = !B.listo || !B.negocios.size;
  morph(res, `<p class="bd-res-tx" data-k="bres-tx"><b>${lista.length.toLocaleString('es-CO')}</b> ${lista.length === 1 ? 'negocio' : 'negocios'}${hayFiltro() ? ' con este filtro' : ''}</p>
    <div class="row" data-k="bres-acc">${S.puedeEscribir ? `<button type="button" class="btn btn-sm" data-accion="bd-campana" data-canal-bd="whatsapp"${wa ? '' : ' disabled'} title="Campaña por WhatsApp a los ${wa} de este filtro con móvil">${ic('chat')}WhatsApp a ${wa}</button><button type="button" class="btn btn-sm" data-accion="bd-campana" data-canal-bd="correo"${co ? '' : ' disabled'} title="Campaña por correo a los ${co} de este filtro con correo">${ic('correo')}Correo a ${co}</button>` : ''}<button type="button" class="btn btn-sm btn-ghost" data-accion="bd-exportar"${lista.length ? '' : ' disabled'} title="Descargar estos negocios en un CSV">${ic('descargar')}CSV</button></div>`, { animar: false });
  let html;
  if (!B.listo && !S.sinDb) html = '<div class="skel" data-k="bd-skel" aria-label="Cargando negocios"></div>';
  else if (!B.negocios.size) html = vacioGrande('bd-vacio', 'base', 'var(--st-progreso)', 'Tu base de datos está vacía', 'Importa un Excel o un CSV con negocios: nombre, tipo, dirección, teléfono, correo, web y redes. Después filtra por zona y envía campañas.', S.puedeEscribir ? `<button type="button" class="btn btn-ink" data-accion="bd-importar">${ic('upload')}Importar Excel</button>` : '');
  else if (!lista.length) html = '<p class="empty-small" data-k="bd-nada">Ningún negocio coincide con el filtro.</p>';
  else {
    const ver = lista.slice(0, B.ver);
    const nSel = lista.filter(x => B.sel.has(x.id)).length;
    html = `<div class="cli-lista bd-lista" data-k="bd-lista"><div class="cli-cab bd-cab" data-k="bd-cab"><span class="cli-n"><label class="bd-check" data-sel-todos title="${nSel === lista.length ? 'Quitar la selección' : 'Seleccionar los ' + lista.length + ' del filtro'}"><input type="checkbox"${nSel && nSel === lista.length ? ' checked' : ''} data-parcial="${nSel && nSel < lista.length ? 1 : 0}" aria-label="Seleccionar los ${lista.length} negocios del filtro"><span aria-hidden="true"></span></label>Negocio</span><span>Zona</span><span>Contacto</span><span>Estado</span><span>Último contacto</span></div>${ver.map(filaNegocio).join('')}</div>${lista.length > ver.length ? `<button type="button" class="btn bd-mas" data-accion="bd-mas" data-k="bd-mas">Ver ${Math.min(120, lista.length - ver.length)} más · quedan ${lista.length - ver.length}</button>` : ''}`;
  }
  const cont = $('#bdLista');
  if (cont.querySelector('.skel') && !html.includes('bd-skel')) cont.innerHTML = '';
  morph(cont, html, { animar: anima, alEntrar: (el, i) => MOV.fila(el, Math.min(i, 14) * CASCADA.filas) });
  sincronizarCasillas();
  pintarLateralBd(anima);
  pintarSelBd();
}
function progresoCampana(c) { const t = Number(c.total) || 0, h = (Number(c.enviados) || 0) + (Number(c.saltados) || 0); return { t, h, env: Number(c.enviados) || 0, pct: t ? Math.round(h / t * 100) : 0 }; }
function liCampana(c) {
  const p = progresoCampana(c), r = respuestasDe(c), mc = c.via === 'manychat';
  return `<li data-k="bcp-${esc(c.id)}" data-accion="bd-abrir-campana" data-id="${esc(c.id)}"><span class="sq" style="--c:${c.canal === 'whatsapp' ? 'var(--ok)' : 'var(--st-revision)'}">${ic(c.canal === 'whatsapp' ? 'chat' : 'correo')}</span><span class="tx"><b>${esc(c.nombre)}</b><br><span class="sub">${p.env} de ${p.t} ${c.canal === 'whatsapp' ? 'por WhatsApp' : 'por correo'}${mc ? ' (ManyChat)' : ''}${r ? ` · <b class="bd-resp">${r} ${r === 1 ? 'respondió' : 'respondieron'}</b>` : ''} · ${esc(fmtRel(Number(c.actualizado || c.creada)))}</span><span class="bd-barra" aria-hidden="true"><i style="width:${p.pct}%"></i></span></span>${c.estado === 'terminada' ? `<span class="r">${ic('check')}</span>` : ''}</li>`;
}
function pintarLateralBd(anima) {
  const cs = [...B.campanas.values()].sort((a, b) => (b.actualizado || b.creada || 0) - (a.actualizado || a.creada || 0));
  ponerTexto($('#bdCampN'), String(cs.filter(c => c.estado !== 'terminada').length));
  morph($('#bdCampanas'), cs.slice(0, 12).map(liCampana).join('') || '<li class="vacio" data-k="bcp-0">Aún no hay campañas. Filtra la base y pulsa «WhatsApp a…» o «Correo a…».</li>', { animar: anima, alEntrar: (el, i) => MOV.blurInSm(el, i * CASCADA.items) });
  const ls = [...B.lotes.values()].sort((a, b) => (b.fecha || 0) - (a.fecha || 0));
  morph($('#bdLotes'), ls.map(l => `<li data-k="blt-${esc(l.id)}" style="cursor:default"><span class="sq" style="--c:var(--st-terminado)">${ic('file')}</span><span class="tx"><b>${esc(l.nombre)}</b><br><span class="sub">${Number(l.filas) || 0} negocios · ${esc(l.localidad || 'Sin localidad')} · ${esc(fmtRel(Number(l.fecha)))}${l.listo === false ? ' · incompleta' : ''}</span></span>${S.puedeBorrar ? `<button type="button" class="btn btn-ghost btn-icon btn-sm" data-accion="bd-borrar-lote" data-id="${esc(l.id)}" title="Quitar esta importación" aria-label="Quitar la importación ${esc(l.nombre)}">${ic('trash')}</button>` : ''}</li>`).join('') || '<li class="vacio" data-k="blt-0">Cuando importes un Excel aparecerá aquí.</li>', { animar: anima, alEntrar: (el, i) => MOV.blurInSm(el, i * CASCADA.items) });
}
function partesBase() {
  const v = vistaBd() === 'envios' ? '#bdVEnv' : vistaBd() === 'prospectos' ? '#bdVPro' : '#bdVNeg';
  return [$('#base .crm-head'), $('#bdVistas'), ...$$(v + ' > *').filter(el => !el.hidden), $('#bdLateral')].filter(Boolean);
}
function entradaBase(delay = 0) {
  C.entro.base = true;
  MOV.cardIn($('#base .crm-head'), delay, $$('#base .crm-head-tx > *, #base .crm-head .row > *'), 0.1, CASCADA.interior);
  MOV.blurIn($('#bdVistas'), delay + 0.08);
  $$('#base .bd-vista:not([hidden]) .states .kpi').forEach((k, i) => {
    const d = delay + 0.1 + i * CASCADA.tarjetas;
    MOV.cardIn(k, d, ['.kpi-ic', '.kpi-l', '.kpi-n', '.kpi-d'].map(x => k.querySelector(x)).filter(Boolean), 0.13, CASCADA.interior);
    const n = k.querySelector('.kpi-n'); if (n && n.dataset.num) contar(n, +n.dataset.num, { desde: 0, delay: d + 0.08 });
  });
  $$('#base .bd-vista:not([hidden]) > .toolbar, #base .bd-vista:not([hidden]) > .bd-filtros').forEach((el, i) => MOV.blurIn(el, delay + 0.3 + i * 0.03));
  $$('#base .bd-vista:not([hidden]) > .bd-res').filter(el => !el.hidden).forEach(el => MOV.blurIn(el, delay + 0.35));
  const cab = $('#base .bd-vista:not([hidden]) .cli-cab'); if (cab) MOV.blurInSm(cab, delay + 0.36);
  $$('#base .bd-vista:not([hidden]) .dash-main > .cli-lista > .cli, #base .bd-vista:not([hidden]) .empty-big, #base .bd-vista:not([hidden]) .empty-small').slice(0, 14).forEach((el, i) => MOV.fila(el, delay + 0.38 + i * CASCADA.filas));
  MOV.gelatina($('#bdLateral'), delay);
  $$('#bdLateral .sec > h2, #bdLateral .plist > li').forEach((el, i) => MOV.blurInSm(el, delay + 0.1 + Math.min(i, 14) * CASCADA.nav));
  requestAnimationFrame(() => { pintarSubSec(); pintarVistasBd(); });
}

/* ---------------------------------------------------------------- ficha del negocio (cajón) */
function abrirNegocio(id) {
  const n = B.negocios.get(id); if (!n) return;
  const el = $('#dNegocio'), abierto = !el.hidden && !el._cerrando;
  B.abierto = id; B.envNeg = null;
  if (!abierto) {
    clearTimeout(el._cierre); el._cerrando = false; el.style.pointerEvents = '';
    el.hidden = false; document.body.classList.add('con-cajon');
  }
  $('#dnPanel').innerHTML = ''; $('#dnPanel')._k = null;
  pintarNegocio();
  if (!abierto) animarCajonNegocio(true);
  BD.enviosDe(id).then((l) => { if (B.abierto === id) { B.envNeg = l; pintarNegocio(); } });
}
function cerrarNegocio() {
  if (!B.abierto) return;
  B.abierto = null;
  if ($('#dCliente').hidden) document.body.classList.remove('con-cajon');
  animarCajonNegocio(false);
}
function animarCajonNegocio(abrir) {
  const el = $('#dNegocio'), velo = el.querySelector('.cajon-velo'), panel = el.querySelector('.cajon-panel');
  detener(velo); detener(panel);
  if (abrir) {
    MOV.fundir(velo, 0, 1, 0.22);
    animar(panel, { x: 56, opacity: 0, blur: 8 }, { x: 0, opacity: 1, blur: 0 }, { por: { transform: { resorte: RESORTE.suave, tol: 0.003 }, opacity: { dur: 0.22 }, filter: { dur: 0.3 } } });
    cascada($$('#dNegocio .dc-head > *, #dnAcciones > *'), MOV.blurInSm, 0.08, 0.03);
    cascada($$('#dnPanel > *').slice(0, 8), MOV.blurInSm, 0.18, CASCADA.items);
    return;
  }
  el._cerrando = true; el.style.pointerEvents = 'none';
  const listo = () => { if (!el._cerrando) return; el._cerrando = false; el.hidden = true; el.style.pointerEvents = ''; detener(velo); detener(panel); };
  animar(panel, { x: 0, opacity: 1, blur: 0 }, { x: 56, opacity: 0, blur: 6 }, { dur: 0.26, ease: 'inOut', mantener: true });
  MOV.fundir(velo, 1, 0, 0.24, 0.04, listo);
  el._cierre = setTimeout(listo, 700);
}
function filaDato(et, valor, extra) { return valor ? `<div class="bd-dato"><dt>${esc(et)}</dt><dd>${valor}${extra || ''}</dd></div>` : ''; }
function enlaceSeguro(u, txt) { return /^https:\/\//i.test(u) ? `<a href="${esc(u)}" target="_blank" rel="noopener noreferrer">${esc(txt || u.replace(/^https:\/\/(www\.)?/i, '').replace(/\/$/, ''))}</a>` : esc(txt || u); }
function botonCopiar(v, et) { return ` <button type="button" class="btn btn-ghost btn-icon btn-sm" data-copiar="${esc(v)}" title="Copiar ${esc(et)}" aria-label="Copiar ${esc(et)}">${ic('copy')}</button>`; }
function pintarNegocio() {
  const n = B.negocios.get(B.abierto);
  if (!n) { cerrarNegocio(); return; }
  const e = estadoDe(n), wa = n.whatsapp ? 'https://wa.me/' + n.whatsapp : '';
  $('#dnAv').innerHTML = avNegocio(n, 'av-lg');
  ponerTexto($('#dnNombre'), n.nombre);
  $('#dnSub').textContent = [n.categoria, n.sector].filter(Boolean).join(' · ');
  morph($('#dnPills'), `<span class="pill" style="--c:${e.color}" data-k="dnp-e"><span class="dot"></span>${esc(e.nombre)}</span><span class="pill" data-k="dnp-z">${ic('pin')}${esc(lugarDe(n))}</span>${n.verificar ? '<span class="tag soon" data-k="dnp-v">Datos por verificar</span>' : ''}${n.bajaCorreo ? '<span class="tag" data-k="dnp-b" style="color:var(--danger)">Se dio de baja del correo</span>' : ''}`, { animar: false });
  const acc = [
    /^\d{8,15}$/.test(n.whatsapp || '') ? `<a class="btn btn-sm" href="${esc(wa)}" target="_blank" rel="noopener noreferrer" data-k="dna-wa">${ic('chat')}WhatsApp</a>` : '',
    n.email ? `<a class="btn btn-sm" href="${esc(enlaceGmail(n.email, '', ''))}" target="_blank" rel="noopener noreferrer" data-k="dna-co">${ic('correo')}Correo</a>` : '',
    /^https:\/\//i.test(n.web || '') ? `<a class="btn btn-sm" href="${esc(n.web)}" target="_blank" rel="noopener noreferrer" data-k="dna-web">${ic('mundo')}Web</a>` : '',
    n.instagram ? `<a class="btn btn-sm" href="https://www.instagram.com/${encodeURIComponent(n.instagram)}/" target="_blank" rel="noopener noreferrer" data-k="dna-ig">${ic('camara')}Instagram</a>` : '',
    /^https:\/\//i.test(n.facebook || '') ? `<a class="btn btn-sm" href="${esc(n.facebook)}" target="_blank" rel="noopener noreferrer" data-k="dna-fb">${ic('users')}Facebook</a>` : '',
  ].join('');
  morph($('#dnAcciones'), acc || '<p class="muted" data-k="dna-0" style="margin:0;font-size:12.5px">Este negocio no tiene datos de contacto. Búscalo en Google o en sus redes.</p>', { animar: false });
  const tels = n.telefonos.map(d => `<span class="bd-tel">${esc(verTelefono(d))}${d === n.whatsapp ? ` <span class="tag" style="color:var(--ok)">WhatsApp</span>` : esMovil(d) ? '' : ' <span class="muted">fijo</span>'}</span>`).join('');
  const datos = `<section class="caja" data-k="dn-datos"><h3 class="sec-t">Datos del negocio</h3><dl class="bd-datos">
    ${filaDato('Dirección', esc(n.direccion))}
    ${filaDato('Teléfono', tels || esc(n.telefono), n.telefonos[0] ? botonCopiar(verTelefono(n.telefonos[0]), 'el teléfono') : '')}
    ${n.whatsapp && !n.telefonos.includes(n.whatsapp) ? filaDato('WhatsApp', esc(verTelefono(n.whatsapp)), botonCopiar(verTelefono(n.whatsapp), 'el WhatsApp')) : ''}
    ${filaDato('Correo', esc(n.email), n.email ? botonCopiar(n.email, 'el correo') : '')}
    ${filaDato('Web', n.web ? enlaceSeguro(n.web) : '')}
    ${filaDato('Instagram', n.instagram ? enlaceSeguro('https://www.instagram.com/' + encodeURIComponent(n.instagram) + '/', '@' + n.instagram) : '')}
    ${filaDato('Otras redes', esc(n.otras))}
    ${filaDato('Localidad', esc([n.localidad, (PA[n.pais] || {}).nombre].filter(Boolean).join(', ')))}
    ${filaDato('Fuente', n.fuente ? (/^https?:\/\//i.test(n.fuente) ? enlaceSeguro(urlWeb(n.fuente) || n.fuente, 'Ver la fuente') : esc(n.fuente)) : '')}
    ${filaDato('Nota del archivo', esc(n.notasFuente))}
  </dl></section>`;
  const zonas = [...new Set([...B.negocios.values()].filter(x => x.localidad === n.localidad).map(x => x.zona).filter(Boolean))].sort((a, b) => a.localeCompare(b, 'es'));
  const seg = S.puedeEscribir ? `<section class="caja" data-k="dn-seg"><h3 class="sec-t">Seguimiento</h3>
    <div class="grid2"><label class="field"><span>Estado</span><select class="select" id="dnEstado">${ESTADOS_BD.map(x => `<option value="${x.id}"${x.id === (n.estado || 'nuevo') ? ' selected' : ''}>${esc(x.nombre)}</option>`).join('')}</select></label>
    <label class="field"><span>Zona</span><select class="select" id="dnZona"><option value="">Sin zona definida</option>${zonas.map(z => `<option${z === n.zona ? ' selected' : ''}>${esc(z)}</option>`).join('')}</select></label></div>
    <label class="field"><span>Notas del equipo</span><textarea class="textarea" id="dnNotas" maxlength="2000" placeholder="Qué dijo, a quién preguntar, mejor hora…">${esc(n.notas || '')}</textarea></label>
    <div class="row" style="justify-content:space-between"><span class="row" style="gap:6px"><button type="button" class="btn btn-sm" data-accion="bd-contactado">${ic('check')}Lo contacté hoy</button>${n.respuesta ? '' : `<button type="button" class="btn btn-sm" data-accion="bd-respondio" title="Pasa a Prospectos">${ic('respuesta')}Respondió</button>`}</span><button type="button" class="btn btn-sm btn-ink" data-accion="bd-guardar-negocio">Guardar</button></div>
  </section>` : '';
  const env = B.envNeg;
  const resp = n.respuesta ? `<section class="caja bd-respuesta" data-k="dn-resp"><h3 class="sec-t">${ic('respuesta')}Respondió <span class="n">${esc(fmtRel(Number(n.respuesta)))}</span></h3>${n.respuestaTexto ? `<blockquote class="bd-cita">${esc(n.respuestaTexto)}</blockquote>` : ''}<p class="muted" style="margin:0;font-size:12px">${esc(viaRespuesta(n))}. Está en Prospectos.</p></section>` : '';
  const hist = `<section class="caja" data-k="dn-hist"><h3 class="sec-t">Campañas <span class="n">${env ? env.length : ''}</span></h3><ul class="mini">${env == null ? '<li class="vacio">Cargando…</li>' : env.length ? env.sort((a, b) => (b.fecha || 0) - (a.fecha || 0)).map(v => { const c = B.campanas.get(v.campanaId); return `<li style="cursor:default"><span class="tx"><b>${esc(c ? c.nombre : 'Campaña borrada')}</b><span class="sub">${esc(v.respuesta ? 'Respondió' : v.estado === 'enviado' ? 'Enviado' : v.estado === 'baja' ? 'Pidió no recibir más' : v.estado === 'error' ? 'No se pudo enviar' : 'Saltado')} · ${esc(fmtRel(Number(v.respuesta || v.fecha)))}</span></span></li>`; }).join('') : '<li class="vacio">Aún no le hemos enviado campañas.</li>'}</ul>${n.ultimoContacto ? `<p class="muted" style="margin:0;font-size:12px">Último contacto: ${esc(fmtRel(Number(n.ultimoContacto)))}.</p>` : ''}</section>`;
  const cli = n.clienteId && C.clientes.has(n.clienteId)
    ? `<section class="caja" data-k="dn-cli"><p class="nota-cli" style="margin:0">Este negocio ya es cliente.</p><button type="button" class="btn btn-sm" data-accion="bd-ver-cliente">${ic('users')}Ver su ficha</button></section>`
    : S.puedeEscribir ? `<section class="caja" data-k="dn-cli"><p class="nota-cli" style="margin:0">Si respondió y quieres darle seguimiento, pásalo a Clientes: llega con sus datos y queda vinculado.</p><button type="button" class="btn btn-sm btn-ink" data-accion="bd-a-cliente">${ic('plus')}Pasar a Clientes</button></section>` : '';
  const k = n.id + '|' + S.puedeEscribir;
  const panel = $('#dnPanel');
  if (panel._k !== k) { panel._k = k; panel.innerHTML = resp + datos + seg + hist + cli; return; }
  const vr = panel.querySelector('[data-k="dn-resp"]');
  if (vr) { if (resp) vr.outerHTML = resp; else vr.remove(); } else if (resp) panel.insertAdjacentHTML('afterbegin', resp);
  const br = panel.querySelector('[data-accion="bd-respondio"]'); if (br && n.respuesta) br.remove();
  /* Repintar sin tocar lo que se está escribiendo */
  const viejo = panel.querySelector('[data-k="dn-datos"]'); if (viejo) viejo.outerHTML = datos;
  const h = panel.querySelector('[data-k="dn-hist"]'); if (h) h.outerHTML = hist;
  const c = panel.querySelector('[data-k="dn-cli"]'); if (c) c.outerHTML = cli || '<span data-k="dn-cli" hidden></span>';
  const es = $('#dnEstado'); if (es && document.activeElement !== es && !es._sucio) es.value = n.estado || 'nuevo';
}
async function guardarNegocio() {
  const n = B.negocios.get(B.abierto); if (!n) return;
  const campos = { estado: $('#dnEstado').value, zona: $('#dnZona').value, notas: $('#dnNotas').value.trim() };
  if (!campos.zona) delete campos.zona;
  const ok = await BD.guardarEstado(n.id, campos);
  if (ok) { Object.assign(n, campos); $('#dnEstado')._sucio = false; toast('Guardado.'); pintar(); pintarNegocio(); }
}
async function pasarACliente(nid, abrir = true) {
  const n = B.negocios.get(nid || B.abierto); if (!n || (n.clienteId && C.clientes.has(n.clienteId))) return null;
  const datos = {
    nombre: n.nombre.slice(0, 160), contacto: '', cargo: '', telefono: n.whatsapp ? verTelefono(n.whatsapp) : n.telefonos[0] ? verTelefono(n.telefonos[0]) : '', correo: n.email || '',
    pais: PA[n.pais] ? n.pais : 'ES', ciudad: [n.zona, n.localidad].filter(Boolean).join(', ').slice(0, 80), empresaVdn: 'value', tipo: 'prospecto', sector: sectorCrm(n), origen: 'base',
    encargado: S.yo, web: n.web || '', notas: [`Llegó desde la base de datos (${[n.localidad, n.zona].filter(Boolean).join(' · ')}).`, n.categoria ? 'Tipo de negocio: ' + n.categoria + '.' : '', n.direccion ? 'Dirección: ' + n.direccion + '.' : '', n.instagram ? 'Instagram: @' + n.instagram : '', n.notas || ''].filter(Boolean).join('\n').slice(0, 2000),
  };
  const id = await CRM.crear('clientes', datos);
  if (!id) return null;
  await BD.guardarEstado(n.id, { estado: 'cliente', clienteId: id });
  Object.assign(n, { estado: 'cliente', clienteId: id });
  if (!abrir) return id;
  C.espera = { id, t: Date.now() };
  toast(`${n.nombre} ya está en Clientes.`);
  cerrarNegocio();
  irACliente(id);
  return id;
}

/* ---------------------------------------------------------------- importar Excel o CSV */
async function leerXlsx(file) {
  const z = await leerZip(file);
  const texto = async (nombre) => { const e = z.entradas.find(x => x.nombre.replace(/^\/+/, '') === nombre); return e ? new TextDecoder('utf-8').decode(await extraerZip(z, e)) : null; };
  const xml = (t) => new DOMParser().parseFromString(t, 'application/xml');
  const tags = (d, n) => Array.from(d.getElementsByTagNameNS('*', n));
  const wbTxt = await texto('xl/workbook.xml');
  if (!wbTxt) throw new Error('Ese archivo no es un Excel (.xlsx) válido.');
  const rels = {}, relTxt = await texto('xl/_rels/workbook.xml.rels');
  if (relTxt) for (const r of tags(xml(relTxt), 'Relationship')) rels[r.getAttribute('Id')] = r.getAttribute('Target');
  const compartidos = [], ssTxt = await texto('xl/sharedStrings.xml');
  if (ssTxt) for (const si of tags(xml(ssTxt), 'si')) {
    let t = '';
    for (const nodo of si.childNodes) { if (nodo.localName === 't') t += nodo.textContent; else if (nodo.localName === 'r') for (const x of nodo.childNodes) if (x.localName === 't') t += x.textContent; }
    compartidos.push(t);
  }
  const col = (ref) => { let c = 0; for (const ch of String(ref).replace(/\d+/g, '')) c = c * 26 + (ch.charCodeAt(0) - 64); return c - 1; };
  const hojas = [];
  for (const h of tags(xml(wbTxt), 'sheet')) {
    const rid = h.getAttribute('r:id') || h.getAttributeNS('http://schemas.openxmlformats.org/officeDocument/2006/relationships', 'id');
    let ruta = rels[rid] || '';
    ruta = ruta.startsWith('/') ? ruta.slice(1) : 'xl/' + ruta.replace(/^\.\//, '');
    const t = await texto(ruta); if (!t) continue;
    const filas = [];
    for (const r of tags(xml(t), 'row')) {
      const fila = []; let i = 0;
      for (const c of Array.from(r.childNodes).filter(x => x.localName === 'c')) {
        const ref = c.getAttribute('r'); if (ref) i = col(ref);
        const tipo = c.getAttribute('t'), v = Array.from(c.childNodes).find(x => x.localName === 'v');
        let val = '';
        if (tipo === 's') val = compartidos[Number(v && v.textContent)] || '';
        else if (tipo === 'inlineStr') { const is = Array.from(c.childNodes).find(x => x.localName === 'is'); val = is ? tags(is, 't').map(x => x.textContent).join('') : ''; }
        else if (tipo === 'b') val = v && v.textContent === '1' ? 'Sí' : 'No';
        else if (tipo === 'e') val = '';
        else val = v ? v.textContent : '';
        fila[i] = val; i++;
      }
      for (let k = 0; k < fila.length; k++) if (fila[k] == null) fila[k] = '';
      filas.push(fila);
    }
    hojas.push({ nombre: h.getAttribute('name') || 'Hoja', filas: filas.filter(f => f.some(x => String(x).trim())) });
  }
  if (!hojas.length) throw new Error('No encontré hojas con datos en ese Excel.');
  return hojas;
}
async function leerTabla(file) {
  const nombre = String(file.name || '');
  if (/\.(csv|txt|tsv)$/i.test(nombre) || /^text\//.test(file.type || '')) return [{ nombre: 'CSV', filas: leerCsv(decodificar(new Uint8Array(await file.arrayBuffer()))) }];
  if (/\.xls$/i.test(nombre)) throw new Error('Ese archivo es de Excel antiguo (.xls). Ábrelo en Excel y guárdalo como .xlsx o .csv.');
  if (/\.(xlsx|xlsm)$/i.test(nombre) || /spreadsheetml/.test(file.type || '')) {
    if (typeof DecompressionStream === 'undefined') throw new Error('Este navegador no puede abrir archivos .xlsx. Actualízalo o guarda el archivo como .csv.');
    return leerXlsx(file);
  }
  throw new Error('Elige un archivo .xlsx o .csv.');
}
function reiniciarImp() {
  B.imp = null;
  $('#impPaso2').hidden = true; $('#impDrop').hidden = false; $('#impError').textContent = '';
  $('#impOk').disabled = true; $('#impOk').textContent = 'Importar';
  $('#impArchivo').value = '';
}
function abrirImportar() {
  if (!S.puedeEscribir) { toast('Solo tienes acceso de lectura en este panel.'); return; }
  reiniciarImp();
  const locs = [...new Set([...LOCALIDADES_BD.map(l => l.nombre), ...[...B.lotes.values()].map(l => l.localidad).filter(Boolean)])].sort((a, b) => a.localeCompare(b, 'es'));
  $('#impLocs').innerHTML = locs.map(l => `<option value="${esc(l)}"></option>`).join('');
  abrirModal('#mImportar');
}
async function cargarArchivoImp(file) {
  $('#impError').textContent = '';
  try {
    const hojas = await leerTabla(file);
    const mejor = hojas.map((h, i) => ({ i, ok: filaTitulos(h.filas) >= 0, n: h.filas.length })).sort((a, b) => (b.ok - a.ok) || (b.n - a.n))[0];
    B.imp = { archivo: file.name, hojas, hoja: mejor.i };
    prepararHojaImp(true);
    $('#impDrop').hidden = true; $('#impPaso2').hidden = false;
    cascada($$('#impPaso2 > *'), MOV.blurInSm, 0, CASCADA.items);
  } catch (e) { $('#impError').textContent = e.message || 'No se pudo leer el archivo.'; }
}
function prepararHojaImp(detectar) {
  const I = B.imp, h = I.hojas[I.hoja];
  I.titulos = Math.max(0, filaTitulos(h.filas));
  const cab = h.filas[I.titulos] || [];
  I.mapa = mapearColumnas(cab);
  if (detectar) {
    const filas = h.filas.slice(I.titulos + 1), dir = I.mapa.direccion;
    I.localidad = detectarLocalidad(I.archivo, dir != null ? filas.map(f => f[dir]) : []);
    I.pais = detectarPais(I.localidad, I.mapa.telefono != null ? filas.map(f => f[I.mapa.telefono]) : []);
  }
  $('#impNombre').textContent = I.archivo;
  $('#impHoja').innerHTML = I.hojas.map((x, i) => `<option value="${i}"${i === I.hoja ? ' selected' : ''}>${esc(x.nombre)} · ${Math.max(0, x.filas.length - 1)} filas</option>`).join('');
  $('#impHojaW').hidden = I.hojas.length < 2;
  $('#impPais').innerHTML = opciones(PAISES, I.pais);
  $('#impLocalidad').value = I.localidad || '';
  const op = (sel) => `<option value="">— No usar —</option>` + cab.map((c, i) => `<option value="${i}"${sel === i ? ' selected' : ''}>${esc(limpiarTx(c, 40) || 'Columna ' + (i + 1))}</option>`).join('');
  $('#impCols').innerHTML = CAMPOS_BD.map(c => `<label class="field"><span>${esc(c.nombre)}${c.id === 'nombre' ? ' *' : ''}</span><select class="select select-sm" data-campo-imp="${c.id}">${op(I.mapa[c.id])}</select></label>`).join('');
  resumenImp();
}
function resumenImp() {
  const I = B.imp; if (!I) return;
  const h = I.hojas[I.hoja];
  I.localidad = limpiarTx($('#impLocalidad').value, 80); I.pais = $('#impPais').value;
  const err = $('#impError'); err.textContent = '';
  if (I.mapa.nombre == null) { $('#impRes').innerHTML = '<p class="mm-aviso">Elige qué columna tiene el nombre del negocio.</p>'; $('#impOk').disabled = true; return; }
  const r = negociosDeFilas(h.filas.slice(I.titulos + 1), I.mapa, { localidad: I.localidad, pais: I.pais });
  I.negocios = r.negocios;
  const ns = r.negocios, ya = ns.filter(n => B.negocios.has(n.id)).length;
  const zonas = [...contarPor(ns, n => n.zona || '')].sort((a, b) => (a[0] === '') - (b[0] === '') || b[1] - a[1]);
  const c = (f) => ns.filter(f).length;
  const repetido = [...B.lotes.values()].filter(l => l.nombre === I.archivo && (l.localidad || '') === I.localidad);
  I.reemplazar = repetido.map(l => l.id);
  $('#impRes').innerHTML = `<div class="stats3 imp-stats">
      <div class="stat"><span class="l">Negocios</span><b>${ns.length}</b></div>
      <div class="stat"><span class="l">Con WhatsApp</span><b>${c(n => n.whatsapp)}</b></div>
      <div class="stat"><span class="l">Con correo</span><b>${c(n => n.email)}</b></div>
    </div>
    <p class="muted imp-det">${c(n => n.telefonos.length)} con teléfono · ${c(n => n.web)} con web · ${c(n => n.instagram)} con Instagram${r.sinNombre ? ` · ${r.sinNombre} filas sin nombre (no se importan)` : ''}${c(n => n.verificar) ? ` · ${c(n => n.verificar)} con datos por verificar` : ''}</p>
    ${zonas.length && !(zonas.length === 1 && !zonas[0][0]) ? `<div class="imp-zonas">${zonas.map(([z, k]) => `<span class="pill">${ic('pin')}${esc(z || 'Sin zona')} · ${k}</span>`).join('')}</div>` : `<p class="muted imp-det">No reconocí zonas en las direcciones. Podrás asignarlas en cada negocio.</p>`}
    ${ya ? `<p class="mm-aviso">${ya} ${ya === 1 ? 'negocio ya estaba' : 'negocios ya estaban'} en la base. Se actualizan sus datos y se conservan su estado y sus notas.</p>` : ''}`;
  if (!I.localidad) err.textContent = 'Escribe la localidad de estos negocios.';
  $('#impOk').disabled = !ns.length || !I.localidad;
  $('#impOk').textContent = ns.length ? `Importar ${ns.length} ${ns.length === 1 ? 'negocio' : 'negocios'}` : 'Importar';
}
async function importarAhora(e) {
  e.preventDefault();
  const I = B.imp; if (!I || !I.negocios || !I.negocios.length || !I.localidad) return;
  const b = $('#impOk'); b.disabled = true;
  const ns = I.negocios.map(n => Object.assign({}, n, { localidad: n.localidad || I.localidad, pais: I.pais }));
  const ya = ns.filter(n => B.negocios.has(n.id)).length;
  b.textContent = 'Guardando…';
  const id = await BD.importar({ nombre: I.archivo, localidad: I.localidad, pais: I.pais, nuevos: ns.length - ya, actualizados: ya }, ns, I.reemplazar, (k, t) => { b.textContent = `Guardando… ${Math.round(k / t * 100)} %`; });
  if (!id) { b.disabled = false; b.textContent = 'Reintentar'; return; }
  cerrarModal('#mImportar');
  B.filtro = { q: '', loc: 'L:' + I.localidad, sector: '', cat: '', estado: '', chips: new Set() };
  $('#bdBuscar').value = '';
  toast(`Listo: ${ns.length} negocios de ${I.localidad}${ya ? ` (${ya} actualizados)` : ''}.`);
  if (C.seccion !== 'base') irRuta('base');
  pintar();
}

/* ---------------------------------------------------------------- campañas */
function plantillasBd(canal) {
  const propias = C.plantillas.filter(p => !p.canal || p.canal === 'ambos' || p.canal === canal);
  return [...PLANTILLAS_BD.filter(p => p.canal === 'ambos' || p.canal === canal), ...propias];
}
function abrirCampana(canal, sel) {
  if (!S.puedeEscribir) { toast('Solo tienes acceso de lectura en este panel.'); return; }
  if (!B.negocios.size) { toast('Primero importa negocios a la base.'); return; }
  const lista = sel ? selLista() : negociosFiltrados();
  B.cp = { canal: canal || 'whatsapp', via: 'panel', lista, sel: !!sel, texto: sel ? `Selección de ${lista.length} ${lista.length === 1 ? 'negocio' : 'negocios'}` : textoFiltro() };
  $('#cpRecientes').checked = true;
  $('#cpEmpresa').innerHTML = opciones(EMPRESAS_VDN, 'value');
  $('#cpError').textContent = '';
  pintarCanalCp(true);
  abrirModal('#mCampana');
  requestAnimationFrame(() => moverIndicador($('#cpCanal'), $('#cpCanal [aria-pressed="true"]'), false));
}
function destCp() {
  const P = B.cp, d = destinatarios(P.lista, P.canal);
  const recientes = d.ok.filter(n => contactadoReciente(n));
  const ok = $('#cpRecientes').checked ? d.ok.filter(n => !contactadoReciente(n)) : d.ok;
  return { ok, fuera: d.fuera, recientes: recientes.length };
}
function pintarCanalCp(nuevo) {
  const P = B.cp, mc = P.via === 'manychat';
  $$('#cpCanal [data-canal-cp]').forEach(b => b.setAttribute('aria-pressed', String(mc ? b.dataset.canalCp === 'manychat' : b.dataset.canalCp === P.canal)));
  moverIndicador($('#cpCanal'), $('#cpCanal [aria-pressed="true"]'), !nuevo);
  $('#cpMensaje').hidden = mc;
  pintarMcCp();
  $('#cpAsuntoW').hidden = P.canal !== 'correo' || mc;
  const pls = plantillasBd(P.canal);
  $('#cpPlantilla').innerHTML = pls.map(p => `<option value="${esc(p.id)}">${esc(p.nombre)}${PLANTILLAS_BD.some(x => x.id === p.id) ? '' : ' (tuya)'}</option>`).join('');
  const pl = pls[0];
  $('#cpTexto').value = pl ? pl.texto : ''; $('#cpAsunto').value = pl ? pl.asunto || '' : '';
  $('#cpNombre').value = `${mc ? 'ManyChat · ' : ''}${P.canal === 'whatsapp' ? 'WhatsApp' : 'Correo'} · ${P.sel ? P.texto : textoFiltro(P.canal === 'whatsapp' ? 'wa' : 'correo')} · ${new Date().toLocaleDateString('es-CO', { day: 'numeric', month: 'short' })}`.slice(0, 120);
  $('#cpVars').innerHTML = 'Variables: ' + VARIABLES_BD.map(v => `<button type="button" data-var-bd="${v}">${v}</button>`).join('');
  $('#cpNota').innerHTML = mc ? notaMcCp()
    : P.canal === 'whatsapp' ? 'Se abre WhatsApp con el mensaje listo para cada negocio. Tú lo envías y pasas al siguiente. Solo se incluyen móviles.'
    : (BD_X.correoAuto() ? BD_X.notaCorreo() : 'Se abre un borrador en Gmail u Outlook para cada negocio. Tú lo envías y pasas al siguiente.');
  actualizarCp();
}
function actualizarCp() {
  const P = B.cp; if (!P) return;
  const d = destCp(), f = d.fuera;
  const fuera = [f.baja ? `${f.baja} No contactar` : '', f.cliente ? `${f.cliente} ya ${f.cliente === 1 ? 'es cliente' : 'son clientes'}` : '', f.descartado ? `${f.descartado} no ${f.descartado === 1 ? 'interesado' : 'interesados'}` : '', f.sin ? `${f.sin} sin ${P.canal === 'whatsapp' ? 'móvil' : 'correo'}` : '', f.repetido ? `${f.repetido} con ${P.canal === 'whatsapp' ? 'el móvil' : 'el correo'} repetido` : ''].filter(Boolean);
  $('#cpDest').innerHTML = `<div class="row" style="justify-content:space-between;gap:8px"><b class="cp-n">${d.ok.length} ${d.ok.length === 1 ? 'negocio' : 'negocios'}</b><span class="muted" style="font-size:12.5px">${esc(P.texto)}</span></div>
    ${d.ok.length ? `<p class="muted cp-nombres">${esc(d.ok.slice(0, 4).map(n => n.nombre).join(', '))}${d.ok.length > 4 ? ` y ${d.ok.length - 4} más` : ''}.</p>` : ''}
    ${fuera.length ? `<p class="muted cp-nombres">No se incluyen: ${esc(fuera.join(', '))}.</p>` : ''}
    ${d.ok.length > MAX_DEST ? `<p class="mm-aviso">Una campaña llega a ${MAX_DEST} negocios como máximo. Filtra un poco más.</p>` : ''}`;
  $('#cpRecientesN').textContent = d.recientes ? `(${d.recientes})` : '';
  const primero = d.ok[0];
  const ctx = { yo: miNombre(), equipo: equipoBd($('#cpEmpresa').value) };
  $('#cpPrevN').textContent = primero ? primero.nombre : '—';
  const asunto = P.canal === 'correo' ? rellenarBd($('#cpAsunto').value, primero || { nombre: '' }, ctx) : '';
  $('#cpPrev').textContent = primero ? (asunto ? 'Asunto: ' + asunto + '\n\n' : '') + rellenarBd($('#cpTexto').value, primero, ctx) : 'No hay negocios a los que enviar con este filtro.';
  const mc = P.via === 'manychat', mcOk = !mc || mcListo(P.canal);
  const raras = mc ? null : ($('#cpTexto').value + ' ' + $('#cpAsunto').value).match(/\{(proyecto|enlace)\}/g);
  $('#cpError').textContent = raras ? `${[...new Set(raras)].join(' y ')} no ${raras.length > 1 ? 'aplican' : 'aplica'} en la base de datos: quítalo del mensaje.` : '';
  $('#cpOk').disabled = !d.ok.length || d.ok.length > MAX_DEST || !!raras || !mcOk;
  const auto = mc || (P.canal === 'correo' && BD_X.correoAuto());
  const verbo = mc ? 'Crear y enviar por ManyChat' : auto ? 'Crear y enviar' : 'Crear y empezar';
  $('#cpOk').textContent = d.ok.length ? `${verbo} (${d.ok.length})` : verbo;
}
async function crearCampana(e) {
  e.preventDefault();
  const P = B.cp; if (!P) return;
  const d = destCp();
  const mc = P.via === 'manychat', flujo = mc ? mcListo(P.canal) : null;
  const texto = mc ? 'Flujo de ManyChat: ' + flujo : $('#cpTexto').value.trim(), asunto = mc ? '' : $('#cpAsunto').value.trim(), nombre = limpiarTx($('#cpNombre').value, 120) || 'Campaña';
  if (mc && !flujo) return;
  if (!texto) { $('#cpError').textContent = 'Escribe el mensaje.'; return; }
  if (P.canal === 'correo' && !mc && !asunto) { $('#cpError').textContent = 'Escribe el asunto del correo.'; return; }
  if (!d.ok.length || d.ok.length > MAX_DEST) return;
  const b = $('#cpOk'); b.disabled = true;
  const ahora = Date.now();
  const id = await BD.crearCampana({ nombre, canal: P.canal, via: mc ? 'manychat' : 'panel', empresaVdn: $('#cpEmpresa').value, asunto: P.canal === 'correo' ? asunto : '', texto, filtro: P.texto, destinatarios: d.ok.map(n => ({ n: n.id, d: P.canal === 'whatsapp' ? n.whatsapp : n.email })), total: d.ok.length, enviados: 0, saltados: 0, estado: 'activa', creada: ahora, actualizado: ahora, por: S.yo });
  b.disabled = false;
  if (!id) return;
  cerrarModal('#mCampana');
  if (P.sel) { B.sel.clear(); pintar(); }
  B.cp = null;
  if (BD_X.trasCrear) BD_X.trasCrear(id);
  setTimeout(() => abrirEnvio(id), 260);
}

/* ---------------------------------------------------------------- envío guiado */
function abrirEnvio(id) {
  if (B.run && B.run.id !== id) cerrarRun();
  if (!B.run) {
    B.run = { id, envios: null, actual: null, unsub: null, textos: {} };
    B.run.unsub = BD.envios(id, (l) => { if (!B.run || B.run.id !== id) return; B.run.envios = new Map((l || []).map(v => [v.negocioId, v])); if (!B.run.actual) B.run.actual = siguientePendiente(); pintarEnvio(); });
  }
  pintarEnvio();
  if ($('#mEnvio').hidden) abrirModal('#mEnvio');
}
function cerrarRun() { if (B.run && B.run.unsub) B.run.unsub(); B.run = null; }
function cerrarEnvio() { cerrarModal('#mEnvio'); setTimeout(() => { if ($('#mEnvio').hidden) cerrarRun(); }, 400); }
function estadoEnvio(nid) { const v = B.run && B.run.envios && B.run.envios.get(nid); return v ? v.estado : 'pendiente'; }
function siguientePendiente(desde) {
  const c = B.campanas.get(B.run && B.run.id); if (!c || !B.run.envios) return null;
  const ds = c.destinatarios || [];
  const i0 = desde ? Math.max(0, ds.findIndex(x => x.n === desde)) : 0;
  for (let k = 0; k < ds.length; k++) { const x = ds[(i0 + k) % ds.length]; if (estadoEnvio(x.n) === 'pendiente') return x.n; }
  return null;
}
function cuentasRun(c) {
  let env = 0, sal = 0, pend = 0, err = 0;
  for (const x of c.destinatarios || []) { const e = estadoEnvio(x.n); if (e === 'enviado') env++; else if (e === 'pendiente') pend++; else if (e === 'error') err++; else sal++; }
  return { env, sal, pend, err, total: (c.destinatarios || []).length };
}
function textoPara(c, n) { return B.run.textos[n.id] != null ? B.run.textos[n.id] : rellenarBd(c.texto, n, { yo: miNombre(), equipo: equipoBd(c.empresaVdn) }); }
function asuntoPara(c, n) { return rellenarBd(c.asunto, n, { yo: miNombre(), equipo: equipoBd(c.empresaVdn) }); }
function enlaceEnvio(c, n, tipo) {
  const t = textoPara(c, n);
  if (c.canal === 'whatsapp') return 'https://wa.me/' + n.whatsapp + '?text=' + encodeURIComponent(t);
  return tipo === 'outlook' ? enlaceOutlook(n.email, asuntoPara(c, n), t) : enlaceGmail(n.email, asuntoPara(c, n), t);
}
function pintarEnvio() {
  const R = B.run; if (!R) return;
  const c = B.campanas.get(R.id), cuerpo = $('#enCuerpo'), pie = $('#enPie');
  if (!c) { R.pintado = null; cuerpo.innerHTML = '<p class="empty-small">Esta campaña ya no existe.</p>'; pie.innerHTML = '<button type="button" class="btn" data-cerrar>Cerrar</button>'; return; }
  ponerTexto($('#mEnvioT'), c.nombre);
  if (!R.envios) { R.pintado = null; cuerpo.innerHTML = '<div class="skel" style="height:160px"></div>'; pie.innerHTML = ''; return; }
  const k = cuentasRun(c), pct = k.total ? Math.round((k.total - k.pend) / k.total * 100) : 100;
  const auto = c.canal === 'correo' && BD_X.correoAuto();
  const cab = `<div class="en-cab" data-k="en-cab"><div class="row" style="justify-content:space-between;gap:8px"><span class="pill" style="--c:${c.canal === 'whatsapp' ? 'var(--ok)' : 'var(--st-revision)'}">${ic(c.canal === 'whatsapp' ? 'chat' : 'correo')}${c.canal === 'whatsapp' ? 'WhatsApp' : 'Correo'}</span><span class="muted en-cuenta">${k.total - k.pend} de ${k.total}</span></div>
    <div class="bd-barra grande" role="progressbar" aria-valuemin="0" aria-valuemax="${k.total}" aria-valuenow="${k.total - k.pend}" aria-label="Progreso de la campaña"><i style="width:${pct}%"></i></div>
    <p class="muted en-det">${k.env} ${k.env === 1 ? 'enviado' : 'enviados'} · ${k.sal} ${k.sal === 1 ? 'saltado' : 'saltados'}${k.err ? ` · ${k.err} con error` : ''} · ${k.pend} por enviar</p></div>`;
  const n = R.actual && B.negocios.get(R.actual);
  if (BD_X.pintarRun && BD_X.pintarRun(c, k, cab, cuerpo, pie)) { R.pintado = null; return; }
  if (!k.pend || !n) {
    R.pintado = null;
    cuerpo.innerHTML = cab + `<section class="caja en-fin" data-k="en-fin"><h3>${k.pend ? 'Faltan negocios por revisar' : '¡Campaña terminada!'}</h3><p class="nota-cli">${k.env} ${k.env === 1 ? 'negocio recibió' : 'negocios recibieron'} el mensaje${k.sal ? ` y ${k.sal} ${k.sal === 1 ? 'quedó' : 'quedaron'} fuera` : ''}. Cuando alguien responda, ábrelo en la base y márcalo como «Interesado» o pásalo a Clientes.</p></section>` + listaEnvio(c);
    pie.innerHTML = `<button type="button" class="btn btn-danger btn-sm" data-accion="bd-borrar-campana" data-id="${esc(c.id)}" style="margin-right:auto">Borrar campaña</button><button type="button" class="btn btn-ink" data-cerrar>Cerrar</button>`;
    return;
  }
  const e = estadoEnvio(n.id), destino = c.canal === 'whatsapp' ? verTelefono(n.whatsapp) : n.email;
  if (R.pintado === n.id + '|' + e && cuerpo.querySelector('.en-actual')) {
    /* Mismo negocio y mismo estado: solo cambian el avance y la lista, así no se pierde lo que se está escribiendo. */
    const vc = cuerpo.querySelector('[data-k="en-cab"]'); if (vc) vc.outerHTML = cab;
    const vl = cuerpo.querySelector('[data-k="en-lista"]'); if (vl) vl.outerHTML = listaEnvio(c);
    return;
  }
  R.pintado = n.id + '|' + e;
  const html = cab + `<section class="caja en-actual" data-k="en-${esc(n.id)}">
      <div class="en-quien">${avNegocio(n)}<span><b>${esc(n.nombre)}</b><span class="sub">${esc([n.categoria, lugarDe(n)].filter(Boolean).join(' · '))}</span></span>${e !== 'pendiente' ? `<span class="pill" style="--c:var(--muted)">${esc(e === 'enviado' ? 'Ya enviado' : 'Saltado')}</span>` : ''}</div>
      <p class="en-dest">${ic(c.canal === 'whatsapp' ? 'chat' : 'correo')}${esc(destino)}</p>
      ${c.canal === 'correo' ? `<label class="field"><span>Asunto</span><input class="input" id="enAsunto" value="${esc(asuntoPara(c, n))}" readonly></label>` : ''}
      <label class="field"><span>Mensaje para ${esc(n.nombre)}</span><textarea class="textarea" id="enTexto" rows="7" maxlength="3000">${esc(textoPara(c, n))}</textarea></label>
      ${auto ? '' : `<p class="muted" style="margin:0;font-size:12px">${c.canal === 'whatsapp' ? 'Pulsa «Abrir WhatsApp», envía el mensaje allí y vuelve: pasamos al siguiente.' : 'Abre el borrador, envíalo y vuelve: pasamos al siguiente.'}</p>`}
    </section>` + listaEnvio(c);
  cuerpo.innerHTML = html;
  pie.innerHTML = `<button type="button" class="btn btn-ghost btn-sm" data-accion="bd-run-anterior" title="Anterior">${ic('volver')}<span class="btn-label">Anterior</span></button>
    <button type="button" class="btn btn-sm" data-accion="bd-run-baja" title="No volver a escribirle">No contactar</button>
    <button type="button" class="btn btn-sm" data-accion="bd-run-saltar">${ic('saltar')}Saltar</button>
    ${c.canal === 'whatsapp'
      ? `<a class="btn btn-ink" id="enAbrir" href="${esc(enlaceEnvio(c, n))}" target="_blank" rel="noopener noreferrer" data-accion="bd-run-enviado">${ic('chat')}Abrir WhatsApp</a>`
      : `<a class="btn btn-sm" href="${esc(enlaceEnvio(c, n, 'outlook'))}" target="_blank" rel="noopener noreferrer" data-accion="bd-run-enviado" id="enOutlook">Outlook</a><a class="btn btn-ink" id="enAbrir" href="${esc(enlaceEnvio(c, n, 'gmail'))}" target="_blank" rel="noopener noreferrer" data-accion="bd-run-enviado">${ic('correo')}Abrir en Gmail</a>`}`;
}
function listaEnvio(c) {
  const ds = c.destinatarios || [];
  const filas = ds.map(x => {
    const n = B.negocios.get(x.n), e = estadoEnvio(x.n), v = B.run && B.run.envios && B.run.envios.get(x.n);
    return `<li class="${x.n === (B.run && B.run.actual) ? 'actual' : ''}" data-accion="bd-run-ir" data-id="${esc(x.n)}"><span class="tx"><b>${esc(n ? n.nombre : 'Negocio borrado')}</b><span class="sub">${esc(c.canal === 'whatsapp' ? verTelefono(x.d) : x.d)}</span>${e === 'error' && v && v.error ? `<span class="env-err" title="${esc(v.error)}">${esc(v.error)}</span>` : ''}</span><span class="en-e e-${e}">${esc(e === 'enviado' ? 'Enviado' : e === 'pendiente' ? 'Pendiente' : e === 'baja' ? 'No contactar' : e === 'error' ? 'Error' : 'Saltado')}</span></li>`;
  }).join('');
  return `<details class="en-lista" data-k="en-lista"${B.run && B.run.verLista ? ' open' : ''}><summary>Ver los ${ds.length} destinatarios</summary><ul class="mini">${filas}</ul></details>`;
}
async function marcarRun(estado) {
  const R = B.run; if (!R) return;
  const c = B.campanas.get(R.id), nid = R.actual; if (!c || !nid) return;
  const x = (c.destinatarios || []).find(d => d.n === nid);
  const ok = await BD.marcarEnvio(R.id, nid, estado, x ? x.d : '');
  if (!ok) return;
  R.envios.set(nid, { negocioId: nid, campanaId: R.id, estado, fecha: Date.now(), por: S.yo });
  const n = B.negocios.get(nid);
  /* En el hosting el servidor ya anota el estado del negocio al marcar el envío. */
  if (n && estado === 'enviado') { const est = ['nuevo', '', undefined].includes(n.estado) ? { estado: 'contactado' } : {}; Object.assign(n, est, { ultimoContacto: Date.now() }); if (!BD_X.servidorMarca) BD.guardarEstado(nid, Object.assign(est, { ultimoContacto: Date.now() })); }
  if (n && estado === 'baja') { n.estado = 'baja'; if (!BD_X.servidorMarca) BD.guardarEstado(nid, { estado: 'baja' }); }
  R.actual = siguientePendiente(nid);
  const k = cuentasRun(c);
  BD.actualizarCampana(R.id, { enviados: k.env, saltados: k.sal + k.err, estado: k.pend ? 'activa' : 'terminada', actualizado: Date.now() });
  pintarEnvio();
  const nuevo = $('#enCuerpo .en-actual'); if (nuevo) MOV.blurInSm(nuevo, 0);
  pintar();
}

/* ---------------------------------------------------------------- exportar */
async function exportarBd(lista, prefijo) {
  lista = (lista || negociosFiltrados()).slice().sort(ordenNegocios);
  if (!lista.length) return;
  const fecha = (t) => (t ? new Date(Number(t)).toLocaleDateString('es-CO') : '');
  const filas = [['Negocio', 'Tipo de negocio', 'Sector', 'Localidad', 'Zona', 'Dirección', 'Teléfono', 'WhatsApp', 'Correo', 'Web', 'Instagram', 'Facebook', 'Estado', 'Último contacto', 'Respondió', 'Respuesta', 'Notas del equipo', 'Nota del archivo']];
  for (const n of lista) filas.push([n.nombre, n.categoria, n.sector, n.localidad, n.zona, n.direccion, n.telefono, n.whatsapp ? verTelefono(n.whatsapp) : '', n.email, n.web, n.instagram ? '@' + n.instagram : '', n.facebook, estadoDe(n).nombre, fecha(n.ultimoContacto), fecha(n.respuesta), n.respuestaTexto || '', n.notas || '', n.notasFuente || '']);
  const nombre = (prefijo || 'base') + '-' + nombreArchivo(prefijo ? 'negocios' : B.filtro.loc ? textoFiltro() : 'negocios') + '-' + hoyISO() + '.csv';
  await guardarArchivo(nombre, new Blob([csvDe(filas)], { type: 'text/csv' }));
}

/* ---------------------------------------------------------------- eventos */
const ACCIONES_BD = {
  'bd-importar': () => abrirImportar(),
  'bd-otro-archivo': () => { reiniciarImp(); requestAnimationFrame(() => MOV.blurInSm($('#impDrop'), 0)); },
  'bd-campana': (b) => abrirCampana(b.dataset.canalBd || 'whatsapp'),
  'bd-exportar': () => exportarBd(),
  'bd-respondio': async () => { const n = B.negocios.get(B.abierto); if (!n) return; if (await BD.marcarRespuesta(n.id, {})) { n.respuesta = Date.now(); n.respuestaVia = 'manual'; if (['nuevo', 'contactado', '', undefined].includes(n.estado)) n.estado = 'respondio'; toast(`${n.nombre} pasó a Prospectos.`); pintar(); pintarNegocio(); } },
  'bd-mas': () => { B.ver += 120; pintar(); },
  'bd-limpiar': () => { B.filtro = { q: '', loc: '', sector: '', cat: '', estado: '', chips: new Set() }; $('#bdBuscar').value = ''; B.ver = 120; pintar(); },
  'bd-guardar-negocio': () => guardarNegocio(),
  'bd-contactado': async () => { const n = B.negocios.get(B.abierto); if (!n) return; const est = ['nuevo', '', undefined].includes(n.estado) ? { estado: 'contactado' } : {}; const ok = await BD.guardarEstado(n.id, Object.assign(est, { ultimoContacto: Date.now() })); if (ok) { Object.assign(n, est, { ultimoContacto: Date.now() }); toast('Anotado: lo contactaste hoy.'); pintar(); pintarNegocio(); } },
  'bd-a-cliente': () => pasarACliente(),
  'bd-ver-cliente': () => { const n = B.negocios.get(B.abierto); if (!n || !n.clienteId) return; cerrarNegocio(); irACliente(n.clienteId); },
  'bd-borrar-lote': async (b) => {
    const l = B.lotes.get(b.dataset.id); if (!l) return;
    if (!b.dataset.seguro) { b.dataset.seguro = '1'; b.classList.add('btn-danger'); b.title = 'Pulsa otra vez para quitarla'; toast(`Pulsa otra vez para quitar «${l.nombre}» (${l.filas} negocios). Su estado y notas se conservan si lo vuelves a importar.`); setTimeout(() => { if (b.isConnected) { delete b.dataset.seguro; b.classList.remove('btn-danger'); } }, 4000); return; }
    if (await BD.borrarLote(l.id)) toast('Importación quitada.');
  },
  'bd-abrir-campana': (b) => abrirEnvio(b.dataset.id),
  'bd-borrar-campana': async (b) => {
    if (!b.dataset.seguro) { b.dataset.seguro = '1'; b.textContent = '¿Seguro? Pulsa otra vez'; setTimeout(() => { if (b.isConnected) { delete b.dataset.seguro; b.textContent = 'Borrar campaña'; } }, 4000); return; }
    const id = b.dataset.id; cerrarEnvio();
    if (await BD.borrarCampana(id)) toast('Campaña borrada. El estado de los negocios se conserva.');
  },
  'bd-run-enviado': () => { setTimeout(() => marcarRun('enviado'), 350); },
  'bd-run-saltar': () => marcarRun('saltado'),
  'bd-run-baja': () => marcarRun('baja'),
  'bd-run-anterior': () => {
    const R = B.run, c = R && B.campanas.get(R.id); if (!c) return;
    const ds = c.destinatarios || [], i = ds.findIndex(x => x.n === R.actual);
    const prev = ds[(i <= 0 ? ds.length : i) - 1]; if (prev) { R.actual = prev.n; pintarEnvio(); }
  },
  'bd-run-ir': (b) => { if (!B.run) return; B.run.actual = b.dataset.id; B.run.verLista = true; pintarEnvio(); },
  'bd-run-pendiente': async () => { const R = B.run; if (!R || !R.actual) return; if (await BD.marcarEnvio(R.id, R.actual, 'pendiente')) { R.envios.delete(R.actual); pintarEnvio(); } },
};
function bdClick(e, t) {
  if (t.closest('#mEnvio [data-cerrar]')) { cerrarEnvio(); return true; }
  const ac = t.closest('[data-accion]');
  if (ac && ACCIONES_BD[ac.dataset.accion]) {
    if (ac.tagName !== 'A') e.preventDefault();
    if (ac.disabled) return true;
    ACCIONES_BD[ac.dataset.accion](ac, e);
    return true;
  }
  const cs = t.closest('[data-sel-bd]');
  if (cs) { e.preventDefault(); const id = cs.dataset.selBd; if (B.sel.has(id)) B.sel.delete(id); else B.sel.add(id); pintar(); return true; }
  if (t.closest('[data-sel-todos]')) { e.preventDefault(); const l = negociosFiltrados(), todos = l.length && l.every(x => B.sel.has(x.id)); for (const x of l) { if (todos) B.sel.delete(x.id); else B.sel.add(x.id); } pintar(); return true; }
  const vi = t.closest('[data-vista-bd]');
  if (vi) { cambiarVistaBd(vi.dataset.vistaBd); return true; }
  const es = t.closest('[data-estado-sel]');
  if (es) { aplicarEstadoSel(es.dataset.estadoSel); return true; }
  if (!t.closest('#bdEstMenu, [data-accion="bd-estado-sel"]')) cerrarMenuEstados();
  const mcc = t.closest('[data-mc-canal]');
  if (mcc) { if (B.cp && B.cp.canal !== mcc.dataset.mcCanal) { B.cp.canal = mcc.dataset.mcCanal; pintarCanalCp(false); } return true; }
  const sub = t.closest('[data-sub]');
  if (sub) { const h = sub.dataset.sub === 'base' ? 'base' : 'clientes'; if (C.seccion !== h) irRuta(hashDe(h)); return true; }
  const ab = t.closest('[data-abrir-negocio]');
  if (ab) { abrirNegocio(ab.dataset.abrirNegocio); return true; }
  if (t.closest('[data-cerrar-negocio]')) { cerrarNegocio(); return true; }
  const ch = t.closest('[data-chip-bd]');
  if (ch) { const k = ch.dataset.chipBd; if (B.filtro.chips.has(k)) B.filtro.chips.delete(k); else B.filtro.chips.add(k); B.ver = 120; pintar(); return true; }
  const kp = t.closest('[data-kpi-bd]');
  if (kp) {
    const k = kp.dataset.kpiBd, f = B.filtro;
    if (k === 'todos') ACCIONES_BD['bd-limpiar']();
    else if (k === 'contactados') { f.estado = f.estado === 'contactados' ? '' : 'contactados'; pintar(); }
    else { if (f.chips.has(k)) f.chips.delete(k); else f.chips.add(k); pintar(); }
    return true;
  }
  if (bdClickVistas(e, t)) return true;
  const cn = t.closest('#cpCanal [data-canal-cp]');
  if (cn) {
    if (!B.cp) return true;
    const v = cn.dataset.canalCp;
    if (v === 'manychat') { if (B.cp.via !== 'manychat') { B.cp.via = 'manychat'; const m = BD_X.manychat(); if (m && !m[B.cp.canal]) B.cp.canal = m.whatsapp ? 'whatsapp' : 'correo'; pintarCanalCp(false); } }
    else if (B.cp.canal !== v || B.cp.via !== 'panel') { B.cp.canal = v; B.cp.via = 'panel'; pintarCanalCp(false); }
    return true;
  }
  const vr = t.closest('[data-var-bd]');
  if (vr) { const el = document.activeElement === $('#cpAsunto') ? $('#cpAsunto') : $('#cpTexto'); const a = el.selectionStart ?? el.value.length, z = el.selectionEnd ?? a; el.setRangeText(vr.dataset.varBd, a, z, 'end'); el.focus(); actualizarCp(); return true; }
  return false;
}
function bdChange(e, t) {
  const mapa = { bdLoc: 'loc', bdEstado: 'estado' };
  if (mapa[t.id]) { B.filtro[mapa[t.id]] = t.value; B.ver = 120; pintar(); return true; }
  if (t.id === 'bdTipo') {
    const v = t.value;
    if (v.startsWith('C:')) { const i = v.indexOf('|'); B.filtro.sector = v.slice(2, i); B.filtro.cat = v.slice(i + 1); }
    else { B.filtro.sector = v.startsWith('S:') ? v.slice(2) : ''; B.filtro.cat = ''; }
    B.ver = 120; pintar(); return true;
  }
  if (t.id === 'impHoja') { B.imp.hoja = Number(t.value); prepararHojaImp(false); return true; }
  if (t.matches('[data-campo-imp]')) { B.imp.mapa[t.dataset.campoImp] = t.value === '' ? null : Number(t.value); resumenImp(); return true; }
  if (t.id === 'impPais') { resumenImp(); return true; }
  if (t.id === 'cpPlantilla') { const p = plantillasBd(B.cp.canal).find(x => x.id === t.value); if (p) { $('#cpTexto').value = p.texto; $('#cpAsunto').value = p.asunto || ''; } actualizarCp(); return true; }
  if (t.id === 'cpRecientes' || t.id === 'cpEmpresa') { actualizarCp(); return true; }
  if (t.id === 'envCampana' || t.id === 'envEstado') { B.envFiltro[t.id === 'envCampana' ? 'campana' : 'estado'] = t.value; B.verEnv = 120; pintar(); return true; }
  if (t.id === 'proEstado') { B.proFiltro.estado = t.value; B.verPro = 120; pintar(); return true; }
  if (t.id === 'dnEstado') { t._sucio = true; return true; }
  return false;
}
function bdEscape() {
  if (!$('#bdEstMenu').hidden) { cerrarMenuEstados(); return true; }
  for (const id of ['mManychat', 'mEnvio', 'mCampana', 'mImportar']) { const m = $('#' + id); if (m && !m.hidden && !m._cerrando) { if (id === 'mEnvio') cerrarEnvio(); else cerrarModal('#' + id); return true; } }
  if (B.abierto && !$('#dNegocio').hidden) { cerrarNegocio(); return true; }
  return false;
}
function bdEnlazar() {
  let t0 = 0;
  if (vigiaIndicadores) ['#crm .sub-sec', '#base .sub-sec', '#cpCanal', '#bdVistas'].forEach(x => { const el = $(x); if (el) vigiaIndicadores.observe(el); });
  $('#bdBuscar').addEventListener('input', (e) => { clearTimeout(t0); const v = e.target.value; t0 = setTimeout(() => { B.filtro.q = v; B.ver = 120; pintar(); }, 120); });
  $('#envBuscar').addEventListener('input', (e) => { clearTimeout(t0); const v = e.target.value; t0 = setTimeout(() => { B.envFiltro.q = v; B.verEnv = 120; pintar(); }, 120); });
  $('#proBuscar').addEventListener('input', (e) => { clearTimeout(t0); const v = e.target.value; t0 = setTimeout(() => { B.proFiltro.q = v; B.verPro = 120; pintar(); }, 120); });
  $('#fImportar').addEventListener('submit', importarAhora);
  $('#fCampana').addEventListener('submit', crearCampana);
  $('#impArchivo').addEventListener('change', (e) => { const f = e.target.files && e.target.files[0]; if (f) cargarArchivoImp(f); });
  const drop = $('#impDrop');
  drop.addEventListener('dragover', (e) => { e.preventDefault(); drop.classList.add('over'); });
  drop.addEventListener('dragleave', () => drop.classList.remove('over'));
  drop.addEventListener('drop', (e) => { e.preventDefault(); drop.classList.remove('over'); const f = e.dataTransfer.files && e.dataTransfer.files[0]; if (f) cargarArchivoImp(f); });
  $('#impLocalidad').addEventListener('input', () => { clearTimeout(t0); t0 = setTimeout(resumenImp, 160); });
  for (const id of ['#cpTexto', '#cpAsunto']) $(id).addEventListener('input', () => actualizarCp());
  document.addEventListener('input', (e) => {
    if (e.target.id === 'enTexto' && B.run && B.run.actual) {
      B.run.textos[B.run.actual] = e.target.value;
      const c = B.campanas.get(B.run.id), n = B.negocios.get(B.run.actual);
      if (c && n) { const a = $('#enAbrir'); if (a) a.href = enlaceEnvio(c, n, 'gmail'); const o = $('#enOutlook'); if (o) o.href = enlaceEnvio(c, n, 'outlook'); }
    }
  });
  document.addEventListener('keydown', (e) => {
    if ((e.key === 'Enter' || e.key === ' ') && e.target.matches && e.target.matches('[data-abrir-negocio]')) { e.preventDefault(); abrirNegocio(e.target.dataset.abrirNegocio); }
  });
  /* La lista de destinatarios sigue abierta o cerrada aunque se repinte. */
  document.addEventListener('toggle', (e) => { if (e.target.matches && e.target.matches('.en-lista') && B.run) B.run.verLista = e.target.open; }, true);
  for (const s of ['#mImportar', '#mCampana', '#mEnvio']) { const m = $(s); m.addEventListener('click', (e) => { if (e.target === m) { if (s === '#mEnvio') cerrarEnvio(); else cerrarModal(s); } }); }
}
/* =====================================================================
   Base de datos: varios negocios a la vez, Envíos (todo lo enviado con su
   estado) y Prospectos (quienes respondieron). ManyChat: solo en el hosting.
   ===================================================================== */
Object.assign(ICONOS, {
  respuesta: '<path d="M9.5 8L5 12.2l4.5 4.3"/><path d="M5 12.2h9.2a4.8 4.8 0 0 1 4.8 4.8v1.5"/>',
  bot: '<rect x="4.5" y="8" width="15" height="11.5" rx="3.6"/><path d="M12 4.5V8M9.4 13.2h.01M14.6 13.2h.01M9.6 16.4h4.8"/>',
  estrella: '<path d="M12 3.9l2.4 5 5.5.7-4 3.8 1 5.4-4.9-2.7-4.9 2.7 1-5.4-4-3.8 5.5-.7z"/>',
});
const VIAS_RESP = { manychat: 'Respondió por ManyChat', correo: 'Respondió por correo', manual: 'Marcado a mano por el equipo' };
function viaRespuesta(n) { return VIAS_RESP[n.respuestaVia] || VIAS_RESP.manual; }
function respuestasDe(c) { return c.respuestas != null ? Number(c.respuestas) || 0 : [...B.envios.values()].filter(v => v.campanaId === c.id && v.respuesta).length; }
function selLista() { return [...B.sel].map(id => B.negocios.get(id)).filter(Boolean); }
/* La vista que se ve: mientras cargan los negocios (o si no hay), siempre Negocios. B.vista guarda la elegida. */
function vistaBd() { return B.listo && B.negocios.size ? B.vista : 'negocios'; }

/* ---------------------------------------------------------------- vistas: Negocios, Envíos, Prospectos */
function pintarVistasBd() {
  const seg = $('#bdVistas'); if (!seg) return;
  const v = vistaBd();
  seg.hidden = !B.listo || !B.negocios.size;
  for (const b of seg.querySelectorAll('[data-vista-bd]')) b.setAttribute('aria-pressed', String(b.dataset.vistaBd === v));
  $('#bdVNeg').hidden = v !== 'negocios';
  $('#bdVEnv').hidden = v !== 'envios';
  $('#bdVPro').hidden = v !== 'prospectos';
  const pros = [...B.negocios.values()].filter(n => n.respuesta), nuevos = pros.filter(n => n.estado === 'respondio').length;
  const bp = $('#bdNPro');
  bp.hidden = !pros.length;
  ponerTexto(bp, String(nuevos || pros.length));
  bp.classList.toggle('nuevo', nuevos > 0);
  bp.title = nuevos ? `${nuevos} por atender` : `${pros.length} ${pros.length === 1 ? 'prospecto' : 'prospectos'}`;
  if (seg.offsetParent !== null && seg._vista !== v) { moverIndicador(seg, seg.querySelector('[aria-pressed="true"]'), false); seg._vista = v; }
}
function cambiarVistaBd(v) {
  if (B.vista === v) return;
  const seg = $('#bdVistas');
  B.vista = v;
  cerrarMenuEstados();
  for (const b of seg.querySelectorAll('[data-vista-bd]')) b.setAttribute('aria-pressed', String(b.dataset.vistaBd === v));
  moverIndicador(seg, seg.querySelector('[aria-pressed="true"]'), !reducido());
  seg._vista = v;
  pintar();
  const cont = $(v === 'envios' ? '#bdVEnv' : v === 'prospectos' ? '#bdVPro' : '#bdVNeg');
  [...cont.children].filter(el => !el.hidden).forEach((el, i) => MOV.blurInSm(el, i * 0.035));
  /* La vista queda en la dirección (#envios, #prospectos), así se puede volver o compartir. */
  const h = v === 'negocios' ? 'base' : v;
  if (location.hash.slice(1) !== h) location.hash = h;
}
function kpiVistaHtml(k, attr, activo) {
  const anillo = k.pct != null ? `<svg class="kpi-ring" viewBox="0 0 36 36" aria-hidden="true"><circle class="pista" cx="18" cy="18" r="15.9155" pathLength="100"></circle><circle class="valor" cx="18" cy="18" r="15.9155" pathLength="100" stroke-dasharray="${k.pct} 100" data-pct="${k.pct}" opacity="${k.pct ? 1 : 0}"></circle></svg>` : '';
  return `<button type="button" class="kpi" style="--c:${k.color}" data-k="${attr}-${k.id}" data-${attr}="${k.id}" aria-pressed="${activo === k.id}" title="${esc(k.titulo)}">
    <span class="kpi-ic">${ic(k.icono)}</span>${anillo}
    <span class="kpi-l">${esc(k.nombre)}</span>
    <span class="kpi-n" data-num="${k.n}">${k.n.toLocaleString('es-CO')}</span>
    <span class="kpi-d">${esc(k.delta)}</span>
  </button>`;
}
const SKEL_KPI = [0, 1, 2, 3].map(i => `<div class="kpi-skel" data-k="vkpi-ph-${i}" aria-hidden="true"></div>`).join('');

/* ---------------------------------------------------------------- Envíos */
const EST_ENV = {
  pendiente: { nombre: 'Pendiente', color: 'var(--muted)' },
  sinresp: { nombre: 'Sin respuesta', color: 'var(--st-progreso)' },
  resp: { nombre: 'Respondió', color: 'var(--ok)' },
  error: { nombre: 'Error', color: 'var(--danger)' },
  baja: { nombre: 'No contactar', color: 'var(--danger)' },
  fuera: { nombre: 'Saltado', color: 'var(--muted)' },
};
function claseEnvio(v) {
  if (v.respuesta) return 'resp';
  if (v.estado === 'enviado') return 'sinresp';
  if (v.estado === 'error') return 'error';
  if (v.estado === 'pendiente' || v.estado === 'enviando') return 'pendiente';
  return v.estado === 'baja' ? 'baja' : 'fuera';
}
function enviosVista(sinEstado) {
  const f = B.envFiltro, q = normTxt(f.q.trim()), out = [];
  for (const v of BD.listaEnvios()) {
    if (f.campana && v.campanaId !== f.campana) continue;
    const k = claseEnvio(v);
    if (!sinEstado && f.estado && (f.estado === 'fuera' ? k !== 'fuera' && k !== 'baja' : k !== f.estado)) continue;
    if (q) { const n = B.negocios.get(v.negocioId), c = B.campanas.get(v.campanaId); if (!normTxt([n && n.nombre, v.destino, c && c.nombre].join(' ')).includes(q)) continue; }
    out.push(v);
  }
  return out.sort((a, b) => (b.respuesta || b.fecha || 0) - (a.respuesta || a.fecha || 0));
}
function kpisEnv(lista) {
  const k = contarPor(lista, claseEnvio), env = (k.get('sinresp') || 0) + (k.get('resp') || 0), resp = k.get('resp') || 0, pend = k.get('pendiente') || 0, err = k.get('error') || 0;
  const pct = env ? Math.round(resp / env * 100) : 0;
  return [
    { id: 'enviados', nombre: 'Enviados', n: env, color: 'var(--st-progreso)', icono: 'enviar', delta: `de ${lista.length.toLocaleString('es-CO')} destinatarios`, titulo: 'Todos los envíos' },
    { id: 'resp', nombre: 'Respondieron', n: resp, pct, color: 'var(--ok)', icono: 'respuesta', delta: env ? `${pct} % de los enviados` : 'Aún sin envíos', titulo: 'Solo los que respondieron' },
    { id: 'sinresp', nombre: 'Sin respuesta', n: env - resp, color: 'var(--st-ajustes)', icono: 'clock', delta: 'Enviados que aún no responden', titulo: 'Solo los que no han respondido' },
    { id: 'pendiente', nombre: 'Pendientes', n: pend, color: 'var(--muted)', icono: 'saltar', delta: err ? `${err} con error` : 'Por enviar', titulo: 'Solo los que faltan por enviar' },
  ];
}
function opcionesCampanaEnv() {
  const cs = [...B.campanas.values()].sort((a, b) => (b.creada || 0) - (a.creada || 0));
  if (B.envFiltro.campana && !B.campanas.has(B.envFiltro.campana)) B.envFiltro.campana = '';
  return `<option value="">Todas las campañas (${cs.length})</option>` + cs.map(c => `<option value="${esc(c.id)}"${B.envFiltro.campana === c.id ? ' selected' : ''}>${esc(c.nombre)}</option>`).join('');
}
function opcionesEstadoEnv() {
  const base = enviosVista(true), k = contarPor(base, claseEnvio);
  const op = [['', 'Todos los estados', base.length], ['resp', 'Respondió', k.get('resp') || 0], ['sinresp', 'Sin respuesta', k.get('sinresp') || 0], ['pendiente', 'Pendiente', k.get('pendiente') || 0], ['error', 'Error', k.get('error') || 0], ['fuera', 'Saltado o No contactar', (k.get('fuera') || 0) + (k.get('baja') || 0)]];
  return op.map(([v, t, n]) => `<option value="${v}"${B.envFiltro.estado === v ? ' selected' : ''}>${esc(t)} (${n})</option>`).join('');
}
function filaEnvio(v) {
  const n = B.negocios.get(v.negocioId), c = B.campanas.get(v.campanaId), k = claseEnvio(v), e = EST_ENV[k];
  const canal = c ? c.canal : (String(v.destino).includes('@') ? 'correo' : 'whatsapp'), mc = (c && c.via === 'manychat') || v.via === 'manychat';
  const acc = k === 'sinresp' && S.puedeEscribir && n ? `<button type="button" class="btn btn-sm btn-ghost" data-accion="bd-env-respondio" data-c="${esc(v.campanaId)}" data-n="${esc(v.negocioId)}" title="Marcar que respondió: pasa a Prospectos">${ic('respuesta')}<span class="btn-label">Respondió</span></button>` : '';
  return `<article class="cli env-fila" data-k="ev-${esc(v.campanaId)}-${esc(v.negocioId)}"${n ? ` data-abrir-negocio="${esc(n.id)}" tabindex="0"` : ''} aria-label="${esc(n ? n.nombre : 'Negocio borrado')}">
    <div class="cli-n">${n ? avNegocio(n) : '<span class="av av-cli" aria-hidden="true">?</span>'}<span><b>${esc(n ? n.nombre : 'Negocio borrado')}</b><span class="sub">${esc(canal === 'whatsapp' ? verTelefono(v.destino) : v.destino)}</span></span></div>
    <span class="env-camp"><span class="pill" style="--c:${canal === 'whatsapp' ? 'var(--ok)' : 'var(--st-revision)'}">${ic(canal === 'whatsapp' ? 'chat' : 'correo')}${canal === 'whatsapp' ? 'WhatsApp' : 'Correo'}${mc ? ' · ManyChat' : ''}</span><span class="sub">${esc(c ? c.nombre : 'Campaña borrada')}</span></span>
    <span class="cuando">${k === 'pendiente' ? '—' : esc(fmtRel(Number(v.respuesta || v.fecha)))}</span>
    <span class="estado-c"><span class="pill" style="--c:${e.color}"${v.error ? ` title="${esc(v.error)}"` : ''}><span class="dot"></span>${esc(e.nombre)}</span>${v.error ? `<span class="env-err">${esc(v.error)}</span>` : ''}</span>
    <span class="env-acc">${acc}</span>
  </article>`;
}
function pintarEnvios(anima) {
  const listo = BD.enviosListos();
  ponerOpciones($('#envCampana'), opcionesCampanaEnv());
  ponerOpciones($('#envEstado'), listo ? opcionesEstadoEnv() : '<option value="">Todos los estados</option>');
  const todos = listo ? enviosVista(true) : [], lista = listo ? enviosVista() : [];
  morph($('#envKpis'), listo ? kpisEnv(todos).map(k => kpiVistaHtml(k, 'kpi-env', B.envFiltro.estado || 'enviados')).join('') : SKEL_KPI, { animar: anima });
  const c = B.envFiltro.campana && B.campanas.get(B.envFiltro.campana);
  const res = $('#envRes');
  res.hidden = !listo || !B.campanas.size;
  morph(res, `<p class="bd-res-tx" data-k="eres-tx"><b>${lista.length.toLocaleString('es-CO')}</b> ${lista.length === 1 ? 'envío' : 'envíos'}${c ? ' de «' + esc(c.nombre) + '»' : ''}</p>
    <div class="row" data-k="eres-acc">${BD_X.revisar && BD_X.manychat() ? `<button type="button" class="btn btn-sm" data-accion="bd-revisar" title="Preguntar a ManyChat quién respondió">${ic('respuesta')}Revisar respuestas</button>` : ''}</div>`, { animar: false });
  let html;
  if (!listo) html = '<div class="skel" data-k="env-skel" aria-label="Cargando envíos"></div>';
  else if (!B.campanas.size) html = vacioGrande('env-vacio', 'enviar', 'var(--st-progreso)', 'Aún no hay envíos', 'Cuando envíes una campaña, aquí verás cada mensaje con su estado: enviado, con error, sin respuesta o respondió.', '');
  else if (!lista.length) html = '<p class="empty-small" data-k="env-nada">Ningún envío coincide con el filtro.</p>';
  else {
    const ver = lista.slice(0, B.verEnv);
    html = `<div class="cli-lista env-lista" data-k="env-lista"><div class="cli-cab env-cab" data-k="env-cab" aria-hidden="true"><span>Negocio</span><span>Campaña</span><span>Fecha</span><span>Estado</span><span></span></div>${ver.map(filaEnvio).join('')}</div>${lista.length > ver.length ? `<button type="button" class="btn bd-mas" data-accion="bd-mas-env" data-k="env-mas">Ver ${Math.min(120, lista.length - ver.length)} más · quedan ${lista.length - ver.length}</button>` : ''}`;
  }
  const cont = $('#envLista');
  if (cont.querySelector('.skel') && !html.includes('env-skel')) cont.innerHTML = '';
  morph(cont, html, { animar: anima, alEntrar: (el, i) => MOV.fila(el, Math.min(i, 14) * CASCADA.filas) });
}

/* ---------------------------------------------------------------- Prospectos */
function prospectosVista(sinEstado) {
  const f = B.proFiltro, q = normTxt(f.q.trim());
  return [...B.negocios.values()].filter(n => n.respuesta
    && (sinEstado || !f.estado || (n.estado || 'nuevo') === f.estado)
    && (!q || normTxt([n.nombre, n.respuestaTexto, n.zona, n.categoria, n.notas].join(' ')).includes(q))).sort((a, b) => Number(b.respuesta) - Number(a.respuesta));
}
function kpisPro(lista) {
  const k = contarPor(lista, n => n.estado || 'nuevo'), n = lista.length, pc = (x) => (n ? Math.round(x / n * 100) : 0);
  const semana = lista.filter(x => Number(x.respuesta) > Date.now() - 7 * 86400000).length;
  return [
    { id: '', nombre: 'Prospectos', n, color: 'var(--st-progreso)', icono: 'estrella', delta: semana ? `${semana} esta semana` : 'Quienes respondieron', titulo: 'Todos los prospectos' },
    { id: 'respondio', nombre: 'Por atender', n: k.get('respondio') || 0, pct: pc(k.get('respondio') || 0), color: 'var(--ok)', icono: 'respuesta', delta: 'Respondieron y nadie los gestionó', titulo: 'Solo los que faltan por atender' },
    { id: 'interesado', nombre: 'Interesados', n: k.get('interesado') || 0, pct: pc(k.get('interesado') || 0), color: 'var(--st-terminado)', icono: 'check', delta: 'Quieren saber más', titulo: 'Solo los interesados' },
    { id: 'cliente', nombre: 'Ya clientes', n: k.get('cliente') || 0, pct: pc(k.get('cliente') || 0), color: 'var(--st-revision)', icono: 'users', delta: 'Pasaron a Clientes', titulo: 'Solo los que ya son clientes' },
  ];
}
function filaProspecto(n) {
  const e = estadoDe(n), c = n.respuestaCampana && B.campanas.get(n.respuestaCampana), esCli = n.clienteId && C.clientes.has(n.clienteId);
  const acc = (/^\d{8,15}$/.test(n.whatsapp || '') ? `<a class="btn btn-sm btn-ghost btn-icon" href="https://wa.me/${esc(n.whatsapp)}" target="_blank" rel="noopener noreferrer" title="Escribir por WhatsApp" aria-label="Escribir por WhatsApp a ${esc(n.nombre)}">${ic('chat')}</a>` : '')
    + (esCli ? `<button type="button" class="btn btn-sm" data-accion="bd-pro-ver-cliente" data-id="${esc(n.id)}">${ic('users')}<span class="btn-label">Ver cliente</span></button>`
      : S.puedeEscribir ? `<button type="button" class="btn btn-sm" data-accion="bd-pro-cliente" data-id="${esc(n.id)}" title="Pasar a Clientes">${ic('plus')}<span class="btn-label">A Clientes</span></button>` : '');
  return `<article class="cli pro-fila${n.estado === 'respondio' ? ' nuevo' : ''}" data-k="pr-${esc(n.id)}" data-abrir-negocio="${esc(n.id)}" tabindex="0" aria-label="${esc(n.nombre)}">
    <div class="cli-n">${avNegocio(n)}<span><b>${esc(n.nombre)}</b><span class="sub">${esc([n.categoria, lugarDe(n)].filter(Boolean).join(' · '))}</span></span></div>
    <span class="pro-msg">${n.respuestaTexto ? `<q>${esc(n.respuestaTexto)}</q>` : `<span class="muted">${esc(viaRespuesta(n))}</span>`}<span class="sub">${esc(c ? c.nombre : n.respuestaCampana ? 'Campaña borrada' : 'Sin campaña')}</span></span>
    <span class="cuando">${esc(fmtRel(Number(n.respuesta)))}</span>
    <span class="estado-c"><span class="pill" style="--c:${e.color}"><span class="dot"></span>${esc(e.nombre)}</span></span>
    <span class="env-acc">${acc}</span>
  </article>`;
}
function pintarProspectos(anima) {
  const todos = prospectosVista(true), lista = prospectosVista();
  const c = contarPor(todos, n => n.estado || 'nuevo');
  ponerOpciones($('#proEstado'), `<option value="">Todos los estados (${todos.length})</option>` + ESTADOS_BD.filter(e => c.get(e.id) || B.proFiltro.estado === e.id).map(e => `<option value="${e.id}"${B.proFiltro.estado === e.id ? ' selected' : ''}>${esc(e.id === 'respondio' ? 'Por atender' : e.nombre)} (${c.get(e.id) || 0})</option>`).join(''));
  morph($('#proKpis'), kpisPro(todos).map(k => kpiVistaHtml(k, 'kpi-pro', B.proFiltro.estado)).join(''), { animar: anima });
  const res = $('#proRes');
  res.hidden = !todos.length;
  morph(res, `<p class="bd-res-tx" data-k="pres-tx"><b>${lista.length.toLocaleString('es-CO')}</b> ${lista.length === 1 ? 'prospecto' : 'prospectos'}${B.proFiltro.estado || B.proFiltro.q.trim() ? ' con este filtro' : ''}</p>
    <div class="row" data-k="pres-acc"><button type="button" class="btn btn-sm btn-ghost" data-accion="bd-pro-exportar"${lista.length ? '' : ' disabled'} title="Descargar estos prospectos en un CSV">${ic('descargar')}CSV</button></div>`, { animar: false });
  let html;
  if (!todos.length) html = vacioGrande('pro-vacio', 'estrella', 'var(--ok)', 'Aún no hay prospectos', BD_X.manychat() ? 'Cuando alguien responda a una campaña de ManyChat, aparece aquí solo y te avisamos. También puedes marcar «Respondió» en Envíos o en la ficha del negocio.' : 'Cuando alguien responda a una campaña, márcalo con «Respondió» en Envíos o en la ficha del negocio: aparece aquí para darle seguimiento.', '');
  else if (!lista.length) html = '<p class="empty-small" data-k="pro-nada">Ningún prospecto coincide con el filtro.</p>';
  else {
    const ver = lista.slice(0, B.verPro);
    html = `<div class="cli-lista pro-lista" data-k="pro-lista"><div class="cli-cab pro-cab" data-k="pro-cab" aria-hidden="true"><span>Negocio</span><span>Respuesta</span><span>Cuándo</span><span>Estado</span><span></span></div>${ver.map(filaProspecto).join('')}</div>${lista.length > ver.length ? `<button type="button" class="btn bd-mas" data-accion="bd-mas-pro" data-k="pro-mas">Ver ${Math.min(120, lista.length - ver.length)} más · quedan ${lista.length - ver.length}</button>` : ''}`;
  }
  morph($('#proLista'), html, { animar: anima, alEntrar: (el, i) => MOV.fila(el, Math.min(i, 14) * CASCADA.filas) });
}

/* ---------------------------------------------------------------- selección de varios negocios */
function sincronizarCasillas() {
  for (const l of $$('#bdLista [data-sel-bd]')) { const i = l.querySelector('input'), on = B.sel.has(l.dataset.selBd); i.checked = on; l.closest('.cli').classList.toggle('sel', on); }
  const t = $('#bdLista [data-sel-todos] input'); if (t) { t.indeterminate = t.dataset.parcial === '1'; t.checked = !t.indeterminate && t.hasAttribute('checked'); }
}
function pintarSelBd() {
  const bar = $('#bdSel'); if (!bar) return;
  for (const id of [...B.sel]) if (!B.negocios.has(id)) B.sel.delete(id);
  const n = B.sel.size;
  if (!n || C.seccion !== 'base' || vistaBd() !== 'negocios' || !B.listo) { ocultarSelBd(); return; }
  const lista = negociosFiltrados(), faltan = lista.filter(x => !B.sel.has(x.id)).length, sel = selLista();
  const wa = destinatarios(sel, 'whatsapp').ok.length, co = destinatarios(sel, 'correo').ok.length, nCli = sel.filter(x => !(x.clienteId && C.clientes.has(x.clienteId))).length;
  const html = `<p class="bd-sel-tx" data-k="bs-tx"><b>${n.toLocaleString('es-CO')}</b> ${n === 1 ? 'seleccionado' : 'seleccionados'}${faltan && lista.length > 1 ? ` · <button type="button" class="linklike" data-accion="bd-sel-todos">Seleccionar los ${lista.length.toLocaleString('es-CO')} del filtro</button>` : ''}</p>
    <div class="bd-sel-acc" data-k="bs-acc">${S.puedeEscribir ? `<button type="button" class="btn btn-sm" data-accion="bd-campana-sel" data-canal-bd="whatsapp"${wa ? '' : ' disabled'} title="Campaña por WhatsApp a los ${wa} seleccionados con móvil">${ic('chat')}<span class="btn-label">WhatsApp</span><span class="n">${wa}</span></button>`
      + `<button type="button" class="btn btn-sm" data-accion="bd-campana-sel" data-canal-bd="correo"${co ? '' : ' disabled'} title="Campaña por correo a los ${co} seleccionados con correo">${ic('correo')}<span class="btn-label">Correo</span><span class="n">${co}</span></button>`
      + `<button type="button" class="btn btn-sm" data-accion="bd-estado-sel" aria-haspopup="menu" aria-expanded="${!$('#bdEstMenu').hidden}" title="Cambiar el estado de los seleccionados">${ic('check')}<span class="btn-label">Estado</span></button>`
      + `<button type="button" class="btn btn-sm" data-accion="bd-clientes-sel"${nCli ? '' : ' disabled'} title="Pasar los seleccionados a Clientes">${ic('users')}<span class="btn-label">A Clientes</span></button>` : ''}`
      + `<button type="button" class="btn btn-sm btn-ghost" data-accion="bd-exportar-sel" title="Descargar los seleccionados en un CSV">${ic('descargar')}<span class="btn-label">CSV</span></button>`
      + `<button type="button" class="btn btn-ghost btn-icon btn-sm" data-accion="bd-sel-quitar" title="Quitar la selección" aria-label="Quitar la selección">${ic('x')}</button></div>`;
  const cont = $('#bdSelIn');
  if (bar.hidden || bar._saliendo) {
    bar._saliendo = false; clearTimeout(bar._t);
    cont.innerHTML = html; bar.hidden = false; document.body.classList.add('con-sel');
    detener(bar);
    animar(bar, { y: 26, opacity: 0, blur: 8 }, { y: 0, opacity: 1, blur: 0 }, { por: { transform: { resorte: RESORTE.suave, tol: 0.003 }, opacity: { dur: 0.2 }, filter: { dur: 0.28 } } });
    return;
  }
  morph(cont, html, { animar: false });
}
function ocultarSelBd() {
  const bar = $('#bdSel'); if (!bar || bar.hidden || bar._saliendo) return;
  bar._saliendo = true;
  cerrarMenuEstados();
  document.body.classList.remove('con-sel');
  detener(bar);
  animar(bar, { y: 0, opacity: 1, blur: 0 }, { y: 22, opacity: 0, blur: 6 }, { dur: 0.2, ease: 'inOut', mantener: true });
  bar._t = setTimeout(() => { if (bar._saliendo) { bar._saliendo = false; bar.hidden = true; detener(bar); } }, 240);
}
function abrirMenuEstados(btn) {
  const m = $('#bdEstMenu');
  m.innerHTML = ESTADOS_BD.filter(e => e.id !== 'cliente').map(e => `<button type="button" role="menuitem" data-estado-sel="${e.id}"><span class="dot" style="background:${e.color}"></span>${esc(e.nombre)}</button>`).join('');
  m.hidden = false;
  m.style.left = Math.max(8, Math.min(btn.offsetLeft + btn.offsetWidth / 2 - m.offsetWidth / 2, $('#bdSel').offsetWidth - m.offsetWidth - 8)) + 'px';
  btn.setAttribute('aria-expanded', 'true');
  MOV.blurInSm(m, 0);
  const b0 = m.querySelector('button'); if (b0) b0.focus();
}
function cerrarMenuEstados() {
  const m = $('#bdEstMenu'); if (!m || m.hidden) return;
  m.hidden = true;
  const b = $('#bdSel [data-accion="bd-estado-sel"]'); if (b) b.setAttribute('aria-expanded', 'false');
}
async function aplicarEstadoSel(estado) {
  cerrarMenuEstados();
  const ids = selLista().filter(n => n.estado !== 'cliente').map(n => n.id), nombre = estadoDe({ estado }).nombre;
  if (!ids.length) { toast('Los seleccionados ya son clientes: su estado no cambia.'); return; }
  toast(`Cambiando ${ids.length} a «${nombre}»…`);
  const ok = await BD.guardarVarios(ids, { estado });
  for (const id of ids) { const n = B.negocios.get(id); if (n) n.estado = estado; }
  toast(`${ok} ${ok === 1 ? 'negocio quedó' : 'negocios quedaron'} en «${nombre}».`);
  pintar();
}
async function pasarVariosAClientes() {
  const lista = selLista().filter(n => !(n.clienteId && C.clientes.has(n.clienteId)));
  if (!lista.length) return;
  if (lista.length > 50) { toast('Pasa como máximo 50 negocios a la vez a Clientes. Selecciona menos.'); return; }
  if (lista.length > 1 && !(B.seguroCli > Date.now() - 4000)) { B.seguroCli = Date.now(); toast(`Pulsa otra vez «A Clientes» para pasar ${lista.length} negocios a Clientes.`); return; }
  B.seguroCli = 0;
  let ok = 0;
  for (const n of lista) if (await pasarACliente(n.id, false)) ok++;
  B.sel.clear();
  toast(`${ok} ${ok === 1 ? 'negocio pasó' : 'negocios pasaron'} a Clientes.`);
  pintar();
}

/* ---------------------------------------------------------------- campaña por ManyChat (en el hosting) */
function mcListo(canal) { const m = BD_X.manychat(); return m && m[canal] ? m[canal] : null; }
function notaMcCp() {
  const m = BD_X.manychat();
  return m ? `Salen solos desde el servidor por ManyChat, como máximo ${Number(m.porHora) || 60} por hora. Quien responda pasa a Prospectos y te avisamos.` : '';
}
function pintarMcCp() {
  const P = B.cp, box = $('#cpMc'); if (!box) return;
  if (!P || P.via !== 'manychat') { box.hidden = true; return; }
  box.hidden = false;
  const m = BD_X.manychat();
  if (!m) {
    box.innerHTML = BD_X.abrirManychat
      ? `<p class="nota-cli" style="margin:0"><b>ManyChat aún no está configurado.</b> ${S.puedeBorrar ? 'Conéctalo con la clave de la API de tu cuenta y elige el flujo que se envía.' : 'Pídele a un administrador que lo configure en su nombre → ManyChat.'}</p>${S.puedeBorrar ? `<button type="button" class="btn btn-sm btn-ink" data-accion="bd-mc-config">${ic('bot')}Configurar ManyChat</button>` : ''}`
      : '';

    return;
  }
  const flujo = m[P.canal], campos = (m.campos || []).map(x => ({ negocio: 'nombre del negocio', zona: 'zona', categoria: 'tipo de negocio', web: 'web' }[x] || x));
  box.innerHTML = `<div class="row cp-mc-canal" role="group" aria-label="Canal en ManyChat">${['whatsapp', 'correo'].map(k => `<button type="button" class="btn btn-sm" data-mc-canal="${k}" aria-pressed="${P.canal === k}"${m[k] ? '' : ' disabled title="Sin flujo elegido en la configuración de ManyChat"'}>${ic(k === 'whatsapp' ? 'chat' : 'correo')}${k === 'whatsapp' ? 'WhatsApp' : 'Correo'}</button>`).join('')}</div>
    ${flujo ? `<p class="cp-mc-flujo">${ic('bot')}Flujo que se envía: <b>${esc(flujo)}</b></p>
    <p class="muted" style="margin:0;font-size:12.5px">Cada negocio entra a ManyChat como contacto (o usamos el que ya existe)${campos.length ? ', le ponemos ' + esc(campos.join(', ')) : ''}${m.etiqueta ? ' y la etiqueta «' + esc(m.etiqueta) + '»' : ''}, y le enviamos ese flujo.${P.canal === 'whatsapp' ? ' Para escribir a quien no te ha escrito antes, el flujo debe empezar con una plantilla de WhatsApp aprobada.' : ''}</p>` : `<p class="mm-aviso">No hay flujo de ${P.canal === 'whatsapp' ? 'WhatsApp' : 'correo'} en la configuración de ManyChat.</p>`}`;
}

/* ---------------------------------------------------------------- acciones y clics de estas vistas */
Object.assign(ACCIONES_BD, {
  'bd-sel-todos': () => { for (const n of negociosFiltrados()) B.sel.add(n.id); pintar(); },
  'bd-sel-quitar': () => { B.sel.clear(); pintar(); },
  'bd-campana-sel': (b) => abrirCampana(b.dataset.canalBd || 'whatsapp', true),
  'bd-estado-sel': (b) => { if ($('#bdEstMenu').hidden) abrirMenuEstados(b); else cerrarMenuEstados(); },
  'bd-clientes-sel': () => pasarVariosAClientes(),
  'bd-exportar-sel': () => exportarBd(selLista(), 'seleccion'),
  'bd-mas-env': () => { B.verEnv += 120; pintar(); },
  'bd-mas-pro': () => { B.verPro += 120; pintar(); },
  'bd-env-respondio': async (b) => {
    const nid = b.dataset.n, cid = b.dataset.c, n = B.negocios.get(nid); if (!n) return;
    if (!(await BD.marcarRespuesta(nid, { campanaId: cid }))) return;
    n.respuesta = Date.now(); n.respuestaVia = 'manual'; n.respuestaCampana = cid;
    if (['nuevo', 'contactado', '', undefined].includes(n.estado)) n.estado = 'respondio';
    toast(`${n.nombre} pasó a Prospectos.`);
    pintar();
  },
  'bd-pro-cliente': (b) => pasarACliente(b.dataset.id, true),
  'bd-pro-ver-cliente': (b) => { const n = B.negocios.get(b.dataset.id); if (n && n.clienteId) irACliente(n.clienteId); },
  'bd-pro-exportar': () => exportarBd(prospectosVista(), 'prospectos'),
  'bd-revisar': () => { if (BD_X.revisar) BD_X.revisar(true); },
  'bd-mc-config': () => { if (BD_X.abrirManychat) { cerrarModal('#mCampana'); BD_X.abrirManychat(); } },
});
function bdClickVistas(e, t) {
  const ke = t.closest('[data-kpi-env]');
  if (ke) { const k = ke.dataset.kpiEnv; B.envFiltro.estado = k === 'enviados' || B.envFiltro.estado === k ? '' : k; B.verEnv = 120; pintar(); return true; }
  const kp = t.closest('[data-kpi-pro]');
  if (kp) { const k = kp.dataset.kpiPro; B.proFiltro.estado = !k || B.proFiltro.estado === k ? '' : k; B.verPro = 120; pintar(); return true; }
  return false;
}
/* =====================================================================
   Tareas de los proyectos: se crean, se asignan a alguien del equipo,
   pasan por estados (Por hacer, En curso, En revisión, Hecha) y se
   controlan en la vista Tareas: vencidas, de la semana y carga de cada uno.
   ===================================================================== */
Object.assign(ICONOS, {
  tareas: '<path d="M10 6.5h9.5M10 12h9.5M10 17.5h9.5"/><path d="M4.2 6.4l1.4 1.4 2.5-2.6M4.2 11.9l1.4 1.4 2.5-2.6M4.2 17.4l1.4 1.4 2.5-2.6"/>',
});
const ESTADOS_TAREA = [
  { id: 'pendiente', nombre: 'Por hacer', color: 'var(--st-pendiente)' },
  { id: 'curso', nombre: 'En curso', color: 'var(--st-progreso)' },
  { id: 'revision', nombre: 'En revisión', color: 'var(--st-revision)' },
  { id: 'hecha', nombre: 'Hecha', color: 'var(--st-terminado)' },
];
const ETA = Object.fromEntries(ESTADOS_TAREA.map(e => [e.id, e]));
const PESO_PRIO = { alta: 0, media: 1, baja: 2 };
/* Estado de la vista de tareas (aparte de S). */
const T = { filtro: '', verHechas: false, editando: null, seguroBorrar: 0, cargadas: false };
S.tareas = S.tareas || [];
S.tab = 'tareas';
if (lsGet('vitrina.vista', '') === 'tareas') S.vista = 'tareas';

/* ===== TAREAS · DATOS (versión del hosting: api.php y MySQL) ===== */
/* Las tareas llegan con los datos del panel; cada cambio va a api.php y la actividad la anota el servidor. */
function tareaLocal(t) { return Object.assign(t, { creado: aLocal(t.creado), actualizado: aLocal(t.actualizado), hechaEn: t.hechaEn ? aLocal(t.hechaEn) : null }); }
const TAREAS = {
  suscribir() {},
  aplicar(j) { if (Array.isArray(j.tareas)) { S.tareas = j.tareas.map(tareaLocal); T.cargadas = true; } },
  async crear(t) {
    const r = await guardar(() => api('tareaGuardar', { datos: t }));
    if (!r || !r.id) return null;
    if (r.tarea && !S.tareas.some(x => x.id === r.id)) S.tareas.push(tareaLocal(r.tarea));
    if (r.correo === 'enviado' && t.asignado) toast(`Le avisamos a ${nombre(t.asignado)} por correo.`);
    pintar();
    return r.id;
  },
  async actualizar(id, campos) {
    const t = S.tareas.find(x => x.id === id); if (!t) return false;
    const c = cambiosTarea(t, campos);
    if (!Object.keys(c).length) return true;
    const antes = Object.assign({}, t), enviar = {};
    for (const k of ['titulo', 'detalle', 'funcion', 'asignado', 'apoyo', 'area', 'estado', 'prioridad', 'vence', 'orden']) if (k in c) enviar[k] = c[k];
    Object.assign(t, c); pintar();
    const r = await guardar(() => api('tareaGuardar', { datos: Object.assign({ id }, enviar) }));
    if (!r) { Object.assign(t, antes); pintar(); return false; }
    if (r.tarea) Object.assign(t, tareaLocal(r.tarea));
    if (r.correo === 'enviado' && enviar.asignado) toast(`Le avisamos a ${nombre(enviar.asignado)} por correo.`);
    pintar();
    return true;
  },
  async borrar(id) {
    const r = await guardar(() => api('tareaBorrar', { datos: { id } }));
    if (r) S.tareas = S.tareas.filter(x => x.id !== id);
    return !!r;
  },
  /* Un listado importado: el servidor crea el proyecto (si es nuevo) y todas las tareas de una vez, o ninguna. */
  async importar(destino, items) {
    const datos = destino.pid ? { proyectoId: destino.pid, tareas: items } : { nuevo: { nombre: destino.nombre, encargado: destino.encargado }, tareas: items };
    const r = await guardar(() => api('tareasImportar', { datos }));
    if (!r || !r.proyectoId) return { ok: false, pid: null, n: 0 };
    await refrescar();
    return { ok: true, pid: r.proyectoId, n: Number(r.n) || 0, correos: Number(r.correos) || 0 };
  },
};
/* ===== TAREAS · FIN DATOS ===== */

/* Solo lo que cambia, con la fecha de «hecha» cuando corresponde. */
function cambiosTarea(t, campos) {
  const c = {};
  for (const [k, v] of Object.entries(campos)) if (JSON.stringify(t[k] == null ? null : t[k]) !== JSON.stringify(v == null ? null : v)) c[k] = v == null ? null : v;
  if (!Object.keys(c).length) return c;
  c.actualizado = Date.now();
  if ('estado' in c) {
    if (c.estado === 'hecha') { c.hechaEn = Date.now(); c.hechaPor = S.yo; } else { c.hechaEn = null; c.hechaPor = null; }
    if (!('orden' in campos)) c.orden = ordenArriba(t, c.estado);
  }
  return c;
}
function registrosTarea(t, c) {
  const d = String(c.titulo || t.titulo || '').slice(0, 120), out = [];
  if ('asignado' in c) out.push({ de: 'asignada', a: c.asignado || '', detalle: d });
  if ('estado' in c) out.push(c.estado === 'hecha' ? { de: 'hecha', detalle: d } : { de: 'estado', a: c.estado, detalle: d });
  return out;
}
function lineasTareas(texto) {
  const vistos = new Set(), out = [];
  for (const l of String(texto || '').split(/\r?\n/)) {
    const t = l.replace(/^\s*(?:[-*•·]|\d+[.)])\s*/, '').replace(/\s+/g, ' ').trim().slice(0, 160);
    if (t && !vistos.has(t.toLowerCase())) { vistos.add(t.toLowerCase()); out.push(t); }
  }
  return out.slice(0, 30);
}

/* ---------------------------------------------------------------- cálculos */
function tareasDe(pid) { return S.tareas.filter(t => t.proyectoId === pid); }
function tareaAbierta(t) { return t.estado !== 'hecha'; }
function tareaVencida(t) { return tareaAbierta(t) && !!t.vence && diasHasta(t.vence) < 0; }
function tareaSemana(t) { return tareaAbierta(t) && !!t.vence && diasHasta(t.vence) >= 0 && diasHasta(t.vence) <= 7; }
function hechaReciente(t, dias = 7) { return t.estado === 'hecha' && Number(t.hechaEn || t.actualizado) > Date.now() - dias * 86400000; }
function infoVence(t) {
  if (!t.vence) return null;
  if (!tareaAbierta(t)) return { txt: fmtDia(t.vence), cls: '' };
  const d = diasHasta(t.vence);
  if (d < 0) return { txt: `Vencida hace ${-d} ${d === -1 ? 'día' : 'días'}`, cls: 'late' };
  if (d === 0) return { txt: 'Vence hoy', cls: 'late' };
  if (d === 1) return { txt: 'Vence mañana', cls: 'soon' };
  if (d <= 3) return { txt: `Vence en ${d} días`, cls: 'soon' };
  return { txt: 'Vence el ' + fmtDia(t.vence), cls: '' };
}
function ordenTareas(a, b) {
  return (a.vence || '9999').localeCompare(b.vence || '9999') || (PESO_PRIO[a.prioridad] ?? 1) - (PESO_PRIO[b.prioridad] ?? 1) || (Number(a.orden || a.creado) || 0) - (Number(b.orden || b.creado) || 0);
}
function cuentaTareas(lista) {
  const total = lista.length, hechas = lista.filter(t => t.estado === 'hecha').length;
  return { total, hechas, abiertas: total - hechas, vencidas: lista.filter(tareaVencida).length, pct: total ? Math.round(hechas / total * 100) : 0 };
}
function puedeBorrarTarea(t) { return S.puedeEscribir && (t.creadoPor === S.yo || !!S.puedeBorrar); }

/* ---------------------------------------------------------------- en el tablero, la lista y el resumen */
function tareasTarjeta(p) {
  const k = cuentaTareas(tareasDe(p.id)); if (!k.total) return '';
  return `<div class="card-tareas" title="${k.hechas} de ${k.total} tareas hechas${k.vencidas ? ` · ${k.vencidas} ${k.vencidas === 1 ? 'vencida' : 'vencidas'}` : ''}"><span class="ct-n">${ic('tareas')}${k.hechas}/${k.total}</span><div class="meter" style="--c:var(--st-terminado)"><i style="width:${k.pct}%"></i></div>${k.vencidas ? `<span class="late">${k.vencidas} ${k.vencidas === 1 ? 'vencida' : 'vencidas'}</span>` : ''}</div>`;
}
function tareasCelda(p) {
  const k = cuentaTareas(tareasDe(p.id));
  return k.total ? `${k.hechas}/${k.total}${k.vencidas ? ` <span class="late">· ${k.vencidas} ${k.vencidas === 1 ? 'vencida' : 'vencidas'}</span>` : ''}` : '—';
}
function misTareasAbiertas() { return S.yo ? S.tareas.filter(t => t.asignado === S.yo && tareaAbierta(t) && S.proyectos.has(t.proyectoId)) : []; }
function tareasResumenHero() {
  const mias = misTareasAbiertas(); if (!mias.length) return '';
  const ven = mias.filter(tareaVencida).length, hoy = mias.filter(t => t.vence && diasHasta(t.vence) === 0).length;
  const extra = [ven ? `<b class="late">${ven} ${ven === 1 ? 'vencida' : 'vencidas'}</b>` : '', hoy ? `${hoy} para hoy` : ''].filter(Boolean);
  return ` Tienes <b>${mias.length} ${mias.length === 1 ? 'tarea abierta' : 'tareas abiertas'}</b>${extra.length ? ' (' + extra.join(', ') + ')' : ''}.`;
}
function tareasNav() {
  const nb = $('#nbTareas'); if (!nb) return;
  const n = misTareasAbiertas().filter(t => t.vence && diasHasta(t.vence) <= 0).length;
  nb.hidden = !n;
  if (n) ponerTexto(nb, String(n > 99 ? '99+' : n));
  nb.title = n ? `${n} ${n === 1 ? 'tarea tuya vence hoy o ya venció' : 'tareas tuyas vencen hoy o ya vencieron'}` : '';
}
function textoTarea(a, quien, pn) {
  const t = `«${esc(String(a.detalle || '').slice(0, 70))}»`;
  switch (a.de) {
    case 'creada': return `${quien} creó la tarea ${t} en ${pn}${a.a ? ' para ' + esc(nombre(a.a)) : ''}`;
    case 'varias': return `${quien} creó ${Number(a.n) || 0} tareas en ${pn}${a.a ? ' para ' + esc(nombre(a.a)) : ''}`;
    case 'importadas': return `${quien} importó ${Number(a.n) || 0} ${Number(a.n) === 1 ? 'tarea' : 'tareas'} en ${pn}`;
    case 'asignada': return a.a ? `${quien} asignó ${t} a ${esc(nombre(a.a))} en ${pn}` : `${quien} dejó sin asignar ${t} en ${pn}`;
    case 'hecha': return `${quien} terminó ${t} en ${pn}`;
    case 'estado': return `${quien} pasó ${t} a ${esc((ETA[a.a] || {}).nombre || a.a)} en ${pn}`;
    case 'borrada': return `${quien} borró la tarea ${t} de ${pn}`;
    default: return `${quien} actualizó ${t} en ${pn}`;
  }
}
/* Carga del equipo: tareas abiertas de cada uno (y cuántas vencidas). */
function tareasLateralHtml() {
  const vivas = S.tareas.filter(t => tareaAbierta(t) && S.proyectos.has(t.proyectoId));
  if (!S.tareas.some(t => S.proyectos.has(t.proyectoId))) return '';
  const filas = MIEMBROS.map(m => { const l = vivas.filter(t => t.asignado === m.id); return { m, n: l.length, v: l.filter(tareaVencida).length }; });
  const sin = vivas.filter(t => !MI[t.asignado]).length, max = Math.max(1, ...filas.map(f => f.n));
  return `<section class="sec ta-carga" data-k="sec-tareas"><h2><span class="sq" style="--c:var(--st-terminado)">${ic('tareas')}</span>Tareas abiertas<span class="tot" data-num="${vivas.length}">${vivas.length}</span></h2><div class="week-rows">${filas.map(f => `<button type="button" class="week-row ta-row" data-k="tcar-${f.m.id}" data-ta-quien="${f.m.id}" title="Ver las tareas de ${esc(f.m.nombre)}: ${f.n} ${f.n === 1 ? 'abierta' : 'abiertas'}${f.v ? `, ${f.v} ${f.v === 1 ? 'vencida' : 'vencidas'}` : ''}">${av(f.m.id, 'av-sm')}<div class="bar" style="--m:${f.m.color}"><i style="width:${(f.n / max * 100).toFixed(1)}%"></i></div><span class="v">${f.n}${f.v ? `<b class="late" title="Vencidas"> · ${f.v}</b>` : ''}</span></button>`).join('')}</div>${sin ? `<p class="ta-sin" data-k="tsin">${sin} sin asignar</p>` : ''}</section>`;
}

/* ---------------------------------------------------------------- pestaña Tareas del proyecto */
function filaTarea(t) {
  const e = ETA[t.estado] || ETA.pendiente, v = infoVence(t), hecha = t.estado === 'hecha';
  const meta = [t.funcion ? etiquetaFuncion(t.funcion, t.proyectoId) : '', t.asignado && MI[t.asignado] ? `${av(t.asignado, 'av-sm')}${esc(nombre(t.asignado))}` : '<span>Sin asignar</span>', v ? `<span class="${v.cls}">${esc(v.txt)}</span>` : '', t.prioridad === 'alta' && !hecha ? '<span class="late">Prioridad alta</span>' : '', t.detalle ? ic('note') : '', ...extrasTarea(t)].filter(Boolean).join('<span class="sep" aria-hidden="true">·</span>');
  return `<article class="ta-fila${hecha ? ' hecha' : ''}${tareaVencida(t) ? ' vencida' : ''}" data-k="ta-${esc(t.id)}" style="--c:${e.color}">
    <label class="ta-check" title="${hecha ? 'Volver a «Por hacer»' : 'Marcar como hecha'}"><input type="checkbox" data-ta-hecha="${esc(t.id)}"${hecha ? ' checked' : ''}${S.puedeEscribir ? '' : ' disabled'} aria-label="${esc((hecha ? 'Hecha: ' : 'Marcar como hecha: ') + t.titulo)}"><span aria-hidden="true">${ic('check')}</span></label>
    <button type="button" class="ta-tx" data-ta-abrir="${esc(t.id)}"><b>${esc(t.titulo)}</b><span class="sub">${meta}</span></button>
    <select class="ta-estado" data-ta-estado="${esc(t.id)}" aria-label="Estado de «${esc(t.titulo)}»"${S.puedeEscribir ? '' : ' disabled'}>${ESTADOS_TAREA.map(x => `<option value="${x.id}"${x.id === (t.estado || 'pendiente') ? ' selected' : ''}>${esc(x.nombre)}</option>`).join('')}</select>
  </article>`;
}
/* Las pestañas del proyecto: los contadores en cero no ocupan sitio, y si no caben se ve que hay más. */
function marcarPestanas() {
  for (const id of ['#nNotas', '#nTiempo']) { const el = $(id); if (el) el.hidden = ['0', '0 h'].includes(el.textContent.trim()); }
  const tb = $('#detalle .tabs'); if (!tb) return;
  tb.classList.toggle('mas-der', tb.scrollWidth - tb.clientWidth - tb.scrollLeft > 4);
  tb.classList.toggle('mas-izq', tb.scrollLeft > 4);
}
function verPestana(act) {
  const tb = $('#detalle .tabs'); if (!tb || !act) return;
  const l = act.offsetLeft, r = l + act.offsetWidth;
  if (l < tb.scrollLeft) tb.scrollLeft = Math.max(0, l - 12);
  else if (r > tb.scrollLeft + tb.clientWidth) tb.scrollLeft = r - tb.clientWidth + 12;
  marcarPestanas();
}
function pintarTareasProyecto() {
  marcarPestanas();
  const pid = S.detalle, cont = $('#taLista'); if (!cont) return;
  const ej = !pid || pid === '__ejemplo', p = !ej && S.proyectos.get(pid);
  const todas = p ? tareasDe(pid) : [], k = cuentaTareas(todas);
  const nt = $('#nTareas'); ponerTexto(nt, k.total ? `${k.hechas}/${k.total}` : '0'); nt.classList.toggle('late', k.vencidas > 0);
  const chips = ESTADOS_TAREA.filter(e => e.id !== 'hecha').map(e => { const n = todas.filter(t => (t.estado || 'pendiente') === e.id).length; return n ? `<span class="pill" style="--c:${e.color}"><span class="dot"></span>${n} ${esc(e.nombre.toLowerCase())}</span>` : ''; }).join('') + (k.vencidas ? `<span class="pill" style="--c:var(--danger)">${ic('alert')}${k.vencidas} ${k.vencidas === 1 ? 'vencida' : 'vencidas'}</span>` : '');
  morph($('#taResumen'), k.total ? `<div class="ta-avance" data-k="ta-avance"><div class="ta-avance-t"><b>${k.hechas} de ${k.total} ${k.total === 1 ? 'hecha' : 'hechas'}</b><span>${k.pct} %</span></div><div class="meter" style="--c:var(--st-terminado)"><i style="width:${k.pct}%"></i></div>${chips ? `<div class="ta-chips">${chips}</div>` : ''}</div>` : '', { animar: false });
  const sel = $('#taAsignado');
  const opc = '<option value="">Sin asignar</option>' + MIEMBROS.map(m => `<option value="${m.id}">${esc(m.nombre)}</option>`).join('');
  if (sel._html !== opc) { sel._html = opc; sel.innerHTML = opc; sel._pid = null; }
  if (p && sel._pid !== pid) { sel._pid = pid; sel.value = MI[p.encargado] ? p.encargado : (MI[S.yo] ? S.yo : ''); }
  $('#taForm').hidden = ej || !S.puedeEscribir;
  $('#taImp').hidden = ej || !S.puedeEscribir;
  if (ej) { morph(cont, '<p class="empty-small" data-k="ta-ej">En un proyecto guardado, aquí repartes el trabajo en tareas con responsable y fecha.</p>', { animar: false }); return; }
  const abiertas = todas.filter(tareaAbierta).sort(ordenTareas), hechas = todas.filter(t => !tareaAbierta(t)).sort((a, b) => (Number(b.hechaEn) || 0) - (Number(a.hechaEn) || 0));
  let html = abiertas.map(filaTarea).join('');
  if (!todas.length) html = `<p class="empty-small" data-k="ta-vacio">Aún no hay tareas. Escribe la primera arriba y asígnala a alguien del equipo.</p>`;
  else if (!abiertas.length) html = `<p class="ta-todo" data-k="ta-todo">${ic('check')}Todas las tareas están hechas.</p>`;
  if (hechas.length) html += `<button type="button" class="linklike ta-ver-hechas" data-accion="ta-ver-hechas" data-k="ta-ver-hechas">${T.verHechas ? 'Ocultar' : 'Ver'} ${hechas.length === 1 ? 'la hecha' : `las ${hechas.length} hechas`}</button>` + (T.verHechas ? hechas.map(filaTarea).join('') : '');
  morph(cont, html, { animar: !$('#detalle').hidden, alEntrar: (el, i) => MOV.blurInSm(el, Math.min(i, 8) * CASCADA.items) });
}
async function agregarTareaRapida(e) {
  e.preventDefault();
  const pid = S.detalle; if (!pid || pid === '__ejemplo') return;
  const inp = $('#taTitulo'), titulo = limpiarTx(inp.value, 160);
  if (!titulo) { inp.focus(); return; }
  const asignado = $('#taAsignado').value || null, vence = $('#taVence').value || null;
  inp.value = '';
  const id = await TAREAS.crear({ proyectoId: pid, titulo, asignado, vence, estado: 'pendiente', prioridad: 'media', detalle: '' });
  if (!id) { inp.value = titulo; return; }
  $('#taVence').value = '';
  inp.focus();
  if (asignado && asignado !== S.yo) toast(`Tarea asignada a ${nombre(asignado)}.`);
  pintar();
}

/* ---------------------------------------------------------------- vista Tareas (control del equipo) */
function tareasFiltradas(sinEstado) {
  const q = normTxt(S.filtro.q.trim());
  return S.tareas.filter(t => {
    const p = S.proyectos.get(t.proyectoId); if (!p) return false;
    if (S.filtro.quien && t.asignado !== S.filtro.quien) return false;
    if (q && !normTxt([t.titulo, t.detalle, t.funcion, p.nombre].join(' ')).includes(q)) return false;
    if (sinEstado || !T.filtro) return true;
    if (T.filtro === 'abiertas') return tareaAbierta(t);
    if (T.filtro === 'vencidas') return tareaVencida(t);
    if (T.filtro === 'semana') return tareaSemana(t);
    if (T.filtro === 'hechas') return hechaReciente(t);
    return true;
  });
}
function kpisTareasHtml() {
  const base = tareasFiltradas(true), ab = base.filter(tareaAbierta), ven = base.filter(tareaVencida), sem = base.filter(tareaSemana), hechas = base.filter(t => hechaReciente(t));
  const pct = (n) => (ab.length ? Math.round(n / ab.length * 100) : 0);
  return [
    { id: 'abiertas', nombre: 'Abiertas', n: ab.length, color: 'var(--st-progreso)', icono: 'tareas', d: base.length ? `${base.length - ab.length} hechas en total` : 'Aún no hay tareas', t: 'Solo las tareas abiertas' },
    { id: 'vencidas', nombre: 'Vencidas', n: ven.length, pct: pct(ven.length), color: 'var(--danger)', icono: 'alert', d: ven.length ? 'Ya pasó su fecha límite' : 'Ninguna vencida', t: 'Solo las vencidas' },
    { id: 'semana', nombre: 'Para esta semana', n: sem.length, pct: pct(sem.length), color: 'var(--st-ajustes)', icono: 'calendario', d: 'Vencen en los próximos 7 días', t: 'Solo las que vencen esta semana' },
    { id: 'hechas', nombre: 'Hechas', n: hechas.length, color: 'var(--st-terminado)', icono: 'check', d: 'En los últimos 7 días', t: 'Solo las hechas esta semana' },
  ].map(k => `<button type="button" class="kpi" style="--c:${k.color}" data-k="tkpi-${k.id}" data-ta-kpi="${k.id}" aria-pressed="${T.filtro === k.id}" title="${esc(k.t)}">
    <span class="kpi-ic">${ic(k.icono)}</span>${k.pct != null ? `<svg class="kpi-ring" viewBox="0 0 36 36" aria-hidden="true"><circle class="pista" cx="18" cy="18" r="15.9155" pathLength="100"></circle><circle class="valor" cx="18" cy="18" r="15.9155" pathLength="100" stroke-dasharray="${k.pct} 100" data-pct="${k.pct}" opacity="${k.pct ? 1 : 0}"></circle></svg>` : ''}
    <span class="kpi-l">${esc(k.nombre)}</span>
    <span class="kpi-n" data-num="${k.n}">${k.n}</span>
    <span class="kpi-d">${esc(k.d)}</span>
  </button>`).join('');
}
function tarjetaTarea(t) {
  const p = S.proyectos.get(t.proyectoId), v = infoVence(t), hecha = t.estado === 'hecha';
  return `<article class="ta-card${tareaVencida(t) ? ' vencida' : ''}${hecha ? ' hecha' : ''}" style="--c:${(ETA[t.estado] || ETA.pendiente).color}" data-k="tc-${esc(t.id)}" data-ta-abrir="${esc(t.id)}" tabindex="0" aria-label="${esc(t.titulo)}">
    ${t.funcion ? `<div class="tl-ets">${etiquetaFuncion(t.funcion, t.proyectoId)}</div>` : ''}
    <p class="ta-card-t">${esc(t.titulo)}</p>
    ${t.proyectoId ? `<button type="button" class="ta-card-p" data-abrir="${esc(t.proyectoId)}" title="Abrir el proyecto">${ic('board')}<span>${esc(p ? p.nombre : 'Proyecto')}</span></button>` : `<span class="ta-card-p">${ic('sol')}<span>Tarea diaria</span></span>`}
    <div class="meta"><span>${av(t.asignado, 'av-sm')}${esc(t.asignado && MI[t.asignado] ? nombre(t.asignado) : 'Sin asignar')}</span>${v ? `<span class="tag ${v.cls}">${esc(v.txt)}</span>` : ''}${t.prioridad === 'alta' && !hecha ? '<span class="tag prio-alta">Alta</span>' : ''}${extrasTarea(t, { area: false }).join('')}${hecha && t.hechaEn ? `<span>${esc(fmtRel(Number(t.hechaEn)))}</span>` : ''}</div>
  </article>`;
}
function htmlTareas() {
  const lista = tareasFiltradas(), limite = Date.now() - 14 * 86400000;
  const cols = T.filtro === 'hechas' ? ESTADOS_TAREA.filter(e => e.id === 'hecha') : T.filtro ? ESTADOS_TAREA.filter(e => e.id !== 'hecha') : ESTADOS_TAREA;
  const ab = lista.filter(tareaAbierta), ven = lista.filter(tareaVencida).length;
  const quien = S.filtro.quien && MI[S.filtro.quien] ? (S.filtro.quien === S.yo ? 'tuyas' : 'de ' + nombre(S.filtro.quien)) : '';
  const res = S.tareas.some(t => S.proyectos.has(t.proyectoId))
    ? `<b>${ab.length}</b> ${ab.length === 1 ? 'tarea abierta' : 'tareas abiertas'}${quien ? ' ' + esc(quien) : ''}${ven ? ` · <b class="late">${ven} ${ven === 1 ? 'vencida' : 'vencidas'}</b>` : ''}`
    : 'Reparte el trabajo de cada proyecto en tareas, con responsable y fecha límite. Arrástralas entre columnas para cambiar su estado.';
  return `<div class="ta-cab" data-k="ta-cab"><p class="ta-res">${res}</p><div class="row"><button type="button" class="btn btn-sm" data-seccion="tareas" title="Tus tareas de todos los proyectos y si se cumplieron a tiempo">${ic('tareas')}Mis tareas</button>${S.puedeEscribir ? `<button type="button" class="btn btn-sm btn-ink" data-accion="ta-nueva">${ic('plus')}Nueva tarea</button>` : ''}</div></div>
  <div class="board-scroll"><div class="board ta-board" style="--cols:${cols.length}">${cols.map(e => {
    let items = lista.filter(t => (t.estado || 'pendiente') === e.id), extra = '';
    if (e.id === 'hecha') {
      const n = items.length;
      items = items.filter(t => Number(t.hechaEn || t.actualizado) > limite).sort((a, b) => (Number(b.hechaEn) || 0) - (Number(a.hechaEn) || 0));
      if (n > items.length) extra = `<p class="col-empty ta-mas" data-k="tmas">y ${n - items.length} ${n - items.length === 1 ? 'hecha' : 'hechas'} hace más de 2 semanas</p>`;
    } else items.sort(ordenTareas);
    return `<section class="col ta-col" style="--c:${e.color}" data-k="tcol-${e.id}" aria-label="${esc(e.nombre)}"><header class="col-h"><span class="dot"></span><h3>${esc(e.nombre)}</h3><span class="count" data-pop>${items.length}</span></header><div class="col-b" data-ta-soltar="${e.id}">${items.map(tarjetaTarea).join('') || `<p class="col-empty" data-k="tvacio-${e.id}">${S.tareas.length ? 'Nada aquí' : 'Sin tareas'}</p>`}${extra}</div></section>`;
  }).join('')}</div></div>`;
}

/* ---------------------------------------------------------------- ventana de una tarea */
async function borrarTareaUI(b) {
  const id = T.editando, t = id && S.tareas.find(x => x.id === id); if (!t) return;
  if (!(T.seguroBorrar > Date.now() - 4000)) { T.seguroBorrar = Date.now(); b.textContent = '¿Seguro? Pulsa otra vez'; setTimeout(() => { if (b.isConnected && T.seguroBorrar && T.seguroBorrar <= Date.now() - 4000) b.textContent = 'Eliminar'; }, 4100); return; }
  T.seguroBorrar = 0;
  if (await TAREAS.borrar(id)) { cerrarModal('#mTarea'); toast(`Se eliminó «${t.titulo}».`); pintar(); }
}

/* ===== EQUIPO · DATOS (versión del hosting: api.php y MySQL) ===== */
/* Las personas, las áreas y los documentos de las tareas llegan con los datos del panel; cada cambio va a api.php. */
function esAdmin() { return !!S.esAdmin; }
function archivoLocal(a) { return Object.assign(a, { fecha: aLocal(a.fecha) }); }
function agregarTiempoLocal(x) { if (x && x.id && !S.tiempos.some(k => k.id === x.id)) S.tiempos.push(Object.assign(x, { creado: aLocal(x.creado), inicio: aLocal(x.inicio), fin: aLocal(x.fin) })); }
const PERSONAS = {
  conCorreo: true,
  suscribir() {},
  aplicar(j) {
    if (Array.isArray(j.usuarios)) aplicarPersonas(j.usuarios.map(u => ({ id: u.id, nombre: u.nombre, apellido: u.apellido || '', cargo: u.cargo || '', area: u.area || '', rol: u.esAdmin ? 'admin' : 'trabajador', activo: !(u.activo === false || u.activo === 0), color: Number(u.color) || 0, correo: u.correo || '', creado: Number(u.creado) || 0 })));
    if (Array.isArray(j.areas)) EQ.areas = normAreas(j.areas);
    if (Array.isArray(j.archivosTarea)) EQ.archivos = j.archivosTarea.map(archivoLocal);
    if (Array.isArray(j.usuarios)) EQ.listo = true;
  },
  async guardar(id, campos) {
    const r = await guardar(() => api('usuarioGuardar', { datos: Object.assign({ id }, campos) }));
    if (!r) return false;
    if (r.usuarios) PERSONAS.aplicar({ usuarios: r.usuarios });
    return true;
  },
  async crear(id, datos) {
    const r = await guardar(() => api('usuarioCrear', { datos: Object.assign({ id }, datos) }));
    if (!r || !r.clave) return null;
    if (r.usuarios) PERSONAS.aplicar({ usuarios: r.usuarios });
    return { clave: r.clave };
  },
  async restablecer(id) {
    try { const r = await api('restablecerClave', { datos: { usuario: id } }); refrescar(); return r.clave || null; } catch (x) { if (x.estado !== 401) toast(x.message); return null; }
  },
  async guardarAreas(lista) { const r = await guardar(() => api('areasGuardar', { datos: { areas: lista } })); if (r && r.areas) EQ.areas = normAreas(r.areas); return !!r; },
};
const DOCS = {
  puede() { return !!S.yo && !S.sinDb; },
  motivo() { return ''; },
  async subir(t, tipo, f) {
    const mb = S.maxArchivoMb || 50;
    if (f.size > mb * 1048576) { toast(`«${f.name}» pesa más de ${mb} MB.`); return false; }
    try {
      const bytes = new Uint8Array(await f.arrayBuffer()), h = await sha256(bytes);
      if (!h) throw new Error('Este navegador no puede preparar el archivo.');
      const ex = await api('archivosExistentes', { datos: { shas: [h] } });
      if (!(ex.existentes || []).includes(h)) await subirUnArchivo({ bytes, h }, () => {}, () => false);
      const r = await guardar(() => api('tareaArchivoGuardar', { datos: { tareaId: t.id, tipo: tipo === 'entregable' ? 'entregable' : 'doc', nombre: String(f.name || 'archivo').slice(0, 180), mime: f.type || '', tamano: f.size, sha: h } }));
      if (!r) return false;
      if (r.archivo && !EQ.archivos.some(a => a.id === r.archivo.id)) EQ.archivos.push(archivoLocal(r.archivo));
      return true;
    } catch (e) { if (e.estado !== 401) toast(`No se pudo subir «${f.name}». ${e.message || ''}`); return false; }
  },
  async bajar(a) {
    try { const b = await bajarArchivo(a.sha); await guardarArchivo(a.nombre, new Blob([b], { type: a.mime || 'application/octet-stream' })); }
    catch (e) { if (e.estado !== 401) toast('No se pudo descargar el archivo. ' + (e.message || '')); }
  },
  async borrar(a) { const r = await guardar(() => api('tareaArchivoBorrar', { datos: { id: a.id } })); if (r) EQ.archivos = EQ.archivos.filter(x => x.id !== a.id); return !!r; },
  async borrarDeTareas() { /* el servidor borra los archivos con la tarea */ },
};
const TIEMPO = {
  async crear(d) {
    const datos = { proyectoId: d.proyectoId || null, tareaId: d.tareaId || null, miembro: S.yo, minutos: d.minutos, fecha: d.fecha, nota: d.nota || '' };
    const r = await guardar(() => api('crearTiempo', { datos }));
    if (!r || !r.id) return null;
    if (!S.tiempos.some(x => x.id === r.id)) S.tiempos.push(Object.assign({ id: r.id, origen: 'manual', creado: Date.now(), por: S.yo }, datos));
    pintar();
    return r.id;
  },
};
/* Menos de 30 segundos es un clic por error y no se guarda; más de 12 horas se marca como cronómetro olvidado. */
async function iniciarCrono(pid, tid) {
  if (!S.yo) { mostrarLogin(); return; }
  const previo = S.cronos.get(S.yo), t = tid ? S.tareas.find(x => x.id === tid) : null, pr = (t ? t.proyectoId : pid) || null;
  S.cronos.set(S.yo, { proyectoId: pr, tareaId: tid || null, inicio: Date.now() });
  pintar();
  const r = await guardar(() => api('iniciarCrono', { datos: { proyectoId: pr, tareaId: tid || null, fecha: previo ? hoyISO(new Date(previo.inicio)) : hoyISO() } }));
  if (!r) { if (previo) S.cronos.set(S.yo, previo); else S.cronos.delete(S.yo); pintar(); return; }
  if (r.previo && r.previo.tiempo) agregarTiempoLocal(r.previo.tiempo);
  if (r.previo && previo) avisoCrono(Number(r.previo.minutos) || 0, Number(r.previo.segundos) || 0, previo);
}
async function detenerCrono(silencio, minimo = 30) {
  const c = S.cronos.get(S.yo); if (!c) return 0;
  S.cronos.delete(S.yo);
  pintar();
  const r = await guardar(() => api('detenerCrono', { datos: { fecha: hoyISO(new Date(c.inicio)), minimo } }));
  if (!r) { S.cronos.set(S.yo, c); pintar(); return 0; }
  const minutos = Number(r.minutos) || 0;
  if (r.tiempo) agregarTiempoLocal(r.tiempo);
  if (!silencio) avisoCrono(minutos, Number(r.segundos) || 0, c);
  pintar();
  return minutos;
}
/* ===== EQUIPO · FIN DATOS ===== */

/* =====================================================================
   Equipo: personas con nombre, apellido, cargo y área, y su tipo de
   usuario (administrador o trabajador). Las tareas llevan área, apoyo,
   documentos y tiempo registrado. Tareas diarias y productividad.
   ===================================================================== */
Object.assign(ICONOS, {
  sol: '<circle cx="12" cy="12" r="4"/><path d="M12 2.8v2.1M12 19.1v2.1M4.9 4.9l1.5 1.5M17.6 17.6l1.5 1.5M2.8 12h2.1M19.1 12h2.1M4.9 19.1l1.5-1.5M17.6 6.4l1.5-1.5"/>',
  equipo: '<circle cx="12" cy="7.6" r="3.1"/><circle cx="5.2" cy="9.6" r="2.2"/><circle cx="18.8" cy="9.6" r="2.2"/><path d="M6.6 20a5.4 5.4 0 0 1 10.8 0M1.9 18.2a3.6 3.6 0 0 1 5-3.3M22.1 18.2a3.6 3.6 0 0 0-5-3.3"/>',
  barras: '<path d="M4 20.5h16"/><rect x="5.5" y="11" width="3" height="7" rx="1"/><rect x="10.5" y="5.5" width="3" height="12.5" rx="1"/><rect x="15.5" y="8.5" width="3" height="9.5" rx="1"/>',
  clip: '<path d="M20 11.4l-7.9 7.9a5 5 0 0 1-7.1-7.1l8.5-8.5a3.3 3.3 0 0 1 4.7 4.7l-8.5 8.5a1.7 1.7 0 0 1-2.4-2.4l7.9-7.9"/>',
  entregable: '<path d="M14 3H6.5A1.5 1.5 0 0 0 5 4.5v15A1.5 1.5 0 0 0 6.5 21h11a1.5 1.5 0 0 0 1.5-1.5V8z"/><path d="M14 3v5h5M9 14.5l2 2 4-4"/>',
  areas: '<rect x="3.5" y="3.5" width="7" height="7" rx="1.8"/><rect x="13.5" y="3.5" width="7" height="7" rx="1.8"/><rect x="3.5" y="13.5" width="7" height="7" rx="1.8"/><rect x="13.5" y="13.5" width="7" height="7" rx="1.8"/>',
  cronometro: '<circle cx="12" cy="13.5" r="7.5"/><path d="M12 9.5v4l2.6 1.6M10 2.5h4M18.4 6.1l1.5-1.5"/>',
  chev: '<path d="M6.5 9.5l5.5 5.5 5.5-5.5"/>',
  flechaIzq: '<path d="M14.5 6l-6 6 6 6"/>',
  flechaDer: '<path d="M9.5 6l6 6-6 6"/>',
});

/* Las cinco personas de siempre: si no tienen datos guardados, salen con su cargo, su área y su tipo de usuario. */
const MIEMBROS_BASE = MIEMBROS.map(m => ({ id: m.id, nombre: m.nombre }));
const PERSONAS_BASE = {
  david: { cargo: 'CEO', area: 'direccion', rol: 'admin' },
  oscar: { cargo: 'Director Creativo', area: 'diseno', rol: 'trabajador' },
  nicolas: { cargo: 'Desarrollador front', area: 'tecnologia', rol: 'admin' },
  yhonatan: { cargo: 'Desarrollador back', area: 'tecnologia', rol: 'trabajador' },
  alejandro: { cargo: 'Project Manager', area: 'direccion', rol: 'trabajador' },
};
const AREAS_BASE = [
  { id: 'direccion', nombre: 'Dirección' },
  { id: 'diseno', nombre: 'Diseño' },
  { id: 'tecnologia', nombre: 'Tecnología' },
  { id: 'comercial', nombre: 'Comercial' },
  { id: 'marketing', nombre: 'Marketing' },
];
const ROLES = { admin: 'Administrador', trabajador: 'Trabajador' };
const COLORES_PERSONA = 12;
/* Estados que cuentan como entregar o terminar: para llegar a ellos hace falta tiempo registrado. */
const ENTREGA = ['revision', 'hecha'];
const RX_USUARIO = /^[a-z0-9][a-z0-9._-]{1,29}$/;
const EQ = {
  areas: AREAS_BASE.map(a => Object.assign({}, a)), archivos: [], listo: false,
  vista: 'personas', q: '', area: '', persona: null, ptab: 'pendientes',
  per: ['semana', 'mes', 'ant', '90', 'todo'].includes(lsGet('vitrina.prPer', '')) ? lsGet('vitrina.prPer', '') : 'mes',
  prArea: '', prod: null, pdTab: 'asignadas', ed: null, tt: null, areasEd: null,
};

function baseDe(id) {
  const b = MIEMBROS_BASE.find(m => m.id === id);
  return b ? Object.assign({ nombre: b.nombre, apellido: '', activo: true }, PERSONAS_BASE[id]) : {};
}
function hashTxt(t) { let h = 0; for (const c of String(t)) h = (h * 31 + c.charCodeAt(0)) >>> 0; return h; }
/* Pone la lista de personas en MIEMBROS (solo las que tienen acceso, en orden) y en MI (todas, para los nombres). */
function aplicarPersonas(lista) {
  const orden = new Map(MIEMBROS_BASE.map((m, i) => [m.id, i]));
  const todas = (lista || []).filter(p => p && /^[a-z0-9][a-z0-9._-]{0,39}$/.test(String(p.id || ''))).map(p => ({
    id: String(p.id), nombre: limpiarTx(p.nombre, 80) || String(p.id), apellido: limpiarTx(p.apellido, 80), cargo: limpiarTx(p.cargo, 80),
    area: p.area ? String(p.area).slice(0, 40) : '', rol: p.rol === 'admin' ? 'admin' : 'trabajador', activo: p.activo !== false,
    colorN: Number(p.color) || 0, correo: typeof p.correo === 'string' ? p.correo : '', creado: Number(p.creado) || 0,
  }));
  todas.sort((a, b) => (orden.has(a.id) ? orden.get(a.id) : 99) - (orden.has(b.id) ? orden.get(b.id) : 99) || a.creado - b.creado || a.nombre.localeCompare(b.nombre, 'es'));
  for (const p of todas) {
    if (!(p.colorN >= 1 && p.colorN <= COLORES_PERSONA)) p.colorN = orden.has(p.id) ? orden.get(p.id) + 1 : 6 + (hashTxt(p.id) % (COLORES_PERSONA - 5));
    p.color = `var(--m${p.colorN})`;
    p.ini = ((p.nombre[0] || '?') + (p.apellido ? p.apellido[0] : '')).toUpperCase();
    p.completo = p.apellido ? `${p.nombre} ${p.apellido}` : p.nombre;
  }
  /* Si dos personas se llaman igual, se distinguen por la inicial del apellido. */
  const veces = new Map();
  for (const p of todas) if (p.activo) veces.set(normTxt(p.nombre), (veces.get(normTxt(p.nombre)) || 0) + 1);
  for (const p of todas) p.corto = veces.get(normTxt(p.nombre)) > 1 && p.apellido ? `${p.nombre} ${p.apellido[0]}.` : p.nombre;
  MIEMBROS.length = 0;
  for (const k of Object.keys(MI)) delete MI[k];
  for (const p of todas) { MI[p.id] = p; if (p.activo) MIEMBROS.push(p); }
}
aplicarPersonas(MIEMBROS_BASE.map(m => Object.assign({ id: m.id }, baseDe(m.id))));
/* El color que sigue libre para una persona nueva. */
function colorLibre() {
  const usados = new Set(MIEMBROS.map(m => m.colorN));
  for (let c = 1; c <= COLORES_PERSONA; c++) if (!usados.has(c)) return c;
  return 1 + (MIEMBROS.length % COLORES_PERSONA);
}
function normAreas(l) {
  if (!Array.isArray(l)) return AREAS_BASE.map(a => Object.assign({}, a));
  const out = [], vistos = new Set();
  for (const a of l) {
    const id = String((a && a.id) || '').slice(0, 40), nom = limpiarTx(a && a.nombre, 60);
    if (!id || !nom || vistos.has(id)) continue;
    vistos.add(id); out.push({ id, nombre: nom });
  }
  return out;
}
function nombreArea(id) { const a = id && EQ.areas.find(x => x.id === id); return a ? a.nombre : ''; }
function colorArea(id) { const i = EQ.areas.findIndex(x => x.id === id); return i < 0 ? 'var(--muted)' : COLORES_FUNCION[i % COLORES_FUNCION.length]; }
/* Horas con un decimal; si es menos de una hora, en minutos (para que 1 minuto no se vea como «0 h»). */
function fmtHoras(min) { min = Number(min) || 0; return min > 0 && min < 60 ? fmtDur(min) : fmtH(min); }
function nombreCompleto(id) { return (MI[id] && MI[id].completo) || nombre(id); }
function subPersona(m) { return m ? [m.cargo, nombreArea(m.area)].filter(Boolean).join(' · ') || ROLES[m.rol] : ''; }
function idDesdeNombre(n, a) {
  const base = normUsuario(String(n || '').split(/\s+/)[0] + (a ? String(a).trim()[0] || '' : '')).replace(/[^a-z0-9]/g, '').slice(0, 20) || 'persona';
  let id = base.length < 2 ? base + '1' : base, i = 2;
  while (MI[id]) id = base + i++;
  return id;
}

/* ---------------------------------------------------------------- tareas: apoyo, área, tiempo y documentos */
function apoyoDe(t) { return Array.isArray(t && t.apoyo) ? t.apoyo.filter(x => typeof x === 'string') : []; }
function participa(t, id) { return !!t && !!id && (t.asignado === id || apoyoDe(t).includes(id)); }
function minutosTarea(tid) { return S.tiempos.filter(x => x.tareaId === tid).reduce((s, x) => s + (Number(x.minutos) || 0), 0); }
function archivosDe(tid, tipo) { return EQ.archivos.filter(a => a.tareaId === tid && (!tipo || (tipo === 'entregable' ? a.tipo === 'entregable' : a.tipo !== 'entregable'))); }
function apoyoHtml(t, cls = 'av-sm') {
  const l = apoyoDe(t).filter(x => MI[x]); if (!l.length) return '';
  return `<span class="ta-apoyo" title="Apoyo: ${esc(l.map(nombre).join(', '))}">${l.slice(0, 3).map(x => av(x, cls)).join('')}${l.length > 3 ? `<span class="ta-apoyo-mas">+${l.length - 3}</span>` : ''}</span>`;
}
/* Lo que se suma a la línea de una tarea: área, apoyo, tiempo y documentos. */
function extrasTarea(t, op = {}) {
  const min = minutosTarea(t.id), docs = EQ.archivos.filter(a => a.tareaId === t.id).length;
  return [
    op.area !== false && nombreArea(t.area) ? `<span class="ta-area" style="--fx:${colorArea(t.area)}">${esc(nombreArea(t.area))}</span>` : '',
    apoyoHtml(t),
    min ? `<span class="ta-min" title="Tiempo registrado">${ic('clock')}${esc(fmtDur(min))}</span>` : '',
    docs ? `<span class="ta-docs" title="${docs} ${docs === 1 ? 'archivo' : 'archivos'}">${ic('clip')}${docs}</span>` : '',
  ].filter(Boolean);
}
/* Un administrador puede cerrar sin tiempo la tarea de otra persona (no una en la que él participa). */
function exentoTiempo(t) { return esAdmin() && !!t && !participa(t, S.yo); }

/* ---------------------------------------------------------------- desplegable de personas con buscador */
const CBX = { el: null, q: '', i: 0, lista: [] };
function cbIniciar(el, op) { if (!el) return; el._cb = Object.assign({ multi: false, valor: op && op.multi ? [] : '' }, op); cbPintar(el); }
function cbPoner(el, v) {
  if (!el || !el._cb) return;
  el._cb.valor = el._cb.multi ? [...new Set((Array.isArray(v) ? v : []).filter(x => MI[x]))] : (MI[v] ? v : '');
  cbPintar(el);
}
function cbValor(el) { if (!el || !el._cb) return null; return el._cb.multi ? el._cb.valor.slice() : (el._cb.valor || null); }
function cbPintar(el) {
  const o = el._cb; if (!o) return;
  const dis = !!o.deshabilitado;
  if (o.multi) {
    el.innerHTML = `<div class="cb-chips">${o.valor.map(id => `<span class="cb-chip" style="--m:${MI[id] ? MI[id].color : 'var(--muted)'}">${av(id, 'av-sm')}<span>${esc(nombre(id))}</span>${dis ? '' : `<button type="button" class="cb-x" data-cb-quitar="${esc(id)}" aria-label="Quitar a ${esc(nombre(id))}" title="Quitar">${ic('x')}</button>`}</span>`).join('')}${dis ? (o.valor.length ? '' : '<span class="cb-nadie">Nadie</span>') : `<button type="button" class="cb-add" data-cb-abrir aria-haspopup="listbox" aria-expanded="false">${ic('plus')}<span>${o.valor.length ? 'Agregar' : esc(o.placeholder || 'Agregar')}</span></button>`}</div>`;
    return;
  }
  const m = MI[o.valor];
  el.innerHTML = `<button type="button" class="cb-btn" data-cb-abrir aria-haspopup="listbox" aria-expanded="false"${dis ? ' disabled' : ''}>${m ? av(m.id) : `<span class="av av-none" aria-hidden="true">${ic('user')}</span>`}<span class="cb-tx"><b>${esc(m ? m.completo : (o.vacio || 'Sin asignar'))}</b>${m ? `<small>${esc(subPersona(m))}</small>` : ''}</span>${ic('chev', 'cb-chev')}</button>`;
}
function cbAbrir(el) {
  if (!el || !el._cb || el._cb.deshabilitado) return;
  if (CBX.el === el) { cbCerrar(true); return; }
  if (CBX.el) cbCerrar();
  const pop = $('#cbPop');
  CBX.el = el; CBX.q = ''; CBX.i = 0;
  $('#cbQ').value = '';
  $('#cbQ').placeholder = el._cb.multi ? 'Buscar a quién pedir apoyo' : 'Buscar por nombre, cargo o área';
  cbLista();
  const b = el.querySelector('[data-cb-abrir]'); if (b) b.setAttribute('aria-expanded', 'true');
  abrirPopover(pop);
  cbUbicar();
  setTimeout(() => $('#cbQ').focus({ preventScroll: true }), 10);
}
function cbUbicar() {
  const el = CBX.el, pop = $('#cbPop'); if (!el || pop.hidden) return;
  const ref = el.querySelector('[data-cb-abrir]') || el;
  const b = ref.getBoundingClientRect(), r = el.getBoundingClientRect(), cw = document.documentElement.clientWidth, ch = innerHeight;
  const w = Math.min(Math.max(r.width, 300), cw - 16);
  pop.style.width = w + 'px';
  pop.style.left = Math.round(Math.min(Math.max(8, r.left), cw - w - 8)) + 'px';
  const alto = Math.min(380, pop.offsetHeight || 380);
  if (b.bottom + 6 + alto > ch - 8 && b.top - 6 - alto > 8) { pop.style.top = 'auto'; pop.style.bottom = Math.round(ch - b.top + 6) + 'px'; pop.style.transformOrigin = '50% 100%'; }
  else { pop.style.bottom = 'auto'; pop.style.top = Math.round(Math.min(b.bottom + 6, ch - 120)) + 'px'; pop.style.transformOrigin = '50% 0'; }
}
function cbLista() {
  const el = CBX.el; if (!el) return;
  const o = el._cb, q = CBX.q.trim(), nq = normTxt(q), fuera = new Set(o.excluir ? o.excluir() : []);
  let gente = MIEMBROS.filter(m => !fuera.has(m.id));
  if (nq) gente = gente.filter(m => normTxt([m.completo, m.cargo, nombreArea(m.area), m.id].join(' ')).includes(nq));
  if (!nq && S.yo) gente.sort((a, b) => Number(b.id === S.yo) - Number(a.id === S.yo));
  const items = [];
  if (!o.multi && !nq) items.push({ id: '', html: `<span class="av av-none" aria-hidden="true">${ic('user')}</span><span class="cb-tx"><b>${esc(o.vacio || 'Sin asignar')}</b></span>` });
  for (const m of gente) items.push({ id: m.id, html: `${av(m.id)}<span class="cb-tx"><b>${esc(m.completo)}${m.id === S.yo ? ' <span class="cb-tu">(tú)</span>' : ''}</b><small>${esc(subPersona(m))}</small></span>` });
  if (o.crear && esAdmin() && S.puedeEscribir) items.push({ id: '__crear', html: `<span class="cb-mas">${ic('plus')}</span><span class="cb-tx"><b>${q ? `Crear a «${esc(q)}»` : 'Crear una persona nueva'}</b><small>Con su usuario y contraseña para entrar</small></span>` });
  CBX.lista = items;
  if (CBX.i >= items.length) CBX.i = Math.max(0, items.length - 1);
  const sel = new Set(o.multi ? o.valor : [o.valor || '']);
  $('#cbL').innerHTML = items.map((x, i) => `<li role="option" id="cbo-${i}" class="cb-op${i === CBX.i ? ' activo' : ''}${x.id === '__crear' ? ' cb-crear' : ''}" data-cb-op="${esc(x.id)}" aria-selected="${sel.has(x.id) && x.id !== '__crear'}">${x.html}${sel.has(x.id) && x.id !== '__crear' ? `<span class="cb-ok">${ic('check')}</span>` : ''}</li>`).join('') || `<li class="cb-vacio">Nadie coincide con «${esc(q)}».</li>`;
  $('#cbQ').setAttribute('aria-activedescendant', items.length ? 'cbo-' + CBX.i : '');
  const act = $('#cbL .activo'); if (act) act.scrollIntoView({ block: 'nearest' });
}
function cbElegir(id) {
  const el = CBX.el; if (!el) return;
  const o = el._cb;
  if (id === '__crear') {
    const q = CBX.q.trim();
    cbCerrar();
    abrirPersonaEd(null, { nombre: q, alCrear: (nid) => { if (o.multi) { if (!o.valor.includes(nid)) o.valor.push(nid); } else o.valor = nid; cbPintar(el); if (o.alCambiar) o.alCambiar(cbValor(el)); } });
    return;
  }
  if (o.multi) {
    const i = o.valor.indexOf(id);
    if (i >= 0) o.valor.splice(i, 1); else if (MI[id]) o.valor.push(id);
    cbPintar(el);
    const b = el.querySelector('[data-cb-abrir]'); if (b) b.setAttribute('aria-expanded', 'true');
    cbLista(); cbUbicar();
    if (o.alCambiar) o.alCambiar(cbValor(el));
    $('#cbQ').focus({ preventScroll: true });
    return;
  }
  o.valor = MI[id] ? id : '';
  cbPintar(el);
  cbCerrar(true);
  if (o.alCambiar) o.alCambiar(cbValor(el));
}
function cbCerrar(foco) {
  const el = CBX.el, pop = $('#cbPop');
  CBX.el = null;
  if (pop && !pop.hidden) cerrarPopover(pop);
  if (el) { const b = el.querySelector('[data-cb-abrir]'); if (b) { b.setAttribute('aria-expanded', 'false'); if (foco) b.focus({ preventScroll: true }); } }
}
function cbTecla(e) {
  const n = CBX.lista.length;
  if (e.key === 'ArrowDown' || e.key === 'ArrowUp') { e.preventDefault(); if (!n) return; CBX.i = (CBX.i + (e.key === 'ArrowDown' ? 1 : -1) + n) % n; cbLista(); return; }
  if (e.key === 'Enter') { e.preventDefault(); const x = CBX.lista[CBX.i]; if (x) cbElegir(x.id); return; }
  if (e.key === 'Escape') { e.preventDefault(); e.stopPropagation(); cbCerrar(true); return; }
  if (e.key === 'Tab') cbCerrar();
}
/* ---------------------------------------------------------------- ventana de una tarea: área, apoyo, tiempo y documentos */
function abrirTarea(id, pidNueva, asigNueva, opc = {}) {
  const t = id ? S.tareas.find(x => x.id === id) : null;
  if (id && !t) return;
  if (t) avisosDeTareaVistos(t.id);
  if (!t && !S.puedeEscribir) { toast('Solo tienes acceso de lectura en este panel.'); return; }
  T.editando = t ? t.id : null; T.seguroBorrar = 0; T.mano = false; T.verRegs = false; T.docsNuevos = []; T.subiendo = 0;
  const diaria = t ? !t.proyectoId : pidNueva === '__diaria';
  const pid = t ? (t.proyectoId || '__diaria') : diaria ? '__diaria' : pidNueva || (S.detalle && S.detalle !== '__ejemplo' ? S.detalle : '');
  const ps = [...S.proyectos.values()].sort((a, b) => String(a.nombre).localeCompare(String(b.nombre), 'es'));
  $('#mTareaT').textContent = t ? (diaria ? 'Tarea diaria' : 'Tarea') : (diaria ? 'Nueva tarea diaria' : 'Nueva tarea');
  $('#ktProyecto').innerHTML = (pid ? '' : '<option value="">Elige el proyecto</option>') + `<option value="__diaria"${pid === '__diaria' ? ' selected' : ''}>Tarea diaria · sin proyecto</option>` + ps.map(p => `<option value="${esc(p.id)}"${p.id === pid ? ' selected' : ''}>${esc(p.nombre)}</option>`).join('');
  $('#ktProyecto').disabled = !!t;
  $('#ktTitulo').value = t ? t.titulo : '';
  $('#ktFuncion').value = t ? t.funcion || '' : (pid && !diaria && TL.funcion && S.detalle === pid ? TL.funcion : '');
  sugerenciasFuncion(diaria ? '' : pid);
  const asig = t ? t.asignado || '' : asigNueva && MI[asigNueva] ? asigNueva : diaria ? (S.yo || '') : ((S.proyectos.get(pid) || {}).encargado || S.yo || '');
  prepararGenteTarea(t, asig);
  $('#ktEstado').innerHTML = ESTADOS_TAREA.map(e => `<option value="${e.id}"${e.id === (t ? t.estado || 'pendiente' : 'pendiente') ? ' selected' : ''}>${esc(e.nombre)}</option>`).join('');
  $('#ktPrio').innerHTML = PRIOS.map(x => `<option value="${x.id}"${x.id === (t ? t.prioridad || 'media' : 'media') ? ' selected' : ''}>${esc(x.nombre)}</option>`).join('');
  $('#ktVence').value = t ? t.vence || '' : (opc.vence || (diaria ? (DI.dia || hoyISO()) : ''));
  marcarDiariaModal(diaria);
  $('#ktDetalle').value = t ? t.detalle || '' : '';
  $('#ktInfo').textContent = t ? `Creada por ${nombre(t.creadoPor)} ${fmtRel(Number(t.creado))}${t.estado === 'hecha' && t.hechaPor ? ` · hecha por ${nombre(t.hechaPor)} ${fmtRel(Number(t.hechaEn))}` : ''}.` : '';
  $('#ktInfo').hidden = !t;
  $('#ktIrProyecto').hidden = !t || diaria || S.detalle === t.proyectoId;
  $('#ktError').textContent = '';
  const b = $('#ktBorrar'); b.hidden = !t || !puedeBorrarTarea(t); b.textContent = 'Eliminar';
  $$('#fTarea input, #fTarea select, #fTarea textarea').forEach(x => { if (x.id !== 'ktProyecto') x.disabled = !S.puedeEscribir; });
  $('#ktGuardar').hidden = !S.puedeEscribir;
  $('#ktMano').hidden = true;
  pintarMedidor(true); pintarDocsTarea(true);
  abrirModal('#mTarea');
  setTimeout(() => (pid || t ? $('#ktTitulo') : $('#ktProyecto')).focus(), 40);
}
/* Una tarea diaria no tiene función ni fecha límite: tiene el día en que toca. */
function marcarDiariaModal(diaria) {
  $('#ktVenceL').textContent = diaria ? 'Día' : 'Fecha límite';
  $('#ktFuncionW').hidden = diaria;
}
function prepararGenteTarea(t, asig) {
  const sa = $('#ktArea'), ea = $('#ktAsignado'), ep = $('#ktApoyo'), ro = !S.puedeEscribir;
  sa.innerHTML = '<option value="">Sin área</option>' + EQ.areas.map(a => `<option value="${esc(a.id)}">${esc(a.nombre)}</option>`).join('') + (t && t.area && !EQ.areas.some(a => a.id === t.area) ? `<option value="${esc(t.area)}">Área que ya no existe</option>` : '');
  sa.value = t ? (t.area || '') : ((MI[asig] && EQ.areas.some(a => a.id === MI[asig].area) && MI[asig].area) || '');
  sa.dataset.tocado = t && t.area ? '1' : '';
  cbIniciar(ea, {
    vacio: 'Sin asignar', crear: true, deshabilitado: ro,
    alCambiar: (v) => {
      if (!sa.dataset.tocado && MI[v] && EQ.areas.some(a => a.id === MI[v].area)) sa.value = MI[v].area;
      if (v && ep._cb && ep._cb.valor.includes(v)) { ep._cb.valor = ep._cb.valor.filter(x => x !== v); cbPintar(ep); }
    },
  });
  cbPoner(ea, MI[asig] ? asig : '');
  cbIniciar(ep, { multi: true, placeholder: 'Agregar apoyo', crear: true, deshabilitado: ro, excluir: () => [cbValor(ea)].filter(Boolean) });
  cbPoner(ep, t ? apoyoDe(t).filter(x => x !== t.asignado) : []);
}
async function guardarTarea(e) {
  e.preventDefault();
  const err = $('#ktError'), titulo = limpiarTx($('#ktTitulo').value, 160), sel = $('#ktProyecto').value, diaria = sel === '__diaria';
  if (!sel) { err.textContent = 'Elige el proyecto o «Tarea diaria».'; $('#ktProyecto').focus(); return; }
  if (!titulo) { err.textContent = 'Escribe la tarea.'; $('#ktTitulo').focus(); return; }
  if (CBX.el) cbCerrar();
  const asignado = cbValor($('#ktAsignado'));
  const datos = {
    titulo, funcion: diaria ? null : (limpiarTx($('#ktFuncion').value, 80) || null), asignado, apoyo: (cbValor($('#ktApoyo')) || []).filter(x => x !== asignado),
    area: $('#ktArea').value || null, estado: $('#ktEstado').value, prioridad: $('#ktPrio').value,
    vence: $('#ktVence').value || (diaria ? (DI.dia || hoyISO()) : null), detalle: String($('#ktDetalle').value).trim().slice(0, 2000),
  };
  const b = $('#ktGuardar'); b.disabled = true;
  const editando = T.editando, antes = editando && S.tareas.find(x => x.id === editando);
  const id = editando ? ((await TAREAS.actualizar(editando, datos)) ? editando : null) : await TAREAS.crear(Object.assign({ proyectoId: diaria ? null : sel }, datos));
  b.disabled = false;
  if (!id) return;
  const cola = editando ? [] : (T.docsNuevos || []);
  cerrarModal('#mTarea');
  const nuevoAsig = datos.asignado && datos.asignado !== S.yo && (!antes || antes.asignado !== datos.asignado);
  if (!editando) toast(nuevoAsig ? `Tarea creada y asignada a ${nombre(datos.asignado)}.` : 'Tarea creada.');
  else if (nuevoAsig) toast(`Tarea asignada a ${nombre(datos.asignado)}.`);
  if (cola.length) subirDocsCola(id, cola);
  pintar();
}

/* ---------------------------------------------------------------- el medidor de tiempo, debajo del título */
function pintarMedidor(forzar) {
  const box = $('#ktMedidor'); if (!box) return;
  const t = T.editando && S.tareas.find(x => x.id === T.editando);
  if (!t) { box.hidden = true; box.innerHTML = ''; box._h = ''; $('#ktMano').hidden = true; return; }
  const regs = S.tiempos.filter(x => x.tareaId === t.id).sort((a, b) => String(b.fecha).localeCompare(String(a.fecha)) || (Number(b.creado) || 0) - (Number(a.creado) || 0));
  const min = regs.reduce((s, x) => s + (Number(x.minutos) || 0), 0);
  const c = S.yo && S.cronos.get(S.yo), aqui = !!c && c.tareaId === t.id;
  const otros = [...S.cronos].filter(([q, x]) => q !== S.yo && x.tareaId === t.id).map(([q]) => nombre(q));
  const falta = !min && !aqui && !ENTREGA.includes(t.estado) && !exentoTiempo(t);
  const ahora = otros.length ? ` · ${esc(listaY(otros))} ${otros.length === 1 ? 'trabaja' : 'trabajan'} en ella ahora` : '';
  const tx = aqui
    ? `<b class="kt-med-reloj mono" data-desde="${Number(c.inicio)}">00:00:00</b><span>Tu cronómetro corre en esta tarea${min ? ` · ya hay ${esc(fmtDur(min))}` : ''}${ahora}</span>`
    : `<b>${min ? esc(fmtDur(min)) + ' registradas' : 'Sin tiempo registrado'}</b><span>${falta ? 'Es obligatorio para entregarla o terminarla.' : min ? `${regs.length} ${regs.length === 1 ? 'registro' : 'registros'}` : 'Regístralo cuando trabajes en ella.'}${ahora}</span>`;
  const acc = !S.puedeEscribir || !S.yo ? '' : (aqui ? `<button type="button" class="btn btn-sm btn-ink" data-accion="kt-detener">${ic('stop')}Detener</button>` : `<button type="button" class="btn btn-sm btn-ink" data-accion="kt-iniciar">${ic('play')}Iniciar</button>`) + `<button type="button" class="btn btn-sm" data-accion="kt-mano" aria-expanded="${T.mano ? 'true' : 'false'}" aria-controls="ktMano">${ic('plus')}A mano</button>`;
  const lista = regs.length ? `<details class="kt-med-regs"${T.verRegs ? ' open' : ''}><summary>Ver los registros</summary><ul class="entries">${regs.map(x => `<li>${av(x.miembro, 'av-sm')}<span><span>${esc(nombre(x.miembro))} · ${esc(fmtDia(x.fecha))}</span>${x.nota ? `<br><span class="sub">${esc(x.nota)}</span>` : x.origen === 'cronometro' ? '<br><span class="sub">Cronómetro</span>' : ''}</span><span class="dur">${esc(fmtDur(x.minutos))}</span>${S.puedeEscribir && (x.miembro === S.yo || x.por === S.yo || esAdmin()) ? `<button type="button" class="x-btn" data-borrar-tiempo="${esc(x.id)}" title="Eliminar registro" aria-label="Eliminar registro">${ic('trash')}</button>` : '<span></span>'}</li>`).join('')}</ul></details>` : '';
  const html = `<div class="kt-med-in${aqui ? ' corriendo' : ''}${falta ? ' falta' : ''}"><span class="kt-med-ic">${ic('cronometro')}</span><div class="kt-med-tx">${tx}</div><div class="kt-med-acc">${acc}</div></div>${lista}`;
  box.hidden = false;
  if (forzar || box._h !== html) {
    box._h = html; box.innerHTML = html;
    const rl = box.querySelector('[data-desde]'); if (rl) rl.textContent = fmtReloj(Date.now() - Number(rl.dataset.desde));
  }
  $('#ktMano').hidden = !T.mano;
}
function abrirMano() {
  T.mano = !T.mano;
  if (T.mano) { $('#ktmHoras').value = ''; $('#ktmFecha').value = hoyISO(); $('#ktmNota').value = ''; $('#ktmError').textContent = ''; }
  pintarMedidor(true);
  if (T.mano) setTimeout(() => $('#ktmHoras').focus(), 30);
}
async function guardarMano() {
  const t = T.editando && S.tareas.find(x => x.id === T.editando); if (!t) return;
  const h = parseFloat(String($('#ktmHoras').value).replace(',', '.'));
  if (!(h >= 0.05 && h <= 24)) { $('#ktmError').textContent = 'Escribe las horas, entre 0,05 y 24. Por ejemplo, 1,5 es hora y media.'; $('#ktmHoras').focus(); return; }
  const b = $('#ktmGuardar'); b.disabled = true;
  const id = await TIEMPO.crear({ tareaId: t.id, proyectoId: t.proyectoId || null, minutos: Math.max(1, Math.round(h * 60)), fecha: $('#ktmFecha').value || hoyISO(), nota: limpiarTx($('#ktmNota').value, 140) });
  b.disabled = false;
  if (!id) return;
  T.mano = false;
  toast(`Se registraron ${fmtDur(Math.max(1, Math.round(h * 60)))} en «${t.titulo}».`);
  pintarMedidor(true);
  pintar();
}

/* ---------------------------------------------------------------- tiempo obligatorio para entregar o terminar */
async function asegurarTiempo(t, estado) {
  if (exentoTiempo(t) || minutosTarea(t.id) > 0) return true;
  const c = S.yo && S.cronos.get(S.yo);
  if (c && c.tareaId === t.id) { const m = await detenerCrono(true, 0); if (m >= 1 || minutosTarea(t.id) > 0) return true; }
  return pedirTiempo(t, estado);
}
/* Pide las horas en una ventana. Con soloPedir devuelve { minutos, fecha, nota } sin guardar (para una tarea nueva). */
function pedirTiempo(t, estado, soloPedir) {
  if (EQ.tt) { const x = EQ.tt; EQ.tt = null; x.resolver(x.soloPedir ? null : false); }
  return new Promise((resolver) => {
    EQ.tt = { t, estado, soloPedir, resolver };
    const p = t.proyectoId && S.proyectos.get(t.proyectoId);
    $('#ttTexto').innerHTML = `Para ${estado === 'hecha' ? 'terminar' : 'pasar a revisión'} <b>«${esc(t.titulo)}»</b> hace falta el tiempo que le dedicaste. Queda en el registro de horas${p ? ` de ${esc(p.nombre)}` : ''}.`;
    $('#ttHoras').value = ''; $('#ttFecha').value = hoyISO(); $('#ttNota').value = ''; $('#ttError').textContent = '';
    $('#ttOk').textContent = estado === 'hecha' ? 'Guardar y terminar' : 'Guardar y entregar';
    abrirModal('#mTiempoTarea');
    setTimeout(() => $('#ttHoras').focus(), 40);
  });
}
async function enviarTiempoTarea(e) {
  e.preventDefault();
  const x = EQ.tt; if (!x) { cerrarModal('#mTiempoTarea'); return; }
  const h = parseFloat(String($('#ttHoras').value).replace(',', '.'));
  if (!(h >= 0.05 && h <= 24)) { $('#ttError').textContent = 'Escribe las horas, entre 0,05 y 24. Por ejemplo, 1,5 es hora y media.'; $('#ttHoras').focus(); return; }
  const d = { minutos: Math.max(1, Math.round(h * 60)), fecha: $('#ttFecha').value || hoyISO(), nota: limpiarTx($('#ttNota').value, 140) };
  if (x.soloPedir) { EQ.tt = null; cerrarModal('#mTiempoTarea'); x.resolver(d); return; }
  const b = $('#ttOk'); b.disabled = true;
  const id = await TIEMPO.crear(Object.assign({ tareaId: x.t.id, proyectoId: x.t.proyectoId || null }, d));
  b.disabled = false;
  if (!id) return;
  EQ.tt = null; cerrarModal('#mTiempoTarea'); x.resolver(true);
}
function cancelarTiempoTarea() { const x = EQ.tt; EQ.tt = null; cerrarModal('#mTiempoTarea'); if (x) x.resolver(x.soloPedir ? null : false); }

/* Todos los cambios de estado pasan por aquí: la casilla, la lista, la ventana y los tableros. */
const TAREAS_BASE = { crear: TAREAS.crear, actualizar: TAREAS.actualizar, borrar: TAREAS.borrar };
TAREAS.actualizar = async function (id, campos, op) {
  const t = S.tareas.find(x => x.id === id);
  if (t && campos && ENTREGA.includes(campos.estado) && campos.estado !== (t.estado || 'pendiente') && !(op && op.sinTiempo) && !(await asegurarTiempo(t, campos.estado))) { pintar(); return false; }
  const antes = t ? apoyoDe(t) : [];
  const ok = await TAREAS_BASE.actualizar.call(TAREAS, id, campos);
  if (ok && t && campos && Array.isArray(campos.apoyo)) avisarApoyo(Object.assign({}, t, campos, { id }), campos.apoyo.filter(x => !antes.includes(x)));
  return ok;
};
TAREAS.crear = async function (t, op) {
  if (t && ENTREGA.includes(t.estado) && !(op && op.sinTiempo) && !exentoTiempo(t)) {
    const tiempo = await pedirTiempo({ titulo: t.titulo, proyectoId: t.proyectoId || null }, t.estado, true);
    if (!tiempo) return null;
    const id = await TAREAS_BASE.crear.call(TAREAS, Object.assign({}, t, { estado: 'curso' }));
    if (!id) return null;
    await TIEMPO.crear(Object.assign({ tareaId: id, proyectoId: t.proyectoId || null }, tiempo));
    await TAREAS_BASE.actualizar.call(TAREAS, id, { estado: t.estado });
    avisarApoyo(Object.assign({ id }, t), apoyoDe(t));
    return id;
  }
  const id = await TAREAS_BASE.crear.call(TAREAS, t);
  if (id) avisarApoyo(Object.assign({ id }, t), apoyoDe(t));
  return id;
};
TAREAS.borrar = async function (id) {
  const ok = await TAREAS_BASE.borrar.call(TAREAS, id);
  if (ok) DOCS.borrarDeTareas([id]);
  return ok;
};
/* A quien le piden apoyo le llega un aviso (en el hosting lo crea el servidor). */
function avisarApoyo(t, ids) {
  for (const para of ids || []) if (para && para !== t.asignado) AVISOS.crear({ para, tipo: 'apoyo', tareaId: t.id, proyectoId: t.proyectoId || null, titulo: String(t.titulo || '').slice(0, 160), vence: t.vence || null });
}

/* ---------------------------------------------------------------- documentos y entregables */
function filaArchivo(a, extra) {
  const quita = S.puedeEscribir && (a.por === S.yo || esAdmin());
  return `<li class="kt-file" data-k="ktf-${esc(a.id)}"><span class="kt-file-ic">${ic(a.tipo === 'entregable' ? 'entregable' : 'file')}</span><span class="kt-file-tx"><button type="button" class="linklike" data-doc-bajar="${esc(a.id)}" title="Descargar ${esc(a.nombre)}">${esc(a.nombre)}</button><small>${esc(fmtBytes(a.bytes))} · ${esc(nombre(a.por))} · ${esc(fmtRel(Number(a.fecha)))}${extra ? ' · ' + extra : ''}</small></span>${quita ? `<button type="button" class="x-btn" data-doc-borrar="${esc(a.id)}" title="Quitar" aria-label="Quitar ${esc(a.nombre)}">${ic('trash')}</button>` : '<span></span>'}</li>`;
}
function pintarDocsTarea(forzar) {
  const box = $('#ktDocs'); if (!box) return;
  const t = T.editando && S.tareas.find(x => x.id === T.editando);
  const docs = t ? archivosDe(t.id, 'doc') : [], ents = t ? archivosDe(t.id, 'entregable') : [], cola = t ? [] : (T.docsNuevos || []);
  const puede = S.puedeEscribir && DOCS.puede();
  const puedeEnt = !!t && puede && (participa(t, S.yo) || !t.asignado || esAdmin());
  const nd = docs.length + cola.length;
  const html = `<section class="kt-doc"><div class="kt-doc-h"><h3 class="sec-t">${ic('clip')}Documentos${nd ? `<span class="n">${nd}</span>` : ''}</h3>${puede ? `<label class="btn btn-sm kt-subir"><input type="file" data-doc-subir="doc" multiple>${ic('upload')}Adjuntar</label>` : ''}</div>
    ${nd ? `<ul class="kt-files">${docs.map(a => filaArchivo(a)).join('')}${cola.map((f, i) => `<li class="kt-file cola"><span class="kt-file-ic">${ic('file')}</span><span class="kt-file-tx"><b>${esc(f.name)}</b><small>${esc(fmtBytes(f.size))} · se sube al crear la tarea</small></span><button type="button" class="x-btn" data-doc-cola="${i}" title="Quitar" aria-label="Quitar ${esc(f.name)}">${ic('x')}</button></li>`).join('')}</ul>` : `<p class="kt-doc-vacio">${t || !puede ? 'Sin documentos.' : 'Adjunta lo que necesita la persona. Se sube al crear la tarea.'}</p>`}</section>
    ${t ? `<section class="kt-doc"><div class="kt-doc-h"><h3 class="sec-t">${ic('entregable')}Entregables${ents.length ? `<span class="n">${ents.length}</span>` : ''}</h3>${puedeEnt ? `<label class="btn btn-sm kt-subir"><input type="file" data-doc-subir="entregable" multiple>${ic('upload')}Subir entregable</label>` : ''}</div>
    ${ents.length ? `<ul class="kt-files">${ents.map(a => filaArchivo(a)).join('')}</ul>` : `<p class="kt-doc-vacio">${puedeEnt ? 'Cuando la termines, sube aquí lo que entregas.' : 'Aún no hay entregables.'}</p>`}</section>` : ''}
    ${T.subiendo ? `<p class="kt-subiendo"><span class="spinner" aria-hidden="true"></span>Subiendo ${T.subiendo} ${T.subiendo === 1 ? 'archivo' : 'archivos'}…</p>` : ''}${S.puedeEscribir && !DOCS.puede() && DOCS.motivo() ? `<p class="kt-doc-vacio">${esc(DOCS.motivo())}</p>` : ''}`;
  if (forzar || box._h !== html) { box._h = html; box.innerHTML = html; }
}
async function subirDocs(t, tipo, files) {
  const l = [...(files || [])]; if (!l.length || !t) return;
  T.subiendo += l.length; pintarDocsTarea();
  let ok = 0;
  for (const f of l) { if (await DOCS.subir(t, tipo, f)) ok++; T.subiendo = Math.max(0, T.subiendo - 1); pintarDocsTarea(); }
  if (ok) toast(ok === 1 ? (tipo === 'entregable' ? 'Se subió el entregable.' : 'Se adjuntó el documento.') : `Se subieron ${ok} archivos.`);
  pintar();
}
async function subirDocsCola(tid, files) {
  const t = S.tareas.find(x => x.id === tid) || { id: tid, proyectoId: null };
  toast(`Subiendo ${files.length} ${files.length === 1 ? 'documento' : 'documentos'}…`);
  let ok = 0;
  for (const f of files) if (await DOCS.subir(t, 'doc', f)) ok++;
  toast(ok === files.length ? (ok === 1 ? 'Se adjuntó el documento.' : `Se adjuntaron los ${ok} documentos.`) : `Se adjuntaron ${ok} de ${files.length} documentos.`);
  pintar();
}
async function borrarDoc(b) {
  const a = EQ.archivos.find(x => x.id === b.dataset.docBorrar); if (!a) return;
  if (b.dataset.seguro !== '1') { b.dataset.seguro = '1'; b.classList.add('seguro'); b.title = 'Pulsa otra vez para quitarlo'; setTimeout(() => { if (b.isConnected) { delete b.dataset.seguro; b.classList.remove('seguro'); b.title = 'Quitar'; } }, 3500); return; }
  if (await DOCS.borrar(a)) { toast(`Se quitó «${a.nombre}».`); pintar(); pintarDocsTarea(); }
}
/* Si se cancela un cambio de estado (falta el tiempo), la casilla o la lista vuelven a mostrar el estado real. */
function revertirControl(el) {
  const id = el.dataset.taHecha || el.dataset.taEstado, t = id && S.tareas.find(x => x.id === id); if (!t) return;
  if (el.matches('[data-ta-hecha]')) el.checked = t.estado === 'hecha'; else el.value = t.estado || 'pendiente';
}
/* El cronómetro de una tarea: lo enciende o lo apaga. */
async function cronoTarea(tid) {
  const t = S.tareas.find(x => x.id === tid); if (!t) return;
  const c = S.yo && S.cronos.get(S.yo);
  if (c && c.tareaId === tid) await detenerCrono(); else await iniciarCrono(t.proyectoId || null, t.id);
  pintar();
}
function dondeCrono(c) {
  const t = c.tareaId && S.tareas.find(x => x.id === c.tareaId), p = c.proyectoId && S.proyectos.get(c.proyectoId);
  return t ? (p ? `${t.titulo} · ${p.nombre}` : `${t.titulo} · Tarea diaria`) : p ? p.nombre : 'Proyecto';
}
function botonCrono(c) {
  const t = c.tareaId && S.tareas.find(x => x.id === c.tareaId);
  if (t) return `<button type="button" class="linklike" data-ta-abrir="${esc(t.id)}" title="Abrir la tarea">${esc(t.titulo)}</button>`;
  const p = S.proyectos.get(c.proyectoId);
  return `<button type="button" class="linklike" data-abrir="${esc(c.proyectoId)}">${esc(p ? p.nombre : 'Proyecto')}</button>`;
}
function avisoCrono(minutos, seg, c) {
  const t = c.tareaId && S.tareas.find(x => x.id === c.tareaId), p = c.proyectoId && S.proyectos.get(c.proyectoId);
  const donde = t ? `«${t.titulo}»` : p ? p.nombre : 'el proyecto';
  if (!minutos) toast('El cronómetro corrió menos de 30 segundos. No se registró tiempo.');
  else if (seg > 43200) toast(`Se guardaron ${fmtDur(minutos)} en ${donde}. El cronómetro quedó encendido por olvido: revisa ese registro.`);
  else toast(`Se registraron ${fmtDur(minutos)} en ${donde}.`);
}
function subTiempo(x) {
  const t = x.tareaId && S.tareas.find(k => k.id === x.tareaId);
  const l = [t ? '«' + t.titulo + '»' : '', x.nota || (x.origen === 'cronometro' ? 'Cronómetro' : '')].filter(Boolean);
  return l.length ? `<br><span class="sub">${esc(l.join(' · '))}</span>` : '';
}

/* ---------------------------------------------------------------- fechas */
const DIAS_CORTOS = ['Lun', 'Mar', 'Mié', 'Jue', 'Vie', 'Sáb', 'Dom'];
const DIAS_LARGOS = ['domingo', 'lunes', 'martes', 'miércoles', 'jueves', 'viernes', 'sábado'];
function sumarDias(iso, n) { const d = aFecha(iso); d.setDate(d.getDate() + n); return hoyISO(d); }
function lunesDe(iso) { const d = aFecha(iso); d.setDate(d.getDate() - ((d.getDay() + 6) % 7)); return hoyISO(d); }
function fmtDiaLargo(iso) {
  const d = aFecha(iso), h = diasHasta(iso), base = `${DIAS_LARGOS[d.getDay()]} ${fmtDia(iso)}`;
  return h === 0 ? 'Hoy, ' + base : h === -1 ? 'Ayer, ' + base : h === 1 ? 'Mañana, ' + base : base[0].toUpperCase() + base.slice(1);
}
function diaDe(t) { return t.vence || isoDeMs(t.creado); }

/* ---------------------------------------------------------------- tareas diarias (sin proyecto) */
const DI = { dia: hoyISO(), quien: null, yo: undefined, masHechas: false };
/* Una tarea diaria la ven quienes participan, quien la creó y los administradores. */
function visibleDiaria(t) { return esAdmin() || participa(t, S.yo) || t.creadoPor === S.yo; }
function quienDi() {
  if (DI.yo !== S.yo) { DI.yo = S.yo; DI.quien = null; DI.dia = hoyISO(); }
  if (!esAdmin()) return S.yo || '';
  if (DI.quien === null || (DI.quien && !MI[DI.quien])) DI.quien = S.yo || '';
  return DI.quien;
}
function diariasDe(q) { return S.tareas.filter(t => !t.proyectoId && visibleDiaria(t) && (!q || participa(t, q) || (t.creadoPor === q && !t.asignado))); }
function diariasNav() {
  const nb = $('#nbDiarias'); if (!nb) return;
  const hoy = hoyISO(), n = S.yo ? diariasDe(S.yo).filter(t => t.estado !== 'hecha' && diaDe(t) <= hoy).length : 0;
  nb.hidden = !n;
  if (n) ponerTexto(nb, String(n > 99 ? '99+' : n));
  nb.title = n ? `${n} ${n === 1 ? 'tarea diaria pendiente para hoy' : 'tareas diarias pendientes para hoy'}` : '';
}
function filaDiaria(t, q, atrasada) {
  const e = ETA[t.estado] || ETA.pendiente, hecha = t.estado === 'hecha';
  const c = S.yo && S.cronos.get(S.yo), corre = !!c && c.tareaId === t.id;
  const bits = [
    atrasada ? `<span class="late">Del ${esc(fmtDia(diaDe(t)))}</span>` : '',
    !q || q !== t.asignado ? `<span class="mt-quien">${av(t.asignado, 'av-sm')}${esc(t.asignado && MI[t.asignado] ? nombre(t.asignado) : 'Sin asignar')}</span>` : '',
    q && t.asignado !== q && apoyoDe(t).includes(q) ? '<span class="ta-apoyo-tag">Apoyo</span>' : '',
    ...extrasTarea(t),
    hecha && t.hechaEn ? `<span>Hecha ${esc(fmtRel(Number(t.hechaEn)))}</span>` : '',
    t.prioridad === 'alta' && !hecha ? '<span class="late">Prioridad alta</span>' : '',
    t.detalle ? ic('note') : '',
  ].filter(Boolean).join('<span class="sep" aria-hidden="true">·</span>');
  const puedeCrono = S.puedeEscribir && !!S.yo && !hecha && (participa(t, S.yo) || !t.asignado);
  return `<article class="ta-fila mt-fila di-fila${hecha ? ' hecha' : ''}${atrasada ? ' vencida' : ''}${corre ? ' corriendo' : ''}" data-k="di-${esc(t.id)}" style="--c:${e.color}">
    <label class="ta-check" title="${hecha ? 'Volver a «Por hacer»' : 'Marcar como hecha'}"><input type="checkbox" data-ta-hecha="${esc(t.id)}"${hecha ? ' checked' : ''}${S.puedeEscribir ? '' : ' disabled'} aria-label="${esc((hecha ? 'Hecha: ' : 'Marcar como hecha: ') + t.titulo)}"><span aria-hidden="true">${ic('check')}</span></label>
    <div class="mt-tx"><button type="button" class="ta-tx" data-ta-abrir="${esc(t.id)}"><b>${esc(t.titulo)}</b></button>${bits ? `<span class="sub">${bits}</span>` : ''}</div>
    <div class="di-acc">${puedeCrono || corre ? `<button type="button" class="di-crono${corre ? ' on' : ''}" data-di-crono="${esc(t.id)}" title="${corre ? 'Detener el cronómetro' : 'Iniciar el cronómetro en esta tarea'}" aria-label="${corre ? 'Detener el cronómetro' : 'Iniciar el cronómetro'}: ${esc(t.titulo)}">${ic(corre ? 'stop' : 'play')}${corre ? `<span class="mono" data-desde="${Number(c.inicio)}">${fmtReloj(Date.now() - c.inicio)}</span>` : ''}</button>` : ''}<select class="ta-estado" data-ta-estado="${esc(t.id)}" aria-label="Estado de «${esc(t.titulo)}»"${S.puedeEscribir ? '' : ' disabled'}>${ESTADOS_TAREA.map(x => `<option value="${x.id}"${x.id === (t.estado || 'pendiente') ? ' selected' : ''}>${esc(x.nombre)}</option>`).join('')}</select></div>
  </article>`;
}
function semanaDiHtml(q) {
  const lun = lunesDe(DI.dia), hoy = hoyISO(), base = diariasDe(q);
  const dias = DIAS_CORTOS.map((n, i) => {
    const d = sumarDias(lun, i), ts = base.filter(t => diaDe(t) === d), h = ts.filter(t => t.estado === 'hecha').length;
    const tit = `${fmtDiaLargo(d)}${ts.length ? ` · ${h} de ${ts.length} ${ts.length === 1 ? 'hecha' : 'hechas'}` : ' · sin tareas'}`;
    return `<button type="button" class="di-dia${d === hoy ? ' hoy' : ''}" data-di-dia="${d}" aria-pressed="${d === DI.dia}" data-k="did-${i}" title="${esc(tit)}" aria-label="${esc(tit)}"><span class="di-dn">${n}</span><span class="di-num">${aFecha(d).getDate()}</span><span class="di-pt" aria-hidden="true">${ts.length ? `<i style="width:${Math.round(h / ts.length * 100)}%"></i>` : ''}</span></button>`;
  }).join('');
  const sem = `${fmtDia(lun)} – ${fmtDia(sumarDias(lun, 6))}`;
  return `<button type="button" class="btn btn-ghost btn-icon btn-sm di-flecha" data-di-semana="-7" data-k="di-prev" title="Semana anterior" aria-label="Semana anterior">${ic('flechaIzq')}</button><div class="di-dias" data-k="di-dias" role="group" aria-label="Semana del ${esc(sem)}">${dias}</div><button type="button" class="btn btn-ghost btn-icon btn-sm di-flecha" data-di-semana="7" data-k="di-next" title="Semana siguiente" aria-label="Semana siguiente">${ic('flechaDer')}</button><button type="button" class="btn btn-sm di-hoy" data-di-dia="${hoy}" data-k="di-hoy"${DI.dia === hoy ? ' hidden' : ''}>Hoy</button>`;
}
function listaDiHtml(q, items, atrasadas) {
  const abiertas = items.filter(tareaAbierta).sort(ordenTareas), hechas = items.filter(t => !tareaAbierta(t)).sort((a, b) => (Number(b.hechaEn) || 0) - (Number(a.hechaEn) || 0));
  if (!items.length && !atrasadas.length) {
    const yo = q && q === S.yo;
    return vacioGrande('di-vacio', 'sol', 'var(--st-ajustes)', DI.dia === hoyISO() ? (yo ? 'Nada para hoy todavía' : 'Nada para hoy') : 'Nada para este día',
      'Escribe arriba lo que se va a hacer y pulsa Enter. Las tareas diarias no van en ningún proyecto: son el trabajo del día. Lo que quede sin hacer pasa al día siguiente.', '');
  }
  const grupos = [
    ['atrasadas', 'De días anteriores', 'var(--cu-ven)', atrasadas.sort((a, b) => diaDe(a).localeCompare(diaDe(b))), true],
    ['abiertas', 'Por hacer', 'var(--st-progreso)', abiertas, false],
    ['hechas', 'Hechas', 'var(--st-terminado)', hechas, false],
  ];
  let html = !abiertas.length && !atrasadas.length ? `<p class="ta-todo" data-k="di-todo">${ic('check')}Todo hecho en este día.</p>` : '';
  for (const [id, titulo, color, l, atr] of grupos) {
    if (!l.length) continue;
    const corta = id === 'hechas' && l.length > 8, vis = corta && !DI.masHechas ? l.slice(0, 8) : l;
    html += `<section class="mt-grupo" data-k="dig-${id}" style="--c:${color}" aria-label="${esc(titulo)}"><h3 class="mt-gt"><span class="dot" aria-hidden="true"></span>${esc(titulo)}<span class="n">${l.length}</span></h3><div class="mt-items">${vis.map(t => filaDiaria(t, q, atr)).join('')}</div>${corta ? `<button type="button" class="linklike mt-mas" data-accion="di-mas" data-k="di-mas">${DI.masHechas ? 'Ver menos' : `Ver las ${l.length} hechas`}</button>` : ''}</section>`;
  }
  return html;
}
function lateralDiHtml(q, items) {
  const dia = DI.dia, h = items.filter(t => t.estado === 'hecha').length, n = items.length, pct = n ? Math.round(h / n * 100) : 0;
  const regs = S.tiempos.filter(x => x.fecha === dia && (!q || x.miembro === q));
  const min = regs.reduce((s, x) => s + (Number(x.minutos) || 0), 0);
  const enDiarias = regs.filter(x => x.tareaId && !x.proyectoId).reduce((s, x) => s + (Number(x.minutos) || 0), 0);
  const lun = lunesDe(dia), base = diariasDe(q);
  const sem = DIAS_CORTOS.map((nm, i) => {
    const d = sumarDias(lun, i), ts = base.filter(t => diaDe(t) === d), hh = ts.filter(t => t.estado === 'hecha').length;
    const m = S.tiempos.filter(x => x.fecha === d && (!q || x.miembro === q)).reduce((s, x) => s + (Number(x.minutos) || 0), 0);
    return { nm, d, n: ts.length, h: hh, m };
  });
  const maxM = Math.max(60, ...sem.map(x => x.m));
  return `<section class="sec di-res" data-k="di-res"><h2><span class="sq" style="--c:var(--st-ajustes)">${ic('sol')}</span>${esc(dia === hoyISO() ? 'Hoy' : fmtDiaLargo(dia))}</h2>
      <div class="di-res-n"><b>${h}</b><span>de ${n} ${n === 1 ? 'tarea hecha' : 'tareas hechas'}</span></div>
      <div class="meter" aria-hidden="true"><i style="width:${pct}%"></i></div>
      <ul class="di-res-l"><li><span>${ic('clock')}Tiempo registrado</span><b>${esc(fmtDur(min))}</b></li>${min ? `<li><span>${ic('sol')}En tareas diarias</span><b>${esc(fmtDur(enDiarias))}</b></li>` : ''}</ul>
      <p class="mt-ayuda">Para entregar o terminar una tarea hace falta registrar el tiempo: con el cronómetro de la fila o a mano al abrirla.</p></section>
    <section class="sec" data-k="di-sem"><h2><span class="sq" style="--c:var(--st-progreso)">${ic('calendario')}</span>La semana</h2><div class="week-rows">${sem.map(x => `<div class="week-row di-sem-f${x.d === dia ? ' sel' : ''}" data-k="dis-${x.d}" title="${esc(fmtDiaLargo(x.d))}: ${x.h} de ${x.n} hechas · ${esc(fmtDur(x.m))}"><span class="di-sem-d">${x.nm}</span><div class="bar" style="--m:var(--st-progreso)"><i style="width:${(x.m / maxM * 100).toFixed(1)}%"></i></div><span class="v">${x.n ? `${x.h}/${x.n}` : '—'}</span></div>`).join('')}</div><p class="mt-ayuda">La barra es el tiempo registrado; el número, las tareas hechas del día.</p></section>`;
}
function pintarDiarias() {
  if (C.seccion !== 'diarias' || !$('#diarias')) return;
  const q = quienDi(), anima = !!C.entro.diarias && !C.pintandoSeccion && seccionVisible('diarias'), listas = T.cargadas || S.sinDb;
  const hoy = hoyISO(), base = diariasDe(q), items = base.filter(t => diaDe(t) === DI.dia);
  const atrasadas = DI.dia === hoy ? base.filter(t => tareaAbierta(t) && diaDe(t) < hoy) : [];
  const ti = q && q === S.yo ? 'Mis tareas diarias' : q ? `Tareas diarias de ${nombre(q)}` : 'Tareas diarias del equipo';
  if ($('#diTitulo').textContent !== ti) $('#diTitulo').textContent = ti;
  const ab = items.filter(tareaAbierta).length;
  const sub = !listas ? 'Cargando tareas…' : `${esc(fmtDiaLargo(DI.dia))}: ${items.length ? `<b>${ab} por hacer</b> y ${items.length - ab} ${items.length - ab === 1 ? 'hecha' : 'hechas'}` : 'sin tareas'}${atrasadas.length ? ` · <b class="late">${atrasadas.length} de días anteriores</b>` : ''}.`;
  const s = $('#diS'); if (s._h !== sub) { s._h = sub; s.innerHTML = sub; }
  const sq = $('#diQuien'); sq.hidden = !esAdmin();
  if (esAdmin()) {
    const opc = `<option value="${esc(S.yo || '')}">Mis tareas diarias</option>` + MIEMBROS.filter(m => m.id !== S.yo).map(m => `<option value="${m.id}">${esc(m.completo)}</option>`).join('') + '<option value="">Todo el equipo</option>';
    if (sq._h !== opc) { sq._h = opc; sq.innerHTML = opc; }
    if (sq.value !== q) sq.value = q;
  }
  $('#diNueva').hidden = !S.puedeEscribir;
  $('#diForm').hidden = !S.puedeEscribir;
  const ph = q && q !== S.yo ? `Nueva tarea para ${nombre(q)} este día` : 'Escribe una tarea para este día y pulsa Enter';
  if ($('#diTexto').placeholder !== ph) $('#diTexto').placeholder = ph;
  morph($('#diSemana'), semanaDiHtml(q), { animar: false });
  morph($('#diLista'), listas ? listaDiHtml(q, items, atrasadas) : '<div class="skel" data-k="di-skel"></div>', { animar: anima, alEntrar: (el, i) => MOV.blurInSm(el, Math.min(i, 8) * CASCADA.items) });
  morph($('#diLateral'), lateralDiHtml(q, items), { animar: anima });
}
function entradaDiarias(delay = 0) {
  C.entro.diarias = true;
  MOV.cardIn($('#diarias .crm-head'), delay, $$('#diarias .crm-head-tx > *, #diarias .crm-head .row > *'), 0.1, CASCADA.interior);
  $$('#diSemana .di-dia').forEach((el, i) => MOV.blurInSm(el, delay + 0.08 + i * CASCADA.nav));
  MOV.blurIn($('#diForm'), delay + 0.2);
  $$('#diLista > *').slice(0, 10).forEach((el, i) => MOV.fila(el, delay + 0.28 + i * CASCADA.filas));
  MOV.gelatina($('#diLateral'), delay);
}
async function agregarDiaria(e) {
  e.preventDefault();
  const inp = $('#diTexto'), titulo = limpiarTx(inp.value, 160);
  if (!titulo) { inp.focus(); return; }
  const q = quienDi(), asignado = q && MI[q] ? q : S.yo;
  const area = MI[asignado] && EQ.areas.some(a => a.id === MI[asignado].area) ? MI[asignado].area : null;
  inp.value = '';
  const id = await TAREAS.crear({ proyectoId: null, titulo, asignado, apoyo: [], area, vence: DI.dia, estado: 'pendiente', prioridad: 'media', detalle: '', funcion: null });
  if (!id) { inp.value = titulo; return; }
  if (asignado && asignado !== S.yo) toast(`Tarea diaria para ${nombre(asignado)}.`);
  pintar();
  inp.focus();
}

/* ---------------------------------------------------------------- Equipo: tarjetas por área */
function abiertasDe(id) { return tareasVivas().filter(t => t.asignado === id && tareaAbierta(t)); }
function filaPersona(m) {
  const ab = abiertasDe(m.id), v = ab.filter(tareaVencida).length;
  const tit = `${m.completo}${m.cargo ? ' · ' + m.cargo : ''}: ${ab.length} ${ab.length === 1 ? 'tarea abierta' : 'tareas abiertas'}${v ? `, ${v} ${v === 1 ? 'vencida' : 'vencidas'}` : ''}`;
  return `<button type="button" class="eq-p${m.activo ? '' : ' inactiva'}" data-eq-persona="${m.id}" data-k="eqp-${m.id}" title="${esc(tit)}">${av(m.id, 'av-md')}<span class="eq-p-tx"><b>${esc(m.completo)}${m.id === S.yo ? ' <span class="muted">(tú)</span>' : ''}</b><small>${esc(m.cargo || 'Sin cargo')}</small></span><span class="eq-p-r">${m.rol === 'admin' ? '<span class="eq-rol">Admin</span>' : ''}${!m.activo ? '<span class="eq-rol off">Sin acceso</span>' : ''}${ab.length ? `<span class="eq-n${v ? ' late' : ''}">${ab.length}</span>` : ''}</span></button>`;
}
function tarjetaArea(id, titulo, color, gente, vacia) {
  return `<section class="eq-area" style="--c:${color}" data-k="eqa-${esc(id)}" aria-label="${esc(titulo)}"><header class="eq-area-h"><span class="eq-dot" aria-hidden="true"></span><h3>${esc(titulo)}</h3><span class="eq-cuenta">${gente.length} ${gente.length === 1 ? 'persona' : 'personas'}</span></header><div class="eq-gente">${gente.map(filaPersona).join('') || `<p class="eq-vacia">${esc(vacia)}</p>`}</div></section>`;
}
function personasHtml() {
  const adm = esAdmin(), q = normTxt(EQ.q.trim());
  const coincide = m => !q || normTxt([m.completo, m.cargo, nombreArea(m.area), m.id].join(' ')).includes(q);
  const activos = MIEMBROS.filter(coincide), cards = [];
  EQ.areas.forEach((a, i) => {
    const g = activos.filter(m => m.area === a.id);
    if (g.length || (!q && adm)) cards.push(tarjetaArea(a.id, a.nombre, COLORES_FUNCION[i % COLORES_FUNCION.length], g, 'Nadie en esta área todavía.'));
  });
  const sin = activos.filter(m => !EQ.areas.some(a => a.id === m.area));
  if (sin.length) cards.push(tarjetaArea('__sin', 'Sin área', 'var(--muted)', sin, ''));
  const fuera = adm ? Object.values(MI).filter(m => !m.activo && coincide(m)) : [];
  if (fuera.length) cards.push(tarjetaArea('__fuera', 'Sin acceso', 'var(--line-2)', fuera, ''));
  if (!cards.length) return `<p class="empty-small" data-k="eq-nada">Nadie coincide con «${esc(EQ.q.trim())}».</p>`;
  return `<div class="eq-areas" data-k="eq-areas">${cards.join('')}</div>`;
}
function resumenEquipo() {
  const n = MIEMBROS.length, adm = MIEMBROS.filter(m => m.rol === 'admin').length, ar = EQ.areas.filter(a => MIEMBROS.some(m => m.area === a.id)).length;
  if (EQ.vista === 'productividad') return esAdmin() ? 'Tareas asignadas, terminadas, cumplidas a tiempo y sin cumplir, y las horas de cada persona. Toca a alguien para ver el detalle.' : 'Tus tareas asignadas, terminadas, cumplidas a tiempo y sin cumplir, y tus horas registradas.';
  return `<b>${n} ${n === 1 ? 'persona' : 'personas'}</b> en ${ar} ${ar === 1 ? 'área' : 'áreas'} · ${adm} ${adm === 1 ? 'administrador' : 'administradores'}.${esAdmin() ? ' Toca a alguien para ver sus tareas y entregables.' : ''}`;
}
function pintarEquipo() {
  if (C.seccion !== 'equipo' || !$('#equipo')) return;
  const adm = esAdmin(), prod = EQ.vista === 'productividad', anima = !!C.entro.equipo && !C.pintandoSeccion && seccionVisible('equipo');
  const ti = prod ? (adm ? 'Productividad' : 'Mi productividad') : 'Equipo';
  if ($('#eqTitulo').textContent !== ti) $('#eqTitulo').textContent = ti;
  const sub = resumenEquipo(), s = $('#eqS'); if (s._h !== sub) { s._h = sub; s.innerHTML = sub; }
  $('#eqAreasBtn').hidden = !adm || prod || !S.puedeEscribir;
  $('#eqNueva').hidden = !adm || prod || !S.puedeEscribir;
  $('#eqToolP').hidden = prod; $('#eqToolR').hidden = !prod;
  const lp = $('#eqSubProd'); if (lp && lp.textContent !== (adm ? 'Productividad' : 'Mi productividad')) lp.textContent = adm ? 'Productividad' : 'Mi productividad';
  $$('#eqSub [data-eq-vista]').forEach(b => b.setAttribute('aria-pressed', String(b.dataset.eqVista === EQ.vista)));
  moverIndicador($('#eqSub'), $(`#eqSub [data-eq-vista="${EQ.vista}"]`), anima && !reducido());
  if (prod) {
    const sp = $('#prPer'), op = PERIODOS_PR.map(p => `<option value="${p.id}">${esc(p.nombre)}</option>`).join('');
    if (sp._h !== op) { sp._h = op; sp.innerHTML = op; }
    if (sp.value !== EQ.per) sp.value = EQ.per;
    const sa = $('#prArea'); sa.hidden = !adm;
    const oa = '<option value="">Todas las áreas</option>' + EQ.areas.map(a => `<option value="${esc(a.id)}">${esc(a.nombre)}</option>`).join('') + '<option value="__sin">Sin área</option>';
    if (sa._h !== oa) { sa._h = oa; sa.innerHTML = oa; }
    if (EQ.prArea && EQ.prArea !== '__sin' && !EQ.areas.some(a => a.id === EQ.prArea)) EQ.prArea = '';
    if (sa.value !== EQ.prArea) sa.value = EQ.prArea;
  }
  morph($('#eqCuerpo'), prod ? prodHtml() : personasHtml(), { animar: anima, alEntrar: (el, i) => MOV.blurInSm(el, Math.min(i, 8) * CASCADA.items) });
}
function entradaEquipo(delay = 0) {
  C.entro.equipo = true;
  MOV.cardIn($('#equipo .crm-head'), delay, $$('#equipo .crm-head-tx > *, #equipo .crm-head .row > *'), 0.1, CASCADA.interior);
  MOV.blurIn($('#equipo .eq-bar'), delay + 0.12);
  $$('#eqCuerpo .eq-area, #eqCuerpo .kpi, #eqCuerpo .pr-fila').slice(0, 14).forEach((el, i) => MOV.cardIn(el, delay + 0.18 + i * CASCADA.tarjetas));
  requestAnimationFrame(() => moverIndicador($('#eqSub'), $('#eqSub [aria-pressed="true"]'), false));
}

/* ---------------------------------------------------------------- ventana de una persona */
function abrirPersona(id) {
  if (!MI[id]) return;
  if (EQ.persona !== id) EQ.claveNueva = null;
  EQ.persona = id; EQ.ptab = 'pendientes';
  pintarPersona();
  abrirModal('#mPersona');
}
function filaTareaCorta(t, extra) {
  const p = t.proyectoId && S.proyectos.get(t.proyectoId), e = ETA[t.estado] || ETA.pendiente, v = tareaAbierta(t) ? infoVence(t) : null;
  const donde = p ? p.nombre : 'Tarea diaria';
  return `<button type="button" class="pe-t" data-ta-abrir="${esc(t.id)}" data-k="pet-${esc(t.id)}" style="--c:${e.color}"><span class="dot" aria-hidden="true"></span><span class="pe-t-tx"><b>${esc(t.titulo)}</b><small>${esc(donde)} · ${esc(e.nombre)}${v ? ` · <span class="${v.cls}">${esc(v.txt)}</span>` : ''}</small></span>${extra || ''}</button>`;
}
function badgeCumple(t) {
  const k = cumplimiento(t), ret = diasDeRetraso(t);
  return k === 'atiempo' ? `<span class="mt-cump ok">${ic('check')}A tiempo</span>` : k === 'tarde' ? `<span class="mt-cump tarde">${ic('clock')}${txtDias(ret)} tarde</span>` : k === 'vencida' ? `<span class="mt-cump ven">${ic('alert')}Vencida</span>` : '';
}
function pintarPersona() {
  const m = MI[EQ.persona], box = $('#pBody'); if (!m || !box) return;
  const adm = esAdmin(), yo = m.id === S.yo, ver = adm || yo;
  const tiP = yo ? 'Mi perfil' : 'Perfil'; if ($('#mPersonaT').textContent !== tiP) $('#mPersonaT').textContent = tiP;
  const vivas = tareasVivas(), abiertas = vivas.filter(t => participa(t, m.id) && tareaAbierta(t)).sort(ordenTareas);
  const ven = abiertas.filter(t => t.asignado === m.id && tareaVencida(t)).length, st = statsPersona(m.id, 'mes');
  const ents = EQ.archivos.filter(a => a.tipo === 'entregable' && (a.por === m.id || ((S.tareas.find(t => t.id === a.tareaId) || {}).asignado === m.id))).sort((a, b) => (Number(b.fecha) || 0) - (Number(a.fecha) || 0));
  const hechas = vivas.filter(t => t.asignado === m.id && !tareaAbierta(t)).sort((a, b) => (Number(b.hechaEn) || 0) - (Number(a.hechaEn) || 0));
  const datos = [['Usuario', m.id], ['Nombre', m.nombre], ['Apellido', m.apellido || 'Sin completar'], ['Cargo', m.cargo || 'Sin completar'], ['Área', nombreArea(m.area) || 'Sin área'], ['Tipo de usuario', ROLES[m.rol]]];
  if (m.correo && ver) datos.push(['Correo', m.correo]);
  const acc = [
    adm && S.puedeEscribir ? `<button type="button" class="btn btn-sm" data-accion="pe-editar" data-k="pea-ed">${ic('sliders')}Editar</button>` : yo && S.puedeEscribir ? `<button type="button" class="btn btn-sm" data-accion="pe-perfil" data-k="pea-pf">${ic('sliders')}Editar mi perfil</button>` : '',
    ver ? `<button type="button" class="btn btn-sm" data-accion="pe-prod" data-k="pea-pr">${ic('barras')}${yo ? 'Mi productividad' : 'Productividad'}</button>` : '',
    adm && S.puedeEscribir && m.activo ? `<button type="button" class="btn btn-sm" data-accion="pe-clave" data-k="pea-cl">${ic('key')}Nueva contraseña</button>` : '',
    adm && S.puedeEscribir && !yo ? `<button type="button" class="btn btn-sm${m.activo ? ' btn-danger' : ''}" data-accion="pe-activo" data-k="pea-ac">${m.activo ? 'Quitar acceso' : 'Devolver acceso'}</button>` : '',
  ].filter(Boolean).join('');
  const clave = EQ.claveNueva && EQ.claveNueva.id === m.id ? `<div class="pe-clave" data-k="pe-clave"><p><b>Nueva contraseña de ${esc(m.nombre)}</b> (usuario <code>${esc(m.id)}</code>). No se vuelve a mostrar.</p><div class="secret"><span class="v">${esc(EQ.claveNueva.clave)}</span><button type="button" class="btn btn-sm" data-copiar="${esc(EQ.claveNueva.clave)}">${ic('copy')}Copiar</button></div></div>` : '';
  const kp = [['Abiertas', abiertas.filter(t => t.asignado === m.id).length, ''], ['Vencidas', ven, ven ? 'mal' : ''], ['Terminadas este mes', st.terminadas, 'ok'], ['Horas este mes', fmtHoras(st.minutos), '']];
  const tabs = [['pendientes', 'Pendientes', abiertas.length], ['entregables', 'Entregables', ents.length], ['terminadas', 'Terminadas', hechas.length]];
  let lista = '';
  if (EQ.ptab === 'entregables') lista = ents.length ? `<ul class="kt-files">${ents.slice(0, 40).map(a => { const t = S.tareas.find(x => x.id === a.tareaId); return filaArchivo(a, t ? `<button type="button" class="linklike" data-ta-abrir="${esc(t.id)}">${esc(t.titulo)}</button>` : ''); }).join('')}</ul>` : '<p class="empty-small" data-k="pe-v-e">Aún no hay entregables.</p>';
  else if (EQ.ptab === 'terminadas') lista = hechas.length ? hechas.slice(0, 40).map(t => filaTareaCorta(t, badgeCumple(t))).join('') : '<p class="empty-small" data-k="pe-v-h">Aún no hay tareas terminadas.</p>';
  else lista = abiertas.length ? abiertas.slice(0, 60).map(t => filaTareaCorta(t, t.asignado !== m.id ? '<span class="ta-apoyo-tag">Apoyo</span>' : '')).join('') : `<p class="empty-small" data-k="pe-v-p">${yo ? 'No tienes tareas pendientes.' : 'Sin tareas pendientes.'}</p>`;
  const html = `<div class="pe-cab" data-k="pe-cab">${av(m.id, 'av-lg')}<div class="pe-cab-tx"><b>${esc(m.completo)}</b><span>${esc([m.cargo, nombreArea(m.area)].filter(Boolean).join(' · ') || 'Sin cargo ni área')}</span><span class="pe-pills"><span class="eq-rol${m.rol === 'admin' ? '' : ' trab'}">${esc(ROLES[m.rol])}</span>${m.activo ? '' : '<span class="eq-rol off">Sin acceso</span>'}</span></div></div>
    ${acc ? `<div class="pe-acc" data-k="pe-acc">${acc}</div>` : ''}${clave}
    <dl class="pe-datos" data-k="pe-datos">${datos.map(([k, v]) => `<div><dt>${esc(k)}</dt><dd${/Sin completar|Sin área/.test(v) ? ' class="muted"' : ''}>${esc(v)}</dd></div>`).join('')}</dl>
    ${ver ? `<div class="pe-kpis" data-k="pe-kpis">${kp.map(([l, n, c]) => `<div class="pe-kpi ${c}"><b>${esc(String(n))}</b><span>${esc(l)}</span></div>`).join('')}</div>
    <div class="pe-tabs" role="tablist" data-k="pe-tabs">${tabs.map(([id, l, n]) => `<button type="button" role="tab" data-pe-tab="${id}" aria-selected="${EQ.ptab === id}" data-k="pet-${id}">${esc(l)}<span class="n">${n}</span></button>`).join('')}</div>
    <div class="pe-lista" data-k="pe-lista-${EQ.ptab}">${lista}</div>` : `<p class="mt-ayuda" data-k="pe-nota">${abiertas.filter(t => t.asignado === m.id).length} ${abiertas.filter(t => t.asignado === m.id).length === 1 ? 'tarea abierta' : 'tareas abiertas'}. Las tareas y los entregables de cada persona los ven los administradores.</p>`}`;
  morph(box, html, { animar: false });
}
async function restablecerPersona(id, b) {
  const m = MI[id]; if (!m || !esAdmin()) return;
  if (b.dataset.seguro !== '1') { b.dataset.seguro = '1'; b.textContent = '¿Seguro? Pulsa otra vez'; b.classList.add('btn-danger'); setTimeout(() => { if (b.isConnected && b.dataset.seguro === '1') { delete b.dataset.seguro; b.classList.remove('btn-danger'); b.innerHTML = `${ic('key')}Nueva contraseña`; } }, 4000); return; }
  b.disabled = true; b.textContent = 'Creando…';
  const clave = await PERSONAS.restablecer(id);
  b.disabled = false;
  if (!clave) { pintarPersona(); return; }
  EQ.claveNueva = { id, clave };
  pintarPersona();
  toast(`Nueva contraseña de ${m.nombre} lista. Cópiala ahora.`);
}
async function alternarActivo(id, b) {
  const m = MI[id]; if (!m || !esAdmin() || id === S.yo) return;
  if (m.activo && m.rol === 'admin' && MIEMBROS.filter(x => x.rol === 'admin').length <= 1) { toast('Debe quedar al menos un administrador con acceso.'); return; }
  if (m.activo && b.dataset.seguro !== '1') { b.dataset.seguro = '1'; b.textContent = '¿Seguro? Pulsa otra vez'; setTimeout(() => { if (b.isConnected && b.dataset.seguro === '1') { delete b.dataset.seguro; b.textContent = 'Quitar acceso'; } }, 4000); return; }
  b.disabled = true;
  const ok = await PERSONAS.guardar(id, { activo: !m.activo });
  b.disabled = false;
  if (ok) { toast(m.activo ? `${m.nombre} ya no puede entrar. Sus tareas y horas se conservan.` : `${m.nombre} puede volver a entrar.`); pintar(); }
}

/* ---------------------------------------------------------------- crear y editar personas */
function abrirPersonaEd(id, op = {}) {
  const m = id ? MI[id] : null; if (id && !m) return;
  const adm = esAdmin(), perfil = !!op.perfil || (!!m && m.id === S.yo && !adm);
  if (!m && !adm) { toast('Solo un administrador puede crear personas.'); return; }
  if (m && !adm && m.id !== S.yo) return;
  if (!S.puedeEscribir) { toast('Solo tienes acceso de lectura en este panel.'); return; }
  EQ.ed = { id: m ? m.id : null, perfil, alCrear: op.alCrear || null, usuarioTocado: false };
  const partes = String(op.nombre || '').trim().split(/\s+/).filter(Boolean);
  $('#mPersonaEdT').textContent = m ? (perfil ? 'Mi perfil' : 'Editar persona') : 'Nueva persona';
  $('#peNombre').value = m ? m.nombre : (partes[0] || '');
  $('#peApellido').value = m ? m.apellido : partes.slice(1).join(' ');
  $('#peCargo').value = m ? m.cargo : '';
  $('#peArea').innerHTML = '<option value="">Sin área</option>' + EQ.areas.map(a => `<option value="${esc(a.id)}">${esc(a.nombre)}</option>`).join('');
  $('#peArea').value = m && EQ.areas.some(a => a.id === m.area) ? m.area : '';
  $('#peRol').value = m ? m.rol : 'trabajador';
  $('#peAdmin').hidden = !adm || perfil;
  $('#peUsuarioW').hidden = !!m;
  $('#peUsuario').value = m ? m.id : (partes.length ? idDesdeNombre(partes[0], partes[1]) : '');
  $('#peCorreoW').hidden = !PERSONAS.conCorreo || perfil;
  $('#peCorreo').value = m ? m.correo || '' : '';
  $('#peError').textContent = '';
  $('#peCampos').hidden = false; $('#peListo').hidden = true; $('#peListo').innerHTML = '';
  $('#peGuardar').hidden = false; $('#peGuardar').textContent = m ? 'Guardar' : 'Crear persona';
  $('#peCancelar').textContent = 'Cancelar';
  $('#peAyuda').textContent = perfil ? 'Tu nombre, apellido y cargo se ven en Equipo, en las tareas y en los avisos.' : m ? '' : 'Crea su usuario y una contraseña para que entre al panel. La contraseña se muestra una sola vez.';
  $('#peAyuda').hidden = !$('#peAyuda').textContent;
  abrirModal('#mPersonaEd');
  setTimeout(() => $('#peNombre').focus(), 40);
}
async function guardarPersonaEd(e) {
  e.preventDefault();
  const ed = EQ.ed; if (!ed || $('#peCampos').hidden) { cerrarModal('#mPersonaEd'); return; }
  const err = $('#peError'), nom = limpiarTx($('#peNombre').value, 80);
  if (!nom) { err.textContent = 'Escribe el nombre.'; $('#peNombre').focus(); return; }
  const datos = { nombre: nom, apellido: limpiarTx($('#peApellido').value, 80), cargo: limpiarTx($('#peCargo').value, 80) };
  if (esAdmin() && !ed.perfil) { datos.area = $('#peArea').value || null; datos.rol = $('#peRol').value === 'admin' ? 'admin' : 'trabajador'; }
  if (PERSONAS.conCorreo && !ed.perfil) {
    const c = $('#peCorreo').value.trim();
    if (c && !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(c)) { err.textContent = 'Ese correo no es válido.'; $('#peCorreo').focus(); return; }
    datos.correo = c;
  }
  if (ed.id && datos.rol === 'trabajador' && MI[ed.id].rol === 'admin' && MIEMBROS.filter(m => m.rol === 'admin').length <= 1) { err.textContent = 'Debe quedar al menos un administrador.'; return; }
  err.textContent = '';
  const b = $('#peGuardar'); b.disabled = true;
  if (ed.id) {
    const ok = await PERSONAS.guardar(ed.id, datos);
    b.disabled = false;
    if (!ok) return;
    cerrarModal('#mPersonaEd');
    toast(ed.perfil ? 'Tu perfil quedó guardado.' : `Se guardaron los datos de ${datos.nombre}.`);
    pintar();
    return;
  }
  const usuario = normUsuario($('#peUsuario').value).replace(/\s+/g, '');
  if (!RX_USUARIO.test(usuario)) { b.disabled = false; err.textContent = 'El usuario va en minúsculas, sin espacios ni tildes: de 2 a 30 letras, números, punto o guion.'; $('#peUsuario').focus(); return; }
  if (MI[usuario]) { b.disabled = false; err.textContent = 'Ese usuario ya existe. Elige otro.'; $('#peUsuario').focus(); return; }
  const r = await PERSONAS.crear(usuario, datos);
  b.disabled = false;
  if (!r) return;
  $('#peCampos').hidden = true;
  const box = $('#peListo'); box.hidden = false;
  box.innerHTML = `<p class="pe-ok">${ic('check')}<span><b>${esc(datos.nombre)} ya tiene acceso.</b> Pásale su usuario y su contraseña. La contraseña no se vuelve a mostrar; puede cambiarla al entrar.</span></p>
    <div class="pe-acceso"><span>Usuario</span><code>${esc(usuario)}</code></div>
    <div class="secret"><span class="v">${esc(r.clave)}</span><button type="button" class="btn btn-sm" data-copiar="${esc(r.clave)}">${ic('copy')}Copiar</button></div>`;
  $('#peGuardar').hidden = true; $('#peCancelar').textContent = 'Listo';
  if (ed.alCrear) ed.alCrear(usuario);
  pintar();
}

/* ---------------------------------------------------------------- áreas */
function abrirAreas() {
  if (!esAdmin()) return;
  EQ.areasEd = EQ.areas.map(a => Object.assign({}, a));
  $('#arNueva').value = ''; $('#arError').textContent = '';
  pintarAreasEd();
  abrirModal('#mAreas');
  setTimeout(() => $('#arNueva').focus(), 40);
}
function pintarAreasEd() {
  const usos = (id) => Object.values(MI).filter(m => m.activo && m.area === id).length;
  $('#arLista').innerHTML = EQ.areasEd.map((a, i) => { const n = usos(a.id); return `<li><span class="eq-dot" style="--c:${COLORES_FUNCION[i % COLORES_FUNCION.length]}" aria-hidden="true"></span><input class="input" data-ar-nombre="${i}" value="${esc(a.nombre)}" maxlength="60" aria-label="Nombre del área"><span class="ar-n">${n} ${n === 1 ? 'persona' : 'personas'}</span><button type="button" class="x-btn" data-ar-quitar="${i}" title="Quitar el área" aria-label="Quitar ${esc(a.nombre)}">${ic('trash')}</button></li>`; }).join('') || '<li class="ar-vacia">Sin áreas. Agrega la primera abajo.</li>';
}
function agregarArea() {
  const inp = $('#arNueva'), nom = limpiarTx(inp.value, 60);
  if (!nom) { inp.focus(); return; }
  if (EQ.areasEd.some(a => normTxt(a.nombre) === normTxt(nom))) { $('#arError').textContent = 'Ya hay un área con ese nombre.'; return; }
  const base = normUsuario(nom).replace(/[^a-z0-9]+/g, '-').replace(/^-+|-+$/g, '').slice(0, 36) || 'area';
  let id = base, i = 2;
  while (EQ.areasEd.some(a => a.id === id) || EQ.areas.some(a => a.id === id)) id = base + '-' + i++;
  EQ.areasEd.push({ id, nombre: nom });
  inp.value = ''; $('#arError').textContent = '';
  pintarAreasEd(); inp.focus();
}
async function guardarAreas(e) {
  e.preventDefault();
  if (limpiarTx($('#arNueva').value, 60)) agregarArea();
  const lista = EQ.areasEd.map(a => ({ id: a.id, nombre: limpiarTx(a.nombre, 60) }));
  if (lista.some(a => !a.nombre)) { $('#arError').textContent = 'Cada área necesita un nombre.'; return; }
  if (new Set(lista.map(a => normTxt(a.nombre))).size !== lista.length) { $('#arError').textContent = 'Hay dos áreas con el mismo nombre.'; return; }
  const b = $('#arGuardar'); b.disabled = true;
  const ok = await PERSONAS.guardarAreas(lista);
  b.disabled = false;
  if (!ok) return;
  EQ.areas = lista;
  cerrarModal('#mAreas'); toast('Áreas guardadas.'); pintar();
}

/* ---------------------------------------------------------------- productividad */
const PERIODOS_PR = [{ id: 'semana', nombre: 'Esta semana' }, { id: 'mes', nombre: 'Este mes' }, { id: 'ant', nombre: 'El mes pasado' }, { id: '90', nombre: 'Últimos 90 días' }, { id: 'todo', nombre: 'Todo el tiempo' }];
function rangoPer(per) {
  const hoy = hoyISO(), d = new Date();
  if (per === 'semana') { const l = lunesDe(hoy); return [l, sumarDias(l, 6)]; }
  if (per === 'mes') return [hoy.slice(0, 8) + '01', hoyISO(new Date(d.getFullYear(), d.getMonth() + 1, 0))];
  if (per === 'ant') return [hoyISO(new Date(d.getFullYear(), d.getMonth() - 1, 1)), hoyISO(new Date(d.getFullYear(), d.getMonth(), 0))];
  if (per === '90') return [sumarDias(hoy, -89), hoy];
  return [null, null];
}
function enRango(iso, r) { return !!iso && (!r[0] || iso >= r[0]) && (!r[1] || iso <= r[1]); }
/* El periodo de una tarea se cuenta por su fecha límite; si no tiene, por el día en que se hizo o se creó. */
function refTarea(t) { return t.vence || isoDeMs(t.estado === 'hecha' && t.hechaEn ? t.hechaEn : t.creado); }
function statsPersona(id, per) {
  const r = rangoPer(per), tareas = tareasVivas().filter(t => t.asignado === id && enRango(refTarea(t), r));
  const s = { asignadas: tareas.length, terminadas: 0, atiempo: 0, tarde: 0, vencidas: 0, tareas };
  for (const t of tareas) { const k = cumplimiento(t); if (t.estado === 'hecha') s.terminadas++; if (k === 'atiempo') s.atiempo++; else if (k === 'tarde') s.tarde++; else if (k === 'vencida') s.vencidas++; }
  s.sinCumplir = s.tarde + s.vencidas; s.evaluadas = s.atiempo + s.sinCumplir;
  s.pct = s.evaluadas ? Math.round(s.atiempo / s.evaluadas * 100) : null;
  s.regs = S.tiempos.filter(x => x.miembro === id && enRango(x.fecha, r));
  s.minutos = s.regs.reduce((a, x) => a + (Number(x.minutos) || 0), 0);
  return s;
}
function gentePr() {
  if (!esAdmin()) return MI[S.yo] ? [MI[S.yo]] : [];
  return MIEMBROS.filter(m => !EQ.prArea || (EQ.prArea === '__sin' ? !EQ.areas.some(a => a.id === m.area) : m.area === EQ.prArea));
}
function kpiHtml(k) {
  return `<div class="kpi" style="--c:${k.color}" data-k="prk-${k.id}"><span class="kpi-ic">${ic(k.icono)}</span>${k.pct != null ? `<svg class="kpi-ring" viewBox="0 0 36 36" aria-hidden="true"><circle class="pista" cx="18" cy="18" r="15.9155" pathLength="100"></circle><circle class="valor" cx="18" cy="18" r="15.9155" pathLength="100" stroke-dasharray="${k.pct} 100" data-pct="${k.pct}" opacity="${k.pct ? 1 : 0}"></circle></svg>` : ''}<span class="kpi-l">${esc(k.nombre)}</span><span class="kpi-n" data-num="${k.n}"${k.fmt ? ` data-fmt="${k.fmt}"` : ''}>${k.fmt === 'h' ? fmtH(k.n) : k.n}</span><span class="kpi-d">${esc(k.d)}</span></div>`;
}
function prodHtml() {
  const filas = gentePr().map(m => [m, statsPersona(m.id, EQ.per)]);
  const tot = filas.reduce((a, [, s]) => { a.asig += s.asignadas; a.term += s.terminadas; a.at += s.atiempo; a.sin += s.sinCumplir; a.ev += s.evaluadas; a.min += s.minutos; a.tarde += s.tarde; a.ven += s.vencidas; return a; }, { asig: 0, term: 0, at: 0, sin: 0, ev: 0, min: 0, tarde: 0, ven: 0 });
  const pct = tot.ev ? Math.round(tot.at / tot.ev * 100) : null, per = (PERIODOS_PR.find(p => p.id === EQ.per) || PERIODOS_PR[1]).nombre.toLowerCase();
  const kpis = [
    { id: 'term', nombre: 'Terminadas', n: tot.term, color: 'var(--st-terminado)', icono: 'check', d: `de ${tot.asig} ${tot.asig === 1 ? 'asignada' : 'asignadas'}` },
    { id: 'at', nombre: 'Cumplidas a tiempo', n: tot.at, pct: pct || 0, color: 'var(--cu-ok)', icono: 'tareas', d: pct == null ? 'Aún sin tareas con fecha' : `${pct} % de cumplimiento` },
    { id: 'sin', nombre: 'Sin cumplir', n: tot.sin, color: 'var(--danger)', icono: 'alert', d: tot.sin ? `${tot.tarde} tarde · ${tot.ven} ${tot.ven === 1 ? 'vencida' : 'vencidas'}` : 'Todo a tiempo' },
    { id: 'h', nombre: 'Horas registradas', n: tot.min, fmt: 'h', color: 'var(--st-progreso)', icono: 'clock', d: per },
  ].map(kpiHtml).join('');
  const cab = '<div class="pr-fila pr-cab" data-k="pr-cab" aria-hidden="true"><span>Persona</span><span>Asignadas</span><span>Terminadas</span><span>A tiempo</span><span>Sin cumplir</span><span>Horas</span><span>Cumplimiento</span></div>';
  const rows = filas.map(([m, s]) => `<button type="button" class="pr-fila" data-pr-persona="${m.id}" data-k="prf-${m.id}" title="Ver el detalle de ${esc(m.completo)}">
    <span class="pr-p">${av(m.id, 'av-md')}<span class="pr-p-tx"><b>${esc(m.completo)}${m.id === S.yo ? ' <span class="muted">(tú)</span>' : ''}</b><small>${esc(subPersona(m))}</small></span></span>
    <span class="pr-c" data-l="Asignadas">${s.asignadas}</span><span class="pr-c" data-l="Terminadas">${s.terminadas}</span><span class="pr-c ok" data-l="A tiempo">${s.atiempo}</span><span class="pr-c${s.sinCumplir ? ' mal' : ''}" data-l="Sin cumplir">${s.sinCumplir}</span><span class="pr-c" data-l="Horas">${esc(fmtHoras(s.minutos))}</span>
    <span class="pr-pct" data-l="Cumplimiento"><span class="pr-barra" aria-hidden="true"><i style="width:${s.pct || 0}%"></i></span><b>${s.pct == null ? '—' : s.pct + ' %'}</b></span></button>`).join('');
  return `<section class="sum" data-k="pr-sum" aria-label="Resumen"><div class="states states-4 pr-kpis">${kpis}</div></section>
    <div class="pr-tabla" data-k="pr-tabla">${cab}${rows || '<p class="empty-small" data-k="pr-vacio">No hay personas en esa área.</p>'}</div>
    <p class="mt-ayuda" data-k="pr-ayuda"><b>Asignadas:</b> las tareas de la persona en el periodo (por su fecha límite). <b>A tiempo:</b> hechas hasta su fecha límite. <b>Sin cumplir:</b> hechas tarde o vencidas sin hacer. <b>Horas:</b> el tiempo registrado con el cronómetro o a mano.</p>`;
}
function abrirProd(id) {
  if (!MI[id] || (!esAdmin() && id !== S.yo)) return;
  EQ.prod = id; EQ.pdTab = 'asignadas';
  pintarProd();
  abrirModal('#mProd');
}
function serieHoras(regs, per) {
  const por = new Map(), hoy = hoyISO();
  for (const x of regs) por.set(x.fecha, (por.get(x.fecha) || 0) + (Number(x.minutos) || 0));
  const suma = (dias) => dias.reduce((s, d) => s + (por.get(d) || 0), 0);
  if (per === 'semana') { const l = lunesDe(hoy); return DIAS_CORTOS.map((n, i) => { const d = sumarDias(l, i); return { l: n, t: fmtDiaLargo(d), min: suma([d]) }; }); }
  if (per === 'mes' || per === 'ant') { const [a, b] = rangoPer(per), n = aFecha(b).getDate(); return Array.from({ length: n }, (_, i) => { const d = sumarDias(a, i); return { l: String(i + 1), t: fmtDiaLargo(d), min: suma([d]) }; }); }
  if (per === '90') { const l = lunesDe(hoy); return Array.from({ length: 13 }, (_, i) => { const ini = sumarDias(l, (i - 12) * 7); return { l: fmtDia(ini), t: 'Semana del ' + fmtDia(ini), min: suma(Array.from({ length: 7 }, (_, j) => sumarDias(ini, j))) }; }); }
  const d0 = new Date();
  return Array.from({ length: 12 }, (_, i) => { const x = new Date(d0.getFullYear(), d0.getMonth() - 11 + i, 1), pre = hoyISO(x).slice(0, 7); let min = 0; for (const [k, v] of por) if (k.startsWith(pre)) min += v; return { l: MESES[x.getMonth()], t: `${MESES[x.getMonth()]} ${x.getFullYear()}`, min }; });
}
function pintarProd() {
  const m = MI[EQ.prod], box = $('#pdBody'); if (!m || !box) return;
  const s = statsPersona(m.id, EQ.per), per = PERIODOS_PR.find(p => p.id === EQ.per) || PERIODOS_PR[1];
  const ti = m.id === S.yo ? 'Mi productividad' : 'Productividad de ' + m.nombre;
  if ($('#mProdT').textContent !== ti) $('#mProdT').textContent = ti;
  const sp = $('#pdPer'), op = PERIODOS_PR.map(p => `<option value="${p.id}">${esc(p.nombre)}</option>`).join('');
  if (sp._h !== op) { sp._h = op; sp.innerHTML = op; }
  if (sp.value !== EQ.per) sp.value = EQ.per;
  const k5 = [['Asignadas', s.asignadas, ''], ['Terminadas', s.terminadas, ''], ['Cumplidas a tiempo', s.atiempo, 'ok'], ['Sin cumplir', s.sinCumplir, s.sinCumplir ? 'mal' : ''], ['Horas', fmtHoras(s.minutos), '']];
  const serie = serieHoras(s.regs, EQ.per), max = Math.max(...serie.map(b => b.min), 1), paso = serie.length > 16 ? Math.ceil(serie.length / 8) : 1;
  const graf = `<div class="pd-graf" data-k="pd-graf"><div class="pd-g-h"><h3 class="sec-t">${ic('clock')}Horas registradas · ${esc(per.nombre.toLowerCase())}</h3><span class="pd-max">máx. ${esc(fmtH(max === 1 ? 0 : max))}</span></div>
    <div class="pd-barras" role="img" aria-label="${esc(serie.filter(b => b.min).map(b => `${b.t}: ${fmtDur(b.min)}`).join('; ') || 'Sin horas registradas en el periodo')}">${serie.map((b, i) => `<div class="pd-b${b.min ? '' : ' cero'}" title="${esc(b.t)}: ${esc(b.min ? fmtDur(b.min) : 'sin horas')}"><i style="height:${b.min ? Math.max(3, b.min / max * 100).toFixed(1) : 0}%"></i><span>${i % paso === 0 ? esc(b.l) : ''}</span></div>`).join('')}</div></div>`;
  const porP = new Map();
  for (const x of s.regs) { const p = x.proyectoId && S.proyectos.get(x.proyectoId), k = p ? p.nombre : x.tareaId ? 'Tareas diarias' : 'Sin proyecto'; porP.set(k, (porP.get(k) || 0) + (Number(x.minutos) || 0)); }
  const lp = [...porP].sort((a, b) => b[1] - a[1]), maxP = Math.max(1, ...lp.map(x => x[1]));
  const proys = lp.length ? `<div class="pd-proys" data-k="pd-proys"><h3 class="sec-t">${ic('board')}Horas por proyecto</h3><div class="week-rows">${lp.slice(0, 10).map(([n, v]) => `<div class="week-row pd-pr"><span class="pd-pr-n" title="${esc(n)}">${esc(n)}</span><div class="bar" style="--m:var(--st-progreso)"><i style="width:${(v / maxP * 100).toFixed(1)}%"></i></div><span class="v">${esc(fmtHoras(v))}</span></div>`).join('')}</div></div>` : '';
  const listas = { asignadas: s.tareas.slice().sort((a, b) => Number(!tareaAbierta(a)) - Number(!tareaAbierta(b)) || ordenTareas(a, b)), terminadas: s.tareas.filter(t => t.estado === 'hecha').sort((a, b) => (Number(b.hechaEn) || 0) - (Number(a.hechaEn) || 0)), sincumplir: s.tareas.filter(t => ['tarde', 'vencida'].includes(cumplimiento(t))) };
  const tabs = [['asignadas', 'Asignadas'], ['terminadas', 'Terminadas'], ['sincumplir', 'Sin cumplir']];
  const l = listas[EQ.pdTab] || listas.asignadas;
  const html = `<div class="pe-cab" data-k="pd-cab">${av(m.id, 'av-lg')}<div class="pe-cab-tx"><b>${esc(m.completo)}</b><span>${esc(subPersona(m))}</span></div></div>
    <div class="pe-kpis pd-kpis" data-k="pd-kpis">${k5.map(([t, n, c]) => `<div class="pe-kpi ${c}"><b>${esc(String(n))}</b><span>${esc(t)}</span></div>`).join('')}</div>
    <p class="mt-ayuda" data-k="pd-pct">${s.pct == null ? 'En este periodo aún no hay tareas con fecha límite que ya se hayan cumplido o vencido.' : `Cumplió a tiempo el <b>${s.pct} %</b> de sus tareas con fecha límite (${s.atiempo} de ${s.evaluadas}).`}</p>
    ${graf}${proys}
    <div class="pe-tabs" role="tablist" data-k="pd-tabs">${tabs.map(([id, t]) => `<button type="button" role="tab" data-pd-tab="${id}" aria-selected="${EQ.pdTab === id}" data-k="pdt-${id}">${esc(t)}<span class="n">${listas[id].length}</span></button>`).join('')}</div>
    <div class="pe-lista" data-k="pd-lista-${EQ.pdTab}">${l.length ? l.slice(0, 80).map(t => filaTareaCorta(t, badgeCumple(t))).join('') : '<p class="empty-small" data-k="pd-vacio">Nada en este periodo.</p>'}</div>`;
  morph(box, html, { animar: false });
}

/* ---------------------------------------------------------------- eliminar proyectos (como crearlos: solo los administradores) */
const BP = { pid: null, ocupado: false };
function puedeBorrarProyecto() { return !S.sinDb && !!S.yo && !!S.puedeBorrar && !!S.puedeEscribir && esAdmin(); }
function botonBorrarProy(p) {
  return `<button type="button" class="proy-del" data-borrar-proy="${esc(p.id)}" title="Eliminar proyecto" aria-label="Eliminar el proyecto ${esc(p.nombre || 'sin nombre')}">${ic('trash')}</button>`;
}
/* Lo que se va a borrar, con números: así nadie elimina a ciegas. */
function resumenBorrarProy(pid) {
  const p = S.proyectos.get(pid); if (!p) return [];
  const tareas = tareasDe(pid), ids = new Set(tareas.map(t => t.id));
  const docs = (EQ.archivos || []).filter(a => ids.has(a.tareaId)).length;
  const minutos = S.tiempos.filter(t => t.proyectoId === pid).reduce((a, t) => a + (Number(t.minutos) || 0), 0);
  const notas = S.notas.filter(n => n.proyectoId === pid).length;
  const nV = S.detalle === pid && S.detVersiones && S.detVersiones.length ? S.detVersiones.length : p.version ? Number(p.version.n) || 1 : 0;
  const filas = [];
  if (nV) filas.push(['upload', `La vista previa y ${nV === 1 ? 'su versión' : `sus ${nV} versiones`}, con todos sus archivos`]);
  if (tareas.length) filas.push(['tareas', `${tareas.length} ${tareas.length === 1 ? 'tarea' : 'tareas'}${docs ? ` y ${docs} ${docs === 1 ? 'documento' : 'documentos'}` : ''}`]);
  if (minutos) filas.push(['clock', `${fmtHoras(minutos)} registradas: dejan de contar en Productividad`]);
  if (notas) filas.push(['note', `${notas} ${notas === 1 ? 'nota' : 'notas'} y el historial`]);
  if (!filas.length) filas.push(['file', 'Su ficha y su historial']);
  return filas;
}
function pintarCerrarBp(bloquear) { $$('#mBorrarProy [data-cerrar]').forEach(x => { x.disabled = !!bloquear; }); }
function abrirBorrarProy(pid) {
  if (!puedeBorrarProyecto()) { toast('Solo un administrador puede eliminar proyectos.'); return; }
  const p = S.proyectos.get(pid); if (!p || BP.ocupado) return;
  BP.pid = pid;
  $('#bpNombre').textContent = '«' + (p.nombre || 'Sin nombre') + '»';
  $('#bpLista').innerHTML = resumenBorrarProy(pid).map(([i, t]) => `<li><span class="bp-li-ic">${ic(i)}</span><span>${esc(t)}</span></li>`).join('');
  const cli = p.clienteId && C.clientes.has(p.clienteId) ? C.clientes.get(p.clienteId) : null, nc = $('#bpCliente');
  nc.hidden = !cli; nc.textContent = cli ? `La ficha de ${cli.nombre} en Clientes se conserva.` : '';
  $('#bpError').textContent = '';
  const b = $('#bpOk'); b.disabled = false; b.textContent = 'Eliminar proyecto';
  pintarCerrarBp(false);
  abrirModal('#mBorrarProy');
  setTimeout(() => $('#bpCancelar').focus({ preventScroll: true }), 40);
}
async function confirmarBorrarProy(e) {
  if (e) e.preventDefault();
  const pid = BP.pid;
  if (BP.ocupado || !pid) return;
  if (!S.proyectos.has(pid)) { BP.pid = null; cerrarModal('#mBorrarProy'); return; }
  BP.ocupado = true;
  const b = $('#bpOk'); b.disabled = true; b.textContent = 'Eliminando…';
  $('#bpError').textContent = '';
  pintarCerrarBp(true);
  const ok = await borrarProyecto(pid);
  BP.ocupado = false;
  pintarCerrarBp(false);
  if (ok) { BP.pid = null; cerrarModal('#mBorrarProy'); return; }
  b.disabled = false; b.textContent = 'Intentar de nuevo';
  $('#bpError').textContent = 'No se pudo eliminar el proyecto. Inténtalo de nuevo.';
}

/* ---------------------------------------------------------------- todo lo de equipo que se repinta con el panel */
function pintarEquipoTodo() {
  diariasNav();
  const bpm = $('#mBorrarProy');
  if (bpm && !bpm.hidden && !bpm._cerrando && !BP.ocupado && BP.pid && !S.proyectos.has(BP.pid)) { BP.pid = null; cerrarModal('#mBorrarProy'); }
  const mt = $('#mTarea');
  if (mt && !mt.hidden && !mt._cerrando) {
    const t = T.editando && S.tareas.find(x => x.id === T.editando);
    if (T.editando && !t) cerrarModal('#mTarea'); else { pintarMedidor(); pintarDocsTarea(); }
  }
  const mp = $('#mPersona'); if (mp && !mp.hidden && !mp._cerrando) pintarPersona();
  const pd = $('#mProd'); if (pd && !pd.hidden && !pd._cerrando) pintarProd();
}
/* Varias ventanas abiertas a la vez: la última queda encima. */
function subirModal(m) {
  const abiertos = $$('.modal').filter(x => x !== m && !x.hidden && !x._cerrando);
  m.style.zIndex = abiertos.length ? String(Math.min(72, Math.max(...abiertos.map(x => Number(x.style.zIndex) || 50)) + 1)) : '';
}
function modalArriba() {
  return $$('.modal').filter(x => !x.hidden && !x._cerrando).sort((a, b) => (Number(a.style.zIndex) || 50) - (Number(b.style.zIndex) || 50)).pop() || null;
}

/* ---------------------------------------------------------------- eventos */
const ACCIONES_EQ = {
  'kt-iniciar': async () => { const t = T.editando && S.tareas.find(x => x.id === T.editando); if (!t) return; await iniciarCrono(t.proyectoId || null, t.id); pintarMedidor(true); },
  'kt-detener': async () => { await detenerCrono(); pintarMedidor(true); },
  'kt-mano': () => abrirMano(),
  'kt-mano-guardar': () => guardarMano(),
  'di-nueva': () => abrirTarea(null, '__diaria', quienDi() || S.yo, { vence: DI.dia }),
  'di-mas': () => { DI.masHechas = !DI.masHechas; pintar(); },
  'eq-nueva': () => abrirPersonaEd(null),
  'eq-areas': () => abrirAreas(),
  'pe-editar': () => abrirPersonaEd(EQ.persona),
  'pe-perfil': () => abrirPersonaEd(S.yo, { perfil: true }),
  'pe-clave': (b) => restablecerPersona(EQ.persona, b),
  'pe-prod': () => { const id = EQ.persona; cerrarModal('#mPersona'); setTimeout(() => abrirProd(id), 80); },
  'pe-activo': (b) => alternarActivo(EQ.persona, b),
  'mi-perfil': () => { cerrarMenu(); if (MI[S.yo]) abrirPersona(S.yo); },
  'ar-agregar': () => agregarArea(),
  'proy-borrar': (b) => { const pid = b.dataset.pid || S.detalle; if (pid && pid !== '__ejemplo') abrirBorrarProy(pid); },
};
function equipoClick(e, t) {
  if (CBX.el && !t.closest('#cbPop') && !(t.closest('.cb') === CBX.el && t.closest('[data-cb-abrir]'))) cbCerrar();
  if (t.closest('#cbPop')) { const op = t.closest('[data-cb-op]'); if (op) { e.preventDefault(); cbElegir(op.dataset.cbOp); } return true; }
  const qa = t.closest('[data-cb-quitar]');
  if (qa) { const el = qa.closest('.cb'); if (el && el._cb) { el._cb.valor = el._cb.valor.filter(x => x !== qa.dataset.cbQuitar); cbPintar(el); if (el._cb.alCambiar) el._cb.alCambiar(cbValor(el)); const nb = el.querySelector('[data-cb-abrir]'); if (nb) nb.focus(); } return true; }
  const ab = t.closest('[data-cb-abrir]');
  if (ab) { const el = ab.closest('.cb'); if (el) cbAbrir(el); return true; }
  if (t.closest('#mTiempoTarea [data-cerrar]')) { cancelarTiempoTarea(); return true; }
  /* La papelera de una tarjeta o de una fila: abre la confirmación, no el proyecto. */
  const bpr = t.closest('[data-borrar-proy]');
  if (bpr) { e.preventDefault(); abrirBorrarProy(bpr.dataset.borrarProy); return true; }
  const ac = t.closest('[data-accion]');
  if (ac && ACCIONES_EQ[ac.dataset.accion]) { e.preventDefault(); if (!ac.disabled) ACCIONES_EQ[ac.dataset.accion](ac, e); return true; }
  const bj = t.closest('[data-doc-bajar]');
  if (bj) { const a = EQ.archivos.find(x => x.id === bj.dataset.docBajar); if (a) DOCS.bajar(a); return true; }
  const bz = t.closest('[data-doc-borrar]');
  if (bz) { borrarDoc(bz); return true; }
  const dc = t.closest('[data-doc-cola]');
  if (dc) { T.docsNuevos.splice(Number(dc.dataset.docCola), 1); pintarDocsTarea(true); return true; }
  const dd = t.closest('[data-di-dia]');
  if (dd) { DI.dia = dd.dataset.diDia; DI.masHechas = false; pintar(); return true; }
  const ds = t.closest('[data-di-semana]');
  if (ds) { DI.dia = sumarDias(DI.dia, Number(ds.dataset.diSemana)); pintar(); return true; }
  const dcr = t.closest('[data-di-crono]');
  if (dcr) { cronoTarea(dcr.dataset.diCrono); return true; }
  const ev = t.closest('[data-eq-vista]');
  if (ev) {
    const v = ev.dataset.eqVista;
    if (v !== EQ.vista) { $$('#eqSub [data-eq-vista]').forEach(b => b.setAttribute('aria-pressed', String(b === ev))); moverIndicador($('#eqSub'), ev, !reducido()); irRuta(v === 'productividad' ? 'productividad' : 'equipo'); }
    return true;
  }
  const ep = t.closest('[data-eq-persona]');
  if (ep) { abrirPersona(ep.dataset.eqPersona); return true; }
  const pp = t.closest('[data-pr-persona]');
  if (pp) { abrirProd(pp.dataset.prPersona); return true; }
  const pt = t.closest('[data-pe-tab]');
  if (pt) { EQ.ptab = pt.dataset.peTab; pintarPersona(); return true; }
  const pdt = t.closest('[data-pd-tab]');
  if (pdt) { EQ.pdTab = pdt.dataset.pdTab; pintarProd(); return true; }
  const aq = t.closest('[data-ar-quitar]');
  if (aq) { EQ.areasEd.splice(Number(aq.dataset.arQuitar), 1); pintarAreasEd(); return true; }
  return false;
}
function equipoChange(e, t) {
  if (t.matches('[data-doc-subir]')) {
    const files = [...(t.files || [])], tipo = t.dataset.docSubir; t.value = '';
    const ta = T.editando && S.tareas.find(x => x.id === T.editando);
    if (ta) subirDocs(ta, tipo, files);
    else { T.docsNuevos = (T.docsNuevos || []).concat(files).slice(0, 10); pintarDocsTarea(true); }
    return true;
  }
  if (t.id === 'diQuien') { DI.quien = t.value; DI.masHechas = false; pintar(); return true; }
  if (t.id === 'prPer' || t.id === 'pdPer') { EQ.per = t.value; lsSet('vitrina.prPer', EQ.per); pintar(); if (t.id === 'pdPer') pintarProd(); return true; }
  if (t.id === 'prArea') { EQ.prArea = t.value; pintar(); return true; }
  if (t.id === 'ktArea') { t.dataset.tocado = '1'; return true; }
  if (t.id === 'ktProyecto') { const d = t.value === '__diaria'; marcarDiariaModal(d); if (d && !$('#ktVence').value) $('#ktVence').value = DI.dia || hoyISO(); return false; }
  return false;
}
function equipoEscape() {
  const pop = $('#cbPop');
  if (CBX.el && pop && !pop.hidden) { cbCerrar(true); return true; }
  const m = modalArriba(); if (!m) return false;
  if (m.id === 'mTiempoTarea') { cancelarTiempoTarea(); return true; }
  if (m.id === 'mBorrarProy') { if (!BP.ocupado) cerrarModal('#mBorrarProy'); return true; }
  if (['mPersonaEd', 'mAreas', 'mPersona', 'mProd'].includes(m.id)) { cerrarModal('#' + m.id); return true; }
  if (m.id === 'mTarea') { cerrarModal('#mTarea'); return true; }
  return false;
}
function eqEnlazar() {
  $('#fPersonaEd').addEventListener('submit', guardarPersonaEd);
  $('#fAreas').addEventListener('submit', guardarAreas);
  $('#fTiempoTarea').addEventListener('submit', enviarTiempoTarea);
  $('#diForm').addEventListener('submit', agregarDiaria);
  for (const id of ['mPersona', 'mProd', 'mAreas', 'mPersonaEd']) { const m = $('#' + id); m.addEventListener('click', (e) => { if (e.target === m) cerrarModal('#' + id); }); }
  const tt = $('#mTiempoTarea'); tt.addEventListener('click', (e) => { if (e.target === tt) cancelarTiempoTarea(); });
  $('#fBorrarProy').addEventListener('submit', confirmarBorrarProy);
  const bpm = $('#mBorrarProy'); bpm.addEventListener('click', (e) => { if (e.target === bpm && !BP.ocupado) cerrarModal('#mBorrarProy'); });
  document.addEventListener('input', (e) => {
    const t = e.target;
    if (t.id === 'cbQ') { CBX.q = t.value; CBX.i = 0; cbLista(); cbUbicar(); return; }
    if (t.id === 'eqBuscar') { EQ.q = t.value; pintar(); return; }
    if (t.matches && t.matches('[data-ar-nombre]')) { const a = EQ.areasEd && EQ.areasEd[Number(t.dataset.arNombre)]; if (a) a.nombre = t.value; return; }
    if (t.id === 'peUsuario') { if (EQ.ed) EQ.ed.usuarioTocado = true; return; }
    if ((t.id === 'peNombre' || t.id === 'peApellido') && EQ.ed && !EQ.ed.id && !EQ.ed.usuarioTocado) $('#peUsuario').value = idDesdeNombre($('#peNombre').value, $('#peApellido').value);
  });
  document.addEventListener('keydown', (e) => {
    const t = e.target;
    if (t && t.id === 'cbQ') { cbTecla(e); return; }
    if (t && t.closest && t.closest('.cb') && t.matches('[data-cb-abrir]') && (e.key === 'ArrowDown' || e.key === 'ArrowUp')) { e.preventDefault(); cbAbrir(t.closest('.cb')); return; }
    if (e.key === 'Enter' && t && t.closest && t.closest('#ktMano') && t.matches('input')) { e.preventDefault(); guardarMano(); return; }
    if (e.key === 'Enter' && t && t.id === 'arNueva') { e.preventDefault(); agregarArea(); }
  }, true);
  const reubicar = () => { if (CBX.el) cbUbicar(); };
  window.addEventListener('resize', () => { reubicar(); if (C.seccion === 'equipo') moverIndicador($('#eqSub'), $('#eqSub [aria-pressed="true"]'), false); });
  document.addEventListener('scroll', reubicar, true);
}

function sugerenciasFuncion(pid) {
  const dl = $('#ktFunciones'); if (!dl) return;
  dl.innerHTML = (pid ? funcionesDe(pid) : []).map(f => `<option value="${esc(f)}"></option>`).join('');
}

/* ---------------------------------------------------------------- eventos */
function cambiarVistaTareas(quien) {
  if (quien !== undefined) S.filtro.quien = S.filtro.quien === quien && S.vista === 'tareas' ? null : quien;
  if (S.vista !== 'tareas') { S.vista = 'tareas'; lsSet('vitrina.vista', 'tareas'); }
  pintar();
}
const ACCIONES_TA = {
  'ta-nueva': () => abrirTarea(null),
  'ta-ver-hechas': () => { T.verHechas = !T.verHechas; pintarTareasProyecto(); },
  'ta-borrar': (b) => borrarTareaUI(b),
  'ta-ir-proyecto': () => { const t = S.tareas.find(x => x.id === T.editando); cerrarModal('#mTarea'); if (t) setTimeout(() => { irAProyecto(t.proyectoId); }, 120); },
  'ta-nueva-proyecto': () => abrirTarea(null, S.detalle),
};
function tareasClick(e, t) {
  const ac = t.closest('[data-accion]');
  if (ac && ACCIONES_TA[ac.dataset.accion]) { e.preventDefault(); if (!ac.disabled) ACCIONES_TA[ac.dataset.accion](ac, e); return true; }
  if (t.closest('.ta-card [data-abrir]')) return false;
  const ab = t.closest('[data-ta-abrir]');
  if (ab) { abrirTarea(ab.dataset.taAbrir); return true; }
  const kp = t.closest('[data-ta-kpi]');
  if (kp) { T.filtro = T.filtro === kp.dataset.taKpi ? '' : kp.dataset.taKpi; pintar(); return true; }
  const q = t.closest('[data-ta-quien]');
  if (q) { cambiarVistaTareas(q.dataset.taQuien); return true; }
  return false;
}
function tareasChange(e, t) {
  if (t.matches('[data-ta-hecha]')) { TAREAS.actualizar(t.dataset.taHecha, { estado: t.checked ? 'hecha' : 'pendiente' }).then(ok => { if (ok && t.checked) MOV.gelatina && MOV.gelatina(t.closest('.ta-check') || t); if (!ok) revertirControl(t); }); return true; }
  if (t.matches('[data-ta-estado]')) { TAREAS.actualizar(t.dataset.taEstado, { estado: t.value }).then(ok => { if (!ok) revertirControl(t); }); return true; }
  return false;
}
function tareasEscape() {
  const m = $('#mTarea');
  if (m && !m.hidden && !m._cerrando) { cerrarModal('#mTarea'); return true; }
  return false;
}
function tareasEnlazar() {
  $('#taForm').addEventListener('submit', agregarTareaRapida);
  $('#fTarea').addEventListener('submit', guardarTarea);
  $('#ktProyecto').addEventListener('change', (e) => sugerenciasFuncion(e.target.value));
  const m = $('#mTarea'); m.addEventListener('click', (e) => { if (e.target === m) cerrarModal('#mTarea'); });
  document.addEventListener('keydown', (e) => { if ((e.key === 'Enter' || e.key === ' ') && e.target.matches && e.target.matches('.ta-card, .tl-card')) { e.preventDefault(); abrirTarea(e.target.dataset.taAbrir || e.target.dataset.tlCard); } });
  const tb = $('#detalle .tabs');
  if (tb) tb.addEventListener('scroll', marcarPestanas, { passive: true });
  window.addEventListener('resize', marcarPestanas);
}

/* =====================================================================
   Mis tareas: todas las tareas de una persona en todos los proyectos,
   si las cumplió en su fecha límite y el cumplimiento de cada uno.
   ===================================================================== */
const PERIODOS_MT = [
  { id: 'todo', nombre: 'todo el tiempo', frase: '' },
  { id: 'mes', nombre: 'este mes', frase: ' este mes' },
  { id: 'ant', nombre: 'el mes pasado', frase: ' el mes pasado' },
  { id: '90', nombre: 'últimos 90 días', frase: ' en los últimos 90 días' },
];
const MT = {
  quien: null, yo: undefined, filtro: '', q: '', proyecto: '', masHechas: false, abrirPend: null,
  periodo: PERIODOS_MT.some(p => p.id === lsGet('vitrina.mtPeriodo', '')) ? lsGet('vitrina.mtPeriodo', '') : 'todo',
};

/* ---------------------------------------------------------------- cumplimiento */
function isoDeMs(ms) { return hoyISO(new Date(Number(ms))); }
function diasEntre(a, b) { return Math.round((aFecha(b) - aFecha(a)) / 86400000); }
function txtDias(n) { return `${n} ${n === 1 ? 'día' : 'días'}`; }
/* atiempo: hecha hasta el día de su fecha límite · tarde: hecha después · vencida: sin hacer y la fecha ya pasó ·
   enplazo: sin hacer y todavía a tiempo · sinfecha y hecha: sin fecha límite (no cuentan para el cumplimiento). */
function cumplimiento(t) {
  const hecha = t.estado === 'hecha';
  if (!t.vence) return hecha ? 'hecha' : 'sinfecha';
  if (hecha) return t.hechaEn && diasEntre(t.vence, isoDeMs(t.hechaEn)) > 0 ? 'tarde' : 'atiempo';
  return diasHasta(t.vence) < 0 ? 'vencida' : 'enplazo';
}
function diasDeRetraso(t) {
  if (!t.vence) return 0;
  if (t.estado === 'hecha') return t.hechaEn ? Math.max(0, diasEntre(t.vence, isoDeMs(t.hechaEn))) : 0;
  return Math.max(0, -diasHasta(t.vence));
}
/* El periodo se cuenta por la fecha límite; si no tiene, por el día en que se hizo (o se creó). */
function enPeriodo(t, per = MT.periodo) {
  if (per === 'todo') return true;
  const ref = t.vence || isoDeMs(t.estado === 'hecha' && t.hechaEn ? t.hechaEn : t.creado), hoy = new Date();
  if (per === 'mes') return ref.slice(0, 7) === hoyISO(hoy).slice(0, 7);
  if (per === 'ant') return ref.slice(0, 7) === hoyISO(new Date(hoy.getFullYear(), hoy.getMonth() - 1, 1)).slice(0, 7);
  const d = diasHasta(ref);
  return d <= 0 && d >= -90;
}
function resumenCumple(lista) {
  const r = { atiempo: 0, tarde: 0, vencida: 0, retraso: 0 };
  for (const t of lista) {
    const k = cumplimiento(t);
    if (k === 'atiempo') r.atiempo++;
    else if (k === 'tarde') { r.tarde++; r.retraso += diasDeRetraso(t); }
    else if (k === 'vencida') r.vencida++;
  }
  r.evaluadas = r.atiempo + r.tarde + r.vencida;
  r.pct = r.evaluadas ? Math.round(r.atiempo / r.evaluadas * 100) : null;
  r.mediaTarde = r.tarde ? r.retraso / r.tarde : 0;
  return r;
}
function periodoMt() { return PERIODOS_MT.find(p => p.id === MT.periodo) || PERIODOS_MT[0]; }

/* ---------------------------------------------------------------- de quién se ven las tareas */
function quienMt() {
  if (MT.yo !== S.yo) { MT.yo = S.yo; MT.quien = null; }
  if (MT.quien === null || (MT.quien && !MI[MT.quien])) MT.quien = MI[S.yo] ? S.yo : '';
  return MT.quien;
}
function tareasVivas() { return S.tareas.filter(t => t.proyectoId ? S.proyectos.has(t.proyectoId) : visibleDiaria(t)); }
function tareasDeQuien(q) { return tareasVivas().filter(t => !q || t.asignado === q); }
function tareasMt() {
  const q = normTxt(MT.q.trim());
  const qq = quienMt();
  return tareasVivas().filter(t => !qq || participa(t, qq)).filter(t => {
    if (MT.proyecto && (t.proyectoId || '__diaria') !== MT.proyecto) return false;
    if (!q) return true;
    const p = S.proyectos.get(t.proyectoId);
    return normTxt([t.titulo, t.detalle, t.funcion, p && p.nombre].join(' ')).includes(q);
  });
}

/* ---------------------------------------------------------------- partes de la sección */
function resumenMtHtml(base) {
  const q = quienMt(), yo = q && q === S.yo;
  if (!base.length) {
    if (MT.q.trim() || MT.proyecto) return 'Ninguna tarea coincide con el filtro.';
    return yo ? 'Aquí ves todas tus tareas de todos los proyectos, con su fecha límite y si las cumpliste a tiempo.' : q ? `${esc(nombre(q))} no tiene tareas por ahora.` : 'Aún no hay tareas en los proyectos.';
  }
  const ab = base.filter(tareaAbierta), ven = ab.filter(tareaVencida).length, hoy = ab.filter(t => t.vence && diasHasta(t.vence) === 0).length;
  const r = resumenCumple(base.filter(t => enPeriodo(t)));
  const sujeto = yo ? 'Tienes' : q ? `${esc(nombre(q))} tiene` : 'El equipo tiene';
  let s = `${sujeto} <b>${ab.length} ${ab.length === 1 ? 'tarea abierta' : 'tareas abiertas'}</b>`;
  const extra = [ven ? `<b class="late">${ven} ${ven === 1 ? 'vencida' : 'vencidas'}</b>` : '', hoy ? `${hoy} para hoy` : ''].filter(Boolean);
  if (extra.length) s += ` (${extra.join(', ')})`;
  s += '.';
  if (r.pct != null) s += ` ${yo ? 'Cumpliste' : q ? 'Cumplió' : 'Se cumplió'} a tiempo el <b>${r.pct} %</b> de las tareas con fecha límite${esc(periodoMt().frase)}.`;
  return s;
}
function quienMtHtml() {
  const q = quienMt(), vivas = tareasVivas();
  const lista = MIEMBROS.slice().sort((a, b) => Number(b.id === S.yo) - Number(a.id === S.yo));
  return lista.map(m => {
    const mias = vivas.filter(t => t.asignado === m.id && tareaAbierta(t)), v = mias.filter(tareaVencida).length;
    const tit = `${m.id === S.yo ? 'Tus tareas' : 'Tareas de ' + m.nombre}: ${mias.length} ${mias.length === 1 ? 'abierta' : 'abiertas'}${v ? `, ${v} ${v === 1 ? 'vencida' : 'vencidas'}` : ''}`;
    return `<button type="button" class="mt-chip" data-mt-quien="${m.id}" aria-pressed="${q === m.id}" style="--m:${m.color}" data-k="mtq-${m.id}" title="${esc(tit)}">${av(m.id, 'av-sm')}<span>${m.id === S.yo ? 'Tú' : esc(m.nombre)}</span>${mias.length ? `<span class="n${v ? ' late' : ''}" data-pop>${mias.length}</span>` : ''}</button>`;
  }).join('') + `<button type="button" class="mt-chip mt-chip-eq" data-mt-quien="" aria-pressed="${q === ''}" data-k="mtq-equipo" title="Las tareas de todo el equipo">${ic('users')}<span>Todo el equipo</span></button>`;
}
function kpisMtHtml(base) {
  const ab = base.filter(tareaAbierta), ven = ab.filter(tareaVencida), sem = ab.filter(tareaSemana);
  const r = resumenCumple(base.filter(t => enPeriodo(t))), fr = periodoMt().frase;
  const media = r.tarde ? (Math.round(r.mediaTarde * 10) / 10).toLocaleString('es-CO') : '';
  return [
    { id: 'abiertas', nombre: 'Abiertas', n: ab.length, color: 'var(--st-progreso)', icono: 'tareas', d: sem.length ? `${sem.length} ${sem.length === 1 ? 'vence' : 'vencen'} esta semana` : ab.length ? 'Nada vence esta semana' : 'Nada pendiente', t: 'Solo las tareas abiertas' },
    { id: 'vencidas', nombre: 'Vencidas', n: ven.length, pct: ab.length ? Math.round(ven.length / ab.length * 100) : 0, color: 'var(--danger)', icono: 'alert', d: ven.length ? 'Sin hacer y fuera de plazo' : 'Ninguna vencida', t: 'Solo las vencidas' },
    { id: 'atiempo', nombre: 'Cumplidas a tiempo', n: r.atiempo, pct: r.pct || 0, color: 'var(--st-terminado)', icono: 'check', d: r.pct == null ? 'Aún sin tareas con fecha' : `${r.pct} % de cumplimiento${fr}`, t: 'Solo las hechas hasta su fecha límite' },
    { id: 'tarde', nombre: 'Entregadas tarde', n: r.tarde, color: 'var(--st-ajustes)', icono: 'clock', d: r.tarde ? `${media} ${media === '1' ? 'día' : 'días'} tarde de media` : `Ninguna tarde${fr}`, t: 'Solo las hechas después de su fecha límite' },
  ].map(k => `<button type="button" class="kpi" style="--c:${k.color}" data-k="mtkpi-${k.id}" data-mt-kpi="${k.id}" aria-pressed="${MT.filtro === k.id}" title="${esc(k.t)}">
    <span class="kpi-ic">${ic(k.icono)}</span>${k.pct != null ? `<svg class="kpi-ring" viewBox="0 0 36 36" aria-hidden="true"><circle class="pista" cx="18" cy="18" r="15.9155" pathLength="100"></circle><circle class="valor" cx="18" cy="18" r="15.9155" pathLength="100" stroke-dasharray="${k.pct} 100" data-pct="${k.pct}" opacity="${k.pct ? 1 : 0}"></circle></svg>` : ''}
    <span class="kpi-l">${esc(k.nombre)}</span>
    <span class="kpi-n" data-num="${k.n}">${k.n}</span>
    <span class="kpi-d">${esc(k.d)}</span>
  </button>`).join('');
}
function filaMt(t) {
  const p = S.proyectos.get(t.proyectoId), e = ETA[t.estado] || ETA.pendiente, hecha = t.estado === 'hecha', k = cumplimiento(t), q = quienMt();
  const v = hecha ? null : infoVence(t), ret = diasDeRetraso(t);
  const badge = k === 'atiempo' ? `<span class="mt-cump ok" title="Hecha hasta su fecha límite">${ic('check')}A tiempo</span>` : k === 'tarde' ? `<span class="mt-cump tarde" title="Hecha después de su fecha límite">${ic('clock')}${txtDias(ret)} tarde</span>` : '';
  const bits = [
    badge,
    q && t.asignado !== q && apoyoDe(t).includes(q) ? '<span class="ta-apoyo-tag">Apoyo</span>' : '',
    t.proyectoId ? `<button type="button" class="mt-proy" data-abrir="${esc(t.proyectoId)}" title="Abrir el proyecto">${ic('board')}<span>${esc(p ? p.nombre : 'Proyecto')}</span></button>` : `<span class="mt-proy mt-diaria">${ic('sol')}<span>Tarea diaria</span></span>`,
    t.funcion ? etiquetaFuncion(t.funcion, t.proyectoId) : '',
    !q || q !== t.asignado ? `<span class="mt-quien">${av(t.asignado, 'av-sm')}${esc(t.asignado && MI[t.asignado] ? nombre(t.asignado) : 'Sin asignar')}</span>` : '',
    v ? `<span class="${v.cls}">${esc(v.txt)}</span>` : '',
    hecha ? `<span>${t.hechaEn ? 'Hecha el ' + esc(fmtDia(isoDeMs(t.hechaEn))) : 'Hecha'}${t.vence ? ' · límite ' + esc(fmtDia(t.vence)) : ''}</span>` : '',
    t.prioridad === 'alta' && !hecha ? '<span class="late">Prioridad alta</span>' : '',
    ...extrasTarea(t),
  ].filter(Boolean).join('<span class="sep" aria-hidden="true">·</span>');
  return `<article class="ta-fila mt-fila${hecha ? ' hecha' : ''}${k === 'vencida' ? ' vencida' : ''}" data-k="mt-${esc(t.id)}" style="--c:${e.color}">
    <label class="ta-check" title="${hecha ? 'Volver a «Por hacer»' : 'Marcar como hecha'}"><input type="checkbox" data-ta-hecha="${esc(t.id)}"${hecha ? ' checked' : ''}${S.puedeEscribir ? '' : ' disabled'} aria-label="${esc((hecha ? 'Hecha: ' : 'Marcar como hecha: ') + t.titulo)}"><span aria-hidden="true">${ic('check')}</span></label>
    <div class="mt-tx"><button type="button" class="ta-tx" data-ta-abrir="${esc(t.id)}"><b>${esc(t.titulo)}</b></button><span class="sub">${bits}</span></div>
    <select class="ta-estado" data-ta-estado="${esc(t.id)}" aria-label="Estado de «${esc(t.titulo)}»"${S.puedeEscribir ? '' : ' disabled'}>${ESTADOS_TAREA.map(x => `<option value="${x.id}"${x.id === (t.estado || 'pendiente') ? ' selected' : ''}>${esc(x.nombre)}</option>`).join('')}</select>
  </article>`;
}
function listaMtHtml(base) {
  const q = quienMt(), f = MT.filtro, yo = q && q === S.yo;
  if (!tareasVivas().some(t => !q || participa(t, q))) {
    const boton = S.puedeEscribir ? `<button type="button" class="btn btn-ink" data-accion="mt-nueva">${ic('plus')}Nueva tarea</button>` : '';
    return vacioGrande('mt-vacio', 'tareas', 'var(--st-progreso)', yo ? 'No tienes tareas' : q ? `${nombre(q)} no tiene tareas` : 'Aún no hay tareas',
      yo ? 'Cuando alguien te asigne una tarea en un proyecto, aparece aquí con su fecha límite. También puedes crearte una.' : 'Las tareas de los proyectos aparecen aquí con su responsable y su fecha límite.', boton);
  }
  if (!base.length) return '<p class="empty-small" data-k="mt-nada">Ninguna tarea coincide con el filtro.</p>';
  const ab = base.filter(tareaAbierta).sort(ordenTareas);
  const hechas = base.filter(t => !tareaAbierta(t) && enPeriodo(t)).sort((a, b) => (Number(b.hechaEn) || 0) - (Number(a.hechaEn) || 0));
  const grupos = [];
  if (f !== 'atiempo' && f !== 'tarde') {
    grupos.push(['vencidas', 'Vencidas', 'var(--cu-ven)', ab.filter(tareaVencida)]);
    if (f !== 'vencidas') {
      grupos.push(['hoy', 'Para hoy', 'var(--st-ajustes)', ab.filter(t => t.vence && diasHasta(t.vence) === 0)],
        ['semana', 'Próximos 7 días', 'var(--st-progreso)', ab.filter(t => t.vence && diasHasta(t.vence) >= 1 && diasHasta(t.vence) <= 7)],
        ['luego', 'Más adelante', 'var(--st-revision)', ab.filter(t => t.vence && diasHasta(t.vence) > 7)],
        ['sinfecha', 'Sin fecha límite', 'var(--st-pendiente)', ab.filter(t => !t.vence)]);
    }
  }
  if (!f) grupos.push(['hechas', 'Hechas' + periodoMt().frase, 'var(--st-terminado)', hechas]);
  if (f === 'atiempo') grupos.push(['atiempo', 'Cumplidas a tiempo' + periodoMt().frase, 'var(--cu-ok)', hechas.filter(t => cumplimiento(t) === 'atiempo')]);
  if (f === 'tarde') grupos.push(['tarde', 'Entregadas tarde' + periodoMt().frase, 'var(--cu-tarde)', hechas.filter(t => cumplimiento(t) === 'tarde')]);
  let html = !f && !ab.length ? `<p class="ta-todo" data-k="mt-todo">${ic('check')}${yo ? 'No tienes tareas abiertas.' : 'Ninguna tarea abierta.'}</p>` : '';
  for (const [id, titulo, color, items] of grupos) {
    if (!items.length) continue;
    const corta = id === 'hechas' && items.length > 8, vis = corta && !MT.masHechas ? items.slice(0, 8) : items;
    html += `<section class="mt-grupo" data-k="mtg-${id}" style="--c:${color}" aria-label="${esc(titulo)}"><h3 class="mt-gt"><span class="dot" aria-hidden="true"></span>${esc(titulo)}<span class="n">${items.length}</span></h3><div class="mt-items">${vis.map(filaMt).join('')}</div>${corta ? `<button type="button" class="linklike mt-mas" data-accion="mt-mas" data-k="mt-mas">${MT.masHechas ? 'Ver menos' : `Ver las ${items.length} hechas`}</button>` : ''}</section>`;
  }
  if (!html) {
    const txt = { vencidas: 'Ninguna tarea vencida.', abiertas: 'No hay tareas abiertas.', atiempo: 'Aún no hay tareas cumplidas a tiempo en este periodo.', tarde: 'Ninguna tarea entregada tarde en este periodo.' }[f] || 'Nada por aquí.';
    html = `<p class="empty-small" data-k="mt-nada-${f || 'x'}">${txt}</p>`;
  }
  return html;
}
/* Cumplimiento del equipo: a tiempo, tarde y vencidas de cada uno (las tareas con fecha límite del periodo). */
function lateralMtHtml() {
  const per = periodoMt(), q = quienMt(), enPer = tareasVivas().filter(t => enPeriodo(t)), eq = resumenCumple(enPer);
  const filas = MIEMBROS.map(m => {
    const r = resumenCumple(enPer.filter(t => t.asignado === m.id)), tot = r.evaluadas;
    const tit = tot ? `${m.nombre}: ${r.atiempo} a tiempo, ${r.tarde} tarde y ${r.vencida} ${r.vencida === 1 ? 'vencida' : 'vencidas'}` : `${m.nombre}: sin tareas con fecha límite`;
    const barra = tot ? [['ok', r.atiempo], ['tarde', r.tarde], ['ven', r.vencida]].filter(x => x[1]).map(([c, n]) => `<i class="${c}" style="flex-grow:${n}"></i>`).join('') : '';
    return `<button type="button" class="mt-cu" data-mt-quien="${m.id}" aria-pressed="${q === m.id}" data-k="mtcu-${m.id}" title="${esc(tit)}">
      ${av(m.id, 'av-sm')}<span class="mt-cu-n">${esc(m.nombre)}${m.id === S.yo ? ' <span class="muted">(tú)</span>' : ''}</span><span class="mt-cu-pct">${r.pct == null ? '—' : r.pct + ' %'}</span>
      <span class="mt-barra" aria-hidden="true">${barra}</span>
      <span class="mt-cu-d">${tot ? `${r.atiempo} a tiempo · ${r.tarde} tarde · ${r.vencida} ${r.vencida === 1 ? 'vencida' : 'vencidas'}` : 'Sin tareas con fecha límite'}</span>
    </button>`;
  }).join('');
  const cab = `<h2><span class="sq" style="--c:var(--st-terminado)">${ic('check')}</span>Cumplimiento${eq.pct == null ? '' : `<span class="tot" title="De todo el equipo">${eq.pct} %</span>`}</h2>`;
  if (!eq.evaluadas) {
    return `<section class="sec mt-cumple" data-k="mt-cumple">${cab}<p class="mt-vacio" data-k="mt-cu-vacio">${per.id === 'todo' ? 'Aún no hay tareas con fecha límite que ya se hayan cumplido o vencido.' : `No hay tareas con fecha límite ${esc(per.nombre)}.`} Ponle fecha a las tareas y aquí verás quién las cumple a tiempo.</p>
      <p class="mt-ayuda"><b>A tiempo:</b> hecha hasta el día de su fecha límite. <b>Tarde:</b> hecha después. <b>Vencida:</b> sigue sin hacer y la fecha ya pasó.</p></section>`;
  }
  return `<section class="sec mt-cumple" data-k="mt-cumple">${cab}
    <p class="mt-per">${per.id === 'todo' ? 'Tareas con fecha límite, de siempre' : 'Tareas con fecha límite · ' + esc(per.nombre)}</p>
    <div class="mt-cu-filas">${filas}</div>
    <div class="mt-ley" aria-hidden="true"><span><i class="ok"></i>A tiempo</span><span><i class="tarde"></i>Tarde</span><span><i class="ven"></i>Vencida</span></div>
    <p class="mt-ayuda"><b>A tiempo:</b> hecha hasta el día de su fecha límite. <b>Tarde:</b> hecha después. <b>Vencida:</b> sigue sin hacer y la fecha ya pasó. Las tareas sin fecha no cuentan.</p>
  </section>`;
}
function pintarMisTareas() {
  if (C.seccion !== 'tareas' || !$('#misTareas')) return;
  const q = quienMt(), anima = !!C.entro.tareas && !C.pintandoSeccion && seccionVisible('tareas');
  const listas = T.cargadas || S.sinDb;
  const ti = q && q === S.yo ? 'Mis tareas' : q ? `Tareas de ${nombre(q)}` : 'Tareas del equipo';
  if ($('#mtTitulo').textContent !== ti) $('#mtTitulo').textContent = ti;
  const base = tareasMt(), propias = q ? base.filter(t => t.asignado === q) : base;
  const sub = listas ? resumenMtHtml(propias) : 'Cargando tareas…', s = $('#mtS');
  if (s._h !== sub) { s._h = sub; s.innerHTML = sub; }
  $('#mtNueva').hidden = !S.puedeEscribir;
  morph($('#mtQuien'), quienMtHtml(), { animar: false });
  morph($('#mtKpis'), kpisMtHtml(propias), { animar: anima });
  const sp = $('#mtProyecto'), deQ = tareasDeQuien(q);
  const ps = [...S.proyectos.values()].filter(p => p.id === MT.proyecto || deQ.some(t => t.proyectoId === p.id)).sort((a, b) => String(a.nombre).localeCompare(String(b.nombre), 'es'));
  const opc = '<option value="">Todos los proyectos</option>' + (MT.proyecto === '__diaria' || deQ.some(t => !t.proyectoId) ? '<option value="__diaria">Tareas diarias</option>' : '') + ps.map(p => `<option value="${esc(p.id)}">${esc(p.nombre)}</option>`).join('');
  if (sp._html !== opc) { sp._html = opc; sp.innerHTML = opc; }
  if (sp.value !== MT.proyecto) sp.value = MT.proyecto;
  const sper = $('#mtPeriodo');
  if (!sper.options.length) sper.innerHTML = PERIODOS_MT.map(p => `<option value="${p.id}">Cumplimiento: ${esc(p.nombre)}</option>`).join('');
  if (sper.value !== MT.periodo) sper.value = MT.periodo;
  morph($('#mtLista'), listas ? listaMtHtml(base) : '<div class="skel" data-k="mt-skel"></div>', { animar: anima, alEntrar: (el, i) => MOV.blurInSm(el, Math.min(i, 8) * CASCADA.items) });
  morph($('#mtLateral'), lateralMtHtml(), { animar: anima });
  if (MT.abrirPend && T.cargadas) abrirTareaRuta(MT.abrirPend);
}
function entradaMisTareas(delay = 0) {
  C.entro.tareas = true;
  MOV.cardIn($('#misTareas .crm-head'), delay, $$('#misTareas .crm-head-tx > *, #misTareas .crm-head .row > *'), 0.1, CASCADA.interior);
  $$('#mtQuien .mt-chip').forEach((el, i) => MOV.blurInSm(el, delay + 0.08 + i * CASCADA.nav));
  $$('#mtKpis .kpi').forEach((k, i) => {
    const d = delay + 0.12 + i * CASCADA.tarjetas;
    MOV.cardIn(k, d, ['.kpi-ic', '.kpi-l', '.kpi-n', '.kpi-d'].map(x => k.querySelector(x)).filter(Boolean), 0.13, CASCADA.interior);
    const n = k.querySelector('.kpi-n'); if (n && n.dataset.num) contar(n, +n.dataset.num, { desde: 0, delay: d + 0.08 });
  });
  MOV.blurIn($('#misTareas .toolbar'), delay + 0.3);
  $$('#mtLista > *').slice(0, 10).forEach((el, i) => MOV.fila(el, delay + 0.36 + i * CASCADA.filas));
  MOV.gelatina($('#mtLateral'), delay);
  $$('#mtLateral .sec > h2, #mtLateral .mt-cu').forEach((el, i) => MOV.blurInSm(el, delay + 0.1 + Math.min(i, 10) * CASCADA.nav));
}
/* #tarea-<id> (desde un aviso o un correo) abre la tarea encima de Mis tareas. */
function abrirTareaRuta(id) {
  if (!T.cargadas || S.cargando) { MT.abrirPend = id; return; }
  MT.abrirPend = null;
  try { history.replaceState(null, '', '#mis-tareas'); } catch (e) { location.replace('#mis-tareas'); }
  const t = S.tareas.find(x => x.id === id);
  if (!t || (t.proyectoId && !S.proyectos.has(t.proyectoId))) { toast('Esa tarea ya no existe.'); return; }
  abrirTarea(id);
}

/* ---------------------------------------------------------------- eventos */
const ACCIONES_MT = {
  'mt-nueva': () => abrirTarea(null, MT.proyecto || '', quienMt() || null),
  'mt-mas': () => { MT.masHechas = !MT.masHechas; pintar(); },
  'mt-tablero': () => { if (S.vista !== 'tareas') { S.vista = 'tareas'; lsSet('vitrina.vista', 'tareas'); } irRuta(''); },
};
function misTareasClick(e, t) {
  const ac = t.closest('[data-accion]');
  if (ac && ACCIONES_MT[ac.dataset.accion]) { e.preventDefault(); if (!ac.disabled) ACCIONES_MT[ac.dataset.accion](ac, e); return true; }
  const q = t.closest('[data-mt-quien]');
  if (q) { MT.quien = q.dataset.mtQuien; MT.masHechas = false; pintar(); return true; }
  const k = t.closest('[data-mt-kpi]');
  if (k) { MT.filtro = MT.filtro === k.dataset.mtKpi ? '' : k.dataset.mtKpi; pintar(); return true; }
  return false;
}
function misTareasEnlazar() {
  $('#mtBuscar').addEventListener('input', (e) => { MT.q = e.target.value; pintar(); });
  $('#mtProyecto').addEventListener('change', (e) => { MT.proyecto = e.target.value; pintar(); });
  $('#mtPeriodo').addEventListener('change', (e) => { MT.periodo = e.target.value; lsSet('vitrina.mtPeriodo', MT.periodo); MT.masHechas = false; pintar(); });
}
/* =====================================================================
   Avisos: a quien le asignan una tarea le llega un aviso. La campana
   cuenta los que no ha leído y, si tiene el panel abierto, se lo dice al momento.
   ===================================================================== */
const AV = { todos: [], cargados: false, para: undefined, vistos: new Set(), leidos: new Map(), limpio: false };

/* ===== AVISOS · DATOS (versión del hosting: api.php y MySQL) ===== */
/* El servidor crea el aviso al asignar una tarea y llega con cada consulta del panel. Si la persona lo activa,
   también sale como aviso del navegador cuando el panel está en otra pestaña o minimizado. */
const AVISOS = {
  navegador: true, ultimaOculta: 0,
  suscribir() {},
  aplicar(j) { if (Array.isArray(j.avisos)) recibirAvisos(j.avisos.map(a => Object.assign(a, { creado: aLocal(a.creado), leido: a.leido ? aLocal(a.leido) : null }))); },
  async crear() {},
  async leer(ids) { try { await api('avisosLeer', { datos: { ids } }); } catch (e) { console.warn('No se pudo marcar el aviso', e); } },
  limpiar: null,
  activos() { return 'Notification' in window && Notification.permission === 'granted' && lsGet('vitrina.notif', '') === '1'; },
  async activar() {
    if (!('Notification' in window)) { toast('Este navegador no permite avisos en el escritorio.'); return; }
    let p = Notification.permission;
    if (p === 'default') { try { p = await Notification.requestPermission(); } catch (e) { p = Notification.permission; } }
    if (p === 'granted') { lsSet('vitrina.notif', '1'); toast('Listo: te avisamos en el escritorio aunque el panel esté en otra pestaña.'); }
    else if (p === 'denied') toast('El navegador bloqueó los avisos. Permítelos desde el candado de la barra de direcciones.');
    pintarAvisos();
  },
  desactivar() { lsSet('vitrina.notif', '0'); pintarAvisos(); },
  mostrar(a) {
    if (!this.activos() || !document.hidden) return;
    try {
      const n = new Notification(a.tipo === 'varias' ? 'Nuevas tareas · Vitrina' : 'Nueva tarea · Vitrina', { body: textoAviso(a, true), tag: 'vitrina-' + a.id });
      n.onclick = () => { try { window.focus(); } catch (e) { /* sigue */ } abrirAviso(a.id); n.close(); };
    } catch (e) { /* algunos navegadores del móvil no muestran avisos desde la página */ }
  },
  pieHtml() {
    if (!('Notification' in window)) return '';
    if (!window.isSecureContext) return 'Los avisos en el escritorio necesitan el panel con https://';
    if (Notification.permission === 'denied') return 'El navegador bloqueó los avisos en el escritorio.';
    if (this.activos()) return `Avisos en el escritorio activados · <button type="button" class="linklike" data-accion="av-notif-no">Desactivar</button>`;
    return `<button type="button" class="linklike" data-accion="av-notif-si">Activar avisos en el escritorio</button>`;
  },
  click(e, t) {
    const b = t.closest('[data-accion="av-notif-si"], [data-accion="av-notif-no"]'); if (!b) return false;
    e.preventDefault();
    if (b.dataset.accion === 'av-notif-si') this.activar(); else this.desactivar();
    return true;
  },
  /* Con el panel oculto no se consultan los datos; si los avisos del escritorio están activados, cada 30 s se piden solo los avisos. */
  async revisarOculto() {
    if (!this.activos() || !S.yo || Date.now() - this.ultimaOculta < 30000) return;
    this.ultimaOculta = Date.now();
    try { const j = await api('avisos'); if (j && S.yo) { if (j.ahora) S.desfase = Number(j.ahora) - Date.now(); this.aplicar(j); } } catch (e) { /* se intenta en la próxima vuelta */ }
  },
  olvidar() { AV.todos = []; AV.cargados = false; AV.para = undefined; AV.vistos = new Set(); AV.leidos.clear(); AV.limpio = false; cerrarAvisos(); },
};
/* ===== AVISOS · FIN DATOS ===== */

/* Solo los avisos de quien entró y cuya tarea (o proyecto) sigue existiendo. */
function avisoVigente(a) {
  if (!T.cargadas || S.cargando) return true;
  if (a.tipo === 'varias') return S.proyectos.has(a.proyectoId);
  const t = S.tareas.find(x => x.id === a.tareaId);
  return !!t && (!t.proyectoId || S.proyectos.has(t.proyectoId));
}
function misAvisos() {
  if (!S.yo) return [];
  return AV.todos.filter(a => a.para === S.yo && avisoVigente(a)).sort((a, b) => (Number(b.creado) || 0) - (Number(a.creado) || 0)).slice(0, 40);
}
function avisosSinLeer() { return misAvisos().filter(a => !a.leido); }
function recibirAvisos(todos) {
  const primera = !AV.cargados;
  AV.todos = Array.isArray(todos) ? todos : [];
  AV.cargados = true;
  /* Lo marcado aquí como leído vale aunque el servidor todavía no lo haya guardado. */
  for (const a of AV.todos) {
    if (a.leido) AV.leidos.delete(a.id);
    else if (AV.leidos.has(a.id)) a.leido = AV.leidos.get(a.id);
  }
  if (primera) AV.para = undefined;
  revisarAvisos(!primera);
  limpiarAvisos();
}
/* Los avisos que llegan mientras el panel está abierto salen también como aviso emergente. */
function revisarAvisos(avisar) {
  if (!AV.cargados) return;
  const mios = AV.todos.filter(a => a.para === S.yo);
  if (AV.para !== S.yo) { AV.para = S.yo; AV.vistos = new Set(mios.map(a => a.id)); avisar = false; }
  const nuevos = [];
  for (const a of mios) {
    if (AV.vistos.has(a.id)) continue;
    AV.vistos.add(a.id);
    if (avisar && S.yo && !a.leido && Date.now() - (Number(a.creado) || 0) < 10 * 60000) nuevos.push(a);
  }
  nuevos.sort((a, b) => (Number(a.creado) || 0) - (Number(b.creado) || 0)).slice(-3).forEach(avisoNuevo);
  pintarAvisos();
}
function textoAviso(a, plano) {
  const quien = nombre(a.de), p = S.proyectos.get(a.proyectoId), pn = p ? p.nombre : 'un proyecto', n = Number(a.n) || 0;
  if (a.tipo === 'varias') return plano ? `${quien} te asignó ${n} tareas en ${pn}.` : `<b>${esc(quien)}</b> te asignó ${n} tareas en <b>${esc(pn)}</b>`;
  if (a.tipo === 'apoyo') return plano ? `${quien} te pidió apoyo en «${a.titulo}»${p ? ' (' + pn + ')' : ''}.` : `<b>${esc(quien)}</b> te pidió apoyo en «${esc(a.titulo)}»`;
  return plano ? `${quien} te asignó «${a.titulo}»${p ? ' en ' + pn : a.proyectoId ? ' en ' + pn : ' como tarea diaria'}.` : `<b>${esc(quien)}</b> te asignó «${esc(a.titulo)}»`;
}
function avisoNuevo(a) {
  toast({ texto: textoAviso(a, true), boton: { texto: a.tipo === 'varias' ? 'Ver proyecto' : 'Ver tarea', fn: () => abrirAviso(a.id) } });
  const ic0 = $('#btnAvisos .ic');
  if (ic0 && !$('#btnAvisos').hidden && !reducido()) { try { ic0.animate([{ transform: 'rotate(0)' }, { transform: 'rotate(14deg)' }, { transform: 'rotate(-11deg)' }, { transform: 'rotate(7deg)' }, { transform: 'rotate(-4deg)' }, { transform: 'rotate(0)' }], { duration: 700, easing: 'ease-out' }); } catch (e) { /* sin animación */ } }
  if (AVISOS.navegador && AVISOS.mostrar) AVISOS.mostrar(a);
}

/* ---------------------------------------------------------------- campana y panel */
function itemAviso(a) {
  const p = S.proyectos.get(a.proyectoId), t = a.tipo !== 'varias' ? S.tareas.find(x => x.id === a.tareaId) : null;
  const otra = t && a.tipo !== 'apoyo' && t.asignado !== a.para, v = t && !otra && tareaAbierta(t) ? infoVence(t) : null;
  const estado = otra ? (t.asignado && MI[t.asignado] ? 'ahora es de ' + esc(nombre(t.asignado)) : 'ahora no tiene responsable') : v ? `<span class="${v.cls}">${esc(v.txt)}</span>` : t && !tareaAbierta(t) ? 'ya está hecha' : '';
  const sub = [p ? esc(p.nombre) : t && !t.proyectoId ? 'Tarea diaria' : '', esc(fmtRel(Number(a.creado))), estado].filter(Boolean).join(' · ');
  return `<button type="button" class="av-item${a.leido ? '' : ' nuevo'}" data-aviso="${esc(a.id)}" data-k="av-${esc(a.id)}">${av(a.de, 'av-sm')}<span class="av-tx"><span class="av-t">${textoAviso(a)}</span><span class="av-s">${sub}</span></span>${a.leido ? '<span></span>' : '<span class="av-punto" title="Sin leer"></span>'}</button>`;
}
function pintarPanelAvisos() {
  const lista = misAvisos(), n = lista.filter(a => !a.leido).length;
  $('#avLeerTodo').hidden = !n;
  morph($('#avLista'), lista.length ? lista.map(itemAviso).join('') : `<p class="av-vacio" data-k="av-vacio">${ic('campana')}<span>No tienes avisos. Cuando alguien te asigne una tarea, te avisamos aquí.</span></p>`, { animar: !$('#panelAvisos').hidden && !$('#panelAvisos')._cerrando });
  const extra = AVISOS.navegador && AVISOS.pieHtml ? AVISOS.pieHtml() : '';
  const nav = $('#avNav'); if (nav._h !== extra) { nav._h = extra; nav.innerHTML = extra; }
}
function pintarAvisos() {
  const b = $('#btnAvisos'); if (!b) return;
  if (AV.cargados && AV.para !== S.yo) { revisarAvisos(false); return; }
  const ver = !!S.yo && !S.sinDb;
  if (b.hidden === ver) b.hidden = !ver;
  const n = ver ? avisosSinLeer().length : 0, nb = $('#nbAvisos');
  nb.hidden = !n;
  if (n) ponerTexto(nb, n > 99 ? '99+' : String(n));
  const et = n ? `Avisos: ${n} sin leer` : 'Avisos';
  if (b.getAttribute('aria-label') !== et) { b.setAttribute('aria-label', et); b.title = et; }
  if (!ver) cerrarAvisos();
  const p = $('#panelAvisos'); if (!p.hidden && !p._cerrando) pintarPanelAvisos();
}
function alternarAvisos() {
  const m = $('#panelAvisos');
  if (!m.hidden && !m._cerrando) return cerrarAvisos();
  cerrarMenu();
  pintarPanelAvisos();
  const r = $('#btnAvisos').getBoundingClientRect(), cw = document.documentElement.clientWidth, w = Math.min(380, cw - 16);
  m.style.top = Math.round(r.bottom + 8) + 'px';
  m.style.right = Math.max(8, Math.min(Math.round(cw - r.right), cw - w - 8)) + 'px';
  abrirPopover(m);
  $('#btnAvisos').setAttribute('aria-expanded', 'true');
  const f = m.querySelector('.av-item') || m.querySelector('button:not([hidden])'); if (f) f.focus({ preventScroll: true });
}
function cerrarAvisos() {
  const m = $('#panelAvisos'); if (m && !m.hidden) cerrarPopover(m);
  const b = $('#btnAvisos'); if (b) b.setAttribute('aria-expanded', 'false');
}
function marcarLeidos(ids) {
  const ahora = Date.now(), cambian = [];
  for (const id of ids) { const a = AV.todos.find(x => x.id === id); if (a && !a.leido) { a.leido = ahora; AV.leidos.set(id, ahora); cambian.push(id); } }
  if (!cambian.length) return;
  pintarAvisos();
  AVISOS.leer(cambian);
}
/* Abrir la tarea desde cualquier sitio cuenta como haber leído su aviso. */
function avisosDeTareaVistos(tid) { if (S.yo) marcarLeidos(AV.todos.filter(a => a.para === S.yo && !a.leido && a.tareaId === tid).map(a => a.id)); }
function abrirAviso(id) {
  const a = AV.todos.find(x => x.id === id); if (!a) return;
  cerrarAvisos();
  marcarLeidos([a.id]);
  if (a.tipo === 'varias') { if (S.proyectos.has(a.proyectoId)) irAProyecto(a.proyectoId); else toast('Ese proyecto ya no existe.'); return; }
  const t = S.tareas.find(x => x.id === a.tareaId);
  if (!t || (t.proyectoId && !S.proyectos.has(t.proyectoId))) { toast('Esa tarea ya no existe.'); return; }
  abrirTarea(t.id);
}
/* Cada uno guarda sus últimos avisos: los leídos de hace más de 60 días (o más allá de los 40 últimos) se borran. */
function limpiarAvisos() {
  if (AV.limpio || !S.yo || !S.puedeEscribir || !AVISOS.limpiar) return;
  AV.limpio = true;
  const mios = AV.todos.filter(a => a.para === S.yo).sort((a, b) => (Number(b.creado) || 0) - (Number(a.creado) || 0));
  const viejo = Date.now() - 60 * 86400000, muyViejo = Date.now() - 180 * 86400000;
  const borrar = mios.filter((a, i) => (Number(a.creado) || 0) < muyViejo || (a.leido && (i >= 40 || (Number(a.creado) || 0) < viejo))).map(a => a.id);
  if (borrar.length) AVISOS.limpiar(borrar);
}

/* ---------------------------------------------------------------- eventos */
const ACCIONES_AV = {
  'av-leer-todo': () => marcarLeidos(avisosSinLeer().map(a => a.id)),
  'av-mis-tareas': () => { cerrarAvisos(); MT.quien = null; MT.filtro = ''; irRuta('mis-tareas'); },
};
function avisosClick(e, t) {
  if (t.closest('#btnAvisos')) { e.preventDefault(); alternarAvisos(); return true; }
  const it = t.closest('[data-aviso]');
  if (it) { abrirAviso(it.dataset.aviso); return true; }
  const ac = t.closest('[data-accion]');
  if (ac && ACCIONES_AV[ac.dataset.accion]) { e.preventDefault(); ACCIONES_AV[ac.dataset.accion](ac, e); return true; }
  if (AVISOS.navegador && AVISOS.click && AVISOS.click(e, t)) return true;
  const p = $('#panelAvisos');
  if (p && !p.hidden && !p._cerrando && !t.closest('#panelAvisos')) cerrarAvisos();
  return false;
}
function avisosEscape() {
  const p = $('#panelAvisos');
  if (p && !p.hidden && !p._cerrando) { cerrarAvisos(); $('#btnAvisos').focus(); return true; }
  return false;
}
/* =====================================================================
   Tablero del proyecto, como Trello: junto a la vista previa, las tareas
   en columnas por estado. Las tarjetas se arrastran entre columnas y se
   ordenan a mano; al pie de cada columna se añaden tarjetas nuevas.
   ===================================================================== */
const TL = { modo: lsGet('vitrina.modoV', '') === 'tablero' ? 'tablero' : 'vista', modoProyecto: null, quien: null, funcion: null, componer: null, compAsig: '', finArrastre: 0, abrirEnTablero: null };
const ARR = { estado: null, pend: null };

function valorOrden(t) { const o = Number(t.orden); return t.orden != null && isFinite(o) ? o : Number(t.creado) || 0; }
function ordenManual(a, b) { return valorOrden(a) - valorOrden(b) || (Number(a.creado) || 0) - (Number(b.creado) || 0); }
/* Al cambiar de estado sin arrastrar (casilla, lista o ventana), la tarjeta sube al principio de su nueva columna. */
function ordenArriba(t, estado) {
  const otras = S.tareas.filter(x => x.id !== t.id && x.proyectoId === t.proyectoId && (x.estado || 'pendiente') === estado);
  return otras.length ? Math.min(...otras.map(valorOrden)) - 1024 : Date.now();
}
/* Sin archivos no hay vista previa: el proyecto abre en el tablero. Si no, se recuerda lo último que se eligió. */
function modoStage() {
  const pid = S.detalle; if (!pid || pid === '__ejemplo') return 'vista';
  const p = S.proyectos.get(pid);
  return TL.modoProyecto || (p && !p.version ? 'tablero' : TL.modo);
}
function cambiarModoStage(m) {
  if (m !== 'vista' && m !== 'tablero') return;
  const antes = modoStage();
  TL.modo = m; TL.modoProyecto = m; lsSet('vitrina.modoV', m);
  if (m === 'vista') TL.componer = null;
  pintarTableroProyecto();
  if (antes === m) return;
  const b = $(`#vModo [data-modo-v="${m}"]`); if (b) MOV.cruce(b);
  if (m === 'tablero') entradaTablero();
  else { if (!reducido()) MOV.fundir($('#vStage'), 0, 1, 0.25); requestAnimationFrame(() => V.ajustar()); }
}
function entradaTablero() {
  if (reducido()) return;
  $$('#tlCols .tl-col').forEach((c, i) => {
    MOV.cardIn(c, i * CASCADA.tarjetas);
    $$('.tl-card', c).slice(0, 6).forEach((k, j) => MOV.blurInSm(k, 0.08 + i * CASCADA.tarjetas + j * CASCADA.items));
  });
}

/* ---------------------------------------------------------------- tarjetas y columnas */
function tarjetaTrello(t) {
  const hecha = t.estado === 'hecha', k = cumplimiento(t), ret = diasDeRetraso(t);
  let fecha = '';
  if (t.vence) {
    const d = diasHasta(t.vence);
    const cls = k === 'atiempo' ? 'ok' : k === 'tarde' ? 'tarde' : k === 'vencida' ? 'ven' : d <= 1 ? 'pronto' : '';
    const tit = 'Fecha límite: ' + fmtDia(t.vence) + (k === 'atiempo' ? ' · hecha a tiempo' : k === 'tarde' ? ` · hecha ${txtDias(ret)} tarde` : k === 'vencida' ? ` · vencida hace ${txtDias(ret)}` : d === 0 ? ' · vence hoy' : d === 1 ? ' · vence mañana' : '');
    fecha = `<span class="tl-fecha ${cls}" title="${esc(tit)}">${ic(hecha ? 'check' : 'clock')}${esc(fmtDia(t.vence))}${k === 'tarde' ? ` · ${ret} d tarde` : ''}</span>`;
  } else if (hecha) fecha = `<span class="tl-fecha" title="Hecha${t.hechaEn ? ' el ' + esc(fmtDia(isoDeMs(t.hechaEn))) : ''}">${ic('check')}Hecha</span>`;
  const et = (t.funcion ? etiquetaFuncion(t.funcion, t.proyectoId, 'tl-et fx') : '') + (hecha ? '' : t.prioridad === 'alta' ? '<span class="tl-et alta">Prioridad alta</span>' : t.prioridad === 'baja' ? '<span class="tl-et baja">Prioridad baja</span>' : '');
  const quien = t.asignado && MI[t.asignado] ? nombre(t.asignado) : 'Sin asignar';
  return `<article class="tl-card${hecha ? ' hecha' : ''}${k === 'vencida' ? ' vencida' : ''}" data-k="tlc-${esc(t.id)}" data-tl-card="${esc(t.id)}" tabindex="0" role="button" aria-label="${esc(t.titulo)}. ${esc(quien)}${t.funcion ? '. Función: ' + esc(t.funcion) : ''}${t.vence ? '. Fecha límite: ' + esc(fmtDia(t.vence)) : ''}">
    ${et ? `<div class="tl-ets">${et}</div>` : ''}
    <p class="tl-t">${esc(t.titulo)}</p>
    <div class="tl-pie">${fecha}${t.detalle ? `<span class="tl-ico" title="Tiene detalle">${ic('note')}</span>` : ''}${extrasTarea(t, { area: false }).join('')}<span class="tl-av" title="${esc(quien)}">${av(t.asignado, 'av-sm')}</span></div>
  </article>`;
}
function composerHtml(e) {
  const opc = [{ id: '', nombre: 'Sin asignar' }, ...MIEMBROS].map(m => `<option value="${m.id}"${m.id === TL.compAsig ? ' selected' : ''}>${esc(m.nombre)}</option>`).join('');
  return `<form class="tl-comp" data-tl-form="${e.id}" data-k="tlf-${e.id}" autocomplete="off">
    <textarea class="textarea" data-tl-texto rows="2" maxlength="160" placeholder="Escribe la tarea y pulsa Enter" aria-label="Nueva tarjeta en ${esc(e.nombre)}"></textarea>
    <div class="tl-comp-f"><select class="select select-sm" data-tl-asig aria-label="Asignar a">${opc}</select><button type="submit" class="btn btn-ink btn-sm">Añadir</button><button type="button" class="btn btn-ghost btn-icon btn-sm" data-tl-cerrar title="Cancelar" aria-label="Cancelar">${ic('x')}</button></div>
  </form>`;
}
function columnaTl(e, todas) {
  const items = todas.filter(t => (t.estado || 'pendiente') === e.id).sort(ordenManual);
  const vis = items.filter(t => (TL.quien == null || (MI[t.asignado] ? t.asignado : '') === TL.quien) && enFuncionTl(t));
  const pie = !S.puedeEscribir ? '' : TL.componer === e.id ? composerHtml(e) : `<button type="button" class="tl-anadir" data-tl-anadir="${e.id}" data-k="tla-${e.id}">${ic('plus')}Añadir una tarjeta</button>`;
  return `<section class="tl-col" data-k="tlcol-${e.id}" data-tl-col="${e.id}" style="--c:${e.color}" aria-label="${esc(e.nombre)}">
    <header class="tl-col-h"><span class="dot" aria-hidden="true"></span><h3>${esc(e.nombre)}</h3><span class="count" data-pop>${vis.length}</span></header>
    <div class="tl-cards" data-tl-lista="${e.id}">${vis.map(tarjetaTrello).join('')}${vis.length ? '' : `<p class="tl-vacia" data-k="tlv-${e.id}">${TL.quien != null && TL.funcion == null ? 'Nada de esta persona aquí' : TL.quien != null || TL.funcion != null ? 'Nada con este filtro aquí' : 'Sin tarjetas'}</p>`}</div>
    ${pie}
  </section>`;
}
function enFuncionTl(t) { return TL.funcion == null || (TL.funcion === '' ? !t.funcion : normImp(t.funcion) === normImp(TL.funcion)); }
/* Si el proyecto tiene funciones, se puede ver solo una (o las tarjetas sin función). */
function pintarFiltroFuncion(pid, todas) {
  const sel = $('#tlFuncion'); if (!sel) return;
  const fns = pid ? funcionesDe(pid) : [], sin = todas.some(t => !t.funcion);
  if (TL.funcion != null && TL.funcion !== '' && !fns.some(f => normImp(f) === normImp(TL.funcion))) TL.funcion = null;
  if (TL.funcion === '' && (!sin || !fns.length)) TL.funcion = null;
  sel.hidden = !fns.length;
  if (!fns.length) return;
  const n = (f) => todas.filter(t => f === '' ? !t.funcion : t.funcion && normImp(t.funcion) === normImp(f)).length;
  const opc = `<option value="__todas">Todas las funciones</option>` + fns.map(f => `<option value="${esc(f)}">${esc(f)} · ${n(f)}</option>`).join('') + (sin ? `<option value="">Sin función · ${n('')}</option>` : '');
  if (sel._html !== opc) { sel._html = opc; sel.innerHTML = opc; }
  const v = TL.funcion == null ? '__todas' : TL.funcion === '' ? '' : fns.find(f => normImp(f) === normImp(TL.funcion));
  if (sel.value !== v) sel.value = v;
  sel.classList.toggle('activo', TL.funcion != null);
  sel.style.setProperty('--fx', TL.funcion ? colorFuncion(TL.funcion, pid) : 'transparent');
}
function pintarTableroProyecto() {
  const st = $('#detalle .stage'), seg = $('#vModo'); if (!st || !seg) return;
  const pid = S.detalle, ej = !pid || pid === '__ejemplo', modo = modoStage();
  seg.hidden = ej;
  st.classList.toggle('modo-tablero', modo === 'tablero');
  $$('#vModo [data-modo-v]').forEach(b => b.setAttribute('aria-pressed', String(b.dataset.modoV === modo)));
  if (!ej) moverIndicador(seg, $(`#vModo [data-modo-v="${modo}"]`), !$('#detalle').hidden && !reducido());
  const todas = ej ? [] : tareasDe(pid), k = cuentaTareas(todas);
  ponerTexto($('#vModoN'), k.total ? `${k.hechas}/${k.total}` : '');
  $('#vModoN').classList.toggle('late', k.vencidas > 0);
  $('#vTablero').hidden = modo !== 'tablero';
  $('#tlHerr').hidden = modo !== 'tablero';
  $('#tlImportar').hidden = ej || !S.puedeEscribir;
  if (modo !== 'tablero' || ej || ARR.estado) return;
  pintarFiltroFuncion(pid, todas);
  const con = [...new Set(todas.map(t => (MI[t.asignado] ? t.asignado : '')))];
  if (TL.quien != null && !con.includes(TL.quien)) TL.quien = null;
  const ids = MIEMBROS.map(m => m.id).filter(id => con.includes(id)).concat(con.includes('') ? [''] : []);
  morph($('#tlQuien'), ids.length > 1 ? ids.map(id => { const t = id ? 'Solo las tarjetas de ' + nombre(id) : 'Solo las tarjetas sin asignar'; return `<button type="button" data-tl-quien="${id}" data-k="tlq-${id || 'nadie'}" aria-pressed="${TL.quien === id}" title="${esc(t)}" aria-label="${esc(t)}" style="--m:${id ? MI[id].color : 'var(--muted)'}">${av(id || null)}</button>`; }).join('') : '', { animar: false });
  morph($('#tlAvance'), k.total ? `<span>${k.hechas} de ${k.total} ${k.total === 1 ? 'hecha' : 'hechas'}</span><span class="meter" style="--c:var(--st-terminado)"><i style="width:${k.pct}%"></i></span>` : '', { animar: false });
  morph($('#tlCols'), ESTADOS_TAREA.map(e => columnaTl(e, todas)).join(''), { animar: !$('#detalle').hidden, alEntrar: (el, i) => MOV.blurInSm(el, Math.min(i, 6) * CASCADA.items) });
}

/* ---------------------------------------------------------------- añadir tarjetas */
function abrirComposer(estado) {
  if (!S.puedeEscribir) return;
  const p = S.proyectos.get(S.detalle);
  TL.componer = estado;
  TL.compAsig = TL.quien && MI[TL.quien] ? TL.quien : p && MI[p.encargado] ? p.encargado : MI[S.yo] ? S.yo : '';
  pintarTableroProyecto();
  enfocarComposer(estado);
}
function enfocarComposer(estado) {
  const f = $(`#tlCols [data-tl-form="${estado}"]`); if (!f) return;
  f.querySelector('textarea').focus({ preventScroll: true });
  const l = f.parentNode.querySelector('.tl-cards'); if (l) l.scrollTop = l.scrollHeight;
  const sc = $('#vTablero'), c = f.closest('.tl-col').getBoundingClientRect(), r = sc.getBoundingClientRect();
  if (c.left < r.left) sc.scrollLeft -= r.left - c.left + 12; else if (c.right > r.right) sc.scrollLeft += c.right - r.right + 12;
}
function cerrarComposer() { if (!TL.componer) return false; TL.componer = null; pintarTableroProyecto(); return true; }
async function enviarComposer(form) {
  const ta = form.querySelector('textarea'), titulo = limpiarTx(ta.value, 160), estado = form.dataset.tlForm, pid = S.detalle;
  if (!titulo) { ta.focus(); return; }
  if (!pid || pid === '__ejemplo' || form._enviando) return;
  const asignado = form.querySelector('[data-tl-asig]').value || null;
  TL.compAsig = asignado || '';
  ta.value = ''; form._enviando = true;
  const id = await TAREAS.crear({ proyectoId: pid, titulo, asignado, estado, prioridad: 'media', vence: null, detalle: '', funcion: TL.funcion || null });
  form._enviando = false;
  if (!id) { ta.value = titulo; ta.focus(); return; }
  if (asignado && asignado !== S.yo) toast(`Tarjeta asignada a ${nombre(asignado)}.`);
  pintar();
  requestAnimationFrame(() => { if (TL.componer === estado) enfocarComposer(estado); });
}

/* ---------------------------------------------------------------- arrastrar tarjetas (ratón y dedo) */
/* Con el ratón se levanta al moverla unos píxeles; en pantallas táctiles, al mantenerla pulsada. La tarjeta
   sigue al puntero desde donde se agarró, el hueco se abre donde caerá y, al soltar, aterriza en su sitio. */
function arrastreTarjetas(raiz, op) {
  if (!raiz) return;
  raiz.addEventListener('pointerdown', (e) => punteroAbajo(e, raiz, op));
  raiz.addEventListener('touchmove', (e) => { if (ARR.estado && ARR.estado.activo && e.cancelable) e.preventDefault(); }, { passive: false });
  raiz.addEventListener('contextmenu', (e) => { if ((ARR.pend && ARR.pend.tactil) || ARR.estado) e.preventDefault(); });
}
function punteroAbajo(e, raiz, op) {
  /* Si un gesto anterior quedó a medias (el botón se soltó fuera de la ventana), se descarta. */
  if (ARR.pend && !ARR.estado) { clearTimeout(ARR.pend.timer); ARR.pend = null; soltarEscuchas(); }
  if (!S.puedeEscribir || ARR.estado || !e.isPrimary || (e.pointerType === 'mouse' && e.button !== 0)) return;
  const card = e.target.closest(op.card);
  if (!card || !raiz.contains(card) || e.target.closest('input, select, textarea')) return;
  const st = { card, op, raiz, id: op.id(card), x0: e.clientX, y0: e.clientY, x: e.clientX, y: e.clientY, pid: e.pointerId, tactil: e.pointerType !== 'mouse', activo: false, timer: 0, lista: null };
  ARR.pend = st;
  if (st.tactil) st.timer = setTimeout(() => { if (ARR.pend === st) empezarArrastre(st); }, 380);
  document.addEventListener('pointermove', punteroMueve, true);
  document.addEventListener('pointerup', punteroArriba, true);
  document.addEventListener('pointercancel', punteroCancela, true);
}
function soltarEscuchas() {
  document.removeEventListener('pointermove', punteroMueve, true);
  document.removeEventListener('pointerup', punteroArriba, true);
  document.removeEventListener('pointercancel', punteroCancela, true);
}
function arrastreVivo() { const st = ARR.estado; return st && st.activo && !st.aterrizando ? st : null; }
function punteroMueve(e) {
  const st = arrastreVivo() || ARR.pend;
  if (!st || e.pointerId !== st.pid) return;
  st.x = e.clientX; st.y = e.clientY;
  if (!st.activo) {
    const d = Math.hypot(st.x - st.x0, st.y - st.y0);
    if (st.tactil) { if (d > 10) { clearTimeout(st.timer); ARR.pend = null; soltarEscuchas(); } return; }
    if (d < 5) return;
    empezarArrastre(st);
    if (!st.activo) return;
  }
  e.preventDefault();
  moverFantasma(st);
  ubicarHueco(st);
}
function empezarArrastre(st) {
  clearTimeout(st.timer);
  ARR.pend = null;
  if (!st.card.isConnected) { soltarEscuchas(); return; }
  ARR.estado = st; st.activo = true;
  const r = st.card.getBoundingClientRect();
  st.gx = st.x0 - r.left; st.gy = st.y0 - r.top;
  st.origen = { padre: st.card.parentNode, sig: st.card.nextSibling };
  const f = st.card.cloneNode(true);
  ['data-k', 'tabindex', 'role', 'id', 'data-tl-card', 'data-ta-abrir'].forEach(a => f.removeAttribute(a));
  f.querySelectorAll('[data-k], [id], [data-abrir]').forEach(x => { x.removeAttribute('data-k'); x.removeAttribute('id'); x.removeAttribute('data-abrir'); });
  f.classList.add('arr-fantasma'); f.setAttribute('aria-hidden', 'true');
  f.style.width = r.width + 'px'; f.style.height = r.height + 'px';
  document.body.appendChild(f);
  st.fantasma = f;
  st.card.classList.add('arr-hueco');
  document.body.classList.add('arrastrando');
  moverFantasma(st);
  if (st.tactil && navigator.vibrate) { try { navigator.vibrate(8); } catch (e) { /* sin vibración */ } }
  st.raf = requestAnimationFrame(() => autoDesplazar(st));
}
function moverFantasma(st) { st.fantasma.style.transform = `translate3d(${(st.x - st.gx).toFixed(1)}px, ${(st.y - st.gy).toFixed(1)}px, 0)`; }
function listaBajo(st) {
  const el = document.elementFromPoint(st.x, st.y);
  if (!el || !st.raiz.contains(el)) return null;
  const l = el.closest(st.op.lista); if (l) return l;
  const c = el.closest(st.op.col); return c ? c.querySelector(st.op.lista) : null;
}
function ubicarHueco(st) {
  const lista = listaBajo(st) || st.lista || st.card.parentNode; if (!lista) return;
  const sel = st.op.card, cards = [...lista.querySelectorAll(sel)].filter(c => c !== st.card);
  let antesDe = null;
  for (const c of cards) { const r = c.getBoundingClientRect(); if (st.y < r.top + r.height / 2) { antesDe = c; break; } }
  if (st.lista !== lista) { if (st.lista) st.lista.classList.remove('arr-sobre'); lista.classList.add('arr-sobre'); st.lista = lista; }
  let sig = st.card.nextSibling; while (sig && !(sig.nodeType === 1 && sig.matches(sel))) sig = sig.nextSibling;
  if (st.card.parentNode === lista && sig === antesDe) return;
  const mover = [...new Set([...cards, ...st.card.parentNode.querySelectorAll(sel)])].filter(c => c !== st.card);
  const antes = new Map(mover.map(c => [c, c.getBoundingClientRect().top]));
  let ref = antesDe;
  if (!ref) { const ult = cards[cards.length - 1]; ref = ult ? ult.nextSibling : lista.firstChild; }
  lista.insertBefore(st.card, ref);
  if (reducido()) return;
  for (const c of mover) {
    const dy = antes.get(c) - c.getBoundingClientRect().top;
    if (Math.abs(dy) > 1) { try { c.animate([{ transform: `translateY(${dy}px)` }, { transform: 'none' }], { duration: 220, easing: 'cubic-bezier(.2, .9, .3, 1)' }); } catch (e) { /* sin animación */ } }
  }
}
/* Cerca de los bordes, el tablero (y la columna) se desplaza solo. */
function autoDesplazar(st) {
  if (arrastreVivo() !== st) return;
  let movio = false;
  const paso = (fuera, div) => Math.min(22, Math.ceil(fuera / div));
  const sc = st.op.scroll && st.op.scroll();
  if (sc && sc.scrollWidth > sc.clientWidth + 2) {
    const r = sc.getBoundingClientRect(), m = 64;
    const dx = st.x < r.left + m ? -paso(r.left + m - st.x, 4) : st.x > r.right - m ? paso(st.x - r.right + m, 4) : 0;
    if (dx) { const a = sc.scrollLeft; sc.scrollLeft += dx; movio = movio || sc.scrollLeft !== a; }
  }
  const l = st.lista;
  if (l && l.scrollHeight > l.clientHeight + 2) {
    const r = l.getBoundingClientRect(), m = 44;
    const dy = st.y < r.top + m ? -paso(r.top + m - st.y, 4) : st.y > r.bottom - m ? paso(st.y - r.bottom + m, 4) : 0;
    if (dy) { const a = l.scrollTop; l.scrollTop += dy; movio = movio || l.scrollTop !== a; }
  }
  if (st.op.pagina) {
    const m = 56, dy = st.y < m ? -paso(m - st.y, 3) : st.y > innerHeight - m ? paso(st.y - innerHeight + m, 3) : 0;
    if (dy) { const a = scrollY; scrollBy(0, dy); movio = movio || scrollY !== a; }
  }
  if (movio) ubicarHueco(st);
  st.raf = requestAnimationFrame(() => autoDesplazar(st));
}
function punteroArriba(e) {
  const st = arrastreVivo() || ARR.pend;
  if (!st || e.pointerId !== st.pid) return;
  soltarEscuchas();
  if (!st.activo) { clearTimeout(st.timer); ARR.pend = null; return; }
  e.preventDefault();
  TL.finArrastre = Date.now();
  st.x = e.clientX; st.y = e.clientY;
  ubicarHueco(st);
  terminarArrastre(st, true);
}
function punteroCancela(e) {
  const st = arrastreVivo() || ARR.pend;
  if (!st || e.pointerId !== st.pid) return;
  if (!st.activo) { soltarEscuchas(); clearTimeout(st.timer); ARR.pend = null; return; }
  cancelarArrastre();
}
function cancelarArrastre() {
  const st = arrastreVivo(); if (!st) return false;
  soltarEscuchas();
  const o = st.origen;
  if (o.padre.isConnected && (st.card.parentNode !== o.padre || st.card.nextSibling !== o.sig)) o.padre.insertBefore(st.card, o.sig && o.sig.parentNode === o.padre ? o.sig : null);
  TL.finArrastre = Date.now();
  terminarArrastre(st, false);
  return true;
}
function terminarArrastre(st, soltar) {
  st.aterrizando = true;
  cancelAnimationFrame(st.raf);
  if (st.lista) st.lista.classList.remove('arr-sobre');
  const lista = st.card.parentNode, sel = st.op.card;
  const estado = lista && lista.isConnected ? st.op.estadoDe(lista) : null;
  const ids = estado ? [...lista.querySelectorAll(sel)].map(st.op.id) : [];
  const movido = soltar && !!estado && (lista !== st.origen.padre || st.card.nextSibling !== st.origen.sig);
  let hecho = false;
  const fin = () => {
    if (hecho) return; hecho = true;
    st.fantasma.remove(); st.card.classList.remove('arr-hueco');
    document.body.classList.remove('arrastrando');
    if (ARR.estado === st) ARR.estado = null;
    TL.finArrastre = Date.now();
    if (movido) st.op.soltar(st.id, estado, ids); else pintar();
  };
  const r = st.card.isConnected ? st.card.getBoundingClientRect() : null;
  if (reducido() || !r || !r.width) { fin(); return; }
  try {
    const a = st.fantasma.animate([{ transform: st.fantasma.style.transform, rotate: '3deg', scale: '1.03' }, { transform: `translate3d(${r.left.toFixed(1)}px, ${r.top.toFixed(1)}px, 0)`, rotate: '0deg', scale: '1' }], { duration: 210, easing: 'cubic-bezier(.2, .9, .3, 1)', fill: 'forwards' });
    a.onfinish = fin;
  } catch (e) { fin(); return; }
  setTimeout(fin, 500);
}
/* Dónde queda la tarjeta: entre sus dos vecinas (o al principio o al final de la columna). */
async function soltarEnTablero(id, estado, ids) {
  const i = ids.indexOf(id), por = (x) => S.tareas.find(t => t.id === x);
  const a = i > 0 ? por(ids[i - 1]) : null, d = i >= 0 && i < ids.length - 1 ? por(ids[i + 1]) : null;
  const oa = a ? valorOrden(a) : null, od = d ? valorOrden(d) : null;
  const orden = oa != null && od != null ? (od - oa > 1e-6 ? (oa + od) / 2 : null) : oa != null ? oa + 1024 : od != null ? od - 1024 : Date.now();
  if (orden != null) { await TAREAS.actualizar(id, { estado, orden }); return; }
  /* Ya no cabe nada entre las dos: se vuelve a numerar la columna. */
  const base = Date.now();
  for (let j = 0; j < ids.length; j++) await TAREAS.actualizar(ids[j], ids[j] === id ? { estado, orden: base + j * 1024 } : { orden: base + j * 1024 });
}
/* Con el ratón, arrastrar el fondo del tablero lo desplaza de lado (como en Trello). */
function desplazarConRaton(sc) {
  let x0 = 0, s0 = 0, id = null;
  sc.addEventListener('pointerdown', (e) => {
    if (e.pointerType !== 'mouse' || e.button !== 0 || ARR.estado || e.target.closest('.tl-col, button, a, input, select, textarea')) return;
    id = e.pointerId; x0 = e.clientX; s0 = sc.scrollLeft;
    try { sc.setPointerCapture(id); } catch (er) { /* sin captura */ }
    sc.classList.add('arrastrando-fondo');
  });
  sc.addEventListener('pointermove', (e) => { if (id !== null && e.pointerId === id) sc.scrollLeft = s0 - (e.clientX - x0); });
  const fin = (e) => { if (id !== null && e.pointerId === id) { id = null; sc.classList.remove('arrastrando-fondo'); } };
  sc.addEventListener('pointerup', fin);
  sc.addEventListener('pointercancel', fin);
}

/* ---------------------------------------------------------------- eventos */
function tableroClick(e, t) {
  if (Date.now() - TL.finArrastre < 450 && t.closest('.tl-card, .ta-card')) { e.preventDefault(); return true; }
  const m = t.closest('[data-modo-v]');
  if (m) { cambiarModoStage(m.dataset.modoV); return true; }
  const q = t.closest('[data-tl-quien]');
  if (q) { TL.quien = TL.quien === q.dataset.tlQuien ? null : q.dataset.tlQuien; pintarTableroProyecto(); return true; }
  const an = t.closest('[data-tl-anadir]');
  if (an) { abrirComposer(an.dataset.tlAnadir); return true; }
  if (t.closest('[data-tl-cerrar]')) { cerrarComposer(); return true; }
  const c = t.closest('[data-tl-card]');
  if (c) { abrirTarea(c.dataset.tlCard); return true; }
  if (TL.componer && !t.closest('.tl-comp')) { const ta = $('#tlCols .tl-comp textarea'); if (!ta || !ta.value.trim()) cerrarComposer(); }
  return false;
}
function tableroEscape() { return cerrarComposer(); }
function tableroEnlazar() {
  const vt = $('#vTablero');
  vt.addEventListener('submit', (e) => { const f = e.target.closest('[data-tl-form]'); if (!f) return; e.preventDefault(); enviarComposer(f); });
  vt.addEventListener('keydown', (e) => {
    const ta = e.target.closest && e.target.closest('[data-tl-texto]');
    if (ta && e.key === 'Enter' && !e.shiftKey && !e.isComposing) { e.preventDefault(); enviarComposer(ta.form); }
  });
  vt.addEventListener('change', (e) => { if (e.target.matches('[data-tl-asig]')) TL.compAsig = e.target.value; });
  $('#tlFuncion').addEventListener('change', (e) => { const v = e.target.value; TL.funcion = v === '__todas' ? null : v; pintarTableroProyecto(); });
  arrastreTarjetas(vt, { card: '.tl-card', col: '.tl-col', lista: '[data-tl-lista]', id: (c) => c.dataset.tlCard, estadoDe: (l) => l.dataset.tlLista, scroll: () => vt, soltar: soltarEnTablero });
  arrastreTarjetas($('#vistaProyectos'), { global: true, card: '.ta-card', col: '.ta-col', lista: '[data-ta-soltar]', id: (c) => c.dataset.taAbrir, estadoDe: (l) => l.dataset.taSoltar, scroll: () => $('#vistaProyectos .board-scroll'), pagina: true, soltar: (id, estado) => TAREAS.actualizar(id, { estado }) });
  desplazarConRaton(vt);
  window.addEventListener('blur', () => { cancelarArrastre(); });
}

/* =====================================================================
   Importar tareas: un listado de funciones y tareas (el que armó un
   asistente de IA, un documento o una hoja de cálculo) se pega o se sube,
   se revisa y se crean las tareas en un proyecto nuevo o en uno existente.
   Entiende Markdown (títulos = funciones, viñetas = tareas), tablas, CSV,
   Excel (.xlsx), Word (.docx) y JSON. En cada tarea reconoce @persona,
   fechas (20/12, 20 de diciembre, 2026-12-20), !alta / !media / !baja
   y [x] para las que ya están hechas.
   ===================================================================== */
Object.assign(ICONOS, {
  importar: '<path d="M11 6.5h9M11 12h9M11 17.5h9"/><path d="M3 12h5.5M6 9.2 8.8 12 6 14.8"/>',
});
/* Cómo se nombra al asistente en los textos de ayuda. */
const IA = { de: 'de tu asistente de IA' };
const IMP_MAX = 500;
const IMT = { fuente: null, archivo: '', res: null, excl: new Set(), sub: '', ocupado: false, temporizador: 0, tNuevo: 0, nombreTocado: false, pidCreado: null };
const MESES_IMP = {
  ene: 1, enero: 1, jan: 1, january: 1, feb: 2, febrero: 2, february: 2, mar: 3, marzo: 3, march: 3, abr: 4, abril: 4, apr: 4, april: 4,
  may: 5, mayo: 5, jun: 6, junio: 6, june: 6, jul: 7, julio: 7, july: 7, ago: 8, agosto: 8, aug: 8, august: 8,
  sep: 9, sept: 9, septiembre: 9, setiembre: 9, september: 9, oct: 10, octubre: 10, october: 10,
  nov: 11, noviembre: 11, november: 11, dic: 12, diciembre: 12, dec: 12, december: 12,
};
const MESES_LARGOS = new Set(['enero', 'febrero', 'marzo', 'abril', 'mayo', 'junio', 'julio', 'agosto', 'septiembre', 'setiembre', 'octubre', 'noviembre', 'diciembre', 'january', 'february', 'march', 'april', 'june', 'july', 'august', 'september', 'october', 'november', 'december']);
/* Colores de las etiquetas de función. El nombre siempre va escrito: el color solo ayuda a reconocerla. */
const COLORES_FUNCION = ['#2F6FDB', '#0F8A8A', '#7A5AD6', '#C2418A', '#C9661A', '#5E8A12', '#1A86B8', '#9A6B3C'];
const CACHE_FX = { ref: null, n: -1, mapas: new Map() };

function normImp(s) { return String(s == null ? '' : s).normalize('NFD').replace(/[\u0300-\u036f]/g, '').toLowerCase().replace(/\s+/g, ' ').trim(); }

/* ---------------------------------------------------------------- funciones de un proyecto */
/* Cada función conserva su color: se reparten en el orden en que se crearon en el proyecto. */
function mapaFunciones(pid) {
  if (CACHE_FX.ref !== S.tareas || CACHE_FX.n !== S.tareas.length) { CACHE_FX.ref = S.tareas; CACHE_FX.n = S.tareas.length; CACHE_FX.mapas = new Map(); }
  let m = CACHE_FX.mapas.get(pid);
  if (!m) {
    m = new Map();
    const l = tareasDe(pid).filter(t => t.funcion).sort((a, b) => (Number(a.creado) || 0) - (Number(b.creado) || 0) || valorOrden(a) - valorOrden(b));
    for (const t of l) { const k = normImp(t.funcion); if (k && !m.has(k)) m.set(k, { nombre: String(t.funcion).trim(), color: COLORES_FUNCION[m.size % COLORES_FUNCION.length] }); }
    CACHE_FX.mapas.set(pid, m);
  }
  return m;
}
function olvidarFunciones() { CACHE_FX.ref = null; }
function funcionesDe(pid) { return [...mapaFunciones(pid).values()].map(x => x.nombre); }
function colorFuncion(f, pid) {
  const x = pid ? mapaFunciones(pid).get(normImp(f)) : null;
  if (x) return x.color;
  let h = 0; for (const ch of normImp(f)) h = (h * 31 + ch.charCodeAt(0)) >>> 0;
  return COLORES_FUNCION[h % COLORES_FUNCION.length];
}
function etiquetaFuncion(f, pid, cls = 'fx', color) {
  if (!f) return '';
  return `<span class="${cls}" style="--fx:${color || colorFuncion(f, pid)}" title="Función: ${esc(f)}">${esc(f)}</span>`;
}

/* ---------------------------------------------------------------- personas, fechas, prioridad y estado */
function distanciaImp(a, b) {
  if (Math.abs(a.length - b.length) > 2) return 9;
  let prev = Array.from({ length: b.length + 1 }, (x, i) => i);
  for (let i = 1; i <= a.length; i++) {
    const cur = [i];
    for (let j = 1; j <= b.length; j++) cur[j] = Math.min(prev[j] + 1, cur[j - 1] + 1, prev[j - 1] + (a[i - 1] === b[j - 1] ? 0 : 1));
    prev = cur;
  }
  return prev[b.length];
}
/* Alguien del equipo a partir de cómo lo escribieron: id, nombre, primer nombre, el comienzo («Nico») o con una letra cambiada («Jhonatan»). */
function miembroImp(txt) {
  const n = normImp(txt).replace(/^@/, '').replace(/[^a-z0-9 ]+/g, ' ').replace(/\s+/g, ' ').trim();
  if (!n) return null;
  const lista = MIEMBROS.map(m => { const nm = normImp(m.nombre).replace(/[^a-z0-9 ]+/g, ' ').trim(); return { id: m.id, nm, pri: nm.split(' ')[0] }; });
  for (const m of lista) if (n === m.id || n === m.nm || n === m.pri) return m.id;
  const pri = n.split(' ')[0];
  for (const m of lista) if (pri === m.pri || pri === m.id) return m.id;
  if (pri.length >= 3) { const c = lista.filter(m => m.pri.startsWith(pri) || m.id.startsWith(pri)); if (c.length === 1) return c[0].id; }
  if (pri.length >= 4) {
    const tope = pri.length >= 7 ? 2 : 1;
    const c = lista.filter(m => distanciaImp(pri, m.pri) <= tope || distanciaImp(pri, m.id) <= tope);
    if (c.length === 1) return c[0].id;
  }
  return null;
}
function isoImp(y, m, d) {
  if (!(y >= 2000 && y <= 2100 && m >= 1 && m <= 12 && d >= 1 && d <= 31)) return null;
  const f = new Date(y, m - 1, d);
  if (f.getMonth() !== m - 1) return null;
  return `${y}-${String(m).padStart(2, '0')}-${String(d).padStart(2, '0')}`;
}
/* Sin año: el de este año, o el del próximo si esa fecha ya pasó hace más de dos meses. */
function anioImp(m, d) {
  const y = new Date().getFullYear(), iso = isoImp(y, m, d);
  if (!iso) return null;
  return diasHasta(iso) < -60 ? isoImp(y + 1, m, d) : iso;
}
const RX_FECHAS = [
  [/(?<![\d/])(20\d\d)-(\d{1,2})-(\d{1,2})(?![\d/])/g, (m) => isoImp(+m[1], +m[2], +m[3])],
  [/(?<![\d/.,-])(\d{1,2})\/(\d{1,2})(?:\/(\d{4}|\d{2}))?(?![\d/])/g, (m) => m[3] ? isoImp(m[3].length === 2 ? 2000 + +m[3] : +m[3], +m[2], +m[1]) : /^\s+(?:de|del)\s/i.test(m.input.slice(m.index + m[0].length)) ? null : anioImp(+m[2], +m[1])],
  [/(?<![\d.,-])(\d{1,2})[.-](\d{1,2})[.-](20\d\d)(?![\d.-])/g, (m) => isoImp(+m[3], +m[2], +m[1])],
  [/(?<![\p{L}\d])(\d{1,2})\s+(?:de\s+)?(\p{L}{3,10})\.?(?:\s+(?:de\s+|del\s+)?(20\d\d))?(?![\p{L}\d])/giu, (m) => { const mes = MESES_IMP[normImp(m[2])]; return mes ? (m[3] ? isoImp(+m[3], mes, +m[1]) : anioImp(mes, +m[1])) : null; }],
  [/(?<![\p{L}\d])(\p{L}{4,10})\s+(\d{1,2})(?:,?\s+(20\d\d))?(?![\p{L}\d/])/giu, (m) => { const k = normImp(m[1]); return MESES_LARGOS.has(k) ? (m[3] ? isoImp(+m[3], MESES_IMP[k], +m[2]) : anioImp(MESES_IMP[k], +m[2])) : null; }],
];
/* Quita del texto lo que ya se reconoció (y las palabras que lo anunciaban, como «Fecha:» o «vence el»). */
function quitarTrozo(txt, i, largo, antesRx) {
  let antes = txt.slice(0, i), despues = txt.slice(i + largo);
  if (antesRx) antes = antes.replace(antesRx, '');
  if (/[([]\s*$/.test(antes) && /^\s*[)\]]/.test(despues)) { antes = antes.replace(/[([]\s*$/, ''); despues = despues.replace(/^\s*[)\]]/, ''); }
  return (antes.replace(/[\s,;:·|–—-]+$/, '') + ' ' + despues.replace(/^[\s,;:·|–—-]+/, '')).trim();
}
const RX_ANTES_FECHA = /(?:\b(?:fecha(?:\s+l[ií]mite)?|l[ií]mite|vence(?:\s+el)?|vencimiento|entrega(?:\s+el)?|entregar\s+el|para\s+el|hasta\s+el|antes\s+del?|el\s+d[ií]a|el|deadline|due(?:\s+date)?)\s*:?\s*)$/i;
function sacarFecha(txt) {
  for (const [rx, f] of RX_FECHAS) {
    rx.lastIndex = 0;
    let m;
    while ((m = rx.exec(txt))) {
      const iso = f(m);
      if (iso) { rx.lastIndex = 0; return { vence: iso, resto: quitarTrozo(txt, m.index, m[0].length, RX_ANTES_FECHA) }; }
      rx.lastIndex = m.index + 1;
    }
  }
  return { vence: null, resto: txt };
}
const PRIO_PALABRA = { alta: 'alta', urgente: 'alta', high: 'alta', critica: 'alta', media: 'media', normal: 'media', medium: 'media', baja: 'baja', low: 'baja' };
function sacarPrioridad(txt) {
  const reglas = [
    /(?:^|\s)!(alta|media|baja|urgente)(?![\p{L}])/iu,
    /[([]\s*(?:prioridad\s*:?\s*)?(alta|media|baja|urgente|cr[ií]tica)\s*[)\]]/i,
    /\b(?:prioridad|prio|priority)\s*:?\s*(alta|media|baja|urgente|cr[ií]tica|high|medium|low|normal)\b/i,
  ];
  for (const rx of reglas) {
    const m = rx.exec(txt);
    if (m) return { prioridad: PRIO_PALABRA[normImp(m[1])] || 'media', resto: quitarTrozo(txt, m.index, m[0].length) };
  }
  let m = /(^|[\s([])P([123])(?=[\s)\]]|$)/.exec(txt);
  if (m) return { prioridad: { 1: 'alta', 2: 'media', 3: 'baja' }[m[2]], resto: quitarTrozo(txt, m.index + m[1].length, m[0].length - m[1].length) };
  m = /🔴|🟥|🟠|🟧|🟡|🟨|🟢|🟩/u.exec(txt);
  if (m) return { prioridad: /🔴|🟥/u.test(m[0]) ? 'alta' : /🟢|🟩/u.test(m[0]) ? 'baja' : 'media', resto: quitarTrozo(txt, m.index, m[0].length) };
  /* «urgente» suelto marca la prioridad pero se queda en el título. */
  if (/\burgente\b/i.test(txt)) return { prioridad: 'alta', resto: txt };
  return { prioridad: null, resto: txt };
}
const ESTADO_PALABRA = [
  [/^(?:hech[oa]s?|list[oa]s?|completad[oa]s?|terminad[oa]s?|done|ok|s[ií]|x|✓|✔|✅|100\s*%)$/i, 'hecha'],
  [/^(?:en\s+curso|en\s+progreso|en\s+proceso|haciendo|doing|in\s+progress|iniciad[oa]|[1-9]\d?\s*%)$/i, 'curso'],
  [/^(?:en\s+revisi[oó]n|revisi[oó]n|review|por\s+revisar|para\s+revisar|qa)$/i, 'revision'],
  [/^(?:pendiente|por\s+hacer|to\s*do|no|0\s*%|sin\s+empezar|por\s+iniciar)$/i, 'pendiente'],
];
function estadoDePalabra(v) {
  const s = String(v == null ? '' : v).trim();
  for (const [rx, e] of ESTADO_PALABRA) if (rx.test(s)) return e;
  return null;
}
/* Una celda de tabla (o un valor de JSON) con la prioridad o el estado, aunque traiga emojis. */
function prioridadDeCelda(v) {
  const s = String(v == null ? '' : v), n = normImp(s).replace(/[^a-z0-9 ]+/g, ' ').trim();
  const m = /\b(alta|urgente|critica|high|media|normal|medium|baja|low)\b/.exec(n);
  if (m) return PRIO_PALABRA[m[1]];
  if (/🔴|🟥/u.test(s)) return 'alta';
  if (/🟢|🟩/u.test(s)) return 'baja';
  if (/🟡|🟨|🟠|🟧/u.test(s)) return 'media';
  const d = /^p?([123])$/.exec(n.replace(/\s+/g, ''));
  return d ? { 1: 'alta', 2: 'media', 3: 'baja' }[d[1]] : null;
}
function estadoDeCelda(v) {
  if (v === true) return 'hecha';
  const s = String(v == null ? '' : v).trim(), sin = s.replace(/[\p{Extended_Pictographic}\u2600-\u27BF\uFE0F\u200D]/gu, '').trim();
  const e = sin ? estadoDePalabra(sin) : null;
  if (e) return e;
  if (/✅|✔|☑|✓/u.test(s)) return 'hecha';
  if (/🔄|🚧|⏩|▶/u.test(s)) return 'curso';
  if (/👀|🔍|🧐/u.test(s)) return 'revision';
  if (/⏳|🕐|⬜|☐|❌|⭕/u.test(s)) return 'pendiente';
  return null;
}
function sacarEstado(txt) {
  let m = /^\s*(?:\[([ xX✓✔])\]|([☐⬜])|([☑✅✔✓]))\s*/u.exec(txt);
  if (m) return { estado: m[2] || m[1] === ' ' ? 'pendiente' : 'hecha', resto: txt.slice(m[0].length) };
  m = /^~~(.+)~~$/.exec(txt.trim());
  if (m) return { estado: 'hecha', resto: m[1] };
  m = /[([]\s*(hech[oa]|list[oa]|completad[oa]|terminad[oa]|done|en\s+curso|en\s+progreso|en\s+proceso|haciendo|in\s+progress|en\s+revisi[oó]n|por\s+revisar|pendiente|por\s+hacer)\s*[)\]]/i.exec(txt);
  if (m) return { estado: estadoDePalabra(m[1]), resto: quitarTrozo(txt, m.index, m[0].length) };
  m = /\bestado\s*:\s*([\p{L} ]{2,20}?)(?=[,;.)]|$)/iu.exec(txt);
  if (m && estadoDePalabra(m[1])) return { estado: estadoDePalabra(m[1]), resto: quitarTrozo(txt, m.index, m[0].length) };
  return { estado: null, resto: txt };
}
/* @persona (todas las menciones salen del título), «Responsable: …», «(Oscar)» o «— Oscar» al final. */
function capitalImp(s) { s = String(s || '').trim(); return s ? s[0].toLocaleUpperCase('es') + s.slice(1) : s; }
function sacarResponsable(txt) {
  let asignado = null, s = txt;
  const otros = [];
  const rx = /(^|[\s(,;])@([\p{L}\d._-]+)/gu;
  const menciones = [...s.matchAll(rx)];
  if (menciones.length) {
    for (const m of menciones) {
      const nm = m[2].replace(/[._-]+$/, ''), id = miembroImp(nm);
      if (id && !asignado) asignado = id; else otros.push(id ? nombre(id) : capitalImp(nm));
    }
    s = s.replace(rx, '$1').replace(/\(\s*\)|\[\s*\]/g, '').replace(/\s+/g, ' ').trim().replace(/[\s,;:·|–—-]+$/, '');
    return { asignado, otro: asignado ? '' : otros.shift() || '', tambien: otros, resto: s };
  }
  const m = /\b(?:responsables?|asignad[oa]s?(?:\s+a)?|encargad[oa]s?|owner|assignee|qui[eé]n)\s*:?\s*([\p{L}][\p{L} ]*?)(?=\s*(?:[,;.)\]|]|$))/iu.exec(s);
  if (m) {
    const partes = m[1].split(/\s+(?:y|e|and)\s+|\s*[&/]\s*/i).map(x => x.trim()).filter(Boolean);
    for (const p of partes) { const id = miembroImp(p) || miembroImp(p.split(' ')[0]); if (id && !asignado) asignado = id; else otros.push(id ? nombre(id) : capitalImp(p)); }
    return { asignado, otro: asignado ? '' : otros.shift() || '', tambien: otros, resto: quitarTrozo(s, m.index, m[0].length) };
  }
  for (const r of [/[([]\s*(\p{L}+)\s*[)\]]/gu, /\s[—–-]\s*(\p{L}+)\s*$/gu, /,\s*(\p{L}+)\s*$/gu]) {
    for (const x of s.matchAll(r)) {
      const id = miembroImp(x[1]);
      if (id) return { asignado: id, otro: '', tambien: [], resto: quitarTrozo(s, x.index, x[0].length) };
    }
  }
  return { asignado: null, otro: '', tambien: [], resto: s };
}
/* «**Registro**: formulario con correo…» → título «Registro» y el resto como detalle. «Tarea 3: …» → solo lo de después. */
function separarDetalle(txt) {
  let m = /^\*\*(.+?)\*\*\s*[:.—–-]?\s*(.*)$/.exec(txt) || /^__(.+?)__\s*[:.—–-]?\s*(.*)$/.exec(txt);
  if (m) return { titulo: m[1], detalle: m[2] };
  m = /^(?:tarea|task|paso|step|[ií]tem|actividad)\s*#?\d*\s*[:.—–-]\s*(.+)$/i.exec(txt);
  if (m) return separarDetalle(m[1]);
  const i = txt.indexOf(': ');
  if (i > 1 && i <= 70) {
    const pal = txt.slice(0, i).trim().split(/\s+/).length, resto = txt.length - i - 2;
    if (pal <= 9 && ((pal >= 2 && resto > 24) || resto > 50)) return { titulo: txt.slice(0, i), detalle: txt.slice(i + 2) };
  }
  m = /\s[—–]\s/.exec(txt);
  if (m && m.index > 1 && m.index <= 80 && txt.length - m.index > 12) return { titulo: txt.slice(0, m.index), detalle: txt.slice(m.index + m[0].length) };
  return { titulo: txt, detalle: '' };
}
/* Quita el formato de Markdown y deja los enlaces al final del detalle. */
function limpiarImp(txt, enlaces) {
  let s = String(txt || '');
  s = s.replace(/!\[[^\]]*\]\([^)]*\)/g, '');
  s = s.replace(/\[([^\]]+)\]\((https?:\/\/[^)\s]+)\)/g, (x, t, u) => { if (enlaces) enlaces.push(u); return t; });
  s = s.replace(/\*\*(.+?)\*\*|__(.+?)__/g, (x, a, b) => a || b).replace(/(^|[\s(])[*_]([^*_\s][^*_]*?)[*_](?=[\s).,;:!?]|$)/g, '$1$2').replace(/`([^`]*)`/g, '$1').replace(/~~(.+?)~~/g, '$1');
  s = s.replace(/^[\s\p{Extended_Pictographic}\u2600-\u27BF\uFE0F\u200D#>]+/u, '');
  return s.replace(/\s+/g, ' ').replace(/[\s:;,·|–—-]+$/, '').trim();
}
/* Una tarea a partir de una línea: estado, fecha, prioridad, responsable y detalle. */
function itemDeLinea(linea, funcion) {
  const enlaces = [];
  const r = sacarEstado(String(linea || '').trim());
  let estado = r.estado, s = r.resto;
  const f = sacarFecha(s); s = f.resto;
  const p = sacarPrioridad(s); s = p.resto;
  const e2 = sacarEstado(s); if (e2.estado && !estado) { estado = e2.estado; s = e2.resto; }
  const q = sacarResponsable(s); s = q.resto;
  const d = separarDetalle(s.trim());
  let titulo = limpiarImp(d.titulo, enlaces), detalle = limpiarImp(d.detalle, enlaces);
  if (!titulo && detalle) { titulo = detalle; detalle = ''; }
  if (titulo.length > 160) { const corte = titulo.lastIndexOf(' ', 150); detalle = [titulo, detalle].filter(Boolean).join(' — '); titulo = titulo.slice(0, corte > 60 ? corte : 150) + '…'; }
  const notas = [];
  if (q.otro) notas.push('Responsable propuesto: ' + q.otro);
  if (q.tambien && q.tambien.length) notas.push('También: ' + q.tambien.join(', '));
  detalle = [detalle, ...notas, ...enlaces].filter(Boolean).join('\n');
  return { titulo, funcion: funcion || '', asignado: q.asignado, otro: q.otro, vence: f.vence, prioridad: p.prioridad, estado, detalle };
}

/* ---------------------------------------------------------------- texto: líneas, títulos, viñetas y tablas */
const RX_VINETA = /^(?:[-*+•◦▪▫‣⁃●○■□·]|[–—](?=\s)|(\d{1,3}(?:\.\d{1,3})*)[.)]?(?=\s)|[a-zA-Z][.)](?=\s))\s+(.*)$/u;
const RX_CHECK = /^(?:\[[ xX]\]|[☐☑⬜✅✔✓])\s*\S/u;
function tokensImp(texto) {
  const lineas = String(texto || '').replace(/\r\n?/g, '\n').replace(/[\u200B\u200C\u200D\uFEFF]/g, '').split('\n');
  const out = [];
  let blanco = true;
  for (let i = 0; i < lineas.length; i++) {
    const crudo = lineas[i].replace(/\t/g, '    ').replace(/\u00A0/g, ' '), l = crudo.trim();
    if (!l || /^(?:```|~~~)/.test(l)) { blanco = true; continue; }
    if (/^(?:-{3,}|\*{3,}|_{3,}|={3,})$/.test(l)) { blanco = true; continue; }
    if (/^\|.*\|$/.test(l)) {
      const filas = [];
      while (i < lineas.length && /^\|.*\|$/.test(lineas[i].trim())) {
        const t = lineas[i].trim();
        if (!/^\|[\s:|-]+\|$/.test(t)) filas.push(t.slice(1, -1).split('|').map(c => c.trim()));
        i++;
      }
      i--;
      if (filas.length) out.push({ tipo: 'tabla', filas });
      blanco = true; continue;
    }
    const ind = crudo.length - crudo.trimStart().length;
    let m = /^(#{1,6})\s+(.*?)\s*#*$/.exec(l);
    if (m) { out.push({ tipo: 'h', nivel: m[1].length, texto: m[2], ind }); blanco = false; continue; }
    m = RX_VINETA.exec(l);
    if (m || RX_CHECK.test(l)) {
      const sub = m && m[1] ? m[1].split('.').filter(Boolean).length - 1 : 0;
      out.push({ tipo: 'li', ind: ind + sub * 4, texto: m ? m[2] : l, blancoAntes: blanco });
      blanco = false; continue;
    }
    out.push({ tipo: 'p', ind, texto: l, blancoAntes: blanco });
    blanco = false;
  }
  return out;
}
/* Una línea suelta (sin viñeta) que parece el nombre de una función. */
function esTituloSuelto(t, hayLista) {
  const s = t.trim();
  if (/^\*\*[^*]+\*\*:?$/.test(s) || /^__[^_]+__:?$/.test(s)) return true;
  if (s.length > 90) return false;
  if (/^(?:fase|etapa|sprint|m[oó]dulo|funci[oó]n|funcionalidad|[eé]pica|epic|bloque|secci[oó]n|semana|parte|pantalla)\b/i.test(s) && !/[.!?]$/.test(s)) return true;
  if (/:$/.test(s)) return s.split(/\s+/).length <= 8;
  return hayLista && s.length <= 60 && !/[.!?]$/.test(s) && s.split(/\s+/).length <= 8 && !/:\s/.test(s);
}
function tituloProyectoImp(t) { return limpiarImp(t).replace(/^(?:plan|proyecto|project|listado|lista|funciones|tareas|cronograma|roadmap|backlog)\b[^:]{0,40}:\s*(?=\S)/i, '').slice(0, 120); }
/* Secciones que suelen ser notas y no tareas: se muestran, pero sin marcar. */
function esSeccionNota(f) {
  const n = normImp(f);
  return !!n && (/^(?:notas?|observaciones|consideraciones|riesgos|supuestos|aclaraciones|glosario)\b/.test(n) || /^(?:resumen|recursos|referencias|comentarios|dudas|preguntas(?: abiertas)?)$/.test(n));
}
function nombreFuncion(t) { return limpiarImp(t).replace(/^(?:funci[oó]n|funcionalidad|m[oó]dulo)\s*\d*\s*[:·—–-]\s*/i, '').replace(/^\d+(?:\.\d+)*[.)]?\s+/, '').replace(/:$/, '').slice(0, 80).trim(); }

function parsearTexto(texto, modoSub) {
  const tk = tokensImp(texto);
  const res = { titulo: '', items: [], avisos: [], anidadas: false, conTitulos: false, modoAuto: 'detalle' };
  const hayLista = tk.some(t => t.tipo === 'li'), conH = tk.some((t, i) => t.tipo === 'h');
  /* Título del proyecto: «Proyecto: …», o el primer título si los demás títulos son de menor nivel. */
  let saltar = -1;
  const primerH = tk.findIndex(t => t.tipo === 'h'), primerLi = tk.findIndex(t => t.tipo === 'li' || t.tipo === 'tabla');
  if (primerH >= 0 && (primerLi < 0 || primerH < primerLi)) {
    const h = tk[primerH], otros = tk.filter((t, i) => t.tipo === 'h' && i !== primerH);
    if ((otros.length ? otros.every(t => t.nivel > h.nivel) : h.nivel === 1) && tk.length > primerH + 1) { res.titulo = tituloProyectoImp(h.texto); saltar = primerH; }
  }
  if (!res.titulo) {
    const ip = tk.findIndex(t => (t.tipo === 'p' || t.tipo === 'h') && /^\**(?:proyecto|project|nombre del proyecto)\**\s*:/i.test(t.texto));
    if (ip >= 0 && (primerLi < 0 || ip < primerLi)) { res.titulo = tituloProyectoImp(tk[ip].texto); saltar = ip; }
  }
  /* Bloques: cada título (o línea que lo parece) abre una función con sus viñetas. */
  const bloques = [];
  let bloque = { funcion: '', nodos: [] };
  const nuevoBloque = (f) => { bloques.push(bloque); bloque = { funcion: f, nodos: [] }; };
  let pila = [], ultimo = null;
  for (let k = 0; k < tk.length; k++) {
    if (k === saltar) continue;
    const t = tk[k];
    if (t.tipo === 'h') { nuevoBloque(nombreFuncion(t.texto)); res.conTitulos = true; pila = []; ultimo = null; continue; }
    if (t.tipo === 'tabla') { bloque.nodos.push({ tabla: t.filas }); pila = []; ultimo = null; continue; }
    if (t.tipo === 'li') {
      while (pila.length && pila[pila.length - 1].ind >= t.ind) pila.pop();
      const nodo = { texto: t.texto, hijos: [], ind: t.ind };
      if (pila.length) { pila[pila.length - 1].hijos.push(nodo); res.anidadas = true; } else bloque.nodos.push(nodo);
      pila.push(nodo); ultimo = nodo;
      continue;
    }
    /* Línea suelta: el nombre de una función, el detalle de la tarea de arriba o una tarea (si no hay viñetas). */
    if (!hayLista) {
      if (esTituloSuelto(t.texto, false)) { nuevoBloque(nombreFuncion(t.texto)); res.conTitulos = true; }
      else bloque.nodos.push({ texto: t.texto, hijos: [] });
      continue;
    }
    if (ultimo && (!t.blancoAntes || t.ind > ultimo.ind)) { ultimo.hijos.push({ texto: t.texto, hijos: [], parrafo: true }); continue; }
    if (esTituloSuelto(t.texto, true)) { nuevoBloque(nombreFuncion(t.texto)); res.conTitulos = true; pila = []; ultimo = null; }
  }
  bloques.push(bloque);
  const tops = bloques.flatMap(b => b.nodos.filter(n => !n.tabla)), conSub = tops.filter(n => n.hijos.some(h => !h.parrafo)).length;
  res.modoAuto = !conH && conSub && conSub >= tops.length / 2 ? 'tareas' : 'detalle';
  const modo = modoSub === 'tareas' || modoSub === 'detalle' ? modoSub : res.modoAuto;
  const detalleDe = (nodos, prof) => nodos.map(n => '  '.repeat(prof) + (n.parrafo ? '' : '• ') + limpiarImp(n.texto) + (n.hijos.length ? '\n' + detalleDe(n.hijos, prof + 1) : '')).join('\n');
  const tarea = (n, funcion) => {
    const it = itemDeLinea(n.texto, funcion);
    const extra = n.hijos.length ? detalleDe(n.hijos, 0) : '';
    if (extra) it.detalle = [it.detalle, extra].filter(Boolean).join('\n');
    return it;
  };
  for (const b of bloques) {
    for (const n of b.nodos) {
      if (n.tabla) { res.items.push(...parsearTabla(n.tabla, b.funcion).items); continue; }
      const conHijos = n.hijos.some(h => !h.parrafo);
      if (modo === 'tareas' && conHijos) {
        const f = nombreFuncion(n.texto);
        for (const h of n.hijos) if (!h.parrafo) res.items.push(tarea(h, f));
      } else res.items.push(tarea(n, b.funcion));
    }
  }
  return res;
}

/* ---------------------------------------------------------------- tablas (CSV, Excel, Markdown) */
const CAMPOS_IMP = [
  ['titulo', ['tarea', 'tareas', 'titulo', 'title', 'nombre de la tarea', 'actividad', 'actividades', 'task', 'item', 'entregable', 'historia', 'historia de usuario', 'user story', 'requerimiento', 'requisito', 'que hay que hacer']],
  ['funcion', ['funcion', 'funciones', 'funcionalidad', 'funcionalidades', 'modulo', 'modulos', 'seccion', 'epic', 'epica', 'feature', 'features', 'componente', 'categoria', 'area', 'fase', 'etapa', 'sprint', 'grupo', 'bloque', 'pantalla']],
  ['asignado', ['responsable', 'responsables', 'asignado', 'asignada', 'asignado a', 'encargado', 'encargada', 'quien', 'owner', 'assignee', 'persona', 'miembro']],
  ['vence', ['fecha', 'fecha limite', 'vence', 'vencimiento', 'entrega', 'fecha de entrega', 'deadline', 'due', 'due date', 'fin', 'fecha fin', 'fecha de fin', 'hasta', 'cuando']],
  ['prioridad', ['prioridad', 'priority', 'importancia', 'urgencia']],
  ['estado', ['estado', 'status', 'hecho', 'hecha', 'completado', 'completada', 'done', 'avance']],
  ['detalle', ['detalle', 'detalles', 'descripcion', 'description', 'notas', 'nota', 'comentarios', 'observaciones', 'criterios', 'criterios de aceptacion', 'alcance']],
];
function campoDeCabecera(h) {
  const n = normImp(h).replace(/[^a-z0-9 ]/g, ' ').replace(/\s+/g, ' ').trim();
  if (!n) return null;
  for (const [campo, claves] of CAMPOS_IMP) if (claves.some(k => n === k || n.startsWith(k + ' '))) return campo;
  return null;
}
function fechaDeCelda(v) {
  const s = String(v == null ? '' : v).trim();
  if (!s) return null;
  if (/^\d{5}(?:\.\d+)?$/.test(s) && +s > 30000 && +s < 80000) { const f = new Date(Date.UTC(1899, 11, 30) + Math.floor(+s) * 86400000); return isoImp(f.getUTCFullYear(), f.getUTCMonth() + 1, f.getUTCDate()); }
  return sacarFecha(s).vence;
}
function parsearTabla(filas, funcionBase) {
  const res = { titulo: '', items: [], avisos: [] };
  const limpias = (filas || []).map(f => (f || []).map(c => String(c == null ? '' : c).trim())).filter(f => f.some(Boolean));
  if (!limpias.length) return res;
  let cab = limpias[0].map(campoDeCabecera), datos = limpias.slice(1), conCabecera = true;
  if (!cab.some(Boolean)) { cab = limpias[0].map((x, i) => i === 0 ? 'titulo' : i === 1 ? 'detalle' : null); datos = limpias; conCabecera = false; }
  if (!cab.includes('titulo')) {
    const fi = cab.indexOf('funcion');
    if (fi >= 0 && cab.filter(c => c === 'funcion').length === 1 && !cab.some((c, i) => !c && i !== fi)) cab[fi] = 'titulo';
    else { const libre = cab.findIndex(c => !c); if (libre >= 0) cab[libre] = 'titulo'; else cab[0] = 'titulo'; }
  }
  /* Si hay dos columnas de un mismo tipo, la segunda va al detalle. */
  const vistos = new Set();
  cab = cab.map(c => { if (!c) return c; if (vistos.has(c)) return null; vistos.add(c); return c; });
  const nombres = limpias[0];
  for (const f of datos) {
    const val = (campo) => { const i = cab.indexOf(campo); return i >= 0 ? f[i] || '' : ''; };
    const fn = val('funcion') ? nombreFuncion(val('funcion')) : funcionBase || '';
    const it = itemDeLinea(val('titulo'), fn);
    if (!it.titulo) continue;
    const asig = val('asignado');
    if (asig) {
      const partes = asig.split(/\s*(?:,|\/|;|&|\s+y\s+|\s+e\s+)\s*/).filter(Boolean), ids = partes.map(miembroImp);
      const i0 = ids.findIndex(Boolean);
      if (i0 >= 0) { it.asignado = ids[i0]; const resto = partes.filter((p, i) => i !== i0); if (resto.length) it.detalle = [it.detalle, 'También: ' + resto.join(', ')].filter(Boolean).join('\n'); }
      else if (!it.asignado) { it.otro = asig; it.detalle = [it.detalle, 'Responsable propuesto: ' + asig].filter(Boolean).join('\n'); }
    }
    const fv = fechaDeCelda(val('vence')); if (fv) it.vence = fv;
    const pr = prioridadDeCelda(val('prioridad')); if (pr) it.prioridad = pr;
    const es = estadoDeCelda(val('estado')); if (es) it.estado = es;
    const extra = [val('detalle')];
    if (conCabecera) cab.forEach((c, i) => { const nc = limpiarImp(nombres[i]); if (!c && f[i] && nc && !/^(?:n[°º.o]?|nro\.?|num(?:ero)?\.?|n[uú]mero|id|#)$/i.test(nc)) extra.push(`${nc}: ${f[i]}`); });
    it.detalle = [it.detalle, ...extra.map(x => limpiarImp(x))].filter(Boolean).join('\n');
    res.items.push(it);
  }
  return res;
}

/* ---------------------------------------------------------------- JSON */
function parsearJson(v) {
  const res = { titulo: '', items: [], avisos: [] };
  const clave = (o, nombres) => { for (const [k, x] of Object.entries(o)) if (nombres.includes(normImp(k).replace(/[^a-z]/g, ''))) return x; return undefined; };
  const K = {
    titulo: ['titulo', 'title', 'tarea', 'task', 'nombre', 'name', 'actividad'],
    proyecto: ['proyecto', 'project', 'nombredelproyecto', 'nombreproyecto'],
    funcion: ['funcion', 'funcionalidad', 'modulo', 'feature', 'epic', 'epica', 'fase', 'grupo', 'categoria', 'seccion'],
    asignado: ['responsable', 'asignado', 'asignadoa', 'encargado', 'owner', 'assignee', 'quien'],
    vence: ['fecha', 'fechalimite', 'vence', 'vencimiento', 'entrega', 'deadline', 'due', 'duedate'],
    prioridad: ['prioridad', 'priority'],
    estado: ['estado', 'status', 'hecho', 'hecha', 'done', 'completado', 'completada'],
    detalle: ['detalle', 'descripcion', 'description', 'notas', 'notes', 'criterios'],
    hijos: ['tareas', 'tasks', 'items', 'subtareas', 'subtasks', 'children', 'actividades', 'pasos'],
    grupos: ['funciones', 'funcionalidades', 'modulos', 'features', 'fases', 'epics', 'epicas', 'secciones', 'grupos'],
  };
  const texto = (x) => (x == null || typeof x === 'object' ? '' : String(x));
  const tarea = (o, funcion) => {
    const it = itemDeLinea(texto(clave(o, K.titulo)), funcion);
    const a = clave(o, K.asignado); if (a) { const id = miembroImp(texto(a)); if (id) it.asignado = id; else { it.otro = texto(a); it.detalle = [it.detalle, 'Responsable propuesto: ' + texto(a)].filter(Boolean).join('\n'); } }
    const v = clave(o, K.vence); if (v) it.vence = fechaDeCelda(v) || it.vence;
    const p = clave(o, K.prioridad); if (p) it.prioridad = prioridadDeCelda(p) || it.prioridad;
    const e = clave(o, K.estado); if (e === false) it.estado = it.estado || 'pendiente'; else if (e != null && estadoDeCelda(e)) it.estado = estadoDeCelda(e);
    const d = clave(o, K.detalle); if (d) it.detalle = [it.detalle, Array.isArray(d) ? d.map(x => '• ' + texto(x)).join('\n') : texto(d)].filter(Boolean).join('\n');
    return it;
  };
  const recorrer = (x, funcion, prof) => {
    if (prof > 8 || x == null || res.items.length >= IMP_MAX * 2) return;
    if (Array.isArray(x)) { for (const y of x) recorrer(y, funcion, prof + 1); return; }
    if (typeof x === 'string' || typeof x === 'number') { const it = itemDeLinea(String(x), funcion); if (it.titulo) res.items.push(it); return; }
    if (typeof x !== 'object') return;
    const grupos = clave(x, K.grupos), hijos = clave(x, K.hijos), titulo = texto(clave(x, K.titulo)), proy = prof === 0 ? texto(clave(x, K.proyecto)) : '';
    if (proy && !res.titulo) res.titulo = limpiarImp(proy).slice(0, 120);
    if (Array.isArray(grupos)) {
      if (!res.titulo && titulo) res.titulo = limpiarImp(titulo).slice(0, 120);
      recorrer(grupos, funcion, prof + 1);
      if (Array.isArray(hijos)) recorrer(hijos, funcion, prof + 1);
      return;
    }
    if (Array.isArray(hijos) && hijos.length) {
      const pareceTarea = [K.asignado, K.vence, K.estado, K.prioridad].some(k => clave(x, k) != null);
      if (pareceTarea) {
        const it = tarea(x, clave(x, K.funcion) ? nombreFuncion(texto(clave(x, K.funcion))) : funcion);
        it.detalle = [it.detalle, hijos.map(h => '• ' + (h && typeof h === 'object' ? texto(clave(h, K.titulo)) : texto(h))).join('\n')].filter(Boolean).join('\n');
        if (it.titulo) res.items.push(it);
      } else if (prof === 0) {
        if (titulo) res.titulo = limpiarImp(titulo).slice(0, 120);
        recorrer(hijos, clave(x, K.funcion) ? nombreFuncion(texto(clave(x, K.funcion))) : funcion, prof + 1);
      } else recorrer(hijos, nombreFuncion(texto(clave(x, K.funcion)) || titulo || funcion || ''), prof + 1);
      return;
    }
    const it = tarea(x, clave(x, K.funcion) ? nombreFuncion(texto(clave(x, K.funcion))) : funcion);
    if (it.titulo) res.items.push(it);
  };
  recorrer(v, '', 0);
  return res;
}

/* ---------------------------------------------------------------- lo que llega pegado o en un archivo */
/* Al pegar desde una página (un chat o un documento), se conserva la estructura: títulos, listas y tablas. */
function htmlATexto(html) {
  const doc = new DOMParser().parseFromString(String(html || ''), 'text/html'), out = [];
  const plano = (n) => String(n.textContent || '').replace(/\s+/g, ' ').trim();
  const conNegrita = (n) => {
    const c = n.cloneNode(true); c.querySelectorAll('ul, ol, input').forEach(x => x.remove());
    const t = plano(c), f = c.firstElementChild;
    if (f && /^(STRONG|B)$/.test(f.tagName) && plano(f) && t.startsWith(plano(f))) return `**${plano(f)}**${t.slice(plano(f).length)}`;
    return t;
  };
  const item = (li, prof) => {
    const chk = li.querySelector(':scope > input[type="checkbox"], :scope > p > input[type="checkbox"]');
    const base = li.firstElementChild && li.firstElementChild.tagName === 'P' ? li.firstElementChild : li;
    const t = conNegrita(base);
    if (t) out.push('  '.repeat(prof) + '- ' + (chk ? (chk.checked ? '[x] ' : '[ ] ') : '') + t);
    for (const sub of li.querySelectorAll(':scope > ul, :scope > ol')) for (const li2 of sub.querySelectorAll(':scope > li')) item(li2, prof + 1);
  };
  const recorrer = (n) => {
    for (const c of Array.from(n.children)) {
      const tag = c.tagName.toLowerCase();
      if (/^h[1-6]$/.test(tag)) { const t = plano(c); if (t) out.push('', '#'.repeat(+tag[1]) + ' ' + t); }
      else if (tag === 'ul' || tag === 'ol') { for (const li of c.querySelectorAll(':scope > li')) item(li, 0); out.push(''); }
      else if (tag === 'table') { for (const tr of c.querySelectorAll('tr')) out.push('| ' + Array.from(tr.children).map(td => plano(td).replace(/\|/g, '/')).join(' | ') + ' |'); out.push(''); }
      else if (tag === 'pre') out.push(c.textContent);
      else if ((tag === 'p' || tag === 'div') && !c.querySelector('p, ul, ol, h1, h2, h3, h4, h5, h6, table, div, pre')) { const t = conNegrita(c); if (t) out.push(t); }
      else if (tag === 'br') out.push('');
      else if (!/^(script|style|button|svg|template)$/.test(tag)) recorrer(c);
    }
  };
  recorrer(doc.body);
  return out.join('\n').replace(/\n{3,}/g, '\n\n').trim();
}
function pareceHtmlConEstructura(html) { return /<(?:ul|ol|li|h[1-6]|table)\b/i.test(String(html || '')); }
/* Texto pegado desde una hoja de cálculo: columnas separadas por tabuladores. */
function pareceTsv(texto) {
  const l = String(texto || '').split(/\r?\n/).filter(x => x.trim());
  if (l.length < 2) return false;
  const n = l[0].split('\t').length;
  return n >= 2 && l.every((x, i) => { const k = x.split('\t').length; return i === l.length - 1 ? k >= 1 && k <= n : k === n; });
}
function filasTsv(texto) { return String(texto || '').split(/\r?\n/).filter(x => x.trim()).map(x => x.split('\t')); }
function sinBloquesDeCodigo(texto) {
  const m = /```(?:json|javascript|js)?\s*\n([\s\S]*?)```/i.exec(texto);
  return m ? m[1] : texto;
}
/* Lee lo que se pegó: JSON, una tabla de una hoja de cálculo o texto (Markdown). */
function parsearListado(texto, modoSub) {
  const t = String(texto || '').trim();
  const vacio = { titulo: '', items: [], avisos: [], anidadas: false, conTitulos: false, modoAuto: 'detalle' };
  if (!t) return vacio;
  const j = sinBloquesDeCodigo(t).trim();
  if (/^[[{]/.test(j)) { try { return Object.assign({}, vacio, parsearJson(JSON.parse(j))); } catch (e) { /* no era JSON */ } }
  if (pareceTsv(texto)) return Object.assign({}, vacio, parsearTabla(filasTsv(texto), ''));
  return parsearTexto(t, modoSub);
}
/* Word (.docx): títulos, listas y tablas a Markdown. */
async function textoDocx(file) {
  if (typeof DecompressionStream === 'undefined') throw new Error('Este navegador no puede abrir archivos de Word. Actualízalo o copia y pega el texto.');
  const z = await leerZip(file);
  const e = z.entradas.find(x => x.nombre.replace(/^\/+/, '') === 'word/document.xml');
  if (!e) throw new Error('Ese archivo no es un Word (.docx) válido.');
  const xml = new DOMParser().parseFromString(new TextDecoder('utf-8').decode(await extraerZip(z, e)), 'application/xml');
  const W = 'http://schemas.openxmlformats.org/wordprocessingml/2006/main';
  const de = (n, tag) => Array.from(n.getElementsByTagNameNS(W, tag));
  const val = (n) => n ? n.getAttributeNS(W, 'val') || n.getAttribute('w:val') || '' : '';
  const texto = (n) => de(n, 't').map(x => x.textContent).join('');
  const body = de(xml, 'body')[0]; if (!body) return '';
  const out = [];
  for (const nodo of Array.from(body.childNodes)) {
    if (nodo.localName === 'p') {
      const pPr = de(nodo, 'pPr')[0], estilo = pPr ? val(de(pPr, 'pStyle')[0]) : '', numPr = pPr ? de(pPr, 'numPr')[0] : null;
      const tx = texto(nodo).trim(); if (!tx) continue;
      const h = /^(?:heading|t[ií]?tulo|title)(\d)?$/i.exec(estilo.replace(/\s+/g, ''));
      if (h) out.push('#'.repeat(Math.min(6, +(h[1] || 1))) + ' ' + tx);
      else if (numPr || /list|vi[ñn]eta|prrafodelista/i.test(estilo)) out.push('  '.repeat(numPr ? +val(de(numPr, 'ilvl')[0]) || 0 : 0) + '- ' + tx);
      else out.push(tx);
    } else if (nodo.localName === 'tbl') {
      for (const tr of de(nodo, 'tr')) out.push('| ' + de(tr, 'tc').map(tc => texto(tc).replace(/\|/g, '/').trim()).join(' | ') + ' |');
      out.push('');
    }
  }
  return out.join('\n');
}
/* Un archivo subido: Markdown o texto, CSV, Excel, Word o JSON. Una tabla vuelve ya leída; un texto, para revisarlo. */
async function leerArchivoTareas(file) {
  const nombreA = String(file.name || '').toLowerCase();
  if (file.size > 8 * 1024 * 1024) throw new Error('Ese archivo es demasiado grande (más de 8 MB).');
  const vacio = { titulo: '', avisos: [], anidadas: false, conTitulos: false, modoAuto: 'detalle' };
  const tituloArchivo = () => String(file.name || '').replace(/\.[^.]+$/, '').replace(/[-_]+/g, ' ').trim().slice(0, 120);
  if (/\.(xlsx|xlsm)$/.test(nombreA)) {
    if (typeof DecompressionStream === 'undefined') throw new Error('Este navegador no puede abrir archivos .xlsx. Actualízalo o guarda el archivo como .csv.');
    const hojas = await leerXlsx(file), items = [];
    for (const h of hojas) items.push(...parsearTabla(h.filas, hojas.length > 1 ? nombreFuncion(h.nombre) : '').items);
    return Object.assign(vacio, { items, titulo: tituloArchivo() });
  }
  if (/\.xls$/.test(nombreA)) throw new Error('Ese archivo es de Excel antiguo (.xls). Guárdalo como .xlsx o .csv.');
  if (/\.docx$/.test(nombreA)) return { texto: await textoDocx(file) };
  if (/\.(doc|pdf|pages|odt|rtf)$/.test(nombreA)) throw new Error('Ese formato no se puede leer aquí. Guárdalo como Word (.docx) o Markdown (.md), o copia y pega el texto.');
  const texto = decodificar(new Uint8Array(await file.arrayBuffer()));
  if (/\.(csv|tsv)$/.test(nombreA)) return Object.assign(vacio, { items: parsearTabla(leerCsv(texto), '').items, titulo: tituloArchivo() });
  return { texto };
}
/* Tareas listas para crear (sin repetidas y como mucho IMP_MAX). También las usa «Nuevo proyecto». */
function tareasDeTexto(texto, modoSub) { return depurarImp(parsearListado(texto, modoSub).items).filter(x => !esSeccionNota(x.funcion)); }
function depurarImp(items) {
  const vistos = new Set(), out = [];
  for (const x of items || []) {
    const titulo = String(x.titulo || '').replace(/\s+/g, ' ').trim().slice(0, 160);
    if (!titulo) continue;
    const funcion = String(x.funcion || '').replace(/\s+/g, ' ').trim().slice(0, 80);
    const k = normImp(titulo) + '|' + normImp(funcion);
    if (vistos.has(k)) continue;
    vistos.add(k);
    out.push({ titulo, funcion, asignado: MI[x.asignado] ? x.asignado : null, otro: x.otro || '', vence: x.vence || null, prioridad: PESO_PRIO[x.prioridad] != null ? x.prioridad : null, estado: ETA[x.estado] ? x.estado : null, detalle: String(x.detalle || '').trim().slice(0, 2000) });
    if (out.length >= IMP_MAX) break;
  }
  return out;
}

/* ---------------------------------------------------------------- ventana «Importar tareas» */
function promptIA() {
  const nombres = MIEMBROS.map(m => m.nombre).join(', ');
  return `Hazme el listado de funciones y tareas de este proyecto para importarlo en Vitrina. Escribe solo el listado, en Markdown, con este formato:

# Nombre del proyecto
## Nombre de la función
- Tarea @responsable (dd/mm/aaaa) !alta
  - Detalle de la tarea (opcional)

Responsables posibles: ${nombres}. Si no se sabe, no pongas @.
Pon la fecha límite solo si la sabemos. Prioridad: !alta, !media o !baja.
Si una tarea ya está hecha, empieza la línea con [x].`;
}
function puedeCrearProyecto() { return !!(S.puedeSubir && S.puedeEscribir && !S.sinDb && esAdmin()); }
function abrirImpTareas(opc = {}) {
  if (!S.sinDb && !S.yo) { mostrarLogin(); return; }
  if (!S.puedeEscribir || S.sinDb) { toast('Solo tienes acceso de lectura en este panel.'); return; }
  if (!S.proyectos.size && !puedeCrearProyecto()) { toast('Aún no hay proyectos. Para crear el primero necesitas permiso de editor en este panel.'); return; }
  const pid = opc.pid && S.proyectos.has(opc.pid) ? opc.pid : '';
  IMT.fuente = null; IMT.archivo = ''; IMT.excl = new Set(); IMT.sub = ''; IMT.res = null; IMT.pidCreado = null; IMT.ocupado = false;
  $('#imtTexto').value = opc.texto || '';
  $('#imtArchivo').value = '';
  $('#imtArchivoN').textContent = '';
  $('#imtQuitar').hidden = true;
  $('#imtNombre').value = opc.nombre || '';
  IMT.nombreTocado = !!opc.nombre;
  const ps = [...S.proyectos.values()].sort((a, b) => String(a.nombre).localeCompare(String(b.nombre), 'es'));
  $('#imtProyecto').innerHTML = (puedeCrearProyecto() ? '<option value="__nuevo">Crear un proyecto nuevo</option>' : '') + ps.map(p => `<option value="${esc(p.id)}">${esc(p.nombre)}</option>`).join('');
  $('#imtProyecto').value = pid || (puedeCrearProyecto() ? '__nuevo' : ps[0].id);
  $('#imtEnc').innerHTML = MIEMBROS.map(m => `<option value="${m.id}">${esc(m.nombre)}</option>`).join('');
  $('#imtEnc').value = MI[S.yo] ? S.yo : MIEMBROS[0].id;
  delete $('#imtAsig').dataset.tocado;
  $('#imtPrompt').textContent = promptIA();
  $('#imtAyudaT').textContent = `¿Cómo traigo el listado ${IA.de}?`;
  $('#imtPaso1').textContent = `En el chat o el proyecto ${IA.de} donde armaste el plan, envía estas instrucciones:`;
  $('#imtAyuda').open = lsGet('vitrina.imtAyuda', '1') === '1';
  $('#imtError').textContent = '';
  const b = $('#imtImportar'); b.disabled = true; b.textContent = 'Importar';
  pintarDestinoImp();
  analizarImp();
  abrirModal('#mImpTareas');
  setTimeout(() => $('#imtTexto').focus({ preventScroll: true }), 40);
}
function destinoImp() {
  const v = $('#imtProyecto').value;
  if (v === '__nuevo') return IMT.pidCreado || '';
  return v && S.proyectos.has(v) ? v : '';
}
function pintarDestinoImp() {
  const nuevo = $('#imtProyecto').value === '__nuevo';
  $('#imtNuevoF').hidden = !nuevo || !!IMT.pidCreado;
  const asig = $('#imtAsig'), antes = asig.value;
  asig.innerHTML = '<option value="">Sin asignar</option>' + MIEMBROS.map(m => `<option value="${m.id}">${esc(m.nombre)}</option>`).join('');
  /* Por defecto quedan sin asignar: así nadie recibe de golpe un listado que no le toca. */
  asig.value = asig.dataset.tocado ? antes : '';
}
/* Vuelve a leer lo pegado (o el archivo) y pinta la vista previa. */
function analizarImp() {
  const res = IMT.fuente && IMT.fuente.items ? IMT.fuente : parsearListado($('#imtTexto').value, IMT.sub);
  const items = depurarImp(res.items);
  const pid = destinoImp(), existentes = new Set(pid ? tareasDe(pid).map(t => normImp(t.titulo)) : []);
  items.forEach((x, i) => { x.k = i; x.id = normImp(x.titulo) + '|' + normImp(x.funcion); x.existe = existentes.has(normImp(x.titulo)); x.nota = esSeccionNota(x.funcion); });
  IMT.res = Object.assign({}, res, { items, total: (res.items || []).length });
  if (!IMT.nombreTocado && $('#imtProyecto').value === '__nuevo' && !IMT.pidCreado) $('#imtNombre').value = res.titulo || '';
  pintarPrevImp();
}
function marcadaImp(x) { return x.existe || x.nota ? IMT.excl.has('+' + x.id) : !IMT.excl.has(x.id); }
function ponerImp(x, si) {
  if (x.existe || x.nota) { if (si) IMT.excl.add('+' + x.id); else IMT.excl.delete('+' + x.id); }
  else if (si) IMT.excl.delete(x.id); else IMT.excl.add(x.id);
}
function itemsElegidos() { return IMT.res ? IMT.res.items.filter(marcadaImp) : []; }
/* Colores de la vista previa: las funciones que ya tiene el proyecto conservan el suyo. */
function coloresPrevImp(items) {
  const pid = destinoImp(), m = new Map(pid ? [...mapaFunciones(pid).entries()].map(([k, v]) => [k, v.color]) : []);
  for (const x of items) { const k = normImp(x.funcion); if (k && !m.has(k)) m.set(k, COLORES_FUNCION[m.size % COLORES_FUNCION.length]); }
  return m;
}
function pintarPrevImp() {
  const r = IMT.res, items = r ? r.items : [];
  $('#imtSubF').hidden = !(r && r.anidadas);
  if (r && r.anidadas) $('#imtSub').value = IMT.sub || r.modoAuto;
  const elegidas = itemsElegidos(), fns = new Set(elegidas.map(x => normImp(x.funcion)).filter(Boolean));
  const conResp = elegidas.filter(x => x.asignado).length, conFecha = elegidas.filter(x => x.vence).length, hechas = elegidas.filter(x => x.estado === 'hecha').length;
  const otros = [...new Set(items.filter(x => x.otro).map(x => x.otro))];
  const yaEstan = items.filter(x => x.existe).length;
  let res = '';
  if (!items.length) res = $('#imtTexto').value.trim() || IMT.archivo ? '<span class="late">No encontré tareas. Revisa que cada tarea esté en su propia línea, con viñeta o número.</span>' : '<span class="muted">Aquí verás las tareas antes de importarlas.</span>';
  else {
    res = !elegidas.length ? '<b>Ninguna tarea elegida</b>' : `<b>${elegidas.length} ${elegidas.length === 1 ? 'tarea' : 'tareas'}</b>${fns.size ? ` en ${fns.size} ${fns.size === 1 ? 'función' : 'funciones'}` : ''}`;
    const bits = [conResp ? `${conResp} con responsable` : '', conFecha ? `${conFecha} con fecha` : '', hechas ? `${hechas} ya ${hechas === 1 ? 'hecha' : 'hechas'}` : ''].filter(Boolean);
    if (bits.length) res += ' · ' + bits.join(' · ');
    if (r.total > IMP_MAX) res += `<br><span class="late">Solo se importan las primeras ${IMP_MAX}.</span>`;
    if (yaEstan) res += `<br><span class="muted">${yaEstan === 1 ? 'Una ya está' : yaEstan + ' ya están'} en el proyecto: no se repiten, salvo que las marques.</span>`;
    const notas = [...new Set(items.filter(x => x.nota).map(x => x.funcion))];
    if (notas.length) res += `<br><span class="muted">Dejé sin marcar ${notas.slice(0, 3).map(n => '«' + esc(n) + '»').join(', ')}: ${notas.length === 1 ? 'parece una sección' : 'parecen secciones'} de notas. Márcala${notas.length === 1 ? '' : 's'} si son tareas.</span>`;
    if (otros.length) res += `<br><span class="soon">${esc(otros.slice(0, 4).join(', '))}${otros.length > 4 ? '…' : ''} no ${otros.length === 1 ? 'es' : 'son'} del equipo: esas tareas quedan sin responsable y el nombre va en el detalle.</span>`;
  }
  const rs = $('#imtRes'); if (rs._h !== res) { rs._h = res; rs.innerHTML = res; }
  const colores = coloresPrevImp(items), grupos = new Map();
  for (const x of items) { const k = normImp(x.funcion); if (!grupos.has(k)) grupos.set(k, { nombre: x.funcion, l: [] }); grupos.get(k).l.push(x); }
  const chip = (x) => [
    x.asignado ? `<span class="imt-c">${av(x.asignado, 'av-sm')}${esc(nombre(x.asignado))}</span>` : x.otro ? `<span class="imt-c soon" title="No es del equipo">@${esc(x.otro)}</span>` : '',
    x.vence ? `<span class="imt-c">${ic('clock')}${esc(fmtDia(x.vence))}</span>` : '',
    x.prioridad === 'alta' ? '<span class="imt-c late">Alta</span>' : x.prioridad === 'baja' ? '<span class="imt-c">Baja</span>' : '',
    x.estado && x.estado !== 'pendiente' ? `<span class="imt-c ok">${esc(ETA[x.estado].nombre)}</span>` : '',
    x.detalle ? `<span class="imt-c" title="${esc(x.detalle.slice(0, 400))}">${ic('note')}Detalle</span>` : '',
    x.existe ? '<span class="imt-c muted">Ya está</span>' : '',
  ].filter(Boolean).join('');
  const html = [...grupos.entries()].map(([k, g], gi) => {
    const todas = g.l.every(marcadaImp), alguna = g.l.some(marcadaImp);
    return `<section class="imt-g" data-k="imtg-${gi}-${esc(k.slice(0, 40))}">
      <label class="imt-gh"><input type="checkbox" data-imt-grupo="${gi}"${todas ? ' checked' : ''}${!todas && alguna ? ' data-mixto="1"' : ''} aria-label="${esc(g.nombre ? 'Toda la función ' + g.nombre : 'Todas las tareas sin función')}">${g.nombre ? etiquetaFuncion(g.nombre, null, 'fx', colores.get(k)) : '<span class="imt-sinf">Sin función</span>'}<span class="n">${g.l.length}</span></label>
      <ul class="imt-l">${g.l.map(x => { const c = chip(x); return `<li class="imt-t${marcadaImp(x) ? '' : ' fuera'}" data-k="imt-${x.k}"><label><input type="checkbox" data-imt-item="${x.k}"${marcadaImp(x) ? ' checked' : ''}><span class="imt-tt">${esc(x.titulo)}</span></label>${c ? `<span class="imt-cs">${c}</span>` : ''}</li>`; }).join('')}</ul>
    </section>`;
  }).join('');
  morph($('#imtPrev'), html, { animar: false });
  $$('#imtPrev [data-imt-grupo]').forEach(x => { x.indeterminate = !!x.dataset.mixto; });
  $('#imtPrev').hidden = !items.length;
  const b = $('#imtImportar');
  b.disabled = !elegidas.length || IMT.ocupado;
  if (!IMT.ocupado) b.textContent = elegidas.length ? `Importar ${elegidas.length} ${elegidas.length === 1 ? 'tarea' : 'tareas'}` : 'Importar';
}
async function cargarArchivoTareas(file) {
  if (!file || IMT.ocupado) return;
  $('#imtError').textContent = '';
  try {
    const r = await leerArchivoTareas(file);
    IMT.archivo = file.name;
    if (r.texto != null) { $('#imtTexto').value = r.texto; IMT.fuente = null; }
    else { IMT.fuente = r; $('#imtTexto').value = ''; }
    $('#imtArchivoN').textContent = file.name;
    $('#imtQuitar').hidden = false;
    IMT.excl = new Set(); IMT.sub = '';
    analizarImp();
  } catch (e) {
    console.error(e);
    $('#imtError').textContent = mensajeError(e);
  }
}
async function confirmarImportar() {
  if (IMT.ocupado) return;
  const items = itemsElegidos(), err = $('#imtError');
  err.textContent = '';
  if (!items.length) return;
  const nuevo = $('#imtProyecto').value === '__nuevo' && !IMT.pidCreado, pid = destinoImp();
  const nombreP = limpiarTx($('#imtNombre').value, 120);
  if (nuevo && !nombreP) { err.textContent = 'Escribe el nombre del proyecto nuevo.'; $('#imtNombre').focus(); return; }
  if (!nuevo && !pid) { err.textContent = 'Elige el proyecto.'; return; }
  const asigDef = $('#imtAsig').value || null;
  const lista = items.map(x => ({ titulo: x.titulo, funcion: x.funcion || null, asignado: x.asignado || asigDef, vence: x.vence, prioridad: x.prioridad || 'media', estado: x.estado || 'pendiente', detalle: x.detalle }));
  IMT.ocupado = true;
  const b = $('#imtImportar'); b.disabled = true; b.textContent = 'Importando…';
  const campos = $$('#fImpTareas input, #fImpTareas select, #fImpTareas textarea, #fImpTareas [data-cerrar]');
  campos.forEach(x => { x.disabled = true; });
  const r = await TAREAS.importar(nuevo ? { nombre: nombreP, encargado: $('#imtEnc').value } : { pid }, lista, (h, t) => { b.textContent = `Importando ${h} de ${t}…`; });
  IMT.ocupado = false;
  campos.forEach(x => { x.disabled = false; });
  if (!r || !r.ok) {
    /* Si el proyecto alcanzó a crearse, el siguiente intento sigue en él y no repite las tareas que ya quedaron. */
    if (r && r.pid && nuevo) IMT.pidCreado = r.pid;
    pintarDestinoImp(); analizarImp();
    err.textContent = r && r.n ? `Se importaron ${r.n} de ${lista.length}. Pulsa «Importar» otra vez para terminar.` : 'No se pudo importar. Inténtalo de nuevo.';
    return;
  }
  cerrarModal('#mImpTareas');
  const p = S.proyectos.get(r.pid);
  toast(`${r.n === 1 ? 'Se importó 1 tarea' : `Se importaron ${r.n} tareas`} en «${p ? p.nombre : nombreP}».`);
  if (r.correos) toast(`Les avisamos por correo a ${r.correos} ${r.correos === 1 ? 'persona' : 'personas'}.`);
  verTableroDe(r.pid);
}
/* Abre el proyecto en su tablero (o cambia al tablero si ya está abierto). */
function verTableroDe(pid) {
  TL.funcion = null; TL.quien = null;
  if (S.detalle === pid && !$('#detalle').hidden) {
    const antes = modoStage(); TL.modoProyecto = 'tablero';
    pintar(); pintarTableroProyecto();
    if (antes !== 'tablero') entradaTablero();
    return;
  }
  TL.abrirEnTablero = pid;
  if (S.proyectos.has(pid)) irAProyecto(pid); else S.abrirPendiente = pid;
}
/* Pegar: si viene de una página, se conserva la estructura (títulos, listas y tablas). */
function pegarConEstructura(e) {
  const dt = e.clipboardData; if (!dt) return;
  const html = dt.getData('text/html');
  if (!html || !pareceHtmlConEstructura(html)) return;
  const txt = htmlATexto(html); if (!txt) return;
  e.preventDefault();
  const ta = e.target, ini = ta.selectionStart, fin = ta.selectionEnd;
  ta.setRangeText(txt, ini, fin, 'end');
  ta.dispatchEvent(new Event('input', { bubbles: true }));
}
const ACCIONES_IMT = {
  'imt-abrir': (b) => abrirImpTareas({ pid: b.dataset.pid || (S.detalle && S.detalle !== '__ejemplo' && !$('#detalle').hidden ? S.detalle : '') }),
  'imt-copiar': async (b) => {
    const t = promptIA(), lbl = b.querySelector('.btn-label') || b;
    try { await navigator.clipboard.writeText(t); lbl.textContent = 'Copiado'; setTimeout(() => { if (b.isConnected) lbl.textContent = 'Copiar las instrucciones'; }, 1800); }
    catch (e) { const rg = document.createRange(); rg.selectNodeContents($('#imtPrompt')); const s = getSelection(); s.removeAllRanges(); s.addRange(rg); toast('Ya quedó seleccionado: cópialo con Ctrl+C (o Cmd+C).'); }
  },
  'imt-quitar-archivo': () => { IMT.fuente = null; IMT.archivo = ''; $('#imtArchivoN').textContent = ''; $('#imtArchivo').value = ''; $('#imtQuitar').hidden = true; analizarImp(); $('#imtTexto').focus(); },
};
function importarClick(e, t) {
  const ac = t.closest('[data-accion]');
  if (ac && ACCIONES_IMT[ac.dataset.accion]) { e.preventDefault(); if (!ac.disabled) ACCIONES_IMT[ac.dataset.accion](ac, e); return true; }
  return false;
}
function importarEscape() {
  const m = $('#mImpTareas');
  if (m && !m.hidden && !m._cerrando) { if (!IMT.ocupado) cerrarModal('#mImpTareas'); return true; }
  return false;
}
function importarEnlazar() {
  const ta = $('#imtTexto');
  ta.addEventListener('input', () => {
    clearTimeout(IMT.temporizador);
    IMT.temporizador = setTimeout(() => {
      if (ta.value.trim() && IMT.fuente && IMT.fuente.items) { IMT.fuente = null; IMT.archivo = ''; $('#imtArchivoN').textContent = ''; $('#imtQuitar').hidden = true; }
      analizarImp();
    }, 160);
  });
  ta.addEventListener('paste', pegarConEstructura);
  $('#sTareas').addEventListener('paste', pegarConEstructura);
  $('#imtArchivo').addEventListener('change', (e) => cargarArchivoTareas(e.target.files[0]));
  const zona = $('#imtFuente');
  zona.addEventListener('dragover', (e) => { if (e.dataTransfer && [...e.dataTransfer.types].includes('Files')) { e.preventDefault(); zona.classList.add('over'); } });
  zona.addEventListener('dragleave', (e) => { if (!zona.contains(e.relatedTarget)) zona.classList.remove('over'); });
  zona.addEventListener('drop', (e) => { if (!e.dataTransfer || !e.dataTransfer.files.length) return; e.preventDefault(); zona.classList.remove('over'); cargarArchivoTareas(e.dataTransfer.files[0]); });
  $('#imtProyecto').addEventListener('change', () => { IMT.excl = new Set(); IMT.pidCreado = null; pintarDestinoImp(); analizarImp(); });
  $('#imtAsig').addEventListener('change', (e) => { e.target.dataset.tocado = '1'; });
  $('#imtNombre').addEventListener('input', () => { IMT.nombreTocado = true; });
  $('#imtSub').addEventListener('change', (e) => { IMT.sub = e.target.value; IMT.excl = new Set(); analizarImp(); });
  $('#imtAyuda').addEventListener('toggle', (e) => { lsSet('vitrina.imtAyuda', e.target.open ? '1' : '0'); });
  $('#imtPrev').addEventListener('change', (e) => {
    const it = e.target.closest('[data-imt-item]'), g = e.target.closest('[data-imt-grupo]');
    if (it) { const x = IMT.res.items.find(y => y.k === +it.dataset.imtItem); if (x) ponerImp(x, it.checked); }
    else if (g) {
      const claves = [...new Set(IMT.res.items.map(x => normImp(x.funcion)))], k = claves[+g.dataset.imtGrupo];
      for (const x of IMT.res.items) if (normImp(x.funcion) === k) ponerImp(x, g.checked);
    } else return;
    pintarPrevImp();
  });
  $('#fImpTareas').addEventListener('submit', (e) => { e.preventDefault(); confirmarImportar(); });
  const m = $('#mImpTareas'); m.addEventListener('click', (e) => { if (e.target === m && !IMT.ocupado) cerrarModal('#mImpTareas'); });
  /* En «Nuevo proyecto», cuántas tareas y funciones saldrán de lo escrito. */
  $('#sTareas').addEventListener('input', () => {
    clearTimeout(IMT.tNuevo);
    IMT.tNuevo = setTimeout(() => {
      const l = tareasDeTexto($('#sTareas').value), fns = new Set(l.map(x => normImp(x.funcion)).filter(Boolean)), n = $('#sTareasN');
      n.hidden = !l.length;
      n.innerHTML = l.length ? `${ic('check')}<span>Se crearán <b>${l.length} ${l.length === 1 ? 'tarea' : 'tareas'}</b>${fns.size ? ` en ${fns.size} ${fns.size === 1 ? 'función' : 'funciones'}` : ''}${l.length >= IMP_MAX ? ` (el máximo es ${IMP_MAX})` : ''}.</span>` : '';
    }, 200);
  });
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
    $('#cePorHora').value = r.porHora || 50;
    $('#cePrueba').value = S.yoCorreo || '';
    const est = $('#ceEstado');
    if (r.desdeConfig) { est.hidden = false; est.textContent = 'El correo está configurado en config.php. Para cambiarlo, edita ese archivo.'; }
    else if (r.estado && r.estado.error) { est.hidden = false; est.textContent = 'Último error: ' + r.estado.error; }
    else if (r.estado && r.estado.ok) { est.hidden = false; est.textContent = 'Último correo enviado ' + fmtRel(aLocal(r.estado.ok)) + '.'; }
    $$('#fCorreo input, #fCorreo select').forEach(x => { x.disabled = !!r.desdeConfig && x.id !== 'cePrueba'; });
    $('#ceGuardar').disabled = !!r.desdeConfig;
    modoCorreoUI();
  } catch (e) { $('#ceError').textContent = mensajeError(e); }
}
function modoCorreoUI() { $('#ceSmtp').hidden = $('#ceModo').value !== 'smtp'; }
function datosCorreoUI() {
  return { modo: $('#ceModo').value, host: $('#ceHost').value.trim(), puerto: Number($('#cePuerto').value) || 465, seguridad: $('#ceSeg').value, usuario: $('#ceUsuario').value.trim(), clave: $('#ceClave').value, remitente: $('#ceRemitente').value.trim(), nombre: $('#ceNombre').value.trim(), verificar: $('#ceVerificar').checked, porHora: Math.max(1, Math.min(1000, Math.round(Number($('#cePorHora').value) || 50))) };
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
   Base de datos en el hosting: los correos de campaña salen solos desde el
   servidor, y por ManyChat salen mensajes de WhatsApp o correos automáticos.
   ===================================================================== */
BD_X.servidorMarca = true;
BD_X.correoAuto = () => !!C.correoActivo;
BD_X.notaCorreo = () => `Los correos salen solos desde el servidor, uno por uno, con tu nombre y un enlace para darse de baja. Máximo ${BD.porHora} por hora: si hay más, siguen la hora siguiente mientras el panel esté abierto.`;
BD_X.manychat = () => (C.manychat && C.manychat.activo ? C.manychat : null);
BD_X.abrirManychat = () => abrirAjustesManychat();
BD_X.revisar = (forzar) => revisarRespuestasMc(forzar);
BD_X.trasCrear = (id) => { const c = B.campanas.get(id); if (c && (c.via === 'manychat' || (c.canal === 'correo' && BD_X.correoAuto()))) B.autoIniciar = id; };
const ENV = { cid: null, activo: false, error: '', espera: 0, despertar: null, porHoraMc: 0 };
function dormir(ms) {
  return new Promise((res) => {
    const t = setTimeout(() => { ENV.despertar = null; res(); }, ms);
    ENV.despertar = () => { clearTimeout(t); ENV.despertar = null; res(); };
  });
}
async function enviarCampana(cid) {
  if (ENV.activo) { if (ENV.cid !== cid) toast('Ya se está enviando otra campaña. Espera a que termine o pausa esa.'); return; }
  Object.assign(ENV, { cid, activo: true, error: '', espera: 0 });
  pintarEnvio();
  try {
    while (ENV.activo && ENV.cid === cid && S.yo) {
      let r;
      try { r = await api('campanaEnviar', { datos: { campanaId: cid } }); } catch (e) { ENV.error = mensajeError(e); break; }
      if (r.porHora) { if (r.via === 'manychat') ENV.porHoraMc = r.porHora; else BD.porHora = r.porHora; }
      if (B.run && B.run.id === cid && B.run.envios) for (const v of r.envios || []) B.run.envios.set(v.negocioId, Object.assign(v, { campanaId: cid, fecha: aLocal(v.fecha) }));
      if (r.error) { ENV.error = r.error; break; }
      if (!r.pendientes) break;
      if (r.esperar) {
        ENV.espera = Date.now() + r.esperar;
        pintarEnvio();
        await dormir(Math.min(r.esperar, 60000));
        ENV.espera = 0;
        continue;
      }
      pintarEnvio();
    }
  } finally {
    if (ENV.cid === cid) { ENV.activo = false; ENV.espera = 0; }
    refrescar();
    if (B.run && B.run.id === cid && BD.recargarEnvios) BD.recargarEnvios();
    pintarEnvio();
  }
}
function pausarCampana() { ENV.activo = false; ENV.espera = 0; if (ENV.despertar) ENV.despertar(); if (B.run) pintarEnvio(); }
BD_X.pintarRun = (c, k, cab, cuerpo, pie) => {
  const mc = c.via === 'manychat';
  if (!mc && (c.canal !== 'correo' || !BD_X.correoAuto())) return false;
  if (B.autoIniciar === c.id && B.run && B.run.envios) { B.autoIniciar = null; setTimeout(() => enviarCampana(c.id), 0); }
  const mia = ENV.cid === c.id, activo = mia && ENV.activo, espera = mia && ENV.espera > Date.now();
  const tope = mc ? (ENV.porHoraMc || (BD_X.manychat() || {}).porHora || 60) : BD.porHora;
  const uno = mc ? 'mensaje' : 'correo', varios = mc ? 'mensajes' : 'correos';
  const flujo = mc ? String(c.texto || '').replace(/^Flujo de ManyChat:\s*/, '') : '';
  let titulo, texto;
  if (!k.pend && !k.err) {
    titulo = mc ? '¡Campaña enviada por ManyChat!' : '¡Campaña enviada!';
    texto = mc
      ? `${k.env} ${k.env === 1 ? 'mensaje salió' : 'mensajes salieron'} por ManyChat${k.sal ? ` y ${k.sal} ${k.sal === 1 ? 'quedó' : 'quedaron'} fuera` : ''}. Quien responda pasa solo a Prospectos y te avisamos.`
      : `${k.env} ${k.env === 1 ? 'correo salió' : 'correos salieron'} desde el servidor${k.sal ? ` y ${k.sal} ${k.sal === 1 ? 'quedó' : 'quedaron'} fuera` : ''}. Si alguien pulsa «darse de baja», queda en «No contactar» sin que hagas nada. Las respuestas llegan a tu correo.`;
  } else if (espera) {
    titulo = 'En pausa por el límite por hora';
    texto = `Ya salieron ${tope} ${varios} en la última hora. Seguimos a las ${new Date(ENV.espera).toLocaleTimeString('es-CO', { hour: '2-digit', minute: '2-digit' })} si dejas el panel abierto.`;
  } else if (activo) {
    titulo = 'Enviando…';
    texto = mc ? 'Los mensajes salen uno por uno por ManyChat. Puedes cerrar esta ventana: el envío sigue mientras el panel esté abierto.' : 'Los correos salen uno por uno desde el servidor. Puedes cerrar esta ventana: el envío sigue mientras el panel esté abierto.';
  } else if (k.err && !k.pend) {
    titulo = mc ? 'Algunos mensajes no salieron' : 'Algunos correos no salieron';
    texto = mc ? 'Revisa el motivo en la lista y pulsa «Reintentar». Si es un problema de la conexión, un administrador lo revisa en su nombre → ManyChat.' : 'Revisa el motivo en la lista y pulsa «Reintentar». Si el problema es del correo del panel, un administrador lo revisa en «Correo del panel».';
  } else {
    titulo = k.env ? 'Envío en pausa' : 'Lista para enviar';
    texto = mc
      ? `${k.pend} ${k.pend === 1 ? 'mensaje espera' : 'mensajes esperan'}. Salen por ManyChat con el flujo «${flujo}», máximo ${tope} por hora.`
      : `${k.pend} ${k.pend === 1 ? 'correo espera' : 'correos esperan'}. Salen solos desde el servidor, con tu nombre y un enlace para darse de baja. Máximo ${BD.porHora} por hora.`;
  }
  const resp = mc ? respuestasDe(c) : 0;
  cuerpo.innerHTML = cab + `<section class="caja en-auto" data-k="en-auto"><h3>${esc(titulo)}</h3><p class="nota-cli">${esc(texto)}</p>${resp ? `<p class="en-resp">${ic('respuesta')}<b>${resp} ${resp === 1 ? 'respondió' : 'respondieron'}</b> · <button type="button" class="linklike" data-accion="mc-ver-prospectos">Ver prospectos</button></p>` : ''}${mia && ENV.error ? `<p class="mm-aviso">${esc(ENV.error)}</p>` : ''}</section>` + listaEnvio(c);
  pie.innerHTML = (activo ? '' : `<button type="button" class="btn btn-danger btn-sm" data-accion="bd-borrar-campana" data-id="${esc(c.id)}" style="margin-right:auto">Borrar campaña</button>`)
    + (k.err && !activo ? `<button type="button" class="btn btn-sm" data-accion="bd-reintentar" data-id="${esc(c.id)}">${ic('restaurar')}Reintentar ${k.err}</button>` : '')
    + (activo ? `<button type="button" class="btn" data-accion="bd-pausar">${ic('pausa')}Pausar</button>` : '')
    + (k.pend && !activo ? `<button type="button" class="btn btn-ink" data-accion="bd-enviar" data-id="${esc(c.id)}">${ic(mc ? 'bot' : 'enviar')}${k.env ? 'Seguir enviando' : `Enviar ${k.pend} ${k.pend === 1 ? uno : varios}`}</button>` : '')
    + (!k.pend || activo ? '<button type="button" class="btn btn-ink" data-cerrar>Cerrar</button>' : '');
  return true;
};

/* ---- Respuestas de ManyChat: el panel pregunta cada 3 minutos (y llegan al instante si hay webhook) ---- */
const MCR = { t: 0, corriendo: false };
function hayEnviosMc() {
  const lim = Date.now() - 14 * 86400000;
  for (const c of B.campanas.values()) if (c.via === 'manychat' && Number(c.enviados) > Number(c.respuestas || 0) && Number(c.actualizado || c.creada) > lim) return true;
  return false;
}
async function revisarRespuestasMc(forzar) {
  if (!S.yo || !BD_X.manychat() || MCR.corriendo) return;
  if (!forzar && !hayEnviosMc()) return;
  MCR.corriendo = true;
  const b = $('#envRes [data-accion="bd-revisar"]');
  if (forzar && b) { b.disabled = true; b.lastChild.textContent = 'Revisando…'; }
  try {
    const r = await api('manychatRevisar', { datos: { forzar: !!forzar } });
    if (r.nuevos && r.nuevos.length) { BD.envV = null; await BD.cargar(); }
    else if (forzar) toast(r.ocupado ? 'Ya se están revisando las respuestas. Mira de nuevo en un momento.' : r.error ? r.error : r.revisados ? `Revisamos ${r.revisados} ${r.revisados === 1 ? 'contacto' : 'contactos'} en ManyChat: aún no hay respuestas nuevas.` : 'No hay envíos recientes por ManyChat esperando respuesta.');
  } catch (e) { if (forzar && e.estado !== 401) toast(mensajeError(e)); }
  finally {
    MCR.corriendo = false;
    const b2 = $('#envRes [data-accion="bd-revisar"]'); if (b2) { b2.disabled = false; b2.lastChild.textContent = 'Revisar respuestas'; }
  }
}
function programarRevisionMc(ms) {
  clearTimeout(MCR.t);
  MCR.t = setTimeout(() => { if (S.yo && !document.hidden) revisarRespuestasMc(false); if (S.yo) programarRevisionMc(180000); else MCR.t = 0; }, ms || 180000);
}
function avisoProspectos(lista) {
  if (!lista.length) return;
  toast(lista.length === 1 ? `${lista[0].nombre} respondió por ManyChat: ya está en Prospectos.` : `${lista.length} negocios respondieron por ManyChat: ya están en Prospectos.`);
}

/* ---- Ajustes de ManyChat (solo administradores) ---- */
const MCH = { conf: null, flujos: null, campos: null, etiquetas: null, pagina: '', nuevoHook: false, seguroQuitar: 0 };
function opcionesListaMc(lista, actual, vacio) {
  const vistos = new Set();
  let html = `<option value="">${esc(vacio)}</option>`;
  for (const x of lista || []) { vistos.add(x.v); html += `<option value="${esc(x.v)}"${x.v === actual ? ' selected' : ''}>${esc(x.t)}</option>`; }
  if (actual && !vistos.has(actual)) html += `<option value="${esc(actual)}" selected>${esc(actual)}</option>`;
  return html;
}
function opcionesFlujoMc(guardado, vacio) {
  const lista = MCH.flujos ? MCH.flujos.map(f => ({ v: f.ns, t: f.nombre + (f.carpeta ? ' · ' + f.carpeta : '') })) : [];
  if (guardado && !lista.some(x => x.v === guardado.ns)) lista.push({ v: guardado.ns, t: guardado.nombre + (MCH.flujos ? ' (ya no está en ManyChat)' : '') });
  return opcionesListaMc(lista, guardado ? guardado.ns : '', vacio);
}
function nombreFlujoMc(ns) {
  if (!ns) return '';
  const f = (MCH.flujos || []).find(x => x.ns === ns);
  if (f) return f.nombre;
  const c = MCH.conf || {};
  for (const g of [c.flujoWa, c.flujoCorreo]) if (g && g.ns === ns) return g.nombre;
  return ns;
}
function pintarListasMc() {
  const c = MCH.conf || {}, campos = c.campos || {};
  const leer = (id, def) => { const el = $(id); return el && el._listo ? el.value : def; };
  const wa = leer('#mchFlujoWa', c.flujoWa ? c.flujoWa.ns : ''), co = leer('#mchFlujoCorreo', c.flujoCorreo ? c.flujoCorreo.ns : '');
  $('#mchFlujoWa').innerHTML = opcionesFlujoMc(wa ? { ns: wa, nombre: nombreFlujoMc(wa) } : null, 'No enviar por WhatsApp');
  $('#mchFlujoCorreo').innerHTML = opcionesFlujoMc(co ? { ns: co, nombre: nombreFlujoMc(co) } : null, 'No enviar correos');
  const lc = (MCH.campos || []).map(x => ({ v: x.nombre, t: x.nombre + (x.tipo && x.tipo !== 'text' ? ' (' + x.tipo + ')' : '') }));
  for (const [id, k] of [['#mchCampoNegocio', 'negocio'], ['#mchCampoZona', 'zona'], ['#mchCampoCategoria', 'categoria']]) $(id).innerHTML = opcionesListaMc(lc, leer(id, campos[k] || ''), 'No enviar');
  $('#mchEtiqueta').innerHTML = opcionesListaMc((MCH.etiquetas || []).map(x => ({ v: x, t: x })), leer('#mchEtiqueta', c.etiqueta || ''), 'Sin etiqueta');
  for (const id of ['#mchFlujoWa', '#mchFlujoCorreo', '#mchCampoNegocio', '#mchCampoZona', '#mchCampoCategoria', '#mchEtiqueta']) $(id)._listo = true;
  consentimientoMcUI();
}
function consentimientoMcUI() { $('#mchConsentW').hidden = !$('#mchFlujoCorreo').value; }
async function abrirAjustesManychat() {
  cerrarMenu();
  if (!S.esAdmin) return;
  Object.assign(MCH, { conf: null, flujos: null, campos: null, etiquetas: null, pagina: '', nuevoHook: false, seguroQuitar: 0 });
  $('#mchError').textContent = ''; $('#mchEstado').hidden = true; $('#mchPagina').textContent = '';
  for (const id of ['#mchFlujoWa', '#mchFlujoCorreo', '#mchCampoNegocio', '#mchCampoZona', '#mchCampoCategoria', '#mchEtiqueta']) $(id)._listo = false;
  abrirModal('#mManychat');
  try {
    const r = await api('manychatAjustes');
    MCH.conf = r;
    $('#mchActivo').checked = !!r.activo;
    $('#mchClave').value = '';
    $('#mchClave').placeholder = r.tieneClave ? `Guardada (termina en ${r.claveFin}) · pega otra para cambiarla` : 'Pégala aquí';
    $('#mchConsent').value = r.consentimiento || '';
    $('#mchPorHora').value = r.porHora || 60;
    $('#mchQuitar').hidden = !r.tieneClave;
    ponerTexto($('#mchHook'), r.webhook || 'Se crea al guardar.');
    $('#mchHookCopiar').disabled = !r.webhook;
    if (r.tieneClave) $('#mchPagina').textContent = (r.pagina ? 'Cuenta «' + r.pagina + '»' : 'Clave guardada') + ' · revisando la conexión…';
    const est = $('#mchEstado');
    if (!r.openssl) { est.hidden = false; est.textContent = 'El hosting no tiene OpenSSL: la clave no se puede guardar cifrada. Pide a soporte de mi.com.co que lo active.'; }
    else if (r.estado && r.estado.error) { est.hidden = false; est.textContent = 'Último error: ' + r.estado.error; }
    else if (r.estado && r.estado.ok) { est.hidden = false; est.textContent = 'Último envío por ManyChat ' + fmtRel(aLocal(r.estado.ok)) + '.'; }
    pintarListasMc();
    if (r.tieneClave) conectarManychat(null, true);
  } catch (e) { $('#mchError').textContent = mensajeError(e); }
}
async function conectarManychat(btn, silencioso) {
  const clave = $('#mchClave').value.trim();
  if (!clave && !(MCH.conf && MCH.conf.tieneClave)) { $('#mchError').textContent = 'Pega la clave de la API de ManyChat.'; $('#mchClave').focus(); return; }
  $('#mchError').textContent = '';
  if (btn) { btn.disabled = true; btn.textContent = 'Conectando…'; }
  try {
    const r = await api('manychatProbar', { datos: { clave } });
    Object.assign(MCH, { flujos: r.flujos || [], campos: r.campos || [], etiquetas: r.etiquetas || [], pagina: r.pagina || '' });
    $('#mchPagina').textContent = `Conectado a «${r.pagina || 'tu cuenta'}»: ${MCH.flujos.length} ${MCH.flujos.length === 1 ? 'flujo' : 'flujos'}, ${MCH.campos.length} ${MCH.campos.length === 1 ? 'campo' : 'campos'} y ${MCH.etiquetas.length} ${MCH.etiquetas.length === 1 ? 'etiqueta' : 'etiquetas'}.` + (r.pro === false ? ' Ojo: la cuenta no tiene el plan Pro, y la API lo necesita.' : '');
    pintarListasMc();
    if (!silencioso && clave && !$('#mchActivo').checked) $('#mchActivo').checked = true;
  } catch (e) { $('#mchError').textContent = mensajeError(e); }
  finally { if (btn) { btn.disabled = false; btn.textContent = 'Conectar'; } }
}
function datosManychatUI() {
  const fl = (id) => { const ns = $(id).value; return ns ? { ns, nombre: nombreFlujoMc(ns) } : null; };
  return {
    activo: $('#mchActivo').checked, clave: $('#mchClave').value.trim(), flujoWa: fl('#mchFlujoWa'), flujoCorreo: fl('#mchFlujoCorreo'),
    campos: { negocio: $('#mchCampoNegocio').value, zona: $('#mchCampoZona').value, categoria: $('#mchCampoCategoria').value },
    etiqueta: $('#mchEtiqueta').value, consentimiento: $('#mchConsent').value.trim(),
    porHora: Math.max(1, Math.min(1000, Math.round(Number($('#mchPorHora').value) || 60))), pagina: MCH.pagina, nuevoWebhook: MCH.nuevoHook,
  };
}
async function guardarAjustesManychat(e) {
  e.preventDefault();
  $('#mchError').textContent = '';
  const d = datosManychatUI();
  if (d.activo && !d.flujoWa && !d.flujoCorreo) { $('#mchError').textContent = 'Elige al menos un flujo: el de WhatsApp o el de correo. Si no ves tus flujos, pulsa «Conectar».'; return; }
  if (d.activo && d.flujoCorreo && !d.consentimiento) { $('#mchError').textContent = 'Para enviar correos por ManyChat, escribe la frase de consentimiento.'; $('#mchConsent').focus(); return; }
  const b = $('#mchGuardar'); b.disabled = true;
  try {
    const r = await api('manychatGuardar', { datos: d });
    C.manychat = r.manychat || null;
    if (C.manychat && !MCR.t) programarRevisionMc(20000);
    cerrarModal('#mManychat');
    toast(r.activo ? 'ManyChat guardado. Ya puedes crear campañas por ManyChat.' : 'ManyChat guardado. Está apagado: las campañas no lo usan.');
    if (B.cp && !$('#mCampana').hidden) pintarCanalCp(false);
    refrescar();
  } catch (err) { $('#mchError').textContent = mensajeError(err); } finally { b.disabled = false; }
}
async function desconectarManychat(b) {
  if (!(MCH.seguroQuitar > Date.now() - 4000)) { MCH.seguroQuitar = Date.now(); b.textContent = '¿Seguro? Pulsa otra vez'; setTimeout(() => { if (b.isConnected) b.textContent = 'Desconectar'; }, 4000); return; }
  b.disabled = true;
  try {
    await api('manychatGuardar', { datos: { quitar: true } });
    C.manychat = null;
    cerrarModal('#mManychat');
    toast('ManyChat desconectado. La clave se borró del panel.');
    refrescar();
  } catch (err) { $('#mchError').textContent = mensajeError(err); } finally { b.disabled = false; }
}
Object.assign(ACCIONES_BD, {
  'bd-enviar': (b) => enviarCampana(b.dataset.id),
  'bd-pausar': () => pausarCampana(),
  'bd-reintentar': async (b) => {
    const id = b.dataset.id;
    const r = await guardar(() => api('campanaReintentar', { datos: { campanaId: id } }));
    if (!r) return;
    if (BD.recargarEnvios) await BD.recargarEnvios();
    enviarCampana(id);
  },
  'mc-ajustes': () => abrirAjustesManychat(),
  'mc-conectar': (b) => conectarManychat(b, false),
  'mc-copiar-hook': (b) => { const u = $('#mchHook').textContent; if (/^https?:\/\//.test(u)) copiar(u, b); },
  'mc-nuevo-hook': (b) => { MCH.nuevoHook = true; ponerTexto($('#mchHook'), 'Se crea una dirección nueva al guardar. La anterior deja de funcionar.'); $('#mchHookCopiar').disabled = true; b.hidden = true; },
  'mc-desconectar': (b) => desconectarManychat(b),
  'mc-ver-prospectos': () => { cerrarEnvio(); setTimeout(() => irRuta('prospectos'), 120); },
});
{
  const initAntes = CRM_X.init;
  CRM_X.init = () => {
    if (initAntes) initAntes();
    $('#fManychat').addEventListener('submit', guardarAjustesManychat);
    $('#mchFlujoCorreo').addEventListener('change', consentimientoMcUI);
    $('#mchClave').addEventListener('keydown', (e) => { if (e.key === 'Enter') { e.preventDefault(); conectarManychat($('#fManychat [data-accion="mc-conectar"]'), false); } });
    const m = $('#mManychat'); m.addEventListener('click', (e) => { if (e.target === m) cerrarModal('#mManychat'); });
  };
}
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
  ['#tablero', '#crm', '#ventas', '#contenido'].forEach(x => { const el = $(x); if (el) el.hidden = true; });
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
  subirModal(m);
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
  bdOlvidar();
  S.tareas = []; T.cargadas = false; MT.quien = null;
  AVISOS.olvidar();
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
  $('#menuWho').innerHTML = `${av(S.yo)}<span><b>${esc(nombre(S.yo))}</b><br><span class="muted" style="font-size:12px">${esc([MI[S.yo] && MI[S.yo].cargo, 'usuario ' + S.yo, S.esAdmin ? 'administrador' : ''].filter(Boolean).join(' · '))}</span></span>`;
  $('#menuAccesos').hidden = !S.esAdmin;
  $('#menuCorreo').hidden = !S.esAdmin;
  $('#menuManychat').hidden = !S.esAdmin;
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
    return `<li>${av(m.id)}<span><b>${esc(m.completo)}</b>${a && a.esAdmin ? ' <span class="muted" style="font-size:12px">· administrador</span>' : ''}<br><span class="sub">Usuario: ${esc(m.id)} · ${esc(desde)}</span></span><button type="button" class="btn btn-sm" data-restablecer="${m.id}"${a ? '' : ' disabled'}>Restablecer</button></li>`;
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
  if (vigiaIndicadores) ['#segVista', '#detalle .tabs', '#vModo'].forEach(x => vigiaIndicadores.observe($(x)));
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
    if (equipoClick(e, t) || avisosClick(e, t) || importarClick(e, t) || tableroClick(e, t) || misTareasClick(e, t) || tareasClick(e, t) || bdClick(e, t) || crmClick(e, t) || versionesClick(e, t)) return;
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
      if (equipoEscape() || avisosEscape() || cancelarArrastre() || importarEscape() || tareasEscape() || tableroEscape() || bdEscape() || crmEscape()) return;
      if (!$('#vPop').hidden && !$('#vPop')._cerrando) { cerrarPopover($('#vPop')); return; }
      if ($('#detalle').classList.contains('expand')) { $('#detalle').classList.remove('expand'); V.pintarBarra(); return requestAnimationFrame(() => V.ajustar()); }
    }
    if ((e.key === 'Enter' || e.key === ' ') && e.target.matches && e.target.matches('.card[data-abrir]')) { e.preventDefault(); irAProyecto(e.target.dataset.abrir); }
    if (e.key === '/' && !e.ctrlKey && !e.metaKey && !e.altKey && !(e.target.closest && e.target.closest('input, textarea, select, [contenteditable]')) && tableroVisible() && $$('.modal').every(m => m.hidden)) { e.preventDefault(); $('#buscar').focus(); }
  });
  document.addEventListener('change', (e) => {
    const t = e.target;
    if (equipoChange(e, t) || tareasChange(e, t) || bdChange(e, t) || crmChange(e, t)) return;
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
  tareasEnlazar();
  eqEnlazar();
  misTareasEnlazar();
  tableroEnlazar();
  importarEnlazar();
}

V.init();
enlazar();
enlazarPortal();
Object.values(MODULOS).forEach((m) => { if (m.init) m.init(); });
if (TOKEN_PORTAL) prepararPortal(); else crmRuta(location.hash.slice(1));
pintar();
conectar().catch((e) => { console.error(e); modoSinDatos(mensajeError(e)); });
</script>
</body>
</html>
