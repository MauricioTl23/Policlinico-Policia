#!/usr/bin/env python3
"""Cross-record guards, repeat registration and rollback through the real HTTP app."""
from pathlib import Path
import runpy,urllib.request,http.cookiejar,secrets,json,datetime
ROOT=Path(__file__).resolve().parent.parent;m=runpy.run_path(str(ROOT/'scripts/dev.py'),run_name='dev_module');cfg=m['settings']();sql=m['sql'];request=m['request'];base=cfg['APP_BASE_URL'];checks=[];patients=[];histories=[];staff=None;benef=None
err=[b'A PHP Error',b'Fatal error',b'Warning:',b'Database Error',b'An uncaught Exception']
def client(role):
 c=urllib.request.build_opener(urllib.request.HTTPCookieProcessor(http.cookiejar.CookieJar()));request(c,base,'Login/consultar',{'user':role+'@pconsultorio.test','pass':cfg['DEV_PASSWORD']});return c
def req(c,path,data=None):return request(c,base,path,data)
def check(name,ok):checks.append({'name':name,'passed':bool(ok)});print(('OK  ' if ok else 'FAIL ')+name,flush=True)
def good(code,body):return code==200 and b'data-app-shell' in body and not any(e in body for e in err)
admin=client('admin');med=client('medico');ped=client('pediatra');nurse=client('enfermera')
form={'nombre':'Prueba Integridad','paterno':'Quesada','materno':'Local','tipo':'PARTICULAR','lugar':'EXTERNO','fechanac':'2000-01-01','genero':'SIN DEFINIR','civil':'SOLTERO','lugarnac':'ORURO','profesion':'PRUEBA','telefono':'','celular':'','direc':'Prueba','sangre':''}
def patient():
 ci=m['new_test_ci'](cfg);code,body,_=req(admin,'Paciente/crearParticular',dict(form,ci=ci))
 row=sql(cfg,"SELECT p.id_paciente,h.id_historial FROM medic.paciente p JOIN medic.historial h ON h.paciente_id=p.id_paciente WHERE p.ci='"+ci+"'")
 if not row:raise RuntimeError('Paciente de prueba no creado')
 p,h=map(int,row.split('|'));patients.append(p);histories.append(h);return p,h
