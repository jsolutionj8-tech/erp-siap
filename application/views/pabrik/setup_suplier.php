<?php
$buttonDisabled="";
if (isset($flag) && $flag == '2'){
    $buttonDisabled="disabled";
}
?>
<script src="<?php echo base_url();?>js/main/global_modal.js"></script>
<script src="<?php echo base_url();?>js/main/global_component.js"></script>
<script src="<?php echo base_url();?>js/main/global_proses.js"></script>
<script>
// tooltip demo
$(document).ready(function() {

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
//end//
});

function load_data(){
    var kode_pt = $('#kode_pt').val();
    var url = '<?php echo site_url("pabrik/get_supplier"); ?>';
    var param = $.param({ 'kode_pt' : kode_pt, 'tipe' : '1' });
    $.ajax({ // ajax call starts
        type: 'POST',
        url: url, // JQuery loads serverside.php
        dataType: 'json', // Choosing a JSON datatype
        data: param,
        success: function(data) // Variable data contains the data we get from serverside
        { 
            var dor     =   new Array;
            var n = data.data.length;
            if (n != 0) {
                $('#table-body').html("");
                $.each(data.data, function(i,row){
                    var _data = [$.trim(row.kode_suplier), //0
                                    $.trim(row.nama_suplier),//1
                                    $.trim(row.alamat_1),//2
                                    $.trim(row.telpon),//3
                                    $.trim(row.alm_byr1),//4
                                    $.trim(row.no_rek),//5
                                    $.trim(row.up),//6
                                    $.trim(row.alamat_2),//7
                                    $.trim(row.nomor_npwp),//8
                                    $.trim(row.alm_byr2),//9
                                    $.trim(row.alm_byr3),//10
                                    $.trim(row.nama_rek),//11
                                    $.trim(row.flag),//12
									$.trim(row.sumber),//13
									$.trim(row.kelasnya),//14
									$.trim(row.max_dura),//15
                                    $.trim(row.subsidi),//16
									$.trim(row.ptkp),//17
									$.trim(row.kelas),//18
									$.trim(row.kode_npk1),//19
									$.trim(row.kode_npk2),//20
									$.trim(row.nama_npk1),//21
									$.trim(row.nama_npk2),//22
									$.trim(row.is_approved)//23
									];
									
									
                    append_table(i,_data);
					
                    update_lock('#btn-sync'+i,row.flag);
                    next_lock('#btn-sync'+i,row.flag);
					
                });
                $('#jml').html('Jumlah Baris :'+n);
            }else{
                jAlert('Data Kosong!','Warning');
                reset_data();
            }
        }
    });
}
// kelas suplier
        $(document).on('change','select[id^="kelas"]',function() {
      	
        var kelas = $(this).val();
        var url = '<?php echo site_url("pabrik/get_kelas_suplier"); ?>';
        var data = 'kelas='+ kelas;
		var index = $(this).closest("tr").attr('index');
		debugger;
        //var id = $(this).attr('id');
        $.ajax({ // ajax call starts
            type : 'POST',
            url: url, // JQuery loads serverside.php
            dataType: 'json', // Choosing a JSON datatype
            data: data,
            success: function(out) // Variable data contains the data we get from serverside
            {   var n = out.data.length;
                if (n != 0) {
                    
                    var dura  = out.data[0].max_dura;
                    $('#dura'+index).val(dura).change();
                }
            }
        });   
        });
   //end kelas
function add_row(){
    var len = $('#table-body tr:last').closest('tr').prev().attr('index');
    var i = parseInt(len) + 1;
    var jum = parseInt(i)+1;

    var get_kode = $('#table-body>tr:last').prev('tr').find('td:nth-child(3)').children().val();
    var kode = get_kode.split('.');
    var kode_depan = parseInt(kode[0])+1;
    var zero = new Padder(5);
    var full_kode = zero.pad(kode_depan)+'.'+kode[1];

    var data = [full_kode,'','','','','','','','','','','','1','','--Pilih--','','0','','','','','','','f'];
    append_table(i,data);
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
    var kode = '00001.1';
    $('#flag').val('1');
    $('#table-body').html('');
    var _data = [kode,'','','','','','','','','','','','1','','--Pilih--','','0','','','','','','','f'];
    append_table('0',_data);
    $('#jml').html('Jumlah Baris :'+1);
}

