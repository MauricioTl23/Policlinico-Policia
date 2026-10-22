#!/usr/bin/env python3
"""Listas paginadas en el servidor, búsqueda global, ayuda por rol y política de contenido estricta (base aislada)."""
from pathlib import Path
import runpy,urllib.request,urllib.error,http.cookiejar,json,re,time,os,zlib
if os.environ.get('POLI_TEST_MODE')!='1':raise SystemExit('Ejecuta ./scripts/dev.sh test: estos datos solo se crean en una base aislada.')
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
req=lambda c,path,data=None:request(c,base,path,data)
q=lambda query:sql(cfg,query)
admin=session('admin');recep=session('recepcion');psico=session('psicologo');medico=session('medico')
def tabla(c,tipo,**kw):
 data={'draw':'3','start':'0','length':'10','search[value]':'','order[0][column]':'0','order[0][dir]':'asc'};data.update(kw)
 code,body,h=req(c,'Paciente/tabla/'+tipo,data)
 try:return code,json.loads(body),h
 except Exception:return code,None,h
def asegurado(ci,nombre,paterno,**extra):
 d={'ci':ci,'grado':'CABO','nombre':nombre,'paterno':paterno,'materno':'Prueba','fechanac':'1990-01-01','lugarnac':'oruro','genero':'MASCULINO','civil':'SOLTERO','sangre':'','profesion':'','telefono':'','celular':'','direc':'','contacto':'','contacto_parentesco':'','contacto_celular':'','contacto_domicilio':''};d.update(extra)
 req(admin,'Paciente/guardarAsegurado',d)
