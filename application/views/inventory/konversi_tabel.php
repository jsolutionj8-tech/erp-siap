<!-- untuk commit -->
<!-- Page-Level Demo Scripts - Notifications - Use for reference -->
<script src="<?php echo base_url();?>js/main/global_modal.js"></script>
<script src="<?php echo base_url();?>js/main/global_component.js"></script>
<script src="<?php echo base_url();?>js/main/global_proses.js"></script>
<script>
// tooltip demo

$(document).ready(function() {
    $(document).on('change','input[id^="satuan_id"]' ,function() {
        var val = $.trim($(this).val());
        var index = $(this).closest('tr').attr('index');
        var penampung = new Array();

        if ($(this).val() != '') {
           $('#kode_hidden').val($(this).val());  
        }; 

        $("input:text[id^='satuan_id']").each(function() {
            var previous = $.trim($(this).val());
            var index_pre = $(this).closest('tr').attr('index');

            if(previous == val && index != index_pre){
                $("#satuan_id"+index).val('-');   
                jAlert('Kode Sudah dipakai!','Warning'); 
            }            
        });
    });
    loadDelimiter();
     $(document).on('click', '#global-sel-id tr' ,function() {
        var row = $(this).find('td').map(function() {
           return $(this).text();
        }).get();

        var modal = $('#global-sel-id').attr('modal');
        
                
        if (modal.indexOf('list_satuan') >= 0) {
            if (typeof row[0] !== "undefined") {
                var index = modal.replace('list_satuan','');
                $('#satuan'+index).val($.trim(row[0]));
                
                $('#global-modal').modal('hide');
            }
        }else if (modal.indexOf('list_parent') >= 0) {
            if (typeof row[0] !== "undefined") {
                var index = modal.replace('list_parent','');
                $('#nama_parent'+index).val($.trim(row[0]));
                $('#parent'+index).val($.trim(row[1]));                
                $('#global-modal').modal('hide');
            }
        }
    });
//end//
});

function add_row(){
    var len = $('#table-body tr:last').closest('tr').attr('index');
    var i = parseInt(len) + 1;
    var jum = parseInt(i)+1;

    var data = ['-','','-','-'];
    append_table(i,data);
    $('#jml').html('Jumlah Baris :'+jum);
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
    var data = ['-','','-','-'];
    append_table(0,data);
    $('#jml').html('Jumlah Baris :'+1);
}

function append_table(index,data){
    var chk_id = 'chk-box'+index;
    var sync_id = "btn-sync"+index;
    var icon1 = "sync"+index;
    var icon2 = "de-sync"+index;

    var kode = 'satuan_id'+index;
    var last_id = 'kode_hidden'+index;
    var satuan_id = 'satuan'+index;
    var parent_id = 'parent'+index;
    var nama_parent_id = 'nama_parent'+index;
    var nilai_id = 'nilai'+index;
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
        +'<td>'
          +'<input id="'+kode+'"  name="kode[]" class="primary-key form-control" style="width:50px;" maxlength="1" value="'+data[0]+'">'
          +'<input id="'+last_id+'" name="kode_hidden[]" class="hidden-key form-control" value="'+data[0]+'" style="display:none;">'
        +'</td>'
        +'<td>'
        +'<div class="input-group custom-search-form">'
        +'    <input class="primary-key form-control width-100" id="'+satuan_id+'" name="satuan[]" readonly="readonly" value="'+data[2]+'">'
        +'    <span class="input-group-btn">'
        +'        <button id="btn-satuan'+index+'" class="btn btn-default btn-modal" type="button" url="<?php echo site_url('inventory/grup_satuan'); ?>" label="LIST SATUAN" attr-required="" attr-coloumn="satuan" attr-table="satuan" attr-target="list_satuan'+index+'">'
        +'            <i class="fa fa-chevron-down"></i>'
        +'        </button>'
        +'    </span>'
        +'</div>'
        +'</td>'
        +'<td>'
        +'<div class="input-group custom-search-form">'
        +'    <input class="primary-key form-control width-100" id="'+nama_parent_id+'" name="nama_parent[]" readonly="readonly" value="'+data[1]+'">'
        +'    <span class="input-group-btn">'
        +'        <button id="btn-parent'+index+'" class="btn btn-default btn-modal" type="button" url="<?php echo site_url('inventory/parent_konversi'); ?>" label="LIST SATUAN" attr-required="" attr-coloumn="satuan#kode" attr-table="satuan#kode" attr-hidden="kode" attr-target="list_parent'+index+'">'
        +'            <i class="fa fa-chevron-down"></i>'
        +'        </button>'
        +'    </span>'
        +'</div>'
        +'<input type="hidden" id="'+parent_id+'" name="parent[]" class="form-control" style="width:100px;" maxlength="40" value="'+data[1]+'"></td>'
        +'<td><input id="'+nilai_id+'" name="nilai[]" class="form-control currency" style="width:100px;text-align:right" maxlength="40" value="'+data[3]+'"></td>'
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
    var value = $(button).closest('tr').find('.primary-key').val();
    $(button).closest('tr').find('.hidden-key').val(value);
}
</script>

