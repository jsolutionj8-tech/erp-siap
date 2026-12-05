<!-- untuk commit -->
<!-- Page-Level Demo Scripts - Notifications - Use for reference -->
<script type="text/javascript">
var u_site = '<?php echo site_url("payroll/getSiteList"); ?>';
var u_pekerjaan = '<?php echo site_url("pabrik/get_setup_pekerjaan"); ?>';
var u_npk = '<?php echo site_url("payroll/list_biodata"); ?>';
var u_asset = '<?php echo site_url("inventory/list_master_asset");?>';
var u_skb = '<?php echo site_url("inventory/get_skb_list"); ?>';
var u_serie = '<?php echo site_url("inventory/get_skb_detail_list"); ?>';
var u_mh = '<?php echo site_url("pabrik/get_mh_list"); ?>';
var u_item_pekerjaan = '<?php echo site_url("pabrik/get_item_pekerjaan"); ?>';
</script>

<script src="<?php echo base_url();?>js/main/pabrik_addons.js"></script>
<script src="<?php echo base_url();?>js/main/main_pabrik.js"></script>
<script src="<?php echo base_url();?>js/crud.js"></script>
<script>
// tooltip demo
$(document).ready(function() {

    $(document).on('change',"input[id^='item_bbm']" ,function() {
        var id = $(this).val();
        var penampung = new Array();
        $("input:text[id^='item_bbm']").each(function(){
           penampung.push($(this).val());
        });

    

        if(jQuery.inArray(id, penampung ) != penampung.length -  1){
            alert('Kode sudah Ada');
            $(this).val("");
        }
    });
   
     $(document).on('click', 'input[id^="check-all-br"]' ,function() {
        if($(this).is(":checked")){
            $('input[id^="chk-brbox"]').prop('checked', true);
        }else{
            $('input[id^="chk-brbox"]').prop('checked', false);
        }  
    });
    $("#btn-setup").click(function() {    
        var kode_pt = $('#kode_pt').val();
        if (kode_pt.length == 0) {
            return false;
        };    
        load_data_setup();
        $('#global-modal-label').text('Setup OIL');
        $('#oil-bbm-modal').modal('show');
    });
    $(document).on('change',"input[id^='tanggal'],input[id^='nilai_hm']" ,function() {
       load_data();
    });

    $(document).on('click', '#global-sel-id tr' ,function() {
        var row = $(this).find('td').map(function() {
           return $(this).text();
        }).get();
        var modal = $('#global-sel-id').attr('modal');
        if (modal == 'site_list') {
            if (typeof row[0] !== "undefined") {
                $('#kode_pt').val($.trim(row[0]));
                $('#nama_pt').val($.trim(row[1]));
                $('#global-modal').modal('hide');
                load_data();
            }
        }else if (modal.indexOf('asset_list') >= 0) {
            if (typeof row[0] !== "undefined") {
                var index = modal.replace('asset_list','');
                $('#kode_asset'+index).val($.trim(row[0]));
                $('#nama_asset'+index).val($.trim(row[1]));
                if ($.trim(row[6]) == '3') {
                    $('#opt-1').show();
                    $('#opt-2').show();
                }else{
                    $('#opt-1').hide();
                    $('#opt-2').hide();
                }
                $('#global-modal').modal('hide'); 
                load_data();
            }
        }else if (modal == 'skb_list'){
             if (typeof row[0] !== "undefined") {
                $('#kode_skb').val($.trim(row[0]));
                $('#global-modal').modal('hide');
                load_data();
            } 
        }else if (modal.indexOf('barang_list') >= 0) {
            if (typeof row[0] !== "undefined") {
                var index = modal.replace('barang_list','');
                $('#kode_serie'+index).val($.trim(row[0]));
                $('#nama_serie'+index).val($.trim(row[1]));
                $('#qty_hid'+index).val($.trim(row[2]));
                $('#global-modal').modal('hide'); 
            }
        }else if (modal.indexOf('npk_list') >= 0) {
            if (typeof row[0] !== "undefined") {
                var index = modal.replace('npk_list','');
                $('#dkode_npk'+index).val($.trim(row[0]));
                $('#global-modal').modal('hide'); 
            }
        }else if (modal.indexOf('mh_item_pekerjaan') >= 0) {
            if (typeof row[0] !== "undefined") {
                var index = modal.replace('mh_item_pekerjaan','');
                $('#item_pekerjaan'+index).val($.trim(row[0]));
                $('#nama_pekerjaan'+index).val($.trim(row[1]));
                $('#global-modal').modal('hide'); 
            }
        }
    });
    
    $( "#btn-add-row-br" ).click(function() {
  
       //  debugger;
        len = $('#fixed-table2 tr:last').attr('id');           

        if (typeof len == 'undefined'){
           var i= 0;
        }else{
           var i = parseInt(len) + 1;    
        }
        
          $('#tbl-input-row-br').append('<tr id="'+i+'">'
                                +'<td class="bottom">'
                                    +'<input id="chk-brbox'+i+'" type="checkbox" class="br_detail"/>'
                                +'</td>'
                               
                                +'<td>'
                                    +'<input id="item_bbm'+i+'"  name="item_bbm[]"   class="form-control " style="width:100px;" >'
                                    +'<input type="hidden" id="hid_item_bbm'+i+'"  name="hid_item_bbm[]"  class="form-control" style="width:100px;" >'
                                +'</td>'
                                +'<td>'
                                    +'<input id="nama_item'+i+'" name="nama_item[]"  class="form-control  number" style="width:300px;" >'
                                +'</td>'
                            +'</tr>');
         $('.dataTables_scrollBody').scrollTop(99999999);
    });

    $("#btnSimpanBr").on("click", function() {   
        $('#selectedRow').val('-1');
        $('.form-submitBr').trigger('submit',['returnHid','submit','']);                
    });

    $('#btn-remove-row-br').click(function(){
        var custom = $(this).attr('custom');
        if (typeof custom == 'undefined'){
            var custom ="";
        }
        
        var confirms = confirm('Apakah anda yakin akan menghapus data ini?');
        if (confirms) {        
            
            var url        = $("#urlDeleteBr").val();
            var input      = $(this).attr('name');
            var id_heading = $(this).attr('head');

            var i=0;

              $('#fixed-table2 input:checkbox').each(function(){    
                var param ='';        
                if(this.checked){
                    var index = $(this).closest("tr").attr('id');
               
                    var i=1;
                    var countTD = $(this).closest("tr").find('td').length;                    
                    for (var j = 1 ; j <= countTD-1; j++) {

                        var hidField = $(this).closest("tr").children("td:eq("+j+")").find(':nth-child(2)');
                        
                        var value = hidField.val();

                        if ((typeof value != "undefined") && (value != "")){                       
                            if (param != "") {
                                param +="&"
                            };
                            var idparam = i; 
                            param +='id'+idparam+"="+hidField.val();  
                            i++;
                        }                
                    }; 
                    var count_input =0;
                    if (typeof id_heading != 'undefined' ){
                        //cek apabila id headid_headinging lebih dari satu
                        var count_input = id_heading.indexOf("#");  
             
                    }
                    
                    if (count_input <= 0 ){
                        heading = $("#"+id_heading).val();
                        if (heading != ""){
                            param += "&id_heading="+heading;    
                        }
                        
                    }else{
                        var explode = id_heading.split('#');
                        
                        for (var x = 1 ; x <= explode.length; x++) {
                            var is_option = explode[x-1].search("option");
                            if (is_option < 0){
                                var isi = $("#"+explode[x-1]).val();    
                            }else{
                                var isi = $('input[id^="'+explode[x-1]+'"]:checked').val();
                            }  
                            if(isi != ""){
                                param +='&id_heading'+x+"="+isi;  
                            }
                            
                        }
                    }
                    if (param == ""){
                        jAlert("Heading harus terisi terlebih dahulu!!!","Warning");
                        $('input[type="checkbox"]:checked').closest("tr").remove();   
                        return false;
                    }             
                   
                    $.ajax({ 
                    type:'POST',// ajax call starts
                    url: url, // JQuery loads serverside.php
                    dataType: 'json', // Choosing a JSON datatype
                    data: param,
                    success: function(out) // Variable data contains the data we get from serverside
                    { 
                        var output=out.output;
                        if(output != 'true') {
                           jAlert('Gagal hapus detail!...','Warning');                        
                        }else{                            
                            $('input[type="checkbox"]:checked').closest("tr").remove();    
                        }  
                    }  
                    });  
                    i++;                   
                }
            });            
            return false;
        }else{
            return false;
        }
    });
    
    $('#cetak').click(function() {
        var kode_pt = $('#kode_pt').val();
        $("#kode_pt_br").val(kode_pt);
        var kode_asset = $('#kode_asset').val();
        var kode_skb = $('#kode_skb').val();
        kode_skb = kode_skb.replace(new RegExp("/", 'g'),"_");
        var tanggal = $('#tanggal').val();
        tanggal = tanggal.replace(new RegExp("/", 'g'),"_");
        

        var url =$("#urlCetak").val();
       
        var url = url+'/'+kode_pt+'/'+kode_asset+'/'+kode_skb+'/'+tanggal;
        window.open(url);  
    });
//end//
});


