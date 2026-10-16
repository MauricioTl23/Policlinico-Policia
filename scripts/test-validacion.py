#!/usr/bin/env python3
"""Validate rejected writes and normalized persistence on disposable records."""
from pathlib import Path
import runpy,urllib.request,http.cookiejar,secrets,json,re,datetime
ROOT=Path(__file__).resolve().parent.parent
m=runpy.run_path(str(ROOT/'scripts/dev.py'),run_name='dev_module');cfg=m['settings']();base=cfg['APP_BASE_URL'];request=m['request'];sql=m['sql']
checks=[];ci=m['new_test_ci'](cfg)+'-1A';patient=None;history=None;staff=None;dependent=None;linked=[]
errors=[b'A PHP Error',b'Fatal error',b'Warning:',b'Database Error',b'An uncaught Exception']
def client(role='admin'):
 c=urllib.request.build_opener(urllib.request.HTTPCookieProcessor(http.cookiejar.CookieJar()));request(c,base,'Login/consultar',{'user':role+'@pconsultorio.test','pass':cfg['DEV_PASSWORD']});return c
def req(c,path,data=None):return request(c,base,path,data)
def check(name,ok):checks.append({'name':name,'passed':bool(ok)});print(('OK  ' if ok else 'FAIL ')+name,flush=True)
def rejected(c,path,data,name):
 code,body,_=req(c,path,data);check(name,code==422 and not any(x in body for x in errors))
