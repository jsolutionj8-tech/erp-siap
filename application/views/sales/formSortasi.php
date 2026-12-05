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
    optionJenis();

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
        }else if (modal == 'sj_list') {
            if (typeof row[0] !== "undefined") {
                $('#kode_sj').val($.trim(row[0]));
                $('#bersih').autoNumeric('set',$.trim(row[2]));
                $('#global-modal').modal('hide');
                $('select[name="optionJenis"]').val($.trim(row[1]));
                optionJenis();
                $('#btn-proses').focus();
            }
        }
    });

     $("#btn-proses").click(function() {
        var site_id = $('#kode_pt').val();
        var no_akhir = 0;
        var no_sj = $('#kode_sj').val();

        if (typeof site_id === "undefined" || site_id.length == 0) {
            jAlert('KODE PT KOSONG!','Warning');
            return false;
        }else if (typeof no_sj === "undefined" || no_sj.length == 0) {
            jAlert('KODE SJ KOSONG!','Warning');
            return false;
        }else{
            var url = '<?php echo site_url("sales/get_last_sortasi"); ?>/'+site_id;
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
                    var full_kode = 'SR.'+zero.pad(no_akhir)+'.'+lokasi+'/'+site_id+'/'+$('#month').val()+'-'+$('#year').val()+'.'+no_lokasi+'-'+user_id;
                    $('#kode_transaksi').val(full_kode);
                    $('#btn-proses').prop('disabled',true);

                    //prequitis proses nomer
                    $('#btn-pt').attr('disabled','disabled');
                    $('#btn-sj').attr('disabled','disabled');

                    $('#kode_ttd').focus();

                }
            });
        }
    });


     
    $(document.body).on('change','select[name="optionJenis"]' ,function() {
        optionJenis();
    })
    
    $(document).on('change',"#bruto" ,function() {
        calculate();
    });

    $(document).on('change',"#tarra" ,function() {
        calculate();
    });

    $(document).on('change',"#potongan" ,function() {
        calculate();
    });

    $(document).on('change',"#harga" ,function() {
        calculate();
    });

//end//
});


var no_lokasi = 0;
// tooltip demo
function load_masking(){
    $('input[id^="chk-box"]').removeAttr("disabled");
    $('input[id^="bjr"],input[id^="brondolan"],input[id^="total_jjg"],input[id^="berat"],input[id^="bjr"],#total_heading,#bruto,#tarra,#potongan,#bersih,#bersih_buyer,#harga').autoNumeric('init', {aSep: '.', aDec: ','});  
    $('#waktu_kirim').timeEntry({show24Hours: true});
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

function calculate(){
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
    });
}

function replicate_hidden(button){
    $(button).closest('tr').find('.primary-key').each(function(){
        var value = $(this).val();
        $(this).closest('td').find('.hidden-key').val(value);
    });
}

function optionJenis() {
    if($('select[name=optionJenis]').val() == '1' || $('select[name=optionJenis]').val() == '') {
        $('#potongan').show();
        $('#bruto').show();
        $('#tarra').show();
        $('#harga').show();
        $('#bersih_buyer').hide();
        $('.potongan').show();
        $('.bruto').show();
        $('.tarra').show();
        $('.harga').show();
        $('.bersih').css('margin-left',-1);
        $('.harga').css('margin-left',-4);
        $('.bersih').html('BERSIH :');
        $('.ttl').show();
        $('#total_heading').show();
        $('.penerima').hide();
        $('.bersih_buyer').hide();
        $('.bersih_buyer').html('BERAT BUYER :');
        $('.berat_dipilih').hide();
    } else {
        $('#potongan').hide();
        $('#bruto').hide();
        $('#tarra').hide();
        $('#harga').hide();
        $('#bersih_buyer').show();
        $('.potongan').hide();
        $('.bruto').hide();
        $('.tarra').hide();
        $('.harga').hide();
        $('.bersih').css('margin-left',-7);
        $('.bersih').html('BERAT SPB :');
        $('.ttl').hide();
        $('#total_heading').hide();
        $('.penerima').show();
        $('.bersih_buyer').show();
        $('.bersih_buyer').html('BERAT BUYER :');
        $('.berat_dipilih').show();
    }
}

</script>

