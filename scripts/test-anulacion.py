#!/usr/bin/env python3
"""Anulación y restauración de historiales abiertos por error (base aislada)."""
from pathlib import Path
import runpy,urllib.request,urllib.error,http.cookiejar,re,json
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
def particular(nombre):
 ci=m['new_test_ci'](cfg)
 req(admin,'Paciente/crearParticular',{'ci':ci,'nombre':nombre,'paterno':'Anulacion','materno':'Local','tipo':'PARTICULAR','lugar':'EXTERNO','fechanac':'2000-01-01','genero':'MASCULINO','civil':'SOLTERO','lugarnac':'ORURO','profesion':'','telefono':'','celular':'','direc':'','sangre':''})
 return ci,q("SELECT h.id_historial||'|'||h.codigo FROM medic.paciente p JOIN medic.historial h ON h.tipo='PARTICULAR' AND h.fk_id_paciente=p.id_paciente WHERE p.ci='"+ci+"'").split('|')
ci,(hid,codigo)=particular('Error Uno')
abrir=lambda c,h=None:req(c,'Menu/datosPaciente/'+(h or hid))
# Visibilidad y permisos
code,body,_=abrir(admin);check('El administrador ve «Anular historial»',b'Paciente/anularHistorial' in body and clean(body))
code,body,_=abrir(recep);check('Recepción no ve «Anular historial»',b'Paciente/anularHistorial' not in body)
code,body,_=abrir(medico);check('El médico no ve «Anular historial»',b'Paciente/anularHistorial' not in body)
for c,who in ((recep,'Recepción'),(medico,'médico')):
 abrir(c);code,_,_=req(c,'Paciente/anularHistorial');check('No puede abrir la anulación: '+who,code==403)
 abrir(c);code,_,_=req(c,'Paciente/guardarAnulacion',{'motivo':'Intento sin permiso de anular','confirmar':'SI'});check('No puede anular: '+who,code==403 and q("SELECT anulado_at IS NULL FROM medic.historial WHERE id_historial="+hid)=='t')
