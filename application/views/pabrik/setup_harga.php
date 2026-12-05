<?php
$headDisabled="";
if (isset($countDetail) > 0){
    $headDisabled="disabled";
}
$disab ="";
if(isset($flag) && $flag =='1'){
    $disab ="disabled";
}else if(isset($flag) && $flag =='2'){
    $disab ="disabled";
}
$buttonDisabled="";
if (isset($flag) && $flag == '2'){
    $buttonDisabled="disabled";
}
?>
<script src="<?php echo base_url();?>js/main/global_modal.js"></script>
<script src="<?php echo base_url();?>js/main/global_component.js"></script>
<script src="<?php echo base_url();?>js/main/global_proses.js"></script>
<script>
$(document).ready(function() {
    load_masking();
});
$('body').on('click', '#upload', function(e){
    $(".form-submit :input").removeAttr('disabled');
        e.preventDefault();
        var formData = new FormData($(this).parents('form')[0]);
        formData.append("method", 'insert:all');
        var kode_pt =$('#kode_pt').val();
        if(kode_pt ==''){
            jAlert('Kode PT Kosong..','Warning');
            return false;
        }else{
            $.ajax({
                url: '<?php echo site_url('pabrik/proses_harga'); ?>',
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
//upload harga ke pabrik...
$(document).on('click', '#upil' ,function() {
	    var kode_pt =$('#kode_pt').val();
        if(kode_pt ==''){
            jAlert('Kode PT tidak boleh Kosong..','Warning');
            return false;
        }else
		{ 
			$.ajax({
				url: '<?php echo site_url('tool/upload_harga'); ?>',
			});
		jAlert('Data berhasil di Upload..','Warning');
		 }
});
// end upload harga ke pabrik
        $(document).on('click', '#global-sel-id tr' ,function() {
        var row = $(this).find('td').map(function() {
           return $(this).text();
        }).get();
        var modal = $('#global-sel-id').attr('modal');
        
        if (modal == 'site_list') {
            if (typeof row[3] !== "undefined") {
                $('#kode_pt').val($.trim(row[0]));
                get_site_name('<?php echo site_url("accounting/get_accounting_pt_name"); ?>',$.trim(row[0]),$.trim(row[1]));
                $('#global-modal').modal('hide');
                load_data();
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


function add_row(){
    var len = $('#tbl-input-setup tr:last').closest('tr').attr('index');
    var i = parseInt(len) + 1;
    var jum = parseInt(i)+1;
    var data = ['','0','','','','','','','',''];
    append_table(i,data);
    load_masking();
    $('#jml').html('Jumlah Baris :'+jum);
}

function remove_row(){
   $('input[id^="chk-box"]:checked').closest('tr').next('tr').remove();
    $('input[id^="chk-box"]:checked').closest('tr').remove();
    if ($('input[id^="chk-box"]').closest('table tr').length == 0) {
        reset_data();
    };

    var len = $('#table-body tr').length;
    var jum = parseInt(len/2);
    $('#jml').html('Jumlah Baris :'+jum);
}

function reset_data(){
    $('#tbl-input-setup').html("");
    var data = ['','0','','','','','','','',''];
	$('#flag').val('1');
    append_table(0,data);
    load_masking();

    $('#jml').html('Jumlah Baris :'+1);
}

function load_data(){
    var kode_pt = $('#kode_pt').val();
    var lokasi = $('#Lokasi').val();

    var url = '<?php echo site_url("pabrik/get_harga"); ?>';
    var param = $.param({ 'kode_pt' : kode_pt, 'Lokasi' : lokasi});
    $.ajax({ // ajax call starts
        type: 'POST',
        url: url, // JQuery loads serverside.php
        dataType: 'json', // Choosing a JSON datatype
        data: param,
        success: function(data) // Variable data contains the data we get from serverside
        { 
            var dor     =   new Array;
            var n = data.data.length;
            $('#tbl-input-setup').html("");
            if (n != 0) {
                $.each(data.data, function(i,row){
                    var _data = [$.trim(row.tgl),
                                    $.trim(row.harga),
                                    $.trim(row.nama_file),
									$.trim(row.flag),
									$.trim(row.kode_npk1),
									$.trim(row.kode_npk2),
									$.trim(row.nama_npk1),
									$.trim(row.nama_npk2),
									$.trim(row.is_approved),
									];
                    append_table(i,_data);
                    update_lock('#btn-sync'+i,row.flag);
                    next_lock('#btn-sync'+i,row.flag);
                    load_masking();
                    complete_transaction()
                });
                $('#jml').html('Jumlah Baris :'+n);
            }else{
                jAlert('Data Kosong!','Warning');
                reset_data();
            }
        }
    });
}

$(document).on('change','input[id^="fileField"]',function() {
    var filename = $(this).val().replace(/C:\\fakepath\\/i, '');
    //alert(filename);
    var index = $(this).closest("tr").attr('index');
    $("#fileField_hiden"+index).val(filename);
});

$(document).on('change','#Lokasi',function() {
	var kode_pt = $('#kode_pt').val();
		if(kode_pt != '')
		{ load_data(); }
});

function append_table(index,data){
    var kode = 'kode'+index;
    var chk_id = 'chk-box'+index;
    var sync_id = "btn-sync"+index;
    var icon1 = "sync"+index;
    var icon2 = "de-sync"+index;
    if(data[8]=='t')
	{
		var status ='<p style="font-weight:bold; color:blue;">sudah di approve</p>';
	}else if(data[8]=='')
		{var status ='-'}
	else {var status ='<p style="font-weight:bold; color:red;">belum di approve</p>';}
     if(data[2] == '')
     {
        var download = '';
     }else{var download = '<a href="<?php  echo base_url(); ?>file/'+data[2]+'">Download</a>';}
    $('#tbl-input-setup').append('<tr index="'+index+'">'
                    +'<td><input id="'+chk_id+'" type="checkbox"/></td>'
					+'<td><button id="'+sync_id+'" type="button" class="btn btn-sync btn-sm" attr-coloumn="kode_pt" attr-data="#kode_pt" is-double="yes" is-lock="yes">'
                  +'<p id="sync0" class="fa fa-rotate-right" style="margin:0 0 0px;"></p>'
           	   +'<p id="de-sync0" class="fa fa-refresh" style="margin:0 0 0px;display:none;" ></p>'
                 +'</button></td>'
                    +'<td><input id="input-date'+index+'" name="input-date[]" class="form-control datetime primary-key" style="width:125px;" value="'+data[0]+'"/>'
					+'<input id="input-date-hiden'+index+'" name="input-date-hiden[]" class="hidden-key form-control datetime" style="width:125px; display:none" value="'+data[0]+'"/></td>'
                    +'<td><input id="harga'+index+'" name="harga[]" value="'+data[1]+'" class="form-control" style="width:120px;">'
					+'<input id="harga_hiden'+index+'" name="harga_hiden[]" value="'+data[1]+'" class="form-control" style="width:120px; display:none"></td>'
                    
                    +'<td style="width:100px;">'+download+'</td>'
                    +'<td><input name="upload_sk_hiden[]" type="text" value="'+data[2]+'" id="fileField_hiden'+index+'" />'
                    +'<input type="file" name="upload_sk[]" id="fileField'+index+'" /></td>'
		+'<td><div class="col-sm-2 col-md-4 col-lg-6 col-xs-3">'
		+'<div class="form-group">'
        +'<label>Disetujui,</label><div class="input-group custom-search-form">'
          +'<input <?php echo $buttonDisabled; ?> class="form-control" id="kode_npksatu'+index+'" name="kode_npk1[]" placeholder="NPK" value="'+data[4]+'">'
       +'<span class="input-group-btn"><button <?php echo $buttonDisabled; ?> id="btn-npksatu'+index+'" class="btn btn-default btn-modal" type="button" url="<?php echo site_url('payroll/get_biodata_short'); ?>" label="LIST NPK" attr-required="#kode_pt" attr-coloumn="kode_pt#" attr-table="no_npk#nama" attr-target="list_npksatu'+index+'" attr-param="util_auth=1">'
        +'<i class="fa fa-chevron-down"></i></button></span></div>'
         +'<div class="form-group"><label>&nbsp;</label><input class="form-control" id="nama_npksatu'+index+'" name="nama_npk1[]" value="'+data[6]+'" placeholder="Nama" readonly="readonly"></div></div></div>'
       +'<div class="col-sm-2 col-md-4 col-lg-6 col-xs-3"><div class="form-group">'
        +'<label>Disetujui,</label>'
       +'<div class="input-group custom-search-form"><input <?php echo $buttonDisabled; ?> class="form-control" id="kode_npkdua'+index+'" name="kode_npk2[]" placeholder="NPK" value="'+data[5]+'">'
      +'<span class="input-group-btn"><button <?php echo $buttonDisabled; ?> id="btn-npkdua'+index+'" class="btn btn-default btn-modal" type="button" url="<?php echo site_url('payroll/get_biodata_short'); ?>" label="LIST NPK" attr-required="#kode_pt" attr-coloumn="kode_pt#" attr-table="no_npk#nama" attr-target="list_npkdua'+index+'" attr-param="util_auth=1">'
        +'<i class="fa fa-chevron-down"></i></button></span></div><div class="form-group">'
       +'<label>&nbsp;</label><input class="form-control" id="nama_npkdua'+index+'" name="nama_npk2[]" value="'+data[7]+'" placeholder="Nama" readonly="readonly"></div></div></div></td>'
	   
                +'<td>'+status+'</td>'
                +'</tr>');
}
function load_masking(){
        $('input[id^="harga"]').autoNumeric('init', {aSep: '.', aDec: ','});    
}
function complete_transaction(){
    $('.form-submit :input').not('button[id^="btn-batal"],button[id^="upil"],button[id^="btn-print"],button[id^="upload"],button[id^="btn-add-row"], :checkbox').attr('disabled','disabled');
    $("input[id^='input-date']").each(function(){
        var id = $(this).attr('id');
        update_lock('#'+id,2);
		next_lock('#'+id,2);
    });
    $(".primary-key").each(function(){
        var value = $(this).val();
        $(this).next().val(value);
    });
}
function reset_transaction(){
    $('.form-submit :input').not('#btn-proses,#Lokasi').removeAttr('disabled');
   
    $('#blok-key').hide();
    $("button[id^='btn-sync']").each(function(){
        var id = $(this).attr('id');
        update_notlock('#'+id,1);
		update_lock('#'+id,1);
        next_lock('#'+id,1);
    });
}
</script>
<h1 class="page-header">Setup Harga</h1>
<h5><a href="<?php echo site_url('pabrik');?>">Pabrik</a> /Setup Harga</h5>
<div class="panel panel-default">
    <div class="panel-heading header-container">
        <div class="row">
            <div class="col-sm-12 col-md-12 col-lg-12 col-xs-12">
                <div class="form-inline">
                    <center>
                        <label style="font-size:24px;" class="header-label">Setup Harga</label>
                    </center>
                </div>
            </div>
        </div>
    </div>
    <div class="panel-body">
        <div class="backdrop"></div><div class="modals"><img src="<?php echo base_url();?>/img/loading.gif" alt="" title="" /></div>
        <form action="<?php echo site_url('pabrik/proses_harga'); ?>" method="POST" enctype="multipart/form-data" name="" class="form-submit" role="form" sync="sync">
        <div class="col-lg-3 col-md-4">
                        <div class="form-group">
                            <div class="panel panel-default">
                            <div class="panel-heading">
                             <strong>   Lokasi </strong>
                            </div>
                            <div class="panel-body">
                                <div class="form-group">
 <select name="optionLokasi" id="Lokasi" class="form-control">
 
 <option value="0">-- Pilih --</option>
                              <option value="1">External</option>
                                <option value="2">Internal</option>
                            </select>                                </div>
                            </div>
                        </div>                           
                        </div>
                        </div>
            <div class="row-fluid">
                <!--##-->
                <div id="top-modul">
                    <input id="modul" value="setup" style="display:none;"/>
                    <input id="h_flag" value="1" style="display:none;"/>
                    <input id="method" name="method" value="insert:all" style="display:none;"/>
                    <input id="u_delete" style="display:none;" value="<?php echo site_url("pabrik/setup_libur"); ?>">
                     <input id="month" style="display:none;" value="<?php echo date("m"); ?>">
                    <input id="year" style="display:none;" value="<?php echo  date("Y"); ?>">
                </div>
                <div id="head-modul">
                    <!--MID COL-->
                    <div class="col-sm-12 col-md-12 col-lg-12 col-xs-12">
                     <div class="row">
                        <div class="col-sm-5 col-md-5 col-lg-2 col-xs-3">
                            <div class="form-group">
                                    <label>PT/SITE</label>
                                    <div class="input-group custom-search-form">
                                        <input class="form-control" id="kode_pt" name="kode_pt" value="<?php if(isset($kode_pt)){ echo $kode_pt; } ?>" readonly="readonly">
                                        <input class="n_need" id="no_lokasi" style="display:none;">
                                        <input class="n_need" id="max_value" value="0" style="display:none;">
                                        <span class="input-group-btn">
                                            <button <?php echo $buttonDisabled; ?> id="btn-pt" class="btn btn-default btn-modal" type="button" url="<?php echo site_url('accounting/list_site'); ?>" label="PT/SITE" attr-option="1" attr-table="kode_pt#no_lokasi#area#nama_pt#option_level" attr-hidden="no_lokasi#option_level" attr-target="site_list">
                                                <i class="fa fa-chevron-down"></i>
                                            </button>
                                        </span>
                                    </div>
                                </div>
                        </div>
                        <div class="col-sm-10 col-md-9 col-lg-6">
                            <label>&nbsp;</label>
                                <div class="form-group">
                                    <input class="form-control n_need" readonly="readonly" id="nama_pt" value="<?php if(isset($site['nama_pt'])){ echo $site['nama_pt']; } ?>">
                                </div>                        </div>
                    </div>  
                        
                    </div>
                    <!--end-->
                </div>
            </div>
            <div class="row">&nbsp;</div>
            <div class="col-sm-12 col-md-12 col-lg-12 col-xs-12" style="margin-top:20px;margin-left:15px;">
                <div class="row" id="table-row">
                    <table class="table table-bordered table-hover"  style="margin-bottom:-5px; width:1100px;">
                        <thead>
                            <tr>
                                <th width="20">
                                    <input type="checkbox" id="check-all"/>
                                </th>
                                <th width="22" align="center">&nbsp;</th>
                                <th width="165" align="center">Tgl berlaku</th>
                                <th width="120">Harga</th>
                                <th width="79">Download</th>
                                <th width="218">Upload SK</th>
                                <th width="349">Approve</th>
                                <th width="91">Status</th>
                            </tr>
                        </thead>
                        <tbody id="tbl-input-setup">
                            <tr index="0">
                                <td><input id="chk-box0" type="checkbox"/></td>
                                <td><button id="btn-sync0" type="button" class="btn btn-sync btn-sm" attr-coloumn="kode_pt" attr-data="#kode_pt" is-double="yes" is-lock="yes">
                                        <p id="sync0" class="fa  fa-rotate-right" style="margin:0 0 0px;"></p>
                                        <p id="de-sync0" class="fa  fa-refresh" style="margin:0 0 0px;display:none;" ></p>
                                    </button></td>
                                <td><input id="input-date0" name="input-date[]" class="form-control datetime primary-key" style="width:120px;" value="<?php if(isset($tanggal)){ echo $tanggal; }else{ echo date('d/m/Y'); }?>"/></td>
                                <td><input id="harga0" name="harga[]" value="0" class="form-control" style="width:120px;"></td>
                                <td width="79">&nbsp;</td>
                                <td>
                                <input type="file" name="upload_sk[]" id="fileField0" /></td>
                                <td><div class="col-sm-2 col-md-4 col-lg-6 col-xs-3">
                  <div class="form-group">
                        <label>Disetujui,</label>
                        <div class="input-group custom-search-form">
                          <input <?php echo $buttonDisabled; ?> class="form-control" id="kode_npksatu0" name="kode_npk1[]" placeholder="NPK" value="<?php if(isset($kode_npk1)){ echo $kode_npk1; } ?>">
                            <span class="input-group-btn">
    <button <?php echo $buttonDisabled; ?> id="btn-npksatu0" class="btn btn-default btn-modal" type="button" url="<?php echo site_url('payroll/get_biodata_short'); ?>" label="LIST NPK" attr-required="#kode_pt" attr-coloumn="kode_pt#" attr-table="no_npk#nama" attr-target="list_npksatu0" attr-param="util_auth=1">
                                    <i class="fa fa-chevron-down"></i>
                                </button>
                            </span>
                        </div>
                        <div class="form-group">
                            <label>&nbsp;</label>
                            <input class="form-control" id="nama_npksatu0" name="nama_npk1[]" value="<?php if(isset($nama_npk1)){ echo $nama_npk1; }?>" placeholder="Nama" readonly="readonly">
                        </div>
                </div>
              </div>
              <div class="col-sm-2 col-md-4 col-lg-6 col-xs-3">
                  <div class="form-group">
                        <label>Disetujui,</label>
                        <div class="input-group custom-search-form">
                          <input <?php echo $buttonDisabled; ?> class="form-control" id="kode_npkdua0" name="kode_npk2[]" placeholder="NPK" value="<?php if(isset($kode_npk2)){ echo $kode_npk2; } ?>">
                            <span class="input-group-btn">
    <button <?php echo $buttonDisabled; ?> id="btn-npkdua0" class="btn btn-default btn-modal" type="button" url="<?php echo site_url('payroll/get_biodata_short'); ?>" label="LIST NPK" attr-required="#kode_pt" attr-coloumn="kode_pt#" attr-table="no_npk#nama" attr-target="list_npkdua0" attr-param="util_auth=1">
                                    <i class="fa fa-chevron-down"></i>
                                </button>
                            </span>
                        </div>
                        <div class="form-group">
                            <label>&nbsp;</label>
                            <input class="form-control" id="nama_npkdua0" name="nama_npk2[]" value="<?php if(isset($nama_npk2)){ echo $nama_npk2; }?>" placeholder="Nama" readonly="readonly">
                        </div>
                </div>
              </div></td>
                                <td></td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
            <div class="row">&nbsp;</div>
            <div class="row">&nbsp;</div>
            <div class="row">
                <div class="col-sm-7 col-md-5 col-lg-7 col-xs-7" style="margin-right:35px;">
                    <div class="form-group">
                        <label>&nbsp;</label>
                        <p id="jml">Jumlah Baris : 1</p>
                    </div>
                </div>
            </div>
            <div class="row">&nbsp;</div>
            
          <div class="row">&nbsp;</div>
<div class="row button-container">
                <div class="col-sm-9 col-md-8 col-lg-7 col-xs-7">
                  <button id="btn-add-row" type="button" class="btn btn-primary btn-sm" data-toggle="tooltip" data-placement="top" title="Tambah Baris" style="margin-right:20px;">
                        <p class="fa fa-plus" style="margin:0 0 0px;"></p>
                    </button>
                    
                    
                    <button id='btn-print1' type="button" class="btn btn-primary btn-sm" attr-url="<?php echo site_url("pabrik/cetak_harga"); ?>" attr-coloumn="kode_pt#Lokasi" modul="report#1" style="margin-left:20px;" data-toggle="tooltip" data-placement="top" title="Cetak Setup Harga">
                        <p class="fa fa-file-text" style="margin:0 0 0px;"></p>
                    </button>
                    <button <?php echo $buttonDisabled; ?> id="upload" type="button" class="btn btn-primary btn-sm" title="Simpan Semua">
                        <p class="fa fa-save" style="margin:0 0 0px;"></p>
                    </button>
                     
                </div>
                <div class="col-sm-3 col-md-4 col-lg-4 col-xs-4">
                <button id="upil" role="long" type="button" class="btn btn-danger btn-sm" style="background-color:#093;">Upload Ke Pabrik</button>
                    <button id="btn-hapus" role="long" type="button" class="btn btn-danger btn-sm" style="background-color:#dd4b39;" attr-coloumn="kode_pt" attr-data="#kode_pt,#Lokasi">Hapus Detail </button>
                    <button id="btn-batal" role="long" type="button" class="btn btn-warning btn-sm" style="background-color:#C26304;" attr-coloumn="kode_pt" 
                    attr-data="#Lokasi,#kode_pt">Batal Simpan</button>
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
                <h4 class="modal-title" id="global-modal-label"></h4>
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