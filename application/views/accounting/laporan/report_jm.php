<script>
$(document).ready(function() {
    loadDelimiter();
    $(document).on('change',"input[id^='input-site-id']" ,function() {
        var val = $(this).val();
        if (val ==''){
            $("#input-site-name").val('');
        }
    });

});
</script>
 <script type="text/javascript" src="<?php echo base_url();?>js/popup_accounting.js"></script>
<h1 class="page-header">Reporting Jurnal Memorial</h1>
<h5><a href="<?php echo site_url('inventory');?>">Accounting</a> / Reporting Jurnal Memorial</h5>
<div class="panel panel-default">
    <div class="panel-heading">
        <div class="row">
            <div class="col-md-12">
                <div class="form-inline">
                    <center>
                        <label style="font-size:24px;">Reporting Jurnal Memorial</label>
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

        <form role="form" method="POST" action="<?php echo site_url('accounting/cetak_rpt_jm'); ?>" class="report_form" method="POST" target="_blank">
            <div class="row-fluid">
                <!--LEFT COL-->
                <div class="col-md-12">
                    <div class="separator">&nbsp;</div>
                    <div class="row">
                        <div class="col-sm-2 col-md-3 col-lg-2 col-xs-2">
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
                        <div class="col-md-5">
                            <label>No. Jurnal</label>
                            
                            <div class="input-group">
                                <div class="input-group custom-search-form" style="width:100%">
                                    <input class="form-control" id="input-refjurnal-id"  name="refjurnal-id" style="background-color:white !important;" >
                                    <span class="input-group-btn">
                                        <button id="btn-refjurnal" class="btn btn-default" type="button" url="<?php echo site_url("accounting/list_jurnal_memorial"); ?>">
                                            <i class="fa fa-chevron-down"></i>
                                        </button>
                                    </span>
                                </div>
                                <span class="input-group-btn">
                                  <button type="button" class="btn btn-default separator-button" disabled>s/d</button>
                                </span>
                                <div class="input-group custom-search-form" style="width:100%">
                                    <input class="form-control" id="input-refjurnal-id2"  name="refjurnal-id2" style="background-color:white !important;">
                                    <span class="input-group-btn">
                                        <button id="btn-refjurnal2" class="btn btn-default" type="button" url="<?php echo site_url("accounting/list_jurnal_memorial"); ?>">
                                            <i class="fa fa-chevron-down"></i>
                                        </button>
                                    </span>
                                </div>
                            </div>
                        </div>
                         <div class="col-sm-4 col-md-6 col-lg-4 col-xs-4">
                            <div class="form-group">
                                <label>Tgl. Jurnal</label>
                                     <div class="input-group custom-search-form">
                                         <input class="form-control date heading"  id="input-tanggal" style="background-color:white !important;" name="tanggal" value="01/01/1990"  >
                                        <span class="input-group-btn">
                                          <button type="button" class="btn btn-default separator-button" disabled>s/d</button>
                                        </span>
                                        <input class="form-control date heading"  id="input-tanggal2" style="background-color:white !important;" name="tanggal2" value="<?php echo date('d/m/Y');?>"  >
                                    </div>
                            </div>
                        </div>
                    </div>                   
                   
                      <div class="row">                      
                        <div class="col-sm-1 col-md-2">
                             <label>Periode Bulan</label>
                             <div class="input-group custom-search-form">                               
                                   <input class="form-control" id="input-bulan"  name="bulan" style="background-color:white;" >                    
                                  <span class="input-group-btn">
                                        <button id="btn-bulan" class="btn btn-default" type="button" >
                                            <i class="fa fa-chevron-down"></i>
                                        </button>
                                    </span>
                            </div>                 
                        </div>
                         <div class="col-sm-1 col-md-2">                            
                            <label>Tahun</label>
                                 <div class="input-group custom-search-form">  
                                   <input class="form-control" id="input-tahun"  name="tahun" style="background-color:white !important;" >                    
                                    <span class="input-group-btn">
                                        <button id="btn-tahun" class="btn btn-default" type="button" >
                                            <i class="fa fa-chevron-down"></i>
                                        </button>
                                    </span>
                            </div>                 
                        </div>
                        <div class="col-sm-4 col-md-6 col-lg-4 col-xs-4">
                            <div class="form-group">
                                <label>Tgl. Entry</label>
                                <div class="input-group">
                                    <input class="form-control date heading"  id="input-tanggalEntry" style="background-color:white !important;" name="tanggalEntry" value="01/01/1990"  >
                                    <span class="input-group-btn">
                                      <button type="button" class="btn btn-default separator-button" disabled>s/d</button>
                                    </span>
                                    <input class="form-control date heading"  id="input-tanggalEntry2" style="background-color:white !important;" name="tanggalEntry2" value="<?php echo date('d/m/Y');?>"  >
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                         <div class="col-sm-1 col-md-2">
                           <label>ID Posting</label>
                                <div class="input-group custom-search-form">  
                                    <input class="form-control  heading"  id="input-posting" style="background-color:white !important;" name="id_posting" value="" >
                                     <span class="input-group-btn">
                                        <button id="btn-posting" class="btn btn-default" type="button" url="<?php echo site_url("accounting/list_groupIdposting"); ?>" >
                                            <i class="fa fa-chevron-down"></i>
                                        </button>
                                    </span>
                            </div>
                        </div>
                        <div class="col-sm-4 col-md-6 col-lg-4 col-xs-4">
                            <div class="form-group">
                                <label>Tgl. Posting</label>
                                <div class="input-group">
                                    <input class="form-control date heading"  id="input-tanggalPosting" style="background-color:white !important;" name="tanggalPosting" value=""  >                                    
                                    <span class="input-group-btn">
                                      <button type="button" class="btn btn-default separator-button" disabled>s/d</button>
                                    </span>
                                    <input class="form-control date heading"  id="input-tanggalPosting2" style="background-color:white !important;" name="tanggalPosting2" value=""  >
                                </div>
                            </div>
                        </div>
                        
                    </div>
                     <div class="row">
                         <div class="col-md-7">
                            <div class="form-group">
                                <label>No. Referensi</label>
                                    <input class="form-control  heading"  id="noref" style="background-color:white !important;" name="noref" value=""  >
                            </div>
                        </div>
                    </div>
                    <div class="row">
                         <div class="col-md-7" >                      
                            <div class="form-group">
                                <label>Keterangan</label>
                                 <input class="form-control  heading"  id="input-keterangan" style="background-color:white !important;" name="keterangan" value=""  >
                             </div>
                        </div>
                    </div>
                    <div class="row">                      
                        <div class="col-sm-1 col-md-2">
                             <label>TM</label>
                             <div class="input-group custom-search-form">                               
                                   <input class="form-control" id="tm"  name="tm" style="background-color:white !important;" >                    
                                  <span class="input-group-btn">
                                        <button id="btn-tm" class="btn btn-default" type="button" url="<?php echo site_url("landclear/list_tm"); ?>">
                                            <i class="fa fa-chevron-down"></i>
                                        </button>
                                    </span>
                            </div>                 
                        </div>
                        <div class="col-lg-1 col-md-3">
                             <label>&nbsp;</label>                   
                                   <input class="form-control" id="nama_tm"  name="nama_tm" style="background-color:white !important;" readonly="readonly" >                    
                        </div>
                    </div>

            </div>
            <div class="row">&nbsp;</div>
            <div class="row">&nbsp;</div>
            <div style="padding-left:15px;">
                <div class="row">
                    <div class="col-md-6">

                        <button id="btn-submit1" name="aksi" value="1" type="button" class="btn btn-primary report-modal" title="Cetak Jurnal" ><p class="fa fa-file-text" style="margin:0 0 0px;"></p></button>
                         <!-- <button id="btn-submit1" name="aksi" value="2" type="submit" class="btn btn-primary" title="Cetak ke layar rekap data PO" ><p class="fa fa-file-text" style="margin:0 0 0px;"></p></button> -->

                          <button id="btn-submit1" name="aksi" value="3" type="submit" class="btn btn-primary" title="Cetak ke layar rekap data PO" >Export Excel</button>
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