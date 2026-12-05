<!-- untuk commit -->
<!-- Page-Level Demo Scripts - Notifications - Use for reference -->
<script src="<?php echo base_url();?>js/main/global_modal.js"></script>
<script src="<?php echo base_url();?>js/main/global_component.js"></script>
<script src="<?php echo base_url();?>js/main/global_proses.js"></script>
<script>
$(document).ready(function() {

    loadDelimiter();

    $(document).on('click', '#global-sel-id tr' ,function() {
        var row = $(this).find('td').map(function() {
           return $(this).text();
        }).get();

        var modal = $('#global-sel-id').attr('modal');
        if (modal == 'site_list') {
            if (typeof row[3] !== "undefined" && row[2] != "") {
                $('#kode_pt').val($.trim(row[0]));
                get_site_name('<?php echo site_url("accounting/get_accounting_pt_name"); ?>',$.trim(row[0]),$.trim(row[1]));
                $('#no_lokasi').val($.trim(row[2]));
                $('#global-modal').modal('hide');
                load_data();
            }
        }
    });
//end//
});

function load_data(){
    var kode_pt = $("#kode_pt").val()
    var url = $("#urlLoad").val();
    var param ="kode_pt="+kode_pt;
    $.ajax({ // ajax call starts
    url: url , // JQuery loads serverside.php
    dataType: 'json', // Choosing a JSON datatype
    data: param,
    type:'POST',
    success: function(data) // Variable data contains the data we get from serverside
    { 
        var dor     =   new Array;
        var n = data.data.length;         
        $("#nilai").val('0');     
        $.each(data.data, function(i,row){
            $("#nilai").val(row.nilai).focus().focusout();
           
        });  
    }
    }); 
}
</script>

<h1 class="page-header">Setup PTKP</h1>
<h5><a href="<?php echo site_url('payroll');?>"></a> Payroll/ Setup UMP</h5>
<div class="panel panel-default">
    <div class="panel-heading header-container">
        <div class="row">
            <div class="col-sm-12 col-md-12 col-lg-12 col-xs-12">
                <div class="form-inline">
                    <center>
                        <label style="font-size:24px;" class="header-label">Setup UMP</label>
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
        <form role="form" method="POST" action="<?php echo site_url('payroll/setup_umpPost'); ?>"  method="POST" class="form-submit" name="" sync="sync">
            <input type="hidden" id="urlLoad" value="<?php echo site_url("payroll/get_ump"); ?>">
            <div class="col-sm-12 col-md-12 col-lg-12 col-xs-12">
                <div class="row">
                    <div class="col-sm-2 col-md-3 col-lg-2 col-xs-2">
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
                    <div class="col-sm-10 col-md-9 col-lg-10 col-xs-10">
                        <label>&nbsp;</label>
                        <div class="form-group">
                            <input class="n_need form-control" readonly="readonly" id="nama_pt" value="<?php if(isset($nama_pt)){ echo $nama_pt; } ?>">
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-sm-3 col-md-3 col-lg-2 col-xs-3">
                        <div class="form-group">
                            <label>Nilai</label>
                            <input class="form-control currency" id="nilai" name="nilai" style="text-align:right;" value="0" >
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