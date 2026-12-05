<?php
$now = date('d/m/Y'); 
$i=1;
$headDisabled="";
if (isset($countDetail) > 0){
    $headDisabled="disabled";
}
$buttonDisabled="";
if (isset($status) && $status == '2'){
    $buttonDisabled="disabled";
}

if (isset($bulan)){
if ($bulan =='01'){
    $str_bulan='Januari';
}else if ($bulan =='02'){
    $str_bulan='Februari';
}else if ($bulan =='03'){
    $str_bulan='Maret';
}else if ($bulan =='04'){
    $str_bulan='April';
}else if ($bulan =='05'){
    $str_bulan='Mei';
}else if ($bulan =='06'){
    $str_bulan='Juni';
}else if ($bulan =='07'){
    $str_bulan='Juli';
}else if ($bulan =='08'){
    $str_bulan='Agustus';
}else if ($bulan =='09'){
    $str_bulan='September';
}else if ($bulan =='10'){
    $str_bulan='Oktober';
}else if ($bulan =='11'){
    $str_bulan='November';
}else if ($bulan =='12'){
    $str_bulan='Desember';
} 
}
?>

<style type="text/css">
    div.dataTables_wrapper { min-height: 300px; }
</style>
<script type="text/javascript" src="<?php echo base_url();?>js/crud.js"></script>
<script type="text/javascript" src="<?php echo base_url();?>js/popup_accounting.js"></script>
<script type="text/javascript" src="<?php echo base_url();?>js/jurnal.js"></script>

