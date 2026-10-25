#!/usr/bin/env python3
"""Check the actual filename spelling, independent of filesystem case sensitivity."""
from pathlib import Path
import re,sys
ROOT=Path(__file__).resolve().parent.parent
checks=[]
def check(name,passed):
 checks.append(bool(passed));print(('OK  ' if passed else 'FAIL ')+name)
# CI_Loader applies ucfirst before looking up a model, even when requested in lowercase.
models={p.name:p for p in (ROOT/'application/models').glob('*.php')}
for name,p in sorted(models.items()):
 if not name.endswith('_model.php'):continue
 expected=name[0].upper()+name[1:]
 check('Nombre exacto del modelo '+name,name==expected)
 for declared in re.findall(r'\bclass\s+(\w+)\s+extends\s+CI_Model',p.read_text(errors="replace")):
  check('Clase del modelo '+name,declared.casefold()==p.stem.casefold())
# Compare against directory entries, not exists(), which hides errors on macOS/Windows.
for folder in ['application','scripts']:
 for p in (ROOT/folder).rglob('*.php'):
  if p.is_relative_to(ROOT/'application/logs') or p.is_relative_to(ROOT/'application/cache'):continue
  for relative in re.findall(r"(?:application/)?models/([A-Za-z0-9_]+[.]php)",p.read_text(errors="replace")):
   check('Referencia exacta '+str(p.relative_to(ROOT))+': '+relative,relative in models)
print('Portabilidad Linux: '+str(len(checks))+' comprobaciones; fallidas: '+str(checks.count(False)))
sys.exit(not all(checks))
