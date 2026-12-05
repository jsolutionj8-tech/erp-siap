<!-- untuk commit -->
<!-- Page-Level Demo Scripts - Notifications - Use for reference -->
<script src="<?php echo base_url();?>js/main/global_modal.js"></script>
<script src="<?php echo base_url();?>js/main/global_component.js"></script>
<script src="<?php echo base_url();?>js/main/global_proses.js"></script>
<script>
// tooltip demo
$(document).ready(function() {
    reload_datetime();
    $('#btn-add-row,#btn-save, :checkbox,input[id^="input-tanggal"],input[id^="input-ket"]').attr('disabled','disabled');
    $(document).on('change', '#tahun' ,function() {
        load_data();
    });

    $(document).on('focusout', 'input[id^="input-tanggal"]',function() {
        var value = $(this).val();
        var field = $(this).attr('id');

        var url    = '<?php echo site_url("payroll/get_mass_leave_date"); ?>';
        var param  = $.param({'tanggal': value});
       
        $.ajax({ // ajax call starts
            type : 'POST',
            url: url, // JQuery loads serverside.php
            dataType: 'json', // Choosing a JSON datatype
            data: param,
            success: function(data) // Variable data contains the data we get from serverside
            {   
                var n = data.data.length;
                if (n != 0) {
                    jAlert('Tanggal sudah dipakai!','Warning');
                    $('#'+field).val('');
                    return false;
                } else {
                    return true;
                }
            }
        });
        
    });

    $(document).on('change',"input[id^='input-tanggal']" ,function() {
        var list = new Array();
        $("input[id^='input-tanggal']").not(this).each(function() {
            var param = $(this).val();
            list.push(param);
        });

        if(jQuery.inArray($(this).val(),list) != -1){
            jAlert('Tanggal sudah dipakai!','Warning');
            $(this).val('');
            return false;
        }
    });

});

function reload_datetime(){
    var tahun = $("#tahun").val();
    $(".datetime").mask("99/"+"99/"+tahun,{placeholder:"dd/mm/yyyy"}); 
}

function load_data(){
    var tahun = $('#tahun').val();
    var url   = '<?php echo site_url("payroll/get_cb_detail"); ?>';
    var param = $.param({ 'tahun' : tahun });
    $.ajax({ // ajax call starts
        type: 'POST',
        url: url, // JQuery loads serverside.php
        dataType: 'json', // Choosing a JSON datatype
        data: param,
        success: function(data) // Variable data contains the data we get from serverside
        { 
            var dor = new Array;
            var n = data.data.length;
            if (n > 0) {
                $('#table-body').html("");
                var z=0;
                $.each(data.data, function(i,row){
                    var _data = [$.trim(row.tgl),
                                 $.trim(row.keterangan),
                                 $.trim(row.flag)];                          
                    append_table(i,_data);
                    update_lock('#btn-sync'+i,row.flag);

                    if($.trim(row.flag) == '1') {
                        z++;
                    }    
                });
                $('#btn-add-row,#btn-save, :checkbox').attr('disabled','disabled');
                if(z > 0) {
                    $('#btn-save,#btn-add-row').removeAttr("disabled");
                    $('#btn-batal').attr('disabled','disabled');
                }
                $('#check-all').removeAttr("disabled");
                $('#jml').html('Jumlah Baris :'+n);
            }else{
                jAlert('Data Kosong!','Warning');
                reset_data();
                $('#btn-add-row,#btn-save,#check-all').removeAttr("disabled");
            }
        }
    });
}

function add_row(){
    var len = $('#table-body tr:last').closest('tr').attr('index');
    var i = parseInt(len) + 1;
    var jum = parseInt(i) + 1;

    var data = ['','-','1'];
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
    $('#flag').val('1');
    $('#table-body').html('');
    var _data = ['','-','1'];
    append_table('0',_data);
    $('#jml').html('Jumlah Baris :'+1);
}

function append_table(index,data){
    var chk_id = 'chk-box'+index;
    var sync_id = "btn-sync"+index;
    var icon1 = "sync"+index;
    var icon2 = "de-sync"+index;

    var tanggal = 'input-tanggal'+index;
    var ket     = 'input-ket'+index;

    var flag_id = 'flag'+index;

    $('#table-body').append('<tr index="'+index+'">'
            +'<td class="bottom">'
                +'<input id="'+chk_id+'" type="checkbox"/>'
                +'<div id="'+flag_id+'" value="'+data[3]+'" class="flag"></div>'
            +'</td>'
            +'<td class="bottom" style="display:none">' 
                +'<button id="'+sync_id+'" type="button" style="visibility:hidden" class="btn btn-sync btn-sm" attr-coloumn="tahun" attr-data="#tahun" is-lock="yes">'
                    +'<p id="'+icon1+'" class="fa  fa-rotate-right" style="margin:0 0 0px;"></p>'
                    +'<p id="'+icon2+'" class="fa  fa-refresh" style="margin:0 0 0px;display:none;" ></p>'
                +'</button>'
            +'</td>'
            +'<td class="bottom">'
                +'<input id="'+tanggal+'" value="'+data[0]+'" name="tanggal[]" class="form-control centering datetime primary-key" style="width:120px;">'
                +'<input id="last-data'+index+'" style="display:none;width:120px" value="'+data[0]+'" name="last-data[]" class="form-control hidden-key">'
            +'</td>'       
            +'<td><input id="'+ket+'" value="'+data[1]+'" name="ket[]" class="form-control" type="text" style="width:500px;"></td>'
        +'</tr>');
    reload_datetime();
}

