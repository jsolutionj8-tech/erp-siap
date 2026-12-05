<!-- untuk commit -->
<!-- Page-Level Demo Scripts - Notifications - Use for reference -->
<script type="text/javascript">
var u_site = '<?php echo site_url("payroll/getSiteList"); ?>';
var u_akt = '<?php echo site_url("accounting/get_kode_aktivitas"); ?>';
var u_perk = '<?php echo site_url("accounting/get_kode_perkiraan"); ?>';
var u_lokasi = '<?php echo site_url("landclear/get_lokasi_list"); ?>';
</script>

<script src="<?php echo base_url();?>js/main/main.js"></script>
<script>
// tooltip demo
$(document).ready(function() {
    load_masking();
    $(document).on('click',"input[id^='optionLokasi']" ,function() {
        var len = $('#tbl-input-row').length;
        var sat = $('#tbl-input-row tr:first').find('td:nth-child(4)').find('input:text').val();
        
        if (len > 1 && (sat != "-" || sat != "")) {
            jAlert('HAPUS DETAIL TERLEBIH DAHULU', 'Warning');
            return false;
        }
    });

    $("#btn-nomer").click(function() {
        var site_id = $('#input-site-id').val();
        if (typeof site_id === "undefined" || site_id.length == 0) {
            jAlert('KODE PT KOSONG!','Warning');
            return false;
        }else{
            var url = '<?php echo site_url("spk/get_list_kontrak_heading"); ?>';
            var param = $.param({ 'site-id' : site_id });
            
            $.ajax({ // ajax call starts
                type : 'POST',
                url: url, // JQuery loads serverside.php
                dataType: 'json', // Choosing a JSON datatype
                data: param,
                success: function(data) // Variable data contains the data we get from serverside
                {   
                    var n = data.data.length;
                    var dor=   new Array;
                    if (n != 0) {
                        $('#global-modal-label').text('LIST KONKTRAK');
                        $('#global-sel-id').html('');
                        $('#global-sel-id').append('<tbody>');
                        var html = "";
                        $.each(data.data, function(i,row){
                            dor["no_kontrak"]    = $.trim(row.no_kontrak);
                            dor["tgl_penunjukkan"] = $.trim(row.tgl_penunjukkan);
                            dor["nama_kontraktor"] = $.trim(row.nama_kontraktor);
                            html+= '<tr>'
                                        +'<td>'+dor["no_kontrak"]+'</td>'
                                        +'<td>'+dor["tgl_penunjukkan"]+'</td>'
                                        +'<td>'+dor["nama_kontraktor"]+'</td>'
                                    +'</tr>';
                        });
                        $('#global-sel-id').attr('modal','kontrak_list');
                        $('#global-sel-id').append(html);
                        $('#global-sel-id').append('</tbody>');
                        $('#global-modal').modal('show');
                        
                    }else{
                        jAlert('LIST KONTRAK KOSONG!', 'Warning');
                    }
                }
            });
        }
    });

    $("#btn-proses").click(function() {
        var site_id = $('#input-site-id').val();
        var nomer_id = $('#nomer-id').val();
        if (typeof site_id === "undefined" || site_id.length == 0) {
            jAlert('KODE PT KOSONG!','Warning');
            return false;
        }else if (typeof nomer_id === "undefined" || nomer_id.length == 0) {
            jAlert('Tidak Ada data yang di proses...!', 'Warning');
            return false;
        }else{
            jConfirm('Data SPK (Surat Perintah Kerja) akan ditutup ...?', 'Confirmation Dialog', function(r) {
                if(r){
                    //check heading
                    var check = new Array();
                    $('#head-modul :input').not(':button, .n_need').each(function(i,row){
                        var value = $(this).val();
                        check.push(value);
                    });

                    if(jQuery.inArray('', check )!= -1){
                        jAlert("Heading ada yang kosong!","Warning");
                        return false;
                    };

                    var dis = new Array();
                    $(".form-submit :input").not('.n_need').each(function(i,row){
                        if ($(this).attr('disabled') == 'disabled') {
                          dis.push($(this).attr('id'));  
                        };
                    });
                    
                    $(".form-submit :input").not(':button, .n_need').removeAttr('disabled');

                    event.preventDefault();
                    $(".backdrop").css("display","block");
                    $(".modals").css("display","block");
                    $.ajax({ // ajax call starts
                        type : 'POST',
                        url: $('.form-submit').attr('action'), // JQuery loads serverside.php
                        dataType: 'json', // Choosing a JSON datatype
                        data: $('.form-submit').serialize(),
                        success: function(data) // Variable data contains the data we get from serverside
                        {   
                            if(data.output == 'true'){
                                $("form :input").val('');
                                jAlert("Proses tutup kontrak telah selesai !!!",'Warning');
                            }else{
                                $.each(dis, function( key, value ) {
                                    $('#'+value).attr('disabled','disabled');
                                });
                                jAlert("Error!","WARNING");
                            }
                            $(".backdrop").css("display","none");
                            $(".modals").css("display","none");
                        },
                        error: function(XMLHttpRequest, textStatus, errorThrown) {
                            $.each(dis, function( key, value ) {
                                $('#'+value).attr('disabled','disabled');
                            });
                            jAlert("Error "+errorThrown,'WARNING');
                            $(".backdrop").css("display","none");
                            $(".modals").css("display","none");
                        }   
                    });
                    return false;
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
            if (typeof row[3] !== "undefined" && row[2] != "") {
                $('#input-site-id').val($.trim(row[0]));
                get_site_name('<?php echo site_url("accounting/get_accounting_pt_name"); ?>',$.trim(row[0]),$.trim(row[1]));
                $('#global-modal').modal('hide');
            }
        }else if(modal == 'kontrak_list'){
            if (typeof row[0] !== "undefined") {
                $('#nomer-id').val($.trim(row[0]));
                $('#input-date').val($.trim(row[1]));

                var url = '<?php echo site_url("spk/get_list_kontrak_detail"); ?>';
                var param = $.param({ 'site-id' : $('#input-site-id').val() , 'nomer-id' : $.trim(row[0]) });
                
                $.ajax({ // ajax call starts
                    type : 'POST',
                    url: url, // JQuery loads serverside.php
                    dataType: 'json', // Choosing a JSON datatype
                    data: param,
                    success: function(data) // Variable data contains the data we get from serverside
                    {   
                       var n = data.data.length;
                        if (n != 0) {
                            var masa1 = $.trim(data.data[0].tgl_mulai);
                            var masa2 = $.trim(data.data[0].tgl_akhir);
                            var k_kontraktor = $.trim(data.data[0].kode_kontraktor);
                            var n_kontraktor = $.trim(data.data[0].nama_kontraktor);
                            var n_proyek = $.trim(data.data[0].nama_proyek);
                            var k_kelompok = $.trim(data.data[0].kelompok);
                            var n_kelompok = $.trim(data.data[0].nama_kelompok);
                            var t_kontrak = $.trim(data.data[0].nilai_kontrak);
                            var terbilang = $.trim(data.data[0].terbilang);
                            var lama_retensi = $.trim(data.data[0].lama_retensi);

                            $('#masa1').val(masa1);
                            $('#masa2').val(masa2);
                            $('#kontraktor').val(k_kontraktor);
                            $('#kontraktor-name').val(n_kontraktor);
                            $('#proyek-id').val(n_proyek);
                            $('#pekerjaan-id').val(k_kelompok);
                            $('#pekerjaan-name').val(n_kelompok);
                            $('#total-id').autoNumeric('set',t_kontrak);
                            $('#terbilang-id').val('# '+terbilang+' #');
                            $('#lama_retensi').val(lama_retensi);
                            load_masking();
                        }
                    }
                });

                $('#global-modal').modal('hide');
                
            }    
        }

    });
//end//
});

function load_masking(){
    $('#total-id').autoNumeric('init', {aSep: '.', aDec: ','});
}
</script>

<h1 class="page-header">Tutup Kontrak</h1>
<h5><a href="<?php echo site_url('spk');?>">SPK & BAHP</a> / Tutup Kontrak</h5>
<div class="panel panel-default">
    <div class="panel-heading header-container">
        <div class="row">
            <div class="col-sm-12 col-md-12 col-lg-12 col-xs-12">
                <div class="form-inline">
                    <center>
                        <label style="font-size:24px;" class="header-label">Tutup Kontrak</label>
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
        <form role="form" method="POST" action="<?php echo site_url('spk/proses_tutup_kontrak'); ?>" class="form-submit" name="" sync="sync">
        <!--##-->
        <input id="modul" value="spk:trans_tutup" style="display:none;"/>
        <input id="method" name="method" value="insert" style="display:none;"/>
        <input id="pool" name="pool" value="" style="display:none;"/>
        <input id="selectedRow" name="selectedRow" type="text" value="0" style="display:none;"/>
        <input id="user" style="display:none;" value="<?php echo $this->session->userdata['logged_in']['iduser']; ?>">
        <input id="month" style="display:none;" value="<?php echo date("m");  ?>">
        <input id="year" style="display:none;" value="<?php echo date("Y");  ?>">
        <input name="is_report" value="no" style="display:none;"/>
        <!--##-->   
        <div class="row-fluid">
            <!--MIDDLE COL-->
            <div class="col-sm-12 col-md-12 col-lg-12 col-xs-12">
                <div class="row">
                    <div class="col-sm-2 col-md-3 col-lg-2 col-xs-2">
                        <div class="form-group">
                            <label>PT/SITE</label>
                            <div class="input-group custom-search-form">
                                <input class="form-control" id="input-site-id" name="input-site-id" value="<?php if(isset($site_id)){ echo $site_id; } ?>" readonly="readonly">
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
                            <input class="form-control n_need" readonly="readonly" id="input-site-name" value="<?php if(isset($site['nama_pt'])){ echo $site_fullname." - ".$site['nama_pt']; } ?>">
                        </div>
                    </div>
                </div>
                <div class="separator">&nbsp;</div>
                <div class="row">
                    <div class="col-sm-10 col-md-9 col-lg-10 col-xs-10">
                        <div class="form-group">
                            <label>Nomer Kontrak</label>
                            <div class="input-group custom-search-form">
                                <input class="form-control" id="nomer-id" name="nomer-id" readonly="readonly">
                                <span class="input-group-btn">
                                    <button id="btn-nomer" class="btn btn-default" type="button">
                                        <i class="fa fa-chevron-down"></i>
                                    </button>
                                </span>
                            </div>
                        </div>
                    </div>
                    <div class="col-sm-2 col-md-3 col-lg-2 col-xs-2">
                        <div class="form-group">
                            <label>Tanggal Kontrak</label>
                            <input id="input-date" name="input-date" class="form-control datetime" value="<?php echo date('d/m/Y'); ?>" readonly="readonly"/>
                        </div>
                    </div>
                </div>
                <div class="separator">&nbsp;</div>
            </div>

            <!--LEFT COL-->
            <div class="col-sm-6 col-md-6 col-lg-6 col-xs-6">
                
                <div class="separator">&nbsp;</div>
                <div class="row">
                    <div class="col-sm-4 col-md-4 col-lg-4 col-xs-4">
                        <div class="form-group">
                            <label>Masa Kontrak</label>
                            <input id="masa1" name="masa1" class="form-control n_need" readonly="readonly"/>
                        </div>
                    </div>
                    <div class="col-sm-4 col-md-4 col-lg-4 col-xs-4">
                        <div class="form-group">
                            <label>&nbsp;</label>
                            <input id="masa2" name="masa2" class="form-control n_need" readonly="readonly"/>
                        </div>
                    </div>
                    <div class="col-sm-4 col-md-4 col-lg-4 col-xs-4">
                        <div class="form-group">
                            <label>Lama Retensi</label>
                            <input id="lama_retensi" name="lama_retensi" class="form-control"/>
                        </div>
                    </div>
                </div>
                <div class="separator">&nbsp;</div>
                <div class="row">
                    <div class="col-sm-12 col-md-12 col-lg-12 col-xs-12">
                        <label>Nama Proyek</label>
                        <input id="proyek-id" name="proyek" class="form-control n_need" readonly="readonly"/>
                    </div>
                </div>
            </div>
            <!--RIGHT COL-->
            <div class="col-sm-6 col-md-6 col-lg-6 col-xs-6">
                <div class="separator">&nbsp;</div>
                <div class="row">
                    <div class="col-sm-4 col-md-5 col-lg-4 col-xs-4">
                        <div class="form-group">
                            <label>Kontraktor</label>
                            <div class="input-group custom-search-form">
                                <input class="form-control n_need" id="kontraktor" name="kontraktor" value="<?php if(isset($k_kontraktor)){ echo $k_kontraktor; } ?>" readonly="readonly">
                            </div>
                        </div>
                    </div>
                    <div class="col-sm-8 col-md-7 col-lg-8 col-xs-8">
                        <label>&nbsp;</label>
                        <div class="form-group">
                            <input class="form-control n_need" readonly="readonly" id="kontraktor-name" value="<?php if(isset($n_kontraktor)){ echo $n_kontraktor; } ?>">
                        </div>
                    </div>
                </div>
                <div class="separator">&nbsp;</div>
                <div class="row">
                    <div class="col-sm-4 col-md-5 col-lg-4 col-xs-4">
                        <div class="form-group">
                            <label>Jenis Pekerjaan</label>
                            <div class="input-group custom-search-form">
                                <input class="form-control n_need" id="pekerjaan-id" name="pekerjaan-id" value="<?php if(isset($k_kontraktor)){ echo $k_kontraktor; } ?>" readonly="readonly">
                            </div>
                        </div>
                    </div>
                    <div class="col-sm-8 col-md-7 col-lg-8 col-xs-8">
                        <label>&nbsp;</label>
                        <div class="form-group">
                            <input class="form-control n_need" readonly="readonly" id="pekerjaan-name" value="<?php if(isset($n_kontraktor)){ echo $n_kontraktor; } ?>">
                        </div>
                    </div>
                </div>
                <div class="separator">&nbsp;</div>
            </div>
            <!--MIDDLE COL-->
            <div class="col-sm-12 col-md-12 col-lg-12 col-xs-12">
                <div class="separator">&nbsp;</div>
                <div class="separator">&nbsp;</div>
                <div class="row">
                    <div class="col-sm-12 col-md-12 col-lg-12 col-xs-12">
                        <label>Total :</label>
                        <div class="form-group">
                             <input id="total-id" name="total-id" readonly="readonly" class="form-control number-container n_need" value="<?php if(isset($t_head)){ echo $t_head; }else{ echo '0'; }?>">
                        </div>
                    </div>
                </div>
                <div class="separator">&nbsp;</div>
                <div class="row">
                    <div class="col-sm-12 col-md-12 col-lg-12 col-xs-12">
                        <label>Terbilang :</label>
                        <div class="form-group">
                             <input id="terbilang-id" name="terbilang-id" readonly="readonly" class="form-control centering n_need" value="<?php if(isset($terbilang)){ echo '# '.$terbilang.' #'; }?>">
                        </div>
                    </div>
                </div>
                <div class="separator">&nbsp;</div>
                <div class="row">
                    <div class="col-sm-12 col-md-12 col-lg-12 col-xs-12">
                        <label>Keterangan</label>
                        <textarea name="keterangan" class="form-control n_need" rows="4" style="resize: none;height:104px;"></textarea>
                    </div>
                </div>
                <div class="separator">&nbsp;</div>
                <div class="row">
                    <div class="col-sm-12 col-md-12 col-lg-12 col-xs-12">
                        <button id="btn-proses" type="button" class="btn btn-danger btn-sm">PROSES</button>
                    </div>
                </div>
            </div>
        </div>
        </form>         
    </div>
</div>

<!-- Modal -->
<div class="modal fade" id="global-modal" tabindex="-1" role="dialog" aria-labelledby="global-modal-label" aria-hidden="true">
    <div id="o-width" class="modal-dialog">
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