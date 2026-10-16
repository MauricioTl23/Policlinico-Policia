$('#exampleModal2').on('show.bs.modal', function (event) {
    var button = $(event.relatedTarget) // Button that triggered the modal
    var idpsi = button.data('idpsi') // Extract info from data-* attributes
    var parametros = {
                      "idpsi" : idpsi
              };
              $.ajax({
                      data:  parametros,
                      url:   'ConsultaP/dato_psi',
                      type:  'post',
                      beforeSend: function () {
                              //$("#resultado").html("Procesando, espere por favor...");
                      },
                      success:  function (response) {

                        var datos=(typeof response === 'string' ? JSON.parse(response) : response);
                        $('#idpsi').prop('value',datos.id_cons_psi);
                        $('#cie102').prop('value',datos.fk_id_cie10);
                        $('#cod2').prop('value',datos.codigo);
                        $('#nivel2').prop('value',datos.nivel_int);
                        $('#fecha2').prop('value',datos.fecha);
                        $('#actividad2').prop('value',datos.actividad);
                        $('#obser2').prop('value',datos.observacion);

      }
    })
})

$('#cie10').change(function(){
    var valor= $(this).prop('value');
    var parametros = {
                        "idcie" : valor
                };
                $.ajax({
                        data:  parametros,
                        url:   'ConsultaP/dato_cie',
                        type:  'post',
                        beforeSend: function () {
                                //$("#resultado").html("Procesando, espere por favor...");
                        },
                        success:  function (response) {
                          var datos=(typeof response === 'string' ? JSON.parse(response) : response);
                          $('#cod').prop('value',datos.codigo);
  
        }
      })  
})
$('#cod').change(function(){
    var valor= $(this).prop('value');
    var parametros = {
                        "codigo" : valor
                };
                $.ajax({
                        data:  parametros,
                        url:   'ConsultaP/dato_codigo',
                        type:  'post',
                        beforeSend: function () {
                                //$("#resultado").html("Procesando, espere por favor...");
                        },
                        success:  function (response) {
                          var datos=(typeof response === 'string' ? JSON.parse(response) : response);

                          $('#cie10').prop('value',datos.id_cie10);
  
        }
      })  
})
$('#cie102').change(function(){
    var valor= $(this).prop('value');
    var parametros = {
                        "idcie" : valor
                };
                $.ajax({
                        data:  parametros,
                        url:   'ConsultaP/dato_cie',
                        type:  'post',
                        beforeSend: function () {
                                //$("#resultado").html("Procesando, espere por favor...");
                        },
                        success:  function (response) {
                          var datos=(typeof response === 'string' ? JSON.parse(response) : response);
                          $('#cod2').prop('value',datos.codigo);
  
        }
      })  
})
$('#cod2').change(function(){
    var valor= $(this).prop('value');
    var parametros = {
                        "codigo" : valor
                };
                $.ajax({
                        data:  parametros,
                        url:   'ConsultaP/dato_codigo',
                        type:  'post',
                        beforeSend: function () {
                                //$("#resultado").html("Procesando, espere por favor...");
                        },
                        success:  function (response) {
                          var datos=(typeof response === 'string' ? JSON.parse(response) : response);

                          $('#cie102').prop('value',datos.id_cie10);
  
        }
      })  
})
