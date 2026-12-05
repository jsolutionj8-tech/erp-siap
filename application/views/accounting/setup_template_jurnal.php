<!-- untuk commit -->
<!-- Page-Level Demo Scripts - Notifications - Use for reference -->
<script type="text/javascript">
var u_site = '<?php echo site_url("payroll/getSiteList"); ?>';
 var u_perk = '<?php echo site_url("accounting/get_kode_perkiraan"); ?>';
</script>

<script src="<?php echo base_url();?>js/main/main.js"></script>
<script src="<?php echo base_url();?>js/main/global_modal.js"></script>
<script>
// tooltip demo

$(document).ready(function() {
    load_masking();

    $("#btn-bagian").click(function() {
        var site = $('#input-site-id').val();
        if (site.length == 0) {
            jAlert('Input Site kosong!','Warning');
        }else{
            showAllrow("global-sel-id");
            var site_id = $('#input-site-id').val();
            var url = '<?php echo site_url("accounting/get_jtemplate_detail"); ?>/'+site;

            $.ajax({ // ajax call starts
                type: 'POST',
                url: url, // JQuery loads serverside.php
                dataType: 'json', // Choosing a JSON datatype
                data: null,
                success: function(data) // Variable data contains the data we get from serverside
                { 
                    var dor     =   new Array;
                    var n = data.data.length;
                    if (n != 0) {
                        $('#global-modal-label').text('Template Jurnal.');
                        $('#global-sel-id').html('');
                        $('#global-sel-id').append('<tbody>');
                        var html = "";
                        $.each(data.data, function(i,row){
                            dor["kode_template"]   = $.trim(row.kode_template);
                            dor["nama_template"]   = $.trim(row.nama_template);
                            html += '<tr>';
                            html += "<td>"+dor["kode_template"]+"</td><td>"+dor["nama_template"]+"</td>";
                            html += "</tr>"; 
                        });
                        $('#global-sel-id').attr('modal','template_list');
                        $('#global-sel-id').append(html);
                        $('#global-sel-id').append('</tbody>');
                        $('#global-modal').modal('show');
                        
                    }else{
                        jAlert('Template Kosong!', 'Warning');
                    }
                }
            }); 
        }
    });

    $(document).on('click',"button[id^='btn-kode']" ,function() {
        var site = $('#input-site-id').val();
        var index = $(this).closest('tr').attr('index');
        if (site.length == 0) {
            jAlert('Input Site kosong!','Warning');
        }else{
            showAllrow("global-sel-id");
            var url = '<?php echo site_url("accounting/get_kdperk_detail"); ?>/'+site+'/:/:/:';

            $.ajax({ // ajax call starts
                type: 'POST',
                url: url, // JQuery loads serverside.php
                dataType: 'json', // Choosing a JSON datatype
                data: null,
                success: function(data) // Variable data contains the data we get from serverside
                { 
                    var dor     =   new Array;
                    var n = data.data.length;
                    if (n != 0) {
                        $('#global-modal-label').text('Kode Perkiraan.');
                        $('#global-sel-id').html('');
                        $('#global-sel-id').append('<tbody>');
                        var html = "";
                        $.each(data.data, function(i,row){
                            dor["kode_perkiraan"]   = $.trim(row.kode_perkiraan);
                            dor["nama_perkiraan"]   = $.trim(row.nama_perkiraan);
                            dor["level"]   = $.trim(row.level);
                            dor["status"]   = $.trim(row.status);
                            dor["grup"]   = $.trim(row.grup);

                            if (dor["level"] == 1 || dor["level"] == 2 || dor["level"] == 3 || dor["level"] == 4){
                                html += '<tr style="background-color:#dff0d8; cursor:not-allowed;">';
                            }else{
                                html += '<tr>';
                            }

                            if (dor["level"] == 1) {
                                html += "<td>"+dor["kode_perkiraan"]+"</td>"
                                         +"<td>"+dor["nama_perkiraan"]+"</td>"
                                         +"<td style='display:none;'>"+dor["level"]+"</td>"
                                         +"<td style='display:none;'>"+dor["status"]+"</td>"
                                         +"<td style='display:none;'>"+dor["grup"]+"</td>";
                            };
                            
                            if(dor["level"] == 2){
                                html += "<td>"+dor["kode_perkiraan"]+"</td>"
                                        +"<td style='padding-left:45px;'>"+dor["nama_perkiraan"]+"</td>"
                                        +"<td style='display:none;'>"+dor["level"]+"</td>"
                                        +"<td style='display:none;'>"+dor["status"]+"</td>"
                                        +"<td style='display:none;'>"+dor["grup"]+"</td>";
                            }

                            if(dor["level"] == 3){
                                html += "<td>"+dor["kode_perkiraan"]+"</td>"
                                        +"<td style='padding-left:65px;'>"+dor["nama_perkiraan"]+"</td>"
                                        +"<td style='display:none;'>"+dor["level"]+"</td>"
                                        +"<td style='display:none;'>"+dor["status"]+"</td>"
                                        +"<td style='display:none;'>"+dor["grup"]+"</td>";
                            }

                            if(dor["level"] == 4){
                                html += "<td>"+dor["kode_perkiraan"]+"</td>"
                                        +"<td style='padding-left:85px;'>"+dor["nama_perkiraan"]+"</td>"
                                        +"<td style='display:none;'>"+dor["level"]+"</td>"
                                        +"<td style='display:none;'>"+dor["status"]+"</td>"
                                        +"<td style='display:none;'>"+dor["grup"]+"</td>";
                            }

                            if(dor["level"] == 5){
                                html += "<td>"+dor["kode_perkiraan"]+"</td>"
                                        +"<td style='padding-left:105px;'>"+dor["nama_perkiraan"]+"</td>"
                                        +"<td style='display:none;'>"+dor["level"]+"</td>"
                                        +"<td style='display:none;'>"+dor["status"]+"</td>"
                                        +"<td style='display:none;'>"+dor["grup"]+"</td>";
                            }
                            html += "</tr>"; 
                        });
                        $('#global-sel-id').attr('modal','perkiraan'+index);
                        $('#global-sel-id').append(html);
                        $('#global-sel-id').append('</tbody>');
                        $('#global-modal').modal('show');
                    }else{
                        jAlert('Template Kosong!', 'Warning');
                    }
                }
            });     
        }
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
        }else if (modal == 'template_list') {
            if (typeof row[0] !== "undefined") {
                $('#input-bagian-id').val($.trim(row[0]));
                $('#input-bagian-name').val($.trim(row[1]));
                $('#global-modal').modal('hide');
                load_data();
            }
        }else if (modal.indexOf('perkiraan_list') >= 0) {
            if (typeof row[0] !== "undefined") {
                if (row[2] != '5') {
                    jAlert("Tidak boleh menjurnal dengan Kode Perkiraan Group !!!","Warning");
                }else{
                    var pool = new Array();
                    $('input[id^="input-kode-id"]').not('#input-kode-id'+index).each(function() {
                        pool.push($(this).val().replace(/-/g,''));
                    });

                    if(jQuery.inArray($.trim(row[0]), pool )!= -1){
                        $(this).val('-');
                        jAlert("DATA ADA YANG SAMA!","WARNING");
                        return false;
                    };

                    var index = modal.replace('perkiraan_list','');
                    $('#input-kode-id'+index).val($.trim(row[0]));
                    $('#input-name-id'+index).val($.trim(row[1]));
                    $('#input-tipe-id'+index).val($.trim(row[3]));
                    $('#input-kel-id'+index).val($.trim(row[4]));
                    $('#global-modal').modal('hide'); 

                    $('#input-kode-id'+index).mask("9-9-99-99-99",{placeholder:" - -  -  -  "});
                }
            }
        }
    });
//end//
});

