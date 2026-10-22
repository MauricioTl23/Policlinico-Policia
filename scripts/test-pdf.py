#!/usr/bin/env python3
"""Documentos PDF: membrete, contenido, acentos, páginas y informes (base aislada)."""
from pathlib import Path
import runpy,urllib.request,urllib.error,http.cookiejar,re,zlib,datetime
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
def text_of(pdf):
 out=b''
 for s in re.findall(rb'stream\r?\n(.*?)\r?\nendstream',pdf,re.S):
  try:d=zlib.decompress(s)
  except Exception:continue
  if b'BT' in d and b'ET' in d and b' Tj' in d:out+=d   # solo contenido de páginas, no imágenes
 return out
def valid(code,pdf):return code==200 and pdf.startswith(b'%PDF-') and pdf.rstrip().endswith(b'%%EOF') and b'Warning' not in pdf[:300] and b'A PHP Error' not in pdf
admin=session('admin');psico=session('psicologo');odonto=session('odontologo')
req=lambda c,path,data=None:request(c,base,path,data)
q=lambda query:sql(cfg,query)
ci=m['new_test_ci'](cfg)
long_text='Texto largo de prueba para comprobar el ajuste de líneas. '*12+'FINAL-DEL-TEXTO'
req(admin,'Paciente/guardarAsegurado',{'ci':ci,'grado':'CABO','nombre':'maría óscar','paterno':'peña','materno':'núñez','fechanac':'1990-05-17','lugarnac':'oruro','genero':'FEMENINO','civil':'CASADO','sangre':'O+','profesion':'enfermera','telefono':'','celular':'71234567','direc':'calle año 1','contacto':'Contacto Ángel','contacto_parentesco':'esposo','contacto_celular':'76543210','contacto_domicilio':''})
pid,hid=q("SELECT p.id||'|'||h.id_historial FROM public.personal p JOIN medic.historial h ON h.tipo='ASEGURADO' AND h.fk_id_paciente=p.id WHERE p.ci='"+ci+"'").split('|')
def abrir(c):req(c,'Menu/datosPaciente/'+hid)
cie=q("SELECT min(id_cie10) FROM medic.cie10")
for c in (admin,psico,odonto):abrir(c)
for fc in ('80','72'):
 abrir(admin);req(admin,'Signo/storea',{'idhist':hid,'talla':'165','peso':'62','tempt':'36.7','fc':fc,'pa':'110/70','fr':'16'})
signs=q("SELECT id_signo FROM medic.consulta_signo_vital WHERE fk_id_historial="+hid+" ORDER BY id_signo").split('\n')
abrir(admin);req(admin,'ConsultaM/store',{'subjet':'Dolor de garganta con tos','objet':long_text,'trata':'Paracetamol cada 8 horas','resumen':'Cuadro leve','cie10':cie,'idsigno':signs[0]})
tooth=q("SELECT min(id_odonto) FROM medic.odontograma WHERE fk_id_historial="+hid)
abrir(odonto);req(odonto,'ConsultaO/storeodn',{'diag':'Caries profunda','trata':'Obturación con resina','resumen':'Pieza restaurada','idodonto':tooth,'cie10':cie,'idsigno':signs[1]})
abrir(psico);req(psico,'Hpsicologia/store',{'resumen':'Estrés laboral sostenido','valorado':'Entrevista clínica','iq':'Promedio','depre':'Sin indicadores','ansie':'Ansiedad situacional','person':'Responsable','hsocial':'Buenas','conducta':'Colaboradora','prelim':'Reacción de ajuste','recomen':long_text})
abrir(psico);req(psico,'ConsultaP/store',{'fecha':datetime.date.today().isoformat(),'hora':'10:00','actividad':'EVALUACION','nivel':'INDIVIDUAL','obser':'Consulta de prueba','cie10':cie})
hoy=datetime.date.today().isoformat()
def pdf(c,path,data=None,abre=True):
 if abre:abrir(c)
 code,body,h=req(c,path,data);return code,body,h
# Historial completo
code,body,h=pdf(admin,'Impresion/prueba',{'antecedente':'on','fisico':'on','bucal':'on','familiar':'on'});t=text_of(body)
check('Historial: PDF válido y descargable',valid(code,body) and 'Historial.pdf' in h.get('Content-Disposition',''))
check('Historial: título, secciones y acentos correctos',b'HISTORIA CL\xcdNICA' in t and b'DATOS PERSONALES' in t and b'Mar\xeda \xd3scar' in t and b'Pe\xf1a' in t and b'\xc3' not in t)
check('Historial: escudo y sello en el membrete',len(re.findall(rb'/Subtype /Image',body))>=2)
check('Historial: numeración de páginas resuelta',b'{nb}' not in t and re.search(rb'P\xe1gina 1 de \d',t))
check('Historial: incluye todas las secciones pedidas',all(s in t for s in (b'ANTECEDENTES PERSONALES',b'GRUPO FAMILIAR',b'EXAMEN F\xcdSICO',b'EXAMEN BUCAL')))
code,body,h=pdf(admin,'Impresion/prueba',{});t=text_of(body)
check('Historial sin secciones opcionales solo trae lo básico',valid(code,body) and b'DATOS PERSONALES' in t and b'EXAMEN BUCAL' not in t)
# Seguimientos
for path,archivo,titulo,esperado in (('Impresion/consulta_medica','ConsultaMedicina.pdf',b'SEGUIMIENTO M\xc9DICO',b'FINAL-DEL-TEXTO'),('Impresion/consulta_odonto','ConsultaOdontologia.pdf',b'SEGUIMIENTO ODONTOL\xd3GICO',b'Obturaci\xf3n con resina')):
 code,body,h=pdf(odonto if 'odonto' in path else admin,path,{'fecini':'2020-01-01'});t=text_of(body)
 check(titulo.decode('latin1')+': PDF válido y descargable',valid(code,body) and archivo in h.get('Content-Disposition',''))
 check(titulo.decode('latin1')+': muestra la consulta completa, sin cortar el texto',titulo in t and esperado in t)