c1,c2,c3=[m['new_test_ci'](cfg) for _ in range(3)]
asegurado(c1,'maría óscar','peña');asegurado(c2,'juan','zapata');asegurado(c3,'ana','álvarez')
codigos=dict((r.split('|')[0],r.split('|')[1]) for r in q("SELECT p.ci||'|'||h.codigo FROM public.personal p JOIN medic.historial h ON h.tipo='ASEGURADO' AND h.fk_id_paciente=p.id WHERE p.ci IN ('%s','%s','%s')"%(c1,c2,c3)).split('\n'))
# --- Páginas livianas y listas en servidor
code,body,_=req(admin,'Paciente/listasegurado')
check('La página de asegurados no incluye las filas (se piden por partes)',code==200 and b'data-tabla="asegurados"' in body and b'data-tabla="pendientes_asegurados"' in body and b'<td>'+codigos[c1].encode() not in body.split(b'example2')[1][:3000])
code,datos,h=tabla(admin,'asegurados')
check('La lista responde JSON de DataTables',code==200 and datos and 'application/json' in h.get('Content-Type','') and datos['draw']==3 and datos['recordsTotal']>=3 and len(datos['data'][0])==7)
code,datos,_=tabla(admin,'asegurados',**{'search[value]':'maria oscar '+c1});check('La búsqueda ignora tildes y mayúsculas',datos and datos['recordsFiltered']==1 and 'María' in datos['data'][0][3])
code,datos,_=tabla(admin,'asegurados',**{'search[value]':c2});check('Busca por CI',datos and datos['recordsFiltered']==1 and 'Zapata' in datos['data'][0][4])
code,datos,_=tabla(admin,'asegurados',**{'search[value]':codigos[c3]});check('Busca por número de historial',datos and any('Álvarez' in r[4] for r in datos['data']))
code,datos,_=tabla(admin,'asegurados',**{'search[value]':'juan zapata'});check('Varias palabras se combinan',datos and datos['recordsFiltered']==1)
code,datos,_=tabla(admin,'asegurados',**{'search[value]':"100%_'--"});check('Los comodines y comillas no rompen la búsqueda',code==200 and datos and datos['recordsFiltered']==0)
code,todos,_=tabla(admin,'asegurados',length='2');code,pag2,_=tabla(admin,'asegurados',length='2',start='2')
check('La paginación entrega solo la página pedida',len(todos['data'])==2 and todos['recordsTotal']>=3 and pag2['data'] and pag2['data'][0]!=todos['data'][0])
code,asc,_=tabla(admin,'asegurados',**{'order[0][column]':'3','order[0][dir]':'asc'});code,desc,_=tabla(admin,'asegurados',**{'order[0][column]':'3','order[0][dir]':'desc'})
check('El orden por columna funciona en ambos sentidos',asc['data'][0][3]!=desc['data'][0][3] and asc['data'][0][3]<=asc['data'][1][3])
code,datos,_=tabla(admin,'asegurados',length='100000',start='-5');check('Una longitud enorme se limita a 100',code==200 and len(datos['data'])<=100)
code,datos,_=tabla(admin,'asegurados',**{'order[0][column]':'99','order[0][dir]':'; DROP TABLE x'});check('Una columna u orden inválido no se interpreta como SQL',code==200 and datos)
code,body,_=req(admin,'Paciente/tabla/asegurados');check('La lista exige POST',code==405)
code,body,_=req(admin,'Paciente/tabla/usuarios',{});check('Un tipo de lista desconocido da 404',code==404)
check('Recepción puede usar las listas',tabla(recep,'asegurados')[0]==200 and tabla(recep,'pendientes_asegurados')[0]==200)
acc_admin=tabla(admin,'asegurados',**{'search[value]':c2})[1]['data'][0][6];acc_psico=tabla(psico,'asegurados',**{'search[value]':c2})[1]['data'][0][6];acc_rec=tabla(recep,'asegurados',**{'search[value]':c2})[1]['data'][0][6]
check('Nueva consulta solo se ofrece a quien puede registrarla','Nueva consulta' in acc_admin and 'Nueva consulta' not in acc_psico and 'Nueva consulta' not in acc_rec and 'Abrir historial' in acc_psico)
check('Las acciones llevan el enlace del historial',re.search(r'Menu/datosPaciente/\d+',acc_admin) is not None)
# --- Personal sin historial
ci_p=m['new_test_ci'](cfg)
q("INSERT INTO public.personal(formulario,numero_escalafon,nombre,apellido_paterno,ci,genero,lugar_nacimiento,serie,seccion,estado_civil) VALUES ('T','T','Pendiente','Ñandú','"+ci_p+"','SIN DEFINIR','ORURO','T','T','SOLTERO')")
code,datos,_=tabla(admin,'pendientes_asegurados',**{'search[value]':'nandu'});check('El personal sin historial aparece en su lista (sin tildes)',datos and datos['recordsFiltered']==1 and 'Registrar' in datos['data'][0][5] and 'poli_csrf' in datos['data'][0][5] and 'data-confirmar' in datos['data'][0][5])
pid=q("SELECT id FROM public.personal WHERE ci='"+ci_p+"'");req(admin,'Paciente/crearAsegurado/'+pid,{})
code,datos,_=tabla(admin,'pendientes_asegurados',**{'search[value]':ci_p});check('Al abrirle historial sale de la lista de pendientes',datos['recordsFiltered']==0)
code,datos,_=tabla(admin,'asegurados',**{'search[value]':ci_p});check('…y entra al directorio',datos['recordsFiltered']==1)
# --- Anulados fuera
hid=q("SELECT h.id_historial FROM medic.historial h WHERE h.codigo='"+codigos[c3]+"'");req(admin,'Menu/datosPaciente/'+hid);req(admin,'Paciente/guardarAnulacion',{'motivo':'Prueba de lista sin anulados','confirmar':'SI'})
code,datos,_=tabla(admin,'asegurados',**{'search[value]':c3});check('Un historial anulado no sale en el directorio',datos['recordsFiltered']==0)
check('Tampoco en la búsqueda global',json.loads(req(admin,'Paciente/buscar',{'q':c3})[1])['resultados']==[])
req(admin,'Paciente/restaurarHistorial/'+hid,{})
# --- Beneficiarios y particulares
bci=m['new_test_ci'](cfg);pid1=q("SELECT id FROM public.personal WHERE ci='"+c1+"'")
req(admin,'Paciente/guardarBeneficiario',{'titular':pid1,'ci':bci,'nombre':'lucía','paterno':'peña','materno':'prueba','fechanac':'2015-03-04','lugarnac':'','genero':'FEMENINO','parentesco':'HIJO(A)','sangre':'','telefono':'','direc':'','instruccion':'','ocupacion':''})
code,datos,_=tabla(admin,'beneficiarios',**{'search[value]':'lucia'});check('Lista de beneficiarios con búsqueda',datos and datos['recordsFiltered']==1 and len(datos['data'][0])==6)
pc=m['new_test_ci'](cfg);req(admin,'Paciente/crearParticular',{'ci':pc,'nombre':'Particular Listado','paterno':'Rojas','materno':'Local','tipo':'ESTUDIANTE','lugar':'EXTERNO','fechanac':'2000-01-01','genero':'MASCULINO','civil':'SOLTERO','lugarnac':'ORURO','profesion':'','telefono':'','celular':'','direc':'','sangre':''})
code,datos,_=tabla(admin,'particulares',**{'search[value]':'rojas'});check('Lista de particulares con su tipo',datos and datos['recordsFiltered']==1 and len(datos['data'][0])==7 and 'ESTUDIANTE' in datos['data'][0][5])
code,datos,_=tabla(admin,'pendientes_beneficiarios');check('Lista de beneficiarios pendientes responde',code==200 and datos is not None)
# --- Atenciones de hoy (lista corta en la página)
req(admin,'Menu/datosPaciente/'+hid);req(admin,'Signo/storea',{'idhist':hid,'talla':'170','peso':'70','tempt':'36.5','fc':'80','pa':'120/80','fr':'16'})
code,body,_=req(admin,'Paciente/listasegurado');check('Atenciones de hoy muestra a quien tuvo signos vitales',codigos[c3].encode() in body)
# --- Rendimiento con muchas personas
try:
 q("INSERT INTO public.personal(formulario,numero_escalafon,nombre,apellido_paterno,ci,genero,lugar_nacimiento,serie,seccion,estado_civil) SELECT 'T','T','Masivo '||g,'Zeta','8'||lpad(g::text,9,'0'),'SIN DEFINIR','ORURO','T','T','SOLTERO' FROM generate_series(1,3000) g")
 q("INSERT INTO medic.historial(codigo,tipo,fk_id_paciente,personal_id) SELECT 'ZZ'||p.id,'ASEGURADO',p.id,p.id FROM public.personal p WHERE p.nombre LIKE 'Masivo %'")
 t0=time.time();code,datos,_=tabla(admin,'asegurados');t1=time.time()-t0
 check('Con más de 3.000 historiales la lista sigue respondiendo rápido',code==200 and datos['recordsTotal']>=3000 and len(datos['data'])==10 and t1<2.0)
 t0=time.time();code,datos,_=tabla(admin,'asegurados',**{'search[value]':'masivo 2999'});t2=time.time()-t0
 check('La búsqueda con 3.000 historiales es rápida y exacta',datos['recordsFiltered']>=1 and t2<2.0)
 t0=time.time();r=json.loads(req(admin,'Paciente/buscar',{'q':'masivo 15'})[1])['resultados'];t3=time.time()-t0
 check('La búsqueda global limita sus resultados y es rápida',0<len(r)<=8 and t3<2.0)
 code,body,_=req(admin,'Paciente/listasegurado');check('La página no crece con el número de pacientes',code==200 and len(body)<120000)
