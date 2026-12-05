$(document).ready(function() {
     loadDelimiter();
     loadDate();
     
    $(document).on('change',".domisili,#input-site-id" ,function() {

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
                    var dor     =   new Array;
                    var n = data.data.length;
                    var zero = new Padder(3);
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
     $('#optionLokasi1').click(function(event) {  //on click 
// check select status
        $("div[id^='jenis1']").show();
        $("div[id^='jenis2']").hide(); 
        $(".external").show();
    });

    $('#optionLokasi2,#optionLokasi3').click(function(event) {  //on click    
        $("div[id^='jenis1']").hide();
        $("div[id^='jenis2']").show();        
        $(".external").hide();
    });

    $(document).on('change',"input[id^='input-qty']" ,function() {
       var max = $(this).attr('max');
       //max =max.replace(/\./g, '');
       var index = $(this).closest("tr").attr('id');
       var value = $(this).autoNumeric('get');
       var penyesuaian = $("#input-rekont"+index).autoNumeric('get');
     
       var qty_after = parseFloat(value) - parseFloat(penyesuaian);
       
       var index = $(this).closest("tr").index();
       var harga = $("#input-harga"+index).val();
       var disc = $("#input-discount"+index).val();
       harga =harga.replace(/\./g, '');

       var lastTotal = $("#input-total"+index).val();
       lastTotal =lastTotal.replace(/\./g, '');

       var GrandTotal = $("#total").val();
       if (parseFloat(qty_after) > parseFloat(max)){
            jAlert('Quantity tidak boleh melebihi yang ditetapkan pada PO','WARNING');     
        
       } else{
            

            total = parseFloat(value) * parseFloat(harga);
            discount = (parseFloat(disc) * total)/ 100;
            total = parseFloat(total - discount);

            var status_ppn = $("#status_ppn").val();
            if (status_ppn == '1'){
                ppn = total * 0.1;
                total = parseFloat(total) + parseFloat(ppn);
            }

            $("#input-total"+index).val(number_format(total,0,',','.')); 
            var sisa_po = (parseFloat(max) - parseFloat(value)) ;
            $("#input-sisa"+index).autoNumeric('set',sisa_po); 
            //hitung ulang total
           calculate(); 
       }         
    });
    
    // mengembalikkan nilai ke max PO
    $(document).on('focusout',"input[id^='input-qty']" ,function() {
       
        var index = $(this).closest("tr").index();
        var value = $(this).autoNumeric('get');
        var penyesuaian = $("#input-rekont"+index).autoNumeric('get');
        var qty_after = parseFloat(value) - parseFloat(penyesuaian);
        var max = $(this).attr('max');
        if (parseFloat(qty_after) > parseFloat(max)){
            //max =max.replace(/\./g, '');
            $(this).autoNumeric('set', parseFloat(max) + parseFloat(penyesuaian));
            $("#input-sisa"+index).autoNumeric('set',0); 
        }
		var tot_qty = parseFloat(value) + parseFloat(penyesuaian);
		var cc = tot_qty.toFixed(0);
		$('#totpnye'+index).val(cc);
    });

    $("#btn-proses").click(function() {

        var site_id = $('#input-site-id').val();
        var po = $('#input-po-id').val();
        var skb = $('#input-skb-id-ttg').val();        
        var url = $("#urlGen").val();        
        var lokasi = $('input[id^="optionLokasi"]:checked').val();

        if (lokasi == '1'){
            if (typeof po === "undefined" || po.length == 0) {
                alert('PO masih kosong!');
                return false;
             }
            var urlLoad = $("#urlLoadPO").val();
            idLoad = po.replace(/\//g,'_');
        }else if (lokasi =='2' || lokasi =='3'){
            var urlLoad = $("#urlLoadSKB").val();
             if (typeof skb === "undefined" || skb.length == 0) {
                alert('SKB masih kosong!');
                return false;
             }
             idLoad = skb.replace(/\//g,'_');
        }

        var no_akhir = 0;
        if (typeof site_id === "undefined" || site_id.length == 0) {
            alert('Site masih kosong!');
            return false;
        }

        if (typeof lokasi === "undefined" || lokasi.length == 0) {
            alert('Lokasi masih kosong!');
            return false;
        }

        

        var len = $('#tbl-input-row').length;
        var sat = $('#tbl-input-row tr:first').find('td:nth-child(3)').find('input:text').val();
  
        if (len >= 1  && sat != "" && typeof sat != 'undefined') {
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
                        no_akhir = parseFloat(row.no_akhir)+1;
                    });
                }else{
                    no_akhir = 1;
                }

                var zero2 = new Padder(2);
                var user_id = zero2.pad($('#input-user-id').val());

                if ($('#input-ttg-id').val() == ''){
                    var full_kode = 'TG.'+zero.pad(no_akhir)+'.'+lokasi+'/'+site_id+'/'+$('#input-month-id').val()+'-'+$('#input-year-id').val()+'.'+no_lokasi+'-'+user_id;
                    $('#input-ttg-id').val(full_kode);
                }

                //call  heading
                
                $.ajax({ // ajax call starts
                    url: urlLoad+'/'+idLoad, // JQuery loads serverside.php
                    dataType: 'json', // Choosing a JSON datatype
                    data: null,
                    success: function(data) // Variable data contains the data we get from serverside
                    { 
                        var dor     =   new Array;
                        var n = data.data.length;
                        if (n != 0) {
                            $.each(data.data, function(i,row){
                                if (lokasi == '1'){
                                    total = parseFloat(row.total_harga) + parseFloat(row.total_ongkos);
                                    $('#input-suplier-name').val(row.nama_suplier);
                                    $('#input-suplier-id').val(row.kode_suplier);
                                }else{
                                    $('#input-pemohon-name').val(row.nama_penerima);
                                    $('#input-keterangan').val(row.keterangan);
                                }
                                
                               
                            });
                        
                        }
                    }
                }); 
                loadData(idLoad);
            }
            });
        } 
    });

    $('#cetak-action').click(function() {
        var no_ttg = $('#input-ttg-id').val();
        var site = $('#input-site-id').val();
        var kode_suplier = $('#input-suplier-id').val();
        no_ttg = no_ttg.replace(new RegExp("/", 'g'),"_");
        var url =$("#urlCetak").val();

        var url = url+'/'+no_ttg+'/'+site+'/'+kode_suplier;
        window.open(url);  
    });
    $("#btnPosting").on("click", function() {
        var tahun =  $("#input-year-id-periode").val();
        var bulan =  $("#input-month-id-periode").val();   
        var confirms = confirm('Apakah anda yakin akan memposting TTG periode '+getBulan(bulan)+' '+tahun) ;
        if (confirms) {  
            EnabledDetail();
            enabledHeading(); 
            $('#selectedRow').val('-1');
            $('.form-submit').trigger('submit',['returnHid','submit','posting']); 
        }
       
    });
	
});
$(document).on('change','input[id^="input-rekont"]',function(){
		var index = $(this).closest('tr').attr('id');
	//debugger;
	    var harga = $('#input-harga'+index).val();
		var rekon = $('#input-rekont'+index).autoNumeric('get');
		var qty = $('#input-qty'+index).autoNumeric('get');
		var tot_harga = $('#input-total'+index).val();
		var totqty = $('#totqty'+index).val();
		var aa = parseFloat(qty) + parseFloat(rekon);
		var harganya = parseFloat(tot_harga) / aa;
		var bb = aa.toFixed(0);
		//var cc = harganya.toFixed(0);
	
		$('#pnye'+index).val(bb);
		$('#input-harga'+index).val(harganya);

		$('#totpnye'+index).val(bb);

		$('#input-qty'+index).autoNumeric('set',bb);

});

