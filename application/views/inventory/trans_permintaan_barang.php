<?php 
    $disabled="";
    if (isset($h_flag) && $h_flag == '2'){
        $disabled = "disabled";
    }
?>
<!-- untuk commit -->
<!-- Page-Level Demo Scripts - Notifications - Use for reference -->
<script src="<?php echo base_url();?>js/main/global_modal.js"></script>
<script src="<?php echo base_url();?>js/main/global_component.js"></script>
<script src="<?php echo base_url();?>js/main/global_proses.js"></script>
<script>
$(document).ready(function() {
    load_masking();

    $(document).on('click', '#global-sel-id tr' ,function() {
        var row = $(this).find('td').map(function() {
           return $(this).text();
        }).get();

        var modal = $('#global-sel-id').attr('modal');
        if (modal == 'site_list') {
            if (typeof row[0] !== "undefined" && row[1] != "") {
                $('#kode_pt').val($.trim(row[0]));
                get_site_name('<?php echo site_url("accounting/get_accounting_pt_name"); ?>',$.trim(row[0]),$.trim(row[1]));
                $('#no_lokasi').val($.trim(row[2]));
                $('#global-modal').modal('hide');

                var url = '<?php echo site_url("accounting/get_by_pt"); ?>/'+$.trim(row[0]);
                $.ajax({ // ajax call starts
                    type : 'POST',
                    url: url, // JQuery loads serverside.php
                    dataType: 'json', // Choosing a JSON datatype
                    data: null,
                    success: function(data) // Variable data contains the data we get from serverside
                    {   
                        var n = data.data.length;
                        if (n != 0) {
                            $.each(data.data, function(i,row){
                                $('#max_value').val(row.nilai);
                            });
                        }else{
                            $('#max_value').val('0');
                        }
                    }
                });
            }
        }else if (modal == 'list_currency') {
            if (typeof row[0] !== "undefined") {
                $('#kode_uang').val($.trim(row[0]));
                $('#global-modal').modal('hide');
            }
        }else if (modal.indexOf('list_suplier') >= 0) {
            if (typeof row[0] !== "undefined") {
                var index = modal.replace('list_suplier','');
                $('#kode_suplier'+index).val($.trim(row[0]));
                $('#nama_suplier'+index).val($.trim(row[1]));
                $('#global-modal').modal('hide');
            }
        }else if (modal.indexOf('list_npk') >= 0) {
            if (typeof row[0] !== "undefined") {
                var index = modal.replace('list_npk','');
                $('#kode_npk'+index).val($.trim(row[0]));
                $('#nama_npk'+index).val($.trim(row[1]));
                $('#global-modal').modal('hide');
            }
        }else if (modal == 'list_ppb') {
            if (typeof row[0] !== "undefined") {
                $("#keterangan").val(row[1]);
                $('#kode_ppb').val($.trim(row[0]));
                $('#global-modal').modal('hide');
                // /load_data(row[0]);
            }
        }else if (modal.indexOf('list_barcode') >= 0) {
            if (typeof row[0] !== "undefined") {
                var index = modal.replace('list_barcode','');
                var list = new Array();
                $("input[id^='kode_barcode']").each(function() {
                   list.push($(this).val());
                });

                if(jQuery.inArray($.trim(row[0]),list) != -1){
                    jAlert('KODE BARCODE SUDAH DIPAKAI!','Warning');
                    return false;
                }

                $('#kode_barcode'+index).val($.trim(row[0]));
                $('#kode_jenis'+index).val($.trim(row[1]));
                $('#kode_barang'+index).val($.trim(row[2]));
                $('#nama_barang'+index).val($.trim(row[3]));
                $('#nama_satuan'+index).val($.trim(row[6]));
                $('#global-modal').modal('hide');
            }
        }   

    });

    $(document).on('focusout',"input[id^='qty']" ,function() {
        var index = $(this).attr('id').replace('qty','');
        var qty = $(this).autoNumeric('get');
        var qty_max = $(this).next('input').autoNumeric('get');
        var kode_jenis = $('#kode_jenis'+index).val();

        if (parseFloat(qty) > parseFloat(qty_max) && kode_jenis != '401' && kode_jenis != '999') {
            jAlert('Tidak bisa melebihi jumlah maximum!','Warning');
            $(this).autoNumeric('set',qty_max);
            return false;
        }else{
            calculate_pertama();
            calculate_kedua();
            calculate_ketiga();
        }

    });

    $(document).on('click',"input[id^='optionLokasi']" ,function() {
        var len = $('#table-body').length;
        var sat = $('#table-body tr:first').find('td:nth-child(4)').find('input:text').val();
        if (len > 1 && (sat != "" || sat == '-')) {
            jAlert('HAPUS DETAIL TERLEBIH DAHULU!','Warning');
            return false;
        }else{
            reset_text_field(1);
        }
    });

    $(document).on('click',"input[id^='optionBbm']" ,function() {
        var len = $('#table-body').length;
        var sat = $('#table-body tr:first').find('td:nth-child(4)').find('input:text').val();
        if (len > 1 && (sat != "" || sat == '-')) {
            jAlert('HAPUS DETAIL TERLEBIH DAHULU!','Warning');
            return false;
        }else{
            reset_text_field(1);
        }
    });

    $(document).on('click',"input[id^='optionJenis']" ,function() {
        var len = $('#table-body').length;
        var sat = $('#table-body tr:first').find('td:nth-child(4)').find('input:text').val();
        if (len > 1 && (sat != "" || sat == '-')) {
            jAlert('HAPUS DETAIL TERLEBIH DAHULU!','Warning');
            return false;
        }else{
            reset_text_field(1);
        }
    });

    $(document).on('change',"#tgl_penunjukan" ,function() {
        var len = $('#table-body').length;
        var sat = $('#table-body tr:first').find('td:nth-child(4)').find('input:text').val();
        if (len > 1 && (sat != "" || sat == '-')) {
            jAlert('HAPUS DETAIL TERLEBIH DAHULU!','Warning');
            return false;
        }
    })

    $("#btn-ppb").click(function() {
        showAllrow("global-sel-id");
        var kode_pt = $('#kode_pt').val();

        if (typeof kode_pt === "undefined" || kode_pt.length == 0) {
            jAlert('KODE PT KOSONG!','Warning');
            return false;
        }else{
            var len = $('#table-body').length;
            var sat = $('#table-body tr:first').find('td:nth-child(4)').find('input:text').val();
            if (len > 1 && (sat != "" || sat == '-')) {
                jAlert('HAPUS DETAIL TERLEBIH DAHULU!','Warning');
                return false;
            }else{
                var url = '<?php echo site_url("inventory/get_list_ppb"); ?>';
                $.ajax({ // ajax call starts
                    type : 'POST',
                    url: url, // JQuery loads serverside.php
                    dataType: 'json', // Choosing a JSON datatype
                    data: 'kode_pt='+kode_pt+'&open=true',
                    success: function(data) // Variable data contains the data we get from serverside
                    {   
                        var n = data.data.length;
                        if (n != 0) {
                            $('#global-modal-label').text('LIST PPB');
                            $('#global-sel-id').html('');
                            $('#global-sel-id').append('<tbody>');
                            var html = "";
                            $.each(data.data, function(i,row){
                                $('#global-sel-id').append('<tr><td>'+$.trim(row.no_ppb)+'</td><td style="display:none;">'+$.trim(row.keterangan)+'</td></tr>');
                            });
                            $('#global-sel-id').append(html);
                            $('#global-sel-id').attr('modal','list_ppb');
                            $('#global-sel-id').append('</tbody>');
                            $('#global-modal').modal('show');
                        }else{
                            jAlert('LIST PPB KOSONG!', 'Warning');
                        }
                    }
                });
            } 
        }
    });
    
    $("#btn-proses").click(function() {
        var kode_pt = $('#kode_pt').val();
        var kode_ppb = $('#kode_ppb').val();

        if (typeof kode_pt === "undefined" || kode_pt.length == 0) {
            jAlert('KODE PT KOSONG!','Warning');
            return false;
        }else if (typeof kode_ppb === "undefined" || kode_ppb.length == 0) {
            jAlert('KODE PPB KOSONG!','Warning');
            return false;
        }else{
            var url = '<?php echo site_url("inventory/get_last_pr"); ?>';
            var param = $.param({ 'kode_pt' : kode_pt });
            $.ajax({ // ajax call starts
                type: 'POST',
                url: url, // JQuery loads serverside.php
                dataType: 'json', // Choosing a JSON datatype
                data: param,
                success: function(data) // Variable data contains the data we get from serverside
                {   
                    
                    var n = data.data.length;
                    var zero = new Padder(3);
                    var no_akhir = "1";
                    if (n != 0) {
                        $.each(data.data, function(i,row){
                            no_akhir = parseInt(row.no_akhir)+1;
                        });
                    }else{
                        no_akhir = 1;
                    }

                    var zero2 = new Padder(2);
                    var user = zero2.pad($('#user').val());
                    var lokasi = $('input[id^="optionLokasi"]:checked').val();
                    var no_lokasi = $('#no_lokasi').val();
                    var month = $('#month').val();
                    var year = $('#year').val();
                    var full_kode = 'PR.'+zero.pad(no_akhir)+'.'+lokasi+'/'+kode_pt+'/'+month+'-'+year+'.'+no_lokasi+'-'+user;
                    $('#kode_pr').val(full_kode);
                    $('#btn-proses').prop('disabled',true);
                    load_data(kode_ppb);
                }
            });    
        }
    });

    // $(document).on('focusout',"input[id^='qty']" ,function() {
    //     var lokasi = $('input[id^="optionLokasi"]:checked').val();
    //     if ($('#total1').autoNumeric('get') >30000000 && lokasi != '1' ) {
    //         $('#total1').autoNumeric('set','0');
    //     }

    //     if ($('#total2').autoNumeric('get') >30000000 && lokasi != '1' ) {
    //         $('#total2').autoNumeric('set','0');
    //     }

    //     if ($('#total3').autoNumeric('get') >30000000 && lokasi != '1' ) {
    //         $('#total3').autoNumeric('set','0');
    //     }
    // });

    // $(document).on('change',"input[id^='qty']" ,function() {
        
    // });

    $(document).on('change',"input[id^='harga_a']" ,function() {
        calculate_pertama($(this).attr('id'));
    });

    // $(document).on('focusout',"input[id^='harga_a']" ,function() {
    //     var lokasi = $('input[id^="optionLokasi"]:checked').val();
    //     if ($(this).autoNumeric('get') >30000000 && lokasi != '1' ) {
    //         $(this).autoNumeric('set','0');
    //     }
    // });

    $(document).on('change',"input[id^='harga_b']" ,function() {
        calculate_kedua($(this).attr('id'));
    });

    // $(document).on('focusout',"input[id^='harga_b']" ,function() {
    //     var lokasi = $('input[id^="optionLokasi"]:checked').val();
    //     if ($(this).autoNumeric('get') >30000000 && lokasi != '1' ) {
    //         $(this).autoNumeric('set','0');
    //     }
    // });

    $(document).on('change',"input[id^='harga_c']" ,function() {
        calculate_ketiga($(this).attr('id'));
    });

    // $(document).on('focusout',"input[id^='harga_c']" ,function() {
    //     var lokasi = $('input[id^="optionLokasi"]:checked').val();
    //     if ($(this).autoNumeric('get') >30000000 && lokasi != '1' ) {
    //         $(this).autoNumeric('set','0');
    //     }
    // });

    $(document).on('change',"input[id^='disc_a']" ,function() {
        calculate_pertama($(this).attr('id'));
    });

    $(document).on('change',"input[id^='disc_b']" ,function() {
        calculate_kedua($(this).attr('id'));
    });

    $(document).on('change',"input[id^='disc_c']" ,function() {
        calculate_ketiga($(this).attr('id'));
    });


//end//
});

