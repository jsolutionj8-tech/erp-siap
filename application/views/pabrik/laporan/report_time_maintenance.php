<?php
$now = date('d/m/Y'); 
?>
<script type="text/javascript">
var u_site = '<?php echo site_url("payroll/getSiteList"); ?>';
var u_asset = '<?php echo site_url("inventory/list_master_asset");?>';
var u_kode_maintenance =  '<?php echo site_url("pabrik/get_kode_maintenance"); ?>';


$(document).ready(function() {  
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
                $('#nama_asset').val($.trim(row[1]));
                $('#global-modal').modal('hide');
 
            }
        }else if (modal == 'bulan_list') {
            if (typeof row[0] !== "undefined") {
                $('#input-bulan').val($.trim(row[0]));
                 $('#input-bulan-name').val($.trim(row[1]));
                $('#global-modal').modal('hide');
 
            }
        }else if (modal == 'tahun_list') {
            if (typeof row[0] !== "undefined") {
                $('#input-tahun').val($.trim(row[0]));
                $('#global-modal').modal('hide');
 
            }
        }else if (modal == 'kode_maintenance_list_report1') {
            if (typeof row[0] !== "undefined") {
                $('#kode_maintenance_report1').val($.trim(row[0]));
                $('#maintenance_name_1').val($.trim(row[1]));
                $('#global-modal').modal('hide');
 
            }
        }else if (modal == 'kode_maintenance_list_report2') {
            if (typeof row[0] !== "undefined") {
                $('#kode_maintenance_report2').val($.trim(row[0]));
                $('#maintenance_name_2').val($.trim(row[1]));
                $('#global-modal').modal('hide');
 
            }
        }
    });

});
</script>

<style type="text/css">
    div.dataTables_wrapper { min-height: 300px; }
</style>
<script src="<?php echo base_url();?>js/main/pabrik_addons.js"></script>
<script type="text/javascript" src="<?php echo base_url();?>js/smp.js"></script>

<h1 class="page-header">Report Time Plan Pabrik</h1>
 <h5><a href="<?php echo site_url('pabrik');?>">pabrik</a> / Report Time Plan Pabrik</h5>
