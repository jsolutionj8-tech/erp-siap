<?php
if ($status_gaji == '1'){
    $judul = 'Level Karyawan';
    $show = 'none';
    $ismandor = 'Atasan';
}else{
    $judul = 'Kemandoran';
    $show='block';
    $ismandor = 'Mandor';
}

?> 
 
 <script type="text/javascript" src="<?php echo base_url();?>js/kemandoran.js"></script>
<h1 class="page-header"><?php echo $judul;?></h1>
<script type="text/javascript" src="<?php echo base_url();?>js/crud.js"></script>
<script type="text/javascript" src="<?php echo base_url();?>js/popup_payroll.js"></script>

<h5><a href="<?php echo site_url('payroll');?>">Payroll</a> / <a href="<?php echo site_url('payroll/kemandoran');?>"><?php echo $judul;?></a>/ Form <?php echo $judul;?> </h5>

<div class="panel panel-default">
    <div class="panel-heading">
        <div class="row">
            <div class="col-md-12">
                <div class="form-inline">
                    <center>
                        <label style="font-size:24px;">Setup <?php echo $judul;?></label>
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
            <form role="form" class="form-submit" method="POST" id="formBiodatas" action="<?php echo site_url('payroll/postKemandoran'); ?>" name="<?php echo site_url('payroll/kemandoran'); ?>" sync="-1">
                <input type="text" id="selectedRow" name="selectedRow" value="0" style="display:none;"/>
                <input type="hidden" value="<?php echo $aksi;?>" name="action">
                <input type="hidden" value="<?php echo $status_gaji;?>" name="statusaktifitas" id="statusaktifitas">
                <input type="hidden" value="<?php echo site_url("payroll/cetakKemandoran"); ?>" id="urlCetak" name="urlCetak">
                <input type="hidden" id="urlBatal" value="<?php echo site_url("payroll/update_flag_kemandoran"); ?>">
                <input type="hidden" value="<?php echo site_url('payroll/deleteMandorBaris')?>" id="urlDelete">
                <input type="hidden" id="urlDeleteSeluruh" value="<?php echo site_url("payroll/deleteMandorBarisSeluruh"); ?>">  
                <input type="hidden" id="urlMandor" value="<?php echo site_url("payroll/free_mandor"); ?>">  
                <input type="hidden" id="urlAnggota" value="<?php echo site_url("payroll/free_anggota"); ?>"> 
                <input type="hidden" id="urlDeleteHeading" value="<?php echo site_url("payroll/delete_kemandoran"); ?>">   
                <input type="hidden" value="<?php if (isset($flag)){echo trim($flag);}else{echo "1";}?>" name="flag" id="flag">
                <div class="row">
                    <div class="col-md-4 col-lg-4 col-xs-8" >
                        <label><b>Domisili</b>  </label>
                        <label class="radio-inline">
                            <input type="radio" class="radio heading" name="lokasi" id="lokasi1" value="1" <?php if(isset($domisili)&&(trim($domisili)=='1')){echo "checked ";}?> <?php if (isset($kode_pt)){echo trim('disabled="disabled"');}?>> HO
                        </label>
                        <label class="radio-inline">
                            <input type="radio" class="radio heading" name="lokasi" id="lokasi2" value="2" <?php if(isset($domisili)&&(trim($domisili)=='2')){echo "checked ";}else if(!isset($domisili)    ){echo "checked";}?> <?php if (isset($kode_pt)){echo trim('disabled="disabled"');}?>>Site
                        </label>
                    </div>
                </div>
                <div class="row">
                    &nbsp;
                </div>

                <div class="row">
                    <div class="col-lg-2 col-md-3 col-xs-3">
                        <div class="form-group">
                            <label>PT / SITE</label>
                            <div class="input-group custom-search-form">
                                <input class="form-control heading" id="input-site-id"  readonly="readonly" name="site-id" value="<?php if (isset($kode_pt)){echo trim($kode_pt);}?>" >
                                <span class="input-group-btn heading">
                                    <button id="btn-site" class="btn btn-default heading" type="button" url="<?php echo site_url("payroll/getSiteList"); ?>" <?php if (isset($kode_pt)){echo trim('disabled="disabled"');}?>>
                                        <i class="fa fa-chevron-down"></i>
                                    </button>
                                </span>
                            </div>
                        </div>
                    </div>
                     <div class="col-lg-4 col-md-8 col-xs-8">
                        <div class="form-group">
                            <label>&nbsp</label>
                                <input class="form-control" readonly="readonly" id="input-site-name" style=" cursor:none !important; background-color:white !important;" value="<?php if (isset($nama_pt)){echo trim($nama_pt);}?>" >
                        </div>
                     </div>

                </div>
                <div class="row">
                    <div class="col-lg-2 col-md-3 col-xs-3">
                        <div class="form-group">
                            <label><?php echo $ismandor;?></label>
                                <div class="input-group custom-search-form">
                                <input class="form-control heading" readonly="readonly" id="input-npk-id" style="cursor:pointer !important;display:inline" name="mandor_id" value="<?php if (isset($npk_mandor)){echo $npk_mandor;}?>" <?php if (isset($kode_pt)){echo trim('disabled="disabled"');}?>>
                                <span class="input-group-btn heading">
                                    <button id="btn-npk" class="btn btn-default heading" type="button" url="<?php echo site_url("payroll/getSiteList"); ?>" <?php if (isset($kode_pt)){echo trim('disabled="disabled"');}?> >
                                        <i class="fa fa-chevron-down"></i>
                                    </button>
                                </span>
                            </div>
                        </div>
                    </div>
                     <div class="col-lg-4 col-md-8 col-xs-8">
                        <div class="form-group">
                            <label>&nbsp</label>
                                <input class="form-control" readonly="readonly" id="input-npk-name" style="cursor:none !important; background-color:white !important;" value="<?php if (isset($nama_mandor)){echo $nama_mandor;}?>">
                        </div>
                     </div>
                </div>
                 <div class="row">
                     <div class="col-md-3 col-lg-2 col-xs-3" >
                        <label>Lokasi</label>
                        <div class="input-group custom-search-form col-md-12" >                   
                            <input type="text" class="form-control" style="text-align:left;display:inline" name="optionsRadiosInline" id="lokasi" readonly value="<?php if (isset($lokasi)){echo $lokasi;}?>">
                            <span class="input-group-btn">
                            <button class="btn btn-default" type="button" id="btn-dept" url="<?php echo site_url('setup/list_lokasi'); ?>" >
                                <i class="fa fa-chevron-down"></i>
                            </button>                                            
                            </span>
                        </div>
                    </div>
                    <div class="col-md-8 col-lg-4 col-xs-8">
                         <label>&nbsp;</label>
                         <input type="text" class="form-control text" name="nama_lokasi" readonly="readonly" id="nama_lokasi" style="display:inline;cursor:pointer !important; background-color:white !important;display:inline" value="<?php if (isset($nama_lokasi)){echo $nama_lokasi;}?>">
                    </div>
 
                </div>
                <div class="row">
                    <div class="col-md-11 col-lg-6 col-xs-11">
                        <div class="form-group">                          
                           <label>Keterangan</label>
                                 <input class="form-control heading" id="keterangan" style="background-color:white !important;display:inline" name="keterangan" value="<?php if (isset($ket_mandor)){echo $ket_mandor;}?>" <?php if (isset($kode_pt)){echo trim('disabled="disabled"');}?>></td>
                            </div>
                    </div>
                </div>
                <div class='hideshow'>
                <div class="row">
                    <div class="col-lg-2 col-md-3 col-xs-3">
                        <div class="form-group">
                            <label>Jenis Pekerjaan</label>
                                <div class="input-group custom-search-form">
                                <input class="form-control detail" readonly="readonly" id="input-jenis-pekerjaan" style=" cursor:pointer !important; background-color:white !important;display:inline" name="jenis_pekerjaan" value="<?php if (isset($jenis_pekerjaan)){echo $jenis_pekerjaan;}?>" <?php if (isset($flag) && $flag=='2'){echo trim('disabled="disabled"');}?>>
                                <span class="input-group-btn heading">
                                    <button id="btn-jenis-pekerjaan" class="btn btn-default detail" type="button" url="<?php echo site_url('payroll/list_jenis_aktivitas'); ?>" <?php if (isset($flag) && $flag=='2'){echo trim('disabled="disabled"');}?>>
                                        <i class="fa fa-chevron-down"></i>
                                    </button>
                                </span>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-lg-2 col-md-3 col-xs-3">
                        <div class="form-group">
                            <label>Kode Aktifitas</label>
                                <div class="input-group custom-search-form">
                                <input class="form-control detail" readonly="readonly" id="input-akt-id" style=" cursor:pointer !important; background-color:white !important;display:inline" name="input-akt-id" value="<?php if (isset($kode_activity)){echo $kode_activity;}?>" <?php if (isset($flag) && $flag=='2'){echo trim('disabled="disabled"');}?>>
                                <span class="input-group-btn heading">
                                    <button id="akt-mandor" class="btn btn-default detail" type="button" url="<?php echo site_url("payroll/list_aktivitas"); ?>" <?php if (isset($flag) && $flag=='2'){echo trim('disabled="disabled"');}?>>
                                        <i class="fa fa-chevron-down"></i>
                                    </button>
                                </span>
                            </div>
                        </div>
                    </div>
                     <div class="col-lg-4 col-md-8 col-xs-8">
                        <div class="form-group">
                            <label>&nbsp</label>
                                <input class="form-control" readonly="readonly" id="input-akt-name" style="cursor:none !important; background-color:white !important;" name="input-akt-name" value="<?php if (isset($nama_pekerjaan)){echo $nama_pekerjaan;}?>">
                        </div>
                     </div>                    
                </div>
                <div class="row">
                    <div class="col-lg-2 col-md-3 col-xs-3">
                        <!-- <div class="form-group">
                            <label> Blok</label>
                             <select name="blok_id" id="blok_id" class="form-control detail" style="width:150px; cursor:pointer !important; background-color:white !important;display:inline" <?php if (isset($flag) && $flag=='2'){echo trim('disabled="disabled"');}?>>
                                              <option value=""></option>
                                              <?php 
                                              $selected="";
                                              foreach ($blok as $bl){
                                                //if (isset($kode_blok)){
                                                    if ($kode_blok == $bl->kode_blok){
                                                      $selected = "selected";  
                                                    }else{
                                                        $selected="";
                                                    } 
                                                //}
                                                ?><option value="<?php echo $bl->kode_blok;?>" <?php echo $selected;?> ><?php echo $bl->kode_blok;?></option>
                                              <?php 
                                                
                                              }
                                              ?>
                                           </select>
                                   
                                    
                                   
                        </div> -->
                        <div class="form-group">
                            <input type="hidden" id="bulan_tanam" name="bulan_tanam"   value="<?php if (isset($bulan_tanam)){echo $bulan_tanam;}?>"/>
                            <input type="hidden" id="tahun_tanam" name="tahun_tanam"   value="<?php if (isset($tahun_tanam)){echo $tahun_tanam;}?>"/>
                            <input type="hidden" id="periode_panen" name="periode_panen"   value="<?php if (isset($periode_panen)){echo $periode_panen;}?>"/>
                            <label>Kode Blok</label>
                                <div class="input-group custom-search-form">
                                <input class="form-control detail" readonly="readonly" id="blok_id" style=" cursor:pointer !important; background-color:white !important;display:inline" name="blok_id" value="<?php if (isset($kode_blok)){echo $kode_blok;}?>" <?php if (isset($flag) && $flag=='2'){echo trim('disabled="disabled"');}?>>
                                
                                <span class="input-group-btn heading">
                                    <button id="btn-blok" class="btn btn-default detail" convert='tm' type="button" url="<?php echo site_url("landclear/list_master_blok"); ?>" >
                                        <i class="fa fa-chevron-down"></i>
                                    </button>
                                </span>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-1 col-md-1">
                        <div class="form-group">
                            <label>TM</label>
                                <input class="form-control" readonly="readonly" id="tm" style="cursor:none !important; background-color:white !important;" name="tm" value="<?php if (isset($tm)){echo $tm;}?>">
                        </div>
                     </div>  
                    <div class="col-lg-6 col-md-8">
                        <div class="form-group"><br>
                            <label> Status Aktifitas</label>
                                <label class="radio-inline">
                                    <input type="radio" disabled class="radio heading" name="statusaktifitas" id="statusaktifitas1" value="1" <?php if (isset($status_gaji)){ if ($status_gaji =='1'){echo "checked";}}?> <?php if (isset($kode_pt)){echo trim('disabled="disabled"');}?>> Tidak
                                </label>
                                <label class="radio-inline">
                                    <input type="radio" disabled class="radio heading" name="statusaktifitas" id="statusaktifitas2" value="2" <?php if (isset($status_gaji)){ if ($status_gaji =='2'){echo "checked";}}?> <?php if (isset($kode_pt)){echo trim('disabled="disabled"');}?>> Ya
                                </label>
                        </div>
                    </div>
                </div>
               </div>
               
                <div class="row">&nbsp;</div>
                <div class="col-xs-12" style="margin-left:-14px;">

                         <table id="fixed-table" class="table table-bordered table-hover"  style="margin-bottom:-5px;">
                            <thead>
                                <tr>
                                    <th>
                                        <input type="checkbox" id="check-all" class='detail' <?php if (isset($flag) && $flag=='2'){echo trim('disabled="disabled"');}?>/>
                                    </th>
                                    <th></th>
                                    <th>NPK</th>
                                    <th >Nama Karyawan</th>                                    
                                </tr>
                            </thead>
                            <tbody id="tbl-input-row">                                   
                                    <?php
                                        $i=0;

                                        if (isset($mandorDt) and ($mandorDt  > 0)){
                                    
                                            foreach ($mandorDt as $md ) {
                                            ?>
                                            
                                            <tr id="<?php echo $i;?>">
                                                <td align="center" valign="center" >
                                                    <input type="checkbox" name="checkbox" class="detail"  id="chk-box<?php echo $i;?>" <?php if ($md->flagdetail =='2'){echo trim('disabled="disabled"');}?>/>
                                                </td>
                                                 <td> 
                                                    <button id="btn-sync-a<?php echo $i;?>" type="button" class="btn btn-sync btn-sm detail" value="<?php echo $i;?>" <?php if ($md->flagdetail =='2'){echo trim('disabled="disabled" style="background-color:#009900"');}?>>

                                                        <p id="sync-a<?php echo $i;?>" class="fa  fa-rotate-right detail" style="margin:0 0 0px;display:none;" <?php if ($md->flagdetail =='2'){echo trim('disabled="disabled"');}?>></p>
                                                        <p id="de-sync-a<?php echo $i;?>" class="fa  fa-refresh detail" style="margin:0 0 0px;" disabled="disabled" ></p>
                                                    </button>
                                                </td>
                                                <td>
                                                    <div class="input-group custom-search-form">
                                                        <input class="form-control <?php echo $md->npk_kar;?> detail"   id="input-npk-idkar<?php echo $i;?>" style="width:150px; cursor:pointer !important; background-color:white !important;" name="kode_npk[]" value="<?php echo $md->npk_kar;?>" <?php if ($md->flagdetail =='2'){echo trim('disabled="disabled"');}?>>
                                                        <input type='hidden' class="form-control detail" id="hid-npk-idkar<?php echo $i;?>" readonly="readonly" style="width:250px;   background-color:white !important;" name="hid_kode_npk[]" value="<?php echo $md->npk_kar;?>" <?php if ($md->flagdetail =='2'){echo trim('disabled="disabled"');}?>>
                                                        <span class="input-group-btn heading">
                                                            <button id="btn-npk-idkar<?php echo $i;?>" class="btn btn-default detail" type="button" <?php if ($md->flagdetail =='2'){echo trim('disabled="disabled"');}?>>
                                                                <i class="fa fa-chevron-down"></i>
                                                            </button>
                                                        </span>
                                                    </div>
                                                   
                                                   
                                                </td>
                                                <td >
                                                    <input id="input-npk-namakar<?php echo $i;?>" style="width:650px;" class="form-control" readonly="readonly" name="nama_karyawan[]" value="<?php echo $md->nama_kar;?>">
                                                </td>                                   
                                            </tr>
                                            <?php
                                            $i++;
                                            }
                                    
                                        }else{
                                            ?>
                                            <tr id="0">
                                                <td align="center" valign="center" >
                                                    <input type="checkbox" id="chk-box0" class="detail"/>
                                                </td>
                                                 <td> 
                                                    <button id="btn-sync-a0" type="button" class="btn btn-sync btn-sm detail" value="0">
                                                        <p id="sync-a0" class="fa  fa-rotate-right" style="margin:0 0 0px;"></p>
                                                        <p id="de-sync-a0" class="fa  fa-refresh" style="margin:0 0 0px;display:none;" ></p>
                                                    </button>
                                                </td>
                                                <td >
                                                    <div class="input-group custom-search-form">
                                                        <input class="form-control detail" id="input-npk-idkar0" style="width:150px; cursor:pointer !important; background-color:white !important;" name="kode_npk[]">
                                                        <input type='hidden' class="form-control" id="hid-npk-idkar0" readonly="readonly"  style="width:250px;   background-color:white !important;" name="hid_kode_npk[]">

                                                        <span class="input-group-btn heading">
                                                            <button id="btn-npk-idkar0" class="btn btn-default detail" type="button" >
                                                                <i class="fa fa-chevron-down"></i>
                                                            </button>
                                                        </span>
                                                    </div>
                                                </td>
                                                <td >
                                                    <input id="input-npk-namakar0" style="width:650px;"class="form-control" readonly="readonly" name="nama_karyawan[]">
                                                </td>
                                           
                                            </tr>    
                                            <?php
                                        }  
                                    ?>                                              
                                </tbody>
                         </table>

                </div>
                <div class="col-md-12">
                    <?php if (isset($mandorDt)){ 
                        ?>
                        <p id="jml">Jumlah Baris :<?php echo $i;?></p>
                        <?php
                    }else{
                        ?>
                        <p id="jml">Jumlah Baris :1</p>
                        <?php    
                    }?>
                    
                </div>

                 <div class="row">
                <div class="col-lg-6 col-md-5">
                    <button title="Tambah baris" id="btn-add-row" type="button" class="btn btn-primary btn-sm detail" data-toggle="tooltip" data-placement="top" title="Tambah Baris" <?php if (isset($flag) && $flag=='2'){echo trim('disabled="disabled"');}?>>
                        <p class="fa fa-plus" style="margin:0 0 0px;"></p>
                    </button>
                 
                    <a id='cetak-action' href="#" style="color:white;" title="Cetak kemandoran"> 
                        <button type="button"  class="btn btn-primary btn-sm" >
                            <p class="fa fa-file-text" style="margin:0 0 0px;"></p>
                        </button>
                    </a>
                    <a href="<?php echo site_url('payroll/formKemandoran')."/".$status_gaji;?>" title="Tambah Baru" id="btn-new"  class="btn btn-primary btn-sm " >
                    <p class="fa fa-pencil" style="margin:0 0 0px;"></p>
                    </a>
                    <!--<button type="button" class="btn btn-primary btn-sm" ><p class="fa fa-print" style="margin:0 0 0px;"></p></button>-->
                    <button id="btn-delete" title="Hapus" redirect="<?php echo site_url('payroll/formKemandoran')."/".$status_gaji;?>" name="input-site-id##input-npk-id" type="button" class="btn btn-danger btn-sm detail" <?php if (isset($flag) && $flag=='2'){echo trim('disabled="disabled"');}?>>
                        <p class="fa fa-trash-o" style="margin:0 0 0px;"></p>
                    </button>
                    <!--<button id="reset" type="reset" class="btn btn-danger" style="width:100px; margin-left:50%;">&nbsp;Reset </button>-->
                    <button title="Simpan" id="btnSimpan" type="button" class="btn btn-primary btn-sm detail" <?php if (isset($flag) && $flag=='2'){echo trim('disabled="disabled"');}?>>
                        <p class="fa fa-save" style="margin:0 0 0px;"></p>
                    </button>
                </div>
                <div class="col-lg-6 col-md-7">
                    <button id="btn-remove-row" type="button" class="btn btn-danger btn-sm detail" style="background-color:#dd4b39;"  name="input-npk-idkar" <?php if (isset($flag) && $flag=='2'){echo trim('disabled="disabled"');}?>>Hapus Detail </button>
                    <!-- <button id="btn-remove-row-all" type="button" class="btn btn-danger btn-sm detail" style="background-color:#cb2027;" name="input-npk-id#null#null" <?php if (isset($flag) && $flag=='2'){echo trim('disabled="disabled"');}?>>Hapus Detail Keseluruhan </button> -->
                    <button id="btnBatal" name="urlBatal#input-npk-id" type="button" class="btn btn-warning btn-sm" style="background-color:#C26304;">Batal Simpan</button>
                </div>
                </div>

               
            </form>         
    </div>
