#!/usr/bin/env python3
"""Exercise account lifecycle using disposable staff and isolated HTTP sessions."""
from pathlib import Path
import runpy,urllib.request,http.cookiejar,secrets,re,json
ROOT=Path(__file__).resolve().parent.parent
m=runpy.run_path(str(ROOT/'scripts/dev.py'),run_name='dev_module');cfg=m['settings']();base=cfg['APP_BASE_URL'];request=m['request'];sql=m['sql']
checks=[];suffix=secrets.token_hex(6);ci=m['new_test_ci'](cfg);email='test-'+suffix+'@pconsultorio.test';password='Prueba-Acceso-'+suffix;newpassword='Nueva-Clave-'+suffix
errors=[b'A PHP Error',b'Fatal error',b'Warning:',b'Database Error',b'An uncaught Exception']
def client():return urllib.request.build_opener(urllib.request.HTTPCookieProcessor(http.cookiejar.CookieJar()))
def req(c,path,data=None):return request(c,base,path,data)
def check(name,ok):
 checks.append({'name':name,'passed':bool(ok)});print(('OK  ' if ok else 'FAIL ')+name,flush=True)
def token(c,path):
 code,body,_=req(c,path);match=re.search(rb'name="token" value="([a-f0-9]+)"',body)
 if code!=200 or not match:raise RuntimeError('Formulario no disponible: '+path+' '+str(code)+' '+body[:300].decode(errors='replace'))
 return match[1].decode()
