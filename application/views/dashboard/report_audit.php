<script>
$(document).ready(function() {


    loadDelimiter();
    $(document).on('click', '#global-sel-id tr' ,function() {
        var row = $(this).find('td').map(function() {
           return $(this).text();
        }).get();
        var modal = $('#global-sel-id').attr('modal');
        if (modal == 'site_list') {
            if (typeof row[3] !== "undefined") {
                $('#kode_pt').val($.trim(row[0]));
                $('#input-site-name').val($.trim(row[1]));
                no_lokasi = $.trim(row[2]);
                $('#global-modal').modal('hide');
            }
        } else if (modal == 'bulan_list') {
            if (typeof row[0] !== "undefined") {
                $('#bulan').val($.trim(row[0]));
                $('#global-modal').modal('hide');
            }
        }else if (modal == 'list_lokasi') {          
            $('#kode_blok').val($.trim(row[0])); 
            $('#global-modal').modal('hide');        
        }else if (modal == 'list_aktivitas') {          
            $('#kode_activity').val($.trim(row[0]));
            $('#global-modal').modal('hide');
   
        }else if (modal == 'list_barcode') {          
            $('#kode_barcode').val($.trim(row[0]));
            $('#global-modal').modal('hide');
   
        }
    });

   
});

</script>
<script src="<?php echo base_url();?>js/main/global_modal.js"></script>
<script src="<?php echo base_url();?>js/main/global_component.js"></script>
<script src="<?php echo base_url();?>js/main/global_proses.js"></script>


