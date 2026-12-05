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
    $("#btn-add,#btn-clean,#btn-save,btn-destroy").attr('data-toggle',"tooltip");
    $("#btn-add,#btn-clean,#btn-save,btn-destroy").attr('data-placement',"top");

    $("#btn-add").attr('title',"Tambah Baris");
    $("#btn-clean").attr('title',"Hapus Baris");
    $("#btn-save").attr('title',"Simpan Transaksi");
    $("#btn-destroy").attr('title',"Hapus Transaksi");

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
                    jAlert('KODE PT KOSONG!','Warning');
                }
            }
        });
    });

    $(document).on('click',"button[id^='btn-npk']" ,function() {
        showAllrow("global-sel-id");
        var kode_pt = $("#kode_pt").val();
        var url = u_npk;

        if (kode_pt.length == 0)  {
            jAlert('KODE PT KOSONG!','Warning');
            return false;
        };

        var btn = $(this).attr('id');
        var param = $.param({ 'k_pt' :  kode_pt });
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
                    $('#global-modal-label').text('NPK LIST');
                    $('#global-sel-id').html('');
                    $('#global-sel-id').append('<tbody>');
                    var html = "";
                    $.each(data.data, function(i,row){
                        html += '<tr>';
                        html += "<td>"+$.trim(row.no_npk)+"</td>";
                        html += "<td style='display:none;'>"+$.trim(row.no_ktp)+"</td>";
                        html += "<td>"+$.trim(row.nama)+"</td>";
                        html += "<td style='display:none;'>"+$.trim(row.bagian)+"</td>";
                        html += "</tr>"; 
                    });
                    
                    if (typeof index === "undefined") {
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

    $(document).on('click',"button[id^='btn-pekerjaan']" ,function() {
        showAllrow("global-sel-id");
        var kode_pt = $("#kode_pt").val();
        var url = u_pekerjaan;

        var btn = $(this).attr('id');
        var index = $(this).closest('tr').attr('index');

        $.ajax({ // ajax call starts
            type : 'POST',
            url: url, // JQuery loads serverside.php
            dataType: 'json', // Choosing a JSON datatype
            data: null,
            success: function(data) // Variable data contains the data we get from serverside
            {   
                var n = data.data.length;
                if (n != 0) {
                    $('#global-modal-label').text('PEKERJAAN LIST');
                    $('#global-sel-id').html('');
                    $('#global-sel-id').append('<tbody>');
                    var html = "";
                    $.each(data.data, function(i,row){
                        html += '<tr>';
                        html += "<td>"+$.trim(row.kode_prev)+"</td>";
                        html += "<td style='display:none;'>"+$.trim(row.nama_prev)+"</td>";
                        html += "</tr>"; 
                    });
                    
                    if (typeof index === "undefined") {
                        $('#global-sel-id').attr('modal','pekerjaan_list');
                    }else{
                        $('#global-sel-id').attr('modal','pekerjaan_list'+index);
                    }
                    
                    $('#global-sel-id').append(html);
                    $('#global-sel-id').append('</tbody>');
                    $('#global-modal').modal('show');
                    
                }else{
                    jAlert('LIST PEKERJAAN KOSONG!', 'Warning');
                }
            }
        });
    });

    $(document).on('click',"button[id^='btn-komoditi']" ,function() {
        $('#global-modal-label').text('KOMODITI LIST');
        $('#global-sel-id').html('');
        $('#global-sel-id').append('<tbody>');
        var kode = ['S','K','T','C'];
        var nama = ['SAWIT','KAKAO','TEH','COKLAT'];
        for (var i = 1; i <= 4; i++) {
            $('#global-sel-id').append('<tr><td>'+kode[i-1]+'</td><td>'+nama[i-1]+'</td></tr>');
        };
        $('#global-sel-id').append('</tbody>');

        var index = $(this).closest('tr').attr('index');
        if (typeof index === "undefined") {
            $('#global-sel-id').attr('modal','komoditi_list');
        }else{
            $('#global-sel-id').attr('modal','komoditi_list'+index);
        }
        $('#global-modal').modal('show');
    });

    $(document).on('click',"button[id^='btn-status-maintenance']" ,function() {
        $('#global-modal-label').text('STATUS LIST');
        $('#global-sel-id').html('');
        $('#global-sel-id').append('<tbody>');
        var kode = ['1','2'];
        var nama = ['BELUM','SUDAH'];
        for (var i = 1; i <= 2; i++) {
            $('#global-sel-id').append('<tr><td>'+kode[i-1]+'</td><td>'+nama[i-1]+'</td></tr>');
        };
        $('#global-sel-id').append('</tbody>');

        var index = $(this).closest('tr').attr('index');
        if (typeof index === "undefined") {
            $('#global-sel-id').attr('modal','status_maintenance_list');
        }else{
            $('#global-sel-id').attr('modal','status_maintenance_list'+index);
        }
        $('#global-modal').modal('show');
    });

    $(document).on('click', '#btn-asset' ,function() {
        var kode_pt = $("#kode_pt").val();
        
        if (typeof kode_pt === "undefined" || kode_pt.length == 0) {
            jAlert('KODE PT KOSONG!','Warning');
            return false;
        }

        var index = $(this).closest('tr').attr('index');
        var param = $.param({ 'kode_pt' :  kode_pt, 'dept' :  '4'});
        $.ajax({ // ajax call starts
            type : 'POST',
            url: u_asset, // JQuery loads serverside.php
            dataType: 'json', // Choosing a JSON datatype
            data: param,
            success: function(data) // Variable data contains the data we get from serverside
            {   
                var n = data.data.length;
                if (n != 0) {
                    $('#global-modal-label').text('LIST ASSET');
                    $('#global-sel-id').html('');
                    $('#global-sel-id').append('<tbody>');
                    var html = "";
                    $.each(data.data, function(i,row){
                        html += '<tr>';
                        html += "<td>"+$.trim(row.kode_barcode)+"</td>";
                        html += "<td >"+$.trim(row.nama_barang)+"</td>";
                        html += "<td style='display:none'>"+$.trim(row.tgl_beli)+"</td>";
                        html += "<td style='display:none'>"+$.trim(row.status)+"</td>";
                        html += "<td style='display:none'>"+$.trim(row.kode_jenis)+"</td>";
                        html += "<td style='display:none'>"+$.trim(row.nama_jenis)+"</td>";
                        html += "<td style='display:none'>"+$.trim(row.dept)+"</td>";
                        html += "</tr>";  
                    });

                    if (typeof index === "undefined") {
                        $('#global-sel-id').attr('modal','asset_list');
                    }else{
                        $('#global-sel-id').attr('modal','asset_list'+index);
                    }

                    $('#global-sel-id').append(html);
                    $('#global-sel-id').append('</tbody>');
                    $('#global-modal').modal('show');
                }else{
                    jAlert('LIST ASSET KOSONG!','Warning');
                }
            }
        });
    });

    $(document).on('click', '#btn-kategori' ,function() {
        var kode_pt = $("#kode_pt").val();
        if (typeof kode_pt === "undefined" || kode_pt.length == 0) {
             jAlert('Site belum diisi!','warning');
            return false;
        }
        var param = $.param({ 'kode_pt' :  kode_pt});
        $.ajax({ // ajax call starts
            type : 'POST',
            url: u_kategori, // JQuery loads serverside.php
            dataType: 'json', // Choosing a JSON datatype
            data: param,
            success: function(data) // Variable data contains the data we get from serverside
            {   
                var n = data.data.length;
                if (n != 0) {
                    $('#global-modal-label').text('Asset.');
                    $('#global-sel-id').html('');
                    $('#global-sel-id').append('<tbody>');
                    var html = "";
                    $.each(data.data, function(i,row){
                        html += '<tr>';
                        html += "<td>"+$.trim(row.kode_kategori)+"</td>";
                        html += "<td >"+$.trim(row.keterangan)+"</td>";
                        html += "</tr>";  
                    });
                    $('#global-sel-id').attr('modal','kategori_list');
                    $('#global-sel-id').append(html);
                    $('#global-sel-id').append('</tbody>');
                    $('#global-modal').modal('show');
                }else{
                    jAlert('KODE PT KOSONG!','Warning');
                }
            }
        });
    });

    $(document).on('click',"button[id^='btn-kode-maintenance']" ,function() {
        var id = $("#temp-id").val($(this).closest("tr").index());
       var kode_pt = $("#kode_pt").val();
        if (typeof kode_pt === "undefined" || kode_pt.length == 0) {
             jAlert('Site belum diisi!','warning');
            return false;
        }
        var param = $.param({ 'kode_pt' :  kode_pt});
        $.ajax({ // ajax call starts
            type : 'POST',
            url: u_kode_maintenance, // JQuery loads serverside.php
            dataType: 'json', // Choosing a JSON datatype
            data: param,
            success: function(data) // Variable data contains the data we get from serverside
            {   
                var n = data.data.length;
                if (n != 0) {
                    $('#global-modal-label').text('Kode Maintenance');
                    $('#global-sel-id').html('');
                    $('#global-sel-id').append('<tbody>');
                    var html = "";
                    $.each(data.data, function(i,row){
                        html += '<tr>';
                        html += "<td>"+$.trim(row.kode_maintenance)+"</td>";
                        html += "<td >"+$.trim(row.nama_maintenance)+"</td>";
                        html += "</tr>";  
                    });
                    $('#global-sel-id').attr('modal','kode_maintenance_list');
                    $('#global-sel-id').append(html);
                    $('#global-sel-id').append('</tbody>');
                    $('#global-modal').modal('show');
                }else{
                    jAlert('KODE PT KOSONG!','Warning');
                }
            }
        });
    });

    $(document).on('click',"button[id^='btn-kode-kerja']" ,function() {
        var id = $("#temp-id").val($(this).closest("tr").index());
       var kode_pt = $("#kode_pt").val();
        if (typeof kode_pt === "undefined" || kode_pt.length == 0) {
             jAlert('Site belum diisi!','warning');
            return false;
        }
        var param = $.param({ 'kode_pt' :  kode_pt});
        $.ajax({ // ajax call starts
            type : 'POST',
            url: u_kode_kerja, // JQuery loads serverside.php
            dataType: 'json', // Choosing a JSON datatype
            data: param,
            success: function(data) // Variable data contains the data we get from serverside
            {   
                var n = data.data.length;
                if (n != 0) {
                    $('#global-modal-label').text('Kode Maintenance');
                    $('#global-sel-id').html('');
                    $('#global-sel-id').append('<tbody>');
                    var html = "";
                    $.each(data.data, function(i,row){
                        html += '<tr>';
                        html += "<td>"+$.trim(row.kode_kerja)+"</td>";
                        html += "<td >"+$.trim(row.keterangan)+"</td>";
                        html += "</tr>";  
                    });
                    $('#global-sel-id').attr('modal','kode_kerja_list');
                    $('#global-sel-id').append(html);
                    $('#global-sel-id').append('</tbody>');
                    $('#global-modal').modal('show');
                }else{
                    jAlert('KODE PT KOSONG!','Warning');
                }
            }
        });
    });


    $(document).on('click', '#btn-asset-mesin' ,function() {
        var kode_pt = $("#kode_pt").val();
        var kode_pt = $("#kode_pt").val();
        if (typeof kode_pt === "undefined" || kode_pt.length == 0) {
             jAlert('Site belum diisi!','warning');
            return false;
        }
        var param = $.param({ 'kode_pt' :  kode_pt});
        $.ajax({ // ajax call starts
            type : 'POST',
            url: u_asset, // JQuery loads serverside.php
            dataType: 'json', // Choosing a JSON datatype
            data: param,
            success: function(data) // Variable data contains the data we get from serverside
            {   
                var n = data.data.length;
                if (n != 0) {
                    $('#global-modal-label').text('Asset.');
                    $('#global-sel-id').html('');
                    $('#global-sel-id').append('<tbody>');
                    var html = "";
                    $.each(data.data, function(i,row){
                        html += '<tr>';
                        html += "<td>"+$.trim(row.no_asset)+"</td>";
                        html += "<td >"+$.trim(row.nama_barang)+"</td>";
                        html += "<td style='display:none'>"+$.trim(row.tanggal)+"</td>";
                        html += "<td style='display:none'>"+$.trim(row.status)+"</td>";
                        html += "</tr>";  
                    });
                    $('#global-sel-id').attr('modal','asset_list');
                    $('#global-sel-id').append(html);
                    $('#global-sel-id').append('</tbody>');
                    $('#global-modal').modal('show');
                }else{
                    jAlert('KODE PT KOSONG!','Warning');
                }
            }
        });
    });

    $("#btn-skb").click(function() {
        showAllrow("global-sel-id");
        var kode_pt = $("#kode_pt").val();

        if (kode_pt.length == 0)  {
            jAlert('KODE PT KOSONG!','Warning');
            return false;
        };

        var btn = $(this).attr('id');
        var param = $.param({ 'kode_pt' :  kode_pt });
        var index = $(this).closest('tr').attr('index');

        $.ajax({ // ajax call starts
            type : 'POST',
            url: u_skb, // JQuery loads serverside.php
            dataType: 'json', // Choosing a JSON datatype
            data: param,
            success: function(data) // Variable data contains the data we get from serverside
            {   
                var n = data.data.length;
                if (n != 0) {
                    $('#global-modal-label').text('SKB LIST');
                    $('#global-sel-id').html('');
                    $('#global-sel-id').append('<tbody>');
                    var html = "";
                    $.each(data.data, function(i,row){
                        html += '<tr>';
                        html += "<td>"+$.trim(row.no_fkb)+"</td>";
                    });
                    
                    $('#global-sel-id').attr('modal','skb_list');
                    $('#global-sel-id').append(html);
                    $('#global-sel-id').append('</tbody>');
                    $('#global-modal').modal('show');  
                }else{
                    jAlert('LIST BARANG KOSONG!', 'Warning');
                }
            }
        });
    });


    $(document).on('click',"button[id^='btn-serie']" ,function() {
        showAllrow("global-sel-id");
        var kode_pt = $("#kode_pt").val();
        var kode_skb = $("#kode_skb").val();

        if (kode_skb.length == 0)  {
            jAlert('KODE SKB KOSONG!','Warning');
            return false;
        };

        var btn = $(this).attr('id');
        var param = $.param({ 'kode_pt' :  kode_pt, 'kode_skb' :  kode_skb });
        var index = $(this).closest('tr').attr('index');

        $.ajax({ // ajax call starts
            type : 'POST',
            url: u_serie, // JQuery loads serverside.php
            dataType: 'json', // Choosing a JSON datatype
            data: param,
            success: function(data) // Variable data contains the data we get from serverside
            {   
                var n = data.data.length;
                if (n != 0) {
                    $('#global-modal-label').text('BARANG LIST');
                    $('#global-sel-id').html('');
                    $('#global-sel-id').append('<tbody>');
                    var html = "";
                    $.each(data.data, function(i,row){
                        html += '<tr>';
                        html += "<td>"+$.trim(row.kode_barang)+"</td>";
                        html += "<td>"+$.trim(row.nama_barang)+"</td>";
                        html += "<td>"+$.trim(row.jumlah)+"</td>";
                        html += "</tr>"; 
                    });
                    
                    $('#global-sel-id').attr('modal','barang_list'+index);
                    $('#global-sel-id').append(html);
                    $('#global-sel-id').append('</tbody>');
                    $('#global-modal').modal('show');
                    
                }else{
                    jAlert('LIST BARANG KOSONG!', 'Warning');
                }
            }
        });
    });

    $(document).on('click',"button[id^='btn-dmh']" ,function() {
        showAllrow("global-sel-id");
        var kode_pt = $("#kode_pt").val();

        if (kode_pt.length == 0)  {
            jAlert('KODE PT KOSONG!','Warning');
            return false;
        };

        var btn = $(this).attr('id');
        var param = $.param({ 'kode_pt' :  kode_pt });
        var index = $(this).closest('tr').attr('index');

        $.ajax({ // ajax call starts
            type : 'POST',
            url: u_mh, // JQuery loads serverside.php
            dataType: 'json', // Choosing a JSON datatype
            data: param,
            success: function(data) // Variable data contains the data we get from serverside
            {   
                var n = data.data.length;
                if (n != 0) {
                    $('#global-modal-label').text('MH LIST');
                    $('#global-sel-id').html('');
                    $('#global-sel-id').append('<tbody>');
                    var html = "";
                    $.each(data.data, function(i,row){
                        html += '<tr>';
                        html += "<td>"+$.trim(row.kode_field)+"</td>";
                        html += "<td>"+$.trim(row.nama_field)+"</td>";
                        html += "</tr>"; 
                    });
                    
                    $('#global-sel-id').attr('modal','mh_list'+index);
                    
                    $('#global-sel-id').append(html);
                    $('#global-sel-id').append('</tbody>');
                    $('#global-modal').modal('show');
                    
                }else{
                    jAlert('LIST MH KOSONG!', 'Warning');
                }
            }
        });
    });

    $(document).on('click',"button[id^='btn-item-pekerjaan']" ,function() {
        showAllrow("global-sel-id");
        var kode_pt = $("#kode_pt").val();

        if (kode_pt.length == 0)  {
            jAlert('KODE PT KOSONG!','Warning');
            return false;
        };

        var btn = $(this).attr('id');
        var param = $.param({ 'kode_pt' :  kode_pt });
        var index = $(this).closest('tr').attr('index');

        $.ajax({ // ajax call starts
            type : 'POST',
            url: u_item_pekerjaan, // JQuery loads serverside.php
            dataType: 'json', // Choosing a JSON datatype
            data: param,
            success: function(data) // Variable data contains the data we get from serverside
            {   
                var n = data.data.length;
                if (n != 0) {
                    $('#global-modal-label').text('Item Pekerjaan LIST');
                    $('#global-sel-id').html('');
                    $('#global-sel-id').append('<tbody>');
                    var html = "";
                    $.each(data.data, function(i,row){
                        html += '<tr>';
                        html += "<td>"+$.trim(row.kode_oil)+"</td>";
                        html += "<td>"+$.trim(row.keterangan)+"</td>";
                        html += "</tr>"; 
                    });
                    
                    $('#global-sel-id').attr('modal','mh_item_pekerjaan'+index);
                    
                    $('#global-sel-id').append(html);
                    $('#global-sel-id').append('</tbody>');
                    $('#global-modal').modal('show');
                    
                }else{
                    jAlert('LIST MH KOSONG!', 'Warning');
                }
            }
        });
    });
    
     $(document).on('click',"button[id^='btn-bulan']" ,function() {

        $('#global-modal-label').text('Bulan');
        $('#global-sel-id').html('');
        $('#global-sel-id').append('<tbody>');
  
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

        $('#global-sel-id').attr('modal','bulan_list');

        $('#global-sel-id').append('</tbody>');
        $('#global-modal').modal('show');       
       
    });

    $(document).on('click',"button[id^='btn-tahun']" ,function() {

        $('#global-modal-label').text('Tahun');
        $('#global-sel-id').html('');
        $('#global-sel-id').append('<tbody>');
         var tahun = 2010; 
         for (var i = 1; i <= 100; i++) {  
            $('#global-sel-id').append('<tr><td>'+tahun+'</td></tr>');
            tahun++;
        };

        $('#global-sel-id').attr('modal','tahun_list');

        $('#global-sel-id').append('</tbody>');
        $('#global-modal').modal('show');       
       
    });

    $(document).on('click',"button[id^='btn-maintenance-report1']" ,function() {
       var kode_pt = $("#kode_pt").val();
        if (typeof kode_pt === "undefined" || kode_pt.length == 0) {
             jAlert('Site belum diisi!','warning');
            return false;
        }
        var param = $.param({ 'kode_pt' :  kode_pt});
        $.ajax({ // ajax call starts
            type : 'POST',
            url: u_kode_maintenance, // JQuery loads serverside.php
            dataType: 'json', // Choosing a JSON datatype
            data: param,
            success: function(data) // Variable data contains the data we get from serverside
            {   
                var n = data.data.length;
                if (n != 0) {
                    $('#global-modal-label').text('Kode Maintenance');
                    $('#global-sel-id').html('');
                    $('#global-sel-id').append('<tbody>');
                    var html = "";
                    $.each(data.data, function(i,row){
                        html += '<tr>';
                        html += "<td>"+$.trim(row.kode_maintenance)+"</td>";
                        html += "<td >"+$.trim(row.nama_maintenance)+"</td>";
                        html += "</tr>";  
                    });

                    $('#global-sel-id').attr('modal','kode_maintenance_list_report1');
                    $('#global-sel-id').append(html);
                    $('#global-sel-id').append('</tbody>');
                    $('#global-modal').modal('show');
                }else{
                    jAlert('KODE PT KOSONG!','Warning');
                }
            }
        });
    });

    $(document).on('click',"button[id^='btn-maintenance-report2']" ,function() {
       var kode_pt = $("#kode_pt").val();
        if (typeof kode_pt === "undefined" || kode_pt.length == 0) {
             jAlert('Site belum diisi!','warning');
            return false;
        }
        var param = $.param({ 'kode_pt' :  kode_pt});
        $.ajax({ // ajax call starts
            type : 'POST',
            url: u_kode_maintenance, // JQuery loads serverside.php
            dataType: 'json', // Choosing a JSON datatype
            data: param,
            success: function(data) // Variable data contains the data we get from serverside
            {   
                var n = data.data.length;
                if (n != 0) {
                    $('#global-modal-label').text('Kode Maintenance');
                    $('#global-sel-id').html('');
                    $('#global-sel-id').append('<tbody>');
                    var html = "";
                    $.each(data.data, function(i,row){
                        html += '<tr>';
                        html += "<td>"+$.trim(row.kode_maintenance)+"</td>";
                        html += "<td >"+$.trim(row.nama_maintenance)+"</td>";
                        html += "</tr>";  
                    });
                    $('#global-sel-id').attr('modal','kode_maintenance_list_report2');
                    $('#global-sel-id').append(html);
                    $('#global-sel-id').append('</tbody>');
                    $('#global-modal').modal('show');
                }else{
                    jAlert('KODE PT KOSONG!','Warning');
                }
            }
        });
    });

 $(document).on('click',"button[id^='btn-status-prior']" ,function() {
        var index = $(this).closest('tr').attr('id');
        if (typeof index === "undefined") {
            var index = $(this).closest('tr').attr('index');
        }
        
        $.ajax({ // ajax call starts
            type : 'POST',
            url: u_prior, // JQuery loads serverside.php
            dataType: 'json', // Choosing a JSON datatype
            data: null,
            success: function(data) // Variable data contains the data we get from serverside
            {   
                var n = data.data.length;
                if (n != 0) {
                    $('#global-modal-label').text('Kode Prioritas');
                    $('#global-sel-id').html('');
                    $('#global-sel-id').append('<tbody>');
                    var html = "";
                    $.each(data.data, function(i,row){
                        html += '<tr>';
                        html += "<td>"+$.trim(row.kode_prioritas)+"</td>";
                        html += "<td >"+$.trim(row.keterangan)+"</td>";
                        html += "</tr>";  
                    });
                    $('#global-sel-id').attr('modal','prioritas_list'+index);
                    $('#global-sel-id').append(html);
                    $('#global-sel-id').append('</tbody>');
                    $('#global-modal').modal('show');
                }else{
                    jAlert('KODE PT KOSONG!','Warning');
                }
            }
        });
    });

     $(document).on('click', '#btn-asset-teknik' ,function() {
        var kode_pt = $("#kode_pt").val();
        var kode_pt = $("#kode_pt").val();
        if (typeof kode_pt === "undefined" || kode_pt.length == 0) {
             jAlert('Site belum diisi!','warning');
            return false;
        }
        var param = $.param({ 'kode_pt' :  kode_pt ,'dept' :  '2'});
        $.ajax({ // ajax call starts
            type : 'POST',
            url: u_asset, // JQuery loads serverside.php
            dataType: 'json', // Choosing a JSON datatype
            data: param,
            success: function(data) // Variable data contains the data we get from serverside
            {   
                var n = data.data.length;
                if (n != 0) {
                    $('#global-modal-label').text('Asset.');
                    $('#global-sel-id').html('');
                    $('#global-sel-id').append('<tbody>');
                    var html = "";
                    $.each(data.data, function(i,row){
                        html += '<tr>';
                        html += "<td>"+$.trim(row.no_asset)+"</td>";
                        html += "<td >"+$.trim(row.nama_barang)+"</td>";
                        html += "<td style='display:none'>"+$.trim(row.tanggal)+"</td>";
                        html += "<td style='display:none'>"+$.trim(row.status)+"</td>";
                        html += "</tr>";  
                    });
                    $('#global-sel-id').attr('modal','asset_list');
                    $('#global-sel-id').append(html);
                    $('#global-sel-id').append('</tbody>');
                    $('#global-modal').modal('show');
                }else{
                    jAlert('KODE PT KOSONG!','Warning');
                }
            }
        });
    });

});
