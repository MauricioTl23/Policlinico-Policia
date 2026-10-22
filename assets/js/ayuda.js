/* Filtro de la ayuda: muestra solo las tareas que coinciden y abre las coincidencias. */
(() => {
  'use strict';
  const filtro = document.getElementById('ayuda-filtro');
  if (!filtro) return;
  const plegar = t => t.toLowerCase().normalize('NFD').replace(/[̀-ͯ]/g, '');
  const tareas = [...document.querySelectorAll('.help-task')];
  const secciones = [...document.querySelectorAll('.help-section')];
  const vacio = document.getElementById('ayuda-vacio');
  filtro.addEventListener('input', () => {
    const q = plegar(filtro.value.trim());
    let visibles = 0;
    tareas.forEach(t => {
      const coincide = !q || plegar(t.textContent).includes(q);
      t.hidden = !coincide; if (coincide) visibles++;
      t.open = !!q && coincide;
    });
    secciones.forEach(s => { s.hidden = !!q && !s.querySelector('.help-task:not([hidden])'); });
    vacio.hidden = !q || visibles > 0;
  });
})();
