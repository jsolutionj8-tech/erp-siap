<!-- untuk commit -->
<!-- Page-Level Demo Scripts - Notifications - Use for reference -->
<script src="<?php echo base_url();?>js/main/global_modal.js"></script>
<script src="<?php echo base_url();?>js/main/global_component.js"></script>
<script src="<?php echo base_url();?>js/main/global_proses.js"></script>
<script>
$(document).ready(function() {
    load_data();
    loadDelimiter();
//end//
});

function load_data(){
    var url = $("#urlLoad").val();
    $.ajax({ // ajax call starts
    url: url , // JQuery loads serverside.php
    dataType: 'json', // Choosing a JSON datatype
    data: null,
    type:'POST',
    success: function(data) // Variable data contains the data we get from serverside
    { 
        var dor     =   new Array;
        var n = data.data.length; 
        $("#n_wp").val('0');
        $("#n_kawin").val('0');
        $("#n_anak").val('0');            
        $.each(data.data, function(i,row){
            $("#n_wp").val(row.wp).focus().focusout();
            $("#n_kawin").val(row.kawin).focus().focusout();
            $("#n_anak").val(row.anak).focus().focusout();
        });  
    }
    }); 
}
</script>

<h1 class="page-header">Setup PTKP</h1>
<h5><a href="<?php echo site_url('payroll');?>"></a> Payroll/ Setup PTKP</h5>
<div class="panel panel-default">
    <div class="panel-heading header-container">
        <div class="row">
            <div class="col-sm-12 col-md-12 col-lg-12 col-xs-12">
                <div class="form-inline">
                    <center>
                        <label style="font-size:24px;" class="header-label">Setup PTKP</label>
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
        <form role="form" method="POST" action="<?php echo site_url('payroll/setup_ptkpPost'); ?>" class="form-submit" name="" sync="sync">
            <input type="hidden" id="urlLoad" value="<?php echo site_url("payroll/get_ptkp"); ?>">
            <div class="col-sm-12 col-md-12 col-lg-12 col-xs-12">
                <div class="row">
                    <div class="col-sm-2 col-md-2 col-lg-3">
                        <div class="form-group">
                            <label>Wajib Pajak</label>
                            <input class="form-control currency" id="n_wp" name="n_wp" style="text-align:right;" value="0" >
                        </div>
                    </div>
                    <div class="col-sm-2 col-md-2 col-lg-3">
                        <div class="form-group">
                            <label>Kawin</label>
                            <input class="form-control currency" id="n_kawin" name="n_kawin" style="text-align:right;" value="0" >
                        </div>
                    </div>
                    <div class="col-sm-2 col-md-3 col-lg-3">
                        <div class="form-group">
                            <label>Anak</label>
                            <input class="form-control currency" id="n_anak" name="n_anak" style="text-align:right;" value="0" >
                        </div>
                    </div>
                </div>
                <div class="separator">&nbsp;</div>
                <div class="separator">&nbsp;</div>
                <div class="row">
                    <div class="col-sm-6 col-md-6 col-lg-6 col-xs-6">
                        <button id="btn-save" type="button" class="btn btn-primary btn-sm">
                            <p class="fa fa-save" style="margin:0 0 0px;"></p>
                        </button>
                    </div>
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
                    <table  class="table table-hover" id="global-sel-id">
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- /.modal -->