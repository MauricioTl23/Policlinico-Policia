/* Cierre de sesión por inactividad: avisa antes, permite continuar y mantiene viva la sesión mientras se trabaja. */
(() => {
  'use strict';
  const meta = name => { const el = document.querySelector('meta[name="' + name + '"]'); return el ? el.content : ''; };
  const minutes = parseInt(meta('poli-session-minutes'), 10);
  if (!minutes) return;
  const total = minutes * 60;                                   // segundos de inactividad permitidos
  const aviso = Math.min(120, Math.max(15, Math.floor(total * 0.3)));
  const base = meta('poli-base-url') || '/';
  const pingEvery = Math.min(300, Math.floor(total / 3)) * 1000;
  let last = Date.now(), lastPing = Date.now(), overlay = null, tick = null, lastMove = 0;

  const csrf = () => encodeURIComponent(meta('poli-csrf-name')) + '=' + encodeURIComponent(meta('poli-csrf-token'));
  const logout = () => {
    const form = document.createElement('form');
    form.method = 'post'; form.action = base + 'Login/salir';
    [[meta('poli-csrf-name'), meta('poli-csrf-token')], ['motivo', 'inactividad']].forEach(([n, v]) => {
      const input = document.createElement('input'); input.type = 'hidden'; input.name = n; input.value = v; form.appendChild(input);
    });
    document.body.appendChild(form); form.submit();
  };
  const ping = () => {
    lastPing = Date.now();
    return fetch(base + 'Login/mantener', {
      method: 'POST', credentials: 'same-origin',
      headers: { 'Content-Type': 'application/x-www-form-urlencoded', 'X-Requested-With': 'XMLHttpRequest' }, body: csrf()
    }).then(r => { if (r.status === 401 || r.status === 403) logout(); }).catch(() => {});
  };
  const close = () => { if (overlay) { overlay.remove(); overlay = null; } };
  const open = () => {
    overlay = document.createElement('div');
    overlay.className = 'idle-overlay'; overlay.setAttribute('role', 'alertdialog'); overlay.setAttribute('aria-modal', 'true'); overlay.setAttribute('aria-labelledby', 'idle-title');
    overlay.innerHTML = '<div class="idle-box"><span class="idle-icon" aria-hidden="true"><i class="far fa-clock"></i></span><h2 id="idle-title">¿Sigues ahí?</h2>' +
      '<p>Por seguridad, tu sesión se cerrará por inactividad en <strong id="idle-count"></strong>.</p>' +
      '<div class="idle-actions"><button type="button" class="btn btn-primary" id="idle-stay">Seguir trabajando</button><button type="button" class="btn btn-light" id="idle-out">Cerrar sesión</button></div></div>';
    document.body.appendChild(overlay);
    overlay.querySelector('#idle-stay').addEventListener('click', () => { last = Date.now(); close(); ping(); });
    overlay.querySelector('#idle-out').addEventListener('click', logout);
    overlay.querySelector('#idle-stay').focus();
  };
  const format = s => s >= 60 ? Math.floor(s / 60) + ' min ' + (s % 60) + ' s' : s + ' s';

  const activity = () => {
    const now = Date.now();
    if (overlay || now - lastMove < 1000) return;                 // durante el aviso solo cuentan sus botones
    lastMove = now; last = now;
    if (now - lastPing > pingEvery) ping();
  };
  ['mousemove', 'keydown', 'click', 'scroll', 'touchstart', 'input'].forEach(e => document.addEventListener(e, activity, { passive: true, capture: true }));

  tick = setInterval(() => {
    const idle = Math.floor((Date.now() - last) / 1000);
    const left = total - idle;
    if (left <= 0) { clearInterval(tick); logout(); return; }
    if (left <= aviso) {
      if (!overlay) open();
      const count = overlay && overlay.querySelector('#idle-count'); if (count) count.textContent = format(left);
    }
  }, 1000);
})();
