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
// tooltip demo
$(document).ready(function() {
    load_masking();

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
                $('#global-modal').modal('hide');
            }
        }else if (modal.indexOf('bulan_list') >= 0) {
            if (typeof row[0] !== "undefined") {
                $('#bulan').val($.trim(row[0]));
                $('#global-modal').modal('hide');
            }
        }else if (modal.indexOf('tahun_list') >= 0) {
            if (typeof row[0] !== "undefined") {
                $('#tahun').val($.trim(row[0]));
                $('#global-modal').modal('hide');
            }
        }else if (modal.indexOf('list_activity') >= 0) {
            if (typeof row[0] !== "undefined") {
                var index = modal.replace('list_activity','');
                var list = new Array();
                $("input[id^='kode_activity']").each(function() {
                   list.push($(this).val());
                });

                if(jQuery.inArray($.trim(row[0]),list) != -1){
                    jAlert('KODE ACTIVTY SUDAH DIPAKAI!','Warning');
                    return false;
                }
                $('#kode_activity'+index).val($.trim(row[0]));
                $('#nama_activity'+index).val($.trim(row[1]));
                $('#qty_budget'+index).val($.trim(row[2]));
                $('#revisi_budget'+index).autoNumeric('set', $.trim(row[3]));
                $('#total_budget'+index).autoNumeric('set', $.trim(row[4]));
                $('#global-modal').modal('hide');
            }
        }else if (modal.indexOf('list_npk') >= 0) {
            if (typeof row[0] !== "undefined") {
                var index = modal.replace('list_npk','');
                $('#kode_npk'+index).val($.trim(row[0]));
                $('#nama_npk'+index).val($.trim(row[1]));
                $('#global-modal').modal('hide');
            }
        }else if (modal.indexOf('list_lokasi') >= 0) {
                if (typeof row[0] !== "undefined") {
                    var index = modal.replace('list_lokasi','');
                    var list = new Array();

                    $("input[id^='kode_activity']").each(function() {
                        var param = $(this).val()+'#'+$(this).closest('tr').find("input[id^='lokasi']").val();
                        list.push(param);
                    });

                    var position = $('#kode_activity'+index).val();
                    if(jQuery.inArray(position+'#'+$.trim(row[0]),list) != -1){
                        jAlert('Lokasi dan activity SUDAH DIPAKAI!','Warning');
                        return false;
                    }

                    $('#lokasi'+index).val($.trim(row[0]));
                    $('#global-modal').modal('hide');

                }
        }
    });



    $("#btn-proses").click(function() {
        var kode_pt = $('#kode_pt').val();
        if (typeof kode_pt === "undefined" || kode_pt.length == 0) {
            jAlert('KODE PT KOSONG!','Warning');
            return false;
        }else{
            var url = '<?php echo site_url("accounting/get_last_revisi_budget"); ?>';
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
                    var full_kode = 'RVB.'+zero.pad(no_akhir)+'.2/'+kode_pt+'/'+month+'-'+year+'.'+no_lokasi+'-'+user;
                    $('#no_transaksi').val(full_kode);
                    $('#btn-proses').prop('disabled',true);
                }
            });    
        }
    });
     $(document).on('change',"input[id^='qty_revisi'],input[id^='harga_revisi']" ,function() {
    
        var index = $(this).closest("tr").index();

        var qty_budget = $("#qty_revisi"+index).val();
        var harga_budget = $("#harga_revisi"+index).autoNumeric('get');
        var total_revisi = parseFloat(qty_budget) * parseFloat(harga_budget);
        $("#total_revisi"+index).autoNumeric('set', total_revisi);

        var total_budget  = $("#total_budget"+index).autoNumeric('get');
        var saldo_akhir = parseFloat(total_budget) + parseFloat(total_revisi);
        $("#total_after"+index).autoNumeric('set', saldo_akhir);

        
    });
//end//
});

function load_masking(){
    $('input[id^="total"]').autoNumeric('init', {aSep: '.', aDec: ','});  
    $('input[id^="revisi"]').autoNumeric('init', {aSep: '.', aDec: ','});  
    $('input[id^="harga"]').autoNumeric('init', {aSep: '.', aDec: ','});  
}

