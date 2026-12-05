<!-- untuk commit -->
<!-- Page-Level Demo Scripts - Notifications - Use for reference -->
<script src="<?php echo base_url();?>js/main/global_modal.js"></script>
<script src="<?php echo base_url();?>js/main/global_component.js"></script>
<script src="<?php echo base_url();?>js/main/global_proses.js"></script>
<script>
// tooltip demo
$(document).ready(function() {
    load_masking();

    $(document).on('change', 'input[id^="kode_pt"]',function() {
        var value = $(this).val();
        var field = $(this).attr('id');

        var url = '<?php echo site_url("setup/get_kode_pt"); ?>';
        var param = $.param({'k_pt': value});
        $.ajax({ // ajax call starts
            type : 'POST',
            url: url, // JQuery loads serverside.php
            dataType: 'json', // Choosing a JSON datatype
            data: param,
            success: function(data) // Variable data contains the data we get from serverside
            {   
                var n = data.data.length;
                if (n != 0) {
                    jAlert('KODE PT SUDAH ADA!!','WARNING');
                    $('#'+field).val('-');
                    return false;
                }else{
                    if(value.substring(4,5) != '0'){
                        $('#'+field).closest('tr').find('input[id^="option_level"]').val('3');
                        $('#'+field).closest('tr').find('input[id^="nama_pt"]').val('               ');
                    }else if(value.substring(3,5) != '00'){
                        $('#'+field).closest('tr').find('input[id^="option_level"]').val('2');
                        $('#'+field).closest('tr').find('input[id^="nama_pt"]').val('          ');
                    }else if(value.substring(2,5) != '000'){
                        $('#'+field).closest('tr').find('input[id^="option_level"]').val('1');
                        $('#'+field).closest('tr').find('input[id^="nama_pt"]').val('      ');
                    }else if(value.substring(0,5) != '00000'){
                        $('#'+field).closest('tr').find('input[id^="option_level"]').val('0');
                    }
                }
            }
        });
    });
    
    $(document).on('change', 'input[id^="group_detail"]',function() {
        var status = $(this).val();
        if (status.toUpperCase() != 'D' && status.toUpperCase() != 'G' && status != '-') {
            jAlert('Status, jika Detail "D" atau jika Group "G"');
            $(this).val('-');
        }else{
            $(this).val($(this).val().toUpperCase());
        }
    });

    $(document).on('change', 'input[id^="no_lokasi"]',function() {
        var value = $(this).val();
        var field = $(this).attr('id');

        var url = '<?php echo site_url("setup/get_last_no_lokasi"); ?>';
        var param = $.param({'no_lokasi': value});
        $.ajax({ // ajax call starts
            type : 'POST',
            url: url, // JQuery loads serverside.php
            dataType: 'json', // Choosing a JSON datatype
            data: param,
            success: function(data) // Variable data contains the data we get from serverside
            {   
                var n = data.data.length;
                if (n != 0) {
                    jAlert('NO LOKASI SUDAH ADA!!','WARNING');
                    $('#'+field).val('-');
                    $('#'+field).focus();
                    return false;
                } else {
                    return true;
                }
            }
        });
    });

});

function add_row(){
    var len = $('#table-body tr:last').closest('tr').attr('index');
    var i = parseInt(len) + 1;
    var jum = parseInt(i)+1;

    var data = ['-','-','-','1'];
    append_table(i,data);
    load_masking();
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
    var data = ['-','-','-','1'];
    append_table(0,data);
    $('#jml').html('Jumlah Baris :'+1);
}

