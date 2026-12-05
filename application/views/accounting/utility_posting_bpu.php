 <?php
 $now = date('d/m/Y'); 
 $i=1;
 ?>
 <script>
 $(document).ready(function() {
 
    $("#import").click(function() { 
        // console.log("submit event");
        var fd = new FormData(document.getElementById("form"));

        $.ajax({
          url: $("#urlImport").val(),
          type: "POST",
          dataType: 'json',
          data: fd,
          processData: false,  // tell jQuery not to process the data
          contentType: false,// tell jQuery not to set contentType
          success: function(out) // Variable data contains the data we get from serverside
            {
            var status = out.output;
            if(status == 'true'){
                jAlert('Data berhasil diupload','WARNING');
            }else if (status == "invalid_type"){
                jAlert('File harus .xls','WARNING');    
            }else{
                jAlert('Data gagal diupload','WARNING'); 
            }
             
            }
        })
        return false;
    });
    $('button[id^="btn-print"]').click(function(event) {
      var url = $(this).attr('attr-url');
      var coloumn = $(this).attr('attr-coloumn');
      var blockKey = $('#blok-key').css('display');

      if (typeof blockKey !== 'undefined') {
         if (blockKey == 'none') {
            jAlert('Simpan terlebih dahulu','WARNING');
            return false; 
         }
      }

      //if (coloumn.length > 0) {
         coloumn = coloumn ? coloumn.split(' ').slice(-1)[0] : '';
         coloumn = coloumn.split('#');

         if (typeof component_validation !== 'undefined' && $.isFunction(component_validation)) {
            var result = component_validation(coloumn);
            if (result == false) {
               return false;
            };
         }

         var form = $('<form class="report-form" action="' + url + '" method="post" target="_blank"></form>');
         $('body').append(form);
         $('<input name="modul" type="text" value="'+$(this).attr('modul')+'" />').appendTo('.report-form');
         for (var i = 0; i < coloumn.length; i++) {
            $('<input name="'+coloumn[i]+'" type="text" value="'+$('#'+coloumn[i]).val()+'" />').appendTo('.report-form');
         };
         form.submit();
         $('body .report-form').remove(); 
      //}

    });

    loadDelimiter();
    var table1 = $("#fixed-table").DataTable({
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

    var table2 = $("#fixed-table2").DataTable({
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
       var tanggal = $('#sampaiTanggal').val();
       
       if(site_id !='' || tanggal !=''){       
           var url = $("#urlPeriode").val();
           var url_bpu = $("#urlLoadBpu").val();
           param = "site-id="+site_id+"&tanggal="+tanggal;

           if(site_id !=''){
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
                            $("#input-year-id").val(row.tahun);
                            $("#input-month-id").val(row.bulan);
                            var date = new Date(row.tahun, row.bulan, 0);
                            var month = (date.getMonth() + 1);
                            if(month < 10){
                                month = "0"+month;
                            }
                     
                            $("#sampaiTanggal").val(date.getDate()+'/'+month +'/'+date.getFullYear());
                            loadData();  
                        });
                    }
                }
                });
                        
         }
     }
    });


    $(document).on('change',"input[id^='sampaiTanggal']" ,function() {
       var site_id = $('#input-site-id').val();
       var tanggal = $('#sampaiTanggal').val();
       
       if(site_id !='' || tanggal !=''){
            loadData();  
        }
    });
    // $("#btnPostingSeluruh").on("click", function() {
    //     var site_id = $('#input-site-id').val();
    //     var bulan  = $("#input-month-id").val(); 
    //     var tahun  = $("#input-year-id").val(); 
    //     if (typeof site_id === "undefined" || site_id.length == 0) {
    //         $(".backdrop").css("display","none");
    //          $(".modals").css("display","none");
    //         alert('Site belum diisi!');
    //         return false;
             
    //     }
    //     var bln = getBulan(bulan);
    //     var confirms = confirm('Apakah anda yakin akan memposting seluruh jurnal dengan periode akuntansi '+bln+' '+tahun+'?');
    //     if (confirms) { 
    //         EnabledDetail();
    //         enabledHeading(); 
    //         var site_id = $("#input-site-id").val();
               
    //         $('#selectedRow').val('-1');
    //         $('.form-submit').trigger('submit',['returnHid','submit','posting_seluruh']);
    //     } 
    // });

    $("#btnPostingSeluruh,#simpan").on("click", function() {
        var tanggal = $('#sampaiTanggal').val();
        var site_id = $('#input-site-id').val();
        var bulan  = $("#input-month-id").val(); 
        var bln = getBulan(bulan);
        var tahun  = $("#input-year-id").val(); 
        if (typeof site_id === "undefined" || site_id.length == 0 || tanggal.length == 0) {
            $(".backdrop").css("display","none");
             $(".modals").css("display","none");
            alert('Site atau tanggal belum diisi!');
            return false;
             
        }
        var action = $(this).attr('action');
        if(action =='2'){
            var confirms = confirm('Apakah anda yakin akan memposting seluruh BPU dengan periode akuntansi '+bln+' '+tahun+'?'); 
        }else{
            var confirms = true;
        }
        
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
                data: $(".form-submit").serialize()+"&action="+$(this).attr('action'),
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
                    }else if(output == 'waiting_approval') {
                        if (typeof out.no_trans == 'undefined'){
                            jAlert('Dokumen belum disetujui','Alert');
                        }else{
                             jAlert('Dokumen berikut  belum disetujui: <br>  '+out.no_trans,'Alert');                      
                        }
                        
                        $(".backdrop").css("display","none");
                        $(".modals").css("display","none");
                    }else{
                        if(action =='2'){
                            jAlert('Data berhasil diposting.', 'Warning');
                            loadData();
                        }else{
                            jAlert('Tanggal realisasi berhasil diperbaharui', 'Warning');
                            loadData();
                        }
                    }
                    $(".backdrop").css("display","none");
                    $(".modals").css("display","none");               
                }  
            }); 
        } 
    });
});

 function loadData(){

    var site_id = $('#input-site-id').val();
    var tanggal = $('#sampaiTanggal').val();
    var url_bpu = $("#urlLoadBpu").val();

    param1 = "site-id="+site_id+"&tanggal="+tanggal;
    param2 = "site-id="+site_id;

   if(site_id !=''){
    $.ajax({ // ajax call starts
    url: url_bpu, // JQuery loads serverside.php
    dataType: 'json', // Choosing a JSON datatype
    data: param1,
    type:'POST',
    success: function(data) // Variable data contains the data we get from serverside
    { 
        var dor     =   new Array;
        var n = data.data.length;
        var zero = new Padder(3);
        $('#tbl-input-row').html('');
        if (n != 0) {
            $.each(data.data, function(i,row){
                $('#tbl-input-row').append(' <tr id="'+i+'">'
                                            +'    <td>'
                                            +'        <input readonly="readonly" id="no_bpu0"  name="no_bpu[]" class="primary-key form-control" style="width:220px;" maxlength="1" value="'+row.no_transaksi+'">   '                                
                                            +'    </td>'
                                            +'    <td>'
                                            +'        <input readonly="readonly" id="keterangan0"  name="keterangan[]" class="primary-key form-control" style="width:500px;" maxlength="1" value="'+row.keterangan+'">       '                            
                                            +'    </td>'
                                            +'    <td>'
                                            +'        <input readonly="readonly" id="jumlah0"  name="jumlah[]" class="primary-key form-control text-right currency" style="width:120px;" maxlength="1" value="'+row.total+'">   '                                
                                            +'    </td>'
                                            +'    <td>'
                                            +'        <input readonly="readonly" id="tgl_transaksi0"  name="tgl_transaksi[]" class="primary-key form-control date" style="width:110px;" maxlength="1" value="'+row.tgl_transaksi+'">   '                                
                                            +'    </td>'
                                            +'    <td>'
                                            +'        <input  id="tgl_realisasi0" readonly="readonly" name="tgl_realisasi[]" class="primary-key form-control date" style="width:110px;" maxlength="1" value="'+row.tgl_realisasi+'">   '                                
                                            +'    </td>'
                                            +'</tr>');                          
          
            });
            loadDelimiter();

            len = $('#fixed-table tr:last').attr('id');           
            if (typeof len == 'undefined' ){
                len = -1;
            }
            var jum = parseFloat(len)+1;
            $('#jml').html('Jumlah Baris :'+jum);
            }
        }
    });

    $.ajax({ // ajax call starts
    url: url_bpu, // JQuery loads serverside.php
    dataType: 'json', // Choosing a JSON datatype
    data: param2,
    type:'POST',
    success: function(data) // Variable data contains the data we get from serverside
    { 
        var dor     =   new Array;
        var n = data.data.length;
        var zero = new Padder(3);
        $('#tbl-input-row-update').html('');
        if (n != 0) {
            $.each(data.data, function(i,row){
                $('#tbl-input-row-update').append(' <tr id="'+i+'">'
                                            +'    <td>'
                                            +'        <input readonly="readonly" id="no_bpu_update0"  name="no_bpu_update[]" class="primary-key form-control" style="width:220px;" maxlength="1" value="'+row.no_transaksi+'">   '                                
                                            +'    </td>'
                                            +'    <td>'
                                            +'        <input readonly="readonly" id="keterangan_update0"  name="keterangan_update[]" class="primary-key form-control" style="width:500px;" maxlength="1" value="'+row.keterangan+'">       '                            
                                            +'    </td>'
                                            +'    <td>'
                                            +'        <input readonly="readonly" id="jumlah_update0"  name="jumlah_update[]" class="primary-key form-control text-right currency" style="width:120px;" maxlength="1" value="'+row.total+'">   '                                
                                            +'    </td>'
                                            +'    <td>'
                                            +'        <input readonly="readonly" id="tgl_transaksi_update0"  name="tgl_transaksi_update[]" class="primary-key form-control date" style="width:110px;" maxlength="1" value="'+row.tgl_transaksi+'">   '                                
                                            +'    </td>'
                                            +'    <td>'
                                            +'        <input  id="tgl_realisasi_update0"  name="tgl_realisasi_update[]" class="primary-key form-control date" style="width:110px;"  value="'+row.tgl_realisasi+'">   '                                
                                            +'    </td>'
                                            +'</tr>');                          
          
            });
            loadDelimiter();

            len = $('#fixed-table2 tr:last').attr('id');           
            if (typeof len == 'undefined' ){
                len = -1;
            }
            var jum = parseFloat(len)+1;
            $('#jml_update').html('Jumlah Baris :'+jum);
            }
        }
    });
}
 }
