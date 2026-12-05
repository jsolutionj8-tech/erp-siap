
<!-- Page-Level Demo Scripts - Notifications - Use for reference -->
<script src="<?php echo base_url();?>js/main/global_modal.js"></script>
<script src="<?php echo base_url();?>js/main/global_component.js"></script>
<script src="<?php echo base_url();?>js/main/global_proses.js"></script>
<script>
// tooltip demo
$(document).ready(function() {    

    load_masking();

    $(document).on('click', '#global-sel-id tr' ,function() {
        var row = $(this).find('td').map(function() {
           return $(this).text();
        }).get();
        var modal = $('#global-sel-id').attr('modal');
        if (modal == 'site_list') {
            if (typeof row[3] !== "undefined") {
                $('#kode_pt').val($.trim(row[0]));
                $('#nama_pt').val($.trim(row[1]));
                $('#global-modal').modal('hide');
                load_data();
                load_masking();
            }
        }
    });
//end//
});

function load_masking(){
    $('input[id^="stok_awal"]').autoNumeric('init', {aSep: '.', aDec: ','});  
}

function reset_text_field(){
    $('#stok_awal_cpo').autoNumeric('set', '0');
    $('#stok_awal_kernel').autoNumeric('set', '0');
    $('#stok_awal_tbs_kg').autoNumeric('set', '0');
    $('#stok_awal_tbs_jjg').autoNumeric('set', '0');
}

function set_unreadonly(){
    $('#stok_awal_tbs_kg').attr("readonly",false);
    $('#stok_awal_tbs_jjg').attr("readonly",false);
    $('#stok_awal_cpo').attr("readonly",false);
    $('#stok_awal_kernel').attr("readonly",false);
    $('#btn-save').attr("disabled", false);
}

function set_readonly(){
    $('#tanggal').attr("readonly",true);
    $('#stok_awal_cpo').attr("readonly",true);
    $('#stok_awal_kernel').attr("readonly",true);
    $('#stok_awal_tbs_kg').attr("readonly",true);
    $('#stok_awal_tbs_jjg').attr("readonly",true);
    $('#btn-save').attr("disabled", true);
}

function load_data(){
    var kode_pt = $('#kode_pt').val();
    $.ajax({ // ajax call starts
        type : 'GET',
        url  : '<?php echo site_url("pabrik/get_setup_stok_awal_detail"); ?>/' + kode_pt, // JQuery loads serverside.php
        dataType: 'json', // Choosing a JSON datatype
        success: function(data) // Variable data contains the data we get from serverside
        {   
            if(data.header.kode_pt == 'undefined') {
                reset_text_field();
            } else {
                jAlert('Data Sudah Diinput', 'Pemberitahuan');
                $('#tanggal').val(data.tanggal);
                $('#stok_awal_cpo').autoNumeric('set', data.header.stok_awal_cpo);
                $('#stok_awal_kernel').autoNumeric('set', data.header.stok_awal_kernel);
                $('#stok_awal_tbs_jjg').autoNumeric('set', data.header.stok_awal_tbs_jjg);
                $('#stok_awal_tbs_kg').autoNumeric('set', data.header.stok_awal_tbs_kg);
                set_readonly();
                $('#btn-delete').show();
            }
        },
        error: function (jqXHR, textStatus, errorThrown)
        {
            reset_text_field();
            set_unreadonly();
        }
    });
}

