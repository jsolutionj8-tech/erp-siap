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


    $("#btn-pt-sumber").click(function() {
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
                    jAlert("Masih ada baris yang terkunci. Centang semua baris lalu klik <b>Buka kunci</b> terlebih dahulu.","Info");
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
                    jAlert("Masih ada baris yang terkunci. Centang semua baris lalu klik <b>Buka kunci</b> terlebih dahulu.","Info");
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
                    jAlert('Pilih PT / Site dulu.','Info');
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
            jAlert("Masih ada baris yang terkunci. Centang semua baris lalu klik <b>Buka kunci</b> terlebih dahulu.","Info");
            return false;
        };
        
        var nilaiSebelum = $('#nilai-dari').val();
        var nilaiSesudah = $('#nilai-ke').val();
        if (nilaiSebelum.length == 0) {
            jAlert('Isi dulu nilai lama yang ingin diganti.','Info');
            return false;
        }
        var angka_hk = function(v) { return parseFloat(String(v).replace(/\./g, '').replace(',', '.')) || 0; };
        var diganti = 0;
        $("input:text[id^='input-akt-hk']").each(function(){
            if (angka_hk($(this).val()) == angka_hk(nilaiSebelum)) {
                if (nilaiSesudah.length == 0) {
                    $(this).val('0'); 
                }else{
                    $(this).val(nilaiSesudah);
                };
                diganti++;
            };
        })
        jAlert(diganti ? diganti+' nilai diganti. Klik <b>Simpan semua</b> untuk menyimpan.' : 'Tidak ada nilai '+nilaiSebelum+' di daftar.','Info');
    });
});


