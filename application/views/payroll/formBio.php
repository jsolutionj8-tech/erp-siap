<?php
$now = date('d/m/Y');
if ($is_pay_bulanan == 't' && $is_pay_aktivitas == 'f') {
    $judul = 'Form Master Karyawan Non Aktifitas';
} else if ($is_pay_aktivitas == 't' && $is_pay_aktivitas == 'f') {
    $judul = 'Form Master Karyawan Aktifitas';
} else {
    $judul = 'Form Master Karyawan Aktifitas / Non Aktifitas';
}
?>

<style type="text/css">
    .form-dialog {
        width: 100%;
        height: 100%;
        padding: 10px;
    }

    .form-content {
        height: 60%;
        max-height: 100%;
        border-radius: 0;
        overflow: auto;
    }

    #form-modal1 .modal-backdrop {
        height: 100% !important;
        max-height: 100% !important;
        overflow: auto;
    }

    #form-modal2 .modal-backdrop {
        height: 100% !important;
        max-height: 100% !important;
        overflow: auto;
    }

    #form-modal3 .modal-backdrop {
        height: 100% !important;
        max-height: 100% !important;
        overflow: auto;
    }

    .yell-area {
        background-color: #D8FA2D !important;
    }
</style>
<script type="text/javascript" src="<?php echo base_url(); ?>js/popup_payroll.js"></script>
<script type="text/javascript" src="<?php echo base_url(); ?>js/main/webcam.min.js?v=2"></script>
<script>
    $(document).keyup(function(e) {
        if (e.keyCode == 27) { // escape key maps to keycode `27`
            $('html').css('overflow-y', 'auto');
        }
    });

    $(document).ready(function() {
        $('#statusaktifitas1').click(function(event) { //on click 
            // check select status
            //$("div[id^='gapok']").show();
            //$("div[id^='jenis2']").hide(); 
            $("#gapok").prop("disabled", false);
            $("#gapok").readOnly = false;
            document.getElementById('gapok').readOnly = false;

        });

        $('#statusaktifitas2').click(function(event) { //on click    
            $("#gapok").prop("disabled", true);
            $("#gapok").val('0');

        });
        $(document).on('change', "input[id^='tgl_lahir']", function() {
            var id = $(this).closest('tr').attr('index');

            var tgl_lahir = $("#tgl_lahir" + id).val();
            var d = new Date();
            var now = d.getDate() + '/' + (d.getMonth() + 1) + '/' + d.getFullYear();
            var umur = datediff(tgl_lahir, now, 'years');
            $("#umur" + id).val(umur);
        });

        $("#btn-pengalaman").click(function() {
            var kode_pt = $('#input-site-id').val();
            var kode_npk = $('#npk').val();


            if (kode_pt.length == 0 || kode_npk.length == 0) {
                jAlert("Kode PT, KTP kosong!!", "Warning");
            } else {
                $('#form-modal1').modal('show');
                $('html').css('overflow-y', 'hidden');
                load_data1();
            }
        });

        $("#btn-tunjangan").click(function() {
            var kode_pt = $('#input-site-id').val();
            var kode_npk = $('#npk').val();


            if (kode_pt.length == 0 || kode_npk.length == 0) {
                jAlert("Kode PT atau NPK kosong!!", "Warning");
            } else {
                $('#form-modal3').modal('show');
                $('html').css('overflow-y', 'hidden');
                load_data3();
            }
        });

        $(document).on('click', "input[id^='status_kawin']", function() {
            if ($(this).val() != 'TK') {
                $('#form-modal2').modal('show');
                $('html').css('overflow-y', 'hidden');
                load_data2();
            }
        });

        $(document).on('click', "button[id^='btn-fadd']", function() {

            var index = $(this).attr('id').replace('btn-fadd', '');
            if (index == '1') {
                add_row1();
            } else if (index == '2') {
                add_row2();
            } else {
                add_row3();
            }
        });

        $(document).on('click', "button[id^='btn-fclean']", function() {

            var index = $(this).attr('id').replace('btn-fclean', '');
            if (index == '1') {
                remove_row1();
            } else if (index == '2') {
                remove_row2();
            } else {
                remove_row3();
            }
        });


        $(document).on('click', "button[id^='btn-fsave']", function(event) {
            var index = $(this).attr('id').replace('btn-fsave', '');

            $('#method').val('insert:all');
            $("#form" + index + " :input").removeAttr('disabled');

            event.preventDefault();
            $(".backdrop").css("display", "block");
            $(".modals").css("display", "block");

            var kode_pt = $('#input-site-id').val();
            var kode_npk = $('#npk').val();

            var data = 'method=insert:all&kode_pt=' + kode_pt + '&kode_npk=' + kode_npk;
            var param = data + '&' + $('#form' + index + ' :input').serialize();

            $.ajax({ // ajax call starts
                type: 'POST',
                url: $('#form' + index).attr('action'), // JQuery loads serverside.php
                dataType: 'json', // Choosing a JSON datatype
                data: param,
                success: function(data) // Variable data contains the data we get from serverside
                {
                    if (data.output == 'true') {
                        var text = "Pengalaman";
                        if (index == '2') {
                            text = "Keluarga";
                        } else if (index == '3') {
                            text = "Tunjangan/Potongan";
                            if (typeof complete_transaction !== 'undefined' && $.isFunction(complete_transaction)) {
                                complete_transaction();
                            }
                        }
                        jAlert(text + " berhasil disimpan! ", "WARNING");

                    } else {
                        jAlert("Error! " + data.output, "WARNING");
                    }
                    $(".backdrop").css("display", "none");
                    $(".modals").css("display", "none");
                },
                error: function(XMLHttpRequest, textStatus, errorThrown) {
                    jAlert("Error " + errorThrown, 'WARNING');
                    $(".backdrop").css("display", "none");
                    $(".modals").css("display", "none");
                }
            });
            return false;
        });


        $(document).on('click', "button[id^='btn-fdestroy']", function(event) {
            $('#method').val('delete');
            var index = $(this).attr('id').replace('btn-fdestroy', '');

            var url_delete = $(this).attr('url');
            var blockKey = $('#blok-key').css('display');
            var attr_not = $(this).attr('not');

            var sat = $('#table-body' + index + ' tr').find('.primary-key').find('input:text').val();
            var len = $('#table-body' + index).length;
            if (len > 1 && (sat != "" || sat != "-")) {
                jAlert('Hapus detail terlebih dahulu', 'Warning');
                return false;
            }

            var kode_pt = $('#input-site-id').val();
            var kode_npk = $('#npk').val();

            var data = 'method=delete&kode_pt=' + kode_pt + '&kode_npk=' + kode_npk;
            var param = data + '&' + $('#form' + index + ' :input').serialize();

            jConfirm('Apakah anda yakin akan menghapus semua data ini?', 'Confirmation Dialog', function(r) {
                if (r) {
                    $.ajax({ // ajax call starts
                        type: 'POST',
                        url: $('#form' + index).attr('action'), // JQuery loads serverside.php
                        dataType: 'json', // Choosing a JSON datatype
                        data: param,
                        success: function(data) // Variable data contains the data we get from serverside
                        {
                            if (data.output == 'true') {
                                if (index == '1') {
                                    reset_data1();
                                } else if (index == '3') {
                                    reset_data2();
                                } else {
                                    reset_data3();
                                }
                            } else {
                                jAlert("Error! " + data.output, "WARNING");
                            }
                        },
                        error: function(XMLHttpRequest, textStatus, errorThrown) {
                            jAlert("Error! " + errorThrown, 'WARNING');
                            $(".backdrop").css("display", "none");
                            $(".modals").css("display", "none");
                        }
                    });
                }
            });
        });
    });

    function complete_transaction() {
        $(".primary").each(function() {
            if ($(this).is(':radio')) {
                if ($(this).is(':checked')) {
                    var value = $(this).val();
                    $(this).closest('td').find('.hidden-key').val(value);
                }
            } else {
                var value = $(this).val();
                $(this).closest('td').find('.hidden-key').val(value);
            }

        });
    }

    /*modal1*/
    function add_row1() {
        var len = $('#table-body1 tr:last').closest('tr').attr('index');
        var i = parseInt(len) + 1;
        var jum = parseInt(i) + 1;

        var data = ['', '', '-', '-', '1'];
        append_table1(i, data);
        $('#jml').html('Jumlah Baris :' + jum);
    }

    function remove_row1() {
        $('input[id^="chk-box"]:checked').closest('tr').remove();
        if ($('input[id^="chk-box"]').closest('table tr').length == 0) {
            reset_data1();
        };

        var len = $('#table-body1 tr').length;
        var jum = parseInt(len);
        $('#jml').html('Jumlah Baris :' + jum);
    }

    function reset_data1() {
        $('#table-body1').html("");
        var data = ['', '', '-', '-', '1'];
        append_table1(0, data);
        $('#jml').html('Jumlah Baris :' + 1);
    }

    function append_table1(index, data) {
        $('#table-body1').append('<tr index="' + index + '">' +
            '<td class="bottom">' +
            '<input id="chk-box' + index + '" type="checkbox"/>' +
            '<div id="flag' + index + '" value="' + data[4] + '" class="flag"></div>' +
            '</td>' +
            '<td>' +
            '<input id="awal' + index + '"  name="awal[]" class="primary-key form-control datetime" value="' + data[0] + '">' +
            '</td>' +
            '<td>' +
            '<input id="akhir' + index + '"  name="akhir[]" class="primary-key form-control datetime" value="' + data[1] + '">' +
            '</td>' +
            '<td>' +
            '<input id="nama_perusahan' + index + '"  name="nama_perusahan[]" class="primary-key form-control" value="' + data[2] + '">' +
            '<input id="kode_hidden' + index + '" name="kode_hidden[]" class="hidden-key form-control" style="display:none;" value="' + data[2] + '">' +
            '</td>' +
            '<td><input id="nama_jabatan' + index + '" name="nama_jabatan[]" class="form-control" value="' + data[3] + '"></td>' +
            '</tr>');
        $(".datetime").mask("99/99/9999", {
            placeholder: "dd/mm/yyyy"
        });
    }

    function load_data1() {
        var kode_pt = $('#input-site-id').val();
        var kode_npk = $('#npk').val();
        var url = '<?php echo site_url("payroll/list_pengalaman"); ?>';
        var param = $.param({
            'kode_pt': kode_pt,
            'kode_npk': kode_npk
        });
        $.ajax({ // ajax call starts
            type: 'POST',
            url: url, // JQuery loads serverside.php
            dataType: 'json', // Choosing a JSON datatype
            data: param,
            success: function(data) // Variable data contains the data we get from serverside
            {
                var dor = new Array;
                var n = data.data.length;
                if (n != 0) {
                    $('#table-body1').html("");
                    $.each(data.data, function(i, row) {
                        var _data = [row.awal,
                            row.akhir,
                            row.nama_perusahan,
                            row.nama_jabatan, '1'
                        ];

                        append_table1(i, _data);
                    });
                    $('#jml').html('Jumlah Baris :' + n);
                } else {
                    jAlert('Data Kosong!', 'Warning');
                    reset_data1();
                }
            }
        });
    }

    /*modal2*/
    function add_row2() {
        var len = $('#table-body2 tr:last').closest('tr').attr('index');
        var i = parseInt(len) + 1;
        var jum = parseInt(i) + 1;

        var data = ['', '', '-', '-', '1'];
        append_table2(i, data);
        $('#jml').html('Jumlah Baris :' + jum);
    }

    function remove_row2() {
        $('input[id^="chk-box"]:checked').closest('tr').remove();
        if ($('input[id^="chk-box"]').closest('table tr').length == 0) {
            reset_data1();
        };

        var len = $('#table-body2 tr').length;
        var jum = parseInt(len);
        $('#jml').html('Jumlah Baris :' + jum);
    }

    function reset_data2() {
        $('#table-body2').html("");
        var data = ['', '', '-', '-', '1'];
        append_table2(0, data);
        $('#jml').html('Jumlah Baris :' + 1);
    }

    function append_table2(index, data) {
        $('#table-body2').append('<tr index="' + index + '">' +
            '<td class="bottom">' +
            '<input id="chk-box' + index + '" type="checkbox"/>' +
            '<div id="flag' + index + '" value="' + data[5] + '" class="flag"></div>' +
            '</td>' +
            '<td>' +
            '<input id="nama' + index + '"  name="nama[]" class="primary-key form-control"  value="' + data[0] + '">' +
            '</td>' +
            '<td>' +
            '<input id="tempat_lahir' + index + '"  name="tempat_lahir[]" class="primary-key form-control" value="' + data[1] + '">' +
            '</td>' +
            '<td>' +
            '<input id="tgl_lahir' + index + '"  name="tgl_lahir[]" class="primary-key form-control datetime" value="' + data[2] + '">' +
            '</td>' +
            '<td>' +
            '<input id="status' + index + '"  name="status[]" class="primary-key form-control" value="' + data[3] + '">' +
            '</td>' +
            '<td><input id="umur' + index + '" name="umur[]" class="form-control" value="' + data[4] + '"></td>' +
            '</tr>');
        $(".datetime").mask("99/99/9999", {
            placeholder: "dd/mm/yyyy"
        });
    }

    function load_data2() {
        var kode_pt = $('#input-site-id').val();
        var kode_npk = $('#npk').val();
        var url = '<?php echo site_url("payroll/list_keluarga"); ?>';
        var param = $.param({
            'kode_pt': kode_pt,
            'kode_npk': kode_npk
        });
        $.ajax({ // ajax call starts
            type: 'POST',
            url: url, // JQuery loads serverside.php
            dataType: 'json', // Choosing a JSON datatype
            data: param,
            success: function(data) // Variable data contains the data we get from serverside
            {
                var dor = new Array;
                var n = data.data.length;
                if (n != 0) {
                    $('#table-body2').html("");
                    $.each(data.data, function(i, row) {
                        var _data = [row.nama,
                            row.tempat_lahir,
                            row.tgl_lahir,
                            row.status,
                            row.umur,
                            '1'
                        ];

                        append_table2(i, _data);
                    });
                    $('#jml').html('Jumlah Baris :' + n);
                } else {
                    jAlert('Data Kosong!', 'Warning');
                    reset_data2();
                }
            }
        });
    }

    /*modal3*/
    function add_row3() {

        var len = $('#table-body3 tr:last').closest('tr').attr('index');
        var i = parseInt(len) + 1;
        var jum = parseInt(i) + 1;

        var data = ['1', '1', '1', '-', '0'];
        append_table3(i, data);
        $('#jml').html('Jumlah Baris :' + jum);
    }

    function remove_row3() {
        var kode_pt = $('#input-site-id').val();
        var kode_npk = $('#npk').val();
        var url = '<?php echo site_url("payroll/proses_tunjanganpotongan"); ?>';
        var param = 'method=delete_baris&kode_pt=' + kode_pt + '&kode_npk=' + kode_npk + '&' + $('#table-body3 :checkbox:checked').closest('tr').find(':input').serialize();
        $.ajax({ // ajax call starts
            type: 'POST',
            url: url, // JQuery loads serverside.php
            dataType: 'json', // Choosing a JSON datatype
            data: param,
            success: function(data) // Variable data contains the data we get from serverside
            {
                var output = data.output;
                if (output != 'true') {
                    $('input[id^="chk-box"]:checked').closest('tr').remove();
                    if ($('input[id^="chk-box"]').closest('table tr').length == 0) {
                        reset_data3();
                    };

                    var len = $('#table-body3 tr').length;
                    var jum = parseInt(len);
                    $('#jml').html('Jumlah Baris :' + jum);
                } else {
                    jAlert('Error delete data', 'Warning');
                    reset_data3();
                }
            }
        });

    }

    function reset_data3() {
        $('#table-body3').html("");
        var data = ['1', '1', '1', '-', '0'];
        append_table3(0, data);
        $('#jml').html('Jumlah Baris :' + 1);
    }

    function append_table3(index, data) {
        $('#table-body3').append('<tr index="' + index + '">' +
            '<td class="bottom">' +
            '<input id="chk-box' + index + '" type="checkbox"/>' +
            '<div id="flag' + index + '" value="1" class="flag"></div>' +
            '</td>' +
            '<td>' +
            '<label class="radio-inline">' +
            ' <input type="radio" class="radio primary" name="t_tipe[' + index + ']" id="t_tipe1' + index + '" value="1"> Tunjangan' +
            '</label>' +
            '<label class="radio-inline">' +
            '<input type="radio" class="radio primary" name="t_tipe[' + index + ']" id="t_tipe2' + index + '" value="2">Potongan' +
            '</label>' +
            '<input type="hidden" id="h_tipe" name="h_tipe[]" class="form-control hidden-key" value="' + data[0] + '">' +
            '</td>' +
            '<td>' +
            '<label class="radio-inline">' +
            '<input type="radio" class="radio primary" name="t_status[' + index + ']" id="t_status1' + index + '" value="1" > Harian' +
            '</label>' +
            '<label class="radio-inline">' +
            '<input type="radio" class="radio primary" name="t_status[' + index + ']" id="t_status2' + index + '" value="2">Bulanan' +
            '</label>' +
            '<input type="hidden" id="h_status" name="h_status[]" class="form-control hidden-key" value="' + data[1] + '">' +
            '</td>' +
            '<td>' +
            '<label class="radio-inline">' +
            '<input type="radio" class="radio primary" name="t_hitung[' + index + ']" id="t_hitung1' + index + '" value="1" > Persentase' +
            '</label>' +
            '<label class="radio-inline">' +
            '    <input type="radio" class="radio primary" name="t_hitung[' + index + ']" id="t_hitung2' + index + '" value="2">Nominal' +
            '</label>' +
            '<input type="hidden" id="h_hitung" name="h_hitung[]" class="form-control hidden-key" value="' + data[2] + '">' +
            '</td>' +
            '<td>' +
            '    <input id="t_nama' + index + '" name="t_nama[]" class="form-control primary" value="' + data[3] + '">' +
            ' <input type="hidden" id="h_nama" name="h_nama[]" class="form-control hidden-key" value="' + data[3] + '">' +
            '</td>' +
            '<td>' +
            '    <input id="t_nilai' + index + '" name="t_nilai[]" class="form-control currency2 primary" style="text-align:right" value="' + data[4] + '">' +
            '<input type="hidden" id="h_nilai" name="h_nilai[]" class="form-control hidden-key" value="' + data[4] + '">' +
            '</td>' +
            '</tr>');

        $("#t_tipe" + data[0] + index).attr('checked', true);
        $("#t_status" + data[1] + index).attr('checked', true);
        $("#t_hitung" + data[2] + index).attr('checked', true);
        loadDelimiter();
    }

    function load_data3() {
        var kode_pt = $('#input-site-id').val();
        var kode_npk = $('#npk').val();
        var url = '<?php echo site_url("payroll/list_tunjanganpotongan"); ?>';
        var param = $.param({
            'kode_pt': kode_pt,
            'kode_npk': kode_npk
        });
        $.ajax({ // ajax call starts
            type: 'POST',
            url: url, // JQuery loads serverside.php
            dataType: 'json', // Choosing a JSON datatype
            data: param,
            success: function(data) // Variable data contains the data we get from serverside
            {
                var dor = new Array;
                var n = data.data.length;
                if (n != 0) {
                    $('#table-body3').html("");
                    $.each(data.data, function(i, row) {
                        var _data = [row.tipe,
                            row.status,
                            row.perhitungan,
                            row.nama, row.nilai
                        ];

                        append_table3(i, _data);
                    });
                    $('#jml').html('Jumlah Baris :' + n);
                } else {
                    jAlert('Data Kosong!', 'Warning');
                    reset_data3();
                }
            }
        });
    }
