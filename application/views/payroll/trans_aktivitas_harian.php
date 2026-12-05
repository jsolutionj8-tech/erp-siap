<!-- untuk commit -->
<!-- Page-Level Demo Scripts - Notifications - Use for reference -->
<script src="<?php echo base_url();?>js/main/global_modal.js"></script>
<script>
// tooltip demo
var tipeTable = "";
var row_index = 0;
var oldDate = "";

function reloadJQuery(){
    var status = $('input:radio[name=optionsRadioStatus]:checked').val();
    if((status == "2")|| (status == "")){
        //$('input[id^="fld-hk-row-a"]').jStepper({minValue:0, maxValue:1, minLength:0});
        $('input[id^="fld-fisik1-row-a"]').autoNumeric('init', {aSep: '', aDec: ','});
        $('input[id^="fld-fisik2-row-a"]').autoNumeric('init', {aSep: '', aDec: ','});
        $('input[id^="fld-datang-row-a"]').timeEntry({show24Hours: true});
        $('input[id^="fld-pulang-row-a"]').timeEntry({show24Hours: true});
        $('input[id^="fld-nilai-row-a"]').autoNumeric('init', {aSep: '.', aDec: ','});
        $('input[id^="fld-fisik1-row-a"]').autoNumeric('init', {aSep: '.', aDec: ','});
        $('input[id^="fld-fisik2-row-a"]').autoNumeric('init', {aSep: '.', aDec: ','});
        $('input[id^="fld-hk-row-a"]').autoNumeric('init', {aSep: '.', aDec: ','});
        $('#input-total').autoNumeric('init', {aSep: '.', aDec: ','});
        $('input[id^="fld-nilai-row-a"]').autoNumeric('init', {aSep: '.', aDec: ','});
    }else{
        $('input[id^="fld-nilai-row-b"]').autoNumeric('init', {aSep: '.', aDec: ','});
        $('input[id^="fld-datang-row-b"]').timeEntry({show24Hours: true});
        $('input[id^="fld-pulang-row-b"]').timeEntry({show24Hours: true});
        $('#input-total').autoNumeric('init', {aSep: '.', aDec: ','});
        $('input[id^="fld-hk-row-b"]').autoNumeric('init', {aSep: '.', aDec: ','});
    }
    $('.textContainer').attr("readonly","readonly");    
}


function is_disable_detail(is_true){
    if (is_true == true) {
        $("#body1-mandor-sel-id :input").attr("disabled", "disabled");
        $("#body2-mandor-sel-id :input").attr("disabled", "disabled");
    }else{
        $("#body1-mandor-sel-id :input").removeAttr("disabled");
        $("#body2-mandor-sel-id :input").removeAttr("disabled");
    }
}

