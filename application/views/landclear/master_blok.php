 <?php
 
 $now = date('d/m/Y'); 
 $i=1;
 ?>
<style type="text/css">
    div.dataTables_wrapper { min-height: 300px; }
</style>
<script type="text/javascript" src="<?php echo base_url();?>js/lc.js"></script>
<link href="<?php echo base_url();?>css/morris.css">

<script type="text/javascript" src="<?php echo base_url();?>js/raphael-min.js"></script>
<script type="text/javascript" src="<?php echo base_url();?>js/morris.min.js"></script>
<h1 class="page-header">Setup Master Blok</h1>
<h5><a href="<?php echo site_url('accounting');?>">Pembebasan Lahan</a> / Master Blok</h5>
<div class="panel panel-default">
    <div class="panel-heading header-container">
        <div class="row">
            <div class="col-sm-12 col-md-12 col-lg-12 col-xs-12">
                <div class="form-inline">
                    <center>
                        <label style="font-size:24px;" class="header-label">Master Blok</label>
                        <div class="form-group">
                            <!-- <div id="blok-key" class="col-sm-2 col-md-2 col-lg-2 col-xs-2" style="display:none;">
                                <img style="height:24px" src="<?php echo base_url();?>img/key.png">
                            </div> -->
                        </div>
                    </center>
                </div>
            </div>
        </div>
    </div>
    <div class="panel-body">
        <div class="formMaster">
        <div class="backdrop"></div><div class="modals"><img src="<?php echo base_url();?>/img/loading.gif" alt="" title="" /></div>
            <form role="form" target="_blank" method="POST"  action="<?php echo site_url('landclear/cetakMasterBlok');?>" sync="-1">
                  <input type="hidden" id="urlData" value="<?php echo site_url('landclear/get_master_blokOnly');?>">  
                  <input type="hidden" id="urlPotensi" value="<?php echo site_url('landclear/prosesPotensiperTahun');?>">  
                  <input type="hidden" id="urlPotensiSeluruh" value="<?php echo site_url('landclear/prosesPotensiSeluruh');?>">  
                  <input type="hidden" id="urlCetak1" value="<?php echo site_url('landclear/cetakPerAfdelling');?>">                   
                  <input type="hidden" id="urlUmur" value="<?php echo site_url('landclear/getUmurTahunTanam');?>">  
                  <input type="hidden" id="urlPost" value="<?php echo site_url('landclear/postMasterBlok');?>">  
                  <input type="hidden" id="urlDelete" value="<?php echo site_url('landclear/delmasterblok');?>">   
                  <input type="hidden" id="urlGraph" value="<?php echo site_url('landclear/potensiVsRrealisasiGraph');?>">   
                  <div class="row">
                    <div class="col-xs-7 col-sm-6 col-md-4 col-lg-2">
                        <div class="form-group">
                            <label>PT / SITE</label>
                            
                            <div class="input-group custom-search-form">
                                    <input class="form-control site" readonly="readonly" id="input-site-id" style=" cursor:pointer !important; background-color:white !important;" name="site_id" value="" url="<?php echo site_url("payroll/getSiteList"); ?>"></td>
                                <span class="input-group-btn">
                                    <button id="btn-site" class="btn btn-default" type="button" url="<?php echo site_url("payroll/getSiteList"); ?>">
                                        <i class="fa fa-chevron-down"></i>
                                    </button>
                                </span>
                            </div>
                        </div>
                    </div>
                    <div class="col-xs-7 col-sm-7 col-md-7 col-lg-7">
                        <div class="form-group">
                            <label>&nbsp</label>
                                <input class="form-control" name="site_name" readonly="readonly" id="input-site-name" style=" cursor:none !important; background-color:white !important;" value="">
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-xs-8 col-sm-8 col-md-4 col-lg-2">
                        <div class="form-group">
                            <label>Afdeling</label>
                            <select class="form-control" name="input-afdeling" id='input-afdeling'>
                                <option value="">Seluruh Afdelling</value>
                                <?php foreach ($afdelling as $row){ 
                                        if ($row->afdelling == '01'){
                                        ?>
                                            <option value="<?php echo $row->afdelling;?>" selected><?php echo $row->afdelling;?></option>
                                        <?php        
                                        }else{
                                        ?>
                                            <option value="<?php echo $row->afdelling;?>" ><?php echo $row->afdelling;?></option>
                                        <?php   
                                        }
                                    ?>
                                   
                                <?php } ?>
                            </select>
                        </div>
                    </div>
                    <div class="col-xs-4 col-sm-4 col-md-2 col-lg-2">
                        <div class="form-group">
                            <label>Umur tahun tanam</label>
                            
                            <div class="input-group custom-search-form">
                                    <input class="form-control" readonly="readonly" id="input-umurtanam" name="tahun-panen" style=" cursor:pointer !important; background-color:white !important;" value="1">
                                <span class="input-group-btn">
                                    <button id="btn-umurtanam" class="btn btn-default" type="button" >
                                        <i class="fa fa-chevron-down"></i>
                                    </button>
                                </span>
                            </div>
                        </div>
                    </div>
                    <div class="col-xs-4 col-sm-4 col-md-2 col-lg-1">
                        <div class="form-group">
                            <label>&nbsp;</label>
                                <input class="form-control" readonly="readonly" id="input-bulantanam" name="bulan-panen" style=" cursor:none !important; background-color:white !important;" value='36'>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-xs-8 col-sm-8 col-md-4 col-lg-2">
                        <div class="form-group">
                            <label>Bulan</label>
                                <input class="form-control"  id="input-bulan" style=" background-color:white !important;" >
                        </div>
                    </div>
                    <div class="col-xs-8 col-sm-8 col-md-4 col-lg-2">
                        <div class="form-group">
                            <label>Tahun</label>
                                <input class="form-control"  id="input-tahun" style="background-color:white !important;" >
                        </div>
                    </div>
                    <div class="col-xs-10 col-sm-10 col-md-6 col-lg-1">
                    </div>
                     <div class="col-xs-10 col-sm-10 col-md-6 col-lg-3">
                        <div class="form-group">
                            <label></label>
                            <BR>
                                <button id="input-potensi-tanam" name='potensi' type="button" class="btn btn-primary btn-md">POTENSI / TAHUN TANAM</button>
                        </div>
                    </div>
                      <div class="col-xs-10 col-sm-10 col-md-6 col-lg-4">
                        <div class="form-group">
                            <label></label>
                            <BR>
                                <button id="input-potensi-tanam" name='potensi-seluruh' type="button" class="btn btn-primary btn-md">POTENSI SELURUH TAHUN TANAM</button>
                        </div>
                    </div>

                </div>
                <div class="row">&nbsp;</div>

                <div class="row">
                    <div class="col-xs-12">
                           <div class="backdrop2"></div><div class="modals2"><img src="<?php echo base_url();?>/img/loading.gif" alt="" title="" /></div>
                             <table id="fixed-table" class="table table-striped table-bordered table-hover" style="margin-bottom:-5px;">
                                <thead class="header">
                                    <tr>
                                        <th>
                                          <input type="checkbox" id="check-all"/>
                                        </th>
                                        <th></th>
                                        <th >Identitas</th>
                                        <th>Blok</th>
                                        <th>Luas</th>
                                        <th>Awal Pokok</th>
                                        <th>SPH</th>
                                        <th>Bulan</th>
                                        <th>Tahun</th>
                                        <th>Panen</th>
                                        <th>Tanam</th>
                                        <th>Sisip</th>
                                        <th>Mati</th>
                                        <th>Panen</th>
                                        <th>Petani / Pemilik</th>

                                    </tr>
                                </thead>
                                <tbody id="body1-mandor-sel-id">
                                    <tr id="1">
                                        <td align="center" valign="center" style="width:30px;">
                                            <input type="checkbox" id="input-input_chbox_0"/>
                                        </td>
                                        <td> 
                                        <button id="btn-sync-fr-a0" type="button" class="btn btn-primary btn-sm" value="0">
                                            <p id="sync-a0" class="fa  fa-rotate-right" style="margin:0 0 0px;"></p>
                                            <p id="de-sync-a0" class="fa  fa-refresh" style="margin:0 0 0px;display:none;" ></p>
                                        </td>
                                        <td><input class="form-control" name="identitas[]" id="input-identitas0" style=" background-color:white !important;width:100px;" >
                                            <input type="hidden" id="hidden-identitas0"></td>
                                        <td><input class="form-control"  name="blok[]" id="input-blok0" style=" background-color:white !important;width:100px;" >
                                            <input type="hidden" id="hidden-blok0"></td>
                                        <td><input class="form-control number"  name="luas[] "id="input-luas0" style=" background-color:white !important;width:100px;" ></td>
                                        <td><input class="form-control number"  name="pokok[]" id="input-pokok0" style=" background-color:white !important;width:100px;" ></td>
                                        <td><input class="form-control"  name="sph[]" readonly="readonly" id="input-sph0" style=" background-color:white !important;width:100px;" ></td>
                                        <td><input class="form-control number"  name="bulan[]" id="input-bulan0" style=" background-color:white !important;width:50px;" >
                                            <input type="hidden" id="hidden-bulan0"></td>
                                        <td><input class="form-control number"  name"tahun[]" id="input-tahun0" style=" background-color:white !important;width:60px;" >
                                            <input type="hidden" id="hidden-tahun0"></td>
                                        <td><input class="form-control"  name="panen[]" readonly="readonly" id="input-panen0" style=" background-color:white !important;width:100px;" ></td>
                                         <td>
                                            <input class="form-control"  id="input-tanam0" style=" width:100px;" disabled>
                                        </td>
                                         <td>
                                            <input class="form-control"  id="input-sisip0" style=" width:100px;" disabled>
                                        </td>
                                         <td>
                                            <input class="form-control"  id="input-mati0" style="width:100px;" disabled>
                                        </td>
                                         <td>
                                            <input class="form-control"  id="input-panen0" style="width:100px;" disabled>
                                        </td>
                                        <td class="bp-cell"><button type="button" class="btn btn-default btn-sm bp-btn" disabled>-</button></td>

                                    </tr>
                                </tbody>
                        </table>
                    </div>
                </div>
                <div class="row">&nbsp;</div>
                    <div class="col-md-12">
                       <p id="jml">Jumlah Baris :1</p>                  
                </div>
                <div class="row">&nbsp;</div>
                <div class="row">
                    <div class="col-md-2">
                        <button title="Tambah baris" id="btn-add-row" type="button" class="btn btn-primary btn-sm" data-toggle="tooltip" data-placement="top" title="Tambah Baris">
                            <p class="fa fa-plus" style="margin:0 0 0px;"></p>
                        </button>
                          <button type="submit" name='aksi' value='1' title="Cetak Per Afdelling" class="btn btn-primary btn-sm" >
                            <p class="fa fa-file-text" style="margin:0 0 0px;"></p>
                        </button>               

                        <button type="submit" name='aksi' value='2' title="Cetak Per Tahun" class="btn btn-primary btn-sm" >
                            <p class="fa fa-file-text" style="margin:0 0 0px;"></p>
                        </button>
                        
                      
                    </div>
                    <div class="col-lg-10" >
                        
                            <button type="submit" name='aksi' value='3' title="Cetak Potensi vs Realisasi" class="btn btn-primary btn-sm" >
                                Reporting Potensi Vs Realisasi
                            </button>
                        
                        
                            <button type="submit" name='aksi' value='4' title="Cetak Potensi " class="btn btn-primary btn-sm" >
                                Reporting Potensi Tahun
                            </button>
                
                        
                                <button type="submit" name='aksi' value='8' title="Cetak Potensi " class="btn btn-primary btn-sm" >
                                    Reporting Potensi Tahun per TM
                                </button>
                                    :
                                <div class="pembungkus-lokasi">
                                 <input type="text" style="width:60px;" class="form-control"  name="tahunRepPotensi" id="tahunPotensi" value="2015">   
                                </div>
                                </div>
                        
                    </div>
                   
                </div>  
                <div class="row">&nbsp;</div>
                
                <div class="row">&nbsp;</div>
                
                 <div class="row">
                     <div class="col-md-5"  >
                         <button id="btn-grafik" type="button" name='aksi' value='8' class="btn btn-warning btn-sm" >Grafik </button>
                         <button id="btn-pokok" type="submit" name='aksi' value='5' class="btn btn-primary btn-sm" >Pokok </button>
                         <button id="btn-luas" type="submit" name='aksi' value='6' class="btn btn-primary btn-sm" >Luas </button>
                         <button id="btn-thtanam" type="submit" name='aksi' value='7' class="btn btn-primary btn-sm" >Th.Tanam </button>
                         <button id="btn-remove-rows" type="button" class="btn btn-danger btn-sm" style="background-color:#dd4b39;" >Hapus Detail </button>
                    </div>
                 </div>

        </form>         
        </div>
        <div class="grafikblok">
            <div class="row">
                <div class="col-lg-2">
                    <b>Kode PT</b> 
                </div>
                <div class="col-lg-10" id="kodeptGraf">
                   :
                </div>
            </div>  
            <div class="row">
                <div class="col-lg-2">
                    <b>Nama PT</b> 
                </div>
                <div class="col-lg-10" id="namaptGraf">
                   :
                </div>
            </div> 
            <div class="row">
                <div class="col-lg-2">
                    <b>Afdelling</b> 
                </div>
                <div class="col-lg-10" id="afdGraf">
                   :
                </div>
            </div> 
            <div class="row">
                <div class="col-lg-2">
                    <b>Tahun</b> 
                </div>
                <div class="col-lg-10" id="tahunGraf">
                   :
                </div>
            </div>   
            <div class="row">
                <div class="col-lg-12">
                    <div id="graph"></div>
                </div>
            </div>
            <div class="row">
                <div class="col-lg-1">
                    <button id="btn-back" type="button" name='aksi' value='8' class="btn btn-primary btn-sm" >Kembali </button>
                </div>

                <div class="col-lg-1">
                    <button id="btn-print" type="button" name='aksi' value='8' class="btn btn-primary btn-sm" >Print </button>
                </div>
            </div>
            
        </div>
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
                    <button class="btn btn-default" type="submit" id='search_modal' title='tbl-sel-id#searchModal1'>
                        <i class="fa fa-search"></i>
                    </button>                            
                    </span>
                </div>
            </div>
            <div id="modal-container">
                <div class="modal-body" style="max-height:420px; overflow-y:auto; cursor:pointer;">
                    
                    <table  class="table table-hover" id="tbl-sel-id">
                        <tbody>
                            <?php 
                            foreach($site as $st){
                                if ($st->option_level == 0 || $st->option_level == 1 || $st->option_level == 2){
                                    echo '<tr style="background-color:#dff0d8; cursor:not-allowed;">';
                                }else{
                                    echo '<tr id="'.$st->kode_pt.'" attrname="'.$st->nama_pt.'">';
                                }
                                
                                if ($st->option_level == 0) {
                                    echo "<td>".$st->kode_pt." <td>".$st->nama_pt."</td><td>&nbsp;</td>";
                                }

                                if($st->option_level == 1){
                                    echo "<td>".$st->kode_pt."<td style='padding-left:45px;'>".$st->nama_pt."</td><td>&nbsp;</td>";
                                        
                                }
                                if($st->option_level == 2){
                                    echo "<td>".$st->kode_pt."<td style='padding-left:65px;'>".$st->nama_pt."</td><td>&nbsp;</td>";
                                }

                                if($st->option_level == 3){
                                    echo "<td>".$st->kode_pt."<td style='padding-left:85px;'>".$st->nama_pt."</td><td>&nbsp;</td>";
                                }
                                echo '</tr>';           
                            }?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        <!-- /.modal-content -->
    </div>
    <!-- /.modal-dialog -->