</div>

<!-- Modal -->
<div class="modal fade" id="mandor-modal" tabindex="-1" role="dialog" aria-labelledby="mandor-modal-label" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
                <br>
                <div class="input-group custom-search-form">                   
                    <input type="text" class="form-control" placeholder="Search..." name="filterModal" id="searchModal1" title="tbl-sel-id-mandor">
                    <span class="input-group-btn">
                    <button class="btn btn-default" type="submit" id='search_modal' title='tbl-sel-id-mandor#searchModal1'>
                        <i class="fa fa-search"></i>
                    </button>                            
                    </span>
                </div>
            </div>
            <div id="modal-container">
                <div class="modal-body" style="max-height:420px; overflow-y:auto; cursor:pointer;">
                    <input type="text" id="temp-id-kar" style="display:none;" value="" />
                    
                    <table  class="table table-hover" id="tbl-sel-id-mandor">
                  
                    </table>
                </div>
            </div>
        </div>
        <!-- /.modal-content -->
    </div>
    <!-- /.modal-dialog -->
</div>
<!-- /.modal -->

<!-- Modal -->
<div class="modal fade" id="anggota-modal" tabindex="-1" role="dialog" aria-labelledby="anggota-modal-label" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
                <br>
                <div class="input-group custom-search-form">                   
                    <input type="text" class="form-control" placeholder="Search..." name="filterModal" id="searchModal2" title="tbl-sel-id-anggota">
                    <span class="input-group-btn">
                    <button class="btn btn-default" type="submit" id='search_modal' title="tbl-sel-id-anggota#searchModal2">
                        <i class="fa fa-search"></i>
                    </button>                            
                    </span>
                </div>
            </div>
            <div id="modal-container">
                <div class="modal-body" style="max-height:420px; overflow-y:auto; cursor:pointer;">
                    <input type="text" id="temp-id-kar" style="display:none;" value="" />

                    <table  class="table table-hover" id="tbl-sel-id-anggota">
                    
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        <!-- /.modal-content -->
    </div>
    <!-- /.modal-dialog -->
