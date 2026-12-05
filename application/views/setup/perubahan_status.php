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
$('body').on('click', '#upload', function(e){
    $(".form-submit :input").removeAttr('disabled');
        e.preventDefault();
        var formData = new FormData($(this).parents('form')[0]);
        formData.append("method", 'insert:all');
        var kode_pt =$('#kode_pt').val();
		var fileField =$('#fileFieldx').val();
		//debugger;
        if(kode_pt ==''){
            jAlert('Kode PT Kosong..','Warning');
            return false;
        }else if(fileField ==''){
		jAlert('anda belum upload Berita Acara..','Warning');
            return false;
		}
		else{
            $.ajax({
                url: '<?php echo site_url('setup/proses_perubahan_status'); ?>',
                type: 'POST',
                xhr: function() {
                    var myXhr = $.ajaxSettings.xhr();
                    return myXhr;
                },
                dataType:'json',
                success: function (data) {
                    
                    if(data.output == 'true'){
                       if (typeof complete_transaction !== 'undefined' && $.isFunction(complete_transaction)) {
                          complete_transaction();
						  $('#optModul,#Statusnya option:not(:selected)').prop('disabled',true);
                       }
                        jAlert('Data berhasil diproses','Warning');
                    }else{
                        jAlert('Data gagal diproses','Warning');
                    }
    
                },
                data: formData,
                cache: false,
                contentType: false,
                processData: false
            });
        }
        return false;
});
$(document).ready(function() {
    load_masking();
	$(document).on('change','#optModul',function() {
		var mdul = $('#optModul').val();
			if(mdul == 3)
			{
				$('#Statusnya').html('<option value="2">BATAL</option>');
			}else
			{
				$('#Statusnya').html('<option value="">-- Pilih --</option><option value="1">Buka</option><option value="2">Batal</option><option value="3">Tunda</option>');
			}
		get_attribut(0);
});
	$(document).on('change','#fileField',function(){
			var file = document.forms['cumi']['fileField'].files[0];
				//file.name == "photo.png"
				//file.type == "image/png"
				//file.size == 300821
			var aa = file.name;
			//var a = $('#fileField').val();
			//$(this).val(a);
			
			$('#fileFieldx').val(aa);
		});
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
else if (modal.indexOf('list_jenis') >= 0) {
	
            if (typeof row[0] !== "undefined") {
                var index = modal.replace('list_jenis','');
				var list = new Array();
                $("input[id^='kode_jenis']").each(function() {
                   list.push($(this).val());
                });
				if(jQuery.inArray($.trim(row[0]),list) != -1){
                    jAlert('KODE List SUDAH DIPAKAI!','Warning');
                    return false;
                }
				$('#statx'+index).val($.trim(row[3]));
				var status = row[2];
                if(status =='1')
				{
					var status ='<p style="font-weight:bold; color:#00a900">Open</p>'
				}else if(status =='2')
				{	var status ='<p style="font-weight:bold; color:#dc143c">Cancel</p>'}
				else if(status =='3')
				{	var status ='<p style="font-weight:bold; color:#ff8c00">Hold</p>'}
				var kode_pt = $('#kode_pt').val();
				var no_trx = $.trim(row[0]);
				
				var aa = $('#optModul').val();
					if(aa == 1){ // sales
							var rubah_notrx = no_trx.replace(/\//g,'_');
							var urlx = '<?php echo site_url("sales/cetak_so"); ?>';
							
							$('#kode_jenis'+index).val($.trim(row[0]));
							$('#ket'+index).val($.trim(row[1]));
							$('#stat'+index).html(status);
							var cekidot = '<a href="'+urlx+'/'+kode_pt+'/'+rubah_notrx+'" class="btn btn-primary btn-sm" target="_blank">Views</a>';
							
							var links_dok = 'sales/cetak_so/'+kode_pt+'/'+rubah_notrx;
							$('#lihat'+index).html(cekidot);
							$('#lihatx'+index).val(links_dok);
					}
					if(aa == 2){ // spk dan bahp
							var rubah_notrx = no_trx.replace(/\//g,'_');
							var urlx = '<?php echo site_url("spk/cetak_ppk"); ?>';
							
							$('#kode_jenis'+index).val($.trim(row[0]));
							$('#ket'+index).val($.trim(row[1]));
							$('#stat'+index).html(status);
							var cekidot = '<a href="'+urlx+'/'+kode_pt+'/'+rubah_notrx+'" class="btn btn-primary btn-sm" target="_blank">Views</a>';
							
							var links_dok = 'spk/cetak_ppk/'+kode_pt+'/'+rubah_notrx;
							$('#lihat'+index).html(cekidot);
							$('#lihatx'+index).val(links_dok);
					}
					if(aa == 3){ // accounting
							var rubah_notrx = no_trx.replace(/\//g,'/');
							var urlx = '<?php echo site_url("accounting/cetak_bukti_pengeluaran"); ?>';
							
							$('#kode_jenis'+index).val($.trim(row[0]));
							$('#ket'+index).val($.trim(row[1]));
							var tipe = $('#rpt').val();
							$('#stat'+index).html(status);
							var cekidot = '<a href="'+urlx+'/?input-site-id='+kode_pt+'&nomer-id='+rubah_notrx+'&tipe='+tipe+'" class="btn btn-primary btn-sm" target="_blank">Views</a>';
							
							var links_dok = 'accounting/cetak_bukti_pengeluaran/?input-site-id='+kode_pt+'&nomer-id='+rubah_notrx;
							$('#lihat'+index).html(cekidot);
							$('#lihatx'+index).val(links_dok);
					}		
					if(aa == 4){ // inventory
							var rubah_notrx = no_trx.replace(/\//g,'_');
							var urlx = '<?php echo site_url("inventory/cetak_ppb"); ?>';
							
							$('#kode_jenis'+index).val($.trim(row[0]));
							$('#ket'+index).val($.trim(row[1]));
							$('#stat'+index).html(status);
							var cekidot = '<a href="'+urlx+'/'+kode_pt+'/'+rubah_notrx+'" class="btn btn-primary btn-sm" target="_blank">Views</a>';
				
				var links_dok = 'inventory/cetak_ppb/'+kode_pt+'/'+rubah_notrx;
							$('#lihat'+index).html(cekidot);
							$('#lihatx'+index).val(links_dok);
					}				
                $('#global-modal').modal('hide');
				 $('#optModul,#Statusnya option:not(:selected)').prop('disabled',true);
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
            var url = '<?php echo site_url("setup/get_last_status_noreg"); ?>';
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
                    var full_kode = 'Reg.'+zero.pad(no_akhir)+'/'+kode_pt+'/'+month+'-'+year+'-'+user;
                    $('#nomer-id').val(full_kode);
                    $('#btn-proses').prop('disabled',true);
                }
            });    
        }
    });
//end//
});
function reset_transaction(){

    $('.form-submit :input').not('#btn-proses,#Statusnya,#optModul').removeAttr('disabled');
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
                     +'<td><input id="chk-box'+x+'" type="checkbox"/><div id="flag'+x+'" value="1" class="flag"></div></td>'
                    +'<td>'
                    +'<button id="btn-sync'+x+'" type="button" class="btn btn-sync btn-sm" attr-coloumn="#kode_pt#nomer-id#kode_jenis" attr-data="#head-modul :input">'
                     +'<p id="sync'+x+'" class="fa  fa-rotate-right" style="margin:0 0 0px;"></p>'
 +'<p id="de-sync'+x+'" class="fa fa-refresh" style="margin:0 0 0px;display:none;"></p>'
 +'</button>'
 +'</td>'
 +'<td>'
 +'<div class="input-group custom-search-form">'
 +'<input class="form-control width-280" id="kode_jenis'+x+'" name="kode_jenis[]" readonly="readonly">'
 +'<input class="hidden-key last form-control" id="kode_jenis_hidden'+x+'" name="kode_jenis_hidden[]"  style="display:none;">'
 +'<span class="input-group-btn">'
 +'<button id="btn-jenis'+x+'" class="btn btn-default btn-modal" type="button">'
                                                +'<i class="fa fa-chevron-down"></i>'
                                                +'</button>'
                                                +'</span>'
                                                +'</div>'
                                                +'</td>'
                                                +'<td>'
                                                +'<textarea name="keterangan[]" id="ket'+x+'" style="width:100%;" rows="3" readonly></textarea></td>'
                                                +'<td><div id="stat'+x+'"></div><input type="text" id="statx'+x+'" name="stat[]" style="display:none;" /></td>'
   +'<td><div id="lihat'+x+'"></div>'
+'<input type="text" id="lihatx'+x+'" name="dokumen[]" style="display:none;" /></td>'                       
                            +'</tr>');
    load_masking();
    get_attribut(x);
}

