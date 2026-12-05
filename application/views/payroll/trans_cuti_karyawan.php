<?php
    $disabled="";
    if (isset($h_flag) && $h_flag == '2'){
        $disabled = "disabled";
    }
?>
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
        if (modal == 'site_list') {
            if (typeof row[3] !== "undefined" && row[2] != "") {

                if (typeof check_detail !== 'undefined' && $.isFunction(check_detail)) {
                    var result = check_detail();
                    if (result == false) {
                        return false;
                    };
                }
                $('#kode_pt').val($.trim(row[0]));
                get_site_name('<?php echo site_url("accounting/get_accounting_pt_name"); ?>',$.trim(row[0]),$.trim(row[1]));
                $('#no_lokasi').val($.trim(row[2]));
                $('#global-modal').modal('hide');

               
            }
        }else if (modal.indexOf('list_npk') >= 0) {
            if (typeof row[0] !== "undefined") {
                var index = modal.replace('list_npk','');
                var kode_pt = $('#kode_pt').val();
                if (typeof check_detail !== 'undefined' && $.isFunction(check_detail)) {
                    var result = check_detail();
                    if (result == false) {
                        return false;
                    };
                }
                    $('#kode_npk'+index).val($.trim(row[0]));
                    $('#nama_npk'+index).val($.trim(row[1]));        
                if(index=='1'){        
                    $('#kode_departemen').val($.trim(row[5]));                
                    $('#nama_departemen').val($.trim(row[4]));
                    $('#kode_jabatan').val($.trim(row[2]));
                    $('#nama_jabatan').val($.trim(row[3]));
                }
                var kode_pt = $('#kode_pt').val();
                var kode_npk1 = $('#kode_npk1').val();
                var tgl_awal = $('#tgl_awal').val();
                var tgl_akhir = $('#tgl_akhir').val();

        
                
                $('#global-modal').modal('hide');
            }
        }else if (modal.indexOf('list_periode') >= 0) {
            if (typeof row[0] !== "undefined" ) {
                var index = modal.replace('list_periode','');
                var list = new Array();

                $("input[id^='periode_awal']").each(function() {
                    var param = $(this).val();
                    list.push(param);
                });

                if(jQuery.inArray($.trim(row[0]),list) != -1){
                    jAlert('Periode sudah SUDAH DIPAKAI!','Warning');
                    return false;
                }

                $('#periode_awal'+index).val($.trim(row[0]));
                $('#periode_akhir'+index).val($.trim(row[1]));
                $('#saldo_cuti'+index).val($.trim(row[2]));
                $('#real_cuti'+index).val($.trim(row[3]));
                total_cuti(index);
                $('#global-modal').modal('hide');
            }
        }else if (modal.indexOf('list_sts_cuti') >= 0) {
            if (typeof row[0] !== "undefined" ) {
                var index = modal.replace('list_sts_cuti','');
                $('#sts_cuti').val($.trim(row[0]));
                $('#global-modal').modal('hide');
            }
        }
    });

    $(document).on('click',"input[id^='optionStatus']" ,function() {
        reset_text_field(1);
    });

    $("#btn-cek-saldo").click(function() {
        var kode_pt = $('#kode_pt').val();
        var kode_npk = $('#kode_npk1').val();
        var sts = $('#sts_cuti').val();

        if (typeof kode_pt === "undefined" || kode_pt.length == 0) {
            jAlert('KODE PT KOSONG!','Warning');
            return false;
        }else if (typeof kode_npk === "undefined" || kode_npk.length == 0) {
            jAlert('NPK KOSONG!','Warning');
            return false;
        }else{
            var url = '<?php echo site_url("payroll/get_saldo_cuti"); ?>';
            var param = $.param({ 'kode_pt' : kode_pt , 'kode_npk' : kode_npk, 'sts' : sts});
            $.ajax({ // ajax call starts
                type: 'POST',
                url: url, // JQuery loads serverside.php
                dataType: 'json', // Choosing a JSON datatype
                data: param,
                success: function(data) // Variable data contains the data we get from serverside
                {   
                    var n = data.data.length;
                    if (n != 0) {
                        $.each(data.data, function(i,row){
                            saldo = row.saldo_akhir;
                        });
                        jAlert('SALDO '+sts+' : <strong>'+saldo+'</strong>','Warning');
                    } else {
                        jAlert('SALDO '+sts+' : <strong>0</strong>','Warning');
                    }
                }
            });    
        }
    });


    // $(document).on('focus',"input[id^='tgl_awal'],input[id^='tgl_akhir']", function () {

    //     // Store the current value on focus and on change
    //     var index = $(this).closest('tr').attr('index');
    //     last_tglawal = $("#tgl_awal"+index).val();
    //     last_tglakhir = $("#tgl_akhir"+index).val();
    // })

    // $(document).on('focusout',"input[id^='tgl_awal']" ,function() {
    //     var index = $(this).attr('id').replace('tgl_awal','');
    //     var start = $(this).val();
    //     var end = $(this).closest('tr').find("input[id^='tgl_akhir']").val();
    //     if (start != "" && end != "") {
    //         var dt = datediff(start,end);


    //         var kode_pt = $('#kode_pt').val();
    //         var kode_npk1 = $('#kode_npk1').val();

    //         if (kode_pt != "" && kode_npk1 != "" && start != "" && end != "") {
    //             //calculate_cuti;
    //         }

    //         $(this).closest('tr').find("input[id^='jumlah_cuti']").val(dt);
    //         total_cuti(index);
    //     }
        
    // });

    // $(document).on('focusout',"input[id^='tgl_akhir']" ,function() {

    //     var index = $(this).attr('id').replace('tgl_akhir','');
    //     var end = $(this).val();
    //     var start = $(this).closest('tr').find("input[id^='tgl_awal']").val();
    //     if (start != "" && end != "") {
    //         var dt = datediff(start,end);
             
    //         var kode_pt = $('#kode_pt').val();
    //         var kode_npk1 = $('#kode_npk1').val();

    //         if (kode_pt != "" && kode_npk1 != "" && start != "" && end != "") {
    //             //calculate_cuti;
    //         }

    //         $(this).closest('tr').find("input[id^='jumlah_cuti']").val(dt);
    //         total_cuti(index);
    //     }
    // });



    $("#btn-proses").click(function() {

        var kode_pt = $('#kode_pt').val();
        if (typeof kode_pt === "undefined" || kode_pt.length == 0) {
            jAlert('KODE PT KOSONG!','Warning');
            return false;
        }else{
            var url = '<?php echo site_url("payroll/get_last_cuti"); ?>';
            var param = $.param({ 'kode_pt' : kode_pt });
            $.ajax({ // ajax call starts
                type: 'POST',
                url: url, // JQuery loads serverside.php
                dataType: 'json', // Choosing a JSON datatype
                data: param,
                success: function(data) // Variable data contains the data we get from serverside
                {   
                    
                    var n = data.data.length;
                    var zero = new Padder(3);
                    var no_akhir = "1";
                    if (n != 0) {
                        $.each(data.data, function(i,row){
                            no_akhir = parseInt(row.no_akhir)+1;
                        });
                    }else{
                        no_akhir = 1;
                    }

                    var zero2 = new Padder(2);
                    var user = zero2.pad($('#user').val());
                    var lokasi = $('input[id^="optionStatus"]:checked').val();
                    var no_lokasi = $('#no_lokasi').val();
                    var month = $('#month').val();
                    var year = $('#year').val();
                    var full_kode = month+'/'+year+'/'+'SR-CT'+'/'+kode_pt+'-'+zero.pad(no_akhir)+'-'+user;
                    $('#kode_surat').val(full_kode);
                    $('#btn-proses').prop('disabled',true);
                }
            });    
        }
    });
