<!-- untuk commit -->
<!-- Page-Level Demo Scripts - Notifications - Use for reference -->
<script type="text/javascript">
var u_site = '<?php echo site_url("payroll/getSiteList"); ?>';
var u_akt = '<?php echo site_url("accounting/get_kode_aktivitas"); ?>';
var u_perk = '<?php echo site_url("accounting/get_kode_perkiraan"); ?>';
</script>

<script src="<?php echo base_url();?>js/main/main.js"></script>
<script src="<?php echo base_url();?>js/main/global_modal.js"></script>
<script>
// tooltip demo
$(document).ready(function() {
    load_masking();

    $(document).on('change', 'input[id^="chk-akt"]' ,function() {
        if(this.checked) {
            $(this).closest('tr').find('input[id^="chck_stat"]').val('t');
        }else{
            $(this).closest('tr').find('input[id^="chck_stat"]').val('f');
        }
    });

    $(document).on('click',"input[id^='optionAccount']" ,function() {
        load_data();
    });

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
                var param = $.param({ 'k_pt' :  k_pt, 'grup': grup, 'k_perk': k_perk });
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

    $("#btn-tambah").click(function() {
        showAllrow("global-sel-id");
        var url = u_site;
        $.ajax({ // ajax call starts
            type : 'POST',
            url: url, // JQuery loads serverside.php
            dataType: 'json', // Choosing a JSON datatype
            data: null,
            success: function(data) // Variable data contains the data we get from serverside
            {   
                var dor =  new Array;
                var n = data.dataSiteList.length;
                if (n != 0) {
                    $('#global-modal-label').text('PT / SITE.');
                    $('#global-sel-id').html('');
                    $('#global-sel-id').append('<tbody>');
                    var html = "";
                    $.each(data.dataSiteList, function(i,row){
                        dor["kode_pt"]   = $.trim(row.kode_pt);
                        dor["no_lokasi"] = $.trim(row.no_lokasi);
                        dor["area"]      = $.trim(row.area);
                        dor["nama_pt"]   = $.trim(row.nama_pt);
                        dor["option_level"]   = $.trim(row.option_level);

                        if (dor["option_level"] == 0 || dor["option_level"] == 1 || dor["option_level"] == 2){
                            html += '<tr style="background-color:#dff0d8; cursor:not-allowed;">';
                        }else{
                            html += '<tr>';
                        }

                        if (dor["option_level"] == 0) {
                            html += "<td>"+dor["kode_pt"]+" <td>"+dor["nama_pt"]+"</td><td style='display:none;'>"+dor["no_lokasi"]+"</td>";
                        };
                        
                        if(dor["option_level"] == 1){
                            html += "<td>"+dor["kode_pt"]+" <td style='padding-left:45px;'>"+dor["nama_pt"]+"</td><td style='display:none;'>"+dor["no_lokasi"]+"</td>";
                        }

                        if(dor["option_level"] == 2){
                            html += "<td>"+dor["kode_pt"]+"<td style='padding-left:65px;'>"+dor["nama_pt"]+"</td><td style='display:none;'>"+dor["no_lokasi"]+"</td>";
                        }

                        if(dor["option_level"] == 3){
                            html += "<td>"+dor["kode_pt"]+"<td style='padding-left:85px;'>"+dor["nama_pt"]+"</td><td style='display:none;'>"+dor["no_lokasi"]+"</td><td style='display:none;'>"+dor["option_level"]+"</td>";
                        }
                        html += "</tr>";  
                    });
                    $('#global-sel-id').attr('modal','site2_list');
                    $('#global-sel-id').append(html);
                    $('#global-sel-id').append('</tbody>');
                    $('#global-modal').modal('show');
                }else{
                    jAlert('Data Kosong!','Warning');
                }
            }
        });
    });

    $("#btn-proses").click(function() {
        var pt_tujuan = $('#input-site-id').val();
        var pt_utama = $('#input-tambah-id').val();

        jConfirm('Apakah anda yakin akan menambahkan semua data ini?', 'Confirmation Dialog', function(r) {
            if(r){
                if (pt_tujuan ==  pt_utama) {
                    jAlert('Lokasi dan (Lokasi Tambah) tidak boleh sama!','Warning');
                }else{
                    var param = $.param({ 'pt_utama' :  pt_utama, 'pt_tujuan' :  pt_tujuan });
                    var url = '<?php echo site_url("accounting/proses_copy_detail_perk"); ?>';
                    //ajax_getURL('acc:setup_kd_perk>append_kdakt_detail',url,penampung);
                    $.ajax({ // ajax call starts
                        type : 'POST',
                        url: url, // JQuery loads serverside.php
                        dataType: 'json', // Choosing a JSON datatype
                        data: param,
                        success: function(data) // Variable data contains the data we get from serverside
                        {   
                            if(data.output == 'true'){
                                jAlert("DATA BERHASIL DITAMBAHKAN!","warning");
                                load_data();
                            }else{
                                jAlert("Error!","warning");
                            }
                        }
                    });  
                }
            }
        });  
    });

    $("#btn-prosesall" ).click(function() {
        var pt_utama = $('#input-site-id').val();
        var pt_tujuan = $('#input-tambah-id').val();

        jConfirm('Apakah anda yakin akan menambahkan semua data ini?', 'Confirmation Dialog', function(r) {
            if(r){
                if (pt_tujuan ==  pt_utama) {
                    jAlert('Lokasi dan (Lokasi Tambah) tidak boleh sama!','Warning');
                }else{
                    var param = $.param({ 'pt_utama' :  pt_utama, 'pt_tujuan' :  '' });
                    var url = '<?php echo site_url("accounting/proses_copy_detail_perk"); ?>';
                    //ajax_getURL('acc:setup_kd_perk>append_kdakt_detail',url,penampung);
                    $.ajax({ // ajax call starts
                        type : 'POST',
                        url: url, // JQuery loads serverside.php
                        dataType: 'json', // Choosing a JSON datatype
                        data: param,
                        success: function(data) // Variable data contains the data we get from serverside
                        {   
                            if(data.output == 'true'){
                                jAlert("DATA BERHASIL DITAMBAHKAN!","warning");
                                load_data();
                            }else{
                                jAlert("Error!","warning");
                            }
                        }
                    });  
                }
            }
        });  
    });

    $(document).on('change', 'input[id^="input-kode-id"]',function() {
        var k_pt = $("#input-site-id").val();
        var value = $(this).val().replace(/-/g,'');
        var grup = $('input[id^="optionAccount"]:checked').val();
        var url = u_perk;
        var field = $(this).attr('id');
        var index = $(this).closest('tr').attr('index');

        if (k_pt.length == 0)  {
            jAlert('KODE PT KOSONG!','Warning');
            return false;
        };



        var url = '<?php echo site_url("accounting/get_kode_perkiraan"); ?>';
        var param = $.param({ 'k_pt' :  k_pt, 'grup': grup, 'k_perk': value });

        $.ajax({ // ajax call starts
            type : 'POST',
            url: url, // JQuery loads serverside.php
            dataType: 'json', // Choosing a JSON datatype
            data: param,
            success: function(data) // Variable data contains the data we get from serverside
            {   
                var n = data.data.length;
                if (n != 0) {
                    jAlert('KODE PERKIRAAN SUDAH ADA!!','WARNING');
                    $('#'+field).val('-');
                    return false;
                }else{
                    $.ajax({ // ajax call starts
                        type : 'POST',
                        url: '<?php echo site_url("accounting/get_status_perkiraan"); ?>', // JQuery loads serverside.php
                        dataType: 'json', // Choosing a JSON datatype
                        data: param,
                        success: function(data) // Variable data contains the data we get from serverside
                        {   
                            var n = data.data.length;
                            if (n != 0) {
                                $.each(data.data, function(i,row){
                                    $('#input-status-id'+index).val($.trim(row.status));
                                });
                            }else{
                                $('#input-status-id'+index).removeAttr('readonly');
                            }
                        }
                    });

                    if(value.substring(6,8) != '00'){
                        $('#'+field).closest('tr').find('input[id^="input-level-id"]').val('5');
                        var kode = $('#'+field).val().substring(0,9);
                        $('#'+field).closest('tr').find('input[id^="input-akumulasi-id"]').val(kode+'-00');
                        $('#input-status-id'+index).attr('readonly','readonly');
                    }else if(value.substring(4,8) != '0000'){
                        $('#'+field).closest('tr').find('input[id^="input-level-id"]').val('4');
                        var kode = $('#'+field).val().substring(0,6);
                        $('#'+field).closest('tr').find('input[id^="input-akumulasi-id"]').val(kode+'-00-00');
                        $('#input-status-id'+index).attr('readonly','readonly');
                    }else if(value.substring(2,8) != '000000'){
                        $('#'+field).closest('tr').find('input[id^="input-level-id"]').val('3');
                        var kode = $('#'+field).val().substring(0,3);
                        $('#'+field).closest('tr').find('input[id^="input-akumulasi-id"]').val(kode+'-00-00-00');
                        $('#input-status-id'+index).attr('readonly','readonly');
                    }else if(value.substring(1,8) != '0000000'){
                        $('#'+field).closest('tr').find('input[id^="input-level-id"]').val('2');
                        var kode = $('#'+field).val().substring(0,1);
                        $('#'+field).closest('tr').find('input[id^="input-akumulasi-id"]').val(kode+'-0-00-00-00');
                        $('#input-status-id'+index).attr('readonly','readonly');
                    }else if(value.substring(0,8) != '00000000'){
                        $('#'+field).closest('tr').find('input[id^="input-level-id"]').val('1');
                        $('#'+field).closest('tr').find('input[id^="input-akumulasi-id"]').val('--------');
                    }
                }
            }
        });
    });

    $(document).on('change', 'input[id^="input-level-id"]',function() {
        var kode = $(this).closest('tr').find('input[id^="input-kode-id"]').val();
        if (kode.length == 0 ||  kode == " - -  -  -  ") {
            jAlert("Kode belum terisi dengan benar!","Warning");
        }else{
            if ($(this).val() == 1) {
                $(this).closest('tr').find('input[id^="input-akumulasi-id"]').val('--------');
            }else if ($(this).val() == 2) {
                var value = kode.substring(0,1);
                $(this).closest('tr').find('input[id^="input-akumulasi-id"]').val(value+'-0-00-00-00');
            }else if ($(this).val() == 3) {
                var value = kode.substring(0,3);
                $(this).closest('tr').find('input[id^="input-akumulasi-id"]').val(value+'-00-00-00');
            }else if ($(this).val() == 4) {
                var value = kode.substring(0,6);
                $(this).closest('tr').find('input[id^="input-akumulasi-id"]').val(value+'-00-00');
            }else if ($(this).val() == 5) {
                var value = kode.substring(0,9);
                $(this).closest('tr').find('input[id^="input-akumulasi-id"]').val(value+'-00');
            }else{
                $(this).val('1');
                jAlert('Isi level 1,2,3,4,5','Warning');
            }

        }
    });

    $(document).on('change', 'input[id^="input-status-id"]',function() {
        var status = $(this).val();
        if (status.toUpperCase() != 'D' && status.toUpperCase() != 'K' && status != '-') {
            jAlert('Status, jika debit = D , jika kredit = K');
            $(this).val('-');
        }else{
            $(this).val($(this).val().toUpperCase());
        }
    });

    $(document).on('click', '#global-sel-id tr' ,function() {
        var row = $(this).find('td').map(function() {
           return $(this).text();
        }).get();
        var modal = $('#global-sel-id').attr('modal');
        if (modal == 'site_list') {
            if (typeof row[0] !== "undefined") {
                $('#input-site-id').val($.trim(row[0]));
                get_site_name('<?php echo site_url("accounting/get_accounting_pt_name"); ?>',$.trim(row[0]),$.trim(row[1]));
                $('#global-modal').modal('hide');
                load_data();
            }
        }else if (modal == 'perkiraan_list') {
            if (typeof row[0] !== "undefined") {
                $('#input-kodeperk-id').val($.trim(row[0]));
                $('#input-kodeperk-name').val($.trim(row[1]));
                $('#global-modal').modal('hide');
                load_data(); 
            }
        }else if (modal == 'tambah_list') {
            if (typeof row[0] !== "undefined") {
                $('#input-tambah-id').val($.trim(row[0]));
                $('#global-modal').modal('hide');
            }
        }else if (modal == 'level_list') {
            if (typeof row[0] !== "undefined") {
                $('#input-level-id').val($.trim(row[0]));
                $('#global-modal').modal('hide');
                load_data();
            }
        }else if (modal == 'site2_list') {
            if (typeof row[0] !== "undefined") {
                $('#input-tambah-id').val($.trim(row[0]));
                $('#global-modal').modal('hide');
            }
        }
    });
//end//
});

