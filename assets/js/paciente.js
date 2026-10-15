$(document).ready(function (e) {
$('#exampleconsulta').on('show.bs.modal', function (event) {
    var button = $(event.relatedTarget)
    var id = button.data('idhistorial')
    $('#idhist').prop('value',id);
 })
})
$('#exampleModal').on('show.bs.modal', function (event) {
$('#ci').keyup(function(){
    var dato=$('#ci').prop('value');
    var parametros = {
                        "ci" : dato
                }
                $.ajax({
                        data:  parametros,
                        url:   'validaci',
                        type:  'post',
                        beforeSend: function () {
                                //$("#resultado").html("Procesando, espere por favor...");
                        },
                        success:  function (response) {
                          console.log(response);
                          console.log(dato);
                          if(response>0)
                            {
                                $('#crear').attr('disabled','disabled');
                                $('#cierror').html('Existe Ci');
                            }
                          else  
                            {
                                $('#crear').removeAttr('disabled');
                                $('#cierror').html('');
                            }
        }})
})});

