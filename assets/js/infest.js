$('#generar').click(function(){
    var fecha=$('#fec').prop('value');
    var lugar=$('#esbapol').prop('value');
    if(fecha=='')
        fecha=date();
        var parametros = {
            "fec" : fecha,
            "esbapol" : lugar
        };
        console.log(parametros);
        $.ajax({
            data:  parametros,
            url:   'datos_est',
            type:  'post',
            beforeSend: function () {
                //$("#resultado").html("Procesando, espere por favor...");
            },
            success:  function (response) {
                console.log(response);
                var datos=JSON.parse(response);
                var cadena='';
                var sexo='';
                var i=1;
                datos.forEach(row => {
                    cadena+='<tr>';
                    cadena+='<td>'+i+'</td>';
                    i++;
                    cadena+='<td>'+row.fecha+'</td>';
                    cadena+='<td>'+row.apellido_paterno+'</td>';
                    cadena+='<td>'+row.apellido_materno+'</td>';
                    cadena+='<td>'+row.nombre+'</td>';
                    cadena+='<td>'+row.edad+'</td>';
                    if(row.genero=='MASCULINO')
                        sexo='M';
                    else if(row.genero=='FEMENINO')
                        seco='F';   
                    else sexo='';

                    cadena+='<td>'+sexo+'</td>';
                    if(moment(row.fecreacion).format('YYYY-MM-DD')==moment(row.fecha).format('YYYY-MM-DD'))
                    cadena+='<td>N</td>';
                    else cadena+='<td>R</td>';
                    cadena+='<td>'+row.objetivo+'</td>';
                    cadena+='<td>'+row.codigo+'</td>';
                    cadena+='<td>'+row.resumen+'</td>';
                    cadena+='<td>'+row.medico+'</td>';
                    cadena+='</tr>';
                });
                
                $('#cuerpo').html(cadena);
                
            }
        });    
});