<h1 class="page-header">Setup Lokasi</h1>
<h5><a href="<?php echo site_url('inventory');?>">Inventory</a> / Setup Konversi Satuan</h5>
<div class="panel panel-default">
    <div class="panel-heading header-container">
        <div class="row">
            <div class="col-sm-12 col-md-12 col-lg-12 col-xs-12">
                <div class="form-inline">
                    <center>
                        <label style="font-size:24px;" class="header-label">Setup Konversi Satuan</label>
                    </center>
                </div>
            </div>
        </div>
    </div>
    <div class="panel-body">
        <div class="backdrop"></div><div class="modals"><img src="<?php echo base_url();?>/img/loading.gif" alt="" title="" /></div>
        <form role="form" method="POST" action="<?php echo site_url('inventory/proses_konversi_satuan'); ?>"  method="POST" class="form-submit" name="" sync="sync">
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
                                <th>Kode</th>
                                <th>Satuan</th>
                                <th>Konversi Ke</th>
                                <th>Nilai</th>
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
                            ?>
                            <tr index="<?php echo $key; ?>">
                                <td class="bottom">
                                    <input id="chk-box<?php echo $key; ?>" type="checkbox"/>
                                    <div id="flag<?php echo $key; ?>" value="<?php echo $value->flag; ?>" class="flag"></div>
                                </td>
                                <td class="bottom">
                                    <button <?php echo $disabled; ?> id="btn-sync<?php echo $key; ?>" type="button" class="btn btn-sync btn-sm" attr-data="#satuan_id" is-lock="yes" <?php echo $c; ?>>
                                        <p id="sync<?php echo $key; ?>" class="fa  fa-rotate-right" style="margin:0 0 0px;<?php echo $f1; ?>"></p>
                                        <p id="de-sync<?php echo $key; ?>" class="fa  fa-refresh" style="margin:0 0 0px;<?php echo $f2; ?>" ></p>
                                    </button>
                                </td>
                                <td>
                                    <input <?php echo $disabled; ?> id="satuan_id<?php echo $key; ?>"  name="kode[]" class="primary-key form-control" style="width:50px;" maxlength="1" value="<?php echo $value->kode; ?>">
                                    <input id="kode_hidden<?php echo $key; ?>" name="kode_hidden[]" class="hidden-key form-control" value="<?php echo $value->kode; ?>" style="display:none;">
                                </td>
                                <td>
                                    <div class="input-group custom-search-form">
                                        <input class="primary-key form-control width-100" id="satuan<?php echo $key; ?>" name="satuan[]" value="<?php echo $value->satuan; ?>" readonly="readonly">
                                        <span class="input-group-btn">
                                            <button <?php echo $disabled; ?> id="btn-satuan<?php echo $key; ?>" class="btn btn-default btn-modal" type="button" url="<?php echo site_url('inventory/grup_satuan'); ?>" label="LIST SATUAN" attr-required="" attr-coloumn="satuan" attr-table="satuan" attr-target="list_satuan<?php echo $key; ?>">
                                                <i class="fa fa-chevron-down"></i>
                                            </button>
                                        </span>
                                    </div>
                                   
                                </td>
                                <td>
                                   
                                    <div class="input-group custom-search-form">
                                        <input class="primary-key form-control width-100" id="nama_parent<?php echo $key; ?>" name="nama_parent[]" value="<?php echo $value->nama_parent; ?>" readonly="readonly">
                                        <span class="input-group-btn">
                                            <button <?php echo $disabled; ?> id="btn-parent<?php echo $key; ?>" class="btn btn-default btn-modal" type="button" url="<?php echo site_url('inventory/parent_konversi'); ?>" label="LIST SATUAN" attr-required="" attr-hidden="kode"  attr-coloumn="satuan" attr-table="satuan" attr-target="list_parent<?php echo $key; ?>">
                                                <i class="fa fa-chevron-down"></i>
                                            </button>
                                        </span>
                                    </div>
                                    <input type="hidden"  id="parent<?php echo $key; ?>" name="parent[]" class="form-control" style="width:100px;"  maxlength="40" value="<?php echo $value->parent; ?>">
                                </td>
                                <td>
                                    <input <?php echo $disabled; ?> id="nilai<?php echo $key; ?>" name="nilai[]" class="form-control currency" style="width:100px;text-align:right"  maxlength="40" value="<?php echo number_format($value->nilai,0,'.',','); ?>">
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
                                    <button id="btn-sync0" type="button" class="btn btn-sync btn-sm" attr-data="#satuan_id" is-lock="yes">
                                        <p id="sync0" class="fa  fa-rotate-right" style="margin:0 0 0px;"></p>
                                        <p id="de-sync0" class="fa  fa-refresh" style="margin:0 0 0px;display:none;" ></p>
                                    </button>
                                </td>
                                <td>
                                    <input id="satuan_id0"  name="satuan[]" class="primary-key form-control" style="width:150px;" maxlength="1" value="-">
                                    <input id="kode_hidden0" name="kode_hidden[]" class="hidden-key form-control" value="-" style="display:none;">
                                </td>
                                <td>
                                    <div class="input-group custom-search-form">
                                        <input class="primary-key form-control width-100" id="satuan0" name="satuan[]" readonly="readonly">
                                        <span class="input-group-btn">
                                            <button id="btn-satuan0" class="btn btn-default btn-modal" type="button" url="<?php echo site_url('inventory/grup_satuan'); ?>" label="LIST SATUAN" attr-required="" attr-coloumn="satuan" attr-table="satuan" attr-target="list_satuan0">
                                                <i class="fa fa-chevron-down"></i>
                                            </button>
                                        </span>
                                    </div>                                   
                                </td>
                                <td><input type="hidden" id="parent0" name="parent[]" class="form-control" style="width:100px;"  maxlength="40">
                                     <div class="input-group custom-search-form">
                                        <input class="primary-key form-control width-100" id="nama_parent0" name="nama_parent[]" readonly="readonly">
                                        <span class="input-group-btn">
                                            <button id="btn-parent0" class="btn btn-default btn-modal" type="button" url="<?php echo site_url('inventory/parent_konversi'); ?>" label="LIST SATUAN" attr-required="" attr-coloumn="satuan" attr-hidden="kode"  attr-table="satuan" attr-target="list_parent0">
                                                <i class="fa fa-chevron-down"></i>
                                            </button>
                                        </span>
                                    </div></td>
                                <td><input id="nilai0" name="nilai[]" class="form-control currency" style="width:100px;text-align:right"  maxlength="40"></td>
                            </tr>
                            <?php } ?>
                        </tbody>
                    </table>
                </div>
            </div>
            <div class="row">
                <div class="col-sm-12 col-md-12 col-lg-12 col-xs-12">
                    <p id="jml">Jumlah Baris :1</p>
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
                    <button id="btn-hapus" role="long" type="button" class="btn btn-danger btn-sm" style="background-color:#dd4b39;" attr-data="#satuan_id">Hapus Detail </button>
                    <button id="btn-batal" role="long" type="button" class="btn btn-warning btn-sm" style="background-color:#C26304;" attr-data="#satuan_id">Batal Simpan</button>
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