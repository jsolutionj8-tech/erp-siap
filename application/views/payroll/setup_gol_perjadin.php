<script src="<?php echo base_url();?>js/main/global_modal.js"></script>
<script src="<?php echo base_url();?>js/main/global_component.js"></script>
<script src="<?php echo base_url();?>js/main/global_proses.js"></script>
<script>
$(document).ready(function() {
	load_masking();
     });
    $(document).on('click', '#global-sel-id tr' ,function() {
        var row = $(this).find('td').map(function() {
           return $(this).text();
        }).get();

        var modal = $('#global-sel-id').attr('modal');
        if (modal == 'site_list') {
            if (typeof row[0] !== "undefined" && row[1] != "") {
                $('#kode_pt').val($.trim(row[0]));
                get_site_name('<?php echo site_url("accounting/get_accounting_pt_name"); ?>',$.trim(row[0]),$.trim(row[1]));
                $('#no_lokasi').val($.trim(row[2]));
                $('#global-modal').modal('hide');

                var url = '<?php echo site_url("accounting/get_by_pt"); ?>/'+$.trim(row[0]);
                $.ajax({ // ajax call starts
                    type : 'POST',
                    url: url, // JQuery loads serverside.php
                    dataType: 'json', // Choosing a JSON datatype
                    data: null,
                    success: function(data) // Variable data contains the data we get from serverside
                    {   
                        var n = data.data.length;
                        if (n != 0) {
                            $.each(data.data, function(i,row){
                                $('#max_value').val(row.nilai);
                            });
                        }else{
                            $('#max_value').val('0');
                        }
                    }
                
                });
        }
    }
		else if (modal.indexOf('list_dl') >= 0) {
            if (typeof row[0] !== "undefined") {
                var index = modal.replace('list_dl','');
                $('#kode_kelompok'+index).val($.trim(row[0]));
                $('#nama_kelompok'+index).val($.trim(row[1]));
                $('#global-modal').modal('hide');
                load_data();
            }
        } 
		else if (modal.indexOf('listgolongan') >= 0) {
            if (typeof row[0] !== "undefined") {
                var index = modal.replace('listgolongan','');

                var list = new Array();
                $("input[id^='kode_golongan']").each(function() {
                   list.push($(this).val());
                });

                if(jQuery.inArray($.trim(row[0]),list) != -1){
                    jAlert('KODE GOLONGAN SUDAH DIPAKAI!','Warning');
                    return false;
                }

                
                $('#kode_golongan'+index).val($.trim(row[0])).change();
                $('#nama_golongan'+index).val($.trim(row[1]));
                $('#global-modal').modal('hide');
            }
        }
});

