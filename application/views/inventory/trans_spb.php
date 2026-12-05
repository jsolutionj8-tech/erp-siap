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
// tooltip demo
$(document).ready(function() {
    load_masking();

    $(document).on('click', '#global-sel-id tr' ,function() {
        var row = $(this).find('td').map(function() {
           return $(this).text();
        }).get();

        var modal = $('#global-sel-id').attr('modal');
        

        if (modal == 'site_list') {
            if (typeof row[0] !== "undefined" && row[1] != "") {
                if (typeof check_detail !== 'undefined' && $.isFunction(check_detail)) {
                    var result = check_detail();
                    if (result == false) {
                        return false;
                    };
                }

                $('#kode_pt').val($.trim(row[0]));
                get_site_name('<?php echo site_url("accounting/get_accounting_pt_name"); ?>',$.trim(row[0]),$.trim(row[1]));
                $('#no_lokasi').val($.trim(row[2]))
                $('#global-modal').modal('hide');
            }
        }else if (modal == 'site_list2') {
            if (typeof row[0] !== "undefined" && row[1] != "") {
                if (typeof check_detail !== 'undefined' && $.isFunction(check_detail)) {
                    var result = check_detail();
                    if (result == false) {
                        return false;
                    };
                }

                $('#kode_pt_mutasi').val($.trim(row[0]));
                $("#lokasi0").val($.trim(row[0]));
                get_site_name('<?php echo site_url("accounting/get_accounting_pt_name"); ?>',$.trim(row[0]),$.trim(row[1]),'nama_pt_mutasi');
                $('#no_lokasi').val($.trim(row[2]))
                $('#global-modal').modal('hide');
            }
        }else if (modal == 'bagian_list') {
            if (typeof row[0] !== "undefined") {

                if (typeof check_detail !== 'undefined' && $.isFunction(check_detail)) {
                    var result = check_detail();
                    if (result == false) {
                        return false;
                    };
                }
                var asset = $("input:radio[id='optionPembebanan2']").is(":checked")
                if(asset){
                    changeinput('2',$.trim(row[0]));
                }else{
                   changeinput('1',$.trim(row[0]));
                }   
                $('#kode_bagian').val($.trim(row[0]));
                $('#nama_bagian').val($.trim(row[1]));
                $('#global-modal').modal('hide');
            }
        }else if (modal.indexOf('list_lokasi') >= 0) {
              var asset = $("input:radio[id='optionPembebanan2']").is(":checked")

            // if(($.trim(row[5]) =='' || $.trim(row[5])=='-' || $.trim(row[5])=='null') && asset == false){
            //     jAlert("Kode blok belum diproses potensi panen pada aplikasi GRL, Proses potensi terlebih dahulu","Warning");
            // }else{
                if (typeof row[0] !== "undefined") {
                    var index = modal.replace('list_lokasi','');
                    var list = new Array();

                    $("input[id^='kode_barcode']").each(function() {
                        var param = $(this).val()+'#'+$(this).closest('tr').find("input[id^='lokasi']").val();
                        list.push(param);
                    });

                    var position = $('#kode_barcode'+index).val();
                    if(jQuery.inArray(position+'#'+$.trim(row[0]),list) != -1){
                        jAlert('KODE BARCODE SUDAH DIPAKAI!','Warning');
                        return false;
                    }

                    $('#lokasi'+index).val($.trim(row[0]));
                   
                    if(asset){
                        $('#jenis_lok'+index).val($.trim(row[1]));
                    }else{
                         $('#tm'+index).val($.trim(row[5]));
                        $('#bulan_tanam'+index).val($.trim(row[2]));
                        $('#tahun_tanam'+index).val($.trim(row[3]));
                        $('#periode_panen'+index).val($.trim(row[6]));
                        $('#jenis_lok'+index).val($.trim(row[7]));    
                    }
                    
           
                    $('#global-modal').modal('hide');

                }
            //}
        }else if (modal.indexOf('list_npk') >= 0) {
            if (typeof row[0] !== "undefined") {
                var index = modal.replace('list_npk','');
                $('#kode_npk'+index).val($.trim(row[0]));
                $('#nama_npk'+index).val($.trim(row[1]));
                $('#global-modal').modal('hide');
            }
        }else if (modal.indexOf('list_keterangan') >= 0) {
            if (typeof row[0] !== "undefined") {
                var index = modal.replace('list_keterangan','');
                $('#keterangan'+index).val($.trim(row[0]));
                $('#global-modal').modal('hide');
            }
        }else if (modal.indexOf('list_barcode') >= 0) {
            if (typeof row[0] !== "undefined") {
                var index = modal.replace('list_barcode','');
                var list = new Array();

                $("input[id^='kode_barcode']").each(function() {
                    var param = $(this).val()+'#'+$(this).closest('tr').find("input[id^='lokasi']").val();
                    list.push(param);
                });

                var position = $('#lokasi'+index).val();
                if(jQuery.inArray($.trim(row[0])+'#'+position,list) != -1){
                    jAlert('KODE BARCODE SUDAH DIPAKAI!','Warning');
                    return false;
                }

                set_harga_total(index,[$.trim(row[4])]);
                $('#kode_barcode'+index).val($.trim(row[0]));
                $('#kode_jenis'+index).val($.trim(row[1]));
                $('#kode_barang'+index).val($.trim(row[2]));
                $('#nama_barang'+index).val($.trim(row[3]));
                $('#satuan'+index).val($.trim(row[6]));
                $('#global-modal').modal('hide');
            }
        }else if (modal.indexOf('barcode_mutasi') >= 0) {
            if (typeof row[0] !== "undefined") {
                var index = modal.replace('barcode_mutasi','');
                var list = new Array();

                $("input[id^='barcode_mutasi']").each(function() {
                    var param = $(this).val()+'#'+$(this).closest('tr').find("input[id^='lokasi']").val();
                    list.push(param);
                });

                var position = $('#lokasi'+index).val();
                if(jQuery.inArray($.trim(row[0])+'#'+position,list) != -1){
                    jAlert('KODE BARCODE MUTASI SUDAH DIPAKAI!','Warning');
                    return false;
                }
                
                $('#barcode_mutasi'+index).val($.trim(row[0]));
                $('#global-modal').modal('hide');
            }
        }else if (modal.indexOf('list_jenis') >= 0) {
            if (typeof row[0] !== "undefined") {
                var index = modal.replace('list_jenis','');
                set_harga_total(index,[$.trim(row[4])]);
                $('#kode_barcode'+index).val('');
                $('#kode_jenis'+index).val($.trim(row[0]));
                $('#kode_barang'+index).val('');
                $('#nama_barang'+index).val('');
                $('#satuan'+index).val('');
                $('#global-modal').modal('hide');
            }
        }else if (modal.indexOf('list_barang') >= 0) {
            if (typeof row[0] !== "undefined") {
                var index = modal.replace('list_barang','');
                var list = new Array();

                $("input[id^='kode_barcode']").each(function() {
                    var param = $(this).val()+'#'+$(this).closest('tr').find("input[id^='lokasi']").val();
                    list.push(param);
                });

                var position = $('#lokasi'+index).val();
                if(jQuery.inArray($.trim(row[0])+'#'+position,list) != -1){
                    jAlert('KODE BARCODE SUDAH DIPAKAI!','Warning');
                    return false;
                }

                set_harga_total(index,[$.trim(row[4])]);
                $('#kode_barcode'+index).val($.trim(row[0]));
                $('#kode_jenis'+index).val($.trim(row[1]));
                $('#kode_barang'+index).val($.trim(row[2]));
                $('#nama_barang'+index).val($.trim(row[3]));
                $('#satuan'+index).val($.trim(row[6]));
                $('#global-modal').modal('hide');
            }
        }else if (modal.indexOf('list_nama') >= 0) {
            if (typeof row[0] !== "undefined") {
                var index = modal.replace('list_nama','');
                var list = new Array();

                $("input[id^='kode_barcode']").each(function() {
                    var param = $(this).val()+'#'+$(this).closest('tr').find("input[id^='lokasi']").val();
                    list.push(param);
                });

                var position = $('#lokasi'+index).val();
                if(jQuery.inArray($.trim(row[0])+'#'+position,list) != -1){
                    jAlert('KODE BARCODE SUDAH DIPAKAI!','Warning');
                    return false;
                }

                set_harga_total(index,[$.trim(row[4])]);
                $('#kode_barcode'+index).val($.trim(row[3]));
                $('#kode_jenis'+index).val($.trim(row[1]));
                $('#kode_barang'+index).val($.trim(row[2]));
                $('#nama_barang'+index).val($.trim(row[0]));
                $('#satuan'+index).val($.trim(row[6]));
                $('#global-modal').modal('hide');
            }
        }else if (modal.indexOf('list_satuan') >= 0) {
            
            if (typeof row[0] !== "undefined") {
                var index = modal.replace('list_satuan','');
                $('#satuan'+index).val($.trim(row[0]));
                $('#global-modal').modal('hide');
            }
        }else if (modal.indexOf('list_aktivitas') >= 0) {
            if (typeof row[0] !== "undefined" && row[2] == '5' ) {
                var index = modal.replace('list_aktivitas','');

                $('#kode_akt'+index).val($.trim(row[0]));
                $('#nama_akt'+index).val($.trim(row[5])+"-"+$.trim(row[1]));
                $('#global-modal').modal('hide');
            }
        }else if (modal.indexOf('list_afdelling') >= 0) {
            var index = modal.replace('list_afdelling','');

            $('#jenis_lok'+index).val($.trim(row[0]));    
            $('#lokasi'+index).val("");                
            $('#global-modal').modal('hide');
            }   
    });
    
    $(document).on('click',"input[id^='optionLokasi']" ,function() {
        if (typeof check_detail !== 'undefined' && $.isFunction(check_detail)) {
            var result = check_detail();
            if (result == false) {
                return false;
            }else{
                reset_text_field(1);
            }
        }
    });

    $(document).on('click',"input[id^='optionStatus']" ,function() {
        if (typeof check_detail !== 'undefined' && $.isFunction(check_detail)) {
            var result = check_detail();
            if (result == false) {
                return false;
            }else{
                reset_text_field(1);
            }
        }
    });


    $("input[id^='optionPembebanan']").click(function(e){
        
        if (typeof check_detail !== 'undefined' && $.isFunction(check_detail)) {
            var result = check_detail();
            if (result == false) {
                e.preventDefault();
                return false;
            }else{
                dept = $("#kode_bagian").val();
                changeinput($(this).val(),dept);
            }
        }
    });
    
    $("input[id^='statusMutasi']").click(function(e){
     
        if (typeof check_detail !== 'undefined' && $.isFunction(check_detail)) {
            var result = check_detail();
            if (result == false) {
                e.preventDefault();
                return false;
            }else{
                if ($(this).val() == 't') {
                    $('#btn-pt-mutasi').removeAttr('disabled');
                    $("button[id^='btn-lokasi']").attr('disabled','disabled');

                }else{
                   $('#btn-pt-mutasi').attr('disabled','disabled');
                   $("button[id^='btn-lokasi']").removeAttr('disabled');
                }
            }
        }
    });

    $("#btn-proses").click(function() {
        var kode_pt = $('#kode_pt').val();
        if (typeof kode_pt === "undefined" || kode_pt.length == 0) {
            jAlert('KODE PT KOSONG!','Warning');
            return false;
        }else{
            var url = '<?php echo site_url("inventory/get_last_spb"); ?>';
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

                    var full_kode = 'PB.'+zero.pad(no_akhir)+'.'+'2'+'/'+kode_pt+'/'+month+'-'+year+'.'+no_lokasi+'-'+user;
                    $('#kode_spb').val(full_kode);
                    $('#btn-proses').prop('disabled',true);
                }
            });    
        }
    });
