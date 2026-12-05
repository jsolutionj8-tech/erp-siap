<!-- untuk commit -->
<!-- Page-Level Demo Scripts - Notifications - Use for reference -->
<script src="<?php echo base_url();?>js/main/global_modal.js"></script>
<script src="<?php echo base_url();?>js/main/global_component.js"></script>
<script src="<?php echo base_url();?>js/main/global_proses.js"></script>
<script>
// tooltip demo
$(document).ready(function() {
    
   $(document).on('change','input[id^="kode"]' ,function() {
        var list = new Array();
        $("input[id^='kode']").not(this).each(function() {
            var param = $.trim($(this).val());
            list.push(param);
        });

        if(jQuery.inArray($.trim($(this).val()),list) != -1){
            jAlert('Kode sudah dipakai!','Warning');
            $(this).val('');
            return false;
        }

    });
//end//
});

function add_row(){
    var len = $('#table-body tr:last').closest('tr').attr('index');
    var i = parseInt(len) + 1;
    var jum = parseInt(i)+1;

    var data = ['-','-','1'];
    append_table(i,data);
    $('#jml').html('Jumlah Baris :'+jum);
    $('.dataTables_scrollBody').scrollTop(99999999);
}

function remove_row(){
    $('input[id^="chk-box"]:checked').closest('tr').remove();
    if ($('input[id^="chk-box"]').closest('table tr').length == 0) {
        reset_data();
    };

    var len = $('#table-body tr').length;
    var jum = parseInt(len);
    $('#jml').html('Jumlah Baris :'+jum);
}

function reset_data(){
    $('#table-body').html("");
    var data = ['-','-','1'];
    append_table(0,data);
    $('#jml').html('Jumlah Baris :'+1);
}

function append_table(index,data){
	var kode = 'kode'+index;
    var chk_id = 'chk-box'+index;
    var sync_id = "btn-sync"+index;
    var icon1 = "sync"+index;
    var icon2 = "de-sync"+index;

    var kode_lokasi = 'kode_hidden'+index;
    var last_id = 'kode_hidden'+index;
    var nama_id = 'nama_lokasi'+index;
    var flag_id = 'flag'+index;

    $('#table-body').append('<tr index="'+index+'">'
           +'<td class="bottom">'
           +'<input id="chk-box0" type="checkbox"/>'
            +'<div id="flag0" value="1" class="flag"></div>'
            +'</td>'
            +'<td class="bottom">'
            +'<button id="'+sync_id+'" type="button" class="btn btn-sync btn-sm" attr-data="#kode_lokasi" is-lock="yes">'
            +'<p id="sync0" class="fa  fa-rotate-right" style="margin:0 0 0px;"></p>'
            +'<p id="de-sync0" class="fa  fa-refresh" style="margin:0 0 0px;display:none;" ></p>'
            +'</button></td>'
            +'<td><input id="'+kode+'" name="kode[]" class="primary-key form-control" value="-"></td>'
            +'<input type="hidden" id="'+kode_lokasi+'" name="kode_hidden[]" class="hidden-key form-control" value="-">'
            +'<td><input id="bjr'+index+'"  name="bjr[]" class="primary-key form-control" value="-"></td>'
            +'<td><input id="koef_rdm_cpo'+index+'"  name="koef_rdm_cpo[]" class="primary-key form-control" value="-"></td>'
            +'<td><input id="koef_rdm_kernel'+index+'"  name="koef_rdm_kernel[]" class="primary-key form-control" value="-"></td>'
            +'<td><input id="pot_rdm_tenera'+index+'"  name="pot_rdm_tenera[]" class="primary-key form-control" value="-"></td>'
            +'<td><input id="pot_rdm_dura'+index+'"  name="pot_rdm_dura[]" class="primary-key form-control" value="-"></td>'
            +'<td><input id="rdm_kernel_tenera'+index+'"  name="rdm_kernel_tenera[]" class="primary-key form-control" value="-"></td>'
            +'<td><input id="rdm_kernel_dura'+index+'"  name="rdm_kernel_dura[]" class="primary-key form-control" value="-"></td>'
    +'</tr>');

}


function complete_transaction(){
    $('.form-submit :input').not(':button, :checkbox').attr('disabled','disabled');
    $("button[id^='btn-sync']").each(function(){
        var id = $(this).attr('id');
        update_lock('#'+id,2);
    });

    $(".primary-key").each(function(){
        var value = $(this).val();
        $(this).next().val(value);
    });
}

function reset_transaction(){
    $('input[id^="chk-box"]:checked').closest('tr').find("button[id^='btn-sync']").each(function(){
        var id = $(this).attr('id');
        update_lock('#'+id,1);
    });
}

