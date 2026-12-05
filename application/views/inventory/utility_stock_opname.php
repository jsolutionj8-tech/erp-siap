
<!-- Page-Level Demo Scripts - Notifications - Use for reference -->
<script>
var previous = 1;
var penampung = new Array();
var no_lokasi = 0;
var sel_suplier = 0;
var row_index =  0;
// tooltip demo
function load_so(){
    $(".backdrop2").show();
    $(".modals2").show(); 
    var site_id = $('#input-site-id').val();
    var barcode = $('#input-barcode-hed-id').val();
    var tgl_opname = $('#input-date2').val();
    if (tgl_opname !=''){
        var periode_awal = $('#input-periode1').val();
        var periode_akhir = $('#input-periode2').val();
        var kode_jenis = $('#input-kode-hed-id').val();
        var dept    = $("#input-dept-id").val();
        var url = '<?php echo site_url("inventory/list_so"); ?>';
        var param =  "site_id="+site_id+"&barcode="+barcode+"&tgl_opname="+tgl_opname+"&periode_awal="+periode_awal+"&periode_akhir="+periode_akhir+"&dept="+dept+"&kode_jenis="+kode_jenis;

        $.ajax({ 
        type:'POST',// ajax call starts
        url: url, // JQuery loads serverside.php
        dataType: 'json', // Choosing a JSON datatype
        data: param,
        success: function(data) // Variable data contains the data we get from serverside
        { 
            $('#tbl-input-row').html("");
            var n = data.data.length;
            if (n != 0) {
           
                var html = "";
                var j=0;
                var flagDisabled = 'false';
                
                $.each(data.data, function(i,row){
                    j++;
                    flag = row.flag;
                    if (flag == '2'){
                        flagDisabled = 'true';
                        // sync = '';
                        // de_sync = 'display:none;';
                        // color='style="background-color:#CC0000"';
                    }

                    no_npk1   = row.kode_npk1;
                    no_npk2   = row.kode_npk2;
                    nama_npk1 = row.nama_npk1;
                    nama_npk2 = row.nama_npk2;

                    stock_akhir = parseFloat(row.stok_akhir);
                    stock_akhir = stock_akhir.toFixed(2);
                 
                    $('#tbl-input-row').append('<tr id="row_'+row.kode_barcode+'" >'
                                    +'<td>'+ (i + 1)+'</td>'
                                    +'<td >'+row.kode_barcode+'</td>'
                                    +'<td>'+row.kode_jenis+'</td>'
                                    +'<td>'+row.kode_barang+'</td>'
                                    +'<td>'+row.nama_barang+'</td>'
                                    +'<td>'+row.satuan+'</td>'
                                    +'<td class="text-right">'+number_format(stock_akhir,2,',','.')+'</td>'
                                    +'<td class="text-right">'+number_format(row.stok_opname,2,',','.')+'</td>'
                                +'</tr>');
                    
                });

                $("#input-npk1").val(no_npk1);
                $("#input-npk2").val(no_npk2);
                $("#nama_npk1").val(nama_npk1);
                $("#nama_npk2").val(nama_npk2);

                $("tr[id^='row_']").each(function() {
                    $(this).attr("offset",$(this).offset().top);
                });
                $(".backdrop2").hide();
                $(".modals2").hide();  
                $('#jml').html("Jumlah Baris :"+j);
                reloadJQuery();

                if (flagDisabled == 'true'){
                    disabledDetail();
                    //$("p[id^='de-sync-a']").show();
                    //$("p[id^='sync-a']").hide();               
                    //$("button[id^='btn-sync']").css("background-color","#009900");   
                     $("#blok-key").show();       
                }else{
                    EnabledDetail();
                    //$("p[id^='de-sync-a']").hide();
                    //$("p[id^='sync-a']").show();               
                    //$("button[id^='btn-sync']").css("background-color","#CC0000"); 
                    $("#blok-key").hide();
                }
                   
            }else{
                $('#tbl-input-row').html("");
                $(".backdrop2").hide();
                $(".modals2").hide(); 
            }                 
        }  
        });
    }
    $(".backdrop2").hide();
    $(".modals2").hide();       
}
function reloadJQuery(){
    $('input[id^="input-fisik-id"]').autoNumeric('init', {aSep: '.', aDec: ','});  
    $('input[id^="input-stock-id"]').autoNumeric('init', {aSep: '.', aDec: ','});  
    $('input[id^="input-harga-id"]').autoNumeric('init', {aSep: '.', aDec: ','});  
    $('input[id^="stok_fisik_fisik"]').autoNumeric('init', {aSep: '.', aDec: ','});  
}

function is_disable_detail(is_true){
    if (is_true == true) {
        $("#tbl-input-row :input").attr("disabled", "disabled");
    }else{
        $("#tbl-input-row :input").removeAttr("disabled");
    }
}

function reset_text_field(tipe){

}