function append_table(index,data){
    var chk_id = 'chk-box'+index;
    var sync_id = "btn-sync"+index;
    var icon1 = "sync"+index;
    var icon2 = "de-sync"+index;

    var kode_id = 'input-kode-id'+index;
    var kode_id_hidden = 'input-kode-hidden'+index;
    var nama_id = 'input-name-id'+index;
    var alamat1_id = 'input-alamat1-id'+index;
    var alamat2_id = 'input-alamat2-id'+index;
    var telpon_id =  'input-telpon-id'+index;
    var up_id = 'input-up-id'+index;
    var npwp_id = 'input-npwp-id'+index;
    var bayar1_id = 'input-bayar1-id'+index;
    var bayar2_id = 'input-bayar2-id'+index;

    var no_rek = 'input-norek-id'+index;
    var nama_rek = 'input-namarek-id'+index;
    var flag_id = 'flag'+index;
	var sumber = 'sumber'+index;
	var trgt_rendeman = 'trgt_rendeman'+index;
    var subsidix = 'subsidi'+index;
	var kelas = 'kelas'+index;
	var ptkp = 'ptkp'+index;
	var dura = 'dura'+index;
    var checked1 ="";
    var checked2 ="";
    if (data[13] == '1'){
        checked1 = "selected";
        checked2 = "";           
    }else if (data[13] == '2'){
        checked1 = "";
        checked2 = "selected";    
    }
	var checkd_ptkp1 ="";
	var checkd_ptkp2 ="";
	if (data[17] == 't'){
        checkd_ptkp1 = "selected";
        checkd_ptkp2 = "";           
    }else if (data[17] == 'f'){
        checkd_ptkp1 = "";
        checkd_ptkp2 = "selected";    
    }
	
	if(data[23]=='t')
	{
		var status ='<p style="font-weight:bold; color:blue;">sudah di approve</p>';
	}else if(data[23]=='')
		{var status ='-'}
	else {var status ='<p style="font-weight:bold; color:red;">belum di approve</p>';}
	
    $('#table-body').append('<tr index="'+index+'">'
            +'<td class="bottom">'
                +'<input id="'+chk_id+'" type="checkbox"/>'
                +'<div id="'+flag_id+'" value="'+data[12]+'" class="flag"></div>'
            +'</td>'
            +'<td class="bottom">' 
                +'<button id="'+sync_id+'" type="button" class="btn btn-sync btn-sm" attr-coloumn="kode_pt" attr-data="#kode_pt" is-double="yes" is-lock="yes">'
                    +'<p id="'+icon1+'" class="fa  fa-rotate-right" style="margin:0 0 0px;"></p>'
                    +'<p id="'+icon2+'" class="fa  fa-refresh" style="margin:0 0 0px;display:none;" ></p>'
                +'</button>'
            +'</td>'
            +'<td class="bottom"><input id="'+kode_id+'" value="'+data[0]+'" readonly="readonly" name="kode_id[]" class="form-control" style="width:95px;" maxlength="7">'
            +'<input type="hidden" id="'+kode_id_hidden+'" value="'+data[0]+'" readonly="readonly" name="kode_hidden[]" class="form-control" style="width:150px;" maxlength="7"></td>'
            +'<td><input id="'+nama_id+'" value="'+data[1]+'" name="nama[]" class="form-control" style="width:160px;"></td>'
            +'<td><input id="'+alamat1_id+'" value="'+data[2]+'" name="alamat1[]" class="form-control" type="text" style="width:200px;" /></td>'
            +'<td><input id="'+telpon_id+'" value="'+data[3]+'" name="telpon[]" class="form-control" type="text" style="width:200px;"/></td>'
            +'<td><input id="'+bayar1_id+'" value="'+data[4]+'" name="bayar1[]" class="form-control" type="text" style="width:200px;"/></td>'
            +'<td><input id="'+no_rek+'" value="'+data[5]+'" name="no_rek[]" class="form-control" type="text" style="width:200px;"/></td>'
			+'<td rowspan="2">'
				+'<select name="sumber[]" id="'+sumber+'" class="form-control" style="width:130px;">'
				
	+'<option value="null">-- Pilih --</option>'
 	+'<option value="1" '+checked1+'>Masyarakat</option>'
    +'<option value="2" '+checked2+'>PT Lain</option>'
    +'</select></td>'
	+'<td><select name="kelas[]" id="'+kelas+'" class="form-control" style="width:100px;">'
	+'<option value="'+data[18]+'">'+data[14]+'</option>'
   <?php 	foreach($kelas as $row): ?>  
    +'<option value="<?php echo $row->id_kelas ?>"><?php echo $row->kelas ?></option>'
   <?php endforeach; ?>
     +'</select></td>'
	 +'<td><input id="'+dura+'" name="dura[]" class="form-control text-right" type="text" style="width:100px;" maxlength="12" readonly="readonly" value="'+data[15]+'"/></td>'
	 +'<td><select name="ptkp[]" id="'+ptkp+'" class="form-control" style="width:100px;">'
    +'<option value="0">-- Pilih --</option>'                
    +'<option value="t" '+checkd_ptkp1+'>Ya</option>'
    +'<option value="f" '+checkd_ptkp2+'>Tidak</option>'
    +'</select></td>'  
     
    +'<td><input id="'+subsidix+'" name="subsidi[]" class="form-control text-right" type="text" style="width:100px;" maxlength="12" value="'+data[16]+'"/></td>'
+'<td><div class="col-sm-2 col-md-4 col-lg-6 col-xs-3">'
                  	+'<div class="form-group"><label>Disetujui,</label>'
           +'<div class="input-group custom-search-form"><input <?php echo $buttonDisabled; ?> class="form-control" id="kode_npksatu'+index+'" name="kode_npk1[]" placeholder="NPK" value="'+data[19]+'" style="width:150px;">'
           +'<span class="input-group-btn"><button <?php echo $buttonDisabled; ?> id="btn-npksatu'+index+'" class="btn btn-default btn-modal" type="button" url="<?php echo site_url('payroll/get_biodata_short'); ?>" label="LIST NPK" attr-required="#kode_pt" attr-coloumn="kode_pt#" attr-table="no_npk#nama" attr-target="list_npksatu'+index+'" attr-param="util_auth=1">'
       +'<i class="fa fa-chevron-down"></i></button></span></div>'
       +'<div class="form-group"><label>&nbsp;</label><input class="form-control" id="nama_npksatu'+index+'" name="nama_npk1[]" value="'+data[21]+'" placeholder="Nama" readonly="readonly" style="width:180px;">'
          +'</div></div></div></td>'
		  +'<td class="bottom">'+status+'<input type="text" name="status[]" value="'+data[23]+'" style="display:none;"></td>'
        +'</tr>'
		
        +'<tr>'
            +'<td class="top">&nbsp;</td>'
            +'<td class="top">&nbsp;</td>'
            +'<td class="top">&nbsp;</td>'
            +'<td>'
                +'<label>UP : </label>'
                +'<input id="'+up_id+'" value="'+data[6]+'" name="nama_up[]" class="form-control" style="display:inline;width:128px;" maxlength="40">'
            +'</td>'
                +'<td><input id="'+alamat2_id+'" value="'+data[7]+'" name="alamat2[]" class="form-control" style="width:200px;" maxlength="50"></td>'
                +'<td><input id="'+npwp_id+'" value="'+data[8]+'" name="npwp[]" class="form-control" style="width:200px;" maxlength="25"></td>'
                +'<td><input id="'+bayar2_id+'" value="'+data[9]+' '+data[10]+'" name="bayar2[]" class="form-control" style="width:200px;" maxlength="100"></td>'
                +'<td><input id="'+nama_rek+'" value="'+data[11]+'" name="nama_rek[]" class="form-control" style="width:200px;" maxlength="25"></td>'
                 +'<td></td>'
				 +'<td></td>'
				 +'<td></td>'
                  +'<td></td>'
                  +'<td><div class="form-group"><label>Diperiksa,</label>'
    +'<div class="input-group custom-search-form"><input <?php echo $buttonDisabled; ?> class="form-control" id="kode_npkdua'+index+'" name="kode_npk2[]" placeholder="NPK" value="'+data[20]+'">'
    +'<span class="input-group-btn"><button <?php echo $buttonDisabled; ?> id="btn-npkdua'+index+'" class="btn btn-default btn-modal" type="button" url="<?php echo site_url('payroll/get_biodata_short'); ?>" label="LIST NPK" attr-required="#kode_pt" attr-coloumn="kode_pt#" attr-table="no_npk#nama" attr-target="list_npkdua'+index+'" attr-param="util_auth=1">'
  +'<i class="fa fa-chevron-down"></i></button></span></div>'
  +'<div class="form-group"><label>&nbsp;</label><input class="form-control" id="nama_npkdua'+index+'" name="nama_npk2[]" value="'+data[22]+'" placeholder="Nama" readonly="readonly"></div></div></td>'
  +'<td class="top">&nbsp;</td>'
        +'</tr>'
		);
}

