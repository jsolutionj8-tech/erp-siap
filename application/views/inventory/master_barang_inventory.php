<script type="text/javascript" src="<?php echo base_url();?>js/crud.js"></script>
<script type="text/javascript" src="<?php echo base_url();?>js/barcode.js"></script>
<script type="text/javascript" src="<?php echo base_url();?>js/popup_inventory.js"></script>
<script type="text/javascript" src="<?php echo base_url();?>js/master_barang.js"></script>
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


<h1 class="page-header">Master Barang Inventory</h1>
<h5><a href="<?php echo site_url('inventory');?>">Inventory</a> / Master Barang Inventory</h5>
<div class="panel panel-default">
    <div class="panel-heading">
       <div class="row">
            <div class="col-md-12">
                <div class="form-inline">
                    <center>
                        <label>Master Barang Inventory</label>
                        <div class="form-group">                
                        </div>
                    </center>
                </div>
            </div>
        </div>
    </div>
    <div class="panel-body">
        <div class="backdrop"></div><div class="modals"><img src="<?php echo base_url();?>/img/loading.gif" alt="" title="" /></div>
        <form role="form" method="POST" action="<?php echo site_url('inventory/master_barang_insert'); ?>"  method="POST" class="form-submit" name="" sync="-1">
            <input type="text" id="selectedRow" name="selectedRow" value="0" style="display:none;"/>
            <input type="hidden" id="urlLoad" value="<?php echo site_url('inventory/list_master_barang'); ?>">
            <input type="hidden" id="urlBatal" value="<?php echo site_url("inventory/update_flag_inventory"); ?>">
             <input type="hidden" id="urlCetak" value="<?php echo site_url("inventory/cetak_inventory"); ?>">
            <input type="hidden" value="<?php echo site_url('inventory/deleteInventoryBaris')?>" id="urlDelete">
            <input type="hidden" id="urlDeleteSeluruh" value="<?php echo site_url("inventory/deleteInventoryBarisSeluruh"); ?>">  
            <input type="hiddens" id="urlBarcode" style="display:none;" value="<?php echo site_url("inventory/list_master_barang");?>" /> 
            <input type="text" id="urlPerkiraan"  style="display:none;" value="<?php echo site_url("accounting/list_perkiraan"); ?>"/> 
            <input type="text" id="urlSatuan"  style="display:none;" value="<?php echo site_url("inventory/grup_satuan"); ?>"/>              
            <div class="row">           
                <div class="col-lg-2 col-md-3">
                        <div class="form-group">
                            <label>PT / SITE</label>
                                <div class="input-group custom-search-form">
                                <input class="form-control " id="input-site-id"  name="site-id" value="<?php if (isset($kode_pt)){echo trim($kode_pt);}?>" >
                                <span class="input-group-btn ">
                                    <button id="btn-site" class="btn btn-default " type="button" url="<?php echo site_url("payroll/getSiteList"); ?>" >
                                        <i class="fa fa-chevron-down"></i>
                                    </button>
                                </span>
                            </div>
                        </div>
                    </div>
                     <div class="col-lg-4 col-md-4">
                        <div class="form-group">
                            <label>&nbsp</label>
                                <input class="form-control" readonly="readonly" id="input-site-name" style=" cursor:none !important; background-color:white !important;" value="<?php if (isset($nama_pt)){echo trim($nama_pt);}?>" >
                        </div>
                     </div>
                <div class="col-lg-3 col-md-4">
                    <div class="form-group">
                        <label>Cetak Barcode -> Copies</label><br>
                            <input class="form-control" id="input-barcode-id"  name="barcode-id" style="width:50px;background-color:white !important;display:inline;margin-right:30px" value='1'>                    
                            <button id="btn-barcode" type="button" class="btn btn-success btn-sm" >Tabel </button>
                      
                 
                    </div>
                </div>   
               
            </div>
            <div class="row">
                <div class="col-lg-2 col-md-3">
                    <div class="form-group">
                            <label>lokasi</label>
                                <div class="input-group custom-search-form">
                                <input class="form-control" id="input-dept-id" readonly="readonly" name="dept-id" style="cursor:pointer !important;background-color:white !important;" url="<?php echo site_url("payroll/getSiteList"); ?>">                    
                                <span class="input-group-btn ">
                                    <button id="btn-dept" class="btn btn-default " type="button" url="<?php echo site_url('setup/list_lokasi'); ?>" >
                                        <i class="fa fa-chevron-down"></i>
                                    </button>
                                </span>
                            </div>
                        </div>
                </div>
                 <div class="col-lg-4 col-md-4">
                    <div class="form-group">
                        <label>&nbsp</label>
                            <input class="form-control" readonly="readonly" id="input-dept-name" style=" cursor:none !important; background-color:white !important;" >
                    </div>
                 </div>
                              
            </div>
            <div class="row">
                <div class="col-lg-2 col-md-3">
                    <div class="form-group">
                            <label>Kode Jenis Barang</label>
                                <div class="input-group custom-search-form">
                                <input class="form-control" id="input-jenis-id" readonly="readonly" name="jenis-id" style="cursor:pointer !important;background-color:white !important;" url="<?php echo site_url("inventory/get_jenis_barang2/1"); ?>">                    
                                <span class="input-group-btn ">
                                    <button id="btn-jenis" class="btn btn-default " type="button" url="<?php echo site_url("inventory/get_jenis_barang2/1"); ?>" >
                                        <i class="fa fa-chevron-down"></i>
                                    </button>
                                </span>
                            </div>
                        </div>
                </div>
                 <div class="col-lg-4 col-md-4">
                    <div class="form-group">
                        <label>&nbsp</label>
                            <input class="form-control" readonly="readonly" id="input-jenis-name" style=" cursor:none !important; background-color:white !important;" >
                    </div>
                 </div>                             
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
                                <th>Barcode</th>
                                <th>Kode</th>
                                <th>Kode Perkiraan</th>
                                <th>Nama Perkiraan</th>
                                <th>Nama Barang</th>
                                <th>PCS</th>
                                <th>Is Asset</th>
                            </tr>
                        </thead>
                        <tbody id="tbl-input-row">
                            <tr id="0">
                                <td class="bottom">
                                    <input id="chk-box0" type="checkbox" />
                                    <input type='hidden' id="input-stok0" name="stok[]" class="form-control  detail" readonly  style="width:125px;text-align:right" value="0">
                                    <input type='hidden' id="input-hpp0" name="harga_pokok[]" readonly class="form-control currency detail" style="width:125px;text-align:right" value="0">
                                </td>
                                <td class="bottom"> 
                                    <button id="btn-sync-a0" type="button" class="btn btn-sync btn-sm detail" act="setup">
                                        <p id="sync-a0" class="fa  fa-rotate-right" style="margin:0 0 0px;"></p>
                                        <p id="de-sync-a0" class="fa  fa-refresh" style="margin:0 0 0px;display:none;" ></p>
                                    </button>
                                </td>
                                <td>
                                    <input id="input-barcode0"  name="barcode[]"  class="form-control detail" style="width:150px;" >
                                    <input type="hidden" id="hid-barcode0"  name="hid_barcode[]"  class="form-control detail" style="width:150px;" >
                                </td>
                                <td>
                                    <input id="input-kode0" name="kode[]" class="form-control detail number" style="width:150px;">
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
                                <td>
                                   <input id="input-nama0" name="nama[]" class="form-control detail" style="width:450px;">
                                </td>
                                <td>
                                    <div class="input-group custom-search-form">
                                        <input class="primary-key form-control width-100 detail" id="input-pcs0" name="pcs[]" readonly="readonly">
                                        <span class="input-group-btn">
                                            <button id="btn-satuan0" class="btn btn-default btn-modal detail" type="button" url="<?php echo site_url('inventory/grup_satuan'); ?>" label="LIST SATUAN" attr-required="" attr-coloumn="satuan" attr-table="satuan" attr-target="list_satuan0">
                                                <i class="fa fa-chevron-down"></i>
                                            </button>
                                        </span>
                                    </div>                                   
                                </td>
                                <td>
                                   <input id="check-asset0" type="checkbox"  class="detail"  />
                                    <input id="chck_asset0" name="hc[]" value='f' style="display:none;"/>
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
                    <a id='cetak-action' href="#" style="color:white;" title="Cetak ke layar barang inventory ">
                        <button  type="button"  class="btn btn-primary btn-sm" >
                            <p class="fa fa-file-text" style="margin:0 0 0px;"></p>
                        </button>
                    </a>
                    <!--<button type="button" class="btn btn-primary btn-sm" ><p class="fa fa-print" style="margin:0 0 0px;"></p></button>-->
                    
                    <!--<button id="reset" type="reset" class="btn btn-danger" style="width:100px; margin-left:50%;">&nbsp;Reset </button>-->
                    <button id="btnSimpan" type="button" class="btn btn-primary btn-sm " title="simpan">
                        <p class="fa fa-save" style="margin:0 0 0px;"></p>
                    </button>
                </div>
                <div class="col-lg-3 col-md-4">
                    <button id="btn-remove-row" type="button" name="input-kode" head="input-site-id#input-dept-id#input-jenis-id" class="btn btn-danger btn-sm " style="background-color:#dd4b39;" head="input-site-id">Hapus Detail </button>
                    
                    <button id="btnBatalSetup" type="button" class="btn btn-warning btn-sm" style="background-color:#C26304;" name="urlBatal#input-site-id#input-dept-id#input-jenis-id">Batal Simpan</button>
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
<div class="modal fade" id="barcode-modal" tabindex="-1" role="dialog" aria-labelledby="global-modal-label" aria-hidden="true">
    <div class="modal-dialog" id="modal-large">
        <div id="global-modal-content" class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
                <h4 class="modal-title" id="global-modal-label">Tabel Temporary Pencetakan Barcode</h4>
                <div>&nbsp;</div>
           
            </div>
            <div id="modal-container">
                <div class="modal-body" style="max-height:420px; overflow-y:auto; cursor:pointer;">
                    <form role="form" method="POST" action="<?php echo site_url('inventory/barcode_temp_insert'); ?>"  method="POST" class="form-submits" name="" sync="-1" target="_blank">
                    <table id="fixed-table2" class="table table-bordered table-hover"  style="margin-bottom:-5px;">
                        <thead>
                            <tr>
                                <th style="width:10px;">
                                    <input type="checkbox" id="check-all-br"/>
                                </th>
                           
                                <th>Barcode</th>
                                <th>Jenis</th>
                                <th>Kode Barang</th>
                                <th>Nama Barang</th>
                            </tr>
                        </thead>
                        <tbody id="tbl-input-row-br">
                            <tr id="0">
                                <td class="bottom">
                                    <input id="chk-brbox0" type="checkbox" class="br_detail"/>
                                </td>
                               
                                <td>
                                    <input id="input-brbarcode0"  name="br_barcode[]"   class="form-control br_detail" style="cursor:pointer !important;width:150px;" url="<?php echo site_url('inventory/list_master_barang');?>">
                                    <input type="hidden" id="hid-barcode0"  name="hid_barcode[]"  class="form-control" style="width:150px;" >
                                </td>
                                <td>
                                    <input id="input-brjenis0" name="br_jenis[]"  class="form-control br_detail number" style="cursor:pointer !important;width:100px;">
                                </td>
                                <td>
                                   <input id="input-brkode0" name="br_kode[]"  class="form-control br_detail" style="cursor:pointer !important;width:100px;">
                                </td>
                                <td>
                                   <input id="input-brnama0" name="br_nama[]"  class="form-control br_detail" style="cursor:pointer !important;width:700px;">
                                </td>
                            </tr>
                        </tbody>
                    </table>

                   
                </div>

                <div class="modal-footer">
                     <button title="Tambah baris" id="btn-add-row-br" type="button" class="btn btn-primary btn-sm detail" data-toggle="tooltip" data-placement="top" title="Tambah Baris" <?php if (isset($flag) && $flag=='2'){echo trim('disabled="disabled"');}?>>
                        <p class="fa fa-plus" style="margin:0 0 0px;"></p>
                    </button>
                    <button type="reset" class="btn btn-default btn-sm" data-dismiss="modal" id="btn-modal" >Keluar</button>
                    <button id="btn-remove-row-br" type="button" class="btn btn-danger btn-sm detail" style="background-color:#dd4b39;"  name="input-npk-idkar" >Hapus Detail </button>
                    <button id="btn-remove-row-all-br" type="button" class="btn btn-danger btn-sm detail" style="background-color:#cb2027;" name="input-npk-id#null#null">Hapus Detail Keseluruhan </button>
                    <button id="btn-cetak-br" name="urlBatal#input-npk-id" type="button" class="btn btn-success btn-sm"  >Cetak Barcode</button>
                </div>
                </form>
            </div>
        </div>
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
                <input type="text" id="temp-id-perkiraan" style="display:none;" value="" />
                <input type="text" id="temp-id-satuan" style="display:none;" value="" />

                <div class="modal-body" style="max-height:420px; overflow-y:auto; cursor:pointer;">
                    <table  class="table table-hover" id="global-sel-id">
                       
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

