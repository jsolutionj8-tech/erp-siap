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

    load_masking();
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

                var kode_npk1 = $('#kode_npk1').val('');
                var nama_npk1 = $('#nama_npk1').val('');
                var kode_npk2 = $('#kode_npk2').val('');
                var nama_npk2 = $('#nama_npk2').val('');
                var kode_departemen = $('#kode_departemen').val('');
                var nama_departemen = $('#nama_departemen').val('');

                reset_data();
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

                if (index == '1') {

                    $('#kode_departemen').val($.trim(row[5]));
                    $('#nama_departemen').val($.trim(row[4]));  
                    $('#kode_jabatan').val($.trim(row[2]));
                    $('#nama_jabatan').val($.trim(row[3]));

                    var kode_pt = $('#kode_pt').val();
                    var kode_departemen = $('#kode_departemen').val();
                    var tgl_pk = $('#tgl_pk').val();
                    var bulan = $('#bulan').val();
                    var tahun = $('#tahun').val();

                    if (kode_pt.length != 0 && kode_departemen.length != 0 && tgl_pk.length != 0 && bulan.length != 0  && tahun.length != 0) {
                        load_data();
                    }
                }
                
                $('#global-modal').modal('hide');
            }
        }else if (modal.indexOf('list_pk') >= 0) {
            if (typeof row[0] !== "undefined") {
                var index = modal.replace('list_pk','');
                var list = new Array();

                $("input[id^='kode_pk']").each(function() {
                    var param = $(this).val();
                    list.push(param);
                });

                if(jQuery.inArray($.trim(row[0]),list) != -1){
                    jAlert('KODE PK SUDAH DIPAKAI!','Warning');
                    return false;
                }

                $('#kode_pk'+index).val($.trim(row[0])).change();;
                $('#nama_pk'+index).val($.trim(row[1])).change();;
                $('#global-modal').modal('hide');
            }
        }else if (modal == 'bulan_list') {
            if (typeof row[0] !== "undefined") {
               if (typeof check_detail !== 'undefined' && $.isFunction(check_detail)) {
                    var result = check_detail();
                    if (result == false) {
                        return false;
                    };
                }
                $('#bulan').val($.trim(row[0]));
                $('#global-modal').modal('hide');

                var kode_pt = $('#kode_pt').val();
                var kode_npk1 = $('#kode_npk1').val();
                var kode_departemen = $('#kode_departemen').val();
                var tgl_pk = $('#tgl_pk').val();
                var tahun = $('#tahun').val();

                if (kode_pt.length != 0  && kode_npk1.length != 0 && kode_departemen.length != 0 && tgl_pk.length != 0 &&  tahun.length != 0) {
                    load_data();
                }
            }
        }
    });



    $("#tgl_pk").on("focusin", function() {
        var tgl_pk = $(this).val();
        console.log( "You just clicked this for the first time!" );
        
        $(this).change(function() {
            var len = $('#table-body tr').length;
            var $nonempty = $('#table-body tr:first').find('.primary-key').filter(function() {
                return this.value != ''
            });

            if (len > 1 || ($nonempty.val() != "" && $nonempty.val() != '-')) {
                jAlert("HAPUS DETAIL TERLEBIH DAHULU","Warning");
                $(this).val(tgl_pk);
                return false;
            }


            var kode_pt = $('#kode_pt').val();
            var kode_npk1 = $('#kode_npk1').val();
            var kode_departemen = $('#kode_departemen').val();
            var bulan = $('#bulan').val();
            var tahun = $('#tahun').val();

            if (kode_pt.length != 0  && kode_npk1.length != 0 && kode_departemen.length != 0 && bulan.length != 0 &&  tahun.length != 0) {
                load_data();
            }
        });
    });

    $("#tahun").on("focusin", function() {
        var tahun = $(this).val();
        console.log( "You just clicked this for the first time!" );
        
        $(this).change(function() {
            var len = $('#table-body tr').length;
            var $nonempty = $('#table-body tr:first').find('.primary-key').filter(function() {
                return this.value != ''
            });

            if (len > 1 || ($nonempty.val() != "" && $nonempty.val() != '-')) {
                jAlert("HAPUS DETAIL TERLEBIH DAHULU","Warning");
                $(this).val(tgl_pk);
                return false;
            }


            var kode_pt = $('#kode_pt').val();
            var kode_npk1 = $('#kode_npk1').val();
            var kode_departemen = $('#kode_departemen').val();
            var bulan = $('#bulan').val();
            var tgl_pk = $('#tgl_pk').val();

            if (kode_pt.length != 0  && kode_npk1.length != 0 && kode_departemen.length != 0 && bulan.length != 0 &&  tgl_pk.length != 0) {
                load_data();
            }
        });
    });

    $(document).on('focusout', 'input[id^="nilai_pk"]' ,function() {
        var pembagi = $('#table-body tr').length;
        var value  = 0;

        var $empty = $(this).closest('tr').find('.primary-key').filter(function() {
            return this.value != ''
        });

        if (($empty.val() == "" || $empty.val() == '-')) {
            jAlert("Kode belum diisi","Warning");
            $(this).autoNumeric('set','0');
            return false;
        }

        $('#table-body tr').find('input[id^="nilai_pk"]').filter(function() {
            value += parseFloat($(this).autoNumeric('get'));
        });

        value = value/parseFloat(pembagi);
        $('#hasil1').autoNumeric('set',value);
    });

    $(document).on('click', '#btn-proses' ,function() {
        var param = $('.form-submit').serialize();
        var url = $(this).attr('url');

        $.ajax({ // ajax call starts
            type: 'POST',
            url: url, // JQuery loads serverside.php
            dataType: 'json', // Choosing a JSON datatype
            data: param,
            success: function(data) // Variable data contains the data we get from serverside
            { 
                var n = data.data.length;
                var nilai2 = "";
                if (n != 0) {
                    $.each(data.data, function(i,row){
                        nilai2 = row.kategori;
                    }); 
                    $('#hasil2').val(nilai2);
                }else{
                    jAlert('Kategori Nilai belum ada!','Warning');
                }      
            },error: function(XMLHttpRequest, textStatus, errorThrown) {
                jAlert("Error "+errorThrown,'WARNING');
                $(".backdrop").css("display","none");
                $(".modals").css("display","none");
            } 
        });    
    });

