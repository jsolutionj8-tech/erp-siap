<?php 
    $disabled="";
    if (isset($h_flag) && $h_flag == '2'){
        $disabled = "disabled";
    }
?>
<!-- untuk commit -->
<!-- Page-Level Demo Scripts - Notifications - Use for reference -->
<style>
    input[type=checkbox] {
        margin-top: 0px !important;
    }


    .button-disabled{
        background-color:#cccccc !important;
    }

</style>
<!-- untuk commit -->
<!-- Page-Level Demo Scripts - Notifications - Use for reference -->
<script src="<?php echo base_url();?>js/main/global_modal.js"></script>
<script src="<?php echo base_url();?>js/main/global_component.js"></script>
<script src="<?php echo base_url();?>js/main/global_proses.js"></script>
<script>
// tooltip demo
$(document).ready(function() {

    $(document).on('click', '#global-sel-id tr' ,function() {
        var row = $(this).find('td').map(function() {
           return $(this).text();
        }).get();

        var modal = $('#global-sel-id').attr('modal');
        if (modal.indexOf('list_site') >= 0) {
            var index = modal.replace('list_site','');
            if (typeof row[3] !== "undefined" && row[2] != "") {
                if (index == '1') {
                    index = '';
                }
                $('#kode_pt'+index).val($.trim(row[0]));
                get_site_name('<?php echo site_url("accounting/get_accounting_pt_name"); ?>',$.trim(row[0]),$.trim(row[1]),'nama_pt'+index);
                $('#global-modal').modal('hide');
            }
        }else if (modal.indexOf('list_npk') >= 0) {
            if (typeof row[1] !== "undefined") {
                var index = modal.replace('list_npk','');
                $('#kode_npk'+index).val($.trim(row[0]));
                $('#nama_npk'+index).val($.trim(row[1]));
                $('#global-modal').modal('hide');
            }
        }else if(modal == 'list_training'){
            if (typeof row[0] !== "undefined") {
                $('#kode_training').val($.trim(row[0]));
                $('#nama_training').val($.trim(row[1]));
                $('#global-modal').modal('hide');
            }
        }

    });

    $(document).on('change','#kode_nilai' ,function() {
        if ($(this).val() == "T") {
            $('#nama_nilai').val('TIDAK LULUS');
        }else if ($(this).val() == "L") {
            $('#nama_nilai').val('LULUS');
        }else{
            jAlert("Hanya masukan T untuk 'Tidak LULUS' dan L untuk 'LULUS'");
            $('#kode_nilai').val('');
            $('#nama_nilai').val('');
            return false;
        }
    });

//end//
});


function complete_transaction(){
    $('.form-submit :input').not('#btn-batal,#btn-new,button[id^="btn-print"]').attr('disabled','disabled');
    $('#blok-key').show();
}

function reset_transaction(){
    $('.form-submit :input').not('#kode_sertifikasi,#btn-proses,#btn-pt,#btn-npk').removeAttr('disabled');
    $('#blok-key').hide();
}

</script>

