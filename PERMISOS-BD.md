# Permisos de PostgreSQL para POLI Salud

La cuenta de ejecución `pconsultorio_app` no es propietaria de la base, los esquemas ni los objetos. `pconsultorio_owner` es el propietario y tiene NOLOGIN: no se utiliza para iniciar sesión. La cuenta de mantenimiento de PostgreSQL pertenece al ingeniero y no se comparte con la aplicación. El administrador del consultorio dentro de POLI Salud sigue siendo un usuario del sistema clínico; no recibe una cuenta administrativa de PostgreSQL.

## Política aplicada

- Conexión a la base y uso de los esquemas public/medic; sin CREATE ni tablas temporales.
- Lectura de tablas y secuencias necesarias para funcionamiento, auditoría de integridad y exportación de respaldos.
- INSERT/UPDATE/DELETE solo en una lista explícita de tablas operativas. Las autorizaciones por rol del sistema siguen comprobándose en PHP.
- Catálogos, versiones de migración y bitácora son de solo lectura para la conexión web. Los disparadores de auditoría escriben en la bitácora como SECURITY DEFINER con propietario independiente y búsqueda de objetos controlada.
- Sin TRUNCATE, desactivación de disparadores, creación de funciones/roles/bases, SET ROLE al propietario ni omisión de auditoría por replicación.
- Los nuevos objetos requieren revisión de permisos: no se concede escritura automática sobre tablas nuevas.

## Instalación o mantenimiento en el servidor

1. El ingeniero crea/importa la base con una conexión administrativa de PostgreSQL. Crea también la cuenta de ejecución exclusiva `pconsultorio_app` con una contraseña propia para ese servidor.
2. Configura DB_HOST, DB_PORT, DB_NAME, DB_USER y DB_PASSWORD de la aplicación. En la configuración web solo se guarda la cuenta restringida.
3. Para el proceso CLI de mantenimiento define MAINTENANCE_DB_USER, MAINTENANCE_DB_HOST y MAINTENANCE_DB_PASSWORD. No se guardan en `.env` ni se asignan al servicio web. Si se emplea autenticación del sistema operativo o un archivo de contraseñas de PostgreSQL, su acceso debe limitarse a la cuenta de mantenimiento.
4. Ejecuta `php scripts/migrate.php --apply` desde ese proceso de mantenimiento. Para actualizaciones con propietario ya separado puede establecer MAINTENANCE_DB_ROLE=pconsultorio_owner y usar SET ROLE desde la conexión administrativa. Las migraciones verifican los checksums existentes y revierten la transacción si fallan.
5. Ejecuta `php scripts/asegurar-permisos.php --apply` desde la conexión administrativa. Este paso aplica de forma transaccional la propiedad y la lista de permisos. No elimina datos ni cambia las contraseñas de las cuentas clínicas.
6. Desde una terminal sin variables de mantenimiento, ejecuta `php scripts/asegurar-permisos.php --plan` y `php scripts/migrate.php --plan`. Debe verse estado correcta, cero objetos propios de la cuenta web, sin escritura en bitácora ni creación en esquemas.
7. Prueba los flujos por rol y genera un respaldo con restauración verificada. Si una migración incorpora tablas operativas nuevas, su autorización de escritura debe añadirse deliberadamente a la lista del script de permisos.

La aplicación puede arrancar con su cuenta restringida. No necesita la contraseña de mantenimiento ni permisos para aplicar migraciones durante las peticiones web.

## Respaldos y recuperación

La exportación usa la cuenta web con permisos de lectura. La verificación crea una base temporal con la conexión de mantenimiento ya configurada para respaldos; la restaura como el propietario indicado en el manifiesto y solo concede lectura a la cuenta de ejecución para comparar los datos. No convierte a la cuenta web en propietaria de la base activa. Las bases y archivos temporales se eliminan al terminar.

Después de recuperar un respaldo como base de trabajo en otro servidor, el ingeniero debe aplicar la política de permisos y verificarla antes de habilitar el acceso. Los respaldos antiguos sin el dato de propietario conservan compatibilidad de verificación; no sustituyen la aplicación de permisos al recuperar la base definitiva.

## Desarrollo local y pruebas

`./scripts/dev.sh start` ejecuta las migraciones y la política mediante el socket administrativo privado del PostgreSQL local de desarrollo. La web sigue conectándose por TCP como pconsultorio_app. Las pruebas aisladas restauran la estructura como pconsultorio_owner y aplican la misma política antes de iniciar el servidor de pruebas.

Las operaciones técnicas de preparación de las pruebas (catálogos ficticios, inyección de un disparador que falla, limpieza de accesos) usan una conexión de mantenimiento limitada por los scripts a bases pconsultorio_pruebas_*. Las peticiones HTTP y las pruebas de permisos usan la cuenta restringida. Las variables de mantenimiento se excluyen del entorno del servidor web de pruebas.

El entorno macOS de desarrollo comparte usuario del sistema operativo con el ingeniero y permite acceso administrativo por socket privado. Eso no equivale al aislamiento entre cuentas del servidor dedicado. En producción, el servicio web debe usar una cuenta del sistema operativo distinta, sin acceso a credenciales de mantenimiento ni claves de recuperación; PostgreSQL debe autenticar las conexiones según la configuración definitiva del servidor. Esta separación del sistema operativo se valida al instalar Windows Server o Linux.
