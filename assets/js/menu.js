$('#bmenu').change(function() {
     
         if($(this).prop('checked')) {
                $("#menucolor").css("display", "");
                console.log('ch');
            }
            else
                {
                $("#menucolor").css("display", "none");
                    console.log('nch');
                }
})
