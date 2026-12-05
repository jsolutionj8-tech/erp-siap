<?php

if ($status_gaji == '1'){
    $judul = "<a href='".site_url('payroll/bonus_thr')."'> Bonus / THR Karyawan Bulanan </a>";
    $judul2= "Bonus / THR Karyawan Bulanan";
    $show = 'none';
    $ismandor = 'Atasan';
}else{
    $judul = "<a href='".site_url('payroll/bonus_thr_harian')."'> Bonus / THR Karyawan Harian </a>";
    $judul2= "Bonus / THR Karyawan Harian";
    $show='block';
    $ismandor = 'Mandor';
}

$now = date('d/m/Y'); 
$i=1;
$headDisabled="";
if (isset($countDetail) > 0){
    $headDisabled="disabled";
}
$buttonDisabled="";
if (isset($flag) && $flag == '2'){
    $buttonDisabled="disabled";
}

?> 
<style>
    input[type="file"] {
        display: none;
    }

    .custom-file-upload {
        border: 1px solid #ccc;
        display: inline-block;
        padding: 6px 12px;
        cursor: pointer;
    }
</style> 
<script type="text/javascript" src="<?php echo base_url();?>js/bonus.js"></script>
<h1 class="page-header"><?php echo $judul;?></h1>
<script type="text/javascript" src="<?php echo base_url();?>js/crud.js"></script>

<h5><a href="<?php echo site_url('payroll');?>">Payroll</a> / ><?php echo $judul;?>/ Transaksi <?php echo $judul2;?> </h5>

