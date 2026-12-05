<?php
date_default_timezone_set('asia/jakarta');
$now = date('d/m/Y');
$jam = date('H:i');
$jam2 = date('H:i', strtotime("+1 hours"));
$i=1;
$headDisabled="";
if (isset($countDetail) > 0){
    $headDisabled="disabled";
}
$disab ="";
if(isset($flag) && $flag =='1'){
    $disab ="disabled";
}else if(isset($flag) && $flag =='2'){
    $disab ="disabled";
}
$buttonDisabled="";
if (isset($flag) && $flag == '2'){
    $buttonDisabled="disabled";
}
?>
<?php if (isset($lokasi) && $lokasi == '1'){
    ?>
        <script>
            $(document).ready(function() {
                $("div[id^='jenis1']").show();
                $("div[id^='jenis2']").hide(); 
            });    
        </script>
    <?php
}else if (isset($lokasi) && $lokasi == '2'){
      ?>
        <script>
            $(document).ready(function() {
                $("div[id^='jenis1']").hide();
                $("div[id^='jenis2']").show(); 
            });    
        </script>
    <?php    
}
?>
<script src="<?php echo base_url();?>js/main/global_modal.js"></script>
<script src="<?php echo base_url();?>js/main/global_component.js"></script>
<script src="<?php echo base_url();?>js/main/global_proses.js"></script>
<script>
$(document).ready(function() {
    x = 0;
    y = 0;
    Rwidth = 0;
    Reight = 0;
    
//     var foto = $("#foto").val();
//     if (foto ==''){
        pathFoto_masuk1=$("#foto_depan1").val();
        pathFoto_masuk2=$("#foto_belakang1").val();
//     }else{
//         pathFoto=foto;
//     }
    
//  var foto2 = $("#foto2").val();
//     if (foto2 ==''){
        pathFoto_keluar1=$("#foto_depan2").val();
        pathFoto_keluar2=$("#foto_belakang2").val();
//     }else{
//         pathFoto2=foto2;
//     }
    /* foto masuk 1 */
    var canvas_masuk1 = document.getElementById('myimage_masuk1');
    var context_masuk1 = canvas_masuk1.getContext('2d');
    var imageObj_masuk1 = new Image();
    imageObj_masuk1.crossOrigin = 'Anonymous';
    imageObj_masuk1.src =pathFoto_masuk1;
    imageObj_masuk1.onload = function(){
        var imageAspectRatio_masuk1 = imageObj_masuk1.width / imageObj_masuk1.height;
        var canvasAspectRatio_masuk1 = canvas_masuk1.width / canvas_masuk1.height;
        var renderableHeight_masuk1, renderableWidth_masuk1, xStart, yStart;

        // If image's aspect ratio is less than canvas's we fit on height
        // and place the image centrally along width
        if(imageAspectRatio_masuk1 < canvasAspectRatio_masuk1) {
            renderableHeight_masuk1 = canvas_masuk1.height;
            renderableWidth_masuk1 = imageObj_masuk1.width * (renderableHeight_masuk1 / imageObj_masuk1.height);
            xStart = (canvas_masuk1.width - renderableWidth_masuk1) / 2;
            yStart = 0;
        }

        // If image's aspect ratio is greater than canvas's we fit on width
        // and place the image centrally along height
        else if(imageAspectRatio_masuk1 > canvasAspectRatio_masuk1) {
            renderableWidth_masuk1 = canvas_masuk1.width
            renderableHeight_masuk1 = imageObj_masuk1.height * (renderableWidth_masuk1 / imageObj_masuk1.width);
            xStart = 0;
            yStart = (canvas_masuk1.height - renderableHeight_masuk1) / 2;
        }

        // Happy path - keep aspect ratio
        else {
            renderableHeight_masuk1 = canvas_masuk1.height;
            renderableWidth_masuk1 = canvas_masuk1.width;
            xStart = 0;
            yStart = 0;
        }
        context_masuk1.drawImage(imageObj_masuk1, xStart, yStart, renderableWidth_masuk1, renderableHeight_masuk1);
    };
/* foto masuk kedua */
var canvas_masuk2 = document.getElementById('myimage_masuk2');
    var context_masuk2 = canvas_masuk2.getContext('2d');
    var imageObj_masuk2 = new Image();
    imageObj_masuk2.crossOrigin = 'Anonymous';
    imageObj_masuk2.src =pathFoto_masuk2;
    imageObj_masuk2.onload = function(){
        var imageAspectRatio_masuk2 = imageObj_masuk2.width / imageObj_masuk2.height;
        var canvasAspectRatio_masuk2 = canvas_masuk2.width / canvas_masuk2.height;
        var renderableHeight_masuk2, renderableWidth_masuk2, xStart, yStart;

        // If image's aspect ratio is less than canvas's we fit on height
        // and place the image centrally along width
        if(imageAspectRatio_masuk2 < canvasAspectRatio_masuk2) {
            renderableHeight_masuk2 = canvas_masuk2.height;
            renderableWidth_masuk2 = imageObj_masuk2.width * (renderableHeight_masuk2 / imageObj_masuk2.height);
            xStart = (canvas_masuk2.width - renderableWidth_masuk2) / 2;
            yStart = 0;
        }

        // If image's aspect ratio is greater than canvas's we fit on width
        // and place the image centrally along height
        else if(imageAspectRatio_masuk2 > canvasAspectRatio_masuk2) {
            renderableWidth_masuk2 = canvas_masuk2.width
            renderableHeight_masuk2 = imageObj_masuk2.height * (renderableWidth_masuk2 / imageObj_masuk2.width);
            xStart = 0;
            yStart = (canvas_masuk2.height - renderableHeight_masuk2) / 2;
        }

        // Happy path - keep aspect ratio
        else {
            renderableHeight_masuk2 = canvas_masuk2.height;
            renderableWidth_masuk2 = canvas_masuk2.width;
            xStart = 0;
            yStart = 0;
        }
        context_masuk2.drawImage(imageObj_masuk2, xStart, yStart, renderableWidth_masuk2, renderableHeight_masuk2);
    };
/* foto keluar 1*/
var canvas_keluar1 = document.getElementById('myimage_keluar1');
    var context_keluar1 = canvas_keluar1.getContext('2d');
    var imageObj_keluar1 = new Image();
    imageObj_keluar1.crossOrigin = 'Anonymous';
    imageObj_keluar1.src =pathFoto_keluar1;
    imageObj_keluar1.onload = function(){
        var imageAspectRatio_keluar1 = imageObj_keluar1.width / imageObj_keluar1.height;
        var canvasAspectRatio_keluar1 = canvas_keluar1.width / canvas_keluar1.height;
        var renderableHeight_keluar1, renderableWidth, xStart, yStart;

        // If image's aspect ratio is less than canvas's we fit on height
        // and place the image centrally along width
        if(imageAspectRatio_keluar1 < canvasAspectRatio_keluar1) {
            renderableHeight_keluar1 = canvas_keluar1.height;
            renderableWidth_keluar1 = imageObj_keluar1.width * (renderableHeight_keluar1 / imageObj_keluar1.height);
            xStart = (canvas_keluar1.width - renderableWidth_keluar1) / 2;
            yStart = 0;
        }

        // If image's aspect ratio is greater than canvas's we fit on width
        // and place the image centrally along height
        else if(imageAspectRatio_keluar1 > canvasAspectRatio_keluar1) {
            renderableWidth_keluar1 = canvas_keluar1.width
            renderableHeight_keluar1 = imageObj_keluar1.height * (renderableWidth_keluar1 / imageObj_keluar1.width);
            xStart = 0;
            yStart = (canvas_keluar1.height - renderableHeight_keluar1) / 2;
        }

        // Happy path - keep aspect ratio
        else {
            renderableHeight_keluar1 = canvas_keluar1.height;
            renderableWidth_keluar1 = canvas_keluar1.width;
            xStart = 0;
            yStart = 0;
        }
        context_keluar1.drawImage(imageObj_keluar1, xStart, yStart, renderableWidth_keluar1, renderableHeight_keluar1);
    };
/* foto keluar 2*/
var canvas_keluar2 = document.getElementById('myimage_keluar2');
    var context_keluar2 = canvas_keluar2.getContext('2d');
    var imageObj_keluar2 = new Image();
    imageObj_keluar2.crossOrigin = 'Anonymous';
    imageObj_keluar2.src =pathFoto_keluar2;
    imageObj_keluar2.onload = function(){
        var imageAspectRatio_keluar2 = imageObj_keluar2.width / imageObj_keluar2.height;
        var canvasAspectRatio_keluar2 = canvas_keluar2.width / canvas_keluar2.height;
        var renderableHeight_keluar2, renderableWidth, xStart, yStart;

        // If image's aspect ratio is less than canvas's we fit on height
        // and place the image centrally along width
        if(imageAspectRatio_keluar2 < canvasAspectRatio_keluar2) {
            renderableHeight_keluar2 = canvas_keluar2.height;
            renderableWidth_keluar2 = imageObj_keluar2.width * (renderableHeight_keluar2 / imageObj_keluar2.height);
            xStart = (canvas_keluar2.width - renderableWidth_keluar2) / 2;
            yStart = 0;
        }

        // If image's aspect ratio is greater than canvas's we fit on width
        // and place the image centrally along height
        else if(imageAspectRatio_keluar2 > canvasAspectRatio_keluar2) {
            renderableWidth_keluar2 = canvas_keluar2.width
            renderableHeight_keluar2 = imageObj_keluar2.height * (renderableWidth_keluar2 / imageObj_keluar2.width);
            xStart = 0;
            yStart = (canvas_keluar2.height - renderableHeight_keluar2) / 2;
        }

        // Happy path - keep aspect ratio
        else {
            renderableHeight_keluar2 = canvas_keluar2.height;
            renderableWidth_keluar2 = canvas_keluar2.width;
            xStart = 0;
            yStart = 0;
        }
        context_keluar2.drawImage(imageObj_keluar2, xStart, yStart, renderableWidth_keluar2, renderableHeight_keluar2);
    };
/* end foto kedua */
     $("#input-site-id").change();
     $('#optionLokasi1').click(function(event) {  //on click 
// check select status
        $("div[id^='jenis1']").show();
        $("div[id^='jenis2']").hide(); 
		 $("#kode_pt2").val('');
		 $("#nama_pt2").val('');
    });

    $('#optionLokasi2').click(function(event) {  //on click    
        $("div[id^='jenis1']").hide();
        $("div[id^='jenis2']").show();        
    });

$('#btnBerat').click(function(event) {  //on click 
// check select status
        $("div[id^='beratnya']").show();
        $("div[id^='sortasinya']").hide(); 
    });

$('#btnSortasi').click(function(event) {  //on click    
        $("div[id^='beratnya']").hide();
        $("div[id^='sortasinya']").show();        
    });
 load_masking();

    $(document).on('click', '#global-sel-id tr' ,function() {
        var row = $(this).find('td').map(function() {
           return $(this).text();
        }).get();

        var modal = $('#global-sel-id').attr('modal');

        if (modal == 'site_list') {
            if (row[4] == "3") {
                $('#kode_pt').val($.trim(row[0]));
                get_site_name('<?php echo site_url("accounting/get_accounting_pt_name"); ?>',$.trim(row[0]),$.trim(row[1]));
                $('#no_lokasi').val($.trim(row[2]));
                $('#global-modal').modal('hide');
               
                var kode_pt = $('#kode_pt').val();
                var lokasi = $('input[id^="optionLokasi"]:checked').val();
	
                var url = '<?php echo site_url("pabrik/cek_harga"); ?>';
                var param = $.param({ 'kode_pt' : kode_pt, 'optionLokasi' : lokasi});
				if(kode_pt.length != 0){
				$('input[id^="optionLokasi"]').prop("disabled", true);
				//alert(lokasi);
					}
                $.ajax({ // ajax call starts
                    type : 'POST',
                    url: url, // JQuery loads serverside.php
                    dataType: 'json', // Choosing a JSON datatype
                    data: param,
                    success: function(data) // Variable data contains the data we get from serverside
                    {   
					
                        var n = data.data.length;
                        if (n != 0) {
                            $.each(data.data, function(i,row){ 
                                // cek tgl sekarang
                                var zero = new Padder(2);
                                //var d = new Date();
                                //var now = zero.pad(d.getFullYear()) + "/" + zero.pad(d.getMonth()+1) + "/" + d.getDate();
								var d = new Date();
        var  now = d.getDate()+'/'+(d.getMonth()+1)+'/'+d.getFullYear();
                                //cek tgl aktif di tabel harga
                                //var cek_tgl = [$.trim(row.tgl)];
						//var lokasi_pot = [$.trim(row.lokasi)];
                        		diff = datediff(now,$.trim(row.tgl),'days'); 
                         if(diff  <= 1)
                                {
									//debugger;
                                     $('#harga').val(row.harga);
									$('#ptng_wajib').val(row.pot_wajib);
                                     return false;
									// debugger;
                                }							
                            });
                        }else{
                            $('#harga').val('0');
							 //$('#ptng_wajib').val('2');
                        }
						
                    }
                });
            }
        }
		
        if (modal == 'ktp_list') {
            if (typeof row[0] !== "undefined") {
                $('#kode_pt').val($.trim(row[0]));
                $('#kode_suplier').val($.trim(row[1]));
                $('#nama_suplier').val($.trim(row[2]));
                $('#kelas').val($.trim(row[4]));
                $('#subsidi_harga').val($.trim(row[3]));
                
                $('#global-modal').modal('hide');

                var kode_pt = $('#kode_pt').val();
                

                if (kode_pt.length != 0) {
                    //load_data();
                }
            }
        }
		else if (modal == 'site_list2') {
            if (typeof row[1] !== "undefined" && row[0] != "") {
                $('#kode_pt2').val($.trim(row[0]));
                get_site_name('<?php echo site_url("accounting/get_accounting_pt_name"); ?>',$.trim(row[0]),$.trim(row[1]),'nama_pt2');
                $('#no_lokasi2').val($.trim(row[2]));
                $('#global-modal').modal('hide');
            }
        }
       else if(modal == 'spb_list') {
            if (typeof row[0] !== "undefined") {
                $('#kode_pt').val($.trim(row[0]));
                $('#id_spb').val($.trim(row[1]));
                $('#nama_supir').val($.trim(row[3]));
                $('#no_mobil').val($.trim(row[2]));
                
                $('#global-modal').modal('hide');

                var kode_pt = $('#kode_pt').val();
                

                if (kode_pt.length != 0) {
                    //load_data();
                }
            }
        }
        else if (modal.indexOf('list_npk') >= 0) {
            if (typeof row[0] !== "undefined") {
                var index = modal.replace('list_npk','');
                $('#kode_npk'+index).val($.trim(row[0]));
                $('#nama_npk'+index).val($.trim(row[1]));
                $('#global-modal').modal('hide');
            }
        }  
    });
    $("#btn-proses").click(function() {
        var kode_pt = $('#kode_pt').val();
        if (typeof kode_pt === "undefined" || kode_pt.length == 0) {
            jAlert('KODE PT KOSONG!','Warning');
            return false;
        }else{
            var url = '<?php echo site_url("pabrik/get_last_tiket"); ?>';
            var param = $.param({ 'kode_pt' : kode_pt });
            $.ajax({ // ajax call starts
                type: 'POST',
                url: url, // JQuery loads serverside.php
                dataType: 'json', // Choosing a JSON datatype
                data: param,
                success: function(data) // Variable data contains the data we get from serverside
                {   
                    var n = data.data.length;
                    var zero = new Padder(4);
                    var no_akhir = "1";
                    if (n != 0) {
                        $.each(data.data, function(i,row){
                            no_akhir = parseInt(row.no_akhir)+1;
                        });
                    }else{
                        no_akhir = 1;
                    }

                    var zero2 = new Padder(2);
                    var user = zero2.pad($('#user').val());
                    var lokasi = $('input[id^="optionLokasi"]:checked').val();
                    var no_lokasi = $('#no_lokasi').val();
                    var month = $('#month').val();
                    var year = $('#year').val();
                    //if (location.hostname === "localhost" || location.hostname === "127.0.0.1" || location.hostname === "192.168.6.29"){
                       // var full_kode = 'Lokal.'+zero.pad(no_akhir)+'/'+kode_pt+'/'+month+'-'+year+'-'+user;
                    //}else{
                        var full_kode = 'Tiket.'+zero.pad(no_akhir)+'/'+kode_pt+'/'+month+'-'+year+'-'+user;
                    //}
                   
                    $('#nomer-id').val(full_kode);
                    $('#btn-proses').prop('disabled',true);
                }
            });    
        }
    }); $(document).on('change',"#no_mobil" ,function() {
        var a = $(this).val().toUpperCase();
        $(this).val(a);
    });
     $(document).on('change',"#bruto,#tarra" ,function() {
        calculate();
    });
        $(document).on('change',"#bruto,#tarra" ,function() {
        calculate();
    });

     $(document).on('change',"#ptng_wajib,#ptngn_pasir,#ptngn_air,#pot_bjr,#pot_dura,#tkai_pjng" ,function() {
        sortasi();
    });
    $(document).on('change',"#jml_tandan_mentah,#jml_tandan" ,function() {
        hitung_bjr();
    });
    $(document).on('change',"#tot_pot" ,function() {
        calculate2();
    });

    $('#get_bruto,#get_tarra').click(function(event) {  //on click 
        var url = '<?php echo site_url("/tool/get_weight") ; ?>';

        var id = $(this).attr('id');
        $.ajax({ // ajax call starts
            type : 'POST',
            url: url, // JQuery loads serverside.php
            dataType: 'json', // Choosing a JSON datatype
            data: null,
            success: function(out) // Variable data contains the data we get from serverside
            {   
        
                var weight = out.data;
                if(id == 'get_bruto'){
                    $('#bruto').autoNumeric('set',weight).change();
                }else{
                    $('#tarra').autoNumeric('set',weight).change();
                }
                
            }
        });        
    });
    // CARI POTONGAN BJR
	/*
     $(document).on('change',"#jml_tandan" ,function() {
        var neto = $('#netto').autoNumeric('get');
        var tandan = $('#jml_tandan').val();
        var hasilx_bjr = parseFloat(neto)/parseFloat(tandan);
        // var cccc = parseFloat(hasilx_bjr);
         var tandan_bjr = hasilx_bjr;
         var rendeman = $("#kelas").val();
        //var tandan_dura = $('#jml_tandan_dura').val();
        var url = '<?php echo site_url("pabrik/get_persen_bjr"); ?>';
        var param = $.param({ 'tandan_bjr' : tandan_bjr });
        var id = $(this).attr('id');
        $.ajax({ // ajax call starts
            type : 'POST',
            url: url, // JQuery loads serverside.php
            dataType: 'json', // Choosing a JSON datatype
            data: param,
            success: function(out) // Variable data contains the data we get from serverside
            {   
                var n = out.data.length;
                if (n != 0) {
                    var tandan_bjr = out.data;
                    var persen_bjr = tandan_bjr;
                    var tenera  = out.data[0].cpo_tenera;
                    var hasil_tenera = (rendeman-parseFloat(tenera))/rendeman;
                    var hasil_tenera = hasil_tenera.toFixed(2);
					if(hasil_tenera < 0)
					{
						var hasil_tenera = 0;
					}
					
					$('#pot_bjr').val(hasil_tenera).change();
                }
            }
        });   
        }); 
		*/
     // CARI POTONGAN DURA
        $(document).on('change',"#jml_tandan_dura" ,function() {
        var neto = $('#netto').autoNumeric('get');
        var jml_tandan = $('#jml_tandan').val();
        var tandan = $('#jml_tandan_dura').val();
        var hasilx_bjr = parseFloat(neto)/parseFloat(jml_tandan);
        var rendeman = $("#kelas").val();
        // var cccc = parseFloat(hasilx_bjr);
         var tandan_dura = hasilx_bjr;
        //var tandan_dura = $('#jml_tandan_dura').val();
		
        var url = '<?php echo site_url("pabrik/get_persen_dura"); ?>';
        var param = $.param({ 'tandan_dura' : tandan_dura });
        var id = $(this).attr('id');
        $.ajax({ // ajax call starts
            type : 'POST',
            url: url, // JQuery loads serverside.php
            dataType: 'json', // Choosing a JSON datatype
            data: param,
            success: function(out) // Variable data contains the data we get from serverside
            {   var n = out.data.length;
                if (n != 0) {
					/*
                    var tandan_dura = out.data;
                    var persen_dura = tandan_dura;
                    var tenera  = out.data[0].cpo_tenera;
					if(rendeman ==0)
					{
						var hasil_tenera = 0;
					}else{
                    var hasil_tenera = (rendeman-parseFloat(tenera)*0.6)*(parseFloat(tandan)/parseFloat(jml_tandan))/rendeman;
					var hasil_tenera = hasil_tenera.toFixed(2); 
					}
            		*/
					var hasil_tenera = 0;
                    $('#pot_dura').val(hasil_tenera).change();
                }
            }
        });   
        }); 
     
    //}
    
    $("#imgInp").change(function(){
        readURL(this);
    });

// end document ready   
});
function sortasi(){
    var wajib = $('#ptng_wajib').val();
    wajib = wajib.replace(/\,/g,'.');
    var pasir = $('#ptngn_pasir').val();
    pasir = pasir.replace(/\,/g,'.');
    var air   = $('#ptngn_air').val();
    air = air.replace(/\,/g,'.');
    var bjr   = $('#pot_bjr').val();
    bjr = bjr.replace(/\,/g,'.');
    var dura  = $('#pot_dura').val();
    dura = dura.replace(/\,/g,'.');
    var pjng  = $('#tkai_pjng').val();
    pjng = pjng.replace(/\,/g,'.');
    
    var neto = $('#netto').autoNumeric('get');  
    var tandan_mentah = $('#jml_tandan_mentah').val();
    tandan_mentah   = tandan_mentah.replace(/\,/g,'.');
    
    var pot_mentah = $('#pot_mentah').autoNumeric('get');
    var aad = parseFloat(pot_mentah)/parseFloat(neto)*100;
    
	var optionLokasi2 =  $('input[id^="optionLokasi"]:checked').val();
	
	if(optionLokasi2 == 2)
	{
		var  aadc = parseFloat(wajib)+parseFloat(pasir)+parseFloat(air)+parseFloat(aad); //internal
	}
	else {
		 //var  aadc = parseFloat(wajib)+parseFloat(pasir)+parseFloat(air)+parseFloat(bjr)+parseFloat(dura)+parseFloat(pjng)+parseFloat(aad); // external
		 var  aadc = parseFloat(wajib)+parseFloat(pasir)+parseFloat(air)+parseFloat(dura);
		}
   
    var tot_ptngn = aadc.toFixed(2)
    $('#tot_pot').val(tot_ptngn).change();
}

