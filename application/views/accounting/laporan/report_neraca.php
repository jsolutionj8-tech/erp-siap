<script>
$(document).ready(function() {
    loadDelimiter();
    $(document).on('change',"input[id^='input-site-id']" ,function() {
        var val = $(this).val();
        if (val ==''){
            $("#input-site-name").val('');
        }
        var url = $("#urlPeriode").val();
       param = "site-id="+val;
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
                    if (row.bulan=='01'){
                        var nama_bulan='Januari';
                    }else if (row.bulan=='02'){
                        var nama_bulan='Februari';
                    }else if (row.bulan=='03'){
                        var nama_bulan='Maret';
                    }else if (row.bulan=='04'){
                        var nama_bulan='April';
                    }else if (row.bulan=='05'){
                        var nama_bulan='Mei';
                    }else if (row.bulan=='06'){
                        var nama_bulan='Juni';
                    }else if (row.bulan=='07'){
                        var nama_bulan='Juli';
                    }else if (row.bulan=='08'){
                        var nama_bulan='Agustus';
                    }else if (row.bulan=='09'){
                        var nama_bulan='September';
                    }else if (row.bulan=='10'){
                        var nama_bulan='Oktober';
                    }else if (row.bulan=='11'){
                        var nama_bulan='November';
                    }else if (row.bulan=='12'){
                        var nama_bulan='Desember';
                    }
                    $("#input-bulan").val(row.bulan);
                    $("#input-bulan2").val(row.bulan);
                    $("#input-bulan-name").val(nama_bulan);
                    $("#input-bulan-name2").val(nama_bulan);
                    $("#input-tahun").val(row.tahun);
                });
            }
        }
        });
    });

    $(document).on('change',"input[id^='input-bulan']" ,function() {
        var val = $(this).val();
        if (val ==''){
            $("#input-bulan-name").val('');
        }
    });
    $(document).on('change',"input[id^='input-bulan2']" ,function() {
        var val = $(this).val();
        if (val ==''){
            $("#input-bulan-name2").val('');
        }
    });
    $("#input-site-id").change();

});
</script>
 <script type="text/javascript" src="<?php echo base_url();?>js/popup_accounting.js"></script>
