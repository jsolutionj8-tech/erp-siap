<?php 
    $disabled="";
    if (isset($h_flag) && $h_flag == '2'){
        $disabled = "disabled";
    }
    $now = date('d/m/Y');
?>
<!-- untuk commit -->
<!-- Page-Level Demo Scripts - Notifications - Use for reference -->
<script src="<?php echo base_url();?>js/main/global_modal.js"></script>
<script src="<?php echo base_url();?>js/main/global_component.js"></script>
<script src="<?php echo base_url();?>js/main/global_proses.js"></script>
<script type="text/javascript">
    $(document).ready(function () {

        $(document).on('click', '#global-sel-id tr' ,function() {
            var row = $(this).find('td').map(function() {
               return $(this).text();
            }).get();
            var modal = $('#global-sel-id').attr('modal');
            if (modal.indexOf('site_list') >= 0) {
                if (typeof row[0] !== "undefined") {
                    var index = modal.replace('site_list','');
                    $('#kode_pt'+index).val($.trim(row[0]));
                    $('#nama_pt'+index).val($.trim(row[1]));
                    $('#global-modal').modal('hide');
                    $('#no_adj_cuti').val('');
                    $('#btn-proses').prop('disabled',false);
                }
            }else if (modal.indexOf('list_npk') >= 0) {
                if (typeof row[0] !== "undefined") {
                    var index = modal.replace('list_npk','');
                    $('#kode_npk'+index).val($.trim(row[0]));
                    $('#nama_npk'+index).val($.trim(row[1]));
                    $('#jml_cuti'+index).val($.trim(row[3]));
                    $('#global-modal').modal('hide');

                    var tahun = $('#tahun'+index).val();
                    var list = new Array();

                    $("input[id^='kode_npk']").not($('#kode_npk'+index)).each(function() {
                        var param = $(this).val()+tahun;
                        list.push(param);
                    });
                    
                    if(jQuery.inArray($('#kode_npk'+index).val()+tahun,list) != -1) {
                        jAlert('NPK dan tahun sudah dipakai!','Warning');
                        $('#kode_npk'+index).val('');
                        $('#nama_npk'+index).val('');
                        $('#jml_adj'+index).val('0');
                        $('#jml_cuti'+index).val('0');
                        return false;
                    }
                }
            }else if (modal.indexOf('list_tahun') >= 0) {
                if (typeof row[0] !== "undefined") {
                    var index = modal.replace('list_tahun','');
                    $('#tahun'+index).val($.trim(row[0]));
                    $('#global-modal').modal('hide');
                    $('#kode_npk'+index).val('');
                    $('#nama_npk'+index).val('');
                    $('#jml_adj'+index).val('0');
                    $('#jml_cuti'+index).val('0');
                    return false;
                }
            }else if (modal.indexOf('npk_list') >= 0) {
                if (typeof row[0] !== "undefined") {
                    var index = modal.replace('npk_list','');
                    $('#kode_npk'+index).val($.trim(row[0]));
                    $('#nama_npk'+index).val($.trim(row[1]));
                    $('#global-modal').modal('hide');
                }
            }         
        });
 
        $("#btn-proses").click(function() {
            var site_id = $('#kode_pt').val();
            var no_akhir = 0;
            if (typeof site_id === "undefined" || site_id.length == 0) {
                jAlert('KODE PT KOSONG!','Warning');
                return false;
            }else{
                var url = '<?php echo site_url("payroll/get_last_adj_cuti"); ?>/'+site_id;
                $.ajax({ // ajax call starts
                    type : 'POST',
                    url: url, // JQuery loads serverside.php
                    dataType: 'json', // Choosing a JSON datatype
                    data: null,
                    success: function(data) // Variable data contains the data we get from serverside
                    {   
                        var n = data.pcData.length;
                        var zero = new Padder(3);
                        if (n != 0) {
                            $.each(data.pcData, function(i,row){
                                no_akhir = parseInt(row.no_akhir)+1;
                            });
                        }else{
                            no_akhir = 1;
                        }

                        var zero2   = new Padder(2);
                        var user_id = zero2.pad($('#user').val());
                        var site_id = $('#kode_pt').val();
                        var month   = $('#month').val();
                        var year    = $('#year').val();

                        var lokasi    = $('input[id^="optionLokasi"]:checked').val();
                        var full_kode = 'PC.'+zero.pad(no_akhir)+'/'+site_id+'/'+month+'-'+year+'.'+user_id;

                        $('#no_adj_cuti').val(full_kode);
                        $('#btn-proses').prop('disabled',true);
                    }
                });
            }
        });
        
    });

    function add_row(){
        var len = $('#table-body tr:last').closest('tr').attr('index');
        var i = parseInt(len) + 1;

        var _data = ['-','-'];
        append_table(i,_data);

        var jum = parseInt(i)+1;
        $('#jml').html('Jumlah Baris :'+jum);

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

    function reset_transaction() {

        $('.form-submit :input').not('#btn-proses').removeAttr('disabled');
        $('#blok-key').hide();
        $("button[id^='btn-sync']").each(function(){
            var id = $(this).attr('id');
            update_notlock('#'+id,1);
        });
    }

    function reset_data(){
        $('#table-body').html("");
        var _data = ['-','-'];
        append_table(0,_data);

        $('#jml').html('Jumlah Baris :'+1);
    }

    function complete_transaction(){
        $('.form-submit :input').not('#btn-batal,#btn-new,button[id^="btn-print"]').attr('disabled','disabled');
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

    function replicate_hidden(button){
        var value = $(button).closest('tr').find('.primary-key').val();
        $(button).closest('tr').find('.hidden-key').val(value);
    }

    function append_table(index,data){
        $('#table-body').append('<tr index="'+index+'">'
            +'<td>'
                +'<input id="chk-box'+index+'" type="checkbox"/>'
                +'<div id="flag'+index+'" value="" class="flag"></div>'
            +'</td>'
            +'<td>'
                +'<button id="btn-sync'+index+'" type="button" class="btn btn-sync btn-sm" attr-coloumn="kode_pt#kode_npk2#tgl_register#lokasi#status_gaji#kode_npk'+index+'#kode_lokasi'+index+'#kode_tm'+index+'#kode_akt'+index+'" attr-data="#head-modul :input" is-lock="no">'
                    +'<p id="sync'+index+'" class="fa  fa-rotate-right" style="margin:0 0 0px;"></p>'
                    +'<p id="de-sync'+index+'" class="fa  fa-refresh" style="margin:0 0 0px;display:none;" ></p>'
                +'</button>'
            +'</td>'
            +'<td>'
                +'<div class="input-group custom-search-form">'
                    +'<input readonly id="tahun'+index+'" name="tahun[]" class="form-control primary-key" style="width:80px;"  value="0">'
                    +'<input id="kode_hiddena'+index+'" name="kode_hiddena[]" class="hidden-key form-control" value="0" style="display:none;">'
                    +'<span class="input-group-btn">'
                        +'<button id="btn-thn'+index+'" class="btn btn-default btn-modal button-disabled" type="button" attr-required="#kode_pt" attr-coloumn="kode_pt" url="<?php echo site_url('payroll/getTahunCuti'); ?>" label="List Tahun" attr-table="tahun" attr-target="list_tahun'+index+'">'
                                +'<i class="fa fa-chevron-down"></i>'
                        +'</button>'
                    +'</span>'
                +'</div>'
            +'</td>'
            +'<td>'
                +'<div class="input-group custom-search-form">'
                    +'<input readonly id="kode_npk'+index+'" name="kode_npk[]" class="form-control primary-key" style="width:120px;"  value="-">'                    
                    +'<input id="kode_hiddenb'+index+'" name="kode_hiddenb[]" class="hidden-key form-control" value="-" style="display:none;">'
                    +'<span class="input-group-btn">'
                        +'<button id="btn-npk'+index+'" class="btn btn-default btn-modal button-disabled" type="button" attr-required="#kode_pt,#tahun'+index+'" attr-coloumn="kode_pt" url="<?php echo site_url('payroll/get_biodataWithSaldoCuti'); ?>" label="List NPK" attr-table="no_npk#nama#jabatan#jml_saldo" attr-target="list_npk'+index+'">'
                                +'<i class="fa fa-chevron-down"></i>'
                        +'</button>'
                    +'</span>'
                +'</div>'
            +'</td>'
            +'<td><input readonly id="nama_npk'+index+'" name="nama_npk[]" class="form-control" type="text" style="width:318px;" value="-"/></td>'
            +'<td><input readonly id="jml_cuti'+index+'" name="jml_cuti[]" class="form-control" type="text" style="width:80px;" value="0"/></td>'
            +'<td>' 
                +'<div class="form-group" style="width:180px;margin-top:5px;position:relative">'
                    +'<label class="radio-inline">'
                        +'<input type="radio" name="optStatus'+index+'" id="optStatus1" value="1">TAMBAH'
                    +'</label>'
                    +'<label class="radio-inline">'
                        +'<input type="radio" name="optStatus'+index+'" id="optStatus2" value="0" checked>KURANG'
                    +'</label>'
                +'</div>'                                 
            +'</td>'
            +'<td><input id="jml_adj'+index+'" name="jml_adj[]" class="form-control" type="text" style="width:80px;" value="0"/></td>'
        +'</tr>');
    }
</script>
<h1 class="page-header">Transaksi Penyesuaian Cuti</h1>
<h5><a href="<?php echo site_url('payroll');?>">Payroll</a> / <a href="<?php echo site_url('payroll/adj_cuti');?>">List Penyesuaian Cuti</a>/Transaksi Penyesuaian Cuti</h5>
<div class="panel panel-default">
    <div class="panel-heading header-container">
        <div class="row">
            <div class="col-sm-12 col-md-12 col-lg-12 col-xs-12">
                <div class="form-inline">
                    <center>
                        <label style="font-size:24px;" class="header-label">Transaksi Penyesuaian Cuti</label>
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
        <form role="form" method="POST" action="<?php echo site_url('payroll/proses_adj_cuti'); ?>"  method="POST" class="form-submit" name="" sync="sync">
            <!--##-->
            <div id="top-modul">
                <input id="modul" value="trans" style="display:none;"/>
                <input id="h_flag" value="<?php if(isset($h_flag)){ echo $h_flag; }else{ echo '1'; }?>" style="display:none;"/>
                <input id="method" name="method" value="insert:all" style="display:none;"/>
                <input id="u_delete" style="display:none;" value="<?php echo site_url("payroll/trans_surat_benefit"); ?>">
                <input id="user" style="display:none;" value="<?php echo $this->session->userdata['logged_in']['iduser']; ?>">
                <input id="month" style="display:none;" value="<?php echo date("m"); ?>">
                <input id="year" style="display:none;" value="<?php echo  date("Y"); ?>">
                <input type="hidden" id="urlGen" value="<?php echo site_url("payroll/get_lastcutibesar"); ?>">
            </div>
            <!--##-->  
            <div class="row-fluid">
                <div id="head-modul">                
                    <div class="col-sm-12 col-md-12 col-lg-8 col-xs-12">
                        <div class="row">
                            <div class="col-sm-2 col-md-3 col-lg-2 col-xs-2">
                                <div class="form-group">
                                    <label>PT/SITE</label>
                                    <div class="input-group custom-search-form">
                                        <input class="form-control" id="kode_pt" name="kode_pt" readonly="readonly" value="<?php if(isset($kode_pt)){ echo $kode_pt; } ?>">
                                        <span class="input-group-btn">
                                            <button <?php echo $disabled; ?> id="btn-pt" class="btn btn-default btn-modal" type="button" url="<?php echo site_url('accounting/list_site'); ?>" label="PT/SITE" attr-option="1" attr-table="kode_pt#no_lokasi#area#nama_pt#option_level" attr-hidden="no_lokasi#option_level" attr-target="site_list" >
                                                <i class="fa fa-chevron-down"></i>
                                            </button>
                                        </span>
                                    </div>
                                </div>
                            </div>
                            <div class="col-sm-10 col-md-9 col-lg-7 col-xs-10">
                                <label>&nbsp;</label>
                                <div class="form-group">
                                    <input class="form-control" readonly="readonly" id="nama_pt" value="<?php if(isset($site['nama_pt'])){ echo $site_fullname." - ".$site['nama_pt']; } ?>">
                                </div>
                            </div>
                        </div>
                        <div class="separator">&nbsp;</div>
                        <div class="separator">&nbsp;</div>
                    </div>
                    <div class="col-sm-6 col-md-6 col-lg-6 col-xs-6">
                        <div class="row">
                            <div class="col-sm-9 col-md-7 col-lg-9 col-xs-9">
                                <label>Nomor Penyesuaian Cuti.</label>
                                <input id="no_adj_cuti" name="no_adj_cuti" class="form-control" readonly="readonly" value="<?php echo (isset($no_adj_cuti) ? $no_adj_cuti : '') ?>">
                            </div>
                            <div class="col-sm-2 col-md-2 col-lg-2 col-xs-2">
                                <label style="visibility:hidden;">empty&nbsp;</label>
                                <button id="btn-proses" type="button" class="btn btn-success btn-sm proses" <?php if(isset($no_adj_cuti)){ echo 'disabled="disabled"'; } ?> <?php echo $disabled; ?>>Proses No Peny. Cuti </button>
                            </div>
                        </div>
                    </div>
                    <div class="col-sm-12 col-md-12 col-lg-12 col-xs-12">
                        <div class="separator">&nbsp;</div>
                        <div class="separator">&nbsp;</div>
                        <div class="row">
                            <div class="col-sm-12 col-md-12 col-lg-6 col-xs-12">
                                <label>Keterangan</label>
                                <textarea <?php echo $disabled; ?> name="keterangan" class="form-control n_need" rows="4" style="resize: none;height:104px;"><?php if(isset($keterangan)){ echo $keterangan; } ?></textarea>
                            </div>
                        </div>
                        <div class="separator">&nbsp;</div>
                        <div class="separator">&nbsp;</div>
                    </div>

                </div>
            </div>
            <div class="row">&nbsp;</div>
            <div class="row">&nbsp;</div>
            <div class="col-sm-12 col-md-12 col-lg-12" style="margin-top:20px;margin-left:10px">
                <div class="row" id="table-row">
                    
                    <table id="table-fixed" class="table table-bordered table-hover" style="margin-bottom:-5px;width:800px">
                        <thead>
                            <tr>
                                <th style="vertical-align:middle">
                                    <input <?php echo $disabled; ?> type="checkbox" id="check-all-a"/>
                                </th>
                                <th style="vertical-align:middle"></th>
                                <th style="vertical-align:middle">Tahun</th>
                                <th style="vertical-align:middle">NPK</th>
                                <th style="vertical-align:middle">Nama</th>
                                <th style="vertical-align:middle">Jumlah Cuti</th>
                                <th style="width:150px;text-align:center;vertical-align:middle">Status</th>
                                <th style="vertical-align:middle">Jumlah Penyesuaian</th>
                            </tr>
                        </thead>
                        <tbody id="table-body">
                            <?php if (isset($countDetail) && $countDetail > 0) { ?>
                            <?php 
                                foreach ($detail as $key => $value) { 
                                    $flag = $value->flag;
                                    $f1 = "";
                                    $f2 = "display:none;";
                                    $c = 'style="background-color:#CC0000"';
                                    if ($flag == '2') {
                                        $c = 'style="background-color:#009900"';
                                        $f1 = "display:none";
                                        $f2 = "";
                                    }
                            ?>
                            <tr index="<?php echo $key; ?>">
                                <td>
                                    <input <?php echo $disabled; ?> id="chk-box<?php echo $key; ?>" type="checkbox"/>
                                    <div id="flag<?php echo $key; ?>" value="<?php echo $value->flag; ?>" class="flag"></div>
                                </td>
                                <td> 
                                    <button <?php echo $disabled; ?> id="btn-sync<?php echo $key; ?>" type="button" class="btn btn-sync btn-sm" attr-coloumn="kode_pt#no_adj_cuti" attr-data="#head-modul :input" <?php echo $c; ?>>
                                        <p id="sync<?php echo $key; ?>" class="fa  fa-rotate-right" style="margin:0 0 0px;<?php echo $f1; ?>"></p>
                                        <p id="de-sync<?php echo $key; ?>" class="fa  fa-refresh" style="margin:0 0 0px;<?php echo $f2; ?>" ></p>
                                    </button>
                                </td>
                                <td>
                                    <div class="input-group custom-search-form">
                                        <input readonly id="tahun<?php echo $key; ?>" name="tahun[]" class="form-control primary-key" style="width:80px;"  value="<?php echo $value->tahun ?>">
                                        <input id="kode_hiddena<?php echo $key; ?>" name="kode_hiddena[]" class="hidden-key form-control" value="<?php echo $value->tahun; ?>" style="display:none;">
                                        <span class="input-group-btn">
                                            <button <?php echo $disabled; ?> id="btn-thn<?php echo $key; ?>" class="btn btn-default btn-modal button-disabled" type="button" attr-required="#kode_pt" attr-coloumn="kode_pt" url="<?php echo site_url('payroll/getTahunCuti'); ?>" label="List Tahun" attr-table="tahun" attr-target="list_tahun<?php echo $key; ?>">
                                                    <i class="fa fa-chevron-down"></i>
                                            </button>
                                        </span>
                                    </div>
                                </td>
                                <td>
                                    <div class="input-group custom-search-form">
                                        <input readonly id="kode_npk<?php echo $key; ?>" name="kode_npk[]" class="form-control primary-key" style="width:120px;"  value="<?php echo $value->no_npk; ?>">
                                        <input id="kode_hiddenb<?php echo $key; ?>" name="kode_hiddenb[]" class="hidden-key form-control" value="<?php echo $value->no_npk; ?>" style="display:none;">
                                        <span class="input-group-btn">
                                            <button <?php echo $disabled; ?> id="btn-npk<?php echo $key; ?>" class="btn btn-default btn-modal button-disabled" type="button" attr-required="#kode_pt,#tahun<?php echo $key; ?>" attr-coloumn="kode_pt" url="<?php echo site_url('payroll/get_biodataWithSaldoCuti'); ?>" label="List NPK" attr-table="no_npk#nama#jabatan#jml_saldo" attr-target="list_npk<?php echo $key; ?>">
                                                    <i class="fa fa-chevron-down"></i>
                                            </button>
                                        </span>
                                    </div>
                                </td>
                                <td><input readonly id="nama_npk<?php echo $key; ?>" name="nama_npk[]" class="form-control" type="text" style="width:318px;" value="<?php echo $value->nama; ?>"/></td>
                                <td><input readonly id="jml_cuti<?php echo $key; ?>" name="jml_cuti[]" class="form-control" type="text" style="width:80px;" value="<?php echo $value->jml_cuti; ?>"/></td>
                                <td> 
                                    <div class="form-group" style="width:180px;margin-top:5px;position:relative">
                                        <label class="radio-inline">
                                            <input type="radio" name="optStatus<?php echo $key; ?>" id="optStatus1" value="1" <?php echo $disabled; ?> <?php echo ($value->status_adj=='1'?'checked':'');?>>TAMBAH
                                        </label>
                                        <label class="radio-inline">
                                            <input type="radio" name="optStatus<?php echo $key; ?>" id="optStatus2" value="0" <?php echo $disabled; ?> <?php echo ($value->status_adj=='0'?'checked':'');?>>KURANG
                                        </label>
                                    </div>                                 
                                </td>
                                <td><input id="jml_adj<?php echo $key; ?>" name="jml_adj[]" class="form-control" type="text" style="width:80px;" value="<?php echo $value->jml_adj; ?>" <?php echo $disabled; ?>/></td>
                            </tr>   
                            <?php } ?>
                            <?php }else{ ?>
                            <tr index="0">
                                <td>
                                    <input id="chk-box0" type="checkbox"/>
                                    <div id="flag0" value="1" class="flag"></div>
                                </td>
                                <td> 
                                    <button id="btn-sync0" type="button" class="btn btn-sync btn-sm" attr-coloumn="kode_pt#kode_npk2#tgl_register#lokasi#status_gaji#kode_npk0#kode_lokasi0#kode_tm0#kode_akt0" attr-data="#head-modul :input" is-lock="no">
                                        <p id="sync0" class="fa  fa-rotate-right" style="margin:0 0 0px;"></p>
                                        <p id="de-sync0" class="fa  fa-refresh" style="margin:0 0 0px;display:none;" ></p>
                                    </button>
                                </td>
                                <td>
                                    <div class="input-group custom-search-form">
                                        <input readonly id="tahun0" name="tahun[]" class="form-control primary-key" style="width:80px;"  value="0">
                                        <input id="kode_hiddena0" name="kode_hiddena[]" class="hidden-key form-control" value="0" style="display:none;">
                                        <span class="input-group-btn">
                                            <button id="btn-thn0" class="btn btn-default btn-modal button-disabled" type="button" attr-required="#kode_pt" attr-coloumn="kode_pt" url="<?php echo site_url('payroll/getTahunCuti'); ?>" label="List Tahun" attr-table="tahun" attr-target="list_tahun0">
                                                    <i class="fa fa-chevron-down"></i>
                                            </button>
                                        </span>
                                    </div>
                                </td>
                                <td>
                                    <div class="input-group custom-search-form">
                                        <input readonly id="kode_npk0" name="kode_npk[]" class="form-control primary-key" style="width:120px;"  value="-">
                                        <input id="kode_hiddenb0" name="kode_hiddenb[]" class="hidden-key form-control" value="-" style="display:none;">
                                        <span class="input-group-btn">
                                            <button id="btn-npk0" class="btn btn-default btn-modal button-disabled" type="button" attr-required="#kode_pt,#tahun0" attr-coloumn="kode_pt" url="<?php echo site_url('payroll/get_biodataWithSaldoCuti'); ?>" label="List NPK" attr-table="no_npk#nama#jabatan#jml_saldo" attr-target="list_npk0">
                                                    <i class="fa fa-chevron-down"></i>
                                            </button>
                                        </span>
                                    </div>
                                </td>
                                <td><input readonly id="nama_npk0" name="nama_npk[]" class="form-control" type="text" style="width:318px;" value="-"/></td>
                                <td><input readonly id="jml_cuti0" name="jml_cuti[]" class="form-control" type="text" style="width:80px;" value="0"/></td>
                                <td> 
                                    <div class="form-group" style="width:180px;margin-top:5px;position:relative">
                                        <label class="radio-inline">
                                            <input type="radio" name="optStatus0" id="optStatus1" value="1">TAMBAH
                                        </label>
                                        <label class="radio-inline">
                                            <input type="radio" name="optStatus0" id="optStatus2" value="0" checked>KURANG
                                        </label>
                                    </div>                                 
                                </td>
                                <td><input id="jml_adj0" name="jml_adj[]" class="form-control" type="text" style="width:80px;" value="0"/></td>
                            </tr>
                            <?php } ?>
                        </tbody>
                    </table>
                </div>
            </div>
            <div class="row">
                <div class="col-sm-12 col-md-12 col-lg-12 col-xs-12">
                    <p id="jml">Jumlah Baris : <?php if (isset($countDetail) && $countDetail > 0) { echo $countDetail; } else { echo '1'; } ?></p>
                </div>
            </div>
            <div class="row">&nbsp;</div>
            <div class="row lower-container">
            <div class="col-sm-2 col-md-4 col-lg-2 col-xs-2">
                    <div class="form-group">
                        <label>Disetujui,</label>
                        <div class="input-group custom-search-form">
                            <input <?php echo $disabled; ?> class="form-control" id="kode_npk2" name="kode_npk2" placeholder="NPK" value="<?php if(isset($kode_npk2)){ echo $kode_npk2; } ?>">
                            <span class="input-group-btn">
                                <button <?php echo $disabled; ?> id="btn-npk2" class="btn btn-default btn-modal" type="button" url="<?php echo site_url('payroll/get_biodata_short'); ?>" label="LIST NPK" attr-required="#kode_pt" attr-coloumn="kode_pt" attr-table="no_npk#nama#nama_jabatan" attr-target="npk_list2" attr-param="util_auth=1">
                                    <i class="fa fa-chevron-down"></i>
                                </button>
                            </span>
                        </div>
                        <div class="form-group">
                            <label>&nbsp;</label>
                            <input class="form-control" id="nama_npk2" name="nama_npk2" value="<?php if(isset($nama_npk2)){ echo $nama_npk2; }?>" placeholder="Nama" readonly="readonly">
                        </div>
                    </div>
                </div>
                <div class="col-sm-2 col-md-4 col-lg-2 col-xs-2">
                    <div class="form-group">
                        <label>Dibuat oleh,</label>
                        <div class="input-group custom-search-form">
                            <input readonly class="form-control" id="kode_npk1" name="kode_npk1" placeholder="NPK" value="<?php echo (isset($kode_npk1) ? $kode_npk1 : $this->session->userdata['logged_in']['npk']) ?>">
                            <span class="input-group-btn">
                                <button disabled id="btn-npk1" class="btn btn-default btn-modal" type="button" url="<?php echo site_url('payroll/get_biodata_short'); ?>" label="LIST NPK" attr-required="#kode_pt" attr-coloumn="kode_pt" attr-table="no_npk#nama#nama_jabatan" attr-target="npk_list1" attr-param="util_auth=1">
                                    <i class="fa fa-chevron-down"></i>
                                </button>
                            </span>
                        </div>
                        <div class="form-group">
                            <label>&nbsp;</label>
                            <input class="form-control" id="nama_npk1" name="nama_npk1" value="<?php echo (isset($nama_npk1) ? $nama_npk1 : $this->session->userdata['logged_in']['nama']) ?>" placeholder="Nama" readonly="readonly">
                        </div>
                    </div>
                </div>
            </div>
            <div class="row">&nbsp;</div> 
            <div class="row button-container">
                <div class="col-sm-9 col-md-8 col-lg-9 col-xs-9">
                    <button <?php echo $disabled; ?> id="btn-add-row" type="button" class="btn btn-primary btn-sm" data-placement="top" title="Tambah Baris">
                        <p class="fa fa-plus" style="margin:0 0 0px;"></p>
                    </button>
                    <button id='btn-print1' type="button" class="btn btn-primary btn-sm" attr-url="<?php echo site_url("payroll/cetak_adj_cuti"); ?>" attr-coloumn="kode_pt#no_adj_cuti" modul="report#1" style="margin-left:20px;" data-toggle="tooltip" data-placement="top" title="Cetak ke layar">
                        <p class="fa fa-file-text" style="margin:0 0 0px;"></p>
                    </button>
                    <button id="btn-new" type="button" class="btn btn-primary btn-sm" url="<?php echo site_url('payroll/form_adj_cuti'); ?>" data-toggle="tooltip" data-placement="top" title="Transaksi baru">
                        <p class="fa fa-pencil" style="margin:0 0 0px;"></p>
                    </button>
                    <button <?php echo $disabled; ?> id="btn-delete" type="button" class="btn btn-danger btn-sm" data-toggle="tooltip" data-placement="top" title="Hapus transaksi" attr-data="#kode_pt,#no_adj_cuti" url="<?php echo site_url('payroll/form_adj_cuti'); ?>">
                        <p class="fa fa-trash-o" style="margin:0 0 0px;"></p>
                    </button>
                    <button <?php echo $disabled; ?> id="btn-save" toogle="disable" type="button" class="btn btn-primary btn-sm" data-toggle="tooltip" data-placement="top" title="Simpan Semua" attr-coloumn="kode_pt#no_adj_cuti">
                        <p class="fa fa-save" style="margin:0 0 0px;"></p>
                    </button>
                </div>
                <div class="col-sm-3 col-md-4 col-lg-3 col-xs-3">
                    <button <?php echo $disabled; ?> id="btn-hapus" role="long" type="button" class="btn btn-danger btn-sm" style="background-color:#dd4b39;" attr-coloumn="kode_pt" attr-data="#kode_pt,#no_adj_cuti">Hapus Detail </button>
                    <button id="btn-batal" role="long" type="button" class="btn btn-warning btn-sm" style="background-color:#C26304;" attr-coloumn="" attr-data="#kode_pt,#no_adj_cuti">Batal Simpan</button>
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