function append_table(x,data){
    $('#tbl-input-setup').append('<tr index="'+x+'">'
                                +'<td><input id="chk-box'+x+'" type="checkbox"/></td>'
                                 +'<td>'
                                   +' <div class="input-group custom-search-form">'
                                        +'<input id="kode_serie'+x+'" readonly name="kode_serie[]" class="fmain form-control centering width-200" value="'+data[0]+'">  ' 
                                        +'<input type="hidden" id="hid_kode_serie'+x+'" readonly name="hid_kode_serie[]" class="fmain form-control centering width-200" value="'+data[0]+'">  '                     
                                        +'<span class="input-group-btn">'
                                            +'<button id="btn-serie'+x+'0" class="btn btn-default " type="button" >'
                                                +'<i class="fa fa-chevron-down"></i>'
                                            +'</button>'
                                       +' </span>'
                                    +'</div>'
                                +'</td>'
                                +'<td><input id="nama_serie'+x+'" readonly  name="nama_serie[]" value="'+data[1]+'" class="form-control width-300"></td>'
                                +'<td>' 
                                    +'<div class="input-group custom-search-form">'
                                       +' <input id="item_pekerjaan'+x+'" readonly name="item_pekerjaan[]" class="form-control centering width-120" value="'+data[2]+'"> '                      
                                        +'<span class="input-group-btn">'
                                            +'<button id="btn-item-pekerjaan'+x+'" class="btn btn-default " type="button" >'
                                                +'<i class="fa fa-chevron-down"></i>'
                                            +'</button>'
                                        +'</span>'
                                    +'</div>'
                                +'</td>'
                                +'<td><input id="nama_pekerjaan'+x+'" readonly  name="nama_pekerjaan[]" value="'+data[3]+'" class="form-control width-300"></td>'
                                +'<td><input id="qty'+x+'" name="qty[]" value="'+data[4]+'" class="form-control width-100"></td>'
                            +'</tr>');
}

