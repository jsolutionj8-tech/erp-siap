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
            if (typeof row[3] !== "undefined") {
                $('#kode_pt').val($.trim(row[0]));
                get_site_name('<?php echo site_url("accounting/get_accounting_pt_name"); ?>',$.trim(row[0]),$.trim(row[1]));
                $('#no_lokasi').val($.trim(row[2]));
                $('#global-modal').modal('hide');
                reset_text_field(2);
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

                set_harga_total(index,[$.trim(row[4])]);
                $('#kode_barcode'+index).val($.trim(row[0]));
                $('#kode_jenis'+index).val($.trim(row[1]));
                $('#kode_barang'+index).val($.trim(row[2]));
                $('#nama_barang'+index).val($.trim(row[3]));
                $('#satuan'+index).val($.trim(row[6]));
                $('#global-modal').modal('hide');
                update_notlock('#btn-sync'+index,'1');
            }
        }else if (modal.indexOf('list_jenis') >= 0) {
            if (typeof row[0] !== "undefined") {
                var index = modal.replace('list_jenis','');
                set_harga_total(index,['0']);
                $('#kode_barcode'+index).val('');
                $('#kode_jenis'+index).val($.trim(row[0]));
                $('#kode_barang'+index).val('');
                $('#nama_barang'+index).val('');
                $('#satuan'+index).val('');
                $('#global-modal').modal('hide');
                update_notlock('#btn-sync'+index,'1');
            }
        }else if (modal.indexOf('list_barang') >= 0) {
            if (typeof row[0] !== "undefined") {
                var index = modal.replace('list_barang','');
                $("input[id^='kode_barcode']").each(function() {
                   list.push($(this).val());
                });

                if(jQuery.inArray($.trim(row[0]),list) != -1){
                    jAlert('KODE BARCODE SUDAH DIPAKAI!','Warning');
                    return false;
                }
                set_harga_total(index,[$.trim(row[5])]);
                $('#kode_barcode'+index).val($.trim(row[0]));
                $('#kode_jenis'+index).val($.trim(row[1]));
                $('#kode_barang'+index).val($.trim(row[2]));
                $('#nama_barang'+index).val($.trim(row[3]));
                $('#satuan'+index).val($.trim(row[4]));
                $('#global-modal').modal('hide');
                update_notlock('#btn-sync'+index,'1');
            }
        }else if (modal.indexOf('list_nama') >= 0) {
            if (typeof row[0] !== "undefined") {
                var index = modal.replace('list_nama','');
                $("input[id^='kode_barcode']").each(function() {
                   list.push($(this).val());
                });

                if(jQuery.inArray($.trim(row[3]),list) != -1){
                    jAlert('KODE BARCODE SUDAH DIPAKAI!','Warning');
                    return false;
                }
                set_harga_total(index,[$.trim(row[5])]);
                $('#kode_barcode'+index).val($.trim(row[3]));
                $('#kode_jenis'+index).val($.trim(row[1]));
                $('#kode_barang'+index).val($.trim(row[2]));
                $('#nama_barang'+index).val($.trim(row[0]));
                $('#satuan'+index).val($.trim(row[4]));
                $('#global-modal').modal('hide');
                update_notlock('#btn-sync'+index,'1');
            }
        }else if (modal.indexOf('npk_list') >= 0) {
            if (typeof row[0] !== "undefined") {
                var index = modal.replace('npk_list','');
                $('#kode_npk'+index).val($.trim(row[0]));
                $('#nama_npk'+index).val($.trim(row[1]));
                $('#global-modal').modal('hide');
            }
        }
    });

    $(document).on('click',"input[id^='optionLokasi']" ,function() {
        var len = $('#table-body').length;
        var sat = $('#table-body tr:first').find('td:nth-child(4)').find('input:text').val();
        if (len > 1 || sat != "") {
            jAlert('Hapus detail terlebih dahulu', 'Warning');
            return false;
        }else{
            reset_text_field(1);
        }
    });

    $(document).on('click',"input[id^='optionJenis']" ,function() {
        var len = $('#table-body').length;
        var sat = $('#table-body tr:first').find('td:nth-child(4)').find('input:text').val();
        if (len > 1 || sat != "") {
            jAlert('Hapus detail terlebih dahulu', 'Warning');
            return false;
        }else{
            reset_text_field(1);
        }
    });

    $("#btn-proses").click(function() {
        var kode_pt = $('#kode_pt').val();
        if (typeof kode_pt === "undefined" || kode_pt.length == 0) {
            jAlert('KODE PT KOSONG!','Warning');
            return false;
        }else{
            var url = '<?php echo site_url("inventory/get_last_pemutihan"); ?>';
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
                    var full_kode = 'BA.'+zero.pad(no_akhir)+'.'+lokasi+'/'+kode_pt+'/'+month+'-'+year+'.'+no_lokasi+'-'+user;
                    $('#kode_ba').val(full_kode);
                    $('#btn-proses').prop('disabled',true);
                }
            });    
        }
    });

    $(document).on('change',"input[id^='qty']" ,function() {
        if ($(this).autoNumeric('get').length < 1 ) {
            jAlert('Qty kosong!', 'Warning');
        }else{
            var index = $(this).closest('tr').index();
            var data = $('#harga'+index).autoNumeric('get');
            set_harga_total(index,[data]);  
        }
    });

    $(document).on('focusout',"input[id^='qty']" ,function() {
        if ($(this).autoNumeric('get').length < 1 ) {
            $(this).autoNumeric('set','0');
        }
    });
});

