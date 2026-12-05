<!-- untuk commit -->
<!-- Page-Level Demo Scripts - Notifications - Use for reference -->
<script src="<?php echo base_url();?>js/main/global_modal.js"></script>
<script src="<?php echo base_url();?>js/main/global_component.js"></script>
<script src="<?php echo base_url();?>js/main/global_proses.js"></script>
<script>
$(document).ready(function() {

    loadDelimiter();

    $(document).on('change',"#jenis_hari" ,function() {
       var jenis_hari = $(this).val();
       load_data(jenis_hari);
    });


    
//end//
});
 function validateForm() {
    var jenis_hari = $("#jenis_hari").val();
    
    if (jenis_hari == "") {
        jAlert("Jenis hari harus diisi",'warning');
        return false;
    }

}
function load_data(jenis_hari){
   
    var url = $("#urlLoad").val();
    var param ="jenis_hari="+jenis_hari;
    $.ajax({ // ajax call starts
    url: url , // JQuery loads serverside.php
    dataType: 'json', // Choosing a JSON datatype
    data: param,
    type:'POST',
    success: function(data) // Variable data contains the data we get from serverside
    { 
        var dor     =   new Array;
        var n = data.data.length;         
        var x = 0;
        reset_data();
        $.each(data.data, function(i,row){
            $("#pembulatan_setengah").val(row.pembulatan_setengah);
            $("#pembulatan_satu").val(row.pembulatan_satu);
            $("#nilai"+x).val(row.nilai);
            x++;
        });  
    }
    }); 
}

function reset_data(){
    $("#pembulatan_setengah").val("0");
    $("#pembulatan_satu").val("0");
    $("input[id^='nilai']").val("0");
}
</script>

<h1 class="page-header">Setup Lembur</h1>
<h5><a href="<?php echo site_url('payroll');?>"></a> Payroll/ Setup Lembur</h5>
<div class="panel panel-default">
    <div class="panel-heading header-container">
        <div class="row">
            <div class="col-sm-12 col-md-12 col-lg-12 col-xs-12">
                <div class="form-inline">
                    <center>
                        <label style="font-size:24px;" class="header-label">Setup Lembur</label>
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
        <form role="form" method="POST" action="<?php echo site_url('payroll/setup_lembur_post'); ?>"  method="POST" class="form-submit" name="" sync="sync" onsubmit="return validateForm()">
            <input type="hidden" id="urlLoad" value="<?php echo site_url("payroll/get_lembur"); ?>">
            <div class="col-sm-12 col-md-12 col-lg-12 col-xs-12">
                <div class="row">
                    <div class="col-sm-2 col-md-3 col-lg-2 col-xs-2">
                        <div class="form-group">
                            <label>Jenis Hari</label>
                                <select class="form-control"  name="jenis_hari" id="jenis_hari">
                                    <option value="0" > </option>
                                    <option value="1" >Hari Biasa </option>
                                    <option value="2" >Hari Libur </option>
                                </select>                  
                        </div>
                    </div>
                    <div class="col-sm-3 col-md-3 col-lg-1 col-xs-3">                     
                            <div class="form-group">
                                <label>Pembulatan 0,5 jam</label>
                                <div class="input-group custom-search-form">
                                    <input class="form-control number" id="pembulatan_setengah" name="pembulatan_setengah" style="text-align:center;" value="0" >
                                    <span class="input-group-btn">
                                        <button id="btn-pt" class="btn btn-default btn-modal" type="button" disabled>
                                            Menit
                                        </button>
                                    </span>
                                </div>
                            </div>                    
                    </div>
                    <div class="col-sm-3 col-md-3 col-lg-1 col-xs-3">                     
                            <div class="form-group">
                                <label>Pembulatan 1 jam</label>
                                <div class="input-group custom-search-form">
                                    <input class="form-control number" id="pembulatan_satu" name="pembulatan_satu" style="text-align:center;" value="0" >
                                    <span class="input-group-btn">
                                        <button id="btn-pt" class="btn btn-default btn-modal" type="button" disabled>
                                            Menit
                                        </button>
                                    </span>
                                </div>
                            </div>                    
                    </div>
                </div>
             
            <div class="col-lg-2" style="margin-top:20px;">
                <div class="backdrop"></div><div class="modals"><img src="<?php echo base_url();?>/img/loading.gif" alt="" title="" /></div>
                <div class="row" id="table-row">
                    <table id="table-fixed" class="table table-bordered table-hover"  style="margin-bottom:-5px;">
                        <thead>
                            <tr>
                                <th  >Jam ke-</th>
                                <th  >Nilai</th>                                
                            </tr>
                        </thead>
                        <tbody id="tbl-input-row">
                            <?php
                            for ($i=0; $i <=24 ; $i++) { ?>
                                <tr id="<?php echo $i;?>">                               
                                    <td>
                                        <input class="form-control" readonly id="jam_ke<?php echo $i;?>" name="jam_ke[]"   style="width:100px;text-align:right" value="<?php echo $i+1;?>">
                                    </td>                        
                                    <td>
                                        <input id="nilai<?php echo $i;?>" name="nilai[]" class="form-control  " style="width:100px;text-align:right" value="0">
                                    </td>
                                    
                                </tr>
                            <?php
                            }
                            ?>
                           
                        </tbody>
                    </table>
                </div>
            </div>
            <div class="row">&nbsp;</div>
             <div class="row">&nbsp;</div>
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