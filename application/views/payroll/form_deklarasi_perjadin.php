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
<script type="text/javascript" src="<?php echo base_url();?>js/popup_payroll.js"></script>
<script type="text/javascript" src="<?php echo base_url();?>js/deklarasi.js"></script>

<h1 class="page-header">Deklarasi Perjalanan Dinas</h1>
 <h5><a href="<?php echo site_url('payroll/perjadin');?>">payroll</a> / Deklarasi Perjalanan Dinas</h5>
<div class="panel panel-default">
    <div class="panel-heading">
       <div class="row">
            <div class="col-md-12">
                <div class="form-inline">
                    <center>
                        <label style="font-size:24px;"><h2 class='title'>Deklarasi Perjalanan Dinas</h2></label>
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
            <form role="form" method="POST" class="form-submit" action="<?php echo site_url('payroll/deklarasi_post'); ?>" sync="-1">
                <input type="hidden" value="<?php if (isset($no_ttg)){echo trim('edit');}else{echo 'insert';}?>" id="aksi" name="aksi">
                <input id="input-user-id" style="display:none;" value="<?php echo $this->session->userdata['logged_in']['iduser']; ?>">
                <input id="input-month-id" style="display:none;" value="<?php echo date("m"); ?>">
                <input id="input-year-id" style="display:none;" value="<?php echo  date("Y"); ?>">
                <input type="hidden" id="urlGen" value="<?php echo site_url("payroll/get_last_deklarasi"); ?>">
                <input type="hidden" id="flag" value="<?php if (isset($status)){echo trim($status);}else{echo "1";}?>">
                <input type="hidden" id="urlBatal" value="<?php echo site_url("payroll/update_flag_deklarasi"); ?>">
                <input type="hidden" id="urlDelete" value="<?php echo site_url("payroll/deklarasi_delete_detail"); ?>">
                <input type="hidden" id="selectedRow" value="">
                <input type="hidden" id="urlCetak" value="<?php echo site_url("payroll/cetak_perjadin"); ?>">              
                <input type="hidden" id="urlDeleteHeading" value="<?php echo site_url("payroll/delete_deklarasi"); ?>">
                <input type="hidden" id="urlKode" value="<?php echo site_url("payroll/list_kodedl"); ?>"> 
                <input type="hidden" id="urlItemPerjadin" value="<?php echo site_url("payroll/list_keterangan_perjadin"); ?>">   
                <input type="hidden" id="urlSatuan" value="<?php echo site_url("payroll/list_satuan_perjadin"); ?>"> 
                <input type="hidden" id="urlLoadPerjadin" value="<?php echo site_url("payroll/get_detail_perjadin"); ?>">   
                <div class="row">
                    <div class="col-lg-2 col-md-3">
                        <label>PT / SITE</label>
                        <div class="input-group custom-search-form">
                            <input class="form-control heading" id="input-site-id"  name="site-id" style="background-color:white !important;" value="<?php if (isset($kode_pt)){echo trim($kode_pt);}?>" <?php echo $headDisabled;?>>
                            <span class="input-group-btn">
                                <button id="btn-site" class="btn btn-default heading" type="button" url="<?php echo site_url("payroll/getSiteList"); ?>" <?php echo $headDisabled;?>>
                                    <i class="fa fa-chevron-down"></i>
                                </button>
                            </span>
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
                                     <label>Status : </label>
       

                                    <div class="form-group">
                                        <label class="radio-inline">
                                            <input type="radio" name="optionStatus" class="heading" id="optionStatus2" value="2"  checked>Deklarasi Perjalanan Dinas
                                        </label>

                                    </div>
                                    
                                  
                                </div>
                            </div>
                        </div>
                    </div>
                    </div>
                </div>  
                <div class="row">
               
                        <div class="col-lg-4 col-md-5">
                        <label>No. Pengajuan</label>
                        <div class="input-group custom-search-form">
                            <input class="form-control heading" readonly="readonly" id="no_dl"  name="no_dl" style="background-color:white !important;" value="<?php if (isset($no_dl)){echo trim($no_dl);}?>" <?php echo $headDisabled;?>>
                            <span class="input-group-btn">
                                <button id="btn-perjadin" class="btn btn-default" type="button" url="<?php echo site_url("payroll/get_perjadin"); ?>">
                                    <i class="fa fa-chevron-down"></i>
                                </button>
                            </span>
                        </div>
                    </div>
                         
                         <div class="col-lg-2 col-md-3" >
                            <div class="form-group">
                                <label>Tanggal</label>
                                    <input class="form-control date heading"  id="input-tanggal" style="background-color:white !important;" name="tanggal" value="<?php if (isset($tanggal)){echo trim($tanggal);}else{echo $now;}?>" <?php echo $buttonDisabled;?> >
                            </div>
                        </div>
                                            
                </div>
  
                <div class="row">
                    <div class="col-md-4">
                        <div class="form-group">
                            <label>Nomor</label>
                                <input class="form-control heading"  id="no_deklarasi" style="background-color:white !important;" name="no_deklarasi" value="<?php if (isset($no_deklarasi)){echo trim($no_deklarasi);}?>"  <?php echo $headDisabled;?> ></td>
                        </div>
                    </div>
                     <div class="col-md-2">
                        <div class="form-group">
                            <label>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</label><br>
                            <button id="btn-proses-id" type="button" class="btn btn-danger btn-sm heading" <?php echo $headDisabled;?>>Proses No</button>
                        </div>
                     </div> 
                     
                    <div class="col-lg-5 col-md-5" >
                        <label>Periode</label>
                        <div class="input-group ">
                            <input  class="form-control date detail"   id="input-tanggal-mulai"  style="background-color:white !important;" value="<?php if (isset($tgl_mulai)){echo trim($tgl_mulai);}else{echo date('d/m/Y');}?>" name="tgl_mulai" <?php echo $buttonDisabled;?>>
                            <div class="group_separator">s/d</div>
                            <input  class="form-control date detail"  id="input-tanggal-akhir" style="background-color:white !important;" name="tgl_akhir" value="<?php if (isset($tgl_akhir)){echo trim($tgl_akhir);}else{echo date('d/m/Y');}?>"  <?php echo $buttonDisabled;?>>
                            <div class="group_separator">=</div>
                            <input  class="form-control" readonly="readonly" name="hari_kalender" id="hari_kalender" style="display:inline;cursor:none !important; width:50px;background-color:white !important;" value="<?php if (isset($hari_kalender)){echo trim($hari_kalender);}?>">
                            <div class="group_separator">Hari</div>
                        </div>                       
                    </div>
                </div> 
                <div class="row" style="    margin-left: -30px;">
                    <div class="col-lg-7 col-md-6" >
                        <div class="col-md-12" >
                            <div class="col-md-4" >
                                <div class="form-group">
                                  <label>No NPK</label>
                                    <div class="input-group custom-search-form">
                                        <input readonly class="form-control heading" id="input-npk-id"  name="no_npk"  value="<?php if (isset($no_npk)){echo trim($no_npk);}?>" <?php echo $headDisabled;?>>
                                        <span class="input-group-btn">
                                            <button disabled id="btn-npk" class="btn btn-default" type="button" url="<?php echo site_url("payroll/master_biodata"); ?>">
                                                <i class="fa fa-chevron-down"></i>
                                            </button>
                                        </span>
                                    </div>
                                </div>
                            </div>
                             <div class="col-md-8" >
                                <div class="form-group">
                                    <label>&nbsp;</label>
                                        <input class="form-control" readonly="readonly" id="input-npk-name" style=" cursor:none !important; " value="<?php if (isset($nama_karyawan)){echo trim($nama_karyawan);}?>">
                                </div>
                            </div>
                        </div>
                        <div class="col-md-12" >
                            <div class="col-md-4">
                                <div class="form-group">
                                  <label>NPK Atasan</label>
                                    <div class="input-group custom-search-form">
                                        <input readonly class="form-control heading" id="input-npkatasan-id"  name="npk_atasan"  value="<?php if (isset($npk_atasan)){echo trim($npk_atasan);}?>" <?php echo $headDisabled;?>>
                                        <span class="input-group-btn">
                                            <button disabled id="btn-npkatasan" class="btn btn-default" type="button" url="<?php echo site_url("payroll/master_biodata"); ?>">
                                                <i class="fa fa-chevron-down"></i>
                                            </button>
                                        </span>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-8" >
                                <div class="form-group">
                                    <label>&nbsp;</label>
                                        <input class="form-control" readonly="readonly" id="input-npkatasan-name" style=" cursor:none !important;" value="<?php if (isset($nama_atasan)){echo trim($nama_atasan);}?>">
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-5 col-md-6"><br>
                        <div class="pembungkus" style="padding:5px;">
                            <div class="row">
                            <div class="col-md-12" >
                                 <div class="form-inline pembungkus-lokasi" style="float:left;">
                                <div class="form-group" style="margin-bottom:10px">
                                    <label style="width:100px"> T. Plan</label>
                                        : <input class="form-control  currency detail total_plan"  id="input-tplan" style="text-align:right;" name="tplan" value="<?php if (isset($total_plan)){echo $total_plan;}else{echo "0";}?>" readonly >
                                </div>
                            </div>
                            </div>
                            <div class="col-md-12" >
                                 <div class="form-inline pembungkus-lokasi" style="float:left;">
                                <div class="form-group" style="margin-bottom:10px">
                                    <label style="width:100px">T. Real</label>
                                        : <input class="form-control  currency detail total_real"  id="input-treal" style="text-align:right;" name="treal" value="<?php if (isset($total_real)){echo $total_real;}else{echo "0";}?>" readonly>
                                </div>
                            </div>
                            </div>
                            <div class="col-md-12" >
                                 <div class="form-inline pembungkus-lokasi" style="float:left;">
                                <div class="form-group">
                                    <label style="width:100px">T. Sisa</label>
                                        : <input class="form-control  currency detail"  readonly='readonly' id="input-tsisa" style="text-align:right;" name="total_sisa" value="<?php if (isset($total_sisa)){echo $total_sisa;}else{echo "0";}?>" readonly >
                                </div>
                            </div>
                            </div>
                        </div>
                        </div>
                    </div>

                </div>
                <div class="row">
                    <div class="col-md-12" >
                        <div class="form-group">
                            <label>Keterangan Tujuan</label>
                                <input readonly class="form-control heading"  id="input-tujuan"  name="tujuan" value="<?php if (isset($tujuan)){echo trim($tujuan);}?>" <?php echo $headDisabled;?>>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-12" >
                        <div class="form-group">
                            <label>Keterangan Hasil</label>
                                <input class="form-control detail"  id="input-hasil" name="hasil" value="<?php if (isset($hasil)){echo trim($hasil);}?>" <?php echo $buttonDisabled;?>>
                        </div>
                    </div>
                </div>
                     <div class="row">
                        <div class="col-md-12" >
                        <label>Terbilang :</label>
                        <div class="form-group">
                             <input id="input-terbilang-id" name="input-terbilang-id" attr="2" readonly="readonly" class="form-control" style="height:50px;cursor:text !important; background-color:white !important;" value="<?php if(isset($terbilang)){ echo $terbilang.' Rupiah'; }?>">
                        </div>
                    </div>
                </div>
        
                <div class="row">&nbsp;</div>
                  <div class="col-xs-12" style="margin-left:-14px;">
                     <div class="backdrop2"></div><div class="modals2"><img src="<?php echo base_url();?>/img/loading.gif" alt="" title="" /></div>
                     <table id="fixed-table" class="table table-bordered table-hover"  style="margin-bottom:-5px;">
                       <thead>
                            <tr>
                                <th >
                                    <input type="checkbox" id="check-all"/>
                                </th>   
                                <th></th>                        
                                <th>Kode PT</th>
                                <th>ID</th>
                                <th>Keterangan</th>
                                <th>Qty_P</th>
                                <th>Qty_R</th>
                                <th>Satuan</th>
                                <th>Harga_P</th>
                                <th>Harga_R</th>
                                <th>Total_P</th>
                                <th>Total_R</th>
                                <th>Status HC</th>

                            </tr>
                        </thead>
                        <tbody id="tbl-input-row">
                            <?php
                            if (isset($countDetail) and ($countDetail > 0)){ ?>
                                    <script>
                                        $(document).ready(function() {
                                          $("#input-tanggal-mulai").change();
                                          loadDelimiter();
                                        });
                                    </script>
                                <?php
                                $i=0;
                                foreach ($detail as $row) {

                                        if ($row->flagdetail == '2'){
                                            $sync = 'display:none';
                                            $de_sync = '';
                                        }else{
                                            $sync = '';
                                            $de_sync = 'display:none';    
                                        } 
                                        if($row->mflag_hr =='t'){
                                            $checked_hc = 'checked';
                                        }else{
                                             $checked_hc ='';
                                        }
                                    
                                    ?>
                                    <tr id="<?php echo $i;?>">
                                        <td class="bottom">
                                            <input id="chk-box<?php echo $i;?>" type="checkbox" class="detail" />
                                        </td>
                                        <td> 
                                            <button id="btn-sync<?php echo $i;?>" type="button" class="btn btn-sync btn-sm detail" value="0"  <?php if ($row->flagdetail == '2'){echo trim('disabled="disabled" style="background-color:#009900"');}?>>
                                                <p id="sync<?php echo $i;?>" class="fa  fa-rotate-right" style="margin:0 0 0px;<?php echo $sync;?>" <?php if ($row->flagdetail =='2'){echo trim('disabled="disabled"');}?>></p>
                                                <p id="de-sync<?php echo $i;?>" class="fa  fa-refresh" style="margin:0 0 0px;<?php echo $de_sync;?>" ></p>
                                            </button>
                                        </td>
                                         <td>
                                            <div class="input-group custom-search-form">
                                                <input class="form-control heading" id="kode_pt<?php echo $i;?>"  name="kode_pt_dt[]" style="background-color:white !important;width:100px" value="<?php echo $row->kode_pt;?>" <?php echo $headDisabled;?>>
                                                <span class="input-group-btn">
                                                    <button id="btn-site-dt" class="btn btn-default" type="button" url="<?php echo site_url("payroll/getSiteList"); ?>">
                                                        <i class="fa fa-chevron-down"></i>
                                                    </button>
                                                </span>
                                            </div>
                                        </td>
                                       
                                       
                                        <td>                        
                                                                                     
                                            <div class="input-group custom-search-form">
                                                <input id="input-kodedl<?php echo $i;?>" readonly name="kodedl[]"   class="form-control detail notempty" style="cursor:pointer !important;width:50px;"  value="<?php echo $row->kode_kelompok;?>" <?php echo $buttonDisabled;?>>                       
                                                <input type="hidden" id="hid-kodedl<?php echo $i;?>"  name="hid_kodedl[]"  class="form-control" style="width:150px;" value="<?php echo $row->kode_kelompok;?>">
                                                <span class="input-group-btn">
                                                    <button id="btn-kodedl<?php echo $i;?>" class="btn btn-default detail" type="button" <?php echo $buttonDisabled;?>>
                                                        <i class="fa fa-chevron-down"></i>
                                                    </button>
                                                </span>
                                            </div>    
                                        </td>
                                        <td>
                                            <div class="input-group custom-search-form">
                                                <input id="input-item-perjadin<?php echo $i;?>" readonly name="item_perjadin[]"  class="form-control detail  notempty" style="width:200px;" value="<?php echo $row->item;?>" <?php echo $buttonDisabled;?>>                                          
                                                <input type="hidden" id="hid-item-perjadin<?php echo $i;?>"  name="hid_item_perjadin[]"  class="form-control" style="width:150px;" value="<?php echo $row->item;?>" >
                                                <span class="input-group-btn">
                                                    <button id="btn-item-perjadin" class="btn btn-default detail" type="button" <?php echo $buttonDisabled;?>>
                                                        <i class="fa fa-chevron-down"></i>
                                                    </button>
                                                </span>
                                            </div>
                                        </td>
                                        <td>
                                           <input id="input-qtyplan<?php echo $i;?>"  name="qty_plan[]" readonly class="form-control detail" style="width:75px;" <?php echo $buttonDisabled;?> value="<?php echo $row->qty_plan;?>">
                                        </td>
                                        <td>
                                           <input id="input-qtyreal<?php echo $i;?>"  name="qty_real[]"  class="form-control detail" style="width:75px;"  <?php echo $buttonDisabled;?> value="<?php echo $row->qty_real;?>">
                                        </td>
                                        <td>
                                           <div class="input-group custom-search-form">
                                                <input id="input-satuan<?php echo $i;?>" readonly name="satuan[]"  class="form-control detail  notempty" style="width:75px;" <?php echo $buttonDisabled;?> value="<?php echo $row->satuan;?>">                                          
                    
                                                <span class="input-group-btn">
                                                    <button id="btn-satuan<?php echo $i;?>" class="btn btn-default detail" type="button" <?php echo $buttonDisabled;?> value="<?php echo $row->item;?>">
                                                        <i class="fa fa-chevron-down"></i>
                                                    </button>
                                                </span>
                                            </div>
                                        </td>
                                        <td>
                                           <input id="input-hargaplan<?php echo $i;?>"  name="harga_plan[]" readonly  class="form-control detail currency" style="width:100px;" <?php echo $buttonDisabled;?> value="<?php echo $row->harga_plan;?>">
                                        </td>
                                        <td>
                                           <input id="input-hargareal<?php echo $i;?>"  name="harga_real[]"  class="form-control detail currency" style="width:100px;"  <?php echo $buttonDisabled;?> value="<?php echo $row->harga_real;?>">
                                        </td>
                                        <td>
                                           <input id="input-totalplan<?php echo $i;?>"  name="total_plan[]"  readonly='readonly' class="form-control detail currency total<?php echo $i;?>" style="width:100px;" <?php echo $buttonDisabled;?> value="<?php echo $row->jumlah_plan;?>">
                                           <input type="hidden" id="hid-input-totalplan<?php echo $i;?>"  name="hid_total_plan[]"  readonly='readonly' class="form-control detail  " style="width:100px;" <?php echo $buttonDisabled;?> value="<?php echo $row->jumlah_plan;?>">
                                            
                                        </td>
                                        <td>
                                           <input id="input-totalreal<?php echo $i;?>"  name="total_real[]"  readonly='readonly' class="form-control detail currency total2<?php echo $i;?>" style="width:100px;"  <?php echo $buttonDisabled;?> value="<?php echo $row->jumlah_real;?>">
                                           <input type="hidden" id="hid-input-totalreal<?php echo $i;?>"  name="hid_total_real[]"  readonly='readonly' class="form-control detail  " style="width:100px;"  <?php echo $buttonDisabled;?> value="<?php echo $row->jumlah_real;?>">
                                        </td>
                                        <td>
                                           <input id="check-hc<?php echo $i;?>" type="checkbox"  class="detail" <?php echo $buttonDisabled; echo " ".$checked_hc; ?> />
                                            <input id="chck_hc<?php echo $i;?>" name="hc[]" value='<?php echo $row->mflag_hr;?>' style="display:none;"/>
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
                                                <input class="form-control heading" id="kode_pt0"  name="kode_pt_dt[]" style="background-color:white !important;width:100px" value="-" <?php echo $headDisabled;?>>
                                                <span class="input-group-btn">
                                                    <button id="btn-site-dt" class="btn btn-default" type="button" url="<?php echo site_url("payroll/getSiteList"); ?>">
                                                        <i class="fa fa-chevron-down"></i>
                                                    </button>
                                                </span>
                                            </div>
                                        </td>
                                       
                                        <td>                        
                                                                                     
                                            <div class="input-group custom-search-form">
                                                <input id="input-kodedl0"  name="kodedl[]" readonly  class="form-control detail notempty" style="cursor:pointer !important;width:50px;"  <?php echo $buttonDisabled;?> value="-">                       
                                                <input type="hidden" id="hid-kodedl0"  name="hid_kodedl[]"  class="form-control" style="width:150px;" >
                                                <span class="input-group-btn">
                                                    <button disabled id="btn-kodedl0" class="btn btn-default detail" type="button" <?php echo $buttonDisabled;?>>
                                                        <i class="fa fa-chevron-down"></i>
                                                    </button>
                                                </span>
                                            </div>    
                                        </td>
                                        <td>
                                            <div class="input-group custom-search-form">
                                                <input id="input-item-perjadin0" readonly name="item_perjadin[]"  class="form-control detail  notempty" style="width:200px;" <?php echo $buttonDisabled;?> value="-">                                          
                                                <input type="hidden" id="hid-item-perjadin0"  name="hid_item_perjadin[]"  class="form-control" style="width:150px;" >
                                                <span class="input-group-btn">
                                                    <button disabled id="btn-item-perjadin" class="btn btn-default detail" type="button" <?php echo $buttonDisabled;?>>
                                                        <i class="fa fa-chevron-down"></i>
                                                    </button>
                                                </span>
                                            </div>
                                        </td>
                                        <td>
                                           <input id="input-qtyplan0"  name="qty_plan[]" readonly class="form-control detail" style="width:75px;" <?php echo $buttonDisabled;?> value="0">
                                        </td>
                                        <td>
                                           <input id="input-qtyreal0"  name="qty_real[]" readonly class="form-control detail" style="width:75px;"  <?php echo $buttonDisabled;?> value="0">
                                        </td>
                                        <td>
                                           <div class="input-group custom-search-form">
                                                <input id="input-satuan0"  name="satuan[]" readonly class="form-control detail  notempty" style="width:75px;" <?php echo $buttonDisabled;?> value="-">                                          
                    
                                                <span class="input-group-btn">
                                                    <button disabled id="btn-satuan0" class="btn btn-default detail" type="button" <?php echo $buttonDisabled;?>>
                                                        <i class="fa fa-chevron-down"></i>
                                                    </button>
                                                </span>
                                            </div>
                                        </td>
                                        <td>
                                           <input id="input-hargaplan0"  name="harga_plan[]" readonly class="form-control detail currency" style="width:100px;" <?php echo $buttonDisabled;?> value="0">
                                        </td>
                                        <td>
                                           <input id="input-hargareal0"  name="harga_real[]"  readonly class="form-control detail currency" style="width:100px;"  <?php echo $buttonDisabled;?> value="0">
                                        </td>
                                        <td>
                                           <input  id="input-totalplan0"  name="total_plan[]"  readonly='readonly' class="form-control detail currency total0" style="width:100px;" <?php echo $buttonDisabled;?> value="0">
                                           <input type="hidden" id="hid-input-totalplan0"  name="hid_total_plan[]"  readonly='readonly' class="form-control detail  " style="width:100px;" <?php echo $buttonDisabled;?> value="0">
                                        </td>
                                        <td>
                                           <input id="input-totalreal0"  name="total_real[]"  readonly='readonly' class="form-control detail currency total20" style="width:100px;"  <?php echo $buttonDisabled;?> value="0">
                                           <input type="hidden" id="hid-input-totalreal0"  name="hid_total_real[]"  readonly='readonly' class="form-control detail  " style="width:100px;"  <?php echo $buttonDisabled;?> value="0">
                                        </td>
                                         <td>
                                           <input id="check-hc0" type="checkbox"  class="detail" <?php echo $buttonDisabled;?>  />
                                            <input id="chck_hc0" name="hc[]" value="f" style="display:none;"/>
                                        </td> 
          
                                    </tr>
                            <?php } ?>
                        </tbody>
                    </table>

              
                </div>
                <div class="col-xs-12">
                    <p id="jml">Jumlah Baris : <?php echo $i;?></p>
                </div>
            
            <div class="row">&nbsp;</div>
             <div class="row">
            <div class="col-sm-2 col-md-4 col-lg-2 col-xs-2">
                    <div class="form-group">
                        <label>Diperiksa,(HRD)</label>
                        <div class="input-group custom-search-form">
                            <input readonly class="form-control detail" id="input-npk1" name="no_npk1" placeholder="NPK" value="<?php if(isset($npk_periksa)){ echo $npk_periksa; } ?>">
                            <span class="input-group-btn">
                                <button  id="btn-npk1" class="btn btn-default btn-modal detail" type="button" url="<?php echo site_url('payroll/get_biodata_short'); ?>" label="LIST NPK" attr-required="" attr-coloumn="" attr-table="no_npk#nama" attr-target="list_npk1" attr-param="util_auth=1">
                                    <i class="fa fa-chevron-down"></i>
                                </button>
                            </span>
                        </div>
                        <div class="form-group">
                            <label>&nbsp;</label>
                            <input class="form-control" id="nama_npk1" name="nama_npk1" value="<?php if(isset($nama_periksa)){ echo $nama_periksa; }?>" placeholder="Nama" readonly="readonly">
                        </div>
                    </div>
                </div>
            </div>
                 <div class="row">&nbsp;</div>
                 <div class="row">
                <div class="col-md-9">
                    <button title="Tambah baris" id="btn-add-row" type="button" class="btn btn-primary btn-sm detail" data-toggle="tooltip" data-placement="top" title="Tambah Baris"  <?php echo $buttonDisabled;?> >
                        <p class="fa fa-plus" style="margin:0 0 0px;"></p>
                    </button>
                   
                    <a id='cetak-action'  style="color:white;" title="Cetak ke layar data PP">
                        <button type="button"  class="btn btn-primary btn-sm" >
                            <p class="fa fa-file-text" style="margin:0 0 0px;"></p>
                        </button>
                    </a>
                   
                     <a href="<?php echo site_url('payroll/form_deklarasi_perjadin');?>" title="Tambah Baru" id="btn-new"  class="btn btn-primary btn-sm">
                        <p class="fa fa-pencil" style="margin:0 0 0px;"></p> 
                    </a>
                    <!--<button type="button" class="btn btn-primary btn-sm" ><p class="fa fa-print" style="margin:0 0 0px;"></p></button>-->
                    <button id="btn-delete" title="hapus" redirect="<?php echo site_url('payroll/form_deklarasi_perjadin');?>" name="no_deklarasi##no_dl" type="button" class="btn btn-danger btn-sm detail" <?php echo $buttonDisabled;?> >
                        <p class="fa fa-trash-o" style="margin:0 0 0px;"></p>
                    </button>
                    <!--<button id="reset" type="reset" class="btn btn-danger" style="width:100px; margin-left:50%;">&nbsp;Reset </button>-->
                    <button title="Simpan" id="btnSimpan" type="button" act="input-site-id#no_dl#no_deklarasi" class="btn btn-primary btn-sm detail"  <?php echo $buttonDisabled;?>  >
                        <p class="fa fa-save" style="margin:0 0 0px;"></p>
                    </button>
                </div>
                <div class="col-md-3">
                    <button id="btn-remove-row" type="button" class="btn btn-danger btn-sm detail" style="background-color:#dd4b39;" head="no_deklarasi" name="input-kodedl#input-item-perjadin#input-total-plan#input-total-real"  <?php echo $buttonDisabled;?> >Hapus Detail </button> 
                    
                    <button id="btnBatal" name="urlBatal#no_deklarasi#" type="button" class="btn btn-warning btn-sm" style="background-color:#C26304;">Batal Simpan</button>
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
                    <input type="text" id="temp-id" style="display:none;" value="" />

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

