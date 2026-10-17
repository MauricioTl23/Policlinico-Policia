#!/usr/bin/env python3
"""Audit attribution, access, filters, privacy and rejected writes through real HTTP."""
from pathlib import Path
import runpy,urllib.request,http.cookiejar,json,urllib.parse,urllib.error,re,os
ROOT=Path(__file__).resolve().parent.parent
if os.environ.get('POLI_TEST_MODE')!='1':raise SystemExit('Usa ./scripts/dev.sh test para una base aislada.')
m=runpy.run_path(str(ROOT/'scripts/dev.py'),run_name='dev_module');cfg=m['settings']();sql=m['sql'];base=cfg['APP_BASE_URL'];request=m['request'];checks=[]
def check(name,ok):
 checks.append({'name':name,'passed':bool(ok)});print(('OK  ' if ok else 'FAIL ')+name,flush=True)
def client(role=None):
 c=urllib.request.build_opener(urllib.request.HTTPCookieProcessor(http.cookiejar.CookieJar()))
 if role:request(c,base,'Login/consultar',{'user':role+'@pconsultorio.test','pass':cfg['DEV_PASSWORD']})
 return c
def req(c,path,data=None):return request(c,base,path,data)
def good(code,body):return code==200 and b'data-app-shell' in body and not any(s in body for s in [b'A PHP Error',b'Fatal error',b'Database Error',b'Warning:',b'An uncaught Exception'])
def count():return int(sql(cfg,'SELECT count(*) FROM medic.bitacora'))
admin=client('admin');reception=client('recepcion');patient=None;history=None
code,body,_=req(client(),'Bitacora');check('Bitácora requiere sesión',code==200 and b'login-form' in body)
for role in ['medico','pediatra','odontologo','psicologo','enfermera','recepcion']:
 c=client(role)
 code,body,_=req(c,'Login/principal');check('Bitácora oculta para '+role,(base+'Bitacora').encode() not in body)
 for suffix in ['', '?tabla=medic.consulta_psi','?cuenta=1']:
  code,body,_=req(c,'Bitacora'+suffix);check('Bitácora bloqueada para '+role+suffix,code==403)
code,body,_=req(admin,'Bitacora');check('Consulta administrativa',good(code,body))
for query in ['desde=2026-02-30','desde=2000-01-01','desde[]=2026-01-01','tabla=public.users%27%20OR%201=1--','tabla[]=medic.paciente','operacion=DROP','cuenta=1%20OR%201=1','historial=-1','pagina=0','pagina=99999999','pagina[]=1']:
 code,body,_=req(admin,'Bitacora?'+query);check('Filtro inválido rechazado: '+query,code==400 and b'Database Error' not in body)
