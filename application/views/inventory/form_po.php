<?php
$now = date('d/m/Y'); 
$i=1;
$headDisabled="";
if (isset($countDetail) && $countDetail > 0){
    $headDisabled="disabled";
}
$buttonDisabled="";
if (isset($flag) && $flag == 2){
    $buttonDisabled="disabled";
}

?>
<script type="text/javascript" src="<?php echo base_url();?>js/popup_inventory.js"></script>
<script type="text/javascript" src="<?php echo base_url();?>js/po.js"></script>
<script type="text/javascript" src="<?php echo base_url();?>js/crud.js"></script>
<h1 class="page-header">Purchase Order</h1>
<h5><a href="<?php echo site_url('inventory');?>">Inventory</a> / Prurchase Order</h5>
<form role="form" method="POST" action="<?php echo site_url('inventory/po_post'); ?>"  method="POST" class="form-submit" name="" sync="-1">
<div class="panel panel-default">
    <div class="panel-heading  header-container">
        <div class="row">
            <div class="col-md-12">
                <div class="form-inline">
                    <center>
                      <label style="font-size:24px;">Purchase Order</label>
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
            <input id="input-user-id" style="display:none;" value="<?php echo $this->session->userdata['logged_in']['iduser']; ?>">
            <input id="input-month-id" style="display:none;" value="<?php echo date("m"); ?>">
            <input id="input-year-id" style="display:none;" value="<?php echo  date("Y"); ?>"> 
            <input type="hidden" id="urlDeleteHeading" value="<?php echo site_url("inventory/delete_po"); ?>">    
            <input type="hidden" id="urlBatal" value="<?php echo site_url("inventory/update_flag_po"); ?>">
            <input id="is_posting" style="display:none;" value="<?php if(isset($tgl_posting) && strlen($tgl_posting) > 0){ echo '2'; }else{ echo '1';} ?>">
            <input id="urlGen" style="display:none;" value="<?php echo site_url('inventory/get_last_po'); ?>">
            <input id="urlLoad" style="display:none;" value="<?php echo site_url("inventory/get_pr_head"); ?>">
            <input id="urlLoadData" style="display:none;" value="<?php echo site_url("inventory/get_pr_detail"); ?>">
            <input type="hidden" id="urlDelete" value="<?php echo site_url("inventory/po_delete_detail"); ?>">
            <input type="hidden" id="urlDeleteSeluruh" value="<?php echo site_url("inventory/deletePoBarisSeluruh"); ?>">  
            <input type="hidden" id="selectedRow" value="">    
            <input type="hidden" id="urlCetak" value="<?php echo site_url("inventory/cetak_po"); ?>">  
            <div class="row-fluid">
                <!--LEFT COL-->
                <div class="col-md-6">
                    <div class="pembungkus">
                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-inline pembungkus-lokasi" style="float:left;">
                                    <label>Lokasi : </label>
                                    <div class="form-group">
                                    <?php 
                                    if (isset($lokasi)){
                                        if ($lokasi == 1) {
                                            $lokasi_1 = 'checked';
                                            $lokasi_2 = '';
                                        }else{
                                            $lokasi_1 = '';
                                            $lokasi_2 = 'checked';
                                        }
                                    ?>
                                        <label class="radio-inline">
                                            <input type="radio" name="optionLokasi" class="heading" id="optionLokasi1" value="1" <?php echo $lokasi_1; ?> <?php echo $headDisabled;?>>HO
                                        </label>
                                        <label class="radio-inline">
                                            <input type="radio" name="optionLokasi" class="heading" id="optionLokasi2" value="2" <?php echo $lokasi_2; ?> <?php echo $headDisabled;?>>SITE
                                        </label>
                                    <?php }else{ ?>
                                        <label class="radio-inline">
                                            <input type="radio" name="optionLokasi" class="heading" id="optionLokasi1" value="1" >HO
                                        </label>
                                        <label class="radio-inline">
                                            <input type="radio" name="optionLokasi" class="heading" id="optionLokasi2" value="2" checked>SITE
                                        </label>
                                    <?php } ?>
                                    </div>
                                    &nbsp;
                                    <label class="radio-warning">Status PO : </label>
                                    <div class="form-group radio-warning" style="margin-top:-3px;">
                                    <?php 
                                    if (isset($status_po)){
                                        if ($status_po == 1) {
                                            $do_1 = 'checked';
                                            $do_2 = '';
                                        }else{
                                            $do_1 = '';
                                            $do_2 = 'checked';
                                        }
                                    ?>
                                        <label class="radio-inline">
                                            <input type="radio" name="optionPO" class="heading" id="optionPO1" value="1" <?php echo $do_1; ?> <?php echo $buttonDisabled;?>>Open
                                        </label>
                                        <label class="radio-inline">
                                            <input type="radio" name="optionPO" class="heading" id="optionPO2" value="2" <?php echo $do_2; ?> <?php echo $buttonDisabled;?>>Closed
                                        </label>
                                    <?php }else{ ?>
                                        <label class="radio-inline">
                                            <input type="radio" name="optionPO" class="heading" id="optionPO1" value="1" checked>Open
                                        </label>
                                        <label class="radio-inline">
                                            <input type="radio" name="optionPO" class="heading" id="optionPO2" value="2">Closed
                                        </label>
                                    <?php } ?>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="separator">&nbsp;</div>
                    <div class="row">
                        <div class="col-lg-4 col-md-5">
                            <div class="form-group">
                                <label>Tanggal</label>
                                <input id="input-date" readonly="readonly" name="input-date" class="form-control date heading" value="<?php if(isset($tgl_po)){ echo $tgl_po; }else{ echo date('d/m/Y'); }?>" <?php echo $headDisabled;?>/>
                            </div>
                        </div>
                    </div>
                    <div class="separator">&nbsp;</div>
                    <div class="row">
                        <div class="col-lg-4 col-md-5">
                            <label>PT / SITE</label>
                            <div class="input-group custom-search-form">
                                <input class="form-control heading" readonly="readonly" required="required" id="input-site-id" name="input-site-id" style="cursor:pointer !important; background-color:white !important;" value="<?php if(isset($kode_pt)){ echo $kode_pt; } ?>" url="<?php echo site_url("payroll/getSiteList"); ?>" <?php echo $headDisabled;?>>
                                <span class="input-group-btn">
                                    <button id="btn-site" class="btn btn-default" type="button" url="<?php echo site_url("payroll/getSiteList"); ?>" <?php echo $headDisabled;?>>
                                        <i class="fa fa-chevron-down"></i>
                                    </button>
                                </span>
                            </div>
                        </div>
                        <div class="col-lg-8 col-md-12">
                            <label>&nbsp;</label>
                            <div class="form-group">
                                <input class="form-control heading" readonly="readonly" id="input-site-name" style="cursor:text !important; background-color:white !important;" value="<?php if(isset($site['nama_pt'])){ echo $site['nama_pt']; } ?>">
                                <input id="tipe" name="tipe" value="one" style="display:none;"/>
                                <input id="jum-row" name="jum-row" value="<?php if(isset($countDetail) && $countDetail >0) { echo $countDetail; }else { echo '1'; } ?>" style="display:none;"/>
                                <input id="flag" name="flag" type="text" value="<?php if(isset($flag)){ echo $flag; }else{ echo '1';} ?>" style="display:none;"/>
                                <input id="is_edit" type="text" style="display:none;" value="<?php if(isset($no_do)){ echo '2'; }else{ echo '1';} ?>"/>
                            </div>
                        </div>
                    </div>
                    <div class="separator">&nbsp;</div>
                    <div class="row">
                        <div class="col-md-9">
                            <label>Nomor PR.</label>
                            <div class="input-group custom-search-form">
                                <input id="input-pr-id" name="input-pr-id" trans="true" class="form-control heading" readonly="readonly" style="cursor:pointer !important; background-color:white !important;" value="<?php if(isset($no_pr)){ echo $no_pr; } ?>" url="<?php echo site_url("inventory/list_pr"); ?>" <?php echo $headDisabled;?>>
                                <span class="input-group-btn">
                                    <button id="btn-pr" class="btn btn-default" type="button" trans="true" url="<?php echo site_url("inventory/list_pr"); ?>" <?php echo $headDisabled;?>>
                                        <i class="fa fa-chevron-down"></i>
                                    </button>
                                </span>
                            </div>
                        </div>
                    </div>
                    <div class="separator">&nbsp;</div>
                    <div class="row">
                        <div class="col-lg-9 col-md-12">
                            <label>Nomor PO.</label>
                            <input id="input-po-id" name="input-po-id" class="form-control heading" required="required" readonly="readonly" style="cursor:pointer !important; background-color:white !important;" value="<?php if(isset($no_po)){ echo $no_po; } ?>" <?php echo $headDisabled;?>>
                        </div>
                        <div class="col-md-2">
                            <label>&nbsp;</label>
                            <button id="btn-proses" type="button" class="btn btn-success btn-sm" <?php if(isset($no_po)){ echo 'disabled="disabled"'; } ?>>Proses No PO. </button>
                        </div>
                    </div>
                    <div class="separator">&nbsp;</div>
                    <div class="row">
                        <div class="col-md-12">
                            <label>Term of Payment :</label>
                            <textarea name="input-term" class="form-control detail" rows="4" style="resize: none;height:120px;" <?php echo $buttonDisabled;?>><?php if(isset($term)){ echo $term; } ?></textarea>
                        </div>                        
                    </div>
                    <div class="separator">&nbsp;</div>
                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-inline pembungkus-lokasi" style="float:left;">
                                    <label>Status PPN : </label>
                                    <div class="form-group" id="statusppn">
                                    <?php 
                                    if (isset($status_ppn)){
                                        if ($status_ppn == 1) {
                                            $status_ppn1 = 'checked';
                                            $status_ppn2 = '';
                                        }else{
                                            $status_ppn1 = '';
                                            $status_ppn2 = 'checked';
                                        }
                                    ?>
                                        <label class="radio-inline">
                                            <input type="radio" name="status_ppn" class="detail" id="status_ppn1" value="1" <?php echo $status_ppn1; ?> <?php echo $headDisabled;?>>PPN
                                        </label>
                                        <label class="radio-inline">
                                            <input type="radio" name="status_ppn" class="detail" id="status_ppn2" value="2" <?php echo $status_ppn2; ?> <?php echo $headDisabled;?>>NON PPN
                                        </label>
                                    <?php }else{ ?>
                                        <label class="radio-inline">
                                            <input type="radio" name="status_ppn" class="detail" id="status_ppn1" value="1" >PPN
                                        </label>
                                        <label class="radio-inline">
                                            <input type="radio" name="status_ppn" class="detail" id="status_ppn2" value="2" checked>NON PPN
                                        </label>
                                    <?php } ?>

                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-12">

                                <?php 
                                $bbm="";
                                if(isset($status_bbm) &&  $status_bbm == '1'){
                                    $bbm = "BBM";
                                }else if(isset($status_bbm) &&  $status_bbm == '2'){
                                    $bbm = "NON BBM";
                                }
                                ?>
                                <b style="color:red;" id="status_bbm"><?php echo $bbm;?></b>
                            </div>
                        </div>
                    </div>
                </div>
                <!--RIGHT COL-->
                <div class="col-md-6">
                    <div class="pembungkus">
                        <div class="row">
                            <div class="col-md-4">
                                <label>Supplier</label>
                                <div class="form-group">
                                    <input id="input-suplier-id" name="input-suplier-id" readonly="readonly" class="form-control heading" style="cursor:text !important; background-color:white !important;" value="<?php if(isset($suplier)){ echo $suplier; } ?>">
                                </div>
                            </div>
                            <div class="col-md-8">
                                <label>&nbsp;</label>
                                <div class="form-group">
                                    <input id="input-suplier-name" name="input-suplier-name" class="form-control" readonly="readonly" style="cursor:text !important; background-color:white !important;" value="<?php if(isset($nama_suplier)){ echo $nama_suplier; } ?>">
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-lg-5 col-md-6"><label>Tanggal Pengiriman</label></div>
                            <div class="col-lg-5 col-md-6" style="margin-left:-40px;"><label>Mata Uang</label></div>
                        </div>
                        <div class="row">
                            <div class="col-lg-4 col-md-6">
                                <div class="form-group">
                                    <input id="input-kirim" name="input-kirim" class="form-control heading" value="<?php if(isset($tgl_kirim)){ echo $tgl_kirim; }else{ echo date('d/m/Y'); }?>" <?php echo $headDisabled;?>/>
                                </div>
                            </div>
                            <div class="col-lg-4 col-md-6">
                                <div class="form-group">
                                    <input id="input-uang-id" name="input-uang-id" class="form-control" readonly="readonly" value="<?php if(isset($mata_uang)){ echo $mata_uang; }else{ echo 'Rupiah'; }?>">
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-8">
                                <label>UP</label>
                                <div class="form-group">
                                    <input id="input-up-id" name="input-up-id" class="form-control detail" style="background-color:white !important;" value="<?php if(isset($up)){ echo $up; }?>" <?php echo $headDisabled;?>>
                                </div>
                            </div>
                        </div>
                        <div class="row" style="padding-bottom:5px;">
                            <div class="col-md-12">
                                <label>Pengiriman Ke :</label>
                                <div class="input-group custom-search-form">
                                    <input class="form-control detail" id="input-alamat-id1" attr="1" name="input-alamat-id1" value="<?php if(isset($alamat_1)){ echo $alamat_1; }?>" <?php echo $buttonDisabled;?>>
                                    <span class="input-group-btn">
                                        <button id="btn-alamat-id1" attr="1" class="btn btn-default detail" type="button" >
                                            <i class="fa fa-chevron-down"></i>
                                        </button>
                                    </span>
                                </div>
                            </div>
                        </div>
                        <div class="row" style="padding-bottom:5px;">
                            <div class="col-md-12">
                                <div class="input-group custom-search-form">
                                    <input class="form-control detail" id="input-alamat-id2" attr="2" name="input-alamat-id2" value="<?php if(isset($alamat_2)){ echo $alamat_2; }?>" <?php echo $buttonDisabled;?>>
                                    <span class="input-group-btn">
                                        <button id="btn-alamat-id2" attr="2" class="btn btn-default detail" type="button" <?php echo $headDisabled;?>>
                                            <i class="fa fa-chevron-down"></i>
                                        </button>
                                    </span>
                                </div>
                            </div>
                        </div>
                        <div class="row" style="padding-bottom:5px;">
                            <div class="col-md-12">
                                <div class="input-group custom-search-form">
                                    <input class="form-control detail" id="input-alamat-id3" attr="3" name="input-alamat-id3" value="<?php if(isset($alamat_3)){ echo $alamat_3; }?>" <?php echo $buttonDisabled;?>>
                                    <span class="input-group-btn">
                                        <button id="btn-alamat-id3" attr="3" class="btn btn-default detail" type="button" <?php echo $headDisabled;?>>
                                            <i class="fa fa-chevron-down"></i>
                                        </button>
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="separator">&nbsp;</div>
                    <div class="pembungkus">
                        <div class="row">
                            <div class="col-md-12">
                                <label>Total</label>
                                <div class="form-group">
                                    <input id="total"  name="input-total-suplier-id" readonly="readonly" class="form-control currency" style="text-align:right; height:50px;cursor:text !important; ;" value="<?php if(isset($total)){ echo $total; }else{ echo '0'; }?>">
                                </div>
                            </div>
                            <div class="col-md-4">
                                <label>Uang Muka</label>
                                <div class="form-group">
                                    <input id="uang_muka"  name="uang_muka"  <?php echo $headDisabled;?> class="form-control currency detail" style="text-align:right; height:50px;cursor:text !important; " value="<?php if(isset($uang_muka)){ echo $uang_muka; }else{ echo '0'; }?>">
                                </div>
                            </div>
                            <div class="col-md-4">
                                <label>Discount</label>
                                <div class="form-group">
                                    <input id="total_discount"  name="total_discount" readonly="readonly" class="form-control currency detail" style="text-align:right; height:50px;cursor:text !important; " value="<?php if(isset($discount)){ echo $discount; }else{ echo '0'; }?>">
                                </div>
                            </div>
                            <div class="col-md-4">
                                <label>Biaya Kirim</label>
                                <div class="form-group">
                                    <input id="biaya-kirim"  name="biaya-kirim" readonly="readonly" class="form-control currency" style="text-align:right; height:50px;cursor:text !important; " value="<?php if(isset($biaya_kirim)){ echo $biaya_kirim; }else{ echo '0'; }?>">
                                </div>
                            </div>     
                        </div>          
                    </div>
            
                    <div class="separator">&nbsp;</div>
