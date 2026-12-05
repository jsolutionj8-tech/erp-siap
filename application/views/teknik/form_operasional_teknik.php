<?php 
    $disabled="";
    if (isset($h_flag) && $h_flag == '2'){
        $disabled = "disabled";
    }
?>
<!-- untuk commit -->
<!-- Page-Level Demo Scripts - Notifications - Use for reference -->
<!-- <script src="<?php echo base_url();?>js/main/main.js"></script> -->
<script src="<?php echo base_url();?>js/main/global_modal.js"></script>
<script src="<?php echo base_url();?>js/main/global_component.js"></script>
<script src="<?php echo base_url();?>js/main/global_proses.js"></script>
<script>
$(document).ready(function() {
    is_transaksi = false;
    var list = new Array();
    load_masking();
    $(document).on('change','input[id^="tgl_transaksi"]' ,function() { 
    }).on('focusout','input[id^="tgl_transaksi"]' ,function() {
        var kode_pt = $('#kode_pt').val();
        var tgl_transaksi =  $('#tgl_transaksi').val();
        var d = new Date();
        var  now = d.getDate()+'/'+(d.getMonth()+1)+'/'+d.getFullYear();
        if (kode_pt == "" || tgl_transaksi == "") { 
            reset_date();
            jAlert("Isi Kode PT / Tanggal transaksi terlebih dahulu","Warning");
            return false;
        }


        var url = '<?php echo site_url("setup/get_buka_trans"); ?>';
        var param = $.param({ 'kode_pt' : kode_pt, 'nama_modul' : 'Transaksi Operasional Teknik', 'tipe' : '1'});

        $.ajax({ // ajax call starts
            type: 'POST',
            url: url, // JQuery loads serverside.php
            dataType: 'json', // Choosing a JSON datatype
            data: param,
            success: function(data) // Variable data contains the data we get from serverside
            {   
                var n = data.data.length;
                var valid = 0;
                var multi = 0;
                is_true = false;
                if (n != 0) {
                    $.each(data.data, function(i,row){
                        if(tgl_transaksi == row.tgl_transaksi){
                            is_true = true;
                        }                        
                    });

                    if(is_true){
                        diff = datediff(tgl_transaksi,now,'days'); 
                        if(diff > 2){
                            reset_date();
                            jAlert('Tidak bisa melakukan transaksi pada tanggal '+tgl_transaksi,'Warning');
                            return false;  
                        }

                        cek = cek_trans();

                        if(cek == true){
                            jAlert('Asset sudah dipakai ditransaksi tanggal ini, harap untuk ke list transaksi untuk merubah atau melihat data!','Warning');
                            return false;
                        }
                    }else{
                        reset_date();
                        jAlert('Tidak bisa melakukan transaksi pada tanggal '+tgl_transaksi,'Warning');
                        return false;
                    }
                 }else{
                    reset_date();
                    jAlert('Tidak bisa melakukan transaksi pada tanggal '+tgl_transaksi,'Warning');
                    return false;
                }
                
            },error: function(XMLHttpRequest, textStatus, errorThrown) {
                reset_date();
                jAlert("Error "+errorThrown,'WARNING');
                $(".backdrop").css("display","none");
                $(".modals").css("display","none");
            }  
        }); 
    });

    $(document).on('click', '#global-sel-id tr' ,function() {
        var row = $(this).find('td').map(function() {
           return $(this).text();
        }).get();

        var modal = $('#global-sel-id').attr('modal');

        if (modal == 'site_list') {
            if (typeof row[3] !== "undefined") {
               // if (typeof check_detail !== 'undefined' && $.isFunction(check_detail)) {
               //      var result = check_detail();
               //      if (result == false) {
               //          return false;
               //      };
               //  }
                $('#kode_pt').val($.trim(row[0]));
                get_site_name('<?php echo site_url("accounting/get_accounting_pt_name"); ?>',$.trim(row[0]),$.trim(row[1]));
                $('#global-modal').modal('hide');      

                reset_data();
            }
        }else if (modal.indexOf('list_asset') >= 0) {
            if (typeof row[0] !== "undefined") {
                // if (typeof check_detail !== 'undefined' && $.isFunction(check_detail)) {
                //     var result = check_detail();
                //     if (result == false) {
                //         return false;
                //     };
                // }              
                $('#kode_asset').val($.trim(row[0]));
                $('#nama_asset').val($.trim(row[1]));  
                var index = modal.replace('list_asset','');
                var kode_pt = $('#kode_pt').val();
                var tgl_transaksi = $('#tgl_transaksi').val();
              
                cek = cek_trans();

                
                
                $('#global-modal').modal('hide');
            }
        }else if (modal.indexOf('list_status') >= 0) {
            if (typeof row[0] !== "undefined") {
                var index = modal.replace('list_status','');
                var list = new Array();

                $("input[id^='kode_status']").not('#kode_status'+index).each(function() {
                    var param = $(this).val()+'#'+$(this).closest('tr').find("input[id^='kode_pekerjaan']").val()+'#'+$(this).closest('tr').find("input[id^='jam_awal']").val()+'#'+$(this).closest('tr').find("input[id^='jam_akhir']").val();
                    list.push(param);
                });

                var kode_pekerjaan = $('#kode_pekerjaan'+index).val();
                var jam_awal = $('#jam_awal'+index).val();
                var jam_akhir = $('#jam_akhir'+index).val();
                if(jQuery.inArray($.trim(row[0])+'#'+kode_pekerjaan+'#'+jam_awal+'#'+jam_akhir,list) != -1){
                    jAlert('KODE STATUS sudah dipakai untuk KODE PEKERJAAN dan JAM yang sama!','Warning');
                    return false;
                }

                $('#kode_status'+index).val($.trim(row[0]));
                $('#nama_status'+index).val($.trim(row[1]));
                $('#global-modal').modal('hide');
            }
        }else if (modal.indexOf('list_item') >= 0) {
            if (typeof row[0] !== "undefined") {
                var index = modal.replace('list_item','');
                var list = new Array();

                $("input[id^='kode_pekerjaan']").not('#kode_pekerjaan'+index).each(function() {
                    var param = $(this).val()+'#'+$(this).closest('tr').find("input[id^='kode_status']").val()+'#'+$(this).closest('tr').find("input[id^='jam_awal']").val()+'#'+$(this).closest('tr').find("input[id^='jam_akhir']").val();
                    list.push(param);
                });

                var kode_status = $('#kode_status'+index).val();
                var jam_awal = $('#jam_awal'+index).val();
                var jam_akhir = $('#jam_akhir'+index).val();
                if(jQuery.inArray($.trim(row[0])+'#'+kode_status+'#'+jam_awal+'#'+jam_akhir,list) != -1){
                    jAlert('KODE STATUS sudah dipakai untuk KODE PEKERJAAN dan JAM yang sama!','Warning');
                    return false;
                }

                $('#kode_pekerjaan'+index).val($.trim(row[0]));
                $('#nama_pekerjaan'+index).val($.trim(row[1]));
                $('#satuan'+index).val($.trim(row[2]));
                $('#global-modal').modal('hide');
            }
        }else if (modal.indexOf('list_lokasi') >= 0) {
            if (typeof row[0] !== "undefined") {
                var index = modal.replace('list_lokasi','');
                var list = new Array();

                $("input[id^='kode_pekerjaan']").each(function() {
                    var param = $(this).val()+'#'+$(this).closest('tr').find("input[id^='lokasi']").val();
                    list.push(param);
                });

                var position = $('#kode_pekerjaan'+index).val();
                if(jQuery.inArray(position+'#'+$.trim(row[0]),list) != -1){
                    jAlert('Lokasi sudah dipakai!','Warning');
                    return false;
                }

                $('#lokasi'+index).val($.trim(row[0]));
                $('#tm'+index).val($.trim(row[5]));
                $('#bulan_tanam'+index).val($.trim(row[2]));
                $('#tahun_tanam'+index).val($.trim(row[3]));
                $('#periode_panen'+index).val($.trim(row[6]));
                $('#global-modal').modal('hide');
            }
        }else if (modal.indexOf('list_skb_teknik') >= 0) {
            if (typeof row[0] !== "undefined") {
                var index = modal.replace('list_skb_teknik','');
                $('#kode_skb'+index).val($.trim(row[0]));
                $('#btn-barcode'+index).attr('attr-param','kode_skb='+$.trim(row[0]));
                $('#global-modal').modal('hide');
            }
        }else if (modal.indexOf('list_barcode') >= 0) {
            if (typeof row[0] !== "undefined") {
                var index = modal.replace('list_barcode','');
                $('#kode_barcode'+index).val($.trim(row[0]));
                 $('#nama_barang'+index).val($.trim(row[1]));
                  $('#satuan'+index).val($.trim(row[2]));

                $('#global-modal').modal('hide');
            }
        }else if (modal.indexOf('list_aktivitas') >= 0) {
            if (typeof row[0] !== "undefined" && row[2] == '5' ) {
                var index = modal.replace('list_aktivitas','');

                $('#kode_akt'+index).val($.trim(row[0]));
                $('#nama_akt'+index).val($.trim(row[5])+"-"+$.trim(row[1]));
                $('#global-modal').modal('hide');
            }
        }else if (modal.indexOf('npk_list') >= 0) {
            if (typeof row[0] !== "undefined") {
                
                var index = modal.replace('npk_list','');
                $('#no_npk'+index).val($.trim(row[0]));
                $('#namanpk'+index).val($.trim(row[1]));
                $('#global-modal').modal('hide');
            }
        }
    });



    // $("#tgl_transaksi").on("focusin", function() {
    //     var tgl_transaksi = $(this).val();
    //     console.log( "You just clicked this for the first time!" );
        
    //     $(this).change(function() {
    //         var len = $('#table-body tr').length;
    //         var $nonempty = $('#table-body tr:first').find('.primary-key').filter(function() {
    //             return this.value != ''
    //         });

    //         // if (len > 1 || ($nonempty.val() != "" && $nonempty.val() != '-')) {
    //         //     jAlert("HAPUS DETAIL TERLEBIH DAHULU","Warning");
    //         //     $(this).val(tgl_transaksi);
    //         //     return false;
    //         // }


    //         var kode_pt = $('#kode_pt').val();
    //         var kode_asset = $('#kode_asset').val();
    //         var tgl_transaksi = $('#tgl_transaksi').val();

    //         if (kode_pt.length != 0 && kode_asset.length != 0 && tgl_transaksi.length != 0) {
    //             load_data();
    //         }
    //     });
    // });

    $(document).on('focusout', 'input[id^="jam_awal"]' ,function() {
        var index = $(this).attr('id').replace('jam_awal','');
        var list = new Array();
        var jam_awal = $(this).val();

        $("input[id^='jam_awal']").not('#jam_awal'+index).each(function() {
            var param = $(this).val()+'#'+$(this).closest('tr').find("input[id^='kode_akt']").val()+'#'+$(this).closest('tr').find("input[id^='lokasi']").val()+'#'+$(this).closest('tr').find("input[id^='jam_akhir']").val();
            list.push(param);
        });

        var kode_pekerjaan = $('#kode_akt'+index).val();
        var jam_akhir = $('#jam_akhir'+index).val();
        var kode_status = $('#lokasi'+index).val();
        if(jQuery.inArray(jam_awal+'#'+kode_pekerjaan+'#'+kode_status+'#'+jam_akhir,list) != -1){
            jAlert('KODE STATUS sudah dipakai untuk KODE PEKERJAAN dan JAM yang sama!','Warning');
            return false;
        }
    });

    $(document).on('focusout', 'input[id^="jam_akhir"]' ,function() {
        var index = $(this).attr('id').replace('jam_akhir','');
        var list = new Array();
        var jam_akhir = $(this).val();
        
        $("input[id^='jam_akhir']").not('#jam_akhir'+index).each(function() {
            var param = $(this).val()+'#'+$(this).closest('tr').find("input[id^='kode_pekerjaan']").val()+'#'+$(this).closest('tr').find("input[id^='kode_status']").val()+'#'+$(this).closest('tr').find("input[id^='jam_awal']").val();
            list.push(param);
        });

        var kode_pekerjaan = $('#kode_pekerjaan'+index).val();
        var jam_awal = $('#jam_awal'+index).val();
        var kode_status = $('#kode_status'+index).val();
        if(jQuery.inArray(jam_akhir+'#'+kode_pekerjaan+'#'+kode_status+'#'+jam_awal,list) != -1){
            jAlert('KODE STATUS sudah dipakai untuk KODE PEKERJAAN dan JAM yang sama!','Warning');
            return false;
        }
    });

    $(document).on('focusout', 'input[id^="qty"]' ,function() {
        var index = $(this).attr('id').replace('qty','');
        var total = 0;

        $("input[id^='qty']").each(function() {
            total += parseFloat($(this).autoNumeric('get'));
        });

        $('#total_qty').autoNumeric('set',total);
    });

    $(document).on('focusout', 'input[id^="hm_awal"]' ,function() {
        var index = $(this).attr('id').replace('hm_awal','');
        var hasil =  parseFloat($('#hm_akhir'+index).autoNumeric('get')) - parseFloat($(this).autoNumeric('get'));
        var total = 0;

        $('#hasil'+index).autoNumeric('set',hasil);
        $("input[id^='hasil']").each(function() {
            total += parseFloat($(this).autoNumeric('get'));
        });

        $('#total_hm').autoNumeric('set',total);
    });

    $(document).on('focusout', 'input[id^="hm_akhir"]' ,function() {
        var index = $(this).attr('id').replace('hm_akhir','');
        var hasil = parseFloat($(this).autoNumeric('get')) - parseFloat($('#hm_awal'+index).autoNumeric('get')) ;
        var total = 0;

        $('#hasil'+index).autoNumeric('set',hasil);
        $("input[id^='hasil']").each(function() {
            total += parseFloat($(this).autoNumeric('get'));
        });

        $('#total_hm').autoNumeric('set',total);
    });

    $(document).on('focusout', 'input[id^="jam_awal"]' ,function() {
        var index = $(this).attr('id').replace('jam_awal','');
        var total_hour = calculate_hour('jam_akhir'+index,$(this).attr('id'));
        $('#akumulasi_jam'+index).val(total_hour);
        var total_jam =0;
        var total_menit=0;
        var i=1;
        $("input[id^='akumulasi_jam']").each(function() {
            jam = $(this).val();
            jam_menit = jam.split(':');
            jam = parseFloat(jam_menit[0]);
            menit=parseFloat(jam_menit[1]);

            total_jam +=jam;
            total_menit +=menit;              
        });

        total_menit = parseFloat(total_menit) % 60;
        minute_add = Math.floor(parseFloat(total_menit) / 60);
        total_jam = parseFloat(total_jam) + parseFloat(minute_add);
        if(total_jam <= 9){
            total_jam = "0"+total_jam;
        }
        if(total_menit <= 9){
            total_menit = "0"+total_menit;
        }
        $("#jam_akumulasi").val(total_jam+":"+total_menit);
    });

    $(document).on('focusout', 'input[id^="jam_akhir"]' ,function() {
        var index = $(this).attr('id').replace('jam_akhir','');
        var total_hour = calculate_hour($(this).attr('id'),'jam_awal'+index);
        $('#akumulasi_jam'+index).val(total_hour);
        var total_jam =0;
        var total_menit=0;
        var i=1;
        $("input[id^='akumulasi_jam']").each(function() {
            jam = $(this).val();
            jam_menit = jam.split(':');
            jam = parseFloat(jam_menit[0]);
            menit=parseFloat(jam_menit[1]);

            total_jam +=jam;
            total_menit +=menit;              
        });

        total_menit = parseFloat(total_menit) % 60;
        minute_add = Math.floor(parseFloat(total_menit) / 60);
        total_jam = parseFloat(total_jam) + parseFloat(minute_add);
        if(total_jam <= 9){
            total_jam = "0"+total_jam;
        }
        if(total_menit <= 9){
            total_menit = "0"+total_menit;
        }
        $("#jam_akumulasi").val(total_jam+":"+total_menit);
    });
    
    $("#btnPosting").on("click", function() {
        var tahun =  $("#input-year-id-periode").val();
        var bulan =  $("#input-month-id-periode").val();   
        var confirms = confirm('Apakah anda yakin akan memposting transaksi?') ;
        if (confirms) {  
            EnabledDetail();
            enabledHeading(); 
            $('#selectedRow').val('-1');
            $('.form-submit').trigger('submit',['returnHid','submit','posting']); 
        }
       
    });
//end//
});


