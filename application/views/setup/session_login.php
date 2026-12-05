<?php
 $now = date('d/m/Y'); 
 $i=1;
 ?>
 <script type="text/javascript" src="<?php echo base_url();?>js/popup_inventory.js"></script>
 <script type="text/javascript" src="<?php echo base_url();?>js/crud.js"></script>
 <script>

$(document).ready(function() {
   
    // tombol tambah baris
     $( "#btn-add-row" ).click(function() {

            len = $('#fixed-table tr:last').attr('id');           

            if (typeof len == 'undefined'){
               var i = 0;     
               var baris= 0;
            }else{
               var i = parseInt(len) + 1;    
               var baris = $('input[id^="input-npk-idkar"]').length; 
            }
            var input_id = "input-npk-idkar"+i;
            var input_name = "input-npk-namakar"+i;
            var input_chbox = "input-input_chbox"+i;
      

             $('#tbl-input-row').append('<tr id="'+i+'">'
                                            +'<td align="center" valign="center" style="width:30px;">'
                                                +'<input type="checkbox" id="'+input_chbox+'" class="detail"/>'
                                            +'</td>'
                                            +'<td>'
                                                +'<input id="'+input_id+'" name="kode_npk[]" class="form-control detail" readonly="readonly"  style="cursor:pointer !important; background-color:white !important;">'                                               
                                            +'</td>'
                                            +'<td>'
                                                +'<input id="'+input_name+'" name="nama_karyawan[]" class="form-control" readonly="readonly">'
                                            +'</td>'
                                        +'</tr> ');
            var jum = parseInt(baris)+1;
            $('#jml').html('Jumlah Baris :'+jum);

         $('.dataTables_scrollBody').scrollTop(99999999);
    }); 
    $('#btn-remove-rows').click(function(){  
     $('input[type="checkbox"]:checked').closest("tr").remove();
    });
});    
</script>
<style type="text/css">
    div.dataTables_wrapper { min-height: 300px; }
</style>

<h1 class="page-header">Buka Session Login</h1>
 <h5><a href="<?php echo site_url('setup');?>">Setup</a> / Buka Session Login</h5>
<div class="panel panel-default">
    <div class="panel-heading">
            <center><label>Buka Session Login</center></label> 
        </div>
    <div class="panel-body">
        <div class="backdrop"></div><div class="modals"><img src="<?php echo base_url();?>/img/loading.gif" alt="" title="" /></div>
            <form role="form" method="POST" class="form-submit" action="<?php echo site_url('setup/session_open'); ?>" enctype='multipart/form-data' name="backup" sync="-1">
                <input type="hidden" id="urlNpk" value="<?php echo site_url('payroll/master_biodata');?>">
                <input type="hidden" id="selectedRow" value="-1">
                <div class="row">
                    <div class="col-md-2 col-sm-2 col-xs-3">
                        <label>PT / SITE</label>
                        <div class="input-group custom-search-form">
                            <input class="form-control heading" readonly="readonly" id="input-site-id" name="input-site-id" style="cursor:pointer !important; background-color:white !important;"  url="<?php echo site_url("payroll/getSiteList"); ?>" >
                            <span class="input-group-btn">
                                <button id="btn-site" class="btn btn-default" type="button" url="<?php echo site_url("payroll/getSiteList"); ?>" >
                                    <i class="fa fa-chevron-down"></i>
                                </button>
                            </span>
                        </div>
                    </div>
                    <div class="col-md-7 col-sm-7 col-xs-7">
                        <label>&nbsp;</label>
                        <div class="form-group">
                            <input class="form-control heading" readonly="readonly" id="input-site-name" style="cursor:text !important; background-color:white !important;" value="<?php if(isset($site['nama_pt'])){ echo $site['nama_pt']; } ?>">
                        
                        </div>
                    </div>
                </div>
                <div class="row">&nbsp;</div>
                <div class="row" id="table-row">
                    <div class="col-md-8 col-sm-8 col-xs-8">
                    <table id="fixed-table" class="table table-striped table-bordered table-hover"  style="margin-bottom:-5px; width: 700px;">
                       <thead>
                            <tr>
                                <th style="width:10%;">
                                    <input type="checkbox" id="check-all-br"/>
                                </th>                           
                                <th>No NPK</th>
                                <th>Nama</th>
                            </tr>
                        </thead>
                        <tbody id="tbl-input-row">
                            <tr id="0">
                            <td align="center" valign="center" style="width:30px;">
                                <input type="checkbox" id="input-input_chbox0" class="detail"/>
                            </td>
                            <td width="20%">
                                <input class="form-control" id="input-npk-idkar0" style="cursor:pointer !important; background-color:white !important;" name="kode_npk[]">                                
                            </td>
                            <td>
                                <input id="input-npk-namakar0" class="form-control" readonly="readonly" name="nama_karyawan[]">
                            </td>
                        </tr>
                        </tbody>
                    </table>	
                </div>  
                </div>
               <div class="row">&nbsp;</div>
                 <div class="row">
                <div class="col-md-9">
                    <button id="btn-add-row" type="button" class="btn btn-primary btn-sm "  data-toggle="tooltip" data-placement="top" title="Tambah Baris">
                        <p class="fa fa-plus" style="margin:0 0 0px;"></p>
                    </button>
                    <button id="btn-remove-rows" type="button" name="input-kode" head="input-site-id#input-dept-id#input-jenis-id" class="btn btn-danger btn-sm " style="background-color:#dd4b39;" head="input-site-id">Hapus Detail </button>
                     <button id="btnSimpan" type="button" class="btn btn-primary btn-sm " title="simpan">
                       Proses
                    </button>           
                    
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
                    <button class="btn btn-default" type="button" id='search_modal' title='global-sel-id#searchModal1'>
                        <i class="fa fa-search"></i>
                    </button>                            
                    </span>
                </div>
            </div>
            <div id="modal-container">
                <div class="modal-body" style="max-height:420px; overflow-y:auto; cursor:pointer;">
                    <input type='hidden' id='temp-id-kar'>
                    <table  class="table table-hover" id="global-sel-id">
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>