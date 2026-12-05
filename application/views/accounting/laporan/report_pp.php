<script>
$(document).ready(function() {

    $(".date").mask("99/99/9999",{placeholder:"dd/mm/yyyy"});
   // $("#input-periode2").mask("99/99/9999",{placeholder:"dd/mm/yyyy"});
    $(document).on('change',"input[id^='input-site-id']" ,function() {
        var val = $(this).val();
        if (val ==''){
            $("#input-site-name").val('');
        }
    });

    $(document).on('change',"input[id^='input-barcodepo-id']" ,function() {
        var val = $(this).val();
        if (val ==''){
            $("#input-barcodepo-name").val('');
        }
    });

    $('button[id^="cetak-action"]').click(function(event) {
        var attr = $("#persil_id").attr('disabled');
        if (attr == 'disabled') {
            $('#persil_id').removeAttr('disabled');
        };

        if (typeof rep_prerequisites !== 'undefined' && $.isFunction(rep_prerequisites)) {
            var result = rep_prerequisites();
            if (result == false) {
                return false;
            };
        }

        var dis = new Array();
        $(".form-submit :input").not('.n_need').each(function(i,row){
            if ($(this).attr('disabled') == 'disabled') {
              dis.push($(this).attr('id'));  
            };
        });
            
        $(".form-submit :input").not('.n_need').removeAttr('disabled');

        var url = $(this).attr('url')+'?'+$('#head-modul :input').serialize()+'&tipe='+$(this).attr('tipe');
        if (attr == 'disabled') {
            $('#persil_id').attr('disabled','disabled');
        };
        
        $.each(dis, function( key, value ) {
            $('#'+value).attr('disabled','disabled');
        });
        window.open(url);
        return false;
    });
});
</script>
 <script type="text/javascript" src="<?php echo base_url();?>js/popup_accounting.js"></script>