//end//
});


function set_harga_total(index,data){
    if (data[0] == '') {
        data[0] = 0;
    };

    $('#harga'+index).val(data[0]);
    var total = (parseFloat($('#qty'+index).autoNumeric('get'))*parseFloat(data[0]));
    $('#total'+index).val(total);
}

$(document).on('change',"input[id^='qty']" ,function() {
    if ($(this).autoNumeric('get').length < 1 ) {
        jAlert('Qty kosong!', 'Warning');
    }else{
        var index = $(this).closest('tr').index();
        var data = $('#harga'+index).val();
        set_harga_total(index,[data]);  
    }
});

$(document).on('focusout',"input[id^='qty']" ,function() {
    if ($(this).autoNumeric('get').length < 1 ) {
        $(this).autoNumeric('set','0');
    }
});

function load_masking(){
    $('input[id^="qty"]').autoNumeric('init', {aSep: '.', aDec: ','});
}

function reset_text_field(level){
    if (level == '1') {
        $('#kode_pt').val('');
        $('#nama_pt').val('');
    }
    $('#kode_npk1').val('');
    $('#nama_npk1').val('');
    $('#kode_spb').val('');
    $('#btn-proses').removeAttr('disabled');
    reset_data();
}

function add_row(){
    var len = $('#table-body tr:last').closest('tr').attr('index');
    var i = parseInt(len) + 1;
    var jum = parseInt(i)+1;
    var mutasi = $("input[id^='statusMutasi']").val();

    if ($("#statusMutasi2").is(":checked")){
        lokasi = $("#kode_pt_mutasi").val();
    }else{
        lokasi='-';
    }
    var data = [lokasi,'','-','-','-','-','-','0','','0','0','1','-','-',''];
    append_table(i,data);

    
    $('#jml').html('Jumlah Baris :'+jum);
}

function remove_row(){
    $('input[id^="chk-box"]:checked').closest('tr').remove();
    if ($('input[id^="chk-box"]').closest('table tr').length == 0) {
        reset_data();
    };

    var len = $('#table-body tr').length;
    var jum = parseInt(len);
    $('#jml').html('Jumlah Baris :'+jum);
}

function reset_data(){
    $('#table-body').html("");
    var data = ['','','-','-','-','-','-','0','','0','0','1','-','-','','-'];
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
    $(button).closest('tr').find('.primary-key').each(function(){
        var value = $(this).val();
        $(this).closest('td').find('.hidden-key').val(value);
    });
    
}

