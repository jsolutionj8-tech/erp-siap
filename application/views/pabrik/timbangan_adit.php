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
    // var c = document.getElementById("myCanvas");
    // var ctx = c.getContext("2d");
    // var img = new Image();
    // img.onload = function() {
    //     ctx.drawImage(img, 0, 0);
    // };
    // img.src = 'https://cdn.sstatic.net/stackexchange/img/logos/so/so-icon.png';
    // setTimeout(function(){ console.log(c.toDataURL());}, 3000);

    // function convertImgToDataURLviaCanvas(url, callback, outputFormat) {
    //   // var img = new Image();
    //   // img.crossOrigin = 'Anonymous';
    //   // img.onload = function() {
    //     var canvas = document.createElement('CANVAS');
    //     var ctx = canvas.getContext('2d');
    //     var dataURL;
    //     var img = document.getElementById("blah");
    //     // canvas.height = img.height*2;
    //     // canvas.width = img.width*2;
    //     ctx.drawImage(img, 0, 0);
    //     dataURL = canvas.toDataURL(outputFormat);
    //     callback(dataURL);
    //     canvas = null;
    //   // };
    //   // img.src = url;
    // }
    //  convertImgToDataURLviaCanvas('https://cdn.sstatic.net/stackexchange/img/logos/so/so-icon.png', function(base64Img) {
    //   debugger;
    //   });

  // event.preventDefault();

var canvas = document.createElement('CANVAS');
var context = canvas.getContext('2d');
var imageObj = document.getElementById("blah");

var fitImageOn = function(canvas, imageObj) {
    
    var imageAspectRatio = imageObj.width / imageObj.height;
    var canvasAspectRatio = canvas.width / canvas.height;
    var renderableHeight, renderableWidth, xStart, yStart;

    // If image's aspect ratio is less than canvas's we fit on height
    // and place the image centrally along width
    if(imageAspectRatio < canvasAspectRatio) {
        renderableHeight = canvas.height;
        renderableWidth = imageObj.width * (renderableHeight / imageObj.height);
        xStart = (canvas.width - renderableWidth) / 2;
        yStart = 0;
    }

    // If image's aspect ratio is greater than canvas's we fit on width
    // and place the image centrally along height
    else if(imageAspectRatio > canvasAspectRatio) {
        renderableWidth = canvas.width
        renderableHeight = imageObj.height * (renderableWidth / imageObj.width);
        xStart = 0;
        yStart = (canvas.height - renderableHeight) / 2;
    }

    // Happy path - keep aspect ratio
    else {
        renderableHeight = canvas.height;
        renderableWidth = canvas.width;
        xStart = 0;
        yStart = 0;
    }
    context.drawImage(imageObj, xStart, yStart, renderableWidth, renderableHeight);
    
    console.log(canvas.toDataURL());
};

// /imageObj.onload = function() {
    fitImageOn(canvas, imageObj)
//};

     $("#input-site-id").change();
     $('#optionLokasi1').click(function(event) {  //on click 
// check select status
        $("div[id^='jenis1']").show();
        $("div[id^='jenis2']").hide(); 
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
 // load_masking();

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

                var url = '<?php echo site_url("accounting/get_by_pt"); ?>/'+$.trim(row[0]);
                $.ajax({ // ajax call starts
                    type : 'POST',
                    url: url, // JQuery loads serverside.php
                    dataType: 'json', // Choosing a JSON datatype
                    data: null,
                    success: function(data) // Variable data contains the data we get from serverside
                    {   
                        var n = data.data.length;
                        if (n != 0) {
                            $.each(data.data, function(i,row){
                                $('#max_value').val(row.nilai);
                            });
                        }else{
                            $('#max_value').val('0');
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
                
                $('#global-modal').modal('hide');

                var kode_pt = $('#kode_pt').val();
                

                if (kode_pt.length != 0) {
                    //load_data();
                }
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
                    var zero = new Padder(3);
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
                    var full_kode = 'Tiket.'+zero.pad(no_akhir)+'/'+kode_pt+'/'+month+'-'+year+'-'+user;
                    $('#nomer-id').val(full_kode);
                    $('#btn-proses').prop('disabled',true);
                }
            });    
        }
    });
		$(document).on('change',"#bruto" ,function() {
        calculate();
    });

    $(document).on('change',"#tarra" ,function() {
        calculate();
    });

    $(document).on('change',"#potongan" ,function() {
        calculate2();
    });

	 $(document).on('change',"#tot_weight" ,function() {
        calculate2();
    });
	 $(document).on('change',"#ptng_wajib" ,function() {
        sortasi();
    });
	$(document).on('change',"#ptngn_pasir" ,function() {
        sortasi();
    });
	$(document).on('change',"#ptngn_air" ,function() {
        sortasi();
    });
	$(document).on('change',"#pot_bjr" ,function() {
        sortasi();
    });
	$(document).on('change',"#pot_dura" ,function() {
        sortasi();
    });
	$(document).on('change',"#tkai_pjng" ,function() {
        sortasi();
    });
    $(document).on('change',"#tot_pot" ,function() {
        calculate2();
    });

    $('#get_bruto,#get_tarra').click(function(event) {  //on click 
        var url = '<?php echo site_url("tool/get_weight"); ?>';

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
                    $('#bruto').val(weight);
                }else{
                    $('#tarra').val(weight);
                }
                
            }
        });        
    });
