<?php 
    $disabled="";
    if (isset($h_flag) && $h_flag == '2'){
        $disabled = "disabled";
    }
?>
<!-- untuk commit -->
<!-- Page-Level Demo Scripts - Notifications - Use for reference -->
<!-- <script src="<?php echo base_url();?>js/main/main.js"></script> -->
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
            if (typeof row[3] !== "undefined") {
                $('#kode_pt').val($.trim(row[0]));
                get_site_name('<?php echo site_url("accounting/get_accounting_pt_name"); ?>',$.trim(row[0]),$.trim(row[1]));
                no_lokasi = $.trim(row[2]);
                $('#global-modal').modal('hide');
                reset_text_field(2);
            }
        }else if (modal == 'so_list') {
            if (typeof row[0] !== "undefined") {
                $('#kode_so').val($.trim(row[0]));
                $('#global-modal').modal('hide');
            }
        }else if (modal.indexOf('alamat_list') >= 0) {
            if (typeof row[0] !== "undefined") {
                var index = modal.replace('alamat_list','');
                $('#alamat'+index).val($.trim(row[1]));
                $('#global-modal').modal('hide');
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
        var sat = $('#table-body tr:first').find('td:nth-child(3)').find('input:text').val();
        var no = $('#kode_do').val();
        if (len > 1 || (sat != "" && sat != '-')) {
            jAlert("HAPUS DETAIL TERLEBIH DAHULU","Warning");
            return false;
        }else if(no != ""){
            jAlert("NOMER SUDAH DI PROSES","Warning");
            return false;
        }else{
            reset_text_field(1);
        }
    })

    $(document).on('keyup',"#uang_muka" ,function() {
        calculate_total();
    })


    $("#btn-so").click(function() {
        showAllrow("global-sel-id");
        var site_id = $('#kode_pt').val();

        if (typeof site_id === "undefined" || site_id.length == 0) {
            jAlert('KODE PT KOSONG!','Warning');
            return false;
        }

        var len = $('#table-body').length;
        var sat = $('#table-body tr:first').find('td:nth-child(3)').find('input:text').val();
        if (len > 1 || (sat != "" && sat != '-')) {
            jAlert("HAPUS DETAIL TERLEBIH DAHULU","Warning");
            return false;
        }else{
            $.ajax({ // ajax call starts
                url: '<?php echo site_url("sales/get_list_so"); ?>/'+site_id, // JQuery loads serverside.php
                dataType: 'json', // Choosing a JSON datatype
                data: null,
                success: function(data) // Variable data contains the data we get from serverside
                { 
                    var dor     =   new Array;
                    var n = data.soListData.length;
                    if (n != 0) {
                        $('#global-modal-label').text('LIST SO');
                        $('#global-sel-id').html('');
                        $('#global-sel-id').append('<tbody>');
                        var html = "";
                        $.each(data.soListData, function(i,row){
                            $('#global-sel-id').append('<tr><td>'+$.trim(row.no_so)+'</td></tr>');
                        });
                        $('#global-sel-id').append(html);
                        $('#global-sel-id').append('</tbody>');
                        $('#global-sel-id').attr('modal','so_list');
                        $('#global-modal').modal('show');
                    }else{
                        jAlert('NO SO KOSONG!','Warning');
                    }
                }
            });
        } 
    });

    $('button[id^="btn-alamat"]').click(function() {
        showAllrow("global-sel-id");
        var site_id = $('#kode_pt').val();
        var suplier_id = $('#kode_suplier').val();
        var btn = $(this).attr('id');
        var index = btn.replace('btn-alamat','');

        if (typeof site_id === "undefined" || site_id.length == 0) {
            jAlert('KODE PT KOSONG!','Warning');
            return false;
        }

        if (typeof suplier_id === "undefined" || suplier_id.length == 0) {
            jAlert('KODE SUPLIER KOSONG!','Warning');
            return false;
        }

        $.ajax({ // ajax call starts
            url: '<?php echo site_url("sales/get_heading_do"); ?>/'+'-/'+'-/'+index, // JQuery loads serverside.php
            dataType: 'json', // Choosing a JSON datatype
            data: null,
            success: function(data) // Variable data contains the data we get from serverside
            { 
                var dor     =   new Array;
                var n = data.doHeading.length;
                if (n != 0) {
                    $('#global-modal-label').text('Alamat ke'+index);
                    $('#global-sel-id').html('');
                    $('#global-sel-id').append('<tbody>');
                    var html = "";
                    $.each(data.doHeading, function(i,row){
                        if (index == '1') {
                            dor['alamat'] = row.alamat_1;
                        }else if(index == '2'){  
                            dor['alamat'] = row.alamat_2;
                        }else if(index == '3'){
                            dor['alamat'] = row.alamat_3;
                        }
                        dor["kode_pt"]   = $.trim(row.kode_pt);
                        $('#global-sel-id').append('<tr><td style="display:none;">'+$.trim(index)+'</td><td>'+$.trim(dor['alamat'])+'</td></tr>');
                    });
                    $('#global-sel-id').append(html);
                    $('#global-sel-id').append('</tbody>');
                    $('#global-sel-id').attr('modal','alamat_list'+index);
                    $('#global-modal').modal('show');
                }else{
                    jAlert('ALAMAT KOSONG!','Warning');
                }
            }
        }); 
    });
    
    $("#btn-proses").click(function() {
        var site_id = $('#kode_pt').val();
        var no_so = $('#kode_so').val();

        var no_akhir = 0;
        if (typeof site_id === "undefined" || site_id.length == 0) {
            jAlert('KODE PT KOSONG!','Warning');
            return false;
        }

        if (typeof no_so === "undefined" || no_so.length == 0) {
            jAlert('SO KOSONG!','Warning');
            return false;
        }

        var len = $('#table-body').length;
        var sat = $('#table-body tr:first').find('td:nth-child(3)').find('input:text').val();
        if (len > 1 || (sat != "" && sat != '-')) {
            jAlert("HAPUS DETAIL TERLEBIH DAHULU","Warning");
            return false;
        }else{
            $.ajax({ // ajax call starts
                url: '<?php echo site_url("sales/get_last_do"); ?>/'+site_id, // JQuery loads serverside.php
                dataType: 'json', // Choosing a JSON datatype
                data: null,
                success: function(data) // Variable data contains the data we get from serverside
                { 
                    var dor     =   new Array;
                    var n = data.doData.length;
                    var zero = new Padder(3);
                    if (n != 0) {
                        $.each(data.doData, function(i,row){
                            no_akhir = parseInt(row.no_akhir)+1;
                        });
                    }else{
                        no_akhir = 1;
                    }

                    var zero2 = new Padder(2);
                    var user_id = zero2.pad($('#user').val());

                    var lokasi = $('input[id^="optionLokasi"]:checked').val();
                    var full_kode = 'DO.'+zero.pad(no_akhir)+'.'+lokasi+'/'+site_id+'/'+$('#month').val()+'-'+$('#year').val()+'.'+no_lokasi+'-'+user_id;
                    $('#kode_do').val(full_kode);

                    //prequitis proses nomer
                    $('#btn-site').attr('disabled','disabled');
                    $('#btn-proses').attr('disabled','disabled');
                    $('#btn-so').attr('disabled','disabled');

                    //call so heading
                    no_so = no_so.replace(/\//g,'_');
                    $.ajax({ // ajax call starts
                        url: '<?php echo site_url("sales/get_heading_so_by_do"); ?>/'+no_so, // JQuery loads serverside.php
                        dataType: 'json', // Choosing a JSON datatype
                        data: null,
                        success: function(data) // Variable data contains the data we get from serverside
                        { 
                            var dor     =   new Array;
                            var n = data.soHeading.length;
                            if (n != 0) {
                                $.each(data.soHeading, function(i,row){
                                    if (row.USER == '1') {
                                        $('#kode_suplier').val(row.buyer_1);
                                        $('#nama_suplier').val(row.nama_suplier_1); 
                                        $('#nama_up').val(row.up1);
                                        harga = row.total_b1_harga;
                                        $('#total_heading').autoNumeric('set', harga);
                                        var terbilang = '# '+$.trim(row.terbilang1)+' # ('+row.mata_uang+')';
                                        $('#input-terbilang-id').val(terbilang);
                                   }else if (row.USER == '2'){
                                        $('#kode_suplier').val(row.buyer_2);
                                        $('#nama_suplier').val(row.nama_suplier_2);
                                        $('#nama_up').val(row.up2);
                                        harga = row.total_b2_harga;
                                        $('#total_heading').autoNumeric('set', harga);
                                        var terbilang = '# '+$.trim(row.terbilang2)+' # ('+row.mata_uang+')';
                                        $('#input-terbilang-id').val(terbilang); 
                                   }else{
                                        $('#kode_suplier').val(row.buyer_3);
                                        $('#nama_suplier').val(row.nama_suplier_3);
                                        $('#parseFloat').val(row.up3); 
                                        harga = row.total_b3_harga;
                                        $('#total_heading').autoNumeric('set', harga);
                                        var terbilang = '# '+$.trim(row.terbilang3)+' # ('+row.mata_uang+')';
                                        $('#input-terbilang-id').val(terbilang);
                                   }
                                    $('#uang').val(row.mata_uang);
                                });
                                load_data();
                            }
                        }
                    }); 
                }
            });
        } 
    });
//end//
});