function replicate_hidden(button){
     $(button).closest('tr').find('.primary-key').each(function(){
        var value = $(this).val();
        $(this).closest('td').find('.hidden-key').val(value);
    });
}
</script>
<style>
th { text-align:center;}
</style>
<h1 class="page-header">Setup Rendeman</h1>
<h5><a href="<?php echo site_url('pabrik');?>">Setup</a> / Setup  Rendeman</h5>
<div class="panel panel-default">
    <div class="panel-heading header-container">
        <div class="row">
            <div class="col-sm-12 col-md-12 col-lg-12 col-xs-12">
                <div class="form-inline">
                    <center>
                        <label style="font-size:24px;" class="header-label">Setup Rendeman</label>
                    </center>
                </div>
            </div>
        </div>
    </div>
    <div class="panel-body">
        <div class="backdrop"></div><div class="modals"><img src="<?php echo base_url();?>/img/loading.gif" alt="" title="" /></div>
        <form role="form" method="POST" action="<?php echo site_url('pabrik/proses_rendeman'); ?>"  class="form-submit" name="" sync="sync">
            <!--##-->
            <div id="top-modul">
                <input id="modul" value="setup" style="display:none;"/>
                <input id="h_flag" value="1" style="display:none;"/>
                <input id="method" name="method" value="insert:all" style="display:none;"/>
            </div>
            <!--##-->
            <div class="row">&nbsp;</div>
            <div class="col-sm-12 col-md-12 col-lg-12 col-xs-12" style="margin-top:20px;">
                <div class="row" id="table-row">
                    <table class="table table-bordered table-hover"  style="margin-bottom:-5px;" width="100%">
     <thead>
  <tr>
    <th rowspan="2"><input type="checkbox" id="check-all"/></th>
    <th rowspan="2" class="bottom"></th>
    <th rowspan="2" class="bottom">Kode</th>
    <th rowspan="2" align="center">BJR</th>
    <th colspan="2">Koefisien Rendeman</th>
    <th colspan="2">Potensi Rendeman CPO</th>
    <th colspan="2">Potensi Rendeman Kernel</th>
  </tr>
  <tr>
    <th>CPO</th>
    <th>Kernel</th>
    <th>Tenera</th>
    <th>Dura</th>
    <th>Tenera</th>
    <th>Dura</th>
  </tr>
  </thead>
  <tbody id="table-body">
     <?php if (isset($detail) && count($detail) > 0) { ?>
                            <?php foreach ($detail as $key => $value) {                                
                                $flag = $value->flag;                                                                                     
                                $f1 = "";
                                $f2 = "display:none;";
                                $c = 'style="background-color:#CC0000"';
                                $disabled = "";
                                if ($flag == '2') {
                                    $disabled = "disabled";
                                    $c = 'style="background-color:#009900"';
                                    $f1 = "display:none";
                                    $f2 = "";
                                }                               
                               //print_r($value);
                            ?>
  <tr index="<?php echo $key; ?>">
    <td><input id="chk-box<?php echo $value->flag; ?>" type="checkbox"/>
                                    <div id="flag<?php echo $key; ?>" value="<?php echo $value->flag; ?>" class="flag"></div></td>
    <td><button <?php echo $disabled; ?> id="btn-sync<?php echo $key; ?>" type="button" class="btn btn-sync btn-sm" attr-data="#kode_lokasi" is-lock="yes" <?php echo $c; ?>>
                                        <p id="sync<?php echo $key; ?>" class="fa  fa-rotate-right" style="margin:0 0 0px;<?php echo $f1; ?>"></p>
                                        <p id="de-sync<?php echo $key; ?>" class="fa  fa-refresh" style="margin:0 0 0px;<?php echo $f2; ?>" ></p>
                                    </button></td>
                                   <td><input style="text-align: center;" id="kode<?php echo $key; ?>" name="kode[]" class="primary-key form-control" value="<?php echo $value->kode; ?>" <?php echo $disabled; ?>>
                                   <input type="hidden" id="kode_hidden<?php echo $key; ?>" name="kode_hidden[]" class="hidden-key form-control" value="<?php echo $value->kode; ?>" <?php echo $disabled; ?>></td>
    <td><input id="bjr<?php echo $key; ?>"  name="bjr[]" class="primary-key form-control" value="<?php echo $value->bjr; ?>" style="text-align:right;" <?php echo $disabled; ?>>
                                   </td>
    <td><input style="text-align:right;" id="koef_rdm_cpo<?php echo $key; ?>"  name="koef_rdm_cpo[]" class="primary-key form-control" value="<?php echo $value->rdm_cpo; ?>" <?php echo $disabled; ?>></td>
    <td><input id="koef_rdm_kernel<?php echo $key; ?>"  name="koef_rdm_kernel[]" class="primary-key form-control" value="<?php echo $value->rdm_kernel; ?>" style="text-align:right;" <?php echo $disabled; ?>></td>
    <td><input id="pot_rdm_tenera<?php echo $key; ?>" style="text-align:right;" name="pot_rdm_tenera[]" class="primary-key form-control" value="<?php echo $value->cpo_tenera; ?>" <?php echo $disabled; ?>></td>
    <td><input id="pot_rdm_dura<?php echo $key; ?>" style="text-align:right;" name="pot_rdm_dura[]" class="primary-key form-control" value="<?php echo $value->cpo_dura; ?>" <?php echo $disabled; ?>></td>
    <td><input id="rdm_kernel_tenera<?php echo $key; ?>" style="text-align:right;" name="rdm_kernel_tenera[]" class="primary-key form-control" value="<?php echo $value->kernel_tenera; ?>" <?php echo $disabled; ?>></td>
    <td><input id="rdm_kernel_dura<?php echo $key; ?>" style="text-align:right;" name="rdm_kernel_dura[]" class="primary-key form-control" value="<?php echo $value->kernel_dura; ?>" <?php echo $disabled; ?>></td>
  </tr>
  <?php } ?>
  <?php }else{ ?>
  <tr index="0">
    <td class="bottom"><input id="chk-box0" type="checkbox"/>
<div id="flag0" value="1" class="flag"></div></td>
    <td class="bottom"><button id="btn-sync0" type="button" class="btn btn-sync btn-sm" attr-data="#kode_lokasi" is-lock="yes">
                                        <p id="sync0" class="fa  fa-rotate-right" style="margin:0 0 0px;"></p>
                                        <p id="de-sync0" class="fa  fa-refresh" style="margin:0 0 0px;display:none;" ></p>
                                    </button></td>
                                    <td><input id="kode0" name="kode[]" class="primary-key form-control" value="-"></td>
    <td><input id="bjr0"  name="bjr[]" class="primary-key form-control" value="-">
                                   </td>
    <td><input id="koef_rdm_cpo0"  name="koef_rdm_cpo[]" class="primary-key form-control" value="-"></td>
    <td><input id="koef_rdm_kernel0"  name="koef_rdm_kernel[]" class="primary-key form-control" value="-"></td>
    <td><input id="pot_rdm_tenera0"  name="pot_rdm_tenera[]" class="primary-key form-control" value="-"></td>
    <td><input id="pot_rdm_dura0"  name="pot_rdm_dura[]" class="primary-key form-control" value="-"></td>
    <td><input id="rdm_kernel_tenera0"  name="rdm_kernel_tenera[]" class="primary-key form-control" value="-"></td>
    <td><input id="rdm_kernel_dura0"  name="rdm_kernel_dura[]" class="primary-key form-control" value="-"></td>
  </tr>
   <?php } ?>
  </tbody>