// tooltip demo
function load_masking(){
    $('input[id^="qty"]').autoNumeric('init', {aSep: '.', aDec: ','});  
    $('input[id^="harga"]').autoNumeric('init', {aSep: '.', aDec: ','});  
    $('input[id^="total"]').autoNumeric('init', {aSep: '.', aDec: ','}); 
    $('input[id^="grandtotal"]').autoNumeric('init', {aSep: '.', aDec: ','});  
}

function reset_text_field(level){
    if (level == '1') {
        $('#kode_pt').val('');
        $('#nama_pt').val('');
    }
    $('#kode_ba').val('');
    $('#btn-proses').removeAttr('disabled');
}

function add_row(){
    var len = $('#table-body tr:last').closest('tr').attr('index');
    var i = parseInt(len) + 1;
    var jum = parseInt(i)+1;

    var data = ['1','','','','','','0','0','0'];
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
    var data = ['1','','','','','','0','0','0'];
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
    $('input[id^="chk-box"]:checked').closest('tr').find("button[id^='btn-sync']").each(function(){
        var id = $(this).attr('id');
        update_notlock('#'+id,1);
    });
}

function replicate_hidden(button){
    var value = $(button).closest('tr').find('.primary-key').val();
    $(button).closest('tr').find('.hidden-key').val(value);
}


 function set_harga_total(index,value){
    if (value[0] == '') {
        value[0] = 0;
    };

    $('#harga'+index).autoNumeric('set',value);
    var total = (parseFloat($('#qty'+index).autoNumeric('get'))*parseFloat(value));
    $('#total'+index).autoNumeric('set',total);
    set_header_total();
}

function set_header_total(){
    
    var total = 0 ;
    $("input:text[id^='total']").each(function(){
       total += parseFloat($(this).autoNumeric('get'));
    });
    $('#grandtotal').autoNumeric('set',total);
    load_masking();
    //var url = '<?php echo site_url("inventory/tulis_terbilang"); ?>/'+total;
    //ajax_getURL('10',url);

    $('#input-terbilang-id').val(to_text(total));
}


