$(document).ready(function() {
    loadDelimiter();
    loadDate();
     $('#uang_muka').change(function(){
        hitung_total();
    });
     $(document).on('change',"input[id^='input-tanggal-mulai'],input[id^='input-tanggal-akhir']" ,function() {
        var tanggal_mulai = $("#input-tanggal-mulai").val();
        var tanggal_akhir = $("#input-tanggal-akhir").val();
    
        var selisih = datediff(tanggal_mulai,tanggal_akhir,'days');

        $("#hari_kalender").val(selisih);
    });
    $("#btn-proses").click(function() {

        var site_id = $('#input-site-id').val();
        var bulan = $('#input-month-id').val();
        var tahun = $('#input-year-id').val();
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
            url: url+'/'+site_id+'/'+bulan+'/'+tahun, // JQuery loads serverside.php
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
                var full_kode = zero.pad(no_akhir)+'/'+site_id+'/PK/'+jenis_kontrak+'/'+lokasi+'/1/'+$('#input-month-id').val()+'-'+$('#input-year-id').val()+'.'+lokasi+'-'+user_id;
                $('#input-spk-id').val(full_kode);
                disabledHeading();
            }
            });
        } 
    });
    $("#btn-proses-ppk").click(function() {
        var site_id = $('#input-site-id').val();
        var no_spk = $('#input-spk-id').val();
        var no_ppk = $('#input-ppk-id').val();
        if (typeof site_id === "undefined" || site_id.length == 0) {
            jAlert('Site masih kosong!','Warning');
            return false;
        }
        if (typeof no_spk === "undefined" || no_spk.length == 0) {
            jAlert('Spk masih kosong!','Warning');
            return false;
        }
        if (typeof no_ppk === "undefined" || no_ppk.length == 0) {
            jAlert('Ppk masih kosong!','Warning');
            return false;
        }
        
        var no_ppk = $("#input-ppk-id").val();
        loadData(no_ppk);
    });

    $(document).on('focusout',"input[id^='input-qty'],input[id^='input-harga']" ,function() {
       var index = $(this).closest("tr").index();
       var qty = $("#input-qty"+index).autoNumeric('get');
       var harga= $("#input-harga"+index).autoNumeric('get');
   
       var total =qty * harga;
       total=total.toFixed(2);
       $("#input-total"+index).autoNumeric('set', total);
       var grandtotal=0;
       $("input[id^='input-total']").each(function(){
          subtotal = this.value;
          subtotal = subtotal.replace(/\./g,'');    
          grandtotal += parseInt(subtotal);     
        }); 

        $("#total").autoNumeric('set', grandtotal);          
    });

    $('#cetak-action').click(function() {
      
        var no_kontrak = $('#input-spk-id').val();
        no_kontrak = no_kontrak.replace(new RegExp("/", 'g'),"_");
        var url =$("#urlCetak").val();
       
        var url = url+'/'+no_kontrak;
        window.open(url);  
    });
    $('#cetak-action2').click(function() {
      
        var no_kontrak = $('#input-spk-id').val();
        var dept = $('#input-dept').val();
        no_kontrak = no_kontrak.replace(new RegExp("/", 'g'),"_");
        var jenis = $("#input-jenis-kontrak").val();
        var url =$("#urlCetakKontrak").val();
       
        var url = url+'/'+no_kontrak+'/'+dept+'/'+jenis;
        window.open(url);  
    });
})

function loadData(no_ppk){
  $(".backdrop2").css("display","block");
  $(".modals2").css("display","block");
  //alert('change detected');
  var url = $("#urlLoadPpk").val();
  var param = "no_ppk="+no_ppk;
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
                           
                    $('#tbl-input-row').append('<tr id="'+i+'">'
                                        +'<td align="center" valign="center" style="width:30px;">'
                                            +'<input type="checkbox" class="detail" id="chk-box'+i+'"/>'
                                        +'</td>'                                  
                                        +'<td>'
                                            +'<input id="input-activity'+i+'"  readonly="readonly"name="activity[]"  class="form-control detail activity" style="cursor:pointer !important;width:150px;text-align:center;" value="'+row.jenis_pekerjaan+'">'
                                            +'<input type="hidden" id="hid-activity'+i+'"  name="hid_activity[]"  class="form-control" style="width:150px;" value="'+row.jenis_pekerjaan+'">'
                                        +'</td>'
                                        +'<td>'
                                           +'<input id="input-nama-pekerjaan'+i+'" name="nama_pekerjaan[]" readonly="readonly" class="form-control detail  "  style="cursor:pointer !important;width:300px;" value="'+row.nama_pekerjaan+'">'
                                        +'</td>'
                                       +' <td>'
                                           +'<input id="input-qty'+i+'"  name="qty[]"  readonly="readonly" class="form-control detail currency2" style="width:100px;text-align:right;" value="'+row.quantity+'">'
                                        +'</td>'
                                        +'<td>'
                                           +'<input id="input-satuan'+i+'"  name="satuan[]" readonly="readonly" class="form-control detail" style="cursor:pointer !important;width:50px;" value="'+row.satuan+'">'
                                        +'</td>'
                                        +'<td>'
                                           +'<input id="input-harga'+i+'"  name="harga[]" readonly="readonly" class="form-control detail number currency2 " style="width:150px;text-align:right;" value="'+row.harga+'">'
                                        +'</td>'
                                         +'<td>'
                                           +'<input id="input-total'+i+'"  name="total[]" readonly="readonly" class="form-control detail number currency2 total'+i+'" style="width:150px;text-align:right;" value="'+row.harga_total+'">'
                                        +'</td>   '       
                                   +' </tr>');
                });  
                loadDelimiter();
                hitung_total();
                var total = $("#total").val()
                total = total.replace(/\./g,'');  
          
                var terbilang = '# '+$.trim(to_text(total))+' Rupiah';
                $('#input-terbilang-id').val(terbilang);
                var d = new Date();
                var dateNow  = d.getDate()+'/'+(d.getMonth()+1)+'/'+d.getFullYear();

                $("#input-date").val(dateNow);
                len = $('#fixed-table tr:last').attr('id');           
                if (typeof len == 'undefined' ){
                    len = -1;
                }
                $("input[id^='input-qty']").focusout();
                var jum = parseInt(len)+1;
                $('#jml').html('Jumlah Baris :'+jum);
                $('body').scrollTop(99999999);
            }
          $(".backdrop2").css("display","none");
          $(".modals2").css("display","none");            
            
        }
    }); 

}

function hitung_total(){
    var grandTotal=0;
    var total = 0;
    $("input[id^='input-total']").each(function(){
      total = this.value;
      total = total.replace(/\./g,'');    
      grandTotal += parseInt(total);       
    });  
    var uang_muka =  $("#uang_muka").autoNumeric('get');
    grandTotal = grandTotal - uang_muka;
    $("#total").autoNumeric('set', grandTotal);
    $("#input-terbilang-id").val(to_text(grandTotal));
}
