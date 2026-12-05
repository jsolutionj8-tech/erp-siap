<?php 
    $disabled="";
    $m_disabled="";
    if (isset($h_flag) && $h_flag == '2'){
        $disabled = "disabled";
    }

    if (isset($m_flag) && $m_flag == '2'){
        $m_disabled = "disabled";
    }
?>

<!-- untuk commit -->
<!-- Page-Level Demo Scripts - Notifications - Use for reference -->
<script type="text/javascript">
var u_site = '<?php echo site_url("payroll/getSiteList"); ?>';
<!-- var u_lokasi = '<?php //echo site_url("landclear/get_lokasi_list"); ?>'; -->
var u_noreg = '<?php echo site_url("landclear/get_noreg_list"); ?>';
</script>
<script type="text/javascript" src="<?php echo base_url();?>js/crud.js"></script> 
<script src="<?php echo base_url();?>js/main/global_modal.js"></script>
<script src="<?php echo base_url();?>js/main/global_component.js"></script>

<style type="text/css">
#global-modal{
    z-index:1042 !important;
}

.form-dialog {
  width: 100%;
  height: 100%;
  padding: 10px;
}

.form-content {
  height: 135%;
  max-height: 290%;
  border-radius: 0;
  overflow:auto;
}

#form-modal .modal-backdrop{
    height: 150% !important;
    max-height: 300% !important;
    overflow:auto;
}

.yell-area{
    background-color: #D8FA2D !important;
}
</style>

<script>
// tooltip demo

$(document).keyup(function(e) {
     if (e.keyCode == 27) { // escape key maps to keycode `27`
        $('html').css('overflow-y','auto');
    }
});

