<?php 
    $disabled="";
    if (isset($h_flag) && $h_flag == '2'){
        $disabled = "disabled";
    }
?>
<!-- untuk commit -->
<!-- Page-Level Demo Scripts - Notifications - Use for reference -->
<style>
    input[type=checkbox] {
        margin-top: 0px !important;
    }


    .button-disabled{
        background-color:#cccccc !important;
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
    $(document).on('click',"input[id^='optionLokasi']" ,function() {
        var len = $('#tbl-input-row').length;
        var sat = $('#tbl-input-row tr:first').find('td:nth-child(4)').find('input:text').val();
    });

    $("input[id^='chk_']").change(function() {
        var index = $(this).attr('id').replace('chk_','');  
        if($(this).is(":checked")) {
            $('#div_'+index).find('button').removeAttr('disabled');
            $('#div_'+index).find('button').attr('style','background-color:white !important');
        }else{
            $('#div_'+index).find('button').attr('disabled','disabled');
            $('#div_'+index).find('button').attr('style','background-color:#cccccc !important');
        }       
    });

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
        if (modal.indexOf('list_site') >= 0) {
            var index = modal.replace('list_site','');
            if (typeof row[3] !== "undefined" && row[2] != "") {
                if (index == '1') {
                    index = '';
                }
                $('#kode_pt'+index).val($.trim(row[0]));
                get_site_name('<?php echo site_url("accounting/get_accounting_pt_name"); ?>',$.trim(row[0]),$.trim(row[1]),'nama_pt'+index);
                $('#global-modal').modal('hide');
            }
        }else if(modal == 'list_transaksi'){
            if (typeof row[0] !== "undefined") {
                $('#kode_jenis').val($.trim(row[0]));
                $('#nama_jenis').val($.trim(row[1]));

                if (row[0] == '11' ) {
                    $('.hid-1').hide();
                    $('.hid-2').show();   
                    $('#kode_status').val('5');
                    $('#nama_status').val("ACTING");  
                    $("#chk_6").attr('disabled','disabled');                 
                }else if (row[0] == '4' || row[0] == '7') {
                    $('.hid-1').show();
                    $('.hid-2').hide();
                    $('#kode_status').val('2');
                    $('#nama_status').val("TETAP"); 
                    $("#chk_6").attr('disabled','disabled');   
                }else{
                    $('.hid-1').show();
                    $('.hid-2').hide();
                    $("#chk_6").removeAttr('disabled');
                }
                $('#global-modal').modal('hide');
            }
        }else if(modal == 'list_status'){
            if (typeof row[0] !== "undefined") {
                $('#kode_status').val($.trim(row[0]));
                $('#nama_status').val($.trim(row[1]));
                $('#global-modal').modal('hide');
            }
        }else if(modal == 'list_npk'){
            if (typeof row[1] !== "undefined") {
                $('#kode_npk').val($.trim(row[0]));
                $('#nama_npk').val($.trim(row[1]));
                load_data();
                $('#global-modal').modal('hide');
            }
        }else if (modal.indexOf('list_kelompok') >= 0) {
            if (typeof row[1] !== "undefined") {
                var index = modal.replace('list_kelompok','');
                var next = parseInt(index)+1;
                $('#btn-kelompok'+next).attr('attr-param','kelompok_organisasi='+next+'&kode_parent='+$.trim(row[0]));
                $('#kode_kelompok'+index).val($.trim(row[0]));
                $('#nama_kelompok'+index).val($.trim(row[1]));
                $('#global-modal').modal('hide');
            }
        }else if(modal == 'list_jabatan'){
            if (typeof row[0] !== "undefined") {
                $('#nama_jabatan').val($.trim(row[0]));
                $('#global-modal').modal('hide');
            }
        }else if(modal == 'list_approval'){
            if (typeof row[1] !== "undefined") {
                $('#npk_approval').val($.trim(row[0]));
                $('#nama_approval').val($.trim(row[1]));
                $('#global-modal').modal('hide');
            }
        }else if(modal == 'approval_basah'){
            if (typeof row[1] !== "undefined") {
                $('#approval_basah').val($.trim(row[0]));
                $('#nama_approval_basah').val($.trim(row[1]));
                $('#global-modal').modal('hide');
            }
        }
		else if(modal == 'npk_hrd'){
            if (typeof row[1] !== "undefined") {
                $('#npk_hrd').val($.trim(row[0]));
                $('#nama_hrd').val($.trim(row[1]));
                $('#global-modal').modal('hide');
            }
        }else if(modal == 'npk_atasan'){
            if (typeof row[1] !== "undefined") {
                $('#kode_fnpk').val($.trim(row[0]));
                $('#nama_fnpk').val($.trim(row[1]));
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
                    $('#tgl_pengangkatan').val($.trim(row.tgl_angkat));
                    $('#kode_status').val($.trim(row.status_karyawan));
                    var jenis = ['KONTRAK','TETAP','KHL','KHT'];
                    index1  = parseInt($.trim(row.status_karyawan));
                    $('#nama_status').val(jenis[index1-1]);
                    if ($.trim(row.lokasi) == '1') {
                        $("#optionLokasi1").prop("checked", true);
                    }else if ($.trim(row.lokasi) == '2') {
                        $("#optionLokasi2").prop("checked", true);
                    }else{
                        $("#optionLokasi3").prop("checked", true);
                    }
                    $('#kode_pt2').val($.trim(row.kode_pt));
                    $('#nama_pt2').val($.trim(row.nama_pt));
                    $('#kode_kelompok1').val($.trim(row.direktorat));
                    $('#nama_kelompok1').val($.trim(row.nama_direktorat));
                    $('#kode_kelompok2').val($.trim(row.divisi));
                    $('#nama_kelompok2').val($.trim(row.nama_divisi));
                    $('#kode_kelompok3').val($.trim(row.kode_dept));
                    $('#nama_kelompok3').val($.trim(row.nama_departemen));
                    $('#kode_kelompok4').val($.trim(row.kode_bagian));
                    $('#nama_kelompok4').val($.trim(row.nama_bagian));                   
                    $('#nama_kelompok5').val($.trim(row.nama_gol));
                    $('#kode_kelompok6').val($.trim(row.bagian));
                    $('#nama_kelompok6').val($.trim(row.nama_jabatan));

                    $('#kode_golongan').val($.trim(row.golongan));
                    $('#nama_golongan').val($.trim(row.nama_gol));
                    $('#kode_fnpk').val($.trim(row.npk_mandor));
                    $('#nama_fnpk').val($.trim(row.nama_atasan));

                    var kode_jenis = $('#kode_jenis').val();
                    // apabila acting
                    if (kode_jenis == '11' ) {
                        $('#kode_status').val('5');
                        $('#nama_status').val("ACTING");    
                        $("#chk_6").attr('disabled','disabled');            
                    }else if (kode_jenis == '4' || kode_jenis == '7') {
                        $('#kode_status').val('2');
                        $('#nama_status').val("TETAP");   
                        $("#chk_6").attr('disabled','disabled');
                    }else{
                        $("#chk_6").removeAttr('disabled');
                    }

                    

                });         
            }
        }
    });
};

