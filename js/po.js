$(document).ready(function() {
    loadDelimiter();
    loadDate();
    $('#uang_muka').change(function(){
        calculate();
    });
     $('#statusppn').change(function(){
        calculate();
    });

    $("#btn-proses").click(function() {

        var site_id = $('#input-site-id').val();
        var no_pr = $('#input-pr-id').val();
        var url = $("#urlGen").val();
        var urlLoad = $("#urlLoad").val();
       
        var no_akhir = 0;
        if (typeof site_id === "undefined" || site_id.length == 0) {
            alert('Site masih kosong!');
            return false;
        }

        if (typeof no_pr === "undefined" || no_pr.length == 0) {
            alert('PR masih kosong!');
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
                        no_akhir = parseInt(row.no_akhir)+1;
                    });
                }else{
                    no_akhir = 1;
                }

                var zero2 = new Padder(2);
                var user_id = zero2.pad($('#input-user-id').val());

                var lokasi = $('input[id^="optionLokasi"]:checked').val();
                var full_kode = 'PO.'+zero.pad(no_akhir)+'.'+lokasi+'/'+site_id+'/'+$('#input-month-id').val()+'-'+$('#input-year-id').val()+'.'+no_lokasi+'-'+user_id;
                $('#input-po-id').val(full_kode);

                //call so heading
                no_pr = no_pr.replace(/\//g,'_');
                $.ajax({ // ajax call starts
                    url: urlLoad+'/'+no_pr, // JQuery loads serverside.php
                    dataType: 'json', // Choosing a JSON datatype
                    data: null,
                    success: function(data) // Variable data contains the data we get from serverside
                    { 
                        var dor     =   new Array;
                        var n = data.data.length;
                        if (n != 0) {
                            $.each(data.data, function(i,row){
                                pickSuplier = row.USER;
                                if (pickSuplier == '1'){
                                    ongkos = row.ongkos_s1;
                                    harga = row.harga_s1;
                                    suplier = row.suplier_1;
                                    nama_suplier = row.suplier1;

                                }else if (pickSuplier == '2'){
                                    ongkos = row.ongkos_s2;
                                    harga = row.harga_s2;
                                    suplier = row.suplier_2;
                                    nama_suplier = row.suplier2;
                                }else if (pickSuplier == '3'){
                                    ongkos = row.ongkos_s3;
                                    harga = row.harga_s3;
                                    suplier = row.suplier_3;
                                    nama_suplier = row.suplier3;
                                }
                                $('#input-suplier-id').val(suplier);
                                if (row.status_bbm =='1'){
                                    var bbm = 'BBM';
                                }else if (row.status_bbm =='2'){
                                    var bbm = 'NON BBM';
                                }
                                $('#status_bbm').html(bbm);    
                                $('#input-suplier-name').val(nama_suplier);
                                $('#input-uang-id').val(row.mata_uang);
                                $('#input-up-id').val(row.up);
                                $('#total').autoNumeric('set',harga);
                                $('#biaya-kirim').val(ongkos).focus().focusout();
                                var harga_s = $('#total').autoNumeric('get');
                                var terbilang = '# '+$.trim(to_text(harga_s))+' # ('+row.mata_uang+')';
                                $('#input-terbilang-id').val(terbilang);
                            });
                            disabledHeading();
                            loadData(no_pr);

                        }
                    }
                }); 
            }
            });
        } 
    });

    $('#cetak-action').click(function() {
        var no_po = $('#input-po-id').val();
        no_po = no_po.replace(new RegExp("/", 'g'),"_");
        var url =$("#urlCetak").val();
       
        var url = url+'/'+no_po;
        window.open(url);  
    });
});