function load_masking(){
    $('input[id^="harga_a"],input[id^="harga_b"],input[id^="harga_c"],input[id^="qty"],input[id^="disc"]').autoNumeric('init', {aSep: '.', aDec: ','});  
    $('input[id^="ongkos"]').autoNumeric('init', {aSep: '.', aDec: ','});  
    $('input[id^="total"]').autoNumeric('init', {aSep: '.', aDec: ','});  
}

function reset_text_field(level){
    if (level == '1') {
        $('#kode_pt').val('');
        $('#nama_pt').val('');
    }

    $('#kode_pr,#kode_suplier1,#kode_suplier2,#kode_suplier3,#nama_suplier1,#nama_suplier2,#nama_suplier3').val('');
    $('#ongkos1,#ongkos2,#ongkos3,#total1,#total2,#total3').autoNumeric('set', '0');
    $('#btn-proses').removeAttr('disabled');
    reset_data();
}

function calculate_pertama(those){

    var harga = 0;
    var ongkos=0;
    var lokasi = $('input[id^="optionLokasi"]:checked').val();
    $("input[id^='harga_a']").each(function(x,cow) {
   
        var index = $(this).closest('tr').attr('index');
        var kode_jenis = $("#kode_jenis"+index).val().toUpperCase();
        var qty = $('#qty'+index).autoNumeric('get');
        var disc = $('#disc_a'+index).autoNumeric('get');

        if ($.trim(kode_jenis) == '401'){
            ongkos += (parseFloat($(this).autoNumeric('get'))*parseFloat(qty));
        }else{

            discount = parseFloat(disc) * ($(this).autoNumeric('get') *parseFloat(qty))/ 100;
            harga += (parseFloat($(this).autoNumeric('get'))*parseFloat(qty) - discount);
        }
        
        
    });

    /*if(harga>30000000 && lokasi != '1' ){
        jAlert("HARGA MELEBIHI NILAI MAXIMUM UNTUK SITEa!", 'Warning');
        return false;
    }else{*/

       $('#total1').autoNumeric('set',harga.toFixed(2)); 
       $('#ongkos1').autoNumeric('set',ongkos.toFixed(2)); 
   /* }*/
}

function calculate_kedua(those){
    var harga = 0;
    var ongkos=0;
    var lokasi = $('input[id^="optionLokasi"]:checked').val();
    $("input[id^='harga_b']").each(function(x,cow) {

        var index = $(this).closest('tr').attr('index');
        var kode_jenis = $("#kode_jenis"+index).val().toUpperCase();
        var qty = $('#qty'+index).autoNumeric('get');
        var disc = $('#disc_b'+index).autoNumeric('get');
        
        if ($.trim(kode_jenis) == '401'){
            ongkos += (parseFloat($(this).autoNumeric('get'))*parseFloat(qty));
        }else{
            discount = parseFloat(disc) * ($(this).autoNumeric('get') *parseFloat(qty))/ 100;
            harga += (parseFloat($(this).autoNumeric('get'))*parseFloat(qty) - discount);
        }
    });

    // if(harga>30000000 && lokasi != '1' ){
    //     jAlert("HARGA MELEBIHI NILAI MAXIMUM UNTUK SITE!", 'Warning');
    //     return false;
    // }else{
       $('#total2').autoNumeric('set',harga.toFixed(2)) ;
       $('#ongkos2').autoNumeric('set',ongkos.toFixed(2)); 
    // }
}