function complete_transaction(){
    $('.form-submit :input').not('#btn-delete,#btn-batal,#btn-new,button[id^="btn-print"]').attr('disabled','disabled');
    $('#blok-key').show();
}

function reset_transaction(){
    $('.form-submit :input').not('#btn-proses,#btn-pt,#btn-npk').removeAttr('disabled');
    $('#blok-key').hide();
}

</script>

<h1 class="page-header">Mutasi Promosi Karyawan</h1>
<h5><a href="<?php echo site_url('payroll');?>">Payroll</a> / Mutasi Promosi Karyawan</h5>
<div class="panel panel-default">
    <div class="panel-heading header-container">
        <div class="row">
            <div class="col-sm-12 col-md-12 col-lg-12 col-xs-12">
                <div class="form-inline">
                    <center>
                        <label style="font-size:24px;" class="header-label">Mutasi Promosi Karyawan</label>
                        <div class="form-group">
                            <div id="blok-key" class="col-md-2" <?php if (isset($h_flag) && $h_flag == '2'){echo trim("style='display:block;'");}else{echo trim("style='display:none;'");}?>>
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
        <form role="form" method="POST" action="<?php echo site_url('payroll/proses_mutasi_karyawan'); ?>" class="form-submit" name="" sync="sync">
        <!--##-->
        <div id="top-modul">
            <input id="method" name="method" value="insert" style="display:none;"/>
            <input id="pool" name="pool" value="" style="display:none;"/>
            <input id="user" style="display:none;" value="<?php echo $this->session->userdata['logged_in']['iduser']; ?>">
            <input id="month" style="display:none;" value="<?php echo date("m");  ?>">
            <input id="year" style="display:none;" value="<?php echo date("Y");  ?>">
            <input id="u_delete" style="display:none;" value="<?php echo site_url('payroll/trans_mutasi_karyawan'); ?>">
        </div>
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
                            <label>PT. ASAL</label>
                            <div class="input-group custom-search-form">
                                <input class="form-control" id="kode_pt" name="kode_pt" value="<?php if(isset($kode_pt_lama)){ echo $kode_pt_lama; } ?>" readonly="readonly">
                                <span class="input-group-btn">
                                    <button <?php if(isset($kode_sk)){ echo 'disabled="disabled"'; } ?> id="btn-pt" class="btn btn-default btn-modal" type="button" url="<?php echo site_url('accounting/list_site'); ?>" label="PT/SITE" attr-option="1" attr-table="kode_pt#no_lokasi#area#nama_pt#option_level" attr-hidden="no_lokasi#option_level" attr-target="list_site1">
                                        <i class="fa fa-chevron-down"></i>
                                    </button>
                                </span>
                            </div>
                        </div>
                    </div>
                    <div class="col-sm-10 col-md-9 col-lg-9 col-xs-9">
                        <label>&nbsp;</label>
                        <div class="form-group">
                            <input class="form-control n_need" readonly="readonly" id="nama_pt" value="<?php if(isset($site_lama['nama_pt'])){ echo trim($site_fullname_lama)." - ".$site_lama['nama_pt']; } ?>">
                        </div>
                    </div>
                </div>
                <div class="separator">&nbsp;</div>
                <div class="row">
                    <div class="col-sm-2 col-md-3 col-lg-3 col-xs-3">
                        <div class="form-group">
                            <label>NPK</label>
                            <div class="input-group custom-search-form">
                                <input class="form-control" id="kode_npk" name="kode_npk" value="<?php if(isset($kode_npk)){ echo $kode_npk; } ?>" readonly="readonly">
                                <span class="input-group-btn">
                                    <button <?php if(isset($kode_sk)){ echo 'disabled="disabled"'; } ?> id="btn-npk" class="btn btn-default btn-modal" type="button" url="<?php echo site_url('payroll/get_biodata_short'); ?>" label="LIST NPK" attr-required="#kode_pt" attr-coloumn="kode_pt" attr-table="no_npk#nama" attr-target="list_npk" attr-param="">
                                        <i class="fa fa-chevron-down"></i>
                                    </button>
                                </span>
                            </div>
                        </div>
                    </div>
                    <div class="col-sm-10 col-md-9 col-lg-9 col-xs-9">
                        <label>&nbsp;</label>
                        <div class="form-group">
                            <input class="form-control n_need" readonly="readonly" id="nama_npk" value="<?php if(isset($nama_npk)){ echo $nama_npk; } ?>">
                        </div>
                    </div>
                </div>
                <div class="separator">&nbsp;</div>
                <div class="row">
                    <div class="col-sm-10 col-md-10 col-lg-9">
                        <label>Nomor SK.</label>
                        <div class="form-group">
                            <input id="kode_sk" name="kode_sk" class="form-control" readonly="readonly" value="<?php if(isset($kode_sk)){ echo $kode_sk; } ?>" >
                        </div>
                    </div>
                    <div class="col-sm-2 col-md-2 col-lg-2 col-xs-2">
                        <label>&nbsp;</label>
                        <div class="form-group">
                          <button id="btn-proses" type="button" class="btn btn-success btn-sm" <?php if(isset($kode_sk)){ echo 'disabled="disabled"'; } ?>>Proses No SK. </button>
                        </div>
                    </div>
                </div>
                <div class="separator">&nbsp;</div>
                <div class="row">
                     <div class="col-sm-2 col-md-3 col-lg-3 col-xs-3">
                        <div class="form-group">
                            <label>NPK Atasan</label>
                            <div class="input-group custom-search-form">
                                 <input class="form-control" id="kode_fnpk" name="kode_fnpk" value="<?php if(isset($kode_fnpk)){ echo $kode_fnpk; } ?>" readonly="readonly">
                                <span class="input-group-btn">
                                    <button <?php if(isset($kode_sk)){ echo 'disabled="disabled"'; } ?> id="btn-npk" class="btn btn-default btn-modal" type="button" url="<?php echo site_url('payroll/get_biodata_short'); ?>" label="LIST NPK" attr-required="" attr-coloumn="" attr-table="no_npk#nama" attr-target="npk_atasan" attr-param="">
                                        <i class="fa fa-chevron-down"></i>
                                    </button>
                                </span>
                            </div>
                        </div>
                    </div>
                    <div class="col-sm-10 col-md-9 col-lg-9 col-xs-9">
                        <label>&nbsp;</label>
                        <div class="form-group">
                            <input class="form-control n_need" readonly="readonly" id="nama_fnpk" value="<?php if(isset($nama_fnpk)){ echo $nama_fnpk; } ?>">
                        </div>
                    </div>
                </div>
                 <div class="separator">&nbsp;</div>
               <div class="row">
                    <div class="col-sm-2 col-md-3 col-lg-3 col-xs-3">
                        <div class="form-group">
                            <label>Disetujui oleh</label>
                            <div class="input-group custom-search-form">
                                <input class="form-control" id="npk_approval" name="npk_approval" value="<?php if(isset($npk_approval)){ echo $npk_approval; } ?>" readonly="readonly">
                                <span class="input-group-btn">
                                    <button <?php if(isset($kode_sk)){ echo 'disabled="disabled"'; } ?> id="btn-npk" class="btn btn-default btn-modal" type="button" url="<?php echo site_url('payroll/get_biodata_short'); ?>" label="LIST NPK" attr-required="" attr-coloumn="" attr-table="no_npk#nama" attr-target="list_approval" attr-param="">
                                        <i class="fa fa-chevron-down"></i>
                                    </button>
                                </span>
                            </div>
                        </div>
                    </div>
                    <div class="col-sm-10 col-md-9 col-lg-9 col-xs-9">
                        <label>&nbsp;</label>
                        <div class="form-group">
                            <input class="form-control n_need" readonly="readonly" id="nama_approval" value="<?php if(isset($nama_approval)){ echo $nama_approval; } ?>">
                        </div>
                    </div>
                </div>
                <div class="separator">&nbsp;</div>
                
               <div class="row">
                    <div class="col-sm-2 col-md-3 col-lg-3 col-xs-3">
                        <div class="form-group">
                           <label>TTD Basah</label>
                            <div class="input-group custom-search-form">
                                <input class="form-control" id="approval_basah" name="approval_basah" value="<?php if(isset($approval_basah)){ echo $approval_basah; } ?>" readonly="readonly">
                                <span class="input-group-btn">
                                    <button <?php if(isset($approval_basah)){ echo 'disabled="disabled"'; } ?> id="btn-npk" class="btn btn-default btn-modal" type="button" url="<?php echo site_url('payroll/get_biodata_short'); ?>" label="LIST NPK" attr-required="" attr-coloumn="" attr-table="no_npk#nama" attr-target="approval_basah" attr-param="">
                                        <i class="fa fa-chevron-down"></i>
                                    </button>
                                </span>
                            </div>
                        </div>
                    </div>
                    <div class="col-sm-10 col-md-9 col-lg-9 col-xs-9">
                        <label>&nbsp;</label>
                        <div class="form-group">
                            <input class="form-control n_need" readonly="readonly" id="nama_approval_basah" value="<?php if(isset($nama_approval_basah)){ echo $nama_approval_basah; } ?>">
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-sm-2 col-md-3 col-lg-3 col-xs-3">
                        <div class="form-group">
                           <label>Mengetahui HRD</label>
                            <div class="input-group custom-search-form">
                                <input class="form-control" id="npk_hrd" name="npk_hrd" value="<?php if(isset($npk_hrd)){ echo $npk_hrd; } ?>" readonly="readonly">
                                <span class="input-group-btn">
                                    <button <?php if(isset($npk_hrd)){ echo 'disabled="disabled"'; } ?> id="btn-npk" class="btn btn-default btn-modal" type="button" url="<?php echo site_url('payroll/get_biodata_short'); ?>" label="LIST NPK" attr-required="" attr-coloumn="" attr-table="no_npk#nama" attr-target="npk_hrd" attr-param="">
                                        <i class="fa fa-chevron-down"></i>
                                    </button>
                                </span>
                            </div>
                        </div>
                    </div>
                    <div class="col-sm-10 col-md-9 col-lg-9 col-xs-9">
                        <label>&nbsp;</label>
                        <div class="form-group">
                            <input class="form-control n_need" readonly="readonly" id="nama_hrd" value="<?php if(isset($nama_hrd)){ echo $nama_hrd; } ?>">
                        </div>
                    </div>
                </div>
                <div class="separator">&nbsp;</div>
                <div class="row">
                    <div class="col-sm-2 col-md-3 col-lg-3 col-xs-3">
                        <div class="form-group">
                            <label>PT</label>
                            <div id="div_1">
                                <div class="input-group custom-search-form">
                                    <input class="form-control" id="kode_pt2" name="kode_pt2" value="<?php if(isset($kode_pt)){ echo $kode_pt; } ?>" readonly="readonly">
                                    <span class="input-group-btn">
                                        <button <?php echo $disabled; ?> id="btn-pt" class="btn btn-default btn-modal button-disabled" type="button" url="<?php echo site_url('accounting/list_site2'); ?>" label="PT/SITE" attr-option="1" attr-table="kode_pt#no_lokasi#area#nama_pt#option_level" attr-hidden="no_lokasi#option_level" attr-target="list_site2" disabled>
                                            <i class="fa fa-chevron-down"></i>
                                        </button>
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-sm-10 col-md-9 col-lg-9 col-xs-9">
                        <label>&nbsp;</label>
                        <div class="form-group">
                            <input class="form-control n_need" readonly="readonly" id="nama_pt2" value="<?php if(isset($site['nama_pt'])){ echo trim($site_fullname)." - ".$site['nama_pt']; } ?>">
                        </div>
                    </div>
                </div>
                <div class="separator">&nbsp;</div>
                <div class="row">
                    <div class="col-sm-2 col-md-3 col-lg-3 col-xs-3">
                        <div class="form-group">
                            <label>Direktorat</label>
                            <div id="div_2">
                                <div class="input-group custom-search-form">
                                    <input class="form-control" id="kode_kelompok1" name="kode_kelompok1" value="<?php if(isset($kode_kelompok1)){ echo $kode_kelompok1; } ?>" readonly="readonly">
                                    <span class="input-group-btn">
                                        <span class="input-group-btn">
                                            <button <?php echo $disabled; ?> id="btn-kelompok1" class="btn btn-default btn-modal button-disabled" type="button" url="<?php echo site_url('payroll/list_kelompok_organisasi'); ?>" label="List Divisi" attr-required="#kode_pt" attr-coloumn="kode_pt" attr-table="kode_organisasi#nama_organisasi" attr-target="list_kelompok1" attr-param="kelompok_organisasi=1" disabled>
                                                <i class="fa fa-chevron-down"></i>
                                            </button>
                                        </span>
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-sm-10 col-md-9 col-lg-9 col-xs-9">
                        <label>&nbsp;</label>
                        <div class="form-group">
                            <input class="form-control n_need" readonly="readonly" id="nama_kelompok1" value="<?php if(isset($nama_kelompok1)){ echo $nama_kelompok1; } ?>">
                        </div>
                    </div>
                </div>
                <div class="separator">&nbsp;</div>
                <div class="row">
                    <div class="col-sm-2 col-md-3 col-lg-3 col-xs-3">
                        <div class="form-group">
                            <label>Divisi</label>
                            <div id="div_3">
                                <div class="input-group custom-search-form">
                                    <input class="form-control" id="kode_kelompok2" name="kode_kelompok2" value="<?php if(isset($kode_kelompok2)){ echo $kode_kelompok2; } ?>" readonly="readonly">
                                    <span class="input-group-btn">
                                        <span class="input-group-btn">
                                            <button <?php echo $disabled; ?> id="btn-kelompok2" class="btn btn-default btn-modal button-disabled" type="button" url="<?php echo site_url('payroll/list_kelompok_organisasi'); ?>" label="List Divisi" attr-required="#kode_pt" attr-coloumn="kode_pt#kode_kelompok1" attr-table="kode_organisasi#nama_organisasi" attr-target="list_kelompok2" attr-param="kelompok_organisasi=2" disabled>
                                                <i class="fa fa-chevron-down"></i>
                                            </button>
                                        </span>
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-sm-10 col-md-9 col-lg-9 col-xs-9">
                        <label>&nbsp;</label>
                        <div class="form-group">
                            <input class="form-control n_need" readonly="readonly" id="nama_kelompok2" value="<?php if(isset($nama_kelompok2)){ echo $nama_kelompok2; } ?>">
                        </div>
                    </div>
                </div>
                <div class="separator">&nbsp;</div>
                <div class="row">
                    <div class="col-sm-2 col-md-3 col-lg-3 col-xs-3">
                        <div class="form-group">
                            <label>Departemen</label>
                            <div id="div_4">
                                <div class="input-group custom-search-form">
                                    <input class="form-control" id="kode_kelompok3" name="kode_kelompok3" value="<?php if(isset($kode_kelompok3)){ echo $kode_kelompok3; } ?>" readonly="readonly">
                                    <span class="input-group-btn">
                                        <button <?php echo $disabled; ?> id="btn-kelompok3" class="btn btn-default btn-modal button-disabled" type="button" url="<?php echo site_url('payroll/list_kelompok_organisasi'); ?>" label="List Departemen" attr-required="#kode_pt" attr-coloumn="kode_pt#kode_kelompok2" attr-table="kode_organisasi#nama_organisasi" attr-target="list_kelompok3" attr-param="kelompok_organisasi=3" disabled>
                                                <i class="fa fa-chevron-down"></i>
                                        </button>
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-sm-10 col-md-9 col-lg-9 col-xs-9">
                        <label>&nbsp;</label>
                        <div class="form-group">
                            <input class="form-control n_need" readonly="readonly" id="nama_kelompok3" value="<?php if(isset($nama_kelompok3)){ echo $nama_kelompok3; } ?>">
                        </div>
                    </div>
                </div>
                <div class="separator">&nbsp;</div>
                <div class="row" style="display:none;">
                    <div class="col-sm-2 col-md-3 col-lg-3 col-xs-3">
                        <div class="form-group">
                            <label>Bagian</label>
                            <div id="div_5">
                                <div class="input-group custom-search-form">
                                    <input class="form-control" id="kode_kelompok4" name="kode_kelompok4" value="<?php if(isset($kode_kelompok4)){ echo $kode_kelompok4; } ?>" readonly="readonly">
                                    <span class="input-group-btn">
                                        <button <?php echo $disabled; ?> id="btn-kelompok4" class="btn btn-default btn-modal button-disabled" type="button" url="<?php echo site_url('payroll/list_kelompok_organisasi'); ?>" label="List Bagian" attr-required="#kode_pt" attr-coloumn="kode_pt#kode_kelompok3" attr-table="kode_organisasi#nama_organisasi" attr-target="list_kelompok4" attr-param="kelompok_organisasi=4" disabled>
                                                <i class="fa fa-chevron-down"></i>
                                        </button>
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-sm-10 col-md-9 col-lg-9 col-xs-9">
                        <label>&nbsp;</label>
                        <div class="form-group">
                            <input class="form-control n_need" readonly="readonly" id="nama_kelompok4" value="<?php if(isset($nama_kelompok4)){ echo $nama_kelompok4; } ?>">
                        </div>
                    </div>
                </div>
                <div class="separator">&nbsp;</div>
                <div class="row">
                    <div class="col-sm-2 col-md-3 col-lg-3 col-xs-3">
                        <div class="form-group">
                            <label>Jabatan</label>
                            <div id="div_8">
                                <div class="input-group custom-search-form">
                                    <input class="form-control" id="kode_kelompok6" name="kode_kelompok6" value="<?php if(isset($kode_kelompok6)){ echo $kode_kelompok6; } ?>" readonly="readonly">
                                    <span class="input-group-btn">
                                        <button <?php echo $disabled; ?> id="btn-kelompok6" class="btn btn-default btn-modal button-disabled" type="button" url="<?php echo site_url('payroll/list_kelompok_organisasi'); ?>" label="List Bagian" attr-required="#kode_pt" attr-coloumn="kode_pt#kode_kelompok6" attr-table="kode_organisasi#nama_organisasi" attr-target="list_kelompok6" attr-param="kelompok_organisasi=6" disabled>
                                                <i class="fa fa-chevron-down"></i>
                                        </button>
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-sm-10 col-md-9 col-lg-9 col-xs-9">
                        <label>&nbsp;</label>
                        <div class="form-group">
                            <input class="form-control n_need" readonly="readonly" id="nama_kelompok6" name="nama_kelompok6" value="<?php if(isset($nama_kelompok6)){ echo $nama_kelompok6; } ?>">
                        </div>
                    </div>
                </div>
                <div class="separator">&nbsp;</div>
                <div class="row">
                    <div class="col-sm-2 col-md-3 col-lg-3 col-xs-3">
                        <div class="form-group">
                            <label>Status</label>
                            <div id="div_6">
                                <div class="input-group custom-search-form">
                                    <input class="form-control" id="kode_status" name="kode_status" value="<?php if(isset($kode_status)){ echo $kode_status; } ?>" readonly="readonly">
                                    <span class="input-group-btn">
                                        <button id="btn-status" class="btn btn-default button-disabled" type="button" disabled>
                                            <i class="fa fa-chevron-down"></i>
                                        </button>
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-sm-6 col-md-6 col-lg-6 col-xs-6">
                        <label>&nbsp;</label>
                        <div class="form-group">
                            <input class="form-control n_need" readonly="readonly" id="nama_status" value="<?php if(isset($nama_status)){ echo $nama_status; } ?>">
                        </div>
                    </div>
                    <div class="col-sm-2 col-md-3 col-lg-3 col-xs-3">
                        <div class="form-group">
                            <label>Golongan</label>
                            <div id="div_7">
                                <div class="input-group custom-search-form">
                                    <input class="form-control" id="kode_kelompok5" name="kode_kelompok5" value="<?php if(isset($kode_kelompok5)){ echo $kode_kelompok5; } ?>" style="display:none;">
                                    <input class="form-control" id="nama_kelompok5" value="<?php if(isset($nama_kelompok5)){ echo $nama_kelompok5; } ?>" readonly="readonly">
                                    <span class="input-group-btn">
                                         <button <?php echo $disabled; ?> id="btn-gol" class="btn btn-default btn-modal button-disabled" type="button" url="<?php echo site_url('payroll/list_kelompok_organisasi'); ?>" label="List Golongan" attr-required="#kode_pt" attr-coloumn="kode_pt" attr-table="kode_organisasi#nama_organisasi" attr-target="list_kelompok5" attr-param="kelompok_organisasi=5" disabled>
                                                <i class="fa fa-chevron-down"></i>
                                        </button>
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>


            </div>
            <!--RIGHT COL-->
            <div class="col-sm-6 col-md-6 col-lg-6 col-xs-6">
                <div class="pembungkus" style="margin-top:8px;">
                    <div class="row">
                        <div class="col-sm-12 col-md-12 col-lg-12 col-xs-12">
                            <div class="form-inline pembungkus-lokasi" style="float:left;">
                                <label>Status Promosi &nbsp;&nbsp;&nbsp;&nbsp;: </label>
                                <div class="form-group">
                                <?php
                                $promosi1 = 'checked';
                                $promosi2 = ''; 
                                if (isset($promosi)){
                                    if ($promosi == 2) {
                                        $promosi1 = '';
                                        $promosi2 = 'checked';
                                    }
                                }
                                ?>
                                    <label class="radio-inline">
                                        <input <?php echo $disabled; ?> type="radio" name="optionPromosi" id="optionPromosi1" value="1" <?php echo $promosi1; ?>>PROMOSI
                                    </label>
                                    <label class="radio-inline">
                                        <input <?php echo $disabled; ?> type="radio" name="optionPromosi" id="optionPromosi2" value="2" <?php echo $promosi2; ?>>TETAP
                                    </label>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="separator">&nbsp;</div>
                <div class="separator">&nbsp;</div>
                <div class="separator">&nbsp;</div>
                <div class="pembungkus">
                    <div class="row">
                        <div class="col-sm-12 col-md-12 col-lg-12 col-xs-12">
                            <div class="form-inline pembungkus-lokasi" style="float:left;">
                                <label>Domisili &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;:</label>
                                <div class="form-group">
                                <?php
                                $lokasi1 = 'checked';
                                $lokasi2 = ''; 
                                $lokasi3 = '';
                                if (isset($lokasi)){
                                    if ($lokasi == 2) {
                                        $lokasi1 = '';
                                        $lokasi2 = 'checked';
                                        $lokasi3 = '';
                                    }

                                    if ($lokasi == 3) {
                                        $lokasi1 = '';
                                        $lokasi2 = '';
                                        $lokasi3 = 'checked';
                                    }
                                }
                                ?>
                                    <label class="radio-inline">
                                        <input <?php echo $disabled; ?> type="radio" name="optionLokasi" id="optionLokasi1" value="1" <?php echo $lokasi1; ?>>HO
                                    </label>
                                    <label class="radio-inline">
                                        <input <?php echo $disabled; ?> type="radio" name="optionLokasi" id="optionLokasi2" value="2" <?php echo $lokasi2; ?>>SITE
                                    </label>
                                    <label class="radio-inline">
                                        <input <?php echo $disabled; ?> type="radio" name="optionLokasi" id="optionLokasi3" value="3" <?php echo $lokasi3; ?>>AREA
                                    </label>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="separator">&nbsp;</div>
                <div class="row" style="margin-top:11px;margin-bottom:0px;">
                    <div class="col-sm-3 col-md-3 col-lg-3 col-xs-3">
                        <label>Tanggal Transaksi</label>
                        <div class="form-group">
                            <input <?php echo $disabled; ?> class="form-control" id="tgl_transaksi" name="tgl_transaksi" value="<?php if(isset($tgl_transaksi)){ echo $tgl_transaksi; }else { echo date("d/m/Y"); } ?>">
                            <input style="display:none;" class="form-control" id="tgl_sk" name="tgl_sk" value="<?php if(isset($tgl_sk)){ echo $tgl_sk; }else { echo date("d/m/Y"); } ?>">
                        </div>
                    </div>
                     <div class="hid-2" <?php if(isset($tgl_berlaku)){ if($kode_jenis != '11'){  echo "style='display:none'"; }} ?>>
                        <div class="col-sm-3 col-md-3 col-lg-3 col-xs-3">
                            <label>Tanggal Berlaku Acting</label>
                            <div class="form-group">
                                <input <?php echo $disabled; ?> class="form-control n_need" id="tgl_berlaku" name="tgl_berlaku" value="<?php if(isset($tgl_berlaku)){ echo $tgl_berlaku; }else { echo date("d/m/Y"); } ?>">
                            </div>
                        </div>
                    </div>
                     <div class="hid-2" <?php if(isset($tgl_berlaku)){ if($kode_jenis != '11'){  echo "style='display:none'"; }} ?> >
                       <!-- <!--  <!-- <div class="col-sm-3 col-md-3 col-lg-3 col-xs-6">
                            <label>Akhir Acting</label>
                            <div class="form-group">
                                <input <?php echo $disabled; ?> class="form-control n_need"  id="tgl_promosi" name="tgl_promosi" value="<?php if(isset($tgl_promosi)){ echo $tgl_promosi; }else { echo date("d/m/Y"); } ?>">
                            </div>
                        </div> --> 
                        <div class="col-sm-2 col-md-2 col-lg-3 col-xs-2" >
                            <label>Masa Acting (Bulan)</label>
                            <div class="form-group">
                                <input <?php echo $disabled; ?>  class="form-control n_need" id="jumlah_bulan" name="jumlah_bulan" value="<?php if(isset($jumlah_bulan)){ echo $jumlah_bulan; }else { echo '0'; } ?>">
                            </div>
                        </div>
                    </div>
                </div>
                <div class="separator hid-2" style="display:none;">&nbsp;</div>
                <div class="row hid-2" style="display:none;">
                    <div class="col-sm-3 col-md-3 col-lg-3 col-xs-3" style="display:none;">
                        <label>Perpanjangan Ke</label>
                        <div class="form-group">
                            <input type="hidden" <?php echo $disabled; ?> class="form-control n_need" id="kode_perpanjangan" name="kode_perpanjangan" value="<?php if(isset($kode_perpanjangan)){ echo $kode_perpanjangan; }else { echo '0'; } ?>">
                        </div>
                    </div>
                </div>
                <div class="pembungkus" style="margin-top:8px;">
                    <div class="row">
                        <div class="col-sm-12 col-md-12 col-lg-12 col-xs-12">
                            <div class="form-inline pembungkus-lokasi">
                                <label></label>
                                <div class="form-group">
                                    <label class="radio-inline" style="font-size:18px;">PILIH PERUBAHAAN</label>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="separator">&nbsp;</div>
                    <div class="separator">&nbsp;</div>
                    <div class="row">
                        <div class="col-sm-12 col-md-12 col-lg-12 col-xs-12">
                            <div class="form-inline pembungkus-lokasi" style="float:left;">
                                <label>&nbsp;</label>
                                <div class="form-group">
                                    <label class="radio-inline">
                                        <input type="checkbox" id="chk_1" <?php echo $disabled; ?>> PT
                                    </label>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-sm-12 col-md-12 col-lg-12 col-xs-12">
                            <div class="form-inline pembungkus-lokasi" style="float:left;">
                                <label>&nbsp;</label>
                                <div class="form-group">
                                    <label class="radio-inline">
                                        <input type="checkbox" id="chk_2" <?php echo $disabled; ?>> DIREKTORAT
                                    </label>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-sm-12 col-md-12 col-lg-12 col-xs-12">
                            <div class="form-inline pembungkus-lokasi" style="float:left;">
                                <label>&nbsp;</label>
                                <div class="form-group">
                                    <label class="radio-inline">
                                        <input type="checkbox" id="chk_3" <?php echo $disabled; ?>> DIVISI
                                    </label>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-sm-12 col-md-12 col-lg-12 col-xs-12">
                            <div class="form-inline pembungkus-lokasi" style="float:left;">
                                <label>&nbsp;</label>
                                <div class="form-group">
                                    <label class="radio-inline">
                                        <input type="checkbox" id="chk_4" <?php echo $disabled; ?>> DEPARTEMEN
                                    </label>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="row" style="display:none;">
                        <div class="col-sm-12 col-md-12 col-lg-12 col-xs-12">
                            <div class="form-inline pembungkus-lokasi" style="float:left;">
                                <label>&nbsp;</label>
                                <div class="form-group">
                                    <label class="radio-inline">
                                        <input type="checkbox" id="chk_5" <?php echo $disabled; ?>> BAGIAN
                                    </label>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-sm-12 col-md-12 col-lg-12 col-xs-12">
                            <div class="form-inline pembungkus-lokasi" style="float:left;">
                                <label>&nbsp;</label>
                                <div class="form-group">
                                    <label class="radio-inline">
                                        <input type="checkbox" id="chk_6" <?php echo $disabled; ?>> STATUS
                                    </label>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-sm-12 col-md-12 col-lg-12 col-xs-12">
                            <div class="form-inline pembungkus-lokasi" style="float:left;">
                                <label>&nbsp;</label>
                                <div class="form-group">
                                    <label class="radio-inline">
                                        <input type="checkbox" id="chk_7" <?php echo $disabled; ?>> GOLONGAN
                                    </label>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-sm-12 col-md-12 col-lg-12 col-xs-12">
                            <div class="form-inline pembungkus-lokasi" style="float:left;">
                                <label>&nbsp;</label>
                                <div class="form-group">
                                    <label class="radio-inline">
                                        <input type="checkbox" id="chk_8" <?php echo $disabled; ?>> JABATAN
                                    </label>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!--END-->
            <div class="col-sm-12 col-md-12 col-lg-12 col-xs-12">
                <div class="row">&nbsp;</div>
                <div class="row button-container">
                    <div class="col-sm-9 col-md-8 col-lg-9 col-xs-9">
                        <button id='btn-print1' type="button" class="btn btn-primary btn-sm" attr-url="<?php echo site_url("payroll/cetak_mutasi_karyawan"); ?>" attr-coloumn="kode_pt#kode_sk#tgl_transaksi" modul="report#1" style="margin-left:20px;" data-toggle="tooltip" data-placement="top" title="Cetak ke layar">
                        <p class="fa fa-file-text" style="margin:0 0 0px;"></p>
                        </button>
                        <button id="btn-new" type="button" class="btn btn-primary btn-sm" url="<?php echo site_url('payroll/trans_mutasi_karyawan'); ?>" data-toggle="tooltip" data-placement="top" title="Transaksi baru">
                            <p class="fa fa-pencil" style="margin:0 0 0px;"></p>
                        </button>
                        <button  id="btn-delete" type="button" class="btn btn-danger btn-sm" data-toggle="tooltip" data-placement="top" title="Hapus transaksi" attr-data="#kode_pt,#kode_sk,#kode_npk,#kode_fnpk" url="<?php echo site_url('payroll/trans_mutasi_karyawan'); ?>" attr-not="not">
                            <p class="fa fa-trash-o" style="margin:0 0 0px;"></p>
                        </button>
                        <button <?php echo $disabled; ?> id="btn-save" toogle="disable" type="button" class="btn btn-primary btn-sm" data-toggle="tooltip" data-placement="top" title="Simpan Semua" attr-coloumn="kode_pt#kode_sk">
                            <p class="fa fa-save" style="margin:0 0 0px;"></p>
                        </button>
                    </div>
                    <div class="col-sm-3 col-md-3 col-lg-3 col-xs-3">
                        <button id="btn-batal" role="long" type="button" class="btn btn-warning btn-sm" style="background-color:#C26304;" attr-coloumn="kode_pt" attr-data="#kode_pt,#kode_sk">Batal Simpan</button>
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