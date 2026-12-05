$(document).ready(function() {
     loadDelimiter();
     loadDate();

     $(document).on('change',"#input-spb-id,#input-site-id" ,function() {

        var url = $("#urlAuth").val();
        var domisili =  $('input[id^="domisili"]:checked').val();
        var site =  $("#input-site-id").val();

        if (domisili !== '' && site !=''){ 
            param = "kode_pt="+site+"&domisili="+domisili;
            $.ajax({ // ajax call starts
                url: url, // JQuery loads serverside.php
                dataType: 'json', // Choosing a JSON datatype
                data: param,
                type:'POST',
                success: function(data) // Variable data contains the data we get from serverside
                { 
                    $("#nama_ktu").html('');
                    $("#nama_gudang").html('');
                    $("#input-dibuat-id").val('');
                    $("#input-setuju-id").val('');
                    var dor     =   new Array;
                    var n       = data.data.length;
                    var zero2   = new Padder(3);
                    if (n != 0) {
                        $.each(data.data, function(i,row){
                            $("#nama_ktu").html(row.nama_ktu);
                            $("#nama_gudang").html(row.nama_gudang);
                            $("#input-dibuat-id").val(row.npk_ktu);
                            $("#input-setuju-id").val(row.npk_gudang);
                        });
                    }
                }
                });
        }
    });
    $(document).on('change',"input[id^='input-site-id']" ,function() {
       var site_id = $('#input-site-id').val();
       var url = $("#urlPeriode").val();
       param = "site-id="+site_id;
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
                if (n != 0) {
                    $.each(data.data, function(i,row){
                        $("#input-year-id-periode").val(row.tahun);
                        $("#input-month-id-periode").val(row.bulan);
                    });
                }
            }
            });
    });
   $("#input-site-id").change();
   $(document).on('focusout',"input[id^='input-qty']" ,function() {
       var max = $(this).attr('max');
       max =max.replace(/\./g, '');
       
       var value = $(this).val();
       value =value.replace(/\./g, '');
       
       var index = $(this).closest("tr").index();
       var harga = $("#input-harga"+index).val();
       harga =harga.replace(/\./g, '');

       var lastTotal = $("#input-total"+index).val();
       lastTotal =lastTotal.replace(/\./g, '');

       var GrandTotal = $("#total").val();
       if (parseInt(value) > parseInt(max)){
            jAlert('Quantity tidak boleh melebihi yang ditetapkan pada FPB atau melebihi Stok di master barang ','WARNING');     
        
       } else{
            total = parseInt(value) * parseInt(harga);
            $("#input-total"+index).val(number_format(total,0,',','.')); 

            //hitung ulang total
            GrandTotal = parseInt(GrandTotal) - parseInt(lastTotal)+ parseInt(total);
            $("#total").val(GrandTotal);   
       }         
    });
    
    // mengembalikkan nilai ke max PO
    $(document).on('focusout',"input[id^='input-qty']" ,function() {
        var value = $(this).val();
        value =value.replace(/\./g, '');


        var max = $(this).attr('max');
        if (parseInt(value) > parseInt(max)){
            max =max.replace(/\./g, '');
            $(this).autoNumeric('set', max);
        }
    });

    $("#btn-proses").click(function() {

        var site_id = $('#input-site-id').val();
        var spb = $('#input-spb-id').val();
		var solar = $('#id-solar').val();
        
        var url = $("#urlGen").val();
        var urlLoad = $("#urlLoad").val();
        var lokasi = $('input[id^="optionLokasi"]:checked').val();
		var sumber = $('input[id^="sumber"]:checked').val();
        var no_akhir = 0;
        if (typeof site_id === "undefined" || site_id.length == 0) {
            alert('Site masih kosong!');
            return false;
        }

		if(sumber == 1){
			if (typeof solar === "undefined" || solar.length == 0) {
            alert('NoTRX Solar masih kosong!');
            return false;
        		}
		}else{
        if (typeof spb === "undefined" || spb.length == 0) {
            alert('spb masih kosong!');
            return false;
        	}
		}

        var len = $('#tbl-input-row').length;
        var sat = $('#tbl-input-row tr:first').find('td:nth-child(3)').find('input:text').val();
  
        if (len >= 1  && sat != "" && typeof sat != 'undefined') {1
            alert("Hapus detail terlebih dahulu");
            return false;
        }else{
            $.ajax({ // ajax call starts
            url: url+'/'+site_id, // JQuery loads serverside.php
            dataType: 'json', // Choosing a JSON datatype
            data: null,
            success: function(data) // Variable data contains the data we get from serverside
            { 
                var dor     =   new Array;
                var n = data.data.length;
                var zero = new Padder(3);
                if (n != 0) {
                    $.each(data.data, function(i,row){
                        no_akhir = parseInt(row.no_akhir)+1;
                    });
                }else{
                    no_akhir = 1;
                }

                var zero2 = new Padder(2);
                var user_id = zero2.pad($('#input-user-id').val());

                if ($('#input-skb-id').val() == ''){
                    var full_kode = 'KB.'+zero.pad(no_akhir)+'.2/'+site_id+'/'+$('#input-month-id').val()+'-'+$('#input-year-id').val()+'.'+no_lokasi+'-'+user_id;
                    $('#input-skb-id').val(full_kode);
                }
                //call  heading
                no_spb = spb.replace(/\//g,'_');
                $.ajax({ // ajax call starts
                    url: urlLoad+'/'+no_spb, // JQuery loads serverside.php
                    dataType: 'json', // Choosing a JSON datatype
                    data: null,
                    success: function(data) // Variable data contains the data we get from serverside
                    { 
                        var dor     =   new Array;
                        var n = data.data.length;
                        if (n != 0) {
                            $.each(data.data, function(i,row){

                                $("#input-dept-id").val(row.dept);
                                if (row.dept == '1'){
                                    nama_dept = 'TANAMAN';
                                }else if (row.dept == '2'){
                                    nama_dept = 'TEKNIK';
                                }else if (row.dept == '3'){
                                    nama_dept = 'UMUM';
                                }else if (row.dept == '4'){
                                    nama_dept = 'PABRIK';
                                }else if (row.dept == '5'){
                                    nama_dept = 'CSR';
                                }
                                $("#input-dept-name").val(nama_dept);
                                $("#optionLokasi"+row.beban).attr('checked', true);
                                if(row.is_mutasi =='f'){
                                    $("#statusMutasi1").prop('checked', true);
                                }else{
                                    $("#statusMutasi2").prop('checked', true);
                                }

                                $("#kode_pt_mutasi").val(row.pt_mutasi);
                                $("#nama_pt_mutasi").val(row.nama_pt_mutasi);

                                if (row.beban == '1'){
                                    $("#judulLokasi").html('Lokasi');
                                }else{
                                    $("#judulLokasi").html('Asset');
                                }
                            });
                        
                        }
                    }
                }); 
                loadData(no_spb);
            }
            });
        } 
    });
$('#sumber1').click(function(event) {  //on click 
// check select status
        $("div[id^='notrx2']").show();
        $("div[id^='notrx1']").hide(); 
    });

    $('#sumber2').click(function(event) {  //on click    
        $("div[id^='notrx2']").hide();
        $("div[id^='notrx1']").show();        
});
    $('#cetak-action').click(function() {
        var no_skb = $('#input-skb-id').val();
        var site = $('#input-site-id').val();
       
        no_skb = no_skb.replace(new RegExp("/", 'g'),"_");
        var url =$("#urlCetak").val();

        var url = url+'/'+no_skb+'/'+site;
        window.open(url);  
    });

    $("#btnPosting").on("click", function() {
        var tahun =  $("#input-year-id-periode").val();
        var bulan =  $("#input-month-id-periode").val();   
        var confirms = confirm('Apakah anda yakin akan memposting SKB periode '+getBulan(bulan)+' '+tahun) ;
        if (confirms) {  
            EnabledDetail();
            enabledHeading(); 
            $('#selectedRow').val('-1');
            $('.form-submit').trigger('submit',['returnHid','submit','posting']); 
        }
       
    });
});