</script>

<div class="modal fade" id="myModal" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
    <div class="modal-dialog" id="modal-large">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
                <h4 class="modal-title" id="myModalLabel"><?php echo $judul; ?>
                    <img style="height:24px;display:none;" src="<?php echo base_url(); ?>img/key.png" id="blok-key">
                </h4>
            </div>
            <div class="modal-body">
                <div class="backdrop"></div>
                <div class="modals"><img src="<?php echo base_url(); ?>/img/loading.gif" alt="" title="" /></div>
                <div id="formBiodata">
                    <form action="<?php echo site_url('payroll/postBiodata'); ?>" method="POST" class="form-submit" name="<?php echo site_url('payroll/biodata'); ?>">
                        <input type="hidden" id="selectedRow" name="selectedRow" value="-1" />
                        <input type="hidden" value="<?php if (isset($no_ttg)) {
                                                        echo trim('edit');
                                                    } else {
                                                        echo 'insert';
                                                    } ?>" id="aksi" name="aksi">
                        <input type="hidden" id="urlStruktural" value="<?php echo site_url("payroll/list_master_kelompok"); ?>">
                        <div class="row">
                            <div class="col-md-3 col-lg-2 col-xs-2" style="vertical-align:middle">
                                <b>PT / Site</b>
                            </div>
                            <div class="col-md-2 col-lg-2">
                                <div class="form-group">
                                    <div class="input-group custom-search-form">
                                        <input class="form-control" id="input-site-id" name="lokasi">
                                        <span class="input-group-btn">
                                            <button id="btn-sites" class="btn btn-default" type="button" url="<?php echo site_url('accounting/list_site'); ?>">
                                                <i class="fa fa-chevron-down"></i>
                                            </button>
                                        </span>
                                    </div>

                                </div>
                            </div>
                            <div class="col-md-4 col-lg-5 col-xs-4" id="input-site-name">

                            </div>
                            <div class="col-md-4 col-lg-2 col-xs-3">
                                <label><b>Domisili</b></label>
                                <label class="radio-inline">
                                    <input type="radio" class="radio" name="lokasi2" id="lokasi21" value="1"> HO
                                </label>
                                <label class="radio-inline">
                                    <input type="radio" class="radio" name="lokasi2" id="lokasi23" value="3">RO
                                </label>
                                <label class="radio-inline">
                                    <input type="radio" class="radio" name="lokasi2" id="lokasi22" value="2" checked="checked">Site
                                </label>
                            </div>
                        </div>
                        <div class="separator">&nbsp;</div>
                        <div class="row">
                            <div class="col-md-8 col-lg-8 col-xs-8">
                                <div class="row">
                                    <div class="col-md-3 col-lg-3 col-xs-3">
                                        <b>Tgl Masuk</b>
                                    </div>
                                    <div class="col-md-3 col-lg-2 col-xs-3">
                                        <input style="text-align:center; display:inline" type="text" placeholder="Tgl. Masuk" class="form-control date" name="tglmasuk" id="tglmasuk" value="<?php echo $now; ?>">
                                    </div>
                                </div>
                                <div class="separator">&nbsp;</div>
                                <div class="row">
                                    <div class="col-md-3 col-lg-3 col-xs-3">
                                        <b>NPK</b>
                                    </div>
                                    <div class="col-md-3 col-lg-2 col-xs-3">
                                        <input type="text" class="form-control text" style="display:inline" ; required name="npk" id="npk">
                                        <input type="hidden" id="urlGen" value="<?php echo site_url('payroll/genNPK'); ?>">
                                    </div>
                                    <div class="col-md-2 col-lg-2 col-xs-3">
                                        <a href="#" class="btn btn-danger btn-sm" id="genNPK">Proses NPK</a>
                                    </div>
                                </div>
                                <div class="separator">&nbsp;</div>
                                <div class="row">

                                    <div class="col-md-3 col-lg-3 col-xs-3">
                                        <b>No. KTP</b>
                                    </div>
                                    <div class="col-md-4 col-lg-5 col-xs-3">
                                        <input type="text" class="form-control text" name="ktp" id="ktp">
                                    </div>
                                    <div class="col-md-1 col-lg-1 col-xs-2">
                                        <b>Nama</b>
                                    </div>
                                    <div class="col-md-4 col-lg-3 col-xs-4">
                                        <input type="text" class="form-control text" name="nama" id="nama">
                                    </div>
                                </div>
                                <div class="separator">&nbsp;</div>
                                <div class="row">
                                    <div class="col-md-3 col-lg-3 col-xs-3">
                                        <b>Direktorat</b>
                                    </div>
                                    <div class="col-md-2 col-lg-2 col-xs-2" style="width:120px !important;">
                                        <div class="input-group custom-search-form col-md-12" style="width:100px !important;">
                                            <input type="text" class="form-control" style="display:inline;text-align:center;" name="direktorat" id="direktorat" readonly value="">
                                            <span class="input-group-btn">
                                                <button class="btn btn-default" type="button" id="direktorat_button">
                                                    <i class="fa fa-sort-down"></i>
                                                </button>
                                            </span>
                                        </div>
                                    </div>
                                    <div class="col-md-3 col-lg-3 col-xs-5">
                                        <input type="text" class="form-control text" name="nama_direktorat" readonly="readonly" id="nama_direktorat" style="text-align:inline;cursor:pointer !important; background-color:white !important;display:inline">
                                    </div>
                                    <div class="col-md-2 col-lg-2 col-xs-3  ">
                                        <b>Tgl. Direktorat</b>
                                    </div>
                                    <div class="col-md-4 col-lg-2 col-xs-4">
                                        <input style="text-align:center;" type="text" class="form-control date" name="tgl_direktorat" id="tgl_direktorat" readonly value="<?php echo $now; ?>">
                                    </div>
                                </div>
                                <div class="separator">&nbsp;</div>
                                <div class="row">
                                    <div class="col-md-3 col-lg-3 col-xs-3">
                                        <b>Divisi</b>
                                    </div>
                                    <div class="col-md-2 col-lg-2 col-xs-2" style="width:120px !important;">
                                        <div class="input-group custom-search-form col-md-12" style="width:100px !important;">
                                            <input type="text" class="form-control" style="display:inline" name="divisi" id="divisi" readonly>
                                            <span class="input-group-btn">
                                                <button class="btn btn-default" type="button" id="divisi_button">
                                                    <i class="fa fa-sort-down"></i>
                                                </button>
                                            </span>
                                        </div>
                                    </div>
                                    <div class="col-md-3 col-lg-3 col-xs-8">
                                        <input type="text" class="form-control text" name="nama_divisi" readonly="readonly" id="nama_divisi" style="display:inline;cursor:pointer !important; background-color:white !important;display:inline">
                                    </div>
                                    <div class="col-md-2 col-lg-2 col-xs-3  ">
                                        <b>Tgl. Divisi</b>
                                    </div>
                                    <div class="col-md-4 col-lg-2 col-xs-4">
                                        <input style="text-align:center;" type="text" class="form-control date" name="tgl_divisi" id="tgl_divisi" readonly value="<?php echo $now; ?>">
                                    </div>
                                </div>
                                <div class="separator">&nbsp;</div>
                                <div class="row">
                                    <div class="col-md-3 col-lg-3 col-xs-3">
                                        <b>Department</b>
                                    </div>
                                    <div class="col-md-2 col-lg-2 col-xs-2" style="width:120px !important;">
                                        <div class="input-group custom-search-form col-md-12" style="width:100px !important;">
                                            <input type="text" class="form-control" style="text-align:left;display:inline" name="dept" id="dept" readonly>
                                            <span class="input-group-btn">
                                                <button class="btn btn-default" type="button" id="dept_button">
                                                    <i class="fa fa-sort-down"></i>
                                                </button>
                                            </span>
                                        </div>
                                    </div>
                                    <div class="col-md-3 col-lg-3 col-xs-8">
                                        <input type="text" class="form-control text" name="nama_dept" readonly="readonly" id="nama_dept" style="display:inline;cursor:pointer !important; background-color:white !important;display:inline">
                                    </div>
                                    <div class="col-md-2 col-lg-2 col-xs-3  ">
                                        <b>Tgl. Dept</b>
                                    </div>
                                    <div class="col-md-4 col-lg-2 col-xs-4">
                                        <input style="text-align:center;" type="text" class="form-control date" name="tgl_dept" id="tgl_dept" readonly value="<?php echo $now; ?>">
                                    </div>
                                </div>

                                <div class="separator">&nbsp;</div>
                                <!--             <div class="row">
                                        <div class="col-md-3 col-lg-3 col-xs-3">
                                           <b>Bagian</b>
                                        </div>
                                        <div class="col-md-2 col-lg-2 col-xs-2" style="width:120px !important;">
                                            <div class="input-group custom-search-form col-md-12" style="width:100px !important;">                   
                                                <input type="text" class="form-control" style="text-align:left;display:inline" name="kodebagian" id="kodebagian" readonly>
                                                <span class="input-group-btn">
                                                <button class="btn btn-default" type="button" id="kodebagian_button">
                                                    <i class="fa fa-sort-down"></i>
                                                </button>                                            
                                                </span>
                                            </div>
                                        </div>
                                        <div class="col-md-3 col-lg3 col-xs-8">
                                             <input type="text" class="form-control text" name="nama_kodebagian" readonly="readonly" id="nama_kodebagian" style="display:inline;cursor:pointer !important; background-color:white !important;display:inline">
                                        </div>
                                        <div class="col-md-2 col-lg-2 col-xs-3  ">
                                             <b>Tgl. Bagian</b>
                                        </div>
                                        <div class="col-md-4 col-lg-2 col-xs-4">
                                            <input style="text-align:center;"  type="text" class="form-control text"  name="tgl_bagian" id="tgl_bagian" readonly value="<?php echo $now; ?>">
                                        </div>
                                    </div> -->
                                <div class="separator">&nbsp;</div>
                                <div class="row">
                                    <div class="col-md-3 col-lg-3 col-xs-3">
                                        <b>Jabatan</b>
                                    </div>
                                    <div class="col-md-2 col-lg-2 col-xs-2" style="width:120px !important;">
                                        <div class="input-group custom-search-form col-md-12" style="width:100px !important;">
                                            <input type="text" class="form-control" style="text-align:left;display:inline" name="bagian" id="bagian" readonly>
                                            <span class="input-group-btn">
                                                <button class="btn btn-default" type="button" id="jabatan_button">
                                                    <i class="fa fa-sort-down"></i>
                                                </button>
                                            </span>
                                        </div>
                                    </div>
                                    <div class="col-md-3 col-lg-3 col-xs-8">
                                        <input type="text" class="form-control text" name="nama_jabatan" readonly="readonly" id="nama_jbtn" style="display:inline;cursor:pointer !important; background-color:white !important;display:inline">
                                    </div>
                                    <div class="col-md-2 col-lg-2 col-xs-3  ">
                                        <b>Tgl. Jabatan</b>
                                    </div>
                                    <div class="col-md-4 col-lg-2 col-xs-4">
                                        <input style="text-align:center;" type="text" class="form-control date" name="tgl_jabatan" id="tgl_jabatan" readonly value="<?php echo $now; ?>">
                                    </div>
                                </div>
                                <div class="separator">&nbsp;</div>
                                <div class="row">
                                    <div class="col-md-3 col-lg-3 col-xs-3">
                                        <b>Lokasi</b>
                                    </div>
                                    <div class="col-md-2 col-lg-2 col-xs-2" style="width:120px !important;">
                                        <div class="input-group custom-search-form col-md-12" style="width:100px !important;">
                                            <input type="text" class="form-control" style="text-align:left;display:inline" name="dept2" id="lokasi" readonly>
                                            <span class="input-group-btn">
                                                <button class="btn btn-default" type="button" id="btn-dept" url="<?php echo site_url('setup/list_lokasi'); ?>">
                                                    <i class="fa fa-sort-down"></i>
                                                </button>
                                            </span>
                                        </div>
                                    </div>
                                    <div class="col-md-3 col-lg3 col-xs-8">
                                        <input type="text" class="form-control text" name="nama_lokasi" readonly="readonly" id="nama_lokasi" style="display:inline;cursor:pointer !important; background-color:white !important;display:inline">
                                    </div>
                                </div>
                                <div class="separator">&nbsp;</div>
                                <div class="row">
                                    <div class="col-md-3 col-lg-3 col-xs-3">
                                        <b>Status Perkawin</b>
                                    </div>
                                    <div class="col-md-8 col-lg-8 col-xs-8">
                                        <label class="radio-inline">
                                            <input type="radio" class="radio" name="status_kawin" id="status_kawinKW0" value="KW0" checked> K0
                                        </label>
                                        <label class="radio-inline">
                                            <input type="radio" class="radio" name="status_kawin" id="status_kawinKW1" value="KW1"> K1
                                        </label>
                                        <label class="radio-inline">
                                            <input type="radio" class="radio" name="status_kawin" id="status_kawinKW2" value="KW2"> K2
                                        </label>
                                        <label class="radio-inline">
                                            <input type="radio" class="radio" name="status_kawin" id="status_kawinKW3" value="KW3"> K3
                                        </label>
                                        <label class="radio-inline">
                                            <input type="radio" class="radio" name="status_kawin" id="status_kawinTK" value="TK"> TK
                                        </label>
                                        <label class="radio-inline" style="display:none;">
                                            <input type="radio" class="radio" name="status_kawin" id="status_kawinKW1" value="TK1"> TK1
                                        </label>
                                        <label class="radio-inline" style="display:none;">
                                            <input type="radio" class="radio" name="status_kawin" id="status_kawinKW2" value="TK2"> TK2
                                        </label>
                                        <label class="radio-inline" style="display:none;">
                                            <input type="radio" class="radio" name="status_kawin" id="status_kawinKW3" value="TK3"> TK3
                                        </label>
                                    </div>
                                </div>
                                <div class="separator">&nbsp;</div>
                                <div class="row">
                                    <div class="col-md-3 col-lg-3 col-xs-3">
                                        <b>Pendidikan</b>
                                    </div>
                                    <div class="col-md-8 col-lg-8 col-xs-8">
                                        <input type="text" class="form-control text" style="width:75px;display:inline" ; name="pendidikan" id="pendidikan">
                                        SD/SLTP/SLTA/D1/D2/D3/S1/S2
                                    </div>
                                </div>
                                <div class="separator">&nbsp;</div>
                                <div class="row">
                                    <div class="col-md-3 col-lg-3 col-xs-3">
                                        <b>Fakultas</b>
                                    </div>
                                    <div class="col-md-8 col-lg-8 col-xs-8">
                                        <input type="text" class="form-control text" style="text-align:center;width:250px;display:inline" ; name="fakultas" id="fakultas">

                                    </div>
                                </div>
                                <div class="separator">&nbsp;</div>
                                <div class="row">
                                    <div class="col-md-3 col-lg-3 col-xs-3">
                                        <b>Gol Darah</b>
                                    </div>
                                    <div class="col-md-8 col-lg-8 col-xs-8">
                                        <label class="radio-inline">
                                            <input type="radio" class="radio" name="darah" id="darahA" value="A"> A
                                        </label>
                                        <label class="radio-inline">
                                            <input type="radio" class="radio" name="darah" id="darahB" value="B"> B
                                        </label>
                                        <label class="radio-inline">
                                            <input type="radio" class="radio" name="darah" id="darahAB" value="AB"> AB
                                        </label>
                                        <label class="radio-inline">
                                            <input type="radio" class="radio" name="darah" id="darahO" value="O"> O
                                        </label>
                                    </div>
                                </div>
                                <div class="separator">&nbsp;</div>
                                <div class="row">
                                    <div class="col-md-3 col-lg-3 col-xs-3">
                                        <b>Agama</b>
                                    </div>
                                    <div class="col-md-8 col-lg-8 col-xs-8">
                                        <label class="radio-inline">
                                            <input type="radio" class="radio" name="agama" id="agamaIslam" value="Islam"> Islam
                                        </label>
                                        <label class="radio-inline">
                                            <input type="radio" class="radio" name="agama" id="agamaProtestan" value="Protestan"> Protestan
                                        </label>
                                        <label class="radio-inline">
                                            <input type="radio" class="radio" name="agama" id="agamaKatolik" value="Katolik"> Katolik
                                        </label>
                                        <label class="radio-inline">
                                            <input type="radio" class="radio" name="agama" id="agamaHindu" value="Hindu"> Hindu
                                        </label>
                                        <label class="radio-inline">
                                            <input type="radio" class="radio" name="agama" id="agamaBuddha" value="Buddha"> Buddha
                                        </label>
                                        <label class="radio-inline">
                                            <input type="radio" class="radio" name="agama" id="agamaKhonghucu" value="Khonghucu"> Khonghucu
                                        </label>
                                    </div>
                                </div>
                                <div class="separator">&nbsp;</div>
                                <div class="row">
                                    <div class="col-md-3 col-lg-3 col-xs-3">
                                        <b>Status Biodata</b>
                                    </div>
                                    <div class="col-md-8 col-lg-8 col-xs-8">
                                        <label class="radio-inline">
                                            <input type="radio" class="radio" name="status_biodata" id="status_biodataKARYAWAN" value="KARYAWAN" checked> Karyawan
                                        </label>
                                        <label class="radio-inline">
                                            <input type="radio" class="radio" name="status_biodata" id="status_biodataPETANI" value="PETANI"> Petani
                                        </label>
                                    </div>
                                </div>
                                <div class="separator">&nbsp;</div>
                                <div class="row">
                                    <div class="col-md-3 col-lg-3 col-xs-3">
                                        <b>Status Karyawan</b>
                                    </div>
                                    <div class="col-md-8 col-lg-8 col-xs-8">
                                        <label class="radio-inline">
                                            <input type="radio" class="radio" name="status" id="status1" value="1" checked> Kontrak
                                        </label>
                                        <label class="radio-inline">
                                            <input type="radio" class="radio" name="status" id="status2" value="2"> Tetap
                                        </label>
                                        <label class="radio-inline">
                                            <input type="radio" class="radio" name="status" id="status3" value="3"> KHT
                                        </label>
                                        <label class="radio-inline">
                                            <input type="radio" class="radio" name="status" id="status4" value="4"> KHL
                                        </label>
                                        <label class="radio-inline">
                                            <input type="radio" class="radio" name="status" id="status5" value="5"> Acting
                                        </label>
                                    </div>
                                </div>
                                <div class="separator">&nbsp;</div>
                                <div class="row">
                                    <div class="col-md-3 col-lg-3 col-xs-3">
                                        <b>Period kontrak</b>
                                    </div>
                                    <div class="col-md-8 col-lg-8 col-xs-8">
                                        <input type="text" class="form-control date" placeholder="mulai" style="text-align:center;width:130px;display:inline" ; name="mulaikontrak" id="mulaikontrak" value="<?php echo $now; ?>">
                                        <input type="text" class="form-control date" placeholder="akhir" style="text-align:center;width:130px;display:inline" ; name="akhirkontrak" id="akhirkontrak" value="<?php echo $now; ?>">
                                    </div>
                                </div>
                                <div class="separator">&nbsp;</div>
                                <div class="row">
                                    <div class="col-md-3 col-lg-3 col-xs-3">
                                        <b>Tempat / Tgl Lahir</b>
                                    </div>
                                    <div class="col-md-8 col-lg-8 col-xs-8">
                                        <input type="text" class="form-control text" style="text-align:center;width:250px;display:inline" ; name="tempatlahir" id="tempatlahir">
                                        /
                                        <input type="text" class="form-control date" style="text-align:center;width:120px;display:inline" ; name="tgllahir" id="tgllahir" value="<?php echo $now; ?>">
                                    </div>
                                </div>
                                <div class="separator">&nbsp;</div>
                                <div class="row">
                                    <div class="col-md-3 col-lg-3 col-xs-3">
                                        <b>Jenis Kelamin</b>
                                    </div>
                                    <div class="col-md-8 col-lg-8 col-xs-8">
                                        <label class="radio-inline">
                                            <input type="radio" class="radio" name="jeniskelamin" id="jeniskelamin1" value="1"> Laki - Laki
                                        </label>
                                        <label class="radio-inline">
                                            <input type="radio" class="radio" name="jeniskelamin" id="jeniskelamin2" value="2"> Perempuan
                                        </label>
                                    </div>
                                </div>
                                <div class="separator">&nbsp;</div>
                                <div class="row">
                                    <div class="col-md-3 col-lg-3 col-xs-3" style="valign=middle">
                                        <b>Email</b>
                                    </div>
                                    <div class="col-md-8 col-lg-8 col-xs-8">
                                        <input type="text" class="form-control text" style="width:250px;display:inline" ; name="email" id="email">
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-4 col-lg-4 col-xs-4" style="text-align:center;">
                                <input type='file' id="imgInp" name='imgInp' style="display:none;" class="form-control" />
                                <input type="hidden" name="imageBio" id="imageBio">
                                <input type="hidden" id="urlnoPic" value="<?php echo base_url(); ?>img/nopic.png">
                                <img id="blah" src="<?php echo base_url(); ?>img/nopic.png" width="200px" alt="your image" style="cursor:pointer;" />
                                <div align="center">
                                    <div id="results"></div>
                                    <div id="my_camera"></div>
                                    <br>
                                    <!-- <input type="button" id="ambil_photo" value="Capture" onClick="take_snapshot()" class="submit"> -->
                                    <input type="button" id="ambil_photo" value="Browse" onClick="document.getElementById('imgInp').click();" class="submit">
                                    <script language="JavaScript">
                                        // Kamera hanya dinyalakan saat dibutuhkan (tombol Capture saat ini dinonaktifkan),
                                        // bukan setiap halaman dibuka.
                                        var siapWebcamOn = false;
                                        function start_webcam() {
                                            if (siapWebcamOn || typeof Webcam === 'undefined') return;
                                            Webcam.set({
                                                width: 200,
                                                height: 277,
                                                dest_width: 300,
                                                dest_height: 280,
                                                force_flash: false,
                                                image_format: 'jpeg',
                                                jpeg_quality: 100
                                            });
                                            Webcam.attach('#my_camera');
                                            siapWebcamOn = true;
                                        }

                                        function take_snapshot() {
                                            if (!siapWebcamOn) { start_webcam(); return; }
                                            // take snapshot and get image data
                                            Webcam.snap(function(data_uri) {
                                                // display results in page
                                                var img = new Image();
                                                img.src = data_uri;
                                                $("#blah").attr('src', data_uri);
                                                $("#imageBio").val(data_uri);

                                                document.getElementById('results').innerHTML = '<img src=' + data_uri + '>';

                                            });
                                        }
                                    </script>
                                </div>
                            </div>
                        </div>
                        <div class="separator">&nbsp;</div>
                        <div class="row" style="margin-left:5px;margin-right:5px;border: #000000 1px solid;background-color:#cccccc;">
                            <div class="col-md-7 col-lg-7 col-xs-12">

                                <div class="separator">&nbsp;</div>
                                <div class="row">
                                    <div class="col-md-3 col-lg-3 col-xs-5">
                                        <b>Alamat Sekarang</b>
                                    </div>
                                    <div class="col-md-3 col-lg-8 col-xs-5">
                                        <textarea class="form-controls text" name="alamat" id="alamat" style="display:inline;width:300px" cols="5"></textarea>
                                    </div>
                                </div>
                                <div class="separator">&nbsp;</div>
                                <div class="row">
                                    <div class="col-md-3 col-lg-3 col-xs-5">
                                        <b>Kota</b>
                                    </div>
                                    <div class="col-md-4 col-lg-4 col-xs-5">
                                        <input type="text" class="form-control text" name="kota" id="kota">
                                    </div>
                                </div>
                                <div class="separator">&nbsp;</div>
                                <div class="row">
                                    <div class="col-md-3 col-lg-3 col-xs-12">
                                        <b>Propinsi</b>
                                    </div>
                                    <div class="col-md-4 col-lg-4 col-xs-12">
                                        <input type="text" class="form-control text" name="propinsi" id="propinsi">
                                    </div>
                                    <div class="col-md-2 col-lg-2 col-xs-12">
                                        <b>Kode Pos</b>
                                    </div>
                                    <div class="col-md-3 col-lg-3 col-xs-12">
                                        <input type="text" class="form-control" name="kodepos" id="kodepos">
                                    </div>
                                </div>
                                <div class="separator">&nbsp;</div>
                                <div class="row">
                                    <div class="col-md-3 col-lg-3 col-xs-12">
                                        <b>Telepon</b>
                                    </div>
                                    <div class="col-md-4 col-lg-4 col-xs-12">
                                        <input type="text" class="form-control number" name="telepon" id="telepon">
                                    </div>
                                    <div class="col-md-2 col-lg-2 col-xs-12">
                                        <b>HP</b>
                                    </div>
                                    <div class="col-md-3 col-lg-3 col-xs-12">
                                        <input type="text" class="form-control number" name="hp" id="hp">
                                    </div>
                                </div>
                                <div class="separator">&nbsp;</div>
                                <div class="row">
                                    <div class="col-md-3 col-lg-3 col-xs-12">
                                        <b>NPK Atasan</b>
                                    </div>
                                    <div class="col-md-4 col-lg-4 col-xs-12">
                                        <input type="text" class="form-control" name="npkatasan" id="npkatasan" readonly="readonly">
                                        <span id="namaatasan"></span>
                                    </div>
                                </div>
                                <div class="separator">&nbsp;</div>
                            </div>
                            <div class="col-md-5 col-lg-5 col-xs-12" style="border-left:1px solid #000000">
                                <div class="separator">&nbsp;</div>
                                <div class="row">
                                    <div class="col-md-3 col-lg-3 col-xs-5">
                                        <b>No. NPWP</b>
                                    </div>
                                    <div class="col-md-5 col-lg-5 col-xs-5">
                                        <input type="text" class="form-control" name="npwp" id="npwp">
                                    </div>
                                </div>
                                <div class="separator">&nbsp;</div>
                                <div class="row">
                                    <div class="col-md-3 col-lg-3 col-xs-5">
                                        <b>Tgl. Terdaftar</b>
                                    </div>
                                    <div class="col-md-3 col-lg-3 col-xs-2">
                                        <input type="text" class="form-control date" style="width:110px;display:inline" ; value="<?php echo $now; ?>" name="pkp" id="pkp">
                                    </div>
                                </div>
                                <div class="separator">&nbsp;</div>
                                <div class="row">
                                    <div class="col-md-3 col-lg-3 col-xs-5">
                                        <b>Alamat NPWP</b>
                                    </div>
                                    <div class="col-md-8 col-lg-8 col-xs-5">
                                        <textarea class="form-controls text" name="alamatnpwp" id="alamatnpwp" style="display:inline;"></textarea>
                                    </div>
                                </div>
                                <div class="separator">&nbsp;</div>
                                <div class="row">
                                    <div class="col-md-3 col-lg-3 col-xs-5">
                                        <b>Kota</b>
                                    </div>
                                    <div class="col-md-8 col-lg-8 col-xs-5">
                                        <input type="text" class="form-control text" name="kotanpwp" id="kotanpwp">
                                    </div>
                                </div>
                                <div class="separator">&nbsp;</div>
                                <div class="row">
                                    <div class="col-md-3 col-lg-3 col-xs-5">
                                        <b>Propinsi</b>
                                    </div>
                                    <div class="col-md-8 col-lg-8 col-xs-5">
                                        <input type="text" class="form-control text" name="propinsinpwp" id="propinsinpwp">
                                    </div>

                                </div>
                                <div class="separator">&nbsp;</div>
                                <div class="row">
                                    <div class="col-md-3 col-lg-3 col-xs-12">
                                        <b>Kode Pos</b>
                                    </div>
                                    <div class="col-md-4 col-lg-4 col-xs-12">
                                        <input type="text" class="form-control" name="kodeposnpwp" id="kodeposnpwp">
                                    </div>
                                </div>
                                <div class="separator">&nbsp;</div>
                            </div>
                        </div>
                        <div class="separator">&nbsp;</div>
                        <div class="row" style="margin-left:5px;margin-right:5px;border: #000000 1px solid;background-color:#cccccc;">
                            <div class="col-md-4 col-lg-4 col-xs-12">
                                <div class="separator">&nbsp;</div>
                                <div class="row">
                                    <div class="col-md-3 col-lg-4 col-xs-12">
                                        <b>Nama Bank</b>
                                    </div>
                                    <div class="col-md-8 col-lg-7 col-xs-12">
                                        <input type="text" class="form-control text" name="bank" id="bank">
                                    </div>
                                </div>
                                <div class="separator">&nbsp;</div>
                                <div class="row">
                                    <div class="col-md-3 col-lg-4 col-xs-12">
                                        <b>No. Rekening</b>
                                    </div>
                                    <div class="col-md-8 col-lg-7 col-xs-12">
                                        <input type="text" class="form-control text" name="norek" id="norek">
                                    </div>
                                </div>
                                <div class="separator">&nbsp;</div>
                                <div class="row">
                                    <div class="col-md-3 col-lg-4 col-xs-12">
                                        <b>Atas Nama</b>
                                    </div>
                                    <div class="col-md-8 col-lg-7 col-xs-12">
                                        <input type="text" class="form-control text" name="atasnama" id="atasnama">
                                    </div>
                                </div>
                                <div class="separator">&nbsp;</div>
                                <div class="row">
                                    <div class="col-md-3 col-lg-4 col-xs-12">
                                        <b>Status Aktifitas</b>
                                    </div>
                                    <div class="col-md-8 col-lg-6 col-xs-12">
                                        <?php
                                        $displayakt = "display:none;";
                                        $displaybln = "display:none;";
                                        $display = "block";
                                        // if($is_pay_bulanan == 't' ){ 
                                        //     $displaybln="display:block;";
                                        //     $display = "block";
                                        // }
                                        // if($is_pay_aktivitas== 't'){ 
                                        //     $displayakt="display:block;";
                                        //     $display = "none";
                                        // }

                                        // if ($is_pay_aktivitas != 't' && $is_pay_bulanan != 't'){
                                        //     $displaybln="display:block;";
                                        //     $displayakt="display:block;";
                                        //     $display = "block";    
                                        // } 
                                        // if ($is_pay_aktivitas == 't' && $is_pay_bulanan == 't'){
                                        //     $display = "block";    
                                        // } 
                                        ?>
                                        <label class="radio-inline">
                                            <span style="<?php //echo $displayakt;
                                                            ?>"> <input type="radio" class="radio" name="statusaktifitas" id="statusaktifitas1" style="display:inline;" value="1"> Tidak </span>&nbsp;&nbsp;&nbsp;
                                            <span style="<? php // echo $displaybln;
                                                            ?>"> <input type="radio" class="radio" name="statusaktifitas" id="statusaktifitas2" style="display:inline;" value="2" checked> Ya </span>
                                        </label>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-8 col-lg-8 col-xs-12" style="border-left:1px solid #000000">
                                <div class="separator">&nbsp;</div>
                                <div class="row">
                                    <div class="col-md-3 col-lg-2 col-xs-12">
                                        <b>Tgl. Pengangkatan </b>
                                    </div>
                                    <div class="col-md-3 col-lg-2 col-xs-12">
                                        <input style="text-align:center;" type="text" placeholder="Tgl. Angkat" class="form-control date" name="tglangkat" id="tglangkat" value="<?php echo $now; ?>">
                                    </div>
                                    <div class="col-md-1 col-lg-1 col-xs-12">
                                        <b>GOL </b>
                                    </div>
                                    <div class="col-md-3 col-lg-2 col-xs-12">
                                        <select class="form-control select" name="gol" id="gol" style="text-align:center;">
                                            <option>-</option>
                                            <?php
                                            foreach ($_gol as $gol) {
                                                //if ()
                                            ?>
                                                <option value="<?php echo $gol->kode_organisasi; ?>"><?php echo $gol->nama_organisasi; ?></option>
                                            <?php
                                            }
                                            ?>
                                        </select>
                                    </div>
                                    <div class="col-md-3 col-lg-2 col-xs-12">
                                        <b>Tgl. Keluar</b>
                                    </div>
                                    <div class="col-md-3 col-lg-2 col-xs-12">
                                        <input style="text-align:center;" type="text" placeholder="Tgl. Keluar" class="form-control date" readonly='readonly' name="tglkeluar" id="tglkeluar" value="">
                                    </div>
                                </div>
                                <div class="separator">&nbsp;</div>
                                <div class="row" style="border:1px solid #000000;margin-left:5px;margin-right:5px;border-bottom:none;">
                                    <div class="col-md-6 col-lg-6 col-xs-12">
                                        <div class="separator">&nbsp;</div>
                                        <div class="row">
                                            <div class="col-md-12 col-lg-12 col-xs-12" style="text-align:center;border-bottom:1px solid #000000">
                                                <b>Pendapatan </b>
                                            </div>
                                        </div>
                                        <div class="separator">&nbsp;</div>
                                        <div class="row">
                                            <div class="col-md-5 col-lg-4 col-xs-12">
                                                <b>Gaji Pokok </b>
                                            </div>
                                            <div class="col-md-6 col-lg-5 col-xs-12">
                                                <input type="text" class="form-control number currency right" name="gapok" readonly="readonly" id="gapok" value="0">
                                            </div>
                                        </div>
                                        <div class="separator">&nbsp;</div>
                                        <div class="row">
                                            <div class="col-md-5 col-lg-4 col-xs-12">
                                                <b>T. Jabatan </b>
                                            </div>
                                            <div class="col-md-6 col-lg-5 col-xs-12">
                                                <input type="text" class="form-control number currency right" name="tjabatan" id="tjabatan" value="0">
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col-md-12 col-lg-12 col-xs-12" style="text-align:right;">
                                                <label class="radio-inline">
                                                    <input type="radio" class="radio" name="status_jabatan" id="status_jabatan1" value="1" checked> <b>Harian</b>
                                                </label>
                                                <label class="radio-inline">
                                                    <input type="radio" class="radio" name="status_jabatan" id="status_jabatan2" value="2"> <b>Bulanan</b>
                                                </label>
                                            </div>
                                        </div>
                                        <div class="separator">&nbsp;</div>
                                        <div class="row">
                                            <div class="col-md-5 col-lg-4 col-xs-12">
                                                <b>T. Transport </b>
                                            </div>
                                            <div class="col-md-6 col-lg-5 col-xs-12">
                                                <input type="text" class="form-control number currency right" name="transport" id="transport" value="0">
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col-md-12 col-lg-12 col-xs-12" style="text-align:right;">
                                                <label class="radio-inline">
                                                    <input type="radio" class="radio" name="status_transport" id="status_transport1" value="1" checked> <b>Harian</b>
                                                </label>
                                                <label class="radio-inline">
                                                    <input type="radio" class="radio" name="status_transport" id="status_transport2" value="2"> <b>Bulanan</b>
                                                </label>
                                            </div>
                                        </div>
                                        <div class="separator">&nbsp;</div>
                                        <div class="row">
                                            <div class="col-md-5 col-lg-4 col-xs-12">
                                                <b>T. Makan</b>
                                            </div>
                                            <div class="col-md-6 col-lg-5 col-xs-12">
                                                <input type="text" class="form-control number currency right" name="tmakan" id="tmakan" value="0">
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col-md-12 col-lg-12 col-xs-12" style="text-align:right;">
                                                <label class="radio-inline">
                                                    <input type="radio" class="radio" name="status_makan" id="status_makan1" value="1" checked> <b>Harian</b>
                                                </label>
                                                <label class="radio-inline">
                                                    <input type="radio" class="radio" name="status_makan" id="status_makan2" value="2"> <b>Bulanan</b>
                                                </label>
                                            </div>
                                        </div>
                                        <div class="separator">&nbsp;</div>
                                        <div class="row">
                                            <div class="col-md-5 col-lg-4 col-xs-12">
                                                <b>T. JKK (prs)</b>
                                            </div>
                                            <div class="col-md-6 col-lg-5 col-xs-12">
                                                <input type="text" class="form-control number right" name="tjkk" id="tjkk" value="0">
                                            </div>
                                        </div>
                                        <div class="separator">&nbsp;</div>
                                        <div class="row">
                                            <div class="col-md-5 col-lg-4 col-xs-12">
                                                <b>T.JKM (prs)</b>
                                            </div>
                                            <div class="col-md-6 col-lg-5 col-xs-12">
                                                <input type="text" class="form-control number right" name="tjkm" id="tjkm" value="0">
                                            </div>
                                        </div>
                                        <div class="separator">&nbsp;</div>
                                        <div class="row">
                                            <div class="col-md-5 col-lg-4 col-xs-12">
                                                <b>T. JHT (prs)</b>
                                            </div>
                                            <div class="col-md-6 col-lg-5 col-xs-12">
                                                <input type="text" class="form-control number right" name="tjht" id="tjht" value="0">
                                            </div>
                                        </div>
                                        <div class="separator">&nbsp;</div>
                                        <div class="row">
                                            <div class="col-md-5 col-lg-4 col-xs-12">
                                                <b>T.JKS (prs)</b>
                                            </div>
                                            <div class="col-md-6 col-lg-5 col-xs-12">
                                                <input type="text" class="form-control number right" name="tjks" id="tjks" value="0">
                                            </div>
                                        </div>
                                        <div class="separator">&nbsp;</div>
                                        <div class="row">
                                            <div class="col-md-5 col-lg-4 col-xs-12">
                                                <b>T.JP (prs)</b>
                                            </div>
                                            <div class="col-md-6 col-lg-5 col-xs-12">
                                                <input type="text" class="form-control number right" name="tjp" id="tjp" value="0">
                                            </div>
                                        </div>
                                        <div class="separator">&nbsp;</div>
                                    </div>
                                    <div class="col-md-6 col-lg-6 col-xs-12" style="border-left:1px solid #000000">
                                        <div class="separator">&nbsp;</div>
                                        <div class="row">
                                            <div class="col-md-12 col-lg-12 col-xs-12" style="text-align:center;border-bottom:1px solid #000000">
                                                <b>Potongan </b>
                                            </div>
                                        </div>
                                        <div class="separator">&nbsp;</div>
                                        <div class="row">
                                            <div class="col-md-5 col-lg-4 col-xs-12">
                                                <b>P. Pinjaman</b>
                                            </div>
                                            <div class="col-md-6 col-lg-5   col-xs-12">
                                                <input type="text" class="form-control number currency right" name="ppinjaman" id="ppinjaman" value="0">
                                            </div>
                                        </div>
                                        <div class="separator">&nbsp;</div>
                                        <div class="row">
                                            <div class="col-md-5 col-lg-4 col-xs-12">
                                                <b>S/D. Pinjaman</b>
                                            </div>
                                            <div class="col-md-6 col-lg-5   col-xs-12">
                                                <input style="text-align:center;" type="text" class="form-control date" name="tglpinjaman" id="tglpinjaman" value="<?php echo $now; ?>">
                                            </div>
                                        </div>
                                        <div class="separator">&nbsp;</div>
                                        <div class="row">
                                            <div class="col-md-5 col-lg-4 col-xs-12">
                                                <b>P. Iuran SP</b>
                                            </div>
                                            <div class="col-md-6 col-lg-5   col-xs-12">
                                                <input type="text" class="form-control number currency right" name="piuransp" id="piuransp" value="0">
                                            </div>
                                        </div>
                                        <div class="separator">&nbsp;</div>

                                        <div class="separator">&nbsp;</div>
                                        <div class="row">
                                            <div class="col-md-5 col-lg-4 col-xs-12">
                                                <b>P. Makan</b>
                                            </div>
                                            <div class="col-md-6 col-lg-5   col-xs-12">
                                                <input type="text" class="form-control number currency right" name="pmakan" id="pmakan" value="0">
                                            </div>
                                        </div>
                                        <div class="separator">&nbsp;</div>
                                        <div class="row">
                                            <div class="col-md-5 col-lg-4 col-xs-12">
                                                <b>P. Koperasi</b>
                                            </div>
                                            <div class="col-md-6 col-lg-5   col-xs-12">
                                                <input type="text" class="form-control number currency right" name="pkoperasi" id="pkoperasi" value="0">
                                            </div>
                                        </div>
                                        <div class="separator">&nbsp;</div>
                                        <div class="row">
                                            <div class="col-md-5 col-lg-4 col-xs-12">
                                                <b>P. JKK (prs)</b>
                                            </div>
                                            <div class="col-md-6 col-lg-5 col-xs-12">
                                                <input type="text" class="form-control number right" name="pjkk" id="pjkk" value="0">
                                            </div>
                                        </div>
                                        <div class="separator">&nbsp;</div>
                                        <div class="row">
                                            <div class="col-md-5 col-lg-4 col-xs-12">
                                                <b>P. JKM (prs)</b>
                                            </div>
                                            <div class="col-md-6 col-lg-5 col-xs-12">
                                                <input type="text" class="form-control number right" name="pjkm" id="pjkm" value="0">
                                            </div>
                                        </div>
                                        <div class="separator">&nbsp;</div>
                                        <div class="row">
                                            <div class="col-md-5 col-lg-4 col-xs-12">
                                                <b>P. JHT (prs)</b>
                                            </div>
                                            <div class="col-md-6 col-lg-5 col-xs-12">
                                                <input type="text" class="form-control number right" name="pjht" id="pjht" value="0">
                                            </div>
                                        </div>
                                        <div class="separator">&nbsp;</div>
                                        <div class="row">
                                            <div class="col-md-5 col-lg-4 col-xs-12">
                                                <b>P.JKS (prs)</b>
                                            </div>
                                            <div class="col-md-6 col-lg-5 col-xs-12">
                                                <input type="text" class="form-control number right" name="pjks" id="pjks" value="0">
                                            </div>
                                        </div>
                                        <div class="separator">&nbsp;</div>
                                        <div class="row">
                                            <div class="col-md-5 col-lg-4 col-xs-12">
                                                <b>P.JP (prs)</b>
                                            </div>
                                            <div class="col-md-6 col-lg-5 col-xs-12">
                                                <input type="text" class="form-control number right" name="pjp_prs" id="pjp_prs" value="0">
                                            </div>
                                        </div>
                                        <div class="separator">&nbsp;</div>
                                        <div class="row">
                                            <div class="col-md-5 col-lg-4 col-xs-12">
                                                <b>P. JHT (kry)</b>
                                            </div>
                                            <div class="col-md-6 col-lg-5 col-xs-12">
                                                <input type="text" class="form-control number right" name="pjhtkry" id="pjhtkry" value="0">
                                            </div>
                                        </div>
                                        <div class="separator">&nbsp;</div>
                                        <div class="row">
                                            <div class="col-md-5 col-lg-4 col-xs-12">
                                                <b>P.JKS (kry)</b>
                                            </div>
                                            <div class="col-md-6 col-lg-5 col-xs-12">
                                                <input type="text" class="form-control number right" name="pjkskry" id="pjkskry" value="0">
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col-md-5 col-lg-4 col-xs-12">
                                                <b>P.JP (kry)</b>
                                            </div>
                                            <div class="col-md-6 col-lg-5 col-xs-12">
                                                <input type="text" class="form-control number right" name="pjp_kry" id="pjp_kry" value="0">
                                            </div>
                                        </div>
                                        <div class="separator">&nbsp;</div>
                                    </div>
                                </div>
                            </div>
                        </div>

                </div>

            </div>
            <div class="modal-footer">
                <button type="reset" class="btn btn-default btn-sm" data-dismiss="modal" id="btn-modal">Keluar</button>
                <input type="button" class="btn btn-primary btn-sm" id="btnSimpan" value="Simpan"></input>
                <button id="btnBatal" name="urlBatal#input-npk-id" type="button" class="btn btn-warning btn-sm" style="background-color:#C26304;">Batal Simpan</button>
                <button id="btnNew" name="urlBatal#input-npk-id" type="button" class="btn btn-success btn-sm">Tambah Baru</button>
                <button id="btn-pengalaman" type="button" class="btn btn-warning btn-sm">Pengalaman</button>
                <button id="btn-tunjangan" type="button" class="btn btn-warning btn-sm">Tambah Tunjangan / Potongan</button>
            </div>
            </form>
        </div>
        <!-- /.modal-content -->
    </div>
    <!-- /.modal-dialog -->
