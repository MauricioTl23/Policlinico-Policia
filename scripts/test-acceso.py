#!/usr/bin/env python3
"""Bloqueo por intentos repetidos, registro de accesos y su consulta administrativa (base aislada)."""
from pathlib import Path
import runpy,urllib.request,urllib.error,urllib.parse,http.cookiejar,datetime,re,json
ROOT=Path(__file__).resolve().parent.parent
m=runpy.run_path(str(ROOT/'scripts/dev.py'),run_name='dev_module');cfg=m['settings']();sql=m['sql'];base=cfg['APP_BASE_URL'];request=m['request']
checks=[]
def check(name,ok):
 checks.append({'name':name,'passed':bool(ok)});print(('OK  ' if ok else 'FAIL ')+name,flush=True)
def client():return urllib.request.build_opener(urllib.request.HTTPCookieProcessor(http.cookiejar.CookieJar()))
def attempt(user,password,c=None):
 c=c or client();return c,request(c,base,'Login/consultar',{'user':user,'pass':password})
def ok_login(body):return b'data-app-shell' in body
def locked(code,body):return code==429 and 'bloqueó temporalmente'.encode() in body
def rows(where='true'):return sql(cfg,"SELECT count(*) FROM public.accesos WHERE "+where)
def reset():m['maintenance_sql'](cfg,'TRUNCATE public.accesos')
PW=cfg['DEV_PASSWORD'];ENF='enfermera@pconsultorio.test';MED='medico@pconsultorio.test'
check('Los fallos del resto de la suite no se acercan al límite por equipo',int(rows("resultado='fallido'"))<40)
reset()
# 1. Fallos normales y bloqueo al quinto intento
for i in range(1,5):
 _,(code,body,_h)=attempt(ENF,'incorrecta-'+str(i));check('Intento fallido %d: mensaje genérico sin bloqueo'%i,code==200 and 'no son correctas'.encode() in body)
_,(code,body,h)=attempt(ENF,'incorrecta-5')
check('Quinto fallo bloquea con aviso de espera',locked(code,body) and 'minutos'.encode() in body and int(h.get('Retry-After','0'))>0)
_,(code,body,_h)=attempt(ENF,PW);check('Con la cuenta bloqueada ni la contraseña correcta ingresa',locked(code,body) and not ok_login(body))
_,(code,body,_h)=attempt('  '+ENF.upper()+'  ',PW);check('El bloqueo ignora mayúsculas y espacios',locked(code,body))
check('Los intentos bloqueados quedan registrados',rows("resultado='bloqueado' AND cuenta_texto='"+ENF+"'")=='2')
_,(code,body,_h)=attempt(MED,PW);check('Otra cuenta del mismo equipo sigue ingresando',code==200 and ok_login(body))
# 2. Caducidad del bloqueo
sql(cfg,"UPDATE public.accesos SET fecha=fecha-interval '16 minutes'")
c,(code,body,_h)=attempt(ENF,PW);check('Pasados 15 minutos la cuenta vuelve a ingresar',code==200 and ok_login(body))
# 3. Un ingreso correcto reinicia el conteo
reset()
for i in range(3):attempt(ENF,'mala')
_,(code,body,_h)=attempt(ENF,PW);check('Ingreso correcto antes del límite',ok_login(body))
for i in range(3):_,(code,body,_h)=attempt(ENF,'mala')
check('El ingreso correcto reinició el conteo de fallos',code==200 and not locked(code,body))
# 4. Cuentas inexistentes se tratan igual (sin revelar cuáles existen)
reset()
for i in range(5):_,(code,body,_h)=attempt('no.existe@pconsultorio.test','x'+str(i))
check('Una cuenta inexistente se bloquea igual que una real',locked(code,body))
reset()
# 5. Entradas anómalas
c=client();code,body,_h=request(c,base,'Login/consultar',{'user[]':'a','pass':'b'})
check('Campos repetidos no provocan error',code==200 and 'no son correctas'.encode() in body and b'Fatal error' not in body)
long_user='x'*600;_,(code,body,_h)=attempt(long_user,'x');check('Cuenta muy larga se recorta',code==200 and sql(cfg,"SELECT max(length(cuenta_texto)) FROM public.accesos")=='255')
# 6. Registro de ingresos y salidas
reset();c,(code,body,_h)=attempt(ENF,PW)
acct=sql(cfg,"SELECT id FROM public.users WHERE email='"+ENF+"'")
check('Ingreso correcto registrado con cuenta e IP',sql(cfg,"SELECT cuenta_id||'|'||ip||'|'||resultado FROM public.accesos WHERE resultado='correcto'")==acct+'|127.0.0.1|correcto')
code,body,_h=request(c,base,'Login/salir',{});check('Cierre de sesión registrado',rows("resultado='salida' AND cuenta_id="+acct)=='1')
check('Nunca se guarda la contraseña',rows("cuenta_texto LIKE '%"+PW[:8]+"%' OR navegador LIKE '%"+PW[:8]+"%'")=='0')
# 7. Consulta administrativa
adm=client();attempt('admin@pconsultorio.test',PW,adm)
req=lambda cl,path:request(cl,base,path)
attempt('<script>alert(1)</script>','x')
code,body,_h=req(adm,'Bitacora/accesos');check('Administrador consulta los accesos',code==200 and b'Accesos al sistema' in body and ENF.encode() in body)
check('El texto escrito en la cuenta se muestra escapado',b'<script>alert(1)</script>' not in body and b'&lt;script&gt;' in body)
code,body,_h=req(adm,'Bitacora/accesos?resultado=fallido');check('Filtro por resultado',code==200 and b'Intento fallido' in body and 'Ingreso correcto'.encode() not in body.split(b'<tbody>')[1])
code,body,_h=req(adm,'Bitacora/accesos?cuenta='+urllib.parse.quote('50%'));check('Filtro de cuenta no interpreta comodines',code==200 and b'No hay accesos registrados' in body)
for q in ('desde=2026-02-30','resultado=otro','pagina=0','pagina[]=1','cuenta[]=a','desde=2000-01-01','hasta=2999-01-01'):
 code,body,_h=req(adm,'Bitacora/accesos?'+q);check('Filtro inválido rechazado: '+q,code==400 and b'Database Error' not in body)
