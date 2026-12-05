 <?php
 $now = date('d/m/Y'); 
 $i=1;
 ?>
<script type="text/javascript">
    function submitForm() {
        console.log("submit event");
        var fd = new FormData(document.getElementById("file_upload"));
        fd.append("schema", $('input[id^="modul"]:checked').val());
 
        $.ajax({
          url: $("#file_upload").attr('action'),
          type: "POST",
          data: fd,
          processData: false,  // tell jQuery not to process the data
          contentType: false   // tell jQuery not to set contentType
        }).done(function( data ) {
            console.log("PHP Output:");
            console.log( data );
        });
        return false;
    }
</script>
<style type="text/css">
    div.dataTables_wrapper { min-height: 300px; }
</style>

<h1 class="page-header">Import form Access</h1>
 <h5><a href="<?php echo site_url('setup');?>">setup</a> / Import form Access</h5>
<div class="panel panel-default">
    <div class="panel-heading">
        <center><label>Import form Access</label></center>
    </div>
    <div class="panel-body">
        <div class="backdrop"></div><div class="modals"><img src="<?php echo base_url();?>/img/loading.gif" alt="" title="" /></div>
            <form role="form" method="POST" class="form" id="file_upload" action="<?php echo site_url('setup/upload_db'); ?>" name="backup" sync="-1" onsubmit="return submitForm();">
               <div class="row" >
                    <div class="col-lg-6 col-md-7" >
                        <div class="panel panel-default">
                            <div class="panel-heading">
                                Modul
                            </div>
                            <div class="panel-body">
                                <div class="form-group">
                                    <label class="radio-inline">
                                        <input type="radio" name="modul" id="modul1" value="payroll" checked>Payroll
                                    </label>
                                    <label class="radio-inline">
                                        <input type="radio" name="modul" id="modul2" value="sales"  >Sales
                                    </label>
                                    <label class="radio-inline">
                                        <input type="radio" name="modul" id="modul3" value="spk"  >SPK & BAHP
                                    </label>
                                    <label class="radio-inline">
                                        <input type="radio" name="modul" id="modul4" value="accounting"  >Accounting
                                    </label>
                                    <label class="radio-inline">
                                        <input type="radio" name="modul" id="modul5" value="landclearing"  >GRL
                                    </label>
                                    <label class="radio-inline">
                                        <input type="radio" name="modul" id="modul6" value="inventory" >Inventory
                                    </label>
                                    <label class="radio-inline">
                                        <input type="radio" name="modul" id="modul7" value="pabrik" >Pabrik
                                    </label>
                                    <label class="radio-inline">
                                        <input type="radio" name="modul" id="modul8" value="teknik" >Teknik
                                    </label>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="row"><div class="col-md-12" id="msg" style="color:green;"></div></div>
                <div class="row" >
                    <div class="col-lg-6 col-md-7" >
                        <input type="file" name="file">
                    </div>
                </div>

                <div class="row">&nbsp;</div>
                <div class="row">
                    <div class="col-md-12">
                    <button id="proses" type="submit"  class="btn btn-primary"  >Proses</button>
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
                <br>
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