$(document).ready(function() {
    loadDelimiter();
    $("#input-date").mask("99/99/9999",{placeholder:"dd/mm/yyyy"});

    reloadJQuery();

    $(document).on('change',"#input-date2,input[id^='input-dept-id'],input[id^='input-kode-hed-id']input[id^='input-barcode-hed-id']" ,function() {
  
        var dept = $("#input-dept-id").val();
        var jenis = $("#input-kode-hed-id").val();
        var barcode = $("#input-barcode-hed-id").val();
        if (dept != ''){
            load_so();  
        }else{
            $("#input-dept-name").val('');
        }

        if (jenis != ''){
            load_so();  
        }else{
            $("#input-kode-hed-name").val('');
        }
        
        if (barcode != ''){
            load_so();  
        }else{
            $("#input-barcode-hed-name").val('');
        }
    });



    $("#btn-site").click(function() {

        showAllrow("global-sel-id");
        var url = '<?php echo site_url("payroll/getSiteList"); ?>';
        ajax_getURL('1',url); 
    });

    $("#btn-barcode").click(function() {
        showAllrow("global-sel-id");
        var site_id = $('#input-site-id').val();
        if (typeof site_id === "undefined" || site_id.length == 0) {
            jAlert('Site kosong!', 'Warning');
            return false;
        }else{
            var url = '<?php echo site_url("inventory/get_barcode_detail"); ?>/'+site_id+'/'+'3';
            ajax_getURL('2',url); 
        }
    });

    $("#btn-jenis").click(function() {
        showAllrow("global-sel-id");
        var site_id = $('#input-site-id').val();
        if (typeof site_id === "undefined" || site_id.length == 0) {
            jAlert('Site kosong!', 'Warning');
            return false;
        }else{
            var url = '<?php echo site_url("inventory/get_jenis_detail"); ?>/'+site_id+'/'+'1';
            ajax_getURL('3',url); 
        }
    });

    $("#btn-date").click(function() {
        showAllrow("global-sel-id");
        var site_id = $('#input-site-id').val();
        if (typeof site_id === "undefined" || site_id.length == 0) {
            jAlert('Site kosong!', 'Warning');
            return false;
        }else{
            var url = '<?php echo site_url("inventory/get_periode_opname"); ?>/'+site_id;
            ajax_getURL('4',url); 
        }
    });

    $("#btn-date2").click(function() {
        showAllrow("global-sel-id");
        var site_id = $('#input-site-id').val();
        if (typeof site_id === "undefined" || site_id.length == 0) {
            jAlert('Site kosong!', 'Warning');
            return false;
        }else{
            var url = '<?php echo site_url("inventory/get_periode_opname"); ?>/'+site_id;
            ajax_getURL('5',url); 
        }
    });

    $("#btn-dept").click(function() {
        showAllrow("global-sel-id");
        var url = '<?php echo site_url("setup/list_lokasi"); ?>';
        ajax_getURL('6',url);  
    });

    $("#btn-npk1").click(function() {
        showAllrow("global-sel-id");
        var site_id = $('#input-site-id').val();
        if (typeof site_id === "undefined" || site_id.length == 0) {
            jAlert('Site kosong!', 'Warning');
            return false;
        }else{
            var url = '<?php echo site_url("payroll/get_biodata_short"); ?>/'+site_id;
            ajax_getURL('7',url); 
        }
    });

    $("#btn-npk2").click(function() {
        showAllrow("global-sel-id");
        var site_id = $('#input-site-id').val();
        if (typeof site_id === "undefined" || site_id.length == 0) {
            jAlert('Site kosong!', 'Warning');
            return false;
        }else{
            var url = '<?php echo site_url("payroll/get_biodata_short"); ?>/'+site_id;
            ajax_getURL('8',url); 
        }
    });
        
    $(document).on('click',"button[id^='print']" ,function() {
        var tipe = $(this).attr('tipe');
        var url =$("#urlCetak").val();


        if($("p[id^='sync-a']").is(':visible'))
        {
            alert('Simpan invoice dan detail terlebih dahulu...!');
            return false;
    
        }else{
            var site_id = $('#input-site-id').val();
            var barcode = $('#input-barcode-hed-id').val();
            if (barcode == ''){
                barcode = 'kosong';
            }
            var tgl_opname = $('#input-date').val();          
            var periode_awal = $('#input-periode1').val();
            var periode_akhir = $('#input-periode2').val();
            var periode_opname = $('#input-date2').val();  
            var kode_jenis = $('#input-kode-hed-id').val();
            if (kode_jenis == ''){
                kode_jenis = 'kosong';
            }
            var dept    = $('#input-dept-id').val();         
          
            var url = url+'/'+site_id+'/'+barcode+'/'+tgl_opname+'/'+periode_awal+'/'+periode_akhir+'/'+periode_opname+'/'+kode_jenis+'/'+dept+'/'+tipe;
            var no_bonus = $('#input-trans-id').val();

            var form = $('<form class="cetak_so" action="' + url + '" method="post" target="_blank">' +
                            '<input name="site_id" type="text" value="'+site_id+'" />' +
                            '<input name="barcode" type="text" value="'+barcode+'" />' +
                            '<input name="tgl_opname" type="text" value="'+tgl_opname+'" />' +
                            '<input name="periode_awal" type="text" value="'+periode_awal+'" />' +
                            '<input name="periode_akhir" type="text" value="'+periode_akhir+'" />' +
                            '<input name="periode_opname" type="text" value="'+periode_opname+'" />' +
                            '<input name="kode_jenis" type="text" value="'+kode_jenis+'" />' +
                            '<input name="dept" type="text" value="'+dept+'" />' +
                            '<input name="tipe" type="text" value="'+tipe+'" />' +
                        '</form>');
            $('body').append(form);
            setTimeout(form.submit(), 1200);   
            $(".cetak_so").remove();

        }

    });

    $(document).on('click', '#global-sel-id tr' ,function() {
        var row = $(this).find('td').map(function() {
           return $(this).text();
        }).get();
        /* tipe 
        1=site, 2=barcode-hed, 3=jenis-hed
        */
        if (modalTipe == 1) {
            if (typeof row[0] !== "undefined") {
                $('#input-site-id').val($.trim(row[0]));
                $('#input-site-name').val($.trim(row[1]));
                no_lokasi = $.trim(row[2]);
                $('#global-modal').modal('hide');
                reset_text_field(2);
                var tgl_opname = $("#input-date2").val();
                if (tgl_opname != ''){
                    load_so();  
                }
            }
        }else if (modalTipe == 2) {
            if (typeof row[0] !== "undefined") {
                $('#input-barcode-hed-id').val($.trim(row[0]));
                $('#input-barcode-hed-name').val($.trim(row[1]));
                $('#global-modal').modal('hide');
                reset_text_field(2);
                load_so();
            }
        }else if (modalTipe == 3) {
            if (typeof row[0] !== "undefined") {
                $('#input-kode-hed-id').val($.trim(row[0]));
                $('#input-kode-hed-name').val($.trim(row[1]));
                $('#global-modal').modal('hide');
                reset_text_field(2);
                load_so();
            }
        }else if (modalTipe == 4) {
            if (typeof row[0] !== "undefined") {
                $('#input-date').val($.trim(row[0]));
                $('#input-periode1').val($.trim(row[0]));
                $('#global-modal').modal('hide');
                reset_text_field(2);
                //load_so();
            }
        }else if (modalTipe == 5) {
            if (typeof row[0] !== "undefined") {
                $('#input-date2').val($.trim(row[0]));
                // $('#input-periode1').val($.trim(row[0]));
                 $('#input-periode2').val($.trim(row[0]));
                //$('#input-date').val($.trim(row[0]));
                $('#global-modal').modal('hide');
                reset_text_field(2);
                load_so();
            }
        }else if (modalTipe == 6) {
            if (typeof row[0] !== "undefined") {
                $('#input-dept-id').val($.trim(row[0]));
                $('#input-dept-name').val($.trim(row[1]));
                $('#global-modal').modal('hide');
                reset_text_field(2);
                load_so();
            }
        }else if (modalTipe == 7) {
            if (typeof row[0] !== "undefined") {
                $('#input-npk1').val($.trim(row[0]));
                $('#nama_npk1').val($.trim(row[1]));
                $('#global-modal').modal('hide');

            }
        }else if (modalTipe == 8) {
            if (typeof row[0] !== "undefined") {
                $('#input-npk2').val($.trim(row[0]));
                $('#nama_npk2').val($.trim(row[1]));
                $('#global-modal').modal('hide');
                reset_text_field(2);

            }
        }
    });

    $("#btn-proses").click(function() {
        $(".backdrop2").show();
        $(".modals2").show(); 
        showAllrow("global-sel-id");
        var site_id = $('#input-site-id').val();
        var barcode = $('#input-barcode-hed-id').val();
        var tgl_opname = $('#input-date').val();
        var periode_awal = $('#input-periode1').val();
        var periode_akhir = $('#input-periode2').val();
        var dept    = $('#input-dept-id').val();

        if (typeof site_id === "undefined" || site_id.length == 0) {
            $(".backdrop2").hide();
            $(".modals2").hide();  
            jAlert('Site kosong!', 'Warning');
            return false;
        }else{
            var url = '<?php echo site_url("inventory/proses_stock_opname"); ?>';
            var param =  "site_id="+site_id+"&barcode="+barcode+"&tgl_opname="+tgl_opname+"&periode_awal="+periode_awal+"&periode_akhir="+periode_akhir+"&dept="+dept;
            
            $.ajax({ 
            type:'POST',// ajax call starts
            url: url, // JQuery loads serverside.php
            dataType: 'json', // Choosing a JSON datatype
            data: param,
            success: function(out) // Variable data contains the data we get from serverside
            { 
                var output=out.output;
                if(output == 'true') {   
                    tgl_opname = $("#input-periode2").val();
                    $("#input-date2").val(tgl_opname).change(); 
                    $("#input-date").val();     
                    load_so();                    
                }else if(output == 'not_last_opname'){
                    jAlert("Periode saldo awal harus tgl terakhir opname !!!","warning");

                }else if(output == 'last_opname_not_closed'){
                    jAlert("Periode saldo awal opname belum di closed!!!","warning");

                }else if (output == 'closed'){
                    alert('Tgl '+tgl_opname+' sudah dilakukan stock opname !...');
                }else{
                    alert('Gagal Batal simpan');
                }  
               
                $(".backdrop2").hide();
                $(".modals2").hide();                  
            }  
            });   
        }
    });

       $(document).on('change',"#barcode_fisik" ,function() {  

            id = $(this).val();
            nama_barang = $("#row_"+id).children("td:eq(4)").html();
            stok        = $("#row_"+id).children("td:eq(6)").html();
            fisik       = $("#row_"+id).children("td:eq(7)").html();

            if(typeof(nama_barang) == 'undefined'){
                jAlert("Kode barcode tidak ditemukan !!!","Warning");

            }else{
                container = $('.dataTables_scrollBody').offset().top;
               
                offset = $("#row_"+id).attr('offset');
                //all day long
                $(".dataTables_scrollBody").scrollTop(offset - container -110);

                $("#row_"+id+" td").css('background-color', '#ccc');
                $("tr[id^='row_']").not("#row_"+id).each(function() {
                    index = $(this).attr('id');
                    $("#"+index+" td").css('background-color', 'white');
                });

                $("#nama_fisik").val($.trim(nama_barang));
                $("#stok_sistem_fisik").val($.trim(stok));
                $("#stok_fisik_fisik").val($.trim(fisik)); 
  
            }

            
            
       });

// simpan seluruh
    $("#btnSimpanFisik").on("click", function() {   
        $(".backdrop").css("display","block");
        $(".modals").css("display","block");     
        var kode_barcode = $("#barcode_fisik").val();
        var kode_pt      = $("#input-site-id").val();
        var tgl_opname   = $("#input-date2").val();    
        var dept         = $("#input-dept-id").val();    
        var stok_fisik   = $("#stok_fisik_fisik").autoNumeric('get');        
        var url = '<?php echo site_url("inventory/update_fisik_opname"); ?>';
        var param = "kode_pt="+kode_pt+"&kode_barcode="+kode_barcode+"&tgl_opname="+tgl_opname+"&stok_fisik="+stok_fisik+"&dept="+dept;
        $.ajax({ // ajax call starts
            url: url, // JQuery loads serverside.php
            dataType: 'json', // Choosing a JSON datatype
            data: param,
            type:'POST',
            success: function(out) // Variable data contains the data we get from serverside
            {
                var output=out.output;
                if(output == 'true') {
                    $("#row_"+kode_barcode).children("td:eq(7)").html(number_format(stok_fisik,'2',',','.'));
                    $("#row_"+kode_barcode).animate({
                          opacity:"0.2"
                      }, 1000, function() {
                        $("#row_"+kode_barcode).animate({
                            opacity:"1"
                        }, 1000);
                      });

                    $(".backdrop").css("display","none");
                    $(".modals").css("display","none");
                }else{
                    jAlert('Data gagal diupdate','Warning');
                    $(".backdrop").css("display","none");
                    $(".modals").css("display","none");
                }
                
            }
        });

    });
//end//
});

