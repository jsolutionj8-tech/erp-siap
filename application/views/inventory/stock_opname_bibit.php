<?php 
    $disabled="";
    if (isset($h_flag) && $h_flag == '2'){
        $disabled = "disabled";
    }
    $i=1;
?>
<!-- untuk commit -->
<!-- Page-Level Demo Scripts - Notifications - Use for reference -->
<script src="<?php echo base_url();?>js/main/global_modal.js"></script>
<script src="<?php echo base_url();?>js/main/global_component.js"></script>
<script src="<?php echo base_url();?>js/main/global_proses.js"></script>
<script>
$(document).ready(function() {
    load_masking();

    $(document).on('click', '#global-sel-id tr' ,function() {
        var row = $(this).find('td').map(function() {
           return $(this).text();
        }).get();

        var modal = $('#global-sel-id').attr('modal');
        if (modal == 'site_list') {
            if (typeof row[0] !== "undefined" && row[1] != "") {
                $('#kode_pt').val($.trim(row[0]));
                get_site_name('<?php echo site_url("accounting/get_accounting_pt_name"); ?>',$.trim(row[0]),$.trim(row[1]));
                $('#no_lokasi').val($.trim(row[2]));
                $('#global-modal').modal('hide');

                var url = '<?php echo site_url("accounting/get_by_pt"); ?>/'+$.trim(row[0]);
                $.ajax({ // ajax call starts
                    type : 'POST',
                    url: url, // JQuery loads serverside.php
                    dataType: 'json', // Choosing a JSON datatype
                    data: null,
                    success: function(data) // Variable data contains the data we get from serverside
                    {   
                        var n = data.data.length;
                        if (n != 0) {
                            $.each(data.data, function(i,row){
                                $('#max_value').val(row.nilai);
                            });
                        }else{
                            $('#max_value').val('0');
                        }
                    }
                });
            }
        }

    else if (modal.indexOf('batch_list') >= 0) {
            if (typeof row[0] !== "undefined") {
                var index = modal.replace('batch_list','');
                $('#kode_batch'+index).val($.trim(row[1]));
                $('#nama'+index).val($.trim(row[2]));
                $('#global-modal').modal('hide');
            }
        }  
    });

    
    $("#btn-proses").click(function() {
        var kode_pt = $('#kode_pt').val();
        if (typeof kode_pt === "undefined" || kode_pt.length == 0) {
            jAlert('KODE PT KOSONG!','Warning');
            return false;
        }else{
            var url = '<?php echo site_url("inventory/get_last_noreg_batch"); ?>';
            var param = $.param({ 'kode_pt' : kode_pt });
            $.ajax({ // ajax call starts
                type: 'POST',
                url: url, // JQuery loads serverside.php
                dataType: 'json', // Choosing a JSON datatype
                data: param,
                success: function(data) // Variable data contains the data we get from serverside
                {   
                    
                    var n = data.data.length;
                    var zero = new Padder(3);
                    var no_akhir = "1";
                    if (n != 0) {
                        $.each(data.data, function(i,row){
                            no_akhir = parseInt(row.no_akhir)+1;
                        });
                    }else{
                        no_akhir = 1;
                    }

                    var zero2 = new Padder(2);
                    var user = zero2.pad($('#user').val());
                    var lokasi = $('input[id^="optionLokasi"]:checked').val();
                    var no_lokasi = $('#no_lokasi').val();
                    var month = $('#month').val();
                    var year = $('#year').val();
                    var full_kode = 'SOP.'+zero.pad(no_akhir)+'/'+kode_pt+'/'+month+'-'+year+'-'+user;
                    $('#nomer-id').val(full_kode);
                    $('#btn-proses').prop('disabled',true);
                }
            });    
        }
    });

    $("#btn-proses-biaya").click(function() {
        var kode_pt = $('#kode_pt').val(); 
        var nomer_id = $('#nomer-id').val();
        var kode_batch = $('#kode_batch').val();
        if (typeof kode_pt === "undefined" || kode_pt.length == 0) {
            jAlert('Site masih kosong!','Warning');
            return false;
        }
        if (typeof nomer_id === "undefined" || nomer_id.length == 0) {
            jAlert('No Transaksi masih kosong!','Warning');
            return false;
        }
        if (typeof kode_batch === "undefined" || kode_batch.length == 0) {
            jAlert('Batch masih kosong!','Warning');
            return false;
        }else{
            var url = '<?php echo site_url("inventory/list_sop_detail"); ?>/';
            var param = $.param({ 'kode_pt' : kode_pt });
            $.ajax({ // ajax call starts
                type: 'POST',
                url: url, // JQuery loads serverside.php
                dataType: 'json', // Choosing a JSON datatype
                data: param,
                success: function(data) // Variable data contains the data we get from serverside
                {   
                    var n = data.data.length;   
                    if (n > 0){         
                        $('#table-body').html('');    
                        var html = "";
            
                $.each(data.data, function(x,row){
                    $('#table-body').append('<tr index="'+x+'">'
                    +'<td>'
                    +'<input id="kode_akt'+x+'" name="kode_akt[]" class="form-control field-container cursor-point" readonly="readonly" value="'+row.kode_activity+'">'
                    +'</td>'
                    +'<td>'
                    +'<input id="nama_akt'+x+'" name="nama_akt[]" class="form-control field-container cursor-point" readonly="readonly" value="'+row.nama_pekerjaan+'">'
                    +'</td>'
                    +'<td>'
                    +'<input id="blnini'+x+'" name="blnini[]" class="form-control field-container cursor-point" readonly="readonly" value="'+row.nilai_hk+'">'
                    +'</td>'
                    +'<td>'
                    +'<input id="sdblnini'+x+'" name="sdblnini[]" class="form-control field-container cursor-point" readonly="readonly" value="-">'
                    +'</td>'
                    +'</tr>'
                    
                    );

                });
                
                }
                 $('#table-body').append('<tr>'
                    +'<td colspan="2" align="right"><strong>Total Cost</strong>'
                    +'</td>'
                    +'<td>'
                    +'<input id="tot_blnini" name="tot_blnini[]" class="form-control field-container cursor-point" readonly="readonly" value="-">'
                    +'</td>'
                    +'<td>'
                    +'<input id="tot_sdblnini" name="tot_sdblnini[]" class="form-control field-container cursor-point" readonly="readonly" value="-">'
                    +'</td>'
                    +'</tr>');
                var len = $('#table-body tr').length;
                var jum = parseInt(len);
                $('#jml').html('Jumlah Baris :'+jum);
            }
        });
    }
    });
//end//
});

