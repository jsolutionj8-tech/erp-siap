<?php 
    $disabled="";
    if (isset($h_flag) && $h_flag == '2'){
        $disabled = "disabled";
    }
?>

<!-- untuk commit -->
<!-- Page-Level Demo Scripts - Notifications - Use for reference -->
<script type="text/javascript">
var u_site = '<?php echo site_url("payroll/getSiteList"); ?>';
</script>

<script src="<?php echo base_url();?>js/main/main.js"></script>
<script>
// tooltip demo

$(document).ready(function() {
    reset_data();
    $("#btn-lks").click(function() {
        var site = $('#input-site-id').val();
        if (site.length == 0) {
            jAlert('Input Site kosong!','Warning');
        }else{
            showAllrow("global-sel-id");
            var url = '<?php echo site_url("landclear/get_lokasi_pejabat"); ?>';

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
                        $('#global-modal-label').text('Lokasi Pejabat');
                        $('#global-sel-id').html('');
                        $('#global-sel-id').append('<tbody>');
                        var html = "";
                        $.each(data.data, function(i,row){
                            dor["lokasi"]   = $.trim(row.lokasi);
                            html += '<tr>';
                            html += "<td>"+dor["lokasi"]+"</td>";
                            html += "</tr>"; 
                        });
                        $('#global-sel-id').attr('modal','lokasi_list');
                        $('#global-sel-id').append(html);
                        $('#global-sel-id').append('</tbody>');
                        $('#global-modal').modal('show');
                        
                    }else{
                        jAlert('Lokasi Kosong!', 'Warning');
                    }
                }
            }); 
        }
    });
    
    $(document).on('change',"#input-lokasi-id" ,function() {
        load_data();    
    });
    
    $(document).on('click',"button[id^='btn-ktp'],button[id^='btn-nama'],button[id^='btn-memo'],button[id^='btn-alamat']" ,function() {
        var site = $('#input-site-id').val();
        var lokasi = $('#input-lokasi-id').val();
        if (site.length == 0 || lokasi.length == 0) {
            jAlert('Input Site / Lokasi kosong!','Warning');
        }else{
            showAllrow("global-sel-id");
            var url = '<?php echo site_url("landclear/get_biodata_pejabat"); ?>';
            var id = $(this).attr('id');
    
            var param = $.param({ 'tipe' : id });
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
                        $('#global-modal-label').text('Lokasi Pejabat');
                        $('#global-sel-id').html('');
                        $('#global-sel-id').append('<tbody>');
                        var html = "";
                        $.each(data.data, function(i,row){
                            dor["data_pejabat"]   = $.trim(row.data_pejabat);
                            html += '<tr>';
                            html += "<td>"+dor["data_pejabat"]+"</td>";
                            html += "</tr>"; 
                        });
                        $('#global-sel-id').attr('modal',id);
                        $('#global-sel-id').append(html);
                        $('#global-sel-id').append('</tbody>');
                        $('#global-modal').modal('show');
                        
                    }else{
                        jAlert('Pejabat Kosong!', 'Warning');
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
        var lokasi = $('#input-lokasi-id').val();

        if (modal == 'site_list') {
            if (typeof row[3] !== "undefined") {
                $('#input-site-id').val($.trim(row[0]));
                get_site_name('<?php echo site_url("accounting/get_accounting_pt_name"); ?>',$.trim(row[0]),$.trim(row[1]));
                $('#global-modal').modal('hide');
                if (lokasi.length != '0') {
                    load_data();           
                };
            }
        }else if (modal == 'lokasi_list') {
            if (typeof row[0] !== "undefined") {
                $('#input-lokasi-id').val($.trim(row[0]));
                $('#global-modal').modal('hide');
                load_data();
            }
        }else if (modal.indexOf("btn-ktp") >= 0) {
            if (typeof row[0] !== "undefined") {
                var index = modal.replace('btn-ktp','');
                $('#input-ktp-id'+index).val($.trim(row[0]));
                $('#global-modal').modal('hide');
            }
        }else if (modal.indexOf("btn-nama") >= 0) {
            if (typeof row[0] !== "undefined") {
                var index = modal.replace('btn-nama','');
                $('#input-nama-id'+index).val($.trim(row[0]));
                $('#global-modal').modal('hide');
            }
        }else if (modal.indexOf("btn-memo") >= 0) {
            if (typeof row[0] !== "undefined") {
                var index = modal.replace('btn-memo','');
                $('#input-memo-id'+index).val($.trim(row[0]));
                $('#global-modal').modal('hide');
            }
        }else if (modal.indexOf("btn-alamat") >= 0) {
            if (typeof row[0] !== "undefined") {
                var index = modal.replace('btn-alamat','');
                $('#input-alamat-id'+index).val($.trim(row[0]));
                $('#global-modal').modal('hide');
            }
        }
    });
//end//
});

