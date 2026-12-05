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
                $('#no_lokasi').val($.trim(row[2]));
                $('#global-modal').modal('hide');
            }
        }else if (modal.indexOf('list_npk') >= 0) {
            if (typeof row[0] !== "undefined") {
                var index = modal.replace('list_npk','');
                $('#kode_npk'+index).val($.trim(row[0]));
                $('#nama_npk'+index).val($.trim(row[1]));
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

                $('#kode_bagian').val($.trim(row[0]));
                $('#nama_bagian').val($.trim(row[1]));
                $('#global-modal').modal('hide');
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
        }else if (modal.indexOf('list_jenis') >= 0) {
            if (typeof row[0] !== "undefined") {
                var index = modal.replace('list_jenis','');
                $('#kode_barcode'+index).val('');
                $('#kode_jenis'+index).val($.trim(row[0]));
                $('#kode_barang'+index).val('');
                $('#nama_barang'+index).val('');
                $('#nama_satuan'+index).val('');
                $('#global-modal').modal('hide');
            }
        }else if (modal.indexOf('list_barang') >= 0) {
            if (typeof row[0] !== "undefined") {
                var index = modal.replace('list_barang','');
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
        }else if (modal.indexOf('list_nama') >= 0) {
            if (typeof row[0] !== "undefined") {
                var index = modal.replace('list_nama','');
                var list = new Array();
                $("input[id^='kode_barcode']").each(function() {
                   list.push($(this).val());
                });

                if(jQuery.inArray($.trim(row[3]),list) != -1){
                    jAlert('KODE BARCODE SUDAH DIPAKAI!','Warning');
                    return false;
                }
                $('#kode_barcode'+index).val($.trim(row[3]));
                $('#kode_jenis'+index).val($.trim(row[1]));
                $('#kode_barang'+index).val($.trim(row[2]));
                $('#nama_barang'+index).val($.trim(row[0]));
                $('#nama_satuan'+index).val($.trim(row[6]));
                $('#global-modal').modal('hide');
            }
        }else if (modal.indexOf('list_satuan') >= 0) {
            
            if (typeof row[0] !== "undefined") {
                var index = modal.replace('list_satuan','');
                $('#nama_satuan'+index).val($.trim(row[0]));
                $('#global-modal').modal('hide');
            }
        }
    });

    $(document).on('click',"input[id^='optionLokasi']" ,function() {
        var len = $('#table-body').length;
        var sat = $('#table-body tr:first').find('td:nth-child(4)').find('input:text').val();
        if (len > 1 || sat != "") {
            jAlert('Hapus detail terlebih dahulu!!', 'Warning');
            return false;
        }else{
            reset_text_field(1);
        }
    });

    $(document).on('change',"#input-periode1" ,function() {
        var len = $('#table-body').length;
        var sat = $('#table-body tr:first').find('td:nth-child(4)').find('input:text').val();
        if (len > 1 || sat != "") {
            jAlert("Hapus detail terlebih dahulu", 'Warning');
            return false;
        }
    })

    $(document).on('click',"input[id^='optionJenis']" ,function() {
        var len = $('#table-body').length;
        var sat = $('#table-body tr:first').find('td:nth-child(4)').find('input:text').val();
        if (len > 1 || sat != "") {
            jAlert('Hapus detail terlebih dahulu!!', 'Warning');
            return false;
        }else{
            var jenis = $("input[id^='optionJenis']:checked").val();
            if(jenis =='1'){
                $("#nama_satuan0").attr('readonly','readonly');
            }else{
                $("#nama_satuan0").removeAttr('readonly','readonly');
            }
            reset_text_field(1);
        }
    });


    $("#btn-proses").click(function() {
        var kode_pt = $('#kode_pt').val();
        if (typeof kode_pt === "undefined" || kode_pt.length == 0) {
            jAlert('KODE PT KOSONG!','Warning');
            return false;
        }else{
            var url = '<?php echo site_url("inventory/get_last_ppb"); ?>';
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
                    var full_kode = 'PPB.'+zero.pad(no_akhir)+'.'+lokasi+'/'+kode_pt+'/'+month+'-'+year+'.'+no_lokasi+'-'+user;
                    $('#kode_ppb').val(full_kode);
                    $('#btn-proses').prop('disabled',true);
                }
            });    
        }
    });
//end//
});