</div>

<div class="modal fade" id="tm-modal" tabindex="-1" role="dialog" aria-labelledby="glotmbal-modal-label" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
                <br>
                <div class="input-group custom-search-form">                   
                    <input type="text" class="form-control" placeholder="Search..." name="filterModal" id="searchModal2" title="tbl-sel-id-mandor">
                    <span class="input-group-btn">
                    <button class="btn btn-default" type="submit" id='search_modal' title='tbl-sel-tm#searchModal2'>
                        <i class="fa fa-search"></i>
                    </button>                            
                    </span>
                </div>
            </div>
            <div id="modal-container">
                <div class="modal-body" style="max-height:420px; overflow-y:auto; cursor:pointer;">
                    
                    <table   class="table table-hover" id="tbl-sel-tm">
                        <thead>
                            <th>TM</th>
                            <th>Tahun</th>
                        </thead>
                        <tbody id='tm'>                         
                            
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        <!-- /.modal-content -->
    </div>
    <!-- /.modal-dialog -->
</div>

<div class="modal fade" id="lahan-modal" tabindex="-1" role="dialog" aria-labelledby="glotmbal-modal-label" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
                <br>
                <div class="input-group custom-search-form">                   
                    <input type="text" class="form-control" placeholder="Search..." name="filterModal" id="searchModal3" title="tbl-sel-id-mandor">
                    <span class="input-group-btn">
                    <button class="btn btn-default" type="submit" id='search_modal' title='tbl-sel-lahan#searchModal3'>
                        <i class="fa fa-search"></i>
                    </button>                            
                    </span>
                </div>
            </div>
            <div id="modal-container">
                <div class="modal-body" style="max-height:420px; overflow-y:auto; cursor:pointer;">
                    <input type="text" id="temp-id-lahan" style="display:none;" value="" />
                    <table  class="table table-hover" id="tbl-sel-lahan">
                        <tbody id='tm'>                         
                            <tr id="1"  attrname='INTI'>
                                <td>1</td>
                                <td>INTI</td>
                            </tr>
                            <tr id="2" attrname='PLASMA'>
                                <td>2</td>
                                <td>PLASMA</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        <!-- /.modal-content -->
    </div>
    <!-- /.modal-dialog -->
