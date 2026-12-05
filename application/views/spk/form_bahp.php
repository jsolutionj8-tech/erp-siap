<?php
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
<style type="text/css">
    div.dataTables_wrapper { min-height: 300px; }
</style>
<script type="text/javascript" src="<?php echo base_url();?>js/crud.js"></script>
<script type="text/javascript" src="<?php echo base_url();?>js/popup_spk.js"></script>
<script type="text/javascript" src="<?php echo base_url();?>js/bahp.js"></script>

<h1 class="page-header">Berita Acara Hasil Pekerjaan</h1>
<h5><a href="<?php echo site_url('spk/bahp');?>">spk</a> / Berita Acara Hasil Pekerjaan</h5>

<div class="panel panel-default">
    <div class="panel-heading">
       <div class="row">
            <div class="col-md-12" style='text-align:center;'>
                <div class="form-inline">                   
                        <label style="font-size:24px;" class='title'>Berita Acara Hasil Pekerjaan</label>
                        <div class="form-group">
                             <div id="blok-key" class="col-md-12" <?php if (isset($flag) && $flag == '2'){echo trim("style='display:block;'");}else{echo trim("style='display:none;'");}?>>
                                <img style="height:24px" src="<?php echo base_url();?>img/key.png">
                            </div>
                        </div>                   
                </div>
            </div>
        </div>
    </div>
    <div class="panel-body">
        <div class="backdrop"></div><div class="modals"><img src="<?php echo base_url();?>/img/loading.gif" alt="" title="" /></div>
            <form role="form" method="POST" class="form-submit" action="<?php echo site_url('spk/bahp_insert'); ?>" sync="-1">
                <input type="hidden" value="<?php if (isset($no_jurnal)){echo trim('edit');}else{echo 'insert';}?>" id="aksi" name="aksi">
                <input id="input-user-id" style="display:none;" value="<?php echo $this->session->userdata['logged_in']['iduser']; ?>">
                <input id="input-month-id" style="display:none;" value="<?php echo date("m"); ?>">
                <input id="input-year-id" style="display:none;" value="<?php echo  date("Y"); ?>"> 
                <input type="hidden" id="urlGen" value="<?php echo site_url("spk/get_last_bahp"); ?>">
                <input type="hidden" id="flag" value="<?php if (isset($status)){echo trim($status);}else{echo "1";}?>">
                <input type="hidden" id="urlBatal" value="<?php echo site_url("spk/update_flag_bahp"); ?>">
                <input type="hidden" id="urlDelete" value="<?php echo site_url("spk/bahp_delete_detail"); ?>">
                <input type="hidden" id="selectedRow" value="">
                <input type="hidden" id="urlCetak" value="<?php echo site_url("spk/cetak_bahp"); ?>">      
                <input type="hidden" id="urlceksolar" value="<?php echo site_url("accounting/cek_solar"); ?>" />        
                <input type="hidden" id="urlDeleteHeading" value="<?php echo site_url("spk/delete_bahp"); ?>">   
                <input type="text" id="urlLoad"  style="display:none;" value="<?php echo site_url("spk/load_tahk_for_bapp"); ?>"/>
                <input type="hidden" id="persen_retensi" value="<?php if (isset($persen_retensi)){echo trim($persen_retensi);}else{ echo "0";};?>">  
                <input type="text" id="urlAktivitasPPK"  style="display:none;" value="<?php echo site_url("spk/load_ppk_detail_for_bahp"); ?>"/>
              <div class="row">
                    <div class="col-lg-2 col-md-3">
                        <div class="form-group">
                            <label>PT / SITE</label>
                                <div class="input-group custom-search-form">
                                <input class="form-control heading" id="input-site-id"  name="site-id" value="<?php if (isset($kode_pt)){echo trim($kode_pt);}?>" <?php echo $headDisabled;?>>
                                <span class="input-group-btn heading">
                                    <button id="btn-site" class="btn btn-default heading" type="button" url="<?php echo site_url("payroll/getSiteList"); ?>" <?php echo $headDisabled;?>>
                                        <i class="fa fa-chevron-down"></i>
                                    </button>
                                </span>
                            </div>
                        </div>
                    </div>
                     <div class="col-lg-4 col-md-4">
                    <div class="form-group">
                        <label>&nbsp</label>
                            <input class="form-control" readonly="readonly" id="input-site-name" style=" cursor:none !important; " value="<?php if (isset($nama_pt)){echo trim($nama_pt);}?>" >
                    </div>
                </div>
                <div class="col-lg-2 col-md-2">
                    <label>Jenis kontrak</label>
                    <div class="input-group custom-search-form">
                        <input class="form-control" readonly="readonly" id="input-jenis-kontrak"  name="jenis_kontrak" value="<?php if (isset($jenis_kontrak)){echo trim($jenis_kontrak);};?>" <?php echo $headDisabled;?>>
                        <span class="input-group-btn">
                            <button id="btn-jenis-kontrak" class="btn btn-default heading" type="button" url="<?php echo site_url("spk/load_jenis_kontrak"); ?>" <?php echo $headDisabled;?>>
                                <i class="fa fa-chevron-down"></i>
                            </button>
                        </span>
                    </div>                 
                </div>
                    <div class="col-xs-3"><br>
                        <div class="pembungkus" style="padding:5px;">
                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-inline pembungkus-lokasi" style="float:left;">                                
                                    <label>Lokasi : </label>
                                    <div class="form-group">
                                    <label class="radio-inline">
                                            <input type="radio" name="optionLokasi"  id="optionLokasi1" value="1" <?php if(isset($lokasi)&&($lokasi=='1')){echo "checked ";}?> <?php echo $headDisabled;?>>HO
                                        </label>
                                        <label class="radio-inline">
                                            <input type="radio" name="optionLokasi"  id="optionLokasi2" value="2" <?php if(isset($lokasi)&&($lokasi=='2')){echo "checked ";}else if(empty($lokasi)){echo "checked";}?> <?php echo $headDisabled;?> >SITE
                                        </label>
                                    </div>                                  
                                </div>
                            </div>
                        </div>
                        </div>
                    </div>
                </div>  
                <div class="row">  
                    <div class="col-lg-4 col-md-6">
                            <label>No. SPK</label>
                            <div class="input-group custom-search-form">
                                <input class="form-control heading" id="input-spk-id"  readonly='readonly' name="no_kontrak"  url="<?php echo site_url("spk/load_spk_for_bahp"); ?>" value="<?php if (isset($no_spk)){echo trim($no_spk);};?>" <?php echo $buttonDisabled;?>>
                                <span class="input-group-btn">
                                    <button id="btn-spk" modul="bahp" class="btn btn-default heading detail" type="button" url="<?php echo site_url("spk/load_spk_for_bahp"); ?>" <?php echo $buttonDisabled;?>>
                                        <i class="fa fa-chevron-down"></i>
                                    </button>
                                </span>
                            </div>  
                        </div>
                    <div class="col-lg-2 col-md-5" >
                        <div class="form-group">
                            <label>Tanggal</label>
                                <input class="form-control date " readonly="readonly" id="input-tanggal-kontrak"  name="tanggal_kontrak" value="<?php if (isset($tgl_kontrak)){echo trim($tgl_kontrak);}else{echo date('d/m/Y');}?>" <?php echo $buttonDisabled;?> >
                        </div>
                    </div>        
                <div class="col-lg-2 col-md-2">
                    <label>Departemen</label>
                    <div class="input-group custom-search-form">
                        <input class="form-control heading" readonly="readonly" id="input-dept"  name="dept" value="<?php if (isset($dept)){echo trim($dept);}?>" <?php echo $headDisabled;?>>
                        <span class="input-group-btn">
                            <button id="btn-dept" class="btn btn-default heading" type="button" url="<?php echo site_url("accounting/list_dept"); ?>" <?php echo $headDisabled;?>>
                                <i class="fa fa-chevron-down"></i>
                            </button>
                        </span>
                    </div>                 
                </div>
                <div class="col-lg-4 col-md-3">
                    <div class="form-group">
                        <label>&nbsp</label>
                            <input class="form-control" readonly="readonly" id="input-nama-dept" style=" cursor:none !important;" value="<?php if (isset($nama_dept)){echo trim($nama_dept);};?>" <?php echo $headDisabled;?>>
                    </div>
                </div>
                </div>
                <div class="row">
                       
                        <div class="col-lg-2 col-md-3" >
                        <div class="form-group">
                            <label>Masa Kontrak</label>
                                <input class="form-control date " readonly="readonly"  id="input-tanggal-mulai" style="!important;" value="<?php if (isset($tgl_mulai)){echo $tgl_mulai;}else{echo date('d/m/Y');}?>" name="tgl_mulai" >
                        </div>
                        </div>
                        <div class="col-lg-3 col-md-4" >                
                             <div class="form-inline pembungkus-lokasi" style="float:left;margin-top:25px;">
                                <label>s/d&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</label>
                                <div class="form-group">
                                    <input class="form-control date " readonly="readonly"  id="input-tanggal-akhir" style="width:130px" name="tgl_akhir" value="<?php if (isset($tgl_akhir)){echo trim($tgl_akhir);}else{echo date('d/m/Y');}?>" >
                                </div>
                            </div>
                        </div> 
                        <div class="col-lg-2 col-md-3">
                        <label>Kode Kontraktor</label>
                        <div class="input-group custom-search-form">
                            <input class="form-control " readonly="readonly" id="input-kode-kontraktor"  name="kode_kontraktor" value="<?php if (isset($kode_kontraktor)){echo trim($kode_kontraktor);};?>" >
                            <span class="input-group-btn">
                                <button id="btn-kode-kontraktor" disabled class="btn btn-default" type="button" url="<?php echo site_url("spk/load_master_kontraktor"); ?>" >
                                    <i class="fa fa-chevron-down"></i>
                                </button>
                            </span>
                        </div>                 
                    </div> 
                    <div class="col-xs-4">
                        <div class="form-group">
                            <label>&nbsp</label>
                                <input class="form-control" readonly="readonly" id="input-nama-kontraktor" style=" cursor:none !important; !important;" value="<?php if (isset($nama_kontraktor)){echo trim($nama_kontraktor);};?>"  >
                        </div>
                    </div>                    
                </div> 
                <div class="row">           
                    
                    
                    <div class="col-lg-6 col-md-7" >
                        <div class="form-group">
                            <label>Nama Proyek</label>
                                <input class="form-control "  readonly="readonly" id="input-nama-proyek"  value="<?php if (isset($nama_proyek)){echo trim($nama_proyek);}?>" name="nama_proyek" >
                        </div>
                    </div>                    
                </div>
                <div class="row">
                        <div class="col-md-4">
                            <label>No. BAHP</label>
                            <input class="form-control detail" id="input-bahp-id"  name="no_bahp"   value="<?php if (isset($no_bahp)){echo trim($no_bahp);};?>" <?php echo $buttonDisabled;?>>
                        </div>
                       <div class="col-md-2">
                            <div class="form-group">
                                <label>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</label><br>
                                <button id="btn-proses-bahp" type="button" class="btn btn-danger btn-sm s" <?php echo $headDisabled;?>>Proses No. BAHP</button>
                            </div>
                         </div>                                              
                </div>            
                <div class="row" >
                    <div class="col-lg-2 col-md-3" >
                        <div class="form-group">
                            <label>Tgl. BAHP</label>
                                <input class="form-control date detail" id="input-tanggal-bahp"  name="tanggal_bahp" value="<?php if (isset($tgl_bahp)){echo trim($tgl_bahp);}else{echo date('d/m/Y');}?>" <?php echo $buttonDisabled;?> >
                        </div>                        
                    </div> 
                    <div class="col-lg-2 col-md-3" >
                        <div class="form-group">
                            <label>Periode Transaksi</label>
                                <input class="form-control date detail"   id="input-tanggal-awaltrans" style="!important;" value="<?php if (isset($tgl_awaltrans)){echo trim($tgl_awaltrans);}else{echo date('d/m/Y');}?>" name="tgl_awaltrans" <?php echo $buttonDisabled;?> >
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-4" >                
                        <div class="form-inline pembungkus-lokasi" style="float:left;margin-top:25px;">
                            <label>s/d&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</label>
                            <div class="form-group">
                                <input class="form-control date detail"   id="input-tanggal-akhirtrans" style="width:130px" name="tgl_akhirtrans" value="<?php if (isset($tgl_akhirtrans)){echo trim($tgl_akhirtrans);}else{echo date('d/m/Y');}?>" <?php echo $buttonDisabled;?> >
                            </div>
                        </div>
                    </div> 
                    <div class="col-md-2">
                        <div class="form-group">
                            <label>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</label><br>
                            <button id="btn-proses-tahk" type="button" class="btn btn-danger btn-sm s" <?php echo $headDisabled;?>>Proses TAHK</button>
                        </div>
                     </div>       
                </div>
                <div class="row">
                    <div class="col-lg-7" >
                        <div class="form-group">
                            <label>Keterangan</label>
                                <textarea class="form-control  detail"  id="keterangan" style="height:65px;" name="lokasi_pekerjaan" <?php echo $buttonDisabled;?>><?php if (isset($lokasi_pekerjaan)){echo trim($lokasi_pekerjaan);}?> </textarea> 
                        </div>
                    </div>
                    <div class="col-lg-5 col-md-12" >
                        <br>
                        <div class="form-inline pembungkus-lokasi" style="float:right;">
                            <div class="form-group">                         
                            <label>Total BAHP</label>
                                <input class="form-control  heading currency2"  id="total" readonly="readonly"  style="width:200px;text-align:right;margin-right:25px;" name="grandTotal" value="<?php if (isset($total)){echo trim($total);}else {echo '0';}?>">
                            </div>
                        </div>
                        

                         <div class="form-inline pembungkus-lokasi" style="float:right;margin-top:5px;">
                            <div class="form-group">                         
                            <label>Total Retensi</label>
                                <input class="form-control  heading currency2"  id="total_retensi" readonly="readonly"  style="width:200px;text-align:right;margin-right:25px;" name="total_retensi" value="<?php if (isset($total_retensi)){echo trim($total_retensi);}else {echo '0';}?>">
                            </div>
                        </div>

                    </div>
                    <div class="col-lg-7 col-md-12" >
                    <div>&nbsp;</div>
                    </div>     
                    <div class="col-lg-5 col-md-12" >
                        <br>
                       

                         
                         <div class="form-inline pembungkus-lokasi" style="float:right;">
                            <div class="form-group">                         
                            <label>Uang Muka</label>
                                <input class="form-control  currency2 detail"  id="uang_muka"  style="width:200px;text-align:right;margin-right:25px;" name="uang_muka" value="<?php if (isset($uang_muka)){echo trim($uang_muka);}else {echo '0';}?>" <?php echo $buttonDisabled;?> >
                            </div>
                        </div>
                        <div class="form-inline pembungkus-lokasi" style="float:right;margin-top:5px;">
                            <div class="form-group">                         
                            <label>Grand Total</label>
                                <input class="form-control  heading currency2"  id="total_final" readonly="readonly"  style="width:200px;text-align:right;margin-right:25px;" name="total_final" value="<?php if (isset($total_final)){echo trim($total_final);}else {echo '0';}?>">
                            </div>
                        </div>
                    </div>           
                </div>                
                <div class="row" >
                    
                </div>
                <div class="row">&nbsp;</div>
                  <div class="col-xs-12" style="margin-left:-14px;">
                     <div class="backdrop2"></div><div class="modals2"><img src="<?php echo base_url();?>/img/loading.gif" alt="" title="" /></div>
                     <table id="fixed-table" class="table table-bordered table-hover"  style="margin-bottom:-5px;">
                       <thead>
                            <tr>
                                <th style="width:10px;">
                                    <input type="checkbox" id="check-all"/>
                                </th>   
                                <th></th>
                                <th>Aktifitas</th>
                                <th>Pekerjaan</th>
                                <th>Lokasi </th>
                                <th>TM</th>
                                <th>Satuan</th>
                                <th>Qty</th>
                                <th>Sd. Bln. Ini</th>
                                <th>Sisa</th>
                                <th>Harga</th>
                                <th>Bln. ini</th>
                                <th>Sd. Bln. Ini</th>
                                <th>Sisa</th>
                            </tr>
                        </thead>
                        <tbody id="tbl-input-row">
                            <?php
                            if (isset($countDetail) and ($countDetail > 0)){
                                $i=0;
                                foreach ($detail as $row) {
                                        if ($row->flagdetail == '2'){
                                            $sync = 'display:none';
                                            $de_sync = '';
                                        }else{
                                            $sync = '';
                                            $de_sync = 'display:none';    
                                        }     
                                        if(trim($row->tm) == '-2'){
                                            $tm = 'TBM 1';
                                        }else if(trim($row->tm) == '-1'){
                                            $tm = 'TBM 2';
                                        }else if(trim($row->tm) == '0'){
                                            $tm = 'TBM 3';
                                        }else{
                                            $tm = 'TM '.$row->tm;
                                        }                               
                                    ?>
                                   <tr id="<?php echo $i;?>">
                                        <td class="bottom">
                                            <input id="chk-box<?php echo $i;?>" type="checkbox" class="detail" <?php echo $buttonDisabled;?>/>
                                            <input type="text" id="max_ppk<?php echo $i;?>" style="display:none;" value="<?php echo $row->jumlah_ppk;?>"/>
                                            <input type="text" id="max_bahp<?php echo $i;?>" style="display:none;" value="<?php echo $row->qty_sdbulan_ini;?>"/>
                                            <input type="text" id="max_sisa<?php echo $i;?>" style="display:none;" value="<?php echo $row->qty_sisa_sdbulan_ini;?>"/>
                                            <input type="text" id="max_harga_bahp<?php echo $i;?>" style="display:none;" value="<?php echo $row->sd_bulan_ini;?>"/>
                                            <input type="text" id="max_harga_sisa<?php echo $i;?>" style="display:none;" value="<?php echo $row->sisa_sd_bulan_ini;?>"/>
                                            <input type="text" id="max_qty<?php echo $i;?>" style="display:none;" value="<?php echo $row->inti_qtybulan_ini;?>"/>
                                            <input type="text" id="max_subtotal<?php echo $i;?>" style="display:none;" value="<?php echo $row->bulan_ini;?>"/>

                                        </td>
                                        <td> 
                                             <button id="btn-sync<?php echo $i;?>" type="button" class="btn btn-sync btn-sm detail" value="0" <?php if ($row->flagdetail == '2'){echo trim('disabled="disabled" style="background-color:#009900"');}?>>
                                                <p id="sync<?php echo $i;?>" class="fa  fa-rotate-right" style="margin:0 0 0px;<?php echo $sync;?>"  <?php if ($row->flagdetail =='2'){echo trim('disabled="disabled"');}?>></p>
                                                <p id="de-sync<?php echo $i;?>" class="fa  fa-refresh" style="margin:0 0 0px;<?php echo $de_sync;?>" ></p>
                                            </button>
                                        </td>
                                        <td>
                                            <div class="input-group custom-search-form">
                                                <input id="input-activityPPK<?php echo $i;?>"  name="activity[]"   class="form-control detail activity" style="cursor:pointer !important;width:150px;" value="<?php echo $row->jenis_pekerjaan;?>" <?php echo $buttonDisabled;?>>
                                                <input type="hidden" id="hid-activityBAHP<?php echo $i;?>"  name="hid_activity[]"  class="form-control" style="width:150px;" value="<?php echo $row->jenis_pekerjaan;?>">
                                                <span class="input-group-btn heading">
                                                    <button id="btn-activityBAHP" class="btn btn-default detail" type="button"  <?php echo $buttonDisabled;?>>
                                                        <i class="fa fa-chevron-down"></i>
                                                    </button>
                                                </span>
                                            </div>
                                        </td>
                                        
                                        <td>
                                           <input id="input-nama-pekerjaan<?php echo $i;?>" name="nama_pekerjaan[]" readonly="readonly" class="form-control detail  "  style="cursor:pointer !important;width:300px;" value="<?php echo $row->nama_pekerjaan;?>">
                                        </td>
                                        <td>
                                           <input id="input-lokasi<?php echo $i;?>" readonly="readonly" name="lokasi[]"  class="form-control detail" style="cursor:pointer !important;width:75px;" value="<?php echo $row->lokasi;?>">
                                            <input type="hidden" id="hid-lokasi<?php echo $i;?>"  name="hid_lokasi[]"  class="form-control" style="width:150px;" value="<?php echo $row->lokasi;?>">
                                        </td>
                                        <td>
                                           <input id="input-tm<?php echo $i;?>" readonly="readonly" name="tm[]"  class="form-control detail" style="cursor:pointer !important;width:50px;" value="<?php echo $tm;?>">
                                            <input type="hidden" id="hid-tm<?php echo $i;?>"  name="hid_tm[]"  class="form-control" style="width:50px;" value="<?php echo $tm;?>">
                                        </td>
                                        <td>
                                           <input id="input-satuan<?php echo $i;?>"  name="satuan[]" readonly="readonly" class="form-control detail" style="cursor:pointer !important;width:75px;text-align:center" value="<?php echo $row->satuan;?>">
                                        </td>
                                        <td>
                                           <input id="input-qty<?php echo $i;?>"  name="jumlah[]"  readonly class="form-control detail   currency2" style="width:75px;text-align:right;" value="<?php echo $row->inti_qtybulan_ini;?>" <?php echo $buttonDisabled;?>>
                                        </td>
                                         <td>
                                           <input id="input-jumlah-bahp<?php echo $i;?>"  name="jumlah_bapp[]" readonly="readonly" class="form-control detail   currency2" style="width:150px;text-align:right;" value="<?php echo $row->qty_sdbulan_ini;?>">
                                        </td>  
                                        <td>
                                           <input id="input-jumlah-sisa<?php echo $i;?>"  name="jumlah_sisa[]" readonly="readonly" class="form-control detail currency2" style="width:150px;text-align:right;" value="<?php echo $row->qty_sisa_sdbulan_ini;?>">
                                        </td>  
                                        <td>
                                           <input id="input-harga<?php echo $i;?>"  name="harga[]" readonly="readonly" class="form-control detail currency2  " style="width:150px;text-align:right;" value="<?php echo $row->harga;?>">
                                        </td>  
                                        <td>
                                           <input id="input-subtotal<?php echo $i;?>"  name="subtotal[]" readonly="readonly" class="form-control detail total currency2  " style="width:150px;text-align:right;" value="<?php echo $row->bulan_ini;?>">
                                        </td>  
                                        <td>
                                           <input id="input-harga-bahp<?php echo $i;?>"  name="harga_bapp[]" readonly="readonly" class="form-control detail currency2  " style="width:150px;text-align:right;" value="<?php echo $row->sd_bulan_ini;?>">
                                        </td>  
                                        <td>
                                           <input id="input-harga-sisa<?php echo $i;?>"  name="harga_sisa[]" readonly="readonly" class="form-control detail currency2  " style="width:150px;text-align:right;" value="<?php echo $row->sisa_sd_bulan_ini;?>">
                                            <input type="hidden" id="bulan_tanam<?php echo $i;?>" readonly="readonly" name="bulan_tanam[]"  class="form-control detail" style="cursor:pointer !important;width:50px;" value="<?php echo trim($row->bulan_tanam);?>" >
                               <input type="hidden" id="tahun_tanam<?php echo $i;?>" readonly="readonly" name="tahun_tanam[]"  class="form-control detail" style="cursor:pointer !important;width:50px;" value="<?php echo trim($row->tahun_tanam);?>" >
                               <input type="hidden" id="periode_panen<?php echo $i;?>" readonly="readonly" name="periode_panen[]"  class="form-control detail" style="cursor:pointer !important;width:50px;" value="<?php echo trim($row->periode_panen);?>" >
                                        </td>          
                                    </tr>
                                    <?php
                                    $i++;
                                    }
                                     ?>
                                        <script>
                                            $(document).ready(function() {
                                                loadDelimiter();
                                            });
                                        </script>
                                    <?php
                                }else{
                                ?>
                                    <tr id="0">
                                        <td class="bottom">
                                            <input id="chk-box0" type="checkbox" class="detail" />
                                            <input type="text" id="max_ppk0" style="display:none;" value="0"/>
                                            <input type="text" id="max_bahp0" style="display:none;" value="0"/>
                                            <input type="text" id="max_sisa0" style="display:none;" value="0"/>
                                            <input type="text" id="max_harga_bahp0" style="display:none;" value="0"/>
                                            <input type="text" id="max_harga_sisa0" style="display:none;" value="0"/>
                                            <input type="text" id="max_qty0" style="display:none;" value="0"/>
                                            <input type="text" id="max_subtotal0" style="display:none;" value="0"/>
                                        </td>
                                        <td> 
                                            <button id="btn-sync0" type="button" class="btn btn-sync btn-sm detail" value="0"  <?php echo $buttonDisabled;?>>
                                                <p id="sync0" class="fa  fa-rotate-right" style="margin:0 0 0px;"></p>
                                                <p id="de-sync0" class="fa  fa-refresh" style="margin:0 0 0px;display:none;" ></p>
                                            </button>
                                        </td>
                                        <td>
                                           <div class="input-group custom-search-form">
                                                <input id="input-activityPPK0"  readonly="readonly" name="activity[]"   class="form-control detail activity" style="cursor:pointer !important;width:150px;" value="" <?php echo $buttonDisabled;?>>
                                                <input type="hidden" id="hid-activityBAHP0"  name="hid_activity[]"  class="form-control" style="width:150px;" value="">
                                                <span class="input-group-btn heading">
                                                    <button id="btn-activityBAHP" disabled class="btn btn-default detail" type="button"  <?php echo $buttonDisabled;?>>
                                                        <i class="fa fa-chevron-down"></i>
                                                    </button>
                                                </span>
                                            </div>
                                        </td>
                                        <td>
                                           <input id="input-nama-pekerjaan0" name="nama_pekerjaan[]" readonly="readonly" class="form-control detail  "  style="cursor:pointer !important;width:300px;" >
                                        </td>
                                        <td>
                                           <input id="input-lokasi0" readonly="readonly" name="lokasi[]"  class="form-control detail" style="cursor:pointer !important;width:75px;" >
                                             <input type="hidden" id="hid-lokasi0"  name="hid_lokasi[]"  class="form-control" style="width:150px;" >
                                        </td>
                                        <td>
                                           <input id="input-tm0" readonly="readonly" name="tm[]"  class="form-control detail" style="cursor:pointer !important;width:50px;" value="">
                                            <input type="hidden" id="hid-tm0"  name="hid_tm[]"  class="form-control" style="width:50px;" value="">
                                        </td>
                                        <td>
                                           <input id="input-satuan0"  name="satuan[]" readonly="readonly" class="form-control detail" style="cursor:pointer !important;width:75px;text-align:center" >
                                        </td>
                                        <td>
                                           <input id="input-qty0"  name="jumlah[]" readonly class="form-control detail   currency2" style="width:75px;text-align:right;" >
                                        </td>
                                         <td>
                                           <input id="input-jumlah-bahp0"  name="jumlah_bapp[]" readonly="readonly" class="form-control detail   currency2" style="width:150px;text-align:right;" >
                                        </td>  
                                        <td>
                                           <input id="input-jumlah-sisa0"  name="jumlah_sisa[]" readonly="readonly" class="form-control detail currency2" style="width:150px;text-align:right;" >
                                        </td>  
                                        <td>
                                           <input id="input-harga0"  name="harga[]" readonly="readonly" class="form-control detail currency2  " style="width:150px;text-align:right;" >
                                        </td>  
                                        <td>
                                           <input id="input-subtotal0"  name="subtotal[]" readonly="readonly" class="form-control detail total currency2  " style="width:150px;text-align:right;" >
                                        </td>  
                                        <td>
                                           <input id="input-harga-bahp0"  name="harga_bapp[]" readonly="readonly" class="form-control detail currency2  " style="width:150px;text-align:right;" >
                                        </td>  
                                        <td>
                                           <input id="input-harga-sisa0"  name="harga_sisa[]" readonly="readonly" class="form-control detail currency2  " style="width:150px;text-align:right;" >
                                             <input type="hidden" id="bulan_tanam0" readonly="readonly" name="bulan_tanam[]"  class="form-control detail" style="cursor:pointer !important;width:50px;" value="">
                                           <input type="hidden" id="tahun_tanam0" readonly="readonly" name="tahun_tanam[]"  class="form-control detail" style="cursor:pointer !important;width:50px;" value="">
                                           <input type="hidden" id="periode_panen0" readonly="readonly" name="periode_panen[]"  class="form-control detail" style="cursor:pointer !important;width:50px;" value="">
                                        </td>          
                                    </tr>
                            <?php } ?>
                        </tbody>
                    </table>             
                </div>
                <div class="col-xs-12">
                    <p id="jml">Jumlah Baris : <?php echo $i;?></p>
                </div>                
            <div class="row">
            </div>      
            <div class="row lower-container">
                <div class="col-sm-2 col-md-4 col-lg-2 col-xs-2">
                    <div class="form-group">
                        <label>Disetujui,</label>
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
                        <label>Disetujui,</label>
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
                <div class="col-sm-2 col-md-4 col-lg-2 col-xs-2">
                    <div class="form-group">
                        <label>diperiksa,</label>
                        <div class="input-group custom-search-form">
                            <input <?php echo $buttonDisabled; ?> class="form-control detail" id="input-npk3" name="no_npk3" placeholder="NPK" value="<?php if(isset($kode_npk3)){ echo $kode_npk3; }?>">
                            <span class="input-group-btn">
                                <button <?php echo $buttonDisabled; ?> id="btn-npk3" class="btn btn-default btn-modal detail" type="button" url="<?php echo site_url('payroll/get_biodata_short'); ?>" label="LIST NPK" attr-required="" attr-coloumn="" attr-table="no_npk#nama" attr-target="list_npk3" attr-param="util_auth=1">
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
                        <label>diperiksa,</label>
                        <div class="input-group custom-search-form">
                            <input  <?php echo $buttonDisabled; ?> class="form-control detail" id="input-npk4" name="no_npk4" placeholder="NPK" value="<?php if(isset($kode_npk4)){ echo $kode_npk4; }?>">
                            <span class="input-group-btn">
                                <button <?php echo $buttonDisabled; ?>  id="btn-npk4" class="btn btn-default btn-modal detail" type="button" url="<?php echo site_url('payroll/get_biodata_short'); ?>" label="LIST NPK" attr-required="" attr-coloumn="kode_pt" attr-table="no_npk#nama" attr-target="list_npk4" attr-param="util_auth=1">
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
                        <label>diperiksa,</label>
                        <div class="input-group custom-search-form">
                            <input <?php echo $buttonDisabled; ?> class="form-control detail" id="input-npk5" name="no_npk5" placeholder="NPK" value="<?php if(isset($kode_npk5)){ echo $kode_npk5; }?>">
                            <span class="input-group-btn">
                                <button <?php echo $buttonDisabled; ?> id="btn-npk5" class="btn btn-default btn-modal detail" type="button" url="<?php echo site_url('payroll/get_biodata_short'); ?>" label="LIST NPK" attr-required="" attr-coloumn="kode_pt" attr-table="no_npk#nama" attr-target="list_npk5" attr-param="util_auth=1">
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
                <div class="col-sm-2 col-md-4 col-lg-2 col-xs-2">
                    <div class="form-group">
                        <label>diperiksa,</label>
                        <div class="input-group custom-search-form">
                            <input <?php echo $buttonDisabled; ?> class="form-control detail" id="input-npk6" name="no_npk6" placeholder="NPK" value="<?php if(isset($kode_npk6)){ echo $kode_npk6; }?>">
                            <span class="input-group-btn">
                                <button <?php echo $buttonDisabled; ?> id="btn-npk6" class="btn btn-default btn-modal detail" type="button" url="<?php echo site_url('payroll/get_biodata_short'); ?>" label="LIST NPK" attr-required="" attr-coloumn="kode_pt" attr-table="no_npk#nama" attr-target="list_npk6" attr-param="util_auth=1">
                                    <i class="fa fa-chevron-down"></i>
                                </button>
                            </span>
                        </div>
                        <div class="form-group">
                            <label>&nbsp;</label>
                            <input class="form-control" id="nama_npk6" name="nama_npk6" value="<?php if(isset($nama_npk6)){ echo $nama_npk6; }?>" placeholder="Nama" readonly="readonly">
                        </div>
                    </div>
                </div>
  
            </div>
            <div class="row">&nbsp;</div>
                 <div class="row">
                <div class="col-lg-8 col-md-7">
