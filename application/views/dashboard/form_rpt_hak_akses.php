<script>
$(document).ready(function(){
    $(document).on('click', '#global-sel-id tr' ,function() {
        var row = $(this).find('td').map(function() {
           return $(this).text();
        }).get();
        var modal = $('#global-sel-id').attr('modal');
        if (modal == 'site_list') {
            if (typeof row[3] !== "undefined") {
                $('#kode_pt').val($.trim(row[0]));
                $('#nama_pt').val($.trim(row[1]));
                no_lokasi = $.trim(row[2]);
                $('#global-modal').modal('hide');
            }
        } else if(modal == 'lokasi_list') {
            if (typeof row[0] !== "undefined") {
                $('#input-dept-id').val($.trim(row[0]));
                $('#input-dept-name').val($.trim(row[1]));
                $('#global-modal').modal('hide');
            }
        } else if(modal.indexOf('npk_list') >= 0) {
            if (typeof row[0] !== "undefined") {
                var index = modal.replace('npk_list','');
                $('#kode-npk'+index).val($.trim(row[0]));
                $('#nama-npk'+index).val($.trim(row[1]));
                $('#global-modal').modal('hide');
            }
        } else if(modal.indexOf('jabatan_list') >= 0) {
            if (typeof row[0] !== "undefined") {
                var index = modal.replace('jabatan_list','');
                $('#input-kode-organisasi'+index).val($.trim(row[0]));
                $('#input-nama-organisasi'+index).val($.trim(row[1]));
                $('#global-modal').modal('hide');
            }
        } else if(modal.indexOf('modul_list') >= 0) {
            if (typeof row[0] !== "undefined") {
                var index = modal.replace('modul_list','');
                $('#nama_modul'+index).val($.trim(row[0]));
                $('#id_sub_modul'+index).val('');
                $('#nama_subm'+index).val('');
                $('#global-modal').modal('hide');
            }
        } else if(modal.indexOf('subm_list') >= 0) {
            if (typeof row[0] !== "undefined") {
                var index = modal.replace('subm_list','');
                $('#id_sub_modul'+index).val($.trim(row[1]));
                $('#nama_subm'+index).val($.trim(row[0]));
                $('#global-modal').modal('hide');
            }
        }
    });
});
</script>
<script src="<?php echo base_url();?>js/main/global_modal.js"></script>
<script src="<?php echo base_url();?>js/main/global_component.js"></script>
<script src="<?php echo base_url();?>js/main/global_proses.js"></script>
<h1 class="page-header">Grafik</h1>
<h5><a href="<?php echo site_url('dashboard');?>">Dashboard</a> / Hak Akses User</h5>
<div class="panel panel-default">
    <div class="panel-heading">
        <div class="row">
            <div class="col-sm-12 col-md-12 col-lg-12 col-xs-12">
                <div class="form-inline">
                    <center>
                        <label class="title">Laporan Pengguna Hak Akses</label>
                    </center>
                </div>
            </div>
        </div>
    </div>
    <div class="panel-body">
        <div class="backdrop"></div><div class="modals"><img src="<?php echo base_url();?>/img/loading.gif" alt="" title="" /></div>
        <form role="form" method="POST" action="<?php echo site_url('dashboard/cetak_rpt_hak_akses'); ?>"  method="POST" target="_blank" class="report_form">
            <div class="row-fluid">
                <!--TOP COL-->
                <div class="col-sm-12 col-md-12 col-lg-12 col-xs-12">
                    <div class="row">
                        <div class="col-sm-4 col-md-4 col-lg-2 col-xs-4">
                            <label>PT / SITE</label>
                            <div class="input-group custom-search-form">
                                <input class="form-control" id="kode_pt" name="kode_pt">
                                <span class="input-group-btn">
                                    <button id="btn-site" class="btn btn-default btn-modal" type="button" url="<?php echo site_url('accounting/list_site'); ?>" label="PT/SITE" attr-option="1" attr-table="kode_pt#no_lokasi#area#nama_pt#option_level" attr-hidden="no_lokasi#option_level" attr-target="site_list" >
                                        <i class="fa fa-chevron-down"></i>
                                    </button>
                                </span>
                            </div>
                        </div>
                        <div class="col-sm-8 col-md-8 col-lg-6 col-xs-8">
                            <label>&nbsp;</label>
                            <div class="form-group">
                                <input class="form-control" readonly="readonly" id="nama_pt" style="cursor:none !important; background-color:white !important;">
                            </div>
                        </div>
                    </div>
                    <div class="separator">&nbsp;</div>
                    <div class="row">
                        <div class="col-sm-4 col-md-4 col-lg-2 col-xs-4">
                            <div class="form-group">
                                <label>DEPARTEMEN</label>
                                    <div class="input-group custom-search-form">
                                    <input class="form-control" id="input-dept-id" name="dept_id" style="cursor:pointer !important;background-color:white !important;">                    
                                    <span class="input-group-btn ">
                                        <button id="btn-dept" class="btn btn-default btn-modal" type="button" url="<?php echo site_url('setup/list_lokasi'); ?>" label="DEPARTEMEN" attr-table="kode_lokasi#nama_lokasi" attr-target="lokasi_list">
                                            <i class="fa fa-chevron-down"></i>
                                        </button>
                                    </span>
                                </div>
                            </div>
                        </div>
                         <div class="col-sm-8 col-md-8 col-lg-4 col-xs-8">
                            <div class="form-group">
                                <label>&nbsp</label>
                                    <input class="form-control" readonly="readonly" id="input-dept-name" style="cursor:none !important; background-color:white !important;" >
                            </div>
                         </div>    
                    </div>
                    <div class="separator">&nbsp;</div>
                    <div class="row">
                        <div class="col-sm-4 col-md-4 col-lg-2 col-xs-4">
                            <div class="form-group">
                                <label>JABATAN</label>
                                    <div class="input-group custom-search-form">
                                    <input class="form-control" id="input-kode-organisasi" name="kode_organisasi" style="cursor:pointer !important;background-color:white !important;">                    
                                    <span class="input-group-btn ">
                                        <button id="btn-jab" class="btn btn-default btn-modal" type="button" url="<?php echo site_url('setup/list_jabatan'); ?>" label="JABATAN" attr-table="kode_organisasi#nama_organisasi" attr-target="jabatan_list">
                                            <i class="fa fa-chevron-down"></i>
                                        </button>
                                    </span>
                                </div>
                            </div>
                        </div>
                         <div class="col-sm-8 col-md-8 col-lg-4 col-xs-8">
                            <div class="form-group">
                                <label>&nbsp</label>
                                    <input class="form-control" readonly="readonly" id="input-nama-organisasi" style="cursor:none !important; background-color:white !important;" >
                            </div>
                         </div>    
                    </div>
                    <div class="separator">&nbsp;</div>
                    <div class="row">
                        <div class="col-sm-4 col-md-4 col-lg-2 col-xs-4">
                            <div class="form-group">
                                <label>NPK</label>
                                <div class="input-group custom-search-form">
                                    <input class="form-control" id="kode-npk" name="kode_npk" value="">
                                    <span class="input-group-btn">
                                        <button id="btn-npk" class="btn btn-default btn-modal" type="button" url="<?php echo site_url('payroll/get_bio_jabatan'); ?>" label="LIST NPK" attr-required="#kode_pt,#input-kode-organisasi" attr-coloumn="kode_pt" attr-table="no_npk#nama#nama_organisasi" attr-target="npk_list" attr-param="util_auth=1">
                                            <i class="fa fa-chevron-down"></i>
                                        </button>
                                    </span>
                                </div>
                            </div>
                        </div>
                         <div class="col-sm-8 col-md-8 col-lg-4 col-xs-8">
                            <div class="form-group">
                                <label>&nbsp</label>
                                    <input class="form-control" id="nama-npk" readonly="readonly" style="cursor:none !important; background-color:white !important;">
                            </div>
                         </div>    
                    </div>
                    <div class="separator">&nbsp;</div>
                    <div class="row">
                        <div class="col-sm-4 col-md-4 col-lg-2 col-xs-4">
                            <div class="form-group">
                                <label>MODUL</label>
                                    <div class="input-group custom-search-form">
                                    <input class="form-control" id="nama_modul" name="nama_modul" style="cursor:pointer !important;background-color:white !important;">                    
                                    <span class="input-group-btn ">
                                        <button id="btn-modul" class="btn btn-default btn-modal" type="button" url="<?php echo site_url('setup/list_modul'); ?>" label="MODUL" attr-table="nama_modul" attr-target="modul_list">
                                            <i class="fa fa-chevron-down"></i>
                                        </button>
                                    </span>
                                </div>
                            </div>
                        </div>
                        <div class="col-sm-8 col-md-8 col-lg-2 col-xs-8">
                            <div class="form-group">
                                <label>SUB MODUL</label>
                                    <div class="input-group custom-search-form">
                                    <input class="form-control" id="id_sub_modul" name="id_sub_modul" style="cursor:pointer !important;background-color:white !important;">                    
                                    <span class="input-group-btn ">
                                        <button id="btn-sub-modul" class="btn btn-default btn-modal" type="button" url="<?php echo site_url('setup/list_sub_modul'); ?>" label="SUB MODUL" attr-required="#nama_modul" attr-table="inisial#nama" attr-hidden="inisial" attr-target="subm_list">
                                            <i class="fa fa-chevron-down"></i>
                                        </button>
                                    </span>   
                                </div>
                            </div>    
                        </div>
                        <div class="col-sm-8 col-md-8 col-lg-4 col-xs-8">
                            <div class="form-group">
                                <label>&nbsp</label>
                                    <input class="form-control" id="nama_subm" readonly="readonly" style="cursor:none !important; background-color:white !important;">        
                            </div>
                         </div>
                </div>
            </div>
            <div class="row">&nbsp;</div>
            <div class="row">&nbsp;</div>
            <div style="padding-left:15px;">
                <div class="row">
                    <div class="col-md-6">
                        <button id="btn-submit1" name="tipe" value="1" type="button" class="report-modal btn btn-primary" title="Detail Hak Akses User" ><p class="fa fa-file-text" style="margin:0 0 0px;"></p></button>
                        <button id="btn-submit2" name="tipe" value="2" type="button" class="report-modal btn btn-primary" title="Rekap Hak Akses User Per Modul" ><p class="fa fa-file-text" style="margin:0 0 0px;"></p></button>
                    </div>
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
                    <table  class="table table-hover" id="global-sel-id" modal="">
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- /.modal -->