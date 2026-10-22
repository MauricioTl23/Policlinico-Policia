#!/usr/bin/env python3
"""Cierre por inactividad: señal de actividad, vencimiento en el servidor y registro (base aislada)."""
from pathlib import Path
import runpy,urllib.request,urllib.error,http.cookiejar,re
ROOT=Path(__file__).resolve().parent.parent
m=runpy.run_path(str(ROOT/'scripts/dev.py'),run_name='dev_module');cfg=m['settings']();sql=m['sql'];base=cfg['APP_BASE_URL'];request=m['request']
checks=[]
def check(name,ok):
 checks.append({'name':name,'passed':bool(ok)});print(('OK  ' if ok else 'FAIL ')+name,flush=True)
def client():return urllib.request.build_opener(urllib.request.HTTPCookieProcessor(http.cookiejar.CookieJar()))
def session(user):
 c=client();code,body,_=request(c,base,'Login/consultar',{'user':user+'@pconsultorio.test','pass':cfg['DEV_PASSWORD']})
 if b'data-app-shell' not in body:raise RuntimeError('No se pudo ingresar')
 return c
def cookie(c,name):
 jar=next(h.cookiejar for h in c.handlers if isinstance(h,urllib.request.HTTPCookieProcessor));return next((x.value for x in jar if x.name==name),None)
req=lambda c,path,data=None:request(c,base,path,data)
c=session('enfermera')
code,body,_=req(c,'Login/principal')
check('Las páginas declaran el tiempo de inactividad',re.search(rb'name="poli-session-minutes" content="30"',body) is not None and b'poli-base-url' in body)
check('El script de inactividad se carga con versión',re.search(rb'assets/js/inactividad\.js\?v=\d+',body) is not None)
code,body,h=req(c,'Login/mantener',{});check('La señal de actividad responde bien con sesión',code==200 and b'"ok":true' in body and 'application/json' in h.get('Content-Type',''))
code,body,_=req(c,'Login/mantener');check('La señal de actividad exige POST',code==405)
code,body,_=req(client(),'Login/mantener',{});check('Sin sesión la señal responde 401',code==401)
# Vencimiento en el servidor: se retrocede la última actividad en el archivo de sesión
sid=cookie(c,'pconsultorio_session');path=ROOT/'application/cache/sessions'/('pconsultorio_session'+sid)
data=path.read_bytes();new=re.sub(rb'ultima_actividad\|i:(\d+);',lambda mo:b'ultima_actividad|i:'+str(int(mo.group(1))-4000).encode()+b';',data)
check('La sesión registra su última actividad',new!=data)
path.write_bytes(new)
code,body,_=req(c,'Login/principal')
check('Pasado el tiempo, la sesión vence y pide ingresar con aviso',b'login-form' in body and 'cerró por inactividad'.encode() in body)
code,body,_=req(c,'Paciente/listaparticular');check('La sesión vencida no vuelve a servir',b'login-form' in body and b'data-app-shell' not in body)
# Cierre iniciado por el navegador (motivo inactividad)
c2=session('enfermera');code,body,_=req(c2,'Login/salir',{'motivo':'inactividad'})
check('El cierre por inactividad se registra con su motivo',sql(cfg,"SELECT count(*) FROM public.accesos WHERE resultado='salida' AND detalle='Cierre por inactividad'")=='1' and b'login-form' in body)
c3=session('enfermera');req(c3,'Login/salir',{});check('Un cierre normal no lleva ese motivo',sql(cfg,"SELECT count(*) FROM public.accesos WHERE resultado='salida' AND detalle IS NULL")>='1')
# Uso normal: la actividad renueva la sesión
c4=session('enfermera')
for i in range(3):code,body,_=req(c4,'Login/principal')
check('Con actividad la sesión se mantiene',b'data-app-shell' in body)
# La pantalla de ingreso no reflejará textos de la URL
code,body,_=req(client(),'Login?sesion=<script>alert(1)</script>');check('El aviso de sesión solo acepta su valor fijo',code==200 and b'<script>alert(1)</script>' not in body)
failed=[x for x in checks if not x['passed']]
print('Sesión: %d Fallidas: %d'%(len(checks),len(failed)))
if failed:raise SystemExit(1)
