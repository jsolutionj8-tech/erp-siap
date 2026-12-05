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
    //popup barcode
    $("#btn-perkiraan,#input-perkiraan-id").click(function() {
       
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
                    $('#global-modal-label').text('Kode Perkiraan.');
                    $('#global-sel-id').html('');
                    $('#global-sel-id').append('<tbody>');
                    var html = "";

                    $.each(data.data, function(i,row){
                         if (row.level == '1') {                            
                            $('#global-sel-id').append("<tr><td>"+row.kode_perkiraan+"</td><td >"+row.nama_perkiraan+"</td></tr>");
                         }else if (row.level == '2') {
                            $('#global-sel-id').append("<tr><td>"+row.kode_perkiraan+"</td><td style='padding-left:45px;'>"+row.nama_perkiraan+"</td></tr>");
                         } else if (row.level == '3') {
                            $('#global-sel-id').append("<tr><td>"+row.kode_perkiraan+"</td><td style='padding-left:65px;'>"+row.nama_perkiraan+"</td></tr>");
                         } else if (row.level == '4') {
                            $('#global-sel-id').append("<tr><td>"+row.kode_perkiraan+"</td><td style='padding-left:85px;'>"+row.nama_perkiraan+"</td></tr>");
                         } else if (row.level == '5') {
                            $('#global-sel-id').append("<tr><td>"+row.kode_perkiraan+"</td><td style='padding-left:105px;'>"+row.nama_perkiraan+"</td></tr>");
                         }                      
                       //$('#global-sel-id').append('<tr><td>'+$.trim(row.kode_perkiraan)+'</td><td>'+row.nama_perkiraan+'</td></tr>');
                    });
                    $('#global-sel-id').append(html);
                    $('#global-sel-id').append('</tbody>');
                    $('#global-modal').modal('show');
                    modalTipe = '1';  
                }
            }
        }); 
    });

    $("#btn-tahun,#input-tahun").click(function() {
        showAllrow("global-sel-id");
            
        var type = $(this).attr("attr-type");
        if (typeof type !== "undefined" || type == 'adj') {
            var periode_tahun = $("#input-year-id").val();
            var loop_tahun_awal = 2015;
            var loop_tahun_akhir = parseFloat(periode_tahun) - parseFloat(loop_tahun_awal);

        }else{
            var loop_tahun_awal = 2015;
            var loop_tahun_akhir = 100
        }
        $('#global-modal-label').text('Kode Perkiraan.');
        $('#global-sel-id').html('');
        $('#global-sel-id').append('<tbody>');
        var html = "";

        for (var i = 1; i <= loop_tahun_akhir; i++) {  
            $('#global-sel-id').append('<tr><td>'+loop_tahun_awal+'</td></tr>');
            loop_tahun_awal++;
        };
           
     
        $('#global-sel-id').append(html);
        $('#global-sel-id').append('</tbody>');
        $('#global-modal').modal('show');
        modalTipe = '2';  
          
    });

    $("#btn-bulan,#input-bulan").click(function() {
        showAllrow("global-sel-id");
       
        $('#global-modal-label').text('List Bulan.');
        $('#global-sel-id').html('');
        $('#global-sel-id').append('<tbody>');
        var html = "";
        
        $('#global-sel-id').append('<tr><td>01</td><td>Januari</td></tr>');
        $('#global-sel-id').append('<tr><td>02</td><td>Februari</td></tr>');
        $('#global-sel-id').append('<tr><td>03</td><td>Maret</td></tr>');
        $('#global-sel-id').append('<tr><td>04</td><td>April</td></tr>');
        $('#global-sel-id').append('<tr><td>05</td><td>Mei</td></tr>');
        $('#global-sel-id').append('<tr><td>06</td><td>Juni</td></tr>');
        $('#global-sel-id').append('<tr><td>07</td><td>Juli</td></tr>');
        $('#global-sel-id').append('<tr><td>08</td><td>Agustus</td></tr>');
        $('#global-sel-id').append('<tr><td>09</td><td>September</td></tr>');
        $('#global-sel-id').append('<tr><td>10</td><td>Oktober</td></tr>');
        $('#global-sel-id').append('<tr><td>11</td><td>November</td></tr>');
        $('#global-sel-id').append('<tr><td>12</td><td>Desember</td></tr>');
           
     
        $('#global-sel-id').append(html);
        $('#global-sel-id').append('</tbody>');
        $('#global-modal').modal('show');
        modalTipe = '3';  
          
    });

    //popup barcode
    $("#btn-jenis,#input-jenis-id").click(function() {
       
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
                    $('#global-modal-label').text('Jenis Jurnal.');
                    $('#global-sel-id').html('');
                    $('#global-sel-id').append('<tbody>');
                    var html = "";

                    $.each(data.data, function(i,row){
                       $('#global-sel-id').append('<tr><td>'+$.trim(row.kode_transaksi)+'</td><td>'+row.keterangan+'</td></tr>');
                    });
                    $('#global-sel-id').append(html);
                    $('#global-sel-id').append('</tbody>');
                    $('#global-modal').modal('show');
                    modalTipe = '4';  
                }
            }
        }); 
    });
    //modal supplier detail
    $(document).on('click', 'input[id^="input-account"],button[id^="btn-account"]' ,function() {
        showAllrow("global-sel-id");
        $(".backdrop").css("display","block");
        $(".modals").css("display","block");
        var site_id = $('#input-site-id').val();
		var modul = $('#input-modul-id').val();
        var url = $("#urlPerkiraan").val();
		//var url = $('#urlListPerkiraan').val();
        if (typeof site_id === "undefined" || site_id.length == 0) {
            $(".backdrop").css("display","none");
             $(".modals").css("display","none");
           		jAlert('Kode PT Kosong..','warning');
				return false;       
        }
		else if(modul =="")
			{
				
				jAlert('Modul tidak boleh kosong..','warning');
                $(".backdrop").css("display","none");
                $(".modals").css("display","none");
				return false;
			}
			else
			{
			
        var param  = $.param({'kode_pt' : site_id, 'modul' : modul});
		$("#temp-id-perkiraan").val($(this).closest("tr").attr('id'));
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
                    $('#global-modal-label').text('Kode Perkiraan');
                    $('#global-sel-id').html('');
                    $('#global-sel-id').append('<tbody>');
                    var html = "";

                    $.each(data.data, function(i,row){     
                            if(row.level == 0 || row.level == 1 || row.level == 2){
                              $('#global-sel-id').append('<tr><td style="background-color:#dff0d8; cursor:not-allowed;">'+row.kode_perkiraan+'</td><td style="background-color:#dff0d8; cursor:not-allowed;">'+$.trim(row.nama_perkiraan)+'</td><td style="display:none;">'+$.trim(row.status)+'</td><td style="display:none;">'+$.trim(row.level)+'</td></tr>');
                           }

                           if(row.level == 3){
                               $('#global-sel-id').append('<tr><td style="padding-left:45px;background-color:#dff0d8; cursor:not-allowed;">'+row.kode_perkiraan+'</td><td style="background-color:#dff0d8; cursor:not-allowed;">'+$.trim(row.nama_perkiraan)+'</td><td style="display:none;">'+$.trim(row.status)+'</td><td style="display:none;">'+$.trim(row.level)+'</td></tr>');
                           }

                           if(row.level == 4){
                              $('#global-sel-id').append('<tr><td style="padding-left:65px;background-color:#dff0d8; cursor:not-allowed;">'+row.kode_perkiraan+'</td><td style="background-color:#dff0d8; cursor:not-allowed;">'+$.trim(row.nama_perkiraan)+'</td><td style="display:none;">'+$.trim(row.status)+'</td><td style="display:none;">'+$.trim(row.level)+'</td></tr>');
                           }

                           if(row.level == 5){
                               $('#global-sel-id').append('<tr><td style="padding-left:85px;">'+row.kode_perkiraan+'</td><td>'+$.trim(row.nama_perkiraan)+'</td><td style="display:none;">'+$.trim(row.status)+'</td><td style="display:none;">'+$.trim(row.level)+'</td></tr>');
                           }                  
                        
                    });
                    $('#global-sel-id').append(html);
                    $('#global-sel-id').append('</tbody>');
                    $('#global-modal').modal('show');
                    modalTipe = '5';  
                }else{
                    alert('Site tidak memiliki kode perkiraan!');
                }
                $(".backdrop").css("display","none");
                $(".modals").css("display","none");
            }
        }); 
			}
    });

 $(document).on('click', 'input[id^="input-kode-aktv"],button[id^="btn-kode-aktv"]' ,function() {
        showAllrow("global-sel-id");
        var idIndex= $(this).closest("tr").index();
        $(".backdrop").css("display","block");
        $(".modals").css("display","block");
        var site_id = $('#input-site-id').val();
        var perkiraan = $('#input-account'+idIndex).val();
        var url = $("#urlAktivitas").val();
        if (typeof site_id === "undefined" || site_id.length == 0) {
            $(".backdrop").css("display","none");
             $(".modals").css("display","none");
            jAlert('Site belum diisi!','Warning');
            return false;
             
        }
        if (typeof perkiraan === "undefined" || perkiraan.length == 0) {
            $(".backdrop").css("display","none");
             $(".modals").css("display","none");
            jAlert('Kode perkiraan belum diisi!','Warning');
            return false;
             
        }
        var param  = "kode_pt="+site_id+"&level=5&kode_perkiraan="+perkiraan;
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
                    $('#global-modal-label').text('Kode Aktivitas');
                    $('#global-sel-id').html('');
                    $('#global-sel-id').append('<tbody>');
                    var html = "";

                    $.each(data.data, function(i,row){                     
                        $('#global-sel-id').append('<tr><td>'+row.kode_activity+'</td><td>'+$.trim(row.nama_akumulasi)+' - '+$.trim(row.nama_activity)+'</td></tr>');
                    });
                    $('#global-sel-id').append(html);
                    $('#global-sel-id').append('</tbody>');
                    $('#global-modal').modal('show');
                    modalTipe = '6';  
                }else{
                    alert('Site tidak memiliki kode aktivitas!');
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
                    modalTipe = '7';  
                }
            }
        }); 
    });

     $("#btn-modul,#input-modul-id").click(function() {
       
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
                       $('#global-sel-id').append('<tr><td>'+$.trim(row.kode_modul)+'</td><td>'+row.nama_modul+'</td></tr>');
                    });
                    $('#global-sel-id').append(html);
                    $('#global-sel-id').append('</tbody>');
                    $('#global-modal').modal('show');
                    modalTipe = '8';  
                }
            }
        }); 
    });

    $("#input-noref").click(function() {
        showAllrow("global-sel-id");
        var site_id = $('#input-site-id').val();
        var modul = $('#input-modul-id').val();
        var status = $('input[id^="optionStatus"]:checked').val();
        var is_jm = $(this).attr('jm');

        if (typeof site_id === "undefined" || site_id.length == 0) {
            alert('site kosong!');
            return false;
        }

        if (is_jm === "undefined") {
            if (typeof modul === "undefined" || modul.length == 0) {
                alert('modul kosong!');
                return false;
            }
        }

        if (modul == '01'){
            var url = $("#urlSpk").val();
        }else if ( modul == '02'){
            var url = $("#urlPembebasan").val();
        }else if ( modul == '03'){
            var url = $("#urlInventory").val();
        }else if ( modul == '04'){
            var url = $("#urlPayroll").val();
        }else if (modul == '05'){
            var url = $("#urlPerjadin1").val();
        }else if (modul == '06'){
            var url = $("#urlPerjadin2").val();
        }else if (modul == '07'){
            var url = $("#urlSpkRetensi").val();
        }else if (modul == '08'){
            var url = $("#urlSales").val();
        }else if (modul == '09'){
            var url = $("#urlPO").val();
        }else if (modul == '10'){
            var url = $("#urlDpSpk").val();
        }else if (modul == '11'){
            var url = $("#urlTimbangan").val();
        }else if (modul == '12'){
            var url = $("#urlDpSo").val();
        }else if (modul == '13'){
            var url = $("#urlAdv").val();
        }else if (modul == '14'){
            var url = $("#urlDekAdv").val();
        }else if (modul == '15'){
            var url = $("#urlBnsTHR").val();
        }else if (modul == '16'){
            var url = $("#urlPembTransp").val();
        }else if(modul =='17'){
            var url = $("#urlAdjharga").val();
        }else if(modul =='18'){
            var url = $("#urlDropDana").val();
        }
        else if ( modul == '99'){
            return false;
        }

        $.ajax({ // ajax call starts
            url: url + '/'+site_id+ '/approved/'+status, // JQuery loads serverside.php
            dataType: 'json', // Choosing a JSON datatype
            data: null,
            success: function(data) // Variable data contains the data we get from serverside
            { 
                var dor     =   new Array;
                var n = data.data.length;
                if (n != 0) {
                    $('#global-modal-label').text('List INV.');
                    $('#global-sel-id').html('');
                    $('#global-sel-id').append('<tbody>');
                    var html = "";
                    
                 
                    $.each(data.data, function(i,row){
                        var periode_pembayaran = '';
                        var display_periode= 'style="display:none;"';
                        if (modul == '01'){
                            var kode = row.no_bapp;
                            var ket = row.lokasi_pekerjaan;
                            var kepada = row.nama_kontraktor;
                            var total = row.nilai_total - row.uang_muka;
                            var dept =row.kode_department;
                            var nama_dept =row.nama_dept;
                            var persen_retensi =row.persen_retensi;
                            var lama_retensi =row.lama_retensi;
                            var tgl_kontrak =row.tgl_kontrak;
                            var kode_suplier="";
                        }else if ( modul == '02'){
                            var kode = row.no_persil;
                            var ket = "Pembebasan Lahan,  No persil: "+row.no_persil;
                            var kepada = '';
                            var total = row.total;
                            var dept='1';
                            var nama_dept ="TANAMAN";
                            var persen_retensi ="0";
                            var lama_retensi ="0";
                            var tgl_kontrak ="";
                            var kode_suplier="";
                        }else if ( modul == '03'){
                            var kode = row.no_ttg;
                            var ket = row.keterangan;
                            var kepada = row.nama_suplier;
                            var total = row.total_harga;
                            var dept = row.dept;
                            var nama_dept =row.nama_dept;
                            var persen_retensi ="0";
                            var lama_retensi ="0";
                            var tgl_kontrak ="";
                            var kode_suplier="";
                        }else if ( modul == '04'){
                            var kode = row.no_ba;
                            var ket = "";
                            var kepada = "";
                            var total = row.total;
                            var dept = "";
                            var nama_dept ="";
                            var persen_retensi ="0";
                            var lama_retensi ="0";
                            var tgl_kontrak ="";
                            var kode_suplier="";
                        }else if (modul == '05'){
                            var kode = row.no_dl;
                            var ket = row.ket_tujuan;
                            var kepada = row.nama_karyawan;
                            var total = row.total_plan;
                            var dept ="";
                            var nama_dept ="";
                            var persen_retensi ="0";
                            var lama_retensi ="0";
                            var tgl_kontrak ="";
                            var kode_suplier="";
                        }else if (modul == '06'){
                            var kode = row.no_deklarasi;
                            var ket = row.ket_tujuan;
                            var kepada = row.nama_karyawan;
                            var total = row.total_sisa;
                            var dept ="";
                            var nama_dept ="";
                            var persen_retensi ="0";
                            var lama_retensi ="0";
                            var tgl_kontrak ="";
                            var kode_suplier="";
                        }else if (modul == '07'){
                            var kode = row.no_kontrak;
                            var ket = row.lokasi_pekerjaan;
                            var kepada = row.nama_kontraktor;
                            var total = row.nilai_total_retensi;
                            var dept =row.kode_department;
                            var nama_dept =row.nama_dept;
                            var persen_retensi =row.persen_retensi;
                            var lama_retensi =row.lama_retensi;
                            var tgl_kontrak =row.tgl_kontrak;
                            var kode_suplier="";
                        }else if (modul == '08'){
                            var kode = row.no_inv;
                            var ket = row.keterangan;
                            var kepada = '';
                            var total = row.sisa_pembayaran;
                            var dept =row.dept;
                            var nama_dept =row.nama_dept;
                            var persen_retensi ='0';
                            var lama_retensi ='0';
                            var tgl_kontrak ='';
                            var kode_suplier="";
                        }else if (modul == '09'){
                            var kode = row.no_po;
                            var ket = 'Uang Muka PO '+row.no_po;
                            var kepada = row.nama_suplier;
                            var total = row.uang_muka;
                            var dept ='';
                            var nama_dept ='';
                            var persen_retensi ='0';
                            var lama_retensi ='0';
                            var tgl_kontrak ='';
                            var kode_suplier="";
                        }else if (modul == '10'){
                            var kode = row.no_kontrak;
                            var ket = 'Uang Muka SPK '+row.no_kontrak;
                            var kepada = row.nama_kontraktor;
                            var total = row.uang_muka   ;
                            var dept =row.kode_department;
                            var nama_dept =row.nama_dept;
                            var persen_retensi ='0';
                            var lama_retensi ='0';
                            var tgl_kontrak ='';
                            var kode_suplier="";
                        }else if (modul == '11'){
                            var kode = row.no_inv;
                            var ket = row.keterangan;
                            var kepada = row.nama_suplier;
                            var total = parseFloat(row.grand_total)   ;
                            total = total.toFixed(2);
                            var dept = '4';
                            var nama_dept ='PABRIK';
                            var persen_retensi ='0';
                            var lama_retensi ='0';
                            var tgl_kontrak ='';
                            var kode_suplier=row.kode_suplier
                            var periode_pembayaran = row.tgl_awal+"-"+row.tgl_akhir;
                            var display_periode = "";
                        }else if (modul == '12'){
                            var kode = row.no_inv;
                            var ket = row.keterangan;
                            var kepada = '';
                            var total = parseFloat(row.total_bayar);
                            total = total.toFixed(2);
                            var dept = '';
                            var nama_dept ='';
                            var persen_retensi ='0';
                            var lama_retensi ='0';
                            var tgl_kontrak ='';
                            var kode_suplier='-'
                            var periode_pembayaran = '-';
           
                        }else if (modul == '13'){
                            var kode = row.no_transaksi;
                            var ket = row.keterangan;
                            var kepada = '';
                            var total = parseFloat(row.total);
                            total = total.toFixed(2);
                            var dept = '';
                            var nama_dept ='';
                            var persen_retensi ='0';
                            var lama_retensi ='0';
                            var tgl_kontrak ='';
                            var kode_suplier='-'
                            var periode_pembayaran = '-';
           
                        }else if (modul == '14'){
                            var kode = row.no_transaksi;
                            var ket = row.keterangan;
                            var kepada = row.nama_pemohon;
                            var total = parseFloat(row.selisih);
                            total = total.toFixed(2);
                            var dept = '3';
                            var nama_dept ='UMUM';
                            var persen_retensi ='0';
                            var lama_retensi ='0';
                            var tgl_kontrak ='';
                            var kode_suplier='-'
                            var periode_pembayaran = '-';
           
                        }else if (modul == '15'){
                            var kode = row.no_bonus;
                            var ket = row.keterangan;
                            var kepada = '-';
                            var total = parseFloat(row.total);
                            total = total.toFixed(2);
                            var dept = '3';
                            var nama_dept ='UMUM';
                            var persen_retensi ='0';
                            var lama_retensi ='0';
                            var tgl_kontrak ='';
                            var kode_suplier='-'
                            var periode_pembayaran = '-';
           
                        }else if (modul == '16'){
                            var kode = row.no_transaksi;
                            var ket = row.keterangan;
                            var kepada = row.nama_pemohon;
                            var total = parseFloat(row.total);
                            total = total.toFixed(2);
                            var dept = '3';
                            var nama_dept ='UMUM';
                            var persen_retensi ='0';
                            var lama_retensi ='0';
                            var tgl_kontrak ='';
                            var kode_suplier=row.kode_transportir;
                            var periode_pembayaran = '-';
                        
                        }else if(modul =='17'){
                           var kode = row.noadjust;
                            var ket = row.keterangan;
                            var kepada = row.nama_suplier;
                            var total = parseFloat(row.grand_total);
                            total = total.toFixed(2);
                            var dept = '3';
                            var nama_dept ='UMUM';
                            var persen_retensi ='0';
                            var lama_retensi ='0';
                            var tgl_kontrak ='';
                            var kode_suplier=row.kode_suplier;
                            var periode_pembayaran = row.tgl_awal+"-"+row.tgl_akhir;
                            var display_periode = "";

                        }else if(modul =='18'){
                            var kode = row.no_transaksi;
                            var ket = '';
                            var kepada = '';
                            var total = parseFloat(row.tot_biaya_setuju);
                            total = total.toFixed(2);
                            var dept = '3';
                            var nama_dept ='UMUM';
                            var persen_retensi ='0';
                            var lama_retensi ='0';
                            var tgl_kontrak ='';
                            var kode_suplier='-';
                            var periode_pembayaran = '-';
                        }

                        else if ( modul == '99'){
                            var kode = "";
                            var ket = "";
                            var kepada = "";
                            var total = "";
                            var dept ="";
                            var nama_dept ="";
                            var persen_retensi ="0";
                            var lama_retensi ="0";
                            var tgl_kontrak ="";
                            var kode_suplier="";

                        }
                        $('#global-sel-id').append('<tr><td>'+$.trim(kode)+'</td><td style="display:none;">'+$.trim(ket)+'</td><td>'+$.trim(kepada)+'</td><td>'+number_format(total,"2",",",".")+'</td><td style="display:none;">'+$.trim(dept)+'</td><td style="display:none;">'+$.trim(nama_dept)+'</td><td style="display:none;">'+$.trim(persen_retensi)+'</td><td style="display:none;">'+$.trim(lama_retensi)+'</td><td style="display:none;">'+$.trim(tgl_kontrak)+'</td><td style="display:none;">'+$.trim(kode_suplier)+'</td><td '+display_periode+'>'+$.trim(periode_pembayaran)+'</td></tr>');
                    });
                    $('#global-sel-id').append(html);
                    $('#global-sel-id').append('</tbody>');
                    $('#global-modal').modal('show');
                    modalTipe = '9';  
                }else{
                    alert('No Transaksi Masih Kosong!');
                }
            }
        }); 
    });

    $(document).on('click', 'input[id^="input-lokasi"],button[id^="btn-lokasi"]' ,function() {
        showAllrow("global-sel-id");
   
        $(".backdrop").css("display","block");
        $(".modals").css("display","block");
        var site_id = $('#input-site-id').val();
        var url = $("#urlBlok").val();
        if (typeof site_id === "undefined" || site_id.length == 0) {
            $(".backdrop").css("display","none");
             $(".modals").css("display","none");
            alert('Site belum diisi!');
            return false;
             
        }

        $("#temp-id-lokasi").val($(this).closest("tr").index());
        $.ajax({ // ajax call starts
            url: url+'/'+site_id, // JQuery loads serverside.php
            dataType: 'json', // Choosing a JSON datatype
            data: null,
            success: function(data) // Variable data contains the data we get from serverside
            { 
                var dor     =   new Array;
                var n = data.data.length;
                if (n != 0) {
                    $('#global-modal-label').text('Kode Blok');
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
                     
                        $('#global-sel-id').append('<tr><td>'+row.kode_blok+'</td><td>'+row.bulan_tanam+'/'+row.tahun_tanam+'</td><td>'+tm+'</td><td style="display:none;">'+row.bulan_tanam+'</td><td style="display:none;">'+row.tahun_tanam+'</td><td style="display:none;">'+row.periode_panen+'</td></tr>');
                    });
                    $('#global-sel-id').append(html);
                    $('#global-sel-id').append('</tbody>');
                    $('#global-modal').modal('show');
                    modalTipe = '10';  
                }else{
                    alert('Site tidak memiliki Master Blok!');
                }
                $(".backdrop").css("display","none");
                $(".modals").css("display","none");
            }
        }); 
    }); 

 $("#btn-template,#input-template-id").click(function() {
       var site_id = $('#input-site-id').val();
   
        if (typeof site_id === "undefined" || site_id.length == 0) {
            alert('Site belum diisi!');
            return false;
             
        }
        showAllrow("global-sel-id");
        param = "kode_pt="+site_id;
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
                    $('#global-modal-label').text('Template Jurnal.');
                    $('#global-sel-id').html('');
                    $('#global-sel-id').append('<tbody>');
                    var html = "";

                    $.each(data.data, function(i,row){
                       $('#global-sel-id').append('<tr><td>'+$.trim(row.kode_template)+'</td><td>'+row.nama_template+'</td></tr>');
                    });
                    $('#global-sel-id').append(html);
                    $('#global-sel-id').append('</tbody>');
                    $('#global-modal').modal('show');
                    modalTipe = '11';  
                }
            }
        }); 
    });

    $("#btn-refjurnal,#input-refjurnal-id").click(function() {
        var site_id = $('#input-site-id').val();
        showAllrow("global-sel-id");
        if (typeof site_id === "undefined" || site_id.length == 0) {
            alert('Site belum diisi!');
            return false;
             
        }
        param = "kode_pt="+site_id;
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
                    $('#global-modal-label').text('Jurnal Memorial.');
                    $('#global-sel-id').html('');
                    $('#global-sel-id').append('<tbody>');
                    var html = "";

                    $.each(data.data, function(i,row){
                       $('#global-sel-id').append('<tr><td>'+$.trim(row.no_jurnal)+'</td></tr>');
                    });
                    $('#global-sel-id').append(html);
                    $('#global-sel-id').append('</tbody>');
                    $('#global-modal').modal('show');
                    modalTipe = '12';  
                }
            }
        }); 
    });
    $("#btn-pp").click(function() {
        var site_id = $('#input-site-id').val();
        showAllrow("global-sel-id");
        if (typeof site_id === "undefined" || site_id.length == 0) {
            alert('Site belum diisi!');
            return false;
             
        }
        param = "kode_pt="+site_id;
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
                    $('#global-modal-label').text('List PP.');
                    $('#global-sel-id').html('');
                    $('#global-sel-id').append('<tbody>');
                    var html = "";

                    $.each(data.data, function(i,row){
                       $('#global-sel-id').append('<tr><td>'+$.trim(row.no_transaksi)+'</td></tr>');
                    });
                    $('#global-sel-id').append(html);
                    $('#global-sel-id').append('</tbody>');
                    $('#global-modal').modal('show');
                    modalTipe = '13';  
                }
            }
        }); 
    });
    $("#btn-pp2").click(function() {
        var site_id = $('#input-site-id').val();
        showAllrow("global-sel-id");
        if (typeof site_id === "undefined" || site_id.length == 0) {
            alert('Site belum diisi!');
            return false;
             
        }
        param = "kode_pt="+site_id;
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
                    $('#global-modal-label').text('List PP.');
                    $('#global-sel-id').html('');
                    $('#global-sel-id').append('<tbody>');
                    var html = "";

                    $.each(data.data, function(i,row){
                       $('#global-sel-id').append('<tr><td>'+$.trim(row.no_transaksi)+'</td></tr>');
                    });
                    $('#global-sel-id').append(html);
                    $('#global-sel-id').append('</tbody>');
                    $('#global-modal').modal('show');
                    modalTipe = '14';  
                }
            }
        }); 
    });
  $("#btn-lokasi").click(function() {
        var site_id = $('#input-site-id').val();
        showAllrow("global-sel-id");

        param = "kode_pt="+site_id;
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
                    $('#global-modal-label').text('List lokasi.');
                    $('#global-sel-id').html('');
                    $('#global-sel-id').append('<tbody>');
                    var html = "";

                    $.each(data.data, function(i,row){
                       $('#global-sel-id').append('<tr><td>'+$.trim(row.lokasi)+'</td><td>'+$.trim(row.keterangan)+'</td></tr>');
                    });
                    $('#global-sel-id').append(html);
                    $('#global-sel-id').append('</tbody>');
                    $('#global-modal').modal('show');
                    modalTipe = '15';  
                }
            }
        }); 
    });
 $("#btn-activity").click(function() {
        var site_id = $('#input-site-id').val();
        var perkiraan = $('#input-perkiraan-id').val();
        showAllrow("global-sel-id");

        param = "kode_pt="+site_id+"&perkiraan="+perkiraan;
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
                    $('#global-modal-label').text('List Activity.');
                    $('#global-sel-id').html('');
                    $('#global-sel-id').append('<tbody>');
                    var html = "";

                    $.each(data.data, function(i,row){

                         if (row.level == '1') {                            
                            $('#global-sel-id').append("<tr><td>"+row.kode_activity+"</td><td >"+row.nama_activity+"</td></tr>");
                         }else if (row.level == '2') {
                            $('#global-sel-id').append("<tr><td>"+row.kode_activity+"</td><td style='padding-left:45px;'>"+row.nama_activity+"</td></tr>");
                         } else if (row.level == '3') {
                            $('#global-sel-id').append("<tr><td>"+row.kode_activity+"</td><td style='padding-left:65px;'>"+row.nama_activity+"</td></tr>");
                         } else if (row.level == '4') {
                            $('#global-sel-id').append("<tr><td>"+row.kode_activity+"</td><td style='padding-left:85px;'>"+row.nama_activity+"</td></tr>");
                         } else if (row.level == '5') {
                            $('#global-sel-id').append("<tr><td>"+row.kode_activity+"</td><td style='padding-left:105px;'>"+row.nama_activity+"</td></tr>");
                         }  
                    });
                    $('#global-sel-id').append(html);
                    $('#global-sel-id').append('</tbody>');
                    $('#global-modal').modal('show');
                    modalTipe = '16';  
                }
            }
        }); 
    });
  $("#btn-refjurnal2,#input-refjurnal-id2").click(function() {
        var site_id = $('#input-site-id').val();
        showAllrow("global-sel-id");
        if (typeof site_id === "undefined" || site_id.length == 0) {
            alert('Site belum diisi!');
            return false;
             
        }
        param = "kode_pt="+site_id;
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
                    $('#global-modal-label').text('Jurnal Memorial.');
                    $('#global-sel-id').html('');
                    $('#global-sel-id').append('<tbody>');
                    var html = "";

                    $.each(data.data, function(i,row){
                       $('#global-sel-id').append('<tr><td>'+$.trim(row.no_jurnal)+'</td></tr>');
                    });
                    $('#global-sel-id').append(html);
                    $('#global-sel-id').append('</tbody>');
                    $('#global-modal').modal('show');
                    modalTipe = '17';  
                }
            }
        }); 
    });
 $("#btn-posting,#input-posting").click(function() {
        var site_id = $('#input-site-id').val();
        showAllrow("global-sel-id");

        param = "kode_pt="+site_id;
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
                    $('#global-modal-label').text('ID Posting.');
                    $('#global-sel-id').html('');
                    $('#global-sel-id').append('<tbody>');
                    var html = "";

                    $.each(data.data, function(i,row){
                       $('#global-sel-id').append('<tr><td>'+$.trim(row.id_posting)+'</td><td>'+$.trim(row.nama)+'</td></tr>');
                    });
                    $('#global-sel-id').append(html);
                    $('#global-sel-id').append('</tbody>');
                    $('#global-modal').modal('show');
                    modalTipe = '18';  
                }
            }
        }); 
    });
    $("#btn-bulan2,#input-bulan2").click(function() {
        showAllrow("global-sel-id");
       
        $('#global-modal-label').text('List Bulan.');
        $('#global-sel-id').html('');
        $('#global-sel-id').append('<tbody>');
        var html = "";
        
        $('#global-sel-id').append('<tr><td>01</td><td>Januari</td></tr>');
        $('#global-sel-id').append('<tr><td>02</td><td>Februari</td></tr>');
        $('#global-sel-id').append('<tr><td>03</td><td>Maret</td></tr>');
        $('#global-sel-id').append('<tr><td>04</td><td>April</td></tr>');
        $('#global-sel-id').append('<tr><td>05</td><td>Mei</td></tr>');
        $('#global-sel-id').append('<tr><td>06</td><td>Juni</td></tr>');
        $('#global-sel-id').append('<tr><td>07</td><td>Juli</td></tr>');
        $('#global-sel-id').append('<tr><td>08</td><td>Agustus</td></tr>');
        $('#global-sel-id').append('<tr><td>09</td><td>September</td></tr>');
        $('#global-sel-id').append('<tr><td>10</td><td>Oktober</td></tr>');
        $('#global-sel-id').append('<tr><td>11</td><td>November</td></tr>');
        $('#global-sel-id').append('<tr><td>12</td><td>Desember</td></tr>');
           
     
        $('#global-sel-id').append(html);
        $('#global-sel-id').append('</tbody>');
        $('#global-modal').modal('show');
        modalTipe = '19';  
          
    });

     $("#btn-level").click(function() {
        showAllrow("global-sel-id");
       
        $('#global-modal-label').text('List Level.');
        $('#global-sel-id').html('');
        $('#global-sel-id').append('<tbody>');
        var html = "";
        
        $('#global-sel-id').append('<tr><td>1</td></tr>');
        $('#global-sel-id').append('<tr><td>2</td></tr>');
        $('#global-sel-id').append('<tr><td>3</td></tr>');
        $('#global-sel-id').append('<tr><td>4</td><</tr>');
        $('#global-sel-id').append('<tr><td>5</td></tr>');     
        $('#global-sel-id').append(html);
        $('#global-sel-id').append('</tbody>');
        $('#global-modal').modal('show');
        modalTipe = '20';  
          
    });
     $("#btn-perkiraan2,#input-perkiraan-id2").click(function() {
       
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
                    $('#global-modal-label').text('Kode Perkiraan.');
                    $('#global-sel-id').html('');
                    $('#global-sel-id').append('<tbody>');
                    var html = "";

                    $.each(data.data, function(i,row){
                         if (row.level == '1') {                            
                            $('#global-sel-id').append("<tr><td>"+row.kode_perkiraan+"</td><td >"+row.nama_perkiraan+"</td></tr>");
                         }else if (row.level == '2') {
                            $('#global-sel-id').append("<tr><td>"+row.kode_perkiraan+"</td><td style='padding-left:45px;'>"+row.nama_perkiraan+"</td></tr>");
                         } else if (row.level == '3') {
                            $('#global-sel-id').append("<tr><td>"+row.kode_perkiraan+"</td><td style='padding-left:65px;'>"+row.nama_perkiraan+"</td></tr>");
                         } else if (row.level == '4') {
                            $('#global-sel-id').append("<tr><td>"+row.kode_perkiraan+"</td><td style='padding-left:85px;'>"+row.nama_perkiraan+"</td></tr>");
                         } else if (row.level == '5') {
                            $('#global-sel-id').append("<tr><td>"+row.kode_perkiraan+"</td><td style='padding-left:105px;'>"+row.nama_perkiraan+"</td></tr>");
                         }                      
                       //$('#global-sel-id').append('<tr><td>'+$.trim(row.kode_perkiraan)+'</td><td>'+row.nama_perkiraan+'</td></tr>');
                    });
                    $('#global-sel-id').append(html);
                    $('#global-sel-id').append('</tbody>');
                    $('#global-modal').modal('show');
                    modalTipe = '21';  
                }
            }
        }); 
    });

 $("#btn_posisi_tb").click(function() {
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
                    $('#global-modal-label').text('Periode Akuntansi.');
                    $('#global-sel-id').html('');
                    $('#global-sel-id').append('<tbody>');
                    var html = "";

                    $.each(data.data, function(i,row){
                       $('#global-sel-id').append('<tr><td>'+$.trim(row.bulan)+'</td><td>'+$.trim(row.tahun)+'</td><td>'+$.trim(row.kode_pt)+'</td></tr>');
                    });
                    $('#global-sel-id').append(html);
                    $('#global-sel-id').append('</tbody>');
                    $('#global-modal').modal('show');
                    modalTipe = '22';  
                }
            }
        }); 
    });
      $("#btn-tm").click(function() {
       
        showAllrow("global-sel-id");
        $('#global-modal-label').text('List TM.');
        $('#global-sel-id').html('');
        $('#global-sel-id').append('<tbody>');
        var html = "";
        for (var i = -2; i <= 25; i++) {
            if(i == '-2'){
                str = 'TBM 1';
            }else if(i == '-1'){
                str = 'TBM 2';
            }else if(i == '0'){
                str = 'TBM 3';
            }else{
                z = i -2;
                str = 'TM '+i;
            }
             $('#global-sel-id').append('<tr><td>'+$.trim(i)+'</td><td>'+$.trim(str)+'</td></tr>');
        };
        $('#global-sel-id').append(html);
        $('#global-sel-id').append('</tbody>');
        $('#global-modal').modal('show');
        modalTipe = '23';  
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
                    modalTipe = '24';  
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
                    modalTipe = '25';  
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
                    modalTipe = '26';  
                }
            }
        }); 
    });

    $(document).on('click', 'button[id^="btn-memorial-jm"]' ,function() {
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
        $("#temp-id-perkiraan").val($(this).closest("tr").attr('id'));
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
                    $('#global-modal-label').text('Kode Perkiraan');
                    $('#global-sel-id').html('');
                    $('#global-sel-id').append('<tbody>');
                    var html = "";

                    $.each(data.data, function(i,row){     
                            if(row.level == 0 || row.level == 1 || row.level == 2){
                              $('#global-sel-id').append('<tr><td style="background-color:#dff0d8; cursor:not-allowed;">'+row.kode_perkiraan+'</td><td style="background-color:#dff0d8; cursor:not-allowed;">'+$.trim(row.nama_perkiraan)+'</td><td style="display:none;">'+$.trim(row.status)+'</td><td style="display:none;">'+$.trim(row.level)+'</td></tr>');
                           }

                           if(row.level == 3){
                               $('#global-sel-id').append('<tr><td style="padding-left:45px;background-color:#dff0d8; cursor:not-allowed;">'+row.kode_perkiraan+'</td><td style="background-color:#dff0d8; cursor:not-allowed;">'+$.trim(row.nama_perkiraan)+'</td><td style="display:none;">'+$.trim(row.status)+'</td><td style="display:none;">'+$.trim(row.level)+'</td></tr>');
                           }

                           if(row.level == 4){
                              $('#global-sel-id').append('<tr><td style="padding-left:65px;background-color:#dff0d8; cursor:not-allowed;">'+row.kode_perkiraan+'</td><td style="background-color:#dff0d8; cursor:not-allowed;">'+$.trim(row.nama_perkiraan)+'</td><td style="display:none;">'+$.trim(row.status)+'</td><td style="display:none;">'+$.trim(row.level)+'</td></tr>');
                           }

                           if(row.level == 5){
                               $('#global-sel-id').append('<tr><td style="padding-left:85px;">'+row.kode_perkiraan+'</td><td>'+$.trim(row.nama_perkiraan)+'</td><td style="display:none;">'+$.trim(row.status)+'</td><td style="display:none;">'+$.trim(row.level)+'</td></tr>');
                           }                  
                        
                    });
                    $('#global-sel-id').append(html);
                    $('#global-sel-id').append('</tbody>');
                    $('#global-modal').modal('show');
                    modalTipe = '27';  
                }else{
                    alert('Site tidak memiliki kode perkiraan!');
                }
                $(".backdrop").css("display","none");
                $(".modals").css("display","none");
            }
        }); 
    });

 $(document).on('click', 'button[id^="btn-blok"]' ,function() {
        showAllrow("global-sel-id");
   
        $(".backdrop").css("display","block");
        $(".modals").css("display","block");
        var site_id = $('#input-site-id').val();
        var url = $("#urlBlok").val();
        if (typeof site_id === "undefined" || site_id.length == 0) {
            $(".backdrop").css("display","none");
             $(".modals").css("display","none");
            alert('Site belum diisi!');
            return false;
             
        }

        $.ajax({ // ajax call starts
            url: url+'/'+site_id, // JQuery loads serverside.php
            dataType: 'json', // Choosing a JSON datatype
            data: null,
            success: function(data) // Variable data contains the data we get from serverside
            { 
                var dor     =   new Array;
                var n = data.data.length;
                if (n != 0) {
                    $('#global-modal-label').text('Kode Blok');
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
                     
                        $('#global-sel-id').append('<tr><td>'+row.kode_blok+'</td></tr>');
                    });
                    $('#global-sel-id').append(html);
                    $('#global-sel-id').append('</tbody>');
                    $('#global-modal').modal('show');
                    modalTipe = '28';  
                }else{
                    alert('Site tidak memiliki Master Blok!');
                }
                $(".backdrop").css("display","none");
                $(".modals").css("display","none");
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
                $('#input-perkiraan-id').val($.trim(row[0])).change();
                $('#input-perkiraan-name').val($.trim(row[1])).change();
                $('#global-modal').modal('hide');
            }
        }else if (modalTipe == 2) {
            if (typeof row[0] !== "undefined") {
                $('#input-tahun').val($.trim(row[0])).change();
                $('#global-modal').modal('hide');
            }
        }else if (modalTipe == 3) {
            if (typeof row[0] !== "undefined") {
                $('#input-bulan').val($.trim(row[0])).change();
                $('#input-bulan-name').val($.trim(row[1])).change();
                $('#input-bulan2').val($.trim(row[0])).change();
                $('#input-bulan-name2').val($.trim(row[1])).change();
                $('#global-modal').modal('hide');
            }
        }
        else if (modalTipe ==4) {
            if (typeof row[0] !== "undefined") {
                $('#input-jenis-id').val($.trim(row[0])).change();
                $('#input-jenis-name').val($.trim(row[1])).change();
                $('#global-modal').modal('hide');
            }
        }else if (modalTipe == 5) {

            if($.trim(row[3]) == '5'){
                var index = $("#temp-id-perkiraan").val();
                var id = $.trim(row[0]);
                if (typeof row[0] !== "undefined") {
        

                var list = new Array();

                $("input[id^='input-account']").each(function() {
                    var param = $(this).val()+'#'+$(this).closest('tr').find("input[id^='lokasi']").val()+'#'+$(this).closest('tr').find("input[id^='tm']").val();
                    list.push(param);
                });

                var position = $('#input-lokasi'+index).val();
                var tm = $('#input-tm'+index).val();
                if(jQuery.inArray($.trim(row[0])+'#'+position+'#'+tm,list) != -1){
                    jAlert('Kode aktivitas dengan lokasi tersebut sudah dipilih!!!','Warning');
                    return false;
                }else{
                    $('#input-account'+index).val($.trim(row[0])).change();
                    $('#input-account'+index).focus();
                    $('#input-desc'+index).val($.trim(row[1])).change();
                    $('#input-sts'+index).val($.trim(row[2])).change();
                    
                }
                    loadDelimiter();
                    $('#global-modal').modal('hide');
                }
            }
        }else if (modalTipe == 6) {
            var index = $("#temp-id-aktivitas").val();
            if (typeof row[0] !== "undefined") {
                $('#input-kode-aktv'+index).val($.trim(row[0])).change();
                $('#input-kode-aktv'+index).focus();
                $('#global-modal').modal('hide');
            }
        }else if (modalTipe == 7) {
            if (typeof row[0] !== "undefined") {
                $('#input-dept-id').val($.trim(row[0])).change();
                $('#input-dept-name').val($.trim(row[1])).change();
                $('#global-modal').modal('hide');
            }
        }else if (modalTipe == 8) {
            if (typeof row[0] !== "undefined") {
                $('#input-modul-id').val($.trim(row[0])).change();
                $('#input-modul-name').val($.trim(row[1])).change();       
                $('#input-noref').val("");
                $('#btn-proses').attr('disabled','disabled');
                $('#global-modal').modal('hide');
                if($.trim(row[0]) == '99'){
                    $("#input-noref").removeAttr("readonly");
                }else{
                    $("#input-noref").attr("readonly","readonly");
                } 
            }
        }else if (modalTipe == 9) {
    
            if (typeof row[0] !== "undefined") {
                
                $('#input-kepada1').val($.trim(row[2])).change();
                $('#input-kepada2').val($.trim(row[2])).change();
                $('#input-keterangan').val($.trim(row[1])).change();
                $('#input-total').val($.trim(row[3])).change();
                $('#input-dept-id').val($.trim(row[4])).change();
                $('#input-dept-name').val($.trim(row[5])).change();
                $('#persen_retensi').val($.trim(row[6])).change();
                $('#lama_retensi').val($.trim(row[7])).change();
                $('#tgl_kontrak').val($.trim(row[8])).change();
                $('#kode_suplier').val($.trim(row[9])).change();
                $('#input-noref').val($.trim(row[0])).change();

                harga = row[3];
                total = harga.replace(/\./g,'');
                var terbilang = '('+$.trim(to_text(total))+' Rupiah)';
                $('#input-terbilang-id').val(terbilang);
                $('#btn-proses').removeAttr('disabled');
                $('#global-modal').modal('hide');
            }
        }else if (modalTipe == 10) {
            
            if($.trim(row[2]) =='' || $.trim(row[2])=='-' || $.trim(row[2])=='null'){
                jAlert("Kode blok belum diproses potensi panen pada aplikasi GRL, Proses potensi terlebih dahulu","Warning");
            }else{
                var index = $("#temp-id-lokasi").val();
                if (typeof row[0] !== "undefined") {
                    $('#input-lokasi'+index).val($.trim(row[0]));
                     $('#input-tm'+index).val($.trim(row[2]));
                     $('#bulan_tanam'+index).val($.trim(row[3]));
                     $('#tahun_tanam'+index).val($.trim(row[4]));
                     $('#periode_panen'+index).val($.trim(row[5]));
                    $('#global-modal').modal('hide');
                }
            }
        }else if (modalTipe == 11) {
            if (typeof row[0] !== "undefined") {
                $('#input-template-id').val($.trim(row[0])).change();
                $('#global-modal').modal('hide');
            }
        }else if (modalTipe == 12) {
            if (typeof row[0] !== "undefined") {
                $('#input-refjurnal-id').val($.trim(row[0])).change();
                $('#global-modal').modal('hide');
            }
        }else if (modalTipe == 13) {
            if (typeof row[0] !== "undefined") {
                $('#input-pp-id').val($.trim(row[0])).change();
                $('#global-modal').modal('hide');
            }
        }else if (modalTipe == 14) {
            if (typeof row[0] !== "undefined") {
                $('#input-pp-id2').val($.trim(row[0])).change();
                $('#global-modal').modal('hide');
            }
        }
        else if (modalTipe == 15) {
            if (typeof row[0] !== "undefined") {
                $('#input-lokasi-id').val($.trim(row[0])).change();
                $('#input-lokasi-name').val($.trim(row[1])).change();
                $('#global-modal').modal('hide');
            }
        }else if (modalTipe == 16) {
            if (typeof row[0] !== "undefined") {
                $('#input-activity-id').val($.trim(row[0])).change();
                $('#input-activity-name').val($.trim(row[1])).change();
                $('#global-modal').modal('hide');
            }
        }else if (modalTipe == 17) {
            if (typeof row[0] !== "undefined") {
                $('#input-refjurnal-id2').val($.trim(row[0])).change();
                $('#global-modal').modal('hide');
            }
        }else if (modalTipe == 18) {
            if (typeof row[0] !== "undefined") {
                $('#input-posting').val($.trim(row[0])).change();
                $('#global-modal').modal('hide');
            }
        }else if (modalTipe == 19) {
            if (typeof row[0] !== "undefined") {
                $('#input-bulan2').val($.trim(row[0])).change();
                $('#input-bulan-name2').val($.trim(row[1])).change();
                $('#global-modal').modal('hide');
            }
        }else if (modalTipe == 20) {
            if (typeof row[0] !== "undefined") {
                $('#input-level').val($.trim(row[0])).change();
                $('#global-modal').modal('hide');
            }
        }else if (modalTipe == 21) {
            if (typeof row[0] !== "undefined") {
                $('#input-perkiraan-id2').val($.trim(row[0])).change();
                $('#input-perkiraan-name2').val($.trim(row[1])).change();
                $('#global-modal').modal('hide');
            }
        }else if (modalTipe == 23) {
            if (typeof row[0] !== "undefined") {
                $('#tm').val($.trim(row[0])).change();
                $('#nama_tm').val($.trim(row[1])).change();
                $('#global-modal').modal('hide');
            }
        }else if (modalTipe == 24) {  
            if (typeof row[0] !== "undefined") {
                $('#input-npk1').val($.trim(row[0]));
                $('#nama_npk1').val($.trim(row[1]));
                $('#bagian_npk1').html($.trim(row[2]));
                $('#global-modal').modal('hide');
            }
        }else if (modalTipe == 25) {  
            if (typeof row[0] !== "undefined") {
                $('#input-npk2').val($.trim(row[0]));
                $('#nama_npk2').val($.trim(row[1]));
                $('#bagian_npk2').html($.trim(row[2]));
                $('#global-modal').modal('hide');
            }
        }else if (modalTipe == 26) {  
            if (typeof row[0] !== "undefined") {
                $('#input-npk3').val($.trim(row[0]));
                $('#nama_npk3').val($.trim(row[1]));
                $('#bagian_npk3').html($.trim(row[2]));
                $('#global-modal').modal('hide');
            }
        }else if (modalTipe == 27) {

            if($.trim(row[3]) == '5'){
                var index = $("#temp-id-perkiraan").val();
                var id = $.trim(row[0]);
                if (typeof row[0] !== "undefined") {
        

                var list = new Array();

                $("input[id^='input-account']").each(function() {
                    var param = $(this).val()+'#'+$(this).closest('tr').find("input[id^='lokasi']").val()+'#'+$(this).closest('tr').find("input[id^='tm']").val();
                    list.push(param);
                });

                var position = $('#input-lokasi'+index).val();
                var tm = $('#input-tm'+index).val();
                if(jQuery.inArray($.trim(row[0])+'#'+position+'#'+tm,list) != -1){
                    jAlert('Kode aktivitas dengan lokasi tersebut sudah dipilih!!!','Warning');
                    return false;
                }else{
                    $('#input-account'+index).val($.trim(row[0])).change();
                    $('#input-account'+index).focus();
                    $('#input-desc'+index).val($.trim(row[1])).change();                   
                }
                    loadDelimiter();
                    $('#global-modal').modal('hide');
                }
            }
        }else if (modalTipe == 28) {  
            if (typeof row[0] !== "undefined") {
                $('#input-lokasi').val($.trim(row[0]));
                var index = $("#temp-index-akt").val();
                var site_id = $("#input-site-id").val();
                var tahun = $("#input-tahun").val();       
                var bulan = $("#input-bulan").val(); 
                var perkiraan =  $("#input-account"+index).val();
                var kode_blok =  $("#input-lokasi").val();  

                loadSaldo(site_id,bulan,tahun,perkiraan,kode_blok);
                $('#global-modal').modal('hide');
            }
        }
    });
});