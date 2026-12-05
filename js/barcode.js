 $(document).ready(function() {
    $("#btn-barcode").click(function() {        
        $('#barcode-modal').modal('show');
    });

     $(document).on('click', 'input[id^="check-all-br"]' ,function() {
        if($(this).is(":checked")){
            $('input[id^="chk-brbox"]').prop('checked', true);
        }else{
            $('input[id^="chk-brbox"]').prop('checked', false);
        }  
    });
    
    //popup barcode   
    //modal karyawan
    $(document).on('click', 'input[id^="input-brbarcode"]' ,function() {
        showAllrow("global-sel-id");
        $(".backdrop").css("display","block");
        $(".modals").css("display","block");
        var site_id = $('#input-site-id').val();

        if (typeof site_id === "undefined" || site_id.length == 0) {
            $(".backdrop").css("display","none");
             $(".modals").css("display","none");
            alert('Site belum diisi!');
            return false;
             
        }

        $("#temp-id-barcode").val($(this).closest("tr").index());
        $.ajax({ // ajax call starts
            url: $(this).attr('url')+'/'+site_id, // JQuery loads serverside.php
            dataType: 'json', // Choosing a JSON datatype
            data: null,
            success: function(data) // Variable data contains the data we get from serverside
            { 
                var dor     =   new Array;
                var n = data.data.length;
                if (n != 0) {
                    $('#global-modal-label').text('Jenis Barang.');
                    $('#global-sel-id').html('');
                    $('#global-sel-id').append('<thead>');
                    $('#global-sel-id').append('<tr><th>Barcode</th><th>Kode Jenis</th><th>Kode Barang</th><th>Nama Barang</th></tr>');
                    $('#global-sel-id').append('<thead>');
                    $('#global-sel-id').append('<tbody>');
                    var html = "";

                    $.each(data.data, function(i,row){
                     
                        $('#global-sel-id').append('<tr><td>'+row.kode_barcode+'</td><td>'+$.trim(row.kode_jenis)+'</td><td>'+row.kode_barang+'</td><td>'+$.trim(row.nama_barang)+'</td></tr>');
                    });
                    $('#global-sel-id').append(html);
                    $('#global-sel-id').append('</tbody>');
                    $('#global-modal').modal('show');
                    modalTipe = '10';  
                }else{
                    alert('Site tidak memiliki master barang!');
                }
                $(".backdrop").css("display","none");
                $(".modals").css("display","none");
            }
        }); 
    });
    $(document).on('click', '#global-sel-id tr' ,function() {
        var row = $(this).find('td').map(function() {
           return $(this).text();
        }).get();

        var index = $("#temp-id-barcode").val();
        if (modalTipe == 10) {
            if (typeof row[3] !== "undefined") {
                $('#input-brbarcode'+index).val($.trim(row[0])).change();
                $('#input-brjenis'+index).val($.trim(row[1])).change();
                $('#input-brkode'+index).val($.trim(row[2])).change();
                $('#input-brnama'+index).val($.trim(row[3])).change();
                $('#global-modal').modal('hide');
            }
        }
    });

    // tombol tambah baris
     $( "#btn-add-row-br" ).click(function() {
  
        var urlBarcode = $("#urlBarcode").val();
        //  debugger;
        len = $('#fixed-table2 tr:last').attr('id');           

        if (typeof len == 'undefined'){
           var i= 0;
        }else{
           var i = parseInt(len) + 1;    
        }
        
          $('#tbl-input-row-br').append('<tr id="'+i+'">'
                            +'<td class="bottom">'
                                +'<input id="chk-brbox'+i+'" type="checkbox" class="br_detail"/>'
                            +'</td>'
                           
                            +'<td>'
                                +'<input id="input-brbarcode'+i+'"  name="br_barcode[]"   class="form-control br_detail" style="cursor:pointer !important;width:150px;" url="'+urlBarcode+'">' 
                            +'</td>'
                            +'<td>'
                                +'<input id="input-brjenis'+i+'" name="br_jenis[]"  class="form-control br_detail number" style="cursor:pointer !important;width:100px;">'
                            +'</td>'
                            +'<td>'
                               +'<input id="input-brkode'+i+'" name="br_kode[]"  class="form-control br_detail" style="cursor:pointer !important;width:100px;">'
                            +'</td>'
                            +'<td>'
                              +'<input id="input-brnama'+i+'" name="br_nama[]"  class="form-control br_detail" style="cursor:pointer !important;width:700px;">'
                            +'</td>'
                        +'</tr>');
         $('.dataTables_scrollBody').scrollTop(99999999);
    });

    //hapus detail
     $('#btn-remove-row-br').click(function(){
        var confirms = confirm('Apakah anda yakin akan menghapus data ini?');
        if (confirms) {           
            $('input[type="checkbox"]:checked').closest("tr").remove();                      
        }else{
            return false;
        }
    });

     //hapus detail seluruh
     $('#btn-remove-row-all-br').click(function(){
        var confirms = confirm('Apakah anda yakin akan menghapus data ini?');
        if (confirms) {           
           $('#tbl-input-row-br').html("");                  
        }else{
            return false;
        }
    });

      // simpan seluruh
    $("#btn-cetak-br").on("click", function() {
          $('.form-submits').trigger('submit',['returnHid','cetak','']); 
    });
});
