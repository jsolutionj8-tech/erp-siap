$(document).ready(function() {  
    $(document).on('change',"input[id^='input-site']" ,function() {
        var site_id = $("#input-site-id").val();
        loadData(site_id);       
    });

    $('#cetak-action').click(function() {
        var site_id = $("#input-site-id").val();
        var url = $("#urlCetak").val(); 
        var url = url+'/'+site_id;
        window.open(url);  
    });

    $(document).on('focusout',"input[id^='input-kode']" ,function() {
        
        var id = this.value;
        var penampung = new Array();
        $("input:text[id^='input-kode']").each(function(){

            var isi = $(this).val();
            var re = /-/gi;
            var isi_str = isi.replace(re, '');
           penampung.push(isi_str);
        });

        var end = parseInt(penampung.length) - 1;
        if(jQuery.inArray(id, penampung ) != end){
            alert('Kode pekerjaan sudah ada!');
            $(this).val("");
        }
    });


    $( "#btn-add-row" ).click(function() {
       // / debugger;
        len = $('#fixed-table tr:last').attr('id');           

        if (typeof len == 'undefined'){
           var i = 0;     
           var baris= 0;
        }else{
           var i = parseInt(len) + 1;    
           var baris = $('input[id^="input-kode"]').length; 
        }
        

        $('#tbl-input-row').append('<tr id="'+i+'">'
                    +'<td class="bottom">'
                        +'<input id="chk-box'+i+'" type="checkbox" />'
                    +'</td>'
                    +'<td class="bottom">' 
                        +'<button id="btn-sync-a'+i+'" type="button" class="btn btn-sync btn-sm detail" act="setup" >'
                            +'<p id="sync-a'+i+'" class="fa  fa-rotate-right" style="margin:0 0 0px;" ></p>'
                            +'<p id="de-sync-a'+i+'" class="fa  fa-refresh" style="margin:0 0 0px;display:none;"  ></p>'
                        +'</button>'
                    +'</td>'
                    +'<td>'
                        +'<input id="input-kode'+i+'"  name="kode_pekerjaan[]"  class="form-control detail " style="width:75px;" >'
                        +'<input type="hidden" id="hid-kode'+i+'"  name="hid_kode_pekerjaan[]"  class="form-control detail" style="width:75px;" >'
                    +'</td>'
                    +'<td>'
                        +'<input id="input-nama0" name="nama_pekerjaan[]" class="form-control detail " style="width:800px;" >' 
                    +'</td>'
                +'</tr>');
            var jum = parseInt(baris)+1;
            $('#jml').html('Jumlah Baris :'+jum);

            loadDelimiter();
         $('.dataTables_scrollBody').scrollTop(99999999);
    });

});
function loadData(kode_pt){
	var url = $("#urlLoad").val(); 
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
                $('#tbl-input-row').html('');    
                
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
                    
            
                 	$('#tbl-input-row').append('<tr id="'+i+'">'
                                +'<td class="bottom">'
                                    +'<input id="chk-box'+i+'" type="checkbox" />'
                                +'</td>'
                                +'<td class="bottom">' 
                                    +'<button id="btn-sync-a'+i+'" type="button" class="btn btn-sync btn-sm detail" act="setup" '+color+' '+disabled+'>'
                                        +'<p id="sync-a'+i+'" class="fa  fa-rotate-right" style="margin:0 0 0px;'+sync+'" ></p>'
                                        +'<p id="de-sync-a'+i+'" class="fa  fa-refresh" style="margin:0 0 0px;display:none;'+de_sync+'"  ></p>'
                                    +'</button>'
                                +'</td>'
                                +'<td>'
                                    +'<input id="input-kode'+i+'"  name="kode_pekerjaan[]"  class="form-control detail " style="width:75px;" value="'+row.kelompok+'" '+disabled+'>'
                                    +'<input type="hidden" id="hid-kode'+i+'"  name="hid_kode_pekerjaan[]"  class="form-control detail" style="width:75px;" value="'+row.kelompok+'" '+disabled+'>'
                                +'</td>'
                                +'<td>'
                                    +'<input id="input-nama0" name="nama_pekerjaan[]" class="form-control detail " style="width:800px;" value="'+row.nama_kelompok+'" '+disabled+'>' 
                                +'</td>'
                            +'</tr>');
                });  
                //loadNumber();
                loadDelimiter();

                len = $('#fixed-table tr:last').attr('id');           
                if (typeof len == 'undefined' ){
                    len = -1;
                }
                var jum = parseInt(len)+1;
                $('#jml').html('Jumlah Baris :'+jum);
 
            }
          $(".backdrop2").css("display","none");
          $(".modals2").css("display","none");            
            
        }
    }); 

}