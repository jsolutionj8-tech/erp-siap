<!-- untuk commit -->
<!-- Page-Level Demo Scripts - Notifications - Use for reference -->
<?php 
    $disabled="";
    if (isset($no_transaksi) && $no_transaksi != ''){
        $disabled = "disabled";
    }
?>
<style>
    input[type=checkbox] {
        margin-top: 0px !important;
    }
</style>
<!-- untuk commit -->
<!-- Page-Level Demo Scripts - Notifications - Use for reference -->
<script src="<?php echo base_url();?>js/main/global_modal.js"></script>
<script src="<?php echo base_url();?>js/main/global_component.js"></script>
<script src="<?php echo base_url();?>js/main/global_proses.js"></script>
<script>
// tooltip demo
$(document).ready(function() {
    $("#btn-proses").click(function() {
        var kode_pt = $('#kode_pt').val();
        var kode_atasan = $('#kode_npk').val();
        var tgl_transaksi = $('#tgl_transaksi').val();
        var bulan = $('#month').val();
        var tahun = $('#year').val();

        if (typeof kode_pt === "undefined" || kode_pt.length == 0) {
            jAlert('KODE PT KOSONG!','Warning');
            return false;
        }else if (typeof kode_atasan === "undefined" || kode_atasan.length == 0) {
            jAlert('KODE NPK ATASAN KOSONG!','Warning');
            return false;
        }else if (typeof tgl_transaksi === "undefined" || tgl_transaksi.length == 0) {
            jAlert('TGL TRANSAKSI KOSONG!','Warning');
            return false;
        }else{
            var url = '<?php echo site_url("payroll/last_sk"); ?>';
            var param = $.param({ 'kode_pt' : kode_pt, 'bulan' : bulan, 'tahun' : tahun});
            $.ajax({ // ajax call starts
                type: 'POST',
                url: url, // JQuery loads serverside.php
                dataType: 'json', // Choosing a JSON datatype
                data: param,
                success: function(data) // Variable data contains the data we get from serverside
                {   
                    var n = data.data.length;
                    var zero = new Padder(4);
                    var no_akhir = "1";
                    if (n != 0) {
                        $.each(data.data, function(i,row){
                            no_akhir = parseInt(row.no_akhir)+1;
                        });
                    }else{
                        no_akhir = 1;
                    }

                    var zero2 = new Padder(2);
                    var user = zero2.pad($('#user').val());
                    var lokasi = $('input[id^="optionLokasi"]:checked').val();
                    var full_kode = bulan+'/'+tahun+'/'+'SK'+'/'+kode_pt+'-'+zero.pad(no_akhir)+'-'+user;
                    $('#kode_sk').val(full_kode);
                    $('#btn-proses').prop('disabled',true);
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
            if (typeof row[3] !== "undefined" && row[2] != "") {
                $('#kode_pt').val($.trim(row[0]));
                get_site_name('<?php echo site_url("accounting/get_accounting_pt_name"); ?>',$.trim(row[0]),$.trim(row[1]));
                $('#no_lokasi').val($.trim(row[2]));
                $('#global-modal').modal('hide');
            }
        }else if(modal == 'list_transaksi'){
            if (typeof row[0] !== "undefined") {
                $('#kode_jenis').val($.trim(row[0]));
                $('#nama_jenis').val($.trim(row[1]));
                $('#global-modal').modal('hide');
            }
        }else if(modal == 'list_npk'){
            if (typeof row[1] !== "undefined") {
                $('#kode_npk').val($.trim(row[0]));
                $('#nama_npk').val($.trim(row[2]));
                $('#global-modal').modal('hide');
            }
        }
    });

//end//
});

function complete_transaction(){
    $('.form-submit :input').not('#btn-batal,#btn-new,button[id^="btn-print"]').attr('disabled','disabled');
    $('#blok-key').show();
}

function reset_transaction(){
    $('.form-submit :input').not('#btn-proses').removeAttr('disabled');
    $('#blok-key').hide();
}

</script>

<h1 class="page-header">SK Karyawan</h1>
<h5><a href="<?php echo site_url('payroll');?>">Payroll</a> / SK Karyawan</h5>
<div class="panel panel-default">
    <div class="panel-heading header-container">
        <div class="row">
            <div class="col-sm-12 col-md-12 col-lg-12 col-xs-12">
                <div class="form-inline">
                    <center>
                        <label style="font-size:24px;" class="header-label">SK Karyawan</label>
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
        <form role="form" method="POST" action="<?php echo site_url('payroll/proses_no_sk'); ?>"  method="POST" class="form-submit" name="" sync="sync">
        <!--##-->
        <input id="method" name="method" value="save" style="display:none;"/>
        <input id="pool" name="pool" value="" style="display:none;"/>
        <input id="user" style="display:none;" value="<?php echo $this->session->userdata['logged_in']['iduser']; ?>">
        <input id="month" style="display:none;" value="<?php echo date("m");  ?>">
        <input id="year" style="display:none;" value="<?php echo date("Y");  ?>">
        <input id="u_delete" style="display:none;" value="<?php echo site_url('payroll/trans_no_sk'); ?>">
        <!--##-->   
        <div class="row-fluid">
            <!--LEFT COL-->
            <div class="col-sm-6 col-md-6 col-lg-6 col-xs-6">
                <div class="row">
                    <div class="col-sm-2 col-md-3 col-lg-3 col-xs-3">
                        <div class="form-group">
                            <label>Jenis</label>
                            <div class="input-group custom-search-form">
                                <input class="form-control" id="kode_jenis" name="kode_jenis" value="<?php if(isset($kode_jenis)){ echo $kode_jenis; } ?>" readonly="readonly">
                                <span class="input-group-btn">
                                    <button id="btn-transaksi" class="btn btn-default" type="button" <?php echo $disabled; ?>>
                                        <i class="fa fa-chevron-down"></i>
                                    </button>
                                </span>
                            </div>
                        </div>
                    </div>
                    <div class="col-sm-10 col-md-9 col-lg-9 col-xs-9">
                        <label>&nbsp;</label>
                        <div class="form-group">
                            <input class="form-control n_need" readonly="readonly" id="nama_jenis" value="<?php if(isset($nama_jenis)){ echo $nama_jenis; } ?>">
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-sm-2 col-md-3 col-lg-3 col-xs-3">
                        <div class="form-group">
                            <label>PT/SITE</label>
                            <div class="input-group custom-search-form">
                                <input class="form-control" id="kode_pt" name="kode_pt" readonly="readonly" value="<?php if(isset($kode_pt)){ echo $kode_pt; } ?>">
                                <input class="n_need form-control" id="no_lokasi" style="display:none;">
                                <span class="input-group-btn">
                                    <button <?php echo $disabled; ?> id="btn-pt" class="btn btn-default btn-modal" type="button" url="<?php echo site_url('accounting/list_site'); ?>" label="PT/SITE" attr-option="1" attr-table="kode_pt#no_lokasi#area#nama_pt#option_level" attr-hidden="no_lokasi#option_level" attr-target="site_list">
                                        <i class="fa fa-chevron-down"></i>
                                    </button>
                                </span>
                            </div>
                        </div>
                    </div>
                    <div class="col-sm-10 col-md-9 col-lg-9 col-xs-9">
                        <label>&nbsp;</label>
                        <div class="form-group">
                            <input class="form-control n_need" readonly="readonly" id="nama_pt" value="<?php if(isset($site['nama_pt'])){ echo $site_fullname." - ".$site['nama_pt']; } ?>">
                        </div>
                    </div>
                </div>
                <div class="separator">&nbsp;</div>
                <div class="row">
                    <div class="col-sm-9 col-md-7 col-lg-9 col-xs-9">
                        <label>Nomor SK.</label>
                        <input id="kode_sk" name="kode_sk" class="form-control" readonly="readonly" value="<?php if(isset($no_transaksi)){ echo $no_transaksi; } ?>" >
                    </div>
                    <div class="col-sm-2 col-md-2 col-lg-2 col-xs-2">
                        <label>&nbsp;</label>
                        <button id="btn-proses" type="button" class="btn btn-success btn-sm" <?php if(isset($no_transaksi)){ echo 'disabled="disabled"'; } ?>>Proses No SK. </button>
                    </div>
                </div>
            </div>
            <!--RIGHT COL-->
            <div class="col-sm-6 col-md-6 col-lg-6 col-xs-6">
                <div class="row">
                    <div class="col-sm-2 col-md-3 col-lg-3 col-xs-3">
                        <div class="form-group">
                            <label>NPK Atasan</label>
                            <div class="input-group custom-search-form">
                                <input <?php echo $disabled; ?> readonly="readonly"  class="form-control" id="kode_npk" name="kode_npk" value="<?php if(isset($kode_atasan)){ echo $kode_atasan; } ?>">
                                <span class="input-group-btn">
                                    <button <?php echo $disabled; ?> id="btn-npk" class="btn btn-default btn-modal" type="button" url="<?php echo site_url('payroll/get_biodata_short'); ?>" label="LIST NPK" attr-required="#kode_pt" attr-coloumn="kode_pt" attr-table="no_npk#nama" attr-target="list_npk" attr-param="">
                                        <i class="fa fa-chevron-down"></i>
                                    </button>
                                </span>
                            </div>
                        </div>
                    </div>
                    <div class="col-sm-10 col-md-9 col-lg-9 col-xs-9">
                        <label>&nbsp;</label>
                        <div class="form-group">
                            <input class="form-control n_need" readonly="readonly" id="nama_npk" value="<?php if(isset($nama_atasan)){ echo $nama_atasan; } ?>">
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-sm-3 col-md-3 col-lg-3 col-xs-3">
                        <label>Tanggal Transaksi</label>
                        <div class="form-group">
                            <input class="form-control" id="tgl_transaksi" name="tgl_transaksi" value="<?php if(isset($tgl_transaksi)){ echo $tgl_transaksi; }else { echo date("d/m/Y"); } ?>" <?php echo $disabled; ?>>
                        </div>
                    </div>
                </div>
            </div>
            <!--END-->
            <div class="col-sm-12 col-md-12 col-lg-12 col-xs-12">
                <div class="row">&nbsp;</div>
                <div class="row button-container">
                    <div class="col-sm-9 col-md-8 col-lg-9 col-xs-9">
                        <button id="btn-new" type="button" class="btn btn-primary btn-sm" url="<?php echo site_url('payroll/trans_no_sk'); ?>" data-toggle="tooltip" data-placement="top" title="Transaksi baru">
                            <p class="fa fa-pencil" style="margin:0 0 0px;"></p>
                        </button>
                        <button <?php echo $disabled; ?> id="btn-delete" type="button" class="btn btn-danger btn-sm" data-toggle="tooltip" data-placement="top" title="Hapus transaksi" attr-data="#kode_pt,#kode_sk" url="<?php echo site_url('payroll/trans_no_sk'); ?>">
                            <p class="fa fa-trash-o" style="margin:0 0 0px;"></p>
                        </button>
                        <button <?php echo $disabled; ?> id="btn-save" toogle="disable" type="button" class="btn btn-primary btn-sm" data-toggle="tooltip" data-placement="top" title="Simpan Semua" attr-coloumn="kode_pt">
                            <p class="fa fa-save" style="margin:0 0 0px;"></p>
                        </button>
                    </div>
                    <div class="col-sm-3 col-md-4 col-lg-3 col-xs-3">
                        <button id="btn-batal" role="long" type="button" class="btn btn-warning btn-sm" style="background-color:#C26304;" attr-coloumn="kode_pt" attr-data=".form-submit">Batal Simpan</button>
                    </div>
                </div>
                
            </div>
        </div>
        </form>         
    </div>
</div>

<!-- Modal -->
<div class="modal fade" id="global-modal" tabindex="-1" role="dialog" aria-labelledby="global-modal-label" aria-hidden="true">
    <div id="o-width" class="modal-dialog">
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