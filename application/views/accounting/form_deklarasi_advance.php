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
    getCalculateSelisih();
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
        }else if (modal.indexOf('advance_list') >= 0) {
            if (typeof row[0] !== "undefined") {
                var index = modal.replace('advance_list','');
                $('#no_advance'+index).val($.trim(row[0]));
                $('#ket_advance'+index).val($.trim(row[1]));
                $('#npk_pemohon'+index).val($.trim(row[2]));
                $('#nama_pemohon'+index).val($.trim(row[4]));
                $('#total_advance'+index).autoNumeric('set',$.trim(row[3]));
                $('#global-modal').modal('hide');
                load_masking();
            }
        }
    });

    $("#btn-proses").click(function() {
        var kode_pt = $('#kode_pt').val();
        if (typeof kode_pt === "undefined" || kode_pt.length == 0) {
            jAlert('KODE PT KOSONG!','Warning');
            return false;
        }else{
            var url = '<?php echo site_url("accounting/get_last_dk_advance"); ?>';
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
                    var full_kode = 'DKA.'+zero.pad(no_akhir)+'.'+lokasi+'/'+kode_pt+'/'+month+'-'+year+'.'+no_lokasi+'-'+user;
                    $('#no_transaksi').val(full_kode);
                    $('#btn-proses').prop('disabled',true);
                    getTotalAdv();
                    getCalculateSelisih();
                    set_terbilang();
                }
            });    
        }
    });

    $(document).on('keyup', '#total_deklarasi' ,function() {
        getCalculateSelisih();
        set_terbilang();
    });
    
//end//
});

function load_masking(){
    $('input[id^="total_advance"],input[id^="total_deklarasi"],input[id^="selisih"]').autoNumeric('init', {aSep: '.', aDec: ','});  
}

function reset_text_field(level){
    if (level == '1') {
        $('#kode_pt').val('');
        $('#nama_pt').val('');
    }

    $('#no_transaksi').val('');
    $('#btn-proses').removeAttr('disabled');
}

