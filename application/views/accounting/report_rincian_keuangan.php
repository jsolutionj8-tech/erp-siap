<!-- untuk commit -->
<!-- Page-Level Demo Scripts - Notifications - Use for reference -->
<script type="text/javascript">
var u_site = '<?php echo site_url("payroll/getSiteList"); ?>';
var u_perk = '<?php echo site_url("accounting/get_kode_perkiraan"); ?>';
</script>

<script src="<?php echo base_url();?>js/main/main.js"></script>
<script>
$(document).ready(function() {

     $(document).on('click',"button[id^='btn-bulan']" ,function() {
        showAllrow("global-sel-id");
        $('#global-modal-label').text('Bulan');
        $('#global-sel-id').html('');
        $('#global-sel-id').append('<tbody>');
        var bagian = ['Januari','Februari','Maret','April','Mei','Juni','Juli','Agustus','September','Oktober','November','Desember'];
        for (var i = 1; i <= 12; i++) {
            if (i <10) {
                $('#global-sel-id').append('<tr><td>0'+i+'</td><td>'+bagian[i-1]+'</td></tr>');
            }else{
                $('#global-sel-id').append('<tr><td>'+i+'</td><td>'+bagian[i-1]+'</td></tr>');
            }
        };
        $('#global-sel-id').append('</tbody>');
        $('#global-modal').modal('show');
        $('#global-sel-id').attr('modal','list_bulan');
    });

    $("#btn-perkiraan").click(function() {
        showAllrow("global-sel-id");
        var site_id = $('#input-site-id').val();
        if (typeof site_id === "undefined" || site_id.length == 0) {
            jAlert('Site kosong!', 'Warning');
            return false;
        }else{
            var url = '<?php echo site_url("accounting/get_list_perkiraan"); ?>';
            var dor   = new Array;
            var param = $.param({ 'site-id' : site_id, 'level': '3' });

            $.ajax({ // ajax call starts
                type : 'POST',
                url: url, // JQuery loads serverside.php
                dataType: 'json', // Choosing a JSON datatype
                data: param,
                success: function(data) // Variable data contains the data we get from serverside
                {   
                    var n = data.data.length;
                    if (n != 0) {
                        $('#global-modal-label').text('PERKIRAAN LIST');
                        $('#global-sel-id').html('');
                        $('#global-sel-id').append('<tbody>');
                        var html = "";
                        $.each(data.data, function(i,row){
                            dor["kode_perkiraan"]   = $.trim(row.kode_perkiraan);
                            dor["nama_perkiraan"]   = $.trim(row.nama_perkiraan);
                            dor["level"]   = $.trim(row.level);

                            html += "<tr><td>"+dor["kode_perkiraan"]+"</td>"
                                    +"<td>"+dor["nama_perkiraan"]+"</td>"
                                    +"<td style='display:none;'>"+dor["level"]+"</td></tr>";
                        });
                        
                        $('#global-sel-id').attr('modal','perkiraan_list');
                        $('#global-sel-id').append(html);
                        $('#global-sel-id').append('</tbody>');
                        $('#global-modal').modal('show');
                        
                    }else{
                        jAlert('LIST PERKIRAAN KOSONG!', 'Warning');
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
                var url = '<?php echo site_url("accounting/get_periode_akuntansi"); ?>/';
                var param = $.param({ 'site-id' : $.trim(row[0]) });
                $.ajax({ // ajax call starts
                    type: 'POST',
                    url: url, // JQuery loads serverside.php
                    dataType: 'json', // Choosing a JSON datatype
                    data: param,
                    success: function(data) // Variable data contains the data we get from serverside
                    { 
                        var n = data.data.length;
                        if (n != 0) {
                            $.each(data.data, function(i,row){
                                var bulan  = $.trim(row.bulan);
                                var tahun  = $.trim(row.tahun); 
                                $("#month").val(bulan);
                                $("#year").val(tahun);
                            });
                        }
                        $('#input-site-id').val($.trim(row[0]));
                        get_site_name('<?php echo site_url("accounting/get_accounting_pt_name"); ?>',$.trim(row[0]),$.trim(row[1]));
                        
                        var bagian = ['Januari','Februari','Maret','April','Mei','Juni','Juli','Agustus','September','Oktober','November','Desember'];
                        var i = parseInt($("#month").val());
                        $("#bulan1-name").val(bagian[i-1]);
                        $('#global-modal').modal('hide');
                    }
                });   
            }
        }else if (modal == 'list_bulan') {
            if (typeof row[0] !== "undefined") {
                $('#month').val($.trim(row[0]));
                $('#bulan1-name').val($.trim(row[1]));
                $('#global-modal').modal('hide');
            }
        }else if (modal == 'perkiraan_list') {
            if (typeof row[0] !== "undefined") {
                $('#kdperk-id').val($.trim(row[0]));
                $('#kdperk-name').val($.trim(row[1]));
                $('#global-modal').modal('hide');
            }
        }
    });    
});

function rep_prerequisites(mod){
    var site_id = $('#input-site-id').val();
    if (typeof site_id === "undefined" || site_id.length == 0) {
        jAlert('KODE PT KOSONG!','Warning');
        return false;
    }
}  
</script>
<!-- untuk commit -->
<!-- Page-Level Demo Scripts - Notifications - Use for reference -->
<h1 class="page-header">Rincian Keuangan</h1>
<h5><a href="<?php echo site_url('accounting');?>">Accounting</a> / Rincian Keuangan</h5>
<div class="panel panel-default">
    <div class="panel-heading">
        <div class="row">
            <div class="col-sm-12 col-md-12 col-lg-12 col-xs-12">
                <div class="form-inline">
                    <center>
                        <label style="font-size:24px;" class="header-label">Rincian Keuangan</label>
                    </center>
                </div>
            </div>
        </div>
    </div>
    <div class="panel-body">
        <div class="backdrop"></div><div class="modals"><img src="<?php echo base_url();?>/img/loading.gif" alt="" title="" /></div>
        <form role="form" method="POST" action="<?php echo site_url('accounting/cetak_rincian_keuangan'); ?>"  method="POST" target="_blank" class="report_form">
            <!--##-->
            <input id="modul" value="acc:laporan_keuangan" style="display:none;"/>
            <input name="is_report" value="yes" style="display:none;"/>
            <!--##-->
            <div class="row-fluid">
                <div id="head-modul">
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
                            <div class="col-sm-4 col-md-4 col-lg-4 col-xs-4">
                                <label>Bulan</label>
                                <div class="input-group custom-search-form">
                                    <input class="form-control" id="month"  name="bulan1-id" value="01">
                                    <span class="input-group-btn">
                                        <button id="btn-bulan1" class="btn btn-default" type="button">
                                            <i class="fa fa-chevron-down"></i>
                                        </button>
                                    </span>
                                </div>
                            </div>
                            <div class="col-sm-4 col-md-4 col-lg-4 col-xs-4">
                                <label>&nbsp;</label>
                                <div class="form-group">
                                    <input class="form-control" readonly="readonly" id="bulan1-name" value="Januari">
                                </div>
                            </div>
                            <div class="col-sm-4 col-md-4 col-lg-4 col-xs-4">
                                <label>Tahun</label>
                                <input id="year" name="tahun-id" class="form-control" value="<?php echo date('Y'); ?>"/>
                            </div>
                        </div>
                    </div>
                    <!--LEFT COL-->
                    <div class="col-sm-6 col-md-6 col-lg-6 col-xs-6">
                        <div class="separator">&nbsp;</div>
                    </div>
                    <!-- BOTTOM COL -->
                    <div class="col-sm-12 col-md-12 col-lg-12 col-xs-12">
                        <div class="separator">&nbsp;</div>
                            <div class="row">
                                <div class="col-sm-2 col-md-3 col-lg-2 col-xs-2">
                                    <label>Kode Perkiraan</label>
                                    <div class="input-group custom-search-form">
                                        <input class="form-control" id="kdperk-id" name="kdperk-id" value="">
                                        <span class="input-group-btn">
                                            <button id="btn-perkiraan" class="btn btn-default" type="button">
                                                <i class="fa fa-chevron-down"></i>
                                            </button>
                                        </span>
                                    </div>
                                </div>
                                <div class="col-sm-10 col-md-9 col-lg-10 col-xs-10">
                                    <label>&nbsp;</label>
                                    <div class="form-group">
                                        <input class="form-control" readonly="readonly" id="kdperk-name" name="kdperk-name">
                                    </div>
                                </div>
                            </div> 
                        </div>
                    <div class="row">&nbsp;</div>
                </div>
            </div>
            
            <div class="row">&nbsp;</div>
            <div>
                <div class="row">
                    <div class="col-sm-6 col-md-6 col-lg-6 col-xs-6">
                        <button id="btn-submit1" name="aksi" type="button" value="1" class="btn btn-primary btn-sm report-modal" data-toggle="tooltip" data-placement="top" title="Cetak ke Layar Rincian Keuangan">
                            <p class="fa fa-file-text" style="margin:0 0 0px;"></p>
                        </button>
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