</script>
<style type="text/css">
    div.dataTables_wrapper { min-height: 300px; }
</style>
 <script type="text/javascript" src="<?php echo base_url();?>js/popup_accounting.js"></script>
<h1 class="page-header">Posting Seluruh BPU</h1>
 <h5><a href="<?php echo site_url('accounting');?>">Accounting</a> / Posting Seluruh BPU</h5>
<div class="panel panel-default">
    <div class="panel-heading">
        <center><label>Posting Seluruh BPU</labe></center>
    </div>
    <div class="panel-body">
        <div class="backdrop"></div><div class="modals"><img src="<?php echo base_url();?>/img/loading.gif" alt="" title="" /></div>
            <input type="hidden" id="urlPeriode" value="<?php echo site_url("accounting/get_periode_akuntansi"); ?>">
        
                        <form role="form" method="POST" class="form-submit" action="<?php echo site_url('accounting/proses_posting_pp_sampai'); ?>" name="backup" sync="-1" id="form">
                        <input type="hidden" id="urlProses" value="<?php echo site_url('accounting/proses_posting_pp_sampai');?>"> 
                        <input type="hidden" id="urlLoadBpu" value="<?php echo site_url('accounting/get_bpu_open');?>">    
                        <input type="text" id="urlImport" style="display:none;" value="<?php echo site_url("accounting/import_bpu"); ?>" />            
                        <input id="input-month-id" style="display:none;" name="bulan" >
                        <input id="input-year-id" style="display:none;" name="tahun" >
                         <input type="hidden" id="selectedRow" value="">
                       
                            
                        <div class="row">
                            <div class="col-lg-2 col-md-3">
                                <label>PT / SITE</label>
                                <div class="input-group custom-search-form">
                                    <input class="form-control heading" id="input-site-id"  name="site-id" style="background-color:white !important;" value="">
                                    <span class="input-group-btn">
                                        <button id="btn-site" class="btn btn-default heading" type="button" url="<?php echo site_url("payroll/getSiteList"); ?>"  >
                                            <i class="fa fa-chevron-down"></i>
                                        </button>
                                    </span>
                                </div>
                            </div>
                            <div class="col-lg-4 col-md-9">
                                <div class="form-group">
                                    <label>&nbsp</label>
                                        <input class="form-control" readonly="readonly" id="input-site-name" style=" cursor:none !important; background-color:white !important;" value="<?php if (isset($nama_pt)){echo trim($nama_pt);}?>">
                                </div>
                            </div>
                             <div class="col-lg-1 col-md-4">
                                <label>Posting s/d Tanggal</label>
                               <input class="form-control date"  readonly id="sampaiTanggal"  style="background-color:white !important;" name="sampaiTanggal" value="" >
                            </div>
                            <div class="col-lg-12 col-md-12">&nbsp;</div>
                            
                            <div class="col-lg-12 col-md-12">
                                <table id="fixed-table" class="table table-bordered table-hover"  style="margin-bottom:-5px;">
                                <thead>
                                    <tr>
                                        <th>No. BPU</th>
                                        <th>Keterangan</th>
                                        <th>Jumlah </th>
                                        <th>Tgl. Transaksi</th>
                                        <th>Tgl. Realisasi</th>
                                    </tr>
                                </thead>
                                <tbody id="tbl-input-row">
                                    <tr index="0">
                                        <td>
                                            <input readonly="readonly" id="no_bpu0"  name="no_bpu[]" class="primary-key form-control" style="width:220px;" maxlength="1" value="-">                                   
                                        </td>
                                        <td>
                                            <input readonly="readonly" id="keterangan0"  name="keterangan[]" class="primary-key form-control" style="width:500px;" maxlength="1" value="-">                                   
                                        </td>
                                        <td>
                                            <input readonly="readonly" id="jumlah0"  name="jumlah[]" class="primary-key form-control text-right currency" style="width:120px;" maxlength="1" value="0">                                   
                                        </td>
                                        <td>
                                            <input readonly="readonly" id="tgl_transaksi0"  name="tgl_transaksi[]" class="primary-key form-control date" style="width:110px;" maxlength="1" value="-">                                   
                                        </td>
                                        <td>
                                            <input  id="tgl_realisasi0"  readonly="readonly" name="tgl_realisasi[]" class="primary-key form-control " style="width:110px;" maxlength="1" value="-">                                   
                                        </td>

                                    </tr>
                   
                                </tbody>
                            </table>
                            </div>
                        </div>  
                        <div class="row">
                            <div class="col-sm-12 col-md-12 col-lg-12 col-xs-12">
                                <p id="jml">Jumlah Baris : 1</p>
                            </div>
                        </div>
                        <div class="row">
        <!--                      <div class="col-lg-2 col-md-3">
                                <label>ID Posting</label>
                               <input class="form-control  "  id="id_posting" style="background-color:white !important;" name="id_posting" >
                            </div> -->
                           
                        </div>              
                      
                        <div class="row"><div class="col-md-12" id="msg" style="color:green;"></div></div>
                        <div class="row">&nbsp;</div>
                        <div class="row">
                            <div class="col-md-12">
                           
                            <button id="btnPostingSeluruh" type="button"  class="btn btn-primary" action='2' >Posting</button>
                            </div>
                        </div>

                <div class="row">&nbsp;</div>

                        <legend>Update tanggal realisasi metode 1</legend>
                        <div class="row">                           
                            <div class="col-lg-12 col-md-12">
                                <table id="fixed-table2" class="table table-bordered table-hover"  style="margin-bottom:-5px;">
                                <thead>
                                    <tr>
                                        <th>No. BPU</th>
                                        <th>Keterangan</th>
                                        <th>Jumlah </th>
                                        <th>Tgl. Transaksi</th>
                                        <th>Tgl. Realisasi</th>
                                    </tr>
                                </thead>
                                <tbody id="tbl-input-row-update">
                                    <tr index="0">
                                        <td>
                                            <input readonly="readonly" id="no_bpu_update0"  name="no_bpu_update[]" class="primary-key form-control" style="width:220px;" maxlength="1" value="-">                                   
                                        </td>
                                        <td>
                                            <input readonly="readonly" id="keterangan_update0"  name="keterangan_update[]" class="primary-key form-control" style="width:500px;" maxlength="1" value="-">                                   
                                        </td>
                                        <td>
                                            <input readonly="readonly" id="jumlah0_update"  name="jumlah_update[]" class="primary-key form-control text-right currency" style="width:120px;" maxlength="1" value="0">                                   
                                        </td>
                                        <td>
                                            <input readonly="readonly" id="tgl_transaksi_update0"  name="tgl_transaksi_update[]" class="primary-key form-control date" style="width:110px;" maxlength="1" value="-">                                   
                                        </td>
                                        <td>
                                            <input  id="tgl_realisasi_update0"  readonly="readonly" name="tgl_realisasi_update[]" class="primary-key form-control date" style="width:110px;" maxlength="1" value="-">                                   
                                        </td>

                                    </tr>
                   
                                </tbody>
                            </table>
                            </div>
                     
                            <div class="col-sm-12 col-md-12 col-lg-12 col-xs-12">
                                <p id="jml_update">Jumlah Baris : 1</p>
                            </div>
                
                            <div class="col-md-12">
                           
                            <button id="simpan" type="button"  class="btn btn-primary" action='1' >simpan</button>
               
                        </div>
            
                        </div>

                        <div class="row">&nbsp;</div>

                          <div class="row">
                            <legend>Update tanggal realisasi metode 2</legend>
                                <div class="col-md-12">  
                                    <div class="form-inline pembungkus-lokasi" style="float:left;">                        
                                        <b>1.</b>&nbsp;&nbsp;<button id='btn-print1' type="button" class="btn btn-success" attr-url="<?php echo site_url("accounting/download_bpu"); ?>" attr-coloumn="input-site-id#" modul="report#1"  data-toggle="tooltip" data-placement="top" title="Cetak ke layar">
                                            Download BPU
                                        </button>
                                        Download file BPU yang belum terposting
                                     </div>                           
                                </div>
                            </div>       
                            <div class="row">&nbsp;</div>
                            <div class="row">
                                <div class="col-md-12">      
                                    <div class="form-inline pembungkus-lokasi" style="float:left;">                   
                                        <b>2.</b>&nbsp;&nbsp; Isi tanggal reliasi pada file excel yang telah di download pada step diatas. Setelah di isi, upload file yang telah terupdate di step berikutnya.   
                                    </div>                   
                                </div>
                            </div>
                            <div class="row">&nbsp;</div>
                            <div class="row">
                                <div class="col-md-12">      
                                    <div class="form-inline pembungkus-lokasi" style="float:left;">                   
                                        <b>3.</b>&nbsp;&nbsp; <input type='file'  name="file" class="form-control"  > setelah pilih file excel lalu upload pada step berikutnya.
                                    </div>                   
                                </div>
                            </div>
                            <div class="row">&nbsp;</div>
                            <div class="row">
                                <div class="col-md-12">  
                                    <div class="form-inline pembungkus-lokasi" style="float:left;">                        
                                        <b>4.</b>&nbsp;&nbsp; <button id="import" type="button"  class="btn btn-success" action='3' >Upload</button> 
                                   
                                     </div>                           
                                </div>
                            </div>
        
                <!-- * Untuk melakukan posting, tgl relisasi harus diisi <br>
                * Jangan lupa setelah memasukkan tgl. Realisasi klik tompol simpan tanggal realisasi
 -->
               
                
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

