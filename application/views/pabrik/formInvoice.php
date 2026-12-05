<?php 
    $disabled="";
    if (isset($h_flag) && $h_flag == '2'){
        $disabled = "disabled";
    }
?>
<!-- untuk commit -->
<!-- Page-Level Demo Scripts - Notifications - Use for reference -->
<!-- <script src="<?php echo base_url();?>js/main/main.js"></script> -->
<script src="<?php echo base_url();?>js/main/global_modal.js"></script>
<script src="<?php echo base_url();?>js/main/global_component.js"></script>
<script src="<?php echo base_url();?>js/main/global_proses.js"></script>
<script>
$(document).ready(function() {
    
    loadDelimiter();

    if("<?php echo $no_adj;?>" == '') {
        $('.adj_ada').hide();
    } else {
        $('.adj_ada').show();
    }

    $(document).on('click', '#global-sel-id tr' ,function() {
        var row = $(this).find('td').map(function() {
           return $(this).text();
        }).get();

        var modal = $('#global-sel-id').attr('modal');
        if (modal == 'site_list') {
            if (typeof row[3] !== "undefined") {
                $('#kode_pt').val($.trim(row[0]));
                get_site_name('<?php echo site_url("accounting/get_accounting_pt_name"); ?>',$.trim(row[0]),$.trim(row[1]));
                no_lokasi = $.trim(row[2]);
                $('#no_inv').val('');
                $('#btn-proses').removeAttr('disabled');
                $('#global-modal').modal('hide');
            }
        }else if (modal.indexOf('suplier_list') >= 0) {
            if (typeof row[0] !== "undefined") {
                var index = modal.replace('suplier_list','');
                $('#kode_suplier'+index).val($.trim(row[0]));
                $('#nama_suplier'+index).val($.trim(row[1]));
                $('#ptkp'+index).val($.trim(row[2]));
                $('#global-modal').modal('hide');
            }
        }else if (modal.indexOf('npk_list') >= 0) {
            if (typeof row[0] !== "undefined") {
                var index = modal.replace('npk_list','');
                $('#kode_npk'+index).val($.trim(row[0]));
                $('#nama_npk'+index).val($.trim(row[1]));
                $('#global-modal').modal('hide');
            }
        }else if (modal.indexOf('adjustment_list') >= 0) {
            if (typeof row[0] !== "undefined") {
                var index = modal.replace('adjustment_list','');
                $('#no_adj'+index).val($.trim(row[1]));
                $('#total_adj'+index).autoNumeric('set',$.trim(row[4]));
                $('#tot_pph_adj'+index).autoNumeric('set',$.trim(row[5]));
                $('#tot_min_pph_adj'+index).autoNumeric('set',$.trim(row[6]));
                $('#ongkos_angkut_adj'+index).autoNumeric('set',$.trim(row[7]));
                $('#gtotal_adj'+index).autoNumeric('set',$.trim(row[8]));
                //debugger;
                $('#global-modal').modal('hide');
                $('.adj_ada').show();
                calculateTotalAdj();
                
            }
        }
    });
    
    $("#btn-proses").click(function() {
        var site_id = $('#kode_pt').val();
        var no_akhir = 0;
        if (typeof site_id === "undefined" || site_id.length == 0) {
            jAlert('KODE PT KOSONG!','Warning');
            return false;
        }else{
            var url = '<?php echo site_url("pabrik/get_last_invoice"); ?>/'+site_id;
            $.ajax({ // ajax call starts
                type : 'POST',
                url: url, // JQuery loads serverside.php
                dataType: 'json', // Choosing a JSON datatype
                data: null,
                success: function(data) // Variable data contains the data we get from serverside
                {   
                    var n = data.invData.length;
                    var zero = new Padder(3);
                    if (n != 0) {
                        $.each(data.invData, function(i,row){
                            no_akhir = parseInt(row.no_akhir)+1;
                        });
                    }else{
                        no_akhir = 1;
                    }

                    var zero2   = new Padder(2);
                    var user_id = zero2.pad($('#user').val());
                    var site_id = $('#kode_pt').val();
                    var month   = $('#month').val();
                    var year    = $('#year').val();

                    //var lokasi = $('input[id^="optionLokasi"]:checked').val();
                    var full_kode = 'TBS.'+zero.pad(no_akhir)+'/'+site_id+'/'+month+'-'+year+'.'+no_lokasi+'-'+user_id;
                    $('#no_inv').val(full_kode);
                    $('#btn-proses').prop('disabled',true);
                }
            });
        }
    });

    $("#btn-proses-detail").click(function (event) {
        var kode_pt = $('#kode_pt').val();
        var kode_suplier = $('#kode_suplier').val();
        var tgl_awal =  $('#tgl_awal').val();
        var tgl_akhir =  $('#tgl_akhir').val();
        var lokasi = $('input[id^="optionLokasi"]:checked').val();

        if (kode_pt == '' || tgl_awal == '' || tgl_akhir == '') {
            jAlert('Kode PT, Tanggal Awal atau Tanggal Akhir tidak boleh kosong!','Warning');
            return false;
        }

        var url = '<?php echo site_url("pabrik/list_timbangan_detail"); ?>';
        var url2 = '<?php echo site_url("pabrik/getCalculateTotal"); ?>';
        var param = $.param({ 'lokasi' : lokasi, 'kode_pt' : kode_pt, 'kode_suplier' : kode_suplier, 'tgl_awal' : tgl_awal, 'tgl_akhir' : tgl_akhir});

        $.ajax({ // ajax call starts
            type: 'POST',
            url: url, // JQuery loads serverside.php
            dataType: 'json', // Choosing a JSON datatype
            data: param,
            success: function(data) // Variable data contains the data we get from serverside
            {     
                var n = data.data.length;
                var index = 1;
                $('#table-body').html("");
                if (n != 0) {
                    $('#table-body tr:first').find('.primary-key').filter(function() {
                        if ($(this).val() == '' || $(this).val() == '-') {
                            $(this).closest('tr').remove();
                        }
                    });

                    $.each(data.data, function(i,row){          
                        var _data = [$.trim(row.spb_supplier),
                                     $.trim(row._tgl),
                                     $.trim(row.notiket),
                                     parseFloat($.trim(row.jml_tandan)).toFixed(2),
                                     parseFloat($.trim(row.bruto)).toFixed(2),
                                     parseFloat($.trim(row.tarra)).toFixed(2),
                                     parseFloat($.trim(row.netto)).toFixed(2),
                                     parseFloat($.trim(row.potongan)).toFixed(2),
                                     parseFloat($.trim(row.tot_weight)).toFixed(2),
                                     parseFloat($.trim(row.harga)).toFixed(2),
                                     parseFloat($.trim(row.subsidi_harga)).toFixed(2),
                                     parseFloat($.trim(row.total_harga)).toString().replace(".", ","),
                                     parseFloat($.trim(row.harga_subsidi)).toString().replace(".", ","),
                                     parseFloat($.trim(row.subtotal)).toString().replace(".", ","),
                                     parseFloat($.trim(row.b_bongkar_muat)).toString().replace(".", ","),
                                     parseFloat($.trim(row.pph)).toString().replace(".", ","),
                                     parseFloat($.trim(row.gt_harga)).toString().replace(".", ","),
                                     $.trim(row.flag)];
                        append_table(index,_data);
                        index++;
                    });
                    calculateTotalAdj();
                    $('#jml').html('Jumlah Baris :'+index);
                }else{
                    reset_data();
                    jAlert("Detail transaksi timbangan kosong!",'Warning');
                }
            }
        });

        $.ajax({ // ajax call starts
            type: 'POST',
            url: url2, // JQuery loads serverside.php
            dataType: 'json', // Choosing a JSON datatype
            data: param,
            success: function(data) // Variable data contains the data we get from serverside
            { 

                $.each(data.data, function(i,row){
                    total_beli_tbs = parseFloat($.trim(row.total_pembelian_tbs)).toFixed(2);
                    pot_pph = parseFloat($.trim(row.pot_pph)).toFixed(2);
                    pot_min_pph = parseFloat($.trim(row.pot_min_pph)).toFixed(2);
                    bmuat = parseFloat($.trim(row.bmuat)).toFixed(2);
                    tokes = parseFloat($.trim(row.tokes)).toFixed(2);
                })

                $('#total').autoNumeric('set', total_beli_tbs);
                $('#tot_pph').autoNumeric('set', pot_pph);
                $('#tot_min_pph').autoNumeric('set', pot_min_pph);
                $('#ongkos_angkut').autoNumeric('set', bmuat);
                $('#gtotal').autoNumeric('set', tokes);
            }
        });

    });
//end//
});

