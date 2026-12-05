<!-- untuk commit -->
<!-- Page-Level Demo Scripts - Notifications - Use for reference -->
<script type="text/javascript">
var u_site = '<?php echo site_url("payroll/getSiteList"); ?>';
var u_akt = '<?php echo site_url("accounting/get_kode_aktivitas"); ?>';
var u_perk = '<?php echo site_url("accounting/get_kode_perkiraan"); ?>';
</script>

<script src="<?php echo base_url();?>js/main/main.js"></script>
<script>
$(document).ready(function() {
    load_masking();
    $(document).on('change', '#input-kodeperk-id' ,function() {
        var k_pt = $("#input-site-id").val();
        var grup = $('input[id^="optionAccount"]:checked').val();
        var k_perk = $('#input-kodeperk-id').val().replace(/-/g,'');

        if (k_pt.length > 0 ) {
            if (k_perk == '') {
                $('#input-kodeperk-name').val('');
                load_data();
            }else{
                var url = '<?php echo site_url("accounting/get_kode_perkiraan"); ?>';
                var param = $.param({ 'k_pt' :  k_pt, 'grup': '', 'k_perk': k_perk });
                $.ajax({ // ajax call starts
                    type : 'POST',
                    url: url, // JQuery loads serverside.php
                    dataType: 'json', // Choosing a JSON datatype
                    data: param,
                    success: function(data) // Variable data contains the data we get from serverside
                    {   
                        var n = data.data.length;
                        if (n != 0) {
                            $.each(data.data, function(i,row){
                                var nama = $.trim(row.nama_perkiraan);
                                $('#input-kodeperk-name').val(nama);
                            });
                        }
                        load_data();
                    }
                });
            }
        }else{
            jAlert('KODE PT KOSONG!','Warning');
        }
    });

    $(document).on('change','#bulan', function(){
        load_data();
    });

    $(document).on('change','#tahun', function(){
        load_data();
    });

    $(document).on('change','#input-level1-id', function(){
        load_data();
    });

    $(document).on('change','#input-level2-id', function(){
        load_data();
    });

    $("#btn-level1").click(function() {
        $('#global-modal-label').text('Level');
        $('#global-sel-id').html('');
        $('#global-sel-id').append('<tbody>');
        for (var i = 1; i <= 5; i++) {
            $('#global-sel-id').append('<tr><td>'+i+'</td></tr>');
        };
        $('#global-sel-id').append('</tbody>');
        $('#global-sel-id').attr('modal','level_list1');
        $('#global-modal').modal('show');
    });

    $("#btn-level2").click(function() {
        $('#global-modal-label').text('Level');
        $('#global-sel-id').html('');
        $('#global-sel-id').append('<tbody>');
        for (var i = 1; i <= 5; i++) {
            $('#global-sel-id').append('<tr><td>'+i+'</td></tr>');
        };
        $('#global-sel-id').append('</tbody>');
        $('#global-sel-id').attr('modal','level_list2');
        $('#global-modal').modal('show');
    });

    $(document).on('click', '#global-sel-id tr' ,function() {
        var row = $(this).find('td').map(function() {
           return $(this).text();
        }).get();
        var modal = $('#global-sel-id').attr('modal');
        if (modal == 'site_list') {
            if (typeof row[3] !== "undefined") {
                $('#input-site-id').val($.trim(row[0]));
                get_site_name('<?php echo site_url("accounting/get_accounting_pt_name"); ?>',$.trim(row[0]),$.trim(row[1]));
                $('#global-modal').modal('hide');
                load_data();
            }
        }else if (modal == 'perk_list') {
            if (typeof row[0] !== "undefined") {
                $('#input-kodeperk-id').val($.trim(row[0]));
                $('#input-kodeperk-name').val($.trim(row[1]));
                $('#global-modal').modal('hide');
                load_data(); 
            }
        }else if (modal == 'level_list1') {
            if (typeof row[0] !== "undefined") {
                $('#input-level1-id').val($.trim(row[0]));
                $('#global-modal').modal('hide');
                load_data();
            }
        }else if (modal == 'level_list2') {
            if (typeof row[0] !== "undefined") {
                $('#input-level2-id').val($.trim(row[0]));
                $('#global-modal').modal('hide');
                load_data();
            }
        }
    });
//end//
});

