 $(document).ready(function() {

 //popup site   
 $("#btn-site,#btn-site2").click(function() {
        var divId = $(this).attr('id');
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

                    if (divId == 'btn-site'){
                        modalTipe = '0';
                    }else{
                        modalTipe = '3';
                    }
                      
                }else{
                    alert('Site tidak memiliki mandor!');
                }
            }
        }); 
    });

    $("#btn-jenis-pekerjaan").click(function() {
       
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
                    $('#global-modal-label').text('Jenis Pekerjaan');
                    $('#global-sel-id').html('');
                    $('#global-sel-id').append('<tbody>');
                    var html = "";

                    $.each(data.data, function(i,row){
                       $('#global-sel-id').append('<tr><td>'+$.trim(row.kelompok)+'</td><td>'+row.nama_kelompok+'</td></tr>');
                    });
                    $('#global-sel-id').append(html);
                    $('#global-sel-id').append('</tbody>');
                    $('#global-modal').modal('show');
                    modalTipe = '1';  
                }
            }
        }); 
    });

    //modal supplier detail
    $(document).on('click', 'button[id^="btn-kode-perkiraan"],input[id^="input-kode-perkiraans"]' ,function() {
        showAllrow("global-sel-id");
        $(".backdrop").css("display","block");
        $(".modals").css("display","block");
        var site_id = $('#input-site-id').val();
        var url = $("#urlPerkiraan").val();
        if (typeof site_id === "undefined" || site_id.length == 0) {
            $(".backdrop").css("display","none");
             $(".modals").css("display","none");
            alert('Site belum diisi!');
            return false;
             
        }
        var param  = "kode_pt="+site_id;
        $("#temp-id-perkiraan").val($(this).closest("tr").index());
        $.ajax({ // ajax call starts
            url: url, // JQuery loads serverside.php
            dataType: 'json', // Choosing a JSON datatype
            data: param,
            type:'POST',
            success: function(data) // Variable data contains the data we get from serverside
            { 
                var dor     =   new Array;
                var n = data.data.length;
                if (n != 0) {
                    $('#global-modal-label').text('Kode Perkiraan.');
                    $('#global-sel-id').html('');
                    $('#global-sel-id').append('<tbody>');
                    var html = "";
                    $.each(data.data, function(i,row){
                        dor["kode_perkiraan"]   = $.trim(row.kode_perkiraan);
                        dor["nama_perkiraan"]   = $.trim(row.nama_perkiraan);
                        dor["level"]   = $.trim(row.level);
                        dor["status"]   = $.trim(row.status);
                        dor["grup"]   = $.trim(row.grup);

                        //if (dor["level"] == 1 || dor["level"] == 2 || dor["level"] == 3 || dor["level"] == 4){
                          //  html += '<tr style="background-color:#dff0d8; cursor:not-allowed;">';
                        //}else{
                            html += '<tr>';
                        //}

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
                        html += "</tr>"; 
                    });
                    //$('#global-sel-id').attr('modal','perkiraan'+array_data);
                    $('#global-sel-id').append(html);
                    $('#global-sel-id').append('</tbody>');
                    $('#global-modal').modal('show');
                    modalTipe= '2';
                }else{
                    jAlert('Template Kosong!', 'Warning');
                }
                $(".backdrop").css("display","none");
                $(".modals").css("display","none");
            }
        }); 
    });

    $(document).on('click', 'input[id^="input-kode-activity"],button[id^="btn-kode-activity"]' ,function() {
        showAllrow("global-sel-id");
        $(".backdrop").css("display","block");
        $(".modals").css("display","block");
        var dept='';
        var site_id = $('#input-site-id').val();
        var dept = $('#input-dept').val();
        var url = $("#urlAktivitas").val();
        if (typeof site_id === "undefined" || site_id.length == 0) {
            $(".backdrop").css("display","none");
             $(".modals").css("display","none");
            alert('Site belum diisi!');
            return false;
             
        }
        var param  = "kode_pt="+site_id+"&dept="+dept;
        $("#temp-id-aktivitas").val($(this).closest("tr").index());
        $.ajax({ // ajax call starts
            url: url, // JQuery loads serverside.php
            dataType: 'json', // Choosing a JSON datatype
            data: param,
            type:'POST',
            success: function(data) // Variable data contains the data we get from serverside
            { 
                var dor     =   new Array;
                var n = data.data.length;
                if (n != 0) {
                    $('#global-modal-label').text('Kode Aktivitas.');
                    $('#global-sel-id').html('');
                    $('#global-sel-id').append('<tbody>');
                    var html = "";
                    $.each(data.data, function(i,row){
                         if (row.level == '1') {                            
                            $('#global-sel-id').append("<tr><td>"+row.kode_activity+"</td><td >"+row.nama_activity+"</td></tr>");
                         }else if (row.level == '2') {
                            $('#global-sel-id').append("<tr><td>"+row.kode_activity+"</td><td style='padding-left:45px;'>"+row.nama_activity+"</td><td style='padding-left:45px;'>"+row.nama_akumulasi+"</td></tr>");
                         } else if (row.level == '3') {
                            $('#global-sel-id').append("<tr><td>"+row.kode_activity+"</td><td style='padding-left:65px;'>"+row.nama_activity+"</td><td style='padding-left:45px;'>"+row.nama_akumulasi+"</td></tr>");
                         } else if (row.level == '4') {
                            $('#global-sel-id').append("<tr><td>"+row.kode_activity+"</td><td style='padding-left:85px;'>"+row.nama_activity+"</td><<td style='padding-left:45px;'>"+row.nama_akumulasi+"</td>/tr>");
                         } else if (row.level == '5') {
                            $('#global-sel-id').append("<tr><td>"+row.kode_activity+"</td><td style='padding-left:105px;'>"+row.nama_activity+"</td><td style='padding-left:45px;'>"+row.nama_akumulasi+"</td></tr>");
                         } 
                    });
                    //$('#global-sel-id').attr('modal','perkiraan'+array_data);
                    $('#global-sel-id').append(html);
                    $('#global-sel-id').append('</tbody>');
                    $('#global-modal').modal('show');
                    modalTipe= '4';
                }else{
                    jAlert('Template Kosong!', 'Warning');
                }
                $(".backdrop").css("display","none");
                $(".modals").css("display","none");
            }
        }); 
    });

 $("#btn-dept,#input-dept-id").click(function() {
       
        showAllrow("global-sel-id");

        $.ajax({ // ajax call starts
            url: $(this).attr('url'), // JQuery loads serverside.php
            dataType: 'json', // Choosing a JSON datatype
            data: null,
            type:'POST',
            success: function(data) // Variable data contains the data we get from serverside
            { 
                var dor     =   new Array;
                var n = data.data.length;
                if (n != 0) {
                    $('#global-modal-label').text('Jenis Jurnal.');
                    $('#global-sel-id').html('');
                    $('#global-sel-id').append('<tbody>');
                    var html = "";

                    $.each(data.data, function(i,row){
                       $('#global-sel-id').append('<tr><td>'+$.trim(row.kode_lokasi)+'</td><td>'+row.nama_lokasi+'</td></tr>');
                    });
                    $('#global-sel-id').append(html);
                    $('#global-sel-id').append('</tbody>');
                    $('#global-modal').modal('show');
                    modalTipe = '5';  
                }
            }
        }); 
    });

    $("#btn-kode-kontraktor").click(function() {
       
        showAllrow("global-sel-id");

        var site_id = $('#input-site-id').val();
        
        if (typeof site_id === "undefined" || site_id.length == 0) {
            $(".backdrop").css("display","none");
             $(".modals").css("display","none");
            alert('Site belum diisi!');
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
                    $('#global-modal-label').text('List Kontraktor.');
                    $('#global-sel-id').html('');
                    $('#global-sel-id').append('<tbody>');
                    var html = "";

                    $.each(data.data, function(i,row){
                       $('#global-sel-id').append('<tr><td>'+row.kode_kontraktor+'</td><td>'+row.nama_kontraktor+'</td></tr>');
                    });
                    $('#global-sel-id').append(html);
                    $('#global-sel-id').append('</tbody>');
                    $('#global-modal').modal('show');
                    modalTipe = '6';  
                }
            }
        }); 
    });
    $("#btn-jenis-kontrak").click(function() {
       
        showAllrow("global-sel-id");

        var site_id = $('#input-site-id').val();
        
        if (typeof site_id === "undefined" || site_id.length == 0) {
            $(".backdrop").css("display","none");
             $(".modals").css("display","none");
            alert('Site belum diisi!');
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
                    $('#global-modal-label').text('List Jenis kontrak.');
                    $('#global-sel-id').html('');
                    $('#global-sel-id').append('<tbody>');
                    var html = "";

                    $.each(data.data, function(i,row){
                       $('#global-sel-id').append('<tr><td>'+row.jenis_kontrak+'</td><td>'+row.nama_kontrak+'</td></tr>');
                    });
                    $('#global-sel-id').append(html);
                    $('#global-sel-id').append('</tbody>');
                    $('#global-modal').modal('show');
                    modalTipe = '7';  
                }
            }
        }); 
    });
 $("#btn-ppk,#input-ppk-id").click(function() {
       
        showAllrow("global-sel-id");

        var site_id = $('#input-site-id').val();
        
        if (typeof site_id === "undefined" || site_id.length == 0) {
            $(".backdrop").css("display","none");
             $(".modals").css("display","none");
            alert('Site belum diisi!');
            return false;
             
        }
        var is_open = $(this).attr('open');
        if (typeof is_open === "undefined"){
            var param  = "kode_pt="+site_id+"&open=true";
        }else{
           var param  = "kode_pt="+site_id; 
        }
        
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
                    $('#global-modal-label').text('List PPK.');
                    $('#global-sel-id').html('');
                    $('#global-sel-id').append('<tbody>');
                    var html = "";

                    $.each(data.data, function(i,row){
                       $('#global-sel-id').append('<tr>'
                                                        +'<td>'+row.no_ppk+'</td>'
                                                        +'<td style="display:none;">'+row.kode_kontraktor+'</td>'
                                                        +'<td style="display:none;">'+row.nama_kontraktor+'</td>'
                                                        +'<td style="display:none;">'+row.lokasi_pekerjaan+'</td>'
                                                        +'<td style="display:none;">'+row.nama_proyek+'</td>'   
                                                        +'<td style="display:none;">'+row.tanggal_mulai+'</td>'   
                                                        +'<td style="display:none;">'+row.tanggal_akhir+'</td>'    
                                                        +'<td style="display:none;">'+row.kode_department+'</td>'  
                                                        +'<td style="display:none;">'+row.nama_dept+'</td>'    
                                                    +'</tr>');
                    });
                    $('#global-sel-id').append(html);
                    $('#global-sel-id').append('</tbody>');
                    $('#global-modal').modal('show');
                    modalTipe = '8';  
                }
            }
        }); 
    });
  $("#btn-npk1").click(function() {
        showAllrow("global-sel-id");
        var site_id = $('#input-site-id').val();

   
        $.ajax({ // ajax call starts
            url: $(this).attr('url'), // JQuery loads serverside.php
            dataType: 'json', // Choosing a JSON datatype
            type:'POST',
            data: 'kode_pt='+site_id,
            success: function(data) // Variable data contains the data we get from serverside
            { 
                var dor     =   new Array;
                var n = data.data.length;
                if (n != 0) {
                    $('#global-modal-label').text('List Karyawan');
                    $('#global-sel-id').html('');
                    $('#global-sel-id').append('<tbody>');
                    var html = "";

                    $.each(data.data, function(i,row){
                     
                       $('#global-sel-id').append('<tr><td>'+$.trim(row.no_npk)+'</td><td>'+$.trim(row.nama)+'</td><td class="display:none;">'+$.trim(row.nama_jabatan)+'</td></tr>');
                    });
                    $('#global-sel-id').append(html);
                    $('#global-sel-id').append('</tbody>');
                    $('#global-modal').modal('show');
                    modalTipe = '9';  
                }
            }
        }); 
    });
    $("#btn-npk2").click(function() {
        showAllrow("global-sel-id");
        var site_id = $('#input-site-id').val();

   
        $.ajax({ // ajax call starts
            url: $(this).attr('url'), // JQuery loads serverside.php
            dataType: 'json', // Choosing a JSON datatype
            data: 'kode_pt='+site_id,
            success: function(data) // Variable data contains the data we get from serverside
            { 
                var dor     =   new Array;
                var n = data.data.length;
                if (n != 0) {
                    $('#global-modal-label').text('List Karyawan');
                    $('#global-sel-id').html('');
                    $('#global-sel-id').append('<tbody>');
                    var html = "";

                    $.each(data.data, function(i,row){
                     
                       $('#global-sel-id').append('<tr><td>'+$.trim(row.no_npk)+'</td><td>'+$.trim(row.nama)+'</td><td class="display:none;">'+$.trim(row.nama_jabatan)+'</td></tr>');
                    });
                    $('#global-sel-id').append(html);
                    $('#global-sel-id').append('</tbody>');
                    $('#global-modal').modal('show');
                    modalTipe = '10';  
                }
            }
        }); 
    });
    $("#btn-spk,#input-spk-id").click(function() {
        report='';
        showAllrow("global-sel-id");
        var modul = $(this).attr('modul');

        var site_id = $('#input-site-id').val();
        var isreport = $(this).attr('report');
        if (isreport=='true'){
            report='true';
        } 

        if (typeof site_id === "undefined" || site_id.length == 0) {
            $(".backdrop").css("display","none");
             $(".modals").css("display","none");
            alert('Site belum diisi!');
            return false;
             
        }

        if (modul == 'tahk'){
            var param  = "kode_pt="+site_id+"&status_kontrak=1&open=true&approved=true";
        }else if (modul == 'bahp'){
            var param  = "kode_pt="+site_id+"&approved=t";    
        }else{
            var param  = "kode_pt="+site_id;
        }
        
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
                    $('#global-modal-label').text('List SPK.');
                    $('#global-sel-id').html('');
                    $('#global-sel-id').append('<tbody>');
                    var html = "";

                    $.each(data.data, function(i,row){
                       $('#global-sel-id').append('<tr><td>'+row.no_kontrak+'</td>'
                                                        +'<td style="display:none;">'+row.jenis_kontrak+'</td>'
                                                        +'<td style="display:none;">'+row.kode_lokasi+'</td>'
                                                        +'<td style="display:none;">'+row.tgl_kontrak+'</td>'
                                                        +'<td style="display:none;">'+row.kode_department+'</td>'
                                                        +'<td style="display:none;">'+row.nama_dept+'</td>'
                                                        +'<td style="display:none;">'+row.no_ppk+'</td>'
                                                        +'<td style="display:none;">'+row.tgl_akhir+'</td>'
                                                        +'<td style="display:none;">'+row.tgl_mulai+'</td>'
                                                        +'<td style="display:none;">'+row.kode_kontraktor+'</td>'
                                                        +'<td style="display:none;">'+row.nama_kontraktor+'</td>'
                                                        +'<td style="display:none;">'+row.nama_proyek+'</td>'
                                                        +'<td style="display:none;">'+row.persen_retensi+'</td>'
                                                        +'<td style="display:none;">'+row.solarnya+'</td>'
                                                   +'</tr>');
                    });
                    $('#global-sel-id').append(html);
                    $('#global-sel-id').append('</tbody>');
                    $('#global-modal').modal('show');
                    modalTipe = '11';  
                }
            }
        }); 
    });
 
 $(document).on('click', 'input[id^="input-activityPPK"],button[id^="btn-activityPPK"],button[id^="btn-activityBAHP"]' ,function() {
        showAllrow("global-sel-id");
        var idIndex= $(this).closest("tr").index();
        $(".backdrop").css("display","block");
        $(".modals").css("display","block");
        var no_ppk = $('#input-ppk-id').val();
        var no_spk = $('#input-spk-id').val();
        var no_bahp = $('#input-bahp-id').val();
        var url = $("#urlAktivitasPPK").val();
   
        if (typeof no_ppk != "undefined" && no_ppk.length == 0) {
            $(".backdrop").css("display","none");
             $(".modals").css("display","none");
            jAlert('No PPK belum diisi!','Warning');
            return false;
             
        }else if (typeof no_bahp != "undefined" && no_bahp.length == 0) {
            $(".backdrop").css("display","none");
             $(".modals").css("display","none");
            jAlert('No BAHP belum diisi!','Warning');
            return false;

        }else if (typeof no_spk != "undefined" && no_spk.length == 0) {
            $(".backdrop").css("display","none");
             $(".modals").css("display","none");
            jAlert('No SPK belum diisi!','Warning');
            return false;

        }
        var param  = "no_ppk="+no_ppk+"&no_spk="+no_spk;
        $("#temp-id-aktivitas").val(idIndex);
        $.ajax({ // ajax call starts
            url: url, // JQuery loads serverside.php
            dataType: 'json', // Choosing a JSON datatype
            data: param,
            type:'POST',
            success: function(data) // Variable data contains the data we get from serverside
            { 
                var dor     =   new Array;
                var n = data.data.length;
                if (n != 0) {
                    $('#global-modal-label').text('List Aktivitas PPK');
                    $('#global-sel-id').html('');
                    $('#global-sel-id').append('<tbody>');
                    var html = "";

                    $.each(data.data, function(i,row){    
                        if($.trim(row.tm) == '-2'){
                          tm = 'TBM 1';
                      }else if($.trim(row.tm) == '-1'){
                          tm = 'TBM 2';
                      }else if($.trim(row.tm) == '0'){
                          tm = 'TBM 3';
                      }else{
                        tm="TM "+row.tm;
                      }
                           
                        $('#global-sel-id').append('<tr>'
                                                        +'<td>'+row.jenis_pekerjaan+'</td>'                                                        
                                                        +'<td>'+$.trim(row.nama_pekerjaan)+'</td>'
                                                        +'<td>'+$.trim(row.lokasi)+'</td>'
                                                        +'<td style="display:none;">'+$.trim(row.satuan)+'</td>'
                                                        +'<td style="display:none;">'+$.trim(row.jumlah_trans)+'</td>'
                                                        +'<td style="display:none;">'+row.jumlah_sisa+'</td>'
                                                        +'<td >'+row.jumlah_ppk+'</td>'
                                                        +'<td >'+row.harga+'</td>'
                                                        +'<td style="display:none;">'+row.nilai_trans+'</td>'
                                                        +'<td style="display:none;">'+row.nilai_sisa+'</td>'
                                                        +'<td style="display:none;">'+tm+'</td>'
                                                        +'<td style="display:none;">'+row.bulan_tanam+'</td>'
                                                        +'<td style="display:none;">'+row.tahun_tanam+'</td>'
                                                        +'<td style="display:none;">'+row.periode_panen+'</td>'
                                                    +'</tr>');
                    });
                    $('#global-sel-id').append(html);
                    $('#global-sel-id').append('</tbody>');
                    $('#global-modal').modal('show');
                    modalTipe = '12';  
                }else{
                    alert('Site tidak memiliki kode aktivitas!');
                }
                $(".backdrop").css("display","none");
                $(".modals").css("display","none");
            }
        }); 
    });
    $("#btn-tahk,#input-tahk-id").click(function() {
       
        showAllrow("global-sel-id");

        var site_id = $('#input-site-id').val();
        
        if (typeof site_id === "undefined" || site_id.length == 0) {
            $(".backdrop").css("display","none");
             $(".modals").css("display","none");
            alert('Site belum diisi!');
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
                    $('#global-modal-label').text('List TAHK.');
                    $('#global-sel-id').html('');
                    $('#global-sel-id').append('<tbody>');
                    var html = "";

                    $.each(data.data, function(i,row){
                       $('#global-sel-id').append('<tr><td>'+row.no_tahk+'</td></tr>');
                    });
                    $('#global-sel-id').append(html);
                    $('#global-sel-id').append('</tbody>');
                    $('#global-modal').modal('show');
                    modalTipe = '13';  
                }
            }
        }); 
    });
   
     $(document).on('click', 'button[id^="btn-kode-aktv"]' ,function() {
        showAllrow("global-sel-id");
        $(".backdrop").css("display","block");
        $(".modals").css("display","block");
        var site_id = $('#input-site-id').val();
        var url = $(this).attr('url');
        if (typeof site_id === "undefined" || site_id.length == 0) {
            $(".backdrop").css("display","none");
             $(".modals").css("display","none");
            jAlert('Site belum diisi!','Warning');
            return false;
             
        }

        var param  = "kode_pt="+site_id+"&level=5";

        $.ajax({ // ajax call starts
            url: url, // JQuery loads serverside.php
            dataType: 'json', // Choosing a JSON datatype
            data: param,
            type:'POST',
            success: function(data) // Variable data contains the data we get from serverside
            { 
                var dor     =   new Array;
                var n = data.data.length;
                if (n != 0) {
                    $('#global-modal-label').text('Kode Aktivitas');
                    $('#global-sel-id').html('');
                    $('#global-sel-id').append('<tbody>');
                    var html = "";

                    $.each(data.data, function(i,row){                     
                        $('#global-sel-id').append('<tr><td>'+row.kode_activity+'</td><td>'+$.trim(row.nama_activity)+'</td></tr>');
                    });
                    $('#global-sel-id').append(html);
                    $('#global-sel-id').append('</tbody>');
                    $('#global-modal').modal('show');
                    modalTipe = '14';  
                }else{
                    alert('Site tidak memiliki kode aktivitas!');
                }
                $(".backdrop").css("display","none");
                $(".modals").css("display","none");
            }
        }); 
    });
    $("#btn-stsbayar").click(function() {
        $('#global-modal-label').text('List Status.');
        $('#global-sel-id').html('');
        $('#global-sel-id').append('<tbody>');               
        $('#global-sel-id').append('<tr><td>Belum Bayar</td></tr>');
        $('#global-sel-id').append('<tr><td>Sudah Bayar</td></tr>');        
        $('#global-sel-id').append('</tbody>');
        $('#global-modal').modal('show');
        modalTipe = '15';  
     
    });
    $("#btn-bahp,#input-bahp-id").click(function() {
        report='';
        showAllrow("global-sel-id");
        var site_id = $('#input-site-id').val();
        var isreport = $(this).attr('report');
        if (isreport=='true'){
            report='true';
        } 
        if (typeof site_id === "undefined" || site_id.length == 0) {
            $(".backdrop").css("display","none");
             $(".modals").css("display","none");
            alert('Site belum diisi!');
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
                    $('#global-modal-label').text('List BAHP.');
                    $('#global-sel-id').html('');
                    $('#global-sel-id').append('<tbody>');
                    var html = "";

                    $.each(data.data, function(i,row){
                       $('#global-sel-id').append('<tr><td>'+row.no_bapp+'</td>'+'</tr>');
                    });
                    $('#global-sel-id').append(html);
                    $('#global-sel-id').append('</tbody>');
                    $('#global-modal').modal('show');
                    modalTipe = '16';  
                }
            }
        }); 
    });
 $("#btn-npk3").click(function() {
        showAllrow("global-sel-id");
        var site_id = $('#input-site-id').val();

   
        $.ajax({ // ajax call starts
            url: $(this).attr('url'), // JQuery loads serverside.php
            dataType: 'json', // Choosing a JSON datatype
            data: null,
            success: function(data) // Variable data contains the data we get from serverside
            { 
                var dor     =   new Array;
                var n = data.data.length;
                if (n != 0) {
                    $('#global-modal-label').text('List Karyawan');
                    $('#global-sel-id').html('');
                    $('#global-sel-id').append('<tbody>');
                    var html = "";

                    $.each(data.data, function(i,row){
                     
                       $('#global-sel-id').append('<tr><td>'+$.trim(row.no_npk)+'</td><td>'+$.trim(row.nama)+'</td><td class="display:none;">'+$.trim(row.nama_jabatan)+'</td></tr>');
                    });
                    $('#global-sel-id').append(html);
                    $('#global-sel-id').append('</tbody>');
                    $('#global-modal').modal('show');
                    modalTipe = '17';  
                }
            }
        }); 
    });
 $("#btn-npk4").click(function() {
        showAllrow("global-sel-id");
        var site_id = $('#input-site-id').val();

   
        $.ajax({ // ajax call starts
            url: $(this).attr('url'), // JQuery loads serverside.php
            dataType: 'json', // Choosing a JSON datatype
            data: null,
            success: function(data) // Variable data contains the data we get from serverside
            { 
                var dor     =   new Array;
                var n = data.data.length;
                if (n != 0) {
                    $('#global-modal-label').text('List Karyawan');
                    $('#global-sel-id').html('');
                    $('#global-sel-id').append('<tbody>');
                    var html = "";

                    $.each(data.data, function(i,row){
                     
                       $('#global-sel-id').append('<tr><td>'+$.trim(row.no_npk)+'</td><td>'+$.trim(row.nama)+'</td><td class="display:none;">'+$.trim(row.nama_jabatan)+'</td></tr>');
                    });
                    $('#global-sel-id').append(html);
                    $('#global-sel-id').append('</tbody>');
                    $('#global-modal').modal('show');
                    modalTipe = '18';  
                }
            }
        }); 
    });
 $("#btn-npk5").click(function() {
        showAllrow("global-sel-id");
        var site_id = $('#input-site-id').val();

   
        $.ajax({ // ajax call starts
            url: $(this).attr('url'), // JQuery loads serverside.php
            dataType: 'json', // Choosing a JSON datatype
            data: null,
            success: function(data) // Variable data contains the data we get from serverside
            { 
                var dor     =   new Array;
                var n = data.data.length;
                if (n != 0) {
                    $('#global-modal-label').text('List Karyawan');
                    $('#global-sel-id').html('');
                    $('#global-sel-id').append('<tbody>');
                    var html = "";

                    $.each(data.data, function(i,row){
                     
                       $('#global-sel-id').append('<tr><td>'+$.trim(row.no_npk)+'</td><td>'+$.trim(row.nama)+'</td><td class="display:none;">'+$.trim(row.nama_jabatan)+'</td></tr>');
                    });
                    $('#global-sel-id').append(html);
                    $('#global-sel-id').append('</tbody>');
                    $('#global-modal').modal('show');
                    modalTipe = '19';  
                }
            }
        }); 
    });
 $("#btn-npk6").click(function() {
        showAllrow("global-sel-id");
        var site_id = $('#input-site-id').val();

   
        $.ajax({ // ajax call starts
            url: $(this).attr('url'), // JQuery loads serverside.php
            dataType: 'json', // Choosing a JSON datatype
            data: null,
            success: function(data) // Variable data contains the data we get from serverside
            { 
                var dor     =   new Array;
                var n = data.data.length;
                if (n != 0) {
                    $('#global-modal-label').text('List Karyawan');
                    $('#global-sel-id').html('');
                    $('#global-sel-id').append('<tbody>');
                    var html = "";

                    $.each(data.data, function(i,row){
                     
                       $('#global-sel-id').append('<tr><td>'+$.trim(row.no_npk)+'</td><td>'+$.trim(row.nama)+'</td><td class="display:none;">'+$.trim(row.nama_jabatan)+'</td></tr>');
                    });
                    $('#global-sel-id').append(html);
                    $('#global-sel-id').append('</tbody>');
                    $('#global-modal').modal('show');
                    modalTipe = '20';  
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
                $('#input-site-name').val($.trim(row[1])).change();
                no_lokasi = $.trim(row[2]);
                $('#global-modal').modal('hide');
            }
        }else if (modalTipe == 1) {
            if (typeof row[0] !== "undefined") {
                $('#input-jenis-pekerjaan').val($.trim(row[0])).change();
                $('#input-nama-pekerjaan').val($.trim(row[1])).change();
                $('#global-modal').modal('hide');
            }
        }else if (modalTipe == 2) {

            var index = $("#temp-id-perkiraan").val();
            var id = $.trim(row[0]);
            if (typeof row[0] !== "undefined") {
    

                var tempid = $('#temp-id-perkiraan').val();

                var tempFrom = tempid;
                var toRemove = 'input-kode-perkiraan';
                var result = tempFrom.replace(toRemove,'');

                var penampung = new Array();
                $("input:text[id^='input-kode-perkiraan']").each(function(){

                    var isi = $(this).val();
                    var re = /-/gi;
                    var isi_str = isi.replace(re, '');
                   penampung.push(isi_str);
                });

                if(jQuery.inArray(id, penampung )== -1){
                  $('#input-kode-perkiraan'+index).val($.trim(row[0])).change();
                  $('#input-kode-perkiraan'+index).focus();
                  $('#input-nama-perkiraan'+index).val($.trim(row[1])).change();                                       
                }else{
                    alert('Kode perkiraan sudah ada!');
                }
                $('#global-modal').modal('hide');
            }
        }if (modalTipe == 3) {
            if (typeof row[3] !== "undefined") {
                $('#input-site-id2').val($.trim(row[0])).change();
                $('#global-modal').modal('hide');
            }
        }else if (modalTipe == 4) {

            var index = $("#temp-id-aktivitas").val();
            var id = $.trim(row[0]);
            if (typeof row[0] !== "undefined") {
    

                var tempid = $('#temp-id-aktivitas').val();

                var tempFrom = tempid;
                var toRemove = 'input-kode-activity';
                var result = tempFrom.replace(toRemove,'');

                var penampung = new Array();
                $("input:text[id^='input-kode-activity']").each(function(){

                    var isi = $(this).val();
                    var re = /-/gi;
                    var isi_str = isi.replace(re, '');
                   penampung.push(isi_str);
                });

                if(jQuery.inArray(id, penampung )== -1){
                  $('#input-kode-activity'+index).val($.trim(row[0])).change();
                  $('#input-kode-activity'+index).focus();
                  $('#input-nama-activity'+index).val($.trim(row[2])+" - "+ $.trim(row[1])).change();                                       
                }else{
                    alert('Kode aktivitas sudah ada!');
                }
                $('#global-modal').modal('hide');
            }
        }else if (modalTipe == 5) {
            if (typeof row[0] !== "undefined") {
                $('#input-dept').val($.trim(row[0])).change();
                $('#input-nama-dept').val($.trim(row[1])).change();
                $('#global-modal').modal('hide');
            }
        }else if (modalTipe == 6) {
            if (typeof row[0] !== "undefined") {
                $('#input-kode-kontraktor').val($.trim(row[0])).change();
                $('#input-nama-kontraktor').val($.trim(row[1])).change();
                $('#global-modal').modal('hide');
            }
        }else if (modalTipe == 7) {
            if (typeof row[0] !== "undefined") {
                $('#input-jenis-kontrak').val($.trim(row[0])).change();
                $('#global-modal').modal('hide');
            }
        }else if (modalTipe == 8) {
            if (typeof row[0] !== "undefined") {
                $('#input-ppk-id').val($.trim(row[0])).change();
                $('#kontraktor-id').val($.trim(row[1])).change();
                $('#input-nama-kontraktor').val($.trim(row[2])).change();
                $('#input-lokasi-pekerjaan').val($.trim(row[3])).change();
                $('#input-nama-proyek').val($.trim(row[4])).change();
                $('#input-tanggal-mulai').val($.trim(row[5])).change();
                $('#input-tanggal-akhir').val($.trim(row[6])).change();
                $('#input-dept').val($.trim(row[7]));
                $('#input-nama-dept').val($.trim(row[8]));
                $('#global-modal').modal('hide');
            }
        }else if (modalTipe == 9) {  
            if (typeof row[0] !== "undefined") {
                $('#input-npk1').val($.trim(row[0]));
                $('#nama_npk1').val($.trim(row[1]));
                $('#bagian_npk1').html($.trim(row[2]));
                $('#global-modal').modal('hide');
            }
        }else if (modalTipe == 10) {  
            if (typeof row[0] !== "undefined") {
                $('#input-npk2').val($.trim(row[0]));
                $('#nama_npk2').val($.trim(row[1]));
                $('#bagian_npk2').html($.trim(row[2]));
                $('#global-modal').modal('hide');
            }
        }else if (modalTipe == 11) {  
            if (typeof row[0] !== "undefined") {
                $('#input-spk-id').val($.trim(row[0]));
                if(report !='true'){
                    $('#input-jenis-kontrak').val($.trim(row[1]));
                    $("#optionLokasi"+$.trim(row[2])).attr('checked', true);
                    $('#input-tanggal-kontrak').val($.trim(row[3]));
                    $('#input-dept').val($.trim(row[4]));
                    $('#input-nama-dept').val($.trim(row[5]));
                    $('#input-ppk-id').val($.trim(row[6]));
                    $('#input-tanggal-akhir').val($.trim(row[7]));
                    $('#input-tanggal-mulai').val($.trim(row[8]));
                    $('#input-kode-kontraktor').val($.trim(row[9]));
                    $('#input-nama-kontraktor').val($.trim(row[10]));
                    $('#input-nama-proyek').val($.trim(row[11]));
                    $('#persen_retensi').val($.trim(row[12]));
                    $('#pot_solar').autoNumeric('set',$.trim(row[13]));
                }
                $('#global-modal').modal('hide');
            }
        }else if (modalTipe == 12) {
            var index = $("#temp-id-aktivitas").val();
            if (typeof row[0] !== "undefined") {
                var list = new Array();

                $("input[id^='input-activityPPK']").each(function() {
                    var param = $(this).val()+'#'+$(this).closest('tr').find("input[id^='lokasi']").val()+'#'+$(this).closest('tr').find("input[id^='tm']").val();
                    list.push(param);
                });

                var position = $('#input-lokasi'+index).val();
                var tm = $('#input-tm'+index).val();
                if(jQuery.inArray($.trim(row[0])+'#'+position+'#'+tm,list) != -1){
                    jAlert('Kode aktivitas dengan lokasi tersebut sudah dipilih!!!','Warning');
                    return false;
                }else{
                    
                    $('#input-activityPPK'+index).val($.trim(row[0])).change();
                    $('#input-activityPPK'+index).focus();
                    $('#hid-activityPPK'+index).val($.trim(row[0]));
                    $('#input-activityBAHP'+index).val($.trim(row[0])).change();
                    $('#input-activityBAHP'+index).focus();
                    $('#hid-activityBAHP'+index).val($.trim(row[0]));
                    $('#max_ppk'+index).val($.trim(row[6]));                    
                    $('#input-nama-pekerjaan'+index).val($.trim(row[1])).change();
                    $('#input-nama-pekerjaan'+index).focus();
                    $('#input-lokasi'+index).val($.trim(row[2])).change();
                    $('#hid-lokasi'+index).val($.trim(row[2])).change();
                    $('#input-satuan'+index).val($.trim(row[3])).change();
                    $('#input-jumlah-tahk'+index).autoNumeric('set',$.trim(row[4]));
                    $('#max_tahk'+index).val($.trim(row[4]));
                    $('#input-jumlah-bahp'+index).autoNumeric('set',$.trim(row[4]));                    
                    $('#max_bahp'+index).val($.trim(row[4]));
                    $('#input-jumlah-sisa'+index).autoNumeric('set',$.trim(row[5]));
                    $('#max_sisa'+index).val($.trim(row[5]));
                    $('#input-harga'+index).autoNumeric('set',$.trim(row[7]));
                    
                    $('#input-harga-tahk'+index).autoNumeric('set',$.trim(row[8]));
                    
                    $('#input-harga-bahp'+index).autoNumeric('set',$.trim(row[8]));
                    
                    $('#max_harga_tahk'+index).val($.trim(row[8]));
                    $('#max_harga_bahp'+index).val($.trim(row[8]));
                    $('#input-harga-sisa'+index).autoNumeric('set',$.trim(row[9]));
                    
                    $('#max_harga_sisa'+index).val($.trim(row[9]));
                    $('#input-qty'+index).val("0");
                    $('#input-subtotal'+index).val("0");
                    $('#input-tm'+index).val($.trim(row[10]));
                     $('#hid-tm'+index).val($.trim(row[10]));
                     $('#bulan_tanam'+index).val($.trim(row[11]));
                     $('#tahun_tanam'+index).val($.trim(row[12]));
                     $('#periode_panen'+index).val($.trim(row[13]));
                    $('#global-modal').modal('hide');
                    loadDelimiter();
                }
            }
        }else if (modalTipe == 13) {  
            if (typeof row[0] !== "undefined") {
                $('#tahk-id').val($.trim(row[0]));
               
                $('#global-modal').modal('hide');
            }
        }else if (modalTipe == 14) {  
            if (typeof row[0] !== "undefined") {
                $('#pekerjaan-id').val($.trim(row[0]));
                $('#pekerjaan-name').val($.trim(row[1]));
               
                $('#global-modal').modal('hide');
            }
        }else if (modalTipe == 15) {  
            if (typeof row[0] !== "undefined") {
                $('#stsbayar-id').val($.trim(row[0]));
               
                $('#global-modal').modal('hide');
            }
        }else if (modalTipe == 16) {  
            if (typeof row[0] !== "undefined") {
                $('#input-bahp-id').val($.trim(row[0]));               
                $('#global-modal').modal('hide');
            }
        }else if (modalTipe == 17) {  
            if (typeof row[0] !== "undefined") {
                $('#input-npk3').val($.trim(row[0]));
                $('#nama_npk3').val($.trim(row[1]));
                $('#bagian_npk3').val($.trim(row[2]));
                $('#global-modal').modal('hide');
            }
        }else if (modalTipe == 18) {  
            if (typeof row[0] !== "undefined") {
                $('#input-npk4').val($.trim(row[0]));
                $('#nama_npk4').val($.trim(row[1]));
                $('#bagian_npk4').html($.trim(row[2]));
                $('#global-modal').modal('hide');
            }
        }else if (modalTipe == 19) {  
            if (typeof row[0] !== "undefined") {
                $('#input-npk5').val($.trim(row[0]));
                $('#nama_npk5').val($.trim(row[1]));
                $('#bagian_npk5').html($.trim(row[2]));
                $('#global-modal').modal('hide');
            }
        }else if (modalTipe == 20) {  
            if (typeof row[0] !== "undefined") {
                $('#input-npk6').val($.trim(row[0]));
                $('#nama_npk6').val($.trim(row[1]));
                $('#bagian_npk6').html($.trim(row[2]));
                $('#global-modal').modal('hide');
            }
        }

    });
});

