#!/usr/bin/env python3
"""Corrección de datos de asegurados y beneficiarios desde la interfaz (base aislada)."""
from pathlib import Path
import runpy,urllib.request,urllib.error,urllib.parse,http.cookiejar,json,re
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
admin=session('admin');recep=session('recepcion');medico=session('medico')
req=lambda c,path,data=None:request(c,base,path,data)
q=lambda query:sql(cfg,query)
ci=m['new_test_ci'](cfg)
form={'ci':ci,'grado':'CABO','nombre':'edicion prueba','paterno':'original','materno':'local','fechanac':'1990-05-17','lugarnac':'oruro','genero':'FEMENINO','civil':'CASADO','sangre':'O+','profesion':'enfermera','telefono':'','celular':'71234567','direc':'calle uno 1','contacto':'Contacto Original','contacto_parentesco':'esposo','contacto_celular':'76543210','contacto_domicilio':''}
req(admin,'Paciente/guardarAsegurado',form)
pid,hid=q("SELECT p.id||'|'||h.id_historial FROM public.personal p JOIN medic.historial h ON h.tipo='ASEGURADO' AND h.fk_id_paciente=p.id WHERE p.ci='"+ci+"'").split('|')
other=m['new_test_ci'](cfg);req(admin,'Paciente/guardarAsegurado',dict(form,ci=other,nombre='Otra Persona',contacto=''))
# Visibilidad y permisos
code,body,_=req(admin,'Menu/datosPaciente/'+hid);check('Administrador ve «Editar datos» en un asegurado',code==200 and b'Paciente/editarPersona' in body and clean(body))
code,body,_=req(recep,'Menu/datosPaciente/'+hid);check('Recepción ve «Editar datos»',b'Paciente/editarPersona' in body)
code,body,_=req(medico,'Menu/datosPaciente/'+hid);check('El médico no ve «Editar datos»',code==200 and b'Paciente/editarPersona' not in body)
code,body,_=req(medico,'Paciente/editarPersona');check('El médico no puede abrir la edición',code==403)
code,body,_=req(medico,'Paciente/actualizarAsegurado',dict(form,nombre='Hackeado'));check('El médico no puede guardar cambios',code==403 and q("SELECT nombre FROM public.personal WHERE id="+pid)=='Edicion Prueba')
code,body,_=req(admin,'Responsable');check('Responsable del asegurado ofrece editar el contacto',b'Editar contacto de emergencia' in body)
# Formulario precargado
req(admin,'Menu/datosPaciente/'+hid);code,body,_=req(admin,'Paciente/editarPersona')
check('Formulario precargado con los datos actuales',code==200 and b'Editar datos del paciente' in body and b'value="Edicion Prueba"' in body and ('value="'+ci+'"').encode() in body and b'CALLE UNO 1' in body and b'Contacto Original' in body and clean(body))
check('El formulario guarda en la acción de edición',b'Paciente/actualizarAsegurado' in body and b'Guardar cambios' in body and b'Paciente/guardarAsegurado' not in body)
check('El historial abierto sigue visible en la edición',b'patient-context' in body)
# Cambios válidos
new=dict(form,nombre='nombre corregido',paterno='apellido nuevo',celular='72222222',grado='CABO',direc='calle dos 2',contacto='Contacto Nuevo',contacto_parentesco='hermana')
code,body,_=req(admin,'Paciente/actualizarAsegurado',new)
check('Guardar vuelve a los datos con aviso',code==200 and 'se actualizaron correctamente'.encode() in body and clean(body))
check('Datos personales actualizados',q("SELECT nombre||'|'||apellido_paterno||'|'||celular FROM public.personal WHERE id="+pid)=='Nombre Corregido|Apellido Nuevo|72222222')
check('Domicilio y contacto actualizados sin duplicar filas',q("SELECT (SELECT count(*) FROM public.domicilio WHERE personal_id="+pid+")||'|'||(SELECT direccion FROM public.domicilio WHERE personal_id="+pid+")||'|'||(SELECT count(*) FROM public.emergencia WHERE personal_id="+pid+")||'|'||(SELECT nombre_completo FROM public.emergencia WHERE personal_id="+pid+")")=='1|CALLE DOS 2|1|Contacto Nuevo')
code,body,_=req(admin,'Paciente/infopaciente',{});check('La ficha muestra los datos nuevos',json.loads(body)[0]['nombre']=='Nombre Corregido')
check('El historial no cambia',q("SELECT count(*) FROM medic.historial WHERE tipo='ASEGURADO' AND fk_id_paciente="+pid)=='1')
# Validación y conflictos
req(admin,'Menu/datosPaciente/'+hid)
code,body,_=req(admin,'Paciente/actualizarAsegurado',dict(new,nombre='Juan 123',direc='no guardar'));check('Nombre inválido: 422 con lo escrito conservado',code==422 and b'alta-error' in body and b'no guardar'.lower() in body.lower() and q("SELECT direccion FROM public.domicilio WHERE personal_id="+pid)=='CALLE DOS 2')
code,body,_=req(admin,'Paciente/actualizarAsegurado',dict(new,ci=other));check('CI de otra persona rechazado',code==422 and 'ya pertenece'.encode() in body and q("SELECT ci FROM public.personal WHERE id="+pid)==ci)
code,body,_=req(admin,'Paciente/actualizarAsegurado',dict(new,grado='GRADO INVENTADO'));check('Grado inexistente rechazado',code==422)
code,body,_=req(admin,'Paciente/actualizarAsegurado',dict(new,paterno='',materno=''));check('Exige al menos un apellido',code==422)
code,body,_=req(admin,'Paciente/actualizarAsegurado',dict(new,direc='" onfocus="alert(1)'));edit=req(admin,'Paciente/editarPersona')[1]
check('El texto con comillas se guarda y se muestra escapado',code==200 and b'onfocus="alert(1)' not in edit and b'&quot; ONFOCUS=&quot;ALERT(1)' in edit.upper().replace(b'&QUOT;',b'&quot;').replace(b'ONFOCUS=&quot;',b'ONFOCUS=&quot;'))
newci=m['new_test_ci'](cfg);code,body,_=req(admin,'Paciente/actualizarAsegurado',dict(new,ci=newci));check('Se puede corregir el propio CI',code==200 and q("SELECT ci FROM public.personal WHERE id="+pid)==newci)
code,body,_=req(admin,'Paciente/actualizarAsegurado',dict(new,ci=newci,direc='',contacto=''));check('Vaciar domicilio y contacto los quita',code==200 and q("SELECT (SELECT count(*) FROM public.domicilio WHERE personal_id="+pid+")||'|'||(SELECT count(*) FROM public.emergencia WHERE personal_id="+pid+")")=='0|0')
code,body,_=req(admin,'Paciente/actualizarAsegurado',dict(new,ci=newci,contacto='Contacto Tres'));check('Se puede volver a agregar el contacto',code==200 and q("SELECT count(*) FROM public.emergencia WHERE personal_id="+pid)=='1')
code,body,_=req(admin,'Paciente/actualizarAsegurado');check('GET no guarda',code==405)
code,body,_=req(recep,'Menu/datosPaciente/'+hid) and req(recep,'Paciente/actualizarAsegurado',dict(new,ci=newci,nombre='Por Recepcion'));check('Recepción puede corregir datos',code==200 and q("SELECT nombre FROM public.personal WHERE id="+pid)=='Por Recepcion')
check('La bitácora registra la edición con su ruta',int(q("SELECT count(*) FROM medic.bitacora WHERE tabla='public.personal' AND registro='"+pid+"' AND operacion='UPDATE' AND ruta='paciente/actualizarasegurado'"))>=3)
# Beneficiarios
bci=m['new_test_ci'](cfg)
bform={'titular':pid,'ci':bci,'nombre':'hijo prueba','paterno':'edicion','materno':'local','fechanac':'2015-03-04','lugarnac':'oruro','genero':'MASCULINO','parentesco':'HIJO(A)','sangre':'A+','telefono':'71111111','direc':'calle uno 1','instruccion':'primaria','ocupacion':'estudiante'}
req(admin,'Paciente/guardarBeneficiario',bform)
gid,bh=q("SELECT g.id||'|'||h.id_historial FROM public.grupo_familiar g JOIN medic.historial h ON h.tipo='BENEFICIARIO' AND h.fk_id_paciente=g.id WHERE g.ci='"+bci+"'").split('|')
req(admin,'Paciente/guardarBeneficiario',dict(bform,ci='',nombre='Hermano',fechanac='2012-02-02'))
req(admin,'Menu/datosPaciente/'+bh);code,body,_=req(admin,'Paciente/editarPersona')
check('Formulario de beneficiario precargado con su titular',code==200 and b'value="Hijo Prueba"' in body and b'Nombre Corregido' not in body.split(b'Titular')[0] and b'name="titular"' not in body and b'Buscar titular' not in body and clean(body))
code,body,_=req(admin,'Paciente/actualizarBeneficiario',dict(bform,nombre='hijo corregido',ocupacion='colegial',parentesco='HERMANO(A)',titular='1'));del bform['titular']
check('Beneficiario actualizado y vuelve con aviso',code==200 and 'se actualizaron correctamente'.encode() in body and q("SELECT nombre||'|'||ocupacion||'|'||parentesco FROM public.grupo_familiar WHERE id="+gid)=='Hijo Corregido|COLEGIAL|HERMANO(A)')
check('El titular no cambia aunque se envíe otro',q("SELECT personal_id FROM public.grupo_familiar WHERE id="+gid)==pid)
req(admin,'Menu/datosPaciente/'+bh)
code,body,_=req(admin,'Paciente/actualizarBeneficiario',dict(bform,ci=newci));check('CI de un funcionario no se reutiliza',code==422)
code,body,_=req(admin,'Paciente/actualizarBeneficiario',dict(bform,nombre='hermano',fechanac='2012-02-02',ci=''));check('No duplica a otro beneficiario del mismo titular',code==422)
code,body,_=req(admin,'Paciente/actualizarBeneficiario',dict(bform,parentesco='TIO'));check('Parentesco inválido rechazado',code==422)
code,body,_=req(admin,'Paciente/actualizarBeneficiario',dict(bform,ci=''));check('El beneficiario puede quedar sin CI',code==200 and q("SELECT ci IS NULL FROM public.grupo_familiar WHERE id="+gid)=='t')
code,body,_=req(medico,'Menu/datosPaciente/'+bh) and req(medico,'Paciente/actualizarBeneficiario',bform);check('El médico no puede editar beneficiarios',code==403)
req(admin,'Menu/datosPaciente/'+bh);code,body,_=req(admin,'Paciente/infopaciente',{});info=json.loads(body)[0]
check('La ficha del beneficiario no inventa estado civil, celular ni grado',info['estado_civil']=='' and info['celular']=='' and info['grado']=='')
check('La fecha de nacimiento se muestra recortada a día en la ficha',"substring(0,10)" in (ROOT/'assets/js/datopaciente.js').read_text())
# Cruces y contexto
req(admin,'Menu/datosPaciente/'+hid);code,body,_=req(admin,'Paciente/actualizarBeneficiario',bform);check('No se edita un beneficiario desde un historial de asegurado',code==403)
req(admin,'Menu/datosPaciente/'+bh);code,body,_=req(admin,'Paciente/actualizarAsegurado',form);check('No se edita un asegurado desde un historial de beneficiario',code==403)
fresh=session('admin');code,body,_=req(fresh,'Paciente/editarPersona');check('Sin historial abierto vuelve a pedir un paciente',code==200 and 'Selecciona primero un paciente'.encode() in body)
pc=m['new_test_ci'](cfg);req(admin,'Paciente/crearParticular',{'ci':pc,'nombre':'Particular Prueba','paterno':'Edicion','materno':'Local','tipo':'PARTICULAR','lugar':'EXTERNO','fechanac':'2000-01-01','genero':'MASCULINO','civil':'SOLTERO','lugarnac':'ORURO','profesion':'','telefono':'','celular':'','direc':'','sangre':''})
ph=q("SELECT h.id_historial FROM medic.paciente p JOIN medic.historial h ON h.tipo='PARTICULAR' AND h.fk_id_paciente=p.id_paciente WHERE p.ci='"+pc+"'")
req(admin,'Menu/datosPaciente/'+ph);code,body,_=req(admin,'Paciente/editarPersona');check('Un particular se edita en su propia ficha',code==200 and 'se editan desde'.encode() in body)
code,body,_=req(admin,'Menu/datosPaciente/'+ph);check('Los particulares no muestran el botón nuevo',b'Paciente/editarPersona' not in body)
# Catálogo de grados
req(admin,'Menu/datosPaciente/'+hid);code,body,_=req(admin,'Paciente/editarPersona')
check('El catálogo de grados usa un solo estilo',b'SBTTE. ADM. LIC.' in body and b'Sbtte. Adm. Lic.' not in body and b'SGTO. 1o. DR.' in body)
check('El catálogo de grados no tiene repetidos',q("SELECT count(*) FROM (SELECT upper(btrim(descripcion)) FROM public.grado GROUP BY 1 HAVING count(*)>1) x")=='0' and q("SELECT count(*) FROM (SELECT regexp_replace(descripcion,'([0-9])o\\.','\\1.','g') d FROM public.grado) x WHERE d<>upper(d)")=='0')
failed=[c for c in checks if not c['passed']]
print('Edición: %d Fallidas: %d'%(len(checks),len(failed)))
if failed:raise SystemExit(1)