function complete_transaction(){
    $('.form-submit :input').not(':button, :checkbox').attr('disabled','disabled');
    $("button[id^='btn-sync']").each(function(){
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
    $('input[id^="chk-box"]:checked').closest('tr').find("button[id^='btn-sync']").each(function(){
        var id = $(this).attr('id');
        update_lock('#'+id,1);
        next_lock('#'+id,1);
    });
}

function replicate_hidden(button){
    var value = $(button).closest('tr').find('.primary-key').val();
    $(button).closest('tr').find('.hidden-key').val(value);
}
</script>

<h1 class="page-header">Setup Supplier</h1>
<h5><a href="<?php echo site_url('pabrik');?>">pabrik</a> / Setup Supplier</h5>
<div class="panel panel-default">
    <div class="panel-heading header-container">
        <div class="row">
            <div class="col-sm-12 col-md-12 col-lg-12 col-xs-12">
                <div class="form-inline">
                    <center>
                        <label style="font-size:24px;" class="header-label">Setup Supplier</label>
                        <div class="form-group">
                         
                        </div>
                    </center>
                </div>
            </div>
        </div>
    </div>
    <div class="panel-body">
        <div class="backdrop"></div><div class="modals"><img src="<?php echo base_url();?>/img/loading.gif" alt="" title="" /></div>
        <form role="form" method="POST" action="<?php echo site_url('pabrik/proses_setup_supplier'); ?>"   class="form-submit" name="" sync="-1">
            <!--##-->
            <div id="top-modul">
                <input id="modul" value="setup" style="display:none;"/>
                <input id="h_flag" value="1" style="display:none;"/>
                <input id="method" name="method" value="insert:all" style="display:none;"/>
            </div>
            <!--##-->
            <!--MIDDLE COL-->
            <div id="head-modul">
                <div class="col-sm-12 col-md-12 col-lg-12 col-xs-12">
                    <div class="row">
                        <div class="col-sm-2 col-md-3 col-lg-2 col-xs-2">
                            <div class="form-group">
                                <label>PT/SITE</label>
                                <div class="input-group custom-search-form">
                                    <input class="form-control" id="kode_pt" name="kode_pt" value=""  readonly="readonly">
                                    <span class="input-group-btn">
                                        <button id="btn-pt" class="btn btn-default btn-modal" type="button" url="<?php echo site_url('accounting/list_site'); ?>" label="PT/SITE" attr-option="1" attr-table="kode_pt#no_lokasi#area#nama_pt#option_level" attr-hidden="no_lokasi#option_level" attr-target="site_list">
                                            <i class="fa fa-chevron-down"></i>
                                        </button>
                                    </span>
                                </div>
                            </div>
                        </div>
                        <div class="col-sm-10 col-md-9 col-lg-6 col-xs-10">
                            <label>&nbsp;</label>
                            <div class="form-group">
                                <input class="form-control" readonly="readonly" id="nama_pt" value="">
                            </div>
                        </div>
                    </div>
                    <div class="separator">&nbsp;</div>
                </div>
            </div>
            <div class="row">&nbsp;</div>
            <div class="col-sm-12 col-md-12 col-lg-12" style="margin-top:20px;">
                <div class="row" id="table-row">
                    <table id="table-fixed" class="table table-bordered table-hover"  style="margin-bottom:-5px;">
                        <thead>
                            <tr>
                                <th style="width:10px;">
                                    
                                </th>
                                <th></th>
                                <th>Kode</th>
                                <th>Nama</th>
                                <th>Alamat</th>
                                <th>Telepon / No. NPWP</th>
                                <th>Alamat Bayar</th>
                                <th>No Rek/ Nama Rek</th>
                                <th>Sumber</th>
                                <th>Kelas</th>
                                <th>Max Dura</th>
                                <th>PTKP</th>
                                <th>Subsidi</th>
                                <th>Approve</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody id="table-body">
                            <tr index="0">
                                <td class="bottom">
                                    <input id="chk-box0" type="checkbox"/>
                                    <div id="flag0" value="1" class="flag"></div>
                                </td>
                                <td class="bottom"> 
                                    <button id="btn-sync0" type="button" class="btn btn-sync btn-sm" attr-coloumn="kode_pt" attr-data="#kode_pt" is-double="yes" is-lock="yes">
                                        <p id="sync0" class="fa  fa-rotate-right" style="margin:0 0 0px;"></p>
                                        <p id="de-sync0" class="fa  fa-refresh" style="margin:0 0 0px;display:none;" ></p>
                                    </button>
                                </td>
                                <td class="bottom"><input id="input-kode-id0"  name="kode_id[]" readonly="readonly" class="form-control" style="width:95px;" maxlength="7" value="00001.1">
                                    <input  type="hidden" id="input-kode-hidden0"  name="kode_hiden[]" readonly="readonly" class="form-control" style="width:200px;" maxlength="7" value="00001.1"></td>
                                <td><input id="input-name-id0" name="nama[]" class="form-control" style="width:160px;"  maxlength="40"></td>
                                <td><input id="input-alamat1-id0" name="alamat1[]" class="form-control" type="text" style="width:200px;"  maxlength="50"/></td>
                                <td><input id="input-telpon-id0" name="telpon[]" class="form-control" type="text" style="width:200px;" maxlength="12"/></td>
                                <td><input id="input-bayar1-id0" name="bayar1[]" class="form-control" type="text" style="width:200px;" maxlength="50"/></td>
                                <td><input id="input-norek-id0" name="no_rek[]" class="form-control" type="text" style="width:200px;"/></td>
                                <td><select name="sumber[]" id="sumber0" class="form-control" style="width:130px;">
                                        <option value="0">-- Pilih --</option>                    
                                        <option value="1">Masyarakat</option>
                                        <option value="2">PT Lain</option>
                                    </select>
                                </td>
                                <td>
                                <select name="kelas[]" id="kelas0" class="form-control" style="width:100px;">
                                  <option value="0">-- Pilih --</option>
   <?php 
	foreach($kelas as $row):
?>                               <option value="<?php echo $row->id_kelas ?>"><?php echo $row->kelas ?></option>
   <?php endforeach; ?>
                                </select></td>
                                <td><input id="dura0" name="dura[]" class="form-control text-right" type="text" style="width:100px;" maxlength="12" readonly="readonly"/></td>
                                <td><select name="ptkp[]" id="ptkp0" class="form-control" style="width:100px;">
                                        <option value="0">-- Pilih --</option>                    
                                        <option value="t">Ya</option>
                                        <option value="f">Tidak</option>
                                    </select></td>  
                                <td><input id="subsidi0" name="subsidi[]" class="form-control text-right" type="text" style="width:100px;" maxlength="12"/></td>
                                <td><div class="col-sm-2 col-md-4 col-lg-6 col-xs-3">
                  <div class="form-group">
                        <label>Disetujui,</label>
                        <div class="input-group custom-search-form">
                          <input <?php echo $buttonDisabled; ?> class="form-control" id="kode_npksatu0" name="kode_npk1[]" placeholder="NPK" value="<?php if(isset($kode_npk1)){ echo $kode_npk1; } ?>" style="width:150px;">
                            <span class="input-group-btn">
    <button <?php echo $buttonDisabled; ?> id="btn-npksatu0" class="btn btn-default btn-modal" type="button" url="<?php echo site_url('payroll/get_biodata_short'); ?>" label="LIST NPK" attr-required="#kode_pt" attr-coloumn="kode_pt#" attr-table="no_npk#nama" attr-target="list_npksatu0" attr-param="util_auth=1">
                                    <i class="fa fa-chevron-down"></i>
                                </button>
                            </span>
                        </div>
                        <div class="form-group">
                            <label>&nbsp;</label>
                            <input class="form-control" id="nama_npksatu0" name="nama_npk1[]" value="<?php if(isset($nama_npk1)){ echo $nama_npk1; }?>" placeholder="Nama" readonly="readonly" style="width:180px;">
                        </div>
                </div>
              </div></td>
                                <td >&nbsp;</td>  

                                  
                            </tr>
                            <tr>
                                <td class="top">&nbsp;</td>
                                <td class="top">&nbsp;</td>
                                <td class="top">&nbsp;</td>
                                <td>
                                    <label>UP : </label>
                                    <input id="input-up-id0" name="nama_up[]" class="form-control" style="display:inline;width:128px;" maxlength="40">
                                </td>
                                <td><input id="input-alamat2-id0" name="alamat2[]" class="form-control" style="width:200px;" maxlength="50"></td>
                                <td><input id="input-npwp-id0" name="npwp[]" class="form-control" style="width:200px;" maxlength="25"></td>
                                <td><input id="input-bayar2-id0" name="bayar2[]" class="form-control" style="width:200px;" maxlength="100"></td>
                                <td><input id="input-namarek-id0" name="nama_rek[]" class="form-control" type="text" style="width:200px;"/></td>
                                <td>&nbsp;</td>
                                <td>&nbsp;</td>
                                <td>&nbsp;</td>
                                <td>&nbsp;</td> 
                                <td>&nbsp;</td>
                                <td><div class="col-sm-2 col-md-4 col-lg-6 col-xs-3">
                  <div class="form-group">
                        <label>Disetujui,</label>
                        <div class="input-group custom-search-form">
                          <input <?php echo $buttonDisabled; ?> class="form-control" id="kode_npkdua0" name="kode_npk2[]" placeholder="NPK" value="<?php if(isset($kode_npk2)){ echo $kode_npk2; } ?>" style="width:150px;">
                            <span class="input-group-btn">
    <button <?php echo $buttonDisabled; ?> id="btn-npkdua0" class="btn btn-default btn-modal" type="button" url="<?php echo site_url('payroll/get_biodata_short'); ?>" label="LIST NPK" attr-required="#kode_pt" attr-coloumn="kode_pt#" attr-table="no_npk#nama" attr-target="list_npkdua0" attr-param="util_auth=1">
                                    <i class="fa fa-chevron-down"></i>
                                </button>
                            </span>
                        </div>
                        <div class="form-group">
                            <label>&nbsp;</label>
                            <input class="form-control" id="nama_npkdua0" name="nama_npk2[]" value="<?php if(isset($nama_npk2)){ echo $nama_npk2; }?>" placeholder="Nama" readonly="readonly" style="width:180px;">
                        </div>
                </div>
              </div></td>
                                <td>&nbsp;</td>      
                          </tr>
                        </tbody>
                    </table>
                </div>
            </div>
            <div class="row">
                <div class="col-sm-12 col-md-12 col-lg-12 col-xs-12">
                    <p id="jml">Jumlah Baris :1</p>
                </div>
            </div>

            <div class="row">
                <div class="col-sm-9 col-md-8 col-lg-9 col-xs-9">
                    <button id="btn-add-row" toogle="disable" type="button" class="btn btn-primary btn-sm" data-toggle="tooltip" data-placement="top" title="Tambah Baris">
                        <p class="fa fa-plus" style="margin:0 0 0px;"></p>
                    </button>
                    <button id='btn-print1' type="button" class="btn btn-primary btn-sm" attr-url="<?php echo site_url("pabrik/cetak_supplier"); ?>" attr-coloumn="kode_pt" modul="report#1" style="margin-left:20px;" data-toggle="tooltip" data-placement="top" title="Cetak Setup Suplier">
                        <p class="fa fa-file-text" style="margin:0 0 0px;"></p>
                    </button>
                    
                </div>
                <div class="col-sm-3 col-md-4 col-lg-3 col-xs-4">
                    <button id="btn-hapus" role="long" type="button" class="btn btn-danger btn-sm" style="background-color:#dd4b39;" attr-coloumn="kode_pt" attr-data="#kode_pt">Hapus Detail </button>
                    <button id="btn-batal" role="long" type="button" class="btn btn-warning btn-sm" style="background-color:#C26304;" attr-coloumn="kode_pt" attr-data="#kode_pt">Batal Simpan</button>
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