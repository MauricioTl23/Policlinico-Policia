# Policonsultorio Policial — desarrollo en macOS

**Paso 5 completado el 17/10/2026:** se activó la bitácora de cambios, con acceso administrativo y captura transaccional en la base de datos. Ver [TRAZABILIDAD.md](TRAZABILIDAD.md) y [PUESTA-EN-FUNCIONAMIENTO.md](PUESTA-EN-FUNCIONAMIENTO.md). Las referencias anteriores a trazabilidad pendiente son históricas.

Proyecto preparado desde el código y el respaldo de Google Drive el 15 de octubre de 2026.

## Iniciar y probar

En Finder, abre esta carpeta y haz doble clic en **Iniciar.command**. Se inician el servidor web y la base local, y se abre el navegador en **http://127.0.0.1:8085/**.

Las cuentas y la contraseña están en [.local/ACCESOS-LOCALES.txt](.local/ACCESOS-LOCALES.txt). La cuenta principal es `admin@pconsultorio.test`. También hay cuentas de medicina general, pediatría, odontología, psicología y enfermería. Son cuentas nuevas de desarrollo; las cuentas originales se conservan.

- **Probar.command** ejecuta las pruebas automáticas.
- **Abrir-editor.command** abre el proyecto en Visual Studio Code.
- **Respaldar.command** crea una copia cifrada en `.local/backups/managed/`, comprueba su restauración y permite al administrador descargarla para copiarla manualmente a un USB. Consulta [RESPALDOS.md](RESPALDOS.md).
- **Detener.command** detiene los dos servidores y conserva los datos.

Desde Terminal:

```bash
cd /Users/mauricioteranlimari/Developer/pconsultorio
./scripts/dev.sh start
./scripts/dev.sh test
./scripts/dev.sh backup
./scripts/dev.sh stop
```

Después de reiniciar la Mac, vuelve a ejecutar `Iniciar.command`. No se necesita Apache, Docker ni XAMPP.

## Prueba manual

1. Entra como administrador usando el archivo de accesos.
2. Abre **Lista de Pacientes → Registrar Nuevo**.
3. Registra un paciente ficticio, con nombres y apellidos en mayúsculas, fecha de nacimiento y una CI de prueba única.
4. Busca el registro en la pestaña **Directorio de pacientes**. La pestaña **Atenciones de hoy** contiene las consultas del día y puede estar vacía.
5. Abre **VER**, comprueba sus datos y edítalos.
6. Abre la opción de impresión del historial y genera el PDF.
7. Revisa las listas de asegurados y beneficiarios, y las pantallas de informe.
8. Sal de la sesión y prueba otro rol.

Las pruebas automáticas verifican siete roles, cierre de sesión, rechazo de credenciales inválidas, pantallas principales, recursos estáticos, bloqueo de archivos privados, registro/lectura/edición de un paciente ficticio, impresión PDF y sintaxis PHP. El paciente de la prueba automática se elimina al terminar. También se verifica CRUD PostgreSQL dentro de una transacción revertida; las secuencias de identificadores pueden avanzar.

El resultado más reciente está en `.local/ultimo-test.json`. Estas pruebas cubren el arranque y los flujos indicados; no certifican todas las consultas médicas ni las reglas clínicas del sistema.

## Herramientas y configuración

- PHP 8.3 con `pgsql`, `pdo_pgsql`, `mbstring`, `gd`, `iconv` y demás extensiones de Homebrew.
- CodeIgniter 3.1.13 incluido en `system/`.
- PostgreSQL 18 instalado en esta Mac, con un clúster separado para este proyecto.
- Composer local: `./scripts/composer --version`.
- Visual Studio Code con Intelephense para PHP.

Para usar `php`, `composer` y `psql` sin rutas completas en una sesión de Terminal:

```bash
source scripts/entorno.sh
php -v
composer validate --strict
```

VS Code tiene configurado el ejecutable PHP, el entorno del terminal y tareas para iniciar, detener, probar y respaldar el sistema.

| Parámetro | Valor local |
| --- | --- |
| Web | `http://127.0.0.1:8085/` |
| PostgreSQL | `127.0.0.1:55433` |
| Base de datos | `pconsultorio_dev` |
| Usuario de base | `pconsultorio_app` |
| Contraseña de base | Campo `DB_PASSWORD` de `.env` |
| Datos PostgreSQL | `.local/postgres/` |
| Sesiones PHP | `application/cache/sessions/` |

Puedes registrar esa conexión en pgAdmin 4, que ya está instalado. Inicia antes el sistema. El usuario de la aplicación administra únicamente su base local, sin privilegios de superusuario.

Los servidores escuchan solo en esta Mac. El PostgreSQL que ya estaba instalado en el puerto 5432 se mantiene separado. No cambies los puertos de `.env` después de inicializar el clúster sin actualizar también su configuración.

## Archivos y respaldos

