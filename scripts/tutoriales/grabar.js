// Guiones de los videos tutoriales de POLI Salud, uno por rol.
// Requiere el entorno de demostración activo (entorno-demo.py). Todos los pacientes y el equipo son ficticios.
// Uso: node grabar.js [recepcion enfermera medico odontologo psicologo administrador]
// Se graban en este orden porque cada video usa a los pacientes que registra el anterior.
const { grabar } = require('./lib');

const ASEGURADO = { ci: '4012345', nombre: 'JUAN CARLOS', paterno: 'PEREZ', materno: 'GUTIERREZ' };
const BENEFICIARIA = { ci: '4098765', nombre: 'MARIA ELENA', paterno: 'LOPEZ', materno: 'ROCHA' };
const ESTUDIANTE = { ci: '8123456', nombre: 'LUIS ALBERTO', paterno: 'MAMANI', materno: 'CONDORI' };

// Abre el historial de un paciente con el buscador de la barra superior.
async function abrirHistorial(t, texto, quien) {
  await t.say('Para abrir un historial, escribe el nombre, el CI o el número de historial en «Buscar paciente».', 'Abrir el historial');
  await t.escribir('#buscador-global', texto, { retraso: 90 });
  await t.page.locator('#buscador-lista li').first().waitFor();
  await t.say('Comprueba el CI y el tipo de paciente en el resultado, y elígelo.', null, 2800);
  await t.clic(t.page.locator('#buscador-lista li').first(), { navega: true });
  await t.say('Se abre su historial. La tarjeta superior te recuerda de quién es, y el menú de la izquierda muestra las secciones de tu especialidad.', quien);
}

