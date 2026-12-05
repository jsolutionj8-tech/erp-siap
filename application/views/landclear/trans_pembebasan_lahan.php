<?php 
    $disabled="";
    $m_disabled="";
    if (isset($h_flag) && $h_flag == '2'){
        $disabled = "disabled";
    }

    if (isset($m_flag) && $m_flag == '2'){
        $m_disabled = "disabled";
    }

    $srcFoto1=base_url()."img/nopic.png";
    $srcFoto2=base_url()."img/nopic.png";
    $srcFoto3=base_url()."img/nopic.png";
    $srcFoto4=base_url()."img/nopic.png";
    $srcFoto5=base_url()."img/nopic.png";

    if (isset($foto1) && $foto1 !=''){
        $srcFoto1 = $foto1;
    }
    if (isset($foto2) && $foto2 !=''){
        $srcFoto2 = $foto2;
    }
    if (isset($foto3) && $foto3 !=''){
        $srcFoto3 = $foto3;
    }
    if (isset($foto4) && $foto4 !=''){
        $srcFoto4 = $foto4;
    }
    if (isset($foto5) && $foto5 !=''){
        $srcFoto5 = $foto5;
    }

?>

<!-- untuk commit -->
<!-- Page-Level Demo Scripts - Notifications - Use for reference -->
<script type="text/javascript">
var u_site = '<?php echo site_url("payroll/getSiteList"); ?>';
var u_lokasi = '<?php echo site_url("landclear/get_lokasi_list"); ?>';
</script>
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
<script src="<?php echo base_url();?>js/main/main.js"></script>
<script>
// tooltip demo

$(document).keyup(function(e) {
     if (e.keyCode == 27) { // escape key maps to keycode `27`
        $('html').css('overflow-y','auto');
    }
});