try:
 p1,h1=patient();p2,h2=patient()
 for h in [h1,h2]:
  check('Historial completo '+str(h),sql(cfg,'SELECT (SELECT count(*) FROM medic.odontograma WHERE fk_id_historial='+str(h)+'),(SELECT count(*) FROM medic.antecedente WHERE fk_id_historial='+str(h)+'),(SELECT count(*) FROM medic.bucal WHERE fk_id_historial='+str(h)+'),(SELECT count(*) FROM medic.fisico WHERE fk_id_historial='+str(h)+'),(SELECT count(*) FROM medic.responsable WHERE fk_id_historial='+str(h)+')')=='52|1|1|1|1')
 vital={'talla':'170','peso':'70','tempt':'36.5','fc':'80','pa':'120/80','fr':'18'}
 for h in [h1,h2]:req(nurse,'Signo/storep',dict(vital,idhist=str(h)))
 s1=sql(cfg,'SELECT id_signo FROM medic.consulta_signo_vital WHERE fk_id_historial='+str(h1));s2=sql(cfg,'SELECT id_signo FROM medic.consulta_signo_vital WHERE fk_id_historial='+str(h2));cie=sql(cfg,'SELECT min(id_cie10) FROM medic.cie10')
 for c in [admin,med,ped]:req(c,'Menu/datosPaciente/'+str(h1))
 medical={'subjet':'TEST','objet':'TEST','trata':'TEST','resumen':'TEST','cie10':cie,'idsigno':s1}
 code,body,_=req(med,'ConsultaM/store',dict(medical,idsigno=s2));check('No vincula consulta a signos del otro paciente',code==422)
 code,body,_=req(med,'ConsultaM/storesigno',dict(vital,idhist=str(h2),fechac=datetime.date.today().isoformat(),horac='10:00'));check('No registra signos de otro historial desde la consulta abierta',code==422)
 req(ped,'ConsultaM/storeped',medical);pid=sql(cfg,"SELECT id_con_m FROM medic.consulta_m WHERE fk_id_historial="+str(h1)+" AND tipo='PEDIATRIA'")
 edit={'idmed2':pid,'subjet2':'NO CAMBIAR','objet2':'TEST','trata2':'NO CAMBIAR','resumen2':'TEST','cie102':cie}
 code,body,_=req(med,'ConsultaM/updatem',edit);check('Medicina no edita una consulta pediátrica por ID',code==422)
 check('Consulta pediátrica conserva su contenido',sql(cfg,'SELECT tratamiento FROM medic.consulta_m WHERE id_con_m='+pid)=='TEST')
 for path in ['Menu/datosPaciente/2147483647','Menu/datosPaciente/no-valido']:
  code,body,_=req(admin,path);check('Historial inexistente responde 404: '+path,code==404 and not any(e in body for e in err))
 # Repeated insured and dependent registration must preserve a single complete history.
 ci=m['new_test_ci'](cfg)
 staff=sql(cfg,"INSERT INTO public.personal(formulario,numero_escalafon,nombre,apellido_paterno,ci,genero,lugar_nacimiento,serie,seccion,estado_civil) VALUES ('TEST','TEST','Prueba','Integridad','"+ci+"','SIN DEFINIR','ORURO','TEST','TEST','TEST') RETURNING id").splitlines()[0]
 benef=sql(cfg,"INSERT INTO public.grupo_familiar(nombre,genero,personal_id) VALUES ('Prueba','SIN DEFINIR',"+staff+") RETURNING id").splitlines()[0]
 for method,source,kind in [('crearAsegurado',staff,'ASEGURADO'),('crearBeneficiario',benef,'BENEFICIARIO')]:
  req(admin,'Paciente/'+method+'/'+source,{});code,body,_=req(admin,'Paciente/'+method+'/'+source,{})
  h=sql(cfg,"SELECT id_historial FROM medic.historial WHERE tipo='"+kind+"' AND fk_id_paciente="+source);histories.append(int(h))
  check('Registro repetido idempotente '+kind,good(code,body) and sql(cfg,"SELECT count(*) FROM medic.historial WHERE tipo='"+kind+"' AND fk_id_paciente="+source)=='1' and sql(cfg,'SELECT count(*) FROM medic.odontograma WHERE fk_id_historial='+h)=='52')
  if kind=='ASEGURADO':
   req(admin,'Menu/datosPaciente/'+h);code,body,_=req(admin,'Paciente/infopaciente');check('Asegurado sin domicilio mantiene sus datos accesibles',code==200 and ci.encode() in body and not any(e in body for e in err))
   for path in ['Paciente/updatePart','Familiar/store','Familiar/update','Responsable/update']:
    code,body,_=req(admin,path,{});check('Datos de asegurado no se escriben en tablas de particulares: '+path,code==403)
 # Prove the code sequence works beyond digit boundaries, using only disposable histories.
 maximum=int(sql(cfg,"SELECT COALESCE(MAX(CASE WHEN substring(codigo from 2) ~ '^[0-9]+$' THEN substring(codigo from 2)::numeric END),0) FROM medic.historial WHERE left(codigo,1)='Q'"))
 boundary=10**len(str(maximum+1))-1
 sql(cfg,"UPDATE medic.historial SET codigo='Q"+str(boundary)+"' WHERE id_historial="+str(h1));sql(cfg,"UPDATE medic.historial SET codigo='Q"+str(boundary-1)+"' WHERE id_historial="+str(h2))
 _,h3=patient();_,h4=patient();check('Código avanza al aumentar su cantidad de dígitos sin repetir',sql(cfg,'SELECT codigo FROM medic.historial WHERE id_historial='+str(h3))=='Q'+str(boundary+1) and sql(cfg,'SELECT codigo FROM medic.historial WHERE id_historial='+str(h4))=='Q'+str(boundary+2))
 # Inject one failure in dental initialization for this exact synthetic CI only.
 failure_ci=m['new_test_ci'](cfg)
 m['maintenance_sql'](cfg,"CREATE FUNCTION medic.test_fallo_historial() RETURNS trigger LANGUAGE plpgsql AS $$ BEGIN IF NEW.diente='17' AND EXISTS(SELECT 1 FROM medic.historial h JOIN medic.paciente p ON p.id_paciente=h.paciente_id WHERE h.id_historial=NEW.fk_id_historial AND p.ci='"+failure_ci+"') THEN RAISE EXCEPTION 'Fallo de prueba' USING ERRCODE='23514'; END IF; RETURN NEW; END; $$;CREATE TRIGGER test_fallo_historial BEFORE INSERT ON medic.odontograma FOR EACH ROW EXECUTE FUNCTION medic.test_fallo_historial();")
 try:
  code,body,_=req(admin,'Paciente/crearParticular',dict(form,ci=failure_ci));check('Fallo intermedio no expone errores SQL',good(code,body) and 'No se pudo registrar'.encode() in body)
  check('Fallo intermedio revierte paciente e historial',sql(cfg,"SELECT count(*) FROM medic.paciente WHERE ci='"+failure_ci+"'")=='0')
 finally:m['maintenance_sql'](cfg,'DROP TRIGGER IF EXISTS test_fallo_historial ON medic.odontograma;DROP FUNCTION IF EXISTS medic.test_fallo_historial();')
finally:
 cleanup='BEGIN;'
 for h in histories:
  for table in ['consulta_psi','consulta_o','consulta_m','consulta_signo_vital','historial_psi','responsable','odontograma','bucal','fisico','antecedente']:cleanup+='DELETE FROM medic.'+table+' WHERE fk_id_historial='+str(h)+';'
  cleanup+='DELETE FROM medic.historial WHERE id_historial='+str(h)+';'
 for p in patients:cleanup+='DELETE FROM medic.familiar WHERE fk_id_paciente='+str(p)+';DELETE FROM medic.paciente WHERE id_paciente='+str(p)+';'
 if benef:cleanup+='DELETE FROM public.grupo_familiar WHERE id='+benef+';'
 if staff:cleanup+='DELETE FROM public.personal WHERE id='+staff+';'
 sql(cfg,cleanup+'COMMIT;');(ROOT/'.local/pruebas-integridad-http.json').write_text(json.dumps({'checks':checks,'fixture_removed':True},ensure_ascii=False,indent=2))
failed=[x for x in checks if not x['passed']];print('Integridad HTTP:',len(checks),'Fallidas:',len(failed))
if failed:raise SystemExit(1)
