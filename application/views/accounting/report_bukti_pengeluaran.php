<!-- untuk commit -->
<!-- Page-Level Demo Scripts - Notifications - Use for reference -->
<script type="text/javascript">
var u_site = '<?php echo site_url("payroll/getSiteList"); ?>';
var u_akt = '<?php echo site_url("accounting/get_kode_aktivitas"); ?>';
var u_perk = '<?php echo site_url("accounting/get_kode_perkiraan"); ?>';
var u_post = '<?php echo site_url("setup/getUserId"); ?>';
var u_lokasi = '<?php echo site_url("landclear/get_lokasi_list"); ?>';
</script>

<script src="<?php echo base_url();?>js/main/main.js"></script>
<script>
$(document).ready(function() {

    $(document).on('click',"button[id^='btn-transaksi']" ,function() {
        showAllrow("global-sel-id");
        var site_id = $('#input-site-id').val();
        if (typeof site_id === "undefined" || site_id.length == 0) {
            jAlert('KODE PT KOSONG!','Warning');
            return false;
        }else{
            var url = '<?php echo site_url("accounting/get_no_transaksi"); ?>';
            var param = $.param({ 'site' : site_id });
            var index = $(this).attr('id').replace('btn-transaksi','');

            $.ajax({ // ajax call starts
                type : 'POST',
                url: url, // JQuery loads serverside.php
                dataType: 'json', // Choosing a JSON datatype
                data: param,
                success: function(data) // Variable data contains the data we get from serverside
                {   
                    var n = data.data.length;
                    if (n != 0) {
                        $('#global-modal-label').text('TRANSAKSI LIST');
                        $('#global-sel-id').html('');
                        $('#global-sel-id').append('<tbody>');
                        var html = "";
                        $.each(data.data, function(i,row){
                            html += '<tr>';
                            html += "<td>"+$.trim(row.no_transaksi)+"</td>";
                            html += "</tr>"; 
                        });
                        
                        $('#global-sel-id').attr('modal','transaksi_list'+index);
                        $('#global-sel-id').append(html);
                        $('#global-sel-id').append('</tbody>');
                        $('#global-modal').modal('show');
                        
                    }else{
                        jAlert('LIST TRANSAKSI KOSONG!', 'Warning');
                    }
                }
            });
        }
    });

    $("#btn-trans").click(function() {
        showAllrow("global-sel-id");
        var status = $('input[id^="optionStatus"]:checked').val();
        var url = '<?php echo site_url("accounting/get_setup_pp"); ?>';
        var param = $.param({ 'status' : status });

        $.ajax({ // ajax call starts
            type : 'POST',
            url: url, // JQuery loads serverside.php
            dataType: 'json', // Choosing a JSON datatype
            data: param,
            success: function(data) // Variable data contains the data we get from serverside
            {   
                var n = data.data.length;
                if (n != 0) {
                    $('#global-modal-label').text('SETUP LIST');
                    $('#global-sel-id').html('');
                    $('#global-sel-id').append('<tbody>');
                    var html = "";
                    $.each(data.data, function(i,row){
                        html += "<tr><td>"+$.trim(row.kode_transaksi)+"</td>"
                                +"<td>"+$.trim(row.nama_transaksi)+"</td></tr>";
                    });
                    
                    $('#global-sel-id').attr('modal','setup_list'+index);
                    $('#global-sel-id').append(html);
                    $('#global-sel-id').append('</tbody>');
                    $('#global-modal').modal('show');
                    
                }else{
                    jAlert('LIST SETUP KOSONG!', 'Warning');
                }
            }
        });
    });

    $("#btn-keterangan").click(function() {
        showAllrow("global-sel-id");
        var site_id = $('#input-site-id').val();
        if (typeof site_id === "undefined" || site_id.length == 0) {
            jAlert('KODE PT KOSONG!','Warning');
            return false;
        }else{
            var url = '<?php echo site_url("accounting/get_bpu_keterangan"); ?>';
            var param = $.param({ 'site' : site_id });

            $.ajax({ // ajax call starts
                type : 'POST',
                url: url, // JQuery loads serverside.php
                dataType: 'json', // Choosing a JSON datatype
                data: param,
                success: function(data) // Variable data contains the data we get from serverside
                {   
                    var n = data.data.length;
                    if (n != 0) {
                        $('#global-modal-label').text('KETERANGAN LIST');
                        $('#global-sel-id').html('');
                        $('#global-sel-id').append('<tbody>');
                        var html = "";
                        $.each(data.data, function(i,row){
                            html += '<tr>';
                            html += "<td>"+$.trim(row.keterangan)+"</td>";
                            html += "</tr>"; 
                        });
                        
                        $('#global-sel-id').attr('modal','keterangan_list');
                        $('#global-sel-id').append(html);
                        $('#global-sel-id').append('</tbody>');
                        $('#global-modal').modal('show');
                        
                    }else{
                        jAlert('LIST KETERANGAN KOSONG!', 'Warning');
                    }
                }
            }); 
        }
    });


    $(document).on('click', '#global-sel-id tr' ,function() {
        var row = $(this).find('td').map(function() {
           return $(this).text();
        }).get();
        var modal = $('#global-sel-id').attr('modal');
        if (modal == 'site_list') {
            if (typeof row[0] !== "undefined") {
                $('#input-site-id').val($.trim(row[0]));
                get_site_name('<?php echo site_url("accounting/get_accounting_pt_name"); ?>',$.trim(row[0]),$.trim(row[1]));
                $('#global-modal').modal('hide');
            }
        }else if (modal == 'setup_list') {
            if (typeof row[0] !== "undefined") {
                $('#trans-id').val($.trim(row[0]));
                $('#trans-name').val($.trim(row[1]));
                $('#global-modal').modal('hide');
            }
        }else if (modal == 'bagian_list') {
            if (typeof row[0] !== "undefined") {
                $('#dept-id').val($.trim(row[0]));
                $('#dept-name').val($.trim(row[1]));
                $('#global-modal').modal('hide');
            }
        }else if (modal == 'perkiraan_list') {
            if (typeof row[0] !== "undefined") {
                $('#kdperk-id').val($.trim(row[0]));
                $('#kdperk-name').val($.trim(row[1]));
                $('#global-modal').modal('hide');
            }
        }else if (modal == 'aktivitas_list') {
            if (typeof row[0] !== "undefined") {
                $('#kdakt-id').val($.trim(row[0]));
                $('#kdakt-name').val($.trim(row[1]));
                $('#global-modal').modal('hide');
            }
        }else if (modal == 'posting_list') {
            if (typeof row[0] !== "undefined") {
                $('#posting-id').val($.trim(row[1]));
                $('#posting-name').val($.trim(row[2]));
                $('#global-modal').modal('hide');
            }
        }else if (modal == 'lokasi_list') {
            if (typeof row[0] !== "undefined") {
                $('#lokasi-id').val($.trim(row[1]));
                $('#global-modal').modal('hide');
            }
        }else if (modal == 'keterangan_list') {
            if (typeof row[0] !== "undefined") {
                $('#keterangan-id').val($.trim(row[0]));
                $('#global-modal').modal('hide');
            }
        }else if (modal.indexOf('transaksi_list') >= 0) {
            if (typeof row[0] !== "undefined") {
                var index = modal.replace('transaksi_list','');
                $('#transaksi'+index+'-id').val($.trim(row[0]));
                $('#global-modal').modal('hide');
            }
        }
    });    
});
</script>
<!-- untuk commit -->
<!-- Page-Level Demo Scripts - Notifications - Use for reference -->
<h1 class="page-header">Report Bukti Penerimaan / Pengeluaran</h1>
<h5><a href="<?php echo site_url('inventory');?>">Inventory</a> / Report Bukti Penerimaan / Pengeluaran</h5>
<div class="panel panel-default">
    <div class="panel-heading">
        <div class="row">
            <div class="col-sm-12 col-md-12 col-lg-12 col-xs-12">
                <div class="form-inline">
                    <center>
                        <label style="font-size:24px;" class="header-label">Report Bukti Penerimaan / Pengeluaran</label>
                    </center>
                </div>
            </div>
        </div>
    </div>
    <div class="panel-body">
        <div class="backdrop"></div><div class="modals"><img src="<?php echo base_url();?>/img/loading.gif" alt="" title="" /></div>
        <form role="form" method="POST" action="<?php echo site_url('accounting/cetak_bukti_pengeluaran'); ?>"  method="POST" target="_blank" class="report_form">
            <!--##-->
            <div class="row-fluid">
                <div id="head-modul">
                    <input name="is_report" value="yes" style="display:none;"/>
                    <!--TOP COL-->
                    <div class="col-sm-12 col-md-12 col-lg-12 col-xs-12">
                        <div class="pembungkus">
                            <div class="row">
                                <div class="col-sm-10 col-md-12 col-lg-10 col-xs-10">
                                    <div class="form-inline" style="float:left;">
                                        <label>Status : </label>
                                        <div class="form-group">
                                            <label class="radio-inline">
                                                <input type="radio" name="optionStatus" id="optionStatus1" value="1" checked>Penerimaan
                                            </label>
                                            <label class="radio-inline">
                                                <input type="radio" name="optionStatus" id="optionStatus2" value="2">Pengeluaran
                                            </label>
                                            <label class="radio-inline">
                                                <input type="radio" name="optionStatus" id="optionStatus2" value="3">Semua
                                            </label>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="separator" style="margin-top:17px;">&nbsp;</div>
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
                                    <input class="form-control n_need" readonly="readonly" id="input-site-name">
                                </div>
                            </div>
                        </div>
                    </div>
                    <!--LEFT COL-->
                    <div class="col-sm-6 col-md-6 col-lg-6 col-xs-6">
                        <div class="separator">&nbsp;</div>
                        <div class="row">
                            <div class="col-sm-11 col-md-10 col-lg-11 col-xs-11">
                                <label>No Transaksi</label>
                                <div class="input-group custom-search-form">
                                    <input class="form-control n_need" id="transaksi1-id" name="transaksi1-id">
                                    <span class="input-group-btn">
                                        <button id="btn-transaksi1" class="btn btn-default" type="button">
                                            <i class="fa fa-chevron-down"></i>
                                        </button>
                                    </span>
                                </div>
                            </div>
                            <div class="col-sm-1 col-md-1 col-lg-1 col-xs-1" style="padding-top:5px;">
                                <label>&nbsp;</label>
                                <div class="input-group custom-search-form">s.d</div>
                            </div>
                        </div>
                        <div class="separator">&nbsp;</div>
                        <div class="row">
                            <div class="col-sm-4 col-md-6 col-lg-4 col-xs-4">
                                <label>Tanggal.</label>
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
                        <div class="row">
                            <div class="col-sm-4 col-md-4 col-lg-4 col-xs-4">
                                <label>Dept</label>
                                <div class="input-group custom-search-form">
                                    <input class="form-control" id="dept-id" name="dept-id" value="6">
                                    <span class="input-group-btn">
                                        <button id="btn-bagian" class="btn btn-default" type="button">
                                            <i class="fa fa-chevron-down"></i>
                                        </button>
                                    </span>
                                </div>
                            </div>
                            <div class="col-sm-4 col-md-4 col-lg-4 col-xs-4">
                                <label>&nbsp;</label>
                                <div class="form-group">
                                    <input class="form-control n_need" readonly="readonly" id="dept-name" value="SEMUA">
                                </div>
                            </div>
                            <div class="col-sm-4 col-md-4 col-lg-4 col-xs-4">
                                <label>Kode Lokasi</label>
                                <div class="input-group custom-search-form">
                                    <input class="form-control n_need" id="lokasi-id" name="lokasi-id" value="">
                                    <span class="input-group-btn">
                                        <button id="btn-lokasi" class="btn btn-default" type="button">
                                            <i class="fa fa-chevron-down"></i>
                                        </button>
                                    </span>
                                </div>
                            </div>
                        </div>
                        <div class="separator">&nbsp;</div>
                        <div class="row">
                            <div class="col-sm-4 col-md-6 col-lg-4 col-xs-4">
                                <label>Kode Perkiraan</label>
                                <div class="input-group custom-search-form">
                                    <input class="form-control n_need" id="kdperk-id" name="kdperk-id" value="">
                                    <span class="input-group-btn">
                                        <button id="btn-perk" class="btn btn-default" type="button">
                                            <i class="fa fa-chevron-down"></i>
                                        </button>
                                    </span>
                                </div>
                            </div>
                            <div class="col-sm-8 col-md-6 col-lg-8 col-xs-8">
                                <label>&nbsp;</label>
                                <div class="form-group">
                                    <input class="form-control n_need" readonly="readonly" id="kdperk-name">
                                </div>
                            </div>
                        </div>
                        <div class="separator">&nbsp;</div>
                        <div class="row">
                            <div class="col-sm-4 col-md-6 col-lg-4 col-xs-4">
                                <label>ID Posting</label>
                                <div class="input-group custom-search-form">
                                    <input class="form-control n_need" id="posting-id" name="posting-id" value="">
                                    <span class="input-group-btn">
                                        <button id="btn-posting" class="btn btn-default" type="button">
                                            <i class="fa fa-chevron-down"></i>
                                        </button>
                                    </span>
                                </div>
                            </div>
                            <div class="col-sm-8 col-md-6 col-lg-8 col-xs-8">
                                <label>&nbsp;</label>
                                <div class="form-group">
                                    <input class="form-control n_need" readonly="readonly" id="posting-name">
                                </div>
                            </div>
                        </div>  
                    </div>
                    <!--LEFT COL-->
                    <div class="col-sm-6 col-md-6 col-lg-6 col-xs-6">
                        <div class="separator">&nbsp;</div>
                        <div class="row">
                            <div class="col-sm-12 col-md-12 col-lg-12 col-xs-12">
                                <label>&nbsp;</label>
                                <div class="input-group custom-search-form">
                                    <input class="form-control n_need" id="transaksi2-id" name="transaksi2-id">
                                    <span class="input-group-btn">
                                        <button id="btn-transaksi2" class="btn btn-default" type="button">
                                            <i class="fa fa-chevron-down"></i>
                                        </button>
                                    </span>
                                </div>
                            </div>
                        </div>
                        <div class="separator">&nbsp;</div>
                        <div class="row">
                            <div class="col-sm-4 col-md-6 col-lg-4 col-xs-4">
                                <label>Tanggal Realisasi.</label>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-sm-4 col-md-5 col-lg-4 col-xs-4">
                                <input id="tgl1" name="tgl1" class="form-control datetime" value=""/>
                            </div>
                            <div class="col-sm-1 col-md-2 col-lg-1 col-xs-1" style="padding-top:5px;">
                                <label>s.d</label>
                            </div>
                            <div class="col-sm-4 col-md-5 col-lg-4 col-xs-4">
                                <input id="tgl2" name="tgl2" class="form-control datetime" value=""/>
                            </div>
                        </div>
                        <div class="separator">&nbsp;</div>
                        <div class="row">
                            <div class="col-sm-4 col-md-6 col-lg-4 col-xs-4">
                                <label>Transaksi</label>
                                <div class="input-group custom-search-form">
                                    <input class="form-control n_need" id="trans-id" name="trans-id" value="">
                                    <span class="input-group-btn">
                                        <button id="btn-trans" class="btn btn-default" type="button">
                                            <i class="fa fa-chevron-down"></i>
                                        </button>
                                    </span>
                                </div>
                            </div>
                            <div class="col-sm-8 col-md-6 col-lg-8 col-xs-8">
                                <label>&nbsp;</label>
                                <div class="form-group">
                                    <input class="form-control n_need" readonly="readonly" id="trans-name">
                                </div>
                            </div>
                        </div>  
                        <div class="separator">&nbsp;</div>
                        <div class="row">
                            <div class="col-sm-4 col-md-6 col-lg-4 col-xs-4">
                                <label>Kode Activity</label>
                                <div class="input-group custom-search-form">
                                    <input class="form-control n_need" id="kdakt-id" name="kdakt-id" value="">
                                    <span class="input-group-btn">
                                        <button id="btn-akt" class="btn btn-default" type="button">
                                            <i class="fa fa-chevron-down"></i>
                                        </button>
                                    </span>
                                </div>
                            </div>
                            <div class="col-sm-8 col-md-6 col-lg-8 col-xs-8">
                                <label>&nbsp;</label>
                                <div class="form-group">
                                    <input class="form-control n_need" readonly="readonly" id="kdakt-name">
                                </div>
                            </div>
                        </div>
                        <div class="separator">&nbsp;</div>
                        <div class="row">
                            <div class="col-sm-4 col-md-5 col-lg-4 col-xs-4">
                                <label>Tanggal Posting</label>
                                <input id="date-posting1" name="date-posting1" class="form-control datetime" value=""/>
                            </div>
                            <div class="col-sm-1 col-md-1 col-lg-1 col-xs-1" style="padding-top:5px;">
                                <label>&nbsp;</label>
                                <div class="input-group custom-search-form">s.d</div>
                            </div>
                            <div class="col-sm-4 col-md-5 col-lg-4 col-xs-4">
                                <label>&nbsp;</label>
                                <input id="date-posting2" name="date-posting2" class="form-control datetime" value=""/>
                            </div>
                        </div> 
                    </div>
                    <!-- Bottom Container -->
                    <div class="col-sm-12 col-md-12 col-lg-12 col-xs-12">
                        <div class="row">
                            <div class="col-sm-12 col-md-12 col-lg-12 col-xs-12">
                                <label>Diberikan kepada</label>
                                <div class="input-group custom-search-form">
                                    <input class="form-control n_need" id="kepada-id" name="kepada-id">
                                    <span class="input-group-btn">
                                        <button id="btn-kepada" class="btn btn-default" type="button">
                                            <i class="fa fa-chevron-down"></i>
                                        </button>
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- Bottom Container -->
                    <div class="col-sm-12 col-md-12 col-lg-12 col-xs-12">
                        <div class="row">
                            <div class="col-sm-12 col-md-12 col-lg-12 col-xs-12">
                                <label>Keterangan</label>
                                <div class="input-group custom-search-form">
                                    <input class="form-control n_need" id="keterangan-id" name="keterangan-id">
                                    <span class="input-group-btn">
                                        <button id="btn-keterangan" class="btn btn-default" type="button">
                                            <i class="fa fa-chevron-down"></i>
                                        </button>
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="row">&nbsp;</div>
                    <div class="row">&nbsp;</div>
                </div>
                <div>
                    <div class="row">
                        <div class="col-sm-6 col-md-6 col-lg-6 col-xs-6">
                            <button id="cetak-action" type="button" tipe="1" class="btn btn-primary btn-sm" data-toggle="tooltip" data-placement="top" url="<?php echo site_url("accounting/cetak_bukti_pengeluaran"); ?>" title="Cetak Bukti Pengeluaran">
                                <p class="fa fa-file-text" style="margin:0 0 0px;"></p>
                            </button>
                            <button id="btn-cetak-ppk" type="button" value="2" class="btn btn-primary report-modal" data-toggle="tooltip" data-placement="top" title="Cetak PP ke Layar">
                                <p class="fa fa-file-text" style="margin:0 0 0px;"></p>
                            </button>
                            <button id="cetak-action" type="button" tipe="3" class="btn btn-primary" url="<?php echo site_url("accounting/cetak_bukti_pengeluaran"); ?>">
                                <p style="margin:0 0 0px;">Export ke EXCEL</p>
                            </button>
                            <button id="cetak-action" type="button" tipe="4" class="btn btn-primary" url="<?php echo site_url("accounting/cetak_bukti_pengeluaran"); ?>">
                                <p style="margin:0 0 0px;">Export ke EXCEL (sesuai jurnal)</p>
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