function load_masking(){
    $("input[id^='input-kode-id']").mask("9-9-99-99-99",{placeholder:"#-#-##-##-##"});
    $("input[id^='input-last-id']").mask("9-9-99-99-99",{placeholder:"#-#-##-##-##"});
}


function load_data(){
    var site_id = $('#input-site-id').val();
    var kode = $('#input-bagian-id').val();
    var url = '<?php echo site_url("accounting/get_template_detail"); ?>/'+site_id+'/'+kode;

    if (kode.length == 0) {
        return false;
    };

    $.ajax({ // ajax call starts
        type: 'POST',
        url: url, // JQuery loads serverside.php
        dataType: 'json', // Choosing a JSON datatype
        data: null,
        success: function(data) // Variable data contains the data we get from serverside
        { 
            var dor     =   new Array;
            var n = data.data.length;
            if (n != 0) {
                $('#tbl-input-setup').html("");
                $.each(data.data, function(i,row){
                    var _data = [$.trim(row.kode_perkiraan),
                                    $.trim(row.nama_perkiraan),
                                    $.trim(row.status),
                                    $.trim(row.kel),
                                    $.trim(row.flag)];

                    append_table(i,_data);
                    row_saved('#btn-sync'+i,row.flag);
                }); 
                $('#jml').html('Jumlah Baris :'+n);
            }else{
                jAlert('Data Kosong!','Warning');
                reset_data();
            }
            load_masking();
        }
    });
}

