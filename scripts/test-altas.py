#!/usr/bin/env python3
"""Alta de asegurados y beneficiarios desde la interfaz, en la base aislada de pruebas."""
from pathlib import Path
import runpy,urllib.request,urllib.error,urllib.parse,http.cookiejar,json
ROOT=Path(__file__).resolve().parent.parent
m=runpy.run_path(str(ROOT/'scripts/dev.py'),run_name='dev_module');cfg=m['settings']();sql=m['sql'];base=cfg['APP_BASE_URL'];request=m['request']
checks=[]
def check(name,ok):
 checks.append({'name':name,'passed':bool(ok)});print(('OK  ' if ok else 'FAIL ')+name,flush=True)
def session(user):
 c=urllib.request.build_opener(urllib.request.HTTPCookieProcessor(http.cookiejar.CookieJar()))
 code,body,_=request(c,base,'Login/consultar',{'user':user+'@pconsultorio.test','pass':cfg['DEV_PASSWORD']})
 if b'data-app-shell' not in body:raise RuntimeError('No se pudo ingresar como '+user)
 return c
def clean(body):return not any(s in body for s in [b'A PHP Error',b'Fatal error',b'Database Error',b'An uncaught Exception',b'Warning:'])
admin=session('admin');reception=session('recepcion')
def req(c,path,data=None):return request(c,base,path,data)
def count(query):return sql(cfg,query)
for c,who in ((admin,'administrador'),(reception,'recepción')):
 for path,text in (('Paciente/nuevoAsegurado','Nuevo asegurado'),('Paciente/nuevoBeneficiario','Nuevo beneficiario')):
  code,body,_=req(c,path);check('Formulario '+path+' ('+who+')',code==200 and text.encode() in body and b'alta.css' in body and clean(body))
 code,body,_=req(c,'Paciente/listasegurado');check('Lista de asegurados ofrece el alta ('+who+')',code==200 and b'Paciente/nuevoAsegurado' in body)
 code,body,_=req(c,'Paciente/listabeneficiario');check('Lista de beneficiarios ofrece el alta ('+who+')',code==200 and b'Paciente/nuevoBeneficiario' in body)
for path in ('Paciente/guardarAsegurado','Paciente/guardarBeneficiario'):
 code,_,_=req(admin,path);check('GET no guarda: '+path,code==405)
 try:
  with admin.open(base+path,urllib.parse.urlencode({'nombre':'X'}).encode(),timeout=20) as r:code=r.status;r.read()
 except urllib.error.HTTPError as e:code=e.code;e.read()
 check('Sin CSRF rechazado: '+path,code==403)
ci=m['new_test_ci'](cfg)
form={'ci':ci,'grado':'CABO','nombre':'prueba alta','paterno':'asegurado','materno':'local','fechanac':'1990-05-17','lugarnac':'oruro','genero':'FEMENINO','civil':'CASADO','sangre':'O+','profesion':'enfermera','telefono':'','celular':'71234567','direc':'calle prueba 123','contacto':'Contacto Emergencia','contacto_parentesco':'esposo','contacto_celular':'76543210','contacto_domicilio':''}
def count_personal(c):return count("SELECT count(*) FROM public.personal WHERE ci='"+c+"'")
# Validación: conserva lo escrito y no guarda nada.
for field,value,label in (('nombre','Juan 123','Nombre inválido'),('fechanac','2999-01-01','Fecha futura'),('genero','OTRO','Género inválido'),('grado','GRADO INVENTADO','Grado inexistente'),('celular','abc','Celular inválido')):
 other=m['new_test_ci'](cfg);code,body,_=req(admin,'Paciente/guardarAsegurado',dict(form,ci=other,**{field:value}))
 check('Asegurado rechaza: '+label,code==422 and b'alta-error' in body and other.encode() in body and count_personal(other)=='0')
