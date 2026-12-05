<?php 
    $disabled="";
    if (isset($h_flag) && $h_flag == '2'){
        $disabled = "disabled";
    }
?>
<script src="<?php echo base_url();?>js/main/global_modal.js"></script>
<script src="<?php echo base_url();?>js/main/global_component.js"></script>
<script src="<?php echo base_url();?>js/main/global_proses.js"></script>
<script>
$(document).ready(function() {
    atur_ket_ppn();
    loadDelimiter();
    $(document).on('click', '#global-sel-id tr' ,function() {
        var row = $(this).find('td').map(function() {
           return $(this).text();
        }).get();

        var modal = $('#global-sel-id').attr('modal');
        if (modal.indexOf('site_list') >= 0) {
            if (typeof row[3] !== "undefined") {
                $('#kode_pt').val($.trim(row[0]));
                no_lokasi = $.trim(row[2]);
                $('#global-modal').modal('hide');
                resetData();
            }
        } else if (modal.indexOf('npk_list') >= 0) {
            if (typeof row[0] !== "undefined") {
                var index = modal.replace('npk_list','');
                $('#kode_npk'+index).val($.trim(row[0]));
                $('#nama_npk'+index).val($.trim(row[1]));
                $('#global-modal').modal('hide');
            }
        } else if (modal.indexOf('so_list') >= 0) {
            if (typeof row[0] !== "undefined") {
                var index = modal.replace('so_list','');
                $('#input-so-id'+index).val($.trim(row[0]));

                if($.trim(row[5]) == '2') {
                    $('#total'+index).autoNumeric('set',$.trim(row[3]));    
                }else{
                    $('#total'+index).autoNumeric('set',$.trim(row[2]));    
                }
                
                if($.trim(row[4]) == 't') {
                    $('#status_ppn1').attr('checked',true);
                    $('#status_ppn2').attr('checked',false);
                }else{
                    $('#status_ppn1').attr('checked',false);
                    $('#status_ppn2').attr('checked',true);
                }
                $('#global-modal').modal('hide');

                calculateTotal();
            }
        }
    });

    $("#genInvoice").click(function() {
        var site_id = $('#kode_pt').val();
        var tgl = $('#input-tanggal').val();
        var no_akhir = 0;
        if (typeof site_id === "undefined" || site_id.length == 0) {
            jAlert('KODE PT KOSONG!','Warning');
            return false;
        }else{
            var param = $.param({ 'kode_pt' : site_id, 'tgl' : tgl });
            var url = '<?php echo site_url("sales/get_last_invoice_dp"); ?>';
            $.ajax({ // ajax call starts
                type : 'POST',
                url: url, // JQuery loads serverside.php
                dataType: 'json', // Choosing a JSON datatype
                data: param,
                success: function(data) // Variable data contains the data we get from serverside
                {   
                    var n = data.invData.length;
                    var zero = new Padder(3);
                    if (n != 0) {
                        $.each(data.invData, function(i,row){
                            no_akhir = parseInt(row.no_akhir)+1;
                        });
                    }else{
                        no_akhir = 1;
                    }
                    var ct = $('#input-tanggal').val();
                    var date = ct.split("/");

                    var month = date[1];
                    var year  = date[2];

                    var zero2   = new Padder(2);
                    var user_id = zero2.pad($('#user').val());
                    var site_id = $('#kode_pt').val();

                    var lokasi = $('input[id^="optionLokasi"]:checked').val();
                    var full_kode = 'IDP.'+zero.pad(no_akhir)+'.'+lokasi+'/'+site_id+'/'+month+'-'+year+'.'+no_lokasi+'-'+user_id;
                    $('#no_inv').val(full_kode);
                    $('#genInvoice').prop('disabled',true);
                }
            });
        }
    });
    
    $(document).on('click', 'input[name="status_ppn"]' ,function() {
        calculateTotal();
    });

});

function atur_ket_ppn(){
    var status_ppn = $('input[id^="status_ppn"]:checked').val();
    if(status_ppn == 1) {
        $('.ket_ppn').html('yg dipungut')
    } else {  
        $('.ket_ppn').html('yg tidak dipungut')  
    }
}

function calculateTotal(){
    var status_ppn         = $('input[id^="status_ppn"]:checked').val();
    var total_bayar = 0;
    var uang_muka   = parseFloat($('#total').autoNumeric('get'));
    var ppn         = 0.1 * uang_muka;

    if(status_ppn == 1) {
        total_bayar = uang_muka + ppn;
    } else {
        total_bayar = uang_muka + 0;
    }  
    
    ppn         = ppn.toFixed(2);
    total_bayar = total_bayar.toFixed(2);

    $('#ppn').autoNumeric('set', ppn);
    $('#total_bayar').autoNumeric('set', total_bayar);
    atur_ket_ppn();
}

