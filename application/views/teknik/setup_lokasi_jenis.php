<!-- untuk commit -->
<!-- Page-Level Demo Scripts - Notifications - Use for reference -->
<script type="text/javascript">
var u_site = '<?php echo site_url("payroll/getSiteList"); ?>';
</script>

<script src="<?php echo base_url();?>js/main/pabrik_addons.js"></script>
<script src="<?php echo base_url();?>js/main/main_pabrik.js"></script>
<script>
// tooltip demo
$(document).ready(function() {    
    $(document).on('click',"input[id^='optionStatus']" ,function() {
        var kode_pt = $('#kode_pt').val();
        var kode_komoditi = $('#kode_komoditi').val();
        if (kode_pt != '' && kode_komoditi != '') {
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
                $('#kode_pt').val($.trim(row[0]));
                $('#nama_pt').val($.trim(row[1]));
                var kode_komoditi = $('#kode_komoditi').val();
                if (kode_komoditi != '') {
                    load_data();
                };
                $('#global-modal').modal('hide');
            }
        }else if (modal == 'komoditi_list') {
            if (typeof row[0] !== "undefined") {
                $('#kode_komoditi').val($.trim(row[0]));
                $('#nama_komoditi').val($.trim(row[1]));
                var kode_pt = $('#kode_pt').val();
                if (kode_pt != '') {
                    load_data();
                };
                $('#global-modal').modal('hide');
            }
        }
    });
//end//
});


function append_table(x,data){
    $('#tbl-input-setup').append('<tr index="'+x+'">'
        +'<td><input id="chk-box'+x+'" type="checkbox"/></td>'
        +'<td>'
            +'<input id="kode_prev'+x+'" name="kode[]"  value="'+data[0]+'" class="main form-control width-120 centering">'
        +'</td>'
        +'<td><input id="nama_prev'+x+'" name="nama[]" value="'+data[1]+'"  class="form-control width-340"></td>'
    +'</tr>');
}

function add_row(){
    var len = $('#tbl-input-setup tr:last').closest('tr').attr('index');
    var i = parseInt(len) + 1;
    var jum = parseInt(i)+1;

    var data = ['-','-'];
    append_table(i,data);

    $('#jml').html('Jumlah Baris :'+jum);
}

function reset_data(){
    $('#tbl-input-setup').html("");
    var data = ['-','-'];
    append_table(0,data);

    $('#jml').html('Jumlah Baris :'+1);
}

