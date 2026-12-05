$(document).ready(function() {
    loadDelimiter();
    //loadDate();
    $(".date").mask("99/99/9999",{placeholder:"dd/mm/yyyy"});

    $(document).on('change',"input[id^='input-site-id']" ,function() {
       var site_id = $('#input-site-id').val();
       var url = $("#urlPeriode").val();
       param = "site-id="+site_id;
       $.ajax({ // ajax call starts
            url: url, // JQuery loads serverside.php
            dataType: 'json', // Choosing a JSON datatype
            data: param,
            type:'POST',
            success: function(data) // Variable data contains the data we get from serverside
            { 
                var dor     =   new Array;
                var n = data.data.length;
                var zero = new Padder(3);
                if (n != 0) {
                    $.each(data.data, function(i,row){
                        if (row.bulan =='01'){
                            bln='Januari';
                        }else if (row.bulan =='02'){
                            bln='Februari';
                        }else if (row.bulan =='03'){
                              bln='Maret';
                        }else if (row.bulan =='04'){
                            bln='April';
                        }else if (row.bulan =='05'){
                             bln='Mei';
                        }else if (row.bulan =='06'){
                             bln='Juni';
                        }else if (row.bulan =='07'){
                            bln='Juli';
                        }else if (row.bulan =='08'){
                            bln='Agustus';
                        }else if (row.bulan =='09'){
                             bln='September';
                        }else if (row.bulan =='10'){
                            bln='Oktober';
                        }else if (row.bulan =='11'){
                              bln='November';
                        }else if (row.bulan =='12'){
                              bln='Desember';
                        } 
                        $("#input-year-id").val(row.tahun);
                        $("#input-month-id").val(row.bulan);
                        $(".periodeJurnal").html(bln+" "+row.tahun );
                    });
                }
            }
            });
    });

    $("#btn-proses-id").click(function() {
        var jenis_jm = $("#jenis_jm").val();
        var site_id = $('#input-site-id').val();
        var url = $("#urlGen").val();
       
        var no_akhir = 0;
        if (typeof site_id === "undefined" || site_id.length == 0) {
            alert('Site masih kosong!');
            return false;
        }

        if(jenis_jm == 'JM'){
            var bulan = $("#input-month-id").val();
            var tahun = $("#input-year-id").val();
        }else{
            var bulan = '12';
            var tahun = $("#input-tahun").val();    
        }
        
        
        var len = $('#tbl-input-row').length;
        var sat = $('#tbl-input-row tr:first').find('td:nth-child(3)').find('input:text').val();
  
        if (len >= 1  && sat != "" && typeof sat != 'undefined') {
            alert("Hapus detail terlebih dahulu");
            return false;
        }else{
            $.ajax({ // ajax call starts
            url: url+'/'+site_id+'/'+bulan+'/'+tahun+'/'+jenis_jm, // JQuery loads serverside.php
            dataType: 'json', // Choosing a JSON datatype
            data: null,
            success: function(data) // Variable data contains the data we get from serverside
            { 
                var dor     =   new Array;
                var n = data.data.length;
                var zero = new Padder(3);
                if (n != 0) {
                    $.each(data.data, function(i,row){
                        no_akhir = parseInt(row.no_akhir)+1;
                    });
                }else{
                    no_akhir = 1;
                }

                var zero2 = new Padder(2);
                var user_id = zero2.pad($('#input-user-id').val());

                var lokasi = $('input[id^="optionLokasi"]:checked').val();
                var full_kode = tahun+'/'+bulan+'/'+jenis_jm+'/'+site_id+'-'+zero.pad(no_akhir)+'.'+lokasi+'-'+user_id;

                $('#input-jurnal-id').val(full_kode);
                $("#input-tahun").attr('readonly','readonly');
                $("#input-site-id").attr('readonly','readonly');
                $("#input-jurnal-id").attr('readonly','readonly');
                $("#btn-tahun").attr('disabled','disabled');
                $("#btn-site").attr('disabled','disabled');  
            }
            });
        } 
    });

    $("#btn-proses").click(function() {
       var html="";
       var total =0;
       var site_id = $('#input-site-id').val();
       var modul = $('#input-modul-id').val();
       var no_ba="";
       var no_bahp="";
       var no_ttg="";
       var kode_transaksi=""
       var subTotal='0';
        if (modul == '01'){
            var url = $("#urlBahpDetail").val();
            var no_bahp = $("#input-noref").val(); 
        }else if ( modul == '04'){
            var url = $("#urlGajiDetail").val();
            var no_ba = $("#input-noref").val();
        }else if ( modul == '06'){
            var url = $("#urlPerjadinDetail").val();
            var no_transaksi = $("#input-noref").val();
        }else if (modul == '14'){
            var url = $("#urlDekAdvDetail").val();
            var no_transaksi = $("#input-noref").val(); 
        }else if ( modul == '99'){
            return false;
        }

       
        var no_akhir = 0;
        if (typeof site_id === "undefined" || site_id.length == 0) {
            alert('Site masih kosong!');
            return false;
        }
        var param = "kode_pt="+site_id+"&jenis="+kode_transaksi+"&no_ba="+no_ba+"&no_bahp="+no_bahp+"&no_transaksi="+no_transaksi;
        var len = $('#tbl-input-row').length;
        var sat = $('#tbl-input-row tr:first').find('td:nth-child(3)').find('input:text').val();
       

        if (len >= 1  && sat != "" && typeof sat != 'undefined') {
            jAlert("Hapus detail terlebih dahulu","Warning");
            return false;
        }else{
            $.ajax({ // ajax call starts
            url: url, // JQuery loads serverside.php
            dataType: 'json', // Choosing a JSON datatype
            data: param,
            type:'POST',
            success: function(data) // Variable data contains the data we get from serverside
            { 
                var n = data.data.length;
                var zero = new Padder(3);
                if (n != 0) {
                    $('#tbl-input-row').html('');
                    
                    $.each(data.data, function(i,row){
                       var readonly = 'readonly';
                       if (modul == '01'){
                            var lokasi = row.lokasi;
                            var tm = row.tm;
                            var account = row.kode_perkiraan;
                            var aktivitas = row.jenis_pekerjaan;
                            var keterangan = row.nama_perkiraan;
                            var dk = row.status_perkiraan;

                            // var nilai_bahp = row.bulan_ini;
                            // if(row.persen_retensi == '0') {
                            //     persen_retensi = row.persen_retensi;
                            // } else {
                            //     persen_retensi = 10;
                            // }
                            // var total_retensi = (persen_retensi/100) * nilai_bahp;
                            // var jumlah = nilai_bahp - total_retensi;
                            var jumlah = row.bulan_ini;
                            var bulan_tanam = row.bulan_tanam;
                            var tahun_tanam = row.tahun_tanam;
                            var periode_panen = row.periode_panen;

                            if((n-1)==i) {
                                readonly = '';
                             } else {
                                readonly = 'readonly';
                             }

                             if(dk == 'D'){
                                debit = jumlah;
                                kredit = 0;
                                d_r_only = '';
                                k_r_only = 'readonly';
                             }else{
                                debit = 0;
                                kredit = jumlah;
                                d_r_only = 'readonly';
                                k_r_only = '';
                             }
                            
                        } else if ( modul == '04'){
                            var lokasi = row.kode_blok;
                            var tm = row.tm;
                            var account = row.kode_perkiraan;
                            var aktivitas = row.kode_activity;
                            var keterangan = row.nama_pekerjaan;
                            var dk = row.status_perkiraan;
                            subTotal = row.total;               
                            var jumlah = subTotal;
                            var bulan_tanam = row.bulan_tanam;
                            var tahun_tanam = row.tahun_tanam;
                            var periode_panen = row.periode_panen;

                            if(dk == 'D'){
                                debit = jumlah;
                                kredit = 0;
                                d_r_only = '';
                                k_r_only = 'readonly';
                             }else{
                                debit = 0;
                                kredit = jumlah;
                                d_r_only = 'readonly';
                                k_r_only = '';
                             }
                        } else if ( modul == '06'){
                            var lokasi = "";
                            var tm = "";
                            var account = row.kode_perkiraan;
                            var aktivitas = "";
                            var keterangan = $.trim(row.nama_perkiraan);
                            var dk = row.status_perkiraan;
                            var jumlah = row.jumlah
                            var bulan_tanam = "-";
                            var tahun_tanam = "-";
                            var periode_panen = "";

                            if(dk == 'D'){
                                debit = jumlah;
                                kredit = 0;
                                d_r_only = '';
                                k_r_only = 'readonly';
                             }else{
                                debit = 0;
                                kredit = jumlah;
                                d_r_only = 'readonly';
                                k_r_only = '';
                             }
                        } else if (modul == '14'){
                            var lokasi = "";
                            var tm = "";
                            var account = row.kode_perkiraan;
                            var aktivitas = row.kode_activity;
                            var keterangan = $.trim(row.nama_perkiraan);
                            var dk = row.status_perkiraan;
                            var jumlah = parseFloat(row.jumlah);
                            jumlah = Math.abs(jumlah);  
                            var bulan_tanam = "-";
                            var tahun_tanam = "-";
                            var periode_panen = "";

                            if(dk == 'D'){
                                debit = jumlah;
                                kredit = 0;
                                d_r_only = '';
                                k_r_only = 'readonly';
                             }else{
                                debit = 0;
                                kredit = jumlah;
                                d_r_only = 'readonly';
                                k_r_only = '';
                             }
                            
                        } else if ( modul == '99'){
                            var lokasi = "";
                            var tm = "";
                            var account = "";
                            var aktivitas = "";
                            var keterangan = "";
                            var dk = "";

                            var jumlah =    $("#input-total").val();
                            jumlah = jumlah.replace(/\./g,'');  
                            var bulan_tanam = "-";
                            var tahun_tanam = "-";
                            var periode_panen = "";
                        }

                        var d_r_only = '';
                        var k_r_only = '';

                         
                         
                         if ((jumlah != 0 )&&(jumlah !='')){
                             html += '<tr id="'+i+'">'
                                            +'<td class="bottom">'
                                                +'<input id="chk-box'+i+'" type="checkbox" class="detail" />'
                                            +'</td>'
                                            +'<td> '
                                                +'<button id="btn-sync'+i+'" type="button" class="btn btn-sync btn-sm detail" >'
                                                    +'<p id="sync'+i+'" class="fa  fa-rotate-right" style="margin:0 0 0px;"></p>'
                                                    +'<p id="de-sync'+i+'" class="fa  fa-refresh" style="margin:0 0 0px;display:none;" ></p>'
                                                +'</button>'
                                           +' </td>'
                                           
                                            +'<td>'
                                                
                                                +'<div class="input-group custom-search-form">'
                                                    +'<input id="input-lokasi'+i+'"  readonly="readonly" name="lokasi[]"   class="form-control detail" style="cursor:pointer !important;width:100px;" value="'+lokasi+'">'                 
                                                    +'<input type="hidden" id="hid-lokasi'+i+'"  name="hid_lokasi[]"   class="form-control detail" style="cursor:pointer !important;width:100px;" value="'+lokasi+'">'                 
                                                    +'<span class="input-group-btn">'
                                                        +'<button id="btn-lokasi'+i+'" class="btn btn-default detail" type="button" >'
                                                            +'<i class="fa fa-chevron-down"></i>'
                                                        +'</button>'
                                                    +'</span>'
                                                +'</div>' 
                                               +'</td>'
                                            +'<td>'
                                               +'<input id="input-tm'+i+'" readonly="readonly" name="tm[]"  class="form-control detail" style="cursor:pointer !important;width:70px;" value="'+tm+'" >'
                                               +'<input type="hidden" id="hid-tm'+i+'"  name="hid_tm[]"   class="form-control detail" style="cursor:pointer !important;width:100px;" value="'+tm+'">'                 
                                        
                                            +'</td>'
                                            +'<td>'
                                                +'<div class="input-group custom-search-form">'
                                                    +'<input id="input-account'+i+'"  name="account[]" readonly="readonly" class="form-control detail " style="cursor:pointer !important;width:150px;text-align:center;" value="'+account+'">'
                                                    +'<input type="hidden" id="hid-account'+i+'"  name="hid_account[]"  class="form-control" style="width:150px;" value="'+account+'">'

                                                    +'<span class="input-group-btn">'
                                                        +'<button id="btn-account'+i+'" class="btn btn-default detail" type="button" >'
                                                            +'<i class="fa fa-chevron-down"></i>'
                                                        +'</button>'
                                                    +'</span>'
                                                +'</div>' 
                                            +'</td>'
                                            +'<td>'
                                               
                                                 +'<div class="input-group custom-search-form">'
                                                    +'<input id="input-kode-aktv'+i+'" name="aktivitas[]" readonly="readonly" class="form-control detail "  style="cursor:pointer !important;width:150px;text-align:center;" value="'+aktivitas+'">'
                                                    +'<span class="input-group-btn">'
                                                        +'<button id="btn-kode-aktv'+i+'" class="btn btn-default detail" type="button" >'
                                                            +'<i class="fa fa-chevron-down"></i>'
                                                        +'</button>'
                                                    +'</span>'
                                                +'</div>' 
                                            +'</td>'
                                            +'<td>'
                                               +'<input id="input-desc'+i+'" readonly="readonly" name="desc[]" readonly class="form-control detail" style="cursor:pointer !important;width:500px;" value="'+keterangan+'">'
                                            +'</td>'
                                            +'<td>'
                                               +'<input id="input-sts'+i+'"  name="sts[]" '+readonly+' class="form-control detail" style="cursor:pointer !important;width:75px;" value="'+dk+'">'
                                            +'</td>'
                                            +'<td>'
                                            +'<input id="input-debit'+i+'"  name="debit[]" readonly class="form-control detail number currency " style="width:150px;text-align:right;" value="'+debit+'">'
                                            +'</td>'
                                            +'<td>'
                                               +'<input id="input-kredit'+i+'"  name="kredit[]" readonly  class="form-control detail number currency " style="width:150px;text-align:right;" value="'+kredit+'">'
                                               +'<input type="hidden" id="bulan_tanam'+i+'"  name="bulan_tanam[]"  class="form-control detail  " style="width:150px;text-align:right;" value="'+bulan_tanam+'">'
                                               +'<input type="hidden" id="tahun_tanam'+i+'"  name="tahun_tanam[]"  class="form-control detail  " style="width:150px;text-align:right;" value="'+tahun_tanam+'">'
                                               +'<input type="hidden" id="periode_panen'+i+'"  name="periode_panen[]"  class="form-control detail  " style="width:150px;text-align:right;" value="'+periode_panen+'">'
                                            +'</td>'
                                        +'</tr>';
                            }
                    });
                    
                }
                $('#tbl-input-row').html(html);
                disabledHeading();
                loadDelimiter();
                var d = new Date();
                var dateNow  = d.getDate()+'/'+(d.getMonth()+1)+'/'+d.getFullYear();

                $("#input-date").val(dateNow);
                len = $('#fixed-table tr:last').attr('id');           
                if (typeof len == 'undefined' ){
                    len = -1;
                }

                hitung_total();
            }
            });
        } 
    });
    

    $( "#btn-add-row" ).click(function() {
                         // / debugger;
            len = $('#fixed-table tr:last').attr('id');           

            if (typeof len == 'undefined'){
               var i = 0;     
               var baris= 0;
            }else{
               var i = parseInt(len) + 1;    
               var baris = $('input[id^="no-spb"]').length; 
            }
            

            var input_id = "input-npk-idkar"+i;
            var input_name = "input-npk-namakar"+i;
            var input_chbox = "input-input_chbox"+i;
      

             $('#tbl-input-row').append('<tr id="'+i+'">'
                                        +'<td class="bottom">'
                                            +'<input id="chk-box'+i+'" type="checkbox" class="detail" />'
                                        +'</td>'
                                        +'<td> '
                                            +'<button id="btn-sync'+i+'" type="button" class="btn btn-sync btn-sm detail" >'
                                                +'<p id="sync'+i+'" class="fa  fa-rotate-right" style="margin:0 0 0px;"></p>'
                                                +'<p id="de-sync'+i+'" class="fa  fa-refresh" style="margin:0 0 0px;display:none;" ></p>'
                                            +'</button>'
                                       +' </td>'
                                        +'<td>'
                                            +'<div class="input-group custom-search-form">'
                                                +'<input id="input-lokasi'+i+'"  name="lokasi[]"  readonly="readonly" class="form-control detail" style="cursor:pointer !important;width:100px;text-align:center;" >'                 
                                                +'<input type="hidden" id="hid-lokasi'+i+'"  name="hid_lokasi[]"  class="form-control" style="width:150px;" >'
                                                +'<span class="input-group-btn">'
                                                    +'<button id="btn-lokasi'+i+'" class="btn btn-default detail" type="button" >'
                                                        +'<i class="fa fa-chevron-down"></i>'
                                                    +'</button>'
                                                +'</span>'
                                            +'</div>'
                                        +'</td>'
                                        +'<td>'
                                               +'<input id="input-tm'+i+'" readonly="readonly" name="tm[]"  class="form-control detail" style="cursor:pointer !important;width:70px;" >'
                                             
                                            +'</td>'
                                        +'<td>'
                                            +'<div class="input-group custom-search-form">'
                                                +'<input id="input-account'+i+'"  name="account[]" readonly="readonly" class="form-control detail account" style="cursor:pointer !important;width:150px;text-align:center;" >'
                                                +'<input type="hidden" id="hid-account'+i+'"  name="hid_account[]"  class="form-control" style="width:150px;" >'

                                                +'<span class="input-group-btn">'
                                                    +'<button id="btn-memorial-jm'+i+'" class="btn btn-default detail" type="button" >'
                                                        +'<i class="fa fa-chevron-down"></i>'
                                                    +'</button>'
                                                +'</span>'
                                            +'</div>'
                                        +'</td>'
                                        +'<td>'
                                           +'<div class="input-group custom-search-form">'
                                                +'<input id="input-kode-aktv'+i+'" name="aktivitas[]" readonly="readonly" class="form-control activity detail "  style="cursor:pointer !important;width:150px;text-align:center;" >'
                                                +'<span class="input-group-btn">'
                                                    +'<button id="btn-kode-aktv'+i+'" class="btn btn-default detail" type="button" >'
                                                        +'<i class="fa fa-chevron-down"></i>'
                                                    +'</button>'
                                                +'</span>'
                                            +'</div>'
                                        +'</td>'
                                        +'<td>'
                                           +'<input id="input-desc'+i+'" readonly="readonly" name="desc[]"  class="form-control detail" style="cursor:pointer !important;width:500px;" >'
                                        +'</td>'
                                        +'<td>'
                                           +'<input id="input-sts'+i+'"  name="sts[]"  class="form-control detail" style="cursor:pointer !important;width:75px;" >'
                                        +'</td>'
                                        +'<td>'
                                           +'<input id="input-debit'+i+'"  name="debit[]"  class="form-control detail number currency " style="width:150px;text-align:right;" value=0>'
                                        +'</td>'
                                        +'<td>'
                                           +'<input id="input-kredit'+i+'"  name="kredit[]"  class="form-control detail number currency " style="width:150px;text-align:right;" value=0>'
                                           +'<input type="hidden" id="bulan_tanam'+i+'"  name="bulan_tanam[]"  class="form-control detail  " style="width:150px;text-align:right;" value="-">'
                                           +'<input type="hidden" id="tahun_tanam'+i+'"  name="tahun_tanam[]"  class="form-control detail  " style="width:150px;text-align:right;" value="-">'
                                           +'<input type="hidden" id="periode_panen'+i+'"  name="periode_panen[]"  class="form-control detail  " style="width:150px;text-align:right;" value="">'
                                       +'</td>'
          
                                    +'</tr>');
            var jum = parseInt(baris)+1;
            $('#jml').html('Jumlah Baris :'+jum);

            loadDelimiter();
         $('.dataTables_scrollBody').scrollTop(99999999);
    });

    $(document).on('change',"input[id^='input-template'],input[id^='input-refjurnal']" ,function() {
        
        var jenis = $(this).attr('name');
        if (jenis == 'template'){
            var url = $("#urlTemplate").val();
        }else{
           var url = $("#urlRefjurnal").val(); 
        }
        var id = $(this).val();
        var site_id = $('#input-site-id').val();

        if (typeof site_id === "undefined" || site_id.length == 0) {
            alert('Site belum diisi!');
            return false;             
        }
        var len = $('#tbl-input-row').length;
        var sat = $('#tbl-input-row tr:first').find('td:nth-child(4)').find('input:text').val();
  
        if (len >= 1  && sat != "" && typeof sat != 'undefined') {
            alert("Hapus detail terlebih dahulu");
            return false;
        }
        loadData(url,jenis,id);
    });

    $(document).on('change',"input[id^='input-sts']" ,function() {
        var id =  $(this).closest("tr").index();
        var param = $(this).val();
        if (param =='D'){
            $("#input-debit"+id).removeAttr('disabled');
            $("#input-kredit"+id).attr('disabled','disabled');
            if ($("#input-debit"+id).val() == '0' || $("#input-debit"+id).val() == '' ){
                $("#input-debit"+id).val($("#input-kredit"+id).val());    
            }            
            $("#input-kredit"+id).val("0");       
        }else{
            $("#input-kredit"+id).removeAttr('disabled');
            $("#input-debit"+id).attr('disabled','disabled');
            if ($("#input-kredit"+id).val() == '0' || $("#input-kredit"+id).val() == '' ){
                $("#input-kredit"+id).val($("#input-debit"+id).val());
            }
            $("#input-debit"+id).val("0");
            
        }
        hitung_total();
    });
    $(document).on('change',"input[id^='input-debit'],input[id^='input-kredit']" ,function() {
        hitung_total();
    });

    $(document).on('focusout',"input[id^='input-debit'],input[id^='input-kredit']" ,function() {
        var nilai = this.value;  
        nilai = nilai.replace(/\./g,'');      
        if(nilai < 0 ){
            nilai = Math.abs(nilai);
            $(this).autoNumeric('set', nilai);
        } 
    });

    $('#cetak-action').click(function() {
        var no_trans = $('#input-jurnal-id').val();
        no_trans = no_trans.replace(new RegExp("/", 'g'),"_");
        var url =$("#urlCetak").val();
       
        var url = url+'/'+no_trans;
        window.open(url);  
    });

    $("#btnPosting").on("click", function() {
        EnabledDetail();
        enabledHeading(); 
        var site_id = $("#input-site-id").val();
        var bulan  = $("#input-bulan").val(); 
        var tahun  = $("#input-tahun").val();    
        $('#selectedRow').val('-1');
        $('.form-submit').trigger('submit',['returnHid','submit','posting']); 
    });

    $("#btnPostingSeluruh").on("click", function() {
        EnabledDetail();
        enabledHeading(); 
        var site_id = $("#input-site-id").val();
        var bulan  = $("#input-bulan").val(); 
        var tahun  = $("#input-tahun").val();    
        $('#selectedRow').val('-1');
        $('.form-submit').trigger('submit',['returnHid','submit','posting_seluruh']); 
    });

    $("#batalPostingKeseluruhan").on("click", function() {
        var confirms = confirm('Apakah anda yakin akan batal posting keseluruhan?');
        if (confirms) {  
            var site_id = $("#input-site-id").val();
            var bulan  = $("#input-bulan").val(); 
            var tahun  = $("#input-tahun").val();    
            $('#selectedRow').val('-1');
            $('.form-submit').trigger('submit',['returnHid','submit','batal_posting_seluruh']); 
        }else{
            return false;
        }
    });
    
});

