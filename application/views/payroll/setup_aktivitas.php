<!-- untuk commit -->
<!-- Page-Level Demo Scripts - Notifications - Use for reference -->
<script type="text/javascript">
var u_site = '<?php echo site_url("payroll/getSiteList"); ?>';
</script>

<script src="<?php echo base_url();?>js/main/main.js"></script>
<script src="<?php echo base_url();?>js/main/global_modal.js"></script>
<script>
// tooltip demo

function load_jquery(){
    $('input[id^="input-akt-hk"]').autoNumeric('init', {aSep: '.', aDec: ','});  
    $('#nilai-dari').autoNumeric('init', {aSep: '.', aDec: ','});
    $('#nilai-ke').autoNumeric('init', {aSep: '.', aDec: ','});
}

$(document).ready(function() {
    load_jquery();


    $("#btn-akt-dari").click(function() {
        showAllrow("global-sel-id");
        var url = u_site;
        $.ajax({ // ajax call starts
            type : 'POST',
            url: url, // JQuery loads serverside.php
            dataType: 'json', // Choosing a JSON datatype
            data: null,
            success: function(data) // Variable data contains the data we get from serverside
            {   
                var dor =  new Array;
                var n = data.dataSiteList.length;
                if (n != 0) {
                    $('#global-modal-label').text('PT / SITE.');
                    $('#global-sel-id').html('');
                    $('#global-sel-id').append('<tbody>');
                    var html = "";
                    $.each(data.dataSiteList, function(i,row){
                        dor["kode_pt"]   = $.trim(row.kode_pt);
                        dor["no_lokasi"] = $.trim(row.no_lokasi);
                        dor["area"]      = $.trim(row.area);
                        dor["nama_pt"]   = $.trim(row.nama_pt);
                        dor["option_level"]   = $.trim(row.option_level);

                        if (dor["option_level"] == 0 || dor["option_level"] == 1 || dor["option_level"] == 2){
                            html += '<tr style="background-color:#dff0d8; cursor:not-allowed;">';
                        }else{
                            html += '<tr>';
                        }

                        if (dor["option_level"] == 0) {
                            html += "<td>"+dor["kode_pt"]+" <td>"+dor["nama_pt"]+"</td><td style='display:none;'>"+dor["no_lokasi"]+"</td>";
                        };
                        
                        if(dor["option_level"] == 1){
                            html += "<td>"+dor["kode_pt"]+" <td style='padding-left:45px;'>"+dor["nama_pt"]+"</td><td style='display:none;'>"+dor["no_lokasi"]+"</td>";
                        }

                        if(dor["option_level"] == 2){
                            html += "<td>"+dor["kode_pt"]+"<td style='padding-left:65px;'>"+dor["nama_pt"]+"</td><td style='display:none;'>"+dor["no_lokasi"]+"</td>";
                        }

                        if(dor["option_level"] == 3){
                            html += "<td>"+dor["kode_pt"]+"<td style='padding-left:85px;'>"+dor["nama_pt"]+"</td><td style='display:none;'>"+dor["no_lokasi"]+"</td><td style='display:none;'>"+dor["option_level"]+"</td>";
                        }
                        html += "</tr>";  
                    });
                    $('#global-sel-id').attr('modal','dari_list');
                    $('#global-sel-id').append(html);
                    $('#global-sel-id').append('</tbody>');
                    $('#global-modal').modal('show');
                }else{
                    jAlert('Data Kosong!','Warning');
                }
            }
        });
    });

    $(document).on('click', 'input[id^="input-akt-id"]' ,function() {
        showAllrow("global-sel-id");
        var site_id = $('#input-site-id').val();
        var dept = $('#input-bagian-id').val();
        index = parseInt($(this).closest('tr').attr('index'));
        $.ajax({ // ajax call starts
            url: '<?php echo site_url("payroll/getAktivitasDetail"); ?>/'+site_id+'/'+dept, // JQuery loads serverside.php
            dataType: 'json', // Choosing a JSON datatype
            data: null,
            success: function(data) // Variable data contains the data we get from serverside
            { 
                var dor     =   new Array;
                var n = data.data.length;
                if (n != 0) {
                    $('#global-modal-label').text('Kode Aktivitas');
                    $('#global-sel-id').html('');
                    $('#global-sel-id').append('<tbody>');
                    $.each(data.data, function(i,row){
                        var parent_name = "";
                        dor["KODE_ACTIVITY"]    = $.trim(row.KODE_ACTIVITY);
                        dor["NAMA_ACTIVITY"]    = $.trim(row.NAMA_ACTIVITY);
                        dor["LEVEL"]            = $.trim(row.LEVEL);

                        if(dor["LEVEL"] == 2){
                            $('#global-sel-id').append('<tr style="background-color:#dff0d8; cursor:not-allowed;"><td>'+dor["KODE_ACTIVITY"]+'</td><td>'+dor["NAMA_ACTIVITY"]+'</td></tr>');
                        }

                        if(dor["LEVEL"] == 3){
                            $('#global-sel-id').append('<tr style="background-color:#dff0d8; cursor:not-allowed;"><td>'+dor["KODE_ACTIVITY"]+'</td><td style="padding-left:45px;">'+dor["NAMA_ACTIVITY"]+'</td></tr>');
                        }

                        if(dor["LEVEL"] == 4){
                            parent_name = dor["NAMA_ACTIVITY"];
                            $('#global-sel-id').append('<tr style="background-color:#dff0d8; cursor:not-allowed;"><td>'+dor["KODE_ACTIVITY"]+'</td><td style="padding-left:65px;">'+dor["NAMA_ACTIVITY"]+'</td></tr>');
                        }

                        if(dor["LEVEL"] == 5){
                            $('#global-sel-id').append('<tr id="'+dor["KODE_ACTIVITY"]+'"  attrname="'+parent_name+'-'+dor["NAMA_ACTIVITY"]+'"><td>'+dor["KODE_ACTIVITY"]+'</td><td style="padding-left:85px;">'+dor["NAMA_ACTIVITY"]+'</td></tr>');
                        }
                    });
                    
                    $('#global-sel-id').append('</tbody>');
                    $('#global-modal').modal('show');
                    $('#global-sel-id').attr('modal','list_aktivitas'+index);
                }
            }
        });   
        //};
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
        }else if (modal == 'dept_list') {
            if (typeof row[0] !== "undefined") {
                $('#input-bagian-id').val($.trim(row[0]));
                $('#input-bagian-name').val($.trim(row[1]));
                $('#global-modal').modal('hide');
                load_data();
            }
        }else if (modal.indexOf('list_aktivitas') >= 0){
            if (typeof row[0] !== "undefined") {
                var index = modal.replace('list_aktivitas','');
                var id = $.trim(row[0]);
                var name = $.trim(row[1]);

                var penampung = new Array();
                $("input:text[id^='input-akt-id']").each(function(){
                   penampung.push($(this).val());
                });

                if(jQuery.inArray(id, penampung )== -1){
                    $('#input-akt-id'+index).val(id);
                    $('#input-akt-name'+index).val(name);
                    $('#global-modal').modal('hide'); 
                }else{
                    jAlert('Kode Aktivitas sudah ada!','Warning');
                }
            };
         }else if (modal == 'dari_list') {
            if (typeof row[0] !== "undefined") {

                var pool = new Array();
                $('button[id^="btn-sync"]').each(function(i,row) {
                    disabled_db = $(this).attr('disabled');
                    pool.push(disabled_db);
                });

                if(jQuery.inArray('disabled', pool )!= -1){
                    jAlert("Batal simpan terlebih dahulu!","Warning");
                    return false;
                };

                var penampung = new Array();
                var kode_pt = $('#input-site-id').val();
                var dept = $('#input-bagian-id').val();

                jConfirm('Apakah anda yakin akan menambah aktivitas?', 'Confirmation Dialog', function(r) {
                    if(r){

                        if (kode_pt == row[0]) {
                             jAlert("Tidak bisa memilih PT yang sama!","Warning");
                            return false;
                        };

                        $("input:text[id^='input-akt-id']").each(function(){
                            if ($(this).val() != '-') {
                                penampung.push($(this).val());
                            };
                        });

                        var url = '<?php echo site_url("payroll/getSiteDetail"); ?>/'+row[0]+'/'+dept;
                        $.ajax({ // ajax call starts
                            url: url, // JQuery loads serverside.php
                            dataType: 'json', // Choosing a JSON datatype
                            data: null,
                            success: function(data) // Variable data contains the data we get from serverside
                            { 
                                var dor     =   new Array;
                                var n = data.data.length;
                                var i = 0;
                                var ind = 0;
                                
                                if (n != 0) {
                                    if (penampung.length == 0) {
                                        $('#tbl-input-setup').html('');
                                    }else{
                                        ind = penampung.length;
                                    }

                                    i = i+parseInt(ind);
                                    $.each(data.data, function(i,row){ 
                                        dor["kode_activity"]    = $.trim(row.kode_activity);
                                        dor["nama_pekerjaan"]   = $.trim(row.nama_pekerjaan);
                                        dor["nilai_hk"]         = $.trim(row.nilai_hk);
                                        dor["flag"]             = $.trim(row.flag);
                                        if (dor["nilai_hk"].length == 0) {
                                            dor["nilai_hk"] = 0;
                                        };

                                        if(jQuery.inArray($.trim(row.kode_activity), penampung )== -1){
                                           var _data = [dor["kode_activity"],
                                                        dor["nama_pekerjaan"],
                                                        dor["nilai_hk"],
                                                        dor["flag"]];

                                            append_table(i,_data);
                                            //row_saved('#btn-sync'+i,row.flag);
                                        }
                                    });
                                    

                                    $('#jml').html('Jumlah Baris :'+n);
                                    load_jquery();

                                    $('#input-akt-dari').val();
                                    $('#global-modal').modal('hide');   
                                }else{
                                    jAlert('Site tidak memiliki kode Aktivitas!','Warning');
                                }
                            }
                        });
                    }
                });
            }
        }
    });

    $('#btn-atk-master').click(function (event) {
        jConfirm('Apakah anda yakin akan menambah aktivitas?', 'Confirmation Dialog', function(r) {
            if(r){
                var pool = new Array();
                $('button[id^="btn-sync"]').each(function(i,row) {
                    disabled_db = $(this).attr('disabled');
                    pool.push(disabled_db);
                });

                if(jQuery.inArray('disabled', pool )!= -1){
                    jAlert("Batal simpan terlebih dahulu!","Warning");
                    return false;
                };

                var penampung = new Array();
                var kode_pt = $('#input-site-id').val();
                var dept = $('#input-bagian-id').val();

                if (kode_pt.length > 0) {

                    $("input:text[id^='input-akt-id']").each(function(){
                        if ($(this).val() != '-') {
                            penampung.push($(this).val());
                        };
                    });

                    var url = '<?php echo site_url("payroll/getAktivitasDetailFull"); ?>/'+kode_pt+'/'+dept;  
                    $.ajax({ // ajax call starts
                        url: url, // JQuery loads serverside.php
                        dataType: 'json', // Choosing a JSON datatype
                        data: null,
                        success: function(data) // Variable data contains the data we get from serverside
                        { 
                            var dor     =   new Array;
                            var n = data.data.length;
                            var i = 0;
                            var ind = 0;
                            
                            if (n != 0) {
                                if (penampung.length == 0) {
                                    $('#tbl-input-setup').html('');
                                }else{
                                    ind = penampung.length;
                                }

                                i = i+parseInt(ind);
                                $.each(data.data, function(i,row){ 
                                    dor["kode_activity"]    = $.trim(row.kode_activity);
                                    dor["nama_pekerjaan"]   = $.trim(row.nama_pekerjaan);
                                    dor["nilai_hk"]         = $.trim(row.nilai_hk);
                                    dor["flag"]             = $.trim(row.flag);
                                    if (dor["nilai_hk"].length == 0) {
                                        dor["nilai_hk"] = 0;
                                    };

                                    if(jQuery.inArray($.trim(row.kode_activity), penampung )== -1){
                                       var _data = [dor["kode_activity"],
                                                    dor["nama_pekerjaan"],
                                                    dor["nilai_hk"],
                                                    dor["flag"]];

                                        append_table(i,_data);
                                        //row_saved('#btn-sync'+i,row.flag);
                                    }
                                });
                                $('#jml').html('Jumlah Baris :'+n);
                                load_jquery();  
                            }else{
                                jAlert('Data Kosong!','Warning');
                                reset_data();
                            }
                        }
                    });
                }else{
                    alert("Site Harus dipilih");
                }
            }
        });
    });


    $('#btn-ubah-hk').click(function (event) {
        var pool = new Array();
        $('button[id^="btn-sync"]').each(function(i,row) {
            disabled_db = $(this).attr('disabled');
            pool.push(disabled_db);
        });

        if(jQuery.inArray('disabled', pool )!= -1){
            jAlert("Batal simpan terlebih dahulu!","Warning");
            return false;
        };
        
        var nilaiSebelum = $('#nilai-dari').val();
        var nilaiSesudah = $('#nilai-ke').val();
        $("input:text[id^='input-akt-hk']").each(function(){
            var nilai = $(this).val();
            if (nilai == nilaiSebelum) {
                if (nilaiSesudah.length == 0) {
                    $(this).val('0'); 
                }else{
                    $(this).val(nilaiSesudah);
                };
            };
        })
        $('#modal-nilai-hk').modal('hide');
    });
});


