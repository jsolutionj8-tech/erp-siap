 <?php
 $now = date('d/m/Y'); 
 $i=1;
 ?>
 <script type="text/javascript" src="<?php echo base_url();?>js/popup_spk.js"></script>
 <script>
$(document).ready(function() {
    $("#periodeAwal").mask("99/99/9999",{placeholder:"dd/mm/yyyy"});
    $("#periodeAkhir").mask("99/99/9999",{placeholder:"dd/mm/yyyy"});
     
    $('#proses').click(function (event) {
        var site = $("#input-site-id").val();
        if (site ==''){
            alert('Pilih site terlebih dahulu!...');
            return false;
        }
        $("#msg").html("Proses backup sedang berlangsung, jangan tutup browser sampai file terdownload .... ");
        $('.form-backup').trigger('submit');
    }); 
});    
</script>
<style type="text/css">
    div.dataTables_wrapper { min-height: 300px; }
</style>

<h1 class="page-header">Backup Data</h1>
 <h5><a href="<?php echo site_url('spk');?>">Spk</a> / Backup Data</h5>
<div class="panel panel-default">
    <div class="panel-heading">
        <center><label>Backup Data</label></center>
    </div>
    <div class="panel-body">
        <div class="backdrop"></div><div class="modals"><img src="<?php echo base_url();?>/img/loading.gif" alt="" title="" /></div>
            <form role="form" method="POST" class="sform-backup" action="<?php echo site_url('spk/backup_proses'); ?>" name="backup" sync="-1">
                <input type="hidden" id="urlProses" value="<?php echo site_url('spk/backup_proses');?>">                
                <div class="row">
                    <div class="col-lg-2 col-md-3">
                        <div class="form-group">
                            <label>PT / SITE</label>
                                <div class="input-group custom-search-form">
                                <input class="form-control heading" id="input-site-id"  name="site" >
                                <span class="input-group-btn heading">
                                    <button id="btn-site" class="btn btn-default heading" type="button" url="<?php echo site_url("payroll/getSiteList"); ?>" >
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
                </div>
                 <div class="row">           
                <div class="col-lg-2 col-md-3">
                    <label>Kode Kontraktor</label>
                    <div class="input-group custom-search-form">
                        <input class="form-control detail" id="input-kode-kontraktor"   name="kode_kontraktor"  >
                        <span class="input-group-btn">
                            <button id="btn-kode-kontraktor" class="btn btn-default"  type="button" url="<?php echo site_url("spk/load_master_kontraktor"); ?>" >
                                <i class="fa fa-chevron-down"></i>
                            </button>
                        </span>
                    </div>                 
                </div>
                <div class="col-xs-4">
                    <div class="form-group">
                        <label>&nbsp</label>
                            <input class="form-control" readonly="readonly" id="input-nama-kontraktor" style=" cursor:none !important; background-color:white !important;" value="<?php if (isset($nama_kontraktor)){echo trim($nama_kontraktor);};?>"  >
                    </div>
                </div> 

            </div>
            <div class="row">
                <div class="col-md-6">
                    <label>No. PPK</label>
                    <div class="input-group custom-search-form">
                        <input class="form-control detail" id="input-ppk-id"  name="no_ppk"  url="<?php echo site_url("spk/load_ppk"); ?>" >
                        <span class="input-group-btn">
                            <button id="btn-ppk" class="btn btn-default detail" type="button" url="<?php echo site_url("spk/load_ppk"); ?>" >
                                <i class="fa fa-chevron-down"></i>
                            </button>
                        </span>
                    </div>  
                </div>
            </div>
            <div class="row">  
                <div class="col-lg-6 col-md-12">
                    <label>No. SPK</label>
                    <div class="input-group custom-search-form">
                        <input class="form-control heading" id="input-spk-id"  name="no_kontrak"  url="<?php echo site_url("spk/load_spk"); ?>" >
                        <span class="input-group-btn">
                            <button id="btn-spk" class="btn btn-default heading detail" type="button" url="<?php echo site_url("spk/load_spk"); ?>" report="true">
                                <i class="fa fa-chevron-down"></i>
                            </button>
                        </span>
                    </div>  
                </div>
            </div>
            <div class="row">
                <div class="col-sm-11 col-md-10 col-lg-6 col-xs-11">
                    <label>No BAHP</label>
                    <div class="input-group custom-search-form">
                        <input class="form-control" id="input-bahp-id" name="no_bahp">
                        <span class="input-group-btn">
                            <button id="btn-bahp" url="<?php echo site_url("spk/load_bahp"); ?>" class="btn btn-default" type="button">
                                <i class="fa fa-chevron-down"></i>
                            </button>
                        </span>
                    </div>
                </div>
            </div>
                 <div class="row">
                    <div class="col-lg-5 col-md-7">
                        <div class="form-group">
                            <label>Periode </label>
                            <table width="100%">
                                <tr>
                                    <td><input type="input"  value="<?php if (isset($periode_awal)){echo trim($periode_awal);}else{echo $now;}?>" class="form-control date" id="periodeAwal" name="periodeAwal"  style="width:150px;display:inline;"  >                              
                                    &nbsp;&nbsp;s/d&nbsp;&nbsp;
                                    <input type="input"  value="<?php if (isset($periode_akhir)){echo trim($periode_akhir);}else{echo $now;}?>" class="form-control date" id="periodeAkhir" name="periodeAkhir"  style="width:150px;display:inline;"  > </td>                              
                                </tr>
                            </table>
                        </div>
                    </div>

                </div>
                <div class="row" >
                    <div class="col-lg-5 col-md-7" >
                        <div class="panel panel-default">
                            <div class="panel-heading">
                                Modul
                            </div>
                            <div class="panel-body">
                                <div class="form-group">
                                    <label class="radio-inline">
                                        <input type="radio" name="modul" id="modul1" value="1" checked>Master
                                    </label>
                                    <label class="radio-inline">
                                        <input type="radio" name="modul" id="modul2" value="2"  >Transaksi
                                    </label>
                                    <label class="radio-inline">
                                        <input type="radio" name="modul" id="modul3" value="3"  >Transaksi & Master
                                    </label>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="row"><div class="col-md-12" id="msg" style="color:green;"></div></div>
                <div class="row">&nbsp;</div>
                <div class="row">
                    <div class="col-md-12">
                    <button id="proses" type="submit"  class="btn btn-primary"  >Proses</button>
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
