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
    loadDelimiter();

    $(document).on('click', '#global-sel-id tr' ,function() {
        var row = $(this).find('td').map(function() {
           return $(this).text();
        }).get();

        var modal = $('#global-sel-id').attr('modal');
        if (modal == 'site_list') {
            if (typeof row[3] !== "undefined" && row[2] != "") {
                $('#kode_pt').val($.trim(row[0]));
                get_site_name('<?php echo site_url("accounting/get_accounting_pt_name"); ?>',$.trim(row[0]),$.trim(row[1]));
                $('#no_lokasi').val($.trim(row[2]));
                $('#global-modal').modal('hide');
            }
        }else if (modal == 'jenis_pengobatan') {
            if (typeof row[0] !== "undefined") {
                $('#kode_pengobatan').val($.trim(row[0]));
                $('#nama_pengobatan').val($.trim(row[1]));
                $('#global-modal').modal('hide');
            }
        }else if (modal.indexOf('list_npk') >= 0) {
            var kode_pengobatan = $("#kode_pengobatan").val();

            if (typeof row[0] !== "undefined") {
                var index = modal.replace('list_npk','');
                var kode_pengobatan = $('#kode_pengobatan').val();

                $('#kode_npk'+index).val($.trim(row[0]));
                $('#nama_npk'+index).val($.trim(row[1]));

                if (index == '1') {
                    var url = '<?php echo site_url("payroll/getdetailplafond"); ?>';
                    var param = $.param({ 'kode_pengobatan' : kode_pengobatan, 'kode_npk' : $.trim(row[0]) });
                    $.ajax({ // ajax call starts
                        type: 'POST',
                        url: url, // JQuery loads serverside.php
                        dataType: 'json', // Choosing a JSON datatype
                        data: param,
                        success: function(data) // Variable data contains the data we get from serverside
                        {   
                            
                            var n = data.data.length;
                            var kode_golongan = "";
                            var kode_departemen = "";

                            var nama_golongan = "";
                            var nama_departemen = "";

                            if (n != 0) {
                                $.each(data.data, function(i,row){
                                    kode_golongan = row.kode_golongan;
                                    nama_golongan = row.nama_golongan;
                                    nilai = row.nilai;
                                    realisasi = row.realisasi;

                                });
                            }
                            loadDelimiter();
                            $('#kode_golongan').val(kode_golongan);
                            $('#nama_golongan').val(nama_golongan);
                            $('#realisasi').val(realisasi).focus().focusout();
                            $('#plafond').val(nilai).focus().focusout();
                            loadDelimiter();
                            
                        }
                    }); 
                }
                
                $('#global-modal').modal('hide');
            }
        }
    });

    $(document).on('click',"input[id^='optionStatus']" ,function() {
        reset_text_field(1);
    });

    $("#btn-proses").click(function() {
        var kode_pt = $('#kode_pt').val();
        if (typeof kode_pt === "undefined" || kode_pt.length == 0) {
            jAlert('KODE PT KOSONG!','Warning');
            return false;
        }else{
            var url = $("#urlGen").val();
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
                    var lokasi = $('input[id^="optionStatus"]:checked').val();
                    var no_lokasi = $('#no_lokasi').val();
                    var month = $('#month').val();
                    var year = $('#year').val();
                    var full_kode = month+'/'+year+'/'+'PPO'+'/'+kode_pt+'-'+zero.pad(no_akhir)+'-'+user;
                    $('#no_transaksi').val(full_kode);
                    $('#btn-proses').prop('disabled',true);
                }
            });    
        }
    });
//end//
});

function reset_text_field(level){
    if (level == '1') {
        $('#kode_pt').val('');
        $('#nama_pt').val('');
    }

    $('#kode_ppb').val('');
    $('#btn-proses').removeAttr('disabled');
}

function complete_transaction(){
    $('.form-submit :input').not('#btn-batal,#btn-new,button[id^="btn-print"]').attr('disabled','disabled');
    $('#blok-key').show();
}