<div class="panel panel-default">
    <div class="panel-heading">
       <div class="row">
            <div class="col-md-12">
                <div class="form-inline">
                    <center>
                        <label style="font-size:24px;"><h2 class='title'>Report Time Plan Pabrik</h2></label>
                        <div class="form-group">
                             <div id="blok-key" class="col-md-2" <?php if (isset($status) && $status == '2'){echo trim("style='display:block;'");}else{echo trim("style='display:none;'");}?>>
                                <!-- <img style="height:24px" src="<?php echo base_url();?>img/key.png"> -->
                            </div>
                        </div>
                    </center>
                </div>
            </div>
        </div>
    </div>
    <div class="panel-body">
        <div class="backdrop"></div><div class="modals"><img src="<?php echo base_url();?>/img/loading.gif" alt="" title="" /></div>
            <form role="form" method="POST"  action="<?php echo site_url('pabrik/cetak_time_maintenance'); ?>" target="_blank">
              <div class="row">        
                        <div class="col-lg-2 col-md-6">
                            <label>PT / SITE</label>
                            <div class="input-group custom-search-form">
                                <input class="form-control" id="kode_pt"  name="kode_pt" style="background-color:white !important;" value="<?php if (isset($kode_pt)){echo trim($kode_pt);}?>">
                                <span class="input-group-btn">
                                    <button id="btn-site" class="btn btn-default" type="button" url="<?php echo site_url("payroll/getSiteList"); ?>">
                                        <i class="fa fa-chevron-down"></i>
                                    </button>
                                </span>
                            </div>
                        </div>
                         <div class="col-lg-4 col-md-9">
                            <div class="form-group">
                                <label>&nbsp</label>
                                    <input class="form-control" readonly="readonly" id="nama_pt" style=" cursor:none !important; background-color:white !important;" value="<?php if (isset($nama_pt)){echo trim($nama_pt);}?>">
                            </div>
                        </div>
                        <div class="col-lg-2 col-md-6">
                            <label>No. Asset</label>
                            <div class="input-group custom-search-form">
                                <input class="form-control" id="no_asset"  name="kode_asset" style="background-color:white !important;" value="<?php if (isset($no_asset)){echo trim($no_asset);}?>">
                                <span class="input-group-btn">
                                    <button id="btn-asset" class="btn btn-default" type="button">
                                        <i class="fa fa-chevron-down"></i>
                                    </button>
                                </span>
                            </div>
                        </div>
                        <div class="col-lg-4 col-md-8">
                            <label>&nbsp;</label>
                            <div class="form-group">
                                <input class="form-control" readonly="readonly" id="nama_asset" name="nama_asset" style="cursor:none !important; background-color:white !important;" value="<?php if (isset($nama_asset)){echo trim($nama_asset);}?>">
                            </div>
                        </div> 
                </div> 
                <div class="row">
                        <div class="col-md-2">
                            <label>Bulan</label>
                            <div class="input-group custom-search-form">                               
                                   <input class="form-control" id="input-bulan"  name="bulan" style="background-color:white !important;" >                    
                                  <span class="input-group-btn">
                                        <button id="btn-bulan" class="btn btn-default" type="button" >
                                            <i class="fa fa-chevron-down"></i>
                                        </button>
                                    </span>
                            </div>
                        </div>
                        <div class="col-md-2">
                            <label>&nbsp;</label>
                            <div class="form-group">
                                <input class="form-control" readonly="readonly" id="input-bulan-name" nama='bulan-name' style="cursor:none !important; background-color:white !important;">
                            </div>
                        </div>
                        <div class="col-lg-2 col-md-2">
                            <label>Tahun</label>
                                 <div class="input-group custom-search-form">  
                                   <input class="form-control" id="input-tahun"  name="tahun" style="background-color:white !important;" >                    
                                    <span class="input-group-btn">
                                        <button id="btn-tahun" class="btn btn-default" type="button" >
                                            <i class="fa fa-chevron-down"></i>
                                        </button>
                                    </span>
                            </div>                 
                        </div>
                        <div class="col-md-2">
                            <label>Kode Maintenance</label>
                            <div class="input-group custom-search-form" style="width:150px">                               
                                   <input class="form-control" id="kode_maintenance_report1"  name="kode_maintain1" style="background-color:white !important;" >                    
                                  <span class="input-group-btn">
                                        <button id="btn-maintenance-report1" class="btn btn-default" type="button" >
                                            <i class="fa fa-chevron-down"></i>
                                        </button>
                                    </span>
                            </div> 
                        </div>
                        <div class="col-md-4">
                            <label>&nbsp;</label>
                            <div class="form-group">
                                <input class="form-control" readonly="readonly" id="maintenance_name_1" nama='bulan-name' style="cursor:none !important; background-color:white !important;">
                            </div>
                        </div>                                     
                   </div>
                   <div class="row">
                        <div class="col-lg-6 col-md-6">
                        </div>
                        <div class="col-lg-6 col-md-6">
                            <b>s/d</b>
                        </div>
                   </div>
                   <div class="row">
                        <div class="col-lg-6 col-md-6">
                        </div>
                        <div class="col-md-2">
                            <div class="input-group custom-search-form" style="width:150px">                               
                                   <input class="form-control" id="kode_maintenance_report2"  name="kode_maintain2" style="background-color:white !important;" >                    
                                  <span class="input-group-btn">
                                        <button id="btn-maintenance-report2" class="btn btn-default" type="button" >
                                            <i class="fa fa-chevron-down"></i>
                                        </button>
                                    </span>
                            </div> 
                        </div>
                        <div class="col-md-4">
       
                            <div class="form-group">
                                <input class="form-control" readonly="readonly" id="maintenance_name_2" nama='bulan-name' style="cursor:none !important; background-color:white !important;">
                            </div>
                        </div>   
                   </div>
                 


                  
                
            <div class="row">&nbsp;</div>
                 <div class="row">
                <div class="col-md-5">
                    <button id="btn-submit1" name="aksi" value="1" type="submit" class="btn btn-primary" title="Cetak ke layar maintenance (ukuran Legal)" ><p class="fa fa-file-text" style="margin:0 0 0px;"></p></button>
                    <button id="btn-submit2" name="aksi" value="2" type="submit" class="btn btn-primary" title="Cetak ke layar maintenance" ><p class="fa fa-file-text" style="margin:0 0 0px;"></p></button>
                </div>

                </div>
            </form>         
    </div>
</div>


<div class="modal fade" id="global-modal" tabindex="-1" role="dialog" aria-labelledby="global-modal-label" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
                <br>
                <div class="input-group custom-search-form" >                   
                    <input type="text" class="form-control" placeholder="Search..." name="filterModal" id="searchModal1" title="tbl-sel-id-mandor">
                    <span class="input-group-btn">
                    <button class="btn btn-default" type="submit" id='search_modal' title='global-sel-id#searchModal1'>
                        <i class="fa fa-search"></i>
                    </button>                            
                    </span>
                </div>
            </div>
            <div id="modal-container">
                <div class="modal-body" style="max-height:420px; overflow-y:auto; cursor:pointer;">
                    <input type="hidden" id="tmp-no-lokasi">
                    <input type="text" id="temp-id" style="display:none;" value="" />
                    <table  class="table table-hover" id="global-sel-id">
                        <tbody>
                            
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        <!-- /.modal-content -->
    </div>
    <!-- /.modal-dialog -->
</div>

