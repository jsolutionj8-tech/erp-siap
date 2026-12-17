<?php 
    $disabled="";
	$readonly ="";
    if (isset($h_flag) && $h_flag == '2'){
        $disabled = "disabled";
    }
if(isset($kode_dept) && $kode_dept !='2'){
		$readonly = "readonly";
}
?>
<!-- untuk commit -->
<!-- Page-Level Demo Scripts - Notifications - Use for reference -->
<!-- <script src="<?php echo base_url();?>js/main/main.js"></script> -->
<script src="<?php echo base_url();?>js/main/global_modal.js?v=3"></script>
<script src="<?php echo base_url();?>js/main/global_component.js"></script>
<script src="<?php echo base_url();?>js/main/global_proses.js"></script>
<script>
$(document).ready(function() {
    

    var arr_list = new Array();
    load_masking();

    $(document).on('click', '#global-sel-id tr' ,function() {
        var row = $(this).find('td').map(function() {
           return $(this).text();
        }).get();

        var modal = $('#global-sel-id').attr('modal');
        if (modal == 'site_list') {
            if (typeof row[4] !== "undefined" && row[4] > 2) {
               if (typeof check_detail !== 'undefined' && $.isFunction(check_detail)) {
                    var result = check_detail();
                    if (result == false) {
                        return false;
                    };
                }
                $('#kode_pt').val($.trim(row[0]));
                get_site_name('<?php echo site_url("accounting/get_accounting_pt_name"); ?>',$.trim(row[0]),$.trim(row[1]));
                $('#global-modal').modal('hide');      


                var kode_npk1 = $('#kode_npk1').val('');
                var nama_npk1 = $('#nama_npk1').val('');
                var kode_npk2 = $('#kode_npk2').val('');
                var nama_npk2 = $('#nama_npk2').val('');
                var kode_departemen = $('#kode_departemen').val('');
                var nama_departemen = $('#nama_departemen').val('');

                reset_data();
            }
        }else if (modal.indexOf('list_asset') >= 0) {
            if (typeof row[0] !== "undefined") {  
				
				var index = modal.replace('list_asset','');
                var kode_pt = $('#kode_pt').val();
                var tgl_transaksi = $('#tgl_transaksi').val();
				var lokasinya = $('#kode_lokasi').val();
				
                $('#kode_asset'+index).val($.trim(row[0]));
                $('#nama_asset').val($.trim(row[1]));  
                $('#global-modal').modal('hide');
            }
        }else if (modal == 'list_mandor') {
			
            if (typeof row[0] !== "undefined") {
                if (row[4] != "") {
                    jAlert('Mandor sudah dipakai ditransaksi tanggal ini, harap untuk ke list transaksi untuk merubah atau melihat data!','Warning');
                    return false;
                }

                if (typeof check_detail !== 'undefined' && $.isFunction(check_detail)) {
                    var result = check_detail();
                    if (result == false) {
                        return false;
                    };
                }
    
                var index = modal.replace('list_mandor','');

                $('#kode_mandor').val($.trim(row[0]));
                $('#nama_mandor').val($.trim(row[1]));
				$('#kd_dept').val($.trim(row[2]));
                $('#status_gaji').val($.trim(row[3]));
                if (row[3] == '1') {
                    $('#nama_gaji').val('Bulanan');
                }else{
                    $('#nama_gaji').val('Harian');
				}
			
				var kde_dpt = row[2];
				if(kde_dpt =='4'){
					$("#judul_lokasi2").show();
        			$("#judul_lokasi").hide(); 
					
					$("button[id^='btn-lokasi']").attr('label','List Jenis Barang');
                    $("button[id^='btn-lokasi']").attr('url',"<?php echo site_url('inventory/get_jenis_barang_tahk'); ?>");
					$("button[id^='btn-lokasi']").attr('attr-coloumn','#kode_pt#kde_dept');
					$("button[id^='btn-lokasi']").attr('attr-param','optionJenis=2');
                    $("button[id^='btn-lokasi']").attr('attr-table',"kode_pt#kode_jenis#jenis_barang#nama_jenis");
				 // ASSET
					$("button[id^='btn-asset']").attr('label','List Asset');
                    $("button[id^='btn-asset']").attr('url',"<?php echo site_url('inventory/list_barang_asset2'); ?>");
                    $("button[id^='btn-asset']").attr('attr-table',"kode_pt#kode_barcode#nama_barang");
				}else{
					$("#judul_lokasi2").hide();
        			$("#judul_lokasi").show(); 
					$("button[id^='btn-lokasi']").attr('label','List Blok');
					$("button[id^='btn-lokasi']").attr('url',"<?php echo site_url('landclear/list_master_blok'); ?>");
					$("button[id^='btn-lokasi']").attr('attr-coloumn','kode_pt#nama_lokasi');
					$("button[id^='btn-lokasi']").attr('attr-required','#kode_pt,#nama_lokasi');
					$("button[id^='btn-lokasi']").attr('attr-param','optionJenis=2');
                    $("button[id^='btn-lokasi']").attr('attr-table',"kode_blok#bulan_tanam#tahun_tanam#tm#periode_panen#kode#nama#luas");
					 
				}
				if(kde_dpt !=='2'){
					
					$('#hmawal0').prop('readonly',true);
					$('#hmakhir0').prop('readonly',true);
				
					$('#jmawal0').prop('readonly',true);
					$('#jmakhir0').prop('readonly',true);
					$('#totjam0').prop('readonly',true);					
				}else{
					
					$('#hmawal0').prop('readonly',false);
					$('#hmakhir0').prop('readonly',false);
					
					$('#jmawal0').prop('readonly',false);
					$('#jmakhir0').prop('readonly',false);
					$('#totjam0').prop('readonly',false);	
				}

                $('#lokasi').val($.trim(row[2]));
                $('#nama_lokasi').val($.trim(row[5]));
                $('#btn-proses').trigger('click');
                $('#global-modal').modal('hide')
			}
        }else if (modal.indexOf('list_npk') >= 0) {
            if (typeof row[0] !== "undefined") {
                var index = modal.replace('list_npk','');
                var list = new Array();
                var tgl_transaksi =  $('#tgl_register').val();
                var mandor =  $('#kode_mandor').val();

                $("input[id^='kode_npk']").not('#kode_npk'+index).each(function() {
                    var param = $(this).val()+'#'+$(this).closest('tr').find("input[id^='kode_lokasi']").val()+'#'+$(this).closest('tr').find("input[id^='kode_tm']").val()+'#'+$(this).closest('tr').find("input[id^='kode_akt']").val()+'#'+$(this).closest('tr').find("input[id^='kode_barcode']").val();
                    list.push(param);
                });

                var kode_lokasi = $('#kode_lokasi'+index).val();
                var kode_tm = $('#kode_tm'+index).val();
                var kode_akt = $('#kode_akt'+index).val();
                var kode_barcode = $('#kode_barcode'+index).val();
                var kode_pt = $('#kode_pt').val();
                // if(jQuery.inArray($.trim(row[0])+'#'+kode_lokasi+'#'+kode_tm+'#'+kode_akt+'#'+kode_barcode,list) != -1){
                //     jAlert('KODE NPK sudah dipakai untuk AKTIVITAS, LOKASI dan KODE BARCODE yang sama!','Warning');
                //     return false;
                // }

                var url = '<?php echo site_url("payroll/check_hk_harian"); ?>';
                var param = $.param({ 'kode_npk' : $.trim(row[0]),'tgl_transaksi' : tgl_transaksi, 'mandor' : mandor, 'kode_pt' : kode_pt});

                $.ajax({ // ajax call starts
                    type: 'POST',
                    url: url, // JQuery loads serverside.php
                    dataType: 'json', // Choosing a JSON datatype
                    data: param,
                    success: function(data) // Variable data contains the data we get from serverside
                    {   
                        var n = data.data.length;
                        var total_hk = 0;
                        if (n != 0) {
                            total_hk =0;
                            $.each(data.data, function(i,row){
                                total_hk += parseFloat($.trim(row.total_hk));
                            });
                            
                            if (total_hk >= 1) {
                                jAlert('Nilai total HK sudah mencapai nilai 1','Warning');
                                $('#jumlah_hk'+index).autoNumeric('set','0');
                                $('#nilai_total'+index).autoNumeric('set','0');
                                return false;
                            }else{

                                var sum = 0;
                                $("input[id^='kode_npk']").not('#kode_npk'+index).each(function() {
                                    if ($(this).val() == $.trim(row[0])) {
                                        sum += parseFloat($(this).closest('tr').find("input[id^='jumlah_hk']").autoNumeric('get'));
                                    }
                                });


                                var total_minus = 0 ;
                                var total_nilai = 0 ;
                                
                                if (parseFloat(total_hk)+parseFloat(sum) > 1) {
                                    jAlert('Melebihi total HK','Warning');   
                                }

                                total_minus = 1 - (parseFloat(total_hk) + parseFloat(sum));
                                total_minus = total_minus.toFixed(1);
                                total_nilai = parseFloat(total_minus) * parseFloat($('#nilai_hk'+index).val());
                                
                                $('#jumlah_hk'+index).autoNumeric('set',total_minus);
                                $('#nilai_total'+index).autoNumeric('set',total_nilai);

                            }
                        }

                        $('#kode_npk'+index).val($.trim(row[0]));
                        $('#nama_npk'+index).val($.trim(row[1]));
                        $('#nilai_jabatan'+index).val($.trim(row[2]));
                        
                        $('#nilai_makan'+index).autoNumeric('set',$.trim(row[3]));
                        // $('#nilai_transport'+index).val($.trim(row[4]));
                        $('#mandor_asal'+index).val($.trim(row[5]));
                        calculate_total();
                        $('#global-modal').modal('hide');
                    },error: function(XMLHttpRequest, textStatus, errorThrown) {
                        jAlert("Error "+errorThrown,'WARNING');
                        $(".backdrop").css("display","none");
                        $(".modals").css("display","none");
                        $('#global-modal').modal('hide');
                    }  
                }); 
         
            }
        }else if (modal.indexOf('list_blok') >= 0) {
            lokasi = $("#nama_lokasi").val();
			
            if(row.length > 5 && ($.trim(row[4]) =='' || $.trim(row[4])=='-' || $.trim(row[4])=='null') && (lokasi !='BIBITAN' && lokasi !='PABRIK')){
                jAlert("TM blok belum ada karena bulan/tahun tanam kosong. Lengkapi dulu di menu GRL > Master Blok","Warning");
            }else{
                if (typeof row[0] !== "undefined") {
                    var index = modal.replace('list_blok','');
                    var list = new Array();

                    $("input[id^='kode_lokasi']").not('#kode_lokasi'+index).each(function() {
                        var param = $(this).val()+'#'+$(this).closest('tr').find("input[id^='kode_npk']").val()+'#'+$(this).closest('tr').find("input[id^='kode_tm']").val()+'#'+$(this).closest('tr').find("input[id^='kode_akt']").val()+'#'+$(this).closest('tr').find("input[id^='kode_barcode']").val();
                        list.push(param);
                    });

                    var kode_npk = $('#kode_npk'+index).val();
                    var kode_akt = $('#kode_akt'+index).val();
                    var kode_barcode = $('#kode_barcode'+index).val();
                    // if(jQuery.inArray($.trim(row[0])+'#'+kode_npk+'#'+$.trim(row[3])+'#'+kode_akt+'#'+kode_barcode,list) != -1){
                    //     jAlert('KODE NPK sudah dipakai untuk AKTIVITAS, LOKASI dan KODE BARCODE yang sama!','Warning');
                    //     return false;
                    // }

                    $('#kode_lokasi'+index).val($.trim(row[0]));
                    if(lokasi != 'BIBITAN' && lokasi !='PABRIK'){
						
                        $('#bulan_tanam'+index).val($.trim(row[1]));
                        $('#tahun_tanam'+index).val($.trim(row[2]));                  
                        $('#kode_tm'+index).val($.trim(row[4]));
                        $('#periode_panen'+index).val($.trim(row[5]));
                        $('#luas'+index).val($.trim(row[3]));
                    }
                    $('#global-modal').modal('hide');
                }
            }
        }else if (modal.indexOf('list_aktivitas') >= 0) {
            if (typeof row[0] !== "undefined" && row[3] == '5' ) {
                var index = modal.replace('list_aktivitas','');
                var list = new Array();

                $("input[id^='kode_akt']").not('#kode_akt'+index).each(function() {
                    var param = $(this).val()+'#'+$(this).closest('tr').find("input[id^='kode_npk']").val()+'#'+$(this).closest('tr').find("input[id^='kode_lokasi']").val()+'#'+$(this).closest('tr').find("input[id^='kode_tm']").val()+'#'+$(this).closest('tr').find("input[id^='kode_barcode']").val();
                    list.push(param);
                });

                var kode_npk = $('#kode_npk'+index).val();
                var kode_lokasi = $('#kode_lokasi'+index).val();
                var kode_tm = $('#kode_tm'+index).val();
                var kode_barcode = $('#kode_barcode'+index).val();
                // if(jQuery.inArray($.trim(row[0])+'#'+kode_npk+'#'+kode_lokasi+'#'+kode_tm+'#'+kode_barcode,list) != -1){
                //     jAlert('KODE NPK sudah dipakai untuk AKTIVITAS, LOKASI dan KODE BARCODE yang sama!','Warning');
                //     return false;
                // }

                $('#kode_akt'+index).val($.trim(row[0]));
                $('#keterangan'+index).val($.trim(row[1]));
                $('#nilai_hk'+index).val($.trim(row[4]));
                $('#satuan'+index).val($.trim(row[2]));
                var total = parseFloat($('#jumlah_hk'+index).autoNumeric('get'))*parseFloat($('#nilai_hk'+index).val());
                $('#nilai_total'+index).autoNumeric('set',total);
                calculate_total();
                $('#global-modal').modal('hide');
            }
        }else if (modal.indexOf('list_absen') >= 0) {
    
            if (typeof row[0] !== "undefined") {
                var index = modal.replace('list_absen','');
                var kode_pt = $("#kode_pt").val();
                var npk = $("#kode_npk"+index).val();
                var url = '<?php echo site_url("payroll/detail_info_bio"); ?>';
                var param = $.param({ 'kode_pt' : kode_pt,'npk' : npk});
                var status_karyawan="";
                $.ajax({ // ajax call starts
                    type: 'POST',
                    url: url, // JQuery loads serverside.php
                    dataType: 'json', // Choosing a JSON datatype
                    data: param,
                    success: function(data) // Variable data contains the data we get from serverside
                    {   
                       status_karyawan = $.trim(data[0].status_karyawan);

                        if ((row[0] != "K" && status_karyawan !='3') || row[0] == 'M' || row[0] == 'L' ) {
                            $('#nilai_total'+index).autoNumeric('set',"0");
                            $('#nilai_makan'+index).autoNumeric('set',"0");
                            $('#nilai_jabatan'+index).autoNumeric('set',"0");
                            $('#jumlah_hk'+index).attr("readonly","readonly"); 

                        }else{
                            var nilai_total = parseFloat($('#jumlah_hk'+index).autoNumeric('get'))*parseFloat($('#nilai_hk'+index).val());
                            $('#nilai_total'+index).autoNumeric('set',nilai_total);
                            $('#jumlah_hk'+index).removeAttr("readonly");
                        }
                          
                       $('#global-modal').modal('hide');
                    },error: function(XMLHttpRequest, textStatus, errorThrown) {
                        jAlert("Error "+errorThrown,'WARNING');
                        $(".backdrop").css("display","none");
                        $(".modals").css("display","none");
                        $('#global-modal').modal('hide');
                    }  
                }); 
          
                $('#kode_absen'+index).val($.trim(row[0]));
                $('#global-modal').modal('hide');
            }
        }else if (modal.indexOf('list_skb') >= 0) {
            if (typeof row[0] !== "undefined") {
                var index = modal.replace('list_skb','');
                $('#kode_skb'+index).val($.trim(row[0]));
                $('#btn-barcode'+index).attr('attr-param','kode_skb='+$.trim(row[0]));
                $('#global-modal').modal('hide');
            }
        }else if (modal.indexOf('list_barcode') >= 0) {
            if (typeof row[0] !== "undefined") {
                var index = modal.replace('list_barcode','');
                $('#kode_barcode'+index).val($.trim(row[0]));
				$('#harganya'+index).val($.trim(row[3]));
                $('#global-modal').modal('hide');
            }
        }else if (modal.indexOf('npk_list') >= 0) {
            if (typeof row[0] !== "undefined") {
                
                var index = modal.replace('npk_list','');
                $('#no_npk'+index).val($.trim(row[0]));
                $('#namanpk'+index).val($.trim(row[1]));
                $('#global-modal').modal('hide');
            }
        }else if (modal.indexOf('list_jenis_aktivitas') >= 0) {
            if (typeof row[0] !== "undefined") {
                var index = modal.replace('list_jenis_aktivitas','');

                $('#jenis_akt'+index).val($.trim(row[0]));
                $('#kode_akt'+index).val("-");
                $('#keterangan'+index).val("-");
                $('#nilai_hk'+index).val("0");
                $('#satuan'+index).val("-");
                $('#global-modal').modal('hide');
            }
        }
    });
    
    $(document).on('change',"input[id^='fisik_hk']" ,function() {
       var value = $(this).val();
       var index = $(this).closest("tr").index();
       
       var satuan = $("#satuan"+index).val();
       var jenis = $("#jenis_akt"+index).val();
       if(trim(jenis) != 'LAND CLEARING'){
        var luas = 30;
       }else{
        var luas = $("#luas"+index).val();
       }
     
       if ((parseFloat(value) > parseFloat(luas)) && ($.trim(satuan) == 'HA')){
            jAlert('Fisik tidak boleh melebihi luasan blok','WARNING');     
        
       }        
    });

    // mengembalikkan nilai ke fisik
    $(document).on('focusout',"input[id^='fisik_hk']" ,function() {
        var value = $(this).val();
        var index = $(this).closest("tr").index();
        var luas = $("#luas"+index).val();
        var satuan = $("#satuan"+index).val();
        var jenis = $("#jenis_akt"+index).val();
           if(trim(jenis) != 'LAND CLEARING'){
            var luas = 30;
           }else{
            var luas = $("#luas"+index).val();
           }
        if ((parseFloat(value) > parseFloat(luas)) && ($.trim(satuan) == 'HA')) {
            //max =max.replace(/\./g, '');
            $(this).val('0');
        }
    });
    
    $("#btn-fingerprint").click(function() {
        var url = '<?php echo site_url("payroll/proses_absen_auto"); ?>';
        var data = new FormData();
        data.append('file', $('#file_path')[0].files[0]);

        if ($('#file_path')[0].files.length == '0') {
            jAlert('Tidak ada file yang dipilih', 'Warning');
            return false;
        }

        var file_name = $('#file_path')[0].files[0].name;
        var type = file_name.split('.');

        var status_gaji = $('#status_gaji').val();
        var len = 0;
        var text = '';
        var tgl_transaksi = $('#tgl_register').val();

        var list_karyawan = new Array();

        len = $('#table-body tr').length;
        text = $('#table-body tr:first').find('td:nth-child(3)').find('input:text:first').val();
        $('#table-body tr').find('td:nth-child(3)').find('input:text:first').each(function(i,row){
            var kode_npk = $(this).val();
            list_karyawan.push(kode_npk);
        });

        if (len == 0 || (len == '1' && (text == "-" || text == ""))) {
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
                            
                            $('#kode_npk'+index).css({
                                'background-color': "#5cb85c", 
                                'color': "white" 
                            });
                            $('#masuk'+index).val(row.clock_in);
                            $('#pulang'+index).val(row.clock_out);
                            $('#kode_absen'+index).val(absen);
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
    
    $(document).on('change','input[id^="fisik_barang"]' ,function() {     
        var index         = $(this).attr('id').replace('fisik_barang','');
        var no_skb        = $("#kode_skb"+index).val();
        var kode_barcode  = $("#kode_barcode"+index).val();
        var tgl_transaksi = $('#tgl_register').val();
        var mandor        = $('#kode_mandor').val();
        var kode_pt        = $('#kode_pt').val();
        if (no_skb == '' || no_skb == '-' || kode_barcode == "-" || kode_barcode == "") {
            $(this).val('0');
            jAlert('Kode SKB atau kode barcode belum diisi', 'Warning');
            return false;
        } 

        // var url = '<?php echo site_url("payroll/check_skb_for_lhm"); ?>';
        // var param = $.param({ 'no_skb' : no_skb, 'kode_barcode' : kode_barcode ,'tgl_transaksi' : tgl_transaksi, 'mandor' : mandor ,'kode_pt' : kode_pt });

        // $.ajax({ // ajax call starts
        //     type: 'POST',
        //     url: url, // JQuery loads serverside.php
        //     dataType: 'json', // Choosing a JSON datatype
        //     data: param,
        //     success: function(data) // Variable data contains the data we get from serverside
        //     { 
        //     },error: function(XMLHttpRequest, textStatus, errorThrown) {
        //         jAlert("Error "+errorThrown,'WARNING');
        //         $(".backdrop").css("display","none");
        //         $(".modals").css("display","none");
        //         $('#global-modal').modal('hide');
        //     }
        // });    
    });

    $(document).on('change','input[id^="jumlah_hk"]' ,function() { 
    }).on('focusout','input[id^="jumlah_hk"]' ,function() {
        var val = $(this).autoNumeric('get');
        var index = $(this).attr('id').replace('jumlah_hk','');
        var tgl_transaksi =  $('#tgl_register').val();
        var mandor =  $('#kode_mandor').val();
        var kode_npk =  $('#kode_npk'+index).val();
         var kode_pt = $('#kode_pt').val();
        // if (val.indexOf(".") >= 0) {
        //     jAlert('Nilai HK Tidak boleh mengandung titik','Warning');
        //     $(this).autoNumeric('set','0');
        //     $('#nilai_total'+index).autoNumeric('set','0');
        //     return false;
        // }

        if ((val.match(/,/g) || []).length > 1) {
            jAlert('Nilai HK Tidak boleh mengandung koma lebih dari 1','Warning');
            $(this).autoNumeric('set','0');
            $('#nilai_total'+index).autoNumeric('set','0');
            return false;
        }

        if (val > 1) {
            jAlert('Nilai HK Tidak boleh melebihi 1','Warning');
            $(this).autoNumeric('set','0');
            $('#nilai_total'+index).autoNumeric('set','0');
            return false;
        }

        var url = '<?php echo site_url("payroll/check_hk_harian"); ?>';
        var param = $.param({ 'kode_npk' : $('#kode_npk'+index).val(),'tgl_transaksi' : tgl_transaksi,'mandor' : mandor,'kode_pt' : kode_pt});

        $.ajax({ // ajax call starts
            type: 'POST',
            url: url, // JQuery loads serverside.php
            dataType: 'json', // Choosing a JSON datatype
            data: param,
            success: function(data) // Variable data contains the data we get from serverside
            {   
                var n = data.data.length;
                var total_hk = 0;
                if (n != 0) {
                    total_hk = 0;
                    $.each(data.data, function(i,row){
                        total_hk += parseFloat($.trim(row.total_hk));
                    });

                    if (total_hk >= 1) {
                        jAlert('Nilai total HK sudah mencapai nilai 1','Warning');
                        $('#jumlah_hk'+index).autoNumeric('set','0');
                        $('#nilai_total'+index).autoNumeric('set','0');
                        return false;
                    }else{
                        var sum = 0;
                        $("input[id^='kode_npk']").not('#kode_npk'+index).each(function() {
                            if ($(this).val() == kode_npk) {
                                sum += parseFloat($(this).closest('tr').find("input[id^='jumlah_hk']").autoNumeric('get'));
                            }
                        });

                        var total_minus = 0;
                        var total_nilai = 0;
                        
                        //debugger;
                        if (parseFloat(total_hk)+parseFloat(sum)+parseFloat(val) > 1) {
                            jAlert('Melebihi total HK','Warning');

                            total_minus = 1 - (parseFloat(total_hk) + parseFloat(sum));
                            total_minus = total_minus.toFixed(1);
                        }else{
                            total_minus = val;
                        }
                  
                        total_minus = total_minus;
                        total_nilai = parseFloat(total_minus) * parseFloat($('#nilai_hk'+index).val());
                        $('#jumlah_hk'+index).autoNumeric('set',total_minus);
                        $('#nilai_total'+index).autoNumeric('set',total_nilai);
                        calculate_total();
                    }
                }
            },error: function(XMLHttpRequest, textStatus, errorThrown) {
                jAlert("Error "+errorThrown,'WARNING');
                $(".backdrop").css("display","none");
                $(".modals").css("display","none");
                $('#global-modal').modal('hide');
            }  
        });      
    });   

    $("#btn-proses").click(function (event) {
		
        var kode_pt = $('#kode_pt').val();
        var kode_mandor = $('#kode_mandor').val();
        var tgl_transaksi =  $('#tgl_register').val();
		var kde_dept = $('#kd_dept').val();
        if (kode_pt == '' || kode_mandor == '' || tgl_transaksi == '') {
            jAlert('Kode PT, Kode Mandor atau TGL transaksi tidak boleh kosong!','Warning');
            return false;
        }

        var url = '<?php echo site_url("payroll/list_mandor_detail"); ?>';
        var param = $.param({ 'kode_pt' : kode_pt, 'kode_mandor' : kode_mandor, 'tgl_transaksi' : tgl_transaksi,'kde_dept' : kde_dept});

        var list = new Array();

        $("input[id^='kode_npk']").each(function() {
            var param = $(this).val();
            list.push(param);
        });
		
        $.ajax({ // ajax call starts
            type: 'POST',
            url: url, // JQuery loads serverside.php
            dataType: 'json', // Choosing a JSON datatype
            data: param,
            success: function(data) // Variable data contains the data we get from serverside
            {  	
                var n = data.data.length;
                var len = $('#table-body tr:last').closest('tr').attr('index');
                var index = parseInt(len);

                if (n != 0) {
                    $('#table-body tr:first').find('.primary-key').filter(function() {
                        if ($(this).val() == '' || $(this).val() == '-') {
                            $(this).closest('tr').remove();
                        }
                    });

                    $.each(data.data, function(i,row){
                        if(jQuery.inArray($.trim(row.no_npk),list) == -1){
                          if($.trim(row.tm) == '-2'){
                            tm = 'TBM 1';
                          }else if($.trim(row.tm) == '-1'){
                            tm = 'TBM 2';
                          }else if($.trim(row.tm) == '0'){
                            tm = 'TBM 3';
                          }else{
                            tm="TM "+row.tm;
                          }
							
                            // var _data = [$.trim(row.no_npk),$.trim(row.npk_mandor),$.trim(row.nama),'-','-','-','-',row.kode_activity,$.trim(row.nama_activity),'K','0','0','0',$.trim(row.nilai_hk),'0','','07:00','07:00','0','0','0',$.trim(row.t_jabatan),'0','0','-','-','0','1','0',$.trim(row.periode_panen),$.trim(row.luas),row.jenis_pekerjaan];
                            var _data = [$.trim(row.no_npk),$.trim(row.npk_mandor),$.trim(row.nama),'-','-','-','-','-','-','K','0','0','0',$.trim(row.nilai_hk),'0','','07:00','07:00','0','0','0',$.trim(row.t_jabatan),$.trim(row.t_makan),'0','-','-','0','1','0',$.trim(row.periode_panen),$.trim(row.luas),'-','0','',$.trim(row.harga),'','','0','0','0','07:00','07:00','00:00'];
                            append_table(index,_data);
							if(kde_dept == "4"){
							//	jAlert('ini karyawan pabrik','warning');
						
				var kode_lokasi = $("input[id^='kode_lokasi']").val();		 
                   // $('#dynamic-header').text('Asset');
                    $("button[id^='btn-lokasi']").attr('label','List Jenis Barang');
                    $("button[id^='btn-lokasi']").attr('url',"<?php echo site_url('inventory/get_jenis_barang_tahk'); ?>");
					$("button[id^='btn-lokasi']").attr('attr-coloumn','#kode_pt#kde_dept');
					$("button[id^='btn-lokasi']").attr('attr-param','optionJenis=2');
                    $("button[id^='btn-lokasi']").attr('attr-table',"kode_pt#kode_jenis#jenis_barang#nama_jenis");
				 // ASSET
					$("button[id^='btn-asset']").attr('label','List Asset');
                    $("button[id^='btn-asset']").attr('url',"<?php echo site_url('inventory/list_barang_asset2'); ?>");
                    $("button[id^='btn-asset']").attr('attr-table',"kode_pt#kode_barcode#nama_barang");
							}
                        }
                        index++;
                    });
					
                    calculate_total();
                    $('#jml').html('Jumlah Baris :'+n);
                }else{
                    reset_data();
                    jAlert("Detail Kemandoran kosong!",'Warning');
                }
            }
        }); 
    });

    $(document).on('change','input[id^="tgl_register"]' ,function() { 
    }).on('focusout','input[id^="tgl_register"]' ,function() {
        var kode_pt = $('#kode_pt').val();
        var kode_mandor = $('#kode_mandor').val();
        var tgl_transaksi =  $('#tgl_register').val();
        var d = new Date();
        var  now = d.getDate()+'/'+(d.getMonth()+1)+'/'+d.getFullYear();
        if (kode_pt == "" || tgl_transaksi == "") { 
            reset_date();
            jAlert("Isi Kode PT / Tanggal transaksi terlebih dahulu","Warning");
            return false;
        }

        // if (typeof check_detail !== 'undefined' && $.isFunction(check_detail)) {
        //     var result = check_detail();
        //     if (result == false) {
        //         return false;
        //     };
        //     reset_date();
        // }

        var url = '<?php echo site_url("setup/get_buka_trans"); ?>';
        var param = $.param({ 'kode_pt' : kode_pt, 'nama_modul' : 'Aktivitas HK Karyawan', 'tipe' : '1','tgl_transaksi' : tgl_transaksi});

        $.ajax({ // ajax call starts
            type: 'POST',
            url: url, // JQuery loads serverside.php
            dataType: 'json', // Choosing a JSON datatype
            data: param,
            success: function(data) // Variable data contains the data we get from serverside
            {   
                var n = data.data.length;
                var valid = 0;
                var multi = 0;
                is_true = false;
                // return true;

                // ditutup nunggu aplikasi lancar
                // if (n != 0) {
                //     $.each(data.data, function(i,row){
                //         if(tgl_transaksi == row.tgl_transaksi){
                //             is_true = true;
                //         }                        
                //     });
             
                   
                //     if(is_true){
                //         diff = datediff(now,tgl_transaksi,'days'); 
                //         if(diff > 2){
                //             reset_date();
                //             jAlert('Tidak bisa melakukan transaksi pada tanggal '+tgl_transaksi,'Warning');
                //             return false;  
                //         }else{
                            var url = '<?php echo site_url("payroll/cek_transaksi_harian"); ?>';
                            var param = $.param({ 'kode_pt' : kode_pt, 'npk_mandor' : kode_mandor, 'tgl_transaksi' : tgl_transaksi});
                            $.ajax({ // ajax call starts
                            type: 'POST',
                            url: url, // JQuery loads serverside.php
                            dataType: 'json', // Choosing a JSON datatype
                            data: param,
                            success: function(out) // Variable data contains the data we get from serverside
                            {   
                                var output = out.output;
                      
                                if(output=='true'){
                                    reset_date();
                                    jAlert('Mandor sudah dipakai ditransaksi tanggal ini, harap untuk ke list transaksi untuk merubah atau melihat data!','Warning');
                                }else{
                                    var url2 = '<?php echo site_url("payroll/cek_periode_gaji"); ?>';
                                    var param2 = $.param({ 'kode_pt' : kode_pt,  'tgl_transaksi' : tgl_transaksi,  'status_gaji' : '2'});
                                    $.ajax({ // ajax call starts
                                    type: 'POST',
                                    url: url2, // JQuery loads serverside.php
                                    dataType: 'json', // Choosing a JSON datatype
                                    data: param2,
                                    success: function(data) // Variable data contains the data we get from serverside
                                    {   
                                        var output = data.output;
                              
                                        if(output=='true'){
                                            reset_date();
                                            jAlert('Tanggal tersebut sudah tutup buku','Warning');
                                        }else{
                                            
                                        }

                                        
                                    },error: function(XMLHttpRequest, textStatus, errorThrown) {
                                        reset_date();
                                        jAlert("Error "+errorThrown,'WARNING');
                                        $(".backdrop").css("display","none");
                                        $(".modals").css("display","none");
                                    }  
                                }); 
                                }

                                
                            },error: function(XMLHttpRequest, textStatus, errorThrown) {
                                reset_date();
                                jAlert("Error "+errorThrown,'WARNING');
                                $(".backdrop").css("display","none");
                                $(".modals").css("display","none");
                            }  
                        }); 

                                                                                                                                                                                                                                                                                                                                                           
                
            },error: function(XMLHttpRequest, textStatus, errorThrown) {
                reset_date();
                jAlert("Error "+errorThrown,'WARNING');
                $(".backdrop").css("display","none");
                $(".modals").css("display","none");
            }  
        }); 
    });

    $(document).on('focusout','input[id^="nilai_total"],input[id^="nilai_lembur"],input[id^="nilai_premi"],input[id^="nilai_puding"],input[id^="nilai_jabatan"],input[id^="nilai_pinalti"],input[id^="nilai_makan"]' ,function() {
        calculate_total();
    });

//end//
});

function reset_head(){
    $('#status_gaji').val('');
    $('#nama_gaji').val('');

    $('#kode_mandor').val('');
    $('#nama_mandor').val('');

    $('#lokasi').val('');
    $('#nama_lokasi').val('');

    $('#total').val('');
}

function calculate_total() {
    var total = 0;
    $("input[id^='kode_npk']").each(function() {
        total += parseFloat($(this).closest('tr').find("input[id^='nilai_total']").autoNumeric('get'));
        total += parseFloat($(this).closest('tr').find("input[id^='nilai_lembur']").autoNumeric('get'));
        total += parseFloat($(this).closest('tr').find("input[id^='nilai_premi']").autoNumeric('get'));
        total += parseFloat($(this).closest('tr').find("input[id^='nilai_puding']").autoNumeric('get'));
        total += parseFloat($(this).closest('tr').find("input[id^='nilai_jabatan']").autoNumeric('get'));
        total += parseFloat($(this).closest('tr').find("input[id^='nilai_makan']").autoNumeric('get'));
        total = parseFloat(total) - parseFloat($(this).closest('tr').find("input[id^='nilai_pinalti']").autoNumeric('get'));
    });
    
    $('#total').autoNumeric('set', total);
};

function reset_date(){
    var zero = new Padder(2);
    var d = new Date();
    var time = zero.pad(d.getDate()) + "/" + zero.pad(d.getMonth()+1) + "/" + d.getFullYear();
    $('#tgl_register').val(time);
}

function load_masking(){
    $('input[id^="total"],input[id^="nilai_"]').not('input[id^="nilai_hk"]').autoNumeric('init', {aSep: '.', aDec: ','});
    $('input[id^="jumlah_hk"]').not('input[id^="nilai_hk"]').autoNumeric('init', {aSep: '.', aDec: ',', mDec: '1'});
	$('input[id^="hmawal"]').autoNumeric('init', {aSep: '.', aDec: ','});
	$('input[id^="hmakhir"]').autoNumeric('init', {aSep: '.', aDec: ','});
	$('input[id^="hasilhm"]').autoNumeric('init', {aSep: '.', aDec: ','});
}

// tooltip demo
function check_detail(){
    var toReturn;

    var len = $('#table-body tr').length;
    var $nonempty = $('#table-body tr:first').find('.primary-key').filter(function() {
        return this.value != ''
    });

    if (len > 1 || ($nonempty.val() != "" && $nonempty.val() != '-')) {
        jAlert("HAPUS DETAIL TERLEBIH DAHULU","Warning");
        return false;
        toReturn = false;
    }

    if (toReturn == false) {
        return false;
    }else{
        return true;
    }
}


function add_row(){
    var len = $('#table-body tr:last').closest('tr').attr('index');
    var i = parseInt(len) + 1;

    var _data = ['-','-','-','-','-','-','-','-','-','K','0','0','0','0','0','-','07:00','07:00','0','0','0','0','0','0','-','-','0','1','0','','','','0','','0','','','0','0','0','07:00','07:00','00:00'];
    append_table(i,_data);
	var kde_dept = $('#kd_dept').val();
	if(kde_dept == "4"){
							//	jAlert('ini karyawan pabrik','warning');
				//debugger;			
						 
                   // $('#dynamic-header').text('Asset');
                    $("button[id^='btn-lokasi']").attr('label','List Jenis Barang');
                    $("button[id^='btn-lokasi']").attr('url',"<?php echo site_url('inventory/get_jenis_barang_tahk'); ?>");
					$("button[id^='btn-lokasi']").attr('attr-coloumn','#kode_pt#kde_dept');
					$("button[id^='btn-lokasi']").attr('attr-param','optionJenis=2');
                    $("button[id^='btn-lokasi']").attr('attr-table',"kode_pt#kode_jenis#jenis_barang#nama_jenis");
				 // ASSET
					$("button[id^='btn-asset']").attr('label','List Asset');
                    $("button[id^='btn-asset']").attr('url',"<?php echo site_url('inventory/list_barang_asset2'); ?>");
                    $("button[id^='btn-asset']").attr('attr-table',"kode_pt#kode_barcode#nama_barang");
							}
    var jum = parseInt(i)+1;
    $('#jml').html('Jumlah Baris :'+jum);

}

function remove_row(){
    $('input[id^="chk-box"]:checked').closest('tr').remove();
    if ($('input[id^="chk-box"]').closest('table tr').length == 0) {
        reset_data();
    };

    var len = $('#table-body tr').length;
    var jum = parseInt(len);
    $('#jml').html('Jumlah Baris :'+jum);
}

function reset_data(){
    $('#table-body').html("");
    var _data = ['-','-','-','-','-','-','-','-','-','K','0','0','0','0','0','-','07:00','07:00','0','0','0','0','0','0','-','-','0','1','0','','','','0','','0','','','0','0','0','07:00','07:00','00:00'];
    append_table(0,_data);

    $('#jml').html('Jumlah Baris :'+1);
}

function complete_transaction(){
    $('.form-submit :input').not('#btn-batal,#btn-new,button[id^="btn-print"],.tetap-aktif,input[id^="chk-box"],#check-all-a').attr('disabled','disabled');
    $('#blok-key').show();
    $("button[id^='btn-sync']").each(function(){
        var id = $(this).attr('id');
        update_notlock('#'+id,2);
    });

    $(".primary-key").each(function(){
        var value = $(this).val();
        $(this).next().val(value);
    });
}

function reset_transaction(){
    $('.form-submit :input').not('#btn-pt,#btn-npk,#btn-departemen,#tgl_awal,#tgl_akhir').removeAttr('disabled');
    $('#blok-key').hide();
    $("button[id^='btn-sync']").each(function(){
        var id = $(this).attr('id');
        update_notlock('#'+id,1);
    });
}

function replicate_hidden(button){
    var value = $(button).closest('tr').find('.primary-key').val();
    $(button).closest('tr').find('.hidden-key').val(value);
}

function append_table(index,data){
		//debugger;
	var kde_dept = $('#kd_dept').val();
    $('#table-body').append('<tr index="'+index+'">'
                            +'<td>'
                                +'<input id="chk-box'+index+'" type="checkbox"/>'
                                +'<div id="flag'+index+'" value="'+data[27]+'" class="flag"></div>'
                            +'</td>'
                            +'<td>'
                                +'<button id="btn-sync'+index+'" type="button" class="btn btn-sync btn-sm" attr-coloumn="kode_pt#kode_npk2#tgl_register#lokasi#status_gaji#kode_npk'+index+'#kode_lokasi'+index+'#kode_tm'+index+'#kode_akt'+index+'" attr-data="#head-modul :input" is-lock="no">'
                                    +'<p id="sync'+index+'" class="fa  fa-rotate-right" style="margin:0 0 0px;"></p>'
                                    +'<p id="de-sync'+index+'" class="fa  fa-refresh" style="margin:0 0 0px;display:none;" ></p>'
                                +'</button>'
                            +'</td>'
                            +'<td>'
                                +'<div class="input-group custom-search-form">'
                                    +'<input readonly id="kode_npk'+index+'" name="kode_npk[]" class="form-control primary-key" style="width:120px;"  value="'+data[0]+'">'
                                    +'<input id="kode_hiddena'+index+'" name="kode_hiddena[]" class="hidden-key form-control" value="'+data[0]+'" style="display:none;">'
                                    +'<span class="input-group-btn">'
                                        +'<button id="btn-npk'+index+'" class="btn btn-default btn-modal button-disabled" type="button" url="<?php echo site_url('payroll/get_biodata'); ?>" label="List NPK"  attr-required="#kode_pt,#tgl_register" attr-coloumn="kode_pt#tgl_register"  attr-table="no_npk#nama#mandor_asal#t_jabatan#t_makan#t_transport" attr-hidden="mandor_asal#t_jabatan#t_makan#t_transport" attr-param="is_kemandoran=1&tgl_keluar=null" attr-target="list_npk'+index+'">'
                                                +'<i class="fa fa-chevron-down"></i>'
                                        +'</button>'
                                    +'</span>'
                                    +'<input id="mandor_asal'+index+'" name="mandor_asal[]" class="form-control" style="display:none;" value="'+data[1]+'">'
                                +'</div>'
                            +'</td>'
                            +'<td><input readonly id="nama_npk'+index+'" name="nama_npk[]" class="form-control" type="text" style="width:318px;" value="'+data[2]+'"/></td>'
                            +'<td>'
                                +'<div class="input-group custom-search-form" id="judul_lokasi">'
                                    +'<input readonly id="kode_lokasi'+index+'" name="kode_lokasi[]" class="form-control primary-key" style="width:75px;"  value="'+data[3]+'">'
                                    +'<input id="kode_hiddenb'+index+'" name="kode_hiddenb[]" class="hidden-key form-control" value="'+data[3]+'" style="display:none;">'
                                    +'<span class="input-group-btn">'
                                        +'<button id="btn-lokasi'+index+'" class="btn btn-default btn-modal button-disabled" type="button" url="<?php echo site_url('landclear/list_master_blok'); ?>" label="List Blok"  attr-required="#kode_pt,#nama_lokasi" attr-coloumn="kode_pt#nama_lokasi"  attr-table="kode_blok#bulan_tanam#tahun_tanam#tm#periode_panen#kode#nama#luas"  attr-hidden="periode_panen" attr-target="list_blok'+index+'" attr-option="3">'
                                                +'<i class="fa fa-chevron-down"></i>'
                                        +'</button>'
                                    +'</span>'
                                +'</div>'
                            +'</td>'
                            +'<td>'
                                +'<input readonly id="kode_tm'+index+'" name="kode_tm[]" class="form-control" type="text" style="width:70px;" value="'+data[4]+'"/>'
                                +'<input readonly id="kode_hiddend'+index+'" name="kode_hiddend[]" type="text" style="display:none;" value="'+data[4]+'"/>'
                                +'<input type="text" id="bulan_tanam'+index+'" name="bulan_tanam[]" style="display:none;" value="'+data[5]+'"/>'
                                +'<input type="text" id="tahun_tanam'+index+'" name="tahun_tanam[]" style="display:none;" value="'+data[6]+'"/>'
                            +'</td>'
                            +'<td>'
                            +'    <div class="input-group custom-search-form">'
                            +'        <input readonly id="jenis_akt'+index+'" name="jenis_akt[]" class="form-control primary-key" style="width:110px;"  value="'+data[31]+'">'
                            +'          <span class="input-group-btn">'
                            +'            <button  id="btn-jenis-akt'+index+'>" class="btn btn-default btn-modal button-disabled" type="button" url="<?php echo site_url('payroll/list_jenis_aktivitas'); ?>" label="List Jenis Aktivitas"  attr-required="#kode_pt"   attr-table="grup"  attr-target="list_jenis_aktivitas'+index+'">'
                            +'                    <i class="fa fa-chevron-down"></i>'
                            +'            </button>'
                            +'        </span>'
                            +'    </div>'
                            +'</td>'
                            +'<td>'
                                +'<div class="input-group custom-search-form">'
                                    +'<input readonly id="kode_akt'+index+'" name="kode_akt[]" class="form-control primary-key" style="width:110px;"  value="'+data[7]+'">'
                                    +'<input id="kode_hiddenc'+index+'" name="kode_hiddenc[]" class="hidden-key form-control" value="'+data[7]+'" style="display:none;">'
                                    +'<span class="input-group-btn">'
                                        +'<button id="btn-akt'+index+'" class="btn btn-default btn-modal button-disabled" type="button" url="<?php echo site_url('payroll/list_aktivitas'); ?>" label="List Aktivitas"   attr-required="#kode_pt,#jenis_akt'+index+'" attr-coloumn="kode_pt#jenis_akt'+index+'"   attr-table="kode_activity#nama_activity#satuan#level#nilai_hk#nama_akumulasi" attr-hidden="level#nilai_hk#nama_akumulasi" attr-target="list_aktivitas'+index+'" attr-option="2">'
                                                +'<i class="fa fa-chevron-down"></i>'
                                        +'</button>'
                                    +'</span>'
                                +'</div>'
                            +'</td>'
                            +'<td><input readonly id="keterangan'+index+'" name="keterangan[]" class="form-control" type="text" style="width:420px;" value="'+data[8]+'"/></td>'
                            +'<td>'
                                +'<div class="input-group custom-search-form">'
                                    +'<input readonly id="kode_absen'+index+'" name="kode_absen[]" class="form-control primary-key" style="width:40px;"  value="'+data[9]+'">'
                                    +'<span class="input-group-btn">'
                                        +'<button id="btn-absen'+index+'" class="btn btn-default btn-modal button-disabled" type="button" url="<?php echo site_url('payroll/list_absensi'); ?>" label="List Absensi"  attr-required="#kode_pt" attr-coloumn="kode_pt"  attr-table="kode_absen#keterangan" attr-target="list_absen'+index+'">'
                                                +'<i class="fa fa-chevron-down"></i>'
                                        +'</button>'
                                    +'</span>'
                                +'</div>'
                            +'</td>'
                            +'<td>'
                                +'<input id="jumlah_hk'+index+'" name="jumlah_hk[]" class="form-control number-field" type="text" style="width:50px;" value="'+data[10]+'"/>'
                                +'<input id="total_hk'+index+'" name="total_hk[]" style="display:none" value="'+data[11]+'"/>'
                            +'</td>'
                            +'<td>'
                                +'<input readonly id="nilai_total'+index+'" name="nilai_total[]" class="form-control number-field" type="text" style="width:100px;" value="'+data[12]+'"/>'
                                +'<input type="text" id="nilai_hk'+index+'" name="nilai_hk[]" style="display:none" value="'+data[13]+'"/>'
                            +'</td>'
                            +'<td><input id="fisik_hk'+index+'" name="fisik_hk[]" class="form-control number-field" type="text" style="width:50px;" value="'+data[14]+'"/></td>'

                            +'<td><input readonly id="satuan'+index+'" name="satuan[]" class="form-control number-field" type="text" style="width:60px;" value="'+data[15]+'"/></td>'

                            +'<td><input id="masuk'+index+'" name="masuk[]" class="form-control number-field" type="text" style="width:60px;" value="'+data[16]+'"/></td>'
                            +'<td><input id="pulang'+index+'" name="pulang[]" class="form-control number-field" type="text" style="width:60px;" value="'+data[17]+'"/></td>'
                            +'<td><input id="nilai_lembur'+index+'" name="nilai_lembur[]" class="form-control number-field" type="text" style="width:100px;" value="'+data[18]+'"/></td>'
                            +'<td><input id="nilai_premi'+index+'" name="nilai_premi[]" class="form-control number-field" type="text" style="width:100px;" value="'+data[19]+'"/></td>'
                            +'<td><input id="nilai_puding'+index+'" name="nilai_puding[]" class="form-control number-field" type="text" style="width:100px;" value="'+data[20]+'"/></td>'
                            +'<td>'
                                +'<input id="nilai_jabatan'+index+'" name="nilai_jabatan[]" class="form-control number-field" type="text" style="width:100px;" value="'+data[21]+'"/>'
                               
                                +'<input id="nilai_transport'+index+'" name="nilai_transport[]" type="text" style="display:none;" value="'+data[23]+'"/>'
                            +'</td>'
                             +'<td>'
                               
                                +'<input id="nilai_makan'+index+'" name="nilai_makan[]" class="form-control number-field" style="width:100px;" type="text"  value="'+data[22]+'"/>'
                               
                            +'</td>'
                            +'<td><input id="nilai_pinalti'+index+'" name="nilai_pinalti[]" class="form-control number-field" type="text" style="width:100px;" value="'+data[28]+'"/></td>'
                            +'<td>'
                                +'<div class="input-group custom-search-form">'
                                    +'<input readonly id="kode_skb'+index+'" name="kode_skb[]" class="form-control primary-key" style="width:300px;"  value="'+data[24]+'">'
                                    +'<span class="input-group-btn">'
                                        +'<button id="btn-skb'+index+'" class="btn btn-default btn-modal button-disabled" type="button" url="<?php echo site_url('inventory/list_skb_for_lhm'); ?>" label="List SKB"  attr-required="#kode_pt" attr-coloumn="kode_pt"  attr-table="no_fkb#tgl_fkb#keterangan" attr-target="list_skb'+index+'">'
                                                +'<i class="fa fa-chevron-down"></i>'
                                        +'</button>'
                                    +'</span>'
                                +'</div>'
                            +'</td>'
                            +'<td>'
                                +'<div class="input-group custom-search-form">'
                                    +'<input readonly id="kode_barcode'+index+'" name="kode_barcode[]" class="form-control primary-key" style="width:100px;"  value="'+data[25]+'">'
                                    +'<span class="input-group-btn">'
                                        +'<button id="btn-barcode'+index+'" class="btn btn-default btn-modal button-disabled" type="button" url="<?php echo site_url('inventory/get_skb_detail_list'); ?>" label="List Barcode"  attr-required="#kode_pt" attr-coloumn="kode_pt#kode_skb'+index+'"  attr-table="kode_barang#nama_barang#satuan#lokasi#jumlah#harga_satuan" attr-param="" attr-target="list_barcode'+index+'">'
                                                +'<i class="fa fa-chevron-down"></i>'
                                        +'</button>'
                                    +'</span>'
							+'<input type="hidden" id="harganya'+index+'" name="harga[]" ada value="'+data[32]+'">'
                                +'</div>'
                            +'</td>'
                            +'<td><input id="fisik_barang'+index+'" name="fisik_barang[]" class="form-control number-field" type="text" style="width:60px;" value="'+data[26]+'"/>'
                            +'<input type="hidden" id="periode_panen'+index+'" name="periode_panen[]" class="form-control number-field" type="text" style="width:180px;" value="'+data[29]+'"/>'
                            +'<input type="hidden" id="luas'+index+'" name="luas[]" class="form-control number-field" type="text" style="width:180px;" value="'+data[30]+'"/></td>'
							+'<td><div class="input-group custom-search-form">'
							+'<input class="form-control" style="width:100px;" value="'+data[36]+'" id="kode_asset'+index+'" name="kode_asset[]" readonly="readonly">'
                            +'<span class="input-group-btn">'
                            +'<button id="btn-asset'+index+'" class="btn btn-default btn-modal " type="button" url="<?php echo site_url('inventory/list_barang_asset'); ?>" label="LIST ASSET" attr-required="#kode_pt,#kode_lokasi'+index+'" attr-coloumn="kode_pt#kode_lokasi'+index+'" attr-table="kode_barcode#nama_barang" attr-target="list_asset'+index+'" attr-param="dept=2">' 
                            +'<i class="fa fa-chevron-down"></i></button></span></div></td>'
                         +'<td><input type="text" id="hmawal'+index+'" name="hm_awal[]" class="form-control number-field" value="'+data[37]+'" style="width:100px;"></td>'
						+'<td><input type="text" id="hmakhir'+index+'" name="hm_akhir[]" class="form-control" value="'+data[38]+'" style="width:100px;"></td>'
						+'<td><input type="text" id="hasilhm'+index+'" name="hasil_hm[]" class="form-control" value="'+data[39]+'" style="width:100px;" readonly></td>'
						+'<td align="right"><input type="text" id="jmawal'+index+'" name="jam_awal[]" class="form-control" value="'+data[40]+'" style="width:100px;"></td>'
						+'<td align="right"><input type="text" id="jmakhir'+index+'" name="jam_akhir[]" class="form-control" value="'+data[41]+'" style="width:100px;"></td>'
						+'<td align="right"><input type="text" id="totjam'+index+'" name="total_jam[]" class="form-control" value="'+data[42]+'" style="width:100px;" readonly></td>'
                        +'</tr>');
	if(kde_dept !=='2'){
			$('#hmawal'+index).prop('readonly',true);
			$('#hmakhir'+index).prop('readonly',true);
			$('#jmawal'+index).prop('readonly',true);
			$('#jmakhir'+index).prop('readonly',true);
			$('#totjam'+index).prop('readonly',true);
		}else{
			
					$('#hmawal'+index).prop('readonly',false);
					$('#hmakhir'+index).prop('readonly',false);
					$('#jmawal'+index).prop('readonly',false);
					$('#jmakhir'+index).prop('readonly',false);
					
				}
    reload_datetime();
    load_masking();
}
    $(document).on('focusout', 'input[id^="hmawal"]' ,function() {
        var index = $(this).attr('id').replace('hmawal','');
        var hasil =  parseFloat($('#hmakhir'+index).autoNumeric('get')) - parseFloat($(this).autoNumeric('get'));
        var total = 0;

        $('#hasilhm'+index).autoNumeric('set',hasil);
        //$("input[id^='hasilhm']").each(function() {
            //total += parseFloat($(this).autoNumeric('get'));
       // });
    });
    $(document).on('focusout', 'input[id^="hmakhir"]' ,function() {
        var index = $(this).attr('id').replace('hmakhir','');
        var hasil = parseFloat($(this).autoNumeric('get')) - parseFloat($('#hmawal'+index).autoNumeric('get')) ;
        var total = 0;

        $('#hasilhm'+index).autoNumeric('set',hasil);
       // $("input[id^='hasilhm']").each(function() {
         //   total += parseFloat($(this).autoNumeric('get'));
        //});
    });
	    $(document).on('focusout', 'input[id^="jmawal"]' ,function() {
        var index = $(this).attr('id').replace('jmawal','');
        var list = new Array();
        var jam_awal = $(this).val();
        $("input[id^='jmawal']").not('#jmawal'+index).each(function() {
            var param = $(this).val()+'#'+$(this).closest('tr').find("input[id^='kode_akt']").val()+'#'+$(this).closest('tr').find("input[id^='kode_lokasi']").val()+'#'+$(this).closest('tr').find("input[id^='jmakhir']").val();
            list.push(param);
        });

        var kode_pekerjaan = $('#kode_akt'+index).val();
        var jam_akhir = $('#jmakhir'+index).val();
        var kode_status = $('#kode_lokasi'+index).val();
        if(jQuery.inArray(jam_awal+'#'+kode_pekerjaan+'#'+kode_status+'#'+jam_akhir,list) != -1){
            jAlert('KODE STATUS sudah dipakai untuk KODE PEKERJAAN dan JAM yang sama!','Warning');
            return false;
        }
    });

    $(document).on('focusout', 'input[id^="jmakhir"]' ,function() {
        var index = $(this).attr('id').replace('jmakhir','');
        var list = new Array();
        var jam_akhir = $(this).val();
        
        $("input[id^='jmakhir']").not('#jmakhir'+index).each(function() {
            var param = $(this).val()+'#'+$(this).closest('tr').find("input[id^='kode_pekerjaan']").val()+'#'+$(this).closest('tr').find("input[id^='kode_status']").val()+'#'+$(this).closest('tr').find("input[id^='jmawal']").val();
            list.push(param);
        });

        var kode_pekerjaan = $('#kode_pekerjaan'+index).val();
        var jam_awal = $('#jam_awal'+index).val();
        var kode_status = $('#kode_status'+index).val();
        if(jQuery.inArray(jam_akhir+'#'+kode_pekerjaan+'#'+kode_status+'#'+jam_awal,list) != -1){
            jAlert('KODE STATUS sudah dipakai untuk KODE PEKERJAAN dan JAM yang sama!','Warning');
            return false;
        }
    });
$(document).on('focusout', 'input[id^="jmawal"]' ,function() {
        var index = $(this).attr('id').replace('jmawal','');
        var total_hour = calculate_hour('jmakhir'+index,$(this).attr('id'));
        $('#totjam'+index).val(total_hour);
        var total_jam =0;
        var total_menit=0;
        var i=1;
        $("input[id^='totjam']").each(function() {
            jam = $(this).val();
            jam_menit = jam.split(':');
            jam = parseFloat(jam_menit[0]);
            menit=parseFloat(jam_menit[1]);

            total_jam +=jam;
            total_menit +=menit;              
        });

        total_menit = parseFloat(total_menit) % 60;
        minute_add = Math.floor(parseFloat(total_menit) / 60);
        total_jam = parseFloat(total_jam) + parseFloat(minute_add);
        if(total_jam <= 9){
            total_jam = "0"+total_jam;
        }
        if(total_menit <= 9){
            total_menit = "0"+total_menit;
        }
        $("#totjam").val(total_jam+":"+total_menit);
    });

    $(document).on('focusout', 'input[id^="jmakhir"]' ,function() {
        var index = $(this).attr('id').replace('jmakhir','');
        var total_hour = calculate_hour($(this).attr('id'),'jmawal'+index);
        $('#totjam'+index).val(total_hour);
        var total_jam =0;
        var total_menit=0;
        var i=1;
        $("input[id^='totjam']").each(function() {
            jam = $(this).val();
            jam_menit = jam.split(':');
            jam = parseFloat(jam_menit[0]);
            menit=parseFloat(jam_menit[1]);

            total_jam +=jam;
            total_menit +=menit;              
        });

        total_menit = parseFloat(total_menit) % 60;
        minute_add = Math.floor(parseFloat(total_menit) / 60);
        total_jam = parseFloat(total_jam) + parseFloat(minute_add);
        if(total_jam <= 9){
            total_jam = "0"+total_jam;
        }
        if(total_menit <= 9){
            total_menit = "0"+total_menit;
        }
        $("#totjam").val(total_jam+":"+total_menit);
    });
// ---- bantuan isian halaman ini ----
$(function() {
    var kosong = function(v) { v = $.trim(v); return v == '' || v == '-'; };
    var baris = function() { return $('#table-body > tr'); };
    var f = function(tr, nama) { return $(tr).find('[name="' + nama + '[]"]'); };
    var angka = function(v) { return parseFloat(String(v).replace(/\./g, '').replace(',', '.')) || 0; };
    var bekerja = function(tr) { return $.trim(f(tr, 'kode_absen').val()) == 'K'; };
    var tersimpan = function(tr) { return $(tr).find('p[id^="de-sync"]').css('display') != 'none'; };

    // Nilai baris diisi dari banyak tempat lewat .val() yang tidak memicu event, jadi ringkasan dihitung berkala.
    var deptTerakhir = null, barisTerakhir = 0;
    function ringkas() {
        var orang = {}, hk = 0, kurang = 0, simpan = 0, n = 0;
        baris().each(function() {
            var npk = f(this, 'kode_npk').val(), ada = !kosong(npk);
            var h = angka(f(this, 'jumlah_hk').val());
            var tanpaAkt = ada && bekerja(this) && kosong(f(this, 'kode_akt').val());
            var tanpaHk = ada && bekerja(this) && h == 0;
            f(this, 'kode_akt').toggleClass('kurang', tanpaAkt);
            f(this, 'jumlah_hk').toggleClass('kurang', tanpaHk);
            $(this).toggleClass('dipilih', $(this).find('input[id^="chk-box"]').prop('checked'));
            if (!ada) return;
            n++;
            orang[$.trim(npk)] = 1;
            hk += h;
            if (tanpaAkt || tanpaHk) kurang++;
            if (tersimpan(this)) simpan++;
        });
        $('#r-orang').text(Object.keys(orang).length);
        $('#r-hk').text(hk.toLocaleString('id-ID', {maximumFractionDigits: 1}));
        $('#r-kurang').text(kurang).toggleClass('perlu', kurang > 0);
        $('#r-simpan').text(simpan + ' / ' + n);

        // total lama tidak dihitung ulang setelah baris dihapus
        if (n < barisTerakhir) calculate_total();
        barisTerakhir = n;

        // kolom yang relevan mengikuti departemen mandor: 2 = teknik, 4 = pabrik
        var dept = $('#kd_dept').val();
        if (dept !== deptTerakhir) {
            deptTerakhir = dept;
            if (dept == '2' || dept == '4') tampilKolom('mesin', true);
        }
    }
    function tampilKolom(nama, ya) {
        $('[data-kolom="' + nama + '"]').prop('checked', ya);
        $('#bingkai').toggleClass('tanpa-' + nama, !ya);
    }
    $('[data-kolom]').change(function() { tampilKolom($(this).data('kolom'), this.checked); });
    // transaksi lama: buka kelompok kolom yang sudah ada isinya
    baris().each(function() {
        if (!kosong(f(this, 'kode_skb').val()) || !kosong(f(this, 'kode_barcode').val())) tampilKolom('barang', true);
        if (!kosong(f(this, 'kode_asset').val()) || angka(f(this, 'hasil_hm').val()) != 0) tampilKolom('mesin', true);
    });
    ringkas();
    setInterval(ringkas, 700);

    $('#file_path').change(function() { $('#nama-file').text(this.files.length ? this.files[0].name : 'Belum ada file'); });

    $('#cari-baris').on('input', function() {
        var q = $.trim($(this).val()).toUpperCase();
        baris().each(function() {
            $(this).toggle((f(this, 'kode_npk').val() + ' ' + f(this, 'nama_npk').val()).toUpperCase().indexOf(q) >= 0);
        });
    });

    // klik di mana saja pada isian berdaftar membuka daftarnya
    $(document).on('click', '.harian .pilih, #table-body input.primary-key[readonly]', function() {
        $(this).closest('.input-group').find('button.btn-modal').first().trigger('click');
    });
    $(document).on('mouseenter', '#table-body input[readonly]', function() { this.title = $(this).val(); });
    $(document).on('mouseenter', '#table-body .btn-sync', function() {
        this.title = tersimpan($(this).closest('tr')) ? 'Baris sudah tersimpan' : 'Simpan baris ini saja';
    });

    // judul kolom di popup; urutan sel mengikuti urutan kunci JSON (lihat js/main/global_modal.js)
    var judul = {kode_pt:'Kode', area:'Area', nama_pt:'Nama PT', npk_mandor:'NPK', no_npk:'NPK', nama:'Nama', nama_mandor:'Nama mandor', nama_jabatan:'Jabatan',
        nama_dept:'Departemen', kode_dept:'Dept', kode_blok:'Blok', bulan_tanam:'Bln tanam', tahun_tanam:'Thn tanam', tm:'TM', kode:'Kode', luas:'Luas (ha)',
        grup:'Jenis aktivitas', kode_activity:'Kode', nama_activity:'Aktivitas', satuan:'Satuan', kode_absen:'Kode', keterangan:'Keterangan',
        no_fkb:'No. SKB', tgl_fkb:'Tanggal', kode_barang:'Kode', nama_barang:'Nama barang', lokasi:'Lokasi', jumlah:'Jumlah', harga_satuan:'Harga satuan',
        kode_barcode:'Kode', kode_jenis:'Kode jenis', jenis_barang:'Jenis', nama_jenis:'Nama', tgl_register:'Transaksi'};
    var tombol = null;
    $(document).on('click', '.btn-modal', function() { tombol = $(this); });
    $(document).ajaxSuccess(function(e, xhr, set) {
        if (!tombol || set.url != tombol.attr('url') || !xhr.responseJSON || !xhr.responseJSON.data || !xhr.responseJSON.data.length) return;
        var tampil = (tombol.attr('attr-table') || '').split('#'), sembunyi = (tombol.attr('attr-hidden') || '').split('#'), h = '';
        $.each(xhr.responseJSON.data[0], function(k) {
            if ($.inArray(k, tampil) >= 0 && $.inArray(k, sembunyi) < 0) h += '<th>' + (judul[k] || k.replace(/_/g, ' ')) + '</th>';
        });
        $('#global-sel-id thead').remove();
        $('#global-sel-id').prepend('<thead><tr>' + h + '</tr></thead>');
    });
    $('#searchModal1').attr('placeholder', 'Ketik untuk mencari...').on('input', function() { $('#search_modal').trigger('click'); });

    // Samakan dengan baris pertama: yang dicentang saja, atau semua bila tidak ada yang dicentang
    $('#btn-salin').click(function() {
        var $pilih = baris().has('input[id^="chk-box"]:checked');
        var $semua = ($pilih.length ? $pilih : baris()).filter(function() { return !kosong(f(this, 'kode_npk').val()); });
        var asal = $semua.get(0);
        if (!asal || kosong(f(asal, 'kode_akt').val())) {
            jAlert('Lengkapi dulu blok, jenis dan aktivitas di baris ' + ($pilih.length ? 'pertama yang dicentang' : 'pertama') + '.', 'Warning');
            return;
        }
        var $tujuan = $semua.slice(1).filter(function() { return bekerja(this) && !tersimpan(this); });
        if (!$tujuan.length) {
            jAlert('Tidak ada baris lain yang bisa diisi. Baris yang sudah tersimpan atau tidak hadir dilewati.', 'Warning');
            return;
        }
        jConfirm('Salin blok, aktivitas dan HK ' + $.trim(f(asal, 'nama_npk').val()) + ' ke ' + $tujuan.length + ' baris lain? Blok dan aktivitas di baris itu akan diganti; HK yang sudah diisi tidak berubah.', 'Samakan baris', function(ya) {
            if (!ya) return;
            var hk = f(asal, 'jumlah_hk').autoNumeric('get');
            $tujuan.each(function() {
                var tr = this;
                $.each(['kode_lokasi', 'kode_tm', 'bulan_tanam', 'tahun_tanam', 'periode_panen', 'luas', 'jenis_akt', 'kode_akt', 'keterangan', 'nilai_hk', 'satuan'], function(i, nama) {
                    f(tr, nama).val(f(asal, nama).val());
                });
                var $hk = f(tr, 'jumlah_hk');
                if ($hk.prop('readonly')) return;
                if (angka($hk.val()) == 0) $hk.autoNumeric('set', hk);
                f(tr, 'nilai_total').autoNumeric('set', parseFloat($hk.autoNumeric('get')) * parseFloat(f(tr, 'nilai_hk').val()));
                $hk.trigger('focusout'); // batas 1 HK per orang per hari tetap diperiksa ke server
            });
            calculate_total();
        });
    });

    // Pemeriksaan sebelum Simpan semua; capture supaya jalan sebelum handler di js/main/global_proses.js
    var lanjut = false;
    document.addEventListener('click', function(e) {
        if (!e.target.closest || !e.target.closest('#btn-save') || lanjut) return;
        var tahan = function() { e.preventDefault(); e.stopImmediatePropagation(); };
        if (kosong($('#kode_pt').val()) || kosong($('#kode_mandor').val())) return; // pesan bawaan
        var tanpaNpk = baris().filter(function() { return kosong(f(this, 'kode_npk').val()); }).length;
        if (tanpaNpk) {
            tahan();
            jAlert(tanpaNpk + ' baris belum ada karyawannya. Pilih NPK-nya atau hapus barisnya.', 'Warning');
            return;
        }
        ringkas();
        var kurang = baris().has('.kurang').length;
        if (kurang) {
            tahan();
            jConfirm(kurang + ' baris belum ada aktivitas atau HK-nya. Tetap simpan?', 'Belum lengkap', function(ya) {
                if (!ya) return;
                lanjut = true;
                $('#btn-save').trigger('click');
                lanjut = false;
            });
        }
    }, true);
});
</script>
<style>
    .harian{color:#1f2a24;margin-top:12px}
    .harian .kepala{display:flex;align-items:flex-start;justify-content:space-between;gap:16px;margin-bottom:14px}
    .harian .kepala p{color:#5b6a62;margin:0}
    .harian h2{font-size:16px;font-weight:600;margin:0 0 12px}
    .harian .kotak{background:#fff;border:1px solid #dfe6e2;border-radius:10px;padding:16px 18px;margin-bottom:14px}
    .harian .kunci{background:#e7f3ec;border:1px solid #b9d8c6;color:#154d31;border-radius:8px;padding:10px 14px;margin-bottom:14px}
    .harian .petak{display:grid;grid-template-columns:minmax(150px,1fr) minmax(0,2.6fr) minmax(0,1.4fr);gap:14px 20px}
    .harian .petak.empat{grid-template-columns:repeat(4,minmax(0,1fr))}
    .harian .petak > :nth-child(4){grid-column:2}
    .harian .petak.empat > :nth-child(4){grid-column:auto}
    .harian .petak:not(.empat) > :nth-child(5){grid-column:1;grid-row:2}
    .harian .isian > label{display:block;font-weight:600;font-size:13px;margin:0 0 5px}
    .harian .isian > label em{font-style:normal;font-weight:400;font-size:12px;color:#8a5a00}
    .harian .form-control,.harian .input-group{margin:0 !important;width:100%}
    .harian .isian > .input-group + .form-control,.harian .isian > #no_npk4 + .form-control{margin-top:6px !important}
    .harian .datetime{text-align:left !important}
    .harian .pilih:not([disabled]){background:#fff;cursor:pointer}
    .harian .pasangan{display:grid;grid-template-columns:150px minmax(0,1fr);gap:8px}
    .harian .opsi{display:flex;gap:6px}
    .harian .opsi label,.harian .kolom label{margin:0;font-weight:400;cursor:pointer;position:relative}
    .harian .opsi input,.harian .kolom input{position:absolute;opacity:0;margin:0}
    .harian .opsi label span,.harian .kolom label span{display:block;padding:7px 14px;border:1px solid #cfd9d3;border-radius:8px;background:#fff;font-size:13px}
    .harian .opsi input:checked + span{background:#1f6b45;border-color:#1f6b45;color:#fff}
    .harian .opsi input:focus-visible + span,.harian .kolom input:focus-visible + span{outline:2px solid #e0a100;outline-offset:2px}
    .harian .finger{margin-top:14px;font-size:13px}
    .harian .finger summary{cursor:pointer;color:#1f6b45}
    .harian .finger > div{display:flex;flex-wrap:wrap;align-items:center;gap:10px;margin-top:10px}
    .harian .finger label.btn{margin:0}
    .harian #file_path{position:absolute;width:1px;height:1px;opacity:0}
    .harian .merah{color:#b3382c}
    .harian #blok-key[style*="block"]~form #table-body input.form-control{background:#f1f4f2;border-color:#dfe6e2}
    .harian #btn-batal{background:#fff !important;border-color:#cfd8d3 !important;color:#1f2a24 !important}

    .harian .alat{display:flex;flex-wrap:wrap;align-items:center;gap:8px;margin-bottom:12px}
    .harian .alat .btn,.harian .aksi .btn{margin:0}
    .harian .kolom{display:flex;align-items:center;flex-wrap:wrap;gap:6px;flex-basis:100%;font-size:13px;color:#5b6a62}
    .harian .kolom label span{padding:5px 11px;border-radius:15px;font-size:12px;color:#1f2a24}
    .harian .kolom input:checked + span{background:#e7f3ec;border-color:#1f6b45;color:#154d31}
    .harian .cari{position:relative;width:200px;margin-left:auto}
    .harian .cari .fa{position:absolute;left:11px;top:11px;color:#5b6a62;z-index:1}
    .harian .cari input{padding-left:31px}
    .harian .catatan{margin:10px 0 0;font-size:12px;color:#5b6a62}

    .harian .gulung{max-height:62vh;min-height:180px;overflow:auto;border:1px solid #dfe6e2;border-radius:8px;margin:0}
    #tabel-harian{border-collapse:separate;border-spacing:0;width:auto;min-width:100%}
    #tabel-harian > thead > tr > th{position:sticky;top:29px;z-index:3;background:#eef3f0;border:0;border-bottom:1px solid #cfd9d3;padding:7px 8px;font-size:12px;font-weight:600;white-space:nowrap}
    #tabel-harian > thead > tr.grup > th{top:0;height:29px;background:#1f6b45;color:#fff;padding:5px 8px;border-right:1px solid #4d8c6b;border-bottom:0}
    #tabel-harian > tbody > tr > td{padding:5px 6px;border:0;border-bottom:1px solid #edf1ef;background:#fff;vertical-align:middle}
    #tabel-harian > tbody > tr:hover > td{background:#f5faf7}
    #tabel-harian tr.dipilih > td{background:#fdf8e8}
    #tabel-harian tr:not(.grup) > :nth-child(-n+4){position:sticky;z-index:2}
    #tabel-harian thead tr:not(.grup) > :nth-child(-n+4),#tabel-harian thead tr.grup > :first-child{z-index:5}
    #tabel-harian tr.grup > :first-child{left:0}
    #tabel-harian tr:not(.grup) > :nth-child(1){left:0;width:34px;min-width:34px;text-align:center}
    #tabel-harian tr:not(.grup) > :nth-child(2){left:34px;width:56px;min-width:56px;text-align:center}
    #tabel-harian tr:not(.grup) > :nth-child(3){left:90px;width:152px;min-width:152px}
    #tabel-harian tr:not(.grup) > :nth-child(4){left:242px;width:204px;min-width:204px;border-right:1px solid #cfd9d3}
    #tabel-harian td .form-control{height:34px;padding:5px 8px;font-size:13px}
    #tabel-harian td .input-group{display:flex;flex-wrap:nowrap}
    #tabel-harian td .input-group-btn{width:auto;flex:none}
    body.siap-app #tabel-harian td .input-group-btn > .btn{height:34px;padding:5px 9px}
    #tabel-harian td .primary-key[readonly]:not([disabled]){background:#fff;cursor:pointer}
    #tabel-harian td > .form-control[readonly]{background:transparent;border-color:transparent;box-shadow:none}
    #tabel-harian [name="kode_npk[]"]{width:104px !important}
    #tabel-harian [name="nama_npk[]"]{width:190px !important;text-overflow:ellipsis}
    #tabel-harian [name="kode_lokasi[]"]{width:88px !important}
    #tabel-harian [name="jenis_akt[]"]{width:130px !important}
    #tabel-harian [name="keterangan[]"]{width:250px !important;text-overflow:ellipsis}
    #tabel-harian [name="kode_absen[]"]{width:44px !important}
    #tabel-harian [name="jumlah_hk[]"],#tabel-harian [name="satuan[]"]{width:60px !important}
    #tabel-harian [name="fisik_hk[]"]{width:80px !important}
    #tabel-harian [name="masuk[]"],#tabel-harian [name="pulang[]"]{width:66px !important}
    #tabel-harian [name="kode_skb[]"]{width:210px !important}
    #tabel-harian .kurang{border-color:#d98a00 !important;box-shadow:inset 0 0 0 1px #d98a00}
    .tanpa-tambahan .k-tambahan,.tanpa-barang .k-barang,.tanpa-mesin .k-mesin,
    .tanpa-tambahan tr:not(.grup) > :nth-child(n+17):nth-child(-n+22),
    .tanpa-barang tr:not(.grup) > :nth-child(n+23):nth-child(-n+25),
    .tanpa-mesin tr:not(.grup) > :nth-child(n+26){display:none}
    /* tombol simpan per baris: warna dasar diatur js/main/global_component.js (merah = belum, hijau = tersimpan) */
    #tabel-harian .btn-sync{background-color:#c77700 !important;border:0;color:#fff;width:32px;height:30px;padding:0;margin:0}
    #tabel-harian .btn-sync[style*="0, 153, 0"],#tabel-harian .btn-sync[style*="009900"]{background-color:#1f6b45 !important;opacity:1}
    #tabel-harian .btn-sync .fa-rotate-right:before{content:"\f0c7"}
    #tabel-harian .btn-sync .fa-refresh:before{content:"\f00c"}

    .harian .bilah{position:sticky;bottom:0;z-index:20;display:flex;flex-wrap:wrap;align-items:center;justify-content:space-between;gap:10px 20px;background:#fff;border:1px solid #cfd9d3;border-radius:10px;padding:10px 16px;box-shadow:0 -3px 12px rgba(21,77,49,.1)}
    .harian .angka{display:flex;flex-wrap:wrap;align-items:flex-end;gap:6px 22px}
    .harian .angka small,.harian .angka label{display:block;font-size:12px;font-weight:400;color:#5b6a62;margin:0}
    .harian .angka b{font-size:17px;font-weight:600;line-height:26px}
    .harian .angka b.perlu{color:#a85f00}
    .harian #total{border:0;background:none;padding:0;width:170px;font-size:20px;line-height:26px;font-weight:700;color:#154d31;text-align:left;box-shadow:none}
    .harian .aksi{display:flex;flex-wrap:wrap;gap:8px}

    #global-modal .modal-dialog{width:auto;max-width:820px;margin:30px auto}
    #global-sel-id thead tr{display:table-row !important;cursor:default}
    #global-sel-id thead th{position:sticky;top:0;background:#eef3f0;font-size:12px;white-space:nowrap}
    @media (max-width:900px){
        .harian .petak,.harian .petak.empat{grid-template-columns:minmax(0,1fr)}
        .harian .petak > :nth-child(n){grid-column:auto !important;grid-row:auto !important}
        #tabel-harian tr > :nth-child(n){left:auto !important}
        #tabel-harian tr:not(.grup) > :nth-child(-n+4){position:static}
        #tabel-harian thead tr:not(.grup) > :nth-child(-n+4){position:sticky}
        .harian .kepala{flex-direction:column}
        .harian .bilah{position:static}
        .harian .cari{width:100%}
        #global-modal .modal-dialog{margin:10px}
    }
    @media (max-width:520px){.harian .pasangan{grid-template-columns:minmax(0,1fr)}.harian .kotak{padding:12px}}
</style>
<?php
$isi = function ($v) { return isset($v) ? htmlspecialchars(trim($v), ENT_QUOTES) : ''; };
$terkunci = isset($h_flag) && $h_flag == '2';
$ho = isset($lokasi) && $lokasi == 1;
?>
<div class="harian">
    <div class="kepala">
        <div>
            <p>Pilih PT, tanggal dan mandor. Anggota mandor dimuat otomatis, lalu isi blok, aktivitas dan HK-nya.</p>
        </div>
        <a class="btn btn-default" href="<?php echo site_url('payroll/detail_transaksi_harian'); ?>"><i class="fa fa-list"></i> Daftar transaksi</a>
    </div>
    <div id="blok-key" class="kunci" style="display:<?php echo $terkunci ? 'block' : 'none'; ?>;">
        <i class="fa fa-lock"></i> Transaksi sudah disimpan dan terkunci. Klik <b>Batal simpan</b> di bawah bila ingin mengubahnya.
    </div>
    <div class="backdrop"></div><div class="modals"><img src="<?php echo base_url();?>/img/loading.gif" alt="" title="" /></div>
    <form role="form" method="POST" action="<?php echo site_url('payroll/proses_harian_karyawan'); ?>" class="form-submit" name="" sync="sync">
        <div id="top-modul" style="display:none;">
            <input id="modul" value="trans"/>
            <input id="h_flag" value="<?php echo isset($h_flag) ? $isi($h_flag) : '1'; ?>"/>
            <input id="method" name="method" value="insert:all"/>
            <input id="u_delete" value="<?php echo site_url("payroll/trans_penilaian_karya"); ?>">
            <input id="user" value="<?php echo $this->session->userdata['logged_in']['iduser']; ?>">
            <input id="month" value="<?php echo date("m"); ?>">
            <input id="year" value="<?php echo date("Y"); ?>">
        </div>

        <section class="kotak" id="head-modul">
            <div class="petak">
                <div class="isian">
                    <label>Domisili</label>
                    <div class="opsi" role="radiogroup" aria-label="Domisili">
                        <label><input <?php echo $disabled; ?> type="radio" name="optionLokasi" id="optionLokasi1" value="1"<?php echo $ho ? ' checked' : ''; ?>><span>HO</span></label>
                        <label><input <?php echo $disabled; ?> type="radio" name="optionLokasi" id="optionLokasi2" value="2"<?php echo $ho ? '' : ' checked'; ?>><span>Site</span></label>
                    </div>
                </div>
                <div class="isian">
                    <label for="kode_pt">PT / Site <em>wajib</em></label>
                    <div class="pasangan">
                        <div class="input-group">
                            <input class="form-control pilih" id="kode_pt" name="kode_pt" readonly="readonly" placeholder="Kode" value="<?php echo $isi(@$kode_pt); ?>">
                            <span class="input-group-btn">
                                <button <?php echo $disabled; ?> id="btn-pt" class="btn btn-default btn-modal" type="button" aria-label="Pilih PT / Site" url="<?php echo site_url('accounting/list_site'); ?>" label="PT/SITE" attr-option="1" attr-table="kode_pt#no_lokasi#area#nama_pt#option_level" attr-hidden="no_lokasi#option_level" attr-target="site_list" >
                                    <i class="fa fa-search"></i>
                                </button>
                            </span>
                        </div>
                        <input class="form-control" readonly="readonly" tabindex="-1" id="nama_pt" placeholder="Nama PT" aria-label="Nama PT" value="<?php if(isset($site['nama_pt'])){ echo $isi($site_fullname." - ".$site['nama_pt']); } ?>">
                    </div>
                </div>
                <div class="isian">
                    <label for="tgl_register">Tanggal <em>wajib</em></label>
                    <input id="tgl_register" name="tgl_register" class="form-control datetime" value="<?php echo isset($tgl_register) ? $isi($tgl_register) : date('d/m/Y'); ?>" <?php echo $disabled; ?>/>
                </div>
                <div class="isian">
                    <label for="kode_mandor">Mandor <em>wajib</em></label>
                    <div class="pasangan">
                        <div class="input-group">
                            <input class="form-control pilih" id="kode_mandor" name="kode_mandor" placeholder="NPK" value="<?php echo $isi(@$kode_mandor); ?>" readonly="readonly">
                            <span class="input-group-btn">
                                <button <?php echo $disabled; ?> id="btn-npk" class="btn btn-default btn-modal" type="button" aria-label="Pilih mandor" url="<?php echo site_url('payroll/list_kemandoran'); ?>" label="Pilih mandor" attr-required="#kode_pt,input[id^='optionLokasi']:checked,#tgl_register" attr-coloumn="kode_pt#optionLokasi" attr-table="npk_mandor#nama#kode_dept#nama_departemen#status_gaji#mandor" attr-hidden="#kode_dept#nama_departemen#status_gaji#mandor" attr-target="list_mandor" attr-param="status_gaji=2">
                                    <i class="fa fa-search"></i>
                                </button>
                            </span>
                        </div>
                        <input class="form-control n_need" readonly="readonly" tabindex="-1" id="nama_mandor" placeholder="Nama mandor" aria-label="Nama mandor" value="<?php echo $isi(@$nama_mandor); ?>">
                    </div>
                    <input type="hidden" id="kd_dept" name="kd_dept" value="<?php echo $isi(@$kode_dept); ?>">
                </div>
                <div class="isian">
                    <label for="nama_gaji">Jenis upah</label>
                    <input id="status_gaji" name="status_gaji" value="<?php echo $isi(@$status_gaji); ?>" style="display:none;"/>
                    <input id="nama_gaji" name="nama_gaji" class="form-control" tabindex="-1" value="<?php echo $isi(@$nama_gaji); ?>" placeholder="Dari mandor" readonly="readonly"/>
                </div>
                <div class="isian">
                    <label for="nama_lokasi">Departemen</label>
                    <input id="lokasi" name="lokasi" value="<?php echo $isi(@$kode_dept); ?>" style="display:none;">
                    <input class="form-control" readonly="readonly" tabindex="-1" id="nama_lokasi" name="nama_lokasi" placeholder="Dari mandor" value="<?php echo $isi(@$nama_dept); ?>">
                </div>
            </div>
            <details class="finger">
                <summary>Isi absen dari file finger print (opsional)</summary>
                <div>
                    <label class="btn btn-default"><i class="fa fa-file-excel-o"></i> Pilih file Excel
                        <input id="file_path" name="file_path" type="file" accept=".xls,.xlsx">
                    </label>
                    <span id="nama-file">Belum ada file</span>
                    <button <?php echo $disabled; ?> id="btn-fingerprint" type="button" class="btn btn-primary"><i class="fa fa-upload"></i> Proses absen</button>
                </div>
            </details>
        </section>

        <section class="kotak">
            <div class="alat">
                <button <?php echo $disabled; ?> id="btn-proses" type="button" class="btn btn-primary" url="<?php echo site_url('payroll/proses_nilai'); ?>"><i class="fa fa-users"></i> Muat anggota</button>
                <button <?php echo $disabled; ?> id="btn-add-row" type="button" class="btn btn-default"><i class="fa fa-plus"></i> Tambah baris</button>
                <button <?php echo $disabled; ?> id="btn-salin" type="button" class="btn btn-default" title="Salin blok, aktivitas dan HK dari baris pertama ke baris lain. Centang baris tertentu bila tidak semuanya."><i class="fa fa-copy"></i> Samakan dengan baris pertama</button>
                <button <?php echo $disabled; ?> id="btn-hapus" type="button" class="btn btn-default merah" attr-coloumn="kode_pt" attr-data="#kode_pt,#kode_mandor,#tgl_register" title="Hapus baris yang dicentang"><i class="fa fa-trash-o"></i> Hapus baris</button>
                <div class="cari"><i class="fa fa-search"></i><input type="search" id="cari-baris" class="form-control tetap-aktif" placeholder="Cari nama / NPK" aria-label="Cari baris"></div>
                <div class="kolom tetap-aktif" role="group" aria-label="Kolom yang ditampilkan">
                    <span>Kolom:</span>
                    <label><input type="checkbox" class="tetap-aktif" data-kolom="tambahan" checked><span>Upah tambahan</span></label>
                    <label><input type="checkbox" class="tetap-aktif" data-kolom="barang"><span>Barang / SKB</span></label>
                    <label><input type="checkbox" class="tetap-aktif" data-kolom="mesin"><span>Asset, HM &amp; jam</span></label>
                </div>
            </div>
            <div class="table-responsive gulung tanpa-barang tanpa-mesin" id="bingkai">
                <table class="table" id="tabel-harian">
                    <thead>
                        <tr class="grup">
                            <th colspan="4">Karyawan</th>
                            <th colspan="5">Pekerjaan</th>
                            <th colspan="7">Absen &amp; hasil kerja</th>
                            <th colspan="6" class="k-tambahan">Upah tambahan &amp; potongan (Rp)</th>
                            <th colspan="3" class="k-barang">Pemakaian barang</th>
                            <th colspan="7" class="k-mesin">Asset, HM &amp; jam kerja alat</th>
                        </tr>
                        <tr>
                            <th><input <?php echo $disabled; ?> type="checkbox" id="check-all-a" aria-label="Centang semua baris"/></th>
                            <th title="Oranye = belum disimpan, hijau = tersimpan">Simpan</th>
                            <th>NPK</th>
                            <th>Nama</th>
                            <th><div id="judul_lokasi">Blok</div><div id="judul_lokasi2" style="display:none;">Station</div></th>
                            <th>TM</th>
                            <th>Jenis</th>
                            <th>Aktivitas</th>
                            <th>Keterangan</th>
                            <th>Absen</th>
                            <th>HK</th>
                            <th>Nilai HK (Rp)</th>
                            <th>Hasil</th>
                            <th>Satuan</th>
                            <th>Masuk</th>
                            <th>Pulang</th>
                            <th>Lembur</th>
                            <th>Premi</th>
                            <th>Puding</th>
                            <th>T. Jabatan</th>
                            <th>T. Makan</th>
                            <th>Pinalti</th>
                            <th>No. SKB</th>
                            <th>Kode barang</th>
                            <th>Jumlah</th>
                            <th>No. Asset</th>
                            <th>HM awal</th>
                            <th>HM akhir</th>
                            <th>Hasil HM</th>
                            <th>Jam awal</th>
                            <th>Jam akhir</th>
                            <th>Total jam</th>
                        </tr>
                    </thead>
                    <tbody id="table-body">
                        <?php if (isset($countDetail) && $countDetail > 0) { ?>
                        <?php 
                            foreach ($detail as $key => $value) { 
                                $flag = $value->flag;
                                $f1 = "";
                                $f2 = "display:none;";
                                $c = 'style="background-color:#CC0000"';
                                if ($flag == '2') {
                                    $c = 'style="background-color:#009900"';
                                    $f1 = "display:none";
                                    $f2 = "";
                                }

                                if(trim($value->tm) == '-2'){
                                    $tm = 'TBM 1';
                                }else if(trim($value->tm) == '-1'){
                                    $tm = 'TBM 2';
                                }else if(trim($value->tm) == '0'){
                                    $tm = 'TBM 3';
                                }else{
                                    $tm = 'TM '.$value->tm;
                                }

                                if($nama_dept =='BIBITAN'){
                                    $tm="";
                                }
                        ?>
                        <tr index="<?php echo $key; ?>">
                            <td>
                                <input <?php echo $disabled; ?> id="chk-box<?php echo $key; ?>" type="checkbox"/>
                                <div id="flag<?php echo $key; ?>" value="<?php echo $value->flag; ?>" class="flag"></div>
                            </td>
                            <td> 
                                <button <?php echo $disabled; ?> id="btn-sync<?php echo $key; ?>" type="button" class="btn btn-sync btn-sm" attr-coloumn="kode_pt#kode_ppb#tgl_transaksi" attr-data="#head-modul :input" <?php echo $c; ?>>
                                    <p id="sync<?php echo $key; ?>" class="fa  fa-rotate-right" style="margin:0 0 0px;<?php echo $f1; ?>"></p>
                                    <p id="de-sync<?php echo $key; ?>" class="fa  fa-refresh" style="margin:0 0 0px;<?php echo $f2; ?>" ></p>
                                </button>
                            </td>
                            <td>
                                <div class="input-group custom-search-form">
                                    <input readonly id="kode_npk<?php echo $key; ?>" name="kode_npk[]" class="form-control primary-key" style="width:120px;"  value="<?php echo $value->no_npk; ?>">
                                    <input id="kode_hiddena<?php echo $key; ?>" name="kode_hiddena[]" class="hidden-key form-control" value="<?php echo $value->no_npk; ?>" style="display:none;">
                                    <span class="input-group-btn">
                                        <button <?php echo $disabled; ?> id="btn-npk<?php echo $key; ?>" class="btn btn-default btn-modal button-disabled" type="button" url="<?php echo site_url('payroll/get_biodata'); ?>" label="List NPK"  attr-required="#kode_pt,#tgl_register" attr-coloumn="kode_pt#tgl_register"  attr-table="no_npk#nama#mandor_asal#t_jabatan#t_makan#t_transport" attr-hidden="mandor_asal#t_jabatan#t_makan#t_transport" attr-param="is_kemandoran=1&tgl_keluar=null" attr-target="list_npk<?php echo $key; ?>">
                                                <i class="fa fa-chevron-down"></i>
                                        </button>
                                    </span>
                                    <input id="mandor_asal<?php echo $key; ?>" name="mandor_asal[]" class="form-control" style="display:none;" value="<?php echo $value->mandor_asal; ?>">
                                </div>
                            </td>
                            <td><input readonly id="nama_npk<?php echo $key; ?>" name="nama_npk[]" class="form-control" type="text" style="width:318px;" value="<?php echo $value->nama; ?>"/></td>
                            <td>
                                <div class="input-group custom-search-form">
                                    <input readonly id="kode_lokasi<?php echo $key; ?>" name="kode_lokasi[]" class="form-control primary-key" style="width:75px;"  value="<?php echo $value->kode_blok; ?>">
                                    <input id="kode_hiddenb<?php echo $key; ?>" name="kode_hiddenb[]" class="hidden-key form-control" value="<?php echo $value->kode_blok; ?>" style="display:none;">
                                    <span class="input-group-btn">
                                        <button <?php echo $disabled; ?> id="btn-lokasi<?php echo $key; ?>" class="btn btn-default btn-modal button-disabled" type="button" url="<?php echo site_url('landclear/list_master_blok'); ?>" label="List Blok"  attr-required="#kode_pt,#nama_lokasi" attr-coloumn="kode_pt#nama_lokasi"  attr-table="kode_blok#bulan_tanam#tahun_tanam#tm#periode_panen#kode#nama#luas"  attr-hidden="periode_panen" attr-target="list_blok<?php echo $key; ?>" attr-option="3">
                                                <i class="fa fa-chevron-down"></i>
                                        </button>
                                    </span>
                                </div>
                            </td>
                            <td>
                                <input readonly id="kode_tm<?php echo $key; ?>" name="kode_tm[]" class="form-control" type="text" style="width:70px;" value="<?php echo $tm; ?>"/>
                                <input readonly id="kode_hiddend<?php echo $key; ?>" name="kode_hiddend[]" type="text" style="display:none;" value="<?php echo $value->tm; ?>"/>
                                <input type="text" id="bulan_tanam<?php echo $key; ?>" name="bulan_tanam[]" style="display:none;" value="<?php echo $value->bulan_tanam; ?>"/>
                                <input type="text" id="tahun_tanam<?php echo $key; ?>" name="tahun_tanam[]" style="display:none;" value="<?php echo $value->tahun_tanam; ?>"/>
                            </td>
                            <td>
                                <div class="input-group custom-search-form">
                                    <input readonly id="jenis_akt<?php echo $key; ?>" name="jenis_akt[]" class="form-control primary-key" style="width:110px;"  value="<?php echo $value->jenis_act; ?>">
                                      <span class="input-group-btn">
                                        <button <?php echo $disabled; ?> id="btn-jenis-akt<?php echo $key; ?>" class="btn btn-default btn-modal button-disabled" type="button" url="<?php echo site_url('payroll/list_jenis_aktivitas'); ?>" label="List Jenis Aktivitas"  attr-required="#kode_pt"   attr-table="grup"  attr-target="list_jenis_aktivitas<?php echo $key; ?>">
                                                <i class="fa fa-chevron-down"></i>
                                        </button>
                                    </span>
                                </div>
                            </td>
                            <td>
                                <div class="input-group custom-search-form">
                                    <input readonly id="kode_akt<?php echo $key; ?>" name="kode_akt[]" class="form-control primary-key" style="width:110px;"  value="<?php echo $value->kode_activity; ?>">
                                    <input id="kode_hiddenc<?php echo $key; ?>" name="kode_hiddenc[]" class="hidden-key form-control" value="<?php echo $value->kode_activity; ?>" style="display:none;">
                                    <span class="input-group-btn">
                                        <button <?php echo $disabled; ?> id="btn-akt<?php echo $key; ?>" class="btn btn-default btn-modal button-disabled" type="button" url="<?php echo site_url('payroll/list_aktivitas'); ?>" label="List Aktivitas"  attr-required="#kode_pt,#jenis_akt<?php echo $key; ?>" attr-coloumn="kode_pt#jenis_akt<?php echo $key; ?>"  attr-table="kode_activity#nama_activity#satuan#level#nilai_hk#nama_akumulasi" attr-hidden="nilai_hk#level#nama_akumulasi" attr-target="list_aktivitas<?php echo $key; ?>" attr-option="2">
                                                <i class="fa fa-chevron-down"></i>
                                        </button>
                                    </span>
                                </div>
                            </td>
                            <td><input readonly id="keterangan<?php echo $key; ?>" name="keterangan[]" class="form-control" type="text" style="width:420px;" value="<?php echo $value->nama_pekerjaan; ?>"/></td>
                            <td>
                                <div class="input-group custom-search-form">
                                    <input readonly id="kode_absen<?php echo $key; ?>" name="kode_absen[]" class="form-control primary-key" style="width:40px;"  value="<?php echo $value->kode_absen; ?>">
                                    <span class="input-group-btn">
                                        <button <?php echo $disabled; ?> id="btn-absen<?php echo $key; ?>" class="btn btn-default btn-modal button-disabled" type="button" url="<?php echo site_url('payroll/list_absensi'); ?>" label="List Absensi"  attr-required="#kode_pt" attr-coloumn="kode_pt"  attr-table="kode_absen#keterangan" attr-target="list_absen<?php echo $key; ?>">
                                                <i class="fa fa-chevron-down"></i>
                                        </button>
                                    </span>
                                </div>
                            </td>
                            <td>
                                <input <?php echo $disabled; ?> id="jumlah_hk<?php echo $key; ?>" name="jumlah_hk[]" class="form-control number-field" type="text" style="width:50px;" value="<?php echo $value->hk; ?>"/>
                                <input id="total_hk<?php echo $key; ?>" name="total_hk[]" style="display:none" value="0"/>
                            </td>
                            <td>
                                <input readonly id="nilai_total<?php echo $key; ?>" name="nilai_total[]" class="form-control number-field" type="text" style="width:100px;" value="<?php echo $value->nilai_hk; ?>"/>
                                <input type="text" id="nilai_hk<?php echo $key; ?>" name="nilai_hk[]" style="display:none"  value="<?php echo $value->hk_asli; ?>"/>
                            </td>
                            <td><input <?php echo $disabled; ?> id="fisik_hk<?php echo $key; ?>" name="fisik_hk[]" class="form-control number-field" type="text" style="width:50px;" value="<?php echo $value->fisik_hasil; ?>"/></td>
                            <td><input readonly id="satuan<?php echo $key; ?>" name="satuan[]" class="form-control number-field" type="text" style="width:50px;" value="<?php echo $value->satuan; ?>"/></td>
                            <td><input <?php echo $disabled; ?> id="masuk<?php echo $key; ?>" name="masuk[]" class="form-control number-field" type="text" style="width:60px;" value="<?php echo $value->jam_masuk; ?>"/></td>
                            <td><input <?php echo $disabled; ?> id="pulang<?php echo $key; ?>" name="pulang[]" class="form-control number-field" type="text" style="width:60px;" value="<?php echo $value->jam_keluar; ?>"/></td>
                            <td><input <?php echo $disabled; ?> id="nilai_lembur<?php echo $key; ?>" name="nilai_lembur[]" class="form-control number-field" type="text" style="width:100px;" value="<?php echo $value->lembur; ?>"/></td>
                            <td><input <?php echo $disabled; ?> id="nilai_premi<?php echo $key; ?>" name="nilai_premi[]" class="form-control number-field" type="text" style="width:100px;" value="<?php echo $value->premi; ?>"/></td>
                            <td><input <?php echo $disabled; ?> id="nilai_puding<?php echo $key; ?>" name="nilai_puding[]" class="form-control number-field" type="text" style="width:100px;" value="<?php echo $value->puding; ?>"/></td>
                            <td>
                                <input <?php echo $disabled; ?> id="nilai_jabatan<?php echo $key; ?>" name="nilai_jabatan[]" class="form-control number-field" type="text" style="width:100px;" value="<?php echo $value->t_jabatan; ?>"/>
                               
                                <input id="nilai_transport<?php echo $key; ?>" name="nilai_transport[]" type="text" style="display:none;" value="<?php echo $value->t_transport; ?>"/>
                            </td>
                            <td>                                
                                <input <?php echo $disabled; ?> id="nilai_makan<?php echo $key; ?>" name="nilai_makan[]" class="form-control number-field" style="width:100px;" type="text"  value="<?php echo $value->t_makan; ?>"/>
                            </td>
                            <td><input <?php echo $disabled; ?> id="nilai_pinalti<?php echo $key; ?>" name="nilai_pinalti[]" class="form-control number-field" type="text" style="width:100px;" value="<?php echo $value->pinalti; ?>"/></td>
                            <td>
                                <div class="input-group custom-search-form">
                                    <input readonly id="kode_skb<?php echo $key; ?>" name="kode_skb[]" class="form-control primary-key" style="width:300px;"  value="<?php echo $value->no_fkb; ?>">
                                    <span class="input-group-btn">
                                        <button <?php echo $disabled; ?> id="btn-skb<?php echo $key; ?>" class="btn btn-default btn-modal button-disabled" type="button" url="<?php echo site_url('inventory/list_skb_for_lhm'); ?>" label="List SKB"  attr-required="#kode_pt" attr-coloumn="kode_pt"  attr-table="no_fkb#tgl_fkb#keterangan" attr-target="list_skb<?php echo $key; ?>">
                                                <i class="fa fa-chevron-down"></i>
                                        </button>
                                    </span>
									
                                </div>
                            </td>
                            <td>
                                <div class="input-group custom-search-form">
                                    <input readonly id="kode_barcode<?php echo $key; ?>" name="kode_barcode[]" class="form-control primary-key" style="width:100px;"  value="<?php echo $value->kode_barcode; ?>">
                                    <span class="input-group-btn">
                                        <button id="btn-barcode<?php echo $key; ?>" class="btn btn-default btn-modal button-disabled" type="button" url="<?php echo site_url('inventory/get_skb_detail_list'); ?>" label="List Barcode"  attr-required="#kode_pt" attr-coloumn="kode_pt#kode_skb<?php echo $key; ?>"  attr-table="kode_barang#nama_barang#satuan#lokasi#jumlah#harga_satuan" attr_param="" attr-target="list_barcode<?php echo $key; ?>">
                                                <i class="fa fa-chevron-down"></i>
                                        </button>
                                    </span>
									<input type="hidden" id="harganya<?php echo $key; ?>" name="harga[]" value="<?php echo $value->harga; ?>">
                                </div>
                            </td>
                            <td><input <?php echo $disabled; ?> id="fisik_barang<?php echo $key; ?>" name="fisik_barang[]" class="form-control number-field" type="text" style="width:60px;" value="<?php echo $value->fisik_barang; ?>"/>
                                <input <?php echo $disabled; ?> type="hidden" id="periode_panen<?php echo $key; ?>" name="periode_panen[]" class="form-control number-field" style="width:180px;" value="<?php echo $value->periode_panen; ?>"/>
                                  <input <?php echo $disabled; ?> type="hidden" id="luas<?php echo $key; ?>" name="luas[]" class="form-control number-field" style="width:180px;" value="<?php echo $value->luas; ?>"/></td>
                            <td><div class="input-group custom-search-form">
                                        <input class="form-control" style="width:100px;" id="kode_asset<?php echo $key; ?>" name="kode_asset[]" value="<?php if(isset($value->no_asset)){ echo $value->no_asset; } ?>" readonly="readonly">
                                        <span class="input-group-btn">
                                            <button <?php echo $disabled; ?> id="btn-asset<?php echo $key; ?>" class="btn btn-default btn-modal " type="button" url="<?php echo site_url('inventory/list_barang_asset'); ?>" label="LIST ASSET" attr-required="#kode_pt" attr-coloumn="kode_pt" attr-table="kode_barcode#nama_barang" attr-target="list_asset" attr-param="dept=2">
                                                <i class="fa fa-chevron-down"></i>
                                            </button>
                                        </span>
                                        
                                    </div></td>
                            <td align="right"><input type="text" id="hmawal<?php echo $key; ?>" name="hm_awal[]" class="form-control number-field" value="<?php echo $value->hm_awal; ?>" style="width:100px;" <?php echo $readonly; ?>></td>
                            <td align="right"><input type="text" id="hmakhir<?php echo $key; ?>" name="hm_akhir[]" class="form-control number-field" value="<?php echo $value->hm_akhir; ?>" style="width:100px;" <?php echo $readonly; ?>></td>
                            <td align="right"><input type="text" id="hasilhm<?php echo $key;?>" name="hasil_hm[]" class="form-control number-field" value="<?php echo $value->hasil_hm; ?>" style="width:100px;" readonly></td>
                            <td align="right"><input type="text" id="jmawal<?php echo $key;?>" name="jam_awal[]" class="form-control primary-key posted" value="<?php echo $value->jam_awal; ?>" style="width:100px;" <?php echo $readonly; ?>></td>
                            <td align="right"><input type="text" id="jmakhir<?php echo $key;?>" name="jam_akhir[]" class="form-control" value="<?php echo $value->jam_akhir; ?>" style="width:100px;" <?php echo $readonly; ?>></td>
                            <td align="right"><input type="text" id="totjam<?php echo $key;?>" name="total_jam[]" class="form-control number-field" value="<?php echo $value->tot_jam; ?>" style="width:100px;" readonly></td>
                        </tr>   
                        <?php } ?>
                        <?php }else{ ?>
                        <tr index="0">
                            <td>
                                <input id="chk-box0" type="checkbox"/>
                                <div id="flag0" value="1" class="flag"></div>
                            </td>
                            <td> 
                                <button id="btn-sync0" type="button" class="btn btn-sync btn-sm" attr-coloumn="kode_pt#kode_npk2#tgl_register#lokasi#status_gaji#kode_npk0#kode_lokasi0#kode_tm0#kode_akt0" attr-data="#head-modul :input" is-lock="no">
                                    <p id="sync0" class="fa  fa-rotate-right" style="margin:0 0 0px;"></p>
                                    <p id="de-sync0" class="fa  fa-refresh" style="margin:0 0 0px;display:none;" ></p>
                                </button>
                            </td>
                            <td>
                                <div class="input-group custom-search-form">
                                    <input readonly id="kode_npk0" name="kode_npk[]" class="form-control primary-key" style="width:120px;"  value="-">
                                    <input id="kode_hiddena0" name="kode_hiddena[]" class="hidden-key form-control" value="-" style="display:none;">
                                    <span class="input-group-btn">
                                        <button id="btn-npk0" class="btn btn-default btn-modal button-disabled" type="button" url="<?php echo site_url('payroll/get_biodata'); ?>" label="List NPK"  attr-required="#kode_pt,#tgl_register" attr-coloumn="kode_pt#tgl_register"  attr-table="no_npk#nama#mandor_asal#t_jabatan#t_makan#t_transport" attr-hidden="mandor_asal#t_jabatan#t_makan#t_transport" attr-param="is_kemandoran=1&tgl_keluar=null" attr-target="list_npk0">
                                                <i class="fa fa-chevron-down"></i>
                                        </button>
                                    </span>
                                    <input id="mandor_asal0" name="mandor_asal[]" class="form-control" style="display:none;">
                                </div>
                            </td>
                            <td><input readonly id="nama_npk0" name="nama_npk[]" class="form-control" type="text" style="width:318px;" value="-"/></td>
                            <td>
                                <div class="input-group custom-search-form">
                                    <input readonly id="kode_lokasi0" name="kode_lokasi[]" class="form-control primary-key" style="width:75px;"  value="-">
                                    <input id="kode_hiddenb0" name="kode_hiddenb[]" class="hidden-key form-control" value="-" style="display:none;">
                                    <span class="input-group-btn">
                                        <button id="btn-lokasi0" class="btn btn-default btn-modal button-disabled" type="button" url="<?php echo site_url('landclear/list_master_blok'); ?>" label="List Blok"  attr-required="#kode_pt,#nama_lokasi" attr-coloumn="kode_pt#nama_lokasi"  attr-table="kode_blok#bulan_tanam#tahun_tanam#tm#periode_panen#kode#nama#luas"  attr-hidden="periode_panen" attr-target="list_blok0" attr-option="3">
                                                <i class="fa fa-chevron-down"></i>
                                        </button>
                                    </span>
                                </div>
								
                            </td>
                            <td>
                                <input readonly id="kode_tm0" name="kode_tm[]" class="form-control" type="text" style="width:70px;" value="-"/>
                                <input readonly id="kode_hiddend0" name="kode_hiddend[]" type="text" style="display:none;" value="-"/>
                                <input type="text" id="bulan_tanam0" name="bulan_tanam[]" style="display:none;" value="-"/>
                                <input type="text" id="tahun_tanam0" name="tahun_tanam[]" style="display:none;" value="-"/>
                            </td>
                            <td>
                                <div class="input-group custom-search-form">
                                    <input readonly id="jenis_akt0" name="jenis_akt[]" class="form-control primary-key" style="width:110px;"  value="">
                                      <span class="input-group-btn">
                                        <button  id="btn-jenis-akt0" class="btn btn-default btn-modal button-disabled" type="button" url="<?php echo site_url('payroll/list_jenis_aktivitas'); ?>" label="List Jenis Aktivitas"  attr-required="#kode_pt"   attr-table="grup"  attr-target="list_jenis_aktivitas0">
                                                <i class="fa fa-chevron-down"></i>
                                        </button>
                                    </span>
                                </div>
                            </td>
                            <td>
                                <div class="input-group custom-search-form">
                                    <input readonly id="kode_akt0" name="kode_akt[]" class="form-control primary-key" style="width:110px;"  value="-">
                                    <input id="kode_hiddenc0" name="kode_hiddenc[]" class="hidden-key form-control" value="-" style="display:none;">
                                    <span class="input-group-btn">
                                        <button id="btn-akt0" class="btn btn-default btn-modal button-disabled" type="button" url="<?php echo site_url('payroll/list_aktivitas'); ?>" label="List Aktivitas"  attr-required="#kode_pt,#jenis_akt0" attr-coloumn="kode_pt#jenis_akt0"  attr-table="kode_activity#nama_activity#satuan#level#nilai_hk#nama_akumulasi" attr-hidden="nilai_hk#level#nama_akumulasi" attr-target="list_aktivitas0" attr-option="2">
                                                <i class="fa fa-chevron-down"></i>
                                        </button>
                                    </span>
                                </div>
                            </td>
                            <td><input readonly id="keterangan0" name="keterangan[]" class="form-control" type="text" style="width:420px;" value="-"/></td>
                            <td>
                                <div class="input-group custom-search-form">
                                    <input readonly id="kode_absen0" name="kode_absen[]" class="form-control primary-key" style="width:40px;"  value="K">
                                    <span class="input-group-btn">
                                        <button id="btn-absen0" class="btn btn-default btn-modal button-disabled" type="button" url="<?php echo site_url('payroll/list_absensi'); ?>" label="List Absensi"  attr-required="#kode_pt" attr-coloumn="kode_pt"  attr-table="kode_absen#keterangan" attr-target="list_absen0">
                                                <i class="fa fa-chevron-down"></i>
                                        </button>
                                    </span>
                                </div>
                            </td>
                            <td>
                                <input id="jumlah_hk0" name="jumlah_hk[]" class="form-control number-field" type="text" style="width:50px;" value="0"/>
                                <input id="total_hk0" name="total_hk[]" style="display:none" value="0"/>
                            </td>
                            <td>
                                <input readonly id="nilai_total0" name="nilai_total[]" class="form-control number-field" type="text" style="width:100px;" value="0"/>
                                <input type="text" id="nilai_hk0" name="nilai_hk[]" style="display:none" value="0"/>
                            </td>
                            <td><input id="fisik_hk0" name="fisik_hk[]" class="form-control number-field" type="text" style="width:50px;" value="0"/></td>
                            <td><input readonly id="satuan0" name="satuan[]" class="form-control number-field" type="text" style="width:50px;" value="-"/></td>
                            <td><input id="masuk0" name="masuk[]" class="form-control number-field" type="text" style="width:60px;" value="07:00"/></td>
                            <td><input id="pulang0" name="pulang[]" class="form-control number-field" type="text" style="width:60px;" value="07:00"/></td>
                            <td><input id="nilai_lembur0" name="nilai_lembur[]" class="form-control number-field" type="text" style="width:100px;" value="0"/></td>
                            <td><input id="nilai_premi0" name="nilai_premi[]" class="form-control number-field" type="text" style="width:100px;" value="0"/></td>
                            <td><input id="nilai_puding0" name="nilai_puding[]" class="form-control number-field" type="text" style="width:100px;" value="0"/></td>
                            <td>
                                <input id="nilai_jabatan0" name="nilai_jabatan[]" class="form-control number-field" type="text" style="width:100px;" value="0"/>
                                
                                <input id="nilai_transport0" name="nilai_transport[]" type="text" style="display:none;" value="0"/>
                            </td>
                            <td>
                                
                                <input id="nilai_makan0" name="nilai_makan[]" type="text"  class="form-control number-field" style="width:100px;" value="0"/>
                                
                            </td>
                            <td><input id="nilai_pinalti0" name="nilai_pinalti[]" class="form-control number-field" type="text" style="width:100px;" value="0"/></td>
                            <td>
                                <div class="input-group custom-search-form">
                                    <input readonly id="kode_skb0" name="kode_skb[]" class="form-control primary-key" style="width:300px;"  value="-">
                                    <span class="input-group-btn">
                                        <button id="btn-skb0" class="btn btn-default btn-modal button-disabled" type="button" url="<?php echo site_url('inventory/list_skb_for_lhm'); ?>" label="List SKB"  attr-required="#kode_pt" attr-coloumn="kode_pt"  attr-table="no_fkb#tgl_fkb#keterangan" attr-target="list_skb0">
                                                <i class="fa fa-chevron-down"></i>
                                        </button>
                                    </span>
                                </div>
                            </td>

                            <td>
                                <div class="input-group custom-search-form">
                                    <input readonly id="kode_barcode0" name="kode_barcode[]" class="form-control primary-key" style="width:100px;"  value="-">
                                    <span class="input-group-btn">
                                        <button id="btn-barcode0" class="btn btn-default btn-modal button-disabled" type="button" url="<?php echo site_url('inventory/get_skb_detail_list'); ?>" label="List Barcode"  attr-required="#kode_pt" attr-coloumn="kode_pt#kode_skb0"  attr-table="kode_barang#nama_barang#satuan#lokasi#jumlah#harga_satuan" attr_param="" attr-target="list_barcode0">
                                                <i class="fa fa-chevron-down"></i>
                                        </button>
                                    </span>
                                </div>
                            </td>
                            <td><input id="fisik_barang0" name="fisik_barang[]" class="form-control number-field" type="text" style="width:60px;" value="0"/>
                             <input  type="hidden" id="periode_panen0" name="periode_panen[]" class="form-control number-field"  style="width:180px;" value=""/>
                             <input  type="hidden" id="luas0" name="luas[]" class="form-control number-field" style="width:180px;" value=""/></td>
                            <td><div class="input-group custom-search-form">
                                        <input class="form-control" style="width:100px;"  id="kode_asset0" name="kode_asset[]" value="<?php if(isset($kode_asset)){ echo $kode_asset; } ?>" readonly="readonly">
                                        <span class="input-group-btn">
                                            <button <?php echo $disabled; ?> id="btn-asset0" class="btn btn-default btn-modal " type="button" url="<?php echo site_url('inventory/list_barang_asset'); ?>" label="LIST ASSET" attr-required="#kode_pt" attr-coloumn="kode_pt" attr-table="kode_barcode#nama_barang" attr-target="list_asset" attr-param="dept=2">
                                                <i class="fa fa-chevron-down"></i>
                                            </button>
                                        </span>
                                        
                                    </div></td>
                            <td align="right"><input type="text" id="hmawal0" name="hm_awal[]" class="form-control number-field" value="0" style="width:100px;"></td>
                            <td align="right"><input type="text" id="hmakhir0" name="hm_akhir[]" class="form-control" value="0" style="width:100px;"></td>
                            <td align="right"><input type="text" id="hasilhm0" name="hasil_hm[]" class="form-control" value="0" style="width:100px;" readonly="readonly"></td>
                            <td align="right"><input type="text" id="jmawal0" name="jam_awal[]" class="form-control" value="07:00" style="width:100px;"></td>
                            <td align="right"><input type="text" id="jmakhir0" name="jam_akhir[]" class="form-control" value="07:00" style="width:100px;"></td>
                            <td align="right"><input type="text" id="totjam0" name="total_jam[]" class="form-control" value="00:00" style="width:100px;" readonly="readonly"></td>
                        </tr>
                        <?php } ?>
                    </tbody>
                </table>
            </div>
            <p id="jml" hidden></p>
            <p class="catatan">Klik isian bertombol untuk memilih dari daftar. Isian bergaris oranye masih perlu dilengkapi.</p>
        </section>

        <section class="kotak lower-container" id="footer-modul">
            <h2>Pengesahan</h2>
            <div class="petak empat">
                <?php
                $npkLogin = $this->session->userdata['logged_in'];
                $ttd = array(
                    1 => array('Disetujui', isset($kode_npk1) ? $kode_npk1 : '', isset($namanpk1) ? $namanpk1 : ''),
                    2 => array('Diperiksa 1', isset($kode_npk2) ? $kode_npk2 : '', isset($namanpk2) ? $namanpk2 : ''),
                    3 => array('Diperiksa 2', isset($kode_npk3) ? $kode_npk3 : '', isset($namanpk3) ? $namanpk3 : ''),
                    4 => array('Dibuat', isset($kode_npk4) ? $kode_npk4 : $npkLogin['npk'], isset($namanpk4) ? $namanpk4 : $npkLogin['nama']),
                );
                foreach ($ttd as $n => $t) { ?>
                <div class="isian">
                    <label for="no_npk<?php echo $n; ?>"><?php echo $t[0]; ?></label>
                    <?php if ($n == 4) { ?>
                    <input readonly tabindex="-1" class="form-control" id="no_npk4" name="no_npk4" value="<?php echo $isi($t[1]); ?>">
                    <?php } else { ?>
                    <div class="input-group">
                        <input <?php echo $disabled; ?> class="form-control" id="no_npk<?php echo $n; ?>" name="no_npk<?php echo $n; ?>" placeholder="NPK" value="<?php echo $isi($t[1]); ?>">
                        <span class="input-group-btn">
                            <button <?php echo $disabled; ?> id="btn-ttd<?php echo $n; ?>" class="btn btn-default btn-modal" type="button" aria-label="Pilih <?php echo $t[0]; ?>" url="<?php echo site_url('payroll/get_biodata_short'); ?>" label="Pilih karyawan" attr-required="#kode_pt" attr-coloumn="kode_pt" attr-table="no_npk#nama#nama_jabatan" attr-target="npk_list<?php echo $n; ?>" attr-param="util_auth=1">
                                <i class="fa fa-search"></i>
                            </button>
                        </span>
                    </div>
                    <?php } ?>
                    <input class="form-control" id="namanpk<?php echo $n; ?>" name="namanpk<?php echo $n; ?>" tabindex="-1" value="<?php echo $isi($t[2]); ?>" placeholder="Nama" aria-label="Nama <?php echo $t[0]; ?>" readonly="readonly">
                </div>
                <?php } ?>
            </div>
        </section>

        <div class="bilah lower-container">
            <div class="angka">
                <div><small>Anggota</small><b id="r-orang">0</b></div>
                <div><small>Total HK</small><b id="r-hk">0</b></div>
                <div><small>Belum lengkap</small><b id="r-kurang">0</b></div>
                <div><small>Tersimpan</small><b id="r-simpan">0</b></div>
                <div class="total"><label for="total">Total upah (Rp)</label><input class="number-field" readonly="readonly" tabindex="-1" id="total" name="total" value="<?php echo isset($total) ? $isi($total) : '0'; ?>"></div>
            </div>
            <div class="aksi">
                <button id="btn-new" type="button" class="btn btn-default" url="<?php echo site_url('payroll/trans_harian_karyawan'); ?>"><i class="fa fa-file-o"></i> Baru</button>
                <button id="btn-print1" type="button" class="btn btn-default" attr-url="<?php echo site_url("payroll/cetak_harian_karyawan"); ?>" attr-coloumn="#kode_pt#kode_mandor#tgl_register#lokasi" modul="report#1"><i class="fa fa-print"></i> Cetak</button>
                <button <?php echo $disabled; ?> id="btn-delete" type="button" class="btn btn-default merah" attr-data="#kode_pt,#kode_mandor,#lokasi,#tgl_register" url="<?php echo site_url("payroll/trans_harian_karyawan"); ?>"><i class="fa fa-trash-o"></i> Hapus transaksi</button>
                <button id="btn-batal" type="button" class="btn btn-default" attr-coloumn="kode_pt" attr-data="#kode_pt,#kode_mandor,#tgl_register" title="Buka kunci transaksi supaya bisa diubah"><i class="fa fa-unlock"></i> Batal simpan</button>
                <button <?php echo $disabled; ?> id="btn-save" type="button" class="btn btn-primary" attr-coloumn="kode_pt#kode_mandor"><i class="fa fa-save"></i> Simpan semua</button>
            </div>
        </div>
    </form>
</div>

<!-- Modal -->
<div class="modal fade" id="global-modal" tabindex="-1" role="dialog" aria-labelledby="global-modal-label" aria-hidden="true">
    <div class="modal-dialog">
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
                    <table  class="table table-hover" id="global-sel-id" modal="">
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- /.modal -->