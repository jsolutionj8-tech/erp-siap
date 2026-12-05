<!-- untuk commit -->
<!-- Page-Level Demo Scripts - Notifications - Use for reference -->
<script src="<?php echo base_url();?>js/main/global_modal.js"></script>
<script src="<?php echo base_url();?>js/main/global_component.js"></script>
<script src="<?php echo base_url();?>js/main/global_proses.js"></script>
<script>
$(document).ready(function() {

    $(document).on('click',"input[id^='optionLokasi']" ,function() {
        // var kode_pt = $('#kode_pt').val();
        // if (kode_pt != "") {
        //     load_data();
        // }
        $('#kode_pt').val("");
        $('#nama_pt').val("");
        for (var i = 1; i <= 7; i++) {
            $('#kode_npk'+i).val("");
            $('#nama_npk'+i).val("");
        } 
    });

    $(document).on('click', '#global-sel-id tr' ,function() {
        var row = $(this).find('td').map(function() {
           return $(this).text();
        }).get();

        var modal = $('#global-sel-id').attr('modal');
        if (modal == 'site_list') {
            if (typeof row[3] !== "undefined" && row[2] != "") {
                $('#kode_pt').val($.trim(row[0]));
                get_site_name('<?php echo site_url("accounting/get_accounting_pt_name"); ?>',$.trim(row[0]),$.trim(row[1]));
                $('#no_lokasi').val($.trim(row[2]))
                $('#global-modal').modal('hide');
                load_data();
            }
        }else if (modal.indexOf('list_npk') >= 0) {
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
    var domisili = $('input[id^="optionLokasi"]:checked').val();
    var param = $.param({ 'kode_pt' : kode_pt, 'domisili' : domisili });
    var url = '<?php echo site_url("inventory/get_authorisasi"); ?>';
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
                $.each(data.data, function(i,row){

                    $('#kode_npk1').val($.trim(row.npk_request));
                    $('#nama_npk1').val($.trim(row.nama_request));

                    $('#kode_npk2').val($.trim(row.npk_gudang));
                    $('#nama_npk2').val($.trim(row.nama_gudang));

                    $('#kode_npk3').val($.trim(row.npk_ktu));
                    $('#nama_npk3').val($.trim(row.nama_ktu));

                    $('#kode_npk4').val($.trim(row.npk_mng));
                    $('#nama_npk4').val($.trim(row.nama_mng));

                    $('#kode_npk5').val($.trim(row.npk_fc));
                    $('#nama_npk5').val($.trim(row.nama_fc));

                    $('#kode_npk6').val($.trim(row.npk_gm));
                    $('#nama_npk6').val($.trim(row.nama_gm));

                    $('#kode_npk7').val($.trim(row.npk_dir));
                    $('#nama_npk7').val($.trim(row.nama_dir)); 
                });
            }else{
                for (var i = 1; i <= 7; i++) {
                    $('#kode_npk'+i).val("");
                    $('#nama_npk'+i).val("");
                } 
                jAlert('Data authorisasi kosong!', 'Warning');
            }
        }
    }); 
}

function complete_transaction(){
    jAlert('Data berhasil disimpan!','Warning');
}

</script>

