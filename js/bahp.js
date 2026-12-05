$(document).ready(function() {
    $('#uang_muka').change(function(){
        hitung_total();
    });
    loadDelimiter();
    loadDate();
    (function () {
    var qty;
    var index;
    var sisa;
    var sdbulan_ini;
    var harga;
    var jumlah_bahp;
    var jumlah_ppk;
      $(document).on('focus',"input[id^='input-qty']", function () {
        // Store the current value on focus and on change
        index = $(this).closest("tr").index();
        qty = $("#max_qty"+index).val();
        jumlah_ppk= $("#max_ppk"+index).val();
        jumlah_bahp = $("#max_bahp"+index).val();
        harga = $("#input-harga"+index).autoNumeric('get');
    })
    $(document).on('focusout',"input[id^='input-qty']", function () {

        var qty2 = $("#input-qty"+index).autoNumeric('get');
        quantity = qty2 - qty;
        sisa = parseFloat(jumlah_ppk) - (parseFloat(quantity)+parseFloat(jumlah_bahp));
        if (sisa % 1 != 0){
          sisa = sisa.toFixed(2);
        }
        if (sisa < 0){
        jAlert("Quantity melebihi sisa PPK","Warning");
        $("#input-jumlah-sisa"+index).autoNumeric('set',$("#max_sisa"+index).val());
        $("#input-jumlah-bahp"+index).autoNumeric('set',$("#max_bahp"+index).val());
        $("#input-qty"+index).autoNumeric('set',$("#max_qty"+index).val());
        $("#input-subtotal"+index).autoNumeric('set',$("#max_subtotal"+index).val());        
        $("#input-harga-bahp"+index).autoNumeric('set',$("#max_harga_bahp"+index).val());
        $("#input-harga-sisa"+index).autoNumeric('set',$("#max_harga_sisa"+index).val());
      }else{
        sdbulan_ini = parseFloat(quantity)+parseFloat(jumlah_bahp);
        sdbulan_ini = sdbulan_ini.toFixed(2);
        $("#input-jumlah-bahp"+index).autoNumeric('set',sdbulan_ini);
        $("#input-jumlah-sisa"+index).autoNumeric('set',sisa);
        var subtotal = parseFloat(qty2) * parseFloat(harga);
        subtotal = subtotal.toFixed(2);
        $('#input-subtotal'+index).autoNumeric('set', subtotal);
        var harga_sisa = parseFloat(sisa)*parseFloat(harga);
        harga_sisa = harga_sisa.toFixed(2);
        $('#input-harga-sisa'+index).autoNumeric('set', harga_sisa);   
        var harga_sdbulan = parseFloat(sdbulan_ini)*parseFloat(harga);
        $('#input-harga-bahp'+index).autoNumeric('set', harga_sdbulan);        
      }
      
      //hitung total
      // var grandtotal=0;
      //  $("input[id^='input-subtotal']").each(function(){
      //    subtotal = this.value;
      //    subtotal = subtotal.replace(/\./g,'');    
      //    grandtotal += parseFloat(subtotal);     
      //  }); 
      //  $("#total").autoNumeric('set', grandtotal); 
      hitung_total();
    });
})();

    $("#btn-proses-bahp").click(function() {

        var site_id = $('#input-site-id').val();
        var jenis_kontrak = $('#input-jenis-kontrak').val();
        var url = $("#urlGen").val();
        var urlLoad = $("#urlLoad").val();
       
        var no_akhir = 0;
        if (typeof site_id === "undefined" || site_id.length == 0) {
            alert('Site masih kosong!');
            return false;
        }

        if (typeof jenis_kontrak === "undefined" || jenis_kontrak.length == 0) {
            alert('Jenis kontrak masih kosong!');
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

                var lokasi = $('input[id^="optionLokasi"]:checked').val();
                var full_kode = zero.pad(no_akhir)+'/'+site_id+'/BAPP/'+jenis_kontrak+'/'+lokasi+'/1/'+$('#input-month-id').val()+'-'+$('#input-year-id').val()+'.'+lokasi+'-'+user_id;
                $('#input-bahp-id').val(full_kode);
                disabledHeading();
            }
            });
        } 
    });




    $('#cetak-action').click(function() {
      
        var no_tahk = $('#input-bahp-id').val();
        no_tahk = no_tahk.replace(new RegExp("/", 'g'),"_");
        var url =$("#urlCetak").val();
       
        var url = url+'/'+no_tahk;
        window.open(url);  
    });

   $("#btn-proses-tahk").click(function() {
        var site_id = $('#input-site-id').val();
        if (typeof site_id === "undefined" || site_id.length == 0) {
            alert('Site masih kosong!');
            return false;
        }
        var dateawaltrans = $('#input-tanggal-awaltrans').val(); 
        var dateakhirtrans = $('#input-tanggal-akhirtrans').val();
        var datemulai = $('#input-tanggal-mulai').val();
        var dateakhir = $('#input-tanggal-akhir').val();  
        dt1 = dateawaltrans.split("/");
        v_dt1 = new Date(dt1[2], dt1[1] - 1, dt1[0]);

        dt2 = dateakhirtrans.split("/");
        v_dt2 = new Date(dt2[2], dt2[1]-1, dt2[0]);

        dt3 = datemulai.split("/");
        v_dt3 = new Date(dt3[2], dt3[1]-1, dt3[0]);

        dt4 = dateakhir.split("/");
        v_dt4 = new Date(dt4[2], dt4[1]-1, dt4[0]);


        var date1 = Date.parse(v_dt1);
        var date2 = Date.parse(v_dt2);
        var date3 = Date.parse(v_dt3);
        var date4 = Date.parse(v_dt4);

        if((date1 < date3)||(date2>date4)){
          jAlert('Tanggal BAHP tidak sesuai dengan periode kontrak','Warning');
          return false;
        }

        var no_bahp = $('#input-bahp-id').val();
        var no_kontrak = $('#input-spk-id').val();
        var periode_a = $('#input-tanggal-awaltrans').val();
        var periode_b = $('#input-tanggal-akhirtrans').val();
        if (typeof no_kontrak === "undefined" || no_kontrak.length == 0) {
            jAlert('No SPK masih kosong!','Warning');
            return false;
        }
        if (typeof periode_a === "undefined" || periode_a.length == 0) {
            jAlert('Periode transaksi masih kosong!','Warning');
            return false;
        }
        if (typeof periode_b === "undefined" || periode_b.length == 0) {
            jAlert('Periode transaksi masih kosong!','Warning');
            return false;
        }
        if (typeof no_bahp === "undefined" || no_bahp.length == 0) {
            jAlert('No. BAHP masih kosong!','Warning');
            return false;
        }
        loadData(no_kontrak,periode_a,periode_b);
        
   });

    $( "#btn-add-row" ).click(function() {

            len = $('#fixed-table tr:last').attr('id');           

            if (typeof len == 'undefined'){
               var i = 0;     
               var baris= 0;
            }else{
               var i = parseFloat(len) + 1;    
               var baris = $('input[id^="input-subtotal"]').length; 
            }

             $('#tbl-input-row').append('<tr id="'+i+'">'
                                        +'<td class="bottom">'
                                            +'<input id="chk-box'+i+'" type="checkbox" class="detail" />'
                                            +'<input type="text" id="max_ppk'+i+'" style="display:none;" value="0"/>'
                                            +'<input type="text" id="max_bahp'+i+'" style="display:none;" value="0"/>'
                                            +'<input type="text" id="max_sisa'+i+'" style="display:none;" value="0"/>'
                                            +'<input type="text" id="max_harga_bahp'+i+'" style="display:none;" value="0"/>'
                                            +'<input type="text" id="max_harga_sisa'+i+'" style="display:none;" value="0"/>'
                                            +'<input type="text" id="max_qty'+i+'" style="display:none;" value="0"/>'
                                            +'<input type="text" id="max_subtotal'+i+'" style="display:none;" value="0"/>'
                                        +'</td>'
                                        +'<td> '
                                            +'<button id="btn-sync'+i+'" type="button" class="btn btn-sync btn-sm detail" value="0" >'
                                                +'<p id="sync'+i+'" class="fa  fa-rotate-right" style="margin:0 0 0px;"></p>'
                                                +'<p id="de-sync'+i+'" class="fa  fa-refresh" style="margin:0 0 0px;display:none;" ></p>'
                                            +'</button>'
                                        +'</td>'
                                        +'<td>'
                                            
                                          +'<div class="input-group custom-search-form">'
                                               +'<input id="input-activityPPK'+i+'" readonly="readonly" name="activity[]"  class="form-control detail activity" style="cursor:pointer !important;width:150px;" >'
                                               +'<input type="hidden" disabled id="hid-activityBAHP'+i+'"  name="hid_activity[]"  class="form-control" style="width:150px;" >'                                                +'<span class="input-group-btn heading">'
                                                    +'<button id="btn-activityPPK" class="btn btn-default detail" type="button"  >'
                                                        +'<i class="fa fa-chevron-down"></i>'
                                                    +'</button>'
                                                +'</span>'
                                            +'</div>'
                                       +' </td>'
                                        +'<td>'
                                          +' <input id="input-nama-pekerjaan'+i+'" name="nama_pekerjaan[]" readonly="readonly" class="form-control detail  "  style="cursor:pointer !important;width:300px;" >'
                                        +'</td>'
                                        +'<td>'
                                          +'<input id="input-lokasi'+i+'" readonly="readonly" name="lokasi[]"  class="form-control detail" style="cursor:pointer !important;width:75px;" >'
                                          +'<input type="hidden" id="hid-lokasi'+i+'"  name="hid_lokasi[]"  class="form-control" style="width:150px;" >'
                                        +'</td>'
                                        +'<td>'
                                          +'<input id="input-tm'+i+'" readonly="readonly" name="tm[]"  class="form-control detail" style="cursor:pointer !important;width:50px;" >'
                                          +'<input type="hidden" id="hid-tm'+i+'"  name="hid_tm[]"  class="form-control" style="width:50px;" >'
                                        +'</td>'
                                        +'<td>'
                                           +'<input id="input-satuan'+i+'"  name="satuan[]" readonly="readonly" class="form-control detail" style="cursor:pointer !important;width:75px;text-align:center" >'
                                        +'</td>'
                                        +'<td>'
                                           +'<input id="input-qty'+i+'"  name="jumlah[]" readonly="readonly" class="form-control detail   currency2" style="width:75px;text-align:right;" >'
                                        +'</td>'
                                         +'<td>'
                                           +'<input id="input-jumlah-bahp'+i+'"  name="jumlah_bapp[]" readonly="readonly" class="form-control detail   currency2" style="width:150px;text-align:right;" >'
                                        +'</td>'  
                                        +'<td>'
                                           +'<input id="input-jumlah-sisa'+i+'"  name="jumlah_sisa[]" readonly="readonly" class="form-control detail currency2" style="width:150px;text-align:right;" >'
                                        +'</td>'  
                                        +'<td>'
                                           +'<input id="input-harga'+i+'"  name="harga[]" readonly="readonly" class="form-control detail currency2  " style="width:150px;text-align:right;" >'
                                        +'</td>'  
                                        +'<td>'
                                           +'<input id="input-subtotal'+i+'"  name="subtotal[]" readonly="readonly" class="form-control detail total currency2  " style="width:150px;text-align:right;" value=0>'
                                        +'</td>'  
                                        +'<td>'
                                           +'<input id="input-harga-bahp'+i+'"  name="harga_bapp[]" readonly="readonly" class="form-control detail currency2  " style="width:150px;text-align:right;" >'
                                        +'</td>'  
                                        +'<td>'
                                           +'<input id="input-harga-sisa'+i+'"  name="harga_sisa[]" readonly="readonly" class="form-control detail currency2  " style="width:150px;text-align:right;" >'
                                           +'<input type="hidden" id="bulan_tanam'+i+'"  name="bulan_tanam[]"  class="form-control detail   " style="width:150px;text-align:right;" value="-">'
                                           +'<input type="hidden" id="tahun_tanam'+i+'"  name="tahun_tanam[]"  class="form-control detail   " style="width:150px;text-align:right;" value="-">'
                                           +'<input type="hidden" id="periode_panen'+i+'"  name="periode_panen[]"  class="form-control detail   " style="width:150px;text-align:right;" value="">'
                                        +'</td>  '        
                                    +'</tr>');
            var jum = parseFloat(baris)+1;
            $('#jml').html('Jumlah Baris :'+jum);
            loadDelimiter();
         $('.dataTables_scrollBody').scrollTop(99999999);
    });   

})

