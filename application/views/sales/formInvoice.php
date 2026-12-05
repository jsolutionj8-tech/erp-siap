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
<script type="text/javascript" src="<?php echo base_url();?>js/invoice.js"></script>
<h1 class="page-header">Transaksi Invoice</h1>
 <h5><a href="<?php echo site_url('sales/invoice');?>">sales</a> / Transaksi Invoice</h5>
<div class="panel panel-default">
    <div class="panel-heading">
       <div class="row">
            <div class="col-md-12">
                <div class="form-inline">
                    <center>
                        <label style="font-size:24px;">Transaksi Invoice</label>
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
            <form role="form" method="POST" class="form-submit" action="<?php echo site_url('sales/postInvoice'); ?>" sync="-1">
                <input type="hidden" value="<?php if (isset($tgl_ba)){echo trim('edit');}else{echo 'insert';}?>" id="aksi" name="aksi">
                <input id="input-user-id" style="display:none;" value="<?php echo $this->session->userdata['logged_in']['iduser']; ?>">
                <input id="input-month-id" style="display:none;" value="<?php echo date("m"); ?>">
                <input id="input-year-id" style="display:none;" value="<?php echo  date("Y"); ?>">
                <input type="hidden" id="urlGen" value="<?php echo site_url("sales/get_last_invoice"); ?>">
                <input type="hidden" id="flag" value="<?php if (isset($flag)){echo trim($flag);}else{echo "1";}?>">
                <input type="hidden" id="urlBatal" value="<?php echo site_url("sales/update_flag_inv"); ?>">
                <input type="hidden" id="urlDelete" value="<?php echo site_url("sales/inv_delete_detail"); ?>">
                <input type="hidden" id="urlDeleteSeluruh" value="<?php echo site_url("sales/inv_delete_detail_all"); ?>">
                <input type="hidden" id="selectedRow" value="">
                <input type="hidden" id="urlSpb" value="<?php echo site_url("sales/get_list_spb_for_inv"); ?>">   
                <input type="hidden" id="urlDO" value="<?php echo site_url("sales/get_list_do"); ?>"> 
                <input type="hidden" id="urlCetak" value="<?php echo site_url("sales/cetak_invoice"); ?>">              
                <input type="hidden" id="urlCetak2" value="<?php echo site_url("sales/cetak_kwitansi"); ?>">   
                <input type="hidden" id="urlCetak3" value="<?php echo site_url("sales/cetak_kwitansippn"); ?>">
                <input type="hidden" id="urlDeleteHeading" value="<?php echo site_url("sales/delete_invoice"); ?>">    
                              
                <div class="row">
                    <div class="col-md-4 col-lg-2">
                        <div class="form-group">
                            <div class="panel panel-default">
                            <div class="panel-heading">
                                Lokasi
                            </div>
                            <div class="panel-body">
                                <div class="form-group">
                                    <label class="radio-inline">
                                        <input type="radio" class="radio heading" name="optionLokasi" id="optionLokasi1" value="1" <?php if(isset($lokasi)&&($lokasi=='1')){echo "checked ";}?> <?php echo $headDisabled;?> > HO
                                    </label>
                                    <label class="radio-inline">
                                        <input type="radio" class="radio heading" name="optionLokasi" id="optionLokasi2" value="2" <?php if(isset($lokasi)&&($lokasi=='2')){echo "checked ";}else if(!isset($lokasi)){echo "checked";}?> <?php echo $headDisabled;?> >SITE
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
                            <input class="form-control site heading" readonly="readonly" id="input-site-id" style=" cursor:pointer !important; " name="site_id" value="<?php if (isset($kode_pt)){echo trim($kode_pt);}?>"  <?php echo $headDisabled;?> ></td>
                            <span class="input-group-btn">
                                <button id="btn-site" class="btn btn-default heading" type="button" <?php echo $headDisabled;?>>
                                    <i class="fa fa-chevron-down"></i>
                                </button>
                            </span>
                            </div>
                                
                        </div>
                    </div>
                    <div class="col-md-2"></div>
                    <div class="col-md-4 col-lg-5" style="padding-left:0px">
                        <div class="col-md-4">
                            <div class="form-group">
                                <div class="panel panel-default">
                                <div class="panel-heading">
                                    Status Bayar
                                </div>
                                <div class="panel-body">
                                    <div class="form-group">
                                        <label class="radio-inline">                                                                     
                                            <input type="radio" disabled class="radio heading" name="status_bayar" id="status_bayar1" value="1" <?php if(isset($status_bayar)&&($status_bayar=='1')){echo "checked";}else if(!isset($status_bayar)){echo "checked";}?> > Belum
                                        </label>
                                        <label class="radio-inline">
                                            <input type="radio" class="radio heading" disabled name="status_bayar" id="status_bayar2" value="2" <?php if(isset($status_bayar)&&($status_bayar=='2')){echo "checked";}?> > Sudah
                                        </label>
                                    </div>
                                </div>
                            </div>                           
                            </div>
                        </div>
                        <div class="col-md-8">
                            <div class="form-group">
                                <div class="panel panel-default">
                                <div class="panel-heading">
                                    Status PPN
                                </div>
                                <div class="panel-body">
                                    <div class="form-group">
                                        <label class="radio-inline">
                                            <input type="radio" class="radio detail" <?php echo $headDisabled;?> name="status_ppn" id="status_ppn1" value="1" <?php if(!isset($status_ppn)||($status_ppn=='1')){echo "checked ";}?> > PPN yg dipungut
                                        </label>
                                        <label class="radio-inline">
                                            <input type="radio" class="radio detail" <?php echo $headDisabled;?> name="status_ppn" id="status_ppn2" value="2" <?php if(isset($status_ppn)&&($status_ppn=='2')){echo "checked ";}?> > PPN yg tdk dipungut
                                        </label>
                                    </div>
                                </div>
                            </div>                           
                            </div>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-4">
                        <label>Nomor DO.</label>
                        <div class="input-group custom-search-form">
                            <input id="input-do-id" name="input-do-id" class="form-control heading" readonly="readonly" style="cursor:pointer !important; " value="<?php if (isset($no_do)){echo trim($no_do);}?>" <?php echo $headDisabled;?> >
                            <span class="input-group-btn">
                                <button id="btn-do" class="btn btn-default heading" type="button" <?php echo $headDisabled;?>>
                                    <i class="fa fa-chevron-down"></i>
                                </button>
                            </span>
                        </div>
                    </div>
                    <div class="col-md-2"></div>
                    <div class="col-lg-4">
                        <div class="form-group">
                            <label><h3 style="margin-top:0px;margin-bottom:0px;"><b>TOTAL</b></h3></label>
                            <input class="form-control heading" readonly="readonly" id="total" style="margin-right:10px;display:inline;font-size:25px;height:40px;width:450px;text-align:right;"  value="<?php if (isset($total)){echo trim($total);}?>"  >
                            <input type='hidden' class="form-control heading" readonly="readonly" name="total" id="txtTotal" style="display:inline;font-size:25px;height:40px" name="total" value="<?php if (isset($total)){echo trim($total);}?>"  >
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-6" style="padding-left:0px">
                        <div class="col-md-7">
                            <div class="form-group">
                                <label>No. Invoice</label>
                                <br><input class="form-control heading"  id="input-invoice-id" style="" name="invoice_id" value="<?php if (isset($no_inv)){echo trim($no_inv);}?>"  <?php echo $headDisabled;?> ></td>
                            </div>
                        </div>
                         <div class="col-md-2">
                            <div class="form-group">
                                <label>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</label>
                                <button id="genInvoice" type="button" class="btn btn-danger btn-sm heading" <?php echo $headDisabled;?>>Proses No. Invoice</button>
                            </div>
                         </div>
                        <div class="col-md-7" >
                            <div class="form-group">
                                <label>Tanggal</label>
                                    <input class="form-control heading"  id="input-tanggal" style="" name="tanggal" value="<?php if (isset($tanggal)){echo trim($tanggal);}else{echo $now;}?>" <?php echo $headDisabled;?>>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                      <div class="col-md-8" style="margin-left:-10px">
                        <div class="form-group">
                            <label><h3 style="margin-top:0px;margin-bottom:0px;"><b>UANG MUKA</b></h3></label>
                            <input class="form-control detail currency" id="uang_muka" readonly="readonly" name="uang_muka" style="display:inline;font-size:25px;height:40px;text-align:right;width:450px"  value="<?php echo (isset($uang_muka) ? trim($uang_muka) : 0);?>"  >
                        </div>
                      </div>
                      <div class="col-md-8" style="margin-left:-10px">
                        <div class="form-group">
                            <label><h3 style="margin-top:0px;margin-bottom:0px;"><b>POTONGAN HARGA</b></h3></label>
                            <input class="form-control detail currency" <?php echo $headDisabled;?> id="pot" name="pot" style="display:inline;font-size:25px;height:40px;text-align:right;width:450px"  value="<?php echo (isset($pot) ? trim($pot) : 0);?>">
                        </div>
                      </div>
                      <div class="col-md-8" style="margin-left:-10px">
                        <div class="form-group">
                            <label><h3 style="margin-top:0px;margin-bottom:0px;"><b>PENYESUAIAN HARGA</b></h3></label>
                            <input class="form-control detail currency" <?php echo $headDisabled;?> id="peny" name="peny" style="display:inline;font-size:25px;height:40px;text-align:right;width:450px"  value="<?php echo (isset($peny) ? trim($peny) : 0);?>">
                        </div>
                      </div>
                      <div class="col-md-6" style="margin-left:-10px">
                        <div class="form-group">
                            <label><h3 style="margin-top:0px;margin-bottom:0px;"><b>DPP</b></h3></label>
                            <input class="form-control heading" readonly="readonly" name="sisa_pembayaran" id="sisa_pembayaran" style="display:inline;font-size:25px;height:40px;width:450px;text-align:right;"  value="<?php echo (isset($sisa_pembayaran) ? trim($sisa_pembayaran) : 0)?>"  >
                        </div>
                      </div>  
                    </div>                            
                </div>
                <div class="row">
                    <div class="col-md-10">
                        <div class="form-group">
                            <label>Keterangan</label>
                            <input class="form-control detail" <?php echo $headDisabled;?> id="input-keterangan" style="" name="keterangan" value="<?php if (isset($keterangan)){echo trim($keterangan);}?>"  >
                        </div>
                    </div>
                </div>
             
                <div class="row">&nbsp;</div>
                  <div class="col-xs-12" style="margin-left:-14px;">
                     <div class="backdrop2"></div><div class="modals2"><img src="<?php echo base_url();?>/img/loading.gif" alt="" title="" /></div>
                    
     
                    <table id="fixed-table" class="table table-striped table-bordered table-hover" style="margin-bottom:-5px;">
                            <thead class="header">
                                <tr>
                                    <th>
                                        <input type="checkbox" id="check-all"/>
                                    </th>
                                    <th></th>
                                    <th>No. Surat Jalan</th>
                                    <th>Brutto</th>
                                    <th>Tarra</th>                                    
                                    <th>Potongan</th>
                                    <th>Bersih</th>
                                    <th>Harga</th>
                                    <th>Jumlah</th>        
                                </tr>
                            </thead>
                            <tbody id="tbl-input-row">
                                <?php 
                                if (isset($countDetail) and ($countDetail > 0)){
                                    $i=0;
                                    foreach ($detail as $row) {
                                        
                                        $detailDisabled='';
                                        if ($row->flagdetail == '2'){
                                            $detailDisabled='disabled style="background-color:#009900"';
                                            $sync = 'display:none';
                                            $de_sync = '';
                                        }else{
                                            $sync = '';
                                            $de_sync = 'display:none';    
                                        }    
                                    ?>
                                    <tr id="<?php echo $i;?>">
                                        <td align="center" valign="center" style="width:30px;">
                                            <input type="checkbox" class="detail"  id="chk-box<?php echo $i;?>"/>
                                        </td>
                                         <td> 
                                            <button id="btn-sync-a<?php echo $i;?>" type="button" class="btn btn-sync btn-sm detail" value="<?php echo $i;?>" <?php echo $detailDisabled;?>>
                                                <p id="sync-a<?php echo $i;?>" class="fa  fa-rotate-right" style="margin:0 0 0px;<?php echo $sync;?>"></p>
                                                <p id="de-sync-a<?php echo $i;?>" class="fa  fa-refresh" style="margin:0 0 0px;<?php echo $de_sync;?>" ></p>
                                            </button>
                                        </td>
                                        <td >
                                            <div class="input-group custom-search-form">
                                                <input class="form-control detail" id="no-spb<?php echo $i;?>" readonly="readonly"  style="cursor:pointer;width:250px;   " name="spb[]" value="<?php echo $row->no_sj ;?>" <?php echo $buttonDisabled;?>>
                                                <input type='hidden' class="form-control" id="hid-no-spb<?php echo $i;?>" readonly="readonly"  style="width:250px;   " name="hid_spb[]" value="<?php echo $row->no_sj ;?>">

                                                <span class="input-group-btn">
                                                    <button id="btn-spb" class="btn btn-default detail" type="button" <?php echo $buttonDisabled;?>>
                                                        <i class="fa fa-chevron-down"></i>
                                                    </button>
                                                </span>
                                            </div>
                                         </td>
                                         <td>
                                             <input class="form-control detail" id="no-brutto<?php echo $i;?>" readonly="readonly"  style="width:100px; text-align:right;" name="brutto[]" value="<?php echo number_format($row->bruto, 2, ",", ".") ;?>">
                                        </td>
                                        <td>
                                            <input class="form-control detail" id="no-tarra<?php echo $i;?>" readonly="readonly"  style="width:100px; text-align:right;" name="tarra[]" value="<?php echo number_format($row->tarra, 2, ",", ".") ;?>">
                                        </td>
                                      
                                       
                                        <td>
                                            <input class="form-control detail" id="no-potongan<?php echo $i;?>" readonly="readonly" style="width:100px; text-align:right;"  name="potongan[]" value="<?php echo number_format($row->potongan , 2, ",", ".");?>">
                                        </td>
                                        <td>
                                            <input class="form-control detail" id="no-bersih<?php echo $i;?>" readonly="readonly" style="width:100px; text-align:right;" name="bersih[]" value="<?php echo number_format($row->bersih, 2, ",", ".") ;?>">
                                        </td>
                                        <td>
                                           <input class="form-control detail" id="no-harga<?php echo $i;?>" readonly="readonly" style="width:100px; text-align:right;" name="harga[]" value="<?php echo number_format($row->harga, 0, ",", ".") ;?>">
                                        </td>
                                        <td>
                                            <input class="form-control detail total<?php echo $i;?>" id="no-jumlah<?php echo $i;?>" readonly="readonly" style="width:150px; text-align:right;"  name="jumlah[]" value="<?php echo number_format($row->total_harga, 0, ",", ".") ;?>">
                                        </td>
                                                                  
                                  </tr>
                                <?php 
                                $i++;
                                }
                                }else{  
                                ?>
                                <tr id="0">
                                    <td align="center" valign="center" style="width:30px;">
                                        <input type="checkbox"class="detail" id="chk-box0">
                                    </td>
                                     <td> 
                                        <button id="btn-sync-a0" type="button" class="btn btn-sync btn-sm detail" value="0" >
                                            <p id="sync-a0" class="fa  fa-rotate-right" style="margin:0 0 0px;"></p>
                                            <p id="de-sync-a0" class="fa  fa-refresh" style="margin:0 0 0px;display:none;" ></p>
                                        </button>
                                    </td>
                                    <td>
                                        <div class="input-group custom-search-form">
                                         <input class="form-control detail" id="no-spb0" readonly="readonly"  style="cursor:pointer;width:250px;   " name="spb[]" value="" >
                                        <input type='hidden' class="form-control" id="hid-no-spb0" readonly="readonly"  style="width:250px;   " name="hid_spb[]" value="">

                                        <span class="input-group-btn">
                                            <button id="btn-spb" class="btn btn-default detail" type="button" >
                                                <i class="fa fa-chevron-down"></i>
                                            </button>
                                        </span>
                                        </div>                                   
                                     </td>
                                     <td>
                                         <input class="form-control detail" id="no-brutto0" readonly="readonly"  style="width:100px; text-align:right;" name="brutto[]">
                                    </td>
                                    <td>
                                        <input class="form-control detail" id="no-tarra0" readonly="readonly"  style="width:100px; text-align:right;" name="tarra[]">
                                    </td>
                                  
                                   
                                    <td>
                                        <input class="form-control detail" id="no-potongan0" readonly="readonly" style="width:100px; text-align:right;"  name="potongan[]">
                                    </td>
                                    <td>
                                        <input class="form-control detail" id="no-bersih0" readonly="readonly" style="width:100px; text-align:right;" name="bersih[]">
                                    </td>
                                    <td>
                                       <input class="form-control detail" id="no-harga0" readonly="readonly" style="width:100px; text-align:right;" name="harga[]">
                                    </td>
                                    <td>
                                        <input class="form-control detail total0" id="no-jumlah0" readonly="readonly" style="width:150px; text-align:right;"  name="jumlah[]">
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
                            <label>TTD,</label>
                            <div class="input-group custom-search-form">
                                <input <?php echo $buttonDisabled;?> class="form-control detail" id="kode_npk1" name="kode_npk1" placeholder="NPK" value="<?php if(isset($kode_npk1)){ echo $kode_npk1; } ?>">
                                <span class="input-group-btn">
                                    <button <?php echo $buttonDisabled;?> id="btn-npk1" class="btn btn-default btn-modal detail" type="button" url="<?php echo site_url('payroll/get_biodata_short'); ?>" label="LIST NPK" attr-required="#input-site-id" attr-coloumn="input-site-id" attr-table="no_npk#nama#nama_jabatan" attr-target="npk_list1" attr-param="util_auth=1">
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
                </div>
                 <div class="row">&nbsp;</div>
                 <div class="row">
                <div class="col-lg-6 col-md-5">
                    <button title="Tambah baris" id="btn-add-row" type="button" class="btn btn-primary btn-sm detail" data-toggle="tooltip" data-placement="top" title="Tambah Baris"  <?php echo $buttonDisabled;?> >
                        <p class="fa fa-plus" style="margin:0 0 0px;"></p>
                    </button>
                   
                    <a id='cetak-action' href="#" style="color:white;" title="Cetak ke layar data Invoice">
                        <button type="button"  class="btn btn-primary btn-sm" >
                            <p class="fa fa-file-text" style="margin:0 0 0px;"></p>
                        </button>
                    </a>
                    <a id='cetak-action2' href="#" style="color:white;" title="Cetak ke layar kwitansi">
                        <button type="button" title="Cetak Kwitansi" class="btn btn-primary btn-sm" >
                            <p class="fa fa-file-text" style="margin:0 0 0px;"></p>
                        </button>
                    </a>
                    <a id='cetak-action3' href="#" style="color:white;" title="Cetak ke layar kwitansi PPNs">
                        <button type="button" title="Cetak Kwitansi PPN" class="btn btn-primary btn-sm" >
                            <p class="fa fa-file-text" style="margin:0 0 0px;"></p>
                        </button>
                    </a>
                    <a href="<?php echo site_url('sales/formInvoice');?>" title="Tambah Baru" id="btn-new"  class="btn btn-primary btn-sm">
                    <p class="fa fa-pencil" style="margin:0 0 0px;"></p>
                </a>
                    <!--<button type="button" class="btn btn-primary btn-sm" ><p class="fa fa-print" style="margin:0 0 0px;"></p></button>-->
                    <button id="btn-delete" title="Hapus" redirect="<?php echo site_url('sales/formInvoice');?>" name="input-invoice-id##null" type="button" class="btn btn-danger btn-sm detail" <?php echo $buttonDisabled;?> >
                        <p class="fa fa-trash-o" style="margin:0 0 0px;"></p>
                    </button>
                    <!--<button id="reset" type="reset" class="btn btn-danger" style="width:100px; margin-left:50%;">&nbsp;Reset </button>-->
                    <button title="Simpan" id="btnSimpan" type="button" class="btn btn-primary btn-sm detail"  <?php echo $buttonDisabled;?>  act="input-site-id#input-invoice-id">
                        <p class="fa fa-save" style="margin:0 0 0px;"></p>
                    </button>
                </div>
                <div class="col-lg-6 col-md-6">
                    <button id="btn-remove-row" type="button" class="btn btn-danger btn-sm detail" style="background-color:#dd4b39;" head="input-invoice-id" name="no-spb"  <?php echo $buttonDisabled;?> >Hapus Detail </button>
                    <!-- <button id="btn-remove-row-all" type="button" class="btn btn-danger btn-sm detail" style="background-color:#cb2027;"  name="input-invoice-id#null#null"  <?php echo $buttonDisabled;?> >Hapus Detail Keseluruhan </button> -->
                    <button id="btnBatal" name="urlBatal#input-invoice-id" type="button" class="btn btn-warning btn-sm" style="background-color:#C26304;">Batal Simpan</button>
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
                    <button class="btn btn-default" type="submit" id='search_modal' title='tbl-sel-id#searchModal1'>
                        <i class="fa fa-search"></i>
                    </button>                            
                    </span>
                </div>
            </div>
            <div id="modal-container">
                <div class="modal-body" style="max-height:420px; overflow-y:auto; cursor:pointer;">
                    <input type="hidden" id="tmp-no-lokasi">
                    <table  class="table table-hover" id="tbl-sel-id">
                        <tbody>
                            <?php 
                            foreach($site as $st){
                                if ($st->option_level == 0 || $st->option_level == 1 || $st->option_level == 2){
                                    echo '<tr style="background-color:#dff0d8; cursor:not-allowed;">';
                                }else{
                                    echo '<tr id="'.$st->kode_pt.'" attrname="'.$st->nama_pt.'" class="'.$st->no_lokasi.'">';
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


<div class="modal fade" id="spb-modal" tabindex="-1" role="dialog" aria-labelledby="spb-modal-label" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
                <br>
                <div class="input-group custom-search-form">                   
                    <input type="text" class="form-control" placeholder="Search..." name="filterModal" id="searchModal2" title="tbl-sel-id-mandor">
                    <span class="input-group-btn">
                    <button class="btn btn-default" type="submit" id='search_modal' title='tbl-sel-id-spb#searchModal2'>
                        <i class="fa fa-search"></i>
                    </button>                            
                    </span>
                </div>
            </div>
            <div id="modal-container">
                <div class="modal-body" style="max-height:420px; overflow-y:auto; cursor:pointer;">
                    <input type="text" id="temp-id-spb" style="display:none;" value="" />
                    <table  class="table table-hover" id="tbl-sel-id-spb">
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

<div class="modal fade" id="do-modal" tabindex="-1" role="dialog" aria-labelledby="do-modal-label" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
                <br>
                <div class="input-group custom-search-form">                   
                    <input type="text" class="form-control" placeholder="Search..." name="filterModal" id="searchModal3" title="tbl-sel-id-mandor">
                    <span class="input-group-btn">
                    <button class="btn btn-default" type="submit" id='search_modal' title='tbl-sel-id-do#searchModal3'>
                        <i class="fa fa-search"></i>
                    </button>                            
                    </span>
                </div>
            </div>
            <div id="modal-container">
                <div class="modal-body" style="max-height:420px; overflow-y:auto; cursor:pointer;">
                    <input type="text" id="temp-id-do" style="display:none;" value="" />
                    <table  class="table table-hover" id="tbl-sel-id-do">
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

<div class="modal fade" id="npk-modal" tabindex="-1" role="dialog" aria-labelledby="npk-modal-label" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
                <br>
                <div class="input-group custom-search-form">                   
                    <input type="text" class="form-control" placeholder="Search..." name="filterModal" id="searchModal4" title="tbl-sel-id-mandor">
                    <span class="input-group-btn">
                    <button class="btn btn-default" type="submit" id='search_modal' title='tbl-sel-id-npk#searchModal4'>
                        <i class="fa fa-search"></i>
                    </button>                            
                    </span>
                </div>
            </div>
            <div id="modal-container">
                <div class="modal-body" style="max-height:420px; overflow-y:auto; cursor:pointer;">
                    <input type="text" id="temp-id-do" style="display:none;" value="" />
                    <table  class="table table-hover" id="tbl-sel-id-npk">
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