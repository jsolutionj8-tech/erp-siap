<?php 
    $disabled="";
    if (isset($h_flag) && $h_flag == '2'){
        $disabled = "disabled";
    }
?>
<!-- untuk commit -->
<!-- Page-Level Demo Scripts - Notifications - Use for reference -->
<script src="<?php echo base_url();?>js/main/global_modal.js"></script>
<script src="<?php echo base_url();?>js/main/global_component.js"></script>
<script src="<?php echo base_url();?>js/main/global_proses.js"></script>
<script>
// tooltip demo
$(document).ready(function() {
    load_masking();

    $(document).on('click', '#global-sel-id tr' ,function() {
        var row = $(this).find('td').map(function() {
           return $(this).text();
        }).get();

        var modal = $('#global-sel-id').attr('modal');
        
                
        if (modal == 'site_list') {
            if (typeof row[0] !== "undefined" && row[1] != "") {
                if (typeof check_detail !== 'undefined' && $.isFunction(check_detail)) {
                    var result = check_detail();
                    if (result == false) {
                        return false;
                    };
                }

                $('#kode_pt').val($.trim(row[0]));
                get_site_name('<?php echo site_url("accounting/get_accounting_pt_name"); ?>',$.trim(row[0]),$.trim(row[1]));
                $('#no_lokasi').val($.trim(row[2]));
                $('#global-modal').modal('hide');
            }
        }else if (modal.indexOf('modul_list') >= 0) {

            if (typeof row[0] !== "undefined") {
                var index = modal.replace('modul_list','');
                $('#nama_modul').val($.trim(row[0]));
                $('#global-modal').modal('hide');
            }
        }
    });
    

    $(document).on('click',"input[id^='optionJenis']" ,function() {
        var tipe = $("input[id^='optionJenis']:checked").val();
        $("#no_transaksi").val('');
        $("#tgl_transaksi").val('');
        if(tipe =='1'){
            $("#no_transaksi").attr("disabled","disabled");
            $("#tgl_transaksi").removeAttr("disabled");
        }else{            
            $("#no_transaksi").removeAttr("disabled");
            $("#tgl_transaksi").attr("disabled","disabled");
        }
        
    });

    $("#btn-save-u").click(function(event) {
        submitForm("insert:all");
    });

//end//
});
function submitForm(tipe) {
    var component = new Array();
      $(".file_upload :input").each(function(i,val){
         if ($(this).attr('disabled') == 'disabled') {
            component.push($(this).attr('id'));  
         };
      });
    console.log("submit event");
    var fd = new FormData(document.getElementById("file_upload"));
    fd.append("method", tipe);
    fd.append("kode_pt", $("#kode_pt").val());
    fd.append("tipe", $("input[id^='optionJenis']:checked").val());
    fd.append("no_transaksi", $("#no_transaksi").val());
    fd.append("tgl_transaksi", $("#tgl_transaksi").val());
    fd.append("nama_modul", $("#nama_modul").val());


    $.ajax({
      url: $("#file_upload").attr('action'),
      type: "POST",
      data: fd,
      processData: false,  // tell jQuery not to process the data
      contentType: false,   // tell jQuery not to set contentType
      success: function(data) // Variable data contains the data we get from serverside
         {   

            if(data == 'true'){
               if (typeof complete_transaction !== 'undefined' && $.isFunction(complete_transaction)) {
                  complete_transaction();
               }
                jAlert('Data berhasil diproses','Warning');
            }else{
               if(data == 'empty'){
                  jAlert('Data dengan no transaksi tersebut tidak ditemukan atau sudah closing','Warning');
               }else if(data.output == 'closed'){
                  jAlert('Data sudah closing','Warning');
               }else{
                  jAlert("Error! "+data.output,"WARNING");
               }

               $.each(component, function( key, value ) {
                  $('#'+value).attr('disabled','disabled');
               });
            }
            $(".backdrop").css("display","none");
            $(".modals").css("display","none");
         },error: function(XMLHttpRequest, textStatus, errorThrown) {
            $.each(component, function( key, value ) {
               $('#'+value).attr('disabled','disabled');
            });
            jAlert("Errors "+errorThrown,'WARNING');
            $(".backdrop").css("display","none");
            $(".modals").css("display","none");
         }
    });
    return false;
}
function load_masking(){
    $('input[id^="qty"]').autoNumeric('init', {aSep: '.', aDec: ','});   
    $('input[id^="total"]').autoNumeric('init', {aSep: '.', aDec: ','});  
}

