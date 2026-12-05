<script>
$(document).ready(function() {
    function reset_text_field(level){
        if (level == '1') {
            $('#input-site-id').val('');
            $('#input-site-name').val('');
            $('#input-nomer-id').val('');
        }

        if (level == '2') {
            $('#input-nomer-id').val('');
        }

        $('#input-barcode-id').val('');
        $('#input-barcode-name').val('');
        $('#input-barang-id').val('');
        $('#input-barang-name').val('');
    }
    
    $(document).on('click',"input[id^='optionLokasi']" ,function() {
        reset_text_field(1);
    });

    $(document).on('click',"input[id^='optionJenis']" ,function() {
        reset_text_field(1);
    });
    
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

        var url = '<?php echo site_url("inventory/get_list_pr"); ?>/'+site_id;
        ajax_getURL('2',url); 
    });
    
    $("#btn-uang").click(function() {
        showAllrow("global-sel-id");
        var url = '<?php echo site_url("inventory/get_list_currency"); ?>//is_currency';
        ajax_getURL('3',url); 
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

        if (typeof nomor_pr === "undefined" || nomor_pr.length == 0) {
            jAlert('Nomor PR Kosong', 'Warning');
            return false;
        }

        if (nomor_pr == '') { 
            nomor_pr = ':'
        };

        var url = '<?php echo site_url("inventory/get_list_pr_barcode"); ?>/'+site_id+'/'+nomor_pr+'/'+'1';
        ajax_getURL('4',url); 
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

        var url = '<?php echo site_url("inventory/get_list_pr_barang"); ?>/'+site_id+'/'+nomor_pr+'/'+'1';
        ajax_getURL('5',url); 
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
        var url = '<?php echo site_url("inventory/get_list_pr_barcode"); ?>/'+site_id+'/'+nomor_pr+'/'+'2'+'/'+barcode;
        ajax_getURL('6',url); 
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
        var url = '<?php echo site_url("inventory/get_list_pr_barang"); ?>/'+site_id+'/'+nomor_pr+'/'+'2'+'/'+barang;
        ajax_getURL('7',url); 
    });

    $(document).on('click', '#global-sel-id tr' ,function() {
        var row = $(this).find('td').map(function() {
           return $(this).text();
        }).get();

        if (modalTipe == 1) {
            if (typeof row[3] !== "undefined") {
                $('#input-site-id').val($.trim(row[0]));
                $('#input-site-name').val($.trim(row[1]));
                reset_text_field(2);
                $('#global-modal').modal('hide');
            }
        }else if (modalTipe == 2) {
            if (typeof row[0] !== "undefined") {
                $('#input-nomer-id').val($.trim(row[0]));
                reset_text_field(3);
                $('#global-modal').modal('hide');
            }
        }else if (modalTipe == 3) {
            if (typeof row[0] !== "undefined") {
                $('#input-uang-id').val($.trim(row[0]));
                $('#global-modal').modal('hide');
            }
        }else if (modalTipe == 4) {
            if (typeof row[0] !== "undefined") {
                $('#input-barcode-id').val($.trim(row[0]));
                $('#input-barcode-name').val($.trim(row[1]));
                $('#global-modal').modal('hide');
            }
        }else if (modalTipe == 5) {
            if (typeof row[0] !== "undefined") {
                $('#input-barang-id').val($.trim(row[0]));
                $('#input-barang-name').val($.trim(row[1]));
                $('#global-modal').modal('hide');
            }
        }
    });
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
                    $('#global-modal-label').text('List Nomor PR');
                    $('#global-sel-id').html('');
                    $('#global-sel-id').append('<tbody>');
                    var html = "";
                    $.each(data.data, function(i,row){
                        $('#global-sel-id').append('<tr>'
                            +'<td>'+$.trim(row.no_pr)+'</td>'
                            +'<td>'+$.trim(row.tgl_pr)+'</td>'
                            +'</tr>');
                    });
                    $('#global-sel-id').append(html);
                    $('#global-sel-id').append('</tbody>');
                    $('#global-modal').modal('show');

                    modalTipe = '2';  
                }else{
                    jAlert('Tidak memiliki PR', 'Warning');
                }
            }else if(tipe == '3'){
                var n = data.data.length;
                if (n != 0) {
                    $('#global-modal-label').text('List Currency');
                    $('#global-sel-id').html('');
                    $('#global-sel-id').append('<tbody>');
                    var html = "";
                    $.each(data.data, function(i,row){
                        $('#global-sel-id').append('<tr>'
                            +'<td>'+$.trim(row.mata_uang)+'</td>'
                            +'</tr>');
                    });
                    $('#global-sel-id').append(html);
                    $('#global-sel-id').append('</tbody>');
                    $('#global-modal').modal('show');

                    modalTipe = '3';  
                }else{
                    jAlert('Tidak memiliki currency', 'Warning');
                }
            }else if(tipe == '4'){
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

                    modalTipe = '4';  
                }else{
                    jAlert('Tidak memiliki barcode', 'Warning');
                }
            }else if(tipe == '5'){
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

                    modalTipe = '5';
                }else{
                    jAlert('Tidak memiliki jenis barang', 'Warning');
                }  
            }else if(tipe == '6'){
                var n = data.data.length;
                if (n != 0) {
                    $.each(data.data, function(i,row){
                        $('#input-barcode-name').val($.trim(row.nama_barang));
                    });
                }else{
                    $('#input-barcode-name').val('');
                }
            }else if(tipe == '7'){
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
<h1 class="page-header">Report Permintaan Barang</h1>
<h5><a href="<?php echo site_url('inventory');?>">Inventory</a> / Report Permintaan Barang</h5>
<div class="panel panel-default">
    <div class="panel-heading">
        <div class="row">
            <div class="col-sm-12 col-md-12 col-lg-12 col-xs-12">
                <div class="form-inline">
                    <center>
                        <label style="font-size:24px;">Report Permintaan Barang</label>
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
        <form role="form" method="POST" action="<?php echo site_url('inventory/cetak_report_permintaan_barang'); ?>"  class="report_form"  target="_blank">
            <div class="row-fluid">
                <!--LEFT COL-->
                <div class="col-sm-6 col-md-6 col-lg-6 col-xs-6">
                    <div class="pembungkus">
                        <div class="row">
                            <div class="col-sm-10 col-md-10 col-lg-10 col-xs-10">
                                <div class="form-inline" style="float:left;">
                                    <label>Domisili : </label>
                                    <div class="form-group">
                                        <label class="radio-inline">
                                            <input type="radio" name="optionLokasi" id="optionLokasi1" value="1" checked>HO
                                        </label>
                                        <label class="radio-inline">
                                            <input type="radio" name="optionLokasi" id="optionLokasi2" value="2">SITE
                                        </label>
                                        <label class="radio-inline">
                                            <input type="radio" name="optionLokasi" id="optionLokasi3" value="3">Seluruhnya
                                        </label>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="separator">&nbsp;</div>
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
                            <label>Nomor PR.</label>
                            <div class="input-group custom-search-form">
                                <input id="input-nomer-id" name="input-nomer-id" class="form-control" value="">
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
                                <input class="form-control" id="input-barcode-id" name="input-barcode-id" value="">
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
                </div>
                <!--LEFT COL-->
                <div class="col-sm-6 col-md-6 col-lg-6 col-xs-6">
                    <div class="pembungkus">
                        <div class="row">
                            <div class="col-sm-12 col-md-12 col-lg-12 col-xs-12">
                                <div class="form-inline" style="float:left;">
                                    <label>Jenis Asset :</label>
                                    <div class="form-group">
                                        <label class="radio-inline">
                                            <input type="radio" name="optionJenis" id="optionJenis1" value="1" checked>Inventory
                                        </label>
                                        <label class="radio-inline">
                                            <input type="radio" name="optionJenis" id="optionJenis2" value="2">Asset
                                        </label>
                                        <label class="radio-inline">
                                            <input type="radio" name="optionJenis" id="optionJenis3" value="3">Seluruhnya
                                        </label>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="separator">&nbsp;</div>
                    <div class="row">
                        <div class="col-sm-4 col-md-4 col-lg-4 col-xs-4">
                            <div class="form-group">
                                <label>Mata Uang</label>
                                <div class="input-group custom-search-form">
                                    <input class="form-control" id="input-uang-id" name="input-uang-id" value="">
                                    <span class="input-group-btn">
                                        <button id="btn-uang" class="btn btn-default" type="button">
                                            <i class="fa fa-chevron-down"></i>
                                        </button>
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="separator">&nbsp;</div>
                    <div class="row">
                        <div class="col-sm-4 col-md-4 col-lg-4 col-xs-4">
                            <label>Periode PR.</label>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-sm-4 col-md-5 col-lg-4 col-xs-4">
                            <input id="input-periode1" name="input-periode1" class="form-control datetime" value="<?php echo date('01/m/Y'); ?>"/>
                        </div>
                        <div class="col-sm-1 col-md-2 col-lg-1 col-xs-1" style="padding-top:5px;">
                            <label>s.d</label>
                        </div>
                        <div class="col-sm-4 col-md-5 col-lg-4 col-xs-4">
                            <input id="input-periode2" name="input-periode2" class="form-control datetime" value="<?php echo date('d/m/Y'); ?>"/>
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
            </div>
            <div class="row">&nbsp;</div>
            <div class="row">&nbsp;</div>
            <div style="padding-left:15px;">
                <div class="row">
                    <div class="col-sm-6 col-md-6 col-lg-6 col-xs-6">
                        <button id="btn-submit1" name="tipe" value="1" type="button" class="btn btn-primary report-modal" title="Cetak Rekap PR" ><p class="fa fa-file-text" style="margin:0 0 0px;"></p></button>
                        <button id="btn-submit2" name="tipe" value="2" type="button" class="btn btn-primary report-modal" style="margin-left:5px;" title="Cetak Detail PR"><p class="fa fa-file-text" style="margin:0 0 0px;"></p></button>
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