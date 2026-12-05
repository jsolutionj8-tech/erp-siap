 <script>
$(document).ready(function() {
    $("#periodeAwal").mask("99/99/9999",{placeholder:"dd/mm/yyyy"});
    $("#periodeAkhir").mask("99/99/9999",{placeholder:"dd/mm/yyyy"});
    $( "#input-site-id" ).click(function() {
      showAllrow("tbl-sel-id");
      $('#global-modal').modal('show'); 
    });

    

    $('#tbl-sel-id tr').click(function (event) {
         $("#input-bahk-id").val("");
        var id = $(this).attr('id');
        var name = $(this).attr('attrname');

        if (typeof id !== "undefined") {
            $('#input-site-id').val($.trim(id));
            $('#input-site-name').val($.trim(name));
            $('#global-modal').modal('hide');
        }
        var param   = $(this).attr('id');
    });

    $('#proses').click(function (event) {
        var site = $("#input-site-id").val();
        if (site ==''){
            alert('Pilih site terlebih dahulu!...');
            return false;
        }
        $("#msg").html("Proses backup sedang berlangsung, jangan tutup browser sampai file terdownload .... ");
        $('.form-backup').trigger('submit');
    }); 
});    
</script>