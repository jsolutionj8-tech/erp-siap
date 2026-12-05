$(document).ready(function() {
    loadDelimiter();
    //image

    $( "#btn-add-row" ).click(function() {    
                         // / debugger;
            len = $('#fixed-table tr:last').attr('id');           

            if (typeof len == 'undefined'){
               var i = 0;     
               var baris= 0;
            }else{
               var i = parseInt(len) + 1;    
               var baris = $('input[id^="input-kode-aktv"]').length; 
            }
            
             $('#tbl-input-row').append('<tr id="'+i+'">'
                                            +'<td class="bottom">'
                                                +'<input id="chk-box'+i+'" type="checkbox" />'
                                            +'</td>'
                                            +'<td class="bottom"> '
                                                +'<button id="btn-sync-a'+i+'" type="button" class="btn btn-sync btn-sm detail" >'
                                                    +'<p id="sync-a'+i+'" class="fa  fa-rotate-right" style="margin:0 0 0px;"></p>'
                                                    +'<p id="de-sync-a'+i+'" class="fa  fa-refresh" style="margin:0 0 0px;display:none;" ></p>'
                                                +'</button>'
                                            +'</td>'
                                            +'<td>'
                                                +'<div class="input-group custom-search-form">'
                                                    +'<input id="input-kode-aktv'+i+'" name="kode_aktivitas[]" class="form-control detail activity width-160" >'
                                                    +'<input type="hidden" id="hid_input-kode-aktv'+i+'" name="hid_kode_aktivitas[]" class="form-control detail activity" >'
                                                    +'<span class="input-group-btn">'
                                                        +'<button id="btn-kode-aktv'+i+'" class="btn btn-default" type="button" >'
                                                            +'<i class="fa fa-chevron-down"></i>'
                                                        +'</button>'
                                                    +'</span>'
                                                +'</div>'
                                            +'</td> '  
                                            +'<td >'
                                                +'<input id="input-nama-aktv'+i+'" style="width:400px;" class="form-control detail"  name="nama_aktivitas[]" value="">'
                                            +'</td>'                              
                                        +'</tr>');
            loadDelimiter();
            var jum = parseInt(baris)+1;
            $('#jml').html('Jumlah Baris :'+jum);

            //loadDelimiter();
         $('.dataTables_scrollBody').scrollTop(99999999);
    });

    
    
    $(document).on('change',"input[id^='input-kode-aktv']" ,function() {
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
             
            jAlert("Kode aktivitas sudah ada...!","warning");      
        }
    });
    $(document).on('change',"input[id^='input-grup-panen']" ,function() {
        load_data();
    });
});

function load_data(){
       var site_id = $('#input-site-id').val();
       var grup = $('#input-grup-panen').val();
       var url = $("#urlLoad").val();
       param = "kode_pt="+site_id+"&grup="+grup;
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
               
                if ((typeof n != 'undefined') && (n != 0)) {
                    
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
                                            +'<td class="bottom">'
                                                +'<input id="chk-box'+i+'" type="checkbox" />'
                                            +'</td>'
                                            +'<td class="bottom"> '
                                                +'<button id="btn-sync-a'+i+'" type="button" class="btn btn-sync btn-sm detail" '+color+' '+disabled+'>'
                                                    +'<p id="sync-a'+i+'" class="fa  fa-rotate-right" style="margin:0 0 0px;'+sync+'"></p>'
                                                    +'<p id="de-sync-a'+i+'" class="fa  fa-refresh" style="margin:0 0 0px;'+de_sync+'" ></p>'
                                                +'</button>'
                                            +'</td>'
                                            +'<td>'
                                                +'<div class="input-group custom-search-form">'
                                                    +'<input id="input-kode-aktv'+i+'" name="kode_aktivitas[]" class="form-control detail activity" value="'+row.kode_aktivitas+'" '+disabled+'>'
                                                    +'<input type="hidden" id="hid_input-kode-aktv'+i+'" name="hid_kode_aktivitas[]" class="form-control detail activity" value="'+row.kode_aktivitas+'" >'
                                                    +'<span class="input-group-btn">'
                                                        +'<button id="btn-kode-aktv'+i+'" class="btn btn-default" type="button" >'
                                                            +'<i class="fa fa-chevron-down"></i>'
                                                        +'</button>'
                                                    +'</span>'
                                                +'</div>'
                                            +'</td> '  
                                            +'<td >'
                                                +'<input id="input-nama-aktv'+i+'" style="width:400px;" class="form-control detail"  name="nama_aktivitas[]" value="'+$.trim(row.nama_aktivitas)+'" '+disabled+'>'
                                            +'</td>'                              
                                        +'</tr>');
                        
                        
                    });
                    baris +=$('input[id^="input-kode-aktv"]').length; 
                    $('#jml').html('Jumlah Baris :'+baris);
                }else{
                    jAlert("Data kosong","Warning");
                    $("#btn-add-row" ).trigger( "click" );
                    $('#blok-key').css('display','none');
                    EnabledDetail();
                }
                loadDelimiter();
                
            }
            });
    }