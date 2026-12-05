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

  // popup departement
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
                    modalTipe = '1';  
                }else{
                    alert('Site tidak memiliki Jabatan!');
                }
                $(".backdrop").css("display","none");
                $(".modals").css("display","none");
            }
        });      
      
    });

    //popup jenis barang   
    $("#btn-jenis,#input-jenis-id").click(function() {
        showAllrow("global-sel-id");
        var site_id = $('#input-site-id').val();

        if (typeof site_id === "undefined" || site_id.length == 0) {
            alert('Site belum diisi!');
            return false;
        }
        $.ajax({ // ajax call starts
            url: $(this).attr('url')+"/"+site_id, // JQuery loads serverside.php
            dataType: 'json', // Choosing a JSON datatype
            data: null,
            success: function(data) // Variable data contains the data we get from serverside
            { 
                var dor     =   new Array;
                var n = data.data.length;
                if (n != 0) {
                    $('#global-modal-label').text('Jenis Barang.');
                    $('#global-sel-id').html('');
                    $('#global-sel-id').append('<tbody>');
                    var html = "";

                    $.each(data.data, function(i,row){
                     
                        $('#global-sel-id').append('<tr><td>'+row.kode_jenis+'</td><td>'+$.trim(row.nama_jenis)+'</td></tr>');
                    });
                    $('#global-sel-id').append(html);
                    $('#global-sel-id').append('</tbody>');
                    $('#global-modal').modal('show');
                    modalTipe = '2';  
                }else{
                    alert('Site tidak memiliki jenis barang!');
                }
            }
        }); 
    });

    //modal supplier detail
    $(document).on('click', 'input[id^="input-supplier"]' ,function() {
        showAllrow("global-sel-id");
        $(".backdrop").css("display","block");
        $(".modals").css("display","block");
        var site_id = $('#input-site-id').val();
        var url = $("#urlSupplier").val();
        if (typeof site_id === "undefined" || site_id.length == 0) {
            $(".backdrop").css("display","none");
             $(".modals").css("display","none");
            alert('Site belum diisi!');
            return false;
             
        }

        $("#temp-id-supplier").val($(this).closest("tr").index());
        $.ajax({ // ajax call starts
            url: url+'/'+site_id, // JQuery loads serverside.php
            dataType: 'json', // Choosing a JSON datatype
            data: null,
            success: function(data) // Variable data contains the data we get from serverside
            { 
                var dor     =   new Array;
                var n = data.data.length;
                if (n != 0) {
                    $('#global-modal-label').text('Supplier');
                    $('#global-sel-id').html('');
                    $('#global-sel-id').append('<tbody>');
                    var html = "";

                    $.each(data.data, function(i,row){
                     
                        $('#global-sel-id').append('<tr><td>'+row.kode_suplier+'</td><td>'+$.trim(row.nama_suplier)+'</td></tr>');
                    });
                    $('#global-sel-id').append(html);
                    $('#global-sel-id').append('</tbody>');
                    $('#global-modal').modal('show');
                    modalTipe = '3';  
                }else{
                    alert('Site tidak memiliki supplier!');
                }
                $(".backdrop").css("display","none");
                $(".modals").css("display","none");
            }
        }); 
    });

 //modal pic asset detail
    $(document).on('click', 'input[id^="input-pic_asset"]' ,function() {
        showAllrow("global-sel-id");
        $(".backdrop").css("display","block");
        $(".modals").css("display","block");
        var site_id = $('#input-site-id').val();
        var url = $("#urlBio").val();
        if (typeof site_id === "undefined" || site_id.length == 0) {
            $(".backdrop").css("display","none");
             $(".modals").css("display","none");
            alert('Site belum diisi!');
            return false;
             
        }

        $("#temp-id-pic").val($(this).closest("tr").index());
        $.ajax({ // ajax call starts
            url: url, // JQuery loads serverside.php
            dataType: 'json', // Choosing a JSON datatype
            data: null,
            success: function(data) // Variable data contains the data we get from serverside
            { 
                var dor     =   new Array;
                var n = data.data.length;
                if (n != 0) {
                    $('#global-modal-label').text('Supplier');
                    $('#global-sel-id').html('');
                    $('#global-sel-id').append('<tbody>');
                    var html = "";

                    $.each(data.data, function(i,row){
                     
                        $('#global-sel-id').append('<tr><td>'+row.no_npk+'</td><td>'+$.trim(row.nama)+'</td></tr>');
                    });
                    $('#global-sel-id').append(html);
                    $('#global-sel-id').append('</tbody>');
                    $('#global-modal').modal('show');
                    modalTipe = '4';  
                }else{
                    alert('Site tidak memiliki anggota!');
                }
                $(".backdrop").css("display","none");
                $(".modals").css("display","none");
            }
        }); 
    });

    
 //modal status detail
    $(document).on('click', 'input[id^="input-status"]' ,function() {

        showAllrow("global-sel-id");
        $(".backdrop").css("display","block");
        $(".modals").css("display","block");
        $("#temp-id-status").val($(this).closest("tr").index());
        $('#global-modal-label').text('Supplier');
        $('#global-sel-id').html('');
        $('#global-sel-id').append('<tbody>');   
         
        $('#global-sel-id').append('<tr><td>1</td><td>Baik</td></tr>');
        $('#global-sel-id').append('<tr><td>2</td><td>Repair</td></tr>');
        $('#global-sel-id').append('<tr><td>3</td><td>Rusak</td></tr>');
        $('#global-sel-id').append('<tr><td>4</td><td>Hilang</td></tr>');
 
        $('#global-sel-id').append('</tbody>');
        $('#global-modal').modal('show');
        modalTipe = '5';  

        $(".backdrop").css("display","none");
        $(".modals").css("display","none");
            
    }); 

    //popup PR
    $("#btn-pr,#input-pr-id").click(function() {
        showAllrow("global-sel-id");
        var site_id = $('#input-site-id').val();
        var isTransaksi = $(this).attr('trans');

        if (typeof site_id === "undefined" || site_id.length == 0) {
            alert('Site belum diisi!');
            return false;
        }
        $.ajax({ // ajax call starts
            url: $(this).attr('url')+"/"+site_id+"/"+isTransaksi, // JQuery loads serverside.php
            dataType: 'json', // Choosing a JSON datatype
            data: null,
            success: function(data) // Variable data contains the data we get from serverside
            { 
                var dor     =   new Array;
                var n = data.data.length;
                if (n != 0) {
                    $('#global-modal-label').text('Purchase Requisition.');
                    $('#global-sel-id').html('');
                    $('#global-sel-id').append('<tbody>');
                    var html = "";

                    $.each(data.data, function(i,row){
                     
                        $('#global-sel-id').append('<tr><td>'+row.no_pr+'</td></tr>');
                    });
                    $('#global-sel-id').append(html);
                    $('#global-sel-id').append('</tbody>');
                    $('#global-modal').modal('show');
                    modalTipe = '6';  
                }else{
                    alert('Site tidak memiliki PR!');
                }
            }
        }); 
    });

    //popup purcase order   
    $("#btn-po,#input-po-id").click(function() {
        showAllrow("global-sel-id");
        var site_id = $('#input-site-id').val();

        var no_pr = $('#input-pr-id').val();
       
        if (typeof site_id === "undefined" || site_id.length == 0) {
            alert('Site belum diisi!');
            return false;
        }
        if (typeof no_pr != "undefined") {
             no_pr = no_pr.replace(/\//g,'_');
        }else{
            no_pr="";
        }
        var is_approved = $(this).attr('approved');

        if (typeof is_approved === "undefined"){
            var param  = "";
        }else{
           var param  = "approved=true"; 
        }
        $.ajax({ // ajax call starts
            url: $(this).attr('url')+"/"+site_id+"/"+no_pr, // JQuery loads serverside.php
            dataType: 'json',
            type:'POST', // Choosing a JSON datatype
            data: param,
            success: function(data) // Variable data contains the data we get from serverside
            { 
                var dor     =   new Array;
                var n = data.data.length;
                if (n != 0) {
                    
                    $('#global-modal-label').text('Purchase Order.');
                    $('#global-sel-id').html('');
                    $('#global-sel-id').append('<tbody>');
                    var html = "";

                    $.each(data.data, function(i,row){
                     
                        $('#global-sel-id').append('<tr><td>'+row.no_po+'</td><td style="display:none;">'+row.nama_suplier+'</td></tr>');
                    });
                    $('#global-sel-id').append(html);
                    $('#global-sel-id').append('</tbody>');
                    $('#global-modal').modal('show');
                    modalTipe = '7';  
                }else{
                    alert('Site tidak memiliki jenis barang!');
                }
            }
        }); 
    });

    //popup skb   
    $("#btn-skb,#input-skb-id").click(function() {
        showAllrow("global-sel-id");
        var site_id = $('#input-site-id').val();
        var no_spb = $('#input-spb-id').val();

        if (typeof site_id === "undefined" || site_id.length == 0) {
            alert('Site belum diisi!');
            return false;
        }
        if (typeof no_spb != "undefined") {
             no_spb = no_spb.replace(/\//g,'_');
        }else{
            no_spb="";
        }
        $.ajax({ // ajax call starts
            url: $(this).attr('url')+"/"+site_id+"/"+no_spb, // JQuery loads serverside.php
            dataType: 'json', // Choosing a JSON datatype
            data: null,
            success: function(data) // Variable data contains the data we get from serverside
            { 
                var dor     =   new Array;
                var n = data.data.length;
                if (n != 0) {
                    $('#global-modal-label').text('SKB.');
                    $('#global-sel-id').html('');
                    $('#global-sel-id').append('<tbody>');
                    var html = "";

                    $.each(data.data, function(i,row){
                     
                        $('#global-sel-id').append('<tr><td>'+row.no_fkb+'</td></tr>');
                    });
                    $('#global-sel-id').append(html);
                    $('#global-sel-id').append('</tbody>');
                    $('#global-modal').modal('show');
                    modalTipe = '8';  
                }else{
                    alert('Site tidak memiliki jenis barang!');
                }
            }
        }); 
    });

 //popup spb   
    $("#btn-spb,#input-spb-id").click(function() {
        showAllrow("global-sel-id");
        var site_id = $('#input-site-id').val();
        
        if (typeof site_id === "undefined" || site_id.length == 0) {
            alert('Site belum diisi!');
            return false;
        }

         var is_approved = $(this).attr('approved');

        if (typeof is_approved === "undefined"){
            var param  = "";
        }else{
           var param  = "approved=true"; 
        }
        $.ajax({ // ajax call starts
            url: $(this).attr('url')+"/"+site_id, // JQuery loads serverside.php
            dataType: 'json', // Choosing a JSON datatype
            type:'POST', // Choosing a JSON datatype
            data: param,
            success: function(data) // Variable data contains the data we get from serverside
            { 
                var dor     =   new Array;
                var n = data.data.length;
                if (n != 0) {
                    $('#global-modal-label').text('SPB.');
                    $('#global-sel-id').html('');
                    $('#global-sel-id').append('<tbody>');
                    var html = "";

                    $.each(data.data, function(i,row){
                     
                        $('#global-sel-id').append('<tr><td>'+row.no_fpb+'</td><td style="display:none">'+row.domisili+'</td></tr>');
                    });
                    $('#global-sel-id').append(html);
                    $('#global-sel-id').append('</tbody>');
                    $('#global-modal').modal('show');
                    modalTipe = '9';  
                }else{
                    alert('Site tidak memiliki jenis barang!');
                }
            }
        }); 
    });
//popup solar
$("#btn-solar").click(function() {
        showAllrow("global-sel-id");
        var site_id = $('#input-site-id').val();
        
        if (typeof site_id === "undefined" || site_id.length == 0) {
            alert('Site belum diisi!');
            return false;
        }

        $.ajax({ // ajax call starts
            url: $(this).attr('url')+"/"+site_id, // JQuery loads serverside.php
            dataType: 'json', // Choosing a JSON datatype
            type:'POST', // Choosing a JSON datatype
            data: param,
            success: function(data) // Variable data contains the data we get from serverside
            { 
                var dor     =   new Array;
                var n = data.data.length;
                if (n != 0) {
                    $('#global-modal-label').text('SPB.');
                    $('#global-sel-id').html('');
                    $('#global-sel-id').append('<tbody>');
                    var html = "";

                    $.each(data.data, function(i,row){
                     
                        $('#global-sel-id').append('<tr><td>'+row.notrx+'</td><td style="display:none">'+row.kode_pt+'</td></tr>');
                    });
                    $('#global-sel-id').append(html);
                    $('#global-sel-id').append('</tbody>');
                    $('#global-modal').modal('show');
                    modalTipe = '33';  
                     
                }else{
                    alert('Site tidak memiliki Pinjaman Solar!');
                }
            }
        }); 
    });
//==============
 //popup penerima   
    $("#btn-penerima,#input-penerima-id").click(function() {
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
                    $('#global-modal-label').text('SKB.');
                    $('#global-sel-id').html('');
                    $('#global-sel-id').append('<tbody>');
                    var html = "";

                    $.each(data.data, function(i,row){
                     
                       $('#global-sel-id').append('<tr><td>'+$.trim(row.no_npk)+'</td><td>'+$.trim(row.nama)+'</td></tr>');
                    });
                    $('#global-sel-id').append(html);
                    $('#global-sel-id').append('</tbody>');
                    $('#global-modal').modal('show');
                    modalTipe = '10';  
                }
            }
        }); 
    });

 //popup mata uang   
    $("#btn-uang,#input-uang-id").click(function() {
        showAllrow("global-sel-id");
        var site_id = $('#input-site-id').val();

        
        $.ajax({ // ajax call starts
            url: $(this).attr('url'), // JQuery loads serverside.php
            dataType: 'json', // Choosing a JSON datatype
            data: null,
            success: function(data) // Variable data contains the data we get from serverside
            { 
                var dor     =   new Array;
                var n = data.uangData.length;
                if (n != 0) {
                    $('#global-modal-label').text('SKB.');
                    $('#global-sel-id').html('');
                    $('#global-sel-id').append('<tbody>');
                    var html = "";

                    $.each(data.uangData, function(i,row){
                     
                       $('#global-sel-id').append('<tr><td>'+$.trim(row.mata_uang)+'</tr>');
                    });
                    $('#global-sel-id').append(html);
                    $('#global-sel-id').append('</tbody>');
                    $('#global-modal').modal('show');
                    modalTipe = '11';  
                }
            }
        }); 
    });

 //popup barcode
    $("#btn-barcodepo,#input-barcodepo-id").click(function() {
       
        showAllrow("global-sel-id");
        var site_id = $('#input-site-id').val();
        var no_pr = $('#input-pr-id').val();
        var no_po = $('#input-po-id').val();
        var param  = "kode_pt="+site_id+"&no_pr="+no_pr+"&no_po="+no_po;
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
                    $('#global-modal-label').text('Barcode.');
                    $('#global-sel-id').html('');
                    $('#global-sel-id').append('<tbody>');
                    var html = "";

                    $.each(data.data, function(i,row){
                     
                       $('#global-sel-id').append('<tr><td>'+$.trim(row.kode_barcode)+'</td><td>'+$.trim(row.nama_barang)+'</td></tr>');
                    });
                    $('#global-sel-id').append(html);
                    $('#global-sel-id').append('</tbody>');
                    $('#global-modal').modal('show');
                    modalTipe = '12';  
                }
            }
        }); 
    });

 //popup jenis
    $("#btn-jenispo,#input-jenispo-id").click(function() {
       
        showAllrow("global-sel-id");
        var site_id = $('#input-site-id').val();
        var no_pr = $('#input-pr-id').val();
        var no_po = $('#input-po-id').val();
        var param  = "kode_pt="+site_id+"&no_pr="+no_pr+"&no_po="+no_po;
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
                    $('#global-modal-label').text('Jenis.');
                    $('#global-sel-id').html('');
                    $('#global-sel-id').append('<tbody>');
                    var html = "";

                    $.each(data.data, function(i,row){
                     
                       $('#global-sel-id').append('<tr><td>'+$.trim(row.kode_jenis)+'</td><td>'+$.trim(row.nama_jenis)+'</td></tr>');
                    });
                    $('#global-sel-id').append(html);
                    $('#global-sel-id').append('</tbody>');
                    $('#global-modal').modal('show');
                    modalTipe = '13';  
                }
            }
        }); 
    });

    //popup ttg   
    $("#btn-ttg,#input-ttg-id").click(function() {
        showAllrow("global-sel-id");
        var site_id = $('#input-site-id').val();
      
        var no_po = $('#input-po-id').val();        
  
        if (typeof site_id === "undefined" || site_id.length == 0) {
            alert('Site belum diisi!');
            return false;
        }
        if (typeof no_po != "undefined") {
             no_po = no_po.replace(/\//g,'_');
        }else{
            no_po="";
        }
        $.ajax({ // ajax call starts
            url: $(this).attr('url')+"/"+site_id+"/"+no_po, // JQuery loads serverside.php
            dataType: 'json', // Choosing a JSON datatype
            data: null,
            success: function(data) // Variable data contains the data we get from serverside
            { 
                var dor     =   new Array;
                var n = data.data.length;
                if (n != 0) {
                    $('#global-modal-label').text('Tanda Terima Gudang');
                    $('#global-sel-id').html('');
                    $('#global-sel-id').append('<tbody>');
                    var html = "";

                    $.each(data.data, function(i,row){
                     
                        $('#global-sel-id').append('<tr><td>'+row.no_ttg+'</td></tr>');
                    });
                    $('#global-sel-id').append(html);
                    $('#global-sel-id').append('</tbody>');
                    $('#global-modal').modal('show');
                    modalTipe = '14';  
                }else{
                    alert('Site tidak memiliki jenis barang!');
                }
            }
        }); 
    });

    //popup jenis
    $("#btn-barcodettg,#input-barcodettg-id").click(function() {
       
        showAllrow("global-sel-id");
        var site_id = $('#input-site-id').val();
        var no_po = $('#input-po-id').val();
        var no_ttg = $('#input-ttg-id').val();
        var param  = "kode_pt="+site_id+"&no_po="+no_po+"&no_ttg="+no_ttg;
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
                    $('#global-modal-label').text('Barcode.');
                    $('#global-sel-id').html('');
                    $('#global-sel-id').append('<tbody>');
                    var html = "";

                    $.each(data.data, function(i,row){
                     
                       $('#global-sel-id').append('<tr><td>'+$.trim(row.kode_barcode)+'</td><td>'+$.trim(row.nama_barang)+'</td></tr>');
                    });
                    $('#global-sel-id').append(html);
                    $('#global-sel-id').append('</tbody>');
                    $('#global-modal').modal('show');
                    modalTipe = '15';  
                }
            }
        }); 
    });

 //popup jenis
    $("#btn-jenisttg,#input-jenisttg-id").click(function() {
       
        showAllrow("global-sel-id");
        var site_id = $('#input-site-id').val();
        var no_po = $('#input-po-id').val();
        var no_ttg = $('#input-ttg-id').val();
        var param  = "kode_pt="+site_id+"&no_po="+no_po+"&no_ttg="+no_ttg;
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
                    $('#global-modal-label').text('Jenis.');
                    $('#global-sel-id').html('');
                    $('#global-sel-id').append('<tbody>');
                    var html = "";

                    $.each(data.data, function(i,row){
                     
                       $('#global-sel-id').append('<tr><td>'+$.trim(row.kode_jenis)+'</td><td>'+$.trim(row.nama_jenis)+'</td></tr>');
                    });
                    $('#global-sel-id').append(html);
                    $('#global-sel-id').append('</tbody>');
                    $('#global-modal').modal('show');
                    modalTipe = '16';  
                }
            }
        }); 
    });

 
    //popup barcode
    $("#btn-barcodeskb,#input-barcodeskb-id").click(function() {
       
        showAllrow("global-sel-id");
        var site_id = $('#input-site-id').val();
        var no_spb = $('#input-spb-id').val();
        var no_skb = $('#input-skb-id').val();
        var param  = "kode_pt="+site_id+"&no_spb="+no_spb+"&no_skb="+no_skb;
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
                    $('#global-modal-label').text('Barcode.');
                    $('#global-sel-id').html('');
                    $('#global-sel-id').append('<tbody>');
                    var html = "";

                    $.each(data.data, function(i,row){
                     
                       $('#global-sel-id').append('<tr><td>'+$.trim(row.kode_barcode)+'</td><td>'+$.trim(row.nama_barang)+'</td></tr>');
                    });
                    $('#global-sel-id').append(html);
                    $('#global-sel-id').append('</tbody>');
                    $('#global-modal').modal('show');
                    modalTipe = '17';  
                }
            }
        }); 
    });

 //popup jenis
    $("#btn-jenisskb,#input-jenisskb-id").click(function() {
       
        showAllrow("global-sel-id");
        var site_id = $('#input-site-id').val();
        var no_spb = $('#input-spb-id').val();
        var no_skb = $('#input-skb-id').val();
        var param  = "kode_pt="+site_id+"&no_spb="+no_spb+"&no_skb="+no_skb;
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
                    $('#global-modal-label').text('Barcode.');
                    $('#global-sel-id').html('');
                    $('#global-sel-id').append('<tbody>');
                    var html = "";

                    $.each(data.data, function(i,row){                     
                       $('#global-sel-id').append('<tr><td>'+$.trim(row.kode_jenis)+'</td><td>'+$.trim(row.nama_jenis)+'</td></tr>');
                    });
                    $('#global-sel-id').append(html);
                    $('#global-sel-id').append('</tbody>');
                    $('#global-modal').modal('show');
                    modalTipe = '18';  
                }
            }
        }); 
    });


    //popup barcode
    $("#btn-barcoderpt,#input-barcoderpt-id").click(function() {
       
        showAllrow("global-sel-id");
        var site_id = $('#input-site-id').val();
        if (typeof site_id === "undefined" || site_id.length == 0) {
            alert('Site belum diisi!');
            return false;
        }
        $.ajax({ // ajax call starts
            url: $(this).attr('url')+'/'+site_id, // JQuery loads serverside.php
            dataType: 'json', // Choosing a JSON datatype
            data: null,
            success: function(data) // Variable data contains the data we get from serverside
            { 
                var dor     =   new Array;
                var n = data.data.length;
                if (n != 0) {
                    $('#global-modal-label').text('Barcode.');
                    $('#global-sel-id').html('');
                    $('#global-sel-id').append('<tbody>');
                    var html = "";

                    $.each(data.data, function(i,row){
                     
                       $('#global-sel-id').append('<tr><td>'+$.trim(row.kode_barcode)+'</td><td>'+$.trim(row.nama_barang)+'</td></tr>');
                    });
                    $('#global-sel-id').append(html);
                    $('#global-sel-id').append('</tbody>');
                    $('#global-modal').modal('show');
                    modalTipe = '19';  
                }
            }
        }); 
    });

 //popup jenis
    $("#btn-jenisrpt,#input-jenisrpt-id").click(function() {
       
        showAllrow("global-sel-id");
        var site_id = $('#input-site-id').val();
       
        $.ajax({ // ajax call starts
            url: $(this).attr('url')+'/'+site_id, // JQuery loads serverside.php
            dataType: 'json', // Choosing a JSON datatype
            data: null,
            success: function(data) // Variable data contains the data we get from serverside
            { 
                var dor     =   new Array;
                var n = data.data.length;
                if (n != 0) {
                    $('#global-modal-label').text('Jenis.');
                    $('#global-sel-id').html('');
                    $('#global-sel-id').append('<tbody>');
                    var html = "";

                    $.each(data.data, function(i,row){
                     
                       $('#global-sel-id').append('<tr><td>'+$.trim(row.kode_jenis)+'</td><td>'+$.trim(row.nama_jenis)+'</td></tr>');
                    });
                    $('#global-sel-id').append(html);
                    $('#global-sel-id').append('</tbody>');
                    $('#global-modal').modal('show');
                    modalTipe = '20';  
                }
            }
        }); 
    });

 //popup jenis
    $("#btn-asset,#input-asset-id").click(function() {
        $(".backdrop").css("display","block");
        $(".modals").css("display","block");
        showAllrow("global-sel-id");
        var site_id = $('#input-site-id').val();
       
        $.ajax({ // ajax call starts
            url: $(this).attr('url')+'/'+site_id, // JQuery loads serverside.php
            dataType: 'json', // Choosing a JSON datatype
            data: null,
            success: function(data) // Variable data contains the data we get from serverside
            { 
                var dor     =   new Array;
                var n = data.data.length;
                if (n != 0) {
                    $('#global-modal-label').text('PIC Asset.');
                    $('#global-sel-id').html('');
                    $('#global-sel-id').append('<tbody>');
                    var html = "";

                    $.each(data.data, function(i,row){
                     
                       $('#global-sel-id').append('<tr><td>'+$.trim(row.no_npk)+'</td><td>'+$.trim(row.nama)+'</td></tr>');
                    });
                    $('#global-sel-id').append(html);
                    $('#global-sel-id').append('</tbody>');
                    $('#global-modal').modal('show');
                    $(".backdrop").css("display","none");
                    $(".modals").css("display","none");
                    modalTipe = '21';  
                }
            }
        }); 
    });
     $("#btn-status,#input-status-id").click(function() {
        showAllrow("global-sel-id");
        $(".backdrop").css("display","block");
        $(".modals").css("display","block");
        $("#temp-id-status").val($(this).closest("tr").index());
        $('#global-modal-label').text('Supplier');
        $('#global-sel-id').html('');
        $('#global-sel-id').append('<tbody>');   
         
        $('#global-sel-id').append('<tr><td>1</td><td>Baik</td></tr>');
        $('#global-sel-id').append('<tr><td>2</td><td>Repair</td></tr>');
        $('#global-sel-id').append('<tr><td>3</td><td>Rusak</td></tr>');
        $('#global-sel-id').append('<tr><td>4</td><td>Hilang</td></tr>');
 
        $('#global-sel-id').append('</tbody>');
        $('#global-modal').modal('show');
        modalTipe = '22';  

        $(".backdrop").css("display","none");
        $(".modals").css("display","none");
    });


    //modal lokasi detail
    $(document).on('click', 'input[id^="input-lokasi"]' ,function() {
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
                     
                        $('#global-sel-id').append('<tr><td>'+row.kode_blok+'</td><td>'+row.bulan_tanam+'/'+row.tahun_tanam+'</td><td>'+row.tm+'</td></tr>');
                    });
                    $('#global-sel-id').append(html);
                    $('#global-sel-id').append('</tbody>');
                    $('#global-modal').modal('show');
                    modalTipe = '23';  
                }else{
                    alert('Site tidak memiliki Master Blok!');
                }
                $(".backdrop").css("display","none");
                $(".modals").css("display","none");
            }
        }); 
    }); 

    //list karyawan
     $(document).on('click', 'input[id^="input-npk-idkar"]' ,function() {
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
        var param ="kode_pt="+site_id;

        var url = $("#urlNpk").val();
        $("#temp-id-kar").val($(this).closest("tr").index());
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
                    $('#global-modal-label').text('List Karyawan');
                    $('#global-sel-id').html('');
                    $('#global-sel-id').append('<thead>');
                    $('#global-sel-id').append('<tr><th>NPK</th><th>Nama</th></tr>');
                    $('#global-sel-id').append('<thead>');
                    $('#global-sel-id').append('<tbody>');
                    var html = "";

                    $.each(data.data, function(i,row){
                     
                        $('#global-sel-id').append('<tr><td>'+row.no_npk+'</td><td>'+$.trim(row.nama)+'</td></tr>');
                    });
                    $('#global-sel-id').append(html);
                    $('#global-sel-id').append('</tbody>');
                    $('#global-modal').modal('show');
                    modalTipe = '24';  
                }else{
                    alert('Site tidak memiliki master barang!');
                }
                $(".backdrop").css("display","none");
                $(".modals").css("display","none");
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
            $(".backdrop").css("display","none");
             $(".modals").css("display","none");
            alert('Site belum diisi!');
            return false;
             
        }
        var param  = "kode_pt="+site_id+"&level=5";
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
                    modalTipe = '25';  
                }else{
                    alert('Site tidak memiliki kode perkiraan!');
                }
                $(".backdrop").css("display","none");
                $(".modals").css("display","none");
            }
        }); 
    });
  $(document).on('click', 'input[id^="input-satuan"],button[id^="btn-satuan"]' ,function() {
        showAllrow("global-sel-id");
        $(".backdrop").css("display","block");
        $(".modals").css("display","block");
        var url = $("#urlSatuan").val();
        $("#temp-id-satuan").val($(this).closest("tr").index());
        $.ajax({ // ajax call starts
            url: url, // JQuery loads serverside.php
            dataType: 'json', // Choosing a JSON datatype
            data: null,
            type:'POST',
            success: function(data) // Variable data contains the data we get from serverside
            { 
                var dor     =   new Array;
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
                    modalTipe = '26';  
                }else{
                    alert('Site tidak memiliki satuan!');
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
                    modalTipe = '28';  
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
                    modalTipe = '29';  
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
                    modalTipe = '30';  
                }
            }
        }); 
    });

     $("#btn-batch").click(function() {
            showAllrow("global-sel-id");   
            var kode_pt = $("#input-site-id").val();    
            var proses_batch = $("#proses_batch").val();    
            var url = $(this).attr('url');
            var param  = "kode_pt="+kode_pt+"&proses_batch="+proses_batch;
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
                        $('#global-modal-label').text('List Batch');
                        $('#global-sel-id').html('');
                        $('#global-sel-id').append('<tbody>');
                        var html = "";

                        $.each(data.data, function(i,row){       

                            $('#global-sel-id').append('<tr><td>'+row.kode+'</td><td>'+row.nama+'</td></tr>');                       
                                
                        });
                        $('#global-sel-id').append(html);
                        $('#global-sel-id').append('</tbody>');
                        $('#global-modal').modal('show');
                        modalTipe = '31';  
                    }else{
                        alert('Site tidak memiliki Jabatan!');
                    }
                    $(".backdrop").css("display","none");
                    $(".modals").css("display","none");
                }
            });      
          
        });

    //popup skb   
    $("#btn-skb-ttg,#input-skb-id-ttg").click(function() {
        showAllrow("global-sel-id");
        var site_id = $('#input-site-id').val();
        var no_spb = $('#input-spb-id').val();
        var mutasi = $("input[id^='optionLokasi']:checked").val();
        if (typeof site_id === "undefined" || site_id.length == 0) {
            alert('Site belum diisi!');
            return false;
        }
        if (typeof no_spb != "undefined") {
             no_spb = no_spb.replace(/\//g,'_');
        }else{
            no_spb="";
        }
        $.ajax({ // ajax call starts
            url: $(this).attr('url')+"/"+site_id+"/"+mutasi, // JQuery loads serverside.php
            dataType: 'json', // Choosing a JSON datatype
            data: null,
            success: function(data) // Variable data contains the data we get from serverside
            { 
                var dor     =   new Array;
                var n = data.data.length;
                if (n != 0) {
                    $('#global-modal-label').text('SKB.');
                    $('#global-sel-id').html('');
                    $('#global-sel-id').append('<tbody>');
                    var html = "";

                    $.each(data.data, function(i,row){
                     
                        $('#global-sel-id').append('<tr><td>'+row.no_fkb+'</td></tr>');
                    });
                    $('#global-sel-id').append(html);
                    $('#global-sel-id').append('</tbody>');
                    $('#global-modal').modal('show');
                    modalTipe = '32';  
                }else{
                    alert('Site tidak memiliki jenis barang!');
                }
            }
        }); 
    });
    $(document).on('click', '#global-sel-id tr' ,function() {
        var row = $(this).find('td').map(function() {
           return $(this).text();
        }).get();

        if (modalTipe == 0) {
            if (typeof row[0] !== "undefined") {
                $('#input-site-id').val($.trim(row[0])).change();
                $('#input-site-name').val($.trim(row[1]));
                no_lokasi = $.trim(row[2]);
                $('#global-modal').modal('hide');
            }
        }else if (modalTipe == 1) {
            if (typeof row[0] !== "undefined") {
                $('#input-dept-id').val($.trim(row[0])).change();
                $('#input-dept-name').val($.trim(row[1]));
                $('#global-modal').modal('hide');
            }
        }else if (modalTipe == 2) {
            if (typeof row[0] !== "undefined") {
                $('#input-jenis-id').val($.trim(row[0])).change();
                $('#input-jenis-name').val($.trim(row[1]));
                $('#global-modal').modal('hide');
            }
        }else if (modalTipe == 3) {
            var index = $("#temp-id-supplier").val();
            if (typeof row[0] !== "undefined") {
                $('#input-supplier'+index).val($.trim(row[0]));
                $('#global-modal').modal('hide');
            }
        }
        else if (modalTipe == 4) {
            var index = $("#temp-id-pic").val();
            if (typeof row[0] !== "undefined") {
                $('#input-pic_asset'+index).val($.trim(row[0]));
                $('#global-modal').modal('hide');
            }
        }else if (modalTipe == 5) {
            var index = $("#temp-id-status").val();
            if (typeof row[0] !== "undefined") {
                $('#input-status'+index).val($.trim(row[0]));
                $('#global-modal').modal('hide');
            }
        }else if (modalTipe == 6) {  
            if (typeof row[0] !== "undefined") {
                $('#input-pr-id').val($.trim(row[0]));
                $('#global-modal').modal('hide');
            }
        }else if (modalTipe == 7) { 

            if (typeof row[0] !== "undefined") {
                $('#input-po-id').val($.trim(row[0]));
                $('#input-suplier-name').val($.trim(row[1]));
                $('#global-modal').modal('hide');
            }
        }else if (modalTipe == 8) {  
            if (typeof row[0] !== "undefined") {
                $('#input-skb-id').val($.trim(row[0]));
                $('#global-modal').modal('hide');
            }
        }else if (modalTipe == 9) {  
            if (typeof row[0] !== "undefined") {
                $("#domisili"+$.trim(row[1])).attr('checked', true);
                $('#input-spb-id').val($.trim(row[0])).change();
                
                $('#global-modal').modal('hide');
            }
        }else if (modalTipe == 10) {  
            if (typeof row[0] !== "undefined") {
                $('#input-penerima-id').val($.trim(row[0]));
                $('#global-modal').modal('hide');
            }
        }else if (modalTipe == 11) {  
            if (typeof row[0] !== "undefined") {
                $('#input-uang-id').val($.trim(row[0]));
                $('#global-modal').modal('hide');
            }
        }else if (modalTipe == 12) {  
            if (typeof row[0] !== "undefined") {
                $('#input-barcodepo-id').val($.trim(row[0]));
                $('#input-barcodepo-name').val($.trim(row[1]));
                $('#global-modal').modal('hide');
            }
        }else if (modalTipe == 13) {  
            if (typeof row[0] !== "undefined") {
                $('#input-jenispo-id').val($.trim(row[0]));
                $('#input-jenispo-name').val($.trim(row[1]));
                $('#global-modal').modal('hide');
            }
        }else if (modalTipe == 14) {  
            if (typeof row[0] !== "undefined") {
                $('#input-ttg-id').val($.trim(row[0]));
                $('#global-modal').modal('hide');
            }
        }else if (modalTipe == 15) {  
            if (typeof row[0] !== "undefined") {
                $('#input-barcodettg-id').val($.trim(row[0]));
                $('#input-barcodettg-name').val($.trim(row[1]));
                $('#global-modal').modal('hide');
            }
        }else if (modalTipe == 16) {  
            if (typeof row[0] !== "undefined") {
                $('#input-jenisttg-id').val($.trim(row[0]));
                $('#input-jenisttg-name').val($.trim(row[1]));
                $('#global-modal').modal('hide');
            }
        }else if (modalTipe == 17) {  
            if (typeof row[0] !== "undefined") {
                $('#input-barcodeskb-id').val($.trim(row[0]));
                $('#input-barcodeskb-name').val($.trim(row[1]));
                $('#global-modal').modal('hide');
            }
        }else if (modalTipe == 18) {  
            if (typeof row[0] !== "undefined") {
                $('#input-jenisskb-id').val($.trim(row[0]));
                $('#input-jenisskb-name').val($.trim(row[1]));
                $('#global-modal').modal('hide');
            }
        }else if (modalTipe == 19) {  
            if (typeof row[0] !== "undefined") {
                $('#input-barcoderpt-id').val($.trim(row[0]));
                $('#input-barcoderpt-name').val($.trim(row[1]));
                 $('#input-barcoderpt-id').change();
                $('#global-modal').modal('hide');
            }
        }else if (modalTipe == 20) {  
            if (typeof row[0] !== "undefined") {
                $('#input-jenisrpt-id').val($.trim(row[0]));
                $('#input-jenisrpt-name').val($.trim(row[1]));
                $('#global-modal').modal('hide');
            }
        }else if (modalTipe == 21) {  
            if (typeof row[0] !== "undefined") {
                $('#input-asset-id').val($.trim(row[0]));
                $('#input-asset-name').val($.trim(row[1]));
                $('#global-modal').modal('hide');
            }
        }else if (modalTipe == 22) {  
            if (typeof row[0] !== "undefined") {
                $('#input-status-id').val($.trim(row[0]));
               
                $('#global-modal').modal('hide');
            }
        }else if (modalTipe == 23) {
            var index = $("#temp-id-lokasi").val();
            if (typeof row[0] !== "undefined") {
                $('#input-lokasi'+index).val($.trim(row[0]));
                $('#global-modal').modal('hide');
            }
        }else if (modalTipe == 24) {
            var index = $("#temp-id-kar").val();
            if (typeof row[0] !== "undefined") {
                $('#input-npk-idkar'+index).val($.trim(row[0])).change();
                $('#input-npk-namakar'+index).val($.trim(row[1])).change();
                $('#global-modal').modal('hide');
            }
        }else if (modalTipe == 25) {
            var index = $("#temp-id-perkiraan").val();
            $('#input-account'+index).val($.trim(row[0])).change();
            $('#input-desc'+index).val($.trim(row[1])).change();
            $('#input-sts'+index).val($.trim(row[2])).change();
            $('#global-modal').modal('hide');
            loadDelimiter();
        }else if (modalTipe == 26) {
            var index = $("#temp-id-satuan").val();
            $('#input-pcs'+index).val($.trim(row[0])).change();
            $('#global-modal').modal('hide');
            loadDelimiter();
        }else if (modalTipe == 27) {  
            if (typeof row[0] !== "undefined") {
                $('#input-npk1').val($.trim(row[0]));
                $('#nama_npk1').val($.trim(row[1]));
                $('#bagian_npk1').html($.trim(row[2]));
                $('#global-modal').modal('hide');
            }
        }else if (modalTipe == 28) {  
            if (typeof row[0] !== "undefined") {
                $('#input-npk2').val($.trim(row[0]));
                $('#nama_npk2').val($.trim(row[1]));
                $('#bagian_npk2').html($.trim(row[2]));
                $('#global-modal').modal('hide');
            }
        }else if (modalTipe == 29) {  
            if (typeof row[0] !== "undefined") {
                $('#input-npk3').val($.trim(row[0]));
                $('#nama_npk3').val($.trim(row[1]));
                $('#bagian_npk3').html($.trim(row[2]));
                $('#global-modal').modal('hide');
            }
        }else if (modalTipe == 30) {  
            if (typeof row[0] !== "undefined") {
                $('#input-npk4').val($.trim(row[0]));
                $('#nama_npk4').val($.trim(row[1]));
                $('#bagian_npk').html($.trim(row[2]));
                $('#global-modal').modal('hide');
            }
        }else if (modalTipe == 31) {  
            if (typeof row[0] !== "undefined") {
                $('#batch').val($.trim(row[0]));
                $('#nama_batch').val($.trim(row[1]));
                $('#global-modal').modal('hide');
            }
        }else if (modalTipe == 32) {  
            if (typeof row[0] !== "undefined") {
                $('#input-skb-id-ttg').val($.trim(row[0]));
                $('#global-modal').modal('hide');
            }
        }else if (modalTipe == 33) {  
            if (typeof row[0] !== "undefined") {
                $('#id-solar').val($.trim(row[0]));
                $('#global-modal').modal('hide');
            }
        }

    });
});
