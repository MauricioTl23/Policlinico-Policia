(() => {
  'use strict';
  const node=document.getElementById('entrada-reglas');
  if(!node) return;
  const profiles=JSON.parse(node.textContent);
  const today=new Intl.DateTimeFormat('en-CA',{timeZone:'America/La_Paz',year:'numeric',month:'2-digit',day:'2-digit'}).format(new Date());
  const routeOf=form=>{
    const parts=new URL(form.action||location.href,location.href).pathname.toLowerCase().split('/').filter(Boolean);
    for(let i=0;i<parts.length-1;i++){const route=parts[i]+'/'+parts[i+1];if(profiles[route])return route;}
    return '';
  };
  const titleName=value=>value.trim().replace(/\s+/gu,' ').replace(/\p{L}[\p{L}\p{M}]*/gu,word=>{
    if(/^\p{Lu}/u.test(word)&&/\p{Ll}/u.test(word))return word;
    return word.charAt(0).toLocaleUpperCase('es')+word.slice(1).toLocaleLowerCase('es');
  }).split(' ').map((word,i)=>i&&['de','del','la','las','los','y'].includes(word.toLocaleLowerCase('es'))?word.toLocaleLowerCase('es'):word).join(' ');
  const normalize=(value,r)=>{
    value=value.normalize('NFC').trim().replace(/\r\n?/g,'\n');
    if(r.type==='name')value=titleName(value);
    if(['ci','code'].includes(r.type))value=value.replace(/[ \t]+/g,' ').toLocaleUpperCase('es');
    if(r.type==='choice')value=r.options.find(option=>option.toLocaleUpperCase('es')===value.toLocaleUpperCase('es'))||value;
    if(r.type==='email')value=value.toLowerCase();
    if(r.type==='pressure')value=value.replace(/\s*\/\s*/g,'/');
    if(r.type==='number')value=value.replace(',','.');
    return value;
  };
  const message=(raw,r,required)=>{
    if(/[\u0000-\u0008\u000b\u000c\u000e-\u001f\u007f]|\p{Cf}/u.test(raw))return 'Hay caracteres no permitidos.';
    const value=normalize(raw,r);
    if(!value)return required?'Completa este campo.':'';
    if(!['number','id'].includes(r.type)&&[...value].length>(r.max||2000))return `Usa hasta ${r.max||2000} caracteres.`;
    switch(r.type){
      case 'name': return /^\p{L}[\p{L}\p{M}]*(?:[ '\u2019-]\p{L}[\p{L}\p{M}]*)*$/u.test(value)?'':'Usa solo letras, espacios, apóstrofes o guiones. Ejemplo: Juan Manuel.';
      case 'ci':return /^[0-9]+(?:-[0-9]+[A-Z])?$/.test(value)?'':'Usa un CI numérico; el complemento opcional va con guion. Ejemplo: 1234567-1A.';
      case 'phone':{
        const n=value.replace(/\D/g,'').length;
        return value==='0'||(/^\+?[0-9 ()-]+$/.test(value)&&n>=7&&n<=15&&(value.match(/\(/g)||[]).length===(value.match(/\)/g)||[]).length&&(value.match(/\(/g)||[]).length<=1)?'':'Usa entre 7 y 15 dígitos. Puedes incluir + al inicio. Déjalo vacío si no se conoce.';
      }
      case 'number':{
        const regex=r.precision?new RegExp('^\\d+(?:[.,]\\d{1,'+r.precision+'})?$'):/^\d+$/;
        return regex.test(raw.trim())&&Number.isFinite(Number(value))&&Number(value)>=r.min&&Number(value)<=r.max?'':`Ingresa ${r.integer?'un entero':'un número de hasta '+r.precision+' decimales'} entre ${r.min} y ${r.max}.`;
      }
      case 'id':return /^\d{1,10}$/.test(value)&&Number(value)>0&&Number(value)<=2147483647?'':'Selecciona un registro válido.';
      case 'date':{
        const d=new Date(value+'T12:00:00Z');
        return /^\d{4}-\d{2}-\d{2}$/.test(value)&&Number.isFinite(d.getTime())&&d.toISOString().slice(0,10)===value&&value>='0001-01-01'&&(!r.past||value<=today)?'':'Selecciona una fecha real que no esté en el futuro.';
      }
      case 'time':return /^(?:[01]\d|2[0-3]):[0-5]\d$/.test(value)?'':'Usa una hora válida; por ejemplo 09:30.';
      case 'pressure':return /^\d{1,3}\/\d{1,3}$/.test(value)?'':'Usa el formato 120/80, sin escribir mmHg.';
      case 'choice':return r.options.includes(value)?'':'Selecciona una opción disponible.';
      case 'code':return /^[A-Z0-9][A-Z0-9.\-]*$/.test(value)?'':'Revisa el código CIE-10.';
      default:return '';
    }
  };
  let serial=0;
  document.querySelectorAll('form').forEach(form=>{
    const route=routeOf(form),profile=profiles[route];
    if(!profile)return;
    const fields=[...form.elements].filter(el=>el.name&&profile.fields[el.name]&&!el.disabled&&!['submit','button','radio'].includes(el.type));
    // Measurements shown inside consultation forms are references; their own forms handle edits.
    if(/^(consultam|consultao)\//.test(route)){[...form.elements].forEach(el=>{if(/^(talla|peso|temp|fc|pa|fr|imc)[23]?$/.test(el.name)&&!profile.fields[el.name])el.readOnly=true;});}
    form.noValidate=true;
    const feedback=new Map();
    fields.forEach(el=>{
      const r=profile.fields[el.name];
      if(!profile.delegate){el.required=profile.required.includes(el.name);el.labels?.forEach(label=>label.classList.toggle('field-required',el.required));}
      if(r.type==='name'){el.dataset.entradaName='true';el.removeAttribute('pattern');el.autocapitalize='words';}
      if(['name','ci','phone','text','code','email'].includes(r.type))el.maxLength=r.max||2000;
      if(r.type==='date'){el.type='date';if(r.past)el.max=today;}
      if(r.type==='time')el.type='time';
      if(r.type==='ci'&&el.type!=='hidden'){el.placeholder='1234567 o 1234567-1A';el.title='Número de CI y complemento opcional con guion, como 1234567-1A.';}
      if(r.type==='phone'){el.type='tel';el.inputMode='tel';el.removeAttribute('min');el.removeAttribute('max');el.removeAttribute('pattern');}
      if(r.type==='number'){
        // A text decimal input accepts either decimal separator without number-input rounding.
        el.type='text';el.inputMode=r.integer?'numeric':'decimal';el.removeAttribute('pattern');
        el.title=`Entre ${r.min} y ${r.max}. 0 indica sin medición.`;
      }
      if(r.type==='pressure')el.removeAttribute('pattern');
      if(el.type!=='hidden'){
        const note=document.createElement('small');note.className='entrada-feedback';note.id='entrada-error-'+(++serial);note.hidden=true;note.setAttribute('aria-live','polite');el.after(note);feedback.set(el,note);
        el.setAttribute('aria-describedby',[el.getAttribute('aria-describedby'),note.id].filter(Boolean).join(' '));
        if(r.type==='name'){const hint=document.createElement('small');hint.className='entrada-hint';hint.textContent='Solo letras. Ejemplo: Juan Manuel o María José.';note.after(hint);}
      }
    });
    const validate=(el,format=false)=>{
      const r=profile.fields[el.name];
      const error=message(el.value,r,el.required);
      if(format&&!error&&el.type!=='hidden'&&!el.readOnly)el.value=normalize(el.value,r);
      el.setCustomValidity(error);el.setAttribute('aria-invalid',String(Boolean(error)));el.classList.toggle('entrada-invalid',Boolean(error));
      const note=feedback.get(el);if(note){note.textContent=error;note.hidden=!error;}
      return error;
    };
    fields.forEach(el=>{
      el.addEventListener('input',()=>validate(el));
      el.addEventListener('change',()=>validate(el));
      el.addEventListener('blur',()=>validate(el,true));
    });
    form.addEventListener('submit',event=>{
      let first=null;
      fields.forEach(el=>{if(validate(el,true)&&!first)first=el;});
      const passwords=[...form.elements].filter(el=>el.type==='password'&&!el.disabled);
      passwords.forEach(el=>{el.setCustomValidity('');if(!el.checkValidity()&&!first)first=el;});
      const pw=form.elements.namedItem('password'),confirm=form.elements.namedItem('password_confirm');
      if(pw&&confirm&&pw.value!==confirm.value){confirm.setCustomValidity('Las contraseñas no coinciden.');first=first||confirm;}
      // Also respect email and other native rules that do not have a custom validator.
      [...form.elements].forEach(el=>{if(el.willValidate&&!el.checkValidity()&&!first)first=el;});
      if(first){event.preventDefault();event.stopImmediatePropagation();if(first.type==='hidden'){alert('Selecciona un registro válido antes de guardar.');}else{first.focus();first.reportValidity();}}
    },true);
  });
  document.querySelector('[data-volver-formulario]')?.addEventListener('click',()=>history.back());
})();
