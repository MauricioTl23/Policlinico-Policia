# Respaldos y recuperación

Implementado el 17 de octubre de 2026. La aplicación conserva la base limpia con un administrador inicial; el respaldo no modifica sus registros.

## Qué funciona

- Copia PostgreSQL en formato personalizado, tomada junto a una instantánea de solo lectura para comparar exactamente los datos que se exportaron.
- Paquete cifrado y autenticado por bloques con libsodium Secretstream XChaCha20-Poly1305. Incluye la base, el manifiesto de verificación, `.env` y, si existe, la marca de inicialización. Incluye también un bundle de las referencias Git y la configuración de respaldos. No incluye sesiones, logs ni la clave de cifrado; los cambios de código sin commit no forman parte del bundle y se registra esa condición en el manifiesto.
- Cada nueva copia se descifra y restaura íntegramente en una base temporal exclusiva. Se comparan conteos y huellas de contenido de las 35 tablas y sus restricciones; la base temporal se elimina al terminar, incluso ante errores. También se clona el bundle en un repositorio temporal y se verifica el commit registrado. Nunca se restaura sobre la base de trabajo.
- Archivos publicados solo tras completar la verificación, escritura temporal y renombrado; SHA-256 para comprobar la transferencia al USB.
- Bloqueo del sistema operativo que evita ejecuciones simultáneas y se libera automáticamente si el proceso termina abruptamente.
- Estado y advertencias visibles únicamente para el administrador en **Respaldos**, con aviso en su pantalla de inicio. Se distingue copia local verificada de copia USB pendiente/fallida. Un respaldo antiguo o una ejecución fallida genera advertencia.

El restaurador verifica las restricciones; normaliza únicamente una representación equivalente del CHECK de identidad que PostgreSQL reescribe al mover conversiones varchar[]→text[] a cada literal. Las restantes definiciones se comparan sin alterar.

## Automatización y uso diario

En esta Mac, `./scripts/dev.sh start` inicia también un proceso de respaldo mientras el servidor web esté encendido. Comprueba cada cinco minutos si corresponde una nueva copia, inicialmente cada cuatro horas, y reintenta transferir al USB las copias locales verificadas pendientes. Al apagarse el servidor termina el proceso acompañante. No es necesario tener abierto este chat.

`Respaldar.command` y `./scripts/dev.sh backup` usan ahora el respaldo cifrado y verificado. Para consultar el estado:

```bash
cd /Users/mauricioteranlimari/Developer/pconsultorio
python3 scripts/backup.py status
```

Por defecto se conservan copias locales durante al menos 30 días y copias USB durante al menos 90 días, manteniendo siempre un mínimo de siete copias. La limpieza solo afecta archivos creados por este módulo y verificados. No elimina una copia local antigua sin comprobar que exista una copia idéntica en el USB. Si no hay USB, se conservan las locales y se avisa; el ingeniero debe vigilar el espacio libre. Los archivos `.dump` anteriores son respaldos históricos sin cifrado y no se eliminan ni convierten automáticamente.

## Vincular el USB

No había un USB conectado durante la implementación. La copia externa física queda pendiente de que el ingeniero conecte y vincule el dispositivo que se utilizará. El sistema permanece en advertencia mientras falte esa protección; no la presenta como completada.

Cuando esté disponible, configura la raíz de su volumen, por ejemplo:

```bash
# macOS: sustituir por el nombre real del USB montado.
python3 scripts/backup.py bind-usb --volume /Volumes/NOMBRE_DEL_USB
python3 scripts/backup.py run --if-due
```

```powershell
# Windows: sustituir por la letra real del USB; nunca el disco del sistema.
python scripts\backup.py bind-usb --volume E:\
python scripts\backup.py run --if-due
```

La vinculación crea `POLI-Salud-Respaldos` y una marca de identidad en ese USB. Se exige otro dispositivo y se comprueba que continúe montado y que conserve su marca antes de escribir; no se crea silenciosamente una carpeta local cuando falta el USB. Si cambia su letra o nombre de montaje, vuelve a vincular la raíz correcta. Espera a que termine la copia y expulsa el USB de forma segura. La protección ante una avería del equipo depende de mantener esa copia externa actualizada; conviene retirarla y guardarla de forma segura después de completar la copia de cierre.

## Clave y configuración privadas

- `.local/backup-config.json`: ejecutables PHP/PostgreSQL, destino local, USB, intervalo, conservación y conexión administrativa para las restauraciones de prueba.
- `.local/backup-keys/master.key`: clave binaria de 32 bytes, creada una sola vez. La pérdida o sustitución de la clave se detecta y bloquea las nuevas copias; no se regenera silenciosamente si ya hay respaldos o una huella de clave registrada.
- `.local/backups/managed/`: copias `.pbackup` cifradas y metadatos de verificación.
- `.local/backup-state.json`: último resultado y advertencias, sin contraseñas ni registros clínicos.

