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
        if(modal == 'list_tempat'){
            if (typeof row[1] !== "undefined") {
                $('#kode_lokasi').val($.trim(row[0]));
                $('#nama_lokasi').val($.trim(row[1]));
                $('#global-modal').modal('hide');
                if ($('#tahun').val().length > 0) {
                    load_data();
                }
            }
        }else if (modal.indexOf('list_kelompok') >= 0) {
            if (typeof row[1] !== "undefined") {
                var index = modal.replace('list_kelompok','');
                $('#kode_kategori'+index).val($.trim(row[0]));
                $('#nama_kategori'+index).val($.trim(row[1]));
                $('#global-modal').modal('hide');
            }
        }else if (modal.indexOf('list_kat') >= 0) {
            if (typeof row[1] !== "undefined") {
                var index = modal.replace('list_kat','');
                $('#kode_kat'+index).val($.trim(row[0]));
                $('#nama_kat'+index).val($.trim(row[1]));
                $('#global-modal').modal('hide');
            }
        }
    });

    $('#tahun').on('change',function(){
        if ($('#kode_lokasi').val().length > 0) {
            load_data();
        }
    });

    $('#btn-proses1').on('click',function(){
        var kode_lokasi = $('#kode_lokasi').val();
        var tahun = $('#tahun').val();
        var kode_kat = $('#kode_kat').val();

        if (kode_lokasi == '') {
            jAlert('Lokasi tidak boleh kosong!',"Warning");
            return false;
        }

        if (tahun == '') {
            jAlert('Tahun tidak boleh kosong!',"Warning");
            return false;
        }

        if (kode_kat == '') {
            jAlert('Kode dari tidak boleh kosong!',"Warning");
            return false;
        }
        
        var param = $.param({ 'kode_lokasi' : kode_lokasi, 'tahun' : tahun, 'kode_kat' : kode_kat });
        var url = $(this).attr('url');

        $.ajax({ // ajax call starts
            type: 'POST',
            url: url, // JQuery loads serverside.php
            dataType: 'json', // Choosing a JSON datatype
            data: param,
            success: function(data) // Variable data contains the data we get from serverside
            { 
                if(data.output == 'true'){
                    jAlert("DATA BERHASIL DITAMBAHKAN!","warning");
                    load_data();
                }else{
                    jAlert("Error!","warning");
                }    
            },error: function(XMLHttpRequest, textStatus, errorThrown) {
                jAlert("Error "+errorThrown,'WARNING');
                $(".backdrop").css("display","none");
                $(".modals").css("display","none");
            } 
        }); 
    });

    $('#btn-proses2').on('click',function(){
        var kode_lokasi = $('#kode_lokasi').val();
        var tahun = $('#tahun').val();

        if (kode_lokasi == '') {
            jAlert('Lokasi tidak boleh kosong!',"Warning");
            return false;
        }

        if (tahun == '') {
            jAlert('Tahun tidak boleh kosong!',"Warning");
            return false;
        }

        
        var param = $.param({ 'kode_lokasi' : kode_lokasi, 'tahun' : tahun, 'kode_kat' : '' });
        var url = $(this).attr('url');

        $.ajax({ // ajax call starts
            type: 'POST',
            url: url, // JQuery loads serverside.php
            dataType: 'json', // Choosing a JSON datatype
            data: param,
            success: function(data) // Variable data contains the data we get from serverside
            { 
                if(data.output == 'true'){
                    jAlert("DATA BERHASIL DITAMBAHKAN!","warning");
                    load_data();
                }else{
                    jAlert("Error!","warning");
                }    
            },error: function(XMLHttpRequest, textStatus, errorThrown) {
                jAlert("Error "+errorThrown,'WARNING');
                $(".backdrop").css("display","none");
                $(".modals").css("display","none");
            } 
        }); 
    });

//end//
});

function add_row(){
    var len = $('#table-body tr:last').closest('tr').attr('index');
    var i = parseInt(len) + 1;
    var jum = parseInt(i)+1;

    var data = ['-','-','0','0','-','1','0'];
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
    var data = ['-','-','0','0','-','1','0'];
    append_table(0,data);
    $('#jml').html('Jumlah Baris :'+1);
}

