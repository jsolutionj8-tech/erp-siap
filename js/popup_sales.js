 $(document).ready(function() {

 //popup site   
 $("#btn-site").click(function() {
        showAllrow("global-sel-id");
        $.ajax({ // ajax call starts
            url: $(this).attr('url'), // JQuery loads serverside.php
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
                            html += "<td>"+dor["kode_pt"]+" <td>"+dor["nama_pt"]+"</td><td style='display:none;'>"+dor["no_lokasi"]+"</td>";
                        };
                        
                        if(dor["option_level"] == 1){
                            //$('#global-sel-id').append("<td>"+dor["kode_pt"]+" <td style='padding-left:45px;'>"+dor["nama_pt"]+"</td><td>&nbsp;</td>");
                            html += "<td>"+dor["kode_pt"]+" <td style='padding-left:45px;'>"+dor["nama_pt"]+"</td><td style='display:none;'>"+dor["no_lokasi"]+"</td>";
                        }

                        if(dor["option_level"] == 2){
                            //$('#global-sel-id').append("<td>"+dor["kode_pt"]+"<td style='padding-left:65px;'>"+dor["nama_pt"]+"</td><td>&nbsp;</td>");
                            html += "<td>"+dor["kode_pt"]+"<td style='padding-left:65px;'>"+dor["nama_pt"]+"</td><td style='display:none;'>"+dor["no_lokasi"]+"</td>";
                        }

                        if(dor["option_level"] == 3){
                            //$('#global-sel-id').append("<td>"+dor["kode_pt"]+"<td style='padding-left:85px;'>"+dor["nama_pt"]+"</td><td>&nbsp;</td>");
                            html += "<td>"+dor["kode_pt"]+"<td style='padding-left:85px;'>"+dor["nama_pt"]+"</td><td style='display:none;'>"+dor["no_lokasi"]+"</td><td style='display:none;'>"+dor["option_level"]+"</td>";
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

    // popup SO
    $("#btn-so").click(function() {
        showAllrow("global-sel-id");
        var site_id = $('#input-site-id').val();

        if (typeof site_id === "undefined" || site_id.length == 0) {
            alert('site kosong!');
            return false;
        }

        $.ajax({ // ajax call starts
            url: $(this).attr('url')+'/'+site_id, // JQuery loads serverside.php
            dataType: 'json', // Choosing a JSON datatype
            data: null,
            success: function(data) // Variable data contains the data we get from serverside
            { 
                var dor     =   new Array;
                var n = data.soListData.length;
                if (n != 0) {
                    $('#global-modal-label').text('List SO.');
                    $('#global-sel-id').html('');
                    $('#global-sel-id').append('<tbody>');
                    var html = "";
                    $.each(data.soListData, function(i,row){
                        $('#global-sel-id').append('<tr><td>'+$.trim(row.no_so)+'</td></tr>');
                    });
                    $('#global-sel-id').append(html);
                    $('#global-sel-id').append('</tbody>');
                    $('#global-modal').modal('show');
                    modalTipe = '1';  
                }else{
                    alert('No SO Masih Kosong!');
                }
            }
        }); 
    });

    //popup DO
    $("#btn-do").click(function() {
        
        
        showAllrow("global-sel-id");
        var site_id = $('#input-site-id').val();

        if (typeof site_id === "undefined" || site_id.length == 0) {
            jAlert('site kosong!','Warning');
            return false;
        }

        $.ajax({ // ajax call starts
            url: $(this).attr('url')+'/'+site_id, // JQuery loads serverside.php
            dataType: 'json', // Choosing a JSON datatype
            data: null,
            success: function(data) // Variable data contains the data we get from serverside
            { 
                var dor     =   new Array;
                var n = data.doListData.length;
                if (n != 0) {
                    $('#global-modal-label').text('List DO.');
                    $('#global-sel-id').html('');
                    $('#global-sel-id').append('<tbody>');
                    var html = "";
                    $.each(data.doListData, function(i,row){
                        $('#global-sel-id').append('<tr><td>'+$.trim(row.no_do)+'</td></tr>');
                    });
                    $('#global-sel-id').append(html);
                    $('#global-sel-id').append('</tbody>');
                    $('#global-modal').modal('show');
                    modalTipe = '2';  
                }else{
                    alert('No DO Masih Kosong!');
                }
            }
        }); 
    });

    //popup SPB
    $("#btn-spb").click(function() {
        showAllrow("global-sel-id");
        var site_id = $('#input-site-id').val();

        if (typeof site_id === "undefined" || site_id.length == 0) {
            alert('site kosong!');
            return false;
        }

        $.ajax({ // ajax call starts
            url: $(this).attr('url')+'/'+site_id, // JQuery loads serverside.php
            dataType: 'json', // Choosing a JSON datatype
            data: null,
            success: function(data) // Variable data contains the data we get from serverside
            { 
                var dor     =   new Array;
                var n = data.spbdata.length;
                if (n != 0) {
                    $('#global-modal-label').text('List SPB.');
                    $('#global-sel-id').html('');
                    $('#global-sel-id').append('<tbody>');
                    var html = "";
                    $.each(data.spbdata, function(i,row){
                        $('#global-sel-id').append('<tr><td>'+$.trim(row.no_sj)+'</td></tr>');
                    });
                    $('#global-sel-id').append(html);
                    $('#global-sel-id').append('</tbody>');
                    $('#global-modal').modal('show');
                    modalTipe = '3';  
                }else{
                    alert('No SPB Masih Kosong!');
                }
            }
        }); 
    });

  //popup Invoice
  $("#btn-inv").click(function() {
        showAllrow("global-sel-id");
        var site_id = $('#input-site-id').val();

        if (typeof site_id === "undefined" || site_id.length == 0) {
            alert('site kosong!');
            return false;
        }

        $.ajax({ // ajax call starts
            url: $(this).attr('url')+'/'+site_id, // JQuery loads serverside.php
            dataType: 'json', // Choosing a JSON datatype
            data: null,
            success: function(data) // Variable data contains the data we get from serverside
            { 
                var dor     =   new Array;
                var n = data.invdata.length;
                if (n != 0) {
                    $('#global-modal-label').text('List INV.');
                    $('#global-sel-id').html('');
                    $('#global-sel-id').append('<tbody>');
                    var html = "";
                    $.each(data.invdata, function(i,row){
                        $('#global-sel-id').append('<tr><td>'+$.trim(row.no_inv)+'</td></tr>');
                    });
                    $('#global-sel-id').append(html);
                    $('#global-sel-id').append('</tbody>');
                    $('#global-modal').modal('show');
                    modalTipe = '4';  
                }else{
                    alert('No Invoice Masih Kosong!');
                }
            }
        }); 
    });
    $(document).on('click', '#global-sel-id tr' ,function() {
        var row = $(this).find('td').map(function() {
           return $(this).text();
        }).get();

        if (modalTipe == 0) {
            if (typeof row[3] !== "undefined") {
                $('#input-site-id').val($.trim(row[0]));
                $('#input-site-name').val($.trim(row[1]));
                no_lokasi = $.trim(row[2]);
                $('#global-modal').modal('hide');
            }
        }else if (modalTipe == 1) {
            if (typeof row[0] !== "undefined") {
                $('#input-so-id').val($.trim(row[0]));
                $('#global-modal').modal('hide');
            }
        }else if (modalTipe == 2) {
            if (typeof row[0] !== "undefined") {
                $('#input-do-id').val($.trim(row[0]));
                $('#global-modal').modal('hide');
            }
        }else if (modalTipe == 3) {
            if (typeof row[0] !== "undefined") {
                $('#input-spb-id').val($.trim(row[0]));
                $('#global-modal').modal('hide');
            }
        }else if (modalTipe == 4) {
            if (typeof row[0] !== "undefined") {
                $('#input-inv-id').val($.trim(row[0]));
                $('#global-modal').modal('hide');
            }
        }
    });
});