</div>

<div class="modal fade" id="kodept-modal" tabindex="-1" role="dialog" aria-labelledby="kodept-modal-label" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
                <br>
                <div class="input-group custom-search-form">
                    <input type="text" class="form-control" placeholder="Search..." name="filterModal" id="searchModal1" title="tbl-sel-id-mandor">
                    <span class="input-group-btn">
                        <button class="btn btn-default" type="submit" id='search_modal' title='tbl-sel-id#searchModal1'>
                            <i class="fa fa-search"></i>
                        </button>
                    </span>
                </div>
            </div>
            <div id="modal-container">
                <div class="modal-body" style="max-height:420px; overflow-y:auto; cursor:pointer;">

                    <table class="table table-hover" id="tbl-sel-id">
                        <tbody>
                            <?php
                            foreach ($site as $st) {
                                if ($st->option_level == 0 || $st->option_level == 1 || $st->option_level == 2) {
                                    echo '<tr style="background-color:#dff0d8; cursor:not-allowed;">';
                                } else {
                                    echo '<tr id="' . $st->kode_pt . '" attrname="' . $st->nama_pt . '">';
                                }

                                if ($st->option_level == 0) {
                                    echo "<td>" . $st->kode_pt . " <td>" . $st->nama_pt . "</td><td>&nbsp;</td>";
                                }

                                if ($st->option_level == 1) {
                                    echo "<td>" . $st->kode_pt . "<td style='padding-left:45px;'>" . $st->nama_pt . "</td><td>&nbsp;</td>";
                                }
                                if ($st->option_level == 2) {
                                    echo "<td>" . $st->kode_pt . "<td style='padding-left:65px;'>" . $st->nama_pt . "</td><td>&nbsp;</td>";
                                }

                                if ($st->option_level == 3) {
                                    echo "<td>" . $st->kode_pt . "<td style='padding-left:85px;'>" . $st->nama_pt . "</td><td>&nbsp;</td>";
                                }
                                echo '</tr>';
                            } ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        <!-- /.modal-content -->
    </div>
    <!-- /.modal-dialog -->
