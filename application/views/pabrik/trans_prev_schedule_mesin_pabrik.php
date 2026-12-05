<!-- untuk commit -->
<!-- Page-Level Demo Scripts - Notifications - Use for reference -->
<style type="text/css">
#global-modal{
    z-index:1042 !important;
}

.form-dialog {
  width: 80%;
  height: 100%;
  padding: 10px;
}

.form-content {
  border-radius: 0;
  overflow:auto;
}

.yell-area{
    background-color: #D8FA2D !important;
}
</style>
<script type="text/javascript">
var u_site = '<?php echo site_url("payroll/getSiteList"); ?>';
var u_pekerjaan = '<?php echo site_url("pabrik/get_setup_pekerjaan"); ?>';
var u_npk = '<?php echo site_url("payroll/list_biodata"); ?>';
var u_skb = '<?php echo site_url("inventory/get_skb_list_for_pbr"); ?>';
var u_serie = '<?php echo site_url("inventory/get_skb_detail_list"); ?>';
var u_mh = '<?php echo site_url("pabrik/get_mh_list"); ?>';
var u_prior =    '<?php echo site_url("pabrik/get_setup_prioritas"); ?>';
</script>

<script src="<?php echo base_url();?>js/main/pabrik_addons.js"></script>
<script src="<?php echo base_url();?>js/main/main_pabrik.js"></script>
<script>
$(document).keyup(function(e) {
     if (e.keyCode == 27) { // escape key maps to keycode `27`
        $('html').css('overflow-y','auto');
    }
});

