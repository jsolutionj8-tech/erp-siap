<?php 
    $disabled="";
    if (isset($h_flag) && $h_flag == '2'){
        $disabled = "disabled";
    }
?>
<!-- untuk commit -->
<!-- Page-Level Demo Scripts - Notifications - Use for reference -->
<!-- <script src="<?php echo base_url();?>js/main/main.js"></script> -->
<script src="<?php echo base_url();?>js/main/global_modal.js"></script>
<script src="<?php echo base_url();?>js/main/global_component.js"></script>
<script src="<?php echo base_url();?>js/main/global_proses.js"></script>
<script>
$(document).ready(function() {
        
    var arr_list = new Array();
    load_masking();

    $(document).on('click', '#global-sel-id tr' ,function() {
        var row = $(this).find('td').map(function() {
           return $(this).text();
        }).get();

        var modal = $('#global-sel-id').attr('modal');
        if (modal == 'site_list') {
            if (typeof row[4] !== "undefined" && row[4] > 2) {
               if (typeof check_detail !== 'undefined' && $.isFunction(check_detail)) {
                    var result = check_detail();
                    if (result == false) {
                        return false;
                    };
                }
                $('#kode_pt').val($.trim(row[0]));
                get_site_name('<?php echo site_url("accounting/get_accounting_pt_name"); ?>',$.trim(row[0]),$.trim(row[1]));
                $('#global-modal').modal('hide');      


                var kode_npk1 = $('#kode_npk1').val('');
                var nama_npk1 = $('#nama_npk1').val('');
                var kode_npk2 = $('#kode_npk2').val('');
                var nama_npk2 = $('#nama_npk2').val('');
                var kode_departemen = $('#kode_departemen').val('');
                var nama_departemen = $('#nama_departemen').val('');

                reset_data();
            }
        }else if (modal == 'list_mandor') {
            if (typeof row[0] !== "undefined") {
                if (row[4] != "") {
                    jAlert('Mandor sudah dipakai ditransaksi tanggal ini, harap untuk ke list transaksi untuk merubah atau melihat data!','Warning');
                    return false;
                }

                if (typeof check_detail !== 'undefined' && $.isFunction(check_detail)) {
                    var result = check_detail();
                    if (result == false) {
                        return false;
                    };
                }
    
                var index = modal.replace('list_mandor','');
                $('#kode_mandor'+index).val($.trim(row[0]));
                $('#nama_mandor'+index).val($.trim(row[1]));
                $('#status_gaji').val($.trim(row[3]));
                if (row[3] == '1') {
                    $('#nama_gaji').val('Bulanan');
                }else{
                    $('#nama_gaji').val('Harian');
                }

                $('#lokasi').val($.trim(row[2]));
                $('#nama_lokasi').val($.trim(row[5]));
                $('#global-modal').modal('hide');
            }
        }else if (modal.indexOf('list_npk') >= 0) {
            if (typeof row[0] !== "undefined") {
                var index = modal.replace('list_npk','');
                var list = new Array();
                var tgl_transaksi =  $('#tgl_register').val();

                $("input[id^='kode_npk']").not('#kode_npk'+index).each(function() {
                    var param = $(this).val();
                    list.push(param);
                });

                if(jQuery.inArray($.trim(row[0]),list) != -1){
                    jAlert('KODE NPK sudah dipakai!','Warning');
                    return false;
                }

                var url = '<?php echo site_url("payroll/check_hk_bulanan"); ?>';
                var param = $.param({ 'kode_npk' : $.trim(row[0]),'tgl_transaksi' : tgl_transaksi});

                $.ajax({ // ajax call starts
                    type: 'POST',
                    url: url, // JQuery loads serverside.php
                    dataType: 'json', // Choosing a JSON datatype
                    data: param,
                    success: function(data) // Variable data contains the data we get from serverside
                    {   
                        var n = data.data.length;
                        var total_hk = 0;
                        if (n != 0) {
                            $.each(data.data, function(i,row){
                                total_hk = $.trim(row.total_hk);
                            });

                            if (total_hk >= 1) {
                                jAlert('NPK sudah diinput ditanggal transaksi ini','Warning');
                                return false;
                            }
                        }

                        $('#kode_npk'+index).val($.trim(row[0]));
                        $('#nama_npk'+index).val($.trim(row[1]));
                        $('#nilai_transport'+index).val($.trim(row[4]));
                        $('#mandor_asal'+index).val($.trim(row[5]));
                        
                        $('#global-modal').modal('hide');
                    },error: function(XMLHttpRequest, textStatus, errorThrown) {
                        jAlert("Error "+errorThrown,'WARNING');
                        $(".backdrop").css("display","none");
                        $(".modals").css("display","none");
                        $('#global-modal').modal('hide');
                    }  
                }); 

                
            }
        }else if (modal.indexOf('list_absen') >= 0) {
            if (typeof row[0] !== "undefined") {
                var index = modal.replace('list_absen','');
                $('#kode_absen'+index).val($.trim(row[0]));
                $('#global-modal').modal('hide');
            }
        }else if (modal.indexOf('npk_list') >= 0) {
            if (typeof row[0] !== "undefined") {
                
                var index = modal.replace('npk_list','');
                $('#no_npk'+index).val($.trim(row[0]));
                $('#namanpk'+index).val($.trim(row[1]));
                $('#global-modal').modal('hide');
            }
        }
    });

    $("#btn-fingerprint").click(function() {
        var url = '<?php echo site_url("payroll/proses_absen_auto"); ?>';
        var data = new FormData();
        data.append('file', $('#file_path')[0].files[0]);

        if ($('#file_path')[0].files.length == '0') {
            jAlert('Tidak ada file yang dipilih', 'Warning');
            return false;
        }

        var file_name = $('#file_path')[0].files[0].name;
        var type = file_name.split('.');

        var status_gaji = $('#status_gaji').val();
        var len = 0;
        var text = '';
        var tgl_transaksi = $('#tgl_register').val();

        var list_karyawan = new Array();

        len = $('#table-body tr').length;
        text = $('#table-body tr:first').find('td:nth-child(3)').find('input:text:first').val();
        $('#table-body tr').find('td:nth-child(3)').find('input:text:first').each(function(i,row){
            var kode_npk = $(this).val();
            list_karyawan.push(kode_npk);
        });

        if (len == 0 || (len == '1' && (text == "-" || text == ""))) {
            jAlert('Isi anggota terlebih dahulu', 'Warning');
            return false;
        }
        
        if (type[1] != 'xls' && type[1] != 'xlsx') {
            jAlert('File yg dipilih bukan excel','Warning');
            return false;
        }


        $.ajax({
            url: url,
            type: 'POST',
            data: data,
            cache: false,
            contentType: false,
            processData: false,
            dataType: 'json', // Set content type to false as jQuery will tell the server its a query string request
            success: function(data, textStatus, jqXHR)
            {
                var n = data.data.length;
                if (n != 0) {
                    $.each(data.data, function(i,row){
                
                        if (row.date == tgl_transaksi && jQuery.inArray($.trim(row.kode_npk),list_karyawan) != -1) {
                            var index = jQuery.inArray($.trim(row.kode_npk),list_karyawan) + 1;
                            var absen = "K";

                            if (row.clock_in == '' || row.clock_in === null) {
                                row.clock_in = '00:00';
                            }

                            if (row.clock_out == '' || row.clock_out === null) {
                                row.clock_out = '00:00';
                            }

                            if (row.clock_in == '00:00' && row.clock_out == '00:00') {
                                absen = "M";
                            }
                            
                            $('#kode_npk'+index).css({
                                'background-color': "#5cb85c", 
                                'color': "white" 
                            });
                            $('#masuk'+index).val(row.clock_in);
                            $('#pulang'+index).val(row.clock_out);

                            //apabila tidak DL
                            if(($('#kode_absen'+index).val() != 'DL') || row.clock_in !='00:00' || row.clock_in !='00:00'){
                                $('#kode_absen'+index).val(absen);
                            }
                        }
                    });
                }
            },
            error: function(jqXHR, textStatus, errorThrown) {
                // Handle errors here
                console.log('ERRORS: ' + textStatus);
                // STOP LOADING SPINNER
            }
        });
    });

    $("#btn-proses").click(function (event) {
        var kode_pt = $('#kode_pt').val();
        var kode_mandor = $('#kode_mandor').val();
        var tgl_transaksi =  $('#tgl_register').val();

        if (kode_pt == '' || kode_mandor == '' || tgl_transaksi == '') {
            jAlert('Kode PT, Kode Mandor atau TGL transaksi tidak boleh kosong!','Warning');
            return false;
        }

        var url = '<?php echo site_url("payroll/list_mandor_detail_for_transaksi"); ?>';
        var param = $.param({ 'kode_pt' : kode_pt, 'kode_mandor' : kode_mandor, 'tgl_transaksi' : tgl_transaksi});

        var list = new Array();

        $("input[id^='kode_npk']").each(function() {
            var param = $(this).val();
            list.push(param);
        });

        $.ajax({ // ajax call starts
            type: 'POST',
            url: url, // JQuery loads serverside.php
            dataType: 'json', // Choosing a JSON datatype
            data: param,
            success: function(data) // Variable data contains the data we get from serverside
            {   
                var n = data.data.length;
                var len = $('#table-body tr:last').closest('tr').attr('index');
                var index = parseInt(len) + 1;

                if (n != 0) {
                    $('#table-body tr:first').find('.primary-key').filter(function() {
                        if ($(this).val() == '' || $(this).val() == '-') {
                            $(this).closest('tr').remove();
                        }
                    });

                    $.each(data.data, function(i,row){
                        if(jQuery.inArray($.trim(row.no_npk),list) == -1){
                            var _data = [$.trim(row.no_npk),$.trim(row.npk_mandor),$.trim(row.nama),row.absen,'07:00','07:00','0','0','1'];
                            append_table(index,_data);
                        }
                        index++;
                    });
                    
                    $('#jml').html('Jumlah Baris :'+n);
                }else{
                    reset_data();
                    jAlert("Detail Kemandoran kosong!",'Warning');
                }
            }
        }); 
    });

    $(document).on('change','input[id^="tgl_register"]' ,function() { 
    }).on('focusout','input[id^="tgl_register"]' ,function() {
        var kode_pt = $('#kode_pt').val();
        var kode_mandor = $('#kode_mandor').val();
        var tgl_transaksi =  $('#tgl_register').val();

        if (kode_pt == "" || tgl_transaksi == "") { 
            jAlert("Isi Kode PT / Tanggal transaksi terlebih dahulu","Warning");
            return false;
        }

        if (typeof check_detail !== 'undefined' && $.isFunction(check_detail)) {
            var result = check_detail();
            if (result == false) {
                return false;
            };
        }

        var url = '<?php echo site_url("payroll/check_transaksi_karyawan"); ?>';
        var param = $.param({ 'kode_pt' : kode_pt, 'kode_mandor' : kode_mandor, 'tgl_transaksi' : tgl_transaksi});

        $.ajax({ // ajax call starts
            type: 'POST',
            url: url, // JQuery loads serverside.php
            dataType: 'json', // Choosing a JSON datatype
            data: param,
            success: function(data) // Variable data contains the data we get from serverside
            {   
                var n = data.data.length;
                var valid = 0;
                var multi = 0;
                if (n != 0) {
                    $.each(data.data, function(i,row){
                        valid = $.trim(row.to_date);
                        multi = $.trim(row.multiplier);
                    });
                    // if (valid == '1') {
                    //     reset_date();
                    //     jAlert('Tidak boleh meliwati tanggal transaksi yang sudah diatur, H+'+multi,'Warning');
                    //     return false;
                    // }
                }
            },error: function(XMLHttpRequest, textStatus, errorThrown) {
                reset_date();
                jAlert("Error "+errorThrown,'WARNING');
                $(".backdrop").css("display","none");
                $(".modals").css("display","none");
            }  
        }); 
    });
    
    $(document).on('change',"input[id^='pulang']" ,function() {
       var jenis_hari = $("#jenis_hari").val();
       var jam_masuk  = $("#jam_masuk").val();
       var jam_pulang = $("#jam_keluar").val();

       if(jenis_hari == '0' || jam_masuk== '00:00' || jam_pulang== '00:00' ){
            jAlert("Jenis hari, jam masuk dan jam keluar kantor diheading harus diisi!!!");
            $(this).val("07:00");
       }else{
           var index      = $(this).closest("tr").attr('index');
           var kode_pt    = $("#kode_pt").val();
           var no_npk     = $("#kode_npk"+index).val();
           
           var time       = $("#tgl_register").val().split("/");
           var time_a     = time[1]+"/"+time[0]+"/"+time[2]+" "+jam_pulang+":00";
           var time_b     = time[1]+"/"+time[0]+"/"+time[2]+" "+$(this).val()+":00";

            var param = $.param({ 'kode_pt' : kode_pt, 'no_npk' : no_npk, 'time_a' : time_a, 'time_b' : time_b, 'jenis_hari' : jenis_hari});
           $.ajax({ // ajax call starts
                type: 'POST',
                url: "<?php echo site_url('payroll/calculate_lembur');?>", // JQuery loads serverside.php
                dataType: 'json', // Choosing a JSON datatype
                data: param,
                success: function(data) // Variable data contains the data we get from serverside
                {   
                    nilai_lembur = data.nilai_lembur;
      
                    $("#nilai_lembur"+index).autoNumeric('set',nilai_lembur)
                 
                },error: function(XMLHttpRequest, textStatus, errorThrown) {
                    reset_date();
                    jAlert("Error "+errorThrown,'WARNING');
                    $(".backdrop").css("display","none");
                    $(".modals").css("display","none");
                }  
        });
        }
        $(".backdrop").css("display","none");
        $(".modals").css("display","none");
    });
//end//
});