function load_data(){
    var kode_pt = $('#kode_pt').val();
    var kode_komoditi = $('#kode_komoditi').val();
    var status = $('input[id^="optionStatus"]:checked').val();

    var url = '<?php echo site_url("teknik/get_setup_lokasi_jenis"); ?>';
    var param = $.param({ 'kode_pt' :  kode_pt, 'kode_komoditi': kode_komoditi, 'status': status});
    
    if (kode_pt.length == 0 && kode_komoditi.length == 0) {
        return false;
    };

    $.ajax({ // ajax call starts
        type : 'POST',
        url: url, // JQuery loads serverside.php
        dataType: 'json', // Choosing a JSON datatype
        data: param,
        success: function(data) // Variable data contains the data we get from serverside
        {   
            var n = data.data.length;
            if (n != 0) {
                $('#tbl-input-setup').html("");
                $.each(data.data, function(i,row){
                    var _data = [$.trim(row.kode_prev),
                                $.trim(row.nama_prev)];

                    append_table(i,_data);
                }); 
                $('#jml').html('Jumlah Baris :'+n);
            }else{
                jAlert('DATA KOSONG!','Warning');
                reset_data();
            }
        }
    });
}
</script>
<h1 class="page-header">Setup Lokasi / Station</h1>
<h5><a href="<?php echo site_url('teknik');?>">Teknik</a> /Setup Lokasi / Station</h5>
<div class="panel panel-default">
    <div class="panel-heading header-container">
        <div class="row">
            <div class="col-sm-12 col-md-12 col-lg-12 col-xs-12">
                <div class="form-inline">
                    <center>
                        <label style="font-size:24px;" class="header-label">Setup Lokasi / Station</label>
                    </center>
                </div>
            </div>
        </div>
    </div>
    <div class="panel-body">
        <div class="backdrop"></div><div class="modals"><img src="<?php echo base_url();?>/img/loading.gif" alt="" title="" /></div>
        <form role="form" method="POST" action="<?php echo site_url('teknik/proses_setup_lokasi_jenis'); ?>"  method="POST" class="form-submit" name="" sync="sync">
            <div class="row-fluid">
                <!--##-->
                <div id="top-modul">
                    <input id="modul" value="setup" style="display:none;"/>
                    <input id="h_flag" value="1" style="display:none;"/>
                    <input id="method" name="method" value="insert:all" style="display:none;"/>
                    <input id="u_delete" style="display:none;" value="<?php echo site_url("teknik/setup_lokasi_jenis"); ?>">
                </div>
                <div id="head-modul">
                    <!--MID COL-->
                    <div class="col-sm-12 col-md-12 col-lg-12 col-xs-12">
                        <div class="row">
                            <div class="col-sm-2 col-md-3 col-lg-2 col-xs-2">
                                <div class="form-group">
                                    <label>Kode PT</label>
                                    <div class="input-group custom-search-form">
                                        <input class="form-control" id="kode_pt" name="kode_pt" readonly="readonly">
                                        <span class="input-group-btn">
                                            <button id="btn-site" class="btn btn-default" type="button">
                                                <i class="fa fa-chevron-down"></i>
                                            </button>
                                        </span>
                                    </div>
                                </div>
                            </div>
                            <div class="col-sm-10 col-md-9 col-lg-10 col-xs-10">
                                <label>&nbsp;</label>
                                <div class="form-group">
                                    <input class="form-control n_need" readonly="readonly" id="nama_pt">
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-sm-2 col-md-3 col-lg-2 col-xs-2">
                                <div class="form-group">
                                    <label>Komoditi</label>
                                    <div class="input-group custom-search-form">
                                        <input class="form-control" id="kode_komoditi" name="kode_komoditi" readonly="readonly">
                                        <span class="input-group-btn">
                                            <button id="btn-komoditi" class="btn btn-default" type="button">
                                                <i class="fa fa-chevron-down"></i>
                                            </button>
                                        </span>
                                    </div>
                                </div>
                            </div>
                            <div class="col-sm-10 col-md-9 col-lg-10 col-xs-10">
                                <label>&nbsp;</label>
                                <div class="form-group">
                                    <input class="form-control n_need" readonly="readonly" id="nama_komoditi">
                                </div>
                            </div>
                        </div>
                        <div class="col-sm-12 col-md-12 col-lg-12 col-xs-12">
                        <div class="pembungkus" style="margin-top:12px;margin-left:-16px;display:none;">
                            <div class="row">
                                <div class="col-sm-8 col-md-8 col-lg-8 col-xs-8">
                                    <div class="form-inline pembungkus-lokasi">
                                        <label style="margin-left:20px;color:red;">Status : </label>
                                        <div class="form-group">
                                            <label class="radio-inline">
                                                <input type="radio" name="optionStatus" id="optionStatus1" value="1">Mesin Pabrik
                                            </label>
                                            <label class="radio-inline">
                                                <input type="radio" name="optionStatus" id="optionStatus2" value="2" checked>Alat Berat & Kendaraan
                                            </label>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="separator">&nbsp;</div>
                    </div>
                    </div>
                    <!--end-->
                </div>
            </div>
            <div class="row">&nbsp;</div>
            <div class="col-sm-12 col-md-12 col-lg-12 col-xs-12" style="margin-top:20px;margin-left:15px;">
                <div class="row" id="table-row">
                    <table id="table-fixed" class="table table-bordered table-hover"  style="margin-bottom:-5px;">
                        <thead>
                            <tr>
                                <th style="width:10px;">
                                    <input type="checkbox" id="check-all"/>
                                </th>
                                <th>Kode</th>
                                <th>&nbsp;</th>
                            </tr>
                        </thead>
                        <tbody id="tbl-input-setup">
                            <tr index="0">
                                <td><input id="chk-box0" type="checkbox"/></td>
                                <td><input id="kode_prev0 primary" name="kode[]"  value="-" class="main form-control width-120 centering"></td>
                                <td><input id="nama_prev0" name="nama[]" value="-" class="form-control width-340"></td>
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
            <div class="row button-container">
                <div class="col-sm-9 col-md-8 col-lg-9 col-xs-9">
                    <button id="btn-add" type="button" class="btn btn-primary btn-sm" >
                        <p class="fa fa-plus" style="margin:0 0 0px;"></p>
                    </button>
                    <button id="btn-clean" type="button" class="btn btn-primary btn-sm" style="margin-right:20px;">
                        <p class="fa fa-minus" style="margin:0 0 0px;"></p>
                    </button>
                    
                    <button id='btn-report' tipe="1" url="<?php echo site_url("teknik/cetak_setup_lokasi_jenis"); ?>/" type="button" class="btn btn-primary btn-sm" data-toggle="tooltip" data-placement="top" title="Cetak Ke Layar Lokasi Jenis">
                        <p class="fa fa-file-text" style="margin:0 0 0px;"></p>
                    </button>
                    <button id="btn-save" type="button" class="btn btn-primary btn-sm">
                        <p class="fa fa-save" style="margin:0 0 0px;"></p>
                    </button>
                    <button id="btn-destroy" type="button" class="btn btn-danger btn-sm">Delete</button>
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