/* Include before clinical scripts; never attach a token to another origin. */
(function ($) {
  'use strict';
  var name = document.querySelector('meta[name="poli-csrf-name"]');
  var token = document.querySelector('meta[name="poli-csrf-token"]');
  if (!name || !token) return;
  $.ajaxPrefilter(function (options) {
    if (new URL(options.url, window.location.href).origin !== window.location.origin) return;
    if ((options.type || 'GET').toUpperCase() !== 'POST') return;
    if (options.data instanceof FormData) options.data.set(name.content, token.content);
    else if (typeof options.data === 'string') options.data += (options.data ? '&' : '') + encodeURIComponent(name.content) + '=' + encodeURIComponent(token.content);
    else options.data = $.param($.extend({}, options.data, {[name.content]: token.content}));
  });
  $(document).ajaxError(function (_event, xhr) {
    if (xhr.status === 403 && /formulario|solicitud|action you have requested/i.test(xhr.responseText)) {
      window.alert('El formulario venció. Recarga la página antes de volver a intentarlo.');
    }
  });
})(jQuery);
