<?php 
    $disabled="";
    $m_disabled="";
    if (isset($h_flag) && $h_flag == '2'){
        $disabled = "disabled";
    }

    if (isset($m_flag) && $m_flag == '2'){
        $m_disabled = "disabled";
    }
?>
<?php
$now = date('d/m/Y'); 
$i=1;
$headDisabled="";
if (isset($countDetail) > 0){
    $headDisabled="disabled";
}
$buttonDisabled="";
if (isset($flag) && $flag == 2){
    $buttonDisabled="disabled";
}

if (isset($jenis_ttg) && $jenis_ttg == '1'){
    ?>
        <script>
            $(document).ready(function() {
                $("div[id^='jenis1']").show();
                $("div[id^='jenis2']").hide(); 
            });    
        </script>
    <?php
}else if (isset($lokasi) && $lokasi == '2'){
      ?>
        <script>
            $(document).ready(function() {
                $("div[id^='jenis1']").hide();
                $("div[id^='jenis2']").show(); 
            });    
        </script>
    <?php    
}
 
?>
<!-- untuk commit -->
<!-- Page-Level Demo Scripts - Notifications - Use for reference -->
<script type="text/javascript" src="<?php echo base_url();?>js/crud.js"></script>
<script type="text/javascript" src="<?php echo base_url();?>js/popup_inventory.js"></script>
<script type="text/javascript" src="<?php echo base_url();?>js/ttg.js"></script>
<style type="text/css">
#global-modal{
    z-index:1042 !important;
}

.form-dialog {
  width: 100%;
  height: 100%;
  padding: 10px;
}

.form-content {
  height: 135%;
  max-height: 290%;
  border-radius: 0;
  overflow:auto;
}

#form-modal .modal-backdrop{
    height: 150% !important;
    max-height: 300% !important;
    overflow:auto;
}

.yell-area{
    background-color: #D8FA2D !important;
}
</style>

<h1 class="page-header">Form Sortasi</h1>

