$(document).ready(function() {  
    loadDelimiter();
    $(document).on('change',"input[id^='input-jenis']" ,function() {
        var site_id = $("#input-site-id").val();
        var jenis = $("#input-jenis-pekerjaan").val();
       loadData(site_id,jenis);       
    });

    $(document).on('change',"input[id^='input-kode-perkiraan']" ,function() {
        var index = $(this).closest("tr").index();
        var isi = this.value;
        if (isi == '0-0-00-00-00'){
            $("#input-nama-perkiraan"+index).val("");
        }
       
    });

    $(document).on('focusout',"input[id^='input-kode-pekerjaan']" ,function() {
        
        var id = this.value;
        var penampung = new Array();
        $("input:text[id^='input-kode-pekerjaan']").each(function(){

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

    $('#cetak-action').click(function() {
        var site_id = $("#input-site-id").val();
        var kelompok = $("#input-jenis-pekerjaan").val();
        var url = $("#urlCetak").val(); 
        var url = url+'/'+site_id+'/'+kelompok;
        window.open(url);  
    });

    $('#copy').click(function() {
        var copyFromSite = $("#input-site-id2").val();
        var copyToSite = $("#input-site-id").val();
        var kelompok = $("#input-jenis-pekerjaan").val();
        if (typeof copyFromSite === "undefined" || copyFromSite.length == 0) {
            jAlert('Site yang akan diisi belum dipilih!','warning');
            return false;
        }
        if (typeof copyToSite === "undefined" || copyToSite.length == 0) {
            jAlert('Site yang akan menjadi acuan belum dipilih!','warning');
            return false;
        }
        if (typeof kelompok === "undefined" || kelompok.length == 0) {
            jAlert('Jenis pekerjaan belum diisi !','warning');
            return false;
        }
        var url = $("#urlCopy").val(); 
        var param = "copyFromSite="+copyFromSite+"&copyToSite="+copyToSite+"&kelompok="+kelompok;
        $.ajax({ // ajax call starts
            url: url , // JQuery loads serverside.php
            dataType: 'json', // Choosing a JSON datatype
            data: param,
            type:'POST',
            success: function(out) // Variable data contains the data we get from serverside
            { 
                var output=out.output;
                if(output == 'true') {
                    jAlert('Data berhasil dicopy','Alert');
                }else{
                    jAlert('Data gagal dicopy, cek apakah ada duplikasi kode','Alert');
                }
                loadData(copyToSite,kelompok);
            }
        });  
    });

    $( "#btn-add-row" ).click(function() {
        // / debugger;
        len = $('#fixed-table tr:last').attr('id');           

        if (typeof len == 'undefined'){
           var i = 0;     
           var baris= 0;
        }else{
           var i = parseInt(len) + 1;    
           var baris = $('input[id^="input-kode-pekerjaan"]').length; 
        }
        
        $('#tbl-input-row').append('<tr id="'+i+'">'
                    +'<td class="bottom">'
                        +'<input id="chk-box'+i+'" type="checkbox" />'
                    +'</td>'
                    +'<td class="bottom">' 
                    +'<button id="btn-sync-a'+i+'" type="button" class="btn btn-sync btn-sm detail" act="setup" >'
                        +'<p id="sync-a'+i+'" class="fa  fa-rotate-right" style="margin:0 0 0px;"></p>'
                        +'<p id="de-sync-a'+i+'" class="fa  fa-refresh" style="margin:0 0 0px;display:none;" ></p>'
                    +'</button>'
                +'</td>'
                +'<td>'
                    +'<input id="input-kode-pekerjaan'+i+'"  name="kode_pekerjaan[]"  class="form-control detail " style="width:75px;" >'
                    +'<input type="hidden" id="hid-kode'+i+'"  name="hid_kode_pekerjaan[]"  class="form-control detail" style="width:75px;" >'
                +'</td>'
                +'<td>'
                    +'<input id="input-nama'+i+'" name="nama_pekerjaan[]" class="form-control detail " style="width:300px;" > '
                +'</td>'     
                +'<td>'
                    +'<input id="input-satuan0" name="satuan[]" class="form-control detail " style="width:100px;" >' 
                +'</td>'                            
                +'<td>'
                    +'<div class="input-group custom-search-form">'
                        +'<input class="form-control account detail" id="input-kode-perkiraan'+i+'"  name="kode_perkiraan[]" style="width:125px;" >'
                        +'<span class="input-group-btn">'
                            +'<button id="btn-kode-perkiraan'+i+'" class="btn btn-default" type="button" >'
                                +'<i class="fa fa-chevron-down"></i>'
                            +'</button>'
                        +'</span>'
                    +'</div>'
                +'</td>'
                +'<td>'
                    +'<input id="input-nama-perkiraan'+i+'" name="nama_perkiraan[]" class="form-control detail " style="width:300px;" > '
                +'</td>'
            +'</tr>');
            var jum = parseInt(baris)+1;
            $('#jml').html('Jumlah Baris :'+jum);

            loadDelimiter();
         $('.dataTables_scrollBody').scrollTop(99999999);
    });
});

function loadData(kode_pt,jenis){
	var url = $("#urlLoad").val(); 
	var param = "kode_pt="+kode_pt+"&jenis="+jenis;
	$.ajax({ // ajax call starts
        url: url , // JQuery loads serverside.php
        dataType: 'json', // Choosing a JSON datatype
        data: param,
        type:'POST',
        success: function(data) // Variable data contains the data we get from serverside
        { 
            var dor     =   new Array;
            var n = data.data.length;   
             $('#tbl-input-row').html('');    
            if (n > 0){         
               
                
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
                                        +'<p id="sync-a'+i+'" class="fa  fa-rotate-right" style="margin:0 0 0px;'+sync+'"></p>'
                                        +'<p id="de-sync-a'+i+'" class="fa  fa-refresh" style="margin:0 0 0px;display:none;'+de_sync+'" ></p>'
                                    +'</button>'
                                +'</td>'
                                +'<td>'
                                    +'<input id="input-kode-pekerjaan'+i+'"  name="kode_pekerjaan[]"  class="form-control detail " style="width:75px;" value="'+row.jenis_pekerjaan+'" '+disabled+'>'
                                    +'<input type="hidden" id="hid-kode'+i+'"  name="hid_kode_pekerjaan[]"  class="form-control detail" style="width:75px;" value="'+row.jenis_pekerjaan+'" '+disabled+'>'
                                +'</td>'
                                +'<td>'
                                    +'<input id="input-nama'+i+'" name="nama_pekerjaan[]" class="form-control detail " style="width:300px;" value="'+row.nama_pekerjaan+'" '+disabled+'> '
                                +'</td>'     
                                +'<td>'
                                    +'<input id="input-satuan0" name="satuan[]" class="form-control detail " style="width:100px;" value="'+row.satuan+'" '+disabled+'>' 
                                +'</td>'                            
                                +'<td>'
                                    +'<div class="input-group custom-search-form">'
                                        +'<input class="form-control account detail" id="input-kode-perkiraan'+i+'"  name="kode_perkiraan[]" style="width:125px;" value="'+row.kode_activity+'" '+disabled+'>'
                                        +'<span class="input-group-btn">'
                                            +'<button id="btn-kode-perkiraan'+i+'" class="btn btn-default" type="button" >'
                                                +'<i class="fa fa-chevron-down"></i>'
                                            +'</button>'
                                        +'</span>'
                                    +'</div>'
                                +'</td>'
                                +'<td>'
                                    +'<input id="input-nama-perkiraan'+i+'" name="nama_perkiraan[]" class="form-control detail " style="width:300px;" value="'+row.nama_perkiraan+'" '+disabled+'> '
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