function calculate_ketiga(those){
    var harga = 0;
    var ongkos=0;
    var lokasi = $('input[id^="optionLokasi"]:checked').val();
    $("input[id^='harga_c']").each(function(x,cow) {
        
        var index = $(this).closest('tr').attr('index');
        var kode_jenis = $("#kode_jenis"+index).val().toUpperCase();
        var qty = $('#qty'+index).autoNumeric('get');
        var disc = $('#disc_c'+index).autoNumeric('get');
        if ($.trim(kode_jenis) == '401'){
            ongkos += (parseFloat($(this).autoNumeric('get'))*parseFloat(qty));
        }else{
            discount = parseFloat(disc) * ($(this).autoNumeric('get') *parseFloat(qty))/ 100;
            harga += (parseFloat($(this).autoNumeric('get'))*parseFloat(qty)- discount);
        }
    });

    // if(harga>30000000 && lokasi != '1' ){
    //     jAlert("HARGA MELEBIHI NILAI MAXIMUM UNTUK SITE!", 'Warning');
    //     return false;
    // }else{
       $('#total3').autoNumeric('set',harga.toFixed(2));  
       $('#ongkos3').autoNumeric('set',ongkos.toFixed(2)); 

    // }
}

function add_row(){
    var len = $('#table-body tr:last').closest('tr').attr('index');
    var i = parseInt(len) + 1;
    var jum = parseInt(i)+1;
    var data = ['-','-','-','-','-','0','0','0','0','0','0','0'];
    append_table(i,data);

    $('#jml').html('Jumlah Baris :'+jum);
    load_masking();
}

function remove_row(){
    $('input[id^="chk-box"]:checked').closest('tr').remove();
    if ($('input[id^="chk-box"]').closest('table tr').length == 0) {
        reset_data();
    };

    
    calculate_pertama(''); 
    calculate_kedua('');  
    calculate_ketiga('');

    
    var len = $('#table-body tr').length;
    var jum = parseInt(len);
    $('#jml').html('Jumlah Baris :'+jum);
}

function reset_data(){
    $('#table-body').html("");
    var data = ['-','-','-','-','-','0','0','0','0','0','0','0'];
    append_table(0,data);

    $('#jml').html('Jumlah Baris :'+1);
    
}

function complete_transaction(){
    $('.form-submit :input').not('#btn-batal,#btn-new,button[id^="btn-print"]').attr('disabled','disabled');
    $('#blok-key').show();
    $("button[id^='btn-sync']").each(function(){
        var id = $(this).attr('id');
        update_notlock('#'+id,2);
    });

    $(".primary-key").each(function(){
        var value = $(this).val();
        $(this).next().val(value);
    });
}

function reset_transaction(){
    $('.form-submit :input').not('#btn-proses').removeAttr('disabled');
    $('#blok-key').hide();
    $("button[id^='btn-sync']").each(function(){
        var id = $(this).attr('id');
        update_notlock('#'+id,1);
    });
}

function replicate_hidden(button){
    var value = $(button).closest('tr').find('.primary-key').val();
    $(button).closest('tr').find('.hidden-key').val(value);
}

function load_data(data){
    var kode_pt = $('#kode_pt').val();
    var kode_ppb = $.trim(data);

    var url = '<?php echo site_url("inventory/get_detail_ppb_for_pr"); ?>';
    var param = $.param({ 'kode_pt' : kode_pt, 'kode_ppb' : kode_ppb });

    $.ajax({ // ajax call starts
        type : 'POST',
        url: url, // JQuery loads serverside.php
        dataType: 'json', // Choosing a JSON datatype
        data: param,
        success: function(data) // Variable data contains the data we get from serverside
        {   
            var dor = new Array;
            var n = data.data.length;
            if (n != 0) {
                $('#table-body').html('');
                var jenis_ppb ='1';
                $.each(data.data, function(i,row){
         
                    jumlah = parseFloat(row.jumlah) - parseFloat(row.jml_pr);
                  
                    var data = [$.trim(row.kode_barcode),
                                    $.trim(row.kode_jenis),
                                    $.trim(row.kode_barang),
                                    $.trim(row.nama_barang),
                                    $.trim(row.satuan),
                                    $.trim(jumlah),
                                    '0','0','0','0','0','0'];
                    append_table(i,data);
                    jenis_ppb = row.jenis_ppb;
                });
                    
                $("#optionJenis"+jenis_ppb).attr('checked', true);
                $('#global-modal').modal('hide');
            }else{
                reset_data();
                $('#kode_ppb').val(kode_ppb);
                jAlert('DETAIL PPB KOSONG!', 'Warning');
                $('#global-modal').modal('hide');
            }
        }
    }); 
}

function append_table(x,data){
    readonly="";
    if(data[1] != '-'){
        readonly = 'readonly="readonly"';
    }
    $('#table-body').append('<tr index="'+x+'">'
                                +'<td>'
                                    +'<input id="chk-box'+x+'" type="checkbox"/>'
                                    +'<div id="flag'+x+'" value="'+data[9]+'" class="flag"></div>'
                                +'</td>'
                                +'<td>'
                                    +'<button id="btn-sync'+x+'" type="button" class="btn btn-sync btn-sm" attr-coloumn="kode_pt#kode_pr#tgl_transaksi" attr-data="#head-modul :input">'
                                        +'<p id="sync'+x+'" class="fa  fa-rotate-right" style="margin:0 0 0px;" ></p>'
                                        +'<p id="de-sync'+x+'" class="fa  fa-refresh" style="margin:0 0 0px;display:none" ></p>'
                                    +'</button>'
                                +'</td>'
                                +'<td>'
                                    +'<div class="input-group custom-search-form">'
                                        +'<input class="primary-key form-control width-180" id="kode_barcode'+x+'" name="kode_barcode[]" readonly="readonly" value="'+data[0]+'">'
                                        +'<input class="hidden-key form-control" id="kode_hidden'+x+'" name="kode_hidden[]" style="display:none;" value="'+data[0]+'">'
                                        +'<span class="input-group-btn">'
                                            +'<button id="btn-barcode'+x+'" class="btn btn-default btn-modal" type="button" url="<?php echo site_url('inventory/get_barcode_detail'); ?>" label="LIST BARCODE" attr-required="#kode_pt,input[id^=\'optionJenis\']:checked,#kode_bagian" attr-coloumn="kode_pt" attr-table="kode_barcode#kode_jenis#kode_barang#nama_barang#harga#custom1#custom2" attr-target="list_barcode'+x+'" attr-param="kode_jenis=401&kode_jenis2=999">'
                                                +'<i class="fa fa-chevron-down"></i>'
                                            +'</button>'
                                        +'</span>'
                                    +'</div>'
                                +'</td>'
                                +'<td>'
                                    +'<input id="kode_jenis'+x+'" name="kode_jenis[]" class="form-control field-container width-60" value="'+data[1]+'" readonly="readonly">'
                                +'</td>'
                                +'<td>'
                                    +'<input id="kode_barang'+x+'" name="kode_barang[]" class="form-control field-container width-60" value="'+data[2]+'" readonly="readonly">'
                                +'</td>'
                                +'<td>'
                                    +'<input id="nama_barang'+x+'" name="nama_barang[]" class="form-control field-container width-180" value="'+data[3]+'" readonly="readonly">'
                                +'</td>'
                                +'<td><input id="nama_satuan'+x+'" '+readonly+' name="nama_satuan[]" class="form-control field-container width-60"  value="'+data[4]+'"></td>'
                                +'<td>'
                                    +'<input id="qty'+x+'" name="qty[]" class="form-control number-container width-100" value="'+data[5]+'">'
                                    +'<input id="qty_max'+x+'" name="qty_max[]" style="display:none;" value="'+data[5]+'">'
                                +'</td>'

                                +'<td><input id="harga_a'+x+'" name="harga_a[]" class="form-control number-container width-140" type="text" value="'+data[6]+'"/></td>'
                                +'<td><input id="disc_a'+x+'" name="disc_a[]" class="form-control number-container width-60" type="text" value="'+data[9]+'"/></td>'
                                +'<td><input id="harga_b'+x+'" name="harga_b[]" class="form-control number-container width-140" type="text" value="'+data[7]+'"/></td>'
                                +'<td><input id="disc_b'+x+'" name="disc_b[]" class="form-control number-container width-60" type="text" value="'+data[10]+'"/></td>'
                                +'<td><input id="harga_c'+x+'" name="harga_c[]" class="form-control number-container width-140" type="text" value="'+data[8]+'"/></td>' 
                                +'<td><input id="disc_c'+x+'" name="disc_c[]" class="form-control number-container width-60" type="text" value="'+data[11]+'"/></td>' 
                            +'</tr>');
    load_masking();
}