function load_data(){
    var kode_lokasi = $('#kode_lokasi').val();
    var tahun = $('#tahun').val();
    var url = '<?php echo site_url("payroll/list_kategori_karya"); ?>';
    var param = $.param({ 'kode_lokasi' : kode_lokasi, 'tahun' : tahun });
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
                    var _data = [row.kode_kategori,
                                row.nama_kategori,
                                row.awal,
                                row.akhir,
                                row.kategori,
                                row.flag,
                                row.id];

                    append_table(i,_data);
                    update_lock('#btn-sync'+i,row.flag);
                }); 
                $('#jml').html('Jumlah Baris :'+n);
            }else{
                jAlert('Data Kosong!','Warning');
                reset_data();
            }
        },error: function(XMLHttpRequest, textStatus, errorThrown) {
            jAlert("Error "+errorThrown,'WARNING');
            $(".backdrop").css("display","none");
            $(".modals").css("display","none");
        } 
    });
}

function append_table(index,data){
    var chk_id = 'chk-box'+index;
    var sync_id = "btn-sync"+index;
    var icon1 = "sync"+index;
    var icon2 = "de-sync"+index;

    var kode_kategori = 'kode_kategori'+index;
    var last_id = 'kode_hidden'+index;
    var nama_id = 'nama_kategori'+index;
    var flag_id = 'flag'+index;

    $('#table-body').append('<tr index="'+index+'">'
        +'<td class="bottom">'
            +'<input id="'+chk_id+'" type="checkbox"/>'
             +'<div id="'+flag_id+'" value="'+data[5]+'" class="flag"></div>'
        +'</td>'
        +'<td class="bottom">' 
        +'<button id="'+sync_id+'" attr-data="#kode_lokasi,#tahun" type="button" class="btn btn-sync btn-sm" is-lock="yes">'
                +'<p id="'+icon1+'" class="fa  fa-rotate-right" style="margin:0 0 0px;"></p>'
                +'<p id="'+icon2+'" class="fa  fa-refresh" style="margin:0 0 0px;display:none;"></p>'
            +'</button>'
        +'</td>'
        +'<td>'
            +'<input id="id'+index+'" name="id[]" value="'+data[6]+'" style="display:none;">'
            +'<div class="input-group custom-search-form">'
                +'<input readonly id="kode_kategori'+index+'" name="kode_kategori[]" class="primary-key form-control" style="width:150px;" maxlength="4" value="'+data[0]+'">'
                +'<input id="kode_hidden'+index+'" name="kode_hidden[]" class="hidden-key form-control" style="display:none;" value="'+data[0]+'">'
                +'<span class="input-group-btn">'
                    +'<button id="btn-departemen'+index+'" class="btn btn-default btn-modal button-disabled" type="button" url="<?php echo site_url('payroll/list_kelompok_organisasi'); ?>" label="List Departemen"  attr-table="kode_organisasi#nama_organisasi" attr-target="list_kelompok'+index+'" attr-param="kelompok_organisasi=6">'
                        +'<i class="fa fa-chevron-down"></i>'
                    +'</button>'
                +'</span>'
            +'</div>' 
        +'</td>'
        +'<td><input readonly id="nama_kategori'+index+'" name="nama_kategori[]" class="form-control" style="width:450px;"  maxlength="40" value="'+data[1]+'"></td>'
        +'<td><input id="awal'+index+'" name="awal[]" class="form-control" style="width:120px;" value="'+data[2]+'"></td>'
        +'<td><input id="akhir'+index+'" name="akhir[]" class="form-control" style="width:120px;" value="'+data[3]+'"></td>'
        +'<td><input id="kategori'+index+'" name="kategori[]" class="form-control" style="width:450px;"  maxlength="40" value="'+data[4]+'"></td>'
    +'</tr>');
}