function load_data(){
    var site_id = $('#input-site-id').val();
    var jenis = $('#input-bagian-id').val();
    var url = '<?php echo site_url("payroll/getSiteDetail"); ?>/'+site_id+'/'+jenis;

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

                    dor["kode_activity"]    = $.trim(row.kode_activity);
                    dor["nama_pekerjaan"]   = $.trim(row.nama_pekerjaan);
                    dor["nilai_hk"]         = $.trim(row.nilai_hk);
                    dor["flag"]             = $.trim(row.flag);
                    dor["flag2"]            = $.trim(row.flag2);

                    var _data = [dor["kode_activity"],
                                dor["nama_pekerjaan"],
                                dor["nilai_hk"],
                                dor["flag"]];
                    
                    append_table(i,_data);
                    row_saved('#btn-sync'+i,row.flag);
                }); 
                $('#jml').html('Jumlah Baris :'+n);
            }else{
                jAlert('Data Kosong!','Warning');
                reset_data();
            }
            load_jquery();
        }
    });    
}

function add_row(){
    var len = $('#tbl-input-setup tr:last').closest('tr').attr('index');
    var i = parseInt(len) + 1;
    var jum = parseInt(i)+1;

    var data = ['-','-','0','1'];
    append_table(i,data);
    $('#jml').html('Jumlah Baris :'+jum);
}