function complete_transaction(){
    $('.form-submit :input').not('#btn-batal,#btn-new,button[id^="btn-print"]').attr('disabled','disabled');
    $('#blok-key').show();
    $("button[id^='btn-sync']").each(function(){
        var id = $(this).attr('id');
        update_notlock('#'+id,2);
    });
}

function reset_transaction(){
    $('.form-submit :input').not('#btn-proses,input[id^="status_bayar"]').removeAttr('disabled');
    $('#blok-key').hide();
    $("button[id^='btn-sync']").each(function(){
        var id = $(this).attr('id');
        update_notlock('#'+id,1);
    });
}

function resetData(){
    $('#input-so-id').val('');
    $('#no_inv').val('');
    $('#total').val('0');
    $('#ppn').val('0');
    $('#total_bayar').val('0');
    $('#genInvoice').prop('disabled',false);
}

</script>
<h1 class="page-header">Transaksi Invoice Uang Muka</h1>
 <h5><a href="<?php echo site_url('sales/invoice');?>">sales</a> / Transaksi Invoice Uang Muka</h5>
<div class="panel panel-default">
    <div class="panel-heading">
       <div class="row">
            <div class="col-md-12">
                <div class="form-inline">
                    <center>
                        <label style="font-size:24px;">Transaksi Invoice Uang Muka</label>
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
            <form role="form" method="POST" class="form-submit" action="<?php echo site_url('sales/postInvoice_dp'); ?>" sync="-1">
                <div id="top-modul">
                    <input id="modul" value="trans" style="display:none;"/>
                    <input id="h_flag" value="<?php if(isset($h_flag)){ echo $h_flag; }else{ echo '1'; }?>" style="display:none;"/>
                    <input id="method" name="method" value="insert:all" style="display:none;"/>
                    <input id="u_delete" style="display:none;" value="<?php echo site_url("sales/trans_invoice_dp"); ?>">
                    <input id="user" style="display:none;" value="<?php echo $this->session->userdata['logged_in']['iduser']; ?>">
                    <input id="month" style="display:none;" value="<?php echo date("m"); ?>">
                    <input id="year" style="display:none;" value="<?php echo  date("Y"); ?>">
                </div>                              
                <div class="row">
                    <div class="col-md-4 col-lg-2">
                        <div class="form-group">
                            <div class="panel panel-default">
                            <div class="panel-heading">
                                Lokasi
                            </div>
                            <div class="panel-body">
                                <div class="form-group">
                                    <label class="radio-inline">
                                        <input type="radio" class="radio heading" name="optionLokasi" id="optionLokasi1" value="1" <?php if(isset($lokasi)&&($lokasi=='1')){echo "checked ";}?> <?php echo $disabled;?> > HO
                                    </label>
                                    <label class="radio-inline">
                                        <input type="radio" class="radio heading" name="optionLokasi" id="optionLokasi2" value="2" <?php if(isset($lokasi)&&($lokasi=='2')){echo "checked ";}else if(!isset($lokasi)){echo "checked";}?> <?php echo $disabled;?> >SITE
                                    </label>
                                </div>
                            </div>
                        </div>                           
                        </div>
                    </div>
                    <div class="col-md-2">
                        <div class="form-group">
                            <label>PT / SITE</label>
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
                    <div class="col-md-2"></div>
                    <div class="col-md-4 col-lg-5" style="padding-left:0px">
                        <div class="col-md-4">
                            <div class="form-group">
                                <div class="panel panel-default">
                                <div class="panel-heading">
                                    Status Bayar
                                </div>
                                <div class="panel-body">
                                    <div class="form-group">
                                        <label class="radio-inline">                                                                     
                                            <input type="radio" disabled class="radio heading" name="status_bayar" id="status_bayar1" value="1" <?php if(isset($status_bayar)&&($status_bayar=='1')){echo "checked";}else if(!isset($status_bayar)){echo "checked";}?> > Belum
                                        </label>
                                        <label class="radio-inline">
                                            <input type="radio" class="radio heading" disabled name="status_bayar" id="status_bayar2" value="2" <?php if(isset($status_bayar)&&($status_bayar=='2')){echo "checked";}?> > Sudah
                                        </label>
                                    </div>
                                </div>
                            </div>                           
                            </div>
                        </div>
                        <div class="col-md-8">
                            <div class="form-group">
                                <div class="panel panel-default">
                                <div class="panel-heading">
                                    Status PPN
                                </div>
                                <div class="panel-body">
                                    <div class="form-group">
                                        <label class="radio-inline">
                                            <input type="radio" class="radio detail" name="status_ppn" id="status_ppn1" value="1" <?php if(!isset($status_ppn)||($status_ppn=='1')){echo "checked ";}?><?php echo $disabled;?> > PPN yg dipungut
                                        </label>
                                        <label class="radio-inline">
                                            <input type="radio" class="radio detail" name="status_ppn" id="status_ppn2" value="2" <?php if(isset($status_ppn)&&($status_ppn=='2')){echo "checked ";}?><?php echo $disabled;?> > PPN yg tdk dipungut
                                        </label>
                                    </div>
                                </div>
                            </div>                           
                            </div>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-4">
                        <label>Nomor SO.</label>
                        <div class="input-group custom-search-form">
                            <input id="input-so-id" name="input-so-id" class="form-control heading" readonly="readonly" style="cursor:pointer !important; " value="<?php if (isset($no_so)){echo trim($no_so);}?>" <?php echo $disabled;?> >
                            <span class="input-group-btn">
                                <button <?php echo $disabled; ?> id="btn-so" class="btn btn-default btn-modal" type="button" url="<?php echo site_url('sales/get_list_so_dp'); ?>" label="NO. SO" attr-table="no_so#nama_suplier#uang_muka#sisa_bayar#status_ppn#cara_bayar" attr-hidden="nama_suplier#uang_muka#sisa_bayar#status_ppn#cara_bayar" attr-required="#kode_pt" attr-coloumn="kode_pt" attr-target="so_list" >
                                    <i class="fa fa-chevron-down"></i>
                                </button>
                            </span>
                        </div>
                    </div>
                    <div class="col-md-2"></div>
                    <div class="col-lg-4">
                        <div class="form-group">
                            <label><h3 style="margin-top:0px;margin-bottom:0px;"><b>UANG MUKA</b></h3></label>
                            <input class="form-control heading currency" readonly="readonly" id="total" name="total" style="margin-right:10px;display:inline;font-size:25px;height:40px;width:450px;text-align:right;"  value="<?php echo (isset($total) ? $total : '0');?>">
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-6" style="padding-left:0px">
                        <div class="col-md-7" >
                            <div class="form-group">
                                <label>Tanggal</label>
                                <input class="form-control heading"  id="input-tanggal" style="" name="tanggal" value="<?php if (isset($tanggal)){echo trim($tanggal);}else{echo date('d/m/Y');}?>" <?php echo $disabled;?>>
                            </div>
                        </div>
                        <div class="col-md-7">
                            <div class="form-group">
                                <label>No. Invoice</label>
                                <br><input class="form-control heading"  id="no_inv" style="" name="no_inv" value="<?php echo(isset($no_inv) ? $no_inv : '');?>"  <?php echo $disabled;?> ></td>
                            </div>
                        </div>
                         <div class="col-md-2">
                            <div class="form-group">
                                <label>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</label>
                                <button id="genInvoice" type="button" class="btn btn-danger btn-sm heading" <?php echo $disabled;?>>Proses No. Invoice</button>
                            </div>
                         </div>
                    </div>
                    <div class="col-md-6">
                      <div class="col-md-6" style="margin-left:-10px">
                        <div class="form-group">
                            <label><h3 style="margin-top:0px;margin-bottom:0px;"><b>PPN </b><i class="ket_ppn">yg dipungut</i></h3></label>
                            <input class="form-control heading currency" readonly="readonly" name="ppn" id="ppn" style="display:inline;font-size:25px;height:40px;width:450px;text-align:right;"  value="<?php echo (isset($ppn)?$ppn:'0')?>"  >
                        </div>
                      </div>
                      <div class="col-md-8" style="margin-left:-10px">
                        <div class="form-group">
                            <label><h3 style="margin-top:0px;margin-bottom:0px;"><b>UANG MUKA + PPN </b><i class="ket_ppn">yg dipungut</i></h3></label>
                            <input class="form-control heading currency" readonly="readonly" name="total_bayar" id="total_bayar" style="display:inline;font-size:25px;height:40px;width:450px;text-align:right;"  value="<?php echo (isset($total_bayar) ? $total_bayar : '0');?>">
                        </div>
                      </div>  
                    </div>          
                </div>
                <div class="row">
                    <div class="col-md-10">
                        <div class="form-group">
                            <label>Keterangan</label>
                            <input class="form-control detail" <?php echo $disabled;?> id="input-keterangan" style="" name="keterangan" value="<?php if (isset($keterangan)){echo trim($keterangan);}?>"  >
                        </div>
                    </div></div>
                <div class="row">&nbsp;</div>
                  <div class="col-xs-12" style="margin-left:-14px;">
                     <div class="backdrop2"></div><div class="modals2"><img src="<?php echo base_url();?>/img/loading.gif" alt="" title="" /></div>
                </div>
                <div class="row lower-container">
                    <div class="col-sm-2 col-md-4 col-lg-2 col-xs-2">
                        <div class="form-group">
                            <label>TTD,</label>
                            <div class="input-group custom-search-form">
                                <input <?php echo $disabled;?> class="form-control detail" id="kode_npk1" name="kode_npk1" placeholder="NPK" value="<?php if(isset($kode_npk1)){ echo $kode_npk1; } ?>">
                                <span class="input-group-btn">
                                    <button <?php echo $disabled;?> id="btn-npk1" class="btn btn-default btn-modal detail" type="button" url="<?php echo site_url('payroll/get_biodata_short'); ?>" label="LIST NPK" attr-required="#input-site-id" attr-coloumn="input-site-id" attr-table="no_npk#nama#nama_jabatan" attr-target="npk_list1" attr-param="util_auth=1">
                                        <i class="fa fa-chevron-down"></i>
                                    </button>
                                </span>
                            </div>
                            <div class="form-group">
                                <label>&nbsp;</label>
                                <input class="form-control" id="nama_npk1" name="nama_npk1" value="<?php if(isset($nama_npk1)){ echo $nama_npk1; }?>" placeholder="Nama" readonly="readonly">
                            </div>
                        </div>
                    </div></div>
                 <div class="row">&nbsp;</div>
                 <div class="row">
                 <div class="col-sm-9 col-md-9 col-lg-9 col-xs-9" style="margin-left:-20px">
                    <button id='btn-print1' type="button" class="btn btn-primary btn-sm" attr-url="<?php echo site_url("sales/cetak_invoice_dp"); ?>" attr-coloumn="kode_pt#no_inv" modul="report#1" style="margin-left:20px;" data-toggle="tooltip" data-placement="top" title="Cetak ke layar">
                        <p class="fa fa-file-text" style="margin:0 0 0px;"></p>
                    </button>
                    <button id='btn-print2' type="button" class="btn btn-primary btn-sm" attr-url="<?php echo site_url("sales/cetak_invoice_dp"); ?>" attr-coloumn="kode_pt#no_inv" modul="report#2" data-toggle="tooltip" data-placement="top" title="Cetak kwitansi">
                        <p class="fa fa-file-text" style="margin:0 0 0px;"></p>
                    </button>
                    <button id='btn-print3' type="button" class="btn btn-primary btn-sm" attr-url="<?php echo site_url("sales/cetak_invoice_dp"); ?>" attr-coloumn="kode_pt#no_inv" modul="report#3" data-toggle="tooltip" data-placement="top" title="Cetak kwitansi PPN">
                        <p class="fa fa-file-text" style="margin:0 0 0px;"></p>
                    </button>
                    <button id="btn-new" type="button" class="btn btn-primary btn-sm" url="<?php echo site_url('sales/formInvoice_dp'); ?>" data-toggle="tooltip" data-placement="top" title="Transaksi Baru">
                        <p class="fa fa-pencil" style="margin:0 0 0px;"></p>
                    </button>
                    <button <?php echo $disabled; ?> id="btn-delete" type="button" class="btn btn-danger btn-sm" url="<?php echo site_url('sales/formInvoice_dp'); ?>" data-toggle="tooltip" data-placement="top" title="Hapus transaksi" attr-data="#kode_pt,#no_inv">
                        <p class="fa fa-trash-o" style="margin:0 0 0px;"></p>
                    </button>
                    <button <?php echo $disabled; ?> id="btn-save" toogle="disable" type="button" class="btn btn-primary btn-sm" data-toggle="tooltip" data-placement="top" title="Simpan Semua" attr-coloumn="kode_pt#no_inv">
                        <p class="fa fa-save" style="margin:0 0 0px;"></p>
                    </button>
                </div>
                <div class="col-sm-3 col-md-3 col-lg-3 col-xs-3">
                    <button id="btn-batal" role="long" type="button" class="btn btn-warning btn-sm" style="background-color:#C26304;" attr-coloumn="kode_pt" attr-data="#kode_pt,#no_inv,#input-so-id">Batal Simpan</button>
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