En `.local/originales/` se conservan el ZIP descargado, `poli.backup` y la documentación PDF original. El respaldo de origen es SQL de texto de PostgreSQL 9.5; el instalador elimina únicamente instrucciones incompatibles y cambios de propietario/permisos para restaurarlo de forma transaccional en la base local. Los bloques de datos se conservan.

`.env`, `.local/`, las sesiones y los registros están excluidos de Git. El respaldo contiene información del proyecto original; no subas estas carpetas a repositorios públicos. Git conserva la importación del código original, la preparación local y las mejoras posteriores. No hay un repositorio remoto configurado.

Para recuperar un respaldo local `.dump`, crea una base nueva y usa `pg_restore --no-owner --no-privileges`; evita restaurar encima de la base en la que estés trabajando. Antes de cambios de estructura, ejecuta `Respaldar.command`.

## Problemas de arranque

- **Puerto ocupado:** ejecuta `./scripts/dev.sh status`. Los scripts no detienen programas ajenos. Cierra la otra instancia del sistema o revisa el puerto.
- **Error de PHP:** revisa `.local/php-server.log` y `application/logs/`.
- **Error PostgreSQL:** revisa `.local/postgres.log` y `.local/restore.log`.
- **Error después de editar:** detén e inicia el sistema. El servidor local desactiva OPcache para cargar los cambios del código.
- **Finder no abre un `.command`:** ejecútalo desde Terminal, por ejemplo `./Iniciar.command`.

Para continuar programando, lee [CONTINUAR-DESARROLLO.md](CONTINUAR-DESARROLLO.md).

## Interfaz renovada

El sistema usa la interfaz POLI Salud, con navegación lateral, directorios con búsqueda y pestañas, contexto del paciente y avisos al guardar. Consulta [DISENO.md](DISENO.md) para conocer el recorrido y los archivos del diseño.

## Estadísticas del administrador

El Administrador Consultorio dispone del apartado **Estadísticas** en el menú lateral: consultas, pacientes atendidos, nuevos historiales, signos vitales, especialidades, diagnósticos, actividad por profesional y demografía. Incluye filtros, CSV e impresión. Consulta [ESTADISTICAS.md](ESTADISTICAS.md) para los criterios y pruebas.

## Pruebas de los siete roles

El comando de pruebas también ejecuta `scripts/test-roles.py`: 272 comprobaciones de usuarios, permisos y guardado sobre un paciente ficticio que se elimina al terminar. Consulta [PRUEBAS-USUARIOS.md](PRUEBAS-USUARIOS.md) para los resultados y las correcciones realizadas.

## Gestión de cuentas

El administrador dispone de **Usuarios → Nuevo usuario** para crear accesos, vincular personal existente y asignar roles. **Gestionar** permite activar/desactivar cuentas y restablecer contraseñas. Todos los roles tienen **Mi contraseña**. Consulta [USUARIOS.md](USUARIOS.md) para el procedimiento y las 66 pruebas adicionales integradas en `./scripts/dev.sh test`.

## Validación de entradas

Los formularios de pacientes, familiares, responsables, usuarios y atención clínica validan el tipo, tamaño y formato de cada campo al capturar y al guardar. Los nombres se normalizan como **Juan Manuel** y rechazan números. Consulta [VALIDACION-DATOS.md](VALIDACION-DATOS.md) para las reglas y las 148 comprobaciones nuevas integradas en `./scripts/dev.sh test` (514 en total).

## Integridad de la base

El entorno aplica migraciones versionadas al iniciar y protege las relaciones entre pacientes, historiales, consultas, signos, odontogramas y profesionales. `./scripts/dev.sh test` incluye 55 pruebas adicionales de integridad y concurrencia (569 en total), además de una auditoría de la base. Consulta [INTEGRIDAD-BD.md](INTEGRIDAD-BD.md): incluye los cambios y el pendiente de revisar 164 grupos de CI repetidos del personal importado.

## Respaldos automáticos

El administrador puede revisar **Respaldos** para ver el resultado y las advertencias. En esta Mac, el arranque inicia también el proceso de respaldo cada cuatro horas mientras funciona el servidor. La descarga manual al USB, la clave de recuperación y la tarea de copia local preparada para Windows se explican en [RESPALDOS.md](RESPALDOS.md). Los respaldos nuevos usan `.pbackup`; las instrucciones anteriores sobre `.dump` corresponden a los archivos históricos.

## Recepción

El administrador puede crear una cuenta con rol **Recepción** desde Usuarios → Nuevo usuario. Este rol registra particulares y estudiantes, abre historiales de asegurados y beneficiarios existentes y gestiona datos generales, familiares y responsables según las reglas de cada tipo de paciente. Los datos del padrón policial conservan sus restricciones de edición. No accede a antecedentes clínicos, signos vitales, consultas, diagnósticos, PDF clínicos, informes, estadísticas, usuarios ni respaldos. Puede cambiar su propia contraseña. Las pruebas usan siete roles en una base temporal y no crean cuentas en la base de trabajo. Consulta [RECEPCION.md](RECEPCION.md) para permisos y resultados actuales.
