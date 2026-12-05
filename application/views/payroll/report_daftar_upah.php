    <script>
var modalTipe = 0;
$(document).ready(function() {
// init variable global
    $("#input-date1").mask("99/99/9999",{placeholder:"dd/mm/yyyy"});
    $("#input-date2").mask("99/99/9999",{placeholder:"dd/mm/yyyy"});

    $("#btn-site").click(function() {
        showAllrow("global-sel-id");
        $.ajax({ // ajax call starts
            url: '<?php echo site_url("payroll/getSiteList"); ?>', // JQuery loads serverside.php
            dataType: 'json', // Choosing a JSON datatype
            data: null,
            success: function(data) // Variable data contains the data we get from serverside
            { 
                var dor     =   new Array;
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
                            //$('#global-sel-id').append('<tr style="background-color:#dff0d8; cursor:not-allowed;">');
                            html += '<tr style="background-color:#dff0d8; cursor:not-allowed;">';
                        }else{
                           // $('#global-sel-id').append('<tr>');
                            html += '<tr>';
                        }

                        if (dor["option_level"] == 0) {
                            //$('#global-sel-id').append("<td>"+dor["kode_pt"]+" <td>"+dor["nama_pt"]+"</td><td>&nbsp;</td>");
                            html += "<td>"+dor["kode_pt"]+" <td>"+dor["nama_pt"]+"</td>";
                        };
                        
                        if(dor["option_level"] == 1){
                            //$('#global-sel-id').append("<td>"+dor["kode_pt"]+" <td style='padding-left:45px;'>"+dor["nama_pt"]+"</td><td>&nbsp;</td>");
                            html += "<td>"+dor["kode_pt"]+" <td style='padding-left:45px;'>"+dor["nama_pt"]+"</td>";
                        }

                        if(dor["option_level"] == 2){
                            //$('#global-sel-id').append("<td>"+dor["kode_pt"]+"<td style='padding-left:65px;'>"+dor["nama_pt"]+"</td><td>&nbsp;</td>");
                            html += "<td>"+dor["kode_pt"]+"<td style='padding-left:65px;'>"+dor["nama_pt"]+"</td>";
                        }

                        if(dor["option_level"] == 3){
                            //$('#global-sel-id').append("<td>"+dor["kode_pt"]+"<td style='padding-left:85px;'>"+dor["nama_pt"]+"</td><td>&nbsp;</td>");
                            html += "<td>"+dor["kode_pt"]+"<td style='padding-left:85px;'>"+dor["nama_pt"]+"</td><td style='display:none;'>"+dor["option_level"]+"</td>";
                        }
                        //$('#global-sel-id').append('</tr>');
                        html += "</tr>";  
                    });
                    $('#global-sel-id').append(html);
                    $('#global-sel-id').append('</tbody>');
                    $('#global-modal').modal('show');
                    modalTipe = '0';  
                }else{
                    alert('Site tidak memiliki mandor!');
                }
            }
        }); 
    });

    $("#btn-mandor").click(function() {
        showAllrow("global-sel-id");
        var site_id = $('#input-site-id').val();
        if (site_id.length == 0) {
            var site_id = "-";
        };
        $.ajax({ // ajax call starts
                url: '<?php echo site_url("payroll/getKemandoranHeader"); ?>/'+site_id, // JQuery loads serverside.php
                dataType: 'json', // Choosing a JSON datatype
                data: null,
                success: function(data) // Variable data contains the data we get from serverside
                { 
                    var dor     =   new Array;
                    var n = data.data.length;
                    if (n != 0) {
                        $('#global-modal-label').text('Mandor / KEL.');
                        $('#global-sel-id').html('');
                        $('#global-sel-id').append('<tbody>');
                        $.each(data.data, function(i,row){
                            dor["no_npk"]    = $.trim(row.no_npk);
                            dor["kode_dept"] = $.trim(row.kode_dept);
                            dor["nama"]      = $.trim(row.nama);
                            dor["status_gaji"]      = $.trim(row.status_gaji);

                            $('#global-sel-id').append('<tr><td>'+dor["no_npk"]+'</td><td>'+dor["nama"]+'</td><td style="display:none;">'+dor["kode_dept"]+'</td><td>'+dor["status_gaji"]+'</td></tr>');
                        });
                        $('#global-sel-id').append('</tbody>');
                        $('#global-modal').modal('show');
                        modalTipe = '1';  
                    }else{
                        alert('Site tidak memiliki mandor!');
                    }
                }
        }); 
    });

    $("#input-mandor-id").change(function() {
        var mandor = $('#input-mandor-id').val();
        if (mandor.length > 0) {
            $.ajax({ // ajax call starts
                url: '<?php echo site_url("payroll/getChangeMandor"); ?>/'+mandor, // JQuery loads serverside.php
                dataType: 'json', // Choosing a JSON datatype
                data: null,
                success: function(data) // Variable data contains the data we get from serverside
                { 
                    var dor     =   new Array;
                    var n = data.changeMandor.length;
                    if (n != 0) {
                        $.each(data.changeMandor, function(i,row){
                            dor["nama"]      = $.trim(row.nama);
                            $('#input-mandor-name').val(dor["nama"]);
                        });
                    }else{
                        $('#input-mandor-name').val('');
                    }
                }
            });
        }else{
            $('#input-mandor-name').val('');
        }
    });

    $("#btn-npk" ).click(function() {
        showAllrow("global-sel-id");
        var site_id = $('#input-site-id').val();
        var mandor_id = $('#input-mandor-id').val();
        if (site_id.length == 0) {
            var site_id = "-";
        };
        if (mandor_id.length == 0) {
            var mandor_id = "-";
        };
        $.ajax({ // ajax call starts
                url: '<?php echo site_url("payroll/getBioMandor"); ?>/'+site_id+'/'+mandor_id, // JQuery loads serverside.php
                dataType: 'json', // Choosing a JSON datatype
                data: null,
                success: function(data) // Variable data contains the data we get from serverside
                { 
                    var dor     =   new Array;
                    var n = data.dataBiodataPerMandor.length;
                    if (n != 0) {
                        $('#global-modal-label').text('NPK Anggota.');
                        $('#global-sel-id').html('');
                        $('#global-sel-id').append('<tbody>');
                        $.each(data.dataBiodataPerMandor, function(i,row){
                            dor["no_npk"]    = $.trim(row.no_npk);
                            dor["nama"]      = $.trim(row.nama);

                            $('#global-sel-id').append('<tr><td>'+dor["no_npk"]+'</td><td>'+dor["nama"]+'</td></tr>');
                        });
                        $('#global-sel-id').append('</tbody>');
                        $('#global-modal').modal('show');
                        modalTipe = '2';  
                    }else{
                        alert('Mandor tidak memiliki member!');
                    }
                }
            }); 
    });

    $("#input-npk-id").change(function() {
        var npk = $('#input-npk-id').val();
        if (npk.length > 0) {
            $.ajax({ // ajax call starts
                url: '<?php echo site_url("payroll/getChangeBioMandor"); ?>/1/'+npk, // JQuery loads serverside.php
                dataType: 'json', // Choosing a JSON datatype
                data: null,
                success: function(data) // Variable data contains the data we get from serverside
                { 
                    var dor     =   new Array;
                    var n = data.changeBioMandor.length;
                    if (n != 0) {
                        $.each(data.changeBioMandor, function(i,row){
                            dor["nama"]      = $.trim(row.nama);
                            $('#input-nama-id').val(dor["nama"]);
                        });
                    }else{
                        $('#input-nama-id').val('');
                    }
                }
            });
        }else{
            $('#input-nama-id').val('');
        }
    });

    $("#btn-nama" ).click(function() {
        showAllrow("global-sel-id");
        var site_id = $('#input-site-id').val();
        var mandor_id = $('#input-mandor-id').val();
        if (site_id.length == 0) {
            var site_id = "-";
        };
        if (mandor_id.length == 0) {
            var mandor_id = "-";
        };
        $.ajax({ // ajax call starts
                url: '<?php echo site_url("payroll/getBioMandor"); ?>/'+site_id+'/'+mandor_id, // JQuery loads serverside.php
                dataType: 'json', // Choosing a JSON datatype
                data: null,
                success: function(data) // Variable data contains the data we get from serverside
                { 
                    var dor     =   new Array;
                    var n = data.dataBiodataPerMandor.length;
                    if (n != 0) {
                        $('#global-modal-label').text('NPK Anggota.');
                        $('#global-sel-id').html('');
                        $('#global-sel-id').append('<tbody>');
                        $.each(data.dataBiodataPerMandor, function(i,row){
                            dor["no_npk"]    = $.trim(row.no_npk);
                            dor["nama"]      = $.trim(row.nama);

                            $('#global-sel-id').append('<tr><td style="display:none;">'+dor["no_npk"]+'</td><td>'+dor["nama"]+'</td></tr>');
                        });
                        $('#global-sel-id').append('</tbody>');
                        $('#global-modal').modal('show');
                        modalTipe = '2';  
                    }else{
                        alert('Mandor tidak memiliki member!');
                    }
                }
            }); 
    });

    $("#input-nama-id").change(function() {
        var nama = $('#input-nama-id').val();
        if (nama.length > 0) {
            $.ajax({ // ajax call starts
                url: '<?php echo site_url("payroll/getChangeBioMandor"); ?>/2/'+nama, // JQuery loads serverside.php
                dataType: 'json', // Choosing a JSON datatype
                data: null,
                success: function(data) // Variable data contains the data we get from serverside
                { 
                    var dor     =   new Array;
                    var n = data.changeBioMandor.length;
                    if (n != 0) {
                        $.each(data.changeBioMandor, function(i,row){
                            dor["no_npk"]      = $.trim(row.no_npk);
                            $('#input-npk-id').val(dor["no_npk"]);
                        });
                    }else{
                        $('#input-npk-id').val('');
                    }
                }
            });
        }else{
            $('#input-npk-id').val('');
        }
    });
    
    $("#btn-kdAct" ).click(function() {
        showAllrow("global-sel-id");
        var site_id = $('#input-site-id').val();
        if (site_id.length == 0) {
            var site_id = "-";
        };
        $.ajax({ // ajax call starts
                url: '<?php echo site_url("payroll/getActSite"); ?>/'+site_id, // JQuery loads serverside.php
                dataType: 'json', // Choosing a JSON datatype
                data: null,
                success: function(data) // Variable data contains the data we get from serverside
                { 
                    var dor     =   new Array;
                    var n = data.dataActSite.length;
                    if (n != 0) {
                        $('#global-modal-label').text('List Aktfitas.');
                        $('#global-sel-id').html('');
                        $('#global-sel-id').append('<tbody>');
                        $.each(data.dataActSite, function(i,row){
                            dor["kode_activity"]    = $.trim(row.kode_activity);
                            dor["nama_pekerjaan"]   = $.trim(row.nama_pekerjaan);

                            $('#global-sel-id').append('<tr><td>'+dor["kode_activity"]+'</td><td>'+dor["nama_pekerjaan"]+'</td></tr>');
                        });
                        $('#global-sel-id').append('</tbody>');
                        $('#global-modal').modal('show');
                        modalTipe = '3';  
                    }else{
                        alert('Tidak Ada Aktifitas!');
                    }
                }
            }); 
    });

    $("#input-kdAct-id").change(function() {
        $('#input-block-id').val('');
    });

    $("#btn-block" ).click(function() {
        showAllrow("global-sel-id");
        var site_id = $('#input-site-id').val();
        var act_id = $('#input-kdAct-id').val();
        var act_name = $('#input-nameAct-id').val();
        if (site_id.length == 0) {
            var site_id = "-";
        };
        if (act_id.length == 0) {
            var act_id = "-";
        };

        if (act_name.length == 0) {
            var act_name = "-";
        };
        $.ajax({ // ajax call starts
            url: '<?php echo site_url("payroll/getBlockAct"); ?>/'+site_id+'/'+act_id+'/'+act_name, // JQuery loads serverside.php
            dataType: 'json', // Choosing a JSON datatype
            data: null,
            success: function(data) // Variable data contains the data we get from serverside
            { 
                var dor     =   new Array;
                var n = data.dataBlockAct.length;
                if (n != 0) {
                    $('#global-modal-label').text('List Block.');
                    $('#global-sel-id').html('');
                    $('#global-sel-id').append('<tbody>');
                    $.each(data.dataBlockAct, function(i,row){
                        dor["kode_blok"]    = $.trim(row.kode_blok);

                        $('#global-sel-id').append('<tr><td>'+dor["kode_blok"]+'</td></tr>');
                    });
                    $('#global-sel-id').append('</tbody>');
                    $('#global-modal').modal('show');
                    modalTipe = '4';  
                }else{
                    alert('Tidak Ada Block!');
                }
            }
        }); 
    });

    $("#btn-nameAct" ).click(function() {
        showAllrow("global-sel-id");
        var site_id = $('#input-site-id').val();
        var act_id = $('#input-kdAct-id').val();
        if (site_id.length == 0) {
            var site_id = "-";
        };
        if (act_id.length == 0) {
            var act_id = "-";
        };

        $.ajax({ // ajax call starts
            url: '<?php echo site_url("payroll/getPekerjaanAct"); ?>/'+site_id+'/'+act_id, // JQuery loads serverside.php
            dataType: 'json', // Choosing a JSON datatype
            data: null,
            success: function(data) // Variable data contains the data we get from serverside
            { 
                var dor     =   new Array;
                var n = data.dataPekerjaanAct.length;
                if (n != 0) {
                    $('#global-modal-label').text('Nama Aktifitas.');
                    $('#global-sel-id').html('');
                    $('#global-sel-id').append('<tbody>');
                    $.each(data.dataPekerjaanAct, function(i,row){
                        dor["kode_activity"]    = $.trim(row.kode_activity);
                        dor["nama_pekerjaan"]   = $.trim(row.nama_pekerjaan);

                        $('#global-sel-id').append('<tr><td>'+dor["kode_activity"]+'</td><td>'+dor["nama_pekerjaan"]+'</td></tr>');
                    });
                    $('#global-sel-id').append('</tbody>');
                    $('#global-modal').modal('show');
                    modalTipe = '5';  
                }else{
                    alert('Tidak Ada Aktifitas!');
                }
            }
        }); 
    });

    $("#input-nameAct-id").change(function() {
        $('#input-block-id').val('');
    });
    
    $("#btn-user" ).click(function() {
        showAllrow("global-sel-id");
        $.ajax({ // ajax call starts
            url: '<?php echo site_url("setup/getUserId"); ?>', // JQuery loads serverside.php
            dataType: 'json', // Choosing a JSON datatype
            data: null,
            success: function(data) // Variable data contains the data we get from serverside
            { 
                var dor     =   new Array;
                var n = data.dataUserId.length;
                if (n != 0) {
                    $('#global-modal-label').text('Aktif User');
                    $('#global-sel-id').html('');
                    $('#global-sel-id').append('<tbody>');
                    $.each(data.dataUserId, function(i,row){
                        dor["id_user"]    = $.trim(row.id_user);
                        dor["npk"]   = $.trim(row.npk);

                        $('#global-sel-id').append('<tr><td style="display:none;">'+dor["id_user"]+'</td><td>'+dor["npk"]+'</td></tr>');
                    });
                    $('#global-sel-id').append('</tbody>');
                    $('#global-modal').modal('show');
                    modalTipe = '6';  
                }else{
                    alert('Tidak Ada User!');
                }
            }
        }); 
    });
    
    $("#input-bahk-id").click(function() {
        $("#btn-bahk").trigger("click");
    });

    $("#btn-bahk").click(function() {
        showAllrow("global-sel-id");
        var site_id = $('#input-site-id').val();
        if (site_id.length == 0) {
            var site_id = "-";
        };
        $.ajax({ // ajax call starts
                url: '<?php echo site_url("payroll/get_list_ba"); ?>/'+site_id, // JQuery loads serverside.php
                dataType: 'json', // Choosing a JSON datatype
                data: null,
                success: function(data) // Variable data contains the data we get from serverside
                { 
                    var dor     =   new Array;
                    var n = data.data.length;
                    if (n != 0) {
                        $('#global-modal-label').text('NO BAHK.');
                        $('#global-sel-id').html('');
                        $('#global-sel-id').append('<tbody>');
                        $.each(data.data, function(i,row){
                            dor["no_ba"]    = $.trim(row.no_ba);
                            dor["periode_awal"]    = $.trim(row.periode_awal);
                            dor["periode_akhir"]    = $.trim(row.periode_akhir);
                            if(row.status_gaji =='1'){
                                status_gaji='Bulanan';
                            }else{
                                status_gaji='HARIAN';
                            }
                            $('#global-sel-id').append('<tr><td>'+dor["no_ba"]+'</td><td>'+dor["periode_awal"]+'</td><td>'+dor["periode_akhir"]+'</td><td style="display:none">'+row.status_gaji+'</td><td>'+status_gaji+'</td></tr>');
                        });
                        $('#global-sel-id').append('</tbody>');
                        $('#global-modal').modal('show');
                        modalTipe = '7';  
                    }else{
                        alert('Site tidak memiliki NOMOR BAHK!');
                    }
                }
        }); 
    });

    $('#btn-submit2').click(function(){;
        $("#aksi").val($(this).val());
    });

    $('#btn-submit3').click(function(){;
        $("#aksi").val($(this).val());
    });

    $('#btn-submit12').click(function(){;
        $("#aksi").val($(this).val());
    });

    $('#btn-submit6').click(function(){;
        $("#aksi").val($(this).val());
    });

    $('#btn-submit7').click(function(){;
        $("#aksi").val($(this).val());
    });
    $('#btn-submit5').click(function(){;
        $("#aksi").val($(this).val());
    });
    $('#btn-submit20').click(function(){;
        $("#aksi").val($(this).val());
    });
    $('#btn-submit21').click(function(){;
        $("#aksi").val($(this).val());
    });
    
    $(document).on('click', '#global-sel-id tr' ,function() {
        var row = $(this).find('td').map(function() {
           return $(this).text();
        }).get();

        if (modalTipe == 0) {
            if (typeof row[2] !== "undefined") {
                $('#input-site-id').val($.trim(row[0]));
                $('#input-site-name').val($.trim(row[1]));

                $('#input-mandor-id').val('');
                $('#input-mandor-name').val('');

                $('#input-npk-id').val('');
                $('#input-nama-id').val('');

                $('#input-kdAct-id').val('');
                $('#input-nameAct-id').val('');
                $('#input-block-id').val('');

                $('#global-modal').modal('hide');
            }
        }else if (modalTipe == 1) {
            if (typeof row[0] !== "undefined") {
                $('#input-mandor-id').val($.trim(row[0]));
                $('#input-mandor-name').val($.trim(row[1]));

                $('#input-npk-id').val('');
                $('#input-nama-id').val('');

                $('#input-kdAct-id').val('');
                $('#input-nameAct-id').val('');
                $('#input-block-id').val('');

                $('#global-modal').modal('hide');
            }
        }else if (modalTipe == 2) {
            if (typeof row[0] !== "undefined") {
                $('#input-npk-id').val($.trim(row[0]));
                $('#input-nama-id').val($.trim(row[1]));
                $('#global-modal').modal('hide');
            }
        }else if (modalTipe == 3) {
            if (typeof row[0] !== "undefined") {
                $('#input-kdAct-id').val($.trim(row[0]));
                $('#input-nameAct-id').val('');
                $('#input-block-id').val('');
                $('#global-modal').modal('hide');
            }
        }else if (modalTipe == 4) {
            if (typeof row[0] !== "undefined") {
                $('#input-block-id').val($.trim(row[0]));
                $('#global-modal').modal('hide');
            }
        }else if (modalTipe == 5) {
            if (typeof row[0] !== "undefined") {
                $('#input-nameAct-id').val($.trim(row[1]));
                $('#input-block-id').val('');
                $('#global-modal').modal('hide');
            }
        }else if (modalTipe == 6) {
            if (typeof row[0] !== "undefined") {
                $('#input-user-id').val($.trim(row[1]));
                $('#global-modal').modal('hide');
            }
        }else if (modalTipe == 7) {
            if (typeof row[0] !== "undefined") {
                $('#input-bahk-id').val($.trim(row[0]));
                $('#periodeAwal').val($.trim(row[1]));
                $('#periodeAkhir').val($.trim(row[2]));
                $('#input-date1').val($.trim(row[1]));
                $('#input-date2').val($.trim(row[2]));
                $("#optionsRadioStatus"+$.trim(row[3])).prop('checked', true);
                $('#global-modal').modal('hide');
            }
        }
    });

    // $("a[id^='cetak-action']").click(function() {
    //     var url =$('#urlCetak').val();  
    //     var site_id = $('#input-site-id').val();
    //     var noBAHK = $('#input-bahk-id').val();
    //     var periodeAwal = $('#periodeAwal').val();
    //     var periodeAkhir = $('#periodeAkhir').val();
    //     var type = $(this).attr('name');

    //     periodeAwal = periodeAwal.replace(new RegExp("/", 'g'),"-");
    //     periodeAkhir = periodeAkhir.replace(new RegExp("/", 'g'),"-");    
    //     noBAHK = noBAHK.replace(new RegExp("/", 'g'),"_");

    //     var url = url+'/'+noBAHK+'/'+periodeAwal+'/'+periodeAkhir+'/'+'2'+'/'+type+'/1';
    //     window.open(url);
    // });
    
});


