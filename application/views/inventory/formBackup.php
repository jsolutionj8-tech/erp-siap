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

    $('.ceklist_master_all').click(function(event) {  //on click 
        if(this.checked) {
            $("input[class^='ceklist_master']").prop('checked', true);
            
        }else{
            $("input[class^='ceklist_master']").prop('checked', false);        
        }
    });
    $('.ceklist_trans_pr').click(function(event) { //on click 
        if(this.checked) {
            $("#input-pr-id").removeAttr('disabled');
            $("#btn-pr").removeAttr('disabled');
        }else{           
            $("#input-pr-id").attr('disabled','disabled');
            $("#btn-pr").attr('disabled','disabled');
        }
    });
    $('.ceklist_trans_po').click(function(event) { //on click 
        if(this.checked) {
            $("#input-po-id").removeAttr('disabled');
            $("#btn-po").removeAttr('disabled');
        }else{           
            $("#input-po-id").attr('disabled','disabled');
            $("#btn-po").attr('disabled','disabled');
        }
    });
    $('.ceklist_trans_ttg').click(function(event) { //on click 
        if(this.checked) {
            $("#input-ttg-id").removeAttr('disabled');
            $("#btn-ttg").removeAttr('disabled');
        }else{           
            $("#input-ttg-id").attr('disabled','disabled');
            $("#btn-ttg").attr('disabled','disabled');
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
    $('.ceklist_trans_skb').click(function(event) { //on click 
        if(this.checked) {
            $("#input-skb-id").removeAttr('disabled');
            $("#btn-skb").removeAttr('disabled');
        }else{           
            $("#input-skb-id").attr('disabled','disabled');
            $("#btn-skb").attr('disabled','disabled');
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
 <script type="text/javascript" src="<?php echo base_url();?>js/popup_inventory.js"></script>
<h1 class="page-header">Backup Data</h1>
 <h5><a href="<?php echo site_url('inventory');?>">Inventory</a> / Backup Data</h5>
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
            <form role="form" method="POST" class="sform-backup" action="<?php echo site_url('inventory/backup_proses'); ?>" name="backup" sync="-1">
                <input type="hidden" id="urlProses" value="<?php echo site_url('inventory/backup_proses');?>">                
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
                            <input type="checkbox" value="all_trans" name="check_list[]" class="ceklist_trans_all"  id="input-input_chbox" checked/> Semua Transaksi
                        </label>
                    </div>
                     <div class="col-md-1">
                        <b>Master</b>
                     </div>
                     <div class="col-lg-2 col-md-3">
                        <label class="radio-inline">
                            <input type="checkbox" value="all_master" name="check_list[]" class="ceklist_master_all"  id="input-input_chbox" checked/> Semua Master
                        </label>
                    </div>
                </div>
                <div class="row"> &nbsp;  </div>
                <div class="row">                                      
                    <div class="col-md-3">
                        <label class="radio-inline">
                            <input type="checkbox" value="pr" attr="trans" name="check_list[]" class="ceklist_trans_pr"  id="input-input_chbox" checked/> Purchase Request
                        </label>
                    </div>
                    <div class="col-md-4">
                        <div class="input-group custom-search-form">
                            <input id="input-pr-id"  name="input-pr-id" attr="trans" class="form-control"  style="background-color:white !important;">
                            <span class="input-group-btn">
                                <button id="btn-pr" class="btn btn-default" attr="trans" type="button" url="<?php echo site_url("inventory/list_pr"); ?>">
                                    <i class="fa fa-chevron-down"></i>
                                </button>
                            </span>
                        </div>
                    </div>    
                    <div class="col-md-2">
                        <input type="checkbox" value="master_suplier" class="ceklist_master_suplier"  name="master_suplier" id="input-input_chbox" checked/> Master Suplier
                    </div>                  
                </div>
                <div class="row"> &nbsp;  </div>
                 <div class="row">                                      
                    <div class="col-md-3">
                        <label class="radio-inline">
                            <input type="checkbox" value="po" attr="trans" class="ceklist_trans_po" name="check_list[]" id="input-input_chbox" checked/> Purchase Order
                        </label>
                    </div>
                    <div class="col-md-4">
                        <div class="input-group custom-search-form">
                            <input id="input-po-id" name="input-po-id" attr="trans" class="form-control"  style="background-color:white !important;" >
                            <span class="input-group-btn">
                                <button id="btn-po" class="btn btn-default" attr="trans" type="button" url="<?php echo site_url("inventory/get_list_po/3"); ?>">
                                    <i class="fa fa-chevron-down"></i>
                                </button>
                            </span>
                        </div>
                    </div>  
                    <div class="col-md-4">
                        <input type="checkbox" value="master_jenis" class="ceklist_master_jenis"  name="master_jenis" id="input-input_chbox" checked/> Master Jenis Barang
                    </div>  
                </div>
                <div class="row"> &nbsp;  </div>
                 <div class="row">                                      
                    <div class="col-md-3">
                        <label class="radio-inline">
                            <input type="checkbox" value="ttg" attr="trans" class="ceklist_trans_ttg" name="check_list[]" id="input-input_chbox" checked/>Tanda Terima Gudang
                        </label>
                    </div>
                    <div class="col-md-4">
                        <div class="input-group custom-search-form">
                            <input id="input-ttg-id" name="input-ttg-id"  attr="trans" class="form-control"  style="background-color:white !important;">
                            <span class="input-group-btn">
                                <button id="btn-ttg" class="btn btn-default"attr="trans"  type="button" url="<?php echo site_url("inventory/get_list_ttg/3"); ?>">
                                    <i class="fa fa-chevron-down"></i>
                                </button>
                            </span>
                        </div>
                    </div> 
                     <div class="col-md-4">
                        <input type="checkbox" value="master_inventory" class="ceklist_master_inventory"  name="master_inventory" id="input-input_chbox" checked/> Master Barang Inventory
                    </div>   
                </div>
                <div class="row"> &nbsp;  </div>
                 <div class="row">                                      
                    <div class="col-md-3">
                        <label class="radio-inline">
                            <input type="checkbox" value="spb" attr="trans" class="ceklist_trans_spb" name="check_list[]" id="input-input_chbox" checked/>Slip Pengantar Barang
                        </label>
                    </div>
                    <div class="col-md-4">
                        <div class="input-group custom-search-form">
                            <input id="input-spb-id" name="input-spb-id" attr="trans" class="form-control"  style="background-color:white !important;">
                            <span class="input-group-btn">
                                <button id="btn-spb" class="btn btn-default" attr="trans" type="button"  url="<?php echo site_url("inventory/get_list_spb/3"); ?>">
                                    <i class="fa fa-chevron-down"></i>
                                </button>
                            </span>
                        </div>
                    </div>  
                    <div class="col-md-4">
                        <input type="checkbox" value="master_asset" class="ceklist_master_asset"  name="master_asset" id="input-input_chbox" checked/> Master Barang Asset
                    </div>
                </div>
                <div class="row"> &nbsp;  </div>
                 <div class="row">                                      
                    <div class="col-md-3">
                        <label class="radio-inline">
                            <input type="checkbox" value="skb" attr="trans" class="ceklist_trans_skb" name="check_list[]" id="input-input_chbox" checked/>Slip Keluar Barang
                        </label>
                    </div>
                    <div class="col-md-4">
                        <div class="input-group custom-search-form">
                            <input id="input-skb-id" name="input-skb-id" attr="trans" class="form-control"  style="background-color:white !important;">
                            <span class="input-group-btn">
                                <button id="btn-skb" class="btn btn-default" attr="trans" type="button"  url="<?php echo site_url("inventory/get_list_skb/"); ?>">
                                    <i class="fa fa-chevron-down"></i>
                                </button>
                            </span>
                        </div>
                    </div>  
                      <div class="col-md-4">
                        <input type="checkbox" value="master_so" class="ceklist_master_so"  name="master_so" id="input-input_chbox" checked/> Master Stock Opname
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