$(document).ready(function() {
	loadDelimiter();
    $('#form-modal').modal('hide');
    var penampung = new Array();

    //CONTROLLER MAIN FORM
    load_masking();
    $("#btn-entry").click(function() {
        var k_pt = $('#input-site-id').val();
        var ktp = $('#ktp_id').val();
        var k_persil = $('#persil_id').val();

        if (k_pt.length == 0 || ktp.length == 0 || k_persil.length == 0) {
            jAlert("Kode PT, KTP atau Kode Persil kosong Bos!!","Warning");
        }else{
            $('#form-modal').modal('show');
            $('html').css('overflow-y','hidden');
        }
    });

    $("#btn-dismiss, #btn-close-form").click(function() {
        $('html').css('overflow-y','auto');
    });

    $(document).on('change',"input[id^='lok_id']",function(){
        $('#lokasi_id').val($(this).val());
    });

    $(document).on('change',"input[id^='p_inti']",function(){
        if ($(this).val() < 100) {
            var total = 100 - parseFloat($(this).val());
            $('#p_plasma').val(total);
        }else{
            $('#p_inti').val('100');
            $('#p_plasma').val('0'); 
        }
        calculate();
    });

    $(document).on('focusout',"input[id^='p_inti']" ,function() {
        if ($(this).val() > 100) {
            $('#p_inti').val('100');
            $('#p_plasma').val('0');
        }
    });

    $(document).on('change',"input[id^='p_plasma']",function(){
        if ($(this).val() < 100) {
            var total = 100 - parseFloat($(this).val());
            $('#p_inti').val(total);
        }else{
            $('#p_inti').val('0');
            $('#p_plasma').val('100'); 
        }
        calculate();
    });

    $(document).on('focusout',"input[id^='p_plasma']",function() {
        if ($(this).val() > 100) {
            $('#p_inti').val('0');
            $('#p_plasma').val('100');
        }
    });

    $(document).on('change',"input[id^='ha_inti']",function(){
        var l_all = 0;

        $('input[id^="luas_id"]').not('#luas_id4,#luas_id5').each(function(i,row) {
            l_all += parseFloat($(this).val());
        });

        var p_inti = (parseFloat($(this).val())/l_all)*100;
        var p_plasma = 100-p_inti;
        var ha_plasma = l_all - parseFloat($(this).val());

        $('#p_inti').val(p_inti);
        $('#p_plasma').val(p_plasma);
        $('#ha_plasma').val(ha_plasma);

        calculate();

    });

    $(document).on('change',"input[id^='ha_plasma']",function(){
        var l_all = 0;

        $('input[id^="luas_id"]').not('#luas_id4,#luas_id5').each(function(i,row) {
            l_all += parseFloat($(this).val());
        });

        var p_plasma = (parseFloat($(this).val())/l_all)*100;
        var p_inti = 100-p_plasma;
        var ha_inti = l_all - parseFloat($(this).val());


        $('#p_inti').val(p_inti);
        $('#p_plasma').val(p_plasma);
        $('#ha_inti').val(ha_inti);

        calculate();
    });


    $(document).on('change',"input[id^='harga_id']",function() {
        

        var n_total = 0;

        var index = $(this).attr('id').replace('harga_id','');
        var luas = $('#luas_id'+index).val();

        n_total = $(this).autoNumeric('get') * parseFloat(luas);
        $('#total_id'+index).autoNumeric('set',n_total);

        calculate();
    });

    $(document).on('change',"input[id^='luas_id']",function() {
        

        var n_total = 0;

        var index = $(this).attr('id').replace('luas_id','');
        var harga = $('#harga_id'+index).autoNumeric('get');

        n_total = $(this).val() * parseFloat(harga);
        $('#total_id'+index).autoNumeric('set',n_total);

        calculate();
    });


    


    $(document).on('click','.modal-backdrop', function(){
        $('html').css('overflow-y','scroll');
    });

    $(document).on('click',"input[id^='o_status']" ,function() {
        var len = $('#tbl-input-trans').length;
        var sat = $('#tbl-input-trans tr:first').find('td:nth-child(4)').find('input:text').val();
            
        var k_pt = $('#input-site-id').val();
        var ktp = $('#ktp_id').val();
        var k_persil = $('#persil_id').val();

        if (k_pt.length != 0 && ktp.length != 0 && k_persil.length != 0) {
            //load_data();
        }
    });

    $(document).on('click',"input[id^='o_vegetasi']" ,function() {
        var jenis = $(this).val();

        if (jenis == '1') {
            $('#tipe-1').show();
            $('#tipe-2').hide();
        }else{
            $('#tipe-1').hide();
            $('#tipe-2').show();
        }
    });

    $(document).on('change',"#persil_id",function() {
        var k_pt = $('#input-site-id').val();
        var k_persil = $(this).val();
        if (k_pt.length == 0) {
            jAlert('Input Site kosong!','Warning');
            $(this).val('');
            return false;
        }else{
            var url = '<?php echo site_url("landclear/get_detail_persil"); ?>/';
            var param = $.param({ 'k_pt' : k_pt, 'k_persil' : k_persil });
            $.ajax({ // ajax call starts
                type: 'POST',
                url: url, // JQuery loads serverside.php
                dataType: 'json', // Choosing a JSON datatype
                data: param,
                success: function(data) // Variable data contains the data we get from serverside
                {   
                    var n = data.data.length;
                    if (n != 0) {
                        jAlert('No Persil sudah dipakai!','Warning');
                        $("#persil_id").val('');
                    }
                }
            }); 
        }
    });
    <!-- Cek Luas Tanah -->
	$(document).on('change',"#luas_tanah_id",function() {
		
        var k_pt = $('#k_pt').val();
		var k_persil = $('#persil_id').val();
        var k_tanah = $(this).autoNumeric('get');
        if (k_pt.length == 0) {
            jAlert('Input Site kosong!','Warning');
            $(this).val('');
            return false;
        }else{
            var url = '<?php echo site_url("landclear/cek_luas_tanah"); ?>/';
            var param = $.param({ 'k_pt' : k_pt, 'k_persil' : k_persil,'k_tanah' :k_tanah });
            $.ajax({ // ajax call starts
                type: 'POST',
                url: url, // JQuery loads serverside.php
                dataType: 'json', // Choosing a JSON datatype
                data: param,
                success: function(data) // Variable data contains the data we get from serverside
                {   
      
						$.each(data.data, function(i,row){
							luas = row.tanah_pmilik;
						});
						if (parseFloat(k_tanah) > parseFloat(luas)){
							$("#luas_tanah_id").autoNumeric('set',luas);
						 	jAlert('Luas Tanah tidak boleh lebih!','Warning');
          					
						}
   
                        
                 
                }
            }); 
        }
    });
	<!-- end cek luas tanah -->
    $("#btn-persil").click(function() {
        var k_pt = $('#input-site-id').val();
        var ktp = $('#ktp_id').val();
        if (k_pt.length == 0 || ktp.length == 0) {
            jAlert('Input Site atau KTP kosong!','Warning');
        }else{
            showAllrow("global-sel-id");
            var url = '<?php echo site_url("landclear/get_persil_list"); ?>/';
            var param = $.param({ 'k_pt' : k_pt,'ktp' : ktp });
            $.ajax({ // ajax call starts
                type: 'POST',
                url: url, // JQuery loads serverside.php
                dataType: 'json', // Choosing a JSON datatype
                data: param,
                success: function(data) // Variable data contains the data we get from serverside
                { 
                    var n = data.data.length;
                    if (n != 0) {
                        $('#global-modal-label').text('PERSIL LIST Coba');
                        $('#global-sel-id').html('');
                        $('#global-sel-id').append('<tbody>');
						var html = "";
						$.each(data.data, function(i,row){
                            html += '<tr>';
                            html += "<td>"+$.trim(row.no_persil)+"</td>";
							html += "<td style='display:none;'>"+$.trim(row.lokasi_tanah)+"</td>";
                            html += "<td style='display:none;'>"+$.trim(row.desa)+"</td>";
							html += "<td style='display:none;'>"+$.trim(row.kecamatan)+"</td>";
                            html += "<td style='display:none;'>"+$.trim(row.kabupaten)+"</td>";
							html += "<td style='display:none;'>"+$.trim(row.provinsi)+"</td>";
							html += "<td style='display:none;'>"+$.trim(row.tanah_pmilik)+"</td>";
                            html += "</tr>"; 
                        });
                        $('#global-sel-id').attr('modal','persil_list');
                        $('#global-sel-id').append(html);
                        $('#global-sel-id').append('</tbody>');
                        $('#global-modal').modal('show');
                        
                    }else{
                        jAlert('List Persil Kosong!', 'Warning');
                    }
                }
            }); 
        }
    });

    $(document).on('click',"button[id^='btn-kode']" ,function() {
        showAllrow("global-sel-id");
        var status = $('input[id^="o_status"]:checked').val();
        var k_pt = $('#input-site-id').val();
        var ktp = $('#ktp_id').val();
        var k_persil = $('#persil_id').val();

        if (k_pt.length == 0 && ktp.length == 0 && k_persil.length == 0) {
            jAlert('Kode PT / KTP / Kode Persil Kosong!','Warning');
            return false;
        }

        var attr = $("#modal-key").css('display');
        if (attr == 'none') {
            jAlert("Simpan Data Lahan Terlebih dahulu!",'Warning');
            return false;
        };


        var url = '<?php echo site_url("landclear/get_master_checklist"); ?>/';
        var param = $.param({ 'kode_pt' :  k_pt, 'status' : status });
        var index = $(this).closest('tr').attr('index');


        $.ajax({ // ajax call starts
            type : 'POST',
            url: url, // JQuery loads serverside.php
            dataType: 'json', // Choosing a JSON datatype
            data: param,
            success: function(data) // Variable data contains the data we get from serverside
            {   
                var n = data.data.length;
                if (n != 0) {
                    $('#global-modal-label').text('CHECKLIST LIST');
                    $('#global-sel-id').html('');
                    $('#global-sel-id').append('<tbody>');
                    var html = "";
                    $.each(data.data, function(i,row){
                        html += '<tr>';
                        html += "<td>"+$.trim(row.kode_check_list)+"</td><td>"+$.trim(row.keterangan_check_list)+"</td>";
                        html += "</tr>"; 
                    });
                    
                    $('#global-sel-id').attr('modal','kode_list'+index);
                    
                    $('#global-sel-id').append(html);
                    $('#global-sel-id').append('</tbody>');
                    $('#global-modal').modal('show');
                    
                }else{
                    jAlert('List Checklist Kosong!', 'Warning');
                }
            }
        });
    });
    //END

    //CONTROLLER MODAL FORM

    $("#btn-flok").click(function() {
        showAllrow("global-sel-id");
        $('html').css('overflow-y','hidden');

        var url = '<?php echo site_url("landclear/get_noreg_list"); ?>/';
        $.ajax({ // ajax call starts
            type: 'POST',
            url: url, // JQuery loads serverside.php
            dataType: 'json', // Choosing a JSON datatype
            data: null,
            success: function(data) // Variable data contains the data we get from serverside
            { 
                var n = data.data.length;
                if (n != 0) {
                    $('#global-modal-label').text('LOKASI LIST BOs');
                    $('#global-sel-id').html('');
                    $('#global-sel-id').append('<tbody>');
                    var html = "";
                    $.each(data.data, function(i,row){
                        html += '<tr>';
                        html += "<td>"+$.trim(row.no)+"</td>";
                        html += "</tr>"; 
                    });
                    $('#global-sel-id').attr('modal','lokasif_list');
                    $('#global-sel-id').append(html);
                    $('#global-sel-id').append('</tbody>');
                    $('#global-modal').modal('show');
                    
                }else{
                    jAlert('LIST NOREG Kosong!', 'Warning');
                }
            }
        }); 
    });

    $(document).on('click', '#global-sel-id tr' ,function() {
	
        var row = $(this).find('td').map(function() {
           return $(this).text();
        }).get();

        var modal = $('#global-sel-id').attr('modal');

        if (modal == 'site_list') {
            if (typeof row[1] !== "undefined" && row[0] != "") {
                $('#k_pt').val($.trim(row[0]));
                get_site_name('<?php echo site_url("accounting/get_accounting_pt_name"); ?>',$.trim(row[0]),$.trim(row[1]));
                $('#no_lokasi').val($.trim(row[2]));
                $('#global-modal').modal('hide');
            }
        }else if (modal == 'ktp_list') {
            if (typeof row[0] !== "undefined") {
                $('#ktp_id').val($.trim(row[0]));
                $('#ktp_name').val($.trim(row[1]));
                $('#tempat_id').val($.trim(row[5]));
                $('#lahir_id').val($.trim(row[6]));
                $('#umur_id').val($.trim(row[2]));
                $('#jobs_id').val($.trim(row[4]));
                $('#nikah_id').val($.trim(row[7]));
                $('#telp_id').val($.trim(row[3]));
                $('#alamat_id1').val($.trim(row[8]));
                $('#alamat_id2').val($.trim(row[9]));
                $('#global-modal').modal('hide');

                var k_pt = $('#input-site-id').val();
                var ktp = $('#ktp_id').val();
                var k_persil = $('#persil_id').val();

                if (k_pt.length != 0 && ktp.length != 0 && k_persil.length != 0) {
                    //load_data();
                }
            }
        }else if (modal == 'lokasi_list') {
            if (typeof row[1] !== "undefined") {
                $('#lokasi_id').val($.trim(row[0]));
                $('#global-modal').modal('hide');
            }
        }else if (modal == 'persil_list') {
            if (typeof row[0] !== "undefined") {
                $('#persil_id').val($.trim(row[0]));
				$('#lokasi_idx').val($.trim(row[1]));
				$('#kecamatan_id').val($.trim(row[3]));
				$('#desa_id').val($.trim(row[2]));
				$('#provinsi_id').val($.trim(row[5]));
				$('#kabupaten_id').val($.trim(row[4]));
				$('#luas_tanah_id').val($.trim(row[6]));
                $('#global-modal').modal('hide');


                var k_pt = $('#input-site-id').val();
                var ktp = $('#ktp_id').val();
                var k_persil = $('#persil_id').val();

                if (k_pt.length != 0 && ktp.length != 0 && k_persil.length != 0) {
                    //load_data();
                }
            }
        }else if (modal.indexOf('kode_list') >= 0) {
            if (typeof row[0] !== "undefined") {

                var check = new Array();
                $('input[id^="kode_id"]').each(function(i,row){
                    var value = $(this).val();
                    check.push(value);
                });

                if(jQuery.inArray($.trim(row[0]), check )!= -1){
                    jAlert("Kode sudah dipakai ada yang kosong!","Warning");
                    return false;
                };
                var index = modal.replace('kode_list','');
                $('#kode_id'+index).val($.trim(row[0]));
                $('#ket_id'+index).val($.trim(row[1]));
                $('#global-modal').modal('hide'); 
            }
        }else if (modal == 'dari_list') {
            if (typeof row[0] !== "undefined") {
                $('#dari_id').val($.trim(row[0]));
                $('#dari_name').val($.trim(row[1]));
                $('#global-modal').modal('hide');
            }
        }else if (modal == 'vegetasi_list') {
            if (typeof row[0] !== "undefined") {
                $('#vegetasi_id').val($.trim(row[0]));
                $('#global-modal').modal('hide');
            }
        }else if (modal == 'lokasif_list') {
            if (typeof row[0] !== "undefined") {
                $('#lokasif_id').val($.trim(row[0]));
                $('#global-modal').modal('hide');
            }
        }else if (modal == 'desa_list') {
            if (typeof row[0] !== "undefined") {
                $('#desa_id').val($.trim(row[0]));
                $('#global-modal').modal('hide');
            }
        }else if (modal == 'kabupaten_list') {
            if (typeof row[0] !== "undefined") {
                $('#kab_id').val($.trim(row[0]));
                $('#global-modal').modal('hide');
            }
        }else if (modal == 'kecamatan_list') {
            if (typeof row[0] !== "undefined") {
                $('#kac_id').val($.trim(row[0]));
                $('#global-modal').modal('hide');
            }    
        }else if (modal == 'provinsi_list') {
            if (typeof row[0] !== "undefined") {
                $('#prov_id').val($.trim(row[0]));
                $('#global-modal').modal('hide');
            }    
        }else if (modal == 'pejabatat_list') {
            if (typeof row[0] !== "undefined") {
                $('#pejabat_id').val($.trim(row[0]));
                $('#global-modal').modal('hide');
            }    
        }else if (modal == 'status_list') {
            if (typeof row[0] !== "undefined") {
                $('#stat_id').val($.trim(row[0]));
                $('#global-modal').modal('hide');
            }    
        }else if (modal == 'ukur_list') {
            if (typeof row[0] !== "undefined") {
                $('#ukur_id').val($.trim(row[0]));
                $('#ukur_name').val($.trim(row[1]));
                $('#global-modal').modal('hide');
            }    
        }else if (modal == 'bavl_list') {
            if (typeof row[0] !== "undefined") {
                $('#bavl_id').val($.trim(row[0]));
                $('#global-modal').modal('hide');
            }    
        }else if (modal == 'bapl_list') {
            if (typeof row[0] !== "undefined") {
                $('#bapl_id').val($.trim(row[0]));
                $('#global-modal').modal('hide');
            }    
        }else if (modal == 'mou_list') {
            if (typeof row[0] !== "undefined") {
                $('#mou_id').val($.trim(row[0]));
                $('#global-modal').modal('hide');
            }    
        }else if (modal.indexOf('lok_list') >= 0) {
            if (typeof row[0] !== "undefined") {
                var index = modal.replace('lok_list','');
                $('#lok_id'+index).val($.trim(row[0]));
                $('#global-modal').modal('hide'); 
            }
        }else if (modal.indexOf('veg_list') >= 0) {
            if (typeof row[0] !== "undefined") {
                var index = modal.replace('veg_list','');
                $('#veg_id'+index).val($.trim(row[0]));
                $('#global-modal').modal('hide'); 
            }
        }else if (modal.indexOf('saksi_list') >= 0) {
            if (typeof row[0] !== "undefined") {
                var index = modal.replace('saksi_list','');
                $('#saksi_id'+index).val($.trim(row[0]));
                $('#saksi_name'+index).val($.trim(row[1]));
                $('#global-modal').modal('hide'); 
            }
        }else if (modal.indexOf('waris_list') >= 0) {
            if (typeof row[0] !== "undefined") {
                var index = modal.replace('waris_list','');
                $('#waris_id'+index).val($.trim(row[0]));
                $('#waris_name'+index).val($.trim(row[1]));
                $('#global-modal').modal('hide'); 
            }
        }else if (modal.indexOf('id_list') >= 0) {
            if (typeof row[0] !== "undefined") {
                var index = modal.replace('id_list','');
                $('#id_id'+index).val($.trim(row[0]));
                $('#id_name'+index).val($.trim(row[1]));
                $('#global-modal').modal('hide'); 
            }
        }else if (modal.indexOf('batas_list') >= 0) {
            if (typeof row[0] !== "undefined") {
                var index = modal.replace('batas_list','');
                $('#bts_id'+index).val($.trim(row[0]));
                $('#global-modal').modal('hide'); 
            }
        }else if (modal == 'kuasa_list') {
            if (typeof row[0] !== "undefined") {
                $('#kuasa_id').val($.trim(row[0]));
                $('#kuasa_name').val($.trim(row[1]));
                $('#global-modal').modal('hide');
            }    
        }
    });
});