<h1 class="page-header">Tanda Terima Barang Jadi</h1>
<h5><a href="<?php echo site_url('sales');?>">Sales</a> / Tanda Terima Barang Jadi</h5>
<div class="panel panel-default">
    <div class="panel-heading header-container">
        <div class="row">
            <div class="col-sm-12 col-md-12 col-lg-12 col-xs-12">
                <div class="form-inline">
                    <center>
                        <label style="font-size:24px;" class="header-label">Tanda Terima Barang Jadi</label>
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
        <form role="form" method="POST" action="<?php echo site_url('sales/proses_detail_sortasi'); ?>"  method="POST" class="form-submit" name="" sync="sync">
            <!--##-->
            <div id="top-modul">
                <input id="modul" value="trans" style="display:none;"/>
                <input id="h_flag" value="<?php if(isset($h_flag)){ echo $h_flag; }else{ echo '1'; }?>" style="display:none;"/>
                <input id="method" name="method" value="insert:all" style="display:none;"/>
                <input id="u_delete" style="display:none;" value="<?php echo site_url("sales/sortasi_buah"); ?>">
                <input id="user" style="display:none;" value="<?php echo $this->session->userdata['logged_in']['iduser']; ?>">
                <input id="month" style="display:none;" value="<?php echo date("m"); ?>">
                <input id="year" style="display:none;" value="<?php echo  date("Y"); ?>">
            </div>
            <!--##--> 
            <div id="head-modul">
                <div class="row-fluid">
                    <!--TOP COL-->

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
                            <div class="col-sm-10 col-md-9 col-lg-4 col-xs-10">
                                <label>&nbsp;</label>
                                <div class="form-group">
                                   <input class="form-control n_need" readonly="readonly" id="nama_pt" value="<?php if(isset($site['nama_pt'])){ echo $site_fullname." - ".$site['nama_pt']; } ?>">
                                </div>
                            </div>
                            <div class="col-sm-4 col-md-5 col-lg-2 col-xs-4">
                                <div class="form-group">
                                    <label>Tanggal</label>
                                    <input id="tgl_transaksi" name="tgl_transaksi" class="form-control datetime" value="<?php if(isset($tgl_transaksi)){ echo $tgl_transaksi; }else{ echo date('d/m/Y'); }?>" <?php echo $disabled; ?>/>
                                </div>
                            </div>
                        </div>
                        <div class="separator">&nbsp;</div>
                    <!--LEFT COL-->
                        <div class="separator">&nbsp;</div>
                        <div class="separator">&nbsp;</div>
                        <div class="row">
                            <div class="col-sm-9 col-md-7 col-lg-3 col-xs-9">
                                <label>Nomor SJ.</label>
                                <div class="input-group custom-search-form">
                                    <input readonly class="form-control" id="kode_sj" name="kode_sj"  value="<?php if(isset($no_sj)){ echo $no_sj; }?>">
                                    <span class="input-group-btn">
                                        <button  id="btn-sj"  <?php echo $disabled; ?> class="btn btn-default btn-modal" type="button" url="<?php echo site_url('sales/listSpb'); ?>" label="LIST SPB" attr-required="#kode_pt" attr-param="is_approved=true" attr-coloumn="kode_pt" attr-table="no_sj#jenis_barang#berat" attr-hidden="jenis_barang#berat" attr-target="sj_list" >
                                            <i class="fa fa-chevron-down"></i>
                                        </button>
                                    </span>
                                </div>
                            </div>
                            <div class="col-sm-9 col-md-7 col-lg-3 col-xs-9">
                                <label>No.Transaksi</label>
                                <input id="kode_transaksi" name="kode_transaksi" class="form-control" required='required' readonly="readonly" value="<?php if(isset($no_transaksi)){ echo $no_transaksi; } ?>">
                            </div>
                            <div class="col-sm-9 col-md-7 col-lg-3 col-xs-9">
                                <label>&nbsp;</label><br>
                                <button id="btn-proses" type="button" class="btn btn-success btn-sm proses" <?php if(isset($no_transaksi)){ echo 'disabled="disabled"'; } ?>>Proses No </button>
                            </div>
                        </div>  
                  
                </div>
                <div class="separator">&nbsp;</div>
                <div class="separator">&nbsp;</div>
                <div class="separator">&nbsp;</div>        
                <div class="row">
                    <div class="col-sm-4 col-md-4 col-lg-3 col-xs-4">
                        <label>Jenis Barang/Produk</label>
                        <select <?php echo $disabled; ?> class="form-control" disabled name="optionJenis" style="height:35px">
                          <?php
                            foreach ($produk as $row) {
                                $selected = '';
                                if($row->kode_produk == $jenis) {
                                  $selected = 'selected="selected"';
                                } else {

                                }
                                echo '<option style="height:150px" value="' . $row->kode_produk . '"'.$selected.'> ' . $row->nama_produk .($row->nama_produk == $row->inisial ? '' : ' ('.$row->inisial . ')').'</option>';
                            }
                          ?>
                        </select>
                    </div>
                </div>              
                <div class="row">&nbsp;</div>
                <div class="row">&nbsp;</div>
                <div class="middle-container">
                    <div class="pembungkus">
                        <div class="row">
                            <div class="col-sm-12 col-md-12 col-lg-12 col-xs-12">
                                <div class="form-inline" style="float:left;">
                                    <label class="label-container" style="width:100px;">NO TTD : </label>
                                    <input <?php echo $disabled; ?> id="kode_ttd" name="kode_ttd" class="form-control n_need" style="background-color:white !important;" value="<?php if(isset($no_ttd)){ echo $no_ttd; } ?>">
                                    &nbsp;
                                    <label class="label-container bruto" style="width:100px;">BRUTO : </label>
                                    <input <?php echo $disabled; ?> id="bruto" name="bruto" class="form-control number-field n_need" style="background-color:white !important;" value="<?php if(isset($bruto)){ echo $bruto; }else{ echo '0'; } ?>">
                                    &nbsp;
                                    <label class="label-container tarra" style="width:100px;">TARRA : </label>
                                    <input <?php echo $disabled; ?> id="tarra" name="tarra" class="form-control number-field n_need" style="background-color:white !important;" value="<?php if(isset($tarra)){ echo $tarra; }else{ echo '0'; } ?>">
                                </div>
                            </div>
                        </div>
                        <div class="separator">&nbsp;</div>
                        <div class="row">
                            <div class="col-sm-12 col-md-12 col-lg-12 col-xs-12">
                                <div class="form-inline" style="float:left;">
                                    <label class="label-container potongan" style="width:100px;">POTONGAN : </label>
                                    <input <?php echo $disabled; ?> id="potongan" name="potongan" class="form-control number-field n_need" style="background-color:white !important;" value="<?php if(isset($potongan)){ echo $potongan; }else{ echo '0'; } ?>">
                                    &nbsp;
                                    <label class="label-container bersih" style="width:100px;">BERSIH : </label>
                                    <input <?php echo $disabled; ?> id="bersih" name="bersih" class="form-control number-field n_need" style="background-color:yellow !important; color:red;" readonly="readonly" value="<?php if(isset($bersih)){ echo $bersih; }else{ echo '0'; } ?>">
                                    &nbsp;
                                    <label class="label-container bersih_buyer" style="width:100px;">BERAT BUYER : </label>
                                    <input <?php echo $disabled; ?> id="bersih_buyer" name="bersih_buyer" class="form-control number-field n_need"  value="<?php if(isset($bersih_buyer)){ echo $bersih_buyer; }else{ echo '0'; } ?>">
                                    &nbsp;
                                    <label class="label-container harga" style="width:100px;">HARGA : </label>
                                    <input <?php echo $disabled; ?> id="harga" name="harga" class="form-control number-field n_need" style="background-color:white !important;" value="<?php if(isset($harga)){ echo $harga; }else{ echo '0'; } ?>">                             
                                    <label class="berat_dipilih">Berat yg dipilih : </label>
                                        <?php 
                                            $choose_1 = 'checked';
                                            $choose_2 = '';
                       
                                            if (isset($choose)){
                                                if ($choose == 1) {
                                                    $choose_1 = 'checked';
                                                    $choose_2 = '';
                                                } else if($choose == 2) {
                                                    $choose_1 = '';
                                                    $choose_2 = 'checked';
                                                }
                                            }
                                        ?>
                                    <label class="radio-inline berat_dipilih">
                                        <input <?php echo $disabled; ?> type="radio" name="optionBerat" id="optionBerat1" value="1" <?php echo $choose_1; ?>>SPB
                                    </label>
                                    <label class="radio-inline berat_dipilih">
                                        <input <?php echo $disabled; ?> type="radio" name="optionBerat" id="optionBerat2" value="2" <?php echo $choose_2; ?>>Buyer
                                    </label>
                                </div>
                            </div>
                        </div>
                        <div class="separator">&nbsp;</div>
                        <div class="row">
                            <div class="col-sm-12 col-md-12 col-lg-12 col-xs-12">
                                <div class="form-inline" style="float:left;">
                                    <label class="label-container" style="width:100px;">TGL TTD : </label>
                                    <input <?php echo $disabled; ?> id="tgl_ttd" name="tgl_ttd" class="form-control datetime" style="background-color:white !important;" value="<?php if(isset($tgl_ttd)){ echo $tgl_ttd; }else{ echo date('d/m/Y'); }?>"/>
                                </div>
                            </div>
                        </div>
                        <div class="separator">&nbsp;</div>
                        <div class="row penerima" style="display:none">
                            <div class="col-sm-12 col-md-12 col-lg-12 col-xs-12">
                                <div class="form-inline" style="float:left;">
                                    <label class="label-container" style="width:100px;">PENERIMA : </label>
                                    <input <?php echo $disabled; ?> id="penerima" name="penerima" class="form-control" style="background-color:white !important;" value="<?php if(isset($penerima)){ echo $penerima; }else{ echo ''; }?>"/>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-sm-12 col-md-12 col-lg-12 col-xs-12">
                        <div class="separator">&nbsp;</div>
                        <div class="row">
                            <div class="col-sm-12 col-md-12 col-lg-12 col-xs-12">
                                <label class="ttl">Total</label>
                                <div class="form-group">
                                    <input id="total_heading" name="total_heading" readonly="readonly" class="form-control n_need" style="font-size:30px;text-align:right; height:50px;cursor:text !important;" value="<?php if(isset($total_harga)){ echo $total_harga; }else{ echo '0'; } ?>">
                                </div>
                            </div>
                        </div>
                    </div>
            <div class="row">&nbsp;</div>
            <div class="row">&nbsp;</div>
            <div class="row">&nbsp;</div>
            <div class="row button-container">
                <div class="col-sm-9 col-md-9 col-lg-9 col-xs-9">
                    <button id="btn-new" type="button" class="btn btn-primary btn-sm" url="<?php echo site_url('sales/formSortasi'); ?>" data-toggle="tooltip" data-placement="top" title="Transaksi Baru">
                        <p class="fa fa-pencil" style="margin:0 0 0px;" attr-data="#kode_pt,#kode_sj,#kode_do,#tgl_transaksi"></p>
                    </button>
                    <button <?php echo $disabled; ?> id="btn-delete" type="button" class="btn btn-danger btn-sm" url="<?php echo site_url('sales/formSortasi'); ?>"  data-toggle="tooltip" data-placement="top" title="Hapus transaksi" attr-data="#kode_pt,#kode_transaksi,#kode_sj,#tgl_transaksi">
                        <p class="fa fa-trash-o" style="margin:0 0 0px;"></p>
                    </button>
                    <button <?php echo $disabled; ?> id="btn-save" toogle="disable" type="button" class="btn btn-primary btn-sm" data-toggle="tooltip" data-placement="top" title="Simpan Semua" attr-coloumn="#kode_pt#kode_transaksi">
                        <p class="fa fa-save" style="margin:0 0 0px;"></p>
                    </button>
                </div>
                <div class="col-sm-3 col-md-3 col-lg-3 col-xs-3">
                    <!-- <button <?php echo $disabled; ?> id="btn-hapus" role="long" type="button" class="btn btn-danger btn-sm" style="background-color:#dd4b39;" attr-coloumn="kode_pt" attr-data="#kode_pt,#kode_sj,#tgl_transaksi">Hapus Detail </button> -->
                    <button id="btn-batal" role="long" type="button" class="btn btn-warning btn-sm" style="background-color:#C26304;" attr-coloumn="kode_pt" attr-data="#kode_pt,#kode_transaksi,#kode_sj">Batal Simpan</button>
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