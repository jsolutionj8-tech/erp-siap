<script type="text/javascript" src="<?php echo base_url();?>js/crud.js"></script>
<script type="text/javascript" src="<?php echo base_url();?>js/plf_obat.js"></script>
<script type="text/javascript" src="<?php echo base_url();?>js/popup_payroll.js"></script>
<script type="text/javascript" src="<?php echo base_url();?>js/main/global_modal.js"></script>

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


<h1 class="page-header">Setup Plafond Pengobatan</h1>
<h5><a href="<?php echo site_url('payroll');?>">Payroll</a> / Plafond Pengobatan</h5>
<div class="panel panel-default">
    <div class="panel-heading">
       <div class="row">
            <div class="col-md-12">
                <div class="form-inline">
                    <center>
                        <label style="font-size:24px;">Setup Plafond Pengobatan</label>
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
        <form role="form" method="POST" action="<?php echo site_url('payroll/plfobat_insert'); ?>"  class="form-submit" name="" sync="-1">
            <input type="text" id="selectedRow" name="selectedRow" value="0" style="display:none;"/>
            <input type="text" id="urlLoad"  style="display:none;" value="<?php echo site_url("payroll/list_plfobat"); ?>"/>
            <input type="text" id="urlBatal"   style="display:none;" value="<?php echo site_url("payroll/update_flag_plfobat"); ?>"/>
            <input type="text" id="urlDelete"   style="display:none;" value="<?php echo site_url("payroll/plfobat_delete_detail"); ?>"/>
            <input type="text" id="loadGolongan"   style="display:none;" value="<?php echo site_url('payroll/list_kelompok_organisasi'); ?>"/>
         
          <div class="row">           
                <div class="col-lg-2 col-md-3">
                    <label>Jenis Pengobatan</label>
                    <div class="input-group custom-search-form">
                        <input class="form-control" id="jns_obat"  name="jns_obat" >
                        <span class="input-group-btn">
                            <button id="btn-jnsobat" class="btn btn-default" type="button" url="<?php echo site_url("payroll/list_jnsobat"); ?>">
                                <i class="fa fa-chevron-down"></i>
                            </button>
                        </span>
                    </div>                 
                </div>
                <div class="col-xs-4">
                    <div class="form-group">
                        <label>&nbsp</label>
                            <input class="form-control" readonly="readonly" id="nama_jnsobat" style=" cursor:none !important; background-color:white !important;" >
                    </div>
                </div>    
            </div>
            <div class="row">                     
            </div>
            <div class="row">&nbsp;</div>
            <div class="col-md-12" style="margin-top:20px;">
                <div class="backdrop"></div><div class="modals"><img src="<?php echo base_url();?>/img/loading.gif" alt="" title="" /></div>
                <div class="row" id="table-row">
                    <table id="fixed-table" class="table table-bordered table-hover"  style="margin-bottom:-5px;">
                        <thead>
                            <tr>
                                <th style="width:10px;">
                                    <input type="checkbox" id="check-all"/>
                                </th>
                                <th></th>
                                <th>Golongan</th>
                                <th>Nilai</th>                                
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
                                    <div class="input-group custom-search-form">
                                        <input id="kode_golongan0" name="kode_golongan[]" class="primary-key form-control" style="width:150px;display:none;">
                                        <input id="kode_hidden0" name="kode_hidden[]" class="hidden-key form-control" style="display:none;">

                                        <input class="form-control" id="nama_golongan0"  readonly="readonly" style="width:450px;">
                                        <span class="input-group-btn">
                                             <button id="btn-gol0" class="btn btn-default btn-modal button-disabled" type="button" url="<?php echo site_url('payroll/list_kelompok_organisasi'); ?>" label="List Golongan" attr-required="#kode_pt" attr-coloumn="kode_pt" attr-table="kode_organisasi#nama_organisasi" attr-target="listgolongan0" attr-param="kelompok_organisasi=5">
                                                    <i class="fa fa-chevron-down"></i>
                                            </button>
                                        </span>
                                    </div>
                                </td>                        
                                <td>
                                    <input id="nilai0" name="nilai[]" class="form-control detail currency" style="width:200px;text-align:right">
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
<!--                <a id='cetak-action' href="#" style="color:white;" title="Cetak ke layar barang asset">
                        <button  type="button"  class="btn btn-primary btn-sm" >
                            <p class="fa fa-file-text" style="margin:0 0 0px;"></p>
                        </button>
                    </a> -->
                    <!--<button type="button" class="btn btn-primary btn-sm" ><p class="fa fa-print" style="margin:0 0 0px;"></p></button>-->
                    
                    <!--<button id="reset" type="reset" class="btn btn-danger" style="width:100px; margin-left:50%;">&nbsp;Reset </button>-->
                    <button id="btnSimpan" type="button" class="btn btn-primary btn-sm " title="Simpan">
                        <p class="fa fa-save" style="margin:0 0 0px;"></p>
                    </button>
                </div>
                <div class="col-lg-3 col-md-4">
                    <button id="btn-remove-row" type="button" name="input-account" head="jns_obat" class="btn btn-danger btn-sm " style="background-color:#dd4b39;" >Hapus Detail </button>
                    
                    <button id="btnBatal" type="button" class="btn btn-warning btn-sm" style="background-color:#C26304;" name="urlBatal#jns_obat">Batal Simpan</button>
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
                    <table  class="table table-hover" id="global-sel-id" modal="">
                       
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
