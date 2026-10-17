#!/usr/bin/env python3
"""Reception workflows and denial of clinical/administrative routes on the isolated DB."""
from pathlib import Path
import runpy,urllib.request,urllib.error,urllib.parse,http.cookiejar,json,re
ROOT=Path(__file__).resolve().parent.parent
m=runpy.run_path(str(ROOT/'scripts/dev.py'),run_name='dev_module');cfg=m['settings']();sql=m['sql'];base=cfg['APP_BASE_URL'];request=m['request']
checks=[]
def check(name,ok):
 checks.append({'name':name,'passed':bool(ok)});print(('OK  ' if ok else 'FAIL ')+name,flush=True)
c=urllib.request.build_opener(urllib.request.HTTPCookieProcessor(http.cookiejar.CookieJar()))
def req(path,data=None):return request(c,base,path,data)
def good(code,body):return code==200 and b'data-app-shell' in body and not any(s in body for s in [b'A PHP Error',b'Fatal error',b'Database Error',b'An uncaught Exception',b'Warning:'])
code,body,_=req('Login/consultar',{'user':'recepcion@pconsultorio.test','pass':cfg['DEV_PASSWORD']})
check('Recepción ingresa y conserva su sesión',good(code,body) and 'REGISTRO DE PACIENTES'.encode() in body)
check('Inicio de recepción sin estadísticas clínicas',b'activity-chart' not in body and 'Pacientes atendidos hoy'.encode() not in body)
patients=[];histories=[];staff=None;benef=None
form={'nombre':'Prueba Recepcion','paterno':'Registro','materno':'Local','tipo':'PARTICULAR','lugar':'EXTERNO','fechanac':'2000-01-01','genero':'SIN DEFINIR','civil':'SOLTERO','lugarnac':'ORURO','profesion':'PRUEBA','telefono':'','celular':'','direc':'Prueba','sangre':''}
def register(kind='PARTICULAR'):
 ci=m['new_test_ci'](cfg);code,body,_=req('Paciente/crearParticular',dict(form,ci=ci,tipo=kind))
 row=sql(cfg,"SELECT p.id_paciente,h.id_historial FROM medic.paciente p JOIN medic.historial h ON h.paciente_id=p.id_paciente WHERE p.ci='"+ci+"'")
 if not row:raise RuntimeError('No se creó el paciente de recepción')
 p,h=map(int,row.split('|'));patients.append(p);histories.append(h)
 check('Registrar '+kind,good(code,body))
 check('Historial y fichas relacionados '+kind,sql(cfg,'SELECT (SELECT count(*) FROM medic.odontograma WHERE fk_id_historial='+str(h)+'),(SELECT count(*) FROM medic.antecedente WHERE fk_id_historial='+str(h)+'),(SELECT count(*) FROM medic.bucal WHERE fk_id_historial='+str(h)+'),(SELECT count(*) FROM medic.fisico WHERE fk_id_historial='+str(h)+'),(SELECT count(*) FROM medic.responsable WHERE fk_id_historial='+str(h)+')')=='52|1|1|1|1')
 return p,h,ci
