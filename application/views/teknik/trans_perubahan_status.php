<!-- untuk commit -->
<?php
$now = date('d/m/Y'); 
?>
<!-- Page-Level Demo Scripts - Notifications - Use for reference -->
<script type="text/javascript">
var u_site = '<?php echo site_url("payroll/getSiteList"); ?>';
var u_asset = '<?php echo site_url("teknik/get_setup_mesin");?>';
</script>

<script src="<?php echo base_url();?>js/main/pabrik_addons.js"></script>
<script>
// tooltip demo
$(document).ready(function() {    
    loadDelimiter;
    $(document).on('click', '#global-sel-id tr' ,function() {
        var row = $(this).find('td').map(function() {
           return $(this).text();
        }).get();
        var modal = $('#global-sel-id').attr('modal');
        if (modal == 'site_list') {
            if (typeof row[0] !== "undefined") {
                $('#kode_pt').val($.trim(row[0]));
                $('#nama_pt').val($.trim(row[1]));
                $('#global-modal').modal('hide');
       
            }
        }else if (modal == 'asset_list') {
            if (typeof row[0] !== "undefined") {
                $('#no_asset').val($.trim(row[0]));
                $('#nama_alat_asal').val($.trim(row[1]));
                $('#nama_alat_ubah').val($.trim(row[1]));
                $('#tanggal_asal').val($.trim(row[2]));      
                $('#optionStatus'+row[3]).prop('checked', true);
          
                
                $('#global-modal').modal('hide');

            }
        }
    });
//end//
});