<div class="panel panel-default">
    <div class="panel-heading">
        <div class="row">
            <div class="col-md-12">
                <div class="form-inline">
                    <center>
                        <label style="font-size:24px;">Transaksi <?php echo $judul2;?></label>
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
            <form role="form" class="form-submit" method="POST" id="formBiodatas" action="<?php echo site_url('payroll/postBonus'); ?>" name="<?php echo site_url('payroll/kemandoran'); ?>" sync="-1">
                <input type="text" id="selectedRow" name="selectedRow" value="0" style="display:none;"/>
                <input type="hidden" value="<?php echo $aksi;?>" name="action">
                <input type="hidden" value="<?php echo $status_gaji;?>" name="statusaktifitas" id="statusaktifitas">
                <input id="input-month-id" style="display:none;" value="<?php echo date("m"); ?>">
                <input id="input-year-id" style="display:none;" value="<?php echo  date("Y"); ?>">
                <input type="hidden" id="urlGen" value="<?php echo site_url("payroll/get_last_bonus"); ?>">
                <input type="hidden" id="urlLoad" value="<?php echo site_url("payroll/list_thr_bonus"); ?>">
                <input id="input-user-id" style="display:none;" value="<?php echo $this->session->userdata['logged_in']['iduser']; ?>">
                <input type="hidden" value="<?php echo site_url("payroll/cetakBonus"); ?>" id="urlCetak" name="urlCetak">
                <input type="hidden" id="urlBatal" value="<?php echo site_url("payroll/update_flag_bonus"); ?>">
                <input type="hidden" value="<?php echo site_url('payroll/deleteBonusBaris')?>" id="urlDelete">
                <input type="hidden" id="urlMandor" value="<?php echo site_url("payroll/get_biodata_short"); ?>">  
                <input type="hidden" id="urlAnggota" value="<?php echo site_url("payroll/free_anggota"); ?>"> 
                <input type="hidden" id="urlDeleteHeading" value="<?php echo site_url("payroll/delete_bonus"); ?>"> 
                <input type="hidden" id="urlImport" value="<?php echo site_url("payroll/import_list_thr_bns"); ?>" />  
                <input type="hidden" value="<?php if (isset($flag)){echo trim($flag);}else{echo "1";}?>" name="flag" id="flag">
                <div class="row">
                    <div class="col-md-2 col-lg-2 col-xs-2" >
                        <label><b>Domisili</b>  </label>
                        <label class="radio-inline">
                            <input type="radio" class="radio heading" name="lokasi" id="lokasi1" value="1" <?php if(isset($lokasi)&&($lokasi=='1')){echo "checked ";}?> <?php if (isset($kode_pt)){echo trim('disabled="disabled"');}?>> HO
                        </label>
                        <label class="radio-inline">
                            <input type="radio" class="radio heading" name="lokasi" id="lokasi2" value="2" <?php if(isset($lokasi)&&($lokasi=='2')){echo "checked ";}else if(!isset($lokasi)    ){echo "checked";}?> <?php if (isset($kode_pt)){echo trim('disabled="disabled"');}?>>Site
                        </label>
                    </div>
                    <div class="col-md-2 col-lg-2 col-xs-2">
                        <label> Status </label>
                            <label class="radio-inline">
                                <input type="radio"  class="radio heading" name="status" id="status1" value="1" <?php if (isset($status)){ if ($status =='1'){echo "checked";}}else{echo "checked";}?> <?php if (isset($kode_pt)){echo trim('disabled="disabled"');}?>> Bonus
                            </label>
                            <label class="radio-inline">
                                <input type="radio"  class="radio heading" name="status" id="status2" value="2" <?php if (isset($status)){ if ($status =='2'){echo "checked";}}?> <?php if (isset($kode_pt)){echo trim('disabled="disabled"');}?>> THR
                        </label>
                    </div>  
                </div>

                <div class="row">
                    <br>
                </div>

                <div class="row">
                    <div class="col-lg-3 col-md-3">
                        <div class="form-group">
                            <label>PT / SITE</label>
                            <div class="input-group custom-search-form">
                                <input class="form-control heading" id="input-site-id"  name="site-id" value="<?php if (isset($kode_pt)){echo trim($kode_pt);}?>"<?php echo $headDisabled;?> >
                                <span class="input-group-btn heading">
                                    <button id="btn-site" class="btn btn-default heading" type="button" url="<?php echo site_url("payroll/getSiteList"); ?>" <?php echo $headDisabled;?>>
                                        <i class="fa fa-chevron-down"></i>
                                    </button>
                                </span>
                            </div>
                        </div>
                    </div>
                     <div class="col-lg-4 col-md-8">
                        <div class="form-group">
                            <label>&nbsp</label>
                                <input class="form-control" readonly="readonly" id="input-site-name" style=" cursor:none !important; background-color:white !important;" value="<?php if (isset($nama_pt)){echo trim($nama_pt);}?>" >
                        </div>
                     </div>

                </div>
                <div class="row">  
                     <div class="col-lg-1 col-md-2" >
                        <div class="form-group">
                            <label>Tgl Dok.</label>
                                <input class="form-control date heading" readonly id="input-tanggal" style="background-color:white !important;" name="tanggal" value="<?php if (isset($tanggal)){echo trim($tanggal);}else{echo $now;}?>" <?php echo $headDisabled;?>>
                        </div>
                    </div>
                    <div class="col-lg-2 col-md-2" >
                        <div class="form-group">
                            <label>Tgl THR/Bonus</label>
                                <input class="form-control date heading"  id="input-tanggal-thr-bns" style="background-color:white !important;" name="tanggal_thr_bonus" value="<?php if (isset($tanggal_thr_bns)){echo trim($tanggal_thr_bns);}else{echo '';}?>" <?php echo $headDisabled;?>>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="form-group">
                            <label>No. Bonus</label>
                                <br><input class="form-control heading" readonly  id="input-trans-id" style="background-color:white !important;" name="trans_id" value="<?php if (isset($no_bonus)){echo trim($no_bonus);}?>"  <?php echo $headDisabled;?> ></td>
                        </div>
                    </div>
                     <div class="col-md-1">
                        <div class="form-group">
                            <label>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</label><br>
                            <button id="btn-proses-id" type="button" class="btn btn-danger btn-sm detail" <?php if(isset($no_bonus)){ echo 'disabled="disabled"'; } ?>>Proses No</button>
                        </div>
                     </div>
                     <?php 
                        $display="";
                        $readonly="readonly=readonly";
                        if (isset($status_gaji)){ 
                            if ($status_gaji =='2'){
                                $display="display:none";
                                $readonly="";
                            }
                        }
                     ?>
                </div>
                <!--<div class="row">
                    <div class="col-lg-2 col-md-3">
                        <div class="form-group">
                            <label><?php echo $ismandor;?></label>
                                <div class="input-group custom-search-form">
                                <input class="form-control heading" readonly="readonly" id="input-npk-id" style="cursor:pointer !important; background-color:white !important;display:inline" name="mandor_id" value="<?php if (isset($npk_mandor)){echo $npk_mandor;}?>" <?php if (isset($kode_pt)){echo trim('disabled="disabled"');}?>>
                                <span class="input-group-btn heading">
                                    <button id="btn-npk" class="btn btn-default heading" type="button" url="<?php echo site_url("payroll/getSiteList"); ?>" >
                                        <i class="fa fa-chevron-down"></i>
                                    </button>
                                </span>
                            </div>
                        </div>
                    </div>
                     <div class="col-lg-5 col-md-8">
                        <div class="form-group">
                            <label>&nbsp</label>
                                <input class="form-control" readonly="readonly" id="input-npk-name" style="cursor:none !important; background-color:white !important;" value="<?php if (isset($nama_mandor)){echo $nama_mandor;}?>">
                        </div>
                     </div>
                </div>-->

                <div class="row">
                    <div class="col-md-11 col-lg-7">
                        <div class="form-group">                          
                           <label>Keterangan</label>
                                 <input class="form-control detail" id="keterangan" style="background-color:white !important;display:inline;" name="keterangan" value="<?php if (isset($keterangan)){echo $keterangan;}?>" <?php if (isset($flag) && $flag=='2'){echo trim('disabled="disabled"');}?>></td>
                            </div>
                    </div>
                </div>
                <div class='row'>             
                    <div class="col-lg-3 col-md-4">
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
                    <div class="col-lg-2 col-md-3" style="<?php echo $display;?>">
                        <div class="form-group"><br>
                            <label> Pengali Gaji</label>
                            <input class="form-control detail" id="pengali" style="background-color:white !important;display:inline;width:50px;text-align:right"  <?php echo $buttonDisabled;?> value='1'> <b>X</b>&nbsp;&nbsp; 
                            <button id="set_pengali" type="button" class="btn btn-danger btn-sm detail" <?php echo $buttonDisabled;?>>SET</button>
                            </td>
                        </div>
                    </div>
                    <?php 
                        $disp="";
                        if (isset($status_gaji)){ 
                            if ($status_gaji =='1'){
                                $disp="display:none";
                            }
                        }
                    ?>
                    <div class="col-lg-2 col-md-3" style="<?php echo $disp;?>">
                        <div class="form-group"><br>
                            <div class="btn-group">
                                <button id="download" <?php echo $buttonDisabled; ?> url="<?php echo site_url('payroll/download_data_kary_harian/');?>" type="button" class="btn btn-warning detail" style="margin-bottom:5px"><i class="fa fa-cloud-download"></i> Download Format Import Excel</button>
                            </div>
                        </div>    
                    </div>
                    <div class="col-lg-3 col-md-4" style="<?php echo $disp;?>">
                        <div class="form-group"><br>
                            <div class="btn-group" <?php echo $buttonDisabled; ?>>
                                <label class="custom-file-upload">
                                    <input type="file" name="file">
                                    <i class="fa fa-cloud-upload"></i> Klik disini untuk pilih file
                                </label>
                            </div>
                            <div class="btn-group">
                                <button id="import" type="button" <?php echo $buttonDisabled; ?> class="btn btn-success detail" style="margin-bottom:5px"><i class="fa fa-cloud-upload"></i> Import</button>
                            </div>
                        </div>    
                    </div>
                </div>
                <div class="col-lg-2" style="<?php echo $display;?>;margin-left:-15px">
                    <div class="form-group"><br>
                        <button id="btn-get-detail" type="button" class="btn btn-success btn-sm detail" <?php echo $buttonDisabled; ?>>Proses Detail THR/Bonus</button>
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
                                    <th>NPK Atasan</th>
                                    <th>Nama Atasan</th>
                                    <th>NPK</th>
                                    <th>Nama Karyawan</th>
                                    <th>Tgl Masuk</th> 
                                    <th style="<?php echo $display;?>"> Gaji Pokok</th>
                                    <th style="<?php echo $display;?>"> Tunj. Makan</th>
                                    <th style="<?php echo $display;?>"> Tunj. Jabatan</th>
                                    <th style="<?php echo $display;?>"> Pengali</th> 
                                    <th >Bonus / THR</th>
                                    <th style="<?php echo $display;?>"> Pend. Lainnya</th>
                                    <th style="<?php echo $display;?>"> TOTAL</th>                                    
                                </tr>
                            </thead>
                            <tbody id="tbl-input-row">                                   
                                    <?php
                                        $i=0;
                                        if (isset($detail)){ 
                                    
                                            foreach ($detail as $row ) {
                                            ?>
                                            
                                            <tr id="<?php echo $i;?>">
                                                <td align="center" valign="center" >
                                                    <input type="checkbox" name="checkbox" class="detail"  id="chk-box<?php echo $i;?>" <?php if ($row->flagdetail =='2'){echo trim('disabled="disabled"');}?>/>
                                                </td>
                                                 <td> 
                                                    <button id="btn-sync-a<?php echo $i;?>" type="button" class="btn btn-sync btn-sm detail" value="<?php echo $i;?>" <?php if ($row->flagdetail =='2'){echo trim('disabled="disabled" style="background-color:#009900"');}?>>
                                                        <p id="sync-a<?php echo $i;?>" class="fa  fa-rotate-right detail" style="margin:0 0 0px;display:none;" <?php if ($row->flagdetail =='2'){echo trim('disabled="disabled"');}?>></p>
                                                        <p id="de-sync-a<?php echo $i;?>" class="fa  fa-refresh detail" style="margin:0 0 0px;" disabled="disabled" ></p>
                                                    </button>
                                                </td>
                                                <td>
                                                    <input readonly="readonly" class="form-control detail" id="input-npk-idatsn<?php echo $i;?>" style="width:120px; cursor:pointer !important; " name="kode_npk_atsn[]" value="<?php echo $row->npk_mandor;?>">
                                                </td>
                                                <td >
                                                    <input id="input-nama-atsn<?php echo $i;?>" style="width:300px;"class="form-control" readonly="readonly" name="nama_atasan[]" value="<?php echo $row->nama_atasan;?>">
                                                </td>
                                                <td>
                                                    <input readonly="readonly" class="form-control detail" id="input-npk-idkar<?php echo $i;?>" style="width:120px; cursor:pointer !important; " name="kode_npk[]" value="<?php echo $row->no_npk;?>">
                                                    <input type='hidden' class="form-control" id="hid-npk-idkar<?php echo $i;?>" readonly="readonly"  style="width:250px;   background-color:white !important;" name="hid_kode_npk[]" value="<?php echo $row->no_npk;?>">
                                                </td>
                                                <td >
                                                    <input id="input-npk-namakar<?php echo $i;?>" style="width:300px;"class="form-control" readonly="readonly" name="nama_karyawan[]" value="<?php echo $row->nama;?>">
                                                </td>
                                                <td >
                                                    <input id="input-tgl-masuk<?php echo $i;?>" style="width:120px;text-align: center;"class="form-control date" readonly="readonly" name="tgl_masuk[]" value="<?php echo $row->tgl_masuk;?>">
                                                </td>
                                                <td style="<?php echo $display;?>">
                                                    <input id="input-gapok<?php echo $i;?>" style="width:120px;text-align: right;"class="form-control currency" readonly="readonly" name="gapok[]" value="<?php echo $row->gaji_pokok;?>">
                                                </td>
                                                <td style="<?php echo $display;?>">
                                                    <input id="input-t-makan<?php echo $i;?>" style="width:120px;text-align: right;"class="form-control currency" readonly="readonly" name="t_makan[]" value="<?php echo $row->t_makan;?>">
                                                </td>
                                                <td style="<?php echo $display;?>">
                                                    <input id="input-t-jabatan<?php echo $i;?>" style="width:120px;text-align: right;"class="form-control currency" readonly="readonly" name="t_jabatan[]" value="<?php echo $row->t_jabatan;?>">
                                                </td>
                                                <td style="<?php echo $display;?>">
                                                    <input id="input-pengali<?php echo $i;?>" style="width:80px;text-align: right;"class="form-control detail"  name="pengali[]" value="<?php echo $row->pengali;?>" <?php if ($row->flagdetail =='2'){echo trim('disabled="disabled" style="background-color:#009900"');}?>>
                                                </td>  
                                                <td >
                                                    <input id="input-nilai<?php echo $i;?>" readonly="readonly" style="width:120px;text-align: right;"class="form-control currency"  name="nilai[]" <?php echo $readonly;?> value="<?php echo $row->nilai;?>">
                                                </td>
                                                <td style="<?php echo $display;?>">
                                                    <input id="input-pend-lain<?php echo $i;?>" style="width:120px;text-align: right;"class="form-control currency" readonly="readonly" name="p_lain_lain[]" value="<?php echo $row->p_lain_lain;?>">
                                                </td>
                                                <td style="<?php echo $display;?>">
                                                    <input id="input-ttl-nilai<?php echo $i;?>" style="width:120px;text-align: right;"class="form-control currency" readonly="readonly" name="gtotal[]" value="<?php echo $row->gtotal;?>">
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
                                                <td>
                                                    <input readonly="readonly" class="form-control detail" id="input-npk-idatsn<?php echo $i;?>" style="width:120px; cursor:pointer !important; " name="kode_npk_atsn[]" value="<?php echo $row->no_npk_atsn;?>">
                                                </td>
                                                <td >
                                                    <input id="input-nama-atsn<?php echo $i;?>" style="width:300px;"class="form-control" readonly="readonly" name="nama_atasan[]" value="<?php echo $row->nama_atasan;?>">
                                                </td>
                                                <td>
                                                    <input readonly="readonly" class="form-control detail" id="input-npk-idkar0" style="width:120px; cursor:pointer !important; " name="kode_npk[]">
                                                    <input type='hidden' class="form-control" id="hid-npk-idkar0" readonly="readonly"  style="width:250px;   background-color:white !important;" name="hid_kode_npk[]">
                                                </td>
                                                <td>
                                                    <input id="input-npk-namakar0" style="width:300px;"class="form-control" readonly="readonly" name="nama_karyawan[]">
                                                </td>
                                                <td>
                                                    <input id="input-tgl-masuk0" style="width:120px;text-align: center;"class="form-control date" readonly="readonly" name="tgl_masuk[]">
                                                </td>
                                                <td style="<?php echo $display;?>">
                                                    <input id="input-gapok0" style="width:120px;text-align: right;"class="form-control currency" readonly="readonly" name="gapok[]">
                                                </td>
                                                <td style="<?php echo $display;?>">
                                                    <input id="input-t-makan0" style="width:120px;text-align: right;"class="form-control currency" readonly="readonly" name="t_makan[]">
                                                </td>
                                                <td style="<?php echo $display;?>">
                                                    <input id="input-t-jabatan0" style="width:120px;text-align: right;"class="form-control currency" readonly="readonly" name="t_jabatan[]">
                                                </td>
                                                <td style="<?php echo $display;?>">
                                                    <input id="input-pengali0" style="width:80px;text-align: right;"class="form-control"  name="pengali[]" value="1" >
                                                </td>
                                                <td >
                                                    <input id="input-nilai0" style="width:120px;text-align: right;"class="form-control currency"  name="nilai[]" readonly="readonly">
                                                </td>
                                                <td style="<?php echo $display;?>">
                                                    <input id="input-pend-lain0" style="width:120px;text-align: right;"class="form-control currency"  name="p_lain_lain[]" readonly="readonly">
                                                </td>
                                                <td style="<?php echo $display;?>">
                                                    <input id="input-ttl-nilai0" style="width:120px;text-align: right;"class="form-control currency"  name="gtotal[]" readonly="readonly">
                                                </td>
                                            </tr>    
                                            <?php
                                        }  
                                    ?>                                              
                                </tbody>
                         </table>
                </div>
                <div class="col-md-12">
                    <p id="jml">Jumlah Baris : <?php if (isset($countDetail) && $countDetail > 0) { echo $countDetail; } else { echo '1'; } ?></p>
                </div>
                <div class="row"></div>
                <div class="col-sm-2 col-md-4 col-lg-2 col-xs-2">
                    <div class="form-group">
                        <label class='lbl-td1'>Disetujui,</label>
                        <div class="input-group custom-search-form">
                            <input <?php echo $buttonDisabled; ?> class="form-control detail" id="input-npk1" name="no_npk1" placeholder="NPK" value="<?php if(isset($no_npk1)){ echo $no_npk1; } ?>">
                            <span class="input-group-btn">
                                <button <?php echo $buttonDisabled; ?> id="btn-npk1" class="btn btn-default detail btn-npk" type="button" attr-target="list_npk1">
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
                        <label class='lbl-td2'>Disetujui,</label>
                        <div class="input-group custom-search-form">
                            <input <?php echo $buttonDisabled; ?> class="form-control detail" id="input-npk2" name="no_npk2" placeholder="NPK" value="<?php if(isset($no_npk2)){ echo $no_npk2; }?>">
                            <span class="input-group-btn">
                                <button <?php echo $buttonDisabled; ?> id="btn-npk2" class="btn btn-default btn-npk detail" type="button" attr-target="list_npk2">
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
                <div class="col-sm-2 col-md-4 col-lg-2 col-xs-2">
                    <div class="form-group">
                        <label class='lbl-td3'>Disetujui,</label>
                        <div class="input-group custom-search-form">
                            <input <?php echo $buttonDisabled; ?> class="form-control detail" id="input-npk3" name="no_npk3" placeholder="NPK" value="<?php if(isset($no_npk3)){ echo $no_npk3; }?>">
                            <span class="input-group-btn">
                                <button <?php echo $buttonDisabled; ?> id="btn-npk3" class="btn btn-default btn-npk detail" type="button" attr-target="list_npk3">
                                    <i class="fa fa-chevron-down"></i>
                                </button>
                            </span>
                        </div>
                        <div class="form-group">
                            <label>&nbsp;</label>
                            <input class="form-control" id="nama_npk3" name="nama_npk3" value="<?php if(isset($nama_npk3)){ echo $nama_npk3; }?>" placeholder="Nama" readonly="readonly">
                        </div>
                    </div>
                </div>
                <div class="col-sm-2 col-md-4 col-lg-2 col-xs-2">
                    <div class="form-group">
                        <label class='lbl-td4'>Disetujui,</label>
                        <div class="input-group custom-search-form">
                            <input <?php echo $buttonDisabled; ?> class="form-control detail" id="input-npk4" name="no_npk4" placeholder="NPK" value="<?php if(isset($no_npk4)){ echo $no_npk4; }?>">
                            <span class="input-group-btn">
                                <button <?php echo $buttonDisabled; ?> id="btn-npk4" class="btn btn-default btn-npk detail" type="button" attr-target="list_npk4">
                                    <i class="fa fa-chevron-down"></i>
                                </button>
                            </span>
                        </div>
                        <div class="form-group">
                            <label>&nbsp;</label>
                            <input class="form-control" id="nama_npk4" name="nama_npk4" value="<?php if(isset($nama_npk4)){ echo $nama_npk4; }?>" placeholder="Nama" readonly="readonly">
                        </div>
                    </div>
                </div>
                <div class="col-sm-2 col-md-4 col-lg-2 col-xs-2">
                    <div class="form-group">
                        <label class='lbl-td5'>Disetujui,</label>
                        <div class="input-group custom-search-form">
                            <input <?php echo $buttonDisabled; ?> class="form-control detail" id="input-npk5" name="no_npk5" placeholder="NPK" value="<?php if(isset($no_npk5)){ echo $no_npk5; }?>">
                            <span class="input-group-btn">
                                <button <?php echo $buttonDisabled; ?> id="btn-npk5" class="btn btn-default btn-npk detail" type="button" attr-target="list_npk5">
                                    <i class="fa fa-chevron-down"></i>
                                </button>
                            </span>
                        </div>
                        <div class="form-group">
                            <label>&nbsp;</label>
                            <input class="form-control" id="nama_npk5" name="nama_npk5" value="<?php if(isset($nama_npk5)){ echo $nama_npk5; }?>" placeholder="Nama" readonly="readonly">
                        </div>
                    </div>
                </div>
                <div class='col-lg-12'>&nbsp;</div>
                <div class="col-lg-6 col-md-5" style="margin-left:-20px">
                    <!--<button title="Tambah baris" id="btn-add-row" type="button" class="btn btn-primary btn-sm detail" data-toggle="tooltip" data-placement="top" title="Tambah Baris" <?php if (isset($flag) && $flag=='2'){echo trim('disabled="disabled"');}?>>
                        <p class="fa fa-plus" style="margin:0 0 0px;"></p>
                    </button>
                    -->
                    <a id='cetak-action' href="#" style="color:white;" title="Cetak kemandoran"> 
                        <button type="button"  class="btn btn-primary btn-sm" >
                            <p class="fa fa-file-text" style="margin:0 0 0px;"></p>
                        </button>
                    </a>
                    <a href="<?php echo site_url('payroll/form_bonus_thr')."/".$status_gaji;?>" title="Tambah Baru" id="btn-new"  class="btn btn-primary btn-sm " >
                    <p class="fa fa-pencil" style="margin:0 0 0px;"></p>
                    </a>
                    <!--<button type="button" class="btn btn-primary btn-sm" ><p class="fa fa-print" style="margin:0 0 0px;"></p></button>-->
                    <button id="btn-delete" title="Hapus" redirect="<?php echo site_url('payroll/form_bonus_thr')."/".$status_gaji;?>" name="input-trans-id" type="button" class="btn btn-danger btn-sm detail" <?php if (isset($flag) && $flag=='2'){echo trim('disabled="disabled"');}?>>
                        <p class="fa fa-trash-o" style="margin:0 0 0px;"></p>
                    </button>
                    <!--<button id="reset" type="reset" class="btn btn-danger" style="width:100px; margin-left:50%;">&nbsp;Reset </button>-->
                    <button title="Simpan" id="btnSimpan" type="button" class="btn btn-primary btn-sm detail" <?php if (isset($flag) && $flag=='2'){echo trim('disabled="disabled"');}?>>
                        <p class="fa fa-save" style="margin:0 0 0px;"></p>
                    </button>
                </div>
                <div class="col-lg-6 col-md-7">
                    <button id="btn-remove-row" type="button" class="btn btn-danger btn-sm detail" style="background-color:#dd4b39;"  head="input-trans-id" <?php if (isset($flag) && $flag=='2'){echo trim('disabled="disabled"');}?>>Hapus Detail </button>
                    <!-- <button id="btn-remove-row-all" type="button" class="btn btn-danger btn-sm detail" style="background-color:#cb2027;" name="input-npk-id#null#null" <?php if (isset($flag) && $flag=='2'){echo trim('disabled="disabled"');}?>>Hapus Detail Keseluruhan </button> -->
                    <button id="btnBatal" name="urlBatal#input-trans-id" type="button" class="btn btn-warning btn-sm" style="background-color:#C26304;">Batal Simpan</button>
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
                    <input type="text" class="form-control" placeholder="Search..." name="filterModal" id="searchModal4">
                    <span class="input-group-btn">
                    <button class="btn btn-default" type="submit" id='search_modal' title='tbl-sel-id#searchModal4'>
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
                                    echo '<tr style="background-color:#dff0d8; cursor:not-allowed;" class="data-row">';
                                }else{
                                    echo '<tr id="'.$st->kode_pt.'" attrname="'.$st->nama_pt.'" class="data-row">';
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
                <input type="text" id="urlAktivitas" style="display:none;" value="<?php echo site_url("payroll/getAktivitasDetail"); ?>" />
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


 <div class="backdrop"></div><div class="modals"><img src="<?php echo base_url();?>/img/loading.gif" alt="" title="" /></div>