<h1 class="page-header">Authorisasi</h1>
<h5><a href="<?php echo site_url('inventory');?>">Inventory</a> / Authorisasi</h5>
<div class="panel panel-default">
    <div class="panel-heading header-container">
        <div class="row">
            <div class="col-sm-12 col-md-12 col-lg-12 col-xs-12">
                <div class="form-inline">
                    <center>
                        <label style="font-size:24px;" class="header-label">Authorisasi</label>
                        <div class="form-group">
                            <div id="blok-key" class="col-sm-2 col-md-2 col-lg-2 col-xs-2" style="display:none;">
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
        <form role="form" method="POST" action="<?php echo site_url('inventory/insert_detail_authorisasi'); ?>"  method="POST" class="form-submit" name="" sync="sync">
            <div class="col-sm-12 col-md-12 col-lg-12 col-xs-12">
                <div class="col-sm-12 col-md-12 col-lg-12 col-xs-12">
                    <div class="pembungkus">
                        <div class="row">
                            <div class="col-sm-12 col-md-12 col-lg-12 col-xs-12">
                                <div class="form-inline pembungkus-lokasi" style="float:left;">
                                    <label>Domisili &nbsp;&nbsp;&nbsp;&nbsp;: </label>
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
                </div>

                <div class="row">
                    <div class="col-sm-3 col-md-3 col-lg-3 col-xs-3">
                        <div class="form-group">
                            <label>PT/SITE</label>
                            <div class="input-group custom-search-form">
                                <input class="form-control" id="kode_pt" name="kode_pt" readonly="readonly">
                                <input class="n_need form-control" id="no_lokasi" style="display:none;">
                                <span class="input-group-btn">
                                    <button id="btn-pt" class="btn btn-default btn-modal" type="button" url="<?php echo site_url('accounting/list_site'); ?>" label="PT/SITE" attr-option="1" attr-table="kode_pt#no_lokasi#area#nama_pt#option_level" attr-hidden="no_lokasi#option_level" attr-target="site_list">
                                        <i class="fa fa-chevron-down"></i>
                                    </button>
                                </span>
                            </div>
                        </div>
                    </div>
                    <div class="col-sm-9 col-md-9 col-lg-9 col-xs-9">
                        <label>&nbsp;</label>
                        <div class="form-group">
                            <input class="form-control" readonly="readonly" id="nama_pt" value="<?php if(isset($site['nama_pt'])){ echo $site['nama_pt']; } ?>">
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-sm-3 col-md-3 col-lg-3 col-xs-3">
                        <div class="form-group">
                            <label>Request</label>
                            <div class="input-group custom-search-form">
                                <input class="form-control" id="kode_npk1" name="kode_npk1" readonly="readonly">
                                <span class="input-group-btn">
                                    <button id="btn-npk1" class="btn btn-default btn-modal" type="button" url="<?php echo site_url('payroll/get_biodata_short'); ?>" label="LIST NPK" attr-required="#kode_pt,input[name='optionLokasi']" attr-coloumn="kode_pt" attr-table="no_npk#nama" attr-target="list_npk1" attr-param="util_auth=1">
                                        <i class="fa fa-chevron-down"></i>
                                    </button>
                                </span>
                            </div>
                        </div>
                    </div>
                    <div class="col-sm-9 col-md-9 col-lg-9 col-xs-9">
                        <label>&nbsp;</label>
                        <div class="form-group">
                            <input class="form-control" readonly="readonly" id="nama_npk1">
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-sm-3 col-md-3 col-lg-3 col-xs-3">
                        <div class="form-group">
                            <label>Gudang</label>
                            <div class="input-group custom-search-form">
                                <input class="form-control" id="kode_npk2" name="kode_npk2" readonly="readonly">
                                <span class="input-group-btn">
                                    <button id="btn-npk2" class="btn btn-default btn-modal" type="button" url="<?php echo site_url('payroll/get_biodata_short'); ?>" label="LIST NPK" attr-required="#kode_pt,input[name='optionLokasi']" attr-coloumn="kode_pt" attr-table="no_npk#nama" attr-target="list_npk2" attr-param="util_auth=1">
                                        <i class="fa fa-chevron-down"></i>
                                    </button>
                                </span>
                            </div>
                        </div>
                    </div>
                    <div class="col-sm-9 col-md-9 col-lg-9 col-xs-9">
                        <label>&nbsp;</label>
                        <div class="form-group">
                            <input class="form-control" readonly="readonly" id="nama_npk2">
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-sm-3 col-md-3 col-lg-3 col-xs-3">
                        <div class="form-group">
                            <label>KTU</label>
                            <div class="input-group custom-search-form">
                                <input class="form-control" id="kode_npk3" name="kode_npk3" readonly="readonly">
                                <span class="input-group-btn">
                                    <button id="btn-npk3" class="btn btn-default btn-modal" type="button" url="<?php echo site_url('payroll/get_biodata_short'); ?>" label="LIST NPK" attr-required="#kode_pt,input[name='optionLokasi']" attr-coloumn="kode_pt" attr-table="no_npk#nama" attr-target="list_npk3" attr-param="util_auth=1">
                                        <i class="fa fa-chevron-down"></i>
                                    </button>
                                </span>
                            </div>
                        </div>
                    </div>
                    <div class="col-sm-9 col-md-9 col-lg-9 col-xs-9">
                        <label>&nbsp;</label>
                        <div class="form-group">
                            <input class="form-control" readonly="readonly" id="nama_npk3">
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-sm-3 col-md-3 col-lg-3 col-xs-3">
                        <div class="form-group">
                            <label>Manager</label>
                            <div class="input-group custom-search-form">
                                <input class="form-control" id="kode_npk4" name="kode_npk4" readonly="readonly">
                                <span class="input-group-btn">
                                    <button id="btn-npk4" class="btn btn-default btn-modal" type="button" url="<?php echo site_url('payroll/get_biodata_short'); ?>" label="LIST NPK" attr-required="#kode_pt,input[name='optionLokasi']" attr-coloumn="kode_pt" attr-table="no_npk#nama" attr-target="list_npk4" attr-param="util_auth=1">
                                        <i class="fa fa-chevron-down"></i>
                                    </button>
                                </span>
                            </div>
                        </div>
                    </div>
                    <div class="col-sm-9 col-md-9 col-lg-9 col-xs-9">
                        <label>&nbsp;</label>
                        <div class="form-group">
                            <input class="form-control" readonly="readonly" id="nama_npk4">
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-sm-3 col-md-3 col-lg-3 col-xs-3">
                        <div class="form-group">
                            <label>Financial</label>
                            <div class="input-group custom-search-form">
                                <input class="form-control" id="kode_npk5" name="kode_npk5" readonly="readonly">
                                <span class="input-group-btn">
                                    <button id="btn-npk5" class="btn btn-default btn-modal" type="button" url="<?php echo site_url('payroll/get_biodata_short'); ?>" label="LIST NPK" attr-required="#kode_pt,input[name='optionLokasi']" attr-coloumn="kode_pt" attr-table="no_npk#nama" attr-target="list_npk5" attr-param="util_auth=1">
                                        <i class="fa fa-chevron-down"></i>
                                    </button>
                                </span>
                            </div>
                        </div>
                    </div>
                    <div class="col-sm-9 col-md-9 col-lg-9 col-xs-9">
                        <label>&nbsp;</label>
                        <div class="form-group">
                            <input class="form-control" readonly="readonly" id="nama_npk5">
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-sm-3 col-md-3 col-lg-3 col-xs-3">
                        <div class="form-group">
                            <label>GM</label>
                            <div class="input-group custom-search-form">
                                <input class="form-control" id="kode_npk6" name="kode_npk6" readonly="readonly">
                                <span class="input-group-btn">
                                    <button id="btn-npk6" class="btn btn-default btn-modal" type="button" url="<?php echo site_url('payroll/get_biodata_short'); ?>" label="LIST NPK" attr-required="#kode_pt,input[name='optionLokasi']" attr-coloumn="kode_pt" attr-table="no_npk#nama" attr-target="list_npk6" attr-param="util_auth=1">
                                        <i class="fa fa-chevron-down"></i>
                                    </button>
                                </span>
                            </div>
                        </div>
                    </div>
                    <div class="col-sm-9 col-md-9 col-lg-9 col-xs-9">
                        <label>&nbsp;</label>
                        <div class="form-group">
                            <input class="form-control" readonly="readonly" id="nama_npk6">
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-sm-3 col-md-3 col-lg-3 col-xs-3">
                        <div class="form-group">
                            <label>Direktur</label>
                            <div class="input-group custom-search-form">
                                <input class="form-control" id="kode_npk7" name="kode_npk7" readonly="readonly">
                                <span class="input-group-btn">
                                    <button id="btn-npk7" class="btn btn-default btn-modal" type="button" url="<?php echo site_url('payroll/get_biodata_short'); ?>" label="LIST NPK" attr-required="#kode_pt,input[name='optionLokasi']" attr-coloumn="kode_pt" attr-table="no_npk#nama" attr-target="list_npk7" attr-param="util_auth=1">
                                        <i class="fa fa-chevron-down"></i>
                                    </button>
                                </span>
                            </div>
                        </div>
                    </div>
                    <div class="col-sm-9 col-md-9 col-lg-9 col-xs-9">
                        <label>&nbsp;</label>
                        <div class="form-group">
                            <input class="form-control" readonly="readonly" id="nama_npk7">
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-sm-6 col-md-6 col-lg-6 col-xs-6">
                        <button id="btn-save" toogle="disable" type="button" class="btn btn-primary btn-sm" data-toggle="tooltip" data-placement="top" title="Simpan Semua" attr-coloumn="kode_pt">
                            <p class="fa fa-save" style="margin:0 0 0px;"></p>
                        </button>
                    </div>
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
                    <table  class="table table-hover" id="global-sel-id">
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- /.modal -->