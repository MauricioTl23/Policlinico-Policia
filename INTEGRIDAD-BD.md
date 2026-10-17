# Revisión de integridad de la base y del sistema

**Actualización del 17/10/2026:** se confirmó que la base importada era de demostración y se inicializó vacía con un solo administrador. Ya no existen CI duplicados ni cuentas de prueba. Las pruebas generales se ejecutan en una base temporal separada. Consulta [DATOS-INICIALES.md](DATOS-INICIALES.md). Los resultados de fechas anteriores que siguen debajo son históricos.

Verificada el 15 de octubre de 2026 en la base local `pconsultorio_dev`. Se respaldó antes de aplicar cambios: `.local/backups/pconsultorio-20261015-194821.dump`.

La auditoría inicial encontró 29 claves foráneas existentes sin huérfanos, pero faltaban relaciones importantes. También detectó dos historiales de beneficiarios sin su ficha de responsable y 164 grupos de CI repetidos en el personal original. Esos grupos abarcan 330 registros, todos con ID de la importación original (hasta 2108).

## Resultado

| Revisión | Resultado final |
|---|---|
| Claves foráneas | 43; todas validadas y sin huérfanos |
| Referencias sin clave foránea | 0; el identificador heredado de persona en historial se protege mediante referencias explícitas y comprobación de coherencia |
| Consulta/signos/odontograma de diferentes pacientes | 0; ahora también bloqueado por PostgreSQL |
| Historiales sin su persona o con identidad reasignada | 0; la identidad de un historial no se puede mover a otra persona |
| Historiales duplicados por persona/categoría | 0; particular y estudiante comparten la misma identidad de paciente |
| Fichas básicas o piezas dentales duplicadas | 0 |
| Fichas estructurales faltantes | 0; se crearon dos fichas de responsable vacías, sin inventar datos de contacto |
| Usuarios duplicados por correo/persona | 0; índices únicos normalizados y cuenta única por funcionario |
| Secuencias desfasadas | 0 |
| CI duplicados del personal importado | **164 grupos pendientes de confirmar identidad** |

Los duplicados históricos necesitan revisar las identidades antes de corregir CI o fusionar registros. El listado privado está en `.local/revision-ci-personal.csv`: ID, CI, nombres, apellidos, grado y cantidad de historiales/cuentas asociados. No se fusionaron personas ni reasignaron atenciones. Una protección en la base impide añadir nuevos CI repetidos, incluso con dos transacciones concurrentes, y permite editar otros datos de los registros históricos existentes.

## Relaciones añadidas

- Historial → paciente particular/estudiante, personal asegurado o grupo familiar beneficiario: tres referencias explícitas sincronizadas con `tipo` y `fk_id_paciente`, protegidas con claves foráneas y un CHECK.
- Consultas médicas/odontológicas → historial; consultas médicas/odontológicas/psicológicas → profesional de `public.personal`.
- Consulta → signos vitales del mismo historial; consulta odontológica → pieza del odontograma del mismo historial, mediante claves compuestas.
- Destino, formación y jubilación → memorando existente, cuando se indique uno.

Se cambiaron las cascadas que podían eliminar consultas psicológicas al borrar diagnósticos, fichas clínicas al borrar historiales, familiares clínicos al borrar pacientes y cuentas al borrar personal. Los borrados protegidos se rechazan en vez de eliminar la información relacionada. Se conservan las relaciones administrativas heredadas que no afectan esa protección clínica.

## Cambios en la aplicación

La creación de historiales de los tres tipos usa una sola transacción. El paciente nuevo, su historial, sus fichas básicas y las 52 piezas del odontograma se guardan completos o se revierten. El registro repetido de un asegurado o beneficiario reutiliza su historial. Los códigos se calculan con el mayor sufijo numérico, evitando el error de ordenar códigos como texto al pasar de 9 a 10.

La edición de un particular y el cambio particular/estudiante son atómicos. La sesión vuelve a leer el tipo y la persona desde el historial real. Los formularios de particulares y sus familiares no escriben en tablas clínicas de particulares cuando se abrió un asegurado; su contacto de emergencia sigue siendo una referencia del registro de personal. Medicina general no puede editar una consulta pediátrica usando su ID.

Los historiales inexistentes responden 404; un asegurado sin domicilio mantiene sus datos accesibles. Se corrigió el manejo de errores de consultas PostgreSQL cuando `db_debug=false`, para permitir que el código revierta errores controlados sin mostrar advertencias SQL. Ese ajuste al driver de CodeIgniter está rastreado en Git y debe revisarse al actualizar el framework.

## Migraciones y herramientas

`migrations/001_integridad.sql`, `002_fecha_historial.sql` y `003_memorandos.sql` se aplicaron de forma transaccional. La tabla `medic.schema_versions` registra versión, fecha y SHA-256. Repetir la aplicación no repite cambios; modificar una migración ya aplicada genera un error. Los cambios futuros deben usar una nueva migración.

`./scripts/dev.sh start` prepara el entorno y aplica las migraciones pendientes antes de continuar. El migrador está limitado explícitamente a la base local; un despliegue a otra base necesita revisar ese procedimiento.

```bash
source scripts/entorno.sh
php scripts/migrate.php --plan
php scripts/audit-integridad.php
./scripts/dev.sh test
```

La auditoría consulta datos en una transacción de solo lectura. Guarda `.local/auditoria-integridad.json` y el CSV privado de revisión; devuelve un error si detecta referencias rotas, secuencias desfasadas, fichas incompletas o restricciones sin validar. El estado actual es `requiere_revision_de_identidades`, por los CI históricos; los problemas de integridad corregibles automáticamente están en cero. La primera fotografía se conserva en `.local/auditoria-integridad-antes.json`.

## Pruebas

Pasaron **569 comprobaciones automatizadas**, más la auditoría: las 514 anteriores y 55 nuevas (34 de restricciones directas en PostgreSQL, 18 de aplicación HTTP y 3 de concurrencia). Se verificó también la sintaxis de 318 archivos PHP.

Las pruebas directas comprueban referencias inexistentes, pacientes diferentes, identidad inmutable, duplicados, catálogos y borrados protegidos. Se ejecutan dentro de una transacción que se revierte.

Las pruebas HTTP crean registros ficticios, verifican la captura completa, el alta repetida, los límites de códigos, permisos por tipo de paciente, consultas de otra especialidad y acceso a datos sin domicilio. Una prueba provoca deliberadamente un fallo en la inicialización dental de un CI ficticio concreto y comprueba que se reviertan paciente e historial sin exponer SQL. El disparador de prueba se elimina al finalizar. Ejecuta la suite de forma serial contra el entorno local de desarrollo.

La prueba de concurrencia usa dos conexiones independientes que intentan registrar el mismo CI: solo una puede completar la inserción y al terminar se elimina el registro ficticio. Los resultados están en `.local/pruebas-integridad-db.json`, `.local/pruebas-integridad-http.json`, `.local/pruebas-integridad-concurrencia.json` y `.local/pruebas-integridad-completo.log`.
