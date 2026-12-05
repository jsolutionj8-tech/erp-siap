<!-- untuk commit -->
<!-- Page-Level Demo Scripts - Notifications - Use for reference -->
<!-- <script src="<?php echo base_url();?>js/main/main.js"></script> -->
<script src="<?php echo base_url();?>js/main/global_modal.js"></script>
<script src="<?php echo base_url();?>js/main/global_component.js"></script>
<script src="<?php echo base_url();?>js/main/global_proses.js"></script>
<script>
// tooltip demo
$(document).ready(function() {
    load_masking();

    $(document).on('click', '#global-sel-id tr' ,function() {
        var row = $(this).find('td').map(function() {
           return $(this).text();
        }).get();
        var modal = $('#global-sel-id').attr('modal');
        
        if (modal == 'site_list') {
            if (typeof row[3] !== "undefined") {
                $('#kode_pt').val($.trim(row[0]));
                get_site_name('<?php echo site_url("accounting/get_accounting_pt_name"); ?>',$.trim(row[0]),$.trim(row[1]));
                $('#global-modal').modal('hide');
                load_data();
            }
        }
    });

    $(document).on('change',"input[id^='input-kode-id']" ,function() {
        var list = new Array();
        $("input[id^='input-kode-id']").not(this).each(function() {
            var param = $(this).val();
            list.push(param);
        });

        if(jQuery.inArray($(this).val(),list) != -1){
            jAlert('Kode sudah dipakai!','Warning');
            $(this).val('');
            return false;
        }
});
//end//
});

function load_masking(){
    $('.currency').autoNumeric('init', {aSep: '.', aDec: ',' , mDec: '0'});
}

