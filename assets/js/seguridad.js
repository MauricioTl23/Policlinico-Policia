/* Contexto y CSRF de la página renderizada; nunca enviar tokens a otro origen. */
(function ($) {
  'use strict';
  var name = document.querySelector('meta[name="poli-csrf-name"]');
  var token = document.querySelector('meta[name="poli-csrf-token"]');
  var history = document.querySelector('meta[name="poli-historial"]');
  var edition = document.querySelector('meta[name="poli-edicion"]');
  if (!name || !token) return;
  $.ajaxPrefilter(function (options) {
    if (new URL(options.url, window.location.href).origin !== window.location.origin) return;
    var context = history ? history.content : '';
    if ((options.type || 'GET').toUpperCase() !== 'POST') {
      if (context) options.headers = $.extend({}, options.headers, {'X-Poli-Historial': context});
      return;
    }
    var fields = {[name.content]: token.content, poli_historial: context, poli_edicion: edition ? edition.content : ''};
    if (options.data instanceof FormData) {
      Object.keys(fields).forEach(function (key) { options.data.set(key, fields[key]); });
    } else if (typeof options.data === 'string') {
      var data = new URLSearchParams(options.data);
      Object.keys(fields).forEach(function (key) { data.set(key, fields[key]); });
      options.data = data.toString();
    } else options.data = $.param($.extend({}, options.data, fields));
  });
  $(document).ajaxError(function (_event, xhr) {
    if (xhr.status === 409 && xhr.responseJSON && ['historial_cambiado', 'edicion_desactualizada'].indexOf(xhr.responseJSON.error) !== -1) {
      window.alert(xhr.responseJSON.message);
    } else if (xhr.status === 403 && /formulario|solicitud|action you have requested/i.test(xhr.responseText)) {
      window.alert('El formulario venció. Recarga la página antes de volver a intentarlo.');
    }
  });
})(jQuery);
