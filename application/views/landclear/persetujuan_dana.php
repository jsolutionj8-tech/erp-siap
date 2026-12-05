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
    loadDelimiter();
   //load_jquery();
    $("#btn-proses").click(function() {
        var kode_pt = $('#kode_pt').val();
        var reg_id = $('#reg_id').val();
        if (typeof kode_pt === "undefined" || kode_pt.length == 0) {
            jAlert('KODE PT KOSONG!','Warning');
            return false;
        }else if(typeof reg_id === "undefined" || reg_id.length == 0){
            jAlert('Nomor Register Permohonan Kosong!','Warning');
            return false;
        }else{
            var url = '<?php echo site_url("landclear/get_last_ppl"); ?>';
            var param = $.param({ 'kode_pt' : kode_pt });
            $.ajax({ // ajax call starts
                type: 'POST',
                url: url, // JQuery loads serverside.php
                dataType: 'json', // Choosing a JSON datatype
                data: param,
                success: function(data) // Variable data contains the data we get from serverside
                {                   
                    var n = data.data.length;
                    var zero = new Padder(3);
                    var no_akhir = "1";
                    if (n != 0) {
                        $.each(data.data, function(i,row){
                            no_akhir = parseInt(row.no_akhir)+1;
                        });
                    }else{
                        no_akhir = 1;
                    }

                    var zero2 = new Padder(2);
                    var user = zero2.pad($('#user').val());
                    var lokasi = $('input[id^="optionLokasi"]:checked').val();
                    var no_lokasi = $('#no_lokasi').val();
                    var month = $('#month').val();
                    var year = $('#year').val();
                    var full_kode = 'PPL.'+zero.pad(no_akhir)+'/'+kode_pt+'/'+month+'-'+year+'-'+user;
                    $('#nomer-id').val(full_kode);
                    $('#btn-proses').prop('disabled',true);
                    load_data();
                }
            });    
        }
    });

    $(document).on('click', '#global-sel-id tr' ,function() {       
        var row = $(this).find('td').map(function() {
           return $(this).text();
        }).get();
        var modal = $('#global-sel-id').attr('modal');

        if (modal == 'site_list') {
            if (typeof row[0] !== "undefined" && row[1] != "") {
                $('#kode_pt').val($.trim(row[0]));
                $('#reg_id').val("");
                $('#btn-proses').prop('disabled',false);
                $('#nomer-id').val("");
                get_site_name('<?php echo site_url("accounting/get_accounting_pt_name"); ?>',$.trim(row[0]),$.trim(row[1]));
                $('#global-modal').modal('hide');                             
            }
        }else if(modal == 'get_dana_permohonan_list'){         
            if(typeof row[0] !== "undifined" && row[1] != ""){
                $('#reg_id').val($.trim(row[1]));              
                $('#input-date-permohonan').val($.trim(row[2]));              
                $('#global-modal').modal('hide');  
            }
        }else if (modal.indexOf('list_npk') >= 0) {
            if (typeof row[0] !== "undefined") {
                var index = modal.replace('list_npk','');
                $('#kode_npk'+index).val($.trim(row[0]));
                $('#nama_npk'+index).val($.trim(row[1]));
                $('#global-modal').modal('hide');
            }
        }  

    });
//end//
});

function reset_data(){
    $('#tbl-input-setup').html("");

    var data = ['-','-','0','0','0','0','0','0','0','0','-','-','-'];
    append_table(0,data);
    $('#jml').html('Jumlah Baris :'+1);
}

