<script>
$(document).ready(function() {

   $(document).on('click',"button[id^='btn-bulan']" ,function() {
        $('#global-modal-label').text('PILAHAN BULAN');
        $('#global-sel-id').html('');
        $('#global-sel-id').append('<tbody>');
        var nama = ['JANUARI','FEBRUARI','MARET','APRIL','MEI','JUNI','JULI','AGUSTUS','SEPTEMBER','OKTOBER','NOVEMBER','DESEMBER'];
        for (var i = 1; i <= 12; i++) {
            $('#global-sel-id').append('<tr><td>0'+i+'</td><td>'+nama[i-1]+'</td></tr>');
        };
        $('#global-sel-id').append('</tbody>');

        $('#global-sel-id').attr('modal','bulan_list');
        $('#global-modal').modal('show');
    });


    $(document).on('click', '#global-sel-id tr' ,function() {
        var row = $(this).find('td').map(function() {
           return $(this).text();
        }).get();
        var modal = $('#global-sel-id').attr('modal');
        if (modal == 'site_list') {
            if (typeof row[3] !== "undefined") {
                $('#kode_pt').val($.trim(row[0]));
                $('#nama_pt').val($.trim(row[1]));
                no_lokasi = $.trim(row[2]);
                $('#global-modal').modal('hide');
            }
        } else if (modal == 'bulan_list') {
            if (typeof row[0] !== "undefined") {
                $('#bulan').val($.trim(row[0]));
                $('#global-modal').modal('hide');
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

    $(document).on('click', '#btn_generate_grafik', function() {
        

        var kode_pt    = $('#kode_pt').val();

        if(kode_pt == '') {
            jAlert('Kode PT Tidak Boleh Kosong !','Warning');
            return false;
        } else {
            $("#jenis").val("1");
            var form_data = $('#form_grafik').serializeArray();

            $.ajax({
                type: "POST",
                url: "<?php echo site_url('dashboard/cetak_output_pemanen_grafik') ?>",
                dataType: "json",
                data: form_data
            })
                .done(function(result) {
                    if(result.length > 0) {
                        $('.grafik').fadeIn( "slow" );
                        graph(result);    
                    } else {
                        jAlert('Data Kosong !','Warning');
                        graph(result);
                        $('.grafik').fadeOut( "slow" );
                    }
         
                $('.tabel').fadeOut( "slow" );    
            });

            $("#jenis").val("2");
            var form_data = $('#form_grafik').serializeArray();

             $.ajax({
                type: "POST",
                url: "<?php echo site_url('dashboard/cetak_output_pemanen_grafik') ?>",
                dataType: "json",
                data: form_data
            })
                .done(function(result) {
                    if(result.length > 0) {
                        $('.grafik2').fadeIn( "slow" );
                        graph2(result);    
                    } else {
                        jAlert('Data Kosong !','Warning');
                        graph2(result);
                        $('.grafik2').fadeOut( "slow" );
                    }
                $(".backdrop").hide();
                $(".modals").hide(); 
                $('.tabel').fadeOut( "slow" );    
            });
        }
    });

var graph = function(data) {
    var chart = AmCharts.makeChart("chartdiv", {
    "theme": "light",
    "type": "serial",
    "marginRight": 80,
    "autoMarginOffset": 20,
    "marginTop":20,
    "dataProvider": data,
    "valueAxes": [{
        "id": "v1",
        "axisColor": "#FF6600",
        "axisThickness": 2,
        "gridAlpha": 0,
        "axisAlpha": 1,
        "offset": 20,
        "position": "left"
    }],
    "graphs": [{
        "valueAxis": "v1",
        "useNegativeColorIfDown": true,
        "balloonText": "[[category]]<br><b>output: [[value]]</b>",
        "bullet": "round",
        "bulletBorderAlpha": 1,
        "bulletBorderColor": "#FFFFFF",
        "hideBulletsCount": 50,
        "lineThickness": 2,
        "lineColor": "#FFA500",
        "negativeLineColor": "#FFA500",
        "valueField": "nilai_y",
        "title" : "Janjang"
    }],
    "chartScrollbar": {
        "scrollbarHeight": 5,
        "backgroundAlpha": 0.1,
        "backgroundColor": "#868686",
        "selectedBackgroundColor": "#67b7dc",
        "selectedBackgroundAlpha": 1
    },
    "chartCursor": {
        "valueLineEnabled": true,
        "valueLineBalloonEnabled": true
    },
    "categoryField": "nilai_x",
    "categoryAxis": {
        "axisAlpha": 0,
        "minHorizontalGap": 60
    },
    "export": {
        "enabled": true,
        "fileName": "Grafik"
    },
    "allLabels": [{
    "text": "Hari Ke-",
    "x": "!790",
    "y": "!20",
    "width": "50%",
    "size": 15,
    "bold": true,
    "align": "right"
  }, {
    "text": "Janjang / HK",
    "rotation": 270,
    "x": "3",
    "y": "200",
    "width": "50%",
    "size": 15,
    "bold": true,
    "align": "right"
  }]
});
}

var graph2 = function(data) {
    var chart = AmCharts.makeChart("chartdiv2", {
    "theme": "light",
    "type": "serial",
    "dataProvider": data,
    "valueAxes": [{
        "title": ""
    }],
    "graphs": [{
        "balloonText": "output in [[category]]:[[value]]",
        "fillAlphas": 1,
        "lineAlpha": 0.2,
        "title": "output",
        "type": "column",
        "valueField": "nilai_y"
    }],
    "depth3D": 0,
    "angle": 30,
    "rotate": true,
    "categoryField": "nilai_x",
    "categoryAxis": {
        "gridPosition": "start",
        "fillAlpha": 0.05,
        "position": "left"
    },
    "export": {
        "enabled": true,
        "fileName": "Grafik"
    }
});
}

});


</script>
<script src="<?php echo base_url();?>js/main/global_modal.js"></script>
<script src="<?php echo base_url();?>js/main/global_component.js"></script>
<script src="<?php echo base_url();?>js/main/global_proses.js"></script>

<script src="<?php echo base_url();?>vendors/amcharts/amcharts.js"></script>
<script src="<?php echo base_url();?>vendors/amcharts/plugins/responsive/responsive.min.js"></script>
<script src="<?php echo base_url();?>vendors/amcharts/serial.js"></script>
<script src="<?php echo base_url();?>vendors/amcharts/pie.js"></script>
<script src="<?php echo base_url();?>vendors/amcharts/themes/light.js"></script>
<script src="<?php echo base_url();?>vendors/amcharts/plugins/export/export.min.js"></script>

<link  type="text/css" href="<?php echo base_url();?>vendors/amcharts/plugins/export/export.css" rel="stylesheet">

<style>
    #chartdiv {
      width: 100%;
      height: 500px;
    }

    #chartdiv2 {
      width: 100%;
      height: 1000px;
    }

    .amcharts-export-menu-top-right {
      top: 10px;
      right: 0;
    }
</style>
<!-- untuk commit -->
<!-- Page-Level Demo Scripts - Notifications - Use for reference -->
<h1 class="page-header">Grafik</h1>
<h5><a href="<?php echo site_url('dashboard');?>">Dashboard</a> / Grafik</h5>
<div class="panel panel-default">
    <div class="panel-heading">
        <div class="row">
            <div class="col-sm-12 col-md-12 col-lg-12 col-xs-12">
                <div class="form-inline">
                    <center>
                        <label class="title"></label>
                    </center>
                </div>
            </div>
        </div>
    </div>
    <div class="panel-body">
        <div class="backdrop"></div><div class="modals"><img src="<?php echo base_url();?>/img/loading.gif" alt="" title="" /></div>
        <form role="form" method="POST" action="<?php echo site_url('dashboard/cetak_output_pemanen'); ?>"  method="POST" target="_blank" class="report_form" id="form_grafik">
            <input type="hidden" id="jenis" name="jenis" value='1'>
            <div class="row-fluid">
                <!--TOP COL-->
                <div class="col-sm-12 col-md-12 col-lg-12 col-xs-12">
                    <div class="row">
                        <div class="col-sm-4 col-md-4 col-lg-2 col-xs-4">
                            <label>PT / SITE</label>
                            <div class="input-group custom-search-form">
                                <input class="form-control" readonly="readonly" id="kode_pt" name="kode_pt">
                                <span class="input-group-btn">
                                    <button id="btn-site" class="btn btn-default btn-modal" type="button" url="<?php echo site_url('accounting/list_site'); ?>" label="PT/SITE" attr-option="1" attr-table="kode_pt#no_lokasi#area#nama_pt#option_level" attr-hidden="no_lokasi#option_level" attr-target="site_list" >
                                        <i class="fa fa-chevron-down"></i>
                                    </button>
                                </span>
                            </div>
                        </div>
                        <div class="col-sm-8 col-md-8 col-lg-6 col-xs-8">
                            <label>&nbsp;</label>
                            <div class="form-group">
                                <input class="form-control" readonly="readonly" id="nama_pt">
                            </div>
                        </div>
                    </div>
                    <div class="separator">&nbsp;</div>
                    <div class="row">
                        <div class="col-sm-4 col-md-4 col-lg-2 col-xs-4">
                            <label>PT / SITE</label>
                            <div class="input-group custom-search-form">
                                <input  class="form-control" id="kode_npk1" name="kode_npk1" placeholder="NPK" value="">
                                <span class="input-group-btn">
                                    <button  id="btn-npk1" class="btn btn-default btn-modal" type="button" url="<?php echo site_url('payroll/get_biodata_short'); ?>" label="LIST NPK" attr-required="#kode_pt" attr-coloumn="kode_pt" attr-table="no_npk#nama#nama_jabatan" attr-target="npk_list1" attr-param="util_auth=1">
                                        <i class="fa fa-chevron-down"></i>
                                    </button>
                                </span>
                            </div>
                        </div>
                        <div class="col-sm-8 col-md-8 col-lg-6 col-xs-8">
                            <label>&nbsp;</label>
                            <div class="form-group">
                               <input class="form-control" id="nama_npk1" name="nama_npk1" value="" placeholder="Nama" readonly="readonly">
                            </div>
                        </div>
                    </div>
                    <div class="separator">&nbsp;</div>
                    <div class="row">
                        <div class="col-sm-4 col-md-4 col-lg-2 col-xs-4">
                  
                            <div class="form-group">
                            <label>Afdeling</label>
                            <select class="form-control" name="afdelling" id='afdelling'>
                                <option value="" selected>Seluruh Afdelling</value>
                                <?php foreach ($afdelling as $row){ 
                                        if ($row->afdelling == '01'){
                                        ?>
                                            <option value="<?php echo $row->afdelling;?>" ><?php echo $row->afdelling;?></option>
                                        <?php        
                                        }else{
                                        ?>
                                            <option value="<?php echo $row->afdelling;?>" ><?php echo $row->afdelling;?></option>
                                        <?php   
                                        }
                                    ?>
                                   
                                <?php } ?>
                            </select>
                        </div>
                        </div>
                        <div class="row p_mingguan" >
                        <div class="col-sm-4 col-md-2 col-lg-2 col-xs-4">
                            <div class="form-group">
                                <label>Bulan.</label>
                                <div class="input-group custom-search-form">
                                    <input class="form-control" id="bulan" name="periode_bulan" readonly="readonly" value="<?php echo  date("m"); ?>">
                                    <span class="input-group-btn">
                                        <button id="btn-bulan" class="btn btn-default" type="button">
                                            <i class="fa fa-chevron-down"></i>
                                        </button>
                                    </span>
                                </div>
                            </div>
                        </div>
                        <div class="col-sm-4 col-md-4 col-lg-2 col-xs-4">
                            <label>Tahun.</label>
                            <select name="periode_tahun" class="form-control" id="tahun">
                                 <?php
                                 $y = date('Y'); //+1
                                 for($i=$y;$i>2011;$i--){
                                     echo '<option value="' . $i . '">' . $i . '</option>';
                                 }
                                 ?>
                            </select>
                        </div>
                    </div>
                        
                    </div>
                    <div class="separator">&nbsp;</div>
                </div>

            </div>
            
            
            <div class="row">&nbsp;</div>
            <div class="row">&nbsp;</div>
            <div style="padding-left:15px;">
                <div class="row">
                    <div class="col-md-6">
                        <button id="btn_generate_grafik" name="btn_generate_grafik" value="1" type="button" class="btn btn-success" title="Submit"><i class="fa fa-line-chart"></i> Generate Grafik</button>
                        <button id="btn-generate" name="btn_generate" value="1" type="submit" class="btn btn-success" title="Submit"><i class="fa fa-file"></i> Generate Excel</button>
                    </div>
                </div>
            </div>
        </form>
        <div class="row">&nbsp;</div>
        <div class="row">&nbsp;</div>
        <div class="row">&nbsp;</div>
        <div class="col-sm-12 col-md-12 col-lg-12 col-xs-12 grafik" style="display:none">
            <div class="panel panel-default">
                <div class="row">
                    <div class="col-sm-12 col-md-12 col-lg-12 col-xs-12 text-center" >
                        <span class="graph_title"><h1>Grafik Output Pemanen</h1></span>
                        <div id="chartdiv"></div>

      
                    </div>    
                </div>
            </div>
        </div>
        <div class="row">&nbsp;</div>
        <div class="row">&nbsp;</div>
        <div class="col-sm-12 col-md-12 col-lg-12 col-xs-12 grafik2" style="display:none">
            <div class="panel panel-default">
                <div class="row">
                    <div class="col-sm-12 col-md-12 col-lg-12 col-xs-12 text-center" >
                        <span class="graph_title2"><h1>Grafik Output Per Pemanen</h1></span>
                        <div id="chartdiv2"></div>

      
                    </div>    
                </div>
            </div>
        </div>
        <div class="row">&nbsp;</div>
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
                    <table  class="table table-hover" id="global-sel-id" modal="">
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- /.modal -->