$(document).ready(function() {
    /*CONTROLLER MAIN FORM*/
    $("#btn-dismiss, #btn-close-form").click(function() {
        $('html').css('overflow-y','auto');
    });

    $("#btn-fadd").click(function() {
        fadd_row();
    });
    
    $(document).on('change',"input[id^='nilai_hm']" ,function() {
       fload_data();
    });

    $(document).on('change',"input[id^='first_date'],input[id^='end_date']" ,function() {
       load_data();
    });


    $(document).on('click',"button[id^='btn-serie']" ,function() {
        showAllrow("global-sel-id");
        var kode_pt = $("#kode_pt").val();
        var kode_skb = $("#kode_skb").val();

        if (kode_skb.length == 0)  {
            jAlert('KODE SKB KOSONG!','Warning');
            return false;
        };

        var btn = $(this).attr('id');
        var param = $.param({ 'kode_pt' :  kode_pt, 'kode_skb' :  kode_skb });
        var index = $(this).closest('tr').attr('index');

        $.ajax({ // ajax call starts
            type : 'POST',
            url: '<?php echo site_url("inventory/get_skb_detail_list"); ?>', // JQuery loads serverside.php
            dataType: 'json', // Choosing a JSON datatype
            data: param,
            success: function(data) // Variable data contains the data we get from serverside
            {   
                var n = data.data.length;
                if (n != 0) {
                    $('#global-modal-label').text('BARANG LIST');
                    $('#global-sel-id').html('');
                    $('#global-sel-id').append('<tbody>');
                    var html = "";
                    $.each(data.data, function(i,row){
                        html += '<tr>';
                        html += "<td>"+$.trim(row.kode_barang)+"</td>";
                        html += "<td>"+$.trim(row.nama_barang)+"</td>";
                        html += "<td>"+$.trim(row.jumlah)+"</td>";
                        html += "</tr>"; 
                    });
                    
                    $('#global-sel-id').attr('modal','barang_list'+index);
                    $('#global-sel-id').append(html);
                    $('#global-sel-id').append('</tbody>');
                    $('#global-modal').modal('show');
                    
                }else{
                    jAlert('LIST BARANG KOSONG!', 'Warning');
                }
            }
        });
    });

    $(document).on('click',"button[id^='btn-dmh']" ,function() {
        showAllrow("global-sel-id");
        var kode_pt = $("#kode_pt").val();

        if (kode_pt.length == 0)  {
            jAlert('KODE PT KOSONG!','Warning');
            return false;
        };

        var btn = $(this).attr('id');
        var param = $.param({ 'kode_pt' :  kode_pt });
        var index = $(this).closest('tr').attr('index');

        $.ajax({ // ajax call starts
            type : 'POST',
            url: '<?php echo site_url("pabrik/get_mh_list"); ?>', // JQuery loads serverside.php
            dataType: 'json', // Choosing a JSON datatype
            data: param,
            success: function(data) // Variable data contains the data we get from serverside
            {   
                var n = data.data.length;
                if (n != 0) {
                    $('#global-modal-label').text('MH LIST');
                    $('#global-sel-id').html('');
                    $('#global-sel-id').append('<tbody>');
                    var html = "";
                    $.each(data.data, function(i,row){
                        html += '<tr>';
                        html += "<td>"+$.trim(row.kode_field)+"</td>";
                        html += "<td>"+$.trim(row.nama_field)+"</td>";
                        html += "</tr>"; 
                    });
                    
                    $('#global-sel-id').attr('modal','mh_list'+index);
                    
                    $('#global-sel-id').append(html);
                    $('#global-sel-id').append('</tbody>');
                    $('#global-modal').modal('show');
                    
                }else{
                    jAlert('LIST MH KOSONG!', 'Warning');
                }
            }
        });
    });

    $("#btn-fclean").click(function(event) {
        $('#fmethod').val('hapus');
        
        var dis1 = new Array();
        $(".modal-submit :input").not('.n_need').each(function(i,row){
            if ($(this).attr('disabled') == 'disabled') {
              dis1.push($(this).attr('id'));  
            };
        });

        $(".modal-submit :input").not(':button, .n_need').removeAttr('disabled');
        var param = $('#ftop-modul :input').serialize()+'&'
                    +$('#fhead-modul :input').serialize()+'&'
                    +$('input[id^="chk-box"]:checked').closest('tr').find('input').serialize(); 

        jConfirm('Apakah anda yakin akan baris ini?', 'Confirmation Dialog', function(r) {
            if(r){
                $.ajax({ // ajax call starts
                    type : 'POST',
                    url: $('.modal-submit').attr('action'), // JQuery loads serverside.php
                    dataType: 'json', // Choosing a JSON datatype
                    data: param,
                    success: function(data) // Variable data contains the data we get from serverside
                    {   
                        if(data.output == 'true'){
                            $('input[id^="chk-box"]:checked').each(function(i,row) {
                                $(this).closest('tr').remove();
                            });

                            if ($('input[id^="chk-box"]').closest('table tr').length == 0) {
                                freset_data();
                            };
                        }else{
                            jAlert("Error!","warning");
                        }
                    },error: function(XMLHttpRequest, textStatus, errorThrown) {
                        jAlert("Error "+errorThrown,'WARNING');
                        $(".backdrop").css("display","none");
                        $(".modals").css("display","none");
                    }
                });

                $.each(dis1, function( key, value ) {
                    $('#'+value).attr('disabled','disabled');
                });
                $('input[id^="chk-box"]:checked').each(function(i,row) {
                    $(this).closest('tr').remove();
                });

                if ($('input[id^="chk-box"]').closest('table tr').length == 0) {
                    freset_data();
                };
            }
        });            
    });

    $("#btn-fsave").click(function() {
        $('#fmethod').val('insert:all');

        //check heading
        var check = new Array();
        $('#fhead-modul :input').not(':button, .n_need').each(function(i,row){
            var value = $(this).val();
            check.push(value);
        });

        if(jQuery.inArray('', check )!= -1){
            jAlert("Heading ada yang kosong!","Warning");
            return false;
        };

        //check detail
        var pool = new Array();
        $('.fmain').each(function(i,row) {
            var value = $(this).val();
            pool.push(value);
        });

        if(jQuery.inArray('', pool )!= -1 || jQuery.inArray('-', pool )!= -1){
            jAlert("Data ada yang kosong!","Warning");
            return false;
        };

        var sorted_arr = pool.sort(); // You can define the comparing function here. 
        var results = [];
        for (var i = 0; i < pool.length - 1; i++) {
            if (sorted_arr[i + 1].toLowerCase() == sorted_arr[i].toLowerCase()) {
                results.push(sorted_arr[i]);
            }
        }

        if (results.length > 0 ) {
            jAlert("Data ada yang sama!","Warning");
            return false;
        };


        var dis = new Array();
        $(".modal-submit :input").not('.n_need').each(function(i,row){
            if ($(this).attr('disabled') == 'disabled') {
              dis.push($(this).attr('id'));  
            };
        });

        
        $(".modal-submit :input").not(':button, .n_need').removeAttr('disabled');

        event.preventDefault();
        $(".backdrop").css("display","block");
        $(".modals").css("display","block");
        $.ajax({ // ajax call starts
            type : 'POST',
            url: $('.modal-submit').attr('action'), // JQuery loads serverside.php
            dataType: 'json', // Choosing a JSON datatype
            data: $('.modal-submit').serialize(),
            success: function(data) // Variable data contains the data we get from serverside
            {   
                if(data.output == 'true'){
                   jAlert("Data berhasil disimpan!",'Warning');
                }else{
                    jAlert("Error!","WARNING");
                }
                $(".backdrop").css("display","none");
                $(".modals").css("display","none");
            },
            error: function(XMLHttpRequest, textStatus, errorThrown) {
                jAlert("Error "+errorThrown,'WARNING');
                $(".backdrop").css("display","none");
                $(".modals").css("display","none");
            }   
        });

        $.each(dis, function( key, value ) {
            $('#'+value).attr('disabled','disabled');
        });
        return false;
    });

    $("#btn-fdestroy").click(function() {
        $('#fmethod').val('delete');
        
        //check heading
        var check = new Array();
        var dis1 = new Array();

        $('#fhead-modul :input').not(':button, .n_need').each(function(i,row){
            var value = $(this).val();
            check.push(value);
        });

        if(jQuery.inArray('', check )!= -1){
            jAlert("Heading ada yang kosong!","Warning");
            return false;
        };

        $(".modal-submit :input").not('.n_need').each(function(i,row){
            if ($(this).attr('disabled') == 'disabled') {
              dis1.push($(this).attr('id'));  
            };
        });

        $(".modal-submit :input").not(':button, .n_need').removeAttr('disabled');
        var param = $('#ftop-modul :input').serialize()+'&'
                    +$('#fhead-modul :input').serialize();


        jConfirm('Apakah anda yakin akan menghapus semua data ini?', 'Confirmation Dialog', function(r) {
            if(r){
                $.ajax({ // ajax call starts
                    type : 'POST',
                    url: $('.modal-submit').attr('action'), // JQuery loads serverside.php
                    dataType: 'json', // Choosing a JSON datatype
                    data: param,
                    success: function(data) // Variable data contains the data we get from serverside
                    {   
                        if(data.output == 'true'){
                            $('#form-modal :input').val('');
                            freset_data();
                            $('#form-modal').modal('hide');
                        }else{
                            $.each(dis1, function( key, value ) {
                                $('#'+value).attr('disabled','disabled');
                            });
                            jAlert('Gagal Hapus Data!!','Warning');
                        }
                        $(".backdrop").css("display","none");
                        $(".modals").css("display","none");   
                    },error: function(XMLHttpRequest, textStatus, errorThrown) {
                        $.each(dis1, function( key, value ) {
                            $('#'+value).attr('disabled','disabled');
                        });
                        jAlert("Error "+errorThrown,'WARNING');
                        $(".backdrop").css("display","none");
                        $(".modals").css("display","none");
                    }  
                });
            }
        });
    }); 


    $(document).on('change',"input[id^='qty_serie']" ,function() {
        var index = $(this).attr('id').replace('qty_serie','');
        if ($(this).val() > $('#qty_hid'+index).val()) {
            jAlert('Quantity lebih besar dari SKB','Warning');
            $(this).val('0');
            return false;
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
                $('#global-modal').modal('hide');
                load_data();
            }
        }else if (modal.indexOf('status_maintenance_list') >= 0) {
            if (typeof row[0] !== "undefined") {
                var index = modal.replace('status_maintenance_list','');
                $('#status_maintenance'+index).val($.trim(row[0]));
                if (row[0]=='2') {
                    // var kode_pt = $('#kode_pt').val();
                    // var kode_asset = $('#kode_asset'+index).val();
                    // var nama_asset = $('#nama_asset'+index).val();
                    // var kode_maintenance = $('#kode_maintenance'+index).val();

                    // var d = new Date();
                    // var zero = new Padder(2);

                    var strDate =  d.getDate() + "/" + zero.pad(d.getMonth()+1) + "/" +d.getFullYear();
                    $('#tgl_realisasi'+index).val(strDate);

                    // if (kode_pt.length != 0 || kode_asset.length != 0  || kode_maintenance.length != 0 || strDate.length != 0) {
                    //     $('#form-modal :input').val('');
                    //     freset_data();

                    //     var param = $.param({ 'kode_pt' :  kode_pt, 'kode_skb' :  '', 'kode_asset' :  kode_asset, 'tgl_repair' : strDate, 'kode_hm' : '' });
                    //     $.ajax({ // ajax call starts
                    //         type : 'POST',
                    //         url: '<?php echo site_url("pabrik/get_transaksi_perbaikan_alat"); ?>', // JQuery loads serverside.php
                    //         dataType: 'json', // Choosing a JSON datatype
                    //         data: param,
                    //         success: function(data) // Variable data contains the data we get from serverside
                    //         {   
                    //             $('#fkode_asset').val(kode_asset);
                    //             $('#fnama_asset').val(nama_asset);
                    //             $('#fkode_pt').val(kode_pt);
                    //             $('#tgl_repair').val(strDate);

                    //             var n = data.data.length;
                    //             if (n != 0) {
                    //                 $.each(data.data, function(i,row){
                    //                     $('#kode_skb').val(row.no_fpb);
                    //                     $('#nilai_hm').val(row.hm_akhir);
                    //                 }); 
                    //                 fload_data();
                    //             }

                    //             $('#form-modal').modal('show');
                    //             $('html').css('overflow-y','hidden');
                    //         }
                    //     });
                        
                    // }
                }else{
                    $('#tgl_realisasi'+index).val('');
                }
                $('#global-modal').modal('hide'); 
            }
        }else if (modal == 'skb_list'){
             if (typeof row[0] !== "undefined") {
                $('#kode_skb').val($.trim(row[0]));
                freset_data();
                $('#global-modal').modal('hide');
            } 
        }else if (modal.indexOf('barang_list') >= 0) {
            if (typeof row[0] !== "undefined") {
                var index = modal.replace('barang_list','');
                $('#kode_serie'+index).val($.trim(row[0]));
                $('#nama_serie'+index).val($.trim(row[1]));
                $('#qty_hid'+index).val($.trim(row[2]));
                $('#global-modal').modal('hide'); 
            }
        }else if (modal.indexOf('npk_list') >= 0) {
            if (typeof row[0] !== "undefined") {
                var index = modal.replace('npk_list','');
                $('#dkode_npk'+index).val($.trim(row[0]));
                $('#global-modal').modal('hide'); 
            }
        }else if (modal.indexOf('mh_list') >= 0) {
            if (typeof row[0] !== "undefined") {
                var index = modal.replace('mh_list','');
                $('#dkode_mh'+index).val($.trim(row[0]));
                $('#global-modal').modal('hide'); 
            }
        }else if (modal.indexOf('prioritas_list') >= 0) {
            if (typeof row[0] !== "undefined") {
                var index = modal.replace('prioritas_list','');
                $('#kode_prioritas'+index).val($.trim(row[0]));
                $('#nama_prioritas'+index).val($.trim(row[1]));
                $('#global-modal').modal('hide'); 
            }
        }
    });
//end//
});


