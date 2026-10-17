# Recepción — 17 de octubre de 2026

## Crear el acceso

Desde una cuenta de administrador: **Usuarios → Nuevo usuario → Rol: Recepción**. Completa los datos de la persona y define su contraseña inicial. No se creó una cuenta compartida ni una identidad ficticia en la base de trabajo.

## Permisos

- Inicio propio orientado al registro de pacientes, sin actividad clínica ni estadísticas.
- Buscar asegurados y beneficiarios y abrir su ficha a partir del padrón existente. Sus datos de origen conservan las restricciones de edición del sistema.
- Registrar particulares y estudiantes y actualizar los datos generales que permite su formulario.
- Consultar familiares y responsables; registrar y editar los contactos según el tipo de paciente. Para particulares y estudiantes puede administrar familiares; para asegurados, los contactos y familiares provienen del padrón policial.
- Cambiar su propia contraseña y cerrar sesión.
- Sin acceso a antecedentes clínicos, signos vitales, exámenes, odontogramas, consultas, diagnósticos, impresiones/PDF clínicos, informes, estadísticas, usuarios o respaldos.

El rol interno es `Recepcion`; la interfaz lo muestra como **Recepción**. Una lista explícita de rutas en `Validar_acceso` limita también las peticiones AJAX y POST y bloquea por defecto cualquier sección nueva. Ocultar enlaces es solo una ayuda de navegación; el servidor exige los permisos. Una desactivación, cambio de rol o contraseña invalida las sesiones previas en su siguiente solicitud protegida.

## Base e integridad

La migración `004_recepcion.sql` amplía `public.users.users_rol_check` conservando los roles originales. La cuenta continúa vinculada a `public.personal` y a su destino; no se agregan relaciones paralelas. El arranque aplica las migraciones antes de crear cuentas de demostración en entornos que las utilicen. La base inicializada no recibe cuentas de prueba.

Se corrigieron también dos problemas encontrados al revisar los directorios: las listas de candidatos a historial ahora comparan IDs dentro de su categoría (personal o beneficiario), y la consulta de familiares de beneficiarios alinea sus columnas y permite personal sin domicilio registrado. Se toma el último domicilio disponible.

## Verificación

`./scripts/dev.sh test` completó **827 comprobaciones correctas**, sin fallos, en una base desechable con siete roles. Incluye 272 de roles, 76 de cuentas y 117 específicas de Recepción, además de seguridad, validación, estadísticas, concurrencia, integridad y sintaxis de 327 archivos PHP.

La cobertura de Recepción comprueba altas de particulares/estudiantes, apertura idempotente de asegurados/beneficiarios, inicialización completa del historial y sus 52 piezas dentales, actualización de datos y contactos, rechazo de referencias de otro paciente, CI/nombres inválidos y duplicados, CSRF, prohibición de escrituras por GET y bloqueo de todos los métodos públicos de los controladores clínicos y administrativos.

La base temporal se eliminó y se confirmó que los datos de trabajo permanecieron sin cambios. La auditoría final de la base real encontró **43 claves foráneas y cero registros huérfanos**, sin restricciones pendientes de validar ni secuencias desfasadas. No se conectó un USB ni se realizaron pruebas de instalación en el edificio.

La suite adicional de respaldos pasó **39 pruebas** de cifrado, retención y verificación. La comparación de restricciones reconoce únicamente las conversiones equivalentes de tipos de las listas conocidas; cambios reales de roles o de validación siguen fallando.

Resultados privados locales: `.local/pruebas-recepcion-regresion.log`, `.local/pruebas-recepcion.json`, `.local/pruebas-cuentas.json`, `.local/pruebas-usuarios.json`, `.local/pruebas-aislamiento.json` y `.local/auditoria-integridad-recepcion.json`.
