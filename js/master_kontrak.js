$(document).ready(function() {  
    loadDelimiter();
    $(document).on('change',"input[id^='input-site-id']" ,function() {
       var site_id = $("#input-site-id").val();
       loadData(site_id);       
    });

   
    $(document).on('focusout',"input[id^='input-kode-kontraktor']" ,function() {
        
        var id = this.value;
        var penampung = new Array();
        $("input:text[id^='input-kode-kontraktor']").each(function(){

            var isi = $(this).val();
            var re = /-/gi;
            var isi_str = isi.replace(re, '');
           penampung.push(isi_str);
        });

        var end = parseInt(penampung.length) - 1;
        if(jQuery.inArray(id, penampung ) != end){
            alert('Kode kontraktor sudah ada!');
            $(this).val("");
        }
    });

    $('#cetak-action').click(function() {
        var site_id = $("#input-site-id").val();
        var url = $("#urlCetak").val(); 
        var url = url+'/'+site_id;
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
        // / debugger; firman
        len = $('#fixed-table tr:last').attr('id');           

        // if (typeof len == 'undefined'){
        //    var i = 0;     
        //    var baris= 0;
        // }else{
             
           var baris = $('input[id^="input-kode-kontraktor"]').length; 
           var i = parseInt(baris);  
        //}
        
       $('#tbl-input-row').append('<tr id="'+i+'">'
                                +'<td class="bottom">'
                                    +'<input id="chk-box'+i+'" type="checkbox" />'
                                +'</td>'
                                +'<td class="bottom"> '
                                    +'<button id="btn-sync-a'+i+'" type="button" class="btn btn-sync btn-sm detail" act="setup_multiple_row" >'
                                        +'<p id="sync-a'+i+'" class="fa  fa-rotate-right" style="margin:0 0 0px;"></p>'
                                        +'<p id="de-sync-a'+i+'" class="fa  fa-refresh" style="margin:0 0 0px;display:none;" ></p>'
                                    +'</button>'
                                +'</td>'
                                +'<td class="bottom">'
                                    +'<input id="input-kode-kontraktor'+i+'"  name="kode_kontraktor[]"  class="form-control detail">'
                                    +'<input type="hidden" id="hid-kode'+i+'"  name="hid_kode_kontraktor[]"  class="form-control detail">'
                                +'</td>'
                                +'<td class="bottom">'
                                    +'<input id="input-nama'+i+'" name="nama_kontraktor[]" class="form-control detail"> '
                                +'</td>'
                                +'<td class="bottom">'
                                    +'<input id="input-pic'+i+'" name="pic[]" class="form-control detail"> '
                                +'</td>'                              
                            +'</tr>'
                            +'<tr>'
                                +'<td class="top bottom">&nbsp;</td>'
                                +'<td class="top bottom">&nbsp;</td>'
                                +'<td class="top bottom">&nbsp;</td>'
                                +'<td class="top bottom">'
                                    +'<input id="input-alamat1-'+i+'" name="alamat1[]" class="form-control detail" >'
                                +'</td>'
                                +'<td class="top bottom">&nbsp;</td>'
                            +'</tr>'
                            +'<tr>'
                                +'<td class="top bottom">&nbsp;</td>'
                                +'<td class="top bottom">&nbsp;</td>'
                                +'<td class="top bottom">&nbsp;</td>'
                                +'<td class="top bottom">'
                                    +'<input id="input-alamat'+i+'-0" name="alamat2[]" class="form-control detail" >'
                                +'</td>'
                                +'<td class="top bottom">&nbsp;</td>'
                            +'</tr>'
                            +'<tr>'
                                +'<td class="top">&nbsp;</td>'
                                +'<td class="top">&nbsp;</td>'
                                +'<td class="top"><b>Telp :</b></td>'
                                +'<td class="top bottom">'
                                    +'<input id="input-telpon-'+i+'" name="telpon[]" class="form-control detail" >'
                                +'</td>'
                                +'<td class="top">&nbsp;</td>'
                            +'</tr>'
							+'<tr>'
                              +'<td class="top bottom">&nbsp;</td>'
                               +'<td class="top">&nbsp;</td>'
                               +'<td class="top"><b>Norek :</b></td>'
                                +'<td class="top bottom ">'
                                    +'<input id="input-norek-'+i+'" name="norek[]" class="form-control detail">'
                                
                                +'</td>'
                               +' <td class="top"><span class="top bottom ">'
                               +'<p align="left" style="float:left; font-weight:bold">A.n &nbsp;&nbsp;</p>' 
                                 +' <input id="input-an-'+i+'" name="input_an[]" class="form-control detail" style="width:80%;">'
                               +' </span></td>'
                            +'</tr>'
							);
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
                                +'<td class="bottom"> '
                                    +'<button id="btn-sync-a'+i+'" type="button" class="btn btn-sync btn-sm detail" act="setup_multiple_row" '+color+' '+disabled+'>'
                                        +'<p id="sync-a'+i+'" class="fa  fa-rotate-right" style="margin:0 0 0px;'+sync+'"></p>'
                                        +'<p id="de-sync-a'+i+'" class="fa  fa-refresh" style="margin:0 0 0px;display:none;'+de_sync+'" ></p>'
                                    +'</button>'
                                +'</td>'
                                +'<td class="bottom">'
                                    +'<input id="input-kode-kontraktor'+i+'"  name="kode_kontraktor[]"  class="form-control detail" value="'+row.kode_kontraktor+'" '+disabled+'>'
                                    +'<input type="hidden" id="hid-kode'+i+'"  name="hid_kode_kontraktor[]"  class="form-control detail" value="'+row.kode_kontraktor+'" '+disabled+'>'
                                +'</td>'
                                +'<td class="bottom">'
                                    +'<input id="input-nama'+i+'" name="nama_kontraktor[]" class="form-control detail" value="'+row.nama_kontraktor+'" '+disabled+'> '
                                +'</td>'
                                +'<td class="bottom">'
                                    +'<input id="input-pic'+i+'" name="pic[]" class="form-control detail" value="'+row.nama_pic+'" '+disabled+'> '
                                +'</td>'                              
                            +'</tr>'
                            +'<tr>'
                                +'<td class="top bottom">&nbsp;</td>'
                                +'<td class="top bottom">&nbsp;</td>'
                                +'<td class="top bottom">&nbsp;</td>'
                                +'<td class="top bottom">'
                                    +'<input id="input-alamat1-'+i+'" name="alamat1[]" class="form-control detail" value="'+row.alamat_1+'" '+disabled+'>'
                                +'</td>'
                                +'<td class="top bottom">&nbsp;</td>'
                            +'</tr>'
                            +'<tr>'
                                +'<td class="top bottom">&nbsp;</td>'
                                +'<td class="top bottom">&nbsp;</td>'
                                +'<td class="top bottom">&nbsp;</td>'
                                +'<td class="top bottom">'
                                    +'<input id="input-alamat'+i+'-0" name="alamat2[]" class="form-control detail" value="'+row.alamat_2+'" '+disabled+'>'
                                +'</td>'
                                +'<td class="top bottom">&nbsp;</td>'
                            +'</tr>'
                            +'<tr>'
                                +'<td class="top">&nbsp;</td>'
                                +'<td class="top">&nbsp;</td>'
                                +'<td class="top"><b>Telp :</b></td>'
                                +'<td class="top bottom">'
                                    +'<input id="input-telpon-'+i+'" name="telpon[]" class="form-control detail" value="'+row.telpon+'" '+disabled+'>'
                                +'</td>'
                                +'<td class="top">&nbsp;</td>'
                            +'</tr>'
							+'<tr>'
                              +'<td class="top bottom">&nbsp;</td>'
                               +'<td class="top">&nbsp;</td>'
                               +'<td class="top"><b>Norek :</b></td>'
                                +'<td class="top bottom ">'
                                    +'<input id="input-norek-'+i+'" name="norek[]" class="form-control detail" value="'+row.no_rekening+'" '+disabled+' >'
                                
                                +'</td>'
                               +' <td class="top"><span class="top bottom ">'
							   +'<p align="left" style="float:left; font-weight:bold">A.n &nbsp;&nbsp;</p>' 
                                 +' <input id="input-an-'+i+'" name="input_an[]" class="form-control detail" style="width:80%;" value="'+row.nama_rekening+'" '+disabled+' />'
                               +' </span></td>'
                            +'</tr>'
							);
                });  
                //loadNumber();
                loadDelimiter();

                // len = $('#fixed-table tr:last').attr('id');           
                // if (typeof len == 'undefined' ){
                //     len = -1;
                // }
                var len = $('input[id^="input-kode-kontraktor"]').length;     
                var jum = parseInt(len);
                $('#jml').html('Jumlah Baris :'+jum);
 
            }
          $(".backdrop2").css("display","none");
          $(".modals2").css("display","none");            
            
        }
    }); 

}