function loadData(no_kontrak,periode_a,periode_b){
  $(".backdrop2").css("display","block");
  $(".modals2").css("display","block");
  //alert('change detected');
  var url = $('#urlLoad').val();
  var param = "no_kontrak="+no_kontrak+"&periode_a="+periode_a+"&periode_b="+periode_b;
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
                var html = "";
            
                $.each(data.data, function(i,row){
                   $('#persen_retensi').val(row.persen_retensi);   
                   var uang_muka = parseFloat(row.uang_muka_spk) - parseFloat(row.uang_muka_bapp);  
                    $("#uang_muka").autoNumeric('set', uang_muka);  
                    if($.trim(row.tm) == '-2'){
                        tm = 'TBM 1';
                    }else if($.trim(row.tm) == '-1'){
                        tm = 'TBM 2';
                    }else if($.trim(row.tm) == '0'){
                        tm = 'TBM 3';
                    }else{
                      tm="TM "+row.tm;
                    }

                    jumlah_ppk  = parseFloat(row.jumlah_ppk);
                    jumlah_ppk  = jumlah_ppk.toFixed(2);

                    qty_sdbulan_ini  = parseFloat(row.qty_sdbulan_ini);
                    qty_sdbulan_ini  = qty_sdbulan_ini.toFixed(2);
                    
                    jumlah_sisa  = parseFloat(row.jumlah_sisa);
                    jumlah_sisa  = jumlah_sisa.toFixed(2);

                     nilai_bapp  = parseFloat(row.nilai_bapp);
                    nilai_bapp  = nilai_bapp.toFixed(2);

                     nilai_sisa  = parseFloat(row.nilai_sisa);
                    nilai_sisa  = nilai_sisa.toFixed(2);

                     qty  = parseFloat(row.qty);
                    qty  = qty.toFixed(2);

                     nilai  = parseFloat(row.nilai);
                    nilai  = nilai.toFixed(2);

                    harga  = parseFloat(row.harga);
                    harga  = harga.toFixed(2);
                    
                    $('#tbl-input-row').append('<tr id="'+i+'">'                                        
                                       +'<td class="bottom">'
                                            +'<input id="chk-box'+i+'" type="checkbox" class="detail" />'
                                            +'<input type="text" id="max_ppk'+i+'" style="display:none;" value="'+jumlah_ppk+'"/>'
                                            +'<input type="text" id="max_bahp'+i+'" style="display:none;" value="'+qty_sdbulan_ini+'"/>'
                                            +'<input type="text" id="max_sisa'+i+'" style="display:none;" value="'+jumlah_sisa+'"/>'
                                            +'<input type="text" id="max_harga_bahp'+i+'" style="display:none;" value="'+nilai_bapp+'"/>'
                                            +'<input type="text" id="max_harga_sisa'+i+'" style="display:none;" value="'+nilai_sisa+'"/>'
                                            +'<input type="text" id="max_qty'+i+'" style="display:none;" value="'+qty+'"/>'
                                            +'<input type="text" id="max_subtotal'+i+'" style="display:none;" value="'+nilai+'"/>'
                                        +'</td>'
                                        +'<td> '
                                            +'<button id="btn-sync'+i+'" type="button" class="btn btn-sync btn-sm detail" value="0" >'
                                                +'<p id="sync'+i+'" class="fa  fa-rotate-right" style="margin:0 0 0px;"></p>'
                                                +'<p id="de-sync'+i+'" class="fa  fa-refresh" style="margin:0 0 0px;display:none;" ></p>'
                                            +'</button>'
                                        +'</td>'
                                        +'<td>'
                                            
                                          +'<div class="input-group custom-search-form">'
                                               +'<input id="input-activityPPK'+i+'"  readonly="readonly" name="activity[]"  class="form-control detail activity" style="cursor:pointer !important;width:150px;" value="'+row.jenis_pekerjaan+'" >'
                                               +'<input type="hidden"  id="hid-activityBAHP'+i+'"  name="hid_activity[]"  class="form-control" style="width:150px;" value="'+row.jenis_pekerjaan+'">'                                                +'<span class="input-group-btn heading">'
                                                    +'<button id="btn-activityBAHP" class="btn btn-default detail" type="button" disabled  >'
                                                        +'<i class="fa fa-chevron-down"></i>'
                                                    +'</button>'
                                                +'</span>'
                                            +'</div>'
                                       +' </td>'
                                        +'<td>'
                                          +' <input id="input-nama-pekerjaan'+i+'" name="nama_pekerjaan[]" readonly="readonly" class="form-control detail  "  style="cursor:pointer !important;width:300px;" value="'+row.nama_pekerjaan+'">'
                                        +'</td>'
                                        +'<td>'
                                          +'<input id="input-lokasi'+i+'" readonly="readonly" name="lokasi[]"  class="form-control detail" style="cursor:pointer !important;width:75px;"value="'+row.lokasi+'" >'
                                          +'<input type="hidden" id="hid-lokasi'+i+'"  name="hid_lokasi[]"  class="form-control" style="width:150px;" value="'+row.lokasi+'">'
                                        +'</td>'
                                        +'<td>'
                                          +'<input id="input-tm'+i+'" readonly="readonly" name="tm[]"  class="form-control detail" style="cursor:pointer !important;width:50px;" value="'+tm+'">'
                                          +'<input type="hidden" id="hid-tm'+i+'"  name="hid_tm[]"  class="form-control" style="width:50px;" value="'+row.tm+'">'
                                        +'</td>'
                                        +'<td>'
                                           +'<input id="input-satuan'+i+'"  name="satuan[]" readonly="readonly" class="form-control detail" style="cursor:pointer !important;width:75px;text-align:center" value="'+row.satuan+'">'
                                        +'</td>'
                                        +'<td>'
                                           +'<input id="input-qty'+i+'"  name="jumlah[]" readonly="readonly" class="form-control detail   currency2" style="width:75px;text-align:right;" value="'+qty+'">'
                                        +'</td>'
                                         +'<td>'
                                           +'<input id="input-jumlah-bahp'+i+'"  name="jumlah_bapp[]" readonly="readonly" class="form-control detail   currency2" style="width:150px;text-align:right;" value="'+qty_sdbulan_ini+'">'
                                        +'</td>'  
                                        +'<td>'
                                           +'<input id="input-jumlah-sisa'+i+'"  name="jumlah_sisa[]" readonly="readonly" class="form-control detail currency2" style="width:150px;text-align:right;" value="'+jumlah_sisa+'">'
                                        +'</td>'  
                                        +'<td>'
                                           +'<input id="input-harga'+i+'"  name="harga[]" readonly="readonly" class="form-control detail currency2  " style="width:150px;text-align:right;" value="'+harga+'" >'
                                        +'</td>'  
                                        +'<td>'
                                           +'<input id="input-subtotal'+i+'"  name="subtotal[]" readonly="readonly" class="form-control detail total currency2  " style="width:150px;text-align:right;" value="'+nilai+'">'
                                        +'</td>'  
                                        +'<td>'
                                           +'<input id="input-harga-bahp'+i+'"  name="harga_bapp[]" readonly="readonly" class="form-control detail currency2  " style="width:150px;text-align:right;"  value="'+nilai_bapp+'">'
                                        +'</td>'  
                                        +'<td>'
                                           +'<input id="input-harga-sisa'+i+'"  name="harga_sisa[]" readonly="readonly" class="form-control detail currency2  " style="width:150px;text-align:right;" value="'+nilai_sisa+'">'
                                            +'<input type="hidden" id="bulan_tanam'+i+'"  name="bulan_tanam[]"  class="form-control detail   " style="width:150px;text-align:right;" value="'+row.bulan_tanam+'">'
                                           +'<input type="hidden" id="tahun_tanam'+i+'"  name="tahun_tanam[]"  class="form-control detail   " style="width:150px;text-align:right;" value="'+row.tahun_tanam+'">'
                                           +'<input type="hidden" id="periode_panen'+i+'"  name="periode_panen[]"  class="form-control detail   " style="width:150px;text-align:right;" value="'+row.periode_panen+'">'
                                        +'</td>  '         
                                    +'</tr>');
                });  
                loadDelimiter();
                hitung_total();
               
                len = $('#fixed-table tr:last').attr('id');           
                if (typeof len == 'undefined' ){
                    len = -1;
                }
                var jum = parseInt(len)+1;
                $('#jml').html('Jumlah Baris :'+jum);
                $('body').scrollTop(99999999);
            }else{
                jAlert('TAHK pada rentang transaksi yang ditentukan belum ada atau belum diapproved','Warning');
                //jAlert('TAHK pada rentang transaksi yang ditentukan belum ada atau belum diposting','Warning');
            }
          $(".backdrop2").css("display","none");
          $(".modals2").css("display","none");            
            
        }
    }); 

}

