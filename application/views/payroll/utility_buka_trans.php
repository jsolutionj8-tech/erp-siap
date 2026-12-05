<!-- untuk commit -->
<!-- Page-Level Demo Scripts - Notifications - Use for reference -->
<script>
// tooltip dem
$(document).ready(function() {
    $("#input-date").mask("99/99/9999",{placeholder:"dd/mm/yyyy"});
    var table1 = $("#table-fixed").DataTable({
        "scrollY":"250px",
        "scrollX":"0px",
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

    $("#btn-site").click(function() {
        showAllrow("global-sel-id");
        var url = '<?php echo site_url("payroll/getSiteList"); ?>';
        ajax_getURL('1',url); 
    });

    $("#input-site-id").on('change',function() {
        var text = $(this).val();
        if (text.length == 0) {
            $('#input-site-name').val('');
        };
    });


    $("#btn-mandor").click(function() {
        showAllrow("global-sel-id");
        var site_id = $('#input-site-id').val();
        if (site_id.length > 0) {
            var url = '<?php echo site_url("payroll/getKemandoranHeader"); ?>/'+site_id;
            ajax_getURL('2',url); 
        }else{
            jAlert('SITE kosong!','Warning');
        }
    });

    $("#input-mandor-id").on('change',function() {
        var text = $(this).val();
        if (text.length == 0) {
            $('#input-mandor-name').val('');
        };
    });
    
    $("#btn-user").click(function() {
        showAllrow("global-sel-id");
        var url = '<?php echo site_url("payroll/get_user_list"); ?>';
        ajax_getURL('3',url); 
    });

    $("#input-user-id").on('change',function() {
        var text = $(this).val();
        if (text.length == 0) {
            $('#input-user-name').val('');
        };
    });

    $(document).on('click',"button[id^='btn-buka']" ,function() {
        var dataToDelete = [];
        var table = $(this).closest('tr');

        dataToDelete.push({
            kode_pt : $(table).find("td").eq(0).html(),
            npk_mandor : $(table).find("td").eq(2).html(),
            tgl_register :$(table).find("td").eq(4).html()
        });    


        $.ajax({
            type:'POST',
            url:'<?php echo site_url("payroll/edit_trans_open"); ?>',
            data:{"post-form": dataToDelete},
            dataType:'json',
            cache:false,
            success:function(out) {
                loadInitData();
            },
            error:function (xhr,ajaxOptions, thrownError){
                jAlert('Gagal proses data!', 'Warning');
            }
        }); 
    });

    $(document).on('click', '#global-sel-id tr' ,function() {
        var row = $(this).find('td').map(function() {
           return $(this).text();
        }).get();
        /* tipe 
        1=site, 2=mandor
        */
        if (modalTipe == 1) {
            if (typeof row[3] !== "undefined") {
                $('#input-site-id').val($.trim(row[0]));
                $('#input-site-name').val($.trim(row[1]));
                $('#global-modal').modal('hide');
            }
        }else if (modalTipe == 2) {
            if (typeof row[0] !== "undefined") {
                $('#input-mandor-id').val($.trim(row[0]));
                $('#input-mandor-name').val($.trim(row[1]));
                $('#global-modal').modal('hide');
            }
        }else if (modalTipe == 3) {
            if (typeof row[0] !== "undefined") {
                $('#input-user-id').val($.trim(row[0]));
                $('#input-user-name').val($.trim(row[1]));
                $('#global-modal').modal('hide');
            }
        }
    });


    $("#btn-proses").click(function(e) {
        loadInitData();
    });
//end//
});
function loadInitData(){
    var site_id = $('#input-site-id').val();
    var mandor_id = $('#input-mandor-id').val();
    var input_date = $('#input-date').val();
    input_date = input_date.replace(/\//g,'_');
    var pic = $('#input-user-id').val();
    if (mandor_id.length == 0) {
        mandor_id = '-'
    };

    if (input_date.length == 0) {
        input_date = '-'
    };

    if (pic.length == 0) {
        pic = '-'
    };
    var url = '<?php echo site_url("payroll/get_trans_open"); ?>/'+site_id+'/'+mandor_id+'/'+input_date+'/'+pic;
    ajax_getURL('4',url);
}

function ajax_getURL(tipe,url,array_data){
    $.ajax({ // ajax call starts
        url: url, // JQuery loads serverside.php
        dataType: 'json', // Choosing a JSON datatype
        data: null,
        success: function(data) // Variable data contains the data we get from serverside
        {       
            /* tipe 
            1=site, 2=mandor, 3=jenis, 4=kode, 5=nama, 6=proses
            7=pm, 8=ktu, 9=gudang
            */
            var dor     =   new Array;
            if (tipe == '1') {
                var n = data.dataSiteList.length;
                if (n != 0) {
                    $('#global-modal-label').text('PT / SITE.');
                    $('#global-sel-id').html('');
                    $('#global-sel-id').append('<tbody>');
                    var html = "";
                    $.each(data.dataSiteList, function(i,row){
                        dor["kode_pt"]   = $.trim(row.kode_pt);
                        dor["no_lokasi"] = $.trim(row.no_lokasi);
                        dor["area"]      = $.trim(row.area);
                        dor["nama_pt"]   = $.trim(row.nama_pt);
                        dor["option_level"]   = $.trim(row.option_level);

                        if (dor["option_level"] == 0 || dor["option_level"] == 1 || dor["option_level"] == 2){
                            //$('#global-sel-id').append('<tr style="background-color:#dff0d8; cursor:not-allowed;">');
                            html += '<tr style="background-color:#dff0d8; cursor:not-allowed;">';
                        }else{
                           // $('#global-sel-id').append('<tr>');
                            html += '<tr>';
                        }

                        if (dor["option_level"] == 0) {
                            //$('#global-sel-id').append("<td>"+dor["kode_pt"]+" <td>"+dor["nama_pt"]+"</td><td>&nbsp;</td>");
                            html += "<td>"+dor["kode_pt"]+" <td>"+dor["nama_pt"]+"</td><td style='display:none;'>"+dor["no_lokasi"]+"</td>";
                        };
                        
                        if(dor["option_level"] == 1){
                            //$('#global-sel-id').append("<td>"+dor["kode_pt"]+" <td style='padding-left:45px;'>"+dor["nama_pt"]+"</td><td>&nbsp;</td>");
                            html += "<td>"+dor["kode_pt"]+" <td style='padding-left:45px;'>"+dor["nama_pt"]+"</td><td style='display:none;'>"+dor["no_lokasi"]+"</td>";
                        }

                        if(dor["option_level"] == 2){
                            //$('#global-sel-id').append("<td>"+dor["kode_pt"]+"<td style='padding-left:65px;'>"+dor["nama_pt"]+"</td><td>&nbsp;</td>");
                            html += "<td>"+dor["kode_pt"]+"<td style='padding-left:65px;'>"+dor["nama_pt"]+"</td><td style='display:none;'>"+dor["no_lokasi"]+"</td>";
                        }

                        if(dor["option_level"] == 3){
                            //$('#global-sel-id').append("<td>"+dor["kode_pt"]+"<td style='padding-left:85px;'>"+dor["nama_pt"]+"</td><td>&nbsp;</td>");
                            html += "<td>"+dor["kode_pt"]+"<td style='padding-left:85px;'>"+dor["nama_pt"]+"</td><td style='display:none;'>"+dor["no_lokasi"]+"</td><td style='display:none;'>"+dor["option_level"]+"</td>";
                        }
                        //$('#global-sel-id').append('</tr>');
                        html += "</tr>";  
                    });
                    $('#global-sel-id').append(html);
                    $('#global-sel-id').append('</tbody>');
                    $('#global-modal').modal('show');
                    modalTipe = '1';  
                }else{
                    jAlert('Site kosong!', 'Warning');
                }
            }else if(tipe == '2'){
                var n = data.data.length;
                if (n != 0) {
                    $('#global-modal-label').text('Mandor / KEL.');
                    $('#global-sel-id').html('');
                    $('#global-sel-id').append('<tbody>');
                    var html = "";
                    $.each(data.data, function(i,row){
                        dor["no_npk"]    = $.trim(row.no_npk);
                        dor["kode_dept"] = $.trim(row.kode_dept);
                        dor["nama"]      = $.trim(row.nama);
                        dor["status_gaji"]      = $.trim(row.status_gaji);
                        $('#global-sel-id').append('<tr><td>'+dor["no_npk"]+'</td><td>'+dor["nama"]+'</td><td style="display:none;">'+dor["kode_dept"]+'</td><td>'+dor["status_gaji"]+'</td></tr>');
                    });
                    $('#global-sel-id').append('</tbody>');
                    $('#global-modal').modal('show');

                    modalTipe = '2';  
                }else{
                    jAlert('Tidak memiliki Mandor', 'Warning');
                }
            }else if(tipe == '3'){
                var n = data.data.length;
                if (n != 0) {
                    $('#global-modal-label').text('PIC.');
                    $('#global-sel-id').html('');
                    $('#global-sel-id').append('<tbody>');
                    var html = "";
                    $.each(data.data, function(i,row){
                        dor["no_npk"]    = $.trim(row.npk);
                        dor["nama"]    = $.trim(row.nama);
                        $('#global-sel-id').append('<tr><td>'+dor["no_npk"]+'</td><td>'+dor["nama"]+'</td></tr>');
                    });
                    $('#global-sel-id').append('</tbody>');
                    $('#global-modal').modal('show');

                    modalTipe = '3';  
                }else{
                    jAlert('Tidak memiliki PIC', 'Warning');
                }
            }else if(tipe == '4'){
                var n = data.data.length;
                if (n != 0) {
                    $('#tbl-input-row').html('');
                    $.each(data.data, function(i,row){
                        var i = 0;
                        var array_data = [$.trim(row.kode_pt),
                                        $.trim(row.nama_pt),
                                        $.trim(row.npk_mandor),
                                        $.trim(row.nama),
                                        $.trim(row.tgl_register),
                                        '1'];
                        append_table('',i,array_data);
                        
                    });
                    $('#jml').html('Jumlah Baris :'+n);
                }else{
                    resetTableContent();
                }
            }
        }
    });  
}

function append_table(tipe,index,array_data){
    var site_id = array_data[0];
    var site_name = array_data[1];
    var mandor_id = array_data[2];
    var mandor_name = array_data[3];
    var tgl_transaksi = array_data[4];

    $('#tbl-input-row').append('<tr index="'+index+'">'
                                +'<td>'+site_id+'</td>'
                                +'<td>'+site_name+'</td>'
                                +'<td>'+mandor_id+'</td>'
                                +'<td>'+mandor_name+'</td>'
                                +'<td>'+tgl_transaksi+'</td>'
                                +'<td>'
                                    +'<div id="aksi-container" style="text-align:center;">'
                                        +'<button id="btn-buka'+index+'" class="fa fa-unlock"></button>'
                                    +'</div>'
                                +'</td>'
                                +'</tr>');

    if (array_data[5] == '1') {
        $('#aksi-container').css("display","block");
    }else{
        $('#aksi-container').css("display","none");
    }
}

function resetTableContent(){
    var i = 0;
    $('#tbl-input-row').html('');
    var array_data = ['&nbsp;','&nbsp;','&nbsp;','&nbsp;','&nbsp;','0'];
    append_table('',0,array_data);
    $('#jml').html('Jumlah Baris :'+1);
}
</script>
<h1 class="page-header">Buka Transaksi</h1>
<h5><a href="<?php echo site_url('payroll');?>">Payroll</a> /Buka Transaksi</h5>
<div class="panel panel-default">
    <div class="panel-heading header-container">
        <div class="row">
            <div class="col-sm-12 col-md-12 col-lg-12 col-xs-12">
                <div class="form-inline">
                    <center>
                        <label style="font-size:24px;" class="header-label">Buka Transaksi</label>
                        <div class="form-group">
                            <div id="blok-key" class="col-sm-2 col-md-2 col-lg-2 col-xs-2" style="display:none;">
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
            <div class="row-fluid">
                <!--LEFT COL-->
                <div class="col-sm-12 col-md-12 col-lg-12 col-xs-12">
                    <div class="separator">&nbsp;</div>
                    <div class="row">
                        <div class="col-sm-2 col-md-3 col-lg-2 col-xs-2">
                            <label>PT / SITE</label>
                            <div class="input-group custom-search-form">
                                <input class="form-control text-container" id="input-site-id" name="input-site-id" value="">
                                <span class="input-group-btn">
                                    <button id="btn-site" class="btn btn-default" type="button">
                                        <i class="fa fa-chevron-down"></i>
                                    </button>
                                </span>
                            </div>
                        </div>
                        <div class="col-sm-10 col-md-9 col-lg-10 col-xs-10">
                            <label>&nbsp;</label>
                            <div class="form-group">
                                <input class="form-control" readonly="readonly" id="input-site-name" style="cursor:none !important; background-color:white !important;" value="<?php if(isset($site['nama_pt'])){ echo $site['nama_pt']; } ?>">
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-sm-2 col-md-3 col-lg-2 col-xs-2">
                            <label>Mandor</label>
                            <div class="input-group custom-search-form">
                                <input class="form-control" id="input-mandor-id" name="input-mandor-id" value="">
                                <span class="input-group-btn">
                                    <button id="btn-mandor" class="btn btn-default" type="button">
                                        <i class="fa fa-chevron-down"></i>
                                    </button>
                                </span>
                            </div>
                        </div>
                        <div class="col-sm-10 col-md-9 col-lg-10 col-xs-10">
                            <label>&nbsp;</label>
                            <div class="form-group">
                                <input class="form-control" readonly="readonly" id="input-mandor-name" style="cursor:none !important; background-color:white !important;" value="<?php if(isset($site['nama_pt'])){ echo $site['nama_pt']; } ?>">
                            </div>
                        </div>
                    </div>
                    <div class="separator">&nbsp;</div>
                    <div class="row">
                        <div class="col-sm-2 col-md-3 col-lg-2 col-xs-2">
                            <label>PIC</label>
                            <div class="input-group custom-search-form">
                                <input class="form-control" id="input-user-id" name="input-user-id" value="">
                                <span class="input-group-btn">
                                    <button id="btn-user" class="btn btn-default" type="button">
                                        <i class="fa fa-chevron-down"></i>
                                    </button>
                                </span>
                            </div>
                        </div>
                        <div class="col-sm-10 col-md-9 col-lg-10 col-xs-10">
                            <label>&nbsp;</label>
                            <div class="form-group">
                                <input class="form-control" readonly="readonly" id="input-user-name" style="cursor:none !important; background-color:white !important;" value="<?php if(isset($site['nama_pt'])){ echo $site['nama_pt']; } ?>">
                            </div>
                        </div>
                    </div>
                    <div class="separator">&nbsp;</div>
                    <div class="row">
                        <div class="col-sm-4 col-md-3 col-lg-4 col-xs-4">
                            <label>Tanggal Transaksi</label>
                            <input id="input-date" name="input-date" class="form-control" value="<?php if(isset($tgl_required)){ echo $tgl_required; }else{ echo date('d/m/Y'); }?>"/>
                        </div>
                    </div>
                    
                    <div class="separator">&nbsp;</div>
                    <div class="separator">&nbsp;</div>
                    <div class="separator">&nbsp;</div>
                    <div class="row">
                        <div class="col-sm-12 col-md-12 col-lg-12 col-xs-12">
                            <div class="form-group">
                                <button id="btn-proses" type="button" class="btn btn-danger" style="width:100%;">Check Transaksi</button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="row">&nbsp;</div>
            <div class="col-md-12" style="margin-top:20px;margin-left:14px;">
                <div class="row" id="table-row">
                    <table id="table-fixed" class="table table-bordered table-hover"  style="margin-bottom:-5px;">
                        <thead>
                            <tr>
                                <th><p class="width-80">PT. SITE</p></th>
                                <th><p class="width-160">Nama Site</p></th>
                                <th><p class="width-80">Mandor</p></th>
                                <th><p class="width-160">Nama Mandor</p></th>
                                <th><p class="width-160">Tanggal Transaksi</p></th>
                                <th><p class="width-40" style="center">Aksi</p></th>
                            </tr>
                        </thead>
                        <tbody id="tbl-input-row">
                            <tr index="0">
                                <?php 
                                for($i=0;$i<6;$i++){
                                    echo '<td>&nbsp;</td>';
                                } ?>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
            <div class="row">
                <div class="col-md-12">
                    <p id="jml">Jumlah Baris : <?php if (isset($countDetail) && $countDetail > 0) { echo $countDetail; } else { echo '1'; } ?></p>
                </div>
            </div>    
    </div>
</div>

<!-- Modal -->
<div class="modal fade" id="global-modal" tabindex="-1" role="dialog" aria-labelledby="global-modal-label" aria-hidden="true">
    <div class="modal-dialog" style="width:680px;">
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
<!-- /.modal -->