<script>
$(document).ready(function() {

    opt_period();
    opt_title();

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

    $(document).on('click', 'select[name="optionFormat"]', function() {
        opt_period();
    });

    $(document).on('change', 'select[name="optionReport"]', function() {

        opt_title();
    });

    $(document).on('click', '#btn-generate', function() {
        var form_data = $('#form_grafik').serializeArray();

        var kode_pt = $('input[name="input-site-id"]').val();
        var format  = $('#optionFormat').val();
        var report  = $('#optionReport').val();
        
        if(report == '1'){
           title="POKOK"; 
        }else if(report == '2'){
            title="TON"; 
        }else if(report == '3'){
            title="Ha"; 
        }else if(report == '4'){
            title="KG"; 
        }else if(report == '5'){
            title="KG"; 
        }
        var per1    = $('input[name="input-periode1"]').val();
        var per2    = $('input[name="input-periode2"]').val();

        if(kode_pt == '') {
            jAlert('Kode PT Tidak Boleh Kosong !','Warning');
            return false;
        } else if(format == '1' && (per1 == '' || per2 == '')) {
            jAlert('Periode laporan Tidak Boleh Kosong !','Warning');
        } else {
            $.ajax({
                type: "POST",
                url: "<?php echo site_url('dashboard/proses_grafik') ?>",
                dataType: "json",
                data: form_data
            })
                .done(function(result) {
                    if(result.length > 0) {
                        $('.grafik').fadeIn( "slow" );
                        initChart2(result,title);    
                    } else {
                        jAlert('Data Kosong !','Warning');
                        initChart2(result,title);
                        $('.grafik').fadeOut( "slow" );
                    }
                $('.tabel').fadeOut( "slow" );    
            });
        }
    });

    $(document).on('click', '#btn-exp-pdf', function() {
        var form_data = $('#form_grafik').serializeArray();
        var x = $('.table-sub-title').html();
        var format = $('input:radio[name=optionFormat]:checked').val();
        if(format == 3) {
            x = x.substring(0, 3); 
        }
        form_data.push({ name: "x", value: x });
        form_data.push({ name: "export", value: 'pdf' });

        $.ajax({
            type: "POST",
            url: "<?php echo site_url('dashboard/cetak_tbl_detail') ?>",
            dataType: "json",
            data: form_data
        })
            .done(function(result) { console.log(x) });
    });

});

var initChart2 = function(data,title) {
    var chart = AmCharts.makeChart("chartdiv", {
      "type": "serial",
      "theme": "light",
      "autoMargins": false,
      "marginLeft": 100,
      "marginRight": 5,
      "marginTop": 5,
      "marginBottom": 65,
      "minorGridAlpha": 0.05,
      "color": '#000000',//'#888',
      "dataProvider": data,
      "depth3D": 20,
      "angle": 30,
      "startDuration": 1,

      "numberFormatter": {
            "precision": 2,
            "decimalSeparator": ",",
            "thousandsSeparator": "."
      },
      "valueAxes": [{
        "axisAlpha": 15,
        "position": "left",
        "title": title,
      }],

      "graphs": [{
        "balloonText": "<b>[[category]] </b><br><b>[[value]]</b>",
        "fillColorsField": "color",
        "fillAlphas": 0.9,
        "lineAlpha": 0.2,
        "type": "column",
        "valueField": "nilai_y",
      }],

      "chartCursor": {
        "categoryBalloonEnabled": false,
        "cursorAlpha": 0,
        "zoomable": false
      },
      "categoryField": "nilai_x",
      "categoryAxis": {
        "gridPosition": "start",
        "labelRotation": 45
      },

      "export": {
        "enabled": true,
        "fileName": "Grafik"
      }

    });

    jQuery('.chart-input2').off().on('input change',function() {
            var property    = jQuery(this).data('property');
            var target      = chart;
            chart.startDuration = 0;

            if ( property == 'topRadius') {
                target = chart.graphs[0];
                if ( this.value == 0 ) {
                    this.value = undefined;
                }
            }

            target[property] = this.value;
            chart.validateNow();
        });

        chart.addListener("rendered", function (event) {
            setTimeout(function () {}, event.chart.startDuration * 1);
        });

        chart.addListener("clickGraphItem", clickHandle);

        $('#chartdiv').closest('.portlet').find('.fullscreen').click(function() {
            chart.invalidateSize();
        });
}