function load_data(){
    var site_id = $('#input-site-id').val();
    var lokasi = $('#input-lokasi-id').val();
    var url = '<?php echo site_url("landclear/get_last_komposisi"); ?>';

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
                var komposisi = '00';
                $.each(data.data, function(i,row){
                   komposisi =  parseInt($.trim(row.komposisi))+1;
                }); 
                $('#input-komposisi-id').val(komposisi);
            }else{
                $('#input-komposisi-id').val('01');
            }
        }
    });
}

function append_table(data){
    var min = 0;
    var max = 6;
    for (var i = 1; i <= 4; i++) {

        for (min; min < max; max++) {
            $('#input-ktp-id'+i).val(data[min]);
            $('#input-nama-id'+i).val(data[min]);
            $('#input-nama-name'+i).val(data[min]);
            $('#input-memo-ida'+i).val(data[min]);
            $('#input-memo-idb'+i).val(data[min]);
            $('#input-memo-idc'+i).val(data[min]);

            min += 6;
            max += 6;
        };

    };
}

function reset_data(){
    $('#detail-container :input').not(':button').removeAttr('readonly');
}

function lock_data(tipe){
    if (tipe == '2') {
        $('#h_flag').val('2');
        $('#blok-key').show();
        $('#header-modul :input').attr('disabled','disabled');
        $('#detail-container :input').not('#btn-batal-trans, #cetak-action').attr('disabled','disabled');
    }else{
        $('#h_flag').val('1');
        $('#blok-key').hide();
        $('#header-modul :input').removeAttr('disabled');
        $('#detail-container :input').not('#btn-batal-trans, #cetak-action').removeAttr('disabled');
    }
    
}


</script>