function ajax_getURL(tipe,url,array_data){
    $.ajax({ // ajax call starts
        url: url, // JQuery loads serverside.php
        dataType: 'json', // Choosing a JSON datatype
        data: null,
        success: function(data) // Variable data contains the data we get from serverside
        {       
            /* tipe 
            1=site, 2=barcode, 3=jenis, 4=kode, 5=nama, 6=proses
            7=pm, 8=ktu, 9=gudang
            */
            /*modaltipe
            0=site, 1=barcode, 2=jenis, 3=kode, 4=nama, 5=pm, 6=ktu, 7=gudang
            */
            var dor     =   new Array;
            if (tipe == '1') {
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
                            //$('#global-sel-id').append('<tr style="background-color:#dff0d8; cursor:not-allowed;">');
                            html += '<tr style="background-color:#dff0d8; cursor:not-allowed;">';
                        }else{
                           // $('#global-sel-id').append('<tr>');
                            html += '<tr>';
                        }

                        if (dor["option_level"] == 0) {
                            //$('#global-sel-id').append("<td>"+dor["kode_pt"]+" <td>"+dor["nama_pt"]+"</td><td>&nbsp;</td>");
                            html += "<td>"+dor["kode_pt"]+" <td>"+dor["nama_pt"]+"</td><td style='display:none;'>"+dor["no_lokasi"]+"</td>";
                        };
                        
                        if(dor["option_level"] == 1){
                            //$('#global-sel-id').append("<td>"+dor["kode_pt"]+" <td style='padding-left:45px;'>"+dor["nama_pt"]+"</td><td>&nbsp;</td>");
                            html += "<td>"+dor["kode_pt"]+" <td style='padding-left:45px;'>"+dor["nama_pt"]+"</td><td style='display:none;'>"+dor["no_lokasi"]+"</td>";
                        }

                        if(dor["option_level"] == 2){
                            //$('#global-sel-id').append("<td>"+dor["kode_pt"]+"<td style='padding-left:65px;'>"+dor["nama_pt"]+"</td><td>&nbsp;</td>");
                            html += "<td>"+dor["kode_pt"]+"<td style='padding-left:65px;'>"+dor["nama_pt"]+"</td><td style='display:none;'>"+dor["no_lokasi"]+"</td>";
                        }

                        if(dor["option_level"] == 3){
                            //$('#global-sel-id').append("<td>"+dor["kode_pt"]+"<td style='padding-left:85px;'>"+dor["nama_pt"]+"</td><td>&nbsp;</td>");
                            html += "<td>"+dor["kode_pt"]+"<td style='padding-left:85px;'>"+dor["nama_pt"]+"</td><td style='display:none;'>"+dor["no_lokasi"]+"</td><td style='display:none;'>"+dor["option_level"]+"</td>";
                        }
                        //$('#global-sel-id').append('</tr>');
                        html += "</tr>";  
                    });
                    $('#global-sel-id').append(html);
                    $('#global-sel-id').append('</tbody>');
                    $('#global-modal').modal('show');
                    modalTipe = '1';  
                }else{
                    jAlert('Site kosong!', 'Warning');
                }
            }else if(tipe == '2'){
                var n = data.data.length;
                if (n != 0) {
                    $('#global-modal-label').text('List Barcode Barang');
                    $('#global-sel-id').html('');
                    $('#global-sel-id').append('<tbody>');
                    var html = "";
                    $.each(data.data, function(i,row){
                        $('#global-sel-id').append('<tr>'
                            +'<td>'+$.trim(row.kode_barcode)+'</td>'
                            +'<td>'+$.trim(row.nama_barang)+'</td>'
                            +'</tr>');
                    });
                    $('#global-sel-id').append(html);
                    $('#global-sel-id').append('</tbody>');
                    $('#global-modal').modal('show');

                    modalTipe = '2';  
                }else{
                    jAlert('Tidak memiliki barang', 'Warning');
                }
            }else if(tipe == '3'){
                var n = data.data.length;
                if (n != 0) {
                    $('#global-modal-label').text('List Jenis');
                    $('#global-sel-id').html('');
                    $('#global-sel-id').append('<tbody>');
                    var html = "";
                    $.each(data.data, function(i,row){
                        $('#global-sel-id').append('<tr>'
                            +'<td>'+$.trim(row.kode_jenis)+'</td>'
                            +'<td>'+$.trim(row.nama_jenis)+'</td>'
                            +'</tr>');
                    });
                    $('#global-sel-id').append(html);
                    $('#global-sel-id').append('</tbody>');
                    $('#global-modal').modal('show');
                    modalTipe = '3';
                }else{
                    jAlert('Tidak memiliki barang', 'Warning');
                }  
            }else if(tipe == '4'){
                var n = data.data.length;
                if (n != 0) {
                    $('#global-modal-label').text('List Periode Opname');
                    $('#global-sel-id').html('');
                    $('#global-sel-id').append('<tbody>');
                    var html = "";
                    $.each(data.data, function(i,row){
                        $('#global-sel-id').append('<tr>'
                            +'<td>'+$.trim(row.tgl_opname)+'</td>'
                            +'</tr>');
                    });
                    $('#global-sel-id').append(html);
                    $('#global-sel-id').append('</tbody>');
                    $('#global-modal').modal('show');
                    modalTipe = '4';
                } 
            }else if(tipe == '5'){
                var n = data.data.length;
                if (n != 0) {
                    $('#global-modal-label').text('List Periode Opname');
                    $('#global-sel-id').html('');
                    $('#global-sel-id').append('<tbody>');
                    var html = "";
                    $.each(data.data, function(i,row){
                        $('#global-sel-id').append('<tr>'
                            +'<td>'+$.trim(row.tgl_opname)+'</td>'
                            +'</tr>');
                    });
                    $('#global-sel-id').append(html);
                    $('#global-sel-id').append('</tbody>');
                    $('#global-modal').modal('show');
                    modalTipe = '5';
                } 
            }else if (tipe == '6') {
                    $('#global-modal-label').text('List Lokasi');
                    $('#global-sel-id').html('');
                    $('#global-sel-id').append('<tbody>');
                    var html = "";
                    $.each(data.data, function(i,row){
                        $('#global-sel-id').append('<tr>'
                            +'<td>'+$.trim(row.kode_lokasi)+'</td>'
                            +'<td>'+$.trim(row.nama_lokasi)+'</td>'
                            +'</tr>');
                    });
                    $('#global-sel-id').append(html);
                    $('#global-sel-id').append('</tbody>');
                    $('#global-modal').modal('show');
                    modalTipe = '6';
            }else if (tipe == '7') {
                    $('#global-modal-label').text('List NPK');
                    $('#global-sel-id').html('');
                    $('#global-sel-id').append('<tbody>');
                    var html = "";
                    $.each(data.data, function(i,row){
                        $('#global-sel-id').append('<tr>'
                            +'<td>'+$.trim(row.no_npk)+'</td>'
                            +'<td>'+$.trim(row.nama)+'</td>'
                            +'</tr>');
                    });
                    $('#global-sel-id').append(html);
                    $('#global-sel-id').append('</tbody>');
                    $('#global-modal').modal('show');
                    modalTipe = '7';
            }else if (tipe == '8') {
                    $('#global-modal-label').text('List NPK');
                    $('#global-sel-id').html('');
                    $('#global-sel-id').append('<tbody>');
                    var html = "";
                    $.each(data.data, function(i,row){
                        $('#global-sel-id').append('<tr>'
                            +'<td>'+$.trim(row.no_npk)+'</td>'
                            +'<td>'+$.trim(row.nama)+'</td>'
                            +'</tr>');
                    });
                    $('#global-sel-id').append(html);
                    $('#global-sel-id').append('</tbody>');
                    $('#global-modal').modal('show');
                    modalTipe = '8';
            }
        }
    });  
}