var check = new Array();
var no_lokasi = 0;
/*function calculateTotal2(){
    var gtotal = 0;
    var total = 0;
    var pph = 0;
    var tot_min_pph = 0;           
    var biaya_bongkar_muat = 0;
    let supplier= new Array();
    $("input[id^='no-tiket']").each(function(x,cow) {
        kode_suplier = $(this).closest('tr').find("input[id^='d_kode_suplier']").val();
        if(supplier.indexOf(kode_suplier) == -1){
            ttl_a  = 0;
            pph_a  = 0;
            gt_a   = 0;
            b_muat_a = 0;
            subsidi_a = 0;
            i =1;
            $("input[id^='d_kode_suplier']").each(function(x,cow) { 
                kode_suplier2 = $(this).val();
                if($.trim(kode_suplier2) == $.trim(kode_suplier)){
                    var pph_string = $(this).closest('tr').find("input[id^='pph']").val();
                    var gtotal_string = $(this).closest('tr').find("input[id^='gt_harga']").val();

                    var total_harga_a = $(this).closest('tr').find("input[id^='total_harga']").val();
                    var total_subsidi_a = $(this).closest('tr').find("input[id^='harga_subsidi']").val();             
                    var b_muat_a_string = $(this).closest('tr').find("input[id^='b_bongkar_muat']").val();

                    ttl_a += parseFloat(total_harga_a.replace(/,/g, "."));
                    subsidi_a += parseFloat(total_subsidi_a.replace(/,/g, "."));

                    b_muat_a += parseFloat(b_muat_a_string.replace(/,/g, "."));
                    pph_a += parseFloat(pph_string.replace(/,/g, "."));
                    gt_a += parseFloat(gtotal_string.replace(/,/g, "."));
                    i++;
                } 
            });  
            supplier.push(kode_suplier);
            total += Math.round(ttl_a)+Math.round(subsidi_a);
            pph += Math.round(pph_a);
            biaya_bongkar_muat += Math.round(b_muat_a); 
            gtotal = total - pph - biaya_bongkar_muat;  
        }  

    });

    total = Math.round(total);
    pph = Math.round(pph);
    gtotal = Math.round(gtotal);
    biaya_bongkar_muat = Math.round(biaya_bongkar_muat);
    tot_min_pph = total - pph;
    tot_min_pph = Math.round(tot_min_pph);

    $('#total').autoNumeric('set', total);
    $('#tot_pph').autoNumeric('set', pph);
    $('#tot_min_pph').autoNumeric('set', tot_min_pph);
    $('#ongkos_angkut').autoNumeric('set', biaya_bongkar_muat);
    $('#gtotal').autoNumeric('set', gtotal);
}*/

function remove_row(){
    $('input[id^="chk-box"]:checked').closest('tr').remove();
    $('#total').autoNumeric('set', 0);
    $('#tot_pph').autoNumeric('set', 0);
    $('#tot_min_pph').autoNumeric('set', 0);
    $('#ongkos_angkut').autoNumeric('set', 0);
    $('#gtotal').autoNumeric('set', 0);
    $('#total_adj').autoNumeric('set', 0);
    $('#tot_pph_adj').autoNumeric('set', 0);
    $('#tot_min_pph_adj').autoNumeric('set', 0);
    $('#ongkos_angkut_adj').autoNumeric('set', 0);
    $('#gtotal_adj').autoNumeric('set', 0);
    $('#no_adj').val('');
    calculateTotalAdj();
    if ($('input[id^="chk-box"]').closest('table tr').length == 0) {
        reset_data();
    };

    var len = $('#table-body tr').length;
    var jum = parseInt(len);
    $('#jml').html('Jumlah Baris :'+jum);
}

function reset_data(){
    $('#table-body').html("");
    var data = ['','','','0','0','0','0','0','0','0','0','0','0','0','0','0','0','0','1'];
    append_table(0,data);

    $('#jml').html('Jumlah Baris :'+1);
    loadDelimiter();
}

function complete_transaction(){
    $('.form-submit :input').not('#btn-batal,#btn-new,button[id^="btn-print"]').attr('disabled','disabled');
    $('#blok-key').show();
    $("button[id^='btn-sync']").each(function(){
        var id = $(this).attr('id');
        update_notlock('#'+id,2);
    });
}

function reset_transaction(){

    $('.form-submit :input').not('#btn-proses').removeAttr('disabled');
    $('#blok-key').hide();
    $("button[id^='btn-sync']").each(function(){
        var id = $(this).attr('id');
        update_notlock('#'+id,1);
    });
}

function replicate_hidden(button){
    var value = $(button).closest('tr').find('.primary-key').val();
    $(button).closest('tr').find('.hidden-key').val(value);
}

function calculateTotalAdj(){
    var gtotal_all = 0;
    var tokes      = parseFloat($('#gtotal').autoNumeric('get'));
    var tokes_adj  = parseFloat($('#gtotal_adj').autoNumeric('get'));

    gtotal_all = tokes + tokes_adj;
    gtotal_all = Math.round(gtotal_all);
    $('#gt_all').autoNumeric('set', gtotal_all);
}