function add_row(){

    var len = $('#tbl-input-setup tr:last').closest('tr').attr('index');
    var i = parseInt(len) + 1;
    var jum = parseInt(i)+1;

    var data = ['-','-','-','-','0'];
    append_table(i,data);

    $('#jml').html('Jumlah Baris :'+jum);
}

function reset_data(){
    $('#tbl-input-setup').html("");
    var data = ['-','-','-','-','0'];
    append_table(0,data);

    $('#jml').html('Jumlah Baris :'+1);
}

function load_data(){
    var kode_pt = $('#kode_pt').val();
    $("#kode_pt_br").val(kode_pt);
    var kode_asset = $('#kode_asset').val();
    var kode_skb = $('#kode_skb').val();
    var tanggal = $('#tanggal').val();
    var nilai_hm = $('#nilai_hm').val();
    var url = '<?php echo site_url("pabrik/list_setup_oil"); ?>';
    var param = $.param({ 'kode_pt' :  kode_pt,'kode_asset' :  kode_asset,'kode_skb' :  kode_skb,'tanggal' :  tanggal,'nilai_hm' :  nilai_hm});

    if (kode_pt.length == 0 || kode_asset.length == 0 || kode_skb.length == 0 || tanggal.length == 0 || nilai_hm.length == 0) {
        return false;
    };

    $.ajax({ // ajax call starts
        type : 'POST',
        url: url, // JQuery loads serverside.php
        dataType: 'json', // Choosing a JSON datatype
        data: param,
        success: function(data) // Variable data contains the data we get from serverside
        {   
            var n = data.data.length;
            if (n != 0) {
                $('#tbl-input-setup').html("");
                $.each(data.data, function(i,row){
                    var _data = [$.trim(row.jenis),
                                $.trim(row.nama_barang),
                                $.trim(row.kode_oil),
                                $.trim(row.keterangan),
                                $.trim(row.jumlah)];

                    append_table(i,_data);
                }); 
                $('#jml').html('Jumlah Baris :'+n);
            }else{
                jAlert('DATA KOSONGs!','Warning');
                reset_data();
            }
        }
    });
}


