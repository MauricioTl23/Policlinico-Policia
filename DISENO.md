# Interfaz POLI Salud

La interfaz se renovó el 15 de octubre de 2026 con una identidad común para el acceso, el inicio, los directorios, los historiales y los informes.

## Uso

- **Inicio** reúne los accesos habituales y cifras reales de la base. Las atenciones se cuentan por paciente y día a partir de sus signos vitales.
- **Asegurados**, **Beneficiarios** y **Particulares y estudiantes** abren su directorio. Busca por nombre, CI o número de historial.
- **Atenciones de hoy** muestra una vista separada de quienes tienen signos vitales registrados en la fecha actual.
- **Registrar paciente** permite abrir un nuevo historial. **Nueva consulta** registra sus signos vitales. **Abrir historial** entra a la información clínica.
- Dentro de un historial, el menú presenta las secciones que corresponden al rol. La tarjeta superior identifica al paciente y permite volver a cambiarlo.
- **Informes de atención** agrupa los reportes por especialidad.
- En una pantalla pequeña, usa el botón de menú. Puedes cerrarlo con la X, tocando el fondo o con Escape.

Los avisos confirman cuando el registro o la actualización del paciente se completan. En el acceso, los errores se muestran junto al formulario y se puede revelar u ocultar la contraseña.

## Mantener el diseño

| Archivo | Responsabilidad |
| --- | --- |
| `assets/css/clinico.css` | Colores, tipografía, componentes, tablas y adaptación a pantallas pequeñas |
| `assets/js/clinico.js` | Menú móvil, pestañas del directorio, accesibilidad y tablas en español |
| `assets/js/login-ui.js` | Mostrar/ocultar contraseña |
| `application/views/templete/shell.php` | Navegación compartida, encabezado y contexto del paciente |
| `application/views/templete/header.php` | Entrada a la estructura general |
| `application/views/templete/menu.php` | Entrada a la estructura de un historial |
| `application/views/templete/footer.php` | Pie y carga de scripts |
| `application/views/principal.php` | Resumen de actividad y accesos directos |
| `application/views/login.php` | Pantalla de acceso |

Los colores principales están definidos como variables CSS: verde petróleo `--nav`, verde de acción `--teal`, acento suave `--mint`, fondo `--canvas` y texto `--text`. Los iconos, estilos y scripts se sirven localmente, incluida la traducción de las tablas; la interfaz no necesita cargar fuentes ni traducciones desde un CDN.

Los nombres de campos, destinos de formularios y rutas clínicas se conservan. Los controladores Login y Paciente tienen ajustes de mensajes para presentar errores y confirmaciones dentro de la interfaz.

## Verificación

Ejecuta `./scripts/dev.sh test` para las 64 comprobaciones de arranque, roles, paciente, edición y PDF, además de la sintaxis de 303 archivos PHP y CRUD PostgreSQL. La revisión en navegador comprueba la búsqueda, las pestañas, los modales, la carga AJAX de datos y el menú adaptable. El rediseño no modifica las tablas ni los registros originales.

La interfaz anterior se conservó en `.local/diseno-anterior-20261015-175710/`. Git también permite comparar todos los cambios de este rediseño.

Las capturas están en `.local/capturas/` y el detalle de la revisión visual en `.local/revision-visual.json`. La revisión visual incluyó registro y edición de un paciente ficticio, una consulta con signos vitales, teclado, navegación móvil y odontograma; ese paciente y su consulta se retiraron al finalizar.

La ampliación de Estadísticas incorpora además 19 comprobaciones de cálculo con datos revertidos; sus estilos están en `assets/css/estadisticas.css`.

## Pantallas del historial clínico

Las secciones del historial (consultas, examen físico y bucal, antecedentes, familiares, odontograma, psicología, responsable e impresión) comparten el mismo encabezado y componentes. Sus estilos están en `assets/css/historial.css`, que también da formato a todas las ventanas emergentes.