//end//
});

function load_masking(){
    $('input[id^="nilai_pk"]').autoNumeric('init', {aSep: '.', aDec: ','}); 
    $('input[id^="hasil1"]').autoNumeric('init', {aSep: '.', aDec: ','}); 
    $('input[id^="nilai_"]').autoNumeric('init', {aSep: '.', aDec: ','});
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

    var _data = ['-','-','0','1'];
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
    var _data = ['-','-','0','1'];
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
    var chk_id = 'chk-box'+index;
    var sync_id = "btn-sync"+index;
    var icon1 = "sync"+index;
    var icon2 = "de-sync"+index;

    $('#table-body').append('<tr index="'+index+'">'
            +'<td>'
                +'<input id="'+chk_id+'" type="checkbox"/>'
                +'<div id="flag'+index+'" value="'+data[3]+'" class="flag"></div>'
            +'</td>'
            +'<td>' 
                +'<button id="btn-sync'+index+'" type="button" class="btn btn-sync btn-sm" attr-coloumn="kode_pt#kode_npk1#kode_npk2#kode_departemen#tgl_pk#bulan#tahun" attr-data="#head-modul :input" is-lock="yes">'
                    +'<p id="'+icon1+'" class="fa  fa-rotate-right" style="margin:0 0 0px;"></p>'
                    +'<p id="'+icon2+'" class="fa  fa-refresh" style="margin:0 0 0px;display:none;" ></p>'
                +'</button>'
            +'</td>'
            +'<td>'
                +'<div class="input-group custom-search-form">'
                    +'<input readonly id="kode_pk'+index+'" name="kode_pk[]" class="form-control primary-key" style="width:120px;"  value="'+data[0]+'">'
                    +'<input id="kode_hidden'+index+'" name="kode_hidden[]" class="hidden-key form-control" value="'+data[0]+'" style="display:none;">'
                    +'<span class="input-group-btn">'
                        +'<button id="btn-pk'+index+'" class="btn btn-default btn-modal button-disabled" type="button" url="<?php echo site_url('payroll/list_penilaian_karya'); ?>" label="List PK"  attr-required="#kode_departemen,#tahun" attr-coloumn="kode_departemen#tahun"  attr-table="kode_penilaian#nama_penilaian"  attr-target="list_pk'+index+'">'
                                +'<i class="fa fa-chevron-down"></i>'
                        +'</button>'
                    +'</span>'
                +'</div>' 
            +'</td>'
            +'<td><input readonly id="nama_pk'+index+'" name="nama_pk[]" class="form-control type="text" style="width:420px;" value="'+data[1]+'"/></td>'
            +'<td><input id="nilai_pk'+index+'" name="nilai_pk[]" class="form-control" type="text" style="width:120px;text-align:right;" value="'+data[2]+'"/></td>'
        +'</tr>');
    reload_datetime();
    load_masking();
}

