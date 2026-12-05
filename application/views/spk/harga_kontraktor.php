<script type="text/javascript" src="<?php echo base_url();?>js/crud.js"></script>
<script type="text/javascript" src="<?php echo base_url();?>js/popup_spk.js"></script>
<script type="text/javascript" src="<?php echo base_url();?>js/harga_kontraktor.js"></script>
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


<h1 class="page-header">Setup Harga Aktivitas Kontraktor</h1>
<h5><a href="<?php echo site_url('spk');?>">SPK</a> / Setup Harga Aktivitas Kontraktor</h5>
<div class="panel panel-default">
    <div class="panel-heading">
       <div class="row">
            <div class="col-md-12">
                <div class="form-inline">
                    <center>
                        <label style="font-size:24px;">Setup Harga Aktivitas Kontraktor</label>
                        <div class="form-group">
                   
                        </div>
                    </center>
                </div>
            </div>
        </div>
    </div>
    <div class="panel-body">
        <div class="backdrop"></div><div class="modals"><img src="<?php echo base_url();?>/img/loading.gif" alt="" title="" /></div>
        <form role="form" method="POST" action="<?php echo site_url('spk/harga_kontraktor_insert'); ?>"  method="POST" class="form-submit" name="" sync="-1">
           <input type="text" id="selectedRow" name="selectedRow" value="0" style="display:none;"/>
           <input type="text" id="urlLoad"  style="display:none;" value="<?php echo site_url("spk/load_harga_kontraktor"); ?>"/>
           <input type="text" id="urlBatal"   style="display:none;" value="<?php echo site_url("spk/update_flag_harga_kontraktor"); ?>"/>
           <input type="text" id="urlDelete"   style="display:none;" value="<?php echo site_url("spk/harga_kontraktor_delete_detail"); ?>"/>
           <input type="text" id="urlCetak"   style="display:none;" value="<?php echo site_url("spk/cetak_harga_kontraktor"); ?>"/>
           <input type="text" id="urlAktivitas"  style="display:none;" value="<?php echo site_url("accounting/list_aktivitas"); ?>"/>
           
           <div class="row">           
                <div class="col-md-2 col-sm-2 col-xs-3">
                    <label>PT / SITE</label>
                    <div class="input-group custom-search-form">
                        <input class="form-control" id="input-site-id"  name="site-id" >
                        <span class="input-group-btn">
                            <button id="btn-site" class="btn btn-default" type="button" url="<?php echo site_url("payroll/getSiteList"); ?>">
                                <i class="fa fa-chevron-down"></i>
                            </button>
                        </span>
                    </div>                 
                </div>
                <div class="col-md-7 col-sm-7 col-xs-7">
                    <div class="form-group">
                        <label>&nbsp</label>
                            <input class="form-control" readonly="readonly" id="input-site-name" style=" cursor:none !important; background-color:white !important;" >
                    </div>
                </div> 
            </div>
            <div class="row">           
                <div class="col-md-2 col-sm-2 col-xs-3">
                    <label>Kode Kontraktor</label>
                    <div class="input-group custom-search-form">
                        <input class="form-control" id="input-kode-kontraktor"  name="kode_kontraktor" >
                        <span class="input-group-btn">
                            <button id="btn-kode-kontraktor" class="btn btn-default" type="button" url="<?php echo site_url("spk/load_master_kontraktor"); ?>">
                                <i class="fa fa-chevron-down"></i>
                            </button>
                        </span>
                    </div>                 
                </div>
                <div class="col-md-7 col-sm-7 col-xs-7">
                    <div class="form-group">
                        <label>&nbsp</label>
                            <input class="form-control" readonly="readonly" id="input-nama-kontraktor" style=" cursor:none !important; background-color:white !important;" >
                    </div>
                </div> 
            </div>
            <div class="row">           
                <div class="col-md-2 col-sm-2 col-xs-3">
                    <label>Departemen</label>
                    <div class="input-group custom-search-form">
                        <input class="form-control" id="input-dept"  name="dept" >
                        <span class="input-group-btn">
                            <button id="btn-dept" class="btn btn-default" type="button" url="<?php echo site_url("accounting/list_dept"); ?>">
                                <i class="fa fa-chevron-down"></i>
                            </button>
                        </span>
                    </div>                 
                </div>
                <div class="col-md-7 col-sm-7 col-xs-7">
                    <div class="form-group">
                        <label>&nbsp</label>
                            <input class="form-control" readonly="readonly" id="input-nama-dept" style=" cursor:none !important; background-color:white !important;" >
                    </div>
                </div> 
            </div>
           
            <div class="row">
               
                     
            </div>
            <div class="row">&nbsp;</div>
            <div class="col-md-12 col-lg-12" style="margin-top:20px;">
                <div class="backdrop2"></div><div class="modals2"><img src="<?php echo base_url();?>/img/loading.gif" alt="" title="" /></div>
               <div class="row table-responsive" id="table-row"> 
                    <table id="fixed-table" class="table table-bordered table-hover"  style="margin-bottom:-5px;width:1100px;">
                        <thead>
                            <tr>
                                <th>
                                    <input type="checkbox" id="check-all"/>
                                </th>
                                <th></th>
                                <th>Kode</th>
                                <th>Aktivitas</th>
                                <th>Harga</th>                  
                            </tr>
                        </thead>
                        <tbody id="tbl-input-row">
                            <tr id="0">
                                <td class="bottom">
                                    <input id="chk-box0" type="checkbox" />
                                </td>
                                <td class="bottom"> 
                                    <button id="btn-sync-a0" type="button" class="btn btn-sync btn-sm detail" act="setup">
                                        <p id="sync-a0" class="fa  fa-rotate-right" style="margin:0 0 0px;"></p>
                                        <p id="de-sync-a0" class="fa  fa-refresh" style="margin:0 0 0px;display:none;" ></p>
                                    </button>
                                </td>
                                <td>                                   
                                    <div class="input-group custom-search-form">
                                        <input id="input-kode-activity0"  name="kode_activity[]"  class="form-control detail activity" >
                                        <input type="hidden" id="hid-activity0"  name="hid_kode_activity[]"  class="form-control detail">
                                        <span class="input-group-btn">
                                            <button id="btn-kode-activity" class="btn detail btn-default" type="button" >
                                                <i class="fa fa-chevron-down"></i>
                                            </button>
                                        </span>
                                    </div>
                                </td>
                                <td>
                                    <input id="input-nama-activity0" name="nama_activity[]" class="form-control detail" style="width:600px"> 
                                </td>

                                <td>
                                    <input id="input-harga0" name="harga[]" class="form-control detail currency2" style="text-align:right" > 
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
                <div class="col-lg-9 col-md-8">
                    <button id="btn-add-row" type="button" class="btn btn-primary btn-sm "  data-toggle="tooltip" data-placement="top" title="Tambah Baris">
                        <p class="fa fa-plus" style="margin:0 0 0px;"></p>
                    </button>
                    <a id='cetak-action' href="#" style="color:white;" title="Cetak ke layar barang asset">
                        <button  type="button"  class="btn btn-primary btn-sm" >
                            <p class="fa fa-file-text" style="margin:0 0 0px;"></p>
                        </button>
                    </a>
                    <!--<button type="button" class="btn btn-primary btn-sm" ><p class="fa fa-print" style="margin:0 0 0px;"></p></button>-->
                    
                    <!--<button id="reset" type="reset" class="btn btn-danger" style="width:100px; margin-left:50%;">&nbsp;Reset </button>-->
                    <button id="btnSimpan" type="button" class="btn btn-primary btn-sm " title="Simpan">
                        <p class="fa fa-save" style="margin:0 0 0px;"></p>
                    </button>
                </div>
                <div class="col-lg-3 col-md-4">
                    <button id="btn-remove-row" type="button" name="input-kode-perkiraan" head="input-site-id#input-kode-kontraktor#input-dept" class="btn btn-danger btn-sm " style="background-color:#dd4b39;" >Hapus Detail </button>
                    <button id="btnBatalSetup" type="button" class="btn btn-warning btn-sm" style="background-color:#C26304;" name="urlBatal#input-site-id#input-kode-kontraktor#input-dept">Batal Simpan</button>
                    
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
                <input type="text" id="temp-id-perkiraan" style="display:none;" value="" />
                <input type="text" id="temp-id-aktivitas" style="display:none;" value="" />
                <div class="modal-body" style="max-height:420px; overflow-y:auto; cursor:pointer;">
                    <table  class="table table-hover" id="global-sel-id">
                       
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
