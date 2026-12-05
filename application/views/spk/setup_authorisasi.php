<!-- untuk commit -->
<!-- Page-Level Demo Scripts - Notifications - Use for reference -->
<script type="text/javascript">
var u_site = '<?php echo site_url("payroll/getSiteList"); ?>';
var u_npk = '<?php echo site_url("payroll/list_biodata"); ?>';
</script>

<script src="<?php echo base_url();?>js/main/main.js"></script>
<script src="<?php echo base_url();?>js/main/global_modal.js"></script>
<script>
// tooltip demo
$(document).ready(function() {
    $(document).on('click',"input[id^='optionLokasi']" ,function() {
        var len = $('#input-site-id').val().length;
        if (len != 0) {
            load_data();
        };
    });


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
        }else if (modal.indexOf('npk_list') >= 0) {
            if (typeof row[0] !== "undefined") {
                if (modal.indexOf('btn-fnpk') >= 0) {
                    var index = modal.replace('npk_list-btn-fnpk','');
                    $('#f_npk'+index).val($.trim(row[0]));
                    $('#n_fnpk'+index).val($.trim(row[2]));
                    $('#n_fbagian'+index).val($.trim(row[3]));
                }else{
                    var index = modal.replace('npk_list-btn-snpk','');
                    $('#s_npk'+index).val($.trim(row[0]));
                    $('#n_snpk'+index).val($.trim(row[2]));
                    $('#n_sbagian'+index).val($.trim(row[3]));
                }
                $('#global-modal').modal('hide');
            }
        }
    });
//end//
});

