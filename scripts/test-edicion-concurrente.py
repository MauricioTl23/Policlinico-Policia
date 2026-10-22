#!/usr/bin/env python3
"""Ediciones obsoletas y simultáneas: HTTP por rol y carrera real con dos conexiones PostgreSQL."""
from pathlib import Path
import os,runpy,json,urllib.request,http.cookiejar,subprocess,datetime,concurrent.futures
if os.environ.get('POLI_TEST_MODE')!='1':raise SystemExit('Usa ./scripts/dev.sh test: requiere una base aislada.')
ROOT=Path(__file__).resolve().parent.parent;m=runpy.run_path(str(ROOT/'scripts/dev.py'),run_name='dev_module');cfg=m['settings']();sql=m['sql'];base=cfg['APP_BASE_URL'];request=m['request'];checks=[]
def check(name,ok):checks.append({'name':name,'passed':bool(ok)});print(('OK  ' if ok else 'FAIL ')+name,flush=True)
def session(role):
 c=urllib.request.build_opener(urllib.request.HTTPCookieProcessor(http.cookiejar.CookieJar()));request(c,base,'Login/consultar',{'user':role+'@pconsultorio.test','pass':cfg['DEV_PASSWORD']});return c
req=lambda c,path,data=None:request(c,base,path,data)
q=lambda query:sql(cfg,query)
admin=session('admin');ci=m['new_test_ci'](cfg)
patient={'ci':ci,'nombre':'Paciente Concurrencia','paterno':'Prueba','materno':'Local','tipo':'PARTICULAR','lugar':'EXTERNO','fechanac':'1990-01-01','genero':'MASCULINO','civil':'SOLTERO','lugarnac':'ORURO','profesion':'','telefono':'','celular':'','direc':'','sangre':''}
req(admin,'Paciente/crearParticular',patient)
pid,hid=q("SELECT p.id_paciente||'|'||h.id_historial FROM medic.paciente p JOIN medic.historial h ON h.paciente_id=p.id_paciente WHERE p.ci='"+ci+"'").split('|')
def abrir(c,h=hid,page=None):
 req(c,'Menu/datosPaciente/'+str(h))
 if page:req(c,page)
 return c.poli_edicion
abrir(admin);req(admin,'Signo/storep',{'idhist':hid,'talla':'160','peso':'60','tempt':'36.5','fc':'80','pa':'120/80','fr':'18'})
sign=q('SELECT min(id_signo) FROM medic.consulta_signo_vital WHERE fk_id_historial='+hid);cie=q('SELECT min(id_cie10) FROM medic.cie10');tooth=q('SELECT min(id_odonto) FROM medic.odontograma WHERE fk_id_historial='+hid)
medical={'subjet':'Prueba','objet':'Prueba','trata':'Prueba','resumen':'Prueba','cie10':cie,'idsigno':sign}
for path in ['ConsultaM/store','ConsultaM/storeped']:abrir(admin);req(admin,path,medical)
od=session('odontologo');abrir(od);req(od,'ConsultaO/storeodn',{'diag':'Prueba','trata':'Prueba','resumen':'Prueba','idodonto':tooth,'cie10':cie,'idsigno':sign})
psy=session('psicologo');abrir(psy);req(psy,'ConsultaP/store',{'fecha':datetime.date.today().isoformat(),'hora':'10:00','actividad':'EVALUACION','nivel':'INDIVIDUAL','obser':'Original','cie10':cie})
req(psy,'Hpsicologia/store',{'resumen':'Original'})
abrir(admin);req(admin,'Familiar/store',{'nombre':'Familiar Prueba','paterno':'Prueba','materno':'Local','parentesco':'HERMANO','fechanac':'1990-01-01','civil':'SOLTERO','ocupacion':'','telefono':'','direccion':''})
ids={'idpac':pid,'cie102':cie,'idodont':tooth,'idodonto2':tooth,'idsigno':sign,'idsigno3':sign}
for field,table,pk in [('idant','antecedente','id_antecedente'),('idfis','fisico','id_fisico'),('idbucal','bucal','id_bucal'),('idres','responsable','id_responsable'),('idpsi','consulta_psi','id_cons_psi'),('idhpsi','historial_psi','id_psicologia'),('idodn2','consulta_o','id_consulta_o')]:ids[field]=q('SELECT min('+pk+') FROM medic.'+table+' WHERE fk_id_historial='+hid)
ids['idfam']=q('SELECT min(id_familiar) FROM medic.familiar WHERE fk_id_paciente='+pid)
med=q("SELECT id_con_m FROM medic.consulta_m WHERE fk_id_historial="+hid+" AND tipo='MEDICINA GENERAL'");ped=q("SELECT id_con_m FROM medic.consulta_m WHERE fk_id_historial="+hid+" AND tipo='PEDIATRIA'")
profiles=json.loads((ROOT/'application/config/entrada.json').read_text())
def form(route):
 out={}
 for key,rule in profiles[route.lower()]['fields'].items():
  t=rule['type']
  if t=='id':out[key]=ids.get(key,'')
  elif t=='choice':out[key]=rule['options'][0]
  elif t=='date':out[key]='1990-01-01'
  elif t=='number':out[key]='36' if 'temp' in key else '70'
  elif t=='pressure':out[key]='120/80'
  elif t=='code':out[key]=''
  elif t=='phone':out[key]=''
  else:out[key]='Prueba Valida'
 return out
