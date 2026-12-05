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
    var list = new Array();

    $(document).on('click', '#global-sel-id tr' ,function() {
        var row = $(this).find('td').map(function() {
           return $(this).text();
        }).get();

        var modal = $('#global-sel-id').attr('modal');
        if (modal == 'site_list') {
            if (typeof row[3] !== "undefined") {
               if (typeof check_detail !== 'undefined' && $.isFunction(check_detail)) {
                    var result = check_detail();
                    if (result == false) {
                        return false;
                    };
                }
                $('#kode_pt').val($.trim(row[0]));
                get_site_name('<?php echo site_url("accounting/get_accounting_pt_name"); ?>',$.trim(row[0]),$.trim(row[1]));
                $('#global-modal').modal('hide');

                check_exist(function(ret) {
                    if (ret == false) {
                        jAlert('Data sudah pernah di input harap check di list','Warning');
                        $('#kode_pt').val('');
                        $('#nama_pt').val('');
                        return false;
                    }
                });
            }
        }else if(modal == 'list_kelompok'){
            if (typeof row[1] !== "undefined") {
                if (typeof check_detail !== 'undefined' && $.isFunction(check_detail)) {
                    var result = check_detail();
                    if (result == false) {
                        return false;
                    };
                }
                var index = modal.replace('list_kelompok','');

                $('#kode_departemen').val($.trim(row[0]));
                $('#nama_departemen').val($.trim(row[1]));
                $('#global-modal').modal('hide');

                check_exist(function(ret) {
                    if (ret == false) {
                        jAlert('Data sudah pernah di input harap check di list','Warning');
                        $('#kode_departemen').val('');
                        $('#nama_departemen').val('');
                        return false;
                    }
                });
            }
        }else if (modal.indexOf('list_npk') >= 0) {
            if (typeof row[0] !== "undefined") {
                if (typeof check_detail !== 'undefined' && $.isFunction(check_detail)) {
                    var result = check_detail();
                    if (result == false) {
                        return false;
                    };
                }
                var index = modal.replace('list_npk','');
                $('#kode_npk'+index).val($.trim(row[0]));
                $('#nama_npk'+index).val($.trim(row[1]));
                $('#global-modal').modal('hide');

                if (index == '1') {
                    check_exist(function(ret) {
                        if (ret == false) {
                            jAlert('Data sudah pernah di input harap check di list','Warning');
                            $('#kode_npk1').val('');
                            $('#nama_npk1').val('');
                            return false;
                        }
                    });
                }
            }
        }else if (modal.indexOf('list_ojt') >= 0) {
            if (typeof row[0] !== "undefined") {
                var index = modal.replace('list_ojt','');
                var list = new Array();

                $("input[id^='kode_ojt']").each(function() {
                    var param = $(this).val()+'#'+$(this).closest('tr').find("input[id^='tgl_ojt']").val();
                    list.push(param);
                });

                var position = $('#tgl_ojt'+index).val();
                if(jQuery.inArray($.trim(row[0])+'#'+position,list) != -1){
                    jAlert('KODE OJT SUDAH DIPAKAI!','Warning');
                    return false;
                }

                $('#kode_ojt'+index).val($.trim(row[0])).change();;
                $('#nama_ojt'+index).val($.trim(row[1])).change();;
                $('#global-modal').modal('hide');
            }
        }
    });



    $("#tgl_awal").on("focusin", function() {
        var tgl_awal = $(this).val();
        console.log( "You just clicked this for the first time!" );
        
        $(this).change(function() {
            var len = $('#table-body').length;
            var $nonempty = $('#table-body tr:first').find('.primary-key').filter(function() {
                return this.value != ''
            });

            if (len > 1 || ($nonempty.val() != "" && $nonempty.val() != '-')) {
                jAlert("HAPUS DETAIL TERLEBIH DAHULU","Warning");
                $(this).val(tgl_awal);
                return false;
            }

            check_exist(function(ret) {
                if (ret == false) {
                    jAlert('Data sudah pernah di input harap check di list','Warning');
                    $(this).val(tgl_awal);
                    return false;
                }
            });
        });
    });
    

    $("#tgl_akhir").on("focusin", function() {
        var tgl_akhir = $(this).val();
        console.log( "You just clicked this for the first time!" );
        
        $(this).change(function() {
            var len = $('#table-body').length;
            var $nonempty = $('#table-body tr:first').find('.primary-key').filter(function() {
                return this.value != ''
            });

            if (len > 1 || ($nonempty.val() != "" && $nonempty.val() != '-')) {
                jAlert("HAPUS DETAIL TERLEBIH DAHULU","Warning");
                $(this).val(tgl_akhir);
                return false;
            }

            check_exist(function(ret) {
                if (ret == false) {
                    jAlert('Data sudah pernah di input harap check di list','Warning');
                    $(this).val(tgl_awal);
                    return false;
                }
            });
        });
    });

    $(document).on('change','input[id^="tgl_ojt"]' ,function() {
        
        var index = $(this).attr('id').replace('tgl_ojt','');
        var position = $('#kode_ojt'+index).val();

        if(jQuery.inArray(position+'#'+$(this).val(),list) != -1){
            jAlert('KODE OJT SUDAH DIPAKAI!','Warning');
            $(this).val('');
            return false;
        }
    }).on('focusin','input[id^="tgl_ojt"]' ,function() {

         $("input[id^='kode_ojt']").each(function() {
            var param = $(this).val()+'#'+$(this).closest('tr').find("input[id^='tgl_ojt']").val();
            list.push(param);
        });
    });

    $(document).on('change','input[id^="nilai_ojt"]' ,function() {
        var value = $(this).val();
        if (value < 0 || value > 10) {
            jAlert('Masukan nilai antara 0 s/d 10','Warning');
            $(this).val('0');
            return false;
        }else if(IsNumeric(value) == false){
            jAlert('Input harus angka','Warning');
            $(this).val('0');
            return false;
        }else{
            var index = $(this).attr('id').replace('nilai_ojt','');
            if (value < 5) {
                $('#status_nilai'+index).val('SK');
            }else if(value >= 5 && value < 7){
                $('#status_nilai'+index).val('K');
            }else if(value >= 7 && value < 9){
                $('#status_nilai'+index).val('B');
            }else{
                $('#status_nilai'+index).val('SB');
            }
        }
    })

