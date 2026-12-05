<?php 
    $disabled="";
    if (isset($h_flag) && $h_flag == '2'){
        $disabled = "disabled";
    }
?>
<script src="<?php echo base_url();?>js/main/global_modal.js"></script>
<script src="<?php echo base_url();?>js/main/global_component.js"></script>
<script src="<?php echo base_url();?>js/main/global_proses.js"></script>
<script>
$(document).ready(function() {
    
    loadDelimiter();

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
                $('#global-modal').modal('hide');
            }
        }else if (modal.indexOf('npk_list') >= 0) {
            if (typeof row[0] !== "undefined") {
                var index = modal.replace('npk_list','');
                $('#kode_npk'+index).val($.trim(row[0]));
                $('#nama_npk'+index).val($.trim(row[1]));
                $('#global-modal').modal('hide');
            }
        }else if (modal == 'do_list') {
            if (typeof row[0] !== "undefined") {
                $('#no_do').val($.trim(row[0]));
                $('#global-modal').modal('hide');
            }
        }else if (modal == 'transp_list') {
            if (typeof row[0] !== "undefined") {
                $('#k_transp').val($.trim(row[0]));
                $('#nama_transp').val($.trim(row[1]));
                $('#global-modal').modal('hide');
                load_data();
            }
        }
    });

    $(document).on('click', 'input[id^="optionPpn"]' ,function() {
        calculateTotal();
    });

    $(document).on('click', 'input[id^="optionNpwp"]' ,function() {
        calculateTotal();
    });

    $("#btn-proses").click(function() {
        var site_id = $('#kode_pt').val();
        var tgl = $('#tgl_trans').val();
        var no_akhir = 0;
        if (typeof site_id === "undefined" || site_id.length == 0) {
            jAlert('KODE PT KOSONG!','Warning');
            return false;
        }else{
            var url = '<?php echo site_url("sales/get_last_pemb_transp"); ?>';
            var param = $.param({ 'kode_pt' : site_id, 'tgl' : tgl });
            $.ajax({ // ajax call starts
                type : 'POST',
                url: url, // JQuery loads serverside.php
                dataType: 'json', // Choosing a JSON datatype
                data: param,
                success: function(data) // Variable data contains the data we get from serverside
                {   
                    var n = data.tptData.length;
                    var zero = new Padder(3);
                    if (n != 0) {
                        $.each(data.tptData, function(i,row){
                            no_akhir = parseInt(row.no_akhir)+1;
                        });
                    }else{
                        no_akhir = 1;
                    }
                    var ct = $('#tgl_trans').val();
                    var date = ct.split("/");

                    var month = date[1];
                    var year  = date[2];
                    var zero2   = new Padder(2);
                    var user_id = zero2.pad($('#user').val());
                    var site_id = $('#kode_pt').val();
                    
                    var full_kode = 'TPT.'+zero.pad(no_akhir)+'/'+site_id+'/'+month+'-'+year+'.'+no_lokasi+'-'+user_id;
                    $('#no_trans').val(full_kode);
                    $('#btn-proses').prop('disabled',true);
                }
            });
        }
    });

    $("#btn-do").click(function() {
        showAllrow("global-sel-id");
        var site_id = $('#kode_pt').val();

        if (typeof site_id === "undefined" || site_id.length == 0) {
            jAlert('KODE PT KOSONG!','Warning');
            return false;
        }

        $.ajax({ // ajax call starts
            url: '<?php echo site_url("sales/get_do_pemb_transp"); ?>/'+site_id, // JQuery loads serverside.php
            dataType: 'json', // Choosing a JSON datatype
            data: null,
            success: function(data) // Variable data contains the data we get from serverside
            { 
                var dor     =   new Array;
                var n = data.doPt.length;
                if (n != 0) {
                    $('#global-modal-label').text('List DO.');
                    $('#global-sel-id').html('');
                    $('#global-sel-id').append('<tbody>');
                    var html = "";
                    $.each(data.doPt, function(i,row){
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
});

function calculateTotal(){
    var is_ppn = $('input[id^="optionPpn"]:checked').val();
    var is_npwp = $('input[id^="optionNpwp"]:checked').val();
    var tot_plus_ppn = 0;
    var ppn = 0;
    var total  = parseFloat($('#total').autoNumeric('get'));
    if(is_ppn == '1') {
       ppn = 0.1*total;
    } 
    tot_plus_ppn = total+ppn;
    var pph = 0.04*tot_plus_ppn;
    if(is_npwp == '1') {
       pph = 0.02*tot_plus_ppn;
    }
    tokes = total+ppn-pph;

    ppn          = Math.round(ppn);
    tot_plus_ppn = Math.round(tot_plus_ppn);
    pph          = Math.round(pph);
    tokes        = Math.round(tokes);

    $('#tot_ppn').autoNumeric('set', ppn);
    $('#tot_plus_ppn').autoNumeric('set', tot_plus_ppn);
    $('#tot_pph').autoNumeric('set', pph);
    $('#tokes').autoNumeric('set', tokes);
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
    $('.form-submit :input').not('#btn-proses,#btn-do,#btn-k-transp,#btn-pt').removeAttr('disabled');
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

function remove_row(){
    $('input[id^="chk-box"]:checked').closest('tr').remove();
    calculateTotal();
    if ($('input[id^="chk-box"]').closest('table tr').length == 0) {
        reset_data();
        $('#optionPpn').removeAttr('disabled');
        $('#btn-k-transp').removeAttr('disabled');
    };

    var len = $('#table-body tr').length;
    var jum = parseInt(len);
    $('#jml').html('Jumlah Baris :'+jum);
}

function reset_data(){
    $('#table-body').html("");
    var data = ['','','0','0','1'];
    append_table(0,data);

    $('#jml').html('Jumlah Baris :'+1);
    loadDelimiter();
}

function load_data(){
    var kode_pt = $('#kode_pt').val();
    var no_do   = $('#no_do').val();
    var k_transp   = $('#k_transp').val();

    if (kode_pt == '') {
        jAlert('Kode PT tidak boleh kosong!','Warning');
        return false;
    }
    if (no_do == '') {
        jAlert('No. DO. tidak boleh kosong!','Warning');
        return false;
    }

    var url = '<?php echo site_url("sales/list_bayar_transp"); ?>';
    var param = $.param({ 'kode_pt' : kode_pt, 'no_do' : no_do, 'k_transp' : k_transp });

     $.ajax({ // ajax call starts
            type: 'POST',
            url: url, // JQuery loads serverside.php
            dataType: 'json', // Choosing a JSON datatype
            data: param,
            success: function(data) // Variable data contains the data we get from serverside
            {     
                var n = data.data.length;
                var index = 0;
                $('#table-body').html("");
                if (n != 0) {
                    $('#table-body tr:first').find('.primary-key').filter(function() {
                        if ($(this).val() == '' || $(this).val() == '-') {
                            $(this).closest('tr').remove();
                        }
                    });
                    var ttl_berat=0;
                    $.each(data.data, function(i,row){
                        ttl_berat += parseFloat($.trim(row.berat)); 
                             harga = parseFloat($.trim(row.harga));       
                        var _data = [$.trim(row.no_sj),
                                     $.trim(row.no_mobil),
                                     parseFloat($.trim(row.berat)).toFixed(2),
                                     parseFloat($.trim(row.harga)).toFixed(2),
                                     $.trim(row.flag)];
                        append_table(index,_data);
                        index++;
                    });
                    var tobay = ttl_berat*harga;
                    tobay = Math.round(tobay);
                    $('#total').autoNumeric('set', tobay);
                    calculateTotal();
                    $('#jml').html('Jumlah Baris :'+index);
                     loadDelimiter();
                }else{
                    jAlert("Detail pembayaran transportir kosong!",'Warning');
                }
            }
        });
}

function append_table(index,data){
    var chk_id = 'chk-box'+index;
    var sync_id = "btn-sync"+index;
    var icon1 = "sync"+index;
    var icon2 = "de-sync"+index;

    var d_no_sj = 'd_no_sj'+index;
    var plat_no = 'plat_no'+index;
    var berat   = 'berat'+index;
    var harga   = 'harga'+index;
    var last_data = 'kode_hiddena'+index;

    var flag_id = 'flag'+index;

    $('#table-body').append('<tr index="'+index+'">'
            +'<td>'
                +'<input id="'+chk_id+'" type="checkbox"/>'
                +'<div id="'+flag_id+'" value="'+data[4]+'" class="flag"></div>'
            +'</td>'
            +'<td>' 
                +'<button id="btn-sync'+index+'" type="button" class="btn btn-sync btn-sm" attr-coloumn="kode_pt#no_trans#no_do" attr-data="#head-modul :input">'
                    +'<p id="'+icon1+'" class="fa  fa-rotate-right" style="margin:0 0 0px;"></p>'
                    +'<p id="'+icon2+'" class="fa  fa-refresh" style="margin:0 0 0px;display:none;" ></p>'
                +'</button>'
            +'</td>'
            +'<td>'
                +'<input id="'+d_no_sj+'" type="text" class="primary-key form-control detail"  readonly="readonly" style="width:300px; text-align:left;"  name="d_no_sj[]" value="'+data[0]+'">'
                +'<input id="'+last_data+'" name="kode_hiddena[]" class="hidden-key form-control" value="'+data[0]+'" style="display:none;">'
            +'</td>'    
            +'<td><input id="'+plat_no+'" class="form-control detail" readonly="readonly" style="width:250px; text-align:center;" name="plat_no[]" value="'+data[1]+'"></td>'
            +'<td><input id="'+berat+'" class="form-control detail currency2" readonly="readonly" style="width:160px; text-align:right;" name="berat[]" value="'+data[2]+'"></td>'
            +'<td><input id="'+harga+'" class="form-control detail currency2" readonly="readonly" style="width:250px; text-align:right;" name="harga[]" value="'+data[3]+'"></td>'
        +'</tr>');
    loadDelimiter();
}

</script>
<h1 class="page-header">Transaksi Pembayaran Transportir</h1>
<h5><a href="<?php echo site_url('pabrik/invoice');?>">Pabrik</a> / Transaksi Pembayaran Transportir</h5>
<div class="panel panel-default">
    <div class="panel-heading header-container">
        <div class="row">
            <div class="col-sm-12 col-md-12 col-lg-12 col-xs-12">
                <div class="form-inline">
                    <center>
                        <label style="font-size:24px;" class="header-label">Transaksi Pembayaran Transportir</label>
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
        <form role="form" method="POST" action="<?php echo site_url('sales/proses_detail_byr_transportir'); ?>"   class="form-submit" name="" sync="sync"> 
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
                                <div class="col-sm-6 col-md-6 col-lg-6 col-xs-6">
                                    <div class="form-inline pembungkus-ppn" style="float:left;">
                                        <label>Status PPN : </label>
                                        <div class="form-group">
                                        <?php 
                                        $ppn_1 = '';
                                        $ppn_2 = 'checked';
                                        if (isset($lokasi)){
                                            if ($status_ppn == '1') {
                                                $ppn_1 = 'checked';
                                                $ppn_2 = '';
                                            }
                                        }
                                        ?>
                                            <label class="radio-inline">
                                                <input type="radio"  <?php echo $disabled; ?>  name="optionPpn" id="optionPpn" value="1" <?php echo $ppn_1; ?>>PPN yg dipungut
                                            </label>
                                            <label class="radio-inline">
                                                <input type="radio"  <?php echo $disabled; ?>  name="optionPpn" id="optionPpn" value="2" <?php echo $ppn_2; ?>>PPN yg tdk dipungut
                                            </label>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-sm-6 col-md-6 col-lg-6 col-xs-6">
                                    <div class="form-inline pembungkus-npwp" style="float:left;">
                                        <label>Status NPWP : </label>
                                        <div class="form-group">
                                        <?php 
                                        $npwp_1 = '';
                                        $npwp_2 = 'checked';
                                        if (isset($lokasi)){
                                            if ($status_npwp == '1') {
                                                $npwp_1 = 'checked';
                                                $npwp_2 = '';
                                            }
                                        }
                                        ?>
                                            <label class="radio-inline">
                                                <input type="radio"  <?php echo $disabled; ?>  name="optionNpwp" id="optionNpwp" value="1" <?php echo $npwp_1; ?>>Ada (2%)
                                            </label>
                                            <label class="radio-inline">
                                                <input type="radio"  <?php echo $disabled; ?>  name="optionNpwp" id="optionNpwp" value="0" <?php echo $npwp_2; ?>>Tidak Ada (4%)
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
                                    <input id="tgl_trans" readonly name="tgl_trans" class="form-control datetime" value="<?php if(isset($tgl_trans)){ echo $tgl_trans; }else{ echo date('d/m/Y'); }?>" <?php echo $disabled; ?>/>
                                </div>
                            </div>
                            <div class="col-sm-9 col-md-7 col-lg-7 col-xs-9">
                                <label>Nomor Transaksi</label>
                                <input id="no_trans" name="no_trans" class="form-control" readonly="readonly" value="<?php if(isset($no_trans)){ echo $no_trans; } ?>">
                            </div>
                            <div class="col-sm-2 col-md-2 col-lg-2 col-xs-2">
                                <label style="visibility:hidden;">empty&nbsp;</label>
                                <button id="btn-proses" type="button" class="btn btn-success btn-sm proses" <?php if(isset($no_trans)){ echo 'disabled="disabled"'; } ?> <?php echo $disabled; ?>>Proses No Transaksi </button>
                            </div>
                        </div>
                        <div class="separator">&nbsp;</div>
                        <div class="row">
                            <div class="col-sm-12 col-md-12 col-lg-12 col-xs-12">
                                <label>Keterangan</label>
                                <textarea name="keterangan_heading" class="form-control n_need" rows="10" style="height:110px;" <?php echo $disabled; ?>><?php if(isset($keterangan)){ echo $keterangan; } ?></textarea>
                            </div>
                        </div>
                        <div style="margin-top:10px" class="separator">&nbsp;</div>
                        <div class="row">
                        <div class="col-sm-2 col-md-3 col-lg-4 col-xs-2">
                            <div class="form-group">
                                <label>Nomor DO.</label>
                                <div class="input-group custom-search-form">
                                    <input class="form-control" id="no_do" name="no_do" value="<?php echo (isset($no_do) ? $no_do : '') ?>"  readonly="readonly">
                                    <span class="input-group-btn">
                                        <button id="btn-do" class="btn btn-default proses" type="button" <?php if(isset($no_do)){ echo 'disabled="disabled"'; } ?>>
                                            <i class="fa fa-chevron-down"></i>
                                        </button>
                                    </span>
                                </div>
                            </div>
                        </div>
                        <div class="col-sm-2 col-md-2 col-lg-3 col-xs-2">
                            <div class="form-group">
                                <label>Transportir</label>
                                <div class="input-group custom-search-form">
                                    <input id="k_transp" name="k_transp" class="form-control" readonly="readonly" value="<?php if(isset($k_transp)){ echo $k_transp; } ?>">
                                    <span class="input-group-btn">
                                        <button id="btn-k-transp" class="btn btn-default btn-modal" type="button" url="<?php echo site_url('sales/get_k_transp_by_do_kode_pt'); ?>" label="Transportir" attr-table="kode_transportir#nama_transportir" attr-required="#kode_pt,#no_do" attr-target="transp_list" <?php echo $disabled; ?>>
                                            <i class="fa fa-chevron-down"></i>
                                        </button>
                                    </span>
                                </div>
                            </div>
                        </div>
                        <div class="col-sm-10 col-md-10 col-lg-5 col-xs-10">
                            <label>&nbsp;</label>
                            <div class="form-group">
                                <input id="nama_transp" name="nama_transp" class="form-control" readonly="readonly" value="<?php if(isset($nama_transp)){ echo $nama_transp; } ?>">
                            </div>
                        </div>
                    </div>
                    <div style="margin-top:10px" class="separator">&nbsp;</div>
                    </div>
                    <!--RIGHT COL-->
                    <div class="col-sm-6 col-md-6 col-lg-5 col-xs-6">
                        <div class="row">
                            <div class="col-sm-2 col-md-2 col-lg-8 col-xs-2">
                                <div class="form-group">
                                <label><h4 style="margin-top:0px;margin-bottom:0px;"><b>Total Pembayaran Transportir</b></h4></label>
                                    <input class="form-control heading currency2" readonly="readonly" id="total" name="total" style="display:inline;font-size:25px;height:40px;text-align:right;" value="<?php echo (isset($total) ? trim($total) : '0');?>">
                                </div>
                            </div>
                        </div>
                        <div style="margin-top:10px" class="separator">&nbsp;</div>
                        <div class="row">
                            <div class="col-sm-2 col-md-2 col-lg-8 col-xs-2">
                                <div class="form-group">
                                <label><h4 style="margin-top:0px;margin-bottom:0px;"><b>PPN 10%</b></h4></label>
                                    <input class="form-control heading currency2" readonly="readonly" id="tot_ppn" name="tot_ppn" style="display:inline;font-size:25px;height:40px;text-align:right;"  value="<?php echo (isset($tot_ppn)? trim($tot_ppn) :'0');?>">
                                </div>
                            </div>
                        </div>
                        <div style="margin-top:10px" class="separator">&nbsp;</div>
                        <div class="row">
                            <div class="col-sm-2 col-md-2 col-lg-8 col-xs-2">
                                <div class="form-group">
                                <label><h4 style="margin-top:0px;margin-bottom:0px;"><b>Total Pembayaran + PPN</b></h4></label>
                                    <input class="form-control heading currency2" readonly="readonly" id="tot_plus_ppn" name="tot_plus_ppn" style="display:inline;font-size:25px;height:40px;text-align:right;"  value="<?php echo (isset($tot_plus_ppn)?trim($tot_plus_ppn):'0');?>">
                                </div>
                            </div>
                        </div>
                        <div style="margin-top:10px" class="separator">&nbsp;</div>
                        <div class="row">
                            <div class="col-sm-2 col-md-2 col-lg-8 col-xs-2">
                                <div class="form-group">
                                <label><h4 style="margin-top:0px;margin-bottom:0px;"><b>Potongan PPH 23</b></h4></label>
                                    <input class="form-control heading currency2" readonly="readonly" id="tot_pph" name="tot_pph" style="display:inline;font-size:25px;height:40px;text-align:right;"  value="<?php echo (isset($tot_pph)?trim($tot_pph):'0');?>">
                                </div>
                            </div>
                        </div>
                        <div style="margin-top:10px" class="separator">&nbsp;</div>
                        <div class="row">
                            <div class="col-sm-2 col-md-2 col-lg-8 col-xs-2">
                                <div class="form-group">
                                <label><h4 style="margin-top:0px;margin-bottom:0px;"><b>Total Keseluruhan</b></h4></label>
                                    <input class="form-control heading currency2" readonly="readonly" id="tokes" name="tokes" style="display:inline;font-size:25px;height:40px;text-align:right;"  value="<?php echo (isset($tokes)?trim($tokes):'0');?>">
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
                            <th style="vertical-align:middle;text-align:center"><input type="checkbox" id="check-all"/></th>
                            <th style="vertical-align:middle;text-align:center"></th>
                            <th style="vertical-align:middle;text-align:left">No. Surat Jalan</th>
                            <th style="vertical-align:middle;text-align:center">Plat No.</th>
                            <th style="vertical-align:middle;text-align:right">Berat</th>
                            <th style="vertical-align:middle;text-align:right">Harga</th>        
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
                                <input type="checkbox" class="detail"  id="chk-box<?php echo $key;?>"/>
                            </td>
                             <td> 
                                <button  <?php echo $disabled; ?> id="btn-sync<?php echo $key; ?>" type="button" class="btn btn-sync btn-sm" attr-coloumn="kode_pt#no_trans#no_do" attr-data="#head-modul :input" <?php echo $c; ?>>
                                    <p id="sync-a<?php echo $key;?>" class="fa  fa-rotate-right" style="margin:0 0 0px;<?php echo $f1;?>"></p>
                                    <p id="de-sync-a<?php echo $key;?>" class="fa  fa-refresh" style="margin:0 0 0px;<?php echo $f2;?>" ></p>
                                </button>
                            </td>
                            <td>
                                 <input type="text" class="primary-key form-control" id="d_no_sj<?php echo $key;?>" readonly="readonly"  style="width:300px; text-align:left;" name="d_no_sj[]" value="<?php echo $value->no_sj ;?>">
                                 <input id="kode_hiddena0" name="kode_hiddena[]" class="form-control last" value="<?php echo $value->no_sj;?>" style="display:none;">
                            </td>
                            <td>
                                 <input class="form-control detail" id="plat_no<?php echo $key;?>" readonly="readonly"  style="width:250px; text-align:center;" name="plat_no[]" value="<?php echo $value->plat_no ;?>">
                            </td>
                            <td>
                                 <input class="form-control detail currency2" id="berat<?php echo $key;?>" readonly="readonly"  style="width:160px; text-align:right;" name="berat[]" value="<?php echo $value->berat ;?>">
                            </td>
                            <td>
                                 <input class="form-control detail currency2" id="harga<?php echo $key;?>" readonly="readonly" style="width:250px; text-align:right;"  name="harga[]" value="<?php echo number_format($value->harga, 0, ",", ".") ;?>">
                            </td>                                         
                        </tr>   
                        <?php } ?>
                        <?php }else{ ?>
                        <tr id="0">
                            <td align="center" valign="center" style="width:30px;">
                                <input type="checkbox"class="detail" id="chk-box0">
                            </td>
                             <td> 
                                <button id="btn-sync-a0" type="button" class="btn btn-sync btn-sm detail" value="0" >
                                    <p id="sync-a0" class="fa  fa-rotate-right" style="margin:0 0 0px;"></p>
                                    <p id="de-sync-a0" class="fa  fa-refresh" style="margin:0 0 0px;display:none;" ></p>
                                </button>
                            </td>
                            <td>
                                 <input type="text" class="primary-key form-control detail" id="d_no_sj" readonly="readonly"  style="width:300px; text-align:left;" name="d_no_sj[]">
                                 <input id="kode_hiddena0" name="kode_hiddena[]" class="form-control last" value="" style="display:none;">
                            </td>
                            <td>
                                 <input class="form-control detail" id="plat_no0" readonly="readonly"  style="width:250px; text-align:center;" name="plat_no[]">
                            </td>
                            <td>
                                 <input class="form-control detail currency2" id="berat0" readonly="readonly"  style="width:160px; text-align:right;" name="berat[]" value='0'>
                            </td>
                            <td>
                                <input class="form-control detail currency2" id="harga0" readonly="readonly" style="width:250px; text-align:right;" name="harga[]" value='0'>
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
                            <input <?php echo $disabled; ?> class="form-control" id="kode_npk1" name="kode_npk1" placeholder="NPK" value="<?php if(isset($kode_npk1)){ echo $kode_npk1; } ?>">
                            <span class="input-group-btn">
                                <button <?php echo $disabled; ?> id="btn-npk1" class="btn btn-default btn-modal" type="button" url="<?php echo site_url('payroll/get_biodata_short'); ?>" label="LIST NPK" attr-required="#kode_pt" attr-coloumn="kode_pt" attr-table="no_npk#nama#nama_jabatan" attr-target="npk_list1" attr-param="util_auth=1">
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
                <div class="col-sm-2 col-md-4 col-lg-2 col-xs-2">
                    <div class="form-group">
                        <label>Diajukan,</label>
                        <div class="input-group custom-search-form">
                            <input <?php echo $disabled; ?> class="form-control" id="kode_npk2" name="kode_npk2" placeholder="NPK" value="<?php if(isset($kode_npk2)){ echo $kode_npk2; } ?>">
                            <span class="input-group-btn">
                                <button <?php echo $disabled; ?> id="btn-npk2" class="btn btn-default btn-modal" type="button" url="<?php echo site_url('payroll/get_biodata_short'); ?>" label="LIST NPK" attr-required="#kode_pt" attr-coloumn="kode_pt" attr-table="no_npk#nama#nama_jabatan" attr-target="npk_list2" attr-param="util_auth=1">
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
                <div class="col-sm-2 col-md-4 col-lg-2 col-xs-2">
                    <div class="form-group">
                        <label>Diperiksa,</label>
                        <div class="input-group custom-search-form">
                            <input <?php echo $disabled; ?> class="form-control" id="kode_npk3" name="kode_npk3" placeholder="NPK" value="<?php if(isset($kode_npk3)){ echo $kode_npk3; } ?>">
                            <span class="input-group-btn">
                                <button <?php echo $disabled; ?> id="btn-npk3" class="btn btn-default btn-modal" type="button" url="<?php echo site_url('payroll/get_biodata_short'); ?>" label="LIST NPK" attr-required="#kode_pt" attr-coloumn="kode_pt" attr-table="no_npk#nama#nama_jabatan" attr-target="npk_list3" attr-param="util_auth=1">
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
                <div class="col-sm-2 col-md-4 col-lg-2 col-xs-2">
                    <div class="form-group">
                        <label>Dibuat oleh,</label>
                        <div class="input-group custom-search-form">
                            <input readonly class="form-control" id="kode_npk4" name="kode_npk4" placeholder="NPK" value="<?php echo (isset($kode_npk4) ? $kode_npk4 : $this->session->userdata['logged_in']['npk']) ?>">
                            <span class="input-group-btn">
                                <button disabled id="btn-npk4" class="btn btn-default btn-modal" type="button" url="<?php echo site_url('payroll/get_biodata_short'); ?>" label="LIST NPK" attr-required="#kode_pt" attr-coloumn="kode_pt" attr-table="no_npk#nama#nama_jabatan" attr-target="npk_list4" attr-param="util_auth=1">
                                    <i class="fa fa-chevron-down"></i>
                                </button>
                            </span>
                        </div>
                        <div class="form-group">
                            <label>&nbsp;</label>
                            <input class="form-control" id="nama_npk4" name="nama_npk4" value="<?php echo (isset($nama_npk4) ? $nama_npk4 : $this->session->userdata['logged_in']['nama']) ?>" placeholder="Nama" readonly="readonly">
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
                <button id='btn-print1' type="button" class="btn btn-primary btn-sm" attr-url="<?php echo site_url("sales/cetak_byr_transportir"); ?>" attr-coloumn="kode_pt#no_trans" modul="report#1" style="margin-left:20px;" data-toggle="tooltip" data-placement="top" title="Cetak ke layar">
                    <p class="fa fa-file-text" style="margin:0 0 0px;"></p>
                </button>
                <button id="btn-new" type="button" class="btn btn-primary btn-sm" url="<?php echo site_url('sales/form_pembayaran_transportir'); ?>" data-toggle="tooltip" data-placement="top" title="Transaksi Baru">
                    <p class="fa fa-pencil" style="margin:0 0 0px;"></p>
                </button>
                <button <?php echo $disabled; ?> id="btn-delete" type="button" class="btn btn-danger btn-sm" url="<?php echo site_url('sales/form_pembayaran_transportir'); ?>" data-toggle="tooltip" data-placement="top" title="Hapus transaksi" attr-data="#kode_pt,#no_trans,#no_do">
                    <p class="fa fa-trash-o" style="margin:0 0 0px;"></p>
                </button>
                <button <?php echo $disabled; ?> id="btn-save" toogle="disable" type="button" class="btn btn-primary btn-sm" data-toggle="tooltip" data-placement="top" title="Simpan Semua" attr-coloumn="kode_pt#no_trans">
                    <p class="fa fa-save" style="margin:0 0 0px;"></p>
                </button>
            </div>
            <div class="col-sm-3 col-md-3 col-lg-3 col-xs-3">
                <button <?php echo $disabled; ?> id="btn-hapus" role="long" type="button" class="btn btn-danger btn-sm" style="background-color:#dd4b39;" attr-coloumn="kode_pt" attr-data="#kode_pt,#no_trans,#no_do,#k_transp">Hapus Detail </button>
                <button id="btn-batal" role="long" type="button" class="btn btn-warning btn-sm" style="background-color:#C26304;" attr-coloumn="kode_pt" attr-data="#kode_pt,#no_trans">Batal Simpan</button>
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