<div class="panel panel-default">
    <div class="panel-heading header-container"><?php if($this->session->flashdata('okay')) echo $this->session->flashdata('okay') ?>
        <div class="row">
            <div class="col-sm-12 col-md-12 col-lg-12 col-xs-12">
                <div class="form-inline">
                    <center>
                        <label style="font-size:24px;" class="header-label">Form Sortasi</label>
                        <div class="form-group">
                            <div id="blok-key" class="col-sm-2 col-md-2 col-lg-2 col-xs-2" <?php if (isset($h_flag) && $h_flag == '2'){echo trim("style='display:block;'");}else{echo trim("style='display:none;'");}?>>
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
        <form role="form" action="<?php echo site_url('landclear/proses_penjualan_plasma'); ?>"  method="POST" class="form-submit" name="" sync="sync" redirect="<?php echo site_url('landclear/edit_pembebasan_lahan');?>">
            <!--##-->
            <div id="top-modul">
                <input id="modul" value="setup" style="display:none;"/>
                <input id="h_flag" value="<?php if(isset($h_flag)){ echo $h_flag; }else{ echo '1'; }?>" style="display:none;"/>
                <input id="method" name="method" value="insert:all" style="display:none;"/>
                <input id="c_row" name="c_row" value="1" style="display:none;"/>
                <input id="u_delete" style="display:none;" value="<?php echo site_url("landclearing/trans_pembebasan_lahan"); ?>">
            </div>
            <!--##-->
            <div class="row-fluid">
                <div id="head-modul">
                    <!--LEFT LEFT COL-->                    
                    <!--RIGHT LEFT COL-->                 
                    <!-- MID COL-->
                    <div class="col-sm-8 col-md-8 col-lg-8 col-xs-8">   
                        <div class="row">
                            <div class="col-sm-2 col-md-2 col-lg-2 col-xs-2">
                                <div class="form-group">
                                    <label>PT/SITE</label>
                                    <div class="input-group custom-search-form">
                                        <input class="form-control" id="k_pt" name="k_pt" readonly="readonly" value="<?php if(isset($kode_pt)){ echo $kode_pt; } ?>">

                                        <input class="n_need form-control" id="no_lokasi" style="display:none;">
                                        <span class="input-group-btn">
                                            <button <?php echo $disabled; ?> id="btn-pt" class="btn btn-default btn-modal" type="button" url="<?php echo site_url('accounting/list_site'); ?>" label="PT/SITE" attr-option="1" attr-table="kode_pt#no_lokasi#area#nama_pt#option_level" attr-hidden="no_lokasi#option_level" attr-target="site_list">
                                                <i class="fa fa-chevron-down"></i>
                                            </button>
                                        </span>
                                    </div>
                                </div>
                            </div>
                            <div class="col-sm-10 col-md-9 col-lg-9 col-xs-10">
                                <label>&nbsp;</label>
                                <div class="form-group">
                                    <input class="n_need form-control" readonly="readonly" id="nama_pt" value="<?php if(isset($nama_pt)){ echo $nama_pt; } ?>">
                                </div>
                            </div>
                        </div>
                        <div class="row">
                        <div class="col-md-4">
                        <div class="form-group">
                            <label>Noreg Sortasi</label>
                                <br><input class="form-control heading"  id="input-ttg-id" style="background-color:white !important;" name="ttg_id" value="<?php if (isset($no_ttg)){echo trim($no_ttg);}?>"  <?php echo $headDisabled;?> ></td>
                        </div>
                        </div>
                         <div class="col-md-2">
                            <div class="form-group">
                                <label>&nbsp;</label><br>
                                <button id="btn-proses" type="button" class="btn btn-danger btn-sm heading" <?php echo $headDisabled;?>>Proses No. Sortasi</button>
                            </div>
                         </div>
                        <div class="col-md-2 col-lg-" style="padding-left:0px">
                            <div class="form-group col-lg-12">
                                <label>Tanggal</label>
                                    <input class="form-control date detail"  id="input-date" style="background-color:white !important;" name="input-date" value="<?php if (isset($tanggal)){echo trim($tanggal);}else{echo $now;}?>" <?php echo $buttonDisabled;?> >
                            </div>
                        </div>
                                     
                </div>
                        <div class="separator">&nbsp;</div>
                        
                        <div class="separator">&nbsp;</div>
                        <div class="row">
                            <div class="col-sm-4 col-md-4 col-lg-4 col-xs-4">
                                <label>Noreg Timbangan</label>
                                <div class="input-group custom-search-form">
                                    <input class="form-control" id="persil_id" name="persil_id" <?php echo $disabled; ?> required='required' value="<?php if(isset($k_persil)){ echo $k_persil; }else{ echo ''; }?>" readonly="readonly">
                                    <span class="input-group-btn">
                                            <button id="btn-persil" class="btn btn-default btn-modal" type="button" <?php echo $disabled; ?> url="<?php echo site_url("landclear/get_persil_list"); ?>" label="List Persil"   attr-required="#k_pt,#ktp_id" attr-coloumn="k_pt,ktp_id" attr-table="no_persil#lokasi_tanah#desa#kecamatan#kabupaten#provinsi#tanah_pmilik" attr-target="persil_list" attr-hidden="desa#kecamatan#kabupaten#provinsi#tanah_pmilik">
                                                <i class="fa fa-chevron-down"></i>
                                            </button>
                                        </span>
                                </div>
                            </div>
                            
                 <div class="col-md-12 col-lg-2">
                        <div class="form-group">
                            <label>Jumlah Tandan</label>
                                <input class="form-control detail"  id="input-keterangan" style="background-color:white !important;" name="ket" value="<?php if (isset($keterangan)){echo trim($keterangan);}?>"  <?php echo $buttonDisabled;?>>
                        </div>
                    </div>           
                            
                        </div>
                        <div class="separator">&nbsp;</div>
                        <div class="row">
                            
                            
                        </div>
                    </div>
                    
                </div>
                <!--BTM LEFT COL-->
                <div class="col-sm-12 col-md-12 col-lg-12 col-xs-12">
                    <div class="separator">&nbsp;</div>
                    <div class="separator">&nbsp;</div>
                    <div class="pembungkus">
                        <div class="row">
                            
                        </div>
                        <h3><u>Sortasi Umum</u></h3>
                        <div class="separator">&nbsp;</div>
                        <div class="separator">&nbsp;</div>
                        <div class="row">
                        
                            <div class="col-sm-6 col-md-6 col-lg-2">
                                <label>Potongan Wajib</label>
                                <div class="form-group">
                                    <input class="form-control" id="tempat_id" name="tempat_id" value="0">
                                </div>
                            </div>
                            <div class="col-sm-2 col-md-3 col-lg-2 col-xs-2">
                                <label>Pot. Pasir/Tanah/Ktr</label>
                                <div class="form-group">
                                    <input class="form-control"  id="lahir_id" name="lahir_id" value="0">
                                </div>
                            </div>
                            <div class="col-sm-1 col-md-2 col-lg-2">
                                <div class="form-group">
                                    <label>Potongan Air/Hujan</label>
                                    <div class="input-group custom-search-form">
                                        <input class="form-control" id="umur_id" name="umur_id"  value="0">
                                    </div>
                                </div>
                            </div>
                        </div>
                        <h3><u>Sortasi Buah</u></h3>
                        <div class="separator">&nbsp;</div>
                        <div class="row">
                        
                            <div class="col-sm-6 col-md-6 col-lg-2">
                                <label>Potongan BJR</label>
                                <div class="form-group">
                                    <input class="form-control" id="tempat_id" readonly="readonly" name="tempat_id" value="0">
                                </div>
                            </div>
                            <div class="col-sm-2 col-md-3 col-lg-2 col-xs-2">
                                <label>Potongan Dura</label>
                                <div class="form-group">
                                    <input class="form-control"  id="lahir_id" readonly="readonly" name="lahir_id" value="0">
                                </div>
                            </div>
                            <div class="col-sm-1 col-md-2 col-lg-2">
                                <div class="form-group">
                                    <label>Tangkai Panjang</label>
                                    <div class="input-group custom-search-form">
                                        <input class="form-control" id="umur_id" name="umur_id"  value="0">
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="separator">&nbsp;</div>
                        
                        
                        <div class="separator">&nbsp;</div>
                        
                        <div class="separator">&nbsp;</div>
                        
                        <div class="row">
                            <div class="col-sm-8 col-md-8 col-lg-2">
                                <label>Total Potongan</label>                          
                                <div class="form-group">
                                    <input class="form-control" readonly="readonly" id="alamat_id2" name="alamat_id2" value="0">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="row">&nbsp;</div>
      <div class="row">&nbsp;</div>
      
            <div class="row lower-container">
               <div class="col-sm-2 col-md-4 col-lg-2 col-xs-2">
                    <div class="form-group">
                        <label>Diperiksa oleh</label>
                        <div class="input-group custom-search-form">
                            <input <?php echo $buttonDisabled; ?> class="form-control detail" id="input-npk1" name="no_npk1" placeholder="NPK" value="<?php if(isset($kode_npk1)){ echo $kode_npk1; } ?>">
                            <span class="input-group-btn">
                                <button <?php echo $buttonDisabled; ?> id="btn-npk1" class="btn btn-default btn-modal detail" type="button" url="<?php echo site_url('payroll/get_biodata_short'); ?>" label="LIST NPK" attr-required="" attr-coloumn="" attr-table="no_npk#nama" attr-target="list_npk1" attr-param="util_auth=1">
                                    <i class="fa fa-chevron-down"></i>
                                </button>
                            </span>
                        </div>
                        <div class="form-group">
                            <label>&nbsp;</label>
                            <input class="form-control" id="nama_npk1" name="nama_npk1" value="<?php if(isset($nama_npk1)){ echo $nama_npk1; }?>" placeholder="Nama" readonly="readonly">
                        </div>
                    </div>
                </div>
                <div class="col-sm-2 col-md-4 col-lg-2 col-xs-2">
                    <div class="form-group">
                        <label>Diperiksa oleh</label>
                        <div class="input-group custom-search-form">
                            <input <?php echo $buttonDisabled; ?> class="form-control detail" id="input-npk1" name="no_npk1" placeholder="NPK" value="<?php if(isset($kode_npk1)){ echo $kode_npk1; } ?>">
                            <span class="input-group-btn">
                                <button <?php echo $buttonDisabled; ?> id="btn-npk1" class="btn btn-default btn-modal detail" type="button" url="<?php echo site_url('payroll/get_biodata_short'); ?>" label="LIST NPK" attr-required="" attr-coloumn="" attr-table="no_npk#nama" attr-target="list_npk1" attr-param="util_auth=1">
                                    <i class="fa fa-chevron-down"></i>
                                </button>
                            </span>
                        </div>
                        <div class="form-group">
                            <label>&nbsp;</label>
                            <input class="form-control" id="nama_npk1" name="nama_npk1" value="<?php if(isset($nama_npk1)){ echo $nama_npk1; }?>" placeholder="Nama" readonly="readonly">
                        </div>
                    </div>
                </div>
                <div class="col-sm-2 col-md-4 col-lg-2 col-xs-2">
                    <div class="form-group">
                        <label>Diperiksa oleh,</label>
                        <div class="input-group custom-search-form">
                            <input <?php echo $buttonDisabled; ?> class="form-control detail" id="input-npk2" name="no_npk2" placeholder="NPK" value="<?php if(isset($kode_npk2)){ echo $kode_npk2; }?>">
                            <span class="input-group-btn">
                                <button <?php echo $buttonDisabled; ?> id="btn-npk2" class="btn btn-default btn-modal detail" type="button" url="<?php echo site_url('payroll/get_biodata_short'); ?>" label="LIST NPK" attr-required="" attr-coloumn="" attr-table="no_npk#nama" attr-target="list_npk2" attr-param="util_auth=1">
                                    <i class="fa fa-chevron-down"></i>
                                </button>
                            </span>
                        </div>
                        <div class="form-group">
                            <label>&nbsp;</label>
                            <input class="form-control" id="nama_npk2" name="nama_npk2" value="<?php if(isset($nama_npk2)){ echo $nama_npk2; }?>" placeholder="Nama" readonly="readonly">
                        </div>
                    </div>
                </div>
                
            </div>
            <div class="row">&nbsp;</div>
            
            <div class="row">
               
                <div class="col-sm-4 col-md-3 col-lg-4 col-xs-4">
                    <a href="<?php echo site_url('pabrik/trans_sortasi');?>" title="Tambah Baru" id="btn-new"  class="btn btn-primary btn-sm">
                        <p class="fa fa-pencil" style="margin:0 0 0px;"></p>
                    </a>
                    <button id="btnSimpan" type="button" class="btn btn-danger btn-sm" style="background-color:#dd4b39;" name="btnSimpan" >PROSES</button>
                    <button id="btnBatal" name="urlBatal#input-trans-id#" type="button" class="btn btn-warning btn-sm" style="background-color:#C26304;">Batal Simpan</button>
                </div>
              
                
            </div>
        </form>         
    </div>
</div>

<!-- Modal -->
<div class="modal fade" id="global-modal" tabindex="-1" data-focus-on="input:first" style="display: none;">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
                <h4 class="modal-title" id="global-modal-label">List PT / SITE</h4>
                <div>&nbsp;</div>
                <div class="input-group custom-search-form">                   
                    <input type="text" class="form-control" placeholder="Search..." name="filterModal" id="searchModal1" title="global-sel-id-mandor">
                    <span class="input-group-btn">
                    <button class="btn btn-default" type="submit" id='search_modal' title='global-sel-id#searchModal1'>
                        <i class="fa fa-search"></i>
                    </button>                            
                    </span>
                </div>
            </div>
            <div id="modal-container">
                <div id="modal-body" class="modal-body" style="max-height:420px; overflow-y:auto; cursor:pointer;">
                    <table  class="table table-hover" id="global-sel-id" modal="">
                        <tbody></tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Form Modal -->