<!-- untuk commit -->
<!-- Page-Level Demo Scripts - Notifications - Use for reference -->
<h1 class="page-header">Grafik</h1>
<h5><a href="<?php echo site_url('dashboard');?>">Dashboard</a> / Report Audit</h5>
<div class="panel panel-default">
    <div class="panel-heading">
        <div class="row">
            <div class="col-sm-12 col-md-12 col-lg-12 col-xs-12">
                <div class="form-inline">
                    <center>
                        <label class="title"></label>
                    </center>
                </div>
            </div>
        </div>
    </div>
    <div class="panel-body">
        <div class="backdrop"></div><div class="modals"><img src="<?php echo base_url();?>/img/loading.gif" alt="" title="" /></div>
        <form role="form" method="POST" action="<?php echo site_url('dashboard/cetak_report_audit'); ?>"  method="POST" target="_blank" class="report_form" >
            <div class="row-fluid">
                <!--TOP COL-->
                <div class="col-sm-12 col-md-12 col-lg-12 col-xs-12">
                    <div class="row">
                        <div class="col-sm-4 col-md-4 col-lg-2 col-xs-4">
                            <label>PT / SITE</label>
                            <div class="input-group custom-search-form">
                                <input class="form-control" readonly="readonly" id="kode_pt" name="kode_pt">
                                <span class="input-group-btn">
                                    <button id="btn-site" class="btn btn-default btn-modal" type="button" url="<?php echo site_url('accounting/list_site'); ?>" label="PT/SITE" attr-option="1" attr-table="kode_pt#no_lokasi#area#nama_pt#option_level" attr-hidden="no_lokasi#option_level" attr-target="site_list" >
                                        <i class="fa fa-chevron-down"></i>
                                    </button>
                                </span>
                            </div>
                        </div>
                        <div class="col-sm-8 col-md-8 col-lg-6 col-xs-8">
                            <label>&nbsp;</label>
                            <div class="form-group">
                                <input class="form-control" readonly="readonly" id="input-site-name">
                            </div>
                        </div>
                    </div>
                    <div class="separator">&nbsp;</div>
                    <div class="separator">&nbsp;</div>
                    <div class="separator">&nbsp;</div>
                    <div class="row">
                        <div class="col-sm-4 col-md-5 col-lg-3 col-xs-4">
                            <div class="input-group ">
                                <label>Periode </label>
                               <input  class="form-control date detail"   id="periode_awal"  style="background-color:white !important;" name="periode_awal" value="<?php echo date('d/m/Y');?>" name="tgl_mulai">
                                <div class="group_separator">s/d</div>
                                <label>&nbsp;</label>
                                <input  class="form-control date detail"  id="periode_akhir" style="background-color:white !important;" name="periode_akhir" value="<?php echo date('d/m/Y');?>"  >
                             </div>
                        </div>
                        <div class="col-sm-4 col-md-5 col-lg-1 col-xs-6">
                             <label>Kode blok </label>
                            <div class="input-group custom-search-form">                               
                                <input id="kode_blok" name="kode_blok" class="primary-key form-control field-container cursor-point " value="" >                  
                                <span class="input-group-btn">
                                    <button id="btn-kode_blo>" class="btn btn-default btn-modal" type="button" url="<?php echo site_url('landclear/list_master_blok'); ?>" label="List Lokasi" attr-required="#kode_pt" attr-param="optionJenis=2"  attr-coloumn="kode_pt" attr-table="kode_identitas#kode_blok#luas#tm#bulan_tanam#tahun_tanam#periode_panen" attr-hidden="kode_identitas#luas#periode_panen" attr-target="list_lokasi" attr-option="3">
                                        <i class="fa fa-chevron-down"></i>
                                    </button>
                                </span>

                            </div>
                        </div>
                        <div class="col-sm-4 col-md-5 col-lg-2 col-xs-6">
                             <label>Jenis pekerjaan</label>
                            <div class="input-group custom-search-form">                               
                                <input id="kode_activity" name="kode_activity" class="primary-key form-control field-container cursor-point " value="" >                  
                                <span class="input-group-btn">
                                   <button id="btn-akt" class="btn btn-default btn-modal button-disabled" type="button" url="<?php echo site_url('payroll/list_aktivitas'); ?>" label="List Aktivitas"  attr-required="#kode_pt" attr-coloumn="kode_pt"  attr-table="kode_activity#nama_activity#satuan#level#nilai_hk#nama_akumulasi" attr-hidden="nilai_hk#level#nama_akumulasi" attr-target="list_aktivitas" attr-option="2">
                                        <i class="fa fa-chevron-down"></i>
                                    </button>
                                </span>

                            </div>
                        </div>
                        <div class="col-sm-4 col-md-5 col-lg-2 col-xs-6">
                             <label>Kode barcode</label>
                            <div class="input-group custom-search-form">                               
                                <input id="kode_barcode" name="kode_barcode" class="primary-key form-control field-container cursor-point " value="" >                  
                                <span class="input-group-btn">
                                   <button id="btn-barcode" class="btn btn-default btn-modal" type="button" url="<?php echo site_url('inventory/get_barcode_detail'); ?>" label="LIST BARCODE"   attr-required="#kode_pt"  attr-param="optionJenis=1" attr-coloumn="kode_pt" attr-table="kode_barcode#kode_jenis#kode_barang#nama_barang#harga#custom1#custom2" attr-target="list_barcode">
                                        <i class="fa fa-chevron-down"></i>
                                    </button>
                                </span>

                            </div>
                        </div>
                    </div>
                    <div class="separator">&nbsp;</div>
                    <div class="separator">&nbsp;</div>
                    <div class="separator">&nbsp;</div>
                     <div class="row">
                        <div class="col-sm-4 col-md-5 col-lg-4 col-xs-4">
                            <div class="input-group ">
                               <label>Tipe Laporan </label>
                               <select class="form-control" name='tipe' id='tipe'>
                                    <option value='1'> Rekap pekerjaan harian</option>
                                    <option value='2'> Rekap harian pemakaian bahan</option>
                                    <option value='3'> Rekap panen & kutip</option>
                                    <option value='4'> Rekap TBS</option>
                                    <option value='5'> Rekap mutasi gudang</option>
                               </select>
                            </div>
                        </div>
                    </div>
                </div>
                <!--LEFT COL-->

      
            </div>
            <div class="row">&nbsp;</div>
            <div class="row">&nbsp;</div>
            <div class="row">&nbsp;</div>
            <div class="row">&nbsp;</div>
            <div style="padding-left:10px;">
                <div class="row">
                    <div class="col-md-6">
                        <button id="btn-generate" name="btn_generate" value="1" type="submit" class="btn btn-success" title="Submit"> Export</button>
                    </div>
                </div>
            </div>
        </form>
        <div class="row">&nbsp;</div>
        <div class="row">&nbsp;</div>
        <div class="row">&nbsp;</div>
        <div class="col-sm-12 col-md-12 col-lg-12 col-xs-12 grafik" style="display:none">
            <div class="row">
                <div class="col-sm-12 col-md-12 col-lg-12 col-xs-12">
                    <div id="chartdiv"></div>
                    <div class="container-fluid">
                     <div class="row text-center" style="overflow:hidden;">
                         <div class="col-sm-3" style="float: none !important;display: inline-block;">
                             <label class="text-left">Angle:</label>
                             <input class="chart-input2" data-property="angle" type="range" min="0" max="89" value="30" step="1"/>
                         </div>

                         <div class="col-sm-3" style="float: none !important;display: inline-block;">
                             <label class="text-left">Depth:</label>
                             <input class="chart-input2" data-property="depth3D" type="range" min="1" max="120" value="20" step="1"/>
                         </div>
                     </div>
                 </div>
                </div>    
            </div>
        </div>
        <div class="row">&nbsp;</div>
        <div class="row">&nbsp;</div>
        <div class="row">&nbsp;</div>
        <div class="col-sm-12 col-md-12 col-lg-12 col-xs-12 tabel" style="display:none">
            <div class="row" id="table_show">
                <div>
                    <button type="button" class="btn btn-primary report-modal" title="export"><i class="fa fa-file-text"></i></button>
                </div>
                <h5 class="table-title"></h5>
                <h6 class="table-sub-title"></h6>
                <div>&nbsp;</div>
                <table id="table-fixed" class="table table-bordered table-hover tb_detail"  style="margin-bottom:-5px;width:800px">
                    <thead>
                        <tr>
                            <th><center>#</center></th>
                            <th id="nomor">Nomor/Kode</th>
                            <th>Tanggal</th>
                            <th id="value" style="text-align:right">Nilai</th>
                        </tr>
                    </thead>
                    <tbody></tbody>
                </table>
            </form>
            </div>       
        </div>         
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