function load_data(){
    var k_pt = $('#input-site-id').val();
    var lok = $('input[id^="optionLokasi"]:checked').val();
    var url = '<?php echo site_url("spk/get_authorisasi_detail"); ?>';
    var param = $.param({ 'k_pt' : k_pt, 'lok': lok });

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
                $('#tbl-input-setup').html("");
                $.each(data.data, function(i,row){
                    var _data = [$.trim(row.no_rut),
                                    $.trim(row.no_npk1),
                                    $.trim(row.n_npk1),
                                    $.trim(row.n_bagian1),
                                    $.trim(row.no_npk2),
                                    $.trim(row.n_npk2),
                                    $.trim(row.n_bagian2),
                                    $.trim(row.flag)];

                    append_table(i,_data)
                    row_saved('#btn-dbsync'+i,row.flag);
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
    var len = $('#tbl-input-setup tr:last').closest('tr').prev().attr('index');
    var i = parseInt(len) + 1;
    var jum = parseInt(i)+1;

    var last_kode = $('#tbl-input-setup>tr:last').prev('tr').find('td:nth-child(3)').children().val();
    var kode = parseInt(last_kode)+1;

    var _data = [kode,'-','-','-','-','-','-','1'];
    append_table(i,_data);
    $('#jml').html('Jumlah Baris :'+jum);
}

function reset_data(){
    var kode = '00001.1';
    $('#flag').val('1');
    $('#tbl-input-setup').html('');
    var _data = ['1','-','-','-','-','-','-','1'];
    append_table('0',_data);
    $('#jml').html('Jumlah Baris :'+1);
}

function append_table(i,data){
    $('#tbl-input-setup').append('<tr index="'+i+'">'
            +'<td class="bottom">'
                +'<input id="chk-box'+i+'" type="checkbox"/>'
                +'<div id="flag'+i+'" value="'+data['7']+'" class="flag"></div>'
            +'</td>'
            +'<td class="bottom">'
                +'<button id="btn-dbsync'+i+'" type="button" class="btn btn-sync btn-sm">'
                    +'<p id="sync'+i+'" class="fa  fa-rotate-right" style="margin:0 0 0px;"></p>'
                    +'<p id="de-sync'+i+'" class="fa  fa-refresh" style="margin:0 0 0px;display:none;" ></p>'
                +'</button>'
            +'</td>'
            +'<td class="bottom">'
                +'<input id="k_urut'+i+'"  name="kode[]" readonly="readonly" class="form-control" style="text-align:center;" maxlength="3" value="'+data['0']+'">'
            +'</td>'
            +'<td>'
                +'<div class="input-group custom-search-form">'
                    +'<input class="form-control field-container" id="f_npk'+i+'" name="f_npk[]" value="'+data['1']+'" readonly="readonly">'
                    +'<span class="input-group-btn">'
                        +'<button id="btn-fnpk'+i+'" class="btn btn-default" type="button">'
                            +'<i class="fa fa-chevron-down"></i>'
                        +'</button>'
                    +'</span>'
                +'</div>'
            +'</td>'
            +'<td><input id="n_fnpk'+i+'" name="n_fnpk[]" class="form-control" readonly="readonly" value="'+data['2']+'"></td>'
            +'<td><input id="n_fbagian'+i+'" name="n_fbagian[]" class="form-control" readonly="readonly" value="'+data['3']+'"/></td>'
        +'</tr>'
        +'<tr>'
            +'<td class="top">&nbsp;</td>'
            +'<td class="top">&nbsp;</td>'
            +'<td class="top">&nbsp;</td>'
            +'<td>'
                +'<div class="input-group custom-search-form">'
                    +'<input class="form-control field-container" id="s_npk'+i+'" name="s_npk[]" readonly="readonly" value="'+data['4']+'"/>'
                    +'<span class="input-group-btn">'
                        +'<button id="btn-snpk'+i+'" class="btn btn-default" type="button">'
                            +'<i class="fa fa-chevron-down"></i>'
                        +'</button>'
                    +'</span>'
                +'</div>'
            +'</td>'
            +'<td><input id="n_snpk'+i+'" name="n_snpk[]" class="form-control" readonly="readonly" value="'+data['5']+'"/></td>'
            +'<td><input id="n_sbagian'+i+'" name="n_sbagian[]" class="form-control" readonly="readonly" value="'+data['6']+'"/></td>'
        +'</tr>');
}
</script>

<h1 class="page-header">Setup Authorisasi</h1>
<h5><a href="<?php echo site_url('spk');?>">SPK & BAHP</a> / Setup Authorisasi</h5>
<div class="panel panel-default">
    <div class="panel-heading header-container">
        <div class="row">
            <div class="col-sm-12 col-md-12 col-lg-12 col-xs-12">
                <div class="form-inline">
                    <center>
                        <label style="font-size:24px;" class="header-label">Setup Authorisasi</label>
                    </center>
                </div>
            </div>
        </div>
    </div>
    <div class="panel-body">
        <div class="backdrop"></div><div class="modals"><img src="<?php echo base_url();?>/img/loading.gif" alt="" title="" /></div>
        <form role="form" method="POST" action="<?php echo site_url('spk/proses_detail_authorisasi'); ?>"  class="form-submit" name="" sync="sync">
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
                    <div class="pembungkus" style="margin-top:15px;">
                        <div class="row">
                            <div class="col-sm-12 col-md-12 col-lg-12 col-xs-12">
                                <div class="form-inline pembungkus-lokasi" style="float:left;">
                                    <label>Lokasi &nbsp;&nbsp;&nbsp;&nbsp;: </label>
                                    <div class="form-group">
                                        <label class="radio-inline">
                                            <input type="radio" name="optionLokasi" id="optionLokasi1" value="1" checked>HO
                                        </label>
                                        <label class="radio-inline">
                                            <input type="radio" name="optionLokasi" id="optionLokasi2" value="2">SITE
                                        </label>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="separator">&nbsp;</div>
                    <div class="separator">&nbsp;</div>
                    <div class="row">
                        <div class="col-md-2 col-sm-2 col-xs-3">
                            <div class="form-group">
                                <label>PT/SITE</label>
                                <div class="input-group custom-search-form">
                                    <input class="form-control" id="input-site-id" name="input-site-id" value="" style="cursor:pointer !important; background-color:white !important;" readonly="readonly">
                                    <span class="input-group-btn">
                                        <button id="btn-pt" class="btn btn-default btn-modal" type="button" url="<?php echo site_url('accounting/list_site'); ?>" label="PT/SITE" attr-option="1" attr-table="kode_pt#no_lokasi#area#nama_pt#option_level" attr-hidden="no_lokasi#option_level" attr-target="site_list">
                                            <i class="fa fa-chevron-down"></i>
                                        </button>
                                    </span>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-7 col-sm-7 col-xs-7">
                            <label>&nbsp;</label>
                            <div class="form-group">
                                <input class="form-control" readonly="readonly" id="input-site-name" value="">
                            </div>
                        </div>
                    </div>
                    <div class="separator">&nbsp;</div>
                </div>
            </div>
            <div class="row">&nbsp;</div>
            <div class="col-proses_detail_buyerxs-12" style="margin-top:20px; margin-left: 20px;">
                <div class="row table-responsive" id="table-row">
                    <table id="table-fixed" class="table table-bordered table-hover"  style="margin-bottom:-5px;">
                        <thead>
                            <tr>
                                <th>
                                    <input type="checkbox" id="check-all"/>
                                </th>
                                <th>&nbsp;</th>
                                <th>No.</th>
                                <th>No. NPK</th>
                                <th>&nbsp;</th>
                                <th>&nbsp;</th>
                            </tr>
                        </thead>
                        <tbody id="tbl-input-setup">
                            <tr index="0">
                                <td class="bottom">
                                    <input id="chk-box0" type="checkbox"/>
                                    <div id="flag0" value="1" class="flag"></div>
                                </td>
                                <td class="bottom"> 
                                    <button id="btn-dbsync0" type="button" class="btn btn-sync btn-sm">
                                        <p id="sync0" class="fa  fa-rotate-right" style="margin:0 0 0px;"></p>
                                        <p id="de-sync0" class="fa  fa-refresh" style="margin:0 0 0px;display:none;" ></p>
                                    </button>
                                </td>
                                <td class="bottom col-md-1 col-sm-1 col-xs-1">
                                    <input id="k_urut0"  name="kode[]" readonly="readonly" class="form-control" style="text-align:center;" maxlength="3" value="1">
                                </td>
                                <td class="col-md-2 col-sm-3 col-xs-3">
                                    <div class="input-group custom-search-form">
                                        <input class="form-control field-container" id="f_npk0" name="f_npk[]" readonly="readonly">
                                        <span class="input-group-btn">
                                            <button id="btn-fnpk0" class="btn btn-default" type="button">
                                                <i class="fa fa-chevron-down"></i>
                                            </button>
                                        </span>
                                    </div>
                                </td>
                                <td><input id="n_fnpk0" name="n_fnpk[]" class="form-control" readonly="readonly"></td>
                                <td><input id="n_fbagian0" name="n_fbagian[]" class="form-control" readonly="readonly"/></td>
                            </tr>
                            <tr>
                                <td class="top">&nbsp;</td>
                                <td class="top">&nbsp;</td>
                                <td class="top">&nbsp;</td>
                                <td>
                                    <div class="input-group custom-search-form">
                                        <input class="form-control field-container" id="s_npk0" name="s_npk[]" readonly="readonly"/>
                                        <span class="input-group-btn">
                                            <button id="btn-snpk0" class="btn btn-default" type="button">
                                                <i class="fa fa-chevron-down"></i>
                                            </button>
                                        </span>
                                    </div>
                                </td>
                                <td><input id="n_snpk0" name="n_snpk[]" class="form-control" readonly="readonly"/></td>
                                <td><input id="n_sbagian0" name="n_sbagian[]" class="form-control" readonly="readonly"/></td>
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
                    <button id='cetak-action' class="btn btn-primary btn-sm" url="<?php echo site_url("spk/cetak_authorisasi"); ?>/" style="margin-left:20px;" data-toggle="tooltip" data-placement="top" title="Cetak Ke Layar Data Buyer">
                        <p class="fa fa-file-text" style="margin:0 0 0px;"></p>
                    </button>
                    <button id="btn-simpan-double" toogle="disable" type="button" class="btn btn-primary btn-sm" data-toggle="tooltip" data-placement="top" title="Simpan Semua">
                        <p class="fa fa-save" style="margin:0 0 0px;"></p>
                    </button>
                </div>
                <div class="col-sm-3 col-md-4 col-lg-3 col-xs-4">
                    <button id="btn-hapus-detail" role="long" type="button" class="btn btn-danger btn-sm" style="background-color:#dd4b39;">Hapus Detail </button>
                    <button id="btn-batal-satuan" role="long" type="button" class="btn btn-warning btn-sm" style="background-color:#C26304;">Batal Simpan</button>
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