function append_table(x,data){

    $('#tbl-input-setup').append('<tr index="'+x+'">'
                                +'<td><input id="tgl_plan'+x+'" readonly value="'+data[0]+'"  name="tgl_plan[]"   class="primary form-control width-100 centering"></td>'
                                +'<td><input id="kode_asset'+x+'" readonly value="'+data[1]+'"  name="kode_asset[]"  class="form-control width-210"></td>'
                                +'<td><input id="nama_asset'+x+'" readonly value="'+data[2]+'"  name="nama_asset[]"  class="form-control width-200"></td>'
                                +'<td><input id="kode_maintenance'+x+'" readonly  name="kode_maintenance[]" value="'+data[3]+'" class="form-control width-100 centering"></td>'
                                +'<td><input id="nama_maintenance'+x+'" name="nama_maintenance[]" readonly  value="'+data[4]+'" class="form-control width-200"></td>'
                                +'<td>' 
                                   +'<div class="input-group custom-search-form">'
                                        +'<input id="status_maintenance'+x+'" readonly name="status_maintenance[]"  value="'+data[5]+'"  class="form-control centering width-60">'                       
                                        +'<span class="input-group-btn">'
                                            +'<button id="btn-status-maintenance'+x+'" class="btn btn-default detail" type="button" >'
                                                +'<i class="fa fa-chevron-down"></i>'
                                            +'</button>'
                                        +'</span>'
                                    +'</div>'
                                +'</td>'
                                +'<td><input id="tgl_realisasi'+x+'" value="'+data[6]+'"  name="tgl_realisasi[]"  class="form-control width-100 datetime"></td>'
                                +'<td><input id="hour'+x+'" name="hour[]" value="'+data[7]+'"  class="form-control width-80"></td>'
                                +'<td><input id="man'+x+'" name="man[]" value="'+data[8]+'"  class="form-control width-80"></td>'
                                +'<td>' 
                                   +'<div class="input-group custom-search-form">'
                                        +'<input id="kode_prioritas'+x+'" readonly name="kode_prioritas[]"  value="'+data[9]+'"  class="form-control centering width-40">'                       
                                        +'<span class="input-group-btn">'
                                            +'<button id="btn-status-prior'+x+'" class="btn btn-default detail" type="button" >'
                                                +'<i class="fa fa-chevron-down"></i>'
                                            +'</button>'
                                        +'</span>'
                                    +'</div>'
                                +'</td>'
                                +'<td><input id="nama_prioritas'+x+'" readonly name="nama_prioritas[]" value="'+data[10]+'"  class="form-control width-100"></td>'
                            +'</tr>');
}

