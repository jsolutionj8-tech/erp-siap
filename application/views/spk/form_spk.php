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
<script type="text/javascript" src="<?php echo base_url();?>js/spk.js"></script>

<h1 class="page-header">Surat Perintah Kerja</h1>
<div class="row">
    <div class='col-md-6'>    
        <h5><a href="<?php echo site_url('spk/surat_perintah_kerja');?>">spk</a> / Surat Perintah Kerja</h5>
    </div>
    <div class="col-sm-8 col-md-7 col-lg-12 col-xs-8" style="text-align:right;">
      <b>Status Kontrak:</b> 
                <div class="form-group">    
                        <input type="radio" name="optionStatus" class="heading" id="optionStatus1" value="1" <?php if(isset($status_kontrak)&&($status_kontrak=='1')){echo "checked ";}else if(empty($status_kontrak)){echo "checked";}?> <?php echo $headDisabled;?>>Belum Selesai
                        <input type="radio" name="optionStatus" class="heading" id="optionStatus2" value="2" <?php if(isset($status_kontrak)&&($status_kontrak=='2')){echo "checked ";}?> <?php echo $headDisabled;?> >Sudah Selesai
                </div>                         
    
    </div>
</div>
<div class="panel panel-default">
    <div class="panel-heading">
       <div class="row">
            <div class="col-md-12" style='text-align:center;'>
                <div class="form-inline">                   
                        <label style="font-size:24px;" class='title'>Surat Perintah Kerja</label>
                        <div class="form-group">
                             <div id="blok-key" class="col-md-2" <?php if (isset($flag) && $flag == '2'){echo trim("style='display:block;'");}else{echo trim("style='display:none;'");}?>>
                                <img style="height:24px" src="<?php echo base_url();?>img/key.png">
                            </div>
                        </div>                   
                </div>
            </div>
            
        </div>
    </div>
    <div class="panel-body">
        <div class="backdrop"></div><div class="modals"><img src="<?php echo base_url();?>/img/loading.gif" alt="" title="" /></div>
            <form role="form" method="POST" class="form-submit" action="<?php echo site_url('spk/spk_insert'); ?>" sync="-1">
                <input type="hidden" value="<?php if (isset($no_jurnal)){echo trim('edit');}else{echo 'insert';}?>" id="aksi" name="aksi">
                <input id="input-user-id" style="display:none;" value="<?php echo $this->session->userdata['logged_in']['iduser']; ?>">
                <input id="input-month-id" style="display:none;" value="<?php echo date("m"); ?>">
                <input id="input-year-id" style="display:none;" value="<?php echo  date("Y"); ?>"> 
                <input type="hidden" id="urlGen" value="<?php echo site_url("spk/get_last_spk"); ?>">
                <input type="hidden" id="flag" value="<?php if (isset($status)){echo trim($status);}else{echo "1";}?>">
                <input type="hidden" id="urlBatal" value="<?php echo site_url("spk/update_flag_spk"); ?>">
                <input type="hidden" id="urlDelhapusete" value="<?php echo site_url("spk/spk_delete_detail"); ?>">
                <input type="hidden" id="selectedRow" value="">
                <input type="hidden" id="urlCetak" value="<?php echo site_url("spk/cetak_spk"); ?>">              
                <input type="hidden" id="urlCetakKontrak" value="<?php echo site_url("spk/cetak_spk_kontrak"); ?>">              
                <input type="hidden" id="urlDeleteHeading" value="<?php echo site_url("spk/delete_spk"); ?>">   
                <input type="hidden" id="urlLoadPpk" value="<?php echo site_url("spk/list_ppk_detail_group"); ?>">  
                <input type="hidden" id="urlDeleteSeluruh" value="<?php echo site_url("spk/deleteSpkBarisSeluruh"); ?>">
                <input type="hidden" id="urlDelete" value="<?php echo site_url("spk/spk_delete_detail"); ?>">

              <div class="row">
                    <div class="col-sm-3 col-md-3 col-lg-2 col-xs-3">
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
                     <div class="col-sm-3 col-md-3 col-lg-4 col-xs-6">
                    <div class="form-group">
                        <label>&nbsp</label>
                            <input class="form-control" readonly="readonly" id="input-site-name" style=" cursor:none !important; background-color:white !important;" value="<?php if (isset($nama_pt)){echo trim($nama_pt);}?>" >
                    </div>
                </div>
                    <div class="col-sm-3 col-md-3 col-lg-3 col-xs-3"><br>
                        <div class="pembungkus" style="padding:5px;">
                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-inline pembungkus-lokasi" style="float:left;">
                                
                                    <label>Lokasi : </label>
                                    <div class="form-group">
                                    <label class="radio-inline">
                                            <input type="radio" name="optionLokasi" class="heading" id="optionLokasi1" value="1" disabled <?php if(isset($this->session->userdata['logged_in']['ho_site'])&&($this->session->userdata['logged_in']['ho_site']=='1')){echo "checked ";} ?> <?php echo $headDisabled;?>>HO
                                        </label>
                                        <label class="radio-inline">
                                            <input type="radio" name="optionLokasi" class="heading" id="optionLokasi2" value="2" disabled <?php if(isset($this->session->userdata['logged_in']['ho_site'])&&($this->session->userdata['logged_in']['ho_site']=='2')){echo "checked ";}else if(empty($lokasi)){echo "checked";}?> <?php echo $headDisabled;?> >SITE
                                        </label>
                                    </div>
                                  
                                </div>
                            </div>
                        </div>
                    </div>
                    </div>
                    <div class="col-sm-3 col-md-3 col-lg-3 col-xs-7">
                         <label>Volume / unit</label>
                            <input class="form-control heading" name="volume" id="input-vol-name" style="display:inline; background-color:white !important;width:50px;" value="<?php if (isset($volume)){echo trim($volume);}else{echo '0';}?>" <?php echo $headDisabled;?>>
                            Ha/Hm/Unit
                    </div>
                </div>  
                <div class="row">   
                 <div class="col-sm-3 col-md-3 col-lg-3 col-xs-7">
                            <div class="form-group">
                                <label>No. SPK</label>
                                    <br><input class="form-control heading"  id="input-spk-id" style="background-color:white !important;" name="no_spk" value="<?php if (isset($no_kontrak)){echo trim($no_kontrak);}?>"  <?php echo $headDisabled;?> ></td>
                            </div>
                        </div>
                         <div class="col-md-2">
                            <div class="form-group">
                                <label>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</label><br>
                                <button id="btn-proses" type="button" class="btn btn-danger btn-sm heading " <?php echo $headDisabled;?>>Proses No</button>
                            </div>
                         </div>
                <div class="col-sm-3 col-md-3 col-lg-2">
                    <label>Jenis kontrak</label>
                    <div class="input-group custom-search-form">
                        <input class="form-control heading" id="input-jenis-kontrak"  name="jenis_kontrak" value="<?php if (isset($jenis_kontrak)){echo trim($jenis_kontrak);};?>" <?php echo $headDisabled;?>>
                        <span class="input-group-btn">
                            <button id="btn-jenis-kontrak" class="btn btn-default heading" type="button" url="<?php echo site_url("spk/load_jenis_kontrak"); ?>" <?php echo $headDisabled;?>>
                                <i class="fa fa-chevron-down"></i>
                            </button>
                        </span>
                    </div>                 
                </div>
                <div class="col-lg-2 col-md-3" >
                        <div class="form-group">
                            <label>Tgl. Kontrak</label>
                                <input class="form-control date detail"  id="input-tanggal-kontrak" style="background-color:white !important;" name="tanggal_kontrak" value="<?php if (isset($tgl_kontrak)){echo trim($tgl_kontrak);}else{echo date('d/m/Y');}?>" <?php echo $buttonDisabled;?> >
                        </div>
                    </div>
                <div class="col-lg-2 col-md-3" >
                        <div class="form-group">
                            <label>Tgl. Penunjukan</label>
                                <input class="form-control date detail"  id="input-tanggal-penunjukan" style="background-color:white !important;" name="tanggal_penunjukan" value="<?php if (isset($tgl_penunjukkan)){echo trim($tgl_penunjukkan);}else{echo date('d/m/Y');}?>" <?php echo $buttonDisabled;?> >
                        </div>
                    </div>
            </div>
                <div class="row">
                <div class="col-sm-5 col-md-5 col-lg-3 col-xs-7">
                    <label>No. PPK</label>
                    <div class="input-group custom-search-form">
                        <input class="form-control detail" id="input-ppk-id"  readonly='readonly' name="no_ppk"  url="<?php echo site_url("spk/load_ppk"); ?>" value="<?php if (isset($no_ppk)){echo trim($no_ppk);};?>" <?php echo $buttonDisabled;?>>
                        <span class="input-group-btn">
                           <button id="btn-ppk" class="btn btn-default detail" type="button" url="<?php echo site_url("spk/load_ppk"); ?>" attr='open' <?php echo $buttonDisabled;?>>
                                <i class="fa fa-chevron-down"></i>
                            </button>
                        </span>
                    </div>  
                </div>        
                <div class="col-md-2">
                    <div class="form-group">
                        <label>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</label><br>
                        <button id="btn-proses-ppk" type="button" class="btn btn-danger btn-sm s " <?php echo $headDisabled;?>>Proses No. PPK</button>
                    </div>
                 </div> 
                      
                       <div class="col-sm-3 col-md-3 col-lg-1 col-xs-3">
                    <label>Lokasi</label>
                    <div class="input-group custom-search-form">
                        <input class="form-control detail" id="input-dept"  name="dept" value="<?php if (isset($dept)){echo trim($dept);}?>" <?php echo $buttonDisabled;?>>
                        <span class="input-group-btn">
                            <button id="btn-dept" class="btn btn-default detail" type="button" url="<?php echo site_url("accounting/list_dept"); ?>" <?php echo $buttonDisabled;?>>
                                <i class="fa fa-chevron-down"></i>
                            </button>
                        </span>
                    </div>                 
                </div>
                <div class="col-sm-5 col-md-5 col-lg-4 col-xs-7">
                    <div class="form-group">
                        <label>&nbsp</label>
                            <input class="form-control" readonly="readonly" id="input-nama-dept" style=" cursor:none !important; background-color:white !important;" value="<?php if (isset($nama_dept)){echo trim($nama_dept);};?>" <?php echo $headDisabled;?>>
                    </div>
                </div> 
                       
                                             
                </div>
                <div class="row">           
                <div class="col-sm-3 col-md-3 col-lg-2 col-xs-3">
                    <label>Kode Kontraktor</label>
                    <div class="input-group custom-search-form">
                        <input class="form-control detail" id="kontraktor-id"  readonly="readonly" name="kode_kontraktor" value="<?php if (isset($kode_kontraktor)){echo trim($kode_kontraktor);};?>" >
                        <span class="input-group-btn">
                            <button id="btn-kode-kontraktor" class="btn btn-default" disabled type="button" url="<?php echo site_url("spk/load_master_kontraktor"); ?>" >
                                <i class="fa fa-chevron-down"></i>
                            </button>
                        </span> 
                    </div>                 
                </div>
                <div class="col-sm-5 col-md-5 col-lg-4 col-xs-7">
                    <div class="form-group">
                        <label>&nbsp</label>
                            <input class="form-control" readonly="readonly" id="input-nama-kontraktor" style=" cursor:none !important; background-color:white !important;" value="<?php if (isset($nama_kontraktor)){echo trim($nama_kontraktor);};?>"  >
                    </div>
                </div> 
                <div class="col-sm-2 col-md-2 col-lg-1 col-xs-2" style="margin-left:20px;">
                    <div class="form-group">
                        <label>Persen Retensi</label>
                            <input class="form-control detail text-right"  id="input-persen-retensi" style="display:inline;width:50px" required='required' name='persen_retensi' value="<?php if (isset($persen_retensi)){echo trim($persen_retensi);};?>"   <?php echo $buttonDisabled;?>> %
                    </div>
                </div>
                <div class="col-sm-2 col-md-2 col-lg-1 col-xs-2">
                    <div class="form-group">
                        <label>Lama Retensi</label>
                            <input class="form-control detail text-right"  id="input-lama-retensi" style="display:inline;width:50px" required='required' name='lama_retensi' value="<?php if (isset($lama_retensi)){echo trim($lama_retensi);};?>"   <?php echo $buttonDisabled;?>> hari
                    </div>
                </div>
            </div>
                <div class="row">
                     <div class="col-sm-2 col-md-2 col-lg-2 col-xs-4">
                            <div class="form-group">
                                <label>Masa Kontrak</label>
                                    <input class="form-control date detail"   id="input-tanggal-mulai" style="background-color:white !important;" value="<?php if (isset($tgl_mulai)){echo trim($tgl_mulai);}else{echo date('d/m/Y');}?>" name="tgl_mulai" <?php echo $buttonDisabled;?>>
                            </div>
                        </div>
                        <div class="col-sm-2 col-md-2 col-lg-6 col-xs-6">
                             <div class="form-inline pembungkus-lokasi" style="margin-top:25px; float:left;">
                                <label>s/d &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</label>
                                <div class="form-group">
                                    <input class="form-control date detail"  id="input-tanggal-akhir" style="background-color:white !important;" name="tgl_akhir" value="<?php if (isset($tgl_akhir)){echo trim($tgl_akhir);}else{echo date('d/m/Y');}?>"  <?php echo $buttonDisabled;?>>
                                      --> 
                                      
                                      <input class="form-control" readonly="readonly" name="hari_kalender" id="hari_kalender" style="display:inline;cursor:none !important; background-color:white !important; width: 50px;" value="<?php if (isset($hari_kalender)){echo trim($hari_kalender);}?>">
                                 Hari Kalender
                                 
                                </div>
                            </div>
                        </div>
                </div>   
                <!-- gabungan kolom -->
              <div class="col-sm-6 col-md-6 col-lg-6 col-xs-6">
                <div class="row" >
                    <div class="col-sm-6 col-md-8 col-lg-10 col-xs-9">
                        <div class="form-group">
                            <label>Lokasi Pekerjaan</label>
                                <textarea class="form-control  detail"  id="input-lokasi-pekerjaan" style="background-color:white !important;height:65px;" name="lokasi_pekerjaan" <?php echo $buttonDisabled;?>><?php if (isset($lokasi_pekerjaan)){echo trim($lokasi_pekerjaan);}?> </textarea> 
                        </div>
                    </div>
                </div>
                <div class="row" >
                    <div class="col-sm-7 col-md-10 col-lg-10 col-xs-9" >
                        <div class="form-group">
                            <label>Nama Proyek</label>
                                <input class="form-control  detail"  id="input-nama-proyek" style="background-color:white !important;" value="<?php if (isset($nama_proyek)){echo trim($nama_proyek);}?>" name="nama_proyek" <?php echo $buttonDisabled;?>>
                        </div>
                    </div>

                </div>
         </div> <!-- end gabungan kolom -->
                <div class="row" >
                    <div class="col-sm-6 col-md-6 col-lg-2 col-xs-6">
                        <div class="form-group">
                            <label>Uang Muka</label>
                                <input class="form-control  detail currency text-right" id="uang_muka"  value="<?php if (isset($uang_muka)){echo $uang_muka;}else{ echo "0";} ?>" name="uang_muka"   <?php echo $buttonDisabled;?>>
                        </div>
                    </div>
                         <div class="col-sm-6 col-md-6 col-lg-2 col-xs-6">
                            <div class="form-group">
                                <label>Total</label>
                                     <input class="form-control  heading currency text-right"  id="total" readonly="readonly"   name="grandTotal" value="<?php if (isset($total)){echo trim($total);}else{ echo "0";} ?>" readonly="readonly" >
                            </div>
                        </div>

                <div class="col-sm-6 col-md-6 col-lg-6 col-xs-6">
                        <div class="form-group">
                            <label>Terbilang</label>
                                <input class="form-control  "  readonly="readonly" id="input-terbilang-id"  value="<?php if (isset($terbilang)){echo $terbilang;}?>" name="terbilang" >
                        </div>
                </div>
                </div>
                <div class="row">&nbsp;</div>
                  <div class="col-xs-12" style="margin-left:-14px;">
                     <div class="backdrop2"></div><div class="modals2"><img src="<?php echo base_url();?>/img/loading.gif" alt="" title="" /></div>
                     <table id="fixed-table" class="table table-bordered table-hover"  style="margin-bottom:-5px;">
                       <thead>
                            <tr>
                                <th>
                                    <input type="checkbox" class="detail" id="check-all" <?php echo $buttonDisabled;?>/>
                                </th>
                                <th>Aktifitas</th>
                                <th>Pekerjaan</th>
                                <th>Quantity</th>
                                <th>Satuan</th>
                                <th>Harga</th>
                                <th>Total</th>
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
                                    
                                    ?>
                                    <tr id="<?php echo $i;?>">
                                        <td align="center" valign="center" style="width:30px;">
                                            <input type="checkbox" name="checkbox" class="detail"  id="chk-box<?php echo $i;?>" <?php echo $buttonDisabled;?>/>
                                        </td>    
                                        <td>
                                            <input id="input-activity<?php echo $i;?>"  readonly="readonly" name="activity[]"  class="form-control detail activity" style="cursor:pointer !important;width:150px;text-align:center;" value="<?php echo $row->jenis_pekerjaan;?>" <?php echo $buttonDisabled;?>>
                                            <input type="hidden" id="hid-activity<?php echo $i;?>"  name="hid_activity[]"  class="form-control" style="width:150px;" value="<?php echo $row->jenis_pekerjaan;?>">
                                   
                                        </td>
                                        <td>
                                           <input id="input-nama-pekerjaan<?php echo $i;?>" name="nama_pekerjaan[]" readonly="readonly" class="form-control detail  "  style="cursor:pointer !important;width:300px;" value="<?php echo $row->nama_pekerjaan;?>" <?php echo $buttonDisabled;?>>
                                        </td>
                                        <td>
                                           <input id="input-qty<?php echo $i;?>"  name="qty[]"  readonly="readonly" class="form-control detail" style="width:100px;text-align:right;" value="<?php echo $row->quantity;?>" <?php echo $buttonDisabled;?>>
                                        </td>
                                        <td>
                                           <input id="input-satuan<?php echo $i;?>"  name="satuan[]" readonly="readonly" class="form-control detail" style="cursor:pointer !important;width:50;" value="<?php echo $row->satuan;?>" >
                                        </td>
                                        <td>
                                           <input id="input-harga<?php echo $i;?>"  name="harga[]"  readonly="readonly" class="form-control detail currency2  " style="width:150px;text-align:right;" value="<?php echo $row->harga; ?>" <?php echo $buttonDisabled;?>>
                                        </td>
                                         <td>
                                           <input id="input-total<?php echo $i;?>"  name="total[]" readonly="readonly" class="form-control detail currency2  total<?php echo $i;?>" style="width:150px;text-align:right;" value="<?php echo $row->harga_total;?>" >
                                        </td>          
                                    </tr>
                                    <?php
                                    $i++;
                                    }
                                    ?>
                                        <script>
                                            $(document).ready(function() {
                                              $("#input-tanggal-mulai").change();
                                              loadDelimiter();
                                            });
                                        </script>
                                    <?php
                                }else{
                                ?>
                                    <tr id="0">
                                        <td align="center" valign="center" style="width:30px;">
                                            <input type="checkbox"class="detail" id="chk-box0" />
                                        </td>
                                        <td>
                                            <input id="input-activity0"  readonly="readonly"name="activity[]"  class="form-control detail activity" style="cursor:pointer !important;width:150px;text-align:center;" >
                                            <input type="hidden" id="hid-activity0"  name="hid_activity[]"  class="form-control" style="width:150px;" >
                                   
                                        </td>
                                        <td>
                                           <input id="input-nama-pekerjaan0" name="nama_pekerjaan[]" readonly="readonly" class="form-control detail  "  style="cursor:pointer !important;width:300px;" >
                                        </td>
                                        <td>
                                           <input id="input-qty0" readonly="readonly" name="qty[]"  class="form-control detail" style="cursor:pointer !important;width:100px;text-align:right;" >
                                        </td>
                                        <td>
                                           <input id="input-satuan0"  name="satuan[]" readonly="readonly" class="form-control detail" style="cursor:pointer !important;width:50px;" >
                                        </td>
                                        <td>
                                           <input id="input-harga0"  name="harga[]" readonly="readonly" class="form-control detail currency2  " style="width:150px;text-align:right;" >
                                        </td>
                                         <td>
                                           <input id="input-total0"  name="total[]" readonly="readonly" class="form-control detail currency2  total0" style="width:150px;text-align:right;" >
                                        </td>          
                                    </tr>
                            <?php } ?>
                        </tbody>
                    </table>

              
                </div>
                <div class="col-xs-12">
                    <p id="jml">Jumlah Baris : <?php echo $i;?></p>
                </div>
                 <div class="row lower-container">

                    <div class="col-sm-2 col-md-4 col-lg-2 col-xs-2">
                    <div class="form-group">
                        <label></label>
                        <div class="input-group custom-search-form">
                            <input  class="form-control" id="input-npk1" name="no_npk1" placeholder="NPK" value="<?php if(isset($no_npk1)){ echo $no_npk1; } ?>">
                            <span class="input-group-btn">
                                <button  id="btn-npk1" class="btn btn-default btn-modal detail" type="button" url="<?php echo site_url('payroll/get_biodata_short'); ?>" label="LIST NPK" attr-required="" attr-coloumn="" attr-table="no_npk#nama" attr-target="list_npk1" attr-param="util_auth=1">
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
                        <label></label>
                        <div class="input-group custom-search-form">
                            <input  class="form-control" id="input-npk2" name="no_npk2" placeholder="NPK" value="<?php if(isset($no_npk2)){ echo $no_npk2; }?>">
                            <span class="input-group-btn">
                                <button id="btn-npk2" class="btn btn-default btn-modal detail" type="button" url="<?php echo site_url('payroll/get_biodata_short'); ?>" label="LIST NPK" attr-required="" attr-coloumn="" attr-table="no_npk#nama" attr-target="list_npk2" attr-param="util_auth=1">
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