function reset_text_field(level){
    if (level == '1') {
        $('#kode_pt').val('');
        $('#nama_pt').val('');
    }

    $('#kode_ppb').val('');
    $('#btn-proses').removeAttr('disabled');
}

function add_row(){
    var len = $('#table-body tr:last').closest('tr').attr('index');
    var i = parseInt(len) + 1;
    var jum = parseInt(i)+1;
    var data = ['-','-','-','-','-','0','1'];
    append_table(i,data);

    $('#jml').html('Jumlah Baris :'+jum);
    load_masking();
}

function remove_row(){
    $('input[id^="chk-box"]:checked').closest('tr').remove();
    if ($('input[id^="chk-box"]').closest('table tr').length == 0) {
        reset_data();
    };

    var len = $('#table-body tr').length;
    var jum = parseInt(len);
    $('#jml').html('Jumlah Baris :'+jum);
}

function reset_data(){
    $('#table-body').html("");
    var data = ['-','-','-','-','-','0','1'];
    append_table(0,data);
    $('#jml').html('Jumlah Baris :'+1);
}

function complete_transaction(){
    $('.file_upload :input').not('#btn-batal,#btn-new,button[id^="btn-print"]').attr('disabled','disabled');
    $('#blok-key').show();
    $("button[id^='btn-sync']").each(function(){
        var id = $(this).attr('id');
        update_notlock('#'+id,2);
    });

    $(".primary-key").each(function(){
        var value = $(this).val();
        $(this).next().val(value);
    });
}

function reset_transaction(){

    $('.form-submit :input').not('#btn-proses').removeAttr('disabled');
    $('#blok-key').hide();
    $("button[id^='btn-sync']").each(function(){
        var id = $(this).attr('id');
        update_notlock('#'+id,1);
    });
}

function replicate_hidden(button){
    var value = $(button).closest('tr').find('.primary-key').val();
    $(button).closest('tr').find('.hidden-key').val(value);
}

