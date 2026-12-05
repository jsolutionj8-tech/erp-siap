<?php 
    $disabled="";
    if (isset($h_flag) && $h_flag == '2'){
        $disabled = "disabled";
    }
?>
<!-- untuk commit -->
<!-- Page-Level Demo Scripts - Notifications - Use for reference -->
<script src="<?php echo base_url();?>js/main/global_modal.js"></script>
<script src="<?php echo base_url();?>js/main/global_component.js"></script>
<script src="<?php echo base_url();?>js/main/global_proses.js"></script>
<script>
// tooltip demo
$(document).ready(function() {
    $(document).on('click', '#global-sel-id tr' ,function() {
        var row = $(this).find('td').map(function() {
           return $(this).text();
        }).get();

        var modal = $('#global-sel-id').attr('modal');
        if (modal == 'site_list') {
            if (typeof row[3] !== "undefined" && row[2] != "") {
                $('#kode_pt').val($.trim(row[0]));
                get_site_name('<?php echo site_url("accounting/get_accounting_pt_name"); ?>',$.trim(row[0]),$.trim(row[1]));
                $('#no_lokasi').val($.trim(row[2]));
                $('#global-modal').modal('hide');
            }
        }else if (modal == 'list_npk1') {
            if (typeof row[0] !== "undefined") {
                $('#kode_npk1').val($.trim(row[0]));
                $('#nama_npk1').val($.trim(row[1]));
                $('#global-modal').modal('hide');
            }
        }else if(modal == 'list_bonus'){
            if (typeof row[0] !== "undefined") {
                $('#no_transaksi').val($.trim(row[0]));
                $('#global-modal').modal('hide');
            }
        }else if (modal == 'list_npk2') {
            if (typeof row[0] !== "undefined") {
                $('#npk_atasan').val($.trim(row[0]));
                $('#nama_atasan').val($.trim(row[1]));
                $('#global-modal').modal('hide');
            }
        }else if (modal == 'bulan_list') {
            if (typeof row[0] !== "undefined") {
                $('#bulan').val($.trim(row[0]));
                $('#global-modal').modal('hide');
            }
        }
    });
//end//
});

