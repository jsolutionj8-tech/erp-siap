 $(document).ready(function() {
//popup site   
    $("#btn-site,#input-site-id").click(function() {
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
  

     $("#btn-status-kawin,#input-status-kawin").click(function() {
        showAllrow("global-sel-id");
       
        $('#global-modal-label').text('List Status.');
        $('#global-sel-id').html('');
        $('#global-sel-id').append('<tbody>');
        var html = "";
        
        $('#global-sel-id').append('<tr><td>Belum Kawin</td><td>Belum Kawin</td></tr>');
        $('#global-sel-id').append('<tr><td>Duda</td><td>Duda</td></tr>');
        $('#global-sel-id').append('<tr><td>Kawin</td><td>Kawin</td></tr>');
        $('#global-sel-id').append('<tr><td>Pelajar</td><td>Pelajar</td></tr>');
           
     
        $('#global-sel-id').append(html);
        $('#global-sel-id').append('</tbody>');
        $('#global-modal').modal('show');
        modalTipe = '1';  
          
    });

     $("#btn-site2").click(function(){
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
                    modalTipe = '2';  
                }else{
                    alert('Site tidak memiliki mandor!');
                }
            }
        }); 
    });

   $("#btn-ktp,#input-ktp-id").click(function() {
       
        showAllrow("global-sel-id");
        var site_id = $('#input-site-id').val();
        if (typeof site_id === "undefined" || site_id.length == 0) {
             jAlert('Site belum diisi!','warning');
            return false;
        }
        var param  = "kode_pt="+site_id;
        $.ajax({ // ajax call starts
            url: $(this).attr('url'), // JQuery loads serverside.php
            dataType: 'json', // Choosing a JSON datatype
            data: param,
            type:'POST',
            success: function(data) // Variable data contains the data we get from serverside
            { 
                var dor     =   new Array;
                var n = data.data.length;
                if (n != 0) {
                    $('#global-modal-label').text('List KTP.');
                    $('#global-sel-id').html('');
                    $('#global-sel-id').append('<tbody>');
                    var html = "";

                    $.each(data.data, function(i,row){
                                               
                        $('#global-sel-id').append("<tr>"
                                                        +"<td>"+row.no_ktp+"</td><td >"+row.nama+"</td>"
                                                        +"<td style='display:none'>"+row.umur+"</td><td style='display:none'>"+row.tempat_lahir+"</td>"
                                                        +"<td style='display:none'>"+row.tgl_lahirx+"</td><td style='display:none'>"+row.pekerjaan+"</td>"
                                                        +"<td style='display:none'>"+row.status+"</td><td style='display:none'>"+row.alamat_1+"</td>"
                                                        +"<td style='display:none'>"+row.alamat_2+"</td><td style='display:none'>"+row.telpon+"</td>"

                                                    +"</tr>");
                
                       //$('#global-sel-id').append('<tr><td>'+$.trim(row.kode_perkiraan)+'</td><td>'+row.nama_perkiraan+'</td></tr>');
                    });
                    $('#global-sel-id').append(html);
                    $('#global-sel-id').append('</tbody>');
                    $('#global-modal').modal('show');
                    modalTipe = '3';  
                }
            }
        }); 
    });
    $("#btn-nama,#input-nama-id").click(function() {
       
        showAllrow("global-sel-id");
        var site_id = $('#input-site-id').val();
        if (typeof site_id === "undefined" || site_id.length == 0) {
             jAlert('Site belum diisi!','warning');
            return false;
        }
        var param  = "kode_pt="+site_id;
        $.ajax({ // ajax call starts
            url: $(this).attr('url'), // JQuery loads serverside.php
            dataType: 'json', // Choosing a JSON datatype
            data: param,
            type:'POST',
            success: function(data) // Variable data contains the data we get from serverside
            { 
                var dor     =   new Array;
                var n = data.data.length;
                if (n != 0) {
                    $('#global-modal-label').text('List Nama Pemilik.');
                    $('#global-sel-id').html('');
                    $('#global-sel-id').append('<tbody>');
                    var html = "";

                    $.each(data.data, function(i,row){
                                               
                        $('#global-sel-id').append("<tr>"
                                                        +"<td >"+row.nama+"</td>"                                                      
                                                    +"</tr>");
                
                       //$('#global-sel-id').append('<tr><td>'+$.trim(row.kode_perkiraan)+'</td><td>'+row.nama_perkiraan+'</td></tr>');
                    });
                    $('#global-sel-id').append(html);
                    $('#global-sel-id').append('</tbody>');
                    $('#global-modal').modal('show');
                    modalTipe = '4';  
                }
            }
        }); 
    });
    $("#btn-persil,#input-persil-id").click(function() {
       
        showAllrow("global-sel-id");
        var site_id = $('#input-site-id').val();
        if (typeof site_id === "undefined" || site_id.length == 0) {
             jAlert('Site belum diisi!','warning');
            return false;
        }
        var param  = "kode_pt="+site_id;
        $.ajax({ // ajax call starts
            url: $(this).attr('url'), // JQuery loads serverside.php
            dataType: 'json', // Choosing a JSON datatype
            data: param,
            type:'POST',
            success: function(data) // Variable data contains the data we get from serverside
            { 
                var dor     =   new Array;
                var n = data.data.length;
                if (n != 0) {
                    $('#global-modal-label').text('List Persil.');
                    $('#global-sel-id').html('');
                    $('#global-sel-id').append('<tbody>');
                    var html = "";

                    $.each(data.data, function(i,row){
                                               
                        $('#global-sel-id').append("<tr>"
                                                        +"<td >"+row.no_persil+"</td>"                                                      
                                                    +"</tr>");
                
                       //$('#global-sel-id').append('<tr><td>'+$.trim(row.kode_perkiraan)+'</td><td>'+row.nama_perkiraan+'</td></tr>');
                    });
                    $('#global-sel-id').append(html);
                    $('#global-sel-id').append('</tbody>');
                    $('#global-modal').modal('show');
                    modalTipe = '5';  
                }
            }
        }); 
    });
    $("#btn-lokasi,#input-lokasi-id").click(function() {
       
        showAllrow("global-sel-id");
        var site_id = $('#input-site-id').val();
        if (typeof site_id === "undefined" || site_id.length == 0) {
             jAlert('Site belum diisi!','warning');
            return false;
        }
        var param  = "kode_pt="+site_id;
        $.ajax({ // ajax call starts
            url: $(this).attr('url'), // JQuery loads serverside.php
            dataType: 'json', // Choosing a JSON datatype
            data: param,
            type:'POST',
            success: function(data) // Variable data contains the data we get from serverside
            { 
                var dor     =   new Array;
                var n = data.data.length;
                if (n != 0) {
                    $('#global-modal-label').text('List Lokasi.');
                    $('#global-sel-id').html('');
                    $('#global-sel-id').append('<tbody>');
                    var html = "";

                    $.each(data.data, function(i,row){
                                               
                        $('#global-sel-id').append("<tr>"
                                                        +"<td >"+row.lokasi_tanah+"</td>"                                                      
                                                    +"</tr>");
                
                       //$('#global-sel-id').append('<tr><td>'+$.trim(row.kode_perkiraan)+'</td><td>'+row.nama_perkiraan+'</td></tr>');
                    });
                    $('#global-sel-id').append(html);
                    $('#global-sel-id').append('</tbody>');
                    $('#global-modal').modal('show');
                    modalTipe = '6';  
                }
            }
        }); 
    });
    $("#btn-desa,#input-desa-id").click(function() {
       
        showAllrow("global-sel-id");
        var site_id = $('#input-site-id').val();
        if (typeof site_id === "undefined" || site_id.length == 0) {
             jAlert('Site belum diisi!','warning');
            return false;
        }
        var param  = "kode_pt="+site_id;
        $.ajax({ // ajax call starts
            url: $(this).attr('url'), // JQuery loads serverside.php
            dataType: 'json', // Choosing a JSON datatype
            data: param,
            type:'POST',
            success: function(data) // Variable data contains the data we get from serverside
            { 
                var dor     =   new Array;
                var n = data.data.length;
                if (n != 0) {
                    $('#global-modal-label').text('List Desa.');
                    $('#global-sel-id').html('');
                    $('#global-sel-id').append('<tbody>');
                    var html = "";

                    $.each(data.data, function(i,row){
                                               
                        $('#global-sel-id').append("<tr>"
                                                        +"<td >"+row.desa+"</td>"                                                      
                                                    +"</tr>");
                
                       //$('#global-sel-id').append('<tr><td>'+$.trim(row.kode_perkiraan)+'</td><td>'+row.nama_perkiraan+'</td></tr>');
                    });
                    $('#global-sel-id').append(html);
                    $('#global-sel-id').append('</tbody>');
                    $('#global-modal').modal('show');
                    modalTipe = '7';  
                }
            }
        }); 
    });
 $("#btn-statusp,#input-statusp-id").click(function() {
       
        showAllrow("global-sel-id");
        var site_id = $('#input-site-id').val();
        if (typeof site_id === "undefined" || site_id.length == 0) {
             jAlert('Site belum diisi!','warning');
            return false;
        }
        var param  = "kode_pt="+site_id;
        $.ajax({ // ajax call starts
            url: $(this).attr('url'), // JQuery loads serverside.php
            dataType: 'json', // Choosing a JSON datatype
            data: param,
            type:'POST',
            success: function(data) // Variable data contains the data we get from serverside
            { 
                var dor     =   new Array;
                var n = data.data.length;
                if (n != 0) {
                    $('#global-modal-label').text('List Status.');
                    $('#global-sel-id').html('');
                    $('#global-sel-id').append('<tbody>');
                    var html = "";

                    $.each(data.data, function(i,row){
                                               
                        $('#global-sel-id').append("<tr>"
                                                        +"<td >"+row.status+"</td>"                                                      
                                                    +"</tr>");
                
                       //$('#global-sel-id').append('<tr><td>'+$.trim(row.kode_perkiraan)+'</td><td>'+row.nama_perkiraan+'</td></tr>');
                    });
                    $('#global-sel-id').append(html);
                    $('#global-sel-id').append('</tbody>');
                    $('#global-modal').modal('show');
                    modalTipe = '8';  
                }
            }
        }); 
    });
 $("#btn-kabupaten,#input-kabupaten-id").click(function() {
       
        showAllrow("global-sel-id");
        var site_id = $('#input-site-id').val();
        if (typeof site_id === "undefined" || site_id.length == 0) {
             jAlert('Site belum diisi!','warning');
            return false;
        }
        var param  = "kode_pt="+site_id;
        $.ajax({ // ajax call starts
            url: $(this).attr('url'), // JQuery loads serverside.php
            dataType: 'json', // Choosing a JSON datatype
            data: param,
            type:'POST',
            success: function(data) // Variable data contains the data we get from serverside
            { 
                var dor     =   new Array;
                var n = data.data.length;
                if (n != 0) {
                    $('#global-modal-label').text('List Kabupaten.');
                    $('#global-sel-id').html('');
                    $('#global-sel-id').append('<tbody>');
                    var html = "";

                    $.each(data.data, function(i,row){
                                               
                        $('#global-sel-id').append("<tr>"
                                                        +"<td >"+row.kabupaten+"</td>"                                                      
                                                    +"</tr>");
                
                       //$('#global-sel-id').append('<tr><td>'+$.trim(row.kode_perkiraan)+'</td><td>'+row.nama_perkiraan+'</td></tr>');
                    });
                    $('#global-sel-id').append(html);
                    $('#global-sel-id').append('</tbody>');
                    $('#global-modal').modal('show');
                    modalTipe = '9';  
                }
            }
        }); 
    });
    $("#btn-provinsi,#input-provinsi-id").click(function() {
       
        showAllrow("global-sel-id");
        var site_id = $('#input-site-id').val();
        if (typeof site_id === "undefined" || site_id.length == 0) {
             jAlert('Site belum diisi!','warning');
            return false;
        }
        var param  = "kode_pt="+site_id;
        $.ajax({ // ajax call starts
            url: $(this).attr('url'), // JQuery loads serverside.php
            dataType: 'json', // Choosing a JSON datatype
            data: param,
            type:'POST',
            success: function(data) // Variable data contains the data we get from serverside
            { 
                var dor     =   new Array;
                var n = data.data.length;
                if (n != 0) {
                    $('#global-modal-label').text('List Provinsi.');
                    $('#global-sel-id').html('');
                    $('#global-sel-id').append('<tbody>');
                    var html = "";

                    $.each(data.data, function(i,row){
                                               
                        $('#global-sel-id').append("<tr>"
                                                        +"<td >"+row.provinsi+"</td>"                                                      
                                                    +"</tr>");
                
                       //$('#global-sel-id').append('<tr><td>'+$.trim(row.kode_perkiraan)+'</td><td>'+row.nama_perkiraan+'</td></tr>');
                    });
                    $('#global-sel-id').append(html);
                    $('#global-sel-id').append('</tbody>');
                    $('#global-modal').modal('show');
                    modalTipe = '10';  
                }
            }
        }); 
    });
 $("#btn-blok,#input-blok-id").click(function() {
       
        showAllrow("global-sel-id");
        var site_id = $('#input-site-id').val();
        if (typeof site_id === "undefined" || site_id.length == 0) {
             jAlert('Site belum diisi!','warning');
            return false;
        }
        var param  = "kode_pt="+site_id;
        $.ajax({ // ajax call starts
            url: $(this).attr('url'), // JQuery loads serverside.php
            dataType: 'json', // Choosing a JSON datatype
            data: param,
            type:'POST',
            success: function(data) // Variable data contains the data we get from serverside
            { 
                var dor     =   new Array;
                var n = data.data.length;
                if (n != 0) {
                    $('#global-modal-label').text('List Blok.');
                    $('#global-sel-id').html('');
                    $('#global-sel-id').append('<tbody>');
                    var html = "";

                    $.each(data.data, function(i,row){
                                               
                        $('#global-sel-id').append("<tr>"
                                                        +"<td >"+row.lokasi_1+"</td>"                                                      
                                                    +"</tr>");
                
                       //$('#global-sel-id').append('<tr><td>'+$.trim(row.kode_perkiraan)+'</td><td>'+row.nama_perkiraan+'</td></tr>');
                    });
                    $('#global-sel-id').append(html);
                    $('#global-sel-id').append('</tbody>');
                    $('#global-modal').modal('show');
                    modalTipe = '11';  
                }
            }
        }); 
    });
     $("#btn-jukur,#input-jukur-id").click(function() {
       
        showAllrow("global-sel-id");
        var site_id = $('#input-site-id').val();
        if (typeof site_id === "undefined" || site_id.length == 0) {
             jAlert('Site belum diisi!','warning');
            return false;
        }
        var param  = "kode_pt="+site_id;
        $.ajax({ // ajax call starts
            url: $(this).attr('url'), // JQuery loads serverside.php
            dataType: 'json', // Choosing a JSON datatype
            data: param,
            type:'POST',
            success: function(data) // Variable data contains the data we get from serverside
            { 
                var dor     =   new Array;
                var n = data.data.length;
                if (n != 0) {
                    $('#global-modal-label').text('List juru Ukur.');
                    $('#global-sel-id').html('');
                    $('#global-sel-id').append('<tbody>');
                    var html = "";

                    $.each(data.data, function(i,row){
                                               
                        $('#global-sel-id').append("<tr>"
                                                        +"<td >"+row.juru_ukur+"</td>"                                                      
                                                    +"</tr>");
                
                       //$('#global-sel-id').append('<tr><td>'+$.trim(row.kode_perkiraan)+'</td><td>'+row.nama_perkiraan+'</td></tr>');
                    });
                    $('#global-sel-id').append(html);
                    $('#global-sel-id').append('</tbody>');
                    $('#global-modal').modal('show');
                    modalTipe = '12';  
                }
            }
        }); 
    });
  $("#btn-bavl,#input-bavl-id").click(function() {
       
        showAllrow("global-sel-id");
        var site_id = $('#input-site-id').val();
        if (typeof site_id === "undefined" || site_id.length == 0) {
             jAlert('Site belum diisi!','warning');
            return false;
        }
        var param  = "kode_pt="+site_id;
        $.ajax({ // ajax call starts
            url: $(this).attr('url'), // JQuery loads serverside.php
            dataType: 'json', // Choosing a JSON datatype
            data: param,
            type:'POST',
            success: function(data) // Variable data contains the data we get from serverside
            { 
                var dor     =   new Array;
                var n = data.data.length;
                if (n != 0) {
                    $('#global-modal-label').text('List BAVL.');
                    $('#global-sel-id').html('');
                    $('#global-sel-id').append('<tbody>');
                    var html = "";

                    $.each(data.data, function(i,row){
                                               
                        $('#global-sel-id').append("<tr>"
                                                        +"<td >"+row.no_ba+"</td>"                                                      
                                                    +"</tr>");
                
                       //$('#global-sel-id').append('<tr><td>'+$.trim(row.kode_perkiraan)+'</td><td>'+row.nama_perkiraan+'</td></tr>');
                    });
                    $('#global-sel-id').append(html);
                    $('#global-sel-id').append('</tbody>');
                    $('#global-modal').modal('show');
                    modalTipe = '13';  
                }
            }
        }); 
    });
  $("#btn-bapl,#input-bapl-id").click(function() {
       
        showAllrow("global-sel-id");
        var site_id = $('#input-site-id').val();
        if (typeof site_id === "undefined" || site_id.length == 0) {
             jAlert('Site belum diisi!','warning');
            return false;
        }
        var param  = "kode_pt="+site_id;
        $.ajax({ // ajax call starts
            url: $(this).attr('url'), // JQuery loads serverside.php
            dataType: 'json', // Choosing a JSON datatype
            data: param,
            type:'POST',
            success: function(data) // Variable data contains the data we get from serverside
            { 
                var dor     =   new Array;
                var n = data.data.length;
                if (n != 0) {
                    $('#global-modal-label').text('List BAPL.');
                    $('#global-sel-id').html('');
                    $('#global-sel-id').append('<tbody>');
                    var html = "";

                    $.each(data.data, function(i,row){
                                               
                        $('#global-sel-id').append("<tr>"
                                                        +"<td >"+row.no_ba_pl+"</td>"                                                      
                                                    +"</tr>");
                
                       //$('#global-sel-id').append('<tr><td>'+$.trim(row.kode_perkiraan)+'</td><td>'+row.nama_perkiraan+'</td></tr>');
                    });
                    $('#global-sel-id').append(html);
                    $('#global-sel-id').append('</tbody>');
                    $('#global-modal').modal('show');
                    modalTipe = '14';  
                }
            }
        }); 
    });
  $("#btn-mou,#input-mou-id").click(function() {
       
        showAllrow("global-sel-id");
        var site_id = $('#input-site-id').val();
        if (typeof site_id === "undefined" || site_id.length == 0) {
             jAlert('Site belum diisi!','warning');
            return false;
        }
        var param  = "kode_pt="+site_id;
        $.ajax({ // ajax call starts
            url: $(this).attr('url'), // JQuery loads serverside.php
            dataType: 'json', // Choosing a JSON datatype
            data: param,
            type:'POST',
            success: function(data) // Variable data contains the data we get from serverside
            { 
                var dor     =   new Array;
                var n = data.data.length;
                if (n != 0) {
                    $('#global-modal-label').text('List MOU.');
                    $('#global-sel-id').html('');
                    $('#global-sel-id').append('<tbody>');
                    var html = "";

                    $.each(data.data, function(i,row){
                                               
                        $('#global-sel-id').append("<tr>"
                                                        +"<td >"+row.no_mou+"</td>"                                                      
                                                    +"</tr>");
                
                       //$('#global-sel-id').append('<tr><td>'+$.trim(row.kode_perkiraan)+'</td><td>'+row.nama_perkiraan+'</td></tr>');
                    });
                    $('#global-sel-id').append(html);
                    $('#global-sel-id').append('</tbody>');
                    $('#global-modal').modal('show');
                    modalTipe = '15';  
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
                $('#input-site-id').val($.trim(row[0])).change();
                $('#input-site-name').val($.trim(row[1]));
                no_lokasi = $.trim(row[2]);
                $('#global-modal').modal('hide');
            }
        }else if (modalTipe == 1) {
            if (typeof row[0] !== "undefined") {
                $('#input-status-kawin').val($.trim(row[0])).change();
                $('#global-modal').modal('hide');
            }
        }else if (modalTipe == 2) {
            if (typeof row[3] !== "undefined") {
                $('#input-site-id2').val($.trim(row[0])).change();
                $('#global-modal').modal('hide');
            }
        }else if (modalTipe == 3) {
            if (typeof row[0] !== "undefined") {
                $('#input-ktp-id').val($.trim(row[0])).change();
                $('#input-umur-id').val($.trim(row[2])).change();
                $('#input-ttl-id').val($.trim(row[3])+','+$.trim(row[4])).change();
                $('#input-pekerjaan-id').val($.trim(row[5])).change();
                $('#input-status-id').val($.trim(row[6])).change();
                $('#input-alamat-1').val($.trim(row[7])).change();
                $('#input-alamat-2').val($.trim(row[8])).change();
                $('#input-telepon').val($.trim(row[9])).change();
                $('#global-modal').modal('hide');
            }
        }else if (modalTipe == 4) {
            if (typeof row[0] !== "undefined") {
                $('#input-nama-id').val($.trim(row[0])).change();
                $('#global-modal').modal('hide');
            }
        }else if (modalTipe == 5) {
            if (typeof row[0] !== "undefined") {
                $('#input-persil-id').val($.trim(row[0])).change();
                $('#global-modal').modal('hide');
            }
        }else if (modalTipe == 6) {
            if (typeof row[0] !== "undefined") {
                $('#input-lokasi-id').val($.trim(row[0])).change();
                $('#global-modal').modal('hide');
            }
        }else if (modalTipe == 7) {
            if (typeof row[0] !== "undefined") {
                $('#input-desa-id').val($.trim(row[0])).change();
                $('#global-modal').modal('hide');
            }
        }else if (modalTipe == 8) {
            if (typeof row[0] !== "undefined") {
                $('#input-statusp-id').val($.trim(row[0])).change();
                $('#global-modal').modal('hide');
            }
        }else if (modalTipe == 9) {
            if (typeof row[0] !== "undefined") {
                $('#input-kabupaten-id').val($.trim(row[0])).change();
                $('#global-modal').modal('hide');
            }
        }else if (modalTipe == 10) {
            if (typeof row[0] !== "undefined") {
                $('#input-provinsi-id').val($.trim(row[0])).change();
                $('#global-modal').modal('hide');
            }
        }else if (modalTipe == 11) {
            if (typeof row[0] !== "undefined") {
                $('#input-blok-id').val($.trim(row[0])).change();
                $('#global-modal').modal('hide');
            }
        }else if (modalTipe == 12) {
            if (typeof row[0] !== "undefined") {
                $('#input-jukur-id').val($.trim(row[0])).change();
                $('#global-modal').modal('hide');
            }
        }else if (modalTipe == 13) {
            if (typeof row[0] !== "undefined") {
                $('#input-bavl-id').val($.trim(row[0])).change();
                $('#global-modal').modal('hide');
            }
        }else if (modalTipe == 14) {
            if (typeof row[0] !== "undefined") {
                $('#input-bapl-id').val($.trim(row[0])).change();
                $('#global-modal').modal('hide');
            }
        }else if (modalTipe == 15) {
            if (typeof row[0] !== "undefined") {
                $('#input-mou-id').val($.trim(row[0])).change();
                $('#global-modal').modal('hide');
            }
        }
    });
});