<h1 class="page-header">Jurnal Adjustment Audit</h1>
<h5><a href="<?php echo site_url('accounting/jurnal_adj_audit');?>">accounting</a> / Jurnal Adjustment Audit</h5>
<div class="panel panel-default">
    <div class="panel-heading">
       <div class="row">
            <div class="col-md-12">
                <div class="form-inline">
                    <center>
                        <label style="font-size:24px;" class='title'>Jurnal Adjustment Audit</label>
                        <div class="form-group">
                             <div id="blok-key" class="col-md-2" <?php if (isset($status) && $status == '2'){echo trim("style='display:block;'");}else{echo trim("style='display:none;'");}?>>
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
            <form role="form" method="POST" class="form-submit" action="<?php echo site_url('accounting/jm_post'); ?>" sync="-1">
                <input type="hidden" id="jenis_jm" value="JA">
                <input type="hidden" value="<?php if (isset($no_jurnal)){echo trim('edit');}else{echo 'insert';}?>" id="aksi" name="aksi">
                <input id="input-user-id" style="display:none;" value="<?php echo $this->session->userdata['logged_in']['iduser']; ?>">
                <input id="input-month-id" style="display:none;" name="bulan" value="<?php if(isset($bulan)){ echo $bulan;} ?>">
                <input id="input-year-id" style="display:none;" name="tahun" value="<?php if(isset($tahun)){ echo $tahun;} ?>">
                <input type="hidden" id="urlGen" value="<?php echo site_url("accounting/get_last_jurnal"); ?>">
                <input type="hidden" id="flag" value="<?php if (isset($status)){echo trim($status);}else{echo "1";}?>">
                <input type="hidden" id="urlBatal" value="<?php echo site_url("accounting/update_flag_jm"); ?>">
                <input type="hidden" id="urlDelete" value="<?php echo site_url("accounting/jm_delete_detail"); ?>">
                <input type="hidden" id="selectedRow" value="">
                <input type="hidden" id="urlCetak" value="<?php echo site_url("accounting/cetak_jm"); ?>">              
                <input type="hidden" id="urlDeleteHeading" value="<?php echo site_url("accounting/delete_jm"); ?>">   
                <input type="hidden" id="urlTemplate" value="<?php echo site_url("accounting/list_jurnal_template"); ?>">  
                <input type="hidden" id="urlRefjurnal" value="<?php echo site_url("accounting/list_detail_jurnal_memorial"); ?>">  
                <input type="hidden" id="urlInventory" value="<?php echo site_url("inventory/get_list_ttg/3"); ?>">  
                <input type="hidden" id="urlPayroll" value="<?php echo site_url("payroll/get_list_ba"); ?>">  
                <input type="hidden" id="urlProses" value="<?php echo site_url("accounting/get_list_ba"); ?>">  
                <input type="text" id="urlPerkiraan"  style="display:none;" value="<?php echo site_url("accounting/list_perkiraan"); ?>"/>
                <input type="text" id="urlAktivitas"  style="display:none;" value="<?php echo site_url("accounting/list_aktivitas"); ?>"/>
                <input type="text" id="urlJurnal"  style="display:none;" value="<?php echo site_url("accounting/load_jurnal_otomatis"); ?>"/>
                <input type="hidden" id="urlBlok" value="<?php echo site_url("landclear/list_master_blok"); ?>">
                <input type="hidden" id="urlPosting" value="<?php echo site_url("accounting/jm_posting"); ?>">
                <input type="hidden" id="urlPeriode" value="<?php echo site_url("accounting/get_periode_akuntansi"); ?>">
                <input type="hidden" id="urlSpk" value="<?php echo site_url("spk/get_list_bahp_open"); ?>">
                <input type="hidden" id="urlBahpDetail" value="<?php echo site_url("spk/get_bahp_detail/2"); ?>">
                <input type="hidden" id="urlDekAdv" value="<?php echo site_url("accounting/get_list_dekadv_open"); ?>">
                <input type="hidden" id="urlDekAdvDetail" value="<?php echo site_url("accounting/get_deklarasi_adv_detail"); ?>">
                <input type="hidden" id="urlPerjadin2" value="<?php echo site_url("payroll/get_perjadinPost/3"); ?>">
                <input type="hidden" id="urlPerjadinDetail" value="<?php echo site_url("payroll/get_perjadin_for_jm"); ?>"> 
                <input type="hidden" id="urlGajiDetail" value="<?php echo site_url("payroll/load_gaji_detail"); ?>">
              <div class="row">
                    <div class="col-lg-2 col-md-3">
                        <div class="form-group">
                            <label>PT / SITE</label>
                                <div class="input-group custom-search-form">
                                <input class="form-control heading" id="input-site-id"  name="site-id" style="background-color:white !important; " value="<?php if (isset($kode_pt)){echo trim($kode_pt);}?>" <?php echo $headDisabled;?>>
                                <span class="input-group-btn">
                                    <button id="btn-site" class="btn btn-default heading" type="button" url="<?php echo site_url("payroll/getSiteList"); ?>" <?php echo $headDisabled;?>>
                                        <i class="fa fa-chevron-down"></i>
                                    </button>
                                </span>
                            </div>
                        </div>
                    </div>
                     <div class="col-lg-4 col-md-9">
                    <div class="form-group">
                        <label>&nbsp</label>
                            <input class="form-control" readonly="readonly" id="input-site-name" style=" cursor:none !important; background-color:white !important;" value="<?php if (isset($nama_pt)){echo trim($nama_pt);}?>">
                    </div>
                </div>
                    <div class="col-lg-6 col-md-12"><br>
                        <div class="pembungkus" style="padding:5px;">
                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-inline pembungkus-lokasi" style="float:left;">
                                
                                    <label>Lokasi : </label>
                                    <div class="form-group">
                                    <label class="radio-inline">
                                            <input type="radio" name="optionLokasi" class="heading" id="optionLokasi1" value="1" <?php if ($this->session->userdata['logged_in']['ho_site'] == '1') { echo "checked";}?> disabled>HO
                                        </label>
                                        <label class="radio-inline">
                                            <input type="radio" name="optionLokasi" class="heading" id="optionLokasi2" value="2" <?php if ($this->session->userdata['logged_in']['ho_site'] == '2') { echo "checked";}?>  disabled>SITE
                                        </label>

                                    </div>
                                  
                                </div>
                            </div>
                        </div>
                    </div>
                    </div>
                </div>  
                <div class="row">
                    <div class="col-lg-2 col-md-3" >
                        <div class="form-group">
                            <label>Tanggal</label>
                                <input class="form-control date heading"  id="input-tanggal" style="background-color:white !important;" name="tanggal" value="<?php if (isset($tanggal)){echo trim($tanggal);}else{echo date('d/m/Y');}?>" <?php echo $buttonDisabled;?> >
                        </div>
                    </div>
                     <div class="col-md-2" >
                        <div class="form-group">
                            <label>Tahun Adjustment</label>
                               <div class="input-group custom-search-form">  
                                       <input class="form-control heading" id="input-tahun"  name="tahun_adj" style="background-color:white !important;" value="<?php if (isset($tahun_adj)){echo trim($tahun_adj);}?>"  <?php echo $headDisabled;?>>                    
                                        <span class="input-group-btn" >
                                            <button id="btn-tahun" class="btn btn-default" attr-type="adj" type="button" <?php echo $headDisabled;?> >
                                                <i class="fa fa-chevron-down"></i>
                                            </button>
                                        </span>
                                </div>   
                        </div>
                     </div>
                    <div class="col-md-4">
                        <div class="form-group">
                            <label>No. Jurnal</label>
                                <br><input class="form-control heading"  id="input-jurnal-id" style="background-color:white !important;" name="jurnal_id" value="<?php if (isset($no_jurnal)){echo trim($no_jurnal);}?>"  <?php echo $headDisabled;?> ></td>
                        </div>
                    </div>
                    <div class="col-md-2">
                        <div class="form-group">
                            <label>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</label><br>
                            <button id="btn-proses-id" type="button" class="btn btn-danger btn-sm heading" <?php echo $headDisabled;?>>Proses No</button>
                        </div>
                    </div><br>                           
                </div>
                <!--<div class="row">
                        <div class="col-md-2">
                            <div class="form-group">                                 
                                <label>Bagian</label>
                                <div class="input-group custom-search-form">    
                                        <input class="form-control site heading" readonly="readonly" id="input-dept-id" style=" cursor:pointer !important; background-color:white !important;" url="<?php echo site_url("accounting/list_dept"); ?>" name="bagian" value="<?php if (isset($dept)){echo trim($dept);}?>"  <?php echo $headDisabled;?> ></td>
                                       <span class="input-group-btn">
                                       <button id="btn-dept" class="btn btn-default heading" type="button" url="<?php echo site_url("accounting/list_dept"); ?>" <?php echo $headDisabled;?>> 
                                            <i class="fa fa-chevron-down"></i>
                                        </button>
                                    </span>
                                </div>
                            </div>
                        </div>
                         <div class="col-xs-2">
                            <div class="form-group" >
                                <label>&nbsp</label>
                                    <input class="form-control" readonly="readonly" id="input-dept-name" style=" cursor:none !important; background-color:white !important;" value="<?php if (isset($nama_dept)){echo trim($nama_dept);}?>">
                            </div>  
                        </div>  
                        <div class="col-md-2" >
                            <div class="form-group" style="display:none;">
                            <label>ID Posting</label>
                                <input class="form-control  heading"  id="input-id-posting" readonly="readonly"  name="id_posting" value="<?php if (isset($id_posting)){echo trim($id_posting);}else{echo $this->session->userdata['logged_in']['npk'];}?>" <?php echo $buttonDisabled;?> >
                        </div>
                    </div>

                </div>-->  
                <div class="row">
                        <?php
                            if($this->session->userdata['logged_in']['ho_site'] == '1') {
                                $show = '';
                            } else {
                                $show = 'style="display:none"';
                            }
                        ?>
                        <div class="col-lg-1 col-md-2" <?php echo $show ?>>
                            <div class="form-group">
                                <label>Modul</label>
                                <div class="input-group custom-search-form">
                                <input class="form-control site heading" readonly="readonly" id="input-modul-id" style=" cursor:pointer !important; background-color:white !important;" url="<?php echo site_url("accounting/list_modul"); ?>" name="modul" value="<?php if (isset($modul)){echo trim($modul);}?>"  <?php echo $headDisabled;?> ></td>
                                <span class="input-group-btn">
                                    <button id="btn-modul" class="btn btn-default heading" type="button" url="<?php echo site_url("accounting/list_modul/t"); ?>" <?php echo $headDisabled;?>>
                                        <i class="fa fa-chevron-down"></i>
                                    </button>
                                </span>
                            </div>    
                            </div>
                        </div>
                        <div class="col-lg-2 col-md-2" <?php echo $show ?>>
                            <div class="form-group">
                                <label>&nbsp;</label>
                                <input class="form-control" readonly="readonly" id="input-modul-name" style=" cursor:none !important; background-color:white !important;" value="<?php if (isset($nama_modul)){echo trim($nama_modul);}?>">
                            </div>
                        </div>
                        <div class="col-lg-3 col-md-4" >
                            <div class="form-group">
                                <label>No.ref</label>
                                <input class="form-control  heading"  id="input-noref" style="background-color:white !important;" name="noref" jm="1" value="<?php if (isset($noref)){echo trim($noref);}?>" <?php echo $buttonDisabled;?> >
                            </div>
                        </div>
                        <div class="col-md-1">
                            <div class="form-group">                                 
                                <label>Bagian</label>
                                <div class="input-group custom-search-form">    
                                        <input class="form-control site heading" readonly="readonly" id="input-dept-id" style=" cursor:pointer !important; background-color:white !important;" url="<?php echo site_url("accounting/list_dept"); ?>" name="bagian" value="<?php if (isset($dept)){echo trim($dept);}?>"  <?php echo $headDisabled;?> ></td>
                                       <span class="input-group-btn">
                                       <button id="btn-dept" class="btn btn-default heading" type="button" url="<?php echo site_url("accounting/list_dept"); ?>" <?php echo $headDisabled;?>> 
                                            <i class="fa fa-chevron-down"></i>
                                        </button>
                                    </span>
                                </div>
                            </div>
                        </div>
                         <div class="col-xs-2">
                            <div class="form-group" >
                                <label>&nbsp</label>
                                    <input class="form-control" readonly="readonly" id="input-dept-name" style=" cursor:none !important; background-color:white !important;" value="<?php if (isset($nama_dept)){echo trim($nama_dept);}?>">
                            </div>  
                        </div>
                        <div class="col-md-2" >
                            <div class="form-group">
                                <label>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</label><br>
                                <button id="btn-proses" type="button" class="btn btn-success btn-sm heading"  <?php echo $buttonDisabled;?> >Proses </button>
                            </div>
                        </div>
                        <div class="col-md-2" style="display:none;">
                            <div class="form-group">
                                <label>Tgl Posting</label>
                                <input class="form-control date heading"  id="input-date-posting" readonly="readonly"  name="tgl_posting" value="<?php if (isset($tgl_posting)){echo trim($tgl_posting);}else{echo $now;}?>" <?php echo $buttonDisabled;?> >
                            </div>
                        </div>
                </div> 
                <div class="row" style="margin-left: -20px;">
                    <div class="col-md-10" >
                        <div class="col-md-12" >
                            <div class="form-group">
                                <label>Keterangan</label>
                                    <textarea class="form-control  detail"  id="input-keterangan" style="background-color:white !important;height:65px;" name="keterangan" <?php echo $buttonDisabled;?>><?php if (isset($keterangan)){echo trim($keterangan);}?> </textarea> 
                            </div>
                        </div>

                    </div>
                </div>

