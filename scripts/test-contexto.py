#!/usr/bin/env python3
"""Formularios, AJAX, enlaces y PDF nunca usan el paciente seleccionado desde otra pestaña."""
from pathlib import Path
import runpy,os,json,datetime,re,urllib.request,urllib.error,http.cookiejar
if os.environ.get('POLI_TEST_MODE')!='1':raise SystemExit('Usa ./scripts/dev.sh test: requiere una base aislada.')
ROOT=Path(__file__).resolve().parent.parent
m=runpy.run_path(str(ROOT/'scripts/dev.py'),run_name='dev_module');cfg=m['settings']();base=cfg['APP_BASE_URL'];sql=m['sql'];request=m['request'];checks=[]
def check(name,ok):checks.append({'name':name,'passed':bool(ok)});print(('OK  ' if ok else 'FAIL ')+name,flush=True)
def client():return urllib.request.build_opener(urllib.request.HTTPCookieProcessor(http.cookiejar.CookieJar()))
def session(role):
 c=client();request(c,base,'Login/consultar',{'user':role+'@pconsultorio.test','pass':cfg['DEV_PASSWORD']});return c
req=lambda c,path,data=None:request(c,base,path,data)
def abrir(c,h):
 code,body,_=req(c,'Menu/datosPaciente/'+str(h));assert code==200
 return c.poli_historial,body
def raw(c,path,headers=None):
 try:
  with c.open(urllib.request.Request(base+path,headers=headers or {}),timeout=20) as r:return r.status,r.read(),r.headers
 except urllib.error.HTTPError as e:return e.code,e.read(),e.headers
admin=session('admin');ids=[]
for name in ['Paciente Alfa Contexto','Paciente Beta Contexto']:
 ci=m['new_test_ci'](cfg)
 req(admin,'Paciente/crearParticular',{'ci':ci,'nombre':name,'paterno':'Prueba','materno':'Local','tipo':'PARTICULAR','lugar':'EXTERNO','fechanac':'1990-01-01','genero':'SIN DEFINIR','civil':'SOLTERO','lugarnac':'ORURO','profesion':'PRUEBA','telefono':'0','celular':'0','direc':'PRUEBA LOCAL','sangre':'O+'})
 ids.append(int(sql(cfg,"SELECT h.id_historial FROM medic.historial h JOIN medic.paciente p ON p.id_paciente=h.paciente_id WHERE p.ci='"+ci+"'")))