try:
 p1,h1,ci1=register();p2,h2,ci2=register('ESTUDIANTE')
 code,body,_=req('Menu/datosPaciente/'+str(h1));check('Ficha y menú solo con datos generales',good(code,body) and all((base+path).encode() not in body for path in ['Antecedente','Impresion','ConsultaM','ConsultaP','Fisico','Bucal','Usuarios','Estadisticas','Respaldos']))
 code,body,_=req('Paciente/infopaciente',{});check('Lectura AJAX de identificación',code==200 and json.loads(body)[0]['ci']==ci1)
 code,body,_=req('Paciente/updatePart',dict(form,idpac=str(p1),ci=ci1,nombre='Registro Actualizado',celular='76543210'))
 check('Actualizar datos generales',good(code,body) and sql(cfg,'SELECT nombre,celular FROM medic.paciente WHERE id_paciente='+str(p1))=='Registro Actualizado|76543210')
 code,body,_=req('Paciente/updatePart',dict(form,idpac=str(p2),ci=ci2,nombre='No Cambiar'));check('No edita otro paciente manipulando ID',code==422 and sql(cfg,'SELECT nombre FROM medic.paciente WHERE id_paciente='+str(p2))=='Prueba Recepcion')
 for invalid,label in [('Juan 123','Nombre inválido')]:
  code,body,_=req('Paciente/crearParticular',dict(form,ci=m['new_test_ci'](cfg),nombre=invalid));check(label,code==422)
 code,body,_=req('Paciente/crearParticular',dict(form,ci='SXSWI11232'));check('CI inválido bloqueado',code==422)
 code,body,_=req('Paciente/crearParticular',dict(form,ci=ci1));check('CI duplicado no crea otra persona',good(code,body) and sql(cfg,"SELECT count(*) FROM medic.paciente WHERE ci='"+ci1+"'")=='1')
 req('Menu/datosPaciente/'+str(h1))
 family={'nombre':'Contacto Prueba','paterno':'Registro','materno':'Local','parentesco':'HERMANO','fechanac':'2000-01-01','civil':'SOLTERO','ocupacion':'PRUEBA','telefono':'76543210','direccion':'Prueba'}
 code,body,_=req('Familiar/store',family);fid=sql(cfg,'SELECT id_familiar FROM medic.familiar WHERE fk_id_paciente='+str(p1));check('Registrar familiar vinculado al paciente',good(code,body) and bool(fid))
 code,body,_=req('Familiar/dato_fm',{'idfamiliar':fid});check('Consultar familiar por AJAX',code==200 and int(json.loads(body)['fk_id_paciente'])==p1)
 updated={k+'2':v for k,v in family.items()};updated.update(idfam=fid,nombre2='Contacto Actualizado')
 code,body,_=req('Familiar/update',updated);check('Actualizar familiar',good(code,body) and sql(cfg,'SELECT nombre FROM medic.familiar WHERE id_familiar='+fid)=='Contacto Actualizado')
 rid=sql(cfg,'SELECT id_responsable FROM medic.responsable WHERE fk_id_historial='+str(h1));resp={'idres':rid,'nombre':'Responsable Prueba','domicilio':'Prueba','telefono':'76543210','celular':'76543210'}
 code,body,_=req('Responsable/update',resp);check('Actualizar responsable con vínculo correcto',good(code,body) and sql(cfg,'SELECT nombre_completo FROM medic.responsable WHERE id_responsable='+rid)=='Responsable Prueba')
 req('Menu/datosPaciente/'+str(h2))
 for path,data in [('Familiar/update',updated),('Familiar/dato_fm',{'idfamiliar':fid}),('Responsable/update',resp)]:
  code,body,_=req(path,data);check('Referencia de otro paciente rechazada: '+path,code==422)
 check('Contactos ajenos permanecen intactos',sql(cfg,'SELECT nombre FROM medic.familiar WHERE id_familiar='+fid)=='Contacto Actualizado' and sql(cfg,'SELECT nombre_completo FROM medic.responsable WHERE id_responsable='+rid)=='Responsable Prueba')
 # Assert every public clinical controller method, including AJAX, PDF and write paths.
 for controller in ['Antecedente','Fisico','Bucal','Odontograma','ConsultaM','ConsultaO','ConsultaP','Hpsicologia','Signo','Impresion','Informe','Estadisticas','Usuarios','Respaldos','Bitacora']:
  methods=re.findall(r'public\s+function\s+(\w+)\s*\(', (ROOT/'application/controllers'/ (controller+'.php')).read_text())
  for method in methods:
   if method=='__construct':continue
   path=controller+'/'+method
   code,body,_=req(path,{})
   check('Recepción bloqueada por servidor: '+path,code==403 and not body.startswith((b'%PDF-',b'POLIBKP1')))
 # Same-origin POST still requires native CSRF, not only role checks.
 try:
  with c.open(base+'Paciente/crearParticular',urllib.parse.urlencode(dict(form,ci=m['new_test_ci'](cfg))).encode(),timeout=20) as r:code=r.status;r.read()
 except urllib.error.HTTPError as e:code=e.code;e.read()
 check('Registro sin CSRF rechazado',code==403)
 for path in ['Paciente/crearParticular','Paciente/crearAsegurado/1','Paciente/crearBeneficiario/1','Paciente/updatePart','Familiar/store','Familiar/update','Responsable/update']:
  code,body,_=req(path);check('GET no modifica datos: '+path,code in [403,405])
 # Registration from the existing staff and dependent catalogs stays idempotent.
 staff=sql(cfg,"INSERT INTO public.personal(formulario,numero_escalafon,nombre,apellido_paterno,ci,genero,lugar_nacimiento,serie,seccion,estado_civil) VALUES ('TEST','TEST','Prueba','Recepcion','"+m['new_test_ci'](cfg)+"','SIN DEFINIR','ORURO','TEST','TEST','TEST') RETURNING id").splitlines()[0]
 benef=sql(cfg,"INSERT INTO public.grupo_familiar(nombre,genero,personal_id) VALUES ('Prueba','SIN DEFINIR',"+staff+") RETURNING id").splitlines()[0]
 for method,source,kind in [('crearAsegurado',staff,'ASEGURADO'),('crearBeneficiario',benef,'BENEFICIARIO')]:
  req('Paciente/'+method+'/'+source,{});code,body,_=req('Paciente/'+method+'/'+source,{})
  h=sql(cfg,"SELECT id_historial FROM medic.historial WHERE tipo='"+kind+"' AND fk_id_paciente="+source);histories.append(int(h))
  check('Apertura idempotente '+kind,good(code,body) and sql(cfg,"SELECT count(*) FROM medic.historial WHERE tipo='"+kind+"' AND fk_id_paciente="+source)=='1' and sql(cfg,'SELECT count(*) FROM medic.odontograma WHERE fk_id_historial='+h)=='52')
  req('Menu/datosPaciente/'+h)
  for path in ['Paciente/infopaciente','Familiar','Responsable']:
   code,body,_=req(path,{} if path=='Paciente/infopaciente' else None);check('Datos generales '+kind+' '+path,code==200 and b'Database Error' not in body and b'A PHP Error' not in body)
  if kind=='ASEGURADO':
   for path in ['Paciente/updatePart','Familiar/store','Responsable/update']:
    code,body,_=req(path,{});check('Padrón conserva restricción '+path,code==403)
 for path in ['Paciente/listasegurado','Paciente/listabeneficiario','Paciente/listaparticular']:
  code,body,_=req(path);check('Directorio sin formularios clínicos '+path,good(code,body) and b'exampleconsulta' not in body and b'Signo/store' not in body and b'Atenciones de hoy' not in body)
 check('Recepción no creó consultas ni signos',sql(cfg,'SELECT (SELECT count(*) FROM medic.consulta_m)+(SELECT count(*) FROM medic.consulta_o)+(SELECT count(*) FROM medic.consulta_psi)+(SELECT count(*) FROM medic.consulta_signo_vital)')=='0')
finally:
 cleanup='BEGIN;'
 for h in histories:
  for table in ['consulta_psi','consulta_o','consulta_m','consulta_signo_vital','historial_psi','responsable','odontograma','bucal','fisico','antecedente']:cleanup+='DELETE FROM medic.'+table+' WHERE fk_id_historial='+str(h)+';'
  cleanup+='DELETE FROM medic.historial WHERE id_historial='+str(h)+';'
 for p in patients:cleanup+='DELETE FROM medic.familiar WHERE fk_id_paciente='+str(p)+';DELETE FROM medic.paciente WHERE id_paciente='+str(p)+';'
 if benef:cleanup+='DELETE FROM public.grupo_familiar WHERE id='+benef+';'
 if staff:cleanup+='DELETE FROM public.personal WHERE id='+staff+';'
 sql(cfg,cleanup+'COMMIT;')
 (ROOT/'.local/pruebas-recepcion.json').write_text(json.dumps({'checks':checks,'fixture_removed':True},ensure_ascii=False,indent=2))
failed=[x for x in checks if not x['passed']];print('Recepción:',len(checks),'Fallidas:',len(failed))
if failed:raise SystemExit(1)