function reset_data(){
    $('#tbl-input-setup').html("");

    var data = ['-','-','0','1'];
    append_table(0,data);
    $('#jml').html('Jumlah Baris :'+1);
}

function append_table(i,data){
    var input_id = "input-akt-id"+i;
    var input_name = "input-akt-name"+i;
    var input_hk = "input-akt-hk"+i;
    var input_chbox = "chk-box"+i;

    var sync_id = "btn-sync"+i;
    var icon1 = "sync"+i;
    var icon2 = "de-sync"+i;
    var last_id = "input-last-id"+i;

    $('#tbl-input-setup').append('<tr index="'+i+'">'
        +'<td>'
            +'<input type="checkbox" id="'+input_chbox+'" />'
        +'</td>'
        +'<td>' 
            +'<button id="'+sync_id+'" type="button" class="btn btn-sync btn-sm">'
                +'<p id="'+icon1+'" class="fa  fa-rotate-right" style="margin:0 0 0px;"></p>'
                +'<p id="'+icon2+'" class="fa  fa-refresh" style="margin:0 0 0px;display:none;" ></p>'
            +'</button>'
        +'</td>'
        +'<td>'
            +'<input id="'+input_id+'" name="kode_activity[]" class="main form-control field-container id" value="'+data[0]+'" readonly="readonly">'
            +'<input id="'+last_id+'" name="last-data[]" value="'+data[0]+'" class="last form-control" style="display:none;">'
        +'</td>'
        +'<td>'
            +'<input id="'+input_name+'" name="nama_pekerjaan[]" class="label-container ket" value="'+data[1]+'" readonly="readonly">'
        +'</td>'
        +'<td>'
            +'<input id="'+input_hk+'" name="nilai_hk[]" class="form-control" type="text" style="width:200px;text-align:right;" value="'+data[2]+'"/>'
        +'</td>'
    +'</tr> ');
}
</script>