admin=client()
form={'ci':ci,'nombre':'  jUAN   mANUEL  ','paterno':"o'connor",'materno':'muñoz','tipo':'PARTICULAR','lugar':'EXTERNO','fechanac':'2000-01-01','genero':'MASCULINO','civil':'SOLTERO','lugarnac':'ORURO','profesion':'PRUEBA','telefono':'+591 71234567','celular':'','direc':'Calle 12 #45','sangre':'O+'}
try:
 for field,value in [('nombre','Juan 123'),('nombre','123'),('paterno','Gomez9'),('materno','<b>Muñoz</b>'),('nombre','A'*101),('nombre','   '),('ci','12;drop'),('ci','SXSWI11232'),('ci','ABC1234'),('ci','1234567 ABC'),('ci','1234567-ABC'),('telefono','123'),('celular','hola'),('fechanac','2023-02-29'),('fechanac','2999-01-01'),('fechanac',''),('tipo','OTRO'),('genero','INVALIDO'),('civil','OTRO'),('sangre','Z+'),('direc','A'*501),('nombre[]','array')]:
  data=dict(form)
  if field.endswith('[]'):data.pop(field[:-2])
  data[field]=value;rejected(admin,'Paciente/crearParticular',data,'Rechaza paciente '+field+' '+value[:16])
 check('Ningún paciente creado por formularios inválidos',sql(cfg,"SELECT count(*) FROM medic.paciente WHERE ci='"+ci+"'")=='0')
 code,body,_=req(admin,'Paciente/crearParticular',form)
 row=sql(cfg,"SELECT p.id_paciente,h.id_historial FROM medic.paciente p JOIN medic.historial h ON h.fk_id_paciente=p.id_paciente AND h.tipo='PARTICULAR' WHERE p.ci='"+ci+"'")
 check('Registro válido con tildes y apóstrofe',code==200 and bool(row) and not any(x in body for x in errors))
 if not row:raise RuntimeError('No se creó la prueba válida')
 patient,history=map(int,row.split('|'));req(admin,'Menu/datosPaciente/'+str(history))
 check('Nombre y apellidos guardados con formato',sql(cfg,'SELECT nombre,apellido_paterno,apellido_materno FROM medic.paciente WHERE id_paciente='+str(patient))=="Juan Manuel|O'Connor|Muñoz")
 update=dict(form,idpac=str(patient));rejected(admin,'Paciente/updatePart',dict(update,nombre='Juan123'),'Edición inválida rechazada')
 check('Edición inválida conserva los datos anteriores',sql(cfg,'SELECT nombre FROM medic.paciente WHERE id_paciente='+str(patient))=='Juan Manuel')
 fam={'nombre':'marÍA josÉ','paterno':'pérez','materno':'','parentesco':'Hermana','civil':'SOLTERO','fechanac':'','ocupacion':'Estudiante','telefono':'+591 71234567','direccion':'Calle 3'}
 rejected(admin,'Familiar/store',dict(fam,nombre='María 123'),'Familiar sin dígitos en el nombre')
 code,body,_=req(admin,'Familiar/store',fam);check('Familiar válido con fecha opcional',code==200 and not any(x in body for x in errors))
 check('Nombre familiar normalizado',sql(cfg,'SELECT nombre FROM medic.familiar WHERE fk_id_paciente='+str(patient))=='María José')
 rid=sql(cfg,'SELECT id_responsable FROM medic.responsable WHERE fk_id_historial='+str(history))
 rejected(admin,'Responsable/update',{'idres':rid,'nombre':'Pedro1'},'Responsable sin dígitos')
 code,body,_=req(admin,'Responsable/update',{'idres':rid,'nombre':'  ANA   marÍA  ','domicilio':'Calle 4','telefono':'','celular':'+591 71234567'});check('Responsable válido guardado',code==200 and not any(x in body for x in errors))
 check('Responsable normalizado',sql(cfg,'SELECT nombre_completo FROM medic.responsable WHERE id_responsable='+rid)=='Ana María')
 vital={'idhist':str(history),'talla':'125,50','peso':'25,75','tempt':'36,5','fc':'80','pa':'100 / 60','fr':'18'}
 for field,value in [('peso','-1'),('peso','NaN'),('peso','1e2'),('talla','400.01'),('fc','80.2'),('fr','101'),('pa','120/80 mmHg'),('tempt','101'),('idhist','2147483647')]:
  rejected(admin,'Signo/storep',dict(vital,**{field:value}),'Signos rechazan '+field+' '+value)
 check('Signos inválidos no generan registros',sql(cfg,'SELECT count(*) FROM medic.consulta_signo_vital WHERE fk_id_historial='+str(history))=='0')
 code,body,_=req(admin,'Signo/storep',vital);check('Signos con coma decimal válidos',code==200 and not any(x in body for x in errors))
 req(admin,'Menu/datosPaciente/'+str(history))
 check('Decimales y presión normalizados',sql(cfg,'SELECT talla,peso,temperatura,pa FROM medic.consulta_signo_vital WHERE fk_id_historial='+str(history))=='125.5|25.75|36.5|100/60')
 sign=sql(cfg,'SELECT id_signo FROM medic.consulta_signo_vital WHERE fk_id_historial='+str(history));cie=sql(cfg,'SELECT min(id_cie10) FROM medic.cie10')
 rejected(admin,'ConsultaM/dato_codigo',{'codigo':'ZZZZZZZZZZ'},'Código CIE-10 inexistente sin errores de servidor')
 code=sql(cfg,'SELECT codigo FROM medic.cie10 ORDER BY id_cie10 LIMIT 1')
 status,body,_=req(admin,'ConsultaM/dato_codigo',{'codigo':code});check('Código CIE-10 existente disponible',status==200 and not any(x in body for x in errors) and code.encode() in body)
 medical={'subjet':'Dolor hace 2 días','objet':'TA 100/60; Hb < 10','trata':'Paracetamol 500 mg cada 8 h','resumen':'Control en 7 días','cie10':cie,'idsigno':sign}
 rejected(admin,'ConsultaM/store',dict(medical,cod='ZZZZZZZZZZ'),'Código inexistente no permite guardar la consulta')
 other=sql(cfg,'SELECT id_cie10 FROM medic.cie10 WHERE id_cie10<>'+cie+' ORDER BY id_cie10 LIMIT 1')
 rejected(admin,'ConsultaM/store',dict(medical,cod=code,cie10=other),'Código y diagnóstico desalineados rechazados')
 rejected(admin,'ConsultaM/store',dict(medical,cie10='2147483647'),'CIE-10 inexistente rechazado')
 rejected(admin,'ConsultaM/store',dict(medical,trata='A'*2501),'Longitud de tratamiento controlada')
 code,body,_=req(admin,'ConsultaM/store',medical);check('Texto clínico admite dosis y puntuación',code==200 and not any(x in body for x in errors))
 check('Texto clínico conservado',sql(cfg,'SELECT tratamiento FROM medic.consulta_m WHERE fk_id_historial='+str(history))==medical['trata'])
 bid=sql(cfg,'SELECT id_bucal FROM medic.bucal WHERE fk_id_historial='+str(history))
 rejected(admin,'Bucal/update',{'idbucal':bid,'higiene':'BUENO','protesis':'OTRO'},'Prótesis restringida a opciones válidas')
 code,body,_=req(admin,'Bucal/update',{'idbucal':bid,'higiene':'BUENO','protesis':'FIJA','estpro':'Prótesis estable'})
 check('Estado de prótesis se guarda desde el campo correcto',code==200 and not any(x in body for x in errors))
 check('Estado de prótesis persiste',sql(cfg,'SELECT estado_prot FROM medic.bucal WHERE id_bucal='+bid)=='Prótesis estable')
 for path in ['Antecedente/update','Fisico/update','Bucal/update','Odontograma/update','ConsultaM/updatem','ConsultaM/updateped','ConsultaM/updatesv','ConsultaO/updateo','Familiar/update']:
  rejected(admin,path,{},'Obligatorios controlados '+path)
 rejected(admin,'Informe/imp_inf_med',{'fec1':'2023-02-29'},'Informe rechaza fecha imposible')
 rejected(admin,'Impresion/consulta_medica',{'fecini':'2999-01-01'},'Impresión rechaza fecha futura')
 psych=client('psicologo');req(psych,'Menu/datosPaciente/'+str(history))
 for path in ['ConsultaP/store','ConsultaP/update','Hpsicologia/store','Hpsicologia/update']:
  rejected(psych,path,{},'Obligatorios controlados '+path)
 rejected(psych,'ConsultaP/store',{'fecha':datetime.date.today().isoformat(),'hora':'25:30','actividad':'EVALUACION','nivel':'INDIVIDUAL','cie10':cie},'Psicología rechaza hora imposible')
 req(admin,'Menu/datosPaciente/'+str(history));code,_,_=req(admin,'Paciente/updatePart');check('Guardar por GET rechazado',code==405)
 # Account identity data has the same name validation, with account CSRF still enforced.
 staff=sql(cfg,"INSERT INTO public.personal (formulario,numero_escalafon,nombre,apellido_paterno,genero,lugar_nacimiento,ci,serie,seccion,estado_civil) VALUES ('TEST','TEST','Juan','O''Connor','SIN DEFINIR','ORURO','"+ci+"','TEST','TEST','SIN REGISTRO') RETURNING id").splitlines()[0]
 dependent=sql(cfg,"INSERT INTO public.grupo_familiar (nombre,apellido_paterno,genero,personal_id) VALUES ('María','O''Connor','SIN DEFINIR',"+staff+") RETURNING id").splitlines()[0]
 for route,source,kind in [('crearAsegurado',staff,'ASEGURADO'),('crearBeneficiario',dependent,'BENEFICIARIO')]:
  code,body,_=req(admin,'Paciente/'+route+'/'+source,{})
  hid=sql(cfg,"SELECT id_historial FROM medic.historial WHERE tipo='"+kind+"' AND fk_id_paciente="+source)
  if hid:linked.append(int(hid))
  check('Apóstrofe válido al registrar '+kind,code==200 and bool(hid) and not any(x in body for x in errors))
 code,body,_=req(admin,'Usuarios/nuevo');token=re.search(rb'name="token" value="([a-f0-9]+)"',body)[1].decode()
 rejected(admin,'Usuarios/guardar',{'token':token,'nombre':'Juan123'},'Usuarios rechaza nombre con números')
finally:
 cleanup='BEGIN;'
 for hid in ([history] if history else [])+linked:
  for table in ['consulta_psi','consulta_o','consulta_m','consulta_signo_vital','historial_psi','responsable','odontograma','bucal','fisico','antecedente']:cleanup+='DELETE FROM medic.'+table+' WHERE fk_id_historial='+str(hid)+';'
  cleanup+='DELETE FROM medic.historial WHERE id_historial='+str(hid)+';'
 if patient:cleanup+='DELETE FROM medic.familiar WHERE fk_id_paciente='+str(patient)+';DELETE FROM medic.paciente WHERE id_paciente='+str(patient)+';'
 if dependent:cleanup+='DELETE FROM public.grupo_familiar WHERE id='+dependent+';'
 if staff:cleanup+='DELETE FROM public.personal WHERE id='+staff+';'
 sql(cfg,cleanup+'COMMIT;')
 (ROOT/'.local/pruebas-validacion-http.json').write_text(json.dumps({'checks':checks,'fixture_removed':True},ensure_ascii=False,indent=2))
failed=[x for x in checks if not x['passed']];print('Validación HTTP:',len(checks),'Fallidas:',len(failed))
if failed:raise SystemExit(1)
