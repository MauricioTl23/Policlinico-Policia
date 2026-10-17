# Continuar el desarrollo

**Paso 5 completado el 17/10/2026:** se activó la bitácora de cambios, con acceso administrativo y captura transaccional en la base de datos. Ver [TRAZABILIDAD.md](TRAZABILIDAD.md) y [PUESTA-EN-FUNCIONAMIENTO.md](PUESTA-EN-FUNCIONAMIENTO.md). Las referencias anteriores a trazabilidad pendiente son históricas.

**Actualización del 17/10/2026:** se confirmó que la base importada era de demostración y se inicializó vacía con un solo administrador. Ya no existen CI duplicados ni cuentas de prueba. Las pruebas generales se ejecutan en una base temporal separada. Consulta [DATOS-INICIALES.md](DATOS-INICIALES.md). Los resultados de fechas anteriores que siguen debajo son históricos.

## Rutina diaria

```bash
cd /Users/mauricioteranlimari/Developer/pconsultorio
./scripts/dev.sh start
code .
```

Edita el código, recarga el navegador y ejecuta `./scripts/dev.sh test` después de cambios relevantes. Antes de cambiar tablas, crea un respaldo con `./scripts/dev.sh backup`. Para finalizar usa `./scripts/dev.sh stop`.

Para herramientas PHP en la terminal: `source scripts/entorno.sh`. Composer está disponible como `./scripts/composer`; actualmente no hay paquetes externos que instalar porque CodeIgniter y FPDF están incluidos en el código. Se retiraron del manifiesto las dependencias de prueba del framework original, PHPUnit 4/5 y vfsStream 1.1, incompatibles con este entorno. Las pruebas del proyecto se ejecutan con `./scripts/dev.sh test`.

## Mapa del código

| Carpeta/archivo | Uso |
| --- | --- |
| `application/controllers/` | Rutas y flujos PHP: Login, Paciente, ConsultaM, ConsultaP, ConsultaO, Hpsicologia, Impresion e Informe |
| `application/models/` | Consultas PostgreSQL y escritura de registros |
| `application/views/` | Formularios, tablas y plantillas HTML |
| `assets/js/` | Interacciones jQuery y peticiones AJAX |
| `assets/css/` | Estilos y Bootstrap |
| `application/libraries/` | FPDF y reportes PDF |
| `application/config/` | Configuración y rutas de CodeIgniter |
| `system/` | Framework CodeIgniter 3.1.13 y ajustes de PHP 8.3 |
| `scripts/` | Gestión del entorno, datos de acceso de prueba y comprobaciones |
| `dev-router.php` | Enrutamiento del servidor de desarrollo y bloqueo de archivos privados |

La ruta inicial es `Login`. La base tiene dos esquemas: `public` contiene personal policial, cuentas y destinos; `medic` contiene pacientes, historiales, antecedentes, consultas, odontogramas y el catálogo CIE-10.

La sesión `historial` identifica el historial seleccionado. Muchos módulos requieren abrir primero un paciente desde las listas para establecer esa sesión.

## Cambios realizados para esta Mac

- CodeIgniter 3.1.11 → 3.1.13; atributos `AllowDynamicProperties` en las clases base que usan propiedades dinámicas.
- Dirección local correcta, configuración mediante `.env`, zona horaria `America/La_Paz` y directorio privado de sesiones.
- Consulta de acceso parametrizada y correlación de destino mediante el identificador del personal.
- Conversión de texto para PDF mediante `mb_convert_encoding`, sin las funciones obsoletas `utf8_encode`/`utf8_decode`; tratamiento de texto nulo en FPDF.
- Servidor web en 8085 y clúster PostgreSQL independiente en 55433.
- Seis cuentas ficticias para verificar los roles sin cambiar las cuentas originales.
- Git inicializado, configuración de VS Code, accesos `.command`, Composer local y pruebas de arranque y de paciente/PDF.

Los ajustes de compatibilidad de CodeIgniter y FPDF son cambios locales rastreados en Git. Revísalos al actualizar esas bibliotecas. No se migró a CodeIgniter 4 ni se rediseñó la aplicación.

## Próximos trabajos recomendados

Se completó el refuerzo de formularios CSRF, consultas heredadas con parámetros, permisos por historial y escape de salidas HTML; consulta [SEGURIDAD.md](SEGURIDAD.md). Antes del uso real quedan la preparación del servidor y HTTPS, datos y cuentas definitivas, revisión de CI duplicados, respaldos con restauración comprobada, trazabilidad clínica y aceptación con el personal. Mantén las pruebas de seguridad y de cada flujo clínico, y utiliza las migraciones versionadas para cambios de base.

No publiques el servidor de desarrollo en Internet. La preparación local y sus pruebas no constituyen una auditoría de seguridad ni una validación clínica.

## Git

```bash
git status
git log --oneline
git diff
git add application assets scripts README.md CONTINUAR-DESARROLLO.md
git commit -m "Describir el cambio"
```

La rama preparada es `codex/preparacion-macos`. No se ha enviado código a GitHub ni se han modificado los archivos de Drive. Las contraseñas, respaldos, datos clínicos y sesiones se mantienen fuera del control de versiones.

Documentación de referencia: [CodeIgniter 3](https://codeigniter.com/userguide3/), [PHP](https://www.php.net/docs.php), [PostgreSQL 18](https://www.postgresql.org/docs/18/).

La validación de captura está centralizada en `Validacion_entrada` y `entrada.json`; consulta [VALIDACION-DATOS.md](VALIDACION-DATOS.md) antes de ampliar formularios. Las condiciones de cuentas y los períodos estadísticos conservan sus validaciones específicas.

Las migraciones de `migrations/` se gestionan con `scripts/migrate.php`; no edites versiones aplicadas. Consulta [INTEGRIDAD-BD.md](INTEGRIDAD-BD.md) para las relaciones protegidas, pruebas, auditoría y revisión de identidades pendiente.