function load_masking(tipe){
    $("input[id^='input-kode-id']").mask("9-9-99-99-99",{placeholder:"#-#-##-##-##"});
    if (tipe != '') {
        $("input[id^='input-akumulasi-id']").mask("9-9-99-99-99",{placeholder:"#-#-##-##-##"});
    };
}


function append_table(x,data){
    var chk_id = 'chk-box'+x;
    var sync_id = "btn-sync"+x;
    var icon1 = "sync"+x;
    var icon2 = "de-sync"+x;

    var kode_id = 'input-kode-id'+x;
    var last_id = 'input-last-id'+x;
    var nama_id = 'input-nama-id'+x;
    var level_id = 'input-level-id'+x;
    var akumulasi_id = 'input-akumulasi-id'+x;
    var status_id = 'input-status-id'+x;
    var chk_akt = 'chk-akt'+x;
    var chck_stat = 'chck_stat'+x;
    var checked = '';
    var flag_id = 'flag'+x;
    var style = "";

    if (data[5] == "") {
        data[5] = 't';
    };

    if (data[5] == 'f') {
        checked = '';
    }else{
        checked = 'checked="true"';
    }
    
    if (data[2] == '0') {
        style = "";
    }else if (data[2] == '1') {
        style = "  ";
    }else if (data[2] == '2') {
        style = "    ";
    }else if (data[2] == '3') {
        style = "      ";
    }else if (data[2] == '4') {
        style = "        ";
    }else{
        style = "          ";
    }

    $('#tbl-input-setup').append('<tr index="'+x+'">'
                    +'<td>'
                        +'<input id="'+chk_id+'" type="checkbox"/>'
                        +'<div id="'+flag_id+'" value="'+data[6]+'" class="flag"></div>'
                    +'</td>'
                    +'<td>'
                        +'<button id="'+sync_id+'" type="button" class="btn btn-sync btn-sm">'
                            +'<p id="'+icon1+'" class="fa  fa-rotate-right" style="margin:0 0 0px;"></p>'
                            +'<p id="'+icon2+'" class="fa  fa-refresh" style="margin:0 0 0px;display:none;" ></p>'
                        +'</button>'
                    +'</td>'
                    +'<td>'
                        +'<input id="'+kode_id+'" name="kode[]"  value="'+data[0]+'" class="primary form-control width-160 centering">'
                        +'<input id="'+last_id+'" name="last-data[]" value="'+data[0]+'"  class="secondary form-control" style="display:none;">'
                    +'</td>'
                    +'<td><input id="'+nama_id+'" name="nama[]" value="'+style+data[1]+'"  class="form-control width-340"></td>'
                    +'<td><input id="'+level_id+'" readonly="readonly" name="level[]" value="'+data[2]+'" class="form-control width-40"  maxlength="10"></td>'
                    +'<td><input id="'+akumulasi_id+'" readonly="readonly" value="'+data[3]+'" name="akumulasi[]" class="form-control width-160 centering"></td>'
                    +'<td><input id="'+status_id+'" name="status[]" value="'+data[4].toUpperCase()+'" class="form-control  width-40" readonly="readonly"></td>'
                    +'<td>'
                        +'<center>'
                            +'<input type="checkbox" id="'+chk_akt+'" '+checked+' value="t"/>'
                            +'<input id="'+chck_stat+'" name="sts_akt[]" value="'+data[5]+'" style="display:none;"/>'
                        +'</center>'
                    +'</td>'
                +'</tr>');
}