code,body,_=req(admin,'Paciente/guardarAsegurado',dict(form,ci=m['new_test_ci'](cfg),paterno='',materno=''));check('Asegurado exige al menos un apellido',code==422 and 'al menos un apellido'.encode() in body)
code,body,_=req(admin,'Paciente/guardarAsegurado',dict(form,ci='ABC123'));check('Asegurado rechaza CI no numérico',code==422)
# Alta correcta.
code,body,_=req(admin,'Paciente/guardarAsegurado',form)
row=sql(cfg,"SELECT p.id,h.id_historial,h.codigo FROM public.personal p JOIN medic.historial h ON h.tipo='ASEGURADO' AND h.fk_id_paciente=p.id WHERE p.ci='"+ci+"'")
check('Asegurado se registra y vuelve a la lista con aviso',code==200 and bool(row) and 'se registró'.encode() in body and clean(body))
pid,hid,code_h=row.split('|')
check('Datos del asegurado normalizados',sql(cfg,"SELECT nombre||'|'||apellido_paterno||'|'||lugar_nacimiento||'|'||estado||'|'||grado||'|'||celular FROM public.personal WHERE id="+pid)=='Prueba Alta|Asegurado|ORURO|ACTIVO|CABO|71234567')
check('Domicilio y contacto de emergencia guardados',count("SELECT (SELECT direccion FROM public.domicilio WHERE personal_id="+pid+"),(SELECT nombre_completo FROM public.emergencia WHERE personal_id="+pid+")")=='CALLE PRUEBA 123|Contacto Emergencia')
check('Historial con fichas clínicas creadas',count('SELECT count(*) FROM medic.odontograma WHERE fk_id_historial='+hid)=='52')
code,body,_=req(admin,'Menu/datosPaciente/'+hid);check('El historial recién creado se abre',code==200 and clean(body))
code,body,_=req(admin,'Paciente/infopaciente',{});check('Identificación visible del asegurado',code==200 and json.loads(body)[0]['ci']==ci)
code,body,_=req(admin,'Responsable',None);check('Contacto de emergencia visible en Responsable',code==200 and b'Contacto Emergencia' in body)
code,body,_=req(admin,'Paciente/guardarAsegurado',dict(form,nombre='Otra Persona'))
check('CI duplicado no crea otro asegurado',code==422 and count_personal(ci)=='1' and 'ya está registrado'.encode() in body)
ev=count("SELECT count(*) FROM medic.bitacora WHERE tabla='public.personal' AND registro='"+pid+"' AND operacion='INSERT' AND ruta='paciente/guardarasegurado'")
check('La bitácora registra el alta con su ruta',ev=='1')
# Recepción puede registrar, con CI sin datos opcionales.
ci_r=m['new_test_ci'](cfg);code,body,_=req(reception,'Paciente/guardarAsegurado',{'ci':ci_r,'nombre':'Solo Obligatorios','paterno':'','materno':'Unico','fechanac':'1985-01-02','genero':'MASCULINO','civil':'SOLTERO','grado':'','sangre':'','lugarnac':'','profesion':'','telefono':'','celular':'','direc':'','contacto':'','contacto_parentesco':'','contacto_celular':'','contacto_domicilio':''})
check('Recepción registra asegurado con datos mínimos',code==200 and count("SELECT count(*) FROM public.personal p JOIN medic.historial h ON h.fk_id_paciente=p.id AND h.tipo='ASEGURADO' WHERE p.ci='"+ci_r+"'")=='1' and count("SELECT count(*) FROM public.emergencia WHERE personal_id=(SELECT id FROM public.personal WHERE ci='"+ci_r+"')")=='0')
# Beneficiarios.
code,body,_=req(admin,'Paciente/nuevoBeneficiario?q='+ci);check('Búsqueda de titular por CI',code==200 and b'Prueba Alta' in body and b'name="titular"' in body)
code,body,_=req(admin,'Paciente/nuevoBeneficiario?q=zzzzzz');check('Búsqueda sin resultados explica qué hacer',code==200 and 'No encontramos'.encode() in body and b'name="titular"' not in body)
code,body,_=req(admin,'Paciente/nuevoBeneficiario?q=ab');check('Búsqueda corta no lista titulares',code==200 and b'name="titular"' not in body)
bci=m['new_test_ci'](cfg)
bform={'titular':pid,'ci':bci,'nombre':'hijo prueba','paterno':'asegurado','materno':'local','fechanac':'2015-03-04','lugarnac':'oruro','genero':'MASCULINO','parentesco':'HIJO(A)','sangre':'A+','telefono':'71111111','direc':'calle prueba 123','instruccion':'primaria','ocupacion':'estudiante'}
for field,value,label in (('parentesco','TIO','Parentesco inválido'),('fechanac','2999-01-01','Fecha futura'),('titular','abc','Titular inválido'),('nombre','Ana2','Nombre inválido')):
 code,body,_=req(admin,'Paciente/guardarBeneficiario',dict(bform,ci=m['new_test_ci'](cfg),**{field:value}));check('Beneficiario rechaza: '+label,code==422)
