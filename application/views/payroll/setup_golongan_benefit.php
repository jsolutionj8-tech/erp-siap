<!-- untuk commit -->
<!-- Page-Level Demo Scripts - Notifications - Use for reference -->
<script src="<?php echo base_url();?>js/main/global_modal.js"></script>
<script src="<?php echo base_url();?>js/main/global_component.js"></script>
<script src="<?php echo base_url();?>js/main/global_proses.js"></script>
<script>
// tooltip demo

$(document).ready(function() {
   
    $(document).on('click', '#global-sel-id tr' ,function() {
        var row = $(this).find('td').map(function() {
           return $(this).text();
        }).get();
        var modal = $('#global-sel-id').attr('modal');
        
        if (modal == 'list_benefit') {
            if (typeof row[0] !== "undefined") {
                $('#kode_benefit').val($.trim(row[0]));
                $('#nama_benefit').val($.trim (row[1]));
                $('#global-modal').modal('hide');
                load_data();
            }
        }else if (modal.indexOf('list_golongan') >= 0) {
            if (typeof row[0] !== "undefined") {
                var index = modal.replace('list_golongan','');

                var list = new Array();
                $("input[id^='kode_golongan']").each(function() {
                   list.push($(this).val());
                });

                if(jQuery.inArray($.trim(row[0]),list) != -1){
                    jAlert('KODE GOLONGAN SUDAH DIPAKAI!','Warning');
                    return false;
                }

                
                $('#kode_golongan'+index).val($.trim(row[0]));
                $('#nama_golongan'+index).val($.trim(row[1]));
                $('#global-modal').modal('hide');
            }
        }
    });

//end//
});

function load_data(){
    var kode_benefit = $('#kode_benefit').val();
    var url = '<?php echo site_url("payroll/list_golongan_benefit"); ?>';
    var param = $.param({ 'kode_benefit' : kode_benefit});

    $.ajax({ // ajax call starts
        type: 'POST',
        url: url, // JQuery loads serverside.php
        dataType: 'json', // Choosing a JSON datatype
        data: param,
        success: function(data) // Variable data contains the data we get from serverside
        { 
            var dor     =   new Array;
            var n = data.data.length;
            if (n != 0) {
                $('#table-body').html("");
                $.each(data.data, function(i,row){
                    var _data = [$.trim(row.kode_golongan),
                                $.trim(row.nama_golongan),
                                $.trim(row.tahun),
                                $.trim(row.flag)];

                    append_table(i,_data);
                    update_lock('#btn-sync'+i,row.flag);
                }); 
                $('#jml').html('Jumlah Baris :'+n);
            }else{
                jAlert('Data Kosong!','Warning');
                reset_data();
            }
        }
    });
}

function add_row(){
    var len = $('#table-body tr:last').closest('tr').attr('index');
    var i = parseInt(len) + 1;
    var jum = parseInt(i)+1;

    var data = ['-','-','1','1'];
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
    var data = ['-','-','1','1'];
    append_table(0,data);
    $('#jml').html('Jumlah Baris :'+1);
}

