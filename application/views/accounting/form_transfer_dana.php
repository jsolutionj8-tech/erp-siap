    <?php 
    $disabled="";
    if (isset($h_flag) && trim($h_flag) == '2'){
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
    var pt1 ='';var pt2 ='';
    $(document).on('click', '#global-sel-id tr' ,function() {
        var row = $(this).find('td').map(function() {
           return $(this).text();
        }).get();

        var modal = $('#global-sel-id').attr('modal');
        
                
        if (modal == 'site_list') {
            if (typeof row[0] !== "undefined" && row[1] != "") {
                if (typeof check_detail !== 'undefined' && $.isFunction(check_detail)) {
                    var result = check_detail();
                    if (result == false) {
                        return false;
                    };
                }

                $('#kode_pt').val($.trim(row[0]));
                get_site_name('<?php echo site_url("accounting/get_accounting_pt_name"); ?>',$.trim(row[0]),$.trim(row[1]));
                $('#no_lokasi').val($.trim(row[2]));
                pt1 = $.trim(row[5]);
                if($('#kode_pt_penerima').val() !=''){
                    get_jurnal(pt1,pt2);
                }
                $('#global-modal').modal('hide');
            }
        }else  if (modal == 'site_list2') {
            if (typeof row[0] !== "undefined" && row[1] != "") {
                if (typeof check_detail !== 'undefined' && $.isFunction(check_detail)) {
                    var result = check_detail();
                    if (result == false) {
                        return false;
                    };
                }
                pt_out = $("#kode_pt").val();
                pt_in  = $.trim(row[0]);
                if(pt_out == pt_in){
                    jAlert("PT penerima tidak boleh sama dengan pt yang mengeluarkan dana");
                    return false;
                }
                $('#kode_pt_penerima').val($.trim(row[0]));
                get_site_name('<?php echo site_url("accounting/get_accounting_pt_name"); ?>',$.trim(row[0]),$.trim(row[1]),"nama_pt_penerima");
                $('#no_lokasi').val($.trim(row[2]));
                $('#global-modal').modal('hide');
                pt2 = $.trim(row[5]);
                get_jurnal(pt1,pt2);
            }
        }else if (modal.indexOf('list_npk') >= 0) {
            if (typeof row[0] !== "undefined") {
                var index = modal.replace('list_npk','');
                $('#kode_npk'+index).val($.trim(row[0]));
                $('#nama_npk'+index).val($.trim(row[1]));
                $('#global-modal').modal('hide');
            }
        }else if (modal == 'perkiraan_list1') {
            if (typeof row[0] !== "undefined") {
                var index = modal.replace('list_npk','');
                $('#kode_perkiraan_pengeluaran').val($.trim(row[0]));
                $('#nama_perkiraan_pengeluaran').val($.trim(row[1]));
                $("#kode_perkiraan1").val($.trim(row[0]));
                $("#kode_aktivitas1").val('');
                $("#nama_perkiraan1").val($.trim(row[1]));
                $("#status1").val('K');
                var total = $("#total").autoNumeric("get");
                if(row.sts == 'D'){
                    $("#debit1").autoNumeric("set",total);
                    $("#kredit1").autoNumeric("set",'0');
                }else{
                    $("#debit1").autoNumeric("set",'0');
                    $("#kredit1").autoNumeric("set",total);
                }  
                $('#global-modal').modal('hide');
            }
        }else if (modal == 'perkiraan_list2') {
            if (typeof row[0] !== "undefined") {
                var index = modal.replace('list_npk','');
                $('#kode_perkiraan_penerima').val($.trim(row[0]));
                $('#nama_perkiraan_penerima').val($.trim(row[1]));
                $("#kode_perkiraan2").val($.trim(row[0]));
                $("#kode_aktivitas2").val('');
                $("#nama_perkiraan2").val($.trim(row[1]));
                $("#status2").val('D');
                var total = $("#total").autoNumeric("get");
                if(row.sts == 'D'){
                    $("#debit2").autoNumeric("set",total);
                    $("#kredit2").autoNumeric("set",'0');
                }else{
                    $("#debit2").autoNumeric("set",'0');
                    $("#kredit2").autoNumeric("set",total);
                }  
                $('#global-modal').modal('hide');
            }
        }
    });



    $(document).on('change',"#total" ,function() {
        var total = $(this).autoNumeric("get");
        var terbilang = to_text(total);
        $("#terbilang").val(terbilang);

        for (var i = 0; i <= 3; i++) {
            var status = $("#status"+i).val();
            if(status == 'D'){
                $("#debit"+i).autoNumeric('set',total);
                $("#kredit"+i).autoNumeric('set','0');
            }else if(status == 'K'){
                $("#debit"+i).autoNumeric('set','0');
                $("#kredit"+i).autoNumeric('set',total);
            }
        };

    })




    $("#btn-proses").click(function() {
        var kode_pt = $('#kode_pt').val();
        if (typeof kode_pt === "undefined" || kode_pt.length == 0) {
            jAlert('KODE PT KOSONG!','Warning');
            return false;
        }else{
            var url = '<?php echo site_url("accounting/get_last_transfer_dana"); ?>';
            var param = $.param({ 'kode_pt' : kode_pt });
            $.ajax({ // ajax call starts
                type: 'POST',
                url: url, // JQuery loads serverside.php
                dataType: 'json', // Choosing a JSON datatype
                data: param,
                success: function(data) // Variable data contains the data we get from serverside
                {   
                    
                    var n = data.data.length;
                    var zero = new Padder(3);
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
                    var lokasi = $('input[id^="optionLokasi"]:checked').val();
                    var no_lokasi = $('#no_lokasi').val();
                    var month = $('#month').val();
                    var year = $('#year').val();
                    var full_kode = 'TTD.'+zero.pad(no_akhir)+'.'+lokasi+'/'+kode_pt+'/'+month+'-'+year+'.'+no_lokasi+'-'+user;
                    $('#no_transaksi').val(full_kode);
                    $('#btn-proses').prop('disabled',true);
                    $('#btn-pt').prop('disabled',true);
                }
            });    
        }
    });
//end//
});