const guiones = {
  async recepcion(t) {
    await t.ir('');
    await t.tarjeta('Recepción', ['Registrar pacientes y mantener sus datos al día', 'Asegurados · Beneficiarios · Particulares y estudiantes']);
    await t.entrar('recepcion');
    await t.say('Esta es tu pantalla de inicio. Recepción registra a los pacientes y actualiza sus datos; no ve información clínica.', 'Inicio');
    await t.señalar('#app-navigation a:has-text("Asegurados")', 600);
    await t.say('En el menú tienes los tres directorios: Asegurados, Beneficiarios y Particulares y estudiantes.');

    // Asegurado
    await t.clic('#app-navigation a:has-text("Asegurados")', { navega: true });
    await t.say('Antes de registrar, busca siempre en el directorio para no duplicar a nadie. Si no aparece, pulsa «Registrar nuevo asegurado».', '1 · Registrar un asegurado');
    await t.clic('a:has-text("Registrar nuevo asegurado")', { navega: true });
    await t.say('Paso 1, datos personales. Son obligatorios: CI, nombres, un apellido, fecha de nacimiento, género y estado civil.');
    await t.escribir('#ci', ASEGURADO.ci);
    await t.elegir('#grado', 'SGTO. 1o.');
    await t.elegir('#genero', 'MASCULINO');
    await t.escribir('#nombre', ASEGURADO.nombre);
    await t.escribir('#paterno', ASEGURADO.paterno);
    await t.escribir('#materno', ASEGURADO.materno);
    await t.fecha('#fechanac', '1984-05-12');
    await t.escribir('#lugarnac', 'ORURO');
    await t.elegir('#civil', 'CASADO');
    await t.elegir('#sangre', 'O+');
    await t.say('Paso 2, contacto y domicilio.');
    await t.escribir('#celular', '71234567');
    await t.escribir('#direc', 'CALLE BOLIVAR 123');
    await t.say('Paso 3, contacto de emergencia. Es opcional, pero conviene anotarlo si lo tienes.');
    await t.escribir('#contacto', 'MARIA ELENA LOPEZ ROCHA');
    await t.escribir('#contacto_parentesco', 'ESPOSA');
    await t.escribir('#contacto_celular', '72345678');
    await t.say('Pulsa «Registrar asegurado»: se crean la persona y su historial clínico.');
    await t.clic('button:has-text("Registrar asegurado")', { navega: true });
    await t.señalar('.feedback-message', 600);
    await t.say('Listo. El mensaje confirma el número de historial asignado.');

    // Beneficiario
    await t.clic('#app-navigation a:has-text("Beneficiarios")', { navega: true });
    await t.say('Los beneficiarios son los familiares de un asegurado. Pulsa «Registrar nuevo beneficiario».', '2 · Registrar un beneficiario');
    await t.clic('a:has-text("Registrar nuevo beneficiario")', { navega: true });
    await t.say('Primero busca al titular por su CI o su nombre. Si aún no está registrado, créalo antes como asegurado.');
    await t.escribir('#q', ASEGURADO.ci);
    await t.clic('button:has-text("Buscar titular")', { navega: true });
    await t.say('Confirma que el titular es el correcto y márcalo.');
    await t.clic('input[name=titular]');
    await t.say('Completa los datos del familiar y su parentesco. En menores sin documento el CI puede quedar vacío.');
    await t.elegir('#parentesco', 'CÓNYUGE');
    await t.escribir('#ci', BENEFICIARIA.ci);
    await t.elegir('#genero', 'FEMENINO');
    await t.escribir('#nombre', BENEFICIARIA.nombre);
    await t.escribir('#paterno', BENEFICIARIA.paterno);
    await t.escribir('#materno', BENEFICIARIA.materno);
    await t.fecha('#fechanac', '1987-09-20');
    await t.escribir('#telefono', '72345678');
    await t.clic('button:has-text("Registrar beneficiario")', { navega: true });
    await t.say('El beneficiario queda registrado con su propio historial.');

    // Particular o estudiante
    await t.clic('#app-navigation a:has-text("Particulares y estudiantes")', { navega: true });
    await t.say('Para particulares y estudiantes de la ESBAPOL, pulsa «Registrar paciente».', '3 · Particulares y estudiantes');
    await t.clic('button:has-text("Registrar paciente")');
    await t.pausa(800);
    const m = '#exampleModal ';
    await t.escribir(m + '#ci', ESTUDIANTE.ci);
    await t.elegir(m + '#tipo', 'ESTUDIANTE');
    await t.elegir(m + '#lugar', 'ESBAPOL CARACOLLO');
    await t.escribir(m + '#paterno', ESTUDIANTE.paterno);
    await t.escribir(m + '#materno', ESTUDIANTE.materno);
    await t.escribir(m + '#nombre', ESTUDIANTE.nombre);
    await t.fecha(m + '#fechanac', '2003-02-10');
    await t.elegir(m + '#genero', 'MASCULINO');
    await t.elegir(m + '#civil', 'SOLTERO');
    await t.escribir(m + '#celular', '76543210');
    await t.say('El sistema avisa si el CI ya existe. Al guardar se crea su historial.');
    await t.clic(m + 'button:has-text("Crear historial clínico")', { navega: true });

    // Buscar y corregir
    await abrirHistorial(t, 'PEREZ', '4 · Buscar y corregir datos');
    await t.say('Si un dato está mal escrito, pulsa «Editar datos». La corrección queda registrada en la bitácora.');
    await t.clic('a:has-text("Editar datos")', { navega: true });
    await t.escribir('#profesion', 'POLICIA');
    await t.desplazar(900);
    await t.clic('button[type=submit]:visible >> nth=-1', { navega: true });
    await t.say('Desde «Responsable» y «Familiares» también mantienes al día los contactos del paciente.');
    await t.clic('#app-navigation a:has-text("Familiares")', { navega: true });
    await t.pausa(1200);
    await t.salir();
  },

  async enfermera(t) {
    await t.ir('');
    await t.tarjeta('Enfermería', ['Registrar los signos vitales antes de la consulta', 'El paciente pasa a «Atenciones de hoy» para el profesional']);
    await t.entrar('enfermera');
    await t.say('Desde el inicio llegas a los directorios de pacientes. Empecemos con un asegurado.', 'Inicio');
    await t.clic('#app-navigation a:has-text("Asegurados")', { navega: true });
    await t.say('Busca al paciente en el directorio por su nombre, CI o número de historial.', '1 · Registrar signos vitales');
    await t.escribir('#example2_filter input, .dataTables_filter input >> nth=-1', ASEGURADO.paterno, { retraso: 90 });
    await t.say('En su fila, pulsa «Nueva consulta».');
    await t.clic(t.page.locator('tr', { hasText: ASEGURADO.ci }).locator('a:has-text("Nueva consulta")'));
    await t.pausa(800);
    await t.say('Anota talla, peso, temperatura, frecuencia cardíaca, presión arterial y frecuencia respiratoria.');
    for (const [k, v] of [['talla', '172'], ['peso', '78'], ['tempt', '36.8'], ['fc', '76'], ['pa', '120/80'], ['fr', '18']]) await t.escribir('#exampleconsulta #' + k, v);
    await t.say('Pulsa «Crear Consulta».');
    await t.clic('#exampleconsulta button[type=submit]', { navega: true });
    await t.say('El paciente pasa a «Atenciones de hoy»: el médico lo verá listo para atender.');
    await t.clic('button:has-text("Atenciones de hoy")');
    await t.pausa(1500);

    await t.clic('#app-navigation a:has-text("Beneficiarios")', { navega: true });
    await t.say('Con los beneficiarios es igual: búscalo, pulsa «Nueva consulta» y registra sus signos.', '2 · Otro paciente');
    await t.escribir('.dataTables_filter input >> nth=-1', BENEFICIARIA.paterno, { retraso: 90 });
    await t.clic(t.page.locator('tr', { hasText: BENEFICIARIA.nombre.split(' ')[0] }).locator('a:has-text("Nueva consulta")').first());
    await t.pausa(800);
    for (const [k, v] of [['talla', '160'], ['peso', '61'], ['tempt', '36.5'], ['fc', '72'], ['pa', '110/70'], ['fr', '16']]) await t.escribir('#exampleconsulta #' + k, v, { retraso: 30 });
    await t.clic('#exampleconsulta button[type=submit]', { navega: true });

    await abrirHistorial(t, 'PEREZ', '3 · Imprimir el historial');
    await t.say('Si te piden el historial impreso, entra a «Imprimir historial».');
    await t.clic('#app-navigation a:has-text("Imprimir historial")', { navega: true });
    await t.say('Marca las secciones que necesitas y descarga el PDF.');
    await t.desplazar(400);
    await t.pausa(1500);
    await t.salir();
  },

  async medico(t) {
    await t.ir('');
    await t.tarjeta('Medicina general', ['Atender una consulta, registrar antecedentes y examen físico', 'Imprimir el seguimiento y los informes']);
    await t.entrar('medico');
    await t.say('Los pacientes con signos vitales de hoy aparecen en «Atenciones de hoy» de cada directorio.', 'Inicio');
    await abrirHistorial(t, 'PEREZ', 'Historial abierto');
    await t.clic('#app-navigation a:has-text("Antecedentes")', { navega: true });
    await t.say('En «Antecedentes» registras los antecedentes del paciente. Completa los campos y pulsa «Guardar cambios».', '1 · Antecedentes y examen físico');
    await t.desplazar(500);
    await t.menu('Medicina general', 'Examen físico');
    await t.say('«Examen físico» funciona igual: completa y guarda. Los cambios quedan a tu nombre.');
    await t.menu('Medicina general', 'Consultas');
    await t.say('En «Consultas», la sección «Atenciones recientes sin consulta» muestra los signos que registró enfermería.', '2 · Registrar la consulta');
    await t.clic('button:has-text("Registrar Consulta")');
    await t.pausa(900);
    await t.say('Los signos vitales ya vienen cargados. Completa motivo, diagnóstico, código CIE-10, tratamiento y resumen.');
    const m = '.modal.show ';
    await t.escribir(m + '#subjet', 'Dolor de garganta y fiebre desde hace dos días.');
    await t.escribir(m + '#objet', 'Faringe congestiva, sin placas.');
    await t.elegir(m + '#cie10', { label: 'Faringitis aguda' });
    await t.escribir(m + '#trata', 'Paracetamol 500 mg cada 8 horas por 3 días. Abundantes líquidos.');
    await t.escribir(m + '#resumen', 'Faringitis aguda');
    await t.clic(m + 'button[type=submit]', { navega: true });
    await t.say('La consulta queda en «Consultas realizadas». Desde su fila puedes «Editar consulta» o «Editar signos» si hace falta corregir.', '3 · Corregir e imprimir');
    await t.desplazar(500);
    await t.say('Para imprimir el seguimiento, elige la fecha inicial y pulsa «Imprimir».');
    await t.señalar('#fecini', 900);
    await t.menu('Informes', 'Medicina general');
    await t.say('En «Informes de atención» tienes el parte diario y el informe mensual de tu especialidad.', 'Informes');
    await t.pausa(1500);
    await t.salir();
  },

  async odontologo(t) {
    await t.ir('');
    await t.tarjeta('Odontología', ['Examen bucal, odontograma y consulta odontológica']);
    await t.entrar('odontologo');
    await abrirHistorial(t, 'LOPEZ', 'Historial abierto');
    await t.menu('Odontología', 'Examen bucal');
    await t.say('En «Examen bucal» registra higiene, prótesis y los signos dentales más importantes.', '1 · Examen bucal');
    await t.elegir('#higiene', 'REGULAR');
    await t.elegir('#protesis', 'NO');
    await t.escribir('#dentario', 'Caries en pieza 16');
    await t.escribir('#mucosa', 'Normal');
    await t.escribir('#lengua', 'Normal');
    await t.say('Pulsa «Guardar cambios».');
    await t.clic('button:has-text("Guardar cambios")', { navega: true });

    await t.menu('Odontología', 'Odontograma');
    await t.say('En el «Odontograma» toca una pieza dental para editarla.', '2 · Odontograma');
    await t.clic('[aria-label="Pieza 16, editar estado"]');
    await t.pausa(900);
    await t.say('Elige el estado de la pieza y colorea sus caras: un toque marca rojo (requiere tratamiento) y otro, azul (realizado).');
    await t.clic('.modal.show #centro1');
    await t.clic('.modal.show #arriba1');
    await t.pausa(600);
    await t.say('Pulsa «Modificar» para guardar.');
    await t.clic('.modal.show button[type=submit]', { navega: true });
    await t.señalar('[aria-label="Pieza 16, editar estado"]', 400);
    await t.say('La pieza 16 muestra el cambio en rojo.');
    await t.say('Con «Descargar odontograma en PDF» lo imprimes.');
    await t.señalar('button:has-text("Descargar odontograma en PDF")', 1200);

    await t.menu('Odontología', 'Consultas');
    await t.say('En «Consultas», pulsa «Registrar Consulta» en la fila de los signos vitales de hoy.', '3 · Consulta odontológica');
    await t.clic('button:has-text("Registrar Consulta")');
    await t.pausa(900);
    const m = '.modal.show ';
    await t.say('Elige la pieza dental y el diagnóstico, y completa el tratamiento y el resumen.');
    await t.elegir(m + '#idodonto', { index: 3 });
    await t.elegir(m + '#cie10', { label: 'Caries dental' });
    await t.escribir(m + '#diag', 'Caries oclusal.');
    await t.escribir(m + '#trata', 'Restauración con resina.');
    await t.escribir(m + '#resumen', 'Caries dental');
    await t.clic(m + 'button[type=submit]', { navega: true });
    await t.señalar('#main-content tr:has-text("Caries oclusal")', 400);
    await t.say('La consulta aparece en «Consultas realizadas». Desde su fila puedes corregirla o editar los signos.');
    await t.say('El seguimiento se imprime desde Consultas; el historial con odontograma, desde «Imprimir historial»; y el parte diario, desde «Informes de atención».', 'Imprimir');
    await t.salir();
  },

  async psicologo(t) {
    await t.ir('');
    await t.tarjeta('Psicología', ['Hoja de evaluación psicológica, consultas y parte mensual']);
    await t.entrar('psicologo');
    await abrirHistorial(t, 'MAMANI', 'Historial abierto');
    await t.menu('Psicología', 'Evaluación psicológica');
    await t.say('En «Evaluación psicológica» pulsa «Nueva hoja de psicología».', '1 · Hoja de evaluación');
    await t.clic('button:has-text("Nueva hoja de psicología")');
    await t.pausa(900);
    const m = '.modal.show ';
    await t.say('Completa la hoja. El resumen clínico es obligatorio.');
    await t.escribir(m + '#resumen', 'Evaluación de ingreso');
    await t.escribir(m + '#valorado', 'Atención, memoria y estado de ánimo.');
    await t.escribir(m + '#ansie', 'Leve');
    await t.escribir(m + '#hsocial', 'Adecuada');
    await t.escribir(m + '#prelim', 'Sin alteraciones significativas.');
    await t.escribir(m + '#recomen', 'Seguimiento en un mes.');
    await t.clic(m + 'button[type=submit]', { navega: true });
    await t.señalar('#main-content tr:has-text("Evaluación de ingreso")', 400);
    await t.say('La hoja aparece en la lista. Con «Imprimir» obtienes el PDF para firmar y sellar.');

    await t.menu('Psicología', 'Consultas');
    await t.say('En «Consultas» pulsa «Nueva Consulta».', '2 · Registrar una consulta');
    await t.clic('button:has-text("Nueva Consulta")');
    await t.pausa(900);
    await t.say('Anota fecha, hora, diagnóstico, nivel de intervención y actividad.');
    const hoy = await t.page.evaluate(() => new Date().toLocaleDateString('en-CA'));
    await t.fecha(m + '#fecha', hoy);
    await t.fecha(m + '#hora', '10:30');
    await t.elegir(m + '#cie10', { label: 'Otros trastornos de ansiedad' });
    await t.elegir(m + '#nivel', 'INDIVIDUAL');
    await t.elegir(m + '#actividad', 'EVALUACION');
    await t.escribir(m + '#obser', 'Primera sesión.');
    await t.clic(m + 'button[type=submit]', { navega: true });
    await t.señalar('#main-content tbody tr >> nth=0', 400);
    await t.say('La consulta queda registrada en la lista, con su diagnóstico y su actividad.');
    await t.menu('Informes', 'Psicología');
    await t.say('En «Informes de atención» → Psicología eliges el mes e imprimes el parte mensual.', '3 · Parte mensual');
    await t.pausa(1500);
    await t.salir();
  },

  async administrador(t) {
    await t.ir('');
    await t.tarjeta('Administración', ['Cuentas del equipo, estadísticas, bitácora y respaldos']);
    await t.entrar('admin');
    await t.say('El administrador ve todas las especialidades y, además, las herramientas de gestión del menú.', 'Inicio');
    await t.clic('#app-navigation a:has-text("Estadísticas")', { navega: true });
    await t.say('«Estadísticas» resume la actividad del período: consultas por especialidad, tipo de paciente, edades y diagnósticos.', '1 · Estadísticas');
    await t.desplazar(600);
    await t.say('Puedes cambiar el período, descargar los datos en CSV o imprimir el resumen.');
    await t.desplazar(-600);

    await t.clic('#app-navigation a:has-text("Usuarios")', { navega: true });
    await t.say('En «Usuarios» está todo el equipo con acceso. Cada persona usa su propia cuenta.', '2 · Crear una cuenta');
    await t.clic('a:has-text("Nuevo usuario")', { navega: true });
    await t.say('Busca primero al funcionario por su CI. Si no existe, completa sus datos.');
    await t.escribir('#buscar-ci', '5123456');
    await t.clic('button:has-text("Buscar funcionario")');
    await t.pausa(1200);
    await t.escribir('#ci', '5123456');
    await t.escribir('#nombre', 'PEDRO');
    await t.escribir('#apellido_paterno', 'CASTRO');
    await t.escribir('#apellido_materno', 'RIOS');
    await t.escribir('#grado', 'LIC.');
    await t.escribir('#email', 'pedro.castro@pconsultorio.test');
    await t.elegir('#rol', 'Enfermera');
    await t.escribir('#unidad', 'POLICONSULTORIO CENTRAL');
    await t.say('Define una contraseña inicial de al menos 12 caracteres y compártela en privado. La persona puede cambiarla desde «Mi contraseña».');
    const clave = 'Inicial-' + Math.random().toString(36).slice(2, 10) + '-Demo';
    await t.señalar('#password', 300); await t.page.fill('#password', clave);
    await t.señalar('#password_confirm', 300); await t.page.fill('#password_confirm', clave);
    await t.clic('button:has-text("Crear usuario")', { navega: true });
    await t.say('Con «Gestionar» cambias rol o unidad, restableces la contraseña o desactivas la cuenta. Si alguien se bloquea por intentos fallidos, aparece «Desbloquear».', '3 · Gestionar cuentas');
    await t.señalar('a:has-text("Gestionar") >> nth=0', 1200);

    await t.clic('#app-navigation a:has-text("Bitácora")', { navega: true });
    await t.say('La «Bitácora» muestra quién cambió cada dato y cuándo. Puedes filtrar por fechas, acción o apartado.', '4 · Bitácora');
    await t.desplazar(500);
    await t.desplazar(-500);
    await t.clic('a:has-text("Accesos al sistema")', { navega: true });
    await t.say('«Accesos al sistema» registra los ingresos, los intentos fallidos y los bloqueos.');

    await t.clic('#app-navigation a:has-text("Respaldos")', { navega: true });
    await t.say('En «Respaldos» ves la última copia automática y su verificación. Al terminar la jornada, pulsa «Descargar última copia» y guárdala en el USB.', '5 · Respaldos');
    await t.señalar('button:has-text("Descargar última copia")', 1200);

    await t.clic('#app-navigation a:has-text("Historiales anulados")', { navega: true });
    await t.say('Si se abrió un historial por error y no tiene atenciones, puedes anularlo desde «Datos del paciente». Aquí quedan los anulados y se pueden restaurar.', '6 · Historiales anulados');
    await t.clic('#app-navigation a:has-text("Ayuda")', { navega: true });
    await t.say('En «Ayuda» están los pasos de cada rol y una guía en PDF para imprimir.', 'Ayuda');
    await t.salir();
  },
};

const archivos = { recepcion: '1-recepcion.webm', enfermera: '2-enfermeria.webm', medico: '3-medicina-general.webm',
  odontologo: '4-odontologia.webm', psicologo: '5-psicologia.webm', administrador: '6-administracion.webm' };

(async () => {
  const pedidos = process.argv.slice(2).length ? process.argv.slice(2) : Object.keys(guiones);
  for (const nombre of pedidos) {
    if (!guiones[nombre]) { console.error('Guion desconocido:', nombre); process.exitCode = 1; continue; }
    console.log('Grabando', nombre, '…');
    await grabar(nombre, archivos[nombre], guiones[nombre]);
    if (process.exitCode) break;
  }
})();
