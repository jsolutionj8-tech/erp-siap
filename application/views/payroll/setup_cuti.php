<!-- untuk commit -->
<!-- Page-Level Demo Scripts - Notifications - Use for reference -->
<script src="<?php echo base_url();?>js/main/global_modal.js"></script>
<script src="<?php echo base_url();?>js/main/global_component.js"></script>
<script src="<?php echo base_url();?>js/main/global_proses.js"></script>
<script>
// tooltip demo

$(document).ready(function() {
    
    $(document).on('click', '#global-sel-id tr' ,function() {
        var row = $(this).find('td').map(function() {
           return $(this).text();
        }).get();

        var modal = $('#global-sel-id').attr('modal');
        if (modal.indexOf('list_site') >= 0) {
            if ( row[4] == "3") {
                $('#kode_pt').val($.trim(row[0]));
                get_site_name('<?php echo site_url("accounting/get_accounting_pt_name"); ?>',$.trim(row[0]),$.trim(row[1]),'nama_pt');
                $('#global-modal').modal('hide');
                load_data();
            }
        }
    });

    $(document).on('click', '#btn-hitung1' ,function() {
        $('#method').val('single');
        var kode_pt = $('#kode_pt').val();
        
        if (kode_pt.length == 0) {
            jAlert('Kode PT tidak boleh Kosong','Warning');
            return false;
        }

        var param = $('#top-modul :input').serialize()+'&'
                 +$('#kode_pt').serialize();

        $.ajax({ // ajax call starts
            type: 'POST',
            url: $('.form-submit').attr('action'), // JQuery loads serverside.php
            dataType: 'json', // Choosing a JSON datatype
            data: param,
            success: function(data) // Variable data contains the data we get from serverside
            { 
                if(data.output == 'true'){
                    jAlert("Data berhasil di proses! ","WARNING");
                    load_data();
                }else{
                    jAlert("Error! "+data.output,"WARNING");
                }          
            },error: function(XMLHttpRequest, textStatus, errorThrown) {
                jAlert("Error "+errorThrown,'WARNING');
                $(".backdrop").css("display","none");
                $(".modals").css("display","none");
            } 
        });    
    });

    $(document).on('click', '#btn-hitung2' ,function() {
        $('#method').val('all');
        var param = $('#top-modul :input').serialize();

        $.ajax({ // ajax call starts
            type: 'POST',
            url: $('.form-submit').attr('action'), // JQuery loads serverside.php
            dataType: 'json', // Choosing a JSON datatype
            data: param,
            success: function(data) // Variable data contains the data we get from serverside
            { 
                if(data.output == 'true'){
                    jAlert("Data berhasil di proses! ","WARNING");
                    reset_data();
                    $('#kode_pt').val('');
                    $('#nama_pt').val('');
                }else{
                    jAlert("Error! "+data.output,"WARNING");
                }          
            },error: function(XMLHttpRequest, textStatus, errorThrown) {
                jAlert("Error "+errorThrown,'WARNING');
                $(".backdrop").css("display","none");
                $(".modals").css("display","none");
            } 
        });    
    });
//end//
});

function reset_data(){
    $('#table-body').html("");
    var data = ['','','','','','0','0','0','0'];
    append_table(0,data);
    $('#jml').html('Jumlah Baris :'+1);
}

function load_data(){
    var kode_pt = $('#kode_pt').val();
    var url = '<?php echo site_url("payroll/list_saldo_cuti"); ?>';
    var param = $.param({ 'kode_pt' : kode_pt });
    $.ajax({ // ajax call starts
        type: 'POST',
        url: url, // JQuery loads serverside.php
        dataType: 'json', // Choosing a JSON datatype
        data: param,
        success: function(data) // Variable data contains the data we get from serverside
        { 
            var dor     =   new Array;
            var n = data.data.length;
            if (n != 0) {
                $('#table-body').html("");

                $.each(data.data, function(i,row){
                    var _data = [row.kode_npk,
                                row.nama,
                                row.tgl_masuk,
                                row.periode_awal,
                                row.periode_akhir,
                                row.saldo_cuti,
                                row.realisasi_cuti,
                                row.status_aktif,
                                row.tipe_cuti];

                    append_table(i,_data);
                }); 
                $('#jml').html('Jumlah Baris :'+n);
            }else{
                jAlert('Data Kosong!','Warning');
                reset_data();
            }
        },error: function(XMLHttpRequest, textStatus, errorThrown) {
            jAlert("Error "+errorThrown,'WARNING');
            $(".backdrop").css("display","none");
            $(".modals").css("display","none");
        } 
    });
}

