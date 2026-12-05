<script type="text/javascript" src="<?php echo base_url();?>js/crud.js"></script>

<script src="<?php echo base_url();?>js/main/global_modal.js"></script>
<script src="<?php echo base_url();?>js/main/global_component.js"></script>
<style type="text/css">
    div.dataTables_wrapper { min-height: 300px; }
    .textContainer{
        background-color:rgba(0,0,0,0) !important;
        border:none !important;

    }

    .top{
       border-top: none !important;
    }

    .bottom{
        border-bottom: none !important;
    }

</style>
<script>
$(document).ready(function() {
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
                $('#no_lokasi').val($.trim(row[2]))
                $('#global-modal').modal('hide');
            }
        }else if (modal == 'act_list') {
  
            if (typeof row[0] !== "undefined" && $.trim(row[2]) == "5" ) {
                $('#kode_aktivitas').val($.trim(row[0]));
                $('#nama_aktivitas').val($.trim(row[5])+"-"+$.trim(row[1]));
                $('#global-modal').modal('hide');
            }
        }else if (modal.indexOf('list_blok') >= 0) {
            lokasi = $("#nama_lokasi").val();
            if(($.trim(row[3]) =='' || $.trim(row[3])=='-' || $.trim(row[3])=='null') && (lokasi !='BIBITAN')){
                jAlert("Kode blok belum diproses potensi panen pada aplikasi GRL, Proses potensi terlebih dahulu","Warning");
            }else{
                if (typeof row[0] !== "undefined") {
                    var index = modal.replace('list_blok','');
                    var list = new Array();

                    $("input[id^='kode_lokasi']").not('#kode_lokasi'+index).each(function() {
                        var param = $(this).val();
                        list.push(param);
                    });


                    if(jQuery.inArray($.trim(row[0]),list) != -1){
                        jAlert('KODE blok sudah dipakai !','Warning');
                        return false;
                    }

                    $('#kode_lokasi'+index).val($.trim(row[0]));
                    $('#global-modal').modal('hide');
                }
            }
        }
    });    
//end//
});
</script>
<!-- untuk commit -->