function load_masking(tipe){
    $("input[id^='input-kode-id']").mask("9-9-99-99-99",{placeholder:"#-#-##-##-##"});
    $('input[id^="input-saldoaw-id"]').autoNumeric('init', {aSep: '.', aDec: ','});
    $('input[id^="input-jumlah-id"]').autoNumeric('init', {aSep: '.', aDec: ','});  
    $('input[id^="input-saldoak-id"]').autoNumeric('init', {aSep: '.', aDec: ','});    
}

function append_table(x,data){
    var kode_id = 'input-kode-id'+x;
    var btn_kode = 'btn-kode'+x;
    var last_id = 'input-last-id'+x;
    var nama_id = 'input-nama-id'+x;
    var status = 'input-status-id'+x;
    var saldoaw = 'input-saldoaw-id'+x;
    var jumlah_id = 'input-jumlah-id'+x;
    var saldoak = 'input-saldoak-id'+x;
    var flag_id = 'flag'+x;
    var style = "";

    if (data[6] == '0') {
        style = "";
    }else if (data[6] == '1') {
        style = "style='padding-left:25px;'";
    }else if (data[6] == '2') {
        style = "style='padding-left:45px;'";
    }else if (data[6] == '3') {
        style = "style='padding-left:65px;'";
    }else if (data[6] == '4') {
        style = "style='padding-left:85px;'";
    }else{
        style = "style='padding-left:105px;'";
    }

    $('#tbl-input-trans').append('<tr index="'+x+'">'
                    +'<td>'
                        +'<div class="input-group custom-search-form">'
                            +'<input id="'+kode_id+'" name="kode[]" value="'+data[0]+'" class="primary form-control field-container width-160" readonly="readonly">'
                            +'<span class="input-group-btn">'
                                +'<button id="'+btn_kode+'" class="btn btn-default" type="button" disabled="disabled">'
                                    +'<i class="fa fa-chevron-down"></i>'
                                +'</button>'
                            +'</span>'
                        +'</div>'
                        +'<input id="'+last_id+'" name="last-data[]" value="'+data[0]+'"  class="secondary form-control" style="display:none;">'
                    +'</td>'
                    +'<td><input id="'+nama_id+'" name="nama[]" value="'+data[1]+'" '+style+' readonly="readonly" class="form-control width-340"></td>'
                    +'<td><input id="'+status+'" name="status[]" value="'+data[2]+'" readonly="readonly" class="form-control width-40"></td>'
                    +'<td><input id="'+saldoaw+'" value="'+data[3]+'" name="saldoaw[]" readonly="readonly" class="form-control width-160 number-container"></td>'
                    +'<td><input id="'+jumlah_id+'" value="'+data[4]+'" name="jumlah[]" readonly="readonly" class="form-control width-160 number-container"></td>'
                    +'<td><input id="'+saldoak+'" value="'+data[5]+'" name="saldoak[]" readonly="readonly" class="form-control width-160 number-container"></td>'
                +'</tr>');
    
}

function reset_data(){
    $('#tbl-input-trans').html("");
    var data = ['00000000','-','-','0','0','0','1'];
    append_table(0,data);
    load_masking();

    $('#jml').html('Jumlah Baris :'+1);
}

function load_data(){
    var k_pt = $('#input-site-id').val();
    var k_perk = $('#input-kodeperk-id').val();
    var level1 = $('#input-level1-id').val();
    var level2 = $('#input-level2-id').val();
    var tahun = $('#tahun').val();
    var bulan  = $('#bulan').val();

    var url = '<?php echo site_url("accounting/get_saldo_perkiraan_detail"); ?>';
    var param = $.param({ 'k_pt' :  k_pt, 'k_perk': k_perk, 'level1': level1, 'level2': level2, 'bulan': bulan, 'tahun': tahun });
    if (k_pt.length == 0 ) {
        return false;
    };

    $.ajax({ // ajax call starts
        type : 'POST',
        url: url, // JQuery loads serverside.php
        dataType: 'json', // Choosing a JSON datatype
        data: param,
        success: function(data) // Variable data contains the data we get from serverside
        {   
            var n = data.data.length;
            if (n != 0) {
                $('#tbl-input-trans').html("");
                $.each(data.data, function(i,row){
                    var _data = [$.trim(row.kode_perkiraan),
                                $.trim(row.nama_perkiraan),
                                $.trim(row.status),
                                $.trim(row.saldo_awal),
                                $.trim(row.jumlah),
                                $.trim(row.saldo_akhir),
                                $.trim(row.level)];

                    append_table(i,_data);
                    row_saved('#btn-sync'+i,row.flag);
                }); 
                $('#jml').html('Jumlah Baris :'+n);
            }else{
                jAlert('DATA KOSONG!','Warning');
                reset_data();
            }
            load_masking();
        }
    });
}


