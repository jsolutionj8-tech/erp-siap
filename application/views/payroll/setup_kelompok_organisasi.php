<!-- untuk commit -->
<!-- Page-Level Demo Scripts - Notifications - Use for reference -->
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
        
        if (modal == 'list_organisasi') {
            if (typeof row[0] !== "undefined") {
                $('#kelompok_organisasi').val($.trim(row[0]));
                $('#nama_organisasi').val($.trim(row[1]));
                var hid = parseInt($.trim(row[0]));
                hid = hid-1;
                
                $('#global-modal').modal('hide');
                $('#kode_parent').val('');
                $('#nama_parent').val('');
                reset_data();
                if ($.trim(row[0]) == '1' || $.trim(row[0]) == '5' || $.trim(row[0]) == '6') {
                    
                    $('#head-2').html('');
                    $('#btn-parent').attr('attr-param','');
                    $('#btn-parent').attr('disabled','disabled');
                    $('#btn-parent').attr('style','background-color:#cccccc !important');

                    load_data(); 

                }else{
                    $('#btn-parent').attr('attr-param','kelompok_organisasi='+hid);
                    $('#btn-parent').removeAttr('disabled');
                    $('#btn-parent').attr('style','background-color:white !important');
                    var bagian = ['DIREKTORAT','DIVISI','DEPARTEMEN','BAGIAN'];
                    var index = parseInt($.trim(row[0]))-2;
                    $('#head-2').html(bagian[index]);
                }
                
                $('#head-3').html($.trim(row[1]));
                $('#head-1').html($.trim(row[1]));

                //load_data();
            }
        }else if(modal == 'list_parent'){
            if (typeof row[0] !== "undefined") {
                $('#kode_parent').val($.trim(row[0]));
                $('#nama_parent').val($.trim(row[1]));
                $('#global-modal').modal('hide');
                
                load_data();
            }
        }
    });

    $(document).on('focus','input[id^="kode_organisasi"]' ,function() {
        var previous = $(this).val();
        var penampung = new Array();
        
        if ($(this).val() != '') {
           $('#kode_hidden').val($(this).val());  
        }; 

        $("input:text[id^='kode_organisasi']").each(function() {
           penampung.push($(this).val());
        });
        
        $(this).change(function() {
            if(jQuery.inArray($(this).val(),penampung) != -1){
                jAlert('Kode Sudah dipakai!','Warning');
                $(this).val(previous);
                return false;
            }
        });
    });
//end//
});

function load_data(){
    var kelompok_organisasi = $('#kelompok_organisasi').val();
    var kode_parent = $('#kode_parent').val();

    var url = '<?php echo site_url("payroll/list_kelompok_organisasi"); ?>';
    var param = $.param({ 'kelompok_organisasi' : kelompok_organisasi, 'kode_parent' : kode_parent });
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
                    var _data = [row.kode_organisasi,
                                row.nama_organisasi,
                                row.lokasi,
                                row.flag];

                    append_table(i,_data);
                    update_lock('#btn-sync'+i,row.flag);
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

    var data = ['0000','-','3'];
    append_table(i,data);
    $('#jml').html('Jumlah Baris :'+jum);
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
    var data = ['000','-','3'];
    append_table(0,data);
    $('#jml').html('Jumlah Baris :'+1);
}

function append_table(index,data){
    var chk_id = 'chk-box'+index;
    var sync_id = "btn-sync"+index;
    var icon1 = "sync"+index;
    var icon2 = "de-sync"+index;

    var kode_organisasi = 'kode_organisasi'+index;
    var last_id = 'kode_hidden'+index;
    var nama_id = 'nama_organisasi'+index;
    var flag_id = 'flag'+index;

    var optionLokasi1 = 'optionLokasi1_'+index;
    var optionLokasi2 = 'optionLokasi2_'+index; 
    var optionLokasi3 = 'optionLokasi3_'+index;

    var nama_option = 'optionLokasi'+index;

    var checked1 = '';
    var checked2 = '';
    var checked3 = '';

    if(data[2] == '1') {
        checked1 = 'checked="checked"';
        checked2 = '';
        checked3 = '';
    }else if(data[2] == '2') {
        checked1 = '';
        checked2 = 'checked="checked"';
        checked3 = '';
    }else {
        checked1 = '';
        checked2 = '';
        checked3 = 'checked="checked"';
    }

    console.log(optionLokasi1+'=='+optionLokasi2+'=='+optionLokasi3+'====>'+data[2]);

    $('#table-body').append('<tr index="'+index+'">'
        +'<td class="bottom">'
            +'<input id="'+chk_id+'" type="checkbox"/>'
             +'<div id="'+flag_id+'" value="'+data[3]+'" class="flag"></div>'
        +'</td>'
        +'<td class="bottom">' 
            +'<button id="'+sync_id+'" type="button" class="btn btn-sync btn-sm" attr-data="#kelompok_organisasi,#kode_parent" is-lock="yes">'
                +'<p id="'+icon1+'" class="fa  fa-rotate-right" style="margin:0 0 0px;"></p>'
                +'<p id="'+icon2+'" class="fa  fa-refresh" style="margin:0 0 0px;display:none;"></p>'
            +'</button>'
        +'</td>'
        +'<td>'
          +'<input id="'+kode_organisasi+'"  name="kode_organisasi[]" class="primary-key form-control" style="width:150px;" maxlength="4" value="'+data[0]+'">'
          +'<input id="'+last_id+'" name="kode_hidden[]" class="hidden-key form-control" value="'+data[0]+'" style="display:none;">'
        +'</td>'
        +'<td><input id="'+nama_id+'" name="nama_organisasi[]" class="form-control" style="width:450px;" maxlength="40" value="'+data[1]+'"></td>'
        +'<td>'
            +'<div class="form-inline" style="float:left;width:330px">'
            +'<label>'
                +'<input type="radio" style="width:20px" name="'+nama_option+'" id="'+optionLokasi1+'" value="1" '+checked1+'>HO'
            +'</label>'
            +'<label>'    
                +'<input type="radio" style="width:30px" name="'+nama_option+'" id="'+optionLokasi2+'" value="2" '+checked2+'>SITE'
            +'</label>'
            +'<label>'    
                +'<input type="radio" style="width:30px" name="'+nama_option+'" id="'+optionLokasi3+'" value="3" '+checked3+'>KEDUANYA'
            +'</label>'
            +'</div>'
        +'</td>'
    +'</tr>');
}