function load_data(){
    var reg_id = $('#reg_id').val();
    //var jenis = $('#input-bagian-id').val();
    data = "reg_id="+reg_id;
    var url = '<?php echo site_url("landclear/getPermohonanDetail"); ?>';

    $.ajax({ // ajax call starts
        type: 'POST',
        url: url, // JQuery loads serverside.php
        dataType: 'json', // Choosing a JSON datatype
        data: data,
        success: function(data) // Variable data contains the data we get from serverside
        { 
            var dor     =   new Array;
            var n = data.data.length;
            if (n != 0) {
                $('#tbl-input-setup').html("");
                $.each(data.data, function(i,row){

                    dor["no_persil"]    = $.trim(row.no_persil);                    
                    dor["nama"]   = $.trim(row.nama);
                    dor["lp_inti"]         = $.trim(row.lp_inti);
                    dor["lp_tdk_layak"]         = $.trim(row.lp_tdk_layak);
                    dor["lp_plasma"]         = $.trim(row.lp_plasma);
                    dor["lp_total"]         = $.trim(row.lp_total);
                    dor["bg_inti"]         = $.trim(row.bg_inti);
                    dor["bg_tdk_layak"]         = $.trim(row.bg_tdk_layak);
                    dor["bg_admin"]         = $.trim(row.bg_admin);
                    dor["bg_total"]         = $.trim(row.bg_total);
                    dor["cost"]         = $.trim(row.cost);         
                    if(row.plafon =='1'){
                        dor["plafon"]   = 'Ya';
                    }else{
                        dor["plafon"]   = 'Tidak';
                    }    
                    dor["plafon"]         = $.trim(row.plafon);
                    dor["ket"]         = $.trim(row.ket);
                    dor["flag"]             = $.trim(row.flag);
                    dor["no_ktp"]       = $.trim(row.no_ktp);
                   

                    var _data = [dor["no_persil"],
                                dor["nama"],
                                dor["lp_inti"],
                                dor["lp_tdk_layak"],
                                dor["lp_plasma"],
                                dor["lp_total"],
                                dor["bg_inti"],                               
                                dor["bg_tdk_layak"],
                                dor["bg_admin"],
                                dor["bg_total"],
                                dor["cost"],
                                dor["plafon"],
                                dor["ket"],
                                dor["flag"],
                                dor["no_ktp"]];
                    
                    append_table(i,_data);
             
                }); 
                $('#jml').html('Jumlah Baris :'+n);
            }else{
                jAlert('Data Kosong!','Warning');
                reset_data();
            }
            loadDelimiter();
            //load_jquery();
        }
    });    
}