function hitung_total(){
    var grandTotal=0;
    var total =0;
	var pot_solar =0;
    $("input[id^='input-subtotal']").each(function(){
      total = $(this).autoNumeric('get');
      grandTotal += parseFloat(total);       
    });  
    var uang_muka = $("#uang_muka").autoNumeric('get');
    grandTotal = grandTotal - uang_muka;
	
    var persen_retensi = $('#persen_retensi').val();
    var total_retensi = ((persen_retensi / 100) * grandTotal);
    var total_bahp = grandTotal - total_retensi;
    
    total_bahp = total_bahp.toFixed(2);
    grandTotal = grandTotal.toFixed(2);
    total_retensi = total_retensi.toFixed(2);
	
    $("#total").autoNumeric('set', total_bahp);
    $("#total_final").autoNumeric('set', grandTotal);
    $("#total_retensi").autoNumeric('set', total_retensi);
	
}

function remove_row(){
    $('input[id^="chk-box"]:checked').closest('tr').remove();
    if ($('input[id^="chk-box"]').closest('table tr').length == 0) {
        $( "#btn-add-row" ).trigger( "click" );
    };

    
    hitung_total(); 

    
    var len = $('#tbl-input-row  tr').length;
    var jum = parseInt(len);
    $('#jml').html('Jumlah Baris :'+jum);
}