function loadData(id){
  $(".backdrop2").css("display","block");
  $(".modals2").css("display","block");
  //alert('change detected');
  var sumber = $('input[id^="sumber"]:checked').val();
  if(sumber == 1){
    var url = $("#urlSolar").val();
    no_transaksi = $("#id-solar").val();
    kode_pt = $("#input-site-id").val();
  }else{
   var url = $("#urlLoadData").val(); 
   no_transaksi = $("#input-spb-id").val();
   kode_pt = $("#input-site-id").val();
}
  
  var param = $.param({ 'kode_pt' : kode_pt, 'no_transaksi':no_transaksi});
  $.ajax({ // ajax call starts
        url: url +'/'+id, // JQuery loads serverside.php
        dataType: 'json', // Choosing a JSON datatype
        data: param,
        type: 'post',
        success: function(data) // Variable data contains the data we get from serverside
        { 
            var dor     =   new Array;
            var n = data.data.length;   
            if (n > 0){         
                $('#tbl-input-row').html('');    
                var html = "";
                var total=0;
                $.each(data.data, function(i,row){
              
			  if(sumber == 2){     
                    if (row.harga_satuan == null){
                        var harga_satuan = 0;
                    }else{
                        var harga_satuan = row.harga_satuan;
                    }
                    //ciri sudah pernah di skb
                    if (row.jumlah_fkb != null){
                        sisaJumlah = parseFloat(row.jumlah) - parseFloat(row.jumlah_fkb); 
                        total_harga = parseFloat(sisaJumlah) * parseFloat(harga_satuan);  
                    }else{
                        sisaJumlah = parseFloat(row.jumlah) ; 
                        total_harga = parseFloat(sisaJumlah) * parseFloat(harga_satuan);     
                    }
                row.keterangan ='';
                disabled="";
			  }else if(sumber == 1){
				  row.lokasi = '';
				  row.kode_activity = '';
				  row.nama_activity = '';
				  row.kode_barcode_mutasi = '';
                  total_harga = '';
                  sisaJumlah = '';
                  row.tm = '';
                  row.bulan_tanam = '';
                  row.tahun_tanam = '';
                  row.periode_panen = '';
                  sisaJumlah = row.qty;
				 
				  $("#optionLokasi1").attr('checked', true);
				  disabled= "disabled";
				  
			  }  
//                     //cek stok akhir
//                     if (row.stok_akhir == null){
//                         stok_akhir = 0;
//                     }else{
//                         stok_akhir = Math.round(row.stok_akhir);
//                         if (Math.round(row.stok_akhir) < Math.round(sisaJumlah)){
//                             sisaJumlah = Math.round(row.stok_akhir);
//                         }
//                     }

// debugger;


                    total += parseFloat(total_harga);

                    $('#tbl-input-row').append('<tr id="'+i+'">'
                                        +'<td class="bottom">'
                                            +'<input id="chk-box'+i+'" type="checkbox" class="detail"/>'
                                        +'</td>'
                                        +'<td>'
                                            +'<input id="jenis-lokasi'+i+'" readonly="readonly" name="jenis_lokasi[]"  class="form-control  number" style="cursor:pointer !important;width:100px;" value="'+row.jenis_lokasi+'">'
                                            
                                        +'</td>'
                                       +'<td>'
                                            +'<input id="input-lokasi'+i+'" readonly="readonly" name="lokasi[]"  class="form-control  number" style="cursor:pointer !important;width:100px;" value="'+row.lokasi+'">'
                                            
                                        +'</td>'
                                        +'<td>'
                                        +'    <input id="kode_akt'+i+'"  readonly="readonly" name="kode_akt[]"   class="form-control detail" style="cursor:pointer !important;width:150px;" value="'+row.kode_activity+'">'
                                        +'</td>'
                                        +'<td>'
                                        +'    <input id="nama_akt'+i+'"  readonly="readonly" name="nama_akt[]"   class="form-control detail" style="cursor:pointer !important;width:350px;" value="'+row.nama_activity+'">'
                                        +'</td>'
                                        +'<td>'
                                            +'<input id="input-barcode'+i+'"  readonly="readonly" name="barcode[]"   class="form-control " style="cursor:pointer !important;width:150px;" value="'+row.kode_barcode+'">'
                                            +'<input type="hidden" id="hid-barcode'+i+'"  name="hid_barcode[]"  class="form-control" style="width:150px;" value="'+row.kode_barcode+'">'
                                            // +'<input type="hidden" id="input-stok'+i+'"  name="stok_akhir[]"  class="form-control" style="width:150px;" value="'+stok_akhir+'">'
                                        +'</td>'
                                         +'<td>'
                                            +'<input id="input-barcode-mutasi'+i+'"  readonly="readonly" name="barcode_mutasi[]"   class="form-control " style="cursor:pointer !important;width:150px;" value="'+row.kode_barcode_mutasi+'">'
                                            
                                        +'</td>'
                                        +'<td>'
                                            +'<input id="input-jenis'+i+'" readonly="readonly" name="jenis[]"  class="form-control  number" style="cursor:pointer !important;width:100px;" value="'+row.kode_jenis+'">'
                                        +'</td>'
                                        +'<td>'
                                           +'<input id="input-kode'+i+'" readonly="readonly" name="kode[]"  class="form-control " style="cursor:pointer !important;width:100px;" value="'+row.kode_barang+'">'
                                        +'</td>'
                                        +'<td>'
                                           +'<input id="input-nama'+i+'" readonly="readonly" name="nama[]"  class="form-control " style="cursor:pointer !important;width:500px;" value="'+row.nama_barang+'">'
                                        +'</td>'
                                        +'<td>'
                                           +'<input id="input-satuan'+i+'" readonly="readonly" name="satuan[]"  class="form-control " style="cursor:pointer !important;width:75px;" value="'+row.satuan+'">'
                                        +'</td>'
                                        +'<td>'
                                           +'<input id="input-qty'+i+'" name="qty[]"  class="form-control detail currency2" max="'+sisaJumlah+'" style="important;width:75px;text-align:right;" '+disabled+' value="'+sisaJumlah+'">'
                                           +'<input type="hidden" id="hid-qty'+i+'" name="hid_qty[]"  class="form-control detail currency" style="important;width:75px;text-align:right;" value="'+sisaJumlah+'">'

                                        +'</td>'
                                       +' <td>'
                                           +'<input type="hidden" id="input-harga'+i+'" name="harga[]"  class="form-control detail " style="important;width:200px;" value="'+number_format(row.harga_satuan,0,',','.')+'">'
                                           +'<input type="hidden" id="input-total'+i+'" name="total[]"  class="form-control detail total" style="important;width:200px;" value="'+number_format(total_harga,0,',','.')+'">'
                                           +'<input id="input-keterangan'+i+'" name="keterangan[]"  class="form-control detail " style="important;width:200px;" value="'+row.keterangan+'">'
                                           +'<input type="hidden" id="input-tm'+i+'"  name="tm[]"   class="form-control detail " style="cursor:pointer !important;width:100px;" value="'+row.tm+'" >'
                                           +'<input type="hidden" id="bulan_tanam'+i+'"  name="bulan_tanam[]"   class="form-control detail " style="cursor:pointer !important;width:100px;" value="'+row.bulan_tanam+'" >'
                                           +'<input type="hidden" id="tahun_tanam'+i+'"  name="tahun_tanam[]"   class="form-control detail " style="cursor:pointer !important;width:100px;" value="'+row.tahun_tanam+'" >'
                                           +'<input type="hidden" id="periode_panen'+i+'"  name="periode_panen[]"   class="form-control detail " style="cursor:pointer !important;width:100px;" value="'+row.periode_panen+'" >'
                                        +'</td>'
                                    +'</tr>');
                });  
                //loadNumber();
                loadDelimiter();
                var d = new Date();
                var dateNow  = d.getDate()+'/'+(d.getMonth()+1)+'/'+d.getFullYear();

                
                $("#input-tanggal").val(dateNow);
                $('#total').val(total);
                $('#last_total').val(total);
                len = $('#fixed-table tr:last').attr('id');           
                if (typeof len == 'undefined' ){
                    len = -1;
                }
                var jum = parseInt(len)+1;
                $('#jml').html('Jumlah Baris :'+jum);
                $("input[id^='input-qty']").trigger('focusout');
                var dept = $("#input-dept-id").val();
                if ($('#optionLokasi1').prop('checked')) {
                    $("#dynamic-header").html("Blok");
                     $("#dynamic-header2").html("Afdelling");
                }else{

                    if(dept=='4'){
                        $("#dynamic-header2").html("Station");
                        $("#dynamic-header").html("Asset");
                    }else{
                        $("#dynamic-header2").html("Jenis Asset");
                        $("#dynamic-header").html("Asset");
                    }
                    
                }
            }
          $(".backdrop2").css("display","none");
          $(".modals2").css("display","none");                
        }

    }); 

}
function complete_transaction(){
    var sumber = $('input[id^="sumber"]:checked').val();

        if(sumber == 1){
            $('input[id^="input-qty"]').attr('disabled','disabled');
        }        
}
