<script type="text/javascript" src="<?php echo base_url();?>js/crud.js"></script>
<script type="text/javascript" src="<?php echo base_url();?>js/crud_br.js"></script>
<script type="text/javascript" src="<?php echo base_url();?>js/soj.js"></script>
<script type="text/javascript" src="<?php echo base_url();?>js/popup_accounting.js"></script>
<script type="text/javascript" src="<?php echo base_url();?>js/setup_jurnal.js"></script>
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


<h1 class="page-header">Setup Otomatis Jurnal</h1>
<h5><a href="<?php echo site_url('accounting');?>">Accounting</a> / Setup Otomatis Jurnal</h5>
<div class="panel panel-default">
    <div class="panel-heading">
       <div class="row">
            <div class="col-md-12">
                <div class="form-inline">
                    <center>
                        <label style="font-size:24px;">Setup Otomatis Jurnal</label>
                        <div class="form-group">
                   
                        </div>
                    </center>
                </div>
            </div>
        </div>
    </div>
    <div class="panel-body">
        <div class="backdrop"></div><div class="modals"><img src="<?php echo base_url();?>/img/loading.gif" alt="" title="" /></div>
        <form role="form" method="POST" action="<?php echo site_url('accounting/otomatis_jurnal_insert'); ?>"  method="POST" class="form-submit" name="" sync="-1">
            <input type="text" id="selectedRow" name="selectedRow" value="0" style="display:none;"/>
            <input type="text" id="urlLoad"  style="display:none;" value="<?php echo site_url("accounting/load_jurnal_otomatis"); ?>"/>
             <input type="text" id="urlLoadBr"  style="display:none;" value="<?php echo site_url("accounting/load_setup_jurnal"); ?>"/>
            <input type="text" id="urlSaldo"   style="display:none;" value="<?php echo site_url("accounting/proses_saldo_awal"); ?>"/>
            <input type="text" id="urlPerkiraan"  style="display:none;" value="<?php echo site_url("accounting/list_perkiraan"); ?>"/>
            <input type="text" id="urlAktivitas"  style="display:none;" value="<?php echo site_url("accounting/list_aktivitas"); ?>"/>
            <input type="text" id="urlCetak"   style="display:none;" value="<?php echo site_url("accounting/cetak_jurnal_otomatis"); ?>"/>
             <input type="text" id="urlBatal"   style="display:none;" value="<?php echo site_url("accounting/update_flag_jurnal_otomatis"); ?>"/>
              <input type="text" id="urlBatalBr"   style="display:none;" value="<?php echo site_url("accounting/update_flag_setup_jurnal"); ?>"/>
              <input type="text" id="urlDelete"   style="display:none;" value="<?php echo site_url("accounting/jurnal_otomatis_delete_detail"); ?>"/>
                <input type="text" id="urlDeleteBr"   style="display:none;" value="<?php echo site_url("accounting/setup_jurnal_detail"); ?>"/>
       
          <div class="row">           
                <div class="col-lg-2 col-md-3">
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
                <div class="col-xs-4">
                    <div class="form-group">
                        <label>&nbsp</label>
                            <input class="form-control" readonly="readonly" id="input-site-name" style=" cursor:none !important; background-color:white !important;" >
                    </div>
                </div>    
                <div class="col-xs-2">
                    <div class="form-group">
                        <label>&nbsp</label><br>
                            <button id="btnSetup" type="button" class="btn btn-primary btn-sm ">Setup Jurnal </button>           
                    </div>                     
                </div> 
            </div>
            <div class="row">           
                <div class="col-lg-2 col-md-3">
                    <label>Jenis Jurnal</label>
                    <div class="input-group custom-search-form">
                        <input class="form-control" id="input-jenis-id"  name="jenis-id" >                    
                        <span class="input-group-btn">
                            <button id="btn-jenis" class="btn btn-default" type="button" url="<?php echo site_url("accounting/list_jenis_jurnal"); ?>">
                                <i class="fa fa-chevron-down"></i>
                            </button>
                        </span>
                    </div>                  
                </div>
                <div class="col-xs-4">
                    <div class="form-group">
                        <label>&nbsp;</label>
                            <input class="form-control" readonly="readonly" id="input-jenis-name" style=" cursor:none !important; background-color:white !important;" >
                    </div>
                </div>   
                <div class="col-xs-2">
                    <div class="form-group">
                        <label>&nbsp;</label>
                            <button id="btnTambahkan" type="button" class="btn btn-primary btn-sm "  >Tambahkan ke Seluruh PT</button>           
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
                                    <input type="checkbox" id="check-all" class='detail'/>
                                </th> 
                                <th></th>
                                <th>Lokasi</th>
                                <th>Kode</th>
                                <th>Nama Perkiraan</th>
                                <th>Kode Aktivitas</th>
                                <th>STS</th>
                                <th>Kel.</th>
                                <th>Keterangan</th>
                              
                            </tr>
                        </thead>
                        <tbody id="tbl-input-row">
                            <tr id="0">
                                <td class="bottom">
                                    <input id="chk-box0" type="checkbox" class="detail" />
                                </td>
                                <td class="bottom"> 
                                    <button id="btn-sync-a0" type="button" class="btn btn-sync btn-sm detail" act="setup">
                                        <p id="sync-a0" class="fa  fa-rotate-right" style="margin:0 0 0px;"></p>
                                        <p id="de-sync-a0" class="fa  fa-refresh" style="margin:0 0 0px;display:none;" ></p>
                                    </button>
                                </td>
                                <td>
                                    <input id="input-lokasi0" name="lokasi[]" class="form-control detail " style="width:50px;" readonly="readonly" value='101'>
                                </td>
                                <td>
                                    <div class="input-group custom-search-form">
                                        <input id="input-account0"  name="kode_perkiraan[]"  class="form-control detail account" style="width:150px;cursor: pointer !important;" >
                                        <input type="hidden" id="hid-account0"  name="hid_kode_perkiraan[]"  class="form-control detail" style="width:150px;" >
                                        <span class="input-group-btn">
                                            <button id="btn-account0" class="btn btn-default" type="button" >
                                                <i class="fa fa-chevron-down"></i>
                                            </button>
                                        </span>
                                    </div>   
                                </td>
                                <td>
                                    <input id="input-desc0" name="description[]" class="form-control detail " style="width:450px;" readonly="readonly"> 
                                </td>
                                <td>
                                    <div class="input-group custom-search-form">
                                        <input id="input-kode-aktv0" name="kode_aktivitas[]" class="form-control detail activity" style="width:120px;cursor: pointer !important;">
                                        <span class="input-group-btn">
                                            <button id="btn-kode-aktv0" class="btn btn-default" type="button" >
                                                <i class="fa fa-chevron-down"></i>
                                            </button>
                                        </span>
                                    </div>
                                </td>
                                <td>
                                    <input id="input-sts0" name="status[]" class="form-control detail " style="width:50px;" value="D">
                                </td>
                                <td>
                                    <input id="input-kel0" name="kel[]" class="form-control detail " style="width:50px;">
                                </td>
                                <td>
                                    <input id="input-jurnal0" name="jurnal[]" class="form-control detail " style="width:150px;">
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
                    <button id="btn-remove-row" type="button" name="input-account" head="input-site-id#input-jenis-id" class="btn btn-danger btn-sm " style="background-color:#dd4b39;" >Hapus Detail </button>
                    
                    <button id="btnBatalSetup" type="button" class="btn btn-warning btn-sm" style="background-color:#C26304;" name="urlBatal#input-site-id#input-jenis-id">Batal Simpan</button>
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

