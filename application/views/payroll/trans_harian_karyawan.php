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
<script src="<?php echo base_url();?>js/main/global_modal.js"></script>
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
			
            if(($.trim(row[3]) =='' || $.trim(row[3])=='-' || $.trim(row[3])=='null') && (lokasi !='BIBITAN')){
                jAlert("Kode blok belum diproses potensi panen pada aplikasi GRL, Proses potensi terlebih dahulu","Warning");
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
    $('.form-submit :input').not('#btn-batal,#btn-new,button[id^="btn-print"]').attr('disabled','disabled');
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
    $('.form-submit :input').not('#btn-pt,#btn-npk,#btn-npk2,#btn-departemen,#tgl_awal,#tgl_akhir').removeAttr('disabled');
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
</script>
<h1 class="page-header">Transaksi Aktivitas Harian</h1>
<h5><a href="<?php echo site_url('payroll');?>">Payroll</a> / Transaksi Aktivitas Harian</h5>
<div class="panel panel-default">
    <div class="panel-heading header-container">
        <div class="row">
            <div class="col-sm-12 col-md-12 col-lg-12 col-xs-12">
                <div class="form-inline">
                    <center>
                        <label style="font-size:24px;" class="header-label">Transaksi Aktivitas Harian</label>
                        <div class="form-group">
                            <div id="blok-key" class="col-md-2" <?php if (isset($h_flag) && $h_flag == '2'){echo trim("style='display:block;'");}else{echo trim("style='display:none;'");}?>>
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
        <form role="form" method="POST" action="<?php echo site_url('payroll/proses_harian_karyawan'); ?>"  class="form-submit" name="" sync="sync">
            <!--##-->
            <div id="top-modul">
                <input id="modul" value="trans" style="display:none;"/>
                <input id="h_flag" value="<?php if(isset($h_flag)){ echo $h_flag; }else{ echo '1'; }?>" style="display:none;"/>
                <input id="method" name="method" value="insert:all" style="display:none;"/>
                <input id="u_delete" style="display:none;" value="<?php echo site_url("payroll/trans_penilaian_karya"); ?>">
                <input id="user" style="display:none;" value="<?php echo $this->session->userdata['logged_in']['iduser']; ?>">
                <input id="month" style="display:none;" value="<?php echo date("m"); ?>">
                <input id="year" style="display:none;" value="<?php echo  date("Y"); ?>">
            </div>
            <!--##--> 
            <div class="row-fluid">
                 <div id="head-modul">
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
                                        if (isset($lokasi)){
                                            if ($lokasi == 1) {
                                                $status_1 = 'checked';
                                                $status_2 = '';
                                            }
                                        }
                                        ?>
                                            <label class="radio-inline">
                                                <input <?php echo $disabled; ?> type="radio" name="optionLokasi" id="optionLokasi1" value="1" <?php echo $status_1; ?>>HO
                                            </label>
                                            <label class="radio-inline">
                                                <input <?php echo $disabled; ?> type="radio" name="optionLokasi" id="optionLokasi2" value="2" <?php echo $status_2; ?>>SITE
                                            </label>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="separator">&nbsp;</div>
                        <div class="separator">&nbsp;</div>
                    </div>
                    <!--LEFT COL-->
                    <div class="col-sm-6 col-md-6 col-lg-6 col-xs-6">
                        <div class="row">
                            <div class="col-sm-2 col-md-3 col-lg-3 col-xs-3">
                                <div class="form-group">
                                    <label>PT/SITE</label>
                                    <div class="input-group custom-search-form">
                                        <input class="form-control" id="kode_pt" name="kode_pt" readonly="readonly" value="<?php if(isset($kode_pt)){ echo $kode_pt; } ?>">
                                        <span class="input-group-btn">
                                            <button <?php echo $disabled; ?> id="btn-pt" class="btn btn-default btn-modal" type="button" url="<?php echo site_url('accounting/list_site'); ?>" label="PT/SITE" attr-option="1" attr-table="kode_pt#no_lokasi#area#nama_pt#option_level" attr-hidden="no_lokasi#option_level" attr-target="site_list" >
                                                <i class="fa fa-chevron-down"></i>
                                            </button>
                                        </span>
                                </div>
                                </div>
                            </div>
                            <div class="col-sm-10 col-md-9 col-lg-9 col-xs-9">
                                <label>&nbsp;</label>
                                <div class="form-group">
                                    <input class="form-control" readonly="readonly" id="nama_pt" value="<?php if(isset($site['nama_pt'])){ echo $site_fullname." - ".$site['nama_pt']; } ?>">
                                </div>
                            </div>
                        </div>
                        <div class="separator">&nbsp;</div>
                        <div class="row">
                            <div class="col-sm-2 col-md-3 col-lg-3 col-xs-3">
                                <label>Tanggal</label>
                                <input id="tgl_register" name="tgl_register" class="form-control datetime" value="<?php if(isset($tgl_register)){ echo $tgl_register; }else{ echo date('d/m/Y'); }?>" <?php echo $disabled; ?>/>
                            </div>
                            <div class="col-sm-2 col-md-3 col-lg-3 col-xs-3">
                                <label>Status Aktivitas</label>
                                <input id="status_gaji" name="status_gaji" class="form-control" value="<?php if(isset($status_gaji)){ echo $status_gaji; }?>" style="display:none;"/>
                                <input id="nama_gaji" name="nama_gaji" class="form-control" value="<?php if(isset($nama_gaji)){ echo $nama_gaji; }?>" readonly="readonly"/>
                            </div>
                        </div>
                        <div class="separator">&nbsp;</div>
                        <div class="row">
                            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                                <div class="col-sm-5 col-md-4 col-lg-3 col-xs-5">
                                    <label>&nbsp;</label>
                                    <button <?php echo $disabled; ?> id="btn-proses" type="button" class="form-control btn btn-success btn-sm" url="<?php echo site_url('payroll/proses_nilai'); ?>">Proses Anggota</button>
                                </div>
                                <div class="col-sm-5 col-md-4 col-lg-3 col-xs-5">
                                    <label>&nbsp;</label>
                                    <label class="input-group-btn">
                                        <span class="btn btn-warning">
                                            Upload File Excel<input id="file_path" name="file_path" type="file" style="display: none;" multiple>
                                        </span>
                                    </label>
                                </div>
                                <div class="col-sm-5 col-md-4 col-lg-6 col-xs-7">
                                    <label>&nbsp;</label>
                                    <button <?php echo $disabled; ?> id="btn-fingerprint" type="button" class="form-control btn btn-primary btn-sm">Proses Absen Finger Print</button>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!--RIGHT COL-->
                    <div class="col-sm-6 col-md-6 col-lg-6 col-xs-6">
                        <div class="row">
                            <div class="col-sm-2 col-md-3 col-lg-3 col-xs-3">
                                <div class="form-group">
                                    <label>Mandor Atasan</label>
                                    <div class="input-group custom-search-form">
                                        <input class="form-control" id="kode_mandor" name="kode_mandor" value="<?php if(isset($kode_mandor)){ echo $kode_mandor; } ?>" readonly="readonly">
                                        <span class="input-group-btn">
                                            <button <?php echo $disabled; ?> id="btn-npk" class="btn btn-default btn-modal" type="button" url="<?php echo site_url('payroll/list_kemandoran'); ?>" label="LIST NPK" attr-required="#kode_pt,input[id^='optionLokasi']:checked,#tgl_register" attr-coloumn="kode_pt#optionLokasi" attr-table="npk_mandor#nama#kode_dept#nama_departemen#status_gaji#mandor" attr-hidden="#kode_dept#nama_departemen#status_gaji#mandor" attr-target="list_mandor" attr-param="status_gaji=2">
                                                <i class="fa fa-chevron-down"></i>
                                            </button>
                                        </span>
                                    </div>
                                </div>
								<input type="hidden" id="kd_dept" name="kd_dept" value="<?php if(isset($kode_dept)){ echo $kode_dept; } ?>">
                            </div>
                            <div class="col-sm-10 col-md-9 col-lg-9 col-xs-9">
                                <label>&nbsp;</label>
                                <div class="form-group">
                                    <input class="form-control n_need" readonly="readonly" id="nama_mandor" value="<?php if(isset($nama_mandor)){ echo $nama_mandor; } ?>">
                                </div>
                            </div>
                        </div>
                        <div class="separator">&nbsp;</div>
                        <div class="row">
                            <div class="col-sm-12 col-md-12 col-lg-12 col-xs-12">
                                <label>Lokasi</label>
                                <div class="form-group">
                                    <input class="form-control" id="lokasi" name="lokasi" value="<?php if(isset($kode_dept)){ echo $kode_dept; } ?>" style="display:none;">
                                    <input class="form-control" readonly="readonly"id="nama_lokasi" name="nama_lokasi" value="<?php if(isset($nama_dept)){ echo $nama_dept; } ?>">
                                </div>
                            </div>
                        </div>
                        <div class="separator">&nbsp;</div>
                    </div>               
                
                    <!--BOTTOM COL-->
                    <div class="col-sm-12 col-md-12 col-lg-12 col-xs-12">
                        <div class="separator">&nbsp;</div>
                        <div class="separator">&nbsp;</div>
                        <div class="separator">&nbsp;</div>
                        <div class="row">
                            <div class="col-sm-12 col-md-12 col-lg-12 col-xs-12">
                                <label>Total</label>
                                <div class="form-group">
                                    <input style="height:80px;font-size:28pt;" class="form-control number-field" readonly="readonly" id="total" name="total" value="<?php if(isset($total)){ echo $total; }else { echo '0'; } ?>">
                                </div>
                            </div>
                        </div>
                        <div class="separator">&nbsp;</div>
                    </div>
                </div>
        </div>
        <div class="row">&nbsp;</div>
        <div class="col-sm-12 col-md-12 col-lg-12" style="margin-top:20px;">
            <div class="row" id="table-row">
                <table id="table-fixed" class="table table-bordered table-hover"  style="margin-bottom:-5px;">
                    <thead>
                        <tr>
                            <th>
                                <input <?php echo $disabled; ?> type="checkbox" id="check-all-a"/>
                            </th>
                            <th></th>
                            <th>NPK</th>
                            <th>Nama</th>
                            <th><div id="judul_lokasi">Lokasi</div><div id="judul_lokasi2" style="display:none;">Station</div></th>
                            <th>TM</th>
                            <th>Jenis</th>
                            <th>Aktivitas</th>
                            <th>Keterangan</th>
                            <th>Kd.&nbsp;Absen</th>
                            <th>HK</th>
                            <th>Nilai</th>
                            <th>Fisik</th>
                            <th>Satuan</th>
                            <th>Masuk</th>
                            <th>Pulang</th>
                            <th>Lembur</th>
                            <th>Premi</th>
                            <th>Pudding</th>
                            <th>T. Jabatan</th>
                            <th>T. Makan</th>
                            <th>Pinalti</th>
                            <th>No. SKB / Keterangan</th>
                            <th>Kd. Barang</th>
                            <th>Fisik</th>
                            <th>No Asset</th>
                            <th>HM Awal</th>
                            <th>HM Akhir</th>
                            <th>Hasil</th>
                            <th>Jam Awal</th>
                            <th>Jam Akhir</th>
                            <th>Total Jam</th>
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
        </div>
        <div class="row">
            <div class="col-sm-12 col-md-12 col-lg-12 col-xs-12">
                <p id="jml">Jumlah Baris : <?php if (isset($countDetail) && $countDetail > 0) { echo $countDetail; } else { echo '1'; } ?></p>
            </div>
        </div>

          <div class="row lower-container" id="footer-modul">
                <div class="col-sm-2 col-md-4 col-lg-2 col-xs-3">
                    <div class="form-group">
                        <label>Disetujui,</label>
                        <div class="input-group custom-search-form">
                            <input <?php echo $disabled; ?> class="form-control" id="no_npk1" name="no_npk1" placeholder="NPK" value="<?php if(isset($kode_npk1)){ echo $kode_npk1; } ?>">
                            <span class="input-group-btn">
                                <button <?php echo $disabled; ?> id="btn-npk1" class="btn btn-default btn-modal" type="button" url="<?php echo site_url('payroll/get_biodata_short'); ?>" label="LIST NPK" attr-required="#kode_pt" attr-coloumn="kode_pt" attr-table="no_npk#nama#nama_jabatan" attr-target="npk_list1" attr-param="util_auth=1">
                                    <i class="fa fa-chevron-down"></i>
                                </button>
                            </span>
                        </div>
                        <div class="form-group">
                            <label>&nbsp;</label>
                            <input class="form-control" id="namanpk1" name="namanpk1" value="<?php if(isset($namanpk1)){ echo $namanpk1; }?>" placeholder="Nama" readonly="readonly">
                        </div>
                    </div>
                </div>
                <div class="col-sm-2 col-md-4 col-lg-2 col-xs-3">
                    <div class="form-group">
                        <label>Diperiksa,</label>
                        <div class="input-group custom-search-form">
                            <input <?php echo $disabled; ?> class="form-control" id="no_npk2" name="no_npk2" placeholder="NPK" value="<?php if(isset($kode_npk2)){ echo $kode_npk2; } ?>">
                            <span class="input-group-btn">
                                <button <?php echo $disabled; ?> id="btn-npk1" class="btn btn-default btn-modal" type="button" url="<?php echo site_url('payroll/get_biodata_short'); ?>" label="LIST NPK" attr-required="#kode_pt" attr-coloumn="kode_pt" attr-table="no_npk#nama#nama_jabatan" attr-target="npk_list2" attr-param="util_auth=1">
                                    <i class="fa fa-chevron-down"></i>
                                </button>
                            </span>
                        </div>
                        <div class="form-group">
                            <label>&nbsp;</label>
                            <input class="form-control" id="namanpk2" name="namanpk2" value="<?php if(isset($namanpk2)){ echo $namanpk2; }?>" placeholder="Nama" readonly="readonly">
                        </div>
                    </div>
                </div>
                <div class="col-sm-2 col-md-4 col-lg-2 col-xs-3">
                    <div class="form-group">
                        <label>Diperiksa,</label>
                        <div class="input-group custom-search-form">
                            <input <?php echo $disabled; ?> class="form-control" id="no_npk3" name="no_npk3" placeholder="NPK" value="<?php if(isset($kode_npk3)){ echo $kode_npk3; }?>">
                            <span class="input-group-btn">
                                <button <?php echo $disabled; ?> id="btn-npk3" class="btn btn-default btn-modal" type="button" url="<?php echo site_url('payroll/get_biodata_short'); ?>" label="LIST NPK" attr-required="#kode_pt" attr-coloumn="kode_pt" attr-table="no_npk#nama#nama_jabatan" attr-target="npk_list3" attr-param="util_auth=1">
                                    <i class="fa fa-chevron-down"></i>
                                </button>
                            </span>
                        </div>
                        <div class="form-group">
                            <label>&nbsp;</label>
                            <input class="form-control" id="namanpk3" name="namanpk3" value="<?php if(isset($namanpk3)){ echo $namanpk3; }?>" placeholder="Nama" readonly="readonly">
                        </div>
                    </div>
                </div>
                <div class="col-sm-2 col-md-4 col-lg-2 col-xs-3">
                    <div class="form-group">
                        <label>Dibuat,</label>
                        <div class="input-group custom-search-form">
                            <input readonly class="form-control" id="no_npk4" name="no_npk4" placeholder="NPK" value="<?php if(isset($kode_npk4)){ echo $kode_npk4; }else{echo $this->session->userdata['logged_in']['npk'];}?>">
                            <span class="input-group-btn">
                                <button <disabled id="btn-npk4" class="btn btn-default btn-modal" type="button" url="<?php echo site_url('payroll/get_biodata_short'); ?>" label="LIST NPK" attr-required="#kode_pt" attr-coloumn="kode_pt" attr-table="no_npk#nama#nama_jabatan" attr-target="npk_list4" attr-param="util_auth=1">
                                    <i class="fa fa-chevron-down"></i>
                                </button>
                            </span>
                        </div>
                        <div class="form-group">
                            <label>&nbsp;</label>
                            <input class="form-control" id="namanpk4" name="namanpk4" value="<?php if(isset($namanpk4)){ echo $namanpk4; }else{echo $this->session->userdata['logged_in']['nama'];}?>" placeholder="Nama" readonly="readonly">
                        </div>
                    </div>
                </div>
            </div>
        <div class="row">&nbsp;</div>
        <div class="row button-container">
            <div class="col-sm-9 col-md-9 col-lg-9 col-xs-9">
                <button <?php echo $disabled; ?> id="btn-add-row" type="button" class="btn btn-primary btn-sm" data-toggle="tooltip" data-placement="top" title="Tambah Baris">
                    <p class="fa fa-plus" style="margin:0 0 0px;"></p>
                </button>
                <button id='btn-print1' type="button" class="btn btn-primary btn-sm" attr-url="<?php echo site_url("payroll/cetak_harian_karyawan"); ?>" attr-coloumn="#kode_pt#kode_mandor#tgl_register#lokasi" modul="report#1" style="margin-left:20px;" data-toggle="tooltip" data-placement="top" title="Cetak ke layar">
                    <p class="fa fa-file-text" style="margin:0 0 0px;"></p>
                </button>
                <button id="btn-new" type="button" class="btn btn-primary btn-sm" url="<?php echo site_url('payroll/trans_harian_karyawan'); ?>" data-toggle="tooltip" data-placement="top" title="Transaksi Baru">
                    <p class="fa fa-pencil" style="margin:0 0 0px;"></p>
                </button>
                <button <?php echo $disabled; ?> id="btn-delete" type="button" class="btn btn-danger btn-sm" data-toggle="tooltip" data-placement="top" title="Hapus transaksi" attr-data="#kode_pt,#kode_mandor,#lokasi,#tgl_register" url="<?php echo site_url("payroll/trans_harian_karyawan"); ?>">
                    <p class="fa fa-trash-o" style="margin:0 0 0px;"></p>
                </button>
                <button <?php echo $disabled; ?> id="btn-save" toogle="disable" type="button" class="btn btn-primary btn-sm" data-toggle="tooltip" data-placement="top" title="Simpan Semua" attr-coloumn="kode_pt#kode_mandor">
                    <p class="fa fa-save" style="margin:0 0 0px;"></p>
                </button>
            </div>
            <div class="col-sm-3 col-md-3 col-lg-3 col-xs-3">
                <button <?php echo $disabled; ?> id="btn-hapus" role="long" type="button" class="btn btn-danger btn-sm" style="background-color:#dd4b39;" attr-coloumn="kode_pt" attr-data="#kode_pt,#kode_mandor,#tgl_register">Hapus Detail </button>
                <button id="btn-batal" role="long" type="button" class="btn btn-warning btn-sm" style="background-color:#C26304;" attr-coloumn="kode_pt" attr-data="#kode_pt,#kode_mandor,#tgl_register">Batal Simpan</button>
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
                    <table  class="table table-hover" id="global-sel-id" modal="">
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- /.modal -->