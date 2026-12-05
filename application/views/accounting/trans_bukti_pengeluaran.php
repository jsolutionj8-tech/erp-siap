<?php 
    $disabled="";
    if (isset($status) && $status == '2'){
        $disabled = "disabled";
    }
?>
<!-- untuk commit -->
<!-- Page-Level Demo Scripts - Notifications - Use for reference -->
<script type="text/javascript">
var u_site = '<?php echo site_url("payroll/getSiteList"); ?>';
var u_akt = '<?php echo site_url("accounting/get_kode_aktivitas"); ?>';
var u_perk = '<?php echo site_url("accounting/get_kode_perkiraan"); ?>';
var u_post = '<?php echo site_url("accounting/get_kode_perkiraan"); ?>';
var u_npk = '<?php echo site_url("payroll/get_biodata_short"); ?>';
</script>

<script src="<?php echo base_url();?>js/main/main.js"></script>
<script>
// tooltip demo
$(document).ready(function() {
    load_masking();
    $(document).on('click',"input[id^='option']" ,function() {
        var no_trans = $("#nomer-id").val();
        var len = $('#tbl-input-trans').length;
        var sat = $('#tbl-input-trans tr:first').find('td:nth-child(2)').find('input:text').val();
        

        if (len >= 1 && sat != "" && sat != "-") {
           jAlert("Hapus detail terlebih dahulu");
            
            return false;
        }else if(no_trans != ""){
            jAlert("No Transaksi sudah diproses,, tidak bisa merubah lokasi atau status !");
            return false;
        }
    });

    $(document).on('click',"input[id^='optionStatus']" ,function() {
        var len = $('#tbl-input-trans').length;
        var sat = $('#tbl-input-trans tr:first').find('td:nth-child(2)').find('input:text').val();
        
        if (len > 1 && sat != "" && sat != "-") {
            $('#warning-box').modal('show');
            $('#warning-box').find('p#warning-text').text("Hapus detail terlebih dahulu");
            return false;
        }else{
            //reset_text_field(1);
            if ($(this).val() == 1) {
                $("#trans-name").val('Permohonan Penerimaan');
                $('#h_label1').text("Bukti Penerimaan");
                $('#h_label2').text("Bukti Penerimaan");
                $('#h_label3').text("Bukti Penerimaan");
            }else{
                $("#trans-name").val('Permohonan Pembayaran');
                $('#h_label1').text("Bukti Pembayaran");
                $('#h_label2').text("Bukti Pembayaran");
                $('#h_label3').text("Bukti Pembayaran");
            }
        }
    });

    $("#btn-proses").click(function() {
        var site_id = $('#input-site-id').val();
        var month = $('#month').val();
        var year = $('#year').val();
        if (typeof site_id === "undefined" || site_id.length == 0) {
            $('#warning-box').modal('show');
            $('#warning-box').find('p#warning-text').text("Site belum diisi");
            return false;
        }else{
            var url = '<?php echo site_url("accounting/get_last_voucher"); ?>';
            var param = $.param({ 'site-id' : site_id , 'month' : month, 'year' : year });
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
                    var site = $('#input-site-id').val()
                    var lokasi = $('input[id^="optionLokasi"]:checked').val();

                    var full_kode = $('#year').val()+'/'+$('#month').val()+'/'+'PP'+'/'+site+'-'+zero.pad(no_akhir)+'.'+lokasi+'-'+user;
                    $('#nomer-id').val(full_kode);
                    $('#btn-proses').prop('disabled',true);
                }
            });  

        }
    });


    // $("#btn-trans").click(function() {
    //     showAllrow("global-sel-id");
    //     var len = $('#tbl-input-trans').length;
    //     var sat = $('#tbl-input-trans tr:first').find('td:nth-child(4)').find('input:text').val();
        
    //     if (len > 1 || sat != "") {
    //         jAlert('Hapus detail terlebih dahulu', 'Warning');
    //         return false;
    //     }else{
    //         var status = $('input[id^="optionStatus"]:checked').val();
    //         var url = '<?php echo site_url("accounting/get_setup_pp"); ?>';
    //         ajax_getURL('acc:trans_bukti_pengeluaran>get_setup_pp',url,'',$.param({ 'status' : status }));  
    //     }
    // });

    $(document).on('click',"button[id^='btn-kode']" ,function() {
        var site = $('#input-site-id').val();
        var index = $(this).closest('tr').attr('index');
        var status = $('input[id^="optionStatus"]:checked').val();
        
        if (site.length == 0) {
            $('#warning-box').modal('show');
            $('#warning-box').find('p#warning-text').text("Site belum diisi");
        }else{
            showAllrow("global-sel-id");
            // $('#o-width').css('width','80%');

            var url = '<?php echo site_url("accounting/get_kdvc_detail"); ?>';
            var param = $.param({ 'site' : site , 'status' : status });
            $.ajax({ // ajax call starts
                type: 'POST',
                url: url, // JQuery loads serverside.php
                dataType: 'json', // Choosing a JSON datatype
                data: param,
                success: function(data) // Variable data contains the data we get from serverside
                {   
                    var dor   = new Array;
                    var n = data.data.length;
                    if (n != 0) {
                        $('#global-modal-label').text('Kode PP');
                        $('#global-sel-id').html('');
                        $('#global-sel-id').append('<tbody>');
                        var html = "";
                        $.each(data.data, function(i,row){
                            dor["no_transaksi"]   = $.trim(row.no_transaksi);
                            dor["keterangan"]   = $.trim(row.keterangan);
                            dor["total"]   = number_format($.trim(row.total),'2' ,',','.');

                            html += "<tr><td style='width:205px'>"+dor["no_transaksi"]+"</td>"
                                    +"<td>"+dor["keterangan"]+"</td>"
                                    +"<td>"+dor["total"]+"</td></tr>";
                        });
                        $('#global-sel-id').attr('modal','pp_list'+index);
                        $('#global-sel-id').append(html);
                        $('#global-sel-id').append('</tbody>');
                        $('#global-modal').modal('show');
                        
                    }else{
                       jAlert('List PP Kosong','Warning');
                    }
                }
            });     
        }
    });

    $("#btn-posting-bpu").click(function() {
        var site_id = $('#input-site-id').val();
        if (typeof site_id === "undefined" || site_id.length == 0) {
            $('#warning-box').modal('show');
            $('#warning-box').find('p#warning-text').text("Site belum diisi");
            return false;
        }else{
            var url = '<?php echo site_url("accounting/get_last_pp_jt"); ?>';
            $.ajax({ // ajax call starts
                type:'POST',
                url: url, // JQuery loads serverside.php
                dataType: 'json', // Choosing a JSON datatype
                data: $.param({ 'site-id' : site_id, 'month' : $('#month').val() , 'year' : $('#year').val() }),
                success: function(data) // Variable data contains the data we get from serverside
                {    
                    var dor     =   new Array;
                    var n = data.data.length;
                    var zero = new Padder(4);
                    if (n != 0) {
                        $.each(data.data, function(i,row){
                            no_akhir = parseInt(row.no_akhir)+1;
                        });
                    }else{
                        no_akhir = 1;
                    }

                    var zero2 = new Padder(2);
                    var user = zero2.pad($('#user').val());
                    var site = $('#input-site-id').val()
                    var lokasi = $('input[id^="optionLokasi"]:checked').val();

                    var full_kode = $('#year').val()+'/'+$('#month').val()+'/'+'JT'+'/'+site+'-'+zero.pad(no_akhir)+'.'+lokasi+'-'+user;
                    if ($('#h_flag').val() == '1') {
                        $('#warning-box').modal('show');
                        $('#warning-box').find('p#warning-text').text("Data PP belum diisi");
                    }else{
                        var url = '<?php echo site_url("accounting/get_saldo_perkiraan_jm_pp"); ?>';
                        $.ajax({ // ajax call starts
                            type:'POST',
                            url: url, // JQuery loads serverside.php
                            dataType: 'json', // Choosing a JSON datatype
                            data: $.param({ 'site-id' : site_id }),
                            success: function(data) // Variable data contains the data we get from serverside
                            {    
                                var dor     =   new Array;
                                var n = data.data.length;
                                if (n == 0) {
                                    $('#warning-box').modal('show');
                                    $('#warning-box').find('p#warning-text').text("Tidak bisa melakukan POSTING, Saldo Kode Perkiraan belum dibentuk ...");
                                    
                                }else{
                                    if ($("#posting-flag").val() != 'f') {
                                        jAlert("Data BP sudah diposting","Warning");
                                    }else{
                                        jConfirm('Data BP akan diposting?', 'Confirmation Dialog', function(r) {
                                            if(r){
                                                var no_transaksi = $("#nomer-id").val();
                                                var status_trans = $('input[id^="optionStatus"]:checked').val();
                                                var jenis_trans = $("#trans-id").val();
                                                var kode_perkiraan = $("#kdperk-id").val();
                                                var jumlah = $("#total-id").autoNumeric('get');
                                                var url = '<?php echo site_url("accounting/proses_posting_pp"); ?>';
        
                                                $.ajax({ // ajax call starts
                                                    type:'POST',
                                                    url: url, // JQuery loads serverside.php
                                                    dataType: 'json', // Choosing a JSON datatype
                                                    data: $.param({ 'site-id' : site_id, 
                                                                    'no_transaksi' : no_transaksi, 
                                                                    'no_jurnal' : full_kode,
                                                                    'kode_perkiraan' : kode_perkiraan,
                                                                    'status_transaksi' : status_trans,
                                                                    'jenis_transaksi' : jenis_trans,
                                                                    'jumlah' : jumlah }),
                                                    success: function(data) // Variable data contains the data we get from serverside
                                                    {
                                                        
                                                    
                                                        if (data.output == 'true') {
                                                            var url = $("#btn-new").attr('url');
                                                            window.location.replace(url);
                                                        }else if (data.output == 'not-balanced'){
                                                            if (typeof data.no_trans == 'undefined'){
                                                                jAlert('Debit dan Kredit tidak seimbang ','Alert');
                                                            }else{
                                                                jAlert('Debit dan Kredit tidak seimbang pada transaski: '+data.no_trans,'Alert');
                                                            }
                                                            
                                                            $(".backdrop").css("display","none");
                                                            $(".modals").css("display","none");                                                            
                                                        }else if(data.output == 'waiting_approval') {
                                                            if (typeof data.no_trans == 'undefined'){
                                                                jAlert('Dokumen belum disetujui','Alert');
                                                            }else{
                                                                jAlert('Dokumen dengan no transaksi =  '+data.no_trans+' belum disetujui !','Alert');                        
                                                            }
                                                            
                                                            $(".backdrop").css("display","none");
                                                            $(".modals").css("display","none");
                                                        }else{
                                                            $('#warning-box').modal('show');
                                                            $('#warning-box').find('p#warning-text').text("Data PP belum diisi");
                                                            
                                                        }
                                                    }
                                                });
                                            }
                                        }); 
                                    }
                                }
                            }
                        });
                    }

                }
            });

        }
    });
    
    $(document).on('click', '#global-sel-id tr' ,function() {
        var no_trans = $("#nomer-id").val();
        var row = $(this).find('td').map(function() {
           return $(this).text();
        }).get();
        var modal = $('#global-sel-id').attr('modal');
        if (modal == 'site_list') {
            if(no_trans !=""){
                jAlert("No transaksi sudah diproses, tiidak bisa mengganti kode pt!");
                 $('#global-modal').modal('hide');
            }else{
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
                        $('#global-modal').modal('hide');
                    }
                });   
            }
        }
        }else if (modal == 'perkiraan_list') {
            if (typeof row[0] !== "undefined") {
                $('#kdperk-id').val($.trim(row[0]));
                $('#kdperk-name').val($.trim(row[1]));
                $('#global-modal').modal('hide');
                load_masking(); 
            }
        }else if (modal == 'aktivitas_list') {
            if (typeof row[0] !== "undefined") {
                $('#kdakt-id').val($.trim(row[0]));
                $('#kdakt-name').val($.trim(row[1]));
                $('#global-modal').modal('hide');
                load_masking();
            }
        }else if (modal == 'bagian_list') {
            if (typeof row[0] !== "undefined") {
                $('#bagian-id').val($.trim(row[0]));
                $('#bagian-name').val($.trim(row[1]));
                $('#global-modal').modal('hide');
            }
        }else if (modal == 'trans_list') {
            if (typeof row[0] !== "undefined") {
                $('#trans-id').val($.trim(row[0]));
                $('#trans-name').val($.trim(row[1]));
                $('#global-modal').modal('hide');
            }
        }else if (modal.indexOf('pp_list') >= 0) {
            if (typeof row[0] !== "undefined") {
                var index = modal.replace('pp_list','');

                var check = new Array();
                $('input[id^="input-kode-id"]').each(function(i,row){
                    var value = $(this).val();
                    check.push(value);
                });

                if(jQuery.inArray($.trim(row[0]), check )!= -1){
                    $('#warning-box').modal('show');
                    $('#warning-box').find('p#warning-text').text("Kode sudah dipakai");
                    
                    return false;
                };

                $('#input-kode-id'+index).val($.trim(row[0]));
                $('#input-ket-id'+index).val($.trim(row[1]));
                $('#input-jmlh-id'+index).val($.trim(row[2]));
                $('#global-modal').modal('hide'); 
               
                set_harga_total();
                $('#o-width').css('width','880px');
            }
        }else if (modal.indexOf('npk_list') >= 0) {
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

function calculate_heading(val){
    var calcu = 0;
    $.each( val, function( key, value ) {
      calcu = $('#'+value).autoNumeric('get');
    });
    var total = $('#total-id').autoNumeric('get') - calcu;

    $('#total-id').autoNumeric('set',total);
}

function check_prerequisites(mod){
    var site_id = $('#input-site-id').val();
    var kdperk = $('#kdperk-id').val();
    var len = $('#tbl-input-trans').length;
    var sat = $('#tbl-input-trans tr:first').find('td:nth-child(2)').find('input:text').val();


    if (typeof site_id === "undefined" || site_id.length == 0) {
        $('#warning-box').modal('show');
        $('#warning-box').find('p#warning-text').text("Site belum diisi");
        return false;
    }else if (len > 1 || sat != "") {

        $('#warning-box').modal('show');
        $('#warning-box').find('p#warning-text').text("Hapus detail terlebih dahulu");
        
        return false;
    }

    if (mod == 'akt') {
        if (typeof kdperk === "undefined" || kdperk.length == 0) {
            $('#warning-box').modal('show');
            $('#warning-box').find('p#warning-text').text("Kode perkiraan kosong");
            
            return false;
        }
    };
}

function set_harga_total(){
    var total = 0;
    $('#tbl-input-trans tr').each(function(){
        total += parseFloat($(this).find('input[id^="input-jmlh-id"]').autoNumeric('get'));
    });

    total = parseFloat(total.toFixed(2));

    $('#total-id').autoNumeric('set',total);
}

function load_masking(){
    $('input[id^="input-jmlh-id"]').autoNumeric('init', {aSep: '.', aDec: ','});
    $('#total-id').autoNumeric('init', {aSep: '.', aDec: ','});
    $("#kdperk-id").mask("9-9-99-99-99",{placeholder:"#-#-##-##-##"});
    $("#kdakt-id").mask("9-99-99-99-99",{placeholder:"#-##-##-##-##"});
}

function add_row(){
    var len = $('#tbl-input-trans tr:last').closest('tr').attr('index');
    var i = parseInt(len) + 1;
    var jum = parseInt(i)+1;
    var data = ['','','0','1'];
    append_table(i,data);

    $('#jml').html('Jumlah Baris :'+jum);
    load_masking();
}

function reset_data(){
    $('#tbl-input-trans').html("");
    var data = ['','','0','1'];
    append_table(0,data);

    $('#jml').html('Jumlah Baris :'+1);
    load_masking();
}

function append_table(x,data){
    var chk_id = 'chk-box'+x;
    var sync_id = "btn-sync"+x;
    var icon1 = "sync"+x;
    var icon2 = "de-sync"+x;

    var btn_id = "btn-kode"+x;
    var kode_id = 'input-kode-id'+x;
    var last_id = 'input-last-id'+x;
    var ket_id = 'input-ket-id'+x;
    var tipe_id = 'input-tipe-id'+x;
    var jmlh_id = 'input-jmlh-id'+x;
    var flag_id = 'flag'+x;

    $('#tbl-input-trans').append('<tr index="'+x+'">'
        +'<td class="bottom">'
            +'<input id="'+chk_id+'" type="checkbox"/>'
            +'<div id="'+flag_id+'" value="'+data[3]+'" class="flag"></div>'
        +'</td>'
        +'<td>'
        +'<div class="input-group custom-search-form">'
            +'<input id="'+kode_id+'" name="kode[]" class="main form-control field-container " readonly="readonly" value="'+data[0]+'">'
            +'<span class="input-group-btn">'
                +'<button id="'+btn_id+'" class="btn btn-default" type="button">'
                    +'<i class="fa fa-chevron-down"></i>'
                +'</button>'
            +'</span>'
        +'</div>'
        +'<input id="'+last_id+'" name="last-data[]" class="last" value="'+data[0]+'">'
    +'</td>'
    +'<td><input id="'+ket_id+'" name="ket[]" class="form-control field-container width-400" value="'+data[1]+'" readonly="readonly"></td>'
    +'<td><input id="'+jmlh_id+'" name="jumlah[]" class="form-control number-container width-195" readonly="readonly" value="'+data[2]+'"></td>'
    +'</tr>');
    load_masking();
}
</script>
<!-- START BREADCRUMB -->
<ul class="breadcrumb">
    <li><a href="#">Accounting</a></li>
    <li class="active"><span id="h_label2">Bukti Pengeluaran</span></li>
</ul>
<!-- END BREADCRUMB -->

<div class="page-content-wrap">

    <div class="row">
        <div class="col-md-12">

            <div class="panel panel-default">
                <div class="panel-heading header-container">
                    <div class="row">
                        <div class="col-sm-12 col-md-12 col-lg-12 col-xs-12">
                            <div class="form-inline">
                                <center>
                                    <label style="font-size:24px;" class="header-label"><h2 id="h_label3">Bukti Pengeluaran</h2></label>
                                    <div class="form-group">
                                        <div id="blok-key" class="col-md-2" <?php if (isset($status) && $status == '2'){echo trim("style='display:block;'");}else{echo trim("style='display:none;'");}?>>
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
                    <form class="form-submit" role="form" method="POST" action="<?php echo site_url('accounting/proses_bukti_pengeluaran'); ?>">
                        <!--##-->
                        <div id="top-modul">
                            <input id="modul" value="trans" style="display:none;"/>
                            <input id="h_flag" value="<?php if(isset($status)){ echo $status; }else{ echo '1'; }?>" style="display:none;"/>
                            <input id="method" name="method" value="insert:all" style="display:none;"/>
                            <input id="u_delete" style="display:none;" value="<?php echo site_url("accounting/trans_bukti_pengeluaran"); ?>">
                            <input id="month" name="month" style="display:none;" value="<?php if(isset($periode[0])){ echo $periode[0]->bulan; }else{ echo date("m"); } ?>">
                            <input id="user"  style="display:none;" value="<?php echo $this->session->userdata['logged_in']['iduser']; ?>">
                            <input id="year" name="year" style="display:none;" value="<?php if(isset($periode[0])){ echo $periode[0]->tahun; }else{ echo  date("Y"); } ?>">
                            <input id="posting-flag" style="display:none;" value="<?php if(isset($flag)){ echo $flag; }else{ echo 'f'; } ?>"/>
                        </div>
                        <!--##-->  
                        <div class="row-fluid">
                            <div id="head-modul">
                                <input name="is_report" style="display:none;" value="no">
                                <!--TOP LEFT COL-->
                                <div class="col-sm-6 col-md-6 col-lg-6 col-xs-6">
                                    <div class="pembungkus">
                                        <div class="row">
                                            <div class="col-sm-12 col-md-12 col-lg-12 col-xs-12">
                                                <div class="form-inline pembungkus-lokasi" style="float:left;">
                                                    <label>Lokasi &nbsp;&nbsp;&nbsp;&nbsp;: </label>
                                                    <div class="form-group">
                                                    <?php
                                                    $lokasi1 = 'checked';
                                                    $lokasi2 = ''; 
                                                    if (isset($lokasi)){
                                                        if ($lokasi == 2) {
                                                            $status1 = '';
                                                            $status2 = 'checked';
                                                        }
                                                    }
                                                    ?>
                                                        <label class="radio-inline">
                                                            <input type="radio" name="optionLokasi" id="optionLokasi1" value="1" <?php if ($this->session->userdata['logged_in']['ho_site'] == '1') { echo "checked";}?>>HO
                                                        </label>
                                                        <label class="radio-inline">
                                                            <input type="radio" name="optionLokasi" id="optionLokasi2" value="2" <?php if ($this->session->userdata['logged_in']['ho_site'] != '1') { echo "checked";}?>>SITE
                                                        </label>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="separator">&nbsp;</div>
                                    <div class="separator">&nbsp;</div>
                                </div>
                                <!--end-->
                                <!--TOP RIGHT COL-->
                                <div class="col-sm-6 col-md-6 col-lg-6 col-xs-6">
                                    <div class="pembungkus">
                                        <div class="row">
                                            <div class="col-sm-12 col-md-12 col-lg-12 col-xs-12">
                                                <div class="form-inline pembungkus-lokasi" style="float:left;">
                                                    <label style="margin-left:20px;color:red;">Status : </label>
                                                    <div class="form-group">
                                                    <?php 
                                                    $tipe1 = '';
                                                    $tipe2 = 'checked';
                                                    if (isset($status_transaksi)){
                                                        if ($status_transaksi == 1) {
                                                            $tipe1 = 'checked';
                                                            $tipe2 = '';
                                                        }
                                                    }
                                                    ?>
                                                        <label class="radio-inline">
                                                            <input type="radio" name="optionStatus" id="optionStatus1" value="1" <?php echo $tipe1; ?>>Penerimaan
                                                        </label>
                                                        <label class="radio-inline">
                                                            <input type="radio" name="optionStatus" id="optionStatus2" value="2" <?php echo $tipe2; ?>>Pengeluaran
                                                        </label>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="separator">&nbsp;</div>
                                    <div class="separator">&nbsp;</div>
                                </div>
                                <!--end-->
                                <!--MIDDLE COL-->
                                <div class="col-sm-12 col-md-12 col-lg-12 col-xs-12">
                                    <div class="row">
                                        <div class="col-sm-2 col-md-3 col-lg-2 col-xs-2">
                                            <div class="form-group">
                                                <label>PT/SITE</label>
                                                <div class="input-group custom-search-form">
                                                    <input class="form-control" id="input-site-id" name="input-site-id" value="<?php if(isset($site_id)){ echo $site_id; } ?>" style="cursor:pointer !important; background-color:white !important;" readonly="readonly">
                                                    <span class="input-group-btn">
                                                        <button id="btn-site" class="btn btn-default" type="button" <?php echo $disabled; ?>>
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
                                </div>
                                <!--LEFT COL-->
                                <div class="col-sm-6 col-md-6 col-lg-6 col-xs-6">
                                    <div class="row">
                                        <div class="col-sm-9 col-md-8 col-lg-9 col-xs-9">
                                            <label>Nomor Transaksi.</label>
                                            <input id="nomer-id" name="nomer-id" class="form-control" readonly="readonly" style="cursor:pointer !important; background-color:white !important;" value="<?php if(isset($no_transaksi)){ echo $no_transaksi; } ?>" >
                                        </div>
                                        <div class="col-sm-2 col-md-2 col-lg-2 col-xs-2">
                                            <label>&nbsp;</label><br>
                                            <button id="btn-proses" type="button" class="btn btn-success btn-sm" <?php if(isset($no_transaksi)){ echo 'disabled="disabled"'; } ?>>Proses No.&nbsp;&nbsp;&nbsp;&nbsp;</button>
                                        </div>
                                    </div>
                                    <div class="separator">&nbsp;</div>
                                    <div class="row">
                                        <div class="col-sm-5 col-md-6 col-lg-5 col-xs-5">
                                            <div class="form-group">
                                                <label>Kode Perkiraan</label>
                                                <div class="input-group custom-search-form">
                                                    <input class="form-control" id="kdperk-id" name="kdperk" style="cursor:pointer !important; background-color:white !important;"  value="<?php if(isset($kode_perkiraan)){ echo $kode_perkiraan; }?>" readonly="readonly">
                                                    <span class="input-group-btn">
                                                        <button id="btn-perk" class="btn btn-default" type="button" <?php echo $disabled; ?>>
                                                            <i class="fa fa-chevron-down"></i>
                                                        </button>
                                                    </span>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-sm-7 col-md-6 col-lg-7 col-xs-7">
                                            <label>&nbsp;</label>
                                            <div class="form-group">
                                                <input class="form-control n_need" readonly="readonly" id="kdperk-name" value="<?php if(isset($nama_perkiraan)){ echo trim($nama_perkiraan); }?>">
                                            </div>
                                        </div>
                                    </div>
                                    <div class="separator">&nbsp;</div>
                                    <div class="row" style="display: none;">
                                        <div class="col-sm-5 col-md-6 col-lg-5 col-xs-5">
                                            <div class="form-group">
                                                <label>Kode Aktivitas</label>
                                                <div class="input-group custom-search-form">
                                                    <input class="form-control n_need" id="kdakt-id" name="kdakt" style="cursor:pointer !important; background-color:white !important;"  value="<?php if(isset($kode_activity)){ echo $kode_activity; }?>" readonly="readonly">
                                                    <span class="input-group-btn">
                                                        <button id="btn-akt" class="btn btn-default" type="button" <?php echo $disabled; ?>>
                                                            <i class="fa fa-chevron-down"></i>
                                                        </button>
                                                    </span>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-sm-7 col-md-6 col-lg-7 col-xs-7">
                                            <label>&nbsp;</label>
                                            <div class="form-group">
                                                <input class="form-control n_need" readonly="readonly" id="kdakt-name" value="<?php if(isset($nama_activity)){ echo trim($nama_activity); } ?>">
                                            </div>
                                        </div>
                                    </div>
                                    <div class="separator">&nbsp;</div>
                                    <div class="row">
                                        <div class="col-sm-12 col-md-12 col-lg-12 col-xs-12">
                                            <div class="form-group">
                                                <label>Total</label>
                                                <div class="form-group">
                                                <input class="form-control n_need" readonly="readonly" id="total-id" name="total" style="text-align:right;height:60px;" value="<?php if(isset($total)){ echo $total; }else{ echo '0'; } ?>">
                                            </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <!--RIGHT COL-->
                                <div class="col-sm-6 col-md-6 col-lg-6 col-xs-6">
                                    <div class="row">
                                        <div class="col-sm-4 col-md-5 col-lg-4 col-xs-4">
                                            <div class="form-group">
                                                <label>Tanggal</label>
                                                <input <?php echo $disabled; ?> rid="date1" name="date1" class="form-control datetime" value="<?php if(isset($tgl_transaksi)){ echo $tgl_transaksi; }else{ echo date('d/m/Y'); }?>"/>
                                            </div>
                                        </div>
                                        <div class="col-sm-4 col-md-5 col-lg-4 col-xs-4">
                                            <div class="form-group">
                                                <label>Tgl Realisasi</label>
                                                <input <?php echo $disabled; ?> id="date2" readonly='readonly' name="date2" class="form-control " value="<?php if(isset($tgl_realisasi)){ echo $tgl_realisasi; }else{ echo '-';}?>"/>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row" style="display:none;">
                                        <div class="col-sm-4 col-md-4 col-lg-4 col-xs-4">
                                            <div class="form-group">
                                                <label>Bagian</label>
                                                <div class="input-group custom-search-form">
                                                    <input class="form-control" id="bagian-id" name="bagian-id" style="cursor:pointer !important; background-color:white !important;"  value="3" readonly="readonly">
                                                    <span class="input-group-btn">
                                                        <button id="btn-bagian" class="btn btn-default" type="button" <?php echo $disabled; ?>>
                                                            <i class="fa fa-chevron-down"></i>
                                                        </button>
                                                    </span>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-sm-6 col-md-8 col-lg-6 col-xs-6">
                                            <label>&nbsp;</label>
                                            <div class="form-group">
                                                <input class="form-control n_need" readonly="readonly" id="bagian-name" value="UMUM">
                                            </div>
                                        </div>
                                    </div>
                                    <div class="separator">&nbsp;</div>
                                    <div class="row">
                                        <div class="col-sm-4 col-md-4 col-lg-4 col-xs-4">
                                            <div class="form-group">
                                                <label>Transaksi</label>
                                                <div class="input-group custom-search-form">
                                                    <input class="form-control" id="trans-id" name="trans-id" style="cursor:pointer !important; background-color:white !important;" readonly="readonly" value="<?php if(isset($h_flag)){ echo $h_flag; }else{ echo '1'; } ?>">
                                                    <span class="input-group-btn">
                                                        <button id="btn-trans" class="btn btn-default" type="button" <?php echo $disabled; ?>>
                                                            <i class="fa fa-chevron-down"></i>
                                                        </button>
                                                    </span>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-sm-6 col-md-8 col-lg-6 col-xs-6">
                                            <label>&nbsp;</label>
                                            <div class="form-group">
                                                <input class="form-control n_need" readonly="readonly" id="trans-name" value="<?php if(isset($nama_transaksi)){ echo $nama_transaksi; }else{ echo 'Permohonan Penerimaan'; } ?>">
                                            </div>
                                        </div>
                                    </div>
                                    <div class="separator">&nbsp;</div>
                                    <div class="row">
                                        <div class="col-sm-12 col-md-12 col-lg-12 col-xs-12">
                                            <div class="form-group">
                                                <label>Keterangan</label>
                                                <div class="form-group">
                                                <textarea <?php echo $disabled; ?> id="keterangan-id" name="keterangan" class="form-control n_need" rows="2" style="resize: none;height:60px;"><?php if(isset($keterangan)){ echo $keterangan; } ?></textarea>
                                            </div>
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
                                                <input type="checkbox" id="check-all" name="check-all" value="check-all"/>
                                            </th>
                                            <th class="centering">No PP</th>
                                            <th>Keterangan</th>
                                            <th class="centering">Jumlah</th>
                                        </tr>
                                    </thead>
                                    <tbody id="tbl-input-trans">
                                        <?php if (isset($countDetail) && $countDetail > 0) { ?>
                                        <?php 
                                            foreach ($detail as $key => $value) {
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
                                            <td>
                                                <input id="chk-box<?php echo $key; ?>" type="checkbox"/>
                                                <div id="flag<?php echo $key; ?>" value="<?php echo $value->flag; ?>" class="flag"></div>
                                            </td>
                                            <td>
                                                <div class="input-group custom-search-form">
                                                    <input class="primary form-control field-container " id="input-kode-id<?php echo $key; ?>" name="kode[]" readonly="readonly" value="<?php echo $value->no_faktur; ?>">
                                                    <span class="input-group-btn">
                                                        <button <?php echo $disabled; ?> id="btn-kode<?php echo $key; ?>" class="btn btn-default" type="button">
                                                            <i class="fa fa-chevron-down"></i>
                                                        </button>
                                                    </span>
                                                </div>
                                                <input id="input-last-id<?php echo $key; ?>" name="last-data[]" class="form-control" style="display:none;" value="<?php echo $value->no_faktur; ?>">
                                            </td>
                                            <td><input id="input-ket-id<?php echo $key; ?>" name="ket[]" class="form-control field-container width-400" readonly="readonly" value="<?php echo $value->ket; ?>"></td>
                                            <td><input id="input-jmlh-id<?php echo $key; ?>" name="jumlah[]" class="form-control number-container width-195" value="<?php echo $value->jumlah; ?>" readonly="readonly" ></td>
                                        </tr>
                                        <?php } ?>
                                        <?php }else{ ?>
                                        <tr index="0">
                                            <td>
                                                <input id="chk-box0" type="checkbox"/>
                                                <div id="flag0" value="1" class="flag"></div>
                                            </td>
                                            <td>
                                                <div class="input-group custom-search-form">
                                                    <input class="main form-control field-container " id="input-kode-id0" name="kode[]" readonly="readonly">
                                                    <span class="input-group-btn">
                                                        <button id="btn-kode0" class="btn btn-default" type="button">
                                                            <i class="fa fa-chevron-down"></i>
                                                        </button>
                                                    </span>
                                                </div>
                                                <input id="input-last-id0" name="last-data[]" class="last form-control" style="display:none;">
                                            </td>
                                            <td><input id="input-ket-id0" name="ket[]" class="form-control field-container width-400" readonly="readonly"></td>
                                            <td><input id="input-jmlh-id0" name="jumlah[]" class="form-control number-container width-195" readonly="readonly" value="0"></td>
                                        </tr>
                                        <?php } ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-sm-12 col-md-12 col-lg-12 col-xs-12">
                                <p id="jml">Jumlah Baris : <?php if (isset($countDetail) && $countDetail > 0) { echo $countDetail; } else { echo '1'; } ?></p>
                            </div>
                        </div>
                        <div class="row lower-container">
                <div class="col-sm-2 col-md-4 col-lg-2 col-xs-3">
                    <div class="form-group">
                        <label>Diterima,</label>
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
                <div class="col-sm-2 col-md-4 col-lg-2 col-xs-3">
                    <div class="form-group">
                        <label>Disetujui,</label>
                        <div class="input-group custom-search-form">
                            <input <?php echo $disabled; ?> class="form-control" id="kode_npk2" name="kode_npk2" placeholder="NPK" value="<?php if(isset($kode_npk2)){ echo $kode_npk2; }?>">
                            <span class="input-group-btn">
                                <button <?php echo $disabled; ?> id="btn-npk2" class="btn btn-default btn-modal" type="button" url="<?php echo site_url('payroll/get_biodata_short'); ?>" label="LIST NPK" attr-required="#input-site-id" attr-coloumn="input-site-id" aattr-table="no_npk#nama#nama_jabatan" attr-target="npk_list2" attr-param="util_auth=1">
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
                <div class="col-sm-2 col-md-4 col-lg-2 col-xs-3">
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
                <div class="col-sm-2 col-md-4 col-lg-2 col-xs-3">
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
                <div class="col-sm-2 col-md-4 col-lg-2 col-xs-3">
                    <div class="form-group">
                        <label>Dibuat,</label>
                        <div class="input-group custom-search-form">
                            <input readonly class="form-control" id="kode_npk5" name="kode_npk5" placeholder="NPK" value="<?php if(isset($kode_npk5)){ echo $kode_npk5; }else{echo  $this->session->userdata['logged_in']['npk']; }?>">
                            <span class="input-group-btn">
                                <button disabled id="btn-npk5" class="btn btn-default btn-modal" type="button" url="<?php echo site_url('payroll/get_biodata_short'); ?>" label="LIST NPK" attr-required="#input-site-id" attr-coloumn="input-site-id" attr-table="no_npk#nama#nama_jabatan" attr-target="npk_list5" attr-param="util_auth=1">
                                    <i class="fa fa-chevron-down"></i>
                                </button>
                            </span>
                        </div>
                        <div class="form-group">
                            <label>&nbsp;</label>
                            <input class="form-control" id="nama_npk5" name="nama_npk5" value="<?php if(isset($nama_npk5)){ echo $nama_npk5; }else{echo  $this->session->userdata['logged_in']['nama']; }?>" placeholder="Nama" readonly="readonly">
                        </div>
                    </div>
                </div>
            </div>
                        <div class="row">&nbsp;</div>
                        <div class="row button-container">
                            <div class="col-sm-9 col-md-8 col-lg-9 col-xs-9">
                                <button <?php echo $disabled; ?> id="btn-add-row" type="button" class="btn btn-primary btn-sm" data-toggle="tooltip" data-placement="top" title="Tambah Baris" style="margin-right:20px;">
                                    <p class="fa fa-plus" style="margin:0 0 0px;"></p>
                                </button>
                                <button id="cetak-action" type="button" tipe="1" class="btn btn-primary btn-sm" data-toggle="tooltip" data-placement="top" url="<?php echo site_url("accounting/cetak_bukti_pengeluaran"); ?>/" title="Cetak ke Layar">
                                    <p class="fa fa-file-text" style="margin:0 0 0px;"></p>
                                </button>
                                <button id="btn-new" type="button" class="btn btn-primary btn-sm" url="<?php echo site_url('accounting/trans_bukti_pengeluaran'); ?>" data-toggle="tooltip" data-placement="top" title="Transaksi baru">
                                    <p class="fa fa-pencil" style="margin:0 0 0px;"></p>
                                </button>
                                <button <?php echo $disabled; ?> id="btn-delete" type="button" class="btn btn-danger btn-sm" data-toggle="tooltip" data-placement="top" title="Hapus transaksi">
                                    <p class="fa fa-trash-o" style="margin:0 0 0px;"></p>
                                </button>
                                <button <?php echo $disabled; ?> id="btn-simpan" type="button" class="btn btn-primary btn-sm" data-toggle="tooltip" data-placement="top" title="Simpan transaksi">
                                    <p class="fa fa-save" style="margin:0 0 0px;"></p>
                                </button>
                            </div>
                            <div class="col-sm-3 col-md-4 col-lg-3 col-xs-3">
                                <button <?php echo $disabled; ?> id="btn-hapus-trans" type="button" class="btn btn-danger btn-sm">Hapus Detail </button>
                                <button id="btn-batal-trans" type="button" class="btn btn-warning btn-sm">Batal Simpan</button>
                            </div>
                        </div>
                        <div class="row">&nbsp;</div>
            <!--             <div class="row">
                            <div class="col-sm-6 col-md-12 col-lg-6 col-xs-6">
                                <button id="btn-posting-bpu" type="button" class="btn btn-danger btn-sm width-200">Posting</button>
                                
                            </div>
                        </div> -->
                            <!--
                            <button id="btn-remove-row" type="button" class="btn btn-primary btn-sm" data-toggle="tooltip" data-placement="top" title="Hapus Baris">
                                <p class="fa fa-minus" style="margin:0 0 0px;"></p>
                            </button>
                            --> 
                            <!--<button type="button" class="btn btn-primary btn-sm" ><p class="fa fa-print" style="margin:0 0 0px;"></p></button>-->
                            <!--<button id="reset" type="reset" class="btn btn-danger" style="width:100px; margin-left:50%;">&nbsp;Reset </button>-->
                    </form>         
                </div>
            </div>

        </div>
    </div>                    
    
</div>

<!-- Modal -->
<div class="modal fade" id="global-modal" tabindex="-1" role="dialog" aria-labelledby="global-modal-label" aria-hidden="true">
    <div id="o-width" class="modal-dialog" style="width:680px;">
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
                <div class="modal-body" style="max-height:420px; overflow-y:auto; cursor:pointer;">
                    <table  class="table table-hover" id="global-sel-id" modal="">
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- /.modal -->