</div>

<div class="modal fade" id="dept-modal" tabindex="-1" role="dialog" aria-labelledby="glotmbal-modal-label" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
                <br>
                <div class="input-group custom-search-form">                   
                    <input type="text" class="form-control" placeholder="Search..." name="filterModal" id="searchModal4" title="tbl-sel-id-mandor">
                    <span class="input-group-btn">
                    <button class="btn btn-default" type="submit" id='search_modal' title='tbl-sel-dept#searchModal4'>
                        <i class="fa fa-search"></i>
                    </button>                            
                    </span>
                </div>
            </div>
            <div id="modal-container">
                <div class="modal-body" style="max-height:420px; overflow-y:auto; cursor:pointer;">
                    <input type="text" id="temp-id-dept" style="display:none;" value="" />
                    <table  class="table table-hover" id="tbl-sel-dept">
                        <tbody id='tm'>                         
                            <tr id="1"  attrname='TANAMAN'>
                                <td>1</td>
                                <td>TANAMAN</td>
                            </tr>
                            <tr id="2" attrname='TEKNIK'>
                                <td>2</td>
                                <td>TEKNIK</td>
                            </tr>
                            <tr id="3" attrname='UMUM'>
                                <td>3</td>
                                <td>UMUM</td>
                            </tr>
                            <tr id="4" attrname='PABRIK'>
                                <td>4</td>
                                <td>PABRIK</td>
                            </tr>
                            <tr id="5" attrname='CSR'>
                                <td>5</td>
                                <td>CSR</td>
                            </tr>
                            <tr id="6" attrname='GIS'>
                                <td>6</td>
                                <td>GIS</td>
                            </tr>
                            <tr id="7" attrname='SPI'>
                                <td>7</td>
                                <td>SPI</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        <!-- /.modal-content -->
    </div>
    <!-- /.modal-dialog -->