$(document).ready(function() {
    var penampung = new Array();
    // init variable global
    $('input[id^="optionsRadiosInline"]').attr("disabled","disabled");
    //$('#input-date').datepicker({});
    $('input[id^="fld-nilai-row-a"]').autoNumeric('init', {aSep: '.', aDec: ','});
    $('input[id^="fld-nilai-row-b"]').autoNumeric('init', {aSep: '.', aDec: ','});
    $('input[id^="fld-fisik1-row-a"]').autoNumeric('init', {aSep: '.', aDec: ','});
    $('input[id^="fld-fisik2-row-a"]').autoNumeric('init', {aSep: '.', aDec: ','});
    $('input[id^="fld-hk-row-a"]').autoNumeric('init', {aSep: '.', aDec: ','});
    $('input[id^="fld-hk-row-b"]').autoNumeric('init', {aSep: '.', aDec: ','});
    $("#input-date").mask("99/99/9999",{placeholder:"dd/mm/yyyy"});
    reloadJQuery();

    // init DataTabels
    var table = $("#table-fixed").DataTable({
         "scrollY":"420px",
         "scrollX":"0px",
         "scrollCollapse": false,
         "paging": false,
         "bFilter": false, 
         "bInfo": false,
         "bSort": false,
         "bAutoWidth": false,
          //"bAutoWidth": false // Disable the auto width calculation 
    });

    $(window).resize( function () {
        if (typeof table.columns.adjust !== 'undefined' && $.isFunction(table.columns.adjust)) {
            table.columns.adjust();
        }
        
    });

    var table2 = $("#table-fixed2").DataTable({
        "scrollY":"250px",
        "scrollX":"0px",
        "scrollCollapse": false,
        "paging": false,
        "bFilter": false, 
        "bInfo": false,
        "bSort": false,
        "bAutoWidth": false,
        //"bAutoWidth": false // Disable the auto width calculation 
    });

    
    $(window).resize( function () {
        table2.columns.adjust();
    });

    $("#table-temp2").hide();
    // end

    // init SITE action
    $("#btn-site").click(function() {
        showAllrow("tbl-sel-id");
        var site_id = $(this).val();
        var mandor_id = $('#input-mandor-id').val();
        var d =  $('#input-date').val();
        d = d.replace(/\//g,'-');

        if (site_id.length > 0 && mandor_id > 0) {
            var url = '<?php echo site_url("payroll/checkAktivitasDetail"); ?>/'+site_id+'/'+mandor_id+'/'+d;
            ajax_getURL('1',url);
        }else{
            $('#site-modal').modal('show');  
        }
    });

    $('#tbl-sel-id tr').click(function (event) {
        var id = $(this).attr('id');
        var name = $(this).attr('attrname');
        var d =  $('#input-date').val();
        d = d.replace(/\//g,'-');
        var multiplier = $(this).attr('multiplier');
        if (typeof id !== "undefined") {
            var url = '<?php echo site_url("payroll/checkTglAkhirTransAktivitas"); ?>/'+id;
            ajax_getURL('2',url,[d,id,name,multiplier]); 
        }
    });
    
    $('#input-date').click(function (event) {
        oldDate = $(this).val();
    });





    $("#btn-fingerprint").click(function() {
        var url = '<?php echo site_url("payroll/proses_absen_auto"); ?>';
        var data = new FormData();
        data.append('file', $('#file_path')[0].files[0]);

        var file_name = $('#file_path')[0].files[0].name;
        var type = file_name.split('.');

        var jenis_aktivitas = $('input:radio[name=optionsRadioStatus]:checked').val();
        var len = 0;
        var text = '';
        var tgl_transaksi = $('#input-date').val();

        var list_karyawan = new Array();

        if (jenis_aktivitas == '1') {
            len = $('#body2-mandor-sel-id').length;
            text = $('#body2-mandor-sel-id tr:first').find('td:nth-child(3)').find('input:text:first').val();
            $('#body2-mandor-sel-id tr').find('td:nth-child(3)').find('input:text:first').each(function(i,row){
                var kode_npk = $(this).val();
                list_karyawan.push(kode_npk);
            });
        }else{
            len = $('#body1-mandor-sel-id').length;
            text = $('#body1-mandor-sel-id tr:first').find('td:nth-child(3)').find('input:text:first').val();
            $('#body1-mandor-sel-id tr').find('td:nth-child(3)').find('input:text:first').each(function(i,row){
                var kode_npk = $(this).val();
                list_karyawan.push(kode_npk);
            });
        }
        
        if (len == 0 || (len == '1' && (text == "-" || text == ""))) {
            //////debugger;
            jAlert('Isi anggota terlebih dahulu', 'Warning');
            return false;
        }
        
        if (type[1] != 'xls' && type[1] != 'xlsx') {
            jAlert('File yg dipilih bukan excel','Warning');
            return false;
        }


        $.ajax({
            url: url,
            type: 'POST',
            data: data,
            cache: false,
            contentType: false,
            processData: false,
            dataType: 'json', // Set content type to false as jQuery will tell the server its a query string request
            success: function(data, textStatus, jqXHR)
            {
                var n = data.data.length;
                if (n != 0) {
                    $.each(data.data, function(i,row){
                        if (row.date == tgl_transaksi && jQuery.inArray($.trim(row.kode_npk),list_karyawan) != -1) {
                            var index = jQuery.inArray($.trim(row.kode_npk),list_karyawan);
                            var absen = "K";

                            if (row.clock_in == '' || row.clock_in === null) {
                                row.clock_in = '00:00';
                            }

                            if (row.clock_out == '' || row.clock_out === null) {
                                row.clock_out = '00:00';
                            }

                            if (row.clock_in == '00:00' && row.clock_out == '00:00') {
                                absen = "M";
                            }
                            
                            if (jenis_aktivitas == '1') {
                                $('#fld-npk-row-b'+index).css({
                                    'background-color': "#5cb85c", 
                                    'color': "white" 
                                });
                                $('#fld-datang-row-b'+index).val(row.clock_in);
                                $('#fld-pulang-row-b'+index).val(row.clock_out);
                                $('#fld-absen-row-b'+index).val(absen);
                            }else{
                                $('#fld-npk-row-a'+index).css({
                                    'background-color': "#5cb85c", 
                                    'color': "white" 
                                });
                                $('#fld-datang-row-a'+index).val(row.clock_in);
                                $('#fld-pulang-row-a'+index).val(row.clock_out);
                                $('#fld-absen-row-a'+index).val(absen)
                            }
                        }
                    });
                }
            },
            error: function(jqXHR, textStatus, errorThrown) {
                // Handle errors here
                console.log('ERRORS: ' + textStatus);
                // STOP LOADING SPINNER
            }
        });
    });

    $(document).on('change','#input-date' ,function() {
        var id = $('#input-site-id').val();
        var d =  $('#input-date').val();
        var mandor_id = $('#input-mandor-id').val();
        d = d.replace(/\//g,'-');

        if($('#input-site-id').val().length == 0 ){
            $(this).val(oldDate);
            jAlert('Harus isi site terlebih dahulu!','Warning');
            return false
        }

        if($(this).val().length == 0 ){
            $(this).val(oldDate);
            jAlert('Tanggal Tidak bisa kosong','Warning');
            return false
        }

        var multiplier = $('#input-days').val();
        if (multiplier == "") {
            multiplier = 0;
        };

        // ////debugger;

        var limitDate = addDays(new Date(), parseInt(multiplier));
        var currentDate = reformatDays($(this).val());
        if (new Date(currentDate) < new Date(limitDate)) {
            $(this).val(oldDate);
            jAlert('Tgl. Transaksi tersebut tidak bisa masuk, karena sudah melewati H+'+multiplier+'!','Warning');
            return false;
        }

        if (typeof id !== "undefined") {
            var d =  $(this).val();
            d = d.replace(/\//g,'-');
            if (mandor_id.length == 0) {
                mandor_id = "undefined";
            };
            var url =  '<?php echo site_url("payroll/check_heading_mandor"); ?>/'+id+'/'+mandor_id+'/'+d;
            ajax_getURL('24',url,[id,mandor_id,d,oldDate]); 
        }
    });
    // end

    // init MANDOR action
    $("#btn-mandor" ).click(function() {
        showAllrow("tbl-global-sel-id");
        var site_id = $('#input-site-id').val();
        var mandor_id = $('#input-mandor-id').val();
        var d =  $('#input-date').val();
        d = d.replace(/\//g,'-');
        
        var status = $('input:radio[name=optionStatus]:checked').val();
        //var status = $('#statusGaji').val();

        if (site_id.length > 0 && mandor_id > 0) {
            var url = "";
            if (status == "1") {
                url = '<?php echo site_url("payroll/checkAktivitasDetailBulanan"); ?>/'+site_id+'/'+mandor_id+'/'+d;
            }else{
                url = '<?php echo site_url("payroll/checkAktivitasDetail"); ?>/'+site_id+'/'+mandor_id+'/'+d;
            }
            ajax_getURL('5',url);  
        }else{
            getKemandoranHeader(); 
        }
    });

    

    $("#input-mandor-anggota").click(function (event) {
        
        var site_id = $('#input-site-id').val();
        var mandor_id = $('#input-mandor-id').val();
        var date =  $('#input-date').val();
        var status = $('input:radio[name=optionsRadioStatus]:checked').val();
        date = date.replace(/\//g,'-');
        var lokasi = $('input:radio[name=optionLokasi]:checked').val();

        if ($('#flag').val() == '2') {
            jAlert('Harus batal simpan dahulu!','Warning');
            return false;
        };

        if (mandor_id.length > 0 && status == "2" ) {
            $("input:text[id^='fld-npk-row-a']").each(function(){
               penampung.push($(this).val());
            });

            var url = '<?php echo site_url("payroll/getKemandoranDetail"); ?>/'+site_id+'/'+mandor_id;
            ajax_getURL('7',url,penampung);
        }else if(mandor_id.length > 0 && status == "1") {
            $("input:text[id^='fld-npk-row-b']").each(function(){
               penampung.push($(this).val());
            });

            var url = '<?php echo site_url("payroll/getKemandoranDetail"); ?>/'+site_id+'/'+mandor_id;
            ajax_getURL('8',url,penampung);
        }
    });
    // end

    // init field NPK action
    $(document).on('click', 'input[id^="fld-npk-row"]' ,function() {
        showAllrow("tbl-global-sel-id");
        var site_id = $('#input-site-id').val();
        var mandor_id = $('#input-mandor-id').val();

        if (mandor_id.length > 0 && site_id.length > 0) {
            var url = '<?php echo site_url("payroll/getBiodataDetail"); ?>/'+site_id;
            ajax_getURL('9',url);
            row_index =  $(this).closest('tr').attr('index');
        };
    });
    // end

    // init field BLOCK action
    $(document).on('click', 'input[id^="fld-block-row"]' ,function() {
        showAllrow("tbl-global-sel-id");
        var site_id = $('#input-site-id').val();
        var mandor_id = $('#input-mandor-id').val();

        if (mandor_id.length > 0 && site_id.length > 0) {
            var url = '<?php echo site_url("landclear/list_master_blok"); ?>';
            ajax_getURL('10',url); 
            row_index =  $(this).closest('tr').attr('index');
        };
    });
    // end

    // init field ACTIVITY action
    $(document).on('click', 'input[id^="fld-act-row"]' ,function() {
        showAllrow("tbl-global-sel-id");
        var site_id = $('#input-site-id').val();
        var mandor_id = $('#input-mandor-id').val();
        $('input:radio[name=optionsRadioDept]:checked').removeAttr('')
        var dept = $('input:radio[name=optionsRadioDept]:checked').val();

        if (mandor_id.length > 0 && site_id.length > 0 && dept.length > 0) {
            var url = '<?php echo site_url("payroll/getAktivitasDetail"); ?>/'+site_id+'/'+dept;
            ajax_getURL('11',url);  
            row_index =  $(this).closest('tr').attr('index');
        };
    });
    // end

    // init field ABSEN action
    $(document).on('click', 'input[id^="fld-absen-row"]' ,function() {
        showAllrow("tbl-global-sel-id");
        var site_id = $('#input-site-id').val();
        var mandor_id = $('#input-mandor-id').val();

        if (mandor_id.length > 0 && site_id.length > 0) {
            var url =  '<?php echo site_url("payroll/getAbsensiDetail"); ?>';
            ajax_getURL('12',url); 
            row_index =  $(this).closest('tr').attr('index');
        };
    });
    // end

    // init field SKB action
    $(document).on('click', 'input[id^="fld-skb-row"]' ,function() {
        showAllrow("tbl-global-sel-id");
        var site_id = $('#input-site-id').val();
        var mandor_id = $('#input-mandor-id').val();

        if (mandor_id.length > 0 && site_id.length > 0) {
            var url =  '<?php echo site_url("payroll/getSKBHeader"); ?>/'+site_id;
            ajax_getURL('13',url);
            row_index =  $(this).closest('tr').attr('index');  
        };
    });
    // end

    // init field KD Barang action
    $(document).on('click', 'input[id^="fld-barang-row"]' ,function() {
        showAllrow("tbl-global-sel-id");
        var site_id = $('#input-site-id').val();
        var mandor_id = $('#input-mandor-id').val();
        var status = $('input:radio[name=optionsRadioStatus]:checked').val();
        if (status == "1") {
            field1 = 'fld-skb-row-b';
        }else{
            field1 = 'fld-skb-row-a';
        }

        var raw_skb = $(this).parents('tr:first').find('input[id^="fld-skb-row"]').val();
        var no_skb = raw_skb.replace(/\//g,'_');

        if (mandor_id.length > 0 && site_id.length > 0 && no_skb.length > 0) {
            var url =  '<?php echo site_url("payroll/getSKBDetail"); ?>/'+site_id+'/'+no_skb;
            ajax_getURL('14',url); 
            row_index =  $(this).closest('tr').attr('index');
        };
    });
    // end

    // init MODAL ROW action
    $(document).on('click', '#tbl-global-sel-id tr' ,function() {
        var row = $(this).find('td').map(function() {
           return $(this).text();
        }).get();
        //////debugger;
        var status = $('input:radio[name=optionsRadioStatus]:checked').val();
        if (tipeTable == 0) {
            if (typeof row[0] !== "undefined") {
                var site_id = $('#input-site-id').val();
                var d =  $('#input-date').val();
                d = d.replace(/\//g,'-');
                var url =  '<?php echo site_url("payroll/check_heading_mandor"); ?>/'+site_id+'/'+row[0]+'/'+d;
                
                var array_data = [row[0],row[1],row[2],row[3]];
                ajax_getURL('23',url,array_data);  
            }
        }else if (tipeTable == 1) {
            var penampung_id = new Array();
            var index = row_index;

            var list = new Array();
            var status = $('input:radio[name=optionsRadioStatus]:checked').val();
            if (status == "2") {
                $("input[id^='fld-npk-row-a']").not('#fld-npk-row-a'+index).each(function() {
                    var param = $(this).val()+'#'+$(this).closest('tr').find("input[id^='fld-block-row-a']").val()+'#'+$(this).closest('tr').find("input[id^='tm']").val()+'#'+$(this).closest('tr').find("input[id^='fld-act-row-a']").val();
                    list.push(param);
                });

                var kode_lokasi = $('#fld-block-row-a'+index).val();
                var kode_tm = $('#tm'+index).val();
                var kode_akt = $('#fld-act-row-a'+index).val();

                if(jQuery.inArray($.trim(row[0])+'#'+kode_lokasi+'#'+kode_tm+'#'+kode_akt,list) != -1){
                    jAlert('KODE NPK sudah dipakai untuk AKTIVITAS dan LOKASI yang sama!','Warning');
                    return false;
                }
            }

            

            $("input:text[id^='fld-npk-row-a']").each(function(){
               penampung.push($(this).val());
            });
            if (typeof row[0] !== "undefined") {
                var d = $('#input-date').val();
                d = d.replace(/\//g,'-');

                var site_id = $('#input-site-id').val();
                var npk_id = $.trim(row[0]);
                var url =  '<?php echo site_url("payroll/getHKPerNPK"); ?>/'+site_id+'/'+npk_id+'/'+d;
                ajax_getURL('15',url,[index,$.trim(row[0]),$.trim(row[1]),$.trim(row[3]),$.trim(row[4]),penampung,$.trim(row[5]),$.trim(row[6])]); 
            }
        }else if(tipeTable == 2) {

            var index = row_index;
            if (typeof row[0] !== "undefined") {

                var list = new Array();
                var status = $('input:radio[name=optionsRadioStatus]:checked').val();
                if (status == "2") {
                    $("input[id^='fld-block-row-a']").not('#fld-block-row-a'+index).each(function() {
                        var param = $(this).val()+'#'+$(this).closest('tr').find("input[id^='fld-npk-row-a']").val()+'#'+$(this).closest('tr').find("input[id^='tm']").val()+'#'+$(this).closest('tr').find("input[id^='fld-act-row-a']").val();
                        list.push(param);
                    });

                    var kode_lokasi = $('#fld-npk-row-a'+index).val();
                    var kode_tm = $('#tm'+index).val();
                    var kode_akt = $('#fld-act-row-a'+index).val();
                    if(jQuery.inArray($.trim(row[0])+'#'+kode_lokasi+'#'+kode_tm+'#'+kode_akt,list) != -1){
                        jAlert('KODE NPK sudah dipakai untuk AKTIVITAS dan LOKASI yang sama!','Warning');
                        return false;
                    }
                }

                $('#fld-block-row-a'+index).val($.trim(row[0]));
                $('#bulan_tanam'+index).val($.trim(row[1]));
                $('#tahun_tanam'+index).val($.trim(row[2]));
                $('#tm'+index).val($.trim(row[3]));
                $('#global-modal').modal('hide');
            }



        }else if(tipeTable == 3) {
            var index = row_index;
            if (row[0] > 4) {

                var list = new Array();
                var status = $('input:radio[name=optionsRadioStatus]:checked').val();
                if (status == "2") {
                    $("input[id^='fld-act-row-a']").not('#fld-act-row-a'+index).each(function() {
                        var param = $(this).val()+'#'+$(this).closest('tr').find("input[id^='fld-block-row-a']").val()+'#'+$(this).closest('tr').find("input[id^='tm']").val()+'#'+$(this).closest('tr').find("input[id^='fld-npk-row-a']").val();
                        list.push(param);
                    });

                    var kode_lokasi = $('#fld-block-row-a'+index).val();
                    var kode_tm = $('#tm'+index).val();
                    var kode_akt = $('#fld-npk-row-a'+index).val();
                    if(jQuery.inArray($.trim(row[1])+'#'+kode_lokasi+'#'+kode_tm+'#'+kode_akt,list) != -1){
                        jAlert('KODE NPK sudah dipakai untuk AKTIVITAS dan LOKASI yang sama!','Warning');
                        return false;
                    }
                }

                // debugger;
                var site_id = $('#input-site-id').val();
                var act_id = row[1];
                var nilaiFromDB = 0;
                var url =  '<?php echo site_url("payroll/getNilaiPerAct"); ?>/'+site_id+'/'+act_id;
                ajax_getURL('16',url,[index,$.trim(row[0]),$.trim(row[1]),$.trim(row[2]),$.trim(row[3])]);  
            };
            
        }else if(tipeTable == 4) {
            var index = row_index;
            if (status == "1") {
                field1 = 'fld-absen-row-b';
                field2 = 'fld-hk-row-b';
                field3 = 'fld-nilai-row-b';
                field4 = 'fld-nilai-hidden-row-b';
            }else{
                field1 = 'fld-absen-row-a';
                field2 = 'fld-hk-row-a';
                field3 = 'fld-nilai-row-a';
                field4 = 'fld-nilai-hidden-row-a';
            }

            if (typeof row[0] !== "undefined") {
                if (row[0] != "K") {
                    $('#'+field2+index).autoNumeric('set',"0");
                    $('#'+field3+index).val("0");
                    $('#'+field2+index).attr("readonly","readonly"); 
                    $('#'+field1+index).val($.trim(row[0]));
                    calculateNilaiTotal();    
                }else{
                    $('#'+field2+index).autoNumeric('set',"1");
                    $('#'+field1+index).val($.trim(row[0]));
                    $('#'+field2+index).removeAttr("readonly");
                    $('#'+field3+index).autoNumeric('set', $('#'+field4+index).val());
                    calculateNilaiTotal();     
                }
                
                $('#global-modal').modal('hide');
            }
        }else if(tipeTable == 5) {
            var index = row_index;
            if (status == "1") {
                field1 = 'fld-skb-row-b';
            }else{
                field1 = 'fld-skb-row-a';
            }

            if (typeof row[0] !== "undefined") {
                $('#'+field1+index).val($.trim(row[0]));
                $('#'+field1+index).val($.trim(row[0]));
                $('#fld-barang-row-a'+index).val('');
                $('#global-modal').modal('hide');
            }
        }else if(tipeTable == 6) {
            var index = row_index;

            if (status == "1") {
                field1 = 'fld-barang-row-b';
            }else{
                field1 = 'fld-barang-row-a';
            }

            if (typeof row[0] !== "undefined") {
                $('#'+field1+index).val($.trim(row[0])).trigger('change');
                $('#global-modal').modal('hide');
            }
        }

        is_show_sync(true,status,row_index);
    });
    // end

    //pragma mark textfield change
    $(document).on('change','input[id^="fld-hk-row-a"]' ,function() { 
    }).on('focusout','input[id^="fld-hk-row-a"]' ,function() {
        var val = $(this).autoNumeric('get');
        var index = $(this).attr('id').replace('fld-hk-row-a','');
        //debugger;
        // if (val.indexOf(".") >= 0) {
        //     //debugger;
        //     $('#fld-nilai-row-a'+index).autoNumeric('set','0');
        //     jAlert('Nilai HK Tidak boleh mengandung titik','Warning');
        //     $(this).autoNumeric('set','0');
            
        //     return false;
        // }

        if ((val.match(/,/g) || []).length > 1) {
            
            jAlert('Nilai HK Tidak boleh mengandung koma lebih dari 1','Warning');
            $(this).autoNumeric('set','0');
            $('#fld-nilai-row-a'+index).autoNumeric('set','0');
            return false;
        }

        //var res = val.replace(',','.');
        if (val > 1) {
            
            jAlert('Nilai HK Tidak boleh melebihi 1','Warning');
            $(this).autoNumeric('set','0');
            $('#fld-nilai-row-a'+index).autoNumeric('set','0');
            return false;
        }       
    });

    $(document).on('change','input[id^="fld-hk-row"]' ,function() {
        var index = $(this).parents('tr:first').attr('index');
        var status = $('input:radio[name=optionsRadioStatus]:checked').val();

        var d = $('#input-date').val();
        d = d.replace(/\//g,'-');
        // var penampung = new Array();
        // var penampung_id = new Array();

        // $("input:text[id^='fld-npk-row-a']").each(function(){
        //    penampung.push($(this).val());
        // });

        var site_id = $('#input-site-id').val();
        //debugger;


        var val = $(this).autoNumeric('get');
        var index = $(this).attr('id').replace('fld-hk-row-a','');
        //debugger;
        // if (val.indexOf(".") >= 0) {
        //     //debugger;
        //     $('#fld-nilai-row-a'+index).autoNumeric('set','0');
        //     jAlert('Nilai HK Tidak boleh mengandung titik','Warning');
        //     $(this).autoNumeric('set','0');
            
        //     return false;
        // }

        if ((val.match(/,/g) || []).length > 1) {
            
            jAlert('Nilai HK Tidak boleh mengandung koma lebih dari 1','Warning');
            $(this).autoNumeric('set','0');
            $('#fld-nilai-row-a'+index).autoNumeric('set','0');
            return false;
        }

        //var res = val.replace(',','.');
        if (val > 1) {
            
            jAlert('Nilai HK Tidak boleh melebihi 1','Warning');
            $(this).autoNumeric('set','0');
            $('#fld-nilai-row-a'+index).autoNumeric('set','0');
            return false;
        }  
        
        var npk_id = $(this).parents('tr:first').find('input:text:visible:first').val();
        var url =  '<?php echo site_url("payroll/getHKPerNPK"); ?>/'+site_id+'/'+npk_id+'/'+d;
        ajax_getURL('22',url,[index,npk_id,penampung,$(this).val()]);  
        

        // ////debugger;

        // if (status == "1") {
        //     field1 = 'fld-nilai-hidden-row-b';
        //     field2 = 'fld-nilai-row-b';
        // }else{
        //     field1 = 'fld-nilai-hidden-row-a';
        //     field2 = 'fld-nilai-row-a';
        // }
        // var parseToCommas = parseFloat($(this).val().replace(',', '.'));
        // // var calculate = parseFloat(parseToCommas)*parseFloat($('#'+field1+index).val());
        // var calculate = parseFloat(parseToCommas)*parseFloat($('#'+field1+index).val());
        // $('#'+field2+index).autoNumeric('set', calculate);
        // calculateNilaiTotal();
    });

    $(document).on('change','input[id^="fld-lembur-row-a"]' ,function() {
        calculateNilaiTotal();
    });

    $(document).on('change','input[id^="fld-premi-row-a"]' ,function() {
        calculateNilaiTotal();
    });

    $(document).on('change','input[id^="fld-pudding-row-a"]' ,function() {
        calculateNilaiTotal();
    });

    $(document).on('change','input[id^="fld-fisik1-row-a"]' ,function() {
    });

    $(document).on('change','input[id^="fld-datang-row-a"]' ,function() {
    });

    $(document).on('change','input[id^="fld-pulang-row-a"]' ,function() {
    });

    $(document).on('change','input[id^="fld-fisik2-row-a"]' ,function() {
    });

    $(document).on('change','input[id^="fld-lembur-premi-row-b"]' ,function() {
        calculateNilaiTotal();
    });

    //trigger submit
    $(document).on('click',"button[id^='btn-sync']" ,function() {
        var empty = '';
        var tableName = "";
        var status = $('input:radio[name=optionsRadioStatus]:checked').val();
        var dept = $('input:radio[name=optionsRadioDept]:checked').val();
        var npk_fld = "";
        var last_id = "";

        if (status == "1") {
            tableName = "#body2-mandor-sel-id";
            npk_fld = "#fld-npk-row-b";
            last_id =  "#input-last-id-b";
        }else{
            tableName = "#body1-mandor-sel-id";
            npk_fld = "#fld-npk-row-a";
            last_id = "#input-last-id-a";
        }

        $(tableName).find('tr').each(function(i,row) {
            $(this).find('input:text:visible').each(function(y,row) {
                if (y !=16 && y != 17) {
                    if ($(this).val().length == 0) {
                        empty='ado';
                    }
                }; 
            });
        });

        if (empty == 'ado') {
            jAlert('Field ada yg kosong','Warning');
            return false;
        }else{
            var site_id = $('#input-site-id').val();
            var mandor_id = $('#input-mandor-id').val();
            var d =  $('#input-date').val();
            d = d.replace(/\//g,'-');
            var status = $('input:radio[name=optionsRadioStatus]:checked').val();
            //var status = $('#statusGaji').val();

            if (site_id.length > 0 && mandor_id > 0 && d.length > 0) {
                var url = "";
                $('#status').val(status);
                $('#dept').val(dept);

                $('#selectedRow').val($(this).closest('tr').index());
                var index = $('#selectedRow').val();
                $('#tipe').val('one');
                $('.form-submit').attr('sync',$(this).attr('id'));
                $('.form-submit').trigger('submit'); 

                var idx = $(this).closest('tr').attr('index');
                var last_val = $(this).closest('tr').find(npk_fld+idx).val();
                $(last_id+idx).val(last_val);
                //////debugger;
            }
        }
    });

    $("#btn-cari-tbl tr").click(function() {
        $('#date-modal').modal('hide');
    });


    $(document).on('click', 'input[id^="check-all"]' ,function() {
        if(($(this).is(":checked")) && ($(this).attr("id") != "check-all")){
            $('input[id^="check-box"]').prop('checked', true);
        }else{
            $('input[id^="check-box"]').prop('checked', false);
        }  
    });

    $("#btn-add-row" ).click(function() {
        var status = $('input:radio[name=optionsRadioStatus]:checked').val();

        var lastIndex = 0;
        var lastRowValue = "";

        if ($('#flag').val() == '2') {
            jAlert('harus batal simpan dahulu!','Warning');
            return false;
        };

        if (status == "2") {
            lastIndex = $('#body1-mandor-sel-id tr:last').attr('index');
            lastRowValue = $("#fld-npk-row-a"+lastIndex).val();

        }else{
            lastIndex = $('#body2-mandor-sel-id tr:last').attr('index');
            lastRowValue = $("#fld-npk-row-b"+lastIndex).val();
        }

        if (lastRowValue.length == 0) {
            jAlert('Baris Sebelumnya belum di isi!','Warning');
            return false;
        };

        if (status == "2") {
            var index = parseInt(lastIndex)+1;
            var array_data = ['','','','','','K','1','0','0','','07:00','16:00','0','0','0','','','0','0','0','','','','0',''];
            append_table('2',index,array_data);
            reloadJQuery();

            $('#jml').html('Jumlah Baris :'+1);
        }else if(status == "1") {    
            var index = parseInt(lastIndex)+1;
            var array_data = ['','','K','07:00','16:00','0','','0',''];
            append_table('1',index,array_data);
            $('#jml').html('Jumlah Baris :'+1);
            reloadJQuery();
        }
    });

    $("#btn-hapus-detail-all").click(function() {
        var bodyName = "";
        var url = "";
        var field = "";
        var dataToDelete = [];
        var status = $('input:radio[name=optionsRadioStatus]:checked').val();

        if ($('#flag').val() == '2') {
            jAlert('Harus batal simpan dahulu!','Warning');
            return false;
        };

        if (status == "2") {
            field = 'input[id^="fld-npk-row-a"]';
            bodyName = 'body1-mandor-sel-id tr';
            url = "payroll/postDeleteAnggotaHarian";
        }else{
            field = 'input[id^="fld-npk-row-b"]';
            bodyName = 'body2-mandor-sel-id tr';
            url = "payroll/postDeleteAnggotaBulanan";
        }

        $(field).each(function () {
            var npk =  $(this).val();
            var d =  $('#input-date').val();
            d = d.replace(/\//g,'-');
                dataToDelete.push({
                    site : $('#input-site-id').val(),
                    mandor : $('#input-mandor-id').val(),
                    tgl : d,
                    npk: npk
                });
        });

        $.ajax({
            type:'POST',
            url:'<?php echo site_url("'+url+'"); ?>',
            data:{"post-form": dataToDelete},
            dataType:'application/json',
            cache:false,
            success:function(out) {
                calculateNilaiTotal();
            }
        });
        resetDetailTransaksi();
    });

    $("#btn-hapus-detail").on('click', function() {
        var bodyName = "";
        var url = "";
        var dataToDelete = [];
        var status = $('input:radio[name=optionsRadioStatus]:checked').val();

        if ($('#flag').val() == '2') {
            jAlert('Harus batal simpan dahulu!','Warning');
            return false;
        };

        if (status == "2") {
            bodyName = 'body1-mandor-sel-id tr';
            url = "payroll/postDeleteAnggotaHarian";
        }else{
            bodyName = 'body2-mandor-sel-id tr';
            url = "payroll/postDeleteAnggotaBulanan";
        }

        $('input[id^="check-box"]').each(function () {
            if (this.checked) {
                var npk = $(this).parents('tr:first').find('input[id^="fld-npk-row"]').val();
                var d =  $('#input-date').val();
                d = d.replace(/\//g,'-');

                dataToDelete.push({
                    site : $('#input-site-id').val(),
                    mandor : $('#input-mandor-id').val(),
                    tgl : d,
                    npk: npk
                });

                $(this).parents('tr:first').remove();
                var jml = $('#body1-mandor-sel-id tr').length;
                $('#jml').html('Jumlah Baris :'+(parseInt(jml)));
            }

            if ($('#'+bodyName).length == 0) {
                resetDetailTransaksi();
            };
        });

        $.ajax({
            type:'POST',
            url:'<?php echo site_url("'+url+'"); ?>',
            data:{"post-form": dataToDelete},
            dataType:'application/json',
            cache:false,
            success:function(out) {
                calculateNilaiTotal();
            }
        });

        $('input[id^="check-all"]').prop('checked', false);
    });

    //init FORM SUBMIT
    $('#cetak-action').click(function() {
        var empty = '';
        var tableName = "";
        var site = $('#input-site-id').val();
        var mandor = $('#input-mandor-id').val();
        var status = $('input:radio[name=optionsRadioStatus]:checked').val();
        var dept = $('input:radio[name=optionsRadioDept]:checked').val();
        var d =  $('#input-date').val();
        d = d.replace(/\//g,'-');

        
        var empty = "";
        if (typeof site !== "undefined" && typeof mandor !== "undefined") {
            if (status == "1") {
                tableName = "#body2-mandor-sel-id";
            }else{
                tableName = "#body1-mandor-sel-id";
            }

            $(tableName).find('tr').each(function(i,row) {
                $(this).find('input:text:visible').each(function(y,row) {
                    if (y !=16 && y != 17) {
                        if ($(this).val().length == 0) {
                            empty='ado';
                        }
                    }; 
                });
            });

            if (empty == 'ado') {
                jAlert('Field ada yg kosong','Warning');
                return false;
            };

            var url = '<?php echo site_url("payroll/cetakTransAktivitas"); ?>/'+site+'/'+mandor+'/'+status+'/'+d+'/'+dept;
            window.open(url);
        }
    });

    $("#btn-simpan" ).click(function(e) {
        var empty = '';
        var tableName = "";
        var site_id = $('#input-site-id').val();
        var mandor_id = $('#input-mandor-id').val();
        var status = $('input:radio[name=optionsRadioStatus]:checked').val();
        var dept = $('input:radio[name=optionsRadioDept]:checked').val();

        var d =  $('#input-date').val();
        d = d.replace(/\//g,'-');


        if (site_id.length == 0) {
            jAlert("Tidak Ada data yang Disimpan...!",'Warning');
            return false;
        }else{
            if (status == "1") {
                tableName = "#body2-mandor-sel-id";
            }else{
                tableName = "#body1-mandor-sel-id";
            }


            $(tableName).find('tr').each(function(i,row) {
                $(this).find('input:text:visible').each(function(y,row) {
                    if (y !=16 && y != 17) {
                        if ($(this).val().length == 0) {
                            empty='ado';
                        }
                    }; 
                });
            });

            if (empty == 'ado') {
                jAlert('Field ada yg kosong','Warning');
                return false;
            };

            var site_id = $('#input-site-id').val();
            var mandor_id = $('#input-mandor-id').val();
            var d =  $('#input-date').val();
            d = d.replace(/\//g,'-');
            var status = $('input:radio[name=optionsRadioStatus]:checked').val();
            //var status = $('#statusGaji').val();

            var component = new Array();
            $(".form-submit :input").each(function(i,val){
                if ($(this).attr('disabled') == 'disabled') {
                    component.push($(this).attr('id'));  
                };
            });

            $(".form-submit :input").removeAttr('disabled');
            if (site_id.length > 0 && mandor_id > 0 && d.length > 0) {
                $('#status').val(status);
                $('#dept').val(dept);
                $('#tipe').val('all');
                if ($('#is_edit').val() == '1') {
                    $('.form-submit').trigger('submit',['2',site_id,dept]);  
                }else{
                    $('.form-submit').trigger('submit',['2',site_id,dept]); 
                }

                $.each(component, function( key, value ) {
                    $('#'+value).attr('disabled','disabled');
                });
                
            }
        }
    });

    $("#btn-batal" ).click(function() {
        var site_id = $('#input-site-id').val();
        var mandor_id = $('#input-mandor-id').val();
        var d =  $('#input-date').val();
        d = d.replace(/\//g,'-');
        var status = $('input:radio[name=optionsRadioStatus]:checked').val();
        if (site_id.length == 0) {
            jAlert("Tidak berhasil!",'Warning');
            return false;
        }else{
            is_disable_detail(false);
            var dataToInsert = [];
            dataToInsert.push({
                site : $('#input-site-id').val(),
                mandor : $('#input-mandor-id').val(),
                date : d,
                total :  $('#input-total').autoNumeric('get'),
                flag : '1',
                status : status
            });

            var component = new Array();
            $(".form-submit :input").each(function(i,val){
                if ($(this).attr('disabled') == 'disabled') {
                    component.push($(this).attr('id'));  
                };
            });

            $(".form-submit :input").removeAttr('disabled');
            $.ajax({
                type:'POST',
                url:'<?php echo site_url("payroll/postProsesSimpanTraksaksi"); ?>',
                data:{"post-form": dataToInsert},
                dataType:'json',
                cache:false,
                success:function(response) {
                    if (response == 'posting') {
                        jAlert('Tidak bisa diposting!', 'Warning');
                    }else{
                        loadInitEmployee(); 
                    }
                    $.each(component, function( key, value ) {
                      $('#'+value).attr('disabled','disabled');
                   });
                },
                error:function (xhr,ajaxOptions, thrownError){
                    is_disable_detail(true); 
                    jAlert('Gagal proses data!', 'Warning');
                    $.each(component, function( key, value ) {
                      $('#'+value).attr('disabled','disabled');
                   });
                }
            });

        }
    });

    $("#btn-delete" ).click(function() {
        var site_id = $('#input-site-id').val();
        var mandor_id = $('#input-mandor-id').val();
        var status = $('input:radio[name=optionsRadioStatus]:checked').val();
        var d =  $('#input-date').val();
        d = d.replace(/\//g,'-');
        
        if (site_id.length > 0 && mandor_id > 0) {
            var url = "";
            if (status == "1") {
                url = '<?php echo site_url("payroll/checkAktivitasDetailBulanan"); ?>/'+site_id+'/'+mandor_id+'/'+d;
            }else{
                url = '<?php echo site_url("payroll/checkAktivitasDetail"); ?>/'+site_id+'/'+mandor_id+'/'+d;
            }
            ajax_getURL('17',url,[]); 
        }else{
            deleteTransaksi(); 
        }
    });


    $('#btn-new').click(function(){
        redirectPages();
    });

});

function deleteTransaksi(){
    var site_id = $('#input-site-id').val();
    var mandor_id = $('#input-mandor-id').val();
    var status = $('input:radio[name=optionsRadioStatus]:checked').val();

    var d =  $('#input-date').val();
    d = d.replace(/\//g,'-');
    if (site_id.length == 0) {
        jAlert("Tidak Ada data yang dihapus...!",'Warning');
        return false;
    }else{
        var url = '<?php echo site_url("payroll/checkFlagAndClosing"); ?>/'+site_id+'/'+mandor_id+'/'+d;
        ajax_getURL('18',url,[site_id,mandor_id,d,status]); 
    }
}

function save_proses() {
    var site_id = $('#input-site-id').val();
    var status = $('input:radio[name=optionsRadioStatus]:checked').val();
    var dept = $('input:radio[name=optionsRadioDept]:checked').val();
    $('#status').val(status);
    $('#dept').val(dept);
    $('#tipe').val('all');
    $('#is_bulk').val('1');
    $('.form-submit').trigger('submit',['2',site_id,dept]);
    $('#is_bulk').val('2');
}

function getKemandoranHeader(){
    var site_id = $('#input-site-id').val();
    var lokasi = $('input:radio[name=optionLokasi]:checked').val();
    if (site_id.length > 0) {
        var url = '<?php echo site_url("payroll/getKemandoranHeader"); ?>/'+site_id+'/'+lokasi;
        ajax_getURL('6',url); 
    };
}

function redirectPages(){
    var url = '<?php echo site_url("payroll/trans_aktivitas_harian"); ?>';
    window.open(url,"_self");
}

function hideShowTotal(bool){
    if (bool == true) {
        $('#total-text').css('display','none');
        $('#total-fld').css('display','none');
    }else {
        $('#total-text').css('display','');
        $('#total-fld').css('display','');
    }
}
//function load init employee by mandor
function loadInitEmployee () {
    //alert('bom bom car');

    var d =  $('#input-date').val();
    d = d.replace(/\//g,'-');
    var site_id = $('#input-site-id').val();
    var mandor_id = $('#input-mandor-id').val();
    var status = $('input:radio[name=optionsRadioStatus]:checked').val();
    var dept = $('input:radio[name=optionsRadioDept]:checked').val();

    if (mandor_id.length > 0 && status == "2" ) {
        $("#table-temp2" ).hide();
        $("#table-temp1" ).show(); 
        hideShowTotal(false);

        var url = '<?php echo site_url("payroll/getKemandoranDetailwithDate"); ?>/'+site_id+'/'+mandor_id+'/'+d;
        ajax_getURL('19',url,[]); 
    } else if(mandor_id.length > 0 && status == "1") {
        $("#table-temp1" ).hide();
        $("#table-temp2" ).show();  
        hideShowTotal(true);
        var url = '<?php echo site_url("payroll/getKemandoranDetailBulananwithDate"); ?>/'+site_id+'/'+mandor_id+'/'+d;
        ajax_getURL('20',url,[]); 
    }

    if (mandor_id.length > 0 ) {
        var url = '<?php echo site_url("payroll/checkFlagAndClosing"); ?>/'+site_id+'/'+mandor_id+'/'+d;
        ajax_getURL('21',url,[]); 
    } 
};


// init EMPTY DETAIL action
function append_table(tipe,index,array_data){
    if (tipe == '2') {
        var npk_id = "fld-npk-row-a"+index;
        var last_id = "input-last-id-a"+index;
        var mandor_asli = "mandor-asli-a"+index;

        var sync_id = "btn-sync-a"+index;
        var icon1 = "sync-a"+index;
        var icon2 = "de-sync-a"+index;

        var name_id = "fld-name-row-a"+index;
        var block_id = "fld-block-row-a"+index;
        var act_id = "fld-act-row-a"+index;
        var actName_id = "fld-actName-row-a"+index;
        var hk_id = "fld-hk-row-a"+index;
        var fisik1_id = "fld-fisik1-row-a"+index;
        var fisik2_id = "fld-fisik2-row-a"+index;
        var absen_id = "fld-absen-row-a"+index;
        var skb_id = "fld-skb-row-a"+index;
        var datang_id = "fld-datang-row-a"+index;
        var pulang_id = "fld-pulang-row-a"+index;
        var barang_id = "fld-barang-row-a"+index;

        var lembur_id = "fld-lembur-row-a"+index;
        var premi_id = "fld-premi-row-a"+index;
        var pudding_id = "fld-pudding-row-a"+index;
        var satuan_id = "fld-satuan-row-a"+index;
        var nilai_id = "fld-nilai-row-a"+index;
        var nilai_hidden = "fld-nilai-hidden-row-a"+index;
        var t_makan = "fld-tmakan-row-a"+index;
        var t_jabatan = "fld-tjabatan-row-a"+index;
        var bulan_tanam = "bulan_tanam"+index;
        var tahun_tanam = "tahun_tanam"+index;
        var t_transporta = "t_transporta"+index;

        $('#body1-mandor-sel-id').append('<tr id="row-index" index="'+index+'">'
            +'<td>' 
                +'<input type="checkbox" id="check-box-a'+index+'" />'
            +'</td>'
            +'<td>'
                +'<button id="'+sync_id+'" type="button" class="btn btn-sync btn-sm">'
                    +'<p id="'+icon1+'" class="fa  fa-rotate-right" style="margin:0 0 0px;"></p>'
                    +'<p id="'+icon2+'" class="fa  fa-refresh" style="margin:0 0 0px;display:none;" ></p>'
                +'</button>'
            +'</td>'                                        
            +'<td>'
                +'<input id="'+npk_id+'" name="fld_npk_row_a[]" class="form-control field-container id" readonly="readonly" value="'+array_data[0]+'">'
                +'<input id="'+last_id+'" name="last_a[]" class="form-control" value="'+array_data[0]+'" style="display:none;">'
                +'<input id="'+mandor_asli+'" name="mandor_asli_a[]" class="form-control" value="'+array_data[20]+'" style="display:none;">'
            +'</td>'
            +'<td>'
               +'<input id="'+name_id+'" name="fld_name_row_a[]" readonly="readonly" class="label-container name" value="'+array_data[1]+'">'  
            +'</td>'
            +'<td>'
                +'<input id="'+block_id+'" name="fld_block_row_a[]" class="form-control field-container lokasi" readonly="readonly" value="'+array_data[2]+'">'
            +'</td>'
            +'<td>'
                +'<input id="'+act_id+'" name="fld_act_row_a[]" class="form-control field-container aktivitas" readonly="readonly" value="'+array_data[3]+'">'
            +'</td>'
            +'<td>'
                +'<input id="'+actName_id+'" name="fld_actName_row_a[]" readonly="readonly" class="label-container name" value="'+array_data[4]+'">'  
            +'</td>'
            +'<td>'
                +'<input id="'+absen_id+'" name="fld_absen_row_a[]" class="form-control field-container absen" readonly="readonly" value="'+array_data[5]+'">'
            +'</td>'
            +'<td>'
                +'<input id="'+hk_id+'" name="fld_hk_row_a[]" class="form-control number-container hk" value="'+array_data[6]+'">'
            +'</td>'
            +'<td>'
               +'<input id="'+nilai_hidden+'" style="display:none;" value="'+array_data[7]+'">'
               +'<input id="nilai_akt'+index+'" style="display:none;" value="'+array_data[7]+'">'
               +'<input id="'+nilai_id+'" name="fld_nilai_row_a[]" readonly="readonly" class="label-container number-container nilai" value="'+array_data[7]+'">' 
            +'</td>'
            +'<td>'
                +'<input id="'+fisik1_id+'" name="fld_fisik1_row_a[]" class="form-control number-container fisik" value="'+array_data[8]+'">'
            +'</td>'
            +'<td>'
                +'<input id="'+satuan_id+'" name="fld_satuan_row_a[]" readonly="readonly" class="label-container field-container satuan" value="'+array_data[9]+'">'
            +'</td>'
            +'<td>'
                +'<input id="'+datang_id+'" name="fld_datang_row_a[]" class="form-control field-container time" value="'+array_data[10]+'">'
            +'</td>'
            +'<td>'
                +'<input id="'+pulang_id+'" name="fld_pulang_row_a[]" class="form-control field-container time" value="'+array_data[11]+'">'
            +'</td>'
            +'<td>'
                +'<input id="'+lembur_id+'" name="fld_lembur_row_a[]" class="form-control number-container lem-prem-pud" value="'+array_data[12]+'">'
            +'</td>'
            +'<td>'
                +'<input id="'+premi_id+'" name="fld_premi_row_a[]" class="form-control number-container lem-prem-pud" value="'+array_data[13]+'">'
            +'</td>'
            +'<td>'
                +'<input id="'+pudding_id+'" name="fld_pudding_row_a[]" class="form-control number-container lem-prem-pud" value="'+array_data[14]+'">'
            +'</td>'
            +'<td>'
                +'<input id="'+t_jabatan+'" name="t_jabatan_a[]" class="form-control number-container lem-prem-pud" value="'+array_data[18]+'">'
            +'</td>'
            +'<td>'
                +'<input id="'+skb_id+'" name="fld_skb_row_a[]" class="form-control field-container id2" readonly="readonly" value="'+array_data[15]+'">'
            +'</td>'
            +'<td>'
                +'<input id="'+barang_id+'" name="fld_barang_row_a[]" class="form-control field-container barang" readonly="readonly" value="'+array_data[16]+'">'
            +'</td>'
            +'<td>'
                +'<input id="'+fisik2_id+'" name="fld_fisik2_row_a[]" class="form-control number-container fisik" value="'+array_data[17]+'">'
            +'</td>'
            +'<td style="display:none;">'
                +'<input id="'+t_makan+'" name="t_makan_a[]" value="'+array_data[19]+'">'
                +'<input id="'+bulan_tanam+'" name="bulan_tanam[]" value="'+array_data[21]+'">'
                +'<input id="'+tahun_tanam+'" name="tahun_tanam[]" value="'+array_data[22]+'">'
                +'<input id="tm'+index+'" name="tm[]" value="'+array_data[24]+'">'
            +'</td>'  
            +'<td style="display:none;">'
                +'<input id="'+t_transporta+'" name="t_transporta[]" value="'+array_data[23]+'">'
            +'</td>'    
        +'</tr>');
    }else if(tipe == '1'){
        var npk_id = "fld-npk-row-b"+index;
        var sync_id = "btn-sync-b"+index;
        var icon1 = "sync-b"+index;
        var icon2 = "de-sync-b"+index;

        var mandor_asli = "mandor-asli-b"+index;
        var name_id = "fld-name-row-b"+index;
        var absen_id = "fld-absen-row-b"+index;
        var datang_id = "fld-datang-row-b"+index;
        var pulang_id = "fld-pulang-row-b"+index;
        var barang_id = "fld-barang-row-b"+index;
        var lembur_id = "fld-lembur-premi-row-b"+index;
        var t_transportb = "t_transportb"+index;
        //////debugger;

        $('#body2-mandor-sel-id').append('<tr id="row-index" index="'+index+'">'
                +'<td>' 
                    +'<input type="checkbox" id="check-box-b'+index+'"/>'
                +'</td>'
                +'<td>'
                    +'<button id="'+sync_id+'" type="button" class="btn btn-sync btn-sm">'
                        +'<p id="'+icon1+'" class="fa  fa-rotate-right" style="margin:0 0 0px;"></p>'
                        +'<p id="'+icon2+'" class="fa  fa-refresh" style="margin:0 0 0px;display:none;" ></p>'
                    +'</button>'
                +'</td>'  
                +'<td>'
                    +'<input id="'+npk_id+'" name="fld_npk_row_b[]" class="form-control field-container id" readonly="readonly" value="'+array_data[0]+'">'
                    +'<input id="'+last_id+'" name="last_b[]" class="form-control" style="display:none;" value="'+array_data[0]+'">'
                    +'<input id="'+mandor_asli+'" name="mandor_asli_b[]" class="form-control" style="display:none;" value="'+array_data[6]+'">'
                +'</td>'
                +'<td>'
                   +'<input id="'+name_id+'" name="fld_name_row_b[]" readonly="readonly" class="label-container name" value="'+array_data[1]+'">'  
                +'</td>'
                +'<td>'
                    +'<input id="'+absen_id+'" name="fld_absen_row_b[]" class="form-control field-container absen" readonly="readonly" value="'+array_data[2]+'">'
                +'</td>'
                +'<td>'
                    +'<input id="'+datang_id+'" name="fld_datang_row_b[]" class="form-control field-container time" value="'+array_data[3]+'">'
                +'</td>'
                +'<td>'
                    +'<input id="'+pulang_id+'" name="fld_pulang_row_b[]" class="form-control field-container time" value="'+array_data[4]+'">'
                +'</td>'
                +'<td>'
                    +'<input id="'+lembur_id+'" name="fld_lembur_row_b[]" class="form-control number-container lem-prem-pud" value="'+array_data[5]+'">'
                    +'<input id="'+t_transportb+'" name="t_transportb[]" value="'+array_data[7]+'" style="display:none;">'
                +'</td>' 
            +'</tr>');
    }
}

function resetDetailTransaksi () {
    var status = $('input:radio[name=optionsRadioStatus]:checked').val();
    if (status == "2") {
        $("#table-temp2" ).hide();
        $("#table-temp1" ).show(); 
        hideShowTotal(false);
        $('#body1-mandor-sel-id').html('');
        //add
        var array_data = ['','','','','','K','1','0','0','','07:00','16:00','0','0','0','','','0','0','0','','','','0',''];
        append_table('2',0,array_data);
        reloadJQuery();
        $('#jml').html('Jumlah Baris :'+1);
    }else if(status == "1") {
        $("#table-temp1" ).hide();
        $("#table-temp2" ).show();       
        hideShowTotal(true);
        reloadJQuery();
        $('#body2-mandor-sel-id').html('');
        //add
        var array_data = ['','','K','07:00','16:00','0','','0',''];
        append_table('1',0,array_data);
        $('#jml').html('Jumlah Baris :'+1);
        reloadJQuery();
    }
};

// init CALCULATE TOTAL
function calculateNilaiTotal() {
    var jml = $('#body1-mandor-sel-id tr').length;
    var status = $('input:radio[name=optionsRadioStatus]:checked').val();
    var total = 0;
    for (var i = 0; i <= jml-1; i++) {
        if (status == "2") {
            var lembur_val = $('#fld-lembur-row-a'+i).val();
            var premi_val = $('#fld-premi-row-a'+i).val();
            var pudding_val = $('#fld-pudding-row-a'+i).val();
            var nilai_val = $('#fld-nilai-row-a'+i).autoNumeric('get');

            if (typeof nilai_val !== "undefined"  && typeof lembur_val !== "undefined" && typeof premi_val !== "undefined" && typeof pudding_val !== "undefined" ) {
                var lembur = parseFloat(lembur_val);
                var premi = parseFloat(premi_val);
                var pudding = parseFloat(pudding_val);
                var nilai1 = parseFloat(nilai_val);
                total += lembur+nilai1+premi+pudding;
            }
        }
    }
    $('#input-total').autoNumeric('set', total);
};

function set_mandor(array_data){
    $('#input-mandor-id').val($.trim(array_data[0]));
    $('#input-mandor-name').val($.trim(array_data[1]));
    // $('#input-date').val(formatDays(new Date()));
    if (array_data[2] == "1") {
        $('#optionsRadiosInlineA').prop('checked', true);
    }else if (array_data[2] == "2") {
        $('#optionsRadiosInlineB').prop('checked', true);
    }else if (array_data[2] == "3") {
        $('#optionsRadiosInlineC').prop('checked', true);
    }else if(array_data[2] == "4") {
        $('#optionsRadiosInlineD').prop('checked', true);
    }else{
        $('#optionsRadiosInlineE').prop('checked', true);
    };

    if (array_data[3] == "2") {
        $('#optionsRadiosInline1').prop('checked', true);
        $('#hid-1').show();
        $('#hid-2').show();
        //$('#optionsRadiosInline2').removeAttr('checked');
    }else if(array_data[3] == "1") {
        $('#optionsRadiosInline2').prop('checked', true);
        $('#hid-1').hide();
        $('#hid-2').hide();
        //$('#optionsRadiosInline1').removeAttr('checked');
    }

    $('#global-modal').modal('hide');
    //resetDetailTransaksi();
    loadInitEmployee();
}

function ajax_getURL(tipe,url,array_data){
    var hkFromDB = 0;
    var nilaiFromDB = 0;
    var status = $('input:radio[name=optionsRadioStatus]:checked').val();
    if (status == '1') {
        var icon1 = "sync-b";
        var icon2 = "de-sync-b";
    }else{
        var icon1 = "sync-a";
        var icon2 = "de-sync-a";
    }
    $.ajax({ // ajax call starts
        url: url, // JQuery loads serverside.php
        dataType: 'json', // Choosing a JSON datatype
        data: null,
        success: function(data) // Variable data contains the data we get from serverside
        {   
            var n = data.data.length;
            var dor=   new Array;

            if (n != 0) {
                if (tipe == '1') {
                    $.each(data.data, function(i,row){
                        if (parseInt(row.count) > 0) {
                            jAlert('Hapus detail transaksi terlebih dahulu, jika akan merubah PT./SITE!','Warning');
                            return false;
                        }else{
                            $('#site-modal').modal('show');   
                        }
                    });    
                }else if(tipe == '2'){
                    $.each(data.data, function(i,row){
                        var d = array_data[0];
                        dor["akhir_posting"]    = row.akhir_posting;
                        if (new Date(d) <= new Date(dor["akhir_posting"])) {
                            jAlert('Tgl. Transaksi tersebut tidak bisa masuk, karena sudah TUTUP BUKU !','Warning');
                            return false;
                        }else{
                            $('#input-site-id').val($.trim(array_data[1]));
                            $('#input-site-name').val($.trim(array_data[2]));
                            $('#input-date').val(formatDays(new Date()));
                            $('#site-modal').modal('hide');
                            $('#input-mandor-id').val('');
                            $('#input-mandor-name').val('');
                            $('#input-days').val($.trim(array_data[3]));
                            resetDetailTransaksi(); 
                        }
                    });
                }else if(tipe == '3'){
                    var id = array_data[0];
                    var mandor_id = array_data[1];
                    var d = array_data[2];
                    $.each(data.data, function(i,row){
                        dor["akhir_posting"] = row.akhir_posting;
                        if (new Date(d) <= new Date(dor["akhir_posting"])) {
                            $('#input-date').val(oldDate);
                            jAlert('Tgl. Transaksi tersebut tidak bisa masuk, karena sudah TUTUP BUKU !','Warning');
                            return false;
                        }else{
                            /*
                                setup array {
                                    0 = id,
                                    1 = mandor_id,
                                    2 = d,
                                } 
                            */
                            if (array_data[0].length > 0 && array_data[1].length > 0) {
                                var url = '<?php echo site_url("payroll/checkAktivitasDetail"); ?>/'+id+'/'+mandor_id+'/'+d;
                                ajax_getURL('4',url,[id,mandor_id,d])
                            }else{
                                loadInitEmployee();
                            }
                        }
                    });
                }else if(tipe == '4'){
                    $.each(data.data, function(i,row){
                        dor["count"]    = row.count;
                        if (parseInt(dor["count"]) > 0) {
                            //$('#input-date').datepicker('hide');
                            $('#input-date').val(oldDate);
                            jAlert('Hapus detail transaksi terlebih dahulu, jika akan merubah PT./SITE!','Warning');
                            return false;
                        }
                    });
                }else if(tipe == '5'){
                    $.each(data.data, function(i,row){
                        dor["count"]    = row.count;
                        if (parseInt(dor["count"]) > 0) {
                            jAlert('Hapus detail transaksi terlebih dahulu, jika akan merubah Mandor!','Warning');
                            return false;
                        }else{
                            getKemandoranHeader();  
                        }
                    });
                }else if(tipe == '6'){
                    /* tipe 6 == tipe table = 0 */
                    $('#global-modal-label').text('Mandor / KEL.');
                    $('#tbl-global-sel-id').html('');
                    $('#tbl-global-sel-id').append('<tbody>');
                    $.each(data.data, function(i,row){
                        dor["no_npk"]    = $.trim(row.no_npk);
                        dor["kode_dept"] = $.trim(row.kode_dept);
                        dor["nama"]      = $.trim(row.nama);
                        dor["status_gaji"]      = $.trim(row.status_gaji);
                        $('#tbl-global-sel-id').append('<tr><td>'+dor["no_npk"]+'</td><td>'+dor["nama"]+'</td><td style="display:none;">'+dor["kode_dept"]+'</td><td>'+dor["status_gaji"]+'</td></tr>');
                    });
                    $('#tbl-global-sel-id').append('</tbody>');
                    $('#global-modal').modal('show');
                    tipeTable = '0'; 
                }else if(tipe == '7'){

                    var ind = 0;
                    var index = 0;
                    if (array_data[array_data.length-1].length == 0) {
                        $('#body1-mandor-sel-id').html('');
                    }else{
                        ind = array_data.length;
                    }
                    index = index+parseInt(ind);
                    $.each(data.data, function(i,row){
                        dor["no_npk"]    = $.trim(row.no_npk);
                        dor["nama"]      = $.trim(row.nama);
                        dor["t_jabatan"] = $.trim(row.t_jabatan);
                        dor["t_makan"]   = $.trim(row.t_makan);
                        dor["t_transport"]   = $.trim(row.t_transport);
                        dor["mandor_asli"]   = $.trim(row.npk_mandor);
                        if(jQuery.inArray(dor["no_npk"], array_data )== -1){
                            var array_data = [dor["no_npk"],dor["nama"],'','','','K','1','0','0','','07:00','16:00','0','0','0','','','0',dor["t_jabatan"],dor["t_makan"],dor["mandor_asli"],'','',dor['t_transport'],''];
                            //add
                            //////debugger;
                            append_table('2',index,array_data);
                            reloadJQuery();
                            index++;
                        }
                    });
                    //save_proses();
                }else if(tipe == '8'){
                    var ind = 0;
                    var index = 0;
                    if (array_data[array_data.length-1].length == 0) {
                        $('#body2-mandor-sel-id').html('');
                    }else{
                        ind = array_data.length;
                    }
                    index = index+parseInt(ind);
                    $.each(data.data, function(i,row){
                        dor["no_npk"]    = $.trim(row.no_npk);
                        dor["nama"]      = $.trim(row.nama);
                        dor["t_jabatan"] = $.trim(row.t_jabatan);
                        dor["t_makan"]   = $.trim(row.t_makan);
                        dor["mandor_asli"]   = $.trim(row.npk_mandor);
                        dor["t_transport"]   = $.trim(row.t_transport);
                        if(jQuery.inArray(dor["no_npk"], array_data )== -1){
                            dor["no_npk"]    = $.trim(row.no_npk);
                            dor["nama"]      = $.trim(row.nama);
                            //add
                            var array_data = [dor["no_npk"],dor["nama"],'K','07:00','16:00','0',dor["mandor_asli"],dor["t_transport"]];
                            append_table('1',index,array_data);
                            reloadJQuery();
                            index++;
                        }
                    });
                    //save_proses();
                }else if(tipe == '9'){
                    /* tipe 9 == tipe table = 1 */
                    $('#global-modal-label').text('List Pegawai');
                    $('#tbl-global-sel-id').html('');
                    $('#tbl-global-sel-id').append('<tbody>');
                    $.each(data.data, function(i,row){
                        dor["no_npk"]    = $.trim(row.no_npk);
                        dor["nama"]      = $.trim(row.nama);
                        dor["t_jabatan"] = $.trim(row.t_jabatan);
                        dor["t_makan"]   = $.trim(row.t_makan);
                        dor["mandor_asli"]   = $.trim(row.mandor_asli);
                        dor["t_transport"]   = $.trim(row.t_transport);

                        //////debugger;
                        $('#tbl-global-sel-id').append('<tr>'
                                +'<td>'+dor["no_npk"]+'</td>'
                                +'<td>'+dor["nama"]+'</td>'
                                +'<td style="display:none;">'+dor["nama"]+'</td>'
                                +'<td style="display:none;">'+dor["t_jabatan"]+'</td>'
                                +'<td style="display:none;">'+dor["t_makan"]+'</td>'
                                +'<td style="display:none;">'+dor["mandor_asli"]+'</td>'
                                +'<td style="display:none;">'+dor["t_transport"]+'</td>'
                                +'</tr>');
                    });
                    $('#tbl-global-sel-id').append('</tbody>');
                    $('#global-modal').modal('show'); 
                    tipeTable = '1';
                }else if(tipe == '10'){
                    /* tipe 10 == tipe table = 2 */
                    $('#global-modal-label').text('List BLock');
                    $('#tbl-global-sel-id').html('');
                    $('#tbl-global-sel-id').append('<tbody>');
                    $.each(data.data, function(i,row){
                        dor["kode_blok"]    = $.trim(row.kode_blok);
                        dor["bulan_tanam"]    = $.trim(row.bulan_tanam);
                        dor["tahun_tanam"]    = $.trim(row.tahun_tanam);
                        dor["tm"]    = $.trim(row.tm);
                        $('#tbl-global-sel-id').append('<tr><td>'+dor["kode_blok"]+'</td><td>'+dor["bulan_tanam"]+'</td><td>'+dor["tahun_tanam"]+'</td><td>'+dor["tm"]+'</td></tr>');
                    });
                    $('#tbl-global-sel-id').append('</tbody>');
                    $('#global-modal').modal('show'); 
                    tipeTable = '2';
                }else if(tipe == '11'){
                    /* tipe 11 == tipe table = 3 */
                    $('#global-modal-label').text('List Aktivitas');
                    $('#tbl-global-sel-id').html('');
                    $('#tbl-global-sel-id').append('<tbody>');
                    $.each(data.data, function(i,row){
                        dor["kode_act"]    = $.trim(row.KODE_ACTIVITY);
                        dor["nama_act"]    = $.trim(row.NAMA_ACTIVITY);
                        dor["level"]       = $.trim(row.LEVEL);
                        dor["satuan"]       = $.trim(row.satuan);

                        if(dor["level"] == 2){
                            $('#tbl-global-sel-id').append('<tr style="background-color:#dff0d8; cursor:not-allowed;"><td style="display:none;">'+dor["level"]+'</td><td>'+dor["kode_act"]+'</td><td>'+dor["nama_act"]+'</td></tr>');
                        }

                        if(dor["level"] == 3){
                            $('#tbl-global-sel-id').append('<tr style="background-color:#dff0d8; cursor:not-allowed;"><td style="display:none;">'+dor["level"]+'</td><td>'+dor["kode_act"]+'</td><td style="padding-left:45px;">'+dor["nama_act"]+'</td></tr>');
                        }

                        if(dor["level"] == 4){
                            parent_name = dor["nama_act"];
                            $('#tbl-global-sel-id').append('<tr style="background-color:#dff0d8; cursor:not-allowed;"><td style="display:none;">'+dor["level"]+'</td><td>'+dor["kode_act"]+'</td><td style="padding-left:65px;">'+dor["nama_act"]+'</td></tr>');
                        }

                        if(dor["level"] == 5){
                            $('#tbl-global-sel-id').append('<tr><td style="display:none;">'+dor["level"]+'</td><td>'+dor["kode_act"]+'</td><td style="padding-left:85px;">'+dor["nama_act"]+'</td><td style="display:none;">'+dor["satuan"]+'</td></tr>');
                        }

                    });
                    $('#tbl-global-sel-id').append('</tbody>');
                    $('#global-modal').modal('show');
                    tipeTable = '3';  
                }else if(tipe == '12'){
                    /* tipe 12 == tipe table = 4 */
                    $('#global-modal-label').text('List Absensi');
                    $('#tbl-global-sel-id').html('');
                    $('#tbl-global-sel-id').append('<tbody>');
                    $.each(data.data, function(i,row){
                        dor["kode_absen"]    = $.trim(row.kode_absen);
                        dor["keterangan"]    = $.trim(row.keterangan);
                        $('#tbl-global-sel-id').append('<tr><td>'+dor["kode_absen"]+'</td><td>'+dor["keterangan"]+'</td></tr>');
                    });
                    $('#tbl-global-sel-id').append('</tbody>');
                    $('#global-modal').modal('show'); 
                    tipeTable = '4';
                }else if (tipe == '13') {
                    /* tipe 13 == tipe table = 5 */
                    $('#global-modal-label').text('List SKB');
                    $('#tbl-global-sel-id').html('');
                    $('#tbl-global-sel-id').append('<tbody>');
                    $.each(data.data, function(i,row){
                        dor["no_fkb"]    = $.trim(row.no_fkb);
                        dor["tgl_fkb"]   = $.trim(row.tgl_fkb);
                        dor["keterangan"]   = $.trim(row.keterangan);
                        $('#tbl-global-sel-id').append('<tr><td>'+dor["no_fkb"]+'</td><td>'+dor["tgl_fkb"]+'</td><td>'+dor["keterangan"]+'</td></tr>');
                    });
                    $('#tbl-global-sel-id').append('</tbody>');
                    $('#global-modal').modal('show'); 
                    tipeTable = '5';
                }else if (tipe == '14') {
                    /* tipe 14 == tipe table = 6 */
                    $('#global-modal-label').text('List Barang');
                    $('#tbl-global-sel-id').html('');
                    $('#tbl-global-sel-id').append('<tbody>');
                    $.each(data.data, function(i,row){
                        dor["kode_barcode"]    = $.trim(row.kode_barcode);
                        dor["nama_barang"]   = $.trim(row.nama_barang);
                        dor["satuan"]   = $.trim(row.satuan);
                        $('#tbl-global-sel-id').append('<tr><td>'+dor["kode_barcode"]+'</td><td>'+dor["nama_barang"]+'</td><td>'+dor["satuan"]+'</td></tr>');
                    });
                    $('#tbl-global-sel-id').append('</tbody>');
                    $('#global-modal').modal('show'); 
                    tipeTable = '6';
                }else if (tipe == '15'){
                    $.each(data.data, function(i,row){
                        hkFromDB =  $.trim(row.hk_total);
                    });
                }else if (tipe == '16'){
                    $.each(data.data, function(i,row){
                        nilaiFromDB =  row.nilai_hk;
                    });
                }else if (tipe == '17'){
                    $.each(data.data, function(i,row){
                        dor["count"]    = row.count;
                        if (parseInt(dor["count"]) > 0) {
                            jAlert('Hapus detail transaksi terlebih dahulu !!!','Warning');
                            return false;
                        }else{
                            deleteTransaksi();  
                        }
                    });
                }else if (tipe == '18'){
                    site = array_data[0];
                    mandor = array_data[1];
                    date = array_data[2];
                    status = array_data[3];

                    $.each(data.data, function(i,row){
                        dor["flag"]    = row.flag;
                        dor["status_closing"]    = row.status_closing;
                        $('#flag').val(dor["flag"]);
                        $('#clossing').val(dor["status_closing"]);

                        if (parseInt(dor["flag"]) == 2) {
                            jAlert("Data tidak bisa dihapus ! (Batal simpan terlebih dahulu)",'Warning');
                            return false;
                        }else{
                            var dataToDelete = [];
                            dataToDelete.push({
                                site : site,
                                mandor : mandor,
                                date : date,
                                status : status
                            });
                            $.ajax({
                                type:'POST',
                                url:'<?php echo site_url("payroll/postProsesDeleteTransaksi"); ?>',
                                data:{"post-form": dataToDelete},
                                dataType:'application/json',
                                cache:false,
                                success:function(response) { 
                                },
                                error:function (xhr,ajaxOptions, thrownError){
                                }
                            });
                            var url = '<?php echo site_url("payroll/trans_aktivitas_harian"); ?>';
                            window.open(url,"_self");
                        }
                    });
                }else if (tipe == '19'){

                    $('#body1-mandor-sel-id').html('');
                    $.each(data.data, function(i,row){
                        dor["no_npk"]    = $.trim(row.no_npk);
                        dor["nama"]      = $.trim(row.nama);
                        dor["lokasi"]    = $.trim(row.kode_block);
                        dor["kode_activity"]    = $.trim(row.kode_activity);
                        dor["nama_pekerjaan"]   = $.trim(row.nama_pekerjaan);
                        dor["kode_absen"]  = $.trim(row.kode_absen);
                        dor["hk"]          = String($.trim(row.hk)).replace('.', ',');
                        dor["nilai_hk"]    = $.trim(row.nilai_hk);
                        dor["fisik_hasil"] = $.trim(row.fisik_hasil);
                        dor["satuan"]      = $.trim(row.satuan);
                        dor["jam_masuk"]   = $.trim(row.jam_masuk);
                        dor["jam_keluar"]  = $.trim(row.jam_keluar);
                        dor["lembur"]      = $.trim(row.lembur);
                        dor["premi"]       = $.trim(row.premi);
                        dor["pudding"]     = $.trim(row.pudding);
                        dor["no_skb"]      = $.trim(row.no_fkb);
                        dor["kode_barcode"] = $.trim(row.kode_barcode);
                        dor["fisik_barang"] = $.trim(row.fisik_barang);
                        dor["flag"] = $.trim(row.flag);
                        dor["t_makan"] = $.trim(row.t_makan);
                        dor["t_jabatan"] = $.trim(row.t_jabatan);
                        dor["t_transport"] = $.trim(row.t_transport);
                        dor["mandor_asli"] = $.trim(row.mandor_asal);
                        dor["bulan_tanam"] = $.trim(row.bulan_tanam);
                        dor["tahun_tanam"] = $.trim(row.tahun_tanam);
                        dor["tm"] = $.trim(row.tm);

                        //debugger;
                        var array_data = [dor["no_npk"],
                                    dor["nama"],
                                    dor["lokasi"],
                                    dor["kode_activity"],
                                    dor["nama_pekerjaan"],
                                    dor["kode_absen"],
                                    dor["hk"],
                                    dor["nilai_hk"],
                                    dor["fisik_hasil"],
                                    dor["satuan"],
                                    dor["jam_masuk"],
                                    dor["jam_keluar"],
                                    dor["lembur"],
                                    dor["premi"],
                                    dor["pudding"],
                                    dor["no_skb"],
                                    dor["kode_barcode"],
                                    dor["fisik_barang"],
                                    dor["t_makan"],
                                    dor["t_jabatan"],
                                    dor["mandor_asli"],
                                    dor["bulan_tanam"],
                                    dor["tahun_tanam"],
                                    dor["t_transport"],
                                    dor["tm"]];

                        append_table('2',i,array_data);
                        if (dor["flag"] == "1") {
                            is_show_sync(true,2,i);
                        }else if (dor["flag"] == "2") {
                            is_show_sync(false,2,i);
                        }
                        reloadJQuery();   
                    });
                    $('#jml').html('Jumlah Baris :'+data.data.length);
                    calculateNilaiTotal();
                }else if (tipe == '20'){
                    $('#body2-mandor-sel-id').html('');
                    $.each(data.data, function(i,row){

                        dor["no_npk"]    = $.trim(row.no_npk);
                        dor["nama"]      = $.trim(row.nama);
                        dor["kode_absen"]  = $.trim(row.kode_absen);
                        dor["jam_masuk"]   = $.trim(row.jam_masuk);
                        dor["jam_keluar"]  = $.trim(row.jam_keluar);
                        dor["lembur"]      = $.trim(row.lembur);
                        dor["flag"] = $.trim(row.flag);
                        dor["mandor_asli"] = $.trim(row.mandor_asli);
                        dor["t_transport"] = $.trim(row.t_transport);
                        var array_data = [dor["no_npk"],
                                    dor["nama"],
                                    dor["kode_absen"],
                                    dor["jam_masuk"],
                                    dor["jam_keluar"],
                                    dor["lembur"],
                                    dor["mandor_asli"],
                                    dor["t_transport"]];

                        append_table('1',i,array_data);

                        if (dor["flag"] == "1") {
                            is_show_sync(true,1,i);
                        }else if (dor["flag"] == "2") {
                            is_show_sync(false,1,i);
                        }
                        reloadJQuery();

                    });
                    $('#jml').html('Jumlah Baris :'+data.data.length);
                }else if (tipe == '21'){
                    $.each(data.data, function(i,row){
                        dor["flag"]    = row.flag;
                        dor["status_closing"]    = row.status_closing;
                        $('#flag').val(dor["flag"]);
                        $('#clossing').val(dor["status_closing"]);
                        if (parseInt(dor["flag"]) == 2) {
                            $("#blok-key").css("display","");
                            is_disable_detail(true); 
                        }else{
                            $("#blok-key").css("display","none");
                            is_disable_detail(false);
                        }

                        if (parseInt(dor["status_closing"]) == 2) {
                            $("#img-clossing").css("display","");
                        };
                    });
                }else if (tipe == '22'){
                    $.each(data.data, function(i,row){
                        hkFromDB =  $.trim(row.hk_total);
                    });
                }else if(tipe == '23'){
                    $.each(data.data, function(i,row){
                        if (row.count > 0) {
                            jAlert("Mandor sudah terpakai oleh "+row.id_posting+"! atau sudah proses gaji!!",'Warning');
                            return false;
                        }else{
                            set_mandor(array_data);
                            // var penampung = new Array();
                            // $("input:text[id^='fld-npk-row-a']").each(function(){
                            //    penampung.push($(this).val());
                            // });
                        }
                    });
                }else if(tipe == '24'){
                    $.each(data.data, function(i,row){
                        if (row.count > 0) {
                            $('#input-date').val(array_data[3]);
                            jAlert("Mandor sudah terpakai oleh "+row.id_posting+"! atau sudah proses gaji!!",'Warning');
                            $('#input-mandor-id').val('');
                            $('#input-mandor-name').val('');
                            resetDetailTransaksi();
                            return false;
                        }else{
                            var url = '<?php echo site_url("payroll/checkTglAkhirTransAktivitas"); ?>/'+id;
                            ajax_getURL('3',url,[array_data[0],array_data[1],array_data[2]]); 
                        }
                    });
                }
            }else{
                if (tipe == '1') {
                    $('#site-modal').modal('show');  
                }else if (tipe == '3') {
                    //resetDetailTransaksi();  
                }else if (tipe == '5') {
                    getKemandoranHeader();
                }else if (tipe == '6') {
                    jAlert('Site tidak memiliki mandor!','Warning');
                    return false;
                }else if (tipe == '15'){
                    hkFromDB = 0;
                }else if (tipe == '16'){
                    nilaiFromDB = 0;
                }else if (tipe == '17'){
                    deleteTransaksi();   
                }else if (tipe == '19'){
                    resetDetailTransaksi();
                }else if (tipe == '20'){
                    resetDetailTransaksi();
                }else if (tipe == '22'){
                    hkFromDB = 0;
                }else if (tipe == '23'){
                    set_mandor(array_data);
                }else if (tipe == '24'){
                    var url = '<?php echo site_url("payroll/checkTglAkhirTransAktivitas"); ?>/'+id;
                    ajax_getURL('3',url,[array_data[0],array_data[1],array_data[2]]); 
                }
            }
            if (tipe == '3') {
                resetDetailTransaksi(); 
            }else if (tipe == '15') {
                ////debugger;
                if (parseFloat(hkFromDB) == 1) {
                    index = array_data[0];
                    $('#fld-hk-row-a'+index).autoNumeric('set','0');
                    $('#fld-nilai-row-a'+index).autoNumeric('set','0');

                    jAlert('HK NPK sudah mencapai nilai!','Warning');
                    return false;
                }else{
                    var row = new Array;
                    index = array_data[0];
                    row[0] = array_data[1];
                    row[1] = array_data[2];
                    row[2] = array_data[3];
                    row[3] = array_data[4];
                    penampung = array_data[5];
                    row[4] = array_data[6];
                    row[5] = array_data[7];

                    if (status == "1") {
                        field1 = 'fld-npk-row-b';
                        field2 = 'fld-name-row-b';
                        field3 = 'mandor-asli-b';
                    }else{
                        field1 = 'fld-npk-row-a';
                        field2 = 'fld-name-row-a';
                        field3 = 'mandor-asli-a';
                    }
                    //debugger;
                    if(jQuery.inArray($.trim(row[0]), penampung )== -1){
                        if (hkFromDB > 0) {
                            //debugger;
                            var nilai  =  (1 - parseFloat(hkFromDB)).toFixed(1);
                            //var calNotCommas = String(nilai).replace('.', ',');
                            $('#fld-hk-row-a'+index).autoNumeric('set',nilai);
                        };
                        $('#global-modal').modal('hide');

                        //$('.form-submit').trigger('submit',['ucing1']);
                    }else{
                        var addValue = parseFloat(hkFromDB);
                        var hk_value = 0;
                        // $.each(penampung, function( i, l ) {
                        //     if ($.trim(row[0]) == l){
                        //         hk_value = $('#fld-hk-row-a'+i).val();
                        //         var parseToCommas = parseFloat(hk_value.replace(',', '.'));
                        //         addValue += parseToCommas;
                        //     }
                        // });

                        // if(parseFloat(addValue)<1){
                        //     var calculate = 1 -  parseFloat(addValue);
                        //     calculate = (Math.round(calculate* 100)/100).toFixed(1);
                        //     var calculatoNotCommas = String(calculate).replace('.', ',');

                        //     $('#fld-hk-row-a'+index).val(calculatoNotCommas);
                        //     $('#global-modal').modal('hide');
                        //     calculateNilaiTotal();
                        //     //$('.form-submit').trigger('submit',['ucing2']);
                        // }else{
                        //     jAlert("NO NPK ini HK nya sudah",'Warning');
                        //     return false
                        // }

                        $('#fld-hk-row-a'+index).autoNumeric('set','0');
                        $('#global-modal').modal('hide');
                    }
                    $('#'+field1+index).val($.trim(row[0]));
                    $('#'+field2+index).val($.trim(row[1]));
                    $('#'+field3+index).val($.trim(row[4]));
                    if (status == '1') {
                        $('#t_transportb'+index).val($.trim(row[5]));
                    }else if (status == "2") {
                        $('#t_transporta'+index).val($.trim(row[5]));;
                        $('#fld-tmakan-row-a'+index).val($.trim(row[2]));
                        $('#fld-tjabatan-row-a'+index).val($.trim(row[3]));
                    };
                }
            }else if (tipe == '16'){
                var row = new Array;
                index = array_data[0];
                row[0] = array_data[1];
                row[1] = array_data[2];
                row[2] = array_data[3];
                row[3] = array_data[4];
                var nilai_asli = 0;

                if (status == "1") {
                    field1 = 'fld-actName-row-b';
                    field2 = 'fld-satuan-row-b';
                    field3 = 'fld-act-row-b';
                    field4 = 'fld-nilai-row-b';
                    field5 = 'fld-hk-row-b';
                    field6 = 'fld-nilai-hidden-row-b';
                }else{
                    field1 = 'fld-actName-row-a';
                    field2 = 'fld-satuan-row-a';
                    field3 = 'fld-act-row-a';
                    field4 = 'fld-nilai-row-a';
                    field5 = 'fld-hk-row-a';
                    field6 = 'fld-nilai-hidden-row-a';
                }

                nilai_asli = nilaiFromDB;
                var hk = parseFloat($('#'+field5+index).autoNumeric('get'));
                nilaiFromDB = parseFloat(nilaiFromDB)*parseFloat(hk);

                $('#'+field3+index).val($.trim(row[1]));
                $('#'+field1+index).val($.trim(row[2]));
                $('#'+field2+index).val($.trim(row[3]));
                $('#'+field4+index).autoNumeric('set', $.trim(nilaiFromDB));
                $('#'+field6+index).val($.trim(nilai_asli));

                $('#global-modal').modal('hide');
                calculateNilaiTotal();  
            }else if (tipe == '22') {
                //debugger;
                if (parseFloat(hkFromDB) == 1) {
                    index = array_data[0];
                    $('#fld-hk-row-a'+index).autoNumeric('set','0');
                    $('#fld-nilai-row-a'+index).autoNumeric('set','0');
                    jAlert('HK NPK sudah mencapai nilai!','Warning');
                    return false;
                }else{
                    var row = new Array;
                    index = array_data[0];
                    row[0] = array_data[1];
                    penampung = array_data[2];
                    this_val = array_data[3];

                    //debugger;
                    if (status == "1") {
                        field1 = 'fld-npk-row-b';
                    }else{
                        field1 = 'fld-npk-row-a';
                    }
                    debugger;
                    if(jQuery.inArray($.trim(row[0]), penampung )== -1){
                        if (hkFromDB > 0) {
                            debugger;
                            if(parseFloat(hkFromDB)+parseFloat(this_val.replace(',', '.')) > 1){
                                jAlert('Melebihi total HK','Warning');
                                var value_minus = 0;
                                $("input[id^='fld-npk-row-a']").not('#fld-npk-row-a'+index).each(function() {
                                    if ($(this).val() == kode_npk) {
                                        value_minus += parseFloat($(this).closest('tr').find("input[id^='fld-hk-row-a']").autoNumeric('get'));
                                    }
                                });
                                var total_minus = 1 - (parseFloat(hkFromDB) + parseFloat(value_minus));
                                var nilai_hidden = $('#fld-nilai-hidden-row-a'+index).val();
                                var nilai_total = parseFloat(nilai_hidden)*parseFloat(total_minus);

                                total_minus = total_minus.toFixed(1);
                                nilai_total = nilai_total.toFixed(0);

                                $('#fld-hk-row-a'+index).autoNumeric('set',total_minus);
                                $('#fld-nilai-row-a'+index).autoNumeric('set',nilai_total);
                                calculateNilaiTotal();
                                return false;
                            }else{
                                var nilai_hidden = $('#fld-nilai-hidden-row-a'+index).val();
                                var nilai_total = parseFloat(nilai_hidden)*parseFloat(this_val.replace(',', '.'));
                                $('#fld-nilai-row-a'+index).autoNumeric('set',nilai_total);
                            }
                            // else{
                            //     debugger;
                            //     var calNotCommas = String(hkFromDB).replace('.', ',');
                            //     $('#fld-hk-row-a'+index).val(calNotCommas);
                            //     var nilai_hidden = $('#fld-nilai-hidden-row-a'+index).val();
                            //     var nilai_total = parseFloat(nilai_hidden)*parseFloat(calNotCommas.replace(',', '.'));
                            //     $('#fld-nilai-row-a'+index).autoNumeric('set',nilai_total);
                            // }
                            
                        }else{
                            var nilai_hidden = $('#fld-nilai-hidden-row-a'+index).val();
                            var nilai_total = parseFloat(nilai_hidden)*parseFloat(this_val.replace(',', '.'));
                            $('#fld-nilai-row-a'+index).autoNumeric('set',nilai_total);
                        }
                        $('#global-modal').modal('hide');
                    }else{
                        
                        var addValue = parseFloat(hkFromDB);
                        var hk_value = 0;
                        var kode_npk = $('#fld-npk-row-a'+index).val();
                        var list = new Array();

                        $("input[id^='fld-npk-row-a']").not('#fld-npk-row-a'+index).each(function() {
                            if ($(this).val() == kode_npk) {
                                addValue += parseFloat($(this).closest('tr').find("input[id^='fld-hk-row-a']").autoNumeric('get'));
                            }
                        });

                        
                        if(parseFloat(this_val.replace(',', '.'))+addValue > 1){
                            jAlert('Melebihi total HK','Warning');
                            var value_minus = 0;
                            $("input[id^='fld-npk-row-a']").not('#fld-npk-row-a'+index).each(function() {
                                if ($(this).val() == kode_npk) {
                                    value_minus += parseFloat($(this).closest('tr').find("input[id^='fld-hk-row-a']").autoNumeric('get'));
                                }
                            });
                            var total_minus = 1 - (parseFloat(hkFromDB) + parseFloat(value_minus));
                            var nilai_hidden = $('#fld-nilai-hidden-row-a'+index).val();
                            var nilai_total = parseFloat(nilai_hidden)*parseFloat(total_minus);
                            total_minus = total_minus.toFixed(1);
                            nilai_total = nilai_total.toFixed(0);

                            $('#fld-hk-row-a'+index).autoNumeric('set',total_minus);
                            $('#fld-nilai-row-a'+index).autoNumeric('set',nilai_total);
                            calculateNilaiTotal();
                            return false;
                        }else{
                            //debugger;
                            var nilai_hidden = $('#fld-nilai-hidden-row-a'+index).val();
                            var nilai_total = parseFloat(nilai_hidden)*parseFloat(this_val.replace(',', '.'));
                            $('#fld-nilai-row-a'+index).autoNumeric('set',nilai_total);
                            calculateNilaiTotal();
                            return false;
                        }
                    }
                }
            }
        }
    });  
}
</script>

<?php 
    if (isset($site_id) && isset($mandor_id)) {
        echo "<script>                           
                status = ".$header['status_gaji'].";
                var kodeDept =  ".$header['kode_dept'].";
                
                $(document ).ready(function() {
                    if (kodeDept == '1') {
                        $('#optionsRadiosInlineA').attr('checked', true);
                    }else if (kodeDept == '1') {
                        $('#optionsRadiosInlineB').attr('checked', true);
                    }else if (kodeDept == '3') {
                        $('#optionsRadiosInlineC').attr('checked', true);
                    }else if(kodeDept == '4') {
                        $('#optionsRadiosInlineD').attr('checked', true);
                    }else{
                        $('#optionsRadiosInlineE').attr('checked', true);
                    };

                    if (status == '2') {
                        $('#optionsRadiosInline1').attr('checked', true);
                    }else if(status == '1') {
                        $('#optionsRadiosInline2').attr('checked', true);
                    };
                });
                


                $(function(){
                    $('#is_edit').val('2');
                    loadInitEmployee();
                    $('#header-container').find('input, textarea, select, button').attr('disabled','disabled');
                });


            </script>";
    }else{
        echo "<script>  
            $('#header-container').find('input, textarea, select, button').removeAttr('disabled');
        </script>";
    }   
?>
<h1 class="page-header">Aktivitas Karyawan</h1>
<h5><a href="<?php echo site_url('payroll');?>">Payroll</a> / Aktivitas Karyawan</h5>
<form action="<?php echo site_url('payroll/insert_trans_harian');?>" method="POST" class="form-submit" name="" sync="sync">
<div class="panel panel-default">
    <div class="panel-heading  header-container">
        <div class="row">
            <div class="col-sm-12 col-md-12 col-lg-12 col-xs-12">
                <div class="form-inline">
                    <center>
                        <label style="font-size:24px;" class="header-label"><?php echo $judul; ?></label>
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
            <input id="tipe" name="tipe" value="one" style="display:none;"/>
            <input id="jum-row" name="jum-row" value="<?php if(isset($countDetail) && $countDetail >0) { echo $countDetail; }else { echo '1'; } ?>" style="display:none;"/>
            <input id="flag" name="flag" type="text" value="<?php if(isset($flag)){ echo $flag; }else{ echo '1';} ?>" style="display:none;"/>
            <input id="selectedRow" name="selectedRow" type="text" value="0" style="display:none;"/>
            <input id="idx" name="idx" type="text"   value="0" style="display:none;"/>
            <input id="is_edit" type="text" style="display:none;" value="1"/>
            <input id="is_bulk" name="is_bulk" type="text" style="display:none;" value="2"/>
            <input id="clossing" type="text" value="1" style="display:none;" />
            <input id="input-days" type="text" value="" style="display:none;" />
            <input id="dept" name="dept" value="0" style="display:none;">
            <input id="status" name="status" value="0" style="display:none;">

            <div id="header-container"/>
                <!--TOP  COL-->
                <div class="col-sm-12 col-md-12 col-lg-12 col-xs-12">
                    <div class="pembungkus">
                        <div class="row">
                            <div class="col-sm-12 col-md-12 col-lg-12 col-xs-12">
                                <div class="form-inline pembungkus-lokasi" style="float:left;">
                                    <label>Domisili &nbsp;&nbsp;&nbsp;&nbsp;: </label>
                                    <div class="form-group">
                                    <?php 
                                    $status_1 = '';
                                    $status_2 = 'checked';
                                    if (isset($status)){
                                        if ($status == 2) {
                                            $status_1 = 'checked';
                                            $status_2 = '';
                                        }
                                    }
                                    ?>
                                        <label class="radio-inline">
                                            <input type="radio" name="optionLokasi" id="optionLokasi1" value="1" <?php echo $status_1; ?>>HO
                                        </label>
                                        <label class="radio-inline">
                                            <input type="radio" name="optionLokasi" id="optionLokasi2" value="2" <?php echo $status_2; ?>>SITE
                                        </label>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="separator">&nbsp;</div>
                </div>
                <!--MIDDLE COL-->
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
                        <div class="col-sm-8 col-md-6 col-lg-8 col-xs-8">
                            <label>&nbsp;</label>
                            <div class="form-group">
                                <input class="form-control" readonly="readonly" id="input-site-name" value="<?php if(isset($site['nama_pt'])){ echo $site_fullname." - ".$site['nama_pt']; } ?>">
                            </div>
                        </div>
                        <?php 
                            $minDate  = date('d-m-Y', strtotime('first day of this month'));
                            $maxDate = date("d-m-Y", strtotime("+1 month", strtotime($minDate)));
                            if(isset($date)){
                                $arr = explode('-', $date);
                                $date = $arr[2].'/'.$arr[1].'/'.$arr[0];
                            }
                        ?>
                        <div class="col-sm-2 col-md-3 col-lg-2 col-xs-2">
                            <label>&nbsp;</label>
                            <div class="form-group">
                                <input id="input-date" name="input-date" class="form-control date" value="<?php if(isset($date)){ echo $date; }else{ echo date('d/m/Y'); }?>"/>
                            </div>
                        </div>
                    </div>
                    <div class="separator">&nbsp;</div>
                    <div class="row">
                        <div class="col-sm-2 col-md-3 col-lg-2 col-xs-2">
                            <div class="form-group">
                                <label>MANDOR / ATASAN.</label>
                                <div class="input-group custom-search-form">
                                    <input class="form-control" id="input-mandor-id" name="input-mandor" value="<?php if(isset($mandor_id)){ echo $mandor_id; } ?>" readonly="readonly">
                                    <span class="input-group-btn">
                                        <button id="btn-mandor" class="btn btn-default" type="button">
                                            <i class="fa fa-chevron-down"></i>
                                        </button>
                                    </span>
                                </div>
                            </div>
                        </div>
                        <div class="col-sm-8 col-md-6 col-lg-8 col-xs-8">
                            <label>&nbsp;</label>
                            <div class="form-group">
                                <input class="form-control" readonly="readonly" id="input-mandor-name" value="<?php if(isset($mandor_name['nama'])){ echo $mandor_name['nama']; } ?>">
                            </div>
                        </div>
                        <div class="col-sm-2 col-md-2 col-lg-2 col-xs-2">
                            <div class="form-group">
                                <label>&nbsp;</label>
                                <button id="input-mandor-anggota" type="button" class="btn btn-success btn-sm">Proses Anggota</button>
                            </div>
                        </div>
                    </div>
                    <div class="separator">&nbsp;</div>
                    <div class="row" style="padding-left:15px;">
                        <label class="btn btn-primary btn-sm" for="file_path">
                            <input id="file_path" name="file_path" type="file" style="display:none;">Upload File Excel
                        </label>
                        <button id="btn-fingerprint" type="button" class="btn btn-success btn-sm">Proses Absen Fingerprint</button>
                    </div>
                    <div class="separator">&nbsp;</div>
                    <div class="separator">&nbsp;</div>
                    <div class="row">
                        <div class="col-sm-4 col-md-4 col-lg-4 col-xs-4">
                            <div class="panel panel-default">
                                <div class="panel-heading">
                                    Status Aktivitas
                                </div>
                                <div class="panel-body">
                                    <div class="form-group">
                                        <label class="radio-inline">
                                            <input type="radio" name="optionsRadioStatus" id="optionsRadiosInline1" value="2">YA
                                        </label>
                                        <label class="radio-inline">
                                            <input type="radio" name="optionsRadioStatus" id="optionsRadiosInline2" value="1">TIDAK
                                        </label>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-sm-8 col-md-8 col-lg-8 col-xs-8">
                            <div class="panel panel-default">
                                <div class="panel-heading">
                                    Lokasi
                                </div>
                                <div class="panel-body">
                                    <div class="form-group">
                                        <label class="radio-inline">
                                            <input type="radio" name="optionsRadioDept" id="optionsRadiosInlineA" value="1">Tanaman
                                        </label>
                                        <label class="radio-inline">
                                            <input type="radio" name="optionsRadioDept" id="optionsRadiosInlineB" value="2">Teknik
                                        </label>
                                        <label class="radio-inline">
                                            <input type="radio" name="optionsRadioDept" id="optionsRadiosInlineC" value="3">Umum
                                        </label>
                                        <label class="radio-inline">
                                            <input type="radio" name="optionsRadioDept" id="optionsRadiosInlineD" value="4">Pabrik
                                        </label>
                                        <label class="radio-inline">
                                            <input type="radio" name="optionsRadioDept" id="optionsRadiosInlineE" value="5">CSR
                                        </label>
                                        <label class="radio-inline">
                                            <input type="radio" name="optionsRadioDept" id="optionsRadiosInlineF" value="6">GIS
                                        </label>
                                        <label class="radio-inline">
                                            <input type="radio" name="optionsRadioDept" id="optionsRadiosInlineG" value="7">SPI
                                        </label>
                                        <input type="text" id="jenisDept" name="jenisDept" value="1" style="display:none";/>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="separator">&nbsp;</div>    
                </div>
            </div>
            <div class="col-sm-12 col-md-12 col-lg-12 col-xs-12">
                <div id="table-temp1">
                    <table id="table-fixed" class="table table-striped table-bordered table-hover" style="margin-bottom:-5px;">
                        <thead class="header">
                            <tr>
                                <th>
                                    <input type="checkbox" id="check-all-a"/>
                                </th>
                                <th></th>
                                <th class="normal-field">NPK</th>
                                <th>Nama</th>
                                <th class="normal-field" style="width:100px !important;">Lokasi</th>
                                <th class="normal-field">Aktivitas</th>
                                <th>Keterangan</th>
                                <th class="normal-field">Kd.&nbsp;Absen</th>
                                <th>HK</th>
                                <th>Nilai</th>
                                <th>Fisik</th>
                                <th class="normal-field">Satuan</th>
                                <th>Masuk</th>
                                <th>Pulang</th>
                                <th>Lembur</th>
                                <th>Premi</th>
                                <th>Pudding</th>
                                <th>T. Jabatan</th>
                                <th>No. SKB / Keterangan</th>
                                <th>Kd. Barang</th>
                                <th>Fisik</th>
                                <th style="display:none;">hid1</th>
                                <th style="display:none;">hid2</th>
                            </tr>
                        </thead>
                        <tbody id="body1-mandor-sel-id">
                            <?php for($i=1 ; $i <= 1; $i++) { ?>
                            <tr id="row-index" index="0">
                                <td> 
                                    <input type="checkbox" id="check-box-a0"/>
                                </td>
                                <td> 
                                    <button id="btn-sync-a0" type="button" class="btn btn-sync btn-sm">
                                        <p id="sync-a0" class="fa  fa-rotate-right" style="margin:0 0 0px;"></p>
                                        <p id="de-sync-a0" class="fa  fa-refresh" style="margin:0 0 0px;display:none;" ></p>
                                    </button>
                                </td>
                                <td class="normal-field">
                                    <input id="fld-npk-row-a0" name="fld_npk_row_a[]" class="form-control field-container id" readonly="readonly">
                                    <input id="input-last-id-a0" name="last_a[]" class="form-control" style="display:none;">
                                    <input id="mandor-asli-a0" name="mandor_asli_a[]" class="form-control" style="display:none;">
                                </td>
                                <td>
                                    <input id='fld-name-row-a0' name="fld_name_row_a[]" readonly="readonly" class="label-container name">
                                </td>
                                <td>
                                    <input id="fld-block-row-a0" name="fld_block_row_a[]" class="form-control field-container lokasi" readonly="readonly">
                                </td>
                                <td>
                                    <input id="fld-act-row-a0" name="fld_act_row_a[]" class="form-control field-container aktivitas" readonly="readonly">
                                </td>
                                <td>
                                    <input id='fld-actName-row-a0' name="fld_actName_row_a[]" readonly="readonly" class="label-container name">
                                </td>
                                <td>
                                    <input id="fld-absen-row-a0" name="fld_absen_row_a[]" class="form-control field-container absen" readonly="readonly" value="K">
                                </td>
                                <td>
                                    <input id="fld-hk-row-a0" name="fld_hk_row_a[]" class="form-control number-container hk" value="1">
                                </td>
                                <td>
                                    <input id="fld-nilai-hidden-row-a0" style="display:none;" value="0">
                                    <input id="nilai_akt0" style="display:none;" value="0">
                                    <input id='fld-nilai-row-a0' name="fld_nilai_row_a[]" readonly="readonly" class="label-container number-container nilai" value="0">

                                </td>
                                <td>
                                    <input id="fld-fisik1-row-a0" name="fld_fisik1_row_a[]" class="form-control number-container fisik" value="0">
                                </td>
                                <td class="normal-field">
                                    <input id='fld-satuan-row-a0' name="fld_satuan_row_a[]" readonly="readonly" class="label-container field-container satuan">
                                </td>
                                <td>
                                    <input id="fld-datang-row-a0" name="fld_datang_row_a[]" class="form-control field-container time" value="7:00">
                                </td>
                                <td>
                                    <input id="fld-pulang-row-a0" name="fld_pulang_row_a[]" class="form-control field-container time" value="16:00">
                                </td>
                                <td>
                                    <input id="fld-lembur-row-a0" name="fld_lembur_row_a[]" class="form-control number-container lem-prem-pud" value="0">
                                </td>
                                <td>
                                    <input id="fld-premi-row-a0" name="fld_premi_row_a[]" class="form-control number-container lem-prem-pud" value="0">
                                </td>
                                <td>
                                    <input id="fld-pudding-row-a0" name="fld_pudding_row_a[]" class="form-control number-container lem-prem-pud" value="0">
                                </td>
                                <td>
                                    <input id="'fld-tjabatan-row-a" name="t_jabatan_a[]" class="form-control number-container lem-prem-pud" value="0">
                                </td>
                                <td>
                                    <input id="fld-skb-row-a0" name="fld_skb_row_a[]" class="form-control field-container id2" readonly="readonly">
                                </td>
                                <td>
                                    <input id="fld-barang-row-a0" name="fld_barang_row_a[]" class="form-control field-container barang" readonly="readonly">
                                </td>
                                <td>
                                    <input id="fld-fisik2-row-a0" name="fld_fisik2_row_a[]" class="form-control number-container fisik" value="0">
                                </td>
                                <td style="display:none;"> 
                                    <input id="fld-tmakan-row-a" name="t_makan_a[]" value="0">
                                    <input id="bulan_tanam0" name="bulan_tanam[]" value="0">
                                    <input id="tahun_tanam0" name="tahun_tanam[]" value="0">
                                    <input id="tm0" name="tm[]" value="0">
                                </td>
                                <td style="display:none;">
                                    
                                    <input id="t_transporta" name="t_transporta[]" value="0">
                                </td>   
                            </tr>
                            <?php } ?>
                        </tbody>    
                    </table>
                </div>
                <div id="table-temp2">
                    <table id="table-fixed2" class="table table-striped table-bordered table-hover" style="margin-bottom:-5px;">
                        <thead class="header">
                            <tr>
                                <th>
                                    <input type="checkbox" id="check-all-b"/>
                                </th>
                                <th></th>
                                <th class="normal-field">NPK</th>
                                <th>Nama</th>
                                <th class="normal-field">Kd.&nbsp;Absen</th>
                                <th>Masuk</th>
                                <th>Pulang</th>
                                <th>Lembur / Premi</th>
                            </tr>
                        </thead>
                        <tbody id="body2-mandor-sel-id">
                            <?php for($i=1 ; $i <= 1; $i++) { ?>
                            <tr id="row-index" index="0">
                                <td> 
                                    <input type="checkbox" id="check-box-b0"/>
                                </td>
                                <td> 
                                    <button id="btn-sync-b0" type="button" class="btn btn-sync btn-sm">
                                        <p id="sync-b0" class="fa  fa-rotate-right" style="margin:0 0 0px;"></p>
                                        <p id="de-sync-b0" class="fa  fa-refresh" style="margin:0 0 0px;display:none;" ></p>
                                    </button>
                                </td>
                                <td class="normal-field">
                                    <input id="fld-npk-row-b0" name="fld_npk_row_b[]" class="form-control field-container id" readonly="readonly">
                                    <input id="input-last-id-b0" name="last_b[]" class="form-control" style="display:none;">
                                    <input id="mandor-asli-b0" name="mandor_asli_b[]" class="form-control" style="display:none;">
                                </td>
                                <td>
                                    <input id='fld-name-row-b0' name="fld_name_row_b[]" readonly="readonly" class="label-container name">
                                </td>
                                <td> 
                                    <input id="fld-absen-row-b0" name="fld_absen_row_b[]" class="form-control field-container absen" readonly="readonly" value="K">
                                </td>
                                <td>
                                    <input id="fld-datang-row-b0" name="fld_datang_row_b[]" class="form-control field-container time" value="7:00">
                                </td>
                                <td>
                                    <input id="fld-pulang-row-b0" name="fld_pulang_row_b[]" class="form-control field-container time" value="16:00">
                                </td>
                                <td>
                                    <input id="fld-lembur-premi-row-b0" name="fld_lembur_row_b[]" class="form-control number-container lem-prem-pud" value="0">
                                    <input id="t_transportb" name="t_transportb[]" value="0" style="display:none;">
                                </td>
                            </tr>
                            <?php } ?>
                        </tbody>    
                    </table>
                </div>
            </div>
            <div class="col-sm-12 col-md-12 col-lg-12 col-xs-12">
                <div class="row">
                    <div class="col-sm-4 col-md-4 col-lg-4 col-xs-4">
                        <p id="jml">Jumlah Baris :1</p>
                    </div>
                    <div id="hid-1" class="col-sm-2 col-md-2 col-lg-2 col-xs-2">
                        <p>TOTAL :</p>
                    </div>
                    <div id="hid-2"  class="col-sm-6 col-md-6 col-lg-6 col-xs-6">
                        <input id="input-total" name="input-total" class="form-control" readonly="readonly"  style="background-color:yellow !important;font-size:24px; text-align:right;" value="0">
                    </div>
                </div>
                <div class="separator">&nbsp;</div>  
                <div class="separator">&nbsp;</div>  
            </div>
            <div class="col-sm-6 col-md-5 col-lg-6 col-xs-6">
                <button id="btn-add-row" type="button" class="btn btn-primary btn-sm">
                    <p class="fa fa-plus" style="margin:0 0 0px;"></p>
                </button>
                <button id="cetak-action" type="button" class="btn btn-primary btn-sm" data-toggle="tooltip" data-placement="top" title="Cetak ke Layar Data Transaksi Aktivitas">
                    <p class="fa fa-file-text" style="margin:0 0 0px;"></p>
                </button>
                <button id="btn-new" type="button" class="btn btn-primary btn-sm">
                    <p class="fa fa-pencil" style="margin:0 0 0px;"></p>
                </button>
                <button id="btn-delete" type="button" class="btn btn-danger btn-sm">
                    <p class="fa fa-trash-o" style="margin:0 0 0px;"></p>
                </button>
                <button id="btn-simpan" type="button" class="btn btn-primary btn-sm">
                    <p class="fa fa-save" style="margin:0 0 0px;"></p>
                </button>
            </div>
            <div class="col-sm-6 col-md-7 col-lg-6 col-xs-6">
                <button id="btn-hapus-detail" type="button" class="btn btn-danger btn-sm" style="background-color:#dd4b39;">Hapus Detail </button>
                <button id="btn-hapus-detail-all" type="button" class="btn btn-danger btn-sm" style="background-color:#cb2027;">Hapus Detail Keseluruhan </button>
                <button id="btn-batal" type="button" class="btn btn-warning btn-sm" style="background-color:#C26304;">Batal Simpan</button>
            </div>
        
    </div>
</div>
</form> 

<!-- -->
 <div class="modal fade" id="date-modal" tabindex="-1" role="dialog" aria-labelledby="date-modal-label" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
                <h4 class="modal-title" id="date-modal-label">Cari Data :</h4>
            </div>
            <div class="modal-body">
                <div class="form-group input-group">
                    <input id="txt-cari" type="text" class="form-control">
                    <span class="input-group-btn">
                        <button class="btn btn-default" type="button"><i class="fa fa-search"></i>
                        </button>
                    </span>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-default" data-dismiss="modal">Batal</button>
                <button id="btn-cari-tbl" type="button" class="btn btn-primary">Cari</button>
            </div>
        </div>
        <!-- /.modal-content -->
    </div>
    <!-- /.modal-dialog -->
</div>

<div class="modal fade" id="site-modal" tabindex="-1" role="dialog" aria-labelledby="site-modal-label" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
                <h4 class="modal-title" id="site-modal-label">List PT / SITE</h4>
                <div>&nbsp;</div>
                <div class="input-group custom-search-form">                   
                    <input type="text" class="form-control" placeholder="Search..." name="filterModal" id="searchModal1" title="tbl-sel-id-mandor">
                    <span class="input-group-btn">
                    <button class="btn btn-default" type="submit" id='search_modal' title='tbl-sel-id#searchModal1'>
                        <i class="fa fa-search"></i>
                    </button>                            
                    </span>
                </div>
            </div>
            <div id="modal-container">
                <div class="modal-body" style="max-height:420px; overflow-y:auto; cursor:pointer;">
                    <table  class="table table-hover" id="tbl-sel-id">
                        <tbody>
                            <?php 
                            foreach($site as $st){
                                if ($st->option_level == 0 || $st->option_level == 1 || $st->option_level == 2){
                                    echo '<tr style="background-color:#dff0d8; cursor:not-allowed;">';
                                }else{
                                    echo '<tr id="'.$st->kode_pt.'" attrname="'.$st->nama_pt.'" multiplier="'.$st->multiplier.'">';
                                }
                                
                                if ($st->option_level == 0) {
                                    echo "<td>".$st->kode_pt." <td>".$st->nama_pt."</td><td>&nbsp;</td>";
                                }

                                if($st->option_level == 1){
                                    echo "<td>".$st->kode_pt."<td style='padding-left:45px;'>".$st->nama_pt."</td><td>&nbsp;</td>";
                                        
                                }
                                if($st->option_level == 2){
                                    echo "<td>".$st->kode_pt."<td style='padding-left:65px;'>".$st->nama_pt."</td><td>&nbsp;</td>";
                                }

                                if($st->option_level == 3){
                                    echo "<td>".$st->kode_pt."<td style='padding-left:85px;'>".$st->nama_pt."</td><td>&nbsp;</td>";
                                }
                                echo '</tr>';           
                            }?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        <!-- /.modal-content -->
    </div>
    <!-- /.modal-dialog -->
</div>

<div class="modal fade" id="global-modal" tabindex="-1" role="dialog" aria-labelledby="global-modal-label" aria-hidden="true">
    <div class="modal-dialog">
        <div id="global-modal-content" class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
                <h4 class="modal-title" id="global-modal-label">Mandor / KEL.</h4>
                <div>&nbsp;</div>
                <div class="input-group custom-search-form">                   
                    <input type="text" class="form-control" placeholder="Search..." name="filterModal" id="searchModal2" title="tbl-sel-id-mandor">
                    <span class="input-group-btn">
                    <button class="btn btn-default" type="submit" id='search_modal' title='tbl-global-sel-id#searchModal2'>
                        <i class="fa fa-search"></i>
                    </button>                            
                    </span>
                </div>
            </div>
            <div id="modal-container">
                <div class="modal-body" style="max-height:420px; overflow-y:auto; cursor:pointer;">
                    <table  class="table table-hover" id="tbl-global-sel-id">
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- /.modal -->