<h1 class="page-header">Neraca</h1>
<h5><a href="<?php echo site_url('accounting');?>">Accounting</a> / Neraca</h5>
<div class="panel panel-default">
    <div class="panel-heading">
        <div class="row">
            <div class="col-md-12">
                <div class="form-inline">
                    <center>
                        <label style="font-size:24px;">Neraca</label>
                        <div class="form-group">
                            <div id="blok-key" class="col-md-2" style="display:none;">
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
        <form role="form" method="POST" action="<?php echo site_url('accounting/cetak_rpt_neraca'); ?>"  method="POST" target="_blank" class="report_form">
            <input type="hidden" id="urlPeriode" value="<?php echo site_url("accounting/get_periode_akuntansi"); ?>">
            <div class="row-fluid">
                <!--LEFT COL-->
                <div class="col-md-12">
                    <div class="separator">&nbsp;</div>
                    <div class="row">
                        <div class="col-lg-2 col-md-3">
                            <label>PT / SITE</label>
                            <div class="input-group custom-search-form">
                                <input class="form-control" id="input-site-id"  name="site-id" style="background-color:white !important;" value=''>
                                <span class="input-group-btn">
                                    <button id="btn-site" class="btn btn-default" type="button" url="<?php echo site_url("payroll/getSiteList"); ?>">
                                        <i class="fa fa-chevron-down"></i>
                                    </button>
                                </span>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <label>&nbsp;</label>
                            <div class="form-group">
                                <input class="form-control" readonly="readonly" id="input-site-name" style="cursor:none !important; background-color:white !important;" value="">
                            </div>
                        </div>                        
                    </div>
                    <div class="separator">&nbsp;</div>
                    <div class="row">
                        <div class="col-md-2">
                            <label>Bulan</label>
                            <div class="input-group custom-search-form">                               
                                   <input class="form-control" id="input-bulan"  name="bulan" style="background-color:white !important;" >                    
                                  <span class="input-group-btn">
                                        <button id="btn-bulan" class="btn btn-default" type="button" >
                                            <i class="fa fa-chevron-down"></i>
                                        </button>
                                    </span>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <label>&nbsp;</label>
                            <div class="form-group">
                                <input class="form-control" readonly="readonly" id="input-bulan-name" nama='bulan-name' style="cursor:none !important; background-color:white !important;">
                            </div>
                        </div> 
                        <div class="col-lg-3 col-md-4">
                            <div class="form-inline pembungkus-lokasi" style="float:left;margin-top:25px;">
                                <label>s/d&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</label>
                                <div class="input-group custom-search-form">                               
                                   <input class="form-control" id="input-bulan2"  name="bulan2" style="background-color:white !important;width:90px" >                    
                                    <span class="input-group-btn">
                                        <button id="btn-bulan2" class="btn btn-default" type="button" >
                                            <i class="fa fa-chevron-down"></i>
                                        </button>
                                    </span>
                                </div>
                            </div>
                        </div>   
                        <div class="col-md-3">
                            <label>&nbsp;</label>
                            <div class="form-group">
                                <input class="form-control" readonly="readonly" id="input-bulan-name2" style="cursor:none !important; background-color:white !important;margin-left:-40px">
                            </div>
                        </div>          
                    </div>
                     <div class="row">                      
                        <div class="col-lg-2 col-md-3">
                            <label>Tahun</label>
                                 <div class="input-group custom-search-form">  
                                   <input class="form-control" id="input-tahun"  name="tahun" style="background-color:white !important;" >                    
                                    <span class="input-group-btn">
                                        <button id="btn-tahun" class="btn btn-default" type="button" >
                                            <i class="fa fa-chevron-down"></i>
                                        </button>
                                    </span>
                            </div>                 
                        </div>
                        <div class="col-xs-2">
                            <label>Level</label>
                                 <div class="input-group custom-search-form">  
                                   <input class="form-control" id="input-level"  name="level" style="background-color:white !important;" value='5'>                    
                                    <span class="input-group-btn">
                                        <button id="btn-level" class="btn btn-default" type="button" >
                                            <i class="fa fa-chevron-down"></i>
                                        </button>
                                    </span>
                            </div>                 
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-lg-5 col-md-7"><br>
                            <div class="pembungkus" style="padding:5px;">
                            <div class="row">
                                <div class="col-md-5">
                                   <div class="form-group">                                 
                                        <label>Kode Perkiraan</label>
                                        <div class="input-group custom-search-form">    
                                                <input class="form-control site heading "  id="input-perkiraan-id" style="background-color:white !important;" name="perkiraan"></td>
                                               <span class="input-group-btn">
                                               <button id="btn-perkiraan" class="btn btn-default" type="button" url="<?php echo site_url("accounting/list_perkiraan"); ?>">
                                                    <i class="fa fa-chevron-down"></i>
                                                </button>
                                            </span>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-1" style="padding-top:30px;">   
                                    s/d
                                </div>
                                     <div class="col-md-6">   
                                            <label >&nbsp;</label>
                                            <div class="input-group custom-search-form" style="float:left;">    
                                                    <input class="form-control site heading "  id="input-perkiraan-id2" style="background-color:white !important;" name="perkiraan2"></td>
                                                   <span class="input-group-btn">
                                                   <button id="btn-perkiraan2" class="btn btn-default" type="button" url="<?php echo site_url("accounting/list_perkiraan"); ?>">
                                                        <i class="fa fa-chevron-down"></i>
                                                    </button>
                                                </span>
                                            </div>
                                    
                                    </div>  
                                
                            </div>
                             <div class="row">
                                <div class="col-md-6"> 
                                      <button id="btn-submit1" name="aksi" value="5" type="button" class="btn btn-primary report-modal" title="Cetak ke layar neraca lajur rinci" >Neraca Lajur Rinci</button>    
                                     
                                </div>
                            </div>
                        </div>                        
                    </div>
            </div>
            <div class="row">&nbsp;</div>
            <div class="row">&nbsp;</div>
            <div style="padding-left:15px;">
                <div class="row">
                    <div class="col-md-6">
                        <button id="btn-submit1" name="aksi" value="1" type="button" class="btn btn-primary report-modal" title="Cetak ke layar neraca" ><p class="fa fa-file-text" style="margin:0 0 0px;"></p></button>
                        <button id="btn-submit1" name="aksi" value="2" type="button" class="btn btn-primary report-modal" title="Cetak ke layar dengan kode pt" ><p class="fa fa-file-text" style="margin:0 0 0px;"></p></button>
                        <!-- <button id="btn-submit1" name="aksi" value="3" type="submit" class="btn btn-primary" title="Cetak ke layar konsolidasi" ><p class="fa fa-file-text" style="margin:0 0 0px;"></p></button> -->
                        <button id="btn-submit1" name="aksi" value="4" type="button" class="btn btn-primary report-modal" title="Cetak ke layar neraca lajur ">Neraca Lajur </button>
                    </div>
                </div>
            </div>
                <!--
                <button id="btn-remove-row" type="button" class="btn btn-primary btn-sm" data-toggle="tooltip" data-placement="top" title="Hapus Baris">
                    <p class="fa fa-minus" style="margin:0 0 0px;"></p>
                </button>
                --> 
                <!--<button type="button" class="btn btn-primary btn-sm" ><p class="fa fa-print" style="margin:0 0 0px;"></p></button>-->
                <!--<button id="reset" type="reset" class="btn btn-danger" style="width:100px; margin-left:50%;">&nbsp;Reset </button>-->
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
<!-- /.modal -->