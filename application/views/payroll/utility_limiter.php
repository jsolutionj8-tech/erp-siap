<!-- untuk commit -->
<!-- Page-Level Demo Scripts - Notifications - Use for reference -->
<script>
$(document).ready(function() {
    $("#btn-site").click(function() {
        showAllrow("tbl-sel-id");
        $('#global-modal').modal('show'); 
    });

    $('#tbl-sel-id tr').click(function (event) {
        var id = $(this).attr('id');
        var name = $(this).attr('attrname');
        var multiplier = $(this).attr('multiplier');
        if (typeof id !== "undefined") {
            $('#input-site-id').val($.trim(id));
            $('#input-site-name').val($.trim(name));
            if (typeof multiplier === "undefined" || multiplier == "") {
                multiplier = 0;
            };
            if (multiplier >= 10) {
                multiplier = 9;
            };
            $('#multiplier').val(multiplier);
            $('#global-modal').modal('hide');
        }
    });
    
    $("#btn-simpan" ).click(function(e) {
        var empty = '';
        var tableName = "";
        var site_id = $('#input-site-id').val();
        if (site_id.length == 0) {
            alert("Tidak Ada data yang Disimpan...!");
        }else{
            $('#tipe').val('all');
            $('.form-submit').trigger('submit',['ucing']);
        }
    });

    $('#cetak-action').click(function() {
        var empty = '';
        var tableName = "";

        var site = $('#input-site-id').val();
        var empty = "";
        if (typeof site_id === "undefined" || site_id.length == 0) {
            var url = '<?php echo site_url("payroll/cetak_limiter"); ?>/'+site;
            window.open(url);
            return false;
        }
    });
//end//
});
function loadInitData(){

}
</script>

<h1 class="page-header">Setup Limiter H+</h1>
<h5><a href="<?php echo site_url('payroll');?>">Payroll</a> / Setup Limiter H+</h5>
<div class="panel panel-default">
    <div class="panel-heading">
        Setup Limiter H+
    </div>
    <div class="panel-body">
        <div class="backdrop"></div><div class="modals"><img src="<?php echo base_url();?>/img/loading.gif" alt="" title="" /></div>
        <form role="form" method="POST" action="<?php echo site_url('payroll/insert_limiter'); ?>"  method="POST" class="form-submit" name="" sync="sync">
            <!--MIDDLE COL-->
            <div class="col-sm-12 col-md-12 col-lg-12 col-xs-12">
                <div class="row">
                    <div class="col-sm-2 col-md-3 col-lg-2 col-xs-2">
                        <div class="form-group">
                            <label>PT/SITE</label>
                            <div class="input-group custom-search-form">
                                <input class="form-control" id="input-site-id" name="input-site-id" value="<?php if(isset($site_id)){ echo $site_id; } ?>" style="cursor:pointer !important; background-color:white !important;" readonly="readonly">
                                <span class="input-group-btn">
                                    <button id="btn-site" class="btn btn-default" type="button">
                                        <i class="fa fa-chevron-down"></i>
                                    </button>
                                </span>
                            </div>
                        </div>
                    </div>
                    <div class="col-sm-8 col-md-6 col-lg-8 col-xs-8">
                        <label>&nbsp;</label>
                        <div class="form-group">
                            <input class="form-control" readonly="readonly" id="input-site-name" value="<?php if(isset($site['nama_pt'])){ echo $site_fullname." - ".$site['nama_pt']; } ?>">
                        </div>
                    </div>
                </div>
                <div class="separator">&nbsp;</div>
                <div class="row">
                    <div class="col-sm-2 col-md-3 col-lg-2 col-xs-2">
                        <div class="form-group">
                            <select class="form-control select" name="multiplier" id="multiplier">
                            <?php
                               for ($i=0; $i < 10 ; $i++) { 
                                   echo '<option value="'.$i.'"><div style="margin:50px" >'.$i.'</option>';
                               }
                            ?>
                            </select>
                        </div>
                    </div>
                </div>
                <div class="separator">&nbsp;</div>
                <div class="row">
                    
                </div>    
            </div>
            <div class="col-sm-12 col-md-12 col-lg-12 col-xs-12">
                <a id='cetak-action' href="" style="color:white;">
                    <button type="button" class="btn btn-primary btn-sm" >
                        <p class="fa fa-file-text" style="margin:0 0 0px;"></p>
                    </button>
                </a>
                <button id="btn-simpan" type="button" class="btn btn-primary btn-sm">
                    <p class="fa fa-save" style="margin:0 0 0px;"></p>
                </button>
            </div>    
        </form>         
    </div>
</div>

<!-- Modal -->
<div class="modal fade" id="global-modal" tabindex="-1" role="dialog" aria-labelledby="global-modal-label" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
                <h4 class="modal-title" id="site-modal-label">List PT / SITE</h4>
                <div>&nbsp;</div>
                <div class="input-group custom-search-form">                   
                    <input type="text" class="form-control" placeholder="Search..." name="filterModal" id="searchModal1" title="tbl-sel-id-mandor">
                    <span class="input-group-btn">
                    <button class="btn btn-default" type="submit" id='search_modal' title='tbl-sel-id#searchModal1'>
                        <i class="fa fa-search"></i>
                    </button>                            
                    </span>
                </div>
            </div>
            <div id="modal-container">
                <div id="modal-body" class="modal-body" style="max-height:420px; overflow-y:auto; cursor:pointer;">
                    <table  class="table table-hover" id="tbl-sel-id">
                        <tbody>
                        <?php 
                            foreach($site as $st){
                                if ($st->option_level == 0 || $st->option_level == 1 || $st->option_level == 2){
                                    echo '<tr style="background-color:#dff0d8; cursor:not-allowed;">';
                                }else{
                                    echo '<tr id="'.$st->kode_pt.'" attrname="'.$st->nama_pt.'" status="'.$st->status_aktif.'" multiplier="'.$st->multiplier.'">';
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