var clickHandle = function(event) {
        
    var form_data = $('#form_grafik').serializeArray();

    var kode_pt = $('input[name="input-site-id"]').val();
    var format = $('input:radio[name=optionFormat]:checked').val();
    var x = event.item.category;

    if(format == '2') {
        x = x.substr(x.length-1);
    }

    form_data.push({ name: "x", value: x });

    $.ajax({
            type: "POST",
            url: "<?php echo site_url('dashboard/show_table')?>",
            dataType: "json",
            data: form_data
        })
        .done(function(result) {
            if(result.data.length > 0) {
                $('.tabel').fadeIn( "slow" );
                $('.tb_detail tbody').html(result.data);
                $('.table-title').html(result.title);
                $('.table-sub-title').html(result.subtitle);
                $('#x').val(result.subtitle);    
            } else {
                jAlert('Data Kosong !','Warning');
                $('.tabel').fadeOut( "slow" );
            }
    });
}

function opt_period() {
    var format = $("#optionFormat").val();
    if(format == '1') {
        $('.p_harian').show();
        $('.p_mingguan').hide();
        $('.p_bulanan').hide();
    } else if(format == '2') {
        $('.p_harian').hide();
        $('.p_mingguan').show();
        $('.p_bulanan').hide();
    } else if(format == '3') {
        $('.p_harian').hide();
        $('.p_mingguan').hide();
        $('.p_bulanan').show();
    }
}

function opt_title() {
    var type = $("#optionReport").val();
    if(type == '1') {
        $('.judul').html("Grafik Tanam");
        $('#nomor').html("<th>Kode Blok</th>");        
        $('#nomor').show();
        $('#value').html("<th>Fisik Hasil</th>");
        $('#table-fixed').css('width','350px'); 
    } else if(type == '2') {
        $('.judul').html("Grafik Panen");
        $('#nomor').html("<th>Kode Blok</th>");
        $('#nomor').show();        
        $('#value').html("<th>Tonase</th>");
        $('#table-fixed').css('width','350px');
    } else if(type == '3') {
        $('.judul').html("Grafik Pembebasan Lahan");
        $('#nomor').html("<th>No. Persil</th>");
        $('#nomor').hide();        
        $('#value').html("<th>Luas Tanah</th>");
        $('#table-fixed').css('width','350px');
    } else if(type == '4') {
        $('.judul').html("Grafik Olah TBS");
        $('#nomor').html("<th>Nomor Tiket</th>");
        $('#nomor').hide();        
        $('#value').html("<th>Berat</th>");
        $('#table-fixed').css('width','350px');
    } else if(type == '5') {
        $('.judul').html("Grafik Penjualan CPO");
        $('#nomor').html("<th>Nomor Surat Jalan</th>");        
        $('#nomor').hide();
        $('#value').html("<th>Berat</th>");
        $('#table-fixed').css('width','350px');
    } else {
        $('#nomor').show();
        $('.title').html("Grafik");
        $('#table-fixed').css('width','350px');
    }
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
    #chartdiv {
      width: 100%;
      height: 500px;
    }

    .amcharts-export-menu-top-right {
      top: 10px;
      right: 0;
    }
