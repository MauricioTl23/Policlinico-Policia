# Refuerzo de seguridad de la aplicación

**Paso 5 completado el 17/10/2026:** se activó la bitácora de cambios, con acceso administrativo y captura transaccional en la base de datos. Ver [TRAZABILIDAD.md](TRAZABILIDAD.md) y [PUESTA-EN-FUNCIONAMIENTO.md](PUESTA-EN-FUNCIONAMIENTO.md). Las referencias anteriores a trazabilidad pendiente son históricas.

Revisión local del 15 de octubre de 2026. Corresponde al punto 1 de preparación para la puesta en funcionamiento: formularios, consultas SQL, permisos y salida de datos.

## Cambios

- CSRF nativo de CodeIgniter habilitado para todas las solicitudes POST, sin rutas excluidas, incluido el ingreso, cierre de sesión, cuentas, formularios clínicos, informes y peticiones AJAX.
- Todos los formularios POST incluyen el token generado en el servidor mediante `poli_csrf_field()`. Funcionan sin depender de JavaScript para la protección. Las peticiones jQuery lo incorporan solamente cuando el destino pertenece al mismo origen.
- Token estable entre envíos para permitir pestañas y AJAX simultáneos; expiración configurada de 7200 segundos. El navegador recibe la cookie CSRF con SameSite Strict y HttpOnly. Las cookies usan Secure cuando APP_BASE_URL está configurada con HTTPS. Una solicitud sin token o con token incorrecto obtiene 403 y un mensaje que pide recargar.
- Crear historiales de asegurados/beneficiarios y cerrar sesión requieren POST. Los botones sustituyen los antiguos enlaces que modificaban datos por GET. Abrir el formulario de ingreso por GET ya no destruye una sesión activa.
- Consultas heredadas de controladores, modelos y vistas clínicas usan parámetros de CodeIgniter para los valores variables. Se conserva únicamente SQL estructural construido con nombres de tablas elegidos internamente y expresiones estadísticas de valores cerrados; no se aceptan identificadores SQL del usuario.
- Se conservaron las reglas por especialidad y se reforzó la autorización por historial tanto en la validación como en las consultas de lectura y actualización. Editar signos requiere un historial seleccionado. Los familiares de un asegurado/beneficiario no se confunden con familiares de particulares que tengan un identificador numérico coincidente.
- El PDF psicológico verifica que la evaluación pertenezca al historial abierto y que el usuario tenga el rol correspondiente. Los métodos auxiliares de PDF y odontograma ya no son rutas públicas.
- Se escapan datos almacenados en tablas, atributos y campos de texto HTML. Los datos AJAX se insertan como texto o valores de formulario, no como HTML. El texto original se conserva en la BD, incluidos apóstrofes, dosis y comparaciones clínicas.
- Las respuestas de datos usan application/json y los scripts admiten JSON ya interpretado por jQuery. Se retiraron registros de datos clínicos en console.log de los scripts intervenidos.
- Las respuestas de la aplicación incluyen no-store, nosniff, DENY para marcos y Referrer-Policy same-origin. Los nombres de imágenes de estados dentales se limitan a las opciones conocidas.
- Se corrigió la consulta de impresión pediátrica que apuntaba a la antigua tabla medic.signo.

## Verificación

`./scripts/dev.sh test` pasó 638 comprobaciones: las 569 previas y 69 específicas de seguridad. Se verificaron los seis roles, cuentas y revocación de sesiones, validación, integridad referencial y concurrencia, además de:

- POST sin CSRF, con token falsificado y con token como arreglo.
- GET en operaciones de escritura y consultas AJAX que requieren POST.
- Presencia del token en formularios y metadatos necesarios para AJAX.
- Lecturas por identificadores de otro paciente, PDF psicológico ajeno y rutas auxiliares.
- Intentos de inyección SQL y texto almacenado con etiquetas, comillas y manejadores de eventos.
- Conservación del texto clínico original y representación escapada en formularios/tablas.
- Edición de signos sin contexto y tipo de contenido de JSON válido.

Los pacientes de estas pruebas son ficticios y se eliminan al finalizar. No se modificaron registros clínicos originales ni se aplicaron migraciones en esta etapa. Resultados privados: `.local/pruebas-seguridad.json` y `.local/pruebas-seguridad-completo.log`.

También se comprobaron siete variantes de envío CSRF del código JavaScript (datos vacíos, cadena, objeto, FormData, GET y destino externo), y en el navegador se verificaron ingreso, carga AJAX de identificación y cierre de sesión. Para repetir las comprobaciones JavaScript, si Node.js está disponible: `node scripts/test-seguridad-js.js`.

## Continuidad

Para nuevos formularios POST usar `poli_csrf_field()`. Las nuevas peticiones AJAX deben pasar por la integración de seguridad; no agregar exclusiones CSRF para resolver errores de formularios. Todo identificador clínico debe validarse contra el historial y rol antes de consultar o modificar. Escapar la salida según su contexto y conservar el dato original en almacenamiento.

Estos cambios no sustituyen una evaluación independiente de seguridad ni la aceptación clínica. El servidor actual sigue siendo de desarrollo. Continúan pendientes el servidor de producción con HTTPS, datos y cuentas definitivas, revisión de identidades duplicadas, respaldo externo automático con restauración comprobada, trazabilidad de cambios y validación operativa con el personal.

## Acceso y producción (21/10/2026)

Se agregaron bloqueo temporal por intentos fallidos, registro de ingresos, arranque en producción por defecto, cabeceras CSP/HSTS y bloqueo de archivos privados en Apache e IIS. Ver [DESPLIEGUE.md](DESPLIEGUE.md).