// end document ready	
});
function sortasi(){
	var wajib = $('#ptng_wajib').val();
	var pasir = $('#ptngn_pasir').val();
	var air	  = $('#ptngn_air').val();
	var bjr	  = $('#pot_bjr').val();
	var dura  = $('#pot_dura').val();
	var pjng  = $('#tkai_pjng').val();
	var tot_ptngn = parseFloat(wajib)+parseFloat(pasir)+parseFloat(air)+parseFloat(bjr)+parseFloat(dura)+parseFloat(pjng);
	$('#tot_pot').val(tot_ptngn).change();
}

function calculate(){
	
    var bruto = $('#bruto').val();
    var tarra = $('#tarra').val();
    
    var bersih = parseFloat(bruto)-parseFloat(tarra);
    $('#netto').val(bersih);
	
	
}
function calculate2(){
	var potongan = $('#potongan').val();
	var netto = $('#netto').val();
	
	var tot_weight = parseFloat(netto)-parseFloat(potongan);
	$('#total_weight').val(tot_weight);
	
    var dd = $('#tot_pot').val();
    var bruto = $('#bruto').val();
    var ff = parseFloat(bruto)*parseFloat(dd)/100;
    //debugger
    $('#potongan').val(ff).change();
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

    $('.form-submit :input').not('#btn-proses,#optionLokasi1,#optionLokasi2').removeAttr('disabled');
    $('#blok-key').hide();
    $("button[id^='btn-sync']").each(function(){
        var id = $(this).attr('id');
        update_notlock('#'+id,1);
    });
}

