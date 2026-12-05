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
$('th.jns2').hide();
$('td.jns2').hide();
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
                if($('#kode_suplier').val() != '') {
                    load_data();
                }

            }
        } else if (modal.indexOf('suplier_list') >= 0) {
            if (typeof row[0] !== "undefined") {
                var index = modal.replace('suplier_list','');
                $('#kode_suplier'+index).val($.trim(row[0]));
                $('#nama_suplier'+index).val($.trim(row[1]));
                $('#global-modal').modal('hide');
                load_data();
            }
        }
		else if (modal.indexOf('transportir_list') >= 0) {
            if (typeof row[0] !== "undefined") {
                var index = modal.replace('transportir_list','');
                $('#kode_transportir'+index).val($.trim(row[0]));
                $('#nama_transportir'+index).val($.trim(row[1]));
                $('#global-modal').modal('hide');
                load_data();
            }
        }
    });

    $(document).on('change', "input[id^='input-no-pol']", function() {
		var a = $(this).val().toUpperCase();
		$(this).val(a);
        var list = new Array();
        $("input[id^='input-no-pol']").not(this).each(function() {		
            var param = $(this).val();
            list.push(param);
        });

        if(jQuery.inArray($(this).val(),list) != -1){
            jAlert('Mobil Sudah Terdaftar!','Warning');
            $(this).val('');
            $(this).focus();
            return false;
        }
    });
     $('#optionLokasi1').click(function(event) {  //on click 
// check select status

        $("div[id^='jenis1']").show();
        $("div[id^='jenis2']").hide(); 
		 $("#kode_pt2").val('');
		 $("#nama_pt2").val('');

		 $('th.jns2').hide();
		 $('td.jns2').hide();
    });

    $('#optionLokasi2').click(function(event) {  //on click    
        $("div[id^='jenis1']").hide();
        $("div[id^='jenis2']").show();   
		$('th.jns2').show();
		 $('td.jns2').show();
		
    });
});

function load_data(){
    var kode_pt = $('#kode_pt').val();
    var kode_suplier = $('#kode_suplier').val();
    var url = '<?php echo site_url("pabrik/get_mobil"); ?>';
    var param = $.param({ 'kode_pt' : kode_pt,'kode_suplier' : kode_suplier });
    $.ajax({ // ajax call starts
        type: 'POST',
        url: url, // JQuery loads serverside.php
        dataType: 'json', // Choosing a JSON datatype
        data: param,
        success: function(data) // Variable data contains the data we get from serverside
        { 
            var dor     =   new Array;
            var n = data.data.length;
            $('#table-body').html("");
            if (n != 0) {
                $.each(data.data, function(i,row){
                    var _data = [$.trim(row.no_pol),
                                 $.trim(row.keterangan),
                                 $.trim(row.flag)];
                    append_table(i,_data);
                    update_lock('#btn-sync'+i,row.flag);
                    //next_lock('#btn-sync'+i,row.flag);
                });
                $('#jml').html('Jumlah Baris :'+n);
            }else{
                jAlert('Data Kosong!','Warning');
                reset_data();
            }
        }
    });
}

function add_row(){
    var len = $('#table-body tr:last').closest('tr').attr('index');
    var i = parseInt(len) + 1;
    var jum = parseInt(i)+1;

    var data = ['','','1'];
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
    $('#flag').val('1');
    $('#table-body').html('');
    var _data = ['','','1'];
    append_table('0',_data);
    $('#jml').html('Jumlah Baris :'+1);
}

function append_table(index,data){
    var chk_id = 'chk-box'+index;
    var sync_id = "btn-sync"+index;
    var icon1 = "sync"+index;
    var icon2 = "de-sync"+index;
    var flag_id = 'flag'+index;
    var no_pol = 'input-no-pol'+index;
    var keterangan = 'input-keterangan'+index;

    $('#table-body').append('<tr index="'+index+'">'
            +'<td class="bottom">'
                +'<input id="'+chk_id+'" type="checkbox"/>'
                +'<div id="'+flag_id+'" value="'+data[2]+'" class="flag"></div>'
            +'</td>'
            +'<td class="bottom">' 
                +'<button id="'+sync_id+'" type="button" class="btn btn-sync btn-sm" attr-coloumn="kode_pt" attr-data="#kode_pt,#kode_suplier" is-double="yes" is-lock="yes">'
                    +'<p id="'+icon1+'" class="fa  fa-rotate-right" style="margin:0 0 0px;"></p>'
                    +'<p id="'+icon2+'" class="fa  fa-refresh" style="margin:0 0 0px;display:none;" ></p>'
                +'</button>'
            +'</td>'
            +'<td class="bottom">'
                +'<input id="'+no_pol+'" value="'+data[0]+'" name="no_pol[]" class="form-control" style="width:150px;">'
                +'<input id="last-data'+index+'" style="display:none;" value="'+data[0]+'" readonly="readonly" name="last-data[]" class="form-control hidden-key" style="width:150px;" maxlength="7">'
            +'</td>'
            +'<td><input id="'+keterangan+'" value="'+data[1]+'" name="keterangan[]" class="form-control" style="width:360px;"></td>'
        +'</tr>'
	);
}

