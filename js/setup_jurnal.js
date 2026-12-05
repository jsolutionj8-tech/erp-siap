 $(document).ready(function() {

    $("#btnSetup").click(function() {        
        $('#setup-jurnal-modal').modal('show');
    });
     var table2 = $("#fixed-table2").DataTable({
        "scrollY":"250px",
        "scrollX":"0px",
        "scrollCollapse": false,
        "paging": false,
        "bFilter": false, 
        "bInfo": false,
        "bSort": false,
        "bAutoWidth": false,
        //"bAutoWidth": false // Disable the auto width calculation 
    });    
    $(window).resize( function () {
        table2.columns.adjust();
    }); 

     $(document).on('click', 'input[id^="check-all-br"]' ,function() {
        if($(this).is(":checked")){
            $('input[id^="chk-brbox"]').prop('checked', true);
        }else{
            $('input[id^="chk-brbox"]').prop('checked', false);
        }  
    });
    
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
        }
    });

   // tombol tambah baris
   $( "#btn-add-row-br" ).click(function() {

  
      //  debugger;
      len = $('#fixed-table2 tr:last').attr('id');           

      if (typeof len == 'undefined'){
         var i = 0;     
         var baris= 0;
      }else{
         var i = parseInt(len) + 1;    
         var baris = $('input[id^="input-kode"]').length; 
      }
      
        $('#tbl-input-row-br').append(' <tr id="'+i+'">'
                                +'<td class="bottom">'
                                    +'<input id="chk-brbox'+i+'" type="checkbox" />'
                                +'</td>'
                                 +'<td class="bottom">' 
                                    +'<button id="btn-brsync-a'+i+'" type="button" class="btn btn-sync btn-sm detail" act="setup">'
                                        +'<p id="brsync-a'+i+'" class="fa  fa-rotate-right" style="margin:0 0 0px;"></p>'
                                        +'<p id="de-brsync-a'+i+'" class="fa  fa-refresh" style="margin:0 0 0px;display:none;" ></p>'
                                    +'</button>'
                                +'</td>'
                                +'<td>'
                                    +'<input id="input-brkode'+i+'"  name="br_kode[]"   class="form-control detail " style="width:100px;" >'
                                    +'<input type="hidden" id="hid-brkode'+i+'"  name="hid_br_kode[]"  class="form-control detail" style="width:150px;" >'
                                +'</td>'
                                +'<td>'
                                   +'<input id="input-brnama'+i+'" name="br_nama[]"  class="form-control detail" style="width:350px;">'
                                +'</td>'
                            +'</tr>');
      var jum = parseInt(baris)+1;
      $('#jml').html('Jumlah Baris :'+jum);
      loadDelimiter();
      loadDate();

       $('.dataTables_scrollBody').scrollTop(99999999);
  });

     $(document).on('change',"input[id^='input-site-id2']" ,function() {
        var site_id = $("#input-site-id2").val();
        loadDataBr(site_id);       
    });

    

});


function loadDataBr(kode_pt){
    var url = $("#urlLoadBr").val(); 
    var param = "kode_pt="+kode_pt;
    $.ajax({ // ajax call starts
        url: url , // JQuery loads serverside.php
        dataType: 'json', // Choosing a JSON datatype
        data: param,
        type:'POST',
        success: function(data) // Variable data contains the data we get from serverside
        { 
            var dor     =   new Array;
            var n = data.data.length;   
            if (n > 0){         
                $('#tbl-input-row-br').html('');    
                
                $.each(data.data, function(i,row){
                     var flag = row.flag;
                    if (flag == '2'){
                        var sync    = "display:none;";
                        var de_sync = "display:block;"; 
                        var color   = "style='background-color:#009900'";    
                        var disabled = "disabled";                
                    }else{
                        var sync    = "display:block;";
                        var de_sync = "display:none;";
                        var color   = "style='background-color:#CC0000'";     
                      var disabled = "";                
                    }
                    
            
                    $('#tbl-input-row-br').append(' <tr id="'+i+'">'
                                +'<td class="bottom">'
                                    +'<input id="chk-brbox'+i+'" type="checkbox" />'
                                +'</td>'
                                 +'<td class="bottom">' 
                                    +'<button id="btn-brsync-a'+i+'" type="button" class="btn btn-sync btn-sm detail" act="setup" '+disabled+' '+color+'>'
                                        +'<p id="brsync-a'+i+'" class="fa  fa-rotate-right" style="margin:0 0 0px;'+sync+'"></p>'
                                        +'<p id="de-brsync-a'+i+'" class="fa  fa-refresh" style="margin:0 0 0px;'+de_sync+'" ></p>'
                                    +'</button>'
                                +'</td>'
                                +'<td>'
                                    +'<input id="input-brkode'+i+'"  name="br_kode[]"   class="form-control detail " style="width:100px;" value='+row.kode_transaksi+' '+disabled+'>'
                                    +'<input type="hidden" id="hid-brkode'+i+'"  name="hid_br_kode[]"  class="form-control detail"  style="width:150px;" value='+row.kode_transaksi+' '+disabled+'>'
                                +'</td>'
                                +'<td>'
                                   +'<input id="input-brnama'+i+'" name="br_nama[]"  class="form-control detail" style="width:350px;" value='+row.keterangan+' '+disabled+'>'
                                +'</td>'
                            +'</tr>');
                });  
                //loadNumber();
                loadDelimiter();

            }
          $(".backdrop2").css("display","none");
          $(".modals2").css("display","none");            
            
        }
    }); 

}
