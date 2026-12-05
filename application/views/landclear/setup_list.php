<!-- untuk commit -->
<!-- Page-Level Demo Scripts - Notifications - Use for reference -->
<script type="text/javascript">
var u_site = '<?php echo site_url("payroll/getSiteList"); ?>';
</script>

<script src="<?php echo base_url();?>js/main/main.js"></script>
<script src="<?php echo base_url();?>js/main/global_modal.js"></script>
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
                $('#input-site-id').val($.trim(row[0]));
                get_site_name('<?php echo site_url("accounting/get_accounting_pt_name"); ?>',$.trim(row[0]),$.trim(row[1]));
                $('#global-modal').modal('hide');
                load_data();
            }
        }
    });

    $(document).on('click',"input[id^='optionStatus']" ,function() {
        var kode_pt = $('#input-site-id').val();
        if (typeof kode_pt === "undefined" || kode_pt.length == 0) {
            jAlert('Site kosong!', 'Warning');
            return false;
        }else{
            load_data();
        }
    });

    $(document).on('change','input[id^="k_check"]' ,function() {
        var list = new Array();
        $("input[id^='k_check']").not(this).each(function() {
            var param = $(this).val();
            list.push(param);
        });

        if(jQuery.inArray($(this).val(),list) != -1){
            jAlert('Kode sudah dipakai!','Warning');
            $(this).val('');
            return false;
        }

    });
});