</script>
<script type="text/javascript" src="<?php echo base_url();?>js/crud.js"></script>
<h1 class="page-header">Perubahan Status</h1>
<h5><a href="<?php echo site_url('teknik');?>">Teknik</a> /Perubahan Status</h5>
<div class="panel panel-default">
    <div class="panel-heading header-container">
        <div class="row">
            <div class="col-sm-12 col-md-12 col-lg-12 col-xs-12">
                <div class="form-inline">
                    <center>
                        <label style="font-size:24px;" class="header-label">Perubahan Status</label>
                    </center>
                </div>
            </div>
        </div>
    </div>
    <div class="panel-body">
        <div class="backdrop"></div><div class="modals"><img src="<?php echo base_url();?>/img/loading.gif" alt="" title="" /></div>
        <form role="form" method="POST" action="<?php echo site_url('teknik/ubah_status_mesin'); ?>"  method="POST" class="form-submit" name="" sync="sync">
            <div class="row-fluid">
                <!--##-->
                <div id="top-modul">
                    <input id="modul" value="setup" style="display:none;"/>
                    <input id="h_flag" value="1" style="display:none;"/>
                    <input id="method" name="method" value="insert:all" style="display:none;"/>
                </div>
                <div id="head-modul">
                    <!--MID COL-->
                    <div class="col-sm-12 col-md-12 col-lg-12 col-xs-12">
                        <div class="row">
                            <div class="col-sm-2 col-md-3 col-lg-2 col-xs-2">
                                <div class="form-group">
                                    <label>Kode PT</label>
                                    <div class="input-group custom-search-form">
                                        <input class="form-control" id="kode_pt" name="kode_pt" readonly="readonly">
                                        <span class="input-group-btn">
                                            <button id="btn-site" class="btn btn-default" type="button">
                                                <i class="fa fa-chevron-down"></i>
                                            </button>
                                        </span>
                                    </div>
                                </div>
                            </div>
                            <div class="col-sm-10 col-md-9 col-lg-6 col-xs-6">
                                <label>&nbsp;</label>
                                <div class="form-group">
                                    <input class="form-control n_need" readonly="readonly" id="nama_pt" value="">
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-sm-8 col-md-8 col-lg-8 col-xs-8">
                                <div class="form-group">
                                    <label>No. Asset</label>
                                    <div class="input-group custom-search-form">
                                        <input class="form-control" id="no_asset" name="no_asset" readonly="readonly">
                                        <span class="input-group-btn">
                                            <button id="btn-asset-mesin" class="btn btn-default" type="button">
                                                <i class="fa fa-chevron-down"></i>
                                            </button>
                                        </span>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="row">&nbsp;</div>
                        <div class="row">
                        <fieldset class="scheduler-border col-lg-6 col-md-12" style="border:1px solid;padding-bottom:10px;">
                            <legend class="scheduler-border" style="width:auto;">Kondisi Alat</legend>
                            <div class="col-sm-12 col-md-12 col-lg-12 col-xs-12">
                                <label>Nama Alat</label>
                                <div class="form-group">
                                    <input class="form-control n_need" readonly="readonly" id="nama_alat_asal" value="">
                                </div>
                            </div>
                            <div class="col-sm-12 col-md-12 col-lg-4 col-xs-12">
                                <label>Tanggal</label>
                                <div class="form-group">
                                    <input class="form-control n_need date" readonly="readonly" id="tanggal_asal" value="">
                                </div>
                            </div>
                            <div class="col-md-12 col-lg-12">
                                    <div class="form-inline pembungkus-lokasi" style="float:left;">
                                         <label>Status : </label>                    
                                            <div class="form-group">  
                                                <div class="col-lg-4">                                  
                                                  <input type="radio" name="optionStatus" readonly="readonly" disabled class="heading" id="optionStatus1" value="1" >Operasi  
                                                </div>
                                                <div class="col-lg-4">  
                                                    <input type="radio" name="optionStatus" readonly="readonly" disabled class="heading" id="optionStatus2" value="2" >Stand By            
                                                </div>
                                                <div class="col-lg-4">    
                                                    <input type="radio" name="optionStatus" readonly="readonly" disabled class="heading" id="optionStatus3" value="3" >Repairing    
                                                </div>
                                                <div class="col-lg-4">                                        
                                                     <input type="radio" name="optionStatus" readonly="readonly" disabled class="heading" id="optionStatus4" value="4" >Waiting Tools 
                                                </div>
                                                <div class="col-lg-4">                                        
                                                    <input type="radio" name="optionStatus" readonly="readonly" disabled class="heading" id="optionStatus5" value="5" >Waiting Mekanik  
                                                </div>
                                                <div class="col-lg-4">                               
                                                    <input type="radio" name="optionStatus" readonly="readonly" disabled class="heading" id="optionStatus6" value="6" >Waiting S.Part        
                                                </div>
                                                <div class="col-lg-4">                                     
                                                    <input type="radio" name="optionStatus" readonly="readonly" disabled  class="heading" id="optionStatus7" value="7" >Waiting
                                                </div> 
                                            </div>
                                           
                                        </div>
                                    </div>
                        </fieldset>
                        <fieldset class="scheduler-border col-lg-6 col-md-12" style="border:1px solid;padding-bottom:10px;">
                            <legend class="scheduler-border" style="width:auto;">Perubahan Status</legend>
                            <div class="col-sm-12 col-md-12 col-lg-12 col-xs-12">
                                <label>Nama Alat</label>
                                <div class="form-group">
                                    <input class="form-control n_need " readonly id="nama_alat_ubah" value="-">
                                </div>
                            </div>
                            <div class="col-sm-12 col-md-12 col-lg-4 col-xs-12">
                                <label>Tanggal</label>
                                <div class="form-group">
                                    <input class="form-control n_need date"  id="tanggal_ubah" value="<?php echo $now;?>">
                                </div>
                            </div>
                            <div class="col-md-12 col-lg-12">
                                    <div class="form-inline pembungkus-lokasi" style="float:left;">
                                         <label>Status : </label>                    
                                            <div class="form-group">  
                                                <div class="col-lg-4">                                  
                                                  <input type="radio" name="optionStatusUbah" readonly="readonly"   id="optionStatusUbah1" value="1" checked>Operasi  
                                                </div>
                                                <div class="col-lg-4">  
                                                    <input type="radio" name="optionStatusUbah" readonly="readonly"   id="optionStatusUbahs2" value="2" >Stand By            
                                                </div>
                                                <div class="col-lg-4">    
                                                    <input type="radio" name="optionStatusUbah" readonly="readonly"   id="optionStatusUbah2" value="3" >Repairing    
                                                </div>
                                                <div class="col-lg-4">                                        
                                                     <input type="radio" name="optionStatusUbah" readonly="readonly"   id="optionStatusUbah2" value="4" >Waiting Tools 
                                                </div>
                                                <div class="col-lg-4">                                        
                                                    <input type="radio" name="optionStatusUbah" readonly="readonly"   id="optionStatusUbah2" value="5" s>Waiting Mekanik  
                                                </div>
                                                <div class="col-lg-4">                               
                                                    <input type="radio" name="optionStatusUbah" readonly="readonly"   id="optionStatusUbahs2" value="6" >Waiting S.Part  </label>       
                                                </div>
                                                <div class="col-lg-4">                                     
                                                    <input type="radio" name="optionStatusUbah" readonly="readonly"    id="optionStatusUbah2" value="7" >Waiting
                                                </div> 
                                            </div>
                                           
                                        </div>
                                    </div>
                        </fieldset>
                         </div>

                        </div>
                    </div>
                    <!--end-->
                </div>
       
            <div class="row">&nbsp;</div>

            <div class="row">&nbsp;</div>
            <div class="row">&nbsp;</div>

            <div class="row">&nbsp;</div>
            <div class="row button-container">
                <div class="col-sm-9 col-md-8 col-lg-9 col-xs-9">
                   
                    <button id="btnSimpan" type="button" class="btn btn-primary btn-sm">
                        Proses Perubahan Status 
                    </button>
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
                <h4 class="modal-title" id="global-modal-label"></h4>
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