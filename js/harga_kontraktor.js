$(document).ready(function() {  
    $(document).on('change',"input[id^='input-site'],input[id^='input-kode-kontraktor'],input[id^='input-dept']" ,function() {
        var site_id = $("#input-site-id").val();
        if (typeof site_id === "undefined" || site_id.length == 0) {
             //jAlert('Site belum diisi!','warning');
            return false;
        }
        var kode_kontraktor = $("#input-kode-kontraktor").val();
        if (typeof kode_kontraktor === "undefined" || kode_kontraktor.length == 0) {
            // jAlert('Kode kontraktor belum diisi!','warning');
            return false;
        }
        var dept = $("#input-dept").val();
        if (typeof dept === "undefined" || dept.length == 0) {
             //jAlert('Departemen belum diisi!','warning');
            return false;
        }
        loadData(site_id,kode_kontraktor,dept);       
    });

    $('#cetak-action').click(function() {
        var site_id = $("#input-site-id").val();
        var kode_kontraktor = $("#input-kode-kontraktor").val();
        var dept = $("#input-dept").val();
        var url = $("#urlCetak").val(); 
        var url = url+'/'+site_id+'/'+kode_kontraktor+'/'+dept;
        window.open(url);  
    });


    $( "#btn-add-row" ).click(function() {
       // / debugger; firman
        len = $('#fixed-table tr:last').attr('id');           

       // if (typeof len == 'undefined'){
        //   var i = 0;     
        //   var baris= 0;
        // }else{
           //var i = parseInt(len) + 1;    
           var baris = $('input[id^="input-kode-activity"]').length;
		   var i = parseInt(baris); 
        //}
        

        $('#tbl-input-row').append(' <tr id="'+i+'">'
                                +'<td class="bottom">'
                                    +'<input id="chk-box'+i+'" type="checkbox" />'
                                +'</td>'
                                +'<td class="bottom"> '
                                    +'<button id="btn-sync-a'+i+'" type="button" class="btn btn-sync btn-sm detail" act="setup">'
                                        +'<p id="sync-a'+i+'" class="fa  fa-rotate-right" style="margin:0 0 0px;"></p>'
                                        +'<p id="de-sync-a'+i+'" class="fa  fa-refresh" style="margin:0 0 0px;display:none;" ></p>'
                                    +'</button>'
                                +'</td>'
                                +'<td>'
                                    +'<div class="input-group custom-search-form">'
                                        +'<input id="input-kode-activity'+i+'"  name="kode_activity[]"  class="form-control detail activity">'
                                        +'<input type="hidden" id="hid-activity'+i+'"  name="hid_kode_activity[]"  class="form-control detail">'
                                        +'<span class="input-group-btn">'
                                            +'<button id="btn-kode-activity" class="btn detail btn-default" type="button" >'
                                                +'<i class="fa fa-chevron-down"></i>'
                                            +'</button>'
                                        +'</span>'
                                    +'</div>'                                +'</td>'
                                +'<td>'
                                    +'<input id="input-nama-activity'+i+'" name="nama_activity[]" class="form-control detail" style="width:600px"> '
                                +'</td>'
                                +'<td>'
                                    +'<input id="input-harga'+i+'" name="harga[]" class="form-control detail currency2" style="text-align:right;" > '
                                +'</td>'                                
                                +'</tr>');
            var jum = parseInt(baris)+1;
            $('#jml').html('Jumlah Baris :'+jum);

            loadDelimiter();
         $('.dataTables_scrollBody').scrollTop(99999999);
    });

});
function loadData(kode_pt,kode_kontraktor,dept){
	var url = $("#urlLoad").val(); 
	var param = "kode_pt="+kode_pt+"&kode_kontraktor="+kode_kontraktor+"&dept="+dept;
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
                    
            
                 	var harga = row.harga;
                    if (isNaN(harga) == 'true'){
                        var harga ='0'; 
                    }
                    $('#tbl-input-row').append(' <tr id="'+i+'">'
                                +'<td class="bottom">'
                                    +'<input id="chk-box'+i+'" type="checkbox" />'
                                +'</td>'
                                +'<td class="bottom"> '
                                    +'<button id="btn-sync-a'+i+'" type="button" class="btn btn-sync btn-sm detail" act="setup" '+color+' '+disabled+'>'
                                        +'<p id="sync-a'+i+'" class="fa  fa-rotate-right" style="margin:0 0 0px;'+sync+'"></p>'
                                        +'<p id="de-sync-a'+i+'" class="fa  fa-refresh" style="margin:0 0 0px;display:none;'+de_sync+'" ></p>'
                                    +'</button>'
                                +'</td>'
                                +'<td>'
                                    +'<div class="input-group custom-search-form">'
                                        +'<input id="input-kode-activity'+i+'"  name="kode_activity[]"  class="form-control detail activity" value="'+row.kode_activity+'" '+disabled+'>'
                                        +'<input type="hidden" id="hid-activity'+i+'"  name="hid_kode_activity[]"  class="form-control detail" value="'+row.kode_activity+'" '+disabled+'>'
                                        +'<span class="input-group-btn">'
                                            +'<button id="btn-kode-activity" class="btn detail btn-default" type="button" '+disabled+'>'
                                                +'<i class="fa fa-chevron-down"></i>'
                                            +'</button>'
                                        +'</span>'
                                    +'</div>'
                                +'</td>'
                                +'<td>'
                                    +'<input id="input-nama-activity'+i+'" name="nama_activity[]" class="form-control detail " value="'+row.nama_activity+'" '+disabled+' style="width:600px"> '
                                +'</td>'
                                +'<td>'
                                    +'<input id="input-harga'+i+'" name="harga[]" class="form-control detail currency2" style="text-align:right" value="'+row.harga+'" '+disabled+'> '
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