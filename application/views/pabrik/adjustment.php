<?php 
    $headDisabled="";
    $disabled="";
    if (isset($flag) && $flag == '2'){
        $disabled = "disabled";
    }
?>
<!-- untuk commit -->
<!-- Page-Level Demo Scripts - Notifications - Use for reference -->
<script src="<?php echo base_url();?>js/main/global_modal.js"></script>
<script src="<?php echo base_url();?>js/main/global_component.js"></script>
<script src="<?php echo base_url();?>js/main/global_proses.js"></script>
<script>
$(document).ready(function() {
    load_masking();

    $(document).on('click', '#global-sel-id tr' ,function() {
        var row = $(this).find('td').map(function() {
           return $(this).text();
        }).get();

        var modal = $('#global-sel-id').attr('modal');
        if (modal == 'site_list') {
            if (typeof row[0] !== "undefined" && row[1] != "") {
                $('#kode_pt').val($.trim(row[0]));
                get_site_name('<?php echo site_url("accounting/get_accounting_pt_name"); ?>',$.trim(row[0]),$.trim(row[1]));
                $('#no_lokasi').val($.trim(row[2]));
                $('#global-modal').modal('hide');

                var url = '<?php echo site_url("accounting/get_by_pt"); ?>/'+$.trim(row[0]);
                $.ajax({ // ajax call starts
                    type : 'POST',
                    url: url, // JQuery loads serverside.php
                    dataType: 'json', // Choosing a JSON datatype
                    data: null,
                    success: function(data) // Variable data contains the data we get from serverside
                    {   
                        var n = data.data.length;
                        if (n != 0) {
                            $.each(data.data, function(i,row){
                                $('#max_value').val(row.nilai);
                            });
                        }else{
                            $('#max_value').val('0');
                        }
                    }
                });
            }
        }
    else if (modal.indexOf('list_npk') >= 0) {
            if (typeof row[0] !== "undefined") {
                var index = modal.replace('list_npk','');
                $('#kode_npk'+index).val($.trim(row[0]));
                $('#nama_npk'+index).val($.trim(row[1]));
                $('#global-modal').modal('hide');
            }
        }  
    });

    
    $("#btn-proses").click(function() {
        var kode_pt = $('#kode_pt').val();
        if (typeof kode_pt === "undefined" || kode_pt.length == 0) {
            jAlert('KODE PT KOSONG!','Warning');
            return false;
        }else{
            var url = '<?php echo site_url("pabrik/get_last_adj"); ?>';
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
                    var full_kode = 'ADJ.'+zero.pad(no_akhir)+'/'+kode_pt+'/'+month+'-'+year+'-'+user;
                    $('#nomer-id').val(full_kode);
                    $('#btn-proses').prop('disabled',true);
                }
            });    
        }
    });
    $('#btn-proses-detail').click(function(){
        var kode_pt = $('#kode_pt').val();
        var nomer_id = $('#nomer-id').val();
        var tgl_awal = $('#tgl_awal').val();
        var tgl_akhir = $('#tgl_akhir').val();
        var lokasi = $('input[id^="optionLokasi"]:checked').val();

        var url = '<?php echo site_url("pabrik/get_suplier_adjustment"); ?>';
        var param = $.param({'kode_pt' : kode_pt,'lokasi' : lokasi, 'tgl_awal' : tgl_awal, 'tgl_akhir' : tgl_akhir});
        
        if (typeof kode_pt === "undefined" || kode_pt.length == 0) {
            jAlert('KODE PT TIDAK BOLEH KOSONG!','Warning');
            return false;
        }else if(nomer_id.length == 0)
            {
                jAlert('nomor adjustment harus disi','warning');
                return false;
            }
        else{
            $.ajax({ // ajax call starts
            type: 'POST',
            url: url, // JQuery loads serverside.php
            dataType: 'json', // Choosing a JSON datatype
            data: param,

            success: function(data) // Variable data contains the data we get from serverside
             { 
            var dor     =   new Array;
            var n = data.data.length;
            if (n != 0) {
                $('#table-body').html("");
                $.each(data.data, function(i,row){
                    
                    var _data = [$.trim(row.kode_suplier), //0
                                 $.trim(row.nama_suplier),//1
                                 $.trim(row.jumlah),//2
                                 parseFloat($.trim(row.harga)).toFixed(0),//3
                                 parseFloat($.trim(row.subsidi_harga)).toFixed(0),//4
                                 $.trim(row.tgl),//5
                                 parseFloat($.trim(row.b_bongkar_muat)),//6
                                 parseFloat($.trim(row.pph)),//7
                                 parseFloat($.trim(row.subtotal)).toFixed(0),//8
                                 parseFloat($.trim(row.subtotalnya)),//9
                                 parseFloat($.trim(row.nomor_npwp)).toFixed(0),//10
                                 $.trim(row.notiket),//11
                                 0,//12
                                ];
                                
                    append_table(i,_data);
                    
                    //update_lock('#btn-sync'+i,row.flag);
                    //next_lock('#btn-sync'+i,row.flag);
                    //calculate();
                });
                 hitung_total();
                 grand_total();
                $('#jml').html('Jumlah Baris :'+n);
            }else{
                reset_data();
                jAlert('Data Kosong!','Warning');        

            }
        }
    });
        }
    });
    $(document).on('change',"input[id^=harga_adj],input[id^=subsidi_adj]",function(){
    var index = $(this).closest('tr').attr('index');
    calculate(index);
    hitung_total();
    grand_total();
    });

    $('#btn-ubah-harga').click(function (event) {
    $(".backdrop").css("display","block");
      $(".modals").css("display","block");
        var pool = new Array();
        $('button[id^="btn-sync"]').each(function(i,row) {
            disabled_db = $(this).attr('disabled');
            pool.push(disabled_db);
        });

        if(jQuery.inArray('disabled', pool )!= -1){
            jAlert("Batal simpan terlebih dahulu!","Warning");
            return false;
        };
        
        //var nilaiSebelum = $('#nilai-dari').val();
        var rubahharga = $('#nilai-ke').val();
        if(rubahharga ==""){
            jAlert("Data kosong, silahkan isi dengan benar!","Warning");
            return false;
        }
        $("input:text[id^='harga_adj']").each(function(){
            
               $(this).val(rubahharga);       
        })
        $(".backdrop").css("display","none");
      $(".modals").css("display","none");
        $("input[id^=harga_adj]").trigger("change");
        $('#modal-nilai-hk').modal('hide');
    });
});
//end//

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
function add_row(){
    var len = $('#table-body tr:last').closest('tr').attr('index');
    var i = parseInt(len) + 1;
    var jum = parseInt(i)+1;
    var data = ['-','-','-','-','-','0','0','0','0','1'];
    append_table(i,data);

    $('#jml').html('Jumlah Baris :'+jum);
    load_masking();
}
function remove_row(){
    $('input[id^="chk-box"]:checked').closest('tr').remove();
    if ($('input[id^="chk-box"]').closest('table tr').length == 0) {
        reset_data();
    };

    var len = $('#table-body tr').length;
    var jum = parseInt(len);
    $('#jml').html('Jumlah Baris :'+jum);
}
function reset_data(){
    $('#table-body').html("");
    var data = ['','','','0','0','0','0','0','0','0','0','0','0','0','0','0','0','0','1'];
    append_table(0,data);
    $('#jml').html('Jumlah Baris :'+1);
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
function load_masking(){
    $('input[id^="qty"]').autoNumeric('init', {aSep: '.', aDec: ','});  
    $('input[id^="harga"]').autoNumeric('init', {aSep: '.', aDec: ','});
    $('input[id^="total"]').autoNumeric('init', {aSep: '.', aDec: ','});
    //$('input[id^="bmuat"]').autoNumeric('init', {aSep: '.', aDec: ','});
    //$('input[id^="pph"]').autoNumeric('init', {aSep: '.', aDec: ','});
    //$('input[id^="subtotalA"]').autoNumeric('init', {aSep: '.', aDec: ','});
   // $('input[id^="bmuat_adj"]').autoNumeric('init', {aSep: '.', aDec: ','});
    //$('input[id^="pph_adj"]').autoNumeric('init', {aSep: '.', aDec: ','});
    //$('input[id^="subtotal_adj"]').autoNumeric('init', {aSep: '.', aDec: ','});
    //$('input[id^="grandtotal"]').autoNumeric('init', {aSep: '.', aDec: ','});
    $('input[id^="totBmHD"]').autoNumeric('init', {aSep: '.', aDec: ','});
    $('input[id^="totPphHD"]').autoNumeric('init', {aSep: '.', aDec: ','});
    $('input[id^="totAllHD"]').autoNumeric('init', {aSep: '.', aDec: ','});
    $('input[id^="totalAdjHD"]').autoNumeric('init', {aSep: '.', aDec: ','});
    $('input[id^="totBmAdjHD"]').autoNumeric('init', {aSep: '.', aDec: ','});
    $('input[id^="totPphAdjHD"]').autoNumeric('init', {aSep: '.', aDec: ','});
    $('input[id^="totAllAdjHD"]').autoNumeric('init', {aSep: '.', aDec: ','});
    $('input[id^="grAdj"]').autoNumeric('init', {aSep: '.', aDec: ','});
    $('input[id^="grBM"]').autoNumeric('init', {aSep: '.', aDec: ','});
    $('input[id^="grPPH"]').autoNumeric('init', {aSep: '.', aDec: ','});
    $('input[id^="grtotal"]').autoNumeric('init', {aSep: '.', aDec: ','});
    $('input[id^="grtot_pph"]').autoNumeric('init', {aSep: '.', aDec: ','});
    $('input[id^="grtot_bm"]').autoNumeric('init', {aSep: '.', aDec: ','});
}
function calculate(index){

    var harganya     = $('#harga_adj'+index).autoNumeric('get');
    var subsidinya   = $('#subsidi_adj'+index).val();
    var qtynya       = $('#qty'+index).autoNumeric('get');
    var aa           = parseFloat(harganya)*parseFloat(qtynya);
    var bb           = parseFloat(subsidinya)*parseFloat(qtynya);
    var aabb         = parseFloat(aa)+parseFloat(bb);
    var aabbxx       = parseFloat(aabb).toFixed(2);

    $('#total_adj'+index).autoNumeric('set',aabbxx);

    var bmuat_barang = $('#bmuat_adj'+index).val().replace(/,/g, ".");
    var totAdj       = $('#total_adj'+index).autoNumeric('get');
    cek_npwp(index);
    var pphadj       = $('#pph_adj'+index).val().replace(/,/g, ".");
    
    var TotalAdj     = parseFloat(totAdj)-parseFloat(bmuat_barang)-parseFloat(pphadj);
    var TotalAdj2    = parseFloat(TotalAdj);
    
    $('#subtotal_adj'+index).val(TotalAdj2);
    
    var dtTotalAdj   = $('#subtotal_adj'+index).val().replace(/,/g, ".");
    var totalx       = $('#subtotalA'+index).val().replace(/,/g, ".");
    var grTotal      = parseFloat(dtTotalAdj)-parseFloat(totalx);
    var grTotal2     = parseFloat(grTotal);

    $('#grandtotal'+index).val(grTotal2);

    var pph1 = $('#pph'+index).val().replace(/,/g, ".");
    var grpph1 = parseFloat(pphadj)-parseFloat(pph1);
    var pphgrp = parseFloat(grpph1);
    $('#grtot_pph'+index).val(pphgrp);

    var bmuat1 = $('#bmuat'+index).val().replace(/,/g, ".");
    var grbm1 = parseFloat(bmuat_barang)-parseFloat(bmuat1);
    var bmgrp = parseFloat(grbm1);
    $('#grtot_bm'+index).autoNumeric('set',bmgrp);

}

function hitung_total(){
    total1        = 0;
    totalbm1      = 0
    totalpph1     = 0;
    subtotA1      = 0;
    total_adj1    = 0;
    bmuat_adj1    = 0;
    pph_adj1      = 0;
    subtotal_adj1 = 0;
    
      $("input[id^='nm_suplier']").each(function(){
        var index     = $(this).closest('tr').attr('index');
        total         = $('#total'+index).autoNumeric('get');
        total1        += parseFloat(total);
        
        totalbm       = $('#bmuat'+index).val().replace(/,/g, "."); // bongkar muat sebelum adjustment
        totalbm1      +=parseFloat(totalbm);
        
        totalpph      = $('#pph'+index).val(); // pph sebelum adjustment
        totalpph1     +=parseFloat(totalpph.replace(/,/g, "."));
        
        subtotA       = $('#subtotalA'+index).val(); // subtotal sebelum adjustment
        subtotA1      += parseFloat(subtotA.replace(/,/g, "."));
        
        total_adj     = $('#total_adj'+index).autoNumeric('get'); // TOTAL setelah adjustment
        total_adj1    +=parseFloat(total_adj);
        
        bmuat_adj     = $('#bmuat_adj'+index).val().replace(/,/g, "."); // BONGKAR MUAT setelah adjustment
        bmuat_adj1    +=parseFloat(bmuat_adj);
        
        pph_adj       = $('#pph_adj'+index).val(); // PPH setelah adjustment 
        pph_adj1      += parseFloat(pph_adj.replace(/,/g, "."));
        
        subtotal_adj  = $('#subtotal_adj'+index).val(); // SUBTOTAL setelah adjustment
        subtotal_adj1 += parseFloat(subtotal_adj.replace(/,/g, "."));

     });
       var total1        = parseFloat(total1).toFixed(0);
       var totalbm1      = parseFloat(totalbm1).toFixed(0);
       var totalpph1     = parseFloat(totalpph1).toFixed(0);
       var subtotA1      = parseFloat(subtotA1).toFixed(0);
       
       var total_adj1    = parseFloat(total_adj1).toFixed(0);
       var bmuat_adj1    = parseFloat(bmuat_adj1).toFixed(0);
       var pph_adj1      = parseFloat(pph_adj1).toFixed(0);
       var subtotal_adj1 = parseFloat(subtotal_adj1).toFixed(0);
       var subtot_adj = total_adj1-bmuat_adj1-pph_adj1;  

      $('#totalHD').autoNumeric('set',total1);
      $('#totBmHD').autoNumeric('set',totalbm1);
      $('#totPphHD').autoNumeric('set',totalpph1);
      $('#totAllHD').autoNumeric('set',subtotA1);

      $('#totalAdjHD').autoNumeric('set',total_adj1);
      $('#totBmAdjHD').autoNumeric('set',bmuat_adj1);
      $('#totPphAdjHD').autoNumeric('set',pph_adj1);
      $('#totAllAdjHD').autoNumeric('set',subtot_adj);
      
}
function grand_total(){
    
        var totAdjhd         = $('#totalAdjHD').autoNumeric('get');
        var tot              = $('#totAllAdjHD').autoNumeric('get');
        var tot_pph_adj      = $('#totPphAdjHD').autoNumeric('get');
        var tot_bml_adj      = $('#totBmAdjHD').autoNumeric('get'); 

        var total1           = $('#totalHD').autoNumeric('get');
        var totalbm1         = $('#totBmHD').autoNumeric('get');
        var totalpph1        = $('#totPphHD').autoNumeric('get');
        var subtotA1         = $('#totAllHD').autoNumeric('get');

      var adjhit = parseFloat(totAdjhd)-parseFloat(total1); // adjustment
      var adjust = adjhit.toFixed(0);

      var adjbm = parseFloat(tot_bml_adj)-parseFloat(totalbm1);
      var adjbm1 = adjbm.toFixed(0);

      var adjpph = parseFloat(tot_pph_adj)-parseFloat(totalpph1);
      var adjpph1 = adjpph.toFixed(0);

      var adjsub = parseFloat(tot)-parseFloat(subtotA1);
      var adjsub1 = adjsub.toFixed(0);

      $('#grAdj').autoNumeric('set',adjust);
      $('#grBM').autoNumeric('set',adjbm1);
      $('#grPPH').autoNumeric('set',adjpph1);
      var grtot = adjust-adjbm1-adjpph1;
      $('#grtotal').autoNumeric('set',grtot);
}
function cek_npwp(x){
    var npwpnya = $('#npwp'+x).val();
    var bmuat_barang = $('#bmuat_adj'+x).val().replace(/,/g, ".");
    var total_adjnya = $('#total_adj'+x).autoNumeric('get');
    //debugger;
        if(npwpnya =='')
        {
            var pphnya = (parseFloat(total_adjnya)-parseFloat(bmuat_barang))*(0.5/100);
            //var pph =pphnya.toString().replace(".", ",");
            var pph = parseFloat(pphnya);
            
            $('#pph_adj'+x).val(pph);
        }else
        {
            var pphnya = (parseFloat(total_adjnya)-parseFloat(bmuat_barang))*(0.25/100);
            //var pph =pphnya.toString().replace(".", ",");
            var pph = parseFloat(pphnya);
            $('#pph_adj'+x).val(pph);

        }
}
function append_table(x,data){
   
   //var totalnya  $('#total'+x).val(hargatot);
  // debugger;
    $('#table-body').append('<tr index="'+x+'">'
                                           +'<td height="50">'
                                           +'<input id="chk-box'+x+'" type="checkbox"/>'
                                           +'<div id="flag'+x+'" value="1" class="flag"></div>'
                                           +'</td>'
                                           +'<td>'
                                           +'<button id="btn-sync'+x+'" type="button" class="btn btn-sync btn-sm">'
                                           +'<p id="sync'+x+'" class="fa  fa-rotate-right" style="margin:0 0 0px;"></p>'
                                           +'<p id="de-sync'+x+'" class="fa  fa-refresh" style="margin:0 0 0px;display:none;" ></p>'
                                           +'</button>'
                                           +'</td>'
                                           +'<td class="col-sm-1 col-md-1 col-lg-1 col-xs-1"><input class="form-control detail datetime" id="tgl_detail'+x+'" readonly="readonly"  style="width:100px; text-align:right;" name="tgl_detail[]" value="'+data[5]+'"></td>'
                                        +'<td class="col-sm-1 col-md-1 col-lg-1 col-xs-1">'
                                        +'<div class="input-group custom-search-form">'
                                        +'<input class="primary-key form-control" id="notiket'+x+'" name="notiket[]" readonly="readonly" style="width:200px;" value="'+data[11]+'"></div></td>'
                                           +'<td class="col-sm-1 col-md-1 col-lg-1 col-xs-1">'
                                           +'<div class="input-group custom-search-form">'
                                           +'<input class="form-control" id="nm_suplier'+x+'" name="nm_suplier[]" readonly="readonly" style="width:200px;" value="'+data[1]+'">'
                                           +'<input class="form-control" id="kdsuplier_hidden'+x+'" name="kdsuplier_hidden[]"  style="display:none;" value="'+data[0]+'">'
                                          +'<span class="input-group-btn">'
                                           +'</span>'
                                           +'</div>'
                                           +'</td>'
                                           +'<td><input id="qty'+x+'" name="qty[]" class="form-control field-container cursor-point" readonly="readonly" value="'+data[2]+'" style="width:120px;"></td>'
                                           +'<td><input id="harga'+x+'" name="harga[]" class="form-control" readonly="readonly" value="'+data[3]+'" style="width:120px; text-align:right;"></td>'
                                           +'<td><input id="subsidi'+x+'" name="subsidi[]" class="form-control"  readonly="readonly" style="width:120px; text-align:right;" value="'+data[4]+'"></td>'                                           +'<td class="col-sm-1 col-md-2 col-lg-1 col-xs-2"><input id="total'+x+'" name="total[]" readonly="readonly" class="form-control" value="'+data[8]+'" style="width:150px; text-align:right;"></td>'
                                           +'<td><input id="bmuat'+x+'" name="bmuat[]" readonly="readonly" class="form-control" value="'+data[6]+'" style="width:150px; text-align:right;"></td>'
                                           +'<td><input id="pph'+x+'" name="pph[]" readonly="readonly" class="form-control" value="'+data[7]+'" style="width:150px; text-align:right;"></td>'
                                           +'<td><input id="subtotalA'+x+'" name="subtotalA[]" readonly="readonly" class="form-control" value="'+data[9]+'" style="width:150px; text-align:right;"></td>'
                                           +'<td><input id="harga_adj'+x+'" name="harga_adj[]" class="form-control field-container" style="width:120px; text-align:right" value="'+data[3]+'"></td>'
                                           +'<td><input id="subsidi_adj'+x+'" value="'+data[4]+'" name="subsidi_adj[]" class="form-control" style="width:120px; text-align:right"></td>'
                                           +'<td class="col-sm-1 col-md-2 col-lg-1 col-xs-1"><input id="total_adj'+x+'" name="total_adj[]" class="form-control"  readonly="readonly" style="width:120px; text-align:right" value="'+data[8]+'"></td>'
                                           +'<td class="col-sm-1 col-md-2 col-lg-1 col-xs-1"><input id="bmuat_adj'+x+'" name="bmuat_adj[]" class="form-control"  readonly="readonly" style="width:120px; text-align:right" value="'+data[6]+'"></td>'
                                           +'<td class="col-sm-1 col-md-2 col-lg-1 col-xs-1"><input id="pph_adj'+x+'" name="pph_adj[]" class="form-control"  readonly="readonly" style="width:120px; text-align:right" value="'+data[7]+'"></td>'
                                           +'<td class="col-sm-1 col-md-2 col-lg-1 col-xs-1"><input id="subtotal_adj'+x+'" name="subtotal_adj[]" class="form-control"  readonly="readonly" style="width:120px; text-align:right" value="'+data[9]+'"></td>'
                                           +'<td class="col-sm-1 col-md-2 col-lg-1 col-xs-1"><input id="grandtotal'+x+'" name="grandtotal[]" class="form-control"  readonly="readonly" style="width:120px; text-align:right" value="0"></td>'
                                           +'<td class="col-sm-1 col-md-2 col-lg-1 col-xs-1"><input id="npwp'+x+'" name="npwp[]" class="form-control" type="hidden" value="'+data[10]+'"><input id="grtot_pph'+x+'" name="grtot_pph[]" class="form-control" type="hidden" style="width:120px; text-align:right" value="0"><input id="grtot_bm'+x+'" name="grtot_bm[]" class="form-control" type="hidden" value="0" style="width:120px; text-align:right"></td>'
                                           +'</tr>');
    load_masking();
}
</script>
<h1 class="page-header">Permohonan Adjustment</h1>
<div class="panel panel-default">
    <div class="panel-heading header-container">
        <div class="row">
            <div class="col-sm-12 col-md-12 col-lg-12 col-xs-12">
                <div class="form-inline">
                    <center>
                        <label style="font-size:24px;" class="header-label"><h2 id="h_label3">Permohonan Adjustment</h2></label>
                        <div class="form-group">
                            <div id="blok-key" class="col-md-2" <?php if (isset($flag) && $flag == '2'){echo trim("style='display:block;'");}else{echo trim("style='display:none;'");}?>>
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
        <form role="form" method="POST" action="<?php echo site_url('pabrik/proses_adjustment'); ?>" class="form-submit" name="" sync="sync">
        <!--##-->
        <div id="top-modul">
            <input id="modul" value="trans" style="display:none;"/>
            <input id="h_flag" value="<?php if(isset($h_flag)){ echo $h_flag; }else{ echo '1'; }?>" style="display:none;"/>
            <input id="method" name="method" value="insert:all" style="display:none;"/>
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
                        <div class="col-lg-12">
                    <div class="col-lg-3 col-md-4">
                        <div class="form-group">
                            <div class="panel panel-default">
                            <div class="panel-heading">
                             <strong>   Lokasi </strong>
                            </div>
                            <div class="panel-body">
                                <div class="form-group">
                                    <label class="radio-inline">
                                        <input type="radio" class="radio heading" name="optionLokasi" id="optionLokasi1" value="1" <?php if(isset($lokasi)&&($lokasi=='1')){echo "checked ";}else if(!isset($lokasi)){echo "checked";}?> <?php echo $headDisabled; ?> > External
                                    </label>
                                    <label class="radio-inline">
                                        <input type="radio" disabled="disabled" class="radio heading" name="optionLokasi" id="optionLokasi2" value="2" <?php if(isset($lokasi)&&($lokasi=='2')){echo "checked ";}?> <?php echo $headDisabled; ?>>Internal
                                    </label>
                                </div>
                            </div>
                        </div>                           
                        </div>
                        </div>
                            </div>
                        <div class="col-sm-5 col-md-5 col-lg-2 col-xs-3">
                            <div class="form-group">
                                    <label>PT/SITE</label>
                                    <div class="input-group custom-search-form">
                                        <input class="form-control" id="kode_pt" name="kode_pt" value="<?php if(isset($kode_pt)){ echo $kode_pt; } ?>" readonly="readonly">
                                        <input class="n_need" id="no_lokasi" style="display:none;">
                                        <input class="n_need" id="max_value" value="0" style="display:none;">
                                        <span class="input-group-btn">
                                            <button <?php echo $disabled; ?> id="btn-pt" class="btn btn-default btn-modal" type="button" url="<?php echo site_url('accounting/list_site'); ?>" label="PT/SITE" attr-option="1" attr-table="kode_pt#no_lokasi#area#nama_pt#option_level" attr-hidden="no_lokasi#option_level" attr-target="site_list">
                                                <i class="fa fa-chevron-down"></i>
                                            </button>
                                        </span>
                                    </div>
                                </div>
                        </div>
                        <div class="col-sm-10 col-md-9 col-lg-10 col-xs-8">
                            <label>&nbsp;</label>
                                <div class="form-group">
                                    <input class="form-control n_need" readonly="readonly" id="nama_pt" value="<?php if(isset($site['nama_pt'])){ echo $site['nama_pt']; } ?>">
                                </div>                        </div>
                    </div>
                    <div class="separator">&nbsp;</div>
                </div>

                <!--LEFT COL-->
                <div class="col-sm-6 col-md-6 col-lg-6 col-xs-6">                  
                    
                    <div class="separator">&nbsp;</div>
                    <div class="row">
                        <div class="col-sm-9 col-md-7 col-lg-8 col-xs-12">
                            <div class="form-group">
                            <label>Nomor Adjustment</label>
                            <input id="nomer-id" name="nomer-id" class="form-control" readonly="readonly" value="<?php if(isset($noreg)){ echo $noreg; } ?>" >
                            </div>
                        </div>
                        <div class="col-sm-2 col-md-2 col-lg-2 col-xs-2">
                            <label>&nbsp;</label><br>
                            <button id="btn-proses" type="button" class="btn btn-success btn-sm proses" <?php if(isset($noreg)){ echo 'disabled="disabled"'; } ?> <?php echo $disabled; ?> >Proses </button>
                        </div>
                        
                    </div>
                    <div class="row" style="clear:both;">
               <div class="col-md-5 col-lg-3">
                        <div class="form-group">
                            <label>Keterangan</label>
                                <textarea name="ket" class="form-control detail"  id="ket" style="background-color:white !important; width:400px;" <?php echo $headDisabled;?>><?php if (isset($keterangan)){echo trim($keterangan);}?></textarea>
                        </div>
                    </div>
                </div>   
                                
                </div>
                <!--RIGHT COL-->
                <div class="col-sm-6 col-md-6 col-lg-6 col-xs-6">
                    <div class="separator">&nbsp;</div>
                    <div class="row">
                        <div class="col-sm-4 col-md-5 col-lg-4 col-xs-5">
                            <div class="form-group">
                                <label>Tanggal Permohonan</label>
                                <input <?php echo $disabled; ?> id="input-date" name="input-date" class="form-control datetime" value="<?php if(isset($tgl_trx)){ echo $tgl_trx; }else{ echo date('d/m/Y'); }?>"/>
                            </div>
                        </div>
                    </div>
                    <div class="row">&nbsp;</div>
                    
                                   
                    <div class="row">
                            <div class="col-sm-4 col-md-5 col-lg-4 col-xs-4">
                                <label>Periode Transaksi.</label>
                                <div class="input-group">
                                <input id="tgl_awal" name="tgl_awal" class="form-control datetime" value="<?php if(isset($tgl_awal)){ echo $tgl_awal; }else{ echo date('d/m/Y'); }?>" <?php echo $disabled; ?>/>
                              <div class="group_separator"><b>s.d</b></div> 
                                </div> 
                            </div>              
                            <div class="col-sm-3 col-md-3 col-lg-3 col-xs-3" style="margin-left:-20px;">

                                <label>&nbsp;</label>
                                <input id="tgl_akhir" name="tgl_akhir" class="form-control datetime" value="<?php if(isset($tgl_akhir)){ echo $tgl_akhir; }else{ echo date('d/m/Y'); }?>" <?php echo $disabled; ?>/>
                            </div>
                            <div class="col-sm-2 col-md-2 col-lg-3 col-xs-4">
                                <label>&nbsp;</label>
                                <button <?php echo $disabled; ?> id="btn-proses-detail" type="button" style="margin-top:23px;" class="btn btn-warning btn-sm proses">Get Data</button>
                            </div>
                        </div>
                </div>
                <!--  total -->
                <div class="col-sm-12 col-md-12 col-lg-12 col-xs-12">
                    <div class="col-lg-4">
                <div class="row"><h3><u>Sebelum Adjustment</u></h3></div>
                    <div class="row">
                        <div class="col-sm-7 col-md-7 col-lg-7 col-xs-7">
                            <h4>Total</h4>
                            <input id="totalHD" name="totalHD" class="form-control" value="<?php echo (isset($totalHD) ? trim($totalHD) : '0');?>" style="display:inline;font-size:20px;height:30px;text-align:right;" readonly="readonly"/>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-sm-7 col-md-7 col-lg-7 col-xs-7">
                            <h4>Total Bongkar Muat</h4>
                            <input name="totBmHD" id="totBmHD" class="form-control" value="<?php echo (isset($totBmHD) ? trim($totBmHD) : '0');?>" style="display:inline;font-size:20px;height:30px;text-align:right;" readonly="readonly"/>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-sm-7 col-md-7 col-lg-7 col-xs-7">
                            <h4>Total PPH</h4>
                          <input name="totPphHD" id="totPphHD" class="form-control" value="<?php echo (isset($totPphHD) ? trim($totPphHD) : '0');?>" style="display:inline;font-size:20px;height:30px;text-align:right;" readonly="readonly"/>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-sm-7 col-md-7 col-lg-7 col-xs-7">
                            <h4>Subtotal</h4>
                            <input name="totAllHD" id="totAllHD" class="form-control" value="<?php echo (isset($totAllHD) ? trim($totAllHD) : '0');?>" style="display:inline;font-size:20px;height:30px;text-align:right;" readonly="readonly"/>
                        </div>
                    </div>
                    </div>
                    <div class="col-lg-4">
                     <div class="row"><h3><u>Setelah Adjustment</u></h3></div>
                        <div class="row">
                        <div class="col-sm-7 col-md-7 col-lg-7 col-xs-7">
                            <h4>Total</h4>
                            <input name="totalAdjHD" id="totalAdjHD" class="form-control" value="<?php echo (isset($totalAdjHD) ? trim($totalAdjHD) : '0');?>" style="display:inline;font-size:20px;height:30px;text-align:right;" readonly="readonly"/>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-sm-7 col-md-7 col-lg-7 col-xs-7">
                            <h4>Total Bongkar Muat</h4>
                            <input name="totBmAdjHD" id="totBmAdjHD" class="form-control" value="<?php echo (isset($totBmAdjHD) ? trim($totBmAdjHD) : '0');?>" style="display:inline;font-size:20px;height:30px;text-align:right;" readonly="readonly"/>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-sm-7 col-md-7 col-lg-7 col-xs-7">
                            <h4>Total PPH</h4>
                            <input name="totPphAdjHD" id="totPphAdjHD" class="form-control" value="<?php echo (isset($totPphAdjHD) ? trim($totPphAdjHD) : '0');?>" style="display:inline;font-size:20px;height:30px;text-align:right;" readonly="readonly"/>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-sm-7 col-md-7 col-lg-7 col-xs-7">
                            <h4>Subtotal</h4>
                            <input name="totAllAdjHD" id="totAllAdjHD" class="form-control" value="<?php echo (isset($totAllAdjHD) ? trim($totAllAdjHD) : '0');?>" style="display:inline;font-size:20px;height:30px;text-align:right;" readonly="readonly"/>
                        </div>
                    </div>
                    </div>
                    <div class="col-lg-4">
                     <div class="row"><h3><u>Grand Total</u></h3></div>
                        <div class="row">
                        <div class="col-sm-7 col-md-7 col-lg-7 col-xs-7">
                            <h4>Adjustment</h4>
                            <input name="grAdj" id="grAdj"class="form-control" value="<?php echo (isset($grAdj) ? trim($grAdj) : '0');?>" style="display:inline;font-size:20px;height:30px;text-align:right;" readonly="readonly"/>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-sm-7 col-md-7 col-lg-7 col-xs-7">
                            <h4>Bongkar Maut</h4>
                            <input name="grBM" id="grBM" class="form-control" value="<?php echo (isset($grBM) ? trim($grBM) : '0');?>" style="display:inline;font-size:20px;height:30px;text-align:right;" readonly="readonly"/>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-sm-7 col-md-7 col-lg-7 col-xs-7">
                            <h4>PPH</h4>
                            <input name="grPPH" id="grPPH" class="form-control" value="<?php echo (isset($grPPH) ? trim($grPPH) : '0');?>" style="display:inline;font-size:20px;height:30px;text-align:right;" readonly="readonly"/>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-sm-7 col-md-7 col-lg-7 col-xs-7">
                            <h4>Grand Total</h4>
                            <input name="grtotal" id="grtotal" class="form-control" value="<?php echo (isset($grtotal) ? trim($grtotal) : '0');?>" style="display:inline;font-size:20px;height:30px;text-align:right;" readonly="readonly"/>
                        </div>
                    </div>
                    </div>
                </div>
                <!-- end total -->
                <!--MIDDLE COL-->
                <div class="col-sm-12 col-md-12 col-lg-12 col-xs-12">
                    <div class="separator">&nbsp;</div>
                    <div class="separator">&nbsp;</div>
                    
                    <div class="separator"><div class="col-sm-4 col-md-5 col-lg-2 col-xs-2">
                            <div class="form-group">
                                <label>Rubah Harga semua</label>
                                <input id="nilai-ke" class="form-control n_need" placeholder="Menjadi" style="widht:50px;">
                            </div>
                        </div>
                    <div class="col-sm-4 col-md-5 col-lg-2 col-xs-2">
                            <div class="form-group">
                                <label>&nbsp;</label>
                                <button type="button" class="btn btn-primary" id="btn-ubah-harga" style="margin-top:20px;">Ubah Harga</button>
                            </div>
                        </div>
                        <div class="col-sm-4 col-md-5 col-lg-2 col-xs-2">
                            <div class="form-group">
                                <label>Rubah Subsidi</label>
                                <input id="nilai-ke" class="form-control n_need" placeholder="Menjadi" style="widht:50px;">
                            </div>
                        </div>
                    <div class="col-sm-4 col-md-5 col-lg-2 col-xs-2">
                            <div class="form-group">
                                <label>&nbsp;</label>
                                <button type="button" class="btn btn-primary" id="btn-ubah-subsidi" style="margin-top:20px;">Ubah Subsidi</button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        </div>
        <div class="row">&nbsp;</div>
        <div class="col-sm-12 col-md-12 col-lg-12 col-xs-12" style="margin-top:20px;">
            <div class="row table-responsive" id="table-row">
                <table class="table table-bordered table-hover" id="table-fixed"  style="margin-bottom:-5px; width:100%;">
                    <thead align="center">
                        <tr align="center">
                          <th width="25" valign="middle" style="width:10px;">
                              <input type="checkbox" id="check-all"/>                          </th>
                          <th width="36"></th>
                          <th width="184" valign="middle" bgcolor="#999900"><center>Tgl</center></th>
                          <th width="184" valign="middle" bgcolor="#999900">Notiket</th>
                          <th width="184" valign="middle" bgcolor="#999900"><center>
                          Suplier
                          </center></th>
                            <th width="90" bgcolor="#999900"><center>
                              Qty
                            </center></th>
                            <th width="457" bgcolor="#999900"><center>
                              Harga
                            </center></th>
                            <th width="229" bgcolor="#999900"><center>
                              Subsidi
                            </center></th>
                            <th width="229" bgcolor="#999900"><center>
                              Total
                            </center></th>
                            <th width="251" bgcolor="#999900"><center>Bongkar Muat</center></th>
                            <th width="251" bgcolor="#999900"><center>PPH</center></th>
                            <th width="251" bgcolor="#999900"><center>Subtotal</center></th>
                            <th width="251" align="center" bgcolor="#006699"><center><font color="#FFFFFF">
                              Harga Adj</font>
                            </center></th>
                      <th width="112" align="center" bgcolor="#006699"><center><font color="#FFFFFF">Subsidi Adj</font></center></th>
                          <th width="243" align="center" bgcolor="#006699"><center><font color="#FFFFFF">Total Adj</font></center></th>
                          <th width="243" align="center" bgcolor="#006699"><center><font color="#FFFFFF">Bongkar Muat Adj</font></center></th>
                          <th width="243" align="center" bgcolor="#006699"><center><font color="#FFFFFF">PPH Adj</font></center></th>
                          <th width="243" align="center" bgcolor="#006699"><center><font color="#FFFFFF">Subtotal Adj</font></center></th>
                            <th width="243" align="center" bgcolor="#006699"><center><font color="#FFFFFF">Grand Total</font></center></th>
                        </tr>
                    </thead>
                    <tbody id="table-body">
                        <?php if (isset($countDetail) && $countDetail > 0) { ?>
                        <?php 
                            foreach ($detail as $key => $value) {
                               // $flag = $value->flag;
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
                                <input id="chk-box<?php echo $key; ?>" type="checkbox"/>
                                <div id="flag<?php echo $key; ?>" value="<?php echo $flag; ?>" class="flag"></div>
                            </td>
                            <td> 
                                <button <?php echo $disabled; ?> id="btn-sync<?php echo $key; ?>" type="button" class="btn btn-sync btn-sm" <?php echo $c; ?>>
                                    <p id="sync<?php echo $key; ?>" class="fa  fa-rotate-right" style="margin:0 0 0px;<?php echo $f1; ?>" ></p>
                                    <p id="de-sync<?php echo $key; ?>" class="fa  fa-refresh" style="margin:0 0 0px;<?php echo $f2; ?>" ></p>
                                </button>
                            </td>
                            <td class="col-sm-1 col-md-1 col-lg-1 col-xs-1"><input class="form-control detail datetime" id="tgl_detail<?php echo $key; ?>" readonly="readonly"  style="width:100px; text-align:right;" name="tgl_detail[]" value="<?php echo $value->tgl_detail; ?>"></td>
                            <td class="col-sm-1 col-md-1 col-lg-1 col-xs-1"><div class="input-group custom-search-form">
                                        <input class="primary-key form-control" id="notiket<?php echo $key; ?>" name="notiket[]" readonly="readonly" style="width:200px;" value="<?php echo $value->notiket; ?>">
                                        
                                    </div></td>
                            <td class="col-sm-1 col-md-1 col-lg-1 col-xs-1">
                                <div class="input-group custom-search-form">
                                        <input class="form-control" id="nm_suplier<?php echo $key; ?>" name="nm_suplier[]" readonly="readonly" style="width:200px;" value="<?php echo $value->nama_suplier; ?>">
                                        <input class="form-control" style="display:none;" id="kdsuplier_hidden<?php echo $key; ?>" name="kdsuplier_hidden[]"  value="<?php echo $value->kode_suplier; ?>">
                                    </div>
                            </td>
                            <td><input id="qty<?php echo $key; ?>" name="qty[]" class="form-control field-container cursor-point" readonly="readonly" value="<?php echo $value->qty; ?>" style="width:120px;"></td>
                            <td><input id="harga<?php echo $key; ?>" name="harga[]" class="form-control" readonly="readonly" value="<?php echo $value->harga; ?>" style="width:120px; text-align:right;"></td>
                            <td><input id="subsidi<?php echo $key; ?>" name="subsidi[]" class="form-control"  readonly="readonly" style="width:120px; text-align:right;" value="<?php echo $value->subsidi; ?>"></td>
                            <td class="col-sm-1 col-md-2 col-lg-1 col-xs-2"><input id="total<?php echo $key; ?>" name="total[]" readonly="readonly" class="form-control" value="<?php echo $value->total; ?>" style="width:150px; text-align:right;"></td>
                            <td><input id="bmuat<?php echo $key; ?>" name="bmuat[]" readonly="readonly" class="form-control" value="<?php echo $value->bmuat; ?>" style="width:150px; text-align:right;"></td>
                            <td><input id="pph<?php echo $key; ?>" name="pph[]" readonly="readonly" class="form-control" value="<?php echo $value->pph; ?>" style="width:150px; text-align:right;"></td>
                            <td><input id="subtotalA<?php echo $key; ?>" name="subtotalA[]" readonly="readonly" class="form-control" value="<?php echo $value->subtotal; ?>" style="width:150px; text-align:right;"></td> 
                            <td><input <?php echo $disabled; ?> id="harga_adj<?php echo $key; ?>" name="harga_adj[]" class="form-control" style="width:120px; text-align:right" value="<?php echo $value->harga_adj; ?>"></td>
                            <td><input <?php echo $disabled; ?> id="subsidi_adj<?php echo $key; ?>" name="subsidi_adj[]" class="form-control" style="width:120px; text-align:right" value="<?php echo $value->subsidi_adj; ?>"></td>
                            <td class="col-sm-1 col-md-2 col-lg-1 col-xs-1"><input id="total_adj<?php echo $key; ?>" name="total_adj[]" class="form-control"  readonly="readonly" style="width:120px; text-align:right" value="<?php echo $value->total_adj; ?>"></td>
                            <td class="col-sm-1 col-md-2 col-lg-1 col-xs-1"><input id="bmuat_adj<?php echo $key; ?>" name="bmuat_adj[]" class="form-control"  readonly="readonly" style="width:120px; text-align:right" value="<?php echo $value->bmuat_adj; ?>"></td>
                            <td class="col-sm-1 col-md-2 col-lg-1 col-xs-1"><input id="pph_adj<?php echo $key; ?>" name="pph_adj[]" class="form-control"  readonly="readonly" style="width:120px; text-align:right" value="<?php echo $value->pph_adj; ?>"></td>
                            <td class="col-sm-1 col-md-2 col-lg-1 col-xs-1"><input id="subtotal_adj<?php echo $key; ?>" name="subtotal_adj[]" class="form-control"  readonly="readonly" style="width:120px; text-align:right" value="<?php echo $value->subtotal_adj; ?>"></td>
                            <td class="col-sm-1 col-md-2 col-lg-1 col-xs-1"><input id="grandtotal<?php echo $key; ?>" name="grandtotal[]" class="form-control"  readonly="readonly" style="width:120px; text-align:right" value="<?php echo $value->grand_total; ?>"></td>
                        </tr>
                        <?php } ?>
                        <?php }else{ ?>
                        <tr index="0">
                            <td height="50">
                                <input id="chk-box0" type="checkbox"/>
                                <div id="flag0" value="1" class="flag"></div>
                            </td>
                            <td> 
                            <button id="btn-sync0" type="button" class="btn btn-sync btn-sm">
                                    <p id="sync0" class="fa  fa-rotate-right" style="margin:0 0 0px;"></p>
                                    <p id="de-sync0" class="fa  fa-refresh" style="margin:0 0 0px;display:none;" ></p>
                                </button>
                            </td>
                            <td class="col-sm-1 col-md-1 col-lg-1 col-xs-1"><input class="form-control detail datetime" id="tgl_detail0" readonly="readonly"  style="width:100px; text-align:right;" name="tgl_detail[]"></td>
                            <td class="col-sm-1 col-md-1 col-lg-1 col-xs-1"><div class="input-group custom-search-form">
                                        <input class="primary-key form-control" id="notiket0" name="notiket[]" readonly="readonly" style="width:200px;">
                                </div></td>
                            <td class="col-sm-1 col-md-1 col-lg-1 col-xs-1">
                                 <div class="input-group custom-search-form">
                                        <input class="primary-key form-control" id="nm_suplier0" name="nm_suplier[]" readonly="readonly" style="width:200px;">
                                        <input class="hidden-key last form-control" id="kdsuplier_hidden0" name="kdsuplier_hidden[]"  style="display:none;">
                                       
                                    </div>
                            </td>
                            <td><input id="qty0" name="qty[]" class="form-control field-container cursor-point" readonly="readonly" value="0" style="width:120px;"></td>
                            <td><input id="harga0" name="harga[]" class="form-control" readonly="readonly" value="0" style="width:120px; text-align:right;"></td>
                            <td><input id="subsidi0" name="subsidi[]" class="form-control"  readonly="readonly" style="width:120px; text-align:right;" value="0"></td>
                            <td class="col-sm-1 col-md-2 col-lg-1 col-xs-2"><input id="total0" name="total[]" readonly="readonly" class="form-control" value="0" style="width:150px; text-align:right;"></td>
                            <td><input id="bmuat0" name="bmuat[]" readonly="readonly" class="form-control" value="0" style="width:150px; text-align:right;"></td>
                            <td><input id="pph0" name="pph[]" readonly="readonly" class="form-control" value="0" style="width:150px; text-align:right;"></td>
                            <td><input id="subtotalA0" name="subtotalA[]" readonly="readonly" class="form-control" value="0" style="width:150px; text-align:right;"></td> 
                            <td><input id="harga_adj0" name="harga_adj[]" class="form-control" style="width:120px; text-align:right" value="0"></td>
                            <td><input id="subsidi_adj0" name="subsidi_adj[]" class="form-control" style="width:120px; text-align:right"></td>
                            <td class="col-sm-1 col-md-2 col-lg-1 col-xs-1"><input id="total_adj0" name="total_adj[]" class="form-control"  readonly="readonly" style="width:120px; text-align:right"></td>
                            <td class="col-sm-1 col-md-2 col-lg-1 col-xs-1"><input id="bmuat_adj0" name="bmuat_adj[]" class="form-control"  readonly="readonly" style="width:120px; text-align:right"></td>
                            <td class="col-sm-1 col-md-2 col-lg-1 col-xs-1"><input id="pph_adj0" name="pph_adj[]" class="form-control"  readonly="readonly" style="width:120px; text-align:right"></td>
                            <td class="col-sm-1 col-md-2 col-lg-1 col-xs-1"><input id="subtotal_adj0" name="subtotal_adj[]" class="form-control"  readonly="readonly" style="width:120px; text-align:right"></td>
                            <td class="col-sm-1 col-md-2 col-lg-1 col-xs-1"><input id="grandtotal0" name="grandtotal[]" class="form-control"  readonly="readonly" style="width:120px; text-align:right"></td>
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
                                <button <?php echo $disabled; ?> id="btn-npk1" class="btn btn-default btn-modal" type="button" url="<?php echo site_url('payroll/get_biodata_short'); ?>" label="LIST NPK" attr-required="#kode_pt" attr-coloumn="kode_pt#" attr-table="no_npk#nama" attr-target="list_npk1" attr-param="util_auth=1">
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
                            <input <?php echo $disabled; ?> class="form-control" id="kode_npk2" name="kode_npk2" placeholder="NPK" value="<?php if(isset($kode_npk2)){ echo $kode_npk2; } ?>">
                            <span class="input-group-btn">
                                <button <?php echo $disabled; ?> id="btn-npk2" class="btn btn-default btn-modal" type="button" url="<?php echo site_url('payroll/get_biodata_short'); ?>" label="LIST NPK" attr-required="#kode_pt" attr-coloumn="kode_pt#" attr-table="no_npk#nama" attr-target="list_npk2" attr-param="util_auth=1">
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
                        <label>Dibuat,</label>
                        <div class="input-group custom-search-form">
                            <input <?php echo $disabled; ?> class="form-control" id="kode_npk3" name="kode_npk3" placeholder="NPK" value="<?php echo (isset($npk_pembuat) ? $npk_pembuat : $this->session->userdata['logged_in']['npk']) ?>" readonly="readonly">
                            <span class="input-group-btn">
                                <button disabled="disabled" <?php echo $disabled; ?> id="btn-npk5" class="btn btn-default btn-modal" type="button" url="<?php echo site_url('payroll/get_biodata_short'); ?>" label="LIST NPK" attr-required="#kode_pt" attr-coloumn="kode_pt#" attr-table="no_npk#nama" attr-target="list_npk5" attr-param="util_auth=1">
                                    <i class="fa fa-chevron-down"></i>
                                </button>
                            </span>
                        </div>
                        <div class="form-group">
                            <label>&nbsp;</label>
                            <input class="form-control" id="nama_npk3" name="nama_npk3" value="<?php echo (isset($nama_pembuat) ? $nama_pembuat : $this->session->userdata['logged_in']['nama']) ?>" readonly="readonly">
                        </div>
                    </div>   
                </div>
            </div>
        <div class="row">&nbsp;</div>
        <div class="row button-container">
                <div class="col-sm-9 col-md-8 col-lg-9 col-xs-9">
                    <button id='btn-print1' type="button" class="btn btn-primary btn-sm" attr-url="<?php echo site_url("pabrik/cetak_adj"); ?>" attr-coloumn="kode_pt#nomer-id" modul="report#1" style="margin-left:20px;" data-toggle="tooltip" data-placement="top" title="Cetak ke layar">
                        <p class="fa fa-file-text" style="margin:0 0 0px;"></p>
                    </button>
                    <button id="btn-new" type="button" class="btn btn-primary btn-sm" url="<?php echo site_url('pabrik/adjustment'); ?>" data-toggle="tooltip" data-placement="top" title="Transaksi baru">
                        <p class="fa fa-pencil" style="margin:0 0 0px;"></p>
                    </button>
                    <button <?php echo $disabled; ?> id="btn-delete" type="button" class="btn btn-danger btn-sm" data-toggle="tooltip" data-placement="top" title="Hapus transaksi" attr-data="#kode_pt,#nomer-id" url="<?php echo site_url('pabrik/adjustment'); ?>">
                        <p class="fa fa-trash-o" style="margin:0 0 0px;"></p>
                    </button>
                    <button <?php echo $disabled; ?> id="btn-save" toogle="disable" type="button" class="btn btn-primary btn-sm" data-toggle="tooltip" data-placement="top" title="Simpan Semua" attr-coloumn="kode_pt">
                        <p class="fa fa-save" style="margin:0 0 0px;"></p>
                    </button>
                </div>
                <div class="col-sm-3 col-md-4 col-lg-3 col-xs-3">
                    <button <?php echo $disabled; ?> id="btn-hapus" role="long" type="button" class="btn btn-danger btn-sm" style="background-color:#dd4b39;" attr-coloumn="kode_pt" attr-data="#kode_pt,#nomer-id,#notiket">Hapus Detail </button>

                    <button id="btn-batal" role="long" type="button" class="btn btn-warning btn-sm" style="background-color:#C26304;" attr-coloumn="kode_pt" attr-data="#kode_pt,#nomer-id">Batal Simpan</button>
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