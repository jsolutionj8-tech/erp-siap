function Padder(len, pad) {
    if (len === undefined) {
        len = 1;
    } else if (pad === undefined) {
        pad = '0';
    }

    var pads = '';
    while (pads.length < len) {
        pads += pad;
    }

    this.pad = function (what) {
        var s = what.toString();
        return pads.substring(0, pads.length - s.length) + s;
    };
}



$(document).ready(function() {
    var table = $("#table-fixed").DataTable({
        "scrollY":"420px",
		"scrollX":true,

        "scrollCollapse": false,
        "paging": false,
        "bFilter": false, 
        "bInfo": false,
        "bSort": false,
        "bAutoWidth": false,
        //"bAutoWidth": false // Disable the auto width calculation 
    });

    $(window).resize( function () {
        if (typeof table.columns.adjust !== 'undefined' && $.isFunction(table.columns.adjust)) {
            table.columns.adjust();
        }
        
    });
    
    $("#btn-site,#btn-fsite").click(function() {
        var btn = $(this).attr('id');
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
                    
                    $('#global-sel-id').attr('modal','site_list');
                    if (btn.indexOf('btn-fsite') != -1) {
                        $('#global-sel-id').attr('modal','fsite_list');
                    }
                    
                    $('#global-sel-id').append(html);
                    $('#global-sel-id').append('</tbody>');
                    $('#global-modal').modal('show');
                }else{
                    jAlert('KODE PT KOSONG!','Warning');
                }
            }
        });
    });

    $(document).on('click',"button[id^='btn-lokasi']" ,function() {

        showAllrow("global-sel-id");

        var k_pt = $("#input-site-id").val();
        var dept = $("#dept-id").val();
        var url = u_lokasi;

        if (k_pt.length == 0)  {
            jAlert('KODE PT KOSONG!','Warning');
            return false;
        };

        if (typeof dept === "undefined") {
            dept = "";
        }

        var param = $.param({ 'k_pt' :  k_pt, 'dept' : dept, 'limmit' : '200', 'offset' : '0' });
        var index = $(this).closest('tr').attr('index');

        $.ajax({ // ajax call starts
            type : 'POST',
            url: url, // JQuery loads serverside.php
            dataType: 'json', // Choosing a JSON datatype
            data: param,
            success: function(data) // Variable data contains the data we get from serverside
            {   
                var n = data.data.length;
                if (n != 0) {
                    $('#global-modal-label').text('LOKASI LIST');
                    $('#global-sel-id').html('');
                    $('#global-sel-id').append('<tbody>');
                    $('#global-sel-id').append("<input id='offset' value='0' ");
                    $('#global-sel-id').append("<input id='limmit' value='200' ");
                    $('#global-sel-id').append("<input id='url' value='"+url+"' ");
                    $('#global-sel-id').append("<input id='param' value='"+param+"' ");
                    var html = "";
                    $.each(data.data, function(i,row){
                        html += '<tr>';
                        
                          if($.trim(row.tm) == '-2'){
                              tm = 'TBM 1';
                          }else if($.trim(row.tm) == '-1'){
                              tm = 'TBM 2';
                          }else if($.trim(row.tm) == '0'){
                              tm = 'TBM 3';
                          }else{
                            tm="TM "+row.tm;
                          }
                      
                        html += "<td>"+$.trim(row.kode_blok)+"</td><td>"+row.bulan_tanam+'/'+row.tahun_tanam+"</td><td>"+$.trim(tm)+"</td><td style='display:none;'>"+row.bulan_tanam+"</td><td style='display:none;'>"+row.tahun_tanam+"</td><td style='display:none;'>"+row.periode_panen+"</td>";
                        html += "</tr>"; 
                    });
                    
                    if (typeof index === "undefined") {
                        $('#global-sel-id').attr('modal','lokasi_list');
                    }else{
                        $('#global-sel-id').attr('modal','lokasi_list'+index);
                    }
                    
                    $('#global-sel-id').append(html);
                    $('#global-sel-id').append('</tbody>');
                    $('#global-modal').modal('show');
                    
                }else{
                    jAlert('LIST LOKASI KOSONG!','Warning');
                }
            }
        });
    });

    $(document).on('click', 'button[id^="btn-perk"]',function() {
        var k_pt = $("#input-site-id").val();
        var grup = $('input[id^="optionAccount"]:checked').val();
        var url = u_perk;

        if (k_pt.length == 0)  {
            jAlert('KODE PT KOSONG!','Warning');
            return false;
        };

        if (typeof grup === "undefined") {
            grup = "";
        };

        // if (typeof check_prerequisites !== 'undefined' && $.isFunction(check_prerequisites)) {
        //     var result = check_prerequisites('perk');
        //     if (result == false) {
        //         return false;
        //     };
        // }

        var dor   = new Array;
        var param = $.param({ 'k_pt' :  k_pt, 'grup': grup, 'k_perk': '' });
        var index = $(this).closest('tr').attr('index');

        $.ajax({ // ajax call starts
            type : 'POST',
            url: url, // JQuery loads serverside.php
            dataType: 'json', // Choosing a JSON datatype
            data: param,
            success: function(data) // Variable data contains the data we get from serverside
            {   
                var n = data.data.length;
                if (n != 0) {
                    $('#global-modal-label').text('PERKIRAAN LIST');
                    $('#global-sel-id').html('');
                    $('#global-sel-id').append('<tbody>');
                    var html = "";
                    $.each(data.data, function(i,row){
                        dor["kode_perkiraan"]   = $.trim(row.kode_perkiraan);
                        dor["nama_perkiraan"]   = $.trim(row.nama_perkiraan);
                        dor["level"]   = $.trim(row.level);
                        dor["status"]   = $.trim(row.status);
                        dor["grup"]   = $.trim(row.grup);

                        if (dor["level"] == 1 || dor["level"] == 2 || dor["level"] == 3 || dor["level"] == 4){
                            html += '<tr style="background-color:#dff0d8; cursor:not-allowed;">';
                        }else{
                            html += '<tr>';
                        }

                        if (dor["level"] == 1) {
                            html += "<td>"+dor["kode_perkiraan"]+"</td>"
                                    +"<td>"+dor["nama_perkiraan"]+"</td>"
                                    +"<td style='display:none;'>"+dor["level"]+"</td>"                                    
                                    +"<td style='display:none;'>"+dor["status"]+"</td>"
                                    +"<td style='display:none;'>"+dor["grup"]+"</td>";
                        };
                        
                        if(dor["level"] == 2){
                            html += "<td>"+dor["kode_perkiraan"]+"</td>"
                                    +"<td style='padding-left:45px;'>"+dor["nama_perkiraan"]+"</td>"
                                    +"<td style='display:none;'>"+dor["level"]+"</td>"                                    
                                    +"<td style='display:none;'>"+dor["status"]+"</td>"
                                    +"<td style='display:none;'>"+dor["grup"]+"</td>";
                        }

                        if(dor["level"] == 3){
                            html += "<td>"+dor["kode_perkiraan"]+"</td>"
                                    +"<td style='padding-left:65px;'>"+dor["nama_perkiraan"]+"</td>"
                                    +"<td style='display:none;'>"+dor["level"]+"</td>"                                    
                                    +"<td style='display:none;'>"+dor["status"]+"</td>"
                                    +"<td style='display:none;'>"+dor["grup"]+"</td>";

                        }

                        if(dor["level"] == 4){
                            html += "<td>"+dor["kode_perkiraan"]+"</td>"
                                    +"<td style='padding-left:85px;'>"+dor["nama_perkiraan"]+"</td>"
                                    +"<td style='display:none;'>"+dor["level"]+"</td>"
                                    +"<td style='display:none;'>"+dor["status"]+"</td>"
                                    +"<td style='display:none;'>"+dor["grup"]+"</td>";
                        
                        }

                        if(dor["level"] == 5){
                            html += "<td>"+dor["kode_perkiraan"]+"</td>"
                                    +"<td style='padding-left:105px;'>"+dor["nama_perkiraan"]+"</td>"
                                    +"<td style='display:none;'>"+dor["level"]+"</td>"
                                    +"<td style='display:none;'>"+dor["status"]+"</td>"
                                    +"<td style='display:none;'>"+dor["grup"]+"</td>";
                        }
                    });
                    
                    if (typeof index === "undefined") {
                        $('#global-sel-id').attr('modal','perkiraan_list');
                    }else{
                        $('#global-sel-id').attr('modal','perkiraan_list'+index);
                    }
                    
                    $('#global-sel-id').append(html);
                    $('#global-sel-id').append('</tbody>');
                    $('#global-modal').modal('show');
                    
                }else{
                    jAlert('LIST PERKIRAAN KOSONG!', 'Warning');
                }
            }
        });
    });

    $(document).on('click',"button[id^='btn-akt']" ,function() {
        showAllrow("global-sel-id");
        var k_pt = $("#input-site-id").val();
        var url = u_akt;

        if (k_pt.length == 0)  {
            jAlert('KODE PT KOSONG!','Warning');
            return false;
        };

        if (typeof check_prerequisites !== 'undefined' && $.isFunction(check_prerequisites)) {
            var result = check_prerequisites('akt');
            if (result == false) {
                return false;
            };
        }

        var param = $.param({ 'k_pt' :  k_pt, 'k_akt': '' });
        var index = $(this).closest('tr').attr('index');

        $.ajax({ // ajax call starts
            type : 'POST',
            url: url, // JQuery loads serverside.php
            dataType: 'json', // Choosing a JSON datatype
            data: param,
            success: function(data) // Variable data contains the data we get from serverside
            {   
                var n = data.data.length;
                if (n != 0) {
                    $('#global-modal-label').text('AKTIVITAS LIST');
                    $('#global-sel-id').html('');
                    $('#global-sel-id').append('<tbody>');
                    var html = "";
                    $.each(data.data, function(i,row){
                        html += '<tr>';
                        html += "<td>"+$.trim(row.kode_activity)+"</td><td style='padding-left:55px;'>"+$.trim(row.nama_activity)+"</td>";
                        html += "</tr>"; 
                    });
                    
                    if (typeof index === "undefined") {
                        $('#global-sel-id').attr('modal','aktivitas_list');
                    }else{
                        $('#global-sel-id').attr('modal','aktivitas_list'+index);
                    }
                    
                    $('#global-sel-id').append(html);
                    $('#global-sel-id').append('</tbody>');
                    $('#global-modal').modal('show');
                    
                }else{
                    jAlert('LIST AKTIVITAS KOSONG!', 'Warning');
                }
            }
        });
    });

    $(document).on('click',"button[id^='btn-npk'],button[id^='btn-fnpk'],button[id^='btn-snpk']" ,function() {

        showAllrow("global-sel-id");
        var k_pt = $("#input-site-id").val();
        var url = u_npk;

        if (k_pt.length == 0)  {
            jAlert('KODE PT KOSONG!','Warning');
            return false;
        };

        var btn = $(this).attr('id');
        var param = $.param({ 'k_pt' :  k_pt });
        var index = btn.replace("btn-npk","");
        if (btn.indexOf('btn-fnpk') != -1 || btn.indexOf('btn-snpk') != -1) {
            index = '-'+btn;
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
                    $('#global-modal-label').text('NPK LIST');
                    $('#global-sel-id').html('');
                    $('#global-sel-id').append('<tbody>');
                    var html = "";
                    $.each(data.data, function(i,row){
                        html += '<tr>';
                        html += "<td>"+$.trim(row.no_npk)+"</td>"
                        html += "<td style='display:none;'>"+$.trim(row.no_ktp)+"</td>";
                        html += "<td>"+$.trim(row.nama)+"</td>";
                        html += "<td style='display:none;'>"+$.trim(row.bagian)+"</td>";
                        html += "</tr>"; 
                    });
                    
                    if (typeof index === "undefined" || index == "") {
                        $('#global-sel-id').attr('modal','npk_list');
                    }else{
                        $('#global-sel-id').attr('modal','npk_list'+index);
                    }
                    
                    $('#global-sel-id').append(html);
                    $('#global-sel-id').append('</tbody>');
                    $('#global-modal').modal('show');
                    
                }else{
                    jAlert('LIST NPK KOSONG!', 'Warning');
                }
            }
        });
    });

    $(document).on('click',"button[id^='btn-level']" ,function() {
        $('#global-modal-label').text('LEVEL LIST');
        $('#global-sel-id').html('');
        $('#global-sel-id').append('<tbody>');
        for (var i = 1; i <= 5; i++) {
            $('#global-sel-id').append('<tr><td>'+i+'</td></tr>');
        };
        $('#global-sel-id').append('</tbody>');

        var index = $(this).closest('tr').attr('index');
        if (typeof index === "undefined") {
            $('#global-sel-id').attr('modal','level_list');
        }else{
            $('#global-sel-id').attr('modal','level_list'+index);
        }
        $('#global-modal').modal('show');
    });

    $("#btn-kontrak").click(function() {
       showAllrow("global-sel-id");
        var k_pt = $("#input-site-id").val();
        if (k_pt.length == 0)  {
            jAlert('KODE PT KOSONG!','Warning');
            return false;
        };
        var param = $.param({ 'kode_pt' :  k_pt });
        var url = u_jenis;
        $.ajax({ // ajax call starts
            type : 'POST',
            url: url, // JQuery loads serverside.php
            dataType: 'json', // Choosing a JSON datatype
            data: param,
            success: function(data) // Variable data contains the data we get from serverside
            {   
                var n = data.data.length;
                if (n != 0) {
                    $('#global-modal-label').text('List Jenis');
                    $('#global-sel-id').html('');
                    $('#global-sel-id').append('<tbody>');
                    var html = "";
                    $.each(data.data, function(i,row){
                        html += '<tr>';
                        html += "<td>"+$.trim(row.jenis_kontrak)+"</td>"
                        html += "<td>"+$.trim(row.nama_kontrak)+"</td>";
                        html += "</tr>"; 
                    });
                    
                    if (typeof index === "undefined" || index == "") {
                        $('#global-sel-id').attr('modal','kontrak_list');
                    }else{
                        $('#global-sel-id').attr('modal','kontrak_list'+index);
                    }
                    
                    $('#global-sel-id').append(html);
                    $('#global-sel-id').append('</tbody>');
                    $('#global-modal').modal('show');
                    
                }else{
                    jAlert('LIST Jenis KOSONG!', 'Warning');
                }
            }
        });
    });

    $(document).on('click',"#btn-bag,button[id^='btn-bagian']", function() {
        var btn = $(this).attr('id');
        var bagian = ['TANAMAN','TEKNIK','UMUM','PABRIK','CSR'];
        var len = 5;
        if (btn == 'btn-bag') {
            bagian = ['TANAMAN','TEKNIK','UMUM','PABRIK','CSR','SEMUA'];
            len = 6;
        };

        $('#global-modal-label').text('BAGIAN LIST');
        $('#global-sel-id').html('');
        $('#global-sel-id').append('<tbody>');
        
        for (var i = 1; i <= len; i++) {
            $('#global-sel-id').append('<tr><td>'+i+'</td><td>'+bagian[i-1]+'</td></tr>');
        };
        $('#global-sel-id').append('</tbody>');

        var index = $(this).closest('tr').attr('index');
        if (typeof index === "undefined") {
            $('#global-sel-id').attr('modal','bagian_list');
        }else{
            $('#global-sel-id').attr('modal','bagian_list'+index);
        }
        $('#global-modal').modal('show');
    });

    $("#btn-uang").click(function() {
        showAllrow("global-sel-id");
        var index = $(this).closest('tr').attr('index');

        $.ajax({ // ajax call starts
            type : 'POST',
            url: u_curr, // JQuery loads serverside.php
            dataType: 'json', // Choosing a JSON datatype
            data: null,
            success: function(data) // Variable data contains the data we get from serverside
            {   
                var n = data.uangData.length;
                if (n != 0) {
                    $('#global-modal-label').text('LIST MATA UANG');
                    $('#global-sel-id').html('');
                    $('#global-sel-id').append('<tbody>');
                    var html = "";
                    $.each(data.uangData, function(i,row){
                        $('#global-sel-id').append('<tr><td>'+$.trim(row.mata_uang).toUpperCase()+'</td></tr>');
                    });

                    if (typeof index === "undefined") {
                        $('#global-sel-id').attr('modal','currency_list');
                    }else{
                        $('#global-sel-id').attr('modal','currency_list'+index);
                    }

                    $('#global-sel-id').append(html);
                    $('#global-sel-id').append('</tbody>');
                    $('#global-modal').modal('show');
                }else{
                    jAlert('MATA UANG MASI KOSONG!', 'Warning');
                    return false;
                }
            }
        }); 
    });


    $("#btn-posting" ).click(function() {
        showAllrow("global-sel-id");
        $.ajax({ // ajax call starts
            type : 'POST',
            url: u_post, // JQuery loads serverside.php
            dataType: 'json', // Choosing a JSON datatype
            data: null,
            success: function(data) // Variable data contains the data we get from serverside
            {   
                var n = data.dataUserId.length;
                if (n != 0) {
                    $('#global-modal-label').text('POSTING LIST');
                    $('#global-sel-id').html('');
                    $('#global-sel-id').append('<tbody>');
                    var html = "";
                    $.each(data.dataUserId, function(i,row){
                        $('#global-sel-id').append('<tr><td style="display:none;">'+$.trim(row.id_user)+'</td><td>'+$.trim(row.npk)+'</td><td>'+$.trim(row.nama)+'</td></tr>');
                    });

                    $('#global-sel-id').attr('modal','posting_list');
                    $('#global-sel-id').append(html);
                    $('#global-sel-id').append('</tbody>');
                    $('#global-modal').modal('show');
                    
                }else{
                    jAlert('LIST POSTING KOSONG!', 'Warning');
                }
            }
        });
    });

    $("#btn-add-row").click(function() {
        add_row();
    });

    $("#btn-simpan").click(function() {
        
        $('#method').val('insert:all');

        //check heading
        var check = new Array();
        $('#head-modul :input').not(':button, .n_need').each(function(i,row){
            var value = $(this).val();
            check.push(value);
        });

        if(jQuery.inArray('', check )!= -1){
            jAlert("Heading ada yang kosong!","Warning");
            return false;
        };

        //cheack deail
        var pool = new Array();
        $('.main').each(function(i,row) {
            var value = $(this).val();
            pool.push(value);
        });

        if(jQuery.inArray('', pool )!= -1 || jQuery.inArray('-', pool )!= -1){
            jAlert("Data ada yang kosong!","Warning");
            return false;
        };

        var dis = new Array();
        $(".form-submit :input").not('.n_need').each(function(i,row){
            if ($(this).attr('disabled') == 'disabled') {
              dis.push($(this).attr('id'));  
            };
        });
        
        $(".form-submit :input").not(':button, .n_need').removeAttr('disabled');
        //debugger;
        event.preventDefault();
        $(".backdrop").css("display","block");
        $(".modals").css("display","block");
        $.ajax({ // ajax call starts
            type : 'POST',
            url: $('.form-submit').attr('action'), // JQuery loads serverside.php
            dataType: 'json', // Choosing a JSON datatype
            data: $('.form-submit').serialize(),
            success: function(data) // Variable data contains the data we get from serverside
            {   
                if(data.output == 'true'){
                    $('#head-modul :input').attr('disabled','disabled');
                    do_save('single');
                    $('#tbl-input-dis :input').not('input[type=checkbox]').attr('disabled','disabled');
                    $('#blok-key').show();
                    jAlert('Data berhasil disimpan','Alert');
                }else if(data.output == 'over_budget') {
                    if (typeof data.msg_budget == 'undefined'){
                        jAlert('Over Budget ','Alert');
                    }else{
                        jAlert('Transaksi tidak bisa dilakukan karena over budget :<br><br> '+data.msg_budget,'Alert');
                    }
                    $(".backdrop").css("display","none");
                    $(".modals").css("display","none");
                }else if(data.output == 'over') {
                    jAlert('Transaksi diatas Rp.10.000.0000 harus dilakukan di HO','Alert');
                    $(".backdrop").css("display","none");
                    $(".modals").css("display","none");
                }else if(data.output == 'backdate') {
                    jAlert('Tanggal transaksi sudah di closed!!','Alert');
                    $(".backdrop").css("display","none");
                    $(".modals").css("display","none");
                }else{
                    if (attr != 'none') {
                       $("#modal-form :input").attr('disabled','disabled');
                    };
                    jAlert("Error!","WARNING");
                }
                $(".backdrop").css("display","none");
                $(".modals").css("display","none");
            },
            error: function(XMLHttpRequest, textStatus, errorThrown) {
                $.each(dis, function( key, value ) {
                    $('#'+value).attr('disabled','disabled');
                });
                jAlert("Error "+errorThrown,'WARNING');
                $(".backdrop").css("display","none");
                $(".modals").css("display","none");
            }   
        });
        return false;
    });

    $("#btn-simpan-form").click(function() {
        $('#method').val('insert:form');
        
        //check heading
        var check = new Array();
        var check2 = new Array();
        var dis1 = new Array();
        var dis2 = new Array();

        $('#head-modul :input').not(':button, .n_need').each(function(i,row){
            var value = $(this).val();
            check.push(value);
        });

        if(jQuery.inArray('', check )!= -1){
            jAlert("Heading ada yang kosong!","Warning");
            return false;
        };

        $('#form-modul :input.need').not(':button').each(function(i,row){
            var value = $(this).val();
            check2.push(value);
        });

        if(jQuery.inArray('', check2 )!= -1){
            jAlert("Form ada yang kosong!","Warning");
            return false;
        };

        //check lokasi
        // $('input[id^="lok_id"]').each(function(i,row) {
        //     var value = $(this).val();
        //     if(value == '' || value == '-'){
        //         jAlert("Lokasi ada yang kosong!","Warning");
        //         return false;
        //     };
        // });

       

        $(".form-submit :input").not('.n_need').each(function(i,row){
            if ($(this).attr('disabled') == 'disabled') {
              dis1.push($(this).attr('id'));  
            };
        });

        $("#modal-form :input").not('.n_need').each(function(i,row){
            if ($(this).attr('disabled') == 'disabled') {
              dis2.push($(this).attr('id'));  
            };
        });


        $(".form-submit :input").not(':button, .n_need').removeAttr('disabled');
        $("#modal-form :input").removeAttr('disabled');

        var param = $('#top-modul :input').serialize()+'&'
                    +$('#head-modul :input').serialize()+'&'
                    +$('#form-modal :input').not(':button').serialize();
        var act = $(this).attr('act');
        var confirms = true;
        //if (typeof act != "undefined" || act == 'grl') {
            //var confirms = confirm('Persil yang sudah dibayar, hanya bisa memperbaharui no surat dan saksi - saksi.');
            
        //}
        
        if(confirms){
            $.ajax({ // ajax call starts
                type : 'POST',
                url: $('.form-submit').attr('action'), // JQuery loads serverside.php
                dataType: 'json', // Choosing a JSON datatype
                data: param,
                success: function(data) // Variable data contains the data we get from serverside
                {   
                    if(data.output == 'true'){
                        $('#modal-key').show();
                        $("#modal-form :input").attr('disabled','disabled');
                        $("#btn-simpan-form").attr('disabled','disabled');
                    }else{
                        $.each(dis1, function( key, value ) {
                            $('#'+value).attr('disabled','disabled');
                        });

                        $.each(dis2, function( key, value ) {
                            $('#'+value).attr('disabled','disabled');
                        });
                        jAlert("Error!","warning");
                    }
                },error: function(XMLHttpRequest, textStatus, errorThrown) {
                    $.each(dis1, function( key, value ) {
                        $('#'+value).attr('disabled','disabled');
                    });

                    $.each(dis2, function( key, value ) {
                        $('#'+value).attr('disabled','disabled');
                    });

                    jAlert("Error "+errorThrown,'WARNING');
                    $(".backdrop").css("display","none");
                    $(".modals").css("display","none");
                }  
            });
        }
    });

    $("#btn-simpan-lahan").click(function() {
        var dis1 = new Array();
        var dis2 = new Array();

        $('#method').val('insert:all');
        //check heading
        var check = new Array();
        $('#head-modul :input').not(':button, .n_need').each(function(i,row){
            var value = $(this).val();
            check.push(value);
        });

        if(jQuery.inArray('', check )!= -1){
            jAlert("Heading ada yang kosong!","Warning");
            return false;
        };

        //cheack deail
        var pool = new Array();
        $('.main').each(function(i,row) {
            var value = $(this).val();
            pool.push(value);
        });

        if(jQuery.inArray('', pool )!= -1 || jQuery.inArray('-', pool )!= -1){
            jAlert("Data ada yang kosong!","Warning");
            return false;
        };

        var attr = $("#modal-key").css('display');
        if (attr == 'none') {
            jAlert("Simpan Data Lahan Terlebih dahulu!",'Warning');
            return false;
        };


        $(".form-submit :input").not('.n_need').each(function(i,row){
            if ($(this).attr('disabled') == 'disabled') {
              dis1.push($(this).attr('id'));  
            };
        });

        $("#modal-form :input").not('.n_need').each(function(i,row){
            if ($(this).attr('disabled') == 'disabled') {
              dis2.push($(this).attr('id'));  
            };
        });

        $(".form-submit :input").not(':button, .n_need').removeAttr('disabled');
        $("#modal-form :input").removeAttr('disabled');

        var param = $('#top-modul :input').serialize()+'&'
                    +$('#head-modul :input').serialize()+'&'
                    +$('#tbl-input-trans :input').serialize()+'&'
                    +$('#form-modal :input').not(':button').serialize();

        var act = $(this).attr('act');
        var confirms = true;
        if (typeof act != "undefined" || act == 'grl') {
            var confirms = confirm('Persil yang sudah dibayar, hanya bisa memperbaharui no surat dan saksi - saksi.');
            
        }
        
        if(confirms){

            $.ajax({ // ajax call starts
                type : 'POST',
                url: $('.form-submit').attr('action'), // JQuery loads serverside.php
                dataType: 'json', // Choosing a JSON datatype
                data: param,
                success: function(data) // Variable data contains the data we get from serverside
                {   
                    if(data.output == 'true'){
                        $('#blok-key').show();
                        $("#modal-form :input").attr('disabled','disabled');
                        $("#head-modul :input").attr('disabled','disabled');
                        $("#tbl-input-trans :input").not('button[id^="cetak-lahan"]').attr('disabled','disabled');
                        $("#btn-simpan-lahan").attr('disabled','disabled');
                        $("#modal-footer").attr('disabled','disabled');
                        do_save('lahan');
                    }else{
                        $.each(dis1, function( key, value ) {
                            $('#'+value).attr('disabled','disabled');
                        });

                        $.each(dis2, function( key, value ) {
                            $('#'+value).attr('disabled','disabled');
                        });

                        $("#btn-simpan-lahan").removeAttr('disabled');
                        jAlert("Error!","warning");
                    }
                    $('#persil_id').attr('disabled','disabled');
                },error: function(XMLHttpRequest, textStatus, errorThrown) {
                    $.each(dis1, function( key, value ) {
                        $('#'+value).attr('disabled','disabled');
                    });

                    $.each(dis2, function( key, value ) {
                        $('#'+value).attr('disabled','disabled');
                    });
                    jAlert("Error "+errorThrown,'WARNING');
                    $(".backdrop").css("display","none");
                    $(".modals").css("display","none");
                } 
            });
        }
    });

    $("#btn-batal-form").click(function() {
        var dis1 = new Array();
        var dis2 = new Array();

        $('#method').val('update:form');
        
        //check heading
        var check = new Array();
        var check2 = new Array();
        $('#head-modul :input').not(':button, .n_need').each(function(i,row){
            var value = $(this).val();
            check.push(value);
        });

        if(jQuery.inArray('', check )!= -1){
            jAlert("Heading ada yang kosong!","Warning");
            return false;
        };

        $(".form-submit :input").not('.n_need').each(function(i,row){
            if ($(this).attr('disabled') == 'disabled') {
              dis1.push($(this).attr('id'));  
            };
        });

        $("#modal-form :input").not('.n_need').each(function(i,row){
            if ($(this).attr('disabled') == 'disabled') {
              dis2.push($(this).attr('id'));  
            };
        });

        $(".form-submit :input").not(':button, .n_need').removeAttr('disabled');
        $("#modal-form :input").removeAttr('disabled');

        var param = $('#top-modul :input').serialize()+'&'
                    +$('#head-modul :input').serialize();

        var attr = $("#modal-key").css('display');

        $.ajax({ // ajax call starts
            type : 'POST',
            url: $('.form-submit').attr('action'), // JQuery loads serverside.php
            dataType: 'json', // Choosing a JSON datatype
            data: param,
            success: function(data) // Variable data contains the data we get from serverside
            {   

                if(data.output == 'true'){
                    $('#modal-key').hide();
                    $("#modal-form :input").removeAttr('disabled');
                    $("#btn-simpan-form").removeAttr('disabled');

                }else if(data.output == 'approved'){
                    jAlert("Data sudah diapprove, tidak bisa batal simpan","warning");
                }else{
                    if (attr != 'none') {
                        $("#modal-form :input").attr('disabled','disabled');
                    };
                    jAlert("Error!","warning");
                }
                $('#persil_id').attr('disabled','disabled');
            },error: function(XMLHttpRequest, textStatus, errorThrown) {
                $.each(dis1, function( key, value ) {
                    $('#'+value).attr('disabled','disabled');
                });

                $.each(dis2, function( key, value ) {
                    $('#'+value).attr('disabled','disabled');
                });
                jAlert("Error "+errorThrown,'WARNING');
                $(".backdrop").css("display","none");
                $(".modals").css("display","none");
            }  
        });
    });

    $("#btn-simpan-double").click(function() {
        $('#method').val('insert:all');

        $("#tbl-input-row :input").removeAttr("disabled");
        $("#tbl-input-setup :input").removeAttr("disabled");
        $('.form-submit').trigger('submit','do:save#double');
        $('input[id^="check-all"]').prop('checked', false);
    });

    $("#btn-simpan-pejabat").click(function() {
        $('#method').val('insert:all');

        //check heading
        var check = new Array();
        $('#head-modul :input').not(':button').each(function(i,row){
            var value = $(this).val();
            check.push(value);
        });

        if(jQuery.inArray('', check )!= -1){
            jAlert("Heading ada yang kosong!","Warning");
            return false;
        };
        
        $('.form-submit').trigger('submit','do:other');
    });


    $("#btn-batal-trans").click(function() {
        var dis1 = new Array();
        var dis2 = new Array();

        $('#method').val('update');
        
        //check heading
        var check = new Array();
        var check2 = new Array();

        $('#head-modul :input').not(':button, .n_need').each(function(i,row){
            var value = $(this).val();
            check.push(value);
        });

        if(jQuery.inArray('', check )!= -1){
            jAlert("Heading ada yang kosong!","Warning");
            return false;
        };

        $(".form-submit :input").not('.n_need').each(function(i,row){
            if ($(this).attr('disabled') == 'disabled') {
              dis1.push($(this).attr('id'));  
            };
        });

        $("#modal-form :input").not('.n_need').each(function(i,row){
            if ($(this).attr('disabled') == 'disabled') {
              dis2.push($(this).attr('id'));  
            };
        });

        $(".form-submit :input").not(':button, .n_need').removeAttr('disabled');
        $("#modal-form :input").removeAttr('disabled');

        var param = $('#top-modul :input').serialize()+'&'
                    +$('#head-modul :input').serialize()+'&'
                    +$("#tbl-input-trans :input").serialize();

        $.ajax({ // ajax call starts
            type : 'POST',
            url: $('.form-submit').attr('action'), // JQuery loads serverside.php
            dataType: 'json', // Choosing a JSON datatype
            data: param,
            success: function(data) // Variable data contains the data we get from serverside
            {   

                if(data.output == 'true'){
                    $('#blok-key').hide();
                    $("#head-modul :input").not(':button').removeAttr('disabled');
                    $("#tbl-input-trans :input").removeAttr('disabled');
                    $("#btn-simpan-lahan").removeAttr('disabled');

                    $("#modal-footer").removeAttr('disabled');
                    $('input[id^="chk-box"]').each(function(i,row) {
                        var btn = $(this).closest('tr').find('button').attr('id');
                        row_saved('#'+btn,'1');
                    });
                    $('input[id^="optionBarang-"]').not('.main').attr('disabled','disabled');
                    $('#btn-proses').attr('disabled','disabled');
                    $('#btn-simpan-pejabat').removeAttr('disabled');

                    if (typeof lock_data !== 'undefined' && $.isFunction(lock_data)) {
                        lock_data('1');
                    }

                    $("input[id^=o_bayar]:radio").attr('disabled',true);
                    disabled_bottom('1');
                }else if(data.output == 'approved'){
                    jAlert("Data sudah disetujui oleh yang bersangkutan, tidak bisa batal simpan","warning");
                }else{
                    $.each(dis1, function( key, value ) {
                        $('#'+value).attr('disabled','disabled');
                    });

                    $.each(dis2, function( key, value ) {
                        $('#'+value).attr('disabled','disabled');
                    });

                    jAlert("Error!","warning");
                }
                $('.proses').attr('disabled','disabled');
            },error: function(XMLHttpRequest, textStatus, errorThrown) {
                $.each(dis1, function( key, value ) {
                    $('#'+value).attr('disabled','disabled');
                });

                $.each(dis2, function( key, value ) {
                    $('#'+value).attr('disabled','disabled');
                });

                jAlert("Error "+errorThrown,'WARNING');
                $(".backdrop").css("display","none");
                $(".modals").css("display","none");
                $('.proses').attr('disabled','disabled');
            }  
        });
    });

    $("#btn-delete").click(function() {
        $('#method').val('delete');
        
        //check heading
        var check = new Array();
        var check2 = new Array();
        var dis1 = new Array();
        var dis2 = new Array();

        $('#head-modul :input').not(':button, .n_need').each(function(i,row){
            var value = $(this).val();
            check.push(value);
        });

        if(jQuery.inArray('', check )!= -1){
            jAlert("Heading ada yang kosong!","Warning");
            return false;
        };

        $(".form-submit :input").not('.n_need').each(function(i,row){
            if ($(this).attr('disabled') == 'disabled') {
              dis1.push($(this).attr('id'));  
            };
        });

        $("#modal-form :input").not('.n_need').each(function(i,row){
            if ($(this).attr('disabled') == 'disabled') {
              dis2.push($(this).attr('id'));  
            };
        });

        $(".form-submit :input").not(':button, .n_need').removeAttr('disabled');
        $("#modal-form :input").removeAttr('disabled');

        var param = $('#top-modul :input').serialize()+'&'
                    +$('#head-modul :input').serialize();

        var attr = $("#modal-key").css('display');
        var attr2 = $("#blok-key").css('display');

        if (typeof attr2 !== "undefined") {
            if (attr2 != 'none') {
                jAlert('Batal simpan terlebih dahulu','Warning');
                return false;
            };
        }

        if (typeof attr !== "undefined") {
            if (attr != 'none') {
                jAlert('Batal simpan terlebih dahulu','Warning');
                return false;
            };
        }

        
        jConfirm('Apakah anda yakin akan menghapus semua data ini?', 'Confirmation Dialog', function(r) {
            if(r){
                $.ajax({ // ajax call starts
                    type : 'POST',
                    url: $('.form-submit').attr('action'), // JQuery loads serverside.php
                    dataType: 'json', // Choosing a JSON datatype
                    data: param,
                    success: function(data) // Variable data contains the data we get from serverside
                    {   
                        var output = data.output;
                        if(output == 'true'){
                            var url = $('#u_delete').val();
                            window.open(url,"_self");
                        }else if(output == 'head-key'){
                            jAlert('Harus batal simpan terlebih dahulu', 'Warning');
                        }else if(output == 'det-key'){
                            jAlert('Hapus detail transaksi terlebih dahulu!', 'Warning');
                        }else{
                            $.each(dis1, function( key, value ) {
                                $('#'+value).attr('disabled','disabled');
                            });

                            $.each(dis2, function( key, value ) {
                                $('#'+value).attr('disabled','disabled');
                            });
                            jAlert('Gagal Hapus Data!!','Warning');
                        }
                        $(".backdrop").css("display","none");
                        $(".modals").css("display","none");   
                    },error: function(XMLHttpRequest, textStatus, errorThrown) {
                        $.each(dis1, function( key, value ) {
                            $('#'+value).attr('disabled','disabled');
                        });

                        $.each(dis2, function( key, value ) {
                            $('#'+value).attr('disabled','disabled');
                        });
                        jAlert("Error "+errorThrown,'WARNING');
                        $(".backdrop").css("display","none");
                        $(".modals").css("display","none");
                    }  
                });
            }
        });
    });

    $("#btn-delete-form").click(function() {
        $('#method').val('delete:form');
        
        //check heading
        var check = new Array();
        var check2 = new Array();
        var dis1 = new Array();
        var dis2 = new Array();

        $('#head-modul :input').not(':button, .n_need').each(function(i,row){
            var value = $(this).val();
            check.push(value);
        });

        if(jQuery.inArray('', check )!= -1){
            jAlert("Heading ada yang kosong!","Warning");
            return false;
        };

        $(".form-submit :input").not('.n_need').each(function(i,row){
            if ($(this).attr('disabled') == 'disabled') {
              dis1.push($(this).attr('id'));  
            };
        });

        $("#modal-form :input").not('.n_need').each(function(i,row){
            if ($(this).attr('disabled') == 'disabled') {
              dis2.push($(this).attr('id'));  
            };
        });

        $(".form-submit :input").not(':button, .n_need').removeAttr('disabled');
        $("#modal-form :input").removeAttr('disabled');

        var param = $('#top-modul :input').serialize()+'&'
                    +$('#head-modul :input').serialize();

        var attr = $("#modal-key").css('display');
        if (attr != 'none') {
            jAlert('Batal simpan terlebih dahulu','Warning');
            return false;
        };

        jConfirm('Apakah anda yakin akan menghapus semua data ini?', 'Confirmation Dialog', function(r) {
            if(r){
                $.ajax({ // ajax call starts
                    type : 'POST',
                    url: $('.form-submit').attr('action'), // JQuery loads serverside.php
                    dataType: 'json', // Choosing a JSON datatype
                    data: param,
                    success: function(data) // Variable data contains the data we get from serverside
                    {   
                        if(data.output == 'true'){
                            $('#modal-key').hide();
                            $("#modal-form :input").removeAttr('disabled');
                            $("#btn-simpan-form").removeAttr('disabled');
                            $("#modal-form :input").not('.date').val('');
                        }else{
                            $.each(dis1, function( key, value ) {
                                $('#'+value).attr('disabled','disabled');
                            });

                            $.each(dis2, function( key, value ) {
                                $('#'+value).attr('disabled','disabled');
                            });
                            jAlert("Error!","warning");
                        }
                    },error: function(XMLHttpRequest, textStatus, errorThrown) {
                        $.each(dis1, function( key, value ) {
                            $('#'+value).attr('disabled','disabled');
                        });

                        $.each(dis2, function( key, value ) {
                            $('#'+value).attr('disabled','disabled');
                        });
                        jAlert("Error "+errorThrown,'WARNING');
                        $(".backdrop").css("display","none");
                        $(".modals").css("display","none");
                    }  
                });
            }
        });
    });
    

    $(document).on('click',"button[id^='btn-lhnsync']" ,function() {
        $('#method').val('insert:row');
        
        //check heading
        var check = new Array();
        $('#head-modul :input').not(':button, .n_need').each(function(i,row){
            var value = $(this).val();
            check.push(value);
        });

        if(jQuery.inArray('', check )!= -1){
            jAlert("Heading ada yang kosong!","Warning");
            return false;
        };

        //check detail
        var value = $(this).closest('tr').find('.main').val();
        if (value == '' || value == '-') {
            jAlert("Data kosong!","warning");
            return false;
        };

        var attr = $("#modal-key").css('display');
        if (attr == 'none') {
            jAlert("Simpan Data Lahan Terlebih dahulu!",'Warning');
            return false;
        };


        var attr1 = $("#modal-key").css('display');
        if (attr1 != 'none') {
            $("#modal-form :input").removeAttr('disabled');
        };

        var attr2 = $("#blok-key").css('display');
        $("#head-form :input").removeAttr('disabled');
        $("#tbl-input-trans").removeAttr('disabled');

        $('#persil_id').removeAttr('disabled');
        var param = $('#top-modul :input').serialize()+'&'
                    +$('#head-modul :input').serialize()+'&'
                    +$('#tbl-input-trans :input').serialize()+'&'
                    +$('#form-modal :input').not(':button').serialize()+'&'
                    +'index='+$(this).closest('tr').index();

        var btn = $(this).attr('id');
        $.ajax({ // ajax call starts
            type : 'POST',
            url: $('.form-submit').attr('action'), // JQuery loads serverside.php
            dataType: 'json', // Choosing a JSON datatype
            data: param,
            success: function(data) // Variable data contains the data we get from serverside
            {   
                if(data.output == 'true'){
                    $('#blok-key').show();
                    $("#modal-form :input").attr('disabled','disabled');
                    $("#modal-footer").attr('disabled','disabled');
                    row_savednotlock('#'+btn,'2');

                    var value = $('#'+btn).closest('tr').find('.main').val();
                    $('#'+btn).closest('tr').find('.last').val(value);
                }else{
                    if (attr != 'none') {
                        $("#modal-form :input").attr('disabled','disabled');
                    };

                    if (attr2 != 'none') {
                        $("#head-form :input").attr('disabled','disabled');
                        $("#tbl-input-trans").attr('disabled','disabled');

                    };
                    jAlert("Error!","warning");
                }
                $('#persil_id').attr('disabled','disabled');
            }
        });
    });

    $(document).on('click',"button[id^='btn-sync']" ,function() {
        $('#method').val('insert:row');
        
        //check heading
        var check = new Array();
        $('#head-modul :input').not(':button, .n_need').each(function(i,row){
            var value = $(this).val();
            check.push(value);
        });

        if(jQuery.inArray('', check )!= -1){
            jAlert("Heading ada yang kosong!","Warning");
            return false;
        };

        //check detail
        var value = $(this).closest('tr').find('.main').val();
        if (value == '' || value == '-') {
            jAlert("Data kosong!","warning");
            return false;
        };

        var param = $('#top-modul :input').serialize()+'&'
                    +$('#head-modul :input').serialize()+'&'
                    +$(this).closest('tr').find('input').serialize()+'&'
                    +$('.lower-container :input').serialize();

        var btn = $(this).attr('id');
        $.ajax({ // ajax call starts
            type : 'POST',
            url: $('.form-submit').attr('action'), // JQuery loads serverside.php
            dataType: 'json', // Choosing a JSON datatype
            data: param,
            success: function(data) // Variable data contains the data we get from serverside
            {   
                if(data.output == 'true'){
                    if ($('#modul').val() == 'setup') {
                        row_saved('#'+btn,'2');
                    }else{
                        row_savednotlock('#'+btn,'2');
                    }

                    var value = $('#'+btn).closest('tr').find('.main').val();
                    $('#'+btn).closest('tr').find('.last').val(value);
                }else{
                    jAlert("Error!","warning");
                }
            }
        });
    });

    $(document).on('click',"button[id^='btn-dbsync']" ,function() {
        $('#method').val('insert:row');
        
        var param = $('#top-modul :input').serialize()+'&'
                    +$('#head-modul :input').serialize()+'&'
                    +$(this).closest('tr').find('input').serialize()+'&'
                    +$(this).closest('tr').next().find('input').serialize();

        var btn = $(this).attr('id');
        $.ajax({ // ajax call starts
            type : 'POST',
            url: $('.form-submit').attr('action'), // JQuery loads serverside.php
            dataType: 'json', // Choosing a JSON datatype
            data: param,
            success: function(data) // Variable data contains the data we get from serverside
            {   
                if(data.output == 'true'){
                    row_saved('#'+btn,'2');
                }else{
                    jAlert("Error!","warning");
                }
            }
        });
    });

    $("#btn-batal-satuan").click(function() {
        $('#method').val('update');

        var role = $(this).attr('role');
        if (role == 'long') {
            $('input[id^="chk-box"]:checked').closest('tr').find('input,button').not('input[id^="chk-box"]').removeAttr('disabled');
            $('input[id^="chk-box"]:checked').closest('tr').next().find('input,button').not('input[id^="chk-box"]').removeAttr('disabled');
        }else{
            $('input[id^="chk-box"]:checked').closest('tr').find('input,button').not('input[id^="chk-box"]').removeAttr('disabled');
        }

        var component = new Array();
        $(".form-submit :input").each(function(i,val){
            if ($(this).attr('disabled') == 'disabled') {
                component.push($(this).attr('id'));  
            };
        });

        $(".form-submit :input").removeAttr('disabled');

        var param = $('#top-modul :input').serialize()+'&'
                    +$('#head-modul :input').serialize()+'&'
                    +$('input[id^="chk-box"]:checked').closest('tr').find('input').serialize();

        $.ajax({ // ajax call starts
            type : 'POST',
            url: $('.form-submit').attr('action'), // JQuery loads serverside.php
            dataType: 'json', // Choosing a JSON datatype
            data: param,
            success: function(data) // Variable data contains the data we get from serverside
            {   
                if(data.output == 'true'){
                    $.each(component, function( key, value ) {
                        $('#'+value).attr('disabled','disabled');
                    });

                    $('input[id^="chk-box"]:checked').each(function(i,row) {
                        var btn = $(this).closest('tr').find('button[id^="btn-sync"]').attr('id');

                        if (role == 'long') {
                            var btn = $(this).closest('tr').find('button[id^="btn-dbsync"]').attr('id');
                        }
            
                        row_saved('#'+btn,'1');
                        disabled_bottom('1');
                    });
                }else{
                    $.each(component, function( key, value ) {
                        $('#'+value).attr('disabled','disabled');
                    });

                    if (role == 'long') {
                        $('input[id^="chk-box"]:checked').closest('tr').find('input,button').not('input[id^="chk-box"]').removeAttr('disabled');
                        $('input[id^="chk-box"]:checked').closest('tr').next().find('input,button').not('input[id^="chk-box"]').removeAttr('disabled');
                    }else{
                        $('input[id^="chk-box"]:checked').closest('tr').find('input,button').not('input[id^="chk-box"]').removeAttr('disabled');
                    }
                    jAlert("Error!","warning");
                }
            },error: function(XMLHttpRequest, textStatus, errorThrown) {
                $.each(component, function( key, value ) {
                    $('#'+value).attr('disabled','disabled');
                });

                if (role == 'long') {
                    $('input[id^="chk-box"]:checked').closest('tr').find('input,button').not('input[id^="chk-box"]').removeAttr('disabled');
                    $('input[id^="chk-box"]:checked').closest('tr').next().find('input,button').not('input[id^="chk-box"]').removeAttr('disabled');
                }else{
                    $('input[id^="chk-box"]:checked').closest('tr').find('input,button').not('input[id^="chk-box"]').removeAttr('disabled');
                }
                
                jAlert("Error",'WARNING');
                $(".backdrop").css("display","none");
                $(".modals").css("display","none");
            }  
        });
    });
    
    $("#btn-batal-simpan").click(function() {
        $('#method').val('update');

        $('#head-modul :input').removeAttr('disabled');
        var param = $('#top-modul :input').serialize()+'&'
                    +$('#head-modul :input').serialize();

        $.ajax({ // ajax call starts
            type : 'POST',
            url: $('.form-submit').attr('action'), // JQuery loads serverside.php
            dataType: 'json', // Choosing a JSON datatype
            data: param,
            success: function(data) // Variable data contains the data we get from serverside
            {   
                if(data.output == 'true'){
                    $('input[id^="chk-box"]:checked').each(function(i,row) {
                        var btn = $(this).closest('tr').find('button[id^="btn-sync"]').attr('id');
                        row_saved('#'+btn,'1');
                        disabled_bottom('1');
                    });
                }else{
                    $('#head-modul :input').attr('disabled','disabled');
                    jAlert("Error!","warning");
                }
            }
        });
    });
    
    $("#btn-hapus-detail").click(function(event) {
        $('#method').val('delete');

        var role = $(this).attr('role');
        var button = 'button[id^="btn-sync"]';

        if (role == 'long') {
            button = 'button[id^="btn-dbsync"]';
        };

        var pool = new Array();
        $('input[id^="chk-box"]:checked').each(function(i,row) {
            disabled = $(this).closest('tr').find(button).attr('disabled');
            pool.push(disabled);
        });


        if(jQuery.inArray('disabled', pool )!= -1){
            jAlert("Batal simpan terlebih dahulu!","Warning");
            return false;
        };

        var component = new Array();
        $(".form-submit :input").each(function(i,val){
            if ($(this).attr('disabled') == 'disabled') {
                component.push($(this).attr('id'));  
            };
        });

        $(".form-submit :input").removeAttr('disabled');

        $('input[id^="chk-box"]:checked').closest('tr').find('input,button').not('input[id^="chk-box"]').removeAttr('disabled');
        var param = $('#top-modul :input').serialize()+'&'
                    +$('#head-modul :input').serialize()+'&'
                    +$('input[id^="chk-box"]:checked').closest('tr').find('input').serialize(); 

        $.ajax({ // ajax call starts
            type : 'POST',
            url: $('.form-submit').attr('action'), // JQuery loads serverside.php
            dataType: 'json', // Choosing a JSON datatype
            data: param,
            success: function(data) // Variable data contains the data we get from serverside
            {   
                if(data.output == 'true'){
                    $('input[id^="chk-box"]:checked').each(function(i,row) {
                        if (role == 'long') {
                            $(this).closest('tr').next('tr').remove();
                            $(this).closest('tr').remove(); 
                        }else{
                            $(this).closest('tr').remove();
                        }
                    });

                    if ($('input[id^="chk-box"]').closest('table tr').length == 0) {
                        reset_data();
                    };
                }else if(data.output == 'used'){
                    jAlert("Kode sedang digunakan!","warning");
                }else if(data.output == 'not-allowed'){
                    jAlert("Tidak bisa menghapus Kode Perkiraan Grup !!!",'Warning');
                }else if(data.output == 'kode-used'){
                    jAlert("Data tidak bisa dihapus, Ada Nilai Saldo Pada Kode Perkiraan tsb !!!",'Warning');
                }else if(data.output == 'sub-exist'){
                    jAlert("Hapus sub level terlebih dahulu !!!",'Warning');
                }else if(data.output.indexOf("trans-used") >= 0){
                    jAlert("Data tidak bisa dihapus, sedang digunakan dalam transaksi !!!"+data.output.replace("trans-used",""),'Warning');
                }else if(data.output == 'batal'){
                    jAlert("Batal simpan terlebih dahulu !!!",'Warning');
                }else if(data.output == 'fail'){
                    jAlert("Gagal Hapus Data !!!",'Warning');
                }else{
                    $('input[id^="chk-box"]:checked').closest('tr').find('input,button').not('input[id^="chk-box"]').attr('disabled','disabled');
                    jAlert("Error!","warning");
                }

                $.each(component, function( key, value ) {
                    $('#'+value).attr('disabled','disabled');
                });
            }
        });
    });

    $("#btn-hapus-trans").click(function(event) {
        $('#method').val('hapus');


        var pool = new Array();
        var min = new Array();
        $('input[id^="chk-box"]:checked').each(function(i,row) {
            var vl = $(this).closest('tr').find('input[id^="input-jmlh-id"]').attr('id');
            disabled = $(this).closest('tr').find('p[id^="sync"]').css('display');
            pool.push(disabled);
            min.push(vl);
        });

        if(jQuery.inArray('none', pool )!= -1){
            jAlert("Batal simpan terlebih dahulu!","Warning");
            return false;
        };

        $('#persil_id').removeAttr('disabled');
        var param = $('#top-modul :input').serialize()+'&'
                    +$('#head-modul :input').serialize()+'&'
                    +$('input[id^="chk-box"]:checked').closest('tr').find('input').serialize(); 

        $.ajax({ // ajax call starts
            type : 'POST',
            url: $('.form-submit').attr('action'), // JQuery loads serverside.php
            dataType: 'json', // Choosing a JSON datatype
            data: param,
            success: function(data) // Variable data contains the data we get from serverside
            {   
                if(data.output == 'true'){
                    if (typeof calculate_heading !== 'undefined' && $.isFunction(calculate_heading)) {
                        calculate_heading(min);  
                    }

                    $('input[id^="chk-box"]:checked').each(function(i,row) {
                        $(this).closest('tr').remove();
                    });

                    if ($('input[id^="chk-box"]').closest('table tr').length == 0) {
                        reset_data();
                    };
                }else if(data.output == 'used'){
                    jAlert("Kode sedang digunakan!","warning");
                }else{
                    $('input[id^="chk-box"]:checked').closest('tr').find('input,button').not('input[id^="chk-box"]').attr('disabled','disabled');
                    jAlert("Error!","warning");
                }

                var attr2 = $("#blok-key").css('display');
                if (attr2 != 'none') {
                    $('#persil_id').attr('disabled','disabled');
                };
            }
        });
    });
    
    $('button[id^="cetak-action"]').click(function(event) {
        var attr = $("#persil_id").attr('disabled');
        if (attr == 'disabled') {
            $('#persil_id').removeAttr('disabled');
        };

        if (typeof rep_prerequisites !== 'undefined' && $.isFunction(rep_prerequisites)) {
            var result = rep_prerequisites();
            if (result == false) {
                return false;
            };
        }

        var dis = new Array();
        $(".form-submit :input").not('.n_need').each(function(i,row){
            if ($(this).attr('disabled') == 'disabled') {
              dis.push($(this).attr('id'));  
            };
        });
            
        $(".form-submit :input").not('.n_need').removeAttr('disabled');

        var url = $(this).attr('url')+'?'+$('#head-modul :input').serialize()+'&tipe='+$(this).attr('tipe');
        if (attr == 'disabled') {
            $('#persil_id').attr('disabled','disabled');
        };
        
        $.each(dis, function( key, value ) {
            $('#'+value).attr('disabled','disabled');
        });
        window.open(url);
        return false;
    });

    $('#btn-test').click(function(event) {
        mySandwich('ham', 'cheese', function() {
            alert('Finished eating my sandwich.');
        });
    });
});

