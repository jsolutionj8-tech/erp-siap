<?php
$now = date('d/m/Y'); 
$i=1;
?>
<script>

$(document).ready(function() {

    //image
    function readURL(input) {
        if (input.files && input.files[0]) {
            var reader = new FileReader();
            
            reader.onload = function (e) {
                $('#blah').attr('src', e.target.result);
                $("#imageAsset").val(e.target.result);
            }
            
            reader.readAsDataURL(input.files[0]);
        }
    }
    
    $("#imgInp").change(function(){
        readURL(this);
    });
});
    </script>

<style type="text/css">
    div.dataTables_wrapper { min-height: 300px; }
</style>
<script type="text/javascript" src="<?php echo base_url();?>js/crud.js"></script>
<script type="text/javascript" src="<?php echo base_url();?>js/popup_inventory.js"></script>
<script type="text/javascript" src="<?php echo base_url();?>js/gambar_asset.js"></script>
<h1 class="page-header">Gambar Inventaris & Asset</h1>
 <h5><a href="<?php echo site_url('inventory/ttg');?>">Inventory</a> / Gambar Inventaris & Asset</h5>
<div class="panel panel-default">
    <div class="panel-heading" readonly="readonly">
       <div class="row">
            <div class="col-md-12">
                <div class="form-inline">
                    <center>
                        <label style="font-size:24px;">Gambar Inventaris & Asset</label>

                    </center>
                </div>
            </div>
        </div>
    </div>
    <div class="panel-body">
        <div class="backdrop"></div><div class="modals"><img src="<?php echo base_url();?>/img/loading.gif" alt="" title="" /></div>
            <form role="form" method="POST" class="form-submit" action="<?php echo site_url('inventory/gambar_asset_post'); ?>" sync="-1">
                   <input id="load_asset" style="display:none;" value="<?php echo site_url("inventory/get_asset"); ?>">  
                   <input id="nopic" style="display:none;" value="<?php echo base_url();?>img/nopic2.png">             
                    <input id="selectedRow" style="display:none;" value="-1">              
                <div class="row">
                    <div class="col-lg-2 col-md-2">
                        <div class="form-group">
                            <label>Lokasi</label>
                                <input class="form-control site " readonly="readonly" readonly="readonly" id="input-site-id" style=" cursor:pointer !important; background-color:white !important;" url="<?php echo site_url("payroll/getSiteList"); ?>" name="site" >
                        </div>
                    </div>
                    <div class="col-md-3">
                    </div>
               
                </div>

                <div class="row" style="margin-left:-30px">
                    <div class="col-lg-8 col-md-12">
                        <div class="col-md-3" >
                             <label>Kode Barcode</label>
                            <div class="input-group custom-search-form">
                                <input id="input-barcoderpt-id" name="kode_barcode" class="form-control " readonly="readonly" readonly="readonly" url="<?php echo site_url('inventory/list_master_asset');?>" style="cursor:pointer !important; background-color:white !important;" value="" >
                                <span class="input-group-btn">
                                    <button id="btn-barcoderpt" class="btn btn-default " readonly="readonly" url="<?php echo site_url('inventory/list_master_asset');?>" type="button" >
                                        <i class="fa fa-chevron-down"></i>
                                    </button>
                                </span>
                            </div>
                        </div>
                        <div class="col-md-3" >
                             <label>Kode Jenis</label>
                            <div class="input-group custom-search-form">
                                <input id="kode_jenis" name="input-po-id" class="form-control heading" readonly="readonly"  style="cursor:pointer !important; " value="" >
                                <span class="input-group-btn">
                                    <button id="kode_jenis" class="btn btn-default heading" readonly="readonly" type="button" >
                                        <i class="fa fa-chevron-down"></i>
                                    </button>
                                </span>
                            </div>
                        </div>
                        <div class="col-md-3" >
                             <label>Kode Barang</label>
                            <div class="input-group custom-search-form">
                                <input id="kode_barang" name="kode_barang" class="form-control heading" readonly="readonly"   style="cursor:pointer !important;" value="" >
                                <span class="input-group-btn">
                                    <button id="kode_barang" class="btn btn-default heading" readonly="readonly" type="button" >
                                        <i class="fa fa-chevron-down"></i>
                                    </button>
                                </span>
                            </div>
                        </div>
                        <div class="col-md-9">
                            <div class="form-group">
                                <label>Nama Barang</label>
                                    <br><input class="form-control heading" readonly="readonly"  id="nama_barang"  name="nama_barang"  >
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group">
                                <label>NPK</label>
                                    <br><input class="form-control heading" readonly="readonly"  id="npk"  name="npk"  >
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group">
                                <label>Departemen</label>
                                    <br><input class="form-control heading" readonly="readonly"  id="dept"  name="dept"   >
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group">
                                <label>Lokasi</label>
                                    <br><input class="form-control heading" readonly="readonly"  id="lokasi"  name="lokasi" >
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group">
                                <label>No. Referensi</label>
                                    <br><input class="form-control heading" readonly="readonly"  id="no_referensi"  name="no_referensi"   >
                            </div>
                        </div>
                         <div class="col-md-3">
                            <div class="form-group">
                                <label>Tgl. Pembelian</label>
                                    <br><input class="form-control heading" readonly="readonly"  id="tgl_pembelian"  name="tgl_pembelian" >
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group">
                                <label>Kode Suplier</label>
                                    <br><input class="form-control heading" readonly="readonly"  id="suplier"  name="suplier"  >
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group">
                                <label>Harga</label>
                                    <br><input class="form-control heading" readonly="readonly"  id="harga"  name="harga" >
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group">
                                <label>Nilai Buku</label>
                                    <br><input class="form-control heading" readonly="readonly"  id="nilai_buku"  name="nilai_buku" >
                            </div>
                        </div>
                        
                    </div>
                    <div class="col-lg-4 col-md-12" >
                        <center>
                         <input type='file' id="imgInp" name='imgInp' style="display:none;"/>
                        <input type="hidden" name="imageAsset" id="imageAsset">
                        <input type="hidden" id="urlnoPic" value="<?php echo base_url();?>img/nopic2.png">
                        <img id="blah" onclick="document.getElementById('imgInp').click();" src="<?php echo base_url();?>img/nopic2.png" width="200px" alt="your image" style="cursor:pointer;"/>
                        </center>
                    </div>
                </div>  


                <div class="row">
                    <div class="col-md-3">
                            <div class="form-group">
                                <label>Merk</label>
                                    <br><input class="form-control heading" readonly="readonly"  id="merk"  name="merk"  >
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group">
                                <label>No Rangka</label>
                                    <br><input class="form-control heading" readonly="readonly"  id="rangka"  name="rangka"  >
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group">
                                <label>No. Mesin</label>
                                    <br><input class="form-control heading" readonly="readonly"  id="mesin"  name="mesin"  ></td>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group">
                                <label>Warna</label>
                                    <br><input class="form-control heading" readonly="readonly"  id="warna"  name="warna"  >
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group">
                                <label>No. Polisi</label>
                                    <br><input class="form-control heading" readonly="readonly"  id="polisi"  name="polisi" >
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group">
                                <label>Tgl. STNK</label>
                                    <br><input class="form-control heading" readonly="readonly"  id="stnk"  name="stnk" >
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group">
                                <label>Status Asset</label>
                                    <br><input class="form-control heading" readonly="readonly" id="status_asset"  name="status_asset" >
                            </div>
                        </div>
                </div>

                
         
                

            <div class="row">&nbsp;</div>
                 <div class="row">
                <div class="col-md-6">
                   
                    <button title="Simpan" id="btnSimpan" type="button" class="btn btn-primary btn-sm "    >
                       Simpan
                    </button>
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

