<script>
$(document).ready(function() {
    $("#input-periode1").mask("99/99/9999",{placeholder:"dd/mm/yyyy"});
    $("#input-periode2").mask("99/99/9999",{placeholder:"dd/mm/yyyy"});   
});

</script>
 <script type="text/javascript" src="<?php echo base_url();?>js/popup_sales.js"></script>
<h1 class="page-header">Report Slip Pengantar Buah</h1>
<h5><a href="<?php echo site_url('sales');?>">Sales</a> / Report Slip Pengantar Buah</h5>
<div class="panel panel-default">
    <div class="panel-heading">
        <div class="row">
            <div class="col-sm-12 col-md-12 col-lg-12 col-xs-12">
                <div class="form-inline">
                    <center>
                        <label style="font-size:24px;">Report Slip Pengantar Buah</label>
                        <div class="form-group">
                            <div id="blok-key" class="col-sm-2 col-md-2 col-lg-2 col-xs-2" style="display:none;">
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
        <form role="form" method="POST" action="<?php echo site_url('sales/cetak_spb'); ?>"  method="POST" target="_blank" class="report_form">
            <div class="row-fluid">
                <!--TOP COL-->
                <div class="col-sm-12 col-md-12 col-lg-12 col-xs-12">
                    <div class="separator">&nbsp;</div>
                    <div class="row">
                        <div class="col-sm-2 col-md-3 col-lg-2 col-xs-2">
                            <label>PT / SITE</label>
                            <div class="input-group custom-search-form">
                                <input class="form-control" id="input-site-id" name="site-id" style="background-color:white !important;">
                                <span class="input-group-btn">
                                    <button id="btn-site" class="btn btn-default" type="button" url="<?php echo site_url("payroll/getSiteList"); ?>">
                                        <i class="fa fa-chevron-down"></i>
                                    </button>
                                </span>
                            </div>
                        </div>
                        <div class="col-sm-10 col-md-9 col-lg-10 col-xs-10">
                            <label>&nbsp;</label>
                            <div class="form-group">
                                <input type="text" class="form-control" id="input-site-name" style="cursor:none !important; background-color:white !important;">
                            </div>
                        </div>
                    </div>
                    <div class="separator">&nbsp;</div>
                </div>
                <!--LEFT COL-->
                <div class="col-sm-6 col-md-6 col-lg-6 col-xs-6">
                    <div class="row">
                        <div class="col-sm-12 col-md-12 col-lg-6 col-xs-12">
                            <label>Jenis Produk.</label>
                            <?php $tb_produk = $this->db->get('sales.master_produk'); ?>
                            <select class="form-control" name="kode_barang" style="height:35px">
                              <?php
                                foreach ($tb_produk->result() as $row) {
                                    $selected = '';
                                    if($row->kode_produk == $value->jenis_barang) {
                                      $selected = 'selected="selected"';
                                    }
                                    echo '<option style="height:150px" value="' . $row->kode_produk . '"'.$selected.'> ' . $row->inisial . ' </option>';
                                }
                              ?>
                            </select>
                        </div>
                    </div>
                    <div class="separator">&nbsp;</div>
                    <div class="row">
                        <div class="col-sm-12 col-md-12 col-lg-12 col-xs-12">
                            <label>Nomor DO.</label>
                            <div class="input-group custom-search-form">
                                <input id="input-do-id" name="no_do" class="form-control"  style="background-color:white !important;">
                                <span class="input-group-btn">
                                    <button id="btn-do" class="btn btn-default" type="button" url="<?php echo site_url("sales/get_list_do"); ?>">
                                        <i class="fa fa-chevron-down"></i>
                                    </button>
                                </span>
                            </div>
                        </div>
                    </div>
                    <div class="separator">&nbsp;</div>
                    <div class="row">
                        <div class="col-sm-12 col-md-12 col-lg-12 col-xs-12">
                            <label>Nomor SPB.</label>
                            <div class="input-group custom-search-form">
                                <input id="input-spb-id" name="no_sj" class="form-control"  style="background-color:white !important;">
                                <span class="input-group-btn">
                                    <button id="btn-spb" class="btn btn-default" type="button" url="<?php echo site_url("sales/get_list_spb"); ?>">
                                        <i class="fa fa-chevron-down"></i>
                                    </button>
                                </span>
                            </div>
                        </div>
                    </div>
                    <div class="separator">&nbsp;</div>
                    <div class="row">
                        <div class="col-sm-4 col-md-5 col-lg-4 col-xs-4">
                            <label>Periode SPB.</label>
                            <input id="input-periode1" name="tgl_sj1" class="form-control" value="01/01/2006"/>
                        </div>
                        <div class="col-sm-1 col-md-2 col-lg-1 col-xs-2" style="padding-top:25px;">
                            <label>&nbsp;</label>
                            <label>s.d</label>
                        </div>
                        <div class="col-sm-4 col-md-5 col-lg-4 col-xs-4">
                            <label>&nbsp;</label>
                            <input id="input-periode2" name="tgl_sj2" class="form-control" value="<?php if(isset($date)){ echo $date; }else{ echo date('d/m/Y'); }?>"/>
                        </div>
                    </div>
                    <div class="separator">&nbsp;</div>
                    <div class="pembungkus" style="margin-top:15px;">
                        <div class="row">
                            <div class="col-sm-12 col-md-12 col-lg-12 col-xs-12">
                                <div class="form-inline pembungkus-lokasi" style="float:left;">
                                    <label>Status Terima &nbsp;&nbsp;&nbsp;&nbsp;: </label>
                                    <div class="form-group">
                                        <label class="radio-inline">
                                            <input type="radio" name="status_terima" id="optionStatus1" value="1" >Belum Diterima
                                        </label>
                                        <label class="radio-inline">
                                            <input type="radio" name="status_terima" id="optionStatus2" value="2">Sudah Diterima
                                        </label>
                                        <label class="radio-inline">
                                            <input type="radio" name="status_terima" id="optionStatus3" value="3" checked="checked">Semua
                                        </label>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="row">&nbsp;</div>
            <div class="row">&nbsp;</div>
            <div style="padding-left:15px;">
                <div class="row">
                    <div class="col-sm-6 col-md-6 col-lg-6 col-xs-6">
                        <button id="btn-submit1" name="aksi" value="1" type="button" class="btn btn-primary report-modal" title="sal_rpt3.1" ><p class="fa fa-file-text" style="margin:0 0 0px;"></p></button>
                        <button id="btn-submit2" name="aksi" value="2" type="button" class="btn btn-primary report-modal" style="margin-left:5px;" title="sal_rpt3.2"><p class="fa fa-file-text" style="margin:0 0 0px;"></p></button>
                      
                    </div>
                </div>
            </div>
                <!--
                <button id="btn-remove-row" type="button" class="btn btn-primary btn-sm" data-toggle="tooltip" data-placement="top" title="Hapus Baris">
                    <p class="fa fa-minus" style="margin:0 0 0px;"></p>
                </button>
                --> 
                <!--<button type="button" class="btn btn-primary btn-sm" ><p class="fa fa-print" style="margin:0 0 0px;"></p></button>-->
                <!--<button id="reset" type="reset" class="btn btn-danger" style="width:100px; margin-left:50%;">&nbsp;Reset </button>-->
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