<h1 class="page-header">Setup Grup Aktivitas</h1>
<h5><a href="<?php echo site_url('payroll');?>">Payroll</a> / Perencanaan Perawatan</h5>
<div class="panel panel-default">
    <div class="panel-heading">
       <div class="row">
            <div class="col-md-12">
                <div class="form-inline">
                    <center>
                        <label style="font-size:24px;">Perencanaan Perawatan</label>
                        <div class="form-group">
                             <div id="blok-key" class="col-md-2" <?php if (isset($flag) && $flag == '2'){echo trim("style='display:block;'");}else{echo trim("style='display:none;'");}?>>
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
        <form role="form" method="POST" action="<?php echo site_url('payroll/grup_panen_insert'); ?>"  method="POST" class="form-submit" name="" sync="-1">
            <input type="text" id="selectedRow" name="selectedRow" value="0" style="display:none;"/>
            <input type="text" id="urlLoad"  style="display:none;" value="<?php echo site_url("payroll/list_grup_panen"); ?>"/>
            <input type="text" id="urlAktivitas"  style="display:none;" value="<?php echo site_url("accounting/list_aktivitas"); ?>"/>
            <input type="text" id="urlCetak"   style="display:none;" value="<?php echo site_url("accounting/cetak_jurnal_otomatis"); ?>"/>
            <input type="text" id="urlBatal"   style="display:none;" value="<?php echo site_url("payroll/update_flag_grup_panen"); ?>"/>
            <input type="text" id="urlDelete"   style="display:none;" value="<?php echo site_url("payroll/grup_panen_delete_detail"); ?>"/>

          <div class="row">
            <div class="col-sm-2 col-md-3 col-lg-2 col-xs-2">
                <div class="form-group">
                    <label>PT/SITE</label>
                    <div class="input-group custom-search-form">
                        <input class="form-control" id="kode_pt" name="kode_pt" value="" readonly="readonly">
                        <input class="n_need form-control" id="no_lokasi" style="display:none;">
                        <span class="input-group-btn">
                            <buttonid="btn-pt" class="btn btn-default btn-modal" type="button" url="<?php echo site_url('accounting/list_site'); ?>" label="PT/SITE" attr-option="1" attr-table="kode_pt#no_lokasi#area#nama_pt#option_level" attr-hidden="no_lokasi#option_level" attr-target="site_list">
                                <i class="fa fa-chevron-down"></i>
                            </button>
                        </span>
                    </div>
                </div>
            </div>
            <div class="col-sm-10 col-md-9 col-lg-10 col-xs-10">
                <label>&nbsp;</label>
                <div class="form-group">
                    <input class="form-control" readonly="readonly" id="nama_pt" value="">
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-sm-2 col-md-3 col-lg-2 col-xs-2">
                <div class="form-group">
                    <label>Pekerjaan</label>
                    <div class="input-group custom-search-form">
                        <input class="form-control" id="kode_aktivitas" name="kode_aktivitas" value="" readonly="readonly">
                        <input class="n_need form-control" id="no_lokasi" style="display:none;">
                        <span class="input-group-btn">
                            <buttonid="btn-pt" class="btn btn-default btn-modal" type="button" url="<?php echo site_url('accounting/list_aktivitas'); ?>" label="List Aktivitas" attr-option="2" attr-required="#kode_pt" attr-coloumn="kode_pt" attr-table="kode_activity#nama_activity#satuan#level#nilai_hk#nama_akumulasi" attr-hidden="nilai_hk#level#nama_akumulasi"  attr-target="act_list">
                                <i class="fa fa-chevron-down"></i>
                            </button>
                        </span>
                    </div>
                </div>
            </div>
            <div class="col-sm-10 col-md-9 col-lg-10 col-xs-10">
                <label>&nbsp;</label>
                <div class="form-group">
                    <input class="form-control" readonly="readonly" id="nama_aktivitas" value="">
                </div>
            </div>
        </div>
           
            <div class="row">
               
                     
            </div>
            <div class="row">&nbsp;</div>
            <div class="col-md-12" style="margin-top:20px;">
                <div class="backdrop2"></div><div class="modals2"><img src="<?php echo base_url();?>/img/loading.gif" alt="" title="" /></div>
                <div class="row" id="table-row">
                    <table id="fixed-table" class="table table-bordered table-hover"  style="margin-bottom:-5px;">
                        <thead>
                            <tr>
                                <th rowspan="2" style="width:10px;">
                                    <input type="checkbox" id="check-all"/>
                                </th>
                                      
                                <th rowspan="2" >Kode Blok</th>
                                <th colspan="2">Norma</th>
                             
                            </tr>
                            <tr>                           
                                <th>HK</th>
                                <th>HA</th>                             
                            </tr>
                        </thead>
                        <tbody id="tbl-input-row">
                            <tr id="0">
                                <td class="bottom">
                                    <input id="chk-box0" type="checkbox" />
                                </td>
                                <td>
                                    <div class="input-group custom-search-form">
                                        <input readonly id="kode_lokasi0>" name="kode_lokasi[]" class="form-control primary-key" style="width:75px;"  value="">
                                        <span class="input-group-btn">
                                            <button  id="btn-lokasi0" class="btn btn-default btn-modal button-disabled" type="button" url="<?php echo site_url('landclear/list_master_blok'); ?>" label="List Blok"  attr-required="#kode_pt,#nama_lokasi" attr-coloumn="kode_pt#nama_lokasi"  attr-table="kode_blok#bulan_tanam#tahun_tanam#tm#periode_panen#kode#nama"  attr-hidden="periode_panen" attr-target="list_blok0" attr-option="3">
                                                    <i class="fa fa-chevron-down"></i>
                                            </button>
                                        </span>
                                    </div>
                                </td>
                                <td >
                                    <input id="hk0"  class="form-control detail text-right width-100"  name="hk[]" value="">
                                </td>   
                                <td >
                                    <input id="ha0"  class="form-control detail text-right width-100"  name="ha[]" value="">
                                </td>                            
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
            <div class="row">
                <div class="col-md-12 col-lg-12 col-sm-12 col-xs-12">
                    <p id="jml">Jumlah Baris :1</p>
                </div>
            </div>

            <div class="row">
                <div class="col-lg-9 col-md-8">
                    <button id="btn-add-row" type="button" class="btn btn-primary btn-sm "  data-toggle="tooltip" data-placement="top" title="Tambah Baris">
                        <p class="fa fa-plus" style="margin:0 0 0px;"></p>
                    </button>
               <!--      <a id='cetak-action' href="#" style="color:white;" title="Cetak ke layar barang asset">
                        <button  type="button"  class="btn btn-primary btn-sm" >
                            <p class="fa fa-file-text" style="margin:0 0 0px;"></p>
                        </button>
                    </a> -->
                    <!--<button type="button" class="btn btn-primary btn-sm" ><p class="fa fa-print" style="margin:0 0 0px;"></p></button>-->
                    
                    <!--<button id="reset" type="reset" class="btn btn-danger" style="width:100px; margin-left:50%;">&nbsp;Reset </button>-->
                    <button id="btnSimpan" type="button" class="btn btn-primary btn-sm " title="Simpan">
                        <p class="fa fa-save" style="margin:0 0 0px;"></p>
                    </button>
                </div>
                <div class="col-lg-3 col-md-4">
                    <button id="btn-remove-row" type="button" name="input-account" head="input-site-id#input-grup-panen" class="btn btn-danger btn-sm " style="background-color:#dd4b39;" >Hapus Detail </button>
                    
                    <button id="btnBatal" type="button" class="btn btn-warning btn-sm" style="background-color:#C26304;" name="urlBatal#input-site-id#input-grup-panen">Batal Simpan</button>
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
                <input type="text" id="temp-id-perkiraan" style="display:none;" value="" />
                <input type="text" id="temp-id-aktivitas" style="display:none;" value="" />
                <div class="modal-body" style="max-height:420px; overflow-y:auto; cursor:pointer;">
                    <table  class="table table-hover" id="global-sel-id">
                       
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
