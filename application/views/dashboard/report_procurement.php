<script>
$(document).ready(function() {

    $(document).on('click', '#global-sel-id tr' ,function() {
        var row = $(this).find('td').map(function() {
           return $(this).text();
        }).get();
        var modal = $('#global-sel-id').attr('modal');
        if (modal == 'site_list') {
            if (typeof row[3] !== "undefined") {
                $('#input-site-id').val($.trim(row[0]));
                $('#input-site-name').val($.trim(row[1]));
                no_lokasi = $.trim(row[2]);
                $('#global-modal').modal('hide');
            }
        } else if (modal == 'bulan_list') {
            if (typeof row[0] !== "undefined") {
                $('#bulan').val($.trim(row[0]));
                $('#global-modal').modal('hide');
            }
        }
    });

    $(document).on('click', '#btn-generate', function() {
        var form_data = $('#form_grafik').serializeArray();
        var periode = $('select[name="period_year"]').val();
        $.ajax({
            type: "POST",
            url: "<?php echo site_url('dashboard/proses_get_pt') ?>",
            dataType: "json",
            data: {'period_year' : periode},
            success: function(data) // Variable data contains the data we get from serverside
            {
                var x=0;       
                $.each(data.data, function(i,row){
                    x++; 
                    if($.trim(row.regional) == '1') {
                        var param = $.param({ 'kode_pt' : row.kode_pt , 'period_year' : periode});
                        $.ajax({
                            type: "POST",
                            url: "<?php echo site_url('dashboard/proses_grafik_pv') ?>",
                            dataType: "json",
                            data: param
                        })
                            .done(function(result) {
                                if(result.length > 0) {
                                    $('#chart1').append("<div class='grafik' id='chartdiv_"+row.kode_pt+"'>");
                                    chartdiv = 'chartdiv_'+row.kode_pt;
                                    title   = row.nama_pt;
                                    initChart2(result,chartdiv,title); 
                                    $('.s_grafik').fadeIn( "slow" ); 
                                } else {
                                    jAlert('Data Kosong !','Warning');
                                    initChart2(result,chartdiv,title);
                                    $('.s_grafik').fadeOut( "slow" );
                                }
                                 
                        });
                            
                           
                    } else if($.trim(row.regional) == '2') {
                        var param = $.param({ 'kode_pt' : row.kode_pt , 'period_year' : periode});
                        $.ajax({
                            type: "POST",
                            url: "<?php echo site_url('dashboard/proses_grafik_pv') ?>",
                            dataType: "json",
                            data: param
                        })
                            .done(function(result) {
                                if(result.length > 0) {
                                    $('#chart2').append("<div class='grafik' id='chartdiv_"+row.kode_pt+"'>");
                                    chartdiv = 'chartdiv_'+row.kode_pt;
                                    title   = row.nama_pt;
                                    initChart2(result,chartdiv,title);
                                    $('.s_grafik').fadeIn( "slow" ); 
                                } else {
                                    jAlert('Data Kosong !','Warning');
                                    initChart2(result,chartdiv,title);
                                    $('.s_grafik').fadeOut( "slow" ); 
                                }  
                        });
                             
                           
                    }
                });
                /*length_kode_pt =data.data.length;
 
                if(x==length_kode_pt) {
                    $('.s_grafik').fadeIn( "slow" );   
                } else {
                    $('.s_grafik').fadeOut( "slow" );
                }*/
                
            }
        })
        
    });

});

var initChart2 = function(data,chartdiv,title) {
    var chart = AmCharts.makeChart(chartdiv, {
        "type": "serial",
        "theme": "light",
        "legend": {
            "useGraphSettings": true,
            "equalWidths": false,
            "valueAlign": "left",
        },
        "dataProvider": data,
        "valueAxes": [{
            //"integersOnly": true,
            //"reversed": true,
            "axisAlpha": 15,
            //"gridCount": 10,
            "position": "left",
            "title": "Rupiah"
        }],
        "startDuration": 1,
        "numberFormatter": {
            "precision": 0,
            "decimalSeparator": ",",
            "thousandsSeparator": "."
        },
        "graphs": [{
            "balloonText": title + ": [[value]]",
            "bullet": "round",
            "title": title,
            "valueField": "total_harga",
            "fillAlphas": 0
        }],
        "chartCursor": {
            "cursorAlpha": 0,
            "zoomable": false
        },
        "categoryField": "month",
        "categoryAxis": {
            "gridPosition": "start",
            "axisAlpha": 0,
            "fillAlpha": 0.05,
            "fillColor": "#000000",
            "gridAlpha": 0,
            "position": "bottom",
            "labelRotation": 45
        },
        "export": {
            "enabled": true,
            "beforeCapture": function() {
              var chart = this.setup.chart;
              chart.graphs[0].labelText = "[[value]]";
              chart.validateNow();
            },
            "afterCapture": function() {
              var chart = this.setup.chart;
              setTimeout(function() {
                chart.graphs[0].labelText = "";
                chart.validateNow();
              }, 1000);
            },
            "position": "top-right",
            "fileName": "GrafikPoValue"
         }
    });
}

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
    .grafik {
      width: 100%;
      height: 500px;
    }

    .amcharts-export-menu-top-right {
      top: 10px;
      right: 0;
    }
