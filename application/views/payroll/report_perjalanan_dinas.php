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
    $(document).on('click', '#global-sel-id tr' ,function() {
        var row = $(this).find('td').map(function() {
           return $(this).text();
        }).get();

        var modal = $('#global-sel-id').attr('modal');
        
        if (modal == 'site_list') {
            if (typeof row[4] !== "undefined" && row[4] >'2' ) {
                $('#kode_pt').val($.trim(row[0]));
                get_site_name('<?php echo site_url("accounting/get_accounting_pt_name"); ?>',$.trim(row[0]),$.trim(row[1]));
                $('#no_lokasi').val($.trim(row[2]));
                $('#global-modal').modal('hide');
            }
        }else if (modal.indexOf('list_npk') >= 0) {
            if (typeof row[0] !== "undefined") {
                var index = modal.replace('list_npk','');
                var kode_pt = $('#kode_pt').val();

                $('#kode_npk'+index).val($.trim(row[0]));
                $('#nama_npk'+index).val($.trim(row[1]));
                $('#global-modal').modal('hide');
            }
        }else if (modal.indexOf('list_kelompok') >= 0) {
            if (typeof row[1] !== "undefined") {
                var index = modal.replace('list_kelompok','');
                $('#kode_kelompok'+index).val($.trim(row[0]));
                $('#nama_kelompok'+index).val($.trim(row[1]));
                $('#global-modal').modal('hide');
            }
        }else if(modal == 'list_jabatan'){
            if (typeof row[0] !== "undefined") {
                $('#nama_jabatan').val($.trim(row[0]));
                $('#global-modal').modal('hide');
            }
        }else if(modal == 'list_perjalanan_dinas'){
            if (typeof row[0] !== "undefined") {
                $('#kode_transaksi').val($.trim(row[0]));
                $('#global-modal').modal('hide');
            }
        }else if(modal == 'list_item'){
            if (typeof row[0] !== "undefined") {
                $('#kode_item').val($.trim(row[0]));
                $('#nama_item').val($.trim(row[1]));
                $('#global-modal').modal('hide');
            }
        }else if(modal == 'bulan_list'){
            if (typeof row[0] !== "undefined") {
                $('#bulan').val($.trim(row[0]));
                $('#global-modal').modal('hide');
            }
        }else if(modal == 'tahun_list'){
            if (typeof row[0] !== "undefined") {
                $('#tahun').val($.trim(row[0]));
                $('#global-modal').modal('hide');
            }
        }
    });