</div>


<div class="modal fade" id="bagian-modal" tabindex="-1" role="dialog" aria-labelledby="global-modal-label" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
                <br>
                <div class="input-group custom-search-form">
                    <input type="text" class="form-control" placeholder="Search..." name="filterModal" id="searchModal2" title="tbl-sel-id-mandor">
                    <span class="input-group-btn">
                        <button class="btn btn-default" type="submit" id='search_modal' title='tbl-sel-id-bag#searchModal2'>
                            <i class="fa fa-search"></i>
                        </button>
                    </span>
                </div>
            </div>
            <div id="modal-container">
                <div class="modal-body" style="max-height:420px; overflow-y:auto; cursor:pointer;">

                    <table class="table table-hover" id="tbl-sel-id-bag">
                        <tbody><?php
                                foreach ($_bagian as $bagian) {

                                    echo '<tr id="' . $bagian->bagian . '" attrname="' . $bagian->bagian . '"><td>' . $bagian->bagian . '</td></tr>';
                                }

                                ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        <!-- /.modal-content -->
    </div>
    <!-- /.modal-dialog -->
</div>

<div class="modal fade" id="pendidikan-modal" tabindex="-1" role="dialog" aria-labelledby="global-modal-label" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
                <br>
                <div class="input-group custom-search-form">
                    <input type="text" class="form-control" placeholder="Search..." name="filterModal" id="searchModal3" title="tbl-sel-id-mandor">
                    <span class="input-group-btn">
                        <button class="btn btn-default" type="submit" id='search_modal' title='tbl-sel-id-pendidikan#searchModal3'>
                            <i class="fa fa-search"></i>
                        </button>
                    </span>
                </div>
            </div>
            <div id="modal-container">
                <div class="modal-body" style="max-height:420px; overflow-y:auto; cursor:pointer;">

                    <table class="table table-hover" id="tbl-sel-id-pendidikan">
                        <tbody><?php
                                foreach ($_pendidikan as $row) {

                                    echo '<tr id="' . $row->nama . '" attrname="' . $row->nama . '"><td>' . $row->nama . '</td></tr>';
                                }

                                ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        <!-- /.modal-content -->
    </div>
    <!-- /.modal-dialog -->