function calculate(){
    
    var bruto = $('#bruto').autoNumeric('get');
    var tarra = $('#tarra').autoNumeric('get');
    
    var bersih = parseFloat(bruto)-parseFloat(tarra);
    $('#netto').autoNumeric('set',bersih);
    calculate2();
    
}
function hitung_bjr(){
    var neto = $('#netto').autoNumeric('get');
    var tandan = $('#jml_tandan').val();
    var hasilx_bjr = parseFloat(neto)/parseFloat(tandan);

    var tandan_mentah = $('#jml_tandan_mentah').val();
    var potongan_bjr    = parseFloat(tandan_mentah)*parseFloat(hasilx_bjr);
    var pot_bjr2 = potongan_bjr.toFixed(2);
    
    //$('#hasil_bjr').val(hasilx_bjr).change();
    $('#pot_mentah').autoNumeric('set',pot_bjr2).change();
    sortasi();
}
function calculate2(){
    var dd = $('#tot_pot').val();
    var pot_mentah = $('#pot_mentah').autoNumeric('get');
    var netto = $('#netto').autoNumeric('get');
    var ff = parseFloat(netto)*parseFloat(dd)/100;
    //var  caca = parseFloat(ff.toFixed(2))+parseFloat(pot_mentah);
    var potongan = ff.toFixed(2);
    $('#potongan').autoNumeric('set',potongan).change();
    
    var potongan = $('#potongan').autoNumeric('get');

    var ddd = parseFloat(netto)-parseFloat(potongan);
    var tot_weight = ddd.toFixed(2);
    $('#total_weight').autoNumeric('set',tot_weight);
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
    $('.form-submit :input').not('#btn-proses,#optionLokasi1,#optionLokasi2,#get_bruto,#get_tarra,#input-tanggal,#optionBuah1,#optionBuah2,#imageId,#imageId2').removeAttr('disabled');
    var taranya = $('#tarra').autoNumeric('get');
    if(taranya ==0){
    $('#get_tarra').removeAttr('disabled');
    $('#imageId2').removeAttr('disabled');
    }
    $('#blok-key').hide();
    $("button[id^='btn-sync']").each(function(){
        var id = $(this).attr('id');
        update_notlock('#'+id,1);
    });
}