function terbilang(x) {
    var abil = new Array("", "satu", "dua", "tiga", "empat", "lima", "enam", "tujuh", "delapan", "sembilan", "sepuluh", "sebelas");
    if (x < 12) {
        return " " + abil[x];
    } else if (x < 20) {
        return terbilang(x - 10) +  " belas ";
    } else if (x < 100) {
        return terbilang(x / 10) +  " puluh" +  terbilang(x % 10);
    } else if (x < 200) {
        return " seratus" +  terbilang(x - 100);
    } else if (x < 1000) {
        return terbilang(x / 100) +  " ratus" +  terbilang(x % 100);
    } else if (x < 2000) {
        return " seribu" +  terbilang(x - 1000);
    } else if (x < 1000000) {
        return terbilang(x / 1000) +  " ribu " +  terbilang(x % 1000);
    } else if (x < 1000000000) {
        return terbilang(x / 1000000) +  " juta" +  terbilang(x % 1000000);
    }
}


function load_masking(){
    $('input[id^="harga_"],input[id^="total_"],#t_nilai_tanah,#t_inti').autoNumeric('init', {aSep: '.', aDec: ','});   
    $('input[id^="total"]').autoNumeric('init', {aSep: '.', aDec: ','});  
}

function load_data(){
    var k_pt = $("#input-site-id").val();
    var ktp = $("#ktp_id").val();
    var k_persil = $("#persil_id").val();
    var status = $('input[id^="o_status"]:checked').val();

    var url = '<?php echo site_url("landclear/get_pembebasan_detail"); ?>/';
    var param = $.param({ 'k_pt' :  k_pt, 'ktp' :  ktp, 'k_persil' :  k_persil, 'status' : status });

    $.ajax({ // ajax call starts
        type: 'POST',
        url: url, // JQuery loads serverside.php
        dataType: 'json', // Choosing a JSON datatype
        data: param,
        success: function(data) // Variable data contains the data we get from serverside
        { 
            var dor     =   new Array;
            var n = data.data.length;
            if (n != 0) {
                $('#tbl-input-trans').html("");
                $.each(data.data, function(i,row){
                    var _data = [row.kode_check_list,
                                row.keterangan_check_list,
                                row.flag,
                                row.k_lock];

                    append_table(i,_data);
                    row_saved('#btn-lhnsync'+i,row.k_lock);
                }); 
                $('#jml').html('Jumlah Baris :'+n);
                $('#c_row').val(n);
            }else{
                jAlert('Data Kosong!','Warning');
                reset_data();
            }
        }
    });
}
</script>
<h1 class="page-header">Penjualan Data Plasma</h1>
<h5><a href="<?php echo site_url('landclearing');?>">Land Clearing</a> / Check List Form Penjualan Plasma</h5>
<div class="panel panel-default">
    <div class="panel-heading header-container"><?php if($this->session->flashdata('okay')) echo $this->session->flashdata('okay') ?>
        <div class="row">
            <div class="col-sm-12 col-md-12 col-lg-12 col-xs-12">
                <div class="form-inline">
                    <center>
                        <label style="font-size:24px;" class="header-label">Penjualan Data Plasma</label>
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
        <form role="form" action="<?php echo site_url('landclear/proses_penjualan_plasma'); ?>"  method="POST" class="form-submit" name="" sync="sync" redirect="<?php echo site_url('landclear/edit_pembebasan_lahan');?>">
            <!--##-->
            <div id="top-modul">
                <input id="modul" value="setup" style="display:none;"/>
                <input id="h_flag" value="<?php if(isset($h_flag)){ echo $h_flag; }else{ echo '1'; }?>" style="display:none;"/>
                <input id="method" name="method" value="insert:all" style="display:none;"/>
                <input id="c_row" name="c_row" value="1" style="display:none;"/>
                <input id="u_delete" style="display:none;" value="<?php echo site_url("landclearing/trans_pembebasan_lahan"); ?>">
            </div>
            <!--##-->
            <div class="row-fluid">
                <div id="head-modul">
                    <!--LEFT LEFT COL-->
                    
                    <!--RIGHT LEFT COL-->
                    
                    <!-- MID COL-->
                    <div class="col-sm-8 col-md-8 col-lg-8 col-xs-8">   
                        <div class="row">
                            <div class="col-sm-2 col-md-3 col-lg-3 col-xs-2">
                                <div class="form-group">
                                    <label>PT/SITE</label>
                                    <div class="input-group custom-search-form">
                                        <input class="form-control" id="k_pt" name="k_pt" readonly="readonly" value="<?php if(isset($kode_pt)){ echo $kode_pt; } ?>">

                                        <input class="n_need form-control" id="no_lokasi" style="display:none;">
                                        <span class="input-group-btn">
                                            <button <?php echo $disabled; ?> id="btn-pt" class="btn btn-default btn-modal" type="button" url="<?php echo site_url('accounting/list_site'); ?>" label="PT/SITE" attr-option="1" attr-table="kode_pt#no_lokasi#area#nama_pt#option_level" attr-hidden="no_lokasi#option_level" attr-target="site_list">
                                                <i class="fa fa-chevron-down"></i>
                                            </button>
                                        </span>
                                    </div>
                                </div>
                            </div>
                            <div class="col-sm-10 col-md-9 col-lg-9 col-xs-10">
                                <label>&nbsp;</label>
                                <div class="form-group">
                                    <input class="n_need form-control" readonly="readonly" id="nama_pt" value="<?php if(isset($nama_pt)){ echo $nama_pt; } ?>">
                                </div>
                            </div>
                        </div>
                        <div class="separator">&nbsp;</div>
                        <div class="row">
                            <div class="col-sm-2 col-md-3 col-lg-3 col-xs-2">
                                <div class="form-group">
                                    <label>NO. ID/KTP</label>
                                    <div class="input-group custom-search-form">
                                        <input class="n_need form-control" id="ktp_id" name="ktp_id" value="<?php if(isset($ktp)){ echo $ktp; }else{ echo ''; }?>" readonly="readonly">
                                        <span class="input-group-btn">
                                            <button id="btn-ktp" class="btn btn-default btn-modal" type="button" <?php echo $disabled; ?> url="<?php echo site_url("landclear/get_id_list"); ?>" label="List KTP"   attr-required="#k_pt" attr-coloumn="k_pt" attr-table="no_ktp#nama#alamat_1#alamat_2#status#umur#telpon#pekerjaan#tempat_lahir#tgl_lahir#status#alamat_1#alamat_2" attr-target="ktp_list" attr-hidden="alamat_1#alamat_2#status#umur#telpon#pekerjaan#tempat_lahir#tgl_lahir#status#alamat_1#alamat_2" >
                                                <i class="fa fa-chevron-down"></i>
                                            </button>
                                        </span>
                                    </div>
                                </div>
                            </div>

                            <div class="col-sm-10 col-md-9 col-lg-9 col-xs-10">
                                <label>&nbsp;</label>
                                <div class="form-group">
                                    <input class="n_need form-control" readonly="readonly" id="ktp_name" value="<?php if(isset($n_ktp)){ echo $n_ktp; }else{ echo ''; } ?>">
                                </div>
                            </div>
                            
                        </div>
                        <div class="separator">&nbsp;</div>
                        <div class="row">
                            <div class="col-sm-4 col-md-4 col-lg-4 col-xs-4">
                                <label>NO. Persil</label>
                                <div class="input-group custom-search-form">
                                    <input class="form-control" id="persil_id" name="persil_id" <?php echo $disabled; ?> value="<?php if(isset($k_persil)){ echo $k_persil; }else{ echo ''; }?>" readonly="readonly">
                                    <span class="input-group-btn">
                                            <button id="btn-persil" class="btn btn-default btn-modal" type="button" <?php echo $disabled; ?> url="<?php echo site_url("landclear/get_persil_list"); ?>" label="List Persil"   attr-required="#k_pt,#ktp_id" attr-coloumn="k_pt,ktp_id" attr-table="no_persil#lokasi_tanah#desa#kecamatan#kabupaten#provinsi#tanah_pmilik" attr-target="persil_list" attr-hidden="desa#kecamatan#kabupaten#provinsi#tanah_pmilik">
                                                <i class="fa fa-chevron-down"></i>
                                            </button>
                                        </span>
                                </div>
                            </div>
                            
                            
                            
                        </div>
                        <div class="separator">&nbsp;</div>
                        <div class="row">
                            
                            
                        </div>
                    </div>
                    
                </div>
                <!--BTM LEFT COL-->
                <div class="col-sm-12 col-md-12 col-lg-12 col-xs-12">
                    <div class="separator">&nbsp;</div>
                    <div class="separator">&nbsp;</div>
                    <div class="pembungkus">
                        <div class="row">
                            
                        </div>
                        <h3>Biodata Pemilik Tanah</h3>
                        <div class="separator">&nbsp;</div>
                        <div class="separator">&nbsp;</div>
                        <div class="row">
                        
                            <div class="col-sm-6 col-md-6 col-lg-6 col-xs-6">
                                <label>TEMPAT LAHIR</label>
                                <div class="form-group">
                                    <input class="form-control" readonly="readonly" id="tempat_id" name="tempat_id" value="<?php if(isset($tp_lahir)){ echo $tp_lahir; }else{ echo ''; }?>">
                                </div>
                            </div>
                            <div class="col-sm-2 col-md-3 col-lg-2 col-xs-2">
                                <label>TGL. LAHIR</label>
                                <div class="form-group">
                                    <input class="form-control datetime" readonly="readonly" id="lahir_id" name="lahir_id" value="<?php if(isset($t_lahir)){ echo $t_lahir; }else{ echo date("d/m/Y"); }?>">
                                </div>
                            </div>
                            <div class="col-sm-1 col-md-2 col-lg-1 col-xs-1">
                                <div class="form-group">
                                    <label>UMUR</label>
                                    <div class="input-group custom-search-form">
                                        <input class="form-control" id="umur_id" name="umur_id" readonly="readonly" value="<?php if(isset($umur)){ echo $umur; }else{ echo '0'; }?>">
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="separator">&nbsp;</div>
                        <div class="row">
                            <div class="col-sm-6 col-md-6 col-lg-6 col-xs-6">
                                <label>PEKERJAAN</label>
                                <div class="form-group">
                                    <input class="form-control" readonly="readonly" id="jobs_id" name="jobs_id" value="<?php if(isset($pekerjaan)){ echo $pekerjaan; }?>">
                                </div>
                            </div>
                            <div class="col-sm-2 col-md-3 col-lg-2 col-xs-2">
                                <label>STATUS NIKAH</label>
                                <div class="form-group">
                                    <input class="form-control" readonly="readonly" id="nikah_id" name="nikah_id" value="<?php if(isset($nikah)){ echo $nikah; }?>">
                                </div>
                            </div>
                        </div>
                        <div class="separator">&nbsp;</div>
                        <div class="row">
                            <div class="col-sm-4 col-md-4 col-lg-4 col-xs-4">
                                <label>TELPON</label>
                                <div class="form-group">
                                    <input class="form-control" readonly="readonly" id="telp_id" name="telp_id" value="<?php if(isset($telpon)){ echo $telpon; }?>">
                                </div>
                            </div>
                        </div>
                        <div class="separator">&nbsp;</div>
                        <div class="row">
                            <div class="col-sm-8 col-md-8 col-lg-8 col-xs-8">
                                <label>ALAMAT</label>
                                <div class="form-group">
                                    <input class="form-control" readonly="readonly" id="alamat_id1" name="alamat_id1" value="<?php if(isset($alamat1)){ echo $alamat1; }?>">
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-sm-8 col-md-8 col-lg-8 col-xs-8">
                                <div class="form-group">
                                    <input class="form-control" readonly="readonly" id="alamat_id2" name="alamat_id2" value="<?php if(isset($alamat2)){ echo $alamat2; }?>">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="pembungkus">
                        <div class="row">
                            
                        </div>
                        <h3>Data Lahan</h3>
                        <div class="separator">&nbsp;</div>
                        <div class="separator">&nbsp;</div>
                        <div class="row">
                        
                            <div class="col-sm-2 col-md-6 col-lg-4 col-xs-2">
                                <label>Lokasi</label>
                                <div class="form-group">
                                    <input class="form-control" readonly="readonly" id="lokasi_idx" name="lokasi_idx" value="<?php if(isset($lokasi)){ echo $lokasi; }else{ echo ''; }?>">
                                </div>
                            </div>
                            <div class="col-sm-2 col-md-6 col-lg-4 col-xs-2">
                                <label>Kecamatan</label>
                                <div class="form-group">
                                    <input class="form-control datetime" readonly="readonly" id="kecamatan_id" name="kecamatan_id" value="<?php if(isset($kecamatan)){ echo $kecamatan; }else{ echo ''; }?>">
                                </div>
                            </div>
                            
                        </div>
                        <div class="separator">&nbsp;</div>
                        <div class="row">
                            <div class="col-sm-2 col-md-6 col-lg-4 col-xs-2">
                                <label>Desa</label>
                                <div class="form-group">
                                    <input class="form-control" readonly="readonly" id="desa_id" name="desa_id" value="<?php if(isset($desa)){ echo $desa; }?>">
                                </div>
                            </div>
                            <div class="col-sm-2 col-md-6 col-lg-4 col-xs-2">
                                <label>Provinsi</label>
                                <div class="form-group">
                                    <input class="form-control" readonly="readonly" id="provinsi_id" name="provinsi_id" value="<?php if(isset($provinsi)){ echo $provinsi; }?>">
                                </div>
                            </div>
                        </div>
                        <div class="separator">&nbsp;</div>
                        <div class="row">
                            <div class="col-sm-1 col-md-2 col-lg-4 col-xs-2">
                                <label>Kabupaten</label>
                                <div class="form-group">
                                    <input class="form-control" readonly="readonly" id="kabupaten_id" name="kabupaten_id" value="<?php if(isset($kabupaten)){ echo $kabupaten; }?>">
                                </div>
                            </div>
                        </div>
                        
                        <div class="row">
                            <div class="col-sm-2 col-md-6 col-lg-1 col-xs-2">
                                <label>Luas Tanah</label>
                                <div class="form-group">
                                    <input class="form-control currency2" id="luas_tanah_id" name="luas_tanah_id" value="<?php if(isset($k_tanah)){ echo $k_tanah; }?>">
                                </div>
                            </div>
                        </div>
                        
                    </div>
            <div class="row">&nbsp;</div>
            
            
            <div class="row">
                
                <div class="col-sm-4 col-md-3 col-lg-4 col-xs-4">
                    <button id="btnSimpan" type="button" class="btn btn-danger btn-sm" style="background-color:#dd4b39;" name="btnSimpan" >PROSES</button>
                </div>
                
            </div>
        </form>         
    </div>
</div>

<!-- Modal -->
<div class="modal fade" id="global-modal" tabindex="-1" data-focus-on="input:first" style="display: none;">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
                <h4 class="modal-title" id="global-modal-label">List PT / SITE</h4>
                <div>&nbsp;</div>
                <div class="input-group custom-search-form">                   
                    <input type="text" class="form-control" placeholder="Search..." name="filterModal" id="searchModal1" title="global-sel-id-mandor">
                    <span class="input-group-btn">
                    <button class="btn btn-default" type="submit" id='search_modal' title='global-sel-id#searchModal1'>
                        <i class="fa fa-search"></i>
                    </button>                            
                    </span>
                </div>
            </div>
            <div id="modal-container">
                <div id="modal-body" class="modal-body" style="max-height:420px; overflow-y:auto; cursor:pointer;">
                    <table  class="table table-hover" id="global-sel-id" modal="">
                        <tbody></tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Form Modal -->