function load_masking(){
    $('input[id^="intiX"]').autoNumeric('init', {aSep: '.', aDec: ','});  
    $('input[id^="totalB"]').autoNumeric('init', {aSep: '.', aDec: ','}); 
    $('input[id^="cost"]').autoNumeric('init', {aSep: '.', aDec: ','});  
}

</script>
<h1 class="page-header">Stock Opname Pembibitan</h1>
<div class="panel panel-default">
    <div class="panel-heading header-container">
        <div class="row">
            <div class="col-sm-12 col-md-12 col-lg-12 col-xs-12">
                <div class="form-inline">
                    <center>
                        <label style="font-size:24px;" class="header-label">
                        <h2 id="h_label3">Stock Opname Pembibitan</h2></label>
                        <div class="form-group">
                            <div id="blok-key" class="col-md-2" <?php if (isset($h_flag) && $h_flag == '2'){echo trim("style='display:block;'");}else{echo trim("style='display:none;'");}?>>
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
        <form role="form" method="POST" action="<?php echo site_url('landclear/proses_dpl'); ?>" class="form-submit" name="" sync="sync">
        <!--##-->
        <div id="top-modul">
            <input id="modul" value="trans" style="display:none;"/>
            <input id="h_flag" value="<?php if(isset($h_flag)){ echo $h_flag; }else{ echo '1'; }?>" style="display:none;"/>
            <input id="method" name="method" value="insert:all" style="display:none;"/>
            
            <input id="user" style="display:none;" value="<?php echo $this->session->userdata['logged_in']['iduser']; ?>">
            <input id="month" style="display:none;" value="<?php echo date("m"); ?>">
            <input id="year" style="display:none;" value="<?php echo  date("Y"); ?>">
        </div>
        <!--##-->   
        <div class="row-fluid">
            <div id="head-modul">
                <!--MIDDLE COL-->
                <div class="col-sm-12 col-md-12 col-lg-12 col-xs-12">
                    <div class="separator">&nbsp;</div>
                    <div class="separator">&nbsp;</div>
                    <div class="row">
                        <div class="col-sm-5 col-md-5 col-lg-2 col-xs-3">
                            <div class="form-group">
                                    <label>PT/SITE</label>
                                    <div class="input-group custom-search-form">
                                        <input class="form-control" id="kode_pt" name="kode_pt" value="<?php if(isset($kode_pt)){ echo $kode_pt; } ?>" readonly="readonly">
                                        <input class="n_need" id="no_lokasi" style="display:none;">
                                        <input class="n_need" id="max_value" value="0" style="display:none;">
                                        <span class="input-group-btn">
                                            <button <?php echo $disabled; ?> id="btn-pt" class="btn btn-default btn-modal" type="button" url="<?php echo site_url('accounting/list_site'); ?>" label="PT/SITE" attr-option="1" attr-table="kode_pt#no_lokasi#area#nama_pt#option_level" attr-hidden="no_lokasi#option_level" attr-target="site_list">
                                                <i class="fa fa-chevron-down"></i>
                                            </button>
                                        </span>
                                    </div>
                                </div>
                        </div>
                        <div class="col-sm-10 col-md-9 col-lg-10 col-xs-8">
                            <label>&nbsp;</label>
                                <div class="form-group">
                                    <input class="form-control n_need" readonly="readonly" id="nama_pt" value="<?php if(isset($site['nama_pt'])){ echo $site['nama_pt']; } ?>">
                                </div>                        </div>
                    </div>
                    <div class="separator">&nbsp;</div>
                </div>

                <!--LEFT COL-->
                <div class="col-sm-6 col-md-6 col-lg-6 col-xs-6">                  
                    <div class="row">
                        <div class="col-sm-9 col-md-7 col-lg-9 col-xs-12">
                            <label>Nomor Transaksi</label>
                            <input id="nomer-id" name="nomer-id" class="form-control" readonly="readonly" value="<?php if(isset($noreg)){ echo $noreg; } ?>" >
                        </div>
                        <div class="col-sm-2 col-md-2 col-lg-2 col-xs-2">
                            <label>&nbsp;</label>
                            <button id="btn-proses" type="button" class="btn btn-success btn-sm proses" <?php if(isset($noreg)){ echo 'disabled="disabled"'; } ?> <?php echo $disabled; ?> >Proses No</button>
                        </div>
                    </div>                 
                </div>
                <!--RIGHT COL-->
                <div class="row">
                            <div class="col-sm-2 col-md-3 col-lg-2 col-xs-2">
                                      <div class="form-group">
                                    <label>Batch</label>
                                    <div class="input-group custom-search-form">
                                        <input class="n_need form-control" id="kode_batch" name="kode_batch" value="<?php if(isset($kode_batch)){ echo $kode_batch; }else{ echo ''; }?>" readonly="readonly">
                                        <span class="input-group-btn">
                                            <button id="btn-batch" class="btn btn-default btn-modal" type="button" <?php echo $disabled; ?> url="<?php echo site_url("inventory/get_id_batch"); ?>" label="List Batch"   attr-required="#kode_pt" attr-coloumn="kode_pt" attr-table="kode_pt#kode#nama#ttg_on_going#last_opname" attr-target="batch_list" attr-hidden="kode_pt#ttg_on_going#last_opname" >
                                                <i class="fa fa-chevron-down"></i>
                                            </button>
                                        </span>
                                    </div>
                                </div>
                            </div>
                             <div class="col-sm-10 col-md-9 col-lg-3 col-xs-3">
                                <label>&nbsp;</label>
                                <div class="form-group">
                                    <input class="n_need form-control" name="nama" readonly="readonly" id="nama" value="<?php if(isset($batch_nama)){ echo $batch_nama; }else{ echo ''; } ?>">
                                </div>
                            </div>
                        </div>
                <div class="col-sm-9 col-md-9 col-lg-4 col-xs-4">
                    <div class="separator">&nbsp;</div>
                    <div class="row">
                        <div class="col-sm-8 col-md-8 col-lg-6 col-xs-6">
                            <div class="form-group">
                                <label>Tanggal </label>
                                <input <?php echo $disabled; ?> id="input-date" name="input-date" class="form-control datetime" value="<?php if(isset($tgl_ppk)){ echo $tgl_ppk; }else{ echo date('d/m/Y'); }?>"/>
                            </div>
                        </div>
                            <div class="col-sm-2 col-md-2 col-lg-2 col-xs-2">
                            <label>&nbsp;</label>
                        <button id="btn-proses-biaya" type="button" class="btn btn-danger btn-sm proses" <?php if(isset($noreg)){ echo 'disabled="disabled"'; } ?> <?php echo $disabled; ?> >Proses Biaya</button>
                            </div>
                    </div>
                     </div>    
                         <!--MIDDLE COL-->
                <div class="col-sm-12 col-md-12 col-lg-12 col-xs-12">
                    <div class="separator">&nbsp;</div>
                    <div class="separator">&nbsp;</div>
                    
                    <div class="separator">&nbsp;</div>
                </div>
            </div>
        </div>
        <div class="row">
                        <div class="col-sm-12 col-md-12 col-lg-12 col-xs-12">
                            <label>Keterangan</label>
                            <textarea <?php echo $disabled; ?> name="lokasi-pekerjaan" class="form-control n_need" rows="4" style="resize: none;height:104px;"><?php if(isset($l_pekerjaan)){ echo $l_pekerjaan; } ?></textarea>
                        </div>
                    </div>
        <div class="row">&nbsp;</div>
        <div class="col-sm-12 col-md-12 col-lg-12 col-xs-12" style="margin-top:20px;">
            <div class="row table-responsive" id="table-row">
               <table width="100%" class="table table-bordered table-hover" border="0" cellspacing="0" cellpadding="3">
               <thead>
  <tr>
    <th width="34%" rowspan="2"  valign="bottom"><center>Kode Aktivitas</center></th>
    <th width="33%" rowspan="2"  valign="bottom"><center>Nama Aktivitas</center></th>
    <th colspan="2" ><center><strong>Cost</strong></center></th>
  </tr>
  <tr>
    <th width="18%"><center><strong>Bln ini</strong></center></th>
    <th width="15%"><center><strong> Sd Bln ini</strong></center></th>
  </tr>
  			</thead>
            <tbody id="table-body">
                        <?php if (isset($countDetail) && $countDetail > 0) { 
                        $i=0;
                            foreach ($detail as $key => $row) {
                                $flag = $row->flag;
                                $f1 = "";
                                $f2 = "display:none;";
                                $c = 'style="background-color:#CC0000"';
                                if ($flag == '2') {
                                    $c = 'style="background-color:#009900"';
                                    $f1 = "display:none";
                                    $f2 = "";
                                }
                        ?>
  <tr index="<?php echo $key; ?>">
    <td><input id="kode_akt<?php echo $key; ?>" name="kode_akt[]" class="form-control field-container cursor-point" readonly="readonly" value="<?php echo $row->kode_activity;?>"></td>
    <td><input id="nama_akt<?php echo $key; ?>" name="nama_akt[]" class="form-control field-container cursor-point" readonly="readonly" value="<?php echo $row->nama_pekerjaan;?>"></td>
    <td><input id="blnini<?php echo $key; ?>" name="blnini[]" class="form-control field-container cursor-point" readonly="readonly" value="<?php echo $row->nilai_hk;?>"></td>
    <td><input id="sdblnini<?php echo $key; ?>" name="sdblnini[]" class="form-control field-container cursor-point" readonly="readonly" value="-"></td>
  </tr>
  <tr>
    <td colspan="2" align="right"><strong>Total Cost</strong></td>
    <td><input id="tot_blnini<?php echo $key; ?>" name="tot_blnini[]" class="form-control field-container cursor-point" readonly="readonly" value="-"></td>
    <td><input id="tot_sdblnini<?php echo $key; ?>" name="tot_sdblnini[]" class="form-control field-container cursor-point" readonly="readonly" value="-"></td>
  </tr>
 <?php 
 } ?>
 
 <?php }else{ ?>
  	<tr index="0">
    <td><input id="kode_akt0" name="kode_akt[]" class="form-control field-container cursor-point" readonly="readonly" value="-"></td>
    <td><input id="nama_akt0" name="nama_akt[]" class="form-control field-container cursor-point" readonly="readonly" value="-"></td>
    <td><input id="blnini0" name="blnini[]" class="form-control field-container cursor-point" readonly="readonly" value="-"></td>
    <td><input id="sdblnini0" name="sdblnini[]" class="form-control field-container cursor-point" readonly="readonly" value="-"></td>
  </tr>
  <tr>
    <td colspan="2" align="right"><strong>Total Cost</strong></td>
    <td><input id="tot_blnini0" name="tot_blnini[]" class="form-control field-container cursor-point" readonly="readonly" value="-"></td>
    <td><input id="tot_sdblnini0" name="tot_sdblnini[]" class="form-control field-container cursor-point" readonly="readonly" value="-"></td>
  </tr>
  <?php  } ?>
  </tbody>