function append_table(index,data){
    var chk_id = 'chk-box'+index;
    var sync_id = "btn-sync"+index;
    var icon1 = "sync"+index;
    var icon2 = "de-sync"+index;

    var kode_lokasi = 'kode_lokasi'+index;
    var last_id = 'kode_hidden'+index;
    var nama_id = 'nama_lokasi'+index;
    var flag_id = 'flag'+index;

    $('#table-body').append('<tr index="'+index+'">'
        +'<td class="bottom">'
            +'<input id="'+chk_id+'" type="checkbox"/>'
             +'<div id="'+flag_id+'" value="'+data[2]+'" class="flag"></div>'
        +'</td>'
        +'<td class="bottom">' 
            +'<button id="'+sync_id+'" type="button" class="btn btn-sync btn-sm" is-lock="yes">'
                +'<p id="'+icon1+'" class="fa  fa-rotate-right" style="margin:0 0 0px;"></p>'
                +'<p id="'+icon2+'" class="fa  fa-refresh" style="margin:0 0 0px;display:none;"></p>'
            +'</button>'
        +'</td>'
        +'   <td>'
        +'       <input id="kode_pt'+index+'"  name="kode_pt[]" class="primary-key form-control" style="width:80px;"  value="">'
        +'       <input type="hidden" id="kode_pt'+index+'"  name="hidden_kode_pt[]" class="hidden-key form-control" style="width:100px;"  value="-">'
        +'       <input type="hidden" id="alamat_p1_'+index+'"  name="alamat_p1[]" class="form-control" value="-">'
        +'       <input type="hidden" id="alamat_p2_'+index+'"  name="alamat_p2[]" class="form-control" value="-">'
        +'   </td>'
        +'   <td>'
        +'       <input id="nama_pt'+index+'"  name="nama_pt[]" class="primary-key form-control" style="width:500px;"  value="-">'        
        +'   </td>'
        +'   <td>'
        +'       <input id="option_level'+index+'"  name="option_level[]" readonly="readonly" class="primary-key form-control" style="width:50px;text-align:center"  value="-">'        
        +'   </td>'
        +'   <td>'
        +'       <input id="group_detail'+index+'"  name="group_detail[]" class="primary-key form-control" style="width:50px;text-align:center"  value="-">'        
        +'   </td>'
        +'   <td>'
        +'       <input id="no_lokasi'+index+'"  name="no_lokasi[]" class="primary-key form-control" style="width:100px;text-align:center;"  value="-">'        
        +'   </td>'
    +'</tr>');
    load_masking();
}

