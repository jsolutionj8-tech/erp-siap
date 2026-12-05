$(document).ready(function() {	
    loadDelimiter();
    loadDate();

	$(document).on('change',"input[id^='input-jenis']" ,function() {
	    var site_id = $("#input-site-id").val();
        var jenis  = $("#input-jenis-id").val(); 

        loadData(site_id,jenis);  
		
	});

    $(document).on('change',"input[id^='input-site']" ,function() {
        var site_id = $("#input-site-id").val();
        var jenis  = $("#input-jenis-id").val(); 
        if (jenis != ''){            
            loadData(site_id,jenis);  
        }
        
    });

    // posting
    $("#btnTambahkan").on("click", function() {
        var site_id = $("#input-site-id").val();
        var confirms = confirm('Apakah anda yakin akan menambahkan jurnal otomatis ke seluruh PT?');
        if (confirms) {  
            EnabledDetail();
            enabledHeading();      
            $('#selectedRow').val('-1');
            $('.form-submit').trigger('submit',['returnHid','submit','tkspt']); 
        }else{
            return false;
        }
    
    });

    // reverse
    $("#btnReverse").on("click", function() {
               
    });

    $('#cetak-action').click(function() {
        var site_id = $("#input-site-id").val();
        var url = $("#urlCetak").val(); 
        var url = url+'/'+site_id;
        window.open(url);  
    });

    // tombol tambah baris
   $( "#btn-add-row" ).click(function() {

  
      //  debugger;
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
                                +'<input id="chk-box'+i+'" type="checkbox" class="detail" />'
                            +'</td>'
                            +'<td class="bottom"> '
                               +' <button id="btn-sync-a'+i+'" type="button" class="btn btn-sync btn-sm detail" act="setup">'
                                    +'<p id="sync-a'+i+'" class="fa  fa-rotate-right" style="margin:0 0 0px;"></p>'
                                    +'<p id="de-sync-a'+i+'" class="fa  fa-refresh" style="margin:0 0 0px;display:none;" ></p>'
                                +'</button>'
                            +'</td>'
                            +'<td>'
                               +' <input id="input-lokasi'+i+'" name="lokasi[]" class="form-control detail " style="width:50px;" readonly="readonly" value="101">'
                            +'</td>'
                            +'<td>'
                                +'<div class="input-group custom-search-form">'
                                        +'<input id="input-account'+i+'"  name="kode_perkiraan[]"  class="form-control detail account" style="width:150px;cursor: pointer !important;" >'
                                        +'<input type="hidden" id="hid-account'+i+'"  name="hid_kode_perkiraan[]"  class="form-control detail" style="width:150px;" >'
                                        +'<span class="input-group-btn">'
                                            +'<button id="btn-account'+i+'" class="btn btn-default" type="button" >'
                                               +' <i class="fa fa-chevron-down"></i>'
                                            +'</button>'
                                        +'</span>'
                                    +'</div>' 
                            +'</td>'
                            +'<td>'
                                +'<input id="input-desc'+i+'" name="description[]" class="form-control detail " style="width:450px;" readonly="readonly" > '
                            +'</td>'
                            +'<td>'
                                +'<div class="input-group custom-search-form">'
                                        +'<input id="input-kode-aktv'+i+'" name="kode_aktivitas[]" class="form-control detail activity" style="width:120px;cursor: pointer !important;">'
                                        +'<span class="input-group-btn">'
                                            +'<button id="btn-kode-aktv'+i+'" class="btn btn-default" type="button" >'
                                                +'<i class="fa fa-chevron-down"></i>'
                                            +'</button>'
                                        +'</span>'
                                    +'</div>'
                            +'</td>'
                            +'<td>'
                                +'<input id="input-sts'+i+'" name="status[]" class="form-control detail " style="width:50px;"  value="D">'
                            +'</td>'
                            +'<td>'
                               +' <input id="input-kel'+i+'" name="kel[]" class="form-control detail " style="width:50px;" >'
                            +'</td>'
                            +'<td>'
                                +'<input id="input-jurnal'+i+'" name="jurnal[]" class="form-control detail " style="width:150px;" >'
                            +'</td>'
                            
                        +'</tr>');
      var jum = parseInt(baris)+1;
      $('#jml').html('Jumlah Baris :'+jum);
      loadDelimiter();
      loadDate();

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
            $('#tbl-input-row').html('');    
            var dor     =   new Array;
            var n = data.data.length;   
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
                                    +'<input id="chk-box'+i+'" type="checkbox" class="detail" />'
                                +'</td>'
                                +'<td class="bottom"> '
                                   +' <button id="btn-sync-a'+i+'" type="button" class="btn btn-sync btn-sm detail" '+color+' '+disabled+' act="setup">'
                                        +'<p id="sync-a'+i+'" class="fa  fa-rotate-right" style="margin:0 0 0px;'+sync+'"></p>'
                                        +'<p id="de-sync-a'+i+'" class="fa  fa-refresh" style="margin:0 0 0px;'+de_sync+'" ></p>'
                                    +'</button>'
                                +'</td>'
                                +'<td>'
                                   +' <input id="input-lokasi'+i+'" name="lokasi[]" class="form-control detail " style="width:50px;" readonly="readonly" value="'+row.lokasi+'" '+disabled+'>'
                                +'</td>'
                                +'<td>'
                                    +'<div class="input-group custom-search-form">'
                                         +'<input id="input-account'+i+'"  name="kode_perkiraan[]"  class="form-control detail account" style="width:150px;cursor: pointer ;" value="'+row.kode_perkiraan+'" '+disabled+'>'
                                    +'<input type="hidden" id="hid-account'+i+'"  name="hid_kode_perkiraan[]"  class="form-control detail" style="width:150px;" value="'+row.kode_perkiraan+'" '+disabled+'>'

                                        +'<span class="input-group-btn">'
                                            +'<button id="btn-account'+i+'" class="btn btn-default" type="button" >'
                                               +' <i class="fa fa-chevron-down"></i>'
                                            +'</button>'
                                        +'</span>'
                                    +'</div>' 
                                +'</td>'
                                +'<td>'
                                    +'<input id="input-desc'+i+'" name="description[]" class="form-control detail " style="width:450px;" readonly="readonly" value="'+$.trim(row.nama_perkiraan)+'" '+disabled+'> '
                                +'</td>'
                                +'<td>'
                                    
                                     +'<div class="input-group custom-search-form">'
                                        +'<input id="input-kode-aktv'+i+'" name="kode_aktivitas[]" class="form-control detail activity" style="cursor: pointer;width:120px;" value="'+row.kode_activity+'" '+disabled+'>'
                                        +'<span class="input-group-btn">'
                                            +'<button id="btn-kode-aktv'+i+'" class="btn btn-default" type="button" >'
                                                +'<i class="fa fa-chevron-down"></i>'
                                            +'</button>'
                                        +'</span>'
                                    +'</div>'
                                +'</td>'
                                +'<td>'
                                    +'<input id="input-sts'+i+'" name="status[]" class="form-control detail " style="width:50px;"  value="'+row.sts+'" '+disabled+'>'
                                +'</td>'
                                +'<td>'
                                   +' <input id="input-kel'+i+'" name="kel[]" class="form-control detail " style="width:50px;" value="'+row.kel+'" '+disabled+'>'
                                +'</td>'
                                +'<td>'
                                    +'<input id="input-jurnal'+i+'" name="jurnal[]" class="form-control detail " style="width:150px;" value="'+row.jurnal+'" '+disabled+'>'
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
    
    