<!-- Modal setup jurnal -->
<div class="modal fade" id="setup-jurnal-modal" tabindex="-1" role="dialog" aria-labelledby="global-modal-label" aria-hidden="true">
    <div class="modal-dialog">
        <div id="global-modal-content" class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
                <h4 class="modal-title" id="global-modal-label">Setup Jurnal</h4>
                <div>&nbsp;</div>
           
            </div>
            <div id="modal-container">
                <div class="modal-body" >
                 <form role="form" method="POST" action="<?php echo site_url('accounting/setup_jurnal_insert'); ?>"  method="POST" class="form-submitBr" name="" sync="-1" target="_blank">
                     <div class="row">           
                            <div class="col-xs-3">
                                <div class="form-group">
                                    <label>PT / SITE</label>
                                       <input class="form-control" id="input-site-id2" readonly="readonly" name="site-id" style="cursor:pointer !important;background-color:white !important;" url="<?php echo site_url("payroll/getSiteList"); ?>">                    
                                </div>                  
                            </div>
                            <div class="col-xs-7">
                                <div class="form-group">
                                    <label>&nbsp</label>
                                        <input class="form-control" readonly="readonly" id="input-site-name2" style=" cursor:none !important; background-color:white !important;" >
                                </div>
                            </div>    
                        </div>
                     <div class="row">  &nbsp;</div>
                    
                    <table id="fixed-table2"  class="table table-bordered table-hover"  style="margin-bottom:-5px;">
                        <thead>
                            <tr>
                                <th style="width:10px;">
                                    <input type="checkbox" id="check-all-br"/>
                                </th>         
                                <th></th>                  
                                <th>Kode</th>
                                <th>Nama Template</th>
                            </tr>
                        </thead>
                        <tbody id="tbl-input-row-br">
                            <tr id="0">
                                <td class="bottom">
                                    <input id="chk-brbox0" type="checkbox" />
                                </td>
                                 <td class="bottom"> 
                                    <button id="btn-brsync-a0" type="button" class="btn btn-sync btn-sm detail" act="setup">
                                        <p id="brsync-a0" class="fa  fa-rotate-right" style="margin:0 0 0px;"></p>
                                        <p id="de-brsync-a0" class="fa  fa-refresh" style="margin:0 0 0px;display:none;" ></p>
                                    </button>
                                </td>
                                <td>
                                    <input id="input-brkode0"  name="br_kode[]"   class="form-control detail " style="width:100px;" >
                                    <input type="hidden" id="hid-brkode0"  name="hid_br_kode[]"  class="form-control detail" style="width:150px;" >
                                </td>
                                <td>
                                   <input id="input-brnama0" name="br_nama[]"  class="form-control detail" style="width:350px;">
                                </td>
                            </tr>
                        </tbody>
                    </table>
                    <div class="row">  &nbsp;</div>
                    <button title="Tambah baris" id="btn-add-row-br" type="button" class="btn btn-primary btn-sm " data-toggle="tooltip" data-placement="top" title="Tambah Baris" <?php if (isset($flag) && $flag=='2'){echo trim('disabled="disabled"');}?>>
                        <p class="fa fa-plus" style="margin:0 0 0px;"></p>
                    </button>
                </div>

                <div class="modal-footer">
                    <button type="reset" class="btn btn-default btn-sm" data-dismiss="modal" id="btn-modal" >Keluar</button>
                    <button id="btn-remove-row-br" type="button" name="input-brkode" head="input-site-id2" class="btn btn-danger btn-sm " style="background-color:#dd4b39;" >Hapus Detail </button>
                    <button id="btnBatalSetup-br" type="button" class="btn btn-warning btn-sm" style="background-color:#C26304;" name="urlBatalBr#input-site-id2">Batal Simpan</button>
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