function add_row(){
    var len = $('#tbl-input-setup tr:last').closest('tr').attr('index');
    var i = parseInt(len) + 1;
    var jum = parseInt(i)+1;

    var data = ['00000000','-','-',' - -  -  -  ','-','FALSE','1'];
    append_table(i,data);
    load_masking();

    $('#jml').html('Jumlah Baris :'+jum);
}

function reset_data(){
    $('#tbl-input-setup').html("");
    var data = ['00000000','-','-',' - -  -  -  ','-','FALSE','1'];
    append_table(0,data);
    load_masking();

    $('#jml').html('Jumlah Baris :'+1);
}

function load_data(){
    var k_pt = $('#input-site-id').val();
    var k_perk = $('#input-kodeperk-id').val().replace(/-/g,'');
    var level = $('#input-level-id').val();
    var grup = $('input[id^="optionAccount"]:checked').val();

    var url = '<?php echo site_url("accounting/get_kdperk_detail"); ?>';
    var param = $.param({ 'k_pt' :  k_pt, 'k_perk': k_perk, 'level': level, 'grup': grup});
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
                $('#tbl-input-setup').html("");
                $.each(data.data, function(i,row){
                    var _data = [$.trim(row.kode_perkiraan),
                                $.trim(row.nama_perkiraan),
                                $.trim(row.level),
                                $.trim(row.kode_akumulasi),
                                $.trim(row.status),
                                $.trim(row.status_aktivity),
                                $.trim(row.flag)];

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
<h1 class="page-header">Setup Kode Perkiraan</h1>
<h5><a href="<?php echo site_url('accounting');?>">Accounting</a> /Setup Kode Perkiraan</h5>
<div class="panel panel-default">
    <div class="panel-heading header-container">
        <div class="row">
            <div class="col-sm-12 col-md-12 col-lg-12 col-xs-12">
                <div class="form-inline">
                    <center>
                        <label style="font-size:24px;" class="header-label">Setup Kode Perkiraan</label>
                    </center>
                </div>
            </div>
        </div>
    </div>
    <div class="panel-body">
        <div class="backdrop"></div><div class="modals"><img src="<?php echo base_url();?>/img/loading.gif" alt="" title="" /></div>
        <form role="form" method="POST" action="<?php echo site_url('accounting/proses_detail_kode_perkiraan'); ?>"  method="POST" class="form-submit" name="" sync="sync">
            <div class="row-fluid">
                <!--##-->
                <div id="top-modul">
                    <input id="modul" value="setup" style="display:none;"/>
                    <input id="h_flag" value="1" style="display:none;"/>
                    <input id="method" name="method" value="insert:all" style="display:none;"/>
                </div>
                <div id="head-modul">
                    <!--TOP LEFT-->
                    <div class="col-sm-12 col-md-12 col-lg-12 col-xs-12">
                        <div class="pembungkus" style="margin-top:12px;">
                            <div class="row">
                                <div class="col-sm-8 col-md-8 col-lg-8 col-xs-8">
                                    <div class="form-inline pembungkus-lokasi">
                                        <label style="margin-left:20px;color:red;">Account : </label>
                                        <div class="form-group">
                                            <label class="radio-inline">
                                                <input type="radio" name="optionAccount" id="optionAccount1" value="1" checked>Neraca
                                            </label>
                                            <label class="radio-inline">
                                                <input type="radio" name="optionAccount" id="optionAccount2" value="2">Laba Rugi
                                            </label>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="separator">&nbsp;</div>
                        <div class="separator">&nbsp;</div>
                    </div>
                    <!--END-->
                    <!--MID COL-->
                    <div class="col-sm-12 col-md-12 col-lg-12 col-xs-12">
                        <div class="row">
                            <div class="col-sm-2 col-md-3 col-lg-2 col-xs-2">
                                <div class="form-group">
                                    <label>Lokasi</label>
                                    <div class="input-group custom-search-form">
                                        <input class="form-control" id="input-site-id" name="input-site-id" value="" style="cursor:pointer !important; background-color:white !important;" readonly="readonly">
                                        <span class="input-group-btn">
                                            <button id="btn-pt" class="btn btn-default btn-modal" type="button" url="<?php echo site_url('accounting/list_site'); ?>" label="PT/SITE" attr-option="1" attr-table="kode_pt#no_lokasi#area#nama_pt#option_level" attr-hidden="no_lokasi#option_level" attr-target="site_list">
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
                    <!--end-->
                    <!--LEFT COL-->
                    <div class="col-sm-6 col-md-9 col-lg-6 col-xs-6">
                        <div class="separator">&nbsp;</div>
                        <div class="row">
                            <div class="col-sm-4 col-md-4 col-lg-4 col-xs-4">
                                <div class="form-group">
                                    <label>Kode Perkiraan</label>
                                    <div class="input-group custom-search-form">
                                        <input class="form-control n_need" id="input-kodeperk-id" name="input-kodeperk-id" value="" style="cursor:pointer !important; background-color:white !important;">
                                        <span class="input-group-btn">
                                            <button id="btn-perk" class="btn btn-default" type="button">
                                                <i class="fa fa-chevron-down"></i>
                                            </button>
                                        </span>
                                    </div>
                                </div>
                            </div>
                            <div class="col-sm-8 col-md-8 col-lg-8 col-xs-8">
                                <label>&nbsp;</label>
                                <div class="form-group">
                                    <input class="form-control n_need" readonly="readonly" id="input-kodeperk-name" value="">
                                </div>
                            </div>
                        </div>
                    </div>
                    <!--RIGHT COL-->
                    <div class="col-sm-6 col-md-2 col-lg-6 col-xs-6">
                        <div class="separator">&nbsp;</div>
                        <div class="row">
                            <div class="col-sm-4 col-md-12 col-lg-4 col-xs-4">
                                <div class="form-group">
                                    <label>Level</label>
                                    <div class="input-group custom-search-form">
                                        <input class="form-control" id="input-level-id" name="input-level-id" value="5" style="cursor:pointer !important; background-color:white !important;">
                                        <span class="input-group-btn">
                                            <button id="btn-level" class="btn btn-default" type="button">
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
                                <th style="width:10px;">
                                    <input type="checkbox" id="check-all"/>
                                </th>
                                <th></th>
                                <th class="th">Kode Perkiraan</th>
                                <th>Nama Perkiraan</th>
                                <th class="th">Level</th>
                                <th class="th">Akumulasi</th>
                                <th class="th">Status</th>
                                <th class="th">Aktvitas</th>
                            </tr>
                        </thead>
                        <tbody id="tbl-input-setup">
                            <tr index="0">
                                <td>
                                    <input id="chk-box0" type="checkbox"/>
                                    <div id="flag0" value="1" class="flag"></div>
                                </td>
                                <td> 
                                    <button id="btn-sync0" type="button" class="btn btn-sync btn-sm">
                                        <p id="sync0" class="fa  fa-rotate-right" style="margin:0 0 0px;"></p>
                                        <p id="de-sync0" class="fa  fa-refresh" style="margin:0 0 0px;display:none;" ></p>
                                    </button>
                                </td>
                                <td>
                                    <input id="input-kode-id0" name="kode[]"  value="0-0-00-00-00" class="primary form-control width-160 centering">
                                    <input id="input-last-id0" name="last-data[]" value="0-0-00-00-00"  class="secondary form-control" style="display:none;">
                                </td>
                                <td><input id="input-nama-id0" name="nama[]" value="-" class="form-control width-340"></td>
                                <td><input id="input-level-id0" readonly="readonly" name="level[]" value="-" class="form-control width-40"  maxlength="10"></td>
                                <td><input id="input-akumulasi-id0" readonly="readonly" value=" - -  -  -  " name="akumulasi[]" class="form-control width-160 centering"></td>
                                <td><input id="input-status-id0" name="status[]" value="-" class="form-control width-40" readonly="readonly"></td>
                                <td><center>
                                        <input type="checkbox" id="chk-akt0" checked value="t"/>
                                        <input id="chck_stat0" name="sts_akt[]" value="t" style="display:none;"/>
                                    </center>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
            <div class="row">&nbsp;</div>
            <div class="row">&nbsp;</div>
            <div class="row">
                <div class="col-sm-7 col-md-5 col-lg-7 col-xs-7" style="margin-right:35px;">
                    <div class="form-group">
                        <label>&nbsp;</label>
                        <p id="jml">Jumlah Baris : 1</p>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-sm-2 col-md-3 col-lg-2 col-xs-2">
                    <div class="form-group">
                        <label>Lokasi Tambah :</label>
                        <div class="input-group custom-search-form">
                            <input class="form-control" id="input-tambah-id" name="input-tambah-id" value="" style="cursor:pointer !important; background-color:white !important;" readonly="readonly">
                            <span class="input-group-btn">
                                <button id="btn-tambah" class="btn btn-default" type="button">
                                    <i class="fa fa-chevron-down"></i>
                                </button>
                            </span>
                        </div>
                    </div>
                </div>
                <div class="col-sm-2 col-md-2 col-lg-4 col-xs-2">
                    <div class="form-group">
                        <label>&nbsp;</label>
                        <div class="input-group custom-search-form">
                            <button id="btn-proses" type="button" class="btn btn-success btn-sm">Tambah Kode Perkiraan</button>
                        </div>
                    </div>
                </div>
            </div>
            <div class="row">&nbsp;</div>
            <div class="row">
                <div class="col-sm-4 col-md-4 col-lg-4 col-xs-4">
                    <div class="form-group">
                        <button id="btn-prosesall" type="button" class="btn btn-danger btn-sm" style="width:330px;">Rubah Keseluruh Lokasi / SITE</button>
                    </div>
                </div>
            </div>
            <div class="row">&nbsp;</div>
            <div class="row button-container">
                <div class="col-sm-9 col-md-8 col-lg-9 col-xs-9">
                    <button id="btn-add-row" type="button" class="btn btn-primary btn-sm" style="margin-right:20px;">
                        <p class="fa fa-plus" style="margin:0 0 0px;"></p>
                    </button>
                    <button id='cetak-action1' tipe="1" url="<?php echo site_url("accounting/cetak_kode_perkiraan"); ?>/" type="button" class="btn btn-primary btn-sm" data-toggle="tooltip" data-placement="top" title="Cetak Ke Layar Kode Perkiraan">
                        <p class="fa fa-file-text" style="margin:0 0 0px;"></p>
                    </button>
                    <button id="btn-simpan" type="button" class="btn btn-primary btn-sm">
                        <p class="fa fa-save" style="margin:0 0 0px;"></p>
                    </button>
                </div>
                <div class="col-sm-3 col-md-4 col-lg-3 col-xs-3">
                    <button id="btn-hapus-detail" type="button" class="btn btn-danger btn-sm">Hapus Detail </button>
                    <button id="btn-batal-satuan" type="button" class="btn btn-warning btn-sm">Batal Simpan</button>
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