function fappend_table(x,data){
    $('#tbl-input-form').append('<tr index="'+x+'">'
                                    +'<td><input id="chk-box'+x+'" type="checkbox"/></td>'
                                    +'<td class="width-200">'
                                        +'<div class="input-group custom-search-form">'
                                            +'<input id="kode_serie'+x+'" readonly name="kode_serie[]" class="fmain form-control centering" value="'+data[0]+'">'                     
                                            +'<span class="input-group-btn">'
                                                +'<button id="btn-serie'+x+'" class="btn btn-default detail" type="button" >'
                                                    +'<i class="fa fa-chevron-down"></i>'
                                                +'</button>'
                                            +'</span>'
                                        +'</div>'
                                    +'</td>'
                                    +'<td class="width-300"><input id="nama_serie'+x+'" readonly  name="nama_serie[]" value="'+data[1]+'" class="form-control"></td>'
                                    +'<td class="width-100"><input id="qty_serie'+x+'" name="qty_serie[]" value="'+data[2]+'" class="form-control"></td>'
                                    +'<td class="width-120">'
                                        +'<div class="input-group custom-search-form">'
                                            +'<input id="dkode_npk'+x+'" readonly name="dkode_npk[]" class="form-control centering" value="'+data[3]+'">'                       
                                            +'<span class="input-group-btn">'
                                                +'<button id="btn-npk'+x+'" class="btn btn-default detail" type="button" >'
                                                    +'<i class="fa fa-chevron-down"></i>'
                                                +'</button>'
                                            +'</span>'
                                        +'</div>'
                                    +'</td>'
                                    +'<td class="width-80">'
                                        +'<div class="input-group custom-search-form">'
                                            +'<input id="dkode_mh'+x+'" readonly name="dkode_mh[]" class="form-control centering" value="'+data[4]+'">'                
                                            +'<span class="input-group-btn">'
                                                +'<button id="btn-dmh'+x+'" class="btn btn-default detail" type="button">'
                                                    +'<i class="fa fa-chevron-down"></i>'
                                                +'</button>'
                                            +'</span>'
                                        +'</div>'
                                        +'<input id="qty_hid'+x+'" value="'+data[5]+'" style="display:none;">'
                                    +'</td>'
                                +'</tr>');
}