var reloadImage = function(imageId,foto_depan1,imageId2,foto_belakang2) {
    //path='http://admin:jakarta123@192.168.6.250/stw-cgi/video.cgi?msubmenu=snapshot&action=view&channel=1';
    //path2='http://admin:jakarta123@192.168.6.250/stw-cgi/video.cgi?msubmenu=snapshot&action=view&channel=2';  
    //path="http://www.nasa.gov/images/content/711375main_grail20121205_4x3_946-710.jpg";
    //path2="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcRK_d-XiL0exbeZcCtu522yvr9pIm08dEEY2J_hUyKnPQV2tcoA";
    var username = "<?php echo $user[1]; ?>";
    var password = "<?php echo $pass[1]; ?>";

    var url     = "<?php echo site_url('tool/get_image_cctv'); ?>";
    var channel = "<?php echo $ch[1]; ?>";
    param = "channel="+channel+"&username="+username+"&password="+password;
  

    $.ajax({ // ajax call starts
        url: url, // JQuery loads serverside.php
        dataType: 'json', // Choosing a JSON datatype
        data: param,
        type:'POST',
        success: function(data) // Variable data contains the data we get from serverside
        { 
            var src =   data.data;
            var canvas_masuk1 = document.getElementById(imageId);
            var context_masuk1 = canvas_masuk1.getContext('2d');
            var imageObj_masuk1 = new Image();
            imageObj_masuk1.crossOrigin = 'Anonymous';
            imageObj_masuk1.src =src;
            imageObj_masuk1.onload = function(){
                var imageAspectRatio_masuk1 = imageObj_masuk1.width / imageObj_masuk1.height;
                var canvasAspectRatio_masuk1 = canvas_masuk1.width / canvas_masuk1.height;
                var renderableHeight_masuk1, renderableWidth_masuk1, xStart, yStart;

                // If image's aspect ratio is less than canvas's we fit on height
                // and place the image centrally along width
                if(imageAspectRatio_masuk1 < canvasAspectRatio_masuk1) {
                    renderableHeight_masuk1 = canvas_masuk1.height;
                    renderableWidth_masuk1 = imageObj_masuk1.width * (renderableHeight_masuk1 / imageObj_masuk1.height);
                    xStart = (canvas_masuk1.width - renderableWidth_masuk1) / 2;
                    yStart = 0;
                }

                // If image's aspect ratio is greater than canvas's we fit on width
                // and place the image centrally along height
                else if(imageAspectRatio_masuk1 > canvasAspectRatio_masuk1) {
                    renderableWidth_masuk1 = canvas_masuk1.width
                    renderableHeight_masuk1 = imageObj_masuk1.height * (renderableWidth_masuk1 / imageObj_masuk1.width);
                    xStart = 0;
                    yStart = (canvas_masuk1.height - renderableHeight_masuk1) / 2;
                }

                // Happy path - keep aspect ratio
                else {
                    renderableHeight_masuk1 = canvas_masuk1.height;
                    renderableWidth_masuk1 = canvas_masuk1.width;
                    xStart = 0;
                    yStart = 0;
                }
                context_masuk1.clearRect(0, 0, 1000, 10000);
                context_masuk1.drawImage(imageObj_masuk1, xStart, yStart, renderableWidth_masuk1, renderableHeight_masuk1);

                 $("#"+foto_depan1).val(canvas_masuk1.toDataURL());
            };
        }
        });
    
    /* foto masuk kedua */

    var url = "<?php echo site_url('tool/get_image_cctv'); ?>";
    
    var channel = "<?php echo $ch[2]; ?>";
    param = "channel="+channel+"&username="+username+"&password="+password;

    $.ajax({ // ajax call starts
        url: url, // JQuery loads serverside.php
        dataType: 'json', // Choosing a JSON datatype
        data: param,
        type:'POST',
        success: function(data) // Variable data contains the data we get from serverside
        { 
            var src = data.data;    
            var canvas_masuk2 = document.getElementById(imageId2);
            var context_masuk2 = canvas_masuk2.getContext('2d');
            var imageObj_masuk2 = new Image();
            imageObj_masuk2.crossOrigin = 'Anonymous';
            imageObj_masuk2.src =src;
            imageObj_masuk2.onload = function(){
                var imageAspectRatio_masuk2 = imageObj_masuk2.width / imageObj_masuk2.height;
                var canvasAspectRatio_masuk2 = canvas_masuk2.width / canvas_masuk2.height;
                var renderableHeight_masuk2, renderableWidth_masuk2, xStart, yStart;

                // If image's aspect ratio is less than canvas's we fit on height
                // and place the image centrally along width
                if(imageAspectRatio_masuk2 < canvasAspectRatio_masuk2) {
                    renderableHeight_masuk2 = canvas_masuk2.height;
                    renderableWidth_masuk2 = imageObj_masuk2.width * (renderableHeight_masuk2 / imageObj_masuk2.height);
                    xStart = (canvas_masuk2.width - renderableWidth_masuk2) / 2;
                    yStart = 0;
                }

                // If image's aspect ratio is greater than canvas's we fit on width
                // and place the image centrally along height
                else if(imageAspectRatio_masuk2 > canvasAspectRatio_masuk2) {
                    renderableWidth_masuk2 = canvas_masuk2.width
                    renderableHeight_masuk2 = imageObj_masuk2.height * (renderableWidth_masuk2 / imageObj_masuk2.width);
                    xStart = 0;
                    yStart = (canvas_masuk2.height - renderableHeight_masuk2) / 2;
                }

                // Happy path - keep aspect ratio
                else {
                    renderableHeight_masuk2 = canvas_masuk2.height;
                    renderableWidth_masuk2 = canvas_masuk2.width;
                    xStart = 0;
                    yStart = 0;
                }
                 context_masuk2.clearRect(0, 0, 1000, 10000);
                context_masuk2.drawImage(imageObj_masuk2, xStart, yStart, renderableWidth_masuk2, renderableHeight_masuk2);

                 $("#"+foto_belakang2).val(canvas_masuk2.toDataURL());
            };
        }
    });
    
   
};