function reset_text_field(level){
    if (level == '1') {
        $('#kode_pt').val('');
        $('#nama_pt').val('');
    }

    $('#no_transaksi').val('');
    $('#btn-proses').removeAttr('disabled');
}

function add_row(){
    var len = $('#table-body tr:last').closest('tr').attr('index');
    var i = parseInt(len) + 1;
    var jum = parseInt(i)+1;
    var data = ['-','-','0','0','0','0','0','0','0'];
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
    var data = ['-','-','0','0','0','0','0','0','0'];
    append_table(0,data);
    $('#jml').html('Jumlah Baris :'+1);
}

function complete_transaction(){
    $('.form-submit :input').not('#btn-posting,#btn-batal,#btn-new,button[id^="btn-print"]').attr('disabled','disabled');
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

function append_table(index,data){
    $('#table-body').append(' <tr index="'+index+'">'
                            +'    <td>'
                            +'        <input id="chk-box'+index+'" type="checkbox"/>'
                            +'        <div id="flag'+index+'" value="1" class="flag"></div>'
                            +'    </td>'
                            +'    <td> '
                            +'        <button id="btn-sync'+index+'" type="button" class="btn btn-sync btn-sm" attr-coloumn="kode_pt#kode_ppb#tgl_transaksi" attr-data="#head-modul :input">'
                            +'            <p id="sync'+index+'" class="fa  fa-rotate-right" style="margin:0 0 0px;"></p>'
                            +'            <p id="de-sync'+index+'" class="fa  fa-refresh" style="margin:0 0 0px;display:none;" ></p>'
                            +'        </button>'
                            +'    </td>'
                            +'<td>'
                            +'        <div class="input-group custom-search-form">'
                            +'            <input id="lokasi'+index+'" name="lokasi[]" class="primary-key form-control field-container cursor-point width-100" readonly="readonly" value="-">'
                            +'            <input id="lokasi_hidden'+index+'" name="lokasi_hidden[]" class="hidden-key form-control" style="display:none;" value="-">'
                            +'            <span class="input-group-btn">'
                            +'                <button id="btn-lokasi'+index+'" class="btn btn-default btn-modal" type="button" url="<?php echo site_url('landclear/list_master_blok'); ?>" label="List Lokasi" attr-required="#kode_pt" attr-param="optionJenis=2" attr-coloumn="kode_pt" attr-table="kode_identitas#kode_blok#luas#tm#bulan_tanam#tahun_tanam#periode_panen" attr-hidden="kode_identitas#luas#periode_panen" attr-target="list_lokasi'+index+'" attr-option="3">'
                            +'                    <i class="fa fa-chevron-down"></i>'
                            +'                </button>'
                            +'            </span>'
                            +'        </div>'
                            +'    </td>'
                            +'     <td>'
                            +'        <div class="input-group custom-search-form">'
                            +'            <input class=" primary-key form-control width-100" id="kode_activity'+index+'" name="kode_activity[]" readonly="readonly" value="-">'
                            +'            <input class="hidden-key form-control" id="kode_hidden'+index+'" name="kode_hidden[]"  style="display:none;">'
                            +'            <span class="input-group-btn">'
                            +'                <button id="btn-activity'+index+''+index+'" class="btn btn-default btn-modal" type="button" url="<?php echo site_url('accounting/get_budget_for_revisi'); ?>" '
                            +'                 label="LIST ACTIVITY" attr-required="#kode_pt,#bulan,#tahun,#lokasi'+index+'" attr-coloumn="kode_pt#no_transaksi#bulan#tahun" attr-table="kode_activity#nama_activity#qty#koreksi#budget" '
                            +'                 attr-hidden="budget" attr-target="list_activity'+index+'">'
                            +'                    <i class="fa fa-chevron-down"></i>'
                            +'                </button>'
                            +'            </span>'
                            +'        </div>'
                            +'    </td>'
                            +'    <td>                                   '
                            +'        <input class=" form-control width-440" id="nama_activity'+index+'" name="nama_activity[]" readonly="readonly" value="-">                   '
                            +'    </td>'
                      +''
                            +'     <td>                        '
                            +'        <input class=" form-control width-60  text-right" id="qty_budget'+index+'" name="qty_budget[]" readonly="readonly" value="0">                   '
                            +'    </td>'
                      +''
                            +'     <td>                        '
                            +'        <input class=" form-control width-140  text-right" id="revisi_budget'+index+'" name="revisi_budget[]" readonly="readonly" value="0">                   '
                            +'    </td>'
                            +'     <td>                        '
                            +'        <input class=" form-control width-140  text-right" id="total_budget'+index+'" name="total_budget[]" readonly="readonly" value="0">                   '
                            +'    </td>'
                            +'     <td>                        '
                            +'        <input class=" form-control width-60  text-right" id="qty_revisi'+index+'" name="qty_revisi[]" value="0">                   '
                            +'    </td>'
                            +'     <td>                        '
                            +'        <input class=" form-control width-140  text-right" id="harga_revisi'+index+'" name="harga_revisi[]"value="0" >                   '
                            +'    </td>'
                            +'     <td>                        '
                            +'        <input class=" form-control width-140  text-right" id="total_revisi'+index+'" name="total_revisi[]" readonly="readonly" value="0">                   '
                            +'    </td>'
                            +'     <td>                        '
                            +'        <input class=" form-control width-140  text-right" id="total_after'+index+'" name="total_after[]" readonly="readonly" value="0">                   '
                            +'    </td>'

                            +'</tr>');
}


</script>
<h1 class="page-header">Revisi Budget</h1>
<h5><a href="<?php echo site_url('accounting');?>">Accounting</a> / Revisi Budget</h5>
<div class="panel panel-default">
    <div class="panel-heading header-container">
        <div class="row">
            <div class="col-sm-12 col-md-12 col-lg-12 col-xs-12">
                <div class="form-inline">
                    <center>
                        <label style="font-size:24px;" class="header-label">Revisi Budget</label>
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
        <form role="form" method="POST" action="<?php echo site_url('accounting/proses_revisi_budget'); ?>" class="form-submit" name="" sync="sync" >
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
                    <div class="col-sm-12 col-md-12 col-lg-12 col-xs-12">
                        <div class="row">
                            <div class="col-sm-2 col-md-3 col-lg-2 col-xs-2">
                                <div class="form-group">
                                    <label>PT/SITE</label>
                                    <div class="input-group custom-search-form">
                                        <input class="form-control" id="kode_pt" name="kode_pt" readonly="readonly" value="<?php if(isset($kode_pt)){ echo $kode_pt; } ?>">

                                        <input class="n_need form-control" id="no_lokasi" style="display:none;">
                                        <span class="input-group-btn">
                                            <button <?php echo $disabled; ?> id="btn-pt" class="btn btn-default btn-modal" type="button" url="<?php echo site_url('accounting/list_site'); ?>" label="PT/SITE" attr-option="1" attr-table="kode_pt#no_lokasi#area#nama_pt#option_level" attr-hidden="no_lokasi#option_level" attr-target="site_list">
                                                <i class="fa fa-chevron-down"></i>
                                            </button>
                                        </span>
                                    </div>
                                </div>
                            </div>
                            <div class="col-sm-10 col-md-9 col-lg-10 col-xs-10">
                                <label>&nbsp;</label>
                                <div class="form-group">
                                    <input class="n_need form-control" readonly="readonly" id="nama_pt" value="<?php if(isset($site['nama_pt'])){ echo $site['nama_pt']; } ?>">
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-sm-9 col-md-7 col-lg-3 col-xs-9">
                                <label>Nomor Transaksi.</label>
                                <input id="no_transaksi" name="no_transaksi" class="form-control" readonly="readonly" value="<?php if(isset($no_transaksi)){ echo $no_transaksi; } ?>" >
                            </div>
                            <div class="col-sm-2 col-md-2 col-lg-1 col-xs-2">
                                <label >&nbsp;</label><br>
                                <button id="btn-proses" type="button" class="btn btn-success btn-sm" <?php if(isset($no_transaksi)){ echo 'disabled="disabled"'; } ?>>Proses No. </button>
                            </div>
                    <!--LEFT COL-->
        
                            <div class="col-sm-4 col-md-4 col-lg-1 col-xs-4">
                                <div class="form-group">
                                    <label>Tanggal</label>
                                    <input <?php echo $disabled; ?> id="tgl_transaksi" name="tgl_transaksi" class="form-control datetime" value="<?php if(isset($tgl_ppb)){ echo $tgl_ppb; }else{ echo date('d/m/Y'); }?>"/>
                                </div>
                            </div>
                        
               
                    <!--RIGHT COL-->
 
            
                    <div class="col-sm-4 col-md-4 col-lg-1 col-xs-4">
                        <div class="form-group">
                            <label>Bulan</label>
                            <div class="input-group custom-search-form">
                                <input class="form-control" id="bulan" name="bulan"  value="<?php if(isset($bulan)){ echo $bulan; }?>" readonly="readonly">
                                <span class="input-group-btn">
                                    <button id="btn-bulan" <?php echo $disabled; ?> class="btn btn-default btn-bulan" type="button" attr-target="bulan_list">
                                        <i class="fa fa-chevron-down"></i>
                                    </button>
                                </span>
                            </div>
                        </div>
                    </div>
                    <div class="col-sm-4 col-md-4 col-lg-1 col-xs-4">
                        <div class="form-group">
                            <label>Tahun</label>
                            <div class="input-group custom-search-form">
                                <input class="form-control" id="tahun" name="tahun"  value="<?php if(isset($tahun)){ echo $tahun; }?>" readonly="readonly">
                                <span class="input-group-btn">
                                    <button id="btn-tahun" <?php echo $disabled; ?> class="btn btn-default btn-tahun" type="button" attr-target="tahun_list">
                                        <i class="fa fa-chevron-down"></i>
                                    </button>
                                </span>
                            </div>
                        </div>
                    </div>
             

                    <!--BOTTOM COL-->
                    <div class="col-sm-12 col-md-12 col-lg-12 col-xs-12">
                        <div class="separator">&nbsp;</div>
                        <div class="row">
                            <div class="col-sm-12 col-md-12 col-lg-12 col-xs-12">
                                <label>Keterangan</label>
                                <textarea <?php echo $disabled; ?> name="keterangan" class="form-control n_need" rows="4" style="resize: none;height:104px;"><?php if(isset($keterangan)){ echo $keterangan; } ?></textarea>
                            </div>
                        </div>
                        <div class="separator">&nbsp;</div>
                    </div>
                </div>

            <div class="row">&nbsp;</div>
            <div class="col-sm-12 col-md-12 col-lg-12 col-xs-12" style="margin-top:20px;">
                <div class="row" id="table-row">
                    <table id="table-fixed" class="table table-bordered table-hover"  style="margin-bottom:-5px;">
                        <thead>
                            <tr>
                                <th rowspan="2" style="width:10px;">
                                    <input type="checkbox" id="check-all" <?php echo $disabled; ?>/>
                                </th>
                                <th rowspan="2"></th>
                                <th rowspan="2"><center>Kode Blok</center></th>
                                <th rowspan="2"><center>Kode Activity</center></th>
                                <th rowspan="2">Nama</th>
                                <th colspan="3" class="text-center">Budget</th>
                                <th colspan="3" class="text-center">Revisi</th>
                                <th rowspan="2">Total Setelah Revisi</th>
                            </tr>

                            <tr>
                                <th >Qty</th>                    
                                <th class="after" >Revisi sebelumnya</th>
                                <th >Total</th>
                                <th >Qty</th>
                                <th class="after" >Harga</th>
                                <th >Total</th>
                                
                            </tr>
                        </thead>
                        <tbody id="table-body">
                            <?php if (isset($countDetail) && $countDetail > 0) { ?>
                            <?php foreach ($detail as $key => $value) {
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
                                    <input <?php echo $disabled; ?> id="chk-box<?php echo $key; ?>" type="checkbox"/>
                                    <div id="flag<?php echo $key; ?>" value="<?php echo $value->flag; ?>" class="flag"></div>
                                </td>
                                <td> 
                                    <button <?php echo $disabled; ?> id="btn-sync<?php echo $key; ?>" type="button" class="btn btn-sync btn-sm" attr-coloumn="kode_pt#kode_ppb#tgl_transaksi" attr-data="#head-modul :input" <?php echo $c; ?>>
                                        <p id="sync<?php echo $key; ?>" class="fa  fa-rotate-right" style="margin:0 0 0px;<?php echo $f1; ?>"></p>
                                        <p id="de-sync<?php echo $key; ?>" class="fa  fa-refresh" style="margin:0 0 0px;<?php echo $f2; ?>" ></p>
                                    </button>
                                </td>
                                 <td>
                                    <div class="input-group custom-search-form">
                                        <input id="lokasi<?php echo $key; ?>" name="lokasi[]" class="primary-key form-control field-container cursor-point width-100" value="<?php echo $value->kode_blok; ?>" readonly="readonly">
                                        <input id="lokasi_hidden<?php echo $key; ?>" name="lokasi_hidden[]" class="hidden-key form-control" style="display:none;" value="<?php echo $value->kode_blok; ?>">
                                        <span class="input-group-btn">
                                            <button id="btn-lokasi<?php echo $key; ?>" class="btn btn-default btn-modal" type="button" url="<?php echo site_url('landclear/list_master_blok'); ?>" label="List Lokasi" attr-required="#kode_pt" attr-param="optionJenis=2"  attr-coloumn="kode_pt" attr-table="kode_identitas#kode_blok#luas#tm#bulan_tanam#tahun_tanam#periode_panen" attr-hidden="kode_identitas#luas#periode_panen" attr-target="list_lokasi<?php echo $key; ?>" attr-option="3">
                                                <i class="fa fa-chevron-down"></i>
                                            </button>
                                        </span>
                                        
                                    </div>
                                </td>
                                 <td>
                                    <div class="input-group custom-search-form">
                                        <input class=" primary-key form-control width-100" id="kode_activity<?php echo $key; ?>" name="kode_activity[]" readonly="readonly" value="<?php echo $value->kode_activity; ?>">
                                        <input class="hidden-key form-control" id="kode_hidden<?php echo $key; ?>" name="kode_hidden[]" value="<?php echo $value->kode_activity; ?>"  style="display:none;">
                                        <span class="input-group-btn">
                                            <button id="btn-activity<?php echo $key; ?>" <?php echo $disabled; ?>  class="btn btn-default btn-modal" type="button" url="<?php echo site_url('accounting/get_budget_for_revisi'); ?>" label="LIST ACTIVITY" attr-required="#kode_pt,#bulan,#tahun,#lokasi<?php echo $key; ?>" attr-coloumn="kode_pt#no_transaksi#bulan#tahun" attr-table="kode_activity#nama_activity#qty#koreksi#budget" attr-hidden="budget" attr-target="list_activity<?php echo $key; ?>">
                                                <i class="fa fa-chevron-down"></i>
                                            </button>
                                        </span>
                                    </div>
                                </td>
                                <td>                                   
                                    <input class=" form-control width-440" id="nama_activity<?php echo $key; ?>" name="nama_activity[]" readonly="readonly" value="<?php echo trim($value->nama_activity); ?>">                   
                                </td>
                      
                                 <td>                        
                                    <input class=" form-control width-60  text-right" id="qty_budget<?php echo $key; ?>" name="qty_budget[]" readonly="readonly" value="<?php echo $value->qty_budget; ?>">                   
                                </td>
                      
                                 <td>                        
                                    <input class=" form-control width-140  text-right" id="revisi_budget<?php echo $key; ?>" name="revisi_budget[]" readonly="readonly" value="<?php echo $value->revisi_budget; ?>">                   
                                </td>
                                 <td>                        
                                    <input class=" form-control width-140  text-right" id="total_budget<?php echo $key; ?>" name="total_budget[]" readonly="readonly" value="<?php echo $value->total_budget; ?>">                   
                                </td>
                                 <td>                        
                                    <input class=" form-control width-60  text-right" id="qty_revisi<?php echo $key; ?>" <?php echo $disabled; ?>  name="qty_revisi[]" value="<?php echo $value->qty_revisi; ?>">                   
                                </td>
                                 <td>                        
                                    <input class=" form-control width-140  text-right" id="harga_revisi<?php echo $key; ?>" <?php echo $disabled; ?>  name="harga_revisi[]" value="<?php echo $value->harga_revisi; ?>" >                   
                                </td>
                                 <td>                        
                                    <input class=" form-control width-140  text-right" id="total_revisi<?php echo $key; ?>" name="total_revisi[]" readonly="readonly" value="<?php echo $value->total_revisi; ?>">                   
                                </td>
                                 <td>                        
                                    <input class=" form-control width-140  text-right" id="total_after<?php echo $key; ?>" name="total_after[]" readonly="readonly" value="<?php echo $value->total_after_revisi; ?>">                   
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
                                    <button id="btn-sync0" type="button" class="btn btn-sync btn-sm" attr-coloumn="kode_pt#kode_ppb#tgl_transaksi" attr-data="#head-modul :input">
                                        <p id="sync0" class="fa  fa-rotate-right" style="margin:0 0 0px;"></p>
                                        <p id="de-sync0" class="fa  fa-refresh" style="margin:0 0 0px;display:none;" ></p>
                                    </button>
                                </td>
                                <td>
                                    <div class="input-group custom-search-form">
                                        <input id="lokasi0" name="lokasi[]" class="primary-key form-control field-container cursor-point width-100" readonly="readonly" value="-">
                                        <input id="lokasi_hidden0" name="lokasi_hidden[]" class="hidden-key form-control" style="display:none;" value="-">
                                        <span class="input-group-btn">
                                            <button id="btn-lokasi0" class="btn btn-default btn-modal" type="button" url="<?php echo site_url('landclear/list_master_blok'); ?>" label="List Lokasi" attr-required="#kode_pt" attr-param="optionJenis=2" attr-coloumn="kode_pt" attr-table="kode_identitas#kode_blok#luas#tm#bulan_tanam#tahun_tanam#periode_panen" attr-hidden="kode_identitas#luas#periode_panen" attr-target="list_lokasi0" attr-option="3">
                                                <i class="fa fa-chevron-down"></i>
                                            </button>
                                        </span>
         
                                    </div>
                                </td>
                                 <td>
                                    <div class="input-group custom-search-form">
                                        <input class=" primary-key form-control width-100" id="kode_activity0" name="kode_activity[]" readonly="readonly" value="-">
                                        <input class="hidden-key form-control" id="kode_hidden0" name="kode_hidden[]"  style="display:none;">
                                        <span class="input-group-btn">
                                            <button id="btn-activity0" class="btn btn-default btn-modal" type="button" url="<?php echo site_url('accounting/get_budget_for_revisi'); ?>" label="LIST ACTIVITY" attr-required="#kode_pt,#bulan,#tahun,#lokasi0" attr-coloumn="kode_pt#no_transaksi#bulan#tahun" attr-table="kode_activity#nama_activity#qty#koreksi#budget" attr-hidden="budget" attr-target="list_activity0">
                                                <i class="fa fa-chevron-down"></i>
                                            </button>
                                        </span>
                                    </div>
                                </td>
                                <td>                                   
                                    <input class=" form-control width-440" id="nama_activity0" name="nama_activity[]" readonly="readonly" value="-">                   
                                </td>
                      
                                 <td>                        
                                    <input class=" form-control width-60  text-right" id="qty_budget0" name="qty_budget[]" readonly="readonly" value="0">                   
                                </td>
                      
                                 <td>                        
                                    <input class=" form-control width-140  text-right" id="revisi_budget0" name="revisi_budget[]" readonly="readonly" value="0">                   
                                </td>
                                 <td>                        
                                    <input class=" form-control width-140  text-right" id="total_budget0" name="total_budget[]" readonly="readonly" value="0">                   
                                </td>
                                 <td>                        
                                    <input class=" form-control width-60  text-right" id="qty_revisi0" name="qty_revisi[]" value="0">                   
                                </td>
                                 <td>                        
                                    <input class=" form-control width-140  text-right" id="harga_revisi0" name="harga_revisi[]"value="0" >                   
                                </td>
                                 <td>                        
                                    <input class=" form-control width-140  text-right" id="total_revisi0" name="total_revisi[]" readonly="readonly" value="0">                   
                                </td>
                                 <td>                        
                                    <input class=" form-control width-140  text-right" id="total_after0" name="total_after[]" readonly="readonly" value="0">                   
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
                <div class="col-sm-2 col-md-4 col-lg-2 col-xs-2">
                    <div class="form-group">
                        <label>Request By,</label>
                        <div class="input-group custom-search-form">
                            <input <?php echo $disabled; ?> class="form-control" id="kode_npk5" name="kode_npk5" placeholder="NPK" value="<?php if(isset($kode_npk5)){ echo $kode_npk5; }?>">
                            <span class="input-group-btn">
                                <button <?php echo $disabled; ?> id="btn-npk5" class="btn btn-default btn-modal" type="button" url="<?php echo site_url('payroll/get_biodata_short'); ?>" label="LIST NPK" attr-required="#kode_pt" attr-coloumn="kode_pt" attr-table="no_npk#nama" attr-target="list_npk5" attr-param="util_auth=1">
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
            <div class="row">&nbsp;</div>
            <div class="row button-container">
                <div class="col-sm-9 col-md-8 col-lg-9 col-xs-9">
                    <button <?php echo $disabled; ?>  id="btn-add-row" type="button" class="btn btn-primary btn-sm" data-toggle="tooltip" data-placement="top" title="Tambah Baris" style="margin-right:20px;">
                        <p class="fa fa-plus" style="margin:0 0 0px;"></p>
                    </button>
                    <button id='btn-print1' type="button" class="btn btn-primary btn-sm" attr-url="<?php echo site_url("accounting/cetak_revisi_budget"); ?>" attr-coloumn="kode_pt#no_transaksi" modul="report#1" style="margin-left:20px;" data-toggle="tooltip" data-placement="top" title="Cetak ke layar">
                        <p class="fa fa-file-text" style="margin:0 0 0px;"></p>
                    </button>
                    <button id="btn-new" type="button" class="btn btn-primary btn-sm" url="<?php echo site_url('accounting/form_revisi_budget'); ?>" data-toggle="tooltip" data-placement="top" title="Transaksi baru">
                        <p class="fa fa-pencil" style="margin:0 0 0px;"></p>
                    </button>
                    <button <?php echo $disabled; ?> id="btn-delete" type="button" class="btn btn-danger btn-sm" data-toggle="tooltip" data-placement="top" title="Hapus transaksi" attr-data="#kode_pt,#no_transaksi,#tgl_transaksi" url="<?php echo site_url('inventory/trans_ppb'); ?>">
                        <p class="fa fa-trash-o" style="margin:0 0 0px;"></p>
                    </button>
                    <button <?php echo $disabled; ?> id="btn-save" toogle="disable" type="button" class="btn btn-primary btn-sm" data-toggle="tooltip" data-placement="top" title="Simpan Semua" attr-coloumn="kode_pt">
                        <p class="fa fa-save" style="margin:0 0 0px;"></p>
                    </button>
                    
                </div>
                <div class="col-sm-3 col-md-4 col-lg-3 col-xs-3">
                    <button <?php echo $disabled; ?> id="btn-hapus" role="long" type="button" class="btn btn-danger btn-sm" style="background-color:#dd4b39;" attr-coloumn="kode_pt" attr-data="#kode_pt,#no_transaksi,#tgl_transaksi,#lokasi_hidden">Hapus Detail </button>
                    <button id="btn-batal" role="long" type="button" class="btn btn-warning btn-sm" style="background-color:#C26304;" attr-coloumn="kode_pt" attr-data="#kode_pt,#no_transaksi,#tgl_transaksi">Batal Simpan</button>
                    <button id="btn-posting" role="long" type="button" class="btn btn-primary btn-sm"  attr-coloumn="kode_pt" attr-data="#kode_pt,#no_transaksi,#tgl_transaksi" redirect="<?php echo site_url('accounting/form_revisi_budget'); ?>">Posting</button>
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