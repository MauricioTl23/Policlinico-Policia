$(document).ready(function (e) {
    $('#exampleconsulta').on('show.bs.modal', function (event) {
        var button = $(event.relatedTarget)
        var id = button.data('idhistorial')
        $('#idhist').prop('value',id);
     })
    })