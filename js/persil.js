 $(document).ready(function() {

    $("#import").click(function() { 
        // console.log("submit event");
        var fd = new FormData(document.getElementById("form"));

        $.ajax({
          url: $("#urlImport").val(),
          type: "POST",
          dataType: 'json',
          data: fd,
          processData: false,  // tell jQuery not to process the data
          contentType: false,// tell jQuery not to set contentType
          success: function(data) // Variable data contains the data we get from serverside
            {
            $('#tbl-input-row-br').html('');
             $.each(data.dataDetail, function(i,row){
                 let persil = $.trim(row);
                $('#tbl-input-row-br').append('<tr id="'+i+'">'
                                +'<td class="bottom">'
                                    +'<input id="chk-brbox'+i+'" type="checkbox" class="br_detail" />'
                                +'</td>'
                                  +'<td>'
                                    +'<input id="input-persil'+i+'"  name="br_persil[]"   class="form-control br_detail" style="cursor:pointer !important;width:270px;"'
                                    + 'url="'+urlPersil+'" >'
                                    +'<input type="hidden" id="hid-persil'+i+'"  name="hid_persil[]"  class="form-control" style="width:150px;" >'
                                +'</td>'
                               
                            +'</tr>');
                $('#input-persil'+i+'').val(persil);            
             });
            }
        })
        return false;
    });


    loadDelimiter();
    loadDate();
    $("#btn-submit3").click(function() {        
        $('#persil-modal').modal('show');
    });
    //  var table1 = $("#fixed-table2").DataTable({
    //     "scrollY":"250px",
    //     "scrollX":"0px",
    //     "scrollCollapse": false,
    //     "paging": false,
    //     "bFilter": false, 
    //     "bInfo": false,
    //     "bSort": false,
    //     "bAutoWidth": false,
    //     //"bAutoWidth": false // Disable the auto width calculation 
    // });    
    // $(window).resize( function () {
    //     table1.columns.adjust();
    // }); 

     $(document).on('click', 'input[id^="check-all-br"]' ,function() {
        if($(this).is(":checked")){
            $('input[id^="chk-brbox"]').prop('checked', true);
        }else{
            $('input[id^="chk-brbox"]').prop('checked', false);
        }  
    });
    
    //popup barcode   
    //modal karyawan
    $("#btn-site2,#input-site-id2").click(function() {
        showAllrow("global-sel-id");
        $.ajax({ // ajax call starts
            url: $(this).attr('url'), // JQuery loads serverside.php
            dataType: 'json', // Choosing a JSON datatype
            data: null,
            success: function(data) // Variable data contains the data we get from serverside
            { 
                var dor     =   new Array;
                var n = data.dataSiteList.length;
                if (n != 0) {
                    $('#global-modal-label').text('PT / SITE.');
                    $('#global-sel-id').html('');
                    $('#global-sel-id').append('<tbody>');
                    var html = "";
                    $.each(data.dataSiteList, function(i,row){
                        dor["kode_pt"]   = $.trim(row.kode_pt);
                        dor["no_lokasi"] = $.trim(row.no_lokasi);
                        dor["area"]      = $.trim(row.area);
                        dor["nama_pt"]   = $.trim(row.nama_pt);
                        dor["option_level"]   = $.trim(row.option_level);

                        if (dor["option_level"] == 0 || dor["option_level"] == 1 || dor["option_level"] == 2){
                            //$('#global-sel-id').append('<tr style="background-color:#dff0d8; cursor:not-allowed;">');
                            html += '<tr style="background-color:#dff0d8; cursor:not-allowed;">';
                        }else{
                           // $('#global-sel-id').append('<tr>');
                            html += '<tr>';
                        }

                        if (dor["option_level"] == 0) {
                            //$('#global-sel-id').append("<td>"+dor["kode_pt"]+" <td>"+dor["nama_pt"]+"</td><td>&nbsp;</td>");
                            html += "<td>"+dor["kode_pt"]+" <td>"+dor["nama_pt"]+"</td><td style='display:none;'>"+dor["no_lokasi"]+"</td>";
                        };
                        
                        if(dor["option_level"] == 1){
                            //$('#global-sel-id').append("<td>"+dor["kode_pt"]+" <td style='padding-left:45px;'>"+dor["nama_pt"]+"</td><td>&nbsp;</td>");
                            html += "<td>"+dor["kode_pt"]+" <td style='padding-left:45px;'>"+dor["nama_pt"]+"</td><td style='display:none;'>"+dor["no_lokasi"]+"</td>";
                        }

                        if(dor["option_level"] == 2){
                            //$('#global-sel-id').append("<td>"+dor["kode_pt"]+"<td style='padding-left:65px;'>"+dor["nama_pt"]+"</td><td>&nbsp;</td>");
                            html += "<td>"+dor["kode_pt"]+"<td style='padding-left:65px;'>"+dor["nama_pt"]+"</td><td style='display:none;'>"+dor["no_lokasi"]+"</td>";
                        }

                        if(dor["option_level"] == 3){
                            //$('#global-sel-id').append("<td>"+dor["kode_pt"]+"<td style='padding-left:85px;'>"+dor["nama_pt"]+"</td><td>&nbsp;</td>");
                            html += "<td>"+dor["kode_pt"]+"<td style='padding-left:85px;'>"+dor["nama_pt"]+"</td><td style='display:none;'>"+dor["no_lokasi"]+"</td><td style='display:none;'>"+dor["option_level"]+"</td>";
                        }
                        //$('#global-sel-id').append('</tr>');
                        html += "</tr>";  
                    });
                    $('#global-sel-id').append(html);
                    $('#global-sel-id').append('</tbody>');
                    $('#global-modal').modal('show');
                    modalTipe = '99';  
                }else{
                    alert('Site tidak memiliki mandor!');
                }
            }
        }); 
    });
    $("#btn-afdelling,#input-afdelling-id").click(function() {
        showAllrow("global-sel-id");

        $.ajax({ // ajax call starts
            url: $(this).attr('url'), // JQuery loads serverside.php
            dataType: 'json', // Choosing a JSON datatype
            data: null,
            type:'POST',
            success: function(data) // Variable data contains the data we get from serverside
            { 
                var dor     =   new Array;
                var n = data.data.length;
                if (n != 0) {
                    $('#global-modal-label').text('Periode Akuntansi.');
                    $('#global-sel-id').html('');
                    $('#global-sel-id').append('<tbody>');
                    var html = "";

                    $.each(data.data, function(i,row){
                       $('#global-sel-id').append('<tr><td>'+$.trim(row.afdelling)+'</td></tr>');
                    });
                    $('#global-sel-id').append(html);
                    $('#global-sel-id').append('</tbody>');
                    $('#global-modal').modal('show');
                    modalTipe = '100';  
                }
            }
        }); 
    });
    $(document).on('click', 'input[id^="input-persil"]' ,function() {
        showAllrow("global-sel-id");
        var site_id = $('#input-site-id2').val();
        if (typeof site_id === "undefined" || site_id.length == 0) {
            $(".backdrop").css("display","none");
             $(".modals").css("display","none");
            alert('Site belum diisi!');
            return false;
             
        }
        $("#temp-id-persil").val($(this).closest("tr").index());
        var param='kode_pt='+site_id;
        $.ajax({ // ajax call starts
            url: $(this).attr('url'), // JQuery loads serverside.php
            dataType: 'json', // Choosing a JSON datatype
            data: param,
            type:'POST',
            success: function(data) // Variable data contains the data we get from serverside
            { 
                var dor     =   new Array;
                var n = data.data.length;
                if (n != 0) {
                    $('#global-modal-label').text('List Persil.');
                    $('#global-sel-id').html('');
                    $('#global-sel-id').append('<tbody>');
                    var html = "";

                    $.each(data.data, function(i,row){
                       $('#global-sel-id').append('<tr><td>'+$.trim(row.no_persil)+'</td></tr>');
                    });
                    $('#global-sel-id').append(html);
                    $('#global-sel-id').append('</tbody>');
                    $('#global-modal').modal('show');
                    modalTipe = '101';  
                }
            }
        }); 
    });
    $(document).on('click', '#global-sel-id tr' ,function() {
        var row = $(this).find('td').map(function() {
           return $(this).text();
        }).get();
        if (modalTipe == 99) {
            if (typeof row[3] !== "undefined") {
                 $('#input-site-id2').val($.trim(row[0])).change();
                $('#input-site-name2').val($.trim(row[1]));
                no_lokasi = $.trim(row[2]);
                $('#global-modal').modal('hide');
            }
        }else if (modalTipe == 100) {
            if (typeof row[0] !== "undefined") {
                $('#input-afdelling-id').val($.trim(row[0])).change();
                $('#global-modal').modal('hide');
            }
        }else if (modalTipe == 101) {
            var index = $("#temp-id-persil").val();
            if (typeof row[0] !== "undefined") {
                $('#input-persil'+index).val($.trim(row[0])).change();
                $('#global-modal').modal('hide');
            }
        }
    });

    // tombol tambah baris
     $( "#btn-add-row-br" ).click(function() {
  
        var urlPersil = $("#urlPersil").val();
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
                                    +'<input id="input-persil'+i+'"  name="br_persil[]"   class="form-control br_detail" style="cursor:pointer !important;width:270px;" url="'+urlPersil+'" >'
                                    +'<input type="hidden" id="hid-persil'+i+'"  name="hid_persil[]"  class="form-control" style="width:150px;" >'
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

    $("#btn-cetak-br").on("click", function() {
          $('.form-submits').trigger('submit',['returnHid','cetak','']); 
    });

     $("#btn-submit1").on("click", function() {
        $("#aksi").val('1');
          $('.form').trigger('submit'); 
          $("#aksi").val();
    });
      $("#btn-submit2").on("click", function() {
        $("#aksi").val('2');
          $('.form').trigger('submit'); 
        $("#aksi").val();
    });
});