<!--                     <button title="Tambah baris" id="btn-add-row" type="button" class="btn btn-primary btn-sm detail" data-toggle="tooltip" data-placement="top" title="Tambah Baris"  <?php echo $buttonDisabled;?> >
                        <p class="fa fa-plus" style="margin:0 0 0px;"></p>
                    </button> -->
                   
                    <a id='cetak-action'  style="color:white;" title="Cetak ke layar data TAHK">
                        <button type="button"  class="btn btn-primary btn-sm" >
                            <p class="fa fa-file-text" style="margin:0 0 0px;"></p>
                        </button>
                    </a>
                    <!-- 
                        <a id='cetak-action2'  style="color:white;" title="Cetak ke layar data PP">
                        <button type="button"  class="btn btn-primary btn-sm" >
                            <p class="fa fa-file-text" style="margin:0 0 0px;"></p>
                        </button>
                    </a> -->
                   
                    <a href="<?php echo site_url('spk/form_bahp');?>" title="Tambah Baru" id="btn-new"  class="btn btn-primary btn-sm">
                    <p class="fa fa-pencil" style="margin:0 0 0px;"></p>
                </a>
                    <!--<button type="button" class="btn btn-primary btn-sm" ><p class="fa fa-print" style="margin:0 0 0px;"></p></button>-->
                    <button id="btn-delete" title="hapus" redirect="<?php echo site_url('spk/form_bahp');?>" name="input-bahp-id##uang_muka" type="button" class="btn btn-danger btn-sm detail" <?php echo $buttonDisabled;?> >
                        <p class="fa fa-trash-o" style="margin:0 0 0px;"></p>
                    </button>
                    <!--<button id="reset" type="reset" class="btn btn-danger" style="width:100px; margin-left:50%;">&nbsp;Reset </button>-->
                    <button title="Simpan" id="btnSimpan" type="button" class="btn btn-primary btn-sm detail"  act="input-site-id#input-bahp-id" <?php echo $buttonDisabled;?>  >
                        <p class="fa fa-save" style="margin:0 0 0px;"></p>
                    </button>
                </div>
                <div class="col-lg-4 col-md-5" style="text-align:right;">
                    <div class="form-inline">
                    <button id="btn-remove-row" type="button" class="btn btn-danger btn-sm detail" style="background-color:#cb2027;" head="input-bahp-id" name="input-bahp-id#null#null" <?php echo $buttonDisabled; ?>>Hapus Detail</button>
                    <button id="btnBatal" name="urlBatal#input-bahp-id#input-spk-id" type="button" class="btn btn-warning btn-sm" style="background-color:#C26304;">Batal Simpan</button>
                </div>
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