$(document).ready(function() {
    $('#form-modal').modal('hide');
    var penampung = new Array();

    //CONTROLLER MAIN FORM
    load_masking();
    $("#btn-entry").click(function() {
        var k_pt = $('#input-site-id').val();
        var ktp = $('#ktp_id').val();
        var k_persil = $('#persil_id').val();

        if (k_pt.length == 0 || ktp.length == 0 || k_persil.length == 0) {
            jAlert("Kode PT, KTP atau Kode Persil kosong!!","Warning");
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
        var val = $(this).autoNumeric('get');
        
        if (val < 100) {
            var total = parseFloat(100 - parseFloat(val));
            total = total.toFixed(2);
            $('#p_plasma').autoNumeric('set',total);
        }else{
            $('#p_inti').autoNumeric('set','100');
            $('#p_plasma').autoNumeric('set','0'); 
        }
        calculate();
    });

    $(document).on('focusout',"input[id^='p_inti']" ,function() {
        var val = $(this).autoNumeric('get');
        if (val > 100) {
            $('#p_inti').autoNumeric('set','100');
            $('#p_plasma').autoNumeric('set','0');
        }
    });

    $(document).on('change',"input[id^='p_plasma']",function(){
        var val = $(this).autoNumeric('get');
        if (val < 100) {
            var total = parseFloat(100 - parseFloat(val));
            total = total.toFixed(2);
            $('#p_inti').autoNumeric('set',total);
        }else{
            $('#p_inti').autoNumeric('set','0');
            $('#p_plasma').autoNumeric('set','100'); 
        }
        calculate();
    });

    $(document).on('focusout',"input[id^='p_plasma']",function() {
        var val = $(this).autoNumeric('get');
        if (val > 100) {
            $('#p_inti').autoNumeric('set','0');
            $('#p_plasma').autoNumeric('set','100');
        }
    });

    $(document).on('change',"input[id^='ha_inti']",function(){
        var l_all = 0;

        $('input[id^="luas_id"]').not('#luas_id4,#luas_id5').each(function(i,row) {
            l_all += parseFloat($(this).autoNumeric('get'));
        });
  
        var p_inti = (parseFloat($(this).autoNumeric('get'))/l_all)*100;
        var p_plasma = 100-p_inti;
        var ha_plasma = l_all - parseFloat($(this).autoNumeric('get'));

         p_inti = p_inti.toFixed(2);
        p_plasma = p_plasma.toFixed(2);
        $('#p_inti').autoNumeric('set',p_inti);
        $('#p_plasma').autoNumeric('set',p_plasma);
        ha_plasma = parseFloat(ha_plasma);
        ha_plasma = ha_plasma.toFixed(2);
        $('#ha_plasma').autoNumeric('set',ha_plasma);

        calculate();

    });

    $(document).on('change',"input[id^='ha_plasma']",function(){
        var l_all = 0;

        $('input[id^="luas_id"]').not('#luas_id4,#luas_id5').each(function(i,row) {
            l_all += parseFloat($(this).autoNumeric('get'));
        });

        var p_plasma = (parseFloat($(this).autoNumeric('get'))/l_all)*100;
        var p_inti = 100-p_plasma;
        var ha_inti = l_all - parseFloat($(this).autoNumeric('get'));

        p_inti = p_inti.toFixed(2);
        p_plasma = p_plasma.toFixed(2);
        $('#p_inti').autoNumeric('set',p_inti);
        $('#p_plasma').autoNumeric('set',p_plasma);
    
        ha_inti = parseFloat(ha_inti);
        ha_inti = ha_inti.toFixed(2);
        $('#ha_inti').autoNumeric('set',ha_inti);

        calculate();
    });


    $(document).on('change',"input[id^='harga_id']",function() {
        

        var n_total = 0;

        var index = $(this).attr('id').replace('harga_id','');
        var luas = $('#luas_id'+index).autoNumeric('get');

        n_total = $(this).autoNumeric('get') * parseFloat(luas);
        n_total = n_total.toFixed(2);

        $('#total_id'+index).autoNumeric('set',n_total);

        calculate();
    });

    $(document).on('change',"input[id^='luas_id']",function() {
 

        var n_total = 0;

        var index = $(this).attr('id').replace('luas_id','');
        var harga = $('#harga_id'+index).autoNumeric('get');

        n_total = $(this).autoNumeric('get') * parseFloat(harga);
        n_total = Math.round(n_total);
        $('#total_id'+index).autoNumeric('set',n_total);

        calculate();
    });

     $(document).on('change',"input[id^='t_inti']",function() { 
        let val = $(this).autoNumeric('get');
        $('#terbilang_id').val('( '+to_text(val)+' )');
    });


    function calculate(){
        var t_inti = 0;
        var t_plasma = 0;
        var t_all = 0;
        var l_inti = 0;
        var l_plasma = 0;
        var l_all = 0;

        $('input[id^="total_id"]').not('#total_id4,#total_id5').each(function(i,row) {
            t_all += parseFloat($(this).autoNumeric('get'));
        });

        $('input[id^="luas_id"]').not('#luas_id4,#luas_id5').each(function(i,row) {
            l_all += parseFloat($(this).autoNumeric('get'));
        });

        t_inti = (t_all*parseFloat(Math.round($('#p_inti').autoNumeric('get'),2)))/100;
        t_plasma = (t_all*parseFloat(Math.round($('#p_plasma').autoNumeric('get'),2)))/100;

        l_inti = (l_all*parseFloat($('#p_inti').autoNumeric('get')))/100;
        l_plasma = (l_all*parseFloat($('#p_plasma').autoNumeric('get')))/100;

        $('#t_nilai_tanah').autoNumeric('set',t_all);
        //$('#t_nilai_tanah').autoNumeric('set',t_inti);
        $('#t_inti').autoNumeric('set',t_inti);
        $('#t_plasma').val(t_inti);
        l_plasma = parseFloat(l_plasma);
        l_inti = parseFloat(l_inti);
        l_plasma = l_plasma.toFixed(2);
        l_inti = l_inti.toFixed(2);
        $('#ha_inti').autoNumeric('set',l_inti);
        $('#ha_plasma').autoNumeric('set',l_plasma);

        $('#terbilang_id').val('( '+to_text(t_inti)+' )');
    }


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

    function readURL(input,queue) {
        if (input.files && input.files[0]) {
            var reader = new FileReader();
            
            reader.onload = function (e) {
                $('#blah'+queue).attr('src', e.target.result);
                $("#imageBio"+queue).val(e.target.result);
            }
            
            reader.readAsDataURL(input.files[0]);
        }
    }
    
    $("button[id^='foto']").click(function(){
        var id = $(this).attr('queue');
        for (var i = 1; i <= 5; i++) {
            if (id == i){
                $("#img-"+i).show();
            }else{
                $("#img-"+i).hide();
            }
        };

    });

    $("input[id^='imgInp']").change(function(){
        var queue = $(this).attr('queue');
        readURL(this,queue);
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

    $("#btn-ktp").click(function() {
        var k_pt = $('#input-site-id').val();
        if (k_pt.length == 0) {
            jAlert('Input Site kosong!','Warning');
        }else{
            showAllrow("global-sel-id");
            var url = '<?php echo site_url("landclear/get_ktp_list"); ?>/';
            var param = $.param({ 'k_pt' : k_pt });
            $.ajax({ // ajax call starts
                type: 'POST',
                url: url, // JQuery loads serverside.php
                dataType: 'json', // Choosing a JSON datatype
                data: param,
                success: function(data) // Variable data contains the data we get from serverside
                { 
                    var n = data.data.length;
                    if (n != 0) {
                        $('#global-modal-label').text('KTP LIST');
                        $('#global-sel-id').html('');
                        $('#global-sel-id').append('<tbody>');
                        var html = "";
                        $.each(data.data, function(i,row){
                            html += '<tr>';
                            html += "<td>"+$.trim(row.no_ktp)+"</td>";
                            html += "<td>"+$.trim(row.nama)+"</td>";
                            html += "<td style='display:none;'>"+$.trim(row.tempat_lahir)+"</td>";
                            html += "<td style='display:none;'>"+$.trim(row.tgl_lahir)+"</td>";
                            html += "<td style='display:none;'>"+$.trim(row.umur)+"</td>";
                            html += "<td style='display:none;'>"+$.trim(row.pekerjaan)+"</td>";
                            html += "<td style='display:none;'>"+$.trim(row.status)+"</td>";
                            html += "<td style='display:none;'>"+$.trim(row.telpon)+"</td>";
                            html += "<td style='display:none;'>"+$.trim(row.alamat_1)+"</td>";
                            html += "<td style='display:none;'>"+$.trim(row.alamat_2)+"</td>";
                            html += "</tr>"; 
                        });
                        $('#global-sel-id').attr('modal','ktp_list');
                        $('#global-sel-id').append(html);
                        $('#global-sel-id').append('</tbody>');
                        $('#global-modal').modal('show');
                        
                    }else{
                        jAlert('List KTP Kosong!', 'Warning');
                    }
                }
            }); 
        }
    });
    
    $("#btn-persil").click(function() {
        var k_pt = $('#input-site-id').val();
        var ktp = $('#ktp_id').val();
        if (k_pt.length == 0 || ktp.length == 0) {
            jAlert('Input Site atau KTP kosong!','Warning');
        }else{
            showAllrow("global-sel-id");
            var url = '<?php echo site_url("landclear/get_persil_list"); ?>/';
            var param = $.param({ 'k_pt' : k_pt });
            $.ajax({ // ajax call starts
                type: 'POST',
                url: url, // JQuery loads serverside.php
                dataType: 'json', // Choosing a JSON datatype
                data: param,
                success: function(data) // Variable data contains the data we get from serverside
                { 
                    var n = data.data.length;
                    if (n != 0) {
                        $('#global-modal-label').text('PERSIL LIST');
                        $('#global-sel-id').html('');
                        $('#global-sel-id').append('<tbody>');
                        var html = "";
                        $.each(data.data, function(i,row){
                            html += '<tr>';
                            html += "<td>"+$.trim(row.no_persil)+"</td>";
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
    $("#btn-dari").click(function() {
        var k_pt = $('#input-site-id').val();
        if (k_pt.length == 0) {
            jAlert('Input Site kosong!','Warning');
        }else{
            showAllrow("global-sel-id");
            $('html').css('overflow-y','hidden');
            var url = '<?php echo site_url("landclear/get_dari_list"); ?>/';
            var param = $.param({ 'k_pt' : k_pt });
            $.ajax({ // ajax call starts
                type: 'POST',
                url: url, // JQuery loads serverside.php
                dataType: 'json', // Choosing a JSON datatype
                data: param,
                success: function(data) // Variable data contains the data we get from serverside
                { 
                    var n = data.data.length;
                    if (n != 0) {
                        $('#global-modal-label').text('DARI LIST');
                        $('#global-sel-id').html('');
                        $('#global-sel-id').append('<tbody>');
                        var html = "";
                        $.each(data.data, function(i,row){
                            html += '<tr>';
                            html += "<td>"+$.trim(row.no_ktp)+"</td>";
                            html += "<td>"+$.trim(row.nama)+"</td>";
                            html += "</tr>"; 
                        });
                        $('#global-sel-id').attr('modal','dari_list');
                        $('#global-sel-id').append(html);
                        $('#global-sel-id').append('</tbody>');
                        $('#global-modal').modal('show');
                        
                    }else{
                        jAlert('List Dari Kosong!', 'Warning');
                    }
                }
            }); 
        }
    });

    $("#btn-ukur").click(function() {
        var k_pt = $('#input-site-id').val();
        if (k_pt.length == 0) {
            jAlert('Input Site kosong!','Warning');
        }else{
            showAllrow("global-sel-id");
            $('html').css('overflow-y','hidden');
            var url = '<?php echo site_url("landclear/get_juru_list"); ?>/';
            var param = $.param({ 'k_pt' : k_pt });
            $.ajax({ // ajax call starts
                type: 'POST',
                url: url, // JQuery loads serverside.php
                dataType: 'json', // Choosing a JSON datatype
                data: param,
                success: function(data) // Variable data contains the data we get from serverside
                { 
                    var n = data.data.length;
                    if (n != 0) {
                        $('#global-modal-label').text('JURU UKUR LIST');
                        $('#global-sel-id').html('');
                        $('#global-sel-id').append('<tbody>');
                        var html = "";
                        $.each(data.data, function(i,row){
                            html += '<tr>';
                            html += "<td>"+$.trim(row.no_ktp)+"</td>";
                            html += "<td>"+$.trim(row.nama)+"</td>";
                            html += "</tr>"; 
                        });
                        $('#global-sel-id').attr('modal','ukur_list');
                        $('#global-sel-id').append(html);
                        $('#global-sel-id').append('</tbody>');
                        $('#global-modal').modal('show');
                        
                    }else{
                        jAlert('List JURU UKUR Kosong!', 'Warning');
                    }
                }
            }); 
        }
    });

    $("#btn-pejabat").click(function() {
        var kode_pt = $('#input-site-id').val();
        var desa = $('#desa_id').val();

        var param = $.param({'kode_pt':kode_pt,'desa':desa})
        if (desa.length == 0) {
            jAlert('DESA kosong!','Warning');
        }else{
            showAllrow("global-sel-id");
            $('html').css('overflow-y','hidden');
            var url = '<?php echo site_url("landclear/get_pejabat_list"); ?>';
            $.ajax({ // ajax call starts
                type: 'POST',
                url: url, // JQuery loads serverside.php
                dataType: 'json', // Choosing a JSON datatype
                data: param,
                success: function(data) // Variable data contains the data we get from serverside
                { 
                    var n = data.data.length;
                    if (n != 0) {
                        $('#global-modal-label').text('PEJABAT LIST');
                        $('#global-sel-id').html('');
                        $('#global-sel-id').append('<tbody>');
                        var html = "";
                        $.each(data.data, function(i,row){

                            html += '<tr>';
                            html += "<td>"+$.trim(row.komposisi)+"</td>";
                            html += "<td>"+$.trim(row.nama_camat)+"</td>";
                            html += "<td>"+$.trim(row.nama_kepdes)+"</td>";
                            html += "<td>"+$.trim(row.nama_sekdes)+"</td>";
                            html += "<td>"+$.trim(row.nama_bpd)+"</td>";
                            html += "</tr>"; 
                        });
                        $('#global-sel-id').attr('modal','pejabatat_list');
                        $('#global-sel-id').append(html);
                        $('#global-sel-id').append('</tbody>');
                        $('#global-modal').modal('show');
                        
                    }else{
                        jAlert('List PEJABAT Kosong!', 'Warning');
                    }
                }
            });
        } 
    });

    $("#btn-vgts").click(function() {
        showAllrow("global-sel-id");
        $('html').css('overflow-y','hidden');
        var url = '<?php echo site_url("landclear/get_vegetasi_list"); ?>/';
        $.ajax({ // ajax call starts
            type: 'POST',
            url: url, // JQuery loads serverside.php
            dataType: 'json', // Choosing a JSON datatype
            data: null,
            success: function(data) // Variable data contains the data we get from serverside
            { 
                var n = data.data.length;
                if (n != 0) {
                    $('#global-modal-label').text('VEGETASI LIST');
                    $('#global-sel-id').html('');
                    $('#global-sel-id').append('<tbody>');
                    var html = "";
                    $.each(data.data, function(i,row){
                        html += '<tr>';
                        html += "<td>"+$.trim(row.vegetasi)+"</td>";
                        html += "</tr>"; 
                    });
                    $('#global-sel-id').attr('modal','vegetasi_list');
                    $('#global-sel-id').append(html);
                    $('#global-sel-id').append('</tbody>');
                    $('#global-modal').modal('show');
                    
                }else{
                    jAlert('List Vegetasi Kosong!', 'Warning');
                }
            }
        }); 
    });

    $("#btn-flok").click(function() {
        showAllrow("global-sel-id");
        $('html').css('overflow-y','hidden');

        var url = '<?php echo site_url("landclear/get_lokasif_list"); ?>/';
        $.ajax({ // ajax call starts
            type: 'POST',
            url: url, // JQuery loads serverside.php
            dataType: 'json', // Choosing a JSON datatype
            data: null,
            success: function(data) // Variable data contains the data we get from serverside
            { 
                var n = data.data.length;
                if (n != 0) {
                    $('#global-modal-label').text('LOKASI LIST');
                    $('#global-sel-id').html('');
                    $('#global-sel-id').append('<tbody>');
                    var html = "";
                    $.each(data.data, function(i,row){
                        html += '<tr>';
                        html += "<td>"+$.trim(row.lokasi_tanah)+"</td>";
                        html += "</tr>"; 
                    });
                    $('#global-sel-id').attr('modal','lokasif_list');
                    $('#global-sel-id').append(html);
                    $('#global-sel-id').append('</tbody>');
                    $('#global-modal').modal('show');
                    
                }else{
                    jAlert('LIST LOKASI Kosong!', 'Warning');
                }
            }
        }); 
    });

    $("#btn-desa").click(function() {
        showAllrow("global-sel-id");
        $('html').css('overflow-y','hidden');
        var url = '<?php echo site_url("landclear/get_desa_list"); ?>/';
        $.ajax({ // ajax call starts
            type: 'POST',
            url: url, // JQuery loads serverside.php
            dataType: 'json', // Choosing a JSON datatype
            data: null,
            success: function(data) // Variable data contains the data we get from serverside
            { 
                var n = data.data.length;
                if (n != 0) {
                    $('#global-modal-label').text('DESA LIST');
                    $('#global-sel-id').html('');
                    $('#global-sel-id').append('<tbody>');
                    var html = "";
                    $.each(data.data, function(i,row){
                        html += '<tr>';
                        html += "<td>"+$.trim(row.desa)+"</td>";
                        html += "</tr>"; 
                    });
                    $('#global-sel-id').attr('modal','desa_list');
                    $('#global-sel-id').append(html);
                    $('#global-sel-id').append('</tbody>');
                    $('#global-modal').modal('show');
                    
                }else{
                    jAlert('List DESA Kosong!', 'Warning');
                }
            }
        }); 
    });

    $("#btn-kab").click(function() {
        showAllrow("global-sel-id");
        $('html').css('overflow-y','hidden');
        var url = '<?php echo site_url("landclear/get_kabupaten_list"); ?>/';
        $.ajax({ // ajax call starts
            type: 'POST',
            url: url, // JQuery loads serverside.php
            dataType: 'json', // Choosing a JSON datatype
            data: null,
            success: function(data) // Variable data contains the data we get from serverside
            { 
                var n = data.data.length;
                if (n != 0) {
                    $('#global-modal-label').text('KABUPATEN LIST');
                    $('#global-sel-id').html('');
                    $('#global-sel-id').append('<tbody>');
                    var html = "";
                    $.each(data.data, function(i,row){
                        html += '<tr>';
                        html += "<td>"+$.trim(row.kabupaten)+"</td>";
                        html += "</tr>"; 
                    });
                    $('#global-sel-id').attr('modal','kabupaten_list');
                    $('#global-sel-id').append(html);
                    $('#global-sel-id').append('</tbody>');
                    $('#global-modal').modal('show');
                    
                }else{
                    jAlert('List KABUPATEN Kosong!', 'Warning');
                }
            }
        }); 
    });

    $("#btn-kac").click(function() {
        showAllrow("global-sel-id");
        $('html').css('overflow-y','hidden');
        var url = '<?php echo site_url("landclear/get_kecamatan_list"); ?>/';
        $.ajax({ // ajax call starts
            type: 'POST',
            url: url, // JQuery loads serverside.php
            dataType: 'json', // Choosing a JSON datatype
            data: null,
            success: function(data) // Variable data contains the data we get from serverside
            { 
                var n = data.data.length;
                if (n != 0) {
                    $('#global-modal-label').text('KECAMATAN LIST');
                    $('#global-sel-id').html('');
                    $('#global-sel-id').append('<tbody>');
                    var html = "";
                    $.each(data.data, function(i,row){
                        html += '<tr>';
                        html += "<td>"+$.trim(row.kecamatan)+"</td>";
                        html += "</tr>"; 
                    });
                    $('#global-sel-id').attr('modal','kecamatan_list');
                    $('#global-sel-id').append(html);
                    $('#global-sel-id').append('</tbody>');
                    $('#global-modal').modal('show');
                    
                }else{
                    jAlert('List KECAMATAN Kosong!', 'Warning');
                }
            }
        }); 
    });

    $("#btn-prov").click(function() {
        showAllrow("global-sel-id");
        $('html').css('overflow-y','hidden');
        var url = '<?php echo site_url("landclear/get_provinsi_list"); ?>/';
        $.ajax({ // ajax call starts
            type: 'POST',
            url: url, // JQuery loads serverside.php
            dataType: 'json', // Choosing a JSON datatype
            data: null,
            success: function(data) // Variable data contains the data we get from serverside
            { 
                var n = data.data.length;
                if (n != 0) {
                    $('#global-modal-label').text('PROVINSI LIST');
                    $('#global-sel-id').html('');
                    $('#global-sel-id').append('<tbody>');
                    var html = "";
                    $.each(data.data, function(i,row){
                        html += '<tr>';
                        html += "<td>"+$.trim(row.provinsi)+"</td>";
                        html += "</tr>"; 
                    });
                    $('#global-sel-id').attr('modal','provinsi_list');
                    $('#global-sel-id').append(html);
                    $('#global-sel-id').append('</tbody>');
                    $('#global-modal').modal('show');
                    
                }else{
                    jAlert('List PROVINSI Kosong!', 'Warning');
                }
            }
        }); 
    });

    $("#btn-stat").click(function() {
        showAllrow("global-sel-id");
        $('html').css('overflow-y','hidden');
        var url = '<?php echo site_url("landclear/get_status_list"); ?>/';
        $.ajax({ // ajax call starts
            type: 'POST',
            url: url, // JQuery loads serverside.php
            dataType: 'json', // Choosing a JSON datatype
            data: null,
            success: function(data) // Variable data contains the data we get from serverside
            { 
                var n = data.data.length;
                if (n != 0) {
                    $('#global-modal-label').text('STATUS LIST');
                    $('#global-sel-id').html('');
                    $('#global-sel-id').append('<tbody>');
                    var html = "";
                    $.each(data.data, function(i,row){
                        html += '<tr>';
                        html += "<td>"+$.trim(row.status)+"</td>";
                        html += "</tr>"; 
                    });
                    $('#global-sel-id').attr('modal','status_list');
                    $('#global-sel-id').append(html);
                    $('#global-sel-id').append('</tbody>');
                    $('#global-modal').modal('show');
                    
                }else{
                    jAlert('List STATUS Kosong!', 'Warning');
                }
            }
        });
    });

    $("#btn-bavl").click(function() {
        showAllrow("global-sel-id");
        $('html').css('overflow-y','hidden');
        var url = '<?php echo site_url("landclear/get_bavl_list"); ?>/';
        $.ajax({ // ajax call starts
            type: 'POST',
            url: url, // JQuery loads serverside.php
            dataType: 'json', // Choosing a JSON datatype
            data: null,
            success: function(data) // Variable data contains the data we get from serverside
            { 
                var n = data.data.length;
                if (n != 0) {
                    $('#global-modal-label').text('BAVL LIST');
                    $('#global-sel-id').html('');
                    $('#global-sel-id').append('<tbody>');
                    var html = "";
                    $.each(data.data, function(i,row){
                        html += '<tr>';
                        html += "<td>"+$.trim(row.no_ba)+"</td>";
                        html += "</tr>"; 
                    });
                    $('#global-sel-id').attr('modal','bavl_list');
                    $('#global-sel-id').append(html);
                    $('#global-sel-id').append('</tbody>');
                    $('#global-modal').modal('show');
                    
                }else{
                    jAlert('List BAVL Kosong!', 'Warning');
                }
            }
        });
    });

    $("#btn-bapl").click(function() {
        showAllrow("global-sel-id");
        $('html').css('overflow-y','hidden');
        var url = '<?php echo site_url("landclear/get_bapl_list"); ?>/';
        $.ajax({ // ajax call starts
            type: 'POST',
            url: url, // JQuery loads serverside.php
            dataType: 'json', // Choosing a JSON datatype
            data: null,
            success: function(data) // Variable data contains the data we get from serverside
            { 
                var n = data.data.length;
                if (n != 0) {
                    $('#global-modal-label').text('BAPL LIST');
                    $('#global-sel-id').html('');
                    $('#global-sel-id').append('<tbody>');
                    var html = "";
                    $.each(data.data, function(i,row){
                        html += '<tr>';
                        html += "<td>"+$.trim(row.no_ba)+"</td>";
                        html += "</tr>"; 
                    });
                    $('#global-sel-id').attr('modal','bapl_list');
                    $('#global-sel-id').append(html);
                    $('#global-sel-id').append('</tbody>');
                    $('#global-modal').modal('show');
                    
                }else{
                    jAlert('List BAPL Kosong!', 'Warning');
                }
            }
        });
    });

    $("#btn-mou").click(function() {
        showAllrow("global-sel-id");
        $('html').css('overflow-y','hidden');
        var url = '<?php echo site_url("landclear/get_mou_list"); ?>/';
        $.ajax({ // ajax call starts
            type: 'POST',
            url: url, // JQuery loads serverside.php
            dataType: 'json', // Choosing a JSON datatype
            data: null,
            success: function(data) // Variable data contains the data we get from serverside
            { 
                var n = data.data.length;
                if (n != 0) {
                    $('#global-modal-label').text('MOU LIST');
                    $('#global-sel-id').html('');
                    $('#global-sel-id').append('<tbody>');
                    var html = "";
                    $.each(data.data, function(i,row){
                        html += '<tr>';
                        html += "<td>"+$.trim(row.no_ba)+"</td>";
                        html += "</tr>"; 
                    });
                    $('#global-sel-id').attr('modal','mou_list');
                    $('#global-sel-id').append(html);
                    $('#global-sel-id').append('</tbody>');
                    $('#global-modal').modal('show');
                    
                }else{
                    jAlert('List MOU Kosong!', 'Warning');
                }
            }
        });
    });

    $(document).on('click',"button[id^='btn-lk']" ,function() {
        showAllrow("global-sel-id");
        $('html').css('overflow-y','hidden');

        var k_pt = $('#input-site-id').val();
        if (k_pt.length == 0) {
            jAlert('Kode PT Kosong!','Warning');
            return false;
        }

        var url = '<?php echo site_url("landclear/get_lokasi_list"); ?>/';
        var param = $.param({ 'k_pt' :  k_pt});
        var index = $(this).attr('id').replace('btn-lk','');


        $.ajax({ // ajax call starts
            type : 'POST',
            url: url, // JQuery loads serverside.php
            dataType: 'json', // Choosing a JSON datatype
            data: param,
            success: function(data) // Variable data contains the data we get from serverside
            {   
                var n = data.data.length;
                if (n != 0) {
                    $('#global-modal-label').text('LOKASI LIST');
                    $('#global-sel-id').html('');
                    $('#global-sel-id').append('<tbody>');
                    var html = "";
                    $.each(data.data, function(i,row){
                        html += '<tr>';
                        html += "<td>"+$.trim(row.kode_identitas)+"</td><td>"+$.trim(row.kode_blok)+"</td>";
                        html += "</tr>"; 
                    });

                    $('#global-sel-id').attr('modal','lok_list'+index);
                    
                    $('#global-sel-id').append(html);
                    $('#global-sel-id').append('</tbody>');
                    $('#global-modal').modal('show');
                    
                }else{
                    jAlert('List LOKASI Kosong!', 'Warning');
                }
            }
        });
    });

    $(document).on('click',"button[id^='btn-veg']" ,function() {
        showAllrow("global-sel-id");
        $('html').css('overflow-y','hidden');

        var url = '<?php echo site_url("landclear/get_veg_list"); ?>/';
        var index = $(this).attr('id').replace('btn-veg','');
        var param = $.param({ 'index' :  index});

        $.ajax({ // ajax call starts
            type : 'POST',
            url: url, // JQuery loads serverside.php
            dataType: 'json', // Choosing a JSON datatype
            data: param,
            success: function(data) // Variable data contains the data we get from serverside
            {   
                var n = data.data.length;
                if (n != 0) {
                    $('#global-modal-label').text('VEGETASI LIST');
                    $('#global-sel-id').html('');
                    $('#global-sel-id').append('<tbody>');
                    var html = "";
                    $.each(data.data, function(i,row){
                        var result = "";
                        if (index == '1') {
                            result = $.trim(row.vgts_1);
                        }else if(index == '2'){
                            result = $.trim(row.vgts_2);
                        }else if(index == '3'){
                            result = $.trim(row.vgts_3);
                        }else{
                            result = $.trim(row.vgts_4);
                        }
                        html += '<tr>';
                        html += "<td>"+result+"</td>";
                        html += "</tr>"; 
                    });

                    $('#global-sel-id').attr('modal','veg_list'+index);
                    
                    $('#global-sel-id').append(html);
                    $('#global-sel-id').append('</tbody>');
                    $('#global-modal').modal('show');
                    
                }else{
                    jAlert('List VEGETASI Kosong!', 'Warning');
                }
            }
        });
    });

    $(document).on('click',"button[id^='btn-saksi']" ,function() {
        showAllrow("global-sel-id");
        $('html').css('overflow-y','hidden');

        var k_pt = $('#input-site-id').val();
        if (k_pt.length == 0) {
            jAlert('Kode PT Kosong!','Warning');
            return false;
        }

        var url = '<?php echo site_url("landclear/get_saksi_list"); ?>/';
        var index = $(this).attr('id').replace('btn-saksi','');
        var param = $.param({ 'k_pt' :  k_pt});

        $.ajax({ // ajax call starts
            type : 'POST',
            url: url, // JQuery loads serverside.php
            dataType: 'json', // Choosing a JSON datatype
            data: param,
            success: function(data) // Variable data contains the data we get from serverside
            {   
                var n = data.data.length;
                if (n != 0) {
                    $('#global-modal-label').text('SAKSI LIST');
                    $('#global-sel-id').html('');
                    $('#global-sel-id').append('<tbody>');
                    var html = "";
                    $.each(data.data, function(i,row){
                        var result = "";
                        html += '<tr>';
                        html += "<td>"+$.trim(row.no_ktp)+"</td><td>"+$.trim(row.nama)+"</td>";
                        html += "</tr>"; 
                    });

                    $('#global-sel-id').attr('modal','saksi_list'+index);
                    
                    $('#global-sel-id').append(html);
                    $('#global-sel-id').append('</tbody>');
                    $('#global-modal').modal('show');
                    
                }else{
                    jAlert('List SAKSI Kosong!', 'Warning');
                }
            }
        });
    });

    $(document).on('click',"button[id^='btn-waris']" ,function() {
        showAllrow("global-sel-id");
        $('html').css('overflow-y','hidden');

        var k_pt = $('#input-site-id').val();
        if (k_pt.length == 0) {
            jAlert('Kode PT Kosong!','Warning');
            return false;
        }

        var url = '<?php echo site_url("landclear/get_waris_list"); ?>/';
        var index = $(this).attr('id').replace('btn-waris','');
        var param = $.param({ 'k_pt' :  k_pt});

        $.ajax({ // ajax call starts
            type : 'POST',
            url: url, // JQuery loads serverside.php
            dataType: 'json', // Choosing a JSON datatype
            data: param,
            success: function(data) // Variable data contains the data we get from serverside
            {   
                var n = data.data.length;
                if (n != 0) {
                    $('#global-modal-label').text('WARIS LIST');
                    $('#global-sel-id').html('');
                    $('#global-sel-id').append('<tbody>');
                    var html = "";
                    $.each(data.data, function(i,row){
                        var result = "";
                        html += '<tr>';
                        html += "<td>"+$.trim(row.no_ktp)+"</td><td>"+$.trim(row.nama)+"</td>";
                        html += "</tr>"; 
                    });

                    $('#global-sel-id').attr('modal','waris_list'+index);
                    
                    $('#global-sel-id').append(html);
                    $('#global-sel-id').append('</tbody>');
                    $('#global-modal').modal('show');
                    
                }else{
                    jAlert('List WARIS Kosong!', 'Warning');
                }
            }
        });
    });

    $(document).on('click',"button[id^='btn-id']" ,function() {
        showAllrow("global-sel-id");
        $('html').css('overflow-y','hidden');

        var k_pt = $('#input-site-id').val();
        if (k_pt.length == 0) {
            jAlert('Kode PT Kosong!','Warning');
            return false;
        }

        var url = '<?php echo site_url("landclear/get_id_list"); ?>/';
        var index = $(this).attr('id').replace('btn-id','');
        var param = $.param({ 'k_pt' :  k_pt});

        $.ajax({ // ajax call starts
            type : 'POST',
            url: url, // JQuery loads serverside.php
            dataType: 'json', // Choosing a JSON datatype
            data: param,
            success: function(data) // Variable data contains the data we get from serverside
            {   
                var n = data.data.length;
                if (n != 0) {
                    $('#global-modal-label').text('ID LIST');
                    $('#global-sel-id').html('');
                    $('#global-sel-id').append('<tbody>');
                    var html = "";
                    $.each(data.data, function(i,row){
                        var result = "";
                        html += '<tr>';
                        html += "<td>"+$.trim(row.no_ktp)+"</td><td>"+$.trim(row.nama)+"</td>";
                        html += "</tr>"; 
                    });

                    $('#global-sel-id').attr('modal','id_list'+index);
                    
                    $('#global-sel-id').append(html);
                    $('#global-sel-id').append('</tbody>');
                    $('#global-modal').modal('show');
                    
                }else{
                    jAlert('List ID Kosong!', 'Warning');
                }
            }
        });
    });

    $(document).on('click',"button[id^='btn-kuasa']" ,function() {
        showAllrow("global-sel-id");
        $('html').css('overflow-y','hidden');

        var k_pt = $('#input-site-id').val();
        if (k_pt.length == 0) {
            jAlert('Kode PT Kosong!','Warning');
            return false;
        }

        var url = '<?php echo site_url("landclear/get_kuasa_list"); ?>/';
        var index = $(this).attr('id').replace('btn-kuasa','');
        var param = $.param({ 'k_pt' :  k_pt});
        $.ajax({ // ajax call starts
            type : 'POST',
            url: url, // JQuery loads serverside.php
            dataType: 'json', // Choosing a JSON datatype
            data: param,
            success: function(data) // Variable data contains the data we get from serverside
            {   
                var n = data.data.length;
                if (n != 0) {
                    $('#global-modal-label').text('KUASA LIST');
                    $('#global-sel-id').html('');
                    $('#global-sel-id').append('<tbody>');
                    var html = "";
                    $.each(data.data, function(i,row){
                        var result = "";
                        html += '<tr>';
                        html += "<td>"+$.trim(row.no_ktp)+"</td><td>"+$.trim(row.nama)+"</td>";
                        html += "</tr>"; 
                    });

                    $('#global-sel-id').attr('modal','kuasa_list'+index);
                    
                    $('#global-sel-id').append(html);
                    $('#global-sel-id').append('</tbody>');
                    $('#global-modal').modal('show');
                    
                }else{
                    jAlert('List KUASA Kosong!', 'Warning');
                }
            }
        });
    });

    
    $(document).on('click',"button[id^='btn-batas']" ,function() {
        showAllrow("global-sel-id");
        $('html').css('overflow-y','hidden');
        
        var k_pt = $('#input-site-id').val();
        var ktp = $('#ktp_id').val();
        if (k_pt.length == 0 || ktp.length == 0 ) {
            jAlert('Kode PT atau KTP Kosong!','Warning');
            return false;
        }

        var url = '<?php echo site_url("landclear/get_batas_list"); ?>/';
        var index = $(this).attr('id').replace('btn-batas','');
        var param = $.param({ 'k_pt' :  k_pt, 'ktp' : ktp, 'batas': index});
        $.ajax({ // ajax call starts
            type : 'POST',
            url: url, // JQuery loads serverside.php
            dataType: 'json', // Choosing a JSON datatype
            data: param,
            success: function(data) // Variable data contains the data we get from serverside
            {   
                var n = data.data.length;
                if (n != 0) {
                    $('#global-modal-label').text('BATAS LIST');
                    $('#global-sel-id').html('');
                    $('#global-sel-id').append('<tbody>');
                    var html = "";
                    $.each(data.data, function(i,row){
                        var result = "";
                        if (index == '1') {
                            result = $.trim(row.sbl_utara);
                        };

                        if (index == '2') {
                            result = $.trim(row.sbl_selatan);
                        };

                        if (index == '3') {
                            result = $.trim(row.sbl_timur);
                        };

                        if (index == '4') {
                            result = $.trim(row.sbl_barat);
                        };

                        html += '<tr>';
                        html += "<td>"+result+"</td>";
                        html += "</tr>"; 
                    });

                    $('#global-sel-id').attr('modal','batas_list'+index);
                    
                    $('#global-sel-id').append(html);
                    $('#global-sel-id').append('</tbody>');
                    $('#global-modal').modal('show');
                    
                }else{
                    jAlert('List BATAS Kosong!', 'Warning');
                }
            }
        });
    });
    //END


    $(document).on('click', '#global-sel-id tr' ,function() {
        var row = $(this).find('td').map(function() {
           return $(this).text();
        }).get();
        var modal = $('#global-sel-id').attr('modal');
        
        if (modal == 'site_list') {
            if (typeof row[3] !== "undefined") {
                $('#input-site-id').val($.trim(row[0]));
                get_site_name('<?php echo site_url("accounting/get_accounting_pt_name"); ?>',$.trim(row[0]),$.trim(row[1]));
                $('#global-modal').modal('hide');
            }
        }else if (modal == 'ktp_list') {
            if (typeof row[0] !== "undefined") {
                $('#ktp_id').val($.trim(row[0]));
                $('#ktp_name').val($.trim(row[1]));
                $('#tempat_id').val($.trim(row[2]));
                $('#lahir_id').val($.trim(row[3]));
                $('#umur_id').val($.trim(row[4]));
                $('#jobs_id').val($.trim(row[5]));
                $('#nikah_id').val($.trim(row[6]));
                $('#telp_id').val($.trim(row[7]));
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
    
     $(document).on('click',"button[id^='cetak-lahan']",function(){
        var index = $(this).closest("tr").attr('index');
        var kode = $("#kode_id"+index).val();
        var kode_pt = $("#input-site-id").val();
        if ($("#o_jual1").is(':checked')){
            var status_jual="1";
        }else if ($("#o_jual2").is(':checked')){
            var status_jual="2";
        }else if ($("#o_jual3").is(':checked')){
            var status_jual="3";
        }
        if ($("#o_status1").is(':checked')){
            var status_doc="1";
        }else if ($("#o_status2").is(':checked')){
            var status_doc="2";
        }
        var no_persil = $("#persil_id").val();
        if (typeof kode_pt === "undefined" || kode_pt.length == 0) {
             jAlert('Site belum diisi!','warning');
            return false;
        }
        if (typeof no_persil === "undefined" || no_persil.length == 0) {
             jAlert('No Persil belum diisi!','warning');
            return false;
        }
        var url = "<?php echo site_url('landclear/cetak_lahan');?>/"+kode_pt+"/"+no_persil+"/"+kode+"/"+status_jual+"/"+status_doc;
        window.open(url);
    });
//end//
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
    $('input[id^="luas_"],input[id^="harga_"],input[id^="total_"],#t_nilai_tanah,#t_inti,#ha_inti,#ha_plasma,#p_plasma,#p_inti').autoNumeric('init', {aSep: '.', aDec: ','});   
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

function add_row(){
    var len = $('#tbl-input-trans tr:last').closest('tr').attr('index');
    var i = parseInt(len) + 1;
    var jum = parseInt(i)+1;

    var data = ['-','','1','1'];
    append_table(i,data);
    $('#c_row').val(jum);
    $('#jml').html('Jumlah Baris :'+jum);
}

function reset_data(){
    $('#tbl-input-trans').html("");
    var data = ['-','','1','1'];
    append_table(0,data);
    $('#c_row').val('1');
    $('#jml').html('Jumlah Baris :'+1);
}

function append_table(index,data){
    var chk_id = 'chk-box'+index;
    var sync_id = "btn-lhnsync"+index;
    var icon1 = "sync"+index;
    var icon2 = "de-sync"+index;

    var chk1 = "checked";
    var chk2 = "";

    var flag_id = 'flag'+index;

    if (data[2]== '2') {
        chk1 = "";
        chk2 = "checked";
    };

    $('#tbl-input-trans').append('<tr index="'+index+'">'
                                +'<td class="bottom">'
                                    +'<input id="'+chk_id+'" type="checkbox"/>'
                                    +'<div id="'+flag_id+'" value="'+data[3]+'" class="flag"></div>'
                                +'</td>'
                                +'<td class="bottom">' 
                                    +'<button id="'+sync_id+'" type="button" class="btn btn-sync btn-sm">'
                                        +'<p id="'+icon1+'" class="fa  fa-rotate-right" style="margin:0 0 0px;"></p>'
                                        +'<p id="'+icon2+'" class="fa  fa-refresh" style="margin:0 0 0px;display:none;"></p>'
                                    +'</button>'
                                +'</td>'
                                +'<td>'
                                    +'<div class="input-group custom-search-form">'
                                        +'<input class="main form-control field-container width-120" id="kode_id'+index+'" name="kode[]" value="'+data[0]+'" readonly="readonly">'
                                        +'<span class="input-group-btn">'
                                            +'<button id="btn-kode'+index+'" class="btn btn-default" type="button">'
                                                +'<i class="fa fa-chevron-down"></i>'
                                            +'</button>'
                                        +'</span>'
                                    +'</div>'
                                    +'<input id="last_id'+index+'" name="last-data[]" class="last form-control" value="'+data[0]+'" style="display:none;">'
                                +'</td>'
                                +'<td><input id="ket_id'+index+'" name="nama[]" value="'+data[1]+'" class="form-control" style="width:700px;" readonly="readonly"></td>'
                                +'<td>'
                                    +'<div class="form-group radio-group" style="position:relative;">'
                                        +'<label class="radio-inline">'
                                            +'<input type="radio" name="form_sdh'+index+'[]" id="form_sdha'+index+'" value="1" '+chk1+'>BELUM'
                                        +'</label>'
                                        +'<label class="radio-inline">'
                                            +'<input type="radio" name="form_sdh'+index+'[]" id="form_sdhb'+index+'" value="2" '+chk2+'>SUDAH'
                                        +'</label>'
                                    +'</div>'
                                +'</td>'
                                +'<td>'
                                    +'<button id="cetak-lahan'+index+'" type="button" class="btn btn-primary btn-sm">CETAK</button>'
                                +'</td>'
                            +'</tr>');
}

</script>

<h1 class="page-header">Check List Form Pembebasan</h1>
<h5><a href="<?php echo site_url('landclearing');?>">Land Clearing</a> / Check List Form Pembebasan</h5>
<div class="panel panel-default">
    <div class="panel-heading header-container">
        <div class="row">
            <div class="col-sm-12 col-md-12 col-lg-12 col-xs-12">
                <div class="form-inline">
                    <center>
                        <label style="font-size:24px;" class="header-label">Check List Form Pembebasan</label>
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
        <form role="form" action="<?php echo site_url('landclear/proses_pembebasan'); ?>"  method="POST" class="form-submit" name="" sync="sync">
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
                    <div class="col-sm-6 col-md-6 col-lg-6 col-xs-6">
                        <div class="pembungkus">
                            <div class="row">
                                <div class="col-sm-12 col-md-12 col-lg-12 col-xs-12">
                                    <div class="form-inline pembungkus-lokasi" style="float:left;">
                                        <label>Status Form &nbsp;&nbsp;&nbsp;&nbsp;: </label>
                                        <div class="form-group">
                                        <?php
                                        $status1 = 'checked';
                                        $status2 = ''; 
                                        if (isset($status)){
                                            if ($status == 2) {
                                                $status1 = '';
                                                $status2 = 'checked';
                                            }
                                        }
                                        ?>
                                            <label class="radio-inline">
                                                <input type="radio" name="o_status" id="o_status1" value="1" <?php echo $status1; ?>>LAMA
                                            </label>
                                            <label class="radio-inline">
                                                <input type="radio" name="o_status" id="o_status2" value="2" <?php echo $status2; ?>>BARU
                                            </label>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="separator">&nbsp;</div>
                        <div class="separator">&nbsp;</div>
                    </div>
                    <!--RIGHT LEFT COL-->
                    <div class="col-sm-6 col-md-12 col-lg-6 col-xs-6">
                        <div class="pembungkus">
                            <div class="row">
                                <div class="col-sm-12 col-md-12 col-lg-12 col-xs-12">
                                    <div class="form-inline pembungkus-lokasi" style="float:left;">
                                        <label>Status Jual &nbsp;&nbsp;&nbsp;&nbsp;: </label>
                                        <div class="form-group">
                                        <?php
                                        $jual1 = 'checked';
                                        $jual2 = '';
                                        $jual3 = '';  
                                        if (isset($status_jual)){
                                            if ($status_jual == 2) {
                                                $jual1 = '';
                                                $jual2 = 'checked';
                                                $jual3 = '';  
                                            }else if($status_jual == 3){
                                                $jual1 = '';
                                                $jual2 = '';
                                                $jual3 = 'checked'; 
                                            }

                                        }
                                        ?>
                                            <label class="radio-inline">
                                                <input type="radio" name="o_jual" id="o_jual1" value="1" <?php echo $jual1; ?>>INTI PLASMA
                                            </label>
                                            <label class="radio-inline">
                                                <input type="radio" name="o_jual" id="o_jual2" value="2" <?php echo $jual2; ?>>INTI 100%
                                            </label>
                                            <label class="radio-inline">
                                                <input type="radio" name="o_jual" id="o_jual3" value="3" <?php echo $jual3; ?>>PLASMA ke INTI
                                            </label>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="separator">&nbsp;</div>
                        <div class="separator">&nbsp;</div>
                    </div>
                    <!-- MID COL-->
                    <div class="col-sm-8 col-md-8 col-lg-8 col-xs-8">   
                        <div class="row">
                            <div class="col-sm-3 col-md-4 col-lg-2 col-xs-4">
                                <div class="form-group">
                                    <label>PT/SITE</label>
                                    <div class="input-group custom-search-form">
                                        <input class="form-control" id="input-site-id" name="input-site-id" readonly="readonly" value="<?php if(isset($k_pt)){ echo $k_pt; }else{ echo ''; }?>" >
                                        <span class="input-group-btn">
                                            <button id="btn-site" class="btn btn-default" type="button" <?php echo $disabled; ?>>
                                                <i class="fa fa-chevron-down"></i>
                                            </button>
                                        </span>
                                    </div>
                                </div>
                            </div>
                            <div class="col-sm-6 col-md-8 col-lg-10 col-xs-8">
                                <label>&nbsp;</label>
                                <div class="form-group">
                                    <input class="form-control" readonly="readonly" id="input-site-name"  value="<?php if(isset($site['nama_pt'])){ echo $site_fullname." - ".$site['nama_pt']; } ?>">
                                </div>
                            </div>
                        </div>
                        <div class="separator">&nbsp;</div>
                        <div class="row">
                            <div class="col-sm-3 col-md-4 col-lg-2 col-xs-4">
                                <div class="form-group">
                                    <label>NO. ID/KTP</label>
                                    <div class="input-group custom-search-form">
                                        <input class="form-control" id="ktp_id" name="ktp_id" value="<?php if(isset($ktp)){ echo $ktp; }else{ echo ''; }?>" readonly="readonly">
                                        <span class="input-group-btn">
                                            <button id="btn-ktp" class="btn btn-default" type="button" <?php echo $disabled; ?>>
                                                <i class="fa fa-chevron-down"></i>
                                            </button>
                                        </span>
                                    </div>
                                </div>
                            </div>

                            <div class="col-sm-6 col-md-8 col-lg-10 col-xs-8">
                                <label>&nbsp;</label>
                                <div class="form-group">
                                    <input class="form-control n_need" readonly="readonly" id="ktp_name" value="<?php if(isset($n_ktp)){ echo $n_ktp; }else{ echo ''; } ?>">
                                </div>
                            </div>
                            
                        </div>
                        <div class="separator">&nbsp;</div>
                        <div class="row">
                            <div class="col-sm-4 col-md-4 col-lg-4 col-xs-4">
                                <label>NO. Persil</label>
                                <div class="form-group">
                                    <input class="form-control" id="persil_id" name="persil_id" <?php echo $disabled; ?> value="<?php if(isset($k_persil)){ echo $k_persil; }else{ echo ''; }?>">
                                </div>
                            </div>
                            <div class="col-sm-4 col-md-4 col-lg-4 col-xs-4">
                                <div class="form-group">
                                    <label>Lokasi</label>
                                    <div class="input-group custom-search-form">
                                        <input class="form-control n_need" id="lokasi_id" name="lokasi_id" value="<?php if(isset($k_lokasi)){ echo $k_lokasi; }?>" readonly="readonly">
                                        <span class="input-group-btn">
                                            <button id="btn-lokasi" class="btn btn-default" type="button" <?php echo $disabled; ?>>
                                                <i class="fa fa-chevron-down"></i>
                                            </button>
                                        </span>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="col-sm-4 col-md-4 col-lg-4 col-xs-4">
                                <div class="form-group">
                                    <label>Tanggal</label>
                                    <div class="input-group custom-search-form">
                                        <input class="form-control datetime" id="tgl_pernyataan" name="tgl_pernyataan" <?php echo $disabled; ?> value="<?php if(isset($t_pernyataan)){ echo $t_pernyataan; }else{ echo date("d/m/Y"); }?>">
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="separator">&nbsp;</div>
                        <div class="row">
                            <div class="col-sm-4 col-md-4 col-lg-4 col-xs-4">
                                <div class="form-group">
                                    <label>Nama File PERSIL</label>
                                    <div class="input-group custom-search-form">
                                        <input class="form-control n_need" id="file_id" name="file_id">
                                        <span class="input-group-btn">
                                            <button id="btn-ktp" class="btn btn-default" type="button">
                                                <i class="fa fa-folder-open"></i>
                                            </button>
                                        </span>
                                    </div>
                                </div>
                            </div>
                            <div class="col-sm-4 col-md-4 col-lg-4 col-xs-4">
                                <label>No Brankas</label>
                                <div class="form-group">
                                    <input class="form-control n_need" id="nomer_brankas" name="nomer_brankas" <?php echo $disabled; ?> value="<?php if(isset($nomer_brankas)){ echo $nomer_brankas; }else{ echo ''; }?>">
                                </div>
                            </div>
                        </div>
                    </div>

                    <input type="hidden" name="o_bayar" id="o_bayar" value="<?php if(isset($s_bayar)){ echo $s_bayar; }else{ echo '1'; }?>"   >
                    <div class="col-sm-6 col-md-6 col-lg-4 col-xs-6">
                        <div class="row" style="padding-left:10px;">
                            <div id="img-1">
                                <input <?php echo $disabled; ?> type='file' id="imgInp1" class="detail n_need" name='imgInp1' style="display:none;" queue="1"/>
                                <input class="n_need" type="hidden" name="imageBio1" id="imageBio1" value="<?php  if(isset($foto1)){ echo $foto1;}?>">
                                <input class="n_need" type="hidden" id="urlnoPic1" value="<?php echo base_url();?>img/nopic.png">
                                <img id="blah1"  onclick="document.getElementById('imgInp1').click();" src="<?php echo $srcFoto1;?>" alt="your image" style="width:400px;height:220px;cursor:pointer;"/>
                            </div>
                            <div id="img-2" style="display:none;">
                                <input <?php echo $disabled; ?> type='file' id="imgInp2" class="detail n_need" name='imgInp2' style="display:none;" queue="2"/>
                                <input class="n_need" type="hidden" name="imageBio2" id="imageBio2" value="<?php  if(isset($foto2)){ echo $foto2;}?>">
                                <input class="n_need" type="hidden" id="urlnoPic2" value="<?php echo base_url();?>img/nopic.png">
                                <img id="blah2"  onclick="document.getElementById('imgInp2').click();" src="<?php echo $srcFoto2;?>" alt="your image" style="width:400px;height:220px;cursor:pointer;"/>
                            </div>
                            <div id="img-3" style="display:none;">
                                <input <?php echo $disabled; ?> type='file' id="imgInp3" class="detail n_need" name='imgInp3' style="display:none;" queue="3"/>
                                <input class="n_need" type="hidden" name="imageBio3" id="imageBio3" value="<?php  if(isset($foto3)){ echo $foto3;}?>">
                                <input class="n_need" type="hidden" id="urlnoPic3" value="<?php echo base_url();?>img/nopic.png">
                                <img id="blah3"  onclick="document.getElementById('imgInp3').click();" src="<?php echo $srcFoto3;?>" alt="your image" style="width:400px;height:220px;cursor:pointer;"/>
                            </div>
                            <div id="img-4" style="display:none;">
                                <input <?php echo $disabled; ?> type='file' id="imgInp4" class="detail n_need" name='imgInp4' style="display:none;" queue="4"/>
                                <input class="n_need" type="hidden" name="imageBio4" id="imageBio4" value="<?php  if(isset($foto4)){ echo $foto4;}?>">
                                <input class="n_need" type="hidden" id="urlnoPic4" value="<?php echo base_url();?>img/nopic.png">
                                <img id="blah4"  onclick="document.getElementById('imgInp4').click();" src="<?php echo $srcFoto4;?>" alt="your image" style="width:400px;height:220px;cursor:pointer;"/>
                            </div>
                            <div id="img-5" style="display:none;">
                                <input <?php echo $disabled; ?> type='file' id="imgInp5" class="detail n_need" name='imgInp5' style="display:none;" queue="5"/>
                                <input class="n_need" type="hidden" name="imageBio5" id="imageBio5" value="<?php  if(isset($foto5)){ echo $foto5;}?>">
                                <input class="n_need" type="hidden" id="urlnoPic5" value="<?php echo base_url();?>img/nopic.png">
                                <img id="blah5"  onclick="document.getElementById('imgInp5').click();" src="<?php echo $srcFoto5;?>" alt="your image" style="width:660px;height:220px;cursor:pointer;"/>
                            </div>
                        </div>
                        <div class="separator">&nbsp;</div>
                        <div class="row" style="padding-left:10px;">
                            <button <?php echo $disabled; ?> id="foto1" type="button"  queue='1' class="btn btn-primary detail">1</button>&nbsp;
                            <button <?php echo $disabled; ?> id="foto2" type="button"  queue='2' class="btn btn-primary detail">2</button>&nbsp;
                            <button <?php echo $disabled; ?> id="foto3" type="button"  queue='3' class="btn btn-primary detail">3</button>&nbsp;
                            <button <?php echo $disabled; ?> id="foto4" type="button"  queue='4' class="btn btn-primary detail">4</button>&nbsp;
                            <button <?php echo $disabled; ?> id="foto5" type="button"  queue='5' class="btn btn-primary detail">Peta</button>

                        </div>
                    </div>
                </div>
                <!--BTM LEFT COL-->
                <div class="col-sm-12 col-md-12 col-lg-12 col-xs-12">
                    <div class="separator">&nbsp;</div>
                    <div class="separator">&nbsp;</div>
                    <div class="pembungkus">
                        <div class="row">
                            <div class="col-sm-12 col-md-12 col-lg-12 col-xs-12">
                                <div class="pembungkus">
                                    <div class="row">
                                        <div class="col-sm-12 col-md-12 col-lg-12 col-xs-12" >
                                            <div class="form-inline pembungkus-lokasi" style="float:left;">
                                                <label></label>
                                                <div class="form-group">
                                                <?php
                                                $bayar = 'BELUM';
                                         
                                                if (isset($s_bayar)){
                                                    if ($s_bayar == 2) {
                                                        $bayar = 'SUDAH';
                                                    }else{
                                                        $bayar = 'BELUM';
                                                    }
                                                }
                                                ?>
                                                    <label >
                                                        Status Bayar &nbsp;&nbsp;&nbsp;&nbsp;: &nbsp;&nbsp; <?php echo $bayar; ?>
                                                    </label>
                                                    
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="separator">&nbsp;</div>
                        <div class="separator">&nbsp;</div>
                        <div class="row">
                            <div class="col-sm-6 col-md-6 col-lg-6 col-xs-6">
                                <label>TEMPAT LAHIR</label>
                                <div class="form-group">
                                    <input class="form-control" readonly="readonly" id="tempat_id" name="tempat_id" value="<?php if(isset($tp_lahir)){ echo $tp_lahir; }else{ echo ''; }?>">
                                </div>
                            </div>
                            <div class="col-sm-2 col-md-3 col-lg-2 col-xs-4">
                                <label>TGL. LAHIR</label>
                                <div class="form-group">
                                    <input class="form-control datetime" readonly="readonly" id="lahir_id" name="lahir_id" value="<?php if(isset($t_lahir)){ echo $t_lahir; }else{ echo date("d/m/Y"); }?>">
                                </div>
                            </div>
                            <div class="col-sm-1 col-md-2 col-lg-1 col-xs-2">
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
                            <div class="col-sm-6 col-md-6 col-lg-6 col-xs-8">
                                <label>PEKERJAAN</label>
                                <div class="form-group">
                                    <input class="form-control" readonly="readonly" id="jobs_id" name="jobs_id" value="<?php if(isset($pekerjaan)){ echo $pekerjaan; }?>">
                                </div>
                            </div>
                            <div class="col-sm-2 col-md-3 col-lg-2 col-xs-4">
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
                                    <input class="form-control" readonly="readonly" id="alamat_id1" name="alamat_id1" value="<?php if(isset($alamat_1)){ echo $alamat_1; }?>">
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-sm-8 col-md-8 col-lg-8 col-xs-8">
                                <div class="form-group">
                                    <input class="form-control" readonly="readonly" id="alamat_id2" name="alamat_id2" value="<?php if(isset($alamat_2)){ echo $alamat_2; }?>">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="row">&nbsp;</div>
            <div class="col-sm-12 col-md-12 col-lg-12 col-xs-12" style="margin-top:20px;">
                <div class="row" id="table-row">
                    <table id="table-fixed" class="table table-bordered table-hover"  style="margin-bottom:-5px;">
                        <thead>
                            <tr>
                                <th style="width:10px;">
                                    <input type="checkbox" id="check-all"/>
                                </th>
                                <th></th>
                                <th>Kode</th>
                                <th>Keterangan</th>
                                <th>Form</th>
                                <th></th>
                            </tr>
                        </thead>
                        <tbody id="tbl-input-trans">
                            <?php if (isset($c_detail) && $c_detail > 0) { ?>
                            <?php foreach ($detail as $key => $value) {?>
                            <?php
                                $chk1 = "checked"; 
                                $chk2 = ""; 
                                if ($value->status == '2'){
                                    $chk1 = ""; 
                                    $chk2 = "checked"; 
                                }

                                $flag = $value->flag;
                                $f1 = "";
                                $f2 = "display:none;";
                                $c = 'style="background-color:#CC0000"';
                                if ($flag == '2') {
                                    $c = 'style="background-color:#009900"';
                                    $f1 = "display:none";
                                    $f2 = "";
                                } 
                            ?>
                            <tr index="<?php echo $key; ?>">
                                <td class="bottom">
                                    <input id="chk-box<?php echo $key; ?>" type="checkbox"/>
                                    <div id="flag<?php echo $key; ?>" value="<?php echo $value->flag; ?>" class="flag"></div>
                                </td>
                                <td class="bottom"> 
                                    <button <?php echo $disabled; ?> id="btn-lhnsync<?php echo $key; ?>" type="button" class="btn btn-sync btn-sm" <?php echo $c; ?>>
                                        <p id="sync<?php echo $key; ?>" class="fa  fa-rotate-right" style="margin:0 0 0px;<?php echo $f1; ?>"></p>
                                        <p id="de-sync<?php echo $key; ?>" class="fa  fa-refresh" style="margin:0 0 0px;<?php echo $f2; ?>" ></p>
                                    </button>
                                </td>
                                <td>
                                    <div class="input-group custom-search-form">
                                        <input class="main form-control field-container width-120" id="kode_id<?php echo $key; ?>" name="kode[]" readonly="readonly" value="<?php echo $value->kode_check_list; ?>">
                                        <span class="input-group-btn">
                                            <button id="btn-kode<?php echo $key; ?>" class="btn btn-default" type="button" <?php echo $disabled; ?>>
                                                <i class="fa fa-chevron-down"></i>
                                            </button>
                                        </span>
                                    </div>
                                    <input id="last_id<?php echo $key; ?>" name="last-data[]" class="last form-control" value="<?php echo $value->kode_check_list; ?>" style="display:none;">
                                </td>
                                <td><input id="ket_id<?php echo $key; ?>" name="nama[]" value="<?php echo $value->keterangan_check_list; ?>" class="form-control" style="width:700px;" readonly="readonly"></td>
                                <td>
                                    <div class="form-group radio-group" style="position:relative;">
                                        <label class="radio-inline">
                                            <input <?php echo $disabled; ?> type="radio" name="form_sdh<?php echo $key; ?>[]" id="form_sdha<?php echo $key; ?>" value="1" <?php echo $chk1; ?>>BELUM
                                        </label>
                                        <label class="radio-inline">
                                            <input <?php echo $disabled; ?> type="radio" name="form_sdh<?php echo $key; ?>[]" id="form_sdhb<?php echo $key; ?>" value="2" <?php echo $chk2; ?>>SUDAH
                                        </label>
                                    </div>
                                 </td>
                                <td>
                                    <button id="cetak-lahan<?php echo $key; ?>" type="button" class="btn btn-primary btn-sm">CETAK</button>
                                </td>
                            </tr>
                            <?php } ?>
                            <?php }else{ ?>
                            <tr index="0">
                                <td class="bottom">
                                    <input id="chk-box0" type="checkbox"/>
                                    <div id="flag0" value="1" class="flag"></div>
                                </td>
                                <td class="bottom"> 
                                    <button id="btn-lhnsync0" type="button" class="btn btn-sync btn-sm">
                                        <p id="sync0" class="fa  fa-rotate-right" style="margin:0 0 0px;"></p>
                                        <p id="de-sync0" class="fa  fa-refresh" style="margin:0 0 0px;display:none;" ></p>
                                    </button>
                                </td>
                                <td>
                                    <div class="input-group custom-search-form">
                                        <input class="main form-control field-container width-120" id="kode_id0" name="kode[]" readonly="readonly" value="-">
                                        <span class="input-group-btn">
                                            <button id="btn-kode0" class="btn btn-default" type="button">
                                                <i class="fa fa-chevron-down"></i>
                                            </button>
                                        </span>
                                    </div>
                                    <input id="last_id0" name="last-data[]" class="last form-control" value="-" style="display:none;">
                                </td>
                                <td><input id="ket_id0" name="nama[]" value="-" class="form-control" style="width:700px;" readonly="readonly"></td>
                                <td>
                                    <div class="form-group radio-group" style="position:relative;">
                                        <label class="radio-inline">
                                            <input type="radio" name="form_sdh0[]" id="form_sdha0" value="1" checked>BELUM
                                        </label>
                                        <label class="radio-inline">
                                            <input type="radio" name="form_sdh0[]" id="form_sdhb0" value="2">SUDAH
                                        </label>
                                    </div>
                                 </td>
                                <td>
                                    <button id="cetak-lahan0" type="button" class="btn btn-primary btn-sm">CETAK</button>
                                </td>
                            </tr>
                            <?php } ?>
                        </tbody>
                    </table>
                </div>
            </div>
            <div class="row">
                <div class="col-sm-12 col-md-12 col-lg-12 col-xs-12">
                    <p id="jml">Jumlah Baris : <?php if (isset($c_detail) && $c_detail > 0) { echo $c_detail; } else { echo '1'; } ?></p>
                </div>
            </div>
            <div class="row">
                <div class="col-sm-5 col-md-4 col-lg-5 col-xs-5">
                    <button id="btn-add-row" <?php echo $disabled; ?> type="button" class="btn btn-primary btn-sm" data-toggle="tooltip" data-placement="top" title="Tambah Baris">
                        <p class="fa fa-plus" style="margin:0 0 0px;"></p>
                    </button>
                    <button id='cetak-action1' tipe="1" url="<?php echo site_url("landclear/cetak_detail_lahan"); ?>/" type="button" class="btn btn-primary btn-sm" data-toggle="tooltip" data-placement="top" title="Cetak Ke Layar Transaksi Check List">
                        <p class="fa fa-file-text" style="margin:0 0 0px;"></p>
                    </button>
                    <button id="btn-delete" <?php echo $disabled; ?> type="button" class="btn btn-danger btn-sm" data-toggle="tooltip" data-placement="top" title="Hapus transaksi">
                        <p class="fa fa-trash-o" style="margin:0 0 0px;"></p>
                    </button>
                    <button id="btn-simpan-lahan" <?php echo $disabled; ?> type="button" class="btn btn-primary btn-sm" data-toggle="tooltip" data-placement="top" title="Simpan Semua" act="grl">
                        <p class="fa fa-save" style="margin:0 0 0px;"></p>
                    </button>
                </div>
                <div class="col-sm-4 col-md-3 col-lg-4 col-xs-4">
                    <button id="btn-entry" type="button" class="btn btn-danger btn-sm" style="background-color:#dd4b39;">ENTRY DATA LAHAN</button>
                </div>
                <div class="col-sm-3 col-md-5 col-lg-3 col-xs-3">
                    <button id='cetak-action2' tipe="2" url="<?php echo site_url("landclear/cetak_detail_lahan"); ?>/" type="button" class="btn btn-primary btn-sm" data-toggle="tooltip" data-placement="top" title="Cetak Ke Layar No Persil tidak ada detail">
                        <p class="fa fa-file-text" style="margin:0 0 0px;"></p>
                    </button>
                    <button id='cetak-action3' tipe="3" url="<?php echo site_url("landclear/cetak_detail_lahan"); ?>/" type="button" class="btn btn-primary btn-sm" data-toggle="tooltip" data-placement="top" title="Cetak Ke Layar Transaksi Pembebasan lahan belum disimpan">
                        <p class="fa fa-file-text" style="margin:0 0 0px;"></p>
                    </button>
                    <button id="btn-hapus-trans" <?php echo $disabled; ?> type="button" class="btn btn-danger btn-sm" style="background-color:#dd4b39;">Hapus Detail </button>
                    <button id="btn-batal-trans" type="button" class="btn btn-warning btn-sm" style="background-color:#C26304;">Batal Simpan</button>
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
<div class="modal fade" id="form-modal" tabindex="-1" data-focus-on="input:first" style="display: none;">
    <div class="modal-dialog form-dialog">
        <div class="modal-content form-content">
            <div class="modal-header">        
                <div class="row">
                    <div class="col-sm-12 col-md-12 col-lg-12 col-xs-12">
                        <div class="form-inline">
                            <label style="font-size:18px;font-weight:normal;">Data Lahan</label>
                            <div class="form-group">
                                <div id="modal-key" class="col-sm-2 col-md-2 col-lg-2 col-xs-2" <?php if (isset($m_flag) && $m_flag == '2'){echo trim("style='display:block;'");}else{echo trim("style='display:none;'");}?>>
                                    <img style="height:24px" src="<?php echo base_url();?>img/key.png">
                                </div>
                            </div>
                            <button id="btn-dismiss" type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-body">
                <div class="row-fluid" id="modal-form">
                    <!--LEFT LEFT COL-->
                    <div class="col-sm-6 col-md-12 col-lg-6 col-xs-6">
                        <div class="pembungkus">
                            <div class="row">
                                <div class="col-sm-12 col-md-12 col-lg-12 col-xs-12">
                                    <div class="form-inline pembungkus-lokasi" style="float:left;">
                                        <label>Asal Tanah &nbsp;&nbsp;&nbsp;&nbsp;: </label>
                                        <div class="form-group">
                                        <?php
                                        $asal1 = 'checked';
                                        $asal2 = '';
                                        $asal3 = ''; 
                                        if (isset($asal_tanah)){
                                            if ($asal_tanah == 2) {
                                                $asal1 = '';
                                                $asal2 = 'checked';
                                                $asal3 = '';
                                            }

                                            if ($asal_tanah == 3) {
                                                $asal1 = '';
                                                $asal2 = '';
                                                $asal3 = 'checked';
                                            }
                                        }
                                        ?>
                                            <label class="radio-inline">
                                                <input type="radio" name="o_asal" id="o_asal1" value="1" <?php echo $asal1; ?> <?php echo $m_disabled; ?>>Membuka Lahan
                                            </label>
                                            <label class="radio-inline">
                                                <input type="radio" name="o_asal" id="o_asal2" value="2" <?php echo $asal2; ?> <?php echo $m_disabled; ?>>Membeli
                                            </label>
                                            <label class="radio-inline">
                                                <input type="radio" name="o_asal" id="o_asal3" value="3" <?php echo $asal3; ?> <?php echo $m_disabled; ?>>Hibah/ Warisan
                                            </label>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="separator">&nbsp;</div>
                        <div class="row">
                            <div class="col-sm-3 col-md-3 col-lg-4 col-xs-4">
                                <div class="form-group">
                                    <label>Dari</label>
                                    <div class="input-group custom-search-form">
                                        <input class="form-control need" id="dari_id" name="dari_id" readonly="readonly" value="<?php if(isset($dari)){ echo $dari; }?>">
                                        <span class="input-group-btn">
                                            <button id="btn-dari" class="btn btn-default" type="button" <?php echo $m_disabled; ?>>
                                                <i class="fa fa-chevron-down"></i>
                                            </button>
                                        </span>
                                    </div>
                                </div>
                            </div>
                            <div class="col-sm-6 col-md-6 col-lg-5 col-xs-5">
                                <label>&nbsp;</label>
                                <div class="form-group">
                                    <input class="form-control" readonly="readonly" id="dari_name" value="<?php if(isset($n_dari)){ echo $n_dari; }?>">
                                </div>
                            </div>
                            <div class="col-sm-2 col-md-2 col-lg-3 col-xs-3">
                                <label>Tahun</label>
                                <div class="form-group">
                                    <input class="form-control datetime" id="tgl_tahun" name="tgl_tahun" <?php echo $m_disabled; ?> value="<?php if(isset($t_tahun)){ echo $t_tahun; }else{ echo date("d/m/Y"); }?>">
                                </div>
                            </div>
                        </div>
                        <div class="separator">&nbsp;</div>
                        <div class="row">
                            <div class="col-sm-4 col-md-4 col-lg-4 col-xs-4">
                                <div class="form-group">
                                    <label>Vegetasi</label>
                                    <div class="input-group custom-search-form">
                                        <input class="form-control need" id="vegetasi_id" name="vegetasi_id" <?php echo $m_disabled; ?> value="<?php if(isset($vegetasi)){ echo $vegetasi; }?>">
                                        <span class="input-group-btn">
                                            <button id="btn-vgts" class="btn btn-default" type="button" <?php echo $m_disabled; ?>>
                                                <i class="fa fa-chevron-down"></i>
                                            </button>
                                        </span>
                                    </div>
                                </div>
                            </div>
                            <div class="col-sm-6 col-md-6 col-lg-6 col-xs-6">
                                <label>Total Nilai Harga Tanah (Rp.)</label>
                                <div class="form-group">
                                    <input class="form-control number-container need" readonly="readonly" id="t_nilai_tanah" name="t_nilai_tanah" <?php echo $m_disabled; ?> value="<?php if(isset($total_harga_tanah)){ echo $total_harga_tanah; }else{ echo '0'; }?>">
                                </div>
                            </div>
                        </div>
                        <div class="separator">&nbsp;</div>
                        <div class="row">
                            <div class="col-sm-2 col-md-2 col-lg-2 col-xs-2">
                                <label>Kebun Inti</label>
                                <div class="form-group input-group">
                                    <input class="form-control need" id="p_inti" name="p_inti" placeholder="%" maxlength="4" <?php echo $m_disabled; ?> value="<?php if(isset($persen_prsh)){ echo $persen_prsh; }else{ echo '100'; }?>">
                                    <span class="input-group-addon">%</span>
                                </div>
                            </div>
                            <div class="col-sm-2 col-md-2 col-lg-2 col-xs-2">
                                <label>Dalam (Ha.)</label>
                                <div class="form-group">
                                    <input class="form-control number-container need currency" id="ha_inti" name="ha_inti" <?php echo $m_disabled; ?> value="<?php if(isset($tanah_prsh)){ echo $tanah_prsh; }else{ echo '0'; }?>">
                                </div>
                            </div>
                            <div class="col-sm-6 col-md-6 col-lg-6 col-xs-6">
                                <label>Nilai Dalam (Rp.)</label>
                                <div class="form-group">
                                    <input class="form-control number-container need currency" id="t_inti" name="t_inti" <?php echo $m_disabled; ?> value="<?php if(isset($total_dibayar)){ echo $total_dibayar; }else{ echo '0'; }?>">
                                </div>
                            </div>
                        </div>
                        <div class="separator">&nbsp;</div>
                        <div class="row">
                            <div class="col-sm-2 col-md-2 col-lg-2 col-xs-2">
                                <label>Kebun Plasma</label>
                                <div class="form-group input-group">
                                    <input class="form-control need" id="p_plasma" name="p_plasma" placeholder="%" maxlength="4" <?php echo $m_disabled; ?> value="<?php if(isset($persen_pmilik)){ echo $persen_pmilik; }else{ echo '0'; }?>">
                                    <span class="input-group-addon">%</span>
                                </div>
                            </div>
                            <div class="col-sm-2 col-md-2 col-lg-2 col-xs-2">
                                <label>Dalam (Ha.)</label>
                                <div class="form-group">
                                    <input class="form-control number-container need" id="ha_plasma" name="ha_plasma" <?php echo $m_disabled; ?> value="<?php if(isset($tanah_pmilik)){ echo $tanah_pmilik; }else{ echo '0'; }?>">
                                </div>
                            </div>
                        </div>
                        <div class="separator">&nbsp;</div>
                        <div class="row">
                            <div class="col-sm-12 col-md-12 col-lg-12 col-xs-12">
                                <label>Terbilang</label>
                                <div class="form-group">
                                    <input class="form-control" readonly="readonly" id="terbilang_id" name="terbilang_id" value="<?php if(isset($kata_dibayar)){ echo $kata_dibayar; }else{ echo '#KOSONG#'; }?>">
                                </div>
                            </div>
                        </div>
                        <div class="separator">&nbsp;</div>
                        <div class="row">
                            <div class="col-sm-4 col-md-4 col-lg-4 col-xs-4">
                                <div class="form-group">
                                    <label>Lokasi</label>
                                    <div class="input-group custom-search-form">
                                        <input class="form-control need" id="lokasif_id" name="lokasif_id"  <?php echo $m_disabled; ?> value="<?php if(isset($lokasi_tanah)){ echo $lokasi_tanah; }else{ echo ''; }?>">
                                        <span class="input-group-btn">
                                            <button id="btn-flok" class="btn btn-default" type="button" <?php echo $m_disabled; ?>>
                                                <i class="fa fa-chevron-down"></i>
                                            </button>
                                        </span>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="separator">&nbsp;</div>
                        <div class="row">
                            <div class="col-sm-4 col-md-4 col-lg-4 col-xs-4">
                                <div class="form-group">
                                    <label>Desa</label>
                                    <div class="input-group custom-search-form">
                                        <input class="form-control need" id="desa_id" name="desa_id" <?php echo $m_disabled; ?> value="<?php if(isset($desa)){ echo $desa; }else{ echo ''; }?>">
                                        <span class="input-group-btn">
                                            <button id="btn-desa" class="btn btn-default" type="button" <?php echo $m_disabled; ?>>
                                                <i class="fa fa-chevron-down"></i>
                                            </button>
                                        </span>
                                    </div>
                                </div>
                            </div>
                            <div class="col-sm-2 col-md-2 col-lg-2 col-xs-2">
                                <div class="form-group">
                                    <label>Pejabat</label>
                                    <div class="input-group custom-search-form">
                                        <input class="form-control" id="pejabat_id" name="pejabat_id" <?php echo $m_disabled; ?> value="<?php if(isset($komposisi)){ echo $komposisi; }else{ echo ''; }?>">
                                        <span class="input-group-btn">
                                            <button id="btn-pejabat" class="btn btn-default" type="button"  <?php echo $m_disabled; ?>>
                                                <i class="fa fa-chevron-down"></i>
                                            </button>
                                        </span>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="separator">&nbsp;</div>
                        <div class="row">
                            <div class="col-sm-4 col-md-4 col-lg-4 col-xs-4">
                                <div class="form-group">
                                    <label>Kabupaten</label>
                                    <div class="input-group custom-search-form">
                                        <input class="form-control" id="kab_id" name="kab_id" <?php echo $m_disabled; ?> value="<?php if(isset($kabupaten)){ echo $kabupaten; }else{ echo ''; }?>">
                                        <span class="input-group-btn">
                                            <button id="btn-kab" class="btn btn-default" type="button" <?php echo $m_disabled; ?>>
                                                <i class="fa fa-chevron-down"></i>
                                            </button>
                                        </span>
                                    </div>
                                </div>
                            </div>
                            <div class="col-sm-4 col-md-4 col-lg-4 col-xs-4">
                                <div class="form-group">
                                    <label>Kecamatan</label>
                                    <div class="input-group custom-search-form">
                                        <input class="form-control need" id="kac_id" name="kac_id" <?php echo $m_disabled; ?> value="<?php if(isset($kecamatan)){ echo $kecamatan; }else{ echo ''; }?>">
                                        <span class="input-group-btn">
                                            <button id="btn-kac" class="btn btn-default" type="button" <?php echo $m_disabled; ?>>
                                                <i class="fa fa-chevron-down"></i>
                                            </button>
                                        </span>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="separator">&nbsp;</div>
                        <div class="row">
                            <div class="col-sm-4 col-md-4 col-lg-4 col-xs-4">
                                <div class="form-group">
                                    <label>Status</label>
                                    <div class="input-group custom-search-form">
                                        <input class="form-control" id="stat_id" name="stat_id" <?php echo $m_disabled; ?> value="<?php if(isset($status)){ echo $status; }else{ echo ''; }?>">
                                        <span class="input-group-btn">
                                            <button id="btn-stat" class="btn btn-default" type="button" <?php echo $m_disabled; ?>>
                                                <i class="fa fa-chevron-down"></i>
                                            </button>
                                        </span>
                                    </div>
                                </div>
                            </div>
                            <div class="col-sm-4 col-md-4 col-lg-4 col-xs-4">
                                <div class="form-group">
                                    <label>Provinsi</label>
                                    <div class="input-group custom-search-form">
                                        <input class="form-control need" id="prov_id" name="prov_id" <?php echo $m_disabled; ?> value="<?php if(isset($provinsi)){ echo $provinsi; }else{ echo ''; }?>">
                                        <span class="input-group-btn">
                                            <button id="btn-prov" class="btn btn-default" type="button" <?php echo $m_disabled; ?>>
                                                <i class="fa fa-chevron-down"></i>
                                            </button>
                                        </span>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="separator">&nbsp;</div>
                        <div class="row">
                            <div class="col-sm-4 col-md-4 col-lg-4 col-xs-4">
                                <div class="form-group">
                                    <label>Juru Ukur</label>
                                    <div class="input-group custom-search-form">
                                        <input class="form-control" id="ukur_id" name="ukur_id" <?php echo $m_disabled; ?> value="<?php if(isset($juru_ukur)){ echo $juru_ukur; }else{ echo ''; }?>">
                                        <span class="input-group-btn">
                                            <button id="btn-ukur" class="btn btn-default" type="button" <?php echo $m_disabled; ?>>
                                                <i class="fa fa-chevron-down"></i>
                                            </button>
                                        </span>
                                    </div>
                                </div>
                            </div>
                            <div class="col-sm-4 col-md-4 col-lg-4 col-xs-4">
                                <label>&nbsp;</label>
                                <div class="form-group">
                                    <input class="form-control" id="ukur_name" name="ukur_name" <?php echo $m_disabled; ?> value="<?php if(isset($n_ukur)){ echo $n_ukur; }else{ echo ''; }?>" readonly="readonly">
                                </div>
                            </div>
                            <div class="col-sm-4 col-md-4 col-lg-4 col-xs-4">
                                <label>Tgl. Mhn Ukur</label>
                                <div class="form-group">
                                   <input class="form-control datetime" id="tgl_ukur" name="tgl_ukur" <?php echo $m_disabled; ?> value="<?php if(isset($tgl_mhn_ukur)){ echo $tgl_mhn_ukur; }else{ echo date("d/m/Y"); }?>">
                                </div>
                            </div>
                        </div>
                        <div class="separator">&nbsp;</div>
                        <div class="row">
                            <div class="col-sm-4 col-md-4 col-lg-4 col-xs-4">
                                <div class="form-group">
                                    <label>NO. BAVL</label>
                                    <div class="input-group custom-search-form">
                                        <input class="form-control need" id="bavl_id" name="bavl_id" <?php echo $m_disabled; ?> value="<?php if(isset($no_ba)){ echo $no_ba; }else{ echo ''; }?>">
                                        <span class="input-group-btn">
                                            <button id="btn-bavl" class="btn btn-default" type="button" <?php echo $m_disabled; ?>>
                                                <i class="fa fa-chevron-down"></i>
                                            </button>
                                        </span>
                                    </div>
                                </div>
                            </div>
                            <div class="col-sm-4 col-md-4 col-lg-4 col-xs-4">
                                <label>&nbsp;</label>
                                <div class="form-group">
                                    <input class="form-control datetime" id="tgl_bavl" name="tgl_bavl" <?php echo $m_disabled; ?> value="<?php if(isset($tgl_ba_pl)){ echo $tgl_ba_pl; }else{ echo date("d/m/Y"); }?>">
                                </div>
                            </div>
                        </div>
                        <div class="separator">&nbsp;</div>
                        <div class="row">
                            <div class="col-sm-4 col-md-4 col-lg-4 col-xs-4">
                                <div class="form-group">
                                    <label>NO. BAPL</label>
                                    <div class="input-group custom-search-form">
                                        <input class="form-control need" id="bapl_id" name="bapl_id" <?php echo $m_disabled; ?> value="<?php if(isset($no_ba_pl)){ echo $no_ba_pl; }else{ echo ''; }?>">
                                        <span class="input-group-btn">
                                            <button id="btn-bapl" class="btn btn-default" type="button" <?php echo $m_disabled; ?>>
                                                <i class="fa fa-chevron-down"></i>
                                            </button>
                                        </span>
                                    </div>
                                </div>
                            </div>
                            <div class="col-sm-4 col-md-4 col-lg-4 col-xs-4">
                                <label>&nbsp;</label>
                                <div class="form-group">
                                    <input class="form-control datetime" id="tgl_bapl" name="tgl_bapl" <?php echo $m_disabled; ?> value="<?php if(isset($tgl_ba)){ echo $tgl_ba; }else{ echo date("d/m/Y"); }?>">
                                </div>
                            </div>
                        </div>
                        <div class="separator">&nbsp;</div>
                        <div class="row">
                            <div class="col-sm-4 col-md-4 col-lg-4 col-xs-4">
                                <div class="form-group">
                                    <label>NO. MOU</label>
                                    <div class="input-group custom-search-form">
                                        <input class="form-control need" id="mou_id" name="mou_id" <?php echo $m_disabled; ?>  value="<?php if(isset($no_mou)){ echo $no_mou; }else{ echo ''; }?>">
                                        <span class="input-group-btn">
                                            <button id="btn-mou" class="btn btn-default" type="button" <?php echo $m_disabled; ?> >
                                                <i class="fa fa-chevron-down"></i>
                                            </button>
                                        </span>
                                    </div>
                                </div>
                            </div>
                            <div class="col-sm-4 col-md-4 col-lg-4 col-xs-4">
                                <label>&nbsp;</label>
                                <div class="form-group">
                                    <input class="form-control datetime" id="tgl_mou" name="tgl_mou" <?php echo $m_disabled; ?> value="<?php if(isset($tgl_mou)){ echo $tgl_mou; }else{ echo date("d/m/Y"); }?>">
                                </div>
                            </div>
                        </div>
                        <div class="separator">&nbsp;</div>
                        <div class="row">
                            <div class="col-sm-4 col-md-4 col-lg-4 col-xs-4">
                                <label>TGL. SPPHPT</label>
                                <div class="form-group">
                                    <input class="form-control need datetime" id="tgl_spphpt" name="tgl_spphpt" <?php echo $m_disabled; ?> value="<?php if(isset($tgl_spphpt)){ echo $tgl_spphpt; }else{ echo date("d/m/Y"); }?>">
                                </div>
                            </div>
                            <div class="col-sm-4 col-md-4 col-lg-4 col-xs-4">
                                <label>TGL. SPPAW</label>
                                <div class="form-group">
                                    <input class="form-control need datetime" id="tgl_sppaw" name="tgl_sppaw" <?php echo $m_disabled; ?> value="<?php if(isset($tgl_sppaw)){ echo $tgl_sppaw; }else{ echo date("d/m/Y"); }?>">
                                </div>
                            </div>
                        </div>
                        <div class="separator">&nbsp;</div>
                        <div class="row">
                            <div class="col-sm-4 col-md-4 col-lg-4 col-xs-4">
                                <label>TGL. BAP</label>
                                <div class="form-group">
                                    <input class="form-control need datetime" id="tgl_bap" name="tgl_bap" <?php echo $m_disabled; ?> value="<?php if(isset($tgl_bap)){ echo $tgl_bap; }else{ echo date("d/m/Y"); }?>">
                                </div>
                            </div>
                            <div class="col-sm-4 col-md-4 col-lg-4 col-xs-4">
                                <label>TGL. KUASA</label>
                                <div class="form-group">
                                    <input class="form-control need datetime" id="tgl_kuasa" name="tgl_kuasa" <?php echo $m_disabled; ?> value="<?php if(isset($tgl_kuasa)){ echo $tgl_kuasa; }else{ echo date("d/m/Y"); }?>">
                                </div>
                            </div>
                        </div>
                    </div>
                    <!--RIGHT LEFT COL-->
                    <div class="col-sm-6 col-md-12 col-lg-6 col-xs-6">
                        <div class="pembungkus">
                            <div class="row">
                                <div class="col-sm-12 col-md-12 col-lg-12 col-xs-12">
                                    <div class="form-inline pembungkus-lokasi" style="float:left;">
                                        <label>Jenis Vegetasi &nbsp;&nbsp;&nbsp;&nbsp;: </label>
                                        <div class="form-group">
                                            <label class="radio-inline">
                                                <input type="radio" name="o_vegetasi" id="o_vegetasi1" value="1" checked>VEGETASI
                                            </label>
                                            <label class="radio-inline">
                                                <input type="radio" name="o_vegetasi" id="o_vegetasi2" value="2">SPADAN
                                            </label>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="separator">&nbsp;</div>
                        <div class="pembungkus">
                            <div id="tipe-1">
                                <div class="row">
                                    <div class="col-sm-2 col-md-2 col-lg-2 col-xs-2">
                                        <div class="form-group">
                                            <label>Lokasi</label>
                                            <div class="input-group custom-search-form">
                                                <input class="form-control" id="lok_id1" name="lok_id1" readonly="readonly" value="<?php if(isset($lokasi_1)){ echo $lokasi_1; }?>">
                                                <span class="input-group-btn">
                                                    <button id="btn-lk1" class="btn btn-default" type="button" <?php echo $m_disabled; ?> >
                                                        <i class="fa fa-chevron-down"></i>
                                                    </button>
                                                </span>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-sm-3 col-md-3 col-lg-4 col-xs-4" style="margin-left:-20px;">
                                        <div class="form-group">
                                            <label>Vegetasi</label>
                                            <div class="input-group custom-search-form">
                                                <input class="form-control" id="veg_id1" name="veg_id1" <?php echo $m_disabled; ?> value="<?php if(isset($vgts_1)){ echo $vgts_1; }?>">
                                                <span class="input-group-btn">
                                                    <button id="btn-veg1" class="btn btn-default" type="button" <?php echo $m_disabled; ?>>
                                                        <i class="fa fa-chevron-down"></i>
                                                    </button>
                                                </span>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-sm-1 col-md-1 col-lg-1 col-xs-1" style="margin-left:-20px;width:80px;">
                                        <label>Luas</label>
                                        <div class="form-group">
                                            <input class="form-control number-container" id="luas_id1" name="luas_id1" <?php echo $m_disabled; ?> value="<?php if(isset($l_vgts_1)){ echo $l_vgts_1; }else{ echo '0'; }?>">
                                        </div>
                                    </div>
                                    <div class="col-sm-2 col-md-2 col-lg-3 col-xs-3" style="margin-left:-20px;">
                                        <label>Harga</label>
                                        <div class="form-group">
                                            <input class="form-control number-container" id="harga_id1" name="harga_id1" <?php echo $m_disabled; ?> value="<?php if(isset($h_vgts_1)){ echo $h_vgts_1; }else{ echo '0'; }?>">
                                        </div>
                                    </div>
                                    <div class="col-sm-2 col-md-2 col-lg-3 col-xs-3" style="margin-left:-20px;">
                                        <label>Total</label>
                                        <div class="form-group">
                                            <input class="form-control number-container" readonly="readonly" id="total_id1" name="total_id1" <?php echo $m_disabled; ?> value="<?php if(isset($t_vgts_1)){ echo $t_vgts_1; }else{ echo '0'; }?>">
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-sm-2 col-md-2 col-lg-2 col-xs-2">
                                        <div class="form-group">
                                            <div class="input-group custom-search-form">
                                                <input class="form-control" id="lok_id2" name="lok_id2" readonly="readonly" value="<?php if(isset($lokasi_2)){ echo $lokasi_2; }?>">
                                                <span class="input-group-btn">
                                                    <button id="btn-lk2" class="btn btn-default" type="button"  <?php echo $m_disabled; ?>>
                                                        <i class="fa fa-chevron-down"></i>
                                                    </button>
                                                </span>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-sm-3 col-md-3 col-lg-4 col-xs-4" style="margin-left:-20px;">
                                        <div class="form-group">
                                            <div class="input-group custom-search-form">
                                                <input class="form-control" id="veg_id2" name="veg_id2" <?php echo $m_disabled; ?> value="<?php if(isset($vgts_2)){ echo $vgts_2; }?>">
                                                <span class="input-group-btn">
                                                    <button id="btn-veg2" class="btn btn-default" type="button" <?php echo $m_disabled; ?>>
                                                        <i class="fa fa-chevron-down"></i>
                                                    </button>
                                                </span>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-sm-1 col-md-1 col-lg-1 col-xs-1" style="margin-left:-20px;width:80px;">
                                        <div class="form-group">
                                            <input class="form-control number-container" id="luas_id2" name="luas_id2" <?php echo $m_disabled; ?> value="<?php if(isset($l_vgts_2)){ echo $l_vgts_2; }else{ echo '0'; }?>">
                                        </div>
                                    </div>
                                    <div class="col-sm-2 col-md-2 col-lg-3 col-xs-3" style="margin-left:-20px;">
                                        <div class="form-group">
                                            <input class="form-control number-container" id="harga_id2" name="harga_id2" <?php echo $m_disabled; ?> value="<?php if(isset($h_vgts_2)){ echo $h_vgts_2; }else{ echo '0'; }?>">
                                        </div>
                                    </div>
                                    <div class="col-sm-2 col-md-2 col-lg-3 col-xs-3" style="margin-left:-20px;">
                                        <div class="form-group">
                                            <input class="form-control number-container" readonly="readonly" id="total_id2" name="total_id2" <?php echo $m_disabled; ?> value="<?php if(isset($t_vgts_2)){ echo $t_vgts_2; }else{ echo '0'; }?>">
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-sm-2 col-md-2 col-lg-2 col-xs-2">
                                        <div class="form-group">
                                            <div class="input-group custom-search-form">
                                                <input class="form-control" id="lok_id3" name="lok_id3" readonly="readonly" value="<?php if(isset($lokasi_3)){ echo $lokasi_3; }?>">
                                                <span class="input-group-btn">
                                                    <button id="btn-lk3" class="btn btn-default" type="button" <?php echo $m_disabled; ?>>
                                                        <i class="fa fa-chevron-down"></i>
                                                    </button>
                                                </span>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-sm-3 col-md-3 col-lg-4 col-xs-4" style="margin-left:-20px;">
                                        <div class="form-group">
                                            <div class="input-group custom-search-form">
                                                <input class="form-control" id="veg_id3" name="veg_id3"  <?php echo $m_disabled; ?> value="<?php if(isset($vgts_3)){ echo $vgts_3; }?>">
                                                <span class="input-group-btn">
                                                    <button id="btn-veg3" class="btn btn-default" type="button" <?php echo $m_disabled; ?>>
                                                        <i class="fa fa-chevron-down"></i>
                                                    </button>
                                                </span>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-sm-1 col-md-1 col-lg-1 col-xs-1" style="margin-left:-20px;width:80px;">
                                        <div class="form-group">
                                            <input class="form-control number-container" id="luas_id3" name="luas_id3" <?php echo $m_disabled; ?> value="<?php if(isset($l_vgts_3)){ echo $l_vgts_3; }else{ echo '0'; }?>">
                                        </div>
                                    </div>
                                    <div class="col-sm-2 col-md-2 col-lg-3 col-xs-3" style="margin-left:-20px;">
                                        <div class="form-group">
                                            <input class="form-control number-container" id="harga_id3" name="harga_id3" <?php echo $m_disabled; ?> value="<?php if(isset($h_vgts_3)){ echo $h_vgts_3; }else{ echo '0'; }?>">
                                        </div>
                                    </div>
                                    <div class="col-sm-2 col-md-2 col-lg-3 col-xs-3" style="margin-left:-20px;">
                                        <div class="form-group">
                                            <input class="form-control number-container" readonly="readonly" id="total_id3" name="total_id3" <?php echo $m_disabled; ?> value="<?php if(isset($t_vgts_3)){ echo $t_vgts_3; }else{ echo '0'; }?>">
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-sm-2 col-md-2 col-lg-2 col-xs-2">
                                        <div class="form-group">
                                            <div class="input-group custom-search-form">
                                                <input class="form-control" id="lok_id4" name="lok_id4" readonly="readonly" value="<?php if(isset($lokasi_4)){ echo $lokasi_4; }else { echo 'ADM'; }?>">
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-sm-3 col-md-3 col-lg-4 col-xs-4" style="margin-left:-20px;">
                                        <div class="form-group">
                                            <div class="input-group custom-search-form">
                                                <input class="form-control" id="veg_id4" name="veg_id4" <?php echo $m_disabled; ?> value="<?php if(isset($vgts_4)){ echo $vgts_4; }?>">
                                                <span class="input-group-btn">
                                                    <button id="btn-veg4" class="btn btn-default" type="button" <?php echo $m_disabled; ?>>
                                                        <i class="fa fa-chevron-down"></i>
                                                    </button>
                                                </span>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-sm-1 col-md-1 col-lg-1 col-xs-1" style="margin-left:-20px;width:80px;">
                                        <div class="form-group">
                                            <input class="form-control number-container" id="luas_id4" name="luas_id4"  <?php echo $m_disabled; ?> value="1">
                                        </div>
                                    </div>
                                    <div class="col-sm-2 col-md-2 col-lg-3 col-xs-3" style="margin-left:-20px;">
                                        <div class="form-group">
                                            <input class="form-control number-container" id="harga_id4" name="harga_id4"  <?php echo $m_disabled; ?> value="<?php if(isset($h_vgts_4)){ echo $h_vgts_4; }else{ echo '0'; }?>">
                                        </div>
                                    </div>
                                    <div class="col-sm-2 col-md-2 col-lg-3 col-xs-3" style="margin-left:-20px;">
                                        <div class="form-group">
                                            <input class="form-control number-container" readonly="readonly" id="total_id4" name="total_id4"  <?php echo $m_disabled; ?> value="<?php if(isset($t_vgts_4)){ echo $t_vgts_4; }else{ echo '0'; }?>">
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-sm-2 col-md-2 col-lg-2 col-xs-2">
                                        <div class="form-group">
                                            <div class="input-group custom-search-form">
                                                <input class="form-control yell-area" id="lok_id5" name="lok_id5" readonly="readonly"  value="<?php if(isset($lokasi_5)){ echo $lokasi_5; }else{ echo 'TL'; }?>">
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-sm-3 col-md-3 col-lg-4 col-xs-4" style="margin-left:-20px;">
                                        <div class="form-group">
                                            <div class="input-group custom-search-form">
                                                <input class="form-control yell-area" id="veg_id5" name="veg_id5" <?php echo $m_disabled; ?> value="<?php if(isset($vgts_5)){ echo $vgts_5; }?>">
                                                <span class="input-group-btn">
                                                    <button id="btn-veg5" class="btn btn-default" type="button" <?php echo $m_disabled; ?>>
                                                        <i class="fa fa-chevron-down"></i>
                                                    </button>
                                                </span>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-sm-1 col-md-1 col-lg-1 col-xs-1" style="margin-left:-20px;width:80px;">
                                        <div class="form-group">
                                            <input class="form-control number-container yell-area" id="luas_id5" name="luas_id5" <?php echo $m_disabled; ?> value="<?php if(isset($l_vgts_5)){ echo $l_vgts_5; }else{ echo '0'; }?>">
                                        </div>
                                    </div>
                                    <div class="col-sm-2 col-md-2 col-lg-3 col-xs-3" style="margin-left:-20px;">
                                        <div class="form-group">
                                            <input class="form-control number-container yell-area" id="harga_id5" name="harga_id5" <?php echo $m_disabled; ?> value="<?php if(isset($h_vgts_5)){ echo $h_vgts_5; }else{ echo '0'; }?>">
                                        </div>
                                    </div>
                                    <div class="col-sm-2 col-md-2 col-lg-3 col-xs-3" style="margin-left:-20px;">
                                        <div class="form-group">
                                            <input class="form-control number-container yell-area" id="total_id5" name="total_id5" <?php echo $m_disabled; ?> value="<?php if(isset($t_vgts_5)){ echo $t_vgts_5; }else{ echo '0'; }?>">
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div id="tipe-2" style="display:none;">
                                <div class="row">
                                    <div class="col-sm-1 col-md-1 col-lg-1 col-xs-1" style="width:90px;">
                                        <div class="form-group">
                                            <label>UTARA</label>
                                        </div>
                                    </div>
                                    <div class="col-sm-8 col-md-8 col-lg-8 col-xs-8">
                                        <div class="form-group">
                                            <div class="input-group custom-search-form">
                                                <input class="form-control" id="bts_id1" name="bts_id1" <?php echo $m_disabled; ?> value="<?php if(isset($sbl_utara)){ echo $sbl_utara; }?>">
                                                <span class="input-group-btn">
                                                    <button id="btn-batas1" class="btn btn-default" type="button" <?php echo $m_disabled; ?> >
                                                        <i class="fa fa-chevron-down"></i>
                                                    </button>
                                                </span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-sm-1 col-md-1 col-lg-1 col-xs-1" style="width:90px;">
                                        <div class="form-group">
                                            <label>SELATAN</label>
                                        </div>
                                    </div>
                                    <div class="col-sm-8 col-md-8 col-lg-8 col-xs-8">
                                        <div class="form-group">
                                            <div class="input-group custom-search-form">
                                                <input class="form-control" id="bts_id2" name="bts_id2" <?php echo $m_disabled; ?> value="<?php if(isset($sbl_selatan)){ echo $sbl_selatan; }?>">
                                                <span class="input-group-btn">
                                                    <button id="btn-batas2" class="btn btn-default" type="button" <?php echo $m_disabled; ?>>
                                                        <i class="fa fa-chevron-down"></i>
                                                    </button>
                                                </span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-sm-1 col-md-1 col-lg-1 col-xs-1" style="width:90px;">
                                        <div class="form-group">
                                            <label>TIMUR</label>
                                        </div>
                                    </div>
                                    <div class="col-sm-8 col-md-8 col-lg-8 col-xs-8">
                                        <div class="form-group">
                                            <div class="input-group custom-search-form">
                                                <input class="form-control" id="bts_id3" name="bts_id3" <?php echo $m_disabled; ?> value="<?php if(isset($sbl_timur)){ echo $sbl_timur; }?>">
                                                <span class="input-group-btn">
                                                    <button id="btn-batas3" class="btn btn-default" type="button" <?php echo $m_disabled; ?>>
                                                        <i class="fa fa-chevron-down"></i>
                                                    </button>
                                                </span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-sm-1 col-md-1 col-lg-1 col-xs-1" style="width:90px;">
                                        <div class="form-group">
                                            <label>BARAT</label>
                                        </div>
                                    </div>
                                    <div class="col-sm-8 col-md-8 col-lg-8 col-xs-8">
                                        <div class="form-group">
                                            <div class="input-group custom-search-form">
                                                <input class="form-control" id="bts_id4" name="bts_id4" <?php echo $m_disabled; ?> value="<?php if(isset($sbl_barat)){ echo $sbl_barat; }?>">
                                                <span class="input-group-btn">
                                                    <button id="btn-batas4" class="btn btn-default" type="button" <?php echo $m_disabled; ?>>
                                                        <i class="fa fa-chevron-down"></i>
                                                    </button>
                                                </span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="separator">&nbsp;</div>
                        <div class="pembungkus">
                            <div class="row">
                                <div class="col-sm-1 col-md-1 col-lg-1 col-xs-1" style="width:90px;">
                                    <div class="form-group">
                                        <label>SAKSI 1</label>
                                    </div>
                                </div>
                                <div class="col-sm-3 col-md-3 col-lg-3 col-xs-3">
                                    <div class="form-group">
                                        <div class="input-group custom-search-form">
                                            <input class="form-control" id="saksi_id1" name="saksi_id1"  readonly="readonly" value="<?php if(isset($saksi_1)){ echo $saksi_1; }?>">
                                            <span class="input-group-btn">
                                                <button id="btn-saksi1" class="btn btn-default" type="button" <?php echo $m_disabled; ?>>
                                                    <i class="fa fa-chevron-down"></i>
                                                </button>
                                            </span>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-sm-6 col-md-6 col-lg-6 col-xs-6">
                                    <div class="form-group">
                                        <input class="form-control" readonly="readonly" id="saksi_name1" readonly="readonly"  value="<?php if(isset($n_saksi1)){ echo $n_saksi1; }?>">
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-sm-1 col-md-1 col-lg-1 col-xs-1" style="width:90px;">
                                    <div class="form-group">
                                        <label>SAKSI 2</label>
                                    </div>
                                </div>
                                <div class="col-sm-3 col-md-3 col-lg-3 col-xs-3">
                                    <div class="form-group">
                                        <div class="input-group custom-search-form">
                                            <input class="form-control" id="saksi_id2" name="saksi_id2" readonly="readonly" value="<?php if(isset($saksi_2)){ echo $saksi_2; }?>">
                                            <span class="input-group-btn">
                                                <button id="btn-saksi2" class="btn btn-default" type="button" <?php echo $m_disabled; ?>>
                                                    <i class="fa fa-chevron-down"></i>
                                                </button>
                                            </span>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-sm-6 col-md-6 col-lg-6 col-xs-6">
                                    <div class="form-group">
                                        <input class="form-control" readonly="readonly" id="saksi_name2"  readonly="readonly" value="<?php if(isset($n_saksi2)){ echo $n_saksi2; }?>">
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-sm-1 col-md-1 col-lg-1 col-xs-1" style="width:90px;">
                                    <div class="form-group">
                                        <label>SAKSI 3</label>
                                    </div>
                                </div>
                                <div class="col-sm-3 col-md-3 col-lg-3 col-xs-3">
                                    <div class="form-group">
                                        <div class="input-group custom-search-form">
                                            <input class="form-control" id="saksi_id3" name="saksi_id3" readonly="readonly" value="<?php if(isset($saksi_3)){ echo $saksi_3; }?>">
                                            <span class="input-group-btn">
                                                <button id="btn-saksi3" class="btn btn-default" type="button" <?php echo $m_disabled; ?>>
                                                    <i class="fa fa-chevron-down"></i>
                                                </button>
                                            </span>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-sm-6 col-md-6 col-lg-6 col-xs-6">
                                    <div class="form-group">
                                        <input class="form-control" readonly="readonly" id="saksi_name3"  readonly="readonly" value="<?php if(isset($n_saksi3)){ echo $n_saksi3; }?>">
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="separator">&nbsp;</div>
                        <div class="pembungkus">
                            <div class="row">
                                <div class="col-sm-1 col-md-1 col-lg-1 col-xs-1" style="width:90px;">
                                    <div class="form-group">
                                        <label>WARIS 1</label>
                                    </div>
                                </div>
                                <div class="col-sm-3 col-md-3 col-lg-3 col-xs-3">
                                    <div class="form-group">
                                        <div class="input-group custom-search-form">
                                            <input class="form-control" id="waris_id1" name="waris_id1" readonly="readonly" value="<?php if(isset($waris_1)){ echo $waris_1; }?>">
                                            <span class="input-group-btn">
                                                <button id="btn-waris1" class="btn btn-default" type="button" <?php echo $m_disabled; ?>>
                                                    <i class="fa fa-chevron-down"></i>
                                                </button>
                                            </span>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-sm-6 col-md-6 col-lg-6 col-xs-6">
                                    <div class="form-group">
                                        <input class="form-control" readonly="readonly" id="waris_name1"  readonly="readonly" value="<?php if(isset($n_waris1)){ echo $n_waris1; }?>">
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-sm-1 col-md-1 col-lg-1 col-xs-1" style="width:90px;">
                                    <div class="form-group">
                                        <label>WARIS 2</label>
                                    </div>
                                </div>
                                <div class="col-sm-3 col-md-3 col-lg-3 col-xs-3">
                                    <div class="form-group">
                                        <div class="input-group custom-search-form">
                                            <input class="form-control" id="waris_id2" name="waris_id2" readonly="readonly" value="<?php if(isset($waris_2)){ echo $waris_2; }?>">
                                            <span class="input-group-btn">
                                                <button id="btn-waris2" class="btn btn-default" type="button" <?php echo $m_disabled; ?>>
                                                    <i class="fa fa-chevron-down"></i>
                                                </button>
                                            </span>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-sm-6 col-md-6 col-lg-6 col-xs-6">
                                    <div class="form-group">
                                        <input class="form-control" readonly="readonly" id="waris_name2"  readonly="readonly" value="<?php if(isset($n_waris2)){ echo $n_waris2; }?>">
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-sm-1 col-md-1 col-lg-1 col-xs-1" style="width:90px;">
                                    <div class="form-group">
                                        <label>WARIS 3</label>
                                    </div>
                                </div>
                                <div class="col-sm-3 col-md-3 col-lg-3 col-xs-3">
                                    <div class="form-group">
                                        <div class="input-group custom-search-form">
                                            <input class="form-control" id="waris_id3" name="waris_id3" readonly="readonly" value="<?php if(isset($waris_3)){ echo $waris_3; }?>">
                                            <span class="input-group-btn">
                                                <button id="btn-waris3" class="btn btn-default" type="button" <?php echo $m_disabled; ?>>
                                                    <i class="fa fa-chevron-down"></i>
                                                </button>
                                            </span>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-sm-6 col-md-6 col-lg-6 col-xs-6">
                                    <div class="form-group">
                                        <input class="form-control" readonly="readonly" id="waris_name3"  readonly="readonly" value="<?php if(isset($n_waris3)){ echo $n_waris3; }?>">
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-sm-1 col-md-1 col-lg-1 col-xs-1" style="width:90px;">
                                    <div class="form-group">
                                        <label>WARIS 4</label>
                                    </div>
                                </div>
                                <div class="col-sm-3 col-md-3 col-lg-3 col-xs-3">
                                    <div class="form-group">
                                        <div class="input-group custom-search-form">
                                            <input class="form-control" id="waris_id4" name="waris_id4" readonly="readonly" value="<?php if(isset($waris_4)){ echo $waris_4; }?>">
                                            <span class="input-group-btn">
                                                <button id="btn-waris4" class="btn btn-default" type="button" <?php echo $m_disabled; ?>>
                                                    <i class="fa fa-chevron-down"></i>
                                                </button>
                                            </span>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-sm-6 col-md-6 col-lg-6 col-xs-6">
                                    <div class="form-group">
                                        <input class="form-control" readonly="readonly" id="waris_name4"  readonly="readonly" value="<?php if(isset($n_waris4)){ echo $n_waris4; }?>">
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-sm-1 col-md-1 col-lg-1 col-xs-1" style="width:90px;">
                                    <div class="form-group">
                                        <label>WARIS 5</label>
                                    </div>
                                </div>
                                <div class="col-sm-3 col-md-3 col-lg-3 col-xs-3">
                                    <div class="form-group">
                                        <div class="input-group custom-search-form">
                                            <input class="form-control" id="waris_id5" name="waris_id5" readonly="readonly" value="<?php if(isset($waris_5)){ echo $waris_5; }?>">
                                            <span class="input-group-btn">
                                                <button id="btn-waris5" class="btn btn-default" type="button" <?php echo $m_disabled; ?>>
                                                    <i class="fa fa-chevron-down"></i>
                                                </button>
                                            </span>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-sm-6 col-md-6 col-lg-6 col-xs-6">
                                    <div class="form-group">
                                        <input class="form-control" readonly="readonly" id="waris_name5"  readonly="readonly" value="<?php if(isset($n_waris5)){ echo $n_waris5; }?>">
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="separator">&nbsp;</div>
                        <div class="pembungkus">
                            <div class="row">
                                <div class="col-sm-1 col-md-1 col-lg-1 col-xs-1" style="width:90px;">
                                    <div class="form-group">
                                        <label>ID 1</label>
                                    </div>
                                </div>
                                <div class="col-sm-3 col-md-3 col-lg-3 col-xs-3">
                                    <div class="form-group">
                                        <div class="input-group custom-search-form">
                                            <input class="form-control" id="id_id1" name="id_id1" readonly="readonly" value="<?php if(isset($desa_1)){ echo $desa_1; }?>">
                                            <span class="input-group-btn">
                                                <button id="btn-id1" class="btn btn-default" type="button" <?php echo $m_disabled; ?>>
                                                    <i class="fa fa-chevron-down"></i>
                                                </button>
                                            </span>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-sm-6 col-md-6 col-lg-6 col-xs-6">
                                    <div class="form-group">
                                        <input class="form-control" readonly="readonly" id="id_name1" value="<?php if(isset($n_desa1)){ echo $n_desa1; }?>">
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-sm-1 col-md-1 col-lg-1 col-xs-1" style="width:90px;">
                                    <div class="form-group">
                                        <label>ID 2</label>
                                    </div>
                                </div>
                                <div class="col-sm-3 col-md-3 col-lg-3 col-xs-3">
                                    <div class="form-group">
                                        <div class="input-group custom-search-form">
                                            <input class="form-control" id="id_id2" name="id_id2" readonly="readonly" value="<?php if(isset($desa_2)){ echo $desa_2; }?>">
                                            <span class="input-group-btn">
                                                <button id="btn-id2" class="btn btn-default" type="button" <?php echo $m_disabled; ?>>
                                                    <i class="fa fa-chevron-down"></i>
                                                </button>
                                            </span>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-sm-6 col-md-6 col-lg-6 col-xs-6">
                                    <div class="form-group">
                                        <input class="form-control" readonly="readonly" id="id_name2" value="<?php if(isset($n_desa2)){ echo $n_desa2; }?>">
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-sm-1 col-md-1 col-lg-1 col-xs-1" style="width:90px;">
                                    <div class="form-group">
                                        <label>ID 3</label>
                                    </div>
                                </div>
                                <div class="col-sm-3 col-md-3 col-lg-3 col-xs-3">
                                    <div class="form-group">
                                        <div class="input-group custom-search-form">
                                            <input class="form-control" id="id_id3" name="id_id3" readonly="readonly" value="<?php if(isset($desa_3)){ echo $desa_3; }?>">
                                            <span class="input-group-btn">
                                                <button id="btn-id3" class="btn btn-default" type="button" <?php echo $m_disabled; ?>>
                                                    <i class="fa fa-chevron-down"></i>
                                                </button>
                                            </span>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-sm-6 col-md-6 col-lg-6 col-xs-6">
                                    <div class="form-group">
                                        <input class="form-control" readonly="readonly" id="id_name3" value="<?php if(isset($n_desa3)){ echo $n_desa3; }?>">
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="separator">&nbsp;</div>
                        <div class="pembungkus">
                            <div class="row">
                                <div class="col-sm-3 col-md-3 col-lg-3 col-xs-3">
                                    <div class="form-group">
                                        <label>Id Kuasa</label>
                                        <div class="input-group custom-search-form">
                                            <input class="form-control" id="kuasa_id" name="kuasa_id" readonly="readonly" value="<?php if(isset($id_kuasa)){ echo $id_kuasa; }?>">
                                            <span class="input-group-btn">
                                                <button id="btn-kuasa" class="btn btn-default" type="button" <?php echo $m_disabled; ?>>
                                                    <i class="fa fa-chevron-down"></i>
                                                </button>
                                            </span>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-sm-6 col-md-6 col-lg-6 col-xs-6">
                                    <label>&nbsp;</label>
                                    <div class="form-group">
                                        <input class="form-control" readonly="readonly" id="kuasa_name" value="<?php if(isset($n_kuasa)){ echo $n_kuasa; }?>">
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="row">&nbsp;</div>
            </div>
            <div id="modal-footer" class="modal-footer">
                <div class="col-sm-10 col-md-10 col-lg-9 col-xs-9" style="text-align:left;">
                    <button <?php echo $m_disabled; ?> id="btn-delete-form" type="button" class="btn btn-danger btn-sm" data-toggle="tooltip" data-placement="top" title="Hapus transaksi">
                        <p class="fa fa-trash-o" style="margin:0 0 0px;"></p>
                    </button>
                    <button <?php echo $m_disabled; ?> id="btn-simpan-form" type="button" class="btn btn-primary btn-sm" data-toggle="tooltip" data-placement="top" title="Simpan Semua" act="grl">
                        <p class="fa fa-save" style="margin:0 0 0px;"></p>
                    </button>
                    <button  id="btn-close-form" type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                </div>
                <div class="col-sm-2 col-md-2 col-lg-3 col-xs-3">
                    <button id="btn-batal-form" type="button" class="btn btn-warning btn-sm" style="background-color:#C26304;">Batal Simpan</button>
                </div>
            </div>
        </div>
    </div>
</div>