</div>

<div class="modal fade" id="potensi-modal" tabindex="-1" role="dialog" aria-labelledby="glotmbal-modal-label" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
                Pilih Metode Perhitungan (Standar Marihat)
            </div>
            <div id="modal-container">
                <div class="modal-body" style="max-height:420px; overflow-y:auto; cursor:pointer;">
                    <div class="row">
                        <div class="col-xs-8 col-sm-8 col-md-4 col-lg-4">
                            <div class="form-group">
                                <label>Metode Perhitungan</label>
                                    <select class="form-control" id="perhitungan">
                                        <option value=""></option>
                                        <option value="ts1">Ton/Ha (S1)</option>
                                        <option value="ts2">Ton/Ha (S2)</option>
                                        <option value="ts3">Ton/Ha (S3)</option>
                                        <option value="ps1">Ton/Ha (P1)</option>
                                        <option value="ps2">Ton/Pokok (P2)</option>
                                        <option value="ps3">Ton/Pokok (P3)</option>
                                    </select>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="reset" class="btn btn-default" data-dismiss="modal">Keluar</button>
                        <button id="potensi-tanam" type="button" class="btn btn-primary btn-md">Proses</button>
                        <button id="potensi-seluruh-tanam" type="button" class="btn btn-primary btn-md">Proses</button>
                    </div>
           </div>
        </div>
        <!-- /.modal-content -->
    </div>
    <!-- /.modal-dialog -->
