# Validación de datos de entrada

Los formularios de captura ahora comparten reglas por campo en el navegador y en el servidor. El servidor rechaza entradas inválidas antes de que los modelos escriban, aunque se envíen directamente por HTTP. La búsqueda general conserva la posibilidad de combinar nombres, CI, números y texto.

| Campo | Regla |
|---|---|
| Nombres y apellidos | Letras Unicode, tildes, ñ, espacios, apóstrofes y guiones. Sin dígitos ni otros símbolos. Espacios repetidos se reducen y se aplica formato de nombre: `jUAN   mANUEL` → `Juan Manuel`, `MARÍA JOSÉ` → `María José`, `o'connor` → `O'Connor`. Se preserva la capitalización mixta establecida, como McDonald, y se dejan en minúscula partículas internas como de, del, la y los. |
| CI | Base numérica y complemento opcional separado por guion, formado por números y una letra: `1234567` o `1234567-1A`. La letra se guarda en mayúscula. Se rechaza `SXSWI11232`, prefijos de letras, espacios, puntos y barras. Es una regla de captura acordada; no comprueba la autenticidad del documento. |
| Teléfonos y celulares | Entre 7 y 15 dígitos; se permiten + al inicio, espacios, guiones y un par de paréntesis. Son opcionales si se desconocen. El valor histórico `0` se admite como sin dato. Se usan campos de teléfono, sin notación científica ni pérdida de ceros iniciales. |
| Fechas | Fechas reales con formato ISO y sin fechas futuras en nacimientos, atenciones, informes e impresiones. Se validan años bisiestos. |
| Horas | Formato HH:MM, de 00:00 a 23:59. |
| Mediciones | Números no negativos; hasta dos decimales en talla, peso y temperatura; frecuencias enteras. La coma decimal se convierte a punto. Se rechazan valores como NaN, infinito, notación científica y negativos. |
| Presión arterial | Dos números de hasta tres dígitos separados por `/`, como 120/80; sin agregar mmHg. Se eliminan espacios alrededor de la barra. |
| Opciones y referencias | Solo los valores disponibles de cada lista. Las referencias deben ser enteros positivos, existir y corresponder al paciente seleccionado cuando aplique. El código CIE-10 debe existir y coincidir con el diagnóstico seleccionado si se envían ambos. |
| Notas, domicilios, profesiones, unidades y títulos | Texto con puntuación y números, dentro del tamaño del campo de la base. No se convierten en nombres ni se elimina información como dosis o números de calle. Se rechazan caracteres de control y entradas de tipo arreglo en campos escalares. |
| Correo y contraseñas | Se conservan las validaciones del módulo de cuentas: correo válido y único, contraseña de al menos 12 caracteres, confirmación, contraseña actual para el cambio propio y límite de bcrypt. Las contraseñas no se recortan ni se reformatean. |

Los límites unificados de captura son talla 0–400 cm, peso 0–500 kg, temperatura 0–100 °C, frecuencia cardíaca 0–300 y respiratoria 0–100. Son controles de formato/captura, no rangos de normalidad ni alertas diagnósticas. Se conserva `0` como ausencia de medición por compatibilidad con el sistema existente; el campo muestra esa indicación en su ayuda.

## Comportamiento

Los errores de formato se muestran junto al campo y bloquean el envío sin borrar lo escrito. Los errores detectados por el servidor devuelven HTTP 422 con un resumen y opción de volver al formulario; las solicitudes AJAX reciben errores JSON. Las escrituras cubiertas deben enviarse mediante POST. El control de acceso se ejecuta antes de la validación.

Las identidades nuevas o editadas se guardan con el formato de nombre; no se realiza una modificación masiva de nombres históricos. Los apellidos pueden quedar vacíos si no corresponden; el código de historial usa el nombre como alternativa. La fecha de nacimiento del registro nuevo ya no se completa con el día actual y el grupo sanguíneo comienza como **Sin dato**, evitando asumir O+.

Las mediciones mostradas como referencia dentro de una consulta son de solo lectura; se editan mediante su formulario de signos vitales. Se corrigió el campo de estado de prótesis (`estpro`) que antes no coincidía con el nombre leído por el modelo. La generación de historiales de particulares, asegurados y beneficiarios usa parámetros para admitir apellidos con apóstrofes sin romper SQL; el alta de particulares es transaccional y comprueba CI repetidos antes de insertar.

## Mantenimiento

- `application/config/entrada.json`: 58 perfiles de acciones y 295 reglas de campos, con tipos, tamaños y obligatoriedad.
- `application/libraries/Validacion_entrada.php`: normalización y validación compartidas.
- `application/hooks/Validar_entrada.php`: aplica reglas, comprueba referencias y detiene solicitudes inválidas antes de escribir.
- `assets/js/validacion-entrada.js`: usa las mismas definiciones para ayudas, formato, errores y bloqueo del envío.

Al agregar un campo persistente, declara su regla y obligatoriedad en el perfil de la acción; conserva los tamaños del esquema y añade una prueba del caso válido y del error relevante. Las condiciones de creación/edición, credenciales y cuenta propia siguen en Usuarios/Cuenta. Estadísticas conserva su validación propia de períodos. Este cambio no altera el esquema de la base ni sustituye las tareas pendientes de autorización y escape del código heredado.

## Verificación

Comando: `./scripts/dev.sh test`.

Se verificaron 514 comprobaciones: 64 base, 19 de estadísticas, 217 de roles, 66 de cuentas, **72 de reglas de entrada** y **76 de integración HTTP de entradas**. También se verifican el CRUD transaccional y la sintaxis de 315 archivos PHP. La sintaxis del nuevo JavaScript se revisó con Node.

Las pruebas nuevas cubren nombres válidos/incorrectos, tildes y Unicode, apóstrofes, espacios y formato, límites de longitud, entradas manipuladas, contactos, fechas y horas imposibles, decimales con coma, números inválidos, presión, listas cerradas, referencias y códigos CIE-10 inexistentes o desalineados. Comprueban que los rechazos no escriben cambios y que las entradas válidas se persisten correctamente, incluyendo notas con dosis y puntuación, prótesis, asegurados y beneficiarios con apóstrofes. Los registros ficticios se eliminan al terminar.

Resultados locales: `.local/pruebas-validacion-reglas.json`, `.local/pruebas-validacion-http.json` y `.local/pruebas-ci-completo.log`. Se revisaron visualmente los mensajes, la conversión a Juan Manuel, los valores iniciales y el ajuste a 390 px sin desbordamiento horizontal ni errores de consola.