def login(c,email=email,pw=password):return req(c,'Login/consultar',{'user':email,'pass':pw})
def logged(body):return b'data-app-shell' in body and not any(e in body for e in errors)
admin=client();login(admin,'admin@pconsultorio.test',cfg['DEV_PASSWORD'])
form={'token':token(admin,'Usuarios/nuevo'),'ci':ci,'nombre':'PRUEBA CUENTA','apellido_paterno':'AUTOMATICA','apellido_materno':'LOCAL','grado':'DRA.','unidad':'CONSULTORIO PRUEBA','email':email,'rol':'Recepcion','alta':'1','password':password,'password_confirm':password}
try:
 for path in ['Usuarios','Usuarios/nuevo','Usuarios/editar/1','Usuarios/guardar','Cuenta']:
  code,body,_=req(client(),path,{} if 'guardar' in path else None);check('Sin sesión: '+path,code==200 and b'login-form' in body)
 for role in ['medico','pediatra','odontologo','psicologo','enfermera','recepcion']:
  c=client();login(c,role+'@pconsultorio.test',cfg['DEV_PASSWORD'])
  for path in ['Usuarios','Usuarios/nuevo','Usuarios/editar/1','Usuarios/guardar']:
   code,body,_=req(c,path,form if 'guardar' in path else None);check('Bloqueo '+role+' '+path,code==403)
  code,body,_=req(c,'Cuenta');check('Cambio propio disponible '+role,code==200 and logged(body))
 code,body,_=req(admin,'Usuarios');check('Listado administrativo',code==200 and logged(body))
 code,body,_=req(admin,'Usuarios/nuevo');check('Formulario ofrece rol Recepción',b'value="Recepcion"' in body)
 code,_,_=req(admin,'Usuarios/guardar');check('GET no modifica cuentas',code==405)
 code,_,_=req(admin,'Usuarios/guardar',dict(form,token='incorrecto'));check('CSRF rechazado',code==403)
 for key,value,label in [('ci','SXSWI11232','CI con letras al inicio'),('email','no-correo','Correo inválido'),('rol','Administrador','Rol ajeno al módulo'),('password','corta','Contraseña corta'),('password_confirm','distinta','Confirmación diferente'),('unidad','','Unidad obligatoria')]:
  code,body,_=req(admin,'Usuarios/guardar',dict(form,**{key:value}));check(label,code==422 and not any(e in body for e in errors) and password.encode() not in body)
 code,body,_=req(admin,'Usuarios/guardar',form);check('Crear personal y cuenta desde formulario',code==200 and logged(body) and email.encode() in body)
 uid=sql(cfg,"SELECT id FROM public.users WHERE email='"+email+"'");pid=sql(cfg,"SELECT personal_id FROM public.users WHERE email='"+email+"'")
 if not uid:raise RuntimeError('No se creó la cuenta')
 check('Cuenta nueva guarda rol de Recepción',sql(cfg,'SELECT rol FROM public.users WHERE id='+uid)=='Recepcion')
 check('Contraseña almacenada como bcrypt',sql(cfg,"SELECT password LIKE '$2%' FROM public.users WHERE id="+uid)=='t')
 c=client();code,body,_=login(c,email.upper());check('Ingreso con cuenta recién creada y correo sin distinción de mayúsculas',code==200 and logged(body))
 code,body,_=req(admin,'Usuarios/guardar',dict(form,ci=ci+'1'));check('Correo duplicado rechazado',code==422)
 code,body,_=req(admin,'Usuarios/guardar',dict(form,email='otro-'+email));check('CI existente requiere vínculo',code==422)
 code,body,_=req(admin,'Usuarios/nuevo?ci='+ci);check('Búsqueda detecta funcionario con cuenta',code==200 and b'Ya tiene cuenta' in body)
 edit=dict(form,token=token(admin,'Usuarios/editar/'+uid),password='',password_confirm='')
 code,_,_=req(admin,'Usuarios/guardar/'+uid,dict(edit,alta='0'));check('Desactivar cuenta',code==200)
 code,body,_=req(c,'Login/principal');check('Sesión activa revocada tras desactivación',b'login-form' in body)
 c=client();code,body,_=login(c);check('Cuenta desactivada no ingresa',b'login-form' in body)
 req(admin,'Usuarios/guardar/'+uid,edit);code,body,_=login(c);check('Reactivar conserva contraseña',logged(body))
 req(admin,'Usuarios/guardar/'+uid,dict(edit,rol='Pediatra'));code,body,_=req(c,'Paciente/listaparticular');check('Cambio de rol revoca sesión anterior',b'login-form' in body)
 code,body,_=login(c);check('Nuevo rol aplicado al ingresar',logged(body) and b'Pediatra' in body)
 req(admin,'Usuarios/guardar/'+uid,dict(edit,rol='Recepcion'));code,body,_=req(c,'Login/principal');check('Volver a Recepción revoca sesión clínica',b'login-form' in body)
 code,body,_=login(c);check('Recepción ingresa después del cambio de rol',logged(body))
 code,body,_=req(c,'ConsultaM');check('Rol cambiado ya no accede al área clínica',code==403)
 req(admin,'Usuarios/guardar/'+uid,dict(edit,password=newpassword,password_confirm=newpassword));code,body,_=req(c,'Login/principal');check('Restablecer contraseña revoca sesión',b'login-form' in body)
 code,body,_=login(client());check('Contraseña anterior deja de funcionar',b'login-form' in body)
 c=client();code,body,_=login(c,pw=newpassword);check('Contraseña restablecida funciona',logged(body))
 t=token(c,'Cuenta');own={'token':t,'actual':'incorrecta','password':password,'password_confirm':password}
 code,body,_=req(c,'Cuenta',own);check('Cambio propio exige contraseña actual',code==422)
 code,body,_=req(c,'Cuenta',dict(own,actual=newpassword,token='incorrecto'));check('Cambio propio protegido por CSRF',code==403)
 other=client();login(other,pw=newpassword)
 code,body,_=req(c,'Cuenta',dict(own,actual=newpassword));check('Cambio propio cierra sesión',b'login-form' in body)
 code,body,_=req(other,'Login/principal');check('Cambio propio revoca otras sesiones',b'login-form' in body)
 code,body,_=login(client());check('Nueva contraseña personal funciona',logged(body))
 aid=sql(cfg,"SELECT id FROM public.users WHERE email='admin@pconsultorio.test'");adminedit=dict(form,token=token(admin,'Usuarios/editar/'+aid),email='admin@pconsultorio.test',rol='Administrador Consultorio',password='',password_confirm='')
 for update,label in [({'alta':'0'},'No desactiva su propia cuenta'),({'rol':'Medico General'},'No degrada su propio rol'),({'password':password,'password_confirm':password},'Restablecimiento propio usa Mi contraseña')]:
  code,_,_=req(admin,'Usuarios/guardar/'+aid,dict(adminedit,**update));check(label,code==422)
 # Staff without a login: remove just the disposable access and link that same staff record.
 sql(cfg,'DELETE FROM public.users WHERE id='+uid)
 code,body,_=req(admin,'Usuarios/nuevo?ci='+ci);check('Búsqueda ofrece vínculo al personal existente',code==200 and b'name="personal_id"' in body and b'Ya tiene cuenta' not in body)
 code,body,_=req(admin,'Usuarios/guardar',dict(form,personal_id=pid,nombre='NO MODIFICAR'));check('Crear acceso vinculado al personal existente',code==200 and logged(body))
 check('Vínculo conserva los datos personales',sql(cfg,'SELECT nombre FROM public.personal WHERE id='+pid)=='Prueba Cuenta')
 check('No duplica al funcionario',sql(cfg,"SELECT count(*) FROM public.personal WHERE ci='"+ci+"'")=='1')
finally:
 sql(cfg,"BEGIN; DELETE FROM public.users WHERE personal_id IN (SELECT id FROM public.personal WHERE ci='"+ci+"'); DELETE FROM public.destino WHERE personal_id IN (SELECT id FROM public.personal WHERE ci='"+ci+"'); DELETE FROM public.personal WHERE ci='"+ci+"'; COMMIT;")
 (ROOT/'.local/pruebas-cuentas.json').write_text(json.dumps({'checks':checks,'fixture_removed':True},ensure_ascii=False,indent=2))
failed=[c for c in checks if not c['passed']];print('Cuentas:',len(checks),'Correctas:',len(checks)-len(failed),'Fallidas:',len(failed))
if failed:raise SystemExit(1)