</script>
<h1 class="page-header">Saldo Kode Perkiraan</h1>
<h5><a href="<?php echo site_url('accounting');?>">Akuntansi</a> /Saldo Kode Perkiraan</h5>
<div class="panel panel-default">
    <div class="panel-heading header-container">
        <div class="row">
            <div class="col-sm-12 col-md-12 col-lg-12 col-xs-12">
                <div class="form-inline">
                    <center>
                        <label style="font-size:24px;" class="header-label">Saldo Kode Perkiraan</label>
                    </center>
                </div>
            </div>
        </div>
    </div>
    <div class="panel-body">
        <div class="backdrop"></div><div class="modals"><img src="<?php echo base_url();?>/img/loading.gif" alt="" title="" /></div>
            <div class="row-fluid">
                <!--##-->
                <div id="top-modul">
                    <input id="modul" value="trans" style="display:none;"/>
                    <input id="h_flag" value="1" style="display:none;"/>
                    <input id="method" name="method" value="insert:all" style="display:none;"/>
                </div>
                <!--##-->
                <!--TOP COL-->
                <div id="head-modul">
                    <div class="col-sm-12 col-md-12 col-lg-12 col-xs-12">
                        <div class="row">
                            <div class="col-sm-2 col-md-3 col-lg-2 col-xs-2">
                                <div class="form-group">
                                    <label>Lokasi</label>
                                    <div class="input-group custom-search-form">
                                        <input class="form-control" id="input-site-id" name="input-site-id" value="" style="cursor:pointer !important; background-color:white !important;" readonly="readonly">
                                        <span class="input-group-btn">
                                            <button id="btn-site" class="btn btn-default" type="button">
                                                <i class="fa fa-chevron-down"></i>
                                            </button>
                                        </span>
                                    </div>
                                </div>
                            </div>
                            <div class="col-sm-10 col-md-9 col-lg-10 col-xs-10">
                                <label>&nbsp;</label>
                                <div class="form-group">
                                    <input class="form-control n_need" readonly="readonly" id="input-site-name" value="">
                                </div>
                            </div>
                        </div>
                    </div>
                    <!--END-->
                    <!--LEFT COL-->
                    <div class="col-sm-6 col-md-6 col-lg-6 col-xs-6">
                        <div class="row">
                            <div class="col-sm-4 col-md-6 col-lg-4 col-xs-4">
                                <div class="form-group">
                                    <label>Kode Perkiraan</label>
                                    <div class="input-group custom-search-form">
                                        <input class="form-control n_need" id="input-kodeperk-id" name="input-kodeperk-id" value="">
                                        <span class="input-group-btn">
                                            <button id="btn-perk" class="btn btn-default" type="button">
                                                <i class="fa fa-chevron-down"></i>
                                            </button>
                                        </span>
                                    </div>
                                </div>
                            </div>
                            <div class="col-sm-8 col-md-6 col-lg-8 col-xs-8">
                                <label>&nbsp;</label>
                                <div class="form-group">
                                    <input class="form-control" readonly="readonly" id="input-kodeperk-name" value="">
                                </div>
                            </div>
                        </div>
                        <div class="separator">&nbsp;</div>
                        <div class="row">
                            <div class="col-sm-4 col-md-4 col-lg-4 col-xs-4">
                                <label>Tahun</label>
                                <div class="form-group">
                                    <input class="form-control" id="tahun" name="tahun" value="<?php echo date("Y"); ?>">
                                </div>
                            </div>
                            <div class="col-sm-4 col-md-4 col-lg-4 col-xs-4">
                                <label>Bulan</label>
                                <div class="form-group">
                                    <input class="form-control" id="bulan" name="bulan" value="<?php echo date("n"); ?>">
                                </div>
                            </div>
                        </div>
                    </div>
                    <!--RIGHT COL-->
                    <div class="col-sm-6 col-md-6 col-lg-6 col-xs-6">
                        <div class="separator">&nbsp;</div>
                        <div class="row">
                            <div class="col-sm-4 col-md-4 col-lg-4 col-xs-4">
                                <div class="form-group">
                                    <label>Level</label>
                                    <div class="input-group custom-search-form">
                                        <input class="form-control" id="input-level1-id" name="input-level1-id" value="1">
                                        <span class="input-group-btn">
                                            <button id="btn-level1" class="btn btn-default" type="button">
                                                <i class="fa fa-chevron-down"></i>
                                            </button>
                                        </span>
                                    </div>
                                </div>
                            </div>
                            <div class="col-sm-1 col-md-1 col-lg-1 col-xs-1">
                                <div class="form-group">
                                    <label>&nbsp;</label>
                                    <div class="input-group custom-search-form">s.d</div>
                                </div>
                            </div>
                            <div class="col-sm-4 col-md-4 col-lg-4 col-xs-4">
                                <div class="form-group">
                                    <label>&nbsp;</label>
                                    <div class="input-group custom-search-form">
                                        <input class="form-control" id="input-level2-id" name="input-level2-id" value="5">
                                        <span class="input-group-btn">
                                            <button id="btn-level2" class="btn btn-default" type="button">
                                                <i class="fa fa-chevron-down"></i>
                                            </button>
                                        </span>
                                    </div>
                                </div>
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
                                <th class="th">Account</th>
                                <th>Description</th>
                                <th class="th">STS</th>
                                <th class="th">Saldo Awal</th>
                                <th class="th">Jumlah</th>
                                <th class="th">Saldo Akhir</th>
                            </tr>
                        </thead>
                        <tbody id="tbl-input-trans">
                            <tr index="0">
                                <td>
                                    <div class="input-group custom-search-form">
                                        <input id="input-kode-id0" name="kode[]" value="0-0-00-00-00" class="primary form-control field-container width-160" readonly="readonly">
                                        <span class="input-group-btn">
                                            <button id="btn-kode0" class="btn btn-default" type="button" disabled="disabled">
                                                <i class="fa fa-chevron-down"></i>
                                            </button>
                                        </span>
                                    </div>
                                    <input id="input-last-id0" name="last-data[]" value="0-0-00-00-00"  class="secondary form-control" style="display:none;">
                                </td>
                                <td><input id="input-nama-id0" name="nama[]" value="-" readonly="readonly" class="form-control width-340"></td>
                                <td><input id="input-status-id0" name="status[]" value="-" readonly="readonly" class="form-control width-40"  maxlength="10"></td>
                                <td><input id="input-saldoaw-id0" value="0" name="saldoaw[]" readonly="readonly" class="form-control width-160 number-container"></td>
                                <td><input id="input-jumlah-id0" value="0" name="jumlah[]" readonly="readonly" class="form-control width-160 number-container"></td>
                                <td><input id="input-saldoak-id0" value="0" name="saldoak[]" readonly="readonly" class="form-control width-160 number-container"></td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
            <div class="row">&nbsp;</div>
            <div class="row">&nbsp;</div>
            <div class="row">
                <div class="col-sm-12 col-md-12 col-lg-12 col-xs-12">
                    <p id="jml">Jumlah Baris : 1</p>
                </div>
            </div>
            <div class="row">
                <button id="cetak-action" type="button" tipe="1" class="btn btn-primary btn-sm cetak" url="<?php echo site_url("accounting/cetak_saldo_kode_perkiraan"); ?>/" data-toggle="tooltip" data-placement="top" title="Preview Report">
                    <p class="fa fa-file-text" style="margin:0 0 0px;"></p>
                </button> 
            </div>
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