function loadData(id){
  $(".backdrop2").css("display","block");
  $(".modals2").css("display","block");
  //alert('change detected');
  var url = $("#urlLoadData").val();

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
                var total_disc = 0;
                $.each(data.data, function(i,row){

                                if (pickSuplier == '1'){
                                    harga_satuan = row.satuan_s1_harga;
                                    disc = row.disc1;
                                    discount = parseFloat(disc) * (parseFloat(harga_satuan) * parseFloat(row.jumlah))/ 100;
                                    total_harga = (parseFloat(harga_satuan) * parseFloat(row.jumlah) - discount);
                                }else if (pickSuplier == '2'){
                                    harga_satuan =row.satuan_s2_harga;
                                    disc = row.disc2;
                                    discount = parseFloat(disc) * (parseFloat(harga_satuan) * parseFloat(row.jumlah))/ 100;
                                    total_harga = (parseFloat(harga_satuan) * parseFloat(row.jumlah) - discount);
                                }else if (pickSuplier == '3'){
                                    harga_satuan =row.satuan_s3_harga;
                                    disc = row.disc3;
                                    discount = parseFloat(disc) * (parseFloat(harga_satuan) * parseFloat(row.jumlah))/ 100;
                                    total_harga = (parseFloat(harga_satuan) * parseFloat(row.jumlah) - discount);
                                }     
                    total_disc += discount;  
                    $('#tbl-input-row').append('<tr id="'+i+'">'
                                +'<td class="bottom">'
                                    +'<input id="chk-box'+i+'" type="checkbox" class="detail"/>'
                                +'</td>  '                             
                                +'<td>'
                                    +'<input id="input-barcode'+i+'"  readonly="readonly" name="barcode[]"   class="form-control detail" style="cursor:pointer !important;width:150px;" value="'+row.kode_barcode+'">'
                                    +'<input type="hidden" id="hid-barcode'+i+'"  name="hid_barcode[]"  class="form-control" style="width:150px;" value="'+row.kode_barcode+'">'
                                +'</td>'
                                +'<td>'
                                    +'<input id="input-jenis'+i+'" readonly="readonly" name="jenis[]"  class="form-control detail number" style="cursor:pointer !important;width:100px;" value="'+row.kode_jenis+'">'
                                +'</td>'
                                +'<td>'
                                   +'<input id="input-kode'+i+'" readonly="readonly" name="kode[]"  class="form-control detail" style="cursor:pointer !important;width:100px;" value="'+row.kode_barang+'">'
                                +'</td>'
                                +'<td>'
                                   +'<input id="input-nama'+i+'" readonly="readonly" name="nama[]"  class="form-control detail" style="cursor:pointer !important;width:500px;" value="'+row.nama_barang+'">'
                                +'</td>'
                                +'<td>'
                                   +'<input id="input-satuan'+i+'" readonly="readonly" name="satuan[]"  class="form-control detail" style="cursor:pointer !important;width:75px;text-align:center" value="'+row.satuan+'" align="center">'
                                +'</td>'
                                +'<td>'
                                   +'<input id="input-qty'+i+'"readonly="readonly"  name="qty[]"  class="form-control detail " style="cursor:pointer !important;width:75px;text-align:right" value="'+row.jumlah+'" align="right">'
                                +'</td>'
                                +'<td>'
                                  +'<input id="input-harga'+i+'" readonly="readonly" name="harga[]"  class="form-control detail currency2" style="cursor:pointer !important;width:100px;text-align:right" value="'+harga_satuan+'" align="right">'
                                +'</td>'
                                +'<td>'
                                  +'<input id="input-discount'+i+'" readonly="readonly" name="discount[]"  class="form-control detail currency2" style="cursor:pointer !important;width:80px;text-align:right" value="'+disc+'" align="right">'
                                +'</td>'
                                +'<td>'
                                   +'<input id="input-total'+i+'" readonly="readonly" name="total[]"  class="form-control detail currency2 total'+i+'" style="cursor:pointer !important;width:100px;text-align:right" value="'+total_harga.toFixed(2)+'" >'
                                +'</td>'
                           +' </tr>');
                });  
                
                loadDelimiter();
                var d = new Date();
                var dateNow  = d.getDate()+'/'+(d.getMonth()+1)+'/'+d.getFullYear();

                $("#input-date").val(dateNow);
                $("#total_discount").val(total_disc).focus().focusout();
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


function calculate(){
    status_ppn = $("input[name='status_ppn']:checked").val();
    var total=0;
    var biaya_kirim=0;
    var discount =0;
    $("input[id^='input-total']").each(function(){
        var index = $(this).closest('tr').attr('id');
        var jenis = $.trim($("#input-jenis"+index).val());
        if(jenis != '99'){
            total += parseFloat($(this).val().replace(/\./g, ''));
        }else{
            biaya_kirim +=parseFloat($(this).val().replace(/\./g, ''));
        }  
        
        var qty = $.trim($("#input-qty"+index).val().replace(/\./g, ''));
        var harga = $.trim($("#input-harga"+index).val().replace(/\./g, ''));
        var disc = $.trim($("#input-discount"+index).val()); 
        discount += parseFloat(disc) * (parseFloat(harga) *parseFloat(qty))/ 100;
        
        
    })
    uang_muka = parseFloat($("#uang_muka").autoNumeric('get'));
    
    if (status_ppn == '1'){
        ppn = total * 0.1;
        totalppn = parseFloat(total) + parseFloat(ppn);
    }else{
        totalppn = total;
    }

    totalppn=totalppn - uang_muka;
    totalppn = Math.round(totalppn);
    $("#total").autoNumeric('set',totalppn);
    $("#total_discount").autoNumeric('set',discount);
    $("#biaya-kirim").autoNumeric('set',biaya_kirim);
    $("#input-terbilang-id").val(to_text(totalppn));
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