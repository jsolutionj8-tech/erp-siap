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
            if (typeof row[3] !== "undefined" && row[2] != "") {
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
        }else if(modal == 'list_status'){
            if (typeof row[0] !== "undefined") {
                $('#kode_status').val($.trim(row[0]));
                $('#nama_status').val($.trim(row[1]));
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
//end//
});
</script>
<h1 class="page-header">Laporan Training</h1>
<h5><a href="<?php echo site_url('payroll');?>">Payroll</a> / Laporan Training</h5>
<div class="panel panel-default">
    <div class="panel-heading header-container">
        <div class="row">
            <div class="col-sm-12 col-md-12 col-lg-12 col-xs-12">
                <div class="form-inline">
                    <center>
                        <label style="font-size:24px;" class="header-label">Laporan Training</label>
                    </center>
                </div>
            </div>
        </div>
    </div>
    <div class="panel-body">
        <div class="backdrop"></div><div class="modals"><img src="<?php echo base_url();?>/img/loading.gif" alt="" title="" /></div>
        <form role="form" method="POST" action="<?php echo site_url('payroll/cetak_training_karyawan'); ?>"  method="POST" target="_blank" class="report_form">
            <!--##-->
            <div id="top-modul">
                <input id="h_flag" value="<?php if(isset($h_flag)){ echo $h_flag; }else{ echo '1'; }?>" style="display:none;"/>
                <input id="u_delete" style="display:none;" value="<?php echo site_url("payroll/trans_surat_peringatan"); ?>">
                <input id="user" style="display:none;" value="<?php echo $this->session->userdata['logged_in']['iduser']; ?>">
                <input id="month" style="display:none;" value="<?php echo date("m"); ?>">
                <input id="year" style="display:none;" value="<?php echo  date("Y"); ?>">
                <input name="modul" style="display:none;" value="report#2">
            </div>
            <!--##-->  
            <div class="row-fluid">
                <div id="head-modul">
                    
                    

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
                                    <label>Jabatan</label>
                                    <div id="div_2">
                                        <div class="input-group custom-search-form">
                                            <input class="form-control" id="kode_kelompok2" name="kode_kelompok2" value="<?php if(isset($kode_kelompok2)){ echo $kode_kelompok2; } ?>" readonly="readonly">
                                            <span class="input-group-btn">
                                                <span class="input-group-btn">
                                                    <button id="btn-direktorat" class="btn btn-default btn-modal" type="button" url="<?php echo site_url('payroll/list_kelompok_organisasi'); ?>" label="List Divisi" attr-required="#kode_pt" attr-coloumn="kode_pt" attr-table="kode_organisasi#nama_organisasi" attr-target="list_kelompok2" attr-param="kelompok_organisasi=6" >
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
                    </div>
                    <!--MID RIGHT COL-->
                    <div class="col-sm-6 col-md-6 col-lg-6 col-xs-6">
                        <div class="row">
                            <div class="col-sm-2 col-md-3 col-lg-3 col-xs-3">
                                <div class="form-group">
                                    <label>Status</label>
                                    <div id="div_6">
                                        <div class="input-group custom-search-form">
                                            <input class="form-control" id="kode_status" name="kode_status" value="<?php if(isset($kode_status)){ echo $kode_status; } ?>" readonly="readonly">
                                            <span class="input-group-btn">
                                                <button id="btn-status" class="btn btn-default" type="button">
                                                    <i class="fa fa-chevron-down"></i>
                                                </button>
                                            </span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-sm-6 col-md-6 col-lg-6 col-xs-6">
                                <label>&nbsp;</label>
                                <div class="form-group">
                                    <input class="form-control n_need" readonly="readonly" id="nama_status" value="<?php if(isset($nama_status)){ echo $nama_status; } ?>">
                                </div>
                            </div>
                        </div>
                        <div class="separator">&nbsp;</div>
                        <div class="row">
                            <div class="col-sm-2 col-md-3 col-lg-3 col-xs-3">
                                <div class="form-group">
                                    <label>Kode Training</label>
                                    <div id="div_4">
                                        <div class="input-group custom-search-form">
                                            <input class="form-control" id="kode_training" name="kode_training" value="<?php if(isset($kode_training)){ echo $kode_training; } ?>" readonly="readonly">
                                            <span class="input-group-btn">
                                                <button id="btn-training" class="btn btn-default btn-modal" type="button" url="<?php echo site_url('payroll/list_jenis_training'); ?>" label="List Departemen" attr-required="#kode_pt" attr-coloumn="kode_pt" attr-table="kode_training#nama_training" attr-target="list_training">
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
                                    <input class="form-control n_need" readonly="readonly" id="nama_training" value="<?php if(isset($nama_training)){ echo $nama_training; } ?>">
                                </div>
                            </div>
                        </div>
                        
                        <div class="separator">&nbsp;</div>
                        <div class="row">
                            <div class="col-sm-3 col-md-3 col-lg-3 col-xs-3">
                                <div class="form-group">
                                    <label>Periode</label>
                                    <input <?php echo $disabled; ?> id="periode1" name="periode1" class="centering form-control datetime"/>
                                </div>
                            </div>
                            <div class="col-sm-3 col-md-3 col-lg-3 col-xs-3">
                                <div class="form-group">
                                    <label>&nbsp;</label>
                                    <input <?php echo $disabled; ?> id="periode2" name="periode2" class="centering form-control datetime"/>
                                </div>
                            </div>
                        </div>
                        <div class="separator">&nbsp;</div>
                        <div class="row">
                            <div class="col-sm-2 col-md-3 col-lg-3 col-xs-3">
                                <div class="form-group">
                                    <label>s.d Jabatan</label>
                                    <div id="div_2">
                                        <div class="input-group custom-search-form">
                                            <input class="form-control" id="kode_kelompok3" name="kode_kelompok3" value="<?php if(isset($kode_kelompok3)){ echo $kode_kelompok3; } ?>" readonly="readonly">
                                            <span class="input-group-btn">
                                                <span class="input-group-btn">
                                                    <button id="btn-direktorat" class="btn btn-default btn-modal" type="button" url="<?php echo site_url('payroll/list_kelompok_organisasi'); ?>" label="List Divisi" attr-required="#kode_pt" attr-coloumn="kode_pt" attr-table="kode_organisasi#nama_organisasi" attr-target="list_kelompok3" attr-param="kelompok_organisasi=6" >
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
                                    <input class="form-control n_need" readonly="readonly" id="nama_kelompok3" value="<?php if(isset($nama_kelompok3)){ echo $nama_kelompok3; } ?>">
                                </div>
                            </div>
                        </div>

                    </div>
                </div>
            </div>
            <div class="row">&nbsp;</div>
            <div class="row">&nbsp;</div>
            <div class="row button-container">
                <div class="col-sm-9 col-md-8 col-lg-9 col-xs-9">
                    <button id="btn-submit1" name="tipe" value="1" type="button" class="report-modal btn btn-primary" title="Cetak Ke Layar" ><p class="fa fa-file-text" style="margin:0 0 0px;"></p></button>
                    <button id="btn-submit2" name="tipe" value="2" type="button" class="report-modal btn btn-primary" title="Cetak Ke Layar" ><p class="fa fa-file-text" style="margin:0 0 0px;"></p></button>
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