function loadData(id){
  $(".backdrop2").css("display","block");
  $(".modals2").css("display","block");
  //alert('change detected');
  var lokasi = $('input[id^="optionLokasi"]:checked').val();
  if (lokasi == '1'){
        var url = $("#urlLoadDataPO").val();
    }else if (lokasi =='2' || lokasi=='3'){
        var url = $("#urlLoadDataSKB").val();
    }

  $.ajax({ // ajax call starts
        url: url +'/'+id, // JQuery loads serverside.php
        dataType: 'json', // Choosing a JSON datatype
        data: null,
        success: function(data) // Variable data contains the data we get from serverside
        { 
            var dor     =   new Array;
            var n = data.data.length;   
            if (n > 0){         
                $('#tbl-input-row').html('');    
                var html = "";
                var total=0;
                var ppn= 0;
                var disc = 0;
                $.each(data.data, function(i,row){
                    
                    if (lokasi =='1'){
                        disc = row.discount;
                        
                        $("#status_ppn").val(row.status_ppn);
                      //ciri sudah pernah di ttg
                        if (row.jumlah_ttg != null){
                            sisaJumlah = parseFloat(row.jumlah) - parseFloat(row.jumlah_ttg); 
                            discount = parseFloat(disc) * (parseFloat(row.harga_satuan) * parseFloat(sisaJumlah))/ 100;
                            total_harga = parseFloat(sisaJumlah) * parseFloat(row.harga_satuan) - discount;  
                            
                            $("#uang_muka").val("0");
                        }else{
                            sisaJumlah = parseFloat(row.jumlah) ; 
                            discount = parseFloat(disc) * (parseFloat(row.harga_satuan) * parseFloat(sisaJumlah))/ 100;
                            total_harga = parseFloat(sisaJumlah) * parseFloat(row.harga_satuan) - discount;   
                            
                            $("#uang_muka").val(row.uang_muka);  
                        }  

                        // if (row.status_ppn == '1'){
                        //     totalppn = total_harga * 0.1;                            
                        // }else{
                        //     totalppn = 0;
                        // }

                        // if(row.kode_jenis !='401'){
                        //     total_harga = total_harga + totalppn;
                        // }

                        kode_lokasi = '-';
                        tm='-';
                
                    }else{
                        row.jumlah_ttg =0;
                        if (row.total_harga != null){
                            total_harga =parseFloat(row.total_harga);
                        }else{
                            total_harga = 0;
                        }
                         $("#uang_muka").val('0');
                        sisaJumlah = parseFloat(row.jumlah);

                        kode_lokasi = row.kode_blok;
                        tm=row.tm;
                    }
                    

                    if(lokasi =='3'){
                        row.kode_barang = row.kode_mutasi;
                        row.kode_barcode = row.kode_barcode_mutasi;
                        row.satuan = row.satuan_mutasi;
                        row.kode_jenis = row.kode_jenis_mutasi;
                        row.nama = row.nama_mutasi;
                        if (row.total_harga != null){
                            total_harga =parseFloat(row.total_harga);
                        }else{
                            total_harga = 0;
                        }
                        //test commit teest commit 2 321
                    }
        
                    total += parseFloat(total_harga);


                    $('#tbl-input-row').append('<tr id="'+i+'">'
                                        +'<td class="bottom">'
                                            +'<input id="chk-box'+i+'" type="checkbox" class="detail"/>'
                                        +'</td>'
                                       
                                        +'<td>'
                                            +'<input id="input-barcode'+i+'"  readonly="readonly" name="barcode[]"   class="form-control " style="cursor:pointer !important;width:150px;" value="'+row.kode_barcode+'">'
                                            +'<input type="hidden" id="hid-barcode'+i+'"  name="hid_barcode[]"  class="form-control" style="width:150px;" value="'+row.kode_barcode+'">'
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
                                           +'<input id="input-qty'+i+'" name="qty[]"  class="form-control detail currency2" max="'+sisaJumlah+'" style="important;width:75px;text-align:right;" value="'+sisaJumlah+'">'
                                           +'<input type="hidden" id="hid-qty'+i+'" name="hid_qty[]"  class="form-control detail currency" style="important;width:75px;text-align:right;" value="'+sisaJumlah+'">'

                                        +'</td>'
                                        +'<td class="external">'
                                           +'<input id="input-ttg'+i+'" name="ttg[]"  readonly class="form-control detail currency2" style="important;width:75px;text-align:right;" value="'+row.jumlah_ttg+'">'                                          

                                        +'</td>'
                                        +'<td class="external">'
                                           +'<input id="input-po'+i+'" name="po[]"  readonly class="form-control detail currency2" style="important;width:75px;text-align:right;" value="'+row.jumlah+'">'                                          

                                        +'</td>'
                                        +'<td class="external">'
                                           +'<input id="input-sisa'+i+'" name="sisa[]"  readonly class="form-control detail currency2" style="important;width:75px;text-align:right;" value="0">'                                          

                                        +'</td>'
                                       +' <td class="external">'
                                           +'<input type="hidden" id="input-harga'+i+'" name="harga[]"  class="form-control detail " style="important;width:200px;" value="'+row.harga_satuan+'">'
                                           +'<input type="hidden" id="input-total'+i+'" name="total[]"  class="form-control detail total'+i+'" style="important;width:200px;" value="'+total_harga+'">'
                                           +'<input type="hidden" id="input-discount'+i+'" readonly="readonly" name="discount[]"  class="form-control detail " style="cursor:pointer !important;width:80px;text-align:right" value="'+disc+'" align="right">'
										
										+'<input id="input-rekont'+i+'"  name="rekon[]"  class="form-control detail number currency2" style="important;text-align:right;" value="0">'
										+'<input type="hidden" id="pnye'+i+'" name="tot_rekon[]">'
										+'<td><input id="totpnye'+i+'" name="totpnye[]"  class="form-control detail currency2" readonly style="important;width:75px;text-align:right;" value="'+sisaJumlah+'"></td>'
											   +'<td>'
                                           +'<input id="input-keterangan'+i+'" name="keterangan[]"  class="form-control detail " style="important;width:200px;">'
                                           +'  <input id="input-lokasi'+i+'" type="hidden" name="lokasi[]"   class="form-control detail " style="cursor:pointer !important;width:100px;" value="'+kode_lokasi+'" >'
                                           +' <input id="input-tm'+i+'" type="hidden" name="tm[]"   class="form-control detail " style="cursor:pointer !important;width:100px;" value="'+tm+'" >'
                                           
                                        +'</td>'
                                    +'</tr>');
                });  
                //loadNumber();
                loadDelimiter();
                calculate();
                lokasi = $('input[id^="optionLokasi"]:checked').val();

                if(lokasi =='1'){
                   $(".external").show();
                }else{
                   $(".external").hide(); 
                }
                // var d = new Date();
                // var dateNow  = d.getDate()+'/'+(d.getMonth()+1)+'/'+d.getFullYear();
                // $("#input-tanggal").val(dateNow);

                // $('#total').val(total + ppn);
                // $('#last_total').val(total + ppn);
                len = $('#fixed-table tr:last').attr('id');           
                if (typeof len == 'undefined' ){
                    len = -1;
                }
                var jum = parseFloat(len)+1;
                $('#jml').html('Jumlah Baris :'+jum);
 
            }
          $(".backdrop2").css("display","none");
          $(".modals2").css("display","none");            
            
        }
    }); 

}