function get_jurnal(pt1,pt2){
    var url = '<?php echo site_url("accounting/load_jurnal_otomatis"); ?>';
    jenis = '019';
    kode_pt_pengeluaran = $("#kode_pt").val();
    kode_pt_penerimaan  = $("#kode_pt_penerima").val();
    
    if (pt1 == pt2){
        kel1 = '1';
        kel2 = '2';
    }else{
        kel1 = '3'
        kel2 = '4'
    }
    //pengerluaran
    var param = 'kode_pt='+kode_pt_penerimaan+'&jenis='+jenis+'&kel='+kel1;
    $.ajax({ // ajax call starts
        type: 'POST',
        url: url, // JQuery loads serverside.php
        dataType: 'json', // Choosing a JSON datatype
        data: param,
        success: function(data) // Variable data contains the data we get from serverside
        {   
            
           var n = data.data.length;
           var zero = new Padder(3);
           if (n != 0) {
                $.each(data.data, function(i,row){                   
                    $("#kode_perkiraan0").val(row.kode_perkiraan);
                    $("#kode_aktivitas0").val(row.kode_activity);
                    $("#nama_perkiraan0").val(row.nama_perkiraan);
                    $("#status0").val(row.sts);
                    var total = $("#total").autoNumeric("get");
                    if(row.sts == 'D'){
                        $("#debit0").autoNumeric("set",total);
                        $("#kredit0").autoNumeric("set",'0');
                    }else{
                        $("#debit0").autoNumeric("set",'0');
                        $("#kredit0").autoNumeric("set",total);
                    }                 
                   
                           
                });
           }else{

                $("#kode_perkiraan0").val('');
                $("#kode_aktivitas0").val('');
                $("#nama_perkiraan0").val('');
                $("#status0").val('');
                $("#debit0").val('');
                $("#kredit0").val('');            

                
                jAlert("Setting otomatis jurnal belum ada, harap untuk memasukkan setting otomatis jurnal!!!");
           }
        }
    });  

    //penerimaan
    var param = 'kode_pt='+kode_pt_pengeluaran+'&jenis='+jenis+'&kel='+kel2;
    $.ajax({ // ajax call starts
        type: 'POST',
        url: url, // JQuery loads serverside.php
        dataType: 'json', // Choosing a JSON datatype
        data: param,
        success: function(data) // Variable data contains the data we get from serverside
        {   
            
           var n = data.data.length;
           var zero = new Padder(3);
           if (n != 0) {
                $.each(data.data, function(i,row){                   
                    $("#kode_perkiraan3").val(row.kode_perkiraan);
                    $("#kode_aktivitas3").val(row.kode_activity);
                    $("#nama_perkiraan3").val(row.nama_perkiraan);
                    $("#status3").val(row.sts);
                    var total = $("#total").autoNumeric("get");
                    if(row.sts == 'D'){
                        $("#debit3").autoNumeric("set",total);
                        $("#kredit3").autoNumeric("set",'0');
                    }else{
                        $("#debit3").autoNumeric("set",'0');
                        $("#kredit3").autoNumeric("set",total);
                    }                 
                   
                                     
                });
           }else{

                $("#kode_perkiraan3").val('');
                $("#kode_aktivitas3").val('');
                $("#nama_perkiraan3").val('');
                $("#status3").val('');
                $("#debit3").val('');
                $("#kredit3").val('');            

                
                jAlert("Setting otomatis jurnal belum ada, harap untuk memasukkan setting otomatis jurnal!!!");
           }
        }
    });  
}
function load_masking(){
    $('input[id^="debit"]').autoNumeric('init', {aSep: '.', aDec: ','});   
    $('input[id^="kredit"]').autoNumeric('init', {aSep: '.', aDec: ','});   
    $('input[id^="total"]').autoNumeric('init', {aSep: '.', aDec: ','});  
}

