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
 
?>

<style type="text/css">
    div.dataTables_wrapper { min-height: 300px; }
</style>
<script type="text/javascript" src="<?php echo base_url();?>js/crud.js"></script>
<script type="text/javascript" src="<?php echo base_url();?>js/popup_accounting.js"></script>
<script type="text/javascript" src="<?php echo base_url();?>js/skp.js"></script>

<h1 class="page-header">Setup Alat Berat & Kendaraan Pabrik</h1>
 <h5><a href="<?php echo site_url('pabrik/setup_kendaraan_pabrik');?>">pabrik</a> / Setup Alat Berat & Kendaraan Pabrik</h5>
<div class="panel panel-default">
    <div class="panel-heading">
       <div class="row">
            <div class="col-md-12">
                <div class="form-inline">
                    <center>
                        <label style="font-size:24px;"><h2 class='title'>Setup Alat Berat & Kendaraan Pabrik</h2></label>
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
            <form role="form" method="POST" class="form-submit" action="<?php echo site_url('accounting/pp_post'); ?>" sync="-1">
                <input type="hidden" value="<?php if (isset($no_ttg)){echo trim('edit');}else{echo 'insert';}?>" id="aksi" name="aksi">
                <input id="input-user-id" style="display:none;" value="<?php echo $this->session->userdata['logged_in']['iduser']; ?>">
                <input id="input-month-id" style="display:none;" value="<?php echo date("m"); ?>">
                <input id="input-year-id" style="display:none;" value="<?php echo  date("Y"); ?>">
                <input type="hidden" id="flag" value="<?php if (isset($status)){echo trim($status);}else{echo "1";}?>">
                <input type="hidden" id="urlBatal" value="<?php echo site_url("accounting/update_flag_pp"); ?>">
                <input type="hidden" id="urlDelete" value="<?php echo site_url("accounting/pp_delete_detail"); ?>">
                <input type="hidden" id="selectedRow" value="">
                <input type="hidden" id="urlCetak" value="<?php echo site_url("accounting/cetak_pp"); ?>">              
                <input type="hidden" id="urlDeleteHeading" value="<?php echo site_url("accounting/delete_pp"); ?>"> 
              <div class="row">
                    <div class="col-lg-6" style="margin-left:-15px;">
                        <div class="col-lg-4 col-md-6">
                            <label>PT / SITE</label>
                            <div class="input-group custom-search-form">
                                <input class="form-control" id="input-site-id"  name="kode_pt" style="background-color:white !important;" value="<?php if (isset($kode_pt)){echo trim($kode_pt);}?>">
                                <span class="input-group-btn">
                                    <button id="btn-site" class="btn btn-default" type="button" url="<?php echo site_url("payroll/getSiteList"); ?>">
                                        <i class="fa fa-chevron-down"></i>
                                    </button>
                                </span>
                            </div>
                        </div>
                         <div class="col-lg-8 col-md-9">
                            <div class="form-group">
                                <label>&nbsp</label>
                                    <input class="form-control" readonly="readonly" id="input-site-name" style=" cursor:none !important; background-color:white !important;" value="<?php if (isset($nama_pt)){echo trim($nama_pt);}?>">
                            </div>
                        </div>
                         <div class="col-md-8">
                            <div class="form-group">
                                <label>No. Transaksi</label>
                                    <br><input class="form-control heading"  id="no_transaksi" style="background-color:white !important;" name="no_transaksi" value="<?php if (isset($no_transaksi)){echo trim($no_transaksi);}?>"  <?php echo $headDisabled;?> ></td>
                            </div>
                        </div>
                         <div class="col-md-4">
                            <div class="form-group">
                                <label>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</label><br>
                                <input class="form-control  heading"  disabled id="ket_no"  name="ket_no" value="No. Asset Salah">
                            </div>
                         </div>  
                         <div class="col-md-12" >
                            
                        </div>
                    </div>
                    <div class="col-lg-6" style="margin-left:-15px;">
                        <div class="col-lg-12 col-md-12"><br>
                            <div class="pembungkus" style="padding:5px;">
                            <div class="row">
                                <div class="col-md-12">
                                    <div class="form-inline pembungkus-lokasi" style="float:left;">
                                         <label>Status : </label>                    
                                            <div class="form-group">  
                                                <div class="col-lg-4">                                  
                                                  <input type="radio" name="optionStatus" readonly="readonly" disabled class="heading" id="optionStatus1" value="1" checked>Operasi  
                                                </div>
                                                <div class="col-lg-4">  
                                                    <input type="radio" name="optionStatus" readonly="readonly" disabled class="heading" id="optionStatus2" value="2" >Stand By            
                                                </div>
                                                <div class="col-lg-4">    
                                                    <input type="radio" name="optionStatus" readonly="readonly" disabled class="heading" id="optionStatus2" value="3" >Repairing    
                                                </div>
                                                <div class="col-lg-4">                                        
                                                     <input type="radio" name="optionStatus" readonly="readonly" disabled class="heading" id="optionStatus2" value="4" >Waiting Tools 
                                                </div>
                                                <div class="col-lg-4">                                        
                                                    <input type="radio" name="optionStatus" readonly="readonly" disabled class="heading" id="optionStatus2" value="5" s>Waiting Mekanik  
                                                </div>
                                                <div class="col-lg-4">                               
                                                    <input type="radio" name="optionStatus" readonly="readonly" disabled class="heading" id="optionStatus2" value="6" >Waiting S.Part  </label>       
                                                </div>
                                                <div class="col-lg-4">                                     
                                                    <input type="radio" name="optionStatus" readonly="readonly" disabled  class="heading" id="optionStatus2" value="7" >Waiting
                                                </div> 
                                            </div>
                                           
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                   
                </div>  
                <div class="row" >
                    <div class="col-lg-6" style="margin-left:-15px;">
                       
                    </div>
                    <div class="col-lg-6">                
                          
                     </div>    
                                      
                </div>
                <div class="row">
                    <div class="col-lg-2">
                    <div class="form-group">
                            <label>Tanggal</label>
                                <input class="form-control date heading"  id="tanggal" style="background-color:white !important;" name="tanggal" value="<?php if (isset($tanggal)){echo trim($tanggal);}else{echo $now;}?>" <?php echo $buttonDisabled;?> >
                        </div>
                    </div>
                     <div class="col-md-2">
                            <label>Kategori</label>
                            <div class="input-group custom-search-form">
                                <input class="form-control site heading" readonly="readonly" id="kategori" style=" cursor:pointer !important; background-color:white !important;" url="<?php echo site_url("accounting/list_dept"); ?>" name="kategori" value="<?php if (isset($dept)){echo trim($dept);}else{ echo "-";}?>"  <?php echo $headDisabled;?> ></td>
                             <span class="input-group-btn">
                                <button id="btn-kategori" class="btn btn-default" type="button" url="<?php echo site_url("accounting/list_dept"); ?>">
                                    <i class="fa fa-chevron-down"></i>
                                </button>
                            </span>
                        </div>
                    </div>
                     <div class="col-xs-2">
                        <div class="form-group">
                            <label>&nbsp</label>
                                <input class="form-control" readonly="readonly" id="input-kategori-name" style=" cursor:none !important; background-color:white !important;" value="<?php if (isset($nama_dept)){echo trim($nama_dept);}else{ echo "-";}?>">
                        </div>  
                    </div> 
                    <div class="col-lg-6 col-md-3" >
                        <div class="form-group">
                            <label>Nama Alat</label>
                                <input class="form-control  heading"  id="nama_alat" style="background-color:white !important;" name="nama_alat" value="<?php if (isset($noref)){echo trim($noref);}?>" <?php echo $buttonDisabled;?> >
                        </div>
                    </div>   
                        
                </div>   
                <div class="row">
                    <div class="col-lg-3 col-md-12" >
                        <div class="form-group">
                            <label>No. Seri</label>
                                <input class="form-control  heading"  id="no_seri" style="background-color:white !important;" name="no_seri" value="<?php if (isset($noref)){echo trim($noref);}?>" <?php echo $buttonDisabled;?> >
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-12" >
                        <div class="form-group">
                            <label>No. Polisi</label>
                                <input class="form-control  heading"  id="no_polisi" style="background-color:white !important;" name="no_polisi" value="<?php if (isset($noref)){echo trim($noref);}?>" <?php echo $buttonDisabled;?> >
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-12" >
                        <div class="form-group">
                            <label>No. Mesin</label>
                                <input class="form-control  heading"  id="no_mesin" style="background-color:white !important;" name="no_mesin" value="<?php if (isset($noref)){echo trim($noref);}?>" <?php echo $buttonDisabled;?> >
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-12" >
                        <div class="form-group">
                            <label>Merek</label>
                                <input class="form-control  heading"  id="no_polisi" style="background-color:white !important;" name="Merek" value="<?php if (isset($noref)){echo trim($noref);}?>" <?php echo $buttonDisabled;?> >
                        </div>
                    </div>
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
                                <th>Kode</th>  
                                <th>Nama</th>                        
                                <th>Start</th>
                                <th>ID</th>
                                <th>Hari </th>
                                <th>Hour</th>
                                <th>Man</th>
                                <th>Plan.Akhir</th>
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
                                    <tr id="0">
                                        <td class="bottom">
                                            <input id="chk-brbox<?php echo $i;?>" type="checkbox" class="detail" />
                                        </td>
                   
                                        <td>                                                                             
                                            <div class="input-group custom-search-form">
                                                <input id="input-kode<?php echo $i;?>"  name="kode[]"   class="form-control detail notempty" style="cursor:pointer !important;width:100px;"  <?php echo $buttonDisabled;?>>                       
                                                <span class="input-group-btn">
                                                    <button id="btn-kode<?php echo $i;?>" class="btn btn-default detail" type="button" <?php echo $buttonDisabled;?>>
                                                        <i class="fa fa-chevron-down"></i>
                                                    </button>
                                                </span>
                                            </div>    
                                        </td>
                                        
                                        <td>
                                           <input id="input-nama<?php echo $i;?>" readonly="readonly" name="nama[]"  class="form-control detail width-300"  <?php echo $buttonDisabled;?>>
                                        </td>
                                        <td>
                                           <input id="input-start<?php echo $i;?>"  name="start[]"  class="form-control detail width-100"  <?php echo $buttonDisabled;?>>
                                        </td>
                                        <td>
                                           <input id="input-id<?php echo $i;?>"  name="id[]"  class="form-control detail width-80"  <?php echo $buttonDisabled;?>>
                                        </td>
                                        <td>
                                           <input id="input-hari<?php echo $i;?>"  name="hari[]"  class="form-control detail width-80"  <?php echo $buttonDisabled;?>>
                                        </td>
                                        <td>
                                           <input id="input-hour<?php echo $i;?>"  name="hour[]"  class="form-control detail width-100"  <?php echo $buttonDisabled;?>>
                                        </td>
                                        <td>
                                           <input id="input-man<?php echo $i;?>"  name="man[]"  class="form-control detail width-80"  <?php echo $buttonDisabled;?>>
                                        </td>
                                        <td>
                                           <input id="input-end<?php echo $i;?>" readonly="readonly" name="end[]"  class="form-control detail width-100"  <?php echo $buttonDisabled;?>>
                                        </td>

          
                                    </tr>
                                    <?php
                                    $i++;
                                    }
                                }else{
                                ?>
                                    <tr id="0">
                                        <td class="bottom">
                                            <input id="chk-brbox0" type="checkbox" class="detail" />
                                        </td>
                   
                                        <td>                                                                             
                                            <div class="input-group custom-search-form">
                                                <input id="input-kode0"  name="kode[]"   class="form-control detail notempty" style="cursor:pointer !important;width:100px;"  <?php echo $buttonDisabled;?> value="-">                       
                                                <span class="input-group-btn">
                                                    <button id="btn-kode0" class="btn btn-default detail" type="button" <?php echo $buttonDisabled;?>>
                                                        <i class="fa fa-chevron-down"></i>
                                                    </button>
                                                </span>
                                            </div>    
                                        </td>
                                        
                                        <td>
                                           <input id="input-nama0" readonly="readonly" name="nama[]"  class="form-control detail width-300"  <?php echo $buttonDisabled;?> value="-">
                                        </td>
                                        <td>
                                           <input id="input-start0"  name="start[]"  class="form-control detail width-100"  <?php echo $buttonDisabled;?> value="-">
                                        </td>
                                        <td>
                                           <input id="input-id0"  name="id[]"  class="form-control detail width-80"  <?php echo $buttonDisabled;?> value="-">
                                        </td>
                                        <td>
                                           <input id="input-hari0"  name="hari[]"  class="form-control detail width-80"  <?php echo $buttonDisabled;?> value="-">
                                        </td>
                                        <td>
                                           <input id="input-hour0"  name="hour[]"  class="form-control detail width-100"  <?php echo $buttonDisabled;?> value="-">
                                        </td>
                                        <td>
                                           <input id="input-man0"  name="man[]"  class="form-control detail width-80"  <?php echo $buttonDisabled;?> value="-">
                                        </td>
                                        <td>
                                           <input id="input-end0" readonly="readonly" name="end[]"  class="form-control detail width-100"  <?php echo $buttonDisabled;?> value="-">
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
                <div class="col-md-6">
                    <button title="Tambah baris" id="btn-add-row" type="button" class="btn btn-primary btn-sm detail" data-toggle="tooltip" data-placement="top" title="Tambah Baris"  <?php echo $buttonDisabled;?> >
                        <p class="fa fa-plus" style="margin:0 0 0px;"></p>
                    </button>
                   
                    <a id='cetak-action'  style="color:white;" title="Cetak ke layar data PP">
                        <button type="button"  class="btn btn-primary btn-sm" >
                            <p class="fa fa-file-text" style="margin:0 0 0px;"></p>
                        </button>
                    </a>
                   
                    <a href="<?php echo site_url('accounting/form_penerimaan_pengeluaran');?>" title="Tambah Baru" id="btn-new"  class="btn btn-primary btn-sm">
                    <p class="fa fa-pencil" style="margin:0 0 0px;"></p>
                </a>
                    <!--<button type="button" class="btn btn-primary btn-sm" ><p class="fa fa-print" style="margin:0 0 0px;"></p></button>-->
                    <button id="btn-delete" title="hapus" redirect="<?php echo site_url('accounting/form_penerimaan_pengeluaran');?>" name="input-trans-id##null" type="button" class="btn btn-danger btn-sm detail" <?php echo $buttonDisabled;?> >
                        <p class="fa fa-trash-o" style="margin:0 0 0px;"></p>
                    </button>
                    <!--<button id="reset" type="reset" class="btn btn-danger" style="width:100px; margin-left:50%;">&nbsp;Reset </button>-->
                    <button title="Simpan" id="btnSimpan" type="button" class="btn btn-primary btn-sm detail"  <?php echo $buttonDisabled;?>  >
                        <p class="fa fa-save" style="margin:0 0 0px;"></p>
                    </button>
                </div>
                <div class="col-md-6">
                    <button id="btn-remove-row" type="button" class="btn btn-danger btn-sm detail" style="background-color:#dd4b39;" head="input-trans-id" name="input-account"  <?php echo $buttonDisabled;?> >Hapus Detail </button>
                    
                    <button id="btnProses"  type="button" class="btn btn-primary btn-sm" >Proses Plan Per</button>  <b>s/d</b>
                     <input id="plan_akhir"  name="plan_akhir[]"  class="form-control detail width-100 date"  style="display:inline" value="<?php echo $now;?>">

                     <button id="btnReschedule"  type="button" class="btn btn-warning btn-sm" >Reschedule</button>  <b>></b>
                     <input id="tgl_reschedule"  name="tgl_reschedule[]"  class="form-control detail width-100 date"  style="display:inline" value="<?php echo $now;?>">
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