function append_table(index,data){
    var chk_id = 'chk-box'+index;
    var sync_id = "btn-sync"+index;
    var icon1 = "sync"+index;
    var icon2 = "de-sync"+index;

    var d_kode_suplier = 'd_kode_suplier'+index;
    var tgl_detail = 'tgl_detail'+index;
    var no_tiket = 'no-tiket'+index;
    var last_data = 'kode_hiddena'+index;

    var jml_tandan = 'jml-tandan'+index;
    var brutto = 'brutto'+index;
    var tarra = 'tarra'+index;
    var netto = 'netto'+index;
    var potongan = 'potongan'+index;
    var total_berat = 'total_berat'+index;
    var harga_satuan = 'harga_satuan'+index;
    var subsidi_satuan = 'subsidi_satuan'+index;
    var total_harga = 'total_harga'+index;
    var harga_subsidi = 'harga_subsidi'+index;
    var subtotal = 'subtotal'+index;
    var b_bongkar_muat = 'b_bongkar_muat'+index;
    var pph = 'pph'+index;
    var gt_harga = 'gt_harga'+index;

    var flag_id = 'flag'+index;

    $('#table-body').append('<tr index="'+index+'">'
            +'<td>'
                +'<input disabled id="'+chk_id+'" type="checkbox"/>'
                +'<div id="'+flag_id+'" value="'+data[17]+'" class="flag"></div>'
            +'</td>'
            +'<td>' 
                +'<button disabled id="btn-sync'+index+'" type="button" class="btn btn-sync btn-sm" attr-coloumn="kode_pt#no_inv#tgl_awal#tgl_akhir" attr-data="#head-modul :input">'
                    +'<p id="'+icon1+'" class="fa  fa-rotate-right" style="margin:0 0 0px;"></p>'
                    +'<p id="'+icon2+'" class="fa  fa-refresh" style="margin:0 0 0px;display:none;" ></p>'
                +'</button>'
            +'</td>'
            +'<td><input id="'+d_kode_suplier+'" class="form-control"  readonly="readonly" style="width:100px; text-align:left;"  name="d_kode_suplier[]" value="'+data[0]+'"></td>'
            +'<td><input id="'+tgl_detail+'" class="form-control date"  readonly="readonly" style="width:100px; text-align:center;"  name="tgl_detail[]" value="'+data[1]+'"></td>'
            +'<td>'
                +'<input id="'+no_tiket+'" readonly="readonly" class="form-control primary-key" style="width:250px; text-align:center;" name="no_tiket[]" value="'+data[2]+'">'
                +'<input id="'+last_data+'" name="kode_hiddena[]" class="hidden-key form-control" value="'+data[2]+'" style="display:none;">'
            +'</td>'
            +'<td><input id="'+jml_tandan+'" class="form-control detail currency"  readonly="readonly" style="width:80px; text-align:right;"  name="jml_tandan[]" value="'+data[3]+'"></td>'
            +'<td><input id="'+brutto+'" class="form-control detail currency2"  readonly="readonly" style="width:80px; text-align:right;"  name="brutto[]" value="'+data[4]+'"></td>'
            +'<td><input id="'+tarra+'" class="form-control detail currency2"  readonly="readonly" style="width:80px; text-align:right;"  name="tarra[]" value="'+data[5]+'"></td>'
            +'<td><input id="'+netto+'" class="form-control detail currency2"  readonly="readonly" style="width:80px; text-align:right;"  name="netto[]" value="'+data[6]+'"></td>'
            +'<td><input id="'+potongan+'" class="form-control detail currency2"  readonly="readonly" style="width:80px; text-align:right;"  name="potongan[]" value="'+data[7]+'"></td>'
            +'<td><input id="'+total_berat+'" class="form-control detail currency2"  readonly="readonly" style="width:80px; text-align:right;"  name="total_berat[]" value="'+data[8]+'"></td>'
            +'<td><input id="'+harga_satuan+'" class="form-control detail currency2"  readonly="readonly" style="width:100px; text-align:right;"  name="harga_satuan[]" value="'+data[9]+'"></td>'
            +'<td><input id="'+subsidi_satuan+'" class="form-control detail currency2"  readonly="readonly" style="width:100px; text-align:right;"  name="subsidi_satuan[]" value="'+data[10]+'"></td>'
            +'<td><input id="'+total_harga+'" class="form-control detail"  readonly="readonly" style="width:150px; text-align:right;"  name="total_harga[]" value="'+data[11]+'"></td>'
            +'<td><input id="'+harga_subsidi+'" class="form-control detail"  readonly="readonly" style="width:150px; text-align:right;"  name="harga_subsidi[]" value="'+data[12]+'"></td>'
            +'<td><input id="'+subtotal+'" class="form-control detail" readonly="readonly" style="width:150px; text-align:right;"  name="subtotal[]" value="'+data[13]+'"></td>'
            +'<td><input id="'+b_bongkar_muat+'" class="form-control detail" readonly="readonly" style="width:150px; text-align:right;"  name="b_bongkar_muat[]" value="'+data[14]+'"></td>'
            +'<td><input id="'+pph+'" class="form-control detail" readonly="readonly" style="width:150px; text-align:right;"  name="pph[]" value="'+data[15]+'"></td>'
            +'<td><input id="'+gt_harga+'" class="form-control detail" readonly="readonly" style="width:150px; text-align:right;"  name="gt_harga[]" value="'+data[16]+'"></td>'
        +'</tr>');
  loadDelimiter();
}