function load_data_setup(){
    var kode_pt = $('#kode_pt').val();

    var url = '<?php echo site_url("pabrik/list_setup_oil_bbm"); ?>';
    var param = $.param({ 'kode_pt' :  kode_pt});
    
    if (kode_pt.length == 0) {
        return false;
    };

    $.ajax({ // ajax call starts
        type : 'POST',
        url: url, // JQuery loads serverside.php
        dataType: 'json', // Choosing a JSON datatype
        data: param,
        success: function(data) // Variable data contains the data we get from serverside
        {   
            var n = data.data.length;
            if (n != 0) {
                $('#tbl-input-row-br').html("");
                $.each(data.data, function(i,row){
                    $('#tbl-input-row-br').append('<tr id="'+i+'">'
                                +'<td class="bottom">'
                                    +'<input id="chk-brbox'+i+'" type="checkbox" class="br_detail"/>'
                                +'</td>'
                               
                                +'<td>'
                                    +'<input id="item_bbm'+i+'"  name="item_bbm[]"   class="form-control " style="width:100px;" value="'+row.kode_oil+'">'
                                    +'<input type="hidden" id="hid_item_bbm'+i+'"  name="hid_item_bbm[]"  class="form-control" style="width:100px;" value="'+row.kode_oil+'">'
                                +'</td>'
                                +'<td>'
                                    +'<input id="nama_item'+i+'" name="nama_item[]"  class="form-control  number" style="width:300px;" value="'+row.keterangan+'">'
                                +'</td>'
                            +'</tr>');
                }); 
                $('#jml').html('Jumlah Baris :'+n);
            }else{
                jAlert('DATA KOSONG!','Warning');
                reset_data();
            }
        }
    });
}
</script>
<h1 class="page-header">Transaksi Oil/BBM</h1>
<h5><a href="<?php echo site_url('pabrik');?>">Pabrik</a> /Transaksi Oil/BBM</h5>
<div class="panel panel-default">
    <div class="panel-heading header-container">
        <div class="row">
            <div class="col-sm-12 col-md-12 col-lg-12 col-xs-12">
                <div class="form-inline">
                    <center>
                        <label style="font-size:24px;" class="header-label">Transaksi Oil/BBM</label>
                    </center>
                </div>
            </div>
        </div>
    </div>
    <div class="panel-body">
        <div class="backdrop"></div><div class="modals"><img src="<?php echo base_url();?>/img/loading.gif" alt="" title="" /></div>
        <form role="form" method="POST" action="<?php echo site_url('pabrik/setup_oli_insert'); ?>"  method="POST" class="form-submit" name="" sync="sync">
            <div class="row-fluid">
                <!--##-->
                <div id="top-modul">
                    <input id="modul" value="setup" style="display:none;"/>
                    <input id="h_flag" value="1" style="display:none;"/>
                    <input id="method" name="method" value="insert:all" style="display:none;"/>
                    <input type="hidden" id="selectedRow" value="">
                    <input type="hidden" id="urlDelete" value="<?php echo site_url("pabrik/setup_oli_delete_detail"); ?>">
                    <input type="hidden" id="urlCetak" value="<?php echo site_url("pabrik/cetak_setup_oil"); ?>"> 
                </div>
                <div id="head-modul">
                    <!--MID COL-->
                    <div class="col-sm-12 col-md-12 col-lg-12 col-xs-12">
                        <div class="row">
                            <div class="col-sm-2 col-md-3 col-lg-2 col-xs-2">
                                <div class="form-group">
                                    <label>Kode PT</label>
                                    <div class="input-group custom-search-form">
                                        <input class="form-control" id="kode_pt" name="kode_pt" readonly="readonly">
                                        <span class="input-group-btn">
                                            <button id="btn-site" class="btn btn-default" type="button">
                                                <i class="fa fa-chevron-down"></i>
                                            </button>
                                        </span>
                                    </div>
                                </div>
                            </div>
                            <div class="col-sm-8 col-md-8 col-lg-8 col-xs-8">
                                <label>&nbsp;</label>
                                <div class="form-group">
                                    <input class="form-control n_need" readonly="readonly" id="nama_pt" value="">
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-sm-2 col-md-2 col-lg-2 col-xs-2">
                                <div class="form-group">
                                    <label>No Asset</label>
                                    <div class="input-group custom-search-form">
                                        <input class="form-control" id="kode_asset" name="kode_asset" readonly="readonly">
                                        <span class="input-group-btn">
                                            <button id="btn-asset" class="btn btn-default" type="button">
                                                <i class="fa fa-chevron-down"></i>
                                            </button>
                                        </span>
                                    </div>
                                </div>
                            </div>
                            <div class="col-sm-8 col-md-8 col-lg-8 col-xs-8">
                                <label>&nbsp;</label>
                                <div class="form-group">
                                    <input class="form-control n_need" readonly="readonly" id="nama_asset" value="">
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-sm-4 col-md-4 col-lg-4 col-xs-4">
                                <div class="form-group">
                                    <label>No SKB</label>
                                    <div class="input-group custom-search-form">
                                        <input class="form-control" id="kode_skb" name="kode_skb" readonly="readonly">
                                        <span class="input-group-btn">
                                            <button id="btn-skb" class="btn btn-default" type="button">
                                                <i class="fa fa-chevron-down"></i>
                                            </button>
                                        </span>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-sm-2 col-md-2 col-lg-2 col-xs-2">
                                <label>Tanggal</label>
                                <div class="form-group">
                                    <input class="form-control datetime" id="tanggal" name="tanggal" value="<?php echo date('d/m/Y'); ?>">
                                </div>
                            </div>
                            <div class="col-sm-2 col-md-2 col-lg-2 col-xs-2">
                                <label>HM Akhir</label>
                                <div class="form-group">
                                    <input class="form-control" id="nilai_hm" name="nilai_hm">
                                </div>
                            </div>
                        </div>
                        <div class="row" id="opt-1" style="display:none;">
                            <div class="col-sm-4 col-md-4 col-lg-4 col-xs-4">
                                <label>No. Serie</label>
                                <div class="form-group">
                                    <input class="form-control" id="kode_serie" name="kode_serie" readonly="readonly">
                                </div>
                            </div>
                            <div class="col-sm-4 col-md-4 col-lg-4 col-xs-4">
                                <label>No. Polisi</label>
                                <div class="form-group">
                                    <input class="form-control" id="kode_polisi" name="kode_polisi" readonly="readonly">
                                </div>
                            </div>
                        </div>
                        <div class="row" id="opt-2" style="display:none;">
                            <div class="col-sm-4 col-md-4 col-lg-4 col-xs-4">
                                <label>No. Mesin</label>
                                <div class="form-group">
                                    <input class="form-control" id="kode_mesin" name="kode_mesin" readonly="readonly">
                                </div>
                            </div>
                            <div class="col-sm-4 col-md-4 col-lg-4 col-xs-4">
                                <label>Merek</label>
                                <div class="form-group">
                                    <input class="form-control" id="nama_merek" name="nama_merek" readonly="readonly">
                                </div>
                            </div>
                        </div>
                    </div>
                    <!--end-->
                </div>
            </div>
            <div class="row">&nbsp;</div>
            <div class="col-sm-12 col-md-12 col-lg-12 col-xs-12" style="margin-top:20px;margin-left:15px;">
                <div class="row" id="table-row">
                    <table id="fixed-table" class="table table-bordered table-hover"  style="margin-bottom:-5px">
                        <thead>
                            <tr>
                                <th style="width:10px;">
                                    <input type="checkbox" id="check-all"/>
                                </th>
                                <th>Barcode</th>
                                <th>Nama Barang</th>
                                <th>Kode</th>
                                <th>Nama Pekerjaan</th>
                                <th>Qty</th>
                            </tr>
                        </thead>
                        <tbody id="tbl-input-setup">
                            <tr index="0">
                                <td><input id="chk-box0" type="checkbox"/></td>
                                <td>
                                    <div class="input-group custom-search-form">
                                        <input id="kode_serie0" readonly name="kode_serie[]" class="fmain form-control centering width-200" value='-'>   
                                        <input type="hidden" id="hid_kode_serie0" readonly name="hid_kode_serie[]" class="fmain form-control centering width-200" value="-">                      
                                        <span class="input-group-btn">
                                            <button id="btn-serie0" class="btn btn-default " type="button" >
                                                <i class="fa fa-chevron-down"></i>
                                            </button>
                                        </span>
                                    </div>
                                </td>
                                <td><input id="nama_serie0" readonly  name="nama_serie[]" value="-" class="form-control width-300"></td>
                                <td> 
                                    <div class="input-group custom-search-form">
                                        <input id="item_pekerjaan0" readonly name="item_pekerjaan[]" class="form-control centering width-120" value='-'>                       
                                        <span class="input-group-btn">
                                            <button id="btn-item-pekerjaan0" class="btn btn-default " type="button" >
                                                <i class="fa fa-chevron-down"></i>
                                            </button>
                                        </span>
                                    </div>
                                </td>
                                <td><input id="nama_pekerjaan0" readonly  name="nama_pekerjaan[]" value="-" class="form-control width-300"></td>
                                <td><input id="qty0" name="qty[]" value="0" class="form-control width-100"></td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
            <div class="row">&nbsp;</div>
            <div class="row">&nbsp;</div>
            <div class="row">
                <div class="col-sm-7 col-md-5 col-lg-7 col-xs-7" style="margin-right:35px;">
                    <div class="form-group">
                        <label>&nbsp;</label>
                        <p id="jml">Jumlah Baris : 1</p>
                    </div>
                </div>
            </div>
            <div class="row">&nbsp;</div>
            <div class="row button-container">
                <div class="col-sm-9 col-md-8 col-lg-9 col-xs-9">
                    <button id="btn-add" type="button" class="btn btn-primary btn-sm" >
                        <p class="fa fa-plus" style="margin:0 0 0px;"></p>
                    </button>
                    <button id="btn-remove-row" head="kode_pt#kode_asset#kode_skb#tanggal#nilai_hm" name="kode_serie"  type="button" class="btn btn-primary btn-sm" >
                        <p class="fa fa-minus" style="margin:0 0 0px;"></p>
                    </button>

                    <button id='cetak' tipe="1" url="<?php echo site_url("accounting/cetak_kode_perkiraan"); ?>/" type="button" class="btn btn-primary btn-sm" data-toggle="tooltip" data-placement="top" title="Cetak Ke Layar Kode Perkiraan">
                        <p class="fa fa-file-text" style="margin:0 0 0px;"></p>
                    </button>
                    <button id="btnSimpan" type="button" class="btn btn-primary btn-sm">
                        <p class="fa fa-save" style="margin:0 0 0px;"></p>
                    </button>
                    <button id="btn-setup" title="hapus" name="input-trans-id##null" type="button" class="btn btn-success btn-sm "  >
                        Setup OIL/BBM
                    </button>
                </div>
            </div>
        </form>         
    </div>
