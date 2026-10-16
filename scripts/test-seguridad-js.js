const fs=require('fs'),vm=require('vm'),assert=require('assert');
let prefilter; const nodes={'poli-csrf-name':{content:'poli_csrf'},'poli-csrf-token':{content:'token prueba'}};
const jq=()=>({ajaxError(){}});jq.ajaxPrefilter=fn=>prefilter=fn;jq.extend=Object.assign;jq.param=x=>new URLSearchParams(x).toString();
vm.runInNewContext(fs.readFileSync(require('path').join(__dirname,'../assets/js/seguridad.js'),'utf8'),{jQuery:jq,document:{querySelector:s=>nodes[s.match(/name="([^"]+)"/)[1]]},window:{location:{href:'http://localhost/ConsultaM',origin:'http://localhost'}},URL,FormData});
for(const data of [undefined,'', 'subjet=5%20mg&objet=sin%20dolor',{peso:'70'}]) {const x={url:'/ConsultaM/store',type:'POST',data};prefilter(x);assert.equal(typeof x.data,'string');assert.equal(new URLSearchParams(x.data).get('poli_csrf'),'token prueba');}
const external={url:'https://otro.example/consulta',type:'POST',data:'x=1'};prefilter(external);assert.equal(external.data,'x=1');
const get={url:'/ConsultaM',type:'GET',data:'x=1'};prefilter(get);assert.equal(get.data,'x=1');
const fd=new FormData();fd.set('peso','70');const multi={url:'/ConsultaM/store',type:'POST',data:fd};prefilter(multi);assert.equal(fd.get('poli_csrf'),'token prueba');assert.equal(fd.get('peso'),'70');
console.log('7 comprobaciones de envío CSRF en JavaScript correctas.');