function complete_transaction(){
    $('.form-submit :input').not(':button, :checkbox, #tahun').attr('disabled','disabled');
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

<h1 class="page-header">Setup Kategori Penilaian Karya</h1>
<h5><a href="<?php echo site_url('payroll');?>">Payroll</a> / Setup Kategori Penilaian Karya</h5>
<div class="panel panel-default">
    <div class="panel-heading header-container">
        <div class="row">
            <div class="col-sm-12 col-md-12 col-lg-12 col-xs-12">
                <div class="form-inline">
                    <center>
                        <label style="font-size:24px;" class="header-label">Setup Kategori Penilaian Karya</label>
                    </center>
                </div>
            </div>
        </div>
    </div>
    <div class="panel-body">
        <div class="backdrop"></div><div class="modals"><img src="<?php echo base_url();?>/img/loading.gif" alt="" title="" /></div>
        <form role="form" method="POST" action="<?php echo site_url('payroll/proses_kategori_karya'); ?>"  method="POST" class="form-submit" name="" sync="sync">
            <!--##-->
            <div id="top-modul">
                <input id="modul" value="setup" style="display:none;"/>
                <input id="h_flag" value="1" style="display:none;"/>
                <input id="method" name="method" value="insert:all" style="display:none;"/>
            </div>
            <!--##-->
            <div class="row-fluid">
                <!--LEFT COL-->
            
                <div class="col-sm-6 col-md-6 col-lg-6 col-xs-7">
                    <div class="row">
                        <div class="col-sm-2 col-md-3 col-lg-3 col-xs-3">
                            <div class="form-group">
                                <label>Domisili</label>
                                <div id="div_4">
                                    <div class="input-group custom-search-form">
                                        <input class="form-control" id="kode_lokasi" name="kode_lokasi"  readonly="readonly">
                                        <span class="input-group-btn">
                                            <button id="btn-tempat" class="btn btn-default button-disabled" type="button">
                                                    <i class="fa fa-chevron-down"></i>
                                            </button>
                                        </span>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-sm-7 col-md-6 col-lg-7 col-xs-6">
                            <label>&nbsp;</label>
                            <div class="form-group">
                                <input class="form-control n_need" readonly="readonly" id="nama_lokasi">
                            </div>
                        </div>
                        <div class="col-sm-3 col-md-3 col-lg-2 col-xs-3">
                            <label>Tahun</label>
                            <div class="form-group">
                                <input id="tahun" name="tahun" class="form-control primary-key centering" maxlength="4" value="<?php echo date('Y'); ?>">
                            </div>
                        </div>
                    </div>
                    <div class="separator">&nbsp;</div>
                    <div class="separator">&nbsp;</div>
                </div>

                <div class="col-sm-12 col-md-12 col-lg-12 col-xs-12" style="border:1px solid;overflow:hidden;">
                    <!--LEFT COL-->
                    <div class="separator">&nbsp;</div>
                    <div class="separator">&nbsp;</div>
                    <div class="col-sm-7 col-md-6 col-lg-6 6-xs-6" style="margin-left:-15px;">
                        <div class="row">
                            <div class="col-sm-3 col-md-3 col-lg-3 col-xs-3">
                                <div class="form-group">
                                    <label>Kopi Dari</label>
                                    <div id="div_4">
                                        <div class="input-group custom-search-form">
                                            <input class="form-control" id="kode_kat" name="kode_kat"  readonly="readonly">
                                            <span class="input-group-btn">
                                                <button id="btn-kat" class="btn btn-default btn-modal" type="button" url="<?php echo site_url('payroll/list_kelompok_organisasi'); ?>" label="List Jabatan"  attr-table="kode_organisasi#nama_organisasi" attr-target="list_kat" attr-param="kelompok_organisasi=6">
                                                    <i class="fa fa-chevron-down"></i>
                                            </button>
                                            </span>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div  class="col-sm-4 col-md-3 col-lg-4 col-xs-4">
                                <div class="form-group">
                                    <label>&nbsp;</label>
                                    <input readonly id="nama_kat" name="nama_kat[]" class="form-control" value="-">
                                </div>
                            </div>
                            <div class="col-sm-3 col-md-3 col-lg-3 col-xs-3">
                                <label>&nbsp;</label>
                                <button id="btn-proses1" type="button" class="form-control btn btn-success btn-sm" url="<?php echo site_url('payroll/proses_kopi_dari'); ?>">Kopi Dari</button>
                            </div>
                        </div>
                        <div class="separator">&nbsp;</div>
                        <div class="row">
                            <div class="col-sm-3 col-md-3 col-lg-3 col-xs-3">
                                <label>&nbsp;</label>
                                <button id="btn-proses2" type="button" class="form-control btn btn-danger btn-sm" url="<?php echo site_url('payroll/proses_kopi_dari'); ?>" style="display:none;">Kopi Semua</button>
                            </div>
                        </div>
                        <div class="separator">&nbsp;</div>
                        <div class="separator">&nbsp;</div>
                    </div>
                    <!--RIGHT COL-->
                    <div class="col-sm-6 col-md-6 col-lg-6 col-xs-6" style="margin-left:15px;">
                        
                        <div class="separator">&nbsp;</div>
                        <div class="separator">&nbsp;</div>
                    </div>
                    <div class="separator">&nbsp;</div>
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
                                <th>Kode</th>
                                <th>Jabatan</th>
                                <th>Awal</th>
                                <th>Akhir</th>
                                <th>Kategori</th>
                            </tr>
                        </thead>
                        <tbody id="table-body">
                        
                            <tr index="0">
                                <td class="bottom">
                                    <input id="chk-box0" type="checkbox"/>
                                    <div id="flag0" value="1" class="flag"></div>
                                </td>
                                <td class="bottom"> 
                                    <button id="btn-sync0" type="button" class="btn btn-sync btn-sm" attr-data="#kode_lokasi,#tahun" is-lock="yes">
                                        <p id="sync0" class="fa  fa-rotate-right" style="margin:0 0 0px;"></p>
                                        <p id="de-sync0" class="fa  fa-refresh" style="margin:0 0 0px;display:none;" ></p>
                                    </button>
                                </td>
                                <td>
                                    <input id="id" name="id[]" value="" style="display:none;">
                                    <div class="input-group custom-search-form">
                                        <input readonly id="kode_kategori0"  name="kode_kategori[]" class="primary-key form-control" style="width:150px;" maxlength="4" value="-">
                                        <input id="kode_hidden0" name="kode_hidden[]" class="hidden-key form-control" value="-" style="display:none;">
                                        <span class="input-group-btn">
                                            <button id="btn-departemen0" class="btn btn-default btn-modal button-disabled" type="button" url="<?php echo site_url('payroll/list_kelompok_organisasi'); ?>" label="List Jabatan"  attr-table="kode_organisasi#nama_organisasi" attr-target="list_kelompok0" attr-param="kelompok_organisasi=6">
                                                    <i class="fa fa-chevron-down"></i>
                                            </button>
                                        </span>
                                    </div>
                                </td>
                                <td><input readonly id="nama_kategori0" name="nama_kategori[]" class="form-control" style="width:450px;"  maxlength="40" value="-"></td>
                                <td><input id="awal0" name="awal[]" class="form-control" style="width:120px;" value="0"></td>
                                <td><input id="akhir0" name="akhir[]" class="form-control" style="width:120px;" value="0"></td>
                                <td><input id="kategori0" name="kategori[]" class="form-control" style="width:450px;"  maxlength="40" value="-"></td>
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
                    <button id='btn-print1' type="button" class="btn btn-primary btn-sm" attr-url="<?php echo site_url("payroll/cetak_kategori_karya"); ?>" attr-coloumn="kode_lokasi#tahun" modul="report#1" data-toggle="tooltip" data-placement="top">
                        <p class="fa fa-file-text" style="margin:0 0 0px;"></p>
                    </button>
                    <button id="btn-save" toogle="disable" type="button" class="btn btn-primary btn-sm" data-toggle="tooltip" data-placement="top" title="Simpan Semua" style="margin-left:20px;">
                        <p class="fa fa-save" style="margin:0 0 0px;"></p>
                    </button>
                </div>
                <div class="col-sm-3 col-md-4 col-lg-3 col-xs-3">
                    <button id="btn-hapus" role="long" type="button" class="btn btn-danger btn-sm" style="background-color:#dd4b39;" attr-data="#kode_lokasi,#tahun">Hapus Detail </button>
                    <button id="btn-batal" role="long" type="button" class="btn btn-warning btn-sm" style="background-color:#C26304;" attr-data="#kode_lokasi,#tahun">Batal Simpan</button>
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
                <h4 class="modal-title" id="site-modal-label">List Jenis training</h4>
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