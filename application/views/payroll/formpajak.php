<!-- untuk commit -->
<!-- Page-Level Demo Scripts - Notifications - Use for reference -->
<script type="text/javascript">
var u_site = '<?php echo site_url("payroll/getSiteList"); ?>';
</script>

<script src="<?php echo base_url();?>js/main/main.js"></script>
<script>
$(document).ready(function() {
    $(document).on('focus','input[id^="tahun-id"]' ,function() {
        previous = $(this).val();
        $(this).val($(this).val());  
    }).on('change',"input[id^='tahun-id']" ,function() {
        if ($(this).val().length != 0 ) {
            load_data();
        }
    }).on('focusout',"input[id^='tahun-id']" ,function() {
        if ($(this).val().length < 1 ) {
            $(this).val(previous);
        }
    });

    $(document).on('change',"input[id^='chk-sts']" ,function() {
        var site = $('#input-site-id').val();
        var tahun = $('#tahun-id').val();
        var index = $(this).attr('id').replace('chk-sts','');
        var checked = 'false';
        if ($(this).is(':checked')) {
            checked = 'true';
        };
        if (site == '' || tahun == '') {
            jAlert("Site / Tahun harus diisi..","Warning");
        }else{
            var data = $.param({ 'site-id' : site , 'tahun' : tahun, 'index' : index, 'checked' : checked })
            var url = '<?php echo site_url("accounting/proses_periode_akuntansi"); ?>';
            $.ajax({ 
                type:'POST',// ajax call starts
                url: url, // JQuery loads serverside.php
                dataType: 'json', // Choosing a JSON datatype
                data: data,
                success: function(out) // Variable data contains the data we get from serverside
                { 
                    var output=out.output;
                    if(output == 'false'){
                        jAlert('Gagal ubah status', 'Warning');
                    }else{
                        load_data();
                    }
                    $(".backdrop").css("display","none");
                    $(".modals").css("display","none");               
                }  
            }); 
        }
    });

    $(document).on('click',"#btn-tutup" ,function() {
        var site = $('#input-site-id').val();
        var tahun = $('#tahun-id').val();
        var index = $("input[id^='chk-sts']:checked").attr('id').replace('chk-sts','');

        if (site == '' || tahun == '') {
            jAlert("Site / Tahun harus diisi..","Warning");
        }else if (index == '12') {
            jAlert("Bulan aktif menunjukkan bulan 12 (Desember), lakukan PROSES TUTUP BUKU AKHIR TAHUN !!!","Warning");
        }else{
            jConfirm("Posting Akhir bulan akan di Proses ...?", 'Confirmation Dialog', function(r) {
                if(r){
                    var data = $.param({ 'site-id' : site , 'tahun' : tahun, 'index' : index })
                    var url = '<?php echo site_url("accounting/proses_tutup_buku_bulanan"); ?>';
                    $.ajax({ 
                        type:'POST',// ajax call starts
                        url: url, // JQuery loads serverside.php
                        dataType: 'json', // Choosing a JSON datatype
                        data: data,
                        success: function(out) // Variable data contains the data we get from serverside
                        { 
                            var output=out.output;
                            if(output == 'false'){
                                jAlert('GAGAL TUTUP BUKU.', 'Warning');
                            }else{
                                load_data();
                            }
                            $(".backdrop").css("display","none");
                            $(".modals").css("display","none");               
                        }  
                    }); 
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
            if (typeof row[3] !== "undefined") {
                $('#input-site-id').val($.trim(row[0]));
                get_site_name('<?php echo site_url("accounting/get_accounting_pt_name"); ?>',$.trim(row[0]),$.trim(row[1]));
                $('#global-modal').modal('hide');
                load_data();
            }
        }
    });
//end//
});


function load_data(){
    var site = $('#input-site-id').val();
    var tahun = $('#tahun-id').val();
    if (site == '' || tahun == '') {
        jAlert("SITE / TAHUN HARUS DIISI","Warning");
    }else{
        var url = '<?php echo site_url("accounting/get_periode_akuntansi"); ?>';
        var param = $.param({ 'site-id' : site, 'tahun': tahun });
        $.ajax({ // ajax call starts
            type: 'POST',
            url: url, // JQuery loads serverside.php
            dataType: 'json', // Choosing a JSON datatype
            data: param,
            success: function(data) // Variable data contains the data we get from serverside
            { 
                var n = data.data.length;
                var dor =   new Array;
                var _data = new Array();
                if (n != 0) {
                    $('#tbl-input-row').html("");
                    $.each(data.data, function(i,row){
                        _data.push([$.trim(row.bulan),
                                    $.trim(row.status)]);
                    });
                    append_table(_data);
                }else{
                    reset_data();
                }
            }
        });

    }
}

function reset_data(){
    var _table = "";
    for (var i = 0; i < 6; i++) {
        var zero = new Padder(2);
        _table +=('<tr index="'+i+'">'
                    +'<td><input readonly="readonly" id="bulan-id'+i+'"  name="bulan1[]" class="form-control centering" style="width:50px;" value="'+zero.pad(i+1)+'"></td>'
                    +'<td><center><input disabled="disabled" id="chk-sts'+i+'" name"status2[]" type="checkbox" value="TRUE"></center></td>'
                    +'<td><input readonly="readonly" id="bulan-id'+(i+7)+'"  name="bulan2[]" class="form-control centering" style="width:50px;" value="'+zero.pad(i+7)+'"></td>'
                    +'<td><center><input disabled="disabled" id="chk-sts'+(i+7)+'" name"status2[]" type="checkbox" value="TRUE"></center></td>'
                    +'</tr>');
    };
    
    $('#tbl-input-row').html(_table);
}

function append_table(data){
    var _table = "";
    for (var i = 0; i < data.length/2; i++) {
        var chk1 = "";
        var chk2 = "";
        if (data[i][1] == 't') {
            chk1 = " checked='checked'";
        };

        if (data[i+6][1] == 't') {
            chk2 = " checked='checked'";
        };
        _table +=('<tr index="'+i+'">'
                    +'<td><input readonly="readonly" id="bulan-id'+i+'"  name="bulan1[]" class="form-control centering" style="width:50px;" value="'+data[i][0]+'"></td>'
                    +'<td><center><input disabled="disabled" id="chk-sts'+i+'" name"status2[]" type="checkbox" value="TRUE" '+chk1+'></center></td>'
                    +'<td><input readonly="readonly" id="bulan-id'+(i+6)+'"  name="bulan2[]" class="form-control centering" style="width:50px;" value="'+data[i+6][0]+'"></td>'
                    +'<td><center><input disabled="disabled" id="chk-sts'+(i+6)+'" name"status2[]" type="checkbox" value="TRUE" '+chk2+'></center></td>'
                    +'</tr>');
    };
    $('#tbl-input-row').append(_table);
}

</script>

<h1 class="page-header"> Proses Pajak</h1>
<h5><a href="<?php echo site_url('payroll');?>">Payroll</a> /  Proses Pajak</h5>
<div class="panel panel-default">
    <div class="panel-heading header-container">
        <div class="row">
            <div class="col-sm-12 col-md-12 col-lg-12 col-xs-12">
                <div class="form-inline">
                    <center>
                        <label style="font-size:24px;" class="header-label"> Proses Pajak</label>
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
        <form role="form" method="POST" action="<?php echo site_url('accounting/proses_tutup_buku_bulanan'); ?>"  method="POST" class="form-submit" name="" sync="sync">
        <!--##-->
        <input id="modul" value="acc:setup_jtemplate" style="display:none;"/>
        <input id="method" name="method" value="insert" style="display:none;"/>
        <input id="pool" name="pool" value="" style="display:none;"/>
        <!--##-->    
        <input id="selectedRow" name="selectedRow" type="text" value="0" style="display:none;"/>
        <div class="row">
                    <div class="col-md-4 col-lg-2 col-xs-3" >
                        <label><b>Lokasi</b>  </label>
                        <label class="radio-inline">
                            <input type="radio" class="radio heading" name="lokasi" id="lokasi1" value="1" checked> HO
                        </label>
                        <label class="radio-inline">
                            <input type="radio" class="radio heading" name="lokasi" id="lokasi2" value="2" >Site
                        </label>
                    </div>
                </div>
                <div class="row">
                    &nbsp;
                </div>
            <div class="row">
                <div class="col-sm-2 col-md-3 col-lg-2 col-xs-2">
                    <div class="form-group">
                        <label>PT/SITE</label>
                        <div class="input-group custom-search-form">
                            <input class="form-control" id="input-site-id" name="input-site-id" style="cursor:pointer !important; background-color:white !important;" readonly="readonly">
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
                        <input class="form-control" readonly="readonly" id="input-site-name" style="cursor:none !important;">
                    </div>
                </div>
            </div>
            <div class="row">&nbsp;</div>
            <div class="col-sm-12 col-md-12 col-lg-12 col-xs-12" style="margin-top:20px;">
                <center>
                    <div class="row" id="table-row">
                        <table id="table-fixed" class="table table-bordered table-hover"  style="margin-bottom:-5px;">
                            <thead>
                                <tr>
                                    <th class="th">Bulan</th>
                                    <th>Status</th>
                                    <th class="th">Bulan</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody id="tbl-input-row">
                            <?php 
                            $bulan = array('01','02','03','04','05','06','07','08','09','10','11','12');
                            for($i=0;$i<6;$i++) { ?>
                                <tr index="<?php echo $i; ?>">
                                    <td><input readonly="readonly" id="bulan-id<?php echo $i; ?>"  name="bulan1[]" class="form-control centering" style="width:50px;" value="<?php echo $bulan[$i]; ?>"></td>
                                    <td><center><input disabled="disabled" id="chk-sts<?php echo $i; ?>" name"status1[]"="" type="checkbox" value="TRUE"></center></td>
                                    <td><input readonly="readonly" id="bulan-id<?php echo $i+6; ?>"  name="bulan2[]" class="form-control centering" style="width:50px;" value="<?php echo $bulan[$i+6]; ?>"></td>
                                    <td><center><input disabled="disabled" id="chk-sts<?php echo $i+6; ?>" name"status2[]" type="checkbox" value="TRUE"></center></td>
                                </tr>
                            <?php } ?>
                            </tbody>
                        </table>
                    </div>
                </center>
            </div>
            <div class="row">
                <div class="col-sm-6 col-md-6 col-lg-6 col-xs-6">
                    <button id="btn-tutup" type="button" class="btn btn-primary btn-sm">TUTUP BUKU</button>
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
                <h4 class="modal-title" id="site-modal-label">List PT / SITE</h4>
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