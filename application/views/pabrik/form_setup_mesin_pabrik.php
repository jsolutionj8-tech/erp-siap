<?php
$now = date('d/m/Y'); 
$i=1;
$headDisabled="";
if (isset($count) > 0){
    $headDisabled="disabled";
}
$buttonDisabled="";
if (isset($status) && $status == '2'){
    $buttonDisabled="disabled";
}
 
?>
<script type="text/javascript">
var u_site = '<?php echo site_url("payroll/getSiteList"); ?>';
var u_asset = '<?php echo site_url("inventory/list_master_asset");?>';
var u_kategori = '<?php echo site_url("pabrik/get_kategori_maintenance");?>';
var u_load =    '<?php echo site_url("pabrik/get_kategori_maintenance_detail"); ?>';
var u_load_table =    '<?php echo site_url("pabrik/get_setup_mesin_detail"); ?>';
var u_kode_maintenance =  '<?php echo site_url("pabrik/get_kode_maintenance"); ?>';
var u_kode_kerja =    '<?php echo site_url("pabrik/get_kode_kerja"); ?>';
var u_prior =    '<?php echo site_url("pabrik/get_setup_prioritas"); ?>';

$(document).ready(function() {  
$(document).on('click', '#global-sel-id tr' ,function() {
        var row = $(this).find('td').map(function() {
           return $(this).text();
        }).get();
        var modal = $('#global-sel-id').attr('modal');
        if (modal == 'site_list') {
            if (typeof row[0] !== "undefined") {
                $('#kode_pt').val($.trim(row[0]));
                $('#nama_pt').val($.trim(row[1]));
                $('#global-modal').modal('hide');
                
            }
        }else if (modal == 'asset_list') {
            if (typeof row[0] !== "undefined") {
                $('#no_asset').val($.trim(row[0]));
                $('#nama_asset').val($.trim(row[1]));
                $('#global-modal').modal('hide');
 
            }
        }else if (modal == 'kategori_list') {
            if (typeof row[0] !== "undefined") {
                $('#kategori').val($.trim(row[0]));
                $('#nama_kategori').val($.trim(row[1]));
                $('#global-modal').modal('hide');
                load_data('loadFromKategori');
            }
        }else if (modal == 'kode_maintenance_list') {
            var index = $("#temp-id").val();
            if (typeof row[0] !== "undefined") {
                $('#input-kode'+index).val($.trim(row[0]));
                $('#input-nama'+index).val($.trim(row[1]));
                $('#global-modal').modal('hide');
            }
        }else if (modal == 'kode_kerja_list') {
            var index = $("#temp-id").val();
            if (typeof row[0] !== "undefined") {
                $('#input-kode-kerja'+index).val($.trim(row[0]));
                $('#global-modal').modal('hide');
            }
        }else if (modal.indexOf('prioritas_list') >= 0) {

            var index = modal.replace('prioritas_list','');
            if (typeof row[0] !== "undefined") {
                $('#input-status-prior'+index).val($.trim(row[0]));
                $('#global-modal').modal('hide');
            }
        }
    });
     $('#cetak').click(function() {
        var kode_pt = $('#kode_pt').val();
        var no_asset = $('#no_asset').val();

        var url =$("#urlCetak").val();
       
        var url = url+'/'+kode_pt+'/'+no_asset;
        window.open(url);  
    });
});
</script>

<style type="text/css">
    div.dataTables_wrapper { min-height: 300px; }
</style>
<script type="text/javascript" src="<?php echo base_url();?>js/crud.js"></script>
<script src="<?php echo base_url();?>js/main/pabrik_addons.js"></script>
<script type="text/javascript" src="<?php echo base_url();?>js/smp.js"></script>

<h1 class="page-header">Setup Mesin Pabrik</h1>
 <h5><a href="<?php echo site_url('pabrik/setup_mesin_pabrik');?>">pabrik</a> / Setup Mesin Pabrik</h5>
