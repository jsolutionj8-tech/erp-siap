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
    $(document).on('click', '#global-sel-id tr' ,function() {
        var row = $(this).find('td').map(function() {
           return $(this).text();
        }).get();

        var modal = $('#global-sel-id').attr('modal');
        if (modal == 'site_list') {
            if (typeof row[0] !== "undefined" && row[1] != "") {
                $('#kode_pt').val($.trim(row[0]));
                get_site_name('<?php echo site_url("accounting/get_accounting_pt_name"); ?>',$.trim(row[0]),$.trim(row[1]));
                $('#no_lokasi').val($.trim(row[2]));
                $('#global-modal').modal('hide');

                var url = '<?php echo site_url("accounting/get_by_pt"); ?>/'+$.trim(row[0]);
                $.ajax({ // ajax call starts
                    type : 'POST',
                    url: url, // JQuery loads serverside.php
                    dataType: 'json', // Choosing a JSON datatype
                    data: null,
                    success: function(data) // Variable data contains the data we get from serverside
                    {   
                        var n = data.data.length;
                        if (n != 0) {
                            $.each(data.data, function(i,row){
                                $('#max_value').val(row.nilai);
                            });
                        }else{
                            $('#max_value').val('0');
                        }
                    }
                });
            }
        }
else if (modal.indexOf('list_persil') >= 0) {
            if (typeof row[0] !== "undefined") {
                var index = modal.replace('list_persil','');
                var list = new Array();
                $("input[id^='no_persil']").each(function() {
                   list.push($(this).val());
                });

                if(jQuery.inArray($.trim(row[0]),list) != -1){
                    jAlert('KODE PERSIL SUDAH DIPAKAI!','Warning');
                    return false;
                }

                $('#no_persil'+index).val($.trim(row[0]));
                $('#input-nama'+index).val($.trim(row[1]));
                $('#input-approve'+index).val($.trim(row[2]));
                $('#input-keterangan'+index).val($.trim(row[3]));
                $('#input-lp_inti'+index).val($.trim(row[4]));
				
				 $('#input-lp_tdk_layak'+index).val($.trim(row[5]));
				 $('#input-lp_plasma'+index).val($.trim(row[6]));
				 $('#input-lp_total'+index).val($.trim(row[7]));
				 $('#input-bg_inti'+index).autoNumeric('set',$.trim(row[8]));
				 $('#input-bg_tdk_layak'+index).autoNumeric('set',$.trim(row[9]));
				 $('#input-bg_admin'+index).autoNumeric('set',$.trim(row[10]));
				 $('#input-bg_total'+index).autoNumeric('set',$.trim(row[11]));
				 $('#input-plafon'+index).val($.trim(row[13]));
				 $('#input-cost'+index).autoNumeric('set',$.trim(row[12]));
				 $('#input-ket'+index).val($.trim(row[14]));
				
                $('#global-modal').modal('hide');
				
				load_masking();
            }
        }
	else if (modal.indexOf('list_npk') >= 0) {
            if (typeof row[0] !== "undefined") {
                var index = modal.replace('list_npk','');
                $('#kode_npk'+index).val($.trim(row[0]));
                $('#nama_npk'+index).val($.trim(row[1]));
                $('#global-modal').modal('hide');
            }
        }  
	else if(modal == 'list_ppl_droping'){         
            if(typeof row[0] !== "undifined" && row[1] != ""){
                $('#reg_id').val($.trim(row[1]));              
                $('#input-date-permohonan').val($.trim(row[2]));              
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
            var url = '<?php echo site_url("landclear/get_last_droppersil"); ?>';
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
                    var full_kode = 'TRX.'+zero.pad(no_akhir)+'/'+kode_pt+'/'+month+'-'+year+'-'+user;
                    $('#nomer-id').val(full_kode);
                    $('#btn-proses').prop('disabled',true);
                }
            });    
        }
    });