</style>
<!-- Page-Level Demo Scripts - Notifications - Use for reference -->
<h1 class="page-header">Laporan</h1>
<h5><a href="<?php echo site_url('dashboard');?>">Dashboard</a> / Laporan Pengadaan Barang</h5>
<div class="panel panel-default">
    <div class="panel-heading">
        <div class="row">
            <div class="col-sm-12 col-md-12 col-lg-12 col-xs-12">
                <div class="form-inline">
                    <center>
                        <label>Laporan Pengadaan Barang (Procurement)</label>
                    </center>
                </div>
            </div>
        </div>
    </div>
    <div class="panel-body">
        <div class="backdrop"></div><div class="modals"><img src="<?php echo base_url();?>/img/loading.gif" alt="" title="" /></div>
        <form role="form" method="POST" action="<?php echo site_url('dashboard/cetak_procurement'); ?>"  method="POST" target="_blank" class="report_form" id="form_grafik">
            <div class="row-fluid">
                <!--LEFT COL-->
                <div class="col-sm-8 col-md-8 col-lg-8 col-xs-8">
                <div class="row p_bulanan">
                    <div class="col-sm-4 col-md-4 col-lg-2 col-xs-4">
                        <label>Tahun.</label>
                        <select name="period_year" class="form-control">
                             <?php
                             $y = date('Y'); //+1
                             for($i=$y;$i>=2015;$i--){
                                 echo '<option value="' . $i . '">' . $i . '</option>';
                             }
                             ?>
                        </select>
                    </div>
                </div>
                </div>
            </div>
            <div class="row">&nbsp;</div>
            <div class="row">&nbsp;</div>
            <div class="row">&nbsp;</div>
            <div class="row">&nbsp;</div>
            <div style="padding-left:15px;">
                <div class="row">
                    <div class="col-md-6">
                        <button id="btn-submit1" name="tipe" value="1" type="button" class="report-modal btn btn-primary" title="Lead Time Procure Process" ><p class="fa fa-file-text" style="margin:0 0 0px;"></p></button>
                        <button id="btn-submit2" name="tipe" value="2" type="button" class="report-modal btn btn-primary" title="PO Value" ><p class="fa fa-file-text" style="margin:0 0 0px;"></p></button>
                        <button id="btn-generate" name="btn_generate"  type="button" class="btn btn-success" title="Grafik PO Value"><i class="fa fa-line-chart"></i> Generate Grafik</button>
                        <button id="btn-submit3" name="tipe" value="3" type="button" class="report-modal btn btn-primary" title="PO Total Per Item" ><p class="fa fa-file-text" style="margin:0 0 0px;"></p></button>
                        <button id="btn-submit4" name="tipe" value="4" type="button" class="report-modal btn btn-primary" title="PO Value Per Item" ><p class="fa fa-file-text" style="margin:0 0 0px;"></p></button>
                        <button id="btn-submit5" name="tipe" value="5" type="button" class="report-modal btn btn-primary" title="TOP 10 PO Value" ><p class="fa fa-file-text" style="margin:0 0 0px;"></p></button>
                    </div>
                </div>
            </div>
        </form>
        <div class="row">&nbsp;</div>
        <div class="row">&nbsp;</div>
        <div class="row">&nbsp;</div>
        <div class="col-sm-12 col-md-12 col-lg-12 col-xs-12 s_grafik" style="display:none">
            <div class="row">
                <div class="col-sm-12 col-md-12 col-lg-6 col-xs-12" id="chart1"></div>
                <div class="col-sm-12 col-md-12 col-lg-6 col-xs-12" id="chart2"></div>    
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
                    <table  class="table table-hover" id="global-sel-id" modal="">
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- /.modal -->