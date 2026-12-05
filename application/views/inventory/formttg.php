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

if (isset($jenis_ttg) && $jenis_ttg == '1'){
    $display = '';
    ?>
        <script>
            $(document).ready(function() {
                $("div[id^='jenis1']").show();
                $("div[id^='jenis2']").hide(); 
            });    
        </script>
    <?php
}else if (isset($lokasi) && $lokasi == '2'){
      ?>
        <script>
            $(document).ready(function() {
                $("div[id^='jenis1']").hide();
                $("div[id^='jenis2']").show(); 
            });    
        </script>
    <?php    
}
 
?>

<style type="text/css">
    div.dataTables_wrapper { min-height: 300px; }
</style>
<script type="text/javascript" src="<?php echo base_url();?>js/crud.js"></script>
<script type="text/javascript" src="<?php echo base_url();?>js/popup_inventory.js"></script>
<script type="text/javascript" src="<?php echo base_url();?>js/ttg.js"></script>
<h1 class="page-header">Tanda Terima Gudang</h1>
 <h5><a href="<?php echo site_url('inventory/ttg');?>">Inventory</a> / Tanda Terima Gudang</h5>
<div class="panel panel-default">
    <div class="panel-heading">
       <div class="row">
            <div class="col-md-12">
                <div class="form-inline">
                    <center>
                        <label style="font-size:24px;">Tanda Terima Gudang</label>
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
            <form role="form" method="POST" class="form-submit" action="<?php echo site_url('inventory/ttg_post'); ?>" sync="-1">
                <input type="hidden" value="<?php if (isset($no_ttg)){echo trim('edit');}else{echo 'insert';}?>" id="aksi" name="aksi">
                <input id="input-user-id" style="display:none;" value="<?php echo $this->session->userdata['logged_in']['iduser']; ?>">
                <input id="input-month-id" style="display:none;" value="<?php echo date("m"); ?>">
                <input id="input-year-id" style="display:none;" value="<?php echo  date("Y"); ?>">
                 <input id="input-month-id-periode" style="display:none;" value="<?php echo date("m"); ?>">
                <input id="input-year-id-periode" style="display:none;" value="<?php echo  date("Y"); ?>">
                <input type="hidden" id="urlGen" value="<?php echo site_url("inventory/get_last_ttg"); ?>">
                <input type="hidden" id="flag" value="<?php if (isset($flag)){echo trim($flag);}else{echo "1";}?>">
                <input type="hidden" id="urlBatal" value="<?php echo site_url("inventory/update_flag_ttg"); ?>">
                <input type="hidden" id="urlDelete" value="<?php echo site_url("inventory/ttg_delete_detail"); ?>">
                <input type="hidden" id="urlDeleteSeluruh" value="<?php echo site_url("inventory/ttg_delete_detail_all"); ?>">
                <input type="hidden" id="selectedRow" value="">
                <input type="hidden" id="urlCetak" value="<?php echo site_url("inventory/cetak_ttg"); ?>">              
                <input type="hidden" id="urlDeleteHeading" value="<?php echo site_url("inventory/delete_ttg"); ?>">   
                <input id="urlLoadPO" style="display:none;" value="<?php echo site_url("inventory/get_po_head"); ?>"> 
                <input id="urlLoadDataPO" style="display:none;" value="<?php echo site_url("inventory/get_po_sisa"); ?>">                   
                <input id="urlLoadSKB" style="display:none;" value="<?php echo site_url("inventory/get_skb_head"); ?>"> 
                <input id="urlLoadDataSKB" style="display:none;" value="<?php echo site_url("inventory/skb_detail"); ?>">   
                
                 <input type="hidden" id="urlPosting" value="<?php echo site_url("inventory/skb_posting"); ?>">        
                 <input type="hidden" id="urlPeriode" value="<?php echo site_url("accounting/get_periode_akuntansi"); ?>">     
                 <input type="hidden" id="urlAuth" value="<?php echo site_url("inventory/get_authorisasi"); ?>">    
                 <input type="hidden" id="status_ppn" name="status_ppn" value="<?php if (isset($status_ppn)){echo trim($status_ppn);}?>">  
                 <input type="hidden" id="uang_muka" name="uang_muka" value="<?php if (isset($uang_muka)){echo trim($uang_muka);}?>"> 
                 <input type="hidden" id="proses_batch" name="proses_batch" value="f">     
                 <div class="row">
                    <div class="col-md-4 col-lg-2 col-xs-3" >
                        <label><b>Domisili</b>  </label>
                        <label class="radio-inline">
                            <input type="radio" class="radio heading domisili" name="domisili" id="domisili1" value="1" <?php if(isset($lokasi)&&($lokasi=='1')){echo "checked ";}?> <?php if (isset($kode_pt)){echo trim('disabled="disabled"');}?>> HO
                        </label>
                        <label class="radio-inline">
                            <input type="radio" class="radio heading domisili" name="domisili" id="domisili2" value="2" <?php if(isset($lokasi)&&($lokasi=='2')){echo "checked ";}else if(!isset($lokasi)    ){echo "checked";}?> <?php if (isset($kode_pt)){echo trim('disabled="disabled"');}?>>Site
                        </label>
                    </div>
                </div>
                <div class="row">
                    <div class="col-lg-3 col-md-4">
                        <div class="form-group">
                            <div class="panel panel-default">
                            <div class="panel-heading">
                                Lokasi
                            </div>
                            <div class="panel-body">
                                <div class="form-group">
                                    <label class="radio-inline">
                                        <input type="radio" class="radio heading" name="optionLokasi" id="optionLokasi1" value="1" <?php if(isset($jenis_ttg)&&($jenis_ttg=='1')){echo "checked ";}else if(!isset($lokasi)    ){echo "checked";}?> <?php echo $headDisabled;?> > External
                                    </label>
                                    <label class="radio-inline">
                                        <input type="radio" class="radio heading" name="optionLokasi" id="optionLokasi2" value="2" <?php if(isset($jenis_ttg)&&($jenis_ttg=='2')){echo "checked ";}?> <?php echo $headDisabled;?> >Internal
                                    </label>
                                    <label class="radio-inline">
                                        <input type="radio" class="radio heading" name="optionLokasi" id="optionLokasi3" value="3" <?php if(isset($jenis_ttg)&&($jenis_ttg=='3')){echo "checked ";}?> <?php echo $headDisabled;?> >Mutasi
                                    </label>
                                </div>
                            </div>
                        </div>                           
                        </div>
                    </div>
                    <div class="col-md-2">
                        <div class="form-group">
                            <label>PT / SITE</label>
                            
                            <div class="input-group custom-search-form">
                            <input class="form-control site heading" readonly="readonly" id="input-site-id" style=" cursor:pointer !important; background-color:white !important;" url="<?php echo site_url("payroll/getSiteList"); ?>" name="site" value="<?php if (isset($kode_pt)){echo trim($kode_pt);}?>"  <?php echo $headDisabled;?> ></td>
                            <span class="input-group-btn">
                                <button id="btn-site" class="btn btn-default heading" type="button" url="<?php echo site_url("payroll/getSiteList"); ?>" <?php echo $headDisabled;?> >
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
                    <div class="col-md-4">
                        <div id="jenis1">
                            <label>Nomor PO.</label>
                            <div class="input-group custom-search-form">
                                <input id="input-po-id" name="input-po-id" class="form-control heading" readonly="readonly" url="<?php echo site_url('inventory/get_list_po');?>" style="cursor:pointer !important; background-color:white !important;" value="<?php if (isset($no_po)){echo trim($no_po);}?>" <?php echo $headDisabled;?>>
                                <span class="input-group-btn">
                                    <button id="btn-po" class="btn btn-default heading" url="<?php echo site_url('inventory/get_list_po/1');?>" approved='true' type="button" <?php echo $headDisabled;?>>
                                        <i class="fa fa-chevron-down"></i>
                                    </button>
                                </span>
                            </div>
                        </div>
                        <div id="jenis2" style="display:none;">
                            <label>Nomor SKB.</label>
                            <div class="input-group custom-search-form">
                                <input id="input-skb-id-ttg" name="input-skb-id" class="form-control heading" readonly="readonly" url="<?php echo site_url('inventory/get_list_skb');?>" style="cursor:pointer !important; background-color:white !important;" value="<?php if (isset($no_skb)){echo trim($no_skb);}?>" <?php echo $headDisabled;?>>
                                <span class="input-group-btn">
                                    <button id="btn-skb-ttg" class="btn btn-default heading" url="<?php echo site_url('inventory/get_list_skb_for_ttg');?>" type="button" <?php echo $headDisabled;?>>
                                        <i class="fa fa-chevron-down"></i>
                                    </button>
                                </span>
                            </div>
                        </div>


                    </div>
                    </div>
                <div class="row">
                    <div class="col-md-7" style="padding-left:0px">
                        <div class="col-md-7">
                        <div class="form-group">
                            <label>No. TTG</label>
                                <br><input class="form-control heading"  id="input-ttg-id" style="background-color:white !important;" name="ttg_id" value="<?php if (isset($no_ttg)){echo trim($no_ttg);}?>"  <?php echo $headDisabled;?> ></td>
                        </div>
                        </div>
                         <div class="col-md-2">
                            <div class="form-group">
                                <label>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</label>
                                <button id="btn-proses" type="button" class="btn btn-danger btn-sm heading" <?php echo $headDisabled;?>>Proses No. TTG</button>
                            </div>
                         </div>
                        <div class="col-md-2" >
                            <div class="form-group">
                                <label>Tanggal</label>
                                    <input class="form-control date detail"  readonly="readonly" id="input-tanggal" style="background-color:white !important;" name="tanggal" value="<?php if (isset($tanggal)){echo trim($tanggal);}else{echo $now;}?>" <?php echo $buttonDisabled;?> >
                            </div>
                        </div>
                    </div>                                        
                </div>
                <div class="row">
                    <div class="col-md-4">
                        <div id="jenis1">
                            <div class="form-group">
                                <label>Supplier</label>
                                    <input class="form-control site heading" readonly="readonly" id="input-suplier-name" style=" cursor:pointer !important; background-color:white !important;" name="supplier_name" value="<?php if (isset($nama_suplier)){echo trim($nama_suplier);}?>"  <?php echo $headDisabled;?> >
                                    <input type="hidden" class="form-control site heading" readonly="readonly" id="input-suplier-id" style=" cursor:pointer !important; background-color:white !important;" name="supplier_id" value="<?php if (isset($kode_suplier)){echo trim($kode_suplier);}?>"  >
                                </td>
                            </div>
                        </div>
                        <div id="jenis2" style="display:none;">
                            <div class="form-group">
                                <label>Pemohon</label>
                                    <input class="form-control site heading" readonly="readonly" id="input-pemohon-name" style=" cursor:pointer !important; background-color:white !important;" name="supplier_name" value="<?php if (isset($nama_suplier)){echo trim($nama_suplier);}?>"  <?php echo $headDisabled;?> >
                                    <input type="hidden" class="form-control site heading" readonly="readonly" id="input-suplier-id" style=" cursor:pointer !important; background-color:white !important;" name="supplier" value="<?php if (isset($kode_suplier)){echo trim($kode_suplier);}?>"  >
                                </td>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-12">
                        <div class="form-group">
                            <label>Keterangan</label>
                                <input class="form-control detail"  id="input-keterangan" style="background-color:white !important;" name="ket" value="<?php if (isset($keterangan)){echo trim($keterangan);}?>"  <?php echo $buttonDisabled;?>>
                        </div>
                    </div>
                </div>
                <div class="row">
               <div class="col-xs-2">
                    <div class="form-group">
                        <label>Lokasi</label>
                        <div class="input-group custom-search-form">
                            <input class="form-control detail" id="input-dept-id" readonly="readonly" name="dept-id" style="cursor:pointer !important;background-color:white !important;" value="<?php if (isset($dept)){echo trim($dept);}?>" <?php echo $buttonDisabled;?>>                    
                            <span class="input-group-btn">
                                <button id="btn-dept" class="btn btn-default detail" type="button" url="<?php echo site_url('setup/list_lokasi'); ?>" <?php echo $buttonDisabled;?>>
                                    <i class="fa fa-chevron-down"></i>
                                </button>
                            </span>
                        </div>
                    </div>                  
                </div>
                <div class="col-xs-4">
                    <div class="form-group">
                        <label>&nbsp</label>
                            <input class="form-control" readonly="readonly" id="input-dept-name" style=" cursor:none !important; background-color:white !important;" value="<?php if (isset($nama_dept)){echo trim($nama_dept);}?>">
                        <input  type="hidden" id="total"  name="grand_total" readonly="readonly" class="form-control " style="text-align:right; height:50px;cursor:text !important; background-color:white !important;" value="<?php if(isset($total)){ echo $total; }else{ echo '0'; }?>">
                        <input  type="hidden" id="last_total"  name="last_total" readonly="readonly" class="form-control " style="text-align:right; height:50px;cursor:text !important; background-color:white !important;" value="<?php if(isset($total)){ echo $total; }else{ echo '0'; }?>">
                    </div>
                </div>                
            </div>
             <div class="row">
               <div class="col-xs-2">
                    <div class="form-group">
                        <label>Batch</label>
                        
                        <div class="input-group custom-search-form">
                            <input class="form-control detail" id="batch" readonly="readonly" name="batch" style="cursor:pointer !important;background-color:white !important;" value="<?php if (isset($batch)){echo trim($batch);}?>" <?php echo $buttonDisabled;?>>                    
                            <span class="input-group-btn">
                                <button id="btn-batch" class="btn btn-default detail" type="button" url="<?php echo site_url('landclear/list_batch'); ?>" <?php echo $buttonDisabled;?>>
                                    <i class="fa fa-chevron-down"></i>
                                </button>
                            </span>
                        </div>
                        *apabila bibit masukan nomor batch
                    </div>                  
                </div>
                <div class="col-xs-4">
                    <div class="form-group">
                        <label>&nbsp</label>
                            <input class="form-control" readonly="readonly" id="nama_batch" style=" cursor:none !important; background-color:white !important;" value="<?php if (isset($nama_batch)){echo trim($nama_batch);}?>">
                   </div>
                </div>                
            </div>
            <?php
            if($jenis_ttg == '1'){
                $display='';
            }else{
                $display='display:none';
            }
            ?>
                <div class="row">&nbsp;</div>
                  <div class="col-xs-12" style="margin-left:-14px;">
                     <div class="backdrop2"></div><div class="modals2"><img src="<?php echo base_url();?>/img/loading.gif" alt="" title="" /></div>
                     <table id="fixed-table" class="table table-bordered table-hover"  style="margin-bottom:-5px;">
                       <thead>
                            <tr>
                                <th style="width:10px;">
                                    <input type="checkbox" id="check-all"/>
                                </th>                           
                                <th>Barcode</th>
                                <th>Jenis</th>
                                <th>Kode </th>
                                <th>Nama Barang</th>
                                <th>Satuan</th>
                                <th>Qty</th>
                                <th class="external"><div id="jenis1">TTG Lainnya</div></th>
								<th class="external"><div id="jenis1">Qty PO</div></th>
                                <th class="external"><div id="jenis1">Sisa PO</div></th>
								<th class="external"><div id="jenis1">Penyesuaian</div></th>
								<th class="external"><div id="jenis1" align="center">Total QTY</div></th>
                                <th>Keterangan</th>
                            </tr>
                        </thead>
                        <tbody id="tbl-input-row">
                            <?php
                            if (isset($countDetail) and ($countDetail > 0)){
                                $i=0;
                                foreach ($detail as $row) {
                                    if ($jenis_ttg == '1'){
                                        $max=floatval($row->jumlah_po) - floatval($row->jumlah_ttg)+floatval($row->jumlah);
                                         $sisa = floatval($row->jumlah_po) -  floatval($row->jumlah_ttg);
                                    }else{
                                        $max=floatval($row->jumlah);  
                                        $sisa = floatval($row->jumlah_po) -  floatval($row->jumlah);
                                    }

                                    ?>
                                    <tr id="<?php echo $i;?>">
                                        <td class="bottom">
                                            <input id="chk-box<?php echo $i;?>" type="checkbox" class="detail"  <?php echo $buttonDisabled;?>/>
                                        </td>
                                       
                                        <td>
                                            <input id="input-barcode<?php echo $i;?>"  readonly="readonly" name="barcode[]"   class="form-control detail" style="cursor:pointer !important;width:150px;" url="<?php echo site_url('inventory/list_master_asset');?>" value="<?php echo $row->kode_barcode;?>">
                                            <input type="hidden" id="hid-barcode<?php echo $i;?>"  name="hid_barcode[]"  class="form-control" style="width:150px;" value="<?php echo $row->kode_barcode;?>" >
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
                                           <input id="input-qty<?php echo $i;?>" name="qty[]"  class="form-control detail currency2" max="<?php echo $max;?>"style="important;width:75px;text-align:right;" value="<?php echo $row->qty_sebelumnya;?>" <?php echo $buttonDisabled;?>>
                                           <input type="hidden" id="hid-qty<?php echo $i;?>" name="hid_qty[]"  class="form-control detail currency " style="important;width:75px;text-align:right;" value="<?php echo $row->jumlah;?>" <?php echo $buttonDisabled;?>>

                                        </td>
                                        <td class="external" style="<?php echo $display;?>">
                                           <input id="input-ttg<?php echo $i;?>" name="ttg[]"  class="form-control detail currency2" readonly style="important;width:75px;text-align:right;" value="<?php echo $row->ttg_lainya;?>" <?php echo $buttonDisabled;?>>
                                        </td>
                                        <td class="external" style="<?php echo $display;?>">
                                           <input id="input-po<?php echo $i;?>" name="po[]"  class="form-control detail currency2" readonly style="important;width:75px;text-align:right;" value="<?php echo $row->qty_po;?>" <?php echo $buttonDisabled;?>>
                                        </td>
                                        <td class="external" style="<?php echo $display;?>">
                                           <input id="input-sisa<?php echo $i;?>" name="sisa[]"  class="form-control detail currency2" readonly style="important;width:75px;text-align:right;" value="<?php echo $row->sisa_po;?>" <?php echo $buttonDisabled;?>>
                                        </td>
										<td class="external" style="<?php echo $display;?>">
										<input id="input-rekont<?php echo $i;?>"  name="rekon[]"  class="form-control detail number currency2" style="important;text-align:right;" value="<?php echo $row->penyesuaian;?>" <?php echo $buttonDisabled;?>>
										<input type="hidden" id="pnye<?php echo $i;?>" name="tot_rekon[]" value="<?php echo $row->tot_penyesuaian; ?>"></td>
										<td><span class="external" style="<?php echo $display;?>">
										  <input id="totpnye<?php echo $i;?>" name="totpnye[]"  class="form-control detail currency2" style="important;width:75px;text-align:right;" value="<?php echo $row->jumlah;?>" <?php echo $buttonDisabled;?> readonly>
										</span></td>
                                        <td>
                                            <input type="hidden" id="input-harga<?php echo $i;?>" name="harga[]"  class="form-control detail " style="important;width:200px;" value="<?php echo $row->harga_satuan;?>">
                                           <input type="hidden" id="input-total<?php echo $i;?>" name="total[]"  class="form-control detail total<?php echo $i;?>" style="important;width:200px;" value="<?php echo $row->total_harga;?>">
                                            <input  type="hidden" id="input-discount<?php echo $i;?>" readonly="readonly" name="discount[]"  class="form-control detail " style="cursor:pointer !important;width:80px;text-align:right;" value="<?php echo number_format($row->discount,0,',','.');?>">
											
                                           <input id="input-keterangan<?php echo $i;?>"  name="keterangan[]"  class="form-control detail " style="important;width:200px;text-align:right;" value="<?php echo $row->keterangan;?>" <?php echo $buttonDisabled;?>>
                                            <input id="input-lokasi<?php echo $i;?>" type="hidden" name="lokasi[]"   class="form-control detail " style="cursor:pointer !important;width:100px;" value="<?php echo trim($row->lokasi);?>" >
                                            <input id="input-tm<?php echo $i;?>" type="hidden" name="tm[]"   class="form-control detail " style="cursor:pointer !important;width:100px;" value="<?php echo trim($row->tm);?>" >
                                           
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
                                            <input id="input-barcode0"  readonly="readonly" name="barcode[]"   class="form-control detail" style="cursor:pointer !important;width:150px;" url="<?php echo site_url('inventory/list_master_asset');?>">
                                            <input type="hidden" id="hid-barcode0"  name="hid_barcode[]"  class="form-control" style="width:150px;" >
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
                                        <td >
                                           <input id="input-qty0"  name="qty[]"  class="form-control detail number currency2" style="width:75px;text-align:right;">
                                        </td >
                                          <td class="external">
											  <div id="jenis1">
                                           <input id="input-ttg0" name="ttg[]"  class="form-control detail currency2" readonly style="important;width:75px;text-align:right;" value="0">
											</div>
                                        </td>
                                        <td class="external">
											<div id="jenis1">                                           <input id="input-po0" name="po[]"  class="form-control detail currency2" readonly style="important;width:75px;text-align:right;" value="0">
											</div>

                                        </td>
                                        <td class="external">
											<div id="jenis1">
                                           <input id="input-sisa0"  name="sisa[]"  class="form-control detail number currency2" readonly style="width:75px;text-align:right;" value="0">
												</div>
                                        </td>
										<td class="external">
											<div id="jenis1">
                                           <input id="input-rekon0"  name="rekon[]"  class="form-control detail number currency2"  style="width:75px;text-align:right;" value="0">
											</div>
                                        </td>
										<td class="external"><div id="jenis1">
											<input id="totpnye0" name="totpnye[]"  class="form-control detail currency2" readonly style="important;width:75px;text-align:right;" value="0">
											</div>
											</td>
                                        <td>
                                           <input id="input-keterangan0"  name="keterangan[]"  class="form-control detail" style="width:200px;">
                                           <!--untuk retur skb -->
                                           <input id="input-lokasi0" type="hidden" name="lokasi[]"   class="form-control detail " style="cursor:pointer !important;width:100px;" value="-" >
                                           <input id="input-tm0" type="hidden" name="tm[]"   class="form-control detail " style="cursor:pointer !important;width:100px;" value="-" >
                                          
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
                        <label>Disetujui oleh</label>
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
                        <label>Diterima oleh,</label>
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
                
            </div>
<!--             <div class="row lower-container">
               <div class="col-lg-2 col-md-3">
                    <div class="form-group" style='text-align:center'>
                        <label id="nama_ktu" ><?php if(isset($nama_ktu)){ echo $nama_ktu; }?></label>
                    </div>
                </div> 
                <div class="col-lg-2 col-md-3">
                    <div class="form-group" style='text-align:center'>
                        <label id="nama_gudang"><?php if(isset($nama_gudang)){ echo $nama_gudang; }?></label>
                    </div>
                </div>
                
            </div> -->
            <div class="row">&nbsp;</div>
                 <div class="row">
                <div class="col-lg-9 col-md-8" >
                   <!--  <button title="Tambah baris" id="btn-add-row" type="button" class="btn btn-primary btn-sm detail" data-toggle="tooltip" data-placement="top" title="Tambah Baris"  <?php echo $buttonDisabled;?> >
                        <p class="fa fa-plus" style="margin:0 0 0px;"></p>
                    </button> -->
                   
                    <a id='cetak-action'  style="color:white;" title="Cetak ke layar data TTG">
                        <button type="button"  class="btn btn-primary btn-sm" >
                            <p class="fa fa-file-text" style="margin:0 0 0px;"></p>
                        </button>
                    </a>
                   
                    <a href="<?php echo site_url('inventory/formTtg');?>" title="Tambah Baru" id="btn-new"  class="btn btn-primary btn-sm">
                    <p class="fa fa-pencil" style="margin:0 0 0px;"></p>
                </a>
                    <!--<button type="button" class="btn btn-primary btn-sm" ><p class="fa fa-print" style="margin:0 0 0px;"></p></button>-->
                    <button id="btn-delete" title="hapus" redirect="<?php echo site_url('inventory/formttg');?>" name="input-ttg-id##input-po-id" type="button" class="btn btn-danger btn-sm detail" <?php echo $buttonDisabled;?> >
                        <p class="fa fa-trash-o" style="margin:0 0 0px;"></p>
                    </button>
                    <!--<button id="reset" type="reset" class="btn btn-danger" style="width:100px; margin-left:50%;">&nbsp;Reset </button>-->
                    <button title="Simpan" id="btnSimpan" type="button" class="btn btn-primary btn-sm detail"  act="input-site-id#input-ttg-id" <?php echo $buttonDisabled;?>  >
                        <p class="fa fa-save" style="margin:0 0 0px;"></p>
                    </button>
                </div>
                <div class="col-lg-3 col-md-4">
                    <button id="btn-remove-row" type="button" class="btn btn-danger btn-sm detail" style="background-color:#dd4b39;" head="input-ttg-id#input-po-id" name="input-kode"  <?php echo $buttonDisabled;?> >Hapus Detail </button>
                    
                    <button id="btnBatal" name="urlBatal#input-ttg-id#optionLokasi" type="button" class="btn btn-warning btn-sm" style="background-color:#C26304;">Batal Simpan</button>
                    <button id="btnPosting" name="urlPosting#input-ttg-id" type="button" class="btn btn-primary btn-sm" id="posting" >Posting</button>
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