function add_row(){
    var len = $('#tbl-input-setup tr:last').closest('tr').attr('index');
    var i = parseInt(len) + 1;
    var jum = parseInt(i)+1;

    var data = ['-','-','-','-','-','1','-','00:00','0','-','-'];
    append_table(i,data);

    $('#jml').html('Jumlah Baris :'+jum);
}

function reset_data(){
    $('#tbl-input-setup').html("");
    var data = ['-','-','-','-','-','1','-','00:00','0','-','-'];
    append_table(0,data);

    $('#jml').html('Jumlah Baris :'+1);
}

function fadd_row(){
    var len = $('#tbl-input-form tr:last').closest('tr').attr('index');
    var i = parseInt(len) + 1;
    var jum = parseInt(i)+1;

    var data = ['-','-','0','-','-','0'];
    fappend_table(i,data);

    $('#jml').html('Jumlah Baris :'+jum);
}

function freset_data(){
    $('#tbl-input-form').html("");
    var data = ['-','-','0','-','-','0'];
    fappend_table(0,data);

    $('#jml').html('Jumlah Baris :'+1);
}

function load_data(){
    var kode_pt = $('#kode_pt').val();
    var first_date = $('#first_date').val();
    var end_date = $('#end_date').val();

    var url = '<?php echo site_url("pabrik/get_trans_prev_schedule_mesin"); ?>';
    var param = $.param({ 'kode_pt' :  kode_pt, 'first_date' :  first_date, 'end_date' :  end_date });
    if (kode_pt.length == 0 || (first_date.length == 0  && end_date.length == 0)) {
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
                    var _data = [$.trim(row.tanggal_plan),
                                $.trim(row.no_asset),
                                $.trim(row.nama_alat),
                                $.trim(row.kode_maintenance),
                                $.trim(row.nama_maintenance),
                                $.trim(row.status),
                                $.trim(row.tanggal_real),
                                $.trim(row.time),
                                $.trim(row.man),
                                $.trim(row.kode_prioritas),
                                $.trim(row.nama_prioritas)];

                    append_table(i,_data);
                }); 
                $('#jml').html('Jumlah Baris :'+n);
                //reload_datetime();
            }else{
                jAlert('DATA KOSONG!','Warning');
                reset_data();
            }
        }
    });
}

