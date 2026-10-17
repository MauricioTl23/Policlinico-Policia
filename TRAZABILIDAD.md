# Paso 5: trazabilidad de cambios

Activada el 17 de octubre de 2026 mediante la migración `005_trazabilidad.sql`. Registra cambios posteriores a su activación; no inventa autoría para registros anteriores.

## Uso del administrador

Abre **Bitácora** en el menú lateral. Puedes consultar fechas (hasta un año por consulta), apartado, creación/modificación/eliminación, número de cuenta y referencia interna de historial. Se muestran 50 eventos por página y los horarios de Bolivia.

Cada evento contiene fecha, cuenta responsable con su identidad y rol en ese momento, acción, apartado, clave del registro y campos afectados. El número de cuenta se muestra junto al responsable. El filtro de historial corresponde a los eventos con vínculo directo al historial; las modificaciones de identificación del paciente aparecen en el apartado de pacientes con su propia clave de registro. Una sola operación puede crear varias fichas y generar varios eventos.

La bitácora registra **nombres de campos**, no valores anteriores y nuevos. Permite identificar, por ejemplo, que una cuenta modificó `tratamiento`, sin revelar el tratamiento ni duplicar el contenido de la historia clínica. No permite reconstruir los valores previos: para recuperación se utilizan los respaldos. Tampoco es un registro de lectura, inicios de sesión o intentos rechazados.

Las contraseñas y hashes nunca se guardan como contenido auditado. Un cambio de contraseña registra únicamente el nombre del campo afectado. El administrador tampoco recibe el contenido privado de psicología a través de esta pantalla.

## Cómo se registra

`Validar_acceso` valida la sesión y establece el contexto de autoría en la conexión PostgreSQL con valores controlados por el servidor. Las conexiones persistentes están desactivadas. Un identificador aleatorio agrupa los eventos de cada solicitud. El navegador no proporciona la identidad del responsable del evento.

Veinte tablas de pacientes, historiales, fichas, consultas, contactos, CIE-10, personal y cuentas tienen disparadores de fila para INSERT, UPDATE y DELETE. Los cambios reales se detectan comparando la fila anterior y posterior dentro del disparador; solo se guardan las claves de los campos distintos. Un UPDATE idéntico no genera evento.

La escritura del evento comparte la transacción del cambio: si hay rollback, ambos se revierten; si falla la auditoría, el cambio no se confirma. Al crear un paciente se consulta explícitamente su propia secuencia de identificadores, evitando que la secuencia de la bitácora interfiera con el historial.

Las operaciones por conexión directa a la base se identifican como **Operación técnica**, con el usuario de conexión, sin atribuirlas a una persona de la aplicación. Los datos del actor y las referencias de registros son instantáneas históricas, no claves foráneas hacia cuentas o pacientes vivos. Así la evidencia permanece aunque desaparezca un registro. Las relaciones de los datos de negocio conservan sus 43 claves foráneas.

La aplicación solo ofrece consulta administrativa. Los disparadores rechazan INSERT manual, UPDATE, DELETE y TRUNCATE de la bitácora, y rechazan TRUNCATE de las tablas auditadas. No existe un botón de borrar, editar o exportar eventos. El ingeniero con privilegios de propietario de la base puede modificar el esquema o desactivar disparadores; este mecanismo no es un archivo externo inviolable ni una firma digital independiente del administrador de PostgreSQL.

## Respaldos y mantenimiento

`medic.bitacora` se incluye en los respaldos cifrados, en el manifiesto de contenidos y en la comparación de restauración. Recuperar una copia se ensaya en una base nueva y no sobre la base activa. No se purgan eventos automáticamente. El encargado debe revisar el crecimiento y conservar los respaldos antes de definir una política de archivo.

No uses vaciados masivos sobre las tablas auditadas ni desactives disparadores como mantenimiento rutinario. Los cambios técnicos deben ejecutarse con acceso autorizado y su autoría técnica debe documentarse fuera del sistema cuando se necesite identificar a la persona responsable.

## Verificación

`./scripts/dev.sh test` completó **905 comprobaciones correctas**, sin fallos, usando siete roles en una base temporal eliminada al terminar. Los datos de trabajo permanecieron sin cambios. Incluye:

- 55 pruebas HTTP de trazabilidad: autoría real, solicitud, filtros, paginación, bloqueo de los otros seis roles, privacidad y ausencia de eventos confirmados ante validación, CSRF o permisos rechazados.
- 15 pruebas SQL de trazabilidad: alta técnica, campos afectados, no-op, bloqueo de manipulación, rollback conjunto, fallo forzado de auditoría, cambio de contraseña sin hash y evidencia de eliminación.
- Regresión de cuentas, seguridad, referencias entre registros, concurrencia, validación, estadísticas y sintaxis de 331 archivos PHP.

Se revisó visualmente la pantalla administrativa y su estado sin eventos. Resultados privados: `.local/pruebas-trazabilidad-regresion.log`, `.local/pruebas-trazabilidad-http.json`, `.local/pruebas-trazabilidad-db.json` y `.local/pruebas-aislamiento.json`.
