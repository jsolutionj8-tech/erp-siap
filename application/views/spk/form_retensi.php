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
// tooltip demo
$(document).ready(function() {
    load_masking();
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
                $('#no_spk').val('');
                $('#btn-spk').removeAttr("disabled");
                $('#no_retensi').val('');
                $('#btn-proses').removeAttr("disabled");
            }
        }else if (modal == 'spk_list') {
            if (typeof row[0] !== "undefined") {
                $('#no_spk').val($.trim(row[0]));
                $('#persen_retensi').val($.trim(row[1]));
                $('#global-modal').modal('hide');
                $('#no_retensi').val('');
                $('#total_bahp').val('0');
                $('#total_retensi').val('0');
                $('#btn-proses').removeAttr("disabled");
                reset_data();
                load_masking();
            }
        }else if (modal.indexOf('npk_list') >= 0) {
            if (typeof row[0] !== "undefined") {
                var index = modal.replace('npk_list','');
                $('#kode_npk'+index).val($.trim(row[0]));
                $('#nama_npk'+index).val($.trim(row[1]));
                $('#global-modal').modal('hide');
            }
        }else if (modal.indexOf('bahp_list') >= 0) {
            if (typeof row[0] !== "undefined") {

                var list = new Array();
                $("input[id^='input-nobahp']").not(this).each(function() {
                    var param = $(this).val();
                    list.push(param);
                });

                if(jQuery.inArray($.trim(row[1]),list) != -1){
                    jAlert('Nomor sudah dipakai!','Warning');
                    $('#input-nobahp'+index).val('');
                    return false;
                } else {
                    var index = modal.replace('bahp_list','');
                    $('#input-nobahp'+index).val($.trim(row[1]));
                    $('#jml-bahp'+index).val($.trim(row[0]));
                    $('#global-modal').modal('hide');
                    load_masking();
                    calculate_total();
                }
            }
        }
    });

    $("#btn-proses").click(function() {
        var site_id = $('#kode_pt').val();
        var no_spk = $('#no_spk').val();

        var no_akhir = 0;
        if (typeof site_id === "undefined" || site_id.length == 0) {
            jAlert('KODE PT KOSONG!','Warning');
            return false;
        }

        if (typeof no_spk === "undefined" || no_spk.length == 0) {
            jAlert('NO SPK KOSONG!','Warning');
            return false;
        }

        var len = $('#table-body').length;
        var sat = $('#table-body tr:first').find('td:nth-child(2)').find('input:text').val();
        if (len > 1 || (sat != "" && sat != '0')) {
            jAlert("HAPUS DETAIL TERLEBIH DAHULU","Warning");
            return false;
        }else{
            $.ajax({ // ajax call starts
                url: '<?php echo site_url("spk/get_last_retensi"); ?>/'+site_id, // JQuery loads serverside.php
                dataType: 'json', // Choosing a JSON datatype
                data: null,
                success: function(data) // Variable data contains the data we get from serverside
                { 
                    var n = data.rtnData.length;
                    var zero = new Padder(3);
                    if (n != 0) {
                        $.each(data.rtnData, function(i,row){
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
                    var full_kode = 'RTN.'+zero.pad(no_akhir)+'/'+site_id+'/'+month+'-'+year+'.'+no_lokasi+'-'+user_id;
                    $('#no_retensi').val(full_kode);

                    //prequitis proses nomer
                    $('#btn-pt').attr('disabled','disabled');
                    $('#btn-proses').attr('disabled','disabled');
                    
                    //call spk heading
                    no_spk = no_spk.replace(/\//g,'_');
                    $.ajax({ // ajax call starts
                        url: '<?php echo site_url("spk/get_heading_bahp_by_spk"); ?>/'+no_spk, // JQuery loads serverside.php
                        dataType: 'json', // Choosing a JSON datatype
                        data: null,
                        success: function(data) // Variable data contains the data we get from serverside
                        { 
                            var arr = new Array;
                            var n = data.bappHeading.length;
                            if (n != 0) {
                                $('#table-body').html('');
                                $.each(data.bappHeading, function(i,row){
                                    var data = [row.no_bapp,row.no_bapp,row.nilai_inti,'1'];
                                    append_table(i,data);  
                                });
                                $('#jml').html('Jumlah Baris :'+n);
                                load_masking();
                                $('#table-body :input').not('input[type=checkbox]').attr('disabled','disabled');
                                calculate_total();
                            }else{
                                jAlert("DATA KOSONG!","Warning");
                                reset_data();
                            }
                        }
                    }); 
                }
            });
        } 
    });
//end//
});

var check = new Array();
var no_lokasi = 0;
function load_masking(){
    $('input[id^="chk-box"]').removeAttr("disabled");
    $('input[id^="jml-bahp"],#total_bahp,#total_retensi,#persen_retensi').autoNumeric('init', {aSep: '.', aDec: ','});  
}

function reset_text_field(level){
    if (level == '1') {
        $('#kode_pt').val('');
        $('#nama_pt').val('');
    }
    if (level == '2') {
        $('#no_spk').val('');   
    }
    $('#no_retensi').val('');
    $('#total_bahp').autoNumeric('set', '0');
    $('#total_retensi').autoNumeric('set', '0');
    reset_data();
}

function calculate_total() {
    var jml_bahp = 0;
    var jml_retensi = 0;
    $("input[id^='input-nobahp']").each(function(x,cow) {
        index = $(this).closest('tr').attr('index'); 
        var jumlah = parseFloat($('#jml-bahp'+index).autoNumeric('get'));
        jml_bahp += jumlah;
    });
    var persen_retensi = $('#persen_retensi').autoNumeric('get');
    if(persen_retensi == '') {
        ret_percent = 10/100;
    } else {
        ret_percent = persen_retensi/100;
    }

    jml_retensi = jml_bahp * ret_percent ; 

    $('#total_bahp').autoNumeric('set', jml_bahp);
    $('#total_retensi').autoNumeric('set', jml_retensi);

    var terbilang = '# '+ $.trim(to_text(jml_retensi)).toUpperCase()+' RUPIAH'+' #';
    $('#input-terbilang-id').val(terbilang);
}

function add_row(){
    var len = $('#table-body tr:last').closest('tr').attr('index');
    var i = parseInt(len) + 1;
    var jum = parseInt(i)+1;

    var data = ['','','0','1'];
    append_table(i,data);

    $('#jml').html('Jumlah Baris :'+jum);
}

function remove_row(){
    $('input[id^="chk-box"]:checked').closest('tr').remove();
    if ($('input[id^="chk-box"]').closest('table tr').length == 0) {
        reset_data();
    };

    calculate_total();

    var len = $('#table-body tr').length;
    var jum = parseInt(len);
    $('#jml').html('Jumlah Baris :'+jum);
}

function reset_data(){
    $('#table-body').html("");
    var data = ['','','0','1'];
    append_table(0,data);

    $('#jml').html('Jumlah Baris :'+1);
    load_masking();
}

function complete_transaction(){
    $('.form-submit :input').not('#btn-batal,#btn-new,button[id^="btn-print"]').attr('disabled','disabled');
    $('#blok-key').show();
    
}

function reset_transaction(){
    $('.form-submit :input').not('#btn-proses,input[id^="optionBarang-"],input[id^="satuan"]').removeAttr('disabled');
    $('#blok-key').hide();
}

function replicate_hidden(button){
    var value = $(button).closest('tr').find('.primary-key').val();
    $(button).closest('tr').find('.hidden-key').val(value);
}

function append_table(i,data){
    var chk_id     = 'chk-box'+i;
    var nobahp     = 'input-nobahp'+i;
    var hid_nobahp = 'hid-nobahp'+i;
    var btn_bahp   = 'btn-nobahp'+i;
    var jml_bahp   = 'jml-bahp'+i;
    var flag_id    = 'flag'+i;
    var target     = 'bahp_list'+i;
    var url        = "<?php echo site_url('spk/get_list_bahp_open_retensi'); ?>";
    $('#table-body').append('<tr index="'+i+'">'
            +'<td style="text-align: center">'
                +'<input id="'+chk_id+'" type="checkbox"/>'
                +'<div id="'+flag_id+'" value="'+data[3]+'" class="flag"></div>'
            +'</td>'
            +'<td style="width:480px;">'
              +'<div class="input-group custom-search-form">'
                +'<input id="'+nobahp+'" readonly="readonly"  name="nobahp[]"  class="form-control primary-key" style="cursor:pointer !important;text-align:center;" value="'+data[0]+'" <?php echo $disabled;?>>'            
                +'<input type="hidden" id="'+hid_nobahp+'" name="hid_nobahp[]"  class="form-control" value="'+data[1]+'">'
                +'<span class="input-group-btn">'
                    +'<button id="'+btn_bahp+'" class="btn btn-default btn-modal" type="button" url="'+url+'" label="NO. BAHP" attr-table="no_bapp#nilai_inti" attr-required="#no_spk,#kode_pt" attr-hidden="nilai_inti" attr-target="'+target+'">'
                        +'<i class="fa fa-chevron-down"></i>'
                    +'</button>'
                +'</span>'
              +'</div>'  
            +'</td>'
            +'<td><input readonly id="'+jml_bahp+'" name="jml_bahp[]" class="form-control" value="'+data[2]+'" style="text-align: right"></td>'
        +'</tr>');
    load_masking();
}

</script>

<h1 class="page-header">Transaksi Retensi</h1>
<h5><a href="<?php echo site_url('sales');?>">Spk</a> / Transaksi Retensi</h5>
<form role="form" action="<?php echo site_url('spk/trans_retensi'); ?>"  method="POST" class="form-submit" name="" sync="sync">
<div class="panel panel-default">
    <div class="panel-heading  header-container">
        <div class="row">
            <div class="col-sm-12 col-md-12 col-lg-12 col-xs-12">
                <div class="form-inline">
                    <center>
                        <label style="font-size:24px;" class="header-label">Transaksi Retensi</label>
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
        <!--##-->
        <div id="top-modul">
            <input id="modul" value="trans" style="display:none;"/>
            <input id="h_flag" value="<?php if(isset($h_flag)){ echo $h_flag; }else{ echo '1'; }?>" style="display:none;"/>
            <input id="method" name="method" value="insert:all" style="display:none;"/>
            <input id="u_delete" style="display:none;" value="<?php echo site_url("spk/trans_retensi"); ?>">
            <input id="user" style="display:none;" value="<?php echo $this->session->userdata['logged_in']['iduser']; ?>">
            <input id="month" style="display:none;" value="<?php echo date("m"); ?>">
            <input id="year" style="display:none;" value="<?php echo  date("Y"); ?>">
        </div>
        <!--##--> 
        <div class="row-fluid">
            <div id="head-modul">
                <!--TOP COL-->
                <div class="col-sm-7 col-md-7 col-lg-7 col-xs-7">
                    <div class="pembungkus">
                        <div class="row">
                            <div class="col-sm-12 col-md-12 col-lg-12 col-xs-12">
                                <div class="form-inline pembungkus-lokasi" style="float:left;">
                                    <label>Domisili : </label>
                                    <div class="form-group">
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
                    </div>
                    <div class="separator">&nbsp;</div>
                    <div class="row">
                        <div class="col-sm-3 col-md-3 col-lg-3 col-xs-3">
                            <label>PT / SITE</label>
                            <div class="input-group custom-search-form">
                                <input <?php echo $disabled; ?> class="form-control" readonly="readonly" id="kode_pt" name="kode_pt" value="<?php if(isset($kode_pt)){ echo $kode_pt; } ?>">
                                <span class="input-group-btn">
                                    <button <?php echo $disabled; ?> id="btn-pt" class="btn btn-default btn-modal" type="button" url="<?php echo site_url('accounting/list_site'); ?>" label="PT/SITE" attr-option="1" attr-table="kode_pt#no_lokasi#area#nama_pt#option_level" attr-hidden="no_lokasi#option_level" attr-target="site_list">
                                        <i class="fa fa-chevron-down"></i>
                                    </button>
                                </span>
                            </div>
                        </div>
                        <div class="col-sm-9 col-md-9 col-lg-9 col-xs-9">
                            <label>&nbsp;</label>
                            <div class="form-group">
                                <input class="form-control n_need" readonly="readonly" id="nama_pt" value="<?php if(isset($site['nama_pt'])){ echo $site_fullname." - ".$site['nama_pt']; } ?>">
                            </div>
                        </div>
                    </div>
                    <div class="separator">&nbsp;</div>
                    <div class="separator">&nbsp;</div>
                </div>
                <!--LEFT COL-->
                <div class="col-sm-6 col-md-6 col-lg-7 col-xs-6">
                    <div class="row">
                        <div class="col-sm-3 col-md-3 col-lg-3 col-xs-3">
                            <div class="form-group">
                                <label>Tanggal</label>
                                <input id="tgl_retensi" name="tgl_retensi" class="form-control datetime" value="<?php if(isset($tgl_retensi)){ echo $tgl_retensi; }else{ echo date('d/m/Y'); }?>" <?php echo $disabled; ?>/>
                            </div>
                        </div>
                        <div class="col-sm-9 col-md-9 col-lg-9 col-xs-9">
                            <label>Nomor SPK.</label>
                            <div class="input-group custom-search-form">
                                <input id="no_spk" name="no_spk" class="form-control" readonly="readonly" value="<?php if(isset($no_spk)){ echo $no_spk;}?>">
                                <input id="persen_retensi" name="persen_retensi" value="<?php if(isset($persen_retensi)){ echo $persen_retensi;}?>" type="hidden">
                                <span class="input-group-btn">
                                    <button <?php echo $disabled;?> id="btn-spk" class="btn btn-default btn-modal" type="button" url="<?php echo site_url('spk/get_no_spk_for_retensi'); ?>" label="NO. SPK" attr-table="no_spk#persen_retensi" attr-required="#kode_pt" attr-hidden="persen_retensi" attr-target="spk_list">
                                        <i class="fa fa-chevron-down"></i>
                                    </button>
                                </span>
                            </div>
                        </div>
                    </div>
                    <div class="separator">&nbsp;</div>
                    <div class="row"></div>
                    <div class="separator">&nbsp;</div>
                    <div class="row">
                        <div class="col-sm-10 col-md-10 col-lg-10 col-xs-10">
                            <label>Nomor Retensi.</label>
                            <input id="no_retensi" name="no_retensi" class="form-control" readonly="readonly" value="<?php if(isset($no_retensi)){ echo $no_retensi; } ?>">
                        </div>
                        <div class="col-sm-2 col-md-2 col-lg-2 col-xs-2">
                            <label style="visibility:hidden;">empty&nbsp;</label>
                            <button id="btn-proses" type="button" class="btn btn-success btn-sm proses" <?php if(isset($no_retensi)){ echo 'disabled="disabled"'; } ?>>Proses No Retensi. </button>
                        </div>
                    </div>
                </div>
                <div class="col-sm-7 col-md-7 col-lg-7 col-xs-7">
                    <div class="separator">&nbsp;</div>
                    <div class="row">
                        <div class="col-sm-6 col-md-6 col-lg-6 col-xs-6">
                            <label><h4><b>Total BAHP</b></h4></label>
                            <div class="form-group">
                                <input id="total_bahp" name="total_bahp" readonly="readonly" class="n_need form-control" style="display: inline; font-size: 25px; height: 40px; text-align: right;" value="<?php if(isset($total_bahp)){ echo $total_bahp; }else{ echo '0'; }?>">
                            </div>
                        </div>
                        <div class="col-sm-6 col-md-6 col-lg-6 col-xs-6">
                            <label><h4><b>Total Retensi</b></h4></label>
                            <div class="form-group">
                                <input id="total_retensi" name="total_retensi" readonly="readonly" class="n_need form-control" style="display: inline; font-size: 25px; height: 40px; text-align: right;" value="<?php if(isset($total_retensi)){ echo $total_retensi; }else{ echo '0'; }?>">
                            </div>
                        </div>
                    </div>
                    <div class="separator">&nbsp;</div>  
                    <div class="row">
                        <div class="col-sm-12 col-md-12 col-lg-12 col-xs-12">
                            <label><h4><b>Terbilang</b></h4></label>
                            <div class="form-group">
                                 <input id="input-terbilang-id" name="input-terbilang-id" attr="2" readonly="readonly" class="n_need form-control" style="display: inline; font-size: 18px; height: 40px; text-align: left;" value="<?php if(isset($terbilang)){ echo '# '.strtoupper($terbilang).' RUPIAH # '; }?>">
                            </div>
                        </div>
                    </div>
                </div>
                <div class="separator">&nbsp;</div>
                <div class="separator">&nbsp;</div>
            </div>
            <div class="col-sm-12 col-md-12 col-lg-12 col-xs-12 resize" style="margin-top:20px;margin-left:10px">
                <div class="row" id="table-row">
                    <table id="table-fixed" class="table table-bordered table-hover"  style="margin-bottom:-5px;width:910px">
                        <thead>
                            <tr>
                                <th style="width:10px;text-align:center"><input type="checkbox" id="check-all"/></th>
                                <th>No. BAHP</th>
                                <th style="text-align: right">Total BAHP</th>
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
                            <tr index="<?php echo $key; ?>">
                                <td style="text-align: center">
                                    <input <?php echo $disabled; ?> id="chk-box<?php echo $key; ?>" type="checkbox"/>
                                    <div id="flag<?php echo $key; ?>" value="<?php echo $value->flag; ?>" class="flag"></div>
                                </td>
                                <td style="width:480px;">
                                    <div class="input-group custom-search-form">
                                        <input id="input-nobahp<?php echo $i;?>" readonly="readonly"  name="nobahp[]"  class="form-control primary-key" style="cursor:pointer !important;text-align:center;" value="<?php echo $value->no_bahp;?>" <?php echo $disabled;?>>
                                        <input type="hidden" id="hid-nobahp<?php echo $i;?>"  name="hid_nobahp[]"  class="form-control" value="<?php echo $value->no_bahp;?>">
                                        <span class="input-group-btn">
                                            <button id="btn-nobahp<?php echo $key; ?>" class="btn btn-default btn-modal" type="button" <?php echo $disabled;?> url="<?php echo site_url('spk/get_list_bahp_open_retensi'); ?>" label="NO. BAHP" attr-table="no_bapp#nilai_inti" attr-required="#no_spk,#kode_pt" attr-hidden="nilai_inti" attr-target="bahp_list<?php echo $key; ?>">
                                                <i class="fa fa-chevron-down"></i>
                                            </button>
                                        </span>
                                    </div>
                                </td>
                                <td><input readonly="readonly" id="jml-bahp<?php echo $key; ?>" name="jml_bahp[]" class="form-control" style="text-align:right" value="<?php if(isset($value->jml_bahp)){ echo $value->jml_bahp; }?>"></td>
                            </tr>   
                            <?php } ?>
                            <?php }else{ ?>
                            <tr index="0">
                                <td style="text-align: center">
                                    <input id="chk-box0" type="checkbox"/>
                                    <div id="flag0" value="1" class="flag"></div>
                                </td>
                                <td style="width:480px;">
                                    <div class="input-group custom-search-form">
                                        <input id="input-nobahp0"  name="nobahp[]" readonly="readonly" class="form-control primary-key" style="cursor:pointer !important;text-align:center;" <?php echo $disabled;?>>
                                        <input type="hidden" id="hid-nobahp0"  name="hid_nobahp[]"  class="form-control">
                                        <span class="input-group-btn">
                                            <button id="btn-nobahp0" class="btn btn-default btn-modal" type="button" <?php echo $disabled;?>  url="<?php echo site_url('spk/get_list_bahp_open_retensi'); ?>" label="NO. BAHP" attr-table="no_bapp#nilai_inti" attr-required="#no_spk,#kode_pt" attr-hidden="nilai_inti" attr-target="bahp_list0">
                                                <i class="fa fa-chevron-down"></i>
                                            </button>
                                        </span>
                                    </div>
                                </td>
                                <td><input readonly="readonly" id="jml-bahp0" name="jml_bahp[]" class="form-control" style="text-align:right" value='0'></td>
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
                        <label>Disetujui,</label>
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
                        <label>Diperiksa,</label>
                        <div class="input-group custom-search-form">
                            <input <?php echo $disabled; ?> class="form-control" id="kode_npk4" name="kode_npk4" placeholder="NPK" value="<?php if(isset($kode_npk4)){ echo $kode_npk4; } ?>">
                            <span class="input-group-btn">
                                <button <?php echo $disabled; ?> id="btn-npk4" class="btn btn-default btn-modal" type="button" url="<?php echo site_url('payroll/get_biodata_short'); ?>" label="LIST NPK" attr-required="#kode_pt" attr-coloumn="kode_pt" attr-table="no_npk#nama#nama_jabatan" attr-target="npk_list4" attr-param="util_auth=1">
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
                <div class="col-sm-2 col-md-4 col-lg-2 col-xs-2">
                    <div class="form-group">
                        <label>Dibuat oleh,,</label>
                        <div class="input-group custom-search-form">
                            <input readonly class="form-control" id="kode_npk5" name="kode_npk5" placeholder="NPK" value="<?php if(isset($kode_npk5)){ echo $kode_npk5; }else{echo $this->session->userdata['logged_in']['npk']; }?>">
                            <span class="input-group-btn">
                                <button disabled id="btn-npk5" class="btn btn-default btn-modal" type="button" url="<?php echo site_url('payroll/get_biodata_short'); ?>" label="LIST NPK" attr-required="#kode_pt" attr-coloumn="kode_pt" aattr-table="no_npk#nama#nama_jabatan" attr-target="npk_list5" attr-param="util_auth=1">
                                    <i class="fa fa-chevron-down"></i>
                                </button>
                            </span>
                        </div>
                        <div class="form-group">
                            <label>&nbsp;</label>
                            <input class="form-control" id="nama_npk5" name="nama_npk5" value="<?php if(isset($nama_npk5)){ echo $nama_npk5; }else{echo $this->session->userdata['logged_in']['nama'];}?>" placeholder="Nama" readonly="readonly">
                        </div>
                    </div>
                </div>

            </div>
        </div>
        <div class="row">&nbsp;</div>
            <div class="row button-container">
                <div class="col-sm-9 col-md-9 col-lg-9 col-xs-9">
                    <button title="Tambah baris" id="btn-add-row" type="button" class="btn btn-primary btn-sm detail" data-toggle="tooltip" data-placement="top" <?php echo $disabled;?>>
                        <p class="fa fa-plus" style="margin:0 0 0px;"></p>
                    </button>
                    <button id='btn-print1' type="button" class="btn btn-primary btn-sm" attr-url="<?php echo site_url("spk/cetak_retensi"); ?>" attr-coloumn="kode_pt#no_retensi" modul="report#1" style="margin-left:20px;" data-toggle="tooltip" data-placement="top" title="Cetak ke layar">
                        <p class="fa fa-file-text" style="margin:0 0 0px;"></p>
                    </button>
                    <button id="btn-new" type="button" class="btn btn-primary btn-sm" url="<?php echo site_url('spk/form_retensi'); ?>" data-toggle="tooltip" data-placement="top" title="Transaksi Baru">
                        <p class="fa fa-pencil" style="margin:0 0 0px;"></p>
                    </button>
                    <button <?php echo $disabled; ?> id="btn-delete" type="button" class="btn btn-danger btn-sm" url="<?php echo site_url('spk/form_retensi'); ?>" data-toggle="tooltip" data-placement="top" title="Hapus transaksi" attr-data="#kode_pt,#no_retensi,#no_spk,#tgl_retensi">
                    <p class="fa fa-trash-o" style="margin:0 0 0px;"></p>
                    </button>
                    <button <?php echo $disabled; ?> id="btn-save" toogle="disable" type="button" class="btn btn-primary btn-sm" data-toggle="tooltip" data-placement="top" title="Simpan Semua" attr-coloumn="kode_pt#no_retensi">
                        <p class="fa fa-save" style="margin:0 0 0px;"></p>
                    </button>
                </div>
                <div class="col-sm-3 col-md-3 col-lg-3 col-xs-3">
                    <button <?php echo $disabled; ?> id="btn-hapus" role="long" type="button" class="btn btn-danger btn-sm" style="background-color:#dd4b39;"  attr-coloumn="kode_pt" attr-data="#kode_pt,#no_retensi,#no_spk,#tgl_retensi">Hapus Detail </button>
                    <button id="btn-batal" role="long" type="button" class="btn btn-warning btn-sm" style="background-color:#C26304;" attr-coloumn="kode_pt" attr-data="#kode_pt,#no_retensi,#no_spk,#tgl_retensi">Batal Simpan</button>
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