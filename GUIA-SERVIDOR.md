# POLI Salud — instalación y operación en un servidor dedicado

Este paquete prepara una instalación NUEVA. No contiene pacientes, cuentas reales, contraseñas, claves de respaldo, sesiones, logs ni la base de trabajo del equipo de desarrollo. Incluye la estructura de PostgreSQL y los catálogos CIE-10, grados y unidades. Al inicializar se genera una sola cuenta administrativa con contraseña aleatoria propia de esa instalación.

## Herramientas y ubicación

- PHP 8.3.36 o una revisión posterior de seguridad de la rama 8.3, con pgsql, pdo_pgsql, mbstring, gd, iconv y sodium. No habilitar el servicio web con una revisión anterior.
- PostgreSQL 18, incluyendo psql, pg_dump y pg_restore.
- Python 3.10 o posterior y Git disponibles para los procesos de mantenimiento y respaldos.
- Apache 2.4 con mod_rewrite y AllowOverride All, o IIS con PHP FastCGI y URL Rewrite. La instalación efectiva y las pruebas de HTTPS, firewall y servicios se realizan en el servidor de destino.

No se necesita descargar librerías de Composer: CodeIgniter, FPDF y los recursos del navegador ya están incluidos. El ZIP no incluye los instaladores del sistema operativo, PHP, PostgreSQL, Python ni Git.

Extraer en una carpeta exclusiva del servidor. Mantener `scripts`, `database`, `migrations`, `.git`, `.env` y `.local` inaccesibles por HTTP. El .htaccess y web.config incluidos contienen las reglas; comprobarlas en el servidor real. El servicio web debe usar una cuenta del sistema operativo distinta de la de mantenimiento. Proteger por ACL/NTFS los archivos privados y las claves de recuperación.

## Verificar el paquete

Comparar SHA-256 del ZIP con el archivo .sha256 entregado. Después de extraer:

    python scripts/instalar.py verificar
    python scripts/instalar.py requisitos --php RUTA_PHP --pg-bin CARPETA_BIN_POSTGRESQL

En Linux puede usarse `python3`. En Windows, `python` o `py -3`, según la instalación. RUTA_PHP es el ejecutable PHP; CARPETA_BIN_POSTGRESQL contiene psql, pg_dump y pg_restore. Omitir las opciones si las herramientas correctas ya están en PATH.

RELEASE.json identifica el commit y la etiqueta del código de origen y contiene el hash de cada archivo de funcionamiento. La comparación detecta pérdidas o cambios respecto de esa entrega; no sustituye comprobar que el ZIP procede de una fuente confiable.

## Preparar PostgreSQL y la configuración privada

El ingeniero debe crear una base vacía y una cuenta de ejecución exclusiva. Desde psql conectado como administrador puede crear `pconsultorio_app` con LOGIN y sin privilegios administrativos, establecer su contraseña con `\password pconsultorio_app` y crear `poli_salud` como base nueva con TEMPLATE template0. No reutilizar ni vaciar una base que ya contenga información.

Copiar `.env.example` como `.env` y completar URL, dirección/puerto de PostgreSQL, base, cuenta restringida y su contraseña. Generar APP_KEY nueva; por ejemplo, con `php -r "echo bin2hex(random_bytes(32)), PHP_EOL;"`. No compartir el .env ni incluirlo en Git.

En la terminal CLI de mantenimiento definir MAINTENANCE_DB_USER, MAINTENANCE_DB_HOST y MAINTENANCE_DB_PASSWORD para la conexión administrativa. Usar los mecanismos privados del sistema operativo para cargar esas variables; no guardarlas en .env, en el servicio web ni en instrucciones compartidas. En una instalación nueva omitir MAINTENANCE_DB_ROLE; el inicializador transfiere después la propiedad a pconsultorio_owner, que tiene NOLOGIN.

## Inicializar exclusivamente una base nueva

    python scripts/instalar.py inicializar --php RUTA_PHP --pg-bin CARPETA_BIN_POSTGRESQL

El comando verifica los archivos, exige una base vacía, importa estructura y catálogos en una transacción, verifica migraciones, aplica los permisos restringidos y genera el administrador inicial. Nunca ejecuta DROP DATABASE, TRUNCATE ni sustituye una instalación existente. Si la base no está vacía, se detiene. Si una fase posterior a la importación falla, el ingeniero debe revisar y completar esa fase; repetir inicializar no borrará la base parcialmente preparada.

La contraseña nueva se guarda solo en `.local/ACCESO-ADMIN-INICIAL.txt`. Ingresar con esa cuenta, cambiar la contraseña y crear las cuentas oficiales desde Usuarios. La cuenta inicial es técnica; crear el administrador oficial y desactivar la inicial desde su cuenta.

El comando no publica el sitio ni inicia servicios. Puede preparar la base antes de actualizar PHP y avisará si falta el parche requerido; no habilitar la web hasta completar ese requisito.

## Activar y comprobar el servidor

Configurar Apache/IIS con index.php como entrada y CI_ENV=production. Configurar APP_BASE_URL con HTTPS, certificado confiado por los equipos, nombre/IP estable y firewall para la LAN autorizada. PostgreSQL puede permanecer escuchando únicamente en loopback si comparte servidor con la web. No se requiere publicar puertos a Internet para trabajar dentro del edificio.

Configurar servicios automáticos y evitar la suspensión durante la atención. Probar con las cuentas de cada rol, búsquedas, altas, signos, consultas, correcciones, informes y PDF. Comprobar que dos pestañas no puedan enviar el formulario de otro paciente y que una edición anterior no sobrescriba cambios recientes. En IIS/Windows o Apache/Linux deben verificarse estas condiciones en el equipo real; la prueba de la entrega no reemplaza esa aceptación.

## Respaldos

La carpeta contiene un repositorio Git operativo de UN solo commit con los archivos de funcionamiento. Es necesario para que el respaldo incluya el código; no contiene el historial de desarrollo. No eliminar .git y no ejecutar git init encima. `.env`, `.local`, sesiones y logs quedan excluidos del repositorio. El ZIP se identifica además con el commit/etiqueta del repositorio de origen en RELEASE.json.

Configurar `.local/backup-config.json` con las rutas reales del servidor para PHP, herramientas PostgreSQL, carpeta de copias, clave y conexión administrativa de verificación. La clave se genera al preparar la configuración; guardar una copia segura separada del servidor y del USB. La conexión administrativa para verificar restauraciones se suministra al proceso de respaldo, nunca al servicio web.

    python scripts/backup.py run
    python scripts/backup.py status

La copia debe aparecer verificada en Respaldos y en el estado CLI. Se cifra y se comprueba restaurándola en una base temporal, sin reemplazar la activa. Programar el comando mediante el sistema de tareas del servidor. En Windows se incluye programar-respaldos-windows.ps1; en Linux el ingeniero configura el servicio/temporizador equivalente. La copia al USB sigue siendo manual, mediante descarga administrativa o copia por el encargado. Probar la recuperación con el ingeniero.

La configuración inicial de herramientas de respaldo detecta las herramientas en PATH; revisar sus rutas antes de programarlo. El usuario de verificación y su autenticación deben configurarse para ese servidor. Los permisos PostgreSQL se describen en PERMISOS-BD.md.

## Actualizaciones futuras

No volver a inicializar una base en uso. Respaldar, detener el acceso de usuarios, instalar la versión aprobada, aplicar migraciones desde la conexión CLI de mantenimiento y ejecutar asegurar-permisos.php --apply. Verificar permisos, recuperación y flujos antes de volver a habilitar el servicio. Conservar el ZIP y su SHA-256 como referencia de la versión entregada.
