# Pruebas por usuario — 15 de octubre de 2026

**Recepción incorporada el 17/10/2026:** el administrador ya puede asignar este rol. La regresión actual verifica siete roles, con 827 comprobaciones correctas. Permisos y resultados: [RECEPCION.md](RECEPCION.md). Las cifras de la implementación inicial conservadas debajo son históricas.

El pie institucional ahora muestra **Gestión clínica · Salud y bienestar policial**. Se retiró del pie visible la atribución personal.

## Resultado

| Perfil | Comprobaciones correctas | Resultado |
| --- | ---: | --- |
| Administrador Consultorio | 31 | Correcto |
| Medico General | 35 | Correcto |
| Pediatra | 35 | Correcto |
| Odontologo | 34 | Correcto |
| Psicologo | 34 | Correcto |
| Enfermera | 37 | Correcto |
| Sin sesión | 11 | Escrituras protegidas |
| **Total de pruebas de usuarios** | **217** | **Sin fallos** |

Además pasaron las 64 comprobaciones generales HTTP/sintaxis y las 19 comprobaciones de cálculo de estadísticas: **300 comprobaciones en total**, junto con la prueba CRUD PostgreSQL existente.

## Cobertura

- Inicio y cierre de sesión, pie institucional y directorios de los seis roles.
- Apertura de un historial ficticio, datos de paciente, responsable, antecedentes y familiares.
- Acceso permitido y rechazado por especialidad: medicina, pediatría, odontología y psicología.
- Acceso a informes por especialidad y exclusividad de Estadísticas para el administrador.
- Rechazo de acciones de escritura de otra especialidad y de escrituras sin sesión.
- Guardado real de una consulta de medicina, pediatría, odontología y psicología en un paciente ficticio.
- Registro de signos vitales en Enfermería.
- Generación de historial PDF para los roles que tienen esa opción.
- Protección del historial tras cerrar sesión.

Las pruebas automáticas se ejecutan por HTTP, verifican respuestas y registros guardados, y usan un paciente ficticio identificado con `TESTROLES-…`. Ese paciente, sus consultas, signos vitales y registros relacionados se retiran al terminar. No se modifican los registros originales. Las secuencias de identificadores pueden avanzar durante las pruebas.

## Correcciones detectadas

1. Se corrigió la comparación `Pediatria` → `Pediatra` para permitir el acceso de la cuenta pediátrica existente.
2. Se inicializó la variable de rol de la vista pediátrica, evitando avisos PHP al mostrar y guardar consultas.
3. Se centralizó en `application/core/MY_Controller.php` la comprobación de sesión y permisos para los controladores clínicos, informes y escrituras relacionadas. Las restricciones siguen las especialidades del menú existente y ahora se aplican también al abrir URLs directamente.
4. Cuando una sección requiere un historial abierto, se solicita seleccionar primero al paciente en vez de intentar cargar datos sin contexto.

Psicología clínica conserva el acceso exclusivo del psicólogo. El administrador mantiene acceso a sus informes agregados, como en el menú existente. El informe psicológico individual sigue disponible mediante su ruta específica para Psicología. No se habilitaron cuentas ni roles nuevos.

## Repetir las pruebas

```bash
cd /Users/mauricioteranlimari/Developer/pconsultorio
./scripts/dev.sh test
```

También se puede ejecutar únicamente la suite por usuario con `python3 scripts/test-roles.py`, después de iniciar el sistema. Los resultados detallados quedan en `.local/pruebas-usuarios.json` y los resultados generales en `.local/ultimo-test.json`. Se usan exclusivamente las seis cuentas locales de prueba.

Esta cobertura verifica los flujos y permisos por módulo indicados. No constituye una auditoría de todas las entradas SQL, reglas clínicas ni autorizaciones sobre cada registro individual del código heredado.
