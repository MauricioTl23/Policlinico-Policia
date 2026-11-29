// Utilidades comunes para grabar los tutoriales: subtítulos, cursor visible y escritura pausada.
const { chromium } = require('playwright-core');
const fs = require('fs'); const path = require('path');

const ROOT = path.resolve(__dirname, '../..');
const SALIDA = path.join(ROOT, 'tutoriales');
const demo = JSON.parse(fs.readFileSync(path.join(ROOT, '.local/tutoriales-demo.json'), 'utf8'));
const W = 1280, H = 720;

// Se inyecta en cada página: barra de subtítulos, cursor y resaltado. El subtítulo sobrevive a la navegación.
function overlay() {
  const css = `
  #tuto-cap{position:fixed;left:50%;bottom:26px;transform:translateX(-50%);max-width:1060px;z-index:2147483646;
    background:rgba(15,23,42,.92);color:#fff;font:600 21px/1.4 -apple-system,"Segoe UI",Roboto,sans-serif;padding:14px 26px;
    border-radius:14px;box-shadow:0 10px 30px rgba(0,0,0,.35);text-align:center;pointer-events:none;transition:opacity .25s}
  #tuto-cap:empty{opacity:0}
  #tuto-cap small{display:block;font-weight:500;font-size:15px;opacity:.75;margin-bottom:2px;letter-spacing:.04em;text-transform:uppercase}
  #tuto-cursor{position:fixed;left:640px;top:360px;width:26px;height:26px;margin:-13px 0 0 -13px;border-radius:50%;
    background:rgba(37,99,235,.35);border:3px solid #2563eb;z-index:2147483647;pointer-events:none;
    transition:left .55s cubic-bezier(.4,0,.2,1),top .55s cubic-bezier(.4,0,.2,1),transform .15s}
  #tuto-cursor.down{transform:scale(.7);background:rgba(37,99,235,.6)}
  .tuto-hl{outline:4px solid #f59e0b !important;outline-offset:3px !important;border-radius:6px;transition:outline .2s}
  #tuto-card{position:fixed;inset:0;z-index:2147483647;display:flex;flex-direction:column;align-items:center;justify-content:center;
    background:linear-gradient(135deg,#0f3d6e,#1d6fb8);color:#fff;font-family:-apple-system,"Segoe UI",Roboto,sans-serif;text-align:center}
  #tuto-card h1{font-size:54px;margin:0 0 14px;font-weight:800}
  #tuto-card p{font-size:24px;margin:4px 0;opacity:.9;max-width:900px}
  #tuto-card .brand{font-size:20px;letter-spacing:.2em;text-transform:uppercase;opacity:.75;margin-bottom:26px}`;
  const montar = () => {
    if (document.getElementById('tuto-cap')) return;
    const s = document.createElement('style'); s.textContent = css; document.head.appendChild(s);
    const cap = document.createElement('div'); cap.id = 'tuto-cap'; cap.innerHTML = sessionStorage.getItem('tuto-cap') || '';
    const cur = document.createElement('div'); cur.id = 'tuto-cursor';
    const pos = JSON.parse(sessionStorage.getItem('tuto-pos') || '[640,360]'); cur.style.left = pos[0] + 'px'; cur.style.top = pos[1] + 'px';
    document.body.append(cap, cur);
  };
  if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', montar); else montar();
}

