<script>
$(document).ready(function() {

    opt_period();
    //opt_title();

   /* $(document).on('click',"button[id^='btn-bulan']" ,function() {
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
    });*/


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
    
    $(document).on('click', 'input[name="optionFormat"]', function() {
        opt_period();
    });
    
    $(document).on('click', '#btn-proses-rp', function() {
        var form_data = $('#form_grafik').serializeArray();
        var _url = '<?php echo site_url("tool/proses_insert_grafik_panen"); ?>';
        $.ajax({
                type: "POST",
                url: _url,
                dataType: "json",
                data: form_data
            })
            .done(function(result) {
                if(result.valid == 1) {
                    jAlert(result.msg,'Informasi');    
                } else {
                    jAlert(result.msg,'Peringatan');
                }             
            })
            .fail(function(e) {
                jAlert('Something has wrong, please try again later!','Peringatan');
            });
        console.log('test');
    });

    $(document).on('click', '#btn-generate', function() {
        var form_data = $('#form_grafik').serializeArray();

        var kode_pt = $('input[name="input-site-id"]').val();
        var periode = $('select[name="period_year"]').val();

        if(kode_pt == '') {
            jAlert('Kode PT Tidak Boleh Kosong !','Warning');
            return false;
        } else {
            $.ajax({
                type: "POST",
                url: "<?php echo site_url('dashboard/proses_grafik_komparasi') ?>",
                dataType: "json",
                data: form_data
            })
                .done(function(result) {
                    if(result.length > 0) {
                        $('.grafik').fadeIn( "slow" );
                        initChart2(result);    
                    } else {
                        jAlert('Data Kosong !','Warning');
                        initChart2(result);
                        $('.grafik').fadeOut( "slow" );
                    }
                $('.tabel').fadeOut( "slow" );    
            });
        }
    });

    /*$(document).on('click', '#btn-exp-pdf', function() {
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
            url: "<?php echo site_url('dashboard/cetak_grafik_komparasi') ?>",
            dataType: "json",
            data: form_data
        })
        .done(function(result) { 
            console.log(x) 
        });
    });*/

});

