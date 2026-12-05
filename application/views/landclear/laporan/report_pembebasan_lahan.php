<?php
    $now = date('d/m/Y'); 
?>

<script type="text/javascript" src="<?php echo base_url();?>js/crud.js"></script>
<script type="text/javascript" src="<?php echo base_url();?>js/popup_lc.js"></script>
<script type="text/javascript" src="<?php echo base_url();?>js/persil.js"></script>
<h1 class="page-header">Neraca</h1>
<h5><a href="<?php echo site_url('landclear');?>">Landclear</a> / Laporan Pembebasan Lahan</h5>
<div class="panel panel-default">
    <div class="panel-heading">
        <div class="row">
            <div class="col-md-12">
                <div class="form-inline">
                    <center>
                        <label style="font-size:24px;">Laporan Pembebasan Lahan</label>
                        <div class="form-group">
                            <div id="blok-key" class="col-md-2" style="display:none;">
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
        <form role="form" method="POST" action="<?php echo site_url('landclear/cetak_rpt_pembebasan'); ?>" target="_blank" class="form">
            <div class="row-fluid">
                <!--LEFT COL-->
                <div class="col-md-12">
                    <div class="separator">&nbsp;</div>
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
                        <div class="col-lg-4">
                            <label>&nbsp;</label>
                            <div class="form-group">
                                <input class="form-control" readonly="readonly" id="input-site-name" style="cursor:none !important; background-color:white !important;">
                            </div>
                        </div> 
                         <div class="col-lg-2">
                            <label>Tanggal</label>
                            <div class="form-group">
                                <input class="form-control date"  id="input-tgl-awal" name='tgl_awal' value="01/01/1990">
                            </div>
                        </div>  
                        <div class="col-lg-3    ">
                            <label>&nbsp;</label>
                             <div class="form-group">
                                <label class="control-label col-md-3" style="padding:0px;">s/d</label>
                                <div class="input-group col-md-7">
                                  <input class="form-control date"  id="input-tgl-akhir" name='tgl_akhir' value="<?php echo $now;?>">
                                </div>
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
                        <div class="col-xs-7 col-sm-6 col-md-4 col-lg-4">
                            <div class="form-group">
                                <div class="form-group">
                                <label>Nama</label>
                                    <div class="input-group custom-search-form">
                                    <input class="form-control" id="input-nama-id"  name="nama" style="background-color:white !important; " url="<?php echo site_url("landclear/get_biodata_pemilik"); ?>">
                                    <span class="input-group-btn">
                                        <button id="btn-nama" class="btn btn-default" type="button" url="<?php echo site_url("landclear/get_biodata_pemilik"); ?>">
                                            <i class="fa fa-chevron-down"></i>
                                        </button>
                                    </span>
                                </div>
                            </div>
                            </div>
                        </div>
                        <div class="col-xs-4 col-sm-3 col-md-2 col-lg-2">
                            <div class="form-group">
                                <div class="form-group">
                                <label>No Persil</label>
                                    <div class="input-group custom-search-form">
                                    <input class="form-control" id="input-persil-id"  name="persil" style="background-color:white !important; " url="<?php echo site_url("landclear/get_checklist/no_persil"); ?>" field="no_persil">
                                    <span class="input-group-btn">
                                        <button id="btn-persil" class="btn btn-default" type="button" url="<?php echo site_url("landclear/get_checklist/no_persil"); ?>" field="no_persil">
                                            <i class="fa fa-chevron-down"></i>
                                        </button>
                                    </span>
                                </div>
                            </div>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-lg-4">
                            <div class="form-group">
                                <div class="form-group">
                                <label>Lokasi</label>
                                    <div class="input-group custom-search-form">
                                    <input class="form-control" id="input-lokasi-id"  name="lokasi" style="background-color:white !important; " url="<?php echo site_url("landclear/get_checklist/lokasi_tanah"); ?>">
                                    <span class="input-group-btn">
                                        <button id="btn-lokasi" class="btn btn-default" type="button" url="<?php echo site_url("landclear/get_checklist/lokasi_tanah"); ?>">
                                            <i class="fa fa-chevron-down"></i>
                                        </button>
                                    </span>
                                </div>
                            </div>
                            </div>
                        </div>
                        <div class="col-lg-4">
                            <div class="form-group">
                                <div class="form-group">
                                <label>Desa</label>
                                    <div class="input-group custom-search-form">
                                    <input class="form-control" id="input-desa-id"  name="desa" style="background-color:white !important; " url="<?php echo site_url("landclear/get_checklist/desa"); ?>">
                                    <span class="input-group-btn">
                                        <button id="btn-desa" class="btn btn-default" type="button" url="<?php echo site_url("landclear/get_checklist/desa"); ?>">
                                            <i class="fa fa-chevron-down"></i>
                                        </button>
                                    </span>
                                </div>
                            </div>
                            </div>
                        </div>
                        <div class="col-lg-3">
                            <div class="form-group">
                                <div class="form-group">
                                    <label>Status</label>
                                        <div class="input-group custom-search-form">
                                        <input class="form-control" id="input-statusp-id"  name="status" style="background-color:white !important; " url="<?php echo site_url("landclear/get_checklist/status"); ?>">
                                        <span class="input-group-btn">
                                            <button id="btn-statusp" class="btn btn-default" type="button" url="<?php echo site_url("landclear/get_checklist/status"); ?>">
                                                <i class="fa fa-chevron-down"></i>
                                            </button>
                                        </span>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                    </div>
                    <div class="row">
                        <div class="col-lg-4">
                            <div class="form-group">
                                <div class="form-group">
                                <label>Kabupaten</label>
                                    <div class="input-group custom-search-form">
                                    <input class="form-control" id="input-kabupaten-id"  name="kabupaten" style="background-color:white !important; " url="<?php echo site_url("landclear/get_checklist/kabupaten"); ?>">
                                    <span class="input-group-btn">
                                        <button id="btn-kabupaten" class="btn btn-default" type="button" url="<?php echo site_url("landclear/get_checklist/kabupaten"); ?>">
                                            <i class="fa fa-chevron-down"></i>
                                        </button>
                                    </span>
                                </div>
                            </div>
                            </div>
                        </div>
                        <div class="col-lg-4">
                            <div class="form-group">
                                <div class="form-group">
                                <label>Provinsi</label>
                                    <div class="input-group custom-search-form">
                                    <input class="form-control" id="input-provinsi-id"  name="provinsi" style="background-color:white !important; " url="<?php echo site_url("landclear/get_checklist/provinsi"); ?>">
                                    <span class="input-group-btn">
                                        <button id="btn-provinsi" class="btn btn-default" type="button" url="<?php echo site_url("landclear/get_checklist/provinsi"); ?>">
                                            <i class="fa fa-chevron-down"></i>
                                        </button>
                                    </span>
                                </div>
                            </div>
                            </div>
                        </div>
                        
                        <div class="col-lg-3">
                            <div class="form-group">
                                <div class="form-group">
                                    <label>Afdelling/Blok</label>
                                        <div class="input-group custom-search-form">
                                        <input class="form-control" id="input-blok-id"  name="blok" style="background-color:white !important; " url="<?php echo site_url("landclear/get_checklist/lokasi_1"); ?>">
                                        <span class="input-group-btn">
                                            <button id="btn-blok" class="btn btn-default" type="button" url="<?php echo site_url("landclear/get_checklist/lokasi_1"); ?>">
                                                <i class="fa fa-chevron-down"></i>
                                            </button>
                                        </span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-lg-4">
                            <div class="form-group">
                                <div class="form-group">
                                    <label>Juru Ukur</label>
                                        <div class="input-group custom-search-form">
                                        <input class="form-control" id="input-jukur-id"  name="jukur" style="background-color:white !important; " url="<?php echo site_url("landclear/get_checklist/juru_ukur"); ?>">
                                        <span class="input-group-btn">
                                            <button id="btn-jukur" class="btn btn-default" type="button" url="<?php echo site_url("landclear/get_checklist/juru_ukur"); ?>">
                                                <i class="fa fa-chevron-down"></i>
                                            </button>
                                        </span>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-2">
                            <label>Tgl. Mhn Ukur</label>
                            <div class="form-group">
                                <input class="form-control date"  id="input-tgl-mohonawal" name='tgl_mohonawal' value="">
                            </div>
                        </div>  
                        <div class="col-lg-3    ">
                            <label>&nbsp;</label>
                             <div class="form-group">
                                <label class="control-label col-md-3" style="padding:0px;">s/d</label>
                                <div class="input-group col-md-7">
                                  <input class="form-control date"  id="input-tgl-mohonakhir" name='tgl_mohonakhir' value="">
                                </div>
                              </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-lg-4">
                            <div class="form-group">
                                <div class="form-group">
                                    <label>No. BAVL</label>
                                        <div class="input-group custom-search-form">
                                        <input class="form-control" id="input-bavl-id"  name="bavl" style="background-color:white !important; " url="<?php echo site_url("landclear/get_checklist/no_ba"); ?>">
                                        <span class="input-group-btn">
                                            <button id="btn-bavl" class="btn btn-default" type="button" url="<?php echo site_url("landclear/get_checklist/no_ba"); ?>">
                                                <i class="fa fa-chevron-down"></i>
                                            </button>
                                        </span>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-2">
                            <label>Tgl. BAVL</label>
                            <div class="form-group">
                                <input class="form-control date"  id="input-tgl-bavlawal" name='tgl_bavlawal' value="">
                            </div>
                        </div>  
                        <div class="col-lg-3    ">
                            <label>&nbsp;</label>
                             <div class="form-group">
                                <label class="control-label col-md-3" style="padding:0px;">s/d</label>
                                <div class="input-group col-md-7">
                                  <input class="form-control date"  id="input-tgl-bavlakhir" name='tgl_bavlakhir' value="">
                                </div>
                              </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-lg-4">
                            <div class="form-group">
                                <div class="form-group">
                                    <label>No. BAPL</label>
                                        <div class="input-group custom-search-form">
                                        <input class="form-control" id="input-bapl-id"  name="bapl" style="background-color:white !important; " url="<?php echo site_url("landclear/get_checklist/no_ba_pl"); ?>">
                                        <span class="input-group-btn">
                                            <button id="btn-bapl" class="btn btn-default" type="button" url="<?php echo site_url("landclear/get_checklist/no_ba_pl"); ?>">
                                                <i class="fa fa-chevron-down"></i>
                                            </button>
                                        </span>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-2">
                            <label>Tgl. BAPL</label>
                            <div class="form-group">
                                <input class="form-control date"  id="input-tgl-baplawal" name='tgl_baplawal' value="">
                            </div>
                        </div>  
                        <div class="col-lg-3    ">
                            <label>&nbsp;</label>
                             <div class="form-group">
                                <label class="control-label col-md-3" style="padding:0px;">s/d</label>
                                <div class="input-group col-md-7">
                                  <input class="form-control date"  id="input-tgl-baplakhir" name='tgl_baplakhir' value="">
                                </div>
                              </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-lg-4">
                            <div class="form-group">
                                <div class="form-group">
                                    <label>No. MOU</label>
                                        <div class="input-group custom-search-form">
                                        <input class="form-control" id="input-mou-id"  name="mou" style="background-color:white !important; " url="<?php echo site_url("landclear/get_checklist/no_mou"); ?>">
                                        <span class="input-group-btn">
                                            <button id="btn-mou" class="btn btn-default" type="button" url="<?php echo site_url("landclear/get_checklist/no_mou"); ?>">
                                                <i class="fa fa-chevron-down"></i>
                                            </button>
                                        </span>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-2">
                            <label>Tgl. MOU</label>
                            <div class="form-group">
                                <input class="form-control date"  id="input-tgl-mouawal" name='tgl_mouawal' value="">
                            </div>
                        </div>  
                        <div class="col-lg-3    ">
                            <label>&nbsp;</label>
                             <div class="form-group">
                                <label class="control-label col-md-3" style="padding:0px;">s/d</label>
                                <div class="input-group col-md-7">
                                  <input class="form-control date"  id="input-tgl-mouakhir" name='tgl_mouakhir' value="">
                                </div>
                              </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-lg-2">
                            <label>Tgl. SPPHPT</label>
                            <div class="form-group">
                                <input class="form-control date"  id="input-tgl-spphptawal" name='tgl_spphptawal' value="">
                            </div>
                        </div>  
                        <div class="col-lg-3">
                            <label>&nbsp;</label>
                             <div class="form-group">
                                <label class="control-label col-md-3" style="padding:0px;">s/d</label>
                                <div class="input-group col-md-7">
                                  <input class="form-control date"  id="input-tgl-spphptakhir" name='tgl_spphptakhir' value="">
                                </div>
                              </div>
                        </div>
                        <div class="col-lg-2" style="border-top:1px #000000 solid;border-left:1px #000000 solid;background-color:#cccccc;">
                            <label>Inti</label>
                            <div class="form-group">
                                <input class="form-control "  id="input-luas-inti1" style="text-align:right;" name='luas_inti1' value='0'>
                            </div>
                        </div>  
                        <div class="col-lg-3" style="border-top:1px #000000 solid;border-right:1px #000000 solid;background-color:#cccccc;">
                            <label>&nbsp;</label>
                             <div class="form-group">
                                <label class="control-label col-md-3" style="padding:0px;">s/d</label>
                                <div class="input-group col-md-7">
                                  <input class="form-control "  id="input-luas-inti2" style="text-align:right;" name='luas_inti2' value='1000'>
                                </div>
                              </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-lg-2">
                            <label>Tgl. SPPAW</label>
                            <div class="form-group">
                                <input class="form-control date"  id="input-tgl-sppawawal" name='tgl_sppawawal' value="">
                            </div>
                        </div>  
                        <div class="col-lg-3">
                            <label>&nbsp;</label>
                             <div class="form-group">
                                <label class="control-label col-md-3" style="padding:0px;">s/d</label>
                                <div class="input-group col-md-7">
                                  <input class="form-control date"  id="input-tgl-sppawakhir" name='tgl_sppawakhir' value="">
                                </div>
                              </div>
                        </div>
                        <div class="col-lg-2" style="border-left:1px #000000 solid;border-bottom:1px #000000 solid;background-color:#cccccc;">
                            <label>Plasma</label>
                            <div class="form-group">
                                <input class="form-control "  id="input-luas-plasma1" style="text-align:right;" name='luas_plasma1' value='0' >
                            </div>
                        </div>  
                        <div class="col-lg-3" style="border-bottom:1px #000000 solid;border-right:1px #000000 solid;background-color:#cccccc;">
                            <label>&nbsp;</label>
                             <div class="form-group">
                                <label class="control-label col-md-3" style="padding:0px;">s/d</label>
                                <div class="input-group col-md-7">
                                  <input class="form-control "  id="input-luas-plasma2" style="text-align:right;" name='luas_plasma2' value='1000' >
                                </div>
                              </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-lg-2">
                            <label>Tgl. BAP</label>
                            <div class="form-group">
                                <input class="form-control date"  id="input-tgl-bapawal" name='tgl_bapawal' value=''>
                            </div>
                        </div>  
                        <div class="col-lg-3">
                            <label>&nbsp;</label>
                             <div class="form-group">
                                <label class="control-label col-md-3" style="padding:0px;">s/d</label>
                                <div class="input-group col-md-7">
                                  <input class="form-control date"  id="input-tgl-bapakhir" name='tgl_bapakhir' value="" >
                                </div>
                              </div>
                        </div>
                        <div class="col-lg-2" style="border-bottom:1px #000000 solid;border-left:1px #000000 solid;background-color:#cccccc;">
                            <label>Persentase inti</label>
                            <div class="form-group">
                                <input class="form-control "  style="text-align:right;" id="input-persen" name='persen1' value='0'>
                            </div>
                        </div>  
                        <div class="col-lg-3" style="border-bottom:1px #000000 solid;border-right:1px #000000 solid;background-color:#cccccc;">
                            <label>&nbsp;</label>
                             <div class="form-group">
                                <label class="control-label col-md-3" style="padding:0px;">s/d</label>
                                <div class="input-group col-md-7">
                                  <input class="form-control "  style="text-align:right;" id="input-persen" name='persen2' value='100'>
                                </div>
                              </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-2">         
                            <label>Inti / Plasma : </label>              
                            <div class="form-group">
                                <label class="radio-inline">
                                    <input type="radio" name="optionStatus" class="heading" id="optionStatus1" value="1"  >Inti
                                </label>
                                <label class="radio-inline">
                                    <input type="radio" name="optionStatus" class="heading" id="optionStatus2" value="2"  >Plasma
                                </label>
                                <label class="radio-inline">
                                    <input type="radio" name="optionStatus" class="heading" id="optionStatus3" value="3"  checked>Keseluruhan
                                </label>
                            </div>
                                  
                        </div>  
                        <div class="col-md-5">         
                            <label>Status Bayar : </label>              
                            <div class="form-group">
                                <label class="radio-inline">
                                    <input type="radio" name="status_bayar" class="heading" id="optionStatus1" value="2"  >Sudah
                                </label>
                                <label class="radio-inline">
                                    <input type="radio" name="status_bayar" class="heading" id="optionStatus2" value="1"  >Belum
                                </label>
                                <label class="radio-inline">
                                    <input type="radio" name="status_bayar" class="heading" id="optionStatus3" value="3"  checked>Keseluruhan
                                </label>
                            </div>
                               
                    <div class="separator">&nbsp;</div>
                    
                    
            </div>
            <div class="row">&nbsp;</div>
            <div class="row">&nbsp;</div>
            <div style="padding-left:15px;">
                <div class="row">
                    <div class="col-md-6">
                        <input type="hidden" id="aksi" name="aksi" >
                        <button id="btn-submit1" name="aksi" value="1" type="button" class="btn btn-primary" title="Cetak ke pembebasan Lahan" ><p class="fa fa-file-text" style="margin:0 0 0px;"></p></button>
                        <button id="btn-submit2" name="aksi" value="2" type="button" class="btn btn-primary" title="Export Excel" >Export Excel</button>
                        <button id="btn-submit3" name="aksi" value="3" type="button" class="btn btn-primary"  >Tabel Data Lahan</button>
                    </di
                    ></div>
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
<div class="modal fade" id="persil-modal" tabindex="-1" role="dialog" aria-labelledby="global-modal-label" aria-hidden="true">
    <div class="modal-dialog" style="width:400px;">
        <div id="global-modal-content" class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
                <h4 class="modal-title" id="global-modal-labels">Tabel Temporary Pencetakan Persil</h4>
                <div>&nbsp;</div>
                <input type="text" id="temp-id-persil" style="display:none;" value="" />
                <input type="text" id="urlPersil" style="display:none;" value="<?php echo site_url("landclear/get_checklist/no_persil"); ?>" />
                <input type="text" id="urlImport" style="display:none;" value="<?php echo site_url("landclear/import_list_persil"); ?>" />

            </div>
            <div id="modal-container">
                <div class="modal-body" style="max-height:420px; overflow-y:auto; cursor:pointer;">
                    <form role="form" method="POST" action="<?php echo site_url('landclear/persil_temp_insert'); ?>"  class="form-submits" name="" sync="-1" target="_blank" id="form">
                    <div class="row">
                        <div class="col-lg-6 col-md-6">
                            <label>PT / SITE</label>
                            <div class="input-group custom-search-form">
                                <input class="form-control" id="input-site-id2"  name="site-id2" style="background-color:white !important;">
                                <span class="input-group-btn">
                                    <button id="btn-site2" class="btn btn-default" type="button" url="<?php echo site_url("payroll/getSiteList"); ?>">
                                        <i class="fa fa-chevron-down"></i>
                                    </button>
                                </span>
                            </div>
                        </div>
                        <div class="col-lg-6 col-md-6">
                            <label>Afdelling</label>
                            <div class="input-group custom-search-form">
                                <input class="form-control" id="input-afdelling-id"  name="afdelling-id" style="background-color:white !important;">
                                <span class="input-group-btn">
                                    <button id="btn-afdelling" class="btn btn-default" type="button" url="<?php echo site_url("landclear/list_afdelling"); ?>">
                                        <i class="fa fa-chevron-down"></i>
                                    </button>
                                </span>
                            </div>
                        </div>
                        <div class="col-md-12 col-lg-12 col-xs-12" ><br>
                            <label><b>Status Bayar</b>  </label>
                            <label class="radio-inline">
                                <input type="radio" class="radio heading" name="status" id="status1" value="2"> Sudah   
                            </label>
                            <label class="radio-inline">
                                <input type="radio" class="radio heading" name="status" id="status2" value="1" checked>Belum
                            </label>
                            <label class="radio-inline">
                                <input type="radio" class="radio heading" name="status" id="status3" value="3" checked>Semua
                            </label>
                        </div>
                        <div class="col-md-12 col-lg-12 col-xs-12" style="border:1px"><br>
                            <label>Import Excel</label>
                            <input type="file" name="file" class="form-control">
                            
                        </div>
                        <div class="col-md-12 col-lg-12 col-xs-12 right" ><br>
                             
                             <button id="import" type="button"  class="btn btn-primary"  >Import</button>
                        </div>
                    </div>
                    <br>
                    
                    <table id="fixed-table2" class="table table-bordered table-hover"  style="margin-bottom:-5px;">
                        <thead>
                            <tr>
                                <th>
                                    <input type="checkbox" id="check-all-br"/>
                                </th>                           
                                <th>Persil</th>
                            </tr>
                        </thead>
                        <tbody id="tbl-input-row-br">
                            <tr id="0">
                                <td class="bottom">
                                    <input id="chk-brbox0" type="checkbox" class="br_detail"/>
                                </td>
                               
                                <td>
                                    <input id="input-persil0"  name="br_persil[]"   class="form-control br_detail" style="cursor:pointer !important;width:270px;" url="<?php echo site_url("landclear/get_checklist/no_persil"); ?>">
                                    <input type="hidden" id="hid-persil0"  name="hid_persil[]"  class="form-control" style="width:150px;" >
                                </td>
                               
                            </tr>
                        </tbody>
                    </table>
            
                    
                </div>

                <div class="modal-footer">
                    <button title="Tambah baris" id="btn-add-row-br" type="button" class="btn btn-primary btn-sm detail" data-toggle="tooltip" data-placement="top" <?php if (isset($flag) && $flag=='2'){echo trim('disabled="disabled"');}?>>
                        <p class="fa fa-plus" style="margin:0 0 0px;"></p>
                    </button>
                    <button type="reset" class="btn btn-default btn-sm" data-dismiss="modal" id="btn-modal" >Keluar</button>
                    <button id="btn-remove-row-br" type="button" class="btn btn-danger btn-sm detail" style="background-color:#dd4b39;"  name="input-persil" >Hapus Detail </button>
                    <button id="btn-cetak-br" type="button" class="btn btn-success btn-sm"  >Cetak Persil</button>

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
                    <button class="btn btn-default" type="button" id='search_modal' title='global-sel-id#searchModal1'>
                        <i class="fa fa-search"></i>
                    </button>                            
                    </span>
                </div>
            </div>
            <div id="modal-container">
                <div class="modal-body" style="max-height:420px; overflow-y:auto; cursor:pointer;">
                    <table  class="table table-hover" id="global-sel-id">
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- /.modal -->