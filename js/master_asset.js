$(document).ready(function() {
    loadDelimiter();
    loadDate();
 	$('input[id^="input-"]').on('change',function() {
 		var site = $("#input-site-id").val();
 		var dept = $("#input-dept-id").val();
 		var jenis = $("#input-jenis-id").val();
 		if ((site != '') && (dept !='') && (jenis != '')){
 			loadData(site,dept,jenis);
 		}
 	});

  
  //genereate barkode berdasarkan kode
  //genereate barkode berdasarkan kode
    $(document).on('change',"input[id^='input-kode']" ,function() {
        var list = new Array();
        $("input[id^='input-kode']").not(this).each(function() {
            var param = $(this).val();
            list.push(param);
        });

        if(jQuery.inArray($(this).val(),list) != -1){
            jAlert('Kode sudah dipakai!','Warning');
            $(this).val('');
            return false;
        }else{
           var index = $(this).closest('tr').index();
           var dept = $("#input-dept-id").val();
           var jenis = $("#input-jenis-id").val();
           var site = $("#input-site-id").val();
           var nomor = $(this).val();
           var barcode = $("#input-barcode"+index).val();
           if (barcode == ''){
                 $("#input-barcode"+index).val(jeni+nomor);   
           }      
        }          
       
    });

    $(document).on('change',"input[id^='input-barcode']" ,function() {
        var list = new Array();
        $("input[id^='input-barcode']").not(this).each(function() {
            var param = $(this).val();
            list.push(param);
        });

        if(jQuery.inArray($(this).val(),list) != -1){
            jAlert('Kode sudah dipakai!','Warning');
            $(this).val('');
            return false;
        }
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
                                  +'<input id="chk-box'+i+'" type="checkbox" />'
                              +'</td>'
                              +'<td class="bottom"> '
                                  +'<button id="btn-sync-a'+i+'" type="button" class="btn btn-sync btn-sm detail " act="setup">'
                                      +'<p id="sync-a'+i+'" class="fa  fa-rotate-right" style="margin:0 0 0px;"></p>'
                                      +'<p id="de-sync-a'+i+'" class="fa  fa-refresh" style="margin:0 0 0px;display:none;" ></p>'
                                  +'</button>'
                              +'</td>'
                              +'<td>'
                                  +'<input id="input-barcode'+i+'"  name="barcode[]"  class="form-control detail" style="width:150px;" value="">'
                                  +'<input type="hidden" id="hid-barcode'+i+'"  name="hid_barcode[]"  class="form-control detail" style="width:150px;" value="">'
                              +'</td>'
                              +'<td>'
                                  +'<input id="input-kode'+i+'" name="kode[]" class="form-control detail number" style="width:75px;" value="">'
                              +'</td>'
                               +'<td>'
                                +'<div class="input-group custom-search-form">'
                                    +'<input id="input-account'+i+'"  name="account[]"  class="form-control detail account" style="cursor:pointer !important;width:150px;text-align:center;" >'
                                    +'<span class="input-group-btn">'
                                        +'<button id="btn-account'+i+'" class="btn btn-default detail" type="button" >'
                                            +'<i class="fa fa-chevron-down"></i>'
                                        +'</button>'
                                    +'</span>'
                                +'</div>'
                              +'</td>'
                              +'<td>'
                               +'<input id="input-desc'+i+'" readonly="readonly" name="desc[]"  class="form-control detail" style="cursor:pointer !important;width:500px;" '
                              +'</td>'
                              +'<td>'
                                 +'<input id="input-spesifikasi'+i+'" name="spesifikasi[]" class="form-control detail" style="width:400px;" value="">'
                              +'</td>'
                              +'<td>'
                                 +'<input id="input-merek'+i+'" name="merek[]" class="form-control detail" style="width:300px;" value="">'
                              +'</td>'
                              +'<td>'
                                 +'<input id="input-rangka'+i+'" name="rangka[]" class="form-control detail" style="width:150px;" value="">'
                              +'</td>'
                              +'<td>'
                                 +'<input id="input-mesin'+i+'" name="mesin[]" class="form-control detail" style="width:150px;" value="">'
                              +'</td>'
                              +'<td>'
                                +' <input id="input-warna'+i+'" name="warna[]" class="form-control detail" style="width:150px;" value="">'
                              +'</td>'
                              +'<td>'
                                 +'<input id="input-polisi'+i+'" name="polisi[]" class="form-control detail" style="width:150px;" value="">'
                              +'</td>'
                              +'<td>'
                                 +'<input id="input-referensi'+i+'" name="referensi[]" class="form-control detail" style="width:150px; value="">'
                              +'</td>'
                              +'<td>'
                                 +'<input id="input-supplier'+i+'" name="supplier[]" class="form-control detail" style="cursor:pointer !important;width:150px;" value="">'
                              +'</td>'
                              +'<td>'
                                 +'<input id="input-tgl_beli'+i+'" name="tgl_beli[]" class="form-control detail date" style="width:150px;" value="">'
                              +'</td>'
                              +'<td>'
                                 +'<input id="input-tgl_tempo'+i+'" name="tgl_tempo[]" class="form-control detail date" style="width:150px;" value="">'
                              +'</td>'
                              +'<td>'
                                +' <input id="input-pcs'+i+'" name="pcs[]" class="form-control detail" style="width:75px;" value="">'
                              +'</td>'
                              +'<td>'
                               +'  <input id="input-nilai_asset'+i+'" name="nilai_asset[]" class="form-control detail currency" style="width:150px;" value="0">'
                              +'</td>'
                              +'<td>'
                                 +'<input id="input-pic_asset'+i+'" name="pic_asset[]" class="form-control detail" style="cursor:pointer !important;width:100px;" value="">'
                              +'</td>'
                              +'<td>'
                                 +'<input id="input-status'+i+'" name="status[]" class="form-control detail" style="cursor:pointer !important;width:50px;" value="">'
                              +'</td>'
                              +'<td>'
                                 +'<input id="input-lokasi'+i+'" name="lokasi[]" class="form-control detail" style="cursor:pointer !important;width:100px;" value="">'
                              +'</td>'
                          +'</tr>');
          var jum = parseInt(baris)+1;
          $('#jml').html('Jumlah Baris :'+jum);
          loadDelimiter();
          loadDate();

       $('.dataTables_scrollBody').scrollTop(99999999);
  });
  
  
    $('#cetak-action').click(function() {
      // alert('asd');
      // if($("p[id^='sync-a']").is(':visible'))
      // {
      //     alert('Simpan master barang inventory terlebih dahulu...!');
      //     return false;
  
      // }else{
          var site = $('#input-site-id').val();
          var dept = $('#input-dept-id').val();
          var jenis = $('#input-jenis-id').val();
          
          var url =$("#urlCetak").val();
         
          var url = url+'/'+site+'/'+dept+'/'+jenis;
          window.open(url);
      //}
  });

});