code,body,_=req(admin,'Paciente/guardarBeneficiario',dict(bform,titular='99999999',ci=m['new_test_ci'](cfg)));check('Titular inexistente rechazado',code==422 and count("SELECT count(*) FROM public.grupo_familiar WHERE nombre='Hijo Prueba'")=='0')
code,body,_=req(admin,'Paciente/guardarBeneficiario',bform)
brow=sql(cfg,"SELECT g.id,h.id_historial FROM public.grupo_familiar g JOIN medic.historial h ON h.tipo='BENEFICIARIO' AND h.fk_id_paciente=g.id WHERE g.ci='"+bci+"'")
check('Beneficiario se registra y vuelve a la lista con aviso',code==200 and bool(brow) and 'se registró'.encode() in body and clean(body))
gid,bh=brow.split('|')
check('Beneficiario vinculado al titular y normalizado',sql(cfg,"SELECT personal_id||'|'||nombre||'|'||parentesco||'|'||lugar_nacimiento||'|'||ocupacion FROM public.grupo_familiar WHERE id="+gid)==pid+'|Hijo Prueba|HIJO(A)|ORURO|ESTUDIANTE')
check('Historial del beneficiario con fichas y responsable',count('SELECT (SELECT count(*) FROM medic.odontograma WHERE fk_id_historial='+bh+'),(SELECT count(*) FROM medic.responsable WHERE fk_id_historial='+bh+')')=='52|1')
code,body,_=req(admin,'Menu/datosPaciente/'+bh);check('El historial del beneficiario se abre',code==200 and clean(body))
code,body,_=req(admin,'Paciente/infopaciente',{});check('Identificación visible del beneficiario',code==200 and json.loads(body)[0]['ci']==bci)
code,body,_=req(admin,'Paciente/guardarBeneficiario',dict(bform,nombre='Otro Nombre'))
check('CI duplicado de beneficiario bloqueado',code==422 and count("SELECT count(*) FROM public.grupo_familiar WHERE ci='"+bci+"'")=='1')
code,body,_=req(admin,'Paciente/guardarBeneficiario',dict(bform,ci=ci));check('CI de un funcionario no se reutiliza',code==422)
nobci=dict(bform,ci='',nombre='Bebe',paterno='Sin Ci',fechanac='2025-01-01',parentesco='HIJO(A)')
code,body,_=req(reception,'Paciente/guardarBeneficiario',nobci);check('Recepción registra beneficiario sin CI',code==200 and count("SELECT count(*) FROM public.grupo_familiar WHERE nombre='Bebe' AND ci IS NULL")=='1')
code,body,_=req(reception,'Paciente/guardarBeneficiario',nobci);check('Mismo titular, nombre y nacimiento no se duplica',code==422 and count("SELECT count(*) FROM public.grupo_familiar WHERE nombre='Bebe'")=='1')
check('Directorios muestran los nuevos historiales',all(t.encode() in req(admin,'Paciente/tabla/'+p,{'search[value]':t,'length':'10'})[1] for p,t in (('asegurados',code_h),('beneficiarios',sql(cfg,'SELECT codigo FROM medic.historial WHERE id_historial='+bh)))))
# Otros roles clínicos no pierden acceso a la lista, pero Recepción sigue sin las rutas clínicas.
code,_,_=req(reception,'Usuarios');check('Recepción conserva sus restricciones',code==403)
failed=[c for c in checks if not c['passed']]
print('Altas: %d Fallidas: %d'%(len(checks),len(failed)))
if failed:raise SystemExit(1)
