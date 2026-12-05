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

$(document).ready(function() {
    load_masking();
   // populate_barang();
    option_transport();
    cek_produk($('#optionBarang0').val());

    $(document).on('change',"input[id^='total_jjg']" ,function() {
   
        var index = $(this).closest('tr').attr('index');
        var jjg = $(this).autoNumeric('get');
        var perhitungan =  $("#perhitungan"+index).val();
        berat = parseFloat(jjg) * parseFloat(perhitungan);
        berat = berat.toFixed(2)
        $('#bjr'+index).autoNumeric('set',berat);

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
                no_lokasi = $.trim(row[2]);
                $('#global-modal').modal('hide');
            }
        }else if (modal == 'do_list') {
            if (typeof row[0] !== "undefined") {
                $('#kode_do').val($.trim(row[0]));
                $('#global-modal').modal('hide');
            }
        }else if (modal.indexOf('list_lokasi') >= 0) {
            if($.trim(row[4]) =='' || $.trim(row[4])=='-' || $.trim(row[4])=='null'){
                jAlert("Kode blok belum diproses potensi panen pada aplikasi GRL, Proses potensi terlebih dahulu","Warning");
            }else{
                if (typeof row[0] !== "undefined") {
                    var index = modal.replace('list_lokasi','');
                    var list = new Array();

                    $("input[id^='lokasi']").each(function() {
                        var param = $(this).val();
                        list.push(param);
                    });

                    if(jQuery.inArray(row[0],list) != -1){
                        jAlert('Lokasi sudah dipakai!','Warning');
                        return false;
                    }

                    $('#lokasi'+index).val($.trim(row[0]));
                    $('#bulan'+index).val($.trim(row[2]));
                    $('#tahun'+index).val($.trim(row[3]));
                    $('#tm'+index).val($.trim(row[4]));
                    $('#perhitungan'+index).val($.trim(row[5]));
                    $('#global-modal').modal('hide');
                }
            }
        }else if (modal.indexOf('npk_list') >= 0) {
            if (typeof row[0] !== "undefined") {
                var index = modal.replace('npk_list','');
                $('#kode_npk'+index).val($.trim(row[0]));
                $('#nama_npk'+index).val($.trim(row[1]));
                $('#global-modal').modal('hide');
            }
        }else if (modal.indexOf('transportir_list') >= 0) {
            if (typeof row[0] !== "undefined") {
                var index = modal.replace('transportir_list','');
                $('#kode_transportir'+index).val($.trim(row[0]));
                $('#nama_transportir'+index).val($.trim(row[1]) + ' ==> ' +'@'+ $.trim(row[2]));
                $('#global-modal').modal('hide');
            }
        }
    });

    $(document).on('click',"input[id^='optionLokasi']" ,function() {
        var len = $('#table-body').length;
        var sat = $('#table-body tr:first').find('td:nth-child(4)').find('input:text').val();
        if (len > 1 || (sat != "" && sat != '-')) {
            jAlert("HAPUS DETAIL TERLEBIH DAHULU","Warning");
            return false;
        }else{
            reset_text_field(1);
        }
    })

    $(document.body).on('change','input:radio[name="optionTransportir"]' ,function() {
        option_transport();
    })

    $("#btn-do").click(function() {
        showAllrow("global-sel-id");
        var site_id = $('#kode_pt').val();

        if (typeof site_id === "undefined" || site_id.length == 0) {
            jAlert('KODE PT KOSONG!','Warning');
            return false;
        }

        $.ajax({ // ajax call starts
            url: '<?php echo site_url("sales/get_list_do"); ?>/'+site_id+'/1', // JQuery loads serverside.php
            dataType: 'json', // Choosing a JSON datatype
            data: null,
            success: function(data) // Variable data contains the data we get from serverside
            { 
                var dor     =   new Array;
                var n = data.doListData.length;
                if (n != 0) {
                    $('#global-modal-label').text('List DO.');
                    $('#global-sel-id').html('');
                    $('#global-sel-id').append('<tbody>');
                    var html = "";
                    $.each(data.doListData, function(i,row){
                        $('#global-sel-id').append('<tr><td>'+$.trim(row.no_do)+'</td></tr>');
                    });
                    $('#global-sel-id').append(html);
                    $('#global-sel-id').append('</tbody>');
                    $('#global-sel-id').attr('modal','do_list');
                    $('#global-modal').modal('show');
                }else{
                    jAlert('LIST DO KOSONG!', 'Warning');
                }
            }
        }); 
    });
     
    $("#btn-proses").click(function() {
        var site_id = $('#kode_pt').val();
        var no_akhir = 0;
        var no_do = $('#kode_do').val();

        if (typeof site_id === "undefined" || site_id.length == 0) {
            jAlert('KODE PT KOSONG!','Warning');
            return false;
        }else if (typeof no_do === "undefined" || no_do.length == 0) {
            jAlert('No DO KOSONG!','Warning');
            return false;
        }else{
            var url = '<?php echo site_url("sales/get_last_sj"); ?>/'+site_id;
            $.ajax({ // ajax call starts
                type : 'POST',
                url: url, // JQuery loads serverside.php
                dataType: 'json', // Choosing a JSON datatype
                data: null,
                success: function(data) // Variable data contains the data we get from serverside
                {   
                    var n = data.sjData.length;
                    var zero = new Padder(3);
                    if (n != 0) {
                        $.each(data.sjData, function(i,row){
                            no_akhir = parseInt(row.no_akhir)+1;
                        });
                    }else{
                        no_akhir = 1;
                    }

                    var zero2 = new Padder(2);
                    var user_id = zero2.pad($('#user').val());
                    var site_id = $('#kode_pt').val()

                    var lokasi = $('input[id^="optionLokasi"]:checked').val();
                    var full_kode = 'SJ.'+zero.pad(no_akhir)+'.'+lokasi+'/'+site_id+'/'+$('#month').val()+'-'+$('#year').val()+'.'+no_lokasi+'-'+user_id;
                    $('#kode_sj').val(full_kode);
                    $('#btn-proses').prop('disabled',true);

                    //prequitis proses nomer
                    $('#btn-pt').attr('disabled','disabled');
                    $('#btn-do').attr('disabled','disabled');

                    //call so heading
                    no_do = no_do.replace(/\//g,'_');
                    $.ajax({ // ajax call starts
                        url: '<?php echo site_url("sales/get_heading_do_by_sj"); ?>/'+no_do, // JQuery loads serverside.php
                        dataType: 'json', // Choosing a JSON datatype
                        data: null,
                        success: function(data) // Variable data contains the data we get from serverside
                        { 
                            
                            var dor     =   new Array;
                            var n = data.data.length;
                            if (n != 0) {
                                $.each(data.data, function(i,row){
                                    $('#kode_suplier').val(row.kode_buyer);
                                    $('#nama_suplier').val(row.nama_suplier);

                                    if(row.jns_pengiriman == 'Loco') {
                                        $('#transportir1').attr('disabled',true);
                                        $('#transportir2').attr('disabled',true);
                                        $('#transportir3').attr('checked',true);                                            
                                    } else {
                                        $('#transportir1').attr('checked',true);
                                        $('#transportir3').attr('disabled',true);   
                                    }
                                });
                                
                            }
                            option_transport();
                            load_data();
                        }
                    }); 
                }
            });
        }
    });

    $(document).on('keyup',"#bruto,#tarra" ,function() {
        weight_calculation();
    });

    $('#get_bruto,#get_tarra').click(function(event) {  //on click 
        var url = '<?php echo site_url("/tool/get_weight_spb") ; ?>';
        var id = $(this).attr('id');
        $.ajax({ // ajax call starts
            type : 'POST',
            url: url, // JQuery loads serverside.php
            dataType: 'json', // Choosing a JSON datatype
            data: null,
            success: function(out) // Variable data contains the data we get from serverside
            {  
                var status = out.status;
                if(status == true) {
                    var weight = out.data;
                    if(id == 'get_bruto'){
                        $('#bruto').autoNumeric('set',weight).change();
                        weight_calculation();
                    }else{
                        $('#tarra').autoNumeric('set',weight).change();
                    }
                } else {
                    jAlert('Koneksi Bermasalah!','Warning');    
                }
                
            }
        }); 
       
    });

//end//
});


