$(document).ready(function() {
    loadDelimiter();
    loadDate();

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
                        $("#input-year-id").val(row.tahun);
                        $("#input-month-id").val(row.bulan);
                    });
                }
            }
            });
    });


    $("#btn-proses-id").click(function() {

        var site_id = $('#input-site-id').val();

        var url = $("#urlGen").val();

       
        var no_akhir = 0;
        if (typeof site_id === "undefined" || site_id.length == 0) {
            alert('Site masih kosong!');
            return false;
        }
        var bulan = $("#input-month-id").val();
        var tahun = $("#input-year-id").val();
        var len = $('#tbl-input-row').length;
        var sat = $('#tbl-input-row tr:first').find('td:nth-child(3)').find('input:text').val();
  
        if (len >= 1  && sat != "" && typeof sat != 'undefined') {
            alert("Hapus detail terlebih dahulu");
            return false;
        }else{
            $.ajax({ // ajax call starts
            url: url+'/'+site_id+'/'+bulan+'/'+tahun, // JQuery loads serverside.php
            dataType: 'json', // Choosing a JSON datatype
            data: null,
            success: function(data) // Variable data contains the data we get from serverside
            { 
                var dor     =   new Array;
                var n = data.data.length;
                var zero = new Padder(4);
                if (n != 0) {
                    $.each(data.data, function(i,row){
                        no_akhir = parseFloat(row.no_akhir)+1;
                    });
                }else{
                    no_akhir = 1;
                }

                var zero2 = new Padder(2);
                var user_id = zero2.pad($('#input-user-id').val());

                var lokasi = $('input[id^="optionLokasi"]:checked').val();
                var full_kode = $('#input-year-id').val()+'/'+$('#input-month-id').val()+'/VC/'+site_id+'-'+zero.pad(no_akhir)+'.'+lokasi+'-'+user_id;

                $('#input-trans-id').val(full_kode);
      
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
        }else if ( modul == '02'){
            var url = $("#urlJurnal").val();
            var kode_transaksi = '001';
        }else if ( modul == '03'){
            var no_ttg = $("#input-noref").val();
            var url = $("#urlLoadDataTTG").val();
            
        }else if ( modul == '04'){
            var url = $("#urlGajiDetail").val();
            var no_ba = $("#input-noref").val();
        }else if ( modul == '05'){
            var url = $("#urlPerjadinDetail").val();
            var no_dl = $("#input-noref").val();
        }else if ( modul == '06'){
            var url = $("#urlJurnal").val();
            var kode_transaksi = '006';
        }else if (modul == '07'){
            var url = $("#urlRetensiDetail").val();
            var no_kontrak = $("#input-noref").val(); 
            // cek jatuh tempo retensi
            var today = new Date();
            var dd = today.getDate();
            var mm = today.getMonth()+1; //January is 0!

            var yyyy = today.getFullYear();
            if(dd<10){
                dd='0'+dd
            } 
            if(mm<10){
                mm='0'+mm
            } 
            var today = dd+'/'+mm+'/'+yyyy;
            var tgl_kontrak=$("#tgl_kontrak").val();
            var selisih_waktu = datediff(tgl_kontrak,today,'days');
            var lama_retensi = $("#lama_retensi").val();
            if (selisih_waktu < lama_retensi){
                jAlert("Pembayaran retensi belum jatuh tempo","Warning");
                return false;
            }
            
        }else if ( modul == '08'){
            var url = $("#urlInvDetail").val();
            var no_inv = $("#input-noref").val();
        }else if ( modul == '09'){
            var url = $("#urlJurnal").val();
            var kode_transaksi = '014';
        }else if ( modul == '10'){
            var url = $("#urlJurnal").val();
            var kode_transaksi = '015';
        }else if ( modul == '11'){
            var url = $("#urlTimbanganDetail").val();
            var kode_suplier = $("#kode_suplier").val();
            var no_inv = $("#input-noref").val();
        }else if ( modul == '12'){
            var url = $("#urlInvDpDetail").val();
            var no_inv = $("#input-noref").val();
        }else if ( modul == '13'){
            var url = $("#urlJurnal").val();
            var kode_transaksi = '021';
        }else if ( modul == '14'){
            var url = $("#urlDekAdvDetail").val();
            var kode_transaksi = '022';
            var no_transaksi = $("#input-noref").val();
            var sts = $('input[id^="optionStatus"]:checked').val();
        }else if ( modul == '15'){
            var url = $("#urlBnsTHRDetail").val();
            var kode_transaksi = '024';
            var no_transaksi = $("#input-noref").val();
        }else if ( modul == '16'){
            var url = $("#urlPembTranspDetail").val();
            var kode_transaksi = '025';
            var no_transaksi = $("#input-noref").val();
        }else if ( modul == '17'){
            var url = $("#urlAdjhargaDetail").val();
            var kode_suplier = $("#kode_suplier").val();
            var no_inv = $("#input-noref").val();
        }else if ( modul == '18'){
            var url = $("#urlDropDanaDetail").val();
            var kode_transaksi = '026';
            var no_transaksi = $("#input-noref").val();
        }else if ( modul == '99'){
            return false;
        }//urlBnsTHRDetail

       
        var no_akhir = 0;
        if (typeof site_id === "undefined" || site_id.length == 0) {
            alert('Site masih kosong!');
            return false;
        }
        var param = "kode_pt="+site_id+"&jenis="+kode_transaksi+"&no_ba="+no_ba+"&no_bahp="+no_bahp+"&no_kontrak="+no_kontrak+"&no_ttg="+no_ttg+"&no_dl="+no_dl+"&no_inv="+no_inv+"&kode_suplier="+kode_suplier+"&no_transaksi="+no_transaksi+"&sts="+sts;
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

                       if (modul == '01'){
                            var lokasi = row.lokasi;
                            var tm = row.tm;
                            var account = row.kode_perkiraan;
                            var aktivitas = row.jenis_pekerjaan;
                            var keterangan = row.nama_perkiraan;
                            var dk = row.status_perkiraan;

                            var nilai_bahp = row.bulan_ini;
                            var persen_retensi = $("#persen_retensi").val();
                            var total_retensi = (persen_retensi/100) * nilai_bahp;

                            // if((dk == 'D')&& (row.nilai_retensi > 0)){
                            //     var jumlah = nilai_bahp - total_retensi;
                            // }else{
                            //    var jumlah = row.bulan_ini;  
                            // }
                            var jumlah = row.bulan_ini;
                            var bulan_tanam = row.bulan_tanam;
                            var tahun_tanam = row.tahun_tanam;
                            var periode_panen = row.periode_panen;
                            
                        }else if ( modul == '02'){
                            var lokasi = "";
                            var tm = "";
                            var account = row.kode_perkiraan;
                            var aktivitas = row.kode_activity;
                            var keterangan = $.trim(row.nama_perkiraan);
                            var dk = row.sts;
                            var jumlah = $("#input-total").val();
                            jumlah = jumlah.replace(/\./g,'');  
                            var bulan_tanam = "-";
                            var tahun_tanam = "-";
                            var periode_panen = "";
                        }else if ( modul == '03'){
                             var lokasi = row.kode_blok;
                            var tm = row.tm;
                            var account = row.kode_perkiraan;
                            var aktivitas = row.kode_activity;
                            var keterangan = row.nama_pekerjaan;
                            if(row.status_perkiraan == null){
                                row.status_perkiraan = "D";
                            }
                            var dk = row.status_perkiraan;
                           
                            var jumlah = row.total;
                            var bulan_tanam = row.bulan_tanam;
                            var tahun_tanam = row.tahun_tanam;
                            var periode_panen = row.periode_panen;
                        }else if ( modul == '04'){
                            var lokasi = row.kode_blok;
                            var tm = row.tm;
                            var account = row.kode_perkiraan;
                            var aktivitas = row.kode_activity;
                            var keterangan = row.nama_pekerjaan;
                            if(row.status_perkiraan == null){
                                row.status_perkiraan = "D";
                            }
                            var dk = row.status_perkiraan;
                            // if (row.status_gaji=='1'){
                            //     subTotal = row.total;
                            // }else{
                            //   if (row.nilai_hk != null){
                            //       subTotal = parseFloat(row.t_makan) + parseFloat(row.nilai_hk) + parseFloat(row.premi) + parseFloat(row.puding) + parseFloat(row.lembur) + parseFloat(row.t_transport) + parseFloat(row.t_jabatan);    
                            //     }     
                            // }
                            subTotal = row.total;               
                            var jumlah = subTotal;
                            var bulan_tanam = row.bulan_tanam;
                            var tahun_tanam = row.tahun_tanam;
                            var periode_panen = row.periode_panen;
                        }else if ( modul == '05'){
                            pt_heading  = row.kode_pt_heading;
                            pt_detail = row.kode_pt_detail;
                            flag_hr = row.mflag_hr;

                            if( ((pt_heading == pt_detail) && (flag_hr=='f')) || (pt_heading != pt_detail) ){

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
                            }else{
                                var jumlah = 0;
                            }

                        }else if ( modul == '06'){
                            var lokasi = "";
                            var tm = "";
                            var account = row.kode_perkiraan;
                            var aktivitas = row.kode_activity;
                            var keterangan = $.trim(row.nama_perkiraan);
                            var dk = row.sts;
                            var jumlah = $("#input-total").autoNumeric('get');
                            jumlah = Math.abs(jumlah);  
                    
                            var bulan_tanam = "-";
                            var tahun_tanam = "-";
                            var periode_panen = "";
                        }else if (modul == '07'){
                            var lokasi = row.lokasi;
                            var tm = row.tm;
                            var account = row.kode_perkiraan;
                            var aktivitas = row.jenis_pekerjaan;
                            var keterangan = row.nama_perkiraan;
                            var dk = row.status_perkiraan;
                            var jumlah = row.nilai_total_retensi;
                            // var persen_retensi = $("#persen_retensi").val();
                            // var jumlah = (persen_retensi/100) * nilai_bahp;
                            // var jumlah = nilai_bahp - total_retensi;
                            // var bulan_tanam = row.bulan_tanam;
                            var tahun_tanam = null;
                            var periode_panen = null;

                             //jika retensi cek lama retensi

                        }else if ( modul == '08'){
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
                        }else if ( modul == '09'){
                            var lokasi = "";
                            var tm = "";
                            var account = row.kode_perkiraan;
                            var aktivitas = row.kode_activity;
                            var keterangan = $.trim(row.nama_perkiraan);
                            var dk = row.sts;
                            var jumlah = $("#input-total").val();
                            jumlah = jumlah.replace(/\./g,'');  
                            var bulan_tanam = "-";
                            var tahun_tanam = "-";
                            var periode_panen = "";
                        }else if ( modul == '10'){
                            var lokasi = "";
                            var tm = "";
                            var account = row.kode_perkiraan;
                            var aktivitas = row.kode_activity;
                            var keterangan = $.trim(row.nama_perkiraan);
                            var dk = row.sts;
                            var jumlah = $("#input-total").val();
                            jumlah = jumlah.replace(/\./g,'');  
                            var bulan_tanam = "-";
                            var tahun_tanam = "-";
                            var periode_panen = "";
                        }else if ( modul == '11'){

                            var lokasi = "";
                            var tm = "";
                            var account = row.kode_perkiraan;
                            var aktivitas = row.kode_activity;
                            var keterangan = $.trim(row.nama_perkiraan);
                            var dk = row.status_perkiraan;

                            var jumlah = parseFloat(row.total);
                            jumlah = jumlah.toFixed(2);  
                            var bulan_tanam = "-";
                            var tahun_tanam = "-";
                            var periode_panen = "";
                        }else if ( modul == '12'){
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
                        }else if ( modul == '13'){
                            var lokasi = "";
                            var tm = "";
                            var account = row.kode_perkiraan;
                            var aktivitas = row.kode_activity;
                            var keterangan = $.trim(row.nama_perkiraan);
                            var dk = row.sts;
                            var jumlah = $("#input-total").val();
                            jumlah = jumlah.replace(/\./g,'');  
                            var bulan_tanam = "-";
                            var tahun_tanam = "-";
                            var periode_panen = "";
                        }else if ( modul == '14'){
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
                        }else if ( modul == '15'){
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
                        }else if ( modul == '16'){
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
                        }else if ( modul == '17'){

                            var lokasi = "";
                            var tm = "";
                            var account = row.kode_perkiraan;
                            var aktivitas = row.kode_activity;
                            var keterangan = $.trim(row.nama_perkiraan);
                            var dk = row.status_perkiraan;

                            var jumlah = parseFloat(row.total);
                            jumlah = jumlah.toFixed(2);  
                            var bulan_tanam = "-";
                            var tahun_tanam = "-";
                            var periode_panen = "";
                        }else if ( modul == '18'){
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
                        }else if ( modul == '99'){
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

                         if(dk == 'D'){
                            total += parseFloat(jumlah);
                         }else{
                            total -= parseFloat(jumlah);
                         }
                         

                         if ((jumlah != 0 )&&(jumlah !='')){
                            jumlah = parseFloat(jumlah);
                            jumlah = jumlah.toFixed(2);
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
                                               +'<input id="input-desc'+i+'" readonly="readonly" name="desc[]"  class="form-control detail" style="cursor:pointer !important;width:500px;" value="'+keterangan+'">'
                                            +'</td>'
                                            +'<td>'
                                               +'<input id="input-sts'+i+'"  name="sts[]"  class="form-control detail" style="cursor:pointer !important;width:75px;" value="'+dk+'">'
                                            +'</td>'
                                            +'<td>'
                                               +'<input id="input-jumlah'+i+'"  name="jumlah[]"  class="form-control detail currency2 total'+i+'" style="width:150px;text-align:right;" value="'+jumlah+'">'
                                               +'<input type="hidden" id="jumlah-hidden'+i+'"  name="jumlah_hidden[]"   class="form-control detail notempty" style="cursor:pointer !important;width:100px;" value="'+jumlah+'" >' 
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
                // total = total.toFixed(2);
                // var jum = parseFloat(len)+1;
                // $('#jml').html('Jumlah Baris :'+jum);
                // //$("input[id^='input-jumlah']").change();
                // $("#total").autoNumeric('set', Math.abs(total));
                // $("#total").focus();
                // cek = $("#input-cek").val();
                // cek = cek.replace(/\./g,'');   
                // /cek = cek.toFixed(2);
                // tunai  = total-cek;
                // tunai = tunai.toFixed(2);
                // $("#input-tunai").autoNumeric('set', Math.abs(tunai));
                // $("#input-total").autoNumeric('set', Math.abs(total));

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
               var i = parseFloat(len) + 1;    
               var baris = $('input[id^="input-account"]').length; 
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
                                                +'<input id="input-lokasi'+i+'"  name="lokasi[]"  readonly="readonly" class="form-control detail" style="cursor:pointer !important;width:100px;" >'                 
                                                +'<input type="hidden" id="hid-lokasi'+i+'"  name="hid_lokasi[]"   class="form-control detail" style="cursor:pointer !important;width:100px;" >'                 
                                                +'<span class="input-group-btn">'
                                                    +'<button id="btn-lokasi'+i+'" class="btn btn-default detail" type="button" >'
                                                        +'<i class="fa fa-chevron-down"></i>'
                                                    +'</button>'
                                                +'</span>'
                                            +'</div>'
                                           +'</td>'
                                           +'<td>'
                                               +'<input id="input-tm'+i+'" readonly="readonly" name="tm[]"  class="form-control detail" style="cursor:pointer !important;width:50px;" >'
                                               +'<input type="hidden" id="hid-tm'+i+'"  name="hid_tm[]"   class="form-control detail" style="cursor:pointer !important;width:100px;" >'  
                                             
                                            +'</td>'
                                        +'<td>'
                                            +'<div class="input-group custom-search-form">'
                                                +'<input id="input-account'+i+'"  name="account[]" readonly="readonly" class="form-control detail account" style="cursor:pointer !important;width:150px;text-align:center;" >'
                                                +'<input type="hidden" id="hid-account'+i+'"  name="hid_account[]"  class="form-control" style="width:150px;" >'

                                                +'<span class="input-group-btn">'
                                                    +'<button id="btn-account'+i+'" class="btn btn-default detail" type="button" >'
                                                        +'<i class="fa fa-chevron-down"></i>'
                                                    +'</button>'
                                                +'</span>'
                                            +'</div>'
                                        +'</td>'
                                        +'<td>'
                                            +'<div class="input-group custom-search-form">'
                                                +'<input id="input-kode-aktv'+i+'" name="aktivitas[]" readonly="readonly" class="form-control detail activity"  style="cursor:pointer !important;width:150px;text-align:center;" >'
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
                                           +'<input id="input-sts'+i+'"  name="sts[]"  class="form-control detail" style="cursor:pointer !important;width:75px;" value="D">'
                                        +'</td>'
                                        +'<td>'
                                           +'<input id="input-jumlah'+i+'"  name="jumlah[]"  class="form-control detail currency2  total'+i+'" style="width:150px;text-align:right;" value=0>'
                                           +'<input type="hidden" id="jumlah-hidden'+i+'"  name="jumlah_hidden[]"   class="form-control detail notempty" style="cursor:pointer !important;width:100px;" value="0" >'
                                           +'<input type="hidden" id="bulan_tanam'+i+'"  name="bulan_tanam[]"  class="form-control detail   " style="width:150px;text-align:right;" value="-">'
                                           +'<input type="hidden" id="tahun_tanam'+i+'"  name="tahun_tanam[]"  class="form-control detail   " style="width:150px;text-align:right;" value="-">'
                                           +'<input type="hidden" id="periode_panen'+i+'"  name="periode_panen[]"  class="form-control detail   " style="width:150px;text-align:right;" >'
                                        +'</td>'
          
                                    +'</tr>');
            loadDelimiter();
            var jum = parseFloat(baris)+1;
            $('#jml').html('Jumlah Baris :'+jum);

            //loadDelimiter();
         $('.dataTables_scrollBody').scrollTop(99999999);
    });

     $(document).on('change',"input[id^='input-jumlah'],input[id^='input-sts']" ,function() {
        hitung_total();
    });

    $(document).on('focusout',"input[id^='input-jumlah']" ,function() {
        var nilai = this.value;  
        nilai = nilai.replace(/\./g,'');      
        if(nilai < 0 ){
            nilai = Math.abs(nilai);
            $(this).autoNumeric('set', nilai);
        } 
    });

    $(document).on('change',"input[id^='input-tunai']" ,function() {

        var total =0;
     
        tunai = this.value;
        tunai = tunai.replace(/\./g,'');    
        total = $("#total").val();
        total = total.replace(/\./g,'');        
        cek = parseFloat(total) - parseFloat(tunai);
        $("#input-cek").autoNumeric('set', cek);     
    
    });

    $(document).on('change',"input[id^='input-cek']" ,function() {
        var total =0;
     
        cek = this.value;
        var intunai = $("#input-tunai").val();
        intunai = intunai.replace(/\./g,'');
        if (parseFloat(cek) > parseFloat(intunai)){
            jAlert("Cek melebihi tunai","warning");
              
        }
        cek = this.value;
        cek = cek.replace(/\./g,'');    
        total = $("#total").val();
        total = total.replace(/\./g,'');        
        tunai = parseFloat(total) - parseFloat(cek);
        $("#input-tunai").autoNumeric('set', tunai);     
    
    });

    // mengembalikkan cek ke 0 apabila melebihi tunai
    $(document).on('focusout',"input[id^='input-cek']" ,function() {
        var value = $(this).val();
        value =value.replace(/\./g, '');


        var  intunai = $("#input-tunai").val();
        intunai =intunai.replace(/\./g, '');

        if (parseFloat(value) > parseFloat(intunai)){
            $(this).autoNumeric('set', '0');
        }
        cek = this.value;
        cek = cek.replace(/\./g,'');    
        total = $("#total").val();
        total = total.replace(/\./g,'');        
        tunai = parseFloat(total) - parseFloat(cek);
        $("#input-tunai").autoNumeric('set', tunai);     
    });

    $('#optionStatus1').click(function (event) {
        $('.title').html("Permohonan Penerimaan");
		 $("div[id^='jenis1']").show();
         $("div[id^='jenis2']").hide(); 
    });
    
    $('#optionStatus2').click(function (event) {
        $('.title').html("Permohonan Pengeluaran");
		 $("div[id^='jenis1']").hide();
        $("div[id^='jenis2']").show(); 
    });
    
    $('#cetak-action').click(function() {
        var no_trans = $('#input-trans-id').val();
        no_trans = no_trans.replace(new RegExp("/", 'g'),"_");
        var url =$("#urlCetak").val();
       
        var url = url+'/'+no_trans;
        window.open(url);  
    });
	 $('#cetak-action-rekap').click(function() {
        var no_trans = $('#input-trans-id').val();
        no_trans = no_trans.replace(new RegExp("/", 'g'),"_");
        var url =$("#urlCetakRekap").val();
       
        var url = url+'/'+no_trans;
        window.open(url);  
    });
});

function hitung_total(){
    var total =0;
    $("input[id^='input-jumlah']").each(function(){
        subtotal = $(this).closest('tr').find("input[id^='input-jumlah']").autoNumeric('get');
        //subtotal = subtotal.replace(/\./g,'');  
        if (subtotal == '' ){
            subtotal=0;
        }
        if(subtotal < 0 ){
         subtotal = Math.abs(subtotal);
        }  

        status = $(this).closest('tr').find("input[id^='input-sts']").val();
        if(status.toUpperCase() =='D')
        {
            total += parseFloat(subtotal);
        }else{
            total = parseFloat(total) - parseFloat(subtotal);
        }               
    }); 
    if (total < 0){
        total = Math.abs(total);
    }
    total = total.toFixed(2);
    $("#total").autoNumeric('set', Math.abs(total));

    $("#total").focus();
    cek = $("#input-cek").autoNumeric('get');
    // cek = cek.replace(/\./g,''); 
     //cek = cek.toFixed(2);
  
    tunai  = total-cek;
    tunai = tunai.toFixed(2);

    $("#input-tunai").autoNumeric('set', Math.abs(tunai));
    $("#input-total").autoNumeric('set', Math.abs(total));
    var terbilang = '('+$.trim(to_text(total))+' Rupiah)';
    $('#input-terbilang-id').val(terbilang);          
}