var check = new Array();
var no_lokasi = 0;
function load_masking(){
    $('input[id^="chk-box"]').removeAttr("disabled");
    $('input[id^="harga"],input[id^="qty"],input[id^="input-disc-id"],input[id^="total"],#total_heading,#uang_muka,#sisa_pembayaran').autoNumeric('init', {aSep: '.', aDec: ','});  
}

function reset_text_field(level){
    if (level == '1') {
        $('#kode_pt').val('');
        $('#nama_pt').val('');
    }

    if (level == '2') {
        $('#kode_so').val('');
        
    }
    $('#kode_do').val('');
    $('#kode_suplier').val('');
    $('#nama_suplier').val('');
    $('#uang').val('Rupiah');
    $('#alamat1').val('');
    $('#alamat2').val('');
    $('#alamat3').val('');
    $('#nama_up').val('');
    $('#total_heading').autoNumeric('set', '0');
    reset_data();
}

function load_data(){
    var site_id = $('#kode_pt').val();
    var no_so = $('#kode_so').val();
    no_so = no_so.replace(/\//g,'_');

    var no_do = $('#kode_do').val();
    no_do = no_do.replace(/\//g,'_');
    if (site_id.length > 0 && no_so.length > 0 ) {
        $.ajax({ // ajax call starts
            url: '<?php echo site_url("sales/get_detail_so_by_do"); ?>/'+no_so, // JQuery loads serverside.php
            dataType: 'json', // Choosing a JSON datatype
            data: null,
            success: function(data) // Variable data contains the data we get from serverside
            { 
                var dor = new Array;
                var n = data.soDetail.length;
                if (n != 0) {
                    $('#table-body').html('');
                    $.each(data.soDetail, function(i,row){
                        $('#table-body').html("");
                        var data = [row.nama_produk,row.jenis_barang,row.satuan,row.jumlah,row.satuan_harga,row.total_harga,'1'];
                        append_table(i,data);  
                    });
                    $('#jml').html('Jumlah Baris :'+n);
                    load_masking();
                    $('#table-body :input').not('input[type=checkbox]').attr('disabled','disabled');
                }else{
                    jAlert("DATA KOSONG!","Warning");
                    reset_data();
                }
            }
        });
    }
}

function remove_row(){
    $('input[id^="chk-box"]:checked').closest('tr').remove();
    if ($('input[id^="chk-box"]').closest('table tr').length == 0) {
        //reset_data();
    };

    var len = $('#table-body tr').length;
    var jum = parseInt(len);
    $('#jml').html('Jumlah Baris :'+jum);
}

function reset_data(){
    $('#table-body').html("");
    var data = ['','','-','0','0','0','1'];
    append_table(0,data);

    $('#jml').html('Jumlah Baris :'+1);
    load_masking();
}

function complete_transaction(){
    $('.form-submit :input').not('#btn-batal,#btn-new,button[id^="btn-print"]').attr('disabled','disabled');
    $('#blok-key').show();
    
}

function reset_transaction(){
    $('.form-submit :input').not('#btn-proses,input[id^="optionBarang-"],input[id^="satuan"]').removeAttr('disabled');
    $('#blok-key').hide();
}

function replicate_hidden(button){
    var value = $(button).closest('tr').find('.primary-key').val();
    $(button).closest('tr').find('.hidden-key').val(value);
}

function append_table(i,data){
    var chk_id = 'chk-box'+i;
    var optionBarang = 'optionBarang'+i;
    var nama_produk = 'nama_produk'+i;
    var satuan = 'satuan'+i;
    var qty = 'qty'+i;
    var harga = 'harga'+i;
    var total = 'total'+i;
    var flag_id = 'flag'+i;

    $('#table-body').append('<tr index="'+i+'">'
            +'<td>'
                +'<input id="'+chk_id+'" type="checkbox"/>'
                +'<div id="'+flag_id+'" value="'+data[6]+'" class="flag"></div>'
            +'</td>'
            +'<td style="width:380px;">'
                +'<input readonly id="'+nama_produk+'" class="form-control" value="'+data[0]+'">'            
                +'<input type="hidden" id="'+optionBarang+'" name="optionBarang[]" class="form-control" value="'+data[1]+'">'
            +'</td>'
            +'<td><input readonly id="'+satuan+'" name="satuan[]" class="form-control" maxlength="10" value="'+data[2]+'"></td>'
            +'<td><input readonly id="'+qty+'" name="qty[]" class="form-control" value="'+data[3]+'"></td>'
            +'<td><input readonly id="'+harga+'" name="harga[]" class="form-control number-field" value="'+data[4]+'" type="text" /></td>'
            +'<td><input readonly id="'+total+'" name="total[]" class="form-control number-field" value="'+data[5]+'" type="text"/></td>'
        +'</tr>');
}

function calculate_total() {
    var sisa_bayar = 0;
    var nominal = '';
    var dp = $('#uang_muka').autoNumeric('get');
    var total = $('#total_heading').autoNumeric('get');

    sisa_bayar = total-dp;
    $('#sisa_pembayaran').autoNumeric('set', sisa_bayar);
    nominal = to_text(total);
    $('#input-terbilang-id').val('# '+nominal+' # '+'(Rupiah)');
}

</script>

<h1 class="page-header">Delivery Order</h1>
<h5><a href="<?php echo site_url('sales');?>">Sales</a> / Delivery Order</h5>
<form role="form" action="<?php echo site_url('sales/proses_detail_do'); ?>"  method="POST" class="form-submit" name="" sync="sync">
<div class="panel panel-default">
    <div class="panel-heading  header-container">
        <div class="row">
            <div class="col-sm-12 col-md-12 col-lg-12 col-xs-12">
                <div class="form-inline">
                    <center>
                        <label style="font-size:24px;" class="header-label">Delivery Order</label>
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
        <!--##-->
        <div id="top-modul">
            <input id="modul" value="trans" style="display:none;"/>
            <input id="h_flag" value="<?php if(isset($h_flag)){ echo $h_flag; }else{ echo '1'; }?>" style="display:none;"/>
            <input id="method" name="method" value="insert:all" style="display:none;"/>
            <input id="u_delete" style="display:none;" value="<?php echo site_url("sales/trans_delivery_order"); ?>">
            <input id="user" style="display:none;" value="<?php echo $this->session->userdata['logged_in']['iduser']; ?>">
            <input id="month" style="display:none;" value="<?php echo date("m"); ?>">
            <input id="year" style="display:none;" value="<?php echo  date("Y"); ?>">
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
                                    <label>Domisili : </label>
                                    <div class="form-group">
                                    <?php 
                                    $lokasi_1 = '';
                                    $lokasi_2 = 'checked';
                                    if (isset($lokasi)){
                                        if ($lokasi == 1) {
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
                                    &nbsp;
                                    <label class="radio-warning">Status DO : </label>
                                    <div class="form-group radio-warning" style="margin-top:-3px;">
                                    <?php 
                                    $do_1 = 'checked';
                                    $do_2 = '';
                                    if (isset($status_po)){
                                        if ($status_do == 2) {
                                            $do_1 = '';
                                            $do_2 = 'checked';
                                        }
                                    }
                                    ?>
                                        <label class="radio-inline">
                                            <input <?php echo $disabled; ?> type="radio" name="optionPO" id="optionPO1" value="1" <?php echo $do_1; ?>>Open
                                        </label>
                                        <label class="radio-inline">
                                            <input <?php echo $disabled; ?> type="radio" name="optionPO" id="optionPO2" value="2" <?php echo $do_2; ?>>Closed
                                        </label>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="separator">&nbsp;</div>
                    <div class="row">
                        <div class="col-sm-2 col-md-3 col-lg-2 col-xs-2">
                            <label>PT / SITE</label>
                            <div class="input-group custom-search-form">
                                <input <?php echo $disabled; ?> class="form-control" readonly="readonly" id="kode_pt" name="kode_pt" value="<?php if(isset($kode_pt)){ echo $kode_pt; } ?>">
                                <span class="input-group-btn">
                                    <button <?php echo $disabled; ?> id="btn-pt" class="btn btn-default btn-modal" type="button" url="<?php echo site_url('accounting/list_site'); ?>" label="PT/SITE" attr-option="1" attr-table="kode_pt#no_lokasi#area#nama_pt#option_level" attr-hidden="no_lokasi#option_level" attr-target="site_list">
                                        <i class="fa fa-chevron-down"></i>
                                    </button>
                                </span>
                            </div>
                        </div>
                        <div class="col-sm-10 col-md-9 col-lg-10 col-xs-10">
                            <label>&nbsp;</label>
                            <div class="form-group">
                                <input class="form-control n_need" readonly="readonly" id="nama_pt" value="<?php if(isset($site['nama_pt'])){ echo $site_fullname." - ".$site['nama_pt']; } ?>">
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
                                <input id="tgl_transaksi" name="tgl_transaksi" class="form-control datetime" value="<?php if(isset($tgl_do)){ echo $tgl_do; }else{ echo date('d/m/Y'); }?>" <?php echo $disabled; ?>/>
                            </div>
                        </div>
                    </div>
                    <div class="separator">&nbsp;</div>
                    <div class="row">
                        <div class="col-sm-9 col-md-7 col-lg-9 col-xs-9">
                            <label>Nomor SO.</label>
                            <div class="input-group custom-search-form">
                                <input id="kode_so" name="kode_so" class="form-control" readonly="readonly" value="<?php if(isset($no_so)){ echo $no_so; } ?>">
                                <span class="input-group-btn">
                                    <button id="btn-so" class="btn btn-default proses" type="button" <?php if(isset($no_do)){ echo 'disabled="disabled"'; } ?>>
                                        <i class="fa fa-chevron-down"></i>
                                    </button>
                                </span>
                            </div>
                        </div>
                    </div>
                    <div class="separator">&nbsp;</div>
                    <div class="row">
                        <div class="col-sm-9 col-md-7 col-lg-9 col-xs-9">
                            <label>Nomor DO.</label>
                            <input id="kode_do" name="kode_do" class="form-control" readonly="readonly" value="<?php if(isset($no_do)){ echo $no_do; } ?>">
                        </div>
                        <div class="col-sm-2 col-md-2 col-lg-2 col-xs-2">
                            <label style="visibility:hidden;">empty&nbsp;</label>
                            <button id="btn-proses" type="button" class="btn btn-success btn-sm proses" <?php if(isset($no_do)){ echo 'disabled="disabled"'; } ?>>Proses No DO. </button>
                        </div>
                    </div>
                    <div class="separator">&nbsp;</div>
                    <div class="row">
                        <div class="col-sm-12 col-md-12 col-lg-12 col-xs-12">
                            <label>Term of Payment :</label>
                            <textarea name="payment" class="form-control n_need" rows="4" style="resize: none;height:120px;" <?php echo $disabled; ?>><?php if(isset($top)){ echo $top; } ?> </textarea>
                        </div>
                    </div>
                </div>
                <!--RIGHT COL-->
                <div class="col-sm-6 col-md-6 col-lg-6 col-xs-6">
                    <div class="pembungkus">
                        <div class="row">
                            <div class="col-sm-4 col-md-5 col-lg-4 col-xs-4">
                                <label>Supplier</label>
                                <div class="form-group">
                                    <input id="kode_suplier" name="kode_suplier" readonly="readonly" class="form-control" value="<?php if(isset($kode_buyer)){ echo $kode_buyer; } ?>" <?php echo $disabled; ?>>
                                </div>
                            </div>
                            <div class="col-sm-8 col-md-7 col-lg-8 col-xs-8">
                                <label>&nbsp;</label>
                                <div class="form-group">
                                    <input id="nama_suplier" name="nama_suplier" class="n_need form-control" readonly="readonly" value="<?php if(isset($nama_suplier)){ echo $nama_suplier; } ?>">
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-sm-6 col-md-6 col-lg-4 col-xs-4">
                                <label>Tanggal Pengiriman</label>
                            </div>
                            <div class="col-sm-6 col-md-6 col-lg-4 col-xs-4">
                                <label>Mata Uang</label>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-sm-4 col-md-5 col-lg-4 col-xs-4">
                                <div class="form-group">
                                    <input id="tgl_pengiriman" name="tgl_pengiriman" class="form-control datetime" value="<?php if(isset($delivery_date)){ echo $delivery_date; }else{ echo date('d/m/Y'); }?>" <?php echo $disabled; ?>/>
                                </div>
                            </div>
                            <div class="col-sm-5 col-md-5 col-lg-3 col-xs-3">
                                <div class="form-group">
                                    <input id="uang" name="uang" class="form-control n_need" readonly="readonly" value="<?php if(isset($mata_uang)){ echo $mata_uang; }else{ echo 'Rupiah'; }?> ">
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-sm-8 col-md-8 col-lg-8 col-xs-8">
                                <label>UP</label>
                                <div class="form-group">
                                    <input id="nama_up" name="nama_up" class="form-control" value="<?php if(isset($up)){ echo $up; }?>" <?php echo $disabled; ?>>
                                </div>
                            </div>
                        </div>
                        <div class="row" style="padding-bottom:5px;">
                            <div class="col-sm-12 col-md-12 col-lg-12 col-xs-12">
                                <label>Pengiriman Ke :</label>
                                <div class="input-group custom-search-form">
                                    <input class="form-control n_need" id="alamat1" attr="1" name="alamat1" value="<?php if(isset($alamat_1)){ echo $alamat_1; }?>" <?php echo $disabled; ?>>
                                    <span class="input-group-btn">
                                        <button id="btn-alamat1" attr="1" class="btn btn-default" type="button" <?php echo $disabled; ?>>
                                            <i class="fa fa-chevron-down"></i>
                                        </button>
                                    </span>
                                </div>
                            </div>
                        </div>
                        <div class="row" style="padding-bottom:5px;">
                            <div class="col-sm-12 col-md-12 col-lg-12 col-xs-12">
                                <div class="input-group custom-search-form">
                                    <input class="form-control n_need" id="alamat2" attr="2" name="alamat2" value="<?php if(isset($alamat_2)){ echo $alamat_2; }?>" <?php echo $disabled; ?>>
                                    <span class="input-group-btn">
                                        <button id="btn-alamat2" attr="2" class="btn btn-default" type="button" <?php echo $disabled; ?>>
                                            <i class="fa fa-chevron-down"></i>
                                        </button>
                                    </span>
                                </div>
                            </div>
                        </div>
                        <div class="row" style="padding-bottom:5px;">
                            <div class="col-sm-12 col-md-12 col-lg-12 col-xs-12">
                                <div class="input-group custom-search-form">
                                    <input class="form-control n_need" id="alamat3" attr="3" name="alamat3" value="<?php if(isset($alamat_3)){ echo $alamat_3; }?>" <?php echo $disabled; ?>>
                                    <span class="input-group-btn">
                                        <button id="btn-alamat3" attr="3" class="btn btn-default" type="button" <?php echo $disabled; ?>>
                                            <i class="fa fa-chevron-down"></i>
                                        </button>
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <!--BOTTOM COL-->
                <div class="col-sm-12 col-md-12 col-lg-12 col-xs-12">
                    <div class="separator">&nbsp;</div>
                    <div class="row">
                        <div class="col-sm-6 col-md-6 col-lg-3 col-xs-6" style="display:none">
                            <label>Uang Muka</label>
                            <div class="form-group">
                                <input id="uang_muka" name="uang_muka" class="n_need form-control" style="text-align:right; height:50px;" value="<?php if(isset($uang_muka)){ echo $uang_muka; }else{ echo '0'; }?>" <?php echo $disabled; ?>>
                            </div>
                        </div>
                        <div class="col-sm-6 col-md-6 col-lg-3 col-xs-6">
                            <label>Total</label>
                            <div class="form-group">
                                <input id="total_heading" name="total_heading" readonly="readonly" class="n_need form-control" style="text-align:right; height:50px;" value="<?php if(isset($total_harga)){ echo $total_harga; }else{ echo '0'; }?>">
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-sm-6 col-md-6 col-lg-6 col-xs-6" style="display:none">
                            <label>Sisa Pembayaran</label>
                            <div class="form-group">
                                <input id="sisa_pembayaran" name="sisa_pembayaran" readonly="readonly" class="n_need form-control" style="text-align:right; height:50px;" value="<?php if(isset($sisa_pembayaran)){ echo $sisa_pembayaran; }else{ echo '0'; }?>">
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-sm-12 col-md-12 col-lg-12 col-xs-12">
                            <label>Terbilang :</label>
                            <div class="form-group">
                                 <input id="input-terbilang-id" name="input-terbilang-id" attr="2" readonly="readonly" class="n_need form-control" style="height:50px;" value="<?php if(isset($terbilang)){ echo '# '.$terbilang.' # ('.$mata_uang.')'; }?>">
                            </div>
                        </div>
                    </div>
                </div>
                <div class="separator">&nbsp;</div>
            </div>
            <div class="col-sm-12 col-md-12 col-lg-12 col-xs-12 resize" style="margin-top:20px;margin-left:10px">
                <div class="row" id="table-row">
                    <table id="table-fixed" class="table table-bordered table-hover"  style="margin-bottom:-5px;width:1258px">
                        <thead>
                            <tr>
                                <th style="width:10px;"></th>
                                <th>Jenis Barang</th>
                                <th>Satuan</th>
                                <th style="text-align: right">Qty</th>
                                <th style="text-align: right">Harga</th>
                                <th style="text-align: right">Total</th>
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
                                <td style="width:380px;">
                                    <input readonly <?php echo $disabled; ?> id="nama_produk<?php echo $key; ?>" class="form-control" value="<?php if(isset($value->nama_produk)){ echo $value->nama_produk; }?>">
                                    <input type="hidden" id="optionBarang<?php echo $key; ?>" name="optionBarang[]" class="form-control" value="<?php if(isset($value->jenis_barang)){ echo $value->jenis_barang; }?>">
                                </td>
                                <td><input readonly <?php echo $disabled; ?> id="satuan<?php echo $key; ?>" name="satuan[]" class="form-control" maxlength="10" value="<?php if(isset($value->satuan)){ echo $value->satuan; }?>"></td>
                                <td><input readonly <?php echo $disabled; ?> id="qty<?php echo $key; ?>" name="qty[]" class="form-control number-field" value="<?php if(isset($value->jumlah)){ echo $value->jumlah; }else{ echo '0'; } ?>"></td>
                                <td><input readonly <?php echo $disabled; ?> id="harga<?php echo $key; ?>" name="harga[]" class="form-control number-field" type="text" value="<?php if(isset($value->harga_satuan)){ echo $value->harga_satuan; }else{ echo '0'; } ?>"/></td>
                                <td><input readonly <?php echo $disabled; ?> id="total<?php echo $key; ?>" name="total[]" class="form-control number-field" type="text" value="<?php if(isset($value->total_harga)){ echo $value->total_harga; }else{ echo '0'; } ?>"/></td>
                            </tr>   
                            <?php } ?>
                            <?php }else{ ?>
                            <tr index="0">
                                <td>
                                    <input id="chk-box0" type="checkbox"/>
                                    <div id="flag0" value="1" class="flag"></div>
                                </td>
                                <td style="width:380px;">
                                    <input readonly type="text" id="nama_produk0" class="form-control" value='-'>
                                    <input type="hidden" id="optionBarang0" name="optionBarang[]" class="form-control" value='1'>
                                </td>
                                <td><input readonly id="satuan0" name="satuan[]" class="form-control" maxlength="10" value='-'></td>
                                <td><input readonly id="qty0" name="qty[]" class="form-control number-field" value="0"></td>
                                <td><input readonly id="harga0" name="harga[]" class="form-control number-field" value="0" type="text"/></td>
                                <td><input readonly id="total0" name="total[]" class="form-control number-field" value="0" type="text"/></td>
                            </tr>
                            <?php } ?>
                        </tbody>
                    </table>
                </div>
            </div>
            <div class="row resize">
                <div class="col-sm-12 col-md-12 col-lg-12 col-xs-12">
                    <p id="jml">Jumlah Baris : <?php if (isset($countDetail) && $countDetail > 0) { echo $countDetail; } else { echo '1'; } ?></p>
                </div>
            </div>
            <div class="row lower-container">
                <div class="col-sm-2 col-md-4 col-lg-2 col-xs-2">
                    <div class="form-group">
                        <label>Disetujui,</label>
                        <div class="input-group custom-search-form">
                            <input <?php echo $disabled; ?> class="form-control" id="kode_npk1" name="kode_npk1" placeholder="NPK" value="<?php if(isset($id_setuju)){ echo $id_setuju; } ?>">
                            <span class="input-group-btn">
                                <button <?php echo $disabled; ?> id="btn-npk1" class="btn btn-default btn-modal" type="button" url="<?php echo site_url('payroll/get_biodata_short'); ?>" label="LIST NPK" attr-required="#kode_pt" attr-coloumn="kode_pt" attr-table="no_npk#nama#nama_jabatan" attr-target="npk_list1" attr-param="util_auth=1">
                                    <i class="fa fa-chevron-down"></i>
                                </button>
                            </span>
                        </div>
                        <div class="form-group">
                            <label>&nbsp;</label>
                            <input class="form-control" id="nama_npk1" name="nama_npk1" value="<?php if(isset($nama2)){ echo $nama2; }?>" placeholder="Nama" readonly="readonly">
                        </div>
                    </div>
                </div>
                <div class="col-sm-2 col-md-4 col-lg-2 col-xs-2">
                    <div class="form-group">
                        <label>Diperiksa,</label>
                        <div class="input-group custom-search-form">
                            <input <?php echo $disabled; ?> class="form-control" id="kode_npk2" name="kode_npk2" placeholder="NPK" value="<?php if(isset($id_periksa)){ echo $id_periksa; } ?>">
                            <span class="input-group-btn">
                                <button <?php echo $disabled; ?> id="btn-npk1" class="btn btn-default btn-modal" type="button" url="<?php echo site_url('payroll/get_biodata_short'); ?>" label="LIST NPK" attr-required="#kode_pt" attr-coloumn="kode_pt" attr-table="no_npk#nama#nama_jabatan" attr-target="npk_list2" attr-param="util_auth=1">
                                    <i class="fa fa-chevron-down"></i>
                                </button>
                            </span>
                        </div>
                        <div class="form-group">
                            <label>&nbsp;</label>
                            <input class="form-control" id="nama_npk2" name="nama_npk2" value="<?php if(isset($nama1)){ echo $nama1; }?>" placeholder="Nama" readonly="readonly">
                        </div>
                    </div>
                </div>
                <div class="col-sm-2 col-md-4 col-lg-2 col-xs-2">
                    <div class="form-group">
                        <label>Dibuat oleh,,</label>
                        <div class="input-group custom-search-form">
                            <input readonly class="form-control" id="kode_npk3" name="kode_npk3" placeholder="NPK" value="<?php if(isset($id_pembuat)){ echo $id_pembuat; }else{echo $this->session->userdata['logged_in']['npk']; }?>">
                            <span class="input-group-btn">
                                <button disabled id="btn-npk2" class="btn btn-default btn-modal" type="button" url="<?php echo site_url('payroll/get_biodata_short'); ?>" label="LIST NPK" attr-required="#kode_pt" attr-coloumn="kode_pt" aattr-table="no_npk#nama#nama_jabatan" attr-target="npk_list3" attr-param="util_auth=1">
                                    <i class="fa fa-chevron-down"></i>
                                </button>
                            </span>
                        </div>
                        <div class="form-group">
                            <label>&nbsp;</label>
                            <input class="form-control" id="nama_npk3" name="nama_npk3" value="<?php if(isset($nama3)){ echo $nama3; }else{echo $this->session->userdata['logged_in']['nama'];}?>" placeholder="Nama" readonly="readonly">
                        </div>
                    </div>
                </div>

            </div>
        </div>
        <div class="row">&nbsp;</div>
            <div class="row button-container">
                <div class="col-sm-9 col-md-9 col-lg-9 col-xs-9">
                    <button id='btn-print1' type="button" class="btn btn-primary btn-sm" attr-url="<?php echo site_url("sales/cetak_do"); ?>" attr-coloumn="kode_pt#kode_do" modul="report#1" style="margin-left:20px;" data-toggle="tooltip" data-placement="top" title="Cetak ke layar">
                        <p class="fa fa-file-text" style="margin:0 0 0px;"></p>
                    </button>
                    <button id='btn-print3' type="button" class="btn btn-primary btn-sm" attr-url="<?php echo site_url("sales/cetak_do"); ?>" attr-coloumn="kode_pt#kode_do" modul="report#2" style="margin-left:20px;" data-toggle="tooltip" data-placement="top" title="Cetak ke layar">
                        Cetak Kontrak
                    </button>
                    <button id="btn-new" type="button" class="btn btn-primary btn-sm" url="<?php echo site_url('sales/trans_delivery_order'); ?>" data-toggle="tooltip" data-placement="top" title="Transaksi Baru">
                        <p class="fa fa-pencil" style="margin:0 0 0px;"></p>
                    </button>
                    <button <?php echo $disabled; ?> id="btn-delete" type="button" class="btn btn-danger btn-sm" url="<?php echo site_url('sales/trans_delivery_order'); ?>" data-toggle="tooltip" data-placement="top" title="Hapus transaksi" attr-data="#kode_pt,#kode_do,#kode_so,#tgl_transaksi">
                    <p class="fa fa-trash-o" style="margin:0 0 0px;"></p>
                    </button>
                    <button <?php echo $disabled; ?> id="btn-save" toogle="disable" type="button" class="btn btn-primary btn-sm" data-toggle="tooltip" data-placement="top" title="Simpan Semua" attr-coloumn="kode_pt#kode_do">
                        <p class="fa fa-save" style="margin:0 0 0px;"></p>
                    </button>
                </div>
                <div class="col-sm-3 col-md-3 col-lg-3 col-xs-3">
                    <button <?php echo $disabled; ?> id="btn-hapus" role="long" type="button" class="btn btn-danger btn-sm" style="background-color:#dd4b39;"  attr-coloumn="kode_pt" attr-data="#kode_pt,#kode_do,#tgl_transaksi">Hapus Detail </button>
                    <button id="btn-batal" role="long" type="button" class="btn btn-warning btn-sm" style="background-color:#C26304;" attr-coloumn="kode_pt" attr-data="#kode_pt,#kode_do,#kode_so,#tgl_transaksi">Batal Simpan</button>
                </div>
            </div>
    </div>    
</div>
</form>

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
                    <table  class="table table-hover" id="global-sel-id" modal="">
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- /.modal -->