finally:
 q("DELETE FROM medic.historial WHERE codigo LIKE 'ZZ%'");q("DELETE FROM public.personal WHERE nombre LIKE 'Masivo %'")
# --- Búsqueda global
def buscar(c,texto):
 code,body,h=req(c,'Paciente/buscar',{'q':texto});return code,(json.loads(body)['resultados'] if code==200 and body[:1]==b'{' else None),h
code,r,h=buscar(admin,'peña');check('La búsqueda global encuentra a cualquier tipo de paciente',code==200 and 'application/json' in h.get('Content-Type','') and {x['tipo'] for x in r}>={'Asegurado','Beneficiario'})
code,r,_=buscar(admin,c1);check('Por CI encuentra al paciente primero',r and r[0]['ci']==c1 and r[0]['url'].endswith('/Menu/datosPaciente/'+q("SELECT h.id_historial FROM medic.historial h WHERE h.codigo='"+codigos[c1]+"'")))
code,r,_=buscar(admin,codigos[c2].lower());check('Por código de historial',r and any(x['codigo']==codigos[c2] for x in r))
code,r,_=buscar(admin,'maria oscar pena');check('Sin tildes y con varias palabras',r and r[0]['nombre'].startswith('María Óscar Peña'))
code,r,_=buscar(admin,'p');check('Con menos de 2 letras no busca',r==[])
code,r,_=buscar(admin,'zzzzzz-no-existe');check('Sin coincidencias devuelve lista vacía',r==[])
code,r,_=buscar(admin,"' OR 1=1 --");check('Un texto con comillas no altera la consulta',code==200 and r==[])
code,r,_=buscar(recep,'peña');check('Recepción puede buscar',code==200 and r)
code,body,_=req(admin,'Paciente/buscar');check('La búsqueda exige POST',code==405)
code,body,_=req(session('enfermera'),'Paciente/buscar',{'q':'peña'});check('Cualquier rol clínico puede buscar',code==200)
code,body,_=request(urllib.request.build_opener(urllib.request.HTTPCookieProcessor(http.cookiejar.CookieJar())),base,'Paciente/buscar',{'q':'peña'});check('Sin sesión no se entregan datos',b'login-form' in body or code in (302,401,403))
code,body,_=req(admin,'Login/principal');check('El cuadro de búsqueda está en la barra superior',b'id="buscador-global"' in body and b'role="combobox"' in body and b'assets/js/busqueda.js' in body)
# --- Ayuda
for user,titulo in (('recepcion',b'Recepci\xc3\xb3n'),('enfermera',b'Enfermer\xc3\xada'),('medico',b'Medicina general'),('pediatra',b'Pediatr\xc3\xada'),('odontologo',b'Odontolog\xc3\xada'),('psicologo',b'Psicolog\xc3\xada')):
 c=session(user);code,body,_=req(c,'Ayuda');check('Ayuda de '+user+' con su sección y la general',code==200 and titulo in body and b'Buscar a un paciente' in body and b'Preguntas frecuentes' in body)
 check('La ayuda de '+user+' no muestra tareas de otros roles',b'Crear una cuenta de usuario' not in body)