function get_attribut(index){
    var a= $("#optModul").val();
        if(a == 1 ){
            var judulx ='Nomor Sales';
  
    $("#btn-jenis"+index).attr('label','LIST NO Sales');
    $("#btn-jenis"+index).attr('attr-required','#kode_pt,#Statusnya');
    $("#btn-jenis"+index).attr('attr-coloumn','#kode_pt#Statusnya');
    $("#btn-jenis"+index).attr('attr-hidden','keterangan#status');
    $("#btn-jenis"+index).attr('attr-table','no_so#keterangan#statusnya#status');
    $("#btn-jenis"+index).attr('url','<?php echo site_url('setup/get_no_sales'); ?>');
    $("#btn-jenis"+index).attr('attr-target','list_jenis'+index);
            }
        else if(a ==2){
            var judulx ='Nomor PPK';
    $("#btn-jenis"+index).attr('label','LIST NO PPK');
    $("#btn-jenis"+index).attr('attr-required','#kode_pt,#Statusnya');
    $("#btn-jenis"+index).attr('attr-coloumn','#kode_pt#Statusnya');
    $("#btn-jenis"+index).attr('attr-hidden','nama_proyek#status_trx');
    $("#btn-jenis"+index).attr('attr-table','no_ppk#nama_proyek#statusnya#status_trx');
    $("#btn-jenis"+index).attr('url','<?php echo site_url('setup/get_no_ppk'); ?>');
    $("#btn-jenis"+index).attr('attr-target','list_jenis'+index);
        }
        else if(a ==3){
            var judulx ='Nomor Transaksi';
    $("#btn-jenis"+index).attr('label','LIST NO Voucher');
    $("#btn-jenis"+index).attr('attr-required','#kode_pt,#Statusnya,#rpt');
    $("#btn-jenis"+index).attr('attr-coloumn','#kode_pt#Statusnya#rpt');
    $("#btn-jenis"+index).attr('attr-hidden','keterangan#status_trx');
    $("#btn-jenis"+index).attr('attr-table','no_transaksi#keterangan#statusnya#status_trx');
    $("#btn-jenis"+index).attr('url','<?php echo site_url('setup/get_no_vc'); ?>');
    $("#btn-jenis"+index).attr('attr-target','list_jenis'+index);
        }
        else if(a ==4){
            var judulx ='Nomor PPB';
    $("#btn-jenis"+index).attr('label','LIST NO PPB');
    $("#btn-jenis"+index).attr('attr-required','#kode_pt,#Statusnya');
    $("#btn-jenis"+index).attr('attr-coloumn','#kode_pt#Statusnya');
    $("#btn-jenis"+index).attr('attr-hidden','keterangan#status');
    $("#btn-jenis"+index).attr('attr-table','no_ppb#keterangan#statusnya#status');
    $("#btn-jenis"+index).attr('url','<?php echo site_url('setup/get_jenis_status_ppb'); ?>');
    $("#btn-jenis"+index).attr('attr-target','list_jenis'+index);
        }
        $('#judul').html(judulx);
}
</script>
<h1 class="page-header">Perubahan Status</h1>
<div class="panel panel-default">
    <div class="panel-heading header-container">
        <div class="row">
            <div class="col-sm-12 col-md-12 col-lg-12 col-xs-12">
                <div class="form-inline">
                    <center>
                        <label style="font-size:24px;" class="header-label">
                        <h2 id="h_label3">Proses Buka, Batal  dan Tunda Transaksi</h2></label>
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
        <form role="form" method="POST" action="<?php echo site_url('setup/proses_perubahan_status'); ?>" class="form-submit" name="cumi" sync="sync" enctype="multipart/form-data">
        <!--##-->
        <div id="top-modul">
            <input id="modul" value="trans" style="display:none;"/>
            <input id="h_flag" value="<?php if(isset($h_flag)){ echo $h_flag; }else{ echo '1'; }?>" style="display:none;"/>
            <input id="method" name="method" value="insert:all" style="display:none;"/>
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
                        <div class="col-sm-10 col-md-9 col-lg-6 col-xs-8">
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
                                <label>Tanggal</label>
                                <input <?php echo $disabled; ?> id="input-date" name="input-date" class="form-control datetime" value="<?php if(isset($tglx)){ echo $tglx; }else{ echo date('d/m/Y'); }?>"/>
                            </div>
                        </div>
                    </div>
                </div>
                <!--MIDDLE COL-->
                
                <div class="col-sm-12 col-md-12 col-lg-12 col-xs-12">
                <div class="row">&nbsp;</div>
                <div class="col-lg-3">
                       <label>Upload SK</label>
                   
                       <input type="file" name="upload_sk" id="fileField" <?php echo $disabled; ?> />
                      
          <input type="text" name="upload_sk" id="fileFieldx" value="<?php if(isset($upload_sk)){ echo $upload_sk; } ?>" readonly="readonly" class="form-control" style="margin-top:-30px; margin-left: 220px;"/>             
                       </div>
                       <div class="row">&nbsp;</div>
                       <div class="row">&nbsp;</div>
                <!-- jenis Modul -->
                <div class="col-lg-2 col-md-4">
                        <div class="form-group">
                            <div class="panel panel-default">
                            <div class="panel-heading">
                             <strong>   Modul </strong>
                            </div>
                            <div class="panel-body">
                                <div class="form-group">
                                <input type="hidden" name="rpt" id="rpt" value="1" />
 <select name="optionModul" id="optModul" class="form-control" <?php echo $disabled; ?>>
 
 <option value="">-- Pilih --</option>
 <?php
 $select ="";
	foreach($list_modul as $row):
	if(isset($optmodul) && $optmodul == $row->no_urut){
		$select ="selected";
	}	
 ?>
   <option value="<?php echo $row->no_urut; ?>" <?php echo $select; ?>><?php echo $row->nama_modul; ?></option>
   <?php   $select =""; endforeach; ?>
                            </select>                                </div>
                            </div>
                        </div>                           
                        </div>
                  </div>
                <!-- end jenis modul -->
                <div class="col-lg-2 col-md-4">
                        <div class="form-group">
                            <div class="panel panel-default">
                            <div class="panel-heading">
                             <strong>   Status </strong>
                            </div>
                            <div class="panel-body">
                                <div class="form-group">
 <select name="optionStatus" id="Statusnya" class="form-control" <?php echo $disabled; ?>>
 
 <option value="">-- Pilih --</option>
 <?php
 $select1 ="";
 $select2 ="";
 $select3 ="";
 	if($optionStatus =='1'){
		$select1 ="selected";
	}else if($optionStatus =='2'){
		$select2 ="selected";
	}else if($optionStatus =='3'){
		$select3 ="selected";
	}
 ?>
                              <option value="1" <?php echo $select1; ?>>Buka</option>
                                <option value="2" <?php echo $select2; ?>>Batal</option>
                                <option value="3" <?php echo $select3; ?>>Tunda</option>
                            </select>                                </div>
                            </div>
                        </div>                           
                        </div>
                  </div>
                  <div class="col-lg-5"><label>Keterangan</label>
                       <textarea <?php echo $disabled; ?> name="keter" id="keter0" style="width:100%;" rows="3"><?php if(isset($keter)){ echo $keter; } ?></textarea> 
                       </div>
                       
                       
                    <div class="separator">&nbsp;</div>
                    <div class="separator">&nbsp;</div>
                    
                    <div class="separator">&nbsp;</div>
                </div>
            </div>

        </div>
        <div class="row">&nbsp;</div>
        <div class="col-sm-12 col-md-12 col-lg-12 col-xs-12" style="margin-top:20px;">
                <div class="row" id="table-row">
                    <table id="table-fixed" class="table table-bordered table-hover" style="margin-bottom:-5px; width:900px;">
                        <thead>
                            <tr>
                                <th width="24" style="width:10px;">
                                    <input type="checkbox" id="check-all" <?php echo $disabled; ?>/>
                                </th>
                                <th width="32"></th>
                                <th width="144"><center>
                                <div id="judul"></div>
                                </center></th>
                                <th width="604">Keterangan</th>
                                <th width="72">Status</th>
                                <th width="72">Dokumen</th>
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
                                        <input class="form-control width-280 primary-key" id="kode_jenis<?php echo $key; ?>" name="kode_jenis[]" readonly="readonly" value="<?php echo $value->no_trx; ?>">
                                        <input class="hidden-key last form-control" id="kode_jenis_hidden<?php echo $key; ?>" name="kode_jenis_hidden[]"  style="display:none;" value="<?php echo $value->no_trx; ?>">
                                        
                                        <span class="input-group-btn">
                                            <button <?php echo $disabled; ?> id="btn-jenis0" class="btn btn-default btn-modal" type="button">
                                                <i class="fa fa-chevron-down"></i>
                                            </button>
                                        </span>
                                    </div>
                                </td>
                                <td>
                                    <textarea name="keterangan[]" id="ket<?php echo $key; ?>" style="width:100%;" rows="3" readonly><?php echo $value->keterangan; ?></textarea>
                                </td>