function load_masking(){
    $('input[id^="nilai_lembur"]').autoNumeric('init', {aSep: '.', aDec: ','});
      $(".time").mask("99:99",{placeholder:"00:00"});  
}

function reset_head(){
    $('#status_gaji').val('');
    $('#nama_gaji').val('');

    $('#kode_mandor').val('');
    $('#nama_mandor').val('');

    $('#lokasi').val('');
    $('#nama_lokasi').val('');

    $('#total').val('');
}


function reset_date(){
    var zero = new Padder(2);
    var d = new Date();
    var time = zero.pad(d.getDate()) + "/" + zero.pad(d.getMonth()+1) + "/" + d.getFullYear();
    $('#tgl_register').val(time);
}


// tooltip demo
function check_detail(){
    var toReturn;

    var len = $('#table-body tr').length;
    var $nonempty = $('#table-body tr:first').find('.primary-key').filter(function() {
        return this.value != ''
    });

    if (len > 1 || ($nonempty.val() != "" && $nonempty.val() != '-')) {
        jAlert("HAPUS DETAIL TERLEBIH DAHULU","Warning");
        return false;
        toReturn = false;
    }

    if (toReturn == false) {
        return false;
    }else{
        return true;
    }
}


function add_row(){
    var len = $('#table-body tr:last').closest('tr').attr('index');
    var i = parseInt(len) + 1;

    var _data = ['-','-','-','K','07:00','07:00','0','0','1'];
    append_table(i,_data);

    var jum = parseInt(i)+1;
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
    var _data = ['-','-','-','K','07:00','07:00','0','0','1'];
    append_table(0,_data);

    $('#jml').html('Jumlah Baris :'+1);
}