var no_lokasi = 0;
// tooltip demo
function load_masking(){
    $('input[id^="chk-box"]').removeAttr("disabled");
    $('input[id^="bjr"],input[id^="brondolan"],input[id^="total_jjg"],input[id^="berat"],input[id^="bjr"],#bruto,#tarra,#ffa,#moist').autoNumeric('init', {aSep: '.', aDec: ','});  //#total_heading,#bruto,#tarra,#potongan,#bersih,#harga
    $('#dirt').autoNumeric('init', {aSep: '.', aDec: ',',mDec: '3'});
    $('#waktu_kirim,#waktu_datang').timeEntry({show24Hours: true});
    $('input[id^="bulan"]').attr('maxlength','2');
    $('input[id^="tahun"]').attr('maxlength','4');
}

function reset_text_field(level){
    if (level == '1') {
        $('#kode_pt').val('');
        $('#nama_pt').val('');
    }

    $('#kode_do').val('');
    $('#kode_sj').val(''); 
    $('#kode_suplier').val('');
    $('#nama_suplier').val('');
    $('#total_heading').autoNumeric('set','0');
    reset_data();
}

/*function calculate(){
    var bruto = $('#bruto').autoNumeric('get')
    var tarra = $('#tarra').autoNumeric('get')
    var potongan = $('#potongan').autoNumeric('get')
    var bersih = parseFloat(bruto)-parseFloat(tarra)-parseFloat(potongan);
    $('#bersih').autoNumeric('set', bersih);
    calculateHarga();
}

function calculateHarga(){
    var bersih = $('#bersih').autoNumeric('get')
    var harga = $('#harga').autoNumeric('get')
    var total = parseFloat(bersih)*parseFloat(harga);
    $('#total_heading').autoNumeric('set', total);
}*/

function manage_opt_brg(){
    $("input[id^='optionBarang']").each(function(x,cow) {
        if($(this).val() != '1'){
            $("#btn-lokasi"+x).attr('disabled','disabled');
            $("#bulan"+x).attr('disabled','disabled');
            $("#tahun"+x).attr('disabled','disabled');
            $("#total_jjg"+x).attr('disabled','disabled');
            $("#brondolan"+x).attr('disabled','disabled');
            $("#brondolan").attr('disabled','disabled');

            if($(this).val() == '2') {
                $("#kode_hiddenb"+x).val('2');
            } else if($(this).val() == '3') {
                $("#kode_hiddenb"+x).val('3');
            } else if($(this).val() == '4') {
                $("#kode_hiddenb"+x).val('4');
            } else {
                $("#kode_hiddenb"+x).val('5');
            }
        } else {
            $("#btn-lokasi"+x).removeAttr('disabled','disabled');
            $("#bulan"+x).removeAttr('disabled','disabled');
            $("#tahun"+x).removeAttr('disabled','disabled');
            $("#total_jjg"+x).removeAttr('disabled','disabled');
            $("#brondolan"+x).removeAttr('disabled','disabled');
            $("input[id^='brondolan']").removeAttr('disabled','disabled');
            $("#kode_hiddenb"+x).val('1');
        }
    });
}

function add_row(){
    var len = $('#table-body tr:last').closest('tr').attr('index');
    var i = parseInt(len) + 1;
    var kode_produk = $('#optionBarang0').val();
    var nama_produk = $('#nama_produk0').val();

    var _data = [nama_produk,kode_produk,'-','-','0','0','0','','0','0','','1'];
    append_table(i,_data);

    var jum = parseInt(i)+1;
    $('#jml').html('Jumlah Baris :'+jum);
    load_masking();

    //populate_barang();
}

function option_transport() {
    if($('input[name=optionTransportir][value=1]:checked').length == 1) {
            $('#transport1').show();
            $('#transport2').hide();
            $('#transport3').hide();
        } else if($('input[name=optionTransportir][value=2]:checked').length == 1) {
            $('#transport2').show();
            $('#transport3').hide();
            $('#transport1').hide();
        } else {
            $('#transport3').show();
            $('#transport2').hide();
            $('#transport1').hide();
        }
}

function remove_row(){
    $('input[id^="chk-box"]:checked').closest('tr').remove();
    if ($('input[id^="chk-box"]').closest('table tr').length == 0) {
        reset_data();
    };

    var len = $('#table-body tr').length;
    var jum = parseInt(len);
    $('#jml').html('Jumlah Baris :'+jum);
}

function reset_data(){
    $('#table-body').html("");
    var _data = ['-','1','-','-','0','0','0',bjr,'0','0','','1'];
    append_table(0,_data);

    $('#jml').html('Jumlah Baris :'+1);
    load_masking();
}

function complete_transaction(){
    $('.form-submit :input').not('#btn-batal,#btn-new,button[id^="btn-print"]').attr('disabled','disabled');
    $('#blok-key').show();
    $("button[id^='btn-sync']").each(function(){
        var id = $(this).attr('id');
        update_notlock('#'+id,2);
    });

    $(".primary-key").each(function(){
        var value = $(this).val();
        $(this).next().val(value);
    });
}

function reset_transaction(){
    $('.form-submit :input').not('#btn-proses').removeAttr('disabled');
    $('#blok-key').hide();
    $("button[id^='btn-sync']").each(function(){
        var id = $(this).attr('id');
        update_notlock('#'+id,1);
        manage_opt_brg();
    });

}

function replicate_hidden(button){
    $(button).closest('tr').find('.primary-key').each(function(){
        var value = $(this).val();
        $(this).closest('td').find('.hidden-key').val(value);
    });
    
}