</div>

<div class="modal fade" id="global-modal" tabindex="-1" role="dialog" aria-labelledby="global-modal-label" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
                <br>
                <div class="input-group custom-search-form">
                    <input type="text" class="form-control" placeholder="Search..." name="filterModal" id="searchModal1" title="tbl-sel-id-mandor">
                    <span class="input-group-btn">
                        <button class="btn btn-default" type="submit" id='search_modal' title='global-sel-id#searchModal1'>
                            <i class="fa fa-search"></i>
                        </button>
                    </span>
                </div>
            </div>
            <div id="modal-container">
                <div class="modal-body" style="max-height:420px; overflow-y:auto; cursor:pointer;">
                    <input type="hidden" id="tmp-no-lokasi">
                    <input type="text" id="temp-id-perkiraan" style="display:none;" value="" />
                    <input type="text" id="temp-id-aktivitas" style="display:none;" value="" />
                    <input type="text" id="temp-id-lokasi" style="display:none;" value="" />
                    <table class="table table-hover" id="global-sel-id">
                        <tbody>

                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        <!-- /.modal-content -->
    </div>
    <!-- /.modal-dialog -->
</div>



<!-- Form Modal -->
<!-- Form Modal -->
<form role="form" id="form1" method="POST" action="<?php echo site_url('payroll/proses_pengalaman'); ?>" class="modal-submit">
    <div class="modal fade" id="form-modal1" tabindex="-1" data-focus-on="input:first" style="display: none;">
        <div class="modal-dialog form-dialog">
            <div class="modal-content form-content">
                <div class="modal-header">
                    <div class="row">
                        <div class="col-sm-12 col-md-12 col-lg-12 col-xs-12">
                            <div class="form-inline">
                                <label style="font-size:18px;font-weight:normal;">Pengalaman</label>
                                <button id="btn-dismiss" type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-body">
                    <div class="row-fluid" id="modal-form">
                        <div id="ftop-modul">
                            <input id="fmodul" value="fsetup" style="display:none;" />
                            <input id="fmethod" name="fmethod" value="insert:all" style="display:none;" />
                        </div>
                        <div class="col-sm-12 col-md-12 col-lg-12 col-xs-12 " style="margin-top:20px;margin-left:15px;height:250px;max-height:380px; overflow-y:auto; cursor:pointer;width:100%">
                            <div class="row" id="table-row">
                                <table id="table-fixed2" class="table table-bordered table-hover" style="margin-bottom:-5px; width:98%;">
                                    <thead>
                                        <tr>
                                            <th style="width:10px;">
                                                <input type="checkbox" id="check-all" />
                                            </th>
                                            <th style="width:200px">Awal</th>
                                            <th style="width:200px">Akhir</th>
                                            <th>Perusahaan</th>
                                            <th>Jabatan</th>
                                        </tr>
                                    </thead>
                                    <tbody id="table-body1">
                                        <tr index="0">
                                            <td class="bottom">
                                                <input id="chk-box0" type="checkbox" />
                                                <div id="flag0" value="1" class="flag"></div>
                                            </td>
                                            <td>
                                                <input id="awal0" name="awal[]" class="primary-key form-control datetime" value="-">
                                            </td>
                                            <td>
                                                <input id="akhir0" name="akhir[]" class="primary-key form-control datetime" value="-">
                                            </td>
                                            <td>
                                                <input id="nama_perusahan0" name="nama_perusahan[]" class="primary-key form-control">
                                                <input id="kode_hidden0" name="kode_hidden[]" class="hidden-key form-control" style="display:none;">
                                            </td>
                                            <td><input id="nama_jabatan0" name="nama_jabatan[]" class="form-control"></td>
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
                    </div>
                </div>
                <div id="modal-footer" class="modal-footer">
                    <div class="col-sm-10 col-md-10 col-lg-9 col-xs-9" style="text-align:left;">
                        <button id="btn-fadd1" type="button" class="btn btn-primary btn-sm">
                            <p class="fa fa-plus" style="margin:0 0 0px;"></p>
                        </button>
                        <button id="btn-fclean1" type="button" class="btn btn-primary btn-sm" style="margin-right:20px;">
                            <p class="fa fa-minus" style="margin:0 0 0px;"></p>
                        </button>

                        <button id="btn-fsave1" type="button" class="btn btn-primary btn-sm">
                            <p class="fa fa-save" style="margin:0 0 0px;"></p>
                        </button>
                        <button id="btn-fdestroy1" type="button" class="btn btn-danger btn-sm">Delete</button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</form>