function append_table(index,data){
    var chk_id = 'chk-box'+index;
    var sync_id = "btn-sync"+index;
    var icon1 = "sync"+index;
    var icon2 = "de-sync"+index;

    var lokasi_id = 'lokasi'+index;
    var barcode_id = 'kode_barcode'+index;
    var barcode_mutasi = 'barcode_mutasi'+index;
    var last_ida = 'kode_hiddena'+index;
    var last_idb = 'kode_hiddenb'+index;
    var jenis_id = 'kode_jenis'+index;
    var kode_id = 'kode_barang'+index;
    var nama_id = 'nama_barang'+index;
    var satuan_id = 'satuan'+index;
    var qty_id = 'qty'+index;
    var ket_id = 'keterangan'+index;
    var btn_id = 'btn-keterangan'+index;
    var harga_id = 'harga'+index;
    var total_id = 'total'+index;
    var jenis_lok = 'jenis_lok'+index;

    $('#table-body').append('<tr index="'+index+'">'
                                +'<td class="bottom">'
                                    +'<input id="'+chk_id+'" type="checkbox"/>'
                                    +'<div id="flag'+index+'" value="'+data[11]+'" class="flag"></div>'
                                +'</td>'
                                +'<td class="bottom">' 
                                    +'<button id="btn-sync'+index+'" type="button" class="btn btn-sync btn-sm" attr-coloumn="kode_pt#kode_spb#tgl_transaksi" attr-data="#head-modul :input">'
                                        +'<p id="'+icon1+'" class="fa  fa-rotate-right" style="margin:0 0 0px;"></p>'
                                        +'<p id="'+icon2+'" class="fa  fa-refresh" style="margin:0 0 0px;display:none;"></p>'
                                    +'</button>'
                                +'</td>'
                                +' <td>'
                                +'    <div class="input-group custom-search-form">'
                                +'        <input id="'+jenis_lok+'" name="jenis_lok[]" class="primary-key form-control field-container cursor-point width-100" value="'+data[14]+'" readonly="readonly">'
                                +'        <span class="input-group-btn">'
                                +'            <button id="btn-jenis-lok<?php echo $key; ?>" class="btn btn-default btn-modal" type="button" url="<?php echo site_url('landclear/list_afdelling'); ?>" label="List Afdelling" attr-required="#kode_pt" attr-coloumn="kode_pt" attr-table="afdelling"  attr-target="list_afdelling'+index+'" attr-param="">'
                                +'                <i class="fa fa-chevron-down"></i>'
                                +'            </button>'
                                +'        </span>'
                                +'        <input style="display:none;" id="tm<?php echo $key; ?>" name="tm[]" value="<?php echo $tm; ?>">'
                                +'    </div>'
                                +'</td> '
                                +'<td>'
                                    +'<div class="input-group custom-search-form">'
                                        +'<input id="'+lokasi_id+'" name="lokasi[]" class="primary-key form-control field-container cursor-point width-100" value="'+data[0]+'" readonly="readonly">'
                                        +'<input id="'+last_ida+'" name="kode_hiddena[]" class="hidden-key form-control" style="display:none;" value="'+data[2]+'">'
                                        +'<span class="input-group-btn">'
                                            +'<button id="btn-lokasi'+index+'" class="btn btn-default btn-modal" type="button" url="<?php echo site_url('landclear/list_master_blok'); ?>" label="List Lokasi" attr-required="#kode_pt" attr-param="optionJenis=2" attr-coloumn="kode_pt" attr-table="kode_identitas#kode_blok#luas#tm#bulan_tanam#tahun_tanam#periode_panen#afdelling" attr-hidden="bulan_tanam#tahun_tanam#periode_panen#afdelling" attr-target="list_lokasi'+index+'" attr-option="3">'
                                                +'<i class="fa fa-chevron-down"></i>'
                                            +'</button>'
                                        +'</span>'
                                        +'<input style="display:none;" id="tm'+index+'" name="tm[]" value="">'
                                    +'</div>'
                                +'</td>'
                                +'<td>'
                                +'    <div class="input-group custom-search-form">'
                                +'        <input readonly id="kode_akt'+index+'" name="kode_akt[]" class="form-control primary-key" style="width:140px;"  value="-">'
                                +'        <span class="input-group-btn">'
                                +'            <button id="btn-akt'+index+'" class="btn btn-default btn-modal button-disabled" type="button" url="<?php echo site_url('accounting/list_aktivitas'); ?>" label="List Aktivitas"  attr-required="#kode_pt" attr-coloumn="kode_pt"  attr-table="kode_activity#nama_activity#satuan#level#nilai_hk#nama_akumulasi" attr-hidden="nilai_hk#level#nama_akumulasi" attr-target="list_aktivitas'+index+'" attr-option="2">'
                                +'                    <i class="fa fa-chevron-down"></i>'
                                +'            </button>'
                                +'        </span>'
                                +'    </div>'
                                +'</td>'
                                +'<td><input readonly id="nama_akt'+index+'" name="nama_akt[]" class="form-control" type="text" style="width:420px;" value=""/></td>'
                                +'<td>'
                                    +'<div class="input-group custom-search-form">'
                                        +'<input class="form-control width-60" id="kode_jenis'+index+'" name="kode_jenis[]" readonly="readonly" value="'+data[3]+'">'
                                        +'<span class="input-group-btn">'
                                            +'<button id="btn-jenis'+index+'" class="btn btn-default btn-modal" type="button" url="<?php echo site_url('inventory/get_jenis_detail'); ?>" label="LIST JENIS"   attr-required="#kode_pt" attr-param="optionJenis=1" attr-coloumn="kode_pt" attr-table="kode_jenis#nama_jenis" attr-target="list_jenis'+index+'">'
                                            +'<i class="fa fa-chevron-down"></i>'
                                            +'</button>'
                                        +'</span>'
                                    +'</div>'
                                +'</td>'
                                +'<td>'
                                    +'<div class="input-group custom-search-form">'
                                        +'<input id="'+barcode_id+'" name="kode_barcode[]" class="primary-key form-control field-container cursor-point width-100" value="'+data[1]+'" readonly="readonly">'
                                        +'<input id="'+last_idb+'" name="kode_hiddenb[]" class="hidden-key form-control" style="display:none;" value="'+data[2]+'">'
                                        +'<span class="input-group-btn">'
                                            +'<button id="btn-barcode'+index+'" class="btn btn-default btn-modal" type="button" url="<?php echo site_url('inventory/get_barcode_detail'); ?>" label="LIST BARCODE"  attr-required="#kode_pt,#kode_jenis'+index+'" attr-required="#kode_pt" attr-param="optionJenis=1" attr-coloumn="kode_pt#optionJenis" attr-table="kode_barcode#kode_jenis#kode_barang#nama_barang#harga#custom1#custom2" attr-target="list_barcode'+index+'">'
                                                +'<i class="fa fa-chevron-down"></i>'
                                            +'</button>'
                                        +'</span>'
                                    +'</div>'
                                +'</td>'
                                +'<td>'
                                    +'<div class="input-group custom-search-form">'
                                        +'<input id="'+barcode_mutasi+'" name="kode_barcode_mutasi[]" class="primary-key form-control field-container cursor-point width-100" value="'+data[1]+'" readonly="readonly">'
                                        
                                        +'<span class="input-group-btn">'
                                            +'<button id="btn-barcode'+index+'" class="btn btn-default btn-modal" type="button" url="<?php echo site_url('inventory/get_barcode_detail'); ?>" label="LIST BARCODE"  attr-required="#kode_pt_mutasi" attr-required="#kode_pt" attr-param="optionJenis=1" attr-coloumn="kode_pt#optionJenis" attr-table="kode_barcode#kode_jenis#kode_barang#nama_barang#harga#custom1#custom2" attr-target="barcode_mutasi'+index+'">'
                                                +'<i class="fa fa-chevron-down"></i>'
                                            +'</button>'
                                        +'</span>'
                                    +'</div>'
                                +'</td>'

                                +'<td>'
                                    +'<div class="input-group custom-search-form">'
                                        +'<input class="form-control width-60" id="kode_barang'+index+'" name="kode_barang[]" readonly="readonly" value="'+data[4]+'">'
                                        // +'<span class="input-group-btn">'
                                        //     +'<button id="btn-barang'+index+'" class="btn btn-default btn-modal" type="button" url="<?php echo site_url('inventory/get_barcode_detail'); ?>" label="LIST KODE BARANG" attr-required="#kode_pt,#kode_jenis'+index+'" attr-param="optionJenis=1" attr-coloumn="kode_pt#kode_jenis'+index+'" attr-table="kode_barcode#kode_jenis#kode_barang#nama_barang#harga#custom1#custom2" attr-target="list_barang'+index+'">'
                                        //         +'<i class="fa fa-chevron-down"></i>'
                                        //     +'</button>'
                                        // +'</span>'
                                    +'</div>'
                                +'</td>'
                                +'<td>'
                                    +'<div class="input-group custom-search-form">'
                                        +'<input class="form-control width-180" id="nama_barang'+index+'" name="nama_barang[]" readonly="readonly" value="'+data[5]+'">'
                                        // +'<span class="input-group-btn">'
                                        //     +'<button id="btn-nama'+index+'" class="btn btn-default btn-modal" type="button" url="<?php echo site_url('inventory/get_barcode_detail'); ?>" label="LIST NAMA BARANG" attr-required="#kode_pt,#kode_bagian" attr-param="optionJenis=1"  attr-coloumn="kode_pt" attr-table="kode_barcode#kode_jenis#kode_barang#nama_barang#harga#custom1#custom2" attr-target="list_nama'+index+'">'
                                        //         +'<i class="fa fa-chevron-down"></i>'
                                        //     +'</button>'
                                        // +'</span>'
                                    +'</div>'
                                +'</td>'
                                +'<td>'
                                        +'<div class="input-group custom-search-form">'
                                            +'<input class="form-control width-100" id="'+satuan_id+'" name="satuan[]" readonly="readonly" value="'+data[6]+'">'
                                            +'<span class="input-group-btn">'
                                                +'<button id="btn-satuan'+index+'" class="btn btn-default btn-modal" type="button" url="<?php echo site_url('inventory/get_konversi_satuan'); ?>" label="LIST SATUAN" attr-required="#'+satuan_id+'" attr-coloumn="'+satuan_id+'" attr-table="satuan" attr-target="list_satuan'+index+'">'
                                                    +'<i class="fa fa-chevron-down"></i>'
                                                +'</button>'
                                            +'</span>'
                                        +'</div>'
                                    +'</td>'
                                +'<td>'
                                    +'<input id="'+qty_id+'" name="qty[]" class="form-control number-container width-100" value="'+data[7]+'">'
                                +'</td>'
                                +'<td>'
                                    +'<div class="input-group custom-search-form  width-160">'
                                        +'<input id="'+ket_id+'" name="keterangan[]" class="form-control number-container width-160" type="text" value="'+data[8]+'"/>'
                                        +'<span class="input-group-btn">'
                                            +'<button id="btn-keterangan'+index+'" class="btn btn-default btn-modal" type="button" url="<?php echo site_url('inventory/get_list_ket'); ?>" label="List Keterangan" attr-required="#kode_pt" attr-coloumn="kode_pt" attr-table="keterangan" attr-target="list_keterangan'+index+'">'
                                                +'<i class="fa fa-chevron-down"></i>'
                                            +'</button>'
                                        +'</span>'
                                    +'</div>'
                                    +'<input id="'+harga_id+'" style="display:none;" name="harga[]" class="form-control" value="'+data[9]+'">'
                                    +'<input id="'+total_id+'" style="display:none;" name="total[]" class="form-control" value="'+data[10]+'">'
                                    +'<input type="hidden" id="bulan_tanam'+index+'"  name="bulan_tanam[]"  class="form-control detail   " style="width:150px;text-align:right;" value="'+data[12]+'">'
                                   +'<input type="hidden" id="tahun_tanam'+index+'"  name="tahun_tanam[]"  class="form-control detail   " style="width:150px;text-align:right;" value="'+data[13]+'">'
                                   +'<input type="hidden" id="periode_panen'+index+'"  name="periode_panen[]"  class="form-control detail   " style="width:150px;text-align:right;" value="'+data[14]+'">'
                                +'</td>'
                            +'</tr>');

    load_masking();

    var pembebanan = $("input[id^='optionPembebanan']:checked").val();
    var dept = $("#kode_bagian").val();
    changeinput(pembebanan,dept);
}