function load_masking(){

    $('input[id^="qty"],input[id^="hasil"],input[id^="hm_"],input[id^="total_qty"],input[id^="total_hm"]').autoNumeric('init', {aSep: '.', aDec: ','}); 
}

// tooltip demo
function check_detail(){
    var toReturn;

    var len = $('#table-body tr').length;
    var $nonempty = $('#table-body tr:first').find('.primary-key').filter(function() {
        return this.value != ''
    });

    if (len > 1 || ($nonempty.val() != "" && $nonempty.val() != '-')) {
        jAlert("HAPUS DETAIL TERLEBIH DAHULU","Warning");
        return false;
        toReturn = false;
    }

    if (toReturn == false) {
        return false;
    }else{
        return true;
    }
}


function add_row(){
    var len = $('#table-body tr:last').closest('tr').attr('index');
    var i = parseInt(len) + 1;

    var _data = ['-','-','-','-','0','-','-','0','0','0','00:00','00:00','00:00','1','-','-','','','','',''];
    append_table(i,_data);

    var jum = parseInt(i)+1;
    $('#jml').html('Jumlah Baris :'+jum);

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
    var _data = ['-','-','-','-','0','-','-','0','0','0','00:00','00:00','00:00','1','-','-','','','','',''];
    append_table(0,_data);

    $('#jml').html('Jumlah Baris :'+1);
}