<?php
	if($value->status =='1'){
		$stat ="<p style='font-weight:bold; color:#00a900;'>Open</p>";
	}else if($value->status =='2'){
		$stat ="<p style='font-weight:bold; color:#dc143c;'>Close";
	}else{
		$stat ="<p style='font-weight:bold; color:#ff8c00;'>Hold";
							   }
?>
                                <td><?php echo $stat; ?>
                                <input type="text" id="statx<?php echo $key; ?>" name="stat[]" value="<?php echo $value->status; ?>" style="display:none;" /></td>
                                <td><?php echo "<a href='".site_url($value->url_dokumen)."' class='btn btn-primary btn-sm' target='_blank'>Views</a>";?>
                                <input type="text" id="lihatx0" name="dokumen[]" style="display:none;" value="<?php echo $value->url_dokumen;?>" />
                                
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
                                        <input class="form-control width-280 primary-key" id="kode_jenis0" name="kode_jenis[]" readonly="readonly">
  <input class="hidden-key last form-control" id="kode_jenis_hidden0" name="kode_jenis_hidden[]" readonly="readonly" style="display:none;">         
                                        <span class="input-group-btn">
                                            <button id="btn-jenis0" class="btn btn-default btn-modal" type="button">
                                                <i class="fa fa-chevron-down"></i>
                                            </button>
                                        </span>
                                    </div>
                                </td>
                                <td>
                                <textarea name="keterangan[]" id="ket0" style="width:100%;" rows="3" readonly></textarea></td>
                                <td><div id="stat0"></div>
                               <input type="text" id="statx0" name="stat[]" style="display:none;" />
                                </td>
                                <td><div id="lihat0"></div>
