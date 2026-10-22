#!/usr/bin/env python3
"""Accesibilidad básica: estructura, nombres de controles y contraste de la paleta (base aislada)."""
from pathlib import Path
from html.parser import HTMLParser
import runpy,urllib.request,urllib.error,http.cookiejar,re
ROOT=Path(__file__).resolve().parent.parent
m=runpy.run_path(str(ROOT/'scripts/dev.py'),run_name='dev_module');cfg=m['settings']();sql=m['sql'];base=cfg['APP_BASE_URL'];request=m['request']
checks=[]
def check(name,ok):
 checks.append({'name':name,'passed':bool(ok)});print(('OK  ' if ok else 'FAIL ')+name,flush=True)
# ---------- Contraste de la paleta (WCAG 2.1) ----------
def hexrgb(h):
 h=h.strip().lstrip('#')
 if len(h)==3:h=''.join(c*2 for c in h)
 return tuple(int(h[i:i+2],16) for i in (0,2,4))
def lum(c):
 f=lambda v:(v/255)/12.92 if v/255<=0.03928 else (((v/255)+0.055)/1.055)**2.4
 r,g,b=map(f,c);return 0.2126*r+0.7152*g+0.0722*b
def ratio(a,b):
 la,lb=sorted((lum(a),lum(b)),reverse=True);return (la+0.05)/(lb+0.05)
css=(ROOT/'assets/css/identidad.css').read_text()
def variables(bloque):return {k:v.strip() for k,v in re.findall(r'--([\w-]+):\s*(#[0-9a-fA-F]{3,6})\b',bloque)}
claro=variables(re.search(r':root\{(.*?)\n\}',css,re.S).group(1))
oscuro=variables(re.search(r':root\[data-theme="dark"\]\{(.*?)\n  \}',css,re.S).group(1))
surface_c=(255,255,255);surface_d=hexrgb(oscuro['surface'])
pares=[('claro','texto sobre fondo de tarjeta',hexrgb(claro['text']),surface_c,4.5),('claro','títulos sobre tarjeta',hexrgb(claro['ink']),surface_c,4.5),
 ('claro','texto secundario sobre tarjeta',hexrgb(claro['muted']),surface_c,4.5),('claro','texto secundario sobre el fondo',hexrgb(claro['muted']),hexrgb(claro['canvas']),4.5),
 ('claro','enlaces verdes sobre tarjeta',hexrgb(claro['teal']),surface_c,4.5),('claro','texto blanco sobre botón principal',(255,255,255),hexrgb(claro['btn']),4.5),
 ('claro','texto oscuro sobre dorado',(43,33,0),hexrgb(claro['gold']),4.5),('claro','rojo de acciones de riesgo sobre tarjeta',hexrgb(claro['red']),surface_c,4.5),
 ('claro','texto del menú sobre fondo verde',hexrgb(claro['nav-muted']),hexrgb(claro['nav']),4.5),
 ('oscuro','texto sobre fondo de tarjeta',hexrgb(oscuro['text']),surface_d,4.5),('oscuro','títulos sobre tarjeta',hexrgb(oscuro['ink']),surface_d,4.5),
 ('oscuro','texto secundario sobre tarjeta',hexrgb(oscuro['muted']),surface_d,4.5),('oscuro','texto secundario sobre el fondo',hexrgb(oscuro['muted']),hexrgb(oscuro['canvas']),4.5),
 ('oscuro','enlaces verdes sobre tarjeta',hexrgb(oscuro['teal']),surface_d,4.5),('oscuro','texto blanco sobre botón principal',(255,255,255),hexrgb(oscuro['btn']),4.5),
 ('oscuro','texto del menú sobre fondo verde',hexrgb(oscuro['nav-muted']),hexrgb(oscuro['nav']),4.5)]
for modo,nombre,fg,bg,minimo in pares:
 r=ratio(fg,bg);check('Contraste %s · %s: %.1f:1 (mínimo %.1f)'%(modo,nombre,r,minimo),r>=minimo)
# ---------- Estructura de las pantallas ----------
class Dom(HTMLParser):
 VOID={'input','img','br','hr','meta','link'}
 def __init__(s):
  super().__init__();s.stack=[];s.ids=[];s.labels_for=set();s.controls=[];s.imgs=[];s.names=[];s.h1=0;s.main=False;s.skip=False;s.nav=False;s.lang=None;s.tables=[];s.aria_ctrl=[]
 def handle_starttag(s,tag,attrs):
  a=dict(attrs)
  if a.get('id'):s.ids.append(a['id'])
  if tag=='html':s.lang=a.get('lang')
  if tag=='h1':s.h1+=1
  if tag=='main':s.main=True
  if tag=='nav':s.nav=True
  if tag=='a' and 'skip-link' in (a.get('class') or ''):s.skip=True
  if tag=='label' and a.get('for'):s.labels_for.add(a['for'])
  if a.get('aria-controls'):s.aria_ctrl.append(a['aria-controls'])
  if tag=='table':s.tables.append({'th':0,'pres':a.get('role')=='presentation'})
  if tag=='th' and s.tables:s.tables[-1]['th']+=1
  if tag=='img':s.imgs.append(a)
  if tag in ('input','select','textarea'):
   if not (tag=='input' and (a.get('type') or 'text') in ('hidden','submit','button','image','reset')):
    s.controls.append({'tag':tag,'a':a,'in_label':any(x[0]=='label' for x in s.stack)})
  if tag in ('button','a','summary'):s.names.append({'tag':tag,'a':a,'text':'','open':True});s.stack.append((tag,len(s.names)-1))
  elif tag=='label':s.stack.append((tag,-1))
  elif tag not in s.VOID:s.stack.append((tag,-1))
 def handle_endtag(s,tag):
  for i in range(len(s.stack)-1,-1,-1):
   if s.stack[i][0]==tag:del s.stack[i:];break
 def handle_data(s,d):
  for t,i in s.stack:
   if i>=0:s.names[i]['text']+=d