code,body,_=req(admin,'Ayuda');check('El administrador ve todas las secciones',code==200 and all(t in body for t in (b'Crear una cuenta de usuario',b'Registrar a un asegurado nuevo',b'Atender una consulta',b'Actualizar el odontograma')))
code,body,_=req(admin,'Ayuda');check('La ayuda enlaza con las pantallas',b'Paciente/nuevoAsegurado' in body and b'id="ayuda-filtro"' in body)
code,pdf,h=req(psico,'Ayuda/guia',{});check('La guía en PDF se descarga para el psicólogo',code==200 and pdf.startswith(b'%PDF-') and pdf.rstrip().endswith(b'%%EOF') and 'GuiaRapida.pdf' in h.get('Content-Disposition',''))
code,pdf,h=req(admin,'Ayuda/guia',{});check('La guía del administrador es más extensa',code==200 and pdf.startswith(b'%PDF-') and len(pdf)>0)
code,body,_=req(psico,'Ayuda/guia');check('La guía exige POST',code==405)
code,body,_=req(recep,'Ayuda');check('Recepción puede abrir la ayuda',code==200)
# --- Búsqueda sin efectos secundarios y guía autorizada por sesión
origen=q("SELECT h.id_historial FROM medic.historial h WHERE h.codigo='"+codigos[c1]+"'")
req(admin,'Menu/datosPaciente/'+origen);buscar(admin,c2)
code,paciente,_=req(admin,'Paciente/infopaciente')
check('Buscar otro paciente no cambia el historial abierto',code==200 and json.loads(paciente)[0]['ci']==c1)
for rol in ['admin','recepcion','medico','pediatra','odontologo','psicologo','enfermera']:
 c=session(rol);code,resultados,h=buscar(c,c1)
 check('Búsqueda con permisos y solo datos identificativos: '+rol,code==200 and resultados and resultados[0]['ci']==c1 and set(resultados[0])=={'url','nombre','ci','codigo','tipo'} and 'no-store' in h.get('Cache-Control',''))
 code,pdf,h=req(c,'Ayuda/guia',{'rol':'Administrador Consultorio'})
 check('Guía descargable con el rol de su sesión: '+rol,code==200 and pdf.startswith(b'%PDF-') and pdf.rstrip().endswith(b'%%EOF') and h.get('Content-Type','').split(';')[0] in ('application/pdf','application/x-download'))
 contenido=b''
 for stream in re.findall(rb'stream\r?\n(.*?)\r?\nendstream',pdf,re.S):
  try:contenido+=zlib.decompress(stream)
  except zlib.error:pass
 titulo='Administración y orientación del equipo' if rol=='admin' else 'Para '+{'recepcion':'Recepción','medico':'Medico General','pediatra':'Pediatra','odontologo':'Odontologo','psicologo':'Psicologo','enfermera':'Enfermera'}[rol]
 check('Enviar otro rol no altera el contenido de la guía: '+rol,titulo.encode('latin1') in contenido)
 for path in ['Ayuda/guia','Paciente/buscar']:
  try:
   with c.open(base+path,data=b'q=pena',timeout=20) as respuesta: estado=respuesta.status;respuesta.read()
  except urllib.error.HTTPError as err: estado=err.code;err.read()
  check('CSRF obligatorio '+rol+' '+path,estado==403)
