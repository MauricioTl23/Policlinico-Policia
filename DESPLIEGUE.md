# Configuración para el servidor

Lo que el código ya resuelve y lo que debe hacer quien instale el sistema en el servidor de la Policía. Esta preparación no sustituye la instalación en el edificio ni una revisión independiente de seguridad.

## Entorno de producción

- **Arranque seguro por defecto:** si nadie indica otro entorno, `index.php` usa `production`: los errores no se muestran en pantalla, se guardan en `application/logs/` (visible solo para el servidor) y el usuario ve una página genérica en español. Solo el servidor local de desarrollo (`dev-router.php`) usa `development`.
- **Variables privadas** (archivo `.env` o variables del servidor): `APP_BASE_URL` con `https://…`, `APP_KEY`, `DB_HOST`, `DB_PORT`, `DB_NAME`, `DB_USER`, `DB_PASSWORD`. Opcional: `CI_ENV=production` (también puede definirse con `SetEnv` en Apache o como variable de entorno en IIS).
- **Logs:** se registran errores y fallos de seguridad; los archivos se crean con permisos 0640 y se eliminan a los 90 días. Los registros de accesos se conservan 400 días.
- **Aviso en el inicio:** si el administrador abre el sistema por `http://` en producción, ve una advertencia hasta que se configure HTTPS.

## Archivos privados

`.env`, `.local/` (respaldos, claves y accesos), `.git`, `application/`, `system/`, `scripts/`, `migrations/`, `user_guide/`, los documentos `.md`, `composer.*` y cualquier `.sql`, `.dump`, `.pbackup`, `.key` o `.log` no deben poder descargarse por la web.

- **Apache:** el `.htaccess` de la raíz lo hace con `mod_rewrite` (necesita `AllowOverride All` en la carpeta). Se verificó con un Apache real: todas esas rutas responden 403 y los recursos de `assets/` y `bootstrap/` siguen sirviéndose con sus cabeceras. `.well-known/` queda permitido por si se usa un certificado con validación web.
- **IIS:** `web.config` equivale a esas reglas (carpetas ocultas, extensiones bloqueadas y reescritura a `index.php`). Está escrito según la documentación de IIS y no se probó en un IIS real; el ingeniero debe comprobarlo.
- **Servidor de desarrollo:** `dev-router.php` aplica las mismas reglas y responde 404.
- **Recomendación adicional:** mantener `.env` y `.local/` con permisos NTFS limitados a la cuenta del servicio, o fuera de la carpeta publicada si el equipo lo permite. El código de respaldos espera encontrar `.local` junto al proyecto.

## Cabeceras de seguridad

Cada respuesta de la aplicación envía `Content-Security-Policy` (solo recursos propios, sin marcos externos), `X-Frame-Options: DENY`, `X-Content-Type-Options: nosniff`, `Referrer-Policy`, `Permissions-Policy`, `Cross-Origin-Opener-Policy`, `Cross-Origin-Resource-Policy` y `Cache-Control: no-store`. `Strict-Transport-Security` se envía solo cuando `APP_BASE_URL` es HTTPS. La política permite scripts y estilos en línea porque las vistas actuales los usan; retirarlos permitiría endurecerla más.

## Sesión por inactividad

- La sesión se cierra tras **30 minutos sin actividad** (se cambia con `SESION_MINUTOS` en `.env`, entre 5 y 480). El servidor también rechaza una sesión vencida aunque su archivo siga existiendo.
- Dos minutos antes (o el 30 % del tiempo, si es menor) el navegador avisa con «¿Sigues ahí?» y permite continuar. Mientras la persona escribe o se mueve, el navegador renueva la sesión cada pocos minutos, así que una consulta larga no se pierde. El cierre queda registrado como «Cierre por inactividad».

## Intentos de acceso y registro de ingresos

- **Bloqueo temporal de 15 minutos** cuando hay 5 intentos fallidos de la misma cuenta desde el mismo equipo, 15 de la misma cuenta desde cualquier equipo o 40 desde un mismo equipo. Un ingreso correcto reinicia el conteo de esa cuenta. Se aplica igual a cuentas que no existen, para no revelar cuáles son reales. La respuesta es HTTP 429 con `Retry-After` y se avisa cuántos minutos esperar.
- **Registro de accesos** (tabla `public.accesos`, migraciones `006` y `007`): ingresos correctos, intentos fallidos, bloqueos y cierres de sesión, con cuenta, IP, navegador y hora. Nunca guarda contraseñas. El administrador lo consulta en **Bitácora → Accesos al sistema** con filtros por fecha, resultado y cuenta.
- Si el servidor está detrás de un proxy, configurar `proxy_ips` en `application/config/config.php`; de lo contrario todos los usuarios aparecerían con la IP del proxy y compartirían el límite por equipo.
- **Desbloqueo:** en **Usuarios** una cuenta bloqueada muestra «Bloqueada · N min» y un botón **Desbloquear**; también está en la pantalla de gestión de la cuenta. El desbloqueo no borra nada: se registra como «Desbloqueo por administrador» con quién lo hizo, y los fallos anteriores dejan de contar.

## Pruebas

`scripts/test-acceso.py` (37 comprobaciones: bloqueo, caducidad, reinicio, cuentas inexistentes, registro, consulta administrativa y depuración) y `scripts/test-despliegue.py` (62 comprobaciones: reglas de `.htaccess` y `web.config`, Apache real, producción sin router de desarrollo, páginas de error y cabeceras). Ambas forman parte de `./scripts/dev.sh test`. Si `httpd` no está en el equipo, la parte de Apache se omite y se avisa.

## Sigue pendiente en el edificio

HTTPS con certificado, servidor web y PHP 8.3 con sus extensiones, arranque automático, firewall, tarea de respaldos en Windows y custodia de la clave de respaldo, cuentas reales y ensayo con el personal. Ver [PUESTA-EN-FUNCIONAMIENTO.md](PUESTA-EN-FUNCIONAMIENTO.md).
