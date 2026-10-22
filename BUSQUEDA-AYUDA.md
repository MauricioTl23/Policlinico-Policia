# Búsqueda global y ayuda por rol

Completado y revisado el 22 de octubre de 2026 en el proyecto local.

## Uso

El cuadro de la barra superior busca entre los historiales activos de asegurados, beneficiarios, particulares y estudiantes. Admite CI, nombre y código de historial, sin distinguir mayúsculas ni tildes. Requiere al menos dos caracteres y devuelve hasta ocho coincidencias; añade más datos para precisar la búsqueda. Confirma CI, tipo y código antes de abrir un resultado. Puedes usar flechas y Enter, Escape para cerrar y `/` para enfocar el cuadro fuera de otros campos.

Buscar no cambia el paciente abierto. El historial cambia al elegir expresamente un resultado. Las fichas anuladas se mantienen fuera de la búsqueda; el administrador las consulta en Historiales anulados. El personal del padrón que aún no tiene historial sigue disponible en los directorios de pendientes para abrir su ficha.

**Ayuda** contiene instrucciones generales, tareas del rol de la sesión y preguntas frecuentes. El filtro admite palabras sin tildes. **Descargar la guía en PDF** genera el manual imprimible del rol actual; enviar un rol distinto por el formulario no cambia el contenido autorizado. El administrador puede consultar orientación para el equipo, con la exclusividad clínica de psicología indicada y sin botones de acceso a sus consultas privadas.

La guía explica altas, apertura del historial, signos vitales, tareas por especialidad, correcciones, contraseñas, respaldos y anulación. La anulación sigue restringida al administrador y a historiales sin atenciones. Las guías no agregan permisos ni eliminan registros.

## Correcciones y comprobaciones

- El buscador cancela peticiones anteriores, elimina su selección al cambiar el texto e ignora respuestas tardías. Enter no puede abrir un paciente de una consulta anterior.
- Se anuncian estados de carga y errores de conexión; los nombres se insertan como texto y los enlaces se limitan al mismo origen.
- Los PDF tienen numeración, pie de guía de uso y saltos que mantienen títulos y pasos legibles. El pie de confidencialidad de los PDF clínicos se conserva.
- Los directorios usan paginación en servidor; se adaptaron las pruebas de alta y anulación a la respuesta real de esas listas.

`./scripts/dev.sh test` pasó **1.293 comprobaciones** sin fallos. Incluye 102 de listas/búsqueda/ayuda y nueve del comportamiento JavaScript del buscador, además de la regresión de roles, seguridad, integridad y otros módulos. Se probaron más de 3.000 historiales ficticios, los siete roles, CSRF, entrada con comillas/comodines, contenido identificativo mínimo y el rol efectivo de cada guía.

Se revisaron en navegador la búsqueda desde Recepción, la selección con teclado y el filtro de ayuda; se generaron y revisaron las guías de los siete roles. Las bases temporales se eliminan al cerrar las pruebas y se comprobó que los datos de trabajo permanecieron intactos. Los informes privados están en `.local/pruebas-busqueda-ayuda.log`, `.local/pruebas-listas.json` y `.local/pruebas-aislamiento.json`.

El ZIP de entrega preparado anteriormente no se regeneró en esta revisión; antes del despliegue debe exportarse el estado actualizado del proyecto.
