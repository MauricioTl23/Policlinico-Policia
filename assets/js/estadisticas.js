(() => {
  'use strict';
  const start=document.querySelector('#stats-desde');
  const end=document.querySelector('#stats-hasta');
  if(start&&end){const validate=()=>{end.setCustomValidity(start.value&&end.value&&start.value>end.value?'La fecha final debe ser igual o posterior a la inicial.':'');};start.addEventListener('change',validate);end.addEventListener('change',validate);}
  const print=document.querySelector('#stats-print');
  if(print)print.addEventListener('click',()=>window.print());
})();
