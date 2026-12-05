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
<h1 class="page-header">Setup CCTV</h1>
<h5><a href="<?php echo site_url('payroll');?>"></a> Pabrik Setup PTKP</h5>
<div class="panel panel-default">
    <div class="panel-heading header-container">
        <div class="row">
            <div class="col-sm-12 col-md-12 col-lg-12 col-xs-12">
                <div class="form-inline">
                    <center>
                        <label style="font-size:24px;" class="header-label">Setup CCTV</label>
                        <div class="form-group">
                            <div id="blok-key" class="col-sm-2 col-md-2 col-lg-2 col-xs-2" style="display:none;">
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
        <form role="form" method="POST" action="<?php echo site_url('setup/proses_cctv'); ?>" class="form-submit" name="" sync="sync">
            <input type="hidden" id="urlLoad" value="<?php echo site_url("payroll/get_ptkp"); ?>">
            <div class="col-sm-12 col-md-12 col-lg-12 col-xs-12">
             <?php if (isset($detail) && count($detail) > 0) { ?>
                            <?php foreach ($detail as $key => $value) {                                     
                               //print_r($value);
                            ?>
                <div class="row">
                    <div class="col-sm-2 col-md-2 col-lg-2">
                        <div class="form-group">
                            <label>Username</label>
                            <input class="form-control" id="user" name="user" style="text-align:right;" value="<?php echo $value->userx; ?>" >
                        </div>
                    </div>
                    <div class="col-sm-2 col-md-2 col-lg-2">
                        <div class="form-group">
                            <label>Password</label>
                            <input name="pass" type="password" class="form-control currency" id="pass" style="text-align:right;" value="<?php echo $value->pass; ?>" >
                        </div>
                    </div>
                    <div class="col-sm-2 col-md-3 col-lg-1">
                        <div class="form-group">
                            <label>Channel</label>
                            <input class="form-control" id="ch" name="ch" style="text-align:right;" value="<?php echo $value->chanel; ?>">
                        </div>
                    </div>
                    <div class="col-sm-2 col-md-3 col-lg-3">
                        <div class="form-group">
                            <label>IP</label>
                            <input class="form-control" id="ip" name="ip" style="text-align:right;" value="<?php echo $value->ip; ?>">
                        </div>
                    </div>
                    <div class="col-sm-2 col-md-3 col-lg-3">
                        <div class="form-group">
                            <label>Posisi</label>
                            <input class="form-control" id="posisi" name="posisi" style="text-align:right;" value="<?php echo $value->posisi; ?>">
                        </div>
                    </div>
                </div>
                <?php } } else {?>
                <div class="row">
                    <div class="col-sm-2 col-md-2 col-lg-2">
                        <div class="form-group">
                            <label>Username</label>
                            <input class="form-control" id="user" name="user[]" style="text-align:right;">
                        </div>
                    </div>
                    <div class="col-sm-2 col-md-2 col-lg-2">
                        <div class="form-group">
                            <label>Password</label>
                            <input name="pass[]" type="password" class="form-control currency" id="pass" style="text-align:right;">
                        </div>
                    </div>
                    <div class="col-sm-2 col-md-3 col-lg-1">
                        <div class="form-group">
                            <label>Channel</label>
                            <input class="form-control" id="ch" name="ch[]" style="text-align:right;">
                        </div>
                    </div>
                    <div class="col-sm-2 col-md-3 col-lg-3">
                        <div class="form-group">
                            <label>IP</label>
                            <input class="form-control" id="ip" name="ip[]" style="text-align:right;">
                        </div>
                    </div>
                    <div class="col-sm-2 col-md-3 col-lg-3">
                        <div class="form-group">
                            <label>Posisi</label>
                            <input class="form-control" id="posisi" name="posisi[]" style="text-align:right;">
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-sm-2 col-md-2 col-lg-2">
                        <div class="form-group">
                          
                            <input class="form-control" id="user" name="user[]" style="text-align:right;">
                        </div>
                    </div>
                    <div class="col-sm-2 col-md-2 col-lg-2">
                        <div class="form-group">
                            
                            <input name="pass[]" type="password" class="form-control currency" id="pass" style="text-align:right;">
                        </div>
                    </div>
                    <div class="col-sm-2 col-md-3 col-lg-1">
                        <div class="form-group">
                           
                            <input class="form-control" id="ch" name="ch[]" style="text-align:right;">
                        </div>
                    </div>
                    <div class="col-sm-2 col-md-3 col-lg-3">
                        <div class="form-group">
                            
                            <input class="form-control" id="ip" name="ip[]" style="text-align:right;">
                        </div>
                    </div>
                    <div class="col-sm-2 col-md-3 col-lg-3">
                        <div class="form-group">
                           
                            <input class="form-control" id="posisi" name="posisi[]" style="text-align:right;">
                        </div>
                    </div>
                </div>
                <?php } ?>
                <div class="separator">&nbsp;</div>
                <div class="separator">&nbsp;</div>
                <div class="row">
                    <div class="col-sm-6 col-md-6 col-lg-6 col-xs-6">
                        <button id="btn-save" type="button" class="btn btn-primary btn-sm">
                            <p class="fa fa-save" style="margin:0 0 0px;"></p>
                        </button>
                    </div>
                </div>
            </div>
            
            
        </form>         
    </div>
</div>

<!-- Modal -->
<div class="modal fade" id="global-modal" tabindex="-1" role="dialog" aria-labelledby="global-modal-label" aria-hidden="true">
    <div class="modal-dialog" style="width:680px;">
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
                    <table  class="table table-hover" id="global-sel-id">
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- /.modal -->