code,body,h=pdf(admin,'Impresion/consulta_Pediat',{'fecini':'2020-01-01'});t=text_of(body)
check('Pediatría sin consultas muestra aviso y no falla',valid(code,body) and b'No hay consultas' in t)
code,body,h=pdf(admin,'Impresion/consulta_medica',{'fecini':'no-es-fecha'});check('Fecha inválida se rechaza sin generar un PDF roto',code==422 and not body.startswith(b'%PDF'))
code,body,h=pdf(admin,'Impresion/consulta_medica',{'fecini':'2999-01-01'});check('Fecha futura se rechaza',code==422)
# Odontograma en el historial
abrir(odonto);code,body,h=req(odonto,'Odontograma/update',{'idodont':tooth,'estado':'EXTRACCION NECESARIA','centro':'REQUIERE','arriba':'NORMAL','abajo':'REALIZADO','izquierda':'NORMAL','derecha':'NORMAL'})
code,body,h=pdf(admin,'Impresion/prueba',{'odontograma':'on'});t=text_of(body)
check('Odontograma: PDF válido con la rejilla de piezas y sus hallazgos',valid(code,body) and b'ODONTOGRAMA' in t and b'HALLAZGOS POR PIEZA' in t and b'Extracci\xf3n Necesaria' in t and b' XN' in t.replace(b'(XN)',b' XN'))
check('Odontograma: dibuja las 52 piezas con su numeración',all((b'('+n+b')') in t for n in (b'18',b'11',b'28',b'48',b'38',b'55',b'65',b'85',b'75')))
check('Odontograma: incluye la leyenda de colores',b'Requiere tratamiento' in t and b'Tratamiento realizado' in t)
code,body,h=pdf(admin,'Impresion/prueba',{});check('Sin marcar odontograma no se incluye',b'ODONTOGRAMA' not in text_of(body))
# Hoja de psicología
pid_psi=q("SELECT id_psicologia FROM medic.historial_psi WHERE fk_id_historial="+hid+" LIMIT 1")
code,body,h=pdf(psico,'Impresion/hojapsi/'+pid_psi);t=text_of(body)
check('Hoja de psicología: PDF válido con firma y texto largo',valid(code,body) and b'EVALUACI\xd3N PSICOL\xd3GICA' in t and b'FINAL-DEL-TEXTO' in t and b'Firma y sello' in t)
# Informes en hoja horizontal
def horizontal(pdf_bytes):
 box=re.search(rb'/MediaBox \[0 0 ([\d.]+) ([\d.]+)\]',pdf_bytes);return box and float(box.group(1))>float(box.group(2))
for c,path,titulo,fila in ((admin,'Informe/imp_inf_med',b'PARTE DIARIO',b'Mar\xeda'),(admin,'Informe/imp_inf_odn',b'PARTE DIARIO',b'Mar\xeda'),(admin,'Informe/imp_inf_ped',b'PARTE DIARIO',b''),(psico,'Informe/imp_inf_psi',b'PARTE MENSUAL',b'Mar\xeda')):
 code,body,h=req(c,path,{'fec1':hoy});t=text_of(body)
 check(path+': PDF horizontal válido con membrete y firmas',valid(code,body) and horizontal(body) and titulo in t and b'FIRMA DEL' in t and len(re.findall(rb'/Subtype /Image',body))>=2)
 check(path+': muestra sus datos o el aviso de día sin atenciones',(fila in t) if fila else b'No hay atenciones' in t)
check('Informe de psicología incluye totales por sexo y tipo',b'FEMENINO' in text_of(req(psico,'Informe/imp_inf_psi',{'fec1':hoy})[1]))
code,body,h=req(admin,'Informe/imp_med_est',{'fec':hoy,'esbapol':'ESBAPOL HUANUNI'});check('Informe de estudiantes genera un PDF horizontal válido',valid(code,body) and horizontal(body) and b'INFORME MENSUAL' in text_of(body))
# Sin consultas el día pedido
code,body,h=req(admin,'Informe/imp_inf_med',{'fec1':'2001-01-01'});check('Informe de un día sin atenciones muestra aviso',valid(code,body) and b'No hay atenciones' in text_of(body))
failed=[c for c in checks if not c['passed']]
print('PDF: %d Fallidas: %d'%(len(checks),len(failed)))
if failed:raise SystemExit(1)
