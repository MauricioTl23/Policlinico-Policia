/* Modo claro/oscuro: se aplica antes de pintar la página para evitar parpadeos. */
(function () {
  'use strict';
  var KEY = 'poli-tema';
  var root = document.documentElement;
  var colors = { light: '#123a24', dark: '#0a1a11' };
  function stored() { try { return localStorage.getItem(KEY); } catch (e) { return null; } }
  function preferred() {
    var saved = stored();
    if (saved === 'light' || saved === 'dark') return saved;
    return window.matchMedia && window.matchMedia('(prefers-color-scheme: dark)').matches ? 'dark' : 'light';
  }
  function apply(theme) {
    root.setAttribute('data-theme', theme);
    var meta = document.querySelector('meta[name="theme-color"]');
    if (meta) meta.setAttribute('content', colors[theme]);
    var buttons = document.querySelectorAll('[data-theme-toggle]');
    for (var i = 0; i < buttons.length; i++) {
      var dark = theme === 'dark';
      buttons[i].setAttribute('aria-pressed', String(dark));
      buttons[i].setAttribute('aria-label', dark ? 'Cambiar a modo claro' : 'Cambiar a modo oscuro');
      buttons[i].setAttribute('title', dark ? 'Modo claro' : 'Modo oscuro');
    }
  }
  apply(preferred());
  document.addEventListener('DOMContentLoaded', function () {
    apply(root.getAttribute('data-theme') || preferred());
    document.addEventListener('click', function (event) {
      var button = event.target.closest && event.target.closest('[data-theme-toggle]');
      if (!button) return;
      var next = root.getAttribute('data-theme') === 'dark' ? 'light' : 'dark';
      try { localStorage.setItem(KEY, next); } catch (e) { /* sin almacenamiento: solo esta página */ }
      apply(next);
    });
  });
})();