<input type="text" id="lihatx0" name="dokumen[]" style="display:none;" />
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
                        <label>Dibuat,</label>
                        <div class="input-group custom-search-form">
                            <input readonly class="form-control" id="kode_npk2" name="kode_npk2" placeholder="NPK" value="<?php echo (isset($npk_pembuat) ? $npk_pembuat : $this->session->userdata['logged_in']['npk']) ?>">
                            <span class="input-group-btn">
                                <button disabled id="btn-npk5" class="btn btn-default btn-modal" type="button" url="<?php echo site_url('payroll/get_biodata_short'); ?>" label="LIST NPK" attr-required="#kode_pt" attr-coloumn="kode_pt#" attr-table="no_npk#nama" attr-target="list_npk5" attr-param="util_auth=1">
                                    <i class="fa fa-chevron-down"></i>
                                </button>
                            </span>
                        </div>
                        <div class="form-group">
                            <label>&nbsp;</label>
                            <input class="form-control" id="nama_npk5" name="nama_npk5" value="<?php echo (isset($nama_pembuat) ? $nama_pembuat : $this->session->userdata['logged_in']['nama']) ?>" placeholder="Nama" readonly="readonly">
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
                    <button id='btn-print1' type="button" class="btn btn-primary btn-sm" attr-url="<?php echo site_url("setup/cetak_status"); ?>" attr-coloumn="kode_pt#nomer-id#Statusnya" modul="report#1" style="margin-left:20px;" data-toggle="tooltip" data-placement="top" title="Cetak">
                        <p class="fa fa-file-text" style="margin:0 0 0px;"></p>
                    </button>
                    <button id="btn-new" type="button" class="btn btn-primary btn-sm" url="<?php echo site_url('setup/perubahan_status'); ?>" data-toggle="tooltip" data-placement="top" title="Transaksi baru">
                        <p class="fa fa-pencil" style="margin:0 0 0px;"></p>
                    </button>
                   <button <?php echo $disabled; ?> id="btn-delete" type="button" class="btn btn-danger btn-sm" data-toggle="tooltip" data-placement="top" title="Hapus transaksi" attr-data="#kode_pt,#nomer-id" url="<?php echo site_url('inventory/cancel_ppb'); ?>">
                        <p class="fa fa-trash-o" style="margin:0 0 0px;"></p>
                    </button> 
                    <button <?php echo $disabled; ?> id="upload" toogle="disable" type="button" class="btn btn-primary btn-sm" data-toggle="tooltip" data-placement="top" title="Simpan Semua" attr-coloumn="kode_pt">
                        <p class="fa fa-save" style="margin:0 0 0px;"></p>
                    </button>
                </div>
                <div class="col-sm-3 col-md-4 col-lg-3 col-xs-3">
                    <button <?php echo $disabled; ?> id="btn-hapus" role="long" type="button" class="btn btn-danger btn-sm" style="background-color:#dd4b39;" attr-coloumn="kode_pt" attr-data="#kode_pt,#nomer-id,#kode_jenis">Hapus Detail </button>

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