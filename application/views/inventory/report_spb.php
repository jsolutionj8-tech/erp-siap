<script src="<?php echo base_url();?>js/main/global_modal.js"></script>
<script src="<?php echo base_url();?>js/main/global_component.js"></script>
<script>
$(document).ready(function() {
    $('#asset-container').show();
    $('#lokasi-container').hide();

    $("#btn-site").click(function() {
        showAllrow("global-sel-id");
        var url = '<?php echo site_url("payroll/getSiteList"); ?>';
        ajax_getURL('1',url); 
    });

    $("#btn-nomer").click(function() {
        showAllrow("global-sel-id");
        var site_id = $('#input-site-id').val();

        if (typeof site_id === "undefined" || site_id.length == 0) {
            jAlert('Site Kosong', 'Warning');
            return false;
        }

        var url = '<?php echo site_url("inventory/get_list_spb_rep"); ?>/'+site_id;
        ajax_getURL('2',url); 
    });
    
    $("#btn-lokasi").click(function() {
        showAllrow("global-sel-id");
        var url = '<?php echo site_url("inventory/get_list_lokasi"); ?>';
        ajax_getURL('3',url); 
    });

    $("#btn-asset").click(function() {
        showAllrow("global-sel-id");
        var site_id = $('#input-site-id').val();

        if (typeof site_id === "undefined" || site_id.length == 0) {
            jAlert('Site Kosong', 'Warning');
            return false;
        }
        var url = '<?php echo site_url("inventory/get_list_asset"); ?>/'+site_id;
        ajax_getURL('4',url); 
    });


    $("#btn-barcode1").click(function() {
        showAllrow("global-sel-id");
        var site_id = $('#input-site-id').val();
        var nomor_pr = $('#input-nomer-id').val();
        nomor_pr = nomor_pr.replace(/\//g,'_');
        if (typeof site_id === "undefined" || site_id.length == 0) {
            jAlert('Site Kosong', 'Warning');
            return false;
        }

        // if (typeof nomor_pr === "undefined" || nomor_pr.length == 0) {
        //     jAlert('Nomor PR Kosong', 'Warning');
        //     return false;
        // }

        if (nomor_pr == '') { 
            nomor_pr = ':'
        };
        var url = '<?php echo site_url("inventory/get_list_fpb_barcode"); ?>/'+site_id+'/'+nomor_pr+'/'+'1';
        ajax_getURL('5',url); 
    });

    $("#btn-barang1").click(function() {
        showAllrow("global-sel-id");
        var site_id = $('#input-site-id').val();
        var nomor_pr = $('#input-nomer-id').val();
        nomor_pr = nomor_pr.replace(/\//g,'_');
        if (typeof site_id === "undefined" || site_id.length == 0) {
            jAlert('Site Kosong', 'Warning');
            return false;
        }

        if (typeof nomor_pr === "undefined" || nomor_pr.length == 0) {
            jAlert('Nomor PR Kosong', 'Warning');
            return false;
        }

        if (nomor_pr == '') { 
            nomor_pr = ':'
        };
        var url = '<?php echo site_url("inventory/get_list_fpb_barang"); ?>/'+site_id+'/'+nomor_pr+'/'+'1';
        ajax_getURL('6',url); 
    });

    $("#input-barcode-id").change(function() {
        var barcode = $('#input-barcode-id').val();
        var site_id = $('#input-site-id').val();
        var nomor_pr = $('#input-nomer-id').val();
        nomor_pr = nomor_pr.replace(/\//g,'_');
        if (typeof site_id === "undefined" || site_id.length == 0) {
            jAlert('Site Kosong', 'Warning');
            return false;
        }

        if (typeof nomor_pr === "undefined" || nomor_pr.length == 0) {
            jAlert('Nomor PR Kosong', 'Warning');
            return false;
        }

        if (nomor_pr == '') { 
            nomor_pr = ':'
        };
        var url = '<?php echo site_url("inventory/get_list_fpb_barcode"); ?>/'+site_id+'/'+nomor_pr+'/'+'2'+'/'+barcode;
        ajax_getURL('7',url); 
    });

    $("#input-barang-id").change(function() {
        var barang = $('#input-barang-id').val();
        var site_id = $('#input-site-id').val();
        var nomor_pr = $('#input-nomer-id').val();
        nomor_pr = nomor_pr.replace(/\//g,'_');
        if (typeof site_id === "undefined" || site_id.length == 0) {
            jAlert('Site Kosong', 'Warning');
            return false;
        }

        if (typeof nomor_pr === "undefined" || nomor_pr.length == 0) {
            jAlert('Nomor PR Kosong', 'Warning');
            return false;
        }

        if (nomor_pr == '') { 
            nomor_pr = ':'
        };
        var url = '<?php echo site_url("inventory/get_list_fpb_barang"); ?>/'+site_id+'/'+nomor_pr+'/'+'2'+'/'+barang;
        ajax_getURL('8',url); 
    });

    $("#btn-bagian").click(function() {
        $('#global-modal-label').text('Bagian');
        $('#global-sel-id').html('');
        $('#global-sel-id').append('<tbody>');
        var bagian = ['TANAMAN','TEKNIK','UMUM','PABRIK','CSR','SEMUA'];
        for (var i = 1; i <= 6; i++) {
            $('#global-sel-id').append('<tr><td>'+i+'</td><td>'+bagian[i-1]+'</td></tr>');
        };
        $('#global-sel-id').append('</tbody>');
        $('#global-modal').modal('show');
        modalTipe = 7;
    });

    $("#input-bagian-id").change(function() {
        var bagian = ['TANAMAN','TEKNIK','UMUM','PABRIK','CSR','SEMUA'];
        change_container('2');
        if ($(this).val() == '1') {
            change_container('1');
            $('#input-bagian-name').val(bagian[0]);
        }else if ($(this).val() == '2') {
            $('#input-bagian-name').val(bagian[1]);
        }else if ($(this).val() == '3') {
            $('#input-bagian-name').val(bagian[2]);
        }else if ($(this).val() == '4') {
            $('#input-bagian-name').val(bagian[3]);
        }else if ($(this).val() == '5') {
            $('#input-bagian-name').val(bagian[4]);
        }else if ($(this).val() == '6') {
            $('#input-bagian-name').val(bagian[5]);
        }else{
            $('#input-bagian-name').val('');
        }
    });

    function reset_table(tipe){
        if (tipe == 3) {
            $('#input-lokasi-id').val('');
            $('#input-asset-id').val('');
        }else{
            if (tipe == 1) {
                $('#input-nomer-id').val('');
            };

            $('#input-nomer-id-id').val('');
            $('#input-barcode-id').val('');
            $('#input-barcode-name').val('');
            $('#input-barang-id').val('');
            $('#input-barang-name').val('');   
        }
    }

    $(document).on('click', '#global-sel-id tr' ,function() {
        var row = $(this).find('td').map(function() {
           return $(this).text();
        }).get();

        if (modalTipe == 1) {
            if (typeof row[3] !== "undefined") {
                $('#input-site-id').val($.trim(row[0]));
                $('#input-site-name').val($.trim(row[1]));
                reset_table(1);
                $('#global-modal').modal('hide');
            }
        }else if (modalTipe == 2) {
            if (typeof row[0] !== "undefined") {
                $('#input-nomer-id').val($.trim(row[0]));
                reset_table(2);
                $('#global-modal').modal('hide');
            }
        }else if (modalTipe == 3) {
            if (typeof row[0] !== "undefined") {
                $('#input-lokasi-id').val($.trim(row[0]));
                $('#global-modal').modal('hide');
            }
        }else if (modalTipe == 4) {
            if (typeof row[0] !== "undefined") {
                $('#input-asset-id').val($.trim(row[0]));
                $('#global-modal').modal('hide');
            }
        }else if (modalTipe == 5) {
            if (typeof row[0] !== "undefined") {
                $('#input-barcode-id').val($.trim(row[0]));
                $('#input-barcode-name').val($.trim(row[1]));
                $('#global-modal').modal('hide');
            }
        }else if (modalTipe == 6) {
            if (typeof row[0] !== "undefined") {
                $('#input-barang-id').val($.trim(row[0]));
                $('#input-barang-name').val($.trim(row[1]));
                $('#global-modal').modal('hide');
            }
        }else if (modalTipe == 7) {
            if (typeof row[0] !== "undefined") {
                $('#input-bagian-id').val($.trim(row[0]));
                $('#input-bagian-name').val($.trim(row[1]));
                change_container(1);
                reset_table(3);
                $('#global-modal').modal('hide');
            }
        }
    });

    function change_container(tipe){
        if (tipe == '1') {
            $('#lokasi-container').show();
            $('#asset-container').hide();
        }else{
            $('#lokasi-container').hide();
            $('#asset-container').show();
        }
    }
});

function ajax_getURL(tipe,url,array_data){
    $.ajax({ // ajax call starts
        url: url, // JQuery loads serverside.php
        dataType: 'json', // Choosing a JSON datatype
        data: null,
        success: function(data) // Variable data contains the data we get from serverside
        {       
            /* tipe 
            1=site, 2=nomor, 3=uang, 4=barcode, 5=jenis, 6=proses, 7=pm, 8=ktu, 9=gudang
            */
            /*modaltipe
            1=site, 2=nomor, 3=uang, 4=barcode, 5=jenis, 6=ktu, 7=gudang
            */
            var dor     =   new Array;
            if (tipe == '1') {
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
                    modalTipe = '1';  
                }else{
                    jAlert('Site kosong!', 'Warning');
                }
            }else if(tipe == '2'){
                var n = data.data.length;
                if (n != 0) {
                    $('#global-modal-label').text('List Nomor FPB');
                    $('#global-sel-id').html('');
                    $('#global-sel-id').append('<tbody>');
                    var html = "";
                    $.each(data.data, function(i,row){
                        $('#global-sel-id').append('<tr>'
                            +'<td>'+$.trim(row.no_fpb)+'</td>'
                            +'<td>'+$.trim(row.tgl_fpb)+'</td>'
                            +'<td>'+$.trim(row.nama)+'</td>'
                            +'</tr>');
                    });
                    $('#global-sel-id').append(html);
                    $('#global-sel-id').append('</tbody>');
                    $('#global-modal').modal('show');

                    modalTipe = '2';  
                }else{
                    jAlert('Tidak memiliki FPB', 'Warning');
                }
            }else if(tipe == '3'){
                var n = data.data.length;
                if (n != 0) {
                    $('#global-modal-label').text('List Lokasi');
                    $('#global-sel-id').html('');
                    $('#global-sel-id').append('<tbody>');
                    var html = "";
                    $.each(data.data, function(i,row){
                        $('#global-sel-id').append('<tr>'
                            +'<td>'+$.trim(row.lokasi)+'</td>'
                            +'</tr>');
                    });
                    $('#global-sel-id').append(html);
                    $('#global-sel-id').append('</tbody>');
                    $('#global-modal').modal('show');

                    modalTipe = '3';  
                }else{
                    jAlert('Tidak memiliki lokasi', 'Warning');
                }
            }else if(tipe == '4'){
                var n = data.data.length;
                if (n != 0) {
                    $('#global-modal-label').text('List Asset');
                    $('#global-sel-id').html('');
                    $('#global-sel-id').append('<tbody>');
                    var html = "";
                    $.each(data.data, function(i,row){
                        $('#global-sel-id').append('<tr>'
                            +'<td>'+$.trim(row.kode_barcode)+'</td>'
                            +'<td>'+$.trim(row.kode_jenis)+'</td>'
                            +'<td>'+$.trim(row.kode_barang)+'</td>'
                            +'<td>'+$.trim(row.nama_barang)+'</td>'
                            +'</tr>');
                    });
                    $('#global-sel-id').append(html);
                    $('#global-sel-id').append('</tbody>');
                    $('#global-modal').modal('show');

                    modalTipe = '4';  
                }else{
                    jAlert('Tidak memiliki Asset', 'Warning');
                }
            }else if(tipe == '5'){
                var n = data.data.length;
                if (n != 0) {
                    $('#global-modal-label').text('List Barcode Barang');
                    $('#global-sel-id').html('');
                    $('#global-sel-id').append('<tbody>');
                    var html = "";
                    $.each(data.data, function(i,row){
                        $('#global-sel-id').append('<tr>'
                            +'<td>'+$.trim(row.kode_barcode)+'</td>'
                            +'<td>'+$.trim(row.nama_barang)+'</td>'
                            +'</tr>');
                    });
                    $('#global-sel-id').append(html);
                    $('#global-sel-id').append('</tbody>');
                    $('#global-modal').modal('show');

                    modalTipe = '5';  
                }else{
                    jAlert('Tidak memiliki barcode', 'Warning');
                }
            }else if(tipe == '6'){
                var n = data.data.length;
                if (n != 0) {
                    $('#global-modal-label').text('List Jenis Barang');
                    $('#global-sel-id').html('');
                    $('#global-sel-id').append('<tbody>');
                    var html = "";
                    $.each(data.data, function(i,row){
                        $('#global-sel-id').append('<tr>'
                            +'<td>'+$.trim(row.kode_jenis)+'</td>'
                            +'<td>'+$.trim(row.nama_jenis)+'</td>'
                            +'</tr>');
                    });
                    $('#global-sel-id').append(html);
                    $('#global-sel-id').append('</tbody>');
                    $('#global-modal').modal('show');

                    modalTipe = '6';
                }else{
                    jAlert('Tidak memiliki jenis barang', 'Warning');
                }  
            }else if(tipe == '7'){
                var n = data.data.length;
                if (n != 0) {
                    $.each(data.data, function(i,row){
                        $('#input-barcode-name').val($.trim(row.nama_barang));
                    });
                }else{
                    $('#input-barcode-name').val('');
                }
            }else if(tipe == '8'){
                var n = data.data.length;
                if (n != 0) {
                    $.each(data.data, function(i,row){
                        $('#input-barang-name').val($.trim(row.nama_jenis));
                    });
                }else{
                    $('#input-barang-name').val('');
                }
            }
        }
    });  
}
</script>
<!-- untuk commit -->
<!-- Page-Level Demo Scripts - Notifications - Use for reference -->
<h1 class="page-header">Slip Permintaan Barang</h1>
<h5><a href="<?php echo site_url('inventory');?>">Inventory</a> / Slip Permintaan Barang</h5>
<div class="panel panel-default">
    <div class="panel-heading">
        <div class="row">
            <div class="col-sm-12 col-md-12 col-lg-12 col-xs-12">
                <div class="form-inline">
                    <center>
                        <label style="font-size:24px;">Slip Permintaan Barang</label>
                        <div class="form-group">
                            <div id="blok-key" class="col-sm-2 col-md-2 col-lg-2 col-xs-2" style="display:none;">
                                <img style="height:24px" src="<?php echo base_url();?>img/key.png">
                            </div>
                        </div>
                    </center>
                </div>
            </div>
        </div>
    </div>
    <div class="panel-body">
        <div class="backdrop"></div><div class="modals"><img src="<?php echo base_url();?>/img/loading.gif" alt="" title="" /></div>
        <form role="form" method="POST" action="<?php echo site_url('inventory/cetak_report_spb'); ?>" class="report_form" method="POST" target="_blank">
            <div class="row-fluid">
                <!--TOP COL-->
                <div class="col-sm-12 col-md-12 col-lg-12 col-xs-12">
                    <div class="pembungkus">
                        <div class="row">
                            <div class="col-sm-12 col-md-12 col-lg-12 col-xs-12">
                                <div class="form-inline" style="float:left;">
                                    <label>Status Closed : </label>
                                    <div class="form-group">
                                        <label class="radio-inline">
                                            <input type="radio" name="optionStatus" id="optionStatus1" value="1" checked>Open
                                        </label>
                                        <label class="radio-inline">
                                            <input type="radio" name="optionStatus" id="optionStatus2" value="2">Closed
                                        </label>
                                        <label class="radio-inline">
                                            <input type="radio" name="optionStatus" id="optionStatus3" value="3">Seluruhnya
                                        </label>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="separator">&nbsp;</div>
                    <div class="separator">&nbsp;</div>
                    
                </div>
                <!--LEFT COL-->
                <div class="col-sm-6 col-md-6 col-lg-6 col-xs-6">
                    <div class="row">
                        <div class="col-sm-4 col-md-5 col-lg-4 col-xs-5">
                            <label>PT / SITE</label>
                            <div class="input-group custom-search-form">
                                <input class="form-control" readonly="readonly" id="input-site-id" name="input-site-id">
                                <span class="input-group-btn">
                                    <button id="btn-site" class="btn btn-default" type="button">
                                        <i class="fa fa-chevron-down"></i>
                                    </button>
                                </span>
                            </div>
                        </div>
                        <div class="col-sm-8 col-md-7 col-lg-8 col-xs-8">
                            <label>&nbsp;</label>
                            <div class="form-group">
                                <input class="form-control" readonly="readonly" id="input-site-name">
                            </div>
                        </div>
                    </div>
                    <div class="separator">&nbsp;</div>
                    <div class="row">
                        <div class="col-sm-12 col-md-12 col-lg-12 col-xs-12">
                            <label>Nomor SPB.</label>
                            <div class="input-group custom-search-form">
                                <input id="input-nomer-id" name="input-nomer-id" value="" class="form-control">
                                <span class="input-group-btn">
                                    <button id="btn-nomer" class="btn btn-default" type="button">
                                        <i class="fa fa-chevron-down"></i>
                                    </button>
                                </span>
                            </div>
                        </div>
                    </div>
                    <div class="separator">&nbsp;</div>
                    <div class="row">
                        <div class="col-sm-4 col-md-5 col-lg-4 col-xs-4">
                            <label>Barcode</label>
                            <div class="input-group custom-search-form">
                                <input class="form-control" id="input-barcode-id" value="" name="input-barcode-id">
                                <span class="input-group-btn">
                                    <button id="btn-barcode1" class="btn btn-default" type="button">
                                        <i class="fa fa-chevron-down"></i>
                                    </button>
                                </span>
                            </div>
                        </div>
                        <div class="col-sm-8 col-md-7 col-lg-8 col-xs-8">
                            <label>&nbsp;</label>
                            <div class="form-group">
                                <input class="form-control" readonly="readonly" id="input-barcode-name" style="cursor:none !important; background-color:white !important;">
                            </div>
                        </div>
                    </div>
                    <div class="separator">&nbsp;</div>
                    <div class="row">
                        <div class="col-sm-4 col-md-5 col-lg-4 col-xs-4">
                            <label>Jenis Barang</label>
                            <div class="input-group custom-search-form">
                                <input class="form-control" id="input-barang-id" name="input-barang-id" value="">
                                <span class="input-group-btn">
                                    <button id="btn-barang1" class="btn btn-default" type="button">
                                        <i class="fa fa-chevron-down"></i>
                                    </button>
                                </span>
                            </div>
                        </div>
                        <div class="col-sm-8 col-md-7 col-lg-8 col-xs-8">
                            <label>&nbsp;</label>
                            <div class="form-group">
                                <input class="form-control" readonly="readonly" id="input-barang-name" style="cursor:none !important; background-color:white !important;">
                            </div>
                        </div>
                    </div> 
                </div>
                <!--LEFT COL-->
                <div class="col-sm-6 col-md-6 col-lg-6 col-xs-6">
                    <div class="row">
                        <div class="col-sm-4 col-md-5 col-lg-4 col-xs-4">
                            <div class="form-group">
                                <label>Lokasi</label>
                                <div class="input-group custom-search-form">
                                    <input class="form-control" id="input-bagian-id" name="input-bagian-id" value="6">
                                    <span class="input-group-btn">
                                        <button id="btn-bagian" class="btn btn-default" type="button">
                                            <i class="fa fa-chevron-down"></i>
                                        </button>
                                    </span>
                                </div>
                            </div>
                        </div>
                        <div class="col-sm-8 col-md-7 col-lg-8 col-xs-8">
                            <label>&nbsp;</label>
                            <div class="form-group">
                                <input class="form-control" readonly="readonly" id="input-bagian-name" style="cursor:none !important; background-color:white !important;" value="SEMUA">
                            </div>
                        </div>
                    </div>
                    <div class="separator">&nbsp;</div>
                    <div class="row">
                        <div class="col-sm-6 col-md-6 col-lg-6 col-xs-6" id='asset-container'>
                            <div class="form-group">
                                <label>No. Asset</label>
                                <div class="input-group custom-search-form">
                                    <input class="form-control" id="input-asset-id" name="input-asset-id" value="">
                                    <span class="input-group-btn">
                                        <button id="btn-asset" class="btn btn-default" type="button">
                                            <i class="fa fa-chevron-down"></i>
                                        </button>
                                    </span>
                                </div>
                            </div>
                        </div>
                        <div class="col-sm-6 col-md-6 col-lg-6 col-xs-6" id='lokasi-container'>
                            <div class="form-group">
                                <label>Lokasi</label>
                                <div class="input-group custom-search-form">
                                    <input class="form-control" id="input-lokasi-id" name="input-lokasi-id" value="">
                                    <span class="input-group-btn">
                                        <button id="btn-lokasi" class="btn btn-default" type="button">
                                            <i class="fa fa-chevron-down"></i>
                                        </button>
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="separator">&nbsp;</div>
                    <div class="row">
                        <div class="col-sm-4 col-md-5 col-lg-4 col-xs-4">
                            <label>Periode SPB.</label>
                            <input id="input-periode1" name="input-periode1" class="form-control datetime" value="<?php echo date('01/m/Y'); ?>"/>
                        </div>
                        <div class="col-sm-1 col-md-2 col-lg-1 col-xs-1" style="padding-top:25px;">
                            <label>&nbsp;</label>
                            <label>s.d</label>
                        </div>
                        <div class="col-sm-4 col-md-5 col-lg-4 col-xs-4">
                            <label>&nbsp;</label>
                            <input id="input-periode2" name="input-periode2" class="form-control datetime" value="<?php echo date('d/m/Y'); ?>"/>
                        </div>
                    </div>
                </div>
            </div>
            <div class="row">&nbsp;</div>
            <div class="row">&nbsp;</div>
            <div style="padding-left:15px;">
                <div class="row">
                    <div class="col-sm-6 col-md-6 col-lg-6 col-xs-6">
                        <button id="btn-submit1" name="tipe" value="1" type="button" class="btn btn-primary report-modal" title="Cetak Rekap SPB" ><p class="fa fa-file-text" style="margin:0 0 0px;"></p></button>
                        <button id="btn-submit2" name="tipe" value="2" type="button" class="btn btn-primary report-modal" style="margin-left:5px;" title="Cetak SPB"><p class="fa fa-file-text" style="margin:0 0 0px;"></p></button>
                        <button id="btn-submit2" name="tipe" value="3" type="button" class="btn btn-primary report-modal" style="margin-left:5px;" title="Cetak Detail SPB"><p class="fa fa-file-text" style="margin:0 0 0px;"></p></button>
                    </div>
                </div>
            </div>
        </form>         
    </div>
</div>

<!-- Modal -->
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