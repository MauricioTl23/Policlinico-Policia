#!/usr/bin/env python3
"""Role-specific workflows on a disposable synthetic patient."""
from pathlib import Path
import runpy, urllib.request, http.cookiejar, json, secrets, datetime

ROOT=Path(__file__).resolve().parent.parent
dev=runpy.run_path(str(ROOT/'scripts/dev.py'),run_name='dev_module')
cfg=dev['settings']();base=cfg['APP_BASE_URL'];sql=dev['sql'];request=dev['request']
checks=[];patient=None;history=None
errors=[b'A PHP Error',b'Fatal error',b'Deprecated',b'Warning:',b'Database Error',b'An uncaught Exception']
roles=['admin','medico','pediatra','odontologo','psicologo','enfermera','recepcion']
def client():return urllib.request.build_opener(urllib.request.HTTPCookieProcessor(http.cookiejar.CookieJar()))
def check(role,name,passed):
    checks.append({'role':role,'name':name,'passed':bool(passed)})
    print(('OK  ' if passed else 'FAIL ')+role+': '+name,flush=True)
def clean_page(code,body):return code==200 and b'data-app-shell' in body and not any(e in body for e in errors)
clinical={
    'Fisico':{'admin','medico','pediatra'},'ConsultaM':{'admin','medico'},
    'ConsultaM/pediatria':{'admin','pediatra'},'Bucal':{'admin','odontologo'},
    'Odontograma':{'admin','odontologo'},'ConsultaO':{'admin','odontologo'},
    'Hpsicologia':{'psicologo'},'ConsultaP':{'psicologo'},
    'Impresion':set(roles)-{'psicologo','recepcion'}
}
reports={'informe_med':{'admin','medico'},'informe_est':{'admin','medico'},'informe_ped':{'admin','pediatra'},'informe_odn':{'admin','odontologo'},'informe_psi':{'admin','psicologo'}}
writes={'ConsultaM/store':{'admin','medico'},'ConsultaM/storeped':{'admin','pediatra'},'ConsultaO/storeodn':{'admin','odontologo'},'ConsultaP/store':{'psicologo'},'Fisico/update':{'admin','medico','pediatra'},'Bucal/update':{'admin','odontologo'},'Odontograma/update':{'admin','odontologo'},'Hpsicologia/store':{'psicologo'}}
anon=client()
for path in ['Paciente/crearParticular','Signo/storep','ConsultaM/store','ConsultaM/storeped','ConsultaO/storeodn','ConsultaP/store','Hpsicologia/store','Fisico/update','Bucal/update','Odontograma/update','Informe/imp_inf_med']:
    code,body,_=request(anon,base,path,{})
    check('sin sesion','Escritura requiere ingreso: '+path,code==200 and b'login-form' in body and not any(e in body for e in errors))