function append_table(index,data){
    var status = 'Tidak';
    var tipe = "Cuti Tahunan"
    if (data[7] == '1') {
        status = 'Aktif';
    }

    if (data[8] == '1') {
        tipe = 'Cuti Besar';
    }

    $('#table-body').append('<tr index="'+index+'">'
                                +'<td><input readonly="readonly" id="kode_npk'+index+'"  name="kode_npk[]" class="primary-key form-control" style="width:150px;" value="'+data[0]+'"></td>'
                                +'<td><input readonly="readonly" id="nama'+index+'" name="nama[]" class="form-control" style="width:450px;" value="'+data[1]+'"></td>'
                                +'<td><input readonly="readonly" id="tgl_masuk'+index+'" name="tgl_masuk[]" class="form-control centering" style="width:150px;" value="'+data[2]+'"></td>'
                                +'<td><input readonly="readonly" id="periode_awal'+index+'" name="periode_awal[]" class="form-control centering" style="width:150px;" value="'+data[3]+'"></td>'
                                +'<td><input readonly="readonly" id="periode_akhir'+index+'" name="periode_akhir[]" class="form-control centering" style="width:150px;" value="'+data[4]+'"></td>'
                                +'<td><input readonly="readonly" id="saldo_cuti'+index+'" name="saldo_cuti[]" class="form-control number-container" style="width:150px;" value="'+data[5]+'"></td>'
                                +'<td><input readonly="readonly" id="realisasi_cuti'+index+'" name="realisasi_cuti[]" class="form-control number-container" style="width:150px;" value="'+data[6]+'"></td>'
                                +'<td><input readonly="readonly" id="status_cuti'+index+'" name="status_cuti[]" class="form-control centering" style="width:100px;" value="'+status+'"></td>'
                                +'<td><input readonly="readonly" id="tipe_cuti'+index+'" name="tipe_cuti[]" class="form-control centering" style="width:120px;" value="'+tipe+'"></td>'
                            +'</tr>');
}
</script>

