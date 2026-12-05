<?php 
    $disabled="";
    if (isset($h_flag) && $h_flag == '2'){
        $disabled = "disabled";
    }
?>
<!-- untuk commit -->
<!-- Page-Level Demo Scripts - Notifications - Use for reference -->

<script type="text/javascript">

var u_site = '<?php echo site_url("payroll/getSiteList"); ?>';
var u_akt = '<?php echo site_url("accounting/get_kode_aktivitas"); ?>';
var u_perk = '<?php echo site_url("accounting/get_kode_perkiraan"); ?>';
var u_lokasi = '<?php echo site_url("landclear/list_master_blok"); ?>';
var u_jenis = '<?php echo site_url("spk/load_jenis_kontrak"); ?>';
var u_npk = '<?php echo site_url("payroll/get_biodata_short"); ?>';
</script>

<script src="<?php echo base_url();?>js/main/main.js"></script>
<script>
// tooltip demo
$(document).ready(function() {
    load_masking();
    $(document).on('click',"input[id^='optionLokasi']" ,function() {
        var len = $('#tbl-input-trans').length;
        var sat = $('#tbl-input-trans tr:first').find('td:nth-child(4)').find('input:text').val();
        
        if (len > 1 && (sat != "-" || sat != "")) {
            jAlert('HAPUS DETAIL TERLEBIH DAHULU', 'Warning');
            return false;
        }
    });

    $("#btn-proses").click(function() {
        var site_id = $('#input-site-id').val();
        var month = $('#month').val();
        var year = $('#year').val();
        if (typeof site_id === "undefined" || site_id.length == 0) {
            jAlert('KODE PT KOSONG!','Warning');
            return false;
        }else{
            var url = '<?php echo site_url("spk/get_last_ppk"); ?>';
            var param = $.param({ 'site-id' : site_id });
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
                    var bagian = $('#bagian-id').val();
                    var kontrak = $('#kontrak-id').val();
                    var full_kode = zero.pad(no_akhir)+'/'+site+'/'+'ST'+'/'+kontrak+'/'+bagian+'/'+'1'+'/'+$('#month').val()+'-'+$('#year').val()+'.'+lokasi+'-'+user;
                    $('#nomer-id').val(full_kode);
                    $('#btn-proses').prop('disabled',true);
                }
            });    
        }
    });

    $("#btn-kontraktor").click(function() {
        showAllrow("global-sel-id");
        var len = $('#tbl-input-trans').length;
        var sat = $('#tbl-input-trans tr:first').find('td:nth-child(4)').find('input:text').val();
        var site_id = $('#input-site-id').val();

        if (typeof site_id === "undefined" || site_id.length == 0) {
            jAlert('KODE PT KOSONG!','Warning');
            return false;
        }else if (len > 1 && (sat != "-" || sat != "")) {
            jAlert('HAPUS DETAIL TERLEBIH DAHULU', 'Warning');
            return false;
        }else{
            showAllrow("global-sel-id");
            var url = '<?php echo site_url("spk/get_list_kontraktor"); ?>';
            var param = $.param({ 'site-id' : site_id });

            $.ajax({ // ajax call starts
                type : 'POST',
                url: url, // JQuery loads serverside.php
                dataType: 'json', // Choosing a JSON datatype
                data: param,
                success: function(data) // Variable data contains the data we get from serverside
                {   
                    var n = data.data.length;
                    var dor =  new Array;
                    if (n != 0) {
                        $('#global-modal-label').text('LIST KONTRAKTOR');
                        $('#global-sel-id').html('');
                        $('#global-sel-id').append('<tbody>');
                        var html = "";
                        $.each(data.data, function(i,row){
                            dor["kode_kontraktor"]   = $.trim(row.kode_kontraktor);
                            dor["nama_kontraktor"]   = $.trim(row.nama_kontraktor);
                            html += "<tr>";
                            html += "<td>"+dor["kode_kontraktor"]+"</td><td style='padding-left:55px;'>"+dor["nama_kontraktor"]+"</td>";
                            html += "</tr>"; 
                        });
                        $('#global-sel-id').attr('modal','kontraktor_list');
                        $('#global-sel-id').append(html);
                        $('#global-sel-id').append('</tbody>');
                        $('#global-modal').modal('show');
                        
                    }else{
                        jAlert('KONTRAKTOR LIST KOSONG!', 'Warning');
                    }
                }
            });
        }
    });

    

    $(document).on('click',"button[id^='btn-sakt']" ,function() {
        showAllrow("global-sel-id");
        var site_id = $('#input-site-id').val();
        var dept = $('#bagian-id').val();
        var kd_kontraktor = $('#kontraktor').val();
        var index = $(this).closest('tr').attr('index');

        if (typeof site_id === "undefined" || site_id.length == 0) {
            jAlert('KODE PT KOSONG!','Warning');
            return false;
        }else if (typeof kd_kontraktor === "undefined" || kd_kontraktor.length == 0) {
             jAlert('KODE KONTRAKTOR KOSONG!','Warning');
            return false;
        }else{
            showAllrow("global-sel-id");
            var url = '<?php echo site_url("accounting/get_aktivitas_list"); ?>';
            var param = $.param({ 'site-id' : site_id, 'dept' : dept, 'kd_kontraktor' : kd_kontraktor });
            
            $.ajax({ // ajax call starts
                type : 'POST',
                url: url, // JQuery loads serverside.php
                dataType: 'json', // Choosing a JSON datatype
                data: param,
                success: function(data) // Variable data contains the data we get from serverside
                {   
                    var n = data.data.length;
                    if (n != 0) {
                        $('#global-modal-label').text('LIST AKTIVITAS');
                        $('#global-sel-id').html('');
                        $('#global-sel-id').append('<tbody>');
                        var html = "";
                        var dor = new Array();
                        $.each(data.data, function(i,row){
                            dor["kode_activity"]    = $.trim(row.kode_activity);
                            dor["nama_activity"]    = $.trim(row.nama_activity);
                            dor["level"]        = $.trim(row.level);
                            dor["satuan"]       = $.trim(row.satuan);
                            dor["harga"]        = $.trim(row.harga);
                            if(dor["level"] == 1){
                                html+= '<tr style="background-color:#dff0d8; cursor:not-allowed;"><td>'+dor["kode_activity"]+'</td><td>'+dor["nama_activity"]+'</td><td>'+dor["level"]+'</td><td style="display:none;">'+dor["satuan"]+'</td><td style="display:none;">'+dor["harga"]+'</td></tr>';
                            }

                            if(dor["level"] == 2){
                                html+= '<tr style="background-color:#dff0d8; cursor:not-allowed;"><td>'+dor["kode_activity"]+'</td><td style="padding-left:25px;">'+dor["nama_activity"]+'</td><td>'+dor["level"]+'</td><td style="display:none;">'+dor["satuan"]+'</td><td style="display:none;">'+dor["harga"]+'</td></tr>';
                            }

                            if(dor["level"] == 3){
                                html+= '<tr style="background-color:#dff0d8; cursor:not-allowed;"><td>'+dor["kode_activity"]+'</td><td style="padding-left:45px;">'+dor["nama_activity"]+'</td><td>'+dor["level"]+'</td><td style="display:none;">'+dor["satuan"]+'</td><td style="display:none;">'+dor["harga"]+'</td></tr>';
                            }

                            if(dor["level"] == 4){
                                html+='<tr style="background-color:#dff0d8; cursor:not-allowed;"><td>'+dor["kode_activity"]+'</td><td style="padding-left:65px;">'+dor["nama_activity"]+'</td><td>'+dor["level"]+'</td><td style="display:none;">'+dor["satuan"]+'</td><td style="display:none;">'+dor["harga"]+'</td></tr>';
                            }

                            if(dor["level"] == 5){
                                html+='<tr><td>'+dor["kode_activity"]+'</td><td style="padding-left:85px;">'+dor["nama_activity"]+'</td><td>'+dor["level"]+'</td><td style="display:none;">'+dor["satuan"]+'</td><td style="display:none;">'+dor["harga"]+'</td></tr>';
                            }

                        });
                        $('#global-sel-id').attr('modal','akt_list'+index);
                        $('#global-sel-id').append(html);
                        $('#global-sel-id').append('</tbody>');
                        $('#global-modal').modal('show');
                        
                    }else{
                        jAlert('LIST AKTIVITAS KOSONG!', 'Warning');
                    }
                }
            });
        }
    });

    $(document).on('change', 'input[id^="masa"]' ,function() {
        var tanggal_mulai = $("#masa1").val();
        var tanggal_akhir = $("#masa2").val();
    
        var selisih = datediff(tanggal_mulai,tanggal_akhir,'days');
        if (tanggal_mulai == 0 || tanggal_akhir == 0) {
            jAlert("Tanggal tidak valid");
            $("#hari").val('0');
        }else{
            $("#hari").val(selisih);
        }
    });

    $(document).on('change', 'input[id^="input-qty-id"]',function() {
        var qty = $(this).autoNumeric('get');
        var harga =  $(this).closest('tr').find('input[id^="input-harga-id"]').autoNumeric('get');
        var total = parseFloat(qty)*parseFloat(harga);
        var total = total.toFixed(2);
        $(this).closest('tr').find('input[id^="input-total-id"]').autoNumeric('set',total);
        var id = $(this).closest('tr').attr('index');
        calculate_total(id);
    });

    $(document).on('change', 'input[id^="input-harga-id"]',function() {
        var id = $(this).closest('tr').attr('index');
        var harga = $(this).autoNumeric('get');
        var qty =  $(this).closest('tr').find('input[id^="input-qty-id"]').autoNumeric('get');
        var total = parseFloat(qty)*parseFloat(harga);
        var total = total.toFixed(2);
        $(this).closest('tr').find('input[id^="input-total-id"]').autoNumeric('set',total);
        calculate_total(id);
    });

    // mengembalikkan nilai ke max PO
    $(document).on('focusout',"input[id^='input-qty-id']" ,function() {
        var total = 0;
        var lokasi = $('input[id^="optionLokasi"]:checked').val();
        $('input[id^="input-total-id"]').each(function() {

            total += parseInt($(this).autoNumeric('get'));
        });

        // if(total>10000000 && lokasi != '1' ){
        //     $(this).val("0");      
        //     var id = $(this).closest('tr').attr('index');
        //     $(this).change();
           
        // }        
    });

    function calculate_total(id){
        var total = 0;
        var lokasi = $('input[id^="optionLokasi"]:checked').val();
        $('input[id^="input-total-id"]').each(function() {

            total += parseInt($(this).autoNumeric('get'));
        });

        // if(total>10000000 && lokasi != '1' ){

        //     jAlert("HARGA MELEBIHI NILAI MAXIMUM UNTUK SITE!", 'Warning');
        //     $("#input-qty-id"+id).val("0");
            
        //     return false;
        // }else{
             $("#terbilang-id").val(to_text(total));
            $('#total-id').autoNumeric('set',total);
        //}

    }

    $(document).on('click', '#global-sel-id tr' ,function() {
        var row = $(this).find('td').map(function() {
           return $(this).text();
        }).get();
        var modal = $('#global-sel-id').attr('modal');

        if (modal == 'site_list') {
            if (typeof row[0] !== "undefined" && row[1] != "") {
                $('#input-site-id').val($.trim(row[0]));
                get_site_name('<?php echo site_url("accounting/get_accounting_pt_name"); ?>',$.trim(row[0]),$.trim(row[1]));
                $('#global-modal').modal('hide');
            }
        }else if (modal == 'kontrak_list') {
            if (typeof row[0] !== "undefined") {
                $('#kontrak-id').val($.trim(row[0]));
                $('#kontrak-name').val($.trim(row[1]));
                $('#global-modal').modal('hide');
            }
        }else if (modal == 'bagian_list') {
            if (typeof row[0] !== "undefined") {
                $('#bagian-id').val($.trim(row[0]));
                $('#bagian-name').val($.trim(row[1]));
                $('#global-modal').modal('hide');
            }
        }else if (modal == 'kontraktor_list') {
            if (typeof row[0] !== "undefined") {
                $('#kontraktor').val($.trim(row[0]));
                $('#kontraktor-name').val($.trim(row[1]));
                $('#global-modal').modal('hide');
            }
        }else if (modal.indexOf('akt_list') >= 0) {
            if (typeof row[0] !== "undefined" && row[2] == '5') {
                var index = modal.replace('akt_list','');
                var val = $.trim(row[0]);
                var duplicate = false;
                var lokasi_now = $("#input-lokasi-id"+index).val();
                val = val+'_'+lokasi_now;
   
                $("input:text[id^='input-akt-id']").each(function() {
                    var previous = $.trim($(this).val());
                    var index_pre = $(this).closest('tr').attr('index');
                    var lokasi =$("#input-lokasi-id"+index_pre).val();
                    previous = previous+'_'+lokasi;

                    if(previous == val && index != index_pre){
                       duplicate=true;
                    }         
                });
                
                if(duplicate){
                    $('#input-akt-id'+index).val('-');
                    $('#input-last-id'+index).val('-');
                    $('#input-pekerjaan-id'+index).val('-');
                    $('#input-satuan-id'+index).val('-');
                    $('#input-harga-id'+index).val('-');          
                    jAlert('Lokasi dan pekerjaan Sudah dipakai!','Warning'); 
                }else{
                    $('#input-akt-id'+index).val($.trim(row[0]));
                    $('#input-last-id'+index).val($.trim(row[0]));
                    $('#input-pekerjaan-id'+index).val($.trim(row[1]));
                    $('#input-satuan-id'+index).val($.trim(row[3]));
                    $('#input-harga-id'+index).autoNumeric('set',$.trim(row[4]));
                    $('input[id^="input-qty-id"]').trigger("change");
                    $('input[id^="input-harga-id"]').trigger("change");
                }
                $('#global-modal').modal('hide');
                //set_harga_total();
                //$('#o-width').css('width','680px');
            }
        }else if (modal.indexOf('lokasi_list') >= 0) {
            if($.trim(row[2]) =='' || $.trim(row[2])=='-' || $.trim(row[2])=='null'){
                jAlert("Kode blok belum diproses potensi panen pada aplikasi GRL, Proses potensi terlebih dahulu","Warning");
            }else{
                if (typeof row[1] !== "undefined") {
                    var index = modal.replace('lokasi_list','');
                    var val = $.trim(row[0]);
                    var duplicate = false;
                    var akt_now = $("#input-akt-id"+index).val();
                    val = val+'_'+akt_now;

                    $("input:text[id^='input-lokasi-id']").each(function() {
                        var previous = $.trim($(this).val());
                        var index_pre = $(this).closest('tr').attr('index');
                        var akt =$("#input-akt-id"+index_pre).val();
                        previous = previous+'_'+akt;

                        if(previous == val && index != index_pre){
                           duplicate=true;
                        }         
                    });
                    
                    if(duplicate){
                        $("#input-lokasi-id"+index).val('-');  
                        $("#tm"+index).val('-');   
                        jAlert('Lokasi dan pekerjaan Sudah dipakai!','Warning'); 
                    }else{
                        $('#input-lokasi-id'+index).val($.trim(row[0]));
                        $('#tm'+index).val($.trim(row[2]));
                        $('#bulan_tanam'+index).val($.trim(row[3]));
                         $('#tahun_tanam'+index).val($.trim(row[4]));
                         $('#periode_panen'+index).val($.trim(row[5]));
                    }
                    
                    $('#global-modal').modal('hide'); 
                    //set_harga_total();
                    //$('#o-width').css('width','680px');
                    load_masking();
                }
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

function load_masking(){
    $('input[id^="input-total-id"],input[id^="input-qty-id"],input[id^="input-harga-id"],input[id^="input-total-id"],#total-id,#value-id').autoNumeric('init', {aSep: '.', aDec: ','});
}

function add_row(){
    var len = $('#tbl-input-trans tr:last').closest('tr').attr('index');
    var i = parseInt(len) + 1;
    var jum = parseInt(i)+1;
    var data = ['-','-','-','0','0','0','0','1','-','-',''];
    append_table(i,data);


    $('#jml').html('Jumlah Baris :'+jum);
    load_masking();
}

function reset_data(){
    $('#tbl-input-trans').html("");
    var data = ['-','-','-','0','0','0','0','1','-','-',''];
    append_table(0,data);

    $('#jml').html('Jumlah Baris :'+1);
    load_masking();
}

function append_table(x,data){
    $('#tbl-input-trans').append('<tr index="'+x+'">'
            +'<td>'
                +'<input id="chk-box'+x+'" type="checkbox"/>'
                +'<div id="flag'+x+'" value="'+data[7]+'" class="flag"></div>'
            +'</td>'
            +'<td>'
                +'<button id="btn-sync'+x+'" type="button" class="btn btn-sync btn-sm">'
                    +'<p id="sync'+x+'" class="fa  fa-rotate-right" style="margin:0 0 0px;"></p>'
                    +'<p id="de-sync'+x+'" class="fa  fa-refresh" style="margin:0 0 0px;display:none;" ></p>'
                +'</button>'
            +'</td>'
            +'<td>'
                +'<div class="input-group custom-search-form">'
                    +'<input class="form-control field-container" id="input-lokasi-id'+x+'" name="lokasi[]" readonly="readonly" value="'+data[0]+'">'
                    +'<span class="input-group-btn">'
                        +'<button id="btn-lokasi'+x+'" class="btn btn-default" type="button" attr="tm_convert">'
                            +'<i class="fa fa-chevron-down"></i>'
                        +'</button>'
                    +'</span>'
                    +'<input style="display:none;" id="tm'+x+'" name="tm[]" value="">'
                +'</div>'
            +'</td>'
            +'<td>'
                +'<div class="input-group custom-search-form">'
                    +'<input class="primary form-control field-container" id="input-akt-id'+x+'" name="akt[]" readonly="readonly" value="'+data[1]+'">'
                    +'<span class="input-group-btn">'
                        +'<button id="btn-sakt'+x+'" class="btn btn-default" type="button">'
                            +'<i class="fa fa-chevron-down"></i>'
                        +'</button>'
                    +'</span>'
                +'</div>'
                +'<input id="input-last-id'+x+'" name="last-code[]" class="last form-control" style="display:none;" value="'+data[1]+'">'
            +'</td>'
            +'<td><input id="input-pekerjaan-id'+x+'" name="pekerjaan[]" class="form-control field-container" readonly="readonly" value="'+data[2]+'"></td>'
            +'<td><input id="input-qty-id'+x+'" name="qty[]" class="form-control number-container" value="'+data[3]+'"></td>'
            +'<td><input id="input-satuan-id'+x+'" name="satuan[]" class="form-control field-container"  readonly="readonly" value="'+data[4]+'"></td>'
            +'<td><input id="input-harga-id'+x+'" name="harga[]" readonly="readonly" class="form-control number-container" value="'+data[5]+'"></td>'
            +'<td><input id="input-total-id'+x+'" name="total[]" readonly="readonly" class="form-control number-container" value="'+data[6]+'">'
                   +'<input type="hidden" id="bulan_tanam'+x+'"  name="bulan_tanam[]"  class="form-control detail   " style="text-align:right;" value="'+data[7]+'">'
                   +'<input type="hidden" id="tahun_tanam'+x+'"  name="tahun_tanam[]"  class="form-control detail   " style="text-align:right;" value="'+data[8]+'">'
                   +'<input type="hidden" id="periode_panen'+x+'"  name="periode_panen[]"  class="form-control detail   " style="width:150px;text-align:right;" value="'+data[9]+'">'
            +'</td>' 
        +'</tr>');
    load_masking();
}
</script>

<h1 class="page-header">Permohonan Perintah Kerja (PPK)</h1>
<h5><a href="<?php echo site_url('spk');?>">SPK & BAHP</a> / Permohonan Perintah Kerja</h5>
<div class="panel panel-default">
    <div class="panel-heading header-container">
        <div class="row">
            <div class="col-sm-12 col-md-12 col-lg-12 col-xs-12">
                <div class="form-inline">
                    <center>
                        <label style="font-size:24px;" class="header-label">
                        <h2 id="h_label3">Permohonan Perintah Kerja</h2></label>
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
        <form role="form" method="POST" action="<?php echo site_url('spk/proses_detail_ppk'); ?>" class="form-submit" name="" sync="sync">
        <!--##-->
        <div id="top-modul">
            <input id="modul" value="trans" style="display:none;"/>
            <input id="h_flag" value="<?php if(isset($h_flag)){ echo $h_flag; }else{ echo '1'; }?>" style="display:none;"/>
            <input id="method" name="method" value="insert:all" style="display:none;"/>
            <input id="u_delete" style="display:none;" value="<?php echo site_url("spk/trans_ppk"); ?>">
            <input id="user" style="display:none;" value="<?php echo $this->session->userdata['logged_in']['iduser']; ?>">
            <input id="month" style="display:none;" value="<?php echo date("m"); ?>">
            <input id="year" style="display:none;" value="<?php echo  date("Y"); ?>">
        </div>
        <!--##-->   
        <div class="row-fluid">
            <div id="head-modul">
                <!--LEFT COL-->
                <div class="col-sm-6 col-md-6 col-lg-6 col-xs-6">
                    <div class="pembungkus" style="margin-top:15px;">
                        <div class="row">
                            <div class="col-sm-12 col-md-12 col-lg-12 col-xs-12">
                                <div class="form-inline pembungkus-lokasi" style="float:left;">
                                    <label>Lokasi &nbsp;&nbsp;&nbsp;&nbsp;: </label>
                                    <div class="form-group">
                                    <?php 
                                    if (isset($k_lokasi_h)){
                                        if ($k_lokasi_h == 1) {
                                            $lokasi_1 = 'checked';
                                            $lokasi_2 = '';
                                        }else{
                                            $lokasi_1 = '';
                                            $lokasi_2 = 'checked';
                                        }
                                    ?>
                                        <label class="radio-inline">
                                            <input type="radio" name="optionLokasi" id="optionLokasi1" value="1" <?php echo $lokasi_1; ?>>HO
                                        </label>
                                        <label class="radio-inline">
                                            <input type="radio" name="optionLokasi" id="optionLokasi2" value="2" <?php echo $lokasi_2; ?>>SITE
                                        </label>
                                    <?php }else{ ?>
                                        <label class="radio-inline">
                                            <input type="radio" name="optionLokasi" id="optionLokasi1" value="1" >HO
                                        </label>
                                        <label class="radio-inline">
                                            <input type="radio" name="optionLokasi" id="optionLokasi2" value="2" checked>SITE
                                        </label>
                                    <?php } ?>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <!--RIGHT COL-->
                <div class="col-sm-6 col-md-6 col-lg-6 col-xs-6">
                    <div class="row">
                        <div class="col-sm-8 col-md-8 col-lg-3 col-xs-5">
                            <div class="form-group">
                                <label>Jenis Kontrak</label>
                                <div class="input-group custom-search-form">
                                    <input class="form-control" id="kontrak-id" name="kontrak-id" value="<?php if(isset($j_kontrak)){ echo $j_kontrak; }else{ echo 'SW'; }?>" readonly="readonly">
                                    <span class="input-group-btn">
                                        <button <?php echo $disabled; ?> id="btn-kontrak" class="btn btn-default" type="button">
                                            <i class="fa fa-chevron-down"></i>
                                        </button>
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!--MIDDLE COL-->
                <div class="col-sm-12 col-md-12 col-lg-12 col-xs-12">
                    <div class="separator">&nbsp;</div>
                    <div class="separator">&nbsp;</div>
                    <div class="row">
                        <div class="col-sm-5 col-md-5 col-lg-2 col-xs-3">
                            <div class="form-group">
                                <label>PT/SITE</label>
                                <div class="input-group custom-search-form">
                                    <input class="form-control" id="input-site-id" name="input-site-id" value="<?php if(isset($site_id)){ echo $site_id; } ?>" readonly="readonly">
                                    <span class="input-group-btn">
                                        <button <?php echo $disabled; ?> id="btn-site" class="btn btn-default" type="button">
                                            <i class="fa fa-chevron-down"></i>
                                        </button>
                                    </span>
                                </div>
                            </div>
                        </div>
                        <div class="col-sm-10 col-md-9 col-lg-10 col-xs-8">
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
                    <div class="separator">&nbsp;</div>
                    <div class="row">
                        <div class="col-sm-4 col-md-6 col-lg-4 col-xs-4">
                            <div class="form-group">
                                <label>Bagian</label>
                                <div class="input-group custom-search-form">
                                    <input class="form-control" id="bagian-id" name="bagian-id" value="<?php if(isset($dept)){ echo $dept; }else{ echo '3'; }?>" readonly="readonly">
                                    <span class="input-group-btn">
                                        <button <?php echo $disabled; ?> id="btn-bagian" class="btn btn-default" type="button">
                                            <i class="fa fa-chevron-down"></i>
                                        </button>
                                    </span>
                                </div>
                            </div>
                        </div>
                        <div class="col-sm-6 col-md-6 col-lg-6 col-xs-6">
                            <label>&nbsp;</label>
                            <div class="form-group">
                                <input class="form-control n_need" readonly="readonly" id="bagian-name" value="<?php if(isset($dept_name)){ echo $dept_name; }else{ echo 'UMUM'; } ?>">
                            </div>
                        </div>
                    </div>
                    <div class="separator">&nbsp;</div>
                    <div class="row">
                        <div class="col-sm-9 col-md-7 col-lg-9 col-xs-12">
                            <label>Nomor PPK.</label>
                            <input id="nomer-id" name="nomer-id" class="form-control" readonly="readonly" value="<?php if(isset($n_transaksi)){ echo $n_transaksi; } ?>" >
                        </div>
                        <div class="col-sm-2 col-md-2 col-lg-2 col-xs-2">
                            <label>&nbsp;</label>
                            <button id="btn-proses" type="button" class="btn btn-success btn-sm" <?php if(isset($n_transaksi)){ echo 'disabled="disabled"'; } ?>>Proses No PPK. </button>
                        </div>
                    </div>
                    <div class="separator">&nbsp;</div>
                    <div class="row">
                        <div class="col-sm-4 col-md-5 col-lg-4 col-xs-5">
                            <div class="form-group">
                                <label>Masa Kerja</label>
                                <input <?php echo $disabled; ?> id="masa1" name="masa1" class="form-control datetime" value="<?php if(isset($tgl_mulai)){ echo $tgl_mulai; }else{ echo date('d/m/Y'); }?>"/>
                            </div>
                        </div>
                        <div class="col-sm-4 col-md-5 col-lg-4 col-xs-5">
                            <div class="form-group">
                                <label>&nbsp;</label>
                                <input <?php echo $disabled; ?> id="masa2" name="masa2" class="form-control datetime" value="<?php if(isset($tgl_akhir)){ echo $tgl_akhir; }else{ echo date('d/m/Y'); }?>"/>
                            </div>
                        </div>
                        <div class="col-sm-4 col-md-5 col-lg-4 col-xs-3">
                            <div class="form-group">
                                <label>Hari Kalender</label>
                                <input id="hari" name="hari" class="form-control number-container" readonly="readonly" value="<?php if(isset($hari)){ echo $hari; }else{ echo '0'; }?>"/>
                            </div>
                        </div>
                    </div>
                    <div class="separator">&nbsp;</div>
                    <div class="row">
                        <div class="col-sm-12 col-md-12 col-lg-12 col-xs-12">
                            <label>Nama Proyek</label>
                            <input <?php echo $disabled; ?> name="proyek" class="form-control" value="<?php if(isset($n_proyek)){ echo $n_proyek; } ?>"/>
                        </div>
                    </div>
                </div>
                <!--RIGHT COL-->
                <div class="col-sm-6 col-md-6 col-lg-6 col-xs-6">
                    <div class="separator">&nbsp;</div>
                    <div class="row">
                        <div class="col-sm-4 col-md-5 col-lg-4 col-xs-5">
                            <div class="form-group">
                                <label>Tanggal PPK</label>
                                <input <?php echo $disabled; ?> id="input-date" name="input-date" class="form-control datetime" value="<?php if(isset($tgl_ppk)){ echo $tgl_ppk; }else{ echo date('d/m/Y'); }?>"/>
                            </div>
                        </div>
<!--                         <div class="col-sm-6 col-md-7 col-lg-6 col-xs-4">
                            <div class="form-group">
                                <label>Volume/Unit (Ha/Hm/Unit)</label>
                                <input <?php echo $disabled; ?> id="value-id" name="value-id" class="form-control number-container" value="0"/>
                            </div>
                        </div> -->
                    </div>
                    <div class="separator">&nbsp;</div>
                    <div class="row">
                        <div class="col-sm-6 col-md-5 col-lg-3 col-xs-5">
                            <div class="form-group">
                                <label>Kontraktor</label>
                                <div class="input-group custom-search-form">
                                    <input class="form-control" id="kontraktor" name="kontraktor" value="<?php if(isset($k_kontraktor)){ echo $k_kontraktor; } ?>" readonly="readonly">
                                    <span class="input-group-btn">
                                        <button <?php echo $disabled; ?> id="btn-kontraktor" class="btn btn-default" type="button">
                                            <i class="fa fa-chevron-down"></i>
                                        </button>
                                    </span>
                                </div>
                            </div>
                        </div>
                        <div class="col-sm-8 col-md-7 col-lg-8 col-xs-10">
                            <label>&nbsp;</label>
                            <div class="form-group">
                                <input class="form-control" readonly="readonly" id="kontraktor-name" value="<?php if(isset($n_kontraktor)){ echo $n_kontraktor; } ?>">
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-sm-12 col-md-12 col-lg-12 col-xs-12">
                            <label>Lokasi Pekerjaan</label>
                            <textarea <?php echo $disabled; ?> name="lokasi-pekerjaan" class="form-control n_need" rows="4" style="resize: none;height:104px;"><?php if(isset($l_pekerjaan)){ echo $l_pekerjaan; } ?></textarea>
                        </div>
                    </div>
                    <div class="separator">&nbsp;</div>
                </div>

                <!--MIDDLE COL-->
                <div class="col-sm-12 col-md-12 col-lg-12 col-xs-12">
                    <div class="separator">&nbsp;</div>
                    <div class="separator">&nbsp;</div>
                    <div class="row">
                        <div class="col-sm-8 col-md-8 col-lg-8 col-xs-8">
                            <label>Terbilang :</label>
                            <div class="form-group">
                                 <input id="terbilang-id" name="terbilang-id" readonly="readonly" class="form-control n_need" value="<?php if(isset($terbilang)){ echo '# '.$terbilang.' #'; }?>">
                            </div>
                        </div>
                        <div class="col-sm-4 col-md-4 col-lg-4 col-xs-4">
                            <label>Total :</label>
                            <div class="form-group">
                                 <input id="total-id" name="total-id" readonly="readonly" class="form-control number-container" value="<?php if(isset($t_head)){ echo $t_head; }else{ echo '0'; }?>">
                            </div>
                        </div>
                    </div>
                    <div class="separator">&nbsp;</div>
                </div>
            </div>

        </div>
        <div class="row">&nbsp;</div>
        <div class="col-sm-12 col-md-12 col-lg-12 col-xs-12" style="margin-top:20px;">
            <div class="row table-responsive" id="table-row">
                <table id="table-fixed" class="table table-bordered table-hover"  style="margin-bottom:-5px; width:1500px;">
                    <thead>
                        <tr>
                            <th style="width:10px;">
                                <input type="checkbox" id="check-all"/>
                            </th>
                            <th></th>
                            <th><center>Lokasi</center></th>
                            <th><center>Aktivitas</center></th>
                            <th><center>Perkerjaan</center></th>
                            <th><center>Qty</center></th>
                            <th><center>Satuan</center></th>
                            <th><center>Harga</center></th>
                            <th><center>Total</center></th>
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
                                <button <?php echo $disabled; ?> id="btn-sync<?php echo $key; ?>" type="button" class="btn btn-sync btn-sm" <?php echo $c; ?>>
                                    <p id="sync<?php echo $key; ?>" class="fa  fa-rotate-right" style="margin:0 0 0px;<?php echo $f1; ?>" ></p>
                                    <p id="de-sync<?php echo $key; ?>" class="fa  fa-refresh" style="margin:0 0 0px;<?php echo $f2; ?>" ></p>
                                </button>
                            </td>
                            <td class="col-sm-1 col-md-1 col-lg-1 col-xs-1">
                                <div class="input-group custom-search-form">
                                    <input class="form-control field-container width-120" id="input-lokasi-id<?php echo $key; ?>" name="lokasi[]" readonly="readonly" value="<?php echo $value->lokasi; ?>">
                                    <span class="input-group-btn">
                                        <button <?php echo $disabled; ?> id="btn-lokasi<?php echo $key; ?>" class="btn btn-default" type="button">
                                            <i class="fa fa-chevron-down"></i>
                                        </button>
                                    </span>
                                    <input style="display:none;" id="tm<?php echo $key; ?>" name="tm[]" value="<?php echo $value->tm; ?>">
                                </div>
                            </td>
                            <td  class="col-sm-4 col-md-4 col-lg-2 col-xs-2">
                                <div class="input-group custom-search-form">
                                  <input class="primary form-control field-container" id="input-akt-id<?php echo $key; ?>" name="akt[]" readonly="readonly" value="<?php echo trim($value->jenis_pekerjaan); ?>">
                                    <span class="input-group-btn">
                                        <button <?php echo $disabled; ?> id="btn-sakt<?php echo $key; ?>" class="btn btn-default" type="button">
                                            <i class="fa fa-chevron-down"></i>
                                        </button>
                                    </span>
                                </div>
                                <input id="input-last-id<?php echo $key; ?>" name="last-code[]" class="last form-control" style="display:none;" value="<?php echo $value->jenis_pekerjaan; ?>">
                            </td>
                            <td class="col-sm-4 col-md-4 col-lg-4 col-xs-4"><input id="input-pekerjaan-id<?php echo $key; ?>" name="pekerjaan[]" class="form-control field-container" readonly="readonly" value="<?php echo $value->nama_pekerjaan; ?>"></td>
                            <td class="col-sm-1 col-md-1 col-lg-1 col-xs-1"><input <?php echo $disabled; ?> id="input-qty-id<?php echo $key; ?>" name="qty[]" class="form-control number-container" value="<?php echo $value->quantity; ?>"></td>
                            <td class="col-sm-1 col-md-1 col-lg-1 col-xs-1"><input id="input-satuan-id<?php echo $key; ?>" name="satuan[]" class="form-control field-container"  readonly="readonly" value="<?php echo $value->satuan; ?>"></td>
                            <td class="col-sm-1 col-md-2 col-lg-1 col-xs-1"><input id="input-harga-id<?php echo $key; ?>" name="harga[]" readonly="readonly" class="form-control number-container" value="<?php echo $value->harga; ?>"></td> 
                            <td class="col-sm-1 col-md-2 col-lg-2 col-xs-1"><input id="input-total-id<?php echo $key; ?>" name="total[]" readonly="readonly" class="form-control number-container" value="<?php echo $value->harga_total; ?>">
                               <input type="hidden" id="bulan_tanam<?php echo $key;?>" readonly="readonly" name="bulan_tanam[]"  class="form-control detail" style="cursor:pointer !important;" value="<?php echo trim($value->bulan_tanam);?>" >
                               <input type="hidden" id="tahun_tanam<?php echo $key;?>" readonly="readonly" name="tahun_tanam[]"  class="form-control detail" style="cursor:pointer !important;" value="<?php echo trim($value->tahun_tanam);?>" >
                               <input type="hidden" id="periode_panen<?php echo $key;?>" readonly="readonly" name="periode_panen[]"  class="form-control detail" style="cursor:pointer !important;" value="<?php echo trim($value->periode_panen);?>" >
                            </td> 
                        </tr>
                        <?php } ?>
                        <?php }else{ ?>
                        <tr index="0">
                            <td>
                                <input id="chk-box0" type="checkbox"/>
                                <div id="flag0" value="1" class="flag"></div>
                            </td>
                            <td> 
                                <button id="btn-sync0" type="button" class="btn btn-sync btn-sm">
                                    <p id="sync0" class="fa  fa-rotate-right" style="margin:0 0 0px;"></p>
                                    <p id="de-sync0" class="fa  fa-refresh" style="margin:0 0 0px;display:none;" ></p>
                                </button>
                            </td>
                            <td class="col-sm-1 col-md-1 col-lg-1 col-xs-1">
                                <div class="input-group custom-search-form">
                                    <input class="form-control field-container width-120" id="input-lokasi-id0" name="lokasi[]" readonly="readonly" value="-">
                                    <span class="input-group-btn">
                                        <button id="btn-lokasi0" class="btn btn-default" type="button">
                                            <i class="fa fa-chevron-down"></i>
                                        </button>
                                    </span>
                                    <input style="display:none;" id="tm0" name="tm[]" value="">
                                </div>
                            </td>
                            <td class="col-sm-4 col-md-4 col-lg-2 col-xs-2">
                                <div class="input-group custom-search-form">
                                    <input class="primary form-control field-container" id="input-akt-id0" name="akt[]" readonly="readonly" value="-">
                                    <span class="input-group-btn">
                                        <button id="btn-sakt0" class="btn btn-default" type="button">
                                            <i class="fa fa-chevron-down"></i>
                                        </button>
                                    </span>
                                </div>
                                <input id="input-last-id0" name="last-code[]" class="last form-control" style="display:none;" value="-">
                            </td>
                            <td class="col-sm-4 col-md-4 col-lg-4 col-xs-4"><input id="input-pekerjaan-id0" name="pekerjaan[]" class="form-control field-container cursor-point" readonly="readonly" value="-"></td>
                            <td class="col-sm-1 col-md-1 col-lg-1 col-xs-1"><input id="input-qty-id0" name="qty[]" class="form-control number-container" value="0"></td>
                            <td class="col-sm-1 col-md-1 col-lg-1 col-xs-1"><input id="input-satuan-id0" name="satuan[]" class="form-control field-container"  readonly="readonly" value="0"></td>
                            <td class="col-sm-1 col-md-2 col-lg-1 col-xs-1"><input id="input-harga-id0" name="harga[]" readonly="readonly" class="form-control number-container" value="0"></td> 
                            <td class="col-sm-1 col-md-2 col-lg-2 col-xs-1"><input id="input-total-id0" name="total[]" readonly="readonly" class="form-control number-container" value="0">
                                <input type="hidden" id="bulan_tanam0" readonly="readonly" name="bulan_tanam[]"  class="form-control detail" style="cursor:pointer !important;" value="">
                                <input type="hidden" id="tahun_tanam0" readonly="readonly" name="tahun_tanam[]"  class="form-control detail" style="cursor:pointer !important;" value="">
                                <input type="hidden" id="periode_panen0" readonly="readonly" name="periode_panen[]"  class="form-control detail" style="cursor:pointer !important;" value="">
                            </td> 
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
        <div class="row">&nbsp;</div>
        <div class="row lower-container">
                <div class="col-sm-2 col-md-4 col-lg-2 col-xs-3">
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
                <div class="col-sm-2 col-md-4 col-lg-2 col-xs-3">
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
        <div class="row">&nbsp;</div>
        <div class="row button-container">
            <div class="col-sm-9 col-md-8 col-lg-9 col-xs-9">
                <button <?php echo $disabled; ?> id="btn-add-row" type="button" class="btn btn-primary btn-sm" data-toggle="tooltip" data-placement="top" title="Tambah Baris" style="margin-right:20px;">
                    <p class="fa fa-plus" style="margin:0 0 0px;"></p>
                </button>
                <button id="cetak-action" type="button" tipe="1" class="btn btn-primary btn-sm" data-toggle="tooltip" data-placement="top" url="<?php echo site_url("spk/cetak_ppk"); ?>/" title="Cetak ke Layar">
                    <p class="fa fa-file-text" style="margin:0 0 0px;"></p>
                </button>
                <button id="btn-new" type="button" class="btn btn-primary btn-sm" url="<?php echo site_url('spk/trans_ppk'); ?>" data-toggle="tooltip" data-placement="top" title="Transaksi baru">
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
                <button <?php echo $disabled; ?> id="btn-hapus-trans" type="button" class="btn btn-danger btn-sm">Hapus Detail</button>
                <button id="btn-batal-trans" type="button" class="btn btn-warning btn-sm" style="background-color:#C26304;">Batal Simpan</button>
            </div>
        </div>
        </form>         
    </div>
</div>

<!-- Modal -->
<div class="modal fade" id="global-modal" tabindex="-1" role="dialog" aria-labelledby="global-modal-label" aria-hidden="true" modal="">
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