function load_data(){
    $('#head-modul :input').removeAttr('disabled');
    $('#blok-key').hide();
    $('#check-all').prop('checked', false);
    $('#cari-akt').val('');
    $('#kosong-akt').hide();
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
                jAlert('Belum ada nilai aktivitas untuk PT dan bagian ini.<br>Klik <b>Tambah dari master aktivitas</b> atau <b>Salin dari PT lain</b> untuk mulai.','Info');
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

<?php
$e = function($v) { return htmlspecialchars(trim((string) $v), ENT_QUOTES, 'UTF-8'); };
$dept_aktif = isset($dept) ? trim($dept) : '1';
$dept_nama = isset($dept_name) ? $dept_name : 'TANAMAN';
?>
<div class="setakt">
    <div class="kepala">
        <p>Atur nilai upah per HK untuk setiap aktivitas, per PT dan bagian. Nilai ini dipakai saat input aktivitas harian.</p>
        <button id="cetak-action" url="<?php echo site_url("payroll/cetak_aktivitas"); ?>/" type="button" class="btn btn-default" title="Cetak daftar nilai aktivitas (PDF)"><i class="fa fa-print"></i> Cetak</button>
    </div>

    <div id="blok-key" class="kunci" style="display:none;">
        <i class="fa fa-lock"></i> Nilai sudah disimpan dan terkunci. Untuk mengubah, centang barisnya lalu klik <b>Buka kunci</b>.
    </div>

    <div class="backdrop"></div><div class="modals"><img src="<?php echo base_url();?>/img/loading.gif" alt="" title="" /></div>
    <form role="form" method="POST" action="<?php echo site_url('payroll/proses_aktivitas'); ?>" class="form-submit" name="" sync="sync">
        <div id="top-modul">
            <input id="modul" value="setup" style="display:none;"/>
            <input id="h_flag" value="1" style="display:none;"/>
            <input id="method" name="method" value="insert:all" style="display:none;"/>
        </div>

        <section id="head-modul" class="kotak">
            <div class="baris-pt">
                <div class="isian">
                    <label for="input-site-id">PT / Site <span class="wajib">wajib</span></label>
                    <div class="input-group">
                        <input class="form-control pilih" id="input-site-id" name="input-site-id" value="<?php if(isset($site_id)){ echo $e($site_id); } ?>" readonly="readonly" placeholder="Pilih PT">
                        <span class="input-group-btn">
                            <button id="btn-site" class="btn btn-default" type="button" title="Pilih PT / Site"><i class="fa fa-search"></i></button>
                        </span>
                    </div>
                </div>
                <div class="isian lebar">
                    <label>&nbsp;</label>
                    <input class="form-control n_need pilih" readonly="readonly" id="input-site-name" placeholder="Klik untuk memilih PT / Site" value="<?php if(isset($site['nama_pt'])){ echo $e($site_fullname." - ".$site['nama_pt']); } ?>">
                </div>
            </div>
            <div class="isian">
                <label>Bagian</label>
                <input type="hidden" id="input-bagian-id" name="input-bagian-id" value="<?php echo $e($dept_aktif); ?>">
                <input type="hidden" id="input-bagian-name" name="input-bagian-name" value="<?php echo $e($dept_nama); ?>">
                <div class="pil-bagian" role="tablist">
                    <?php foreach ($daftar_bagian as $b) { ?>
                        <a href="#" role="tab" class="<?php echo trim($b->kode_lokasi) == $dept_aktif ? 'aktif' : ''; ?>" data-kode="<?php echo $e($b->kode_lokasi); ?>" data-nama="<?php echo $e($b->nama_lokasi); ?>"><?php echo $e(ucwords(strtolower($b->nama_lokasi))); ?></a>
                    <?php } ?>
                </div>
            </div>
        </section>

        <section class="kotak isi">
            <div class="alat">
                <div class="grup">
                    <button id="btn-atk-master" type="button" class="btn btn-utama n_need" title="Ambil semua aktivitas bagian ini dari Master Aktivitas yang belum ada di daftar"><i class="fa fa-download"></i> Tambah dari master aktivitas</button>
                    <button id="btn-salin-pt" type="button" class="btn btn-default" title="Salin daftar aktivitas dan nilainya dari PT lain"><i class="fa fa-clone"></i> Salin dari PT lain</button>
                    <button id="btn-add-row" type="button" class="btn btn-default" title="Tambah satu baris kosong"><i class="fa fa-plus"></i> Tambah baris</button>
                    <span class="pemisah"></span>
                    <button id="btn-batal-satuan" type="button" class="btn btn-default" title="Buka kunci baris yang dicentang supaya nilainya bisa diubah"><i class="fa fa-unlock"></i> Buka kunci</button>
                    <button id="btn-hapus-detail" type="button" class="btn btn-default merah" title="Hapus baris yang dicentang"><i class="fa fa-trash-o"></i> Hapus</button>
                </div>
                <div class="cari">
                    <i class="fa fa-search"></i>
                    <input id="cari-akt" type="search" class="form-control" placeholder="Cari kode / aktivitas" autocomplete="off">
                </div>
            </div>

            <div class="massal">
                <i class="fa fa-magic"></i>
                <span>Ganti massal: semua nilai HK</span>
                <input id="nilai-dari" class="form-control n_need" placeholder="mis. 75.550" title="Nilai lama">
                <span>menjadi</span>
                <input id="nilai-ke" class="form-control n_need" placeholder="nilai baru" title="Nilai baru">
                <button type="button" class="btn btn-default" id="btn-ubah-hk"><i class="fa fa-check"></i> Terapkan</button>
                <small>Baris harus dibuka kuncinya dulu. Perubahan baru tersimpan setelah klik <b>Simpan semua</b>.</small>
            </div>

            <div class="salin-dari" style="display:none;">
                <input class="form-control n_need" id="input-akt-dari" readonly="readonly">
                <button id="btn-pt-sumber" class="btn btn-default" type="button">Pilih PT sumber</button>
            </div>

            <div id="bingkai" class="gulung">
                <table id="tabel-akt">
                    <thead>
                        <tr>
                            <th class="k-cek"><input type="checkbox" id="check-all" title="Centang semua yang tampil"/></th>
                            <th class="k-simpan">Simpan</th>
                            <th class="k-kode">Kode aktivitas</th>
                            <th>Nama aktivitas</th>
                            <th class="k-nilai">Nilai per HK (Rp)</th>
                        </tr>
                    </thead>
                    <tbody id="tbl-input-setup">
                        <tr index="0">
                            <td><input type="checkbox" id="chk-box0"/></td>
                            <td>
                                <button id="btn-sync0" type="button" class="btn btn-sync btn-sm">
                                    <p id="sync0" class="fa  fa-rotate-right" style="margin:0 0 0px;"></p>
                                    <p id="de-sync0" class="fa  fa-refresh" style="margin:0 0 0px;display:none;" ></p>
                                </button>
                            </td>
                            <td>
                                <input id="input-akt-id0" name="kode_activity[]" class="main form-control field-container id" value="-" readonly="readonly">
                                <input id="input-last-id0" name="last-data[]" value="-" class="last form-control" style="display:none;">
                            </td>
                            <td><input id="input-akt-name0" name="nama_pekerjaan[]" class="label-container ket" value="-" readonly="readonly"></td>
                            <td><input id="input-akt-hk0" name="nilai_hk[]" class="form-control" type="text" style="width:200px;text-align:right;" value="0" /></td>
                        </tr>
                    </tbody>
                </table>
                <div id="kosong-akt" class="kosong" style="display:none;"><i class="fa fa-search"></i> Tidak ada aktivitas yang cocok dengan pencarian.</div>
            </div>
            <p class="catatan"><span id="jml">Jumlah Baris :1</span> · Klik kode aktivitas untuk memilih dari daftar. Nilai 0 ditandai oranye.</p>
        </section>

        <div class="bilah lower-container">
            <div class="ringkas">
                <div><small>Aktivitas</small><b id="r-jumlah">0</b></div>
                <div><small>Tersimpan</small><b id="r-simpan">0</b></div>
                <div><small>Belum disimpan</small><b id="r-belum">0</b></div>
                <div><small>Nilai masih 0</small><b id="r-nol">0</b></div>
                <div><small>Nilai terbanyak</small><b id="r-umum">-</b></div>
            </div>
            <div class="aksi">
                <button id="btn-simpan" type="button" class="btn btn-utama" title="Simpan seluruh daftar untuk PT dan bagian ini"><i class="fa fa-save"></i> Simpan semua</button>
            </div>
        </div>
    </form>
</div>

<!-- Modal -->
<div class="modal fade" id="global-modal" tabindex="-1" role="dialog" aria-labelledby="global-modal-label" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
                <h4 class="modal-title" id="global-modal-label">Pilih</h4>
                <div>&nbsp;</div>
                <div class="input-group custom-search-form">                   
                    <input type="text" class="form-control" placeholder="Ketik untuk mencari..." name="filterModal" id="searchModal1" title="global-sel-id-mandor">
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

<style>
.setakt{--h:#1f6b45;--hg:#154d31;--hm:#e7f3ec;--t:#1f2a24;--m:#5b6a62;--g:#dfe6e2;color:var(--t);padding-bottom:8px}
.setakt .kepala{display:flex;align-items:center;justify-content:space-between;gap:12px;flex-wrap:wrap;margin:-6px 0 14px}
.setakt .kepala p{margin:0;color:var(--m);max-width:760px}
.setakt .kotak{background:#fff;border:1px solid var(--g);border-radius:10px;box-shadow:0 1px 2px rgba(16,40,28,.05);margin-bottom:14px}
.setakt .btn{border-radius:7px}
.setakt .btn-utama{background:var(--h);border-color:var(--h);color:#fff;font-weight:600}
.setakt .btn-utama:hover,.setakt .btn-utama:focus{background:var(--hg);border-color:var(--hg);color:#fff}
.setakt #btn-hapus-detail,.setakt #btn-batal-satuan{background:#fff !important;border-color:#ccc !important}
.setakt .btn-default.merah{color:#b3382c !important}
.setakt .btn-default.merah:hover{background:#fdf1f0;border-color:#e6b4ae}
.setakt .kunci{background:var(--hm);border:1px solid #b9dbc7;color:var(--hg);border-radius:8px;padding:10px 14px;margin-bottom:14px}
.setakt label{display:block;font-size:12px;font-weight:600;color:var(--m);margin:0 0 5px}
.setakt .wajib{font-weight:400;color:#b07a00;margin-left:2px}
.setakt .form-control{border-radius:7px;border-color:var(--g);box-shadow:none;height:38px}
.setakt .form-control:focus{border-color:var(--h);box-shadow:0 0 0 3px rgba(31,107,69,.12)}
.setakt .input-group .form-control{border-radius:7px 0 0 7px}
.setakt .input-group-btn .btn{height:38px;border-radius:0 7px 7px 0;border-color:var(--g)}
.setakt .pilih{cursor:pointer;background:#fff}
.setakt #head-modul{padding:16px;display:flex;flex-direction:column;gap:14px}
.setakt .baris-pt{display:grid;grid-template-columns:220px 1fr;gap:12px}
.setakt .pil-bagian{display:flex;gap:6px;flex-wrap:wrap}
.setakt .pil-bagian a{padding:7px 16px;border:1px solid var(--g);border-radius:20px;color:var(--t);text-decoration:none;font-weight:500;background:#fff}
.setakt .pil-bagian a:hover{border-color:var(--h);color:var(--h)}
.setakt .pil-bagian a.aktif{background:var(--h);border-color:var(--h);color:#fff}
.setakt .isi{padding:0}
.setakt .alat{display:flex;justify-content:space-between;gap:10px;flex-wrap:wrap;padding:14px 16px 10px}
.setakt .grup{display:flex;gap:6px;flex-wrap:wrap;align-items:center}
.setakt .pemisah{width:1px;height:26px;background:var(--g);margin:0 4px}
.setakt .cari{position:relative;width:240px}
.setakt .cari i{position:absolute;left:11px;top:12px;color:#8a978f}
.setakt .cari .form-control{padding-left:32px}
.setakt .massal{display:flex;align-items:center;gap:8px;flex-wrap:wrap;margin:0 16px 12px;padding:9px 12px;background:#f7faf8;border:1px dashed #cfdcd4;border-radius:8px;font-size:13px}
.setakt .massal>i{color:var(--h)}
.setakt .massal .form-control{width:130px;height:32px;text-align:right}
.setakt .massal .btn{height:32px;padding:4px 12px}
.setakt .massal small{color:var(--m);flex-basis:100%;padding-left:22px}
.setakt .gulung{max-height:calc(100vh - 150px);min-height:240px;overflow:auto;border-top:1px solid var(--g);border-bottom:1px solid var(--g)}
.setakt #tabel-akt{width:100%;border-collapse:separate;border-spacing:0;margin:0}
.setakt #tabel-akt th{position:sticky;top:0;z-index:2;background:#f4f7f5;color:var(--m);font-size:12px;font-weight:600;text-transform:uppercase;letter-spacing:.03em;padding:9px 10px;border-bottom:1px solid var(--g);white-space:nowrap}
.setakt #tabel-akt td{padding:5px 10px;border-bottom:1px solid #edf1ee;vertical-align:middle}
.setakt #tabel-akt tbody tr:hover td{background:#f6faf7}
.setakt #tabel-akt tbody tr.dipilih td{background:#eef6f1}
.setakt .k-cek{width:38px;text-align:center}
.setakt #tabel-akt td:first-child{text-align:center}
.setakt .k-simpan{width:64px}
.setakt .k-kode{width:170px}
.setakt .k-nilai{width:190px;text-align:right}
.setakt #tabel-akt input[name="kode_activity[]"]{height:32px;width:150px;cursor:pointer;font-variant-numeric:tabular-nums}
.setakt #tabel-akt input[name="nama_pekerjaan[]"]{border:0;background:transparent;width:100%;min-width:260px;outline:0;color:var(--t)}
.setakt #tabel-akt input[name="nilai_hk[]"]{height:32px;width:170px !important;margin-left:auto;font-weight:600;font-variant-numeric:tabular-nums}
.setakt #tabel-akt input[name="nilai_hk[]"].nol{border-color:#e0a100;background:#fffaf0}
.setakt #tabel-akt input[disabled]{background:#f4f6f5;color:#46524b;cursor:not-allowed}
.setakt #tabel-akt input[name="nama_pekerjaan[]"][disabled]{background:transparent}
.setakt #tabel-akt .btn-sync{background-color:#c77700 !important;border:0;color:#fff;width:32px;height:30px;padding:0;margin:0;opacity:1}
.setakt #tabel-akt .btn-sync[style*="0, 153, 0"],.setakt #tabel-akt .btn-sync[style*="009900"]{background-color:#1f6b45 !important}
.setakt #tabel-akt .btn-sync .fa-rotate-right:before{content:"\f0c7"}
.setakt #tabel-akt .btn-sync .fa-refresh:before{content:"\f00c"}
.setakt .kosong{padding:28px;text-align:center;color:var(--m)}
.setakt .catatan{margin:0;padding:9px 16px;color:var(--m);font-size:12px}
.setakt .bilah{position:sticky;bottom:0;z-index:20;display:flex;justify-content:space-between;align-items:center;gap:12px;flex-wrap:wrap;background:#fff;border:1px solid var(--g);border-radius:10px;box-shadow:0 -4px 14px rgba(16,40,28,.08);padding:10px 16px}
.setakt .ringkas{display:flex;gap:22px;flex-wrap:wrap}
.setakt .ringkas small{display:block;color:var(--m);font-size:12px}
.setakt .ringkas b{font-size:18px;font-variant-numeric:tabular-nums}
.setakt .ringkas b.perlu{color:#b07a00}
.setakt .bilah .btn-utama{height:40px;padding:0 20px}
#global-modal #global-sel-id tr{cursor:pointer}
#global-modal #global-sel-id tr:hover td{background:#eef6f1}
@media (max-width:767px){
  .setakt .baris-pt{grid-template-columns:1fr}
  .setakt .baris-pt .lebar label{display:none}
  .setakt .cari{width:100%}
  .setakt .pemisah{display:none}
  .setakt .gulung{max-height:65vh}
  .setakt .ringkas{gap:14px}
  .setakt .ringkas>div:last-child{display:none}
  .setakt .bilah{padding:8px 12px}
  .setakt .bilah .aksi,.setakt .bilah .btn-utama{width:100%}
}
</style>

<script>
// ---- bantuan tampilan halaman ini; logika simpan tetap di js/main/main.js ----
$(function() {
    var angka = function(v) { return parseFloat(String(v).replace(/\./g, '').replace(',', '.')) || 0; };
    var baris = function() { return $('#tbl-input-setup > tr'); };

    function ringkas() {
        var n = 0, simpan = 0, nol = 0, hit = {};
        baris().each(function() {
            var kode = $.trim($(this).find('.main').val());
            var inp = $(this).find('input[name="nilai_hk[]"]');
            var ada = kode !== '' && kode !== '-';
            inp.toggleClass('nol', ada && angka(inp.val()) == 0);
            $(this).toggleClass('dipilih', $(this).find('input[id^="chk-box"]').prop('checked'));
            if (!ada) return;
            n++;
            if ($(this).find('p[id^="de-sync"]').css('display') != 'none') simpan++;
            if (angka(inp.val()) == 0) nol++; else hit[inp.val()] = (hit[inp.val()] || 0) + 1;
        });
        var umum = '-', maks = 0;
        $.each(hit, function(k, v) { if (v > maks) { maks = v; umum = k; } });
        $('#r-jumlah').text(n.toLocaleString('id-ID'));
        $('#r-simpan').text(simpan.toLocaleString('id-ID'));
        $('#r-belum').text((n - simpan).toLocaleString('id-ID')).toggleClass('perlu', n - simpan > 0);
        $('#r-nol').text(nol.toLocaleString('id-ID')).toggleClass('perlu', nol > 0);
        $('#blok-key').toggle(simpan > 0);
        $('#r-umum').text(umum).attr('title', maks ? maks + ' aktivitas memakai nilai ini' : '');
    }
    setInterval(ringkas, 700);

    // Simpan semua mengunci isian PT/bagian; simpan per baris lalu terkirim tanpa kode PT (error 500).
    // Kepala dibiarkan aktif: mengganti PT/bagian selalu memuat ulang datanya.
    $(document).ajaxComplete(function() { $('#head-modul :input').removeAttr('disabled'); });
    ringkas();

    // Hapus dan Buka kunci bekerja pada baris yang dicentang; hapus diberi konfirmasi (bawaannya langsung menghapus).
    function cekCentang(ev, hapus) {
        var n = $('#tbl-input-setup input[id^="chk-box"]:checked').length;
        var batal = false;
        if (n == 0) {
            jAlert('Centang dulu baris yang ingin ' + (hapus ? 'dihapus' : 'dibuka kuncinya') + '.', 'Info');
            batal = true;
        } else if (hapus && !confirm('Hapus ' + n + ' aktivitas yang dicentang?\nNilai yang dihapus tidak bisa dikembalikan.')) {
            batal = true;
        }
        if (batal) { ev.stopImmediatePropagation(); ev.preventDefault(); }
    }
    document.getElementById('btn-hapus-detail').addEventListener('click', function(ev) { cekCentang(ev, true); }, true);
    document.getElementById('btn-batal-satuan').addEventListener('click', function(ev) { cekCentang(ev, false); }, true);

    // pilih PT: klik di kolom mana pun
    $('#input-site-id, #input-site-name').on('click', function() { $('#btn-site').trigger('click'); });

    // pilih bagian
    $('.pil-bagian a').on('click', function(ev) {
        ev.preventDefault();
        $('.pil-bagian a').removeClass('aktif');
        $(this).addClass('aktif');
        $('#input-bagian-id').val($(this).data('kode'));
        $('#input-bagian-name').val($(this).data('nama'));
        if ($.trim($('#input-site-id').val()) !== '') load_data();
    });

    $('#btn-salin-pt').on('click', function() {
        if ($.trim($('#input-site-id').val()) === '') { jAlert('Pilih PT / Site tujuan dulu.', 'Info'); return; }
        $('#btn-pt-sumber').trigger('click');
    });

    // centang semua (yang sedang tampil)
    $('#check-all').on('change', function() {
        baris().filter(':visible').find('input[id^="chk-box"]').prop('checked', this.checked);
        ringkas();
    });

    // pencarian di tabel
    $('#cari-akt').on('input', function() {
        var q = $.trim($(this).val()).toUpperCase(), tampil = 0;
        baris().each(function() {
            var ok = ($(this).find('.main').val() + ' ' + $(this).find('input[name="nama_pekerjaan[]"]').val()).toUpperCase().indexOf(q) >= 0;
            $(this).toggle(ok);
            if (ok) tampil++;
        });
        $('#kosong-akt').toggle(tampil == 0);
    });

    $(document).on('mouseenter', '#tbl-input-setup .btn-sync', function() {
        this.title = $(this).find('p[id^="de-sync"]').css('display') != 'none' ? 'Tersimpan' : 'Simpan baris ini';
    });
    $(document).on('mouseenter', '#tbl-input-setup input[name="nama_pekerjaan[]"]', function() { this.title = $(this).val(); });

    // daftar di popup: cari langsung saat mengetik
    $('#searchModal1').on('input', function() {
        var q = $.trim($(this).val()).toUpperCase();
        $('#global-sel-id tr').each(function() { $(this).toggle($(this).text().toUpperCase().indexOf(q) >= 0); });
    });
    $('#global-modal').on('shown.bs.modal', function() { $('#searchModal1').val('').trigger('focus'); });
});
</script>
