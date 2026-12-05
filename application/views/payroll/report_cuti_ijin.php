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
    setType();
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
        }else if (modal.indexOf('list_npk') >= 0) {
            if (typeof row[0] !== "undefined") {
                var index = modal.replace('list_npk','');
                var kode_pt = $('#kode_pt').val();

                $('#kode_npk'+index).val($.trim(row[0]));
                $('#nama_npk'+index).val($.trim(row[1]));
                $('#global-modal').modal('hide');
            }
        }else if (modal == 'list_surat') {
            if (typeof row[0] !== "undefined") {
                $('#kode_transaksi').val($.trim(row[0]));
                $('#global-modal').modal('hide');
            }
        }else if (modal.indexOf('list_sts_cuti') >= 0) {
            if (typeof row[0] !== "undefined" ) {
                var index = modal.replace('list_sts_cuti','');
                $('#sts_cuti').val($.trim(row[0]));
                $('#global-modal').modal('hide');
            }
        }
    });

    $(document).on('click', 'input[id^="optionStatus"]' ,function() {
        setType();
    });
});

function setType(){
    var tipe = $('input:radio[name="optionStatus"]:checked').val();
    if(tipe == 3) {
        $('.form1').hide();
        $('.tahun').show();
        $('#periode_tgl').show();
        $('#tgl_trans').show();
        $('#no_trans').hide();
        $('.status_cuti').hide();
        $('#sts_cuti').val('');
    } else if(tipe == 5) {
        $('.form1').show();
        $('.tahun').hide();
        $('#periode_tgl').hide();
        $('#tgl_trans').hide();
        $('#no_trans').hide();
        $('.status_cuti').show();
        $('#sts_cuti').val('CUTI TAHUNAN');
    } else if(tipe == 2) {
        $('.form1').show();
        $('.tahun').hide();
        $('#periode_tgl').show();
        $('#tgl_trans').show();
        $('#no_trans').show();
        $('.status_cuti').show();
        $('#sts_cuti').val('CUTI TAHUNAN');
    } else {
        $('.form1').show();
        $('.tahun').hide();
        $('#periode_tgl').show();
        $('#tgl_trans').show();
        $('#no_trans').show();
        $('.status_cuti').hide();
        $('#sts_cuti').val('');
    }
}
</script>
<h1 class="page-header">Laporan CUTI/IJIN Karyawan</h1>
<h5><a href="<?php echo site_url('payroll');?>">Payroll</a> / Laporan CUTI/IJIN Karyawan</h5>
<div class="panel panel-default">
    <div class="panel-heading header-container">
        <div class="row">
            <div class="col-sm-12 col-md-12 col-lg-12 col-xs-12">
                <div class="form-inline">
                    <center>
                        <label style="font-size:24px;" class="header-label">Laporan CUTI/IJIN Karyawan</label>
                    </center>
                </div>
            </div>
        </div>
    </div>
    <div class="panel-body">
        <div class="backdrop"></div><div class="modals"><img src="<?php echo base_url();?>/img/loading.gif" alt="" title="" /></div>
        <form role="form" method="POST" action="<?php echo site_url('payroll/cetak_cuti_ijin'); ?>"  method="POST" target="_blank" class="report_form">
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
                    <div class="col-sm-6 col-md-6 col-lg-6 col-xs-6">
                        <div class="pembungkus">
                            <div class="row">
                                <div class="col-sm-12 col-md-12 col-lg-12 col-xs-12">
                                    <div class="form-inline pembungkus-lokasi" style="float:left;">
                                        <label>Domisili &nbsp;&nbsp;&nbsp;&nbsp;: </label>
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
                    <div class="col-sm-6 col-md-6 col-lg-6 col-xs-6">
                        <div class="pembungkus">
                            <div class="row">
                                <div class="col-sm-12 col-md-12 col-lg-12 col-xs-12">
                                    <div class="form-inline pembungkus-lokasi" style="float:left;">
                                        <label>Tipe &nbsp;&nbsp;&nbsp;&nbsp;: </label>
                                        <div class="form-group">
                                            <label class="radio-inline">
                                                <input <?php echo $disabled; ?> type="radio" name="optionStatus" id="optionStatus1" value="1" checked>Ijin
                                            </label>
                                            <label class="radio-inline">
                                                <input <?php echo $disabled; ?> type="radio" name="optionStatus" id="optionStatus2" value="2">Cuti
                                            </label>
                                            <label class="radio-inline">
                                                <input <?php echo $disabled; ?> type="radio" name="optionStatus" id="optionStatus3" value="3">Cuti Bersama
                                            </label>
                                            <label class="radio-inline">
                                                <input <?php echo $disabled; ?> type="radio" name="optionStatus" id="optionStatus4" value="4">Penyesuaian Cuti
                                            </label>
                                            <label class="radio-inline">
                                                <input <?php echo $disabled; ?> type="radio" name="optionStatus" id="optionStatus5" value="5">History Cuti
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
                            <div class="col-sm-3 col-md-3 col-lg-3 col-xs-3 form1">
                                <div class="form-group">
                                    <label>PT/SITE</label>
                                    <div class="input-group custom-search-form">
                                        <input class="form-control" id="kode_pt" name="kode_pt" style="background-color:white !important;">

                                        <input class="n_need form-control" id="no_lokasi" style="display:none;">
                                        <span class="input-group-btn">
                                            <button <?php echo $disabled; ?> id="btn-pt" class="btn btn-default btn-modal" type="button" url="<?php echo site_url('accounting/list_site'); ?>" label="PT/SITE" attr-option="1" attr-table="kode_pt#no_lokasi#area#nama_pt#option_level" attr-hidden="no_lokasi#option_level" attr-target="site_list" attr-param="site=<?php echo ($is_hcd == '1' ? '' : $this->session->userdata['logged_in']['lokasi']);?>">
                                                <i class="fa fa-chevron-down"></i>
                                            </button>
                                        </span>
                                    </div>
                                </div>
                            </div>
                            <div class="col-sm-9 col-md-9 col-lg-9 col-xs-9 form1">
                                <label>&nbsp;</label>
                                <div class="form-group">
                                    <input class="n_need form-control" readonly="readonly" id="nama_pt" value="<?php echo $npk;?>">
                                </div>
                            </div>
                        </div>
                        <div class="separator">&nbsp;</div>
                        <div class="row">
                            <div class="col-sm-3 col-md-3 col-lg-3 col-xs-3 form1">
                                <div class="form-group">
                                    <label>NPK</label>
                                    <div class="input-group custom-search-form">
                                        <input class="form-control" id="kode_npk1" name="kode_npk1" style="background-color:white !important;" <?php echo (isset($readonly) ? $readonly : '');?> value="<?php echo (isset($npk) ? $npk : '') ?>">
                                        <span class="input-group-btn">
                                            <button <?php echo (isset($readonly) ? 'disabled' : '');?> id="btn-npk1" class="btn btn-default btn-modal" type="button" url="<?php echo site_url('payroll/get_biodata_where'); ?>" label="LIST NPK" attr-required="#kode_pt" attr-coloumn="kode_pt" attr-table="no_npk#nama" attr-target="list_npk1" attr-param="npk=<?php echo ($is_hcd == '1' ? '' : $this->session->userdata['logged_in']['npk']);?>">
                                                <i class="fa fa-chevron-down"></i>
                                            </button>
                                        </span>
                                    </div>
                                </div>
                            </div>
                            <div class="col-sm-9 col-md-9 col-lg-9 col-xs-9 form1">
                                <div class="form-group">
                                    <label>&nbsp;</label>
                                    <input class="form-control" id="nama_npk1" name="nama_npk1" value="<?php if(isset($nama1)){ echo $nama1; }?>" readonly="readonly">
                                </div>
                            </div>
                        </div>
                        <div class="separator">&nbsp;</div>
                    </div>
                    <!--MID RIGHT COL-->
                    <div class="col-sm-6 col-md-6 col-lg-6 col-xs-6">
                        <div class="row" id="tgl_trans">
                            <div class="col-sm-3 col-md-3 col-lg-3 col-xs-3 form1">
                                <div class="form-group">
                                    <label>Tanggal Transaksi</label>
                                    <input <?php echo $disabled; ?> id="periode1" name="periode1" class="centering form-control datetime"/>
                                </div>
                            </div>
                            <div class="col-sm-3 col-md-3 col-lg-3 col-xs-3 form1">
                                <div class="form-group">
                                    <label>&nbsp;</label>
                                    <input <?php echo $disabled; ?> id="periode2" name="periode2" class="centering form-control datetime"/>
                                </div>
                            </div>
                        </div>
                        <div class="separator">&nbsp;</div>
                        <div class="row" id="periode_tgl">
                            <div class="col-sm-3 col-md-3 col-lg-3 col-xs-3 form1">
                                <div class="form-group">
                                    <label>Periode Cuti</label>
                                    <input <?php echo $disabled; ?> id="periode3" name="periode3" class="centering form-control datetime"/>
                                </div>
                            </div>
                            <div class="col-sm-3 col-md-3 col-lg-3 col-xs-3 form1">
                                <div class="form-group">
                                    <label>&nbsp;</label>
                                    <input <?php echo $disabled; ?> id="periode4" name="periode4" class="centering form-control datetime"/>
                                </div>
                            </div>
                        </div>
                    </div>

                    
                    <div class="col-sm-12 col-md-12 col-lg-12 col-xs-12" style="border:1px solid;overflow:hidden;">
                    <!--LEFT COL-->
                        <div class="separator">&nbsp;</div>
                        <div class="separator">&nbsp;</div>
                        <div class="col-sm-6 col-md-6 col-lg-6 col-xs-6" id="no_trans" style="margin-left:-15px;">
                            <div class="row">
                                <div class="col-sm-12 col-md-12 col-lg-12 col-xs-12 no_trans" style="margin-left:10px">
                                    <div class="form-group">
                                        <label>Nomor Transaksi</label>
                                        <div class="input-group custom-search-form">
                                            <input class="form-control" id="kode_transaksi" name="kode_transaksi" style="background-color:white !important;">
                                            <span class="input-group-btn">
                                                <button <?php echo $disabled; ?> id="btn-sk" class="btn btn-default btn-modal" type="button" url="<?php echo site_url('payroll/list_surat'); ?>" label="LIST " attr-table="no_transaksi" attr-required="#kode_pt,#kode_npk1,input[id^='optionStatus']" attr-target="list_surat">
                                                    <i class="fa fa-chevron-down"></i>
                                                </button>
                                            </span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="separator">&nbsp;</div>
                        </div>
                        <!--RIGHT COL-->
                        <div class="col-sm-6 col-md-6 col-lg-2 col-xs-6 tahun" style="margin-left:15px;display:none">  
                            <label>Tahun</label>
                            <select name="periode_tahun" class="form-control">
                                 <?php
                                 $y = date('Y'); //+1
                                 for($i=$y;$i>2016;$i--){
                                    $isSelected = '';
                                    $in_year = date('Y');
                                    if($in_year == $i) {
                                        $isSelected = "selected='selected'";
                                    }
                                     echo '<option value="' . $i . '"'.$isSelected.'>' . $i . '</option>';
                                 }
                                 ?>
                            </select>
                            <div class="separator">&nbsp;</div>
                            <div class="separator">&nbsp;</div>
                        </div>
                        <div class="col-sm-3 col-md-3 col-lg-3 col-xs-2 status_cuti" style="display:none">
                                    <div class="form-group">
                                        <label>Status Cuti</label>
                                        <div class="input-group custom-search-form">
                                            <input class="form-control" id="sts_cuti" name="sts_cuti" readonly="readonly" value="<?php echo (isset($sts_cuti) ? $sts_cuti : 'CUTI TAHUNAN') ?>">
                                            <span class="input-group-btn">
                                                <button <?php echo $disabled; ?> id="btn-sts-cuti" class="btn btn-default btn-modal" type="button" url="<?php echo site_url('payroll/get_status_cuti'); ?>" label="LIST STATUS CUTI" attr-table="status_cuti" attr-target="list_sts_cuti">
                                                    <i class="fa fa-chevron-down"></i>
                                                </button>
                                            </span>
                                        </div>
                                    </div>
                                </div>
                    </div>
                    <!--MID COL-->
                    <div class="col-sm-6 col-md-6 col-lg-6 col-xs-6">&nbsp;</div>
                </div>
            </div>
            <div class="row">&nbsp;</div>
            <div class="row">&nbsp;</div>
            <div class="row button-container">
                <div class="col-sm-9 col-md-8 col-lg-9 col-xs-9">
                    <button id="btn-submit1" name="tipe" value="report#2" type="button" class="report-modal btn btn-primary" title="Cetak Ke Layar" ><p class="fa fa-file-text" style="margin:0 0 0px;"></p></button>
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