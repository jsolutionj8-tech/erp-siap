<script type="text/javascript" src="<?php echo base_url();?>js/crud.js"></script> 
<script src="<?php echo base_url();?>js/main/global_modal.js"></script>
<script src="<?php echo base_url();?>js/main/global_component.js"></script>
<script>
// tooltip demo

$(document).keyup(function(e) {
     if (e.keyCode == 27) { // escape key maps to keycode `27`
        $('html').css('overflow-y','auto');
    }
});

$(document).ready(function() {
	loadDelimiter();
    $('#form-modal').modal('hide');
    var penampung = new Array();

    //CONTROLLER MAIN FORM
    load_masking();
    $("#btn-entry").click(function() {
        var kode_pt = $('#input-site-id').val();
        var ktp = $('#ktp_id').val();
        var k_persil = $('#persil_id').val();

        if (kode_pt.length == 0 || ktp.length == 0 || k_persil.length == 0) {
            jAlert("Kode PT, KTP atau Kode Persil kosong Bos!!","Warning");
        }else{
            $('#form-modal').modal('show');
            $('html').css('overflow-y','hidden');
        }
    });

    //CONTROLLER MODAL FORM

    $(document).on('click', '#global-sel-id tr' ,function() {

        var row = $(this).find('td').map(function() {
           return $(this).text();
        }).get();

        var modal = $('#global-sel-id').attr('modal');

        if (modal == 'site_list') {
            if (typeof row[1] !== "undefined" && row[0] != "") {
                $('#kode_pt').val($.trim(row[0]));
                get_site_name('<?php echo site_url("accounting/get_accounting_pt_name"); ?>',$.trim(row[0]),$.trim(row[1]));
                $('#no_lokasi').val($.trim(row[2]));
                $('#global-modal').modal('hide');
            }
        }else if (modal == 'noreg_list') {
            if (typeof row[0] !== "undefined") {
                $('#nomer-id').val($.trim(row[0]));
                $('#tgl').val($.trim(row[1]));
                $('#global-modal').modal('hide');
        
            }
        }
    });
});

function load_masking(){
    $('input[id^="harga_"],input[id^="total_"],#t_nilai_tanah,#t_inti').autoNumeric('init', {aSep: '.', aDec: ','});   
    $('input[id^="total"]').autoNumeric('init', {aSep: '.', aDec: ','});  
}

</script>
<h1 class="page-header">Report Permohonan Dana Pembebasan Lahan</h1>

<div class="panel panel-default">
    <div class="panel-heading">
        <div class="row">
            <div class="col-sm-12 col-md-12 col-lg-12 col-xs-12">
                <div class="form-inline">
                    <center>
                        <label style="font-size:24px;">Report Permohonan Dana Pembebasan Lahan</label>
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
        <form role="form" method="POST" action="<?php echo site_url('landclear/cetak_dpl'); ?>"  class="report_form" target="_blank">
            <div class="row-fluid">
                <!--LEFT COL-->
                <div class="col-sm-6 col-md-6 col-lg-9 col-xs-6">
    <input name="is_report" value="yes" style="display:none;"/>             
                  <div class="row">
                            <div class="col-sm-2 col-md-3 col-lg-2 col-xs-2">
                                <div class="form-group">
                                    <label>PT/SITE</label>
                                    <div class="input-group custom-search-form">
                                        <input class="form-control" id="kode_pt" name="kode_pt" readonly="readonly" value="<?php if(isset($kode_pt)){ echo $kode_pt; } ?>">

                                        <input class="n_need form-control" id="no_lokasi" style="display:none;">
                                        <span class="input-group-btn">
                                            <button id="btn-pt" class="btn btn-default btn-modal" type="button" url="<?php echo site_url('accounting/list_site'); ?>" label="PT/SITE" attr-option="1" attr-table="kode_pt#no_lokasi#area#nama_pt#option_level" attr-hidden="no_lokasi#option_level" attr-target="site_list">
                                                <i class="fa fa-chevron-down"></i>
                                            </button>
                                        </span>
                                    </div>
                                </div>
                            </div>
                            <div class="col-sm-10 col-md-9 col-lg-9 col-xs-10">
                                <label>&nbsp;</label>
                                <div class="form-group">
                                    <input class="n_need form-control" readonly="readonly" id="nama_pt" value="<?php if(isset($nama_pt)){ echo $nama_pt; } ?>">
                                </div>
                            </div>
                        </div>  
                    
                    <div class="separator">&nbsp;</div>
                    <div class="row">
                        <div class="col-sm-12 col-md-12 col-lg-6 col-xs-12">
                            <label>Nomor Register</label>
                            <div class="input-group custom-search-form">
                                <input id="nomer-id" name="nomer-id" class="form-control" value="">
                                <span class="input-group-btn">
                                    <button id="btn-noreg" class="btn btn-default btn-modal" type="button" url="<?php echo site_url("landclear/get_list_dpl"); ?>" label="List NOREG"   attr-required="#kode_pt" attr-coloumn="kode_pt" attr-table="noreg#tgls" attr-target="noreg_list" attr-hidden="" >
                                                <i class="fa fa-chevron-down"></i>
                                            </button>
                                </span>
                            </div>
                        </div>
                    </div>
                    
                    
                </div>
                <!--LEFT COL-->
                <div class="col-sm-6 col-md-6 col-lg-7 col-xs-6">
                    
                    
                    
                    <div class="row">
                        <div class="col-sm-4 col-md-5 col-lg-4 col-xs-4">
                            <label>Tgl Permohonan</label>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-sm-4 col-md-5 col-lg-4 col-xs-4">
                            <input id="date1" name="date1" class="form-control datetime" value="<?php echo date('01/m/Y'); ?>"/>
                        </div>
                        <div class="col-sm-1 col-md-2 col-lg-1 col-xs-1" style="padding-top:5px;">
                            <label>s.d</label>
                        </div>
                        <div class="col-sm-4 col-md-5 col-lg-4 col-xs-4">
                            <input id="date2" name="date2" class="form-control datetime" value="<?php echo date('d/m/Y'); ?>"/>
                        </div>
                    </div>
                    <div class="separator">&nbsp;</div>
                     <br>
                    
                </div>
            </div>
            <div class="row">&nbsp;</div>
            <div class="row">&nbsp;</div>
            <div style="padding-left:15px;">
                <div class="row">
                    <div class="col-md-6">
                        <button id="btn-submit1" name="tipe" value="1" type="submit" class="btn btn-primary" title="Cetak Rekap DPL" ><p class="fa fa-file-text" style="margin:0 0 0px;"></p></button> 
                         <button id="btn-submit2" name="tipe" value="2" type="submit" class="btn btn-primary" title="Cetak Detail DPL" ><p class="fa fa-file-text" style="margin:0 0 0px;"></p></button>
                    </div>
                </div>
            </div>
        </form>         
    </div>
</div>

<!-- Modal -->
<div class="modal fade" id="global-modal" tabindex="-1" role="dialog" aria-labelledby="global-modal-label" aria-hidden="true">
    <div class="modal-dialog">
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