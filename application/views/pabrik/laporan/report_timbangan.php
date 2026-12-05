<script src="<?php echo base_url();?>js/main/global_modal.js"></script>
<script src="<?php echo base_url();?>js/main/global_component.js"></script>
<script src="<?php echo base_url();?>js/main/global_proses.js"></script>
<script>
// tooltip demo

$(document).keyup(function(e) {
     if (e.keyCode == 27) { // escape key maps to keycode `27`
        $('html').css('overflow-y','auto');
    }
});

$(document).ready(function() {
	loadDelimiter();
    $('#form-modal').modal('hide');
    var penampung = new Array();

    //CONTROLLER MAIN FORM
    load_masking();
    $("#btn-entry").click(function() {
        var kode_pt = $('#kode_pt').val();
       

        if (kode_pt.length == 0) {
            jAlert("Kode PT kosong Bos!!","Warning");
        }else{
            $('#form-modal').modal('show');
            $('html').css('overflow-y','hidden');
        }
    });
	$("#btn-submit4").click(function(){
		var adj = $('#adj-id').val();
		if(adj ==''){
			jAlert('No Adjustment Harus Diisi','warning');
			return false;
		}
		
	})
    //CONTROLLER MODAL FORM

    $(document).on('click', '#global-sel-id tr' ,function() {

        var row = $(this).find('td').map(function() {
           return $(this).text();
        }).get();

        var modal = $('#global-sel-id').attr('modal');

        if (modal == 'site_list') {
            if (typeof row[1] !== "undefined" && row[0] != "") {
                $('#kode_pt').val($.trim(row[0]));
                get_site_name('<?php echo site_url("accounting/get_accounting_pt_name"); ?>',$.trim(row[0]),$.trim(row[1]));
                $('#no_lokasi').val($.trim(row[2]));
                $('#global-modal').modal('hide');
            }
        }else if (modal == 'site_list2') {
            if (typeof row[1] !== "undefined" && row[0] != "") {
                $('#kode_pt2').val($.trim(row[0]));
                get_site_name('<?php echo site_url("accounting/get_accounting_pt_name"); ?>',$.trim(row[0]),$.trim(row[1]),'nama_pt2');
                $('#no_lokasi2').val($.trim(row[2]));
                $('#global-modal').modal('hide');
            }
        }
		else if (modal == 'noreg_list') {
            if (typeof row[0] !== "undefined") {
                $('#nomer-id').val($.trim(row[0]));
               
                $('#global-modal').modal('hide');
        
            }
        }
		else if (modal == 'adj_list') {
            if (typeof row[0] !== "undefined") {
                $('#adj-id').val($.trim(row[0]));
               
                $('#global-modal').modal('hide');
        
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
    });
	$('#optionLokasi1').click(function(event) {  //on click 
// check select status
        $("div[id^='jenis1']").show();
        $("div[id^='jenis2']").hide(); 
    });

    $('#optionLokasi2').click(function(event) {  //on click    
        $("div[id^='jenis1']").hide();
        $("div[id^='jenis2']").show();        
    });
	$('#optionLokasi3').click(function(event) {
		$("div[id^='jenis1']").hide();
        $("div[id^='jenis2']").hide();    
	});
});

function load_masking(){
    $('input[id^="harga_"],input[id^="total_"],#t_nilai_tanah,#t_inti').autoNumeric('init', {aSep: '.', aDec: ','});   
    $('input[id^="total"]').autoNumeric('init', {aSep: '.', aDec: ','});  
}

</script>
<h1 class="page-header">Report Timbangan</h1>

<div class="panel panel-default">
    <div class="panel-heading">
        <div class="row">
            <div class="col-sm-12 col-md-12 col-lg-12 col-xs-12">
                <div class="form-inline">
                    <center>
                        <label style="font-size:24px;">Report Timbangan</label>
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
        
        <form role="form" method="POST" action="<?php echo site_url('pabrik/cetak_tiket2'); ?>"  class="report_form" target="_blank">
            <div class="row-fluid">
                <!--LEFT COL-->
                <div class="col-sm-6 col-md-6 col-lg-6 col-xs-6">
    <input name="is_report" value="yes" style="display:none;"/>             
                  <div class="row">
                            <div class="col-sm-2 col-md-3 col-lg-3 col-xs-2">
                                <div class="form-group">
                                    <label>PT/SITE</label>
                                    <div class="input-group custom-search-form">
                                        <input class="form-control" id="kode_pt" name="kode_pt" readonly="readonly" value="<?php if(isset($kode_pt)){ echo $kode_pt; } ?>">

                                        <input class="n_need form-control" id="no_lokasi" style="display:none;">
                                        <span class="input-group-btn">
                                            <button id="btn-pt" class="btn btn-default btn-modal" type="button" url="<?php echo site_url('accounting/list_site'); ?>" label="PT/SITE" attr-option="1" attr-table="kode_pt#no_lokasi#area#nama_pt#option_level" attr-hidden="no_lokasi#option_level" attr-target="site_list">
                                                <i class="fa fa-chevron-down"></i>
                                            </button>
                                        </span>
                                    </div>
                                </div>
                            </div>
                            <div class="col-sm-10 col-md-9 col-lg-9">
                                <label>&nbsp;</label>
                                <div class="form-group">
                                    <input class="n_need form-control" readonly="readonly" id="nama_pt" value="<?php if(isset($nama_pt)){ echo $nama_pt; } ?>">
                                </div>
                            </div>
                        </div>  
                    
                    <div class="separator">&nbsp;</div>
                    
                    <div class="row">
                        <div class="col-sm-12 col-md-12 col-lg-6 col-xs-12">
                            <label>Nomor Tiket</label>
                            <div class="input-group custom-search-form">
                                <input id="nomer-id" name="nomer-id" class="form-control" value="">
                                <span class="input-group-btn">
                                    <button id="btn-noreg" class="btn btn-default btn-modal" type="button" url="<?php echo site_url("pabrik/get_list_notiket"); ?>" label="List NoTiket"   attr-required="#kode_pt" attr-coloumn="kode_pt" attr-table="notiket" attr-target="noreg_list" attr-hidden="" >
                                                <i class="fa fa-chevron-down"></i>
                                            </button>
                                </span>
                            </div>
                        </div>
						<div class="col-sm-12 col-md-12 col-lg-6 col-xs-12">
                            <label>Nomor Adjustment</label>
                            <div class="input-group custom-search-form">
                                <input id="adj-id" name="adj-id" class="form-control" value="">
                                <span class="input-group-btn">
                                    <button id="btn-adj" class="btn btn-default btn-modal" type="button" url="<?php echo site_url("pabrik/get_list_adj"); ?>" label="List Adjustment"   attr-required="#kode_pt" attr-coloumn="kode_pt" attr-table="noadjust" attr-target="adj_list" attr-hidden="" >
                                                <i class="fa fa-chevron-down"></i>
                                            </button>
                                </span>
                            </div>
                        </div>
                        <!-- filter supplier -->
       <div class="col-md-4 col-lg-8" style="padding-left:5px;">
                        
                        <div class="form-group col-lg-5">
                            <label>Supplier.</label>
                            <div class="input-group custom-search-form">
                                <input class="n_need form-control" id="kode_suplier" name="id_supplier" >
                                <span class="input-group-btn">
                                    <button id="btn-supplier" class="btn btn-default btn-modal" type="button" url="<?php echo site_url("pabrik/get_id_supplier"); ?>" label="List SUPPLIER" attr-required="#kode_pt" attr-coloumn="kode_pt" attr-table="kode_pt#kode_suplier#nama_suplier#max_dura#subsidi" attr-target="ktp_list" attr-hidden="kode_pt#kelas#subsidi">
                                        <i class="fa fa-chevron-down"></i>
                                    </button>
                                </span>
                            </div>
                                </div>
                          
                        <div class="col-lg-6">
                            <div class="form-group">
                                <label>&nbsp;</label>
                                    <input class="form-control site heading" readonly="readonly" id="nama_suplier" style=" cursor:pointer !important; background-color:white !important;" name="supplier_name">
                                    <input type="hidden" class="form-control site heading" readonly="readonly" id="nama_suplier" style=" cursor:pointer !important; background-color:white !important;" name="supplier_id" value="<?php if (isset($id_supplier)){echo trim($id_supplier);}?>"  >
                                </td>
                            </div>
                        </div>  
                        </div>                 
                    </div>
                    
                    
                </div>
                <div class="row">
                    <div class="col-lg-3 col-md-4">
                        <div class="form-group">
                            <div class="panel panel-default">
                            <div class="panel-heading">
                               <strong> Lokasi</strong>
                            </div>
                            <div class="panel-body">
                                <div class="form-group">
                                    <label class="radio-inline">
                                        <input type="radio" class="radio heading" name="optionLokasi" id="optionLokasi1" value="1"> External
                                    </label>
                                    <label class="radio-inline">
                                        <input type="radio" class="radio heading" name="optionLokasi" id="optionLokasi2" value="2">Internal
                                    </label>
                                    <label class="radio-inline">
                                        <input type="radio" class="radio heading" name="optionLokasi" id="optionLokasi3" value="3" checked="checked">Keseluruhan
                                    </label>                           
                                </div>
                            </div>
                        </div>                           
                        </div>
            </div>
					<div class="row">
					<div class="col-lg-5 col-md-4" id="jenis2" style="display:none;">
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
                                        <input class="form-control" id="kode_pt2" name="kode_pt2" readonly="readonly" value="<?php if(isset($kode_pt)){ echo $kode_pt; } ?>">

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
                                    <input class="n_need form-control" readonly="readonly" id="nama_pt2" value="<?php if(isset($nama_pt)){ echo $nama_pt; } ?>">
                                </div>
                            </div>
                        </div>
                            </div>
                        </div>                           
                        </div>
					</div>
					<div class="col-lg-2 col-md-4" id="jenis1" style="display:none;">
                        <div class="form-group">
                            <div class="panel panel-default">
                            <div class="panel-heading">
                               <strong> Tipe Buah</strong>
                            </div>
                            <div class="panel-body">
                                <div class="form-group">
    								<label class="radio-inline">
                                        <input type="radio" class="radio heading" name="optionTipe" id="optionTipe1" value="4">Standar
                                    </label>   
									<label class="radio-inline">
                                        <input type="radio" class="radio heading" name="optionTipe" id="optionTipe2" value="5" disabled>Non Standar
                                    </label>                            
                                </div>
                            </div>
                        </div>                           
                        </div>
            		</div>
            </div>
		    </div>
                <!--LEFT COL-->
                <div class="col-sm-6 col-md-6 col-lg-7 col-xs-6">
                    
                    
                    
                    <div class="row">
                        <div class="col-sm-4 col-md-5 col-lg-4 col-xs-4">
                            <label>Tgl</label>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-sm-4 col-md-5 col-lg-4 col-xs-4">
                            <input id="date1" name="date1" class="form-control datetime" value="<?php echo date('01/m/Y'); ?>"/>
                        </div>
                        <div class="col-sm-1 col-md-2 col-lg-1 col-xs-1" style="padding-top:5px;">
                            <label>s.d</label>
                        </div>
                        <div class="col-sm-4 col-md-5 col-lg-4 col-xs-4">
                            <input id="date2" name="date2" class="form-control datetime" value="<?php echo date('d/m/Y'); ?>"/>
                        </div>
                    </div>
                    <div class="separator">&nbsp;</div>
                     <br>
                    
                </div>
            </div>
            <div class="row">&nbsp;</div>
            <div class="row">&nbsp;</div>
            <div style="padding-left:15px;">
                <div class="row">
                    <div class="col-md-6">
                    
                        <button id="btn-submit1" name="tipe" value="1" type="button" class="btn btn-primary report-modal" title="Cetak TBS" ><p class="fa fa-file-text" style="margin:0 0 0px;"></p></button> 
                        <?php if($hak_akses['pabrik']['is_pbr_set10']=='t') {?>
                         <button id="btn-submit2" name="tipe" value="2" type="button" class="btn btn-primary report-modal" title="Cetak Laporan Tagihan" ><p class="fa fa-file-text" style="margin:0 0 0px;"></p></button> 
                         <button id="btn-submit3" name="tipe" value="3" type="button" class="btn btn-primary report-modal" title="Rekap Tonase Dan Rupiah Pemasok" ><p class="fa fa-file-text" style="margin:0 0 0px;"></p></button>
						<button id="btn-submit4" name="tipe" value="adj" type="button" class="btn btn-primary report-modal" title="Rekap Adjustment" ><p class="fa fa-file-text" style="margin:0 0 0px;"></p></button>
                        <?php } ?>
                    </div>        
                </div>
            </div>
        </form>         
    </div>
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
                    <table  class="table table-hover" id="global-sel-id">
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- /.modal -->