function append_table(index,data){
    $('#table-body').append('<tr index="'+index+'">'
                                +'<td>'
                                    +'<input id="chk-box'+index+'" type="checkbox"/>'
                                    +'<div id="flag'+index+'" value="'+data[0]+'" class="flag"></div>'
                                +'</td>'
                                +'<td>'
                                    +'<button id="btn-sync'+index+'" type="button" class="btn btn-sync btn-sm" attr-coloumn="kode_pt#kode_ba#tgl_ba" attr-data="#attr-heading :input">'
                                        +'<p id="sync'+index+'" class="fa  fa-rotate-right" style="margin:0 0 0px;"></p>'
                                        +'<p id="de-sync'+index+'" class="fa  fa-refresh" style="margin:0 0 0px;display:none;" ></p>'
                                    +'</button>'
                                +'</td>'
                                +'<td>'
                                    +'<div class="input-group custom-search-form">'
                                        +'<input id="kode_barcode'+index+'" name="kode_barcode[]" class="form-control field-container cursor-point width-100 primary-key" readonly="readonly" value="'+data[1]+'">'
                                        +'<span class="input-group-btn">'
                                            +'<button id="btn-barcode'+index+'" class="btn btn-default btn-modal" type="button" url="<?php echo site_url('inventory/get_barcode_detail'); ?>" label="LIST BARCODE" attr-required="#kode_pt,input[id^=\'optionJenis\']:checked,#kode_jenis'+index+'" attr-coloumn="kode_pt" attr-table="kode_barcode#kode_jenis#kode_barang#nama_barang#harga#custom1#custom2#satuan" attr-target="list_barcode'+index+'">'
                                                +'<i class="fa fa-chevron-down"></i>'
                                            +'</button>'
                                        +'</span>'
                                    +'</div>'
                                    +'<input id="kode_hidden'+index+'" name="kode_hidden[]" class="form-control hidden-key" style="display:none;" value="'+data[1]+'">'
                                +'</td>'
                                +'<td>'
                                    +'<div class="input-group custom-search-form">'
                                        +'<input id="kode_jenis'+index+'" name="kode_jenis[]" class="form-control field-container cursor-point width-60" readonly="readonly" value="'+data[2]+'">'
                                        +'<span class="input-group-btn">'
                                            +'<button id="btn-jenis'+index+'" class="btn btn-default btn-modal" type="button" url="<?php echo site_url('inventory/get_jenis_detail'); ?>" label="LIST JENIS" attr-required="#kode_pt,input[id^=\'optionJenis\']:checked" attr-coloumn="kode_pt" attr-table="kode_jenis#nama_jenis" attr-target="list_jenis'+index+'">'
                                                +'<i class="fa fa-chevron-down"></i>'
                                            +'</button>'
                                        +'</span>'
                                    +'</div>'
                                +'</td>'
                                +'<td>'
                                    +'<div class="input-group custom-search-form">'
                                        +'<input id="kode_barang'+index+'" name="kode_barang[]" class="form-control field-container cursor-point width-60" readonly="readonly" value="'+data[3]+'">'
                                        +'<span class="input-group-btn">'
                                            +'<button id="btn-barang'+index+'" class="btn btn-default btn-modal" type="button" url="<?php echo site_url('inventory/get_barcode_detail'); ?>" label="LIST KODE BARANG" attr-required="#kode_pt,input[id^=\'optionJenis\']:checked,#kode_jenis'+index+'" attr-coloumn="kode_pt#kode_jenis'+index+'" attr-table="kode_barcode#kode_jenis#kode_barang#nama_barang#harga#custom1#custom2#satuan" attr-target="list_barang'+index+'">'
                                                +'<i class="fa fa-chevron-down"></i>'
                                            +'</button>'
                                        +'</span>'
                                    +'</div>'
                                +'</td>'
                                +'<td>'
                                    +'<div class="input-group custom-search-form">'
                                        +'<input id="nama_barang'+index+'" name="nama_barang[]" class="form-control field-container cursor-point width-180" readonly="readonly" value="'+data[4]+'">'
                                        +'<span class="input-group-btn">'
                                            +'<button id="btn-nama'+index+'" class="btn btn-default btn-modal" type="button" url="<?php echo site_url('inventory/get_barcode_detail'); ?>" label="LIST NAMA BARANG" attr-required="#kode_pt,input[id^=\'optionJenis\']:checked,#kode_jenis'+index+'" attr-coloumn="kode_pt" attr-table="kode_barcode#kode_jenis#kode_barang#nama_barang#harga#custom1#custom2#satuan" attr-target="list_nama'+index+'">'
                                                +'<i class="fa fa-chevron-down"></i>'
                                            +'</button>'
                                        +'</span>'
                                    +'</div>'
                                +'</td>'
                                +'<td>'
                                    +'<input id="satuan'+index+'" readonly="readonly" name="satuan[]" class="form-control field-container width-80" value="'+data[5]+'">'
                                +'</td>'
                                +'<td>'
                                    +'<input id="qty'+index+'" name="qty[]" class="form-control number-container width-100" value="'+data[6]+'">'
                                +'</td>'
                                +'<td>'
                                    +'<input readonly="readonly" id="harga'+index+'" name="harga[]" class="form-control number-container width-160" value="'+data[7]+'">'
                                +'</td>'
                                +'<td>'
                                    +'<input readonly="readonly" id="total'+index+'" name="total[]" class="form-control number-container width-160" value="'+data[8]+'">'
                                +'</td>'
                            +'</tr>');

    load_masking();
}


</script>

<!-- START BREADCRUMB -->
<ul class="breadcrumb">
    <li><a href="#">Inventory</a></li>
    <li class="active"><span id="h_label2">Pemutihan Barang</span></li>
</ul>
<!-- END BREADCRUMB -->