function load_data(){
    var kode_kelompok = $('#kode_kelompok').val();
    // debugger;
    var url = '<?php echo site_url("payroll/get_gol_dl"); ?>';
    var param = $.param({ 'kode_kelompok' : kode_kelompok});
    $.ajax({ // ajax call starts
        type: 'POST',
        url: url, // JQuery loads serverside.php
        dataType: 'json', // Choosing a JSON datatype
        data: param,
        success: function(data) // Variable data contains the data we get from serverside
        { 
            var dor     =   new Array;
            var n = data.data.length;
            $('#tbl-input-row').html("");
            if (n != 0) {
                $.each(data.data, function(i,row){
                    var _data = [$.trim(row.kode_gol),
                                    $.trim(row.harga),
                                    $.trim(row.nama_organisasi),
                                    $.trim(row.flag),
                                    ];
                    append_table(i,_data);
                    update_lock('#btn-sync'+i,row.flag);
                    next_lock('#btn-sync'+i,row.flag);
                    load_masking();
                    complete_transaction()
                });
                $('#jml').html('Jumlah Baris :'+n);
            }else{
                jAlert('Data Kosong!','Warning');
                reset_data();
            }
        }
    });
}
function load_masking(){
        $('input[id^="harga"]').autoNumeric('init', {aSep: '.', aDec: ','});    
}
function add_row(){
	var len = $('#tbl-input-row tr:last').closest('tr').attr('index');
    var i = parseInt(len) + 1;
    var jum = parseInt(i)+1;
    var data = ['','0','1','2'];
    append_table(i,data);
    load_masking();
    $('#jml').html('Jumlah Baris :'+jum);
}
function reset_data(){
    $('#tbl-input-row').html("");
    var data = ['','0',''];
	$('#flag').val('1');
    append_table(0,data);
    load_masking();

    $('#jml').html('Jumlah Baris :'+1);
}
function remove_row(){
    $('input[id^="chk-box"]:checked').closest('tr').remove();
    if ($('input[id^="chk-box"]').closest('table tr').length == 0) {
        reset_data();
    };
    var len = $('#tbl-input-row tr').length;
    var jum = parseInt('len');
    $('#jml').html('Jumlah Baris :'+jum);
}
function append_table(index,data){
	     $('#tbl-input-row').append('<tr index="'+index+'">'
               +'<td class    ="bottom">'
                                                       +'<input id    ="chk-box'+index+'" type="checkbox" />'
                                                       +'</td>'
                                                       +'<td class    ="bottom">' 
                                                       +'<button id   ="btn-sync-a'+index+'" type="button" class="btn btn-sync btn-sm detail" >'
                                                       +'<p id        ="sync-a'+index+'" class="fa  fa-rotate-right" style="margin:0 0 0px;"></p>'
                                                       +'<p id        ="de-sync-a'+index+'" class="fa  fa-refresh" style="margin:0 0 0px;display:none;" ></p>'
                                                       +'</button>'
                                                       +'</td>'
                                                        +'<td>'
                                                       +'<div class   ="input-group custom-search-form">'
                                                       +'<input id    ="kode_golongan'+index+'" name="kode_golongan[]" class="primary-key form-control" style="width:150px; display:none;" value="'+data[0]+'">'
                                                      +'<input id    ="kode_hidden'+index+'" name="kode_hidden[]" class="hidden-key form-control" style="display:none;" value="'+data[0]+'">'
                                                        
                                                       +'<input class ="form-control" id="nama_golongan'+index+'" readonly="readonly" style="width:150px;" value="'+data[2]+'">'
                                                       +'<span class  ="input-group-btn">'
                                                       +'<button id   ="btn-gol'+index+'" class="btn btn-default btn-modal button-disabled" type="button" url="<?php echo site_url('payroll/list_kelompok_organisasi'); ?>" label="List Golongan" attr-required="#kode_pt" attr-coloumn="kode_pt" attr-table="kode_organisasi#nama_organisasi" attr-target="listgolongan'+index+'" attr-param="kelompok_organisasi=5">'
                                                       +'<i class     ="fa fa-chevron-down"></i>'
                                                       +'</button>'
                                                       +'</span>'
                                                       +'</div>'
                                                       +'</td>'                      
                                                       +'<td>'
                                                       +'<input id    ="harga'+index+'" name="nilai[]" class="form-control detail currency" style="width:200px;text-align:right" value="'+data[1]+'">'
                                                       +'</td>'
                                
                            +'</tr>');

   
	}
