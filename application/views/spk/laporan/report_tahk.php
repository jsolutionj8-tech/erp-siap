<script src="<?php echo base_url();?>js/popup_spk.js"></script>
<script>
$(document).ready(function() {
    loadDelimiter();
    $(document).on('change',"input[id^='input-site-id']" ,function() {
        var val = $(this).val();
        if (val ==''){
            $("#input-site-name").val('');
        }
    });

});
</script>

<!-- untuk commit -->
<!-- Page-Level Demo Scripts - Notifications - Use for reference -->
<h1 class="page-header">Transaksi Aktivitas Harian Kontraktor</h1>
<h5><a href="<?php echo site_url('spk');?>">SPK</a> / Transaksi Aktivitas Harian Kontraktor</h5>
<div class="panel panel-default">
    <div class="panel-heading">
        <div class="row">
            <div class="col-sm-12 col-md-12 col-lg-12 col-xs-12">
                <div class="form-inline">
                    <center>
                        <label style="font-size:24px;" class="header-label">Transaksi Aktivitas Harian Kontraktor</label>
                    </center>
                </div>
            </div>
        </div>
    </div>
    <div class="panel-body">
        <div class="backdrop"></div><div class="modals"><img src="<?php echo base_url();?>/img/loading.gif" alt="" title="" /></div>
        <form role="form" method="POST" action="<?php echo site_url('spk/cetak_rpt_tahk'); ?>"  method="POST" class='report_form' target="_blank">
            <!--##-->
            <input id="modul" value="spk:laporan_spk" style="display:none;"/>
            <input name="is_report" value="yes" style="display:none;"/>
            <!--##-->
            <div class="row-fluid">
                <!--TOP COL-->
                <div class="col-sm-12 col-md-12 col-lg-12 col-xs-12">
                    <div class="row">
                        <div class="col-sm-2 col-md-3 col-lg-2 col-xs-2">
                            <label>PT / SITE</label>
                            <div class="input-group custom-search-form">
                                <input class="form-control"  id="input-site-id" name="input-site-id" style="background-color:white !important;">
                                <span class="input-group-btn">
                                    <button id="btn-site" class="btn btn-default" url="<?php echo site_url("payroll/getSiteList"); ?>" type="button">
                                        <i class="fa fa-chevron-down"></i>
                                    </button>
                                </span>
                            </div>
                        </div>
                        <div class="col-sm-10 col-md-9 col-lg-10 col-xs-10">
                            <label>&nbsp;</label>
                            <div class="form-group">
                                <input class="form-control" readonly="readonly" id="input-site-name">
                            </div>
                        </div>
                    </div>

                </div>
                <!--LEFT COL-->
                <div class="col-sm-6 col-md-6 col-lg-6 col-xs-6">
                    <div class="separator">&nbsp;</div>
                    <div class="row">
                        <div class="col-sm-11 col-md-10 col-lg-11 col-xs-11">
                            <label>No TAHK</label>
                            <div class="input-group custom-search-form">
                                <input class="form-control" id="tahk-id" name="tahk-id">
                                <span class="input-group-btn">
                                    <button id="btn-tahk" url="<?php echo site_url("spk/load_tahk"); ?>" class="btn btn-default" type="button">
                                        <i class="fa fa-chevron-down"></i>
                                    </button>
                                </span>
                            </div>
                        </div>
                    </div>
                    <div class="separator">&nbsp;</div>
                    <div class="row">
                        <div class="col-sm-11 col-md-10 col-lg-11 col-xs-11">
                            <label>No Kontrak</label>
                            <div class="input-group custom-search-form">
                                <input class="form-control" id="input-spk-id" name="spk-id">
                                <span class="input-group-btn">
                                    <button id="btn-spk" class="btn btn-default" type="button" url="<?php echo site_url("spk/load_spk"); ?>" report="true">
                                        <i class="fa fa-chevron-down"></i>
                                    </button>
                                </span>
                            </div>
                        </div>
                    </div>
                    <div class="separator">&nbsp;</div>
                    <div class="row">
                        <div class="col-sm-4 col-md-6 col-lg-4 col-xs-4">
                            <label>Kode Kontraktor</label>
                            <div class="input-group custom-search-form">
                                <input class="form-control" id="input-kode-kontraktor" name="kontraktor-id" value="">
                                <span class="input-group-btn">
                                    <button id="btn-kode-kontraktor" class="btn btn-default" url="<?php echo site_url("spk/load_master_kontraktor"); ?>" type="button">
                                        <i class="fa fa-chevron-down"></i>
                                    </button>
                                </span>
                            </div>
                        </div>
                        <div class="col-sm-8 col-md-6 col-lg-8 col-xs-8">
                            <label>&nbsp;</label>
                            <div class="form-group">
                                <input class="form-control" readonly="readonly" id="input-nama-kontraktor">
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-sm-4 col-md-6 col-lg-4 col-xs-4">
                            <label>Detail Pekerjaan</label>
                            <div class="input-group custom-search-form">
                                <input class="form-control" id="pekerjaan-id" name="pekerjaan-id" value="">
                                <span class="input-group-btn">
                                    <button id="btn-kode-aktv" class="btn btn-default" type="button" url="<?php echo site_url("accounting/list_aktivitas"); ?>">
                                        <i class="fa fa-chevron-down"></i>
                                    </button>
                                </span>
                            </div>
                        </div>
                        <div class="col-sm-8 col-md-6 col-lg-8 col-xs-8">
                            <label>&nbsp;</label>
                            <div class="form-group">
                                <input class="form-control" readonly="readonly" id="pekerjaan-name">
                            </div>
                        </div>
                    </div>  
                    <div class="row">
                        <div class="col-sm-12 col-md-12 col-lg-12 col-xs-12">
                            <label>Lokasi Pekerjaan</label>
                            <div class="form-group">
                                <input class="form-control" id="input-lokasi-pekerjaan" name="lokasi_pekerjaan">
                            </div>
                        </div>
                    </div>
                </div>
                <!--RIGHT COL-->
                <div class="col-sm-6 col-md-6 col-lg-6 col-xs-6">
                    <div class="separator">&nbsp;</div>
                    <div class="row">
                        <div class="col-sm-4 col-md-4 col-lg-4 col-xs-4">
                            <label>Deptartment</label>
                            <div class="input-group custom-search-form">
                                <input class="form-control" id="input-dept" name="dept-id" >
                                <span class="input-group-btn">
                                    <button id="btn-dept" class="btn btn-default" url="<?php echo site_url("accounting/list_dept"); ?>" type="button">
                                        <i class="fa fa-chevron-down"></i>
                                    </button>
                                </span>
                            </div>
                        </div>
                        <div class="col-sm-4 col-md-4 col-lg-4 col-xs-4">
                            <label>&nbsp;</label>
                            <div class="form-group">
                                <input class="form-control" readonly="readonly" id="input-nama-dept" >
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-sm-4 col-md-6 col-lg-4 col-xs-4">
                            <label>Periode TAHK.</label>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-sm-4 col-md-5 col-lg-4 col-xs-4">
                            <input id="date1" name="date1" class="form-control date" value="<?php echo date('01/m/Y'); ?>"/>
                        </div>
                        <div class="col-sm-1 col-md-2 col-lg-1 col-xs-1" style="padding-top:5px;">
                            <label>s.d</label>
                        </div>
                        <div class="col-sm-4 col-md-5 col-lg-4 col-xs-4">
                            <input id="date2" name="date2" class="form-control date" value="<?php echo date('d/m/Y'); ?>"/>
                        </div>
                    </div>
                  <!--   <div class="row">
                        <div class="col-sm-4 col-md-6 col-lg-4 col-xs-4">
                            <label>Periode Kontrak.</label>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-sm-4 col-md-5 col-lg-4 col-xs-4">
                            <input id="date3" name="date3" class="form-control date" value="<?php echo date('01/m/Y'); ?>"/>
                        </div>
                        <div class="col-sm-1 col-md-2 col-lg-1 col-xs-1" style="padding-top:5px;">
                            <label>s.d</label>
                        </div>
                        <div class="col-sm-4 col-md-5 col-lg-4 col-xs-4">
                            <input id="date4" name="date4" class="form-control date" value="<?php echo date('d/m/Y'); ?>"/>
                        </div>
                    </div> -->
                    <div class="separator">&nbsp;</div>
                    <div class="pembungkus" style="margin-top:15px;">
                        <div class="row">
                            <div class="col-sm-12 col-md-12 col-lg-12 col-xs-12">
                                <div class="form-inline pembungkus-lokasi" style="float:left;">
                                    <label>Status Kontrak &nbsp;&nbsp;&nbsp;&nbsp;: </label>
                                    <div class="form-group">
                                        <label class="radio-inline">
                                            <input type="radio" name="statuskontrak" id="optionStatus1" value="1" checked="checked">Belum Selesai
                                        </label>
                                        <label class="radio-inline">
                                            <input type="radio" name="statuskontrak" id="optionStatus2" value="2">Sudah Selesai
                                        </label>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>   
                    <div class="row">
                        <div class="separator">&nbsp;</div>
                        <div class="col-sm-4 col-md-4 col-lg-4 col-xs-4">
                            <label>Status Bayar</label>
                            <div class="input-group custom-search-form">
                                <input class="form-control" id="stsbayar-id" name="stsbayar">
                                <span class="input-group-btn">
                                    <button id="btn-stsbayar" class="btn btn-default" type="button">
                                        <i class="fa fa-chevron-down"></i>
                                    </button>
                                </span>
                            </div>
                        </div>
                    </div>                 
                </div>
                <!--RIGHT COL-->
                <div class="col-sm-12 col-md-12 col-lg-12 col-xs-12">
                    <div class="separator">&nbsp;</div>
                    <div class="row">
                            <div class="col-md-6">
                                <button id="btn-submit1" name="aksi" value="1" type="button" class="btn btn-primary report-modal" title="Cetak ke layar rekap data TAHK" ><p class="fa fa-file-text" style="margin:0 0 0px;"></p></button>
                                <button id="btn-submit1" name="aksi" value="2" type="button" class="btn btn-primary report-modal" title="Cetak ke layar data TAHK" ><p class="fa fa-file-text" style="margin:0 0 0px;"></p></button>
                                <button id="btn-submit1" name="aksi" value="3" type="button" class="btn btn-primary report-modal" title="Cetak ke TAHK" ><p class="fa fa-file-text" style="margin:0 0 0px;"></p></button>
                            </div>
                    </div>             
                </div>
            </div>
        </form>         
    </div>
</div>

<!-- Modal -->
<div class="modal fade" id="global-modal" tabindex="-1" role="dialog" aria-labelledby="global-modal-label" aria-hidden="true">
    <div class="modal-dialog">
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