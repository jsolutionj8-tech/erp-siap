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
    
    $("#btn-npk,#input-npk-id").click(function() {
       
        showAllrow("global-sel-id");
        var site_id = $('#input-site-id').val();
        if (typeof site_id === "undefined" || site_id.length == 0) {
             jAlert('Site belum diisi!','warning');
            return false;
        }
        //var param  = "kode_pt="+site_id;
        $.ajax({ // ajax call starts
            url: $(this).attr('url'), // JQuery loads serverside.php
            dataType: 'json', // Choosing a JSON datatype
            data: null,
            type:'POST',
            success: function(data) // Variable data contains the data we get from serverside
            { 
                var dor     =   new Array;
                if (!data || !data.data) { return; }
                var n = data.data.length;
                if (n != 0) {
                    $('#global-modal-label').text('List NPK.');
                    $('#global-sel-id').html('');
                    $('#global-sel-id').append('<tbody>');
                    var html = "";

                    $.each(data.data, function(i,row){
                       $('#global-sel-id').append('<tr><td>'+$.trim(row.no_npk)+'</td><td>'+row.nama+'</td></tr>');
                    });
                    $('#global-sel-id').append(html);
                    $('#global-sel-id').append('</tbody>');
                    $('#global-modal').modal('show');
                    modalTipe = '1';  
                }
            }
        }); 
    });

    $("#btn-npkatasan,#input-npkatasan-id").click(function() {
       
        showAllrow("global-sel-id");
        var site_id = $('#input-site-id').val();
        if (typeof site_id === "undefined" || site_id.length == 0) {
             jAlert('Site belum diisi!','warning');
            return false;
        }
        //var param  = "kode_pt="+site_id;
        $.ajax({ // ajax call starts
            url: $(this).attr('url'), // JQuery loads serverside.php
            dataType: 'json', // Choosing a JSON datatype
            data: null,
            type:'POST',
            success: function(data) // Variable data contains the data we get from serverside
            { 
                var dor     =   new Array;
                if (!data || !data.data) { return; }
                var n = data.data.length;
                if (n != 0) {
                    $('#global-modal-label').text('List NPK.');
                    $('#global-sel-id').html('');
                    $('#global-sel-id').append('<tbody>');
                    var html = "";

                    $.each(data.data, function(i,row){
                       $('#global-sel-id').append('<tr><td>'+$.trim(row.no_npk)+'</td><td>'+row.nama+'</td></tr>');
                    });
                    $('#global-sel-id').append(html);
                    $('#global-sel-id').append('</tbody>');
                    $('#global-modal').modal('show');
                    modalTipe = '2';  
                }
            }
        }); 
    });

     $(document).on('click', 'input[id^="input-kodedl"],button[id^="btn-kodedl"]' ,function() {
        showAllrow("global-sel-id");
   
        
        var site_id = $('#input-site-id').val();
		var npknya = $('#input-npk-id').val();
		
        if (typeof site_id === "undefined" || site_id.length == 0) {
            alert('Site belum diisi!');
            return false;
             
        }else if(npknya ==''){
			alert('Silahkan Pilih NPK dulu..!!');
			return false;
		}
        $(".backdrop").css("display","block");
        $(".modals").css("display","block");
        var url = $("#urlKode").val();
        var param = "npknya="+npknya;

        $("#temp-id").val($(this).closest("tr").index());
        //debugger;
        $.ajax({ // ajax call starts
            url: url, // JQuery loads serverside.php
            dataType: 'json', // Choosing a JSON datatype
            //data: null,
            data: param,
            type : 'POST',
            success: function(data) // Variable data contains the data we get from serverside
            { 
                var dor     =   new Array;
                if (!data || !data.data) { return; }
                var n = data.data.length;
                if (n != 0) {
                    $('#global-modal-label').text('List Item DL');
                    $('#global-sel-id').html('');
                    $('#global-sel-id').append('<tbody>');
                    var html = "";

                    $.each(data.data, function(i,row){
                     
                        $('#global-sel-id').append('<tr><td>'+row.kode_kelompok+'</td><td>'+row.nama_kelompok+'</td></tr>');
                    });
                    $('#global-sel-id').append(html);
                    $('#global-sel-id').append('</tbody>');
                    $('#global-modal').modal('show');

                    modalTipe = '3';  
                }else{
                    alert('Site tidak memiliki Kode Item!');
                }
                $(".backdrop").css("display","none");
                $(".modals").css("display","none");
            }
        }); 
    }); 

    $(document).on('click', 'button[id^="btn-item-perjadin"]' ,function() {
        showAllrow("global-sel-id");   
        

        var url = $("#urlItemPerjadin").val();
        var kode_item = $("#input-kodedl"+$(this).closest("tr").index()).val();
        if (typeof kode_item === "undefined" || kode_item.length == 0) {
            alert('Kode belum diisi!');
            return false;
             
        }
        var param  = "kode_item="+kode_item;
        $("#temp-id").val($(this).closest("tr").index());
        $.ajax({ // ajax call starts
            url: url, // JQuery loads serverside.php
            dataType: 'json', // Choosing a JSON datatype
            data: param,
            type:'POST',
            success: function(data) // Variable data contains the data we get from serverside
            { 
                var dor     =   new Array;
                if (!data || !data.data) { return; }
                var n = data.data.length;
                if (n != 0) {
                    $('#global-modal-label').text('List Item');
                    $('#global-sel-id').html('');
                    $('#global-sel-id').append('<tbody>');
                    var html = "";

                    $.each(data.data, function(i,row){
                     
                        $('#global-sel-id').append('<tr><td>'+row.item+'</td></tr>');
                    });
                    $('#global-sel-id').append(html);
                    $('#global-sel-id').append('</tbody>');
                    $('#global-modal').modal('show');
                    modalTipe = '4';  
                }else{
                    alert('Site tidak memiliki Item!');
                }
                $(".backdrop").css("display","none");
                $(".modals").css("display","none");
            }
        }); 
    }); 

    $(document).on('click', 'button[id^="btn-satuan"]' ,function() {
        showAllrow("global-sel-id");   
        

        var url = $("#urlSatuan").val();

        $("#temp-id").val($(this).closest("tr").index());
        $.ajax({ // ajax call starts
            url: url, // JQuery loads serverside.php
            dataType: 'json', // Choosing a JSON datatype
            data: null,
            type:'POST',
            success: function(data) // Variable data contains the data we get from serverside
            { 
                var dor     =   new Array;
                if (!data || !data.data) { return; }
                var n = data.data.length;
                if (n != 0) {
                    $('#global-modal-label').text('List Satuan');
                    $('#global-sel-id').html('');
                    $('#global-sel-id').append('<tbody>');
                    var html = "";

                    $.each(data.data, function(i,row){
                     
                        $('#global-sel-id').append('<tr><td>'+row.satuan+'</td></tr>');
                    });
                    $('#global-sel-id').append(html);
                    $('#global-sel-id').append('</tbody>');
                    $('#global-modal').modal('show');
                    modalTipe = '5';  
                }else{
                    alert('Site tidak memiliki Item!');
                }
                $(".backdrop").css("display","none");
                $(".modals").css("display","none");
            }
        }); 
    }); 

    $("#btn-grup-panen,#input-grup-panen").click(function() {
        showAllrow("global-sel-id");
        var site_id = $('#input-site-id').val();

        if (typeof site_id === "undefined" || site_id.length == 0) {
            alert('Site belum diisi!');
            return false;
             
        }
        $('#global-modal-label').text('List Grup.');
        $('#global-sel-id').html('');
        $('#global-sel-id').append('<tbody>');
        $('#global-sel-id').append('<tr><td>1</td><td>LAND CLEARING</td></tr>');
        $('#global-sel-id').append('<tr><td>2</td><td>TANAM KELAPA SAWIT</td></tr>');
        $('#global-sel-id').append('<tr><td>3</td><td>TANAM LCC</td></tr>');
        $('#global-sel-id').append('<tr><td>4</td><td>PRENURSERY</td></tr>');
        $('#global-sel-id').append('<tr><td>5</td><td>MAINNURSERY</td></tr>');
        $('#global-sel-id').append('<tr><td>6</td><td>SARANA PEMBIBITAN</td></tr>');
        $('#global-sel-id').append('<tr><td>7</td><td>PERAWATAN TBM 1</td></tr>');
        $('#global-sel-id').append('<tr><td>8</td><td>PERAWATAN TBM 2</td></tr>');
        $('#global-sel-id').append('<tr><td>9</td><td>PERAWATAN TBM 3</td></tr>');
        $('#global-sel-id').append('<tr><td>10</td><td>PERAWATAN TM</td></tr>');
        $('#global-sel-id').append('<tr><td>11</td><td>PANEN</td></tr>');
        $('#global-sel-id').append('<tr><td>12</td><td>LANGSIR</td></tr>');
        $('#global-sel-id').append('<tr><td>13</td><td>TEKNIK</td></tr>');
        $('#global-sel-id').append('<tr><td>14</td><td>UMUM</td></tr>');
        $('#global-sel-id').append('<tr><td>15</td><td>SISIP</td></tr>');
        $('#global-sel-id').append('<tr><td>16</td><td>LANGSIR</td></tr>');
        $('#global-sel-id').append('<tr><td>17</td><td>LANGSIR</td></tr>');

      
        $('#global-sel-id').append('</tbody>');
        $('#global-modal').modal('show');
        modalTipe = '6';        
  
    });

    $(document).on('click', 'input[id^="input-kode-aktv"],button[id^="btn-kode-aktv"]' ,function() {
        showAllrow("global-sel-id");
        var idIndex= $(this).closest("tr").index();
        $(".backdrop").css("display","block");
        $(".modals").css("display","block");
        var site_id = $('#input-site-id').val();
        var url = $("#urlAktivitas").val();
        if (typeof site_id === "undefined" || site_id.length == 0) {
            $(".backdrop").css("display","none");
             $(".modals").css("display","none");
            jAlert('Site belum diisi!','Warning');
            return false;
             
        }

        var param  = "kode_pt="+site_id+"&level=5";
        $("#temp-id-aktivitas").val(idIndex);
        $.ajax({ // ajax call starts
            url: url, // JQuery loads serverside.php
            dataType: 'json', // Choosing a JSON datatype
            data: param,
            type:'POST',
            success: function(data) // Variable data contains the data we get from serverside
            { 
                var dor     =   new Array;
                if (!data || !data.data) { return; }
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
                    modalTipe = '7';  
                }else{
                    alert('Site tidak memiliki kode aktivitas!');
                }
                $(".backdrop").css("display","none");
                $(".modals").css("display","none");
            }
        }); 
    });

    $(document).on('click', 'button[id^="direktorat_button"]' ,function() {

        showAllrow("global-sel-id");   
        

        var url = $("#urlStruktural").val();
        param = "kode=1";
        $.ajax({ // ajax call starts
            url: url, // JQuery loads serverside.php
            dataType: 'json', // Choosing a JSON datatype
            data: param,
            type:'POST',
            success: function(data) // Variable data contains the data we get from serverside
            { 
                var dor     =   new Array;
                if (!data || !data.data) { return; }
                var n = data.data.length;
                if (n != 0) {
                    $('#global-modal-label').text('List Direktorat');
                    $('#global-sel-id').html('');
                    $('#global-sel-id').append('<tbody>');
                    var html = "";

                    $.each(data.data, function(i,row){
                     
                        $('#global-sel-id').append('<tr><td>'+row.kode_organisasi+'</td><td>'+row.nama_organisasi+'</td></tr>');
                    });
                    $('#global-sel-id').append(html);
                    $('#global-sel-id').append('</tbody>');
                    $('#global-modal').modal('show');
                    modalTipe = '8';  
                }else{
                    alert('Site tidak memiliki Direktorat!');
                }
                $(".backdrop").css("display","none");
                $(".modals").css("display","none");
            }
        }); 
    }); 
    $(document).on('click', 'button[id^="divisi_button"]' ,function() {

        showAllrow("global-sel-id");   
        

        var url = $("#urlStruktural").val();
        var parent = $.trim($("#direktorat").val());
        var tipe = $(this).attr('tipe');

        if (typeof tipe === "undefined" || tipe.length == 0) {
            if (typeof parent === "undefined" || parent.length == 0) {
                $(".backdrop").css("display","none");
                 $(".modals").css("display","none");
                jAlert('Direktorat belum diisi!','Warning');
                return false;
                 
            }
            param = "kode=2&kode_parent="+parent;
        }else if (tipe == 'report'){
            param = "kode=2";
        }
        
        $.ajax({ // ajax call starts
            url: url, // JQuery loads serverside.php
            dataType: 'json', // Choosing a JSON datatype
            data: param,
            type:'POST',
            success: function(data) // Variable data contains the data we get from serverside
            { 
                var dor     =   new Array;
                if (!data || !data.data) { return; }
                var n = data.data.length;
                if (n != 0) {
                    $('#global-modal-label').text('List Divisi');
                    $('#global-sel-id').html('');
                    $('#global-sel-id').append('<tbody>');
                    var html = "";

                    $.each(data.data, function(i,row){
                     
                        $('#global-sel-id').append('<tr><td>'+row.kode_organisasi+'</td><td>'+row.nama_organisasi+'</td></tr>');
                    });
                    $('#global-sel-id').append(html);
                    $('#global-sel-id').append('</tbody>');
                    $('#global-modal').modal('show');
                    modalTipe = '9';  
                }else{
                    alert('Site tidak memiliki Divisi!');
                }
                $(".backdrop").css("display","none");
                $(".modals").css("display","none");
            }
        }); 
    }); 
    $(document).on('click', 'button[id^="dept_button"]' ,function() {

        showAllrow("global-sel-id");   
        

        var url = $("#urlStruktural").val();
        var parent = $("#divisi").val();
        var tipe = $(this).attr('tipe');
        if (typeof tipe === "undefined" || tipe.length == 0) {
            if (typeof parent === "undefined" || parent.length == 0) {
                $(".backdrop").css("display","none");
                 $(".modals").css("display","none");
                jAlert('Divisi belum diisi!','Warning');
                return false;
                 
            }
            param = "kode=3&kode_parent="+parent;
        }else if (tipe == 'report'){
            param = "kode=3";
        }
        
        $.ajax({ // ajax call starts
            url: url, // JQuery loads serverside.php
            dataType: 'json', // Choosing a JSON datatype
            data: param,
            type:'POST',
            success: function(data) // Variable data contains the data we get from serverside
            { 
                var dor     =   new Array;
                if (!data || !data.data) { return; }
                var n = data.data.length;
                if (n != 0) {
                    $('#global-modal-label').text('List Department');
                    $('#global-sel-id').html('');
                    $('#global-sel-id').append('<tbody>');
                    var html = "";

                    $.each(data.data, function(i,row){
                     
                        $('#global-sel-id').append('<tr><td>'+row.kode_organisasi+'</td><td>'+row.nama_organisasi+'</td></tr>');
                    });
                    $('#global-sel-id').append(html);
                    $('#global-sel-id').append('</tbody>');
                    $('#global-modal').modal('show');
                    modalTipe = '10';  
                }else{
                    alert('Site tidak memiliki Departement!');
                }
                $(".backdrop").css("display","none");
                $(".modals").css("display","none");
            }
        }); 
    }); 
     $(document).on('click', 'button[id^="kodebagian_button"]' ,function() {

        showAllrow("global-sel-id");   
        

        var url = $("#urlStruktural").val();
        var parent = $("#dept").val();
        
        var tipe = $(this).attr('tipe');
        if (typeof tipe === "undefined" || tipe.length == 0) {
            if (typeof parent === "undefined" || parent.length == 0) {
                $(".backdrop").css("display","none");
                 $(".modals").css("display","none");
                jAlert('Departement belum diisi!','Warning');
                return false;
                 
            }
            param = "kode=4&kode_parent="+parent;
        }else if (tipe == 'report'){
            param = "kode=4";
        }
        $.ajax({ // ajax call starts
            url: url, // JQuery loads serverside.php
            dataType: 'json', // Choosing a JSON datatype
            data: param,
            type:'POST',
            success: function(data) // Variable data contains the data we get from serverside
            { 
                var dor     =   new Array;
                if (!data || !data.data) { return; }
                var n = data.data.length;
                if (n != 0) {
                    $('#global-modal-label').text('List Bagian');
                    $('#global-sel-id').html('');
                    $('#global-sel-id').append('<tbody>');
                    var html = "";

                    $.each(data.data, function(i,row){
                     
                        $('#global-sel-id').append('<tr><td>'+row.kode_organisasi+'</td><td>'+row.nama_organisasi+'</td></tr>');
                    });
                    $('#global-sel-id').append(html);
                    $('#global-sel-id').append('</tbody>');
                    $('#global-modal').modal('show');
                    modalTipe = '11';  
                }else{
                    alert('Site tidak memiliki Departement!');
                }
                $(".backdrop").css("display","none");
                $(".modals").css("display","none");
            }
        }); 
    }); 
     $(document).on('click', 'button[id^="btn-jnsobat"]' ,function() {

        showAllrow("global-sel-id");   
        var url = $(this).attr('url');
        $.ajax({ // ajax call starts
            url: url, // JQuery loads serverside.php
            dataType: 'json', // Choosing a JSON datatype
            data: null,
            type:'POST',
            success: function(data) // Variable data contains the data we get from serverside
            { 
                var dor     =   new Array;
                if (!data || !data.data) { return; }
                var n = data.data.length;
                if (n != 0) {
                    $('#global-modal-label').text('List Jenis pengobatan');
                    $('#global-sel-id').html('');
                    $('#global-sel-id').append('<tbody>');
                    var html = "";

                    $.each(data.data, function(i,row){
                     
                        $('#global-sel-id').append('<tr><td>'+row.kode_pengobatan+'</td><td>'+row.nama_pengobatan+'</td></tr>');
                    });
                    $('#global-sel-id').append(html);
                    $('#global-sel-id').append('</tbody>');
                    $('#global-modal').modal('show');
                    modalTipe = '12';  
                }else{
                    alert('Data kosong!');
                }
                $(".backdrop").css("display","none");
                $(".modals").css("display","none");
            }
        }); 
    }); 

    $(document).on('click', 'button[id^="jabatan_button"]' ,function() {

        showAllrow("global-sel-id");   
        
        var lokasi = $('input[name=lokasi2]:checked').val();
        var url = $("#urlStruktural").val();
        param = "kode=6&lokasi="+lokasi;
        $.ajax({ // ajax call starts
            url: url, // JQuery loads serverside.php
            dataType: 'json', // Choosing a JSON datatype
            data: param,
            type:'POST',
            success: function(data) // Variable data contains the data we get from serverside
            { 
                var dor     =   new Array;
                if (!data || !data.data) { return; }
                var n = data.data.length;
                if (n != 0) {
                    $('#global-modal-label').text('List Jabatan');
                    $('#global-sel-id').html('');
                    $('#global-sel-id').append('<tbody>');
                    var html = "";

                    $.each(data.data, function(i,row){
                     
                        $('#global-sel-id').append('<tr><td>'+row.kode_organisasi+'</td><td>'+row.nama_organisasi+'</td></tr>');
                    });
                    $('#global-sel-id').append(html);
                    $('#global-sel-id').append('</tbody>');
                    $('#global-modal').modal('show');
                    modalTipe = '13';  
                }else{
                    alert('Site tidak memiliki Jabatan!');
                }
                $(".backdrop").css("display","none");
                $(".modals").css("display","none");
            }
        }); 

    }); 

    $("#btn-dept,#input-dept-id").click(function() {
        showAllrow("global-sel-id");   
        
        var url = $(this).attr('url');
  
        $.ajax({ // ajax call starts
            url: url, // JQuery loads serverside.php
            dataType: 'json', // Choosing a JSON datatype
            data: null,
            type:'POST',
            success: function(data) // Variable data contains the data we get from serverside
            { 
                var dor     =   new Array;
                if (!data || !data.data) { return; }
                var n = data.data.length;
                if (n != 0) {
                    $('#global-modal-label').text('List Lokasi');
                    $('#global-sel-id').html('');
                    $('#global-sel-id').append('<tbody>');
                    var html = "";

                    $.each(data.data, function(i,row){
                     
                        $('#global-sel-id').append('<tr><td>'+row.kode_lokasi+'</td><td>'+row.nama_lokasi+'</td></tr>');
                    });
                    $('#global-sel-id').append(html);
                    $('#global-sel-id').append('</tbody>');
                    $('#global-modal').modal('show');
                    modalTipe = '14';  
                }else{
                    alert('Site tidak memiliki Jabatan!');
                }
                $(".backdrop").css("display","none");
                $(".modals").css("display","none");
            }
        });      
      
    });

      $("#btn-blok").click(function() {
            showAllrow("global-sel-id");   
            var kode_pt = $("#input-site-id").val();
            lokasi = $("#nama_lokasi").val();
            var url = $(this).attr('url');
            var param  = "kode_pt="+kode_pt+"&lokasi="+lokasi;
            var convert_tm = $(this).attr('convert');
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
                        $('#global-modal-label').text('List Blok');
                        $('#global-sel-id').html('');
                        $('#global-sel-id').append('<tbody>');
                        var html = "";

                        $.each(data.data, function(i,row){       

                            if(convert_tm =='tm'){
                              if($.trim(row.tm) == '-2'){
                                tm = 'TBM 1';
                              }else if($.trim(row.tm) == '-1'){
                                tm = 'TBM 2';
                              }else if($.trim(row.tm) == '0'){
                                tm = 'TBM 3';
                              }else if($.trim(row.tm) == 'null'){  
                                tm="-";
                              }else{
                                tm="TM "+row.tm;
                              }
                            }else{
                                tm=row.tm;
                            }
                            if (lokasi =='BIBITAN'){
                                $('#global-sel-id').append('<tr><td>'+row.kode+'</td><td>'+row.nama+'</td></tr>');
                            }else{
                                $('#global-sel-id').append('<tr><td>'+row.kode_blok+'</td><td>'+row.bulan_tanam+'</td><td>'+row.tahun_tanam+'</td><td>'+tm+'</td><td style="display:none;">'+row.periode_panen+'</td></tr>');
                            }        
                                
                        });
                        $('#global-sel-id').append(html);
                        $('#global-sel-id').append('</tbody>');
                        $('#global-modal').modal('show');
                        modalTipe = '15';  
                    }else{
                        alert('Site tidak memiliki Jabatan!');
                    }
                    $(".backdrop").css("display","none");
                    $(".modals").css("display","none");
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
                if (!data || !data.data) { return; }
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
                    modalTipe = '16';  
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
            type:'POST',
            data: 'kode_pt='+site_id,
            success: function(data) // Variable data contains the data we get from serverside
            { 
                var dor     =   new Array;
                if (!data || !data.data) { return; }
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

 $("#btn-npk3").click(function() {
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
                if (!data || !data.data) { return; }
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

 $("#btn-npk4").click(function() {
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
                if (!data || !data.data) { return; }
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

 $("#btn-perjadin").click(function() {
        showAllrow("global-sel-id");
        var site_id = $('#input-site-id').val();
        if (typeof site_id === "undefined" || site_id.length == 0) {
            alert('Site belum diisi!');
            return false;
             
        }
   
        $.ajax({ // ajax call starts
            url: $(this).attr('url'), // JQuery loads serverside.php
            dataType: 'json', // Choosing a JSON datatype
            type:'POST',
            data: 'kode_pt='+site_id,
            success: function(data) // Variable data contains the data we get from serverside
            { 
                var dor     =   new Array;
                if (!data || !data.data) { return; }
                var n = data.data.length;
                if (n != 0) {
                    $('#global-modal-label').text('List Perjadin');
                    $('#global-sel-id').html('');
                    $('#global-sel-id').append('<tbody>');
                    var html = "";

                    $.each(data.data, function(i,row){
                     
                       $('#global-sel-id').append('<tr><td>'+$.trim(row.no_dl)+'</td>'
                                                        +'<td style="display:none">'+$.trim(row.no_npk)+'</td>'
                                                        +'<td style="display:none">'+$.trim(row.nama_karyawan)+'</td>'
                                                        +'<td style="display:none">'+$.trim(row.npk_atasan)+'</td>'
                                                        +'<td style="display:none">'+$.trim(row.nama_atasan)+'</td>'
                                                        +'<td style="display:none">'+$.trim(row.tgl_awal)+'</td>'
                                                        +'<td style="display:none">'+$.trim(row.tgl_akhir)+'</td>'
                                                        +'<td style="display:none">'+$.trim(row.ket_tujuan)+'</td>'
                                                        +'<td style="display:none">'+$.trim(row.kode_npk1)+'</td>'
                                                        +'<td style="display:none">'+$.trim(row.nama_1)+'</td>'
                                                        +'</tr>');
                    });
                    $('#global-sel-id').append(html);
                    $('#global-sel-id').append('</tbody>');
                    $('#global-modal').modal('show');
                    modalTipe = '20';  
                }
            }
        }); 
    });

 $(document).on('click', 'input[id^="input-account"],button[id^="btn-account"]' ,function() {
        showAllrow("global-sel-id");
        $(".backdrop").css("display","block");
        $(".modals").css("display","block");
        var site_id = $('#input-site-id').val();
        var url = $("#urlPerkiraan").val();

        if (typeof site_id === "undefined" || site_id.length == 0) {
            var param  = "kode_pt=10211&level=5";
        }else{
            var param  = "kode_pt="+site_id+"&level=5";
        }
        
        $("#temp-id-perkiraan").val($(this).closest("tr").index());
        $.ajax({ // ajax call starts
            url: url, // JQuery loads serverside.php
            dataType: 'json', // Choosing a JSON datatype
            data: param,
            type:'POST',
            success: function(data) // Variable data contains the data we get from serverside
            { 
                var dor     =   new Array;
                if (!data || !data.data) { return; }
                var n = data.data.length;
                if (n != 0) {
                    $('#global-modal-label').text('Kode Perkiraan');
                    $('#global-sel-id').html('');
                    $('#global-sel-id').append('<tbody>');
                    var html = "";

                    $.each(data.data, function(i,row){                     
                        $('#global-sel-id').append('<tr><td>'+row.kode_perkiraan+'</td><td>'+$.trim(row.nama_perkiraan)+'</td><td style="display:none;">'+$.trim(row.status)+'</td></tr>');
                    });
                    $('#global-sel-id').append(html);
                    $('#global-sel-id').append('</tbody>');
                    $('#global-modal').modal('show');
                    modalTipe = '21';  
                }else{
                    alert('Site tidak memiliki kode perkiraan!');
                }
                $(".backdrop").css("display","none");
                $(".modals").css("display","none");
            }
        }); 
    });


     $(document).on('click', 'button[id^="btn-site-dt"]' ,function() {
        showAllrow("global-sel-id");
        var url = $("#btn-site").attr('url');
        $("#temp-id").val($(this).closest("tr").index());
        $.ajax({ // ajax call starts
            url: url, // JQuery loads serverside.php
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
                    modalTipe = '22';  
                }else{
                    alert('Site tidak memiliki mandor!');
                }
            }
        }); 
    });

 $(document).on('click', 'button[id^="btn-akt"]' ,function() {
        showAllrow("global-sel-id");
        var idIndex= $(this).closest("tr").index();
        $(".backdrop").css("display","block");
        $(".modals").css("display","block");
        var site_id = $('#input-site-id').val();
        var url = $("#urlAktivitas").val();
        if (typeof site_id === "undefined" || site_id.length == 0) {
            $(".backdrop").css("display","none");
             $(".modals").css("display","none");
            jAlert('Site belum diisi!','Warning');
            return false;
             
        }

        var param  = "kode_pt="+site_id+"&level=5";
        $("#temp-id-aktivitas").val(idIndex);
        $.ajax({ // ajax call starts
            url: url, // JQuery loads serverside.php
            dataType: 'json', // Choosing a JSON datatype
            data: param,
            type:'POST',
            success: function(data) // Variable data contains the data we get from serverside
            { 
                var dor     =   new Array;
                if (!data || !data.data) { return; }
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
                    modalTipe = '23';  
                }else{
                    alert('Site tidak memiliki kode aktivitas!');
                }
                $(".backdrop").css("display","none");
                $(".modals").css("display","none");
            }
        }); 
    });

     $(document).on('click', 'button[id^="btn-jenis-pekerjaan"]' ,function() {
        showAllrow("global-sel-id");

        $(".backdrop").css("display","block");
        $(".modals").css("display","block");

        var url = $(this).attr('url');

        $.ajax({ // ajax call starts
            url: url, // JQuery loads serverside.php
            dataType: 'json', // Choosing a JSON datatype
            data: null,
            type:'POST',
            success: function(data) // Variable data contains the data we get from serverside
            { 
                var dor     =   new Array;
                if (!data || !data.data) { return; }
                var n = data.data.length;
                if (n != 0) {
                    $('#global-modal-label').text('Jenis Pekerjaan');
                    $('#global-sel-id').html('');
                    $('#global-sel-id').append('<tbody>');
                    var html = "";

                    $.each(data.data, function(i,row){                     
                        $('#global-sel-id').append('<tr><td>'+row.grup+'</td></tr>');
                    });
                    $('#global-sel-id').append(html);
                    $('#global-sel-id').append('</tbody>');
                    $('#global-modal').modal('show');
                    modalTipe = '24';  
                }else{
                    alert('Site tidak memiliki kode aktivitas!');
                }
                $(".backdrop").css("display","none");
                $(".modals").css("display","none");
            }
        }); 
    });

  $(document).on('click', 'button[id^="akt-mandor"]' ,function() {
        showAllrow("global-sel-id");
        var idIndex= $(this).closest("tr").index();
        $(".backdrop").css("display","block");
        $(".modals").css("display","block");
        var site_id = $('#input-site-id').val();
        var grup = $('#input-jenis-pekerjaan').val();
        var url = $(this).attr('url');
        if (typeof site_id === "undefined" || site_id.length == 0) {
            $(".backdrop").css("display","none");
             $(".modals").css("display","none");
            jAlert('Site belum diisi!','Warning');
            return false;
             
        }

        if (typeof grup === "undefined" || grup.length == 0) {
            $(".backdrop").css("display","none");
             $(".modals").css("display","none");
            jAlert('Jenis pekerjaan belum diisi!','Warning');
            return false;
             
        }

        var param  = "kode_pt="+site_id+"&jenis_akt_mandor="+grup;

        $.ajax({ // ajax call starts
            url: url, // JQuery loads serverside.php
            dataType: 'json', // Choosing a JSON datatype
            data: param,
            type:'POST',
            success: function(data) // Variable data contains the data we get from serverside
            { 
                var dor     =   new Array;
                if (!data || !data.data) { return; }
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
                    modalTipe = '26';  
                }else{
                    alert('Site tidak memiliki kode aktivitas!');
                }
                $(".backdrop").css("display","none");
                $(".modals").css("display","none");
            }
        }); 
    });


 $("#btn-npk5").click(function() {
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
                if (!data || !data.data) { return; }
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
                    modalTipe = '27';  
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
                $('input[id^="kode_pt"]').val($.trim(row[0])).change();
                $('#input-site-name').val($.trim(row[1]));
                no_lokasi = $.trim(row[2]);
                $('#global-modal').modal('hide');
            }
        }else if (modalTipe == 1) {
            if (typeof row[0] !== "undefined") {
                $('#input-npk-id').val($.trim(row[0]));
                $('#input-npk-name').val($.trim(row[1]));
                no_lokasi = $.trim(row[2]);
                $('#global-modal').modal('hide');
            }
        }else if (modalTipe == 2) {
            if (typeof row[0] !== "undefined") {
                $('#input-npkatasan-id').val($.trim(row[0]));
                $('#input-npkatasan-name').val($.trim(row[1]));
                no_lokasi = $.trim(row[2]);
                $('#global-modal').modal('hide');
            }
        }else if (modalTipe == 3) {
            var index = $("#temp-id").val();
            if (typeof row[0] !== "undefined") {
                $('#input-kodedl'+index).val($.trim(row[0]));
                $('#input-item-perjadin'+index).val("");
                $('#global-modal').modal('hide');
            }
            load_gol_dl(index);
        }else if (modalTipe == 4) {
            var index = $("#temp-id").val();
            if (typeof row[0] !== "undefined") {
                $('#input-item-perjadin'+index).val($.trim(row[0]));
                $('#global-modal').modal('hide');
            }
        }else if (modalTipe == 5) {
            var index = $("#temp-id").val();
            if (typeof row[0] !== "undefined") {
                $('#input-satuan'+index).val($.trim(row[0]));
                $('#global-modal').modal('hide');
            }
        }else if (modalTipe == 6) {
            if (typeof row[0] !== "undefined") {
                $('#input-grup-panen').val($.trim(row[1])).change();
                $('#global-modal').modal('hide');
            }
        }else if (modalTipe == 7) {
            var index = $("#temp-id-aktivitas").val();
            if (typeof row[0] !== "undefined") {
                $('#input-kode-aktv'+index).val($.trim(row[0])).change();
                $('#input-kode-aktv'+index).focus();
                $('#input-nama-aktv'+index).val($.trim(row[1])).change();
                $('#global-modal').modal('hide');
            }
        }else if (modalTipe == 8) {
            if (typeof row[0] !== "undefined") {
                $('#direktorat').val(row[0]);
                $('#nama_direktorat').val(row[1]);
                $('#global-modal').modal('hide');
            }
        }else if (modalTipe == 9) {
            if (typeof row[0] !== "undefined") {
                $('#divisi').val(row[0]);
                $('#nama_divisi').val(row[1]);
                $('#global-modal').modal('hide');
            }
        }else if (modalTipe == 10) {
            if (typeof row[0] !== "undefined") {
                $('#dept').val(row[0]);
                $('#nama_dept').val(row[1]);
                $('#global-modal').modal('hide');
            }
        }else if (modalTipe == 11) {
            if (typeof row[0] !== "undefined") {
                $('#kodebagian').val(row[0]);
                $('#nama_kodebagian').val(row[1]);
                $('#global-modal').modal('hide');
            }
        }else if (modalTipe == 12) {
            if (typeof row[0] !== "undefined") {
                $('#jns_obat').val(row[0]).change();
                $('#nama_jnsobat').val(row[1]);
                $('#global-modal').modal('hide');
            }
            modalTipe = '';
        }else if (modalTipe == 13) {
            if (typeof row[0] !== "undefined") {
     
                $('#bagian').val(row[0]).change();
                $('#nama_jbtn').val(row[1]);
                $('#global-modal').modal('hide');
            }
            modalTipe = '';
        }else if (modalTipe == 14) {
            if (typeof row[0] !== "undefined") {
                $('#lokasi').val(row[0]).change();
                $('#nama_lokasi').val(row[1]);
                $('#global-modal').modal('hide');
            }
            modalTipe = '';
        }else if (modalTipe == 15) {

            if(($.trim(row[3]) =='' || $.trim(row[3])=='-' || $.trim(row[3])=='null') && lokasi !='BIBITAN'){
                jAlert("Kode blok belum diproses potensi panen pada aplikasi GRL, Proses potensi terlebih dahulu","Warning");
            }else{
                if (typeof row[0] !== "undefined") {
                    $('#blok_id').val(row[0]).change();
                    if(lokasi != 'BIBITAN'){
                        $('#bulan_tanam').val(row[1]).change();
                        $('#tahun_tanam').val(row[2]).change();
                        $('#tm').val(row[3]).change();
                        $('#periode_panen').val(row[4]).change();  
                    }
                    
                    $('#global-modal').modal('hide');
                }
                modalTipe = '';
            }
        }else if (modalTipe == 16) {  
            if (typeof row[0] !== "undefined") {
                $('#input-npk1').val($.trim(row[0]));
                $('#nama_npk1').val($.trim(row[1]));
                $('#bagian_npk1').html($.trim(row[2]));
                $('#global-modal').modal('hide');
            }
        }else if (modalTipe == 17) {  
            if (typeof row[0] !== "undefined") {
                $('#input-npk2').val($.trim(row[0]));
                $('#nama_npk2').val($.trim(row[1]));
                $('#bagian_npk2').html($.trim(row[2]));
                $('#global-modal').modal('hide');
            }
        }else if (modalTipe == 18) {  
            if (typeof row[0] !== "undefined") {
                $('#input-npk3').val($.trim(row[0]));
                $('#nama_npk3').val($.trim(row[1]));
                $('#bagian_npk3').html($.trim(row[2]));
                $('#global-modal').modal('hide');
            }
        }else if (modalTipe == 19) {  
            if (typeof row[0] !== "undefined") {
                $('#input-npk4').val($.trim(row[0]));
                $('#nama_npk4').val($.trim(row[1]));
                $('#bagian_npk').html($.trim(row[2]));
                $('#global-modal').modal('hide');
            }
        }else if (modalTipe == 20) {  
            if (typeof row[0] !== "undefined") {
                $('#no_dl').val($.trim(row[0]));
                $('#input-npk-id').val($.trim(row[1]));
                $('#input-npk-name').val($.trim(row[2]));
                $('#input-npkatasan-id').val($.trim(row[3]));
                $('#input-npkatasan-name').val($.trim(row[4]));
                $('#input-tanggal-mulai').val($.trim(row[5]));
                $('#input-tanggal-akhir').val($.trim(row[6])).change();
                $('#input-tujuan').val($.trim(row[7]));
                $('#input-npk1').val($.trim(row[8]));
                $('#nama_npk1').val($.trim(row[9]));
                $('#global-modal').modal('hide');
            }
        }else if (modalTipe == 21) {
            var index = $("#temp-id-perkiraan").val();
            $('#input-account'+index).val($.trim(row[0])).change();
            $('#input-desc'+index).val($.trim(row[1])).change();
            $('#input-sts'+index).val($.trim(row[2])).change();
            $('#global-modal').modal('hide');
            loadDelimiter();
        }else if (modalTipe == 22) {
            var index = $("#temp-id").val();
            $('#kode_pt'+index).val($.trim(row[0])).change();
            $('#global-modal').modal('hide');
            loadDelimiter();
        }else if (modalTipe == 24) {
            var index = $("#temp-id").val();
            $('#input-jenis-pekerjaan').val($.trim(row[0])).change();
             $('#input-akt-id').val("").change();
            $('#input-akt-name').val("").change();
            $('#global-modal').modal('hide');
            loadDelimiter();
        }else if (modalTipe == 26) {
            var index = $("#temp-id").val();
            $('#input-akt-id').val($.trim(row[0])).change();
            $('#input-akt-name').val($.trim(row[1])).change();
            $('#global-modal').modal('hide');
            loadDelimiter();
        }else if (modalTipe == 27) {  
            if (typeof row[0] !== "undefined") {
                $('#input-npk5').val($.trim(row[0]));
                $('#nama_npk5').val($.trim(row[1]));
                $('#bagian_npk').html($.trim(row[2]));
                $('#global-modal').modal('hide');
            }
        }
    });
});