</script>
<script type="text/javascript" src="<?php echo base_url();?>js/crud.js"></script>
<h1 class="page-header">Stock Opname</h1>
<h5><a href="<?php echo site_url('inventory');?>">Inventory</a> /Stock Opname</h5>
<div class="panel panel-default">
    <div class="panel-heading header-container">
        <div class="row">
            <div class="col-md-12">
                <div class="form-inline">
                    <center>
                        <label style="font-size:24px;" class="header-label">Stock Opname</label>
                        <div class="form-group">
                            <div id="blok-key" class="col-md-2" style="display:none;">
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
        <form role="form" method="POST" action="<?php echo site_url('inventory/update_stock_opname'); ?>"  class="form-submit" name="" sync="sync">
            <input id="flag" name="flag" type="text" value="<?php if(isset($flag)){ echo $flag; }else{ echo '1';} ?>" style="display:none;"/>
            <input type="hidden" id="selectedRow" value="">
            <input type="hidden" id="urlDelete" value="<?php echo site_url("inventory/so_delete_detail"); ?>">
            <input type="hidden" id="urlDeleteSeluruh" value="<?php echo site_url("inventory/so_delete_detail_all"); ?>">
            <input type="hidden" id="urlBatal" value="<?php echo site_url("inventory/update_flag_so"); ?>">
            <input type="hidden" id="urlCetak" value="<?php echo site_url("inventory/cetak_so"); ?>">              
            <input type="hidden" id="urlCetak2" value="<?php echo site_url("sales/cetak_kwitansi"); ?>">   
            <input type="hidden" id="urlCetak3" value="<?php echo site_url("sales/cetak_kwitansippn"); ?>">
             <div class="panel panel-default">
                <div class="panel-body">            
            <div class="row-fluid">
                <div class="col-md-12">
                    <div class="pembungkus">
                        <div class="row">
                            <div class="col-md-10">
                                <label style="font-size:18px;font-color:red;">Stock Opname Header</label>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-lg-2 col-md-3">
                                <div class="form-group">
                                    <label>PT / SITE</label>
                                        <div class="input-group custom-search-form">
                                        <input class="form-control " id="input-site-id"  name="input-site" >
                                        <span class="input-group-btn ">
                                            <button id="btn-site" class="btn btn-default " type="button"  >
                                                <i class="fa fa-chevron-down"></i>
                                            </button>
                                        </span>
                                    </div>
                                </div>
                            </div>
                             <div class="col-lg-4 col-md-4">
                                <div class="form-group">
                                    <label>&nbsp</label>
                                        <input class="form-control" readonly="readonly" id="input-site-name" style=" cursor:none !important; background-color:white !important;" value="<?php if (isset($nama_pt)){echo trim($nama_pt);}?>" >
                                </div>
                             </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-12">
                    <div class="separator">&nbsp;</div>
                    <div class="separator">&nbsp;</div>
                </div>
                <!--LEFT COL-->
                <div class="col-md-6">
                    <div class="pembungkus">
                        <div class="row">
                            <div class="col-md-10">
                                <label style="font-size:18px;font-color:red;">Proses Stock Opname</label>
                            </div>
                        </div>
                        <div class="separator">&nbsp;</div>
                        <div class="separator">&nbsp;</div>
                        <div class="row">
                            <div class="col-lg-4 col-md-5">
                                <div class="form-group">
                                    <label>Barcode</label>
                                        <div class="input-group custom-search-form">
                                        <input class="form-control " id="input-barcode-hed-id"  name="input-barcode" >
                                        <span class="input-group-btn ">
                                            <button id="btn-barcode" class="btn btn-default " type="button"  >
                                                <i class="fa fa-chevron-down"></i>
                                            </button>
                                        </span>
                                    </div>
                                </div>
                            </div>
                             <div class="col-lg-4 col-md-4">
                                <div class="form-group">
                                    <label>&nbsp</label>
                                        <input class="form-control" readonly="readonly" id="input-barcode-hed-name" style=" cursor:none !important; background-color:white !important;" value="<?php if (isset($nama_pt)){echo trim($nama_pt);}?>" >
                                </div>
                             </div>
                        </div>
                        <div class="separator">&nbsp;</div>
                        <div class="row">
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label>Periode Saldo Awal Opname</label>
                                    <div class="input-group custom-search-form">
                                        <input class="form-control" id="input-date" name="input-date" value="" style="background-color:white !important;" readonly="readonly">
                                        <span class="input-group-btn">
                                            <button id="btn-date" class="btn btn-default" type="button">
                                                <i class="fa fa-chevron-down"></i>
                                            </button>
                                        </span>
                                    </div>
                                </div>
                            </div>
   <!--                          <div class="col-md-4">
                                    <div class="form-inline pembungkus-lokasi" style="float:left;">
                                        <label style="margin-left:20px;color:red;">Status mutasi : </label>
                                        <div class="form-group">
                                           <label class="radio-inline">
                                                <input type="radio" name="statusMutasi" id="optionStatus1" value="1" >Ya
                                            </label>
                                            <label class="radio-inline">
                                                <input  type="radio" name="statusMutasi" id="optionStatus2" value="2" >Tidak
                                            </label>
                                            <label class="radio-inline">
                                                <input  type="radio" name="statusMutasi" id="optionStatus3" value="" checked>Semua
                                            </label>
                                        </div>
                                    </div>
                                </div> -->
                        </div>
                        <div class="separator">&nbsp;</div>
                        <div class="row">
                            <div class="col-lg-4 col-md-6">
                                <div class="form-group">
                                    <label>Periode Awal Transaksi</label>
                                    <input id="input-periode1" name="input-periode1" class="form-control date" style="text-align:center" value="<?php if(isset($tgl_ba)){ echo $tgl_ba; }else{ echo date('d/m/Y'); }?>"/>
                                </div>
                            </div>
                            <div class="col-lg-4 col-md-6">
                                <div class="form-group">
                                    <label>Periode Akhir Transaksi</label>
                                    <input id="input-periode2" name="input-periode2" class="form-control date" style="text-align:center" value="<?php if(isset($tgl_ba)){ echo $tgl_ba; }else{ echo date('d/m/Y'); }?>"/>
                                </div>
                            </div>
                        </div>
                        <div class="separator">&nbsp;</div>
                        <div class="row">
                            <div class="col-lg-2 col-md-4">
                                <div class="form-group">
                                    <button id="print2" tipe="1" type="button" class="btn btn-success btn-sm ">Histori Stock</button>
                                </div>
                            </div>
                            <div class="col-lg-4 col-md-4">
                                <div class="form-group">
                                    <button id="print" type="button" tipe="2" class="btn btn-primary btn-sm report-model" data-toggle="tooltip" data-placement="top" title="Cetak ke Layar Stock Opname Barang">
                                        <p class="fa fa-file-text" style="margin:0 0 0px;"></p>
                                    </button>
                                </div>
                            </div>
                             <div class="col-lg-4 col-md-4">
                                <div class="form-group">
                                    <button id="print" type="button" tipe="6" class="btn btn-primary btn-sm report-model" data-toggle="tooltip" data-placement="top" title="Cetak ke Layar Stock Opname Barang">
                                        Excel
                                    </button>
                                </div>
                            </div>
                            <div class="col-lg-4 col-md-4">
                                <div class="form-group">
                                    <button id="print" type="button" tipe="7" class="btn btn-primary btn-sm report-model" data-toggle="tooltip" data-placement="top" title="Cetak ke Layar Stock Opname Barang">
                                        Excel detail mutasi
                                    </button>
                                </div>
                            </div>
                        </div>
                        <div class="separator">&nbsp;</div>
                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <button id="btn-proses" type="button" class="btn btn-danger" style="width:100%;">Proses Stock Master Barang</button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <!--RIGHT COL-->
                <div class="col-md-6">
                    <div class="pembungkus">
                        <div class="row">
                            <div class="col-md-10">
                                <label style="font-size:18px;font-color:red;">Tampilkan Stock Opname</label>
                            </div>
                        </div>
                        <div class="separator">&nbsp;</div>
                        <div class="row">
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label>Periode Opname</label>
                                    <div class="input-group custom-search-form">
                                        <input class="form-control" id="input-date2" name="input-date2" value="" style="background-color:white !important;" readonly="readonly">
                                        <span class="input-group-btn">
                                            <button id="btn-date2" class="btn btn-default" type="button">
                                                <i class="fa fa-chevron-down"></i>
                                            </button>
                                        </span>
                                    </div>
                                </div>
                            </div>
                        </div> 
                        
                        <div class="separator">&nbsp;</div>
                        <div class="row">
                            <div class="col-lg-2 col-md-3">
                                    <div class="form-group">
                                            <label>Kode Jenis</label>
                                                <div class="input-group custom-search-form">
                                                <input class="form-control" id="input-kode-hed-id"  name="input-kode" style="cursor:pointer !important;background-color:white !important;" url="<?php echo site_url("payroll/getSiteList"); ?>">                    
                                                <span class="input-group-btn ">
                                                    <button id="btn-jenis" class="btn btn-default " type="button" >
                                                        <i class="fa fa-chevron-down"></i>
                                                    </button>
                                                </span>
                                            </div>
                                        </div>
                                </div>
                                 <div class="col-lg-4 col-md-4">
                                    <div class="form-group">
                                        <label>&nbsp</label>
                                            <input class="form-control" readonly="readonly" id="input-kode-hed-name" style=" cursor:none !important; background-color:white !important;" >
                                    </div>
                                 </div>

                        </div>
                         <div class="separator">&nbsp;</div>
                       
                            <div class="row">
                              <div class="col-lg-2 col-md-3">
                                    <div class="form-group">
                                            <label>lokasi</label>
                                                <div class="input-group custom-search-form">
                                                <input class="form-control" id="input-dept-id"  name="optionDept" style="cursor:pointer !important;background-color:white !important;" url="<?php echo site_url("payroll/getSiteList"); ?>" VALUE='3'>                    
                                                <span class="input-group-btn ">
                                                    <button id="btn-dept" class="btn btn-default " type="button" url="<?php echo site_url('setup/list_lokasi'); ?>" >
                                                        <i class="fa fa-chevron-down"></i>
                                                    </button>
                                                </span>
                                            </div>
                                        </div>
                                </div>
                                 <div class="col-lg-4 col-md-4">
                                    <div class="form-group">
                                        <label>&nbsp</label>
                                            <input class="form-control" readonly="readonly" id="input-dept-name" style=" cursor:none !important; background-color:white !important;" VALUE='UMUM' >
                                    </div>
                                 </div>
                            </div>
                              
                        <div class="separator">&nbsp;</div>
                        <div class="separator" style="height:100px;">&nbsp;</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
            <div class="row">&nbsp;</div>

            <div class="panel panel-default">
                <div class="panel-body">  
            <div class="panel panel-default">
                <div class="panel-body">
                <div class="col-md-12" style="margin-top:20px;">
                    <div class="row" id="table-row">
                         <div class="backdrop2"></div><div class="modals2"><img src="<?php echo base_url();?>/img/loading.gif" alt="" title="" /></div>
                      
                        <table id="fixed-table" class="table table-bordered table-hover"  style="margin-bottom:-5px;">
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th><center>Barcode</center></th>
                                    <th>Jenis</th>
                                    <th>Kode</th>
                                    <th>Nama Barang</th>
                                    <th>Satuan</th>
                                    <th>Stock</th>
                                    <th>Fisik</th>
                                  <!--   <th>Harga</th> -->
                                </tr>
                            </thead>
                            <tbody id="tbl-input-row">
                               
                                <tr index="0">
                                    <td>1</td>
                                    <td>
                                        <input id="input-barcode-id0" name="barcode[]" class="form-control field-container width-100" readonly="readonly" value="">
                                        <input id="input-last-id0" name="last-code[]" class="form-control" style="display:none;" value="">
                                    </td>
                                    <td><input id="input-jenis-id0" name="jenis[]" class="form-control field-container width-60" readonly="readonly" value=""></td>
                                    <td><input id="input-kode-id0" name="kode[]" class="form-control field-container width-60" readonly="readonly" value=""></td>
                                    <td><input id="input-nama-id0" name="nama[]" class="form-control field-container" style="width:500px;"  readonly="readonly" value=""></td>
                                    <td><input id="input-satuan-id0" name="satuan[]" class="form-control field-container width-80"  maxlength="10" value=""></td>
                                    <td><input id="input-stock-id0" readonly="readonly" name="stock[]" class="form-control number-container width-80" value="0"></td>
                                    <td><input id="input-fisik-id0" name="fisik[]" class="form-control number-container width-100" value="0"></td>
                                    <!-- <td><input id="input-harga-id0" name="harga[]" class="form-control number-container width-100" value="0"></td> -->
                                </tr>
                
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
            <div class="row">&nbsp;</div>

                <div class="panel panel-default">
                    <div class="panel-body">
                        <div class="col-md-1">
                            <label style="font-size:18px;font-color:red;">Input Fisik</label>
                        </div>
                        <div class="col-md-1">
                             <label>Barcode</label>
                            <input id="barcode_fisik" name="barcode_fisik[]" href="row_670221" class="form-control  text-left detail" disabled  value="">
                        </div>
                        <div class="col-md-2">
                            <label>Nama Barang</label>
                            <input id="nama_fisik" name="nama_fisik[]" class="form-control  text-left" readonly="readonly" value="">
                        </div>
                        <div class="col-md-1">
                            <label>Stok sistem</label>
                            <input id="stok_sistem_fisik" name="stok_sistem_fisik[]" class="form-control  text-right" readonly="readonly" value="">
                        </div>
                        <div class="col-md-1">
                            <label>Stok Fisik</label>
                            <input id="stok_fisik_fisik" name="stok_fisik_fisik[]" disabled class="form-control  text-right detail" value="" >
                        </div>
                        <div class="col-md-1">
                            <label>&nbsp;</label><br>
                             <button id="btnSimpanFisik"  disabled type="button" class="btn btn-success btn-sm detail">Submit </button>
                        </div>

                        <div class="col-sm-2 col-md-4 col-lg-2 col-xs-2">
                        <div class="form-group">
                            <label>Disetujui,</label>
                            <div class="input-group custom-search-form">
                                <input  class="form-control detail" disabled id="input-npk1" name="no_npk1" placeholder="NPK" value="<?php if(isset($kode_npk1)){ echo $kode_npk1; } ?>">
                                <span class="input-group-btn">
                                    <button  id="btn-npk1" disabled class="btn btn-default btn-modal detail" type="button" url="<?php echo site_url('payroll/get_biodata_short'); ?>" label="LIST NPK" attr-required="" attr-coloumn="" attr-table="no_npk#nama" attr-target="list_npk1" attr-param="util_auth=1">
                                        <i class="fa fa-chevron-down"></i>
                                    </button>
                                </span>
                            </div>
                            <div class="form-group">
                                <label>&nbsp;</label>
                                <input class="form-control" id="nama_npk1" name="nama_npk1" value="<?php if(isset($nama_npk1)){ echo $nama_npk1; }?>" placeholder="Nama" readonly="readonly">
                            </div>
                        </div>
                    </div>
                     <div class="col-sm-2 col-md-4 col-lg-2 col-xs-2">
                    <div class="form-group">
                        <label>Diperiksa oleh,</label>
                        <div class="input-group custom-search-form">
                            <input  class="form-control detail" id="input-npk2" disabled name="no_npk2" placeholder="NPK" value="<?php if(isset($kode_npk2)){ echo $kode_npk2; }?>">
                            <span class="input-group-btn">
                                <button id="btn-npk2" disabled class="btn btn-default btn-modal detail" type="button" url="<?php echo site_url('payroll/get_biodata_short'); ?>" label="LIST NPK" attr-required="" attr-coloumn="" attr-table="no_npk#nama" attr-target="list_npk2" attr-param="util_auth=1">
                                    <i class="fa fa-chevron-down"></i>
                                </button>
                            </span>
                        </div>
                        <div class="form-group">
                            <label>&nbsp;</label>
                            <input class="form-control" id="nama_npk2" name="nama_npk2" value="<?php if(isset($nama_npk2)){ echo $nama_npk2; }?>" placeholder="Nama" readonly="readonly">
                        </div>
                    </div>
                </div>
                    </div>
                </div>
   
        </div>

    </div>
            <div class="row">&nbsp;</div>
            <div class="row">&nbsp;</div>
            <div class="row">&nbsp;</div>
            <div class="row">
                <div class="col-lg-7 col-md-12">
                   
                    <button id="print3" type="button" tipe="3" class="btn btn-primary btn-sm" data-toggle="tooltip" data-placement="top" title="Cetak ke Layar Stock Opname Barang">
                        <p class="fa fa-file-text" style="margin:0 0 0px;"></p>
                    </button>
                     <button id="print5" type="button" tipe="5" class="btn btn-primary btn-sm" data-toggle="tooltip" data-placement="top" title="Cetak ke Layar Stock Opname Barang">
                        <p class="fa fa-file-text" style="margin:0 0 0px;"></p>
                    </button>
                    <button id="print4" type="button" tipe="4" class="btn btn-primary btn-sm">Export to Excell </button>
                    <button id="btnSimpan" type="button" class="btn btn-success btn-sm detail">Closed</button>
                </div>
                <div class="col-lg-5 col-md-12">
                    <!-- <button id="btn-remove-row" type="button" class="btn btn-danger btn-sm detail" style="background-color:#dd4b39;" head="input-site-id#input-dept-id#input-date2#input-kode-hed-id" name="input-barcode-id"   >Hapus Detail </button> -->
                    <button id="btn-remove-row-all" type="button" class="btn btn-danger btn-sm detail" style="background-color:#cb2027;"  name="input-site-id#input-dept-id#input-date2#input-kode-hed-id" >Hapus Detail Keseluruhan </button>
                    <button id="btnBatal" name="urlBatal#input-site-id#input-dept-id#input-periode2#input-kode-hed-id" type="button" class="btn btn-warning btn-sm" style="background-color:#C26304;">Batal Simpan</button>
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
<!-- /.modal