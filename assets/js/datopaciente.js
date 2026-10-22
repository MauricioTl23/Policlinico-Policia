$(document).ready(function (e) {
    $.ajax({
        url:   '../../Paciente/infopaciente',
        type:  'post',
        beforeSend: function () {
            //$("#resultado").html("Procesando, espere por favor...");
        },
        success:  function (response){

            var datos=(typeof response === 'string' ? JSON.parse(response) : response)[0];
            $('#codigo').text(datos.codigo);
            $('#fecha').text(datos.fecha);
            $('#tipo').prop('value',datos.tipo);
            $('#grado').prop('value',datos.grado);
            $('#ci').prop('value',datos.ci);
			$('#nombre').prop('value',datos.nombre);
			$('#paterno').prop('value',datos.apellido_paterno);
			$('#materno').prop('value',datos.apellido_materno);
			$('#genero').prop('value',datos.genero);
			$('#civil').prop('value',datos.estado_civil);
			$('#fechanac').prop('value',String(datos.fecha_nacimiento||'').substring(0,10));
			$('#lugarnac').prop('value',datos.lugar_nacimiento);
			$('#profesion').prop('value',datos.profesion);
			$('#telefono').prop('value',datos.telefono);
            $('#celular').prop('value',datos.celular);
            $('#direc').prop('value', datos.direccion);
			$('#lugar').prop('value',datos.lugar);
            $('#sangre').prop('value',datos.grupo_sanguineo);
            $('#idpac').prop('value',datos.id_paciente);
            if(datos.tipo=='ASEGURADO' || datos.tipo=='BENEFICIARIO')
                {$(":input").attr("readonly","readonly");
                $('#tipo, #lugar, #civil, #sangre').prop('disabled', true);}
        }
    })
})