function complete_transaction(){
    $('.form-submit :input').not(':button, :checkbox').attr('disabled','disabled');
    $("button[id^='btn-sync']").each(function(){
        var id = $(this).attr('id');
        update_lock('#'+id,2);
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
    });
}

function replicate_hidden(button){
    var value = $(button).closest('tr').find('.primary-key').val();
    $(button).closest('tr').find('.hidden-key').val(value);
}
</script>

<h1 class="page-header">Setup Struktural</h1>
<h5><a href="<?php echo site_url('inventory');?>">Inventory</a> / Setup Struktural</h5>
<div class="panel panel-default">
    <div class="panel-heading header-container">
        <div class="row">
            <div class="col-sm-12 col-md-12 col-lg-12 col-xs-12">
                <div class="form-inline">
                    <center>
                        <label style="font-size:24px;" class="header-label">Setup Struktural</label>
                    </center>
                </div>
            </div>
        </div>
    </div>
    <div class="panel-body">
        <div class="backdrop"></div><div class="modals"><img src="<?php echo base_url();?>/img/loading.gif" alt="" title="" /></div>
        <form role="form" method="POST" action="<?php echo site_url('payroll/proses_kelompok_organisasi'); ?>"  method="POST" class="form-submit" name="" sync="sync">
            <!--##-->
            <div id="top-modul">
                <input id="modul" value="setup" style="display:none;"/>
                <input id="h_flag" value="1" style="display:none;"/>
                <input id="method" name="method" value="insert:all" style="display:none;"/>
            </div>
            <!--##-->
            <div id="head-modul">   
                <div class="row">
                    <div class="col-sm-2 col-md-2 col-lg-2 col-xs-2">
                        <div class="form-group">
                            <label id="head-1">Organisasi</label>
                            <div class="input-group custom-search-form">
                                <input class="form-control" id="kelompok_organisasi" name="kelompok_organisasi" value=""  readonly="readonly">
                                <span class="input-group-btn">
                                    <button id="btn-organisasi" class="btn btn-default" type="button">
                                        <i class="fa fa-chevron-down"></i>
                                    </button>
                                </span>
                            </div>
                        </div>
                    </div>
                    <div class="col-sm-6 col-md-6 col-lg-6 col-xs-6">
                        <label>&nbsp;</label>
                        <div class="form-group">
                            <input class="n_need form-control" readonly="readonly" id="nama_organisasi" value="">
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-sm-2 col-md-2 col-lg-2 col-xs-2">
                        <div class="form-group">
                            <label id="head-2"></label>
                            <div class="input-group custom-search-form">
                                <input class="form-control" id="kode_parent" name="kode_parent" value=""  readonly="readonly">
                                <span class="input-group-btn">
                                    <button  id="btn-parent" class="btn btn-default btn-modal" type="button" url="<?php echo site_url('payroll/list_kelompok_organisasi'); ?>" label="LIST KELOMPOK" attr-coloumn="kelompok_organisasi" attr-param="" attr-table="kode_organisasi#nama_organisasi" attr-target="list_parent">
                                        <i class="fa fa-chevron-down"></i>
                                    </button>
                                </span>
                            </div>
                        </div>
                    </div>
                    <div class="col-sm-6 col-md-6 col-lg-6 col-xs-6">
                        <label>&nbsp;</label>
                        <div class="form-group">
                            <input class="n_need form-control" readonly="readonly" id="nama_parent" value="">
                        </div>
                    </div>
                </div>
            </div>
            <div class="row">&nbsp;</div>
            <div class="col-sm-12 col-md-12 col-lg-12 col-xs-12" style="margin-top:20px;">
                <div class="row" id="table-row">
                    <table id="table-fixed" class="table table-bordered table-hover"  style="margin-bottom:-5px;">
                        <thead>
                            <tr>
                                <th style="width:10px;">
                                    <input type="checkbox" id="check-all"/>
                                </th>
                                <th></th>
                                <th>KODE</th>
                                <th id="head-3">STRUKTUR</th>
                                <th>LOKASI</th>
                            </tr>
                        </thead>
                        <tbody id="table-body">
                            <tr index="0">
                                <td class="bottom">
                                    <input id="chk-box0" type="checkbox"/>
                                    <div id="flag0" value="1" class="flag"></div>
                                </td>
                                <td class="bottom"> 
                                    <button id="btn-sync0" type="button" class="btn btn-sync btn-sm" attr-data="#kelompok_organisasi,#kode_parent" is-lock="yes">
                                        <p id="sync0" class="fa  fa-rotate-right" style="margin:0 0 0px;"></p>
                                        <p id="de-sync0" class="fa  fa-refresh" style="margin:0 0 0px;display:none;" ></p>
                                    </button>
                                </td>
                                <td>
                                    <input id="kode_organisasi0"  name="kode_organisasi[]" class="primary-key form-control" style="width:150px;" maxlength="4" value="0000">
                                    <input id="kode_hidden0" name="kode_hidden[]" class="hidden-key form-control" value="00" style="display:none;">
                                </td>
                                <td><input id="nama_organisasi0" name="nama_organisasi[]" class="form-control" style="width:450px;" maxlength="40"></td>
                                <td>
                                    <div class="form-inline" style="float:left;width:330px">
                                    <label>
                                        <input type="radio" style="width:20px;" name="optionLokasi0" id="optionLokasi1_0" value="1">HO
                                    </label>
                                    <label>    
                                        <input type="radio" style="width:30px;" name="optionLokasi0" id="optionLokasi2_0" value="2">SITE
                                    </label>
                                    <label>    
                                        <input type="radio" style="width:30px;" name="optionLokasi0" id="optionLokasi3_0" value="3" checked>KEDUANYA
                                    </label>
                                </div>
                                </td>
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
                    <button id="btn-add-row" type="button" class="btn btn-primary btn-sm" data-toggle="tooltip" data-placement="top" title="Tambah Baris">
                        <p class="fa fa-plus" style="margin:0 0 0px;"></p>
                    </button>
                    <button id='btn-print1' type="button" class="btn btn-primary btn-sm" attr-url="<?php echo site_url("payroll/cetak_kelompok_organisasi"); ?>" modul="report#1" data-toggle="tooltip" data-placement="top" title="Cetak Ke Layar Data Supplier">
                        <p class="fa fa-file-text" style="margin:0 0 0px;"></p>
                    </button>
                    <button id="btn-save" toogle="disable" type="button" class="btn btn-primary btn-sm" data-toggle="tooltip" data-placement="top" title="Simpan Semua" style="margin-left:20px;">
                        <p class="fa fa-save" style="margin:0 0 0px;"></p>
                    </button>
                </div>
                <div class="col-sm-3 col-md-4 col-lg-3 col-xs-3">
                    <button id="btn-hapus" role="long" type="button" class="btn btn-danger btn-sm" style="background-color:#dd4b39;" attr-data="#kelompok_organisasi,#kode_parent">Hapus Detail </button>
                    <button id="btn-batal" role="long" type="button" class="btn btn-warning btn-sm" style="background-color:#C26304;" attr-data="#kelompok_organisasi,#kode_parent">Batal Simpan</button>
                </div>
            </div>
        </form>         
    </div>
</div>

<!-- Modal -->
<div class="modal fade" id="global-modal" tabindex="-1" role="dialog" aria-labelledby="global-modal-label" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
                <h4 class="modal-title" id="site-modal-label">List Kelompok Organisasi</h4>
                <div>&nbsp;</div>
                <div class="input-group custom-search-form">                   
                    <input type="text" class="form-control" placeholder="Search..." name="filterModal" id="searchModal1" title="global-sel-id-mandor">
                    <span class="input-group-btn">
                    <button class="btn btn-default" type="submit" id='search_modal' title='global-sel-id#searchModal1'>
                        <i class="fa fa-search"></i>
                    </button>                            
                    </span>
                </div>
            </div>
            <div id="modal-container">
                <div id="modal-body" class="modal-body" style="max-height:420px; overflow-y:auto; cursor:pointer;">
                    <table  class="table table-hover" id="global-sel-id" modal="">
                        <tbody></tbody>
                    </table>
                </div>
            </div>
        </div>
        <!-- /.modal-content -->
    </div>
    <!-- /.modal-dialog -->
</div>