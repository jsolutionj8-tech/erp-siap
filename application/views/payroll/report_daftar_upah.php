<style>
    .upah{max-width:1200px;margin:16px auto 32px;color:#1f2a24}
    .upah h1{font-size:24px;font-weight:600;margin:0 0 4px}
    .upah .anak-judul{color:#5b6a62;margin:0 0 16px}
    .upah .kotak{background:#fff;border:1px solid #dfe6e2;border-radius:10px;padding:18px 20px 20px;margin-bottom:16px}
    .upah h2{display:flex;align-items:center;gap:8px;font-size:16px;font-weight:600;margin:0 0 14px}
    .upah h2 .fa{color:#1f6b45}
    .upah h2 .btn .fa{color:inherit}
    .upah h2 .btn{margin-left:auto}
    .upah h3{font-size:14px;font-weight:600;margin:0 0 10px}
    .upah h2 small,.upah h3 small{font-size:12px;font-weight:400;color:#5b6a62}
    .upah .daftar-cetak + h3{margin-top:20px}
    .upah .petak{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:14px 20px}
    .upah .dua{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:20px 32px}
    .upah .dua .isian.lebar{grid-column:1/-1}
    .upah .isian > label{display:block;font-weight:600;font-size:13px;margin:0 0 5px}
    .upah .isian > label em{font-style:normal;font-weight:400;font-size:12px;color:#8a5a00}
    .upah .input-group{width:100%}
    .upah .form-control,.upah .input-group{margin:0 !important}
    .upah .form-control{width:100%}
    .upah .form-control[readonly]{background:#fff}
    .upah .form-control[tabindex="-1"]{background:#f3f5f4}
    .upah #input-site-id,.upah #input-bahk-id{cursor:pointer}
    .upah .pasangan{display:grid;grid-template-columns:minmax(0,2fr) minmax(0,3fr);gap:8px;align-items:center}
    .upah .pasangan.sama{grid-template-columns:1fr auto 1fr}
    .upah .cepat{display:flex;flex-wrap:wrap;gap:4px 14px;margin-top:6px}
    .upah .cepat button{background:none;border:0;padding:2px 0;color:#1f6b45;font-size:12px}
    .upah .cepat button:hover{text-decoration:underline}
    .upah .opsi{display:flex;flex-wrap:wrap;gap:6px}
    .upah .opsi label{margin:0;font-weight:400;cursor:pointer;position:relative}
    .upah .opsi input{position:absolute;opacity:0;margin:0}
    .upah .opsi span{display:block;padding:7px 13px;border:1px solid #cfd9d3;border-radius:8px;background:#fff;font-size:13px}
    .upah .opsi span:hover{border-color:#1f6b45}
    .upah .opsi input:checked + span{background:#1f6b45;border-color:#1f6b45;color:#fff}
    .upah .opsi input:focus-visible + span,.upah button:focus-visible{outline:2px solid #e0a100;outline-offset:2px}
    .upah .bahk{max-width:520px;margin-bottom:14px}
    .upah .daftar-cetak{display:grid;grid-template-columns:repeat(auto-fill,minmax(240px,1fr));gap:10px}
    .upah .kartu-cetak{display:flex;align-items:center;gap:12px;text-align:left;padding:11px 14px;border:1px solid #dfe6e2;border-radius:8px;background:#fff;color:#1f2a24}
    .upah .kartu-cetak:hover{border-color:#1f6b45;background:#f4f9f6}
    .upah .kartu-cetak .fa{font-size:18px;width:20px;text-align:center;color:#1f6b45}
    .upah .kartu-cetak b,.upah .kartu-cetak small{display:block}
    .upah .kartu-cetak b{font-size:13px;font-weight:600}
    .upah .kartu-cetak small{font-size:12px;color:#5b6a62}
    .upah .kartu-cetak.pokok{background:#1f6b45;border-color:#1f6b45}
    .upah .kartu-cetak.pokok:hover{background:#154d31}
    .upah .kartu-cetak.pokok *{color:#fff}
    .upah #peringatan{background:#fdf0ef;border:1px solid #e9bdb8;color:#8f2a20;border-radius:8px;padding:11px 14px;margin-bottom:16px}
    .upah .salah .form-control{border-color:#b3382c}
    @media (max-width:900px){.upah .dua{grid-template-columns:minmax(0,1fr)}}
    @media (max-width:640px){
        .upah .petak,.upah .daftar-cetak{grid-template-columns:minmax(0,1fr)}
        .upah .kotak{padding:14px}
        .upah h2{flex-wrap:wrap}
    }
</style>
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
            url: '<?php echo site_url("payroll/getBlockAct"); ?>/'+site_id+'/'+act_id,
            type: 'POST',
            dataType: 'json', // Choosing a JSON datatype
            data: {nama: act_name},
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

    // periksa isian wajib dulu supaya tidak membuka tab kosong; handler ini jalan sebelum popup format (js/report_modal.js)
    var tanggal = function(s) {
        var m = /^(\d{2})\/(\d{2})\/(\d{4})$/.exec(s);
        var d = m ? new Date(+m[3], m[2] - 1, +m[1]) : null;
        return d && d.getDate() == +m[1] && d.getMonth() == m[2] - 1 ? d : null;
    };
    var tulisTanggal = function(d) {
        return ('0' + d.getDate()).slice(-2) + '/' + ('0' + (d.getMonth() + 1)).slice(-2) + '/' + d.getFullYear();
    };
    $('.kartu-cetak').click(function(e) {
        var pesan = '', $isian;
        var d1 = tanggal($('#input-date1').val()), d2 = tanggal($('#input-date2').val());
        $('.upah .salah').removeClass('salah');
        if ($('#input-site-id').val() == '') {
            pesan = 'Pilih PT / Site terlebih dahulu.'; $isian = $('#input-site-id');
        } else if (!d1 || !d2) {
            pesan = 'Isi periode dengan benar (hh/bb/tttt).'; $isian = d1 ? $('#input-date2') : $('#input-date1');
        } else if (d1 > d2) {
            pesan = 'Periode akhir tidak boleh sebelum periode awal.'; $isian = $('#input-date2');
        } else if ($(this).closest('[data-bahk]').length && $('#input-bahk-id').val() == '') {
            pesan = 'Pilih nomor BAHK terlebih dahulu.'; $isian = $('#input-bahk-id');
        }
        $('#peringatan').prop('hidden', pesan == '').find('span').text(pesan);
        if (pesan != '') {
            e.preventDefault();
            e.stopImmediatePropagation();
            $isian.closest('.isian').addClass('salah');
            $('#peringatan')[0].scrollIntoView({block: 'center'});
            return;
        }
        // tombol tanpa pilihan PDF/Excel; nilai export sisa klik sebelumnya dikembalikan ke pdf
        if ($(this).hasClass('btn-aksi')) {
            $("#aksi").val($(this).val());
            $("#export").val('pdf');
        }
    });
    $('.kartu-cetak:has(.utama)').addClass('pokok');

    $('[data-periode]').click(function() {
        var d = tanggal($('#input-date2').val()) || new Date();
        var y = d.getFullYear(), b = d.getMonth(), gaji = $(this).data('periode') == 'gaji';
        $('#input-date1').val(tulisTanggal(gaji ? new Date(y, b - 1, 26) : new Date(y, b, 1)));
        $('#input-date2').val(tulisTanggal(gaji ? new Date(y, b, 25) : new Date(y, b + 1, 0)));
    });
    $('[data-geser]').click(function() {
        var n = +$(this).data('geser');
        $('#input-date1,#input-date2').each(function() {
            var d = tanggal($(this).val());
            if (!d) return;
            var akhir = new Date(d.getFullYear(), d.getMonth() + 1, 0).getDate() == d.getDate(); // akhir bulan tetap akhir bulan
            var maks = new Date(d.getFullYear(), d.getMonth() + n + 1, 0).getDate();
            $(this).val(tulisTanggal(new Date(d.getFullYear(), d.getMonth() + n, akhir ? maks : Math.min(d.getDate(), maks))));
        });
    });
    $('#input-site-id').click(function() { $('#btn-site').trigger('click'); });
    $('#bersihkan').click(function() {
        $('#input-mandor-id,#input-mandor-name,#input-npk-id,#input-nama-id,#input-kdAct-id,#input-nameAct-id,#input-block-id,#input-user-id').val('');
        $('#optionsRadioDept8,#optionsRadioKelamin3').prop('checked', true);
    });

    $(document).on('click', '#global-sel-id tr' ,function() {
        var row = $(this).find('td').map(function() {
           return $(this).text();
        }).get();

        if (modalTipe == 0) {
            if (typeof row[2] !== "undefined") {
                $('#input-site-id').val($.trim(row[0]));
                $('#input-site-name').val($.trim(row[1]));
                $('#input-bahk-id').val('');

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

});


</script>
<?php
// isian dengan tombol pilih (popup #global-modal)
$pilih = function ($label, $id, $name, $tombol, $petunjuk = '', $baca = false) { ?>
    <div class="isian">
        <label for="<?php echo $id; ?>"><?php echo $label; ?></label>
        <div class="input-group">
            <input class="form-control" id="<?php echo $id; ?>" name="<?php echo $name; ?>" value="" placeholder="<?php echo $petunjuk; ?>" autocomplete="off"<?php echo $baca ? ' readonly' : ''; ?>>
            <span class="input-group-btn">
                <button id="<?php echo $tombol; ?>" class="btn btn-default" type="button" aria-label="Pilih <?php echo strip_tags($label); ?>"><i class="fa fa-search"></i></button>
            </span>
        </div>
    </div>
<?php };
// pilihan tunggal berbentuk tombol: nilai => label
$opsi = function ($name, $id, $isi, $awal) { ?>
    <div class="opsi" role="radiogroup">
        <?php foreach ($isi as $nilai => $label) { ?>
        <label><input type="radio" name="<?php echo $name; ?>" id="<?php echo $id . $nilai; ?>" value="<?php echo $nilai; ?>"<?php echo (string) $nilai === $awal ? ' checked' : ''; ?>><span><?php echo $label; ?></span></label>
        <?php } ?>
    </div>
<?php };
// tombol cetak; $format = true bila tersedia PDF dan Excel (popup pilihan format)
$cetak = function ($nilai, $judul, $ket, $ikon, $format = false) { ?>
    <button type="<?php echo $format ? 'button' : 'submit'; ?>" value="<?php echo $nilai; ?>" class="kartu-cetak <?php echo $format ? 'report-modal' : 'btn-aksi'; ?>">
        <i class="fa <?php echo $ikon; ?>"></i>
        <span><b><?php echo $judul; ?></b><small><?php echo $ket; ?></small></span>
    </button>
<?php };
$jenisUpah = array();
if ($is_pay_bulanan == 't') $jenisUpah['1'] = 'Bulanan';
if ($is_pay_aktivitas == 't' || !count($jenisUpah)) $jenisUpah['2'] = 'Aktivitas (harian)';
?>
<div class="upah">
    <h1>Laporan Daftar Upah</h1>
    <p class="anak-judul">Isi PT dan periode, lalu pilih laporan yang ingin dicetak. Saringan lain boleh dikosongkan.</p>

    <form action="<?php echo site_url('payroll/cetak_report_upah'); ?>" method="POST" attr="header" target="_blank" class="report_form">
        <section class="kotak">
            <h2><i class="fa fa-building-o"></i> Data utama</h2>
            <div class="petak">
                <div class="isian lebar">
                    <label for="input-site-id">PT / Site <em>wajib</em></label>
                    <div class="pasangan">
                        <div class="input-group">
                            <input class="form-control" id="input-site-id" name="input-site" readonly placeholder="Kode" value="">
                            <span class="input-group-btn">
                                <button id="btn-site" class="btn btn-default" type="button" aria-label="Pilih PT / Site"><i class="fa fa-search"></i></button>
                            </span>
                        </div>
                        <input class="form-control" readonly tabindex="-1" id="input-site-name" placeholder="Nama PT" aria-label="Nama PT" value="">
                    </div>
                </div>
                <div class="isian lebar">
                    <label for="input-date1">Periode <em>wajib</em></label>
                    <div class="pasangan sama">
                        <input id="input-date1" name="input-date1" class="form-control date" value="<?php echo date('01/m/Y'); ?>">
                        <span>s.d</span>
                        <input id="input-date2" name="input-date2" class="form-control date" aria-label="Periode akhir" value="<?php echo date('t/m/Y'); ?>">
                    </div>
                    <div class="cepat">
                        <button type="button" data-periode="bulan">1 - akhir bulan</button>
                        <button type="button" data-periode="gaji">26 - 25 bulan ini</button>
                        <button type="button" data-geser="-1"><i class="fa fa-angle-left"></i> Mundur sebulan</button>
                        <button type="button" data-geser="1">Maju sebulan <i class="fa fa-angle-right"></i></button>
                    </div>
                </div>
                <div class="isian">
                    <label>Jenis upah</label>
                    <?php $opsi('optionsRadioStatus', 'optionsRadioStatus', $jenisUpah, isset($jenisUpah['2']) ? '2' : '1'); ?>
                </div>
                <div class="isian">
                    <label>Domisili</label>
                    <?php $opsi('optionDomisili', 'optionDomisili', array('1' => 'HO', '2' => 'Site'), '2'); ?>
                </div>
            </div>
        </section>

        <section class="kotak">
            <h2><i class="fa fa-filter"></i> Saringan <small>opsional</small>
                <button type="button" id="bersihkan" class="btn btn-default btn-sm"><i class="fa fa-eraser"></i> Kosongkan saringan</button>
            </h2>
            <div class="dua">
                <div>
                    <h3>Karyawan</h3>
                    <div class="petak">
                        <div class="isian lebar">
                            <label for="input-mandor-id">Mandor / Kelompok</label>
                            <div class="pasangan">
                                <div class="input-group">
                                    <input class="form-control" id="input-mandor-id" name="input-mandor" placeholder="NPK mandor" autocomplete="off" value="">
                                    <span class="input-group-btn">
                                        <button id="btn-mandor" class="btn btn-default" type="button" aria-label="Pilih mandor"><i class="fa fa-search"></i></button>
                                    </span>
                                </div>
                                <input class="form-control" readonly tabindex="-1" id="input-mandor-name" placeholder="Semua mandor" aria-label="Nama mandor" value="">
                            </div>
                        </div>
                        <?php
                        $pilih('NPK', 'input-npk-id', 'input-npk', 'btn-npk', 'Semua');
                        $pilih('Nama', 'input-nama-id', 'input-nama', 'btn-nama', 'Semua');
                        ?>
                        <div class="isian lebar">
                            <label>Departemen</label>
                            <?php $opsi('optionsRadioDept', 'optionsRadioDept', array('8' => 'Semua', '1' => 'Tanaman', '2' => 'Teknik', '3' => 'Umum', '4' => 'Pabrik', '5' => 'CSR', '6' => 'GIS', '7' => 'SPI'), '8'); ?>
                        </div>
                        <div class="isian lebar">
                            <label>Jenis kelamin</label>
                            <?php $opsi('optionsRadioKelamin', 'optionsRadioKelamin', array('3' => 'Semua', '1' => 'Laki-laki', '2' => 'Perempuan'), '3'); ?>
                        </div>
                    </div>
                </div>
                <div>
                    <h3>Aktivitas <small>hanya untuk upah aktivitas, tidak berlaku untuk slip</small></h3>
                    <div class="petak">
                        <?php
                        $pilih('Kode aktivitas', 'input-kdAct-id', 'input-kdAct', 'btn-kdAct', 'Semua');
                        $pilih('Lokasi / Blok', 'input-block-id', 'input-block', 'btn-block', 'Semua');
                        $pilih('Nama aktivitas', 'input-nameAct-id', 'input-nameAct', 'btn-nameAct', 'Semua');
                        $pilih('User posting', 'input-user-id', 'input-user', 'btn-user', 'Semua');
                        ?>
                    </div>
                </div>
            </div>
        </section>

        <div id="peringatan" role="alert" hidden><i class="fa fa-exclamation-circle"></i> <span></span></div>

        <section class="kotak">
            <h2><i class="fa fa-calendar"></i> Laporan per periode</h2>
            <div class="daftar-cetak">
                <?php
                $cetak(30, 'Tampilkan di layar', 'Bisa dicari, disaring, diurutkan', 'fa-table utama');
                $cetak(1, 'Rekap per kemandoran', 'Lembar tanda tangan, PDF / Excel', 'fa-file-text-o', true);
                $cetak(4, 'Rincian harian', 'Semua karyawan, PDF / Excel', 'fa-list-alt', true);
                $cetak(3, 'Rincian harian KHT', 'PDF', 'fa-list-alt');
                $cetak(2, 'Rincian harian KHL', 'PDF', 'fa-list-alt');
                $cetak(12, 'Pecahan uang', 'Kebutuhan uang tunai, PDF', 'fa-money');
                $cetak(6, 'Data mentah', 'Excel', 'fa-file-excel-o');
                ?>
            </div>
            <h3>Slip karyawan</h3>
            <div class="daftar-cetak">
                <?php
                $cetak(5, 'Slip gaji', 'Periode harus sama dengan periode gaji', 'fa-credit-card');
                $cetak(20, 'Slip tunjangan &amp; potongan lain', 'Periode harus sama dengan periode gaji', 'fa-credit-card');
                $cetak(21, 'Slip bonus / THR', 'Menurut tanggal bonus', 'fa-credit-card');
                ?>
            </div>
        </section>

        <section class="kotak">
            <h2><i class="fa fa-file-o"></i> Laporan per nomor BAHK</h2>
            <div class="bahk"><?php $pilih('Nomor BAHK <em>wajib untuk laporan di bawah</em>', 'input-bahk-id', 'input-bahk-id', 'btn-bahk', 'Pilih nomor BAHK', true); ?></div>
            <div class="daftar-cetak" data-bahk>
                <?php
                $cetak(31, 'Tampilkan di layar', 'Daftar upah BAHK ini', 'fa-table utama');
                $cetak(13, 'Daftar upah', 'Per karyawan, PDF / Excel', 'fa-file-text-o', true);
                $cetak(14, 'Rekap per mandor', 'PDF / Excel', 'fa-file-text-o', true);
                $cetak(8, 'Aktivitas, ringkas', 'Per afdeling, PDF / Excel', 'fa-leaf', true);
                $cetak(9, 'Aktivitas, rinci', 'Sampai blok, PDF / Excel', 'fa-leaf', true);
                $cetak(10, 'S.d bulan ini, ringkas', 'Bulan lalu dan akumulasi', 'fa-line-chart', true);
                $cetak(11, 'S.d bulan ini, rinci', 'Bulan lalu dan akumulasi per blok', 'fa-line-chart', true);
                ?>
            </div>
        </section>
        <input type="hidden" id="aksi" name="aksi" value="30">
        <input type="hidden" id="periodeAwal">
        <input type="hidden" id="periodeAkhir">
    </form>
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