</script>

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
              <div class="col-lg-3 col-md-4">
                        <div class="form-group">
                            <div class="panel panel-default">
                            <div class="panel-heading">
                                Lokasi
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
           <div class="row">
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
                                </div>                        </div>
                    </div>  
        <div class="row" style="position:relative;">
                    <div class="col-md-7" style="padding-left:0px">
                        <div class="col-md-7">
                        <div class="form-group">
                            <label>No. Tiket</label>
                                <br><input class="form-control heading" readonly="readonly" id="nomer-id" name="nomer-id" value="<?php if (isset($notiket)){echo trim($notiket);}?>" <?php echo $buttonDisabled;?> ></td>
                        </div>
                        </div>
                         <div class="col-md-2">
                            <div class="form-group">
                                <label>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</label>
                                <button id="btn-proses" type="button" class="btn btn-danger btn-sm heading" <?php if(isset($notiket)){ echo 'disabled="disabled"'; } echo $buttonDisabled;?>>Proses No. tiket</button>
                            </div>
                         </div>
                        <div class="col-md-2 col-lg-3" >
                            <div class="form-group col-lg-12">
                                <label>Tanggal</label>
                                    <input class="form-control date detail"  id="input-tanggal" style="background-color:white !important;" name="tanggal" value="<?php if (isset($tanggal)){echo trim($tanggal);}else{echo $now;}?>" <?php echo $buttonDisabled;?> >
                            </div>
                        </div>
                    </div>               <div class="col-md-4 col-lg-1" style="text-align:center; clear:right;">
                                    <input type='file' id="imgInp" name='imgInp' style="display:none;"/>
                                    <input type="hidden" name="foto" id="imageBio">
                                    <input type="hidden" id="urlnoPic" value="<?php echo base_url();?>img/truck.png">
                                    <img id="blah" crossorigin="Anonymous" onclick="document.getElementById('imgInp').click();" src="data:image/png;base64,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" width="200px" alt="your image" style="cursor:pointer;"/>
                              <div style="position: relative; left:40px; bottom:0; margin-top:10px;">      <button id="ambilfoto" type="button" class="btn btn-primary">Ambil Gambar</button></div>            
                                </div>                                  
                </div>
                <div class="row" style="position: absolute; top:250px;">
           <div class="col-md-4 col-lg-8" style="padding-left:0">
                        <div id="jenis1" class="col-lg-3">
                        <div class="form-group">
                            <label>Supplier.</label>
                            <div class="input-group custom-search-form">
                                <input class="n_need form-control" id="kode_suplier" name="id_supplier" value="<?php if (isset($id_suplier)){echo trim($id_suplier);}?>" readonly="readonly">
                                <span class="input-group-btn">
                                    <button id="btn-supplier" class="btn btn-default btn-modal" type="button" <?php echo $buttonDisabled;?> url="<?php echo site_url("pabrik/get_id_supplier"); ?>" label="List SUPPLIER" attr-required="#kode_pt" attr-coloumn="kode_pt" attr-table="kode_pt#kode_suplier#nama_suplier" attr-target="ktp_list" attr-hidden="kode_pt">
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
                        <div id="jenis2" style="display:none;" class="col-lg-5">
                            <label>SPB.</label>
                            <div class="input-group custom-search-form">
                                <input id="id_spb" name="id_spb" class="form-control heading" readonly="readonly" style="cursor:pointer !important; background-color:white !important;" value="<?php if (isset($id_suplier)){echo trim($id_suplier);}?>" <?php echo $buttonDisabled;?>>
                                <span class="input-group-btn">
                                    <button id="btn-skb" class="btn btn-default btn-modal" url="<?php echo site_url('pabrik/get_list_spb');?>" type="button" <?php echo $buttonDisabled;?> label="List SPB" attr-required="#kode_pt" attr-coloumn="kode_pt" attr-table="kode_pt#no_sj#nama_supir#no_mobil" attr-target="spb_list" attr-hidden="kode_pt#nama_supir#no_mobil">
                                        <i class="fa fa-chevron-down"></i>
                                    </button>
                                </span>
                            </div>
                        </div>
                        
		             </div>         
        </div>
 
                <div class="row">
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
                <div class="row">
               <div class="col-md-5 col-lg-3">
                        <div class="form-group">
                            <label>Keterangan</label>
                                <textarea class="form-control detail"  id="ket" style="background-color:white !important;" name="ket" <?php echo $buttonDisabled;?>><?php if (isset($keterangan)){echo trim($keterangan);}?></textarea>
                        </div>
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
                                <div class="form-group">
                                  <input class="form-control number-field n_need" readonly="readonly" id="bruto" name="bruto" value="<?php if(isset($bruto)){ echo $bruto; }else{ echo '0';} ?>"  <?php echo $buttonDisabled;?>>
                            </div> 
                            </div>
                            
      <div class="col-sm-3 col-md-2 col-lg-1">
                            <div class="form-group">
                                <label>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</label>
                         <button id="get_bruto" type="button" class="btn btn-danger btn-sm heading" <?php echo $buttonDisabled;?>>Get Weight</button>
                            </div>
                         </div>                
                            <div class="col-sm-2 col-md-3 col-lg-2">
                              <label>Berat Tarra</label>
                                
