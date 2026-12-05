$(document).ready(function() {
    loadDelimiter();
    loadDate();
    // $(document).on('click', '#global-sel-id tr' ,function() {
    //     var row = $(this).find('td').map(function() {
    //        return $(this).text();
    //     }).get();
    //     var modal = $('#global-sel-id').attr('modal');

    //      if (modal.indexOf('list_npk') >= 0) {
    //         if (typeof row[0] !== "undefined") {
    //             var index = modal.replace('list_npk','');
    //             $('#kode_npk'+index).val($.trim(row[0]));
    //             $('#nama_npk'+index).val($.trim(row[1]));
    //             $('#global-modal').modal('hide');
    //         }
    //     }

    // });

    $(document).on('change','input[id^="input-tanggal-tahk"]' ,function() { 
    }).on('focusout','input[id^="input-tanggal-tahk"]' ,function() {
        var kode_pt = $('#input-site-id').val();
        var tgl_transaksi =  $('#input-tanggal-tahk').val();
        var d = new Date();
        var  now = d.getDate()+'/'+(d.getMonth()+1)+'/'+d.getFullYear();
        if (kode_pt == "" || tgl_transaksi == "") { 
            reset_date();
            jAlert("Isi Kode PT / Tanggal transaksi terlebih dahulu","Warning");
            return false;
        }

        var url = $("#urlCek").val();;
        var param = $.param({ 'kode_pt' : kode_pt, 'nama_modul' : 'Transaksi Aktifitas Harian Kerja (TAHK)', 'tipe' : '1'});

        $.ajax({ // ajax call starts
            type: 'POST',
            url: url, // JQuery loads serverside.php
            dataType: 'json', // Choosing a JSON datatype
            data: param,
            success: function(data) // Variable data contains the data we get from serverside
            {   
                var n = data.data.length;
                var valid = 0;
                var multi = 0;
                is_true = false;
                return true;
                // if (n != 0) {
                //     $.each(data.data, function(i,row){
                //         diffdays = datediff(now,tgl_transaksi,'days');
                //         if(tgl_transaksi == row.tgl_transaksi || diffdays == 1 ){
                //             is_true = true;
                //         }                        
                //     });

                //     if(is_true){
                //         diff = datediff(now,tgl_transaksi,'days'); 
                //         if(diff > 2){
                //             reset_date();
                //             jAlert('Tidak bisa melakukan transaksi pada tanggal '+tgl_transaksi,'Warning');
                //             return false;  
                //         }
                //     }else{
                //         reset_date();
                //         jAlert('Tidak bisa melakukan transaksi pada tanggal '+tgl_transaksi,'Warning');
                //         return false;
                //     }
                //  }else{
                //     reset_date();
                //     jAlert('Tidak bisa melakukan transaksi pada tanggal '+tgl_transaksi,'Warning');
                //     return false;
                // }
                
            },error: function(XMLHttpRequest, textStatus, errorThrown) {
                reset_date();
                jAlert("Error "+errorThrown,'WARNING');
                $(".backdrop").css("display","none");
                $(".modals").css("display","none");
            }  
        }); 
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

    $("#btnPosting").on("click", function() {
        var tahun =  $("#input-year-id-periode").val();
        var bulan =  $("#input-month-id-periode").val();   
        var confirms = confirm('Apakah anda yakin akan memposting TAHK periode '+getBulan(bulan)+' '+tahun) ;
        if (confirms) {  
            EnabledDetail();
            enabledHeading(); 
            $('#selectedRow').val('-1');
            $('.form-submit').trigger('submit',['returnHid','submit','posting']); 
        }
       
    });    

     // simpan seluruh
    $("#btnSimpans").on("click", function() {
        var tahk = $("#input-tahk-id").val();
        if (typeof tahk === "undefined" || tahk.length == 0) {
            $(".backdrop").css("display","none");
             $(".modals").css("display","none");
            jAlert('No Tahk belum diisi!','Warning');
            return false;
             
        }else{
          EnabledDetail();
          enabledHeading();    
          $('#selectedRow').val('-1');
          $('.form-submit').trigger('submit',['returnHid','submit','']);   
        }
               

    });
    $("#input-site-id").change();

    $("#btn-proses-tahk").click(function() {
        var tanggal_mulai = changeDateFormat('input-tanggal-mulai');
        var tanggal_akhir = changeDateFormat('input-tanggal-akhir');
        var tanggal_tahk  = changeDateFormat('input-tanggal-tahk');
        if ((tanggal_tahk < tanggal_mulai ) && (tanggal_tahk > tanggal_akhir)){
            jAlert('Tanggal tahk diluar masa kontrak','Warning');
            return false;
        }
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
                var full_kode = zero.pad(no_akhir)+'/'+site_id+'/TAHK/'+jenis_kontrak+'/'+lokasi+'/1/'+$('#input-month-id').val()+'-'+$('#input-year-id').val()+'.'+lokasi+'-'+user_id;
                $('#input-tahk-id').val(full_kode);
                disabledHeading();
            }
            });
        } 
    });
    $("#btn-proses-ppk").click(function() {
        var no_ppk = $("#input-ppk-id").val();
        loadData(no_ppk);
    });


    (function () {
    var qty;
    var index;
    var sisa;
    var sdbulan_ini;
    var harga;
    var jumlah_tahk;
    var jumlah_ppk;
      $(document).on('focus',"input[id^='input-qty']", function () {
        // Store the current value on focus and on change
        index = $(this).closest("tr").index();
        qty = $(this).autoNumeric('get');
        jumlah_ppk= $("#max_ppk"+index).val();
        jumlah_tahk = $("#input-jumlah-tahk"+index).autoNumeric('get');
        harga = $("#input-harga"+index).autoNumeric('get');;

        
     


    })
    $(document).on('focusout',"input[id^='input-qty']", function () {
        
        var qty2 = $("#input-qty"+index).autoNumeric('get');
        quantity = qty2 - qty;
        sisa = parseFloat(jumlah_ppk) - (parseFloat(quantity)+parseFloat(jumlah_tahk));
        if (sisa % 1 != 0){
          sisa = sisa.toFixed(2);
        }
        if (sisa < 0){
    
        $("#input-jumlah-sisa"+index).autoNumeric('set',$("#max_sisa"+index).val());
        $("#input-jumlah-tahk"+index).autoNumeric('set',$("#max_tahk"+index).val());
        $("#input-qty"+index).autoNumeric('set',$("#max_qty"+index).val());
        $("#input-subtotal"+index).autoNumeric('set',$("#max_subtotal"+index).val());        
        $("#input-harga-tahk"+index).autoNumeric('set',$("#max_harga_tahk"+index).val());
        $("#input-harga-sisa"+index).autoNumeric('set',$("#max_harga_sisa"+index).val());
   
            jAlert("Quantity melebihi sisa PPK","Warning");
      }else{
        sdbulan_ini = parseFloat(quantity)+parseFloat(jumlah_tahk);
        sdbulan_ini = sdbulan_ini.toFixed(2);
        $("#input-jumlah-tahk"+index).autoNumeric('set',sdbulan_ini);
        $("#input-jumlah-sisa"+index).autoNumeric('set',sisa);
        
        var subtotal = parseFloat(qty2) * parseFloat(harga);
        subtotal = subtotal.toFixed(2);
        $('#input-subtotal'+index).autoNumeric('set', subtotal);
        var harga_sisa = parseFloat(sisa)*parseFloat(harga);
        harga_sisa = harga_sisa.toFixed(2);
        $('#input-harga-sisa'+index).autoNumeric('set', harga_sisa);   
        var harga_sdbulan = parseFloat(sdbulan_ini)*parseFloat(harga);
        harga_sdbulan = harga_sdbulan.toFixed(2);
        $('#input-harga-tahk'+index).autoNumeric('set', harga_sdbulan);  
      }
      
      //hitung total
      var grandtotal=0;
       $("input[id^='input-subtotal']").each(function(){

         //subtotal = this.value;
         //subtotal = subtotal.replace(/\./g,'');    
         grandtotal += parseFloat($(this).autoNumeric('get'));     
       }); 

       grandtotal = grandtotal.toFixed(2);
       $("#total").autoNumeric('set', grandtotal); 
    });
})();
    // $(document).on('focus',"input[id^='input-qty']" ,function() {
    //   var index = $(this).closest("tr").index();
    //   var qty = $("#input-qty"+index).val();
    //   var jumlah_ppk= $("#max_ppk"+index).val();
    //   var jumlah_tahk = $("#input-jumlah-tahk"+index).val();
    //   var harga = $("#input-harga"+index).val();
    //   harga =harga.replace(/\./g, '');
    //   var sisa = parseFloat(jumlah_ppk) - (parseFloat(qty)+parseFloat(jumlah_tahk));
    //   if (sisa % 1 != 0){
    //     sisa = sisa.toFixed(2);
    //   }
    //   var sdbulan_ini = parseFloat(qty)+parseFloat(jumlah_tahk);

      
    //   //if quantitiy melebihi sisa PPK
    //   if (sisa < 0){
    //     jAlert("Quantity melebihi sisa PPK","Warning");
    //     $("#input-jumlah-sisa"+index).val($("#max_sisa"+index).val());
    //     $("#input-jumlah-tahk"+index).val($("#max_tahk"+index).val());
    //     $("#input-qty"+index).val($("#max_qty"+index).val());
    //     $("#input-subtotal"+index).val($("#max_subtotal"+index).val());        
    //     $("#input-harga-tahk"+index).val($("#max_harga_tahk"+index).val());
    //     $("#input-harga-sisa"+index).val($("#max_harga_sisa"+index).val());
    //   }else{
    //     $("#input-jumlah-tahk"+index).val(sdbulan_ini);
    //     $("#input-jumlah-sisa"+index).val(sisa);
    //     var subtotal = parseFloat(qty) * parseFloat(harga);
    //     $('#input-subtotal'+index).autoNumeric('set', subtotal);
    //     var harga_sisa = parseFloat(sisa)*parseFloat(harga);
    //     $('#input-harga-sisa'+index).autoNumeric('set', harga_sisa);   
    //     var harga_sdbulan = parseFloat(sdbulan_ini)*parseFloat(harga);
    //     $('#input-harga-tahk'+index).autoNumeric('set', harga_sdbulan);        
    //   }
      
    //   //hitung total
    //   var grandtotal=0;
    //    $("input[id^='input-subtotal']").each(function(){
    //      subtotal = this.value;
    //      subtotal = subtotal.replace(/\./g,'');    
    //      grandtotal += parseFloat(subtotal);     
    //    }); 
    //    $("#total").autoNumeric('set', grandtotal);          
    // });

    $('#cetak-action').click(function() {
      
        var no_tahk = $('#input-tahk-id').val();
        no_tahk = no_tahk.replace(new RegExp("/", 'g'),"_");
        var url =$("#urlCetak").val();
       
        var url = url+'/'+no_tahk;
        window.open(url);  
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
                                            +'<input type="text" id="max_tahk'+i+'" style="display:none;" value="0"/>'
                                            +'<input type="text" id="max_sisa'+i+'" style="display:none;" value="0"/>'
                                            +'<input type="text" id="max_harga_tahk'+i+'" style="display:none;" value="0"/>'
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
                                               +'<input id="input-activityPPK'+i+'"  name="activity[]"  class="form-control detail primary-key activity" style="cursor:pointer !important;width:150px;" >'
                                               +'<input type="hidden" id="hid-activityPPK'+i+'"  name="hid_activity[]"  class="form-control" style="width:150px;" >'                                                +'<span class="input-group-btn heading">'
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
                                          +'<input id="input-tm'+i+'" readonly="readonly" name="tm[]"  class="form-control detail" style="cursor:pointer !important;width:70px;" >'
                                          +'<input type="hidden" id="hid-tm'+i+'"  name="hid_tm[]"  class="form-control" style="width:50px;" >'
                                        +'</td>'
                                        +'<td>'
                                           +'<input id="input-satuan'+i+'"  name="satuan[]" readonly="readonly" class="form-control detail" style="cursor:pointer !important;width:75px;text-align:center" >'
                                        +'</td>'
                                        +'<td>'
                                           +'<input id="input-qty'+i+'"  name="jumlah[]"  class="form-control detail   currency2" style="width:75px;text-align:right;" >'
                                        +'</td>'
                                         +'<td>'
                                           +'<input id="input-jumlah-tahk'+i+'"  name="jumlah_tahk[]" readonly="readonly" class="form-control detail   currency2" style="width:150px;text-align:right;" >'
                                        +'</td>'  
                                        +'<td>'
                                           +'<input id="input-jumlah-sisa'+i+'"  name="jumlah_sisa[]" readonly="readonly" class="form-control detail currency2" style="width:150px;text-align:right;" >'
                                        +'</td>'  
                                        +'<td>'
                                           +'<input id="input-harga'+i+'"  name="harga[]" readonly="readonly" class="form-control detail currency2  " style="width:150px;text-align:right;" value="0" >'
                                        +'</td>'  
                                        +'<td>'
                                           +'<input id="input-subtotal'+i+'"  name="subtotal[]" readonly="readonly" class="form-control detail total currency2  " style="width:150px;text-align:right;" value="0" >'
                                        +'</td>'  
                                        +'<td>'
                                           +'<input id="input-harga-tahk'+i+'"  name="harga_tahk[]" readonly="readonly" class="form-control detail currency2  " style="width:150px;text-align:right;" value="0" >'
                                        +'</td>'  
                                        +'<td>'
                                           +'<input id="input-harga-sisa'+i+'"  name="harga_sisa[]" readonly="readonly" class="form-control detail currency2  " style="width:150px;text-align:right;" value="0">'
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

function reset_date(){
    var zero = new Padder(2);
    var d = new Date();
    var time = zero.pad(d.getDate()) + "/" + zero.pad(d.getMonth()+1) + "/" + d.getFullYear();
    $('#input-tanggal-tahk').val(time);
}