function reset_total_suplier(){
    $('#total1').autoNumeric('set', '0');
    $('#total2').autoNumeric('set', '0');
    $('#total3').autoNumeric('set', '0');
}

</script>
<h1 class="page-header">Purchase Request (PR)</h1>
<h5><a href="<?php echo site_url('inventory');?>">Inventory</a> / Purchase Request (PR)</h5>
<div class="panel panel-default">
    <div class="panel-heading header-container">
        <div class="row">
            <div class="col-sm-12 col-md-12 col-lg-12 col-xs-12">
                <div class="form-inline">
                    <center>
                        <label style="font-size:24px;" class="header-label">Purchase Request (PR)</label>
                        <div class="form-group">
                            <div id="blok-key" class="col-md-2" <?php if (isset($h_flag) && $h_flag == '2'){echo trim("style='display:block;'");}else{echo trim("style='display:none;'");}?>>
                                <img style="height:24px" src="<?php echo base_url();?>img/key.png">
                            </div>
                        </div>
                    </center>
                </div>
            </div>
        </div>
    </div>
    <div class="panel-body">
        <div class="backdrop"></div><div class="modals"><img src="<?php echo base_url();?>/img/loading.gif" alt="" title="" /></div>
        <form role="form" action="<?php echo site_url('inventory/proses_detail_pr'); ?>"  method="POST" class="form-submit" name="" sync="sync">
            <!--##-->
            <div id="top-modul">
                <input id="modul" value="trans" style="display:none;"/>
                <input id="h_flag" value="<?php if(isset($h_flag)){ echo $h_flag; }else{ echo '1'; }?>" style="display:none;"/>
               <input id="method" name="method" value="insert:all" style="display:none;"/>
                <input id="u_delete" style="display:none;" value="<?php echo site_url("inventory/trans_permintaan_barang"); ?>">
                <input id="user" style="display:none;" value="<?php echo $this->session->userdata['logged_in']['iduser']; ?>">
                <input id="month" style="display:none;" value="<?php echo date("m"); ?>">
                <input id="year" style="display:none;" value="<?php echo  date("Y"); ?>">
                <input name="tipe" style="display:none;" value="2">
            </div>
            <!--##-->  
            <div class="row-fluid">
                <div id="head-modul">
                <!--TOP COL-->
                    <div class="col-sm-12 col-md-12 col-lg-12 col-xs-12">
                        <div class="pembungkus">
                            <div class="row">
                                <div class="col-sm-12 col-md-12 col-lg-12 col-xs-12">
                                    <div class="form-inline pembungkus-lokasi" style="float:left;">
                                        <label>Domisili &nbsp;&nbsp;&nbsp;&nbsp;: </label>
                                        <div class="form-group">
                                        <?php 
                                        $lokasi_1 = '';
                                        $lokasi_2 = 'checked';
                                        if (isset($kode_lokasi)){
                                            if ($kode_lokasi == 1) {
                                                $lokasi_1 = 'checked';
                                                $lokasi_2 = '';
                                            }
                                        }
                                        ?>
                                            <label class="radio-inline">
                                                <input <?php echo $disabled; ?> type="radio" name="optionLokasi" id="optionLokasi1" value="1" <?php echo $lokasi_1; ?>>HO
                                            </label>
                                            <label class="radio-inline">
                                                <input <?php echo $disabled; ?> type="radio" name="optionLokasi" id="optionLokasi2" value="2" <?php echo $lokasi_2; ?>>SITE
                                            </label>
                                        </div>
                                        <label style="margin-left:20px;color:red;">BBM : </label>
                                        <div class="form-group">
                                        <?php 
                                        $bbm1 = 'checked';
                                        $bbm2 = '';
                                        if (isset($kode_bbm)){
                                            if ($kode_bbm == 2) {
                                                $bbm1 = '';
                                                $bbm2 = 'checked';
                                            }
                                        }
                                        ?>
                                            <label class="radio-inline">
                                                <input <?php echo $disabled; ?> type="radio" name="optionBbm" id="optionBbm1" value="1" <?php echo $bbm1; ?>>Ya
                                            </label>
                                            <label class="radio-inline">
                                                <input <?php echo $disabled; ?> type="radio" name="optionBbm" id="optionBbm2" value="2" <?php echo $bbm2; ?>>Tidak
                                            </label>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="separator">&nbsp;</div>
                        <div class="pembungkus">
                            <div class="row">
                                <div class="col-sm-12 col-md-12 col-lg-12 col-xs-12">
                                    <div class="form-inline pembungkus-lokasi" style="float:left;">
                                        <label style="color:red;">Jenis PR : </label>
                                        <div class="form-group">
                                        <?php 
                                        $jenis_pr1 = 'checked';
                                        $jenis_pr2 = '';
                                        if (isset($kode_tipe)){
                                            if ($kode_tipe == 2) {
                                                $jenis_pr1 = '';
                                                $jenis_pr2 = 'checked';
                                            }
                                        }
                                        ?>
                                            <label class="radio-inline">
                                                <input <?php echo $disabled; ?> type="radio"  name="optionJenis" id="optionJenis1" value="1" <?php echo $jenis_pr1; ?>>Inventory
                                            </label>
                                            <label class="radio-inline">
                                                <input <?php echo $disabled; ?> type="radio"   name="optionJenis" id="optionJenis2" value="2" <?php echo $jenis_pr2; ?>>Asset
                                            </label>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="separator">&nbsp;</div>
                        <div class="row">
                            <div class="col-sm-2 col-md-3 col-lg-2 col-xs-2">
                                <div class="form-group">
                                    <label>PT/SITE</label>
                                    <div class="input-group custom-search-form">
                                        <input class="form-control" id="kode_pt" name="kode_pt" value="<?php if(isset($kode_pt)){ echo $kode_pt; } ?>" readonly="readonly">
                                        <input class="n_need" id="no_lokasi" style="display:none;">
                                        <input class="n_need" id="max_value" value="0" style="display:none;">
                                        <span class="input-group-btn">
                                            <button <?php echo $disabled; ?> id="btn-pt" class="btn btn-default btn-modal" type="button" url="<?php echo site_url('accounting/list_site'); ?>" label="PT/SITE" attr-option="1" attr-table="kode_pt#no_lokasi#area#nama_pt#option_level" attr-hidden="no_lokasi#option_level" attr-target="site_list">
                                                <i class="fa fa-chevron-down"></i>
                                            </button>
                                        </span>
                                    </div>
                                </div>
                            </div>
                            <div class="col-sm-10 col-md-9 col-lg-10 col-xs-10">
                                <label>&nbsp;</label>
                                <div class="form-group">
                                    <input class="form-control n_need" readonly="readonly" id="nama_pt" value="<?php if(isset($site['nama_pt'])){ echo $site['nama_pt']; } ?>">
                                </div>
                            </div>
                        </div>
                        <div class="separator">&nbsp;</div>
                        <div class="separator">&nbsp;</div>
                    </div>
                    <!--LEFT COL-->
                    <div class="col-sm-6 col-md-6 col-lg-6 col-xs-6">
                        <div class="row">
                            <div class="col-sm-4 col-md-5 col-lg-4 col-xs-4">
                                <div class="form-group">
                                    <label>Tanggal</label>
                                    <input <?php echo $disabled; ?> readonly="readonly" id="tgl_transaksi" name="tgl_transaksi" class="form-control datetime" value="<?php if(isset($tgl_transaksi)){ echo $tgl_transaksi; }else{ echo date('d/m/Y'); }?>"/>
                                </div>
                            </div>
                            <div class="col-sm-3 col-md-3 col-lg-3 col-xs-3">
                                <div class="form-group">
                                    <label>Mata Uang</label>
                                    <div class="input-group custom-search-form">
                                        <input <?php echo $disabled; ?> class="form-control" id="kode_uang" name="kode_uang" value="<?php if(isset($kode_uang)){ echo $kode_uang; } ?>" readonly="readonly">
                                        <span class="input-group-btn">
                                            <button <?php echo $disabled; ?> id="btn-pt" class="btn btn-default btn-modal" type="button" url="<?php echo site_url('sales/get_list_currency'); ?>" label="Mata Uang" attr-table="mata_uang" attr-target="list_currency">
                                                <i class="fa fa-chevron-down"></i>
                                            </button>
                                        </span>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="separator">&nbsp;</div>
                        <div class="row">
                            <div class="col-sm-9 col-md-8 col-lg-9 col-xs-9">
                                <label>Nomor PPB.</label>
                                <div class="input-group custom-search-form">
                                    <input id="kode_ppb" name="kode_ppb" class="form-control" readonly="readonly" value="<?php if(isset($kode_ppb)){ echo $kode_ppb; } ?>" >
                                    <span class="input-group-btn">
                                        <button id="btn-ppb" class="btn btn-default" type="button" attr='open'>
                                            <i class="fa fa-chevron-down"></i>
                                        </button>
                                    </span>
                                </div>
                            </div>
                        </div>
                        <div class="separator">&nbsp;</div>
                        <div class="row">
                            <div class="col-sm-9 col-md-8 col-lg-9 col-xs-9">
                                <label>Nomor PR.</label>
                                <input id="kode_pr" name="kode_pr" class="form-control" readonly="readonly" value="<?php if(isset($kode_pr)){ echo $kode_pr; } ?>" >
                            </div>
                            <div class="col-sm-2 col-md-2 col-lg-2 col-xs-2">
                                <label style="visibility:hidden;">empty&nbsp;</label>
                                <button id="btn-proses" type="button" class="btn btn-success btn-sm" <?php if(isset($kode_pr)){ echo 'disabled="disabled"'; } ?>>Proses No PR. </button>
                            </div>
                        </div>
                        <div class="separator">&nbsp;</div>
                        <div class="row">
                            <div class="col-sm-4 col-md-5 col-lg-4 col-xs-4">
                                <label>Penunjukan</label>
                                <input <?php echo $disabled; ?> id="tgl_penunjukan" name="tgl_penunjukan" class="form-control datetime" value="<?php if(isset($tgl_required)){ echo $tgl_required; }else{ echo date('d/m/Y'); }?>"/>
                            </div>
                        </div>
                        <div class="separator">&nbsp;</div>
                        <div class="row">
                            <div class="col-sm-12 col-md-12 col-lg-12 col-xs-12">
                                <label>Keterangan</label>
                                <textarea <?php echo $disabled; ?> name="keterangan" id="keterangan" class="form-control n_need" rows="4" style="resize: none;height:290px;"><?php if(isset($keterangan)){ echo $keterangan; } ?></textarea>
                            </div>
                        </div>
                    </div>
                    <!--RIGHT COL-->
                    <div class="col-sm-6 col-md-6 col-lg-6 col-xs-6">
                    <?php 
                        $suplier_selected1 = 'checked';
                        $suplier_selected2 = '';
                        $suplier_selected3 = '';
                        if (isset($checked)){
                            if ($checked == 1) {
                                $suplier_selected1 = 'checked';
                                $suplier_selected2 = '';
                                $suplier_selected3 = '';
                            }else if($checked == 2){
                                $suplier_selected1 = '';
                                $suplier_selected2 = 'checked';
                                $suplier_selected3 = '';
                            }else{
                                $suplier_selected1 = '';
                                $suplier_selected2 = '';
                                $suplier_selected3 = 'checked';
                            }
                        }
                    ?>
                        <div class="pembungkus">
                            <div class="row">
                                <div class="col-sm-4 col-md-4 col-lg-4 col-xs-4">
                                    <label>Suplier - 1</label>
                                    <div class="input-group custom-search-form">
                                        <input id="kode_suplier1" name="kode_suplier1" class="form-control" readonly="readonly" value="<?php if(isset($kode_suplier1)){ echo $kode_suplier1; } ?>" >
                                        <span class="input-group-btn">
                                             <button <?php echo $disabled; ?> id="btn-supplier1" class="btn btn-default btn-modal" type="button" url="<?php echo site_url('inventory/get_suplier_detail'); ?>" label="List Suplier" attr-required="#kode_pt" attr-param="tipe=2" attr-coloumn="kode_pt" attr-table="kode_suplier#nama_suplier" attr-target="list_suplier1">
                                                <i class="fa fa-chevron-down"></i>
                                            </button>
                                        </span>
                                    </div>
                                </div>
                                <div class="col-sm-6 col-md-6 col-lg-6 col-xs-6">
                                    <label>&nbsp;</label>
                                    <div class="form-group">
                                        <input id="nama_suplier1" class="form-control" readonly="readonly" value="<?php if(isset($nama_suplier1)){ echo $nama_suplier1; }?>">
                                    </div>
                                </div>
                                <div class="col-sm-1 col-md-1 col-lg-1 col-xs-1">
                                    <label style="font-size:32px;margin-left:-16px;">OK</label>
                                    <input <?php echo $disabled; ?> type="radio" name="optionSuplier" id="optionSuplier1" value="1" <?php echo  $suplier_selected1; ?>>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-sm-7 col-md-7 col-lg-7 col-xs-7">
                                    <label>Total Harga / Ongkos Kirim</label>
                                    <div class="form-group">
                                        <input id="total1" name="total1" class="form-control number-container" readonly="readonly" value="<?php if(isset($harga_s1)){ echo $harga_s1; }else{ echo '0';} ?>">
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-sm-7 col-md-7 col-lg-7 col-xs-7">
                                    <div class="form-group">
                                        <input id="ongkos1" name="ongkos1" class="form-control number-container" readonly="readonly" value="<?php if(isset($ongkos_s1)){ echo $ongkos_s1; }else{ echo '0';} ?>">
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="separator">&nbsp;</div>
                        <div class="pembungkus">
                            <div class="row">
                                <div class="col-sm-4 col-md-4 col-lg-4 col-xs-4">
                                    <label>Suplier - 2</label>
                                    <div class="input-group custom-search-form">
                                        <input id="kode_suplier2" name="kode_suplier2" class="form-control" readonly="readonly" value="<?php if(isset($kode_suplier2)){ echo $kode_suplier2; } ?>" >
                                        <span class="input-group-btn">
                                            <button <?php echo $disabled; ?> id="btn-supplier2" class="btn btn-default btn-modal" type="button" url="<?php echo site_url('inventory/get_suplier_detail'); ?>" label="List Suplier" attr-required="#kode_pt" attr-param="tipe=2" attr-coloumn="kode_pt" attr-table="kode_suplier#nama_suplier" attr-target="list_suplier2">
                                                <i class="fa fa-chevron-down"></i>
                                            </button>
                                        </span>
                                    </div>
                                </div>
                                <div class="col-sm-6 col-md-6 col-lg-6 col-xs-6">
                                    <label>&nbsp;</label>
                                    <div class="form-group">
                                        <input id="nama_suplier2" class="form-control" readonly="readonly" value="<?php if(isset($nama_suplier2)){ echo $nama_suplier2; }?>">
                                    </div>
                                </div>
                                <div class="col-sm-1 col-md-1 col-lg-1 col-xs-1">
                                    <input <?php echo $disabled; ?> type="radio" name="optionSuplier" id="optionSuplier2" value="2" <?php echo  $suplier_selected2; ?>>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-sm-7 col-md-7 col-lg-7 col-xs-7">
                                    <label>Total Harga / Ongkos Kirim</label>
                                    <div class="form-group">
                                        <input id="total2" name="total2" class="form-control number-container" readonly="readonly" value="<?php if(isset($harga_s2)){ echo $harga_s2; }else{ echo '0';} ?>">
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-sm-7 col-md-7 col-lg-7 col-xs-7">
                                    <div class="form-group">
                                        <input id="ongkos2" name="ongkos2" class="form-control number-container" readonly="readonly" value="<?php if(isset($ongkos_s2)){ echo $ongkos_s2; }else{ echo '0';} ?>">
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="separator">&nbsp;</div>
                        <div class="pembungkus">
                            <div class="row">
                                <div class="col-sm-4 col-md-4 col-lg-4 col-xs-4">
                                    <label>Suplier - 3</label>
                                    <div class="input-group custom-search-form">
                                        <input id="kode_suplier3" name="kode_suplier3" class="form-control" readonly="readonly" value="<?php if(isset($kode_suplier3)){ echo $kode_suplier3; } ?>" >
                                        <span class="input-group-btn">
                                            <button <?php echo $disabled; ?> id="btn-supplier3" class="btn btn-default btn-modal" type="button" url="<?php echo site_url('inventory/get_suplier_detail'); ?>" label="List Suplier" attr-required="#kode_pt" attr-param="tipe=2" attr-coloumn="kode_pt" attr-table="kode_suplier#nama_suplier" attr-target="list_suplier3">
                                                <i class="fa fa-chevron-down"></i>
                                            </button>
                                        </span>
                                    </div>
                                </div>
                                <div class="col-sm-6 col-md-6 col-lg-6 col-xs-6">
                                    <label>&nbsp;</label>
                                    <div class="form-group">
                                        <input id="nama_suplier3" class="form-control" readonly="readonly" value="<?php if(isset($nama_suplier3)){ echo $nama_suplier3; }?>">
                                    </div>
                                </div>
                                <div class="col-sm-1 col-md-1 col-lg-1 col-xs-1">
                                    <input <?php echo $disabled; ?> type="radio" name="optionSuplier" id="optionSuplier3" value="3" <?php echo  $suplier_selected3; ?>>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-sm-7 col-md-7 col-lg-7 col-xs-7">
                                    <label>Total Harga / Ongkos Kirim</label>
                                    <div class="form-group">
                                        <input id="total3" name="total3" class="form-control number-container" readonly="readonly" value="<?php if(isset($harga_s3)){ echo $harga_s3; }else{ echo '0';} ?>">
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-sm-7 col-md-7 col-lg-7 col-xs-7">
                                    <div class="form-group">
                                        <input id="ongkos3" name="ongkos3" class="form-control number-container" readonly="readonly" value="<?php if(isset($ongkos_s3)){ echo $ongkos_s3; }else{ echo '0';} ?>">
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="separator">&nbsp;</div>
                    </div>
                </div>
            </div>
            <div class="row">&nbsp;</div>
            <div class="col-sm-12 col-md-12 col-lg-12 col-xs-12" style="margin-top:20px;">
                <div class="row" id="table-row">
                    <table id="table-fixed" class="table table-bordered table-hover"  style="margin-bottom:-5px;">
                        <thead>
                            <tr>
                                <th style="width:10px;">
                                    <input type="checkbox" id="check-all" <?php echo $disabled; ?>/>
                                </th>
                                <th></th>
                                <th><center>Barcode</center></th>
                                <th class="before">Jenis</th>
                                <th class="after">Kode</th>
                                <th>Nama Barang</th>
                                <th>Satuan</th>
                                <th>Qty</th>
                                <th>Harga 1</th>
                                <th>Disc (%) 1</th>
                                <th>Harga 2</th>
                                <th>Disc (%) 2</th>
                                <th>Harga 3</th>
                                <th>Disc (%) 3</th>
                            </tr>
                        </thead>
                        <tbody id="table-body">
                            <?php if (isset($countDetail) && $countDetail > 0) { ?>
                            <?php foreach ($detail as $key => $value) {
                                $flag = $value->flag;
                                $f1 = "";
                                $f2 = "display:none;";
                                $c = 'style="background-color:#CC0000"';
                                if ($flag == '2') {
                                    $c = 'style="background-color:#009900"';
                                    $f1 = "display:none";
                                    $f2 = "";
                                } 
                            ?>
                            <tr index="<?php echo $key; ?>">
                                <td>
                                    <input id="chk-box<?php echo $key; ?>" type="checkbox" <?php echo $disabled; ?>/>
                                    <div id="flag<?php echo $key; ?>" value="<?php echo $value->flag; ?>" class="flag"></div>
                                </td>
                                <td> 
                                    <button <?php echo $disabled; ?> id="btn-sync<?php echo $key; ?>" type="button" class="btn btn-sync btn-sm" attr-coloumn="kode_pt#kode_pr#tgl_transaksi" attr-data="#head-modul :input" <?php echo $c; ?>>
                                        <p id="sync<?php echo $key; ?>" class="fa  fa-rotate-right" style="margin:0 0 0px;<?php echo $f1; ?>" ></p>
                                        <p id="de-sync<?php echo $key; ?>" class="fa  fa-refresh" style="margin:0 0 0px;<?php echo $f2; ?>" ></p>
                                    </button>
                                </td>
                                <td>
                                    <div class="input-group custom-search-form">
                                        <input class="primary-key form-control width-180" id="kode_barcode<?php echo $key; ?>" name="kode_barcode[]" value="<?php echo $value->kode_barcode; ?>" readonly="readonly">
                                        <input class="hidden-key form-control"  id="kode_hidden<?php echo $key; ?>" name="kode_hidden[]" style="display:none;" value="<?php echo $value->kode_barcode; ?>">
                                        <span class="input-group-btn">
                                            <button <?php echo $disabled; ?> id="btn-barcode<?php echo $key; ?>" class="btn btn-default btn-modal" type="button" url="<?php echo site_url('inventory/get_barcode_detail'); ?>" label="LIST BARCODE" attr-required="#kode_pt,input[id^='optionJenis']:checked,#kode_bagian" attr-coloumn="kode_pt" attr-table="kode_barcode#kode_jenis#kode_barang#nama_barang#harga#custom1#custom2" attr-target="list_barcode<?php echo $key; ?>" attr-param="kode_jenis=401&kode_jenis2=999">
                                                <i class="fa fa-chevron-down"></i>
                                            </button>
                                        </span>
                                    </div>
                                </td>
                                <td><input id="kode_jenis<?php echo $key; ?>" name="kode_jenis[]" class="form-control field-container width-60" value="<?php echo $value->kode_jenis; ?>" readonly="readonly"></td>
                                <td><input id="kode_barang<?php echo $key; ?>" name="kode_barang[]" class="form-control field-container width-60" value="<?php echo $value->kode_barang; ?>" readonly="readonly"></td>
                                <td><input id="nama_barang<?php echo $key; ?>" name="nama_barang[]" class="form-control field-container width-180" value="<?php echo $value->nama_barang; ?>" readonly="readonly"></td>
                                <td><input <?php echo $disabled; ?> readonly="readonly" id="nama_satuan<?php echo $key; ?>" name="nama_satuan[]" class="form-control field-container width-60"  maxlength="10" value="<?php echo $value->satuan; ?>"></td>
                                <td>
                                    <input <?php echo $disabled; ?> id="qty<?php echo $key; ?>" name="qty[]" class="form-control number-container width-100" value="<?php echo $value->jumlah; ?>">
                                    <input id="qty_max<?php echo $key; ?>" name="qty_max[]" style="display:none;" value="<?php echo $value->jumlah; ?>">
                                </td>
                                <td><input <?php echo $disabled; ?> id="harga_a<?php echo $key; ?>" name="harga_a[]" class="form-control number-container width-160" type="text" value="<?php echo $value->satuan_s1_harga; ?>"/></td>
                                <td><input <?php echo $disabled; ?> id="disc_a<?php echo $key; ?>" name="disc_a[]" class="form-control number-container width-60" type="text" value="<?php echo $value->disc1; ?>"/></td>
                                <td><input <?php echo $disabled; ?> id="harga_b<?php echo $key; ?>" name="harga_b[]" class="form-control number-container width-160" type="text" value="<?php echo $value->satuan_s2_harga; ?>"/></td>
                                <td><input <?php echo $disabled; ?> id="disc_b<?php echo $key; ?>" name="disc_b[]" class="form-control number-container width-60" type="text" value="<?php echo $value->disc2; ?>"/></td>
                                <td><input <?php echo $disabled; ?> id="harga_c<?php echo $key; ?>" name="harga_c[]" class="form-control number-container width-160" type="text" value="<?php echo $value->satuan_s3_harga; ?>"/></td>   
                                <td><input <?php echo $disabled; ?> id="disc_c<?php echo $key; ?>" name="disc_c[]" class="form-control number-container width-60" type="text" value="<?php echo $value->disc3; ?>"/></td> 
                            </tr>
                            <?php } ?>
                            <?php }else{ ?>
                            <tr index="0">
                                <td>
                                    <input id="chk-box0" type="checkbox"/>
                                    <div id="flag0" value="1" class="flag"></div>
                                </td>
                                <td> 
                                    <button id="btn-sync0" type="button" class="btn btn-sync btn-sm" attr-coloumn="kode_pt#kode_pr#tgl_transaksi" attr-data="#head-modul :input">
                                        <p id="sync0" class="fa  fa-rotate-right" style="margin:0 0 0px;"></p>
                                        <p id="de-sync0" class="fa  fa-refresh" style="margin:0 0 0px;display:none;"></p>
                                    </button>
                                </td>
                                <td>
                                    <div class="input-group custom-search-form">
                                        <input class="primary form-control width-180" id="kode_barcode0" name="kode_barcode[]" readonly="readonly">
                                        <input class="last form-control" id="kode_hidden0" name="kode_hidden[]"  style="display:none;">
                                        <span class="input-group-btn">
                                            <button id="btn-barcode0" class="btn btn-default btn-modal" type="button" url="<?php echo site_url('inventory/get_barcode_detail'); ?>" label="LIST BARCODE" attr-required="#kode_pt,input[id^='optionJenis']:checked,#kode_bagian" attr-coloumn="kode_pt" attr-table="kode_barcode#kode_jenis#kode_barang#nama_barang#harga#custom1#custom2" attr-target="list_barcode0" attr-param="kode_jenis=401&kode_jenis2=999">
                                                <i class="fa fa-chevron-down"></i>
                                            </button>
                                        </span>
                                    </div>
                                </td>
                                <td><input id="kode_jenis0" name="kode_jenis[]" class="form-control field-container width-60" readonly="readonly"></td>
                                <td><input id="kode_barang0" name="kode_barang[]" class="form-control field-container width-60" readonly="readonly"></td>
                                <td><input id="nama_barang0" name="nama_barang[]" class="form-control field-container width-180" readonly="readonly"></td>
                                <td><input id="nama_satuan0" readonly="readonly"  name="nama_satuan[]" class="form-control field-container width-60"></td>
                                <td>
                                    <input id="qty0" name="qty[]" class="form-control number-container width-100" value=0>
                                    <input id="qty_max0" name="qty_max[]" style="display:none;" value="0">
                                </td>
                                <td><input id="harga_a0" name="harga_a[]" class="form-control number-container width-140" type="text" value=0></td>
                                <td><input id="disc_a0" name="disc_a[]" class="form-control number-container width-60" type="text" value=0></td>
                                <td><input id="harga_b0" name="harga_b[]" class="form-control number-container width-140" type="text" value=0></td>
                                <td><input id="disc_b0" name="disc_b[]" class="form-control number-container width-60" type="text" value=0></td>
                                <td><input id="harga_c0" name="harga_c[]" class="form-control number-container width-140" type="text" value=0></td>  
                                <td><input id="disc_c0" name="disc_c[]" class="form-control number-container width-60" type="text" value=0></td>  
                            </tr>
                            <?php } ?>
                        </tbody>
                    </table>
                </div>
            </div>
            <div class="row">
                <div class="col-sm-12 col-md-12 col-lg-12 col-xs-12">
                    <p id="jml">Jumlah Baris : <?php if (isset($countDetail) && $countDetail > 0) { echo $countDetail; } else { echo '1'; } ?></p>
                </div>
            </div>
           <div class="row lower-container">
                <div class="col-sm-2 col-md-4 col-lg-2 col-xs-2">
                    <div class="form-group">
                        <label>Approved By,</label>
                        <div class="input-group custom-search-form">
                            <input <?php echo $disabled; ?> class="form-control" id="kode_npk1" name="kode_npk1" placeholder="NPK" value="<?php if(isset($kode_npk1)){ echo $kode_npk1; } ?>">
                            <span class="input-group-btn">
                                <button <?php echo $disabled; ?> id="btn-npk1" class="btn btn-default btn-modal" type="button" url="<?php echo site_url('payroll/get_biodata_short'); ?>" label="LIST NPK" attr-required="#kode_pt" attr-coloumn="kode_pt#" attr-table="no_npk#nama" attr-target="list_npk1" attr-param="util_auth=1">
                                    <i class="fa fa-chevron-down"></i>
                                </button>
                            </span>
                        </div>
                        <div class="form-group">
                            <label>&nbsp;</label>
                            <input class="form-control" id="nama_npk1" name="nama_npk1" value="<?php if(isset($nama_npk1)){ echo $nama_npk1; }?>" placeholder="Nama" readonly="readonly">
                        </div>
                    </div>
                </div>
                <div class="col-sm-2 col-md-4 col-lg-2 col-xs-2">
                    <div class="form-group">
                        <label>&nbsp;</label>
                        <div class="input-group custom-search-form">
                            <input <?php echo $disabled; ?> class="form-control" id="kode_npk2" name="kode_npk2" placeholder="NPK" value="<?php if(isset($kode_npk2)){ echo $kode_npk2; }?>">
                            <span class="input-group-btn">
                                <button <?php echo $disabled; ?> id="btn-npk2" class="btn btn-default btn-modal" type="button" url="<?php echo site_url('payroll/get_biodata_short'); ?>" label="LIST NPK" attr-required="#kode_pt" attr-coloumn="kode_pt" attr-table="no_npk#nama" attr-target="list_npk2" attr-param="util_auth=1">
                                    <i class="fa fa-chevron-down"></i>
                                </button>
                            </span>
                        </div>
                        <div class="form-group">
                            <label>&nbsp;</label>
                            <input class="form-control" id="nama_npk2" name="nama_npk2" value="<?php if(isset($nama_npk2)){ echo $nama_npk2; }?>" placeholder="Nama" readonly="readonly">
                        </div>
                    </div>
                </div>
                <div class="col-sm-2 col-md-4 col-lg-2 col-xs-2">
                    <div class="form-group">
                        <label>&nbsp;</label>
                        <div class="input-group custom-search-form">
                            <input <?php echo $disabled; ?> class="form-control" id="kode_npk3" name="kode_npk3" placeholder="NPK" value="<?php if(isset($kode_npk3)){ echo $kode_npk3; }?>">
                            <span class="input-group-btn">
                                <button <?php echo $disabled; ?> id="btn-npk3" class="btn btn-default btn-modal" type="button" url="<?php echo site_url('payroll/get_biodata_short'); ?>" label="LIST NPK" attr-required="#kode_pt" attr-coloumn="kode_pt" attr-table="no_npk#nama" attr-target="list_npk3" attr-param="util_auth=1">
                                    <i class="fa fa-chevron-down"></i>
                                </button>
                            </span>
                        </div>
                        <div class="form-group">
                            <label>&nbsp;</label>
                            <input class="form-control" id="nama_npk3" name="nama_npk3" value="<?php if(isset($nama_npk3)){ echo $nama_npk3; }?>" placeholder="Nama" readonly="readonly">
                        </div>
                    </div>
                </div>
                <div class="col-sm-2 col-md-4 col-lg-2 col-xs-2">
                    <div class="form-group">
                        <label>&nbsp;</label>
                        <div class="input-group custom-search-form">
                            <input <?php echo $disabled; ?> class="form-control" id="kode_npk4" name="kode_npk4" placeholder="NPK" value="<?php if(isset($kode_npk4)){ echo $kode_npk4; }?>">
                            <span class="input-group-btn">
                                <button <?php echo $disabled; ?> id="btn-npk4" class="btn btn-default btn-modal" type="button" url="<?php echo site_url('payroll/get_biodata_short'); ?>" label="LIST NPK" attr-required="#kode_pt" attr-coloumn="kode_pt" attr-table="no_npk#nama" attr-target="list_npk4" attr-param="util_auth=1">
                                    <i class="fa fa-chevron-down"></i>
                                </button>
                            </span>
                        </div>
                        <div class="form-group">
                            <label>&nbsp;</label>
                            <input class="form-control" id="nama_npk4" name="nama_npk4" value="<?php if(isset($nama_npk4)){ echo $nama_npk4; }?>" placeholder="Nama" readonly="readonly">
                        </div>
                    </div>
                </div>
                <div class="col-sm-2 col-md-4 col-lg-2 col-xs-2">
                    <div class="form-group">
                        <label>Request By,</label>
                        <div class="input-group custom-search-form">
                            <input <?php echo $disabled; ?> class="form-control" id="kode_npk5" name="kode_npk5" placeholder="NPK" value="<?php if(isset($kode_npk5)){ echo $kode_npk5; }?>">
                            <span class="input-group-btn">
                                <button <?php echo $disabled; ?> id="btn-npk5" class="btn btn-default btn-modal" type="button" url="<?php echo site_url('payroll/get_biodata_short'); ?>" label="LIST NPK" attr-required="#kode_pt" attr-coloumn="kode_pt" attr-table="no_npk#nama" attr-target="list_npk5" attr-param="util_auth=1">
                                    <i class="fa fa-chevron-down"></i>
                                </button>
                            </span>
                        </div>
                        <div class="form-group">
                            <label>&nbsp;</label>
                            <input class="form-control" id="nama_npk5" name="nama_npk5" value="<?php if(isset($nama_npk5)){ echo $nama_npk5; }?>" placeholder="Nama" readonly="readonly">
                        </div>
                    </div>
                </div>
            </div>
            <div class="row">&nbsp;</div>
            <div class="row">&nbsp;</div>
            <div class="row button-container">
                <div class="col-sm-9 col-md-8 col-lg-9 col-xs-9">
                    <button <?php echo $disabled; ?> id="btn-add-row" type="button" class="btn btn-primary btn-sm" data-toggle="tooltip" data-placement="top" title="Tambah Baris" style="margin-right:20px;">
                        <p class="fa fa-plus" style="margin:0 0 0px;"></p>
                    </button>
                    <button id='btn-print1' type="button" class="btn btn-primary btn-sm" attr-url="<?php echo site_url("inventory/cetak_pr"); ?>" attr-coloumn="kode_pt#kode_pr" modul="report#1" style="margin-left:20px;" data-toggle="tooltip" data-placement="top" title="Cetak ke layar">
                        <p class="fa fa-file-text" style="margin:0 0 0px;"></p>
                    </button>
                    <button id="btn-new" type="button" class="btn btn-primary btn-sm" url="<?php echo site_url('inventory/trans_permintaan_barang'); ?>" data-toggle="tooltip" data-placement="top" title="Transaksi baru">
                        <p class="fa fa-pencil" style="margin:0 0 0px;"></p>
                    </button>
                    <button <?php echo $disabled; ?> id="btn-delete" type="button" class="btn btn-danger btn-sm" data-toggle="tooltip" data-placement="top" title="Hapus transaksi" url="<?php echo site_url('inventory/trans_permintaan_barang'); ?>" attr-data="#kode_pt,#kode_pr,#tgl_transaksi,#kode_ppb">
                        <p class="fa fa-trash-o" style="margin:0 0 0px;"></p>
                    </button>
                    <button <?php echo $disabled; ?> id="btn-save" toogle="disable" type="button" class="btn btn-primary btn-sm" data-toggle="tooltip" data-placement="top" title="Simpan Semua" attr-coloumn="#kode_pt#kode_pr#kode_suplier1">
                        <p class="fa fa-save" style="margin:0 0 0px;"></p>
                    </button>
                </div>
                <div class="col-sm-3 col-md-4 col-lg-3 col-xs-3">
                    <button <?php echo $disabled; ?> id="btn-hapus" role="long" type="button" class="btn btn-danger btn-sm" style="background-color:#dd4b39;" attr-coloumn="kode_pt" attr-data="#kode_pt,#kode_pr,#tgl_transaksi">Hapus Detail </button>
                    <button id="btn-batal" role="long" type="button" class="btn btn-warning btn-sm" style="background-color:#C26304;" attr-coloumn="kode_pt" attr-data="#kode_pt,#kode_pr,#tgl_transaksi">Batal Simpan</button>
                </div>
            </div>
        </form>         
    </div>
</div>

<!-- Modal -->
<div class="modal fade" id="global-modal" tabindex="-1" role="dialog" aria-labelledby="global-modal-label" aria-hidden="true">
    <div id="o-width" class="modal-dialog" style="width:680px;">
        <div id="global-modal-content" class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
                <h4 class="modal-title" id="global-modal-label"><?php if(isset($site)){ echo 'List PT / SITE'; } ?></h4>
                <div>&nbsp;</div>
                <div class="input-group custom-search-form">                   
                    <input type="search" class="form-control" placeholder="Search..." name="filterModal" id="searchModal1" title="tbl-sel-id-mandor">
                    <span class="input-group-btn">
                    <button class="btn btn-default" type="submit" id='search_modal' title='global-sel-id#searchModal1'>
                        <i class="fa fa-search"></i>
                    </button>                           
                    </span>
                </div>
            </div>
            <div id="modal-container">
                <div class="modal-body" style="max-height:420px; overflow-y:auto; cursor:pointer;">
                    <table  class="table table-hover" id="global-sel-id" modal="">
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- /.modal -->