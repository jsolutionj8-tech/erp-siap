
<script type="text/javascript" src="<?php echo base_url();?>js/crud.js"></script>
<script type="text/javascript" src="<?php echo base_url();?>js/spa.js"></script>
<script type="text/javascript" src="<?php echo base_url();?>js/popup_accounting.js"></script>
<style type="text/css">
    div.dataTables_wrapper { min-height: 300px; }
    .textContainer{
        background-color:rgba(0,0,0,0) !important;
        border:none !important;

    }

    .top{
       border-top: none !important;
    }

    .bottom{
        border-bottom: none !important;
    }

</style>
<!-- untuk commit -->


<h5><a href="<?php echo site_url('accounting');?>">Accounting</a> / Saldo Awal Kode Perkiraan</h5>
<div class="panel panel-default">
    <div class="panel-heading">
       <div class="row">
            <div class="col-md-12">
                <div class="form-inline">
                    <center>
                        <label><h2>Saldo Awal Kode Perkiraan</h2></label>
                        <div class="form-group">
                   
                        </div>
                    </center>
                </div>
            </div>
        </div>
    </div>
    <div class="panel-body">
        <div class="backdrop"></div><div class="modals"><img src="<?php echo base_url();?>/img/loading.gif" alt="" title="" /></div>
        <form role="form" method="POST" action="<?php echo site_url('accounting/saldo_awal_insert'); ?>"  method="POST" class="form-submit" name="" sync="-1">
            <input type="text" id="selectedRow" name="selectedRow" value="0" style="display:none;"/>
            <input type="text" id="urlLoad"  style="display:none;" value="<?php echo site_url("accounting/load_saldo_awal"); ?>"/>
            <input type="text" id="urlSaldo"   style="display:none;" value="<?php echo site_url("accounting/proses_saldo_awal"); ?>"/>
            <input type="text" id="urlReverse"   style="display:none;" value="<?php echo site_url("accounting/reverse_saldo_awal"); ?>"/>
             <input type="text" id="urlCetak"   style="display:none;" value="<?php echo site_url("accounting/cetak_saldo_awal"); ?>"/>
             <input type="hidden" id="urlDelete" value="<?php echo site_url("accounting/sap_delete_detail"); ?>">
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
                <div class="col-xs-4">
                    <div class="form-group">
                        <label>&nbsp</label>
                            <input class="form-control" readonly="readonly" id="input-site-name" style=" cursor:none !important; background-color:white !important;" >
                    </div>
                </div>
                <div class="col-xs-3">
                    <div class="form-group">
                        <label>ID Posting</label><br>
                            <input class="form-control" id="id_posting"  name="id_posting" style="display:inline;margin-right:30px" readonly="readonly">                    
                     </div>
                </div>   
               
            </div>
            <div class="row">
               <div class="col-lg-2 col-md-3">
                    <div class="form-group">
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
                </div>
                <div class="col-xs-2">
                    <div class="form-group">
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
                </div>  
                <div class="col-lg-2 col-md-3">
                    <div class="form-group">                                 
                                <label>Kode Perkiraan</label>
                                <div class="input-group custom-search-form">    
                                        <input class="form-control site heading "  id="input-perkiraan-id" style=" background-color:white !important;" name="perkiraan"></td>
                                       <span class="input-group-btn">
                                       <button id="btn-perkiraan" class="btn btn-default" type="button" url="<?php echo site_url("accounting/list_perkiraan"); ?>">
                                            <i class="fa fa-chevron-down"></i>
                                        </button>
                                    </span>
                                </div>
                            </div>                 
                </div> 
                <div class="col-xs-3">
                    <div class="form-group">
                        <label>Tgl.Posting</label><br>
                            <input class="form-control" id="tgl_posting"  readonly="readonly" name="tgl_posting" style="display:inline;margin-right:30px" readonly="readonly">                    
                     </div>
                </div>               
            </div>
            <div class="row">
               
                     
            </div>
            <div class="row">&nbsp;</div>
            <div class="col-md-12" style="margin-top:20px;">
                <div class="backdrop2"></div><div class="modals2"><img src="<?php echo base_url();?>/img/loading.gif" alt="" title="" /></div>
                <div class="row" id="table-row">
                    <table id="fixed-table" class="table table-bordered table-hover"  style="margin-bottom:-5px;">
                        <thead>
                            <tr>
                                <th style="width:10px;">
                                    <input type="checkbox" id="check-all"/>
                                </th>
                                <th></th>
                                <th>Account</th>
                                <th>Description</th>
                                <th>Saldo Awal</th>
                                <th>Jumlah</th>
                                <th>Saldo Akhir</th>
                              
                            </tr>
                        </thead>
                        <tbody id="tbl-input-row">
                            <tr id="0">
                                <td class="bottom">
                                    <input id="chk-box0" type="checkbox" />
                                </td>
                                <td class="bottom"> 
                                    <button id="btn-sync-a0" type="button" class="btn btn-sync btn-sm detail" >
                                        <p id="sync-a0" class="fa  fa-rotate-right" style="margin:0 0 0px;"></p>
                                        <p id="de-sync-a0" class="fa  fa-refresh" style="margin:0 0 0px;display:none;" ></p>
                                    </button>
                                </td>
                                <td>
                                    <input id="input-account0"  name="account[]"  class="form-control detail" style="width:150px;" >
                                    <input type="hidden" id="hid-account0"  name="hid_account[]"  class="form-control detail" style="width:150px;" >
                                </td>
                                <td>
                                    <input id="input-desc0" name="description[]" class="form-control detail " style="width:300px;">
                                </td>
                                <td>
                                    <input id="input-saldo-awal0" name="saldo_awal[]" class="form-control detail currency" style="width:120px;">
                                </td>
                                <td>
                                    <input id="input-jumlah0" name="jumlah[]" class="form-control detail currency" style="width:120px;">
                                </td>
                                <td>
                                    <input id="input-saldo-akhir0" name="saldo_akhir[]" class="form-control detail currency" style="width:120px;">
                                </td>
                                
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
            <div class="row">
                <div class="col-md-12">
                    <p id="jml">Jumlah Baris :1</p>
                </div>
            </div>

            <div class="row">
                <div class="col-lg-8 col-md-7">
                   <!--  <button id="btn-add-row" type="button" class="btn btn-primary btn-sm "  data-toggle="tooltip" data-placement="top" title="Tambah Baris">
                        <p class="fa fa-plus" style="margin:0 0 0px;"></p>
                    </button> -->
                    <a id='cetak-action' href="#" style="color:white;" title="Cetak ke layar saldo awal">
                        <button  type="button"  class="btn btn-primary btn-sm" >
                            <p class="fa fa-file-text" style="margin:0 0 0px;"></p>
                        </button>
                    </a>
                    <!--<button type="button" class="btn btn-primary btn-sm" ><p class="fa fa-print" style="margin:0 0 0px;"></p></button>-->
                    
                    <!--<button id="reset" type="reset" class="btn btn-danger" style="width:100px; margin-left:50%;">&nbsp;Reset </button>-->
               <!--      <button id="btnSimpan" type="button" class="btn btn-primary btn-sm " title="Simpan">
                        <p class="fa fa-save" style="margin:0 0 0px;"></p>
                    </button> -->
                </div>
                <div class="col-lg-4 col-md-5">
                     <button id="btn-remove-row" type="button" class="btn btn-danger btn-sm detail" style="background-color:#dd4b39;" head="input-site-id#input-tahun#input-bulan" name="input-account"  >Hapus Detail </button>
                    <button id="btnReverse" type="button" name="input-kode"  class="btn btn-danger btn-sm " style="background-color:#dd4b39;" >REVERSE </button>
                    
                    <button id="btnPosting" type="button" class="btn btn-warning btn-sm detail" style="background-color:#C26304;" >POSTING</button>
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
                <input type="text" id="temp-id-barcode" style="display:none;" value="" />
                <input type="text" id="temp-id-supplier" style="display:none;" value="" />
                <input type="text" id="temp-id-pic" style="display:none;" value="" />
                <input type="text" id="temp-id-status" style="display:none;" value="" />
                <input type="text" id="temp-id-lokasi" style="display:none;" value="" />

                <div class="modal-body" style="max-height:420px; overflow-y:auto; cursor:pointer;">
                    <table  class="table table-hover" id="global-sel-id">
                       
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

