#!/usr/bin/env python3
"""Two independent DB transactions try to register the same staff CI."""
from pathlib import Path
from concurrent.futures import ThreadPoolExecutor
import runpy,subprocess,json,time
ROOT=Path(__file__).resolve().parent.parent;m=runpy.run_path(str(ROOT/'scripts/dev.py'),run_name='dev_module');cfg=m['settings']();sql=m['sql'];ci=m['new_test_ci'](cfg);checks=[]
insert="INSERT INTO public.personal(formulario,numero_escalafon,nombre,ci,genero,lugar_nacimiento,serie,seccion,estado_civil) VALUES ('TESTCONC','TEST','Prueba concurrencia','"+ci+"','SIN DEFINIR','TEST','TEST','TEST','TEST');"
def write(query):
 try:sql(cfg,query);return True
 except subprocess.CalledProcessError:return False
try:
 with ThreadPoolExecutor(max_workers=2) as pool:
  first=pool.submit(write,'BEGIN;'+insert+'SELECT pg_sleep(1);COMMIT;')
  held=False
  for _ in range(25):
   if sql(cfg,"SELECT pg_try_advisory_xact_lock(hashtextextended('pconsultorio-personal-ci:"+ci+"',0))")=='f':held=True;break
   time.sleep(.01)
  second=pool.submit(write,insert);results=[first.result(),second.result()]
 checks=[{'name':'Transacciones concurrentes se serializan por CI','passed':held},{'name':'Solo una transacción puede insertar el mismo CI','passed':sum(results)==1},{'name':'No queda un duplicado después de la carrera','passed':sql(cfg,"SELECT count(*) FROM public.personal WHERE ci='"+ci+"'")=='1'}]
finally:sql(cfg,"DELETE FROM public.personal WHERE ci='"+ci+"' AND formulario='TESTCONC'")
(ROOT/'.local/pruebas-integridad-concurrencia.json').write_text(json.dumps(checks,ensure_ascii=False,indent=2))
for c in checks:print(('OK  ' if c['passed'] else 'FAIL ')+c['name'])
if not all(c['passed'] for c in checks):raise SystemExit(1)