El ingeniero debe guardar una segunda copia de `master.key` y de la configuración en un lugar seguro **separado del equipo y del USB que contiene las copias**. Sin la clave original no se pueden recuperar los archivos cifrados. No enviar la clave por correo ni incluirla en Git. En Windows, configurar permisos NTFS para que solo las cuentas responsables puedan leer la configuración, las credenciales y la clave; chmod de Python/PHP no sustituye esa configuración.

La cuenta de la aplicación no recibió permisos adicionales de creación de bases. En la Mac de desarrollo se usa la administración PostgreSQL local ya existente mediante el socket privado. En el servidor Windows el ingeniero debe configurar la cuenta administrativa de verificación y `BACKUP_ADMIN_PASSWORD` en el entorno privado, además de los ejecutables. No usar el servidor de desarrollo como instalación definitiva.

## Automatización preparada para Windows

Se dejó `scripts/programar-respaldos-windows.ps1`. No se ejecutó ni instaló una tarea en el equipo del edificio, al que no tenemos acceso.

Después de configurar y probar el primer respaldo en ese equipo, el ingeniero puede ejecutar desde PowerShell con los permisos de registro de tareas:

```powershell
.\scripts\programar-respaldos-windows.ps1 -PythonExe 'C:\RUTA\python.exe'
```

Crea una tarea al inicio y a las 08:00, 12:00, 16:00 y 18:00, con recuperación de ejecuciones pendientes y sin superponer procesos. Cada disparo solicita una copia; el ingeniero debe ajustar los horarios a la jornada real, especialmente el respaldo previo al apagado. Usa la cuenta actual con S4U para recursos locales/USB, sin colocar su contraseña en los argumentos de la tarea. Requiere comprobar los permisos de esa cuenta, el acceso a las herramientas y al USB en una ejecución no interactiva. No sirve para un destino de red bajo esa modalidad. Este script está preparado, pero no se validó en Windows desde esta Mac.

PHP debe tener PDO PostgreSQL y sodium; Python y las herramientas PostgreSQL deben estar configuradas en ese equipo. Estos componentes se verifican como parte de su instalación local.

## Ensayar la recuperación

```bash
python3 scripts/backup.py verify --file .local/backups/managed/NOMBRE.pbackup
```

Se requiere la clave original configurada y las herramientas/conexiones PostgreSQL disponibles. El comando autentica el archivo, restaura en una nueva base `pconsultorio_restaura_*`, compara los datos y elimina esa base. Nunca acepta el nombre de la base de trabajo como destino.

Para recuperar los archivos sin sobrescribir el sistema:

```bash
python3 scripts/backup.py recover-files --file RUTA/ARCHIVO.pbackup
```

Primero se repite el ensayo completo; luego se extraen los archivos autenticados a una carpeta nueva y privada en `.local/recuperaciones/`. Contiene `database.dump`, `source.bundle`, el manifiesto, `environment.ini`, la configuración y la marca de inicialización si se guardó. Esa carpeta contiene credenciales y datos sin cifrar: solo debe manejarla el ingeniero responsable y debe retirarla al terminar.

Para una recuperación real: conservar intacta la base averiada, recuperar la clave privada, ejecutar el comando anterior y hacer que el ingeniero restaure `database.dump` con `pg_restore --no-owner --no-privileges --exit-on-error` en una **base nueva**. El código se puede obtener mediante `git clone source.bundle CARPETA_NUEVA` y el commit se encuentra en el manifiesto. Usar inicialmente las herramientas de respaldo del repositorio de instalación para este ensayo. La reposición de `.env`, la marca de inicialización y el cambio de conexión deben hacerse de manera controlada, adecuando credenciales, dirección y rutas al equipo. No se incluyó un botón web ni un comando que sobrescriba la base activa.

Los códigos de salida del gestor son: 0 operación completa, 1 fallo, 2 copia local válida con USB pendiente/no disponible, 3 otra copia está en curso. El estado en la aplicación permite distinguirlos sin acceder a datos clínicos.

## Pruebas y alcance

- Restauración real de una copia cifrada: coincidieron las 35 tablas, 2.174 filas iniciales y las restricciones. Se eliminó la base temporal; la base de trabajo siguió con cero pacientes y una sola cuenta.
- 37 pruebas específicas: cifrado por bloques, archivos vacíos/grandes, clave incorrecta/perdida/cambiada, alteración/truncamiento, archivo de salida preexistente, archivos de paquete peligrosos, copia USB simulada, checksum, reintentos, conservación, bloqueos y preservación de la última copia válida ante fallos.
- 644 comprobaciones generales del sistema, incluidas las seis nuevas de permisos del apartado Respaldos, ejecutadas en la base aislada.

No se comprobó físicamente una transferencia a USB ni la tarea de Windows: requieren el dispositivo y el equipo del edificio. Los archivos temporales de restauración y las copias locales se crean en directorios privados excluidos de Git. El repositorio contiene solo el código y las instrucciones.

Referencias de implementación: [Secretstream de libsodium](https://doc.libsodium.org/secret-key_cryptography/secretstream), [instantáneas de pg_dump](https://www.postgresql.org/docs/current/app-pgdump.html), [disparadores de tareas de Windows](https://learn.microsoft.com/en-us/powershell/module/scheduledtasks/new-scheduledtasktrigger).
