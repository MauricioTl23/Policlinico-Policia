#!/usr/bin/env python3
"""Convierte los colores fijos de las hojas de estilo en variables y genera assets/css/tema-colores.css.

Uso: python3 scripts/generar-tema.py
- Cada color #rrggbb en una regla se reemplaza por var(--t-rrggbb) (texto), var(--b-rrggbb) (fondos)
  o var(--l-rrggbb) (bordes y sombras). Los :root se dejan como están: se ajustan en identidad.css.
- tema-colores.css define el valor claro (paleta policial: verde, dorado y rojo con toque de salud)
  y el valor del modo oscuro de cada variable. Ejecútalo de nuevo si agregas colores nuevos.
- Para colores nuevos, escribe el hex en la hoja y vuelve a ejecutar el script.
"""
import colorsys,re
from pathlib import Path
ROOT=Path(__file__).resolve().parent.parent;CSS=ROOT/'assets/css'
FILES=['clinico.css','historial.css','alta.css','estadisticas.css','usuarios.css','identidad.css']
SPECIAL_LIGHT={'d8edbd':'f6d365'}   # acento "menta" -> dorado
HEX=re.compile(r'#([0-9a-fA-F]{6}|[0-9a-fA-F]{3})\b')
VAR=re.compile(r'var\(--([tbl])-([0-9a-f]{6})\)')
def norm(h):
    h=h.lower();return ''.join(c*2 for c in h) if len(h)==3 else h
def to_hls(h):
    r,g,b=(int(h[i:i+2],16)/255 for i in (0,2,4));return colorsys.rgb_to_hls(r,g,b)
def to_hex(h,l,s):
    r,g,b=colorsys.hls_to_rgb(h%1,max(0,min(1,l)),max(0,min(1,s)));return '%02x%02x%02x'%(round(r*255),round(g*255),round(b*255))
def light(h):
    if h in SPECIAL_LIGHT:return SPECIAL_LIGHT[h]
    hh,l,s=to_hls(h);deg=hh*360
    if s>=0.10 and 65<=deg<=205:
        deg=142+(deg-165)*0.2;s=min(1,s*1.12+0.03);return to_hex(deg/360,l,s)
    return h
def dark(kind,h):
    hh,l,s=to_hls(light(h))
    if kind=='b':
        if l<.5:return light(h)
        if l>=.995:return '142019'
        return to_hex(hh,min(.62,.11+(.995-l)*.9),min(s,.45)*.7)
    if kind=='t':
        if l>=.5:return light(h)
        return to_hex(hh,1-.8*l,s*.8)
    if l<.5:return light(h)
    return to_hex(hh,.12+(.995-l)*.8,s*.5)
def kind(prop):
    p=prop.strip().lower()
    if 'background' in p:return 'b'
    if 'border' in p or 'outline' in p or 'shadow' in p or 'rule' in p:return 'l'
    return 't'
def convert(text):
    def rule(m):
        sel,body=m.group(1),m.group(2)
        if sel.strip().startswith(':root'):return m.group(0)
        out=[]
        for decl in body.split(';'):
            if ':' in decl and not decl.strip().startswith('--'):
                prop,value=decl.split(':',1);k=kind(prop)
                value=HEX.sub(lambda c:'var(--%s-%s)'%(k,norm(c.group(1))),value);decl=prop+':'+value
            out.append(decl)
        return sel+'{'+';'.join(out)+'}'
    return re.sub(r'([^{}]*)\{([^{}]*)\}',rule,text)
used=set()
for name in FILES:
    p=CSS/name
    if not p.exists():continue
    t=p.read_text();n=convert(t)
    if n!=t:p.write_text(n)
    used|={(m.group(1),m.group(2)) for m in VAR.finditer(n)}
lines=['/* Generado por scripts/generar-tema.py. No editar a mano. */',':root{']
for k,h in sorted(used):lines.append('  --%s-%s:#%s;'%(k,h,light(h)))
lines+=['}','@media screen{',':root[data-theme="dark"]{']
for k,h in sorted(used):lines.append('  --%s-%s:#%s;'%(k,h,dark(k,h)))
lines+=['}','}','']
(CSS/'tema-colores.css').write_text('\n'.join(lines))
print(len(used),'variables de color')
