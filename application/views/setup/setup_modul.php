<!-- untuk commit -->
<!-- Page-Level Demo Scripts - Notifications - Use for reference -->
<script src="<?php echo base_url();?>js/main/global_modal.js"></script>
<script src="<?php echo base_url();?>js/main/global_component.js"></script>
<script src="<?php echo base_url();?>js/main/global_proses.js"></script>
<script>
// tooltip demo
$(document).ready(function() {
    
    $(document).on('change','input[id^="kode_lokasi"]' ,function() {
        var val = $.trim($(this).val());
        var index = $(this).closest('tr').attr('index');
        var penampung = new Array();

        if ($(this).val() != '') {
           $('#kode_hidden').val($(this).val());  
        }; 

        $("input:text[id^='kode_lokasi']").each(function() {
            var previous = $.trim($(this).val());
            var index_pre = $(this).closest('tr').attr('index');

            if(previous == val && index != index_pre){
                $("#kode_lokasi"+index).val('-');   
                jAlert('Kode Sudah dipakai!','Warning'); 
            }            
        });
    });
//end//
});

function add_row(){
    var len = $('#table-body tr:last').closest('tr').attr('index');
    var i = parseInt(len) + 1;
    var jum = parseInt(i)+1;

    var data = ['-','-','1','-'];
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
        +'       <input id="nama'+index+'"  name="nama[]" class="primary-key form-control" style="width:300px;"  value="-">'
        +'       <input type="hidden" id="hidden_nama'+index+'"  name="hidden_nama[]" class="hidden-key form-control" style="width:300px;"  value="-">'
        +'   </td>'
        +'   <td>'
        +'       <input id="inisial'+index+'"  name="inisial[]" class="primary-key form-control" style="width:150px;"  value="-">'
        +'       <input type="hidden" id="hidden_inisial'+index+'"  name="hidden_inisial[]" class="hidden-key form-control" style="width:300px;"  value="-">'
        +'   </td>'
        +'   <td>'
        +'       <input id="jenis_modul'+index+'"  name="jenis_modul[]" class="primary-key form-control" style="width:150px;"  value="-">'
        +'       <input type="hidden" id="hidden_jenis_modul'+index+'"  name="hidden_jenis_modul[]" class="hidden-key form-control" style="width:300px;"  value="-">'
        +'   </td>'
        +'   <td>'
        +'       <input id="nama_modul'+index+'"  name="nama_modul[]" class="primary-key form-control" style="width:150px;"  value="-">'
        +'       <input type="hidden" id="hidden_nama_modul'+index+'"  name="hidden_nama_modul[]" class="hidden-key form-control" style="width:300px;"  value="-">'
        +'   </td>'
        +'   <td>'
        +'       <input id="no_urut'+index+'"  name="no_urut[]" class="primary-key form-control" style="width:150px;"  value="-">'
        +'   </td>'
        +'   <td>'
        +'       <input id="no_urut_modul'+index+'"  name="no_urut_modul[]" class="primary-key form-control" style="width:150px;"  value="-">'
        +'   </td>'
        +'   <td>'
        +'       <input id="controller'+index+'"  name="controller[]" class="primary-key form-control" style="width:250px;"  value="-">'
        +'   </td>'
        +'   <td>'
        +'       <input id="tabel'+index+'"  name="tabel[]" class="primary-key form-control" style="width:250px;"  value="-">'
        +'   </td>'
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

<h1 class="page-header">Setup Lokasi</h1>
<h5><a href="<?php echo site_url('inventory');?>">Setup</a> / Setup  Modul Aplikasi</h5>
<div class="panel panel-default">
    <div class="panel-heading header-container">
        <div class="row">
            <div class="col-sm-12 col-md-12 col-lg-12 col-xs-12">
                <div class="form-inline">
                    <center>
                        <label style="font-size:24px;" class="header-label">Setup Modul Aplikasi</label>
                    </center>
                </div>
            </div>
        </div>
    </div>
    <div class="panel-body">
        <div class="backdrop"></div><div class="modals"><img src="<?php echo base_url();?>/img/loading.gif" alt="" title="" /></div>
        <form role="form" method="POST" action="<?php echo site_url('setup/proses_modul'); ?>"  class="form-submit" name="" sync="sync">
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
                    <table id="table-fixed" class="table table-bordered table-hover"  style="margin-bottom:-5px;">
                        <thead>
                            <tr>
                                <th style="width:10px;">
                                    <input type="checkbox" id="check-all"/>
                                </th>
                                <th></th>
                                <th>Nama</th>
                                <th>Inisial</th>
                                <th>Jenis Modul</th>
                                <th>Nama Modul</th>
                                <th>No Urut</th>
                                <th>No Urut Modul</th>
                                <th>Controller</th>
                                <th>Tabel</th>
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
                                    <input <?php echo $disabled; ?>  id="nama<?php echo $key; ?>"  name="nama[]" class="primary-key form-control" style="width:300px;"  value="<?php echo $value->nama; ?>">
                                    <input type="hidden" id="hidden_nama<?php echo $key; ?>"  name="hidden_nama[]" class="hidden-key form-control" style="width:300px;"  value="<?php echo $value->nama; ?>">
                                </td>
                                <td>
                                    <input <?php echo $disabled; ?>  id="inisial<?php echo $key; ?>"   name="inisial[]" class="primary-key form-control " style="width:150px;"  value="<?php echo $value->inisial; ?>">
                                    <input type="hidden" id="hidden_inisial<?php echo $key; ?>"  name="hidden_inisial[]" class="hidden-key form-control" style="width:300px;"  value="<?php echo $value->inisial; ?>">
                                </td>
                                <td>
                                    <input <?php echo $disabled; ?>  id="jenis_modul<?php echo $key; ?>"  name="jenis_modul[]" class="primary-key form-control" style="width:150px;"  value="<?php echo $value->jenis_modul; ?>">
                                    <input type="hidden" id="hidden_jenis_modul<?php echo $key; ?>"  name="hidden_jenis_modul[]" class="hidden-key form-control" style="width:300px;"  value="<?php echo $value->jenis_modul; ?>">
                                </td>
                                <td>
                                    <input <?php echo $disabled; ?>  id="nama_modul<?php echo $key; ?>"  name="nama_modul[]" class="primary-key form-control" style="width:150px;"  value="<?php echo $value->nama_modul; ?>">
                                    <input type="hidden" id="hidden_nama_modul<?php echo $key; ?>"  name="hidden_nama_modul[]" class="hidden-key form-control" style="width:300px;"  value="<?php echo $value->nama_modul; ?>">
                                </td>
                                <td>
                                    <input <?php echo $disabled; ?>  id="no_urut<?php echo $key; ?>"  name="no_urut[]" class="primary-key form-control" style="width:150px;"  value="<?php echo $value->no_urut; ?>">
                                </td>
                                <td>
                                    <input <?php echo $disabled; ?>  id="no_urut_modul<?php echo $key; ?>"  name="no_urut_modul[]" class="primary-key form-control" style="width:150px;"  value="<?php echo $value->no_urut_modul; ?>">
                                </td>
                                <td>
                                    <input <?php echo $disabled; ?>  id="controller<?php echo $key; ?>"  name="controller[]" class="primary-key form-control" style="width:250px;"  value="<?php echo $value->controller; ?>">
                                </td>
                                <td>
                                    <input <?php echo $disabled; ?>  id="tabel<?php echo $key; ?>"  name="tabel[]" class="primary-key form-control" style="width:250px;"  value="<?php echo $value->tabel; ?>">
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
                                    <input id="nama0"  name="nama[]" class="primary-key form-control" style="width:300px;"  value="-">
                                    <input type="hidden" id="hidden_nama0"  name="hidden_nama[]" class="hidden-key form-control" style="width:300px;"  value="-">
                                </td>
                                <td>
                                    <input id="inisial0"  name="inisial[]" class="primary-key form-control" style="width:150px;"  value="-">
                                    <input type="hidden" id="hidden_inisial0"  name="hidden_inisial[]" class="hidden-key form-control" style="width:300px;"  value="-">
                                </td>
                                <td>
                                    <input id="jenis_modul0"  name="jenis_modul[]" class="primary-key form-control" style="width:150px;"  value="-">
                                    <input type="hidden" id="hidden_jenis_modul0"  name="hidden_jenis_modul[]" class="hidden-key form-control" style="width:300px;"  value="-">
                                </td>
                                <td>
                                    <input id="nama_modul0"  name="nama_modul[]" class="primary-key form-control" style="width:150px;"  value="-">
                                    <input type="hidden" id="hidden_nama_modul0"  name="hidden_nama_modul[]" class="hidden-key form-control" style="width:300px;"  value="-">
                                </td>
                                <td>
                                    <input id="no_urut0"  name="no_urut[]" class="primary-key form-control" style="width:150px;"  value="-">
                                </td>
                                <td>
                                    <input id="no_urut_modul0"  name="no_urut_modul[]" class="primary-key form-control" style="width:150px;"  value="-">
                                </td>
                                <td>
                                    <input id="controller0"  name="controller[]" class="primary-key form-control" style="width:250px;"  value="-">
                                </td>
                                <td>
                                    <input id="tabel0"  name="tabel[]" class="primary-key form-control" style="width:250px;"  value="-">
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