function complete_transaction(){
    $('.form-submit :input').not('button[id^="btn-batal"], :checkbox').attr('disabled','disabled');
    $("input[id^='btn-sync']").each(function(){
        var id = $(this).attr('id');
        update_lock('#'+id,2);
		next_lock('#'+id,2);
    });

    $(".primary-key").each(function(){
        var value = $(this).val();
        $(this).next().val(value);
    });
}
</script>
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
<!-- untuk commit -->
<h1 class="page-header">Setup Golongan Perjadin</h1>
<h5><a href="<?php echo site_url('payroll');?>">Payroll</a> / Setup Golongan Perjadin</h5>
<div class="panel panel-default">
    <div class="panel-heading">
       <div class="row">
            <div class="col-md-12">
                <div class="form-inline">
                    <center>
                        <label style="font-size:24px;">Setup Golongan Perjadin</label>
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
        <form role="form" method="POST" action="<?php echo site_url('payroll/proses_gol_dl'); ?>"  class="form-submit" name="" sync="-1">
        <div id="top-modul">
             <input id="h_flag" value="<?php if(isset($h_flag)){ echo $h_flag; }else{ echo '1'; }?>" style="display:none;"/>
            <input id="method" name="method" value="insert:all" style="display:none;"/>
            <input id="u_delete" style="display:none;" value="<?php echo site_url("spk/trans_ppk"); ?>">
            <input id="user" style="display:none;" value="<?php echo $this->session->userdata['logged_in']['iduser']; ?>">
            </div>
     <div class="row">
                        <div class="col-sm-2 col-md-3 col-lg-2 col-xs-2">
                            <div class="form-group">
                                <label>Kelompok Item DL</label>
                                <div class="input-group custom-search-form">
                                    <input class="form-control" id="kode_kelompok" name="kode_kelompok" value=""  readonly="readonly">
                                    <span class="input-group-btn">
                                        <button id="btn-dl" class="btn btn-default btn-modal" type="button" url="<?php echo site_url('payroll/list_gol_dl'); ?>" label="Kelompok Item DL" attr-table="kode_kelompok#nama_kelompok" attr-target="list_dl">
                                            <i class="fa fa-chevron-down"></i>
                                        </button>
                                    </span>
                                </div>
                            </div>
                        </div>
                        <div class="col-sm-10 col-md-9 col-lg-6 col-xs-10">
                            <label>&nbsp;</label>
                            <div class="form-group">
                                <input class="form-control" readonly="readonly" id="nama_kelompok" value="" name="nama_kelompok">
                            </div>
                        </div>
                    </div>    
          
            <div class="row">                     
            </div>
            <div class="row">&nbsp;</div>
            <div class="col-md-12" style="margin-top:20px;">
                <div class="backdrop"></div><div class="modals"><img src="<?php echo base_url();?>/img/loading.gif" alt="" title="" /></div>
                <div class="row" id="table-row">
                    <table id="fixed-table" class="table table-bordered table-hover"  style="margin-bottom:-5px; width:300px;">
                        <thead>
                            <tr>
                                <th style="width:10px;">
                                    <input type="checkbox" id="check-all"/>
                                </th>
                                <th></th>
                                <th>Golongan</th>
                                <th>Nilai</th>                                
                            </tr>
                        </thead>
                        <tbody id="tbl-input-row">
                            <tr index="0">
                                <td class="bottom">
                                    <input id="chk-box0" type="checkbox" />
                                </td>
                                <td class="bottom"> 
                                    <button id="btn-sync0" type="button" class="btn btn-sync btn-sm detail" >
                                        <p id="sync-a0" class="fa  fa-rotate-right" style="margin:0 0 0px;"></p>
                                        <p id="de-sync-a0" class="fa  fa-refresh" style="margin:0 0 0px;display:none;" ></p>
                                    </button>
                                </td>
                                 <td>
                                    <div class="input-group custom-search-form">
                                        <input id="kode_golongan0" name="kode_golongan[]" class="primary-key form-control" style="width:150px;display:none;">
                                        <input id="kode_hidden0" name="kode_hidden[]" class="hidden-key form-control" style="display:none;">

                                        <input class="form-control" id="nama_golongan0"  readonly="readonly" name="nama_golongan[]" style="width:150px;">
                                        <span class="input-group-btn">
                                             <button id="btn-gol0" class="btn btn-default btn-modal button-disabled" type="button" url="<?php echo site_url('payroll/list_kelompok_organisasi'); ?>" label="List Golongan" attr-required="#kode_pt" attr-coloumn="kode_pt" attr-table="kode_organisasi#nama_organisasi" attr-target="listgolongan0" attr-param="kelompok_organisasi=5">
                                                    <i class="fa fa-chevron-down"></i>
                                            </button>
                                        </span>
                                    </div>
                                </td>                        
                                <td>
                                    <input id="harga0" name="nilai[]" class="form-control detail currency" style="width:200px;text-align:right">
                                </td>
                                
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
            <div class="row">
                <div class="col-md-12">
                    <p id="jml">Jumlah Baris :1</p>
                </div>
            </div>

            <div class="row">
                <div class="col-lg-9 col-md-8">
                    <button id="btn-add-row" type="button" class="btn btn-primary btn-sm "  data-toggle="tooltip" data-placement="top" title="Tambah Baris">
                        <p class="fa fa-plus" style="margin:0 0 0px;"></p>
                    </button>
<!--                <a id='cetak-action' href="#" style="color:white;" title="Cetak ke layar barang asset">
                        <button  type="button"  class="btn btn-primary btn-sm" >
                            <p class="fa fa-file-text" style="margin:0 0 0px;"></p>
                        </button>
                    </a> -->
                    <!--<button type="button" class="btn btn-primary btn-sm" ><p class="fa fa-print" style="margin:0 0 0px;"></p></button>-->
                    
                    <!--<button id="reset" type="reset" class="btn btn-danger" style="width:100px; margin-left:50%;">&nbsp;Reset </button>-->
                    <button id="btn-save" toogle="disable" type="button" class="btn btn-primary btn-sm" data-toggle="tooltip" data-placement="top" title="Simpan Semua">
                        <p class="fa fa-save" style="margin:0 0 0px;"></p>
                    </button>
                </div>
                <div class="col-lg-3 col-md-4">
                    <button id="btn-hapus" role="long" type="button" class="btn btn-danger btn-sm" style="background-color:#dd4b39;" attr-coloumn="kode_kelompok" attr-data="#kode_kelompok">Hapus Detail </button>
                    
                    <button id="btn-batal" type="button" class="btn btn-warning btn-sm" role="long" style="background-color:#C26304;" attr-coloumn="kode_kelompok" attr-data="#kode_kelompok">Batal Simpan</button>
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
<div class="modal fade" id="global-modal" tabindex="-1" role="dialog" aria-labelledby="global-modal-label" aria-hidden="true" modal="">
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
