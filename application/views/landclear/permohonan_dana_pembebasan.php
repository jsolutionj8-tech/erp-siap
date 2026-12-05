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
                $('#no_ktp'+index).val($.trim(row[1]));
                $('#inti'+index).val($.trim(row[2]));
                $('#tdk_layak'+index).val($.trim(row[3]));
                $('#plasma'+index).val($.trim(row[4]));
				//$('#intiX'+index).val($.trim(row[5]));
				//$('#tdk_layakX'+index).val($.trim(row[6]));
				//$('#adm'+index).val($.trim(row[7]));
				$('#namax'+index).val($.trim(row[8]));
				$('#ktp_hiden'+index).val($.trim(row[1]));
                $('#global-modal').modal('hide');
				
				//luas inti
                var aa = parseFloat($.trim(row[2]));
                // luas tidak layak
                var ff = parseFloat($.trim(row[3]));
				//luas plasma
                var bb = parseFloat($.trim(row[4]));
				//total inti
                var cc = parseFloat($.trim(row[5]));
				// total tidak layak
                var dd = parseFloat($.trim(row[6]));
                //total adm
				var ee = parseFloat($.trim(row[7]));
				
				
				var inti = aa.toFixed(2);
				 $('#inti'+index).val(inti);
				var plasma = bb.toFixed(2);
				 $('#plasma'+index).val(plasma);
				//var intiX = cc.toFixed(2);
				 $('#intiX'+index).val(cc).focusout();
				var tdk_layakX = dd.toFixed(2);
				 $('#tdk_layakX'+index).val(tdk_layakX);
				var adm = ee.toFixed(2);
				 $('#adm'+index).val(adm);
				//menjumlahkan total inti dan plasma
				var totalA = aa+bb+ff;
				var totalA = totalA.toFixed(2);
				$('#totalA'+index).val(totalA);
				
				var totalB = cc+ee+dd;
				//var totalB = totalB.toFixed(2);
				$('#totalB'+index).val(totalB).focusout();
				
                if((aa ==0) && (ff==0)){
                    var cost = ee / bb;
                }else{
                    var cost = (cc+dd+ee)/(aa+ff);
                }
				//var cost = cc/aa;
				var cost = cost.toFixed(0);
				$('#cost'+index).val(cost).focusout();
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
    });

    
    $("#btn-proses").click(function() {
        var kode_pt = $('#kode_pt').val();
        if (typeof kode_pt === "undefined" || kode_pt.length == 0) {
            jAlert('KODE PT KOSONG!','Warning');
            return false;
        }else{
            var url = '<?php echo site_url("landclear/get_last_dpl"); ?>';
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
                    var full_kode = 'DPL.'+zero.pad(no_akhir)+'/'+kode_pt+'/'+month+'-'+year+'-'+user;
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
    var data = ['-','-','-','-','-','0','0','0','0','1'];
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
    $('input[id^="intiX"]').autoNumeric('init', {aSep: '.', aDec: ','});  
    $('input[id^="totalB"]').autoNumeric('init', {aSep: '.', aDec: ','}); 
	$('input[id^="cost"]').autoNumeric('init', {aSep: '.', aDec: ','});  
}
function append_table(x,data){
    $('#table-body').append('<tr index="'+x+'">'
                                    +'   <td height="50">'
                                    +'    <input id="chk-box'+x+'" type="checkbox"/>'
                                    +'    <div id="flag'+x+'" value="1" class="flag"></div>'
                                    +'</td>'
                                    +'<td> '
                                    +'<button id="btn-sync'+x+'" type="button" class="btn btn-sync btn-sm">'
                                    +'        <p id="sync'+x+'" class="fa  fa-rotate-right" style="margin:0 0 0px;"></p>'
                                    +'        <p id="de-sync'+x+'" class="fa  fa-refresh" style="margin:0 0 0px;display:none;" ></p>'
                                    +'    </button>'
                                    +'</td>'
                                    +'<td class="col-sm-1 col-md-1 col-lg-1 col-xs-1">'
                                    +'     <div class="input-group custom-search-form">'
                                    +'            <input class="primary-key form-control" id="no_persil'+x+'" name="no_persil[]" readonly="readonly">'
                                    +'            <input class="hidden-key last form-control" id="persil_hidden'+x+'" name="persil_hidden[]"  style="display:none;">'
                                    +'            <span class="input-group-btn">'
                                    +'       <button id="btn-persil'+x+'" class="btn btn-default btn-modal" type="button" url="<?php echo site_url('landclear/get_persil_detail'); ?>" label="LIST Persil" attr-coloumn="kode_pt" attr-table="no_persil#no_ktp#tanah_prsh#l_vgts_5#tanah_pmilik#total_dibayar#t_vgts_5#t_vgts_4#nama" attr-target="list_persil'+x+'" attr-param="kode_jenis=99" attr-required="#kode_pt" attr-hidden="no_ktp#tanah_prsh#l_vgts_5#tanah_pmilik#total_dibayar#t_vgts_5#t_vgts_4">'
                                   +' <i class="fa fa-chevron-down"></i>'
                                   +'        </button>'
                                   +'    </span>'
                                   +'        </div>'
                                   +'    </td>'
                                   +'    <td class="col-sm-4 col-md-4 col-lg-2 col-xs-2"><input id="namax'+x+'" name="namax[]" class="form-control field-container cursor-point" readonly="readonly" value="-">'
								    +'<input class="last form-control" id="ktp_hiden'+x+'" name="ktp_hiden[]"  style="display:none;">'
                                   +'    </td>'
                                   +'    <td><input id="inti'+x+'" name="inti[]" class="form-control field-container cursor-point" readonly="readonly" value="-" style="width:70px;"></td>'
                                   +'    <td><input id="tdk_layak'+x+'" name="tdk_layak[]" class="form-control" readonly="readonly" value="0" style="width:70px;"></td>'
                                   +'    <td><input id="plasma'+x+'" name="plasma[]" class="form-control field-container"  readonly="readonly" style="width:70px;"></td>'
                                   +'    <td class="col-sm-1 col-md-2 col-lg-1 col-xs-2"><input id="totalA'+x+'" name="totalA[]" readonly="readonly" class="form-control number-container" value="0"></td>'
                                   +'    <td><input id="intiX'+x+'" name="intiX[]" class="form-control field-container" readonly="readonly" style="width:140px;"></td>'
                                   +'    <td><input id="tdk_layakX'+x+'" name="tdk_layakX[]" class="form-control" readonly="readonly" style="width:70px;"></td>'
                                   +'    <td class="col-sm-1 col-md-2 col-lg-1 col-xs-1"><input id="adm'+x+'" name="adm[]" class="form-control field-container"  readonly="readonly"></td>'
                                   +'    <td><input id="totalB'+x+'" name="totalB[]" readonly="readonly" class="form-control number-container" value="0" style="width:140px;"></td>'
                                   +'    <td><input id="cost'+x+'" name="cost[]" readonly="readonly" class="form-control" value="0" style="width:140px;"></td>'
                                   +'    <td class="col-sm-1 col-md-2 col-lg-1 col-xs-1">'
                                   +'     <select name="plafon[]" id="plafon'+x+'" class="form-control">'
                                   +'     <option value="2" >Tidak</option>'
                                   +'     <option value="1" selected>Ya</option>'
                                   +'   </select>'
                                   +'  </td>'
                                   +'    <td class="col-sm-1 col-md-2 col-lg-2 col-xs-1"><input id="ket'+x+'" name="ket[]" class="form-control"  /></td>'
                            +'</tr>');
    load_masking();
}
</script>
<h1 class="page-header">Permohonan Dana Pembebasan Lahan</h1>
<div class="panel panel-default">
    <div class="panel-heading header-container">
        <div class="row">
            <div class="col-sm-12 col-md-12 col-lg-12 col-xs-12">
                <div class="form-inline">
                    <center>
                        <label style="font-size:24px;" class="header-label"><h2 id="h_label3">Permohonan Dana Pembebasan Lahan</h2></label>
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
        <form role="form" method="POST" action="<?php echo site_url('landclear/proses_dpl'); ?>" class="form-submit" name="" sync="sync">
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
                    <thead>
                        <tr>
                          <th width="20" rowspan="2" valign="middle" style="width:10px;">
                              <input type="checkbox" id="check-all"/>                          </th>
                          <th width="22" rowspan="2"></th>
                          <th width="149" rowspan="2" valign="middle"><center>Persil</center></th>
                          <th width="149" rowspan="2" valign="bottom"><center>
                            <strong>Nama Pemilik</strong>
                          </center></th>
                          <td colspan="4" align="center" valign="middle"><strong>Luas Pembebasan</strong></td>
                          <td colspan="4" align="center" valign="middle"><strong>Biaya GRL</strong></td>
                          <th width="73" rowspan="2" valign="middle">Cost/HA Inti</th>
                          <th width="63" rowspan="2" valign="middle">Diatas Plafon</th>
                          <th width="99" rowspan="2" valign="middle">Keterangan</th>
                        </tr>
                        <tr>
                            <th width="144"><center>
                              Inti
                            </center></th>
                            <th width="144"><center>
                              Tdk Layak
                            </center></th>
                            <th width="144"><center>
                              Plasma
                            </center></th>
                            <th width="144"><center>
                              Total
                            </center></th>
                            <th width="157"><center>
                              Inti
                            </center></th>
                            <th width="49">Tdk Layak</th>
                            <th width="43">ADM</th>
                            <th width="41">Total</th>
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
                            <td> 
                                <button <?php echo $disabled; ?> id="btn-sync<?php echo $key; ?>" type="button" class="btn btn-sync btn-sm" <?php echo $c; ?>>
                                    <p id="sync<?php echo $key; ?>" class="fa  fa-rotate-right" style="margin:0 0 0px;<?php echo $f1; ?>" ></p>
                                    <p id="de-sync<?php echo $key; ?>" class="fa  fa-refresh" style="margin:0 0 0px;<?php echo $f2; ?>" ></p>
                                </button>
                            </td>
                            <td class="col-sm-1 col-md-1 col-lg-1 col-xs-1">
                                <div class="input-group custom-search-form">
                                        <input class="primary-key form-control" id="no_persil<?php echo $key; ?>" name="no_persil[]" value="<?php echo $value->no_persil; ?>" readonly="readonly">
                                        <input class="hidden-key form-control"  id="persil_hidden<?php echo $key; ?>" name="persil_hidden[]" style="display:none;" value="<?php echo $value->no_persil; ?>">
                                        <span class="input-group-btn">
                                            <button <?php echo $disabled; ?> id="btn-persil<?php echo $key; ?>" class="btn btn-default btn-modal" type="button" url="<?php echo site_url('landclear/get_persil_detail'); ?>" label="LIST Persil" attr-coloumn="kode_pt" attr-table="no_persil#no_ktp#tanah_prsh#l_vgts_5#tanah_pmilik#total_dibayar#t_vgts_5#t_vgts_4#nama" attr-target="list_persil<?php echo $key; ?>" attr-param="kode_jenis=99" attr-required="#kode_pt" attr-hidden="no_ktp#tanah_prsh#l_vgts_5#tanah_pmilik#total_dibayar#t_vgts_5#t_vgts_4">
                                                <i class="fa fa-chevron-down"></i>
                                            </button>
                                        </span>
                                    </div>
                            </td>
                            <td class="col-sm-4 col-md-4 col-lg-2 col-xs-2">
                            <input id="namax<?php echo $key; ?>" name="namax[]" class="form-control field-container" value="<?php echo $value->nama; ?>" readonly="readonly">
                            <input class="last form-control" id="ktp_hiden<?php echo $key; ?>" name="ktp_hiden[]"  style="display:none;" value="<?php echo $value->nama; ?>" readonly="readonly">
                            </td>
                            <td><input id="inti<?php echo $key; ?>" name="inti[]" class="form-control field-container" readonly="readonly" value="<?php echo $value->lp_inti; ?>" style="width:70px;"></td>
                            <td><input <?php echo $disabled; ?> id="tdk_layak<?php echo $key; ?>" name="tdk_layak[]" class="form-control number-container" value="<?php echo $value->lp_tdk_layak; ?>" readonly="readonly" style="width:70px;"></td>
                            <td><input id="plasma<?php echo $key; ?>" name="plasma[]" class="form-control field-container"  readonly="readonly" value="<?php echo $value->lp_plasma; ?>" style="width:70px;"></td>
                            <td class="col-sm-1 col-md-2 col-lg-1 col-xs-2"><input id="totalA<?php echo $key; ?>" name="totalA[]" readonly="readonly" class="form-control number-container" value="<?php echo $value->lp_total; ?>"></td> 
                            <td><input id="intiX<?php echo $key; ?>" name="intiX[]" readonly="readonly" class="form-control number-container" value="<?php echo $value->bg_inti; ?>" style="width:140px;"></td>
                            <td><input id="tdk_layakX<?php echo $key; ?>" name="tdk_layakX[]" class="form-control" value="<?php echo $value->bg_tdk_layak; ?>" readonly="readonly" style="width:70px;"></td>
                            <td class="col-sm-1 col-md-2 col-lg-1 col-xs-1"><input id="adm<?php echo $key; ?>" name="adm[]" class="form-control field-container" value="<?php echo $value->bg_admin; ?>" readonly="readonly"></td>
                            <td><input id="totalB<?php echo $key; ?>" name="totalB[]" readonly="readonly" class="form-control number-container" style="width:140px;" value="<?php echo $value->bg_total; ?>"></td>
                            <td><input id="cost<?php echo $key; ?>" name="cost[]" readonly="readonly" class="form-control" value="<?php echo $value->cost; ?>" style="width:140px;"></td>
                            <td class="col-sm-1 col-md-2 col-lg-1 col-xs-1">
                            <select name="plafon[]" id="plafon<?php echo $key; ?>" class="form-control" disabled="disabled">
    <?php 
	if($value->plafon =="1")
		echo '<option value="1">YA</option>';
		else
		echo '<option value="2">Tidak</option>';
	?>
    <option value="2">Tidak</option>
    <option value="1">Ya</option>
  </select>
                            </td>
                            <td class="col-sm-1 col-md-2 col-lg-2 col-xs-1"><input id="ket<?php echo $key; ?>" name="ket[]" class="form-control" value="<?php echo $value->ket; ?>"/></td>
                        </tr>
                        <?php } ?>
                        <?php }else{ ?>
                        <tr index="0">
                            <td height="50">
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
                                        <input class="primary-key form-control" id="no_persil0" name="no_persil[]" readonly="readonly">
                                        <input class="hidden-key last form-control" id="persil_hidden0" name="persil_hidden[]"  style="display:none;">
                                        <span class="input-group-btn">
                                           <button id="btn-persil0" class="btn btn-default btn-modal" type="button" url="<?php echo site_url('landclear/get_persil_detail'); ?>" label="LIST Persil" attr-coloumn="kode_pt" attr-table="no_persil#no_ktp#tanah_prsh#l_vgts_5#tanah_pmilik#total_dibayar#t_vgts_5#t_vgts_4#nama" attr-target="list_persil0" attr-param="kode_jenis=99" attr-required="#kode_pt" attr-hidden="no_ktp#tanah_prsh#l_vgts_5#tanah_pmilik#total_dibayar#t_vgts_5#t_vgts_4">
                                                <i class="fa fa-chevron-down"></i>
                                            </button>
                                        </span>
                                    </div>
                            </td>
                            <td class="col-sm-4 col-md-4 col-lg-2 col-xs-2"><input id="namax0" name="namax[]" class="form-control field-container cursor-point" readonly="readonly" value="-">
                             <input class="last form-control" id="ktp_hiden0" name="ktp_hiden[]"  style="display:none;">
                            </td>
                            <td><input id="inti0" name="inti[]" class="form-control field-container cursor-point" readonly="readonly" value="-" style="width:70px;"></td>
                            <td><input id="tdk_layak0" name="tdk_layak[]" class="form-control" readonly="readonly" value="0" style="width:70px;"></td>
                            <td><input id="plasma0" name="plasma[]" class="form-control field-container"  readonly="readonly" style="width:70px;"></td>
                            <td class="col-sm-1 col-md-2 col-lg-1 col-xs-2"><input id="totalA0" name="totalA[]" readonly="readonly" class="form-control number-container" value="0"></td> 
                            <td><input id="intiX0" name="intiX[]" class="form-control field-container" readonly="readonly" style="width:140px;"></td>
                            <td><input id="tdk_layakX0" name="tdk_layakX[]" class="form-control" readonly="readonly" style="width:70px;"></td>
                            <td class="col-sm-1 col-md-2 col-lg-1 col-xs-1"><input id="adm0" name="adm[]" class="form-control field-container"  readonly="readonly"></td>
                            <td><input id="totalB0" name="totalB[]" readonly="readonly" class="form-control number-container" value="0" style="width:140px;"></td>
                            <td><input id="cost0" name="cost[]" readonly="readonly" class="form-control" value="0" style="width:140px;"></td>
                            <td class="col-sm-1 col-md-2 col-lg-1 col-xs-1">
                            <select name="plafon[]" id="plafon0" class="form-control">
                                <option value="2">Tidak</option>
                                <option value="1" selected>Ya</option>
                            </select>
                            </td>
                            <td class="col-sm-1 col-md-2 col-lg-2 col-xs-1"><input id="ket0" name="ket[]" class="form-control"  /></td>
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
                            <input <?php echo $disabled; ?> class="form-control" id="kode_npk5" name="kode_npk5" placeholder="NPK" value="<?php if(isset($kode_npk5)){ echo $kode_npk5; } ?>">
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
                    <button id='btn-print1' type="button" class="btn btn-primary btn-sm" attr-url="<?php echo site_url("landclear/cetak_dpl"); ?>" attr-coloumn="kode_pt#nomer-id" modul="report#1" style="margin-left:20px;" data-toggle="tooltip" data-placement="top" title="Cetak ke layar">
                        <p class="fa fa-file-text" style="margin:0 0 0px;"></p>
                    </button>
                    <button id="btn-new" type="button" class="btn btn-primary btn-sm" url="<?php echo site_url('landclear/permohonan_dana'); ?>" data-toggle="tooltip" data-placement="top" title="Transaksi baru">
                        <p class="fa fa-pencil" style="margin:0 0 0px;"></p>
                    </button>
                    <button <?php echo $disabled; ?> id="btn-delete" type="button" class="btn btn-danger btn-sm" data-toggle="tooltip" data-placement="top" title="Hapus transaksi" attr-data="#kode_pt,#nomer-id" url="<?php echo site_url('landclear/permohonan_dana'); ?>">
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