//end//
});

// tooltip demo
function check_detail(){
    var toReturn;

    var len = $('#table-body').length;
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

    var _data = ['<?php echo date('d/m/Y'); ?>','-','-','0','SK','1'];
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
    var _data = ['<?php echo date('d/m/Y'); ?>','-','-','0','SK','1'];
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
    $('.form-submit :input').not('#btn-pt,#btn-npk,#btn-departemen,#tgl_awal,#tgl_akhir').removeAttr('disabled');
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
                +'<input id="'+chk_id+'" type="checkbox"/>'
                +'<div id="flag'+index+'" value="'+data[5]+'" class="flag"></div>'
            +'</td>'
            +'<td>' 
                +'<button id="btn-sync'+index+'" type="button" class="btn btn-sync btn-sm" attr-coloumn="kode_pt#kode_npk1#kode_npk2#kode_departemen#tgl_awal#tgl_akhir" attr-data="#head-modul :input">'
                    +'<p id="'+icon1+'" class="fa  fa-rotate-right" style="margin:0 0 0px;"></p>'
                    +'<p id="'+icon2+'" class="fa  fa-refresh" style="margin:0 0 0px;display:none;" ></p>'
                +'</button>'
            +'</td>'
            +'<td>'
                +'<input id="tgl_ojt'+index+'" name="tgl_ojt[]" class="form-control datetime primary-key" style="width:120px;" value="'+data[0]+'">'
                +'<input id="kode_hiddena'+index+'" name="kode_hiddena[]" class="hidden-key form-control" value="'+data[0]+'" style="display:none;">'
            +'</td>'
            +'<td>'
                +'<div class="input-group custom-search-form">'
                    +'<input readonly id="kode_ojt'+index+'" name="kode_ojt[]" class="form-control primary-key centering" style="width:120px;"  value="'+data[1]+'">'
                    +'<input id="kode_hiddenb'+index+'" name="kode_hiddenb[]" class="hidden-key form-control" value="'+data[1]+'" style="display:none;">'
                    +'<span class="input-group-btn">'
                        +'<button id="btn-ojt'+index+'" class="btn btn-default btn-modal button-disabled" type="button" url="<?php echo site_url('payroll/list_ojt_mentoring'); ?>" label="List OJT"  attr-required="#kode_departemen" attr-coloumn="kode_departemen"  attr-table="kode_ojt#nama_ojt" attr-target="list_ojt'+index+'">'
                                +'<i class="fa fa-chevron-down"></i>'
                        +'</button>'
                    +'</span>'
                +'</div>' 
            +'</td>'
            +'<td><input readonly id="nama_ojt'+index+'" name="nama_ojt[]" class="form-control" type="text" style="width:420px;" value="'+data[2]+'"/></td>'
            +'<td><input id="nilai_ojt'+index+'" name="nilai_ojt[]" class="form-control number-field" type="text" style="width:120px;" value="'+data[3]+'"/></td>'
            +'<td><input readonly id="status_nilai'+index+'" name="status_nilai[]" class="form-control number-field" type="text" style="width:120px;" value="'+data[4]+'"/></td>'
        +'</tr>');
    reload_datetime();
}