function load_masking(){
    $('input[id^="bruto"],input[id^="tarra"],input[id^="pot_mentah"],input[id^="netto"],input[id^="potongan"],input[id^="total_weight"]').autoNumeric('init', {aSep: '.', aDec: ','});   
    
}

</script>
<style>
canvas {
    border:1px solid black;
}
</style>
<h1 class="page-header">Form Timbangan</h1>
<div class="panel panel-default">
    <div class="panel-heading">
       <div class="row">
            <div class="col-md-12">
                <div class="form-inline">
                    <center>
                        <label style="font-size:24px;">Form Timbangan</label>
                        <div class="form-group">
                             <div id="blok-key" class="col-md-2" <?php if (isset($flag) && $flag == '2'){echo trim("style='display:block;'");}else{echo trim("style='display:none;'");}?>>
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
      <form role="form" method="POST" class="form-submit" action="<?php echo site_url('pabrik/proses_timbangan'); ?>" sync="-1">
               <div id="top-modul">
            <input id="modul" value="trans" style="display:none;"/>
            <input id="flag" value="<?php if(isset($flag)){ echo $flag; }else{ echo '1'; }?>" style="display:none;"/>
            <input id="method" name="method" value="insert:all" style="display:none;"/>
            <input id="user" style="display:none;" value="<?php echo $this->session->userdata['logged_in']['iduser']; ?>">
            <input id="month" style="display:none;" value="<?php echo date("m"); ?>">
            <input id="year" style="display:none;" value="<?php echo  date("Y"); ?>">
        </div>
                
          <div class="row">
          		<div class="col-lg-12">
              <div class="col-lg-3 col-md-4">
                        <div class="form-group">
                            <div class="panel panel-default">
                            <div class="panel-heading">
                             <strong>   Sumber Buah </strong>
                            </div>
                            <div class="panel-body">
                                <div class="form-group">
                                    <label class="radio-inline">
                                        <input type="radio" class="radio heading" name="optionLokasi" id="optionLokasi1" value="1" <?php if(isset($lokasi)&&($lokasi=='1')){echo "checked ";}else if(!isset($lokasi)){echo "checked";}?> <?php echo $headDisabled; ?> > External
                                    </label>
                                    <label class="radio-inline">
                                        <input type="radio" class="radio heading" name="optionLokasi" id="optionLokasi2" value="2" <?php if(isset($lokasi)&&($lokasi=='2')){echo "checked ";}?> <?php echo $headDisabled; ?>>Internal
                                    </label>
                                </div>
                            </div>
                        </div>                           
                        </div>
                        </div>
                        <!-- buah inti plasma -->
                        <div class="col-lg-5 col-md-4" style="display:none" id="jenis2">
                        <div class="form-group">
                            <div class="panel panel-default">
                            <div class="panel-heading">
                               <strong> Buah dari</strong>
                            </div>
                            <div class="panel-body">
                                <div class="row">
                            <div class="col-sm-2 col-md-3 col-lg-3 col-xs-2">
                                <div class="form-group">
                                    <label>PT/SITE</label>
                                    <div class="input-group custom-search-form">
                                        <input class="form-control" id="kode_pt2" name="kode_pt2" readonly="readonly" value="<?php if(isset($kode_pt2)){ echo $kode_pt2; } ?>">

                                        <input class="n_need form-control" id="no_lokasi2" style="display:none;">
                                        <span class="input-group-btn">
                                            <button id="btn-pt" class="btn btn-default btn-modal" type="button" url="<?php echo site_url('accounting/list_site'); ?>" label="PT/SITE" attr-option="1" attr-param="ispabrik=1" attr-table="kode_pt#no_lokasi#area#nama_pt#option_level" attr-hidden="no_lokasi#option_level" attr-target="site_list2">
                                                <i class="fa fa-chevron-down"></i>
                                            </button>
                                        </span>
                                    </div>
                                </div>
                            </div>
                            <div class="col-sm-10 col-md-9 col-lg-9">
                                <label>&nbsp;</label>
                                <div class="form-group">
                                    <input class="n_need form-control" readonly="readonly" id="nama_pt2" value="<?php if(isset($nama_pt2)){ echo trim($nama_pt2); } ?>">
                                </div>
                            </div>
                        </div>
                            </div>
                        </div>                           
                        </div>
            </div>
            <!-- option buah external -->
            <div class="col-lg-3 col-md-4" id="jenis1">
                        <div class="form-group">
                            <div class="panel panel-default">
                            <div class="panel-heading">
                             <strong>  Tipe Buah</strong>
                            </div>
                            <div class="panel-body">
                                <div class="form-group">
                                    <label class="radio-inline">
                                        <input type="radio" class="radio heading" name="optionTipe" id="optionTipe1" value="1" <?php if(isset($optionTipe)&&($optionTipe=='1')){echo "checked ";}else if(!isset($optionTipe)){echo "checked";}?> <?php echo $headDisabled; ?> > Standar
                                    </label>
                                    <label class="radio-inline">
                                        <input type="radio" class="radio heading" name="optionTipe" id="optionTipe2" value="2" <?php if(isset($optionTipe)&&($optionTipe=='2')){echo "checked ";}?> <?php echo $headDisabled; ?> disabled="disabled">Non Standar
                                    </label>
                                </div>
                            </div>
                        </div>                           
                        </div>
            </div>
            </div>
           <div class="row" style="padding-left:15px;">
                        <div class="col-sm-5 col-md-5 col-lg-2 col-xs-3">
                            <div class="form-group">
                                    <label>PT/SITE</label>
                                    <div class="input-group custom-search-form">
                                        <input class="form-control" id="kode_pt" name="kode_pt" value="<?php if(isset($kode_pt)){ echo $kode_pt; } ?>" readonly="readonly">
                                        <input class="n_need" id="no_lokasi" style="display:none;">
                                        <input class="n_need" id="max_value" value="0" style="display:none;">
                                        <span class="input-group-btn">
                                            <button <?php echo $buttonDisabled; ?> id="btn-pt" class="btn btn-default btn-modal" type="button" url="<?php echo site_url('accounting/list_site'); ?>" label="PT/SITE" attr-option="1" attr-table="kode_pt#no_lokasi#area#nama_pt#option_level" attr-hidden="no_lokasi#option_level" attr-target="site_list">
                                                <i class="fa fa-chevron-down"></i>
                                            </button>
                                        </span>
                                    </div>
                                </div>
                        </div>
                        <div class="col-sm-10 col-md-9 col-lg-6">
                            <label>&nbsp;</label>
                                <div class="form-group">
                                    <input class="form-control n_need" readonly="readonly" id="nama_pt" value="<?php if(isset($site['nama_pt'])){ echo $site['nama_pt']; } ?>">
                                </div></div>
                              
            <input style="display:none;" type="text" name="harga" id="harga" value="<?php if (isset($harga)){echo trim($harga);}?>">
            
                     <input style="display:none;" type="text" name="subsidi_harga" id="subsidi_harga" value="<?php if (isset($subsidi_harga)){echo trim($subsidi_harga);}?>">  
                     
                     <input style="display:none;" type="text" name="kelas" id="kelas" value="<?php if (isset($kelas)){echo trim($kelas);}?>">           
                                </div>  
        <div class="row">
                    <div class="col-md-7" style="padding-left:15px">
                        <div class="col-md-7">
                        <div class="form-group">
                            <label>No. Tiket</label>
                                <br><input class="form-control heading" readonly="readonly" id="nomer-id" name="nomer-id" value="<?php if (isset($notiket)){echo trim($notiket);}?>" <?php echo $buttonDisabled;?> ></td>
                        </div>
                        </div>
                         <div class="col-md-2">
                            <div class="form-group">
                                <label>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</label><br>
                                <button id="btn-proses" type="button" class="btn btn-danger btn-sm heading" <?php if(isset($notiket)){ echo 'disabled="disabled"'; } echo $buttonDisabled;?>>Proses No. tiket</button>
                            </div>
                         </div>
                        <div class="col-md-2 col-lg-3" >
                            <div class="form-group col-lg-12">
                                <label>Tanggal</label>
                                    <input class="form-control date detail"  id="input-tanggal" style="background-color:white !important;" name="tanggal" value="<?php if (isset($tanggal)){echo trim($tanggal);}else{echo $now;}?>" <?php echo $buttonDisabled;?> >
                            </div>
                        </div>
                    </div>              
                     
                                                                  
                </div>
                
                <div class="row" style="clear:both;">
           <div class="col-md-4 col-lg-8" style="padding-left:15px;">
                        <div id="jenis1" class="col-lg-3">
                        <div class="form-group">
                            <label>Supplier.</label>
                            <div class="input-group custom-search-form">
                                <input class="n_need form-control" id="kode_suplier" name="id_supplier" value="<?php if (isset($id_suplier)){echo trim($id_suplier);}?>" readonly="readonly">
                                <span class="input-group-btn">
                                    <button id="btn-supplier" class="btn btn-default btn-modal" type="button" <?php echo $buttonDisabled;?> url="<?php echo site_url("pabrik/get_id_supplier"); ?>" label="List SUPPLIER" attr-required="#kode_pt" attr-coloumn="kode_pt" attr-table="kode_pt#kode_suplier#nama_suplier#max_dura#subsidi" attr-target="ktp_list" attr-hidden="kode_pt#kelas#subsidi">
                                        <i class="fa fa-chevron-down"></i>
                                    </button>
                                </span>
                            </div>
                                </div>
                          </div>
                        <div id="jenis1" class="col-lg-6">
                            <div class="form-group">
                                <label>&nbsp;</label>
                                    <input class="form-control site heading" readonly="readonly" id="nama_suplier" style=" cursor:pointer !important; background-color:white !important;" name="supplier_name" value="<?php if (isset($nama_suplier)){echo trim($nama_suplier);}?>"  <?php echo $buttonDisabled;?>>
                                    <input type="hidden" class="form-control site heading" readonly="readonly" id="nama_suplier" style=" cursor:pointer !important; background-color:white !important;" name="supplier_id" value="<?php if (isset($id_supplier)){echo trim($id_supplier);}?>"  >
                                </td>
                            </div>
                        </div>
                        <div id="jenis2" style="display:none;" class="col-lg-10">
                        <div class="form-group">
                             <label>SPB.</label>