function fload_data(){
    var kode_pt = $('#fkode_pt').val();
    var kode_skb = $('#kode_skb').val();
    var kode_asset = $('#fkode_asset').val();
    var tgl_repair = $('#tgl_repair').val();
    var kode_hm = $('#nilai_hm').val();

    var url = '<?php echo site_url("pabrik/get_transaksi_perbaikan_alat"); ?>';
    var param = $.param({ 'kode_pt' :  kode_pt, 'kode_skb' :  kode_skb, 'kode_asset' :  kode_asset, 'tgl_repair' : tgl_repair, 'kode_hm' : kode_hm});
    if (kode_pt.length == 0 || kode_skb.length == 0 || kode_asset.length == 0 || tgl_repair.length == 0 || kode_hm.length == 0) {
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
                $('#tbl-input-form').html("");
                $.each(data.data, function(i,row){
                    var _data = [$.trim(row.no_serie),
                                $.trim(row.nama_part),
                                $.trim(row.jumlah),
                                $.trim(row.npk),
                                $.trim(row.kode_field)];

                    fappend_table(i,_data);
                }); 
                $('#jml').html('Jumlah Baris :'+n);
                //reload_datetime();
            }else{
                jAlert('DATA KOSONG!','Warning');
                freset_data();
            }
        }
    });
}
</script>
<h1 class="page-header">Preventive Maintenance Schedule Mesin Pabrik</h1>
<h5><a href="<?php echo site_url('pabrik');?>">Pabrik</a> /Preventive Maintenance Schedule Mesin Pabrik</h5>
<div class="panel panel-default">
    <div class="panel-heading header-container">
        <div class="row">
            <div class="col-sm-12 col-md-12 col-lg-12 col-xs-12">
                <div class="form-inline">
                    <center>
                        <label style="font-size:24px;" class="header-label">Preventive Maintenance Schedule Mesin Pabrik</label>
                    </center>
                </div>
            </div>
        </div>
    </div>
    <div class="panel-body">
        <div class="backdrop"></div><div class="modals"><img src="<?php echo base_url();?>/img/loading.gif" alt="" title="" /></div>
        <form role="form" method="POST" action="<?php echo site_url('pabrik/proses_preventif_pabrik'); ?>"  method="POST" class="form-submit">
            <div class="row-fluid">
                <!--##-->
                <div id="top-modul">
                    <input id="modul" value="setup" style="display:none;"/>
                    <input id="h_flag" value="1" style="display:none;"/>
                    <input id="method" name="method" value="insert:all" style="display:none;"/>
                    <input id="u_delete" style="display:none;" value="<?php echo site_url("pabrik/get_trans_prev_schedule_mesin"); ?>">
                </div>
                <div id="head-modul">
                    <!--MID COL-->
                    <div class="col-sm-12 col-md-12 col-lg-12 col-xs-12">
                        <div class="row">
                            <div class="col-sm-2 col-md-2 col-lg-2 col-xs-2">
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
                            <div class="col-sm-10 col-md-10 col-lg-10 col-xs-10">
                                <label>&nbsp;</label>
                                <div class="form-group">
                                    <input class="form-control n_need" readonly="readonly" id="nama_pt" value="">
                                </div>
                            </div>
                        </div>
                        <div class="row">
                             <div class="col-sm-10 col-md-9 col-lg-6 col-xs-10">
                                <label>Periode</label>
                                <div class="form-group">
                                    <input class="form-control n_need datetime width-140" id="first_date" name="first_date" value="<?php echo date('01/m/Y'); ?>" style="display:inline;">
                                    <b style="display:inline;"> s/d </B>
                                    <input class="form-control n_need datetime width-140" id="end_date" name="end_date" value="<?php echo date('d/m/Y'); ?>" style="display:inline;">
                                </div>
                            </div>
                        </div>

                        </div>
                    </div>
                    <!--end-->
                </div>
       
            <div class="row">&nbsp;</div>
            <div class="col-sm-12 col-md-12 col-lg-12 col-xs-12" style="margin-top:20px;margin-left:15px;">
                <div class="row" id="table-row">
                    <table id="table-fixed" class="table table-bordered table-hover"  style="margin-bottom:-5px;">
                        <thead>
                            <tr>
                                <th>Plan</th>
                                <th>No Asset</th>
                                <th>Nama Alat</th>
                                <th>Kode</th>
                                <th>Maintenance</th>
                                <th>Status</th>
                                <th>Tgl. Real</th>
                                <th>Hour</th>
                                <th>Man</th>
                                <th>Prioritas</th>
                                <th>Keterangan</th>
                            </tr>
                        </thead>
                        <tbody id="tbl-input-setup">
                            <tr index="0">
                                <td><input id="tgl_plan0" readonly  name="tgl_plan0[]"  value="-" class="main form-control width-100 centering"></td>
                                <td><input id="kode_asset0" readonly  name="kode_asset[]" value="-" class="form-control width-210"></td>
                                <td><input id="nama_asset0" readonly  name="nama_asset[]" value="-" class="form-control width-200"></td>
                                <td><input id="kode_maintenance0" readonly  name="kode_maintenance[]" value="-" class="form-control width-100 centering"></td>
                                <td><input id="nama_maintenance0" name="nama_maintenance[]" readonly  value="-" class="form-control width-200"></td>
                                <td> 
                                    <div class="input-group custom-search-form">
                                        <input id="status_maintenance0" readonly name="status_maintenance[]" class="form-control centering width-60" value='1'>                       
                                        <span class="input-group-btn">
                                            <button id="btn-status-maintenance0" class="btn btn-default detail" type="button" >
                                                <i class="fa fa-chevron-down"></i>
                                            </button>
                                        </span>
                                    </div>
                                </td>
                                <td><input id="tgl_realisasi0" name="tgl_realisasi[]" value="-" class="form-control width-100 datetime"></td>
                                <td><input id="hour0" name="hour[]" value="00:00" class="form-control width-80"></td>
                                <td><input id="man0" name="man[]" value="0" class="form-control width-80"></td>
                                <td>
                                   <div class="input-group custom-search-form">
                                        <input id="kode_prioritas0" readonly name="kode_prioritas[]"  class="form-control centering width-40">                    
                                        <span class="input-group-btn">
                                            <button id="btn-status-prior0" class="btn btn-default detail" type="button" >
                                                <i class="fa fa-chevron-down"></i>
                                            </button>
                                        </span>
                                    </div>
                                </td>
                                <td><input id="nama_prioritas0" name="nama_prioritas[]" readonly class="form-control width-100"></td>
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
                    <button id='btn-report' tipe="1" url="<?php echo site_url("pabrik/cetak_preventif_pabrik"); ?>/" type="button" class="btn btn-primary btn-sm" data-toggle="tooltip" data-placement="top" title="Cetak Ke Layar Data Mesin">
                        <p class="fa fa-file-text" style="margin:0 0 0px;"></p>
                    </button>
                    <button id='btn-report' tipe="2" url="<?php echo site_url("pabrik/cetak_preventif_pabrik"); ?>/" type="button" class="btn btn-warning btn-sm" data-toggle="tooltip" data-placement="top" title="Cetak Ke Layar Work Order">
                        <p class="fa fa-file-text" style="margin:0 0 0px;"></p>
                    </button>
                    <button id='btn-report' tipe="3" url="<?php echo site_url("pabrik/cetak_trans_pabrik"); ?>/" type="button" class="btn btn-danger btn-sm" data-toggle="tooltip" data-placement="top" title="Cetak Ke Layar Transaksi Kosong">
                        <p class="fa fa-file-text" style="margin:0 0 0px;"></p>
                    </button>
                    <button id="btn-save" type="button" class="btn btn-primary btn-sm" style="margin-left:20px;">
                        <p class="fa fa-save" style="margin:0 0 0px;"></p>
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
                <input type="text" id="temp-id" style="display:none;" value="" />
                <div class="modal-body" style="max-height:420px; overflow-y:auto; cursor:pointer;">
                    <table  class="table table-hover" id="global-sel-id" modal="">
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- /.modal -->


