<!-- untuk commit -->
<!-- Page-Level Demo Scripts - Notifications - Use for reference -->
<?php 
    $disabled="";
    if (isset($h_flag) && $h_flag == '2'){
        $disabled = "disabled";
    }
?>
<script type="text/javascript">
var u_site = '<?php echo site_url("payroll/getSiteList"); ?>';
var u_akt = '<?php echo site_url("accounting/get_kode_aktivitas"); ?>';
var u_perk = '<?php echo site_url("accounting/get_kode_perkiraan"); ?>';
var u_lokasi = '<?php echo site_url("landclear/get_lokasi_list"); ?>';
var u_npk = '<?php echo site_url("payroll/get_biodata_short"); ?>';
</script>

<script src="<?php echo base_url();?>js/main/main.js"></script>
<script>
// tooltip demo
$(document).ready(function() {
    load_masking();
    $(document).on('click',"input[id^='optionLokasi']" ,function() {
        var len = $('#tbl-input-row').length;
        var sat = $('#tbl-input-row tr:first').find('td:nth-child(4)').find('input:text').val();
        
        if (len > 1 && (sat != "-" || sat != "")) {
            jAlert('HAPUS DETAIL TERLEBIH DAHULU', 'Warning');
            return false;
        }
    });

    $("#btn-nomer").click(function() {
        var site_id = $('#input-site-id').val();
        if (typeof site_id === "undefined" || site_id.length == 0) {
            jAlert('KODE PT KOSONG!','Warning');
            return false;
        }else{
            var url = '<?php echo site_url("spk/get_list_kontrak_heading"); ?>';
            var param = $.param({ 'site-id' : site_id });
            
            $.ajax({ // ajax call starts
                type : 'POST',
                url: url, // JQuery loads serverside.php
                dataType: 'json', // Choosing a JSON datatype
                data: param,
                success: function(data) // Variable data contains the data we get from serverside
                {   
                    var n = data.data.length;
                    var dor=   new Array;
                    if (n != 0) {
                        $('#global-modal-label').text('LIST KONKTRAK');
                        $('#global-sel-id').html('');
                        $('#global-sel-id').append('<tbody>');
                        var html = "";
                        $.each(data.data, function(i,row){
                            dor["no_kontrak"]    = $.trim(row.no_kontrak);
                            dor["tgl_penunjukkan"] = $.trim(row.tgl_penunjukkan);
                            dor["nama_kontraktor"] = $.trim(row.nama_kontraktor);
                            html+= '<tr>'
                                        +'<td>'+dor["no_kontrak"]+'</td>'
                                        +'<td>'+dor["tgl_penunjukkan"]+'</td>'
                                        +'<td>'+dor["nama_kontraktor"]+'</td>'
                                    +'</tr>';
                        });
                        $('#global-sel-id').attr('modal','kontrak_list');
                        $('#global-sel-id').append(html);
                        $('#global-sel-id').append('</tbody>');
                        $('#global-modal').modal('show');
                        
                    }else{
                        jAlert('LIST KONTRAK KOSONG!', 'Warning');
                    }
                }
            });
        }
    });

    $(document).on('click', '#btn-ctk' ,function() {
        console.log('test');
        var no_tk = $('#no_tk').val();
        no_tk = no_tk.replace(new RegExp("/", 'g'),"_");
        var url = "<?php echo site_url('spk/cetak_tk') ?>";
       
        var url = url+'/'+no_tk;
        window.open(url);
    });

    $(document).on('click', '#btn-proses-nomor' ,function() {    
        var site_id = $('#input-site-id').val();
        var no_akhir = 0;
        if (typeof site_id === "undefined" || site_id.length == 0) {
            jAlert('KODE PT KOSONG!','Warning');
            return false;
        }else{
            var url = '<?php echo site_url("spk/get_last_tk"); ?>/'+site_id;
            $.ajax({ // ajax call starts
                type : 'POST',
                url: url, // JQuery loads serverside.php
                dataType: 'json', // Choosing a JSON datatype
                data: null,
                success: function(data) // Variable data contains the data we get from serverside
                {   
                    var n = data.tkData.length;
                    var zero = new Padder(3);
                    if (n != 0) {
                        $.each(data.tkData, function(i,row){
                            no_akhir = parseInt(row.no_akhir)+1;
                        });
                    }else{
                        no_akhir = 1;
                    }

                    var zero2 = new Padder(2);
                    var user_id = zero2.pad($('#user').val());
                    var site_id = $('#input-site-id').val();
                    var month = $('#month').val();
                    var year = $('#year').val();

                    var lokasi = $('input[id^="optionLokasi"]:checked').val();
                    var full_kode = 'TK.'+zero.pad(no_akhir)+'/'+site_id+'/'+month+'-'+year+'.'+no_lokasi+'-'+user_id;
                    $('#no_tk').val(full_kode);
                    $('#btn-proses-nomor').prop('disabled',true);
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
                $('#input-site-id').val($.trim(row[0]));
                get_site_name('<?php echo site_url("accounting/get_accounting_pt_name"); ?>',$.trim(row[0]),$.trim(row[1]));
                no_lokasi = $.trim(row[2]);
                $('#global-modal').modal('hide');
            }
        }else if(modal == 'kontrak_list'){
            if (typeof row[0] !== "undefined") {
                $('#nomer-id').val($.trim(row[0]));
                $('#input-date').val($.trim(row[1]));

                var url = '<?php echo site_url("spk/get_list_kontrak_detail"); ?>';
                var param = $.param({ 'site-id' : $('#input-site-id').val() , 'nomer-id' : $.trim(row[0]) });
                
                $.ajax({ // ajax call starts
                    type : 'POST',
                    url: url, // JQuery loads serverside.php
                    dataType: 'json', // Choosing a JSON datatype
                    data: param,
                    success: function(data) // Variable data contains the data we get from serverside
                    {   
                       var n = data.data.length;
                        if (n != 0) {
                            var masa1 = $.trim(data.data[0].tgl_mulai);
                            var masa2 = $.trim(data.data[0].tgl_akhir);
                            var k_kontraktor = $.trim(data.data[0].kode_kontraktor);
                            var n_kontraktor = $.trim(data.data[0].nama_kontraktor);
                            var n_proyek = $.trim(data.data[0].nama_proyek);
                            var k_kelompok = $.trim(data.data[0].kelompok);
                            var n_kelompok = $.trim(data.data[0].nama_kelompok);
                            var t_kontrak = $.trim(data.data[0].nilai_kontrak);
                            var terbilang = $.trim(data.data[0].terbilang);
                            var t_bahp = $.trim(data.data[0].total_bahp);
                            var terbilang2 = $.trim(data.data[0].terbilang2);
                            var lama_retensi_baru = $.trim(data.data[0].lama_retensi_baru);
                            var lama_retensi = $.trim(data.data[0].lama_retensi);

                            if(lama_retensi == '') {
                                lama_retensi = 0;
                            }

                            $('#masa1').val(masa1);
                            $('#masa2').val(masa2);
                            $('#kontraktor').val(k_kontraktor);
                            $('#kontraktor-name').val(n_kontraktor);
                            $('#proyek-id').val(n_proyek);
                            $('#pekerjaan-id').val(k_kelompok);
                            $('#pekerjaan-name').val(n_kelompok);
                            $('#total-id').autoNumeric('set',t_kontrak);
                            $('#terbilang-id').val('# '+terbilang+' rupiah #');
                            $('#total-bahp-id').autoNumeric('set',t_bahp);
                            $('#terbilang-bahp-id').val('# '+terbilang2+' rupiah #');
                            $('#lama_retensi').val(lama_retensi_baru);
                            $('#lama_retensi_kontrak').val(lama_retensi);
                            load_masking();
                        }
                    }
                });

                $('#global-modal').modal('hide');
                
            }    
        } else if (modal.indexOf('npk_list') >= 0) {
            if (typeof row[0] !== "undefined") {
                
                var index = modal.replace('npk_list','');
                $('#kode_npk'+index).val($.trim(row[0]));
                $('#nama_npk'+index).val($.trim(row[2]));
                $('#global-modal').modal('hide');
            }
        }

    });
//end//
});

function load_masking(){
    $('#total-id,#total-bahp-id').autoNumeric('init', {aSep: '.', aDec: ','});
}
</script>

<h1 class="page-header">Tutup Kontrak</h1>
<h5><a href="<?php echo site_url('spk');?>">SPK & BAHP</a> / Tutup Kontrak</h5>
<div class="panel panel-default">
    <div class="panel-heading header-container">
        <div class="row">
            <div class="col-sm-12 col-md-12 col-lg-12 col-xs-12">
                <div class="form-inline">
                    <center>
                        <label style="font-size:24px;" class="header-label">Tutup Kontrak</label>
                        <div class="form-group">
                            <div id="blok-key" class="col-sm-2 col-md-2 col-lg-2 col-xs-2" <?php if (isset($h_flag) && $h_flag == '2'){echo trim("style='display:block;'");}else{echo trim("style='display:none;'");}?>>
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
        <form role="form" method="POST" action="<?php echo site_url('spk/proses_tutup_kontrak'); ?>" class="form-submit" name="" sync="sync">
        <!--##-->
        <div id="top-modul">
            <input id="modul" value="spk:trans_tutup" style="display:none;"/>
            <input id="method" name="method" value="insert" style="display:none;"/>
            <input id="pool" name="pool" value="" style="display:none;"/>
            <input id="selectedRow" name="selectedRow" type="text" value="0" style="display:none;"/>
            <input id="user" style="display:none;" value="<?php echo $this->session->userdata['logged_in']['iduser']; ?>">
            <input id="u_delete" style="display:none;" value="<?php echo site_url("spk/trans_tutup_kontrak"); ?>">
            <input id="month" style="display:none;" value="<?php echo date("m");  ?>">
            <input id="year" style="display:none;" value="<?php echo date("Y");  ?>">
            <input name="is_report" value="no" style="display:none;"/>
        </div>
        <!--##-->   
        <div class="row-fluid">
            <div id="head-modul">
            <!--MIDDLE COL-->
            <div class="col-sm-12 col-md-12 col-lg-12 col-xs-12">
                <div class="row">
                    <div class="col-sm-2 col-md-3 col-lg-2 col-xs-2">
                        <div class="form-group">
                            <label>PT/SITE</label>
                            <div class="input-group custom-search-form">
                                <input class="form-control" id="input-site-id" name="input-site-id" value="<?php if(isset($site_id)){ echo $site_id; } ?>" readonly="readonly">
                                <span class="input-group-btn">
                                    <button id="btn-site" class="btn btn-default" type="button">
                                        <i class="fa fa-chevron-down"></i>
                                    </button>
                                </span>
                            </div>
                        </div>
                    </div>
                    <div class="col-sm-10 col-md-9 col-lg-10 col-xs-10">
                        <label>&nbsp;</label>
                        <div class="form-group">
                            <input class="form-control n_need" readonly="readonly" id="input-site-name" value="<?php if(isset($site['nama_pt'])){ echo $site_fullname." - ".$site['nama_pt']; } ?>">
                        </div>
                    </div>
                </div>
                <div class="separator">&nbsp;</div>
                <fieldset class="scheduler-border col-lg-12 col-md-12" style="border:1px solid;padding-bottom:10px;">
                    <legend class="scheduler-border" style="width:auto;">Tutup Kontrak</legend>
                    <div class="row">
                        <div class="col-sm-5 col-md-5 col-lg-6 col-xs-5">
                            <label>Nomor Transaksi.</label>
                            <input id="no_tk" name="no_tk" class="form-control" readonly="readonly" value="<?php  if(isset($no_transaksi)){ echo $no_transaksi; } ?>" >
                        </div>
                        <div class="col-sm-2 col-md-2 col-lg-1 col-xs-2">
                            <label>&nbsp;</label>
                            <button id="btn-proses-nomor" type="button" class="btn btn-success btn-sm" <?php if(isset($no_transaksi)){ echo 'disabled="disabled"'; } ?>>Proses No Transaksi. </button>
                        </div>
                        <div class="col-sm-5 col-md-5 col-lg-2 col-xs-5">
                            <label>Tgl Transaksi.</label>
                            <input <?php echo $disabled; ?> id="tgl_tutup_kontrak" name="tgl_tutup_kontrak" class="form-control datetime" value="<?php if(isset($tgl_tutup_kontrak)){ echo $tgl_tutup_kontrak;} else { echo date('d/m/Y');} ?>" >
                        </div>
                    </div>
                </fieldset>
                <fieldset class="scheduler-border col-lg-12 col-md-12" style="border:1px solid;padding-bottom:10px;">
                    <legend class="scheduler-border" style="width:auto;">Kontrak</legend>
                    <div class="row">
                        <div class="col-sm-10 col-md-9 col-lg-6 col-xs-10">
                            <div class="form-group">
                                <label>Nomer Kontrak</label>
                                <div class="input-group custom-search-form">
                                    <input class="form-control" id="nomer-id" name="nomer-id" readonly="readonly" value="<?php echo (isset($no_kontrak) ? $no_kontrak : '');?>">
                                    <span class="input-group-btn">
                                        <button <?php echo $disabled; ?> id="btn-nomer" class="btn btn-default" type="button">
                                            <i class="fa fa-chevron-down"></i>
                                        </button>
                                    </span>
                                </div>
                            </div>
                        </div>
                        <div class="col-sm-2 col-md-2 col-lg-2 col-xs-2">
                            <div class="form-group">
                                <label>Tanggal Kontrak</label>
                                <input id="input-date" name="input-date" class="form-control datetime" value="<?php echo(isset($tgl_kontrak)?$tgl_kontrak:date('d/m/Y')) ?>" readonly="readonly"/>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-sm-4 col-md-4 col-lg-2 col-xs-4">
                            <div class="form-group">
                                <label>Masa Kontrak</label>
                                <input id="masa1" name="masa1" class="form-control n_need" readonly="readonly" value="<?php echo(isset($tgl_mulai)?$tgl_mulai:'');?>"/>
                            </div>
                        </div>
                        <div class="col-sm-4 col-md-4 col-lg-2 col-xs-4">
                            <div class="form-group">
                                <label>&nbsp;</label>
                                <input id="masa2" name="masa2" class="form-control n_need" readonly="readonly" value="<?php echo(isset($tgl_akhir)?$tgl_akhir:'');?>"/>
                            </div>
                        </div>
                        <div class="col-sm-4 col-md-4 col-lg-2 col-xs-4">
                            <div class="form-group">
                                <label>Lama Retensi</label>
                                <input <?php echo $disabled; ?> id="lama_retensi" name="lama_retensi" class="form-control" value="<?php echo(isset($lama_retensi)?$lama_retensi:0);?>"/>
                                <input id="lama_retensi_kontrak" name="lama_retensi_kontrak" type="hidden" value="<?php echo(isset($lama_retensi_kontrak)?$lama_retensi_kontrak:0);?>"/>
                            </div>
                        </div>
                        <div class="col-sm-4 col-md-5 col-lg-2 col-xs-4">
                            <div class="form-group">
                                <label>Kontraktor</label>
                                <div class="input-group custom-search-form">
                                    <input class="form-control n_need" id="kontraktor" name="kontraktor" value="<?php if(isset($k_kontraktor)){ echo $k_kontraktor; } ?>" readonly="readonly">
                                </div>
                            </div>
                        </div>
                        <div class="col-sm-8 col-md-7 col-lg-4 col-xs-8">
                            <label>&nbsp;</label>
                            <div class="form-group">
                                <input class="form-control n_need" readonly="readonly" id="kontraktor-name" value="<?php if(isset($n_kontraktor)){ echo $n_kontraktor; } ?>">
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-sm-12 col-md-12 col-lg-6 col-xs-12">
                            <label>Nama Proyek</label>
                            <input id="proyek-id" name="proyek" class="form-control n_need" readonly="readonly" value="<?php if(isset($n_proyek)){ echo $n_proyek; } ?>"/>
                        </div>
                        <div class="col-sm-4 col-md-5 col-lg-2 col-xs-4">
                            <div class="form-group">
                                <label>Jenis Pekerjaan</label>
                                <div class="input-group custom-search-form">
                                    <input class="form-control n_need" id="pekerjaan-id" name="pekerjaan-id" value="<?php if(isset($k_pekerjaan)){ echo $k_pekerjaan; } ?>" readonly="readonly">
                                </div>
                            </div>
                        </div>
                        <div class="col-sm-8 col-md-7 col-lg-4 col-xs-8">
                            <label>&nbsp;</label>
                            <div class="form-group">
                                <input class="form-control n_need" readonly="readonly" id="pekerjaan-name" value="<?php if(isset($n_pekerjaan)){ echo $n_pekerjaan; } ?>">
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-sm-6 col-md-6 col-lg-6 col-xs-6">
                            <label>Total Kontrak :</label>
                            <div class="form-group">
                                 <input id="total-id" name="total-id" readonly="readonly" class="form-control number-container n_need" value="<?php if(isset($t_head)){ echo $t_head; }else{ echo '0'; }?>">
                            </div>
                        </div>
                        <div class="col-sm-6 col-md-6 col-lg-6 col-xs-6">
                            <label>Total BAHP:</label>
                            <div class="form-group">
                                 <input id="total-bahp-id" name="total-bahp-id" readonly="readonly" class="form-control number-container n_need" value="<?php if(isset($t_head_bahp)){ echo $t_head_bahp; }else{ echo '0'; }?>">
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-sm-6 col-md-6 col-lg-6 col-xs-6">
                            <label>Total Kontrak Terbilang :</label>
                            <div class="form-group">
                                 <input id="terbilang-id" name="terbilang-id" readonly="readonly" class="form-control centering n_need" value="<?php if(isset($terbilang)){ echo '# '.$terbilang.' #'; }?>">
                            </div>
                        </div>
                        <div class="col-sm-6 col-md-6 col-lg-6 col-xs-6">
                            <label>Total BAHP Terbilang :</label>
                            <div class="form-group">
                                 <input id="terbilang-bahp-id" name="terbilang-bahp-id" readonly="readonly" class="form-control centering n_need" value="<?php if(isset($terbilang2)){ echo '# '.$terbilang2.' #'; }?>">
                            </div>
                        </div>
                    </div>
                </fieldset>    
                <div class="separator">&nbsp;</div>
                <div class="separator">&nbsp;</div>
                <div class="separator">&nbsp;</div>
                <div class="separator">&nbsp;</div>
            </div>
          </div>
        </div>
        <div class="separator">&nbsp;</div>
        <div class="row">
            <div class="col-sm-2 col-md-4 col-lg-2 col-xs-3" style="margin-left:10px;margin-top:10px">
                <div class="form-group">
                    <label>Disetujui,</label>
                    <div class="input-group custom-search-form">
                        <input <?php echo $disabled; ?> class="form-control" id="kode_npk1" name="kode_npk1" placeholder="NPK" value="<?php if(isset($kode_npk1)){ echo $kode_npk1; } ?>">
                        <span class="input-group-btn">
                            <button <?php echo $disabled; ?> id="btn-npk1" class="btn btn-default btn-modal" type="button" url="<?php echo site_url('payroll/get_biodata_short'); ?>" label="LIST NPK" attr-required="#input-site-id" attr-coloumn="input-site-id" attr-table="no_npk#nama#nama_jabatan" attr-target="npk_list1" attr-param="util_auth=1">
                                <i class="fa fa-chevron-down"></i>
                            </button>
                        </span>
                    </div>
                    <div class="form-group">
                        <label>&nbsp;</label>
                        <input class="form-control" id="nama_npk1" name="nama_npk1" value="<?php if(isset($nama_npk1)){ echo $nama_npk1; }?>" placeholder="Nama" readonly="readonly">
                    </div>
                </div>
            </div>
            <div class="col-sm-2 col-md-4 col-lg-2 col-xs-3" style="margin-left:10px;margin-top:10px">
                <div class="form-group">
                    <label>Disetujui,</label>
                    <div class="input-group custom-search-form">
                        <input <?php echo $disabled; ?> class="form-control" id="kode_npk2" name="kode_npk2" placeholder="NPK" value="<?php if(isset($kode_npk2)){ echo $kode_npk2; }?>">
                        <span class="input-group-btn">
                            <button <?php echo $disabled; ?> id="btn-npk2" class="btn btn-default btn-modal" type="button" url="<?php echo site_url('payroll/get_biodata_short'); ?>" label="LIST NPK" attr-required="#input-site-id" attr-coloumn="input-site-id" attr-table="no_npk#nama#nama_jabatan" attr-target="npk_list2" attr-param="util_auth=1">
                                <i class="fa fa-chevron-down"></i>
                            </button>
                        </span>
                    </div>
                    <div class="form-group">
                        <label>&nbsp;</label>
                        <input class="form-control" id="nama_npk2" name="nama_npk2" value="<?php if(isset($nama_npk2)){ echo $nama_npk2; }?>" placeholder="Nama" readonly="readonly">
                    </div>
                </div>
            </div>
            <div class="col-sm-2 col-md-4 col-lg-2 col-xs-3" style="margin-left:10px;margin-top:10px">
                <div class="form-group">
                    <label>Diperiksa,</label>
                    <div class="input-group custom-search-form">
                        <input <?php echo $disabled; ?> class="form-control" id="kode_npk3" name="kode_npk3" placeholder="NPK" value="<?php if(isset($kode_npk3)){ echo $kode_npk3; }?>">
                        <span class="input-group-btn">
                            <button <?php echo $disabled; ?> id="btn-npk3" class="btn btn-default btn-modal" type="button" url="<?php echo site_url('payroll/get_biodata_short'); ?>" label="LIST NPK" attr-required="#input-site-id" attr-coloumn="input-site-id" attr-table="no_npk#nama#nama_jabatan" attr-target="npk_list3" attr-param="util_auth=1">
                                <i class="fa fa-chevron-down"></i>
                            </button>
                        </span>
                    </div>
                    <div class="form-group">
                        <label>&nbsp;</label>
                        <input class="form-control" id="nama_npk3" name="nama_npk3" value="<?php if(isset($nama_npk3)){ echo $nama_npk3; }?>" placeholder="Nama" readonly="readonly">
                    </div>
                </div>
            </div>
            <div class="col-sm-2 col-md-4 col-lg-2 col-xs-3" style="margin-left:10px;margin-top:10px">
                <div class="form-group">
                    <label>Diperiksa,</label>
                    <div class="input-group custom-search-form">
                        <input <?php echo $disabled; ?> class="form-control" id="kode_npk4" name="kode_npk4" placeholder="NPK" value="<?php if(isset($kode_npk4)){ echo $kode_npk4; }?>">
                        <span class="input-group-btn">
                            <button <?php echo $disabled; ?> id="btn-npk4" class="btn btn-default btn-modal" type="button" url="<?php echo site_url('payroll/get_biodata_short'); ?>" label="LIST NPK" attr-required="#input-site-id" attr-coloumn="input-site-id" attr-table="no_npk#nama#nama_jabatan" attr-target="npk_list4" attr-param="util_auth=1">
                                <i class="fa fa-chevron-down"></i>
                            </button>
                        </span>
                    </div>
                    <div class="form-group">
                        <label>&nbsp;</label>
                        <input class="form-control" id="nama_npk4" name="nama_npk4" value="<?php if(isset($nama_npk4)){ echo $nama_npk4; }?>" placeholder="Nama" readonly="readonly">
                    </div>
                </div>
            </div>
            <div class="col-sm-2 col-md-4 col-lg-2 col-xs-3" style="margin-left:10px;margin-top:10px">
                <div class="form-group">
                    <label>Diperiksa,</label>
                    <div class="input-group custom-search-form">
                        <input <?php echo $disabled; ?> class="form-control" id="kode_npk5" name="kode_npk5" placeholder="NPK" value="<?php if(isset($kode_npk5)){ echo $kode_npk5; }?>">
                        <span class="input-group-btn">
                            <button <?php echo $disabled; ?> id="btn-npk5" class="btn btn-default btn-modal" type="button" url="<?php echo site_url('payroll/get_biodata_short'); ?>" label="LIST NPK" attr-required="#input-site-id" attr-coloumn="input-site-id" attr-table="no_npk#nama#nama_jabatan" attr-target="npk_list5" attr-param="util_auth=1">
                                <i class="fa fa-chevron-down"></i>
                            </button>
                        </span>
                    </div>
                    <div class="form-group">
                        <label>&nbsp;</label>
                        <input class="form-control" id="nama_npk5" name="nama_npk5" value="<?php if(isset($nama_npk5)){ echo $nama_npk5; }?>" placeholder="Nama" readonly="readonly">
                    </div>
                </div>
            </div>
        </div>
        <div class="separator">&nbsp;</div>
        <div class="row button-container">
                <div class="col-sm-9 col-md-8 col-lg-9 col-xs-9" style="margin-left:10px;margin-top:10px">
                    <button id="btn-ctk" type="button" tipe="1" class="btn btn-primary btn-sm" data-toggle="tooltip" data-placement="top" title="Cetak ke Layar">
                        <p class="fa fa-file-text" style="margin:0 0 0px;"></p>
                    </button>
                    <button id="btn-new" type="button" class="btn btn-primary btn-sm" url="<?php echo site_url('spk/trans_tutup_kontrak'); ?>" data-toggle="tooltip" data-placement="top" title="Transaksi baru">
                        <p class="fa fa-pencil" style="margin:0 0 0px;"></p>
                    </button>
                    <button <?php echo $disabled; ?> id="btn-delete" type="button" class="btn btn-danger btn-sm" data-toggle="tooltip" data-placement="top" title="Hapus transaksi">
                        <p class="fa fa-trash-o" style="margin:0 0 0px;"></p>
                    </button>
                    <button <?php echo $disabled; ?> id="btn-simpan" type="button" class="btn btn-primary btn-sm" data-toggle="tooltip" data-placement="top" title="Simpan transaksi">
                        <p class="fa fa-save" style="margin:0 0 0px;"></p>
                    </button>
                </div>
                <div class="col-sm-3 col-md-4 col-lg-2 col-xs-3" style="margin-top:10px">
                    <!--<button <?php echo $disabled; ?> id="btn-hapus-trans" type="button" class="btn btn-danger btn-sm">Hapus Detail</button>-->
                    <button id="btn-batal-trans" type="button" class="btn btn-warning btn-sm" style="background-color:#C26304;">Batal Simpan</button>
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