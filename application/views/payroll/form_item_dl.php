<script type="text/javascript" src="<?php echo base_url();?>js/crud.js"></script>
<script type="text/javascript" src="<?php echo base_url();?>js/item_dl.js"></script>
<script type="text/javascript" src="<?php echo base_url();?>js/popup_payroll.js"></script>
<ul class="breadcrumb">
     <li><a href="<?php echo site_url('setup_master'); ?>">Setup</a></li>  
     <li><a href="#">Master Bagian</a></li>                    

</ul>
<div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
    <div class="panel panel-default">
        <div class="panel-heading">
       <div class="row">
            <div class="col-md-12 col-md-8">
                <div class="form-inline">
                    <center>
                        <label style="font-size:24px;"><h2 class='title'>Master Kelompok Item DL</h2></label>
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
           <form role="form" method="POST" class="form-submit" action="<?php echo site_url('payroll/itemdl_post'); ?>" sync="-1">
                <input type="hidden" id="selectedRow" value="">
                <input id="input-user-id" style="display:none;" value="<?php echo $this->session->userdata['logged_in']['iduser']; ?>">
                <input id="input-month-id" style="display:none;" value="<?php echo date("m"); ?>">
                <input id="input-year-id" style="display:none;" value="<?php echo  date("Y"); ?>">
                <input type="hidden" name="action" id="action"  value="<?php if(isset($action)){echo $action; }else{ echo "insert";} ?>">
                <input type="hidden" id="urlBatal" value="<?php echo site_url("payroll/update_flag_itemdl"); ?>">
                <input type="hidden" id="urlCetak" value="<?php echo site_url("setup_master/cetak_plafond"); ?>">
                <input type="hidden" id="urlLoad" value="<?php echo site_url("payroll/list_itemdl"); ?>"> 
                <input type="hidden" id="urlDelete" value="<?php echo site_url("payroll/itemdl_delete_detail"); ?>">
                <input type="text" id="urlPerkiraan"  style="display:none;" value="<?php echo site_url("accounting/list_perkiraan"); ?>"/> 

 

                <div class="row">&nbsp;</div>
                <div class="row">
                    <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                        <table id="fixed-table" class="table table-bordered table-hover"  style="margin-bottom:-5px;">
                            <thead>
                                <tr>
                                    <th>
                                        <input type="checkbox" id="check-all" class='detail' <?php if (isset($flag) && $flag=='2'){echo trim('disabled="disabled"');}?>/>
                                    </th>
                                    <th></th>
                                    <th>Kode Kelompok</th>
                                    <th >Nama Kelompok</th>
                                    <th >Kode Perkiraaan</th>                                    
                                    <th >Nama Perkiraaan</th>                                    
                                </tr>
                            </thead>
                            <tbody id="tbl-input-row">                                   
                                <tr id="0">
                                    <td align="center" valign="center" >
                                        <input type="checkbox" name="checkbox" class="detail"  id="chk-box0">
                                    </td>   
                                     <td> 
                                        <button id="btn-sync-a0" type="button" class="btn btn-sync btn-sm detail" value="0">
                                            <p id="sync-a0" class="fa  fa-rotate-right" style="margin:0 0 0px;"></p>
                                            <p id="de-sync-a0" class="fa  fa-refresh" style="margin:0 0 0px;display:none;" ></p>
                                        </button>
                                    </td>                                  
                                    <td>
                                        <input id="kode0" style="width:150px;" class="form-control detail"  name="kode[]" value="">
                                        <input type="hidden" id="hid_kode0" style="width:150px;" class="form-control"  name="hid_kode[]" value="">
                                    </td>
                                    <td>
                                        <input id="nama0" style="width:650px;" class="form-control detail"  name="nama[]" value="">
                                    </td>   
                                <td>
                                    <div class="input-group custom-search-form">
                                        <input id="input-account0"  name="account[]"  class="form-control detail   " style="cursor:pointer !important;width:150px;text-align:center;">
                                        <span class="input-group-btn">
                                            <button id="btn-account0" class="btn btn-default detail" type="button" >
                                                <i class="fa fa-chevron-down"></i>
                                            </button>
                                        </span>
                                    </div>
                                </td>
                                <td>
                                   <input id="input-desc0" readonly="readonly" name="desc[]"  class="form-control detail" style="cursor:pointer !important;width:500px;">
                                </td>                                
                                </tr>
                        </tbody>
                    </table>
                    </div>
                </div>
                <div class="col-xs-12">
                    <p id="jml">Jumlah Baris : 1</p>
                </div>
                <div class="row">&nbsp;</div>
                <div class="row">
                <div class="col-md-8 col-sm-8 col-lg-5 col-xs-7">
                    <button title="Tambah baris" id="btn-add-row" type="button" class="btn btn-primary btn-sm detail" data-toggle="tooltip" data-placement="top" title="Tambah Baris"   >
                        <p class="fa fa-plus" style="margin:0 0 0px;"></p>
                    </button>
<!--                     <a id='cetak-action'  style="color:white;" title="Cetak ke layar data PP">
                        <button type="button"  class="btn btn-primary btn-sm" >
                            <p class="fa fa-file-text" style="margin:0 0 0px;"></p>
                        </button>
                    </a> -->
                   

                    <!--<button type="button" class="btn btn-primary btn-sm" ><p class="fa fa-print" style="margin:0 0 0px;"></p></button>-->
                    <!--<button id="reset" type="reset" class="btn btn-danger" style="width:100px; margin-left:50%;">&nbsp;Reset </button>-->
                    <button title="Simpan" id="btnSimpan" type="button" class="btn btn-primary btn-sm detail" >
                        <p class="fa fa-save" style="margin:0 0 0px;"></p>
                    </button>
                </div>
                <div class="col-md-4 col-sm-4 col-xs-5 col-lg-4" style="text-align:right;">
                    <button id="btn-remove-row" type="button" class="btn btn-danger btn-sm detail" style="background-color:#dd4b39;" head="null#null" name="kode"   >Hapus Detail </button>
                    <button id="btnBatal" name="urlBatal#kode_pt#" type="button" class="btn btn-warning btn-sm" style="background-color:#C26304;">Batal Simpan</button>
                </div>
                </div>
           </form>
        </div>
        <!-- /.panel-body -->
    </div>
    <!-- /.panel -->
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