- Cada sección abre con `record-intro`: título, una línea que explica qué hacer y, si hace falta, subtítulos `record-subheading`.
- Los formularios largos usan `record-form` (2 columnas) o `record-form record-form-3` (3 columnas) y pasan a una columna en el móvil.
- Las consultas separan «Atenciones recientes sin consulta» (con un mensaje cuando no hay ninguna) de «Consultas realizadas». El botón principal es «Nueva consulta».
- Botones de fila: «Editar» o «Editar consulta» (teal suave), «Editar signos» (arena) e «Imprimir». «Cerrar» sustituye a «Close».
- El odontograma conserva su marcado y scripts; se envuelve en `odonto-scroll` para desplazarse en pantallas estrechas.
- Para una pantalla nueva del historial, usa `<div class="card record-card">` con `record-intro` y las clases anteriores; `shell.php` agrega `record-view` automáticamente.

## Identidad visual y modo oscuro

- **Marca:** el escudo institucional está en `assets/img/polisalud-escudo.png` (grande), `polisalud-escudo-sm.png` (menú y encabezados) y `polisalud.ico` (pestaña del navegador). Se muestra sobre un fondo claro para que se lea en ambos modos. No hay logos en SVG ni íconos que lo reemplacen.
- **Colores:** verde policial para la navegación y las acciones, dorado para lo seleccionado y los llamados a la acción, rojo para alertas y una franja tricolor (rojo, amarillo, verde) en la barra lateral y el acceso. El turquesa de la cruz junto a los títulos recuerda la salud.
- **Modo claro/oscuro:** el botón con luna y sol está en la barra superior y en la pantalla de acceso. Se recuerda en el navegador (`poli-tema`); si no se eligió, sigue la preferencia del equipo. `assets/js/tema.js` lo aplica antes de pintar la página, así que no hay parpadeo. Al imprimir siempre se usa el modo claro.
- **Cómo funciona:** los colores fijos de las hojas de estilo se reemplazaron por variables (`--t-`, `--b-`, `--l-` para texto, fondos y bordes). `assets/css/tema-colores.css` las define para claro y oscuro y se genera con `python3 scripts/generar-tema.py`. Si agregas un color nuevo en `clinico.css`, `historial.css`, `alta.css`, `estadisticas.css`, `usuarios.css` o `identidad.css`, escribe el hex y vuelve a ejecutar el script. Los colores de marca y el modo oscuro de la paleta base se ajustan en `assets/css/identidad.css`.
- **Superficies doradas:** usa texto oscuro fijo (`rgb(43 33 0)`); no uses variables de texto sobre dorado.
- **Legibilidad:** los textos de menos de 12 px se aumentaron en esta renovación.

## Documentos PDF

Todos los PDF (historial, seguimientos, hoja de psicología y partes e informes) comparten la base `application/libraries/PdfPoli.php`:

- **Membrete:** escudo de POLI Salud a la izquierda, sello de la Dirección Nacional de Salud y Bienestar Social a la derecha, franja tricolor, título y subtítulo del documento; pie con aviso de confidencialidad, fecha de impresión, quién imprime y «Página X de N».
- **Componentes:** `seccion`, `fila`, `bloque`, `campos` (agrupa datos cortos), `tabla` (filas que se ajustan al texto, encabezado que se repite), `resumen` (totales), `firmas`.
- **Clases:** `Pdf` (carta vertical: historial y seguimientos, con `tarjetaConsulta`), `PdfInforme`, `PdfInfEst` y `PdfPsi` (oficio horizontal, se configuran con `valores()`).
- **Texto:** pasa por `t()`, que convierte a la codificación del PDF; los nombres con tilde y la ñ salen bien.
- **Pruebas:** `scripts/test-pdf.py` abre los PDF generados y comprueba su contenido, acentos, páginas y orientación. Para revisarlos a ojo en macOS se puede renderizar cada página con PDFKit.
