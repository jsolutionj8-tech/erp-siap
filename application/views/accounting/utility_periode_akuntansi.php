<!-- untuk commit -->
<!-- Page-Level Demo Scripts - Notifications - Use for reference -->
<script src="<?php echo base_url();?>js/main/global_modal.js"></script>
<script src="<?php echo base_url();?>js/main/global_component.js"></script>
<script src="<?php echo base_url();?>js/main/global_proses.js"></script>
<script>
// tooltip demo

$(document).ready(function() {
    $(document).on('click',"#btn-tutup" ,function() {

        jConfirm("Posting Akhir bulan akan di Proses ...?", 'Confirmation Dialog', function(r) {
            var lanjut = 0;
            $('input[id^="chk-box"]:checked').each(function(i,row) {
                var bulan = $(this).closest("tr").children("td:eq(3)").find(':nth-child(1)').val();
                var kode_pt = $(this).closest("tr").children("td:eq(1)").find(':nth-child(1)').val();
                var nama_pt = $(this).closest("tr").children("td:eq(2)").find(':nth-child(1)').val();
                if(bulan == '12'){
                    jAlert("Bulan aktif "+kode_pt+" => "+nama_pt+" menunjukkan bulan 12 (Desember), lakukan PROSES TUTUP BUKU AKHIR TAHUN !!!","Warning");
                    lanjut ++;
                    return false;
                }
            });
      
            if (lanjut == 0){            
                if(r){
                    $.ajax({ 
                        type:'POST',// ajax call starts
                        url:  $('.form-submit').attr('action'), // JQuery loads serverside.php
                        dataType: 'json', // Choosing a JSON datatype
                        data: $('input[id^="chk-box"]:checked').closest('tr').find('input').serialize(),
                        success: function(out) // Variable data contains the data we get from serverside
                        { 
                            var output=out.output;
                            if(output == 'false'){
                                jAlert('GAGAL TUTUP BUKU.', 'Warning');
                            }else{
                                loadData();
                            }
                            $(".backdrop").css("display","none");
                            $(".modals").css("display","none");               
                        }  
                    }); 
                }
            }
        });  
        
    });

//end//
});
function loadData(){
  $(".backdrop2").css("display","block");
  $(".modals2").css("display","block");
  //alert('change detected');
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
            if (n > 0){         
                $('#table-body').html('');    
                var html = "";
            
                $.each(data.data, function(i,row){
                           
                    $('#table-body').append('<tr index="'+i+'">'
                                +'<td class="bottom">'
                                +'    <input id="chk-box'+i+'" type="checkbox"/>'
                                +'</td>'

                                +'<td>'
                                +'    <input readonly="readonly" id="kode_pt'+i+'"  name="kode_pt[]" class="primary-key form-control" style="width:150px;" maxlength="1" value="'+row.kode_pt+'">   '                                
                                +'</td>'
                                +'<td>' 
                                +'    <input readonly="readonly" id="nama_pt'+i+'"  name="nama_pt[]" class="primary-key form-control" style="width:300px;" maxlength="1" value="'+row.nama_pt+'">   '                                
                                +'</td>' 
                                +'<td>' 
                                +'    <input readonly="readonly" id="bulan'+i+'"  name="bulan[]" class="primary-key form-control" style="width:50px;" maxlength="1" value="'+row.bulan+'">   '                                 
                                +'</td>' 
                                +'<td>' 
                                +'    <input readonly="readonly" id="tahun'+i+'"  name="tahun[]" class="primary-key form-control" style="width:70px;" maxlength="1" value="'+row.tahun+'">   '                                 
                                +'</td>' 

                            +'</tr>');
                });  
                
            }
          $(".backdrop2").css("display","none");
          $(".modals2").css("display","none");            
            
        }
    }); 

}
</script>

