 <?php
 $now = date('d/m/Y'); 
 $i=1;
 ?>
<style type="text/css">
    div.dataTables_wrapper { min-height: 300px; }
</style>
<script type="text/javascript" src="<?php echo base_url();?>js/tutupTrans.js"></script>
<h1 class="page-header">Tutup Transaksi</h1>
 <h5><a href="<?php echo site_url('payroll');?>">Payroll</a> / Tutup Transaksi</h5>
<div class="panel panel-default">
    <div class="panel-heading">
        Tutup Transaksi
    </div>
    <div class="panel-body">
        <div class="backdrop"></div><div class="modals"><img src="<?php echo base_url();?>/img/loading.gif" alt="" title="" /></div>
            <form role="form" method="POST" class="form-submit" action="<?php echo site_url('payroll/tutup_buku'); ?>" name="<?php echo site_url('payroll/tutupTransaksi'); ?>">
                <input type="text" id="urlTgl" style="display:none;" value="<?php echo site_url("payroll/getGajiHead"); ?>" />
                <input type="hidden" name="periodeAwal" id="periodeAwal">
                <input type="hidden" name="tgl_ba" id="tgl_ba">
                <input type="hidden" name="no_ba" id="no_ba">
                <input type="hidden" name="no_ba" id="selectedRow" value="-1">
                <div class="row">
                    <div class="col-xs-4 col-sm-4 col-md-2 col-lg-2">
                        <div class="form-group">
                            <label>PT / SITE</label>               
                                 <input class="form-control" readonly="readonly" id="input-site-id" style=" cursor:pointer !important; background-color:white !important;" name="site" required></td>
                            </table>
                        </div>
                    </div> 
                    <div class="col-xs-7 col-sm-7 col-md-7 col-lg-7">
                        <div class="form-group">
                            <label>&nbsp</label>
                            <input class="form-control" readonly="readonly" id="input-site-name" style=" cursor:none !important; background-color:white !important;" value="<?php if (isset($nama_pt)){echo trim($nama_pt);}?>">
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-xs-4 col-sm-4 col-md-2 col-lg-2">
                        <div class="form-group">
                            <label>Tgl. Transaksi</label>               
                                 <input class="form-control" readonly="readonly" id="input-tgl-id" style=" cursor:pointer !important; background-color:white !important;" name="periodeAkhir" required></td>
                            </table>
                        </div>
                    </div> 
                    <div class="col-xs-2 col-sm-2 col-md-1 col-lg-1">
                        <div class="form-group">
                            <label>&nbsp</label>
                                 <button id="tutupBuku" type="submit"  class="btn btn-primary"  >Tutup Buku</button>

                        </div>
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
                <h4 class="modal-title" id="site-modal-label">List PT / SITE</h4>
            </div>
            <div id="modal-container">
                <div class="modal-body" style="max-height:420px; overflow-y:auto; cursor:pointer;">
                    <table  class="table table-hover" id="tbl-sel-id">
                        <tbody>
                            <?php 
                            foreach($site as $st){
                                if ($st->option_level == 0 || $st->option_level == 1 || $st->option_level == 2){
                                    echo '<tr style="background-color:#dff0d8; cursor:not-allowed;">';
                                }else{
                                    echo '<tr id="'.$st->kode_pt.'" attrname="'.$st->nama_pt.'">';
                                }
                                
                                if ($st->option_level == 0) {
                                    echo "<td>".$st->kode_pt." <td>".$st->nama_pt."</td><td>&nbsp;</td>";
                                }

                                if($st->option_level == 1){
                                    echo "<td>".$st->kode_pt."<td style='padding-left:45px;'>".$st->nama_pt."</td><td>&nbsp;</td>";
                                        
                                }
                                if($st->option_level == 2){
                                    echo "<td>".$st->kode_pt."<td style='padding-left:65px;'>".$st->nama_pt."</td><td>&nbsp;</td>";
                                }

                                if($st->option_level == 3){
                                    echo "<td>".$st->kode_pt."<td style='padding-left:85px;'>".$st->nama_pt."</td><td>&nbsp;</td>";
                                }
                                echo '</tr>';           
                            }?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        <!-- /.modal-content -->
    </div>
    <!-- /.modal-dialog -->
</div>


<div class="modal fade" id="tgl-modal" tabindex="-1" role="dialog" aria-labelledby="tgl-modal-label" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
                <h4 class="modal-title" id="tgl-modal-label">Aktivitas</h4>
            </div>
            <div id="modal-container">
                <input type="text" id="temp-tgl" style="display:none;" value="" />
                 <div class="modal-body" style="max-height:420px; overflow-y:auto; cursor:pointer;">
                    <div class="input-group custom-search-form">                   
                        <input type="text" class="form-control" placeholder="Search..." name="filterModal" id="searchModal" title="tbl-akt-id">
                        <span class="input-group-btn">
                        <button class="btn btn-default" type="submit" id='search_modal'>
                            <i class="fa fa-search"></i>
                        </button>                            
                        </span>
                    </div>
                    <table  class="table table-hover" id="tbl-tgl-id">
                        <tbody id="row-tgl-id">
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        <!-- /.modal-content -->
    </div>
    <!-- /.modal-dialog -->
</div>