
$(document).ready(function() {

     
    if($("#statusaktifitas").val()=='1'){
        $(".hideshow").hide();
    }

    $(".dataTables_scrollHeadInner").css("padding-left","0");
	//modal pt/site
	$( "#input-site-id,#btn-site" ).click(function() {  
        showAllrow("tbl-sel-id");
        $('#site-modal').modal('show');            
    });

    $('#tbl-sel-id-site tr').click(function (event) {
    	var id = $(this).attr('id');
        var name = $(this).attr('attrname');
        if (typeof id !== "undefined") {
            $('#input-site-id').val($.trim(id));
            $('#input-site-name').val($.trim(name));
            $('#site-modal').modal('hide');
            $('#input-npk-id').val("");
            $('#input-npk-name').val("");
            $('#input-npk-idkar0').val("");
            $('#input-npk-namakar0').val("");
        }
     });

    //modal mandor
    $( "#input-npk-id,#btn-npk" ).click(function() {
        showAllrow("tbl-sel-id-mandor");
        $(".backdrop").css("display","block");
        $(".modals").css("display","block");
        var site_id = $('#input-site-id').val();
        var lokasi = $('input[id^="lokasi"]:checked').val();
        if (typeof site_id === "undefined" || site_id.length == 0) {
            alert('site kosong!');
            $(".backdrop").css("display","none");
            $(".modals").css("display","none");
            return false;
        }
        var url = $("#urlMandor").val();
        if(lokasi == '1'){
            var param = "lokasi="+lokasi
        }else{
           var param = "kode_pt="+site_id+"&lokasi="+lokasi  
        }
        
        $.ajax({ // ajax call starts
            url: url, // JQuery loads serverside.php
            dataType: 'json', // Choosing a JSON datatype
            data: param,
            type:'POST',
            success: function(data) // Variable data contains the data we get from serverside
            { 
                var dor     =   new Array;
                var n = data.data.length;
                if (n != 0) {
                    $('#tbl-sel-id-mandor').html('');
                    $('#tbl-sel-id-mandor').append('<tbody>');
                    var html = "";
                    $.each(data.data, function(i,row){
                        $('#tbl-sel-id-mandor').append('<tr><td>'+$.trim(row.no_npk)+'</td><td>'+$.trim(row.nama)+'</td></tr>');
                    });
                    $('#tbl-sel-id-mandor').append(html);
                    $('#tbl-sel-id-mandor').append('</tbody>');
                    $('#mandor-modal').modal('show');
                     $(".backdrop").css("display","none");
                     $(".modals").css("display","none");
                }else{
                    alert('mandor Masih Kosong!');
                }
            }
        }); 
        
         
    });

    //modal karyawan
    $(document).on('click', 'input[id^="input-npk-idkar"],button[id^="btn-npk-idkar"]' ,function() {

        var site = $("#input-site-id").val();
        var mandor = $("#input-npk-id").val();
        var lokasi = $('input[id^="lokasi"]:checked').val();
        showAllrow("tbl-sel-id-mandor");
        $(".backdrop").css("display","block");
        $(".modals").css("display","block");

        if (site =='' || mandor == '') {
            alert('site atau mandor kosong!');
            $(".backdrop").css("display","none");
            $(".modals").css("display","none");
            return false;
        }
        var status_gaji = $("#statusaktifitas").val();
        var url = $("#urlAnggota").val();

        if(lokasi == '1'){
            var param = "status_gaji="+status_gaji+"&lokasi="+lokasi;
        }else{
           var param = "kode_pt="+site+"&status_gaji="+status_gaji+"&lokasi="+lokasi;
        }
        $("#temp-id-kar").val($(this).closest("tr").attr('id'));
        $.ajax({ // ajax call starts
            url: url, // JQuery loads serverside.php
            dataType: 'json', // Choosing a JSON datatype
            data: param,
            type:'POST',
            success: function(data) // Variable data contains the data we get from serverside
            { 
                var dor     =   new Array;
                var n = data.data.length;
                if (n != 0) {
                    $('#tbl-sel-id-anggota').html('');
                    $('#tbl-sel-id-anggota').append('<tbody>');
                    var html = "";
                    $.each(data.data, function(i,row){
                        $('#tbl-sel-id-anggota').append('<tr><td>'+$.trim(row.no_npk)+'</td><td>'+$.trim(row.nama)+'</td></tr>');
                    });
                    $('#tbl-sel-id-anggota').append(html);
                    $('#tbl-sel-id-anggota').append('</tbody>');
                    $('#anggota-modal').modal('show');
                     $(".backdrop").css("display","none");
                     $(".modals").css("display","none");
                }else{
                    alert('Anggota Masih Kosong!');
                }
            }
        }); 
        	
    });
    $(document).on('click', '#tbl-sel-id-mandor tr' ,function() {   
   
    	 var row = $(this).find('td').map(function() {
           return $(this).text();
        }).get();
        $('#input-npk-id').val($.trim(row[0]));
        $('#input-npk-name').val($.trim(row[1]));
        $('#mandor-modal').modal('hide');       
       
     });

    $(document).on('click', '#tbl-sel-id-anggota tr' ,function() {   
        var row = $(this).find('td').map(function() {
               return $(this).text();
            }).get();

        var id = $.trim(row[0]);
        var name = $.trim(row[1]);
       
        if (typeof id !== "undefined") {
            
            

            var result = $('#temp-id-kar').val();

            var penampung = new Array();
            $("input:text[id^='input-npk-idkar']").each(function(){
               penampung.push($(this).val());
            });

            if(jQuery.inArray(id, penampung )== -1){
                $('#input-npk-idkar'+result).val(id);
                $('#input-npk-namakar'+result).val(name);
                $('#mandor-modal').modal('hide'); 
                $('#temp-id-kar').val('');
                is_show_sync(true,2,result);
            }else{
                alert('NPK sudah ada!');
            }
        };     
       $('#anggota-modal').modal('hide');
     });

    //modal aktifitas
    $(document).on('click', 'input[id^="input-akt-id"],button[id^="btn-akt"]' ,function() {
         showAllrow("tbl-akt-id");
            $('#temp-id-akt').val($(this).attr('id'));
            var urlAktivitas = $("#urlAktivitas").val();
            var site_id = $('#input-site-id').val();

            var rad = $('#lokasi').val();
            $.ajax({ // ajax call starts
                url: urlAktivitas+'/'+site_id+'/'+rad, // JQuery loads serverside.php
                dataType: 'json', // Choosing a JSON datatype
                data: null,
                success: function(data) // Variable data contains the data we get from serverside
                { 
                    var dor     =   new Array;
                    var n = data.data.length;
                    if (n != 0) {
                        $('#row-akt-id').html('');
                        $.each(data.data, function(i,row){
                            dor["KODE_ACTIVITY"]    = $.trim(row.KODE_ACTIVITY);
                            dor["NAMA_ACTIVITY"]    = $.trim(row.NAMA_ACTIVITY);
                            dor["LEVEL"]            = $.trim(row.LEVEL);
                            dor["NAMA_AKUMULASI"]   = $.trim(row.NAMA_AKUMULASI);

                            if(dor["LEVEL"] == 2){
                                $('#row-akt-id').append('<tr style="background-color:#dff0d8; cursor:not-allowed;"><td>'+dor["KODE_ACTIVITY"]+'</td><td>'+dor["NAMA_ACTIVITY"]+'</td></tr>');
                            }

                            if(dor["LEVEL"] == 3){
                                $('#row-akt-id').append('<tr style="background-color:#dff0d8; cursor:not-allowed;"><td>'+dor["KODE_ACTIVITY"]+'</td><td style="padding-left:45px;">'+dor["NAMA_ACTIVITY"]+'</td></tr>');
                            }

                            if(dor["LEVEL"] == 4){
                                $('#row-akt-id').append('<tr style="background-color:#dff0d8; cursor:not-allowed;"><td>'+dor["KODE_ACTIVITY"]+'</td><td style="padding-left:65px;">'+dor["NAMA_ACTIVITY"]+'</td></tr>');
                            }

                            if(dor["LEVEL"] == 5){
                                $('#row-akt-id').append('<tr id="'+dor["KODE_ACTIVITY"]+'" akumulasi="'+dor["NAMA_AKUMULASI"]+'" attrname="'+dor["NAMA_ACTIVITY"]+'"><td>'+dor["KODE_ACTIVITY"]+'</td><td style="padding-left:85px;">'+dor["NAMA_ACTIVITY"]+'</td></tr>');
                            }

                        });
                        $('#akt-modal').modal('show'); 
                    }
                }
            });   
       

    });
    $(document).on('click', '#tbl-akt-id tr' ,function() {
       	var id = $(this).attr('id');
        var name = $(this).attr('attrname');
        var akumulasi = $(this).attr('akumulasi');
        if (typeof id !== "undefined") {
            $('#input-akt-id').val($.trim(id));
            $('#input-akt-name').val($.trim(akumulasi)+"-"+$.trim(name));
            $('#akt-modal').modal('hide');
        }
     });

    // tombol tambah baris
     $( "#btn-add-row" ).click(function() {

            len = $('#fixed-table tr:last').attr('id');           

            if (typeof len == 'undefined'){
               var i = 0;     
               var baris= 0;
            }else{
               var i = parseInt(len) + 1;    
               var baris = $('input[id^="input-npk-idkar"]').length; 
            }
            var input_id = "input-npk-idkar"+i;
            var input_name = "input-npk-namakar"+i;
            var input_chbox = "chk-box"+i;
      

             $('#tbl-input-row').append('<tr id="'+i+'">'
                                            +'<td align="center" valign="center" style="width:30px;">'
                                                +'<input type="checkbox" id="'+input_chbox+'" class="detail"/>'
                                            +'</td>'
                                            +'<td> '
                                                +'<button id="btn-sync-a'+i+'" type="button" class="btn btn-sync btn-sm detail" value='+i+'>'
                                                    +'<p id="sync-a'+i+'" class="fa  fa-rotate-right" style="margin:0 0 0px;"></p>'
                                                    +'<p id="de-sync-a'+i+'" class="fa  fa-refresh" style="margin:0 0 0px;display:none;" ></p>'
                                                +'</button>'
                                            +'</td>'
                                            +'<td>'
                                                 +'<div class="input-group custom-search-form">'
                                                     +'<input id="'+input_id+'" name="kode_npk[]" class="form-control detail" readonly="readonly"  style="width:150px; cursor:pointer !important; background-color:white !important;">'
                                                     +'<input type="hidden" class="form-control detail" id="hid-npk-idkar'+i+'" readonly="readonly"  style="width:200px;   background-color:white !important;" name="hid_kode_npk[]">'
                                     
                                                   +'<span class="input-group-btn heading">'
                                                        +'<button id="btn-npk-idkar'+i+'" class="btn btn-default detail" type="button" >'
                                                            +'<i class="fa fa-chevron-down"></i>'
                                                        +'</button>'
                                                    +'</span>'
                                                +'</div>'
                                            +'</td>'
                                            +'<td>'
                                                +'<input id="'+input_name+'" name="nama_karyawan[]" class="form-control" readonly="readonly">'
                                            +'</td>'
                                        +'</tr> ');
            var jum = parseInt(baris)+1;
            $('#jml').html('Jumlah Baris :'+jum);

         $('.dataTables_scrollBody').scrollTop(99999999);
    });   



   

     function allDisabled(){
        $('#keterangan').attr('disabled','disabled');
        $('#optionsRadiosInline1').attr('disabled','disabled');
        $('#optionsRadiosInline2').attr('disabled','disabled');
        $('#optionsRadiosInline3').attr('disabled','disabled');
        $('#optionsRadiosInline4').attr('disabled','disabled');
        $('#optionsRadiosInline5').attr('disabled','disabled');
        $('#optionsRadiosInline6').attr('disabled','disabled');
        $('#optionsRadiosInline7').attr('disabled','disabled');
        $('#blok_id').attr('disabled','disabled');
        $('#input-site-id').attr('disabled','disabled');
        $('#input-npk-id').attr('disabled','disabled');
        $('#input-akt-id').attr('disabled','disabled');
        $('#statusaktifitas1').attr('disabled','disabled');
        $('#statusaktifitas2').attr('disabled','disabled');
     }

     function allEnabled(){
        $('#keterangan').removeAttr('disabled');
        $('#optionsRadiosInline1').removeAttr('disabled');
        $('#optionsRadiosInline2').removeAttr('disabled');
        $('#optionsRadiosInline3').removeAttr('disabled');
        $('#optionsRadiosInline4').removeAttr('disabled');
        $('#optionsRadiosInline5').removeAttr('disabled');
        $('#optionsRadiosInline6').removeAttr('disabled');
        $('#optionsRadiosInline7').removeAttr('disabled');
        $('#blok_id').removeAttr('disabled');
         $('#input-site-id').removeAttr('disabled');
        $('#input-npk-id').removeAttr('disabled');;
        $('#input-akt-id').removeAttr('disabled');
        $('#statusaktifitas1').removeAttr('disabled');
        $('#statusaktifitas2').removeAttr('disabled');
     }



    $('#cetak-action').click(function() {
        if($("p[id^='sync-a']").is(':visible'))
        {
            alert('Simpan mandor dan detail terlebih dahulu...!');
            return false;
    
        }else{
            var site_id = $('#input-site-id').val();
            var status_gaji = $('#statusaktifitas').val();
            var mandor = $('#input-npk-id').val();
            var url =$("#urlCetak").val();
            var dept_id = $('input:radio[name=optionsRadiosInline]:checked').val();
            var url = url+'/'+site_id+'/'+mandor+'/'+status_gaji;
            window.open(url);
        }
    });

});

