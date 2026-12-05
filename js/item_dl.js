$(document).ready(function() {
    loadDelimiter();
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
                         // / debugger;
            len = $('#fixed-table tr:last').attr('id');           

            if (typeof len == 'undefined'){
               var i = 0;     
               var baris= 0;
            }else{
               var i = parseInt(len) + 1;    
               var baris = $('input[id^="kode"]').length; 
            }
            
             $('#tbl-input-row').append('<tr id="'+i+'">'
                                    +'<td align="center" valign="center" >'
                                        +'<input type="checkbox" name="checkbox" class="detail"  id="chk-box'+i+'">'
                                    +'</td>   '
                                    +'<td> '
                                        +'<button id="btn-sync-a'+i+'" type="button" class="btn btn-sync btn-sm detail" value="0">'
                                            +'<p id="sync-a'+i+'" class="fa  fa-rotate-right" style="margin:0 0 0px;"></p>'
                                            +'<p id="de-sync-a'+i+'" class="fa  fa-refresh" style="margin:0 0 0px;display:none;" ></p>'
                                        +'</button>'
                                    +'</td>      '                            
                                    +'<td>'
                                        +'<input id="kode'+i+'" style="width:150px;" class="form-control detail"  name="kode[]" value="">'
                                        +'<input type="hidden" id="hid_kode'+i+'" style="width:150px;" class="form-control"  name="hid_kode[]" value="">'
                                    +'</td>'
                                    +'<td >'
                                       +' <input id="nama'+i+'" style="width:650px;" class="form-control detail"  name="nama[]" value="">'
                                    +'</td>  ' 
                                    +'<td>'
                                    +'    <div class="input-group custom-search-form">'
                                    +'        <input id="input-account'+i+'"  name="account[]"  class="form-control detail   " style="cursor:pointer !important;width:150px;text-align:center;">'
                                    +'        <span class="input-group-btn">'
                                    +'            <button id="btn-account'+i+'" class="btn btn-default detail" type="button" >'
                                    +'                <i class="fa fa-chevron-down"></i>'
                                    +'            </button>'
                                    +'        </span>'
                                    +'    </div>'
                                    +'</td>'
                                    +'<td>'
                                    +'   <input id="input-desc'+i+'" readonly="readonly" name="desc[]"  class="form-control detail" style="cursor:pointer !important;width:500px;">'
                                    +'</td>                                 '
                                +'</tr>');
            loadDelimiter();
            var jum = parseInt(baris)+1;
            $('#jml').html('Jumlah Baris :'+jum);

            //loadDelimiter();
         $('.dataTables_scrollBody').scrollTop(99999999);
    });

    
    
    $(document).on('change',"input[id^='kode']" ,function() {
        var penampung = new Array();
        $("input:text[id^='kode']").each(function(){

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
             
            jAlert("Kode kelompok sudah ada...!","warning");      
        }
    });
    load_data();
});

function load_data(){
       var site_id = $('#input-site-id').val();
       var url = $("#urlLoad").val();
       param = "kode_pt="+site_id;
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
                if (typeof n != 'undefined') {
                    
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
                                    +'<td>'
                                        +'<input id="kode'+i+'" style="width:150px;" class="form-control detail"  name="kode[]" value="'+row.kode_kelompok+'" '+disabled+'>'
                                        +'<input type="hidden" id="hid_kode'+i+'" style="width:150px;" class="form-control"  name="hid_kode[]" value="'+row.kode_kelompok+'">'
                                    +'</td>'
                                    +'<td >'
                                       +' <input id="nama'+i+'" style="width:650px;" class="form-control detail"  name="nama[]" value="'+row.nama_kelompok+'" '+disabled+'>'
                                    +'</td>  '  
                                    +'<td>'
                                    +'    <div class="input-group custom-search-form">'
                                    +'        <input id="input-account'+i+'"  name="account[]"  class="form-control detail   " style="cursor:pointer !important;width:150px;text-align:center;" value="'+row.kode_perkiraan+'" '+disabled+'>'
                                    +'        <span class="input-group-btn">'
                                    +'            <button id="btn-account'+i+'" class="btn btn-default detail" type="button" '+disabled+'>'
                                    +'                <i class="fa fa-chevron-down"></i>'
                                    +'            </button>'
                                    +'        </span>'
                                    +'    </div>'
                                    +'</td>'
                                    +'<td>'
                                    +'   <input id="input-desc'+i+'" readonly="readonly" name="desc[]"  class="form-control detail" style="cursor:pointer !important;width:500px;" value="'+row.nama_perkiraan+'" '+disabled+'>'
                                    +'</td>                                 '                               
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