function load_data(){
    var kode_npk = $('#kode_npk').val();
    var url = '<?php echo site_url("payroll/detail_biodata"); ?>';
    var param = $.param({ 'kode_npk' : kode_npk });
    $.ajax({ // ajax call starts
        type : 'POST',
        url: url, // JQuery loads serverside.php
        dataType: 'json', // Choosing a JSON datatype
        data: param,
        success: function(data) // Variable data contains the data we get from serverside
        {   
            var n = data.data.length;
            if (n != 0) {
                $.each(data.data, function(i,row){
                    $('#kode_kelompok1').val($.trim(row.direktorat));
                    $('#nama_kelompok1').val($.trim(row.nama_direktorat));
                    $('#kode_kelompok2').val($.trim(row.divisi));
                    $('#nama_kelompok2').val($.trim(row.nama_divisi));
                    $('#kode_kelompok3').val($.trim(row.kode_dept));
                    $('#nama_kelompok3').val($.trim(row.nama_departemen));
                    $('#kode_kelompok4').val($.trim(row.kode_bagian));
                    $('#nama_kelompok4').val($.trim(row.nama_bagian));
                    $('#kode_kelompok5').val($.trim(row.bagian));
                    $('#nama_kelompok5').val($.trim(row.nama_gol));
                });         
            }
        }
    });
};
</script>
<h1 class="page-header">Laporan Bonus / THR</h1>
<h5><a href="<?php echo site_url('payroll');?>">Payroll</a> / Laporan Bonus / THR</h5>
<div class="panel panel-default">
    <div class="panel-heading header-container">
        <div class="row">
            <div class="col-sm-12 col-md-12 col-lg-12 col-xs-12">
                <div class="form-inline">
                    <center>
                        <label style="font-size:24px;" class="header-label">Laporan Bonus / THR</label>
                    </center>
                </div>
            </div>
        </div>
    </div>
    <div class="panel-body">
        <div class="backdrop"></div><div class="modals"><img src="<?php echo base_url();?>/img/loading.gif" alt="" title="" /></div>
        <form role="form" method="POST" action="<?php echo site_url('payroll/cetak_bonus'); ?>"  method="POST" target="_blank" class="report_form">
            <!--##-->
            <div id="top-modul">
                <input id="modul" value="trans" style="display:none;"/>
                <input id="h_flag" value="<?php if(isset($h_flag)){ echo $h_flag; }else{ echo '1'; }?>" style="display:none;"/>
                <input id="method" name="method" value="insert:all" style="display:none;"/>
                <input id="user" style="display:none;" value="<?php echo $this->session->userdata['logged_in']['iduser']; ?>">
                <input id="month" style="display:none;" value="<?php echo date("m"); ?>">
                <input id="year" style="display:none;" value="<?php echo  date("Y"); ?>">
            </div>
            <!--##-->  
            <div class="row-fluid">
                <div id="head-modul">
                    

                    <!--TOP  COL-->
                    <div class="col-sm-12 col-md-12 col-lg-12 col-xs-12">
                        <div class="pembungkus">
                            <div class="row">
                                <div class="col-sm-12 col-md-12 col-lg-12 col-xs-12">
                                    <div class="form-inline pembungkus-lokasi" style="float:left;">
                                        <label>Lokasi &nbsp;&nbsp;&nbsp;&nbsp;: </label>
                                        <div class="form-group">
                                            <label class="radio-inline">
                                                <input <?php echo $disabled; ?> type="radio" name="optionLokasi" id="optionLokasi1" value="1" checked>HO
                                            </label>
                                            <label class="radio-inline">
                                                <input <?php echo $disabled; ?> type="radio" name="optionLokasi" id="optionLokasi2" value="2">SITE
                                            </label>
                                            <label class="radio-inline">
                                                <input <?php echo $disabled; ?> type="radio" name="optionLokasi" id="optionLokasi3" value="3">KESELURUHAN
                                            </label>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="separator">&nbsp;</div>
                    </div>

                    <!--MID LEFT COL-->
                    <div class="col-sm-6 col-md-6 col-lg-6 col-xs-6">
                        <div class="row">
                            <div class="col-sm-3 col-md-3 col-lg-3 col-xs-3">
                                <div class="form-group">
                                    <label>PT/SITE</label>
                                    <div class="input-group custom-search-form">
                                        <input class="form-control" id="kode_pt" name="kode_pt"  value="<?php if(isset($kode_pt)){ echo $kode_pt; } ?>">

                                        <input class="n_need form-control" id="no_lokasi" style="display:none;">
                                        <span class="input-group-btn">
                                            <button <?php echo $disabled; ?> id="btn-pt" class="btn btn-default btn-modal" type="button" url="<?php echo site_url('accounting/list_site'); ?>" label="PT/SITE" attr-option="1" attr-table="kode_pt#no_lokasi#area#nama_pt#option_level" attr-hidden="no_lokasi#option_level" attr-target="site_list">
                                                <i class="fa fa-chevron-down"></i>
                                            </button>
                                        </span>
                                    </div>
                                </div>
                            </div>
                            <div class="col-sm-9 col-md-9 col-lg-9 col-xs-9">
                                <label>&nbsp;</label>
                                <div class="form-group">
                                    <input class="n_need form-control" readonly="readonly" id="nama_pt" name="nama_pt" value="<?php if(isset($site['nama_pt'])){ echo $site['nama_pt']; } ?>">
                                </div>
                            </div>
                        </div>
                        <div class="separator">&nbsp;</div>
                        <div class="row">
                            <div class="col-sm-3 col-md-3 col-lg-3 col-xs-3">
                                <div class="form-group">
                                    <label>NPK</label>
                                    <div class="input-group custom-search-form">
                                        <input class="form-control" id="kode_npk1" name="kode_npk1"  value="<?php if(isset($kode_npk1)){ echo $kode_npk1; } ?>">
                                        <span class="input-group-btn">
                                            <button <?php echo $disabled; ?> id="btn-npk1" class="btn btn-default btn-modal" type="button" url="<?php echo site_url('payroll/get_biodata_short'); ?>" label="LIST NPK" attr-required="#kode_pt" attr-coloumn="kode_pt" attr-table="no_npk#nama" attr-target="list_npk1">
                                                <i class="fa fa-chevron-down"></i>
                                            </button>
                                        </span>
                                    </div>
                                </div>
                            </div>
                            <div class="col-sm-9 col-md-9 col-lg-9 col-xs-9">
                                <div class="form-group">
                                    <label>&nbsp;</label>
                                    <input class="form-control" id="nama_npk1" name="nama_npk1" value="<?php if(isset($nama1)){ echo $nama1; }?>" placeholder="Nama" readonly="readonly">
                                </div>
                            </div>

                        </div>
                        <div class="separator">&nbsp;</div>
                        <div class="row">
                            <div class="col-sm-3 col-md-3 col-lg-3 col-xs-3">
                                <div class="form-group">
                                    <label>NPK Atasan</label>
                                    <div class="input-group custom-search-form">
                                        <input class="form-control" id="npk_atasan" name="npk_atasan"  value="<?php if(isset($kode_npk1)){ echo $kode_npk1; } ?>">
                                        <span class="input-group-btn">
                                            <button <?php echo $disabled; ?> id="btn-npk1" class="btn btn-default btn-modal" type="button" url="<?php echo site_url('payroll/get_biodata_short'); ?>" label="LIST NPK" attr-required="#kode_pt" attr-coloumn="kode_pt" attr-table="no_npk#nama" attr-target="list_npk2">
                                                <i class="fa fa-chevron-down"></i>
                                            </button>
                                        </span>
                                    </div>
                                </div>
                            </div>
                            <div class="col-sm-9 col-md-9 col-lg-9 col-xs-9">
                                <div class="form-group">
                                    <label>&nbsp;</label>
                                    <input class="form-control" id="nama_atasan" name="nama_atasan" value="<?php if(isset($nama1)){ echo $nama1; }?>" placeholder="Nama" readonly="readonly">
                                </div>
                            </div>

                        </div>
                        <div class="separator">&nbsp;</div>
                    </div>
                    <!--MID RIGHT COL-->
                    <div class="col-sm-6 col-md-6 col-lg-6 col-xs-6">
                        <div class="row">
                            <div class="col-sm-3 col-md-3 col-lg-3 col-xs-3">
                                <div class="form-group">
                                    <label>Bulan</label>
                                    <div class="input-group custom-search-form">                               
                                        <input class="form-control centering" id="bulan" name="bulan" value="<?php echo date("m"); ?>">                    
                                        <span class="input-group-btn">
                                            <button id="btn-bulan" class="btn btn-default" type="button">
                                                <i class="fa fa-chevron-down"></i>
                                            </button>
                                        </span>
                                    </div>
                                </div>
                            </div>
                            <div class="col-sm-3 col-md-3 col-lg-3 col-xs-3">
                                <div class="form-group">
                                    <label>Tahun</label>
                                    <input id="tahun" name="tahun" class="form-control centering" value="<?php echo date("Y"); ?>"/>
                                </div>
                            </div>
                            <div class="col-sm-6 col-md-6 col-lg-6 col-xs-6">
                                <div class="form-group">
                                    <label>No. Transaksi</label>
                                    <div class="input-group custom-search-form">
                                        <input class="form-control" id="no_transaksi" name="no_transaksi" value="">
                                        <span class="input-group-btn">
                                            <button <?php echo $disabled; ?> id="btn-nobns" class="btn btn-default btn-modal" type="button" url="<?php echo site_url('payroll/get_bonus'); ?>" label="LIST" attr-required="#kode_pt" attr-coloumn="kode_pt" attr-table="no_bonus" attr-target="list_bonus">
                                                <i class="fa fa-chevron-down"></i>
                                            </button>
                                        </span>
                                    </div>
                                </div>
                            </div><br>
                            <div class="col-sm-6 col-md-6 col-lg-6 col-xs-6"><br>
                                <div class="pembungkus">
                                    <div class="row">
                                        <div class="col-sm-12 col-md-12 col-lg-12 col-xs-12">
                                            <div class="form-inline pembungkus-lokasi" style="float:left;">
                                                <label>Status &nbsp;&nbsp;&nbsp;&nbsp;: </label>
                                                <div class="form-group">
                                                    <label class="radio-inline">
                                                        <input <?php echo $disabled; ?> type="radio" name="status" id="status1" value="1" >Bonus
                                                    </label>
                                                    <label class="radio-inline">
                                                        <input <?php echo $disabled; ?> type="radio" name="status" id="status2" value="2">THR
                                                    </label>
                                                    <label class="radio-inline">
                                                        <input <?php echo $disabled; ?> type="radio" name="status" id="status3" value="3" checked>KESELURUHAN
                                                    </label>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="separator">&nbsp;</div>
                            </div>
                            <div class="col-sm-6 col-md-6 col-lg-6 col-xs-6"><br>
                                <div class="pembungkus">
                                    <div class="row">
                                        <div class="col-sm-12 col-md-12 col-lg-12 col-xs-12">
                                            <div class="form-inline pembungkus-lokasi" style="float:left;">
                                                <label>Aktifitas&nbsp;&nbsp;&nbsp;&nbsp;: </label>
                                                <div class="form-group">
                                                    <label class="radio-inline">
                                                        <input <?php echo $disabled; ?> type="radio" name="status_gaji" id="status_gaji1" value="1" >Tidak
                                                    </label>
                                                    <label class="radio-inline">
                                                        <input <?php echo $disabled; ?> type="radio" name="status_gaji" id="status_gaji2" value="2">Ya
                                                    </label>
                                                    <label class="radio-inline">
                                                        <input <?php echo $disabled; ?> type="radio" name="status_gaji" id="status_gaji3" value="3" checked>KESELURUHAN
                                                    </label>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="separator">&nbsp;</div>
                            </div>

                        </div>
                        <div class="separator">&nbsp;</div>
                    </div>
                    <!--MID COL-->
                    <div class="col-sm-6 col-md-6 col-lg-6 col-xs-6">
                        
                    </div>
                </div>
            </div>
            <div class="row">&nbsp;</div>
            <div class="row">&nbsp;</div>
            <div class="row button-container">
                <div class="col-sm-9 col-md-8 col-lg-9 col-xs-9">
                    <!--<button id="btn-submit1" name="tipe" value="report#2" type="submit" class="btn btn-primary" title="Cetak Ke Layar" ><p class="fa fa-file-text" style="margin:0 0 0px;"></p></button>-->
                    <button id="btn-submit1" name="tipe" value="1" type="button" class="btn btn-primary report-modal" title="Cetak Ke Layar" ><p class="fa fa-file-text" style="margin:0 0 0px;"></p></button>
                </div>
            </div>
    </form>         
    </div>
</div>

<!-- Modal -->
<div class="modal fade" id="global-modal" tabindex="-1" role="dialog" aria-labelledby="global-modal-label" aria-hidden="true">
    <div id="o-width" class="modal-dialog" style="width:680px;">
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
                    <table  class="table table-hover" id="global-sel-id" modal="">
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- /.modal -->