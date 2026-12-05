 <?php
 $now = date('d/m/Y'); 
 $i=1;
 ?>
 <script>
 $(document).ready(function() {
    $(document).on('change',"input[id^='input-site-id']" ,function() {
       var site_id = $('#input-site-id').val();
       var url = $("#urlPeriode").val();
       param = "site-id="+site_id;
       $.ajax({ // ajax call starts
            url: url, // JQuery loads serverside.php
            dataType: 'json', // Choosing a JSON datatype
            data: param,
            type:'POST',
            success: function(data) // Variable data contains the data we get from serverside
            { 
                var dor     =   new Array;
                var n = data.data.length;
                var zero = new Padder(3);
                if (n != 0) {
                    $.each(data.data, function(i,row){
                        if (row.bulan =='01'){
                            bln='Januari';
                        }else if (row.bulan =='02'){
                            bln='Februari';
                        }else if (row.bulan =='03'){
                              bln='Maret';
                        }else if (row.bulan =='04'){
                            bln='April';
                        }else if (row.bulan =='05'){
                             bln='Mei';
                        }else if (row.bulan =='06'){
                             bln='Juni';
                        }else if (row.bulan =='07'){
                            bln='Juli';
                        }else if (row.bulan =='08'){
                            bln='Agustus';
                        }else if (row.bulan =='09'){
                             bln='September';
                        }else if (row.bulan =='10'){
                            bln='Oktober';
                        }else if (row.bulan =='11'){
                              bln='November';
                        }else if (row.bulan =='2'){
                              bln='Desember';
                        } 
                        $("#input-year-id").val(row.tahun);
                        $("#input-month-id").val(row.bulan);
                    });
                }
            }
            });
    });
    $("#batalPostingKeseluruhan").on("click", function() {
        var site_id = $('#input-site-id').val();
        if (typeof site_id === "undefined" || site_id.length == 0) {
             jAlert('Site belum diisi!','warning');
            return false;
        }
        var confirms = confirm('Apakah anda yakin akan batal posting keseluruhan?');
        if (confirms) {  
            var site_id = $("#input-site-id").val();
            var bulan  = $("#input-bulan").val(); 
            var tahun  = $("#input-tahun").val();    
            $('#selectedRow').val('-1');
            $('.form-submit').trigger('submit',['returnHid','submit','batal_posting_seluruh']); 
        }else{
            return false;
        }
    });
});
</script>
<style type="text/css">
    div.dataTables_wrapper { min-height: 300px; }
</style>
 <script type="text/javascript" src="<?php echo base_url();?>js/popup_accounting.js"></script>
<h1 class="page-header">Batal Posting</h1>
 <h5><a href="<?php echo site_url('accounting');?>">Accounting</a> / Batal Posting</h5>
<div class="panel panel-default">
    <div class="panel-heading">
        <center><label>Batal Posting</labe></center>
    </div>
    <div class="panel-body">
        <div class="backdrop"></div><div class="modals"><img src="<?php echo base_url();?>/img/loading.gif" alt="" title="" /></div>
            <input type="hidden" id="urlPeriode" value="<?php echo site_url("accounting/get_periode_akuntansi"); ?>">
            <form role="form" method="POST" class="form-submit" action="<?php echo site_url('accounting/batal_posting_proses'); ?>" name="backup" sync="-1">
                <input type="hidden" id="urlProses" value="<?php echo site_url('accounting/batal_posting_proses');?>">                
                <input id="input-month-id" style="display:none;" name="bulan" >
                <input id="input-year-id" style="display:none;" name="tahun" >
                 <input type="hidden" id="selectedRow" value="">
                <div class="row">
                    <div class="col-lg-2 col-md-3">
                        <div class="form-group">
                            <label>PT / SITE</label>
                                <div class="input-group custom-search-form">
                                <input class="form-control heading" id="input-site-id"  name="site-id" value="<?php if (isset($kode_pt)){echo trim($kode_pt);}?>">
                                <span class="input-group-btn heading">
                                    <button id="btn-site" class="btn btn-default heading" type="button" url="<?php echo site_url("payroll/getSiteList"); ?>">
                                        <i class="fa fa-chevron-down"></i>
                                    </button>
                                </span>
                            </div>
                        </div>
                    </div>
                     <div class="col-xs-4">
                    <div class="form-group">
                        <label>&nbsp</label>
                            <input class="form-control" readonly="readonly" id="input-site-name" style=" cursor:none !important; background-color:white !important;" value="<?php if (isset($nama_pt)){echo trim($nama_pt);}?>">
                    </div>
                 </div>
                </div>  
                <div class="row">
                    <div class="col-md-4">
                        <label>No. Jurnal</label>
                        <div class="input-group custom-search-form">
                            <input class="form-control" id="input-refjurnal-id"  name="refjurnal-id" style="background-color:white !important;" >
                            <span class="input-group-btn">
                                <button id="btn-refjurnal" class="btn btn-default" type="button" url="<?php echo site_url("accounting/list_jurnal_memorial_posted"); ?>">
                                    <i class="fa fa-chevron-down"></i>
                                </button>
                            </span>
                        </div>
                    </div>
                </div>              
              
                <div class="row"><div class="col-md-12" id="msg" style="color:green;"></div></div>
                <div class="row">&nbsp;</div>
                <div class="row">
                    <div class="col-md-12">
                    <button id="proses" type="submit"  class="btn btn-primary"  >Batal Posting</button>
                    <button id="batalPostingKeseluruhan" type="button"  class="btn btn-primary"  >Batal Posting Keseluruhan</button>
                    </div>
                </div>

               
                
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