function complete_transaction(){
    $('.form-submit :input').not('#btn-batal,#btn-new,button[id^="btn-print"]').attr('disabled','disabled');
    $('#blok-key').show();
    $("button[id^='btn-sync']").each(function(){
        var id = $(this).attr('id');
        update_notlock('#'+id,2);
    });

    $(".primary-key").each(function(){
        var value = $(this).val();
        $(this).next().val(value);
    });
}

function reset_transaction(){
    $('.form-submit :input').not('#btn-pt,#btn-npk,#btn-npk2,#btn-departemen,#tgl_awal,#tgl_akhir').removeAttr('disabled');
    $('#blok-key').hide();
    $("button[id^='btn-sync']").each(function(){
        var id = $(this).attr('id');
        update_notlock('#'+id,1);
    });
}

function replicate_hidden(button){
    var value = $(button).closest('tr').find('.primary-key').val();
    $(button).closest('tr').find('.hidden-key').val(value);
}

function append_table(index,data){
    $('#table-body').append('<tr index="'+index+'">'
                            +'<td>'
                                +'<input id="chk-box'+index+'" type="checkbox"/>'
                                +'<div id="flag'+index+'" value="'+data[8]+'" class="flag"></div>'
                            +'</td>'
                            +'<td>'
                                +'<button id="btn-sync'+index+'" type="button" class="btn btn-sync btn-sm" attr-coloumn="kode_pt#kode_npk2#tgl_register#lokasi#status_gaji#kode_npk'+index+'#kode_lokasi'+index+'#kode_tm'+index+'#kode_akt'+index+'" attr-data="#head-modul :input" is-lock="no">'
                                    +'<p id="sync'+index+'" class="fa  fa-rotate-right" style="margin:0 0 0px;"></p>'
                                    +'<p id="de-sync'+index+'" class="fa  fa-refresh" style="margin:0 0 0px;display:none;" ></p>'
                                +'</button>'
                            +'</td>'
                            +'<td>'
                                +'<div class="input-group custom-search-form">'
                                    +'<input readonly id="kode_npk'+index+'" name="kode_npk[]" class="form-control primary-key" style="width:118px;"  value="'+data[0]+'">'
                                    +'<input id="kode_hiddena'+index+'" name="kode_hiddena[]" class="hidden-key form-control" value="'+data[0]+'" style="display:none;">'
                                    +'<span class="input-group-btn">'
                                        +'<button id="btn-npk'+index+'" class="btn btn-default btn-modal button-disabled" type="button" url="<?php echo site_url('payroll/get_biodata_short'); ?>" label="List NPK"  attr-required="#kode_pt,#tgl_register" attr-coloumn="kode_pt#tgl_register"  attr-table="no_npk#nama#mandor_asal#t_jabatan#t_makan#t_transport" attr-hidden="mandor_asal#t_jabatan#t_makan#t_transport" attr-param="is_kemandoran=1" attr-target="list_npk'+index+'">'
                                                +'<i class="fa fa-chevron-down"></i>'
                                        +'</button>'
                                    +'</span>'
                                    +'<input id="mandor_asal'+index+'" name="mandor_asal[]" class="form-control" style="display:none;" value="'+data[1]+'">'
                                +'</div>'
                            +'</td>'
                            +'<td><input readonly id="nama_npk'+index+'" name="nama_npk[]" class="form-control" type="text" style="width:318px;" value="'+data[2]+'"/></td>'
                            +'<td>'
                                +'<div class="input-group custom-search-form">'
                                    +'<input readonly id="kode_absen'+index+'" name="kode_absen[]" class="form-control primary-key" style="width:118px;"  value="'+data[3]+'">'
                                    +'<span class="input-group-btn">'
                                        +'<button id="btn-absen'+index+'" class="btn btn-default btn-modal button-disabled" type="button" url="<?php echo site_url('payroll/list_absensi'); ?>" label="List Absensi"  attr-required="#kode_pt" attr-coloumn="kode_pt"  attr-table="kode_absen#keterangan" attr-target="list_absen'+index+'">'
                                                +'<i class="fa fa-chevron-down"></i>'
                                        +'</button>'
                                    +'</span>'
                                +'</div>'
                            +'</td>'
                            +'<td><input id="masuk'+index+'" name="masuk[]" class="form-control time number-field" type="text" style="width:100px;" value="'+data[4]+'"/></td>'
                            +'<td><input id="pulang'+index+'" name="pulang[]" class="form-control time number-field" type="text" style="width:100px;" value="'+data[5]+'"/></td>'
                            +'<td>'
                                +'<input id="nilai_lembur'+index+'" name="nilai_lembur[]" class="form-control number-field" type="text" style="width:180px;" value="'+data[6]+'"/>'
                                +'<input id="nilai_transport'+index+'" name="nilai_transport[]" type="text" style="display:none;" value="'+data[7]+'"/>'
                            +'</td>'
                            +'</tr>');
    reload_datetime();
    load_masking();
}