function append_table(i,data){  
    var chk_id       = 'chk-box'+i;
    var sync_id      = "btn-sync"+i;
    var icon1        = "sync"+i;
    var icon2        = "de-sync"+i;

    var last_ida     = 'kode_hiddena'+i;
    
    var optionBarang = 'optionBarang'+i;
    var nama_produk  = 'nama_produk'+i;

    var lokasi       = 'lokasi'+i;
    var btn_lokasi   = 'btn-lokasi'+i;
    var bln          = 'bulan'+i;
    var tahun        = 'tahun'+i;
    var total        = 'total_jjg'+i;
    var berat        = 'berat'+i;
    var ket          = 'keterangan'+i;
    
    var flag_id = 'flag'+i;
    var brondolan = 'brondolan'+i;
    $('#table-body').append('<tr index="'+i+'">'
        +'<td>'
            +'<input id="'+chk_id+'" type="checkbox"/>'
            +'<div id="'+flag_id+'" value="'+data[11]+'" class="flag"></div>'
        +'</td>'
        +'<td>' 
            +'<button id="btn-sync'+i+'" type="button" class="btn btn-sync btn-sm" attr-coloumn="kode_pt#kode_sj#kode_do#tgl_transaksi" attr-data="#head-modul :input">'
                +'<p id="'+icon1+'" class="fa  fa-rotate-right" style="margin:0 0 0px;"></p>'
                +'<p id="'+icon2+'" class="fa  fa-refresh" style="margin:0 0 0px;display:none;" ></p>'
            +'</button>'
        +'</td>'
        +'<td style="width:170px;">'
            +'<input readonly id="'+nama_produk+'" class="form-control" value="'+data[0]+'">'            
            +'<input type="hidden" id="'+optionBarang+'" name="optionBarang[]" class="form-control" value="'+data[1]+'">'
        +'</td>'
        +'<td style="width:140px;">'
            +'<div class="input-group custom-search-form">'
                +'<input class="form-control primary-key" id="'+lokasi+'" name="lokasi[]" readonly="readonly" value="'+data[2]+'">'
                +'<input id="'+last_ida+'" name="kode_hiddena[]" class="hidden-key form-control" style="display:none;" value="'+data[2]+'">'
                +'<span class="input-group-btn">'
                    +'<button id="btn-lokasi'+i+'" class="btn btn-default btn-modal" type="button" url="<?php echo site_url('landclear/list_master_blok'); ?>" label="List Lokasi" attr-required="#kode_pt" attr-param="optionJenis=2&is_marihat=1" attr-coloumn="kode_pt" attr-table="kode_identitas#kode_blok#bulan_tanam#tahun_tanam#tm#perhitungan" attr-target="list_lokasi'+i+'" attr-option="3">'
                        +'<i class="fa fa-chevron-down"></i>'
                    +'</button>'
                +'</span>'
                +'<input id="perhitungan'+i+'" name="perhitungan[]" class="hidden-key form-control" style="display:none;">'
            +'</div>'
        +'</td>'
        +'<td style="width:80px;"><input readonly="readonly" id="tm'+i+'" name="tm[]" class="form-control" value="'+data[3]+'"></td>'
        +'<td style="width:60px;"><input id="'+bln+'" name="bulan[]" class="form-control" placeholder="bulan" value="'+data[4]+'"></td>'
        +'<td style="width:80px;"><input id="'+tahun+'" name="tahun[]" class="form-control" type="text" placeholder="tahun" value="'+data[5]+'"/></td>'
        +'<td><input id="'+total+'" name="total[]" value="'+data[6]+'" class="form-control number-field" type="text"/></td>'
        +'<td><input readonly="readonly" id="bjr'+i+'" name="bjr[]" value="'+data[7]+'" class="form-control number-field" type="text"/></td>'
        +'<td><input id="'+berat+'" name="berat[]" value="'+data[8]+'" class="form-control number-field" value="0" type="text"/></td>'
        +'<td><input id="'+brondolan+'" name="brondolan[]" value="'+data[9]+'" class="form-control number-field" value="0" type="text"/></td>'
        +'<td><input id="'+ket+'" name="ket[]" value="'+data[10]+'" class="form-control" type="text"/></td>'
    +'</tr>');
    manage_opt_brg();
}