</style>
<!-- untuk commit -->
<!-- Page-Level Demo Scripts - Notifications - Use for reference -->
<h1 class="page-header">Grafik</h1>
<h5><a href="<?php echo site_url('dashboard');?>">Dashboard</a> / <span class="judul" >Grafik</span></h5>
<div class="panel panel-default">

    <div class="panel-body">
        <div class="backdrop"></div><div class="modals"><img src="<?php echo base_url();?>/img/loading.gif" alt="" title="" /></div>
        <form role="form" method="POST" action="<?php echo site_url('dashboard/cetak_tbl_detail'); ?>"  method="POST" target="_blank" class="report_form" id="form_grafik">
            <div class="row-fluid">
                <!--TOP COL-->
                <div class="col-sm-12 col-md-12 col-lg-12 col-xs-12">
                    <div class="row">
                        <div class="col-sm-4 col-md-4 col-lg-1 col-xs-4">
                            <label>PT / SITE</label>
                            <div class="input-group custom-search-form">
                                <input class="form-control" readonly="readonly" id="input-site-id" name="input-site-id">
                                <span class="input-group-btn">
                                    <button id="btn-site" class="btn btn-default btn-modal" type="button" url="<?php echo site_url('accounting/list_site'); ?>" label="PT/SITE" attr-option="1" attr-table="kode_pt#no_lokasi#area#nama_pt#option_level" attr-hidden="no_lokasi#option_level" attr-target="site_list" >
                                        <i class="fa fa-chevron-down"></i>
                                    </button>
                                </span>
                            </div>
                        </div>
                        <div class="col-sm-8 col-md-8 col-lg-2 col-xs-8">
                            <label>&nbsp;</label>
                            <div class="form-group">
                                <input class="form-control" readonly="readonly" id="input-site-name">
                            </div>
                        </div>
                        <div class="col-sm-8 col-md-8 col-lg-2 col-xs-8">
                            <label>Jenis Laporan</label>
                            <select name="optionReport" id="optionReport" class="form-control">
                                <option value="1">TANAM</option>
                                <option value="2" selected>PANEN</option>
                                <option value="3">PEMBEBASAN LAHAN</option>
                                <option value="4">OLAH TBS</option>
                                <option value="5">PENJUALAN CPO</option>
                            </select>
                        </div>
                        <div class="col-sm-8 col-md-8 col-lg-1 col-xs-8">
                            <label>Format Laporan</label>
                            <select name="optionFormat" id="optionFormat" class="form-control">
                                <option value="1">HARIAN</option>
                                <option value="3" selected>BULANAN</option>
                               
                            </select>
                        </div>
                     
                            <div class="col-sm-4 col-md-5 col-lg-2 col-xs-4  p_harian">
                                <div class="input-group ">
                                    <label>Periode laporan</label>
                                   <input  class="form-control date detail"   id="input-periode1"  style="background-color:white !important;" name="input-periode1" value="<?php echo date('d/m/Y');?>">
                                    <div class="group_separator">s/d</div>
                                    <label>&nbsp;</label>
                                    <input  class="form-control date detail"  id="input-periode2" style="background-color:white !important;" name="input-periode2" value="<?php echo date('d/m/Y');?>"  >
                                 </div>
                            </div>
                   
               <!--          <div class="row p_mingguan" >
                        <div class="col-sm-4 col-md-5 col-lg-4 col-xs-4">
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
                        <div class="col-sm-4 col-md-4 col-lg-1 col-xs-4">
                            <label>Tahun.</label>
                            <select name="periode_tahun" class="form-control">
                                 <?php
                                 $y = date('Y'); //+1
                                 for($i=$y;$i>2011;$i--){
                                     echo '<option value="' . $i . '">' . $i . '</option>';
                                 }
                                 ?>
                            </select>
                        </div>
                    </div> -->
                  
                        <div class="col-sm-4 col-md-4 col-lg-1 col-xs-4  p_bulanan">
                            <label>Tahun.</label>
                            <select name="period_year" class="form-control">
                                 <?php
                                 $y = date('Y'); //+1
                                 for($i=$y;$i>2011;$i--){
                                     echo '<option value="' . $i . '">' . $i . '</option>';
                                 }
                                 ?>
                            </select>
                        </div>
         
                    <div class="col-lg-1">
                        <label>&nbsp;</label>
                        <button id="btn-generate" name="btn_generate" value="1" type="button" class="btn btn-success" title="Submit"><i class="fa fa-line-chart"></i> Generate Grafik</button>
                    </div>
                    </div>
                    </div>
                    <div class="separator">&nbsp;</div>
                    <div class="separator">&nbsp;</div>
                    <div class="separator">&nbsp;</div>
                </div>
                <!--LEFT COL-->
                <!-- <div class="col-sm-8 col-md-8 col-lg-8 col-xs-8"> -->
                  <!--   <div class="pembungkus">
                        <div class="row">
                           <div class="col-sm-12 col-md-6 col-lg-8 col-xs-12">
                                <div class="form-inline" style="float:left;">
                                    <input type="hidden" id="x" name="x">
                                    <label>Jenis Laporan :  &nbsp;&nbsp;</label>
                                    <div class="form-group">
                                        <label class="radio-inline">
                                            <input type="radio" name="optionReport" id="optionReport1" value="1" checked>TANAM
                                        </label>
                                        <label class="radio-inline">
                                            <input type="radio" name="optionReport" id="optionReport2" value="2">PANEN
                                        </label>
                                        <label class="radio-inline">
                                            <input type="radio" name="optionReport" id="optionReport3" value="3">PEMBEBASAN LAHAN
                                        </label>
                                        <label class="radio-inline">
                                            <input type="radio" name="optionReport" id="optionReport4" value="4">OLAH TBS
                                        </label>
                                        <label class="radio-inline">
                                            <input type="radio" name="optionReport" id="optionReport5" value="5">PENJUALAN CPO
                                        </label>
                                    </div>
                                </div>
                            </div> 
                        </div>
                    </div> -->
           <!--          <div class="separator">&nbsp;</div>
                    <div class="separator">&nbsp;</div>
                    <div class="separator">&nbsp;</div>
                    <div class="separator">&nbsp;</div> -->
                    <!-- <div class="pembungkus">
                        <div class="row">
                            <div class="col-sm-12 col-md-6 col-lg-6 col-xs-12">
                                <div class="form-inline" style="float:left;">
                                    <label>Format Laporan :  &nbsp;&nbsp;</label>
                                    <div class="form-group">
                                        <label class="radio-inline">
                                            <input type="radio" name="optionFormat" id="optionFormat1" value="1" checked>HARIAN
                                        </label>
                                        <!--<label class="radio-inline">
                                            <input type="radio" name="optionFormat" id="optionFormat2" value="2">MINGGUAN
                                        </label>
                                        <label class="radio-inline">
                                            <input type="radio" name="optionFormat" id="optionFormat3" value="3">BULANAN
                                        </label>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div> -->
          <!--           <div class="separator">&nbsp;</div>
                    <div class="separator">&nbsp;</div>
                    <div class="separator">&nbsp;</div>
                    <div class="row p_harian">
                        
                    </div> -->
                    
                <!-- //</div>
            </div>
     <!--        <div class="row">&nbsp;</div>
            <div class="row">&nbsp;</div>
            <div class="row">&nbsp;</div>
            <div class="row">&nbsp;</div> -->
    <!--         <div style="padding-left:15px;">
                <div class="row">
                    <div class="col-md-6">
                        <button id="btn-generate" name="btn_generate" value="1" type="button" class="btn btn-success" title="Submit"><i class="fa fa-line-chart"></i> Generate Grafik</button>
                    </div>
                </div>
            </div> -->
        </form>
        <div class="row">&nbsp;</div>
        <div class="row">&nbsp;</div>
        <div class="row">&nbsp;</div>
        <div class="col-sm-12 col-md-12 col-lg-12 col-xs-12 grafik" style="display:none">
            <div class="row">
                <div class="col-sm-12 col-md-12 col-lg-12 col-xs-12">
                    <div id="chartdiv"></div>
                    <div class="container-fluid">
                     <div class="row text-center" style="overflow:hidden;">
                         <div class="col-sm-3" style="float: none !important;display: inline-block;">
                             <label class="text-left">Angle:</label>
                             <input class="chart-input2" data-property="angle" type="range" min="0" max="89" value="30" step="1"/>
                         </div>

                         <div class="col-sm-3" style="float: none !important;display: inline-block;">
                             <label class="text-left">Depth:</label>
                             <input class="chart-input2" data-property="depth3D" type="range" min="1" max="120" value="20" step="1"/>
                         </div>
                     </div>
                 </div>
                </div>    
            </div>
        </div>
        <div class="row">&nbsp;</div>
        <div class="row">&nbsp;</div>
        <div class="row">&nbsp;</div>
        <div class="col-sm-12 col-md-12 col-lg-12 col-xs-12 tabel" style="display:none">
            <div class="row" id="table_show">
                <div>
                    <button type="button" class="btn btn-primary report-modal" title="export"><i class="fa fa-file-text"></i></button>
                </div>
                <h5 class="table-title"></h5>
                <h6 class="table-sub-title"></h6>
                <div>&nbsp;</div>
                <table id="table-fixed" class="table table-bordered table-hover tb_detail"  style="margin-bottom:-5px;width:800px">
                    <thead>
                        <tr>
                            <th><center>#</center></th>
                            <th id="nomor">Nomor/Kode</th>
                            <th>Tanggal</th>
                            <th id="value" style="text-align:right">Nilai</th>
                        </tr>
                    </thead>
                    <tbody></tbody>
                </table>
            </form>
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