</table> 
            </div>
        </div>
        <div class="row">&nbsp;</div>
        <div class="col-xs-12">
                    <p id="jml">Jumlah Baris : <?php if (isset($countDetail) && $countDetail > 0) { echo $countDetail; } else { echo '1'; } ?></p>
         </div>
        <div class="row">&nbsp;</div>
        <div class="col-sm-12 col-md-12 col-lg-12 col-xs-12">
        	<div class="pembungkus">
            	<div class="row">
                <div class="col-lg-12 col-xs-12"> 
                         <div class="form-group col-lg-6 col-xs-6">
  <label>Total Benih</label>                                  <input class="form-control" readonly="readonly" id="tempat_id" name="tempat_id" value="0.00">
                          </div>
                                <div class="form-group col-lg-6 col-xs-6">
  <label>Benih Kurang</label>                                  <input class="form-control"  id="tempat_id" name="tempat_id" value="0.00">
                                </div>
  </div>
                                <!-- batas -->
                                <div class="col-lg-12 col-xs-12">     
        <div class="form-group col-lg-6 col-xs-6">
  <label>Benih Tambah</label>                                  <input class="form-control" id="tempat_id" name="tempat_id" value="0.00">
                                </div>     
                                <div class="form-group col-lg-6 col-xs-6">
  <label>Tanam</label>                                  <input class="form-control" id="tempat_id" name="tempat_id" value="0.00">
                                </div>

                                <div class="col-sm-6 col-md-6 col-lg-6 col-xs-6">
                                <div class="separator">&nbsp;</div> 
                                <div class="row">
