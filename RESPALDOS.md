# Respaldos automáticos locales y copia externa manual

Actualizado el 17 de octubre de 2026 según la operación elegida: el sistema guarda las copias en la computadora principal y el administrador o el encargado de mantenimiento las lleva manualmente al USB.

## Funcionamiento

- Se crea una copia local cada cuatro horas mientras el servicio está activo. En esta Mac el proceso acompañante se inicia con `./scripts/dev.sh start`; en Windows se dejó preparada la tarea programada para el ingeniero.
- La copia incluye PostgreSQL, un bundle del código guardado en Git, el manifiesto y la configuración. Los cambios de código sin commit no forman parte del bundle; esa condición queda registrada. No contiene sesiones ni la clave de cifrado.
- El paquete se cifra y autentica por bloques con libsodium Secretstream XChaCha20-Poly1305.
- Antes de publicarlo se descifra y restaura en una base temporal nueva. Se comparan las 35 tablas y sus restricciones y se comprueba el código Git. La base temporal se elimina al terminar; la base de trabajo no se sobrescribe.
- El administrador ve las fechas de la copia local y de la restauración comprobada. Se avisa si la copia local está atrasada o falló. No aparece una advertencia por no configurar un USB.
- Conectar un USB no dispara ninguna copia ni lo configura automáticamente. Los procesos automáticos nunca acceden al USB.

## Copiar manualmente desde el navegador

1. Ingresa con una cuenta de Administrador Consultorio y abre **Respaldos**.
2. Conecta el USB a la computadora que estás utilizando, que puede ser otro equipo de la red local.
3. Pulsa **Descargar última copia**. Guarda el archivo en el USB o muévelo desde Descargas cuando termine.
4. Comprueba que el archivo esté en el dispositivo y expúlsalo de forma segura.

La descarga entrega únicamente la última copia `.pbackup` cifrada y verificada. Solo admite POST con protección CSRF y acceso administrativo. El servidor comprueba su huella SHA-256 antes de transmitirla y no acepta rutas ni nombres de archivo proporcionados por el navegador. No expone la clave ni archivos privados individuales. Las respuestas son adjuntos, sin caché y con nosniff.

Descargar no confirma que el archivo se haya guardado en el USB: el sistema no marca una copia externa como realizada. Si el encargado de mantenimiento tiene acceso autorizado a la computadora principal, también puede copiar manualmente el archivo cifrado desde `.local/backups/managed/`. No necesita una cuenta nueva ni permisos adicionales en la aplicación para esa tarea del sistema operativo.

La frecuencia de esta copia externa debe acordarse con el responsable; conviene hacerla al terminar la jornada. La copia local permite recuperar errores, pero ante una avería del disco se necesita una copia externa actualizada.

## Copia local inmediata

`Respaldar.command` y `./scripts/dev.sh backup` crean una copia local nueva, cifrada y con recuperación comprobada. El botón web descarga la última copia disponible; no inicia una copia nueva.

```bash
python3 scripts/backup.py run
python3 scripts/backup.py status
```

Por seguridad, en el flujo manual no se eliminan automáticamente copias locales antiguas sin comprobar antes una copia externa. El encargado de mantenimiento debe revisar el espacio disponible y retirar copias antiguas solo después de confirmar que se conservaron las necesarias. El mínimo configurado es siete copias. Los `.dump` históricos anteriores no se eliminan ni convierten automáticamente.

## Clave y configuración

- `.local/backup-keys/master.key`: clave original, que no debe guardarse junto con los respaldos ni en Git. El ingeniero debe conservar otra copia de esta clave en un lugar seguro separado del equipo y del USB de datos.
- `.local/backup-config.json`: ejecutables, frecuencia, conservación y conexión administrativa para los ensayos de restauración.
- `.local/backups/managed/`: copias cifradas y metadatos.
- `.local/backup-state.json`: resultados, sin contraseñas ni registros clínicos.

Sin la clave original no es posible recuperar los archivos. El sistema detecta su pérdida o sustitución y no la regenera silenciosamente cuando ya hay copias o una huella registrada. En Windows el ingeniero debe limitar el acceso mediante permisos NTFS; chmod no sustituye esa configuración.

La cuenta de la aplicación no recibió permisos adicionales. Para restauraciones de prueba en esta Mac se utiliza la administración PostgreSQL local existente. En Windows se debe configurar la cuenta administrativa de verificación y `BACKUP_ADMIN_PASSWORD` en el entorno privado. Los bloqueos del sistema operativo evitan copias simultáneas y se liberan tras una interrupción.

## Windows

`scripts/programar-respaldos-windows.ps1` prepara una tarea de **copia local**, al inicio y a las 08:00, 12:00, 16:00 y 18:00. No copia al USB. No se ejecutó ni validó en el equipo del edificio.

```powershell
.\scripts\programar-respaldos-windows.ps1 -PythonExe 'C:\RUTA\python.exe'
```

El ingeniero debe ajustar los horarios a la jornada real y comprobar una ejecución no interactiva con las credenciales, herramientas y permisos correctos. Requiere PHP con PDO PostgreSQL y sodium, Python, Git y las herramientas PostgreSQL. La tarea usa S4U y no coloca la contraseña de Windows en sus argumentos.

## Recuperación

```bash
python3 scripts/backup.py verify --file RUTA/ARCHIVO.pbackup
python3 scripts/backup.py recover-files --file RUTA/ARCHIVO.pbackup
```

`verify` autentica el archivo, restaura en una base temporal `pconsultorio_restaura_*`, compara los datos y elimina la base. `recover-files` repite ese ensayo y extrae los archivos a una carpeta privada nueva en `.local/recuperaciones/`. Contiene `database.dump`, `source.bundle`, el manifiesto, la configuración y `environment.ini`; puede contener la marca de inicialización. Es información sin cifrar y debe retirarse al terminar la recuperación.

Para una recuperación real, el ingeniero conserva la base averiada y restaura `database.dump` mediante pg_restore en una **base nueva**. Puede clonar `source.bundle` en una carpeta nueva y consultar el commit registrado en el manifiesto. Debe adecuar la conexión, direcciones y rutas al equipo antes de cambiar el sistema activo. No existe un botón que sobrescriba la base de trabajo.

## Herramienta opcional para mantenimiento

Si el ingeniero prefiere realizar la copia manual por terminal, se conservan estas acciones explícitas:

```bash
python3 scripts/backup.py bind-usb --volume RUTA_A_LA_RAIZ_DEL_USB
python3 scripts/backup.py copy-usb
```

No son necesarias para la descarga web. Vincular un dispositivo no activa una transferencia automática. Solo `copy-usb` transfiere las copias locales verificadas, comprueba SHA-256 y puede retirar copias antiguas según la política de conservación, manteniendo al menos siete copias. Nunca borra una local antigua sin una copia externa idéntica. Los procesos `run` y `watch` no invocan estas operaciones.

## Verificaciones

38 pruebas específicas de respaldos, diez de descarga (autenticación, CSRF, integridad, adjunto y archivos privados) y la regresión de los seis roles. Los ensayos se realizan en bases temporales; la base de trabajo sigue con cero pacientes y una cuenta inicial. No se puede comprobar físicamente desde el navegador que el usuario haya llevado la descarga a un USB.

Referencias: [Secretstream](https://doc.libsodium.org/secret-key_cryptography/secretstream), [pg_dump](https://www.postgresql.org/docs/current/app-pgdump.html), [tareas de Windows](https://learn.microsoft.com/en-us/powershell/module/scheduledtasks/new-scheduledtasktrigger).
