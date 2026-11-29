# Videos tutoriales de POLI Salud

Un video corto por rol, con subtítulos en español. Muestran el sistema con **pacientes y personal ficticios**, grabados sobre una base temporal que se elimina al terminar.

| Video | Para | Contenido |
|---|---|---|
| [1-recepcion.webm](1-recepcion.webm) | Recepción | Registrar asegurados, beneficiarios y particulares o estudiantes; buscar un paciente, corregir sus datos, responsable y familiares |
| [2-enfermeria.webm](2-enfermeria.webm) | Enfermería | Registrar signos vitales («Nueva consulta»), atenciones de hoy e imprimir el historial |
| [3-medicina-general.webm](3-medicina-general.webm) | Médico general | Abrir el historial, antecedentes, examen físico, registrar y corregir una consulta, imprimir e informes |
| [4-odontologia.webm](4-odontologia.webm) | Odontólogo | Examen bucal, odontograma y consulta odontológica |
| [5-psicologia.webm](5-psicologia.webm) | Psicólogo | Hoja de evaluación psicológica, consultas y parte mensual |
| [6-administracion.webm](6-administracion.webm) | Administrador | Estadísticas, crear y gestionar cuentas, bitácora, respaldos, historiales anulados y ayuda |

Se abren con Chrome, Edge o Firefox (arrastra el archivo a una ventana del navegador) y también en GitHub. La ayuda dentro del sistema (menú **Ayuda**) tiene los mismos pasos por escrito.

## Volver a grabarlos

Si cambian las pantallas, los videos se regeneran con los scripts de [`scripts/tutoriales`](../scripts/tutoriales). Requisitos: Google Chrome y Node.js.

```bash
cd scripts/tutoriales && npm install && npx playwright-core install ffmpeg
```

```bash
python3 scripts/tutoriales/entorno-demo.py
```

Deja ese comando abierto (levanta la demostración en una base temporal) y, en otra terminal:

```bash
cd scripts/tutoriales && node grabar.js
```

Graba los seis videos en orden, porque cada uno usa a los pacientes que registra el anterior. Para regrabar todo, reinicia antes `entorno-demo.py` (Ctrl+C y volver a lanzarlo) para empezar con una base limpia. Con `TUTO_CAPTURAS=1` se guarda una captura por subtítulo en `.local/tutoriales-capturas` para revisarlos.
