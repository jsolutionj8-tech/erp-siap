$(document).ready(function() {
	 $( "#input-site-id" ).click(function() {
        $('#global-modal').modal('show'); 
    });

    

    $('#tbl-sel-id tr').click(function (event) {
        var id = $(this).attr('id');
        var name = $(this).attr('attrname');

        if (typeof id !== "undefined") {
            $('#input-site-id').val($.trim(id));
            $('#input-site-name').val($.trim(name));
            $('#global-modal').modal('hide');
        }
        var param   = $(this).attr('id');
    });

     $(document).on('click', 'input[id^="input-tgl-id"]' ,function() {
            $('#temp-tgl').val($(this).attr('id'));
            var url = $("#urlTgl").val();
            var site_id = $('#input-site-id').val();

            $.ajax({ // ajax call starts
                url: url+'/'+site_id, // JQuery loads serverside.php
                dataType: 'json', // Choosing a JSON datatype
                data: null,
                success: function(out) // Variable data contains the data we get from serverside
                { 
                    var dor     =   new Array;
                    var n = out.dataJson.length;

                    if (n != 0) {
                        $('#row-tgl-id').html('');

                        $.each(out.dataJson, function(i,row){
                            $('#row-tgl-id').append('<tr id="'+row.periode_akhir+'"   class="'+row.periode_awal+'"><td>'+row.periode_akhir+'</td></tr>');
                     	});
                        $('#tgl-modal').modal('show'); 
                    }else{
                    	alert('Tidak ada transaksi..!');
                    }
                }
            });   
       

    });
    $(document).on('click', '#tbl-tgl-id tr' ,function() {
       	var tgl = $(this).attr('id');
        var periodeAwal = $(this).attr('class');

        if (typeof tgl !== "undefined") {
            $('#input-tgl-id').val($.trim(tgl));
            $('#periodeAwal').val($.trim(periodeAwal));
          
            $('#tgl-modal').modal('hide');
        }
     });
});