<h1 class="page-header">Training Karyawan</h1>
<h5><a href="<?php echo site_url('payroll');?>">Payroll</a> / Training Karyawan</h5>
<div class="panel panel-default">
    <div class="panel-heading header-container">
        <div class="row">
            <div class="col-sm-12 col-md-12 col-lg-12 col-xs-12">
                <div class="form-inline">
                    <center>
                        <label style="font-size:24px;" class="header-label">Training Karyawan</label>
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
        <form role="form" method="POST" action="<?php echo site_url('payroll/proses_training_karyawan'); ?>" class="form-submit" name="" sync="sync">
        <!--##-->
        <div id="top-modul">
            <input id="method" name="method" value="insert" style="display:none;"/>
            <input id="pool" name="pool" value="" style="display:none;"/>
            <input id="user" style="display:none;" value="<?php echo $this->session->userdata['logged_in']['iduser']; ?>">
            <input id="month" style="display:none;" value="<?php echo date("m");  ?>">
            <input id="year" style="display:none;" value="<?php echo date("Y");  ?>">
            <input id="u_delete" style="display:none;" value="<?php echo site_url('payroll/trans_training_karyawan'); ?>">
        </div>
        <!--##-->   
        <div class="row-fluid">
            <!--LEFT COL-->
            <div class="col-sm-6 col-md-6 col-lg-6 col-xs-6">
                <div class="row">
                    <div class="col-sm-2 col-md-3 col-lg-3 col-xs-3">
                        <div class="form-group">
                            <label>PT</label>
                            <div class="input-group custom-search-form">
                                <input class="form-control" id="kode_pt" name="kode_pt" value="<?php if(isset($kode_pt)){ echo $kode_pt; } ?>" readonly="readonly">
                                <span class="input-group-btn">
                                    <button <?php echo $disabled; ?> id="btn-pt" class="btn btn-default btn-modal" type="button" url="<?php echo site_url('accounting/list_site'); ?>" label="PT/SITE" attr-option="1" attr-table="kode_pt#no_lokasi#area#nama_pt#option_level" attr-hidden="no_lokasi#option_level" attr-target="list_site1">
                                        <i class="fa fa-chevron-down"></i>
                                    </button>
                                </span>
                            </div>
                        </div>
                    </div>
                    <div class="col-sm-10 col-md-9 col-lg-9 col-xs-9">
                        <label>&nbsp;</label>
                        <div class="form-group">
                            <input class="form-control n_need" readonly="readonly" id="nama_pt" value="<?php if(isset($site['nama_pt'])){ echo trim($site_fullname)." - ".$site['nama_pt']; } ?>">
                        </div>
                    </div>
                </div>
                <div class="separator">&nbsp;</div>
                <div class="row">
                    <div class="col-sm-2 col-md-3 col-lg-3 col-xs-3">
                        <div class="form-group">
                            <label>NPK</label>
                            <div class="input-group custom-search-form">
                                <input class="form-control" id="kode_npk1" name="kode_npk1" value="<?php if(isset($kode_npk1)){ echo $kode_npk1; } ?>" readonly="readonly">
                                <span class="input-group-btn">
                                    <button <?php echo $disabled; ?> id="btn-npk" class="btn btn-default btn-modal" type="button" url="<?php echo site_url('payroll/get_biodata_short'); ?>" label="LIST NPK" attr-required="#kode_pt" attr-coloumn="kode_pt" attr-table="no_npk#nama" attr-target="list_npk1" attr-param="">
                                        <i class="fa fa-chevron-down"></i>
                                    </button>
                                </span>
                            </div>
                        </div>
                    </div>
                    <div class="col-sm-10 col-md-9 col-lg-9 col-xs-9">
                        <label>&nbsp;</label>
                        <div class="form-group">
                            <input class="form-control n_need" readonly="readonly" id="nama_npk1" value="<?php if(isset($nama_npk1)){ echo $nama_npk1; } ?>">
                        </div>
                    </div>
                </div>
                <div class="separator">&nbsp;</div>
                <div class="row">
                    <div class="col-sm-2 col-md-3 col-lg-3 col-xs-3">
                        <div class="form-group">
                            <label>Kode</label>
                            <div class="input-group custom-search-form">
                                <input class="form-control" id="kode_training" name="kode_training" value="<?php if(isset($kode_training)){ echo $kode_training; } ?>" readonly="readonly">
                                <span class="input-group-btn">
                                    <button <?php echo $disabled; ?> id="btn-kode" class="btn btn-default btn-modal" type="button" url="<?php echo site_url('payroll/list_jenis_training'); ?>" label="LIST TRAINING" attr-required="#kode_pt" attr-coloumn="kode_pt" attr-table="kode_training#nama_training" attr-target="list_training" attr-param="">
                                        <i class="fa fa-chevron-down"></i>
                                    </button>
                                </span>
                            </div>
                        </div>
                    </div>
                    <div class="col-sm-10 col-md-9 col-lg-9 col-xs-9">
                        <label>&nbsp;</label>
                        <div class="form-group">
                            <input class="form-control n_need" readonly="readonly" id="nama_training" value="<?php if(isset($nama_training)){ echo $nama_training; } ?>">
                        </div>
                    </div>
                </div>
                <div class="separator">&nbsp;</div>
                <div class="row">
                    <div class="col-sm-2 col-md-3 col-lg-3 col-xs-3">
                        <div class="form-group">
                            <label>NPK ATASAN</label>
                            <div class="input-group custom-search-form">
                                <input class="form-control" id="kode_npk2" name="kode_npk2" value="<?php if(isset($kode_npk2)){ echo $kode_npk2; } ?>" readonly="readonly">
                                <span class="input-group-btn">
                                    <button <?php echo $disabled; ?> id="btn-npk" class="btn btn-default btn-modal" type="button" url="<?php echo site_url('payroll/get_biodata_short'); ?>" label="LIST NPK" attr-required="#kode_pt" attr-coloumn="kode_pt" attr-table="no_npk#nama" attr-target="list_npk2" attr-param="">
                                        <i class="fa fa-chevron-down"></i>
                                    </button>
                                </span>
                            </div>
                        </div>
                    </div>
                    <div class="col-sm-10 col-md-9 col-lg-9 col-xs-9">
                        <label>&nbsp;</label>
                        <div class="form-group">
                            <input class="form-control n_need" readonly="readonly" id="nama_npk2" value="<?php if(isset($nama_npk2)){ echo $nama_npk2; } ?>">
                        </div>
                    </div>
                </div>
                <div class="separator">&nbsp;</div>
                <div class="row">
                    <div class="col-sm-3 col-md-3 col-lg-3 col-xs-3">
                        <label>Tanggal</label>
                        <div class="form-group">
                            <input <?php echo $disabled; ?> class="form-control datetime" id="tgl_periode1" name="tgl_periode1" value="<?php if(isset($tgl_periode1)){ echo $tgl_periode1; }else { echo date("d/m/Y"); } ?>">
                        </div>
                    </div>
                    <div class="col-sm-3 col-md-3 col-lg-3 col-xs-3">
                        <label>&nbsp;</label>
                        <div class="form-group">
                            <input <?php echo $disabled; ?> class="form-control datetime" id="tgl_periode2" name="tgl_periode2" value="<?php if(isset($tgl_periode2)){ echo $tgl_periode2; }else { echo date("d/m/Y"); } ?>">
                        </div>
                    </div>
                </div>

            </div>
            <!--RIGHT COL-->
            <div class="col-sm-6 col-md-6 col-lg-6 col-xs-6">
                <div class="row">
                    <div class="col-sm-12 col-md-12 col-lg-12 col-xs-12">
                        <label>No Sertifikasi Training</label>
                        <div class="form-group">
                            <input <?php echo $disabled; ?> class="form-control" id="kode_sertifikasi" name="kode_sertifikasi" value="<?php if(isset($kode_sertifikasi)){ echo $kode_sertifikasi; };  ?>">
                        </div>
                    </div>
                </div>
                <div class="separator">&nbsp;</div>
                <div class="row">
                    <div class="col-sm-12 col-md-12 col-lg-12 col-xs-12">
                        <label>Penyelenggara</label>
                        <div class="form-group">
                            <input <?php echo $disabled; ?> class="form-control" id="penyelenggara" name="penyelenggara" value="<?php if(isset($penyelenggara)){ echo $penyelenggara; };  ?>">
                        </div>
                    </div>
                </div>
                <div class="separator">&nbsp;</div>
                <div class="row">
                    <div class="col-sm-3 col-md-3 col-lg-3 col-xs-3">
                        <label>Tanggal Sertifikasi</label>
                        <div class="form-group">
                            <input <?php echo $disabled; ?> class="form-control datetime" id="tgl_sertifikasi" name="tgl_sertifikasi" value="<?php if(isset($tgl_sertifikasi)){ echo $tgl_sertifikasi; }else { echo date("d/m/Y"); } ?>">
                        </div>
                    </div>
                    <div class="col-sm-9 col-md-9 col-lg-9 col-xs-9">
                        <label>Tempat</label>
                        <div class="form-group">
                            <input <?php echo $disabled; ?> class="form-control" id="tempat_sertifikasi" name="tempat_sertifikasi" value="<?php if(isset($tempat_sertifikasi)){ echo $tempat_sertifikasi; };  ?>">
                        </div>
                    </div>
                </div>
                <div class="separator">&nbsp;</div>
                <div class="row">
                    <div class="col-sm-2 col-md-2 col-lg-2 col-xs-2">
                        <div class="form-group">
                            <label>Status</label>
                            <div class="input-group custom-search-form">
                                <input <?php echo $disabled; ?> class="form-control" id="kode_nilai" name="kode_nilai" value="<?php if(isset($kode_nilai)){ echo $kode_nilai; } ?>">
                            </div>
                        </div>
                    </div>
                    <div class="col-sm-4 col-md-4 col-lg-4 col-xs-4">
                        <label>&nbsp;</label>
                        <div class="form-group">
                            <input class="form-control n_need" readonly="readonly" id="nama_nilai" value="<?php if(isset($nama_nilai)){ echo $nama_nilai; } ?>">
                        </div>
                    </div>
                </div>
