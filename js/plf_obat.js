$(document).ready(function() {
    loadDelimiter();
    $(document).on('change',"input[id^='jns_obat']" ,function() {
        var jenis  = $("#jns_obat").val(); 
        if (jenis != ''){            
            load_data();  
        }
        
    });
     $(document).on('click', '#global-sel-id tr' ,function() {
        var row = $(this).find('td').map(function() {
           return $(this).text();
        }).get();
        var modal = $('#global-sel-id').attr('modal');

        if (modal.indexOf('listgolongan') >= 0) {
            if (typeof row[0] !== "undefined") {
                var index = modal.replace('listgolongan','');

                var list = new Array();
                $("input[id^='kode_golongan']").each(function() {
                   list.push($(this).val());
                });

                if(jQuery.inArray($.trim(row[0]),list) != -1){
                    jAlert('KODE GOLONGAN SUDAH DIPAKAI!','Warning');
                    return false;
                }

                
                $('#kode_golongan'+index).val($.trim(row[0])).change();
                $('#nama_golongan'+index).val($.trim(row[1]));
                $('#global-modal').modal('hide');
            }
        }
    });
    //image
    $('#cetak-action').click(function() {      
        var url = $('#urlCetak').val();
        var kode_pt = $('#kode_pt').val();
        var form = $('<form class="cetak_item" action="' + url + '" method="post" target="_blank">' +
                        '<input name="kode_pt" type="text" value="'+kode_pt+'" />' +                       
                    '</form>');
        $('body').append(form);
        setTimeout(form.submit(), 1200);   
        $(".cetak_item").remove();
    });

    $( "#btn-add-row" ).click(function() {   
            var urlGolongan = $("#loadGolongan").val(); 
            len = $('#fixed-table tr:last').attr('id');           

            if (typeof len == 'undefined'){
               var i = 0;     
               var baris= 0;
            }else{
               var i = parseInt(len) + 1;    
               var baris = $('input[id^="kode"]').length; 
            }
            
             $('#tbl-input-row').append('<tr id="'+i+'">'
                                +'<td class="bottom">'
                                +'    <input id="chk-box'+i+'" type="checkbox" />'
                                +'</td>'
                                +'<td class="bottom"> '
                                +'    <button id="btn-sync-a'+i+'" type="button" class="btn btn-sync btn-sm detail" >'
                                +'        <p id="sync-a'+i+'" class="fa  fa-rotate-right" style="margin:0 0 0px;"></p>'
                                +'        <p id="de-sync-a'+i+'" class="fa  fa-refresh" style="margin:0 0 0px;display:none;" ></p>'
                                +'    </button>'
                                +'</td>'
                                +' <td>'
                                +'    <div class="input-group custom-search-form">'
                                +'        <input id="kode_golongan'+i+'" name="kode_golongan[]" class="primary-key form-control detail" style="width:150px;display:none;">'
                                +'        <input id="kode_hidden'+i+'" name="kode_hidden[]" class="hidden-key form-control detail" style="display:none;">'
                                +'        <input class="form-control" id="nama_golongan'+i+'"  readonly="readonly" style="width:450px;">'
                                +'        <span class="input-group-btn">'
                                +'             <button id="btn-gol0" class="btn btn-default btn-modal button-disabled" type="button" url="'+urlGolongan+'" label="List Golongan" attr-required="#kode_pt" attr-coloumn="kode_pt" attr-table="kode_organisasi#nama_organisasi" attr-target="listgolongan'+i+'" attr-param="kelompok_organisasi=5">'
                                +'                    <i class="fa fa-chevron-down"></i>'
                                +'            </button>'
                                +'        </span>'
                                +'    </div>'
                                +'</td>      '                  
                                +'<td>'
                                +'    <input id="nilai'+i+'" name="nilai[]" class="form-control detail currency" style="width:200px;text-align:right;">'
                                +'</td>'
                                
                                +'</tr>');
            loadDelimiter();
            var jum = parseInt(baris)+1;
            $('#jml').html('Jumlah Baris :'+jum);

            //loadDelimiter();
         $('.dataTables_scrollBody').scrollTop(99999999);
    });

    
    
    $(document).on('change',"input[id^='golongan']" ,function() {
        var penampung = new Array();
        $("input:text[id^='golongan']").each(function(){

            var isi = $(this).val();
            isi  = isi.trim();
            isi = isi.toUpperCase();
            var re = /-/gi;
            var isi_str = isi.replace(re, '');
           penampung.push(isi_str);
        });
        var count_array = penampung.length;
        var isi2 = $(this).val();
        isi2 = isi2.trim();
        isi2 = isi2.toUpperCase();
        if(jQuery.inArray(isi2, penampung ) != count_array-1){
            $(this).val("");      
             
            jAlert("Golongan sudah ada...!","warning");      
        }
    });
    //load_data();

});