function append_table(index,data){
    var chk_id = 'chk-box'+index;
    var sync_id = "btn-sync"+index;
    var icon1 = "sync"+index;
    var icon2 = "de-sync"+index;

    var kode_golongan = 'kode_golongan'+index;
    var last_id = 'kode_hidden'+index;
    var nama_id = 'nama_golongan'+index;
    var tahun = 'tahun'+index;
    var flag_id = 'flag'+index;

    $('#table-body').append('<tr index="'+index+'">'
        +'<td class="bottom">'
            +'<input id="'+chk_id+'" type="checkbox"/>'
             +'<div id="'+flag_id+'" value="'+data[3]+'" class="flag"></div>'
        +'</td>'
        +'<td class="bottom">' 
            +'<button id="'+sync_id+'" type="button" class="btn btn-sync btn-sm" attr-data="#kode_benefit" is-lock="yes">'
                +'<p id="'+icon1+'" class="fa  fa-rotate-right" style="margin:0 0 0px;"></p>'
                +'<p id="'+icon2+'" class="fa  fa-refresh" style="margin:0 0 0px;display:none;"></p>'
            +'</button>'
        +'</td>'
        +'<td>'
            +'<div class="input-group custom-search-form">'
                +'<input id="'+kode_golongan+'" name="kode_golongan[]" class="primary-key form-control" style="width:150px;display:none;" value="'+data[0]+'">'
                +'<input id="'+last_id+'" name="kode_hidden[]" class="hidden-key form-control" style="display:none;" value="'+data[0]+'">'

                +'<input class="form-control" id="'+nama_id+'" readonly="readonly" value="'+data[1]+'" style="width:450px;">'
                +'<span class="input-group-btn">'
                    +'<button id="btn-gol0" class="btn btn-default btn-modal button-disabled" type="button" url="<?php echo site_url('payroll/list_kelompok_organisasi'); ?>" label="List Golongan" attr-required="#kode_pt,#kode_benefit" attr-coloumn="kode_pt" attr-table="kode_organisasi#nama_organisasi" attr-target="list_golongan'+index+'" attr-param="kelompok_organisasi=5&golongan_benefit=1">'
                            +'<i class="fa fa-chevron-down"></i>'
                    +'</button>'
                +'</span>'
            +'</div>'
        +'</td>'
        +'<td><input id="'+tahun+'" name="tahun[]" class="form-control" style="width:80px;" value="'+data[2]+'"></td>'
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

<h1 class="page-header">Setup Benefit Golongan</h1>
<h5><a href="<?php echo site_url('Payroll');?>">Payroll</a> / Setup Benefit Golongan</h5>
<div class="panel panel-default">
    <div class="panel-heading header-container">
        <div class="row">
            <div class="col-sm-12 col-md-12 col-lg-12 col-xs-12">
                <div class="form-inline">
                    <center>
                        <label style="font-size:24px;" class="header-label">Setup Benefit Golongan</label>
                    </center>
                </div>
            </div>
        </div>
    </div>
    <div class="panel-body">
        <div class="backdrop"></div><div class="modals"><img src="<?php echo base_url();?>/img/loading.gif" alt="" title="" /></div>
        <form role="form" method="POST" action="<?php echo site_url('payroll/proses_golongan_benefit'); ?>"  method="POST" class="form-submit" name="" sync="sync">
            <!--##-->
            <div id="top-modul">
                <input id="modul" value="setup" style="display:none;"/>
                <input id="h_flag" value="1" style="display:none;"/>
                <input id="method" name="method" value="insert:all" style="display:none;"/>
            </div>
            <!--##-->
            <div id="head-modul">   
                <div class="row">
                    <div class="col-sm-2 col-md-3 col-lg-2 col-xs-2">
                        <div class="form-group">
                            <label>Benefit</label>
                            <div class="input-group custom-search-form">
                                <input class="form-control" id="kode_benefit" name="kode_benefit" value=""  readonly="readonly">
                                <span class="input-group-btn">
                                    <button  id="btn-parent" class="btn btn-default btn-modal" type="button" url="<?php echo site_url('payroll/list_jenis_benefit'); ?>" label="LIST BENEFIT" attr-coloumn="" attr-param="" attr-table="kode_benefit#nama_benefit" attr-target="list_benefit">
                                        <i class="fa fa-chevron-down"></i>
                                    </button>
                                </span>
                            </div>
                        </div>
                    </div>
                    <div class="col-sm-6 col-md-6 col-lg-6 col-xs-6">
                        <label>&nbsp;</label>
                        <div class="form-group">
                            <input class="n_need form-control" readonly="readonly" id="nama_benefit" value="">
                        </div>
                    </div>
                </div>
                <div class="separator">&nbsp;</div>
            </div>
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
                                <th>Golongan</th>
                                <th>tahun</th>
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
                                    <button <?php echo $disabled; ?> id="btn-sync<?php echo $key; ?>" type="button" class="btn btn-sync btn-sm" attr-data="#kode_golongan" is-lock="yes" <?php echo $c; ?>>
                                        <p id="sync<?php echo $key; ?>" class="fa  fa-rotate-right" style="margin:0 0 0px;<?php echo $f1; ?>"></p>
                                        <p id="de-sync<?php echo $key; ?>" class="fa  fa-refresh" style="margin:0 0 0px;<?php echo $f2; ?>" ></p>
                                    </button>
                                </td>
                                <td>
                                    <div class="input-group custom-search-form">
                                        <input id="kode_golongan<?php echo $key; ?>" name="kode_golongan[]" class="primary-key form-control" style="width:150px;display:none;" value="<?php echo $value->kode_golongan; ?>">
                                        <input id="kode_hidden<?php echo $key; ?>" name="kode_hidden[]" class="hidden-key form-control" style="display:none;" value="<?php echo $value->kode_golongan; ?>">

                                        <input id="nama_golongan<?php echo $key; ?>"  class="form-control" readonly="readonly" value="<?php echo $value->nama_golongan; ?>" style="width:450px;">
                                        <span class="input-group-btn">
                                             <button <?php echo $disabled; ?> id="btn-gol<?php echo $key; ?>" class="btn btn-default btn-modal button-disabled" type="button" url="<?php echo site_url('payroll/list_kelompok_organisasi'); ?>" label="List Golongan" attr-required="#kode_pt,#kode_benefit" attr-coloumn="kode_pt" attr-table="kode_organisasi#nama_organisasi" attr-target="list_golongan<?php echo $key; ?>" attr-param="kelompok_organisasi=5">
                                                    <i class="fa fa-chevron-down"></i>
                                            </button>
                                        </span>
                                    </div>
                                </td>
                                <td>
                                    <input <?php echo $disabled; ?> id="tahun<?php echo $key; ?>" name="tahun[]" class="form-control" style="width:80px;" value="<?php echo $value->bln; ?>">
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
                                    <button id="btn-sync0" type="button" class="btn btn-sync btn-sm" attr-data="#kode_golongan" is-lock="yes">
                                        <p id="sync0" class="fa  fa-rotate-right" style="margin:0 0 0px;"></p>
                                        <p id="de-sync0" class="fa  fa-refresh" style="margin:0 0 0px;display:none;" ></p>
                                    </button>
                                </td>
                                <td>
                                    <div class="input-group custom-search-form">
                                        <input id="kode_golongan0" name="kode_golongan[]" class="primary-key form-control" style="width:150px;display:none;">
                                        <input id="kode_hidden0" name="kode_hidden[]" class="hidden-key form-control" style="display:none;">

                                        <input class="form-control" id="nama_golongan0"  readonly="readonly" style="width:450px;">
                                        <span class="input-group-btn">
                                             <button id="btn-gol0" class="btn btn-default btn-modal button-disabled" type="button" url="<?php echo site_url('payroll/list_kelompok_organisasi'); ?>" label="List Golongan" attr-required="#kode_pt,#kode_benefit" attr-coloumn="kode_pt" attr-table="kode_organisasi#nama_organisasi" attr-target="list_golongan0" attr-param="kelompok_organisasi=5">
                                                    <i class="fa fa-chevron-down"></i>
                                            </button>
                                        </span>
                                    </div>
                                </td>
                                <td>
                                    <input id="tahun0" name="tahun[]" class="form-control" style="width:80px;" value="1">
                                </td>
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
                    <button id='btn-print1' type="button" class="btn btn-primary btn-sm" attr-url="<?php echo site_url("payroll/cetak_golongan_benefit"); ?>" attr-coloumn="kode_benefit" modul="report#1" data-toggle="tooltip" data-placement="top" title="Cetak Ke Layar Data Sanksi">
                        <p class="fa fa-file-text" style="margin:0 0 0px;"></p>
                    </button>
                    <button id="btn-save" toogle="disable" type="button" class="btn btn-primary btn-sm" data-toggle="tooltip" data-placement="top" title="Simpan Semua" style="margin-left:20px;">
                        <p class="fa fa-save" style="margin:0 0 0px;"></p>
                    </button>
                </div>
                <div class="col-sm-3 col-md-4 col-lg-3 col-xs-3">
                    <button id="btn-hapus" role="long" type="button" class="btn btn-danger btn-sm" style="background-color:#dd4b39;" attr-data="#kode_benefit">Hapus Detail </button>
                    <button id="btn-batal" role="long" type="button" class="btn btn-warning btn-sm" style="background-color:#C26304;" attr-data="#kode_benefit">Batal Simpan</button>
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
                <h4 class="modal-title" id="site-modal-label">List Benefit Golongan</h4>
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