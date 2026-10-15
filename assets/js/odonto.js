
$('#exampleModal').on('show.bs.modal', function (event) {
    var button = $(event.relatedTarget) // Button that triggered the modal
    var idodonto = button.data('idodonto') // Extract info from data-* attributes
    var baseurl = $('#base').prop('value');  
    var parametros = {
                      "idodonto" : idodonto
              };
              $.ajax({
                      data:  parametros,
                      url:   'Odontograma/dato',
                      type:  'post',
                      beforeSend: function () {
                              //$("#resultado").html("Procesando, espere por favor...");
                      },
                      success:  function (response) {
                        console.log(response);
                        var datos=JSON.parse(response);
                        $('#idodont').prop('value',datos.id_odonto)
                        $('#numdiente').html(datos.diente);
                        $('#detalle').html(datos.detalle);
                        $('#estado').prop('value',datos.estado);
                        $('#centro').prop('value',datos.superior);
                        $('#arriba').prop('value',datos.arriba);
                        $('#abajo').prop('value',datos.abajo);
                        $('#izquierda').prop('value',datos.izquierda);
                        $('#derecha').prop('value',datos.derecha);
                        $('#arriba2').css({'border-top': '15px solid '+datos.arriba0});
                        $('#abajo2').css({'border-bottom':'13px solid '+datos.abajo0});
                        $('#derecha2').css({'border-right': '13px solid '+datos.derecha0});
                        $('#izquierda2').css({'border-left': '15px solid '+datos.izquierda0});
                        $('#centro2').css({'background-color': datos.superior0});
                        if(datos.estado=='NORMAL')
                        $('#diente').css({'background-image':'url()'});
                        else
                        $('#diente').css({'background-image':'url("'+baseurl+'assets/img/'+datos.estado0+'")'});

      }
    })
})

$('#estado').change(function(){
    var baseurl = $('#base').prop('value');  
    //console.log(est);
    if(est=='NORMAL')
        {$('#diente').css({'background-image':'url()'});}
    else
    {var est=$(this).prop('value')+'.jpg';
    $('#diente').css({'background-image':'url("'+baseurl+'assets/img/'+est+'")'});}
});

$('#arriba1').click(function(){
    var esta=$('#arriba').prop('value');
    var esta2='';
    var color='';
    if(esta=='NORMAL')
        {color='red';
        $('#arriba2').css({'border-top': '15px solid red'});
        esta2='REQUIERE';}
    else
    {if(esta=='REQUIERE')
        {color='blue';
        $('#arriba2').css({'border-top': '15px solid blue'});
        esta2='REALIZADO';}
    else
    {if(esta=='REALIZADO')
        {
            color='white';
        $('#arriba2').css({'border-top': '15px solid white'});
        esta2='NORMAL';
        }
        else
        {
            color='white';
        $('#arriba2').css({'border-top': '15px solid white'});
        esta2='NORMAL';
        }
    }
    }
    $('#arriba').prop('value',esta2);    
});

$('#abajo1').click(function(){
    var esta=$('#abajo').prop('value');
    var esta2='';
    var color='';
    if(esta=='NORMAL')
        {color='red';
        $('#abajo2').css({'border-bottom':'13px solid red'});
        esta2='REQUIERE';}
    else
    {if(esta=='REQUIERE')
        {color='blue';
        $('#abajo2').css({'border-bottom':'13px solid blue'});
        esta2='REALIZADO';}
    else
    {if(esta=='REALIZADO')
        {
            color='white';
            $('#abajo2').css({'border-bottom':'13px solid white'});
        esta2='NORMAL';
        }
        else
        {
            color='white';
            $('#abajo2').css({'border-bottom':'13px solid white'});
        esta2='NORMAL';
        }
    }
    }
    $('#abajo').prop('value',esta2);    
});


$('#derecha1').click(function(){
    var esta=$('#derecha').prop('value');
    var esta2='';
    var color='';
    if(esta=='NORMAL')
        {color='red';
        $('#derecha2').css({'border-right': '13px solid red'});
        esta2='REQUIERE';}
    else
    {if(esta=='REQUIERE')
        {color='blue';
        $('#derecha2').css({'border-right':'13px solid blue'});
        esta2='REALIZADO';}
    else
    {if(esta=='REALIZADO')
        {
            color='white';
            $('#derecha2').css({'border-right':'13px solid white'});
        esta2='NORMAL';
        }
        else
        {
            color='white';
            $('#derecha2').css({'border-right':'13px solid white'});
        esta2='NORMAL';
        }
    }
    }
    $('#derecha').prop('value',esta2);    
});

$('#izquierda1').click(function(){
    var esta=$('#izquierda').prop('value');
    var esta2='';
    var color='';
    if(esta=='NORMAL')
        {color='red';
        $('#izquierda2').css({'border-left': '15px solid red'});
        esta2='REQUIERE';}
    else
    {if(esta=='REQUIERE')
        {color='blue';
        $('#izquierda2').css({'border-left':'15px solid blue'});
        esta2='REALIZADO';}
    else
    {if(esta=='REALIZADO')
        {
            color='white';
            $('#izquierda2').css({'border-left':'15px solid white'});
        esta2='NORMAL';
        }
        else
        {
            color='white';
            $('#izquierda2').css({'border-left':'15px solid white'});
        esta2='NORMAL';
        }
    }
    }
    $('#izquierda').prop('value',esta2);    
});



$('#centro1').click(function(){
    var esta=$('#centro').prop('value');
    var esta2='';
    var color='';
    if(esta=='NORMAL')
        {color='red';
        $('#centro2').css({'background-color': 'red'});
        esta2='REQUIERE';}
    else
    {if(esta=='REQUIERE')
        {color='blue';
        $('#centro2').css({'background-color':'blue'});
        esta2='REALIZADO';}
    else
    {if(esta=='REALIZADO')
        {
            color='white';
            $('#centro2').css({'background-color':'white'});
        esta2='NORMAL';
        }
        else
        {
            color='white';
            $('#centro2').css({'background-color':'white'});
        esta2='NORMAL';
        }
    }
    }
    $('#centro').prop('value',esta2);    
});
$('#impodonto').click(function(){
    $.ajax({
        url: 'Odontograma/imprimirodonto',
        beforeSend: function () {
            console.log('imp');
        },
        success: function (resp) {
            console.log('res');
            var myWindow = window.open("", "myWindow", "width=500,height=500");
            myWindow.document.write(resp);
            myWindow.document.close();
            myWindow.focus();
            myWindow.print();
            myWindow.close();}
        })
});