function loadData(site,dept,jenis){
	$(".backdrop2").css("display","block");
    $(".modals2").css("display","block");
 	//alert('change detected');
 	var url = $("#urlLoad").val();

 	$.ajax({ // ajax call starts
        url: url +'/'+site+'/'+dept+'/'+jenis, // JQuery loads serverside.php
        dataType: 'json', // Choosing a JSON datatype
        data: null,
        success: function(data) // Variable data contains the data we get from serverside
        { 
            var dor     =   new Array;
            var n = data.data.length;  
            $('#tbl-input-row').html('');  
            if (n > 0){      
                
              var html = "";
              var key='show';
              $.each(data.data, function(i,row){

              	var flag = row.flag;
              	if (flag == '2'){
              		var sync 	= "display:none;";
              		var de_sync = "display:block;";	
              		var color 	= "style='background-color:#009900'";    
                  var disabled = "disabled";          		
              	}else{
              		var sync 	= "display:block;";
              		var de_sync = "display:none;";
              		var color 	= "style='background-color:#CC0000'";     
                  var disabled = "";         		
              	}
              	
              	if (flag == '1'){
              		key='hide';
              	}
              	 if (row.nama_perkiraan != '' && row.nama_perkiraan != 'null' && row.nama_perkiraan != null){
                        nama_perkiraan = $.trim(row.nama_perkiraan);
                    }else{
                        nama_perkiraan='';
                    }
                  $('#tbl-input-row').append('<tr id="'+i+'">'
                                  +'<td class="bottom">'
                                      +'<input id="chk-box'+i+'" type="checkbox" />'
                                  +'</td>'
                                  +'<td class="bottom"> '
                                      +'<button id="btn-sync-a'+i+'" type="button" class="btn btn-sync btn-sm detail " '+color+' '+disabled+' act="setup">'
                                          +'<p id="sync-a'+i+'" class="fa  fa-rotate-right" style="margin:0 0 0px;'+sync+'"></p>'
                                          +'<p id="de-sync-a'+i+'" class="fa  fa-refresh" style="margin:0 0 0px;display:none;'+de_sync+';" ></p>'
                                      +'</button>'
                                  +'</td>'
                                  +'<td>'
                                      +'<input id="input-barcode'+i+'"  name="barcode[]"  class="form-control detail" style="width:150px;" value="'+row.kode_barcode+'" '+disabled+'>'
                                      +'<input type="hidden" id="hid-barcode'+i+'"  name="hid_barcode[]"  class="form-control detail" style="width:150px;" value="'+row.kode_barcode+'" '+disabled+'>'
                                  +'</td>'
                                  +'<td>'
                                      +'<input id="input-kode'+i+'" name="kode[]" class="form-control detail number" style="width:75px;" value="'+row.kode_barang+'" '+disabled+'>'
                                  +'</td>'
                                  +'<td>'
                                  +'<div class="input-group custom-search-form">'
                                      +'<input id="input-account'+i+'"  name="account[]"  class="form-control account detail " style="cursor:pointer !important;width:150px;text-align:center;" value="'+row.kode_perkiraan+'" '+disabled+'>'
                                      +'<span class="input-group-btn">'
                                          +'<button id="btn-account'+i+'" class="btn btn-default detail" type="button" '+disabled+'>'
                                              +'<i class="fa fa-chevron-down"></i>'
                                          +'</button>'
                                      +'</span>'
                                  +'</div>' 
                                  +'</td>'
                                  +'<td>'
                                    +'<input id="input-desc'+i+'" readonly="readonly" name="desc[]"  class="form-control detail" style="cursor:pointer !important;width:500px;" value="'+nama_perkiraan+'">'
                                  +'</td>'
                                  +'<td>'
                                     +'<input id="input-spesifikasi'+i+'" name="spesifikasi[]" class="form-control detail" style="width:400px;" value="'+row.nama_barang+'" '+disabled+'>'
                                  +'</td>'
                                  +'<td>'
                                     +'<input id="input-merek'+i+'" name="merek[]" class="form-control detail" style="width:300px;" value="'+row.merek+'" '+disabled+'>'
                                  +'</td>'
                                  +'<td>'
                                     +'<input id="input-rangka'+i+'" name="rangka[]" class="form-control detail" style="width:150px;" value="'+row.no_rangka+'" '+disabled+'>'
                                  +'</td>'
                                  +'<td>'
                                     +'<input id="input-mesin'+i+'" name="mesin[]" class="form-control detail" style="width:150px;" value="'+row.no_mesin+'" '+disabled+'>'
                                  +'</td>'
                                  +'<td>'
                                    +' <input id="input-warna'+i+'" name="warna[]" class="form-control detail" style="width:150px;" value="'+row.warna+'" '+disabled+'>'
                                  +'</td>'
                                  +'<td>'
                                     +'<input id="input-polisi'+i+'" name="polisi[]" class="form-control detail" style="width:150px;" value="'+row.no_polisi+'" '+disabled+'>'
                                  +'</td>'
                                  +'<td>'
                                     +'<input id="input-referensi'+i+'" name="referensi[]" class="form-control detail" style="width:150px;" value="'+row.no_referensi+'" '+disabled+'>'
                                  +'</td>'
                                  +'<td>'
                                     +'<input id="input-supplier'+i+'" name="supplier[]" class="form-control detail" style="cursor:pointer !important;width:150px;" value="'+row.kode_suplier+'" '+disabled+'>'
                                  +'</td>'
                                  +'<td>'
                                     +'<input id="input-tgl_beli'+i+'" name="tgl_beli[]" class="form-control detail date" style="width:150px;" value="'+row.tgl_beli+'" '+disabled+'>'
                                  +'</td>'
                                  +'<td>'
                                     +'<input id="input-tgl_tempo'+i+'" name="tgl_tempo[]" class="form-control detail date" style="width:150px;" value="'+row.tgl_tempo+'" '+disabled+'>'
                                  +'</td>'
                                  +'<td>'
                                    +' <input id="input-pcs'+i+'" name="pcs[]" class="form-control detail" style="width:75px;" value="'+row.satuan+'" '+disabled+'>'
                                  +'</td>'
                                  +'<td>'
                                   +'  <input id="input-nilai_asset'+i+'" name="nilai_asset[]" class="form-control detail currency" style="width:150px;" value="'+row.harga_asset+'" '+disabled+'>'
                                  +'</td>'
                                  +'<td>'
                                     +'<input id="input-pic_asset'+i+'" name="pic_asset[]" class="form-control detail" style="cursor:pointer !important;width:100px;" value="'+row.npk_pic+'" '+disabled+'>'
                                  +'</td>'
                                  +'<td>'
                                     +'<input id="input-status'+i+'" name="status[]" class="form-control detail" style="cursor:pointer !important;width:50px;" value="'+row.status_asset+'" '+disabled+'>'
                                  +'</td>'
                                  +'<td>'
                                     +'<input id="input-lokasi'+i+'" name="lokasi[]" class="form-control detail" style="cursor:pointer !important;width:100px;" value="'+row.lokasi+'" '+disabled+'>'
                                  +'</td>'
                              +'</tr>');
              });  

        			
  			     len = $('#fixed-table tr:last').attr('id');           
              if (typeof len == 'undefined' ){
                  len = -1;
              }
              var jum = parseInt(len)+1;
              $('#jml').html('Jumlah Baris :'+jum);

                     
              loadDelimiter();
          }   
          $(".backdrop2").css("display","none");
          $(".modals2").css("display","none");      
        }
    }); 

}

