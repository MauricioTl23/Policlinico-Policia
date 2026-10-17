# Gestión de usuarios

**Recepción incorporada el 17/10/2026:** el administrador ya puede asignar este rol. La regresión actual verifica siete roles, con 827 comprobaciones correctas. Permisos y resultados: [RECEPCION.md](RECEPCION.md). Las cifras de la implementación inicial conservadas debajo son históricas.

**Actualización del 17/10/2026:** se confirmó que la base importada era de demostración y se inicializó vacía con un solo administrador. Ya no existen CI duplicados ni cuentas de prueba. Las pruebas generales se ejecutan en una base temporal separada. Consulta [DATOS-INICIALES.md](DATOS-INICIALES.md). Los resultados de fechas anteriores que siguen debajo son históricos.

Disponible únicamente para **Administrador Consultorio** en el menú **Usuarios**. Cada integrante usa su propia cuenta; registrar un paciente sigue siendo un flujo independiente.

## Crear una cuenta

1. Ingresa como administrador y abre **Usuarios → Nuevo usuario**.
2. Busca el CI del funcionario. Si existe, selecciónalo para vincular el acceso sin duplicar ni modificar sus datos personales. Si tiene una cuenta clínica, vuelve al listado y usa **Gestionar**.
3. Si es personal nuevo, completa CI, nombres, apellidos y grado o título. Se crea su registro básico de personal; los campos administrativos que no se solicitan quedan como «SIN REGISTRO» y no se inventan fechas ni datos personales. No se crea un historial clínico.
4. Indica correo de acceso, rol, unidad o consultorio y estado.
5. Define una contraseña inicial de al menos 12 caracteres y confírmala. El límite es 72 bytes por bcrypt; para frases con tildes o símbolos puede admitirse menos de 72 caracteres.
6. Pulsa **Crear usuario**. Comparte el correo y contraseña de forma privada. El sistema no envía correos.
7. El nuevo usuario ingresa y puede cambiarla desde **Mi contraseña**. El cambio inicial es recomendado, no obligatorio automáticamente.

Roles: Administrador Consultorio, Medico General, Pediatra, Odontologo, Psicologo, Enfermera y Recepción. Se mantienen los permisos clínicos existentes. Las cuentas de módulos históricos ajenos al consultorio (Administrador, Comandante, Registro, Revista) no se gestionan desde esta pantalla. Si un funcionario tiene una de esas cuentas, requiere revisión técnica antes de cambiar su acceso.

## Gestionar una cuenta

Busca por nombre, CI, correo o rol en **Usuarios** y pulsa **Gestionar**. Puedes cambiar correo, rol y unidad, activar/desactivar la cuenta y establecer una nueva contraseña. Deja los dos campos de contraseña vacíos para conservarla. Las cuentas originales que usaban un nombre de usuario en lugar de un correo requieren un correo válido cuando se editen.

Desactivar no elimina al funcionario, su cuenta ni sus atenciones. Las sesiones anteriores quedan inutilizadas en la siguiente solicitud al desactivar la cuenta, cambiar su rol o restablecer su contraseña. Tu propia cuenta no puede desactivarse ni perder el rol de administrador desde este formulario; cambia tu contraseña en **Mi contraseña**. Los datos de identidad existentes se muestran como referencia y no se editan aquí.

**Mi contraseña** está disponible para los siete roles, exige la contraseña actual y cierra todas las sesiones anteriores al guardarse. Vuelve a ingresar con la nueva clave.

## Implementación y pruebas

La migración `004_recepcion.sql` amplía la restricción de roles de la base; conserva los roles anteriores. Se reutilizan `public.users`, `public.personal` y `public.destino`; la nueva unidad se registra como destino y el inicio de sesión toma el último destino con desempate por ID. Correos normalizados, consultas parametrizadas, bcrypt, token de formulario y operaciones de escritura mediante POST. La transacción con bloqueo de tablas serializa las comprobaciones de duplicados entre escrituras de cuentas de este módulo.

El hook `Validar_acceso` comprueba la cuenta activa, personal, rol y huella de contraseña antes de ejecutar acciones de sesiones autenticadas. Las sesiones previas a esta actualización requieren ingresar nuevamente. `MY_Controller` restringe todo el controlador Usuarios al administrador.

Ejecuta `./scripts/dev.sh test`. Incluye 64 comprobaciones base, 19 de estadísticas, 217 de roles y **66 de cuentas**: 366 en total, más la verificación CRUD transaccional y la sintaxis de 315 archivos PHP. Todas pasaron el 15 de octubre de 2026. El módulo de cuentas prueba creación, duplicados, enlace de personal existente, contraseña cifrada, inicio de sesión, cambio de rol, desactivación/reactivación, restablecimiento, cambio propio, revocación de sesiones, protección de la propia cuenta administrativa y rechazo por rol/token/método/formulario inválido.

Las pruebas utilizan cuentas y personal sintéticos que se eliminan al finalizar. Resultado detallado local: `.local/pruebas-cuentas.json`; registro completo: `.local/pruebas-cuentas-completo.log`. Se comprobó visualmente el formulario y el listado, la búsqueda y el ajuste móvil sin desbordamiento horizontal. Esta verificación cubre el módulo y la regresión disponible; continúan pendientes las tareas de seguridad del código heredado descritas en CONTINUAR-DESARROLLO.md.