<h1 class="page-header">Tutup Buku Bulanan</h1>
<h5><a href="<?php echo site_url('accounting');?>">Accounting</a> / Tutup Buku Bulanan</h5>
<div class="panel panel-default">
    <div class="panel-heading header-container">
        <div class="row">
            <div class="col-sm-12 col-md-12 col-lg-12 col-xs-12">
                <div class="form-inline">
                    <center>
                        <label style="font-size:24px;" class="header-label">Tutup Buku Bulanan</label>
                    </center>
                </div>
            </div>
        </div>
    </div>
    <div class="panel-body">
        <div class="backdrop"></div><div class="modals"><img src="<?php echo base_url();?>/img/loading.gif" alt="" title="" /></div>
        <form role="form" method="POST" action="<?php echo site_url('accounting/proses_tutup_buku_bulanan'); ?>"  method="POST" class="form-submit" name="" sync="sync">
            <!--##-->
            <div id="top-modul">
                <input id="modul" value="setup" style="display:none;"/>
                <input id="h_flag" value="1" style="display:none;"/>
                <input id="method" name="method" value="insert:all" style="display:none;"/>
                <input id="urlLoad" name="urlLoad" value="<?php echo site_url("accounting/list_periode_akuntansi"); ?>" style="display:none;"/>
            </div>
            <!--##-->
            <div class="row">&nbsp;</div>
            <div class="col-sm-12 col-md-12 col-lg-12 col-xs-12" style="margin-top:20px;">
                <div class="row" id="table-row">
                    <table id="table-fixed" class="table table-bordered table-hover"  style="margin-bottom:-5px;">
                        <thead>
                            <tr>
                                <th style="width:10px;">
                                    <input type="checkbox" id="check-all"/>
                                </th>
                                <th>Kode PT</th>
                                <th>Nama</th>
                                <th>Bulan </th>
                                <th>Tahun</th>
                            </tr>
                        </thead>
                        <tbody id="table-body">
                            <?php if (isset($detail) && count($detail) > 0) { ?>
                            <?php foreach ($detail as $key => $value) {

                            ?>
                            <tr index="<?php echo $key; ?>">
                                <td class="bottom">
                                    <input id="chk-box<?php echo $key; ?>" type="checkbox"/>
                                    
                                </td>

                                <td>
                                    <input readonly="readonly" id="kode_pt<?php echo $key; ?>"  name="kode_pt[]" class="primary-key form-control" style="width:150px;" maxlength="1" value="<?php echo $value->kode_pt; ?>">                                   
                                </td>
                                <td>
                                    <input readonly="readonly" id="nama_pt<?php echo $key; ?>"  name="nama_pt[]" class="primary-key form-control" style="width:300px;" maxlength="1" value="<?php echo trim($value->nama_pt); ?>">                                   
                                </td>
                                <td>
                                    <input readonly="readonly" id="bulan<?php echo $key; ?>"  name="bulan[]" class="primary-key form-control" style="width:50px;" maxlength="1" value="<?php echo $value->bulan; ?>">                                   
                                </td>
                                <td>
                                    <input readonly="readonly" id="tahun<?php echo $key; ?>"  name="tahun[]" class="primary-key form-control" style="width:70px;" maxlength="1" value="<?php echo $value->tahun; ?>">                                   
                                </td>

                            </tr>
                            <?php } ?>
                            <?php }else{ ?>
                                <tr index="0">
                                <td class="bottom">
                                    <input id="chk-box0" type="checkbox"/>
                                    <div id="flag0" value="<?php echo $value->flag; ?>" class="flag"></div>
                                </td>

                                <td>
                                    <input readonly="readonly" id="kode_pt0"  name="kode_pt[]" class="primary-key form-control" style="width:150px;" maxlength="1" value="0">                                   
                                </td>
                                <td>
                                    <input readonly="readonly" id="nama_pt0"  name="nama_pt[]" class="primary-key form-control" style="width:300px;" maxlength="1" value="0">                                   
                                </td>
                                <td>
                                    <input readonly="readonly" id="bulan0"  name="bulan[]" class="primary-key form-control" style="width:50px;" maxlength="1" value="0">                                   
                                </td>
                                <td>
                                    <input readonly="readonly" id="tahun0"  name="tahun[]" class="primary-key form-control" style="width:70px;" maxlength="1" value="0">                                   
                                </td>

                            </tr>
                            <?php } ?>
                        </tbody>
                    </table>
                </div>
            </div>
            <div class="row">&nbsp; <br>
                <div class="col-sm-12 col-md-12 col-lg-12 col-xs-12">
                    <p id="jml">* Checklist PT yang akan ditutup buku bulanan</p>
                </div>
            </div><br>
            <div class="row">
                <div class="col-sm-9 col-md-8 col-lg-9 col-xs-9">
<!--                     <button id="btn-add-row" type="button" class="btn btn-primary btn-sm" data-toggle="tooltip" data-placement="top" title="Tambah Baris">
                        <p class="fa fa-plus" style="margin:0 0 0px;"></p>
                    </button> -->
                    <button id="btn-tutup" toogle="disable" type="button" class="btn btn-primary btn-sm" data-toggle="tooltip" data-placement="top" title="Simpan Semua" style="margin-left:20px;">
                        Clossing Bulanan
                    </button>
                </div>
<!--                 <div class="col-sm-3 col-md-4 col-lg-3 col-xs-3">
                    <button id="btn-hapus" role="long" type="button" class="btn btn-danger btn-sm" style="background-color:#dd4b39;" attr-data="#kode_lokasi">Hapus Detail </button>
                    <button id="btn-batal" role="long" type="button" class="btn btn-warning btn-sm" style="background-color:#C26304;" attr-data="#kode_lokasi">Batal Simpan</button>
                </div> -->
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
                <h4 class="modal-title" id="site-modal-label">List Jenis training</h4>
                <div>&nbsp;</div>
                <div class="input-group custom-search-form">                   
                    <input type="text" class="form-control" placeholder="Search..." name="filterModal" id="searchModal1" title="global-sel-id-mandor">
                    <span class="input-group-btn">
                    <button class="btn btn-default" type="submit" id='search_modal' title='global-sel-id#searchModal1'>
                        <i class="fa fa-search"></i>
                    </button>                            
                    </span>
                </div>
            </div>
            <div id="modal-container">
                <div id="modal-body" class="modal-body" style="max-height:420px; overflow-y:auto; cursor:pointer;">
                    <table  class="table table-hover" id="global-sel-id" modal="">
                        <tbody></tbody>
                    </table>
                </div>
            </div>
        </div>
        <!-- /.modal-content -->
    </div>
    <!-- /.modal-dialog -->
</div>