function append_table(i,data){
    var input_no_persil = "input-no_persil"+i;
    var input_name = "input-name"+i;
    var input_pl_inti = "input-pl_inti"+i;
    var input_pl_tdk_layak = "input-pl_tdk_layak"+i;
    var input_pl_plasma = "input-pl_plasma"+i;
    var input_pl_total = "input-pl_total"+i;
    var input_bg_inti = "input-bg_inti"+i;
    var input_bg_tdk_layak = "input-bg_tdk_layak"+i;
    var input_bg_admin = "input-bg_admin"+i;
    var input_bg_total = "input-bg_total"+i;
    var input_cost = "input-cost"+i;
    var input_plafon = "input-plafon"+i;
    var input_ket = "input-keterangan"+i;    
    var input_chbox = "chk-box"+i;
    var input_appr = "input-approve"+1;
    var input_ket_gagal_appr = "input-keterangan"+i;
    var input_ktp = "input-ktp_hidden";

    var sync_id = "btn-sync"+i;
    var icon1 = "sync"+i;
    var icon2 = "de-sync"+i;
    var last_id = "input-persil_hidden"+i;

    $('#tbl-input-setup').append('<tr index="'+i+'">'      
        +'<td><center>'+(i+1)+'</center></td>'
        +'<td>'
            +'<input id="'+input_no_persil+'" name="no_persil[]" class="form-control field-container" value="'+data[0]+'" readonly="readonly" style="width:150px" >'
            +'<input id="'+last_id+'" name="last-data[]" value="'+data[0]+'" class="last form-control" style="display:none;">'
        +'</td>'
        +'<td>'
            +'<input id="'+input_name+'" name="nama[]" class="form-control field-container" value="'+data[1]+'" readonly="readonly">'
            +'<input id="'+input_ktp+'" name="ktp_hidden[]" class="form-control field-container" value="'+data[14]+'" style="display:none;" readonly="readonly">'
        +'</td>'
        +'<td>'
            +'<select id="'+input_appr+'" name="approve[]" class="form-control">'
                +'<option value="1">Ya</option>'
                +'<option value="2">Tidak</option>'                
            +'</select>'
        +'</td>'
          +'<td>'
             +'<input id="'+input_ket_gagal_appr+'" name="keterangan[]" class="form-control field-container">'
          +'</td>'
        +'<td>'
            +'<input id="'+input_pl_inti+'" name="pl_inti[]" class="form-control  width-80 text-right" readonly="readonly" type="text" style="text-align:right;" value="'+data[2]+'"/>'
        +'</td>'
        +'<td>'
            +'<input id="'+input_pl_tdk_layak+'" name="pl_tdk_layak[]" class="form-control  width-80" readonly="readonly" type="text" style="text-align:right;" value="'+data[3]+'"/>'
        +'</td>'
        +'<td>'
            +'<input id="'+input_pl_plasma+'" name="pl_plasma[]" class="form-control  width-80r" readonly="readonly" type="text" style="text-align:right;" value="'+data[4]+'"/>'
        +'</td>'
        +'<td>'
            +'<input id="'+input_pl_total+'" name="pl_total[]" class="form-control  width-80" readonly="readonly" type="text" style="text-align:right;" value="'+data[5]+'"/>'
        +'</td>'
        +'<td>'
            +'<input id="'+input_bg_inti+'" name="bg_inti[]" class="form-control  currency width-120" readonly="readonly" type="text" style="text-align:right;" value="'+data[6]+'"/>'
        +'</td>'
        +'<td>'
            +'<input id="'+input_bg_tdk_layak+'" name="bg_tdk_layak[]" class="form-control  currency width-120" readonly="readonly" type="text" style="text-align:right;" value="'+data[7]+'"/>'
        +'</td>'
        +'<td>'
            +'<input id="'+input_bg_admin+'" name="bg_admin[]" class="form-control  currency width-120" readonly="readonly" type="text" style="text-align:right;" value="'+data[8]+'"/>'
        +'</td>'
        +'<td>'
            +'<input id="'+input_bg_total+'" name="bg_total[]" class="form-control  currency width-120" readonly="readonly" type="text" style="text-align:right;" value="'+data[9]+'"/>'
        +'</td>'
        +'<td>'
            +'<input id="'+input_cost+'" name="cost[]" class="form-control  currency width-120" readonly="readonly" type="text" style="text-align:right;" value="'+data[10]+'"/>'
        +'</td>'
        +'<td>'
            +'<input id="'+input_plafon+'" name="plafon[]" class="form-control field-container width-60" readonly="readonly" type="text" style="text-align:right;" value="'+data[11]+'"/>'
        +'</td>'
        +'<td>'
            +'<input id="'+input_ket+'" name="ket[]" class="form-control " readonly="readonly" type="text"  value="'+data[12]+'"/>'
        +'</td>'
    +'</tr> ');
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

<h1 class="page-header">Persetujuan Dana Pembebasan Lahan</h1>

<div class="panel panel-default">
    <div class="panel-heading header-container">
        <div class="row">
            <div class="col-sm-12 col-md-12 col-lg-12 col-xs-12">
                <div class="form-inline">
                    <center>
                        <label style="font-size:24px;" class="header-label"><h2 id="h_label3">Persetujuan Dana Pembebasan Lahan</h2></label>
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
        <form role="form" method="POST" action="<?php echo site_url('landclear/proses_ppl'); ?>" class="form-submit" name="" sync="sync">
        <!--##-->
        <div id="top-modul">
            <input id="modul" style="display:none;" value="trans"/>
            <input id="h_flag" style="display:none;" value="<?php if(isset($h_flag)){ echo $h_flag; }else{ echo '1'; }?>">
            <input id="method" style="display:none;" name="method" value="insert:all" style="display:none;"/>
            <input id="u_delete" style="display:none;" value="<?php echo site_url("spk/trans_ppk"); ?>">
            <input id="user" style="display:none;" value="<?php echo $this->session->userdata['logged_in']['iduser']; ?>">
            <input id="month" style="display:none;" value="<?php echo date("m"); ?>">
            <input id="year" style="display:none;" value="<?php echo  date("Y"); ?>">
        </div>
        <!--##-->   


        <div class="row-fluid">
            <div id="head-modul">
                <!--MIDDLE COL-->
                <div class="col-sm-12 col-md-12 col-lg-12 col-xs-12">
                    <div class="separator">&nbsp;</div>
                    <div class="separator">&nbsp;</div>
                    <div class="row">                        
                            <div class="col-sm-2 col-md-3 col-lg-2 col-xs-2">
                                <div class="form-group">
                                    <label>PT/SITE</label>
                                    <div class="input-group custom-search-form">
                                        <input class="form-control" id="kode_pt" name="kode_pt" value="<?php if(isset($site_id)){ echo $site_id; } ?>" readonly="readonly">
                                        <input class="n_need form-control" id="no_lokasi" style="display:none;">
                                        <span class="input-group-btn">
                                            <button <?php echo $disabled; ?> id="btn-pt" class="btn btn-default btn-modal" type="button" url="<?php echo site_url('accounting/list_site'); ?>" label="PT/SITE" attr-option="1" attr-table="kode_pt#no_lokasi#area#nama_pt#option_level" attr-hidden="no_lokasi#option_level" attr-target="site_list">
                                                <i class="fa fa-chevron-down"></i>
                                            </button>
                                        </span>
                                    </div>
                                </div>
                            </div>
                            <div class="col-sm-10 col-md-9 col-lg-10 col-xs-10">
                                <label>&nbsp;</label>
                                <div class="form-group">
                                    <input class="form-control" readonly="readonly" id="nama_pt" value="<?php if(isset($site['nama_pt'])){ echo $site['nama_pt']; } ?>">
                                </div>
                            </div>                        
                    </div>
                    <div class="separator">&nbsp;</div>
                    <div class="row">
                        <div class="col-sm-8 col-md-5 col-lg-6 col-xs-3">
                            <div class="form-group">
                                <label>Nomer Register Permohonan</label>
                                <div class="input-group custom-search-form">
                                        <input class="form-control" id="reg_id" name="reg_id" value="<?php if(isset($reg_permohonan)){ echo $reg_permohonan; } ?>" readonly="readonly">
                                        <input class="n_need form-control" id="no_lokasi" style="display:none;">
                                        <span class="input-group-btn">
                                            <button <?php echo $disabled; ?> id="btn-pt" class="btn btn-default btn-modal" type="button" url="<?php echo site_url('landclear/get_dana_permohonan_list'); ?>" label="LIST/PERMOHONAN"  attr-table="kode_pt#noreg#tgl" attr-hidden="" attr-target="get_dana_permohonan_list" attr-coloumn="kode_pt" attr-required="#kode_pt" attr-param="tgl_posting = true">
                                                <i class="fa fa-chevron-down"></i>
                                            </button>
                                        </span>
                                    </div>
                            </div>
                        </div>
                         <div class="col-sm-4 col-md-5 col-lg-2 col-xs-5">
                            <div class="form-group">
                                <label>Tanggal Permohonan</label>
                             
                                <input <?php echo $disabled; ?> id="input-date-permohonan" name="input-date-permohonan" class="form-control datetime" readonly="readonly" value="<?php if(isset($tgl_permohonan)){ echo $tgl_permohonan; }else{ echo date('d/m/Y'); }?>"/>

                               
                            </div>
                        </div>
                    </div>
                </div>

                <!--LEFT COL-->
                <div class="col-sm-6 col-md-6 col-lg-6 col-xs-6">                   
                    <div class="separator">&nbsp;</div>
                    <div class="row">
                        <div class="col-sm-5 col-md-5 col-lg-5 col-xs-5">
                            <label>Nomor Register Persetujuan</label>
                            <input id="nomer-id" name="nomer-id" class="form-control" readonly="readonly" value="<?php if(isset($noreg)){ echo $noreg; } ?>" >
                        </div>
                        <div class="col-sm-2 col-md-2 col-lg-2 col-xs-2">
                            <label>&nbsp;</label>


                            <button <?php echo $disabled; ?> id="btn-proses" type="button" class="btn btn-success btn-sm" <?php if(isset($noreg)){ echo 'disabled="disabled"'; } ?>>Proses Noreg </button>

                        </div>                

                    </div>                 
                </div>
                <!--RIGHT COL-->
                <div class="col-sm-6 col-md-6 col-lg-6 col-xs-6">
                    <div class="separator">&nbsp;</div>
                    <div class="row">
                        <div class="col-sm-4 col-md-5 col-lg-4 col-xs-5">
                            <div class="form-group">
                                <label>Tanggal Persetujuan</label>
                                <input <?php echo $disabled; ?> id="input-date" name="input-date" class="form-control datetime" readonly="readonly"value="<?php if(isset($tgl_ppk)){ echo $tgl_ppk; }else{ echo date('d/m/Y'); }?>"/>
                            </div>
                        </div>
                    </div>
                </div>
                <!--MIDDLE COL-->
                <div class="col-sm-12 col-md-12 col-lg-12 col-xs-12">
                    <div class="separator">&nbsp;</div>
                    <div class="separator">&nbsp;</div>
                    
                    <div class="separator">&nbsp;</div>
                </div>
            </div>

        </div>
        <div class="row">&nbsp;</div>
        <div class="col-sm-12 col-md-12 col-lg-12 col-xs-12" style="margin-top:20px;">
            <div class="row table-responsive" id="table-row">
                <table id="table-fixed" class="table table-bordered table-hover"  style="margin-bottom:-5px; width:1900px;">
                    <thead >
                        <tr>  
                            <th rowspan=2 style="vertical-align:middle;" width="50px"><center>No</center></th>                                  
                            <th rowspan=2 style="vertical-align:middle;"><center>Persil</center></th>
                            <th rowspan=2 style="vertical-align:middle;" width="300px"><center>Nama Pemilik</center></th>
                            <th rowspan=2 style="Vertical-align:middle;" width="100px"><center>Approve</center></th>
                            <th rowspan=2 style="Vertical-align:middle;" width="200px"><center>Keterangan</center></th>
                            <th colspan=4><center>Luas Pembebasan</center></th>                            
                            <th colspan=4><center>Biaya GRL</center></th>                            
                            <th rowspan=2 style="vertical-align:middle;"><center>Cost/HA Inti</center></th>
                            <th rowspan=2 style="vertical-align:middle;"><center>Di atas Plafon</center></th>         
                            <th rowspan=2 style="vertical-align:middle;" width="200px"><center>Keterangan</center></th>
                        </tr>
                        <tr>
                            <th style="vertical-align:middle;"><center>Inti</center></th>
                            <th style="vertical-align:middle;"><center>Tidak Layak</center></th>
                            <th style="vertical-align:middle;"><center>Plasma</center></th>
                            <th style="vertical-align:middle;"><center>Total</center></th>
                            <th style="vertical-align:middle;"><center>Inti</center></th>
                            <th style="vertical-align:middle;"><center>Tidak Layak</center></th>
                            <th style="vertical-align:middle;"><center>ADM</center></th>
                            <th style="vertical-align:middle;"><center>Total</center></th>                            
                        </tr>
                    </thead>
                        <tbody id="tbl-input-setup">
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
                                    <center><?php echo ($key+1);?></center>
                                </td>


                                <td> 
                                    <input id="input_no_persil<?php $key;?>" name="no_persil[]" value="<?php echo $value->no_persil; ?>" class="form-control field-container id" style="width:150px" readonly="readonly">
                                    <input id="input-persil_hidden<?php $key; ?>" value="<?php echo $value->no_persil; ?>" class="last form-control" style="display:none;">
                                </td>

                                 <td><input id="input_nama<?php $key;?>" name="nama[]" value="<?php echo $value->nama; ?>" class="form-control field-container" readonly="readonly">
                                </td>
                                 <td>
                                   <select <?php echo $disabled; ?> id="input_approve<?php $key;?>" name="approve[]" value="<?php echo $value->approve; ?>" class="form-control">
                                     <?php 
                                        if($value->approve =="1")
                                            echo '<option value="1">YA</option>';
                                            else
                                            echo '<option value="2">Tidak</option>';
                                     ?>
                                        <option value="1">Ya</option>
                                        <option value="2">Tidak</option>                                        
                                    </select>
                                </td>
                                 <td><input <?php echo $disabled; ?> id="input_keterangan<?php $key;?>" name="keterangan[]" value="<?php echo $value->ket_gagal_appr; ?>"  class="form-control field-container" > </td>
                                <td>
                                    <input id="input-lp_inti<?php $key;?>" name="pl_inti[]" value="<?php echo $value->lp_inti; ?>" class="form-control  width-80 text-right" readonly="readonly">
                                </td>
                                <td>
                                    <input id="input_lp_tdk_layak<?php $key;?>" name="pl_tdk_layak[]" value="<?php echo $value->lp_tdk_layak; ?>" class="form-control  width-80" type="text" style="text-align:right;" readonly="readonly"/>
                                </td>

                                <td>
                                    <input id="input_lp_plasma<?php $key;?>" name="pl_plasma[]" value="<?php echo $value->lp_plasma; ?>" class="form-control  width-80 text-right" readonly="readonly">
                                </td>

                                <td>
                                    <input id="input_lp_total<?php $key;?>" name="pl_total[]" value="<?php echo $value->lp_total; ?>" class="form-control width-80 text-right" readonly="readonly">
                                </td>

                                <td>
                                    <input id="input_bg_inti<?php $key;?>" name="bg_inti[]" value="<?php echo $value->bg_inti; ?>" class="form-control  currency  width-120 text-right" readonly="readonly">
                                </td>
                                <td>
                                    <input id="input_bg_tdk_layak<?php $key;?>" name="bg_tdk_layak[]" value="<?php echo $value->bg_tdk_layak; ?>" class="form-control currency  width-120 text-right" readonly="readonly">
                                </td>
                                <td>
                                    <input id="input_bg_admin<?php $key;?>" name="bg_admin[]" value="<?php echo $value->bg_admin; ?>" class="form-control  currency  width-120 text-right" readonly="readonly">
                                </td>
                                <td>
                                    <input id="input_bg_total<?php $key;?>" name="bg_total[]" value="<?php echo $value->bg_total; ?>" class="form-control  currency  width-120 text-right" readonly="readonly">
                                </td>
                                <td>
                                    <input id="input_cost<?php $key;?>" name="cost[]" value="<?php echo $value->cost; ?>" class="form-control  currency  width-120 text-right" readonly="readonly">
                                </td>
                                <td>
                                    <input id="input_plafon<?php $key;?>" name="plafon[]" value="<?php if($value->plafon === '1'){echo 'Ya';}else{echo'Tidak';} ?>" class="form-control field-container width-60" readonly="readonly">
                                </td>
                                <td>
                                    <input id="input_ket<?php $key;?>" name="ket[]" value="<?php echo $value->ket; ?>" class="form-control " readonly="readonly">
                                </td>


                        </tr>
                         <?php } ?>
                        <?php }else{ ?>
                            <tr>                   
                                                    
                                <td> 
                                    <center>1</center>
                                </td>

                                <td> 
                                    <input id="input-no_persil0"  name="no_persil[]" class="form-control field-container id" readonly="readonly" style="width:150px" >
                                    <input id="input-persil_hidden" name="persil_hidden[]" class="last form-control" style="display:none;">
                                </td>

                                 <td><input id="input-nama0" name="nama[]" class="form-control field-container" readonly="readonly">
                                </td>
                                 <td>
                                   <select id="input-approve" name="approve[]" class="form-control">
                                        <option value="1">Ya</option>
                                        <option value="2">Tidak</option>                                        
                                    </select>
                                </td>
                                 <td><input id="input-keterangan0" name="keterangan0[]" value="-" class="form-control field-container" > </td>
                                <td>
                                    <input id="input-lp_inti0" name="lp_inti[]" class="form-control field-container width-80" readonly="readonly">
                                </td>
                                <td>
                                    <input id="input-lp_tdk_layak0" name="lp_tdk_layak[]" class="form-control field-container width-80" type="text" style="text-align:right;" value="0" readonly="readonly"/>
                                </td>

                                <td>
                                    <input id="input-lp_plasma0" name="lp_plasma[]" class="form-control field-containe width-80r" readonly="readonly">
                                </td>

                                <td>
                                    <input id="input-lp_total0" name="lp_total[]" class="form-control field-container width-80" readonly="readonly">
                                </td>

                                <td>
                                    <input id="input-bg_inti0" name="bg_inti[]" class="form-control field-containe width-120" readonly="readonly">
                                </td>
                                <td>
                                    <input id="input-bg_tdk_layak0" name="bg_tdk_layak[]" class="form-control field-container width-120" readonly="readonly">
                                </td>
                                <td>
                                    <input id="input-bg_admin0" name="bg_admin[]" class="form-control field-container width-120" readonly="readonly">
                                </td>
                                <td>
                                    <input id="input-bg_total0" name="bg_total[]" class="form-control field-container width-120" readonly="readonly">
                                </td>
                                <td>
                                    <input id="input-cost0" name="cost[]" class="form-control field-container width-120" readonly="readonly">
                                </td>
                                <td>
                                    <input id="input-plafon0" name="plafon[]" class="form-control field-container width-60  " readonly="readonly">
                                </td>
                                <td>
                                    <input id="input-ket0" name="ket[]" class="form-control field-container" readonly="readonly">
                                </td>
                                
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
                <div class="col-sm-2 col-md-4 col-lg-2 col-xs-3">
                    <div class="form-group">
                        <label>Disetujui,</label>
                        <div class="input-group custom-search-form">
                            <input <?php echo $disabled; ?> class="form-control" id="kode_npk1" name="kode_npk1" placeholder="NPK" value="<?php if(isset($kode_npk1)){ echo $kode_npk1; } ?>">
                            <span class="input-group-btn">
                                <button <?php echo $disabled; ?> id="btn-npk1" class="btn btn-default btn-modal" type="button" url="<?php echo site_url('payroll/get_biodata_short'); ?>" label="LIST NPK" attr-required="#input-site-id" attr-coloumn="input-site-id" attr-table="no_npk#nama#nama_jabatan" attr-target="list_npk1" attr-param="util_auth=1">
                                    <i class="fa fa-chevron-down"></i>
                                </button>
                            </span>
                        </div>
                        <div class="form-group">
                            <label>&nbsp;</label>
                            <input class="form-control" id="nama_npk1" name="nama_npk1" value="<?php if(isset($nama_npk1)){ echo $nama_npk1; }?>" placeholder="Nama" readonly="readonly">
                        </div>
                    </div>
                </div>
                <div class="col-sm-2 col-md-4 col-lg-2 col-xs-3">
                    <div class="form-group">
                        <label>Disetujui,</label>
                        <div class="input-group custom-search-form">
                            <input <?php echo $disabled; ?> class="form-control" id="kode_npk2" name="kode_npk2" placeholder="NPK" value="<?php if(isset($kode_npk2)){ echo $kode_npk2; }?>">
                            <span class="input-group-btn">
                                <button <?php echo $disabled; ?> id="btn-npk2" class="btn btn-default btn-modal" type="button" url="<?php echo site_url('payroll/get_biodata_short'); ?>" label="LIST NPK" attr-required="#input-site-id" attr-coloumn="input-site-id" attr-table="no_npk#nama#nama_jabatan" attr-target="list_npk2" attr-param="util_auth=1">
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
                <div class="col-sm-2 col-md-4 col-lg-2 col-xs-3">
                    <div class="form-group">
                        <label>Diperiksa,</label>
                        <div class="input-group custom-search-form">
                            <input <?php echo $disabled; ?> class="form-control" id="kode_npk3" name="kode_npk3" placeholder="NPK" value="<?php if(isset($kode_npk3)){ echo $kode_npk3; }?>">
                            <span class="input-group-btn">
                                <button <?php echo $disabled; ?> id="btn-npk3" class="btn btn-default btn-modal" type="button" url="<?php echo site_url('payroll/get_biodata_short'); ?>" label="LIST NPK" attr-required="#input-site-id" attr-coloumn="input-site-id" attr-table="no_npk#nama#nama_jabatan" attr-target="list_npk3" attr-param="util_auth=1">
                                    <i class="fa fa-chevron-down"></i>
                                </button>
                            </span>
                        </div>
                        <div class="form-group">
                            <label>&nbsp;</label>
                            <input class="form-control" id="nama_npk3" name="nama_npk3" value="<?php if(isset($nama_npk3)){ echo $nama_npk3; }?>" placeholder="Nama" readonly="readonly">
                        </div>
                    </div>
                </div>
                <div class="col-sm-2 col-md-4 col-lg-2 col-xs-3">
                    <div class="form-group">
                        <label>Diperiksa,</label>
                        <div class="input-group custom-search-form">
                            <input <?php echo $disabled; ?> class="form-control" id="kode_npk4" name="kode_npk4" placeholder="NPK" value="<?php if(isset($kode_npk4)){ echo $kode_npk4; }?>">
                            <span class="input-group-btn">
                                <button <?php echo $disabled; ?> id="btn-npk4" class="btn btn-default btn-modal" type="button" url="<?php echo site_url('payroll/get_biodata_short'); ?>" label="LIST NPK" attr-required="#input-site-id" attr-coloumn="input-site-id" attr-table="no_npk#nama#nama_jabatan" attr-target="list_npk4" attr-param="util_auth=1">
                                    <i class="fa fa-chevron-down"></i>
                                </button>
                            </span>
                        </div>
                        <div class="form-group">
                            <label>&nbsp;</label>
                            <input class="form-control" id="nama_npk4" name="nama_npk4" value="<?php if(isset($nama_npk4)){ echo $nama_npk4; }?>" placeholder="Nama" readonly="readonly">
                        </div>
                    </div>
                </div>
                <div class="col-sm-2 col-md-4 col-lg-2 col-xs-3">
                    <div class="form-group">
                        <label>Dibuat,</label>
                        <div class="input-group custom-search-form">
                            <input <?php echo $disabled; ?> class="form-control" id="kode_npk5" name="kode_npk5" placeholder="NPK" value="<?php if(isset($kode_npk5)){ echo $kode_npk5; }?>">
                            <span class="input-group-btn">
                                <button <?php echo $disabled; ?> id="btn-npk5" class="btn btn-default btn-modal" type="button" url="<?php echo site_url('payroll/get_biodata_short'); ?>" label="LIST NPK" attr-required="#input-site-id" attr-coloumn="input-site-id" attr-table="no_npk#nama#nama_jabatan" attr-target="list_npk5" attr-param="util_auth=1">
                                    <i class="fa fa-chevron-down"></i>
                                </button>
                            </span>
                        </div>
                        <div class="form-group">
                            <label>&nbsp;</label>
                            <input class="form-control" id="nama_npk5" name="nama_npk5" value="<?php if(isset($nama_npk5)){ echo $nama_npk5; }?>" placeholder="Nama" readonly="readonly">
                        </div>
                    </div>
                </div>
            </div>
        <div class="row">&nbsp;</div>
        <div class="row button-container">
            <div class="col-sm-9 col-md-8 col-lg-9 col-xs-9">
              
       

                <button id="btn-print 
                " attr-url="<?php echo site_url("landclear/cetak_ppl"); ?>" attr-coloumn="kode_pt#nomer-id" modul="report#1" type="button" tipe="1" class="btn btn-primary btn-sm" data-toggle="tooltip" data-placement="top" title="Cetak ke Layar">
                    <p class="fa fa-file-text" style="margin:0 0 0px;"></p>
                </button>
                <button id="btn-new" type="button" class="btn btn-primary btn-sm" url="<?php echo site_url('landclear/trans_persetujuan_dana'); ?>" data-toggle="tooltip" data-placement="top" title="Transaksi baru">
                    <p class="fa fa-pencil" style="margin:0 0 0px;"></p>
                </button>
                <button <?php echo $disabled; ?> id="btn-delete" type="button" class="btn btn-danger btn-sm" data-toggle="tooltip" data-placement="top" title="Hapus transaksi" attr-data = "#kode_pt,#nomer-id,#reg_id" url="<?php echo site_url('landclear/trans_persetujuan_dana'); ?>">
                    <p class="fa fa-trash-o" style="margin:0 0 0px;"></p>
                </button>
                <button <?php echo $disabled; ?> id="btn-save" type="button" class="btn btn-primary btn-sm" data-toggle="tooltip" data-placement="top" title="Simpan transaksi" attr-coloumn="#kode_pt#nomer-id#reg_id" attr-data="#kode_pt,#nomer-id">
                    <p class="fa fa-save" style="margin:0 0 0px;"></p>
                </button>
            </div>
            <div class="col-sm-3 col-md-4 col-lg-3 col-xs-3">                
                <button id="btn-batal" type="button" attr-data="#kode_pt,#nomer-id" class="btn btn-warning btn-sm" style="background-color:#C26304;">Batal Simpan</button>
            </div>
        </div>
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
<!-- /.modal -->