function complete_transaction(){
    $(".primary-key").each(function(){
        var value = $(this).val();
        $(this).next().val(value);
    });
}

function replicate_hidden(button){
    var value = $(button).closest('tr').find('.primary-key').val();
    $(button).closest('tr').find('.hidden-key').val(value);
}

function append_table(index,data){
    var chk_id = 'chk-box'+index;
    var sync_id = "btn-sync"+index;
    var icon1 = "sync"+index;
    var icon2 = "de-sync"+index;

    $('#table-body').append('<tr index="'+index+'">'
            +'<td>'
                +'<input id="'+chk_id+'" type="checkbox"/>'
                +'<div id="flag'+index+'" value="'+data[13]+'" class="flag"></div>'
            +'</td>'
            +'<td>'
                +'<div class="input-group custom-search-form">'
                    +'<input id="lokasi'+index+'" name="lokasi[]" class="primary-key form-control field-container cursor-point width-100" value="'+data[6]+'" readonly="readonly">'
                    +'<input id="kode_hiddena'+index+'" name="kode_hiddena[]" class="hidden-key form-control" style="display:none;" value="'+data[6]+'">'
                    +'<span class="input-group-btn">'
                        +'<button id="btn-lokasi'+index+'" class="btn btn-default btn-modal posted" type="button" url="<?php echo site_url('landclear/list_master_blok'); ?>" label="List Lokasi" attr-required="#kode_pt" attr-param="optionJenis=2" attr-coloumn="kode_pt" attr-table="kode_identitas#kode_blok#luas#tm#bulan_tanam#tahun_tanam#periode_panen" attr-hidden="bulan_tanam#tahun_tanam#periode_panen" attr-target="list_lokasi'+index+'">'
                            +'<i class="fa fa-chevron-down"></i>'
                        +'</button>'
                    +'</span>'                    
                +'</div>'
            +'</td>'

             +'<td>'
            +'    <div class="input-group custom-search-form">'
            +'        <input readonly id="kode_akt'+index+'" name="kode_pekerjaan[]" class="form-control primary-key" style="width:140px;"  value="'+data[2]+'">'
            +'          <input id="kode_hiddenb'+index+'" name="kode_hiddenb[]" class="hidden-key form-control" value="'+data[2]+'" style="display:none;">'
            +'        <span class="input-group-btn">'
            +'            <button id="btn-akt'+index+'" class="btn btn-default btn-modal button-disabled posted" type="button" url="<?php echo site_url('accounting/list_aktivitas'); ?>" label="List Aktivitas"  attr-required="#kode_pt" attr-coloumn="kode_pt"  attr-table="kode_activity#nama_activity#satuan#level#nilai_hk#nama_akumulasi" attr-hidden="nilai_hk#level#nama_akumulasi" attr-target="list_aktivitas'+index+'" attr-option="2">'
            +'                    <i class="fa fa-chevron-down"></i>'
            +'            </button>'
            +'        </span>'
            +'    </div>'
            +'</td>'
            +'<td><input readonly id="nama_akt'+index+'" name="nama_pekerjaan[]" class="form-control" type="text" style="width:420px;" value="'+data[3]+'"/></td>'
            +'<td>'
            +'<div class="input-group custom-search-form">'
                +'<input readonly id="kode_skb'+index+'" name="kode_skb[]" class="form-control primary-key" style="width:250px;"  value="'+data[18]+'">'
                +'<span class="input-group-btn">'
                    +'<button id="btn-skb'+index+'" class="btn btn-default btn-modal button-disabled posted" type="button" url="<?php echo site_url('inventory/list_skb_teknik'); ?>" label="List SKB"  attr-required="#kode_pt" attr-coloumn="kode_pt"  attr-table="no_fkb#tgl_fkb#keterangan" attr-target="list_skb_teknik'+index+'">'
                            +'<i class="fa fa-chevron-down"></i>'
                    +'</button>'
                +'</span>'
            +'</div>'
        +'</td>'
        +'<td>'
            +'<div class="input-group custom-search-form">'
                +'<input readonly id="kode_barcode'+index+'" name="kode_barcode[]" class="form-control primary-key" style="width:100px;"  value="'+data[19]+'">'
                +'<span class="input-group-btn">'
                    +'<button id="btn-barcode'+index+'" class="btn btn-default btn-modal button-disabled posted" type="button" url="<?php echo site_url('inventory/get_skb_detail_list'); ?>" label="List Barcode"  attr-required="#kode_pt" attr-coloumn="kode_pt#kode_skb'+index+'"  attr-table="kode_barang#nama_barang#satuan" attr-param="" attr-target="list_barcode'+index+'">'
                            +'<i class="fa fa-chevron-down"></i>'
                    +'</button>'
                +'</span>'
            +'</div>'
        +'</td>'
        +'<td><input readonly id="nama_barang'+index+'" name="nama_barang[]" class="form-control " type="text" style="width:420px;" value="'+data[20]+'"/></td>'
            +'<td><input readonly id="satuan'+index+'" name="satuan[]" class="form-control number-field posted" type="text" style="width:100px;text-align:right;" value="'+data[5]+'"/></td>'
            +'<td><input id="qty'+index+'" name="qty[]" class="form-control number-field posted" type="text" style="width:100px;text-align:right;" value="'+data[4]+'"/></td>'
            
            
            +'<td><input id="hm_awal'+index+'" name="hm_awal[]" class="form-control number-field posted" type="text" style="width:100px;text-align:right;" value="'+data[7]+'"/></td>'
            +'<td><input id="hm_akhir'+index+'" name="hm_akhir[]" class="form-control number-field posted" type="text" style="width:100px;text-align:right;" value="'+data[8]+'"/></td>'
            +'<td><input readonly id="hasil'+index+'" name="hasil[]" class="form-control number-field" type="text" style="width:100px;text-align:right;" value="'+data[9]+'"/></td>'
            +'<td>'
                +'<input id="jam_awal'+index+'" name="jam_awal[]" class="primary-key form-control posted" type="text" style="width:70px;text-align:right;" value="'+data[10]+'"/>'
                +'<input id="kode_hiddenc'+index+'" name="kode_hiddenc[]" style="display:none;" value="'+data[10]+'"/>'
            +'</td>'
            +'<td>'
                +'<input id="jam_akhir'+index+'" name="jam_akhir[]" class="primary-key form-control posted" type="text" style="width:70px;text-align:right;" value="'+data[11]+'"/>'
                +'<input id="kode_hiddend'+index+'" name="kode_hiddend[]" style="display:none;" value="'+data[11]+'"/>'
            +'</td>'
            +'<td><input readonly id="akumulasi_jam'+index+'" name="total_jam[]" class="form-control" type="text" style="width:70px;text-align:right;" value="'+data[12]+'"/>'
            +'<input type="hidden" id="bulan_tanam'+index+'"  name="bulan_tanam[]"  class="form-control detail   " style="width:150px;text-align:right;" value="'+data[14]+'">'
                   +'<input type="hidden" id="tahun_tanam'+index+'"  name="tahun_tanam[]"  class="form-control detail   " style="width:150px;text-align:right;" value="'+data[15]+'">'
                   +'<input type="hidden" id="periode_panen'+index+'"  name="periode_panen[]"  class="form-control detail   " style="width:150px;text-align:right;" value="'+data[16]+'">'
                   +'<input style="display:none;" id="tm'+index+'" name="tm[]" value="'+data[17]+'"></td>'
        +'</tr>');
    reload_datetime();
    load_masking();
}

