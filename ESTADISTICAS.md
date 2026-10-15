# Estadísticas del administrador

Entra como **Administrador Consultorio** y selecciona **Estadísticas** en el menú lateral. La pantalla y la descarga CSV comprueban el rol en el servidor; los demás roles reciben un acceso denegado aunque conozcan la URL.

## Indicadores

- Consultas de medicina general, pediatría, odontología y psicología, contadas por registro clínico.
- Pacientes atendidos, contados como historiales distintos con consultas en el período.
- Nuevos historiales y registros de signos vitales, por sus propias fechas y separados del número de consultas.
- Evolución diaria o mensual, incluidas las fechas sin actividad.
- Consultas por especialidad; pacientes atendidos por tipo, género y grupo de edad.
- Los ocho diagnósticos CIE-10 más frecuentes y los ocho profesionales con más registros.
- Comparación con el período inmediatamente anterior de la misma duración, días activos y promedio por día activo.

El período inicial es el mes actual. Hay accesos para los últimos 30 días, el año y todo el historial. El rango completo comienza en el registro más antiguo de consultas, historiales o signos vitales, para incluir los historiales abiertos antes de la primera consulta. Para períodos de más de diez años se ofrece una ventana de los últimos diez años.

Las fechas inicial y final se incluyen completas. Los filtros rechazan fechas inexistentes, fechas futuras, rangos invertidos y períodos de más de 3.660 días entre inicio y fin. La descarga CSV usa el mismo filtro, puede abrirse en Excel y contiene indicadores agregados y diagnósticos; no incluye nombres ni cédulas de pacientes. El botón Imprimir utiliza la impresión del navegador, que permite guardar como PDF.

## Interpretación

La cantidad de pacientes corresponde a historiales únicos; no se combinan posibles historiales duplicados de una misma persona. La edad se calcula al cierre del período. «Sin especificar» y «Sin fecha válida» hacen visibles los datos incompletos. Las consultas se asignan a la fecha guardada en su registro clínico, que puede diferir de la fecha del ingreso de signos vitales.

La actividad por profesional describe volumen de registros, no calidad de atención. Las estadísticas no estiman citas, tiempos de espera ni resultados clínicos que esta aplicación no registra. Los porcentajes y sus bases se explican en la propia pantalla.

## Desarrollo y pruebas

- Controlador: `application/controllers/Estadisticas.php`.
- Consultas agregadas: `application/models/estadisticas_model.php`.
- Vista: `application/views/estadisticas.php`.
- Estilos y validación del filtro: `assets/css/estadisticas.css` y `assets/js/estadisticas.js`.
- Prueba de cálculos: `scripts/test-estadisticas.php`, con datos ficticios dentro de una transacción revertida.

`./scripts/dev.sh test` ejecuta 64 comprobaciones HTTP y de sintaxis, las comprobaciones de base existentes y 19 pruebas de estadísticas. Estas últimas verifican deduplicación de pacientes, límites del día, separación de signos vitales, especialidades, edad, género, tipos de paciente, comparación anterior y conciliación entre tendencias y totales. No se requieren tablas nuevas ni bibliotecas externas.