def revisar(html,ruta):
 d=Dom();d.feed(html);p=[]
 if d.lang!='es':p.append('falta lang="es"')
 if d.h1<1:p.append('sin h1')
 if not d.main:p.append('sin <main>')
 if len(d.ids)!=len(set(d.ids)):p.append('ids repetidos: '+str(sorted({i for i in d.ids if d.ids.count(i)>1}))[:80])
 for im in d.imgs:
  if 'alt' not in im:p.append('imagen sin alt')
 for c in d.controls:
  a=c['a']
  if not (c['in_label'] or a.get('aria-label') or a.get('aria-labelledby') or a.get('title') or (a.get('id') and a['id'] in d.labels_for)):p.append('control sin nombre: %s#%s'%(c['tag'],a.get('id') or a.get('name')))
 for n in d.names:
  a=n['a']
  if n['tag']=='a' and not a.get('href') and not a.get('data-toggle'):continue
  if not (n['text'].strip() or a.get('aria-label') or a.get('aria-labelledby') or a.get('title')):p.append('%s sin nombre: %s'%(n['tag'],a.get('class') or a.get('href') or ''))
 for t in d.tables:
  if t['th']==0 and not t['pres']:p.append('tabla sin encabezados')
 for ref in d.aria_ctrl:
  if ref not in d.ids:p.append('aria-controls sin destino: '+ref)
 return d,p
def session(user):
 c=urllib.request.build_opener(urllib.request.HTTPCookieProcessor(http.cookiejar.CookieJar()))
 code,body,_=request(c,base,'Login/consultar',{'user':user+'@pconsultorio.test','pass':cfg['DEV_PASSWORD']})
 if b'data-app-shell' not in body:raise RuntimeError('No se pudo ingresar como '+user)
 return c
req=lambda c,path,data=None:request(c,base,path,data)
admin=session('admin');q=lambda s:sql(cfg,s)
ci=m['new_test_ci'](cfg)
req(admin,'Paciente/guardarAsegurado',{'ci':ci,'grado':'CABO','nombre':'Accesible','paterno':'Prueba','materno':'','fechanac':'1990-01-01','genero':'MASCULINO','civil':'SOLTERO','sangre':'','lugarnac':'','profesion':'','telefono':'','celular':'','direc':'','contacto':'','contacto_parentesco':'','contacto_celular':'','contacto_domicilio':''})
hid=q("SELECT h.id_historial FROM public.personal p JOIN medic.historial h ON h.tipo='ASEGURADO' AND h.fk_id_paciente=p.id WHERE p.ci='"+ci+"'")
publicas=['','Ruta/inexistente']
generales=['Login/principal','Paciente/listasegurado','Paciente/listabeneficiario','Paciente/listaparticular','Paciente/nuevoAsegurado','Paciente/nuevoBeneficiario','Usuarios','Usuarios/nuevo','Respaldos','Bitacora','Bitacora/accesos','Estadisticas','Informe/informe_med','Informe/informe_psi','Cuenta','Ayuda','Paciente/anulados']
historial=['Menu/datosPaciente/'+hid,'Responsable','Antecedente','Familiar','Fisico','ConsultaM','ConsultaM/pediatria','ConsultaO','Bucal','Odontograma','Impresion','Paciente/editarPersona','Paciente/anularHistorial']
todos=[]
for ruta in publicas:
 c=urllib.request.build_opener(urllib.request.HTTPCookieProcessor(http.cookiejar.CookieJar()));code,body,_=request(c,base,ruta);todos.append((ruta or 'Ingreso',body.decode('utf8','replace')))
for ruta in generales:code,body,_=req(admin,ruta);todos.append((ruta,body.decode('utf8','replace')))
for ruta in historial:
 req(admin,'Menu/datosPaciente/'+hid);code,body,_=req(admin,ruta);todos.append((ruta,body.decode('utf8','replace')))
for ruta,html in todos:
 if ruta=='Ruta/inexistente':
  check('Error 404: idioma, título y enlace de regreso','lang="es"' in html and '<h1>' in html and 'Volver al inicio' in html);continue
 d,p=revisar(html,ruta)
 if ruta=='Ingreso':
  p=[x for x in p if x!='sin <main>' or d.main]
 check('Accesibilidad de «%s»%s'%(ruta,(': '+'; '.join(p[:4])) if p else ''),not p)
# Elementos de navegación comunes
d,_=revisar(todos[2][1],'inicio')
check('La barra lateral y el enlace «Ir al contenido» existen',d.nav and d.skip and d.main)
failed=[c for c in checks if not c['passed']]
print('Accesibilidad: %d Fallidas: %d'%(len(checks),len(failed)))
if failed:raise SystemExit(1)