function add_row(){
    var len = $('#tbl-input-setup tr:last').closest('tr').attr('index');
    var i = parseInt(len) + 1;
    var jum = parseInt(i)+1;

    var data = ['-','-','D','1','1'];
    append_table(i,data);
    $('#jml').html('Jumlah Baris :'+jum);
}

function reset_data(){
    $('#tbl-input-setup').html("");
    var data = ['-','-','D','1','1'];
    append_table(0,data);
    $('#jml').html('Jumlah Baris :'+1);
}

function append_table(x,data){
    var chk_id = 'chk-box'+x;
    var sync_id = "btn-sync"+x;
    var icon1 = "sync"+x;
    var icon2 = "de-sync"+x;

    var btn_id = "btn-perk"+x;
    var kode_id = 'input-kode-id'+x;
    var last_id = 'input-last-id'+x;
    var nama_id = 'input-name-id'+x;
    var tipe_id = 'input-tipe-id'+x;
    var kel_id = 'input-kel-id'+x;
    var flag_id = 'flag'+x;

    $('#tbl-input-setup').append('<tr index="'+x+'">'
        +'<td class="bottom">'
            +'<input id="'+chk_id+'" type="checkbox"/>'
            +'<div id="'+flag_id+'" value="'+data[4]+'" class="flag"></div>'
        +'</td>'
        +'<td class="bottom">' 
            +'<button id="'+sync_id+'" type="button" class="btn btn-sync btn-sm">'
                +'<p id="'+icon1+'" class="fa  fa-rotate-right" style="margin:0 0 0px;"></p>'
                +'<p id="'+icon2+'" class="fa  fa-refresh" style="margin:0 0 0px;display:none;"></p>'
            +'</button>'
        +'</td>'
        +'<td>'
            +'<div class="input-group custom-search-form">'
                +'<input id="'+kode_id+'" name="kode[]" class="main form-control field-container width-120" readonly="readonly" value="'+data[0]+'">'
                +'<span class="input-group-btn">'
                    +'<button id="'+btn_id+'" class="btn btn-default" type="button">'
                        +'<i class="fa fa-chevron-down"></i>'
                    +'</button>'
                +'</span>'
            +'</div>'
          +'<input id="'+last_id+'"  name="last-data[]" class="last" value="'+data[0]+'">'
        +'</td>'
        +'<td><input id="'+nama_id+'" name="nama[]" class="form-control width-505" value="'+data[1]+'" readonly="readonly"></td>'
        +'<td><input id="'+tipe_id+'" name="tipe[]" class="form-control width-60 field-container" maxlength="1" value="'+data[2]+'"></td>'
        +'<td><input id="'+kel_id+'" name="kel[]" class="form-control width-60 field-container" maxlength="1" value="'+data[3]+'"></td>'
    +'</tr>');
    
}

</script>