cases=[('psicologo','ConsultaP/update','ConsultaP','medic.consulta_psi','id_cons_psi',ids['idpsi'],{}),
 ('medico','ConsultaM/updatem','ConsultaM','medic.consulta_m','id_con_m',med,{'idmed2':med}),
 ('pediatra','ConsultaM/updateped','ConsultaM/pediatria','medic.consulta_m','id_con_m',ped,{'idmed2':ped}),
 ('odontologo','ConsultaO/updateo','ConsultaO','medic.consulta_o','id_consulta_o',ids['idodn2'],{}),
 ('psicologo','Hpsicologia/update','Hpsicologia','medic.historial_psi','id_psicologia',ids['idhpsi'],{}),
 ('medico','Antecedente/update','Antecedente','medic.antecedente','id_antecedente',ids['idant'],{}),
 ('medico','Fisico/update','Fisico','medic.fisico','id_fisico',ids['idfis'],{}),
 ('odontologo','Bucal/update','Bucal','medic.bucal','id_bucal',ids['idbucal'],{}),
 ('odontologo','Odontograma/update','Odontograma','medic.odontograma','id_odonto',tooth,{}),
 ('recepcion','Responsable/update','Responsable','medic.responsable','id_responsable',ids['idres'],{}),
 ('recepcion','Familiar/update','Familiar','medic.familiar','id_familiar',ids['idfam'],{}),
 ('enfermera','Signo/update',None,'medic.consulta_signo_vital','id_signo',sign,{}),
 ('medico','ConsultaM/updatesv','ConsultaM','medic.consulta_signo_vital','id_signo',sign,{}),
 ('pediatra','ConsultaM/updatesv2','ConsultaM/pediatria','medic.consulta_signo_vital','id_signo',sign,{}),
 ('odontologo','ConsultaO/updatesv','ConsultaO','medic.consulta_signo_vital','id_signo',sign,{}),
 ('recepcion','Paciente/updatePart',None,'medic.paciente','id_paciente',pid,{})]
for role,path,page,table,pk,record,extra in cases:
 a=session(role);b=session(role);abrir(a,page=page);abrir(b,page=page);payload=form(path);payload.update(extra)
 if path=='Paciente/updatePart':payload.update(patient,idpac=pid)
 status,body,_=req(a,path,payload);check(path+': primera edición válida se guarda',status==200)
 stored=q('SELECT md5(t::text) FROM '+table+' t WHERE '+pk+'='+record);events=q('SELECT count(*) FROM medic.bitacora')
 status,body,_=req(b,path,payload)
 check(path+': segunda edición obsoleta devuelve 409',status==409 and 'se conservan los cambios'.encode() in body)
 check(path+': aviso permite recuperar lo escrito sin reenviarlo',b'Tu edici' in body and b'<textarea' in body and b'readonly' in body)
 check(path+': el rechazo conserva la fila y no añade eventos de escritura',stored==q('SELECT md5(t::text) FROM '+table+' t WHERE '+pk+'='+record) and events==q('SELECT count(*) FROM medic.bitacora'))
 abrir(b,page=page);check(path+': recargar permite editar la versión actual',req(b,path,payload)[0]==200)
