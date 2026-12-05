<!-- untuk commit -->
<!-- Page-Level Demo Scripts - Notifications - Use for reference -->
<script type="text/javascript">
var u_site = '<?php echo site_url("payroll/getSiteList"); ?>';
</script>

<script src="<?php echo base_url();?>js/main/main.js"></script>
<script>
$(document).ready(function() {

    $(document).on('click',"button[id^='btn-bulan']" ,function() {
        showAllrow("global-sel-id");
        var index = $(this).attr('id').replace('btn-bulan','');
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
        $('#global-sel-id').attr('modal','list_bulan'+index);
    });

    $("#btn-xlevel").click(function() {
        showAllrow("global-sel-id");
        $('#global-modal-label').text('Level');
        $('#global-sel-id').html('');
        $('#global-sel-id').append('<tbody>');
        for (var i = 3; i <= 5; i++) {
            $('#global-sel-id').append('<tr><td>'+i+'</td></tr>');
        };
        $('#global-sel-id').append('</tbody>');
        $('#global-modal').modal('show');
        $('#global-sel-id').attr('modal','list_level');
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
        }else if (modal.indexOf('list_bulan') >= 0) {
            if (typeof row[0] !== "undefined") {
                var index = modal.replace('list_bulan','');
                $('#bulan'+index+'-id').val($.trim(row[0]));
                $('#global-modal').modal('hide');
            }
        }else if (modal == 'list_level') {
            if (typeof row[0] !== "undefined") {
                $('#level-id').val($.trim(row[0]));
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
<h1 class="page-header">Laba Rugi</h1>
<h5><a href="<?php echo site_url('accounting');?>">Accounting</a> / Laba Rugi</h5>
<div class="panel panel-default">
    <div class="panel-heading">
        <div class="row">
            <div class="col-sm-12 col-md-12 col-lg-12 col-xs-12">
                <div class="form-inline">
                    <center>
                        <label style="font-size:24px;" class="header-label">Laba Rugi</label>
                    </center>
                </div>
            </div>
        </div>
    </div>
    <div class="panel-body">
        <div class="backdrop"></div><div class="modals"><img src="<?php echo base_url();?>/img/loading.gif" alt="" title="" /></div>
        <form role="form" method="POST" action="<?php echo site_url('accounting/cetak_laba_rugi'); ?>"  target="_blank" class="report_form">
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
                                    <input class="form-control n_need" readonly="readonly" id="input-site-name">
                                </div>
                            </div>
                        </div>
                        <div class="separator">&nbsp;</div>
                        <div class="row">
                            <div class="col-sm-2 col-md-2 col-lg-2 col-xs-2">
                                <label>Periode</label>
                                <div class="input-group custom-search-form">
                                    <input class="form-control" id="bulan1-id" name="bulan1-id" value="01">
                                    <span class="input-group-btn">
                                        <button id="btn-bulan1" class="btn btn-default" type="button">
                                            <i class="fa fa-chevron-down"></i>
                                        </button>
                                    </span>
                                </div>
                            </div>
                            <div class="col-sm-2 col-md-2 col-lg-2 col-xs-2">
                                <label>&nbsp;</label>
                                <div class="input-group custom-search-form">
                                    <input class="form-control" id="bulan2-id" name="bulan2-id" value="01">
                                    <span class="input-group-btn">
                                        <button id="btn-bulan2" class="btn btn-default" type="button">
                                            <i class="fa fa-chevron-down"></i>
                                        </button>
                                    </span>
                                </div>
                            </div>
                            <div class="col-sm-2 col-md-2 col-lg-2 col-xs-2">
                                <label>Tahun</label>
                                <input name="tahun1-id" class="form-control" value="<?php echo date('Y'); ?>"/>
                            </div>
                        </div>
                        <div class="separator">&nbsp;</div>
                        <div class="row">
                            <div class="col-sm-2 col-md-2 col-lg-2 col-xs-2">
                                <label>Periode</label>
                                <div class="input-group custom-search-form">
                                    <input class="form-control" id="bulan3-id" name="bulan3-id" value="01">
                                    <span class="input-group-btn">
                                        <button id="btn-bulan3" class="btn btn-default" type="button">
                                            <i class="fa fa-chevron-down"></i>
                                        </button>
                                    </span>
                                </div>
                            </div>
                            <div class="col-sm-2 col-md-2 col-lg-2 col-xs-2">
                                <label>&nbsp;</label>
                                <div class="input-group custom-search-form">
                                    <input class="form-control" id="bulan4-id" name="bulan4-id" value="01">
                                    <span class="input-group-btn">
                                        <button id="btn-bulan4" class="btn btn-default" type="button">
                                            <i class="fa fa-chevron-down"></i>
                                        </button>
                                    </span>
                                </div>
                            </div>
                            <div class="col-sm-2 col-md-2 col-lg-2 col-xs-2">
                                <label>Tahun</label>
                                <input name="tahun2-id" class="form-control" value="<?php echo date('Y'); ?>"/>
                            </div>
                        </div>
                        <div class="separator">&nbsp;</div>
                        <div class="row">
                            <div class="col-sm-2 col-md-2 col-lg-2 col-xs-2">
                                <label>Level</label>
                                <div class="input-group custom-search-form">
                                    <input class="form-control" id="level-id" name="level-id" value="5">
                                    <span class="input-group-btn">
                                        <button id="btn-xlevel" class="btn btn-default" type="button">
                                            <i class="fa fa-chevron-down"></i>
                                        </button>
                                    </span>
                                </div>
                            </div>
                        </div>
                        <!-- Bottom Container -->
                        <div class="row">&nbsp;</div>
                        <div class="row">
                            <div class="col-sm-6 col-md-6 col-lg-6 col-xs-6">
                                <button id="btn-submit1" name="aksi" type="button" value="1" class="btn btn-primary btn-sm report-modal" data-toggle="tooltip" data-placement="top" title="Cetak ke Layar Laba Rugi">
                                    <p class="fa fa-file-text" style="margin:0 0 0px;"></p>
                                </button>
                            </div>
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