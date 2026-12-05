$(document).ready(function() {
  
    $("#input-tanggal").mask("99/99/9999",{placeholder:"dd/mm/yyyy"});
    $('#total,#uang_muka,#sisa_pembayaran,#pot,#peny').autoNumeric('init', {aSep: '.', aDec: ','});

    //modal pt/site
    $( "#input-site-id,#btn-site" ).click(function() {  

        showAllrow("tbl-sel-id");
        $('#global-modal').modal('show');            
    });

    $('#tbl-sel-id tr').click(function (event) {    

        $('#input-invoice-id').val("");
        var id = $(this).attr('id');
        var name = $(this).attr('attrname');
        var no_lokasi = $(this).attr('class');
        if (typeof id !== "undefined") {
            $('#input-site-id').val($.trim(id));
            $('#input-site-name').val($.trim(name));
            $('#tmp-no-lokasi').val($.trim(no_lokasi));
            $('#global-modal').modal('hide');
        }
     });
    $('#optionLokasi2,optionLokasi1').click(function (event) {
        $('#input-invoice-id').val("");
    });
    //modal spb
    //modal aktifitas
    $(document).on('click', 'input[id^="no-spb"],button[id^="btn-spb"]' ,function() {
        var no_do = $("#input-do-id").val();

        if (no_do == ''){
            alert('No Do di pilih terlebih dahulu !...');
            return false;
        }
        $("#temp-id-spb").val($(this).attr('id'));
         showAllrow("tbl-sel-id-spb");
            $('#temp-id-spb').val($(this).closest('tr').attr('id'));
            var index = $(this).attr('id');
            var urlSpb = $("#urlSpb").val();
            var site_id = $('#input-site-id').val();
            var do_id = $('#input-do-id').val();          
            do_id = do_id.replace(new RegExp("/", 'g'),"_");
            $.ajax({ // ajax call starts
                url: urlSpb+'/'+site_id+'/'+do_id+'/open', // JQuery loads serverside.php
                dataType: 'json', // Choosing a JSON datatype
                data: null,
                success: function(data) // Variable data contains the data we get from serverside
                { 
                    var html = '';    
                    var dor     =   new Array;
                    var n = data.spbdata.length;
                    if (n != 0) {
                        $('#tbl-sel-id-spb').html('');
                        $.each(data.spbdata, function(i,row){ 
                            html +='<tr name="'+row.no_sj+'#'+number_format(row.bruto, 2, ',', '.' )+'#'+number_format(row.tarra, 2, ',', '.' )+'#'+number_format(row.potongan, 2, ',', '.' )+'#'+number_format(row.bersih, 2, ',', '.' )+'#'+number_format(row.harga, 0, ',', '.' )+'#'+number_format(row.total_harga, 0, ',', '.' )+'">'
                            html +='<td>'+row.no_sj+'</td></tr>';
                                                                                                    
                        });
                        $('#tbl-sel-id-spb').html(html);
                        $('#spb-modal').modal('show'); 
                        
                    }else{
                        alert('Nomor DO :'+do_id+' tidak memiliki SPB!...')
                    }
                }
            });   
       

    });

    $(document).on('click', '#tbl-sel-id-spb tr' ,function() {   
        var no_inv = $("#input-invoice-id").val();

        if (no_inv == ''){
            alert('Isi no invoice terlebih dahulu!...');
        }else{
            var explode = $(this).attr('name').split('#');
            var tempid = $('#temp-id-spb').val();
            var penampung = new Array();
            $("input:text[id^='no-spb']").each(function(){
               penampung.push($(this).val());
            });

            if(jQuery.inArray(explode[0], penampung )== -1){
                var tempFrom = tempid;
                var toRemove = 'no-spb';
                var result = tempFrom.replace(toRemove,'');
                $('#no-spb'+result).val(explode[0]);
                $('#no-brutto'+result).val(explode[1]);
                $('#no-tarra'+result).val(explode[2]);
                $('#no-potongan'+result).val(explode[3]);
                $('#no-bersih'+result).val(explode[4]);
                $('#no-harga'+result).val(explode[5]);
                $('#no-jumlah'+result).val(explode[6]);
                $('#spb-modal').modal('hide');    
                 is_show_sync(true,2,result);
            }else{
                alert('No SPB sudah di pilih!..');
            }           
        }
        hitungTotal();
        hitungSisaBayar();
     });

    $("#input-do-id").click(function() {
        var len = $('#tbl-input-row').length;
        var sat = $('#tbl-input-row tr:first').find('td:nth-child(3)').find('input:text').val();
  
        if (len >= 1  && sat != "" && typeof sat != 'undefined') {
            alert("Hapus detail terlebih dahulu");
            return false;
        }
        showAllrow("global-sel-id");
        var site_id = $('#input-site-id').val();
        var urlDO = $("#urlDO").val();
        if (typeof site_id === "undefined" || site_id.length == 0) {
            alert('site kosong!');
            return false;
        }

        $.ajax({ // ajax call starts
            url: urlDO+'/'+site_id+'/2', // JQuery loads serverside.php
            dataType: 'json', // Choosing a JSON datatype
            data: null,
            success: function(data) // Variable data contains the data we get from serverside
            { 
                var dor     =   new Array;
                var n = data.doListData.length;
                if (n != 0) {
                    $('#global-modal-label').text('List DO.');
                    $('#tbl-sel-id-do').html('');

                    var html = "";
                    $.each(data.doListData, function(i,row){
                        $('#tbl-sel-id-do').append('<tr id='+$.trim(row.no_do)+' um='+$.trim(row.uang_muka)+'><td>'+$.trim(row.no_do)+'</td></tr>');
                    });

  
                    $('#do-modal').modal('show');
                    //modalTipe = '1';  
                }else{
                    alert('No DO Masih Kosong!');
                }
            }
        }); 
    });

    $("#btn-do").click(function() {
        var len = $('#tbl-input-row').length;
        var sat = $('#tbl-input-row tr:first').find('td:nth-child(3)').find('input:text').val();
  
        if (len >= 1  && sat != "" && typeof sat != 'undefined') {
            alert("Hapus detail terlebih dahulu");
            return false;
        }
        $("#input-do-id").trigger("click");
    });

    $(document).on('click', '#tbl-sel-id-do tr' ,function() {
        var id = $(this).attr('id');
        var um = $(this).attr('um');
        if (typeof id !== "undefined") {
            $('#input-do-id').val($.trim(id));
            $('#uang_muka').autoNumeric('set', $.trim(um));
            $('#do-modal').modal('hide');
        }
    });


     $("#btn-npk1").click(function() {
        showAllrow("global-sel-id");
        var site_id = $('#input-site-id').val();

   
        $.ajax({ // ajax call starts
            url: $(this).attr('url'), // JQuery loads serverside.php
            dataType: 'json', // Choosing a JSON datatype
            type:'POST',
            data: 'kode_pt='+site_id,
            success: function(data) // Variable data contains the data we get from serverside
            { 
                var dor     =   new Array;
                var n = data.data.length;
                if (n != 0) {
                    $('#global-modal-label').text('List Karyawan');
                    $('#tbl-sel-id-npk').html('');
                    $('#tbl-sel-id-npk').append('<tbody>');
                    var html = "";

                    $.each(data.data, function(i,row){
                     
                       $('#tbl-sel-id-npk').append('<tr><td>'+$.trim(row.no_npk)+'</td><td>'+$.trim(row.nama)+'</td><td class="display:none;">'+$.trim(row.nama_jabatan)+'</td></tr>');
                    });
                    $('#tbl-sel-id-npk').append(html);
                    $('#tbl-sel-id-npk').append('</tbody>');
                    $('#npk-modal').modal('show');
                     
                }
            }
        }); 
    });
    
    $(document).on('keyup',"#pot" ,function() {
        hitungSisaBayar();
    });

    $(document).on('keyup',"#peny" ,function() {
        hitungSisaBayar();
    });

    $(document).on('click', '#tbl-sel-id-npk tr' ,function() {
        var row = $(this).find('td').map(function() {
           return $(this).text();
        }).get();
        $('#kode_npk1').val($.trim(row[0]));
        $('#nama_npk1').val($.trim(row[1]));
        $('#npk-modal').modal('hide');
        
    });

    $("#genInvoice").click(function() {
        var site_id = $('#input-site-id').val();
        var no_lokasi = $('#tmp-no-lokasi').val();
        var lokasi = $('input[id^="optionLokasi"]:checked').val();

        var url = $('#urlGen').val();
        var no_akhir = 0;
        if (typeof site_id === "undefined" || site_id.length == 0 || typeof lokasi === "undefined") {
            alert('site atau lokasi masih kosong !..');
            return false;
        }

        $.ajax({ // ajax call starts
            url: url+'/'+site_id, // JQuery loads serverside.php
            dataType: 'json', // Choosing a JSON datatype
            data: null,
            success: function(data) // Variable data contains the data we get from serverside
            { 
                var dor     =   new Array;

                var n = data.invData.length;
                var zero = new Padder(3);
                if (n != 0) {
                    $.each(data.invData, function(i,row){
                        no_akhir = parseInt(row.no_akhir)+1;
                    });
                }else{
                    no_akhir = 1;
                }

                var zero2 = new Padder(2);
                var user_id = zero2.pad($('#input-user-id').val());

                
                var full_kode = 'INV.'+zero.pad(no_akhir)+'.'+lokasi+'/'+site_id+'/'+$('#input-month-id').val()+'-'+$('#input-year-id').val()+'.'+no_lokasi+'-'+user_id;
                $('#input-invoice-id').val(full_kode);
            }
        }); 
    });
    
    // tombol tambah baris
     $( "#btn-add-row" ).click(function() {

    
            //debugger;
            len = $('#fixed-table tr:last').attr('id');           

            if (typeof len == 'undefined'){
               var i = 0;     
               var baris= 0;
            }else{
               var i = parseInt(len) + 1;    
               var baris = $('input[id^="no-spb"]').length; 
            }
            

            var input_id = "input-npk-idkar"+i;
            var input_name = "input-npk-namakar"+i;
            var input_chbox = "chk-box"+i;
      

             $('#tbl-input-row').append('<tr id="'+i+'">'
                                    +'<td align="center" valign="center" style="width:30px;">'
                                        +'<input type="checkbox" class="detail" id="chk-box'+i+'"/>'
                                    +'</td>'
                                     +'<td> '
                                        +'<button id="btn-sync-a'+i+'" type="button" class="btn btn-sync btn-sm detail" value="0">'
                                            +'<p id="sync-a'+i+'" class="fa  fa-rotate-right" style="margin:0 0 0px;"></p>'
                                            +'<p id="de-sync-a'+i+'" class="fa  fa-refresh" style="margin:0 0 0px;display:none;" ></p>'
                                        +'</button>'
                                   +' </td>'
                                    +'<td>'
                                        +'<div class="input-group custom-search-form">'
                                            +'<input class="form-control detail" id="no-spb'+i+'" readonly="readonly"  style="cursor:pointer;width:250px;   " name="spb[]" >'
                                            +'<input type="hidden" class="form-control" id="hid-no-spb'+i+'" readonly="readonly"  style="width:250px;   " name="hid_spb[]" >'

                                            +'<span class="input-group-btn">'
                                                +'<button id="btn-spb'+i+'" class="btn btn-default detail" type="button" >'
                                                    +'<i class="fa fa-chevron-down"></i>'
                                                +'</button>'
                                            +'</span>'
                                        +'</div>'
                                    +'</td>'
                                     +'<td>'
                                         +'<input class="form-control" id="no-brutto'+i+'" readonly="readonly"  style="width:100px; text-align:right;" name="brutto[]">'
                                    +'</td>'
                                    +'<td>'
                                        +'<input class="form-control detail" id="no-tarra'+i+'" readonly="readonly"  style="width:100px; text-align:right;" name="tarra[]">'
                                    +'</td> '                                  
                                   +' <td>'
                                        +'<input class="form-control detail" id="no-potongan'+i+'" readonly="readonly" style="width:100px; text-align:right;"  name="potongan[]">'
                                    +'</td>'
                                    +'<td>'
                                        +'<input class="form-control detail" id="no-bersih'+i+'" readonly="readonly" style="width:100px; text-align:right;" name="bersih[]">'
                                    +'</td>'
                                    +'<td>'
                                       +'<input class="form-control detail" id="no-harga'+i+'" readonly="readonly" style="width:100px; text-align:right;" name="harga[]">'
                                    +'</td>'
                                    +'<td>'
                                        +'<input class="form-control detail total'+i+'" id="no-jumlah'+i+'" readonly="readonly" style="width:150px; text-align:right;"  name="jumlah[]">'
                                    +'</td>'                                    
                                +'</tr> ');
            var jum = parseInt(baris)+1;
            $('#jml').html('Jumlah Baris :'+jum);


         $('.dataTables_scrollBody').scrollTop(99999999);
    });

    $('#cetak-action').click(function() {
        if($("p[id^='sync-a']").is(':visible'))
        {
            alert('Simpan invoice dan detail terlebih dahulu...!');
            return false;
    
        }else{
            var no_inv = $('#input-invoice-id').val();
            var kode_pt = $('#input-site-id').val();
            no_inv = no_inv.replace(new RegExp("/", 'g'),"_");
            var url =$("#urlCetak").val();
           
            var url = url+'/'+no_inv+'/'+kode_pt;
            window.open(url);
        }
    });

    $('#cetak-action2').click(function() {
        if($("p[id^='sync-a']").is(':visible'))
        {
            alert('Simpan invoice dan detail terlebih dahulu...!');
            return false;
    
        }else{
            var no_inv = $('#input-invoice-id').val();
            var kode_pt = $('#input-site-id').val();
            no_inv = no_inv.replace(new RegExp("/", 'g'),"_");
            var url =$("#urlCetak2").val();
           
            var url = url+'/'+no_inv+'/'+kode_pt;
            window.open(url);
        }
    });
     $('#cetak-action3').click(function() {
        if($("p[id^='sync-a']").is(':visible'))
        {
            alert('Simpan invoice dan detail terlebih dahulu...!');
            return false;
    
        }else{
            var no_inv = $('#input-invoice-id').val();
            var kode_pt = $('#input-site-id').val();
            no_inv = no_inv.replace(new RegExp("/", 'g'),"_");
            var url =$("#urlCetak3").val();
           
            var url = url+'/'+no_inv+'/'+kode_pt;
            window.open(url);
        }
    });

});

function hitungTotal(){
    var total=0;
    $("#fixed-table > tbody  > tr").each(function() {
       subtotal = $(this).children("td:eq(8)").find("input").val();
       subtotal =  subtotal.replace(/\./g,''); 
       total = total + parseInt(subtotal);

    });
    
    $('#total').autoNumeric('set', total); 
    $('#txtTotal').val(total);
}

function hitungSisaBayar(){
    var sisa_bayar = 0;
    var dp = $('#uang_muka').autoNumeric('get');
    var total = $('#total').autoNumeric('get');
    var pot = $('#pot').autoNumeric('get');
    var peny = $('#peny').autoNumeric('get');

    penyesuaian = parseFloat(peny);

    sisa_bayar = total-dp-pot+penyesuaian;
    $('#sisa_pembayaran').autoNumeric('set', sisa_bayar);
}


    