<div class="col-sm-12 col-md-11 col-lg-4 col-xl-3 col-lg-offset-12">
  <label>Total Benih Bln ini</label>                                  <input class="form-control" readonly="readonly" id="tempat_id" name="tempat_id" value="0.00">
                                </div> 
                                	</div> 
                                  </div>        
                                   </div>  

             </div>               
            </div>
        </div>
        <div class="row">&nbsp;</div>
        <div class="row">&nbsp;</div>
        <div class="row">
        <div class="col-sm-12 col-md-11 col-lg-2 col-xl-3 col-lg-offset-6">
          <label>Cost/seed</label>  <input class="form-control" readonly="readonly" id="tempat_id" name="tempat_id" value="0.00">
            </div> 
         
                                            
        
        
        <div class="col-sm-12 col-md-11 col-lg-2 col-xl-3">
          <label>Average</label>        <input class="form-control" readonly="readonly" id="tempat_id" name="tempat_id" value="0.00">
                                </div> 
                                    </div>                        
        <div class="row">&nbsp;</div>
        <div class="row">&nbsp;</div>
        <div class="row lower-container">            
                <div class="col-sm-2 col-md-4 col-lg-2 col-xs-3">
                    <div class="form-group">
                        <label>Disetujui,</label>
                        <div class="input-group custom-search-form">
                            <input <?php echo $disabled; ?> class="form-control" id="kode_npk2" name="kode_npk2" placeholder="NPK" value="<?php if(isset($kode_npk2)){ echo $kode_npk2; } ?>">
                            <span class="input-group-btn">
                                <button <?php echo $disabled; ?> id="btn-npk2" class="btn btn-default btn-modal" type="button" url="<?php echo site_url('payroll/get_biodata_short'); ?>" label="LIST NPK" attr-required="#kode_pt" attr-coloumn="kode_pt#" attr-table="no_npk#nama" attr-target="list_npk2" attr-param="util_auth=1">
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
                
                <div class="col-sm-2 col-md-4 col-lg-2 col-xs-3">
                    <div class="form-group">
                        <label>Disetujui,</label>
                        <div class="input-group custom-search-form">
                            <input <?php echo $disabled; ?> class="form-control" id="kode_npk3" name="kode_npk3" placeholder="NPK" value="<?php if(isset($kode_npk3)){ echo $kode_npk3; } ?>">
                            <span class="input-group-btn">
                                <button <?php echo $disabled; ?> id="btn-npk3" class="btn btn-default btn-modal" type="button" url="<?php echo site_url('payroll/get_biodata_short'); ?>" label="LIST NPK" attr-required="#kode_pt" attr-coloumn="kode_pt#" attr-table="no_npk#nama" attr-target="list_npk3" attr-param="util_auth=1">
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
                <div class="col-sm-2 col-md-4 col-lg-2 col-xs-3">
                   <div class="form-group">
                        <label>Disetujui,</label>
                        <div class="input-group custom-search-form">
                            <input <?php echo $disabled; ?> class="form-control" id="kode_npk4" name="kode_npk4" placeholder="NPK" value="<?php if(isset($kode_npk4)){ echo $kode_npk4; } ?>">
                            <span class="input-group-btn">
                                <button <?php echo $disabled; ?> id="btn-npk4" class="btn btn-default btn-modal" type="button" url="<?php echo site_url('payroll/get_biodata_short'); ?>" label="LIST NPK" attr-required="#kode_pt" attr-coloumn="kode_pt#" attr-table="no_npk#nama" attr-target="list_npk4" attr-param="util_auth=1">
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
                <div class="col-sm-2 col-md-4 col-lg-2 col-xs-3">
                 <div class="form-group">
                        <label>Dibuat,</label>
                        <div class="input-group custom-search-form">
                            <input <?php echo $disabled; ?> class="form-control" id="kode_npk5" name="kode_npk5" placeholder="NPK" value="<?php if(isset($kode_npk5)){ echo $kode_npk5; } ?>">
                            <span class="input-group-btn">
                                <button <?php echo $disabled; ?> id="btn-npk5" class="btn btn-default btn-modal" type="button" url="<?php echo site_url('payroll/get_biodata_short'); ?>" label="LIST NPK" attr-required="#kode_pt" attr-coloumn="kode_pt#" attr-table="no_npk#nama" attr-target="list_npk5" attr-param="util_auth=1">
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
            
            </div> 
        <div class="row">&nbsp;</div>
        <div class="row button-container">
                <div class="col-sm-9 col-md-8 col-lg-9 col-xs-9">
                    
                    <button id='btn-print1' type="button" class="btn btn-primary btn-sm" attr-url="<?php echo site_url("landclear/cetak_dpl"); ?>" attr-coloumn="kode_pt#nomer-id" modul="report#1" style="margin-left:20px;" data-toggle="tooltip" data-placement="top" title="Cetak ke layar">
                        <p class="fa fa-file-text" style="margin:0 0 0px;"></p>
                    </button>
                    <button id="btn-new" type="button" class="btn btn-primary btn-sm" url="<?php echo site_url('landclear/permohonan_dana'); ?>" data-toggle="tooltip" data-placement="top" title="Transaksi baru">
                        <p class="fa fa-pencil" style="margin:0 0 0px;"></p>
                    </button>
                    <button <?php echo $disabled; ?> id="btn-delete" type="button" class="btn btn-danger btn-sm" data-toggle="tooltip" data-placement="top" title="Hapus transaksi" attr-data="#kode_pt,#nomer-id" url="<?php echo site_url('landclear/permohonan_dana'); ?>">
                        <p class="fa fa-trash-o" style="margin:0 0 0px;"></p>
                    </button>
                    <button <?php echo $disabled; ?> id="btn-save" toogle="disable" type="button" class="btn btn-primary btn-sm" data-toggle="tooltip" data-placement="top" title="Simpan Semua" attr-coloumn="kode_pt">
                        <p class="fa fa-save" style="margin:0 0 0px;"></p>
                    </button>
                </div>
                <div class="col-sm-3 col-md-4 col-lg-3 col-xs-3">
                    <button id="btn-batal" role="long" type="button" class="btn btn-warning btn-sm" style="background-color:#C26304;" attr-coloumn="kode_pt" attr-data="#kode_pt,#nomer-id">Batal Simpan</button>
                </div>
            </div>
        </form>         
    </div>
</div>

<!-- Modal -->
<div class="modal fade" id="global-modal" tabindex="-1" role="dialog" aria-labelledby="global-modal-label" aria-hidden="true" modal="">
    <div id="o-width" class="modal-dialog" style="width:680px;">
        <div id="global-modal-content" class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
                <h4 class="modal-title" id="global-modal-label"><?php if(isset($site)){ echo 'List PT / SITE'; } ?></h4>
                <div>&nbsp;</div>
                <div class="input-group custom-search-form">                   
                    <input type="search" class="form-control" placeholder="Search..." name="filterModal" id="searchModal1" title="tbl-sel-id-mandor">
                    <span class="input-group-btn">
                    <button class="btn btn-default" type="submit" id='search_modal' title='global-sel-id#searchModal1'>
                        <i class="fa fa-search"></i>
                    </button>                            
                    </span>
                </div>
            </div>
            <div id="modal-container">
                <div class="modal-body" style="max-height:420px; overflow-y:auto; cursor:pointer;">
                    <table  class="table table-hover" id="global-sel-id" modal="">
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- /.modal -->