function load_data(){
    var url = '<?php echo site_url("landclear/get_master_checklist"); ?>';
    var kode_pt = $('#input-site-id').val();
    var status = $('input[id^="optionStatus"]:checked').val();
    var param = $.param({ 'kode_pt' : kode_pt, 'status' : status });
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
                $('#tbl-input-row').html('');
                $.each(data.data, function(i,row){
                    var _data = [$.trim(row.kode_check_list),
                                $.trim(row.keterangan_check_list),
                                $.trim(row.flag)];
                    append_table(i,_data)
                    row_saved('#btn-sync'+i,row.flag);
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
    var len = $('#tbl-input-row tr:last').closest('tr').attr('index');
    var i = parseInt(len) + 1;
    var jum = parseInt(i)+1;

    var data = ['00','-'];
    append_table(i,data);
    $('#jml').html('Jumlah Baris :'+jum);
}

function append_table(index,data){

    var chk_id = 'chk-box'+index;
    var sync_id = "btn-sync"+index;
    var icon1 = "sync"+index;
    var icon2 = "de-sync"+index;

    var k_check = 'k_check'+index;
    var k_hidden = 'k_hidden'+index;
    var n_check = 'n_check'+index;

    $('#tbl-input-row').append('<tr index="'+index+'">'
            +'<td>'
                +'<input id="'+chk_id+'" type="checkbox"/>'
            +'</td>'
            +'<td>' 
                +'<button id="'+sync_id+'" type="button" class="btn btn-sync btn-sm">'
                    +'<p id="'+icon1+'" class="fa  fa-rotate-right" style="margin:0 0 0px;"></p>'
                    +'<p id="'+icon2+'" class="fa  fa-refresh" style="margin:0 0 0px;display:none;" ></p>'
                +'</button>'
            +'</td>'
            +'<td>'
                +'<input id="'+k_check+'" name="k_check[]" value="'+data[0]+'" class="form-control" style="width:150px;" maxlength="7">'
                +'<input id="'+k_hidden+'" name="k_hidden[]" value="'+data[0]+'" style="display:none;">'
            +'</td>'
            +'<td><input id="'+n_check+'" value="'+data[1]+'" name="n_check[]" class="form-control" style="width:1024px;"></td>'
        +'</tr>');
}

function reset_data(){
    $('#h_flag').val('1');
    $('#tbl-input-row').html('');
    var data = ['00','-'];
    append_table('0',data);
    $('#jml').html('Jumlah Baris :'+1);
}

</script>

<h1 class="page-header">Master Check List</h1>
<h5><a href="<?php echo site_url('landclear');?>">Land Clear</a> / Master Check List</h5>
<div class="panel panel-default">
    <div class="panel-heading header-container">
        <div class="row">
            <div class="col-sm-12 col-md-12 col-lg-12 col-xs-12">
                <div class="form-inline">
                    <center>
                        <label style="font-size:24px;" class="header-label">Master Check List</label>
                    </center>
                </div>
            </div>
        </div>
    </div>
    <div class="panel-body">
        <div class="backdrop"></div><div class="modals"><img src="<?php echo base_url();?>/img/loading.gif" alt="" title="" /></div>
        <form role="form" method="POST" action="<?php echo site_url('landclear/proses_checklist'); ?>"  method="POST" class="form-submit" name="" sync="sync">
            <!--##-->
            <div id="top-modul">
                <input id="modul" value="" style="display:none;"/>
                <input id="h_flag" value="1" style="display:none;"/>
                <input id="method" name="method" value="insert:all" style="display:none;"/>
            </div>
            <!--##-->
            <div class="row-fluid">
                <div id="head-modul">
                    <!--TOP LEFT COL-->
                    <div class="col-sm-6 col-md-6 col-lg-6 col-xs-6">
                        <div class="pembungkus">
                            <div class="row">
                                <div class="col-sm-12 col-md-12 col-lg-12 col-xs-12">
                                    <div class="form-inline pembungkus-lokasi" style="float:left;">
                                        <label>Status &nbsp;&nbsp;&nbsp;&nbsp;: </label>
                                        <div class="form-group">
                                            <label class="radio-inline">
                                                <input type="radio" name="optionStatus" id="optionStatus1" value="1">LAMA
                                            </label>
                                            <label class="radio-inline">
                                                <input type="radio" name="optionStatus" id="optionStatus2" value="2" checked>BARU
                                            </label>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="separator">&nbsp;</div>
                    </div>
                    <!--MIDDLE COL-->
                    <div class="col-sm-12 col-md-12 col-lg-12 col-xs-12">
                        <div class="row">
                            <div class="col-sm-2 col-md-3 col-lg-2 col-xs-2">
                                <div class="form-group">
                                    <label>PT/SITE</label>
                                    <div class="input-group custom-search-form">
                                        <input class="form-control" id="input-site-id" name="input-site-id" value="<?php if(isset($site_id)){ echo $site_id; } ?>" readonly="readonly">
                                        <span class="input-group-btn">
                                            <button id="btn-pt" class="btn btn-default btn-modal" type="button" url="<?php echo site_url('accounting/list_site'); ?>" label="PT/SITE" attr-option="1" attr-table="kode_pt#no_lokasi#area#nama_pt#option_level" attr-hidden="no_lokasi#option_level" attr-target="site_list">
                                                <i class="fa fa-chevron-down"></i>
                                            </button>
                                        </span>
                                    </div>
                                </div>
                            </div>
                            <div class="col-sm-10 col-md-9 col-lg-10 col-xs-10">
                                <label>&nbsp;</label>
                                <div class="form-group">
                                    <input class="form-control" readonly="readonly" id="input-site-name" value="<?php if(isset($site['nama_pt'])){ echo $site_fullname." - ".$site['nama_pt']; } ?>">
                                </div>
                            </div>
                        </div>
                        <div class="separator">&nbsp;</div>
                    </div>
                </div>
                <!--BOTTOM COL-->
                <div class="col-sm-12 col-md-12 col-lg-12 col-xs-12">
                    <div class="row" id="table-row">
                        <table id="table-fixed" class="table table-bordered table-hover"  style="margin-bottom:-5px;">
                            <thead>
                                <tr>
                                    <th style="width:10px;">
                                        <input type="checkbox" id="check-all"/>
                                    </th>
                                    <th>&nbsp;</th>
                                    <th>Kode</th>
                                    <th>Keterangan</th>
                                </tr>
                            </thead>
                            <tbody id="tbl-input-row">
                                <tr index="0">
                                    <td><input id="chk-box0" type="checkbox"/></td>
                                    <td> 
                                        <button id="btn-sync0" type="button" class="btn btn-sync btn-sm">
                                            <p id="sync0" class="fa  fa-rotate-right" style="margin:0 0 0px;"></p>
                                            <p id="de-sync0" class="fa  fa-refresh" style="margin:0 0 0px;display:none;" ></p>
                                        </button>
                                    </td>
                                    <td>
                                        <input id="k_check0" name="k_check[]" value="00" class="form-control" style="width:150px;" maxlength="7">
                                        <input id="k_hidden0" name="k_hidden[]" value="00" style="display:none;">
                                    </td>
                                    <td><input id="n_check0" value="-" name="n_check[]" class="form-control" style="width:1024px;"></td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                    <div class="row">
                        <div class="col-sm-12 col-md-12 col-lg-12 col-xs-12">
                            <p id="jml">Jumlah Baris :1</p>
                        </div>
                    </div>
                </div>
            </div>
            

            <div class="row">
                <div class="col-sm-9 col-md-8 col-lg-9 col-xs-9">
                    <button id="btn-add-row" toogle="disable" type="button" class="btn btn-primary btn-sm" data-toggle="tooltip" data-placement="top" title="Tambah Baris">
                        <p class="fa fa-plus" style="margin:0 0 0px;"></p>
                    </button>
                    <button id='cetak-action' class="btn btn-primary btn-sm" url="<?php echo site_url("landclear/cetak_checklist"); ?>" style="margin-left:20px;" data-toggle="tooltip" data-placement="top" title="Cetak Ke Layar Data Check List">
                        <p class="fa fa-file-text" style="margin:0 0 0px;"></p>
                    </button>
                    <button id="btn-simpan" toogle="disable" type="button" class="btn btn-primary btn-sm" data-toggle="tooltip" data-placement="top" title="Simpan Semua">
                        <p class="fa fa-save" style="margin:0 0 0px;"></p>
                    </button>
                </div>
                <div class="col-sm-3 col-md-4 col-lg-3 col-xs-4">
                    <button id="btn-hapus-detail" type="button" class="btn btn-danger btn-sm" style="background-color:#dd4b39;">Hapus Detail </button>
                    <button id="btn-batal-satuan" type="button" class="btn btn-warning btn-sm" style="background-color:#C26304;">Batal Simpan</button>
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