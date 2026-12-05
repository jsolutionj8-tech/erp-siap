 <?php
 $now = date('d/m/Y'); 
 $i=1;
 ?>
 <script>
$(document).ready(function() {
    $("#periodeAwal").mask("99/99/9999",{placeholder:"dd/mm/yyyy"});
    $("#periodeAkhir").mask("99/99/9999",{placeholder:"dd/mm/yyyy"});   
    $('.ceklist_trans_all').click(function(event) {  //on click 
        if(this.checked) {
            $("input[class^='ceklist_trans']").prop('checked', true);
            $("input[attr^='trans']").removeAttr('disabled');
            $("button[attr^='trans']").removeAttr('disabled');
        }else{
            $("input[class^='ceklist_trans']").prop('checked', false);
            $("input[attr^='trans']").attr('disabled','disabled');
            $("button[attr^='trans']").attr('disabled','disabled');
        }
    });
    $('.ceklist_trans_so').click(function(event) { //on click 
        if(this.checked) {
            $("#input-so-id").removeAttr('disabled');
            $("#btn-so").removeAttr('disabled');
        }else{           
            $("#input-so-id").attr('disabled','disabled');
            $("#btn-so").attr('disabled','disabled');
        }
    });
    $('.ceklist_trans_do').click(function(event) { //on click 
        if(this.checked) {
            $("#input-do-id").removeAttr('disabled');
            $("#btn-do").removeAttr('disabled');
        }else{           
            $("#input-do-id").attr('disabled','disabled');
            $("#btn-do").attr('disabled','disabled');
        }
    });
    $('.ceklist_trans_spb').click(function(event) { //on click 
        if(this.checked) {
            $("#input-spb-id").removeAttr('disabled');
            $("#btn-spb").removeAttr('disabled');
        }else{           
            $("#input-spb-id").attr('disabled','disabled');
            $("#btn-spb").attr('disabled','disabled');
        }
    });
    $('.ceklist_trans_inv').click(function(event) { //on click 
        if(this.checked) {
            $("#input-inv-id").removeAttr('disabled');
            $("#btn-inv").removeAttr('disabled');
        }else{           
            $("#input-inv-id").attr('disabled','disabled');
            $("#btn-inv").attr('disabled','disabled');
        }
    });

    $('#proses').click(function (event) {
        var site = $("#input-site-id").val();
        if (site ==''){
            alert('Pilih site terlebih dahulu!...');
            return false;
        }

        $("#msg").html("Proses backup sedang berlangsung, jangan tutup browser sampai file terdownload .... ");
        $('.form-backup').trigger('submit');
    }); 
});    
</script>
<style type="text/css">
    div.dataTables_wrapper { min-height: 300px; }
</style>
 <script type="text/javascript" src="<?php echo base_url();?>js/popup_sales.js"></script>
<h1 class="page-header">Backup Data</h1>
 <h5><a href="<?php echo site_url('sales');?>">Sales</a> / Backup Data</h5>