<div class="separator">&nbsp;</div>
<div class="row">
<div class="col-lg-5 col-md-4">
                        <div class="form-group">
                            <div class="panel panel-default">
                            <div class="panel-heading">
 <strong>                              Berbagi ilmu</strong>
                            </div>
                            <div class="panel-body">
                                <div class="form-group">
                                    <label class="radio-inline">
                                        <input <?php echo $disabled; ?> type="radio" class="radio heading" name="sharing" id="sharing1" value="sudah" <?php if(isset($sharing)&&($sharing=='sudah')){echo "checked ";}?>> Sudah
                                    </label>
                                    <label class="radio-inline">
                                        <input <?php echo $disabled; ?> type="radio" class="radio heading" name="sharing" id="sharing2" value="belum" <?php if(isset($sharing)&&($sharing=='belum')){echo "checked ";}?>>Belum
                                    </label>
                                </div>
                            </div>
                        </div>                           
                        </div>
            </div>
</div>
            </div>
            <!--END-->
            <div class="col-sm-12 col-md-12 col-lg-12 col-xs-12">
                <div class="row">&nbsp;</div>
                <div class="row button-container">
                    <div class="col-sm-9 col-md-8 col-lg-9 col-xs-9">
                        <button id='btn-print1' type="button" class="btn btn-primary btn-sm" attr-url="<?php echo site_url("payroll/cetak_training_karyawan"); ?>" attr-coloumn="kode_pt#kode_npk1#kode_sertifikasi" modul="report#1" style="margin-left:20px;" data-toggle="tooltip" data-placement="top" title="Cetak ke layar">
                        <p class="fa fa-file-text" style="margin:0 0 0px;"></p>
                        </button>
                        <button id="btn-new" type="button" class="btn btn-primary btn-sm" url="<?php echo site_url('payroll/trans_training_karyawan'); ?>" data-toggle="tooltip" data-placement="top" title="Transaksi baru">
                            <p class="fa fa-pencil" style="margin:0 0 0px;"></p>
                        </button>
                        <button  <?php echo $disabled; ?> id="btn-delete" type="button" class="btn btn-danger btn-sm" data-toggle="tooltip" data-placement="top" title="Hapus transaksi" attr-data="#kode_pt,#kode_npk1,#kode_sertifikasi" url="<?php echo site_url('payroll/trans_training_karyawan'); ?>" attr-not="not">
                            <p class="fa fa-trash-o" style="margin:0 0 0px;"></p>
                        </button>
                        <button <?php echo $disabled; ?> id="btn-save" toogle="disable" type="button" class="btn btn-primary btn-sm" data-toggle="tooltip" data-placement="top" title="Simpan Semua" attr-coloumn="kode_pt#kode_sk">
                            <p class="fa fa-save" style="margin:0 0 0px;"></p>
                        </button>
                    </div>
                    <div class="col-sm-3 col-md-3 col-lg-3 col-xs-3">
                        <button id="btn-batal" role="long" type="button" class="btn btn-warning btn-sm" style="background-color:#C26304;" attr-coloumn="kode_pt" attr-data="#kode_pt,#kode_npk1,#kode_sertifikasi">Batal Simpan</button>
                    </div>
                </div>
            </div>
        </div>
        </form>         
    </div>
</div>

<!-- Modal -->
<div class="modal fade" id="global-modal" tabindex="-1" role="dialog" aria-labelledby="global-modal-label" aria-hidden="true">
    <div id="o-width" class="modal-dialog">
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