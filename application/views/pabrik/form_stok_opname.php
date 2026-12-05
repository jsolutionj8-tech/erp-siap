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
    load_masking();
    set_tombol();
    set_legend();
    set_content();
    set_readonly();
    var no_stok_opname = $('#kode_stok_opname').val();
    var jns_produk = $('#jns_p').val();
    if(jns_produk == '1') {
        set_checked_rs_tbs();
    } else {
        set_checked_rs_non_tbs();
    }
    $(document).on('click', '#global-sel-id tr' ,function() {
        var row = $(this).find('td').map(function() {
           return $(this).text();
        }).get();
        var modal = $('#global-sel-id').attr('modal');
        if (modal == 'site_list') {
            if (typeof row[3] !== "undefined") {
                $('#kode_pt').val($.trim(row[0]));
                $('#nama_pt').val($.trim(row[1]));
                $('#global-modal').modal('hide');
                //load_data();
                reset_field();
                set_readonly();
                $('#kode_stok_opname').val('');
                $('#btn-proses').removeAttr('disabled');
            }
        }
    });

    $(document).on('keyup', '.sisa_hari_ini', function() {
        proses_kalkulasi_stok();
    });

    $(document).on('click', '#rs_tbs', function() {
        set_checked_rs_tbs();
        $("#jenis_barang").attr("disabled", 'disabled');
        $("#btn-proses-opname").attr("disabled", 'disabled');
    });

    $(document).on('click', '#rs_non_tbs', function() {
        set_checked_rs_non_tbs();
        $("#jenis_barang").attr("disabled", 'disabled');
        $("#btn-proses-opname").attr("disabled", 'disabled');
    });

    $(document).on('keyup', '#tanggal', function() {
        var tgl_skrg = changeDateFormat('tgl_trans');
        var tgl_stok_opname = changeDateFormat('tanggal');
        var tgl_akhir_opname = changeDateFormat('tgl_akhir_opname');
        var view_tgl_skrg = $('#tgl_trans').val(); 

        if(tgl_stok_opname > tgl_skrg) {
            jAlert('Periode akhir tidak boleh melebihi tgl : ' + view_tgl_skrg, 'Perhatian');
            $(this).val('');
        } else if (tgl_stok_opname < tgl_akhir_opname) {
            jAlert('Periode akhir tidak boleh lebih kecil dari periode awal', 'Perhatian');
            $(this).val('');
        }
    });

    $(document).on('keyup', '#hour', function(){
        proses_kap_olah();
    })

    $(document).on('keyup', '#oker', function(){
        proses_kalkulasi_stok();
    })

    $(document).on('click', '#btn-cancel', function() {
        var kode_pt = $('#kode_pt').val();
        var no_stok_opname = $('#kode_stok_opname').val();
        var jns_produk = $('#jns_p').val();
        var tgl = $('#tanggal').val();
        tgl = tgl.replace(/\//g,'_');

        if(kode_pt == '') {
            jAlert('Kode PT tidak boleh kosong', 'Perhatian');
        } else if(no_stok_opname == '') {
            jAlert('No stok opname boleh kosong', 'Perhatian');
        } else {
            $.ajax({ // ajax call starts
                type : 'GET',
                url  : '<?php echo site_url("pabrik/check_eligible_record"); ?>/' + tgl +'/'+ kode_pt +'/'+jns_produk,
                dataType: 'json', // Choosing a JSON datatype
                success: function(data) // Variable data contains the data we get from serverside
                { 
                    if(data.valid == 1) {
                        reset_transaction();
                        $('#btn-cancel').attr('disabled', true);
                        $('#tanggal2').attr('readonly', true);
                        if(jns_produk == '1') {
                            $('#stok_3').attr('readonly', false);
                            $('#stok_3').focus();
                        } else {
                            $('#oker').focus();
                        }
                        $('#jenis_barang').attr('disabled', false);
                    } else {
                        jAlert(data.msg, 'Perhatian');       
                    } 
                },
                error: function (jqXHR, textStatus, errorThrown)
                {
                    jAlert('Data tidak dapat diubah', 'Perhatian');    
                }
            });
        }
    });

    $(document).on('change', '#jenis_barang' ,function() {
        var jns_produk = $(this).val();
        var kode_pt    = $('#kode_pt').val();
        
        if(kode_pt == '') {
            jAlert('Kode PT Tidak Boleh Kosong', 'Perhatian');
            $(this).val('');
            reset_field();
            set_readonly();
        } else {
            $.ajax({ // ajax call starts
                type : 'GET',
                url  : '<?php echo site_url("pabrik/get_last_date_stok_opname"); ?>/' + kode_pt +'/'+jns_produk,
                dataType: 'json', // Choosing a JSON datatype
                success: function(data) // Variable data contains the data we get from serverside
                {
                    $('#tgl_akhir_opname').val(data.last_date);
                    reset_field();
                    set_readonly();
                    reset_content();
                    $('input:checkbox').removeAttr('checked');
                    $('#jenis_barang').attr('disabled', false);
                }
            });
        }
    });

    $(document).on('click', '#btn-proses-opname' ,function() {
        var jns_produk = $('#jenis_barang').val();
        var kode_pt = $('#kode_pt').val();
        var tanggal = $('#tanggal').val();
        var tgl = tanggal.replace(/\//g,'_');
        var tgl_akhir_opname = $('#tgl_akhir_opname').val();
        var tgl_akhir_opname = tgl_akhir_opname.replace(/\//g,'_');

        var tgl_skrg = changeDateFormat('tgl_trans');
        var tgl_stok_opname = changeDateFormat('tanggal');
        var view_tgl_skrg = $('#tgl_trans').val(); 

        if(kode_pt == '') {
            jAlert('Kode PT Tidak Boleh Kosong', 'Perhatian');
            reset_field();
            set_readonly();
        } else if(tanggal == '') {
            jAlert('Tanggal Harus Diisi', 'Perhatian');
            reset_field();
            set_readonly();
        } else if(tgl_stok_opname > tgl_skrg) {
            jAlert('Periode akhir tidak boleh melebihi tgl : ' + view_tgl_skrg, 'Perhatian');
            reset_field();
            set_readonly();
        } else if(jns_produk == '') {
            jAlert('Jenis Produk Harus Dipilih', 'Perhatian');
            reset_field();
            set_readonly();
        } else {
            $.ajax({ // ajax call starts
                type : 'GET',
                url  : '<?php echo site_url("pabrik/get_jenis_produk"); ?>/' + tgl +'/'+ kode_pt +'/'+jns_produk +'/'+tgl_akhir_opname,
                dataType: 'json', // Choosing a JSON datatype
                success: function(data) // Variable data contains the data we get from serverside
                {   
                    if(data.valid == '1') {
                        $('#stok_1').autoNumeric('set', data.stok_skrg_kg);
                        $('#stok_1_jjg').autoNumeric('set', data.stok_skrg_jjg);

                        if(data.stok_skrg_jjg > 0) {
                            var v_stok_bjr = data.stok_skrg_kg/data.stok_skrg_jjg;
                            v_stok_bjr = v_stok_bjr.toFixed(2);
                            $('#stok_1_bjr').autoNumeric('set', v_stok_bjr);
                        } else {
                            $('#stok_1_bjr').autoNumeric('set', '0');
                        }
                        
                        $('#spb_hari_ini').autoNumeric('set', data.spb_hari_ini);

                        $('#sisa_tbs_kmrn').autoNumeric('set', data.sisa_kmrn_kg);
                        $('#sisa_tbs_kmrn_jjg').autoNumeric('set', data.sisa_kmrn_jjg);
                        $('#sisa_tbs_kmrn_bjr').autoNumeric('set', data.sisa_kmrn_bjr);
                        $('input[id^="stok_2"]').autoNumeric('set', '0');
                        $('input[id^="stok_3"]').autoNumeric('set', '0');
                        $('#tbs_hari_ini').autoNumeric('set', data.tbs_now);
                        proses_kalkulasi_stok();  
                        proses_kap_olah();
                        set_legend();
                        set_content();           
                    } else {
                        jAlert(data.msg, 'Perhatian');
                        reset_field();
                        set_readonly();
                        set_content();
                    }

                },
                error: function (jqXHR, textStatus, errorThrown)
                {
                    jAlert('Data tidak valid', 'Perhatian');    
                }
            });  
        }
    });

    $("#btn-proses").click(function() {
        var site_id = $('#kode_pt').val();
        var no_akhir = 0;
        if (typeof site_id === "undefined" || site_id.length == 0) {
            jAlert('KODE PT KOSONG!','Pemberitahuan');
            return false;
        }else{
            var url = '<?php echo site_url("pabrik/get_last_stok_opname"); ?>/'+site_id;
            $.ajax({ // ajax call starts
                type : 'POST',
                url: url, // JQuery loads serverside.php
                dataType: 'json', // Choosing a JSON datatype
                data: null,
                success: function(data) // Variable data contains the data we get from serverside
                {   
                    var n = data.sopData.length;
                    var zero = new Padder(3);
                    if (n != 0) {
                        $.each(data.sopData, function(i,row){
                            no_akhir = parseInt(row.no_akhir)+1;
                        });
                    }else{
                        no_akhir = 1;
                    }

                    var zero2 = new Padder(2);
                    var user_id = zero2.pad($('#user').val());
                    var site_id = $('#kode_pt').val();
                    var month = "<?php echo date('m') ?>";
                    var year = "<?php echo date('Y') ?>";

                    var full_kode = 'SOP.'+zero.pad(no_akhir)+'/'+site_id+'/'+month+'-'+year+'.'+user_id;
                    $('#kode_stok_opname').val(full_kode);
                    $('#btn-proses').prop('disabled',true);
                    $('#jenis_barang').prop('disabled',false);
                }
            });
        }
    });
//end//
});

function load_masking(){
    $('input[id^="stok_"],input[id="spb_hari_ini"],input[id^="sisa_tbs_kmrn"],#kap_olah,#oker,#tbs_hari_ini').autoNumeric('init', {aSep: '.', aDec: ','});  
}

function proses_kalkulasi_stok() {
    var jns_produk = $('#jenis_barang').val();

    if(jns_produk == '1') {

        //var stok1_kg = parseFloat($('#stok_1').autoNumeric('get'));
        //var stok1_jjg = parseFloat($('#stok_1_jjg').autoNumeric('get'));

        //var stok2_jjg = parseFloat($('#stok_2_jjg').autoNumeric('get'));

        //ar sisa_kmrn_kg = parseFloat($('#sisa_tbs_kmrn').autoNumeric('get'));
        //var sisa_kmrn_jjg = parseFloat($('#sisa_tbs_kmrn_jjg').autoNumeric('get'));
        //var stok2_kg = parseFloat($('#stok_2').autoNumeric('get'));

        //sisa_kg = ((stok1_kg + sisa_kmrn_kg) / (stok1_jjg + sisa_kmrn_jjg)) * stok2_jjg; 
        /*sisa_kg = sisa_kg.toFixed(2);
        $('#stok_2').autoNumeric('set', sisa_kg);

        sisa_bjr = sisa_kg/stok2_jjg;
        sisa_bjr = sisa_bjr.toFixed(2);
        $('#stok_2_bjr').autoNumeric('set', sisa_bjr);*/ 

        //hasil_kg = (stok1_kg + sisa_kmrn_kg) - stok2_kg;
        //hasil_kg = hasil_kg.toFixed(2);

        /*hasil_jjg = (stok1_jjg + sisa_kmrn_jjg) - stok2_jjg;
        hasil_bjr = hasil_kg/hasil_jjg;
        hasil_bjr = hasil_bjr.toFixed(2);*/

        //('#stok_3').autoNumeric('set', hasil_kg);
        /*$('#stok_3_jjg').autoNumeric('set', hasil_jjg);
        $('#stok_3_bjr').autoNumeric('set', hasil_bjr);*/
        //console.log(hasil_kg);
        var hasil     = 0;    
        var stok1     = parseFloat($('#stok_1').autoNumeric('get'));
        var stok3     = parseFloat($('#stok_3').autoNumeric('get'));
        var sisa_kmrn = parseFloat($('#sisa_tbs_kmrn').autoNumeric('get'));

        hasil = (stok1 + sisa_kmrn) - stok3;        
        $('#stok_2').autoNumeric('set', hasil);
        $('#stok_2_jjg').autoNumeric('set', '0');
        $('#stok_2_bjr').autoNumeric('set', '0');

    } else if(jns_produk == '2') {
        var hasil   = 0;
        var stok1   = parseFloat($('#stok_1').autoNumeric('get'));
        var stok3   = 0;
        var spb     = parseFloat($('#spb_hari_ini').autoNumeric('get')); 
        var tbs_now = parseFloat($('#tbs_hari_ini').autoNumeric('get'));
        var oker    = parseFloat($('#oker').autoNumeric('get'));
        stok3       = (oker/100)*tbs_now;
        hasil = (stok3 + stok1) - spb;
        $('#stok_3').autoNumeric('set', stok3);        
        $('#stok_2').autoNumeric('set', hasil);
        $('#stok_2_jjg').autoNumeric('set', '0');
        $('#stok_2_bjr').autoNumeric('set', '0');

    } else if(jns_produk == '3') {
        var hasil = 0;
        var stok1 = parseFloat($('#stok_1').autoNumeric('get'));
        var stok3 = 0;
        var spb = parseFloat($('#spb_hari_ini').autoNumeric('get'));
        var tbs_now = parseFloat($('#tbs_hari_ini').autoNumeric('get'));
        var oker    = parseFloat($('#oker').autoNumeric('get'));
        stok3       = (oker/100)*tbs_now;
        hasil = (stok3 + stok1) - spb;
        $('#stok_2').autoNumeric('set', hasil);
        $('#stok_3').autoNumeric('set', stok3);  
        $('#stok_2_jjg').autoNumeric('set', '0');
        $('#stok_2_bjr').autoNumeric('set', '0');

    }
}

function reset_field(){
    $('input[id^="stok_1"]').autoNumeric('set', '0');
    $('input[id^="stok_2"]').autoNumeric('set', '0');
    $('input[id^="stok_3"]').autoNumeric('set', '0');
    $('#hour').val('00:00');
    $('#oker').autoNumeric('set', '0');
    $('#spb_hari_ini').autoNumeric('set', '0');//
    $('input[id^="sisa_tbs_kmrn"]').autoNumeric('set', '0');
}

/*function set_unreadonly(){
    var jns_produk = $('#jenis_barang').val();
    if(jns_produk == '1') {
        $('#stok_2_jjg').attr("readonly",false);
    } else {
        $('#stok_2').attr("readonly",false);
    }
}*/

function proses_kap_olah() {
    var jns_produk = $('#jenis_barang').val();
    if(jns_produk == '1') {
        var tot_hours = 0;
        var kap_olah  = 0;
        var stok3     = parseFloat($('#stok_3').autoNumeric('get'));
        var hours     = $('#hour').val();
        var hour      = hours.split(":");
        var hr        = parseFloat(hour[0]);
        var mn        = parseFloat(hour[1])/60;
        tot_hours     = parseFloat(hr+mn).toFixed(2);
        if(tot_hours > 0) {
            kap_olah  = stok3/tot_hours;
        }
        kap_olah = kap_olah.toFixed(2);
        //console.log(hr+'+'+mn+'=='+tot_hours);
        $('#kap_olah').autoNumeric('set', kap_olah);
    }
}

function set_tombol(){
    var jns_produk = $('#jenis_barang').val();
    $('#btn-delete').attr("disabled",true);

    if(jns_produk == '2' || jns_produk == '3') {
        $('.group_spb').show();
        $('.group_sisa_kmrn').hide();
    } else if(jns_produk == '1') {
        $('.group_spb').hide();
        $('.group_sisa_kmrn').show();
    } else {
        $('.group_spb').hide();
        $('.group_sisa_kmrn').hide();
    }

}

function set_readonly(){
    $('input[id^="stok_1"]').attr("readonly",true);
    $('input[id^="stok_2"]').attr("readonly",true);
    $('input[id^="stok_3"]').attr("readonly",true);
    $('#spb_hari_ini').attr("readonly",true);
    $('input[id^="sisa_tbs_kmrn"]').attr("readonly",true);
    $('input[id="tgl_akhir_opname"]').attr("readonly",true);
    $('#jenis_barang').attr("disabled",true);
}

function complete_transaction(){
    $('.form-submit :input').not('#btn-cancel,#jns_p,#btn-new,button[id^="btn-print"]').attr('disabled','disabled');
}

function reset_transaction(){
    //$('.form-submit :input').not('#btn-proses,#btn-pt,#jenis_barang').removeAttr('disabled');
    $('.form-submit :input').not('#btn-proses,#btn-pt,#jenis_barang,#btn-proses-opname').removeAttr('disabled');
    $('#blok-key').hide();
    $("button[id^='btn-sync']").each(function(){
        var id = $(this).attr('id');
        update_notlock('#'+id,1);
    });
}

function set_legend() {
    var jns_brg = $('#jenis_barang').val();
    var tgl_skg = $('#tanggal').val();
    var tgl_akhir_opname = $('#tgl_akhir_opname').val();

    if (jns_brg == '1') {
        $('.stok1').html('Trans. Tgl ' + tgl_akhir_opname + ' s/d ' + tgl_skg);
        $('.stok2').html('Sisa Tgl ' + tgl_skg);
        $('.stok3').html('TBS yg diolah Tgl ' + tgl_skg);
        $('.sisa_kmrn').html('Sisa tgl ' + tgl_akhir_opname);
        $('.spb_now').html('');
        $('#jdl_non_tbs').html('');
    } else if (jns_brg == '2' || jns_brg == '3') {
        $('.stok1').html('Stok Tgl ' + tgl_akhir_opname);
        $('.stok2').html('Stok Tgl ' + tgl_skg);
        $('.stok3').html('Produksi CPO Tgl ' + tgl_skg);
        $('.sisa_kmrn').html('');
        $('.spb_now').html('Spb Tgl '+ tgl_akhir_opname + ' s/d ' + tgl_skg);
        $('#jdl_non_tbs').html('OER(%)');
        $('.tbs_hari_ini').html('TBS yg diolah Tgl '+tgl_skg);
        if(jns_brg == '3') {
            $('#jdl_non_tbs').html('KER(%)');
            $('.stok3').html('Produksi Kernel Tgl ' + tgl_skg);
        }
    } else {
        $('.stok1').html('Trans. Tgl ' + tgl_akhir_opname + ' s/d ' + tgl_skg);
        $('.stok2').html('Sisa Tgl ' + tgl_skg);
        $('.stok3').html('TBS yg diolah Tgl ' + tgl_skg);
        $('.sisa_kmrn').html('Sisa tgl ' + tgl_akhir_opname);
        $('.spb_now').html('');
        $('#jdl_non_tbs').html('');
    }
}

function reset_content() {
    $('.stok1_jjg').hide();
    $('.stok1_bjr').hide();
    $('.stok2_jjg').hide();
    $('.stok2_bjr').hide();
    $('.stok3_jjg').hide();
    $('.stok3_bjr').hide();
    $('.sisa_jjg').hide();
    $('.sisa_bjr').hide();
    $('#stok_3').attr('readonly', false);
    $('#stok_3').focus();
    $('.group_sisa_kmrn').hide();
    $('.group_spb').hide();
    $('#ket1').show();
    $('#ket2').show();
    $('#ket3').show();
}

function set_content() {
    var jns_produk = $('#jenis_barang').val();
    if(jns_produk == '1') {
        $('.spb_now').html('');
        $('.stok1_jjg').hide();
        $('.stok1_bjr').hide();
        $('.stok2_jjg').hide();
        $('.stok2_bjr').hide();
        $('.stok3_jjg').hide();
        $('.stok3_bjr').hide();
        $('.sisa_jjg').hide();
        $('.sisa_bjr').hide();
        $('#stok_3_jjg').attr('readonly', false);
        $('#stok_3').attr('readonly', false);
        $('#stok_3').focus();
        $('.group_sisa_kmrn').show();
        $('.group_spb').hide();
        $('#ket1').hide();
        $('#ket2').hide();
        $('#ket3').hide();
        $('.rs').hide();
        $('.rs2').show();
        $('#jam_olah3').show();
        $('#kap_olah3').show();
        $('.jdl_ntbs').hide();     
        $('.group_tbs_hari_ini').hide();
    } else if(jns_produk == '') {
        $('.stok1_jjg').hide();
        $('.stok1_bjr').hide();
        $('.stok2_jjg').hide();
        $('.stok2_bjr').hide();
        $('.stok3_jjg').hide();
        $('.stok3_bjr').hide();
        $('.sisa_jjg').hide();
        $('.sisa_bjr').hide();
        $('#stok_3').attr('readonly', true);
        $('.group_sisa_kmrn').hide();
        $('.group_spb').hide();
        $('#ket1').show();
        $('#ket2').show();
        $('#ket3').show();
        $('.rs').hide();
        $('.rs2').hide();
        $('#jam_olah3').hide();
        $('#kap_olah3').hide();
        $('.jdl_ntbs').hide();
        $('.group_tbs_hari_ini').hide();
    } else {
        $('.stok1_jjg').hide();
        $('.stok1_bjr').hide();
        $('.stok2_jjg').hide();
        $('.stok2_bjr').hide();
        $('.stok3_jjg').hide();
        $('.stok3_bjr').hide();
        $('.sisa_jjg').hide();
        $('.sisa_bjr').hide();
        $('#stok_3').attr('readonly', true);
        $('#oker').focus();
        $('.group_sisa_kmrn').hide();
        $('.group_spb').show();
        $('#ket1').show();
        $('#ket2').show();
        $('#ket3').show();
        $('.rs').show();
        $('.rs2').hide();
        $('#jam_olah3').hide();
        $('#kap_olah3').hide();
        $('.jdl_ntbs').show();
        $('.group_tbs_hari_ini').show();
    }
}

function set_checked_rs_tbs() {
    if(!$('#rs_tbs').is(":checked")) {
       // $("#jenis_barang").removeAttr('disabled');
        $("#btn-proses-opname").removeAttr('disabled');
        $( "#btn-proses-opname" ).trigger( "click" );
        $('#file_reset_tbs').hide();
    } else {
        $('#file_reset_tbs').show();
        $('#sisa_tbs_kmrn').val('0');
        proses_kalkulasi_stok();
        proses_kap_olah();
    }
}

function set_checked_rs_non_tbs() {
    if(!$('#rs_non_tbs').is(":checked")) {
        //$("#jenis_barang").removeAttr('disabled');
        $("#btn-proses-opname").removeAttr('disabled');
        $( "#btn-proses-opname" ).trigger( "click" );
        $('.file_reset_non_tbs').hide();
    } else {
        $('.file_reset_non_tbs').show();
        $('#stok_1').val('0');
        proses_kalkulasi_stok();
        proses_kap_olah();
    }
}

</script>
<h1 class="page-header">Form Stok Opname Produksi</h1>
<h5><a href="<?php echo site_url('pabrik');?>">Pabrik</a> /Form Stok Opname Produksi</h5>
<div class="panel panel-default">
    <div class="panel-heading header-container">
        <div class="row">
            <div class="col-sm-12 col-md-12 col-lg-12 col-xs-12">
                <div class="form-inline">
                    <center>
                        <label style="font-size:24px;" class="header-label">Form Stok Opname Produksi</label>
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
        <form role="form" method="POST" action="<?php echo site_url('pabrik/proses_stok_opname'); ?>"  method="POST" enctype="multipart/form-data" class="form-submit" name="" sync="sync">
            <div class="row-fluid">
                <!--##-->
                <div id="top-modul">
                    <input id="modul" value="setup" style="display:none;"/>
                    <input id="h_flag" value="<?php echo (isset($h_flag) ? $h_flag : '1') ?>" style="display:none;"/>
                    <input id="method" name="method" value="<?php echo (isset($method) ? $method : 'insert:all') ?>" style="display:none;"/>
                    <input id="u_delete" style="display:none;" value="<?php echo site_url("pabrik/trans_penggantian_parts"); ?>">
                    <input id="user" style="display:none;" value="<?php echo $this->session->userdata['logged_in']['iduser']; ?>">
                    <input id="month" style="display:none;" value="<?php echo date("m"); ?>">
                    <input id="year" style="display:none;" value="<?php echo  date("Y"); ?>">
                </div>
                <div id="head-modul">
                    <!--MID COL-->
                    <div class="col-sm-12 col-md-12 col-lg-12 col-xs-12">
                        <div class="row">
                            <div class="col-sm-2 col-md-3 col-lg-2 col-xs-5">
                                <div class="form-group">
                                    <label>Kode PT/Site</label>
                                    <div class="input-group custom-search-form">
                                        <input class="form-control" id="kode_pt" name="kode_pt" readonly="readonly" value="<?php if(isset($kode_pt)){ echo $kode_pt; } ?>">
                                        <span class="input-group-btn">
                                            <button id="btn-pt" <?php echo $disabled ?> class="btn btn-default btn-modal" type="button" url="<?php echo site_url('accounting/list_site'); ?>" label="PT/SITE" attr-option="1" attr-table="kode_pt#no_lokasi#area#nama_pt#option_level" attr-hidden="no_lokasi#option_level" attr-target="site_list" >
                                                <i class="fa fa-chevron-down"></i>
                                            </button>
                                        </span>
                                    </div>
                                </div>
                            </div>
                            <div class="col-sm-4 col-md-4 col-lg-4 col-xs-7">
                                <label>&nbsp;</label>
                                <div class="form-group">
                                    <input class="form-control n_need" readonly="readonly" id="nama_pt" value="<?php if(isset($site['nama_pt'])){ echo $site_fullname." - ".$site['nama_pt']; } ?>">
                                </div>
                            </div>
                        </div>
                        <div style="margin-top:10px" class="row">
                            <div class="col-sm-4 col-md-4 col-lg-4 col-xs-6">
                                <label>No Stok Opname.</label>
                                <input id="kode_stok_opname" name="kode_stok_opname" class="form-control" readonly="readonly" value="<?php echo(isset($kode_stok_opname) ? $kode_stok_opname : '') ?>">
                            </div>
                            <div class="col-sm-2 col-md-2 col-lg-2 col-xs-2">
                                <label>&nbsp;</label>
                                <div class="form-group">
                                    <button <?php echo $disabled ?> id="btn-proses" type="button" class="btn btn-success btn-sm proses">Proses No Stok Opname. </button>
                                </div>
                            </div>
                        </div>
                        <div style="margin-top:10px" class="row">
                            <div class="col-sm-2 col-md-2 col-lg-4 col-xs-6">
                                <label>Jenis Produk</label>
                                <select id="jenis_barang" <?php echo $disabled ?> name="jenis_barang" class="form-control">
                                    <option value=''>--Pilih Produk--</option>
                                    <?php
                                        foreach ($arr_jenis_barang as $key => $value) {     
                                             $selected = '';
                                             if($key == (isset($jenis_produk) ? $jenis_produk : '')) {
                                                $selected = 'selected="selected"';
                                             }
                                             echo '<option value='.$key.' '.$selected.' >'.$value.'</option>';
                                         } 
                                    ?>
                                </select>
                                <input type="hidden" id='jns_p' value="<?php echo (isset($jenis_produk) ? $jenis_produk : '') ?>">
                            </div>
                        </div>
                        <div style="margin-top:20px" class="row">
                            <div class="col-sm-2 col-md-4 col-lg-2 col-xs-5">
                                <label>Periode Awal</label>
                                <div class="form-group">
                                    <input placeholder="Periode Awal" readonly="readonly" class="form-control datetime" id="tgl_akhir_opname" name="tgl_akhir_opname" value="<?php echo(isset($tgl_akhir_opname) ? $tgl_akhir_opname : ''); ?>">
                                </div>
                            </div>
                            <div class="col-sm-2 col-md-4 col-lg-2 col-xs-5">
                                <label>Periode Akhir</label>
                                <div class="form-group">
                                    <input type="hidden" id="tgl_trans" value="<?php echo date('d/m/Y');?>">
                                    <input placeholder="Periode Akhir" <?php echo $disabled ?> class="form-control datetime" id="tanggal" name="tanggal" value="<?php echo(isset($tgl_stok_opname) ? $tgl_stok_opname : ''); ?>">
                                </div>
                            </div>
                            <div class="col-sm-2 col-md-2 col-lg-2 col-xs-2">
                                <label>&nbsp;</label>
                                <div class="form-group">
                                    <button <?php echo $disabled ?> id="btn-proses-opname" type="button" class="btn btn-danger btn-sm proses">Proses Stok Opname. </button>
                                </div>
                            </div>
                        </div>
                        <div style="margin-top:30px" class="row">
                            <fieldset class="scheduler-border col-lg-4 col-md-8" style="border:1px solid;padding-bottom:10px;">
                                <legend class="scheduler-border stok1" style="width:auto;"></legend>
                                <div class="col-sm-4 col-md-4 col-lg-4 col-xs-6 stok1_jjg" style="display:none">
                                    <label>Jjg</label>
                                    <input <?php echo $disabled ?> class="form-control" id="stok_1_jjg" name="stok_1_jjg" value="<?php echo (isset($stok1_jjg) ? $stok1_jjg : '0')?>">
                                </div>
                                <div class="col-sm-4 col-md-4 col-lg-4 col-xs-6">
                                    <label>Kg</label>
                                    <input <?php echo $disabled ?> class="form-control" id="stok_1" name="stok_1" value="<?php echo (isset($stok1) ? $stok1 : '0')?>">    
                                    <div class="checkbox rs" style="margin-top:5px;display:none">
                                        <?php 
                                        $checked1 = '';
                                        if (isset($reset_stok) && $reset_stok == '1' && $jenis_produk != '1'){
                                            $checked1 = 'checked';
                                        }
                                        ?>
                                        <label><input type="checkbox" name="rs_non_tbs" id="rs_non_tbs" value="1" <?php echo $checked1; ?>/>Reset Stok</label>
                                    </div>
                                    <label style="display:none" class="file_reset_non_tbs"><?php echo (isset($filename) ? '<a href="'.base_url().'/form/stok_opname/'.$filename.'" target="_blank">Download File BA</a>' : '') ?></label>
                                    <input style="display:none" class="file_reset_non_tbs" title="Upload Berita Acara (hanya format pdf atau jpg)" type="file" name="file_reset_cpo" <?php echo $disabled ?>>
                                </div>
                                <div class="col-sm-4 col-md-4 col-lg-4 col-xs-6 stok1_bjr" style="display:none">
                                    <label>Bjr</label>
                                    <input  <?php echo$disabled ?> class="form-control" id="stok_1_bjr" name="stok_1_bjr" value="<?php echo (isset($stok1_bjr) ? $stok1_bjr : '0')?>">
                                </div>
                                <div class="col-sm-4 col-md-4 col-lg-8 col-xs-6" id="ket1">
                                    <label>Keterangan</label>
                                    <textarea name="keterangan1" <?php echo$disabled ?> class="form-control" id="ket_1" rows="3"><?php echo (isset($keterangan1) ? $keterangan1 : '') ?></textarea>
                                </div>
                            </fieldset>
                            <fieldset class="scheduler-border col-lg-4 col-md-8 group_sisa_kmrn" style="border:1px solid;padding-bottom:10px;">
                                <legend class="scheduler-border sisa_kmrn" style="width:auto;"></legend>
                                <div class="col-sm-4 col-md-4 col-lg-4 col-xs-6 sisa_jjg" style="display:none">
                                    <label>Jjg</label>
                                    <input <?php echo $disabled ?> class="form-control" id="sisa_tbs_kmrn_jjg" name="sisa_tbs_kmrn_jjg" value="<?php echo (isset($sisa_kmrn_jjg) ? $sisa_kmrn_jjg : '0')?>">
                                </div>
                                <div class="col-sm-4 col-md-4 col-lg-4 col-xs-6">
                                    <label>Kg</label>
                                    <input <?php echo $disabled ?> class="form-control" id="sisa_tbs_kmrn" name="sisa_tbs_kmrn" value="<?php echo (isset($sisa_kmrn) ? $sisa_kmrn : '0') ?>">
                                </div>
                                <div class="col-sm-4 col-md-4 col-lg-4 col-xs-6 sisa_bjr" style="display:none">
                                    <label>Bjr</label>
                                    <input <?php echo $disabled ?> class="form-control" id="sisa_tbs_kmrn_bjr" name="sisa_tbs_kmrn_bjr" value="<?php echo (isset($sisa_kmrn_bjr) ? $sisa_kmrn_bjr : '0')?>">
                                </div>
                                <div class="col-sm-4 col-md-4 col-lg-3 col-xs-6" id="check_reset">
                                    <div class="checkbox rs2" style="margin-top:22px;display:none">
                                        <?php 
                                        $checked2 = '';
                                        if (isset($reset_stok) && $reset_stok == '1' && $jenis_produk == '1'){
                                            $checked2 = 'checked';
                                        }
                                        ?>
                                        <label><input <?php echo $disabled;?> type="checkbox" name="rs_tbs" id="rs_tbs" value="1" <?php echo $checked2 ?>/>Reset Stok</label>
                                    </div>
                                </div>
                                <div class="col-sm-4 col-md-4 col-lg-5 col-xs-6" id="file_reset_tbs" style="margin-top:2px;display:none">
                                    <label class><?php echo (isset($filename) ? '<a href="'.base_url().'/form/stok_opname/'.$filename.'" target="_blank">Download File BA</a>' : '') ?></label>
                                    <input type="file" name="file_reset_tbs" title="Upload Berita Acara (hanya format pdf atau jpg)" <?php echo $disabled ?>>
                                </div>
                            </fieldset>
                        </div>

                        <div style="margin-top:30px" class="row">
                            <fieldset class="scheduler-border col-lg-4 col-md-8" style="border:1px solid;padding-bottom:10px;">
                                <legend class="scheduler-border stok2" style="width:auto;"></legend>
                                <div class="col-sm-4 col-md-4 col-lg-4 col-xs-6 stok2_jjg" style="display:none">
                                    <label>Jjg</label>
                                    <input <?php echo $disabled ?> class="form-control " id="stok_2_jjg" name="stok_2_jjg" value="<?php echo (isset($stok2_jjg) ? $stok2_jjg : '0')?>">
                                </div>
                                <div class="col-sm-4 col-md-4 col-lg-4 col-xs-6">
                                    <label>Kg</label>
                                    <input <?php echo $disabled ?> class="form-control" id="stok_2" name="stok_2" value="<?php echo (isset($stok2) ? $stok2 : '0') ?>">
                                </div>
                                <div class="col-sm-4 col-md-4 col-lg-4 col-xs-6 stok2_bjr" style="display:none">
                                    <label>Bjr</label>
                                    <input <?php echo $disabled ?> class="form-control" id="stok_2_bjr" name="stok_2_bjr" value="<?php echo (isset($stok2_bjr) ? $stok2_bjr : '0')?>">
                                </div>
                                <div class="col-sm-4 col-md-4 col-lg-8 col-xs-6" id="ket2">
                                    <label>Keterangan</label>
                                    <textarea name="keterangan2" <?php echo$disabled ?> class="form-control" id="ket_2" rows="3"><?php echo (isset($keterangan2) ? $keterangan2 : '') ?></textarea>
                                </div>
                            </fieldset>
                            <fieldset class="scheduler-border col-lg-4 col-md-8 group_spb" style="border:1px solid;padding-bottom:10px;">
                                <legend class="scheduler-border spb_now" style="width:auto;"></legend>
                                <div class="col-sm-4 col-md-4 col-lg-4 col-xs-6">
                                    <label>Kg</label>
                                    <input <?php echo $disabled ?> class="form-control" id="spb_hari_ini" name="spb_hari_ini" value="<?php echo (isset($spb_hari_ini) ? $spb_hari_ini : '0') ?>">
                                </div>
                                <div class="col-sm-4 col-md-4 col-lg-8 col-xs-6" id="ket2" style="visibility:hidden">
                                    <label>Keterangan</label>
                                    <textarea name="ket" class="form-control" rows="3"></textarea>
                                </div>
                            </fieldset>
                        </div>
                        <div style="margin-top:30px" class="row">
                            <fieldset class="scheduler-border col-lg-4 col-md-8" style="border:1px solid;padding-bottom:10px;">
                                <legend class="scheduler-border stok3" style="width:auto;"></legend>
                                <div class="col-sm-4 col-md-4 col-lg-4 col-xs-6 stok3_jjg" style="display:none">
                                    <label>Jjg</label>
                                    <input <?php echo $disabled ?> class="form-control" id="stok_3_jjg" name="stok_3_jjg" value="<?php echo (isset($stok3_jjg) ? $stok3_jjg : '0')?>">
                                </div>
                                <div class="col-sm-4 col-md-4 col-lg-4 col-xs-6">
                                    <label id='jdl_non_tbs' class='jdl_ntbs'></label>
                                    <input <?php echo $disabled ?> class="form-control width-60 jdl_ntbs" id="oker" name="oker" value="<?php echo (isset($oker) ? $oker : '0') ?>">
                                    <label>Kg</label>
                                    <input readonly="readonly" class="form-control sisa_hari_ini" id="stok_3" name="stok_3" value="<?php echo (isset($stok3) ? $stok3 : '0') ?>">
                                </div>
                                <div class="col-sm-4 col-md-4 col-lg-4 col-xs-6 stok3_bjr" style="display:none">
                                    <label>Bjr</label>
                                    <input <?php echo $disabled ?> class="form-control" id="stok_3_bjr" name="stok_3_bjr" value="<?php echo (isset($stok3_bjr) ? $stok3_bjr : '0')?>">
                                </div>
                                <div class="col-sm-4 col-md-4 col-lg-8 col-xs-6" id="ket3">
                                    <label>Keterangan</label>
                                    <textarea name="keterangan3" class="form-control" <?php echo$disabled ?> id="ket_3" rows="3"><?php echo (isset($keterangan3) ? $keterangan3 : '') ?></textarea>
                                </div><!--<input id="hour0" name="hour[]" value="00:00" class="form-control width-80"> -->
                                <div class="col-sm-4 col-md-4 col-lg-4 col-xs-6" id="jam_olah3">
                                    <label>Total Jam Olah</label>
                                    <input id="hour" name="hour" <?php echo $disabled ?> value="<?php echo (isset($hour) ? $hour : '00:00')?>" class="form-control width-80">
                                </div>
                                <div class="col-sm-4 col-md-4 col-lg-4 col-xs-6" id="kap_olah3">
                                    <label>Kapasitas Olah (Kg)</label>
                                    <input id="kap_olah" name="kap_olah" readonly class="form-control width-140" style="text-align:right" value="<?php echo (isset($kap_olah) ? $kap_olah : '0')?>">
                                </div>
                            </fieldset>
                            <fieldset class="scheduler-border col-lg-4 col-md-8 group_tbs_hari_ini" style="border:1px solid;padding-bottom:10px;">
                                <legend class="scheduler-border tbs_hari_ini" style="width:auto;">Produksi TBS Hari Ini</legend>
                                <div class="col-sm-4 col-md-4 col-lg-4 col-xs-6">
                                    <label>Kg</label>
                                    <input <?php echo $disabled ?> class="form-control" readonly id="tbs_hari_ini" name="tbs_hari_ini" value="<?php echo (isset($tbs_hari_ini) ? $tbs_hari_ini : '0') ?>">
                                    <label style="visibility:hidden">OER(%)</label>
                                    <input class="form-control" readonly style="visibility:hidden">
                                </div>
                                <div class="col-sm-4 col-md-4 col-lg-8 col-xs-6" id="_ket" style="visibility:hidden">
                                    <label>Keterangan</label>
                                    <textarea name="_ket" class="form-control" rows="3"></textarea>
                                </div>
                            </fieldset>
                        </div>
                    </div>
                </div>
            </div>
            <div class="row">&nbsp;</div>
            <div style="margin-top:30px;margin-left:10px" class="row button-container">
                <div class="col-sm-9 col-md-8 col-lg-9 col-xs-9">
                    <button id='btn-report' style="display:none" tipe="1" url="<?php echo site_url("#"); ?>/" type="button" class="btn btn-primary btn-sm" data-toggle="tooltip" data-placement="top" title="Cetak Ke Layar Penggantian Parts">
                        <i class="fa fa-file-text" style="margin:0 0 0px;"></i> Cetak
                    </button>
                    <button id="btn-new" type="button" class="btn btn-primary btn-sm" url="<?php echo site_url('pabrik/form_stok_opname'); ?>" data-toggle="tooltip" data-placement="top" title="Transaksi baru">
                        <i class="fa fa-pencil" style="margin:0 0 0px;"></i> Transaksi Baru
                    </button>
                    <button id="btn-save" <?php echo $disabled ?> type="button" class="btn btn-primary btn-sm" is-media='1'>
                        <i class="fa fa-save" style="margin:0 0 0px;"></i> Simpan
                    </button>
                    <button <?php echo $disabled; ?> id="btn-delete" type="button" class="btn btn-danger btn-sm" url="<?php echo site_url('pabrik/form_stok_opname'); ?>" data-toggle="tooltip" data-placement="top" title="Hapus transaksi" attr-data="#kode_pt,#kode_stok_opname,#jenis_barang">
                        <i class="fa fa-trash-o" style="margin:0 0 0px;"></i> Hapus
                    </button>
                </div>
                <div class="col-sm-3 col-md-3 col-lg-3 col-xs-3">
                    <button id="btn-cancel" type="button" class="btn btn-warning btn-sm">Batal Simpan</button>
                </div>
            </div>
        </form>         
    </div>
</div>

<!-- Modal -->
<div class="modal fade" id="global-modal" tabindex="-1" role="dialog" aria-labelledby="global-modal-label" aria-hidden="true">
    <div class="modal-dialog" style="width:680px;">
        <div id="global-modal-content" class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
                <h4 class="modal-title" id="global-modal-label"></h4>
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
                <input type="text" id="temp-id" style="display:none;" value="" />
                <div class="modal-body" style="max-height:420px; overflow-y:auto; cursor:pointer;">
                    <table  class="table table-hover" id="global-sel-id" modal="">
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- /.modal -->