<h1 class="page-header">Setup Saldo Cuti</h1>
<h5><a href="<?php echo site_url('payroll');?>">Payroll</a> / Setup Saldo Cuti</h5>
<div class="panel panel-default">
    <div class="panel-heading header-container">
        <div class="row">
            <div class="col-sm-12 col-md-12 col-lg-12 col-xs-12">
                <div class="form-inline">
                    <center>
                        <label style="font-size:24px;" class="header-label">Setup Saldo Cuti</label>
                    </center>
                </div>
            </div>
        </div>
    </div>
    <div class="panel-body">
        <div class="backdrop"></div><div class="modals"><img src="<?php echo base_url();?>/img/loading.gif" alt="" title="" /></div>
        <form role="form" method="POST" action="<?php echo site_url('payroll/proses_saldo_cuti'); ?>"  method="POST" class="form-submit" name="" sync="sync">
            <!--##-->
            <div id="top-modul">
                <input id="modul" value="setup" style="display:none;"/>
                <input id="h_flag" value="1" style="display:none;"/>
                <input id="method" name="method" value="insert:all" style="display:none;"/>
            </div>
            <!--##-->
            <div class="row-fluid">
                <!--LEFT COL-->
                <div class="col-sm-6 col-md-6 col-lg-6 col-xs-6">
                    <div class="row">
                        <div class="col-sm-2 col-md-3 col-lg-3 col-xs-3">
                            <div class="form-group">
                                <label>PT.</label>
                                <div class="input-group custom-search-form">
                                    <input class="form-control" id="kode_pt" name="kode_pt" value="<?php if(isset($kode_pt)){ echo $kode_pt; } ?>" readonly="readonly">
                                    <span class="input-group-btn">
                                        <button <?php if(isset($kode_sk)){ echo 'disabled="disabled"'; } ?> id="btn-pt" class="btn btn-default btn-modal" type="button" url="<?php echo site_url('accounting/list_site'); ?>" label="PT/SITE" attr-option="1" attr-table="kode_pt#no_lokasi#area#nama_pt#option_level" attr-hidden="no_lokasi#option_level" attr-target="list_site1">
                                            <i class="fa fa-chevron-down"></i>
                                        </button>
                                    </span>
                                </div>
                            </div>
                        </div>
                        <div class="col-sm-10 col-md-9 col-lg-9 col-xs-9">
                            <label>&nbsp;</label>
                            <div class="form-group">
                                <input class="form-control n_need" readonly="readonly" id="nama_pt" value="<?php if(isset($site_lama['nama_pt'])){ echo trim($site_fullname_lama)." - ".$site_lama['nama_pt']; } ?>">
                            </div>
                        </div>
                    </div>
                </div>
            </div>


            <div class="row">&nbsp;</div>
            <div class="col-sm-12 col-md-12 col-lg-12 col-xs-12" style="margin-top:20px;">
                <div class="row" id="table-row">
                    <table id="table-fixed" class="table table-bordered table-hover"  style="margin-bottom:-5px;">
                        <thead>
                            <tr>
                                <th>NPK</th>
                                <th>Nama</th>
                                <th class="centering">Tanggal Masuk</th>
                                <th class="centering">Periode Awal</th>
                                <th class="centering">Periode Akhir</th>
                                <th>Saldo Cuti</th>
                                <th>Realisasi Cuti</th>
                                <th>Status Aktif</th>
                                <th>Tipe Cuti</th>
                            </tr>
                        </thead>
                        <tbody id="table-body">
                        
                            <tr index="0">
                                <td><input readonly="readonly" id="kode_npk0"  name="kode_npk[]" class="primary-key form-control" style="width:150px;"></td>
                                <td><input readonly="readonly" id="nama0" name="nama[]" class="form-control" style="width:450px;"></td>
                                <td><input readonly="readonly" id="tgl_masuk0" name="tgl_masuk[]" class="form-control centering" style="width:150px;"></td>
                                <td><input readonly="readonly" id="periode_awal0" name="periode_awal[]" class="form-control centering" style="width:150px;"></td>
                                <td><input readonly="readonly" id="periode_akhir0" name="periode_akhir[]" class="form-control centering" style="width:150px;"></td>
                                <td><input readonly="readonly" id="saldo_cuti0" name="saldo_cuti[]" class="form-control number-container" style="width:150px;" value="0"></td>
                                <td><input readonly="readonly" id="realisasi_cuti0" name="realisasi_cuti[]" class="form-control number-container" style="width:150px;" value="0"></td>
                                <td><input readonly="readonly" id="status_cuti0" name="status_cuti[]" class="form-control centering" style="width:100px;" value="Tidak"></td>
                                <td><input readonly="readonly" id="tipe_cuti0" name="tipe_cuti[]" class="form-control centering" style="width:120px;" value="Cuti Tahunan"></td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
            <div class="row">
                <div class="col-sm-12 col-md-12 col-lg-12 col-xs-12">
                    <p id="jml">Jumlah Baris :1</p>
                </div>
            </div>
            <div class="row">
                <div class="col-sm-9 col-md-8 col-lg-9 col-xs-9">
                    <button id='btn-print1' type="button" class="btn btn-primary btn-sm" attr-url="<?php echo site_url("payroll/cetak_saldo_cuti"); ?>" attr-coloumn="kode_pt" modul="report#1" data-toggle="tooltip" data-placement="top">
                        <p class="fa fa-file-text" style="margin:0 0 0px;"></p>
                    </button>
                    <button id="btn-hitung1" role="long" type="button" class="btn btn-danger btn-sm" style="background-color:#dd4b39;" attr-data="#kode_pt">Hitung Cuti </button>
                    <button id="btn-hitung2" role="long" type="button" class="btn btn-danger btn-sm" style="background-color:#E36B09;" attr-data="#kode_pt">Hitung Cuti Semua PT</button>
                </div>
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