<h1 class="page-header">Template Jurnal</h1>
<h5><a href="<?php echo site_url('accounting');?>">Accounting</a> / Template Jurnal</h5>
<div class="panel panel-default">
    <div class="panel-heading header-container">
        <div class="row">
            <div class="col-sm-12 col-md-12 col-lg-12 col-xs-12">
                <div class="form-inline">
                    <center>
                        <label style="font-size:24px;" class="header-label">Template Jurnal</label>
                    </center>
                </div>
            </div>
        </div>
    </div>
    <div class="panel-body">
        <div class="backdrop"></div><div class="modals"><img src="<?php echo base_url();?>/img/loading.gif" alt="" title="" /></div>
        <form role="form" method="POST" action="<?php echo site_url('accounting/proses_detail_template'); ?>"  method="POST" class="form-submit" name="" sync="sync">
            <!--##-->
            <div id="top-modul">
                <input id="modul" value="setup" style="display:none;"/>
                <input id="h_flag" value="1" style="display:none;"/>
                <input id="method" name="method" value="insert:all" style="display:none;"/>
            </div>
            <!--##-->
            <div id="head-modul">  
                <div class="row">
                    <div class="col-sm-2 col-md-3 col-lg-2 col-xs-2">
                        <div class="form-group">
                            <label>PT/SITE</label>
                            <div class="input-group custom-search-form">
                                <input class="form-control" id="input-site-id" name="input-site-id" style="cursor:pointer !important; background-color:white !important;" readonly="readonly">
                                <span class="input-group-btn">
                                    <button id="btn-pt" class="btn btn-default btn-modal" type="button" url="<?php echo site_url('accounting/list_site'); ?>" label="PT/SITE" attr-option="1" attr-table="kode_pt#no_lokasi#area#nama_pt#option_level" attr-hidden="no_lokasi#option_level" attr-target="site_list">
                                        <i class="fa fa-chevron-down"></i>
                                    </button>
                                </span>
                            </div>
                        </div>
                    </div>
                    <div class="col-sm-6 col-md-6 col-lg-6 col-xs-6">
                        <label>&nbsp;</label>
                        <div class="form-group">
                            <input class="form-control" readonly="readonly" id="input-site-name">
                        </div>
                    </div>
                </div>
                <div class="separator">&nbsp;</div>
                <div class="row">
                    <div class="col-sm-2 col-md-3 col-lg-2 col-xs-2">
                        <div class="form-group">
                            <label>Kode</label>
                            <div class="input-group custom-search-form">
                                <input class="form-control" id="input-bagian-id" name="input-bagian-id" style="cursor:pointer !important; background-color:white !important;"  readonly="readonly">
                                <span class="input-group-btn">
                                    <button id="btn-bagian" class="btn btn-default" type="button">
                                        <i class="fa fa-chevron-down"></i>
                                    </button>
                                </span>
                            </div>
                        </div>
                    </div>
                    <div class="col-sm-6 col-md-6 col-lg-6 col-xs-6">
                        <label>&nbsp;</label>
                        <div class="form-group">
                            <input class="form-control" readonly="readonly" id="input-bagian-name">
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
                                <th class="th">Kode</th>
                                <th>Nama Template</th>
                                <th class="th">D / K</th>
                                <th class="th">Kel</th>
                            </tr>
                        </thead>
                        <tbody id="tbl-input-setup">
                            <tr index="0">
                                <td class="bottom">
                                    <input id="chk-box0" type="checkbox"/>
                                    <div id="flag0" value="1" class="flag"></div>
                                </td>
                                <td class="bottom"> 
                                    <button id="btn-sync0" type="button" class="btn btn-sync btn-sm">
                                        <p id="sync0" class="fa  fa-rotate-right" style="margin:0 0 0px;"></p>
                                        <p id="de-sync0" class="fa  fa-refresh" style="margin:0 0 0px;display:none;" ></p>
                                    </button>
                                </td>
                                <td>
                                    <div class="input-group custom-search-form">
                                        <input class="primary form-control field-container width-120" id="input-kode-id0" name="kode[]" readonly="readonly">
                                        <span class="input-group-btn">
                                            <button id="btn-perk0" class="btn btn-default" type="button">
                                                <i class="fa fa-chevron-down"></i>
                                            </button>
                                        </span>
                                    </div>
                                    <input id="input-last-id0"  name="last-data[]" class="secondary">
                                </td>
                                <td><input id="input-name-id0" name="nama[]" class="form-control width-505" readonly="readonly"></td>
                                <td><input id="input-tipe-id0" name="tipe[]" class="form-control field-container width-60" maxlength="1" value="D"></td>
                                <td><input id="input-kel-id0" name="kel[]" class="form-control field-container width-60" maxlength="1" value="1"></td>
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
                    <button id='cetak-action' tipe="1" url="<?php echo site_url("accounting/cetak_template_jurnal"); ?>/" type="button" class="btn btn-primary btn-sm" data-toggle="tooltip" data-placement="top" title="Cetak Ke Layar Template Jurnal">
                        <p class="fa fa-file-text" style="margin:0 0 0px;"></p>
                    </button>
                    <button id="btn-simpan" type="button" class="btn btn-primary btn-sm" data-toggle="tooltip" data-placement="top" title="Simpan Semua">
                        <p class="fa fa-save" style="margin:0 0 0px;"></p>
                    </button>
                </div>
                <div class="col-sm-3 col-md-4 col-lg-3 col-xs-3">
                    <button id="btn-hapus-detail" type="button" class="btn btn-danger btn-sm" style="background-color:#dd4b39;">Hapus Detail </button>
                    <button id="btn-batal-satuan" type="button" class="btn btn-warning btn-sm" style="background-color:#C26304;">Batal Simpan</button>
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
                <h4 class="modal-title" id="site-modal-label">List PT / SITE</h4>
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