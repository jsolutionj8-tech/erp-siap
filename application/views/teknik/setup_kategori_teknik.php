<!-- untuk commit -->
<!-- Page-Level Demo Scripts - Notifications - Use for reference -->
<script type="text/javascript">
var u_site = '<?php echo site_url("payroll/getSiteList"); ?>';
var u_pekerjaan = '<?php echo site_url("teknik/get_setup_pekerjaan"); ?>';
</script>

<script src="<?php echo base_url();?>js/main/pabrik_addons.js"></script>
<script src="<?php echo base_url();?>js/main/main_pabrik.js"></script>
<script>
// tooltip demo
$(document).ready(function() {

    $(document).on('change',"input[id^='kode_kategori']" ,function() {
        var kode_pt = $("#kode_pt").val();
        var kode_kategori = $("#kode_kategori").val();
        var param = $.param({ 'kode_pt' :  kode_pt, 'kode_kategori' : kode_kategori });
        if (kode_kategori == '*') {
            $(this).val('');
            return false;
        };

        if (kode_kategori.length > 2) {
            jAlert('MAXIMAL KODE 2 DIGIT!','WARNING');
            $(this).val('');
            return false;
        };

        $.ajax({ // ajax call starts
            type : 'POST',
            url: '<?php echo site_url("teknik/get_setup_kategori_teknik"); ?>', // JQuery loads serverside.php
            dataType: 'json', // Choosing a JSON datatype
            data: param,
            success: function(data) // Variable data contains the data we get from serverside
            {   
                var n = data.data.length;
                if (n != 0) {
                    jAlert("KODE KATEGORI SUDAH DIPAKAI!","Warning");
                    $('#kode_kategori').val('');
                    reset_data();
                    return false;
                }
            }
        });
    });

    $(document).on('click',"button[id^='btn-kode']" ,function() {
        showAllrow("global-sel-id");
        var kode_pt = $("#kode_pt").val();

        if (kode_pt.length == 0)  {
            jAlert('KODE PT KOSONG!','Warning');
            return false;
        };

        var btn = $(this).attr('id');
        var param = $.param({ 'kode_pt' :  kode_pt, 'kode_group' : '' });
        var index = $(this).closest('tr').attr('index');

        $.ajax({ // ajax call starts
            type : 'POST',
            url: '<?php echo site_url("teknik/get_setup_preventif_detail"); ?>', // JQuery loads serverside.php
            dataType: 'json', // Choosing a JSON datatype
            data: param,
            success: function(data) // Variable data contains the data we get from serverside
            {   
                var n = data.data.length;
                if (n != 0) {
                    $('#global-modal-label').text('KODE LIST');
                    $('#global-sel-id').html('');
                    $('#global-sel-id').append('<tbody>');
                    var html = "";
                    $.each(data.data, function(i,row){
                        html += '<tr>';
                        html += "<td>"+$.trim(row.kode_prev)+"</td>";
                        html += "<td>"+$.trim(row.nama_prev)+"</td>";
                        html += "</tr>"; 
                    });
                    
                    $('#global-sel-id').attr('modal','kode_list'+index);
                    
                    $('#global-sel-id').append(html);
                    $('#global-sel-id').append('</tbody>');
                    $('#global-modal').modal('show');
                    
                }else{
                    jAlert('LIST KODE KOSONG!', 'Warning');
                }
            }
        });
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
                $('#kode_kategori').val('');
                $('#nama_kategori').val('');
                $('#global-modal').modal('hide');
            }
        }else if (modal.indexOf('pekerjaan_list') >= 0) {
            if (typeof row[0] !== "undefined") {
                var index = modal.replace('pekerjaan_list','');
                $('#kode_id'+index).val($.trim(row[0]));
                $('#global-modal').modal('hide'); 
            }
        }else if (modal.indexOf('kode_list') >= 0) {
            if (typeof row[0] !== "undefined") {
                var index = modal.replace('kode_list','');
                $('#kode_prev'+index).val($.trim(row[0]));
                $('#nama_prev'+index).val($.trim(row[1]));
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
                        +'<div class="input-group custom-search-form">'
                            +'<input id="kode_prev'+x+'" name="kode[]" class="main form-control field-container width-100" readonly="readonly" value="'+data[0]+'" >'
                            +'<span class="input-group-btn">'
                                +'<button id="btn-kode'+x+'" class="btn btn-default" type="button">'
                                    +'<i class="fa fa-chevron-down"></i>'
                                +'</button>'
                            +'</span>'
                        +'</div>'
                    +'</td>'
                    +'<td><input id="nama_prev'+x+'" name="nama[]" value="'+data[1]+'"  class="form-control width-340" readonly="readonly"></td>'
                    +'<td>'
                        +'<div class="input-group custom-search-form">'
                            +'<input id="kode_id'+x+'" name="kode_id[]" class="form-control field-container width-100" readonly="readonly" value="'+data[2]+'">'
                            +'<span class="input-group-btn">'
                                +'<button id="btn-pekerjaan'+x+'" class="btn btn-default" type="button">'
                                    +'<i class="fa fa-chevron-down"></i>'
                                +'</button>'
                            +'</span>'
                        +'</div>'
                    +'</td>'
                    +'<td><input id="hari'+x+'" name="hari[]" value="'+data[3]+'"  class="form-control width-80"></td>'
                    +'<td><input id="hour'+x+'" name="hour[]" value="'+data[4]+'"  class="form-control width-100"></td>'
                    +'<td><input id="man'+x+'" name="man[]" value="'+data[5]+'"  class="form-control width-80"></td>'
                +'</tr>');
}

function add_row(){
    var len = $('#tbl-input-setup tr:last').closest('tr').attr('index');
    var i = parseInt(len) + 1;
    var jum = parseInt(i)+1;

    var data = ['-','-','-','1','00:00','1'];
    append_table(i,data);

    $('#jml').html('Jumlah Baris :'+jum);
}

function reset_data(){
    $('#tbl-input-setup').html("");
    var data = ['-','-','-','1','00:00','1'];
    append_table(0,data);

    $('#jml').html('Jumlah Baris :'+1);
}
</script>
<h1 class="page-header">Setup Maintenance Teknik</h1>
<h5><a href="<?php echo site_url('teknik');?>">Teknik</a> /Setup Maintenance Teknik</h5>
<div class="panel panel-default">
    <div class="panel-heading header-container">
        <div class="row">
            <div class="col-sm-12 col-md-12 col-lg-12 col-xs-12">
                <div class="form-inline">
                    <center>
                        <label style="font-size:24px;" class="header-label">Setup Maintenance Teknik</label>
                    </center>
                </div>
            </div>
        </div>
    </div>
    <div class="panel-body">
        <div class="backdrop"></div><div class="modals"><img src="<?php echo base_url();?>/img/loading.gif" alt="" title="" /></div>
        <form role="form" method="POST" action="<?php echo site_url('teknik/proses_setup_kategori_teknik'); ?>"  method="POST" class="form-submit" name="" sync="sync">
            <div class="row-fluid">
                <!--##-->
                <div id="top-modul">
                    <input id="modul" value="setup" style="display:none;"/>
                    <input id="h_flag" value="1" style="display:none;"/>
                    <input id="method" name="method" value="insert:all" style="display:none;"/>
                    <input id="u_delete" style="display:none;" value="<?php echo site_url("teknik/detail_kategori_teknik"); ?>">
                </div>
                <div id="head-modul">
                    <!--MID COL-->
                    <div class="col-sm-12 col-md-12 col-lg-12 col-xs-12">
                        <div class="row">
                            <div class="col-sm-2 col-md-3 col-lg-2 col-xs-2">
                                <div class="form-group">
                                    <label>Kode PT</label>
                                    <div class="input-group custom-search-form">
                                        <input class="form-control" id="kode_pt" name="kode_pt" readonly="readonly" value="<?php if(isset($kode_pt)){ echo $kode_pt; } ?>">
                                        <span class="input-group-btn">
                                            <button id="btn-site" class="btn btn-default" type="button" <?php if(isset($kode_pt)){ echo "disabled='disabled'"; } ?>>
                                                <i class="fa fa-chevron-down"></i>
                                            </button>
                                        </span>
                                    </div>
                                </div>
                            </div>
                            <div class="col-sm-10 col-md-9 col-lg-10 col-xs-10">
                                <label>&nbsp;</label>
                                <div class="form-group">
                                    <input class="form-control n_need" readonly="readonly" id="nama_pt" value="<?php if(isset($nama_pt)){ echo $nama_pt; } ?>">
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-sm-2 col-md-2 col-lg-2 col-xs-2">
                                <label>Kategori</label>
                                <div class="form-group">
                                    <input class="form-control" id="kode_kategori" name="kode_kategori" value="<?php if(isset($kode_kategori)){ echo $kode_kategori; } ?>" <?php if(isset($kode_kategori)){ echo "disabled='disabled'"; } ?>>
                                </div>
                            </div>
                            <div class="col-sm-6 col-md-6 col-lg-6 col-xs-6">
                                <label>&nbsp;</label>
                                <div class="form-group">
                                    <input class="form-control" id="nama_kategori" name="nama_kategori" value="<?php if(isset($nama_kategori)){ echo $nama_kategori; } ?>" <?php if(isset($kode_kategori)){ echo "disabled='disabled'"; } ?>>
                                </div>
                            </div>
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
                                <th>ID</th>
                                <th>Hari</th>
                                <th>Hour</th>
                                <th>Man</th>
                            </tr>
                        </thead>
                        <tbody id="tbl-input-setup">
                            <?php if (isset($countDetail) && $countDetail > 0) { ?>
                            <?php foreach ($detail as $key => $value) { ?>
                            <tr index="<?php echo $key; ?>">
                                <td><input id="chk-box<?php echo $key; ?>" type="checkbox"/></td>
                                <td>
                                    <div class="input-group custom-search-form">
                                        <input id="kode_prev<?php echo $key; ?>" name="kode[]" class="main form-control field-container width-100" readonly="readonly" value="<?php echo $value->kode_maintenance; ?>">
                                        <span class="input-group-btn">
                                            <button id="btn-kode<?php echo $key; ?>" class="btn btn-default" type="button">
                                                <i class="fa fa-chevron-down"></i>
                                            </button>
                                        </span>
                                    </div>
                                </td>
                                <td><input id="nama_prev<?php echo $key; ?>" name="nama[]" value="<?php echo $value->nama_maintenance; ?>" class="form-control width-340" readonly="readonly"></td>
                                <td>
                                    <div class="input-group custom-search-form">
                                        <input id="kode_id<?php echo $key; ?>" name="kode_id[]" class="form-control field-container width-100" readonly="readonly" value="<?php echo $value->kode_kerja; ?>">
                                        <span class="input-group-btn">
                                            <button id="btn-pekerjaan<?php echo $key; ?>" class="btn btn-default" type="button">
                                                <i class="fa fa-chevron-down"></i>
                                            </button>
                                        </span>
                                    </div>
                                </td>
                                <td><input id="hari<?php echo $key; ?>" name="hari[]" value="<?php echo $value->periode; ?>"  class="form-control width-80"></td>
                                <td><input id="hour<?php echo $key; ?>" name="hour[]" value="<?php echo $value->time; ?>"  class="form-control width-100"></td>
                                <td><input id="man<?php echo $key; ?>" name="man[]" value="<?php echo $value->man; ?>"  class="form-control width-80"></td>
                            </tr>
                            <?php } ?>
                            <?php }else{ ?>
                            <tr index="0">
                                <td><input id="chk-box0" type="checkbox"/></td>
                                <td>
                                    <div class="input-group custom-search-form">
                                        <input id="kode_prev0" name="kode[]" class="main form-control field-container width-100" readonly="readonly" value="-">
                                        <span class="input-group-btn">
                                            <button id="btn-kode0" class="btn btn-default" type="button">
                                                <i class="fa fa-chevron-down"></i>
                                            </button>
                                        </span>
                                    </div>
                                </td>
                                <td><input id="nama_prev0" name="nama[]" value="-" class="form-control width-340" readonly="readonly"></td>
                                <td>
                                    <div class="input-group custom-search-form">
                                        <input id="kode_id0" name="kode_id[]" class="form-control field-container width-100" readonly="readonly" value="-">
                                        <span class="input-group-btn">
                                            <button id="btn-pekerjaan0" class="btn btn-default" type="button">
                                                <i class="fa fa-chevron-down"></i>
                                            </button>
                                        </span>
                                    </div>
                                </td>
                                <td><input id="hari0" name="hari[]" value="1"  class="form-control width-80"></td>
                                <td><input id="hour0" name="hour[]" value="00:00"  class="form-control width-100"></td>
                                <td><input id="man0" name="man[]" value="1"  class="form-control width-80"></td>
                            </tr>
                            <?php } ?>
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
                    
                    <button id='btn-report' tipe="1" url="<?php echo site_url("teknik/cetak_kategori_teknik"); ?>/" type="button" class="btn btn-primary btn-sm" data-toggle="tooltip" data-placement="top" title="Cetak Ke Layar Kategori Teknik">
                        <p class="fa fa-file-text" style="margin:0 0 0px;"></p>
                    </button>
                    <button id='btn-report' tipe="2" url="<?php echo site_url("teknik/cetak_kategori_teknik"); ?>/" type="button" class="btn btn-warning btn-sm" data-toggle="tooltip" data-placement="top" title="Cetak Ke Layar Kategori Teknik Keseluruhan">
                        <p class="fa fa-file-text" style="margin:0 0 0px;"></p>
                    </button>

                    <button id="btn-new" type="button" class="btn btn-primary btn-sm" url="<?php echo site_url('teknik/setup_kategori_teknik'); ?>" data-toggle="tooltip" data-placement="top" title="Transaksi baru">
                        <p class="fa fa-pencil" style="margin:0 0 0px;"></p>
                    </button>
                    <button id="btn-save" type="button" class="btn btn-primary btn-sm">
                        <p class="fa fa-save" style="margin:0 0 0px;"></p>
                    </button>
                   <!--  <button id="btn-destroy" type="button" class="btn btn-danger btn-sm">Delete</button> -->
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