function complete_transaction(){
    $('.form-submit :input').not('#btn-batal,#btn-hapus,#tahun,#check-all').attr('disabled','disabled');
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

    $('#btn-add-row,#btn-save,:checkbox').removeAttr("disabled");
}

function replicate_hidden(button){
    var value = $(button).closest('tr').find('.primary-key').val();
    $(button).closest('tr').find('.hidden-key').val(value);
}

</script>
<h1 class="page-header">Setup Cuti Bersama</h1>
<h5><a href="<?php echo site_url('pabrik');?>">Payroll</a> /Setup Cuti Bersama</h5>
<div class="panel panel-default">
    <div class="panel-heading header-container">
        <div class="row">
            <div class="col-sm-12 col-md-12 col-lg-12 col-xs-12">
                <div class="form-inline">
                    <center>
                        <label style="font-size:24px;" class="header-label">Setup Cuti Bersama</label>
                    </center>
                </div>
            </div>
        </div>
    </div>
    <div class="panel-body">
        <div class="backdrop"></div><div class="modals"><img src="<?php echo base_url();?>/img/loading.gif" alt="" title="" /></div>
        <form role="form" method="POST" action="<?php echo site_url('payroll/proses_cuti_bersama'); ?>"  method="POST" class="form-submit" name="" sync="sync">
            <!--##-->
            <div id="top-modul">
                <input id="modul" value="setup" style="display:none;"/>
                <input id="h_flag" value="1" style="display:none;"/>
                <input id="method" name="method" value="insert:all" style="display:none;"/>
            </div>
            <!--##-->
            <!--MIDDLE COL-->
            <div id="head-modul">
                <div class="col-sm-12 col-md-12 col-lg-12 col-xs-12">
                    <div class="row">
                        <div class="col-sm-2 col-md-3 col-lg-2 col-xs-2">
                            <div class="form-group">
                                <label>TAHUN</label>
                                <select name="tahun" id="tahun" class="form-control">
                                    <option value="">--Pilih Tahun--</option>
                                    <?php
                                         $y = date('Y');
                                         for($i=$y;$i>2011;$i--){
                                            echo '<option value="'.$i.'">'.$i.'</option>';
                                         }
                                    ?>
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="separator">&nbsp;</div>
                </div>
            </div>
            <div class="row">&nbsp;</div>
            <div class="col-sm-12 col-md-12 col-lg-12 col-proses_detail_transportirxs-12" style="margin-top:20px;margin-left:10px">
                <div class="row" id="table-row">
                    <table id="table-fixed" class="table table-bordered table-hover" style="margin-bottom:-5px;">
                        <thead>
                            <tr>
                                <th style="width:10px;">
                                    <input type="checkbox" id="check-all"/>
                                </th>
                                <th style="display:none"></th>
                                <th>Tanggal</th>
                                <th>Keterangan</th>
                            </tr>
                        </thead>
                        <tbody id="table-body">
                            <tr index="0">
                                <td class="bottom">
                                    <input id="chk-box0" type="checkbox"/>
                                    <div id="flag0" value="1" class="flag"></div>
                                </td>
                                <td class="bottom" style="display:none"> 
                                    <button id="btn-sync0" type="button" class="btn btn-sync btn-sm" attr-coloumn="tahun" attr-data="#tahun" is-lock="yes">
                                        <p id="sync0" class="fa  fa-rotate-right" style="margin:0 0 0px;"></p>
                                        <p id="de-sync0" class="fa  fa-refresh" style="margin:0 0 0px;display:none;" ></p>
                                    </button>
                                </td>
                                <td class="bottom">
                                    <input id="input-tanggal0"  name="tanggal[]" class="form-control centering datetime primary-key" value="-" style="width:120px;">
                                    <input id="last-data0" style="display:none;" name="last-data[]" class="form-control hidden-key">
                                </td>
                                <td>
                                    <input id="input-ket0" name="ket[]" class="form-control" type="text" style="width:500px;" value="-">
                                </td>
                            </tr>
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
                    <button id="btn-add-row" toogle="disable" type="button" class="btn btn-primary btn-sm" data-toggle="tooltip" data-placement="top" title="Tambah Baris">
                        <p class="fa fa-plus" style="margin:0 0 0px;"></p>
                    </button>
                    <button id="btn-save" toogle="disable" type="button" class="btn btn-primary btn-sm" data-toggle="tooltip" data-placement="top" title="Simpan Semua" attr-coloumn="tahun">
                        <p class="fa fa-save" style="margin:0 0 0px;"></p>
                    </button>
                </div>
                <div class="col-sm-3 col-md-4 col-lg-3 col-xs-4">
                    <button id="btn-hapus" role="long" type="button" class="btn btn-danger btn-sm" style="background-color:#dd4b39;" attr-coloumn="tahun" attr-data="#tahun">Hapus Detail </button>
                    <button id="btn-batal" role="long" type="button" class="btn btn-warning btn-sm" style="background-color:#C26304;" attr-coloumn="tahun" attr-data="#tahun">Batal Simpan</button>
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
                <h4 class="modal-title" id="global-modal-label"></h4>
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