var initChart2 = function(data) {
    var chart = AmCharts.makeChart("chartdiv", {
        "type": "serial",
        "theme": "light",
        "legend": {
            "useGraphSettings": true
        },
        "dataProvider": data,
        "valueAxes": [{
            //"integersOnly": true,
            //"reversed": true,
            "axisAlpha": 15,
            //"gridCount": 10,
            "position": "left",
            "title": "Tonase"
        }],
        "startDuration": 1,
        "numberFormatter": {
            "precision": 2,
            "decimalSeparator": ",",
            "thousandsSeparator": "."
        },
        "graphs": [{
            "balloonText": "Panen [[category]]: [[value]] ton",
            "bullet": "round",
            "title": "Panen",
            "valueField": "panen",
            "type": "smoothedLine",
            "fillAlphas": 0
        }, {
            "balloonText": "Potensi [[category]]: [[value]] ton",
            "bullet": "round",
            "title": "Potensi",
            "valueField": "potensi",
            "type": "smoothedLine",
            "fillAlphas": 0
        }, {
            "balloonText": "Timbang Pabrik [[category]]: [[value]] ton",
            "bullet": "round",
            "title": "Timbang Pabrik",
            "type": "smoothedLine",
            "valueField": "olah_tbs",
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
            "position": "top-right",
            "fileName": "Grafik"
         }
    });

    chart.addListener("clickGraphItem", clickHandle);
}

var clickHandle = function(event) {
        
    var form_data = $('#form_grafik').serializeArray();

    var kode_pt = $('input[name="input-site-id"]').val();
    var format = $('input:radio[name=optionFormat]:checked').val();
    var x = event.item.category;
    form_data.push({ name: "x", value: x });
    var str_x = x.length; 

    if(kode_pt == '') {
        jAlert('Kode PT Tidak Boleh Kosong !','Warning');
        return false;
    } else if(format == '1' && str_x < 4) {
        jAlert('Anda salah pilih Format Grafik !','Warning');
        return false;
    } else {
        $.ajax({
            type: "POST",
            url: "<?php echo site_url('dashboard/show_table_komparasi')?>",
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
}

function opt_period() {
    var format = $('input:radio[name=optionFormat]:checked').val();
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
<h5><a href="<?php echo site_url('dashboard');?>">Dashboard</a> / Grafik</h5>
<div class="panel panel-default">
    <div class="panel-heading">
        <div class="row">
            <div class="col-sm-12 col-md-12 col-lg-12 col-xs-12">
                <div class="form-inline">
                    <center>
                        <label class="title">Grafik Komparasi (Panen, Potensi Panen dan Timbang Pabrik)</label>
                    </center>
                </div>
            </div>
        </div>
    </div>
    <div class="panel-body">
        <div class="backdrop"></div><div class="modals"><img src="<?php echo base_url();?>/img/loading.gif" alt="" title="" /></div>
        <form role="form" method="POST" action="<?php echo site_url('dashboard/cetak_grafik_komparasi'); ?>"  method="POST" target="_blank" class="report_form" id="form_grafik">
            <div class="row-fluid">
                <!--TOP COL-->
                <div class="col-sm-12 col-md-12 col-lg-12 col-xs-12">
                    <div class="row">
                        <div class="col-sm-4 col-md-4 col-lg-2 col-xs-4">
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
                        <div class="col-sm-8 col-md-8 col-lg-6 col-xs-8">
                            <label>&nbsp;</label>
                            <div class="form-group">
                                <input class="form-control" readonly="readonly" id="input-site-name">
                            </div>
                        </div>
                        <div class="col-sm-8 col-md-8 col-lg-2 col-xs-8">
                            <label>&nbsp;</label>
                            <div class="form-group">
                                &nbsp;
                            </div>
                        </div>
                        <div class="col-sm-8 col-md-8 col-lg-2 col-xs-8">
                            <label>&nbsp;</label>
                            <div class="form-group">
                                <button id="btn-proses-rp" name="btn_proses_rp" type="button" class="btn btn-danger" title="Submit"><i class="fa fa-refresh"></i> Update Realisasi Panen</button>
                            </div>
                        </div>
                    </div>
                    <div class="separator">&nbsp;</div>
                    <div class="separator">&nbsp;</div>
                    <div class="separator">&nbsp;</div>
                </div>
                <!--LEFT COL-->
                <div class="col-sm-8 col-md-8 col-lg-8 col-xs-8">
                    <div class="pembungkus">
                        <div class="row">
                            <div class="col-sm-12 col-md-6 col-lg-6 col-xs-12">
                                <div class="form-inline" style="float:left;">
                                    <input type="hidden" id="x" name="x">
                                    <label>Format Grafik :  &nbsp;&nbsp;</label>
                                    <div class="form-group">
                                        <label class="radio-inline">
                                            <input type="radio" name="optionFormat" id="optionFormat1" value="1" checked>HARIAN
                                        </label>
                                        <label class="radio-inline">
                                            <input type="radio" name="optionFormat" id="optionFormat3" value="3">BULANAN
                                        </label>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="separator">&nbsp;</div>
                    <div class="separator">&nbsp;</div>
                    <div class="separator">&nbsp;</div>
                    <div class="row p_harian">
                        <div class="col-sm-4 col-md-5 col-lg-4 col-xs-4">
                            <label>Periode Laporan.</label>
                            <input id="input-periode1" name="input-periode1" class="form-control datetime" />
                        </div>
                        <div class="col-sm-1 col-md-2 col-lg-1 col-xs-1" style="padding-top:25px;">
                            <label>&nbsp;</label>
                            <label>s.d</label>
                        </div>
                        <div class="col-sm-4 col-md-5 col-lg-4 col-xs-4">
                            <label>&nbsp;</label>
                            <input id="input-periode2" name="input-periode2" class="form-control datetime" />

                        </div>
                    </div>
                    <div class="row p_bulanan">
                        <div class="col-sm-4 col-md-4 col-lg-2 col-xs-4">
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
                        <button id="btn-generate" name="btn_generate" value="1" type="button" class="btn btn-success" title="Submit"><i class="fa fa-line-chart"></i> Generate Grafik</button>
                    </div>
                </div>
            </div>
        </form>
        <div class="row">&nbsp;</div>
        <div class="row">&nbsp;</div>
        <div class="row">&nbsp;</div>
        <div class="col-sm-12 col-md-12 col-lg-12 col-xs-12 grafik" style="display:none">
            <div class="row">
                <div class="col-sm-12 col-md-12 col-lg-12 col-xs-12">
                    <div id="chartdiv"></div>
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
                <table id="table-fixed" class="table table-bordered table-hover tb_detail"  style="margin-bottom:-5px;width:600px">
                    <thead>
                        <tr>
                            <th style="width:5%"><center>#</center></th>
                            <th style="text-align:center">Tanggal</th>
                            <th style="text-align:right">Potensi Panen (ton)</th>
                            <th style="text-align:right">Realisasi Panen (ton)</th>
                            <th style="text-align:right">Timbang Pabrik (ton)</th>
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