//end//
});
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
function add_row(){
    var len = $('#table-body tr:last').closest('tr').attr('index');
    var i = parseInt(len) + 1;
    var jum = parseInt(i)+1;
    var data = ['-','-','-','-','-','0','0','0','0','1','0','0','0','0','-'];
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
function load_masking(){

    $('input[id^="input-bg_inti"]').autoNumeric('init', {aSep: '.', aDec: ','});  
    $('input[id^="input-bg_tdk_layak"]').autoNumeric('init', {aSep: '.', aDec: ','}); 
	$('input[id^="input-bg_admin"]').autoNumeric('init', {aSep: '.', aDec: ','});  
	 $('input[id^="input-bg_total"]').autoNumeric('init', {aSep: '.', aDec: ','}); 
	 $('input[id^="input-cost"]').autoNumeric('init', {aSep: '.', aDec: ','}); 
}
function append_table(x,data){
    $('#table-body').append('<tr index="'+x+'">'
                                   +'<td><input id="chk-box'+x+'" type="checkbox"/>'
									+'<div id="flag'+x+'" value="1" class="flag"></div></td>'
                                +'<td class="col-sm-1 col-md-1 col-lg-1 col-xs-1"> '
                                   +'<div class="input-group custom-search-form">'
                                        +'<input class="primary-key form-control" id="no_persil'+x+'" name="no_persil[]" readonly="readonly">'
                                        +'<input class="hidden-key last form-control" id="persil_hidden'+x+'" name="persil_hidden[]"  style="display:none;">'
                                        +'<span class="input-group-btn">'
                                           +'<button id="btn-persil'+x+'" class="btn btn-default btn-modal" type="button" url="<?php echo site_url('landclear/get_persil_droping'); ?>" label="LIST Persil" attr-coloumn="kode_pt#reg_id" attr-table="no_persil#nama#approve#ket_gagal_appr#lp_inti#lp_tdk_layak#lp_plasma#lp_total#bg_inti#bg_tdk_layak#bg_admin#bg_total#cost#plafon#ket" attr-target="list_persil'+x+'" attr-required="#kode_pt,#reg_id" attr-hidden="approve#lp_inti#lp_tdk_layak#lp_plasma#lp_total#bg_inti#bg_tdk_layak#bg_admin#bg_total#cost#plafon#ket">'
                                                +'<i class="fa fa-chevron-down"></i>'
                                            +'</button>'
                                        +'</span>'
                                    +'</div>'
                                +'</td>'
                                 +'<td><input id="input-nama'+x+'" name="nama[]" class="form-control field-container" readonly="readonly">'
                                +'</td>'
                                 +'<td>'
                                   +'<select id="input-approve" name="approve[]" class="form-control">'
                                        +'<option value="1">Ya</option>'
                                        +'<option value="2">Tidak</option>                                        '
                                    +'</select>'
                                +'</td>'
                                 +'<td><input id="input-keterangan'+x+'" name="keterangan[]" value="-" class="form-control field-container" readonly="readonly"> </td>'
                                +'<td>'
                                    +'<input id="input-lp_inti'+x+'" name="lp_inti[]" class="form-control field-container width-80" readonly="readonly">'
                                +'</td>'
                                +'<td>'
                                    +'<input id="input-lp_tdk_layak'+x+'" name="lp_tdk_layak[]" class="form-control field-container width-80" type="text" style="text-align:right;" value="0" readonly="readonly"/>'
                                +'</td>'
                                +'<td>'
                                    +'<input id="input-lp_plasma'+x+'" value="0" name="lp_plasma[]" class="form-control field-containe width-80" readonly="readonly">'
                                +'</td>'
                                +'<td>'
                                    +'<input id="input-lp_total'+x+'" value="0" name="lp_total[]" class="form-control field-container width-80" readonly="readonly">'
                                +'</td>'
                                +'<td>'
                                    +'<input id="input-bg_inti'+x+'" value="0" name="bg_inti[]" class="form-control field-containe width-120" readonly="readonly">'
                                +'</td>'
                                +'<td>'
                                    +'<input id="input-bg_tdk_layak'+x+'" value="0" name="bg_tdk_layak[]" class="form-control field-container width-120" readonly="readonly">'
                                +'</td>'
                                +'<td>'
                                    +'<input id="input-bg_admin'+x+'" value="0" name="bg_admin[]" class="form-control field-container width-120" readonly="readonly">'
                                +'</td>'
                                +'<td>'
                                    +'<input id="input-bg_total'+x+'" value="0" name="bg_total[]" class="form-control field-container width-120" readonly="readonly">'
                                +'</td>'
                                +'<td>'
                                    +'<input id="input-cost'+x+'" value="0" name="cost[]" class="form-control field-container width-120" readonly="readonly">'
                                +'</td>'
                                +'<td>'
                                    +'<input id="input-plafon'+x+'" value="0" name="plafon[]" class="form-control field-container width-60  " readonly="readonly">'
                                +'</td>'
                                +'<td>'
                                    +'<input id="input-ket'+x+'" name="ket_detail[]" class="form-control field-container" readonly="readonly">'
                                +'</td>'
                            +'</tr>');
    load_masking();
}
</script>
<h1 class="page-header">Dropping Persil</h1>
<div class="panel panel-default">
    <div class="panel-heading header-container">
        <div class="row">
            <div class="col-sm-12 col-md-12 col-lg-12 col-xs-12">
                <div class="form-inline">
                    <center>
                        <label style="font-size:24px;" class="header-label"><h2 id="h_label3">Dropping Persil</h2></label>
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
        <form role="form" method="POST" action="<?php echo site_url('landclear/proses_trans_droping'); ?>" class="form-submit" name="" sync="sync">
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
                <!--MIDDLE COL-->
                <div class="col-sm-12 col-md-12 col-lg-12 col-xs-12">
                    <div class="separator">&nbsp;</div>
                    <div class="separator">&nbsp;</div>
                    <div class="row">
                        <div class="col-sm-5 col-md-5 col-lg-2 col-xs-3">
                            <div class="form-group">
                                    <label>PT/SITE</label>
                                    <div class="input-group custom-search-form">
                                        <input class="form-control" id="kode_pt" name="kode_pt" value="<?php if(isset($kode_pt)){ echo $kode_pt; } ?>" readonly="readonly">
                                        <input class="n_need" id="no_lokasi" style="display:none;">
                                        <input class="n_need" id="max_value" value="0" style="display:none;">
                                        <span class="input-group-btn">
                                            <button <?php echo $disabled; ?> id="btn-pt" class="btn btn-default btn-modal" type="button" url="<?php echo site_url('accounting/list_site'); ?>" label="PT/SITE" attr-option="1" attr-table="kode_pt#no_lokasi#area#nama_pt#option_level" attr-hidden="no_lokasi#option_level" attr-target="site_list">
                                                <i class="fa fa-chevron-down"></i>
                                            </button>
                                        </span>
                                    </div>
                                </div>
                        </div>
                        <div class="col-sm-10 col-md-9 col-lg-10 col-xs-8">
                            <label>&nbsp;</label>
                                <div class="form-group">
                                    <input class="form-control n_need" readonly="readonly" id="nama_pt" value="<?php if(isset($site['nama_pt'])){ echo $site['nama_pt']; } ?>">
                                </div>                        </div>
                    </div>
                    <div class="separator">&nbsp;</div>
                </div>

                <!--LEFT COL-->
                <div class="col-sm-6 col-md-6 col-lg-6 col-xs-6">                  
                    
                    <div class="separator">&nbsp;</div>
                    <div class="row">
                        <div class="col-sm-9 col-md-7 col-lg-9 col-xs-12">
                            <label>Nomor Register</label>
                            <input id="nomer-id" name="nomer-id" class="form-control" readonly="readonly" value="<?php if(isset($noreg)){ echo $noreg; } ?>" >
                        </div>
                        <div class="col-sm-2 col-md-2 col-lg-2 col-xs-2">
                            <label>&nbsp;</label>
                            <button id="btn-proses" type="button" class="btn btn-success btn-sm proses" <?php if(isset($noreg)){ echo 'disabled="disabled"'; } ?> <?php echo $disabled; ?> >Proses Noreg </button>
                        </div>
                    </div>
					<div class="row">
                        <div class="col-sm-8 col-md-5 col-lg-6 col-xs-3">
                            <div class="form-group">
                                <label>Nomer Register Persetujuan</label>
                                <div class="input-group custom-search-form">
                                        <input class="form-control" id="reg_id" name="reg_id" value="<?php if(isset($no_ppl)){ echo $no_ppl; } ?>" readonly="readonly">
                                        <input class="n_need form-control" id="no_lokasi" style="display:none;">
                                        <span class="input-group-btn">
                                            <button <?php echo $disabled; ?> id="btn-pt" class="btn btn-default btn-modal" type="button" url="<?php echo site_url('landclear/get_list_ppl_droping'); ?>" label="LIST/PERMOHONAN"  attr-table="kode_pt#noreg#tgl" attr-hidden="" attr-target="list_ppl_droping" attr-coloumn="kode_pt" attr-required="#kode_pt" attr-param="tgl_posting = true">
                                                <i class="fa fa-chevron-down"></i>
                                            </button>
                                        </span>
                                    </div>
                            </div>
                        </div>
                         
                    </div>
                </div>
                <!--RIGHT COL-->
                <div class="col-sm-6 col-md-6 col-lg-6 col-xs-6">
                    <div class="separator">&nbsp;</div>
                    <div class="row">
                        <div class="col-sm-4 col-md-5 col-lg-4 col-xs-5">
                            <div class="form-group">
                                <label>Tanggal Permohonan</label>
                                <input <?php echo $disabled; ?> id="input-date" name="input-date" class="form-control datetime" value="<?php if(isset($tgl_ppk)){ echo $tgl_ppk; }else{ echo date('d/m/Y'); }?>"/>
                            </div>
                        </div>
                    </div>
					 <div class="separator">&nbsp;</div>
                    <div class="row">
                        <div class="col-sm-4 col-md-5 col-lg-4 col-xs-5">
                            <div class="form-group">
                                <label>Keterangan</label>
                                <textarea name="ket" class="form-control detail"  id="ket" style="background-color:white !important; width:400px;" <?php echo $headDisabled;?>><?php if (isset($ket)){echo trim($ket);}?></textarea>
                            </div>
                        </div>
                    </div>
                </div>
				
                <!--MIDDLE COL-->
                <div class="col-sm-12 col-md-12 col-lg-12 col-xs-12">
                    <div class="separator">&nbsp;</div>
                    <div class="separator">&nbsp;</div>
                    
                    <div class="separator">&nbsp;</div>
                </div>
            </div>

        </div>
        <div class="row">&nbsp;</div>
        <div class="col-sm-12 col-md-12 col-lg-12 col-xs-12" style="margin-top:20px;">
            <div class="row table-responsive" id="table-row">
                <table class="table table-bordered table-hover" id="table-fixed"  style="margin-bottom:-5px; width:1900px;">
                    <thead >
                        <tr>  
                            <th rowspan=2 style="vertical-align:middle;" width="50px"><input type="checkbox" id="check-all"/></th>                                  
                            <th rowspan=2 style="vertical-align:middle;"><center>Persil</center></th>
                            <th rowspan=2 style="vertical-align:middle;" width="300px"><center>Nama Pemilik</center></th>
                            <th rowspan=2 style="Vertical-align:middle;" width="100px"><center>Approve</center></th>
                            <th rowspan=2 style="Vertical-align:middle;" width="200px"><center>Keterangan</center></th>
                            <th colspan=4><center>Luas Pembebasan</center></th>                            
                            <th colspan=4><center>Biaya GRL</center></th>                            
                            <th rowspan=2 style="vertical-align:middle;"><center>Cost/HA Inti</center></th>
                            <th rowspan=2 style="vertical-align:middle;"><center>Di atas Plafon</center></th>         
                            <th rowspan=2 style="vertical-align:middle;" width="200px"><center>Keterangan</center></th>
                        </tr>
                        <tr>
                            <th style="vertical-align:middle;"><center>Inti</center></th>
                            <th style="vertical-align:middle;"><center>Tidak Layak</center></th>
                            <th style="vertical-align:middle;"><center>Plasma</center></th>
                            <th style="vertical-align:middle;"><center>Total</center></th>
                            <th style="vertical-align:middle;"><center>Inti</center></th>
                            <th style="vertical-align:middle;"><center>Tidak Layak</center></th>
                            <th style="vertical-align:middle;"><center>ADM</center></th>
                            <th style="vertical-align:middle;"><center>Total</center></th>                            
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
                            <td> 
                                   <input id="chk-box<?php echo $key; ?>" type="checkbox"/>
                                <div id="flag<?php echo $key; ?>" value="<?php echo $value->flag; ?>" class="flag"></div>
                                </td>


                                <td class="col-sm-1 col-md-1 col-lg-1 col-xs-1"> 
                                 <div class="input-group custom-search-form">
                                        <input class="primary-key form-control" id="no_persil<?php echo $key; ?>" name="no_persil[]" value="<?php echo $value->no_persil; ?>" readonly="readonly">
                                        <input class="hidden-key form-control"  id="persil_hidden<?php echo $key; ?>" name="persil_hidden[]" style="display:none;" value="<?php echo $value->no_persil; ?>">
                                        <span class="input-group-btn">
                                           <button id="btn-persil<?php echo $key; ?>" class="btn btn-default btn-modal" type="button" url="<?php echo site_url('landclear/get_persil_droping'); ?>" label="LIST Persil" attr-coloumn="kode_pt#reg_id" attr-table="no_persil#nama#approve#ket_gagal_appr#lp_inti#lp_tdk_layak#lp_plasma#lp_total#bg_inti#bg_tdk_layak#bg_admin#bg_total#cost#plafon#ket" attr-target="list_persil<?php echo $key; ?>" attr-required="#kode_pt,#reg_id" attr-hidden="approve#lp_inti#lp_tdk_layak#lp_plasma#lp_total#bg_inti#bg_tdk_layak#bg_admin#bg_total#cost#plafon#ket">
                                                <i class="fa fa-chevron-down"></i>
                                            </button>
                                        </span>
                                    </div>
                                </td>

                                 <td><input id="input_nama<?php echo $key;?>" name="nama[]" value="<?php echo $value->nama; ?>" class="form-control field-container" readonly="readonly">
                                </td>
                                 <td>
                                   <select <?php echo $disabled; ?> id="input_approve<?php echo $key;?>" name="approve[]" value="<?php echo $value->approve; ?>" class="form-control">
                                     <?php 
                                        if($value->approve =="1")
                                            echo '<option value="1">YA</option>';
                                            else
                                            echo '<option value="2">Tidak</option>';
                                     ?>
                                        <option value="1">Ya</option>
                                        <option value="2">Tidak</option>                                        
                                    </select>
                                </td>
                                 <td><input <?php echo $disabled; ?> id="input_keterangan<?php echo $key;?>" name="keterangan[]" value="<?php echo $value->ket_gagal_appr; ?>"  class="form-control field-container" > </td>
                                <td>
                                    <input id="input-lp_inti<?php echo $key;?>" name="pl_inti[]" value="<?php echo $value->lp_inti; ?>" class="form-control  width-80 text-right" readonly="readonly">
                                </td>
                                <td>
                                    <input id="input-lp_tdk_layak<?php echo $key;?>" name="pl_tdk_layak[]" value="<?php echo $value->lp_tdk_layak; ?>" class="form-control  width-80" type="text" style="text-align:right;" readonly="readonly"/>
                                </td>

                                <td>
                                    <input id="input-lp_plasma<?php echo $key;?>" name="pl_plasma[]" value="<?php echo $value->lp_plasma; ?>" class="form-control  width-80 text-right" readonly="readonly">
                                </td>

                                <td>
                                    <input id="input-lp_total<?php echo $key;?>" name="pl_total[]" value="<?php echo $value->lp_total; ?>" class="form-control width-80 text-right" readonly="readonly">
                                </td>

                                <td>
                                    <input id="input-bg_inti<?php echo $key;?>" name="bg_inti[]" value="<?php echo $value->bg_inti; ?>" class="form-control  currency  width-120 text-right" readonly="readonly">
                                </td>
                                <td>
                                    <input id="input-bg_tdk_layak<?php echo $key;?>" name="bg_tdk_layak[]" value="<?php echo $value->bg_tdk_layak; ?>" class="form-control currency  width-120 text-right" readonly="readonly">
                                </td>
                                <td>
                                    <input id="input-bg_admin<?php echo $key;?>" name="bg_admin[]" value="<?php echo $value->bg_admin; ?>" class="form-control  currency  width-120 text-right" readonly="readonly">
                                </td>
                                <td>
                                    <input id="input-bg_total<?php echo $key;?>" name="bg_total[]" value="<?php echo $value->bg_total; ?>" class="form-control  currency  width-120 text-right" readonly="readonly">
                                </td>
                                <td>
                                    <input id="input-cost<?php echo $key;?>" name="cost[]" value="<?php echo $value->cost; ?>" class="form-control  currency  width-120 text-right number-container" readonly="readonly">
                                </td>
                                <td>
                                    <input id="input_plafon<?php echo $key;?>" name="plafon[]" value="<?php if($value->plafon === '1'){echo 'Ya';}else{echo'Tidak';} ?>" class="form-control field-container width-60" readonly="readonly">
                                </td>
                                <td>
                                    <input id="input_ket<?php echo $key;?>" name="ket_detail[]" value="<?php echo $value->ket; ?>" class="form-control " readonly="readonly">
                                </td>


                        </tr>
                         <?php } ?>
                        <?php }else{ ?>
                            <tr index="0">                   
                                                    
                                <td> 
                                 <input id="chk-box0" type="checkbox"/>
                                <div id="flag0" value="1" class="flag"></div>
                                </td>

                                <td class="col-sm-1 col-md-1 col-lg-1 col-xs-1"> 
                                   <div class="input-group custom-search-form">
                                        <input class="primary-key form-control" id="no_persil0" name="no_persil[]" readonly="readonly">
                                        <input class="hidden-key last form-control" id="persil_hidden0" name="persil_hidden[]"  style="display:none;">
                                        <span class="input-group-btn">
                                           <button id="btn-persil0" class="btn btn-default btn-modal" type="button" url="<?php echo site_url('landclear/get_persil_droping'); ?>" label="LIST Persil" attr-coloumn="kode_pt#reg_id" attr-table="no_persil#nama#approve#ket_gagal_appr#lp_inti#lp_tdk_layak#lp_plasma#lp_total#bg_inti#bg_tdk_layak#bg_admin#bg_total#cost#plafon#ket" attr-target="list_persil0" attr-required="#kode_pt,#reg_id" attr-hidden="approve#lp_inti#lp_tdk_layak#lp_plasma#lp_total#bg_inti#bg_tdk_layak#bg_admin#bg_total#cost#plafon#ket">
                                                <i class="fa fa-chevron-down"></i>
                                            </button>
                                        </span>
                                    </div>
                                </td>

                                 <td><input id="input-nama0" name="nama[]" class="form-control field-container" readonly="readonly">
                                </td>
                                 <td>
                                   <select id="input-approve" name="approve[]" class="form-control">
                                        <option value="1">Ya</option>
                                        <option value="2">Tidak</option>                                        
                                    </select>
                                </td>
                                 <td><input id="input-keterangan0" name="keterangan[]" value="-" class="form-control field-container" readonly="readonly"> </td>
                                <td>
                                    <input id="input-lp_inti0" name="lp_inti[]" class="form-control field-container width-80" readonly="readonly">
                                </td>
                                <td>
                                    <input id="input-lp_tdk_layak0" name="lp_tdk_layak[]" class="form-control field-container width-80" type="text" style="text-align:right;" value="0" readonly="readonly"/>
                                </td>

                                <td>
                                    <input id="input-lp_plasma0" name="lp_plasma[]" class="form-control field-containe width-80" readonly="readonly">
                                </td>

                                <td>
                                    <input id="input-lp_total0" name="lp_total[]" class="form-control field-container width-80" readonly="readonly">
                                </td>

                                <td>
                                    <input id="input-bg_inti0" name="bg_inti[]" class="form-control field-containe width-120" readonly="readonly">
                                </td>
                                <td>
                                    <input id="input-bg_tdk_layak0" name="bg_tdk_layak[]" class="form-control field-container width-120" readonly="readonly">
                                </td>
                                <td>
                                    <input id="input-bg_admin0" name="bg_admin[]" class="form-control field-container width-120" readonly="readonly">
                                </td>
                                <td>
                                    <input id="input-bg_total0" name="bg_total[]" class="form-control field-container width-120" readonly="readonly">
                                </td>
                                <td>
                                    <input id="input-cost0" name="cost[]" class="form-control field-container width-120" readonly="readonly">
                                </td>
                                <td>
                                    <input id="input-plafon0" name="plafon[]" class="form-control field-container width-60  " readonly="readonly">
                                </td>
                                <td>
                                    <input id="input-ket0" name="ket_detail[]" class="form-control field-container" readonly="readonly">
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
                <div class="col-sm-2 col-md-4 col-lg-2 col-xs-3">
                    <div class="form-group">
                        <label>Disetujui,</label>
                        <div class="input-group custom-search-form">
                            <input <?php echo $disabled; ?> class="form-control" id="kode_npk2" name="kode_npk2" placeholder="NPK" value="<?php if(isset($kode_npk2)){ echo $kode_npk2; } ?>">
                            <span class="input-group-btn">
                                <button <?php echo $disabled; ?> id="btn-npk2" class="btn btn-default btn-modal" type="button" url="<?php echo site_url('payroll/get_biodata_short'); ?>" label="LIST NPK" attr-required="#kode_pt" attr-coloumn="kode_pt#" attr-table="no_npk#nama" attr-target="list_npk2" attr-param="util_auth=1">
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
                            <input <?php echo $disabled; ?> class="form-control" id="kode_npk3" name="kode_npk3" placeholder="NPK" value="<?php if(isset($kode_npk3)){ echo $kode_npk3; } ?>">
                            <span class="input-group-btn">
                                <button <?php echo $disabled; ?> id="btn-npk3" class="btn btn-default btn-modal" type="button" url="<?php echo site_url('payroll/get_biodata_short'); ?>" label="LIST NPK" attr-required="#kode_pt" attr-coloumn="kode_pt#" attr-table="no_npk#nama" attr-target="list_npk3" attr-param="util_auth=1">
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
                            <input <?php echo $disabled; ?> class="form-control" id="kode_npk4" name="kode_npk4" placeholder="NPK" value="<?php if(isset($kode_npk4)){ echo $kode_npk4; } ?>">
                            <span class="input-group-btn">
                                <button <?php echo $disabled; ?> id="btn-npk4" class="btn btn-default btn-modal" type="button" url="<?php echo site_url('payroll/get_biodata_short'); ?>" label="LIST NPK" attr-required="#kode_pt" attr-coloumn="kode_pt#" attr-table="no_npk#nama" attr-target="list_npk4" attr-param="util_auth=1">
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
                            <input <?php echo $disabled; ?> class="form-control" id="kode_npk5" name="kode_npk5" placeholder="NPK" value="<?php if(isset($kode_npk5)){ echo $kode_npk5; }else{echo  $this->session->userdata['logged_in']['npk']; }?>">
                            <span class="input-group-btn">
                                <button <?php echo $disabled; ?> id="btn-npk5" class="btn btn-default btn-modal" type="button" url="<?php echo site_url('payroll/get_biodata_short'); ?>" label="LIST NPK" attr-required="#kode_pt" attr-coloumn="kode_pt#" attr-table="no_npk#nama" attr-target="list_npk5" attr-param="util_auth=1">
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
                    <button id='btn-print1' type="button" class="btn btn-primary btn-sm" attr-url="<?php echo site_url("landclear/cetak_dropping"); ?>" attr-coloumn="kode_pt#nomer-id" modul="report#1" style="margin-left:20px;" data-toggle="tooltip" data-placement="top" title="Cetak ke layar">
                        <p class="fa fa-file-text" style="margin:0 0 0px;"></p>
                    </button>
                    <button id="btn-new" type="button" class="btn btn-primary btn-sm" url="<?php echo site_url('landclear/droping_persil'); ?>" data-toggle="tooltip" data-placement="top" title="Transaksi baru">
                        <p class="fa fa-pencil" style="margin:0 0 0px;"></p>
                    </button>
                    <button <?php echo $disabled; ?> id="btn-delete" type="button" class="btn btn-danger btn-sm" data-toggle="tooltip" data-placement="top" title="Hapus transaksi" attr-data="#kode_pt,#nomer-id" url="<?php echo site_url('landclear/droping_persil'); ?>">
                        <p class="fa fa-trash-o" style="margin:0 0 0px;"></p>
                    </button>
                    <button <?php echo $disabled; ?> id="btn-save" toogle="disable" type="button" class="btn btn-primary btn-sm" data-toggle="tooltip" data-placement="top" title="Simpan Semua" attr-coloumn="kode_pt">
                        <p class="fa fa-save" style="margin:0 0 0px;"></p>
                    </button>
                </div>
                <div class="col-sm-3 col-md-4 col-lg-3 col-xs-3">
                  <button <?php echo $disabled; ?> id="btn-hapus" role="long" type="button" class="btn btn-danger btn-sm" style="background-color:#dd4b39;" attr-coloumn="kode_pt" attr-data="#kode_pt,#nomer-id,#no_persil">Hapus Detail </button>

                    <button id="btn-batal" role="long" type="button" class="btn btn-warning btn-sm" style="background-color:#C26304;" attr-coloumn="kode_pt" attr-data="#kode_pt,#nomer-id">Batal Simpan</button>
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