<?php
$buttonDisabled="";
if (isset($flag) && $flag == '2'){
    $buttonDisabled="disabled";
}
?>
<script src="<?php echo base_url();?>js/main/global_modal.js"></script>
<script src="<?php echo base_url();?>js/main/global_component.js"></script>
<script src="<?php echo base_url();?>js/main/global_proses.js"></script>
<script>
// tooltip demo
$(document).ready(function() {
load_masking();
    $(document).on('click', '#global-sel-id tr' ,function() {
        var row = $(this).find('td').map(function() {
           return $(this).text();
        }).get();
        var modal = $('#global-sel-id').attr('modal');
        
        if (modal == 'site_list') {
            if (typeof row[3] !== "undefined") {
                $('#kode_pt').val($.trim(row[0]));
                get_site_name('<?php echo site_url("accounting/get_accounting_pt_name"); ?>',$.trim(row[0]),$.trim(row[1]));
                $('#global-modal').modal('hide');
                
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
		 else if (modal.indexOf('kode_kontraktor') >= 0) {
            if (typeof row[0] !== "undefined") {
                var index = modal.replace('kode_kontraktor','');
                $('#id-kontraktor'+index).val($.trim(row[0]));
                $('#nama_kontraktor'+index).val($.trim(row[1]));
                $('#global-modal').modal('hide');
            }
        }
	else if (modal.indexOf('kode_barcode') >= 0) {
            if (typeof row[0] !== "undefined") {
                var index = modal.replace('kode_barcode','');
                $('#id-barcode'+index).val($.trim(row[0]));
                $('#nama_barcode'+index).val($.trim(row[1]));
				$('#harga'+index).autoNumeric('set',$.trim(row[2]));
                $('#global-modal').modal('hide');
				hitung_total();				
            }
        }
    });
$("#btn-proses").click(function() {
        var kode_pt = $('#kode_pt').val();
        if (typeof kode_pt === "undefined" || kode_pt.length == 0) {
            jAlert('KODE PT KOSONG!','Warning');
            return false;
        }else{
            var url = '<?php echo site_url("accounting/get_last_noreg"); ?>';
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
                    var full_kode = 'Trx.'+zero.pad(no_akhir)+'/'+kode_pt+'/'+month+'-'+year+'-'+user;
                    $('#nomer-id').val(full_kode);
                    $('#btn-proses').prop('disabled',true);
                }
            });    
        }
    });
});