function reset_text_field(level){
    if (level == '1') {
        $('#kode_pt').val('');
        $('#nama_pt').val('');
    }

    $('#kode_ppb').val('');
    $('#btn-proses').removeAttr('disabled');
}

function add_row(){
    var len = $('#table-body tr:last').closest('tr').attr('index');
    var i = parseInt(len) + 1;
    var jum = parseInt(i)+1;
    var data = ['-','-','-','-','-','0','1'];
    append_table(i,data);

    $('#jml').html('Jumlah Baris :'+jum);
    load_masking();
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
    var data = ['-','-','-','-','-','0','1'];
    append_table(0,data);
    $('#jml').html('Jumlah Baris :'+1);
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
    var value = $(button).closest('tr').find('.primary-key').val();
    $(button).closest('tr').find('.hidden-key').val(value);
}


</script>
<h1 class="page-header">Transfer Dana</h1>
<h5><a href="<?php echo site_url('accounting');?>">Accounting</a> / Transfer Dana</h5>
<div class="panel panel-default">
    <div class="panel-heading header-container">
        <div class="row">
            <div class="col-sm-12 col-md-12 col-lg-12 col-xs-12">
                <div class="form-inline">
                    <center>
                        <label style="font-size:24px;" class="header-label">Transfer Dana</label>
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
        <form role="form" method="POST" action="<?php echo site_url('accounting/proses_transfer_dana'); ?>" class="form-submit" name="" sync="sync">
            <!--##-->
            <div id="top-modul">
                <input id="modul" value="trans" style="display:none;"/>
                <input id="h_flag" value="<?php if(isset($h_flag)){ echo $h_flag; }else{ echo '1'; }?>" style="display:none;"/>
                <input id="method" name="method" value="insert:all" style="display:none;"/>
                <input id="u_delete" style="display:none;" value="<?php echo site_url("inventory/trans_ppb"); ?>">
                <input id="user" style="display:none;" value="<?php echo $this->session->userdata['logged_in']['iduser']; ?>">
                <input id="month" style="display:none;" value="<?php echo date("m"); ?>">
                <input id="year" style="display:none;" value="<?php echo  date("Y"); ?>">
            </div>
            <!--##-->  
            <div class="row-fluid">
                <div id="head-modul">
                    <!--MID COL-->

                        <div class="row">
                            <div class="col-sm-2 col-md-3 col-lg-2 col-xs-2">
                                <div class="form-group">
                                    <label>Dari PT/SITE</label>
                                    <div class="input-group custom-search-form">
                                        <input class="form-control must" id="kode_pt" name="kode_pt" readonly="readonly" value="<?php if(isset($kode_pt)){ echo $kode_pt; } ?>">

                                        <input class="n_need form-control" id="no_lokasi" style="display:none;">
                                        <span class="input-group-btn" >
                                            <button <?php if(isset($no_transaksi)){ echo 'disabled="disabled"'; } ?> id="btn-pt" class="btn btn-default btn-modal" type="button" url="<?php echo site_url('accounting/list_site'); ?>" label="PT/SITE" attr-option="1" attr-table="kode_pt#no_lokasi#area#nama_pt#option_level#pt" attr-hidden="no_lokasi#option_level#pt" attr-target="site_list">
                                                <i class="fa fa-chevron-down"></i>
                                            </button>
                                        </span>
                                    </div>
                                </div>
                            </div>
                            <div class="col-sm-10 col-md-9 col-lg-6 col-xs-10">
                                <label>&nbsp;</label>
                                <div class="form-group">
                                    <input class="n_need form-control" readonly="readonly" id="nama_pt" value="<?php if(isset($site['nama_pt'])){ echo $site['nama_pt']; } ?>">
                                </div>
                            </div>               
                        
                            <div class="col-sm-12 col-md-2 col-lg-2 col-xs-12">                                
                                    <label>Domisili &nbsp;&nbsp;&nbsp;&nbsp;: </label>
                                    <div class="form-group">
                                    <?php 
                                    $lokasi_1 = '';
                                    $lokasi_2 = 'checked';
                                    if (isset($kode_lokasi)){
                                        if ($kode_lokasi == 1) {
                                            $lokasi_1 = 'checked';
                                            $lokasi_2 = '';
                                        }
                                    }
                                    ?>
                                        <label class="radio-inline">
                                            <input type="radio" name="lokasi" id="optionLokasi1" value="1" <?php echo $lokasi_1; ?> <?php if ($this->session->userdata['logged_in']['ho_site'] == '1') { echo "checked";}?> disabled >HO
                                        </label>
                                        <label class="radio-inline">
                                            <input  type="radio" name="lokasi" id="optionLokasi2" value="2" <?php echo $lokasi_2; ?> <?php if ($this->session->userdata['logged_in']['ho_site'] == '2') { echo "checked";}?> disabled >SITE
                                        </label>
                                    </div>                         
                            </div>     
             
                        </div>
                        <div class="row">
                            <div class="col-sm-2 col-md-3 col-lg-2 col-xs-2">
                                <div class="form-group">
                                    <label>Ke PT/SITE </label>
                                    <div class="input-group custom-search-form">
                                        <input class="form-control must" id="kode_pt_penerima" name="kode_pt_penerima" readonly="readonly" value="<?php if(isset($kode_pt_penerima)){ echo $kode_pt_penerima; } ?>">

                                        <input class="n_need form-control" id="no_lokasi" style="display:none;">
                                        <span class="input-group-btn">
                                            <button <?php echo $disabled; ?> id="btn-pt-penerima" class="btn btn-default btn-modal" type="button" url="<?php echo site_url('accounting/list_site'); ?>" label="PT/SITE" attr-option="1" attr-table="kode_pt#no_lokasi#area#nama_pt#option_level#pt" attr-hidden="no_lokasi#option_level#pt" attr-target="site_list2">
                                        <i class="fa fa-chevron-down"></i>
                                    </button>
                                        </span>
                                    </div>
                                </div>
                            </div>
                             <div class="col-sm-10 col-md-9 col-lg-6 col-xs-10">
                                <label>&nbsp;</label>
                                <div class="form-group">
                                    <input class="n_need form-control" readonly="readonly" id="nama_pt_penerima" value="<?php if(isset($site2['nama_pt'])){ echo $site2['nama_pt']; } ?>">
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-sm-2 col-md-3 col-lg-2 col-xs-2">
                                <div class="form-group">
                                    <label>Dari Bank/Kas </label>
                                    <div class="input-group custom-search-form">
                                        <input class="form-control" id="kode_perkiraan_pengeluaran" name="kode_perkiraan_pengeluaran" readonly="readonly" value="<?php if(isset($bank_pengeluaran)){ echo $bank_pengeluaran; } ?>">

                                        <input class="n_need form-control" id="no_lokasi" style="display:none;">
                                        <span class="input-group-btn">
                                            <button <?php echo $disabled; ?> id="btn-pt-penerima" class="btn btn-default btn-modal" type="button" url="<?php echo site_url('accounting/list_perkiraan'); ?>" attr-required="#kode_pt" attr-coloumn="kode_pt" attr-param="level=5&tipe=transfer_dana" label="Kode Perkiraan" attr-table="kode_perkiraan#nama_perkiraan"  attr-target="perkiraan_list1">
                                        <i class="fa fa-chevron-down"></i>
                                    </button>
                                        </span>
                                    </div>
                                </div>
                            </div>
                             <div class="col-sm-10 col-md-9 col-lg-6 col-xs-10">
                                <label>&nbsp;</label>
                                <div class="form-group">
                                    <input class="n_need form-control" readonly="readonly" id="nama_perkiraan_pengeluaran" value="<?php if(isset($nama_bank_pengeluaran)){ echo $nama_bank_pengeluaran; } ?>">
                                </div>
                            </div>
                           
                        </div>
                        <div class="row">
                            
                            <div class="col-sm-2 col-md-3 col-lg-2 col-xs-2">
                                <div class="form-group">
                                    <label>Ke Bank/Kas </label>
                                    <div class="input-group custom-search-form">
                                        <input class="form-control" id="kode_perkiraan_penerima" name="kode_perkiraan_penerima" readonly="readonly" value="<?php if(isset($bank_penerima)){ echo $bank_penerima; } ?>">

                                        <input class="n_need form-control" id="no_lokasi" style="display:none;">
                                        <span class="input-group-btn">
                                            <button <?php echo $disabled; ?> id="btn-pt-penerima" class="btn btn-default btn-modal" type="button" url="<?php echo site_url('accounting/list_perkiraan'); ?>" attr-required="#kode_pt_penerima" attr-coloumn="kode_pt_penerima" attr-param="level=5&tipe=transfer_dana" label="Kode Perkiraan" attr-table="kode_perkiraan#nama_perkiraan"  attr-target="perkiraan_list2">
                                        <i class="fa fa-chevron-down"></i>
                                    </button>
                                        </span>
                                    </div>
                                </div>
                            </div>
                             <div class="col-sm-10 col-md-9 col-lg-6 col-xs-10">
                                <label>&nbsp;</label>
                                <div class="form-group">
                                    <input class="n_need form-control" readonly="readonly" id="nama_perkiraan_penerima" value="<?php if(isset($nama_bank_penerima)){ echo $nama_bank_penerima; } ?>">
                                </div>
                            </div>
                        </div>
                        <div class="row">
                        <div class="col-sm-9 col-md-7 col-lg-3 col-xs-9">
                            <label>No. Transaksi</label>
                            <input id="no_transaksi" name="no_transaksi" class="form-control must" readonly="readonly" value="<?php if(isset($no_transaksi)){ echo $no_transaksi; } ?>" >
                        </div>
                        <div class="col-sm-2 col-md-2 col-lg-1 col-xs-2">
                            <label>&nbsp;</label><br>
                            <button id="btn-proses" type="button" class="btn btn-success btn-sm" <?php if(isset($no_transaksi)){ echo 'disabled="disabled"'; } ?>>Proses No. </button>
                        </div>
                        <div class="col-sm-4 col-md-4 col-lg-1 col-xs-4">
                            <div class="form-group">
                                <label>Tanggal</label>
                                <input <?php echo $disabled; ?>  id="tgl_transaksi" name="tgl_transaksi" class="form-control datetime" value="<?php if(isset($tanggal)){ echo $tanggal; }else{ echo date('d/m/Y'); }?>"/>
                            </div>
                        </div>
                    </div>
         

                <div class="separator">&nbsp;</div>                    
                
               
               
                    <!--BOTTOM COL-->
               <div class="row">
                    <div class="col-sm-12 col-md-12 col-lg-12 col-xs-12">
                        <div class="separator">&nbsp;</div>
                        <div class="row">
                            <div class="col-sm-12 col-md-12 col-lg-8 col-xs-12">
                                <label>Keterangan pengeluaran</label>
                                <textarea <?php echo $disabled; ?> name="keterangan_pengeluaran" class="form-control n_need" rows="4" style="resize: none;height:104px;"><?php if(isset($keterangan_pengeluaran)){ echo $keterangan_pengeluaran; } ?></textarea>
                            </div>
                        </div>
                        <div class="separator">&nbsp;</div>
                    </div>
                    
                     
                    <div class="col-sm-12 col-md-12 col-lg-12 col-xs-12">
                        <div class="separator">&nbsp;</div>
                        <div class="row">
                            <div class="col-sm-12 col-md-12 col-lg-8 col-xs-12">
                                <label>Keterangan penerimaan</label>
                                <textarea <?php echo $disabled; ?> name="keterangan_penerimaan" class="form-control n_need" rows="4" style="resize: none;height:104px;"><?php if(isset($keterangan_penerimaan)){ echo $keterangan_penerimaan; } ?></textarea>
                            </div>
                            
                        </div>
                        <div class="separator">&nbsp;</div><div class="separator">&nbsp;</div>
                        <div class="row">
                            <div class="col-sm-10 col-md-2 col-lg-2 col-xs-10">
                                <label>Total</label>
                                <div class="form-group">
                                    <input class="n_need form-control" <?php echo $disabled; ?> id="total" style="height:40px;text-align:right;" name="total" value="<?php if(isset($total)){ echo $total; }else{ echo '0';} ?>">
                                </div>
                            </div> 
                            <div class="col-sm-10 col-md-10 col-lg-6 col-xs-10">
                                <label>Terbilang</label>
                                <div class="form-group">
                                    <input class="n_need form-control" readonly="readonly" id="terbilang"style="height:40px;text-align:right;"  value="<?php if(isset($terbilang)){ echo $terbilang; } ?>">
                                </div>
                            </div> 
                        </div>
                        <div class="separator">&nbsp;</div>

                    </div>
                </div>
            </div>
            </div>
            <div class="row">&nbsp;</div>

            <div class="row"><div class="col-sm-12 col-md-12 col-lg-12 col-xs-12" style="margin-top:20px;font-weight:bold;font-size:20px">Jurnal Pengeluaran</div> </div>
            <div class="col-sm-12 col-md-12 col-lg-12 col-xs-12" style="margin-top:20px;">
                <div class="row" id="table-row">
                    <table id="table-fixeds" class="table table-bordered table-hover"  style="width:700px">
                        <thead>
                            <tr>
                     
                                <th>Kode Perkiraan</th>
                                <th>Kode Aktivitas</th>
                                <th>Nama Perkiraan</th>
                                <th>Status</th>
                                <th>Debit</th>
                                <th>Kredit</th>
                            </tr>
                        </thead>
                        <tbody id="table-body">
                           
                            <tr index="0">
                                                           
                                <td>                                  
                                   <input class="form-control width-160" id="kode_perkiraan0" name="kode_perkiraan[]" readonly="readonly" value="<?php if(isset($kode_perkiraan_pengeluaran_a)){ echo $kode_perkiraan_pengeluaran_a; } ?>">                                       
                                </td>                               
                                                        
                                <td>                                  
                                   <input class="form-control width-160" id="kode_aktivitas0" name="kode_aktivitas[]" readonly="readonly" value="<?php if(isset($kode_aktivitas_pengeluaran_a)){ echo $kode_aktivitas_pengeluaran_a; } ?>">                                       
                                </td>    
                                <td>                                  
                                   <input class="form-control width-505" id="nama_perkiraan0" name="nama_perkiraan[]" readonly="readonly" value="<?php if(isset($nama_perkiraan_pengeluaran_a)){ echo trim($nama_perkiraan_pengeluaran_a); } ?>">                                       
                                </td>                           
                                <td>                                  
                                   <input class="form-control width-60" id="status0" name="status[]" readonly="readonly" value="<?php if(isset($status_pengeluaran_a)){ echo $status_pengeluaran_a; } ?>">                                       
                                </td>                               
                                <td>                                  
                                   <input class="form-control width-160 text-right" id="debit0" name="debit[]" readonly="readonly" value="<?php if(isset($debit_pengeluaran_a)){ echo $debit_pengeluaran_a; } ?>">                                       
                                </td>                               
                                <td>                                  
                                   <input class="form-control width-160 text-right" id="kredit0" name="kredit[]" readonly="readonly" value="<?php if(isset($kredit_pengeluaran_a)){ echo $kredit_pengeluaran_a; } ?>">                                       
                                </td>                               
                            </tr>
                            <tr index="1">
                                          
                               <td>                                  
                                   <input class="form-control width-160" id="kode_perkiraan1" name="kode_perkiraan[]" readonly="readonly" value="<?php if(isset($kode_perkiraan_pengeluaran_b)){ echo $kode_perkiraan_pengeluaran_b; } ?>">                                       
                                </td>                               
                                                        
                                <td>                                  
                                   <input class="form-control width-160" id="kode_aktivitas1" name="kode_aktivitas[]" readonly="readonly" value="<?php if(isset($kode_aktivitas_pengeluaran_b)){ echo $kode_aktivitas_pengeluaran_b; } ?>">                                       
                                </td>    
                                <td>                                  
                                   <input class="form-control width-505" id="nama_perkiraan1" name="nama_perkiraan[]" readonly="readonly" value="<?php if(isset($nama_perkiraan_pengeluaran_b)){ echo trim($nama_perkiraan_pengeluaran_b); } ?>">                                       
                                </td>                           
                                <td>                                  
                                   <input class="form-control width-60" id="status1" name="status[]" readonly="readonly" value="<?php if(isset($status_pengeluaran_b)){ echo $status_pengeluaran_b; } ?>">                                       
                                </td>                               
                                <td>                                  
                                   <input class="form-control width-160 text-right" id="debit1" name="debit[]" readonly="readonly" value="<?php if(isset($debit_pengeluaran_b)){ echo $debit_pengeluaran_b; } ?>">                                       
                                </td>                               
                                <td>                                  
                                   <input class="form-control width-160 text-right" id="kredit1" name="kredit[]" readonly="readonly" value="<?php if(isset($kredit_pengeluaran_b)){ echo $kredit_pengeluaran_b; } ?>">                                       
                                </td>                   
                            </tr>
                            
                        </tbody>
                    </table>
                </div>
            </div>
            <div class="row"><div class="col-sm-12 col-md-12 col-lg-12 col-xs-12" style="margin-top:20px;font-weight:bold;font-size:20px">Jurnal Penerimaan</div> </div>
            <div class="col-sm-12 col-md-12 col-lg-12 col-xs-12" style="margin-top:20px;">
                <div class="row" id="table-row">
                    <table id="table-fixeds" class="table table-bordered table-hover"  style="width:700px">
                        <thead>
                            <tr>
                                <th>Kode Perkiraan</th>
                                <th>Kode Aktivitas</th>
                                <th>Nama Perkiraan</th>
                                <th>Status</th>
                                <th>Debit</th>
                                <th>Kredit</th>
                            </tr>
                        </thead>
                        <tbody id="table-body">
                           
                            <tr index="0">
                                          
                               <td>                                  
                                   <input class="form-control width-160" id="kode_perkiraan2" name="kode_perkiraan[]" readonly="readonly" value="<?php if(isset($kode_perkiraan_penerimaan_a)){ echo $kode_perkiraan_penerimaan_a; } ?>" >                                       
                                </td>                               
                                                        
                                <td>                                  
                                   <input class="form-control width-160" id="kode_aktivitas2" name="kode_aktivitas[]" readonly="readonly" value="<?php if(isset($kode_aktivitas_penerimaan_a)){ echo $kode_aktivitas_penerimaan_a; } ?>">                                       
                                </td>    
                                <td>                                  
                                   <input class="form-control width-505" id="nama_perkiraan2" name="nama_perkiraan[]" readonly="readonly" value="<?php if(isset($nama_perkiraan_penerimaan_a)){ echo trim($nama_perkiraan_penerimaan_a); } ?>">                                       
                                </td>                           
                                <td>                                  
                                   <input class="form-control width-60" id="status2" name="status[]" readonly="readonly" value="<?php if(isset($status_penerimaan_a)){ echo $status_penerimaan_a; } ?>">                                       
                                </td>                               
                                <td>                                  
                                   <input class="form-control width-160 text-right" id="debit2" name="debit[]" readonly="readonly" value="<?php if(isset($debit_penerimaan_a)){ echo $debit_penerimaan_a; } ?>">                                       
                                </td>                               
                                <td>                                  
                                   <input class="form-control width-160 text-right" id="kredit2" name="kredit[]" readonly="readonly" value="<?php if(isset($kredit_penerimaan_a)){ echo $kredit_penerimaan_a; } ?>">                                       
                                </td>                      
                            </tr>
                            <tr index="1">                                      
                                <td>                                  
                                   <input class="form-control width-160" id="kode_perkiraan3" name="kode_perkiraan[]" readonly="readonly" value="<?php if(isset($kode_perkiraan_penerimaan_b)){ echo $kode_perkiraan_penerimaan_b; } ?>" >                                       
                                </td>                               
                                                        
                                <td>                                  
                                   <input class="form-control width-160" id="kode_aktivitas3" name="kode_aktivitas[]" readonly="readonly" value="<?php if(isset($kode_aktivitas_penerimaan_b)){ echo $kode_aktivitas_penerimaan_b; } ?>" >                                       
                                </td>    
                                <td>                                  
                                   <input class="form-control width-505" id="nama_perkiraan3" name="nama_perkiraan[]" readonly="readonly" value="<?php if(isset($nama_perkiraan_penerimaan_b)){ echo trim($nama_perkiraan_penerimaan_b); } ?>" >                                       
                                </td>                           
                                <td>                                  
                                   <input class="form-control width-60" id="status3" name="status[]" readonly="readonly" value="<?php if(isset($status_penerimaan_b)){ echo $status_penerimaan_b; } ?>" >                                       
                                </td>                               
                                <td>                                  
                                   <input class="form-control width-160 text-right" id="debit3" name="debit[]" readonly="readonly" value="<?php if(isset($debit_penerimaan_b)){ echo $debit_penerimaan_b; } ?>" >                                       
                                </td>                               
                                <td>                                  
                                   <input class="form-control width-160 text-right" id="kredit3" name="kredit[]" readonly="readonly" value="<?php if(isset($kredit_penerimaan_b)){ echo $kredit_penerimaan_b; } ?>" >                                       
                                </td>                  
                            </tr>
                           
                        </tbody>
                    </table>
                </div>
            </div>
   <div class="row">&nbsp;</div>   <div class="row">&nbsp;</div>
            <div class="row lower-container">
                <div class="col-sm-2 col-md-4 col-lg-2 col-xs-2">
                    <div class="form-group">
                        <label>Approved By,</label>
                        <div class="input-group custom-search-form">
                            <input <?php echo $disabled; ?> class="form-control" id="kode_npk1" name="kode_npk1" placeholder="NPK" value="<?php if(isset($kode_npk1)){ echo $kode_npk1; } ?>">
                            <span class="input-group-btn">
                                <button <?php echo $disabled; ?> id="btn-npk1" class="btn btn-default btn-modal" type="button" url="<?php echo site_url('payroll/get_biodata_short'); ?>" label="LIST NPK" attr-required="#kode_pt" attr-coloumn="kode_pt#" attr-table="no_npk#nama" attr-target="list_npk1" attr-param="util_auth=1">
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
                        <label>&nbsp;</label>
                        <div class="input-group custom-search-form">
                            <input <?php echo $disabled; ?> class="form-control" id="kode_npk2" name="kode_npk2" placeholder="NPK" value="<?php if(isset($kode_npk2)){ echo $kode_npk2; }?>">
                            <span class="input-group-btn">
                                <button <?php echo $disabled; ?> id="btn-npk2" class="btn btn-default btn-modal" type="button" url="<?php echo site_url('payroll/get_biodata_short'); ?>" label="LIST NPK" attr-required="#kode_pt" attr-coloumn="kode_pt" attr-table="no_npk#nama" attr-target="list_npk2" attr-param="util_auth=1">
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
                        <label>&nbsp;</label>
                        <div class="input-group custom-search-form">
                            <input <?php echo $disabled; ?> class="form-control" id="kode_npk3" name="kode_npk3" placeholder="NPK" value="<?php if(isset($kode_npk3)){ echo $kode_npk3; }?>">
                            <span class="input-group-btn">
                                <button <?php echo $disabled; ?> id="btn-npk3" class="btn btn-default btn-modal" type="button" url="<?php echo site_url('payroll/get_biodata_short'); ?>" label="LIST NPK" attr-required="#kode_pt" attr-coloumn="kode_pt" attr-table="no_npk#nama" attr-target="list_npk3" attr-param="util_auth=1">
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
                        <label>&nbsp;</label>
                        <div class="input-group custom-search-form">
                            <input <?php echo $disabled; ?> class="form-control" id="kode_npk4" name="kode_npk4" placeholder="NPK" value="<?php if(isset($kode_npk4)){ echo $kode_npk4; }?>">
                            <span class="input-group-btn">
                                <button <?php echo $disabled; ?> id="btn-npk4" class="btn btn-default btn-modal" type="button" url="<?php echo site_url('payroll/get_biodata_short'); ?>" label="LIST NPK" attr-required="#kode_pt" attr-coloumn="kode_pt" attr-table="no_npk#nama" attr-target="list_npk4" attr-param="util_auth=1">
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

            </div>
            <div class="row">&nbsp;</div>
            <div class="row">&nbsp;</div>
            <div class="row button-container">
                <div class="col-sm-9 col-md-8 col-lg-9 col-xs-9">
                    <button <?php echo $disabled; ?> id="btn-add-row" type="button" class="btn btn-primary btn-sm" data-toggle="tooltip" data-placement="top" title="Tambah Baris" style="margin-right:20px;">
                        <p class="fa fa-plus" style="margin:0 0 0px;"></p>
                    </button>
                    <button id='btn-print1' type="button" class="btn btn-primary btn-sm" attr-url="<?php echo site_url("accounting/cetak_transfer_dana"); ?>" attr-coloumn="kode_pt#no_transaksi" modul="report#1" style="margin-left:20px;" data-toggle="tooltip" data-placement="top" title="Cetak ke layar">
                        <p class="fa fa-file-text" style="margin:0 0 0px;"></p>
                    </button>
                    <button id="btn-new" type="button" class="btn btn-primary btn-sm" url="<?php echo site_url('accounting/form_transfer_dana'); ?>" data-toggle="tooltip" data-placement="top" title="Transaksi baru">
                        <p class="fa fa-pencil" style="margin:0 0 0px;"></p>
                    </button>
                    <button <?php echo $disabled; ?> id="btn-delete" type="button" class="btn btn-danger btn-sm" data-toggle="tooltip" data-placement="top" title="Hapus transaksi" attr-data="#kode_pt,#no_transaksi,#tgl_transaksi" url="<?php echo site_url('accounting/form_transfer_dana'); ?>">
                        <p class="fa fa-trash-o" style="margin:0 0 0px;"></p>
                    </button>
                    <button <?php echo $disabled; ?> id="btn-save" toogle="disable" type="button" class="btn btn-primary btn-sm" data-toggle="tooltip" data-placement="top" title="Simpan Semua" attr-coloumn="#kode_pt#kode_pt_penerima#no_transaksi#kode_perkiraan_pengeluaran#kode_perkiraan_penerimaan">
                        <p class="fa fa-save" style="margin:0 0 0px;"></p>
                    </button>
                    
                </div>
                <div class="col-sm-3 col-md-4 col-lg-3 col-xs-3">
                    <button <?php echo $disabled; ?> id="btn-hapus" role="long" type="button" class="btn btn-danger btn-sm" style="background-color:#dd4b39;" attr-coloumn="kode_pt" attr-data="#kode_pt,#kode_ppb,#tgl_transaksi">Hapus Detail </button>
                    <button id="btn-batal" role="long" type="button" class="btn btn-warning btn-sm" style="background-color:#C26304;" attr-coloumn="kode_pt" attr-data="#kode_pt,#no_transaksi,#tgl_transaksi">Batal Simpan</button>
                </div>
            </div>
    </form>         
    </div>
</div>

<!-- Modal -->
<div class="modal fade" id="global-modal" tabindex="-1" role="dialog" aria-labelledby="global-modal-label" aria-hidden="true">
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