function complete_transaction(){
    $('.form-submit :input').not('#btn-posting,#btn-batal,#btn-new,button[id^="btn-print"]').attr('disabled','disabled');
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

function getTotalAdv(){
    var selisih = 0;
    var total_advance = parseFloat($('#total_advance').autoNumeric('get'));
    $('#total_deklarasi').autoNumeric('set', total_advance);
}

function getCalculateSelisih(){
    var slsh = 0;
    var total_advance = parseFloat($('#total_advance').autoNumeric('get'));
    var total_deklarasi = parseFloat($('#total_deklarasi').autoNumeric('get'));
    slsh = total_advance - total_deklarasi;
    var selisih = Math.abs(slsh);
    if(slsh>=0){
        $('.lbl_jml').html('UANG YANG DIKEMBALIKAN KE PERUSAHAAN');
    } else {
        $('.lbl_jml').html('UANG YANG DIKEMBALIKAN KE KARYAWAN');
    }
    $('#selisih').autoNumeric('set', selisih);
}

function set_terbilang(){
    var selisih = parseFloat($('#selisih').autoNumeric('get'));
    if(selisih == 0) {
        var terbilang = '(Nol Rupiah)';
    } else {
        var terbilang = '( '+$.trim(to_text(Math.abs(selisih)))+' Rupiah'+' )';
    }
    $('#terbilang').val(terbilang);          
}

</script>
<h1 class="page-header">Transaksi Deklarasi Advance</h1>
<h5><a href="<?php echo site_url('accounting');?>">Accounting</a> / Transaksi Deklarasi Advance</h5>
<div class="panel panel-default">
    <div class="panel-heading header-container">
        <div class="row">
            <div class="col-sm-12 col-md-12 col-lg-12 col-xs-12">
                <div class="form-inline">
                    <center>
                        <label style="font-size:24px;" class="header-label">Transaksi Deklarasi Advance</label>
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
        <form role="form" method="POST" action="<?php echo site_url('accounting/proses_deklarasi_advance'); ?>" class="form-submit" name="" sync="sync" >
            <!--##-->
            <div id="top-modul">
                <input id="modul" value="trans" style="display:none;"/>
                <input id="h_flag" value="<?php if(isset($h_flag)){ echo $h_flag; }else{ echo '1'; }?>" style="display:none;"/>
                <input id="method" name="method" value="insert:all" style="display:none;"/>
                <input id="user" style="display:none;" value="<?php echo $this->session->userdata['logged_in']['iduser']; ?>">
                <input id="month" style="display:none;" value="<?php echo date("m"); ?>">
                <input id="year" style="display:none;" value="<?php echo  date("Y"); ?>">
            </div>
            <!--##-->  
            <div class="row-fluid">
                <div id="head-modul">
                    <!--MID COL-->
                    <div class="col-sm-12 col-md-12 col-lg-12 col-xs-12">
                        <div class="pembungkus">
                            <div class="row">
                                <div class="col-sm-12 col-md-12 col-lg-6 col-xs-12">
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
                                                <input type="radio" name="optionLokasi" id="optionLokasi1" value="1" <?php echo $lokasi_1; ?>>HO
                                            </label>
                                            <label class="radio-inline">
                                                <input type="radio" name="optionLokasi" id="optionLokasi2" value="2" <?php echo $lokasi_2; ?>>SITE
                                            </label>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="row" style="margin-top:10px">
                            <div class="col-sm-2 col-md-3 col-lg-2 col-xs-2">
                                <div class="form-group">
                                    <label>KODE PT</label>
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
                        <fieldset class="scheduler-border col-lg-6 col-md-6" style="border:1px solid;padding-bottom:10px;">
                        <legend class="scheduler-border" style="width:auto;">Pengajuan Advance</legend>
                        <div class="row">
                            <div class="col-sm-9 col-md-7 col-lg-8 col-xs-9">
                                <label>Nomor Pengajuan Advance.</label>
                                <div class="input-group custom-search-form">
                                        <input class="form-control" id="no_advance" name="no_advance" readonly="readonly" value="<?php if(isset($no_advance)){ echo $no_advance; } ?>">
                                        <span class="input-group-btn">
                                            <button <?php echo $disabled; ?> id="btn-pt" class="btn btn-default btn-modal" type="button" url="<?php echo site_url('accounting/list_no_advance'); ?>" label="PENGAJUAN ADVANCE" attr-coloumn="kode_pt" attr-table="no_transaksi#keterangan#npk_pemohon#nama_pemohon#total" attr-hidden="keterangan#npk_pemohon" attr-required="#kode_pt" attr-target="advance_list">
                                                <i class="fa fa-chevron-down"></i>
                                            </button>
                                        </span>
                                    </div>
                            </div>
                        </div>
                        <div class="row" style="margin-top:10px">
                            <div class="col-sm-12 col-md-12 col-lg-11 col-xs-12">
                                <label>Keterangan</label>
                                <textarea readonly="readonly" id="ket_advance" name="ket_advance" class="form-control" rows="4" style="resize: none;height:104px;"><?php if(isset($ket_advance)){ echo $ket_advance; } ?></textarea>
                            </div>
                        </div>
                        <div class="row" style="margin-top:10px">
                            <div class="col-sm-2 col-md-3 col-lg-3 col-xs-2">
                                <div class="form-group">
                                    <label>Pemohon</label>
                                    <input readonly class="form-control" id="npk_pemohon" name="npk_pemohon" placeholder="NPK" value="<?php if(isset($npk_pemohon)){ echo $npk_pemohon; } ?>">
                                </div>
                            </div>
                            <div class="col-sm-10 col-md-9 col-lg-8 col-xs-10">
                                <label>&nbsp;</label>
                                <div class="form-group">
                                    <input class="n_need form-control" id="nama_pemohon" name="nama_pemohon" value="<?php if(isset($nama_pemohon)){ echo $nama_pemohon; }?>" placeholder="Nama Pemohon" readonly="readonly">
                                </div>
                            </div>
                        </div>
                        <div class="row" style="margin-top:10px">
                            <div class="col-sm-2 col-md-3 col-lg-6 col-xs-2">
                                <label>Jumlah Pengajuan</label>
                                <div class="form-group">
                                    <input readonly class="form-control"  style="margin-right: 10px; display: inline; font-size: 30px; height: 40px; width: 380px; text-align: right;" id="total_advance" name="total_advance" value="<?php echo (isset($total_advance) ? $total_advance : 0)?>">
                                </div>
                            </div>
                        </div>
                    </fieldset>
                    <fieldset class="scheduler-border col-lg-6 col-md-6" style="border:1px solid;padding-bottom:10px;">
                        <legend class="scheduler-border" style="width:auto;">Deklarasi Advance</legend>
                        <div class="row">
                            <div class="col-sm-4 col-md-4 col-lg-3 col-xs-4">
                                <div class="form-group">
                                    <label>Tanggal</label>
                                    <input <?php echo $disabled; ?> id="tgl_transaksi" name="tgl_transaksi" class="form-control datetime" value="<?php if(isset($tgl_transaksi)){ echo $tgl_transaksi; }else{ echo date('d/m/Y'); }?>"/>
                                </div>
                            </div>
                            <div class="col-sm-9 col-md-7 col-lg-7 col-xs-9">
                                <label>Nomor Deklarasi Advance.</label>
                                <input id="no_transaksi" name="no_transaksi" class="form-control" readonly="readonly" value="<?php if(isset($no_transaksi)){ echo $no_transaksi; } ?>" >
                            </div>
                            <div class="col-sm-2 col-md-2 col-lg-2 col-xs-2">
                                <label >&nbsp;</label><br>
                                <button id="btn-proses" type="button" class="btn btn-success btn-sm" <?php if(isset($no_transaksi)){ echo 'disabled="disabled"'; } ?>>Proses No. </button>
                            </div>
                        </div>
                        <div class="row" style="margin-top:10px">
                            <div class="col-sm-12 col-md-12 col-lg-11 col-xs-12">
                                <label>Keterangan</label>
                                <textarea <?php echo $disabled; ?> name="keterangan" class="form-control n_need" rows="4" style="resize: none;height:172px;"><?php if(isset($keterangan)){ echo $keterangan; } ?></textarea>
                            </div>
                        </div>
                        <div class="row" style="margin-top:10px">
                            <div class="col-sm-2 col-md-3 col-lg-3 col-xs-2">
                                <label>Jumlah Deklarasi</label>
                                <div class="form-group">
                                    <input <?php echo $disabled; ?> class="form-control currency"  style="margin-right: 10px; display: inline; font-size: 30px; height: 40px; width: 380px; text-align: right;" id="total_deklarasi" name="total_deklarasi" value="<?php echo (isset($total_deklarasi) ? $total_deklarasi : 0)?>">
                                </div>
                            </div>
                        </div>
                    </fieldset>
                    <div class="row">
                        <div class="col-sm-2 col-md-3 col-lg-3 col-xs-2" style="margin-top:20px">
                            <label class="lbl_jml"></label>
                            <div class="form-group">
                                <input class="form-control currency" style="margin-right: 10px; display: inline; font-size: 30px; height: 40px; width: 380px; text-align: right;" readonly="readonly" id="selisih" name="selisih" value="<?php echo (isset($selisih) ? $selisih : 0)?>">
                            </div>
                        </div>
                        <div class="col-sm-10 col-md-9 col-lg-9 col-xs-10" style="margin-top:20px">
                            <label>Terbilang</label>
                            <div class="form-group">
                                <input class="n_need form-control" style="margin-right: 10px; display: inline; font-size: 25px; height: 40px; text-align: left;" readonly="readonly" id="terbilang" value="<?php echo (isset($terbilang) ? $terbilang : '(Nol Rupiah)')?>">
                            </div>
                        </div>
                    </div>
                    </div> 
                </div>
            <div class="row">&nbsp;</div>
            <div class="row lower-container" style="margin-top:30px">
                <div class="col-sm-2 col-md-4 col-lg-2 col-xs-2">
                    <div class="form-group">
                        <label>Disetujui,</label>
                        <div class="input-group custom-search-form">
                            <input <?php echo $disabled; ?> class="form-control" id="kode_npk1" name="npk_setuju1" placeholder="NPK" value="<?php if(isset($npk_setuju1)){ echo $npk_setuju1; } ?>">
                            <span class="input-group-btn">
                                <button <?php echo $disabled; ?> id="btn-npk1" class="btn btn-default btn-modal" type="button" url="<?php echo site_url('payroll/get_biodata_short'); ?>" label="LIST NPK" attr-required="#kode_pt" attr-coloumn="kode_pt#" attr-table="no_npk#nama" attr-target="list_npk1" attr-param="util_auth=1">
                                    <i class="fa fa-chevron-down"></i>
                                </button>
                            </span>
                        </div>
                        <div class="form-group">
                            <label>&nbsp;</label>
                            <input class="form-control" id="nama_npk1" name="nama_setuju1" value="<?php if(isset($nama_setuju1)){ echo $nama_setuju1; }?>" placeholder="Nama" readonly="readonly">
                        </div>
                    </div>
                </div>
                <div class="col-sm-2 col-md-4 col-lg-2 col-xs-2">
                    <div class="form-group">
                        <label>Dibuat oleh,</label>
                        <div class="input-group custom-search-form">
                            <input <?php echo $disabled; ?> class="form-control" id="npk_pembuat" name="npk_pembuat" placeholder="NPK" value="<?php echo (isset($npk_pembuat) ? $npk_pembuat : $this->session->userdata['logged_in']['npk']) ?>" readonly="readonly">
                            <span class="input-group-btn">
                                <button disabled id="btn-npk2" class="btn btn-default btn-modal" type="button" url="<?php echo site_url('payroll/get_biodata_short'); ?>" label="LIST NPK" attr-required="#kode_pt" attr-coloumn="kode_pt" attr-table="no_npk#nama" attr-target="list_npk2" attr-param="util_auth=1">
                                    <i class="fa fa-chevron-down"></i>
                                </button>
                            </span>
                        </div>
                        <div class="form-group">
                            <label>&nbsp;</label>
                            <input class="form-control" id="nama_pembuat" name="nama_pembuat" value="<?php echo (isset($nama_pembuat) ? $nama_pembuat : $this->session->userdata['logged_in']['nama']) ?>" placeholder="Nama" readonly="readonly">
                        </div>
                    </div>
                </div>
            </div>
            <div class="row">&nbsp;</div>
            <div class="row">&nbsp;</div>
            <div class="row button-container">
                <div class="col-sm-9 col-md-8 col-lg-9 col-xs-9">
                    <button id='btn-print1' type="button" class="btn btn-primary btn-sm" attr-url="<?php echo site_url("accounting/cetak_deklarasi_advance"); ?>" attr-coloumn="kode_pt#no_transaksi" modul="report#1" data-toggle="tooltip" data-placement="top" title="Cetak ke layar">
                        <p class="fa fa-file-text" style="margin:0 0 0px;"></p>
                    </button>
                    <button id="btn-new" type="button" class="btn btn-primary btn-sm" url="<?php echo site_url('accounting/form_deklarasi_advance'); ?>" data-toggle="tooltip" data-placement="top" title="Transaksi baru">
                        <p class="fa fa-pencil" style="margin:0 0 0px;"></p>
                    </button>
                    <button <?php echo $disabled; ?> id="btn-delete" type="button" class="btn btn-danger btn-sm" data-toggle="tooltip" data-placement="top" title="Hapus transaksi" attr-data="#kode_pt,#no_transaksi" url="<?php echo site_url('accounting/form_deklarasi_advance'); ?>">
                        <p class="fa fa-trash-o" style="margin:0 0 0px;"></p>
                    </button>
                    <button <?php echo $disabled; ?> id="btn-save" toogle="disable" type="button" class="btn btn-primary btn-sm" data-toggle="tooltip" data-placement="top" title="Simpan Semua" attr-coloumn="#kode_pt#no_deklarasi">
                        <p class="fa fa-save" style="margin:0 0 0px;"></p>
                    </button>
                    
                </div>
                <div class="col-sm-3 col-md-4 col-lg-3 col-xs-3">
                    <button id="btn-batal" role="long" type="button" class="btn btn-warning btn-sm" style="background-color:#C26304;" attr-coloumn="kode_pt" attr-data="#kode_pt,#no_transaksi,#no_advance">Batal Simpan</button>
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