//end//
});


function check_detail(){
    // var toReturn;

    // var len = $('#table-body tr').length;
    // var $nonempty = $('#table-body tr:first').find('.primary-key').filter(function() {  
    //     return this.value != ''
    // });

    // if (len > 1 || (typeof $nonempty.val() !== "undefined" && $nonempty.val() != "")) {
    //     jAlert("HAPUS DETAIL TERLEBIH DAHULU","Warning");
    //     return false;
    //     toReturn = false;
    // }

    // if (toReturn == false) {
    //     return false;
    // }else{
    //     return true;
    // }
}


function add_row(){
    var len = $('#table-body tr:last').closest('tr').attr('index');
    var i = parseInt(len) + 1;

    var _data = ['','','','','0','0','0','0','1'];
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
    var _data = ['','','','','0','0','0','0','1'];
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
    $('.form-submit :input').not('#btn-pt,#btn-npk,#btn-npk2,#btn-departemen,#tgl_surat').removeAttr('disabled');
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
    var chk_id = 'chk-box'+index;
    var sync_id = "btn-sync"+index;
    var icon1 = "sync"+index;
    var icon2 = "de-sync"+index;

    $('#table-body').append('<tr index="'+index+'">'
                            +'<td>'
                                +'<input id="chk-box'+index+'" type="checkbox"/>'
                                +'<div id="flag'+index+'" value="'+data[8]+'" class="flag"></div>'
                            +'</td>'
                            +'<td>'
                                +'<button id="btn-sync'+index+'" type="button" class="btn btn-sync btn-sm" attr-coloumn="kode_pt#kode_npk1#kode_npk2#kode_departemen#tgl_pk#bulan#tahun" attr-data="#head-modul :input" is-lock="yes">'
                                    +'<p id="sync'+index+'" class="fa  fa-rotate-right" style="margin:0 0 0px;"></p>'
                                    +'<p id="de-sync'+index+'" class="fa  fa-refresh" style="margin:0 0 0px;display:none;" ></p>'
                                +'</button>'
                            +'</td>'
                            +'<td>'
                                +'<div class="input-group custom-search-form">'
                                    +'<input readonly id="periode_awal'+index+'" name="periode_awal[]" class="form-control primary-key datetime" style="width:120px;"  value="'+data[0]+'">'
                                    +'<input id="kode_hidden'+index+'" name="kode_hidden[]" class="hidden-key form-control" value="'+data[0]+'" style="display:none;">'
                                    +'<span class="input-group-btn">'
                                        +'<button id="btn-awal'+index+'" class="btn btn-default btn-modal button-disabled" type="button" url="<?php echo site_url('payroll/list_periode_cuti'); ?>" label="List PK" attr-required="#kode_pt,#kode_npk1" attr-coloumn="kode_pt#kode_npk1" attr-table="periode_awal2#periode_akhir2#saldo_cuti#realisasi_cuti" attr-target="list_periode'+index+'">'
                                                +'<i class="fa fa-chevron-down"></i>'
                                        +'</button>'
                                    +'</span>'
                                +'</div>'
                            +'</td>'
                            +'<td><input readonly id="periode_akhir'+index+'" name="periode_akhir[]" class="form-control datetime" type="text" style="width:140px;" value="'+data[1]+'"/></td>'
                            +'<td><input id="tgl_awal'+index+'" name="tgl_awal[]" class="form-control datetime" style="width:120px;" value="'+data[2]+'"/></td>'
                            +'<td><input id="tgl_akhir'+index+'" name="tgl_akhir[]" class="form-control datetime" style="width:120px;" value="'+data[3]+'"/></td>'
                            +'<td><input readonly id="jumlah_cuti'+index+'" name="jumlah_cuti[]" class="form-control number-field" style="width:120px;" value="'+data[4]+'"/></td>'
                            +'<td>'
                                +'<input readonly id="sisa_cuti'+index+'" name="sisa_cuti[]" class="form-control number-field" style="width:120px;" value="'+data[5]+'"/>'
                                +'<input style="display:none;" id="saldo_cuti'+index+'" name="saldo_cuti[]" class="form-control number-field" style="width:120px;" value="'+data[6]+'"/>'
                                +'<input style="display:none;" id="real_cuti'+index+'" name="real_cuti[]" class="form-control number-field" style="width:120px;" value="'+data[7]+'"/>'
                            +'</td>'
                        +'</tr>');
    reload_datetime();
    load_masking();
}