<div class="panel panel-default">
    <div class="panel-heading header-container">
        <div class="row">
            <div class="col-sm-12 col-md-12 col-lg-12 col-xs-12">
                <div class="form-inline">
                    <center>
                        <label style="font-size:24px;" class="header-label">Pemutihan Barang</label>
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
        <form class="form-submit" method="POST" action="<?php echo site_url('inventory/proses_detail_pemutihan'); ?>">
             <!--##-->
            <div id="top-modul">
                <input id="modul" value="trans" style="display:none;"/>
                <input id="h_flag" value="<?php if(isset($h_flag)){ echo $h_flag; }else{ echo '1'; }?>" style="display:none;"/>
                <input id="method" name="method" value="insert:all" style="display:none;"/>
                <input id="month" style="display:none;" value="<?php if(isset($periode[0])){ echo $periode[0]->bulan; }else{ echo date("m"); } ?>">
                <input id="user" style="display:none;" value="<?php echo $this->session->userdata['logged_in']['iduser']; ?>">
                <input id="year" style="display:none;" value="<?php if(isset($periode[0])){ echo $periode[0]->tahun; }else{ echo  date("Y"); } ?>">
                <input id="tipe1" style="display:none;" value="1">
                <input id="tipe2" style="display:none;" value="2">
            </div>

            <div class="row-fluid">
                 <div id="head-modul">

                <!--LEFT COL-->
                <div id="attr-heading">
                    <div class="col-sm-6 col-md-6 col-lg-6 col-xs-6">
                        <div class="pembungkus">
                            <div class="row">
                                <div class="col-sm-12 col-md-12 col-lg-12 col-xs-12">
                                    <div class="form-inline pembungkus-lokasi" style="float:left;">
                                        <label>Domisili &nbsp;&nbsp;&nbsp;&nbsp;: </label>
                                        <div class="form-group">
                                            <?php
                                                $lokasi1 = 'checked';
                                                $lokasi2 = ''; 
                                                if (isset($lokasi)){
                                                    if ($lokasi == 2) {
                                                        $status1 = '';
                                                        $status2 = 'checked';
                                                    }
                                                }
                                            ?>
                                            <label class="radio-inline">
                                                <input <?php echo $disabled; ?> type="radio" name="optionLokasi" id="optionLokasi1" value="1" <?php echo $lokasi1; ?>>HO
                                            </label>
                                            <label class="radio-inline">
                                                <input <?php echo $disabled; ?> type="radio" name="optionLokasi" id="optionLokasi2" value="2" <?php echo $lokasi2; ?>>SITE
                                            </label>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="separator">&nbsp;</div>
                        <div class="separator">&nbsp;</div>
                        <div class="row">
                            <div class="col-sm-4 col-md-5 col-lg-4 col-xs-4">
                                <div class="form-group">
                                    <label>PT/SITE</label>
                                    <div class="input-group custom-search-form">
                                        <input class="form-control" id="kode_pt" name="kode_pt" readonly="readonly" value="<?php if(isset($site_id)){ echo $site_id; } ?>">

                                        <input class="n_need form-control" id="no_lokasi" style="display:none;">
                                        <span class="input-group-btn">
                                            <button <?php echo $disabled; ?> id="btn-pt" class="btn btn-default btn-modal" type="button" url="<?php echo site_url('accounting/list_site'); ?>" label="PT/SITE" attr-option="1" attr-table="kode_pt#no_lokasi#area#nama_pt#option_level" attr-hidden="no_lokasi#option_level" attr-target="site_list">
                                                <i class="fa fa-chevron-down"></i>
                                            </button>
                                        </span>
                                    </div>
                                </div>
                            </div>
                            <div class="col-sm-8 col-md-7 col-lg-8 col-xs-8">
                                <label>&nbsp;</label>
                                <div class="form-group">
                                    <input class="form-control" readonly="readonly" id="nama_pt" value="<?php if(isset($site['nama_pt'])){ echo $site['nama_pt']; } ?>">
                                </div>
                            </div>
                        </div>
                        <div class="separator">&nbsp;</div>
                        <div class="row">
                            <div class="col-sm-9 col-md-7 col-lg-9 col-xs-9">
                                <label>Nomor BA.</label>
                                <input id="kode_ba" name="kode_ba" class="form-control" readonly="readonly"  value="<?php if(isset($no_ba)){ echo $no_ba; } ?>" >
                            </div>
                            <div class="col-sm-2 col-md-2 col-lg-2 col-xs-2">
                                <label style="visibility:hidden;">empty&nbsp;</label>
                                <button id="btn-proses" type="button" class="btn btn-success btn-sm" <?php if(isset($no_ba)){ echo 'disabled="disabled"'; } ?>>Proses No BA. </button>
                            </div>
                        </div>
                        <div class="separator">&nbsp;</div>
                        <div class="row">
                            <div class="col-sm-12 col-md-12 col-lg-12 col-xs-12">
                                <div class="form-group">
                                    <label>Keterangan</label>
                                    <div class="form-group">
                                    <textarea <?php echo $disabled; ?> name="keterangan" class="form-control" rows="2" style="resize: none;height:60px;"><?php if(isset($keterangan)){ echo $keterangan; } ?></textarea>
                                </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!--RIGHT COL-->
                    <div class="col-sm-6 col-md-6 col-lg-6 col-xs-6">
                        <div class="pembungkus">
                            <div class="row">
                                <div class="col-sm-12 col-md-12 col-lg-12 col-xs-12">
                                    <div class="form-inline pembungkus-lokasi" style="float:left;">
                                        <label style="margin-left:20px;color:red;">Jenis Barang : </label>
                                        <div class="form-group">
                                        <?php 
                                        $tipe1 = 'checked';
                                        $tipe2 = '';
                                        if (isset($jenis)){
                                            if ($jenis == 2) {
                                                $tipe1 = '';
                                                $tipe2 = 'checked';
                                            }
                                        }
                                        ?>
                                            <label class="radio-inline">
                                                <input <?php echo $disabled; ?> type="radio" name="optionJenis" id="optionJenis1" value="1" <?php echo $tipe1; ?>>Inventory
                                            </label>
                                            <label class="radio-inline">
                                                <input <?php echo $disabled; ?> type="radio" name="optionJenis" id="optionJenis2" value="2" <?php echo $tipe2; ?>>Asset
                                            </label>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="separator">&nbsp;</div>
                        <div class="separator">&nbsp;</div>
                            <div class="row">
                                <div class="col-sm-5 col-md-5 col-lg-5 col-xs-5">
                                    <div class="form-group">
                                        <label>Tanggal</label>
                                        <input <?php echo $disabled; ?> id="tgl_ba" name="tgl_ba" class="form-control datetime" value="<?php if(isset($tgl_ba)){ echo $tgl_ba; }else{ echo date('d/m/Y'); }?>"/>
                                    </div>
                                </div>
                            </div>
                            <div class="separator" style="height:68px;">&nbsp;</div>
                            <div class="row">
                                <div class="col-sm-12 col-md-12 col-lg-12 col-xs-12">
                                    <div class="form-group">
                                        <label>Total</label>
                                        <div class="form-group">
                                        <input class="form-control number-container" readonly="readonly" id="grandtotal" name="total_heading" style="height:60px;" value="<?php if(isset($total)){ echo $total; }else{ echo '0'; } ?>">
                                    </div>
                                    </div>
                                </div>
                            </div>
                    </div>
                </div>
            </div>
            </div>
            <div class="col-sm-12 col-md-12 col-lg-12 col-xs-12">
                <label>Terbilang</label>
                <textarea readonly="readonly" id="terbilang" name="terbilang" class="form-control" rows="2" style="resize:none;height:50px;text-align:center;font-size:28px;"><?php if(isset($terbilang)){ echo $terbilang; } ?></textarea>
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
                                <th>Jumlah</th>
                                <th>Harga</th>
                                <th>Total</th>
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
                            ?>
                            <tr index="<?php echo $key; ?>">
                                <td>
                                    <input <?php echo $disabled; ?> id="chk-box<?php echo $key; ?>" type="checkbox"/>
                                    <div id="flag<?php echo $key; ?>" value="<?php echo $value->flag; ?>" class="flag"></div>
                                </td>
                                <td> 
                                    <button <?php echo $disabled; ?> id="btn-sync<?php echo $key; ?>" type="button" class="btn btn-sync btn-sm" attr-coloumn="kode_pt#kode_ba#tgl_ba" attr-data="#attr-heading :input" <?php echo $c; ?>>
                                        <p id="sync<?php echo $key; ?>" class="fa  fa-rotate-right" style="margin:0 0 0px;<?php echo $f1; ?>"></p>
                                        <p id="de-sync<?php echo $key; ?>" class="fa  fa-refresh" style="margin:0 0 0px;<?php echo $f2; ?>" ></p>
                                    </button>
                                </td>
                                <td>
                                    <div class="input-group custom-search-form">
                                        <input id="kode_barcode<?php echo $key; ?>" name="kode_barcode[]" class="form-control field-container width-100 primary-key" value="<?php echo $value->kode_barcode; ?>" readonly="readonly">
                                        <span class="input-group-btn">
                                            <button <?php echo $disabled; ?> id="btn-barcode<?php echo $key; ?>" class="btn btn-default btn-modal" type="button" url="<?php echo site_url('inventory/get_barcode_detail'); ?>" label="LIST BARCODE" attr-required="#kode_pt,input[id^='optionJenis']:checked,#kode_jenis<?php echo $key; ?>" attr-coloumn="kode_pt" attr-table="kode_barcode#kode_jenis#kode_barang#nama_barang#harga#custom1#custom2#satuan" attr-target="list_barcode<?php echo $key; ?>">
                                                <i class="fa fa-chevron-down"></i>
                                            </button>
                                        </span>
                                    </div>
                                    <input id="kode_hidden<?php echo $key; ?>" name="kode_hidden[]" class="form-control hidden-key" style="display:none;" value="<?php echo $value->kode_barcode; ?>">
                                </td>
                                <td>
                                    <div class="input-group custom-search-form">
                                        <input id="kode_jenis<?php echo $key; ?>" name="kode_jenis[]" class="form-control field-container width-60" value="<?php echo $value->kode_jenis; ?>" readonly="readonly">
                                        <span class="input-group-btn">
                                            <button <?php echo $disabled; ?> id="btn-jenis<?php echo $key; ?>" class="btn btn-default btn-modal" type="button" url="<?php echo site_url('inventory/get_jenis_detail'); ?>" label="LIST JENIS" attr-required="#kode_pt,input[id^='optionJenis']:checked"  attr-coloumn="kode_pt" attr-table="kode_jenis#nama_jenis" attr-target="list_jenis<?php echo $key; ?>">
                                                <i class="fa fa-chevron-down"></i>
                                            </button>
                                        </span>
                                    </div>
                                </td>
                                <td>
                                    <div class="input-group custom-search-form">
                                        <input id="kode_barang<?php echo $key; ?>" name="kode_barang[]" class="form-control field-container width-60" value="<?php echo $value->kode_barang; ?>" readonly="readonly">
                                        <span class="input-group-btn">
                                            <button <?php echo $disabled; ?> id="btn-barang<?php echo $key; ?>" class="btn btn-default btn-modal" type="button" url="<?php echo site_url('inventory/get_barcode_detail'); ?>" label="LIST KODE BARANG" attr-required="#kode_pt,input[id^='optionJenis']:checked,#kode_jenis<?php echo $key; ?>" attr-coloumn="kode_pt#kode_jenis<?php echo $key; ?>" attr-table="kode_barcode#kode_jenis#kode_barang#nama_barang#harga#custom1#custom2#satuan" attr-target="list_barang<?php echo $key; ?>">
                                                <i class="fa fa-chevron-down"></i>
                                            </button>
                                        </span>
                                    </div>
                                </td>
                                <td>
                                    <div class="input-group custom-search-form">
                                        <input id="nama_barang<?php echo $key; ?>" name="nama_barang[]" class="form-control field-container width-180" value="<?php echo $value->nama_barang; ?>" readonly="readonly">
                                        <span class="input-group-btn">
                                            <button <?php echo $disabled; ?> id="btn-nama<?php echo $key; ?>" class="btn btn-default btn-modal" type="button" url="<?php echo site_url('inventory/get_barcode_detail'); ?>" label="LIST NAMA BARANG" attr-required="#kode_pt,input[id^='optionJenis']:checked,#kode_jenis<?php echo $key; ?>" attr-coloumn="kode_pt" attr-table="kode_barcode#kode_jenis#kode_barang#nama_barang#harga#custom1#custom2#satuan" attr-target="list_nama<?php echo $key; ?>">
                                                <i class="fa fa-chevron-down"></i>
                                            </button>
                                        </span>
                                    </div>
                                </td>
                                <td>
                                    <input id="satuan<?php echo $key; ?>" readonly="readonly" name="satuan[]" class="form-control field-container width-80"  maxlength="10" value="<?php echo $value->satuan; ?>">
                                </td>
                                <td>
                                    <input <?php echo $disabled; ?> id="qty<?php echo $key; ?>" name="qty[]" class="form-control number-container width-100" value="<?php echo $value->jumlah; ?>">
                                </td>
                                <td>
                                    <input readonly="readonly" id="harga<?php echo $key; ?>" name="harga[]" class="form-control number-container width-160" value="<?php echo $value->harga_satuan; ?>">
                                </td>
                                <td>
                                    <input readonly="readonly" id="total<?php echo $key; ?>" name="total[]" class="form-control number-container width-160" value="<?php echo $value->harga_total; ?>">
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
                                    <button id="btn-sync0" type="button" class="btn btn-sync btn-sm" attr-coloumn="kode_pt#kode_ba#tgl_ba" attr-data="#attr-heading :input">
                                        <p id="sync0" class="fa  fa-rotate-right" style="margin:0 0 0px;"></p>
                                        <p id="de-sync0" class="fa  fa-refresh" style="margin:0 0 0px;display:none;" ></p>
                                    </button>
                                </td>
                                <td>
                                    <div class="input-group custom-search-form">
                                        <input id="kode_barcode0" name="kode_barcode[]" class="form-control field-container cursor-point width-100 primary-key" readonly="readonly" value="">
                                        <span class="input-group-btn">
                                            <button id="btn-barcode0" class="btn btn-default btn-modal" type="button" url="<?php echo site_url('inventory/get_barcode_detail'); ?>" label="LIST BARCODE" attr-required="#kode_pt,input[id^='optionJenis']:checked,#kode_jenis0" attr-coloumn="kode_pt" attr-table="kode_barcode#kode_jenis#kode_barang#nama_barang#harga#custom1#custom2#satuan" attr-target="list_barcode0">
                                                <i class="fa fa-chevron-down"></i>
                                            </button>
                                        </span>
                                    </div>
                                    <input id="kode_hidden0" name="kode_hidden[]" class="form-control hidden-key" style="display:none;" value="">
                                </td>
                                <td>
                                    <div class="input-group custom-search-form">
                                        <input id="kode_jenis0" name="kode_jenis[]" class="form-control field-container cursor-point width-60" readonly="readonly" value="">
                                        <span class="input-group-btn">
                                            <button id="btn-jenis0" class="btn btn-default btn-modal" type="button" url="<?php echo site_url('inventory/get_jenis_detail'); ?>" label="LIST JENIS" attr-required="#kode_pt,input[id^='optionJenis']:checked" attr-coloumn="kode_pt" attr-table="kode_jenis#nama_jenis" attr-target="list_jenis0">
                                                <i class="fa fa-chevron-down"></i>
                                            </button>
                                        </span>
                                    </div>
                                </td>
                                <td>
                                    <div class="input-group custom-search-form">
                                        <input id="kode_barang0" name="kode_barang[]" class="form-control field-container cursor-point width-60" readonly="readonly" value="">
                                        <span class="input-group-btn">
                                            <button id="btn-barang0" class="btn btn-default btn-modal" type="button" url="<?php echo site_url('inventory/get_barcode_detail'); ?>" label="LIST KODE BARANG" attr-required="#kode_pt,input[id^='optionJenis']:checked,#kode_jenis0" attr-coloumn="kode_pt#kode_jenis0" attr-table="kode_barcode#kode_jenis#kode_barang#nama_barang#harga#custom1#custom2#satuan" attr-target="list_barang0">
                                                <i class="fa fa-chevron-down"></i>
                                            </button>
                                        </span>
                                    </div>
                                </td>
                                <td>
                                    <div class="input-group custom-search-form">
                                        <input id="nama_barang0" name="nama_barang[]" class="form-control field-container cursor-point width-180" readonly="readonly" value="">
                                         <span class="input-group-btn">
                                            <button id="btn-nama0" class="btn btn-default btn-modal" type="button" url="<?php echo site_url('inventory/get_barcode_detail'); ?>" label="LIST NAMA BARANG" attr-required="#kode_pt,input[id^='optionJenis']:checked,#kode_jenis0" attr-coloumn="kode_pt" attr-table="kode_barcode#kode_jenis#kode_barang#nama_barang#harga#custom1#custom2#satuan" attr-target="list_nama0">
                                                <i class="fa fa-chevron-down"></i>
                                            </button>
                                        </span>
                                    </div>
                                </td>
                                <td>
                                    <input id="satuan0" readonly="readonly" name="satuan[]" class="form-control field-container width-80" value="">
                                </td>
                                <td>
                                    <input id="qty0" name="qty[]" class="form-control number-container width-100" value="0">
                                </td>
                                <td>
                                    <input readonly="readonly" id="harga0" name="harga[]" class="form-control number-container width-160" value="0">
                                </td>
                                <td>
                                    <input readonly="readonly" id="total0" name="total[]" class="form-control number-container width-160" value="0">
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
                <div class="col-sm-2 col-md-4 col-lg-2 col-xs-2">
                    <div class="form-group">
                        <label>Project Manager,,</label>
                        <div class="input-group custom-search-form">
                            <input <?php echo $disabled; ?> class="form-control" id="kode_npk1" name="kode_npk1" placeholder="NPK" value="<?php if(isset($npk_fc)){ echo $npk_fc; } ?>">
                            <span class="input-group-btn">
                                <button <?php echo $disabled; ?> id="btn-npk1" class="btn btn-default btn-modal" type="button" url="<?php echo site_url('payroll/get_biodata_short'); ?>" label="LIST NPK" attr-required="#kode_pt" attr-coloumn="input-site-id" attr-table="no_npk#nama#nama_jabatan" attr-target="npk_list1" attr-param="util_auth=1">
                                    <i class="fa fa-chevron-down"></i>
                                </button>
                            </span>
                        </div>
                        <div class="form-group">
                            <label>&nbsp;</label>
                            <input class="form-control" id="nama_npk1" name="nama_npk1" value="<?php if(isset($nama_fc)){ echo $nama_fc; }?>" placeholder="Nama" readonly="readonly">
                        </div>
                    </div>
                </div>
               <div class="col-sm-2 col-md-4 col-lg-2 col-xs-2">
                    <div class="form-group">
                        <label>KTU,</label>
                        <div class="input-group custom-search-form">
                            <input <?php echo $disabled; ?> class="form-control" id="kode_npk2" name="kode_npk2" placeholder="NPK" value="<?php if(isset($npk_ktu)){ echo $npk_ktu; }?>">
                            <span class="input-group-btn">
                                <button <?php echo $disabled; ?> id="btn-npk3" class="btn btn-default btn-modal" type="button" url="<?php echo site_url('payroll/get_biodata_short'); ?>" label="LIST NPK" attr-required="#kode_pt" attr-coloumn="input-site-id" attr-table="no_npk#nama#nama_jabatan" attr-target="npk_list2" attr-param="util_auth=1">
                                    <i class="fa fa-chevron-down"></i>
                                </button>
                            </span>
                        </div>
                        <div class="form-group">
                            <label>&nbsp;</label>
                            <input class="form-control" id="nama_npk2" name="nama_npk2" value="<?php if(isset($nama_ktu)){ echo $nama_ktu; }?>" placeholder="Nama" readonly="readonly">
                        </div>
                    </div>
                </div>
                <div class="col-sm-2 col-md-4 col-lg-2 col-xs-2">
                    <div class="form-group">
                        <label>Ka.Gudang,</label>
                        <div class="input-group custom-search-form">
                            <input <?php echo $disabled; ?> class="form-control" id="kode_npk3" name="kode_npk3" placeholder="NPK" value="<?php if(isset($npk_gudang)){ echo $npk_gudang; }?>">
                            <span class="input-group-btn">
                                <button <?php echo $disabled; ?> id="btn-npk3" class="btn btn-default btn-modal" type="button" url="<?php echo site_url('payroll/get_biodata_short'); ?>" label="LIST NPK" attr-required="#kode_pt" attr-coloumn="input-site-id" attr-table="no_npk#nama#nama_jabatan" attr-target="npk_list3" attr-param="util_auth=1">
                                    <i class="fa fa-chevron-down"></i>
                                </button>
                            </span>
                        </div>
                        <div class="form-group">
                            <label>&nbsp;</label>
                            <input class="form-control" id="nama_npk3" name="nama_npk3" value="<?php if(isset($nama_gudang)){ echo $nama_gudang; }?>" placeholder="Nama" readonly="readonly">
                        </div>
                    </div>
                </div>
            
            </div>
            
            <div class="row">&nbsp;</div>
            <div class="row">&nbsp;</div>
            <div class="row button-container">
                <div class="col-sm-6 col-md-5 col-lg-6 col-xs-6">
                    <button <?php echo $disabled; ?> id="btn-add-row" type="button" class="btn btn-primary btn-sm" data-toggle="tooltip" data-placement="top" title="Tambah Baris">
                        <p class="fa fa-plus" style="margin:0 0 0px;"></p>
                    </button>

                    <button id='btn-print1' type="button" class="btn btn-primary btn-sm" attr-url="<?php echo site_url("inventory/cetak_pemutihan"); ?>" attr-coloumn="kode_pt#kode_ba#tipe1" modul="report#1" style="margin-left:20px;" data-toggle="tooltip" data-placement="top" title="Cetak ke layar data pemutihan barang (RTP/TPM-01)">
                        <p class="fa fa-file-text" style="margin:0 0 0px;"></p>
                    </button>
                    <button id='btn-print2' type="button" class="btn btn-primary btn-sm" attr-url="<?php echo site_url("inventory/cetak_pemutihan"); ?>" attr-coloumn="kode_pt#kode_ba##tipe2" modul="report#2" data-toggle="tooltip" data-placement="top" title="Cetak ke layar data pemutihan barang yang belum disimpan (RTP/TPM-02)">
                        <p class="fa fa-file-text" style="margin:0 0 0px;"></p>
                    </button>
                    <button id="btn-new" type="button" class="btn btn-primary btn-sm" url="<?php echo site_url('inventory/trans_pemutihan'); ?>" data-toggle="tooltip" data-placement="top" title="Transaksi baru">
                        <p class="fa fa-pencil" style="margin:0 0 0px;"></p>
                    </button>
                    <button <?php echo $disabled; ?> id="btn-delete" type="button" class="btn btn-danger btn-sm" data-toggle="tooltip" data-placement="top" title="Hapus transaksi"   attr-data="#kode_pt,#kode_ba" url="<?php echo site_url('inventory/trans_pemutihan'); ?>">
                        <p class="fa fa-trash-o" style="margin:0 0 0px;"></p>
                    </button>
                    <button <?php echo $disabled; ?> id="btn-save" toogle="disable" type="button" class="btn btn-primary btn-sm" data-toggle="tooltip" data-placement="top" title="Simpan Semua" attr-coloumn="kode_pt">
                        <p class="fa fa-save" style="margin:0 0 0px;"></p>
                    </button>
                </div>
                <div class="col-sm-6 col-md-7 col-lg-6 col-xs-6">
                    <button <?php echo $disabled; ?> id="btn-hapus" role="long" type="button" class="btn btn-danger btn-sm" style="background-color:#dd4b39;" attr-coloumn="kode_pt" attr-data="#kode_pt,#kode_ba">Hapus Detail </button>
                    <button id="btn-batal" role="long" type="button" class="btn btn-warning btn-sm" style="background-color:#C26304;" attr-coloumn="kode_pt" attr-data="#kode_pt,#kode_ba">Batal Simpan</button>
                </div>
            </div>
        </form>         
    </div>
</div>

<!-- Modal -->
<div class="modal fade" id="global-modal" tabindex="-1" role="dialog" aria-labelledby="global-modal-label" aria-hidden="true">
    <div class="modal-dialog" style="width:680px;">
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
                    <table  class="table table-hover" id="global-sel-id">
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- /.modal -->