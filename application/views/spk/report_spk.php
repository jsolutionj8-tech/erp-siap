<script src="<?php echo base_url();?>js/construct_data.js"></script>
<script>
//test commat cammit
$(document).ready(function() {

    $("#btn-site").click(function() {
        showAllrow("global-sel-id");
        var url = '<?php echo site_url("payroll/getSiteList"); ?>';
        ajax_getURL('global>get_site_list',url);
    });

    $("#btn-ppk").click(function() {
        showAllrow("global-sel-id");
        var site_id = $('#input-site-id').val();
        if (typeof site_id === "undefined" || site_id.length == 0) {
            jAlert('Site kosong!', 'Warning');
            return false;
        }else{
            var url = '<?php echo site_url("spk/get_list_ppk"); ?>';
            ajax_getURL('spk:laporan_ppk>get_list_ppk',url,'',$.param({ 'site-id' : site_id }));
        }
    });

    $("#btn-spk").click(function() {
        showAllrow("global-sel-id");
        var site_id = $('#input-site-id').val();
        var n_ppk = $('#ppk-id').val();
        if (typeof site_id === "undefined" || site_id.length == 0) {
            jAlert('Site kosong!', 'Warning');
            return false;
        // }else if (typeof n_ppk === "undefined" || n_ppk.length == 0) {
        //     jAlert('PPK kosong!', 'Warning');
        //     return false;
        }else{
            var url = '<?php echo site_url("spk/get_list_spk"); ?>';
            ajax_getURL('spk:laporan_spk>get_list_spk',url,'',$.param({ 'site-id' : site_id, 'n_ppk' : n_ppk }));
        }
    });

    $("#btn-kontraktor").click(function() {
        showAllrow("global-sel-id");
        var site_id = $('#input-site-id').val();
        if (typeof site_id === "undefined" || site_id.length == 0) {
            jAlert('Site kosong!', 'Warning');
            return false;
        }else{
            var url = '<?php echo site_url("spk/get_list_kontraktor"); ?>';
            ajax_getURL('spk:trans_ppk>get_kontraktor_list',url,'',$.param({ 'site-id' : site_id }));
        }
    });

    $("#btn-pekerjaan").click(function() {
        showAllrow("global-sel-id");
        var site_id = $('#input-site-id').val();
        var dept = $('#dept-id').val();
        if (typeof site_id === "undefined" || site_id.length == 0) {
            jAlert('Site kosong!', 'Warning');
            return false;
        }else if (typeof dept === "undefined" || dept.length == 0) {
            jAlert('Department kosong!', 'Warning');
            return false;
        }else{
            var url = '<?php echo site_url("spk/get_list_pekerjaan"); ?>';
            ajax_getURL('spk:laporan_ppk>get_list_pekerjaan',url,'',$.param({ 'site-id' : site_id, 'dept' : dept }));
        }
    });

    $("#btn-lokasi").click(function() {
        showAllrow("global-sel-id");
        var site_id = $('#input-site-id').val();

        if (typeof site_id === "undefined" || site_id.length == 0) {
            jAlert('Site kosong!', 'Warning');
            return false;
        }else{
            var url = '<?php echo site_url("spk/get_list_lokasi"); ?>';
            ajax_getURL('spk:laporan_ppk>get_list_lokasi',url,'',$.param({ 'site-id' : site_id }));
        }
    });

    $("#btn-dept").click(function() {
        showAllrow("global-sel-id");
        $('#global-modal-label').text('Departemen');
        $('#global-sel-id').html('');
        $('#global-sel-id').append('<tbody>');
        var bagian = ['TANAMAN','TEKNIK','UMUM','PABRIK','CSR','SEMUA'];
        for (var i = 1; i <= 6; i++) {
            $('#global-sel-id').append('<tr><td>'+i+'</td><td>'+bagian[i-1]+'</td></tr>');
        };
        $('#global-sel-id').append('</tbody>');
        $('#global-modal').modal('show');
        $('#global-sel-id').attr('modal','dept_list');
    });

    $(document).on('click', '#global-sel-id tr' ,function() {
        var row = $(this).find('td').map(function() {
           return $(this).text();
        }).get();
        var modal = $('#global-sel-id').attr('modal');
        if (modal == 'site_list') {
            if (typeof row[0] !== "undefined") {
                $('#input-site-id').val($.trim(row[0]));
                var url = '<?php echo site_url("accounting/get_accounting_pt_name"); ?>/'+$.trim(row[0]);
                ajax_getURL('global>get_site_name',url,$.trim(row[1])); 
                $('#global-modal').modal('hide');
            }
        }else if (modal == 'ppk_list') {
            if (typeof row[0] !== "undefined") {
                $('#ppk-id').val($.trim(row[0]));
                $('#global-modal').modal('hide');
            }
        }else if (modal == 'spk_list') {
            if (typeof row[0] !== "undefined") {
                $('#spk-id').val($.trim(row[0]));
                $('#global-modal').modal('hide');
            }
        }else if (modal == 'kontraktor_list') {
            if (typeof row[0] !== "undefined") {
                $('#kontraktor-id').val($.trim(row[0]));
                $('#kontraktor-name').val($.trim(row[1]));
                $('#global-modal').modal('hide');
            }
        }else if (modal == 'pekerjaan_list') {
            if (typeof row[0] !== "undefined") {
                $('#pekerjaan-id').val($.trim(row[0]));
                $('#pekerjaan-name').val($.trim(row[1]));
                $('#global-modal').modal('hide');
            }
        }else if (modal == 'lokasi_list') {
            if (typeof row[0] !== "undefined") {
                $('#lokasi-id').val($.trim(row[0]));
                $('#global-modal').modal('hide');
            }
        }else if (modal == 'dept_list') {
            if (typeof row[0] !== "undefined") {
                $('#dept-id').val($.trim(row[0]));
                $('#dept-name').val($.trim(row[1]));
                $('#global-modal').modal('hide');
            }
        }
    });    
});
</script>
<!-- untuk commit -->
<!-- Page-Level Demo Scripts - Notifications - Use for reference -->
<h1 class="page-header">Surat Perintah Kerja</h1>
<h5><a href="<?php echo site_url('spk');?>">SPK</a> / Surat Perintah Kerja</h5>
<div class="panel panel-default">
    <div class="panel-heading">
        <div class="row">
            <div class="col-sm-12 col-md-12 col-lg-12 col-xs-12">
                <div class="form-inline">
                    <center>
                        <label style="font-size:24px;" class="header-label">Surat Perintah Kerja</label>
                    </center>
                </div>
            </div>
        </div>
    </div>
    <div class="panel-body">
        <div class="backdrop"></div><div class="modals"><img src="<?php echo base_url();?>/img/loading.gif" alt="" title="" /></div>
        <form role="form" method="POST" action="<?php echo site_url('spk/cetak_rep_spk'); ?>"  method="POST" class="report_form" target="_blank">
            <!--##-->
            <input id="modul" value="spk:laporan_spk" style="display:none;"/>
            <input name="is_report" value="yes" style="display:none;"/>
            <!--##-->
            <div class="row-fluid">
                <!--TOP COL-->
                <div class="col-sm-12 col-md-12 col-lg-12 col-xs-12">
                    <div class="row">
                        <div class="col-sm-2 col-md-3 col-lg-2 col-xs-2">
                            <label>PT / SITE</label>
                            <div class="input-group custom-search-form">
                                <input class="form-control" readonly="readonly" id="input-site-id" name="input-site-id" style="cursor:pointer !important; background-color:white !important;">
                                <span class="input-group-btn">
                                    <button id="btn-site" class="btn btn-default" type="button">
                                        <i class="fa fa-chevron-down"></i>
                                    </button>
                                </span>
                            </div>
                        </div>
                        <div class="col-sm-10 col-md-9 col-lg-10 col-xs-10">
                            <label>&nbsp;</label>
                            <div class="form-group">
                                <input class="form-control" readonly="readonly" id="input-site-name">
                            </div>
                        </div>
                    </div>

                </div>
                <!--LEFT COL-->
                <div class="col-sm-6 col-md-6 col-lg-6 col-xs-6">
                    <div class="separator">&nbsp;</div>
                    <div class="row">
                        <div class="col-sm-11 col-md-10 col-lg-11 col-xs-11">
                            <label>No PPK</label>
                            <div class="input-group custom-search-form">
                                <input class="form-control" id="ppk-id" name="ppk-id">
                                <span class="input-group-btn">
                                    <button id="btn-ppk" class="btn btn-default" type="button">
                                        <i class="fa fa-chevron-down"></i>
                                    </button>
                                </span>
                            </div>
                        </div>
                    </div>
                    <div class="separator">&nbsp;</div>
                    <div class="row">
                        <div class="col-sm-11 col-md-10 col-lg-11 col-xs-11">
                            <label>No SPK</label>
                            <div class="input-group custom-search-form">
                                <input class="form-control" id="spk-id" name="spk-id">
                                <span class="input-group-btn">
                                    <button id="btn-spk" class="btn btn-default" type="button">
                                        <i class="fa fa-chevron-down"></i>
                                    </button>
                                </span>
                            </div>
                        </div>
                    </div>
                    <div class="separator">&nbsp;</div>
                    <div class="row">
                        <div class="col-sm-4 col-md-6 col-lg-4 col-xs-4">
                            <label>Kode Kontraktor</label>
                            <div class="input-group custom-search-form">
                                <input class="form-control" id="kontraktor-id" name="kontraktor-id" value="">
                                <span class="input-group-btn">
                                    <button id="btn-kontraktor" class="btn btn-default" type="button">
                                        <i class="fa fa-chevron-down"></i>
                                    </button>
                                </span>
                            </div>
                        </div>
                        <div class="col-sm-8 col-md-6 col-lg-8 col-xs-8">
                            <label>&nbsp;</label>
                            <div class="form-group">
                                <input class="form-control" readonly="readonly" id="kontraktor-name">
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-sm-4 col-md-6 col-lg-4 col-xs-4">
                            <label>Detail Pekerjaan</label>
                            <div class="input-group custom-search-form">
                                <input class="form-control" id="pekerjaan-id" name="pekerjaan-id" value="">
                                <span class="input-group-btn">
                                    <button id="btn-pekerjaan" class="btn btn-default" type="button">
                                        <i class="fa fa-chevron-down"></i>
                                    </button>
                                </span>
                            </div>
                        </div>
                        <div class="col-sm-8 col-md-6 col-lg-8 col-xs-8">
                            <label>&nbsp;</label>
                            <div class="form-group">
                                <input class="form-control" readonly="readonly" id="pekerjaan-name">
                            </div>
                        </div>
                    </div>  
                </div>
                <!--RIGHT COL-->
                <div class="col-sm-6 col-md-6 col-lg-6 col-xs-6">
                    <div class="separator">&nbsp;</div>
                    <div class="row">
                        <div class="col-sm-4 col-md-4 col-lg-4 col-xs-4">
                            <label>Deptartment</label>
                            <div class="input-group custom-search-form">
                                <input class="form-control" id="dept-id" name="dept-id" value="6">
                                <span class="input-group-btn">
                                    <button id="btn-dept" class="btn btn-default" type="button">
                                        <i class="fa fa-chevron-down"></i>
                                    </button>
                                </span>
                            </div>
                        </div>
                        <div class="col-sm-4 col-md-4 col-lg-4 col-xs-4">
                            <label>&nbsp;</label>
                            <div class="form-group">
                                <input class="form-control" readonly="readonly" id="dept-name" value="SEMUA">
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-sm-4 col-md-6 col-lg-4 col-xs-4">
                            <label>Periode Kerja.</label>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-sm-4 col-md-5 col-lg-4 col-xs-4">
                            <input id="date1" name="date1" class="form-control datetime" value="<?php echo date('01/m/Y'); ?>"/>
                        </div>
                        <div class="col-sm-1 col-md-2 col-lg-1 col-xs-1" style="padding-top:5px;">
                            <label>s.d</label>
                        </div>
                        <div class="col-sm-4 col-md-5 col-lg-4 col-xs-4">
                            <input id="date2" name="date2" class="form-control datetime" value="<?php echo date('d/m/Y'); ?>"/>
                        </div>
                    </div>
                    <div class="separator">&nbsp;</div>
                    <div class="pembungkus" style="margin-top:15px;">
                        <div class="row">
                            <div class="col-sm-12 col-md-12 col-lg-12 col-xs-12">
                                <div class="form-inline pembungkus-lokasi" style="float:left;">
                                    <label>Status Kontrak &nbsp;&nbsp;&nbsp;&nbsp;: </label>
                                    <div class="form-group">
                                        <label class="radio-inline">
                                            <input type="radio" name="optionLokasi" id="optionStatus1" value="1" >Belum Selesai
                                        </label>
                                        <label class="radio-inline">
                                            <input type="radio" name="optionLokasi" id="optionStatus2" value="2">Sudah Selesai
                                        </label>
                                        <label class="radio-inline">
                                            <input type="radio" name="optionLokasi" id="optionStatus3" value="3" checked="checked">Semua
                                        </label>
                                    </div>
                                </div>
                            </div>
                        </div>
                       
                    </div>
                    <div class="separator">&nbsp;</div>
                    <div class="pembungkus" style="margin-top:15px;">
                        <div class="row">
                            <div class="col-sm-12 col-md-12 col-lg-12 col-xs-12">
                                <div class="form-inline pembungkus-lokasi" style="float:left;">
                                    <label>Lokasi Kontrak &nbsp;&nbsp;&nbsp;&nbsp;: </label>
                                    <div class="form-group">
                                        <label class="radio-inline">
                                            <input type="radio" name="lokasiKontrak" id="lokasiKontrak1" value="1" >HO
                                        </label>
                                        <label class="radio-inline">
                                            <input type="radio" name="lokasiKontrak" id="lokasiKontrak2" value="2">Site
                                        </label>
                                        <label class="radio-inline">
                                            <input type="radio" name="lokasiKontrak" id="lokasiKontrak3" value="" checked="checked">Semua
                                        </label>
                                    </div>
                                    <label style="margin-left:150px"> Status Retensi &nbsp;&nbsp;&nbsp;&nbsp;: </label>
                                    <div class="form-group">
                                        <label class="radio-inline">
                                            <input type="radio" name="r_retensi" id="r_retensi1" value="1">Belum
                                        </label>
                                        <label class="radio-inline">
                                            <input type="radio" name="r_retensi" id="r_retensi2" value="2">Sudah
                                        </label>
                                        <label class="radio-inline">
                                            <input type="radio" name="r_retensi" id="r_retensi" value="" checked="checked">Semua
                                        </label>
                                    </div>
                                </div>
                            </div>
                        </div>
                       
                    </div>

                </div>
                <!--RIGHT COL-->
                <div class="col-sm-12 col-md-12 col-lg-12 col-xs-12">
                    <div class="separator">&nbsp;</div>
                    <div class="row">
                        <div class="col-sm-6 col-md-6 col-lg-6 col-xs-6">
                            <button id="btn-report1" type="button" name="tipe" value="1" class="btn btn-primary report-modal" data-toggle="tooltip" data-placement="top"  title="Cetak ke Layar">
                                <p class="fa fa-file-text" style="margin:0 0 0px;"></p>
                            </button>
                            <button id="btn-report2" type="button" name="tipe" value="2" class="btn btn-primary report-modal" data-toggle="tooltip" data-placement="top"  title="Cetak ke Layar">
                                <p class="fa fa-file-text" style="margin:0 0 0px;"></p>
                            </button>
                            <button id="btn-report3" type="submit" name="tipe" value="3" class="btn btn-primary" data-toggle="tooltip" data-placement="top"  title="Cetak ke Layar">
                                <p class="fa fa-file-text" style="margin:0 0 0px;"></p>
                            </button>
                            <button id="btn-report4" type="submit" name="tipe" value="4" class="btn btn-primary" data-toggle="tooltip" data-placement="top"  title="Cetak ke Layar (retensi)">
                                <p class="fa fa-file-text" style="margin:0 0 0px;"></p>
                            </button>
                        </div>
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