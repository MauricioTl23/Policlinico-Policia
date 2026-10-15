(() => {
  'use strict';
  const button = document.querySelector('.password-toggle');
  const input = document.querySelector('#pass');
  if (button && input) button.addEventListener('click', () => {
    const show = input.type === 'password';
    input.type = show ? 'text' : 'password';
    button.setAttribute('aria-pressed', String(show));
    button.setAttribute('aria-label', show ? 'Ocultar contraseña' : 'Mostrar contraseña');
    button.innerHTML = '<i class="far fa-' + (show ? 'eye-slash' : 'eye') + '" aria-hidden="true"></i>';
  });
})();