</table>
                </div>
            </div>
          
            <div class="row">
                <div class="col-sm-12 col-md-12 col-lg-12 col-xs-12">
                <p>&nbsp;</p>
                    <?php if (isset($detail) && count($detail) > 0) { 
                        echo  "<p id='jml'>Jumlah Baris : ".count($detail)."</p>";
                    }else{
                        echo  "<p id='jml'>Jumlah Baris : 1</p>";
                    }
                    ?>
                    
                </div>
            </div>
            <div class="row">
                <div class="col-sm-9 col-md-8 col-lg-9 col-xs-9">
                    <button id="btn-add-row" type="button" class="btn btn-primary btn-sm" data-toggle="tooltip" data-placement="top" title="Tambah Baris">
                        <p class="fa fa-plus" style="margin:0 0 0px;"></p>
                    </button>
                    <button id="btn-save" toogle="disable" type="button" class="btn btn-primary btn-sm" data-toggle="tooltip" data-placement="top" title="Simpan Semua" style="margin-left:20px;">
                        <p class="fa fa-save" style="margin:0 0 0px;"></p>
                    </button>
                </div>
                <div class="col-sm-3 col-md-4 col-lg-3 col-xs-3">
                    <button id="btn-hapus" role="long" type="button" class="btn btn-danger btn-sm" style="background-color:#dd4b39;" attr-data="#kode_lokasi">Hapus Detail </button>
                    <button id="btn-batal" role="long" type="button" class="btn btn-warning btn-sm" style="background-color:#C26304;" attr-data="#kode_lokasi">Batal Simpan</button>
                </div>
            </div>
        </form>         
    </div>
</div>

<!-- Modal -->
<div class="modal fade" id="global-modal" tabindex="-1" role="dialog" aria-labelledby="global-modal-label" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
                <h4 class="modal-title" id="site-modal-label">List Jenis training</h4>
                <div>&nbsp;</div>
                <div class="input-group custom-search-form">                   
                    <input type="text" class="form-control" placeholder="Search..." name="filterModal" id="searchModal1" title="global-sel-id-mandor">
                    <span class="input-group-btn">
                    <button class="btn btn-default" type="submit" id='search_modal' title='global-sel-id#searchModal1'>
                        <i class="fa fa-search"></i>
                    </button>                            
                    </span>
                </div>
            </div>
            <div id="modal-container">
                <div id="modal-body" class="modal-body" style="max-height:420px; overflow-y:auto; cursor:pointer;">
                    <table  class="table table-hover" id="global-sel-id" modal="">
                        <tbody></tbody>
                    </table>
                </div>
            </div>
        </div>
        <!-- /.modal-content -->
    </div>
    <!-- /.modal-dialog -->
</div>