</script>
<h1 class="page-header">Transaksi Pembelian Buah</h1>
<h5><a href="<?php echo site_url('pabrik/invoice');?>">Pabrik</a> / Transaksi Pembelian Buah</h5>
<div class="panel panel-default">
    <div class="panel-heading header-container">
        <div class="row">
            <div class="col-sm-12 col-md-12 col-lg-12 col-xs-12">
                <div class="form-inline">
                    <center>
                        <label style="font-size:24px;" class="header-label">Transaksi Pembelian Buah</label>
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
        <form role="form" method="POST" action="<?php echo site_url('pabrik/proses_detail_invoice'); ?>"   class="form-submit" name="" sync="sync"> 
            <div id="top-modul">
                <input id="modul" value="trans" style="display:none;"/>
                <input id="h_flag" value="<?php if(isset($h_flag)){ echo $h_flag; }else{ echo '1'; }?>" style="display:none;"/>
                <input id="method" name="method" value="insert:all" style="display:none;"/>
                <input id="u_delete" style="display:none;" value="<?php echo site_url("pabrik/trans_invoice"); ?>">
                <input id="user" style="display:none;" value="<?php echo $this->session->userdata['logged_in']['iduser']; ?>">
                <input id="month" style="display:none;" value="<?php echo date("m"); ?>">
                <input id="year" style="display:none;" value="<?php echo  date("Y"); ?>">
            </div>
            <div class="row-fluid">
                 <div id="head-modul">
                    <!--LEFT COL-->
                    <div class="col-sm-8 col-md-8 col-lg-7 col-xs-8">
                        <div class="pembungkus">
                            <div class="row">
                                <div class="col-sm-12 col-md-12 col-lg-12 col-xs-12">
                                    <div class="form-inline pembungkus-lokasi" style="float:left;">
                                        <label>Lokasi : </label>
                                        <div class="form-group">
                                        <?php 
                                        $lokasi_1 = '';
                                        $lokasi_2 = 'checked';
                                        if (isset($lokasi)){
                                            if ($lokasi == '1') {
                                                $lokasi_1 = 'checked';
                                                $lokasi_2 = '';
                                            }
                                        }
                                        ?>
                                            <label class="radio-inline">
                                                <input type="radio"  <?php echo $disabled; ?>  name="optionLokasi" id="optionLokasi" value="1" <?php echo $lokasi_1; ?>>INTERNAL
                                            </label>
                                            <label class="radio-inline">
                                                <input type="radio"  <?php echo $disabled; ?>  name="optionLokasi" id="optionLokasi" value="2" <?php echo $lokasi_2; ?>>EKSTERNAL
                                            </label>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="separator">&nbsp;</div>
                        <div class="row">
                            <div class="col-sm-2 col-md-2 col-lg-2 col-xs-2">
                                <div class="form-group">
                                    <label>KODE PT</label>
                                    <div class="input-group custom-search-form">
                                        <input class="form-control" id="kode_pt" name="kode_pt" readonly="readonly" value="<?php if(isset($kode_pt)){ echo $kode_pt; } ?>">
                                        <span class="input-group-btn">
                                            <button <?php echo $disabled; ?> id="btn-pt" class="btn btn-default btn-modal" type="button" url="<?php echo site_url('accounting/list_site'); ?>" label="PT/SITE" attr-option="1" attr-table="kode_pt#no_lokasi#area#nama_pt#option_level" attr-hidden="no_lokasi#option_level" attr-target="site_list" >
                                                <i class="fa fa-chevron-down"></i>
                                            </button>
                                        </span>
                                    </div>
                                </div>
                            </div>
                            <div class="col-sm-10 col-md-10 col-lg-10 col-xs-10">
                                <label>&nbsp;</label>
                                <div class="form-group">
                                    <input class="form-control" readonly="readonly" id="nama_pt" value="<?php if(isset($site['nama_pt'])){ echo $site_fullname." - ".$site['nama_pt']; } ?>">
                                </div>
                            </div>
                        </div>
                        <div class="separator">&nbsp;</div>
                        <div class="row">
                            <div class="col-sm-3 col-md-3 col-lg-2 col-xs-3">
                                <div class="form-group">
                                    <label>Tanggal</label>
                                    <input id="tgl_inv" readonly name="tgl_inv" class="form-control datetime" value="<?php if(isset($tgl_inv)){ echo $tgl_inv; }else{ echo date('d/m/Y'); }?>" <?php echo $disabled; ?>/>
                                </div>
                            </div>
                            <div class="col-sm-9 col-md-7 col-lg-4 col-xs-9">
                                <label>Nomor Invoice.</label>
                                <input id="no_inv" name="no_inv" class="form-control" readonly="readonly" value="<?php if(isset($no_inv)){ echo $no_inv; } ?>">
                            </div>
                            <div class="col-sm-2 col-md-2 col-lg-2 col-xs-2">
                                <label style="visibility:hidden;">empty&nbsp;</label>
                                <button id="btn-proses" type="button" class="btn btn-success btn-sm proses" <?php if(isset($no_inv)){ echo 'disabled="disabled"'; } ?> <?php echo $disabled; ?>>Proses No Invoice. </button>
                            </div>
                            <div class="col-sm-9 col-md-7 col-lg-4 col-xs-9">
                                <label>No. Adjustment.</label>
                                <div class="input-group custom-search-form">
                                    <input class="form-control" id="no_adj" name="no_adj" readonly="readonly" value="<?php if(isset($no_adj)){ echo $no_adj; } ?>">
                                    <span class="input-group-btn">
                                        <button <?php echo $disabled; ?> id="btn-adj" class="btn btn-default btn-modal" type="button" url="<?php echo site_url('pabrik/list_adjustment'); ?>" label="Nomor Adjustment" attr-required="#kode_pt" attr-table="kode_pt#noadjust#tgl_awal#tgl_akhir#total_adj#tot_pph_adj#tot_min_pph_adj#ongkos_angkut_adj#gtotal_adj" attr-hidden="tot_pph_adj#tot_min_pph_adj#angkos_angkut_adj#gtotal_adj" attr-coloumn="kode_pt" attr-target="adjustment_list" >
                                            <i class="fa fa-chevron-down"></i>
                                        </button>
                                    </span>
                                </div>
                            </div>
                        </div>
                        <div class="separator">&nbsp;</div>
                        <div class="row">
                            <div class="col-sm-12 col-md-12 col-lg-12 col-xs-12">
                                <label>Keterangan</label>
                                <textarea name="keterangan_heading" class="form-control n_need" rows="10" style="height:90px;" <?php echo $disabled; ?>><?php if(isset($keterangan)){ echo $keterangan; } ?></textarea>
                            </div>
                        </div>
                        <div style="margin-top:10px" class="separator">&nbsp;</div>
                        <div class="row">
                        <div class="col-sm-2 col-md-3 col-lg-3 col-xs-2" style="display:none">
                            <div class="form-group">
                                <label>SUPPLIER</label>
                                <div class="input-group custom-search-form">
                                    <input class="form-control" id="kode_suplier" name="kode_suplier" value="<?php echo (isset($kode_suplier) ? $kode_suplier : '') ?>"  readonly="readonly">
                                    <span class="input-group-btn">
                                        <button <?php echo $disabled; ?> id="btn-suplier" class="btn btn-default btn-modal" type="button" url="<?php echo site_url('pabrik/get_supplier'); ?>" label="LIST SUPLIER" attr-coloumn="kode_pt" attr-required="#kode_pt" attr-table="kode_suplier#nama_suplier#ptkp" attr-hidden="#ptkp" attr-target="suplier_list">
                                            <i class="fa fa-chevron-down"></i>
                                        </button>
                                    </span>
                                </div>
                            </div>
                        </div>
                        <div class="col-sm-9 col-md-9 col-lg-9 col-xs-9" style="display:none">
                            <label>&nbsp;</label>
                            <div class="form-group">
                                <input class="form-control" readonly="readonly" id="nama_suplier" value="<?php echo (isset($nama_suplier) ? $nama_suplier : '') ?>">
                            </div>
                        </div>
                        </div>
                        <div style="margin-top:10px" class="separator">&nbsp;</div>
                        <div class="row">
                            <div class="col-sm-4 col-md-5 col-lg-3 col-xs-4">
                                <label>Periode Transaksi.</label>
                                <input id="tgl_awal" name="tgl_awal" class="form-control datetime" value="<?php if(isset($tgl_awal)){ echo $tgl_awal; }else{ echo date('d/m/Y'); }?>" <?php echo $disabled; ?>/>
                            </div>
                            <div class="col-sm-1 col-md-1 col-lg-1 col-xs-1" style="margin-top:25px;margin-left:15px"><!-- Proses Transaksi Timbangan -->
                                <label>&nbsp;</label>
                                <label>s.d</label>
                            </div>
                            <div class="col-sm-3 col-md-3 col-lg-3 col-xs-3">
                                <label>&nbsp;</label>
                                <input id="tgl_akhir" name="tgl_akhir" class="form-control datetime" value="<?php if(isset($tgl_akhir)){ echo $tgl_akhir; }else{ echo date('d/m/Y'); }?>" <?php echo $disabled; ?>/>
                            </div>
                            <div class="col-sm-2 col-md-2 col-lg-3 col-xs-4">
                                <label>&nbsp;</label>
                                <button <?php echo $disabled; ?> id="btn-proses-detail" type="button" style="margin-top:23px;" class="btn btn-warning btn-sm proses">Proses Transaksi Timbangan</button>
                            </div>
                        </div>
                        <div style="margin-top:10px" class="separator">&nbsp;</div>
                    </div>
                    <!--RIGHT COL-->
                    <div class="col-sm-6 col-md-6 col-lg-5 col-xs-6">
                        <div class="row">
                            <div class="col-sm-2 col-md-2 col-lg-6 col-xs-2">
                                <div class="form-group">
                                <label><h4 style="margin-top:0px;margin-bottom:0px;"><b>Total Pembelian Tbs</b></h4></label>
                                    <input class="form-control heading currency2" readonly="readonly" id="total" name="total" style="display:inline;font-size:25px;height:40px;text-align:right;" value="<?php echo (isset($total) ? trim($total) : '0');?>">
                                </div>
                            </div>
                            <div class="col-sm-2 col-md-2 col-lg-6 col-xs-2 adj_ada" style="display:none">
                                <div class="form-group">
                                <label><h4 style="margin-top:0px;margin-bottom:0px;"><b>Total Koreksi</b></h4></label>
                                    <input class="form-control heading currency2" readonly="readonly" id="total_adj" name="total_adj" style="display:inline;font-size:25px;height:40px;text-align:right;" value="<?php echo (isset($total_adj) ? trim($total_adj) : '0');?>">
                                </div>
                            </div>
                        </div>
                        <div style="margin-top:10px" class="separator">&nbsp;</div>
                        <div class="row">
                            <div class="col-sm-2 col-md-2 col-lg-6 col-xs-2">
                                <div class="form-group">
                                <label><h4 style="margin-top:0px;margin-bottom:0px;"><b>Pot. PPh</b></h4></label>
                                    <input class="form-control heading currency2" readonly="readonly" id="tot_pph" name="tot_pph" style="display:inline;font-size:25px;height:40px;text-align:right;"  value="<?php echo (isset($tot_pph)? trim($tot_pph) :'0');?>">
                                </div>
                            </div>
                            <div class="col-sm-2 col-md-2 col-lg-6 col-xs-2 adj_ada" style="display:none">
                                <div class="form-group">
                                <label><h4 style="margin-top:0px;margin-bottom:0px;"><b>Pot. PPh Koreksi</b></h4></label>
                                    <input class="form-control heading currency2" readonly="readonly" id="tot_pph_adj" name="tot_pph_adj" style="display:inline;font-size:25px;height:40px;text-align:right;"  value="<?php echo (isset($tot_pph_adj)? trim($tot_pph_adj) :'0');?>">
                                </div>
                            </div>
                        </div>
                        <div style="margin-top:10px" class="separator">&nbsp;</div>
                        <div class="row">
                            <div class="col-sm-2 col-md-2 col-lg-6 col-xs-2">
                                <div class="form-group">
                                <label><h4 style="margin-top:0px;margin-bottom:0px;"><b>Total Pembelian Tbs - Pot. PPh</b></h4></label>
                                    <input class="form-control heading currency2" readonly="readonly" id="tot_min_pph" name="tot_min_pph" style="display:inline;font-size:25px;height:40px;text-align:right;"  value="<?php echo (isset($tot_min_pph)?trim($tot_min_pph):'0');?>">
                                </div>
                            </div>
                            <div class="col-sm-2 col-md-2 col-lg-6 col-xs-2 adj_ada" style="display:none">
                                <div class="form-group">
                                <label><h4 style="margin-top:0px;margin-bottom:0px;"><b>Total Koreksi - Pot. PPh Koreksi</b></h4></label>
                                    <input class="form-control heading currency2" readonly="readonly" id="tot_min_pph_adj" name="tot_min_pph_adj" style="display:inline;font-size:25px;height:40px;text-align:right;" value="<?php echo (isset($tot_min_pph_adj)?trim($tot_min_pph_adj):'0');?>">
                                </div>
                            </div>
                        </div>
                        <div style="margin-top:10px" class="separator">&nbsp;</div>
                        <div class="row">
                            <div class="col-sm-2 col-md-2 col-lg-6 col-xs-2">
                                <div class="form-group">
                                <label><h4 style="margin-top:0px;margin-bottom:0px;"><b>Pot. Biaya Bongkar Muat</b></h4></label>
                                    <input class="form-control heading currency2" readonly="readonly" id="ongkos_angkut" name="ongkos_angkut" style="display:inline;font-size:25px;height:40px;text-align:right;"  value="<?php echo (isset($biaya_bongkar_muat)?trim($biaya_bongkar_muat):'0');?>">
                                </div>
                            </div>
                            <div class="col-sm-2 col-md-2 col-lg-6 col-xs-2 adj_ada" style="display:none">
                                <div class="form-group">
                                <label><h4 style="margin-top:0px;margin-bottom:0px;"><b>Pot. Biaya Bongkar Muat Koreksi</b></h4></label>
                                    <input class="form-control heading currency2" readonly="readonly" id="ongkos_angkut_adj" name="ongkos_angkut_adj" style="display:inline;font-size:25px;height:40px;text-align:right;"  value="<?php echo (isset($biaya_bongkar_muat_adj)?trim($biaya_bongkar_muat_adj):'0');?>">
                                </div>
                            </div>
                        </div>
                        <div style="margin-top:10px" class="separator">&nbsp;</div>
                        <div class="row">
                            <div class="col-sm-2 col-md-2 col-lg-6 col-xs-2">
                                <div class="form-group">
                                <label><h4 style="margin-top:0px;margin-bottom:0px;"><b>Total Keseluruhan</b></h4></label>
                                    <input class="form-control heading currency2" readonly="readonly" id="gtotal" name="gtotal" style="display:inline;font-size:25px;height:40px;text-align:right;"  value="<?php echo (isset($gtotal)?trim($gtotal):'0');?>">
                                </div>
                            </div>
                            <div class="col-sm-2 col-md-2 col-lg-6 col-xs-2 adj_ada" style="display:none">
                                <div class="form-group">
                                <label><h4 style="margin-top:0px;margin-bottom:0px;"><b>Total Keseluruhan Koreksi</b></h4></label>
                                    <input class="form-control heading currency2" readonly="readonly" id="gtotal_adj" name="gtotal_adj" style="display:inline;font-size:25px;height:40px;text-align:right;"  value="<?php echo (isset($gtotal_adj)?trim($gtotal_adj):'0');?>">
                                </div>
                            </div>
                        </div>
                        <div style="margin-top:10px" class="separator">&nbsp;</div>
                        <div class="row">
                            <div class="col-sm-2 col-md-2 col-lg-6 col-xs-2 adj_ada" style="display:none">
                                <div class="form-group">
                                <label><h4 style="margin-top:0px;margin-bottom:0px;"><b></b></h4></label>
                                    <input class="form-control heading currency2" readonly="readonly" style="display:inline;font-size:25px;height:40px;text-align:right;visibility:hidden">
                                </div>
                            </div>
                            <div class="col-sm-2 col-md-2 col-lg-6 col-xs-2 adj_ada" style="display:none">
                                <div class="form-group">
                                <label><h4 style="margin-top:0px;margin-bottom:0px;"><b>Total Keseluruhan + Koreksi</b></h4></label>
                                    <input class="form-control heading currency2" readonly="readonly" id="gt_all" name="gt_all" style="display:inline;font-size:25px;height:40px;text-align:right;"  value="<?php echo (isset($gt_all)?trim($gt_all):'0');?>">
                                </div>
                            </div>
                        </div>
                    </div>
        </div>
        <div class="row">&nbsp;</div>
        <div class="col-sm-12 col-md-12 col-lg-12 col-xs-12" style="margin-top:20px;">
            <div class="row" id="table-row">
                <table id="table-fixed" class="table table-bordered table-hover"  style="margin-bottom:-5px;">
                    <thead style="background-color:#F5F5F5">
                        <tr>
                            <th rowspan=2 style="vertical-align:middle;text-align:center"><input type="checkbox" id="check-all"/></th>
                            <th rowspan=2 style="vertical-align:middle;text-align:center"></th>
                            <th rowspan=2 style="vertical-align:middle;text-align:center">Kode Suplier</th>
                            <th rowspan=2 style="vertical-align:middle;text-align:center">Tanggal</th>
                            <th rowspan=2 style="vertical-align:middle;text-align:center">No. Tiket</th>
                            <th rowspan=2 style="vertical-align:middle;text-align:center">Jml Tandan</th>
                            <th colspan=3 style="vertical-align:middle;text-align:center">Timbangan PKS</th>                                    
                            <th rowspan=2 style="vertical-align:middle;text-align:center">Potongan</th>
                            <th rowspan=2 style="vertical-align:middle;text-align:center">Total Berat</th>
                            <th rowspan=2 style="vertical-align:middle;text-align:center">Harga Satuan</th>
                            <th rowspan=2 style="vertical-align:middle;text-align:center">S. Ongkos Angkut</th>
                            <th rowspan=2 style="vertical-align:middle;text-align:center">Total Harga</th>
                            <th rowspan=2 style="vertical-align:middle;text-align:center">Total S. Ongkos Angkut</th>
                            <th rowspan=2 style="vertical-align:middle;text-align:center">Subtotal</th>
                            <th rowspan=2 style="vertical-align:middle;text-align:center">Bongkar Muat</th>
                            <th rowspan=2 style="vertical-align:middle;text-align:center">PPH 22</th>
                            <th rowspan=2 style="vertical-align:middle;text-align:center">Grand Total</th>        
                        </tr>
                        <tr>
                            <th style="vertical-align:middle;text-align:center">Brutto</th>
                            <th style="vertical-align:middle;text-align:center">Tarra</th>
                            <th style="vertical-align:middle;text-align:center">Bersih</th>                                    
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
                        ?>
                        <tr id="<?php echo $key;?>">
                            <td align="center" valign="center" style="width:30px;">
                                <input disabled type="checkbox" class="detail"  id="chk-box<?php echo $key;?>"/>
                            </td>
                             <td> 
                                <button disabled id="btn-sync<?php echo $key; ?>" type="button" class="btn btn-sync btn-sm" attr-coloumn="kode_pt#no_inv" attr-data="#head-modul :input" <?php echo $c; ?>>
                                    <p id="sync-a<?php echo $key;?>" class="fa  fa-rotate-right" style="margin:0 0 0px;<?php echo $f1;?>"></p>
                                    <p id="de-sync-a<?php echo $key;?>" class="fa  fa-refresh" style="margin:0 0 0px;<?php echo $f2;?>" ></p>
                                </button>
                            </td>
                            <td>
                                 <input class="form-control" id="d_kode_suplier<?php echo $key;?>" readonly="readonly"  style="width:100px; text-align:right;" name="d_kode_suplier[]" value="<?php echo $value->kode_suplier ;?>">
                            </td>
                            <td>
                                 <input class="form-control detail datetime" id="tgl_detail<?php echo $key;?>" readonly="readonly"  style="width:100px; text-align:right;" name="tgl_detail[]" value="<?php echo $value->_tgl ;?>">
                            </td>
                            <td>
                                 <input class="form-control primary-key" id="no-tiket<?php echo $key;?>" readonly="readonly"  style="width:250px; text-align:center;" name="no_tiket[]" value="<?php echo $value->notiket ;?>">
                                 <input id="kode_hiddena0" name="kode_hiddena[]" class="form-control last" value="<?php echo $value->notiket;?>" style="display:none;">
                            </td>
                            <td>
                                 <input class="form-control detail" id="jml-tandan<?php echo $key;?>" readonly="readonly" style="width:80px; text-align:right;"  name="jml_tandan[]" value="<?php echo number_format($value->jml_tandan, 0, ",", ".") ;?>">
                            </td>  
                             <td>
                                 <input class="form-control detail" id="brutto<?php echo $key;?>" readonly="readonly"  style="width:80px; text-align:right;" name="brutto[]" value="<?php echo number_format($value->bruto, 2, ",", ".") ;?>">
                            </td>
                            <td>
                                <input class="form-control detail" id="tarra<?php echo $key;?>" readonly="readonly"  style="width:80px; text-align:right;" name="tarra[]" value="<?php echo number_format($value->tarra, 2, ",", ".") ;?>">
                            </td>
                            <td>
                                <input class="form-control detail" id="netto<?php echo $key;?>" readonly="readonly" style="width:80px; text-align:right;" name="netto[]" value="<?php echo number_format($value->netto, 2, ",", ".") ;?>">
                            </td> 
                            <td>
                                <input class="form-control detail" id="potongan<?php echo $key;?>" readonly="readonly" style="width:100px; text-align:right;"  name="potongan[]" value="<?php echo number_format($value->potongan , 2, ",", ".");?>">
                            </td>
                            <td>
                                <input class="form-control detail" id="total_berat<?php echo $key;?>" readonly="readonly" style="width:100px; text-align:right;" name="total_berat[]" value="<?php echo number_format($value->total_weight, 2, ",", ".") ;?>">
                            </td>
                            <td>
                               <input class="form-control detail" id="harga_satuan<?php echo $key;?>" readonly="readonly" style="width:100px; text-align:right;" name="harga_satuan[]" value="<?php echo number_format($value->harga_satuan, 2, ",", ".") ;?>">
                            </td>
                            <td>
                                <input class="form-control detail" id="subsidi_satuan<?php echo $key;?>" readonly="readonly" style="width:100px; text-align:right;"  name="subsidi_satuan[]" value="<?php echo number_format($value->subsidi_satuan, 2, ",", ".") ;?>">
                            </td>
                            <td>
                                <input class="form-control detail" id="total_harga<?php echo $key;?>" readonly="readonly" style="width:150px; text-align:right;"  name="total_harga[]" value="<?php echo $value->total_harga;?>">
                            </td>
                            <td>
                                <input class="form-control detail" id="harga_subsidi<?php echo $key;?>" readonly="readonly" style="width:150px; text-align:right;"  name="harga_subsidi[]" value="<?php echo $value->harga_subsidi;?>">
                            </td>
                            <td>
                                <input class="form-control detail total<?php echo $key;?>" id="subtotal<?php echo $key;?>" readonly="readonly" style="width:150px; text-align:right;"  name="subtotal[]" value="<?php echo $value->subtotal;?>">
                            </td>
                            <td>
                                <input class="form-control detail" id="b_bongkar_muat<?php echo $key;?>" readonly="readonly" style="width:150px; text-align:right;"  name="b_bongkar_muat[]" value="<?php echo $value->bongkar_muat;?>">
                            </td>
                            <td>
                                <input class="form-control detail" id="pph<?php echo $key;?>" readonly="readonly" style="width:150px; text-align:right;"  name="pph[]" value="<?php echo $value->pph_22;?>">
                            </td>
                            <td>
                                <input class="form-control detail" id="gt_harga<?php echo $key;?>" readonly="readonly" style="width:150px; text-align:right;"  name="gt_harga[]" value="<?php echo $value->gt_harga;?>">
                            </td>                                         
                        </tr>   
                        <?php } ?>
                        <?php }else{ ?>
                        <tr id="0">
                            <td align="center" valign="center" style="width:30px;">
                                <input disabled type="checkbox"class="detail" id="chk-box0">
                            </td>
                             <td> 
                                <button disabled id="btn-sync-a0" type="button" class="btn btn-sync btn-sm detail" value="0" >
                                    <p id="sync-a0" class="fa  fa-rotate-right" style="margin:0 0 0px;"></p>
                                    <p id="de-sync-a0" class="fa  fa-refresh" style="margin:0 0 0px;display:none;" ></p>
                                </button>
                            </td>
                            <td>
                                 <input class="form-control detail" id="d_kode_suplier" readonly="readonly"  style="width:100px; text-align:right;" name="d_kode_suplier[]">
                            </td>
                            <td>
                                 <input class="form-control detail datetime" id="tgl_detail0" readonly="readonly"  style="width:100px; text-align:right;" name="tgl_detail[]">
                            </td>
                            <td>
                                 <input class="form-control primary-key" id="no-tiket0" readonly="readonly"  style="width:250px; text-align:center;" name="no_tiket[]">
                                 <input id="kode_hiddena0" name="kode_hiddena[]" class="form-control last" value="" style="display:none;">
                            </td>
                            <td>
                                <input class="form-control detail currency" id="jml-tandan0" readonly="readonly" style="width:80px; text-align:right;" name="jml_tandan[]" value='0'>
                            </td>                                  
                            <td>
                                 <input class="form-control detail currency2" id="brutto0" readonly="readonly"  style="width:80px; text-align:right;" name="brutto[]" value='0'>
                            </td>
                            <td>
                                <input class="form-control detail currency2" id="tarra0" readonly="readonly"  style="width:80px; text-align:right;" name="tarra[]" value='0'>
                            </td>
                            <td>
                                <input class="form-control detail currency2" id="netto0" readonly="readonly" style="width:80px; text-align:right;" name="netto[]" value='0'>
                            </td>  
                            <td>
                                <input class="form-control detail currency2" id="potongan0" readonly="readonly" style="width:80px; text-align:right;"  name="potongan[]" value='0'>
                            </td>
                            <td>
                                <input class="form-control detail currency2" id="total_berat0" readonly="readonly" style="width:80px; text-align:right;"  name="total_berat[]" value='0'>
                            </td>
                            <td>
                               <input class="form-control detail currency2" id="harga_satuan0" readonly="readonly" style="width:100px; text-align:right;" name="harga_satuan[]" value='0'>
                            </td>
                            <td>
                                <input class="form-control detail currency2" id="subsidi_satuan0" readonly="readonly" style="width:100px; text-align:right;"  name="subsidi_satuan[]" value='0'>
                            </td>
                            <td>
                               <input class="form-control detail" id="total_harga0" readonly="readonly" style="width:150px; text-align:right;" name="total_harga[]" value='0'>
                            </td>
                            <td>
                                <input class="form-control detail" id="harga_subsidi0" readonly="readonly" style="width:150px; text-align:right;"  name="harga_subsidi[]" value='0'>
                            </td>
                            <td>
                                <input class="form-control detail" id="subtotal0" readonly="readonly" style="width:150px; text-align:right;"  name="subtotal[]" value='0'>
                            </td>
                            <td>
                                <input class="form-control detail" id="b_bongkar_muat0" readonly="readonly" style="width:150px; text-align:right;"  name="subtotal[]" value='0'>
                            </td>
                            <td>
                                <input class="form-control detail" id="pph0" readonly="readonly" style="width:150px; text-align:right;"  name="pph[]" value='0'>
                            </td>
                            <td>
                                <input class="form-control detail" id="gt_harga0" readonly="readonly" style="width:150px; text-align:right;"  name="gt_harga[]" value='0'>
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
        <div class="row lower-container">
                <div class="col-sm-2 col-md-4 col-lg-2 col-xs-2">
                    <div class="form-group">
                        <label>Diketahui,</label>
                        <div class="input-group custom-search-form">
                            <input <?php echo $disabled; ?> class="form-control" id="kode_npk4" name="kode_npk4" placeholder="NPK" value="<?php if(isset($npk_setuju3)){ echo $npk_setuju3; } ?>">
                            <span class="input-group-btn">
                                <button <?php echo $disabled; ?> id="btn-npk4" class="btn btn-default btn-modal" type="button" url="<?php echo site_url('payroll/get_biodata_short'); ?>" label="LIST NPK" attr-required="#kode_pt" attr-coloumn="kode_pt" attr-table="no_npk#nama#nama_jabatan" attr-target="npk_list4" attr-param="util_auth=1">
                                    <i class="fa fa-chevron-down"></i>
                                </button>
                            </span>
                        </div>
                        <div class="form-group">
                            <label>&nbsp;</label>
                            <input class="form-control" id="nama_npk4" name="nama_npk4" value="<?php if(isset($nama_setuju3)){ echo $nama_setuju3; }?>" placeholder="Nama" readonly="readonly">
                        </div>
                    </div>
                </div>
                <div class="col-sm-2 col-md-4 col-lg-2 col-xs-2">
                    <div class="form-group">
                        <label>Diajukan,</label>
                        <div class="input-group custom-search-form">
                            <input <?php echo $disabled; ?> class="form-control" id="kode_npk2" name="kode_npk2" placeholder="NPK" value="<?php if(isset($npk_setuju2)){ echo $npk_setuju2; } ?>">
                            <span class="input-group-btn">
                                <button <?php echo $disabled; ?> id="btn-npk2" class="btn btn-default btn-modal" type="button" url="<?php echo site_url('payroll/get_biodata_short'); ?>" label="LIST NPK" attr-required="#kode_pt" attr-coloumn="kode_pt" attr-table="no_npk#nama#nama_jabatan" attr-target="npk_list2" attr-param="util_auth=1">
                                    <i class="fa fa-chevron-down"></i>
                                </button>
                            </span>
                        </div>
                        <div class="form-group">
                            <label>&nbsp;</label>
                            <input class="form-control" id="nama_npk2" name="nama_npk2" value="<?php if(isset($nama_setuju2)){ echo $nama_setuju2; }?>" placeholder="Nama" readonly="readonly">
                        </div>
                    </div>
                </div>
                <div class="col-sm-2 col-md-4 col-lg-2 col-xs-2">
                    <div class="form-group">
                        <label>Diperiksa,</label>
                        <div class="input-group custom-search-form">
                            <input <?php echo $disabled; ?> class="form-control" id="kode_npk1" name="kode_npk1" placeholder="NPK" value="<?php if(isset($npk_setuju)){ echo $npk_setuju; } ?>">
                            <span class="input-group-btn">
                                <button <?php echo $disabled; ?> id="btn-npk1" class="btn btn-default btn-modal" type="button" url="<?php echo site_url('payroll/get_biodata_short'); ?>" label="LIST NPK" attr-required="#kode_pt" attr-coloumn="kode_pt" attr-table="no_npk#nama#nama_jabatan" attr-target="npk_list1" attr-param="util_auth=1">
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
                        <label>Dibuat oleh,</label>
                        <div class="input-group custom-search-form">
                            <input readonly class="form-control" id="kode_npk3" name="kode_npk3" placeholder="NPK" value="<?php echo (isset($npk_pembuat) ? $npk_pembuat : $this->session->userdata['logged_in']['npk']) ?>">
                            <span class="input-group-btn">
                                <button disabled id="btn-npk3" class="btn btn-default btn-modal" type="button" url="<?php echo site_url('payroll/get_biodata_short'); ?>" label="LIST NPK" attr-required="#kode_pt" attr-coloumn="kode_pt" attr-table="no_npk#nama#nama_jabatan" attr-target="npk_list3" attr-param="util_auth=1">
                                    <i class="fa fa-chevron-down"></i>
                                </button>
                            </span>
                        </div>
                        <div class="form-group">
                            <label>&nbsp;</label>
                            <input class="form-control" id="nama_npk3" name="nama_npk3" value="<?php echo (isset($nama_pembuat) ? $nama_pembuat : $this->session->userdata['logged_in']['nama']) ?>" placeholder="Nama" readonly="readonly">
                        </div>
                    </div>
                </div>
        </div>
        <div class="row">&nbsp;</div>
        <div class="row button-container">
            <div class="col-sm-9 col-md-9 col-lg-9 col-xs-9">
                <button style='display:none' <?php echo $disabled; ?> id="btn-add-row" type="button" class="btn btn-primary btn-sm" data-toggle="tooltip" data-placement="top" title="Tambah Baris">
                    <p class="fa fa-plus" style="margin:0 0 0px;"></p>
                </button>
                <button id='btn-print1' type="button" class="btn btn-primary btn-sm" attr-url="<?php echo site_url("pabrik/cetak_inv"); ?>" attr-coloumn="kode_pt#no_inv#optionLokasi#no_adj" modul="report#1" style="margin-left:20px;" data-toggle="tooltip" data-placement="top" title="Cetak ke layar">
                    <p class="fa fa-file-text" style="margin:0 0 0px;"></p>
                </button>
                <button id="btn-new" type="button" class="btn btn-primary btn-sm" url="<?php echo site_url('pabrik/formInvoice'); ?>" data-toggle="tooltip" data-placement="top" title="Transaksi Baru">
                    <p class="fa fa-pencil" style="margin:0 0 0px;"></p>
                </button>
                <button <?php echo $disabled; ?> id="btn-delete" type="button" class="btn btn-danger btn-sm" url="<?php echo site_url('pabrik/formInvoice'); ?>" data-toggle="tooltip" data-placement="top" title="Hapus transaksi" attr-data="#kode_pt,#no_inv">
                    <p class="fa fa-trash-o" style="margin:0 0 0px;"></p>
                </button>
                <button <?php echo $disabled; ?> id="btn-save" toogle="disable" type="button" class="btn btn-primary btn-sm" data-toggle="tooltip" data-placement="top" title="Simpan Semua" attr-coloumn="kode_pt#no_inv">
                    <p class="fa fa-save" style="margin:0 0 0px;"></p>
                </button>
            </div>
            <div class="col-sm-3 col-md-3 col-lg-3 col-xs-3">
                <button <?php echo $disabled; ?> id="btn-hapus" role="long" type="button" class="btn btn-danger btn-sm" style="background-color:#dd4b39;" attr-coloumn="kode_pt" attr-data="#kode_pt,#no_inv">Hapus Detail </button>
                <button id="btn-batal" role="long" type="button" class="btn btn-warning btn-sm" style="background-color:#C26304;" attr-coloumn="kode_pt" attr-data="#kode_pt,#no_inv,#no_adj">Batal Simpan</button>
            </div>
        </div>
                 
    </div>
</div>
</form>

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