function cek_trans(){
    var kode_pt = $('#kode_pt').val();
    var kode_asset = $('#kode_asset').val();
    var tgl_transaksi = $('#tgl_transaksi').val();
    var is_trans  =false;
    var url = '<?php echo site_url("teknik/cek_trans_operasional_teknik"); ?>';
    var param = $.param({ 'kode_pt' : kode_pt, 'kode_asset' : kode_asset, 'tgl_transaksi' : tgl_transaksi});
    $.ajax({ // ajax call starts
        type: 'POST',
        url: url, // JQuery loads serverside.php
        dataType: 'json', // Choosing a JSON datatype
        data: param,
        success: function(data) // Variable data contains the data we get from serverside
        { 
            var output=data.output;
            if(output == 'true') {
                $('#kode_asset').val('');
                $('#nama_asset').val('');
                jAlert('Asset sudah dipakai ditransaksi tanggal ini, harap untuk ke list transaksi untuk merubah atau melihat data!','Warning');
                return false;
                   
            }
        },error: function(XMLHttpRequest, textStatus, errorThrown) {
            jAlert("Error "+errorThrown,'WARNING');
            $(".backdrop").css("display","none");
            $(".modals").css("display","none");
        } 
    });

}

function reset_date(){
    var zero = new Padder(2);
    var d = new Date();
    var time = zero.pad(d.getDate()) + "/" + zero.pad(d.getMonth()+1) + "/" + d.getFullYear();
    $('#tgl_transaksi').val(time);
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

function reset_transaction(){
    $('.form-submit :input').not('#btn-pt,#btn-npk,#btn-npk2,#btn-departemen,#tgl_awal,#tgl_akhir').removeAttr('disabled');
    $('#blok-key').hide();
    $("button[id^='btn-sync']").each(function(){
        var id = $(this).attr('id');
        update_notlock('#'+id,1);
    });
}
</script>
<h1 class="page-header">Transaksi Operasional Teknik</h1>
<h5><a href="<?php echo site_url('teknik');?>">Teknik</a> / Transaksi Operasional Teknik</h5>
<div class="panel panel-default">
    <div class="panel-heading header-container">
        <div class="row">
            <div class="col-sm-12 col-md-12 col-lg-12 col-xs-12">
                <div class="form-inline">
                    <center>
                        <label style="font-size:24px;" class="header-label">Transaksi Operasional Teknik</label>
                        <div class="form-group">
                             <div id="blok-key" class="col-md-2" <?php if (isset($h_flag) && $h_flag == '2'){echo trim("style='display:block;'");}else{echo trim("style='display:none;'");}?>>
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
        <form role="form" method="POST" action="<?php echo site_url('teknik/proses_operasional_teknik'); ?>"  method="POST" class="form-submit" name="" sync="sync" redirect="<?php echo site_url('teknik/trans_operasional_teknik'); ?>">
            <!--##-->
            <div id="top-modul">
                <input id="modul" value="trans" style="display:none;"/>
                <input id="h_flag" value="<?php if(isset($h_flag)){ echo $h_flag; }else{ echo '1'; }?>" style="display:none;"/>
                <input id="method" name="method" value="insert:all" style="display:none;"/>
                <input id="u_delete" style="display:none;" value="<?php echo site_url("teknik/trans_operasional_teknik"); ?>">
                <input id="user" style="display:none;" value="<?php echo $this->session->userdata['logged_in']['iduser']; ?>">
                <input id="month" style="display:none;" value="<?php echo date("m"); ?>">
                <input id="year" style="display:none;" value="<?php echo  date("Y"); ?>">
            </div>
            <!--##--> 
            <div class="row-fluid">
                 <div id="head-modul">
                    <!--LEFT COL-->
                    <div class="col-sm-6 col-md-6 col-lg-6 col-xs-6">
                        <div class="row">
                            <div class="col-sm-2 col-md-3 col-lg-3 col-xs-3">
                                <div class="form-group">
                                    <label>PT/SITE</label>
                                    <div class="input-group custom-search-form">
                                        <input class="form-control" id="kode_pt" name="kode_pt" readonly="readonly" value="<?php if(isset($kode_pt)){ echo $kode_pt; } ?>">
                                        <span class="input-group-btn">
                                            <button <?php echo $disabled; ?> id="btn-pt" class="btn btn-default btn-modal " type="button" url="<?php echo site_url('accounting/list_site'); ?>" label="PT/SITE" attr-option="1" attr-table="kode_pt#no_lokasi#area#nama_pt#option_level" attr-hidden="no_lokasi#option_level" attr-target="site_list" >
                                                <i class="fa fa-chevron-down"></i>
                                            </button>
                                        </span>
                                </div>
                                </div>
                            </div>
                            <div class="col-sm-10 col-md-9 col-lg-9 col-xs-9">
                                <label>&nbsp;</label>
                                <div class="form-group">
                                    <input class="form-control" readonly="readonly" id="nama_pt" value="<?php if(isset($nama_pt)){ echo $nama_pt; } ?>">
                                </div>
                            </div>
                        </div>
                        <div class="separator">&nbsp;</div>
                        <div class="row">
                            <div class="col-sm-2 col-md-3 col-lg-3 col-xs-3">
                                <label>Tanggal</label>
                                <input id="tgl_transaksi" name="tgl_transaksi" class="form-control datetime " value="<?php if(isset($tgl_transaksi)){ echo $tgl_transaksi; }else{ echo date('d/m/Y'); }?>" <?php echo $disabled; ?>/>
                            </div>
                        </div>
                        <div class="separator">&nbsp;</div>
                    </div>
                    <!--RIGHT COL-->
                    <div class="col-sm-6 col-md-6 col-lg-6 col-xs-6">
                        <div class="separator">&nbsp;</div>
                        <div class="row">
                            <div class="col-sm-2 col-md-3 col-lg-3 col-xs-3">
                                <div class="form-group">
                                    <label>No Asset</label>
                                    <div class="input-group custom-search-form">
                                        <input class="form-control" id="kode_asset" name="kode_asset" value="<?php if(isset($kode_asset)){ echo $kode_asset; } ?>" readonly="readonly">
                                        <span class="input-group-btn">
                                            <button <?php echo $disabled; ?> id="btn-asset" class="btn btn-default btn-modal " type="button" url="<?php echo site_url('inventory/list_barang_asset'); ?>" label="LIST ASSET" attr-required="#kode_pt" attr-coloumn="kode_pt" attr-table="kode_barcode#nama_barang" attr-target="list_asset" attr-param="dept=2">
                                                <i class="fa fa-chevron-down"></i>
                                            </button>
                                        </span>
                                        
                                    </div>
                                </div>
                            </div>
                            <div class="col-sm-10 col-md-9 col-lg-9 col-xs-9">
                                <label>&nbsp;</label>
                                <div class="form-group">
                                    <input class="form-control n_need" readonly="readonly" id="nama_asset" value="<?php if(isset($nama_asset)){ echo $nama_asset; } ?>">
                                </div>
                            </div>
                        </div>
                        <div class="separator">&nbsp;</div>
                    </div>
            </div>
        </div>
        <div class="row">&nbsp;</div>
        <div class="col-sm-12 col-md-12 col-lg-12 col-xs-12" style="margin-top:20px;">
            <div class="row" id="table-row">
                <table id="table-fixed" class="table table-bordered table-hover"  style="margin-bottom:-5px;">
                    <thead>
                        <tr>
                            <th style="width:10px;">
                                <input type="checkbox" id="check-all"/>
                            </th>
                            <th>Lokasi</th>
                            <th>Activity</th>
                            <th>Pekerjaan</th>
                            <th>No.SKB</th>
                            <th>Kode Barcode</th>
                            <th>Nama barang</th>
                            <th>Satuan</th> 
                            <th>Qty</th>                                                       
                            <th>HM Awal</th>
                            <th>HM Akhir</th>
                            <th>Hasil</th>
                            <th>Jam Awal</th>
                            <th>Jam Akhir</th>
                            <th>Total Jam</th>
                        </tr>
                    </thead>
                    <tbody id="table-body">    
                     <?php if (isset($countDetail) && $countDetail > 0) { ?>
                        <?php 
                            foreach ($detail as $key => $value) { 
                                $flag = $value->flag;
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
                                <input <?php echo $disabled; ?> id="chk-box<?php echo $key; ?>" type="checkbox"/>
                                <div id="flag<?php echo $key; ?>" value="<?php echo $value->flag; ?>" class="flag"></div>
                            </td>
                            <td>
                                <div class="input-group custom-search-form">
                                    <input id="lokasi<?php echo $key; ?>" name="lokasi[]" <?php echo $disabled; ?> class="primary-key form-control field-container cursor-point width-100" readonly="readonly" value="<?php echo $value->lokasi; ?>">
                                    <input id="kode_hiddena<?php echo $key; ?>" name="kode_hiddena[]" class="hidden-key form-control" style="display:none;" value="<?php echo $value->lokasi; ?>">
                                    <span class="input-group-btn">
                                        <button id="btn-lokasi<?php echo $key; ?>" <?php echo $disabled; ?> class="btn btn-default btn-modal posted" type="button" url="<?php echo site_url('landclear/list_master_blok'); ?>" label="List Lokasi" attr-required="#kode_pt" attr-param="optionJenis=2" attr-coloumn="kode_pt" attr-table="kode_identitas#kode_blok#luas#tm#bulan_tanam#tahun_tanam#periode_panen" attr-hidden="bulan_tanam#tahun_tanam#periode_panen" attr-target="list_lokasi<?php echo $key; ?>">
                                            <i class="fa fa-chevron-down"></i>
                                        </button>
                                    </span>
                                    
                                </div>
                            </td>
                            <td>
                                <div class="input-group custom-search-form">
                                    <input readonly id="kode_akt<?php echo $key; ?>" name="kode_pekerjaan[]" <?php echo $disabled; ?> class="form-control primary-key" style="width:140px;" value="<?php echo $value->item_kerja; ?>">
                                    <input id="kode_hiddenb<?php echo $key; ?>" name="kode_hiddenb[]" class="hidden-key form-control" value="<?php echo $value->item_kerja; ?>" style="display:none;">
                                    <span class="input-group-btn">
                                        <button id="btn-akt<?php echo $key; ?>" <?php echo $disabled; ?> class="btn btn-default btn-modal button-disabled posted" type="button" url="<?php echo site_url('accounting/list_aktivitas'); ?>" label="List Aktivitas"  attr-required="#kode_pt" attr-coloumn="kode_pt"  attr-table="kode_activity#nama_activity#satuan#level#nilai_hk#nama_akumulasi" attr-hidden="nilai_hk#level#nama_akumulasi" attr-target="list_aktivitas<?php echo $key; ?>" attr-option="2">
                                                <i class="fa fa-chevron-down"></i>
                                        </button>
                                    </span>
                                </div>
                            </td>
                            <td><input readonly id="nama_akt<?php echo $key; ?>" name="nama_pekerjaan[]" class="form-control" type="text" style="width:420px;" value="<?php echo $value->nama_item; ?>"/></td>
                            <td>
                                <div class="input-group custom-search-form">
                                    <input readonly id="kode_skb<?php echo $key; ?>" name="kode_skb[]" <?php echo $disabled; ?> class="form-control primary-key posted" style="width:250px;"  value="<?php echo $value->no_skb; ?>">
                                    <span class="input-group-btn">
                                        <button id="btn-skb<?php echo $key; ?>" <?php echo $disabled; ?> class="btn btn-default btn-modal button-disabled" type="button" url="<?php echo site_url('inventory/list_skb_teknik'); ?>" label="List SKB"  attr-required="#kode_pt" attr-coloumn="kode_pt"  attr-table="no_fkb#tgl_fkb#keterangan" attr-target="list_skb_teknik<?php echo $key; ?>">
                                                <i class="fa fa-chevron-down"></i>
                                        </button>
                                    </span>
                                </div>
                            </td>

                            <td>
                                <div class="input-group custom-search-form">
                                    <input readonly id="kode_barcode<?php echo $key; ?>" name="kode_barcode[]" <?php echo $disabled; ?> class="form-control primary-key" style="width:100px;"  value="<?php echo $value->kode_barcode; ?>">
                                    <span class="input-group-btn">
                                        <button id="btn-barcode<?php echo $key; ?>" <?php echo $disabled; ?> class="btn btn-default btn-modal button-disabled posted" type="button" url="<?php echo site_url('inventory/get_skb_detail_list'); ?>" label="List Barcode"  attr-required="#kode_pt" attr-coloumn="kode_pt#kode_skb0"  attr-table="kode_barang#nama_barang#satuan" attr_param="" attr-target="list_barcode<?php echo $key; ?>">
                                                <i class="fa fa-chevron-down"></i>
                                        </button>
                                    </span>
                                </div>
                            </td>
                            <td><input readonly id="nama_barang<?php echo $key; ?>" name="nama_barang[]" class="form-control " type="text" style="width:420px;" value="<?php echo $value->nama_barang; ?>"/></td>                            
                            <td><input readonly id="satuan<?php echo $key; ?>" name="satuan[]" class="form-control number-field posted" type="text" style="width:100px;text-align:right;" value="<?php echo $value->satuan; ?>"/></td>
                            <td><input id="qty<?php echo $key; ?>" <?php echo $disabled; ?> name="qty[]" class="form-control number-field posted" type="text" style="width:100px;text-align:right;" value="<?php echo $value->qty; ?>"/></td>
                            
                            <td><input id="hm_awal<?php echo $key; ?>" <?php echo $disabled; ?> name="hm_awal[]" class="form-control number-field posted" type="text" style="width:100px;text-align:right;"  value="<?php echo $value->hm_awal; ?>"/></td>
                            <td><input id="hm_akhir<?php echo $key; ?>" <?php echo $disabled; ?> name="hm_akhir[]" class="form-control number-field posted" type="text" style="width:100px;text-align:right;"  value="<?php echo $value->hm_akhir; ?>"/></td>
                            <td><input readonly id="hasil<?php echo $key; ?>" name="hasil[]" class="form-control number-field" type="text" style="width:100px;text-align:right;"  value="<?php echo $value->hm_hasil; ?>"/></td>
                            <td>
                                <input id="jam_awal<?php echo $key; ?>" <?php echo $disabled; ?> name="jam_awal[]" class="form-control primary-key posted" type="text" style="width:70px;text-align:right;"  value="<?php echo $value->jam_awal; ?>"/>
                                <input id="kode_hiddenc<?php echo $key; ?>" name="kode_hiddenc[]" style="display:none;" value="<?php echo $value->jam_awal; ?>"/>
                            </td>
                            <td>
                                <input id="jam_akhir<?php echo $key; ?>" <?php echo $disabled; ?> name="jam_akhir[]" class="form-control primary-key  posted" type="text" style="width:70px;text-align:right;"  value="<?php echo $value->jam_akhir; ?>"/>
                                <input id="kode_hiddend<?php echo $key; ?>" name="kode_hiddend[]" style="display:none;" value="<?php echo $value->jam_akhir; ?>"/>
                            </td>
                            <td><input id="akumulasi_jam<?php echo $key; ?>" readonly='readonly' name="total_jam[]" class="form-control" type="text" style="width:70px;text-align:right;"  value="<?php echo $value->jam_hasil; ?>"/>
                                <input type="hidden" id="bulan_tanam<?php echo $key; ?>" readonly="readonly" name="bulan_tanam[]"  class="form-control detail" style="cursor:pointer !important;width:50px;" value="<?php echo $value->bulan_tanam; ?>">
                                <input type="hidden" id="tahun_tanam<?php echo $key; ?>" readonly="readonly" name="tahun_tanam[]"  class="form-control detail" style="cursor:pointer !important;width:50px;" value="<?php echo $value->tahun_tanam; ?>">
                                <input type="hidden" id="periode_panen<?php echo $key; ?>" readonly="readonly" name="periode_panen[]"  class="form-control detail" style="cursor:pointer !important;width:50px;" value="<?php echo $value->periode_panen; ?>">
                                <input style="display:none;" id="tm<?php echo $key; ?>" name="tm[]" value="<?php echo $value->tm; ?>">
                            </td>
                        </tr> 
                        <?php } ?>
                        <script>
                        $(document).ready(function() {
                            $('input[id^="jam_awal"]').focus().focusout();
                            $('input[id^="hm_awal"]').focus().focusout();
                            $('input[id^="qty"]').focus().focusout();
                        });
                        </script>
                        <?php }else{ ?>                   
                        <tr index="0">
                            <td>
                                <input id="chk-box0" type="checkbox"/>
                                <div id="flag0" value="1" class="flag"></div>
                            </td>
                            <td>
                                <div class="input-group custom-search-form">
                                    <input id="lokasi0" name="lokasi[]" class="primary-key form-control field-container cursor-point width-100" readonly="readonly" value="-">
                                    <input id="kode_hiddena0" name="kode_hiddena[]" class="hidden-key form-control" style="display:none;" value="-">
                                    <span class="input-group-btn">
                                        <button id="btn-lokasi0" class="btn btn-default btn-modal posted" type="button" url="<?php echo site_url('landclear/list_master_blok'); ?>" label="List Lokasi" attr-required="#kode_pt" attr-param="optionJenis=2" attr-coloumn="kode_pt" attr-table="kode_identitas#kode_blok#luas#tm#bulan_tanam#tahun_tanam#periode_panen" attr-hidden="bulan_tanam#tahun_tanam#periode_panen" attr-target="list_lokasi0">
                                            <i class="fa fa-chevron-down"></i>
                                        </button>
                                    </span>
                                    
                                </div>
                            </td>
                            <td>
                                <div class="input-group custom-search-form">
                                    <input readonly id="kode_akt0" name="kode_pekerjaan[]" class="form-control primary-key" style="width:140px;"  value="-">
                                    <input id="kode_hiddenb0" name="kode_hiddenb[]" class="hidden-key form-control" value="-" style="display:none;">
                                    <span class="input-group-btn">
                                        <button id="btn-akt0" class="btn btn-default btn-modal button-disabled posted" type="button" url="<?php echo site_url('accounting/list_aktivitas'); ?>" label="List Aktivitas"  attr-required="#kode_pt" attr-coloumn="kode_pt"  attr-table="kode_activity#nama_activity#satuan#level#nilai_hk#nama_akumulasi" attr-hidden="nilai_hk#level#nama_akumulasi" attr-target="list_aktivitas0" attr-option="2">
                                                <i class="fa fa-chevron-down"></i>
                                        </button>
                                    </span>
                                </div>
                            </td>
                            <td><input readonly id="nama_akt0" name="nama_pekerjaan[]" class="form-control" type="text" style="width:420px;" value=""/></td>
                            <td>
                                <div class="input-group custom-search-form">
                                    <input readonly id="kode_skb0" name="kode_skb[]" class="form-control primary-key posted" style="width:250px;"  value="-">
                                    <span class="input-group-btn">
                                        <button id="btn-skb0" class="btn btn-default btn-modal button-disabled" type="button" url="<?php echo site_url('inventory/list_skb_teknik'); ?>" label="List SKB"  attr-required="#kode_pt" attr-coloumn="kode_pt"  attr-table="no_fkb#tgl_fkb#keterangan" attr-target="list_skb_teknik0">
                                                <i class="fa fa-chevron-down"></i>
                                        </button>
                                    </span>
                                </div>
                            </td>

                            <td>
                                <div class="input-group custom-search-form">
                                    <input readonly id="kode_barcode0" name="kode_barcode[]" class="form-control primary-key" style="width:100px;"  value="-">
                                    <span class="input-group-btn">
                                        <button id="btn-barcode0" class="btn btn-default btn-modal button-disabled posted" type="button" url="<?php echo site_url('inventory/get_skb_detail_list'); ?>" label="List Barcode"  attr-required="#kode_pt" attr-coloumn="kode_pt#kode_skb0"  attr-table="kode_barang#nama_barang#satuan" attr_param="" attr-target="list_barcode0">
                                                <i class="fa fa-chevron-down"></i>
                                        </button>
                                    </span>
                                </div>
                            </td>
                            <td><input readonly id="nama_barang0" name="nama_barang[]" class="form-control " type="text" style="width:420px;" value="-"/></td>                            
                            <td><input readonly id="satuan0" name="satuan[]" class="form-control number-field posted" type="text" style="width:100px;text-align:right;" value=""/></td>
                            <td><input id="qty0" name="qty[]" class="form-control number-field posted" type="text" style="width:100px;text-align:right;" value="0"/></td>
                            
                            <td><input id="hm_awal0" name="hm_awal[]" class="form-control number-field posted" type="text" style="width:100px;text-align:right;" value="0"/></td>
                            <td><input id="hm_akhir0" name="hm_akhir[]" class="form-control number-field posted" type="text" style="width:100px;text-align:right;" value="0"/></td>
                            <td><input readonly id="hasil0" name="hasil[]" class="form-control number-field" type="text" style="width:100px;text-align:right;" value="0"/></td>
                            <td>
                                <input id="jam_awal0" name="jam_awal[]" class="form-control posted" type="text" style="width:70px;text-align:right;" value="00:00"/>
                                <input id="kode_hiddenc0" name="kode_hiddenc[]" style="display:none;" value="00:00"/>
                            </td>
                            <td>
                                <input id="jam_akhir0" name="jam_akhir[]" class="form-control posted" type="text" style="width:70px;text-align:right;" value="00:00"/>
                                <input id="kode_hiddend0" name="kode_hiddend[]" style="display:none;" value="00:00"/>
                            </td>
                            <td><input id="akumulasi_jam0" reaonly name="total_jam[]" class="form-control" type="text" style="width:70px;text-align:right;" value="00:00"/>
                                <input type="hidden" id="bulan_tanam0" readonly="readonly" name="bulan_tanam[]"  class="form-control detail" style="cursor:pointer !important;width:50px;" value="">
                                <input type="hidden" id="tahun_tanam0" readonly="readonly" name="tahun_tanam[]"  class="form-control detail" style="cursor:pointer !important;width:50px;" value="">
                                <input type="hidden" id="periode_panen0" readonly="readonly" name="periode_panen[]"  class="form-control detail" style="cursor:pointer !important;width:50px;" value="">
                                <input style="display:none;" id="tm0" name="tm[]" value="">
                                <input id="kode_hiddenc0" name="kode_hiddenc[]" class="hidden-key form-control" style="display:none;" value="-">
                            </td>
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
        <div class="row">
            <!--LEFT COL-->
            <div class="col-sm-6 col-md-6 col-lg-6 col-xs-6">
                <div class="separator">&nbsp;</div>
                <div class="row">
                    <div class="col-sm-3 col-md-3 col-lg-3 col-xs-3">
                        <label>Total QTY</label>
                        <input readonly id="total_qty" class="form-control number-container" value="0"/>
                    </div>
                    <div class="col-sm-3 col-md-3 col-lg-3 col-xs-3">
                        <label>Total HM</label>
                        <input readonly id="total_hm" class="form-control number-container" value="0"/>
                    </div>
                    <div class="col-sm-3 col-md-3 col-lg-3 col-xs-3">
                        <label>Total Jam</label>
                        <input readonly id="jam_akumulasi" class="form-control" value="00:00"/>
                    </div>
                </div>
                <div class="separator">&nbsp;</div>
            </div>
        </div>
        <div class="row">&nbsp;</div>
        <div class="row">&nbsp;</div>
        <div class="row lower-container" id="footer-modul">
                <div class="col-sm-2 col-md-4 col-lg-2 col-xs-3">
                    <div class="form-group">
                        <label>Disetujui,</label>
                        <div class="input-group custom-search-form">
                            <input <?php echo $disabled; ?> class="form-control" id="no_npk1" name="no_npk1" placeholder="NPK" value="<?php if(isset($kode_npk1)){ echo $kode_npk1; } ?>">
                            <span class="input-group-btn">
                                <button <?php echo $disabled; ?> id="btn-npk1" class="btn btn-default btn-modal" type="button" url="<?php echo site_url('payroll/get_biodata_short'); ?>" label="LIST NPK" attr-required="#input-site-id" attr-coloumn="input-site-id" attr-table="no_npk#nama#nama_jabatan" attr-target="npk_list1" attr-param="util_auth=1">
                                    <i class="fa fa-chevron-down"></i>
                                </button>
                            </span>
                        </div>
                        <div class="form-group">
                            <label>&nbsp;</label>
                            <input class="form-control" id="namanpk1" name="namanpk1" value="<?php if(isset($namanpk1)){ echo $namanpk1; }?>" placeholder="Nama" readonly="readonly">
                        </div>
                    </div>
                </div>
                <div class="col-sm-2 col-md-4 col-lg-2 col-xs-3">
                    <div class="form-group">
                        <label>Diperiksa,</label>
                        <div class="input-group custom-search-form">
                            <input <?php echo $disabled; ?> class="form-control" id="no_npk2" name="no_npk2" placeholder="NPK" value="<?php if(isset($kode_npk2)){ echo $kode_npk2; } ?>">
                            <span class="input-group-btn">
                                <button <?php echo $disabled; ?> id="btn-npk1" class="btn btn-default btn-modal" type="button" url="<?php echo site_url('payroll/get_biodata_short'); ?>" label="LIST NPK" attr-required="#input-site-id" attr-coloumn="input-site-id" attr-table="no_npk#nama#nama_jabatan" attr-target="npk_list2" attr-param="util_auth=1">
                                    <i class="fa fa-chevron-down"></i>
                                </button>
                            </span>
                        </div>
                        <div class="form-group">
                            <label>&nbsp;</label>
                            <input class="form-control" id="namanpk2" name="namanpk2" value="<?php if(isset($namanpk2)){ echo $namanpk2; }?>" placeholder="Nama" readonly="readonly">
                        </div>
                    </div>
                </div>
                <div class="col-sm-2 col-md-4 col-lg-2 col-xs-3">
                    <div class="form-group">
                        <label>Diperiksa,</label>
                        <div class="input-group custom-search-form">
                            <input <?php echo $disabled; ?> class="form-control" id="no_npk3" name="no_npk3" placeholder="NPK" value="<?php if(isset($kode_npk3)){ echo $kode_npk3; }?>">
                            <span class="input-group-btn">
                                <button <?php echo $disabled; ?> id="btn-npk3" class="btn btn-default btn-modal" type="button" url="<?php echo site_url('payroll/get_biodata_short'); ?>" label="LIST NPK" attr-required="#input-site-id" attr-coloumn="input-site-id" attr-table="no_npk#nama#nama_jabatan" attr-target="npk_list3" attr-param="util_auth=1">
                                    <i class="fa fa-chevron-down"></i>
                                </button>
                            </span>
                        </div>
                        <div class="form-group">
                            <label>&nbsp;</label>
                            <input class="form-control" id="namanpk3" name="namanpk3" value="<?php if(isset($namanpk3)){ echo $namanpk3; }?>" placeholder="Nama" readonly="readonly">
                        </div>
                    </div>
                </div>
                <div class="col-sm-2 col-md-4 col-lg-2 col-xs-3">
                    <div class="form-group">
                        <label>Dibuat,</label>
                        <div class="input-group custom-search-form">
                            <input readonly class="form-control" id="no_npk4" name="no_npk4" placeholder="NPK" value="<?php if(isset($kode_npk4)){ echo $kode_npk4; }else{echo $this->session->userdata['logged_in']['npk'];}?>">
                            <span class="input-group-btn">
                                <button <disabled id="btn-npk4"  <?php echo $disabled; ?>  class="btn btn-default btn-modal" type="button" url="<?php echo site_url('payroll/get_biodata_short'); ?>" label="LIST NPK" attr-required="#input-site-id" attr-coloumn="input-site-id" attr-table="no_npk#nama#nama_jabatan" attr-target="npk_list4" attr-param="util_auth=1">
                                    <i class="fa fa-chevron-down"></i>
                                </button>
                            </span>
                        </div>
                        <div class="form-group">
                            <label>&nbsp;</label>
                            <input class="form-control" id="namanpk4" name="namanpk4" value="<?php if(isset($namanpk4)){ echo $namanpk4; }else{echo $this->session->userdata['logged_in']['nama'];}?>" placeholder="Nama" readonly="readonly">
                        </div>
                    </div>
                </div>
            </div>
        <div class="row">&nbsp;</div>

        <div class="row button-container">
            <div class="col-sm-9 col-md-9 col-lg-9 col-xs-9">
                <button <?php echo $disabled; ?> id="btn-add-row" type="button" class="btn btn-primary btn-sm" data-toggle="tooltip" data-placement="top" title="Tambah Baris">
                    <p class="fa fa-plus" style="margin:0 0 0px;"></p>
                </button>
                <button id='btn-print1' type="button" class="btn btn-primary btn-sm" attr-url="<?php echo site_url("teknik/cetak_operasional_teknik"); ?>" attr-coloumn="#kode_pt#kode_asset#kode_departemen#tgl_transaksi#bulan#tahun" modul="report#1" style="margin-left:20px;" data-toggle="tooltip" data-placement="top" title="Cetak ke layar">
                    <p class="fa fa-file-text" style="margin:0 0 0px;"></p>
                </button>
                <button id="btn-new" type="button" class="btn btn-primary btn-sm" url="<?php echo site_url('teknik/form_operasional_teknik'); ?>" data-toggle="tooltip" data-placement="top" title="Transaksi Baru">
                    <p class="fa fa-pencil" style="margin:0 0 0px;"></p>
                </button>
                <button <?php echo $disabled; ?> id="btn-delete" type="button" class="btn btn-danger btn-sm" data-toggle="tooltip" data-placement="top" title="Hapus transaksi" attr-data="#kode_pt,#kode_asset,#lokasi,#tgl_transaksi" url="<?php echo site_url('teknik/form_operasional_teknik'); ?>">
                    <p class="fa fa-trash-o" style="margin:0 0 0px;"></p>
                </button>
                <button <?php echo $disabled; ?> id="btn-save" toogle="disable" type="button" class="btn btn-primary btn-sm" data-toggle="tooltip" data-placement="top" title="Simpan Semua" attr-coloumn="kode_pt">
                    <p class="fa fa-save" style="margin:0 0 0px;"></p>
                </button>
            </div>
            <div class="col-sm-3 col-md-3 col-lg-3 col-xs-3">
                <button <?php echo $disabled; ?> id="btn-hapus" role="long" type="button" class="btn btn-danger btn-sm" style="background-color:#dd4b39;" attr-coloumn="kode_pt" attr-data="#kode_pt,#kode_asset,#tgl_transaksi">Hapus Detail </button>
                <button id="btn-batal" role="long" type="button" class="btn btn-warning btn-sm" style="background-color:#C26304;" attr-coloumn="kode_pt" attr-data="#kode_pt,#kode_asset,#tgl_transaksi">Batal Simpan</button>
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
                    <table  class="table table-hover" id="global-sel-id" modal="">
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- /.modal -->