function reset_text_field(level){
    if (level == '1') {
        $('#kode_pt').val('');
        $('#nama_pt').val('');
    }

    $('#kode_ppb').val('');
    $('#btn-proses').removeAttr('disabled');
}

function total_cuti(index){
    if ((parseInt($('#real_cuti'+index).val())||0) + parseInt($('#jumlah_cuti'+index).val()) > (parseInt($('#saldo_cuti'+index).val())||0)) {
        jAlert('Melebihi sisa cuti!',"Warning");
        $('#tgl_awal'+index).val(last_tglawal);
        $('#tgl_akhir'+index).val(last_tglakhir).focusout();
        return false;
    }
    var sisa_cuti = (parseInt($('#saldo_cuti'+index).val())||0) - (parseInt($('#real_cuti'+index).val())||0);
    $('#sisa_cuti'+index).val(sisa_cuti);
}

function calculate_cuti(){
    var kode_pt = $('#kode_pt').val();
    var kode_npk1 = $('#kode_npk1').val();
    var tgl_awal = $('#tgl_awal').val();
    var tgl_akhir = $('#tgl_akhir').val();

    var url = '<?php echo site_url("payroll/calculate_cuti"); ?>';
    var param = $.param({ 'kode_pt' : kode_pt, 'kode_npk1' : kode_npk1, 'tgl_awal' : tgl_awal, 'tgl_akhir' : tgl_akhir });
    $.ajax({ // ajax call starts
        type: 'POST',
        url: url, // JQuery loads serverside.php
        dataType: 'json', // Choosing a JSON datatype
        data: param,
        success: function(data) // Variable data contains the data we get from serverside
        {   
            
            var n = data.data.length;
            var sisa_cuti = 0;
            if (n != 0) {
                $.each(data.data, function(i,row){
                    sisa_cuti = parseInt(row.sisa_cuti);
                });
            }

            $('#sisa_cuti').val(sisa_cuti);
        }
    });    
}