<h1 class="page-header">Permohonan Penerimaan / Pengeluaran</h1>
<h5><a href="<?php echo site_url('inventory');?>">Accounting</a> / Permohonan Penerimaan / Pengeluaran</h5>
<div class="panel panel-default">
    <div class="panel-heading">
        <div class="row">
            <div class="col-md-12">
                <div class="form-inline">
                    <center>
                        <label style="font-size:24px;">Permohonan Penerimaan / Pengeluaran</label>
                        <div class="form-group">
                            <div id="blok-key" class="col-md-2" style="display:none;">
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
        <form role="form" method="POST" action="<?php echo site_url('accounting/cetak_rpt_pp'); ?>"  method="POST" target="_blank" class="report_form">
            <div class="row-fluid">
                <!--LEFT COL-->
                <div class="col-md-12">
                    <div class="separator">&nbsp;</div>
                    <div class="row">
                        <div class="col-lg-2 col-md-3">
                            <label>PT / SITE</label>
                            <div class="input-group custom-search-form">
                                <input class="form-control" id="input-site-id"  name="site-id" style="background-color:white !important;">
                                <span class="input-group-btn">
                                    <button id="btn-site" class="btn btn-default" type="button" url="<?php echo site_url("payroll/getSiteList"); ?>">
                                        <i class="fa fa-chevron-down"></i>
                                    </button>
                                </span>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <label>&nbsp;</label>
                            <div class="form-group">
                                <input class="form-control" readonly="readonly" id="input-site-name" style="cursor:none !important; background-color:white !important;">
                            </div>
                        </div>                        
                    </div>
                    <div class="separator">&nbsp;</div>
                    <div class="row">
                        <div class="col-md-4">
                            <label>No. Transaksi</label>
                            <div class="input-group custom-search-form">
                                <input class="form-control" id="input-pp-id"  name="pp-id" style="background-color:white !important;" >
                                <span class="input-group-btn">
                                    <button id="btn-pp" class="btn btn-default" type="button" url="<?php echo site_url("accounting/list_pp"); ?>">
                                        <i class="fa fa-chevron-down"></i>
                                    </button>
                                </span>
                            </div>
                        </div>

                        <div class="col-md-8">
                            <div class="form-inline pembungkus-lokasi" style="float:left;margin-top:25px;">
                                <label>s/d&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</label>
                                <div class="input-group custom-search-form">
                                    <input class="form-control" id="input-pp-id2"  name="pp-id2" style="background-color:white !important;width:285px;">
                                    <span class="input-group-btn">
                                        <button id="btn-pp2" class="btn btn-default" type="button" url="<?php echo site_url("accounting/list_pp"); ?>">
                                            <i class="fa fa-chevron-down"></i>
                                        </button>
                                    </span>
                                </div>
                            </div>
                        </div>            
                    </div>
                    <div class="row">
                        <div class="col-lg-2 col-md-3" >
                            <div class="form-group">
                                <label>Tanggal</label>
                                    <input class="form-control date heading"  id="input-tanggal" style="background-color:white !important;" name="tanggal" value="01/01/1990"  >
                            </div>
                        </div>
                        <div class="col-md-5" >                
                             <div class="form-inline pembungkus-lokasi" style="float:left;margin-top:25px;">
                                <label>s/d&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</label>
                                <div class="form-group">
                                    <input class="form-control date heading"  id="input-tanggal2" style="background-color:white !important;width:130px" name="tanggal2" value="<?php echo date('d/m/Y');?>"  >
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-2">
                            <div class="form-group">                                 
                                <label>Bagian</label>
                                <div class="input-group custom-search-form">    
                                        <input class="form-control site heading" readonly="readonly" id="input-dept-id" style=" cursor:pointer !important; background-color:white !important;" name="bagian"  ></td>
                                       <span class="input-group-btn">
                                       <button id="btn-dept" class="btn btn-default" type="button" url="<?php echo site_url("accounting/list_dept"); ?>">
                                            <i class="fa fa-chevron-down"></i>
                                        </button>
                                    </span>
                                </div>
                            </div>
                        </div>
                         <div class="col-lg-2 col-md-3">
                            <div class="form-group">
                                <label>&nbsp</label>
                                    <input class="form-control" readonly="readonly" id="input-dept-name" style=" cursor:none !important; background-color:white !important;">
                            </div>  
                        </div>  
                        <div class="col-md-2">
                           <div class="form-group">                                 
                                <label>Kode Lokasi</label>
                                <div class="input-group custom-search-form">    
                                        <input class="form-control site heading" readonly="readonly" id="input-lokasi-id" style=" cursor:pointer !important; background-color:white !important;" name="lokasi" ></td>
                                       <span class="input-group-btn">
                                       <button id="btn-lokasi" class="btn btn-default" type="button" url="<?php echo site_url("accounting/list_lokasi"); ?>">
                                            <i class="fa fa-chevron-down"></i>
                                        </button>
                                    </span>
                                </div>
                            </div>
                        </div>
                         <div class="col-lg-2 col-md-3">
                            <div class="form-group">
                                <label>&nbsp</label>
                                    <input class="form-control" readonly="readonly" id="input-lokasi-name" style=" cursor:none !important; background-color:white !important;">
                            </div>  
                        </div>  
                    </div>
                    <div class="row">
                        <div class="col-md-3">
                           <div class="form-group">                                 
                                <label>Modul</label>
                                <div class="input-group custom-search-form">    
                                       <input class="form-control site heading account" readonly="readonly" id="input-modul-id" style=" cursor:pointer !important; background-color:white !important;" url="<?php echo site_url("accounting/list_modul"); ?>" name="modul"></td>
                                       <span class="input-group-btn">
                                       <button id="btn-modul" class="btn btn-default" type="button" url="<?php echo site_url("accounting/list_modul"); ?>">
                                            <i class="fa fa-chevron-down"></i>
                                        </button>
                                    </span>
                                </div>
                            </div>
                        </div>
                         <div class="col-md-5">
                            <div class="form-group">
                                <label>&nbsp</label>
                                    <input class="form-control" readonly="readonly" id="input-modul-name" style=" cursor:none !important; background-color:white !important;">
                            </div>  
                        </div>  
                    </div>    
                    <div class="row">
                        <div class="col-md-3">
                           <div class="form-group">                                 
                                <label>Kode Perkiraan</label>
                                <div class="input-group custom-search-form">    
                                        <input class="form-control site heading account" readonly="readonly" id="input-perkiraan-id" style=" cursor:pointer !important; background-color:white !important;" name="perkiraan"></td>
                                       <span class="input-group-btn">
                                       <button id="btn-perkiraan" class="btn btn-default" type="button" url="<?php echo site_url("accounting/list_perkiraan"); ?>">
                                            <i class="fa fa-chevron-down"></i>
                                        </button>
                                    </span>
                                </div>
                            </div>
                        </div>
                         <div class="col-md-5">
                            <div class="form-group">
                                <label>&nbsp</label>
                                    <input class="form-control" readonly="readonly" id="input-perkiraan-name" style=" cursor:none !important; background-color:white !important;">
                            </div>  
                        </div>  
                    </div>
                    <div class="row">
                        <div class="col-md-3">
                           <div class="form-group">                                 
                                <label>Kode Activitas</label>
                                <div class="input-group custom-search-form">    
                                        <input class="form-control site heading activity" readonly="readonly" id="input-activity-id" style=" cursor:pointer !important; background-color:white !important;"  name="activity" ></td>
                                       <span class="input-group-btn">
                                       <button id="btn-activity" class="btn btn-default" type="button" url="<?php echo site_url("accounting/list_activity"); ?>">
                                            <i class="fa fa-chevron-down"></i>
                                        </button>
                                    </span>
                                </div>
                            </div>
                        </div>
                         <div class="col-md-5">
                            <div class="form-group">
                                <label>&nbsp</label>
                                    <input class="form-control" readonly="readonly" id="input-activity-name" style=" cursor:none !important; background-color:white !important;">
                            </div>  
                        </div>  
                    </div>
                    <div class="row">
                         <div class="col-md-8" >
                            <div class="form-group">
                                <label>Dibayarkan kepada</label>
                                    <input class="form-control  heading"  id="input-dibayarkan" style="background-color:white !important;" name="dibayarkan" value=""  >
                            </div>
                        </div>
                    </div>
                    <div class="row">
                         <div class="col-md-8" >                      
                            <div class="form-group">
                                <label>Keterangan</label>
                                    <textarea class="form-control  detail"  id="input-keterangan" style="background-color:white !important;height:65px;" name="keterangan" ></textarea> 
                            </div>
                        </div>
                    </div>
                    <div class="row">
                         <div class="col-md-8" >                      
                            <div class="form-group">
                                <label>No. Referensi</label>
                                    <input class="form-control left heading"  id="noref" style="background-color:white !important;" name="no_referensi" value=""  >
                            </div>
                        </div>
                    </div>
                    <div class="row">
                         <div class="col-md-3" >
                            <div class="form-group">
                                <label>ID Posting</label>
                                    <input class="form-control date heading"  id="input-posting" style="background-color:white !important;" name="id_posting" value=""  >
                            </div>
                        </div>
                        <div class="col-md-3" style="margin-top:30px">
                                <div class="form-inline pembungkus-lokasi" style="float:left;">
                                     <label>Status : </label>       
                                    <div class="form-group">
                                    <label class="radio-inline">
                                        <input type="radio" name="optionStatus" class="heading" id="optionStatus1" value="1"  <>Penerimaan
                                        </label>
                                        <label class="radio-inline">
                                            <input type="radio" name="optionStatus" class="heading" id="optionStatus2" value="2"   >Pengeluaran
                                        </label>
                                         <label class="radio-inline">
                                            <input type="radio" name="optionStatus" class="heading" id="optionStatus3" value=""  checked >Keseluruhan
                                        </label>
                                    </div>                             
                                </div>
                            </div>
                            <div class="col-md-3" style="margin-top:30px">
                                <div class="form-inline pembungkus-lokasi" style="float:left;">
                                     <label>Sudah dibuat BPU : </label>       
                                    <div class="form-group">
                                    <label class="radio-inline">
                                        <input type="radio" name="optionStatus2" class="heading" id="optionStatus21" value="1"  <>YA
                                        </label>
                                        <label class="radio-inline">
                                            <input type="radio" name="optionStatus2" class="heading" id="optionStatus22" value="2"   >Tidak
                                        </label>
                                        <label class="radio-inline">
                                            <input type="radio" name="optionStatus2" class="heading" id="optionStatus22" value=""  checked >Keseluruhan
                                        </label>

                                    </div>                             
                                </div>
                            </div>
                    </div>
            </div>
            <div class="row">&nbsp;</div>
            <div class="row">&nbsp;</div>
            <div style="padding-left:15px;">
                <div class="row">
                    <div class="col-md-6">
                        <button id="btn-submit1" name="aksi" value="1" type="button" class="btn btn-primary report-modal" title="Cetak ke layar rekap data PO" ><p class="fa fa-file-text" style="margin:0 0 0px;"></p></button>
                        <button id="btn-submit1" name="aksi" value="2" type="submit" class="btn btn-primary " title="Cetak ke layar dengan kode pt" >Export Excel</button>
                    </div>

                </div>
            </div>
                <!--
                <button id="btn-remove-row" type="button" class="btn btn-primary btn-sm" data-toggle="tooltip" data-placement="top" title="Hapus Baris">
                    <p class="fa fa-minus" style="margin:0 0 0px;"></p>
                </button>
                --> 
                <!--<button type="button" class="btn btn-primary btn-sm" ><p class="fa fa-print" style="margin:0 0 0px;"></p></button>-->
                <!--<button id="reset" type="reset" class="btn btn-danger" style="width:100px; margin-left:50%;">&nbsp;Reset </button>-->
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