function reset_transaction(){
    $('.form-submit :input').not('#btn-proses').removeAttr('disabled');
    $('#blok-key').hide();
}
</script>
<h1 class="page-header">Transaksi Klaim Pengobatan</h1>
<h5><a href="<?php echo site_url('payroll');?>">Payroll</a> / <a href="<?php echo site_url('payroll/pengajuan_obat');?>">List Klaim Pengobatan</a>/Transaksi Pengajuan Pengobatan</h5>
<div class="panel panel-default">
    <div class="panel-heading header-container">
        <div class="row">
            <div class="col-sm-12 col-md-12 col-lg-12 col-xs-12">
                <div class="form-inline">
                    <center>
                        <label style="font-size:24px;" class="header-label">Transaksi Klaim Pengobatan</label>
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
        <form role="form" method="POST" action="<?php echo site_url('payroll/proses_pengajuan_obat'); ?>" class="form-submit" name="" sync="sync">
            <!--##-->
            <div id="top-modul">
                <input id="modul" value="trans" style="display:none;"/>
                <input id="h_flag" value="<?php if(isset($h_flag)){ echo $h_flag; }else{ echo '1'; }?>" style="display:none;"/>
                <input id="method" name="method" value="insert:all" style="display:none;"/>
                <input id="u_delete" style="display:none;" value="<?php echo site_url("payroll/trans_surat_benefit"); ?>">
                <input id="user" style="display:none;" value="<?php echo $this->session->userdata['logged_in']['iduser']; ?>">
                <input id="month" style="display:none;" value="<?php echo date("m"); ?>">
                <input id="year" style="display:none;" value="<?php echo  date("Y"); ?>">
                <input type="hidden" id="urlGen" value="<?php echo site_url("payroll/get_last_pengajuanobat"); ?>">
            </div>
            <!--##-->  
            <div class="row-fluid">
                <div id="head-modul">
                    

                    <!--TOP  COL-->
                    <div class="col-sm-12 col-md-12 col-lg-12 col-xs-12">
                        <div class="pembungkus">
                            <div class="row">
                                <div class="col-sm-12 col-md-12 col-lg-12 col-xs-12">
                                    <div class="form-inline pembungkus-lokasi" style="float:left;">
                                        <label>Status &nbsp;&nbsp;&nbsp;&nbsp;: </label>
                                        <div class="form-group">
                                        <?php 
                                        $status_1 = 'checked';
                                        $status_2 = '';
                                        if (isset($status)){
                                            if ($status == 2) {
                                                $status_1 = '';
                                                $status_2 = 'checked';
                                            }
                                        }
                                        ?>
                                            <label class="radio-inline">
                                                <input <?php echo $disabled; ?> type="radio" name="optionStatus" id="optionStatus1" value="1" <?php echo $status_1; ?>>HO
                                            </label>
                                            <label class="radio-inline">
                                                <input <?php echo $disabled; ?> type="radio" name="optionStatus" id="optionStatus2" value="2" <?php echo $status_2; ?>>SITE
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
                                    <input class="n_need form-control" readonly="readonly" id="nama_pt" value="<?php if(isset($nama_pt)){ echo $nama_pt; } ?>">
                                </div>
                            </div>
                        </div>
                        <div class="separator">&nbsp;</div>
                        <div class="row">
                            <div class="col-sm-2 col-md-3 col-lg-2 col-xs-2">
                                <div class="form-group">
                                    <label>Jenis pengobatan</label>
                                    <div class="input-group custom-search-form">
                                        <input class="form-control" id="kode_pengobatan" name="kode_pengobatan" readonly="readonly" value="<?php if(isset($kode_pengobatan)){ echo $kode_pengobatan; } ?>">
                                        <span class="input-group-btn">
                                            <button <?php echo $disabled; ?> id="btn-jnsobat" class="btn btn-default btn-modal" type="button" url="<?php echo site_url('payroll/list_jnsobat'); ?>" label="LIST JENIS PENGOBATAN" attr-required="#kode_pt" attr-coloumn="kode_pt" attr-table="kode_pengobatan#nama_pengobatan" attr-target="jenis_pengobatan">
                                                <i class="fa fa-chevron-down"></i>
                                            </button>
                                        </span>
                                    </div>
                                </div>
                            </div>
                            <div class="col-sm-10 col-md-9 col-lg-10 col-xs-10">
                                <div class="form-group">
                                    <label>&nbsp;</label>
                                    <input class="form-control" id="nama_pengobatan" name="nama_pengobatan" value="<?php if(isset($nama_pengobatan)){ echo $nama_pengobatan; }?>" readonly="readonly">
                                </div>
                            </div>
                        </div>
                        <div class="separator">&nbsp;</div>
                        <div class="row">
                            <div class="col-sm-2 col-md-3 col-lg-2 col-xs-2">
                                <div class="form-group">
                                    <label>NPK</label>
                                    <div class="input-group custom-search-form">
                                        <input class="form-control" id="kode_npk1" name="kode_npk1" readonly="readonly" value="<?php if(isset($kode_npk1)){ echo $kode_npk1; } ?>">
                                        <span class="input-group-btn">
                                            <button <?php echo $disabled; ?> id="btn-npk1" class="btn btn-default btn-modal" type="button" url="<?php echo site_url('payroll/get_biodata_short'); ?>" label="LIST NPK" attr-required="#kode_pt" attr-coloumn="kode_pengobatan" attr-table="no_npk#nama" attr-target="list_npk1">
                                                <i class="fa fa-chevron-down"></i>
                                            </button>
                                        </span>
                                    </div>
                                </div>
                            </div>
                            <div class="col-sm-10 col-md-9 col-lg-10 col-xs-10">
                                <div class="form-group">
                                    <label>&nbsp;</label>
                                    <input class="form-control" id="nama_npk1" name="nama_npk1" value="<?php if(isset($nama1)){ echo $nama1; }?>" placeholder="Nama" readonly="readonly">
                                </div>
                            </div>
                        </div>
                        <div class="separator">&nbsp;</div>
                    </div>

                    
                    <div style="border:1px solid;overflow:hidden;">
                    <!--LEFT COL-->
                        <div class="separator">&nbsp;</div>
                        <div class="separator">&nbsp;</div>
                        <div class="col-sm-6 col-md-6 col-lg-6 col-xs-6">
                            <div class="separator">&nbsp;</div>
                            <div class="row">
                                <div class="col-sm-3 col-md-3 col-lg-3 col-xs-3">
                                    <div class="form-group">
                                        <label>Golongan</label>
                                        <input readonly="readonly" id="kode_golongan" name="kode_golongan" class="form-control" value="<?php if(isset($kode_golongan)){ echo $kode_golongan; }?>"/>
                                    </div>
                                </div>
                                <div class="col-sm-9 col-md-9 col-lg-9 col-xs-9">
                                    <div class="form-group">
                                        <label>&nbsp;</label>
                                        <input readonly="readonly" id="nama_golongan" name="nama_golongan" class="form-control" value="<?php if(isset($nama_golongan)){ echo $nama_golongan; }?>"/>
                                    </div>
                                </div>
                            </div>
                            <div class="separator">&nbsp;</div>
                            <div class="row">
                                <div class="col-sm-3 col-md-3 col-lg-3 col-xs-3">
                                    <div class="form-group">
                                        <label>Plafond</label>
                                        <input readonly="readonly" id="plafond" name="plafond" class="form-control currency" value="<?php if(isset($plafond)){ echo $plafond; }?>" style="text-align:right;"/>
                                    </div>
                                </div> 
                                <div class="col-sm-3 col-md-3 col-lg-3 col-xs-3">
                                    <div class="form-group">
                                        <label>Nilai Realisasi</label>
                                        <input readonly="readonly" id="realisasi" name="realisasi" class="form-control currency" value="<?php if(isset($realisasi)){ echo $realisasi; }?>" style="text-align:right;"/>
                                    </div>
                                </div>  

                                <div class="col-sm-3 col-md-3 col-lg-3 col-xs-3">
                                    <div class="form-group">
                                        <label>Nilai Pengobatan</label>
                                        <input  id="nilai" name="nilai" class="form-control currency" <?php echo $disabled; ?> value="<?php if(isset($nilai)){ echo $nilai; }?>" style="text-align:right;"/>
                                    </div>
                                </div>
                            </div>
                            <div class="separator">&nbsp;</div>
                            <div class="separator">&nbsp;</div>
                        </div>
                        <!--RIGHT COL-->
                        <div class="col-sm-6 col-md-6 col-lg-6 col-xs-6">
                            
                            <div class="separator">&nbsp;</div>
                            <div class="row">
                                <div class="col-sm-3 col-md-3 col-lg-3 col-xs-3">
                                    <div class="form-group">
                                        <label>Tgl Pengajuan</label>
                                        <input <?php echo $disabled; ?> id="tgl_surat" name="tgl_surat" class="form-control datetime" value="<?php if(isset($tgl_surat)){ echo $tgl_surat; }else{ echo date('d/m/Y'); }?>"/>
                                    </div>
                                </div>
                            </div>
                            <div class="separator">&nbsp;</div>
                        </div>
                        <div class="separator">&nbsp;</div>
                    </div>
                    

                    <!--MID COL-->
                    <div class="col-sm-12 col-md-12 col-lg-12 col-xs-12">
                        <div class="separator">&nbsp;</div>
                        <div class="row">
                            <div class="col-sm-2 col-md-3 col-lg-2 col-xs-2">
                                <div class="form-group">
                                    <label>NPK Atasan</label>
                                    <div class="input-group custom-search-form">
                                        <input class="form-control" id="kode_npk2" name="kode_npk2" readonly="readonly" value="<?php if(isset($kode_npk2)){ echo $kode_npk2; } ?>">
                                        <span class="input-group-btn">
                                            <button <?php echo $disabled; ?> id="btn-npk2" class="btn btn-default btn-modal" type="button" url="<?php echo site_url('payroll/get_biodata_short'); ?>" label="LIST NPK" attr-required="#kode_pt" attr-coloumn="kode_pt" attr-table="no_npk#nama" attr-target="list_npk2">
                                                <i class="fa fa-chevron-down"></i>
                                            </button>
                                        </span>
                                    </div>
                                </div>
                            </div>
                            <div class="col-sm-10 col-md-9 col-lg-10 col-xs-10">
                                <div class="form-group">
                                    <label>&nbsp;</label>
                                    <input class="form-control" id="nama_npk2" name="nama_npk2" value="<?php if(isset($nama2)){ echo $nama2; }?>" readonly="readonly">
                                </div>
                            </div>
                        </div>
                        
                    </div>

                    <!--TOP LEFT COL-->
                    <div class="col-sm-6 col-md-6 col-lg-6 col-xs-6">
                        <div class="row">
                            <div class="col-sm-9 col-md-7 col-lg-9 col-xs-9">
                                <label>Nomor Pengajuan.</label>
                                <input id="no_transaksi" name="no_transaksi" class="form-control" readonly="readonly" value="<?php if(isset($no_transaksi)){ echo $no_transaksi; } ?>" >
                            </div>
                            <div class="col-sm-2 col-md-2 col-lg-2 col-xs-2">
                                <label>&nbsp;</label>
                                <button id="btn-proses" type="button" class="btn btn-success btn-sm" <?php if(isset($no_transaksi)){ echo 'disabled="disabled"'; } ?>>Proses No Surat. </button>
                            </div>
                        </div>
                        <div class="separator">&nbsp;</div>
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
            <div class="row">&nbsp;</div>
            <div class="row lower-container">
             <div class="col-sm-2 col-md-4 col-lg-2 col-xs-2">
                    <div class="form-group">
                        <label>Disetujui,</label>
                        <div class="input-group custom-search-form">
                            <input <?php echo $disabled; ?> class="form-control" id="kode_npk3" name="npk_setuju" placeholder="NPK" value="<?php if(isset($npk_setuju)){ echo $npk_setuju; } ?>">
                            <span class="input-group-btn">
                                <button <?php echo $disabled; ?> id="btn-npk1" class="btn btn-default btn-modal" type="button" url="<?php echo site_url('payroll/get_biodata_short'); ?>" label="LIST NPK" attr-required="#input-site-id" attr-coloumn="input-site-id" attr-table="no_npk#nama#nama_jabatan" attr-target="list_npk3" attr-param="util_auth=1">
                                    <i class="fa fa-chevron-down"></i>
                                </button>
                            </span>
                        </div>
                        <div class="form-group">
                            <label>&nbsp;</label>
                            <input class="form-control" id="nama_npk3" name="nama_setuju" value="<?php if(isset($nama_setuju)){ echo $nama_setuju; }?>" placeholder="Nama" readonly="readonly">
                        </div>
                    </div>
                </div>

        </div>
            <div class="row">&nbsp;</div>
            <div class="row button-container">
                <div class="col-sm-9 col-md-8 col-lg-9 col-xs-9">
                    <button id='btn-print1' type="button" class="btn btn-primary btn-sm" attr-url="<?php echo site_url("payroll/cetak_pengajuan_obat"); ?>" attr-coloumn="no_transaksi" modul="report#1" style="margin-left:20px;" data-toggle="tooltip" data-placement="top" title="Cetak ke layar">
                        <p class="fa fa-file-text" style="margin:0 0 0px;"></p>
                    </button>
                    <button id="btn-new" type="button" class="btn btn-primary btn-sm" url="<?php echo site_url('payroll/form_pengajuan_obat'); ?>" data-toggle="tooltip" data-placement="top" title="Transaksi baru">
                        <p class="fa fa-pencil" style="margin:0 0 0px;"></p>
                    </button>
                    <button <?php echo $disabled; ?> id="btn-delete" type="button" class="btn btn-danger btn-sm" data-toggle="tooltip" data-placement="top" title="Hapus transaksi" attr-data="#no_transaksi" url="<?php echo site_url('payroll/form_pengajuan_obat'); ?>">
                        <p class="fa fa-trash-o" style="margin:0 0 0px;"></p>
                    </button>
                    <button <?php echo $disabled; ?> id="btn-save" toogle="disable" type="button" class="btn btn-primary btn-sm" data-toggle="tooltip" data-placement="top" title="Simpan Semua" attr-coloumn="kode_pt#kode_pengobatan#tgl_surat#kode_npk1#no_transaksi">
                        <p class="fa fa-save" style="margin:0 0 0px;"></p>
                    </button>
                </div>
                <div class="col-sm-3 col-md-4 col-lg-3 col-xs-3">
                    <button id="btn-batal" role="long" type="button" class="btn btn-warning btn-sm" style="background-color:#C26304;" attr-coloumn="" attr-data="#no_transaksi">Batal Simpan</button>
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