a,b=ids;cie=sql(cfg,'SELECT min(id_cie10) FROM medic.cie10')
psy=session('psicologo');ta,_=abrir(psy,a);code,form,_=req(psy,'ConsultaP')
check('Alta psicológica incluye el contexto de la ficha A',b'name="poli_historial" value="'+ta.encode()+b'"' in form)
tb,_=abrir(psy,b)
consulta={'fecha':datetime.date.today().isoformat(),'hora':'10:00','actividad':'EVALUACION','nivel':'INDIVIDUAL','obser':'PRUEBA DE CONTEXTO','cie10':cie}
code,body,_=req(psy,'ConsultaP/store',dict(consulta,poli_historial=ta))
check('Formulario A bloqueado después de abrir B: HTTP 409',code==409 and 'Cambió el paciente'.encode() in body)
check('El formulario anterior no creó consulta en A ni B',sql(cfg,'SELECT count(*) FROM medic.consulta_psi WHERE fk_id_historial IN (%d,%d)'%(a,b))=='0')
code,body,_=req(psy,'ConsultaP/store',dict(consulta,poli_historial=''))
check('Un formulario anterior a la actualización sin contexto se rechaza',code==409)
code,body,_=req(psy,'ConsultaP/store',dict(consulta,poli_historial=tb+'0'))
check('Contexto alterado se rechaza',code==409)
code,body,_=req(psy,'ConsultaP/store',dict(consulta,poli_historial=str(b)+'.'+ta.split('.')[1]))
check('Cambiar solo el número de historial no permite reutilizar la firma',code==409)
code,body,_=req(psy,'ConsultaP/store',dict(consulta,poli_historial=tb))
check('Formulario actual B guarda normalmente',code==200 and sql(cfg,'SELECT count(*) FROM medic.consulta_psi WHERE fk_id_historial='+str(b))=='1')
ta,_=abrir(psy,a);code,body,_=req(psy,'ConsultaP/store',dict(consulta,poli_historial=ta))
check('Volver a abrir A permite guardar exclusivamente en A',code==200 and sql(cfg,'SELECT count(*) FROM medic.consulta_psi WHERE fk_id_historial='+str(a))=='1')
# Caso real: solicitar identificación AJAX de A tras abrir B no debe llenar el formulario A con datos B.
for role in ['admin','medico','pediatra','odontologo','psicologo','enfermera','recepcion']:
 c=session(role);old,html=abrir(c,a);current,_=abrir(c,b)
 routes=['Paciente/infopaciente','Responsable/update','Familiar/store','Familiar/dato_fm']
 if role!='recepcion':routes+=['Antecedente/update']
 routes+= {'admin':['Paciente/updatePart','Paciente/guardaranulacion','Fisico/update','Bucal/update','Odontograma/update','ConsultaM/store','ConsultaM/storeped','ConsultaO/storeodn','Impresion/prueba','Impresion/odontograma'],
 'medico':['ConsultaM/store','ConsultaM/storesigno','Fisico/update','Impresion/prueba'],
 'pediatra':['ConsultaM/storeped','ConsultaM/storesigno','Fisico/update','Impresion/consulta_Pediat'],
 'odontologo':['ConsultaO/storeodn','ConsultaO/storesigno','Odontograma/update','Bucal/update','Impresion/odontograma'],
 'psicologo':['ConsultaP/store','ConsultaP/update','Hpsicologia/store','Hpsicologia/update'],
 'enfermera':['Signo/update','Impresion/prueba'],
 'recepcion':['Paciente/updatePart']}[role]
 before=sql(cfg,'SELECT count(*) FROM medic.bitacora')
 for path in routes:
  code,body,_=req(c,path,{'poli_historial':old})
  check(role+': bloquea contexto anterior en '+path,code==409 and not body.startswith(b'%PDF-'))
 check(role+': rechazos no dejan escrituras ni eventos de bitácora',before==sql(cfg,'SELECT count(*) FROM medic.bitacora'))
 code,body,h=raw(c,'Paciente/infopaciente',{'X-Requested-With':'XMLHttpRequest','X-Poli-Historial':old})
 check(role+': lectura AJAX anterior devuelve conflicto JSON sin datos de B',code==409 and json.loads(body).get('error')=='historial_cambiado' and 'application/json' in h.get('Content-Type',''))
 code,body,_=req(c,'Paciente/infopaciente',{'poli_historial':current})
 check(role+': lectura AJAX de la ficha actual funciona',code==200 and b'Paciente Beta Contexto' in body)
 check(role+': firma de otra sesión no es válida',req(c,'Paciente/infopaciente',{'poli_historial':tb})[0]==409)
 # Un enlace clínico de una página anterior tampoco debe mostrar silenciosamente la ficha B.
 target='Responsable'
 code,body,_=raw(c,target+'?poli_historial='+old)
 check(role+': navegación de la página anterior se rechaza',code==409)
 check(role+': el menú incluye contexto en sus enlaces',b'Responsable?poli_historial=' in html)
# PDF: no producir documentos de B desde una selección de A, por GET ni por POST.
tok,_=abrir(admin,a);req(admin,'Impresion');abrir(admin,b)
check('PDF sin contexto por GET se rechaza',raw(admin,'Impresion/prueba')[0]==409)
check('PDF con contexto A por GET se rechaza tras abrir B',raw(admin,'Impresion/prueba?poli_historial='+tok)[0]==409)
check('Selector de impresión anterior no cambia de paciente',raw(admin,'Impresion?poli_historial='+tok)[0]==409)
code,pdf,_=req(admin,'Impresion/prueba',{})
check('PDF del historial actual sigue disponible',code==200 and pdf.startswith(b'%PDF-'))
# La firma deja de ser válida después de cerrar sesión, incluso para el mismo paciente.
old,_=abrir(psy,a);req(psy,'Login/salir',{});req(psy,'Login/consultar',{'user':'psicologo@pconsultorio.test','pass':cfg['DEV_PASSWORD']});new,_=abrir(psy,a)
check('Nueva sesión invalida el formulario de la sesión anterior',old!=new and req(psy,'ConsultaP/store',dict(consulta,poli_historial=old))[0]==409)
code,body,_=req(psy,'Hpsicologia')
check('Las hojas de psicología conservan el enlace de impresión protegido',code==200)
(ROOT/'.local/pruebas-contexto-historial.json').write_text(json.dumps(checks,ensure_ascii=False,indent=2))
print('Contexto del paciente: %d comprobaciones, %d fallidas.'%(len(checks),sum(not c['passed'] for c in checks)))
if not all(c['passed'] for c in checks):raise SystemExit(1)