function load_masking(){
    // $('input[id^="jumlah_cuti"]').autoNumeric('init', {aSep: '.', aDec: ','}); 
    // $('input[id^="sisa_cuti"]').autoNumeric('init', {aSep: '.', aDec: ','}); 
}
</script>
<h1 class="page-header">Transaksi Surat Cuti</h1>
<h5><a href="<?php echo site_url('payroll');?>">Payroll</a> / Transaksi Surat Cuti</h5>
<div class="panel panel-default">
    <div class="panel-heading header-container">
        <div class="row">
            <div class="col-sm-12 col-md-12 col-lg-12 col-xs-12">
                <div class="form-inline">
                    <center>
                        <label style="font-size:24px;" class="header-label">Transaksi Surat Cuti</label>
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
        <form role="form" method="POST" action="<?php echo site_url('payroll/proses_cuti_karyawan'); ?>"  method="POST" class="form-submit" name="" sync="sync">
            <!--##-->
            <div id="top-modul">
                <input id="modul" value="trans" style="display:none;"/>
                <input id="h_flag" value="<?php if(isset($h_flag)){ echo $h_flag; }else{ echo '1'; }?>" style="display:none;"/>
                <input id="method" name="method" value="insert:all" style="display:none;"/>
                <input id="u_delete" style="display:none;" value="<?php echo site_url("payroll/trans_surat_Cuti"); ?>">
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
                                            <label class="radio-inline">
                                                <input <?php echo $disabled; ?> type="radio" name="optionStatus" id="optionStatus1" value="1" <?php if ($this->session->userdata['logged_in']['ho_site'] == '1') { echo "checked";}?> disabled>HO
                                            </label>
                                            <label class="radio-inline">
                                                <input <?php echo $disabled; ?> type="radio" name="optionStatus" id="optionStatus2" value="2" <?php if ($this->session->userdata['logged_in']['ho_site'] == '2') { echo "checked";}?> disabled>SITE
                                            </label>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="separator">&nbsp;</div>
                    </div>
                    <!--MID COL-->
                    <div class="col-sm-12 col-md-12 col-lg-12 col-xs-12">
                        <div class="row">
                            <div class="col-sm-2 col-md-3 col-lg-2 col-xs-2">
                                <div class="form-group">
                                    <label>PT/SITE</label>
                                    <div class="input-group custom-search-form">
                                        <input class="form-control" id="kode_pt" name="kode_pt" readonly="readonly" value="<?php if(isset($kode_pt)){ echo $kode_pt; } ?>">

                                        <input class="n_need form-control" id="no_lokasi" style="display:none;">
                                        <span class="input-group-btn">
                                            <button <?php echo $disabled; ?> id="btn-pt" class="btn btn-default btn-modal" type="button" url="<?php echo site_url('accounting/list_site'); ?>" label="PT/SITE" attr-option="1" attr-table="kode_pt#no_lokasi#area#nama_pt#option_level" attr-hidden="no_lokasi#option_level" attr-target="site_list" attr-param="site=<?php echo $this->session->userdata['logged_in']['lokasi'] ?>">
                                                <i class="fa fa-chevron-down"></i>
                                            </button>
                                        </span>
                                    </div>
                                </div>
                            </div>
                            <div class="col-sm-10 col-md-9 col-lg-10 col-xs-10">
                                <label>&nbsp;</label>
                                <div class="form-group">
                                    <input class="n_need form-control" readonly="readonly" id="nama_pt" value="<?php if(isset($site['nama_pt'])){ echo $site['nama_pt']; } ?>">
                                </div>
                            </div>
                        </div>
                        <div class="separator">&nbsp;</div>
                        <div class="row">
                            <div class="col-sm-2 col-md-3 col-lg-2 col-xs-2">
                                <div class="form-group">
                                    <label>NPK</label>
                                    <div class="input-group custom-search-form">
                                        <input class="form-control" id="kode_npk1" name="kode_npk1" readonly="readonly" value="<?php if(isset($kode_npk1)){ echo $kode_npk1; } ?>">
                                        <span class="input-group-btn">
                                            <button <?php echo $disabled; ?> id="btn-npk1" class="btn btn-default btn-modal" type="button" url="<?php echo site_url('payroll/get_biodata_where'); ?>" label="LIST NPK" attr-required="#kode_pt" attr-coloumn="kode_pt" attr-table="no_npk#nama#kode_departemen#nama_departemen#bagian#nama_jabatan#kode_jabatan" attr-hidden="kode_departemen#nama_departemen#bagian#nama_jabatan#kode_jabatan" attr-target="list_npk1" attr-param="npk=<?php echo $this->session->userdata['logged_in']['npk'] ?>">
                                                <i class="fa fa-chevron-down"></i>
                                            </button>
                                        </span>
                                    </div>
                                </div>
                            </div>
                            <div class="col-sm-10 col-md-9 col-lg-10 col-xs-10">
                                <div class="form-group">
                                    <label>&nbsp;</label>
                                    <input class="form-control" id="nama_npk1" name="nama_npk1" value="<?php if(isset($nama1)){ echo $nama1; }?>" placeholder="Nama" readonly="readonly">
                                </div>
                            </div>
                        </div>
                        <div class="separator">&nbsp;</div>
                    </div>

                    
                    <div style="border:1px solid;overflow:hidden;">
                    <!--LEFT COL-->
                        <div class="separator">&nbsp;</div>
                        <div class="separator">&nbsp;</div>
                        <div class="col-sm-6 col-md-6 col-lg-6 col-xs-6">
                            <div class="separator">&nbsp;</div>
                            <div class="row">
                                <div class="col-sm-2 col-md-2 col-lg-2 col-xs-2">
                                    <div class="form-group">
                                        <label>Jabatan</label>
                                        <input readonly="readonly" id="kode_jabatan" name="kode_jabatan" class="form-control" value="<?php if(isset($kode_jabatan)){ echo $kode_jabatan; }?>"/>
                                    </div>
                                </div>
                                <div class="col-sm-10 col-md-10 col-lg-10 col-xs-10">
                                    <div class="form-group">
                                        <label>&nbsp;</label>
                                        <input readonly="readonly" id="nama_jabatan" name="nama_jabatan" class="form-control" value="<?php if(isset($nama_jabatan)){ echo $nama_jabatan; }?>"/>
                                    </div>
                                </div>
                            </div>
                            <div class="separator">&nbsp;</div>
                            <div class="row">
                                <div class="col-sm-2 col-md-2 col-lg-2 col-xs-2">
                                    <div class="form-group">
                                        <label>Departemen</label>
                                        <input readonly="readonly" id="kode_departemen" name="kode_departemen" class="form-control" value="<?php if(isset($kode_dept)){ echo $kode_dept; }?>"/>
                                    </div>
                                </div>
                                <div class="col-sm-10 col-md-10 col-lg-10 col-xs-10">
                                    <div class="form-group">
                                        <label>&nbsp;</label>
                                        <input readonly="readonly" id="nama_departemen" name="nama_departemen" class="form-control" value="<?php if(isset($nama_departemen)){ echo $nama_departemen; }?>"/>
                                    </div>
                                </div>
                            </div>
                            <div class="separator">&nbsp;</div>
                            <div class="separator">&nbsp;</div>
                        </div>
                        <!--RIGHT COL-->
                        <div class="col-sm-6 col-md-6 col-lg-6 col-xs-6">
                            
                            <div class="separator">&nbsp;</div>
                            <div class="row">
                                <div class="col-sm-3 col-md-3 col-lg-3 col-xs-3">
                                    <div class="form-group">
                                        <label>Tgl Surat</label>
                                        <input <?php echo $disabled; ?> id="tgl_surat" name="tgl_surat" class="form-control datetime" value="<?php if(isset($tgl_surat)){ echo $tgl_surat; }else{ echo date('d/m/Y'); }?>"/>
                                    </div>
                                </div>
                                <div class="col-sm-3 col-md-3 col-lg-3 col-xs-2">
                                    <div class="form-group">
                                        <label>Status Cuti</label>
                                        <div class="input-group custom-search-form">
                                            <input class="form-control" id="sts_cuti" name="sts_cuti" readonly="readonly" value="<?php echo (isset($sts_cuti) ? $sts_cuti : 'CUTI TAHUNAN') ?>">
                                            <span class="input-group-btn">
                                                <button <?php echo $disabled; ?> id="btn-sts-cuti" class="btn btn-default btn-modal" type="button" url="<?php echo site_url('payroll/get_status_cuti'); ?>" label="LIST STATUS CUTI" attr-table="status_cuti" attr-target="list_sts_cuti">
                                                    <i class="fa fa-chevron-down"></i>
                                                </button>
                                            </span>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-sm-2 col-md-2 col-lg-2 col-xs-2">
                                    <div class="form-group">
                                        <label>&nbsp;</label>
                                        <button id="btn-cek-saldo" type="button" class="btn btn-warning btn-sm">Cek Saldo Cuti. </button>
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-sm-3 col-md-3 col-lg-3 col-xs-3">
                                    <div class="form-group">
                                        <label>Tgl Mulai</label>
                                        <input id="tgl_awal" name="tgl_awal" class="form-control datetime" value="<?php if(isset($tgl_awal)){ echo $tgl_awal; }else{ echo date('d/m/Y'); }?>" <?php echo $disabled; ?>/>
                                    </div>
                                </div>
                                <div class="col-sm-3 col-md-3 col-lg-3 col-xs-3">
                                    <div class="form-group">
                                        <label>Tgl Akhir</label>
                                        <input id="tgl_akhir" name="tgl_akhir" class="form-control datetime" value="<?php if(isset($tgl_akhir)){ echo $tgl_akhir; }else{ echo date('d/m/Y'); }?>" <?php echo $disabled; ?>/>
                                    </div>
                                </div>
                                <div class="col-sm-3 col-md-3 col-lg-3 col-xs-3">
                                    <div class="form-group">
                                        <label>Jumlah</label>
                                        <input <?php echo $disabled; ?> id="jumlah_hari" name="jumlah_hari" class="form-control number-container" value="<?php if(isset($jumlah_hari)){ echo $jumlah_hari; }else{ echo '1'; }?>"/>
                                    </div>
                                </div>
                            </div>
                            <div class="separator">&nbsp;</div>
                        </div>
                        <div class="separator">&nbsp;</div>
                        <div class="col-sm-12 col-md-12 col-lg-12 col-xs-12" style="margin-left:15px;"></div>
                    </div>
                    

                    <!--MID COL-->
                    <div class="col-sm-12 col-md-12 col-lg-12 col-xs-12">
                        <div class="separator">&nbsp;</div>
                        <div class="row">
                            <div class="col-sm-2 col-md-3 col-lg-2 col-xs-2">
                                <div class="form-group">
                                    <label>NPK Atasan</label>
                                    <div class="input-group custom-search-form">
                                        <input class="form-control" id="kode_npk2" name="kode_npk2" readonly="readonly" value="<?php if(isset($kode_npk2)){ echo $kode_npk2; } ?>">
                                        <span class="input-group-btn">
                                            <button <?php echo $disabled; ?> id="btn-npk2" class="btn btn-default btn-modal" type="button" url="<?php echo site_url('payroll/get_biodata_short'); ?>" label="LIST NPK" attr-required="#kode_pt" attr-coloumn="kode_pt" attr-table="no_npk#nama" attr-target="list_npk2">
                                                <i class="fa fa-chevron-down"></i>
                                            </button>
                                        </span>
                                    </div>
                                </div>
                            </div>
                            <div class="col-sm-10 col-md-9 col-lg-10 col-xs-10">
                                <div class="form-group">
                                    <label>&nbsp;</label>
                                    <input class="form-control" id="nama_npk2" name="nama_npk2" value="<?php if(isset($nama2)){ echo $nama2; }?>" readonly="readonly">
                                </div>
                            </div>
                        </div>
                        <div class="separator">&nbsp;</div>
                    </div>

                    <!--TOP LEFT COL-->
                    <div class="col-sm-6 col-md-6 col-lg-6 col-xs-6">
                        <div class="row">
                            <div class="col-sm-9 col-md-7 col-lg-9 col-xs-9">
                                <label>Nomor Surat.</label>
                                <input id="kode_surat" name="kode_surat" class="form-control" readonly="readonly" value="<?php if(isset($no_transaksi)){ echo $no_transaksi; } ?>" >
                            </div>
                            <div class="col-sm-2 col-md-2 col-lg-2 col-xs-2">
                                <label>&nbsp;</label>
                                <button id="btn-proses" type="button" class="btn btn-success btn-sm" <?php if(isset($no_transaksi)){ echo 'disabled="disabled"'; } ?>>Proses No Surat. </button>
                            </div>
                        </div>
                        <div class="separator">&nbsp;</div>
                    </div>
                    <!--BOTTOM COL-->
                    <div class="col-sm-12 col-md-12 col-lg-12 col-xs-12">
                        <div class="separator">&nbsp;</div>
                        <div class="row">
                            <div class="col-sm-12 col-md-12 col-lg-12 col-xs-12">
                                <label>Untuk Keperluan</label>
                                <textarea <?php echo $disabled; ?> name="keterangan" class="form-control n_need" rows="4" style="resize: none;height:104px;"><?php if(isset($keterangan)){ echo $keterangan; } ?></textarea>
                            </div>
                        </div>
                        <div class="separator">&nbsp;</div>
                        <div class="separator">&nbsp;</div>
                    </div>

                </div>
            </div>
            <div class="row">&nbsp;</div>
            <div class="row lower-container">
             <div class="col-sm-2 col-md-4 col-lg-2 col-xs-2">
                    <div class="form-group">
                        <label>Diketahui,</label>
                        <div class="input-group custom-search-form">
                            <input <?php echo $disabled; ?> class="form-control" id="kode_npk3" name="npk_setuju" placeholder="NPK" value="<?php if(isset($npk_setuju)){ echo $npk_setuju; } ?>">
                            <span class="input-group-btn">
                                <button <?php echo $disabled; ?> id="btn-npk1" class="btn btn-default btn-modal" type="button" url="<?php echo site_url('payroll/get_biodata_short'); ?>" label="LIST NPK" attr-required="#input-site-id" attr-coloumn="input-site-id" attr-table="no_npk#nama#nama_jabatan" attr-target="list_npk3" attr-param="util_auth=1">
                                    <i class="fa fa-chevron-down"></i>
                                </button>
                            </span>
                        </div>
                        <div class="form-group">
                            <label>&nbsp;</label>
                            <input class="form-control" id="nama_npk3" name="nama_setuju" value="<?php if(isset($nama_setuju)){ echo $nama_setuju; }?>" placeholder="Nama" readonly="readonly">
                        </div>
                    </div>
                </div>

        </div>
            <div class="row">&nbsp;</div>
            <div class="row button-container">
                <div class="col-sm-9 col-md-8 col-lg-9 col-xs-9" style="margin-left:-20px;">
                    <button id='btn-print1' type="button" class="btn btn-primary btn-sm" attr-url="<?php echo site_url("payroll/cetak_cuti_karyawan"); ?>" attr-coloumn="kode_pt#kode_surat" modul="report#1" style="margin-left:20px;" data-toggle="tooltip" data-placement="top" title="Cetak ke layar">
                        <p class="fa fa-file-text" style="margin:0 0 0 0px;"></p>
                    </button>
                    <button id="btn-new" type="button" class="btn btn-primary btn-sm" url="<?php echo site_url('payroll/trans_cuti_karyawan'); ?>" data-toggle="tooltip" data-placement="top" title="Transaksi baru">
                        <p class="fa fa-pencil" style="margin:0 0 0px;"></p>
                    </button>
                    <button <?php echo $disabled; ?> id="btn-delete" type="button" class="btn btn-danger btn-sm" data-toggle="tooltip" data-placement="top" title="Hapus transaksi" attr-data="#kode_pt,#kode_surat,#kode_npk1,#sts_cuti" url="<?php echo site_url('payroll/trans_cuti_karyawan'); ?>">
                        <p class="fa fa-trash-o" style="margin:0 0 0px;"></p>
                    </button>
                    <button <?php echo $disabled; ?> id="btn-save" toogle="disable" type="button" class="btn btn-primary btn-sm" data-toggle="tooltip" data-placement="top" title="Simpan Semua" attr-coloumn="kode_pt#kode_surat">
                        <p class="fa fa-save" style="margin:0 0 0px;"></p>
                    </button>
                </div>
                <div class="col-sm-3 col-md-4 col-lg-3 col-xs-3">
                    <button id="btn-batal" role="long" type="button" class="btn btn-warning btn-sm" style="background-color:#C26304;" attr-coloumn="kode_pt" attr-data="#kode_pt,#kode_surat,#kode_npk1,#sts_cuti">Batal Simpan</button>
                </div>
            </div>
    </form>         
    </div>
</div>

<!-- Modal -->
<div class="modal fade" id="global-modal" tabindex="-1" role="dialog" aria-labelledby="global-modal-label" aria-hidden="true">
    <div id="o-width" class="modal-dialog" style="width:680px;">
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