</div>


<!-- ================= PETANI / PEMILIK PER BLOK ================= -->
<input type="hidden" id="urlBpCounts" value="<?php echo site_url('landclear/blok_petani_counts');?>">
<input type="hidden" id="urlBpList" value="<?php echo site_url('landclear/blok_petani_list');?>">
<input type="hidden" id="urlBpSearch" value="<?php echo site_url('landclear/blok_petani_search');?>">
<input type="hidden" id="urlBpAdd" value="<?php echo site_url('landclear/blok_petani_add');?>">
<input type="hidden" id="urlBpDelete" value="<?php echo site_url('landclear/blok_petani_delete');?>">
<div class="modal fade" id="bp-modal" tabindex="-1" role="dialog" aria-labelledby="bp-modal-title" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-label="Tutup">&times;</button>
                <h4 class="modal-title" id="bp-modal-title">Petani / Pemilik Blok <b id="bp-blok"></b> <small>PT <span id="bp-pt"></span></small></h4>
            </div>
            <div class="modal-body">
                <div id="bp-alert" class="alert" style="display:none;" role="alert"></div>

                <div class="bp-add">
                    <label for="bp-search">Tambah NPK dari Master Biodata</label>
                    <div class="bp-add-row">
                        <div class="bp-search-wrap">
                            <input type="text" class="form-control" id="bp-search" placeholder="Ketik NPK atau nama..." autocomplete="off">
                            <ul class="bp-results" id="bp-results" role="listbox" style="display:none;"></ul>
                        </div>
                        <input type="text" class="form-control" id="bp-ket" maxlength="255" placeholder="Keterangan (opsional)">
                        <button type="button" class="btn btn-success" id="bp-add-btn" disabled><i class="fa fa-plus"></i> Tambah</button>
                    </div>
                    <p class="bp-chosen" id="bp-chosen">Pilih NPK dari hasil pencarian.</p>
                </div>

                <div class="table-responsive">
                    <table class="table table-striped table-bordered table-hover bp-table">
                        <thead>
                            <tr>
                                <th style="width:40px;">No</th>
                                <th>NPK</th>
                                <th>Nama</th>
                                <th>Status Biodata</th>
                                <th>Keterangan</th>
                                <th>Diinput</th>
                                <th style="width:60px;"></th>
                            </tr>
                        </thead>
                        <tbody id="bp-body">
                            <tr><td colspan="7" class="text-center text-muted">Memuat...</td></tr>
                        </tbody>
                    </table>
                </div>
            </div>
            <div class="modal-footer">
                <span class="bp-total" id="bp-total"></span>
                <button type="button" class="btn btn-default" data-dismiss="modal">Tutup</button>
            </div>
        </div>
    </div>
