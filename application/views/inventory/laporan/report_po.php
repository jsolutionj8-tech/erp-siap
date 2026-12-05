<script>
$(document).ready(function() {
    $("#input-periode1").mask("99/99/9999",{placeholder:"dd/mm/yyyy"});
    $("#input-periode2").mask("99/99/9999",{placeholder:"dd/mm/yyyy"});
    $(document).on('change',"input[id^='input-site-id']" ,function() {
        var val = $(this).val();
        if (val ==''){
            $("#input-site-name").val('');
        }
    });

    $(document).on('change',"input[id^='input-barcodepo-id']" ,function() {
        var val = $(this).val();
        if (val ==''){
            $("#input-barcodepo-name").val('');
        }
    });
});
</script>
 <script type="text/javascript" src="<?php echo base_url();?>js/popup_inventory.js"></script>
<h1 class="page-header">Report Purchase Order</h1>
<h5><a href="<?php echo site_url('inventory');?>">Inventory</a> / Report Purchase Order</h5>
<div class="panel panel-default">
    <div class="panel-heading">
        <div class="row">
            <div class="col-md-12">
                <div class="form-inline">
                    <center>
                        <label style="font-size:24px;">Report Purchase Order</label>
                        <div class="form-group">
                            <div id="blok-key" class="col-md-2" style="display:none;">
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
        <form role="form" method="POST" action="<?php echo site_url('inventory/cetak_rpt_po'); ?>"  method="POST" class="report_form" target="_blank">
            <div class="row-fluid">
                <!--LEFT COL-->
                <div class="col-md-12">
                    <div class="separator">&nbsp;</div>
                    <div class="row">
                        <div class="col-lg-2 col-md-3">
                            <label>PT / SITE</label>
                            <div class="input-group custom-search-form">
                                <input class="form-control" id="input-site-id"  name="site-id" style="background-color:white !important;">
                                <span class="input-group-btn">
                                    <button id="btn-site" class="btn btn-default" type="button" url="<?php echo site_url("payroll/getSiteList"); ?>">
                                        <i class="fa fa-chevron-down"></i>
                                    </button>
                                </span>
                            </div>
                        </div>
                        <div class="col-lg-4 col-md-5">
                            <label>&nbsp;</label>
                            <div class="form-group">
                                <input class="form-control" readonly="readonly" id="input-site-name" style="cursor:none !important; background-color:white !important;">
                            </div>
                        </div>                        
                    </div>
                    <div class="separator">&nbsp;</div>
                    <div class="row">
                        <div class="col-lg-2 col-md-3">
                            <div class="form-group">
                                <div class="panel panel-default">
                                    <div class="panel-heading">
                                        Lokasi
                                    </div>
                                    <div class="panel-body">
                                        <div class="form-group">
                                            <label class="radio-inline">
                                                <input type="radio" class="radio heading" name="optionlokasi" id="optionlokasi1" value="1" > HO
                                            </label>
                                            <label class="radio-inline">
                                                <input type="radio" class="radio heading" name="optionlokasi" id="optionlokasi2" value="2" >Site
                                            </label>
                                        </div>
                                    </div>
                                </div>                           
                            </div>
                        </div>
                        <div class="col-lg-3 col-md-4">
                            <div class="form-group">
                                <div class="panel panel-default">
                                    <div class="panel-heading">
                                        Status BBM
                                    </div>
                                    <div class="panel-body">
                                        <div class="form-group">
                                            <label class="radio-inline">
                                                <input type="radio" class="radio heading" name="optionbbm" id="optionbbm1" value="1" > BBM
                                            </label>
                                            <label class="radio-inline">
                                                <input type="radio" class="radio heading" name="optionbbm" id="optionbbm2" value="2" >NON BBM
                                            </label>
                                        </div>
                                    </div>
                                </div>                           
                            </div>
                        </div>
                        <div class="col-lg-4 col-md-6">
                            <div class="form-group">
                                <div class="panel panel-default">
                                    <div class="panel-heading">
                                        Status PO
                                    </div>
                                    <div class="panel-body">
                                        <div class="form-group">
                                            <label class="radio-inline">
                                                <input type="radio" class="radio heading" name="optionpo" id="optionpo1" value="1" > Open
                                            </label>
                                            <label class="radio-inline">
                                                <input type="radio" class="radio heading" name="optionpo" id="optionpo2" value="2" >Closed
                                            </label>
                                            <label class="radio-inline">
                                                <input type="radio" class="radio heading" name="optionpo" id="optionpo3" value="" >Keseluruhan
                                            </label>
                                        </div>
                                    </div>
                                </div>                           
                            </div>
                        </div>
                    </div>
                    <div class="separator">&nbsp;</div>
                    <div class="row">
                         <div class="col-lg-4 col-md-6">
                            <div class="form-group">
                                <div class="panel panel-default">
                                    <div class="panel-heading">
                                        Status PPN
                                    </div>
                                    <div class="panel-body">
                                        <div class="form-group">
                                            <label class="radio-inline">
                                                <input type="radio" class="radio heading" name="optionppn" id="optionppn1" value="1" > PPN
                                            </label>
                                            <label class="radio-inline">
                                                <input type="radio" class="radio heading" name="optionppn" id="optionppn2" value="2" >NON PPN
                                            </label>
                                            <label class="radio-inline">
                                                <input type="radio" class="radio heading" name="optionppn" id="optionppn3" value="" >Keseluruhan
                                            </label>
                                        </div>
                                    </div>
                                </div>                           
                            </div>
                        </div>
                         <div class="col-lg-5 col-md-6">
                            <div class="form-group">
                                <div class="panel panel-default">
                                    <div class="panel-heading">
                                        Jenis PR
                                    </div>
                                    <div class="panel-body">
                                        <div class="form-group">
                                            <label class="radio-inline">
                                                <input type="radio" class="radio heading" name="optionjenis" id="optionjenis1" value="1" > Inventory
                                            </label>
                                            <label class="radio-inline">
                                                <input type="radio" class="radio heading" name="optionjenis" id="optionjenis2" value="2" >Asset
                                            </label>
                                            <label class="radio-inline">
                                                <input type="radio" class="radio heading" name="optionjenis" id="optionjenis3" value="" >Keseluruhan
                                            </label>
                                        </div>
                                    </div>
                                </div>                           
                            </div>
                        </div>
                    </div>
                    <div class="separator">&nbsp;</div>
                    <div class="row">
                        <div class="col-md-6">
                            <label>Nomor PR.</label>
                            <div class="input-group custom-search-form">
                                <input id="input-pr-id" name="no_pr" class="form-control"  style=" background-color:white !important;">
                                <span class="input-group-btn">
                                    <button id="btn-pr" class="btn btn-default" type="button" url="<?php echo site_url("inventory/list_pr"); ?>">
                                        <i class="fa fa-chevron-down"></i>
                                    </button>
                                </span>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <label>No PO</label>
                            <div class="input-group custom-search-form">
                                <input id="input-po-id" name="no_po" class="form-control"  style=" background-color:white !important;">
                                <span class="input-group-btn">
                                    <button id="btn-po" class="btn btn-default" type="button" url="<?php echo site_url("inventory/get_list_po/3"); ?>">
                                        <i class="fa fa-chevron-down"></i>
                                    </button>
                                </span>
                            </div>
                        </div>
                    </div>
                     <div class="separator">&nbsp;</div>
                    <div class="row">
                        
                    </div>
                    <div class="separator">&nbsp;</div>
                    <div class="row">
                        <div class="col-lg-2 col-md-3">
                            <label>Periode PO.</label>
                            <input id="input-periode1" name="tgl_po1" class="form-control" value="01/01/2006"/>
                        </div>
                        <div class="col-md-1" style="padding-top:30px;">
                            <label>&nbsp;</label>
                            <label>s.d</label>
                        </div>
                        <div class="col-lg-2 col-md-3">
                            <label>&nbsp;</label>
                            <input id="input-periode2" name="tgl_po2" class="form-control" value="<?php if(isset($date)){ echo $date; }else{ echo date('d/m/Y'); }?>"/>
                        </div>
                        <div class="col-md-1">
                        </div>
                        <div class="col-lg-2 col-md-3">
                            <label>Mata Uang</label>
                            <div class="input-group custom-search-form">
                                <input class="form-control" id="input-uang-id"  name="uang" style="background-color:white !important;">
                                <span class="input-group-btn">
                                    <button id="btn-uang" class="btn btn-default" type="button" url="<?php echo site_url("sales/get_list_currency"); ?>">
                                        <i class="fa fa-chevron-down"></i>
                                    </button>
                                </span>
                            </div>
                        </div>
                    </div>
                    <div class="separator">&nbsp;</div>
                    <div class="separator">&nbsp;</div>
                    <div class="row">
                        <div class="col-lg-2 col-md-3">
                            <label>Barcode</label>
                            <div class="input-group custom-search-form">
                                <input class="form-control" id="input-barcodepo-id"  name="barcode-id" style="background-color:white !important;">
                                <span class="input-group-btn">
                                    <button id="btn-barcodepo" class="btn btn-default" type="button" url="<?php echo site_url('inventory/barang_po');?>">
                                        <i class="fa fa-chevron-down"></i>
                                    </button>
                                </span>
                            </div>
                        </div>
                        <div class="col-md-9">
                            <label>&nbsp;</label>
                            <div class="form-group">
                                <input class="form-control" readonly="readonly" id="input-barcodepo-name" style="cursor:none !important; background-color:white !important;">
                            </div>
                        </div>   
                        <div class="col-lg-2 col-md-3">
                            <label>Jenis Barang</label>
                            <div class="input-group custom-search-form">
                                <input class="form-control" id="input-jenispo-id"  name="jenis-id" style="background-color:white !important;">
                                <span class="input-group-btn">
                                    <button id="btn-jenispo" class="btn btn-default" type="button" url="<?php echo site_url("inventory/jenis_po"); ?>">
                                        <i class="fa fa-chevron-down"></i>
                                    </button>
                                </span>
                            </div>
                        </div>
                        <div class="col-md-9">
                            <label>&nbsp;</label>
                            <div class="form-group">
                                <input class="form-control" readonly="readonly" id="input-jenispo-name" style="cursor:none !important; background-color:white !important;">
                            </div>
                        </div>                          
                    </div>
            
                </div>
            </div>
            <div class="row">&nbsp;</div>
            <div class="row">&nbsp;</div>
            <div style="padding-left:15px;">
                <div class="row">
                    <div class="col-md-6">
                        <button id="btn-submit1" name="aksi" value="1" type="button" class="btn btn-primary report-modal" title="Cetak ke layar rekap data PO" ><p class="fa fa-file-text" style="margin:0 0 0px;"></p></button>
                        <button id="btn-submit2" name="aksi" value="2" type="button" class="btn btn-primary report-modal" style="margin-left:5px;" title="Cetak ke layar slip PO"><p class="fa fa-file-text" style="margin:0 0 0px;"></p></button>
                        <button id="btn-submit3" name="aksi" value="3" type="button" class="btn btn-primary report-modal" style="margin-left:5px;" title="Cetak ke layar detail PO"><p class="fa fa-file-text" style="margin:0 0 0px;"></p></button>
                        <button id="btn-submit4" name="aksi" value="4" type="button" class="btn btn-primary report-modal" style="margin-left:5px;" title="Cetak ke layar rekap PO"><p class="fa fa-file-text" style="margin:0 0 0px;"></p></button>
                       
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