<!--                     <div class="pembungkus">
                        <div class="row">
                            <div class="col-md-10">
                                <div class="form-inline" style="float:right;">
                                    <label>PPN</label>
                                    <div class="form-group input-group">
                                        <input id="input-ppn-id" name="input-ppn-id" class="form-control number-field" style="width:100px;" value="0">
                                        <span class="input-group-addon">%</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div> -->
         
            </div>
            <div class="row">&nbsp;</div>
            <div class="col-md-12" style="margin-top:20px;">
                <label>Terbilang :</label>
                <div class="form-group">
                     <input id="input-terbilang-id" name="input-terbilang-id" attr="2" readonly="readonly" class="form-control" style="height:50px;cursor:text !important; background-color:white !important;" value="<?php if(isset($terbilang)){ echo '# '.$terbilang.' # ('.$uang.')'; }?>">
                </div>
            </div>
            <div class="row">&nbsp;</div>
            <div class="col-md-12 resize" style="margin-top:20px;">
                <div class="row" id="table-row">
                    <table id="fixed-table" class="table table-bordered table-hover"  style="margin-bottom:-5px;">
                       <thead>
                            <tr>
                                <th style="width:10px;">
                                    <input type="checkbox" id="check-all"/>
                                </th>
                           
                                <th>Barcode</th>
                                <th>Jenis</th>
                                <th>Kode Barang</th>
                                <th>Nama Barang</th>
                                <th>Satuan</th>
                                <th>Qty</th>
                                <th>Harga</th>
                                <th>Discount (%)</th>
                                <th>Total</th>
                            </tr>
                        </thead>
                        <tbody id="tbl-input-row">
                            <?php
                            if (isset($countDetail) and ($countDetail > 0)){
                                $i=0;
                                foreach ($detail as $row) {
                                    $i++;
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
                                           <input id="input-qty<?php echo $i;?>"readonly="readonly"  name="qty[]"  class="form-control detail " style="cursor:pointer !important;width:75px;text-align:right;" value="<?php echo number_format($row->jumlah,2,',','.');?>">
                                        </td>
                                        <td>
                                           <input id="input-harga<?php echo $i;?>" readonly="readonly" name="harga[]"  class="form-control detail " style="cursor:pointer !important;width:100px;text-align:right;" value="<?php echo number_format($row->harga_satuan,2,',','.');?>">
                                        </td>
                                        <td>
                                           <input id="input-discount<?php echo $i;?>" readonly="readonly" name="discount[]"  class="form-control detail " style="cursor:pointer !important;width:80px;text-align:right;" value="<?php echo number_format($row->discount,2,',','.');?>">
                                        </td>
                                        <td>
                                           <input id="input-total<?php echo $i;?>" readonly="readonly" name="total[]"  class="form-control detail total<?php echo $i;?> " style="cursor:pointer !important;width:100px;text-align:right;" value="<?php echo number_format($row->total_harga,2,',','.');?>" >
                                        </td>
                                    </tr>
                                    <?php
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
                                        <td>
                                           <input id="input-qty0"readonly="readonly"  name="qty[]"  class="form-control detail number" style="cursor:pointer !important;width:75px;">
                                        </td>
                                        <td>
                                           <input id="input-harga0" readonly="readonly" name="harga[]"  class="form-control detail currency" style="cursor:pointer !important;width:100px;">
                                        </td>
                                        <td>
                                           <input id="input-discount0" readonly="readonly" name="discount[]"  class="form-control detail currency" style="cursor:pointer !important;width:80px;">
                                        </td>
                                        <td>
                                           <input id="input-total0" readonly="readonly" name="total[]"  class="form-control detail currency" style="cursor:pointer !important;width:100px;">
                                        </td>
                                    </tr>
                            <?php } ?>
                        </tbody>
                    </table>
              
            </div>
            <div class="row resize">
                <div class="col-md-12">
                    <p id="jml">Jumlah Baris : <?php if (isset($countDetail) && $countDetail > 0) { echo $countDetail; } else { echo '1'; } ?></p>
                </div>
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
                        <label>&nbsp;</label>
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
                        <label>&nbsp;</label>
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
                        <label>&nbsp;</label>
                        <div class="input-group custom-search-form">
                            <input  <?php echo $buttonDisabled; ?> class="form-control detail" id="input-npk4" name="no_npk4" placeholder="NPK" value="<?php if(isset($kode_npk4)){ echo $kode_npk4; }?>">
                            <span class="input-group-btn">
                                <button  <?php echo $buttonDisabled; ?> id="btn-npk4" class="btn btn-default btn-modal detail" type="button" url="<?php echo site_url('payroll/get_biodata_short'); ?>" label="LIST NPK" attr-required="" attr-coloumn="kode_pt" attr-table="no_npk#nama" attr-target="list_npk4" attr-param="util_auth=1">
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
  
            </div>
            
            <div class="row">&nbsp;</div>
            <div class="row">&nbsp;</div>
            <div class="row button-container">
                <div class="col-lg-9 col-md-8">
                    <a id='cetak-action' href="" style="color:white;" title="Cetak ke layar data PO">
                        <button type="button" class="btn btn-primary btn-sm" >
                            <p class="fa fa-file-text" style="margin:0 0 0px;"></p>
                        </button>
                    </a>
                    <button id="btn-new" type="button" class="btn btn-primary btn-sm" title="Tambah Baru" url="<?php echo site_url('inventory/formpo'); ?>">
                        <p class="fa fa-pencil" style="margin:0 0 0px;"></p>
                    </button>
                    <button id="btn-delete" redirect="<?php echo site_url('inventory/formpo');?>" title="Hapus" name="input-po-id##input-pr-id" type="button" class="btn btn-danger btn-sm detail" <?php echo $buttonDisabled;?>>
                        <p class="fa fa-trash-o" style="margin:0 0 0px;"></p>
                    </button>
                    <button id="btnSimpan" type="button" title="Simpan"  class="btn btn-primary btn-sm detail" act="kode_pt#input-po-id" <?php echo $buttonDisabled;?>>
                        <p class="fa fa-save" style="margin:0 0 0px;"></p>
                    </button>
                </div>

                <div class="col-lg-3 col-md-4">      
                    <button id="btn-remove-row" type="button" class="btn btn-danger btn-sm detail" style="background-color:#dd4b39;" head="input-po-id#input-site-id" name="input-kode" <?php echo $buttonDisabled;?> >Hapus Detail </button>
                    
                    <button id="btnBatal" name="urlBatal#input-po-id" type="button" class="btn btn-warning btn-sm" style="background-color:#C26304;">Batal Simpan</button>
            </div>
            </div>
                <!--
                <button id="btn-remove-row" type="button" class="btn btn-primary btn-sm" data-toggle="tooltip" data-placement="top" title="Hapus Baris">
                    <p class="fa fa-minus" style="margin:0 0 0px;"></p>
                </button>
                --> 
                <!--<button type="button" class="btn btn-primary btn-sm" ><p class="fa fa-print" style="margin:0 0 0px;"></p></button>-->
                <!--<button id="reset" type="reset" class="btn btn-danger" style="width:100px; margin-left:50%;">&nbsp;Reset </button>-->
             
    </div>
</div>
</form>
<!-- Modal -->
<div class="modal fade" id="global-modal" tabindex="-1" role="dialog" aria-labelledby="global-modal-label" aria-hidden="true">
    <div class="modal-dialog">
        <div id="global-modal-content" class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
                <h4 class="modal-title" id="global-modal-label"><?php if(isset($site)){ echo 'List PT / SITE'; } ?></h4>
                <div>&nbsp;</div>
                <div class="input-group custom-search-form">                   
                    <input type="search" class="form-control" placeholder="Search..." name="filterModal" id="searchModal1" title="tbl-sel-id-mandor">
                    <span class="input-group-btn">
                    <button class="btn btn-default" type="button" id='search_modal' title='global-sel-id#searchModal1'>
                        <i class="fa fa-search"></i>
                    </button>                            
                    </span>
                </div>
            </div>
            <div id="modal-container">
                <div class="modal-body" style="max-height:420px; overflow-y:auto; cursor:pointer;">
                    <table  class="table table-hover" id="global-sel-id">
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>