code,body,_h=request(adm,base,'Bitacora/accesos',{});check('Accesos no admite escritura',code==405)
for user in ('recepcion','medico','enfermera'):
 cl=client();attempt(user+'@pconsultorio.test',PW,cl);code,body,_h=req(cl,'Bitacora/accesos');check('Acceso denegado a '+user,code==403)
code,body,_h=req(client(),'Bitacora/accesos');check('Sin sesión vuelve al ingreso',b'login-form' in body)
# 7b. Desbloqueo por el administrador
reset();ENF2='enfermera@pconsultorio.test'
for i in range(5):attempt(ENF2,'mala'+str(i))
_,(code,body,_h)=attempt(ENF2,PW);check('La cuenta de prueba está bloqueada antes de desbloquear',locked(code,body))
code,body,_h=req(adm,'Usuarios');check('Usuarios muestra la cuenta como bloqueada con su botón',code==200 and b'Bloqueada' in body and b'Desbloquear' in body)
tok=re.search(rb'name="token" value="([0-9a-f]+)"',body).group(1).decode()
uid=sql(cfg,"SELECT id FROM public.users WHERE email='"+ENF2+"'")
code,body,_h=req(adm,'Usuarios/desbloquear/'+uid);check('Desbloquear exige POST',code==405)
code,body,_h=request(adm,base,'Usuarios/desbloquear/'+uid,{'token':'incorrecto'});check('Desbloquear exige el token del formulario',code==403 and locked(*attempt(ENF2,PW)[1][:2]))
for user in ('medico','recepcion'):
 cl=client();attempt(user+'@pconsultorio.test',PW,cl);code,body,_h=request(cl,base,'Usuarios/desbloquear/'+uid,{'token':tok});check('Sin rol de administrador no se desbloquea: '+user,code==403)
code,body,_h=request(adm,base,'Usuarios/desbloquear/'+uid,{'token':tok});check('El administrador desbloquea y vuelve a Usuarios con aviso',code==200 and 'se desbloqueó'.encode() in body and b'Bloqueada' not in body)
_,(code,body,_h)=attempt(ENF2,PW);check('Tras el desbloqueo la cuenta ingresa de inmediato',code==200 and ok_login(body))
check('El desbloqueo queda registrado con quién lo hizo',rows("resultado='desbloqueado' AND cuenta_id="+uid+" AND detalle LIKE 'Desbloqueada por la cuenta #%'")=='1')
code,body,_h=req(adm,'Bitacora/accesos?resultado=desbloqueado');check('La consulta de accesos muestra el desbloqueo',code==200 and 'Desbloqueo por administrador'.encode() in body)
code,body,_h=request(adm,base,'Usuarios/desbloquear/'+uid,{'token':tok});check('Desbloquear una cuenta sin bloqueo avisa sin error',code==200 and 'no estaba bloqueada'.encode() in body)
for i in range(5):attempt(ENF2,'otra'+str(i))
_,(code,body,_h)=attempt(ENF2,PW);check('Si vuelve a fallar, el bloqueo vuelve a aplicar',locked(code,body))
code,body,_h=req(adm,'Usuarios/editar/'+uid);check('La gestión de la cuenta ofrece desbloquear',b'Desbloquear ahora' in body)
reset()
# 8. Mantenimiento: depura registros y logs antiguos tras un ingreso
sql(cfg,"INSERT INTO public.accesos(fecha,cuenta_texto,ip,resultado) VALUES (now()-interval '500 days','viejo@x','127.0.0.1','fallido')")
old=ROOT/'application/logs/log-2020-01-01.php';old.write_text("<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>\n");import os;os.utime(old,(1577836800,1577836800))
attempt('admin@pconsultorio.test',PW)
check('Registros de accesos antiguos depurados',rows("cuenta_texto='viejo@x'")=='0')
check('Logs antiguos depurados',not old.exists())
if old.exists():old.unlink()
reset()
failed=[c for c in checks if not c['passed']]
print('Accesos: %d Fallidas: %d'%(len(checks),len(failed)))
if failed:raise SystemExit(1)
