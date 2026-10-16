$('#exampleModal2').on('show.bs.modal', function (event) {
    var button = $(event.relatedTarget) // Button that triggered the modal
    var idhpsi = button.data('idhpsi') // Extract info from data-* attributes
    var parametros = {
                      "idhpsi" : idhpsi
              };
              $.ajax({
                      data:  parametros,
                      url:   'Hpsicologia/dato_hpsi',
                      type:  'post',
                      beforeSend: function () {
                              //$("#resultado").html("Procesando, espere por favor...");
                      },
                      success:  function (response) {
                        var datos=(typeof response === 'string' ? JSON.parse(response) : response);
                        $('#idhpsi').prop('value',datos.id_psicologia);
                        $('#resumen2').prop('value',datos.resumen);
                        $('#valorado2').prop('value',datos.valorado);
                        $('#iq2').prop('value',datos.iq);
                        $('#depre2').prop('value',datos.depresion);
                        $('#ansie2').prop('value',datos.ansiedad);
                        $('#person2').prop('value',datos.personalidad);
                        $('#hsocial2').prop('value',datos.habilidad_soc);
                        $('#conducta2').prop('value',datos.conducta);
                        $('#prelim2').prop('value',datos.preliminar);
                        $('#recomen2').prop('value',datos.recomendacion);

      }
    })
})