<form role="form" id="form2" method="POST" action="<?php echo site_url('payroll/proses_keluarga'); ?>" class="modal-submit">
    <div class="modal fade" id="form-modal2" tabindex="-1" data-focus-on="input:first" style="display: none;">
        <div class="modal-dialog form-dialog">
            <div class="modal-content form-content">
                <div class="modal-header">
                    <div class="row">
                        <div class="col-sm-12 col-md-12 col-lg-12 col-xs-12">
                            <div class="form-inline">
                                <label style="font-size:18px;font-weight:normal;">Keluarga</label>
                                <button id="btn-dismiss" type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-body">
                    <div class="row-fluid" id="modal-form">
                        <div id="ftop-modul">
                            <input id="fmodul" value="fsetup" style="display:none;" />
                            <input id="fmethod" name="fmethod" value="insert:all" style="display:none;" />
                        </div>
                        <div class="col-sm-12 col-md-12 col-lg-12 col-xs-12 " style="margin-top:20px;margin-left:15px;height:250px;max-height:380px; overflow-y:auto; cursor:pointer;width:100%">
                            <div class="row" id="table-row">
                                <table id="table-fixed2" class="table table-bordered table-hover" style="margin-bottom:-5px; width:98%;">
                                    <thead>
                                        <tr>
                                            <th style="width:10px;">
                                                <input type="checkbox" id="check-all" />
                                            </th>
                                            <th>Nama</th>
                                            <th>Tempat Lahir</th>
                                            <th style="width:200px">Tgl. Lahir</th>
                                            <th style="width:200px">Status</th>
                                            <th style="width:200px">Umur</th>
                                        </tr>
                                    </thead>
                                    <tbody id="table-body2">
                                        <tr index="0">
                                            <td class="bottom">
                                                <input id="chk-box0" type="checkbox" />
                                                <div id="flag0" value="1" class="flag"></div>
                                            </td>
                                            <td>
                                                <input id="nama0" name="nama[]" class="primary-key form-control" value="-">
                                            </td>
                                            <td>
                                                <input id="tempat_lahir0" name="tempat_lahir[]" class="primary-key form-control">
                                            </td>
                                            <td>
                                                <input id="tgl_lahir0" name="tgl_lahir[]" class="primary-key form-control datetime" value="-">
                                            </td>
                                            <td>
                                                <input id="status0" name="status[]" class="primary-key form-control">
                                            </td>
                                            <td><input id="umur0" name="umur[]" class="form-control"></td>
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
                    </div>
                </div>
                <div id="modal-footer" class="modal-footer">
                    <div class="col-sm-10 col-md-10 col-lg-9 col-xs-9" style="text-align:left;">
                        <button id="btn-fadd2" type="button" class="btn btn-primary btn-sm">
                            <p class="fa fa-plus" style="margin:0 0 0px;"></p>
                        </button>
                        <button id="btn-fclean2" type="button" class="btn btn-primary btn-sm" style="margin-right:20px;">
                            <p class="fa fa-minus" style="margin:0 0 0px;"></p>
                        </button>

                        <button id="btn-fsave2" type="button" class="btn btn-primary btn-sm">
                            <p class="fa fa-save" style="margin:0 0 0px;"></p>
                        </button>
                        <button id="btn-fdestroy2" type="button" class="btn btn-danger btn-sm">Delete</button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</form>