</div>

<div class="modal fade" id="oil-bbm-modal" tabindex="-1" role="dialog" aria-labelledby="global-modal-label" aria-hidden="true">
    <div class="modal-dialog" >
        <div id="global-modal-content" class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
                <h4 class="modal-title" id="global-modal-label">Tabel Setup OIL/BBM</h4>
                <div>&nbsp;</div>
           
            </div>
            <div id="modal-container">
                <div class="modal-body" style="max-height:420px; overflow-y:auto; cursor:pointer;">
                    <form role="form" method="POST" action="<?php echo site_url('pabrik/setup_kode_oil_insert'); ?>"  method="POST" class="form-submitBr" name="" sync="-1" target="_blank">
                    <input type="hidden" id="kode_pt_br"  name="kode_pt" value="">
                    <input type="hidden" id="urlDeleteBr" value="<?php echo site_url("pabrik/kode_oli_delete_detail"); ?>">
                    <table id="fixed-table2" class="table table-bordered table-hover"  style="margin-bottom:-5px;">
                        <thead>
                            <tr>
                                <th style="width:10px;">
                                    <input type="checkbox" id="check-all-br"/>
                                </th>
                           
                                <th>Item</th>
                                <th>Nama</th>
                            </tr>
                        </thead>
                        <tbody id="tbl-input-row-br">
                            <tr id="0">
                                <td class="bottom">
                                    <input id="chk-brbox0" type="checkbox" class="br_detail"/>
                                </td>
                               
                                <td>
                                    <input id="item_bbm0"  name="item_bbm[]"   class="form-control " style="width:100px;">
                                    <input type="hidden" id="hid_item_bbm0"  name="hid_item_bbm[]"  class="form-control" style="width:100px;" >
                                </td>
                                <td>
                                    <input id="nama_item0" name="nama_item[]"  class="form-control  number" style="width:300px;">
                                </td>
                            </tr>
                        </tbody>
                    </table>
                    <br>
                    <button title="Tambah baris" id="btn-add-row-br" type="button" class="btn btn-primary btn-sm " data-toggle="tooltip" data-placement="top" title="Tambah Baris" <?php if (isset($flag) && $flag=='2'){echo trim('disabled="disabled"');}?>>
                        <p class="fa fa-plus" style="margin:0 0 0px;"></p>
                    </button>
                    <button id="btn-remove-row-br" head="kode_pt_br" name="item_bbm"  type="button" class="btn btn-primary btn-sm" >
                        <p class="fa fa-minus" style="margin:0 0 0px;"></p>
                    </button>
                    <button id="btnSimpanBr" type="button" class="btn btn-primary btn-sm">
                        <p class="fa fa-save" style="margin:0 0 0px;"></p>
                    </button>
                    </div>

                <div class="modal-footer">
                    <button type="reset" class="btn btn-default btn-sm" data-dismiss="modal" id="btn-modal" >Keluar</button>

                </div>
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
                <h4 class="modal-title" id="global-modal-label"></h4>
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