function complete_transaction(){
    $('.form-submit :input').not(':button, :checkbox').attr('disabled','disabled');
    $("button[id^='btn-sync']").each(function(){
        var id = $(this).attr('id');
        update_lock('#'+id,2);
        //next_lock('#'+id,2);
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
        //next_lock('#'+id,1);
    });
}

function replicate_hidden(button){
    var value = $(button).closest('tr').find('.primary-key').val();
    $(button).closest('tr').find('.hidden-key').val(value);
}
</script>

<h1 class="page-header">Setup Mobil</h1>
<h5><a href="<?php echo site_url('pabrik');?>">pabrik</a> / Setup Mobil Suplier</h5>
<div class="panel panel-default">
    <div class="panel-heading header-container">
        <div class="row">
            <div class="col-sm-12 col-md-12 col-lg-12 col-xs-12">
                <div class="form-inline">
                    <center>
                        <label style="font-size:24px;" class="header-label">Setup Mobil Suplier</label>
                        <div class="form-group">
                             <div id="blok-key" class="col-md-2" <?php if (isset($flag) && $flag == '2'){echo trim("style='display:block;'");}else{echo trim("style='display:none;'");}?>>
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
        <form role="form" method="POST" action="<?php echo site_url('pabrik/proses_setup_mobil'); ?>"   class="form-submit" name="" sync="-1">
            <!--##-->
            <div id="top-modul">
                <input id="modul" value="setup" style="display:none;"/>
                <input id="h_flag" value="1" style="display:none;"/>
                <input id="method" name="method" value="insert:all" style="display:none;"/>
            </div>
            <!--##-->
            <!--MIDDLE COL-->
            <div id="head-modul">
				<div class="col-lg-3 col-md-4">
                        <div class="form-group">
                            <div class="panel panel-default">
                            <div class="panel-heading">
                               <strong> Truk</strong>
                            </div>
                            <div class="panel-body">
                                <div class="form-group">
                                    <label class="radio-inline">
                                        <input type="radio" class="radio heading" name="optionLokasi" id="optionLokasi1" value="1" checked> TBS
                                    </label>
                                    <label class="radio-inline">
                                        <input type="radio" class="radio heading" name="optionLokasi" id="optionLokasi2" value="2">CPO
                                    </label>                         
                                </div>
                            </div>
                        </div>                           
                        </div>
            </div>
                <div class="col-sm-12 col-md-12 col-lg-12 col-xs-12">
                    <div class="row">
                        <div class="col-sm-2 col-md-3 col-lg-2 col-xs-2">
                            <div class="form-group">
                                <label>PT/SITE</label>
                                <div class="input-group custom-search-form">
                                    <input class="form-control" id="kode_pt" name="kode_pt" value=""  readonly="readonly">
                                    <span class="input-group-btn">
                                        <button <?php echo $buttonDisabled; ?> id="btn-pt" class="btn btn-default btn-modal" type="button" url="<?php echo site_url('accounting/list_site'); ?>" label="PT/SITE" attr-option="1" attr-table="kode_pt#no_lokasi#area#nama_pt#option_level" attr-hidden="no_lokasi#option_level" attr-target="site_list">
                                            <i class="fa fa-chevron-down"></i>
                                        </button>
                                    </span>
                                </div>
                            </div>
                        </div>
                        <div class="col-sm-10 col-md-10 col-lg-8 col-xs-10">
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
            <div id="head-modul">
                <div class="col-sm-12 col-md-12 col-lg-12 col-xs-12" id="jenis1">
                    <div class="row">
                        <div class="col-sm-2 col-md-3 col-lg-2 col-xs-2">
                            <div class="form-group">
                                <label>SUPPLIER</label>
                                <div class="input-group custom-search-form">
                                    <input class="form-control" id="kode_suplier" name="kode_suplier" value=""  readonly="readonly">
                                    <span class="input-group-btn">
                                        <button <?php echo $buttonDisabled; ?> id="btn-suplier" class="btn btn-default btn-modal" type="button" url="<?php echo site_url('pabrik/get_supplier'); ?>" label="LIST SUPLIER" attr-coloumn="kode_pt" attr-required="#kode_pt" attr-table="kode_suplier#nama_suplier" attr-target="suplier_list">
                                            <i class="fa fa-chevron-down"></i>
                                        </button>
                                    </span>
                                </div>
                            </div>
                        </div>
                        <div class="col-sm-10 col-md-10 col-lg-6 col-xs-10">
                            <label>&nbsp;</label>
                            <div class="form-group">
                                <input class="form-control" readonly="readonly" id="nama_suplier" value="">
                            </div>
                        </div>
                    </div>
                    <div class="separator">&nbsp;</div>
                </div>
				<div class="col-sm-12 col-md-12 col-lg-12 col-xs-12" id="jenis2" style="display:none;">
                    <div class="row">
                        <div class="col-sm-2 col-md-3 col-lg-2 col-xs-2">
                            <div class="form-group">
                                <label>TRANSPORTIR</label>
                                <div class="input-group custom-search-form">
                                    <input class="form-control" id="kode_transportir" name="kode_suplier" value=""  readonly="readonly">
                                    <span class="input-group-btn">
                                        <button <?php echo $buttonDisabled; ?> id="btn-suplier" class="btn btn-default btn-modal" type="button" url="<?php echo site_url('pabrik/get_transportir'); ?>" label="LIST TRANSPORTIR" attr-coloumn="kode_pt" attr-required="#kode_pt" attr-table="kode_transportir#nama_transportir" attr-target="transportir_list">
                                            <i class="fa fa-chevron-down"></i>
                                        </button>
                                    </span>
                                </div>
                            </div>
                        </div>
                        <div class="col-sm-10 col-md-10 col-lg-6 col-xs-10">
                            <label>&nbsp;</label>
                            <div class="form-group">
                                <input class="form-control" readonly="readonly" id="nama_transportir" value="">
                            </div>
                        </div>
                    </div>
                    <div class="separator">&nbsp;</div>
                </div>
            </div>
            <div class="row">&nbsp;</div>
            <div class="col-sm-12 col-md-12 col-lg-12" style="margin-top:20px;">
                <div class="row table-responsive" id="table-row">
                    <table id="table-fixed" class="table table-bordered table-hover"  style="margin-bottom:-5px;">
                        <thead>
                            <tr>
                                <th style="width:10px;">
                                    <input type="checkbox" id="check-all"/>
                                </th>
                                <th></th>
                                <th>No. Polisi</th>
                                <th>Keterangan</th>
								<th class="jns2">Berat Truk</th>
                            </tr>
                        </thead>
                        <tbody id="table-body">
                            <tr index="0">
                                <td class="bottom">
                                    <input id="chk-box0" type="checkbox"/>
                                    <div id="flag0" value="1" class="flag"></div>
                                </td>
                                <td class="bottom"> 
                                    <button id="btn-sync0" type="button" class="btn btn-sync btn-sm" attr-coloumn="kode_pt" attr-data="#kode_pt,#kode_suplier" is-double="yes" is-lock="yes">
                                        <p id="sync0" class="fa  fa-rotate-right" style="margin:0 0 0px;"></p>
                                        <p id="de-sync0" class="fa  fa-refresh" style="margin:0 0 0px;display:none;" ></p>
                                    </button>
                                </td>
                                <td class="bottom"><input id="input-no-pol0"  name="no_pol[]" class="form-control" style="width:150px;"></td>
                                <td><input id="input-keterangan0" name="keterangan[]" class="form-control" style="width:360px;"></td>
								<td class="jns2"><input id="input-keterangan0" name="keterangan[]" class="form-control" style="width:360px;"></td>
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
                    
                    <button id="btn-save" toogle="disable" type="button" class="btn btn-primary btn-sm" data-toggle="tooltip" data-placement="top" title="Simpan Semua" attr-coloumn="kode_pt#kode_suplier">
                        <p class="fa fa-save" style="margin:0 0 0px;"></p>
                    </button>
                </div>
                <div class="col-sm-3 col-md-4 col-lg-3 col-xs-4">
                    <button id="btn-hapus" role="long" type="button" class="btn btn-danger btn-sm" style="background-color:#dd4b39;" attr-coloumn="kode_pt" attr-data="#kode_pt,#kode_suplier">Hapus Detail </button>
                    <button id="btn-batal" role="long" type="button" class="btn btn-warning btn-sm" style="background-color:#C26304;" attr-coloumn="kode_pt" attr-data="#kode_pt,#kode_suplier">Batal Simpan</button>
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