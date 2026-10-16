$('#exampleModal').on('show.bs.modal', function (event) {

    var button = $(event.relatedTarget) // Button that triggered the modal
    var idsigno = button.data('idsigno') // Extract info from data-* attributes
    var parametros = {
                      "idsigno" : idsigno
              };
              $.ajax({
                      data:  parametros,
                      url:   'ConsultaO/dato_signo',
                      type:  'post',
                      beforeSend: function () {
                              //$("#resultado").html("Procesando, espere por favor...");
                      },
                      success:  function (response) {

                        var datos=(typeof response === 'string' ? JSON.parse(response) : response);
                        var p=datos.peso;
                        var t=datos.talla/100;
                        var imc=p/(t*t);
                        $('#idsigno').prop('value',datos.id_signo);
                        $('#talla').prop('value',datos.talla);
                        $('#peso').prop('value',datos.peso);
                        $('#temp').prop('value',datos.temperatura);
                        $('#fc').prop('value',datos.fc);
                        $('#pa').prop('value',datos.pa);
                        $('#fr').prop('value',datos.fr);
                        $('#imc').prop('value',imc.toFixed(2));

      }
    })
    $('#cie10').change(function(){
        var valor= $(this).prop('value');
        var parametros = {
                            "idcie" : valor
                    };
                    $.ajax({
                            data:  parametros,
                            url:   'ConsultaO/dato_cie',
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
                            url:   'ConsultaO/dato_codigo',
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
})
$(document).ready(function (e) {
    $('#exampleconsulta').on('show.bs.modal', function (event) {
        var button = $(event.relatedTarget)
        var id = button.data('idhistorial')
        $('#idhist').prop('value',id);
     })
    })
$('#examplesigno3').on('show.bs.modal', function (event) {
    var button = $(event.relatedTarget) // Button that triggered the modal
    var idsigno = button.data('idsigno') // Extract info from data-* attributes
    var parametros = {
                      "idsigno" : idsigno
              };
              $.ajax({
                      data:  parametros,
                      url:   'ConsultaO/dato_signo',
                      type:  'post',
                      beforeSend: function () {
                              //$("#resultado").html("Procesando, espere por favor...");
                      },
                      success:  function (response) {

                        var datos=(typeof response === 'string' ? JSON.parse(response) : response);
                 
                        $('#idsigno3').prop('value',datos.id_signo);
                        $('#talla3').prop('value',datos.talla);
                        $('#peso3').prop('value',datos.peso);
                        $('#temp3').prop('value',datos.temperatura);
                        $('#fc3').prop('value',datos.fc);
                        $('#pa3').prop('value',datos.pa);
                        $('#fr3').prop('value',datos.fr);

      }
    })
})


$('#exampleModal2').on('show.bs.modal', function (event) {
    var button = $(event.relatedTarget) // Button that triggered the modal
    var idodn = button.data('idodn') // Extract info from data-* attributes
    var parametros = {
                      "idodn" : idodn
              };
              $.ajax({
                      data:  parametros,
                      url:   'ConsultaO/dato_odn',
                      type:  'post',
                      beforeSend: function () {
                              //$("#resultado").html("Procesando, espere por favor...");
                      },
                      success:  function (response) {

                        var datos=(typeof response === 'string' ? JSON.parse(response) : response);
                        var p=datos.peso;
                        var t=datos.talla/100;
                        var imc=p/(t*t);
                        $('#idsigno2').prop('value',datos.id_signo);
                        $('#idmed2').prop('value',datos.id_con_m);
                        $('#talla2').prop('value',datos.talla);
                        $('#peso2').prop('value',datos.peso);
                        $('#temp2').prop('value',datos.temperatura);
                        $('#fc2').prop('value',datos.fc);
                        $('#pa2').prop('value',datos.pa);
                        $('#fr2').prop('value',datos.fr);
                        $('#imc2').prop('value',imc.toFixed(2));
                        $('#idodonto2').prop('value',datos.id_odonto);
                        $('#diag2').prop('value',datos.diagnostico);
                        $('#trata2').prop('value',datos.tratamiento);
                        $('#resumen2').prop('value',datos.resumen_t);
                        $('#cie102').prop('value',datos.fk_id_cie10);
                        $('#cod2').prop('value',datos.codigo);
                        $('#idodn2').prop('value',datos.id_consulta_o);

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
                        url:   'ConsultaO/dato_cie',
                        type:  'post',
                        beforeSend: function () {
                                //$("#resultado").html("Procesando, espere por favor...");
                        },
                        success:  function (response) {
                          var datos=(typeof response === 'string' ? JSON.parse(response) : response);
                          $('#cod2').prop('value',datos.codigo);
                          $('#idc').prop('value',datos.id_cie10);
  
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
                        url:   'ConsultaO/dato_codigo',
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