<div class="panel panel-default">
    <div class="panel-heading">
        <div class="form-inline">
            <center>
                <label style="font-size:24px;" class="header-label">Backup Data</label>
            </center>
        </div>
    </div>
    <div class="panel-body">
        <div class="backdrop"></div><div class="modals"><img src="<?php echo base_url();?>/img/loading.gif" alt="" title="" /></div>
            <form role="form" method="POST" class="sform-backup" action="<?php echo site_url('sales/backup_proses'); ?>" name="backup" sync="-1">
                <input type="hidden" id="urlProses" value="<?php echo site_url('sales/backup_proses');?>">                
                <div class="row">
                    <div class="col-xs-3">
                        <div class="form-group">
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
                    </div>
                    <div class="col-xs-7">
                        <div class="form-group">
                            <label>&nbsp</label>
                                <input class="form-control" readonly="readonly" id="input-site-name" style=" cursor:none !important; background-color:white !important;" >
                        </div>
                    </div>
                </div>
                
                 <div class="row">
                    <div class="col-lg-5 col-md-8">
                        <div class="form-group">
                            <label>Periode </label>
                            <table width="100%">
                                <tr>
                                    <td><input type="input"  value="<?php if (isset($periode_awal)){echo trim($periode_awal);}else{echo $now;}?>" class="form-control date" id="periodeAwal" name="periodeAwal"  style="width:150px;display:inline;"  >                              
                                    &nbsp;&nbsp;s/d&nbsp;&nbsp;
                                    <input type="input"  value="<?php if (isset($periode_akhir)){echo trim($periode_akhir);}else{echo $now;}?>" class="form-control date" id="periodeAkhir" name="periodeAkhir"  style="width:150px;display:inline;"  > </td>                              
                                </tr>
                            </table>
                        </div>
                    </div>

                </div>
                <div class="row"> &nbsp;  </div>
                <div class="row">   
                     <div class="col-md-1">
                        <b>Transaksi</b>
                     </div>
                     <div class="col-md-6">
                        <label class="radio-inline">
                            <input type="checkbox" value="all_trans" name="check_list[]" class="ceklist_trans_all"  id="input-input_chbox" checked/> All
                        </label>
                    </div>
                     <div class="col-md-5">
                        <b>Master</b>
                     </div>
                </div>
                <div class="row"> &nbsp;  </div>
                <div class="row">                                      
                    <div class="col-md-3">
                        <label class="radio-inline">
                            <input type="checkbox" value="sales_order" attr="trans" name="check_list[]" class="ceklist_trans_so"  id="input-input_chbox" checked/> Sales Order
                        </label>
                    </div>
                    <div class="col-md-4">
                        <div class="input-group custom-search-form">
                            <input id="input-so-id"  name="input-so-id" attr="trans" class="form-control"  style="background-color:white !important;">
                            <span class="input-group-btn">
                                <button id="btn-so" class="btn btn-default" attr="trans" type="button" url="<?php echo site_url("sales/get_list_so"); ?>">
                                    <i class="fa fa-chevron-down"></i>
                                </button>
                            </span>
                        </div>
                    </div>    
                    <div class="col-md-4 col-lg-2">
                        <input type="checkbox" value="master_buyer" class="ceklist_master_buyer"  name="master_buyer" id="input-input_chbox" checked/> Master Buyer
                    </div>                  
                </div>
                <div class="row"> &nbsp;  </div>
                 <div class="row">                                      
                    <div class="col-md-3">
                        <label class="radio-inline">
                            <input type="checkbox" value="delivery_order" attr="trans" class="ceklist_trans_do" name="check_list[]" id="input-input_chbox" checked/> Delivery Order
                        </label>
                    </div>
                    <div class="col-md-4">
                        <div class="input-group custom-search-form">
                            <input id="input-do-id" name="input-do-id" attr="trans" class="form-control"  style="background-color:white !important;">
                            <span class="input-group-btn">
                                <button id="btn-do" class="btn btn-default" attr="trans" type="button" url="<?php echo site_url("sales/get_list_do"); ?>">
                                    <i class="fa fa-chevron-down"></i>
                                </button>
                            </span>
                        </div>
                    </div>  
                </div>
                <div class="row"> &nbsp;  </div>
                 <div class="row">                                      
                    <div class="col-md-3">
                        <label class="radio-inline">
                            <input type="checkbox" value="spb" attr="trans" class="ceklist_trans_spb" name="check_list[]" id="input-input_chbox" checked/>Slip Pengiriman Barang
                        </label>
                    </div>
                    <div class="col-md-4">
                        <div class="input-group custom-search-form">
                            <input id="input-spb-id" name="input-spb-id"  attr="trans" class="form-control"  style="background-color:white !important;">
                            <span class="input-group-btn">
                                <button id="btn-spb" class="btn btn-default"attr="trans"  type="button" url="<?php echo site_url("sales/get_list_spb"); ?>">
                                    <i class="fa fa-chevron-down"></i>
                                </button>
                            </span>
                        </div>
                    </div>  
                </div>
                <div class="row"> &nbsp;  </div>
                 <div class="row">                                      
                    <div class="col-md-3">
                        <label class="radio-inline">
                            <input type="checkbox" value="invoice" attr="trans" class="ceklist_trans_inv" name="check_list[]" id="input-input_chbox" checked/>Invoice
                        </label>
                    </div>
                    <div class="col-md-4">
                        <div class="input-group custom-search-form">
                            <input id="input-inv-id" name="input-inv-id" attr="trans" class="form-control"  style="background-color:white !important;">
                            <span class="input-group-btn">
                                <button id="btn-inv" class="btn btn-default" attr="trans" type="button"  url="<?php echo site_url("sales/get_list_inv"); ?>">
                                    <i class="fa fa-chevron-down"></i>
                                </button>
                            </span>
                        </div>
                    </div>  
                </div>

      
                <div class="row"><div class="col-md-12" id="msg" style="color:green;"></div></div>
                <div class="row">&nbsp;</div>
                <div class="row">
                    <div class="col-md-12">
                    <button id="proses" type="submit"  class="btn btn-primary"  >Proses</button>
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