# Dos secciones independientes pueden guardarse desde una misma captura sin un falso conflicto.
a=session('medico');b=session('recepcion');abrir(a,page='Antecedente');abrir(b,page='Responsable')
check('Cambiar antecedentes funciona',req(a,'Antecedente/update',form('Antecedente/update'))[0]==200)
check('La edición de responsable no se bloquea por cambiar antecedentes',req(b,'Responsable/update',form('Responsable/update'))[0]==200)
# Versiones faltantes, modificadas, de otra sesión y antigua pestaña de la misma sesión.
abrir(psy,page='ConsultaP');old=psy.poli_edicion;payload=form('ConsultaP/update')
check('Un formulario sin versión se rechaza',req(psy,'ConsultaP/update',dict(payload,poli_edicion=''))[0]==409)
v=json.loads(old);v['v']['consulta_psi']='0'*64
check('Firma de versión manipulada se rechaza',req(psy,'ConsultaP/update',dict(payload,poli_edicion=json.dumps(v)))[0]==409)
second=session('psicologo');abrir(second,page='ConsultaP')
check('Firma de otra sesión se rechaza',req(second,'ConsultaP/update',dict(payload,poli_edicion=old))[0]==409)
check('Primera pestaña de la misma sesión puede guardar',req(psy,'ConsultaP/update',payload)[0]==200)
check('Segunda pestaña con versión anterior se rechaza',req(psy,'ConsultaP/update',dict(payload,poli_edicion=old))[0]==409)
# Cuentas de recepción: identidad que abarca persona, domicilio y contacto en una sola operación.
staff_form={'ci':m['new_test_ci'](cfg),'grado':'CABO','nombre':'Persona Concurrente','paterno':'Prueba','materno':'Local','fechanac':'1990-01-01','lugarnac':'ORURO','genero':'FEMENINO','civil':'SOLTERO','sangre':'','profesion':'','telefono':'','celular':'','direc':'CALLE ORIGINAL','contacto':'Contacto Original','contacto_parentesco':'HERMANO','contacto_celular':'','contacto_domicilio':''}
req(admin,'Paciente/guardarAsegurado',staff_form)
sp,sh=q("SELECT p.id||'|'||h.id_historial FROM public.personal p JOIN medic.historial h ON h.personal_id=p.id WHERE p.ci='"+staff_form['ci']+"'").split('|')
a=session('recepcion');b=session('admin');abrir(a,sh,'Paciente/editarPersona');old=abrir(b,sh,'Paciente/editarPersona')
check('Primera edición de asegurado actualiza persona, contacto y domicilio',req(a,'Paciente/actualizarAsegurado',dict(staff_form,direc='CALLE NUEVA',contacto='Contacto Nuevo'))[0]==200)
code,body,_=req(b,'Paciente/actualizarAsegurado',dict(staff_form,nombre='Cambio Obsoleto'))
check('Edición obsoleta de asegurado se rechaza sin cambios parciales',code==409 and q("SELECT nombre||'|'||(SELECT direccion FROM public.domicilio WHERE personal_id="+sp+")||'|'||(SELECT nombre_completo FROM public.emergencia WHERE personal_id="+sp+") FROM public.personal WHERE id="+sp)=='Persona Concurrente|CALLE NUEVA|Contacto Nuevo')
code,body,_=req(b,'Paciente/actualizarAsegurado',dict(staff_form,nombre='Juan 123'))
check('Error de validación conserva la versión anterior del formulario',code==422 and b.poli_edicion==old)
check('Corregir un campo inválido no autoriza sobrescribir una edición ajena',req(b,'Paciente/actualizarAsegurado',staff_form)[0]==409)
bform={'titular':sp,'ci':m['new_test_ci'](cfg),'nombre':'Hijo Concurrente','paterno':'Prueba','materno':'Local','fechanac':'2010-01-01','lugarnac':'ORURO','genero':'MASCULINO','parentesco':'HIJO(A)','sangre':'','telefono':'','direc':'','instruccion':'','ocupacion':''}
req(admin,'Paciente/guardarBeneficiario',bform);bh=q("SELECT h.id_historial FROM public.grupo_familiar p JOIN medic.historial h ON h.beneficiario_id=p.id WHERE p.ci='"+bform['ci']+"'")
abrir(a,bh,'Paciente/editarPersona');abrir(b,bh,'Paciente/editarPersona')
check('Primera edición de beneficiario funciona',req(a,'Paciente/actualizarBeneficiario',dict(bform,nombre='Hijo Actualizado'))[0]==200)
check('Beneficiario rechaza la edición anterior',req(b,'Paciente/actualizarBeneficiario',bform)[0]==409)
# Carrera real: dos procesos PHP y dos transacciones contra la misma consulta.
env=os.environ.copy();env.update(cfg);env['POLI_RACE_HISTORIAL']=hid;env['POLI_RACE_PACIENTE']=pid;env['POLI_RACE_CONSULTA']=ids['idpsi'];env['POLI_RACE_CLAVE']=cfg['APP_KEY']
command=[str(m['PHP']),str(ROOT/'scripts/test-edicion-concurrencia-db.php')]
version=subprocess.run(command+['version'],cwd=ROOT,env=env,capture_output=True,text=True,check=True).stdout.strip();env['POLI_RACE_VERSION']=version
with concurrent.futures.ThreadPoolExecutor(max_workers=2) as pool:
 futures=[pool.submit(subprocess.run,command+['guardar',str(i)],cwd=ROOT,env=env,capture_output=True,text=True) for i in (1,2)]
 results=[f.result(timeout=30) for f in futures]
check('Carrera real: solo una transacción guarda y la otra detecta conflicto',sorted(r.returncode for r in results)==[0,42])
check('Carrera real: ambos procesos terminaron sin errores PHP',all(not r.stderr and ('GUARDADO' in r.stdout or 'CONFLICTO' in r.stdout) for r in results))
(ROOT/'.local/pruebas-edicion-concurrente.json').write_text(json.dumps(checks,ensure_ascii=False,indent=2))
print('Edición concurrente: %d comprobaciones, %d fallidas.'%(len(checks),sum(not c['passed'] for c in checks)))
if not all(c['passed'] for c in checks):raise SystemExit(1)