admin=client();request(admin,base,'Login/consultar',{'user':'admin@pconsultorio.test','pass':cfg['DEV_PASSWORD']})
ci=dev['new_test_ci'](cfg)
form={'ci':ci,'nombre':'PACIENTE PRUEBA ROLES','paterno':'PRUEBA','materno':'LOCAL','tipo':'PARTICULAR','lugar':'EXTERNO','fechanac':'2018-01-01','genero':'SIN DEFINIR','civil':'SOLTERO','lugarnac':'ORURO','profesion':'PRUEBA','telefono':'0','celular':'0','direc':'PRUEBA LOCAL','sangre':'O+'}
try:
    code,body,_=request(admin,base,'Paciente/crearParticular',form)
    row=sql(cfg,"SELECT p.id_paciente,h.id_historial FROM medic.paciente p JOIN medic.historial h ON h.fk_id_paciente=p.id_paciente AND h.tipo='PARTICULAR' WHERE p.ci='"+ci+"'")
    if not row:raise RuntimeError('No se pudo crear el paciente ficticio.')
    patient,history=map(int,row.split('|'))
    vital={'idhist':str(history),'talla':'125','peso':'25','tempt':'36.5','fc':'80','pa':'100/60','fr':'18'}
    code,body,_=request(admin,base,'Signo/storep',vital)
    check('admin','Ingreso de signos vitales del paciente ficticio',clean_page(code,body))
    sign=sql(cfg,'SELECT min(id_signo) FROM medic.consulta_signo_vital WHERE fk_id_historial='+str(history))
    cie=sql(cfg,'SELECT min(id_cie10) FROM medic.cie10')
    tooth=sql(cfg,'SELECT min(id_odonto) FROM medic.odontograma WHERE fk_id_historial='+str(history))
    for role in roles:
        browser=client()
        code,body,_=request(browser,base,'Login/consultar',{'user':role+'@pconsultorio.test','pass':cfg['DEV_PASSWORD']})
        check(role,'Acceso y pantalla de inicio',clean_page(code,body))
        check(role,'Pie institucional sin atribucion personal','Gestión clínica · Salud y bienestar policial'.encode() in body and b'Sistema original:' not in body)
        for path in ['Paciente/listasegurado','Paciente/listabeneficiario','Paciente/listaparticular']:
            code,body,_=request(browser,base,path);check(role,'Directorio '+path,clean_page(code,body))
        code,body,_=request(browser,base,'Menu/datosPaciente/'+str(history))
        check(role,'Historial ficticio y contexto de paciente',clean_page(code,body) and ci.encode() in body)
        for path in ['Responsable','Antecedente','Familiar']:
            code,body,_=request(browser,base,path);check(role,'Seccion compartida '+path,(code==403 if role=='recepcion' and path=='Antecedente' else clean_page(code,body)))
        for path,allowed in clinical.items():
            code,body,_=request(browser,base,path)
            check(role,('Permite ' if role in allowed else 'Bloquea ')+path,clean_page(code,body) if role in allowed else code==403)
            if role in allowed and not clean_page(code,body): (ROOT/'.local'/('prueba-rol-'+role+'-'+path.replace('/','-')+'.html')).write_bytes(body)
        for path,allowed in reports.items():
            code,body,_=request(browser,base,'Informe/'+path)
            check(role,('Permite informe ' if role in allowed else 'Bloquea informe ')+path,clean_page(code,body) if role in allowed else code==403)
        for path,allowed in writes.items():
            if role not in allowed:
                code,body,_=request(browser,base,path,{})
                check(role,'Bloquea escritura ajena '+path,code==403)
        for path in ['Estadisticas','Estadisticas/exportar','Respaldos','Bitacora']:
            code,body,_=request(browser,base,path)
            check(role,('Permite ' if role=='admin' else 'Bloquea ')+path,(code==200 and not any(e in body for e in errors)) if role=='admin' else code==403)
        code,body,_=request(browser,base,'Respaldos/descargar')
        check(role,'Descarga de respaldo exige POST y administrador',code==(405 if role=='admin' else 403))
        if role!='admin':
            code,body,_=request(browser,base,'Respaldos/descargar',{})
            check(role,'Descarga de respaldo bloqueada por rol',code==403 and not body.startswith(b'POLIBKP1'))
        # Real writes for each clinical specialty, confined to this fixture.
        medical={'subjet':'PRUEBA AUTOMATICA','objet':'PRUEBA AUTOMATICA','trata':'PRUEBA AUTOMATICA','resumen':'PRUEBA AUTOMATICA','cie10':cie,'idsigno':sign}
        if role in ['medico','pediatra']:
            path='ConsultaM/store' if role=='medico' else 'ConsultaM/storeped';kind='MEDICINA GENERAL' if role=='medico' else 'PEDIATRIA'
            code,body,_=request(browser,base,path,medical)
            count=sql(cfg,"SELECT count(*) FROM medic.consulta_m WHERE fk_id_historial="+str(history)+" AND tipo='"+kind+"'")
            check(role,'Guardar consulta de su especialidad',clean_page(code,body) and count=='1')
            if not clean_page(code,body): (ROOT/'.local'/('prueba-guardado-'+role+'.html')).write_bytes(body)
        elif role=='odontologo':
            code,body,_=request(browser,base,'ConsultaO/storeodn',{'diag':'PRUEBA','trata':'PRUEBA','resumen':'PRUEBA','idodonto':tooth,'cie10':cie,'idsigno':sign})
            check(role,'Guardar consulta odontologica',clean_page(code,body) and sql(cfg,'SELECT count(*) FROM medic.consulta_o WHERE fk_id_historial='+str(history))=='1')
        elif role=='psicologo':
            code,body,_=request(browser,base,'ConsultaP/store',{'fecha':datetime.date.today().isoformat(),'hora':'10:00','actividad':'EVALUACION','nivel':'INDIVIDUAL','obser':'PRUEBA','cie10':cie})
            check(role,'Guardar consulta psicologica',clean_page(code,body) and sql(cfg,'SELECT count(*) FROM medic.consulta_psi WHERE fk_id_historial='+str(history))=='1')
        elif role=='enfermera':
            code,body,_=request(browser,base,'Signo/storep',vital)
            check(role,'Registrar signos vitales',clean_page(code,body) and sql(cfg,'SELECT count(*) FROM medic.consulta_signo_vital WHERE fk_id_historial='+str(history))=='2')
        if role not in ['psicologo','recepcion']:
            request(browser,base,'Menu/datosPaciente/'+str(history))
            code,pdf,_=request(browser,base,'Impresion/prueba',{'antecedente':'on','fisico':'on','bucal':'on','familiar':'on'})
            check(role,'Descargar historial PDF',code==200 and pdf.startswith(b'%PDF-') and pdf.rstrip().endswith(b'%%EOF'))
        code,body,_=request(browser,base,'Login/salir',{});check(role,'Cerrar sesion',code==200 and b'login-form' in body)
        code,body,_=request(browser,base,'Menu/datosPaciente/'+str(history));check(role,'Historial inaccesible tras salir',code==200 and b'login-form' in body)
finally:
    if history:
        cleanup='BEGIN;'
        for table in ['consulta_psi','consulta_o','consulta_m','consulta_signo_vital','historial_psi','responsable','odontograma','bucal','fisico','antecedente']:
            cleanup+='DELETE FROM medic.'+table+' WHERE fk_id_historial='+str(history)+';'
        cleanup+='DELETE FROM medic.familiar WHERE fk_id_paciente='+str(patient)+';DELETE FROM medic.historial WHERE id_historial='+str(history)+';DELETE FROM medic.paciente WHERE id_paciente='+str(patient)+';COMMIT;'
        sql(cfg,cleanup)
    result={'date':datetime.date.today().isoformat(),'checks':checks,'fixture_removed':True}
    (ROOT/'.local/pruebas-usuarios.json').write_text(json.dumps(result,ensure_ascii=False,indent=2))
failed=[x for x in checks if not x['passed']]
print('Pruebas de usuarios:',len(checks),'Correctas:',len(checks)-len(failed),'Fallidas:',len(failed))
if failed:raise SystemExit(1)