async function iniciar(nombre) {
  const browser = await chromium.launch({ channel: 'chrome', headless: true });
  const tmp = fs.mkdtempSync(path.join(require('os').tmpdir(), 'tuto-'));
  // bypassCSP: la política de seguridad del sistema bloquea los estilos de los subtítulos; solo afecta a este navegador de grabación.
  const context = await browser.newContext({ viewport: { width: W, height: H }, locale: 'es-BO', timezoneId: 'America/La_Paz', bypassCSP: true,
    recordVideo: { dir: tmp, size: { width: W, height: H } } });
  await context.addInitScript(overlay);
  const page = await context.newPage();
  page.setDefaultTimeout(15000);
  const pausa = ms => page.waitForTimeout(ms);
  let capturas = 0;
  const listo = async () => { await page.waitForLoadState('networkidle').catch(() => {}); await page.evaluate(overlay); };

  const t = {
    page, pausa, demo,
    async ir(ruta) { await page.goto(demo.url + ruta); await listo(); await pausa(600); },
    async say(texto, seccion, ms) {
      const html = (seccion ? '<small>' + seccion + '</small>' : '') + texto;
      await page.evaluate(h => { sessionStorage.setItem('tuto-cap', h); const c = document.getElementById('tuto-cap'); if (c) c.innerHTML = h; }, html);
      if (process.env.TUTO_CAPTURAS) { // Revisión: una captura por subtítulo en .local/tutoriales-capturas
        const dir = path.join(ROOT, '.local/tutoriales-capturas'); fs.mkdirSync(dir, { recursive: true });
        await page.screenshot({ path: path.join(dir, nombre + '-' + String(++capturas).padStart(2, '0') + '.png') });
      }
      await pausa(ms || Math.max(2600, texto.split(/\s+/).length * 330));
    },
    // Abre un grupo del menú lateral si está cerrado y entra a una de sus secciones.
    async menu(grupo, enlace) {
      const d = page.locator('#app-navigation details', { has: page.locator('summary', { hasText: grupo }) }).first();
      if (!(await d.evaluate(e => e.open))) await t.clic(d.locator('summary'));
      await t.clic(d.locator('a', { hasText: enlace }).first(), { navega: true });
    },
    async callar() { await page.evaluate(() => { sessionStorage.removeItem('tuto-cap'); const c = document.getElementById('tuto-cap'); if (c) c.innerHTML = ''; }); },
    async señalar(loc, ms = 900) {
      loc = typeof loc === 'string' ? page.locator(loc).first() : loc;
      // Centrar el elemento para que la barra de subtítulos no lo tape.
      await loc.evaluate(e => e.scrollIntoView({ block: 'center', behavior: 'smooth' })).catch(() => loc.scrollIntoViewIfNeeded());
      await pausa(450);
      const b = await loc.boundingBox(); if (!b) return loc;
      const x = Math.round(b.x + Math.min(b.width / 2, 120)), y = Math.round(b.y + b.height / 2);
      await page.evaluate(([x, y]) => { sessionStorage.setItem('tuto-pos', JSON.stringify([x, y])); const c = document.getElementById('tuto-cursor'); if (c) { c.style.left = x + 'px'; c.style.top = y + 'px'; } }, [x, y]);
      await page.mouse.move(x, y, { steps: 12 });
      await loc.evaluate(e => e.classList.add('tuto-hl')).catch(() => {});
      await pausa(ms);
      await loc.evaluate(e => e.classList.remove('tuto-hl')).catch(() => {});
      return loc;
    },
    async clic(loc, { navega = false, ms = 500 } = {}) {
      loc = await t.señalar(loc, ms);
      await page.evaluate(() => document.getElementById('tuto-cursor')?.classList.add('down'));
      if (navega) { await Promise.all([page.waitForNavigation({ waitUntil: 'networkidle' }), loc.click()]); await listo(); }
      else { await loc.click(); await page.evaluate(() => document.getElementById('tuto-cursor')?.classList.remove('down')); }
      await pausa(700);
    },
    async escribir(loc, texto, { retraso = 55 } = {}) {
      loc = await t.señalar(loc, 300); await loc.click(); await loc.fill('');
      await loc.pressSequentially(String(texto), { delay: retraso }); await pausa(250);
    },
    async fecha(loc, valor) { loc = await t.señalar(loc, 300); await loc.fill(valor); await pausa(400); },
    async elegir(loc, valor) { loc = await t.señalar(loc, 300); await loc.selectOption(valor); await pausa(450); },
    async desplazar(px) { await page.mouse.wheel(0, px); await pausa(700); },
    async tarjeta(titulo, lineas, ms = 4200) {
      await page.evaluate(([titulo, lineas]) => {
        const d = document.createElement('div'); d.id = 'tuto-card';
        d.innerHTML = '<div class="brand">POLI Salud · Video tutorial</div><h1></h1>' + lineas.map(() => '<p></p>').join('');
        d.querySelector('h1').textContent = titulo; d.querySelectorAll('p').forEach((p, i) => p.textContent = lineas[i]);
        document.body.appendChild(d);
      }, [titulo, lineas]);
      await pausa(ms);
      await page.evaluate(() => document.getElementById('tuto-card')?.remove());
    },
    async entrar(usuario) {
      await t.ir('');
      await t.say('Abre POLI Salud en el navegador y escribe tu cuenta y tu contraseña personales.', 'Ingreso');
      await t.escribir('#user', usuario + '@pconsultorio.test', { retraso: 45 });
      await t.señalar('#pass', 300); await page.fill('#pass', demo.password); await pausa(500);
      await t.clic('.login-submit', { navega: true });
    },
    async salir() {
      await t.say('Al terminar, cierra la sesión con el botón de salida de la esquina superior derecha. Si pasan 30 minutos sin actividad, el sistema la cierra solo.', 'Cerrar sesión');
      await t.clic('button.sign-out', { navega: true });
      await pausa(1200);
    },
    async terminar(archivo) {
      await t.callar(); await pausa(800);
      const video = page.video(); await context.close();
      fs.mkdirSync(SALIDA, { recursive: true });
      const destino = path.join(SALIDA, archivo); await video.saveAs(destino); await video.delete();
      await browser.close();
      fs.rmSync(tmp, { recursive: true, force: true });
      console.log('Video guardado:', path.relative(ROOT, destino));
    },
  };
  return t;
}

// Ejecuta un guion y, si falla, deja una captura para revisar.
async function grabar(nombre, archivo, guion) {
  const t = await iniciar(nombre);
  try { await guion(t); await t.terminar(archivo); }
  catch (e) {
    await t.page.screenshot({ path: path.join(ROOT, '.local', 'tutorial-error-' + nombre + '.png') }).catch(() => {});
    console.error('Falló', nombre, 'en', t.page.url(), e.message); process.exitCode = 1;
    await t.page.context().browser().close().catch(() => {});
  }
}

module.exports = { grabar, demo, ROOT };
