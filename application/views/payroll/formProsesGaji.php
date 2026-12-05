 <?php
 $now = date('d/m/Y'); 
 $i=1;
 $buttonDisabled="";
if (isset($flag) && $flag == 2){
    $buttonDisabled="disabled";
}
 ?>
<style type="text/css">
    div.dataTables_wrapper { min-height: 300px; }
</style><script type="text/javascript" src="<?php echo base_url();?>js/popup_payroll.js"></script>
<script type="text/javascript" src="<?php echo base_url();?>js/prosesGaji.js"></script>
<script type="text/javascript" src="<?php echo base_url();?>js/crud.js"></script>
<h1 class="page-header">Transaksi Proses Gaji</h1>
 <h5><a href="<?php echo site_url('payroll');?>">Payroll</a> / <a href="<?php echo site_url('payroll/prosesGaji');?>">List Proses Gaji </a>/ Transaksi Proses Gaji</h5>
<div class="panel panel-default">
    <div class="panel-heading">
        <div class="row">
            <div class="col-md-12">
                <div class="form-inline">
                    <center>
                        <label style="font-size:24px;">Transaksi Proses Gaji</label>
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
            <form role="form" method="POST" class="form-submit" action="<?php echo site_url('payroll/postProsesGaji'); ?>" name="<?php echo site_url('payroll/tutupTransaksi'); ?>" sync="-1">
                <input type="hidden" value="<?php if (isset($tgl_ba)){echo trim('edit');}else{echo 'insert';}?>" id="aksi" name="aksi">
                <input type="hidden" id="urlGen" value="<?php echo site_url('payroll/genBAHK');?>">
                <input type="hidden" id="btnAksi" value="">
                <input type="hidden" id="urlBatal" value="<?php echo site_url("payroll/update_flag_prosesgaji"); ?>">
                <input type="hidden" id="urlTB" value="<?php echo site_url('payroll/tutup_buku');?>">    
                <input type="hidden" id="urlProses" value="<?php echo site_url('payroll/getProsesGaji');?>">   
                <input type="hidden" id="urlCetak" value="<?php echo site_url('payroll/cetakProsesGaji');?>">  
                <input type="hidden" id="urlDeleteSeluruh" value="<?php echo site_url("payroll/deleteGajiBarisSeluruh"); ?>">            
                <input type="hidden" id="urlDeleteHeading" value="<?php echo site_url("payroll/delete_prosesGaji"); ?>"> 
                <input type="hidden" id="statusgaji" value="<?php if (isset($status_gaji)){echo trim($status_gaji);}else{echo '2';}?>">    
                <div class="row">
                    <div class="col-md-4 col-lg-2 col-xs-3" >
                        <label><b>Domisili</b>  </label>
                        <label class="radio-inline">
                            <input type="radio" class="radio heading" name="lokasi2" id="optionlokasi21" value="1" <?php if(isset($lokasi)&&($lokasi=='1')){echo "checked ";}?> <?php if (isset($kode_pt)){echo trim('disabled="disabled"');}?>> HO
                        </label>
                        <label class="radio-inline">
                            <input type="radio" class="radio heading" name="lokasi2" id="optionlokasi22" value="2" <?php if(isset($lokasi)&&($lokasi=='2')){echo "checked ";}else if(!isset($lokasi)    ){echo "checked";}?> <?php if (isset($kode_pt)){echo trim('disabled="disabled"');}?>>Site
                        </label>
                    </div>
                </div>
                <div class="row">
                    &nbsp;
                </div>
                <div class="row">
                    <div class="col-lg-2 col-md-3">
                        <div class="form-group">
                            <label>PT / SITE</label>
                                <div class="input-group custom-search-form">
                                <input class="form-control heading" id="input-site-id"  name="site_id" value="<?php if (isset($kode_pt)){echo trim($kode_pt);}?>"<?php if (isset($flag)){echo trim('disabled="disabled"');}?>>
                                <span class="input-group-btn heading">
                                    <button id="btn-site" class="btn btn-default heading" type="button" url="<?php echo site_url("payroll/getSiteList"); ?>" <?php if (isset($flag)){echo trim('disabled="disabled"');}?>>
                                        <i class="fa fa-chevron-down"></i>
                                    </button>
                                </span>
                            </div>
                        </div>
                    </div>
                     <div class="col-lg-4 col-md-4">
                    <div class="form-group">
                        <label>&nbsp</label>
                            <input class="form-control" readonly="readonly" id="input-site-name" style=" cursor:none !important;" value="<?php if (isset($nama_pt)){echo trim($nama_pt);}?>" >
                    </div>
                </div>

                </div>
                <div class="row">
                    <div class="col-lg-5 col-md-12" >
                        <div class="form-group">
                            <label>No. BAHK</label>
                            <table width="100%">
                                <tr>
                                    <td><input id="input-bahk-id" class="form-control" readonly="readonly" style=" cursor:pointer !important; " name="no_ba" value="<?php if (isset($no_ba)){echo trim($no_ba);}?>"></td>
                                    <td style="padding-left:20px;"><button id="genBAHK" type="button" class="btn btn-danger btn-sm heading" <?php if (isset($no_ba)){echo trim("disabled");}?>>Proses No. BAHK</button></td>
                                    
                                </tr>
                            </table>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-7">
                        <div class="form-group">
                            <label>Tgl. BA</label>
                            <table width="100%">
                                <tr>
                                    <td><input type="input"  value="<?php if (isset($tgl_ba)){echo trim($tgl_ba);}else{echo $now;}?>" name="tgl_ba" class="form-control date heading" id="input-tgl-ba"  style="width:150px;display:inline;"  <?php if (isset($flag)){echo trim('disabled="disabled"');}?>> </td>                              
                                    
                                </tr>
                            </table>
                        </div>
                    </div>
                    <div class="col-lg-2 col-md-4">
                         <label></label>
                        <button id="prosesGaji" type="button" class="btn btn-success btn-lg heading" <?php if ((isset($flag))&&($flag=='2')) {echo trim('disabled="disabled"');}?>>PROSES GAJI</button>
                    </div>    
                </div>
                 <div class="row">
                    <div class="col-lg-5 col-md-12">
                        <div class="form-group">
                            <label>Periode gaji</label>
                            <table width="100%">
                                <tr>
                                    <td><input type="input"  value="<?php if (isset($periode_awal)){echo trim($periode_awal);}else{echo $now;}?>" class="form-control date heading" id="periodeAwal" name="periodeAwal"  style="width:150px;display:inline;" <?php if (isset($flag)){echo trim('disabled="disabled"');}?> >                              
                                    &nbsp;&nbsp;s/d&nbsp;&nbsp;
                                    <input type="input"  value="<?php if (isset($periode_akhir)){echo trim($periode_akhir);}else{echo $now;}?>" class="form-control date heading" id="periodeAkhir" name="periodeAkhir"  style="width:150px;display:inline;"  <?php if (isset($flag)){echo trim('disabled="disabled"');}?>> </td>                              
                                </tr>
                            </table>
                        </div>
                    </div>

                </div>
                <div class="row" >
                    <div class="col-xs-3" style="width:180px;">
                        <div class="panel panel-default">
                            <div class="panel-heading">
                                Status Aktivitas
                            </div>
                            <div class="panel-body">
                                <div class="form-group">
                                    <label class="radio-inline">
                                        <input type="radio" class="heading" name="statusAktifitas" id="optionsRadiosInline1" value="1" <?php if (isset($status_gaji) and ($status_gaji == '1')){echo trim("checked");}?> <?php if (isset($flag)){echo trim('disabled="disabled"');}?> >TIDAK
                                    </label>
                                    <label class="radio-inline">
                                        <input type="radio" class="heading" name="statusAktifitas" id="optionsRadiosInline2" value="2" <?php if (!isset($status_gaji) or ($status_gaji == '2')){echo trim("checked");}?>  <?php if (isset($flag)){echo trim('disabled="disabled"');}?> >YA
                                    </label>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-xs-8" style="text-align:right;">
                        <div class="form-group">
                          
                            <table width="100%">
                                <tr>
                                    <td><b><span style="font-size:25px;font-wight:bold">TOTAL :</span></b> <input class="form-control number" id="total" name="totalGaji"  style="width:250px;display:inline;font-size:24px;text-align:right;"  readonly="readonly" value="<?php if (isset($total)){echo trim($total);}?>">
                                        <input type="hidden" class="form-control number" id="txtTotal" name="txtTotalGaji"  style="width:250px;display:inline;font-size:24px;"  readonly="readonly" value="<?php if (isset($total)){echo trim($total);}?>" >
                                      </td>                            
                                  
                                </tr>
                            </table>
                        </div>
                    </div>
                </div>

                <div class="row">&nbsp;</div>
                  <div class="col-xs-12" style="margin-left:-14px;">
                     <div class="backdrop2"></div><div class="modals2"><img src="<?php echo base_url();?>/img/loading.gif" alt="" title="" /></div>
                    
                    <div id="table-temp1">
                    <table id="fixed-table" class="table table-striped table-bordered table-hover" style="margin-bottom:-5px;left:0px;">
                            <thead class="header">
                                <tr>
                                    <th style="text-align:center;" >Aktivitas</th>
                                    <th>Keterangan</th>
                                    <th style="text-align:center;">Lokasi</th> 
                                    <th>TM</th>                                   
                                    <th >HK</th>
                                    <th>Nilai</th>
                                    <th>Fisik</th>
                                    <th style="text-align:center;">Satuan</th>
                                    <th>Jabatan</th>  
                                    <th>Transport</th>  
                                    <th>Premi</th>  
                                    <th>Pudding</th> 
                                    <th>Makan</th> 
                                    <th>Lembur</th>
                                    <th>Pinalti</th>                                    
                                    
                           
                                </tr>
                            </thead>
                            <tbody id="body1-mandor-sel-id">
                                <?php 
                                if (isset($status_gaji) and ($status_gaji == '2')){
                                    $i=0;
                                    foreach ($detail as $row) {
                                        $i++;
                                            
                                    ?>
                                    <tr>
                                        <td>
                                            <input class="form-control" readonly="readonly"  style="width:150px;   text-align:center;" name="aktivitas[]" value="<?php echo $row->kode_activity ;?>">
                                        </td>
                                         <td>
                                             <input class="form-control" readonly="readonly"  style="width:500px; " name="keterangan[]" value="<?php echo trim($row->nama_aktifitas) ;?>">
                                        </td>
                                        <td>
                                            <input class="form-control" readonly="readonly"  style="width:100px; text-align:center;" name="lokasi[]" value="<?php echo $row->kode_blok ;?>">
                                        </td>
                                        <td>
                                            <input class="form-control" readonly="readonly"  style="width:50px; text-align:center;" name="tm[]" value="<?php echo $row->tm ;?>">
                                        </td>
                                       
                                        <td>
                                            <input class="form-control" readonly="readonly" style="width:60px; text-align:right;"  name="hk[]" value="<?php echo number_format($row->hk , 1, ",", ".");?>">
                                        </td>
                                        <td>
                                            <input class="form-control" readonly="readonly" style="width:100px; text-align:right;" name="nilai[]" value="<?php echo number_format($row->nilai_hk, 0, ",", ".");?>">
                                        </td>
                                        <td>
                                           <input class="form-control" readonly="readonly" style="width:100px; text-align:right;" name="fisik[]" value="<?php echo number_format($row->fisik_hasil, 2, ",", ".") ;?>">
                                        </td>
                                        <td>
                                            <input class="form-control" readonly="readonly" style="width:100px; text-align:center;"  name="satuan[]" value="<?php echo $row->satuan ;?>">
                                        </td>
                                        
                                        <td>
                                            <input class="form-control" readonly="readonly" style="width:100px; text-align:right;" name="jabatan[]" value="<?php echo number_format($row->t_jabatan, 0, ",", ".") ;?>">
                                        </td>
                                        <td>
                                            <input class="form-control" readonly="readonly" style="width:100px; text-align:right;" name="transport[]" value="<?php echo number_format($row->t_transport, 0, ",", ".") ;?>">
                                        </td>
                                        <td>
                                            <input class="form-control" readonly="readonly" style="width:100px; text-align:right;" name="premi[]" value="<?php echo number_format($row->premi, 0, ",", ".") ;?>">
                                        </td>
                                        <td>
                                            <input class="form-control" readonly="readonly" style="width:100px; text-align:right;" name="puding[]" value="<?php echo number_format((int)$row->puding, 0, ",", ".") ;?>">
                                        </td>
                                        <td>
                                            <input class="form-control" readonly="readonly" style="width:100px; text-align:right;" name="makan[]" value="<?php echo number_format((int)$row->t_makan, 0, ",", ".") ;?>">
                                        </td>
                                        <td>
                                            <input class="form-control" readonly="readonly" style="width:100px; text-align:right;" name="lembur[]" value="<?php echo number_format($row->lembur, 0, ",", ".") ;?>">
                                        </td>   
                                        <td>
                                            <input class="form-control" readonly="readonly" style="width:100px; text-align:right;" name="pinalti[]" value="<?php echo number_format($row->pinalti, 0, ",", ".") ;?>">
                                            <input type="hidden" class="form-control" readonly="readonly" style="width:100px; text-align:right;" name="bulan_tanam[]" value="<?php echo $row->bulan_tanam ;?>">
                                            <input type="hidden" class="form-control" readonly="readonly" style="width:100px; text-align:right;" name="tahun_tanam[]" value="<?php echo $row->tahun_tanam ;?>">

                                            <input type="hidden" class="form-control" readonly="readonly" style="width:100px; text-align:right;" name="periode_panen[]" value="<?php echo $row->periode_panen ;?>">
                                        </td>                            
                                  </tr>
                                <?php 
                                }
                                }else{  
                                ?>
                                <tr>
                                    <td>
                                        <input class="form-control" readonly="readonly"  style="width:150px;   " name="aktivitas[]" >
                                    </td>
                                     <td>
                                         <input class="form-control" readonly="readonly"  style="width:500px; " name="keterangan[]">
                                    </td>
                                    <td>
                                        <input class="form-control" readonly="readonly"  style="width:100px; " name="lokasi[]">
                                    </td>
                                    <td>
                                        <input class="form-control" readonly="readonly"  style="width:50px; text-align:center;" name="tm[]">
                                    </td>
                                   
                                    <td>
                                        <input class="form-control" readonly="readonly" style="width:60px; "  name="hk[]">
                                    </td>
                                    <td>
                                        <input class="form-control" readonly="readonly" style="width:100px; " name="nilai[]">
                                    </td>
                                    <td>
                                       <input class="form-control" readonly="readonly" style="width:100px; " name="fisik[]">
                                    </td>
                                    <td>
                                        <input class="form-control" readonly="readonly" style="width:100px; "  name="satuan[]">
                                    </td>
                                    <td>
                                        <input class="form-control" readonly="readonly" style="width:100px; " name="transport[]">
                                    </td>
                                    <td>
                                        <input class="form-control" readonly="readonly" style="width:100px; " name="jabatan[]">
                                    </td>
                                    <td>
                                        <input class="form-control" readonly="readonly" style="width:100px; " name="premi[]">
                                    </td>
                                    <td>
                                        <input class="form-control" readonly="readonly" style="width:100px; " name="puding[]">
                                    </td>
                                    <td>
                                        <input class="form-control" readonly="readonly" style="width:100px; " name="makan[]">
                                    </td>
                                    <td>
                                        <input class="form-control" readonly="readonly" style="width:100px; " name="lembur[]">
                                    </td>
                                     <td>
                                        <input class="form-control" readonly="readonly" style="width:100px; " name="pinalti[]">
                                        <input type="hidden" class="form-control" readonly="readonly" style="width:100px; text-align:right;" name="bulan_tanam[]" value="">
                                        <input type="hidden" class="form-control" readonly="readonly" style="width:100px; text-align:right;" name="tahun_tanam[]" value="">
                                        <input type="hidden" class="form-control" readonly="readonly" style="width:100px; text-align:right;" name="periode_panen[]" value="">
                                    </td>
                                    
                                    
                                </tr>
                                <?php } ?>
                            </tbody>
                        </table>
                </div>
                <div id="table-temp2">
                        * Uang pisan dan uang cuti
                        <table id="fixed-table2" class="table table-striped table-bordered table-hover" style="margin-bottom:-5px;">
                            <thead class="header">
                                <tr>
                                    <th>NPK</th>
                                    <th>Nama</th>
                                    <th>HK</th>
                                    <th>Gaji Pokok</th>
                                    <th>Tunjangan</th>
                                    <th>Potongan</th>
                                    <th>Lembur</th>
                                    <th>Uang Pisah</th>
                                    <th>Uang Cuti</th>
                                    <th>Total</th>
                                </tr>
                            </thead>
                            <tbody id="body2-mandor-sel-id">
                                <?php 
                                if (isset($status_gaji) and ($status_gaji == '1')){
                                    $i=0;
                                    foreach ($detail_bulanan as $row) {
                                        $i++;
                                        $tunjangan = (int)$row->t_jabatan + (int)$row->t_makan + (int)$row->t_jkk_prs + (int)$row->t_jkm_prs + (int)$row->t_jht_prs + (int)$row->t_jks_prs + (int)$row->t_transport + (int)$row->t_lain;
                                        $potongan = (int)$row->p_jkk_prs + (int)$row->p_jkm_prs + (int)$row->p_jht_prs + (int)$row->p_jks_prs + (int)$row->p_jks_kry + (int)$row->p_jht_kry +  (int)$row->p_lain;
                                        $subTotal = (int)$row->gaji_pokok + $tunjangan + (int)$row->lembur + (int)$row->uang_pisah + (int)$row->uang_cuti - $potongan;    
                                  ?>
                                    <tr>
                                        <td>
                                            <input class="form-control" readonly="readonly"  style="width:150px;   " name="no_npk[]" value="<?php echo $row->no_npk ;?>">
                                        </td>
                                        <td>
                                            <input class="form-control" readonly="readonly"  style="width:250px; " name="nama[]" value="<?php echo $row->nama_karyawan ;?>" >
                                        </td>
                                        <td>
                                            <input class="form-control" readonly="readonly" style="width:60px; text-align:right;"  name="hk[]" value="<?php echo number_format($row->hk , 1, ",", ".");?>">
                                        </td>
                                        <td>
                                           <input class="form-control" readonly="readonly"  style="width:100px; text-align:right;" name="gaji_pokok[]" value="<?php echo number_format($row->gaji_pokok, 0, ",", ".") ;?>">
                                        </td>                                     
                                        <td>
                                            <input class="form-control" readonly="readonly" style="width:150px; text-align:right;"  name="tunjangan[]" value="<?php echo number_format($tunjangan, 0, ",", ".") ;?>">
                                        </td>
                                        <td>
                                           <input class="form-control" readonly="readonly" style="width:100px; text-align:right;" name="potongan[]" value="<?php echo number_format($potongan, 0, ",", ".") ;?>" >
                                        </td> 
                                        <td>
                                            <input class="form-control" readonly="readonly" style="width:100px; text-align:right;" name="lembur[]" value="<?php echo number_format($row->lembur, 0, ",", ".") ;?>">
                                        </td>
                                        <td>
                                            <input class="form-control detail currency"  style="width:100px; text-align:right;" <?php echo $buttonDisabled;?> name="uang_pisah[]" id="uang_cuti" value="<?php echo number_format($row->uang_pisah, 0, ",", ".") ;?>">
                                        </td>
                                        <td>
                                            <input class="form-control detail currency"  style="width:100px; text-align:right;" <?php echo $buttonDisabled;?> name="uang_cuti[]" id="uang_pisah" value="<?php echo number_format($row->uang_cuti, 0, ",", ".") ;?>">
                                        </td>    
                                        <td>
                                           <input class="form-control"  readonly="readonly" style="width:100px; text-align:right;" name="subtotal[]" id="subtotal" value="<?php echo number_format($subTotal, 0, ",", ".");?>">
                                        </td>                                                             
                                    </tr>
                                    <?php
                                    }
                                }else{

                                ?>                             
                                <tr>
                                    <td>
                                        <input class="form-control" readonly="readonly"  style="width:150px;   " name="no_npk[]" >
                                    </td>
                                     <td>
                                        <input class="form-control" readonly="readonly"  style="width:250px; " name="nama[]" >
                                    </td>
                                    <td>
                                        <input class="form-control" readonly="readonly" style="width:60px; text-align:right;"  name="hk[]" >
                                    </td>
                                    <td>
                                       <input class="form-control" readonly="readonly"  style="width:100px; " name="lokasi[]">
                                    </td>                                     
                                    <td>
                                        <input class="form-control" readonly="readonly" style="width:150px; "  name="tunjangan[]" >
                                    </td>
                                    <td>
                                       <input class="form-control" readonly="readonly" style="width:100px; " name="potongan[]" >
                                    </td> 
                                    <td>
                                        <input class="form-control" readonly="readonly" style="width:100px; " name="lembur[]">
                                    </td>
                                    <td>
                                        <input class="form-control currency detail" readonly="readonly" style="width:100px; " name="uang_pisah[]" id="uang_pisah">
                                    </td>
                                    <td>
                                        <input class="form-control currency detail"  style="width:100px; " name="uang_cuti[]" id="uang_cuti" id="uang_cuti">
                                    </td>   
                                    <td>
                                       <input class="form-control"  style="width:100px; " name="subtotal[]" >
                                    </td>                                                             
                                </tr>
                                <?php } ?>
                            </tbody>    
                        </table>
                    </div>
                </div>
                <div class="col-xs-12">
                    <p id="jml">Jumlah Baris : <?php echo $i;?></p>
                </div>
                <div class='row'></div>
                <div class="col-sm-2 col-md-4 col-lg-2 col-xs-2">
                    <div class="form-group">
                        <label class='lbl-td1'>KTU,</label>
                        <div class="input-group custom-search-form">
                            <input <?php echo $buttonDisabled; ?> class="form-control detail" id="input-npk1" name="no_npk1" placeholder="NPK" value="<?php if(isset($no_npk1)){ echo $no_npk1; } ?>">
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
                        <label class='lbl-td2'>Ka. Gudang,</label>
                        <div class="input-group custom-search-form">
                            <input <?php echo $buttonDisabled; ?> class="form-control detail" id="input-npk2" name="no_npk2" placeholder="NPK" value="<?php if(isset($no_npk2)){ echo $no_npk2; }?>">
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
                        <label class='lbl-td3'>Penerima,</label>
                        <div class="input-group custom-search-form">
                            <input <?php echo $buttonDisabled; ?> class="form-control detail" id="input-npk3" name="no_npk3" placeholder="NPK" value="<?php if(isset($no_npk3)){ echo $no_npk3; }?>">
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
                        <label class='lbl-td4'>Penerima,</label>
                        <div class="input-group custom-search-form">
                            <input <?php echo $buttonDisabled; ?> class="form-control detail" id="input-npk4" name="no_npk4" placeholder="NPK" value="<?php if(isset($no_npk4)){ echo $no_npk4; }?>">
                            <span class="input-group-btn">
                                <button <?php echo $buttonDisabled; ?> id="btn-npk4" class="btn btn-default btn-modal detail" type="button" url="<?php echo site_url('payroll/get_biodata_short'); ?>" label="LIST NPK" attr-required="" attr-coloumn="" attr-table="no_npk#nama" attr-target="list_npk4" attr-param="util_auth=1">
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
                        <label class='lbl-td5'>Penerima,</label>
                        <div class="input-group custom-search-form">
                            <input <?php echo $buttonDisabled; ?> class="form-control detail" id="input-npk5" name="no_npk5" placeholder="NPK" value="<?php if(isset($no_npk5)){ echo $no_npk5; }?>">
                            <span class="input-group-btn">
                                <button <?php echo $buttonDisabled; ?> id="btn-npk5" class="btn btn-default btn-modal detail" type="button" url="<?php echo site_url('payroll/get_biodata_short'); ?>" label="LIST NPK" attr-required="" attr-coloumn="" attr-table="no_npk#nama" attr-target="list_npk5" attr-param="util_auth=1">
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
               <!-- <button id="btn-add-row" type="button" class="btn btn-primary btn-sm" data-toggle="tooltip" data-placement="top" title="Tambah Baris">
                    <p class="fa fa-plus" style="margin:0 0 0px;"></p>
                </button> --> 
                <!--
                <button id="btn-remove-row" type="button" class="btn btn-primary btn-sm" data-toggle="tooltip" data-placement="top" title="Hapus Baris">
                    <p class="fa fa-minus" style="margin:0 0 0px;"></p>
                </button>
                --> 
                     
               <!-- <button type="button" class="btn btn-primary btn-sm" ><p class="fa fa-file-text" style="margin:0 0 0px;"></p></button>-->
                <!--<button type="button" class="btn btn-primary btn-sm" ><p class="fa fa-print" style="margin:0 0 0px;"></p></button>-->
                <!--<button id="btn-hapus-detail" type="button" class="btn btn-danger btn-sm" style="background-color:#dd4b39;">Hapus Detail </button>-->
                    <div class="col-lg-6 col-md-5">
                    <a id='cetak-action1' href="#" name='1' class="cetak_bulanan" style="color:white;" title="pay_trans2.5">
                        <button type="button" class="btn btn-primary btn-sm" >
                            <p class="fa fa-file-text" style="margin:0 0 0px;"></p>
                        </button>
                    </a>
                    <a id='cetak-action2' href="#" name='2' class="cetak_aktivitas" style="color:white;" title="pay_trans2.1">
                        <button type="button"  class="btn btn-primary btn-sm" >
                            <p class="fa fa-file-text" style="margin:0 0 0px;"></p>
                        </button>
                    </a>
                    <a id='cetak-action3' href="#" name='1' class="cetak_aktivitas"  style="color:white;" title="pay_trans2.2">
                        <button type="button"  class="btn btn-primary btn-sm" >
                            <p class="fa fa-file-text" style="margin:0 0 0px;"></p>
                        </button>
                    </a>
                    <a id='cetak-action4' href="#" name='4' class="cetak_aktivitas" style="color:white;" title="pay_trans2.3">
                        <button type="button" class="btn btn-primary btn-sm" >
                            <p class="fa fa-file-text" style="margin:0 0 0px;"></p>
                        </button>
                    </a>
                    <a id='cetak-action5' href="#" name='3' class="cetak_aktivitas"  style="color:white;" title="pay_trans2.4">
                        <button type="button"  class="btn btn-primary btn-sm" >
                            <p class="fa fa-file-text" style="margin:0 0 0px;"></p>
                        </button>
                    </a>
                <a href="<?php echo site_url('payroll/formProsesGaji');?>" title="Tambah Baru" id="btn-new"  class="btn btn-primary btn-sm " >
                <p class="fa fa-pencil" style="margin:0 0 0px;"></p>
                </a>
                <!--<button type="button" class="btn btn-primary btn-sm" ><p class="fa fa-print" style="margin:0 0 0px;"></p></button>-->
                <button id="btn-delete" title="Hapus" redirect="<?php echo site_url('payroll/formProsesGaji');?>" name="input-bahk-id##null" type="button" class="btn btn-danger btn-sm detail" <?php if (isset($flag) && $flag=='2'){echo trim('disabled="disabled"');}?>>
                    <p class="fa fa-trash-o" style="margin:0 0 0px;"></p>
                </button>
                <!--<button id="reset" type="reset" class="btn btn-danger" style="width:100px; margin-left:50%;">&nbsp;Reset </button>-->
                <button title="Simpan" id="btnSimpan" type="button" class="btn btn-primary btn-sm detail" <?php if (isset($flag) && $flag=='2'){echo trim('disabled="disabled"');}?>>
                    <p class="fa fa-save" style="margin:0 0 0px;"></p>
                </button>
            </div>
            <div class="col-lg-6 col-md-7">
                <button id="btn-remove-row-all" type="button" class="btn btn-danger btn-sm detail" style="background-color:#cb2027;" name="input-bahk-id#periodeAwal#periodeAkhir#optionsRadiosInline" <?php if (isset($flag) && $flag=='2'){echo trim('disabled="disabled"');}?>>Hapus Detail Keseluruhan </button>
                <button id="btnBatal" name="urlBatal#input-bahk-id#periodeAwal#periodeAkhir#optionsRadiosInline#optionlokasi2" type="button" class="btn btn-warning btn-sm" style="background-color:#C26304;">Batal Simpan</button>                
                <button id="tutupBuku" type="button"  class="btn btn-primary btn-sm" style="width:100px;" >Tutup Buku</button>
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


