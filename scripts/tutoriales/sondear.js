// Herramienta de desarrollo: entra con un rol y lista los campos, botones y enlaces de una pantalla.
// Uso: node sondear.js <usuario> <ruta> [<ruta> ...]
const { chromium } = require('playwright-core');
const fs = require('fs'); const path = require('path');
const demo = JSON.parse(fs.readFileSync(path.join(__dirname, '../../.local/tutoriales-demo.json'), 'utf8'));
(async () => {
  const [user, ...rutas] = process.argv.slice(2);
  const browser = await chromium.launch({ channel: 'chrome', headless: true });
  const page = await browser.newPage({ viewport: { width: 1280, height: 720 } }); page.setDefaultTimeout(8000);
  await page.goto(demo.url);
  await page.fill('#user', user + '@pconsultorio.test'); await page.fill('#pass', demo.password);
  await Promise.all([page.waitForLoadState('networkidle'), page.click('.login-submit')]);
  for (const ruta of rutas) {
    if (ruta.startsWith('shot:')) { await page.screenshot({ path: ruta.slice(5) }); console.log('captura', ruta.slice(5)); continue; }
    if (ruta.startsWith('click:')) { await page.click(ruta.slice(6)); await page.waitForLoadState('networkidle'); continue; }
    await page.goto(demo.url + ruta); await page.waitForLoadState('networkidle');
    console.log('\n===', ruta, '->', page.url(), '|', await page.title());
    console.log(await page.evaluate(() => {
      const main = document.querySelector('#main-content') || document.body; const out = [];
      main.querySelectorAll('h1,h2,h3,label,input,select,textarea,button,a.btn,a').forEach(e => {
        if (e.closest('nav') ) return;
        const t = (e.innerText || e.value || '').trim().replace(/\s+/g, ' ').slice(0, 70);
        if (/^H/.test(e.tagName)) out.push('# ' + t);
        else if (e.tagName === 'LABEL') out.push('label: ' + t + (e.htmlFor ? ' ->#' + e.htmlFor : ''));
        else if (['INPUT', 'SELECT', 'TEXTAREA'].includes(e.tagName)) { if (e.type === 'hidden') return; out.push(`${e.tagName.toLowerCase()}[${e.type || ''}] name=${e.name} id=${e.id}` + (e.tagName === 'SELECT' ? ' opts=' + [...e.options].slice(0, 6).map(o => o.value + ':' + o.text).join('|') : '') + (e.required ? ' *' : '')); }
        else out.push(e.tagName.toLowerCase() + ': ' + t + (e.getAttribute('href') ? ' href=' + e.getAttribute('href') : '') + (e.getAttribute('onclick') ? ' onclick' : ''));
      });
      return out.join('\n');
    }));
  }
  await browser.close();
})().catch(e => { console.error(e); process.exit(1); });