function load_data(){
    var kode_pt = $('#kode_pt').val();
    var url = '<?php echo site_url("sales/get_produk_list"); ?>';
    var param = $.param({ 'kode_pt' : kode_pt });
    $.ajax({ // ajax call starts
        type: 'POST',
        url: url, // JQuery loads serverside.php
        dataType: 'json', // Choosing a JSON datatype
        data: param,
        success: function(data) // Variable data contains the data we get from serverside
        { 
            var dor     =   new Array;
            var n = data.data.length;
            if (n > 0) {
                $('#table-body').html("");
                $.each(data.data, function(i,row){
                    var _data = [$.trim(row.kode_produk),
                                 $.trim(row.nama_produk),
                                 $.trim(row.inisial),
                                 $.trim(row.flag)];             
                    append_table(i,_data);
                    update_lock('#btn-sync'+i,row.flag);
                   // next_lock('#btn-sync'+i,row.flag);
                    load_masking();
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
    var jum = parseInt(i) + 1;
    var data = ['','','','1'];
    append_table(i,data);
    $('#jml').html('Jumlah Baris :'+jum);
}

function remove_row(){
    $('input[id^="chk-box"]:checked').closest('tr').next('tr').remove();
    $('input[id^="chk-box"]:checked').closest('tr').remove();
    if ($('input[id^="chk-box"]').closest('table tr').length == 0) {
        reset_data();
    };

    var len = $('#table-body tr').length;
    var jum = parseInt(len/2);
    $('#jml').html('Jumlah Baris :'+jum);
}

function reset_data(){
    $('#flag').val('1');
    $('#table-body').html('');
    var _data = ['','','','1'];
    append_table('0',_data);
    $('#jml').html('Jumlah Baris :'+1);
}

function append_table(index,data){
    var chk_id = 'chk-box'+index;
    var sync_id = "btn-sync"+index;
    var icon1 = "sync"+index;
    var icon2 = "de-sync"+index;

    var kode_id = 'input-kode-id'+index;
    var nama_id = 'input-name-id'+index;
    var inisial_id = 'input-inisial-id'+index;

    var flag_id = 'flag'+index;

    $('#table-body').append('<tr index="'+index+'">'
            +'<td class="bottom">'
                +'<input id="'+chk_id+'" type="checkbox"/>'
                +'<div id="'+flag_id+'" value="'+data[3]+'" class="flag"></div>'
            +'</td>'
            +'<td class="bottom">' 
                +'<button id="'+sync_id+'" type="button" class="btn btn-sync btn-sm" attr-coloumn="kode_pt" attr-data="#kode_pt" is-lock="yes">'
                    +'<p id="'+icon1+'" class="fa  fa-rotate-right" style="margin:0 0 0px;"></p>'
                    +'<p id="'+icon2+'" class="fa  fa-refresh" style="margin:0 0 0px;display:none;" ></p>'
                +'</button>'
            +'</td>'
            +'<td class="bottom">'
                +'<input id="'+kode_id+'" value="'+data[0]+'" name="kode_id[]" class="form-control primary-key" style="width:50px;">'
                +'<input id="last-data'+index+'" style="display:none;" value="'+data[0]+'" name="last-data[]" class="form-control hidden-key" style="width:50px;">'
            +'</td>'
            +'<td><input id="'+nama_id+'" value="'+data[1]+'" name="nama[]" class="form-control" style="width:250px;"></td>'
            +'<td><input id="'+inisial_id+'" value="'+data[2]+'" name="inisial[]" class="form-control" type="text" style="width:100px;"></td>'
        +'</tr>');
    load_masking();
}

function complete_transaction(){
    $('.form-submit :input').not(':button, :checkbox').attr('disabled','disabled');
    $("button[id^='btn-sync']").each(function(){
        var id = $(this).attr('id');
        update_lock('#'+id,2);
        //next_lock('#'+id,2);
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
        //next_lock('#'+id,1);
    });
}

function replicate_hidden(button){
    var value = $(button).closest('tr').find('.primary-key').val();
    $(button).closest('tr').find('.hidden-key').val(value);
}

</script>

<h1 class="page-header">Setup Produk</h1>
<h5><a href="<?php echo site_url('sales');?>">Sales</a> / Setup Produk</h5>
<div class="panel panel-default">
    <div class="panel-heading header-container">
        <div class="row">
            <div class="col-sm-12 col-md-12 col-lg-12 col-xs-12">
                <div class="form-inline">
                    <center>
                        <label style="font-size:24px;" class="header-label">Setup Produk</label>
                    </center>
                </div>
            </div>
        </div>
    </div>
    <div class="panel-body">
        <div class="backdrop"></div><div class="modals"><img src="<?php echo base_url();?>/img/loading.gif" alt="" title="" /></div>
        <form role="form" method="POST" action="<?php echo site_url('sales/proses_detail_produk'); ?>"  method="POST" class="form-submit" name="" sync="sync">
            <!--##-->
            <div id="top-modul">
                <input id="modul" value="setup" style="display:none;"/>
                <input id="h_flag" value="1" style="display:none;"/>
                <input id="method" name="method" value="insert:all" style="display:none;"/>
            </div>
            <!--##-->
            <!--MIDDLE COL-->
            <div class="col-sm-12 col-md-12 col-lg-12 col-proses_detail_transportirxs-12" style="margin-top:20px;margin-left:10px">
                <div class="row" id="table-row">
                    <table id="table-fixed" class="table table-bordered table-hover" style="margin-bottom:-5px;">
                        <thead>
                            <tr>
                                <th style="width:10px;">
                                    <input type="checkbox" id="check-all"/>
                                </th>
                                <th></th>
                                <th>Kode</th>
                                <th>Nama Produk</th>
                                <th>inisial</th>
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
                                    <input id="chk-box<?php echo $value->flag; ?>" type="checkbox"/>
                                    <div id="flag<?php echo $key; ?>" value="<?php echo $value->flag; ?>" class="flag"></div>
                                </td>
                                <td class="bottom"> 
                                    <button <?php echo $disabled; ?> id="btn-sync<?php echo $key; ?>" type="button" class="btn btn-sync btn-sm" attr-data="#kode_pt" is-lock="yes" <?php echo $c; ?>>
                                        <p id="sync<?php echo $key; ?>" class="fa  fa-rotate-right" style="margin:0 0 0px;<?php echo $f1; ?>"></p>
                                        <p id="de-sync<?php echo $key; ?>" class="fa  fa-refresh" style="margin:0 0 0px;<?php echo $f2; ?>" ></p>
                                    </button>
                                </td>
                                <td class="bottom">
                                    <input <?php echo $disabled; ?> id="input-kode-id<?php echo $key; ?>"  name="kode_id[]" class="form-control" style="width:50px;" value="<?php echo $value->kode_produk; ?>">
                                    <input id="last-data<?php echo $key; ?>" style="display:none;" name="last-data[]" class="form-control" style="width:50px;" value="<?php echo $value->kode_produk; ?>">
                                </td>
                                <td><input <?php echo $disabled; ?> id="input-name-id<?php echo $key; ?>" name="nama[]" class="form-control" type="text" style="width:250px" value="<?php echo $value->nama_produk; ?>"></td>
                                <td><input <?php echo $disabled; ?> id="input-inisial-id<?php echo $key; ?>" name="inisial[]" class="form-control" type="text" style="width:100px" value="<?php echo $value->inisial; ?>"></td>
                            </tr>
                            <?php } ?>
                            <?php }else{ ?>
                            <tr index="0">
                                <td class="bottom">
                                    <input id="chk-box0" type="checkbox"/>
                                    <div id="flag0" value="1" class="flag"></div>
                                </td>
                                <td class="bottom"> 
                                    <button id="btn-sync0" type="button" class="btn btn-sync btn-sm" attr-coloumn="kode_pt" attr-data="#kode_pt" is-lock="yes">
                                        <p id="sync0" class="fa  fa-rotate-right" style="margin:0 0 0px;"></p>
                                        <p id="de-sync0" class="fa  fa-refresh" style="margin:0 0 0px;display:none;" ></p>
                                    </button>
                                </td>
                                <td class="bottom">
                                    <input id="input-kode-id0" name="kode_id[]" class="form-control" style="width:50px;">
                                    <input id="last-data0" style="display:none;" name="last-data[]" class="form-control" style="width:50px;">
                                </td>
                                <td><input id="input-name-id0" name="nama[]" class="form-control" type="text" style="width:250px"></td>
                                <td><input id="input-inisial-id0" name="inisial[]" class="form-control" type="text" style="width:100px"></td>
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
                    <button id="btn-add-row" toogle="disable" type="button" class="btn btn-primary btn-sm" data-toggle="tooltip" data-placement="top" title="Tambah Baris">
                        <p class="fa fa-plus" style="margin:0 0 0px;"></p>
                    </button>
                    <button id='btn-print' type="button" class="btn btn-primary btn-sm" attr-url="<?php echo site_url("sales/cetak_transportir"); ?>" attr-coloumn="kode_pt" modul="report#1" style="margin-left:20px;" data-toggle="tooltip" data-placement="top" title="Cetak Ke Layar Data Transportir">
                        <p class="fa fa-file-text" style="margin:0 0 0px;"></p>
                    </button>
                    <button id="btn-save" toogle="disable" type="button" class="btn btn-primary btn-sm" data-toggle="tooltip" data-placement="top" title="Simpan Semua" attr-coloumn="kode_pt">
                        <p class="fa fa-save" style="margin:0 0 0px;"></p>
                    </button>
                </div>
                <div class="col-sm-3 col-md-4 col-lg-3 col-xs-4">
                    <button id="btn-hapus" role="long" type="button" class="btn btn-danger btn-sm" style="background-color:#dd4b39;" attr-coloumn="kode_pt" attr-data="#kode_pt">Hapus Detail </button>
                    <button id="btn-batal" role="long" type="button" class="btn btn-warning btn-sm" style="background-color:#C26304;" attr-coloumn="kode_pt" attr-data="#kode_pt">Batal Simpan</button>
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
                    <table  class="table table-hover" id="global-sel-id" modal="">
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- /.modal -->