</script>
<h1 class="page-header">Setup Stok Awal Produksi</h1>
<h5><a href="<?php echo site_url('pabrik');?>">Pabrik</a> / Setup Stok Awal Produksi</h5>
<div class="panel panel-default">
    <div class="panel-heading header-container">
        <div class="row">
            <div class="col-sm-12 col-md-12 col-lg-12 col-xs-12">
                <div class="form-inline">
                    <center>
                        <label style="font-size:24px;" class="header-label">Setup Stok Awal Produksi</label>
                    </center>
                </div>
            </div>
        </div>
    </div>
    <div class="panel-body">
        <div class="backdrop"></div><div class="modals"><img src="<?php echo base_url();?>/img/loading.gif" alt="" title="" /></div>
        <form role="form" method="POST" action="<?php echo site_url('pabrik/proses_stok_awal_detail'); ?>"  method="POST" class="form-submit" name="" sync="sync">
            <div class="row-fluid">
                <!--##-->
                <div id="top-modul">
                    <input id="modul" value="setup" style="display:none;"/>
                    <input id="method" name="method" value="insert:all" style="display:none;"/>
                </div>
                <div id="head-modul">
                    <!--MID COL-->
                    <div class="col-sm-12 col-md-12 col-lg-12 col-xs-12">
                        <div class="row">
                            <div class="col-sm-2 col-md-3 col-lg-2 col-xs-5">
                                <div class="form-group">
                                    <label>Kode PT/Site</label>
                                    <div class="input-group custom-search-form">
                                        <input class="form-control" id="kode_pt" name="kode_pt" readonly="readonly" value="<?php if(isset($kode_pt)){ echo $kode_pt; } ?>">
                                        <span class="input-group-btn">
                                            <button id="btn-pt" class="btn btn-default btn-modal" type="button" url="<?php echo site_url('accounting/list_site'); ?>" label="PT/SITE" attr-option="1" attr-table="kode_pt#no_lokasi#area#nama_pt#option_level" attr-hidden="no_lokasi#option_level" attr-target="site_list" >
                                                <i class="fa fa-chevron-down"></i>
                                            </button>
                                        </span>
                                    </div>
                                </div>
                            </div>
                            <div class="col-sm-4 col-md-4 col-lg-4 col-xs-7">
                                <label>&nbsp;</label>
                                <div class="form-group">
                                    <input class="form-control n_need" readonly="readonly" id="nama_pt" value="">
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-sm-2 col-md-3 col-lg-2 col-xs-5">
                                <label>Tanggal</label>
                                <div class="form-group">
                                    <input class="form-control datetime" readonly="readonly" id="tanggal" name="tanggal" value="<?php echo date('d/m/Y'); ?>">
                                </div>
                            </div>
                        </div>
                        <div style="margin-top:10px" class="row">
                            <div class="col-sm-2 col-md-2 col-lg-2 col-xs-4">
                                <label>Stok Awal TBS (Jjg)</label>
                                <input class="form-control" id="stok_awal_tbs_jjg" name="stok_awal_tbs_jjg" value="0"/>
                            </div>
                            <div class="col-sm-2 col-md-2 col-lg-2 col-xs-4">
                                <label>(Kg)</label>
                                <input class="form-control" id="stok_awal_tbs_kg" name="stok_awal_tbs_kg" value="0"/> 
                            </div>
                        </div>
                        <div style="margin-top:10px" class="row">
                            <div class="col-sm-2 col-md-3 col-lg-2 col-xs-4">
                                <label>Stok Awal CPO (Kg)</label>
                                <div class="form-group">
                                    <input class="form-control" id="stok_awal_cpo" name="stok_awal_cpo" value="0">
                                </div>
                            </div>
                        </div>
                        <div style="margin-top:10px" class="row">
                            <div class="col-sm-2 col-md-3 col-lg-2 col-xs-4">
                                <label>Stok Awal Kernel (Kg)</label>
                                <div class="form-group">
                                    <input class="form-control" id="stok_awal_kernel" name="stok_awal_kernel" value="0">
                                </div>
                            </div>
                        </div>
                    </div>
                    <!--end-->
                </div>
            </div>
            <div class="row">&nbsp;</div>
            <div style="margin-top:15px;margin-left:2px" class="row button-container">
                <div class="col-sm-9 col-md-8 col-lg-9 col-xs-9">
                    <button id="btn-save" type="button" class="btn btn-primary btn-sm">
                        <i class="fa fa-save"></i> Simpan
                    </button>
                    <button style="display:none" id="btn-delete" type="button" class="btn btn-danger btn-sm" url="<?php echo site_url('pabrik/setup_stok_awal_produksi'); ?>" data-toggle="tooltip" data-placement="top" title="Hapus Data" attr-data="#kode_pt,#tanggal">
                        <i class="fa fa-trash-o" style="margin:0 0 0px;"></i> Hapus
                    </button>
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