<!-- Form Modal -->
<form role="form" method="POST" action="<?php echo site_url('pabrik/proses_perbaikan_alat'); ?>"  method="POST" class="modal-submit">
    <div class="modal fade" id="form-modal" tabindex="-1" data-focus-on="input:first" style="display: none;">
        <div class="modal-dialog form-dialog">
            <div class="modal-content form-content">
                <div class="modal-header">        
                    <div class="row">
                        <div class="col-sm-12 col-md-12 col-lg-12 col-xs-12">
                            <div class="form-inline">
                                <label style="font-size:18px;font-weight:normal;">Perbaikan Alat (REPAIR)</label>
                                <button id="btn-dismiss" type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-body">
                    <div class="row-fluid" id="modal-form">
                        <div id="ftop-modul">
                            <input id="fmodul" value="fsetup" style="display:none;"/>
                            <input id="fmethod" name="fmethod" value="insert:all" style="display:none;"/>
                        </div>
                        <!--LEFT LEFT COL-->
                        <div id="fhead-modul">
                            <div class="col-sm-12 col-md-12 col-lg-12 col-xs-12">
                                <div class="separator">&nbsp;</div>
                                <div class="row">
                                    <div class="col-sm-3 col-md-3 col-lg-4 col-xs-4">
                                        <div class="form-group">
                                            <label>NO SKB</label>
                                            <div class="input-group custom-search-form">
                                                <input class="form-control need" id="kode_skb" name="kode_skb" readonly="readonly" value="<?php if(isset($kode_skb)){ echo $kode_skb; }?>">
                                                <span class="input-group-btn">
                                                    <button id="btn-skb" class="btn btn-default" type="button">
                                                        <i class="fa fa-chevron-down"></i>
                                                    </button>
                                                </span>
                                            </div>
                                            <input id="fkode_pt" name="fkode_pt" style="display:none;">
                                        </div>
                                    </div>
                                </div>
                                <div class="separator">&nbsp;</div>
                                <div class="row">
                                    <div class="col-sm-4 col-md-4 col-lg-4 col-xs-4">
                                        <label>No Asset</label>
                                        <div class="form-group">
                                            <input class="form-control" id="fkode_asset" name="fkode_asset" value="<?php if(isset($fkode_asset)){ echo $fkode_asset; }else{ echo '-'; }?>" readonly="readonly">
                                        </div>
                                    </div>
                                    <div class="col-sm-4 col-md-4 col-lg-4 col-xs-4">
                                        <label>Nama Asset</label>
                                        <div class="form-group">
                                            <input class="form-control n_need" id="fnama_asset" name="fnama_asset" value="<?php if(isset($fnama_asset)){ echo $fnama_asset; }else{ echo '-'; }?>" readonly="readonly">
                                        </div>
                                    </div>
                                </div>
                                <div class="separator">&nbsp;</div>
                                <div class="row">
                                    <div class="col-sm-2 col-md-2 col-lg-2 col-xs-2">
                                        <label>Tanggal</label>
                                        <div class="form-group">
                                            <input class="form-control datetime" readonly="readonly" id="tgl_repair" name="tgl_repair" value="<?php if(isset($tgl_repair)){ echo $tgl_repair; }else{ echo date("d/m/Y"); }?>">
                                        </div>
                                    </div>
                                    <div class="col-sm-2 col-md-2 col-lg-2 col-xs-2">
                                        <label>HM Akhir</label>
                                        <div class="form-group">
                                            <input class="form-control" id="nilai_hm" name="nilai_hm" value="<?php if(isset($nilai_hm)){ echo $nilai_hm; }else{ echo '-'; }?>">
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-sm-12 col-md-12 col-lg-12 col-xs-12 " style="margin-top:20px;margin-left:15px;height:420px;max-height:420px; overflow-y:auto; cursor:pointer;width:100%">
                            <div class="row" id="table-row">
                                <table id="table-fixed2" class="table table-bordered table-hover"  style="margin-bottom:-5px; width:90%;">
                                    <thead>
                                        <tr>
                                            <th style="width:10px;">
                                                <input type="checkbox" id="check-all"/>
                                            </th>
                                            <th>No Serie</th>
                                            <th>Nama Part/Keterangan</th>
                                            <th>Qty</th>
                                            <th>NPK</th>
                                            <th>MH</th>
                                        </tr>
                                    </thead>
                                    <tbody id="tbl-input-form">
                                        <tr index="0">
                                            <td><input id="chk-box0" type="checkbox"/></td>
                                            <td class="width-200">
                                                <div class="input-group custom-search-form">
                                                    <input id="kode_serie0" readonly name="kode_serie[]" class="fmain form-control centering" value='-'>                       
                                                    <span class="input-group-btn">
                                                        <button id="btn-serie0" class="btn btn-default detail" type="button" >
                                                            <i class="fa fa-chevron-down"></i>
                                                        </button>
                                                    </span>
                                                </div>
                                            </td>
                                            <td class="width-300"><input id="nama_serie0" readonly  name="nama_serie[]" value="-" class="form-control"></td>
                                            <td class="width-100"><input id="qty_serie0" name="qty_serie[]" value="0" class="form-control"></td>
                                            <td class="width-120"> 
                                                <div class="input-group custom-search-form">
                                                    <input id="dkode_npk0" readonly name="dkode_npk[]" class="form-control centering" value='-'>                       
                                                    <span class="input-group-btn">
                                                        <button id="btn-npk0" class="btn btn-default detail" type="button" >
                                                            <i class="fa fa-chevron-down"></i>
                                                        </button>
                                                    </span>
                                                </div>
                                            </td>
                                            <td class="width-80"> 
                                                <div class="input-group custom-search-form">
                                                    <input id="dkode_mh0" readonly name="dkode_mh[]" class="form-control centering" value='-'>                       
                                                    <span class="input-group-btn">
                                                        <button id="btn-dmh0" class="btn btn-default detail" type="button" >
                                                            <i class="fa fa-chevron-down"></i>
                                                        </button>
                                                    </span>
                                                </div>
                                                <input id="qty_hid" value="0" style="display:none;">
                                            </td>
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
                    </div>
                </div>
                <div id="modal-footer" class="modal-footer">
                    <div class="col-sm-10 col-md-10 col-lg-9 col-xs-9" style="text-align:left;">
                        <button id="btn-fadd" type="button" class="btn btn-primary btn-sm" >
                            <p class="fa fa-plus" style="margin:0 0 0px;"></p>
                        </button>
                        <button id="btn-fclean" type="button" class="btn btn-primary btn-sm" style="margin-right:20px;">
                            <p class="fa fa-minus" style="margin:0 0 0px;"></p>
                        </button>
                        
                        <button id="btn-fsave" type="button" class="btn btn-primary btn-sm">
                            <p class="fa fa-save" style="margin:0 0 0px;"></p>
                        </button>
                        <button id="btn-fdestroy" type="button" class="btn btn-danger btn-sm">Delete</button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</form>