<!--                 <div class="col-xs-4">
                    <div class="form-group">
                        <label>&nbsp</label>
                        <input type="hidden" id="total"  name="grand_total" readonly="readonly" class="form-control " style="text-align:right; height:50px;cursor:text !important; background-color:white !important;" value="<?php if(isset($total)){ echo $total; }else{ echo '0'; }?>">
                        <input type="hidden" id="last_total"  name="last_total" readonly="readonly" class="form-control " style="text-align:right; height:50px;cursor:text !important; background-color:white !important;" value="<?php if(isset($total)){ echo $total; }else{ echo '0'; }?>">
                    </div>
                </div>     -->            

             
                <div class="row">&nbsp;</div>
                  <div class="col-xs-12" style="margin-left:-14px;">
                     <div class="backdrop2"></div><div class="modals2"><img src="<?php echo base_url();?>/img/loading.gif" alt="" title="" /></div>
                     <table id="fixed-table" class="table table-bordered table-hover"  style="margin-bottom:-5px;">
                       <thead>
                            <tr>
                                <th style="width:10px;">
                                    <input type="checkbox" id="check-all" class='detail' <?php echo $buttonDisabled;?>/>
                                </th>   
                                <th></th>                        
                                <th>Lokasi</th>
                                <th>TM</th>
                                <th>Account</th>
                                <th>Aktivitas </th>
                                <th>Keterangan</th>
                                <th>D/K</th>
                                <th>Debit</th>
                                <th>Kredit</th>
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
                                        }else if(trim($row->tm) == '' or trim($row->tm) == '-'){
                                             $tm ='';   
                                        }else{
                                            $tm = 'TM '.$row->tm;
                                        }
                                    
                                    ?>
                                    <tr id="<?php echo $i;?>">
                                        <td class="bottom">
                                            <input id="chk-box<?php echo $i;?>" type="checkbox" class="detail" <?php echo $buttonDisabled;?>/>
                                        </td>
                                        <td> 
                                            <button id="btn-sync<?php echo $i;?>" type="button" class="btn btn-sync btn-sm detail" value="0" <?php if ($row->flagdetail == '2'){echo trim('disabled="disabled" style="background-color:#009900"');}?>>
                                                <p id="sync<?php echo $i;?>" class="fa  fa-rotate-right" style="margin:0 0 0px;<?php echo $sync;?>"  <?php if ($row->flagdetail =='2'){echo trim('disabled="disabled"');}?>></p>
                                                <p id="de-sync<?php echo $i;?>" class="fa  fa-refresh" style="margin:0 0 0px;<?php echo $de_sync;?>" ></p>
                                            </button>
                                        </td>
                                       
                                        <td>
                                        <div class="input-group custom-search-form">
                                                <input id="input-lokasi<?php echo $i;?>" readonly="readonly"  name="lokasi[]"   class="form-control detail notempty" style="cursor:pointer !important;width:100px;text-align:center;" value="<?php echo $row->kode_lokasi;?>" <?php echo $buttonDisabled;?>>
                                                <span class="input-group-btn">
                                                    <button id="btn-lokasi" class="btn btn-default detail" type="button" <?php echo $buttonDisabled;?>>
                                                        <i class="fa fa-chevron-down"></i>
                                                    </button>
                                                </span>
                                            </div>
                                        </td>
                                         <td>
                                           <input id="input-tm<?php echo $i;?>" readonly="readonly" name="tm[]"  class="form-control detail" style="cursor:pointer !important;width:70px;" value="<?php echo trim($tm);?>" <?php echo $buttonDisabled;?>>
                                        </td>
                                        <td>
                                           <div class="input-group custom-search-form">
                                                <input id="input-account<?php echo $i;?>" readonly="readonly" name="account[]"  class="form-control detail account notempty" style="cursor:pointer !important;width:150px;text-align:center;" value="<?php echo $row->kode_perkiraan;?>" <?php echo $buttonDisabled;?>>
                                                <input type="hidden" id="hid-account<?php echo $i;?>"  name="hid_account[]"  class="form-control" style="width:150px;" value="<?php echo $row->kode_perkiraan;?>">
                                                <span class="input-group-btn">
                                                    <button id="btn-account" class="btn btn-default detail" type="button" <?php echo $buttonDisabled;?>>
                                                        <i class="fa fa-chevron-down"></i>
                                                    </button>
                                                </span>
                                            </div>                                   
                                        </td>
                                        <td>
                                           <div class="input-group custom-search-form">
                                                <input id="input-kode-aktv<?php echo $i;?>" readonly="readonly" name="aktivitas[]"  class="form-control detail activity notempty"  style="cursor:pointer !important;width:150px;text-align:center;" value="<?php echo $row->kode_activity;?>" <?php echo $buttonDisabled;?>>
                                                <span class="input-group-btn">
                                                    <button id="btn-kode-aktv0" class="btn btn-default detail" type="button" <?php echo $buttonDisabled;?>>
                                                        <i class="fa fa-chevron-down"></i>
                                                    </button>
                                                </span>
                                            </div>
                                        </td>
                                        <td>
                                           <input id="input-desc<?php echo $i;?>" readonly="readonly" name="desc[]"  class="form-control detail" style="cursor:pointer !important;width:500px;" value="<?php echo trim($row->nama_perkiraan);?>">
                                        </td>
                                        <td>
                                           <input id="input-sts<?php echo $i;?>"  name="sts[]"  class="form-control detail" style="cursor:pointer !important;width:75px;" value="<?php echo $row->status;?>" <?php echo $buttonDisabled;?>>
                                        </td>
                                        <td>
                                           <input id="input-debit<?php echo $i;?>"  name="debit[]"  class="form-control detail number currency " style="width:150px;text-align:right;" value="<?php echo $row->jumlah_debet;?>" <?php echo $buttonDisabled;?>>
                                        </td>
                                         <td>
                                           <input id="input-kredit<?php echo $i;?>"  name="kredit[]"  class="form-control detail number currency " style="width:150px;text-align:right;" value="<?php echo $row->jumlah_kredit;?>" <?php echo $buttonDisabled;?>>
                                            <input type="hidden" id="bulan_tanam<?php echo $i;?>" readonly="readonly" name="bulan_tanam[]"  class="form-control detail" style="cursor:pointer !important;width:50px;" value="<?php echo trim($row->bulan_tanam);?>" <?php echo $buttonDisabled;?>>
                                           <input type="hidden" id="tahun_tanam<?php echo $i;?>" readonly="readonly" name="tahun_tanam[]"  class="form-control detail" style="cursor:pointer !important;width:50px;" value="<?php echo trim($row->tahun_tanam);?>" <?php echo $buttonDisabled;?>>
                                           <input type="hidden" id="periode_panen<?php echo $i;?>" readonly="readonly" name="periode_panen[]"  class="form-control detail" style="cursor:pointer !important;width:50px;" value="<?php echo trim($row->periode_panen);?>" <?php echo $buttonDisabled;?>>
                                        </td>
          
                                    </tr>
                                    <?php
                                    $i++;
                                    }
                                }else{
                                ?>
                                    <tr id="0">
                                        <td class="bottom">
                                            <input id="chk-box0" type="checkbox" class="detail" />
                                        </td>
                                        <td> 
                                            <button id="btn-sync0" type="button" class="btn btn-sync btn-sm detail" value="0"  <?php echo $buttonDisabled;?>>
                                                <p id="sync0" class="fa  fa-rotate-right" style="margin:0 0 0px;"></p>
                                                <p id="de-sync0" class="fa  fa-refresh" style="margin:0 0 0px;display:none;" ></p>
                                            </button>
                                        </td>
                                       
                                        <td>
                                             <div class="input-group custom-search-form">
                                                <input id="input-lokasi0"  name="lokasi[]"  readonly="readonly" class="form-control detail notempty" style="cursor:pointer !important;width:100px;text-align:center;"  <?php echo $buttonDisabled;?>>                       
                                                <span class="input-group-btn">
                                                    <button id="btn-lokasi0" class="btn btn-default detail" type="button" <?php echo $buttonDisabled;?>>
                                                        <i class="fa fa-chevron-down"></i>
                                                    </button>
                                                </span>
                                            </div>
                                        </td>
                                         <td>
                                           <input id="input-tm0" readonly="readonly" name="tm[]"  class="form-control detail" style="cursor:pointer !important;width:70px;" value="" <?php echo $buttonDisabled;?>>
                                        </td>
                                        <td>
                                           <div class="input-group custom-search-form">
                                                <input id="input-account0"  name="account[]" readonly="readonly" class="form-control detail  account notempty" style="cursor:pointer !important;width:150px;text-align:center;" <?php echo $buttonDisabled;?>>
                                                <input type="hidden" id="hid-account0"  name="hid_account[]"  class="form-control" style="width:150px;" >
                    
                                                <span class="input-group-btn">
                                                    <button id="btn-account0" class="btn btn-default detail" type="button" <?php echo $buttonDisabled;?>>
                                                        <i class="fa fa-chevron-down"></i>
                                                    </button>
                                                </span>
                                            </div>                                   
                                        </td>
                                        <td>
                                           <div class="input-group custom-search-form">
                                                <input id="input-kode-aktv0" name="aktivitas[]" readonly="readonly" class="form-control detail  activity notempty"  style="cursor:pointer !important;width:150px;text-align:center;" <?php echo $buttonDisabled;?>>
                                                <span class="input-group-btn">
                                                    <button id="btn-kode-aktv0" class="btn btn-default detail" type="button" <?php echo $buttonDisabled;?>>
                                                        <i class="fa fa-chevron-down"></i>
                                                    </button>
                                                </span>
                                            </div>                                        </td>
                                        <td>
                                           <input id="input-desc0" readonly="readonly" name="desc[]"  class="form-control detail" style="cursor:pointer !important;width:500px;" <?php echo $buttonDisabled;?>>
                                        </td>
                                        <td>
                                           <input id="input-sts0"  name="sts[]"  class="form-control detail" style="cursor:pointer !important;width:75px;"  <?php echo $buttonDisabled;?>>
                                        </td>
                                        <td>
                                           <input id="input-debit0"  name="debit[]"  class="form-control detail number currency " style="width:150px;text-align:right;" <?php echo $buttonDisabled;?>>
                                        </td>
                                        <td>
                                           <input id="input-kredit0"  name="kredit[]"  class="form-control detail number currency " style="width:150px;text-align:right;" <?php echo $buttonDisabled;?>>
                                             <input type="hidden" id="bulan_tanam0" readonly="readonly" name="bulan_tanam[]"  class="form-control detail" style="cursor:pointer !important;width:50px;" value="" <?php echo $buttonDisabled;?>>
                                           <input type="hidden" id="tahun_tanam0" readonly="readonly" name="tahun_tanam[]"  class="form-control detail" style="cursor:pointer !important;width:50px;" value="" <?php echo $buttonDisabled;?>>
                                           <input type="hidden" id="periode_panen0" readonly="readonly" name="periode_panen[]"  class="form-control detail" style="cursor:pointer !important;width:50px;" value="" <?php echo $buttonDisabled;?>>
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
                        <div class="col-md-5" >
                            <div class="form-group">
                                <div class="form-inline pembungkus-lokasi" style="float:left;">
                                <label>Selisih</label>
                                    <input class="form-control currency heading" style="width:150px;text-align:right;" id="selisih" name="selisih" value="<?php if (isset($selisih)){echo trim($selisih);}?>" readonly="readonly">
                                </div>
                            </div>
                        </div>
                        <div class="col-md-7" style="padding-right:45px;" >
                            <div class="form-inline pembungkus-lokasi" style="float:right;">
                                <div class="form-group">                         
                                <label>Total</label>
                                    <input class="form-control currency heading"  id="totalDebit" readonly="readonly"  style="width:150px;text-align:right;margin-right:25px;" name="totalDebit" value="<?php if (isset($totalDebit)){echo trim($totalDebit);}?>" readonly="readonly" >
                                    <input class="form-control currency heading"  id="totalKredit" readonly="readonly"  style="width:150px;text-align:right;" name="totalKredit" value="<?php if (isset($totalKredit)){echo trim($totalKredit);}?>" readonly="readonly" >
                                </div>
                            </div>
                        </div>
                </div>  
            <div class="row">&nbsp;</div>
            <div class="row">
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
                        <label>Disetujui,,</label>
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
                        <label>Dibuat oleh,,</label>
                        <div class="input-group custom-search-form">
                            <input readonly class="form-control detail" id="input-npk4" name="no_npk4" placeholder="NPK" value="<?php if(isset($kode_npk4)){ echo $kode_npk4; }else{echo  $this->session->userdata['logged_in']['npk']; }?>">
                            <span class="input-group-btn">
                                <button disabledid="btn-npk3" class="btn btn-default btn-modal detail" type="button" url="<?php echo site_url('payroll/get_biodata_short'); ?>" label="LIST NPK" attr-required="" attr-coloumn="" attr-table="no_npk#nama" attr-target="list_npk3" attr-param="util_auth=1">
                                    <i class="fa fa-chevron-down"></i>
                                </button>
                            </span>
                        </div>
                        <div class="form-group">
                            <label>&nbsp;</label>
                            <input class="form-control" id="nama_npk3" name="nama_npk3" value="<?php if(isset($nama_npk4)){ echo $nama_npk4; }else{echo  $this->session->userdata['logged_in']['nama']; }?>" placeholder="Nama" readonly="readonly">
                        </div>
                    </div>
                </div> 
            </div>
            <div class="row">&nbsp;</div>   
            <div class="row">&nbsp;</div>
                 <div class="row">
                <div class="col-lg-4 col-md-12">
                    <button title="Tambah baris" id="btn-add-row" type="button" class="btn btn-primary btn-sm detail" data-toggle="tooltip" data-placement="top" title="Tambah Baris"  <?php echo $buttonDisabled;?> >
                        <p class="fa fa-plus" style="margin:0 0 0px;"></p>
                    </button>
                   
                    <a id='cetak-action'  style="color:white;" title="Cetak ke layar data PP">
                        <button type="button"  class="btn btn-primary btn-sm" >
                            <p class="fa fa-file-text" style="margin:0 0 0px;"></p>
                        </button>
                    </a>
                    <a id='cetak-action'  style="color:white;" title="Cetak ke layar data PP">
                        <button type="button"  class="btn btn-primary btn-sm" >
                            <p class="fa fa-file-text" style="margin:0 0 0px;"></p>
                        </button>
                    </a>
                   
                    <a href="<?php echo site_url('accounting/form_jurnal_memorial');?>" title="Tambah Baru" id="btn-new"  class="btn btn-primary btn-sm">
                    <p class="fa fa-pencil" style="margin:0 0 0px;"></p>
                </a>
                    <!--<button type="button" class="btn btn-primary btn-sm" ><p class="fa fa-print" style="margin:0 0 0px;"></p></button>-->
                    <button id="btn-delete" title="hapus" redirect="<?php echo site_url('accounting/form_jurnal_memorial');?>" name="input-jurnal-id##noref" type="button" class="btn btn-danger btn-sm detail" <?php echo $buttonDisabled;?> >
                        <p class="fa fa-trash-o" style="margin:0 0 0px;"></p>
                    </button>
                    <!--<button id="reset" type="reset" class="btn btn-danger" style="width:100px; margin-left:50%;">&nbsp;Reset </button>-->
                    <button title="Simpan" id="btnSimpan" type="button" act="balance" class="btn btn-primary btn-sm detail"  act="input-site-id#input-jurnal-id" <?php echo $buttonDisabled;?>  >
                        <p class="fa fa-save" style="margin:0 0 0px;"></p>
                    </button>
                </div>
                <div class="col-lg-8 col-md-12">
                     <div class="form-inline">
                    <button id="btn-remove-row" type="button" class="btn btn-danger btn-sm detail" style="background-color:#dd4b39;" head="input-jurnal-id" name="input-account"  <?php echo $buttonDisabled;?> >Hapus Detail </button>
                    
                    <button id="btnBatal" name="urlBatal#input-jurnal-id#" type="button" class="btn btn-warning btn-sm" style="background-color:#C26304;">Batal Simpan</button>
                    <!-- <button id="btnPosting" name="urlPosting" type="button" class="btn btn-danger btn-sm" >Posting</button> -->
                    <!-- <button id="btnPostingSeluruh" name="urlPostingSeluruh" type="button" class="btn btn-primary btn-sm" >Posting s/d Tanggal</button>
                    <input class="form-control date heading"  id="tanggalPosting" style="background-color:white !important;" name="sampaiTanggal" value="<?php echo $now;?>" > -->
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