<input class="form-control" id="id_spb" name="id_spb" style="width: 400px;" value="<?php if (isset($id_suplier)){echo trim($id_suplier);}?>" <?php echo $buttonDisabled;?>>
                        </div>
                           
  
                              
                            </div>
                        </div>
                        
                     </div>         
        </div>
 
                <div class="row" style=" clear:both;">
                    <div class="col-md-12 col-lg-2">
                        <div class="form-group">
                            <label>No Kendaraan</label>
                                <input class="form-control detail"  id="no_mobil" style="background-color:white !important;" name="no_kendaraan" value="<?php if (isset($no_kendaraan)){echo trim($no_kendaraan);}?>"  <?php echo $buttonDisabled;?>>
                        </div>
                    </div>
                    <div class="col-md-5 col-lg-3">
                        <div class="form-group">
                            <label>Nama Pengemudi</label>
                                <input class="form-control detail"  id="nama_supir" style="background-color:white !important;" name="nm_supir" value="<?php if (isset($nm_supir)){echo trim($nm_supir);}?>"  <?php echo $buttonDisabled;?>>
                        </div>
                    </div>
                    <div class="col-md-5 col-lg-2">
                        <div class="form-group">
                            <label>Jam Masuk</label>
                                <input class="form-control detail"  id="jam_masuk" style="background-color:white !important;" name="jam_masuk" value="<?php if (isset($jam1)){echo trim($jam1);}else{echo $jam;}  ?>"  <?php echo $buttonDisabled;?>>
                        </div>
                    </div>
                    <div class="col-md-12 col-lg-2">
                        <div class="form-group">
                            <label>Jam Keluar</label>
                                <input class="form-control detail"  id="jam_keluar" style="background-color:white !important;" name="jam_keluar" value="<?php if (isset($jam_keluar)){echo trim($jam_keluar);}else{echo $jam2;}  ?>"  <?php echo $buttonDisabled;?>>
                        </div>
                    </div>
                </div>
                <div class="row" style="clear:both;">
               <div class="col-md-5 col-lg-3">
                        <div class="form-group">
                            <label>Keterangan</label>
                                <textarea name="ket" class="form-control detail"  id="ket" style="background-color:white !important; width:400px;" <?php echo $buttonDisabled;?>><?php if (isset($keterangan)){echo trim($keterangan);}?></textarea>
                        </div>
                    </div>
                </div>
 <div class="row" style="clear:left;">
               <div class="col-md-4 col-lg-5" style="text-align:center;">
                              
                            <input type="hidden" name="foto_masuk1" id="foto_depan1" value='<?php if(isset($foto_masuk1)){ echo $foto_masuk1; }else{ echo base_url().'img/truck.png'; } ?>'>

                            <canvas width="200px" crossorigin="Anonymous" height="120px"  id='myimage_masuk1'> </canvas>

                             <input type="hidden" name="foto_masuk2" id="foto_belakang1" value='<?php if(isset($foto_masuk2)){ echo $foto_masuk2; }else{ echo base_url().'img/truck.png'; } ?>'>                           
                            <canvas width="180px" crossorigin="Anonymous" height="120px"  id='myimage_masuk2'> </canvas>
                                     
                          <div style="position: relative; left:40px; bottom:0; margin-top:10px;">      <button id="imageId" type="button" class="btn btn-primary" onclick="reloadImage('myimage_masuk1','foto_depan1','myimage_masuk2','foto_belakang1')" <?php if(isset($foto_masuk1)){ echo 'disabled="disabled"'; } echo $buttonDisabled;?>>Ambil Gambar Mobil Masuk</button></div>            
                                </div>
               <div class="col-md-4 col-lg-5" style="text-align:center; clear:right;">
                              
                            <input type="hidden" name="foto_keluar1" id="foto_depan2" value='<?php if(isset($foto_keluar1)){ echo $foto_keluar1; }else{ echo base_url().'img/truck.png'; } ?>'>                           
                            <canvas width="180px" crossorigin="Anonymous" height="120px"  id='myimage_keluar1'> </canvas>
                            
                            <input type="hidden" name="foto_keluar2" id="foto_belakang2" value='<?php if(isset($foto_keluar2)){ echo $foto_keluar2; }else{ echo base_url().'img/truck.png'; } ?>'>                           
                            <canvas width="180px" crossorigin="Anonymous" height="120px"  id='myimage_keluar2'> </canvas>
                          <div style="position: relative; left:40px; bottom:0; margin-top:10px;">      <button id="imageId2" type="button" class="btn btn-primary" onclick="reloadImage('myimage_keluar1','foto_depan2','myimage_keluar2','foto_belakang2')" <?php if(isset($tarra)==0){ echo 'disabled="disabled"';  } else {echo '';}  echo $buttonDisabled;?>>Ambil Gambar Mobil Keluar</button></div>            
                                </div>
               </div>               
                <div class="row">&nbsp;</div>
                <!--<button id="btnBerat" type="button" class="btn btn-primary">Berat</button> &nbsp; <button id="btnSortasi" type="button" class="btn btn-primary">Sortasi</button>  -->
                <ul id="myTab" class="nav nav-tabs bar_tabs" role="tablist">
                          <li role="presentation" class="active"><a href="#tab_content1" id="btnBerat" role="tab" data-toggle="tab" aria-expanded="true"><strong>BERAT</strong></a>
                          </li>
                          <li role="presentation" class=""><a href="#tab_content2" role="tab" id="btnSortasi" data-toggle="tab" aria-expanded="false"><strong>SORTASI</strong></a>
                          </li>
                         
                        </ul>
        <div class="pembungkus" id="beratnya" style="margin-top:-20px;">
                        <div class="row">
                            
                        </div>
                        <h3>Berat</h3>
                        <div class="separator">&nbsp;</div>
                        <div class="separator">&nbsp;</div>
                        <div class="row">
                        
                      <div class="col-sm-6 col-md-6 col-lg-2">
                                <label>Berat Bruto</label>
                                 <div class="input-group">
                                  <input readonly="readonly" class="form-control number-field n_need" id="bruto" name="bruto" value="<?php if(isset($bruto)){ echo $bruto; }else{ echo '0';} ?>"  <?php echo $buttonDisabled;?>>
                                 <div class="group_separator"><b>Kg</b></div>
                            </div> 
                            </div>
                            
                         <div class="col-sm-3 col-md-2 col-lg-1">
                            <div class="form-group">
                                <label>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</label><br>
                         <button id="get_bruto" type="button" class="btn btn-danger btn-sm heading" <?php if(isset($bruto)){ echo 'disabled="disabled"'; } echo $buttonDisabled;?>>Get Weight</button>
                            </div>
                         </div>                
                            <div class="col-sm-2 col-md-3 col-lg-2">
                              <label>Berat Tarra</label>
                                
                                <div class="input-group">
                                    <input readonly="readonly" class="form-control number-field n_need" name="tarra" id="tarra" value="<?php if(isset($tarra)){ echo $tarra; }else{ echo '0';} ?>"  <?php echo $buttonDisabled;?>>
                                    <div class="group_separator"><b>Kg</b></div>
                                </div>
                                
                          </div>
                       <div class="col-sm-3 col-md-2 col-lg-1">
                            <div class="input-group">
                                <label>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</label><br>
                         <button id="get_tarra" type="button" class="btn btn-danger btn-sm heading" <?php if(isset($tarra)==0){ echo 'disabled="disabled"';  } else {echo '';}  echo $buttonDisabled;?>>Get Weight</button>
                            </div>
                         </div>    
                            
                        </div>
                        <div class="separator">&nbsp;</div>
                        <div class="row">
                               <div class="col-sm-2 col-md-3 col-lg-2 col-xs-2">
                                    <label>Berat Netto</label>
                                    <div class="input-group">
                                        <input readonly="readonly" class="form-control number-field n_need" id="netto" name="netto" value="<?php if(isset($netto)){ echo $netto; }else{ echo '0';} ?>" <?php echo $buttonDisabled;?>>
                                    <div class="group_separator"><b>Kg</b></div>
                                
                                    </div>
                            </div>
                        </div>
                        <div class="row">
                        <div class="col-sm-6 col-md-6 col-lg-2">
                                <label>Potongan</label>
                                <div class="input-group">
                                    <input readonly="readonly" class="form-control number-field n_need" id="potongan" name="potongan" value="<?php if(isset($potongan)){ echo $potongan; }else{ echo '0';} ?>" <?php echo $buttonDisabled;?>>
                                    <div class="group_separator"><b>Kg</b></div>
                                </div>
                        </div>
                    </div>
                         <div class="row">
                        <div class="col-sm-2 col-md-3 col-lg-5 col-xs-2 ">
                                <label><h3>Berat Bersih</h3></label>
                                <div class="input-group">
                                    <input readonly="readonly" class="form-control number-field n_need " id="total_weight" name="tot_weight" style="font-size:35px;height:50px;" value="<?php if(isset($tot_weight)){ echo $tot_weight; }else{ echo '0';} ?>" <?php echo $buttonDisabled;?>>
                                    <div class="group_separator"><b style="font-size:35px;height:50px;">Kg</b></div>
                                </div>
                            </div>
                        </div>
                        <div class="separator">&nbsp;</div>
                        
                        <div class="separator">&nbsp;</div>
                        
                        <div class="row">
                            <div class="col-sm-8 col-md-8 col-lg-8 col-xs-8">
                                <div class="form-group"></div>
                            </div>
                        </div>
                    </div>
                    <div class="pembungkus" id="sortasinya" style="display:none;  margin-top:-20px;">
                        <div class="row">
                            
                        </div>
                        <h3><u>Sortasi Umum</u></h3>
                        <div class="separator">&nbsp;</div>
                        <div class="separator">&nbsp;</div>
                        <div class="row">
                        <div class="col-md-12 col-lg-2" style="width:120px;">
                        <label>Jumlah Tandan</label>
                        <div class="form-group">
                            
                                <input class="form-control detail"  id="jml_tandan" style="width:90px; background-color:white !important;" name="jml_tandan" value="<?php if (isset($jml_tandan)){echo trim($jml_tandan);}else{ echo '0';} ?>"  <?php echo $buttonDisabled;?>>
                        </div>
                    </div>
                     <div class="col-md-12 col-lg-2" style="width:120px;" id="jenis1">
                     <label>Jml Tandan Dura</label>
                        <div class="form-group">
                                <input class="form-control detail"  id="jml_tandan_dura" style=" width: 90px; background-color:white !important;" name="jml_tandan_dura" value="<?php if (isset($jml_tandan_dura)){echo trim($jml_tandan_dura);}else{ echo '0';} ?>"  <?php echo $buttonDisabled;?>>
                        </div>
                    </div>
                    <div class="col-md-12 col-lg-2" style="width:170px; display:none;" id="jenis2">
                    <label>Jml Tandan underspek</label>
                        
                        <div class="form-group">
                            
                                <input class="form-control detail"  id="jml_tandan_mentah" style="width: 90px; background-color:white !important;" name="jml_tandan_mentah" value="<?php if (isset($jml_tandan_mentah)){echo trim($jml_tandan_mentah);}else{ echo '0';} ?>"  <?php echo $buttonDisabled;?>>
                        
                    </div>
                    </div>
                    <div class="col-sm-1 col-md-2 col-lg-2" style="width:160px; display:none;" id="jenis2">
                                <div class="form-group">
                                    <label>Potongan Buah Mentah</label>
                                    <div class="input-group custom-search-form">
                                        <input class="form-control right" id="pot_mentah" readonly="readonly" name="mentah" style="width:100px;" value="<?php if(isset($mentah)){ echo $mentah; }else{ echo '0';} ?>" <?php echo $buttonDisabled;?>>&nbsp;&nbsp; <label><h5>Kg</h5>
                                        <div class="group_separator"></div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-sm-6 col-md-6 col-lg-2" style="width:160px;">
                            <div class="form-group">
                                <label>Potongan Wajib</label>
                                <div class="input-group custom-search-form">
                                
                                <input class="form-control" id="ptng_wajib" readonly="readonly" name="pot_wajib" style="width:90px;" value="<?php if(isset($pot_wajib)){ echo $pot_wajib; }else{ echo '2';} ?>" <?php echo $buttonDisabled;?>>
                                     &nbsp;&nbsp; <label><h5>%</h5>
                                       <div class="group_separator"></div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-sm-6 col-md-6 col-lg-2">
                                <label>Pot. Pasir/Tanah/Ktr</label>
                                <div class="form-group">
                                  <select name="pot_pasir" class="form-control" id="ptngn_pasir" <?php echo $buttonDisabled;?>>
     <?php 
 if (isset($pot_pasir)){
     if($pot_pasir =='0'){
         $satu ='<option value="'.$pot_pasir.'">Bersih (0%)</option>';
         }
	else if($pot_pasir =='0.5'){
         $satu ='<option value="'.$pot_pasir.'">Kotor (0,5%)</option>';
        }
    else if($pot_pasir =='1'){
         $satu ='<option value="'.$pot_pasir.'">Kotor (1%)</option>';
        }
	else if($pot_pasir =='1.5'){
         $satu ='<option value="'.$pot_pasir.'">Kotor (1,5%)</option>';
        }
	else if($pot_pasir =='2'){
         $satu ='<option value="'.$pot_pasir.'">Kotor (2%)</option>';
        }
     echo $satu;
     }?>
    <option value="0">-- Pilih --</option>
    <option value="0">Bersih (0%)</option>
    <option value="0.5">Kotor (0,5%)</option>
    <option value="1">Bersih (1%)</option>
    <option value="1.5">Kotor (1,5%)</option>
    <option value="2">Kotor (2%)</option>
    </select>
                                </div>
                            </div>
                            <div class="col-sm-6 col-md-6 col-lg-2">
                                <div class="form-group">
                                    <label>Potongan Air/Hujan</label>
                                    <div class="input-group custom-search-form">
                                         <select name="pot_air" class="form-control" id="ptngn_air" <?php echo $buttonDisabled;?>>
    <?php 
 if (isset($pot_air)){
     if($pot_air =='0'){
         $satu ='<option value="'.$pot_air.'">Kering</option>';
         }
    else if($pot_air =='1'){
         $satu ='<option value="'.$pot_air.'">Hujan dlm Antrian</option>';
        }
    else if($pot_air =='2'){
         $satu ='<option value="'.$pot_air.'">Hujan dlm Perjalanan</option>';
        }
     echo $satu;
     }?>
    <option value="0">-- Pilih --</option>
     <option value="0">Kering (0%)</option>
    <option value="1">Hujan dlm Antrian (1%)</option>
    <option value="2">Hujan dlm Perjalanan (2%)</option>
   
    </select>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="separator">&nbsp;</div>
                        <div id="jenis1">
                          <h3><u>Sortasi Buah</u></h3>
                        <div class="separator">&nbsp;</div>
                        <div class="row">
                        
                            <div class="col-sm-6 col-md-6 col-lg-2" style="display:none;">
                                <label>Potongan BJR </label>
                                <div class="input-group">
                                    <input readonly="readonly" class="form-control right" id="pot_bjr" name="pot_bjr" value="0" <?php echo $buttonDisabled;?>>
                                    <div class="group_separator"><b>%</b></div>
                                </div>
                            </div>
                            <div class="col-sm-2 col-md-3 col-lg-2">
                                <label>Potongan Dura </label>
                                <div class="input-group">
                                    <input readonly="readonly" class="form-control right"  id="pot_dura" name="pot_dura" value="<?php if(isset($pot_dura)){ echo $pot_dura; }else{ echo '0';} ?>" <?php echo $buttonDisabled;?>>
                                    <div class="group_separator"><b>%</b></div>
                                </div>
                            </div>
                            <div class="col-sm-1 col-md-2 col-lg-2">
                                <div class="form-group">
                                    <label>Tangkai Panjang </label>
                                    <div class="input-group custom-search-form">
                                        <input class="form-control right" id="tkai_pjng" name="tkai_pjng" value="<?php if(isset($tkai_pjng)){ echo $tkai_pjng; }else{ echo '0';} ?>" <?php echo $buttonDisabled;?> readonly="readonly">
                                        <div class="group_separator"><b>%</b></div>
                                    </div>
                                </div>
                            </div>
                        </div> 
                        </div>
                        <div class="row">
                            
                            <div class="col-sm-8 col-md-8 col-lg-2">
                                  <label><h3><u>Total Potangan</u></h3></label>              
                                <div class="input-group">
                                    <input readonly='readonly' class="form-control right" id="tot_pot" name="tot_pot" value="<?php if(isset($tot_pot)){ echo $tot_pot; }else{ echo '0';} ?>" <?php echo $buttonDisabled;?>>
                                    <div class="group_separator"><b>%</b></div>
                                </div>
                            </div>
                            
                            
                        </div>
                        <div class="row">
                        
                        </div>
                        <div class="separator">&nbsp;</div>
                        
                        <div class="separator">&nbsp;</div>
                        
                        <div class="row">
                            <div class="col-sm-8 col-md-8 col-lg-8 col-xs-8">
                                <div class="form-group"></div>
                            </div>
                        </div>
                    </div>        
                <div class="row">&nbsp;</div>
                <!-- approved -->
                
                <!-- end approve -->
            <div class="row">&nbsp;</div>
                 <div class="row button-container">
                <div class="col-sm-9 col-md-8 col-lg-9 col-xs-9">
                <button id='btn-print1' type="button" class="btn btn-primary btn-sm" attr-url="<?php echo site_url("pabrik/cetak_tiket"); ?>" attr-coloumn="kode_pt#nomer-id" modul="report#1" style="margin-left:20px;" data-toggle="tooltip" data-placement="top" title="Cetak Sementara Terima Buah">
                        <p class="fa fa-file-text" style="margin:0 0 0px;"></p>
                    </button>
                <button id='btn-print1' type="button" class="btn btn-primary btn-sm" attr-url="<?php echo site_url("pabrik/cetak_tiket"); ?>" attr-coloumn="kode_pt#nomer-id" modul="report#3" style="margin-left:20px;" data-toggle="tooltip" data-placement="top" title="Cetak Sementara Terima Buah(Bukti)">
                        <p class="fa fa-file-text" style="margin:0 0 0px;"></p>
                    </button>    
                    
                    <button id='btn-print2' type="button" class="btn btn-primary btn-sm" attr-url="<?php echo site_url("pabrik/cetak_tiket"); ?>" attr-coloumn="kode_pt#nomer-id" modul="report#2" style="margin-left:20px;" data-toggle="tooltip" data-placement="top" title="Cetak Terima Buah">
                        <p class="fa fa-file-text" style="margin:0 0 0px;"></p>
                    </button>
                    <button id="btn-new" type="button" class="btn btn-primary btn-sm" url="<?php echo site_url('pabrik/trans_timbangan'); ?>" data-toggle="tooltip" data-placement="top" title="Transaksi baru">
                        <p class="fa fa-pencil" style="margin:0 0 0px;"></p>
                    </button>
                    <?php if($hak_akses['pabrik']['is_pbr_set10']=='t') {?>
                    <button <?php echo $buttonDisabled; ?> id="btn-delete" type="button" class="btn btn-danger btn-sm" data-toggle="tooltip" data-placement="top" title="Hapus transaksi" attr-data="#kode_pt,#nomer-id" url="<?php echo site_url('pabrik/trans_timbangan'); ?>">
                        <p class="fa fa-trash-o" style="margin:0 0 0px;"></p>
                    </button>
                    <?php } ?>
                    <button <?php echo $buttonDisabled; ?> id="btn-save" toogle="disable" type="button" class="btn btn-primary btn-sm" data-toggle="tooltip" data-placement="top" title="Simpan Semua" attr-coloumn="kode_pt#nomer-id">
                        <p class="fa fa-save" style="margin:0 0 0px;"></p>
                    </button>
                </div>
                <div class="col-sm-3 col-md-4 col-lg-3 col-xs-3">
                    

                    <button id="btn-batal" role="long" type="button" class="btn btn-warning btn-sm" style="background-color:#C26304;" attr-coloumn="kode_pt" attr-data="#kode_pt,#nomer-id">Entry Sortasi</button>
                </div>
            </div>
      </form>         
    </div>
</div>
<div class="modal fade" id="global-modal" tabindex="-1" role="dialog" aria-labelledby="global-modal-label" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
                <br>
                <div class="input-group custom-search-form">                   
                    <input type="text" class="form-control" placeholder="Search..." name="filterModal" id="searchModal1" title="tbl-sel-id-mandor">
                    <span class="input-group-btn">
                    <button class="btn btn-default" type="submit" id='search_modal' title='global-sel-id#searchModal1'>
                        <i class="fa fa-search"></i>
                    </button>                            
                    </span>
                </div>
            </div>
            <div id="modal-container">
                <div class="modal-body" style="max-height:420px; overflow-y:auto; cursor:pointer;">
                    <input type="hidden" id="tmp-no-lokasi">
                    <table  class="table table-hover" id="global-sel-id">
                        <tbody>
                            
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        <!-- /.modal-content -->
    </div>
    <!-- /.modal-dialog -->
</div>