</script>
<h1 class="page-header">Form Buka Transaksi</h1>
<h5><a href="<?php echo site_url('setup');?>">Setup</a> /Form buka transaksi</h5>
<div class="panel panel-default">
    <div class="panel-heading header-container">
        <div class="row">
            <div class="col-sm-12 col-md-12 col-lg-12 col-xs-12">
                <div class="form-inline">
                    <center>
                        <label style="font-size:24px;" class="header-label">Form Buka Transaksi</label>
                        <div class="form-group">
                            <div id="blok-key" class="col-md-2" <?php if (isset($h_flag) && $h_flag == '2'){echo trim("style='display:block;'");}else{echo trim("style='display:none;'");}?>>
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
        <form role="form" method="POST" action="<?php echo site_url('setup/proses_buka_trans'); ?>" id="file_upload" class="file_upload" name="" sync="sync" enctype="multipart/form-data">
            <!--##-->
            <div id="top-modul">
                <input id="modul" value="trans" style="display:none;"/>
                <input id="h_flag" value="<?php if(isset($h_flag)){ echo $h_flag; }else{ echo '1'; }?>" style="display:none;"/>
                <input id="method" name="method" value="insert:all" style="display:none;"/>
                <input id="u_delete" style="display:none;" value="<?php echo site_url("inventory/trans_ppb"); ?>">
                <input id="user" style="display:none;" value="<?php echo $this->session->userdata['logged_in']['iduser']; ?>">
                <input id="month" style="display:none;" value="<?php echo date("m"); ?>">
                <input id="year" style="display:none;" value="<?php echo  date("Y"); ?>">
            </div>
            <!--##-->  
            <div class="row-fluid">
                <div id="head-modul">
                    <!--TOP LEFT COL-->
                    <div class="row">
                       <div class="col-sm-2 col-md-3 col-lg-2 col-xs-2">
                            <div class="form-group">
                                <label>PT/SITE</label>
                                <div class="input-group custom-search-form">
                                    <input class="form-control" id="kode_pt" name="kode_pt" readonly="readonly" value="<?php if(isset($kode_pt)){ echo $kode_pt; } ?>">

                                    <input class="n_need form-control" id="no_lokasi" style="display:none;">
                                    <span class="input-group-btn">
                                        <button <?php echo $disabled; ?> id="btn-pt" class="btn btn-default btn-modal" type="button" url="<?php echo site_url('accounting/list_site'); ?>" label="PT/SITE" attr-option="1" attr-table="kode_pt#no_lokasi#area#nama_pt#option_level" attr-hidden="no_lokasi#option_level" attr-target="site_list">
                                            <i class="fa fa-chevron-down"></i>
                                        </button>
                                    </span>
                                </div>
                            </div>
                        </div>
                        <div class="col-sm-10 col-md-9 col-lg-4 col-xs-10">
                            <label>&nbsp;</label>
                            <div class="form-group">
                                <input class="n_need form-control" readonly="readonly" id="nama_pt" value="<?php if(isset($site['nama_pt'])){ echo $site['nama_pt']; } ?>">
                            </div>
                        </div>               
                    <!--TOP RIGHT COL--><br>  
                        <div class="col-sm-6 col-md-6 col-lg-6 col-xs-6">
                            <div class="form-inline pembungkus-lokasi" style="float:left;">
                                <label style="color:red;">Tipe : </label>
                                <div class="form-group">
                                <?php 
                                $tipe1 = 'checked';
                                $tipe2 = '';
                                if (isset($tipe)){
                                    if ($tipe == 2) {
                                        $tipe1 = '';
                                        $tipe2 = 'checked';
                                    }
                                }
                                ?>
                                    <label class="radio-inline">
                                        <input <?php echo $disabled; ?> type="radio" name="optionJenis" id="optionJenis1" value="1" <?php echo $tipe1; ?>>Insert
                                    </label>
                                    <label class="radio-inline">
                                        <input <?php echo $disabled; ?> type="radio" name="optionJenis" id="optionJenis2" value="2" <?php echo $tipe2; ?>>Edit
                                    </label>
                                </div>
                            </div>
                        </div>
              
                    </div>         
                        <!--MID COL-->
                        <div class="col-sm-12 col-md-12 col-lg-12 col-xs-12">
                            <div class="row">
                                
                            </div>
                        </div>

                    <!--LEFT COL-->
                    <div class="row">
                        <div class="col-sm-9 col-md-7 col-lg-5 col-xs-9">
                            <label>Nomor Transaksi</label>
                            <input id="no_transaksi" name="no_transaksi" disabled class="form-control"  value="<?php if(isset($no_transaksi)){ echo $no_transaksi; } ?>" >
                        </div>
                        <div class="col-sm-4 col-md-4 col-lg-1 col-xs-4">
                            <div class="form-group">
                                <label>Tanggal</label>
                                <input <?php echo $disabled; ?> id="tgl_transaksi" name="tgl_transaksi" class="form-control datetime" value="<?php if(isset($tgl_transaksi)){ echo $tgl_transaksi; }?>"/>
                            </div>
                        </div>
                        <div class="col-sm-4 col-md-3 col-lg-4 col-xs-4">
                            <div class="form-group">
                                <label>Modul</label>
                                <div class="input-group custom-search-form">
                                    <input class="form-control" id="nama_modul" name="nama_modul" readonly="readonly" value="<?php if(isset($nama_modul)){ echo $nama_modul; } ?>">

                                    <input class="n_need form-control" id="no_lokasi" style="display:none;">
                                    <span class="input-group-btn">
                                        <button <?php echo $disabled; ?> id="btn-pt" class="btn btn-default btn-modal" type="button" url="<?php echo site_url('setup/get_modul'); ?>" label="Modul" attr-table="nama" attr-hidden="" attr-param="jenis=2" attr-target="modul_list">
                                            <i class="fa fa-chevron-down"></i>
                                        </button>
                                    </span>
                                </div>
                            </div>
                        </div>

                    </div>
    
                    <div class="separator">&nbsp;</div>
                    <div class="row">
                         <div class="col-sm-9 col-md-7 col-lg-5 col-xs-9">
                            <label>Dokumen Berita Acara</label>
                            <input type="file" id="file_upload" name="doc" class="form-control"  value="<?php if(isset($doc)){ echo $doc; } ?>" >
                        </div>                        
                    </div>
                </div>
            </div>
            <div class="row">&nbsp;</div>
            
    
        
            <div class="row">&nbsp;</div>
            <div class="row">&nbsp;</div>
            <div class="row button-container">
                <div class="col-sm-9 col-md-8 col-lg-9 col-xs-9">
       <!--              <button <?php echo $disabled; ?> id="btn-add-row" type="button" class="btn btn-primary btn-sm" data-toggle="tooltip" data-placement="top" title="Tambah Baris" style="margin-right:20px;">
                        <p class="fa fa-plus" style="margin:0 0 0px;"></p>
                    </button> -->
           <!--          <button id='btn-print1' type="button" class="btn btn-primary btn-sm" attr-url="<?php echo site_url("inventory/cetak_ppb"); ?>" attr-coloumn="kode_pt#kode_ppb" modul="report#1" style="margin-left:20px;" data-toggle="tooltip" data-placement="top" title="Cetak ke layar">
                        <p class="fa fa-file-text" style="margin:0 0 0px;"></p>
                    </button> -->
                    <button id="btn-new" type="button" class="btn btn-primary btn-sm" url="<?php echo site_url('setup/form_buka_transaksi'); ?>" data-toggle="tooltip" data-placement="top" title="Transaksi baru">
                        <p class="fa fa-pencil" style="margin:0 0 0px;"></p>
                    </button>
            <!--         <button <?php echo $disabled; ?> id="btn-delete" type="button" class="btn btn-danger btn-sm" data-toggle="tooltip" data-placement="top" title="Hapus transaksi" attr-data="#kode_pt,#kode_ppb,#tgl_transaksi" url="<?php echo site_url('inventory/trans_ppb'); ?>">
                        <p class="fa fa-trash-o" style="margin:0 0 0px;"></p>
                    </button> -->
                    <button <?php echo $disabled; ?> id="btn-save-u" toogle="disable" type="button" class="btn btn-primary btn-sm" data-toggle="tooltip" data-placement="top" title="Simpan Semua" attr-coloumn="kode_pt">
                       Buka Transaksi
                    </button>
                </div>
                <div class="col-sm-3 col-md-4 col-lg-3 col-xs-3">
                   <!--  <button <?php echo $disabled; ?> id="btn-hapus" role="long" type="button" class="btn btn-danger btn-sm" style="background-color:#dd4b39;" attr-coloumn="kode_pt" attr-data="#kode_pt,#kode_ppb,#tgl_transaksi">Hapus Detail </button> -->
                    <!-- <button id="btn-batal" role="long" type="button" class="btn btn-warning btn-sm" style="background-color:#C26304;" attr-coloumn="kode_pt" attr-data="#kode_pt,#kode_ppb,#tgl_transaksi">Batal Simpan</button> -->
                </div>
            </div>
    </form>         
    </div>
</div>

<!-- Modal -->
<div class="modal fade" id="global-modal" tabindex="-1" role="dialog" aria-labelledby="global-modal-label" aria-hidden="true">
    <div id="o-width" class="modal-dialog" style="width:680px;">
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
                    <table  class="table table-hover" id="global-sel-id" modal="">
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- /.modal -->