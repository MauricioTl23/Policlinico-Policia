/* El navegador nunca debe abrir un resultado de otra consulta. Sin dependencias externas. */
const {readFileSync} = require('node:fs');
const {resolve} = require('node:path');
const vm = require('node:vm');
const assert = require('node:assert/strict');
const source = readFileSync(resolve(__dirname,'../assets/js/busqueda.js'),'utf8');
class Element {
  constructor(tag='DIV') { this.tagName=tag.toUpperCase(); this.children=[]; this.attrs={}; this.events={}; this.value=''; this.hidden=true; this.textContent=''; this.classList={toggle(){}}; }
  append(...els){this.children.push(...els);}
  replaceChildren(){this.children=[];}
  setAttribute(k,v){this.attrs[k]=v;}
  removeAttribute(k){delete this.attrs[k];}
  addEventListener(k,f){this.events[k]=f;}
  querySelector(tag){return this.children.find(c=>c.tagName===tag.toUpperCase());}
  scrollIntoView(){} focus(){} select(){}
}
function setup(){
 const input=new Element('input'),list=new Element('ul'),status=new Element(),requests=[],timers=new Map();let serial=0;
 const document={getElementById:id=>({'buscador-global':input,'buscador-lista':list,'buscador-estado':status}[id]),createElement:t=>new Element(t),querySelector:q=>({content:q.includes('base-url')?'http://local/':q.includes('csrf-name')?'poli_csrf':'token'}),addEventListener(){}};
 const location={href:'http://local/Login/principal',origin:'http://local'};
 vm.runInNewContext(source,{document,window:{location},URL,URLSearchParams,AbortController,setTimeout:f=>{timers.set(++serial,f);return serial;},clearTimeout:id=>timers.delete(id),fetch:(url,options)=>new Promise((resolve,reject)=>requests.push({url,options,resolve,reject}))});
 return {input,list,status,requests,location,type(q){input.value=q;input.events.input();},flush(){const f=[...timers.values()];timers.clear();f.forEach(fn=>fn());},key(key){input.events.keydown({key,preventDefault(){}});}};
}
const tick=()=>new Promise(r=>setImmediate(r));
const result=(r,nombre='Paciente',url='http://local/Menu/datosPaciente/1')=>r.resolve({ok:true,redirected:false,json:async()=>({resultados:[{nombre,url,ci:'12345',codigo:'P1',tipo:'Particular'}]})});
const checks=[];const check=(name,fn)=>{fn();checks.push(name);console.log('OK  '+name);};
(async()=>{
 let h=setup();h.type('Juan');h.flush();result(h.requests[0]);await tick();
 check('La búsqueda envía POST con CSRF y credenciales locales',()=>{assert.equal(h.requests[0].options.method,'POST');assert.equal(h.requests[0].options.body.get('poli_csrf'),'token');assert.equal(h.requests[0].options.credentials,'same-origin');});
 h.type('Maria');h.key('Enter');check('Cambiar el texto impide abrir el paciente anterior',()=>{assert.equal(h.location.href,'http://local/Login/principal');assert.equal(h.list.hidden,true);});
 h.flush();result(h.requests[1],'María');await tick();h.key('ArrowDown');h.key('Enter');check('Enter abre únicamente un resultado de la consulta actual',()=>assert.equal(h.location.href,'http://local/Menu/datosPaciente/1'));
 h=setup();h.type('Ana');h.flush();h.type('Luis');h.flush();result(h.requests[1],'Luis');await tick();result(h.requests[0],'Ana');await tick();check('Una respuesta antigua no reemplaza los resultados actuales',()=>assert.equal(h.list.children[0].children[0].children[0].textContent,'Luis'));
 h=setup();h.type('Ana');h.flush();h.key('Escape');result(h.requests[0]);await tick();check('Escape cancela la consulta pendiente y cierra los resultados',()=>assert.equal(h.list.hidden,true));
 h=setup();h.type('Ana');h.flush();h.type('');result(h.requests[0]);await tick();check('Vaciar el campo elimina la selección y las respuestas pendientes',()=>{assert.equal(h.list.hidden,true);assert.equal(h.input.attrs['aria-activedescendant'],undefined);});
 h=setup();h.type('Ana');h.flush();h.requests[0].reject(new Error('red'));await tick();check('Los fallos de conexión se anuncian al usuario',()=>assert.match(h.status.textContent,/No pudimos completar/));
 h=setup();h.type('<img>');h.flush();result(h.requests[0],'<img src=x onerror=alert(1)>');await tick();check('Los nombres se muestran como texto sin interpretar HTML',()=>assert.equal(h.list.children[0].children[0].children[0].textContent,'<img src=x onerror=alert(1)>'));
 h=setup();h.type('Ana');h.flush();result(h.requests[0],'Ana','javascript:alert(1)');await tick();h.key('Enter');check('Un enlace de otro origen o javascript no permite navegar',()=>assert.equal(h.location.href,'http://local/Login/principal'));
 console.log('Búsqueda JS: '+checks.length+' correctas.');
})().catch(e=>{console.error(e);process.exitCode=1;});