code,body,_=req(admin,'Bitacora',{});check('Bitácora sin acciones de escritura',code==405)
form={'ci':m['new_test_ci'](cfg),'nombre':'Paciente Traza','paterno':'Prueba','materno':'Local','tipo':'PARTICULAR','lugar':'EXTERNO','fechanac':'2000-01-01','genero':'SIN DEFINIR','civil':'SOLTERO','lugarnac':'ORURO','profesion':'PRUEBA','telefono':'','celular':'','direc':'CONTENIDO PRIVADO NO AUDITAR','sangre':''}
try:
 code,body,_=req(reception,'Paciente/crearParticular',form)
 row=sql(cfg,"SELECT p.id_paciente,h.id_historial FROM medic.paciente p JOIN medic.historial h ON h.paciente_id=p.id_paciente WHERE p.ci='"+form['ci']+"'")
 if not row:raise RuntimeError('No se creó el paciente de trazabilidad')
 patient,history=map(int,row.split('|'))
 event=json.loads(sql(cfg,"SELECT row_to_json(b) FROM medic.bitacora b WHERE tabla='medic.paciente' AND registro='"+str(patient)+"' AND operacion='INSERT' ORDER BY evento DESC LIMIT 1"))
 account=sql(cfg,"SELECT id FROM public.users WHERE email='recepcion@pconsultorio.test'")
 check('Evento atribuido a cuenta y rol reales',event['actor']['cuenta']==account and event['actor']['rol']=='Recepcion' and event['actor']['correo']=='recepcion@pconsultorio.test' and event['origen']=='WEB')
 check('Ruta y solicitud controladas por servidor',event['ruta']=='paciente/crearparticular' and bool(re.fullmatch('[a-f0-9]{32}',event['solicitud'])))
 group=sql(cfg,"SELECT count(*),count(DISTINCT actor),count(DISTINCT ruta) FROM medic.bitacora WHERE solicitud='"+event['solicitud']+"'")
 check('Paciente, historial y fichas comparten solicitud',group=='58|1|1')
 check('Evento no duplica datos personales',form['ci'] not in json.dumps(event) and form['direc'] not in json.dumps(event) and 'direccion' in event['campos'])
 req(reception,'Menu/datosPaciente/'+str(history))
 code,body,_=req(reception,'Paciente/updatePart',dict(form,idpac=str(patient),nombre='Paciente Corregido'))
 event2=json.loads(sql(cfg,"SELECT row_to_json(b) FROM medic.bitacora b WHERE tabla='medic.paciente' AND registro='"+str(patient)+"' AND operacion='UPDATE' ORDER BY evento DESC LIMIT 1"))
 check('Cambio identifica autor, campo y nueva solicitud',good(code,body) and event2['campos']==['nombre'] and event2['actor']['cuenta']==account and event2['solicitud']!=event['solicitud'])
 n=count();req(reception,'Paciente/updatePart',dict(form,idpac=str(patient),nombre='Paciente Corregido'));check('Guardar datos idénticos no añade eventos',count()==n)
 code,body,_=req(reception,'Paciente/updatePart',dict(form,idpac=str(patient),nombre='Juan 123'));check('Dato rechazado no produce evento confirmado',code==422 and count()==n)
 code,body,_=req(reception,'ConsultaM/store',{});check('Escritura prohibida no produce evento',code==403 and count()==n)
 try:
  with reception.open(base+'Paciente/updatePart',urllib.parse.urlencode(dict(form,idpac=str(patient))).encode(),timeout=20) as r:code=r.status;r.read()
 except urllib.error.HTTPError as e:code=e.code;e.read()
 check('Fallo CSRF no produce evento',code==403 and count()==n)
 for query in ['tabla=medic.paciente&cuenta='+account,'historial='+str(history),'operacion=UPDATE','pagina=999999']:
  code,body,headers=req(admin,'Bitacora?'+query);check('Filtro válido y paginación: '+query,good(code,body) and 'no-store' in headers.get('Cache-Control',''))
 code,body,_=req(admin,'Bitacora?tabla=medic.paciente&cuenta='+account)
 check('Administrador ve responsable y campos afectados',b'recepcion@pconsultorio.test' in body and b'direccion' in body and form['direc'].encode() not in body and form['ci'].encode() not in body)
 n=count();req(admin,'Bitacora');check('Consultar no cambia la bitácora',count()==n)
 # The earlier account lifecycle suite removed its temporary user; evidence persists as a snapshot.
 check('Bitácora conserva cambios de cuentas eliminadas',sql(cfg,"SELECT count(*)>0 FROM medic.bitacora b WHERE tabla='public.users' AND actor IS NOT NULL AND NOT EXISTS(SELECT 1 FROM public.users u WHERE u.id::text=b.registro)")=='t')
 check('Clave/hash nunca se almacena como valor auditado',sql(cfg,"SELECT count(*)=0 FROM medic.bitacora b WHERE row_to_json(b)::text LIKE '%$2y$%'")=='t')
finally:
 if history:
  cleanup='BEGIN;'
  for table in ['consulta_psi','consulta_o','consulta_m','consulta_signo_vital','historial_psi','responsable','odontograma','bucal','fisico','antecedente']:cleanup+='DELETE FROM medic.'+table+' WHERE fk_id_historial='+str(history)+';'
  cleanup+='DELETE FROM medic.familiar WHERE fk_id_paciente='+str(patient)+';DELETE FROM medic.historial WHERE id_historial='+str(history)+';DELETE FROM medic.paciente WHERE id_paciente='+str(patient)+';COMMIT;';sql(cfg,cleanup)
 (ROOT/'.local/pruebas-trazabilidad-http.json').write_text(json.dumps({'checks':checks,'fixture_removed':True},ensure_ascii=False,indent=2))
failed=[x for x in checks if not x['passed']];print('Trazabilidad HTTP:',len(checks),'Fallidas:',len(failed))
if failed:raise SystemExit(1)