// Kerani panen: dipilih dari master biodata
$(document).ready(function() {
    if (!$('#input-kerani-id').length) { return; }
    var MAKS = 50, timer = null, urut = 0, siteKerani = $('#input-site-id').val();

    function cariKerani() {
        var no = ++urut;
        $('#kerani-info').text('Mencari...');
        $.ajax({
            url: $('#urlKerani').val(), type: 'POST', dataType: 'json',
            data: { kode_pt: $('#input-site-id').val(), q: $('#kerani-search').val() },
            success: function(out) {
                if (no !== urut) { return; }
                var body = $('#kerani-body').empty();
                $.each(out.data, function(i, row) {
                    $('<tr>').attr({ 'data-npk': row.no_npk, 'data-nama': row.nama })
                        .append($('<td>').text(row.no_npk), $('<td>').text(row.nama), $('<td>').text(row.kode_pt))
                        .appendTo(body);
                });
                $('#kerani-info').text(out.data.length === 0 ? 'Data tidak ditemukan.'
                    : (out.data.length >= MAKS ? 'Menampilkan ' + MAKS + ' data pertama, ketik NPK atau nama untuk mempersempit.' : ''));
            },
            error: function() {
                if (no === urut) { $('#kerani-body').empty(); $('#kerani-info').text('Gagal mengambil data, coba lagi.'); }
            }
        });
    }
    function kosongkan() { $('#input-kerani-id, #input-kerani-name').val(''); }

    $('#kerani-modal').appendTo('body').on('shown.bs.modal', function() { $('#kerani-search').focus(); });
    $('#input-kerani-id, #btn-kerani').click(function() {
        if ($.trim($('#input-site-id').val()) === '') { jAlert('PT / SITE belum diisi!', 'Warning'); return; }
        $('#kerani-search').val('');
        $('#kerani-body').empty();
        $('#kerani-modal').modal('show');
        cariKerani();
    });
    $('#kerani-search').on('input', function() { clearTimeout(timer); timer = setTimeout(cariKerani, 300); });
    $('#kerani-body').on('click', 'tr', function() {
        $('#input-kerani-id').val($(this).attr('data-npk'));
        $('#input-kerani-name').val($(this).attr('data-nama'));
        $('#kerani-modal').modal('hide');
    });
    $('#btn-kerani-clear').click(kosongkan);

    // PT diganti: kerani lama tidak berlaku lagi
    $(document).on('click', '#global-sel-id tr', function() {
        setTimeout(function() {
            var site = $('#input-site-id').val();
            if (site !== siteKerani) { siteKerani = site; kosongkan(); }
        }, 0);
    });
});
