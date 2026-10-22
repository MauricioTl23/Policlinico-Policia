# Base inicial y cuentas

**Paso 5 completado el 17/10/2026:** se activó la bitácora de cambios, con acceso administrativo y captura transaccional en la base de datos. Ver [TRAZABILIDAD.md](TRAZABILIDAD.md) y [PUESTA-EN-FUNCIONAMIENTO.md](PUESTA-EN-FUNCIONAMIENTO.md). Las referencias anteriores a trazabilidad pendiente son históricas.

El 17 de octubre de 2026 el responsable confirmó que todos los registros importados eran de prueba y pidió una base limpia con un único administrador inicial. La limpieza se aplicó a la base local pconsultorio_dev tras un respaldo completo.

## Resultado

- Cero pacientes, historiales, familiares y atenciones clínicas.
- Cero registros de personal importado, cuentas antiguas, requisitos administrativos y contactos asociados.
- Una cuenta activa de Administrador Consultorio, su registro técnico de personal y un destino para permitir el ingreso.
- Conservados: 2.028 diagnósticos CIE-10, 35 grados, 105 unidades, configuración y las tres migraciones aplicadas. La estructura, índices, funciones y restricciones permanecen.
- Los 164 grupos de CI duplicados pertenecían a los datos de demostración eliminados. La nueva auditoría es correcta: cero duplicados, cero referencias huérfanas y 43 claves foráneas.

El administrador inicial usa la marca técnica TEMP-ADMIN; no representa una identidad oficial y no tiene una fecha de nacimiento inventada. Su correo es un identificador local de acceso; el sistema no envía correos.

## Ingresar y crear el equipo

1. Inicia normalmente con `./scripts/dev.sh start` y abre http://127.0.0.1:8085/.
2. Abre el archivo privado `.local/ACCESO-ADMIN-INICIAL.txt`. Contiene el correo y una contraseña aleatoria exclusiva para esta cuenta. También se actualizó `.local/ACCESOS-LOCALES.txt`.
3. Cambia la contraseña desde **Mi contraseña** y vuelve a ingresar. Al cambiarla, el archivo de acceso inicial ya no refleja la contraseña vigente: actualiza tu gestor de contraseñas o conserva la nueva de forma privada.
4. Desde **Usuarios → Nuevo usuario**, crea cada cuenta con los datos reales de su titular, CI, correo de acceso, rol y unidad; utiliza contraseñas individuales. No compartas una cuenta entre profesionales.
5. Crea el administrador oficial con sus datos reales. Comprueba su ingreso en otra sesión antes de retirar la cuenta inicial.
6. Desde la cuenta oficial, en **Usuarios → Gestionar**, desactiva la cuenta inicial. Se conserva como registro técnico inactivo, sin reutilizar su identidad.

La aplicación impide desactivar o degradar la propia cuenta administrativa desde su formulario; realiza el último paso desde el administrador oficial. No se crearon identidades de funcionarios ni contraseñas oficiales sin los datos de sus titulares.

## Registrar asegurados y beneficiarios

Con la base vacía, el personal y sus familiares se registran desde la aplicación; no hace falta importarlos.

- **Asegurados → Registrar nuevo asegurado:** formulario en tres pasos (datos personales, contacto y domicilio, contacto de emergencia opcional). Al guardar se crea el registro del funcionario y su historial clínico. Solo CI, nombres, un apellido, fecha de nacimiento, género y estado civil son obligatorios.
- **Beneficiarios → Registrar nuevo beneficiario:** primero se busca al titular por CI o nombre; luego se completan los datos del familiar y su parentesco. El CI es opcional para menores sin documento.
- **Abrir historial de personal ya registrado** sigue disponible para quien ya existe como personal (por ejemplo, quien recibió una cuenta desde Usuarios).
- **Corregir datos:** en la ficha de un asegurado o beneficiario, **Editar datos** (solo Administración y Recepción) abre el mismo formulario con los datos actuales, incluidos el domicilio y el contacto de emergencia del asegurado. El titular de un beneficiario no cambia desde allí. Cada corrección queda en la bitácora. Pruebas: `scripts/test-edicion.py`.
- Un CI no se repite entre asegurados, beneficiarios y particulares. Si un dato es incorrecto, el formulario conserva lo escrito y marca el campo.
- Administración y Recepción pueden registrar; cada alta queda en la bitácora. Las pruebas están en `scripts/test-altas.py` (48 comprobaciones).

## Anular un historial abierto por error

- En la ficha, el administrador ve **Anular historial**. Pide un motivo (mínimo 10 caracteres) y una confirmación.
- Solo se anulan historiales **sin atenciones** (sin signos vitales, consultas ni evaluaciones). Con atenciones, el sistema lo rechaza.
- Un historial anulado no se borra: sale de los directorios, de las listas del día y de los conteos, y no se puede abrir. **Historiales anulados** (menú del administrador) lista código, paciente, motivo, fecha y responsable, y permite **Restaurar**.
- La anulación y la restauración quedan en la bitácora. Pruebas: `scripts/test-anulacion.py`.

## Evitar que reaparezcan datos de prueba

`.local/inicializacion.json` registra la inicialización y hace que el arranque y `seed.php` no creen las cuentas de demostración. No elimines este archivo para intentar resolver problemas del servidor. Un segundo intento de inicialización se bloquea, evitando borrar los usuarios/pacientes que registres después.

`./scripts/dev.sh test` ejecuta ahora la batería en una base temporal con un nombre exclusivo `pconsultorio_pruebas_*` y un puerto web independiente. Copia únicamente esquema y catálogos, crea allí las cuentas sintéticas y elimina esa base al terminar. No copies manualmente datos o cuentas de prueba a la base inicial. Los scripts individuales de la suite son herramientas internas; utiliza el comando completo para mantener el aislamiento.

Para despliegue utiliza el procedimiento de servidor que se preparará en el punto 3. Los comandos `dev.sh` son para esta Mac; no son un instalador de producción de Windows.

## Respaldo, validación y recuperación

El respaldo previo inmediato es `.local/backups/pconsultorio-20261017-155812.dump`, con su catálogo de archivo comprobado mediante pg_restore. Permite recuperar la demostración anterior en una base separada si hiciera falta. La limpieza no se revierte con git: los datos se recuperan mediante respaldos de PostgreSQL.

Pasaron 638 comprobaciones automatizadas en la base temporal, además de 28 verificaciones de la inicialización y acceso sin escribir datos de negocio. Se comprobó que el arranque no recrea usuarios de demostración, que los directorios e informes vacíos funcionan y que solo existe una cuenta. Los resultados privados están en `.local/pruebas-inicializacion.json`, `.local/pruebas-aislamiento.json` y `.local/pruebas-aisladas-completo.log`.

El script `scripts/inicializar-datos.php` es de uso único sobre la base local confirmada como demostración. `--plan` muestra el alcance sin modificar datos; `--simulate` ejecuta una limpieza y revierte la transacción; `--apply --confirm-datos-demo` requiere un respaldo reciente y deja la marca de inicialización. Una inicialización completada impide repetir simulación o limpieza. No usar este procedimiento para eliminar registros reales.

Los accesos, respaldos y archivos de `.local` permanecen fuera de Git. Continúan pendientes el servidor de producción, copias externas automáticas con restauración ensayada, trazabilidad de cambios y aceptación operativa con el personal.