</div>

<div class="modal fade" id="akt-modal" tabindex="-1" role="dialog" aria-labelledby="akt-modal-label" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
                <br>
                <div class="input-group custom-search-form">                   
                    <input type="text" class="form-control" placeholder="Search..." name="filterModal" id="searchModal3" title="tbl-akt-id">
                    <span class="input-group-btn">
                    <button class="btn btn-default" type="submit" id='search_modal' title="tbl-akt-id#searchModal3">
                        <i class="fa fa-search"></i>
                    </button>                            
                    </span>
                </div>
            </div>
            <div id="modal-container">
                <input type="text" id="urlAktivitas" style="display:none;" value="<?php echo site_url("payroll/urlAktivitas"); ?>" />
                <input type="text" id="temp-id-akt" style="display:none;" value="" />
                <input type="text" id="temp-name-akt" style="display:none;" value="" />
                <input type="text" id="temp-hk-akt" style="display:none;" value="" />
                <div class="modal-body" style="max-height:420px; overflow-y:auto; cursor:pointer;">

                    <table  class="table table-hover" id="tbl-akt-id">
                        <tbody id="row-akt-id">
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        <!-- /.modal-content -->
    </div>
    <!-- /.modal-dialog -->
</div>

<div class="modal fade" id="global-modal" tabindex="-1" role="dialog" aria-labelledby="global-modal-label" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
                <br>
                <div class="input-group custom-search-form" >                   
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