function calculate(){
    status_ppn = $("#status_ppn").val();
    var total=0;
    var biaya_kirim=0;
    var discount =0;
    $("input[id^='input-total']").each(function(){
        var index = $(this).closest('tr').attr('id');
        var jenis = $.trim($("#input-jenis"+index).val());
        if(jenis != '401' || jenis != '99'){
            total += parseFloat($(this).val().replace(/\./g, ''));
        }else{
            biaya_kirim +=parseFloat($(this).val().replace(/\./g, ''));
        }  
        
        var qty = $.trim($("#input-qty"+index).val().replace(/\./g, ''));
        var harga = $.trim($("#input-harga"+index).val().replace(/\./g, ''));
        var disc = $.trim($("#input-discount"+index).val()); 
        discount += parseFloat(disc) * (parseFloat(harga) *parseFloat(qty))/ 100;
        
        
    })
    uang_muka = parseFloat($("#uang_muka").val());
    
    // if (status_ppn == '1'){
    //     ppn = total * 0.1;
    //     totalppn = parseFloat(total) + parseFloat(ppn);
    // }else{
    //     totalppn = total;
    // }

    total=total + biaya_kirim - uang_muka;
    $("#total").val(total);
    $('#last_total').val(total);
}

function remove_row(){
    $('input[id^="chk-box"]:checked').closest('tr').remove();
    if ($('input[id^="chk-box"]').closest('table tr').length == 0) {
        $( "#btn-add-row" ).trigger( "click" );
    };

    
    calculate(); 

    
    var len = $('#tbl-input-row  tr').length;
    var jum = parseInt(len);
    $('#jml').html('Jumlah Baris :'+jum);
}