function load_masking(){
    $('input[id^="harga"]').autoNumeric('init', {aSep: '.', aDec: ','}); 
	$('input[id^="total"]').autoNumeric('init', {aSep: '.', aDec: ','}); 
}
$(document).on('change','#qty,#harga',function(){
	hitung_total();
});
function hitung_total(){
	var harganya     = $('#harga').autoNumeric('get');
	var qtynya       = $('#qty').val();
	var totalnya	 = parseFloat(qtynya)*parseFloat(harganya);
	$('#total').autoNumeric('set',totalnya);
}
function reset_transaction(){

    $('.form-submit :input').not('#btn-proses').removeAttr('disabled');
    $('#blok-key').hide();
    $("button[id^='btn-sync']").each(function(){
        var id = $(this).attr('id');
        update_notlock('#'+id,1);
    });
}
function complete_transaction(){
    $('.form-submit :input').not('#btn-batal,#btn-print1, :checkbox').attr('disabled','disabled');
    $("button[id^='btn-sync']").each(function(){
        var id = $(this).attr('id');
        update_lock('#'+id,2);
        //next_lock('#'+id,2);
		
    });
$('#blok-key').show();
    $(".primary-key").each(function(){
        var value = $(this).val();
        $(this).next().val(value);
    });
}
</script>
<h1 class="page-header">Transaksi Pinjaman Solar</h1>
<h5><a href="<?php echo site_url('accounting');?>">Akuntansi</a> / Transaksi Pinjaman Solar</h5>
<div class="panel panel-default">
    <div class="panel-heading header-container">
        <div class="row">
            <div class="col-sm-12 col-md-12 col-lg-12 col-xs-12">
                <div class="form-inline">
                    <center>
                        <label style="font-size:24px;" class="header-label">Transaksi Pinjaman Solar</label>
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
        <form role="form" method="POST" action="<?php echo site_url('accounting/proses_pinjaman_solar'); ?>"   class="form-submit" name="" sync="-1">
            <!--##-->
            <div id="top-modul">
                <input id="modul" value="trans" style="display:none;"/>
                <input id="h_flag" value="<?php if(isset($h_flag)){ echo $h_flag; }else{ echo '1'; }?>" style="display:none;"/>
                <input id="method" name="method" value="insert:all" style="display:none;"/>
                <input id="user" style="display:none;" value="<?php echo $this->session->userdata['logged_in']['iduser']; ?>">
            <input id="month" style="display:none;" value="<?php echo date("m"); ?>">
            <input id="year" style="display:none;" value="<?php echo  date("Y"); ?>">
            </div>
            <!--##-->
            <!--MIDDLE COL-->
            <div id="head-modul">
                <div>
                    <div class="row">
                        <div class="col-sm-2 col-md-3 col-lg-2 col-xs-2">
                            <div class="form-group">
                                <label>PT/SITE</label>
                                <div class="input-group custom-search-form">
                                    <input class="form-control" id="kode_pt" name="kode_pt" value="<?php if(isset($kode_pt)){ echo $kode_pt; } ?>"  readonly="readonly">
                                    <span class="input-group-btn">
                                        <button <?php echo $buttonDisabled; ?> id="btn-pt" class="btn btn-default btn-modal" type="button" url="<?php echo site_url('accounting/list_site'); ?>" label="PT/SITE" attr-option="1" attr-table="kode_pt#no_lokasi#area#nama_pt#option_level" attr-hidden="no_lokasi#option_level" attr-target="site_list">
                                            <i class="fa fa-chevron-down"></i>
                                        </button>
                                    </span>
                                </div>
                            </div>
                        </div>
                        <div class="col-sm-10 col-md-10 col-lg-6 col-xs-10">
                            <label>&nbsp;</label>
                            <div class="form-group">
                                <input class="form-control" readonly="readonly" id="nama_pt" value="<?php if(isset($site['nama_pt'])){ echo $site['nama_pt']; } ?>">
                            </div>
                        </div>
                    </div>
                    <div class="separator">&nbsp;</div>
                </div>
            </div>
            <div class="row">
            <div id="head-modul">
                        <div class="col-sm-9 col-md-4 col-lg-4 col-xs-4">
                        	<div class="form-group">
                            <label>Nomor Transaksi</label>
                            <input id="nomer-id" name="nomer-id" class="form-control" readonly="readonly" value="<?php if(isset($noreg)){ echo $noreg; } ?>" >
                            </div>
                        </div>
                        <div class="col-sm-2 col-md-2 col-lg-2 col-xs-2">
                            <label>&nbsp;</label><br>
                            <button id="btn-proses" type="button" class="btn btn-success btn-sm proses" <?php if(isset($noreg)){ echo 'disabled="disabled"'; } ?> <?php echo $disabled; ?> >Proses </button>
                        </div>
                        <div class="col-sm-4 col-md-5 col-lg-2 col-xs-3">
                            <div class="form-group">
                                <label>Tanggal Permohonan</label>
                                <input <?php echo $disabled; ?> id="input-date" name="input-date" class="form-control datetime" value="<?php if(isset($tgl_trx)){ echo $tgl_trx; }else{ echo date('d/m/Y'); }?>"/>
                            </div>
                        </div>
                    </div>
                  </div>
                  
            <div class="row">&nbsp;</div>
            <div id="head-modul">
                <div>
                    <div class="row">
                        <div class="col-sm-2 col-md-3 col-lg-2 col-xs-2">
                            <label>Kontraktor</label>
                            <div class="input-group custom-search-form">
                                <input class="form-control site heading" readonly="readonly" id="id-kontraktor" style=" cursor:pointer !important; background-color:white !important;" name="id_kontraktor" value="<?php if (isset($id_kontraktor)){echo trim($id_kontraktor);}?>"  <?php echo $buttonDisabled; ?> ></td>
                                <span class="input-group-btn">
                                    <button <?php echo $buttonDisabled; ?> id="btn-kode" class="btn btn-default btn-modal" type="button" url="<?php echo site_url('accounting/get_list_kontraktor'); ?>" label="LIST Kontraktor" attr-coloumn="kode_pt" attr-required="#kode_pt" attr-table="kode_kontraktor#nama_kontraktor" attr-target="kode_kontraktor">
                                            <i class="fa fa-chevron-down"></i>
                                        </button>
                                </span>
                            </div>
                        </div>
                        <div class="col-sm-10 col-md-10 col-lg-4 col-xs-10">
                            <label>&nbsp;</label>
                            <div class="form-group">
                                <input class="form-control" readonly="readonly" id="nama_kontraktor" name="nama_kontraktor" value="<?php if (isset($nama_kontraktor)){echo trim($nama_kontraktor);}?>">
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-sm-2 col-md-3 col-lg-2 col-xs-2">
                            <label>Barcode</label>
                            <div class="input-group custom-search-form">
                                <input class="form-control site heading" readonly="readonly" id="id-barcode" style=" cursor:pointer !important; background-color:white !important;" name="id_barcode" value="<?php if (isset($id_barcode)){echo trim($id_barcode);}?>"  <?php echo $buttonDisabled; ?> ></td>
                                <span class="input-group-btn">
                                    <button <?php echo $buttonDisabled; ?> id="btn-barcode" class="btn btn-default btn-modal" type="button" url="<?php echo site_url('accounting/get_list_barcode'); ?>" label="LIST BARCODE" attr-coloumn="kode_pt" attr-required="#kode_pt" attr-table="kode_barcode#nama_barang#harga_pokok" attr-target="kode_barcode">
                                            <i class="fa fa-chevron-down"></i>
                                        </button>
                                </span>
                            </div>
                        </div>
                        <div class="col-sm-10 col-md-10 col-lg-4 col-xs-10">
                            <label>&nbsp;</label>
                            <div class="form-group">
                                <input class="form-control" readonly="readonly" id="nama_barcode" name="nama_barcode" value="<?php if (isset($nama_barang)){echo trim($nama_barang);}?>">
                            </div>
                        </div>
                        
                    </div>
                    <div class="row">
                    <div class="col-md-5 col-lg-3">
                        <div class="form-group">
                            <label>Keterangan</label>
                                <textarea name="ket" class="form-control detail"  id="ket" style="background-color:white !important; width:400px;" <?php echo $buttonDisabled; ?>><?php if (isset($keterangan)){echo trim($keterangan);}?></textarea>
                        </div>
                    </div>
                    <div class="separator">&nbsp;</div>
                    <div class="row">
                    <div class="col-lg-12">
                    <div class="col-lg-3 col-md-4"><br>
                        <div class="form-group">
                            <div class="panel panel-default">
                            <div class="panel-heading">
                             <strong>Metode Pengembalian</strong>
                            </div>
                            <div class="panel-body">
                                <div class="form-group">
                                    <label class="radio-inline">
                                        <input type="radio" class="radio heading" name="optpengembalian" id="optionLokasi1" value="1" <?php if(isset($lokasi)&&($lokasi=='2')){echo "checked ";} echo $buttonDisabled; ?>  disabled="disabled"> Solar
                                    </label>
                                    <label class="radio-inline">
                                        <input type="radio" class="radio heading" name="optpengembalian" id="optionLokasi2" value="2" <?php if(isset($lokasi)&&($lokasi=='2')){echo "checked ";} if(!isset($lokasi)) {echo "checked";}?> <?php echo $buttonDisabled; ?>>Pemotongan BAHP
                                    </label>
                                </div>
                            </div>
                        </div>                           
                        </div>
                        </div>
                        <div class="col-lg-4 col-md-6"><br>
                        <div class="pembungkus" style="padding:5px;">
                            <div class="row">
                            <div class="col-md-12" >
                                 <div class="form-inline pembungkus-lokasi" style="float:left;">
                                <div class="form-group" style="margin-bottom:10px">
                                    <label style="width:100px"> QTY</label>
                                        : <input class="form-control"  id="qty" style="text-align:right;" name="qty" value="<?php if (isset($qty)){echo $qty;} else echo "0";?>"  <?php echo $buttonDisabled;?>>
                                </div>
                            </div>
                            </div>
                            <div class="col-md-12" >
                                 <div class="form-inline pembungkus-lokasi" style="float:left;">
                                <div class="form-group" style="margin-bottom:10px">
                                    <label style="width:100px">Harga</label>
                                        : <input class="form-control"  id="harga" style="background-color:white !important;text-align:right;" name="harga" value="<?php if (isset($harga)){echo $harga;}else{echo "0";}?>" <?php echo $buttonDisabled;?> >
                                </div>
                            </div>
                            </div>
                            <div class="col-md-12" >
                                 <div class="form-inline pembungkus-lokasi" style="float:left;">
                                <div class="form-group">
                                    <label style="width:100px">Total</label>
                                        : <input class="form-control"  readonly='readonly' id="total" style="text-align:right;" name="total" value="<?php if (isset($total)){echo $total;}?>" <?php echo $buttonDisabled;?> >
                                </div>
                            </div>
                            </div>
                        </div>
                        </div>
                    </div>
                        	</div>
                       </div>
                    </div>
                    <div class="separator">&nbsp;</div>
                </div>
            </div>
            <div class="row">&nbsp;</div><br />
            <div class="row lower-container">
                
                <div class="col-sm-2 col-md-4 col-lg-2 col-xs-3">
                    <div class="form-group">
                        <label>Disetujui,</label>
                        <div class="input-group custom-search-form">
                            <input <?php echo $disabled; ?> class="form-control" id="kode_npk1" name="kode_npk1" placeholder="NPK" value="<?php if(isset($kode_npk1)){ echo $kode_npk1; } ?>">
                            <span class="input-group-btn">
                                <button <?php echo $disabled; ?> id="btn-npk1" class="btn btn-default btn-modal" type="button" url="<?php echo site_url('payroll/get_biodata_short'); ?>" label="LIST NPK" attr-required="#kode_pt" attr-coloumn="kode_pt#" attr-table="no_npk#nama" attr-target="list_npk1" attr-param="util_auth=1">
                                    <i class="fa fa-chevron-down"></i>
                                </button>
                            </span>
                        </div>
                        <div class="form-group">
                            <label>&nbsp;</label>
                            <input class="form-control" id="nama_npk1" name="nama_npk1" value="<?php if(isset($nama_npk1)){ echo $nama_npk1; }?>" placeholder="Nama" readonly="readonly">
                        </div>
                    </div>
                </div>
                <div class="col-sm-2 col-md-4 col-lg-2 col-xs-3">
                    <div class="form-group">
                        <label>Diperiksa,</label>
                        <div class="input-group custom-search-form">
                            <input <?php echo $disabled; ?> class="form-control" id="kode_npk2" name="kode_npk2" placeholder="NPK" value="<?php if(isset($kode_npk2)){ echo $kode_npk2; } ?>">
                            <span class="input-group-btn">
                                <button <?php echo $disabled; ?> id="btn-npk2" class="btn btn-default btn-modal" type="button" url="<?php echo site_url('payroll/get_biodata_short'); ?>" label="LIST NPK" attr-required="#kode_pt" attr-coloumn="kode_pt#" attr-table="no_npk#nama" attr-target="list_npk2" attr-param="util_auth=1">
                                    <i class="fa fa-chevron-down"></i>
                                </button>
                            </span>
                        </div>
                        <div class="form-group">
                            <label>&nbsp;</label>
                            <input class="form-control" id="nama_npk2" name="nama_npk2" value="<?php if(isset($nama_npk2)){ echo $nama_npk2; }?>" placeholder="Nama" readonly="readonly">
                        </div>
                    </div>
                </div>
                <div class="col-sm-2 col-md-4 col-lg-2 col-xs-3">
                   <div class="form-group">
                        <label>Diperiksa,</label>
                        <div class="input-group custom-search-form">
                            <input <?php echo $disabled; ?> class="form-control" id="kode_npk3" name="kode_npk3" placeholder="NPK" value="<?php if(isset($kode_npk3)){ echo $kode_npk3; } ?>">
                            <span class="input-group-btn">
                                <button <?php echo $disabled; ?> id="btn-npk3" class="btn btn-default btn-modal" type="button" url="<?php echo site_url('payroll/get_biodata_short'); ?>" label="LIST NPK" attr-required="#kode_pt" attr-coloumn="kode_pt#" attr-table="no_npk#nama" attr-target="list_npk3" attr-param="util_auth=1">
                                    <i class="fa fa-chevron-down"></i>
                                </button>
                            </span>
                        </div>
                        <div class="form-group">
                            <label>&nbsp;</label>
                            <input class="form-control" id="nama_npk3" name="nama_npk3" value="<?php if(isset($nama_npk3)){ echo $nama_npk3; }?>" placeholder="Nama" readonly="readonly">
                        </div>
                    </div> 
                </div>
                <div class="col-sm-2 col-md-4 col-lg-2 col-xs-3">
                 <div class="form-group">
                        <label>Dibuat,</label>
                        <div class="input-group custom-search-form">
                            <input <?php echo $disabled; ?> class="form-control" id="kode_npk4" name="kode_npk4" placeholder="NPK" value="<?php echo (isset($npk_pembuat) ? $npk_pembuat : $this->session->userdata['logged_in']['npk']) ?>" readonly="readonly">
                            <span class="input-group-btn">
                                <button disabled="disabled" <?php echo $disabled; ?> id="btn-npk4" class="btn btn-default btn-modal" type="button" url="<?php echo site_url('payroll/get_biodata_short'); ?>" label="LIST NPK" attr-required="#kode_pt" attr-coloumn="kode_pt#" attr-table="no_npk#nama" attr-target="list_npk4" attr-param="util_auth=1">
                                    <i class="fa fa-chevron-down"></i>
                                </button>
                            </span>
                        </div>
                        <div class="form-group">
                            <label>&nbsp;</label>
                            <input class="form-control" id="nama_npk4" name="nama_npk4" value="<?php echo (isset($nama_pembuat) ? $nama_pembuat : $this->session->userdata['logged_in']['nama']) ?>" readonly="readonly">
                        </div>
                    </div>   
                </div>
            </div>
            <div class="row">&nbsp;</div>
            <div class="row">
                
                <div class="col-sm-3 col-md-4 col-lg-3 col-xs-4">
                <button id='btn-print1' type="button" class="btn btn-primary btn-sm" attr-url="<?php echo site_url("accounting/cetak_pinjaman_solar"); ?>" attr-coloumn="kode_pt#nomer-id" modul="report#1" style="margin-left:20px;" data-toggle="tooltip" data-placement="top" title="Cetak ke layar">
                        <p class="fa fa-file-text" style="margin:0 0 0px;"></p>
                    </button>
                    <button id="btn-save" role="long" type="button" class="btn btn-danger btn-sm" style="background-color:#337ab7;" title="Simpan Semua" attr-coloumn="kode_pt#kode_suplier" <?php echo $buttonDisabled;?>>Simpan Data</button>
                    <button id="btn-batal" role="long" type="button" class="btn btn-warning btn-sm" style="background-color:#C26304;" attr-coloumn="kode_pt" attr-data="#kode_pt,#nomer-id,#total,#id-kontraktor">Batal Simpan</button>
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