function load_masking(){
    $('input[id^="qty"]').autoNumeric('init', {aSep: '.', aDec: ','});   
    $('input[id^="total"]').autoNumeric('init', {aSep: '.', aDec: ','});  
}

function reset_text_field(level){
    if (level == '1') {
        $('#kode_pt').val('');
        $('#nama_pt').val('');
    }

    $('#kode_ppb').val('');
    $('#btn-proses').removeAttr('disabled');
}

function add_row(){
    var len = $('#table-body tr:last').closest('tr').attr('index');
    var i = parseInt(len) + 1;
    var jum = parseInt(i)+1;
    var data = ['-','-','-','-','-','0','1'];
    append_table(i,data);

    $('#jml').html('Jumlah Baris :'+jum);
    load_masking();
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
    var data = ['-','-','-','-','-','0','1'];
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

function append_table(index,data){
    $('#table-body').append('<tr index="'+index+'">'
                                    +'<td>'
                                        +'<input id="chk-box'+index+'" type="checkbox"/>'
                                        +'<div id="flag'+index+'" value="'+data[6]+'" class="flag"></div>'
                                    +'</td>'
                                    +'<td>'
                                        +'<button id="btn-sync'+index+'" type="button" class="btn btn-sync btn-sm" attr-coloumn="kode_pt#kode_ppb#tgl_transaksi" attr-data="#head-modul :input">'
                                            +'<p id="sync'+index+'" class="fa  fa-rotate-right" style="margin:0 0 0px;"></p>'
                                            +'<p id="de-sync'+index+'" class="fa  fa-refresh" style="margin:0 0 0px;display:none;"></p>'
                                        +'</button>'
                                    +'</td>'
                                    +'<td>'
                                        +'<div class="input-group custom-search-form">'
                                            +'<input class="form-control width-60" id="kode_jenis'+index+'" name="kode_jenis[]" readonly="readonly" value="'+data[1]+'">'
                                            +'<span class="input-group-btn">'
                                                +'<button id="btn-jenis'+index+'" class="btn btn-default btn-modal" type="button" url="<?php echo site_url('inventory/get_jenis_detail'); ?>" label="LIST JENIS" attr-required="#kode_pt,input[id^=\'optionJenis\']:checked" attr-coloumn="kode_pt" attr-table="kode_jenis#nama_jenis" attr-target="list_jenis'+index+'">'
                                                +'<i class="fa fa-chevron-down"></i>'
                                                +'</button>'
                                            +'</span>'
                                        +'</div>'
                                    +'</td>'
                                    +'<td>'
                                        +'<div class="input-group custom-search-form">'
                                            +'<input class="primary-key form-control width-180" id="kode_barcode'+index+'" name="kode_barcode[]" readonly="readonly" value="'+data[0]+'">'
                                            +'<input class="hidden-key form-control" id="kode_hidden'+index+'" name="kode_hidden[]" style="display:none;" value="'+data[0]+'">'
                                            +'<span class="input-group-btn">'
                                                +'<button id="btn-barcode'+index+'" class="btn btn-default btn-modal" type="button" url="<?php echo site_url('inventory/get_barcode_detail'); ?>" label="LIST BARCODE" attr-required="#kode_pt,input[id^=\'optionJenis\']:checked,#kode_jenis'+index+'" attr-coloumn="kode_pt" attr-table="kode_barcode#kode_jenis#kode_barang#nama_barang#harga#custom1#custom2" attr-target="list_barcode'+index+'">'
                                                    +'<i class="fa fa-chevron-down"></i>'
                                                +'</button>'
                                            +'</span>'
                                        +'</div>'
                                    +'</td>'
                                    
                                    +'<td>'
                                        +'<div class="input-group custom-search-form">'
                                            +'<input class="form-control width-60" id="kode_barang'+index+'" name="kode_barang[]" readonly="readonly" value="'+data[2]+'">'
                                            // +'<span class="input-group-btn">'
                                            //     +'<button id="btn-barang'+index+'" class="btn btn-default btn-modal" type="button" url="<?php echo site_url('inventory/get_barcode_detail'); ?>" label="LIST KODE BARANG" attr-required="#kode_pt,input[id^=\'optionJenis\']:checked,#kode_jenis'+index+'" attr-coloumn="kode_pt#kode_jenis'+index+'" attr-table="kode_barcode#kode_jenis#kode_barang#nama_barang#harga#custom1#custom2" attr-target="list_barang'+index+'">'
                                            //         +'<i class="fa fa-chevron-down"></i>'
                                            //     +'</button>'
                                            // +'</span>'
                                        +'</div>'
                                    +'</td>'
                                    +'<td>'
                                        +'<div class="input-group custom-search-form">'
                                            +'<input class="form-control width-180" id="nama_barang'+index+'" name="nama_barang[]" readonly="readonly" value="'+data[3]+'">'
                                            // +'<span class="input-group-btn">'
                                            //     +'<button id="btn-nama'+index+'" class="btn btn-default btn-modal" type="button" url="<?php echo site_url('inventory/get_barcode_detail'); ?>" label="LIST NAMA BARANG" attr-required="#kode_pt,input[id^=\'optionJenis\']:checked,#kode_bagian" attr-coloumn="kode_pt" attr-table="kode_barcode#kode_jenis#kode_barang#nama_barang#harga#custom1#custom2" attr-target="list_nama'+index+'">'
                                            //         +'<i class="fa fa-chevron-down"></i>'
                                            //     +'</button>'
                                            // +'</span>'
                                        +'</div>'
                                    +'</td>'
                                    +'<td>'
                                        +'<div class="input-group custom-search-form">'
                                            +'<input class="form-control width-100" id="nama_satuan'+index+'" name="nama_satuan[]" readonly="readonly" value="'+data[4]+'">'
                                            +'<span class="input-group-btn">'
                                                +'<button id="btn-satuan'+index+'" class="btn btn-default btn-modal" type="button" url="<?php echo site_url('inventory/get_konversi_satuan'); ?>" label="LIST SATUAN" attr-required="#nama_satuan'+index+'" attr-coloumn="nama_satuan'+index+'" attr-table="satuan" attr-target="list_satuan'+index+'">'
                                                    +'<i class="fa fa-chevron-down"></i>'
                                                +'</button>'
                                            +'</span>'
                                        +'</div>'
                                    +'</td>'
                                   
                                    +'<td><input id="qty'+index+'" name="qty[]" class="form-control number-container width-180" value="'+data[5]+'"></td>'
                                +'</tr>');

    var jenis = $("input[id^='optionJenis']:checked").val();
    if(jenis =='1'){
        $("#nama_satuan"+index).attr('readonly','readonly');
    }else{
        $("#nama_satuan"+index).removeAttr('readonly','readonly');
    }
}
</script>
<h1 class="page-header">Permintaan Pembelian Barang</h1>
<h5><a href="<?php echo site_url('inventory');?>">Inventory</a> / Permintaan Pembelian Barang</h5>
<div class="panel panel-default">
    <div class="panel-heading header-container">
        <div class="row">
            <div class="col-sm-12 col-md-12 col-lg-12 col-xs-12">
                <div class="form-inline">
                    <center>
                        <label style="font-size:24px;" class="header-label">Permintaan Pembelian Barang</label>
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
        <form role="form" method="POST" action="<?php echo site_url('inventory/proses_detail_ppb'); ?>" class="form-submit" name="" sync="sync">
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
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="separator">&nbsp;</div>
                    </div>
                    <!--TOP RIGHT COL-->
                    <div class="col-sm-6 col-md-6 col-lg-6 col-xs-6">
                        <div class="pembungkus">
                            <div class="row">
                                <div class="col-sm-12 col-md-12 col-lg-12 col-xs-12">
                                    <div class="form-inline pembungkus-lokasi" style="float:left;">
                                        <label style="color:red;">Jenis PPB : </label>
                                        <div class="form-group">
                                        <?php 
                                        $jenis_ppb1 = 'checked';
                                        $jenis_ppb2 = '';
                                        if (isset($kode_jenis)){
                                            if ($kode_jenis == 2) {
                                                $jenis_ppb1 = '';
                                                $jenis_ppb2 = 'checked';
                                            }
                                        }
                                        ?>
                                            <label class="radio-inline">
                                                <input <?php echo $disabled; ?> type="radio" name="optionJenis" id="optionJenis1" value="1" <?php echo $jenis_ppb1; ?>>Inventory
                                            </label>
                                            <label class="radio-inline">
                                                <input <?php echo $disabled; ?> type="radio" name="optionJenis" id="optionJenis2" value="2" <?php echo $jenis_ppb2; ?>>Asset
                                            </label>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="separator">&nbsp;</div>
                    </div>

                    <!--MID COL-->
                    <div class="col-sm-12 col-md-12 col-lg-12 col-xs-12">
                        <div class="row">
                            <div class="col-sm-2 col-md-3 col-lg-2 col-xs-2">
                                <div class="form-group">
                                    <label>PT/SITE</label>
                                    <div class="input-group custom-search-form">
                                        <input class="form-control" id="kode_pt" name="kode_pt" readonly="readonly" value="<?php if(isset($kode_pt)){ echo $kode_pt; } ?>">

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
                                    <input class="n_need form-control" readonly="readonly" id="nama_pt" value="<?php if(isset($site['nama_pt'])){ echo $site['nama_pt']; } ?>">
                                </div>
                            </div>
                        </div>
                    </div>

                    <!--LEFT COL-->
                    <div class="col-sm-6 col-md-6 col-lg-6 col-xs-6">
                        <div class="row">
                            <div class="col-sm-4 col-md-4 col-lg-4 col-xs-4">
                                <div class="form-group">
                                    <label>Tanggal</label>
                                    <input <?php echo $disabled; ?> readonly="readonly" id="tgl_transaksi" name="tgl_transaksi" class="form-control datetime" value="<?php if(isset($tgl_ppb)){ echo $tgl_ppb; }else{ echo date('d/m/Y'); }?>"/>
                                </div>
                            </div>
                        </div>
                        <div class="separator">&nbsp;</div>
                        <div class="row">
                            <div class="col-sm-9 col-md-7 col-lg-9 col-xs-9">
                                <label>Nomor PPB.</label>
                                <input id="kode_ppb" name="kode_ppb" class="form-control" readonly="readonly" value="<?php if(isset($no_ppb)){ echo $no_ppb; } ?>" >
                            </div>
                            <div class="col-sm-2 col-md-2 col-lg-2 col-xs-2">
                                <label style="visibility:hidden;">empty&nbsp;</label>
                                <button id="btn-proses" type="button" class="btn btn-success btn-sm" <?php if(isset($no_ppb)){ echo 'disabled="disabled"'; } ?>>Proses No PPB. </button>
                            </div>
                        </div>
                    </div>
                    <!--RIGHT COL-->
                    <div class="col-sm-6 col-md-6 col-lg-6 col-xs-6">
                        <div class="row">
                            <div class="col-sm-4 col-md-4 col-lg-4 col-xs-4">
                                <div class="form-group">
                                    <label>Lokasi</label>
                                    <div class="input-group custom-search-form">
                                        <input class="form-control" id="kode_bagian" name="kode_bagian"  value="<?php if(isset($kode_bagian)){ echo $kode_bagian; }else{ echo '3'; }?>" readonly="readonly">
                                        <span class="input-group-btn">
                                            <button id="btn-pt" <?php echo $disabled; ?> class="btn btn-default btn-modal" type="button" url="<?php echo site_url('setup/list_lokasi'); ?>" label="Lokasi" attr-table="kode_lokasi#nama_lokasi" attr-hidden="" attr-target="bagian_list">
                                                <i class="fa fa-chevron-down"></i>
                                            </button>
                                        </span>
                                    </div>
                                </div>
                            </div>
                            <div class="col-sm-6 col-md-6 col-lg-6col-xs-6">
                                <label>&nbsp;</label>
                                <div class="form-group">
                                    <input class="n_need form-control" readonly="readonly" id="nama_bagian" value="<?php if(isset($nama_bagian)){ echo $nama_bagian; }else{ echo 'UMUM'; } ?>">
                                </div>
                            </div>
                        </div>
                    </div>
                    <!--BOTTOM COL-->
                    <div class="col-sm-12 col-md-12 col-lg-12 col-xs-12">
                        <div class="separator">&nbsp;</div>
                        <div class="row">
                            <div class="col-sm-12 col-md-12 col-lg-12 col-xs-12">
                                <label>Keterangan</label>
                                <textarea <?php echo $disabled; ?> name="keterangan" class="form-control n_need" rows="4" style="resize: none;height:104px;"><?php if(isset($keterangan)){ echo $keterangan; } ?></textarea>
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
                                <th><center>Jenis</center></th>
                                <th class="before">Barcode</th>
                                <th class="after">Kode</th>
                                <th>Nama Barang</th>
                                <th>Satuan</th>
                                <th>Qty</th>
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
                                    <input <?php echo $disabled; ?> id="chk-box<?php echo $key; ?>" type="checkbox"/>
                                    <div id="flag<?php echo $key; ?>" value="<?php echo $value->flag; ?>" class="flag"></div>
                                </td>
                                <td> 
                                    <button <?php echo $disabled; ?> id="btn-sync<?php echo $key; ?>" type="button" class="btn btn-sync btn-sm" attr-coloumn="kode_pt#kode_ppb#tgl_transaksi" attr-data="#head-modul :input" <?php echo $c; ?>>
                                        <p id="sync<?php echo $key; ?>" class="fa  fa-rotate-right" style="margin:0 0 0px;<?php echo $f1; ?>"></p>
                                        <p id="de-sync<?php echo $key; ?>" class="fa  fa-refresh" style="margin:0 0 0px;<?php echo $f2; ?>" ></p>
                                    </button>
                                </td>
                                <td>
                                    <div class="input-group custom-search-form">
                                        <input class="form-control width-60" id="kode_jenis<?php echo $key; ?>" name="kode_jenis[]" value="<?php echo $value->kode_jenis; ?>" readonly="readonly">
                                        <span class="input-group-btn">
                                            <button <?php echo $disabled; ?> id="btn-jenis<?php echo $key; ?>" class="btn btn-default btn-modal" type="button" url="<?php echo site_url('inventory/get_jenis_detail'); ?>" label="LIST JENIS" attr-required="#kode_pt,input[id^='optionJenis']:checked"  attr-coloumn="kode_pt" attr-table="kode_jenis#nama_jenis" attr-target="list_jenis<?php echo $key; ?>">
                                                <i class="fa fa-chevron-down"></i>
                                            </button>
                                        </span>
                                    </div>
                                </td>
                                <td>
                                    <div class="input-group custom-search-form">
                                        <input class="primary-key form-control width-180" id="kode_barcode<?php echo $key; ?>" name="kode_barcode[]" value="<?php echo $value->kode_barcode; ?>" readonly="readonly">
                                        <input class="hidden-key form-control"  id="kode_hidden<?php echo $key; ?>" name="kode_hidden[]" style="display:none;" value="<?php echo $value->kode_barcode; ?>">
                                        <span class="input-group-btn">
                                            <button <?php echo $disabled; ?> id="btn-barcode<?php echo $key; ?>" class="btn btn-default btn-modal" type="button" url="<?php echo site_url('inventory/get_barcode_detail'); ?>" label="LIST BARCODE" attr-required="#kode_pt,input[id^='optionJenis']:checked,#kode_jenis<?php echo $key; ?>" attr-coloumn="kode_pt" attr-table="kode_barcode#kode_jenis#kode_barang#nama_barang#harga#custom1#custom2" attr-target="list_barcode<?php echo $key; ?>">
                                                <i class="fa fa-chevron-down"></i>
                                            </button>
                                        </span>
                                    </div>
                                </td>
                                
                                <td>
                                    <div class="input-group custom-search-form">
                                        <input class="form-control width-60" id="kode_barang<?php echo $key; ?>" name="kode_barang[]" readonly="readonly" value="<?php echo $value->kode_barang; ?>">
                                       <!--  <span class="input-group-btn">
                                            <button <?php echo $disabled; ?> id="btn-barang<?php echo $key; ?>" class="btn btn-default btn-modal" type="button" url="<?php echo site_url('inventory/get_barcode_detail'); ?>" label="LIST KODE BARANG" attr-required="#kode_pt,input[id^='optionJenis']:checked,#kode_jenis<?php echo $key; ?>" attr-coloumn="kode_pt#kode_jenis<?php echo $key; ?>" attr-table="kode_barcode#kode_jenis#kode_barang#nama_barang#harga#custom1#custom2" attr-target="list_barang<?php echo $key; ?>">
                                                <i class="fa fa-chevron-down"></i>
                                            </button>
                                        </span> -->
                                    </div>
                                </td>
                                <td>
                                    <div class="input-group custom-search-form">
                                        <input class="form-control width-180" id="nama_barang<?php echo $key; ?>" name="nama_barang[]" readonly="readonly" value="<?php echo $value->nama_barang; ?>">
                                       <!--  <span class="input-group-btn">
                                            <button <?php echo $disabled; ?> id="btn-nama<?php echo $key; ?>" class="btn btn-default btn-modal" type="button" url="<?php echo site_url('inventory/get_barcode_detail'); ?>" label="LIST NAMA BARANG" attr-required="#kode_pt,input[id^='optionJenis']:checked" attr-coloumn="kode_pt" attr-table="kode_barcode#kode_jenis#kode_barang#nama_barang#harga#custom1#custom2" attr-target="list_nama<?php echo $key; ?>">
                                                <i class="fa fa-chevron-down"></i>
                                            </button>
                                        </span> -->
                                    </div>
                                </td>
                                 <td>
                                        <div class="input-group custom-search-form">
                                            <input class="form-control width-100" id="nama_satuan<?php echo $key; ?>" name="nama_satuan[]" readonly="readonly" value="<?php echo $value->satuan; ?>">
                                            <span class="input-group-btn">
                                                <button id="btn-satuan<?php echo $key; ?>" class="btn btn-default btn-modal" <?php echo $disabled; ?> type="button" url="<?php echo site_url('inventory/get_konversi_satuan'); ?>" label="LIST SATUAN" attr-required="#nama_satuan<?php echo $key; ?>" attr-coloumn="nama_satuan<?php echo $key; ?>" attr-table="satuan" attr-target="list_satuan<?php echo $key; ?>">
                                                    <i class="fa fa-chevron-down"></i>
                                                </button>
                                            </span>
                                        </div>
                                    </td>
                                
                                <td><input <?php echo $disabled; ?> id="qty<?php echo $key; ?>" name="qty[]" class="form-control number-container width-180" value="<?php echo $value->jumlah; ?>"></td>
                            </tr>
                            <?php } ?>
                            <?php }else{ ?>
                            <tr index="0">
                                <td>
                                    <input id="chk-box0" type="checkbox"/>
                                    <div id="flag0" value="1" class="flag"></div>
                                </td>
                                <td> 
                                    <button id="btn-sync0" type="button" class="btn btn-sync btn-sm" attr-coloumn="kode_pt#kode_ppb#tgl_transaksi" attr-data="#head-modul :input">
                                        <p id="sync0" class="fa  fa-rotate-right" style="margin:0 0 0px;"></p>
                                        <p id="de-sync0" class="fa  fa-refresh" style="margin:0 0 0px;display:none;" ></p>
                                    </button>
                                </td>
                                 <td>
                                    <div class="input-group custom-search-form">
                                        <input class="form-control width-60" id="kode_jenis0" name="kode_jenis[]" readonly="readonly">
                                        <span class="input-group-btn">
                                            <button id="btn-jenis0" class="btn btn-default btn-modal" type="button" url="<?php echo site_url('inventory/get_jenis_detail'); ?>" label="LIST JENIS" attr-required="#kode_pt,input[id^='optionJenis']:checked" attr-coloumn="kode_pt" attr-table="kode_jenis#nama_jenis" attr-target="list_jenis0">
                                                <i class="fa fa-chevron-down"></i>
                                            </button>
                                        </span>
                                    </div>
                                </td>
                                <td>
                                    <div class="input-group custom-search-form">
                                        <input class="primary-key form-control width-180" id="kode_barcode0" name="kode_barcode[]" readonly="readonly">
                                        <input class="last form-control" id="kode_hidden0" name="kode_hidden[]"  style="display:none;">
                                        <span class="input-group-btn">
                                            <button id="btn-barcode0" class="btn btn-default btn-modal" type="button" url="<?php echo site_url('inventory/get_barcode_detail'); ?>" label="LIST BARCODE" attr-required="#kode_pt,input[id^='optionJenis']:checked,#kode_jenis0" attr-coloumn="kode_pt" attr-table="kode_barcode#kode_jenis#kode_barang#nama_barang#harga#custom1#custom2" attr-target="list_barcode0">
                                                <i class="fa fa-chevron-down"></i>
                                            </button>
                                        </span>
                                    </div>
                                </td>
                               
                                <td>
                                    <div class="input-group custom-search-form">
                                        <input class="form-control width-60" id="kode_barang0" name="kode_barang[]" readonly="readonly">
                                      <!--   <span class="input-group-btn">
                                            <button id="btn-barang0" class="btn btn-default btn-modal" type="button" url="<?php echo site_url('inventory/get_barcode_detail'); ?>" label="LIST KODE BARANG" attr-required="#kode_pt,input[id^='optionJenis']:checked,#kode_jenis0" attr-coloumn="kode_pt#kode_jenis0" attr-table="kode_barcode#kode_jenis#kode_barang#nama_barang#harga#custom1#custom2" attr-target="list_barang0">
                                                <i class="fa fa-chevron-down"></i>
                                            </button>
                                        </span> -->
                                    </div>
                                </td>
                                <td>
                                    <div class="input-group custom-search-form">
                                        <input class="form-control width-180" id="nama_barang0" name="nama_barang[]" readonly="readonly">
                                        <!-- <span class="input-group-btn">
                                            <button id="btn-nama0" class="btn btn-default btn-modal" type="button" url="<?php echo site_url('inventory/get_barcode_detail'); ?>" label="LIST NAMA BARANG" attr-required="#kode_pt,input[id^='optionJenis']:checked" attr-coloumn="kode_pt" attr-table="kode_barcode#kode_jenis#kode_barang#nama_barang#harga#custom1#custom2" attr-target="list_nama0">
                                                <i class="fa fa-chevron-down"></i>
                                            </button>
                                        </span> -->
                                    </div>
                                </td>
                                <td>
                                        <div class="input-group custom-search-form">
                                            <input class="form-control width-100" id="nama_satuan0" name="nama_satuan[]" readonly="readonly" >
                                            <span class="input-group-btn">
                                                <button id="btn-satuan0" class="btn btn-default btn-modal" type="button" url="<?php echo site_url('inventory/get_konversi_satuan'); ?>" label="LIST SATUAN" attr-required="#nama_satuan0" attr-coloumn="nama_satuan0" attr-table="satuan" attr-target="list_satuan0">
                                                    <i class="fa fa-chevron-down"></i>
                                                </button>
                                            </span>
                                        </div>
                                    </td>
                                <td><input id="qty0" name="qty[]" class="form-control number-container width-180" value="0"></td> 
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
                    <button id='btn-print1' type="button" class="btn btn-primary btn-sm" attr-url="<?php echo site_url("inventory/cetak_ppb"); ?>" attr-coloumn="kode_pt#kode_ppb" modul="report#1" style="margin-left:20px;" data-toggle="tooltip" data-placement="top" title="Cetak ke layar">
                        <p class="fa fa-file-text" style="margin:0 0 0px;"></p>
                    </button>
                    <button id="btn-new" type="button" class="btn btn-primary btn-sm" url="<?php echo site_url('inventory/trans_ppb'); ?>" data-toggle="tooltip" data-placement="top" title="Transaksi baru">
                        <p class="fa fa-pencil" style="margin:0 0 0px;"></p>
                    </button>
                    <button <?php echo $disabled; ?> id="btn-delete" type="button" class="btn btn-danger btn-sm" data-toggle="tooltip" data-placement="top" title="Hapus transaksi" attr-data="#kode_pt,#kode_ppb,#tgl_transaksi" url="<?php echo site_url('inventory/trans_ppb'); ?>">
                        <p class="fa fa-trash-o" style="margin:0 0 0px;"></p>
                    </button>
                    <button <?php echo $disabled; ?> id="btn-save" toogle="disable" type="button" class="btn btn-primary btn-sm" data-toggle="tooltip" data-placement="top" title="Simpan Semua" attr-coloumn="#kode_pt#kode_ppb">
                        <p class="fa fa-save" style="margin:0 0 0px;"></p>
                    </button>
                    
                </div>
                <div class="col-sm-3 col-md-4 col-lg-3 col-xs-3">
                    <button <?php echo $disabled; ?> id="btn-hapus" role="long" type="button" class="btn btn-danger btn-sm" style="background-color:#dd4b39;" attr-coloumn="kode_pt" attr-data="#kode_pt,#kode_ppb,#tgl_transaksi">Hapus Detail </button>
                    <button id="btn-batal" role="long" type="button" class="btn btn-warning btn-sm" style="background-color:#C26304;" attr-coloumn="kode_pt" attr-data="#kode_pt,#kode_ppb,#tgl_transaksi">Batal Simpan</button>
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