function load_data(){
    var kode_pt = $('#kode_pt').val();
    var kode_npk1 = $('#kode_npk1').val();
    var kode_departemen = $('#kode_departemen').val();
    var tgl_pk = $('#tgl_pk').val();
    var bulan = $('#bulan').val();
    var tahun = $('#tahun').val();

    var url = '<?php echo site_url("payroll/list_penilaian_karya_karyawan"); ?>';
    var param = $.param({ 'kode_pt' : kode_pt, 'kode_npk1' : kode_npk1, 'kode_departemen' : kode_departemen, 'tgl_pk' : tgl_pk, 'bulan' : bulan, 'tahun' : tahun });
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
                var kode_npk2 = "";
                var nama_npk2 = "";
                var hasil1 = "";
                var hasil2 = "";
                var kode_jabatan = "";
                $.each(data.data, function(i,row){
                    var _data = [row.kode_pk,
                                row.nama_penilaian,
                                row.nilai_pk,
                                row.flag];

                    kode_npk2 = row.no_penilai;
                    nama_npk2 = row.nama;
                    kode_jabatan = row.kode_jabatan;
                    hasil1 += parseFloat(row.hasil2);

                    append_table(i,_data);
                    update_lock('#btn-sync'+i,row.flag);
                }); 

                if (kode_npk2.length != 0) {
                    $('#kode_npk2').val(kode_npk2);
                    $('#nama_npk2').val(nama_npk2);
                    $('#kode_jabatan').val(kode_jabatan);
                    
                    //$('#btn-npk2').attr('disabled','disabled');
                }


                $('input[id^="nilai_pk"]').trigger("focusout");
                $('#btn-proses').trigger("click");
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
<h1 class="page-header">Penilaian Karyawan</h1>
<h5><a href="<?php echo site_url('payroll');?>">Payroll</a> / Penilaian Karyawan</h5>
<div class="panel panel-default">
    <div class="panel-heading header-container">
        <div class="row">
            <div class="col-sm-12 col-md-12 col-lg-12 col-xs-12">
                <div class="form-inline">
                    <center>
                        <label style="font-size:24px;" class="header-label">Penilaian Karyawan</label>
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
        <form role="form" method="POST" action="<?php echo site_url('payroll/proses_penilaian_karya_karyawan'); ?>"  method="POST" class="form-submit" name="" sync="sync">
            <!--##-->
            <div id="top-modul">
                <input id="modul" value="trans" style="display:none;"/>
                <input id="h_flag" value="<?php if(isset($h_flag)){ echo $h_flag; }else{ echo '1'; }?>" style="display:none;"/>
                <input id="method" name="method" value="insert:all" style="display:none;"/>
                <input id="u_delete" style="display:none;" value="<?php echo site_url("payroll/trans_penilaian_karya"); ?>">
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
                                <label>Tanggal</label>
                                <input id="tgl_pk" name="tgl_pk" class="form-control datetime" value="<?php if(isset($tgl_pk)){ echo $tgl_pk; }else{ echo date('d/m/Y'); }?>" <?php echo $disabled; ?>/>
                            </div>
                            <div class="col-sm-2 col-md-2 col-lg-3">
                                <div class="form-group">
                                    <label>Bulan</label>
                                    <div class="input-group custom-search-form">                               
                                        <input class="form-control centering" id="bulan" name="bulan" value="<?php if(isset($bulan)){ echo $bulan; }else{ echo date('m'); } ?>" readonly>
                                        <span class="input-group-btn">
                                            <button <?php echo $disabled; ?> id="btn-bulan" class="btn btn-default" type="button">
                                                <i class="fa fa-chevron-down"></i>
                                            </button>
                                        </span>
                                    </div>
                                </div>
                            </div>
                            <div class="col-sm-3 col-md-3 col-lg-2 col-xs-2">
                                <label>Tahun</label>
                                <input id="tahun" name="tahun" class="form-control centering" maxlength="4" value="<?php if(isset($tahun)){ echo $tahun; }else{ echo date('Y'); } ?>" <?php echo $disabled; ?>/>
                            </div>
                        </div>
                        <div class="separator">&nbsp;</div>
                        <div class="row">
                           <div class="col-sm-3 col-md-3 col-lg-3 col-xs-3">
                                <label>HASIL</label>
                                <input id="hasil1" name="hasil1" class="form-control" style="text-align:right;" value="<?php if(isset($hasil1)){ echo $hasil1; } else { echo '0'; }; ?>" readonly/>
                            </div>
                            <div class="col-sm-3 col-md-3 col-lg-3 col-xs-3">
                                <label>&nbsp;</label>
                                <input id="hasil2" name="hasil2" class="form-control" style="text-align:right;" value="<?php if(isset($hasil2)){ echo $hasil2; }; ?>" readonly/>
                            </div>
                            <div class="col-sm-3 col-md-3 col-lg-3 col-xs-3">
                                <label>&nbsp;</label>
                                <button id="btn-proses" type="button" class="form-control btn btn-success btn-sm" url="<?php echo site_url('payroll/proses_nilai'); ?>">Proses</button>
                            </div>
                        </div>
                    </div>
                    <!--RIGHT COL-->
                    <div class="col-sm-6 col-md-6 col-lg-6 col-xs-6">
                        <div class="separator">&nbsp;</div>
                        <div class="row">
                            <div class="col-sm-2 col-md-3 col-lg-3 col-xs-3">
                                <div class="form-group">
                                    <label>NPK</label>
                                    <div class="input-group custom-search-form">
                                        <input class="form-control" id="kode_npk1" name="kode_npk1" value="<?php if(isset($kode_npk1)){ echo $kode_npk1; } ?>" readonly="readonly">
                                        <span class="input-group-btn">
                                            <button <?php echo $disabled; ?> id="btn-npk" class="btn btn-default btn-modal" type="button" url="<?php echo site_url('payroll/get_biodata_short'); ?>" label="LIST NPK" attr-required="#kode_pt" attr-coloumn="kode_pt" attr-table="no_npk#nama#kode_departemen#nama_departemen#nama_jabatan#kode_jabatan" attr-hidden="#kode_departemen#nama_departemen#nama_jabatan#kode_jabatan" attr-target="list_npk1" attr-param="">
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
                            <div class="col-sm-2 col-md-3 col-lg-3 col-xs-3">
                                <div class="form-group">
                                    <label>Depertemen</label>
                                    <div class="input-group custom-search-form">
                                        <input class="form-control" id="kode_departemen" name="kode_departemen" value="<?php if(isset($kode_departemen)){ echo $kode_departemen; } ?>" readonly="readonly">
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
                        <div class="row">
                            <div class="col-sm-2 col-md-3 col-lg-3 col-xs-3">
                                <div class="form-group">
                                    <label>Jabatan</label>
                                    <div class="input-group custom-search-form">
                                        <input class="form-control" id="kode_jabatan" name="kode_jabatan" value="<?php if(isset($kode_jabatan)){ echo $kode_jabatan; } ?>" readonly>
                                    </div>
                                </div>
                            </div>
                            <div class="col-sm-10 col-md-9 col-lg-9 col-xs-9">
                                <label>&nbsp;</label>
                                <div class="form-group">
                                    <input class="form-control n_need" readonly="readonly" id="nama_jabatan" value="<?php if(isset($nama_jabatan)){ echo $nama_jabatan; } ?>">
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
                                            <button <?php echo $disabled; ?> id="btn-npk2" class="btn btn-default btn-modal" type="button" url="<?php echo site_url('payroll/get_biodata_short'); ?>" label="LIST NPK" attr-required="#kode_pt" attr-coloumn="kode_pt" attr-table="no_npk#nama" attr-target="list_npk2" attr-param="">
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
                    <div style="display:none;" class="col-sm-12 col-md-12 col-lg-12 col-xs-12">
                        <div class="row">
                            <div class="col-sm-1 col-md-1 col-lg-1 col-xs-1">
                                <label>&nbsp;</label>
                                <button type="button" class="form-control btn btn-success btn-sm" disabled style="text-align:left">Result :</button>
                            </div>
                            <div class="col-sm-1 col-md-1 col-lg-1 col-xs-1">
                                <label>&nbsp;</label>
                                <div class="form-group">
                                    <input class="form-control n_need" id="nilai_result" style="text-align:right" value="<?php if(isset($nilai_result)){ echo $nilai_result; }else{ echo '0'; } ?>">
                                </div>
                            </div>
                            <div class="col-sm-1 col-md-1 col-lg-1 col-xs-1">
                                <label>&nbsp;</label>
                                <button type="button" class="form-control btn btn-success btn-sm" disabled style="text-align:left">Proses :</button>
                            </div>
                            <div class="col-sm-1 col-md-1 col-lg-1 col-xs-1">
                                <label>&nbsp;</label>
                                <div class="form-group">
                                    <input readonly="readonly" class="form-control" id="nilai_proses" style="text-align:right" value="<?php if(isset($nilai_proses)){ echo $nilai_proses; }else{ echo '0'; } ?>">
                                </div>
                            </div>
                            <div class="col-sm-1 col-md-1 col-lg-1 col-xs-1">
                                <label>&nbsp;</label>
                                <button type="button" class="form-control btn btn-success btn-sm" disabled style="text-align:left">People Mgt :</button>
                            </div>
                            <div class="col-sm-1 col-md-1 col-lg-1 col-xs-1">
                                <label>&nbsp;</label>
                                <div class="form-group">
                                    <input readonly="readonly" class="form-control n_need" id="nilai_people" style="text-align:right" value="<?php if(isset($nilai_people)){ echo $nilai_people; }else{ echo '0'; } ?>">
                                </div>
                            </div>
                            <div class="col-sm-1 col-md-1 col-lg-1 col-xs-1">
                                <label>&nbsp;</label>
                                <button type="button" class="form-control btn btn-success btn-sm" disabled style="text-align:left">Hasil Akhir :</button>
                            </div>
                            <div class="col-sm-1 col-md-1 col-lg-1 col-xs-1">
                                <label>&nbsp;</label>
                                <div class="form-group">
                                    <input readonly="readonly" class="form-control n_need" id="nilai_akhir" style="text-align:right" value="<?php if(isset($nilai_akhir)){ echo $nilai_akhir; }else{ echo '0'; } ?>">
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
                            <th>Kode</th>
                            <th>Nama Penilaian Karya</th>
                            <th>Nilai</th>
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
                                <button  <?php echo $disabled; ?> id="btn-sync<?php echo $key; ?>" type="button" class="btn btn-sync btn-sm" attr-coloumn="kode_pt#kode_npk1#kode_npk2#kode_departemen#tgl_pk#bulan#tahun" attr-data="#head-modul :input" <?php echo $c; ?> is-lock="yes">
                                    <p id="sync<?php echo $key; ?>" class="fa  fa-rotate-right" style="margin:0 0 0px;<?php echo $f1; ?>"></p>
                                    <p id="de-sync<?php echo $key; ?>" class="fa  fa-refresh" style="margin:0 0 0px;<?php echo $f2; ?>" ></p>
                                </button>
                            </td>
                            <td> 
                                <div class="input-group custom-search-form">
                                    <input readonly <?php echo $disabled; ?> id="kode_pk<?php echo $key; ?>" name="kode_pk[]" class="form-control primary-key" style="width:120px;"  value="<?php if(isset($value->kode_pk)){ echo $value->kode_pk; }else{ echo '-'; } ?>">
                                    <input id="kode_hidden<?php echo $key; ?>" name="kode_hidden[]" class="hidden-key form-control" value="<?php if(isset($value->kode_pk)){ echo $value->kode_pk; } ?>" style="display:none;">
                                    <span class="input-group-btn">
                                        <button <?php echo $disabled; ?> id="btn-pk<?php echo $key; ?>" class="btn btn-default btn-modal button-disabled" type="button" url="<?php echo site_url('payroll/list_penilaian_karya'); ?>" label="List PK"  attr-required="#kode_departemen,#tahun" attr-coloumn="kode_departemen#tahun"  attr-table="kode_penilaian#nama_penilaian" attr-target="list_pk<?php echo $key; ?>">
                                                <i class="fa fa-chevron-down"></i>
                                        </button>
                                    </span>
                                </div>
                            </td>
                            <td><input readonly <?php echo $disabled; ?> id="nama_pk<?php echo $key; ?>" name="nama_pk[]" class="form-control number-field" type="text" style="width:420px;" value="<?php if(isset($value->nama_pk)){ echo $value->nama_pk; }else{ echo '-'; } ?>"/></td>
                            <td><input <?php echo $disabled; ?> id="nilai_pk<?php echo $key; ?>" name="nilai_pk[]" class="form-control number-field" type="text" style="width:120px;text-align:right;" value="<?php if(isset($value->nilai_pk)){ echo $value->nilai_pk; }else{ echo '0'; } ?>"/></td>
                        </tr>   
                        <?php } ?>
                        <?php }else{ ?>
                        <tr index="0">
                            <td>
                                <input id="chk-box0" type="checkbox"/>
                                <div id="flag0" value="1" class="flag"></div>
                            </td>
                            <td> 
                                <button id="btn-sync0" type="button" class="btn btn-sync btn-sm" attr-coloumn="kode_pt#kode_npk1#kode_npk2#kode_departemen#tgl_pk#bulan#tahun" attr-data="#head-modul :input" is-lock="yes">
                                    <p id="sync0" class="fa  fa-rotate-right" style="margin:0 0 0px;"></p>
                                    <p id="de-sync0" class="fa  fa-refresh" style="margin:0 0 0px;display:none;" ></p>
                                </button>
                            </td>
                            <td>
                                <div class="input-group custom-search-form">
                                    <input readonly id="kode_pk0" name="kode_pk[]" class="form-control primary-key" style="width:120px;"  value="-">
                                    <input id="kode_hidden0" name="kode_hidden[]" class="hidden-key form-control" value="-" style="display:none;">
                                    <span class="input-group-btn">
                                        <button id="btn-pk0" class="btn btn-default btn-modal button-disabled" type="button" url="<?php echo site_url('payroll/list_penilaian_karya'); ?>" label="List PK"  attr-required="#kode_departemen,#tahun" attr-coloumn="kode_departemen#tahun"  attr-table="kode_penilaian#nama_penilaian" attr-target="list_pk0">
                                                <i class="fa fa-chevron-down"></i>
                                        </button>
                                    </span>
                                </div>
                            </td>
                            <td><input readonly id="nama_pk0" name="nama_pk[]" class="form-control number-field" type="text" style="width:420px;" value="-"/></td>
                            <td><input id="nilai_pk0" name="nilai_pk[]" class="form-control number-field" type="text" style="width:120px;text-align:right;" value="0"/></td>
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
                <button id='btn-print1' type="button" class="btn btn-primary btn-sm" attr-url="<?php echo site_url("payroll/cetak_penilaian_karya_karyawan"); ?>" attr-coloumn="#kode_pt#kode_npk1#kode_departemen#tgl_pk#bulan#tahun" modul="report#1" style="margin-left:20px;" data-toggle="tooltip" data-placement="top" title="Cetak ke layar">
                    <p class="fa fa-file-text" style="margin:0 0 0px;"></p>
                </button>
                <button id="btn-new" type="button" class="btn btn-primary btn-sm" url="<?php echo site_url('payroll/trans_penilaian_karya_karyawan'); ?>" data-toggle="tooltip" data-placement="top" title="Transaksi Baru">
                    <p class="fa fa-pencil" style="margin:0 0 0px;"></p>
                </button>
                <button <?php echo $disabled; ?> id="btn-delete" type="button" class="btn btn-danger btn-sm" data-toggle="tooltip" data-placement="top" title="Hapus transaksi" attr-data="#kode_pt,#kode_npk1,#kode_departemen,#tgl_pk,#bulan,#tahun">
                    <p class="fa fa-trash-o" style="margin:0 0 0px;"></p>
                </button>
                <button <?php echo $disabled; ?> id="btn-save" toogle="disable" type="button" class="btn btn-primary btn-sm" data-toggle="tooltip" data-placement="top" title="Simpan Semua" attr-coloumn="kode_pt">
                    <p class="fa fa-save" style="margin:0 0 0px;"></p>
                </button>
            </div>
            <div class="col-sm-3 col-md-3 col-lg-3 col-xs-3">
                <button <?php echo $disabled; ?> id="btn-hapus" role="long" type="button" class="btn btn-danger btn-sm" style="background-color:#dd4b39;" attr-coloumn="kode_pt" attr-data="#kode_pt,#kode_npk1,#kode_departemen,#tgl_pk,#bulan,#tahun">Hapus Detail </button>
                <button id="btn-batal" role="long" type="button" class="btn btn-warning btn-sm" style="background-color:#C26304;" attr-coloumn="kode_pt" attr-data="#kode_pt,#kode_npk1,#kode_departemen,#tgl_pk,#bulan,#tahun">Batal Simpan</button>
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