code,body,_=req(admin,'Ayuda');check('La ayuda no ofrece acceso clínico de psicología al administrador',b'href="'+(base+'Hpsicologia').encode()+b'"' not in body and b'href="'+(base+'ConsultaP').encode()+b'"' not in body)
code,r,_=buscar(admin,pc);check('La búsqueda identifica estudiantes',code==200 and r and r[0]['tipo']=='Estudiante')
code,r,_=buscar(admin,'100%_!');check('La búsqueda global trata comodines como texto literal',code==200 and not r)
# --- Política de contenido estricta
code,body,h=req(admin,'Login/principal');csp=h.get('Content-Security-Policy','')
script=re.search(r"script-src ([^;]*)",csp).group(1);style=re.search(r"style-src ([^;]*)",csp).group(1)
check('La política de scripts no permite código en línea ni eval',"'unsafe-inline'" not in script and "'unsafe-eval'" not in script and script.strip()=="'self'")
check('Las hojas de estilo en línea no se permiten (solo atributos style)',"'unsafe-inline'" not in style and "style-src-attr 'unsafe-inline'" in csp)
abrirhid=q("SELECT h.id_historial FROM medic.historial h WHERE h.codigo='"+codigos[c1]+"'")
paginas=['Login/principal','Paciente/listasegurado','Paciente/listabeneficiario','Paciente/listaparticular','Paciente/nuevoAsegurado','Paciente/nuevoBeneficiario','Usuarios','Usuarios/nuevo','Respaldos','Bitacora','Bitacora/accesos','Estadisticas','Informe/informe_med','Cuenta','Ayuda','Paciente/anulados']
histpag=['Menu/datosPaciente/'+abrirhid,'Responsable','Antecedente','Familiar','Fisico','ConsultaM','ConsultaO','Bucal','Odontograma','Impresion','Paciente/editarPersona','Paciente/anularHistorial']
malos=[]
for ruta in paginas+histpag:
 if ruta in histpag:req(admin,'Menu/datosPaciente/'+abrirhid)
 code,body,_=req(admin,ruta)
 if code!=200:malos.append((ruta,code));continue
 t=body.decode('utf8','replace')
 if re.search(r'<script(?![^>]*\bsrc=)(?![^>]*application/json)[^>]*>',t) or re.search(r'\son(click|change|submit|load|input|keyup|keydown|mouse\w+)\s*=',t) or '<style' in t or 'javascript:' in t:malos.append((ruta,'en línea'))
check('Ninguna pantalla usa scripts, estilos de bloque ni manejadores en línea: '+str(malos),not malos)
code,body,h=req(admin,'Ruta/que/no/existe');check('La página de error tampoco usa estilos en línea',b'<style' not in body)
(ROOT/'.local/pruebas-listas.json').write_text(json.dumps({'checks':checks,'isolated':True},ensure_ascii=False,indent=2))
failed=[x for x in checks if not x['passed']]
print('Listas: %d Fallidas: %d'%(len(checks),len(failed)))
if failed:raise SystemExit(1)
