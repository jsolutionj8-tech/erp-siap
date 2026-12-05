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

    $(document).on('change', '#input-kodeakt-id' ,function() {
        var k_pt = $("#input-site-id").val();
        var k_akt = $('#input-kodeakt-id').val().replace(/-/g,'');
        if (k_pt.length > 0 ) {
            if ($(this).val() == '') {
                $('#input-kodeakt-name').val('');
            }else{
                var url = '<?php echo site_url("accounting/get_kode_aktivitas"); ?>';
                var param = $.param({ 'k_pt' :  k_pt, 'k_akt': k_akt });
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
                                var nama = $.trim(row.nama_activity);
                                $('#input-kodeakt-name').val(nama);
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
                    var url = '<?php echo site_url("accounting/proses_copy_detail_akt"); ?>';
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
                    var url = '<?php echo site_url("accounting/proses_copy_detail_akt"); ?>';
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


    $("#btn-headstatus").click(function() {
        $('#global-modal-label').text('Status');
        $('#global-sel-id').html('');
        $('#global-sel-id').append('<tbody>');
        var status = ['D','G'];
        for (var i = 1; i <= 2; i++) {
            $('#global-sel-id').append('<tr><td>'+status[i-1]+'</td></tr>');
        };
        $('#global-sel-id').append('</tbody>');
        $('#global-modal').modal('show');
        $('#global-sel-id').attr('modal','status_list');
    });

    $(document).on('change', '#h_level',function() {
        load_data();
    });

    $(document).on('change', '#h_status',function() {
        load_data();
    });

    $(document).on('change', 'input[id^="input-kode-id"]',function() {
        var value = $(this).val().replace(/-/g,'');
        var k_pt = $("#input-site-id").val();
        var url = u_akt;
        var field = $(this).attr('id');

        if (k_pt.length == 0)  {
            jAlert('KODE PT KOSONG!','Warning');
            return false;
        };

        var url = '<?php echo site_url("accounting/get_kode_aktivitas"); ?>';
        var param = $.param({ 'k_pt' :  k_pt, 'k_akt': value });
        $.ajax({ // ajax call starts
            type : 'POST',
            url: url, // JQuery loads serverside.php
            dataType: 'json', // Choosing a JSON datatype
            data: param,
            success: function(data) // Variable data contains the data we get from serverside
            {   
                var n = data.data.length;
                if (n != 0) {
                    jAlert('KODE AKTIVITAS SUDAH ADA!!','WARNING');
                    $('#'+field).val('-');
                    return false;
                }else{
            
                    if(value.substring(7,9) != '00'){
                        $('#'+field).closest('tr').find('input[id^="input-level-id"]').val('5');
                        var kode = $('#'+field).val().substring(0,10);
                        $('#'+field).closest('tr').find('input[id^="input-akumulasi-id"]').val(kode+'-00');
                    }else if(value.substring(5,9) != '0000'){
                        $('#'+field).closest('tr').find('input[id^="input-level-id"]').val('4');
                        var kode = $('#'+field).val().substring(0,7);
                        $('#'+field).closest('tr').find('input[id^="input-akumulasi-id"]').val(kode+'-00-00');
                    }else if(value.substring(3,9) != '000000'){
                        $('#'+field).closest('tr').find('input[id^="input-level-id"]').val('3');
                        var kode = $('#'+field).val().substring(0,4);
                        $('#'+field).closest('tr').find('input[id^="input-akumulasi-id"]').val(kode+'-00-00-00');
                    }else if(value.substring(1,9) != '00000000'){
                        $('#'+field).closest('tr').find('input[id^="input-level-id"]').val('2');
                        var kode = $('#'+field).val().substring(0,1);
                        $('#'+field).closest('tr').find('input[id^="input-akumulasi-id"]').val(kode+'-00-00-00-00');
                    }else if(value.substring(0,9) != '000000000'){
                        $('#'+field).closest('tr').find('input[id^="input-level-id"]').val('1');
                        $('#'+field).closest('tr').find('input[id^="input-akumulasi-id"]').val('---------');
                    }
                }
            }
        });
    });

    $(document).on('change','input[id^="input-level-id"]',function() {
        var kode = $(this).closest('tr').find('input[id^="input-kode-id"]').val();
        if (kode.length == 0 ||  kode == " - -  -  -  ") {
            jAlert("Kode belum terisi dengan benar!","Warning");
        }else{
            if ($(this).val() == 1) {
                $(this).closest('tr').find('input[id^="input-akumulasi-id"]').val('---------');
            }else if ($(this).val() == 2) {
                var value = kode.substring(0,2);
                $(this).closest('tr').find('input[id^="input-akumulasi-id"]').val(value+'-00-00-00-00');
            }else if ($(this).val() == 3) {
                var value = kode.substring(0,4);
                $(this).closest('tr').find('input[id^="input-akumulasi-id"]').val(value+'-00-00-00');
            }else if ($(this).val() == 4) {
                var value = kode.substring(0,7);
                $(this).closest('tr').find('input[id^="input-akumulasi-id"]').val(value+'-00-00');
            }else if ($(this).val() == 5) {
                var value = kode.substring(0,10);
                $(this).closest('tr').find('input[id^="input-akumulasi-id"]').val(value+'-00');
            }else{
                jAlert('Isi level 1,2,3,4,5','Warning');
            }
        }
    });

    $(document).on('change', 'input[id^="input-status-id"]',function() {
        var status = $(this).val();
        if (status.toUpperCase() != 'D' && status.toUpperCase() != 'G' && status != '-') {
            jAlert('Status, jika Detail "D" atau jika Group "G"');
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
            if (typeof row[3] !== "undefined") {
                $('#input-site-id').val($.trim(row[0]));
                get_site_name('<?php echo site_url("accounting/get_accounting_pt_name"); ?>',$.trim(row[0]),$.trim(row[1]));
                $('#global-modal').modal('hide');
                load_data();
            }
        }else if (modal == 'site2_list') {
            if (typeof row[0] !== "undefined") {
                $('#input-tambah-id').val($.trim(row[0]));
                $('#global-modal').modal('hide');
            }
        }else if (modal == 'aktivitas_list') {
            if (typeof row[0] !== "undefined") {
                $('#input-kodeakt-id').val($.trim(row[0]));
                $('#input-kodeakt-name').val($.trim(row[1]));
                $('#global-modal').modal('hide');
                load_data();
            }
        }else if (modal.indexOf('perkiraan_list') >= 0) {

            if (typeof row[0] !== "undefined") {
                if (row[2] != '5') {
                    jAlert("Tidak boleh menjurnal dengan Kode Perkiraan Group !!!","Warning");
                }else{
        
                    var index = modal.replace('perkiraan_list','');
                    $('#input-perkiraan-id'+index).val($.trim(row[0]));
                    $('#global-modal').modal('hide'); 
                    $('#input-perkiraan-id'+index).mask("9-9-99-99-99",{placeholder:" - -  -  -  "});
                }
            }
        }else if (modal == 'tambah_list') {
            if (typeof row[0] !== "undefined") {
                $('#input-tambah-id').val($.trim(row[0]));
                $('#global-modal').modal('hide');
            }
        }else if (modal == 'level_list') {
            if (typeof row[0] !== "undefined") {
                $('#h_level').val($.trim(row[0]));
                $('#global-modal').modal('hide');
                load_data();
            }
        }else if (modal == 'status_list') {
            if (typeof row[0] !== "undefined") {
                $('#h_status').val($.trim(row[0]));
                $('#global-modal').modal('hide');
                load_data();
            }
        }else if (modal == 'bagian_list') {
            if (typeof row[0] !== "undefined") {
                $('#input-bagian-id').val($.trim(row[0]));
                $('#input-bagian-name').val($.trim(row[1]));
                $('#global-modal').modal('hide');
                load_data();
            }
        }
    });
//end//
});

function load_masking(){
    $("input[id^='input-kode-id']").mask("*-99-99-99-99",{placeholder:"#-##-##-##-##"});
    $("input[id^='input-akumulasi-id']").mask("*-99-99-99-99",{placeholder:"#-##-##-##-##"});
    $("input[id^='input-perkiraan-id']").mask("9-9-99-99-99",{placeholder:"#-#-##-##-##"});
    // $("input[id^='input-kode-id']").simpleMask({
    //     'mask': ['#-#-##-##-##','#-#-##-##-##']
    // });

    // $("input[id^='input-last-id']").simpleMask({
    //     'mask': ['#-#-##-##-##','#-#-##-##-##']
    // });

    // $("input[id^='input-akumulasi-id']").simpleMask({
    //     'mask': ['#-#-##-##-##','#-#-##-##-##']
    // });

    // $("input[id^='input-perkiraan-id']").simpleMask({
    //     'mask': ['#-#-##-##-##','#-#-##-##-##']
    // });
}

function add_row(){
    var len = $('#tbl-input-setup tr:last').closest('tr').attr('index');
    var i = parseInt(len) + 1;
    var jum = parseInt(i)+1;

    var data = ['00000000','-','-',' - -  -  -  ',' - -  -  -  ','-','-','1','0'];
    append_table(i,data);
    load_masking();
    $('.dataTables_scrollBody').scrollTop(99999999);
    $('#jml').html('Jumlah Baris :'+jum);
}

function reset_data(){
    $('#tbl-input-setup').html("");
    var data = ['00000000','-','-',' - -  -  -  ',' - -  -  -  ','-','-','1','0'];
    append_table(0,data);
    load_masking();

    $('#jml').html('Jumlah Baris :'+1);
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

    var perkiraan_id = 'input-perkiraan-id'+x;
    var btn_perkiraan = 'btn-perk'+x;

    var status_id = 'input-status-id'+x;
    var norma_id = 'input-norma-id'+x;
    var satuan_id = 'input-satuan-id'+x;
    var flag_id = 'flag'+x;
    var style = "";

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
                    +'<div id="'+flag_id+'" value="'+data[7]+'" class="flag"></div>'
                +'</td>'
                +'<td>'
                    +'<button id="'+sync_id+'" type="button" class="btn btn-sync btn-sm">'
                        +'<p id="'+icon1+'" class="fa  fa-rotate-right" style="margin:0 0 0px;"></p>'
                        +'<p id="'+icon2+'" class="fa  fa-refresh" style="margin:0 0 0px;display:none;" ></p>'
                    +'</button>'
                +'</td>'
                +'<td>'
                    +'<input id="'+kode_id+'" name="kode[]"  value="'+data[0]+'" class="primary form-control width-160 centering">'
                    +'<input id="'+last_id+'" name="last-data[]" value="'+data[0]+'"  class="secondary" style="display:none;">'
                +'</td>'
                +'<td><input id="'+nama_id+'" name="nama[]" value="'+style+data[1]+'" class="form-control width-340"></td>'
                +'<td><input id="'+level_id+'" readonly="readonly" name="level[]" value="'+data[2]+'" class="form-control width-40"  maxlength="10"></td>'
                +'<td><input id="'+akumulasi_id+'" readonly="readonly" value="'+data[3]+'" name="akumulasi[]" class="form-control width-160 centering"></td>'
                +'<td>'
                    +'<div class="input-group custom-search-form">'
                        +'<input id="'+perkiraan_id+'" name="perkiraan[]" class="form-control width-160 centering" readonly="readonly" value="'+data[4]+'">'
                        +'<span class="input-group-btn">'
                            +'<button id="'+btn_perkiraan+'" class="btn btn-default" type="button">'
                                +'<i class="fa fa-chevron-down"></i>'
                            +'</button>'
                        +'</span>'
                    +'</div>'
                +'</td>'
                +'<td><input id="'+status_id+'" name="status[]" value="'+data[5]+'" class="form-control width-40 field-container "></td>'
                +'<td><input id="'+norma_id+'" name="norma[]" value="'+data[8]+'" class="form-control field-container width-80"></td>'
                +'<td><input id="'+satuan_id+'" name="satuan[]" value="'+data[6]+'" class="form-control width-80 field-container "></td>'
            +'</tr>');
}

function load_data(){
    var k_pt = $('#input-site-id').val();
    var k_akt = $('#input-kodeakt-id').val().replace(/-/g,'');
    var k_dept = $('#input-bagian-id').val();
    var level = $('#h_level').val();
    var h_status = $('#h_status').val();

    var url = '<?php echo site_url("accounting/get_kdakt_detail"); ?>';
    var param = $.param({ 'k_pt' :  k_pt, 'k_akt': k_akt, 'k_dept': k_dept, 'level': level, 'h_status': h_status });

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
                    var _data = [$.trim(row.kode_activity),
                                $.trim(row.nama_activity),
                                $.trim(row.level),
                                $.trim(row.kode_akumulasi),
                                $.trim(row.kode_perkiraan),
                                $.trim(row.status),
                                $.trim(row.satuan),
                                $.trim(row.flag),
                                $.trim(row.norma)];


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
<h1 class="page-header">Setup Kode Aktivitas</h1>
<h5><a href="<?php echo site_url('accounting');?>">Accounting</a> /Setup Kode Aktivitas</h5>
<div class="panel panel-default">
    <div class="panel-heading header-container">
        <div class="row">
            <div class="col-sm-12 col-md-12 col-lg-12 col-xs-12">
                <div class="form-inline">
                    <center>
                        <label style="font-size:24px;" class="header-label">Setup Kode Aktivitas</label>
                    </center>
                </div>
            </div>
        </div>
    </div>
    <div class="panel-body">
        <div class="backdrop"></div><div class="modals"><img src="<?php echo base_url();?>/img/loading.gif" alt="" title="" /></div>
        <form class="form-submit" role="form" method="POST" action="<?php echo site_url('accounting/proses_detail_kode_aktivitas'); ?>"  method="POST">
            <div class="row-fluid">
                <!--##-->
                <div id="top-modul">
                    <input id="modul" value="setup" style="display:none;"/>
                    <input id="h_flag" value="1" style="display:none;"/>
                    <input id="method" name="method" value="insert:all" style="display:none;"/>
                </div>
                <!--##-->
                <div id="head-modul">  
                    <!--TOP COL-->
                    <div class="col-sm-12 col-md-12 col-lg-12 col-xs-12">
                        <div class="row">
                            <div class="col-sm-2 col-md-3 col-lg-2 col-xs-2">
                                <div class="form-group">
                                    <label>Lokasi</label>
                                    <div class="input-group custom-search-form">
                                        <input class="form-control" id="input-site-id" name="input-site-id" readonly="readonly">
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
                                    <input class="form-control" readonly="readonly" id="input-site-name">
                                </div>
                            </div>
                        </div>
                    </div>
                    <!--end-->
                    <!--LEFT COL-->
                    <div class="col-sm-6 col-md-9 col-lg-6 col-xs-6">
                        <div class="row">
                            <div class="col-sm-4 col-md-4 col-lg-4 col-xs-4">
                                <div class="form-group">
                                    <label>Kode Aktivitas</label>
                                    <div class="input-group custom-search-form">
                                        <input class="form-control n_need" id="input-kodeakt-id" name="input-kodeakt-id" value="" style="cursor:pointer !important; background-color:white !important;">
                                        <span class="input-group-btn">
                                            <button id="btn-akt" class="btn btn-default" type="button">
                                                <i class="fa fa-chevron-down"></i>
                                            </button>
                                        </span>
                                    </div>
                                </div>
                            </div>
                            <div class="col-sm-8 col-md-8 col-lg-8 col-xs-8">
                                <label>&nbsp;</label>
                                <div class="form-group">
                                    <input class="form-control n_need" readonly="readonly" id="input-kodeakt-name" value="">
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-sm-4 col-md-4 col-lg-4 col-xs-4">
                                <div class="form-group">
                                    <label>Level</label>
                                    <div class="input-group custom-search-form">
                                        <input class="form-control" id="h_level" name="h_level" value="5" style="cursor:pointer !important; background-color:white !important;">
                                        <span class="input-group-btn">
                                            <button id="btn-level" class="btn btn-default" type="button">
                                                <i class="fa fa-chevron-down"></i>
                                            </button>
                                        </span>
                                    </div>
                                </div>
                            </div>
                            <div class="col-sm-4 col-md-4 col-lg-4 col-xs-4">
                                <div class="form-group">
                                    <label>Status</label>
                                    <div class="input-group custom-search-form">
                                        <input class="form-control n_need" id="h_status" name="h_status" value="" style="cursor:pointer !important; background-color:white !important;">
                                        <span class="input-group-btn">
                                            <button id="btn-headstatus" class="btn btn-default" type="button">
                                                <i class="fa fa-chevron-down"></i>
                                            </button>
                                        </span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!--RIGHT COL-->
                    <div class="col-sm-6 col-md-6 col-lg-6 col-xs-6">
                        <div class="row">
                            <div class="col-sm-4 col-md-6 col-lg-4 col-xs-4">
                                <div class="form-group">
                                    <label>Bagian</label>
                                    <div class="input-group custom-search-form">
                                        <input class="form-control" id="input-bagian-id" name="input-bagian-id" value="1" readonly="readonly">
                                        <span class="input-group-btn">
                                            <button id="btn-bagian" class="btn btn-default" type="button">
                                                <i class="fa fa-chevron-down"></i>
                                            </button>
                                        </span>
                                    </div>
                                </div>
                            </div>
                            <div class="col-sm-6 col-md-6 col-lg-6 col-xs-6">
                                <label>&nbsp;</label>
                                <div class="form-group">
                                    <input class="form-control n_need" readonly="readonly" id="input-bagian-name" value="TANAMAN">
                                </div>
                            </div>
                        </div>
                        <div class="separator">&nbsp;</div>
                        <div class="row">
                            <div class="col-sm-4 col-md-4 col-lg-4 col-xs-4">
                                <div class="form-group">&nbsp;</div>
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
                                <th class="th">Kode Aktivitas</th>
                                <th>Nama Aktivitas</th>
                                <th class="th">Level</th>
                                <th class="th">Akumulasi</th>
                                <th class="th">Kode Pekiraan</th>
                                <th class="th">Status</th>
                                <th class="th">Norma</th>
                                <th class="th">Satuan</th>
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
                                    <input id="input-kode-id0" name="kode[]"  value="0-00-00-00-00" class="primary form-control width-160 centering">
                                    <input id="input-last-id0" name="last-data[]" value="0-00-00-00-00"  class="secondary form-control" style="display:none;">
                                </td>
                                <td><input id="input-nama-id0" name="nama[]" value="-" class="form-control width-340"></td>
                                <td><input id="input-level-id0" readonly="readonly" name="level[]" value="-" class="form-control width-40"  maxlength="10"></td>
                                <td><input id="input-akumulasi-id0" readonly="readonly" value=" -  -  -  -  " name="akumulasi[]" class="form-control width-160 centering"></td>
                                <td>
                                    <div class="input-group custom-search-form">
                                        <input id="input-perkiraan-id0" name="perkiraan[]" class="form-control centering width-160" value=" - -  -  -  " readonly="readonly">
                                        <span class="input-group-btn">
                                            <button id="btn-perk0" class="btn btn-default" type="button">
                                                <i class="fa fa-chevron-down"></i>
                                            </button>
                                        </span>
                                    </div>
                                </td>
                                <td><input id="input-status-id0" name="status[]" value="-" class="form-control field-container width-40"></td>
                                <td><input id="input-norma-id0" name="norma[]" value="-" class="form-control field-container width-80"></td>
                                <td><input id="input-satuan-id0" name="satuan[]" value="-" class="form-control field-container width-80"></td>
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
                    <button id='cetak-action1' tipe="1" url="<?php echo site_url("accounting/cetak_kode_aktivitas"); ?>/" type="button" class="btn btn-primary btn-sm" data-toggle="tooltip" data-placement="top" title="Cetak Ke Layar Kode Perkiraan">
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