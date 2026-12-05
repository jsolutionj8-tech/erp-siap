 <?php
 $now = date('d/m/Y'); 
 $i=1;
 ?>
 <script>
$(document).ready(function() {
    $('#proses').click(function (event) {
        $("#msg").html("Proses restore sedang berlangsung, jangan tutup browser sampai proses selesai .... ");
        $('.form-backup').trigger('submit');
    }); 
});    
</script>
<style type="text/css">
    div.dataTables_wrapper { min-height: 300px; }
</style>

<h1 class="page-header">Restore Data</h1>
 <h5><a href="<?php echo site_url('payroll');?>">Inventory</a> / Restore Data</h5>
<div class="panel panel-default">
    <div class="panel-heading">
        <div class="form-inline">
            <center>
                <label style="font-size:24px;" class="header-label">Restore Data</label>
            </center>
        </div>
    </div>
    <div class="panel-body">
        <div class="backdrop"></div><div class="modals"><img src="<?php echo base_url();?>/img/loading.gif" alt="" title="" /></div>
            <form role="form" method="POST" class="sform-backup" action="<?php echo site_url('tool/restore'); ?>" enctype='multipart/form-data' name="backup" sync="-1">
                <input type="hidden" name="schema" value="inventory">    
                <div class="row">
                    <div class="col-xs-12">    
                         <p style="color:red">* Pastikan file yang anda pilih adalah file backup .zip</p>  
                    </div>       
                </div>    
                <div class="row">
                    &nbsp;
                </div>
                <div class="row">
                    <div class="col-xs-12">
                        <div class="form-group">
                           <input type="file" class="form-submit" name="zip_file" /></label>
                        </div>
                    </div>
                   
                </div>
                <div class="row">&nbsp;</div>
               <div class="row"><div class="col-xs-12" id="msg" style="color:green;"><?php if (isset($msg)){echo $msg;}?></div></div>
               <div class="row">&nbsp;</div>
                <div class="row">
                    <div class="col-md-12">
                    <button id="proses" type="submit"  class="btn btn-primary"  >Proses</button>
                    </div>
                </div>

               
                
            </form>         
    </div>
</div>