<!--              
                <div class="col-lg-8 col-md-6" >
                    <br>
                    <div class="form-inline pembungkus-lokasi" style="float:right;">
                        <div class="form-group">                         
                        <label>Total</label>
                           
                        </div>
                    </div>
                </div> -->
                
            </div>
            <div class="row">
      
                        
                </div>      
            <div class="row">&nbsp;</div>
                 <div class="row">
                <div class="col-lg-9 col-md-8">
                    <!-- <button title="Tambah baris" id="btn-add-row" type="button" class="btn btn-primary btn-sm detail" data-toggle="tooltip" data-placement="top" title="Tambah Baris"  <?php echo $buttonDisabled;?> >
                        <p class="fa fa-plus" style="margin:0 0 0px;"></p>
                    </button> -->
                   
                    <a id='cetak-action'  style="color:white;" title="Cetak ke layar data SPK">
                        <button type="button"  class="btn btn-primary btn-sm" >
                            <p class="fa fa-file-text" style="margin:0 0 0px;"></p>
                        </button>
                    </a>
                    <a id='cetak-action2'  style="color:white;" title="Cetak Kontrak">
                        <button type="button"  class="btn btn-primary btn-sm" >
                           Cetak Kontrak
                        </button>
                    </a>
                   
                    <a href="<?php echo site_url('spk/form_spk');?>" title="Tambah Baru" id="btn-new"  class="btn btn-primary btn-sm">
                    <p class="fa fa-pencil" style="margin:0 0 0px;"></p>
                </a>
                    <!--<button type="button" class="btn btn-primary btn-sm" ><p class="fa fa-print" style="margin:0 0 0px;"></p></button>-->
                    <button id="btn-delete" title="hapus" redirect="<?php echo site_url('spk/form_spk');?>" name="input-spk-id##input-ppk-id" type="button" class="btn btn-danger btn-sm detail" <?php echo $buttonDisabled;?> >
                        <p class="fa fa-trash-o" style="margin:0 0 0px;"></p>
                    </button>
                    <!--<button id="reset" type="reset" class="btn btn-danger" style="width:100px; margin-left:50%;">&nbsp;Reset </button>-->
                    <button title="Simpan" id="btnSimpan" act="input-persen-retensi#input-lama-retensi#input-site-id#input-spk-id" type="button" class="btn btn-primary btn-sm detail"  <?php echo $buttonDisabled;?>  >
                        <p class="fa fa-save" style="margin:0 0 0px;"></p>
                    </button>
                </div>
                <div class="col-lg-3 col-md-4" style="text-align:right;">
                     <div class="form-inline">
                    <button id="btn-remove-row" type="button" class="btn btn-danger btn-sm detail" style="background-color:#dd4b39;" head="input-spk-id#input-ppk-id" name="input-activity"  <?php echo $buttonDisabled;?> >Hapus Detail </button>
                    <!-- <button id="btn-remove-row-all" type="button" class="btn btn-danger btn-sm detail" style="background-color:#cb2027;" name="input-spk-id#null#null" <?php echo $buttonDisabled; ?>>Hapus Detail Keseluruhan </button> -->
                    <button id="btnBatal" name="urlBatal#input-spk-id#" type="button" class="btn btn-warning btn-sm" style="background-color:#C26304;">Batal Simpan</button>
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

