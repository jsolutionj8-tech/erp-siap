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
        "scrollX":"0px",
        "scrollCollapse": false,
        "paging": false,
        "bFilter": false, 
        "bInfo": false,
        "bSort": false,
        "bAutoWidth": false,
        //"bAutoWidth": false // Disable the auto width calculation 
    });

    $(window).resize( function () {
        table.columns.adjust();
    });
    
    $("#btn-site").click(function() {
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
                    $('#global-sel-id').append(html);
                    $('#global-sel-id').append('</tbody>');
                    $('#global-modal').modal('show');
                }else{
                    jAlert('Data Kosong!','Warning');
                }
            }
        });
    });

    $(document).on('click',"button[id^='btn-lokasi']" ,function() {

        showAllrow("global-sel-id");
        var k_pt = $("#input-site-id").val();
        var url = u_lokasi;

        if (k_pt.length == 0)  {
            jAlert('KODE PT KOSONG!','Warning');
            return false;
        };

        var param = $.param({ 'k_pt' :  k_pt });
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
                    var html = "";
                    $.each(data.data, function(i,row){
                        html += '<tr>';
                        html += "<td>"+$.trim(row.kode_identitas)+"</td><td>"+$.trim(row.kode_blok)+"</td>";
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
                    jAlert('List Lokasi Kosong!', 'Warning');
                }
            }
        });
    });

    $(document).on('click', 'button[id^="btn-perk"]',function() {
        var k_pt = $("#input-site-id").val();
        var url = u_perk;

        if (k_pt.length == 0)  {
            jAlert('KODE PT KOSONG!','Warning');
            return false;
        };

        var param = $.param({ 'k_pt' :  k_pt, 'k_perk': '' });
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

                        if (dor["level"] == 1 || dor["level"] == 2 || dor["level"] == 3 || dor["level"] == 4){
                            html += '<tr style="background-color:#dff0d8; cursor:not-allowed;">';
                        }else{
                            html += '<tr>';
                        }

                        if (dor["level"] == 1) {
                            html += "<td>"+dor["kode_perkiraan"]+"</td>"
                                    +"<td>"+dor["nama_perkiraan"]+"</td>"
                                    +"<td style='display:none;'>"+dor["level"]+"</td>";
                        };
                        
                        if(dor["level"] == 2){
                            html += "<td>"+dor["kode_perkiraan"]+"</td>"
                                    +"<td style='padding-left:45px;'>"+dor["nama_perkiraan"]+"</td>"
                                    +"<td style='display:none;'>"+dor["level"]+"</td>";
                        }

                        if(dor["level"] == 3){
                            html += "<td>"+dor["kode_perkiraan"]+"</td>"
                                    +"<td style='padding-left:65px;'>"+dor["nama_perkiraan"]+"</td>"
                                    +"<td style='display:none;'>"+dor["level"]+"</td>";                        
                        }

                        if(dor["level"] == 4){
                            html += "<td>"+dor["kode_perkiraan"]+"</td>"
                                    +"<td style='padding-left:85px;'>"+dor["nama_perkiraan"]+"</td>"
                                    +"<td style='display:none;'>"+dor["level"]+"</td>";
                        }

                        if(dor["level"] == 5){
                            html += "<td>"+dor["kode_perkiraan"]+"</td>"
                                    +"<td style='padding-left:105px;'>"+dor["nama_perkiraan"]+"</td>"
                                    +"<td style='display:none;'>"+dor["level"]+"</td>";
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

    $(document).on('click',"button[id^='btn-bagian']" ,function() {
        $('#global-modal-label').text('BAGIAN LIST');
        $('#global-sel-id').html('');
        $('#global-sel-id').append('<tbody>');
        var bagian = ['TANAMAN','TEKNIK','UMUM','PABRIK','CSR'];
        for (var i = 1; i <= 5; i++) {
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
                    do_save('single');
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


    $("#btn-batal-lahan").click(function() {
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
                    +$('#head-modul :input').serialize();
        $.ajax({ // ajax call starts
            type : 'POST',
            url: $('.form-submit').attr('action'), // JQuery loads serverside.php
            dataType: 'json', // Choosing a JSON datatype
            data: param,
            success: function(data) // Variable data contains the data we get from serverside
            {   
                if(data.output == 'true'){
                    $('#blok-key').hide();
                    $("#head-modul :input").removeAttr('disabled');
                    $("#tbl-input-trans :input").removeAttr('disabled');
                    $("#btn-simpan-lahan").removeAttr('disabled');
                    $("#modal-footer").removeAttr('disabled');
                    $('input[id^="chk-box"]').each(function(i,row) {
                        var btn = $(this).closest('tr').find('button[id^="btn-lhnsync"]').attr('id');
                        row_saved('#'+btn,'1');
                        disabled_bottom('1');
                    });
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
                    +$('#form-modal :input').not(':button').serialize();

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
                    +$(this).closest('tr').find('input').serialize();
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
                    +$(this).closest('tr').find('input').serialize()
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
                        var btn = $(this).closest('tr').find('button[id^="btn-sync"]').attr('id');
                        var btn_db = $(this).closest('tr').find('button[id^="btn-dbsync"]').attr('id');
                        row_saved('#'+btn,'1');
                        disabled_bottom('1');
                    });
                }else{
                    $('input[id^="chk-box"]:checked').closest('tr').find('input,button').not('input[id^="chk-box"]').attr('disabled','disabled');
                    jAlert("Error!","warning");
                }
            },error: function(XMLHttpRequest, textStatus, errorThrown) {
                $('input[id^="chk-box"]:checked').closest('tr').find('input,button').not('input[id^="chk-box"]').attr('disabled','disabled');
                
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
                        var btn_db = $(this).closest('tr').find('button[id^="btn-dbsync"]').attr('id');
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
            debugger;
            pool.push(disabled);
        });


        if(jQuery.inArray('disabled', pool )!= -1){
            jAlert("Batal simpan terlebih dahulu!","Warning");
            return false;
        };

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
            }
        });
    });

    $("#btn-hapus-trans").click(function(event) {
        $('#method').val('hapus');


        var pool = new Array();
        $('input[id^="chk-box"]:checked').each(function(i,row) {
            disabled = $(this).closest('tr').find('p[id^="sync"]').css('display');
            pool.push(disabled);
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

    $("#btn-hapus-double").click(function(event) {
        $('#method').val('delete');


        var pool = new Array();
        $('input[id^="chk-box"]:checked').each(function(i,row) {
            disabled_db = $(this).closest('tr').find('button[id^="btn-dbsync"]').attr('disabled');
            pool.push(disabled_db);
        });

        if(jQuery.inArray('disabled', pool )!= -1){
            jAlert("Batal simpan terlebih dahulu!","Warning");
            return false;
        };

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
                        $(this).closest('tr').next('tr').remove();
                        $(this).closest('tr').remove(); 
                    });

                    if ($('input[id^="chk-box"]').closest('table tr').length == 0) {
                        reset_data();
                    };
                }else{
                    $('input[id^="chk-box"]:checked').closest('tr').find('input,button').not('input[id^="chk-box"]').attr('disabled','disabled');
                    jAlert("Error!","warning");
                }
            }
        });
    });
    
    $('button[id^="cetak-action"]').click(function(event) {
        var attr = $("#persil_id").attr('disabled');
        if (attr == 'disabled') {
            $('#persil_id').removeAttr('disabled');
        };

        var url = $(this).attr('url')+'?'+$('#head-modul :input').serialize()+'&tipe='+$(this).attr('tipe');
        if (attr == 'disabled') {
            $('#persil_id').attr('disabled','disabled');
        };
        
        window.open(url);
        return false;
    });

    $('#btn-test').click(function(event) {
        mySandwich('ham', 'cheese', function() {
            alert('Finished eating my sandwich.');
        });
    });
});

function get_site_name(url,site,name){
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
                $('#input-site-name').val(nama+' - '+name);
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
    }else{
        $('button[id^="btn-add-row"]').attr("disabled","disabled");
        $('button[id^="btn-simpan"]').attr("disabled","disabled");
        $('button[id^="btn-hapus"]').attr("disabled","disabled");
        $('button[id^="btn-delete"]').removeAttr('disabled');
    }
}

function populate_main(){
    $('.main').each(function(i,row) {
        var value = $(this).val();
        $(this).closest('tr').find('.last').val(value);
    });
}