</script>
<h1 class="page-header">Absensi Karyawan</h1>
<h5><a href="<?php echo site_url('payroll');?>">Payroll</a> / Absensi Karyawan</h5>
<div class="panel panel-default">
    <div class="panel-heading header-container">
        <div class="row">
            <div class="col-sm-12 col-md-12 col-lg-12 col-xs-12">
                <div class="form-inline">
                    <center>
                        <label style="font-size:24px;" class="header-label">Absensi Karyawan</label>
                        <div class="form-group">
                            <div id="blok-key" class="col-md-2" <?php if (isset($h_flag) && $h_flag == '2'){echo trim("style='display:block;'");}else{echo trim("style='display:none;'");}?>>
                                <img style="height:24px" src="<?php echo base_url();?>img/key.png">
                            </div>
                        </div>
                    </center>
                </div>
            </div>
        </div>
    </div>
    <div class="panel-body">
        <div class="backdrop"></div><div class="modals"><img src="<?php echo base_url();?>/img/loading.gif" alt="" title="" /></div>
        <form role="form" method="POST" action="<?php echo site_url('payroll/proses_bulanan_karyawan'); ?>"  method="POST" class="form-submit" name="" sync="sync">
            <!--##-->
            <div id="top-modul">
                <input id="modul" value="trans" style="display:none;"/>
                <input id="h_flag" value="<?php if(isset($h_flag)){ echo $h_flag; }else{ echo '1'; }?>" style="display:none;"/>
                <input id="method" name="method" value="insert:all" style="display:none;"/>
                <input id="u_delete" style="display:none;" value="<?php echo site_url("payroll/trans_bulanan_karyawan"); ?>">
                <input id="user" style="display:none;" value="<?php echo $this->session->userdata['logged_in']['iduser']; ?>">
                <input id="month" style="display:none;" value="<?php echo date("m"); ?>">
                <input id="year" style="display:none;" value="<?php echo  date("Y"); ?>">
            </div>
            <!--##--> 
            <div class="row-fluid">
                 <div id="head-modul">
                    <!--TOP  COL-->
                    <div class="col-sm-12 col-md-12 col-lg-12 col-xs-12">
                        <div class="pembungkus">
                            <div class="row">
                                <div class="col-sm-12 col-md-12 col-lg-12 col-xs-12">
                                    <div class="form-inline pembungkus-lokasi" style="float:left;">
                                        <label>Domisili &nbsp;&nbsp;&nbsp;&nbsp;: </label>
                                        <div class="form-group">
                                        <?php 
                                        $status_1 = '';
                                        $status_2 = 'checked';
                                        if (isset($lokasi)){
                                            if ($lokasi == 1) {
                                                $status_1 = 'checked';
                                                $status_2 = '';
                                            }
                                        }
                                        ?>
                                            <label class="radio-inline">
                                                <input <?php echo $disabled; ?> type="radio" name="optionLokasi" id="optionLokasi1" value="1" <?php echo $status_1; ?>>HO
                                            </label>
                                            <label class="radio-inline">
                                                <input <?php echo $disabled; ?> type="radio" name="optionLokasi" id="optionLokasi2" value="2" <?php echo $status_2; ?>>SITE
                                            </label>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="separator">&nbsp;</div>
                        <div class="separator">&nbsp;</div>
                    </div>
                    <!--LEFT COL-->
                    <div class="col-sm-6 col-md-6 col-lg-6 col-xs-6">
                        <div class="row">
                            <div class="col-sm-2 col-md-3 col-lg-3 col-xs-3">
                                <div class="form-group">
                                    <label>PT/SITE</label>
                                    <div class="input-group custom-search-form">
                                        <input class="form-control" id="kode_pt" name="kode_pt" readonly="readonly" value="<?php if(isset($kode_pt)){ echo $kode_pt; } ?>">
                                        <span class="input-group-btn">
                                            <button <?php echo $disabled; ?> id="btn-pt" class="btn btn-default btn-modal" type="button" url="<?php echo site_url('accounting/list_site'); ?>" label="PT/SITE" attr-option="1" attr-table="kode_pt#no_lokasi#area#nama_pt#option_level" attr-hidden="no_lokasi#option_level" attr-target="site_list" >
                                                <i class="fa fa-chevron-down"></i>
                                            </button>
                                        </span>
                                </div>
                                </div>
                            </div>
                            <div class="col-sm-10 col-md-9 col-lg-9 col-xs-9">
                                <label>&nbsp;</label>
                                <div class="form-group">
                                    <input class="form-control" readonly="readonly" id="nama_pt" value="<?php if(isset($site['nama_pt'])){ echo $site_fullname." - ".$site['nama_pt']; } ?>">
                                </div>
                            </div>
                        </div>
                        <div class="separator">&nbsp;</div>
                        <div class="row">
                            <div class="col-sm-2 col-md-3 col-lg-3 col-xs-3">
                                <label>Tanggal</label>
                                <input id="tgl_register" name="tgl_register" class="form-control datetime" value="<?php if(isset($tgl_register)){ echo $tgl_register; }else{ echo date('d/m/Y'); }?>" <?php echo $disabled; ?>/>
                            </div>
                            <div class="col-sm-2 col-md-3 col-lg-3 col-xs-3">
                                <label>Status Aktivitas</label>
                                <input id="status_gaji" name="status_gaji" class="form-control" value="<?php if(isset($status_gaji)){ echo $status_gaji; }?>" style="display:none;"/>
                                <input id="nama_gaji" name="nama_gaji" class="form-control" value="<?php if(isset($nama_gaji)){ echo $nama_gaji; }?>" readonly="readonly"/>
                            </div> 
                            <div class="col-sm-2 col-md-3 col-lg-2 col-xs-2" >
                                <div class="form-group">
                                    <label>Jenis Hari</label>
                                        <select class="form-control"  name="jenis_hari" id="jenis_hari">
                                            <option value="0" > </option>
                                            <option value="1" <?php if(isset($jenis_hari) && $jenis_hari =='1'){ echo "selected"; }?>>Hari Biasa </option>
                                            <option value="2" <?php if(isset($jenis_hari) && $jenis_hari =='2'){ echo "selected"; }?>>Hari Libur </option>
                                        </select>                  
                                </div>
                            </div>
                            <div class="col-sm-2 col-md-3 col-lg-2 col-xs-3 " >
                                <label>Jam Masuk</label>
                                <input id="jam_masuk" name="jam_masuk" class="form-control time text-center" value="<?php if(isset($jam_masuk_kantor)){ echo $jam_masuk_kantor; }else{ echo "00:00"; }?>" <?php echo $disabled; ?>/>
                            </div>
                            <div class="col-sm-2 col-md-3 col-lg-2 col-xs-3" >
                                <label>Jam Keluar</label>
                                <input id="jam_keluar" name="jam_keluar" class="form-control time text-center" value="<?php if(isset($jam_keluar_kantor)){ echo $jam_keluar_kantor; }else{ echo "00:00"; }?>" <?php echo $disabled; ?>/>
                            </div>
                        </div>
                        <div class="separator">&nbsp;</div>
                        <div class="row">
                            <div class="col-sm-3 col-md-3 col-lg-3 col-xs-3">
                                <label>&nbsp;</label>
                                <button <?php echo $disabled; ?> id="btn-proses" type="button" class="form-control btn btn-success btn-sm" url="<?php echo site_url('payroll/proses_nilai'); ?>">Proses Anggota</button>
                            </div>
                            <div class="col-sm-3 col-md-3 col-lg-3 col-xs-3">
                                <label>&nbsp;</label>
                                <label class="input-group-btn">
                                    <span class="btn btn-warning">
                                        Upload File Excel<input id="file_path" name="file_path" type="file" style="display: none;" multiple>
                                    </span>
                                </label>
                            </div>
                            <div class="col-sm-3 col-md-3 col-lg-4">
                                <label>&nbsp;</label>
                                <button <?php echo $disabled; ?> id="btn-fingerprint" type="button" class="form-control btn btn-primary btn-sm">Proses Absen Finger Print</button>
                            </div>
                        </div>
                    </div>
                    <!--RIGHT COL-->
                    <div class="col-sm-6 col-md-6 col-lg-6 col-xs-6">
                        <div class="row">
                            <div class="col-sm-2 col-md-3 col-lg-3 col-xs-3">
                                <div class="form-group">
                                    <label>Mandor Atasan</label>
                                    <div class="input-group custom-search-form">
                                        <input class="form-control" id="kode_mandor" name="kode_mandor" value="<?php if(isset($kode_mandor)){ echo $kode_mandor; } ?>" readonly="readonly">
                                        <span class="input-group-btn">
                                            <button <?php echo $disabled; ?> id="btn-npk" class="btn btn-default btn-modal" type="button" url="<?php echo site_url('payroll/list_kemandoran'); ?>" label="LIST NPK" attr-required="#kode_pt,input[id^='optionLokasi']:checked,#tgl_register" attr-coloumn="kode_pt#optionLokasi" attr-table="npk_mandor#nama#kode_dept#nama_departemen#status_gaji#mandor" attr-hidden="#kode_dept#nama_departemen#status_gaji#mandor" attr-target="list_mandor" attr-param="status_gaji=1">
                                                <i class="fa fa-chevron-down"></i>
                                            </button>
                                        </span>
                                    </div>
                                </div>
                            </div>
                            <div class="col-sm-10 col-md-9 col-lg-9 col-xs-9">
                                <label>&nbsp;</label>
                                <div class="form-group">
                                    <input class="form-control n_need" readonly="readonly" id="nama_mandor" value="<?php if(isset($nama_mandor)){ echo $nama_mandor; } ?>">
                                </div>
                            </div>
                        </div>
                        <div class="separator">&nbsp;</div>
                        <div class="row">
                            <div class="col-sm-12 col-md-12 col-lg-12 col-xs-12">
                                <label>Lokasi</label>
                                <div class="form-group">
                                    <input class="form-control" id="lokasi" name="lokasi" value="<?php if(isset($kode_dept)){ echo $kode_dept; } ?>" style="display:none;">
                                    <input class="form-control" readonly="readonly" id="nama_lokasi" value="<?php if(isset($nama_dept)){ echo $nama_dept; } ?>">
                                </div>
                            </div>
                        </div>
                        <div class="separator">&nbsp;</div>
                    </div>
                </div>
        </div>
        <div class="row">&nbsp;</div>
        <div class="col-sm-12 col-md-12 col-lg-12 col-xs-12" style="margin-top:20px;">
            <div class="row" id="table-row">
                <table id="table-fixed" class="table table-bordered table-hover"  style="margin-bottom:-5px;">
                    <thead>
                        <tr>
                            <th>
                                <input <?php echo $disabled; ?> type="checkbox" id="check-all-a"/>
                            </th>
                            <th></th>
                            <th>NPK</th>
                            <th>Nama</th>
                            <th>Kd.&nbsp;Absen</th>
                            <th>Masuk</th>
                            <th>Pulang</th>
                            <th>Lembur / Premi</th>
                        </tr>
                    </thead>
                    <tbody id="table-body">
                        <?php if (isset($countDetail) && $countDetail > 0) { ?>
                        <?php 
                            foreach ($detail as $key => $value) { 
                                $flag = $value->flag;
                                $f1 = "";
                                $f2 = "display:none;";
                                $c = 'style="background-color:#CC0000"';
                                if ($flag == '2') {
                                    $c = 'style="background-color:#009900"';
                                    $f1 = "display:none";
                                    $f2 = "";
                                }
                        ?>
                        <tr index="<?php echo $key; ?>">
                            <td>
                                <input <?php echo $disabled; ?> id="chk-box<?php echo $key; ?>" type="checkbox"/>
                                <div id="flag<?php echo $key; ?>" value="<?php echo $value->flag; ?>" class="flag"></div>
                            </td>
                            <td> 
                                <button <?php echo $disabled; ?> id="btn-sync<?php echo $key; ?>" type="button" class="btn btn-sync btn-sm" attr-coloumn="kode_pt#kode_ppb#tgl_transaksi" attr-data="#head-modul :input" <?php echo $c; ?>>
                                    <p id="sync<?php echo $key; ?>" class="fa  fa-rotate-right" style="margin:0 0 0px;<?php echo $f1; ?>"></p>
                                    <p id="de-sync<?php echo $key; ?>" class="fa  fa-refresh" style="margin:0 0 0px;<?php echo $f2; ?>" ></p>
                                </button>
                            </td>
                            <td>
                                <div class="input-group custom-search-form">
                                    <input readonly id="kode_npk<?php echo $key; ?>" name="kode_npk[]" class="form-control primary-key" style="width:120px;"  value="<?php echo $value->no_npk; ?>">
                                    <input id="kode_hiddena<?php echo $key; ?>" name="kode_hiddena[]" class="hidden-key form-control" value="<?php echo $value->no_npk; ?>" style="display:none;">
                                    <span class="input-group-btn">
                                        <button <?php echo $disabled; ?> id="btn-npk<?php echo $key; ?>" class="btn btn-default btn-modal button-disabled" type="button" url="<?php echo site_url('payroll/get_biodata_short'); ?>" label="List NPK"  attr-required="#kode_pt,#tgl_register" attr-coloumn="kode_pt#tgl_register"  attr-table="no_npk#nama#mandor_asal#t_jabatan#t_makan#t_transport" attr-hidden="mandor_asal#t_jabatan#t_makan#t_transport" attr-param="is_kemandoran=1" attr-target="list_npk<?php echo $key; ?>">
                                                <i class="fa fa-chevron-down"></i>
                                        </button>
                                    </span>
                                    <input id="mandor_asal<?php echo $key; ?>" name="mandor_asal[]" class="form-control" style="display:none;" value="<?php echo $value->mandor_asal; ?>">
                                </div>
                            </td>
                            <td><input readonly id="nama_npk<?php echo $key; ?>" name="nama_npk[]" class="form-control" type="text" style="width:318px;" value="<?php echo $value->nama; ?>"/></td>
                            <td>
                                <div class="input-group custom-search-form">
                                    <input readonly id="kode_absen<?php echo $key; ?>" name="kode_absen[]" class="form-control primary-key" style="width:118px;"  value="<?php echo $value->kode_absen; ?>">
                                    <span class="input-group-btn">
                                        <button <?php echo $disabled; ?> id="btn-absen<?php echo $key; ?>" class="btn btn-default btn-modal button-disabled" type="button" url="<?php echo site_url('payroll/list_absensi'); ?>" label="List Absensi"  attr-required="#kode_pt" attr-coloumn="kode_pt"  attr-table="kode_absen#keterangan" attr-target="list_absen<?php echo $key; ?>">
                                                <i class="fa fa-chevron-down"></i>
                                        </button>
                                    </span>
                                </div>
                            </td>
                            <td><input <?php echo $disabled; ?> id="masuk<?php echo $key; ?>" name="masuk[]" class="form-control time  number-field" type="text" style="width:100px;" value="<?php echo $value->jam_masuk; ?>"/></td>
                            <td><input <?php echo $disabled; ?> id="pulang<?php echo $key; ?>" name="pulang[]" class="form-control time number-field" type="text" style="width:100px;" value="<?php echo $value->jam_keluar; ?>"/></td>
                            <td>
                                <input <?php echo $disabled; ?> id="nilai_lembur<?php echo $key; ?>" name="nilai_lembur[]" class="form-control number-field" type="text" style="width:180px;" value="<?php echo $value->lembur; ?>"/>
                                <input id="nilai_transport<?php echo $key; ?>" name="nilai_transport[]" type="text" style="display:none;" value="<?php echo $value->t_transport; ?>"/>
                            </td>
                        </tr>   
                        <?php } ?>
                        <?php }else{ ?>
                        <tr index="0">
                            <td>
                                <input id="chk-box0" type="checkbox"/>
                                <div id="flag0" value="1" class="flag"></div>
                            </td>
                            <td> 
                                <button id="btn-sync0" type="button" class="btn btn-sync btn-sm" attr-coloumn="kode_pt#kode_npk2#tgl_register#lokasi#status_gaji#kode_npk0#kode_lokasi0#kode_tm0#kode_akt0" attr-data="#head-modul :input" is-lock="no">
                                    <p id="sync0" class="fa  fa-rotate-right" style="margin:0 0 0px;"></p>
                                    <p id="de-sync0" class="fa  fa-refresh" style="margin:0 0 0px;display:none;" ></p>
                                </button>
                            </td>
                            <td>
                                <div class="input-group custom-search-form">
                                    <input readonly id="kode_npk0" name="kode_npk[]" class="form-control primary-key" style="width:120px;"  value="-">
                                    <input id="kode_hiddena0" name="kode_hiddena[]" class="hidden-key form-control" value="-" style="display:none;">
                                    <span class="input-group-btn">
                                        <button id="btn-npk0" class="btn btn-default btn-modal button-disabled" type="button" url="<?php echo site_url('payroll/get_biodata_short'); ?>" label="List NPK"  attr-required="#kode_pt,#tgl_register" attr-coloumn="kode_pt#tgl_register"  attr-table="no_npk#nama#mandor_asal#t_jabatan#t_makan#t_transport" attr-hidden="mandor_asal#t_jabatan#t_makan#t_transport" attr-param="is_kemandoran=1" attr-target="list_npk0">
                                                <i class="fa fa-chevron-down"></i>
                                        </button>
                                    </span>
                                    <input id="mandor_asal0" name="mandor_asal[]" class="form-control" style="display:none;">
                                </div>
                            </td>
                            <td><input readonly id="nama_npk0" name="nama_npk[]" class="form-control" type="text" style="width:318px;" value="-"/></td>
                            <td>
                                <div class="input-group custom-search-form">
                                    <input readonly id="kode_absen0" name="kode_absen[]" class="form-control primary-key" style="width:118px;"  value="K">
                                    <span class="input-group-btn">
                                        <button id="btn-absen0" class="btn btn-default btn-modal button-disabled" type="button" url="<?php echo site_url('payroll/list_absensi'); ?>" label="List Absensi"  attr-required="#kode_pt" attr-coloumn="kode_pt"  attr-table="kode_absen#keterangan" attr-target="list_absen0">
                                                <i class="fa fa-chevron-down"></i>
                                        </button>
                                    </span>
                                </div>
                            </td>
                            <td><input id="masuk0" name="masuk[]" class="form-control time number-field" type="text" style="width:100px;" value="07:00"/></td>
                            <td><input id="pulang0" name="pulang[]" class="form-control time number-field" type="text" style="width:100px;" value="07:00"/></td>
                            <td>
                                <input id="nilai_lembur0" name="nilai_lembur[]" class="form-control number-field" type="text" style="width:180px;" value="0"/>
                                <input id="nilai_transport0" name="nilai_transport[]" type="text" style="display:none;" value="0"/>
                            </td>
                        </tr>
                        <?php } ?>
                    </tbody>
                </table>
            </div>
        </div>
        <div class="row">
            <div class="col-sm-12 col-md-12 col-lg-12 col-xs-12">
                <p id="jml">Jumlah Baris : <?php if (isset($countDetail) && $countDetail > 0) { echo $countDetail; } else { echo '1'; } ?></p>
            </div>
        </div>
        <div class="row">&nbsp;</div>

     <!--    <div class="row lower-container" id="footer-modul">
                <div class="col-sm-2 col-md-4 col-lg-2 col-xs-3">
                    <div class="form-group">
                        <label>Diketahui,</label>
                        <div class="input-group custom-search-form">
                            <input <?php echo $disabled; ?> class="form-control" id="no_npk1" name="no_npk1" placeholder="NPK" value="<?php if(isset($kode_npk1)){ echo $kode_npk1; } ?>">
                            <span class="input-group-btn">
                                <button <?php echo $disabled; ?> id="btn-npk1" class="btn btn-default btn-modal" type="button" url="<?php echo site_url('payroll/get_biodata_short'); ?>" label="LIST NPK" attr-required="#input-site-id" attr-coloumn="input-site-id" attr-table="no_npk#nama#nama_jabatan" attr-target="npk_list1" attr-param="util_auth=1">
                                    <i class="fa fa-chevron-down"></i>
                                </button>
                            </span>
                        </div>
                        <div class="form-group">
                            <label>&nbsp;</label>
                            <input class="form-control" id="namanpk1" name="namanpk1" value="<?php if(isset($namanpk1)){ echo $namanpk1; }?>" placeholder="Nama" readonly="readonly">
                        </div>
                    </div>
                </div>
                <div class="col-sm-2 col-md-4 col-lg-2 col-xs-3">
                    <div class="form-group">
                        <label>Disetujui,</label>
                        <div class="input-group custom-search-form">
                            <input <?php echo $disabled; ?> class="form-control" id="no_npk2" name="no_npk2" placeholder="NPK" value="<?php if(isset($kode_npk2)){ echo $kode_npk2; } ?>">
                            <span class="input-group-btn">
                                <button <?php echo $disabled; ?> id="btn-npk1" class="btn btn-default btn-modal" type="button" url="<?php echo site_url('payroll/get_biodata_short'); ?>" label="LIST NPK" attr-required="#input-site-id" attr-coloumn="input-site-id" attr-table="no_npk#nama#nama_jabatan" attr-target="npk_list2" attr-param="util_auth=1">
                                    <i class="fa fa-chevron-down"></i>
                                </button>
                            </span>
                        </div>
                        <div class="form-group">
                            <label>&nbsp;</label>
                            <input class="form-control" id="namanpk2" name="namanpk2" value="<?php if(isset($namanpk2)){ echo $namanpk2; }?>" placeholder="Nama" readonly="readonly">
                        </div>
                    </div>
                </div>
                <div class="col-sm-2 col-md-4 col-lg-2 col-xs-3">
                    <div class="form-group">
                        <label>Dibuat,</label>
                        <div class="input-group custom-search-form">
                            <input readonly class="form-control" id="no_npk3" name="no_npk3" placeholder="NPK" value="<?php if(isset($kode_npk3)){ echo $kode_npk3; }else{echo $this->session->userdata['logged_in']['npk'];}?>">
                            <span class="input-group-btn">
                                <button disabled id="btn-npk3" class="btn btn-default btn-modal" type="button" url="<?php echo site_url('payroll/get_biodata_short'); ?>" label="LIST NPK" attr-required="#input-site-id" attr-coloumn="input-site-id" attr-table="no_npk#nama#nama_jabatan" attr-target="npk_list3" attr-param="util_auth=1">
                                    <i class="fa fa-chevron-down"></i>
                                </button>
                            </span>
                        </div>
                        <div class="form-group">
                            <label>&nbsp;</label>
                            <input class="form-control" id="namanpk3" name="namanpk3" value="<?php if(isset($namanpk3)){ echo $namanpk3; }else{echo $this->session->userdata['logged_in']['nama'];}?>" placeholder="Nama" readonly="readonly">
                        </div>
                    </div>
                </div>

            </div> -->
                    <div class="row">&nbsp;</div>
        <div class="row button-container">
            <div class="col-sm-9 col-md-9 col-lg-9 col-xs-9">
                <button <?php echo $disabled; ?> id="btn-add-row" type="button" class="btn btn-primary btn-sm" data-toggle="tooltip" data-placement="top" title="Tambah Baris">
                    <p class="fa fa-plus" style="margin:0 0 0px;"></p>
                </button>
                <button id='btn-print1' type="button" class="btn btn-primary btn-sm" attr-url="<?php echo site_url("payroll/cetak_bulanan_karyawan"); ?>" attr-coloumn="kode_pt#kode_mandor#tgl_register#lokasi" modul="report#1" style="margin-left:20px;" data-toggle="tooltip" data-placement="top" title="Cetak ke layar">
                    <p class="fa fa-file-text" style="margin:0 0 0px;"></p>
                </button>
                <button id="btn-new" type="button" class="btn btn-primary btn-sm" url="<?php echo site_url('payroll/trans_bulanan_karyawan'); ?>" data-toggle="tooltip" data-placement="top" title="Transaksi Baru">
                    <p class="fa fa-pencil" style="margin:0 0 0px;"></p>
                </button>
                <button <?php echo $disabled; ?> id="btn-delete" type="button" class="btn btn-danger btn-sm" data-toggle="tooltip" data-placement="top" title="Hapus transaksi" attr-data="#kode_pt,#kode_mandor,#lokasi,#tgl_register" url="<?php echo site_url("payroll/trans_bulanan_karyawan"); ?>">
                    <p class="fa fa-trash-o" style="margin:0 0 0px;"></p>
                </button>
                <button <?php echo $disabled; ?> id="btn-save" toogle="disable" type="button" class="btn btn-primary btn-sm" data-toggle="tooltip" data-placement="top" title="Simpan Semua" attr-coloumn="kode_pt">
                    <p class="fa fa-save" style="margin:0 0 0px;"></p>
                </button>
            </div>
            <div class="col-sm-3 col-md-3 col-lg-3 col-xs-3">
                <button <?php echo $disabled; ?> id="btn-hapus" role="long" type="button" class="btn btn-danger btn-sm" style="background-color:#dd4b39;" attr-coloumn="kode_pt" attr-data="#kode_pt,#kode_mandor,#tgl_register">Hapus Detail </button>
                <button id="btn-batal" role="long" type="button" class="btn btn-warning btn-sm" style="background-color:#C26304;" attr-coloumn="kode_pt" attr-data="#kode_pt,#kode_mandor,#tgl_register">Batal Simpan</button>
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