<div class="panel panel-default">
    <div class="panel-heading">
       <div class="row">
            <div class="col-md-12">
                <div class="form-inline">
                    <center>
                        <label style="font-size:24px;"><h2 class='title'>Setup Mesin Pabrik</h2></label>
                        <div class="form-group">
                             <div id="blok-key" class="col-md-2" <?php if (isset($status) && $status == '2'){echo trim("style='display:block;'");}else{echo trim("style='display:none;'");}?>>
                                <!-- <img style="height:24px" src="<?php echo base_url();?>img/key.png"> -->
                            </div>
                        </div>
                    </center>
                </div>
            </div>
        </div>
    </div>
    <div class="panel-body">
        <div class="backdrop"></div><div class="modals"><img src="<?php echo base_url();?>/img/loading.gif" alt="" title="" /></div>
            <form role="form" method="POST" class="form-submit" action="<?php echo site_url('pabrik/setup_mesin_post'); ?>" sync="-1">
                <input type="hidden" value="<?php if (isset($no_ttg)){echo trim('edit');}else{echo 'insert';}?>" id="aksi" name="aksi">
                <input id="input-user-id" style="display:none;" value="<?php echo $this->session->userdata['logged_in']['iduser']; ?>">
                <input id="input-month-id" style="display:none;" value="<?php echo date("m"); ?>">
                <input id="input-year-id" style="display:none;" value="<?php echo  date("Y"); ?>">
                <input type="hidden" id="flag" value="<?php if (isset($status)){echo trim($status);}else{echo "1";}?>">
                <input type="hidden" id="urlBatal" value="<?php echo site_url("accounting/update_flag_pp"); ?>">
                <input type="hidden" id="urlDelete" value="<?php echo site_url("pabrik/setup_mesin_delete_detail"); ?>">
                <input type="hidden" id="selectedRow" value="">
                <input type="hidden" id="urlCetak" value="<?php echo site_url("pabrik/cetak_setup_mesin"); ?>">              
                <input type="hidden" id="urlDeleteHeading" value="<?php echo site_url("pabrik/delete_setup_mesin"); ?>"> 
              <div class="row">
                    <div class="col-lg-6" style="margin-left:-5px;">
                        <div class="row">
                        <div class="col-lg-4 col-md-6">
                            <label>PT / SITE</label>
                            <div class="input-group custom-search-form">
                                <input class="form-control" id="kode_pt"  name="kode_pt" style="background-color:white !important;" value="<?php if (isset($kode_pt)){echo trim($kode_pt);}?>">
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
                                    <input class="form-control" readonly="readonly" id="nama_pt" style=" cursor:none !important; background-color:white !important;" value="<?php if (isset($nama_pt)){echo trim($nama_pt);}?>">
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-lg-4 col-md-6">
                            <label>No. Asset</label>
                            <div class="input-group custom-search-form">
                                <input class="form-control" id="no_asset"  name="barcode-id" style="background-color:white !important;" value="<?php if (isset($no_asset)){echo trim($no_asset);}?>">
                                <span class="input-group-btn">
                                    <button id="btn-asset" class="btn btn-default" type="button">
                                        <i class="fa fa-chevron-down"></i>
                                    </button>
                                </span>
                            </div>
                        </div>
                        <div class="col-lg-8 col-md-6">
                            <label>&nbsp;</label>
                            <div class="form-group">
                                <input class="form-control" readonly="readonly" id="nama_asset" name="nama_asset" style="cursor:none !important; background-color:white !important;" value="<?php if (isset($nama_asset)){echo trim($nama_asset);}?>">
                            </div>
                        </div> 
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
                   <div class="col-lg-6" style="margin-left:-15px;"> 
                    <div class="col-md-4">
                            <label>Kategori</label>
                            <div class="input-group custom-search-form">
                                <input class="form-control site heading" readonly="readonly" id="kategori" style=" cursor:pointer !important; "  name="kategori" value="<?php if (isset($kategori)){echo trim($kategori);}else{ echo "-";}?>"  <?php echo $headDisabled;?> ></td>
                             <span class="input-group-btn">
                                <button id="btn-kategori" class="btn btn-default"  type="button" >
                                    <i class="fa fa-chevron-down"></i>
                                </button>
                            </span>
                        </div>
                    </div>
                     <div class="col-xs-8">
                        <div class="form-group">
                            <label>&nbsp</label>
                                <input class="form-control" readonly="readonly" id="nama_kategori" style=" cursor:none !important; " value="<?php if (isset($nama_kategori)){echo trim($nama_kategori);}else{ echo "-";}?>">
                        </div>  
                    </div> 
                    

   
                    </div>  
                    <div class="col-lg-6" style="margin-left:-15px;"> 
                        <div class="col-lg-4">
                        <div class="form-group">
                                <label>Tanggal</label>
                                    <input class="form-control date heading"  id="tanggal" style="background-color:white !important;" name="tanggal" value="<?php if (isset($tanggal)){echo trim($tanggal);}else{echo $now;}?>" <?php echo $buttonDisabled;?> >
                            </div>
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
                                <th>Prioritas</th>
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
                                        if ($row->flag == '2'){
                                            $sync = 'display:none';
                                            $de_sync = '';
                                        }else{
                                            $sync = '';
                                            $de_sync = 'display:none';    
                                        } 
                                    
                                    ?>
                                    <tr id="<?php echo $i;?>">
                                        <td class="bottom">
                                            <input id="chk-box<?php echo $i;?>" name="cek[]" value="cek<?php echo $i;?>" type="checkbox" class="" />
                                        </td>
                   
                                        <td>                                                                             
                                            <div class="input-group custom-search-form">
                                                <input id="input-kode<?php echo $i;?>"  name="kode[]"   class="form-control  notempty" style="cursor:pointer !important;width:100px;"  <?php echo $buttonDisabled;?> value="<?php echo $row->kode_maintenance;?>">                       
                                                <input type="hidden" id="hid-input-kode<?php echo $i;?>"  name="hid_kode[]"   class="form-control  notempty" style="cursor:pointer !important;width:100px;"   value="<?php echo $row->kode_maintenance;?>">
                                                <span class="input-group-btn">
                                                    <button id="btn-kode-maintenance<?php echo $i;?>" class="btn btn-default " type="button" <?php echo $buttonDisabled;?>>
                                                        <i class="fa fa-chevron-down"></i>
                                                    </button>
                                                </span>
                                            </div>    
                                        </td>
                                        
                                        <td>
                                           <input id="input-nama<?php echo $i;?>" readonly="readonly" name="nama[]"  class="form-control  width-300"  <?php echo $buttonDisabled;?> value="<?php echo $row->nama_maintenance;?>">
                                        </td>
                                        <td>
                                           <input id="input-start<?php echo $i;?>"  name="start[]"  class="form-control  width-100"  <?php echo $buttonDisabled;?> value="<?php echo $row->tgl_start;?>">
                                        </td>
                                        <td>
                                          <div class="input-group custom-search-form">
                                                <input id="input-kode-kerja<?php echo $i;?>"  name="kode_kerja[]"  class="form-control  width-80" value="<?php echo $row->kode_kerja;?>">
                                                <span class="input-group-btn">
                                                    <button id="btn-kode-kerja<?php echo $i;?>" class="btn btn-default " type="button" >
                                                       <i class="fa fa-chevron-down"></i>
                                                    </button>
                                                </span>
                                            </div>
                                        </td>
                                        <td>
                                          <div class="input-group custom-search-form">
                                                <input id="input-status-prior<?php echo $i;?>"  name="status_prior[]"  class="form-control  width-40" value="<?php echo $row->kode_prioritas;?>">
                                                <span class="input-group-btn">
                                                    <button id="btn-status-prior<?php echo $i;?>" class="btn btn-default " type="button" >
                                                       <i class="fa fa-chevron-down"></i>
                                                    </button>
                                                </span>
                                            </div>
                                        </td>
                                        <td>
                                           <input id="input-hari<?php echo $i;?>"  name="hari[]"  class="form-control  width-80"  <?php echo $buttonDisabled;?> value="<?php echo $row->periode;?>">
                                        </td>
                                        <td>
                                           <input id="input-hour<?php echo $i;?>"  name="hour[]"  class="form-control  width-100"  <?php echo $buttonDisabled;?> value="<?php echo $row->time;?>">
                                        </td>
                                        <td>
                                           <input id="input-man<?php echo $i;?>"  name="man[]"  class="form-control  width-80"  <?php echo $buttonDisabled;?> value="<?php echo $row->man;?>">
                                        </td>
                                        <td>
                                           <input id="input-end<?php echo $i;?>" readonly="readonly" name="end[]"  class="form-control  width-100"  <?php echo $buttonDisabled;?> value="<?php echo $row->tgl_end;?>">
                                        </td>

          
                                    </tr>
                                    <?php
                                    $i++;
                                    }
                                }else{
                                ?>
                                    <tr id="0">
                                        <td class="bottom">
                                            <input id="chk-box0" type="checkbox"  name="cek[]" value="cek0"class="" />
                                        </td>
                   
                                        <td>                                                                             
                                            <div class="input-group custom-search-form">
                                                <input id="input-kode0"  name="kode[]"   class="form-control  notempty" style="cursor:pointer !important;width:100px;"  <?php echo $buttonDisabled;?> value="-">                       
                                                <input type="hidden" id="hid-input-kode0"  name="hid_kode[]"   class="form-control  notempty" style="cursor:pointer !important;width:100px;"   value="-">
                                                <span class="input-group-btn">
                                                    <button id="btn-kode-maintenance0" class="btn btn-default " type="button" <?php echo $buttonDisabled;?>>
                                                        <i class="fa fa-chevron-down"></i>
                                                    </button>
                                                </span>
                                            </div>    
                                        </td>
                                        
                                        <td>
                                           <input id="input-nama0" readonly="readonly" name="nama[]"  class="form-control  width-300"  <?php echo $buttonDisabled;?> value="-">
                                        </td>
                                        <td>
                                           <input id="input-start0"  name="start[]"  class="form-control  width-100 date"  <?php echo $buttonDisabled;?> value="<?php echo $now;?>">
                                        </td>
                                        <td>
                                            <div class="input-group custom-search-form">
                                                <input id="input-kode-kerja0"  name="kode_kerja[]"  class="form-control  width-80" value="-">
                                                <span class="input-group-btn">
                                                    <button id="btn-kode-kerja0" class="btn btn-default " type="button" >
                                                       <i class="fa fa-chevron-down"></i>
                                                    </button>
                                                </span>
                                            </div>
                                        </td>
                                         <td>
                                          <div class="input-group custom-search-form">
                                                <input id="input-status-prior0"  name="status_prior[]"  class="form-control  width-40" value="-">
                                                <span class="input-group-btn">
                                                    <button id="btn-status-prior0" class="btn btn-default " type="button" >
                                                       <i class="fa fa-chevron-down"></i>
                                                    </button>
                                                </span>
                                            </div>
                                        </td>
                                        <td>
                                           <input id="input-hari0"  name="hari[]"  class="form-control  width-80"  <?php echo $buttonDisabled;?> value="1">
                                        </td>
                                        <td>
                                           <input id="input-hour0"  name="hour[]"  class="form-control  width-100"  <?php echo $buttonDisabled;?> value="-">
                                        </td>
                                        <td>
                                           <input id="input-man0"  name="man[]"  class="form-control  width-80"  <?php echo $buttonDisabled;?> value="1">
                                        </td>
                                        <td>
                                           <input id="input-end0" readonly="readonly" name="end[]"  class="form-control  width-100 date" value="<?php echo $now;?>" <?php echo $buttonDisabled;?> >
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
                <div class="col-md-5">
                    <button title="Tambah baris" id="btn-add-row" type="button" class="btn btn-primary btn-sm " data-toggle="tooltip" data-placement="top" title="Tambah Baris"  <?php echo $buttonDisabled;?> >
                        <p class="fa fa-plus" style="margin:0 0 0px;"></p>
                    </button>
                   
                    <a id='cetak'  style="color:white;" title="Cetak ke layar data Setup">
                        <button type="button"  class="btn btn-primary btn-sm" >
                            <p class="fa fa-file-text" style="margin:0 0 0px;"></p>
                        </button>
                    </a>
                   
                    <a href="<?php echo site_url('pabrik/form_setup_mesin_pabrik');?>" title="Tambah Baru" id="btn-new"  class="btn btn-primary btn-sm">
                    <p class="fa fa-pencil" style="margin:0 0 0px;"></p>
                </a>
                    <!--<button type="button" class="btn btn-primary btn-sm" ><p class="fa fa-print" style="margin:0 0 0px;"></p></button>-->
                    <button id="btn-delete" title="hapus" redirect="<?php echo site_url('pabrik/form_setup_mesin_pabrik');?>" name="kode_pt##no_asset" type="button" class="btn btn-danger btn-sm " <?php echo $buttonDisabled;?> >
                        <p class="fa fa-trash-o" style="margin:0 0 0px;"></p>
                    </button>
                    <!--<button id="reset" type="reset" class="btn btn-danger" style="width:100px; margin-left:50%;">&nbsp;Reset </button>-->
                    <button title="Simpan" id="btnSimpan" type="button" class="btn btn-primary btn-sm "  <?php echo $buttonDisabled;?>  >
                        <p class="fa fa-save" style="margin:0 0 0px;"></p>
                    </button>
                </div>
                <div class="col-md-7">
                    <button id="btn-remove-row" type="button" class="btn btn-danger btn-sm " style="background-color:#dd4b39;" head="kode_pt#no_asset" name="input-kode"  <?php echo $buttonDisabled;?> >Hapus Detail </button>
                    
                    <button id="btnProses"  type="button" class="btn btn-primary btn-sm" >Proses Plan Per</button>  <b>s/d</b>
                     <input id="plan_akhir"  name="plan_akhir"  class="form-control  width-100 date"  style="display:inline" value="<?php echo $now;?>">

                     <button id="btnReschedule"  type="button" class="btn btn-warning btn-sm" >Reschedule</button>  <b>></b>
                     <input  id="tgl_reschedule"  name="tgl_reschedule"  class="form-control  width-100 date"  style="display:inline" value="<?php echo $now;?>">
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