</div>
<style>
    .bp-cell { white-space: nowrap; }
    .bp-btn { min-width: 92px; }
    .bp-btn .badge { margin-left: 4px; }
    .bp-btn.bp-empty { color: #6b7280; }
    .bp-add { background: #f6f8f7; border: 1px solid #e3e8e5; border-radius: 8px; padding: 12px; margin-bottom: 14px; }
    .bp-add label { font-weight: 600; margin-bottom: 6px; }
    .bp-add-row { display: flex; gap: 8px; flex-wrap: wrap; }
    .bp-search-wrap { position: relative; flex: 2 1 240px; }
    .bp-add-row #bp-ket { flex: 2 1 180px; width: auto; }
    .bp-add-row #bp-add-btn { flex: 0 0 auto; }
    .bp-results { position: absolute; z-index: 20; left: 0; right: 0; top: 100%; margin: 2px 0 0; padding: 4px 0; list-style: none;
                  background: #fff; border: 1px solid #d5dbd8; border-radius: 6px; box-shadow: 0 8px 20px rgba(0,0,0,.12); max-height: 260px; overflow-y: auto; }
    .bp-results li { padding: 7px 10px; cursor: pointer; display: flex; justify-content: space-between; gap: 10px; }
    .bp-results li:hover, .bp-results li.active { background: #e7f3ec; }
    .bp-results li small { color: #6b7280; }
    .bp-results li.bp-none { cursor: default; color: #6b7280; }
    .bp-chosen { margin: 6px 0 0; font-size: 12px; color: #6b7280; }
    .bp-chosen b { color: #1f6b45; }
    .bp-total { float: left; line-height: 34px; color: #6b7280; }
</style>
<script type="text/javascript" src="<?php echo base_url();?>js/blok-petani.js?v=3"></script>
