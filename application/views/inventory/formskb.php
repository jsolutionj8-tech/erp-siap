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
 
?>

<style type="text/css">
    div.dataTables_wrapper { min-height: 300px; }
</style>
<script type="text/javascript" src="<?php echo base_url();?>js/crud.js"></script>
<script type="text/javascript" src="<?php echo base_url();?>js/popup_inventory.js"></script>
<script type="text/javascript" src="<?php echo base_url();?>js/skb.js"></script>
<h1 class="page-header">Slip Keluar Barang</h1>
 <h5><a href="<?php echo site_url('inventory/skb');?>">Inventory</a> / Slip Keluar Barang</h5>
<div class="panel panel-default">
    <div class="panel-heading">
       <div class="row">
            <div class="col-md-12">
                <div class="form-inline">
                    <center>
                        <label style="font-size:24px;">Slip Keluar Barang</label>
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
            <form role="form" method="POST" class="form-submit" action="<?php echo site_url('inventory/skb_post'); ?>" sync="-1" redirect="<?php echo site_url('inventory/skb'); ?>">
                <input type="hidden" value="<?php if (isset($no_skb)){echo trim('edit');}else{echo 'insert';}?>" id="aksi" name="aksi">
                <input id="input-user-id" style="display:none;" value="<?php echo $this->session->userdata['logged_in']['iduser']; ?>">
                <input id="input-month-id" style="display:none;" value="<?php echo date("m"); ?>">
                <input id="input-year-id" style="display:none;" value="<?php echo  date("Y"); ?>">
                <input id="input-month-id-periode" style="display:none;" value="<?php echo date("m"); ?>">
                <input id="input-year-id-periode" style="display:none;" value="<?php echo  date("Y"); ?>">
                <input type="hidden" id="urlPeriode" value="<?php echo site_url("accounting/get_periode_akuntansi"); ?>">
                <input type="hidden" id="urlGen" value="<?php echo site_url("inventory/get_last_skb"); ?>">
                 <input type="hidden" id="urlSolar" value="<?php echo site_url("inventory/get_detail_solar"); ?>">
                <input type="hidden" id="flag" value="<?php if (isset($flag)){echo trim($flag);}else{echo "1";}?>">
                <input type="hidden" id="urlBatal" value="<?php echo site_url("inventory/update_flag_skb"); ?>">
                <input type="hidden" id="urlDelete" value="<?php echo site_url("inventory/skb_delete_detail"); ?>">
                <input type="hidden" id="urlDeleteSeluruh" value="<?php echo site_url("inventory/skb_delete_detail_all"); ?>">
                <input type="hidden" id="selectedRow" value="">
                <input type="hidden" id="urlCetak" value="<?php echo site_url("inventory/cetak_skb"); ?>">              
                <input type="hidden" id="urlDeleteHeading" value="<?php echo site_url("inventory/delete_skb"); ?>">   
                <input id="urlLoad" style="display:none;" value="<?php echo site_url("inventory/get_spb_head"); ?>"> 
                <input id="urlLoadData" style="display:none;" value="<?php echo site_url("inventory/get_spb_sisa"); ?>">        
                <input type="hidden" id="urlPosting" value="<?php echo site_url("inventory/skb_posting"); ?>">    
                <input type="hidden" id="urlAuth" value="<?php echo site_url("inventory/get_authorisasi"); ?>">   
                <div class="row">
                    <div class="col-md-4 col-lg-2 col-xs-3">
                    <div class="form-group">
                    <div class="panel panel-default">
                    <div class="panel-heading">
                        <b>Domisili</b>
                      </div>
                     <div class="panel-body">
                        <label class="radio-inline">
                            <input type="radio" class="radio heading domisili" name="domisili" id="domisili1" value="1" <?php if(isset($domisili)&&($domisili=='1')){echo "checked ";}?> <?php if (isset($kode_pt)){echo trim('disabled="disabled"');}?> disabled> HO
                        </label>
                        <label class="radio-inline">
                            <input type="radio" class="radio heading domisili" name="domisili" id="domisili2" value="2" disabled <?php if(isset($domisili)&&($domisili=='2')){echo "checked ";}else if(!isset($domisili)    ){echo "checked";}?> <?php if (isset($kode_pt)){echo trim('disabled="disabled"');}?>>Site
                        </label>
                    </div>
                    </div>
                    </div>
                    </div>
                    <div class="col-lg-3 col-md-4">
                        <div class="form-group">
                            <div class="panel panel-default">
                            <div class="panel-heading">
                             <strong>Sumber</strong>
                            </div>
                            <div class="panel-body">
                                <div class="form-group">
                                    <label class="radio-inline">
                                        <input type="radio" class="radio heading" name="sumber" id="sumber1" value="1" <?php if(isset($sumber)&&($sumber=='1')){echo "checked ";}?> <?php echo $headDisabled; ?> > External
                                    </label>
                                    <label class="radio-inline">
                                        <input type="radio" class="radio heading" name="sumber" id="sumber2" value="2" <?php if(isset($sumber)&&($sumber=='2')){echo "checked ";}else if(!isset($sumber)){echo "checked";}?> <?php echo $headDisabled; ?>>Internal
                                    </label>
                                </div>
                            </div>
                        </div>                           
                        </div>
                        </div>
                </div>
                <div class="row">
                    <div class="col-md-2">
                        <div class="form-group">
                            <label>PT / SITE</label>
                           
                            <div class="input-group custom-search-form">
                                <input class="form-control site heading" readonly="readonly" id="input-site-id" style=" cursor:pointer !important; background-color:white !important;" url="<?php echo site_url("payroll/getSiteList"); ?>" name="site" value="<?php if (isset($kode_pt)){echo trim($kode_pt);}?>"  <?php echo $headDisabled;?> >
                                <span class="input-group-btn">
                                    <button id="btn-site" class="btn btn-default heading" type="button" url="<?php echo site_url("payroll/getSiteList"); ?>" <?php echo $headDisabled;?>>
                                        <i class="fa fa-chevron-down"></i>
                                    </button>
                                </span>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                    </div>
               
                </div>
                <div class="row">
                    <div class="col-md-4" id="notrx1">
                        <label>No. SPB</label>
                            <div class="input-group custom-search-form">
                                <input id="input-spb-id" name="input-spb-id" class="form-control heading" readonly="readonly" url="<?php echo site_url('inventory/get_list_spb/1');?>" style="cursor:pointer !important; background-color:white !important;" value="<?php if (isset($no_spb)){echo trim($no_spb);}?>" <?php echo $headDisabled;?>>
                                <span class="input-group-btn">
                                    <button id="btn-spb" class="btn btn-default heading" url="<?php echo site_url('inventory/get_list_spb/1');?>" approved='true' type="button" <?php echo $headDisabled;?>>
                                        <i class="fa fa-chevron-down"></i>
                                    </button>
                                </span>
                            </div>
                        </div>
                        <div class="col-md-4" id="notrx2" style="display:none;">
                        <label>No Pinjaman Solar</label>
                            <div class="input-group custom-search-form">
                                <input id="id-solar" name="id_solar" class="form-control heading" readonly="readonly" style="cursor:pointer !important; background-color:white !important;" url="<?php echo site_url('inventory/get_list_solar');?>" value="<?php if (isset($id_solar)){echo trim($id_solar);}?>" <?php echo $headDisabled;?>>
                                <span class="input-group-btn">
                                    <button id="btn-solar" class="btn btn-default heading" url="<?php echo site_url('inventory/get_list_solar');?>" type="button" <?php echo $headDisabled;?>>
                                        <i class="fa fa-chevron-down"></i>
                                    </button>
                                </span>
                            </div>
                        </div>
                    </div>
                <div class="row">
                    <div class="col-md-7" style="padding-left:0px">
                        <div class="col-md-7">
                            <div class="form-group">
                                <label>No. SKB</label>
                                    <br><input class="form-control heading"  id="input-skb-id" style="background-color:white !important;" name="skb_id" value="<?php if (isset($no_skb)){echo trim($no_skb);}?>"  <?php echo $headDisabled;?> ></td>
                            </div>
                        </div>
                         <div class="col-md-2">
                            <div class="form-group">
                                <label>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</label>
                                <br>
                                <button id="btn-proses" type="button" class="btn btn-danger btn-sm heading" <?php echo $headDisabled;?>>Proses No. SKB</button>
                            </div>
                         </div>
                        
                    </div>                                        
                </div>
                  <div class="row">
                   <div class="col-lg-1">
                        <div class="form-group">
                            <label>Lokasi</label>
                               
                            <div class="input-group custom-search-form">
                                <input class="form-control heading " id="input-dept-id" readonly="readonly" disabled name="dept-id" style="cursor:pointer !important;background-color:white !important;" value="<?php if (isset($dept)){echo trim($dept);}?>" >                    
                                <span class="input-group-btn">
                                    <button id="btn-dept" class="btn btn-default heading" type="button" url="<?php echo site_url('setup/list_lokasi'); ?>" <?php echo $headDisabled;?>>
                                        <i class="fa fa-chevron-down"></i>
                                    </button>
                                </span>
                            </div>
                        </div>                  
                    </div>
                    <div class="col-lg-3">
                        <div class="form-group">
                            <label>&nbsp</label>
                                <input class="form-control" readonly="readonly" id="input-dept-name" style=" cursor:none !important; background-color:white !important;" value="<?php if (isset($nama_dept)){echo trim($nama_dept);}?>">
                            <input type="hidden" id="total"  name="grand_total" readonly="readonly" class="form-control " style="text-align:right; height:50px;cursor:text !important; background-color:white !important;" value="<?php if(isset($total)){ echo $total; }else{ echo '0'; }?>">
                            <input type="hidden" id="last_total"  name="last_total" readonly="readonly" class="form-control " style="text-align:right; height:50px;cursor:text !important; background-color:white !important;" value="<?php if(isset($total)){ echo $total; }else{ echo '0'; }?>">
                        </div>
                    </div>  
                    <div class="col-lg-1" >
                            <div class="form-group">
                                <label>Tanggal</label>
                                    <input class="form-control heading date"  readonly="readonly" id="input-tanggal" style="background-color:white !important;" name="tanggal" value="<?php if (isset($tanggal)){echo trim($tanggal);}else{echo $now;}?>" <?php echo $headDisabled;?> >
                            </div>
                        </div>              
                </div>
                <div class="row">&nbsp;</div>
                <div class="row">
                    <div class="col-md-3">
                        <div class="form-group">
                            <div class="panel panel-default">
                            <div class="panel-heading">
                                Pembebanan
                            </div>
                            <div class="panel-body">
                                <div class="form-group">
                                    <label class="radio-inline">
                                        <input type="radio" class="radio " name="optionLokasi" id="optionLokasi1" value="1" <?php if(isset($lokasi)&&($lokasi=='1')){echo "checked ";}?> disabled > Lokasi
                                    </label>
                                    <label class="radio-inline">
                                        <input type="radio" class="radio " name="optionLokasi" id="optionLokasi2" value="2" <?php if(isset($lokasi)&&($lokasi=='2')){echo "checked ";}?> disabled>Asset
                                    </label>
                                </div>
                            </div>
                        </div>                           
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-sm-12 col-md-12 col-lg-12 col-xs-12">
                        <div class="pembungkus">
                            <div class="row">
                                <div class="col-sm-12 col-md-5 col-lg-1 col-xs-12">
                                    
                                        <label style="color:red;">Status Mutasi : </label>
                                        <div class="form-group">
                                        <?php 
                                        $tipe1 = 'checked';
                                        $tipe2 = '';
                                        $disabled_pt_mutasi='disabled';
                                        if (isset($is_mutasi)){
                                            if ($is_mutasi == 't') {
                                                $tipe1 = '';
                                                $tipe2 = 'checked';
                                                $disabled_pt_mutasi='';
                                            }
                                        }
                                        ?>
                                            <label class="radio-inline">
                                                <input  type="radio" class="heading" name="status_mutasi" disabled id="statusMutasi1" value="f" <?php echo $tipe1; ?>>Tidak
                                            </label>
                                            <label class="radio-inline">
                                                <input  type="radio" class="heading"  name="status_mutasi" disabled id="statusMutasi2" value="t" <?php echo $tipe2; ?>>Ya
                                                
                                            </label>
                                      
                                    </div>
                                </div>
                                <div class="col-sm-2 col-md-3 col-lg-2 col-xs-2" id="mutasi">
                                    <div class="form-group">
                                            <label>PT Tujuan Mutasi</label>
                                            <div class="input-group custom-search-form">
                                                <input class="form-control" id="kode_pt_mutasi" name="kode_pt_mutasi" value="<?php if(isset($pt_mutasi)){ echo $pt_mutasi; } ?>" readonly="readonly">
                                                <input class="n_need form-control" id="no_lokasi" style="display:none;">
                                                <span class="input-group-btn">
                                                    <button  id="btn-pt-mutasi" disabled <?php echo $disabled_pt_mutasi;?> class="btn btn-default btn-modal" type="button" url="<?php echo site_url('accounting/list_site'); ?>" label="PT/SITE" attr-option="1" attr-table="kode_pt#no_lokasi#area#nama_pt#option_level" attr-hidden="no_lokasi#option_level" attr-target="site_list2">
                                                        <i class="fa fa-chevron-down"></i>
                                                    </button>
                                                </span>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-sm-10 col-md-9 col-lg-9f col-xs-10">
                                        <label>&nbsp;</label>
                                        <div class="form-group">
                                            <input class="form-control" readonly="readonly" id="nama_pt_mutasi" value="<?php if(isset($nama_pt_mutasi)){ echo $nama_pt_mutasi; } ?>">
                                        </div>
                                    </div><br><br>&nbsp;&nbsp;&nbsp;* abaikan apabila bukan mutasi barang antar PT 
                                </div>
                        </div>
                    </div>
                </div>
                <div class="row">&nbsp;</div>
                <div class="row">
                    <div class="col-md-12">
                        <div class="form-group">
                            <label>Keterangan</label>
                                <input class="form-control heading"  id="input-keterangan" style="background-color:white !important;" name="ket" value="<?php if (isset($keterangan)){echo trim($keterangan);}?>"  <?php echo $headDisabled;?>>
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
                                <th id="dynamic-header2"><?php if(isset($lokasi)&&($lokasi=='2')){echo "Jenis Asset";}else{echo "Afdelling";}?></th>
                                <th id="dynamic-header"><?php if(isset($lokasi)&&($lokasi=='2')){echo "Asset";}else{echo "Blok";}?></th>                              
                                <th >Kode Activity</th>
                                <th >Nama Activity</th>                       
                                <th>Barcode</th>
                                <th>Barcode mutasi</th>
                                <th>Jenis</th>
                                <th>Kode </th>
                                <th>Nama Barang</th>
                                <th>Satuan</th>
                                <th>Qty</th>
                                <th>Keterangan</th>
                            </tr>
                        </thead>
                        <tbody id="tbl-input-row">
                            <?php
                            if (isset($countDetail) and ($countDetail > 0)){
                                $i=0;
                                foreach ($detail as $row) {
                                    $max=(int)$row->jumlah_fpb - (int)$row->jumlah_fkb+(int)$row->jumlah;
                                    ?>
                                    <tr id="<?php echo $i;?>">
                                        <td class="bottom">
                                            <input id="chk-box<?php echo $i;?>" type="checkbox" class="detail"  <?php echo $buttonDisabled;?>/>
                                        </td>
                                        <td>
                                            <input id="jenis-lokasi<?php echo $i;?>"  readonly="readonly" name="jenis_lokasi[]"   class="form-control detail" style="cursor:pointer !important;width:150px;" value="<?php echo $row->jenis_lokasi;?>">
                                            
                                        </td>
                                       <td>
                                            <input id="input-lokasi<?php echo $i;?>"  readonly="readonly" name="lokasi[]"   class="form-control detail" style="cursor:pointer !important;width:150px;" value="<?php echo $row->lokasi;?>">
                                            
                                        </td>
                                        <td>
                                            <input id="kode_akt<?php echo $i;?>"  readonly="readonly" name="kode_akt[]"   class="form-control detail" style="cursor:pointer !important;width:150px;" value="<?php echo $row->kode_activity;?>">
                                        </td>
                                        <td>
                                            <input id="nama_akt<?php echo $i;?>"  readonly="readonly" name="nama_akt[]"   class="form-control detail" style="cursor:pointer !important;width:350px;" value="<?php echo $row->nama_activity;?>">
                                        </td>
                                        <td>
                                            <input id="input-barcode<?php echo $i;?>"  readonly="readonly" name="barcode[]"   class="form-control detail" style="cursor:pointer !important;width:150px;" url="<?php echo site_url('inventory/list_master_asset');?>" value="<?php echo $row->kode_barcode;?>">
                                            <input type="hidden" id="hid-barcode<?php echo $i;?>"  name="hid_barcode[]"  class="form-control " style="width:150px;" value="<?php echo $row->kode_barcode;?>" >
                                            <!-- <input type="hidden" id="input-stok<?php echo $i;?>"  name="stok_akhir[]"  class="form-control" style="width:150px;" value="<?php echo ceil($row->stok_akhir);?>" > -->
                                        </td>
                                        <td>
                                            <input id="input-barcode-mutasi<?php echo $i;?>"  readonly="readonly" name="barcode_mutasi[]"   class="form-control detail" style="cursor:pointer !important;width:150px;" url="<?php echo site_url('inventory/list_master_asset');?>" value="<?php echo $row->kode_barcode_mutasi;?>">
                                            
                                            <!-- <input type="hidden" id="input-stok<?php echo $i;?>"  name="stok_akhir[]"  class="form-control" style="width:150px;" value="<?php echo ceil($row->stok_akhir);?>" > -->
                                        </td>
                                        <td>
                                            <input id="input-jenis<?php echo $i;?>" readonly="readonly" name="jenis[]"  class="form-control detail number" style="cursor:pointer !important;width:100px;" value="<?php echo $row->kode_jenis;?>">
                                        </td>
                                        <td>
                                           <input id="input-kode<?php echo $i;?>" readonly="readonly" name="kode[]"  class="form-control detail" style="cursor:pointer !important;width:100px;" value="<?php echo $row->kode_barang;?>">
                                        </td>
                                        <td>
                                           <input id="input-nama<?php echo $i;?>" readonly="readonly" name="nama[]"  class="form-control detail" style="cursor:pointer !important;width:500px;" value="<?php echo $row->nama_barang;?>">
                                        </td>
                                        <td>
                                           <input id="input-satuan<?php echo $i;?>" readonly="readonly" name="satuan[]"  class="form-control detail" style="cursor:pointer !important;width:75px;text-align:center;" value="<?php echo $row->satuan;?>">
                                        </td>
                                        <td>
                                           <input id="input-qty<?php echo $i;?>" name="qty[]"  class="form-control detail currency2" max="<?php echo $max;?>"style="important;width:75px;text-align:right;" value="<?php echo $row->jumlah;?>" <?php echo $buttonDisabled;?>>
                                           <input type="hidden" id="hid-qty<?php echo $i;?>" name="hid_qty[]"  class="form-control detail currency2" style="important;width:75px;text-align:right;" value="<?php echo $row->jumlah;?>" <?php echo $buttonDisabled;?>>

                                        </td>
                                        <td>
                                            <input type="hidden" id="input-harga<?php echo $i;?>" name="harga[]"  class="form-control detail " style="important;width:200px;" value="<?php echo $row->harga_satuan;?>">
                                           <input type="hidden" id="input-total<?php echo $i;?>" name="total[]"  class="form-control detail total" style="important;width:200px;" value="<?php echo $row->total_harga;?>">
                                  
                                           <input id="input-keterangan<?php echo $i;?>"  name="keterangan[]"  class="form-control detail " style="important;width:200px;" value="<?php echo $row->keterangan;?>" <?php echo $buttonDisabled;?>>
                                           <input id="input-tm<?php echo $i;?>" type="hidden" name="tm[]"   class="form-control detail " style="cursor:pointer !important;width:100px;" value="<?php echo $row->tm;?>" >
                                           <input id="bulan_tanam<?php echo $i;?>" type="hidden" name="bulan_tanam[]"   class="form-control detail " style="cursor:pointer !important;width:100px;" value="<?php echo $row->bulan_tanam;?>" >
                                           <input id="tahun_tanam<?php echo $i;?>" type="hidden" name="tahun_tanam[]"   class="form-control detail " style="cursor:pointer !important;width:100px;" value="<?php echo $row->tahun_tanam;?>" >
                                           <input id="periode_panen<?php echo $i;?>" type="hidden" name="periode_panen[]"   class="form-control detail " style="cursor:pointer !important;width:100px;" value="<?php echo $row->periode_panen;?>" >
                                        </td>

                                    </tr>
                                    <?php
                                    $i++;
                                    }
                                }else{
                                ?>
                                    <tr id="0">
                                        <td class="bottom">
                                            <input id="chk-box0" type="checkbox" class="detail" disabled="disabled"/>
                                        </td>
                                         <td>
                                            <input id="jenis-lokasi0>"  readonly="readonly" name="jenis_lokasi[]"   class="form-control detail" style="cursor:pointer !important;width:150px;" value="">
                                            
                                        </td>
                                         <td>
                                            <input id="input-lokasi0"  readonly="readonly" name="lokasi[]"   class="form-control detail" style="cursor:pointer !important;width:150px;" >
                                            
                                        </td>
                                        <td>
                                            <input id="kode_akt0"  readonly="readonly" name="kode_akt[]"   class="form-control detail" style="cursor:pointer !important;width:150px;" value="">
                                        </td>
                                        <td>
                                            <input id="nama_akt0"  readonly="readonly" name="nama_akt[]"   class="form-control detail" style="cursor:pointer !important;width:350px;" value="">
                                        </td>
                                       
                                        <td>
                                            <input id="input-barcode0"  readonly="readonly" name="barcode[]"   class="form-control detail" style="cursor:pointer !important;width:150px;" url="<?php echo site_url('inventory/list_master_asset');?>">
                                            <input type="hidden" id="hid-barcode0"  name="hid_barcode[]"  class="form-control" style="width:150px;" >
                                        </td>
                                        <td>
                                            <input id="input-barcode-mutasi0"  readonly="readonly" name="barcode_mutasi[]"   class="form-control detail" style="cursor:pointer !important;width:150px;" url="<?php echo site_url('inventory/list_master_asset');?>">
                                            
                                        </td>
                                        <td>
                                            <input id="input-jenis0" readonly="readonly" name="jenis[]"  class="form-control detail number" style="cursor:pointer !important;width:100px;">
                                        </td>
                                        <td>
                                           <input id="input-kode0" readonly="readonly" name="kode[]"  class="form-control detail" style="cursor:pointer !important;width:100px;">
                                        </td>
                                        <td>
                                           <input id="input-nama0" readonly="readonly" name="nama[]"  class="form-control detail" style="cursor:pointer !important;width:500px;">
                                        </td>
                                        <td>
                                           <input id="input-satuan0" readonly="readonly" name="satuan[]"  class="form-control detail" style="cursor:pointer !important;width:75px;">
                                        </td>
                                        <td>
                                           <input id="input-qty0"  name="qty[]"  class="form-control detail number" style="width:75px;text-align:right;">
                                        </td>
                                        <td>
                                           <input id="input-keterangan0"  name="keterangan[]"  class="form-control detail currency" style="width:200px;">
                                           <input id="input-tm0" type="hidden" name="tm[]"   class="form-control detail " style="cursor:pointer !important;width:100px;" value="-" >
                                           <input id="bulan_tanam0" type="hidden" name="bulan_tanam[]"   class="form-control detail " style="cursor:pointer !important;width:100px;" value="-" >
                                           <input id="tahun_tanam0" type="hidden" name="tahun_tanam[]"   class="form-control detail " style="cursor:pointer !important;width:100px;" value="-" >
                                           <input id="periode_panen0" type="hidden" name="periode_panen[]"   class="form-control detail " style="cursor:pointer !important;width:100px;" value="" >
                                        </td>
                                    </tr>
                            <?php } ?>
                        </tbody>
                    </table>

              
                </div>
                <div class="col-xs-12">
                    <p id="jml">Jumlah Baris : <?php echo $i;?></p>
                </div>
                <div class="col-sm-2 col-md-4 col-lg-2 col-xs-2">
                    <div class="form-group">
                        <label>KTU,</label>
                        <div class="input-group custom-search-form">
                            <input <?php echo $buttonDisabled; ?> class="form-control detail" id="input-npk1" name="no_npk1" placeholder="NPK" value="<?php if(isset($npk_ktu)){ echo $npk_ktu; } ?>">
                            <span class="input-group-btn">
                                <button <?php echo $buttonDisabled; ?> id="btn-npk1" class="btn btn-default btn-modal detail" type="button" url="<?php echo site_url('payroll/get_biodata_short'); ?>" label="LIST NPK" attr-required="" attr-coloumn="" attr-table="no_npk#nama" attr-target="list_npk1" attr-param="util_auth=1">
                                    <i class="fa fa-chevron-down"></i>
                                </button>
                            </span>
                        </div>
                        <div class="form-group">
                            <label>&nbsp;</label>
                            <input class="form-control" id="nama_npk1" name="nama_npk1" value="<?php if(isset($nama_ktu)){ echo $nama_ktu; }?>" placeholder="Nama" readonly="readonly">
                        </div>
                    </div>
                </div>
                <div class="col-sm-2 col-md-4 col-lg-2 col-xs-2">
                    <div class="form-group">
                        <label>Ka. Gudang,</label>
                        <div class="input-group custom-search-form">
                            <input <?php echo $buttonDisabled; ?> class="form-control detail" id="input-npk2" name="no_npk2" placeholder="NPK" value="<?php if(isset($npk_gudang)){ echo $npk_gudang; }?>">
                            <span class="input-group-btn">
                                <button <?php echo $buttonDisabled; ?> id="btn-npk2" class="btn btn-default btn-modal detail" type="button" url="<?php echo site_url('payroll/get_biodata_short'); ?>" label="LIST NPK" attr-required="" attr-coloumn="" attr-table="no_npk#nama" attr-target="list_npk2" attr-param="util_auth=1">
                                    <i class="fa fa-chevron-down"></i>
                                </button>
                            </span>
                        </div>
                        <div class="form-group">
                            <label>&nbsp;</label>
                            <input class="form-control" id="nama_npk2" name="nama_npk2" value="<?php if(isset($nama_gudang)){ echo $nama_gudang; }?>" placeholder="Nama" readonly="readonly">
                        </div>
                    </div>
                </div>
                <div class="col-sm-2 col-md-4 col-lg-2 col-xs-2">
                    <div class="form-group">
                        <label>Penerima,</label>
                        <div class="input-group custom-search-form">
                            <input <?php echo $buttonDisabled; ?> class="form-control detail" id="input-npk3" name="no_npk3" placeholder="NPK" value="<?php if(isset($npk_penerima)){ echo $npk_penerima; }?>">
                            <span class="input-group-btn">
                                <button <?php echo $buttonDisabled; ?> id="btn-npk3" class="btn btn-default btn-modal detail" type="button" url="<?php echo site_url('payroll/get_biodata_short'); ?>" label="LIST NPK" attr-required="" attr-coloumn="" attr-table="no_npk#nama" attr-target="list_npk3" attr-param="util_auth=1">
                                    <i class="fa fa-chevron-down"></i>
                                </button>
                            </span>
                        </div>
                        <div class="form-group">
                            <label>&nbsp;</label>
                            <input class="form-control" id="nama_npk3" name="nama_npk3" value="<?php if(isset($nama_penerima)){ echo $nama_penerima; }?>" placeholder="Nama" readonly="readonly">
                        </div>
                    </div>
                </div>
            </div>

            <div class="row">&nbsp;</div>
                 <div class="row">
                <div class="col-md-9">
                
                    <a id='cetak-action'  style="color:white;margin-left:0px!important;" title="Cetak ke layar data SKB">
                        <button type="button"  class="btn btn-primary btn-sm" >
                            <p class="fa fa-file-text" style="margin:0 0 0px;"></p>
                        </button>
                    </a>
                   
                    <a href="<?php echo site_url('inventory/formSkb');?>" title="Tambah Baru" id="btn-new"  class="btn btn-primary btn-sm">
                    <p class="fa fa-pencil" style="margin:0 0 0px;"></p>
                </a>
                    <!--<button type="button" class="btn btn-primary btn-sm" ><p class="fa fa-print" style="margin:0 0 0px;"></p></button>-->
                    <button id="btn-delete" title="Hapus" redirect="<?php echo site_url('inventory/formSkb');?>" name="input-skb-id##input-spb-id" type="button" class="btn btn-danger btn-sm detail" <?php echo $buttonDisabled;?> >
                        <p class="fa fa-trash-o" style="margin:0 0 0px;"></p>
                    </button>
                    <!--<button id="reset" type="reset" class="btn btn-danger" style="width:100px; margin-left:50%;">&nbsp;Reset </button>-->
                    <button title="Simpan" id="btnSimpan" type="button" class="btn btn-primary btn-sm detail"  act="input-site-id#input-skb-id" <?php echo $buttonDisabled;?>  >
                        <p class="fa fa-save" style="margin:0 0 0px;"></p>
                    </button>
                </div>
                <div class="col-md-3">
                    <button id="btn-remove-row" type="button" class="btn btn-danger btn-sm detail" style="background-color:#dd4b39;" head="input-skb-id#input-spb-id" name="input-kode"  <?php echo $buttonDisabled;?> >Hapus Detail </button>
                    
                    <button id="btnBatal" name="urlBatal#input-skb-id" type="button" class="btn btn-warning btn-sm" style="background-color:#C26304;">Batal Simpan</button>
                    <!-- <button id="btnPosting" name="urlPosting#input-skb-id" type="button" class="btn btn-primary btn-sm" id="posting" >Posting</button> -->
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

