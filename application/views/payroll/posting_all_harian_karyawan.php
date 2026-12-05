 <?php
 $now = date('d/m/Y'); 
 $i=1;
 ?>
 <script>
 $(document).ready(function() {
    var table1 = $("#table-fixed").DataTable({
        "scrollY":"300px",
        "scrollX":"700px",
        "scrollCollapse": false,
        "paging": false,
        "bFilter": false, 
        "bInfo": false,
        "bSort": false,
        "bAutoWidth": false,
        //"bAutoWidth": false // Disable the auto width calculation 
    });    
    $(window).resize( function () {
        table1.columns.adjust();
    }); 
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
    $("#btnPostingSeluruh").on("click", function() {
        var site_id = $('#input-site-id').val();
       
        // if (typeof site_id === "undefined" || site_id.length == 0) {
        //     $(".backdrop").css("display","none");
        //      $(".modals").css("display","none");
        //     alert('Site belum diisi!');
        //     return false;
             
        // }
        var confirms = confirm('Apakah anda yakin akan memposting seluruh jurnal?');
        if (confirms) { 
            EnabledDetail();
            enabledHeading(); 
            // var site_id = $("#input-site-id").val();
            // var bulan  = $("#input-bulan").val(); 
            // var tahun  = $("#input-tahun").val();    
            // $('#selectedRow').val('-1');
            // $('.form-submit').trigger('submit',['returnHid','submit','posting_seluruh']);
            $.ajax({ 
                type:'POST',// ajax call starts
                url:  $('.form-submit').attr('action'), // JQuery loads serverside.php
                dataType: 'json', // Choosing a JSON datatype
                data: $('input[id^="chk-box"]:checked').closest('tr').find('input').serialize()+"&id_posting="+$("#id_posting").val()+"&sampaiTanggal="+$("#tanggalPosting").val(),
                success: function(out) // Variable data contains the data we get from serverside
                { 
                    var output=out.output;
                    if(output == 'empty_auto_jurnal') {
                        if (typeof out.no_trans == 'undefined'){
                            jAlert('Jurnal Otomatis Belum Disetting !','Alert');
                        }else{
                            jAlert('Jurnal Otomatis dengan kode transaksi='+out.no_trans+' belum disetting !','Alert');                     
                        }
                    }else if(output == 'false'){
                        jAlert('GAGAL POSTING.', 'Warning');
                    }else if(output == 'not_balance') {
                        if (typeof out.no_trans == 'undefined'){
                            jAlert('Transaksi tidak seimbang ','Alert');
                        }else{
                            jAlert('Transaksi tidak seimbang '+out.no_trans,'Alert');
                        }
                    }else if(output == 'empty_activity') {
                        if (typeof out.no_trans == 'undefined'){
                            jAlert('Kede Activity belum dimasukkan !','Alert');
                        }else{
                            jAlert('Kode activity pada transaksi =  '+out.no_trans+' belum dimasukkan !','Alert');                      
                        }
                    }else if(output == 'not_post') {
                        jAlert('Data pada pada tanggal sebelumnya belum diposting, posting transaksi pada tanggal sebelumnya terlebih dahulu!','Alert');
                    }else if(output == 'waiting_approval') {
                        if (typeof out.no_trans == 'undefined'){
                            jAlert('Dokumen belum disetujui','Alert');
                        }else{
                          jAlert('Dokumen berikut belum disetujui : <br>  '+out.no_trans,'Alert');                          
                        }
                        
                        $(".backdrop").css("display","none");
                        $(".modals").css("display","none");
                    }else{
                         jAlert('Data berhasil diposting.', 'Warning');
                    }
                    $(".backdrop").css("display","none");
                    $(".modals").css("display","none");               
                }  
            }); 
        } 
    });
});
</script>
<style type="text/css">
    div.dataTables_wrapper { min-height: 300px; }
</style>
 <script type="text/javascript" src="<?php echo base_url();?>js/popup_accounting.js"></script>
<h1 class="page-header">Posting Seluruh Transaksi Aktifitas Harian Karyawan</h1>
 <h5><a href="<?php echo site_url('Payroll');?>">Payroll</a> / Posting Seluruh Transaksi Aktifitas Harian Karyawan</h5>
<div class="panel panel-default">
    <div class="panel-heading">
        <center><label>Posting Seluruh Transaksi Aktifitas Harian Karyawan</labe></center>
    </div>
    <div class="panel-body">
        <div class="backdrop"></div><div class="modals"><img src="<?php echo base_url();?>/img/loading.gif" alt="" title="" /></div>
            <input type="hidden" id="urlPeriode" value="<?php echo site_url("accounting/get_periode_akuntansi"); ?>">
            <form role="form" method="POST" class="form-submit" action="<?php echo site_url('payroll/post_harian_karyawan_seluruh'); ?>" name="backup" sync="-1">
                <input type="hidden" id="urlProses" value="<?php echo site_url('spk/post_tahk_seluruh');?>">                
                <input id="input-month-id" style="display:none;" name="bulan" >
                <input id="input-year-id" style="display:none;" name="tahun" >
                 <input type="hidden" id="selectedRow" value="">
                <div class="row">
                    <div class="col-lg-12 col-md-12">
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
                     <div class="col-xs-4">

                 </div>
                </div>  

                <br><br>
                <div class="row">
                     <div class="col-lg-2 col-md-3">
                        <label>ID Posting</label>
                       <input class="form-control  "  id="id_posting" style="background-color:white !important;" name="id_posting" >
                    </div>
                    <div class="col-lg-2 col-md-4">
                        <label>Posting /d Tanggal</label>
                       <input class="form-control date "  id="tanggalPosting" style="background-color:white !important;" name="sampaiTanggal" value="<?php echo $now;?>" >
                    </div>
                </div>              
              
                <div class="row"><div class="col-md-12" id="msg" style="color:green;"></div></div>
                <div class="row">&nbsp;</div>
                <div class="row">
                    <div class="col-md-12">
                    <button id="btnPostingSeluruh" type="button"  class="btn btn-primary"  >Posting</button>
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

