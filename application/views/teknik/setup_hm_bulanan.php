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
        
        if (modal == 'list_bulan') {
            if (typeof row[0] !== "undefined") {
                $('#kelompok_bulan').val($.trim(row[0]));
                $('#hm').val($.trim(row[1]));
                $('#global-modal').modal('hide');
                load_data();
            }
        }
    });


    $(document).on('focus','input[id^="kode_bulan"]' ,function() {
        var previous = $(this).val();
        var penampung = new Array();
        
        if ($(this).val() != '') {
           $('#kode_hidden').val($(this).val());  
        }; 

        $("input:text[id^='kode_bulan']").each(function() {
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

    $(document).on('focusout','input[id^="tahun"]' ,function() {
        load_data();
    });
//end//
});

function add_row(){
    var len = $('#table-body tr:last').closest('tr').attr('index');
    var i = parseInt(len) + 1;
    var jum = parseInt(i)+1;

    var data = ['0','0','-','1'];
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
    var data = ['0','0','-','1'];
    append_table(0,data);
    $('#jml').html('Jumlah Baris :'+1);
}

function append_table(index,data){
    var chk_id = 'chk-box'+index;
    var sync_id = "btn-sync"+index;
    var icon1 = "sync"+index;
    var icon2 = "de-sync"+index;

    var kode_bulan = 'kode_bulan'+index;
    var last_id = 'kode_hidden'+index;
    var nama_id = 'hm'+index;
    var keterangan_id = 'keterangan'+index;
    var flag_id = 'flag'+index;

    $('#table-body').append('<tr index="'+index+'">'
        +'<td class="bottom">'
            +'<input id="'+chk_id+'" type="checkbox"/>'
             +'<div id="'+flag_id+'" value="'+data[3]+'" class="flag"></div>'
        +'</td>'
        +'<td>'
          +'<input id="'+kode_bulan+'"  name="kode_bulan[]" class="primary-key form-control" style="width:150px;" maxlength="2" value="'+data[0]+'">'
          +'<input id="'+last_id+'" name="kode_hidden[]" class="hidden-key form-control" value="'+data[0]+'" style="display:none;">'
        +'</td>'
        +'<td><input id="'+nama_id+'" name="hm[]" class="form-control" style="width:120px;" maxlength="40" value="'+data[1]+'"></td>'
        +'<td><input id="'+keterangan_id+'" name="keterangan[]" class="form-control" style="width:450px;" maxlength="40" value="'+data[2]+'"></td>'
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

function load_data(){
    var tahun = $('#tahun').val();
    var url = '<?php echo site_url("teknik/list_hm_bulanan"); ?>';
    var param = $.param({ 'tahun' : tahun });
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
                    var _data = [row.bulan,
                                row.hm,
                                row.keterangan,
                                row.flag];

                    append_table(i,_data);
                }); 
                $('#jml').html('Jumlah Baris :'+n);
            }else{
                jAlert('Data Kosong!','Warning');
                reset_data();
            }
        },error: function(XMLHttpRequest, textStatus, errorThrown) {
            jAlert("Error "+errorThrown,'WARNING');
            $(".backdrop").css("display","none");
            $(".modals").css("display","none");
        } 
    });
}

</script>

<h1 class="page-header">Setup HM per bulan</h1>
<h5><a href="<?php echo site_url('teknik');?>">Teknik</a> / Setup HM per bulan</h5>
<div class="panel panel-default">
    <div class="panel-heading header-container">
        <div class="row">
            <div class="col-sm-12 col-md-12 col-lg-12 col-xs-12">
                <div class="form-inline">
                    <center>
                        <label style="font-size:24px;" class="header-label">Setup HM per bulan</label>
                    </center>
                </div>
            </div>
        </div>
    </div>
    <div class="panel-body">
        <div class="backdrop"></div><div class="modals"><img src="<?php echo base_url();?>/img/loading.gif" alt="" title="" /></div>
        <form role="form" method="POST" action="<?php echo site_url('teknik/proses_hm_bulanan'); ?>"  method="POST" class="form-submit" name="" sync="sync">
            <!--##-->
            <div id="top-modul">
                <input id="modul" value="setup" style="display:none;"/>
                <input id="h_flag" value="1" style="display:none;"/>
                <input id="method" name="method" value="insert:all" style="display:none;"/>
            </div>
            <!--##-->
            <div class="row-fluid">
                <!--LEFT COL-->
                <div class="col-sm-6 col-md-6 col-lg-6 col-xs-6">
                    <div class="row">
                        <div class="col-sm-3 col-md-3 col-lg-3 col-xs-3">
                            <label>Tahun</label>
                            <div class="form-group">
                                <input class="form-control" id="tahun" name="tahun" value="">
                            </div>
                        </div>
                    </div>
                </div>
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
                                <th>Bulan</th>
                                <th>HM</th>
                                <th>Keterangan</th>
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
                                    <input <?php echo $disabled; ?> id="kode_bulan<?php echo $key; ?>"  name="kode_bulan[]" class="primary-key form-control" style="width:150px;" maxlength="2" value="<?php echo $value->kode_bulan; ?>">
                                    <input id="kode_hidden<?php echo $key; ?>" name="kode_hidden[]" class="hidden-key form-control" value="<?php echo $value->kode_bulan; ?>" style="display:none;">
                                </td>
                                <td><input <?php echo $disabled; ?> id="hm<?php echo $key; ?>" name="hm[]" class="form-control" style="width:120px;"  maxlength="40" value="<?php echo $value->hm; ?>"></td>
                                <td><input <?php echo $disabled; ?> id="keterangan<?php echo $key; ?>" name="keterangan[]" class="form-control" style="width:450px;"  maxlength="40" value="<?php echo $value->keterangan; ?>"></td>
                            </tr>
                            <?php } ?>
                            <?php }else{ ?>
                                <tr index="0">
                                <td class="bottom">
                                    <input id="chk-box0" type="checkbox"/>
                                    <div id="flag0" value="1" class="flag"></div>
                                </td>
                                <td>
                                    <input id="kode_bulan0"  name="kode_bulan[]" class="primary-key form-control" style="width:150px;" maxlength="2" value="0">
                                    <input id="kode_hidden0" name="kode_hidden[]" class="hidden-key form-control" value="0" style="display:none;">
                                </td>
                                <td><input id="hm0" name="hm[]" class="form-control" style="width:120px;"  maxlength="40" value="0"></td>
                                <td><input id="keterangan0" name="keterangan[]" class="form-control" style="width:450px;"  maxlength="40" value="-"></td>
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
                    <button id="btn-hapus" role="long" type="button" class="btn btn-danger btn-sm" style="background-color:#dd4b39;" attr-data="#tahun">
                        <p class="fa fa-minus" style="margin:0 0 0px;"></p>
                    </button>
                    <button id='btn-print1' type="button" class="btn btn-primary btn-sm" attr-url="<?php echo site_url("payroll/cetak_jenis_bulan"); ?>" attr-coloumn="tahun" modul="report#1" data-toggle="tooltip" data-placement="top" title="Cetak Ke Layar Data Supplier">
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