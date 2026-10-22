#!/usr/bin/env python3
"""Security regression against disposable patients; never alters original clinical records."""
from pathlib import Path
import runpy,urllib.request,urllib.parse,urllib.error,http.cookiejar,json,re,datetime,html
ROOT=Path(__file__).resolve().parent.parent
m=runpy.run_path(str(ROOT/'scripts/dev.py'),run_name='dev_module');cfg=m['settings']();base=cfg['APP_BASE_URL'];request=m['request'];sql=m['sql']
checks=[];fixtures=[]
def check(name,ok):checks.append({'name':name,'passed':bool(ok)});print(('OK  ' if ok else 'FAIL ')+name,flush=True)
def client(role='admin'):
 c=urllib.request.build_opener(urllib.request.HTTPCookieProcessor(http.cookiejar.CookieJar()));request(c,base,'Login/consultar',{'user':role+'@pconsultorio.test','pass':cfg['DEV_PASSWORD']});return c
def raw(c,path,data):
 try:
  with c.open(base+path,data=urllib.parse.urlencode(data).encode(),timeout=20) as res:return res.status,res.read(),res.headers
 except urllib.error.HTTPError as e:return e.code,e.read(),e.headers
admin=client();psych=client('psicologo');dental=client('odontologo')
try:
 for n in range(2):
  ci=m['new_test_ci'](cfg);form={'ci':ci,'nombre':'Prueba Seguridad','paterno':'Local','materno':'','tipo':'PARTICULAR','lugar':'EXTERNO','fechanac':'2000-01-01','genero':'SIN DEFINIR','civil':'SOLTERO','lugarnac':'ORURO','profesion':'PRUEBA','telefono':'','celular':'','direc':'PRUEBA','sangre':''}
  request(admin,base,'Paciente/crearParticular',form)
  row=sql(cfg,"SELECT p.id_paciente,h.id_historial FROM medic.paciente p JOIN medic.historial h ON h.paciente_id=p.id_paciente WHERE p.ci='"+ci+"'")
  if not row:raise RuntimeError('No se creó el paciente ficticio')
  pid,hid=map(int,row.split('|'));fixtures.append((pid,hid))
  request(admin,base,'Signo/storep',{'idhist':str(hid),'talla':'170','peso':'70','tempt':'36.5','fc':'80','pa':'120/80','fr':'18'})
 p1,h1=fixtures[0];p2,h2=fixtures[1]
 for c in [admin,psych,dental]:request(c,base,'Menu/datosPaciente/'+str(h1))
 sign=sql(cfg,'SELECT id_signo FROM medic.consulta_signo_vital WHERE fk_id_historial='+str(h2));tooth=sql(cfg,'SELECT min(id_odonto) FROM medic.odontograma WHERE fk_id_historial='+str(h2));cie=sql(cfg,'SELECT min(id_cie10) FROM medic.cie10');doctor=sql(cfg,"SELECT personal_id FROM public.users WHERE email='medico@pconsultorio.test'")
 medical=sql(cfg,"INSERT INTO medic.consulta_m(tipo,subjetivo,objetivo,tratamiento,resumen,fk_id_medico,fk_id_cie10,fk_id_consulta_sv,fk_id_historial,lugar) VALUES ('MEDICINA GENERAL','PRUEBA','PRUEBA','PRUEBA','PRUEBA',"+doctor+','+cie+','+sign+','+str(h2)+",'PRUEBA') RETURNING id_con_m").splitlines()[0]
 psi=sql(cfg,"INSERT INTO medic.historial_psi(resumen,fk_id_historial) VALUES ('PRUEBA',"+str(h2)+') RETURNING id_psicologia').splitlines()[0]
 # Missing, forged and array CSRF tokens are rejected before route execution.
 for path in ['Login/consultar','Login/salir','Paciente/crearParticular','Paciente/updatePart','Paciente/crearAsegurado/1','Paciente/crearBeneficiario/1','Signo/storep','Antecedente/update','Familiar/store','Responsable/update','Fisico/update','Bucal/update','Odontograma/update','ConsultaM/store','ConsultaM/storeped','ConsultaO/storeodn','ConsultaP/store','Hpsicologia/store','Usuarios/guardar','Cuenta','Informe/imp_inf_med','Impresion/prueba','ConsultaM/dato_signo']:
  code,_,_=raw(admin,path,{});check('CSRF ausente bloqueado: '+path,code==403)
 for data in [{'poli_csrf':'0'*32},{'poli_csrf[]':'0'*32}]:check('CSRF falsificado/array bloqueado',raw(admin,'Paciente/crearParticular',data)[0]==403)
 # Directory GET links and logout can no longer mutate state.
 for path in ['Paciente/crearAsegurado/1','Paciente/crearBeneficiario/1','Login/salir','Login/consultar','ConsultaM/dato_med','Odontograma/dato']:
  check('GET bloqueado: '+path,request(admin,base,path)[0]==405)
 check('Logout GET conserva sesión',b'data-app-shell' in request(admin,base,'Login/principal')[1])
 # Native token works; all rendered POST forms carry it, including logout and registration rows.
 for path in ['Paciente/listasegurado','Paciente/listabeneficiario','Paciente/listaparticular','Usuarios/nuevo','Cuenta']:
  code,body,headers=request(admin,base,path)
  forms=re.findall(rb'<form\b[^>]*method=[\'"]post[\'"][^>]*>(.*?)</form>',body,re.I|re.S)
  check('Formularios con CSRF: '+path,code==200 and forms and all(b'name="poli_csrf"' in f for f in forms))
  check('Metadatos CSRF para AJAX: '+path,b'name="poli-csrf-name"' in body and b'name="poli-csrf-token"' in body)
  check('Respuesta privada sin caché: '+path,'no-store' in headers.get('Cache-Control','') and headers.get('X-Content-Type-Options')=='nosniff')
 request(admin,base,'Menu/datosPaciente/'+str(h1))
 for c,path,data in [(admin,'ConsultaM/dato_med',{'idmed':medical}),(admin,'ConsultaM/dato_signo',{'idsigno':sign}),(dental,'ConsultaO/dato_signo',{'idsigno':sign}),(dental,'ConsultaO/dato_odonto',{'idodonto':tooth}),(dental,'Odontograma/dato',{'idodonto':tooth}),(psych,'Hpsicologia/dato_hpsi',{'idhpsi':psi})]:
  check('Lectura de otro paciente bloqueada: '+path,request(c,base,path,data)[0]==422)
 check('PDF psicológico de otro paciente bloqueado',request(psych,base,'Impresion/hojapsi/'+psi)[0]==404)
 for path in ['Impresion/datos','Impresion/fisico','Impresion/antece','Impresion/familiares','Odontograma/pieza/18']:
  c=dental if path.startswith('Odontograma') else admin;check('Método interno inaccesible: '+path,request(c,base,path)[0]==404)
 for path,data in [('ConsultaM/dato_med',{'idmed':"1 OR 1=1"}),('ConsultaM/dato_cie',{'idcie':"1;SELECT 1"}),('ConsultaM/dato_codigo',{'codigo':"' OR '1'='1"}),('Paciente/validaci',{'ci':"' OR 1=1 --"})]:
  check('Entrada SQL maliciosa rechazada: '+path,request(admin,base,path,data)[0]==422)
 # Historical stored text must remain text in tables, input attributes, textarea and reports.
 marker='<img src=x onerror=alert(98765)> & "\' prueba'
 quoted="'"+marker.replace("'","''")+"'"
 sql(cfg,'UPDATE medic.antecedente SET otro='+quoted+' WHERE fk_id_historial='+str(h1))
 sql(cfg,'UPDATE medic.responsable SET domicilio='+quoted+' WHERE fk_id_historial='+str(h1))
 sql(cfg,'UPDATE medic.consulta_m SET subjetivo='+quoted+',resumen='+quoted+' WHERE id_con_m='+medical)
 # Use clinical update to preserve dose notation and apostrophes while rendering them safely.
 aid=sql(cfg,'SELECT id_antecedente FROM medic.antecedente WHERE fk_id_historial='+str(h1))
 request(admin,base,'Antecedente')  # Abrir los datos modificados por la preparación SQL antes de editarlos.
 code,body,_=request(admin,base,'Antecedente/update',{'idant':aid,'otro':marker,'alergia':'Dosis < 5 mg; O\'Connor'})
 check('Texto clínico y apóstrofes se guardan sin perder contenido',code==200 and sql(cfg,'SELECT otro FROM medic.antecedente WHERE fk_id_historial='+str(h1))==marker)
 for path in ['Antecedente','Responsable']:
  code,body,_=request(admin,base,path);check('HTML almacenado escapado: '+path,code==200 and b'<img src=x onerror=' not in body and b'&lt;img src=x onerror=' in body)
 request(admin,base,'Menu/datosPaciente/'+str(h2));code,body,_=request(admin,base,'ConsultaM');check('HTML escapado en tabla de consulta',code==200 and b'&lt;img src=x onerror=' in body and b'<img src=x onerror=' not in body)
 ownsign=sql(cfg,'SELECT id_signo FROM medic.consulta_signo_vital WHERE fk_id_historial='+str(h2));code,body,headers=request(admin,base,'ConsultaM/dato_signo',{'idsigno':ownsign});check('AJAX válido usa JSON y token',code==200 and headers.get('Content-Type','').startswith('application/json') and int(json.loads(body)['id_signo'])==int(ownsign))
 # Without a selected history a record identifier is insufficient for updates.
 fresh=client();rid=sql(cfg,'SELECT id_signo FROM medic.consulta_signo_vital WHERE fk_id_historial='+str(h2));before=sql(cfg,'SELECT peso FROM medic.consulta_signo_vital WHERE id_signo='+rid)
 request(fresh,base,'Signo/update',{'idsigno':rid,'talla':'150','peso':'99','tempt':'36','fc':'80','pa':'120/80','fr':'18'})
 check('Editar signos sin contexto no modifica otro historial',sql(cfg,'SELECT peso FROM medic.consulta_signo_vital WHERE id_signo='+rid)==before)
finally:
 for pid,hid in fixtures:
  cleanup='BEGIN;'
  for table in ['consulta_psi','consulta_o','consulta_m','consulta_signo_vital','historial_psi','responsable','odontograma','bucal','fisico','antecedente']:cleanup+='DELETE FROM medic.'+table+' WHERE fk_id_historial='+str(hid)+';'
  cleanup+='DELETE FROM medic.familiar WHERE fk_id_paciente='+str(pid)+';DELETE FROM medic.historial WHERE id_historial='+str(hid)+';DELETE FROM medic.paciente WHERE id_paciente='+str(pid)+';COMMIT;';sql(cfg,cleanup)
 (ROOT/'.local/pruebas-seguridad.json').write_text(json.dumps({'checks':checks,'fixtures_removed':True},ensure_ascii=False,indent=2))
failed=[x for x in checks if not x['passed']];print('Seguridad HTTP:',len(checks),'Fallidas:',len(failed))
if failed:raise SystemExit(1)
