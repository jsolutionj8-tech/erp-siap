<!-- untuk commit -->
<!-- Page-Level Demo Scripts - Notifications - Use for reference -->
<script>
var previous;
var penampung = new Array();
// tooltip demo
function reloadJQuery(){
    $('#input-nilai-id').autoNumeric('init', {aSep: '.', aDec: ','});  
}

$(document).ready(function() {
    reloadJQuery();

    $("#btn-site").click(function() {
        showAllrow("global-sel-id");
        var url = '<?php echo site_url("payroll/getSiteList"); ?>';
        ajax_getURL('1',url); 
    });

    $(document).on('click', '#global-sel-id tr' ,function() {
        var row = $(this).find('td').map(function() {
           return $(this).text();
        }).get();

        if (modalTipe == 1) {
            if (typeof row[3] !== "undefined") {
                $('#input-site-id').val($.trim(row[0]));
                $('#input-site-name').val($.trim(row[1]));
                $('#global-modal').modal('hide');
                var site = $('#input-site-id').val();
                var url = '<?php echo site_url("inventory/get_plafond"); ?>/'+site;
                ajax_getURL('2',url); 
            }
        }
    });

    function ajax_getURL(tipe,url,array_data){
        $.ajax({ // ajax call starts
            url: url, // JQuery loads serverside.php
            dataType: 'json', // Choosing a JSON datatype
            data: null,
            success: function(data) // Variable data contains the data we get from serverside
            {       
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
                        jAlert('Site tidak tersedia', 'Warning');
                    }
                }else if (tipe == '2') {
                    var n = data.data.length;
                    if (n != 0) {
                        $.each(data.data, function(i,row){
                            $('#input-nilai-id').autoNumeric('set',$.trim(row.nilai));
                        });
                    }
                }
            }
        });  
    }

    $("#btn-simpan" ).click(function(e) {
        var site = $('#input-site-id').val();
        if (site.length == 0) {
            jAlert("Site belum dipilih","Warning");
        }else{
            $('#tipe').val('all');
            $('.form-submit').trigger('submit',['3','no','no']);  
        } 
    });
//end//
});

function loadInitData(){
    reloadJQuery();
}
</script>

<h1 class="page-header">Plafond Pengadaan</h1>
<h5><a href="<?php echo site_url('inventory');?>">Inventory</a> / Plafond Pengadaan</h5>
<div class="panel panel-default">
    <div class="panel-heading header-container">
        <div class="row">
            <div class="col-sm-12 col-md-12 col-lg-12 col-xs-12">
                <div class="form-inline">
                    <center>
                        <label style="font-size:24px;" class="header-label">Plafond Pengadaan</label>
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
        <form role="form" method="POST" action="<?php echo site_url('inventory/insert_detail_plafond'); ?>"  method="POST" class="form-submit" name="" sync="sync">
            <div class="col-sm-12 col-md-12 col-lg-12 col-xs-12">
                <div class="row">
                    <div class="col-sm-2 col-md-3 col-lg-2 col-xs-2">
                        <div class="form-group">
                            <label>PT/SITE</label>
                            <div class="input-group custom-search-form">
                                <input class="form-control" id="input-site-id" name="input-site-id" value="<?php if(isset($site_id)){ echo $site_id; } ?>" style="cursor:pointer !important; background-color:white !important;" readonly="readonly">
                                <span class="input-group-btn">
                                    <button id="btn-site" class="btn btn-default" type="button">
                                        <i class="fa fa-chevron-down"></i>
                                    </button>
                                </span>
                            </div>
                        </div>
                    </div>
                    <div class="col-sm-10 col-md-9 col-lg-10 col-xs-10">
                        <label>&nbsp;</label>
                        <div class="form-group">
                            <input class="form-control" readonly="readonly" id="input-site-name" value="<?php if(isset($site['nama_pt'])){ echo $site['nama_pt']; } ?>" style="cursor:none !important; background-color:white !important;">
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-sm-8 col-md-8 col-lg-8 col-xs-8">
                        <div class="form-group">
                            <label>NILAI PLAFOND :</label>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-sm-8 col-md-8 col-lg-8 col-xs-8">
                        <div class="form-group">
                            <input class="form-control" id="input-nilai-id" name="input-nilai-id" style="text-align:right;height:80px;font-size:52px;" value="<?php if(!empty($plafond[0]->nilai)){ echo $plafond[0]->nilai; }else{ echo '0';} ?>">
                        </div>
                    </div>
                </div>
                <div class="separator">&nbsp;</div>
                <div class="separator">&nbsp;</div>
                <div class="row">
                    <div class="col-sm-6 col-md-6 col-lg-6 col-xs-6">
                        <button id="btn-simpan" type="button" class="btn btn-primary btn-sm">
                            <p class="fa fa-save" style="margin:0 0 0px;"></p>
                        </button>
                    </div>
                </div>
            </div>
            
            
        </form>         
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