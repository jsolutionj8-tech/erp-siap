 <?php
 $now = date('d/m/Y'); 
 $i=1;
 ?>
 <script>
$(document).ready(function() {
    $("#periodeAwal").mask("99/99/9999",{placeholder:"dd/mm/yyyy"});
    $("#periodeAkhir").mask("99/99/9999",{placeholder:"dd/mm/yyyy"});
    $( "#input-site-id" ).click(function() {
      showAllrow("tbl-sel-id");
      $('#global-modal').modal('show'); 
    });

    

    $('#tbl-sel-id tr').click(function (event) {
         $("#input-bahk-id").val("");
        var id = $(this).attr('id');
        var name = $(this).attr('attrname');

        if (typeof id !== "undefined") {
            $('#input-site-id').val($.trim(id));
            $('#input-site-name').val($.trim(name));
            $('#global-modal').modal('hide');
        }
        var param   = $(this).attr('id');
    });

    $('#proses').click(function (event) {
        var site = $("#input-site-id").val();
        if (site ==''){
            alert('Pilih site terlebih dahulu!...');
            return false;
        }
        $("#msg").html("Proses backup sedang berlangsung, jangan tutup browser sampai file terdownload .... ");
        $('.form-backup').trigger('submit');
    }); 
});    
</script>
<style type="text/css">
    div.dataTables_wrapper { min-height: 300px; }
</style>

<h1 class="page-header">Backup Data</h1>
 <h5><a href="<?php echo site_url('payroll');?>">Payroll</a> / Backup Data</h5>
<div class="panel panel-default">
    <div class="panel-heading">
        <div class="form-inline">
            <center>
                <label style="font-size:24px;" class="header-label">Backup Data</label>
            </center>
        </div>
    </div>
    <div class="panel-body">
        <div class="backdrop"></div><div class="modals"><img src="<?php echo base_url();?>/img/loading.gif" alt="" title="" /></div>
            <form role="form" method="POST" class="sform-backup" action="<?php echo site_url('payroll/backup_proses'); ?>" name="backup" sync="-1">
                <input type="hidden" id="urlProses" value="<?php echo site_url('payroll/backup_proses');?>">                
                <div class="row">
                    <div class="col-xs-3">
                        <div class="form-group">
                            <label>PT / SITE</label>
                                <input class="form-control site" readonly="readonly" id="input-site-id<?php if (isset($kode_pt)){echo trim($kode_pt);}?>" style=" cursor:pointer !important; background-color:white !important;" name="site"  ></td>
                        </div>
                    </div>
                    <div class="col-xs-7">
                        <div class="form-group">
                            <label>&nbsp</label>
                                <input class="form-control" readonly="readonly" id="input-site-name" style=" cursor:none !important; background-color:white !important;" >
                        </div>
                    </div>
                </div>
                
                 <div class="row">
                    <div class="col-lg-5 col-md-12">
                        <div class="form-group">
                            <label>Periode </label>
                            <table width="100%">
                                <tr>
                                    <td><input type="input"  value="<?php if (isset($periode_awal)){echo trim($periode_awal);}else{echo $now;}?>" class="form-control date" id="periodeAwal" name="periodeAwal"  style="width:150px;display:inline;"  >                              
                                    &nbsp;&nbsp;s/d&nbsp;&nbsp;
                                    <input type="input"  value="<?php if (isset($periode_akhir)){echo trim($periode_akhir);}else{echo $now;}?>" class="form-control date" id="periodeAkhir" name="periodeAkhir"  style="width:150px;display:inline;"  > </td>                              
                                </tr>
                            </table>
                        </div>
                    </div>

                </div>
                <div class="row" >
                    <div class="col-md-8 col-lg-6" >
                        <div class="panel panel-default">
                            <div class="panel-heading">
                                Modul
                            </div>
                            <div class="panel-body">
                                <div class="form-group">
                                    <label class="radio-inline">
                                        <input type="radio" name="modul" id="modul1" value="1" checked>Master
                                    </label>
                                    <label class="radio-inline">
                                        <input type="radio" name="modul" id="modul2" value="2"  >Transaksi
                                    </label>
                                    <label class="radio-inline">
                                        <input type="radio" name="modul" id="modul3" value="3"  >Transaksi & Master
                                    </label>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="row"><div class="col-md-12" id="msg" style="color:green;"></div></div>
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