<h1 class="page-header">Master Pejabat</h1>
<h5><a href="<?php echo site_url('landclear');?>">Landclearing</a> / Master Pejabat</h5>
<div class="panel panel-default">
    <div class="panel-heading header-container">
        <div class="row">
            <div class="col-sm-12 col-md-12 col-lg-12 col-xs-12">
                <div class="form-inline">
                    <center>
                        <label style="font-size:24px;" class="header-label">Master Pejabat</label>
                        <div class="form-group">
                            <div id="blok-key" class="col-sm-2 col-md-2 col-lg-2 col-xs-2" <?php if (isset($h_flag) && $h_flag == '2'){echo trim("style='display:block;'");}else{echo trim("style='display:none;'");}?>>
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
        <form role="form" method="POST" action="<?php echo site_url('landclear/proses_pejabat'); ?>"  method="POST" class="form-submit" name="" sync="sync">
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
                                <input class="form-control" id="input-site-id" name="input-site-id" readonly="readonly"  value="<?php if(isset($kode_pt)){ echo $kode_pt; }?>">
                                <span class="input-group-btn">
                                    <button <?php echo $disabled; ?> id="btn-site" class="btn btn-default" type="button">
                                        <i class="fa fa-chevron-down"></i>
                                    </button>
                                </span>
                            </div>
                        </div>
                    </div>
                    <div class="col-sm-6 col-md-6 col-lg-6 col-xs-6">
                        <label>&nbsp;</label>
                        <div class="form-group">
                            <input class="form-control" readonly="readonly" id="input-site-name"  value="<?php if(isset($site['nama_pt'])){ echo $site_fullname." - ".$site['nama_pt']; } ?>">
                        </div>
                    </div>
                </div>
                <div class="separator">&nbsp;</div>
                <div class="row">
                    <div class="col-sm-2 col-md-3 col-lg-2 col-xs-2">
                        <div class="form-group">
                            <label>Lokasi</label>
                            <div class="input-group custom-search-form">
                                <input class="form-control" id="input-lokasi-id" name="input-lokasi-id"   value="<?php if(isset($lokasi)){ echo $lokasi; }?>">
                                <span class="input-group-btn">
                                    <button <?php echo $disabled; ?> id="btn-lks" class="btn btn-default" type="button">
                                        <i class="fa fa-chevron-down"></i>
                                    </button>
                                </span>
                            </div>
                        </div>
                    </div>
                    <div class="col-sm-2 col-md-2 col-lg-2 col-xs-2">
                        <label>Komposisi</label>
                        <div class="form-group">
                            <input class="form-control" readonly="readonly" id="input-komposisi-id" name="k_komposisi"  value="<?php if(isset($k_komposisi)){ echo $k_komposisi; }?>">
                        </div>
                    </div>
                </div>
            </div>
            <div class="row">&nbsp;</div>
            <div class="row-fluid" id="detail-container">
                <!--TOP LEFT COL-->
                <div class="col-sm-6 col-md-6 col-lg-6 col-xs-6">
                    <div class="row">
                        <div class="col-sm-12 col-md-12 col-lg-12 col-xs-12">
                            <label>Data Camat</label>
                        </div>
                    </div>
                    <div class="pembungkus">
                        <div class="row">
                            <div class="col-sm-4 col-md-4 col-lg-4 col-xs-4">
                                <div class="form-group">
                                    <label>NO ID/KTP</label>
                                    <div class="input-group custom-search-form">
                                        <input <?php echo $disabled; ?> class="form-control" id="input-ktp-id1" name="ktp[]" value="<?php if(isset($no_camat)){ echo $no_camat; }?>">
                                        <span class="input-group-btn">
                                            <button <?php echo $disabled; ?> id="btn-ktp1" class="btn btn-default" type="button">
                                                <i class="fa fa-chevron-down"></i>
                                            </button>
                                        </span>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="separator">&nbsp;</div>
                        <div class="row">
                            <div class="col-sm-12 col-md-12 col-lg-12 col-xs-12">
                                <div class="form-group">
                                    <label>Nama</label>
                                    <div class="input-group custom-search-form">
                                        <input <?php echo $disabled; ?> class="form-control" id="input-nama-id1" name="nama[]" value="<?php if(isset($nama_camat)){ echo $nama_camat; }?>">
                                        <span class="input-group-btn">
                                            <button <?php echo $disabled; ?> id="btn-nama1" class="btn btn-default" type="button">
                                                <i class="fa fa-chevron-down"></i>
                                            </button>
                                        </span>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="separator">&nbsp;</div>
                        <div class="row">
                            <div class="col-sm-12 col-md-12 col-lg-12 col-xs-12">
                                <div class="form-group">
                                    <label>Memo</label>
                                    <div class="input-group custom-search-form">
                                        <input <?php echo $disabled; ?> class="form-control" id="input-memo-ida1" name="memoa[]" value="<?php if(isset($memo_camat1)){ echo $memo_camat1; }?>">
                                        <span class="input-group-btn">
                                            <button <?php echo $disabled; ?> id="btn-memoa1" class="btn btn-default" type="button">
                                                <i class="fa fa-chevron-down"></i>
                                            </button>
                                        </span>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="separator">&nbsp;</div>
                        <div class="row">
                            <div class="col-sm-12 col-md-12 col-lg-12 col-xs-12">
                                <div class="form-group">
                                    <div class="input-group custom-search-form">
                                        <input <?php echo $disabled; ?> class="form-control" id="input-memo-idb1" name="memob[]" value="<?php if(isset($memo_camat2)){ echo $memo_camat2; }?>">
                                        <span class="input-group-btn">
                                            <button <?php echo $disabled; ?> id="btn-memob1" class="btn btn-default" type="button">
                                                <i class="fa fa-chevron-down"></i>
                                            </button>
                                        </span>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="separator">&nbsp;</div>
                        <div class="row">
                            <div class="col-sm-12 col-md-12 col-lg-12 col-xs-12">
                                <div class="form-group">
                                    <div class="input-group custom-search-form">
                                        <input <?php echo $disabled; ?> class="form-control" id="input-memo-idc1" name="memoc[]" value="<?php if(isset($memo_camat3)){ echo $memo_camat3; }?>">
                                        <span class="input-group-btn">
                                            <button <?php echo $disabled; ?> id="btn-memoc1" class="btn btn-default" type="button">
                                                <i class="fa fa-chevron-down"></i>
                                            </button>
                                        </span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="separator">&nbsp;</div>
                    <div class="row">
                        <div class="col-sm-12 col-md-12 col-lg-12 col-xs-12">
                            <label>Data Kepala Desa</label>
                        </div>
                    </div>
                    <div class="pembungkus">
                        <div class="row">
                            <div class="col-sm-4 col-md-4 col-lg-4 col-xs-4">
                                <div class="form-group">
                                    <label>NO ID/KTP</label>
                                    <div class="input-group custom-search-form">
                                        <input <?php echo $disabled; ?> class="form-control" id="input-ktp-id2" name="ktp[]" value="<?php if(isset($no_kepdes)){ echo $no_kepdes; }?>">
                                        <span class="input-group-btn">
                                            <button <?php echo $disabled; ?> id="btn-ktp2" class="btn btn-default" type="button">
                                                <i class="fa fa-chevron-down"></i>
                                            </button>
                                        </span>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="separator">&nbsp;</div>
                        <div class="row">
                            <div class="col-sm-12 col-md-12 col-lg-12 col-xs-12">
                                <div class="form-group">
                                    <label>Nama</label>
                                    <div class="input-group custom-search-form">
                                        <input <?php echo $disabled; ?> class="form-control" id="input-nama-id2" name="nama[]" value="<?php if(isset($nama_kepdes)){ echo $nama_kepdes; }?>">
                                        <span class="input-group-btn">
                                            <button <?php echo $disabled; ?> id="btn-nama2" class="btn btn-default" type="button">
                                                <i class="fa fa-chevron-down"></i>
                                            </button>
                                        </span>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="separator">&nbsp;</div>
                        <div class="row">
                            <div class="col-sm-12 col-md-12 col-lg-12 col-xs-12">
                                <div class="form-group">
                                    <label>Memo</label>
                                    <div class="input-group custom-search-form">
                                        <input <?php echo $disabled; ?> class="form-control" id="input-memo-ida2" name="memoa[]" value="<?php if(isset($memo_kepdes1)){ echo $memo_kepdes1; }?>">
                                        <span class="input-group-btn">
                                            <button <?php echo $disabled; ?> id="btn-memoa2" class="btn btn-default" type="button">
                                                <i class="fa fa-chevron-down"></i>
                                            </button>
                                        </span>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="separator">&nbsp;</div>
                        <div class="row">
                            <div class="col-sm-12 col-md-12 col-lg-12 col-xs-12">
                                <div class="form-group">
                                    <div class="input-group custom-search-form">
                                        <input <?php echo $disabled; ?> class="form-control" id="input-memo-idb2" name="memob[]" value="<?php if(isset($memo_kepdes1)){ echo $memo_kepdes1; }?>">
                                        <span class="input-group-btn">
                                            <button <?php echo $disabled; ?> id="btn-memob2" class="btn btn-default" type="button">
                                                <i class="fa fa-chevron-down"></i>
                                            </button>
                                        </span>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="separator">&nbsp;</div>
                        <div class="row">
                            <div class="col-sm-12 col-md-12 col-lg-12 col-xs-12">
                                <div class="form-group">
                                    <div class="input-group custom-search-form">
                                        <input <?php echo $disabled; ?> class="form-control" id="input-memo-idc2" name="memoc[]" value="<?php if(isset($memo_kepdes1)){ echo $memo_kepdes1; }?>">
                                        <span class="input-group-btn">
                                            <button <?php echo $disabled; ?> id="btn-memoc2" class="btn btn-default" type="button">
                                                <i class="fa fa-chevron-down"></i>
                                            </button>
                                        </span>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="separator">&nbsp;</div>
                        <div class="row">
                            <div class="col-sm-12 col-md-12 col-lg-12 col-xs-12">
                                <div class="form-group">
                                    <label>Alamat</label>
                                    <div class="input-group custom-search-form">
                                        <input <?php echo $disabled; ?> class="form-control" id="input-alamat-id1" name="alamat[]" value="<?php if(isset($almt1_kepdes)){ echo $almt1_kepdes; }?>">
                                        <span class="input-group-btn">
                                            <button <?php echo $disabled; ?> id="btn-alamat1" class="btn btn-default" type="button">
                                                <i class="fa fa-chevron-down"></i>
                                            </button>
                                        </span>
                                    </div>
                                </div>
                            </div>
                        </div>
                         <div class="separator">&nbsp;</div>
                        <div class="row">
                            <div class="col-sm-12 col-md-12 col-lg-12 col-xs-12">
                                <div class="form-group">
                                    <div class="input-group custom-search-form">
                                        <input <?php echo $disabled; ?> class="form-control" id="input-alamat-id2" name="alamat[]" value="<?php if(isset($almt2_kepdes)){ echo $almt2_kepdes; }?>">
                                        <span class="input-group-btn">
                                            <button <?php echo $disabled; ?> id="btn-alamat2" class="btn btn-default" type="button">
                                                <i class="fa fa-chevron-down"></i>
                                            </button>
                                        </span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="separator">&nbsp;</div>
                    <div class="separator">&nbsp;</div>
                    <div class="separator">&nbsp;</div>
                    <div class="separator">&nbsp;</div>
                </div>
                <!--TOP RIGHT COL-->
                <div class="col-sm-6 col-md-6 col-lg-6 col-xs-6">
                    <div class="row">
                        <div class="col-sm-12 col-md-12 col-lg-12 col-xs-12">
                            <label>Data Sekertaris Desa</label>
                        </div>
                    </div>
                    <div class="pembungkus">
                        <div class="row">
                            <div class="col-sm-4 col-md-4 col-lg-4 col-xs-4">
                                <div class="form-group">
                                    <label>NO ID/KTP</label>
                                    <div class="input-group custom-search-form">
                                        <input <?php echo $disabled; ?> class="form-control" id="input-ktp-id3" name="ktp[]"  value="<?php if(isset($no_sekdes)){ echo $no_sekdes; }?>">
                                        <span class="input-group-btn">
                                            <button <?php echo $disabled; ?> id="btn-ktp3" class="btn btn-default" type="button">
                                                <i class="fa fa-chevron-down"></i>
                                            </button>
                                        </span>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="separator">&nbsp;</div>
                        <div class="row">
                            <div class="col-sm-12 col-md-12 col-lg-12 col-xs-12">
                                <div class="form-group">
                                    <label>Nama</label>
                                    <div class="input-group custom-search-form">
                                        <input <?php echo $disabled; ?> class="form-control" id="input-nama-id3" name="nama[]" value="<?php if(isset($nama_sekdes)){ echo $nama_sekdes; }?>">
                                        <span class="input-group-btn">
                                            <button <?php echo $disabled; ?> id="btn-nama3" class="btn btn-default" type="button">
                                                <i class="fa fa-chevron-down"></i>
                                            </button>
                                        </span>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="separator">&nbsp;</div>
                        <div class="row">
                            <div class="col-sm-12 col-md-12 col-lg-12 col-xs-12">
                                <div class="form-group">
                                    <label>Memo</label>
                                    <div class="input-group custom-search-form">
                                        <input <?php echo $disabled; ?> class="form-control" id="input-memo-ida3" name="memoa[]" value="<?php if(isset($memo_sekdes1)){ echo $memo_sekdes1; }?>">
                                        <span class="input-group-btn">
                                            <button <?php echo $disabled; ?> id="btn-memoa3" class="btn btn-default" type="button">
                                                <i class="fa fa-chevron-down"></i>
                                            </button>
                                        </span>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="separator">&nbsp;</div>
                        <div class="row">
                            <div class="col-sm-12 col-md-12 col-lg-12 col-xs-12">
                                <div class="form-group">
                                    <div class="input-group custom-search-form">
                                        <input <?php echo $disabled; ?> class="form-control" id="input-memo-idb3" name="memob[]" value="<?php if(isset($memo_sekdes2)){ echo $memo_sekdes2; }?>">
                                        <span class="input-group-btn">
                                            <button <?php echo $disabled; ?> id="btn-memob3" class="btn btn-default" type="button">
                                                <i class="fa fa-chevron-down"></i>
                                            </button>
                                        </span>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="separator">&nbsp;</div>
                        <div class="row">
                            <div class="col-sm-12 col-md-12 col-lg-12 col-xs-12">
                                <div class="form-group">
                                    <div class="input-group custom-search-form">
                                        <input <?php echo $disabled; ?> class="form-control" id="input-memo-idc3" name="memoc[]" value="<?php if(isset($memo_sekdes3)){ echo $memo_sekdes3; }?>">
                                        <span class="input-group-btn">
                                            <button <?php echo $disabled; ?> id="btn-memoc3" class="btn btn-default" type="button">
                                                <i class="fa fa-chevron-down"></i>
                                            </button>
                                        </span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="separator">&nbsp;</div>
                    <div class="row">
                        <div class="col-sm-12 col-md-12 col-lg-12 col-xs-12">
                            <label>Data Ketua BPD</label>
                        </div>
                    </div>
                    <div class="pembungkus">
                        <div class="row">
                            <div class="col-sm-4 col-md-4 col-lg-4 col-xs-4">
                                <div class="form-group">
                                    <label>NO ID/KTP</label>
                                    <div class="input-group custom-search-form">
                                        <input <?php echo $disabled; ?> class="form-control" id="input-ktp-id4" name="ktp[]" value="<?php if(isset($no_bpd)){ echo $no_bpd; }?>">
                                        <span class="input-group-btn">
                                            <button <?php echo $disabled; ?> id="btn-ktp4" class="btn btn-default" type="button">
                                                <i class="fa fa-chevron-down"></i>
                                            </button>
                                        </span>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="separator">&nbsp;</div>
                        <div class="row">
                            <div class="col-sm-12 col-md-12 col-lg-12 col-xs-12">
                                <div class="form-group">
                                    <label>Nama</label>
                                    <div class="input-group custom-search-form">
                                        <input <?php echo $disabled; ?> class="form-control" id="input-nama-id4" name="nama[]" value="<?php if(isset($nama_bpd)){ echo $nama_bpd; }?>">
                                        <span class="input-group-btn">
                                            <button <?php echo $disabled; ?> id="btn-nama4" class="btn btn-default" type="button">
                                                <i class="fa fa-chevron-down"></i>
                                            </button>
                                        </span>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="separator">&nbsp;</div>
                        <div class="row">
                            <div class="col-sm-12 col-md-12 col-lg-12 col-xs-12">
                                <div class="form-group">
                                    <label>Memo</label>
                                    <div class="input-group custom-search-form">
                                        <input <?php echo $disabled; ?> class="form-control" id="input-memo-ida4" name="memoa[]" value="<?php if(isset($memo_bpd1)){ echo $memo_bpd1; }?>">
                                        <span class="input-group-btn">
                                            <button <?php echo $disabled; ?> id="btn-memoa4" class="btn btn-default" type="button">
                                                <i class="fa fa-chevron-down"></i>
                                            </button>
                                        </span>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="separator">&nbsp;</div>
                        <div class="row">
                            <div class="col-sm-12 col-md-12 col-lg-12 col-xs-12">
                                <div class="form-group">
                                    <div class="input-group custom-search-form">
                                        <input <?php echo $disabled; ?> class="form-control" id="input-memo-idb4" name="memob[]" value="<?php if(isset($memo_bpd2)){ echo $memo_bpd2; }?>">
                                        <span class="input-group-btn">
                                            <button <?php echo $disabled; ?> id="btn-memob4" class="btn btn-default" type="button">
                                                <i class="fa fa-chevron-down"></i>
                                            </button>
                                        </span>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="separator">&nbsp;</div>
                        <div class="row">
                            <div class="col-sm-12 col-md-12 col-lg-12 col-xs-12">
                                <div class="form-group">
                                    <div class="input-group custom-search-form">
                                        <input <?php echo $disabled; ?> class="form-control" id="input-memo-idc4" name="memoc[]" value="<?php if(isset($memo_bpd3)){ echo $memo_bpd3; }?>">
                                        <span class="input-group-btn">
                                            <button <?php echo $disabled; ?> id="btn-memoc4" class="btn btn-default" type="button">
                                                <i class="fa fa-chevron-down"></i>
                                            </button>
                                        </span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="separator">&nbsp;</div>
                    <div class="separator">&nbsp;</div>
                    <div class="separator">&nbsp;</div>
                    <div class="separator">&nbsp;</div>
                    <div class="row">
                        <div class="col-sm-6 col-md-6 col-lg-6 col-xs-6">
                            <button id='cetak-action' tipe="1" url="<?php echo site_url("landclear/cetak_pejabat"); ?>/" type="button" class="btn btn-primary btn-sm" data-toggle="tooltip" data-placement="top" title="Cetak Ke Layar Master Pejabat">
                                <p class="fa fa-file-text" style="margin:0 0 0px;"></p>
                            </button>
                            <button <?php echo $disabled; ?> id="btn-simpan-pejabat" type="button" class="btn btn-primary btn-sm" data-toggle="tooltip" data-placement="top" title="Simpan Semua">
                                <p class="fa fa-save" style="margin:0 0 0px;"></p>
                            </button>
                            <button id="btn-batal-trans" type="button" class="btn btn-warning btn-sm" style="background-color:#C26304;">Batal Simpan</button>
                        </div>
                    </div>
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