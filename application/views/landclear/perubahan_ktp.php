 <?php
 $now = date('d/m/Y'); 
 $i=1;
 ?>
<style type="text/css">
    div.dataTables_wrapper { min-height: 300px; }
</style>
<script type="text/javascript" src="<?php echo base_url();?>js/popup_lc.js"></script>
<h1 class="page-header">Perubahan No KTP</h1>
 <h5><a href="<?php echo site_url('landclear');?>">Landclear</a> / Perubahan No KTP</h5>
<div class="panel panel-default">
    <div class="panel-heading">
        <div class="row">
            <div class="col-md-12">
                <div class="form-inline">
                    <center>
                        <label style="font-size:24px;">Perubahan No KTP</label>
                        <div class="form-group">
                             <div id="blok-key" class="col-md-2" <?php if (isset($flag) && $flag == '2'){echo trim("style='display:block;'");}else{echo trim("style='display:none;'");}?>>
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
            <form role="form" target="_blank" class="form-submit" method="POST"  action="<?php echo site_url('landclear/ktpbaru_post');?>" sync="-1">
                  <input type="hidden" id="urlData" value="<?php echo site_url('landclear/get_master_blok');?>">  
 
                  <div class="row">
                    <div class="col-xs-7 col-sm-6 col-md-4 col-lg-2">
                        <div class="form-group">
                            <div class="form-group">
                            <label>PT / SITE</label>
                                <div class="input-group custom-search-form">
                                <input class="form-control" id="input-site-id"  name="site_id" style="background-color:white !important; " url="<?php echo site_url("payroll/getSiteList"); ?>">
                                <span class="input-group-btn">
                                    <button id="btn-site" class="btn btn-default" type="button" url="<?php echo site_url("payroll/getSiteList"); ?>">
                                        <i class="fa fa-chevron-down"></i>
                                    </button>
                                </span>
                            </div>
                        </div>
                        </div>
                    </div>
                    <div class="col-xs-7 col-sm-7 col-md-7 col-lg-7">
                        <div class="form-group">
                            <label>&nbsp</label>
                                <input class="form-control" name="site_name" readonly="readonly" id="input-site-name" style=" cursor:none !important; background-color:white !important;" value="">
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-xs-7 col-sm-6 col-md-4 col-lg-4">
                        <div class="form-group">
                            <div class="form-group">
                            <label>No. KTP</label>
                                <div class="input-group custom-search-form">
                                <input class="form-control" id="input-ktp-id"  name="ktp" style="background-color:white !important; " url="<?php echo site_url("landclear/get_biodata_pemilik"); ?>">
                                <span class="input-group-btn">
                                    <button id="btn-ktp" class="btn btn-default" type="button" url="<?php echo site_url("landclear/get_biodata_pemilik"); ?>">
                                        <i class="fa fa-chevron-down"></i>
                                    </button>
                                </span>
                            </div>
                        </div>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-lg-2 col-md-3">
                        <div class="form-group">
                            <label>Umur</label>
                                <input class="form-control" name="umur" readonly="readonly" id="input-umur-id" >
                        </div>
                    </div>
                    <div class="col-lg-5 col-md-7">
                        <div class="form-group">
                            <label>Tempat, Tanggal Lahir</label>
                                <input class="form-control" name="ttl" readonly="readonly" id="input-ttl-id" >
                        </div>
                    </div>
      
                    <div class="col-lg-4 col-md-4">
                        <div class="form-group">
                            <label>Pekerjaan</label>
                                <input class="form-control" name="pekerjaan" readonly="readonly" id="input-pekerjaan-id" >
                        </div>
                    </div>
                    <div class="col-lg-2 col-md-3">
                        <div class="form-group">
                            <label>Status</label>
                                <input class="form-control" name="status" readonly="readonly" id="input-status-id" >
                        </div>
                    </div>
                    <div class="col-lg-5 col-md-5">
                        <div class="form-group">
                            <label>Alamat</label>
                                <input class="form-control" name="alamat_1" readonly="readonly" id="input-alamat-1" >
                        </div>
                    </div>
                    <div class="col-lg-4 col-md-5">
                        <div class="form-group">
                            <label>Telepon</label>
                                <input class="form-control" name="telepon" readonly="readonly" id="input-telepon" >
                        </div>
                    </div>
                    <div class="col-lg-2 col-md-3">
                        &nbsp;
                    </div>
                     <div class="col-lg-5 col-md-5">
                        <div class="form-group">
                            <label></label>
                                <input class="form-control" name="alamat_2" readonly="readonly" id="input-alamat-2" >
                        </div>
                    </div>
                </div>
                <div class="row">&nbsp;</div>
                 <div class="row">
                    <div class="col-lg-4 col-md-3">
                    <b>No ID KTP berubah menjadi :</b> 
                    <input class="form-control" name="ktp_baru"  id="input-ktpbaru-2" >
                    </div>
                </div>

                <div class="row">&nbsp;</div>
                <div class="row">

                    <div class="col-md-4" style="text-align:left" >
                         <button id="btn-proses" type="submit" name='aksi' value='5' class="btn btn-primary btn-sm" >Proses </button>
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
                <div class="input-group custom-search-form">                   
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
                    <input type="text" id="temp-id-perkiraan" style="display:none;" value="" />
                    <input type="text" id="temp-id-aktivitas" style="display:none;" value="" />
                    <input type="text" id="temp-id-lokasi" style="display:none;" value="" />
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
