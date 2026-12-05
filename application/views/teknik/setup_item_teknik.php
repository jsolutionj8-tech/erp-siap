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
        
        if (modal == 'list_item') {
            if (typeof row[0] !== "undefined") {
                $('#kelompok_item').val($.trim(row[0]));
                $('#nama_item').val($.trim(row[1]));
                $('#global-modal').modal('hide');
                load_data();
            }
        }
    });


    $(document).on('focus','input[id^="kode_item"]' ,function() {
        var previous = $(this).val();
        var penampung = new Array();
        
        if ($(this).val() != '') {
           $('#kode_hidden').val($(this).val());  
        }; 

        $("input:text[id^='kode_item']").each(function() {
           penampung.push($(this).val());
        });
        
        $(this).change(function() {
            if(jQuery.inArray($(this).val(),penampung) != -1){
                jAlert('Kode Sudah dipakai!','Warning');
                $(this).val(previous);
                return false;
            }
        });
    });
//end//
});

function add_row(){
    var len = $('#table-body tr:last').closest('tr').attr('index');
    var i = parseInt(len) + 1;
    var jum = parseInt(i)+1;

    var data = ['00','-','-','1'];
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
    var data = ['00','-','-','1'];
    append_table(0,data);
    $('#jml').html('Jumlah Baris :'+1);
}

function append_table(index,data){
    var chk_id = 'chk-box'+index;
    var sync_id = "btn-sync"+index;
    var icon1 = "sync"+index;
    var icon2 = "de-sync"+index;

    var kode_item = 'kode_item'+index;
    var last_id = 'kode_hidden'+index;
    var nama_id = 'nama_item'+index;
    var satuan_id = 'satuan'+index;
    var flag_id = 'flag'+index;

    $('#table-body').append('<tr index="'+index+'">'
        +'<td class="bottom">'
            +'<input id="'+chk_id+'" type="checkbox"/>'
             +'<div id="'+flag_id+'" value="'+data[3]+'" class="flag"></div>'
        +'</td>'
        +'<td>'
          +'<input id="'+kode_item+'"  name="kode_item[]" class="primary-key form-control" style="width:150px;" maxlength="2" value="'+data[0]+'">'
          +'<input id="'+last_id+'" name="kode_hidden[]" class="hidden-key form-control" value="'+data[0]+'" style="display:none;">'
        +'</td>'
        +'<td><input id="'+nama_id+'" name="nama_item[]" class="form-control" style="width:450px;" maxlength="40" value="'+data[1]+'"></td>'
        +'<td><input id="'+satuan_id+'" name="satuan[]" class="form-control" style="width:150px;" maxlength="40" value="'+data[2]+'"></td>'
    +'</tr>');
}

function complete_transaction(){
    $(".primary-key").each(function(){
        var value = $(this).val();
        $(this).next().val(value);
    });
}

function replicate_hidden(button){
    var value = $(button).closest('tr').find('.primary-key').val();
    $(button).closest('tr').find('.hidden-key').val(value);
}
</script>

<h1 class="page-header">Setup Item Pekerjaan Operasional Teknik</h1>
<h5><a href="<?php echo site_url('teknik');?>">Teknik</a> / Setup Item Pekerjaan Operasional Teknik</h5>
<div class="panel panel-default">
    <div class="panel-heading header-container">
        <div class="row">
            <div class="col-sm-12 col-md-12 col-lg-12 col-xs-12">
                <div class="form-inline">
                    <center>
                        <label style="font-size:24px;" class="header-label">Setup Item Pekerjaan Operasional Teknik</label>
                    </center>
                </div>
            </div>
        </div>
    </div>
    <div class="panel-body">
        <div class="backdrop"></div><div class="modals"><img src="<?php echo base_url();?>/img/loading.gif" alt="" title="" /></div>
        <form role="form" method="POST" action="<?php echo site_url('teknik/proses_item_teknik'); ?>"  method="POST" class="form-submit" name="" sync="sync">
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
                                <th>Kode</th>
                                <th>Item Pekerjaan</th>
                                <th>Satuan</th>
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
                                    //$disabled = "disabled";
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
                                <td>
                                    <input <?php echo $disabled; ?> id="kode_item<?php echo $key; ?>"  name="kode_item[]" class="primary-key form-control" style="width:150px;" maxlength="2" value="<?php echo $value->kode_item; ?>">
                                    <input id="kode_hidden<?php echo $key; ?>" name="kode_hidden[]" class="hidden-key form-control" value="<?php echo $value->kode_item; ?>" style="display:none;">
                                </td>
                                <td><input <?php echo $disabled; ?> id="nama_item<?php echo $key; ?>" name="nama_item[]" class="form-control" style="width:450px;"  maxlength="40" value="<?php echo $value->nama_item; ?>"></td>
                                <td><input <?php echo $disabled; ?> id="satuan<?php echo $key; ?>" name="satuan[]" class="form-control" style="width:150px;"  maxlength="40" value="<?php echo $value->satuan; ?>"></td>
                            </tr>
                            <?php } ?>
                            <?php }else{ ?>
                                <tr index="0">
                                <td class="bottom">
                                    <input id="chk-box0" type="checkbox"/>
                                    <div id="flag0" value="1" class="flag"></div>
                                </td>
                                <td>
                                    <input id="kode_item0"  name="kode_item[]" class="primary-key form-control" style="width:150px;" maxlength="2" value="00">
                                    <input id="kode_hidden0" name="kode_hidden[]" class="hidden-key form-control" value="00" style="display:none;">
                                </td>
                                <td><input id="nama_item0" name="nama_item[]" class="form-control" style="width:450px;"  maxlength="40" value="-"></td>
                                <td><input id="satuan0" name="satuan[]" class="form-control" style="width:150px;"  maxlength="40" value="-"></td>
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
                    <button id="btn-hapus" role="long" type="button" class="btn btn-danger btn-sm" style="background-color:#dd4b39;" attr-data="#kelompok_item">
                        <p class="fa fa-minus" style="margin:0 0 0px;"></p>
                    </button>
                    <button id='btn-print1' type="button" class="btn btn-primary btn-sm" attr-url="<?php echo site_url("payroll/cetak_jenis_item"); ?>" attr-coloumn="kelompok_item" modul="report#1" data-toggle="tooltip" data-placement="top" title="Cetak Ke Layar Data Supplier">
                        <p class="fa fa-file-text" style="margin:0 0 0px;"></p>
                    </button>
                    <button id="btn-save" toogle="disable" type="button" class="btn btn-primary btn-sm" data-toggle="tooltip" data-placement="top" title="Simpan Semua" style="margin-left:20px;">
                        <p class="fa fa-save" style="margin:0 0 0px;"></p>
                    </button>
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
                <h4 class="modal-title" id="site-modal-label">List Jenis Item</h4>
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