function load_data(){
    var site_id = $('#kode_pt').val();
    var no_do = $('#kode_do').val();
    no_do = no_do.replace(/\//g,'_');

    var no_sj = $('#kode_sj').val();
    no_sj = no_sj.replace(/\//g,'_');

    if (site_id.length > 0 && no_do.length > 0 ) {
        $.ajax({ // ajax call starts
            url: '<?php echo site_url("sales/get_detail_do_by_sj"); ?>/'+no_do+'/'+'', // JQuery loads serverside.php
            dataType: 'json', // Choosing a JSON datatype
            data: null,
            success: function(data) // Variable data contains the data we get from serverside
            { 
                var dor = new Array;
                var n = data.doDetail.length;
                if (n != 0) {
                    $('#table-body').html('');
                    $.each(data.doDetail, function(i,row){
                        $('#table-body').html("");
                        var data = [row.nama_produk,row.jenis_barang,'-','-','0','0','0','','0','0','',row.flag];
                        append_table(0,data);
                        jns_produk = row.jenis_barang;
                    });

                    cek_produk(jns_produk);
                    $('#jml').html('Jumlah Baris :'+n);
                    load_masking();
                }else{
                    jAlert("DATA KOSONG!","Warning");
                    reset_data();
                }
            }
        });
    }
}

function cek_produk(jns_produk) {
    if(jns_produk == '1') {
        $('#weight').hide();
        $('#btn_weight').hide();
        $('#mutu').hide();
        $('.no_seg').hide();
        $('.jd').hide();
    } else {
        $('#weight').show();
        $('#btn_weight').show();
        $('#mutu').show();
        $('.no_seg').show();
        $('.jd').show();
        $('#no_segel').focus();
        $('input[id^="berat"]').attr('readonly','readonly');
        $('#btn-add-row').attr('disabled','disabled');
    }
}

function weight_calculation() {
    //debugger;
    var netto = 0;
    var bruto = parseFloat($('#bruto').autoNumeric('get'));
    var tarra = parseFloat($('#tarra').autoNumeric('get'));
    if(bruto > 0) {
        netto = bruto-tarra;
    }
    $('#berat0').autoNumeric('set', netto);
}

</script>

<h1 class="page-header">Slip Pengantar Barang</h1>
<h5><a href="<?php echo site_url('sales');?>">Sales</a> / Slip Pengantar Barang</h5>
<div class="panel panel-default">
    <div class="panel-heading header-container">
        <div class="row">
            <div class="col-sm-12 col-md-12 col-lg-12 col-xs-12">
                <div class="form-inline">
                    <center>
                        <label style="font-size:24px;" class="header-label">Slip Pengantar Barang</label>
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
        <form role="form" method="POST" action="<?php echo site_url('sales/proses_detail_sj'); ?>"  class="form-submit" name="" sync="sync">
            <!--##-->
            <div id="top-modul">
                <input id="modul" value="trans" style="display:none;"/>
                <input id="h_flag" value="<?php if(isset($h_flag)){ echo $h_flag; }else{ echo '1'; }?>" style="display:none;"/>
                <input id="method" name="method" value="insert:all" style="display:none;"/>
                <input id="u_delete" style="display:none;" value="<?php echo site_url("sales/trans_slip_jalan"); ?>">
                <input id="user" style="display:none;" value="<?php echo $this->session->userdata['logged_in']['iduser']; ?>">
                <input id="month" style="display:none;" value="<?php echo date("m"); ?>">
                <input id="year" style="display:none;" value="<?php echo  date("Y"); ?>">
            </div>
            <!--##--> 
            <div id="head-modul">
                <div class="row-fluid">
                    <!--TOP COL-->
                    <div class="col-sm-12 col-md-12 col-lg-12 col-xs-12">
                        <div class="pembungkus">
                            <div class="row">
                                <div class="col-sm-12 col-md-12 col-lg-12 col-xs-12">
                                    <div class="form-inline pembungkus-lokasi" style="float:left;">
                                        <label>Domisili : </label>
                                        <?php 
                                        $lokasi_1 = '';
                                        $lokasi_2 = 'checked';
                                        if (isset($lokasi)){
                                            if ($lokasi == 1) {
                                                $lokasi_1 = 'checked';
                                                $lokasi_2 = '';
                                            }
                                        }
                                        ?>
                                            <label class="radio-inline">
                                                <input <?php echo $disabled; ?> type="radio" name="optionLokasi" id="optionLokasi1" value="1" <?php echo $lokasi_1; ?>>HO
                                            </label>
                                            <label class="radio-inline">
                                                <input <?php echo $disabled; ?> type="radio" name="optionLokasi" id="optionLokasi2" value="2" <?php echo $lokasi_2; ?>>SITE
                                            </label>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="separator">&nbsp;</div>
                        <div class="row">
                            <div class="col-sm-2 col-md-3 col-lg-2 col-xs-2">
                                <label>PT / SITE</label>
                                <div class="input-group custom-search-form">
                                    <input class="form-control" readonly="readonly" id="kode_pt" name="kode_pt" value="<?php if(isset($kode_pt)){ echo $kode_pt; } ?>">
                                    <span class="input-group-btn">
                                        <button <?php echo $disabled; ?> id="btn-pt" class="btn btn-default btn-modal" type="button" url="<?php echo site_url('accounting/list_site'); ?>" label="PT/SITE" attr-option="1" attr-table="kode_pt#no_lokasi#area#nama_pt#option_level" attr-hidden="no_lokasi#option_level" attr-target="site_list">
                                            <i class="fa fa-chevron-down"></i>
                                        </button>
                                    </span>
                                </div>
                            </div>
                            <div class="col-sm-10 col-md-9 col-lg-10 col-xs-10">
                                <label>&nbsp;</label>
                                <div class="form-group">
                                   <input class="form-control n_need" readonly="readonly" id="nama_pt" value="<?php if(isset($site['nama_pt'])){ echo $site_fullname." - ".$site['nama_pt']; } ?>">
                                </div>
                            </div>
                        </div>
                        <div class="separator">&nbsp;</div>
                    </div>
                    <!--LEFT COL-->
                    <div class="col-sm-6 col-md-6 col-lg-6 col-xs-6">
                        <div class="separator">&nbsp;</div>
                        <div class="row">
                            <div class="col-sm-4 col-md-4 col-lg-4 col-xs-4">
                                <div class="form-group">
                                    <label>Tanggal</label>
                                    <input id="tgl_transaksi" name="tgl_transaksi" class="form-control datetime" value="<?php if(isset($tgl_sj)){ echo $tgl_sj; }else{ echo date('d/m/Y'); }?>" <?php echo $disabled; ?>/>
                                </div>
                            </div>
                            <div class="col-sm-8 col-md-8 col-lg-8 col-xs-8 no_seg" style="display:none">
                                <div class="form-group">
                                    <label>Nomor Segel</label>
                                    <input id="no_segel" name="no_segel" class="form-control" value="<?php if(isset($no_segel)){ echo $no_segel; }else{ echo ''; }?>" <?php echo $disabled; ?>/>
                                </div>
                            </div>
                        </div>
                        <div class="separator">&nbsp;</div>
                        <div class="row">
                            <div class="col-sm-9 col-md-7 col-lg-9 col-xs-9">
                                <label>Nomor DO.</label>
                                <div class="input-group custom-search-form">
                                    <input id="kode_do" name="kode_do" class="form-control" readonly="readonly" value="<?php if(isset($no_do)){ echo $no_do; } ?>">
                                    <span class="input-group-btn">
                                        <button id="btn-do" class="btn btn-default proses" type="button" <?php if(isset($no_do)){ echo 'disabled="disabled"'; } ?>>
                                            <i class="fa fa-chevron-down"></i>
                                        </button>
                                    </span>
                                </div>
                            </div>
                        </div>
                        <div class="separator">&nbsp;</div>
                        <div class="row">
                            <div class="col-sm-9 col-md-7 col-lg-9 col-xs-9">
                                <label>Nomor SJ.</label>
                                <input id="kode_sj" name="kode_sj" class="form-control" readonly="readonly" value="<?php if(isset($no_sj)){ echo $no_sj; } ?>">
                            </div>
                            <div class="col-sm-2 col-md-2 col-lg-2 col-xs-2">
                                <label style="visibility:hidden;">empty&nbsp;</label>
                                <button id="btn-proses" type="button" class="btn btn-success btn-sm proses" <?php if(isset($no_sj)){ echo 'disabled="disabled"'; } ?>>Proses No SJ. </button>
                            </div>
                        </div>
                        <div class="separator">&nbsp;</div>
                        <div class="separator">&nbsp;</div>
                        <div class="row" style="display:none" id="weight">
                            <div class="col-sm-3 col-md-3 col-lg-3 col-xs-3">
                                <label style="font-size:large;color:red;">Berat Tarra. (Kg)</label>
                                <input id="tarra" name="_tarra" class="form-control" style="display:inline;font-size:25px;height:50px;text-align:right;" <?php echo $disabled; ?> value="<?php echo (isset($_tarra) ? $_tarra : '0') ?>">
                            </div>
                            <div class="col-sm-3 col-md-3 col-lg-3 col-xs-3">
                                <label style="font-size:large;color:red;visibility:hidden;">.</label>
                                <input class="form-control" style="display:inline;font-size:25px;height:60px;text-align:right;visibility:hidden;">
                            </div>
                            <div class="col-sm-3 col-md-3 col-lg-3 col-xs-3">
                                <label style="font-size:large;color:red;">Berat Bruto. (Kg)</label>
                                <input id="bruto" name="_bruto" class="form-control" style="display:inline;font-size:25px;height:50px;text-align:right;" <?php echo $disabled; ?> value="<?php echo (isset($_bruto) ? $_bruto : '0') ?>">
                            </div>
                        </div>
                        <div class="row" style="display:none" id="btn_weight">
                            <div class="col-sm-3 col-md-3 col-lg-3 col-xs-3">
                                <label style="margin-top:15px;margin-left:-8px">&nbsp;</label>
                                <button id="get_tarra" type="button" class="btn btn-danger btn-sm" <?php if(isset($no_sj)){ echo 'disabled="disabled"'; } ?>>Get Weight Tarra</button>
                            </div>
                            <div class="col-sm-3 col-md-3 col-lg-3 col-xs-3">
                                <label style="margin-left:-8px;visibility:hidden;">&nbsp;</label>
                                <button type="button" class="btn btn-danger btn-sm" style="visibility:hidden;"></button>
                            </div>
                            <div class="col-sm-3 col-md-3 col-lg-3 col-xs-3">
                                <label style="margin-top:15px;margin-left:-8px">&nbsp;</label>
                                <button id="get_bruto" type="button" class="btn btn-danger btn-sm" <?php if(isset($no_sj)){ echo 'disabled="disabled"'; } ?>>Get Weight Bruto</button>
                            </div>
                        </div>
                        <div class="separator">&nbsp;</div>
                        <div class="separator">&nbsp;</div>
                        <div class="separator">&nbsp;</div>
                        <div class="row" style="display:none" id="mutu">
                            <div class="col-sm-3 col-md-3 col-lg-3 col-xs-3">
                                <label>FFA (%)</label>
                                <input id="ffa" name="ffa" class="form-control" style="text-align:right" value="<?php echo (isset($ffa) ? $ffa : '0') ?>" <?php echo $disabled; ?>>
                            </div>
                            <div class="col-sm-3 col-md-3 col-lg-3 col-xs-3">
                                <label>MOIST (%)</label>
                                <input id="moist" name="moist" class="form-control" style="text-align:right" value="<?php echo (isset($moist) ? $moist : '0') ?>" <?php echo $disabled; ?>>
                            </div>
                            <div class="col-sm-3 col-md-3 col-lg-3 col-xs-3">
                                <label>DIRT (%)</label>
                                <input id="dirt" name="dirt" class="form-control" style="text-align:right" value="<?php echo (isset($dirt) ? $dirt : '0') ?>" <?php echo $disabled; ?>>
                            </div>
                        </div>
                    </div>
                    <!--RIGHT COL-->
                    <div class="col-sm-6 col-md-6 col-lg-6 col-xs-6">
                        <div class="pembungkus">
                            <div class="row">
                                <div class="col-sm-4 col-md-4 col-lg-4 col-xs-4">
                                    <label>Supplier</label>
                                    <div class="form-group">
                                        <input id="kode_suplier" name="kode_suplier" readonly="readonly" class="form-control n_need"  value="<?php if(isset($kode_buyer)){ echo $kode_buyer; } ?>">
                                    </div>
                                </div>
                                <div class="col-sm-8 col-md-8 col-lg-8 col-xs-8">
                                    <label>&nbsp;</label>
                                    <div class="form-group">
                                        <input id="nama_suplier" name="nama_suplier" class="form-control n_need" readonly="readonly"  value="<?php if(isset($nama_suplier)){ echo $nama_suplier; } ?>">
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-sm-4 col-md-4 col-lg-4 col-xs-4 jd" style="display:none">
                                    <label>Jam Datang</label>
                                    <div class="form-group">
                                        <input id="waktu_datang" name="waktu_datang" class="form-control n_need" value="<?php if(isset($jam_datang)){ echo $jam_datang; }else{ echo '07:00'; } ?>" <?php echo $disabled; ?>/>
                                    </div>
                                </div>
                                <div class="col-sm-4 col-md-4 col-lg-4 col-xs-4">
                                    <label>Jam Berangkat</label>
                                    <div class="form-group">
                                        <input id="waktu_kirim" name="waktu_kirim" class="form-control n_need" value="<?php if(isset($jam_berangkat)){ echo $jam_berangkat; }else{ echo '07:00'; } ?>" <?php echo $disabled; ?>/>
                                    </div>
                                </div>
                            </div>
                            <br>
                            <?php 
                                $jenis_1 = 'checked';
                                $jenis_2 = '';
                                $jenis_3 = '';
                                if (isset($jns_transport)){
                                    if ($jns_transport == 1) {
                                        $jenis_1 = 'checked';
                                        $jenis_2 = '';
                                        $jenis_3 = '';
                                    } else if($jns_transport == 2) {
                                        $jenis_1 = '';
                                        $jenis_2 = 'checked';
                                        $jenis_3 = '';
                                    } else {
                                        $jenis_1 = '';
                                        $jenis_2 = '';
                                        $jenis_3 = 'checked';
                                    }
                                }
                            ?>
                            <div class="row">
                                <div class="col-sm-12 col-md-12 col-lg-12 col-xs-12">
                                    <label>Jenis Transport :</label>
                                    <label style="margin-bottom:5px" class="radio-inline">
                                        <input <?php echo $disabled; ?> type="radio" name="optionTransportir" id="transportir1" value="1" <?php echo $jenis_1; ?>/>INTERNAL (FRANCO)
                                    </label>
                                    <label style="margin-bottom:5px" class="radio-inline">
                                        <input <?php echo $disabled; ?> type="radio" name="optionTransportir" id="transportir2" value="2" <?php echo $jenis_2; ?>/>EKSTERNAL (FRANCO)
                                    </label>
                                    <label style="margin-bottom:5px" class="radio-inline">
                                        <input <?php echo $disabled; ?> type="radio" name="optionTransportir" id="transportir3" value="3" <?php echo $jenis_3; ?>/>LOCO
                                    </label>
                                </div>
                            </div>
                            <br>
                            <div style="display:none" id="transport1">
                                <div class="row">
                                    <div class="col-sm-4 col-md-4 col-lg-4 col-xs-4">
                                        <label>Supir</label>
                                        <div class="input-group custom-search-form">
                                          <input <?php echo $disabled; ?> class="form-control" id="kode_npk4" name="kode_npk4" placeholder="NPK" value="<?php if(isset($npk_supir)){ echo $npk_supir; } ?>">
                                            <span class="input-group-btn">
                                                <button <?php echo $disabled; ?> id="btn-npk4" class="btn btn-default btn-modal" type="button" url="<?php echo site_url('payroll/get_biodata_short'); ?>" label="LIST NPK" attr-required="#input-site-id" attr-coloumn="input-site-id" attr-table="no_npk#nama#nama_jabatan" attr-target="npk_list4" attr-param="util_auth=1">
                                                    <i class="fa fa-chevron-down"></i>
                                                </button>
                                            </span>
                                        </div>
                                    </div>
                                    <div class="col-sm-8 col-md-8 col-lg-8 col-xs-8">
                                       <div class="form-group">
                                        <label>&nbsp;</label>
                                        <input class="form-control" id="nama_npk4" name="nama_npk4" value="<?php if(isset($nama_supir)){ echo $nama_supir; }?>" placeholder="Nama" readonly="readonly">
                                    </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-sm-12 col-md-12 col-lg-12 col-xs-12">
                                        <label>No. Mobil</label>
                                        <div class="form-group">
                                            <input id="mobil" name="mobil" class="form-control n_need" style="background-color:white !important;" value="<?php if(isset($no_mobil)){ echo $no_mobil; } ?>" <?php echo $disabled; ?>>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div style="display:none" id="transport2">
                                <div class="row">
                                    <div class="col-sm-4 col-md-4 col-lg-4 col-xs-4">
                                        <label>Transportir</label>
                                        <div class="input-group custom-search-form">
                                          <input <?php echo $disabled; ?> class="form-control" id="kode_transportir" name="kode_transportir" placeholder="Kode Transportir" value="<?php if(isset($npk_supir)){ echo $npk_supir; } ?>">
                                            <span class="input-group-btn">
                                                <button <?php echo $disabled; ?> id="btn-kode-transportir" class="btn btn-default btn-modal" type="button" url="<?php echo site_url('sales/get_transportir_by_so'); ?>" label="LIST TRANSPORTIR" attr-required="#kode_do" attr-coloumn="input-site-id" attr-table="kode_transportir#nama_transportir#harga" attr-target="transportir_list">
                                                    <i class="fa fa-chevron-down"></i>
                                                </button>
                                            </span>
                                        </div>
                                    </div>
                                    <div class="col-sm-8 col-md-8 col-lg-8 col-xs-8">
                                       <div class="form-group">
                                        <label>&nbsp;</label>
                                        <input class="form-control" id="nama_transportir" name="nama_npk5" value="<?php if(isset($nama_supir)){ echo $nama_supir; }?>" placeholder="Nama Transportir" readonly="readonly">
                                    </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-sm-12 col-md-12 col-lg-12 col-xs-12">
                                        <label>No. Mobil</label>
                                        <div class="form-group">
                                            <input id="mobil2" name="mobil2" class="form-control n_need" style="background-color:white !important;" value="<?php if(isset($no_mobil)){ echo $no_mobil; } ?>" <?php echo $disabled; ?>>
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-sm-12 col-md-12 col-lg-12 col-xs-12">
                                        <label>Supir</label>
                                        <div class="form-group">
                                            <input id="supir_franco" name="supir_franco" class="form-control n_need" style="background-color:white !important;" value="<?php if(isset($supir_franco)){ echo $supir_franco; } ?>" <?php echo $disabled; ?>>
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-sm-12 col-md-12 col-lg-12 col-xs-12">
                                        <label>No. SIM</label>
                                        <div class="form-group">
                                            <input id="no_sim" name="no_sim" class="form-control n_need" style="background-color:white !important;" value="<?php if(isset($no_sim)){ echo $no_sim; } ?>" <?php echo $disabled; ?>>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div style="display:none" id="transport3">
                                <div class="row">
                                    <div class="col-sm-12 col-md-12 col-lg-12 col-xs-12">
                                        <label>Supir</label>
                                        <div class="form-group">
                                          <input class="form-control" id="nama_npk6" name="nama_npk6" placeholder="Nama Supir" value="">
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-sm-12 col-md-12 col-lg-12 col-xs-12">
                                        <label>No. Mobil</label>
                                        <div class="form-group">
                                            <input id="mobil3" name="mobil3" class="form-control n_need" style="background-color:white !important;" value="<?php if(isset($no_mobil)){ echo $no_mobil; } ?>" <?php echo $disabled; ?>>
                                        </div>
                                    </div>
                                </div>
                            </div>
                    </div>
                    <!--BOTTOM COL-->
                    <div class="col-sm-12 col-md-12 col-lg-12 col-xs-12">
                        <div class="separator">&nbsp;</div>
                        <div class="row">
                            <div class="col-sm-12 col-md-12 col-lg-12 col-xs-12">
                                <label></label>
                                <div class="form-group">
                                    <input id="total_heading" name="total_heading" readonly="readonly" class="form-control n_need" style="text-align:right; height:50px;cursor:text !important;display:none" value="<?php if(isset($total_harga)){ echo $total_harga; }else{ echo '0'; } ?>">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="row">&nbsp;</div>
                <div class="row">&nbsp;</div>
            </div>
            <div class="row">&nbsp;</div>
            <div class="col-sm-12 col-md-12 col-lg-12 col-xs-12" style="margin-top:20px;">
                <div class="row" id="table-row">
                    <table id="table-fixed" class="table table-bordered table-hover"  style="margin-bottom:-5px;width:1480px">
                        <thead>
                            <tr>
                                <th>
                                    <input type="checkbox" id="check-all"/>
                                </th>
                                <th></th>
                                <th><center>Jenis Barang</center></th>
                                <th>Lokasi</th>
                                <th>TM</th>
                                <th class="before">Tahun</th>
                                <th class="after">Tanam</th>
                                <th style="text-align:right">Jumlah JJG</th>
                                <th style="text-align:right">Perhitungan BJR</th>
                                <th style="text-align:right">Berat (KG)</th>
                                <th style="text-align:right">Brondolan</th>
                                <th>Keterangan</th>
                            </tr>
                        </thead>
                        <tbody id="table-body">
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
                                    if(trim($value->tm) == '-2'){
                                        $tm = 'TBM 1';
                                    }else if(trim($value->tm) == '-1'){
                                        $tm = 'TBM 2';
                                    }else if(trim($value->tm) == '0'){
                                        $tm = 'TBM 3';
                                    }else if(trim($value->tm) == '999'){
                                        $tm = '-';
                                    }else{
                                        $tm = 'TM '.$value->tm;
                                   }
                            ?>
                            <tr index="<?php echo $key; ?>">
                                <td>
                                    <input id="chk-box<?php echo $key; ?>" type="checkbox"/>
                                    <div id="flag<?php echo $key; ?>" value="<?php echo $value->flag; ?>" class="flag"></div>
                                </td>
                                <td> 
                                    <button <?php echo $disabled; ?> id="btn-sync<?php echo $key; ?>" type="button" class="btn btn-sync btn-sm" attr-coloumn="kode_pt#kode_sj#kode_do#tgl_transaksi" attr-data="#attr-heading :input" <?php echo $c; ?>>
                                        <p id="sync<?php echo $key; ?>" class="fa  fa-rotate-right" style="margin:0 0 0px;<?php echo $f1; ?>"></p>
                                        <p id="de-sync<?php echo $key; ?>" class="fa  fa-refresh" style="margin:0 0 0px;<?php echo $f2; ?>" ></p>
                                    </button>
                                </td>
                                <td style="width:170px;">
                                    <input readonly id="nama_produk<?php echo $key; ?>" class="form-control" value="<?php if(isset($value->nama_produk)){ echo $value->nama_produk; }?>">
                                    <input type="hidden" id="optionBarang<?php echo $key; ?>" name="optionBarang[]" class="form-control" value="<?php if(isset($value->jenis_barang)){ echo $value->jenis_barang; }?>">
                                </td>
                                <td style="width:140px;">
                                    <div class="input-group custom-search-form">
                                        <input class="form-control primary-key" id="lokasi<?php echo $key; ?>" name="lokasi[]" readonly="readonly" value="<?php if(isset($value->lokasi)){ echo $value->lokasi; }?>">
                                        <input id="kode_hiddena<?php echo $key; ?>" name="kode_hiddena[]" class="hidden-key form-control" style="display:none;" value="<?php echo $value->lokasi; ?>">
                                        <span class="input-group-btn">
                                            <button id="btn-lokasi<?php echo $key; ?>" class="btn btn-default btn-modal" type="button" url="<?php echo site_url('landclear/list_master_blok'); ?>" label="List Lokasi" attr-required="#kode_pt" attr-param="optionJenis=2&is_marihat=1"  attr-coloumn="kode_pt" attr-table="kode_identitas#kode_blok#bulan_tanam#tahun_tanam#tm#perhitungan" attr-target="list_lokasi<?php echo $key; ?>" attr-option="3">
                                                <i class="fa fa-chevron-down"></i>
                                            </button>
                                        </span>
                                        <input id="perhitungan<?php echo $key; ?>" name="perhitungan[]" class="hidden-key form-control" style="display:none;" value="<?php echo $value->perhitungan; ?>">
                                    </div>
                                </td>
                                <td style="width:80px;"><input readonly="readonly" id="tm<?php echo $key; ?>" name="tm[]" class="form-control" value="<?php if(isset($tm)){ echo $tm; }?>"></td>
                                <td style="width:60px;">
                                    <input <?php echo $disabled; ?> id="bulan<?php echo $key; ?>" name="bulan[]" class="form-control" value="<?php if(isset($value->bulan)){ echo $value->bulan; }else{ echo '0'; } ?>" placeholder="bulan">
                                </td>
                                <td style="width:80px;"><input <?php echo $disabled; ?> id="tahun<?php echo $key; ?>" name="tahun[]" class="form-control" value="<?php if(isset($value->tahun)){ echo $value->tahun; }else{ echo '0'; } ?>" placeholder="tahun"></td>
                                <td><input <?php echo $disabled; ?> id="total_jjg<?php echo $key; ?>" name="total[]" class="form-control number-field" value="<?php if(isset($value->jumlah)){ echo $value->jumlah; }else{ echo '0'; } ?>" type="text" /></td>
                                <td><input readonly="readonly" id="bjr<?php echo $key; ?>" name="bjr[]" value="<?php if(isset($value->bjr)){ echo $value->bjr; }else{ echo '0'; } ?>" class="form-control number-field" type="text" /></td>
                                <td><input id="berat<?php echo $key; ?>" name="berat[]" class="form-control number-field" value="<?php if(isset($value->berat)){ echo $value->berat; }else{ echo '0'; } ?>" type="text"/></td>
                                <td><input <?php echo $disabled; ?> id="brondolan<?php echo $key; ?>" name="brondolan[]" class="form-control number-field" value="<?php if(isset($value->brondolan)){ echo $value->brondolan; }else{ echo '0'; } ?>" type="text"/></td>
                                <td><input <?php echo $disabled; ?> id="keterangan<?php echo $key; ?>" name="ket[]" class="form-control" type="text" value="<?php if(isset($value->keterangan)){ echo $value->keterangan; } ?>"/></td>
                            </tr>   
                            <?php } ?>
                            <?php }else{ ?>
                            <tr index="0">
                                <td>
                                    <input id="chk-box0" type="checkbox"/>
                                    <div id="flag0" value="1" class="flag"></div>
                                </td>
                                <td> 
                                    <button id="btn-sync0" type="button" class="btn btn-sync btn-sm" attr-coloumn="kode_pt#kode_sj#kode_do#tgl_transaksi"r-data="#head- attmodul :input">
                                        <p id="sync0" class="fa  fa-rotate-right" style="margin:0 0 0px;"></p>
                                        <p id="de-sync0" class="fa  fa-refresh" style="margin:0 0 0px;display:none;" ></p>
                                    </button>
                                </td>
                                <td style="width:170px;">
                                    <input readonly type="text" id="nama_produk0" class="form-control" value='-'>
                                    <input type="hidden" id="optionBarang0" name="optionBarang[]" class="form-control" value='1'>
                                </td>
                                <td style="width:140px;">
                                    <div class="input-group custom-search-form">
                                        <input class="form-control primary-key" id="lokasi0" name="lokasi[]" style="width:100px;" readonly="readonly" value="-">
                                        <input id="kode_hiddena0" name="kode_hiddena[]" class="hidden-key form-control" style="display:none;" value="-">
                                        <span class="input-group-btn">
                                            <button id="btn-lokasi0" class="btn btn-default btn-modal" type="button" url="<?php echo site_url('landclear/list_master_blok'); ?>" label="List Lokasi" attr-required="#kode_pt" attr-param="optionJenis=2&is_marihat=1" attr-coloumn="kode_pt" attr-table="kode_identitas#kode_blok#bulan_tanam#tahun_tanam#tm#perhitungan" attr-target="list_lokasi0" attr-option="3">
                                                <i class="fa fa-chevron-down"></i>
                                            </button>
                                        </span>
                                        <input id="perhitungan0" name="perhitungan[]" class="hidden-key form-control" style="display:none;">
                                    </div>
                                </td>
                                <td style="width:80px;"><input readonly="readonly" id="tm0" name="tm[]" class="form-control" value="-"></td>
                                <td style="width:60px;"><input id="bulan0" name="bulan[]" class="form-control" value="0" placeholder="bulan"></td>
                                <td style="width:80px;"><input id="tahun0" name="tahun[]" class="form-control" value="0" placeholder="tahun"></td>
                                <td><input id="total_jjg0" name="total[]" class="form-control number-field" value="0" type="text" /></td>
                                <td><input readonly="readonly" id="bjr0" name="bjr[]" class="form-control number-field" type="text" /></td>
                                <td><input id="berat0" name="berat[]" class="form-control number-field" value="0" type="text"/></td>
                                <td><input id="brondolan0" name="brondolan[]" class="form-control number-field" value="0" type="text"/></td>
                                <td><input id="keterangan0" name="ket[]" class="form-control" type="text"/></td>
                            </tr>
                            <?php } ?>
                        </tbody>
                    </table>
                </div>
            </div>
            <div class="row resize">
                <div class="col-sm-12 col-md-12 col-lg-12 col-xs-12">
                    <p id="jml">Jumlah Baris : <?php if (isset($countDetail) && $countDetail > 0) { echo $countDetail; } else { echo '1'; } ?></p>
                </div>
            </div>
           <div class="row lower-container">
                <div class="col-sm-2 col-md-4 col-lg-2 col-xs-2">
                    <div class="form-group">
                        <label>Disetujui,</label>
                        <div class="input-group custom-search-form">
                            <input <?php echo $disabled; ?> class="form-control" id="kode_npk1" name="kode_npk1" placeholder="NPK" value="<?php if(isset($npk_setuju)){ echo $npk_setuju; } ?>">
                            <span class="input-group-btn">
                                <button <?php echo $disabled; ?> id="btn-npk1" class="btn btn-default btn-modal" type="button" url="<?php echo site_url('payroll/get_biodata_short'); ?>" label="LIST NPK" attr-required="#input-site-id" attr-coloumn="input-site-id" attr-table="no_npk#nama#nama_jabatan" attr-target="npk_list1" attr-param="util_auth=1">
                                    <i class="fa fa-chevron-down"></i>
                                </button>
                            </span>
                        </div>
                        <div class="form-group">
                            <label>&nbsp;</label>
                            <input class="form-control" id="nama_npk1" name="nama_npk1" value="<?php if(isset($nama_setuju)){ echo $nama_setuju; }?>" placeholder="Nama" readonly="readonly">
                        </div>
                    </div>
                </div>
                <div class="col-sm-2 col-md-4 col-lg-2 col-xs-2">
                    <div class="form-group">
                        <label>Diperiksa,</label>
                        <div class="input-group custom-search-form">
                            <input <?php echo $disabled; ?> class="form-control" id="kode_npk2" name="kode_npk2" placeholder="NPK" value="<?php if(isset($npk_periksa)){ echo $npk_periksa; } ?>">
                            <span class="input-group-btn">
                                <button <?php echo $disabled; ?> id="btn-npk1" class="btn btn-default btn-modal" type="button" url="<?php echo site_url('payroll/get_biodata_short'); ?>" label="LIST NPK" attr-required="#input-site-id" attr-coloumn="input-site-id" attr-table="no_npk#nama#nama_jabatan" attr-target="npk_list2" attr-param="util_auth=1">
                                    <i class="fa fa-chevron-down"></i>
                                </button>
                            </span>
                        </div>
                        <div class="form-group">
                            <label>&nbsp;</label>
                            <input class="form-control" id="nama_npk2" name="nama_npk2" value="<?php if(isset($nama_periksa)){ echo $nama_periksa; }?>" placeholder="Nama" readonly="readonly">
                        </div>
                    </div>
                </div>
                <div class="col-sm-2 col-md-4 col-lg-2 col-xs-2">
                    <div class="form-group">
                        <label>Dibuat oleh,</label>
                        <div class="input-group custom-search-form">
                            <input readonly class="form-control" id="kode_npk3" name="kode_npk3" placeholder="NPK" value="<?php if(isset($npk_pembuat)){ echo $npk_pembuat; }else{echo $this->session->userdata['logged_in']['npk']; }?>">
                            <span class="input-group-btn">
                                <button disabled id="btn-npk2" class="btn btn-default btn-modal" type="button" url="<?php echo site_url('payroll/get_biodata_short'); ?>" label="LIST NPK" attr-required="#input-site-id" attr-coloumn="input-site-id" aattr-table="no_npk#nama#nama_jabatan" attr-target="npk_list3" attr-param="util_auth=1">
                                    <i class="fa fa-chevron-down"></i>
                                </button>
                            </span>
                        </div>
                        <div class="form-group">
                            <label>&nbsp;</label>
                            <input class="form-control" id="nama_npk3" name="nama_npk3" value="<?php if(isset($nama_pembuat)){ echo $nama_pembuat; }else{echo $this->session->userdata['logged_in']['nama'];}?>" placeholder="Nama" readonly="readonly">
                        </div>
                    </div>
                </div>

            </div>
            <div class="row">&nbsp;</div>
            <div class="row">&nbsp;</div>
            <div class="row button-container">
                <div class="col-sm-9 col-md-9 col-lg-9 col-xs-9">
                    <button <?php echo $disabled; ?> id="btn-add-row" type="button" class="btn btn-primary btn-sm" data-toggle="tooltip" data-placement="top" title="Tambah Baris" style="margin-right:20px;">
                        <p class="fa fa-plus" style="margin:0 0 0px;"></p>
                    </button>
                    <button id='btn-print1' type="button" class="btn btn-primary btn-sm" attr-url="<?php echo site_url("sales/cetak_sj"); ?>" attr-coloumn="kode_pt#kode_sj" modul="report#1" style="margin-left:20px;" data-toggle="tooltip" data-placement="top" title="Cetak ke layar">
                        <p class="fa fa-file-text" style="margin:0 0 0px;"></p>
                    </button>
                    <button id="btn-new" type="button" class="btn btn-primary btn-sm" url="<?php echo site_url('sales/trans_slip_jalan'); ?>" data-toggle="tooltip" data-placement="top" title="Transaksi Baru">
                        <p class="fa fa-pencil" style="margin:0 0 0px;" attr-data="#kode_pt,#kode_sj,#kode_do,#tgl_transaksi"></p>
                    </button>
                    <button <?php echo $disabled; ?> id="btn-delete" type="button" class="btn btn-danger btn-sm" url="<?php echo site_url('sales/trans_slip_jalan'); ?>"  data-toggle="tooltip" data-placement="top" title="Hapus transaksi" attr-data="#kode_pt,#kode_do,#kode_sj,#tgl_transaksi">
                        <p class="fa fa-trash-o" style="margin:0 0 0px;"></p>
                    </button>
                    <button <?php echo $disabled; ?> id="btn-save" toogle="disable" type="button" class="btn btn-primary btn-sm" data-toggle="tooltip" data-placement="top" title="Simpan Semua" attr-coloumn="kode_pt#kode_sj">
                        <p class="fa fa-save" style="margin:0 0 0px;"></p>
                    </button>
                </div>
                <div class="col-sm-3 col-md-3 col-lg-3 col-xs-3">
                    <button <?php echo $disabled; ?> id="btn-hapus" role="long" type="button" class="btn btn-danger btn-sm" style="background-color:#dd4b39;" attr-coloumn="kode_pt" attr-data="#kode_pt,#kode_sj,#tgl_transaksi">Hapus Detail </button>
                    <button id="btn-batal" role="long" type="button" class="btn btn-warning btn-sm" style="background-color:#C26304;" attr-coloumn="kode_pt" attr-data="#kode_pt,#kode_sj,#kode_do,#tgl_transaksi">Batal Simpan</button>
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