//end//
});
</script>
<h1 class="page-header">Laporan Perjalanan Dinas</h1>
<h5><a href="<?php echo site_url('payroll');?>">Payroll</a> / Laporan Perjalanan Dinas</h5>
<div class="panel panel-default">
    <div class="panel-heading header-container">
        <div class="row">
            <div class="col-sm-12 col-md-12 col-lg-12 col-xs-12">
                <div class="form-inline">
                    <center>
                        <label style="font-size:24px;" class="header-label">Laporan Perjalanan Dinas</label>
                    </center>
                </div>
            </div>
        </div>
    </div>
    <div class="panel-body">
        <div class="backdrop"></div><div class="modals"><img src="<?php echo base_url();?>/img/loading.gif" alt="" title="" /></div>
        <form role="form" method="POST" action="<?php echo site_url('payroll/cetak_perjalanan_dinas'); ?>"  method="POST" target="_blank" class="report_form">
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
                    

                    <!--TOP  COL-->
                    <div class="col-sm-12 col-md-12 col-lg-12 col-xs-12">
                        <!-- <div class="pembungkus">
                            <div class="row">
                                <div class="col-sm-12 col-md-12 col-lg-12 col-xs-12">
                                    <div class="form-inline pembungkus-lokasi" style="float:left;">
                                        <label>Status &nbsp;&nbsp;&nbsp;&nbsp;: </label>
                                        <div class="form-group">
                                            <label class="radio-inline">
                                                <input <?php echo $disabled; ?> type="radio" name="optionStatus" id="optionStatus1" value="1">PENGAJUAN
                                            </label>
                                            <label class="radio-inline">
                                                <input <?php echo $disabled; ?> type="radio" name="optionStatus" id="optionStatus2" value="2">DEKLARASI
                                            </label>
                                            <label class="radio-inline">
                                                <input <?php echo $disabled; ?> type="radio" name="optionStatus" id="optionStatus3" value="3" checked>KESELURUHAN
                                            </label>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div> -->
                        <div class="separator">&nbsp;</div>
                    </div>
                    

                    <!--MID LEFT COL-->
                    <div class="col-sm-6 col-md-6 col-lg-6 col-xs-6">
                        <div class="row">
                            <div class="col-sm-3 col-md-3 col-lg-3 col-xs-3">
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
                            <div class="col-sm-9 col-md-9 col-lg-9 col-xs-9">
                                <label>&nbsp;</label>
                                <div class="form-group">
                                    <input class="n_need form-control" readonly="readonly" id="nama_pt" value="<?php if(isset($site['nama_pt'])){ echo $site['nama_pt']; } ?>">
                                </div>
                            </div>
                        </div>
                        <div class="separator">&nbsp;</div>
                        <div class="row">
                            <div class="col-sm-3 col-md-3 col-lg-3 col-xs-3">
                                <div class="form-group">
                                    <label>NPK</label>
                                    <div class="input-group custom-search-form">
                                        <input class="form-control" id="kode_npk1" name="kode_npk1" readonly="readonly" value="<?php if(isset($kode_npk1)){ echo $kode_npk1; } ?>">
                                        <span class="input-group-btn">
                                            <button <?php echo $disabled; ?> id="btn-npk1" class="btn btn-default btn-modal" type="button" url="<?php echo site_url('payroll/get_biodata_short'); ?>" label="LIST NPK" attr-required="#kode_pt" attr-coloumn="kode_pt" attr-table="no_npk#nama" attr-target="list_npk1">
                                                <i class="fa fa-chevron-down"></i>
                                            </button>
                                        </span>
                                    </div>
                                </div>
                            </div>
                            <div class="col-sm-9 col-md-9 col-lg-9 col-xs-9">
                                <div class="form-group">
                                    <label>&nbsp;</label>
                                    <input class="form-control" id="nama_npk1" name="nama_npk1" value="<?php if(isset($nama1)){ echo $nama1; }?>" placeholder="Nama" readonly="readonly">
                                </div>
                            </div>
                        </div>
                        <div class="separator">&nbsp;</div>
                        <div class="row">
                            <div class="col-sm-12 col-md-12 col-lg-12 col-xs-12">
                                <div class="form-group">
                                    <label>Nomor Transaksi</label>
                                    <div class="input-group custom-search-form">
                                        <input class="form-control" id="kode_transaksi" name="kode_transaksi" readonly="readonly">
                                        <span class="input-group-btn">
                                            <button <?php echo $disabled; ?> id="btn-sk" class="btn btn-default btn-modal" type="button" url="<?php echo site_url('payroll/list_perjalanan_dinas'); ?>" label="LIST PERJALANAN DINAS" attr-table="no_dl" attr-target="list_perjalanan_dinas">
                                                <i class="fa fa-chevron-down"></i>
                                            </button>
                                        </span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!--MID RIGHT COL-->
                    <div class="col-sm-6 col-md-6 col-lg-6 col-xs-6">
                        <div class="row">
                            <div class="col-sm-3 col-md-3 col-lg-3 col-xs-3">
                                <div class="form-group">
                                    <label>Item Dinas</label>
                                    <div class="input-group custom-search-form">
                                        <input class="form-control" id="kode_item" name="kode_item" readonly="readonly">
                                        <span class="input-group-btn">
                                            <button <?php echo $disabled; ?> id="btn-item" class="btn btn-default btn-modal" type="button" url="<?php echo site_url('payroll/list_itemdl'); ?>" label="LIST ITEM DINAS" attr-required="#kode_pt" attr-coloumn="kode_pt" attr-table="kode_kelompok#nama_kelompok" attr-target="list_item">
                                                <i class="fa fa-chevron-down"></i>
                                            </button>
                                        </span>
                                    </div>
                                </div>
                            </div>
                            <div class="col-sm-9 col-md-9 col-lg-9 col-xs-9">
                                <div class="form-group">
                                    <label>&nbsp;</label>
                                    <input class="form-control" id="nama_item" name="nama_item" readonly="readonly">
                                </div>
                            </div>
                        </div>
                        <div class="separator">&nbsp;</div>
                        <div class="row">
                            <div class="col-sm-3 col-md-3 col-lg-3 col-xs-3">
                                <div class="form-group">
                                    <label>NPK Atasan</label>
                                    <div class="input-group custom-search-form">
                                        <input class="form-control" id="kode_npk2" name="kode_npk2" readonly="readonly">
                                        <span class="input-group-btn">
                                            <button <?php echo $disabled; ?> id="btn-npk2" class="btn btn-default btn-modal" type="button" url="<?php echo site_url('payroll/get_biodata_short'); ?>" label="LIST NPK" attr-required="#kode_pt" attr-coloumn="kode_pt" attr-table="no_npk#nama" attr-target="list_npk2">
                                                <i class="fa fa-chevron-down"></i>
                                            </button>
                                        </span>
                                    </div>
                                </div>
                            </div>
                            <div class="col-sm-9 col-md-9 col-lg-9 col-xs-9">
                                <div class="form-group">
                                    <label>&nbsp;</label>
                                    <input class="form-control" id="nama_pelanggaran" name="nama_pelanggaran" value="<?php if(isset($nama_pelanggaran)){ echo $nama_pelanggaran; }?>" readonly="readonly">
                                </div>
                            </div>
                        </div>
                        <div class="separator">&nbsp;</div>
                        <div class="row">
                            <div class="col-sm-3 col-md-3 col-lg-3 col-xs-3">
                                <div class="form-group">
               
                                    <label>Bulan</label>
                                    <div class="input-group custom-search-form">
                                        <input class="form-control" id="bulan" name="bulan" readonly="readonly" value="<?php echo date('m'); ?>">
                                        <span class="input-group-btn">
                                            <button <?php echo $disabled; ?> id="btn-bulan" class="btn btn-default" type="button"  label="LIST BULAN"  attr-target="list_bulan">
                                                <i class="fa fa-chevron-down"></i>
                                            </button>
                                        </span>
                                    </div>
                                </div>
                                </div>
                                <div class="col-sm-3 col-md-3 col-lg-3 col-xs-3">
                                <div class="form-group">
               
                                    <label>Tahun</label>
                                    <div class="input-group custom-search-form">
                                        <input class="form-control" id="tahun" name="tahun" readonly="readonly" value="<?php echo date('Y'); ?>">
                                        <span class="input-group-btn">
                                            <button <?php echo $disabled; ?> id="btn-tahun" class="btn btn-default" type="button"  label="LIST TAHUN"  attr-target="list_tahun">
                                                <i class="fa fa-chevron-down"></i>
                                            </button>
                                        </span>
                                    </div>
                                </div>
                                </div>
                            </div>
                       <!--      <div class="col-sm-3 col-md-3 col-lg-3 col-xs-3">
                                <div class="form-group">
                                    <label>&nbsp;</label>
                                    <input <?php echo $disabled; ?> id="periode2" name="periode2" class="form-control datetime centering" value="<?php echo date('d/m/Y'); ?>"/>
                                </div>
                            </div> -->
                        </div>
                        <div class="separator">&nbsp;</div>
                    </div>

                    
                    <div style="border:1px solid;overflow:hidden;display:none;">
                    <!--LEFT COL-->
                        <div class="separator">&nbsp;</div>
                        <div class="separator">&nbsp;</div>
                        <div class="col-sm-6 col-md-6 col-lg-6 col-xs-6">
                            <div class="row">
                                <div class="col-sm-2 col-md-3 col-lg-3 col-xs-3">
                                    <div class="form-group">
                                        <label>Direktorat</label>
                                        <div id="div_2">
                                            <div class="input-group custom-search-form">
                                                <input class="form-control" id="kode_kelompok1" name="kode_kelompok1" value="<?php if(isset($kode_kelompok1)){ echo $kode_kelompok1; } ?>" readonly="readonly">
                                                <span class="input-group-btn">
                                                    <span class="input-group-btn">
                                                        <button id="btn-direktorat" class="btn btn-default btn-modal" type="button" url="<?php echo site_url('payroll/list_kelompok_organisasi'); ?>" label="List Divisi" attr-required="#kode_pt" attr-coloumn="kode_pt" attr-table="kode_organisasi#nama_organisasi" attr-target="list_kelompok1" attr-param="kelompok_organisasi=1" >
                                                            <i class="fa fa-chevron-down"></i>
                                                        </button>
                                                    </span>
                                                </span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-sm-10 col-md-9 col-lg-9 col-xs-9">
                                    <label>&nbsp;</label>
                                    <div class="form-group">
                                        <input class="form-control n_need" readonly="readonly" id="nama_kelompok1" value="<?php if(isset($nama_kelompok1)){ echo $nama_kelompok1; } ?>">
                                    </div>
                                </div>
                            </div>
                            <div class="separator">&nbsp;</div>
                            <div class="row">
                                <div class="col-sm-2 col-md-3 col-lg-3 col-xs-3">
                                    <div class="form-group">
                                        <label>Divisi</label>
                                        <div id="div_3">
                                            <div class="input-group custom-search-form">
                                                <input class="form-control" id="kode_kelompok2" name="kode_kelompok2" value="<?php if(isset($kode_kelompok2)){ echo $kode_kelompok2; } ?>" readonly="readonly">
                                                <span class="input-group-btn">
                                                    <span class="input-group-btn">
                                                        <button id="btn-divisi" class="btn btn-default btn-modal" type="button" url="<?php echo site_url('payroll/list_kelompok_organisasi'); ?>" label="List Divisi" attr-required="#kode_pt" attr-coloumn="kode_pt" attr-table="kode_organisasi#nama_organisasi" attr-target="list_kelompok2" attr-param="kelompok_organisasi=2" >
                                                            <i class="fa fa-chevron-down"></i>
                                                        </button>
                                                    </span>
                                                </span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-sm-10 col-md-9 col-lg-9 col-xs-9">
                                    <label>&nbsp;</label>
                                    <div class="form-group">
                                        <input class="form-control n_need" readonly="readonly" id="nama_kelompok2" value="<?php if(isset($nama_kelompok2)){ echo $nama_kelompok2; } ?>">
                                    </div>
                                </div>
                            </div>
                            <div class="separator">&nbsp;</div>
                            <div class="row">
                                <div class="col-sm-12 col-md-12 col-lg-12 col-xs-12">
                                    <div class="form-group">
                                        <label>Jabatan</label>
                                        <div id="div_8">
                                            <div class="input-group custom-search-form">
                                                <input class="form-control" id="nama_jabatan" name="nama_jabatan" value="<?php if(isset($nama_jabatan)){ echo $nama_jabatan; } ?>" readonly="readonly">
                                                <span class="input-group-btn">
                                                    <button id="btn-jabatan" class="btn btn-default btn-modal" type="button" url="<?php echo site_url('payroll/list_jabatan'); ?>" label="List Jabatan" attr-required="#kode_pt" attr-coloumn="kode_pt" attr-table="nama_bag" attr-target="list_jabatan" >
                                                            <i class="fa fa-chevron-down"></i>
                                                    </button>
                                                </span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="separator">&nbsp;</div>
                        </div>
                        <!--RIGHT COL-->
                        <div class="col-sm-6 col-md-6 col-lg-6 col-xs-6">
                            
                            <div class="separator">&nbsp;</div>
                            <div class="row">
                                <div class="col-sm-2 col-md-3 col-lg-3 col-xs-3">
                                    <div class="form-group">
                                        <label>Departemen</label>
                                        <div id="div_4">
                                            <div class="input-group custom-search-form">
                                                <input class="form-control" id="kode_kelompok3" name="kode_kelompok3" value="<?php if(isset($kode_kelompok3)){ echo $kode_kelompok3; } ?>" readonly="readonly">
                                                <span class="input-group-btn">
                                                    <button id="btn-departemen" class="btn btn-default btn-modal" type="button" url="<?php echo site_url('payroll/list_kelompok_organisasi'); ?>" label="List Departemen" attr-required="#kode_pt" attr-coloumn="kode_pt" attr-table="kode_organisasi#nama_organisasi" attr-target="list_kelompok3" attr-param="kelompok_organisasi=3" >
                                                            <i class="fa fa-chevron-down"></i>
                                                    </button>
                                                </span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-sm-10 col-md-9 col-lg-9 col-xs-9">
                                    <label>&nbsp;</label>
                                    <div class="form-group">
                                        <input class="form-control n_need" readonly="readonly" id="nama_kelompok3" value="<?php if(isset($nama_kelompok3)){ echo $nama_kelompok3; } ?>">
                                    </div>
                                </div>
                            </div>
                            <div class="separator">&nbsp;</div>
                            <div class="row">
                                <div class="col-sm-2 col-md-3 col-lg-3 col-xs-3">
                                    <div class="form-group">
                                        <label>Bagian</label>
                                        <div id="div_5">
                                            <div class="input-group custom-search-form">
                                                <input class="form-control" id="kode_kelompok4" name="kode_kelompok4" value="<?php if(isset($kode_kelompok4)){ echo $kode_kelompok4; } ?>" readonly="readonly">
                                                <span class="input-group-btn">
                                                    <button id="btn-bag" class="btn btn-default btn-modal" type="button" url="<?php echo site_url('payroll/list_kelompok_organisasi'); ?>" label="List Bagian" attr-required="#kode_pt" attr-coloumn="kode_pt" attr-table="kode_organisasi#nama_organisasi" attr-target="list_kelompok4" attr-param="kelompok_organisasi=4" >
                                                            <i class="fa fa-chevron-down"></i>
                                                    </button>
                                                </span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-sm-10 col-md-9 col-lg-9 col-xs-9">
                                    <label>&nbsp;</label>
                                    <div class="form-group">
                                        <input class="form-control n_need" readonly="readonly" id="nama_kelompok4" value="<?php if(isset($nama_kelompok4)){ echo $nama_kelompok4; } ?>">
                                    </div>
                                </div>
                            </div>
                            <div class="separator">&nbsp;</div>
                        </div>
                        <div class="separator">&nbsp;</div>
                    </div>
                    

                    <!--MID COL-->
                    <div class="col-sm-6 col-md-6 col-lg-6 col-xs-6">
                        
                    </div>
                </div>
            </div>
            <div class="row">&nbsp;</div>
            <div class="row">&nbsp;</div>
            <div class="row button-container">
                <div class="col-sm-9 col-md-8 col-lg-9 col-xs-9">
                    <button id="btn-submit1" name="tipe" value="report#1" type="button" class="report-modal btn btn-primary" title="Cetak Ke Layar" ><p class="fa fa-file-text" style="margin:0 0 0px;"></p></button>
                    <button id="btn-submit2" name="tipe" value="report#2" type="button" class="report-modal btn btn-primary" title="Cetak Ke Layar" ><p class="fa fa-file-text" style="margin:0 0 0px;"></p></button>
                    <button id="btn-submit3" name="tipe" value="report#3" type="button" class="report-modal btn btn-primary" title="Cetak Ke Layar" ><p class="fa fa-file-text" style="margin:0 0 0px;"></p></button>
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