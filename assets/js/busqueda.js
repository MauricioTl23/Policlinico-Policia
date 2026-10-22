/* Búsqueda global: descarta respuestas y selecciones de consultas anteriores. */
(() => {
  'use strict';
  const input = document.getElementById('buscador-global');
  const list = document.getElementById('buscador-lista');
  const status = document.getElementById('buscador-estado');
  if (!input || !list || !status) return;
  const meta = name => document.querySelector('meta[name="' + name + '"]')?.content || '';
  const base = meta('poli-base-url') || '/';
  let timer = null, controller = null, items = [], active = -1, version = 0, rendered = '';
  const text = (tag, className, value) => { const el = document.createElement(tag); el.className = className; el.textContent = value; return el; };
  const open = flag => {
    list.hidden = !flag; input.setAttribute('aria-expanded', String(flag));
    if (!flag) { active = -1; input.removeAttribute('aria-activedescendant'); }
  };
  const clear = () => {
    clearTimeout(timer); if (controller) controller.abort(); version++;
    items = []; rendered = ''; list.replaceChildren(); open(false);
    input.removeAttribute('aria-busy'); status.textContent = '';
  };
  const mark = index => {
    items.forEach((li, i) => { li.classList.toggle('is-active', i === index); li.setAttribute('aria-selected', String(i === index)); });
    active = index;
    if (index >= 0) { input.setAttribute('aria-activedescendant', items[index].id); items[index].scrollIntoView({ block: 'nearest' }); }
  };
  const render = (rows, query) => {
    list.replaceChildren(); items = []; active = -1; input.removeAttribute('aria-activedescendant'); rendered = query;
    rows.forEach(row => {
      const url = new URL(row.url, window.location.href);
      if (url.origin !== window.location.origin) return;
      const li = document.createElement('li'); li.id = 'buscador-op-' + items.length;
      li.setAttribute('role', 'option'); li.setAttribute('aria-selected', 'false');
      const a = document.createElement('a'); a.href = url.href; a.tabIndex = -1;
      a.append(text('strong', 'search-name', row.nombre || '(sin nombre)'));
      a.append(text('span', 'search-meta', (row.ci ? 'CI ' + row.ci : 'Sin CI') + ' · Historial ' + row.codigo));
      a.append(text('span', 'search-type', row.tipo));
      li.append(a); list.append(li); items.push(li);
    });
    if (!items.length) {
      const li = text('li', 'search-empty', ''); li.setAttribute('role', 'presentation');
      li.append(text('p', '', 'No encontramos pacientes con «' + query + '». Comprueba el CI antes de registrar otra ficha.'));
      const nav = text('p', 'search-new', '');
      [['Paciente/nuevoAsegurado', 'Nuevo asegurado'], ['Paciente/nuevoBeneficiario', 'Nuevo beneficiario'], ['Paciente/listaparticular', 'Particulares']].forEach(([path, label]) => {
        const a = text('a', '', label); a.href = base + path; nav.append(a);
      });
      li.append(nav); list.append(li);
    }
    open(true); status.textContent = items.length ? items.length + (items.length === 1 ? ' resultado' : ' resultados') : 'Sin resultados';
  };
  const search = async (query, requestVersion) => {
    controller = new AbortController(); input.setAttribute('aria-busy', 'true'); status.textContent = 'Buscando pacientes…';
    try {
      const body = new URLSearchParams({ [meta('poli-csrf-name')]: meta('poli-csrf-token'), q: query });
      const response = await fetch(base + 'Paciente/buscar', { method: 'POST', credentials: 'same-origin', signal: controller.signal,
        headers: { 'Content-Type': 'application/x-www-form-urlencoded', 'X-Requested-With': 'XMLHttpRequest' }, body });
      if (!response.ok || response.redirected) throw new Error('respuesta');
      const data = await response.json();
      if (!Array.isArray(data.resultados)) throw new Error('respuesta');
      if (requestVersion === version && input.value.trim() === query) render(data.resultados, query);
    } catch (error) {
      if (requestVersion !== version || error.name === 'AbortError') return;
      list.replaceChildren(); items = [];
      const li = text('li', 'search-empty', 'No pudimos completar la búsqueda. Revisa la conexión o recarga la página e inténtalo de nuevo.');
      li.setAttribute('role', 'presentation'); list.append(li); open(true);
      status.textContent = li.textContent;
    } finally { if (requestVersion === version) input.removeAttribute('aria-busy'); }
  };
  const schedule = () => {
    clear(); const query = input.value.trim();
    if (query.length < 2) return;
    const requestVersion = version; timer = setTimeout(() => search(query, requestVersion), 250);
  };
  input.addEventListener('input', schedule);
  input.addEventListener('keydown', event => {
    const current = !list.hidden && rendered === input.value.trim();
    if (current && event.key === 'ArrowDown' && items.length) { event.preventDefault(); mark((active + 1) % items.length); }
    else if (current && event.key === 'ArrowUp' && items.length) { event.preventDefault(); mark(active < 0 ? items.length - 1 : (active - 1 + items.length) % items.length); }
    else if (current && event.key === 'Enter') {
      const target = items[active >= 0 ? active : (items.length === 1 ? 0 : -1)];
      if (target) { event.preventDefault(); window.location.href = target.querySelector('a').href; }
    } else if (event.key === 'Escape') { event.preventDefault(); clear(); }
  });
  input.addEventListener('focus', () => { if (rendered === input.value.trim() && items.length) open(true); else schedule(); });
  document.addEventListener('click', event => { if (!event.target.closest('.global-search')) clear(); });
  document.addEventListener('keydown', event => {
    if (event.key !== '/' || event.ctrlKey || event.metaKey || event.altKey) return;
    const el = document.activeElement;
    if (['INPUT', 'TEXTAREA', 'SELECT'].includes(el?.tagName) || el?.isContentEditable) return;
    event.preventDefault(); input.focus(); input.select();
  });
})();
