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

    $(document).on('change',"input[id^='input-barcodeskb-id']" ,function() {
        var val = $(this).val();
        if (val ==''){
            $("#input-barcodeskb-name").val('');
        }
    });

    $(document).on('change',"input[id^='input-jenisskb-id']" ,function() {
        var val = $(this).val();
        if (val ==''){
            $("#input-jenisskb-name").val('');
        }
    });
});
</script>
 <script type="text/javascript" src="<?php echo base_url();?>js/popup_inventory.js"></script>
<h1 class="page-header">Report Slip Keluar Barang</h1>
<h5><a href="<?php echo site_url('inventory');?>">Inventory</a> / Report Slip Keluar Barang</h5>
<div class="panel panel-default">
    <div class="panel-heading">
        <div class="row">
            <div class="col-md-12">
                <div class="form-inline">
                    <center>
                        <label style="font-size:24px;"> Report Slip Keluar Barang</label>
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
        <form role="form" method="POST" action="<?php echo site_url('inventory/cetak_rpt_skb'); ?>"  class="report_form" method="POST" target="_blank">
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
                        <div class="col-md-4">
                            <label>&nbsp;</label>
                            <div class="form-group">
                                <input class="form-control" readonly="readonly" id="input-site-name" style="cursor:none !important; background-color:white !important;">
                            </div>
                        </div>                        
                        <div class="col-md-5"><br>
                            <div class="pembungkus">
                        <div class="row">

                            <div class="col-md-12">
                                <div class="form-inline" style="float:left;">
                                    <label>Kebun : </label>
                                    <div class="form-group">
                                        <label class="radio-inline">
                                            <input type="radio" name="optionkebun" id="optionkebun1" value="1" >Inti
                                        </label>
                                        <label class="radio-inline">
                                            <input type="radio" name="optionkebun" id="optionkebun2" value="2">Plasma
                                        </label>
                                        <label class="radio-inline">
                                            <input type="radio" name="optionkebun" id="optionkebun3" value="3">Seluruhnya
                                        </label>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                        </div>
                    </div>
                    <div class="separator">&nbsp;</div>
                    <div class="row">
                        <div class="col-md-6">
                            <label>Nomor SPB.</label>
                            <div class="input-group custom-search-form">
                                <input id="input-spb-id" name="no_spb" class="form-control"  style=" background-color:white !important;">
                                <span class="input-group-btn">
                                    <button id="btn-spb" class="btn btn-default" type="button" url="<?php echo site_url("inventory/get_list_spb/3"); ?>">
                                        <i class="fa fa-chevron-down"></i>
                                    </button>
                                </span>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <label>No SKB</label>
                            <div class="input-group custom-search-form">
                                <input id="input-skb-id" name="no_skb" class="form-control"  style=" background-color:white !important;">
                                <span class="input-group-btn">
                                    <button id="btn-skb" class="btn btn-default" type="button" url="<?php echo site_url("inventory/get_list_skb"); ?>">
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
                            <label>Periode SKB.</label>
                            <input id="input-periode1" name="tgl_skb1" class="form-control" value="01/01/2006"/>
                        </div>
                        <div class="col-md-1" style="padding-top:30px;">
                            <label>&nbsp;</label>
                            <label>s.d</label>
                        </div>
                        <div class="col-lg-2 col-md-3 ">
                            <label>&nbsp;</label>
                            <input id="input-periode2" name="tgl_skb2" class="form-control" value="<?php if(isset($date)){ echo $date; }else{ echo date('d/m/Y'); }?>"/>
                        </div>
                        <div class="col-md-1">
                        </div>
                        <!--<div class="col-md-2">
                            <label>No Asset</label>
                            <div class="input-group custom-search-form">
                                <input class="form-control" id="input-asset-id"  name="asset" style="background-color:white !important;">
                                <span class="input-group-btn">
                                    <button id="btn-asset" class="btn btn-default" type="button" url="<?php echo site_url("sales/get_list_currency"); ?>">
                                        <i class="fa fa-chevron-down"></i>
                                    </button>
                                </span>
                            </div>
                        </div>-->
                    </div>
                    <div class="separator">&nbsp;</div>
                    <div class="separator">&nbsp;</div>
                    <div class="row">
                        <div class="col-lg-2 col-md-3">
                            <label>Barcode</label>
                            <div class="input-group custom-search-form">
                                <input class="form-control" id="input-barcodeskb-id"  name="barcode-id" style="background-color:white !important;">
                                <span class="input-group-btn">
                                    <button id="btn-barcodeskb" class="btn btn-default" type="button" url="<?php echo site_url('inventory/barang_skb');?>">
                                        <i class="fa fa-chevron-down"></i>
                                    </button>
                                </span>
                            </div>
                        </div>
                        <div class="col-lg-4 col-md-9">
                            <label>&nbsp;</label>
                            <div class="form-group">
                                <input class="form-control" readonly="readonly" id="input-barcodeskb-name" style="cursor:none !important; background-color:white !important;">
                            </div>
                        </div>  
                        <div class="col-lg-2 col-md-3">
                            <label>Jenis Barang</label>
                            <div class="input-group custom-search-form">
                                <input class="form-control" id="input-jenisskb-id"  name="jenis-id" style="background-color:white !important;">
                                <span class="input-group-btn">
                                    <button id="btn-jenisskb" class="btn btn-default" type="button" url="<?php echo site_url("inventory/jenis_skb"); ?>">
                                        <i class="fa fa-chevron-down"></i>
                                    </button>
                                </span>
                            </div>
                        </div>
                        <div class="col-lg-4 col-md-9">
                            <label>&nbsp;</label>
                            <div class="form-group">
                                <input class="form-control" readonly="readonly" id="input-jenisskb-name" style="cursor:none !important; background-color:white !important;">
                            </div>
                        </div>                      
                    </div>
                    <div class="separator">&nbsp;</div>
                    <div class="row">
                       <div class="col-lg-2 col-md-3">
                            <div class="form-group">
                                <label>Bagian</label>
                                 <div class="input-group custom-search-form">
                                    <input class="form-control" id="input-dept-id"  name="dept-id" style="background-color:white !important;">
                                    <span class="input-group-btn">
                                        <button id="btn-dept" class="btn btn-default" type="button" url="<?php echo site_url("setup/list_lokasi"); ?>">
                                            <i class="fa fa-chevron-down"></i>
                                        </button>
                                    </span>
                                </div>
                                  
                            </div>                  
                        </div>
                         <div class="col-md-4">
                            <label>&nbsp;</label>
                            <div class="form-group">
                                <input class="form-control" readonly="readonly" id="input-dept-name" style="cursor:none !important; background-color:white !important;">
                            </div>
                        </div> 
                    </div>
            </div>
            <div class="row">&nbsp;</div>
            <div class="row">&nbsp;</div>
            <div style="padding-left:15px;">
                <div class="row">
                    <div class="col-md-6">
                        <button id="btn-submit1" name="aksi" value="1" type="button" class="btn btn-primary report-modal" title="Cetak ke layar data rekap SKB" ><p class="fa fa-file-text" style="margin:0 0 0px;"></p></button>
                        <button id="btn-submit2" name="aksi" value="2" type="submit" class="btn btn-primary report-modal" style="margin-left:5px;" title="cetak ke layar slip SKB"><p class="fa fa-file-text" style="margin:0 0 0px;"></p></button>
                        <button id="btn-submit3" name="aksi" value="3" type="button" class="btn btn-primary report-modal" style="margin-left:5px;" title="cetak ke layar detail SKB"><p class="fa fa-file-text" style="margin:0 0 0px;"></p></button>                       
                        <button id="btn-submit4" name="aksi" type="submit" value="4" class="btn btn-primary" url="<?php echo site_url("accounting/cetak_bukti_pengeluaran"); ?>">
                                <p style="margin:0 0 0px;">Export ke EXCEL</p>
                            </button>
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