function load_data(){
      var urlGolongan = $("#loadGolongan").val(); 
       var url = $("#urlLoad").val();
       var kode_pengobatan = $("#jns_obat").val();
       var param = "kode_pengobatan="+kode_pengobatan;
       $.ajax({ // ajax call starts
            url: url, // JQuery loads serverside.php
            dataType: 'json', // Choosing a JSON datatype
            data: param,
            type:'POST',
            success: function(data) // Variable data contains the data we get from serverside
            { 
                var dor     =   new Array;
                var n = data.data.length;
                var zero = new Padder(3);

                $('#tbl-input-row').html('');
                if (typeof n != 'undefined' && n > 0) {
                    
                    var baris=0;
                    $.each(data.data, function(i,row){     
                        if (row.flag=='2'){
                            var sync    = "display:none;";
                            var de_sync = "display:block;"; 
                            var color   = "style='background-color:#009900'";    
                            var disabled = "disabled"; 
                            $('#blok-key').css('display','block');
                            disabledDetail();
                        }else{
                            var sync    = "display:block;";
                            var de_sync = "display:none;";
                            var color   = "style='background-color:#CC0000'";     
                            var disabled = ""; 
                            $('#blok-key').css('display','none');
                            EnabledDetail();
                        }   
                        $('#tbl-input-row').append('<tr id="'+i+'">'
                                    +'<td align="center" valign="center" >'
                                        +'<input type="checkbox" name="checkbox" class="detail"  id="chk-box'+i+'" '+disabled+'>'
                                    +'</td>   '
                                    +'<td> '
                                        +'<button id="btn-sync-a'+i+'" type="button" class="btn btn-sync btn-sm detail" value="0" '+color+' '+disabled+'>'
                                            +'<p id="sync-a'+i+'" class="fa  fa-rotate-right" style="margin:0 0 0px;'+sync+'"></p>'
                                            +'<p id="de-sync-a'+i+'" class="fa  fa-refresh" style="margin:0 0 0px;'+de_sync+'" ></p>'
                                        +'</button>'
                                    +'</td>      '                            
                                    +' <td>'
                                    +'    <div class="input-group custom-search-form">'
                                    +'        <input id="kode_golongan'+i+'" name="kode_golongan[]" class="primary-key form-control detail" style="width:150px;display:none;" value='+row.golongan+' '+disabled+'>'
                                    +'        <input id="kode_hidden'+i+'" name="kode_hidden[]" class="hidden-key form-control detail" style="display:none;" value='+row.golongan+' '+disabled+'>'
                                    +'        <input class="form-control" id="nama_golongan'+i+'"  readonly="readonly" style="width:450px;" value='+row.nama_golongan+' '+disabled+'>'
                                    +'        <span class="input-group-btn">'
                                    +'             <button id="btn-gol0" class="btn btn-default btn-modal button-disabled" type="button" url="'+urlGolongan+'" label="List Golongan" attr-required="#kode_pt" attr-coloumn="kode_pt" attr-table="kode_organisasi#nama_organisasi" attr-target="listgolongan'+i+'" attr-param="kelompok_organisasi=5">'
                                    +'                    <i class="fa fa-chevron-down"></i>'
                                    +'            </button>'
                                    +'        </span>'
                                    +'    </div>'
                                    +'</td>      '                  
                                    +'<td>'
                                    +'    <input id="nilai'+i+'" name="nilai[]" class="form-control detail currency" style="width:200px;text-align:right;" value='+row.nilai+' '+disabled+'>'
                                    +'</td>'                               
                                +'</tr>');
                        
                        
                    });
                    baris +=$('input[id^="kode"]').length; 
                    $('#jml').html('Jumlah Baris :'+baris);
                }else{
                    $('#warning-box').modal('show');
                    $('#warning-box').find('p#warning-text').text("Data kosong");
                    $("#btn-add-row" ).trigger( "click" );
                    $('#blok-key').css('display','none');
                    EnabledDetail();
                }
                loadDelimiter();
                
            }
            });
    }