function check_exist(callback,ret) {
    var kode_pt = $('#kode_pt').val();
    var kode_npk = $('#kode_npk1').val();
    var kode_departemen = $('#kode_departemen').val();
    var tgl_awal = $('#tgl_awal').val();
    var tgl_akhir = $('#tgl_akhir').val();
    var url = '<?php echo site_url("payroll/list_ojt_karyawan"); ?>';
    var param = $.param({ 'kode_pt' : kode_pt, 'kode_npk' : kode_npk, 'kode_departemen' : kode_departemen, 'tgl_awal' : tgl_awal, 'tgl_akhir' : tgl_akhir });
    var toReturn = '';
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
                callback(false);
            }else{
                callback(true);
            }
        }
    });
}



</script>
<h1 class="page-header">OJT Mentoring</h1>
<h5><a href="<?php echo site_url('payroll');?>">Payroll</a> / OJT Mentoring</h5>
<div class="panel panel-default">
    <div class="panel-heading header-container">
        <div class="row">
            <div class="col-sm-12 col-md-12 col-lg-12 col-xs-12">
                <div class="form-inline">
                    <center>
                        <label style="font-size:24px;" class="header-label">OJT Karyawan</label>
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
        <form role="form" method="POST" action="<?php echo site_url('payroll/proses_ojt_karyawan'); ?>"  method="POST" class="form-submit" name="" sync="sync">
            <!--##-->
            <div id="top-modul">
                <input id="modul" value="trans" style="display:none;"/>
                <input id="h_flag" value="<?php if(isset($h_flag)){ echo $h_flag; }else{ echo '1'; }?>" style="display:none;"/>
                <input id="method" name="method" value="insert:all" style="display:none;"/>
                <input id="u_delete" style="display:none;" value="<?php echo site_url("payroll/trans_payroll_order"); ?>">
                <input id="user" style="display:none;" value="<?php echo $this->session->userdata['logged_in']['iduser']; ?>">
                <input id="month" style="display:none;" value="<?php echo date("m"); ?>">
                <input id="year" style="display:none;" value="<?php echo  date("Y"); ?>">
            </div>
            <!--##--> 
            <div class="row-fluid">
                 <div id="head-modul">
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
                                <div class="form-group">
                                    <label>NPK</label>
                                    <div class="input-group custom-search-form">
                                        <input class="form-control" id="kode_npk1" name="kode_npk1" value="<?php if(isset($kode_npk1)){ echo $kode_npk1; } ?>" readonly="readonly">
                                        <span class="input-group-btn">
                                            <button <?php echo $disabled; ?> id="btn-npk" class="btn btn-default btn-modal" type="button" url="<?php echo site_url('payroll/get_biodata_short'); ?>" label="LIST NPK" attr-required="#kode_pt" attr-coloumn="kode_pt" attr-table="no_npk#nama" attr-target="list_npk1" attr-param="">
                                                <i class="fa fa-chevron-down"></i>
                                            </button>
                                        </span>
                                    </div>
                                </div>
                            </div>
                            <div class="col-sm-10 col-md-9 col-lg-9 col-xs-9">
                                <label>&nbsp;</label>
                                <div class="form-group">
                                    <input class="form-control n_need" readonly="readonly" id="nama_npk1" value="<?php if(isset($nama_npk1)){ echo $nama_npk1; } ?>">
                                </div>
                            </div>
                        </div>
                        <div class="separator">&nbsp;</div>
                        <div class="row">
                            <div class="col-sm-3 col-md-3 col-lg-2 col-xs-2">
                                <label>Tahun</label>
                                <input id="tgl_awal" name="tgl_awal" class="form-control datetime" value="<?php if(isset($tgl_awal)){ echo $tgl_awal; }else{ echo date('d/m/Y'); }?>" <?php echo $disabled; ?>/>
                            </div>
                            <div class="col-sm-1 col-md-2 col-lg-1 col-xs-1" style="padding-top:25px;">
                                <label>&nbsp;</label>
                                <label>s.d</label>
                            </div>
                            <div class="col-sm-3 col-md-3 col-lg-2 col-xs-2">
                                <label>&nbsp;</label>
                                <input id="tgl_akhir" name="tgl_akhir" class="form-control datetime" value="<?php if(isset($tgl_akhir)){ echo $tgl_akhir; }else{ echo date('d/m/Y'); }?>" <?php echo $disabled; ?>/>
                            </div>
                        </div>
                    </div>
                    <!--RIGHT COL-->
                    <div class="col-sm-6 col-md-6 col-lg-6 col-xs-6">
                        <div class="row">
                            <div class="col-sm-2 col-md-3 col-lg-3 col-xs-3">
                                <div class="form-group">
                                    <label>Kode OJT</label>
                                    <div id="div_4">
                                        <div class="input-group custom-search-form">
                                            <input class="form-control" id="kode_departemen" name="kode_departemen"  readonly="readonly" value="<?php if(isset($kode_departemen)){ echo $kode_departemen; } ?>">
                                            <span class="input-group-btn">
                                                <button id="btn-departemen" class="btn btn-default btn-modal button-disabled" type="button" url="<?php echo site_url('payroll/list_kelompok_organisasi'); ?>" label="List Departemen"  attr-table="kode_organisasi#nama_organisasi" attr-target="list_kelompok" attr-param="kelompok_organisasi=3">
                                                        <i class="fa fa-chevron-down"></i>
                                                </button>
                                            </span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-sm-10 col-md-9 col-lg-9 col-xs-9">
                                <label>&nbsp;</label>
                                <div class="form-group">
                                    <input class="form-control n_need" readonly="readonly" id="nama_departemen" value="<?php if(isset($nama_departemen)){ echo $nama_departemen; } ?>">
                                </div>
                            </div>
                        </div>
                        <div class="separator">&nbsp;</div>
                        <div class="row">
                            <div class="col-sm-2 col-md-3 col-lg-3 col-xs-3">
                                <div class="form-group">
                                    <label>Penilai</label>
                                    <div class="input-group custom-search-form">
                                        <input class="form-control" id="kode_npk2" name="kode_npk2" value="<?php if(isset($kode_npk2)){ echo $kode_npk2; } ?>" readonly="readonly">
                                        <span class="input-group-btn">
                                            <button <?php echo $disabled; ?> id="btn-npk" class="btn btn-default btn-modal" type="button" url="<?php echo site_url('payroll/get_biodata_short'); ?>" label="LIST NPK" attr-required="#kode_pt" attr-coloumn="kode_pt" attr-table="no_npk#nama" attr-target="list_npk2" attr-param="">
                                                <i class="fa fa-chevron-down"></i>
                                            </button>
                                        </span>
                                    </div>
                                </div>
                            </div>
                            <div class="col-sm-10 col-md-9 col-lg-9 col-xs-9">
                                <label>&nbsp;</label>
                                <div class="form-group">
                                    <input class="form-control n_need" readonly="readonly" id="nama_npk2" value="<?php if(isset($nama_npk2)){ echo $nama_npk2; } ?>">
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
                            <th style="width:10px;">
                                <input type="checkbox" id="check-all"/>
                            </th>
                            <th></th>
                            <th><center>Tanggal</center></th>
                            <th>Kode</th>
                            <th>Nama OJT Mentoring</th>
                            <th>Nilai</th>
                            <th>&nbsp;</th>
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
                                <input id="chk-box<?php echo $key; ?>" type="checkbox"/>
                                <div id="flag<?php echo $key; ?>" value="<?php echo $value->flag; ?>" class="flag"></div>
                            </td>
                            <td> 
                                <button  <?php echo $disabled; ?> id="btn-sync<?php echo $key; ?>" type="button" class="btn btn-sync btn-sm" attr-coloumn="kode_pt#kode_npk1#kode_npk2#kode_departemen#tgl_awal#tgl_akhir" attr-data="#head-modul :input" <?php echo $c; ?>>
                                    <p id="sync<?php echo $key; ?>" class="fa  fa-rotate-right" style="margin:0 0 0px;<?php echo $f1; ?>"></p>
                                    <p id="de-sync<?php echo $key; ?>" class="fa  fa-refresh" style="margin:0 0 0px;<?php echo $f2; ?>" ></p>
                                </button>
                            </td>
                            <td>
                                <input <?php echo $disabled; ?> id="tgl_ojt<?php echo $key; ?>" name="tgl_ojt[]" class="form-control primary-key datetime" style="width:120px;" value="<?php if(isset($value->tgl_ojt)){ echo $value->tgl_ojt; } ?>">
                                <input id="kode_hiddena<?php echo $key; ?>" name="kode_hiddena[]" class="hidden-key form-control" value="<?php if(isset($value->tgl_ojt)){ echo $value->tgl_ojt; } ?>" style="display:none;">
                            </td>
                            <td> 
                                <div class="input-group custom-search-form">
                                    <input readonly <?php echo $disabled; ?> id="kode_ojt<?php echo $key; ?>" name="kode_ojt[]" class="form-control primary-key centering" style="width:120px;"  value="<?php if(isset($value->kode_ojt)){ echo $value->kode_ojt; }else{ echo '-'; } ?>">
                                    <input id="kode_hiddenb<?php echo $key; ?>" name="kode_hiddenb[]" class="hidden-key form-control" value="<?php if(isset($value->kode_ojt)){ echo $value->kode_ojt; } ?>" style="display:none;">
                                    <span class="input-group-btn">
                                        <button <?php echo $disabled; ?> id="btn-ojt<?php echo $key; ?>" class="btn btn-default btn-modal button-disabled" type="button" url="<?php echo site_url('payroll/list_ojt_mentoring'); ?>" label="List OJT"  attr-required="#kode_departemen" attr-coloumn="kode_departemen"  attr-table="kode_ojt#nama_ojt" attr-target="list_ojt<?php echo $key; ?>">
                                                <i class="fa fa-chevron-down"></i>
                                        </button>
                                    </span>
                                </div>
                               

                            </td>
                            <td><input readonly <?php echo $disabled; ?> id="nama_ojt<?php echo $key; ?>" name="nama_ojt[]" class="form-control" type="text" style="width:420px;" value="<?php if(isset($value->nama_ojt)){ echo $value->nama_ojt; }else{ echo '-'; } ?>"/></td>
                            <td><input <?php echo $disabled; ?> id="nilai_ojt<?php echo $key; ?>" name="nilai_ojt[]" class="form-control number-field" type="text" style="width:120px;" value="<?php if(isset($value->nilai_ojt)){ echo $value->nilai_ojt; }else{ echo '0'; } ?>"/></td>
                            <td><input readonly id="status_nilai<?php echo $key; ?>" name="status_nilai[]" class="form-control number-field" type="text" style="width:120px;" value="<?php if(isset($value->nama_nilai)){ echo $value->nama_nilai; }else{ echo '0'; } ?>"/></td>
                        </tr>   
                        <?php } ?>
                        <?php }else{ ?>
                        <tr index="0">
                            <td>
                                <input id="chk-box0" type="checkbox"/>
                                <div id="flag0" value="1" class="flag"></div>
                            </td>
                            <td> 
                                <button id="btn-sync0" type="button" class="btn btn-sync btn-sm" attr-coloumn="kode_pt#kode_npk1#kode_npk2#kode_departemen#tgl_awal#tgl_akhir" attr-data="#head-modul :input">
                                    <p id="sync0" class="fa  fa-rotate-right" style="margin:0 0 0px;"></p>
                                    <p id="de-sync0" class="fa  fa-refresh" style="margin:0 0 0px;display:none;" ></p>
                                </button>
                            </td>
                            <td>
                                <input id="tgl_ojt0" name="tgl_ojt[]" class="form-control datetime primary-key" style="width:120px;">
                                <input id="kode_hiddena0" name="kode_hiddena[]" class="hidden-key form-control" style="display:none;">
                            </td>
                            <td>
                                <div class="input-group custom-search-form">
                                    <input readonly id="kode_ojt0" name="kode_ojt[]" class="form-control primary-key centering" style="width:120px;"  value="-">
                                    <input id="kode_hiddenb0" name="kode_hiddenb[]" class="hidden-key form-control" value="-" style="display:none;">
                                    <span class="input-group-btn">
                                        <button id="btn-ojt0" class="btn btn-default btn-modal button-disabled" type="button" url="<?php echo site_url('payroll/list_ojt_mentoring'); ?>" label="List OJT"  attr-required="#kode_departemen" attr-coloumn="kode_departemen"  attr-table="kode_ojt#nama_ojt" attr-target="list_ojt0">
                                                <i class="fa fa-chevron-down"></i>
                                        </button>
                                    </span>
                                </div>
                            </td>
                            <td><input readonly id="nama_ojt0" name="nama_ojt[]" class="form-control" type="text" style="width:420px;" value="-"/></td>
                            <td><input id="nilai_ojt0" name="nilai_ojt[]" class="form-control number-field" type="text" style="width:120px;" value="0"/></td>
                            <td><input readonly id="status_nilai0" name="status_nilai[]" class="form-control number-field" type="text" style="width:120px;" value="SK"/></td>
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
        <div class="row button-container">
            <div class="col-sm-9 col-md-9 col-lg-9 col-xs-9">
                <button <?php echo $disabled; ?> id="btn-add-row" type="button" class="btn btn-primary btn-sm" data-toggle="tooltip" data-placement="top" title="Tambah Baris">
                    <p class="fa fa-plus" style="margin:0 0 0px;"></p>
                </button>
                <button id='btn-print1' type="button" class="btn btn-primary btn-sm" attr-url="<?php echo site_url("payroll/cetak_ojt_karyawan"); ?>" attr-coloumn="#kode_pt#kode_npk1#kode_departemen#tgl_awal#tgl_akhir" modul="report#1" style="margin-left:20px;" data-toggle="tooltip" data-placement="top" title="Cetak ke layar">
                    <p class="fa fa-file-text" style="margin:0 0 0px;"></p>
                </button>
                <button id="btn-new" type="button" class="btn btn-primary btn-sm" url="<?php echo site_url('payroll/trans_ojt_karyawan'); ?>" data-toggle="tooltip" data-placement="top" title="Transaksi Baru">
                    <p class="fa fa-pencil" style="margin:0 0 0px;"></p>
                </button>
                <button <?php echo $disabled; ?> id="btn-delete" type="button" class="btn btn-danger btn-sm" data-toggle="tooltip" data-placement="top" title="Hapus transaksi" attr-data="#kode_pt,#kode_npk1,#kode_departemen,#tgl_awal,#tgl_akhir">
                    <p class="fa fa-trash-o" style="margin:0 0 0px;"></p>
                </button>
                <button <?php echo $disabled; ?> id="btn-save" toogle="disable" type="button" class="btn btn-primary btn-sm" data-toggle="tooltip" data-placement="top" title="Simpan Semua" attr-coloumn="kode_pt">
                    <p class="fa fa-save" style="margin:0 0 0px;"></p>
                </button>
            </div>
            <div class="col-sm-3 col-md-3 col-lg-3 col-xs-3">
                <button <?php echo $disabled; ?> id="btn-hapus" role="long" type="button" class="btn btn-danger btn-sm" style="background-color:#dd4b39;" attr-coloumn="kode_pt" attr-data="#kode_pt,#kode_npk1,#kode_departemen,#tgl_awal,#tgl_akhir">Hapus Detail </button>
                <button id="btn-batal" role="long" type="button" class="btn btn-warning btn-sm" style="background-color:#C26304;" attr-coloumn="kode_pt" attr-data="#kode_pt,#kode_npk1,#kode_departemen,#tgl_awal,#tgl_akhir">Batal Simpan</button>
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