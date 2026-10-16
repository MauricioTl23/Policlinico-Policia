    $('#exampleModal2').on('show.bs.modal', function (event) {
        var button = $(event.relatedTarget) // Button that triggered the modal
        var idfam = button.data('idfam') // Extract info from data-* attributes
        var parametros = {
                          "idfamiliar" : idfam
                  };
                  $.ajax({
                          data:  parametros,
                          url:   'Familiar/dato_fm',
                          type:  'post',
                          beforeSend: function () {
                                  //$("#resultado").html("Procesando, espere por favor...");
                          },
                          success:  function (response) {
                            var datos=(typeof response === 'string' ? JSON.parse(response) : response);
                            $('#idfam').prop('value',datos.id_familiar);
                            $('#nombre2').prop('value',datos.nombre);
                            $('#paterno2').prop('value',datos.apellido_paterno);
                            $('#materno2').prop('value',datos.apellido_materno);
                            $('#parentesco2').prop('value',datos.parentesco);
                            $('#fechanac2').prop('value',datos.fecha_nacimiento);
                            $('#civil2').prop('value',datos.estado_civil);
                            $('#ocupacion2').prop('value',datos.ocupacion);
                            $('#telefono2').prop('value',datos.telefono);
                            $('#direccion2').prop('value',datos.direccion);

          }
        })
    })