function get_site_name(url,site,name,id){
    $.ajax({ // ajax call starts
        type : 'POST',
        url: url+'/'+site, // JQuery loads serverside.php
        dataType: 'json', // Choosing a JSON datatype
        data: null,
        success: function(data) // Variable data contains the data we get from serverside
        {   
            var dor =  new Array;
            var n = data.data.length;
            if (n != 0) {
                var nama = $.trim(data.data[0].nama_pt);
                if (typeof id === "undefined") {
                    $('#input-site-name').val(nama+' - '+name);
                }else{
                    $('#'+id).val(nama+' - '+name);
                }
                
            }
        }
    });
}


function row_saved(btn,flag){
    if(btn.indexOf('btn-dbsync') == -1){
        if (flag == '1') {
            $(btn).children(':eq(0)').css("display","");
            $(btn).children(':eq(1)').css("display","none");
            $(btn).css("background-color","#CC0000");
            $(btn).closest('tr').find('input,button').removeAttr('disabled');
        }else{
            $(btn).children(':eq(0)').css("display","none");
            $(btn).children(':eq(1)').css("display","");
            $(btn).css("background-color","#009900");
            $(btn).closest('tr').find('input,button').not('input[id^="chk-box"]').attr('disabled','disabled');
        }
    }else{
        if (flag == '1') {
            $(btn).children(':eq(0)').css("display","");
            $(btn).children(':eq(1)').css("display","none");
            $(btn).css("background-color","#CC0000");
            $(btn).closest('tr').find('input,button').removeAttr('disabled');
            $(btn).closest('tr').next().find('input,button').removeAttr('disabled');
        }else{
            $(btn).children(':eq(0)').css("display","none");
            $(btn).children(':eq(1)').css("display","");
            $(btn).css("background-color","#009900");
            $(btn).closest('tr').find('input,button').not('input[id^="chk-box"]').attr('disabled','disabled');
            $(btn).closest('tr').next().find('input,button').not('input[id^="chk-box"]').attr('disabled','disabled');
        }
    }   
}

