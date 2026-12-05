$(document).ready(function() {
    loadNumber();
    $(document).on('change', 'input[id^="check-asset"]' ,function() {       
        if(this.checked) {
            $(this).closest('tr').find('input[id^="chck_asset"]').val('t');
        }else{
            $(this).closest('tr').find('input[id^="chck_asset"]').val('f');

        }       
    });
 	$('input[id^="input-"]').on('change',function() {
 		var site = $("#input-site-id").val();
 		var dept = $("#input-dept-id").val();
 		var jenis = $("#input-jenis-id").val();
 		if ((site != '') && (dept !='') && (jenis != '')){
 			loadData(site,dept,jenis);
 		}
 	});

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
                 $("#input-barcode"+index).val(jenis+nomor);   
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

    //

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
                            +'<input type="hidden" id="input-stok'+i+'" name="stok[]" class="form-control  detail" readonly  style="width:125px;text-align:right" value="0">'
                            +'<input type="hidden" id="input-hpp'+i+'" name="harga_pokok[]" readonly class="form-control currency detail" style="width:125px;text-align:right" value="0">'
                   +' </td>'
                    +'<td class="bottom"> '
                        +'<button id="btn-sync-a'+i+'" type="button" class="btn btn-sync btn-sm detail" act="setup">'
                            +'<p id="sync-a'+i+'" class="fa  fa-rotate-right" style="margin:0 0 0px;"></p>'
                            +'<p id="de-sync-a'+i+'" class="fa  fa-refresh" style="margin:0 0 0px;display:none;" ></p>'
                        +'</button>'
                    +'</td>'
                    +'<td>'
                        +'<input id="input-barcode'+i+'"  name="barcode[]"  class="form-control detail" style="width:150px;" value="">'
                        +'<input type="hidden" id="hid-barcode'+i+'"  name="hid_barcode[]"  class="form-control detail" style="width:150px;" value="">'
                    +'</td>'
                    +'<td>'
                        +'<input id="input-kode'+i+'" name="kode[]" class="form-control detail" style="width:150px;" value="">'
                    +'</td>'
                     +'<td>'
                        +'<div class="input-group custom-search-form">'
                            +'<input id="input-account'+i+'"  name="account[]"  class="form-control detail " style="cursor:pointer !important;width:150px;text-align:center;" >'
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
                       +'<input id="input-nama'+i+'" name="nama[]" class="form-control detail" style="width:450px;" value="">'
                    +'</td>'
                    +'    <td>'
                    +'            <div class="input-group custom-search-form">'
                    +'                <input class="primary-key form-control width-100 detail" id="input-pcs'+i+'" name="pcs[]" readonly="readonly">'
                    +'                <span class="input-group-btn">'
                    +'                    <button id="btn-satuan'+i+'" class="btn btn-default btn-modal detail" type="button" label="LIST SATUAN" attr-required="" attr-coloumn="satuan" attr-table="satuan" attr-target="list_satuan'+i+'">'
                    +'                        <i class="fa fa-chevron-down"></i>'
                    +'                    </button>'
                    +'                </span>'
                    +'            </div> '                                  
                    +'        </td>'
                    +'   <td>'
                    +'      <input id="check-asset'+i+'" type="checkbox"  class="detail"  />'
                    +'       <input id="chck_asset'+i+'" name="asset[]" value="f" style="display:none;"/>'
                    +'   </td> '
                +'</tr>');
            var jum = parseInt(baris)+1;
            $('#jml').html('Jumlah Baris :'+jum);
            loadDelimiter();

         $('.dataTables_scrollBody').scrollTop(99999999);
    });
    
    
      $('#cetak-action').click(function() {

        if($("p[id^='sync-a']").is(':visible'))
        {
            alert('Simpan master barang inventory terlebih dahulu...!');
            return false;
    
        }else{
            var site = $('#input-site-id').val();
            var dept = $('#input-dept-id').val();
            var jenis = $('#input-jenis-id').val();
            
            var url =$("#urlCetak").val();
           
            var url = url+'/'+site+'/'+dept+'/'+jenis;
            window.open(url);
        }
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

                     if(row.is_master_asset=='t'){
                        checked_asset = 'checked';
                    }else{
                         checked_asset ='';
                    }
                	 
                    $('#tbl-input-row').append('<tr id="'+i+'">'
                        +'<td class="bottom">'
                            +'<input id="chk-box'+i+'" type="checkbox" />'
                            +'<input type="hidden" id="input-stok'+i+'" name="stok[]" class="form-control  detail" readonly  style="width:125px;text-align:right" value="'+row.harga_pokok+'">'
                            +'<input type="hidden" id="input-hpp'+i+'" name="harga_pokok[]" readonly class="form-control currency detail" style="width:125px;text-align:right" value="'+row.stok_akhir+'">'
                       +' </td>'
                        +'<td class="bottom"> '
                            +'<button id="btn-sync-a'+i+'" type="button" class="btn btn-sync btn-sm detail" '+color+' '+disabled+' act="setup">'
                                +'<p id="sync-a'+i+'" class="fa  fa-rotate-right" style="margin:0 0 0px;'+sync+'"></p>'
                                +'<p id="de-sync-a'+i+'" class="fa  fa-refresh" style="margin:0 0 0px;'+de_sync+';" ></p>'
                            +'</button>'
                        +'</td>'
                        +'<td>'
                            +'<input id="input-barcode'+i+'"  name="barcode[]"  class="form-control detail" style="width:150px;" value="'+row.kode_barcode+'" '+disabled+'>'
                            +'<input type="hidden" id="hid-barcode'+i+'"  name="hid_barcode[]"  class="form-control detail" style="width:150px;" value="'+row.kode_barcode+'" '+disabled+'>'
                        +'</td>'
                        +'<td>'
                            +'<input id="input-kode'+i+'" name="kode[]" class="form-control detail" style="width:150px;" value="'+row.kode_barang+'" '+disabled+'>'
                        +'</td>'
                        +'<td>'
                            +'<div class="input-group custom-search-form">'
                                +'<input id="input-account'+i+'"  name="account[]"  class="form-control  detail " style="cursor:pointer !important;width:150px;text-align:center;" value="'+row.kode_perkiraan+'" '+disabled+'>'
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
                           +'<input id="input-nama'+i+'" name="nama[]" class="form-control detail" style="width:450px;" value="'+row.nama_barang+'" '+disabled+'>'
                        +'</td>'
                        +'    <td>'
                        +'            <div class="input-group custom-search-form">'
                        +'                <input class="primary-key form-control width-100 detail" id="input-pcs'+i+'" name="pcs[]" readonly="readonly" value="'+row.satuan+'">'
                        +'                <span class="input-group-btn">'
                        +'                    <button id="btn-satuan'+i+'" class="btn btn-default btn-modal detail" type="button" '+disabled+'  label="LIST SATUAN" attr-required="" attr-coloumn="satuan" attr-table="satuan" attr-target="list_satuan'+i+'">'
                        +'                        <i class="fa fa-chevron-down"></i>'
                        +'                    </button>'
                        +'                </span>'
                        +'            </div> '                                  
                        +'        </td>'
                        +'   <td>'
                        +'      <input id="check-asset'+i+'" type="checkbox"  class="detail"  '+checked_asset+' '+disabled+' />'
                        +'       <input id="chck_asset'+i+'" name="asset[]" value="'+row.is_master_asset+'" style="display:none;"/>'
                        +'   </td> '
                    +'</tr>');
                });  
    	
    			len = $('#fixed-table tr:last').attr('id');           
                if (typeof len == 'undefined' ){
                    len = -1;
                }
                loadDelimiter();
                var jum = parseInt(len)+1;
                $('#jml').html('Jumlah Baris :'+jum);
            }
            $(".backdrop2").css("display","none");
         	$(".modals2").css("display","none");            
            
        }
    }); 

}