<h1 class="page-header">Setup Upah Harian</h1>
<h5><a href="<?php echo site_url('payroll');?>">Payroll</a> / Upah Harian</h5>
<div class="panel panel-default">
    <div class="panel-heading  header-container">
        <div class="row">
            <div class="col-sm-12 col-md-12 col-lg-12 col-xs-12">
                <div class="form-inline">
                    <center>
                        <label style="font-size:24px;" class="header-label">Setup Upah Harian</label>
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
        <form role="form" method="POST" action="<?php echo site_url('payroll/proses_aktivitas'); ?>"  method="POST" class="form-submit" name="" sync="sync">
            <!--##-->
            <div id="top-modul">
                <input id="modul" value="setup" style="display:none;"/>
                <input id="h_flag" value="1" style="display:none;"/>
                <input id="method" name="method" value="insert:all" style="display:none;"/>
            </div>
            <div id="head-modul">
                <!--##-->
                <div class="col-sm-12 col-md-12 col-lg-12 col-xs-12">
                    <div class="row">
                        <div class="col-sm-2 col-md-3 col-lg-2 col-xs-2">
                            <div class="form-group">
                                <label>PT/SITE</label>
                                <div class="input-group custom-search-form">
                                    <input class="form-control" id="input-site-id" name="input-site-id" value="<?php if(isset($site_id)){ echo $site_id; } ?>" readonly="readonly">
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
                                <input class="form-control n_need" readonly="readonly" id="input-site-name" value="<?php if(isset($site['nama_pt'])){ echo $site_fullname." - ".$site['nama_pt']; } ?>">
                            </div>
                        </div>
                    </div>
                    <div class="separator">&nbsp;</div>
                </div>
                <!--LEFT COL-->
                <div class="col-sm-6 col-md-6 col-lg-6 col-xs-6">
                    <div class="row">
                        <div class="col-sm-4 col-md-5 col-lg-4 col-xs-4">
                            <div class="form-group">
                                <label>Bagian</label>
                                <div class="input-group custom-search-form">
                                    <input class="form-control" id="input-bagian-id" name="input-bagian-id" value="<?php if(isset($dept)){ echo $dept; }else{ echo '1'; }?>" readonly="readonly">
                                    <span class="input-group-btn">
                                        <button id="btn-pt" class="btn btn-default btn-modal" type="button" url="<?php echo site_url('setup/list_lokasi'); ?>" label="Lokasi" attr-table="kode_lokasi#nama_lokasi" attr-hidden="" attr-target="dept_list">
                                            <i class="fa fa-chevron-down"></i>
                                        </button>
                                    </span>
                                </div>
                            </div>
                        </div>
                        <div class="col-sm-6 col-md-6 col-lg-6 col-xs-6">
                            <label>&nbsp;</label>
                            <div class="form-group">
                                <input class="form-control n_need" readonly="readonly" id="input-bagian-name" name="input-bagian-name"  value="<?php if(isset($dept_name)){ echo $dept_name; }else{ echo 'TANAMAN'; } ?>">
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-sm-4 col-md-5 col-lg-4 col-xs-4">
                            <div class="form-group">
                                <label>Rubah Nilai HK</label>
                                <input id="nilai-dari" class="form-control n_need" placeholder="Dari">
                            </div>
                        </div>
                        <div class="col-sm-4 col-md-5 col-lg-4 col-xs-4">
                            <div class="form-group">
                                <label>&nbsp;</label>
                                <input id="nilai-ke" class="form-control n_need" placeholder="Menjadi">
                            </div>
                        </div>
                        <div class="col-sm-4 col-md-5 col-lg-4 col-xs-4">
                            <div class="form-group">
                                <label>&nbsp;</label>
                                <button type="button" class="btn btn-primary" id="btn-ubah-hk" style="margin-top:25px;">Ubah</button>
                            </div>
                        </div>
                    </div>
                </div>
                <!--RIGHT COL-->
                <div class="col-sm-6 col-md-6 col-lg-6 col-xs-6">
                    <div class="row" style="margin-top:28px;">
                        <div class="col-sm-12 col-md-12 col-lg-12 col-xs-12">
                            <button id="btn-atk-master" type="button" class="btn btn-primary n_need" >Tambahkan Aktivitas dari Master Aktivitas</button>
                        </div>
                    </div>
                    <div class="row" style="margin-top:28px;">
                        <div class="col-sm-4 col-md-5 col-lg-3 col-xs-4" >
                            <button disabled="disabled" type="button" class="btn btn-info" data-toggle="modal" data-target="#site2-modal" >Tambahkan Dari :</button>
                        </div>
                        <div class="col-sm-4 col-md-7 col-lg-4 col-xs-4">
                            <div class="col-sm-12 col-md-12 col-lg-12 col-xs-12">
                                <div class="form-group">
                                    <div class="input-group custom-search-form">
                                        <input class="form-control n_need" id="input-akt-dari" readonly="readonly">
                                        <span class="input-group-btn">
                                            <button id="btn-akt-dari" class="btn btn-default" type="button">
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
                </div>
            </div>
            <div class="col-sm-12 col-md-12 col-lg-12 col-xs-12">
                <div class="row" id="table-row">
                    <table id="table-fixed" class="table table-striped table-bordered table-hover"  style="margin-bottom:-5px;">
                        <thead>
                            <tr>
                                <th style="width:10px;">
                                    <input type="checkbox" id="check-all"/>
                                </th>
                                <th></th>
                                <th style="text-align:center;">Aktivitas</th>
                                <th>Keterangan</th>
                                <th>Nilai HK</th>
                            </tr>
                        </thead>
                        <tbody id="tbl-input-setup">
                            <tr>
                                <td>
                                    <input type="checkbox"/>
                                </td>
                                <td> 
                                    <button id="btn-sync-a0" type="button" class="btn btn-sm btn-sync">
                                        <p id="sync-a0" class="fa  fa-rotate-right" style="margin:0 0 0px;"></p>
                                        <p id="de-sync-a0" class="fa  fa-refresh" style="margin:0 0 0px;display:none;" ></p>
                                    </button>
                                </td>
                                <td> 
                                    <input id="input-akt-id0"  name="kode_activity[]" class="main form-control field-container id" readonly="readonly">
                                    <input id="input-last-id0" name="last-data[]" class="last form-control" style="display:none;">
                                </td>
                                <td>
                                    <input id="input-akt-name0" name="nama_pekerjaan[]" class="label-container ket" readonly="readonly">
                                </td>
                                <td>
                                    <input id="input-akt-hk0" name="nilai_hk[]" class="form-control" type="text" style="width:200px;text-align:right;" value="0" />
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
                    <button id='cetak-action'  url="<?php echo site_url("payroll/cetak_aktivitas"); ?>/" type="button" class="btn btn-primary btn-sm" data-toggle="tooltip" data-placement="top" title="Cetak ke Layar Data Nilai Aktivitas">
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
88</div>88