function load_masking(){
    $("input[id^='kode_pt']").mask("99999",{placeholder:"#####"});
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

<h1 class="page-header">Setup Perusahaan</h1>
<h5><a href="<?php echo site_url('inventory');?>">Setup</a> / Setup Perusahaan</h5>
<div class="panel panel-default">
    <div class="panel-heading header-container">
        <div class="row">
            <div class="col-sm-12 col-md-12 col-lg-12 col-xs-12">
                <div class="form-inline">
                    <center>
                        <label style="font-size:24px;" class="header-label">Setup Perusahaan</label>
                    </center>
                </div>
            </div>
        </div>
    </div>
    <div class="panel-body">
        <div class="backdrop"></div><div class="modals"><img src="<?php echo base_url();?>/img/loading.gif" alt="" title="" /></div>
        <form role="form" method="POST" action="<?php echo site_url('setup/proses_pt'); ?>"  class="form-submit" name="" sync="sync">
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
                    <table id="table-fixed" class="table table-bordered table-hover"  style="margin-bottom:-5px;margin-left:21px">
                        <thead>
                            <tr>
                                <th style="width:10px;">
                                    <input type="checkbox" id="check-all"/>
                                </th>
                                <th></th>
                                <th>Kode</th>
                                <th>Nama Perusahaan</th>
                                <th style="text-align:center">Level</th>
                                <th style="text-align:center">Status</th>
                                <th style="text-align:center">No. Lokasi</th>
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
                                <td class="bottom">
                                    <input id="chk-box<?php echo $value->flag; ?>" type="checkbox"/>
                                    <div id="flag<?php echo $key; ?>" value="<?php echo $value->flag; ?>" class="flag"></div>
                                </td>
                                <td class="bottom">
                                    <button <?php echo $disabled; ?> id="btn-sync<?php echo $key; ?>" type="button" class="btn btn-sync btn-sm" attr-data="#kode_lokasi" is-lock="yes" <?php echo $c; ?>>
                                        <p id="sync<?php echo $key; ?>" class="fa  fa-rotate-right" style="margin:0 0 0px;<?php echo $f1; ?>"></p>
                                        <p id="de-sync<?php echo $key; ?>" class="fa  fa-refresh" style="margin:0 0 0px;<?php echo $f2; ?>" ></p>
                                    </button>
                                </td>
                                <td>
                                    <input <?php echo $disabled; ?>  id="kode_pt<?php echo $key; ?>"   name="kode_pt[]" class="primary-key form-control " style="width:80px;"  value="<?php echo $value->kode_pt; ?>">
                                    <input type="hidden" id="hidden_kode_pt<?php echo $key; ?>"  name="hidden_kode_pt[]" class="hidden-key form-control" style="width:120px;"  value="<?php echo $value->kode_pt; ?>">
                                    <input type="hidden" id="alamat_p1_<?php echo $key; ?>"  name="alamat_p1[]" class="form-control" value="<?php echo $value->alamat_p1; ?>">
                                    <input type="hidden" id="alamat_p2_<?php echo $key; ?>"  name="alamat_p2[]" class="form-control" value="<?php echo $value->alamat_p2; ?>">
                                </td>
                                <td>
                                    <input <?php echo $disabled; ?>  id="nama_pt<?php echo $key; ?>"  name="nama_pt[]" class="primary-key form-control" style="width:500px;"  value="<?php echo $value->nama_pt; ?>">
                                </td>
                                <td>
                                    <input <?php echo $disabled; ?> readonly="readonly"  id="option_level<?php echo $key; ?>"  name="option_level[]" class="primary-key form-control" style="width:50px;text-align:center"  value="<?php echo $value->option_level; ?>">
                                </td>
                                <td>
                                    <input <?php echo $disabled; ?>  id="group_detail<?php echo $key; ?>"  name="group_detail[]" class="primary-key form-control" style="width:50px;text-align:center"  value="<?php echo $value->grup_detail; ?>">
                                </td>
                                <td>
                                    <input <?php echo $disabled; ?> readonly="readonly" id="no_lokasi<?php echo $key; ?>"  name="no_lokasi[]" class="primary-key form-control" style="width:100px;text-align:center"  value="<?php echo $value->no_lokasi; ?>">
                                </td>
                            </tr>
                            <?php } ?>
                            <?php }else{ ?>
                                <tr index="0">
                                <td class="bottom">
                                    <input id="chk-box0" type="checkbox"/>
                                    <div id="flag0" value="1" class="flag"></div>
                                </td>
                                <td class="bottom"> 
                                    <button id="btn-sync0" type="button" class="btn btn-sync btn-sm" attr-data="#kode_lokasi" is-lock="yes">
                                        <p id="sync0" class="fa  fa-rotate-right" style="margin:0 0 0px;"></p>
                                        <p id="de-sync0" class="fa  fa-refresh" style="margin:0 0 0px;display:none;" ></p>
                                    </button>
                                </td>
                                <td>
                                    <input id="kode_pt0"  name="kode_pt[]" class="primary-key form-control" style="width:80px;"  value="">
                                    <input type="hidden" id="hidden_kode_pt0"  name="hidden_kode_pt[]" class="hidden-key form-control" style="width:100px;"  value="">
                                    <input type="hidden" id="alamat_p1_0"  name="alamat_p1[]" class="form-control" value="">
                                    <input type="hidden" id="alamat_p2_0"  name="alamat_p2[]" class="form-control" value="">
                                </td>
                                <td>
                                    <input id="nama_pt0"  name="nama_pt[]" class="primary-key form-control" style="width:500px;"  value="-">
                                </td>
                                <td>
                                    <input id="option_level0" readonly="readonly" name="option_level[]" class="primary-key form-control" style="width:50px;text-align:center"  value="-">
                                </td>
                                <td>
                                    <input id="group_detail"  name="group_detail[]" class="primary-key form-control" style="width:50px;text-align:center"  value="-">
                                </td>
                                <td>
                                    <input id="no_lokasi"  name="no_lokasi[]" class="primary-key form-control" style="width:100px;text-align:center"  value="-">
                                </td>
                            </tr>
                            <?php } ?>
                        </tbody>
                    </table>
                </div>
            </div>
            <div class="row">
                <div class="col-sm-12 col-md-12 col-lg-12 col-xs-12">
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