</script>
<h1 class="page-header" style="margin-top:20px;">Laporan Daftar Upah</h1>
<div class="panel panel-default" style="margin-top:40px;">
    <input type="hidden" id="urlCetak" value="<?php echo site_url('payroll/cetakProsesGaji');?>">  
    <div class="panel-heading">
        <div class="form-inline">
            <center>
                <label style="font-size:24px;" class="header-label">Laporan Daftar Upah</label>
            </center>
        </div>
    </div>
    <div class="panel-body">
        <form action="<?php echo site_url('payroll/cetak_report_upah'); ?>" method="POST" attr="header" target="_blank" class='report_form'>
            <div class="row" >
                <div class="col-md-8 col-lg-12 col-xs-12 col-sm-12">
                    <div class="pembungkus">
                        <div class="row">
                            <div class="col-sm-12 col-md-12 col-lg-12 col-xs-12">
                                <div class="form-inline pembungkus-lokasi" style="float:left;">
                                    <label>Domisili &nbsp;&nbsp;&nbsp;&nbsp;: </label>
                                    <div class="form-group">
                                        <label class="radio-inline">
                                            <input type="radio" name="optionDomisili" id="optionDomisili1" value="1">HO
                                        </label>
                                        <label class="radio-inline">
                                            <input type="radio" name="optionDomisili" id="optionDomisili2" value="2" checked>SITE
                                        </label>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="separator">&nbsp;</div>
            <div class="separator">&nbsp;</div>
            <div class="separator">&nbsp;</div>
            <div class="separator">&nbsp;</div>
            <div class="row" >
                <div class="col-md-8 col-xs-12">
                    <div class="form-group">
                        <table>
                            <tr>
                                <td><label style="width:120px;">PT / SITE</label></td>
                                <td><label style="width:20px;">:</label></td>
                                <td>
                                    <div class="input-group custom-search-form col-lg-6">
                                        <input class="form-control" id="input-site-id" name="input-site" readonly="readonly" style=" cursor:pointer !important; background-color:white !important;">
                                        <span class="input-group-btn">
                                            <button id="btn-site" class="btn btn-default" type="button">
                                                <i class="fa fa-chevron-down"></i>
                                            </button>
                                        </span>
                                    </div>
                                </td>
                                <td style="padding-left:20px;">
                                    <input class="form-control" readonly="readonly" id="input-site-name" style="width:auto; cursor:none !important; background-color:white !important;" value="PT. C B S - SITE NASSAL (INTI)">
                                </td>
                            </tr>
                        </table>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-md-8 col-lg-12 col-sm-12 col-xs-8">
                    <div class="form-group">
                        <table>
                            <tr>
                                <td><label style="width:120px;">MANDOR / KEL.</label></td>
                                <td><label style="width:20px;">:</label></td>
                                <td>
                                   <div class="input-group custom-search-form">
                                        <input class="form-control" id="input-mandor-id" name="input-mandor" style="width:145px;"  value="">
                                        <span class="input-group-btn">
                                            <button id="btn-mandor" class="btn btn-default" type="button">
                                                <i class="fa fa-chevron-down"></i>
                                            </button>
                                        </span>
                                    </div>
                                </td>
                                <td style="padding-left:20px;">
                                    <input class="form-control" readonly="readonly" id="input-mandor-name" style="width:auto; cursor:none !important; background-color:white !important;" value="">
                                </td>
                            </tr>
                        </table>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-md-8 col-xs-12 col-lg-12 col-sm-12">
                    <div class="form-group">
                        <table>
                            <tr style="height:40px;">
                                <td><label style="width:120px;">Status Aktivitas</label></td>
                                <td><label style="width:20px;">:</label></td>
                                <td style="border: 1px solid;">
                                    <div class="form-group" style="text-align:left;padding-left:10px;padding-right:10px">
                                        <?php if ($is_pay_bulanan == "t" && $is_pay_aktivitas == "f") {?>
                                        <label class="radio-inline">
                                            <input type="radio" name="optionsRadioStatus" id="optionsRadioStatus1" value="1" checked>Tidak
                                        </label>
                                        <?php } else if($is_pay_aktivitas== 't' && $is_pay_bulanan == "f") {?>
                                        <label class="radio-inline">
                                            <input type="radio" name="optionsRadioStatus" id="optionsRadioStatus2" value="2" checked>Ya
                                        </label>
                                        <?php } else if($is_pay_aktivitas== 't' && $is_pay_bulanan == "t") {?>
                                        <label class="radio-inline">
                                            <input type="radio" name="optionsRadioStatus" id="optionsRadioStatus1" value="1">Tidak
                                        </label>
                                        <label class="radio-inline">
                                            <input type="radio" name="optionsRadioStatus" id="optionsRadioStatus2" value="2" checked>Ya
                                        </label>
                                        <?php } else { ?>
                                        <label class="radio-inline">
                                            <input type="radio" name="optionsRadioStatus" id="optionsRadioStatus2" value="2" checked>Ya
                                        </label>
                                        <?php } ?>
                                       <!--  <label class="radio-inline">
                                            <input type="radio" name="optionsRadioStatus" id="optionsRadioStatusA" value="1">Tidak
                                        </label>
                                        <label class="radio-inline">
                                            <input type="radio" name="optionsRadioStatus" id="optionsRadioStatusB" value="2" checked>Ya
                                        </label> -->
                                        <input type="text" id="status" name="status" value="2" style="display:none";/>
                                    </div>
                                </td>
                            </tr>
                        </table>
                    </div>
                </div>
            </div>
            <div class="row" style="margin-bottom:10px; ">
                <div class="col-md-8 col-xs-12 col-lg-12 col-sm-12">
                    <div class="form-group">
                        <table>
                            <tr style="height:60px;">
                                <td><label style="width:120px;">Lokasi</label></td>
                                <td><label style="width:20px;">:</label></td>
                                <td style="border: 1px solid;padding-left:10px;padding-right:10px;">
                                    <div class="form-group" style="text-align:center;">
                                        <label class="radio-inline">
                                            <input type="radio" name="optionsRadioDept" id="optionsRadioDept1" value="1">Tanaman
                                        </label>
                                        <label class="radio-inline">
                                            <input type="radio" name="optionsRadioDept" id="optionsRadioDept2" value="2">Teknik
                                        </label>
                                        <label class="radio-inline">
                                            <input type="radio" name="optionsRadioDept" id="optionsRadioDept3" value="3">Umum
                                        </label>
                                        <label class="radio-inline">
                                            <input type="radio" name="optionsRadioDept" id="optionsRadioDept4" value="4">Pabrik
                                        </label>
                                        <label class="radio-inline">
                                            <input type="radio" name="optionsRadioDept" id="optionsRadioDept5" value="5">CSR
                                        </label>
                                        <label class="radio-inline">
                                            <input type="radio" name="optionsRadioDept" id="optionsRadioDept6" value="6">GIS
                                        </label>
                                        <label class="radio-inline">
                                            <input type="radio" name="optionsRadioDept" id="optionsRadioDept7" value="7">SPI
                                        </label>
                                        <label class="radio-inline">
                                            <input type="radio" name="optionsRadioDept" id="optionsRadioDept8" value="8" checked="checked">Semua
                                        </label>
                                        <input type="text" id="jenisDept" name="jenisDept" value="1" style="display:none";/>
                                    </div>
                                </td>
                            </tr>
                        </table>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-md-8">
                    <div class="form-group">
                        <table>
                            <tr>
                                <td><label style="width:120px;">NPK Anggota.</label></td>
                                <td><label style="width:20px;">:</label></td>
                                <td>
                                    <div class="input-group custom-search-form">
                                        <input class="form-control" id="input-npk-id" name="input-npk" style="width:145px;"  value="">
                                        <span class="input-group-btn">
                                            <button id="btn-npk" class="btn btn-default" type="button">
                                                <i class="fa fa-chevron-down"></i>
                                            </button>
                                        </span>
                                    </div>
                                </td>
                            </tr>
                        </table>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-md-8">
                    <div class="form-group">
                        <table>
                            <tr>
                                <td><label style="width:120px;">Nama</label></td>
                                <td><label style="width:20px;">:</label></td>
                                <td>
                                    <div class="input-group custom-search-form">
                                        <input class="form-control" id="input-nama-id" name="input-nama" style="width:145px;"  value="">
                                        <span class="input-group-btn">
                                            <button id="btn-nama" class="btn btn-default" type="button">
                                                <i class="fa fa-chevron-down"></i>
                                            </button>
                                        </span>
                                    </div>
                                </td>
                            </tr>
                        </table>
                    </div>
                </div>
            </div>
            <div class="row" style="margin-bottom:10px;">
                <div class="col-md-8">
                    <div class="form-group">
                        <table>
                            <tr>
                                <td><label style="width:120px;">Jenis Kelamin</label></td>
                                <td><label style="width:20px;">:</label></td>
                                <td style="border: 1px solid;">
                                    <div class="form-group" style="width:180px;text-align:left;padding-left:10px;">
                                        <div class="radio">
                                            <label>
                                                <input type="radio" name="optionsRadioKelamin" id="optionsRadioKelamin1" value="1">Laki - Laki
                                            </label>
                                        </div>
                                        <div class="radio">
                                            <label>
                                                <input type="radio" name="optionsRadioKelamin" id="optionsRadioKelamin2" value="2">Perempuan
                                            </label>
                                        </div>
                                        <div class="radio">
                                            <label>
                                                <input type="radio" name="optionsRadioKelamin" id="optionsRadioKelamin3" value="3" checked>Keseluruhan
                                            </label>
                                        </div>
                                    </div>
                                </td>
                            </tr>
                        </table>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-md-8">
                    <div class="form-group">
                        <table>
                            <tr>
                                <td><label style="width:120px;">Tgl Transaksi</label></td>
                                <td><label style="width:20px;">:</label></td>
                                <td>
                                    <input id="input-date1" name="input-date1" class="form-control date" style="width:150px; cursor:pointer !important; background-color:white !important;" value="<?php echo date('01/m/Y'); ?>">
                                </td>
                                <td><label style="width:40px;text-align:center;">s/d</label></td>
                                <td>
                                    <input id="input-date2" name="input-date2" class="form-control date" style="width:150px; cursor:pointer !important; background-color:white !important;" value="<?php echo date('t/m/Y'); ?>">
                                </td>
                            </tr>
                        </table>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-md-8 col-xs-12">
                    <div class="form-group">
                        <table>
                            <tr>
                                <td><label style="width:120px;">Kode Aktifitas</label></td>
                                <td><label style="width:20px;">:</label></td>
                                <td>
                                    <div class="input-group custom-search-form">
                                        <input class="form-control" id="input-kdAct-id" name="input-kdAct" style="width:145px;"  value="">
                                        <span class="input-group-btn">
                                            <button id="btn-kdAct" class="btn btn-default" type="button">
                                                <i class="fa fa-chevron-down"></i>
                                            </button>
                                        </span>
                                    </div>
                                </td>
                                <td><label style="width:120px;margin-left:20px;">Lokasi / Blok</label></td>
                                <td><label style="width:20px;">:</label></td>
                                <td>
                                    <div class="input-group custom-search-form">
                                        <input class="form-control" id="input-block-id" name="input-block" value="">
                                        <span class="input-group-btn">
                                            <button id="btn-block" class="btn btn-default" type="button">
                                                <i class="fa fa-chevron-down"></i>
                                            </button>
                                        </span>
                                    </div>
                                </td>
                            </tr>
                        </table>
                    </div>
                </div>
            </div>
            <div class="row" style="margin-bottom:10px;">
                <div class="col-md-8 col-xs-12">
                    <div class="form-group">
                        <table>
                            <tr>
                                <td><label style="width:120px;">Nama Aktivitas</label></td>
                                <td><label style="width:20px;">:</label></td>
                                <td>
                                    <div class="input-group custom-search-form">
                                        <input class="form-control" id="input-nameAct-id" name="input-nameAct" value="">
                                        <span class="input-group-btn">
                                            <button id="btn-nameAct" class="btn btn-default" type="button">
                                                <i class="fa fa-chevron-down"></i>
                                            </button>
                                        </span>
                                    </div>
                                </td>
                            </tr>
                        </table>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-md-8">
                    <div class="form-group">
                        <table>
                            <tr style="height:50px;">
                                <td><label style="width:120px;">ID User.</label></td>
                                <td><label style="width:20px;">:</label></td>
                                <td>
                                    <div class="input-group custom-search-form">
                                        <input class="form-control" id="input-user-id" name="input-user" style="width:145px;"  value="">
                                        <span class="input-group-btn">
                                            <button id="btn-user" class="btn btn-default" type="button">
                                                <i class="fa fa-chevron-down"></i>
                                            </button>
                                        </span>
                                    </div>
                                </td>
                            </tr>
                        </table>
                    </div>
                </div>
            </div>
            <div class="row-fluid">
                <!--LEFT COL-->
                <div class="col-md-6">
                    <div class="pembungkus" >
                        <div class="row" style="padding-bottom:14px;">
                            <div class="col-md-8">
                                <div class="form-inline pembungkus-lokasi" style="float:left;">
                                    <label>Inti / Plasma : &nbsp;</label>
                                    <div class="form-group">
                                        <label class="radio-inline">
                                            <input type="radio" name="optionLokasi" id="optionLokasi1" value="1" checked>Inti
                                        </label>
                                        <label class="radio-inline">
                                            <input type="radio" name="optionLokasi" id="optionLokasi2" value="2">Plasma
                                        </label>
                                        <label class="radio-inline">
                                            <input type="radio" name="optionLokasi" id="optionLokasi2" value="2">Seluruhnya
                                        </label>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <!--RIGHT COL-->
                <div class="col-md-6">
                    <div class="pembungkus">
                        <div class="row">
                            <div class="col-md-9">
                                <label>Nomor BAHK.</label>
                                <div class="input-group custom-search-form">
                                    <input id="input-bahk-id" name="input-bahk-id" class="form-control" readonly="readonly" style="cursor:pointer !important; background-color:white !important;" value="<?php if(isset($no_so)){ echo $no_so; } ?>">
                                    <span class="input-group-btn">
                                        <button id="btn-bahk" class="btn btn-default" type="button">
                                            <i class="fa fa-chevron-down"></i>
                                        </button>
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="row" style="margin-top:120px;">
                 <div class="col-md-6" >
                    <input type="text" id="aksi" name="aksi" value="0" />
                    <button id="btn-submit1" value="1" type="button" class="btn btn-primary report-modal" data-toggle="tooltip" data-placement="top" title="Cetak Detail Aktivitas Kemandoran">
                        <p class="fa fa-file-text" style="margin:0 0 0px;"></p>
                    </button>
                    <button id="btn-submit2" value="2" type="submit" class="btn btn-primary" data-toggle="tooltip" data-placement="top" title="Cetak Detail Aktivitas Karyawan (KHL)" style="margin-left:5px;">
                        <p class="fa fa-file-text" style="margin:0 0 0px;"></p>
                    </button>
                    <button id="btn-submit3" value="3" type="submit" class="btn btn-primary " style="margin-left:5px;" data-toggle="tooltip" data-placement="top" title="Cetak Detail Aktivitas Karyawan (KHT)">
                        <p class="fa fa-file-text" style="margin:0 0 0px;"></p>
                    </button>
                    <button id="btn-submit4" value="4" type="button" class="btn btn-primary report-modal" style="margin-left:5px;" data-toggle="tooltip" data-placement="top" title="Cetak Detail Aktivitas Karyawan (KHT & KHL)">
                        <p class="fa fa-file-text" style="margin:0 0 0px;"></p>
                    </button>
                    <button id="btn-submit12" value="12" type="submit" class="btn btn-primary" style="margin-left:5px;" data-toggle="tooltip" data-placement="top" title="Cetak Detail Aktivitas Karyawan (Pecahan Uang)">
                        <p class="fa fa-file-text" style="margin:0 0 0px;"></p>
                    </button>
                    <button type="submit" id="btn-submit6" value="6" class="btn btn-primary" >
                        <p style="margin:0 0 0px;">Export ke EXCEL</p>
                    </button>
                    <button type="submit" id="btn-submit7" value="7" class="btn btn-primary" style="display:none;">
                        <p style="margin:0 0 0px;">sembunyi</p>
                    </button>
                    <button type="submit"  id="btn-submit5" value="5" class="btn btn-warning" >
                        <p style="margin:0 0 0px;">SLIP GAJI</p>
                    </button>
                    <button type="submit" id="btn-submit20" value="20" class="btn btn-warning" >
                        <p style="margin:0 0 0px;">SLIP POTONGAN</p>
                    </button>
                    <button type="submit" id="btn-submit21" value="21" class="btn btn-warning" >
                        <p style="margin:0 0 0px;">SLIP BONUS</p>
                    </button>
                 </div>
                 <div class="col-md-6" >
                    <div class="pembungkus">
                    <input type="text" id="periodeAwal" style="display:none;">
                    <input type="text" id="periodeAkhir" style="display:none;">
                    <button type="button" id='cetak-action2'  value="8" data-toggle="tooltip" data-placement="top" title="Cetak ke Layar Transaksi Aktivitas" class="btn btn-primary report-modal" >
                        <p class="fa fa-file-text" style="margin:0 0 0px;"></p>
                    </button>
                    <button id='cetak-action3'  value="9" type="button" data-toggle="tooltip" data-placement="top" title="Cetak ke Layar Rekap Transaksi Aktivitas" class="btn btn-primary report-modal" >
                        <p class="fa fa-file-text" style="margin:0 0 0px;"></p>
                    </button>
                    <button id='cetak-action4'  value="10" type="button" data-toggle="tooltip" data-placement="top" title="Cetak ke Layar Transaksi Aktivitas" class="btn btn-primary report-modal" >
                        <p class="fa fa-file-text" style="margin:0 0 0px;"></p>
                    </button>
                    <button id='cetak-action5' value="11" type="button" data-toggle="tooltip" data-placement="top" title="Cetak ke Layar Rekap Transaksi Aktivitas" class="btn btn-primary report-modal" >
                        <p class="fa fa-file-text" style="margin:0 0 0px;"></p>
                    </button>
                     <button id='cetak-action13'  value="13" type="button" data-toggle="tooltip" data-placement="top" title="Daftar Upah berdasarkan BAHK" class="btn btn-primary report-modal" >
                        Daftar Upah
                    </button>
                    <button id='cetak-action14'  value="14" type="button" data-toggle="tooltip" data-placement="top" title="Daftar Upah berdasarkan BAHK" class="btn btn-primary report-modal" >
                        Rekap Daftar Upah
                    </button> * tombol ini harus memasukkan no bahk
                </div>
                 </div>
            </div>
        </form>         
    </div>
</div>

<div class="modal fade" id="global-modal" tabindex="-1" role="dialog" aria-labelledby="global-modal-label" aria-hidden="true">
    <div class="modal-dialog">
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
                    <table  class="table table-hover" id="global-sel-id">
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- /.modal -->