code,body,_=req(recep,'Paciente/anulados');check('Recepción no ve la lista de anulados',code==403)
# Formulario
abrir(admin);code,body,_=req(admin,'Paciente/anularHistorial');check('Formulario de anulación con el resumen del historial',code==200 and codigo.encode() in body and b'name="motivo"' in body and b'name="confirmar"' in body and clean(body))
abrir(admin);code,body,_=req(admin,'Paciente/guardarAnulacion');check('GET no anula',code==405)
code,body,_=req(admin,'Paciente/guardarAnulacion',{'motivo':'corto','confirmar':'SI'});check('Motivo demasiado corto rechazado',code==422 and q("SELECT anulado_at IS NULL FROM medic.historial WHERE id_historial="+hid)=='t' and b'corto' in body)
code,body,_=req(admin,'Paciente/guardarAnulacion',{'motivo':'Se abrió el historial de otra persona por error','confirmar':''});check('Sin confirmar no se anula',code==422 and q("SELECT anulado_at IS NULL FROM medic.historial WHERE id_historial="+hid)=='t')
# Anular
code,body,_=req(admin,'Paciente/guardarAnulacion',{'motivo':'Se abrió el historial de otra persona por error','confirmar':'SI'})
check('Anular vuelve al directorio con aviso',code==200 and codigo.encode() in body and 'se anuló'.encode() in body and clean(body))
check('El historial queda anulado con motivo y responsable',q("SELECT (anulado_at IS NOT NULL)||'|'||anulado_motivo||'|'||(anulado_por IS NOT NULL) FROM medic.historial WHERE id_historial="+hid)=='true|Se abrió el historial de otra persona por error|true' or q("SELECT (anulado_at IS NOT NULL)||'|'||anulado_motivo||'|'||(anulado_por IS NOT NULL) FROM medic.historial WHERE id_historial="+hid)=='t|Se abrió el historial de otra persona por error|t')
code,body,_=req(admin,'Paciente/tabla/particulares',{'search[value]':codigo});tabla=body
check('El historial anulado sale de los directorios',codigo.encode() not in tabla)
code,body,_=abrir(admin);check('El administrador es llevado a la lista de anulados al intentar abrirlo',code==200 and 'fue anulado'.encode() in body and b'Historiales anulados' in body)
code,body,_=abrir(recep);check('Recepción recibe el aviso y vuelve al directorio',code==200 and 'fue anulado'.encode() in body and b'restaurarlo' not in body)
code,body,_=req(admin,'Paciente/anulados');check('La lista de anulados muestra código, motivo y responsable',code==200 and codigo.encode() in body and 'otra persona por error'.encode() in body and b'Restaurar' in body)
check('La bitácora registra la anulación con su ruta',int(q("SELECT count(*) FROM medic.bitacora WHERE tabla='medic.historial' AND registro='"+hid+"' AND operacion='UPDATE' AND ruta='paciente/guardaranulacion'"))==1)
check('La base impide un motivo corto aunque se intente por SQL',q("DO $$ BEGIN UPDATE medic.historial SET anulado_at=now(),anulado_motivo='x' WHERE id_historial="+hid+"; EXCEPTION WHEN check_violation THEN RAISE NOTICE 'ok'; END $$; SELECT anulado_motivo FROM medic.historial WHERE id_historial="+hid)!='x')
code,body,_=req(admin,'Paciente/anularHistorial');check('Sin historial abierto no se puede anular',code==200 and 'Selecciona primero un paciente'.encode() in body)
# Conteos
code,body,_=req(admin,'Login/principal');check('El inicio sigue funcionando sin contar el anulado',code==200 and clean(body))
code,body,_=req(admin,'Estadisticas');check('Estadísticas siguen funcionando',code==200 and clean(body))
# Restaurar
code,body,_=req(admin,'Paciente/restaurarHistorial/'+hid);check('Restaurar exige POST',code==405)
code,body,_=req(recep,'Paciente/restaurarHistorial/'+hid,{});check('Recepción no puede restaurar',code==403)
code,body,_=req(admin,'Paciente/restaurarHistorial/'+hid,{});check('Restaurar devuelve el historial',code==200 and 'se restauró'.encode() in body and q("SELECT anulado_at IS NULL AND anulado_motivo IS NULL AND anulado_por IS NULL FROM medic.historial WHERE id_historial="+hid) in ('t','true'))
code,body,_=req(admin,'Paciente/tabla/particulares',{'search[value]':codigo});check('El historial restaurado vuelve al directorio',json.loads(body)['recordsFiltered']==1)
code,body,_=abrir(admin);check('El historial restaurado se abre otra vez',code==200 and ci.encode() in body)
code,body,_=req(admin,'Paciente/restaurarHistorial/'+hid,{});check('Restaurar un historial no anulado avisa',code==200 and 'no está anulado'.encode() in body)
code,body,_=req(admin,'Paciente/restaurarHistorial/abc',{});check('Identificador inválido da 404',code==404)
# Con atenciones no se puede anular
ci2,(h2,c2)=particular('Con Atencion')
req(admin,'Menu/datosPaciente/'+h2);req(admin,'Signo/storep',{'idhist':h2,'talla':'150','peso':'50','tempt':'36.5','fc':'80','pa':'110/70','fr':'16'})
abrir(admin,h2);code,body,_=req(admin,'Paciente/anularHistorial');check('Con atenciones el formulario explica que no se puede anular',code==200 and 'solo se pueden anular historiales sin atenciones'.encode() in body and b'name="motivo"' not in body)
abrir(admin,h2);code,body,_=req(admin,'Paciente/guardarAnulacion',{'motivo':'Intento de anular con atenciones registradas','confirmar':'SI'});check('Con atenciones no se anula ni por envío directo',code==422 and q("SELECT anulado_at IS NULL FROM medic.historial WHERE id_historial="+h2) in ('t','true'))
# Asegurado y beneficiario también se pueden anular
a=m['new_test_ci'](cfg);req(admin,'Paciente/guardarAsegurado',{'ci':a,'grado':'','nombre':'Aseg Anulable','paterno':'Prueba','materno':'','fechanac':'1990-01-01','genero':'MASCULINO','civil':'SOLTERO','sangre':'','lugarnac':'','profesion':'','telefono':'','celular':'','direc':'','contacto':'','contacto_parentesco':'','contacto_celular':'','contacto_domicilio':''})
ha,ca=q("SELECT h.id_historial||'|'||h.codigo FROM public.personal p JOIN medic.historial h ON h.tipo='ASEGURADO' AND h.fk_id_paciente=p.id WHERE p.ci='"+a+"'").split('|')
abrir(admin,ha);code,body,_=req(admin,'Paciente/guardarAnulacion',{'motivo':'Registrado dos veces por equivocación','confirmar':'SI'})
check('Un historial de asegurado se anula y vuelve al directorio de asegurados',code==200 and ca.encode() not in body.split(b'patient-directory')[-1] and q("SELECT anulado_at IS NOT NULL FROM medic.historial WHERE id_historial="+ha) in ('t','true'))
failed=[c for c in checks if not c['passed']]
print('Anulación: %d Fallidas: %d'%(len(checks),len(failed)))
if failed:raise SystemExit(1)