function loadData(url,jenis,id){
    var site_id = $('#input-site-id').val();
    if (jenis == 'template'){
        var param = "kode_template="+id;    
    }else if(jenis == 'refjurnal'){
        var param = "no_jurnal="+id;
    }
    param +="&kode_pt="+site_id;
    $.ajax({ // ajax call starts
        url: url , // JQuery loads serverside.php
        dataType: 'json', // Choosing a JSON datatype
        data: param,
        type:'POST',
        success: function(data) // Variable data contains the data we get from serverside
        { 
            var dor     =   new Array;
            var n = data.data.length;   
            if (n > 0){         
                $('#tbl-input-row').html('');    
                
                $.each(data.data, function(i,row){
                    if (jenis == 'template'){
                        lokasi = "";
                        tm="";
                        kode_perkiraan = row.kode_perkiraan;
                        kode_activity = "";
                        keterangan=$.trim(row.nama_perkiraan);
                        status = row.status;
                        debit = "0";
                        kredit="0";
                        bulan_tanam = "";
                        tahun_tanam = "";
                        periode_panen = "";
                    }else if(jenis == 'refjurnal'){
                        lokasi = row.kode_lokasi;
                        tm=row.tm;
                        kode_perkiraan = row.kode_perkiraan;
                        kode_activity = row.kode_activity;
                        keterangan=$.trim(row.nama_perkiraan);
                        status = row.status;
                        debit = "0";
                        kredit= "0";
                        bulan_tanam = row.bulan_tanam;
                        tahun_tanam = row.tahun_tanam;
                        periode_panen = row.periode_panen;
                    }
                    if (status == 'D'){
                        disabledDebet = "";
                        disabledKredit = "disabled";
                    }else if (status == 'K'){
                        disabledDebet = "disabled";
                        disabledKredit = "";
                    }

                    $('#tbl-input-row').append('<tr id="'+i+'">'
                                        +'<td class="bottom">'
                                            +'<input id="chk-box'+i+'" type="checkbox" class="detail" />'
                                        +'</td>'
                                        +'<td> '
                                            +'<button id="btn-sync'+i+'" type="button" class="btn btn-sync btn-sm detail" >'
                                                +'<p id="sync'+i+'" class="fa  fa-rotate-right" style="margin:0 0 0px;"></p>'
                                                +'<p id="de-sync'+i+'" class="fa  fa-refresh" style="margin:0 0 0px;display:none;" ></p>'
                                            +'</button>'
                                       +' </td>'
                                        +'<td>'
                                            +'<div class="input-group custom-search-form">'
                                                +'<input id="input-lokasi'+i+'"  name="lokasi[]"  readonly="readonly" class="form-control detail" style="cursor:pointer !important;width:100px;text-align:center;" value="'+lokasi+'">'                 
                                                +'<span class="input-group-btn">'
                                                    +'<button id="btn-lokasi'+i+'" class="btn btn-default detail" type="button" >'
                                                        +'<i class="fa fa-chevron-down"></i>'
                                                    +'</button>'
                                                +'</span>'
                                            +'</div>' 
                                           +'</td>'
                                        +'<td>'
                                               +'<input id="input-tm'+i+'" readonly="readonly" name="tm[]"  class="form-control detail" style="cursor:pointer !important;width:70px;" value="'+tm+'">'
                                             
                                            +'</td>'
                                        +'<td>'
                                           +'<div class="input-group custom-search-form">'
                                                +'<input id="input-account'+i+'"  name="account[]" readonly="readonly" class="form-control account detail " style="cursor:pointer !important;width:150px;text-align:center;" value="'+kode_perkiraan+'">'
                                                +'<input type="hidden" id="hid-account'+i+'"  name="hid_account[]"  class="form-control" style="width:150px;" value="'+kode_perkiraan+'">'

                                                +'<span class="input-group-btn">'
                                                    +'<button id="btn-account'+i+'" class="btn btn-default detail" type="button" >'
                                                        +'<i class="fa fa-chevron-down"></i>'
                                                    +'</button>'
                                                +'</span>'
                                            +'</div>'                             
                                        +'</td>'
                                        +'<td>'
                                          +'<div class="input-group custom-search-form">'
                                                +'<input id="input-kode-aktv'+i+'" name="aktivitas[]" readonly="readonly" class="form-control activity detail "  style="cursor:pointer !important;width:150px;text-align:center;" value="'+kode_activity+'">'
                                                +'<span class="input-group-btn">'
                                                    +'<button id="btn-kode-aktv'+i+'" class="btn btn-default detail" type="button" >'
                                                        +'<i class="fa fa-chevron-down"></i>'
                                                    +'</button>'
                                                +'</span>'
                                            +'</div>'
                                        +'</td>'
                                        +'<td>'
                                           +'<input id="input-desc'+i+'" readonly="readonly" name="desc[]"  class="form-control detail" style="cursor:pointer !important;width:500px;" value="'+keterangan+'">'
                                        +'</td>'
                                        +'<td>'
                                           +'<input id="input-sts'+i+'"  name="sts[]"  class="form-control detail" style="cursor:pointer !important;width:75px;" value="'+status+'">'
                                        +'</td>'
                                        +'<td>'
                                           +'<input id="input-debit'+i+'"  name="debit[]"  class="form-control detail number currency " style="width:150px;text-align:right;" value="'+debit+'" '+disabledDebet+'>'
                                        +'</td>'
                                        +'<td>'
                                           +'<input id="input-kredit'+i+'"  name="kredit[]"  class="form-control detail number currency " style="width:150px;text-align:right;" value="'+kredit+'" '+disabledKredit+'>'
                                           +'<input type="hidden" id="bulan_tanam'+i+'"  name="bulan_tanam[]"  class="form-control detail   " style="width:150px;text-align:right;" value="'+bulan_tanam+'">'
                                           +'<input type="hidden" id="tahun_tanam'+i+'"  name="tahun_tanam[]"  class="form-control detail   " style="width:150px;text-align:right;" value="'+tahun_tanam+'">'
                                           +'<input type="hidden" id="periode_panen'+i+'"  name="periode_panen[]"  class="form-control detail   " style="width:150px;text-align:right;" value="'+periode_panen+'">'
                                       +'</td>'
                                    +'</tr>');
                });  
                
                loadDelimiter();
                hitung_total();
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


function hitung_total(){
    var totalDebit=0;
    var totalKredit=0;
    var debit = 0;
    var kredit = 0;
    $("input[id^='input-debit']").each(function(){
      debit = this.value;
      debit = debit.replace(/\./g,'');    
      totalDebit += parseInt(debit);       
    }); 
    $("input[id^='input-kredit']").each(function(){
      kredit = this.value;
      kredit = kredit.replace(/\./g,'');    
      totalKredit += parseInt(kredit);       
    }); 
    $("#totalDebit").autoNumeric('set', totalDebit);
    $("#totalKredit").autoNumeric('set', totalKredit);
    var selisih = totalDebit - totalKredit;
    $("#selisih").autoNumeric('set', selisih);

}
    