<div class="form-group">
                                    <input class="form-control number-field n_need" readonly="readonly" name="tarra" id="tarra" value="<?php if(isset($tarra)){ echo $tarra; }else{ echo '0';} ?>"  <?php echo $buttonDisabled;?>>
                                </div>
                                
                          </div>
                       <div class="col-sm-3 col-md-2 col-lg-1">
                            <div class="form-group">
                                <label>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</label>
                         <button id="get_tarra" type="button" class="btn btn-danger btn-sm heading" <?php echo $buttonDisabled;?>>Get Weight</button>
                            </div>
                         </div>    
                            
                        </div>
                        <div class="separator">&nbsp;</div>
                        <div class="row">
                            <div class="col-sm-6 col-md-6 col-lg-2">
                                <label>Potongan</label>
                                <div class="form-group">
                                    <input class="form-control number-field n_need" id="potongan" name="potongan" value="<?php if(isset($potongan)){ echo $potongan; }else{ echo '0';} ?>" <?php echo $buttonDisabled;?>>
                                </div>
                            </div>
                            <div class="col-sm-2 col-md-3 col-lg-2 col-xs-2">
                                <label>Berat Netto</label>
                                <div class="form-group">
                                    <input class="form-control number-field n_need" id="netto" name="netto" value="<?php if(isset($netto)){ echo $netto; }else{ echo '0';} ?>" <?php echo $buttonDisabled;?>>
                                </div>
                            </div>
                            <div class="col-sm-2 col-md-3 col-lg-2 col-xs-2">
                                <label>Total Weight</label>
                                <div class="form-group">
                                    <input class="form-control number-field n_need" id="total_weight" name="tot_weight" value="<?php if(isset($tot_weight)){ echo $tot_weight; }else{ echo '0';} ?>" <?php echo $buttonDisabled;?>>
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
                    <div class="pembungkus" id="sortasinya" style="display:none;  margin-top:-20px;">
                        <div class="row">
                            
                        </div>
                        <h3><u>Sortasi Umum</u></h3>
                        <div class="separator">&nbsp;</div>
                        <div class="separator">&nbsp;</div>
                        <div class="row">
                        <div class="col-md-12 col-lg-2">
                        <div class="form-group">
                            <label>Jumlah Tandan</label>
                                <input class="form-control detail"  id="jml_tandan" style="background-color:white !important;" name="jml_tandan" value="<?php if (isset($jml_tandan)){echo trim($jml_tandan);}else{ echo '0';} ?>"  <?php echo $buttonDisabled;?>>
                        </div>
                    </div>
                        
                            <div class="col-sm-6 col-md-6 col-lg-2">
                                <label>Potongan Wajib</label>
                                <div class="form-group">
                                      <select name="pot_wajib" class="form-control" id="ptng_wajib" <?php echo $buttonDisabled;?>>
 <?php 
 if (isset($pot_wajib)){
	 if($pot_wajib =='1'){
		 $satu ='<option value="'.$pot_wajib.'">Sedikit</option>';
		 }
	else if($pot_wajib =='2'){
		 $satu ='<option value="'.$pot_wajib.'">Sedang</option>';
		}
	else if($pot_wajib =='3'){
		 $satu ='<option value="'.$pot_wajib.'">Banyak</option>';
		}
	 echo $satu;
	 }?>
    <option value="0">-- Pilih --</option>
    <option value="1">Sedikit</option>
    <option value="2">Sedang</option>
    <option value="3">Banyak</option>
  </select>
                                </div>
                            </div>
                            <div class="col-sm-6 col-md-6 col-lg-2">
                                <label>Pot. Pasir/Tanah/Ktr</label>
                                <div class="form-group">
                                  <select name="pot_pasir" class="form-control" id="ptngn_pasir" <?php echo $buttonDisabled;?>>
     <?php 
 if (isset($pot_pasir)){
	 if($pot_pasir =='1'){
		 $satu ='<option value="'.$pot_pasir.'">Sedikit</option>';
		 }
	else if($pot_pasir =='2'){
		 $satu ='<option value="'.$pot_pasir.'">Sedang</option>';
		}
	else if($pot_pasir =='3'){
		 $satu ='<option value="'.$pot_pasir.'">Banyak</option>';
		}
	 echo $satu;
	 }?>
    <option value="0">-- Pilih --</option>
    <option value="1">Sedikit</option>
    <option value="2">Sedang</option>
    <option value="3">Banyak</option>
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
	 if($pot_air =='1'){
		 $satu ='<option value="'.$pot_air.'">Sedikit</option>';
		 }
	else if($pot_air =='2'){
		 $satu ='<option value="'.$pot_air.'">Sedang</option>';
		}
	else if($pot_air =='3'){
		 $satu ='<option value="'.$pot_air.'">Banyak</option>';
		}
	 echo $satu;
	 }?>
    <option value="0">-- Pilih --</option>
    <option value="1">Sedikit</option>
    <option value="2">Sedang</option>
    <option value="3">Banyak</option>
    </select>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="separator">&nbsp;</div>
                          <h3><u>Sortasi Buah</u></h3>
                        <div class="separator">&nbsp;</div>
                        <div class="row">
                        
                            <div class="col-sm-6 col-md-6 col-lg-2">
                                <label>Potongan BJR (%)</label>
                                <div class="form-group">
                                    <input class="form-control" id="pot_bjr" name="pot_bjr" value="<?php if(isset($pot_bjr)){ echo $pot_bjr; }else{ echo '0';} ?>" <?php echo $buttonDisabled;?>>
                                   
                                </div>
                            </div>
                            <div class="col-sm-2 col-md-3 col-lg-2 col-xs-2">
                                <label>Potongan Dura (%)</label>
                                <div class="form-group">
                                    <input class="form-control"  id="pot_dura" name="pot_dura" value="<?php if(isset($pot_dura)){ echo $pot_dura; }else{ echo '0';} ?>" <?php echo $buttonDisabled;?>>
                                </div>
                            </div>
                            <div class="col-sm-1 col-md-2 col-lg-2">
                                <div class="form-group">
                                    <label>Tangkai Panjang (%)</label>
                                    <div class="input-group custom-search-form">
                                        <input class="form-control" id="tkai_pjng" name="tkai_pjng" value="<?php if(isset($tkai_pjng)){ echo $tkai_pjng; }else{ echo '0';} ?>" <?php echo $buttonDisabled;?>>
                                    </div>
                                </div>
                            </div>
                        </div> 
                        <div class="row">
                            <div class="col-sm-8 col-md-8 col-lg-2">
                                <label>Total Potongan</label>                          
                                <div class="form-group">
                                    <input class="form-control" id="tot_pot" name="tot_pot" value="<?php if(isset($tot_pot)){ echo $tot_pot; }else{ echo '0';} ?>" <?php echo $buttonDisabled;?>>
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
                    <button id='btn-print2' type="button" class="btn btn-primary btn-sm" attr-url="<?php echo site_url("pabrik/cetak_tiket"); ?>" attr-coloumn="kode_pt#nomer-id" modul="report#2" style="margin-left:20px;" data-toggle="tooltip" data-placement="top" title="Cetak Terima Buah">
                        <p class="fa fa-file-text" style="margin:0 0 0px;"></p>
                    </button>
                    <button id="btn-new" type="button" class="btn btn-primary btn-sm" url="<?php echo site_url('pabrik/trans_timbangan'); ?>" data-toggle="tooltip" data-placement="top" title="Transaksi baru">
                        <p class="fa fa-pencil" style="margin:0 0 0px;"></p>
                    </button>
                    <button <?php echo $buttonDisabled; ?> id="btn-delete" type="button" class="btn btn-danger btn-sm" data-toggle="tooltip" data-placement="top" title="Hapus transaksi" attr-data="#kode_pt,#nomer-id" url="<?php echo site_url('landclear/permohonan_dana'); ?>">
                        <p class="fa fa-trash-o" style="margin:0 0 0px;"></p>
                    </button>
                    <button <?php echo $buttonDisabled; ?> id="btn-save" toogle="disable" type="button" class="btn btn-primary btn-sm" data-toggle="tooltip" data-placement="top" title="Simpan Semua" attr-coloumn="kode_pt">
                        <p class="fa fa-save" style="margin:0 0 0px;"></p>
                    </button>
                </div>
                <div class="col-sm-3 col-md-4 col-lg-3 col-xs-3">
                    

                    <button id="btn-batal" role="long" type="button" class="btn btn-warning btn-sm" style="background-color:#C26304;" attr-coloumn="kode_pt" attr-data="#kode_pt,#nomer-id">Batal Simpan</button>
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