function changeinput(val,dept=""){

        if (val == 1) {
            $('#dynamic-header').text('Lokasi');
            $("button[id^='btn-lokasi']").attr('label','List Lokasi');
            $("button[id^='btn-lokasi']").attr('url',"<?php echo site_url('landclear/list_master_blok'); ?>");
            $("button[id^='btn-lokasi']").attr('attr-table',"kode_identitas#kode_blok#luas#tm#bulan_tanam#tahun_tanam#periode_panen#afdelling");
            $("button[id^='btn-lokasi']").attr('attr-hidden',"kode_identitas#luas#periode_panen#afdelling");


            $('#dynamic-header2').text('Afdelling');
            $("button[id^='btn-jenis-lok']").attr('label','List Afdelling');
            $("button[id^='btn-jenis-lok']").attr('url',"<?php echo site_url('landclear/list_afdelling'); ?>");
            $("button[id^='btn-jenis-lok']").attr('attr-table',"afdelling");
            $("button[id^='btn-jenis-lok']").attr('attr-hidden',"");

        }else{
            $('#dynamic-header').text('Asset');
            $("button[id^='btn-lokasi']").attr('label','List Barcode');
            $("button[id^='btn-lokasi']").attr('url',"<?php echo site_url('inventory/get_barcode_detail'); ?>");
            $("button[id^='btn-lokasi']").attr('attr-table',"kode_barcode#kode_jenis#kode_barang#nama_barang#harga#custom1#custom2");

            if(dept=='4'){
                $('#dynamic-header2').text('Station');
                $("button[id^='btn-jenis-lok']").attr("attr-param", "is_pabrik=t");
            }else{
                $('#dynamic-header2').text('Jenis Asset');
                $("button[id^='btn-jenis-lok']").attr("attr-param", "is_pabrik=f");
            }   
            
            $("button[id^='btn-jenis-lok']").attr('label','List');
            $("button[id^='btn-jenis-lok']").attr('url',"<?php echo site_url('inventory/list_jenis_asset'); ?>");
            $("button[id^='btn-jenis-lok']").attr('attr-table',"kode_jenis#nama_jenis");
            $("button[id^='btn-jenis-lok']").attr('attr-hidden',"");
        }
    }