<form role="form" id="form3" method="POST" action="<?php echo site_url('payroll/proses_tunjanganpotongan'); ?>" class="modal-submit">
    <div class="modal fade" id="form-modal3" tabindex="-1" data-focus-on="input:first" style="display: none;">
        <div class="modal-dialog form-dialog">
            <div class="modal-content form-content">
                <div class="modal-header">
                    <div class="row">
                        <div class="col-sm-12 col-md-12 col-lg-12 col-xs-12">
                            <div class="form-inline">
                                <label style="font-size:18px;font-weight:normal;">Tunjangan / Potongan</label>
                                <button id="btn-dismiss" type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-body">
                    <div class="row-fluid" id="modal-form">
                        <div id="ftop-modul">
                            <input id="fmodul" value="fsetup" style="display:none;" />
                            <input id="fmethod" name="fmethod" value="insert:all" style="display:none;" />
                        </div>
                        <div class="col-sm-12 col-md-12 col-lg-12 col-xs-12 " style="margin-top:20px;margin-left:15px;height:250px;max-height:380px; overflow-y:auto; cursor:pointer;width:100%">
                            <div class="row" id="table-row">
                                <table id="table-fixed2" class="table table-bordered table-hover" style="margin-bottom:-5px; width:98%;">
                                    <thead>
                                        <tr>
                                            <th style="width:10px;">
                                                <input type="checkbox" id="check-all" />
                                            </th>
                                            <th>Tipe</th>
                                            <th>Status</th>
                                            <th>Perhitungan</th>
                                            <th>Nama</th>
                                            <th>Nilai</th>
                                        </tr>
                                    </thead>
                                    <tbody id="table-body3">
                                        <tr index="0">
                                            <td class="bottom">
                                                <input id="chk-box0" type="checkbox" />
                                                <div id="flag0" value="1" class="flag"></div>
                                            </td>
                                            <td>
                                                <label class="radio-inline">
                                                    <input type="radio" class="radio primary" name="t_tipe[]" id="t_tipe10" value="1" checked> Tunjangan
                                                </label>
                                                <label class="radio-inline">
                                                    <input type="radio" class="radio primary" name="t_tipe[]" id="t_tipe20" value="2">Potongan
                                                </label>
                                                <input type="hidden" id="h_tipe" name="h_tipe[]" class="form-control hidden-key" value=''>
                                            </td>
                                            <td>
                                                <label class="radio-inline">
                                                    <input type="radio" class="radio primary" name="t_status[]" id="t_status10" value="1" checked> Harian
                                                </label>
                                                <label class="radio-inline">
                                                    <input type="radio" class="radio primary" name="t_status[]" id="t_status20" value="2">Bulanan
                                                </label>
                                                <input type="hidden" id="h_status" name="h_status[]" class="form-control hidden-key" value=''>
                                            </td>
                                            <td>
                                                <label class="radio-inline">
                                                    <input type="radio" class="radio primary" name="t_hitung[]" id="t_hitung10" value="1" checked> Persentase
                                                </label>
                                                <label class="radio-inline">
                                                    <input type="radio" class="radio primary" name="t_hitung[]" id="t_hitung20" value="2">Nominal
                                                </label>
                                                <input type="hidden" id="h_hitung" name="h_hitung[]" class="form-control hidden-key" value=''>
                                            </td>
                                            <td>
                                                <input id="t_nama0" name="t_nama[]" class="form-control primary primary" value='-'>
                                                <input type="hidden" id="h_nama" name="h_nama[]" class="form-control hidden-key" value=''>
                                            </td>
                                            <td>
                                                <input id="t_nilai0" name="t_nilai[]" class="form-control currency2 primary" style='text-align:right' value="0">
                                                <input type="hidden" id="h_nilai" name="h_nilai[]" class="form-control hidden-key" value=''>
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
                    </div>
                </div>
                <div id="modal-footer" class="modal-footer">
                    <div class="col-sm-10 col-md-10 col-lg-9 col-xs-9" style="text-align:left;">
                        <button id="btn-fadd3" type="button" class="btn btn-primary btn-sm">
                            <p class="fa fa-plus" style="margin:0 0 0px;"></p>
                        </button>
                        <button id="btn-fclean3" type="button" class="btn btn-primary btn-sm" style="margin-right:20px;">
                            <p class="fa fa-minus" style="margin:0 0 0px;"></p>
                        </button>

                        <button id="btn-fsave3" type="button" class="btn btn-primary btn-sm">
                            <p class="fa fa-save" style="margin:0 0 0px;"></p>
                        </button>
                        <!-- <button id="btn-fdestroy3" type="button" class="btn btn-danger btn-sm">Delete</button> -->
                    </div>
                </div>
            </div>
        </div>
    </div>
</form>