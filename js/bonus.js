
$(document).ready(function() {
    loadDelimiter();
    loadDate();
    cek_status();

    $(document).on('change',"input[id^='status']" ,function() {
        cek_status();
    });

    $(document).on('change',"input[id^='input-pengali']" ,function() {
  
       var index = $(this).closest("tr").attr('id');
       var gapok = $("#input-gapok"+index).val();
       var t_makan = $("#input-t-makan"+index).val();
       var t_jabatan = $("#input-t-jabatan"+index).val();
       var p_lain2 = $("#input-pend-lain"+index).val();
       gapok =parseFloat(gapok.replace(/\./g, ''));
       t_makan =parseFloat(t_makan.replace(/\./g, ''));
       t_jabatan =parseFloat(t_jabatan.replace(/\./g, ''));
       p_lain2 =parseFloat(p_lain2.replace(/\./g, ''));
       var subtotal = (gapok+t_makan+t_jabatan) * $(this).val();
       var total = parseFloat(subtotal+p_lain2);
       var subtotal = $("#input-nilai"+index).val(number_format(subtotal,0,',','.'));
       var total = $("#input-ttl-nilai"+index).val(number_format(total,0,',','.'));

    });

    $("#set_pengali").click(function() {
        var pengali = $("#pengali").val();
        $("input[id^='input-pengali']").each(function(){
            var index = $(this).closest("tr").attr('id');
            var gapok = $("#input-gapok"+index).val();
            var t_makan = $("#input-t-makan"+index).val();
            var t_jabatan = $("#input-t-jabatan"+index).val();
            gapok =parseFloat(gapok.replace(/\./g, ''));
            t_makan =parseFloat(t_makan.replace(/\./g, ''));
            t_jabatan =parseFloat(t_jabatan.replace(/\./g, ''));
            var subtotal = parseFloat(gapok+t_makan+t_jabatan) * pengali ;
            $("#input-nilai"+index).val(number_format(subtotal,0,',','.'));
            $("#input-pengali"+index).val(pengali);
        });
    });

    $("#btn-proses-id").click(function() {

        var site_id = $('#input-site-id').val();
        var tgl_bonus = $('#input-tanggal-thr-bns').val();
        var url = $("#urlGen").val();

       
        var no_akhir = 0;
        if (typeof site_id === "undefined" || site_id.length == 0) {
            alert('Site masih kosong!');
            return false;
        }

        var len = $('#tbl-input-row').length;
        var sat = $('#tbl-input-row tr:first').find('td:nth-child(4)').find('input:text').val();
  
        if (len >= 1  && sat != "" && typeof sat != 'undefined') {
            alert("Hapus detail terlebih dahulu");
            return false;
        } else if(tgl_bonus == '') {
            jAlert('Tanggal THR/Bonus KOSONG!','Warning');
            return false;
        } else { 
            $.ajax({ // ajax call starts
                url: url+'/'+site_id, // JQuery loads serverside.php
                dataType: 'json', // Choosing a JSON datatype
                data: null,
                success: function(data) // Variable data contains the data we get from serverside
                { 

                    var dor     =   new Array;
                    var n = data.data.length;
                    var zero = new Padder(4);
                    if (n != 0) {
                        $.each(data.data, function(i,row){
                            no_akhir = parseInt(row.no_akhir)+1;
                        });
                    }else{
                        no_akhir = 1;
                    }

                    var zero2 = new Padder(2);
                    var user_id = zero2.pad($('#input-user-id').val());

                    var lokasi = $('input[id^="lokasi"]:checked').val();
                    var full_kode = $('#input-year-id').val()+'/'+$('#input-month-id').val()+'/TRX/'+site_id+'-'+zero.pad(no_akhir)+'.'+lokasi+'-'+user_id;

                    $('#input-trans-id').val(full_kode);
                    $('#btn-proses-id').prop('disabled',true);
                }
            });
        } 
    });

    $(".dataTables_scrollHeadInner").css("padding-left","0");

	//modal pt/site
	$( "#input-site-id,#btn-site" ).click(function() {  
        showAllrow("tbl-sel-id");
        $('#global-modal').modal('show');            
    });

    $('#tbl-sel-id tr').click(function (event) {
    	var id = $(this).attr('id');
        var name = $(this).attr('attrname');
        if (typeof id !== "undefined") {
            $('#input-site-id').val($.trim(id));
            $('#input-site-name').val($.trim(name));
            $('#global-modal').modal('hide');
        }
     });

    $("#import").click(function() { 
        var site_id   = $('#input-site-id').val();
        var tgl_bonus = $('#input-tanggal-thr-bns').val();
        var no_bonus  = $('#input-trans-id').val();

        if(site_id == '') {
            jAlert("Kode PT Masih Kosong!!");
            return false;
        } else if(tgl_bonus == '') {
            jAlert("Tanggal Bonus/THR Masih Kosong!!");
            return false;
        } else if(no_bonus == '') {
            jAlert("No Transaksi Masih Kosong!!");
            return false;
        } else {
            var fd = new FormData(document.getElementById("formBiodatas"));
            $.ajax({
              url: $("#urlImport").val(),
              type: "POST",
              dataType: 'json',
              data: fd,
              processData: false,  // tell jQuery not to process the data
              contentType: false,// tell jQuery not to set contentType
              success: function(data) // Variable data contains the data we get from serverside
                {
                    //debugger;
                    
                        if(data.status == 'true') {
                            $('#tbl-input-row').html('');
                            var list = new Array();
                            var html = '';
                            var msg ='';
                            $.each(data.dataDetail, function(i,row){
                                if($.trim(row.no_npk) != '') {
                                    if(jQuery.inArray(row.no_npk,list) != -1) {
                                        msg += 'NPK '+row.no_npk+ '==>'+i+ ' Double <br>';
                                    } 
                                    list.push(row.no_npk);
                                    var input_chbox = "chk-box"+i;
                                     html +='<tr id="'+i+'">'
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
                                                        +'<input id="input-npk-idatsn'+i+'" name="kode_npk_atsn[]" class="form-control detail" readonly="readonly"  style="width:150px; cursor:pointer !important; " value="'+row.npk_atasan+'">'
                                                    +'</td>'
                                                    +'<td>'
                                                        +'<input id="input-nama-atsn'+i+'" name="nama_atasan[]" class="form-control detail" readonly="readonly" value="'+row.nama_atasan+'">'
                                                    +'</td>'
                                                    +'<td>'
                                                        +'<input id="input-npk-idkar'+i+'" name="kode_npk[]" class="form-control detail" readonly="readonly"  style="width:150px; cursor:pointer !important; " value="'+row.no_npk+'">'
                                                        +'<input type="hidden" class="form-control detail" id="hid-npk-idkar'+i+'" readonly="readonly"  style="width:200px;   background-color:white !important;" name="hid_kode_npk[]" value="'+row.no_npk+'">'
                                                    +'</td>'
                                                    +'<td>'
                                                        +'<input id="input-npk-namakar'+i+'" name="nama_karyawan[]" class="form-control detail" readonly="readonly" value="'+row.nama_kary+'">'
                                                    +'</td>'
                                                    +'<td>'
                                                        +'<input id="input-tgl-masuk'+i+'" style="width:120px;text-align:center;" name="tgl_masuk[]" class="form-control date" readonly="readonly" value="'+row.tgl_masuk+'">'
                                                    +'</td>'
                                                    +'<td >'
                                                        +'<input id="input-nilai'+i+'" style="width:120px;text-align: right;" readonly="readonly" class="form-control currency detail" name="nilai[]" value="'+row.bns_thr+'">'
                                                    +'</td>'
                                                +'</tr>';
                                }
                            });     
                            if(msg.length > 0 ){
                                jAlert(msg,'Warning');
                            }else{
                                $('#tbl-input-row').append(html);
                                len = $('#fixed-table tr:last').attr('id');           
                                if (typeof len == 'undefined' ){
                                    len = -1;
                                }
                                var jum = parseInt(len)+1;
                                $('#jml').html('Jumlah Baris :'+jum);
                            }
                            
                        } else {
                            jAlert('File yg diimport harus .xls');
                            return false;
                        }
                    
                }
            });
        }
    });

    //modal mandor
    $( ".btn-npk" ).click(function() {
        showAllrow("tbl-sel-id-mandor");
        $(".backdrop").css("display","block");
        $(".modals").css("display","block");
        var attr_target = $(this).attr('attr-target');
        var url = $("#urlMandor").val();
        var param = "util_auth=1"; //util_auth=1
        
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
                    $('#tbl-sel-id-mandor').attr('modal',attr_target);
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

    $('button[id^="download"]').click(function(event) {
        var site_id   = $('#input-site-id').val();
        var site_url = $(this).attr('url')+'/';
        if(site_id == '') {
            jAlert("Kode PT Masih Kosong!!","WARNING");
            return false;
        } else {
            var url = site_url+site_id;
            window.open(url);
        }
    });

    $(document).on('click', '#tbl-sel-id-mandor tr' ,function() {
    	 var row = $(this).find('td').map(function() {
           return $(this).text();
         }).get();

         var modal = $('#tbl-sel-id-mandor').attr('modal');
         if (modal.indexOf('list_npk') >= 0) {
            if (typeof row[0] !== "undefined") {
                var index = modal.replace('list_npk','');
                $('#input-npk'+index).val($.trim(row[0]));
                $('#nama_npk'+index).val($.trim(row[1]));
                $('#mandor-modal').modal('hide');
            }
         }
     });

      
    $('#cetak-action').click(function() { 
    
        var url = $('#urlCetak').val();
        var no_bonus = $('#input-trans-id').val();

        var form = $('<form class="cetak_bonus" action="' + url + '" method="post" target="_blank">' +
                        '<input name="no_bonus" type="text" value="'+no_bonus+'" />' +
                    '</form>');
        $('body').append(form);
        setTimeout(form.submit(), 1200);   
        $(".cetak_bonus").remove();
    });

    $(document).on('click', '#btn-get-detail' ,function() {
        load_data();
    });

});
function load_data(){
    var kode_pt = $("#input-site-id").val();
    var status_gaji = $('input[id^="statusaktifitas"]:checked').val(); //1.Bulanan 2.Harian
    var tgl_bonus = $('#input-tanggal-thr-bns').val();
    var status = $('input[id^="status"]:checked').val();
    //var mandor = $("#input-npk-id").val();
    //var param ="kode_pt="+kode_pt+"&mandor="+mandor;
    var param ="kode_pt="+kode_pt+"&status_gaji="+status_gaji+"&tgl_thr_bonus="+tgl_bonus;
    var url = $("#urlLoad").val();
    var display="";
    var readonly="readonly=readonly";
    if  (status_gaji =='2'){
        var display="display:none";
        var readonly="";
    } 
          
    $.ajax({ // ajax call starts
    url: url , // JQuery loads serverside.php
    dataType: 'json', // Choosing a JSON datatype
    data: param,
    type:'POST',
    success: function(data) // Variable data contains the data we get from serverside
    { 
        var dor     =   new Array;
        var n = data.data.length;  
        $('#tbl-input-row').html('');   
        if (n > 0){           
            $.each(data.data, function(i,row){
                var input_chbox = "chk-box"+i;
                if(status == '1') {
                    pengali = 1;
                } else {
                    pengali = parseFloat(row.dasar_pengali/12);
                    if(pengali < 1) {
                        pengali = pengali.toFixed(2).toLocaleString();
                    } else {
                        pengali = 1;
                    }
                } 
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
                                            +'<input id="input-npk-idatsn'+i+'" name="kode_npk_atsn[]" class="form-control detail" readonly="readonly"  style="width:120px; cursor:pointer !important; " value="'+row.npk_mandor+'">'
                                        +'</td>'
                                        +'<td>'
                                            +'<input id="input-nama-atsn'+i+'" name="nama_atasan[]" class="form-control detail" readonly="readonly" value="'+row.nama_mandor+'">'
                                        +'</td>'
                                        +'<td>'
                                            +'<input id="input-npk-idkar'+i+'" name="kode_npk[]" class="form-control detail" readonly="readonly"  style="width:120px; cursor:pointer !important; " value="'+row.no_npk+'">'
                                            +'<input type="hidden" class="form-control detail" id="hid-npk-idkar'+i+'" readonly="readonly"  style="width:200px;   background-color:white !important;" name="hid_kode_npk[]" value="'+row.no_npk+'">'
                                        +'</td>'
                                        +'<td>'
                                            +'<input id="input-npk-namakar'+i+'" name="nama_karyawan[]" class="form-control detail" readonly="readonly" value="'+row.nama_kary+'">'
                                        +'</td>'
                                        +'<td style="'+display+'">'
                                            +'<input id="input-tgl-masuk'+i+'" style="width:120px;text-align:center;" name="tgl_masuk[]" class="form-control date" readonly="readonly" value="'+row.tgl_masuk+'">'
                                        +'</td>'
                                        +'<td style="'+display+'">'
                                            +'<input id="input-gapok'+i+'" style="width:120px;text-align:right;" class="form-control currency" readonly="readonly detail" name="gapok[]" value="'+row.gaji_pokok+'">'
                                        +'</td>'
                                        +'<td style="'+display+'">'
                                            +'<input id="input-t-makan'+i+'" style="width:120px;text-align:right;" class="form-control currency" readonly="readonly detail" name="t_makan[]" value="'+row.t_makan+'">'
                                        +'</td>'
                                        +'<td style="'+display+'">'
                                            +'<input id="input-t-jabatan'+i+'" style="width:120px;text-align:right;" class="form-control currency" readonly="readonly detail" name="t_jabatan[]" value="'+row.t_jabatan+'">'
                                        +'</td>'
                                        +'<td style="'+display+'">'
                                            +'<input id="input-pengali'+i+'" style="width:80px;text-align: right;" class="form-control detail"   name="pengali[]" value="'+pengali+'">'
                                        +'</td>'
                                        +'<td >'
                                            +'<input id="input-nilai'+i+'" style="width:120px;text-align: right;" '+readonly+'  class="form-control currency detail" name="nilai[]">'
                                        +'</td>'
                                        +'<td style="'+display+'">'
                                            +'<input id="input-pend-lain'+i+'" style="width:120px;text-align:right;" class="form-control currency" readonly="readonly detail" name="p_lain_lain[]" value="0">'
                                        +'</td>'
                                        +'<td style="'+display+'">'
                                            +'<input id="input-ttl-nilai'+i+'" style="width:120px;text-align:right;" class="form-control currency" readonly="readonly detail" name="gtotal[]">'
                                        +'</td>'
                                    +'</tr> ');
                    $('#input-pengali'+i).change();
                });  
                //loadNumber();
                loadDelimiter();
                if(status == '2') {
                    $('input[id^="input-pengali"]').attr('readonly','readonly');
                }
                len = $('#fixed-table tr:last').attr('id');           
                if (typeof len == 'undefined' ){
                    len = -1;
                }
                var jum = parseInt(len)+1;
                $('#jml').html('Jumlah Baris :'+jum);
 
            }
          $(".backdrop2").css("display","none");
          $(".modals2").css("display","none");            
            
        }
    }); 
    
}

function cek_status() {
    var status = $('input[id^="status"]:checked').val();
    if(status == '1') {
        $('#set_pengali').removeAttr('disabled');
        $('#pengali').removeAttr('readonly');
        $('input[id^="input-pengali"]').removeAttr('readonly');
    } else {
        $('#set_pengali').attr('disabled','disabled');
        $('#pengali').attr('readonly','readonly');
        $('input[id^="input-pengali"]').attr('readonly','readonly');
    }
}