</script>
<h1 class="page-header">Slip Permintaan Barang</h1>
<h5><a href="<?php echo site_url('inventory');?>">Inventory</a> / Slip Permintaan Barang</h5>
<div class="panel panel-default">
    <div class="panel-heading header-container">
        <div class="row">
            <div class="col-sm-12 col-md-12 col-lg-12 col-xs-12">
                <div class="form-inline">
                    <center>
                        <label style="font-size:24px;" class="header-label">Slip Permintaan Barang</label>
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
        <form role="form" method="POST" action="<?php echo site_url('inventory/proses_detail_spb'); ?>"  method="POST" class="form-submit" name="" sync="sync">

             <!--##-->
            <div id="top-modul">
                <input id="modul" value="trans" style="display:none;"/>
                <input id="h_flag" value="<?php if(isset($h_flag)){ echo $h_flag; }else{ echo '1'; }?>" style="display:none;"/>
                <input id="method" name="method" value="insert:all" style="display:none;"/>
                <input id="u_delete" style="display:none;" value="<?php echo site_url("inventory/trans_ppb"); ?>">
                <input id="user" style="display:none;" value="<?php echo $this->session->userdata['logged_in']['iduser']; ?>">
                <input id="month" style="display:none;" value="<?php echo date("m"); ?>">
                <input id="year" style="display:none;" value="<?php echo  date("Y"); ?>">
            </div>
            <!--##-->  
            <div class="row-fluid">

                <div id="head-modul">
                    <!--TOP LEFT COL-->
                    <div class="col-sm-6 col-md-6 col-lg-6 col-xs-6">
                        <div class="pembungkus">
                            <div class="row">
                                <div class="col-sm-12 col-md-12 col-lg-12 col-xs-12">
                                    <div class="form-inline pembungkus-lokasi" style="float:left;">
                                        <label>Domisili &nbsp;&nbsp;&nbsp;&nbsp;: </label>
                                        <div class="form-group">
                                        <?php 
                                        $lokasi_1 = '';
                                        $lokasi_2 = 'checked';
                                        if (isset($domisili)){
                                            if ($domisili == 1) {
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

                                        <label style="margin-left:20px;color:red;">Status SPB : </label>
                                        <div class="form-group">
                                        <?php
                                        $status1 = 'checked';
                                        $status2 = ''; 
                                        if (isset($status_spb)){
                                            if ($status_spb == 2) {
                                                $status1 = '';
                                                $status2 = 'checked';
                                            }
                                        }
                                        ?>
                                            <label class="radio-inline">
                                                <input <?php echo $disabled; ?> type="radio" name="optionStatus" id="optionStatus1" value="1" <?php echo $status1; ?>>Open
                                            </label>
                                            <label class="radio-inline">
                                                <input <?php echo $disabled; ?> type="radio" name="optionStatus" id="optionStatus2" value="2" <?php echo $status2; ?>>Closed
                                            </label>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="separator">&nbsp;</div>
                        <div class="separator">&nbsp;</div>
                    </div>

                    <!--TOP RIGHT COL-->
                    <div class="col-sm-6 col-md-6 col-lg-6 col-xs-6">
                        <div class="pembungkus">
                            <div class="row">
                                <div class="col-sm-12 col-md-12 col-lg-12 col-xs-12">
                                    <div class="form-inline pembungkus-lokasi" style="float:left;">
                                        <label style="margin-left:20px;color:red;">Pembebanan : </label>
                                        <div class="form-group">
                                        <?php 
                                        $tipe1 = 'checked';
                                        $tipe2 = '';
                                        if (isset($pembebanan)){
                                            if ($pembebanan == 2) {
                                                $tipe1 = '';
                                                $tipe2 = 'checked';
                                            }
                                        }
                                        ?>
                                            <label class="radio-inline">
                                                <input <?php echo $disabled; ?> type="radio" name="optionPembebanan" id="optionPembebanan1" value="1" <?php echo $tipe1; ?>>Lokasi
                                            </label>
                                            <label class="radio-inline">
                                                <input <?php echo $disabled; ?> type="radio" name="optionPembebanan" id="optionPembebanan2" value="2" <?php echo $tipe2; ?>>Asset
                                                
                                            </label>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="separator">&nbsp;</div>
                        <div class="separator">&nbsp;</div>
                    </div>

                    <!--MID LEFT COL-->
                    <div class="col-sm-12 col-md-12 col-lg-12 col-xs-12">
                        <div class="row">
                            <div class="col-sm-2 col-md-3 col-lg-2 col-xs-2">
                                <div class="form-group">
                                    <label>PT/SITE</label>
                                    <div class="input-group custom-search-form">
                                        <input class="form-control" id="kode_pt" name="kode_pt" value="<?php if(isset($site_id)){ echo $site_id; } ?>" readonly="readonly">
                                        <input class="n_need form-control" id="no_lokasi" style="display:none;">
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
                                    <input class="form-control" readonly="readonly" id="nama_pt" value="<?php if(isset($site['nama_pt'])){ echo $site['nama_pt']; } ?>">
                                </div>
                            </div>
                        </div>
                        <div class="separator">&nbsp;</div>
                    </div>

                    <!--LEFT COL-->
                    <div class="col-sm-6 col-md-6 col-lg-6 col-xs-6">
                        <div class="row">
                            <div class="col-sm-4 col-md-4 col-lg-4 col-xs-4">
                                <label>Pemohon</label>
                                <div class="input-group custom-search-form">

                                    <input class="form-control" id="kode_npk1" name="kode_npk1" value="<?php if(isset($npk_pemohon)){ echo $npk_pemohon; } ?>" readonly="readonly">
                                    <span class="input-group-btn">
                                        <button <?php echo $disabled; ?> id="btn-npk1" class="btn btn-default btn-modal" type="button" url="<?php echo site_url('payroll/get_biodata_short'); ?>" label="list Pemohon" attr-required="#kode_pt" attr-coloumn="kode_pt" attr-table="no_npk#nama" attr-target="list_npk1" attr-param="util_auth=1">
                                            <i class="fa fa-chevron-down"></i>
                                        </button>
                                    </span>
                                </div>
                            </div>
                            <div class="col-sm-7 col-md-7 col-lg-7 col-xs-7">
                                <label>&nbsp;</label>
                                <div class="form-group">
                                    <input class="form-control" readonly="readonly" id="nama_npk1" value="<?php if(isset($nama_pemohon)){ echo $nama_pemohon; } ?>">
                                </div>
                            </div>
                        </div>
                        <div class="separator">&nbsp;</div>
                        <div class="row">
                            <div class="col-sm-8 col-md-7 col-lg-9 col-xs-8">
                                <label>Nomor SPB.</label>
                                <input id="kode_spb" name="kode_spb" class="form-control" readonly="readonly" value="<?php if(isset($no_fpb)){ echo $no_fpb; } ?>" >
                            </div>
                            <div class="col-sm-2 col-md-2 col-lg-2 col-xs-2">
                                <label style="visibility:hidden;">empty&nbsp;</label>
                                <button id="btn-proses" type="button" class="btn btn-success btn-sm" <?php if(isset($no_fpb)){ echo 'disabled="disabled"'; } ?>>Proses No SPB. </button>
                            </div>
                        </div>
                        <div class="separator">&nbsp;</div>
          
                    </div>

                        
                    <!--RIGHT COL-->
                    <div class="col-sm-6 col-md-6 col-lg-6 col-xs-6">
                        <div class="row">
                            <div class="col-sm-4 col-md-5 col-lg-4 col-xs-4">
                                <div class="form-group">
                                    <label>Tanggal</label>
                                    <input <?php echo $disabled; ?> id="tgl_transaksi"  readonly="readonly" name="tgl_transaksi" class="form-control datetime" value="<?php if(isset($tgl_spb)){ echo $tgl_spb; }else{ echo date('d/m/Y'); }?>"/>
                                </div>
                            </div>
                        </div>
                        <div class="separator">&nbsp;</div>
                        <div class="row">
                            <div class="col-sm-4 col-md-5 col-lg-4 col-xs-4">
                                <div class="form-group">
                                    <label>Lokasi</label>
                                    <div class="input-group custom-search-form">
                                        <input class="form-control" id="kode_bagian" name="kode_bagian" value="<?php if(isset($pembebanan)){ echo $pembebanan; }else{ echo '3'; }?>" readonly="readonly">
                                        <span class="input-group-btn">
                                            <button <?php echo $disabled; ?> id="btn-pt" class="btn btn-default btn-modal" type="button" url="<?php echo site_url('setup/list_lokasi'); ?>" label="Lokasi" attr-table="kode_lokasi#nama_lokasi" attr-hidden="" attr-target="bagian_list">
                                                <i class="fa fa-chevron-down"></i>
                                            </button>
                                        </span>
                                    </div>
                                </div>
                            </div>
                            <div class="col-sm-6 col-md-6 col-lg-8 col-xs-6">
                                <label>&nbsp;</label>
                                <div class="form-group">
                                    <input class="form-control" readonly="readonly" id="nama_bagian" value="<?php if(isset($dept_name)){ echo $dept_name; }else{ echo 'UMUM'; } ?>">
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-sm-12 col-md-12 col-lg-12 col-xs-12">
                        <div class="pembungkus">
                            <div class="row">
                                <div class="col-sm-12 col-md-5 col-lg-1 col-xs-12">
                                    
                                        <label style="color:red;">Status Mutasi : </label>
                                        <div class="form-group">
                                        <?php 
                                        $tipe1 = 'checked';
                                        $tipe2 = '';
                                        $disabled_pt_mutasi='disabled';
                                        if (isset($is_mutasi)){
                                            if ($is_mutasi == 't') {
                                                $tipe1 = '';
                                                $tipe2 = 'checked';
                                                $disabled_pt_mutasi='';
                                            }
                                        }
                                        ?>
                                            <label class="radio-inline">
                                                <input <?php echo $disabled; ?> type="radio" name="status_mutasi" id="statusMutasi1" value="f" <?php echo $tipe1; ?>>Tidak
                                            </label>
                                            <label class="radio-inline">
                                                <input <?php echo $disabled; ?> type="radio" name="status_mutasi" id="statusMutasi2" value="t" <?php echo $tipe2; ?>>Ya
                                                
                                            </label>
                                      
                                    </div>
                                </div>
                                <div class="col-sm-2 col-md-3 col-lg-2 col-xs-2" id="mutasi">
                                    <div class="form-group">
                                            <label>PT Tujuan Mutasi</label>
                                            <div class="input-group custom-search-form">
                                                <input class="form-control" id="kode_pt_mutasi" name="kode_pt_mutasi" value="<?php if(isset($pt_mutasi)){ echo $pt_mutasi; } ?>" readonly="readonly">
                                                <input class="n_need form-control" id="no_lokasi" style="display:none;">
                                                <span class="input-group-btn">
                                                    <button <?php echo $disabled; ?> id="btn-pt-mutasi" <?php echo $disabled_pt_mutasi;?> class="btn btn-default btn-modal" type="button" url="<?php echo site_url('accounting/list_site_full'); ?>" label="PT/SITE" attr-option="1" attr-table="kode_pt#no_lokasi#area#nama_pt#option_level" attr-hidden="no_lokasi#option_level" attr-target="site_list2">
                                                        <i class="fa fa-chevron-down"></i>
                                                    </button>
                                                </span>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-sm-10 col-md-9 col-lg-9f col-xs-10">
                                        <label>&nbsp;</label>
                                        <div class="form-group">
                                            <input class="form-control" readonly="readonly" id="nama_pt_mutasi" value="<?php if(isset($site_mutasi['nama_pt'])){ echo $site_mutasi['nama_pt']; } ?>">
                                        </div>
                                    </div>
                                    <br><br>&nbsp;&nbsp;&nbsp;* abaikan apabila bukan mutasi barang antar PT 
                                </div>
                        </div>
                    </div>
                    <div class="col-sm-12 col-md-12 col-lg-12 col-xs-12">
                        <label>Keterangan</label>
                        <textarea <?php echo $disabled; ?> name="keterangan_heading" class="form-control" rows="4" style="resize: none;height:120px;"><?php if(isset($keterangan)){ echo $keterangan; } ?></textarea>
                    </div>
                </div>
            </div>
            <div class="row">&nbsp;<div>
            
            <div class="col-sm-12" style="margin-top:20px;"><sup>*</sup> Barcode mutasi harus diisi apabila mutasi antar PT</div>
            
            <div class="col-sm-12 col-md-12 col-lg-12 col-xs-12" >
                <div class="row" id="table-row">
                    <table id="table-fixed" class="table table-bordered table-hover"  style="margin-bottom:-5px;">
                        <thead>
                            <tr>
                                <th style="width:10px;">
                                    <input type="checkbox" id="check-all" <?php echo $disabled; ?>/>
                                </th>
                                <th></th>
                                <th id="dynamic-header2"><?php if(isset($pembebanan)&&($pembebanan=='2')){echo "Jenis Asset";}else{echo "Afdelling";}?></th>
                                <th id="dynamic-header"><?php if(isset($pembebanan)&&($pembebanan=='2')){echo "Asset";}else{echo "Lokasi";}?></th>
                                <th><center>Aktivitas</center></th>
                                <th><center>Nama Aktivitas</center></th>
                                <th><center>Jenis</center></th>
                                <th>Barcode </th>
                                <th>Barcode mutasi <sup>*</sup></th>
                                <th>Kode</th>
                                <th>Nama Barang</th>
                                <th>Satuan</th>
                                <th>Qty</th>
                                <th>Keterangan</th>
                            </tr>
                        </thead>
                        <tbody id="table-body">
                            <?php if (isset($countDetail) && $countDetail > 0) { ?>
                            <?php 
                                foreach ($detail as $key => $value) {
                                    $flag = $value->flag;
                                    $f1 = "";
                                    $f2 = "display:none;";
                                    $c = 'style="background-color:#CC0000"';
                                    if ($flag == '2') {
                                        $c = 'style="background-color:#009900"';
                                        $f1 = "display:none";
                                        $f2 = "";
                                    }
                                    if(trim($value->tm) == '-2'){
                                        $tm = 'TBM 1';
                                    }else if(trim($value->tm) == '-1'){
                                        $tm = 'TBM 2';
                                    }else if(trim($value->tm) == '0'){
                                        $tm = 'TBM 3';
                                    }else{
                                            $tm = 'TM '.$value->tm;
                                        }
                            ?>
                            <tr index="<?php echo $key; ?>">
                                <td>
                                    <input <?php echo $disabled; ?> id="chk-box<?php echo $key; ?>" type="checkbox"/>
                                    <div id="flag<?php echo $key; ?>" value="<?php echo $value->flag; ?>" class="flag"></div>
                                </td>
                                <td> 
                                   <button <?php echo $disabled; ?> id="btn-sync<?php echo $key; ?>" type="button" class="btn btn-sync btn-sm" attr-coloumn="kode_pt#kode_spb#tgl_transaksi" attr-data="#head-modul :input" <?php echo $c; ?>>
                                        <p id="sync<?php echo $key; ?>" class="fa  fa-rotate-right" style="margin:0 0 0px;"></p>
                                        <p id="de-sync<?php echo $key; ?>" class="fa  fa-refresh" style="margin:0 0 0px;display:none;" ></p>
                                    </button>
                                </td>
                                 <td>
                                    <div class="input-group custom-search-form">
                                        <input id="jenis_lok<?php echo $key; ?>" name="jenis_lok[]" class="primary-key form-control field-container cursor-point width-100" value="<?php echo $value->jenis_lokasi; ?>" readonly="readonly">
                                        <span class="input-group-btn">
                                            <button id="btn-jenis-lok<?php echo $key; ?>" class="btn btn-default btn-modal" type="button" url="<?php echo site_url('landclear/list_afdelling'); ?>" label="List Afdelling" attr-required="#kode_pt" attr-coloumn="kode_pt" attr-table="afdelling"  attr-target="list_afdelling<?php echo $key; ?>" attr-param="">
                                                <i class="fa fa-chevron-down"></i>
                                            </button>
                                        </span>
                                        <input style="display:none;" id="tm<?php echo $key; ?>" name="tm[]" value="<?php echo $tm; ?>">
                                    </div>
                                </td> 
                                <td>
                                    <div class="input-group custom-search-form">
                                        <input id="lokasi<?php echo $key; ?>" name="lokasi[]" class="primary-key form-control field-container cursor-point width-100" value="<?php echo $value->lokasi; ?>" readonly="readonly">
                                        <input id="kode_hiddena<?php echo $key; ?>" name="kode_hiddena[]" class="hidden-key form-control" style="display:none;" value="<?php echo $value->lokasi; ?>">
                                        <span class="input-group-btn">
                                            <button id="btn-lokasi<?php echo $key; ?>" class="btn btn-default btn-modal" type="button" url="<?php echo site_url('landclear/list_master_blok'); ?>" label="List Lokasi" attr-required="#kode_pt" attr-param="optionJenis=2"  attr-coloumn="kode_pt" attr-table="kode_identitas#kode_blok#luas#tm#bulan_tanam#tahun_tanam#periode_panen" attr-hidden="kode_identitas#luas#periode_panen" attr-target="list_lokasi<?php echo $key; ?>" attr-option="3">
                                                <i class="fa fa-chevron-down"></i>
                                            </button>
                                        </span>
                                        <input style="display:none;" id="tm<?php echo $key; ?>" name="tm[]" value="<?php echo $tm; ?>">
                                    </div>
                                </td>
                                <td>
                                <div class="input-group custom-search-form">
                                    <input readonly id="kode_akt<?php echo $key; ?>" name="kode_akt[]" class="form-control primary-key" style="width:140px;"  value="<?php echo $value->kode_activity; ?>">
                                    <span class="input-group-btn">
                                        <button <?php echo $disabled; ?> id="btn-akt<?php echo $key; ?>" class="btn btn-default btn-modal button-disabled" type="button" url="<?php echo site_url('accounting/list_aktivitas'); ?>" label="List Aktivitas"  attr-required="#kode_pt" attr-coloumn="kode_pt"  attr-table="kode_activity#nama_activity#satuan#level#nilai_hk#nama_akumulasi" attr-hidden="nilai_hk#level#nama_akumulasi" attr-target="list_aktivitas<?php echo $key; ?>" attr-option="2">
                                                <i class="fa fa-chevron-down"></i>
                                        </button>
                                    </span>
                                </div>
                            </td>
                            <td><input readonly id="nama_akt<?php echo $key; ?>" name="nama_akt[]" class="form-control" type="text" style="width:420px;" value="<?php echo $value->nama_activity; ?>"/></td>
                                <td>
                                    <div class="input-group custom-search-form">
                                        <input class="form-control width-60" id="kode_jenis<?php echo $key; ?>" name="kode_jenis[]" value="<?php echo $value->kode_jenis; ?>" readonly="readonly">
                                        <span class="input-group-btn">
                                            <button <?php echo $disabled; ?> id="btn-jenis<?php echo $key; ?>" class="btn btn-default btn-modal" type="button" url="<?php echo site_url('inventory/get_jenis_detail'); ?>" label="LIST JENIS"  attr-required="#kode_pt,#kode_bagian" attr-param="optionJenis=1"  attr-coloumn="kode_pt" attr-table="kode_jenis#nama_jenis" attr-target="list_jenis<?php echo $key; ?>">
                                                <i class="fa fa-chevron-down"></i>
                                            </button>
                                        </span>
                                    </div>
                                </td>
                               <td>
                                    <div class="input-group custom-search-form">
                                        <input id="kode_barcode<?php echo $key; ?>" name="kode_barcode[]" class="primary-key form-control field-container cursor-point width-100" value="<?php echo $value->kode_barcode; ?>" readonly="readonly">
                                        <input id="kode_hiddenb<?php echo $key; ?>" name="kode_hiddenb[]" class="hidden-key form-control" style="display:none;" value="<?php echo $value->kode_barcode; ?>">
                                        <span class="input-group-btn">
                                            <button id="btn-barcode<?php echo $key; ?>" class="btn btn-default btn-modal" type="button" url="<?php echo site_url('inventory/get_barcode_detail'); ?>" label="LIST BARCODE"  attr-required="#kode_pt,#kode_jenis<?php echo $key; ?>" attr-param="optionJenis=1" attr-coloumn="kode_pt" attr-table="kode_barcode#kode_jenis#kode_barang#nama_barang#harga#custom1#custom2" attr-target="list_barcode<?php echo $key; ?>">
                                                <i class="fa fa-chevron-down"></i>
                                            </button>
                                        </span>
                                    </div>
                                </td>
                                <td>
                                    <div class="input-group custom-search-form">
                                       <input id="barcode_mutasi<?php echo $key; ?>" name="kode_barcode_mutasi[]" class="primary-key form-control field-container cursor-point width-100" value="<?php echo $value->barcode_mutasi; ?>" readonly="readonly">
                                 
                                        <span class="input-group-btn">
                                            <button id="btn-barcode<?php echo $key; ?>" class="btn btn-default btn-modal" type="button" url="<?php echo site_url('inventory/get_barcode_detail'); ?>" label="LIST BARCODE"  attr-required="#kode_pt_mutasi" attr-param="optionJenis=1" attr-coloumn="kode_pt" attr-table="kode_barcode#kode_jenis#kode_barang#nama_barang#harga#custom1#custom2" attr-target="barcode_mutasi<?php echo $key; ?>">
                                                <i class="fa fa-chevron-down"></i>
                                            </button>
                                        </span>
                                    </div>
                                </td>

                                <td>
                                    <div class="input-group custom-search-form">
                                        <input class="form-control width-60" id="kode_barang<?php echo $key; ?>" name="kode_barang[]" readonly="readonly" value="<?php echo $value->kode_barang; ?>">
                                       <!--  <span class="input-group-btn">
                                            <button <?php echo $disabled; ?> id="btn-barang<?php echo $key; ?>" class="btn btn-default btn-modal" type="button" url="<?php echo site_url('inventory/get_barcode_detail'); ?>" label="LIST KODE BARANG" attr-required="#kode_pt,#kode_jenis<?php echo $key; ?>" attr-param="optionJenis=1" attr-coloumn="kode_pt#kode_jenis<?php echo $key; ?>" attr-table="kode_barcode#kode_jenis#kode_barang#nama_barang#harga#custom1#custom2" attr-target="list_barang<?php echo $key; ?>">
                                                <i class="fa fa-chevron-down"></i>
                                            </button>
                                        </span> -->
                                    </div>
                                </td>
                                <td>
                                    <div class="input-group custom-search-form">
                                        <input class="form-control width-160" id="nama_barang<?php echo $key; ?>" name="nama_barang[]" readonly="readonly" value="<?php echo $value->nama_barang; ?>">
                                        <!-- <span class="input-group-btn">
                                            <button <?php echo $disabled; ?> id="btn-nama<?php echo $key; ?>" class="btn btn-default btn-modal" type="button" url="<?php echo site_url('inventory/get_barcode_detail'); ?>" label="LIST NAMA BARANG" attr-required="#kode_pt" attr-param="optionJenis=1" attr-coloumn="kode_pt" attr-table="kode_barcode#kode_jenis#kode_barang#nama_barang#harga#custom1#custom2" attr-target="list_nama<?php echo $key; ?>">
                                                <i class="fa fa-chevron-down"></i>
                                            </button>
                                        </span> -->
                                    </div>
                                </td>
                                 <td>
                                        <div class="input-group custom-search-form">
                                            <input class="form-control width-100" id="satuan<?php echo $key; ?>" name="satuan[]" readonly="readonly" value="<?php echo $value->satuan; ?>">
                                            <span class="input-group-btn">
                                                <button id="btn-satuan<?php echo $key; ?>" class="btn btn-default btn-modal" <?php echo $disabled; ?> type="button" url="<?php echo site_url('inventory/get_konversi_satuan'); ?>" label="LIST SATUAN" attr-required="#satuan<?php echo $key; ?>" attr-coloumn="satuan<?php echo $key; ?>" attr-table="satuan" attr-target="list_satuan<?php echo $key; ?>">
                                                    <i class="fa fa-chevron-down"></i>
                                                </button>
                                            </span>
                                        </div>
                                    </td>
                                
                                <td><input <?php echo $disabled; ?> id="qty<?php echo $key; ?>" name="qty[]" class="form-control number-container width-100" value="<?php echo $value->jumlah; ?>"></td>
                                <td>
                                    <div class="input-group custom-search-form  width-160">
                                        <input <?php echo $disabled; ?> id="keterangan<?php echo $key; ?>" name="keterangan[]" class="form-control number-container width-160" type="text" value="<?php echo $value->keterangan; ?>"/>
                                        <span class="input-group-btn">
                                            <button <?php echo $disabled; ?> id="btn-keterangan<?php echo $key; ?>" class="btn btn-default btn-modal" type="button" url="<?php echo site_url('inventory/get_list_ket'); ?>" label="List Keterangan" attr-required="#kode_pt" attr-coloumn="kode_pt" attr-table="keterangan" attr-target="list_keterangan<?php echo $key; ?>">
                                                <i class="fa fa-chevron-down"></i>
                                            </button>
                                        </span>
                                    </div>
                                    <input <?php echo $disabled; ?> id="harga<?php echo $key; ?>" style="display:none;" name="harga[]" class="form-control" value="<?php echo $value->harga_satuan; ?>">
                                    <input <?php echo $disabled; ?> id="total<?php echo $key; ?>" style="display:none;" name="total[]" class="form-control" value="<?php echo $value->total_harga; ?>">
                                    <input <?php echo $disabled; ?> type="hidden" id="bulan_tanam<?php echo $key;?>" readonly="readonly" name="bulan_tanam[]"  class="form-control detail" style="cursor:pointer !important;width:50px;" value="<?php echo trim($value->bulan_tanam);?>" >
                                    <input <?php echo $disabled; ?> type="hidden" id="tahun_tanam<?php echo $key;?>" readonly="readonly" name="tahun_tanam[]"  class="form-control detail" style="cursor:pointer !important;width:50px;" value="<?php echo trim($value->tahun_tanam);?>" >
                                    <input <?php echo $disabled; ?> type="hidden" id="periode_panen<?php echo $key;?>" readonly="readonly" name="periode_panen[]"  class="form-control detail" style="cursor:pointer !important;width:50px;" value="<?php echo trim($value->periode_panen);?>" >
                                </td>
                            </tr>
                            <?php } ?>
                            <?php }else{ ?>
                            <tr index="0">
                                <td>
                                    <input id="chk-box0" type="checkbox"/>
                                    <div id="flag0" value="1" class="flag"></div>
                                </td>
                                <td> 
                                    <button id="btn-sync0" type="button" class="btn btn-sync btn-sm" attr-coloumn="kode_pt#kode_spb#tgl_transaksi" attr-data="#head-modul :input">
                                        <p id="sync0" class="fa  fa-rotate-right" style="margin:0 0 0px;"></p>
                                        <p id="de-sync0" class="fa  fa-refresh" style="margin:0 0 0px;display:none;" ></p>
                                    </button>
                                </td>
                                <td>
                                    <div class="input-group custom-search-form">
                                        <input id="jenis_lok0" name="jenis_lok[]" class="primary-key form-control field-container cursor-point width-100" value="<?php echo $value->jenis_lok; ?>" readonly="readonly">
                                        <span class="input-group-btn">
                                            <button id="btn-jenis-lok<?php echo $key; ?>" class="btn btn-default btn-modal" type="button" url="<?php echo site_url('landclear/list_afdelling'); ?>" label="List Afdelling" attr-required="#kode_pt" attr-coloumn="kode_pt" attr-table="afdelling"  attr-target="list_afdelling0" attr-param="">
                                                <i class="fa fa-chevron-down"></i>
                                            </button>
                                        </span>
                                        <input style="display:none;" id="tm<?php echo $key; ?>" name="tm[]" value="<?php echo $tm; ?>">
                                    </div>
                                </td>                                
                                <td>
                                    <div class="input-group custom-search-form">
                                        <input id="lokasi0" name="lokasi[]" class="primary-key form-control field-container cursor-point width-100" readonly="readonly" value="-">
                                        <input id="kode_hiddena0" name="kode_hiddena[]" class="hidden-key form-control" style="display:none;" value="-">
                                        <span class="input-group-btn">
                                            <button id="btn-lokasi0" class="btn btn-default btn-modal" type="button" url="<?php echo site_url('landclear/list_master_blok'); ?>" label="List Lokasi" attr-required="#kode_pt,#jenis_lok0" attr-param="optionJenis=2" attr-coloumn="kode_pt" attr-table="kode_identitas#kode_blok#luas#tm#bulan_tanam#tahun_tanam#periode_panen#afdelling" attr-hidden="kode_identitas#luas#periode_panen#afdelling" attr-target="list_lokasi0" attr-option="3">
                                                <i class="fa fa-chevron-down"></i>
                                            </button>
                                        </span>
                                        <input style="display:none;" id="tm0" name="tm[]" value="">
                                    </div>
                                </td>
                                <td>
                                <div class="input-group custom-search-form">
                                    <input readonly id="kode_akt0" name="kode_akt[]" class="form-control primary-key" style="width:140px;"  value="-">
                                    <span class="input-group-btn">
                                        <button id="btn-akt0" class="btn btn-default btn-modal button-disabled" type="button" url="<?php echo site_url('accounting/list_aktivitas'); ?>" label="List Aktivitas"  attr-required="#kode_pt" attr-coloumn="kode_pt"  attr-table="kode_activity#nama_activity#satuan#level#nilai_hk#nama_akumulasi" attr-hidden="nilai_hk#level#nama_akumulasi" attr-target="list_aktivitas0" attr-option="2">
                                                <i class="fa fa-chevron-down"></i>
                                        </button>
                                    </span>
                                </div>
                            </td>
                            <td><input readonly id="nama_akt0" name="nama_akt[]" class="form-control" type="text" style="width:420px;" value=""/></td>
                                <td>
                                    <div class="input-group custom-search-form">
                                        <input class="form-control width-60" id="kode_jenis0" name="kode_jenis[]" readonly="readonly" value="-">
                                        <span class="input-group-btn">
                                            <button id="btn-jenis0" class="btn btn-default btn-modal" type="button" url="<?php echo site_url('inventory/get_jenis_detail'); ?>" label="LIST JENIS"  attr-required="#kode_pt" attr-param="optionJenis=1" attr-coloumn="kode_pt" attr-table="kode_jenis#nama_jenis" attr-target="list_jenis0">
                                                <i class="fa fa-chevron-down"></i>
                                            </button>
                                        </span>
                                    </div>
                                </td>
                                <td>
                                    <div class="input-group custom-search-form">
                                        <input id="kode_barcode0" name="kode_barcode[]" class="primary-key form-control field-container cursor-point width-100" readonly="readonly" value="-">
                                        <input id="kode_hiddenb0" name="kode_hiddenb[]" class="hidden-key form-control" style="display:none;" value="-">
                                        <span class="input-group-btn">
                                            <button id="btn-barcode0" class="btn btn-default btn-modal" type="button" url="<?php echo site_url('inventory/get_barcode_detail'); ?>" label="LIST BARCODE"   attr-required="#kode_pt,#kode_jenis0"  attr-param="optionJenis=1" attr-coloumn="kode_pt" attr-table="kode_barcode#kode_jenis#kode_barang#nama_barang#harga#custom1#custom2" attr-target="list_barcode0">
                                                <i class="fa fa-chevron-down"></i>
                                            </button>
                                        </span>
                                    </div>
                                </td>
                                <td>
                                    <div class="input-group custom-search-form">
                                         <input id="barcode_mutasi0" name="kode_barcode_mutasi[]" class="primary-key form-control field-container cursor-point width-100" value="<?php echo $value->kode_barcode; ?>" readonly="readonly">

                                       
                                        <span class="input-group-btn">
                                            <button id="btn-barcode0" class="btn btn-default btn-modal" type="button" url="<?php echo site_url('inventory/get_barcode_detail'); ?>" label="LIST BARCODE"  attr-required="#kode_pt_mutasi" attr-param="optionJenis=1" attr-coloumn="kode_pt" attr-table="kode_barcode#kode_jenis#kode_barang#nama_barang#harga#custom1#custom2" attr-target="barcode_mutasi0">
                                                <i class="fa fa-chevron-down"></i>
                                            </button>
                                        </span>
                                    </div>
                                </td>
                                
                                <td>
                                    <div class="input-group custom-search-form">
                                        <input class="form-control width-60" id="kode_barang0" name="kode_barang[]" readonly="readonly" value="-">
                                       <!--  <span class="input-group-btn">
                                            <button id="btn-barang0" class="btn btn-default btn-modal" type="button" url="<?php echo site_url('inventory/get_barcode_detail'); ?>" label="LIST KODE BARANG" attr-required="#kode_pt,#kode_jenis0" attr-param="optionJenis=1" attr-coloumn="kode_pt#kode_jenis0" attr-table="kode_barcode#kode_jenis#kode_barang#nama_barang#harga#custom1#custom2" attr-target="list_barang0">
                                                <i class="fa fa-chevron-down"></i>
                                            </button>
                                        </span> -->
                                    </div>
                                </td>
                                <td>
                                    <div class="input-group custom-search-form">
                                        <input class="form-control width-180" id="nama_barang0" name="nama_barang[]" readonly="readonly" value="-">
                                       <!--  <span class="input-group-btn">
                                            <button id="btn-nama0" class="btn btn-default btn-modal" type="button" url="<?php echo site_url('inventory/get_barcode_detail'); ?>" label="LIST NAMA BARANG" attr-required="#kode_pt" attr-param="optionJenis=1" attr-coloumn="kode_pt" attr-table="kode_barcode#kode_jenis#kode_barang#nama_barang#harga#custom1#custom2" attr-target="list_nama0">
                                                <i class="fa fa-chevron-down"></i>
                                            </button>
                                        </span> -->
                                    </div>
                                </td>
                                 <td>
                                        <div class="input-group custom-search-form">
                                            <input class="form-control width-100" id="satuan0" name="satuan[]" readonly="readonly" >
                                            <span class="input-group-btn">
                                                <button id="btn-satuan0" class="btn btn-default btn-modal" type="button" url="<?php echo site_url('inventory/get_konversi_satuan'); ?>" label="LIST SATUAN" attr-required="#satuan0" attr-coloumn="satuan0" attr-table="satuan" attr-target="list_satuan0">
                                                    <i class="fa fa-chevron-down"></i>
                                                </button>
                                            </span>
                                        </div>
                                    </td>
                                <td><input id="qty0" name="qty[]" class="form-control number-container width-100" value="0"></td>
                                <td>
                                    <div class="input-group custom-search-form  width-160">
                                        <input id="keterangan0" name="keterangan[]" class="form-control number-container width-160" type="text" value="-"/>
                                        <span class="input-group-btn">
                                            <button id="btn-keterangan0" class="btn btn-default btn-modal" type="button" url="<?php echo site_url('inventory/get_list_ket'); ?>" label="List Keterangan" attr-required="#kode_pt" attr-coloumn="kode_pt" attr-table="keterangan" attr-target="list_keterangan0">
                                                <i class="fa fa-chevron-down"></i>
                                            </button>
                                        </span>
                                    </div>
                                    <input id="harga0" style="display:none;" name="harga[]" class="form-control" value="0">
                                    <input id="total0" style="display:none;" name="total[]" class="form-control" value="0">
                                    <input type="hidden" id="bulan_tanam0" readonly="readonly" name="bulan_tanam[]"  class="form-control detail" style="cursor:pointer !important;width:50px;" value="">
                                    <input type="hidden" id="tahun_tanam0" readonly="readonly" name="tahun_tanam[]"  class="form-control detail" style="cursor:pointer !important;width:50px;" value="">
                                    <input type="hidden" id="periode_panen0" readonly="readonly" name="periode_panen[]"  class="form-control detail" style="cursor:pointer !important;width:50px;" value="">
                                </td>  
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
                <div class="col-sm-2 col-md-3 col-lg-2 col-xs-2">
                    <div class="form-group">
                        <label>KTU,</label>
                        <div class="input-group custom-search-form">
                            <input <?php echo $disabled; ?> class="form-control" id="kode_npk2" name="kode_npk2" placeholder="NPK" value="<?php if(isset($npk_ktu)){ echo $npk_ktu; }?>">
                            <span class="input-group-btn">
                                <button <?php echo $disabled; ?> id="btn-npk2" class="btn btn-default btn-modal" type="button" url="<?php echo site_url('payroll/get_biodata_short'); ?>" label="LIST NPK" attr-required="#kode_pt" attr-coloumn="kode_pt" attr-table="no_npk#nama" attr-target="list_npk2" attr-param="util_auth=1">
                                    <i class="fa fa-chevron-down"></i>
                                </button>
                            </span>
                        </div>
                    </div>
                </div>
                <div class="col-sm-4 col-md-3 col-lg-4 col-xs-4">
                    <div class="form-group">
                        <label>&nbsp;</label>
                        <input class="form-control" id="nama_npk2" name="nama_npk2" value="<?php if(isset($nama_ktu)){ echo $nama_ktu; }?>" placeholder="Nama" readonly="readonly">
                    </div>
                </div>
                <div class="col-sm-2 col-md-3 col-lg-2 col-xs-2">
                    <div class="form-group">
                        <label>Atasan pemohon,</label>
                        <div class="input-group custom-search-form">
                            <input <?php echo $disabled; ?> class="form-control" id="kode_npk3" name="kode_npk3" placeholder="NPK" value="<?php if(isset($npk_atasan)){ echo $npk_atasan; }?>">
                            <span class="input-group-btn">
                                <button <?php echo $disabled; ?> id="btn-npk3" class="btn btn-default btn-modal" type="button" url="<?php echo site_url('payroll/get_biodata_short'); ?>" label="LIST NPK" attr-required="#kode_pt" attr-coloumn="kode_pt" attr-table="no_npk#nama" attr-target="list_npk3" attr-param="util_auth=1">
                                    <i class="fa fa-chevron-down"></i>
                                </button>
                            </span>
                        </div>
                    </div>
                </div>
                <div class="col-sm-4 col-md-3 col-lg-4 col-xs-4">
                    <div class="form-group">
                        <label>&nbsp;</label>
                        <input class="form-control" id="nama_npk3" name="nama_npk3" value="<?php if(isset($nama_atasan)){ echo $nama_atasan; }?>" placeholder="Nama" readonly="readonly">
                    </div>
                </div>
            </div>
            <div class="row">&nbsp;</div>
            <div class="row">&nbsp;</div>
            <div class="row button-container">
                <div class="col-sm-6 col-md-5 col-lg-6 col-xs-6">
                    <button <?php echo $disabled; ?> id="btn-add-row" type="button" class="btn btn-primary btn-sm" data-toggle="tooltip" data-placement="top" title="Tambah Baris" style="margin-right:20px;">
                        <p class="fa fa-plus" style="margin:0 0 0px;"></p>
                    </button>
                    <button id='btn-print1' type="button" class="btn btn-primary btn-sm" attr-url="<?php echo site_url("inventory/cetak_fpb"); ?>" attr-coloumn="kode_pt#kode_spb" modul="report#1" style="margin-left:20px;" data-toggle="tooltip" data-placement="top" title="Cetak ke layar">
                        <p class="fa fa-file-text" style="margin:0 0 0px;"></p>
                    </button>
                    <button id="btn-new" type="button" class="btn btn-primary btn-sm" url="<?php echo site_url('inventory/trans_spb'); ?>" data-toggle="tooltip" data-placement="top" title="Transaksi baru">
                        <p class="fa fa-pencil" style="margin:0 0 0px;"></p>
                    </button>
                    <button <?php echo $disabled; ?> id="btn-delete" type="button" class="btn btn-danger btn-sm" data-toggle="tooltip" data-placement="top" title="Hapus transaksi" attr-data="#kode_pt,#kode_spb,#tgl_transaksi" url="<?php echo site_url('inventory/trans_spb'); ?>">
                        <p class="fa fa-trash-o" style="margin:0 0 0px;"></p>
                    </button>
                    <button <?php echo $disabled; ?> id="btn-save" toogle="disable" type="button" class="btn btn-primary btn-sm" data-toggle="tooltip" data-placement="top" title="Simpan Semua" attr-coloumn="#kode_pt#kode_spb">
                        <p class="fa fa-save" style="margin:0 0 0px;"></p>
                    </button>
                </div>
                <div class="col-sm-6 col-md-7 col-lg-6 col-xs-6">
                    <button <?php echo $disabled; ?> id="btn-hapus" role="long" type="button" class="btn btn-danger btn-sm" style="background-color:#dd4b39;" attr-coloumn="kode_pt" attr-data="#kode_pt,#kode_spb,#tgl_transaksi">Hapus Detail </button>
                    <button id="btn-batal" role="long" type="button" class="btn btn-warning btn-sm" style="background-color:#C26304;" attr-coloumn="kode_pt" attr-data="#kode_pt,#kode_spb,#tgl_transaksi">Batal Simpan</button>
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