function row_savednotlock(btn,flag){
    if (flag == '1') {
        $(btn).children(':eq(0)').css("display","");
        $(btn).children(':eq(1)').css("display","none");
        $(btn).css("background-color","#CC0000");
    }else{
        $(btn).children(':eq(0)').css("display","none");
        $(btn).children(':eq(1)').css("display","");
        $(btn).css("background-color","#009900");
    } 
}

function do_save(tipe){
    var btn = "button[id^='btn-sync']";
    if (tipe == 'double') {
        btn = "button[id^='btn-dbsync']";
    };

    if (tipe == 'lahan') {
        btn = "button[id^='btn-lhnsync']";
    };
    
    $('#h_flag').val('2');
    $(btn).each(function () {
        row_saved('#'+$(this).attr('id'),'2');
    });



    populate_main();
    disabled_bottom(2);
}

function disabled_bottom(flag){
    if (flag == '1') {
        $('button[id^="btn-add-row"]').removeAttr("disabled");
        $('button[id^="btn-simpan"]').removeAttr("disabled");
        $('button[id^="btn-hapus"]').removeAttr("disabled");
        $('button[id^="btn-delete"]').removeAttr('disabled');
        $('#btn-disetujui').removeAttr('disabled');
        $('#input-setuju-id').removeAttr('disabled');

        $('#btn-npk1').removeAttr('disabled');
        $('#kode_npk1').removeAttr('disabled');
        $('#btn-npk2').removeAttr('disabled');
        $('#kode_npk2').removeAttr('disabled');
        $('#btn-npk3').removeAttr('disabled');
        $('#kode_npk3').removeAttr('disabled');
        $('#btn-npk4').removeAttr('disabled');
        $('#kode_npk4').removeAttr('disabled');
        $('#btn-npk5').removeAttr('disabled');
        $('#kode_npk5').removeAttr('disabled');
    }else{
        $('button[id^="btn-add-row"]').attr("disabled","disabled");
        $('button[id^="btn-simpan"]').attr("disabled","disabled");
        $('button[id^="btn-hapus"]').attr("disabled","disabled");
        $('button[id^="btn-delete"]').attr("disabled","disabled");
        $('#btn-disetujui').attr("disabled","disabled");
        $('#input-setuju-id').attr("disabled","disabled");

        $('#btn-npk1').attr("disabled","disabled");
        $('#kode_npk1').attr("disabled","disabled");
        $('#btn-npk2').attr("disabled","disabled");
        $('#kode_npk2').attr("disabled","disabled");
        $('#btn-npk3').attr("disabled","disabled");
        $('#kode_npk3').attr("disabled","disabled");
        $('#btn-npk4').attr("disabled","disabled");
        $('#kode_npk4').attr("disabled","disabled");
        $('#btn-npk5').attr("disabled","disabled");
        $('#kode_npk5').attr("disabled","disabled");
    }
}

function populate_main(){
    $('.main').each(function(i,row) {
        var value = $(this).val();
        $(this).closest('tr').find('.last').val(value);
    });
}

function populate_radion(){
    $('.main:checked').each(function(i,row) {
        var value = $(this).val();
        $(this).closest('tr').find('.last').val(value);
    });
}

