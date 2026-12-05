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

    var h_flag = "<?php echo (isset($h_flag) ? $h_flag : '0');?>";
    
    load_masking();
    populate_barang();

    if(h_flag != '2') {
      atur_jenis_pengiriman();
    }

////////////////////tambahTransportir1/////////////////////////////////////////////////////
$("#btn-tambah-transportir1").click(function() {        
        $('#tambah-transportir-modal1').modal('show');
    });

  $(document).on('click', 'input[id^="check-all-br1"]' ,function() {
        if($(this).is(":checked")){
            $('input[id^="chk-br1box"]').prop('checked', true);
        }else{
            $('input[id^="chk-br1box"]').prop('checked', false);
        }  
  });

  // tombol tambah baris1

   $( "#btn-add-row-br1" ).click(function() {

      //  debugger;
      len = $('#fixed-table1 tr:last').attr('id');           

      if (typeof len == 'undefined'){
         var i = 0;     
         var baris= 0;
      }else{
         var i = parseInt(len) + 1;    
         var baris = $('input[id^="input-br1kode"]').length; 
      }

      
        $('#tbl-input-row-br1').append(' <tr id="'+i+'">'
                              +'<td class="bottom">'
                                  +'<input id="chk-br1box'+i+'" type="checkbox" />'
                              +'</td>'
                              +'<td>'
                                  +'<input type="hidden" id="hid-br1kode'+i+'"  name="hid_br1_kode[]"  class="form-control detail" style="width:150px;" >'  
                                  +'<div class="input-group custom-search-form">'
                                  +'<input id="input-br1kode'+i+'"  name="br1_kode[]" readonly class="form-control detail " style="width:80px;" >'
                                  +'<span class="input-group-btn">'
                                        +'<button <?php echo $disabled; ?> id="btn-transportir1" class="btn btn-default btn-modal" type="button" url="<?php echo site_url('sales/get_transportir_detail'); ?>" label="List Transportir" attr-required="#kode_pt" attr-coloumn="kode_pt" attr-table="kode_transportir#nama_transportir#tujuan#harga" attr-target="list_transport1_'+i+'">'
                                            +'<i class="fa fa-chevron-down"></i>'
                                        +'</button>'
                                  +'</span>'
                                  +'</div>'  
                              +'</td>'
                              +'<td>'
                                 +'<input id="input-br1nama'+i+'" name="br1_nama[]" readonly class="form-control detail">'
                              +'</td>'
                              +'<td>'
                                 +'<input id="input-br1tujuan'+i+'" name="br1_tujuan[]" readonly class="form-control detail" style="width:150px;">'
                              +'</td>'
                              +'<td>'
                                 +'<input id="input-br1qty'+i+'" name="br1_qty[]" class="form-control detail currency" value="0" style="width:100px;text-align:right">'
                              +'</td>'
                              +'<td>'
                                 +'<input id="input-br1harga'+i+'" name="br1_harga[]" readonly value="0" class="form-control detail currency" style="width:150px;text-align:right">'
                              +'</td>'
                              +'<td>'
                                 +'<input id="input-br1subtotal'+i+'" name="br1_subtotal[]" readonly value="0" class="form-control detail currency" style="width:150px;text-align:right">'
                              +'</td>'
                          +'</tr>');

      var jum = parseInt(baris)+1;
      $('#jml').html('Jumlah Baris :'+jum);
      load_masking();
       $('.dataTables_scrollBody').scrollTop(99999999);
     // }
  });
  
  //hapus detail_br1
     $('#btn-remove-row-br1').click(function() {
        $('input[id^="chk-br1box"]:checked').closest('tr').remove();

          var len = $('#fixed-table1').length; //$('#fixed-table1 tr:last').attr('id');
          var jum = parseInt(len);
          $('#jml').html('Jumlah Baris :'+jum);
          calculateHargaTransportirPertama();
          //calculateHargaPertama();
     });
//////////////////////////////////////////////////////////////////////////////////

////////////////////tambahTransportir2/////////////////////////////////////////////////////

  $("#btn-tambah-transportir2").click(function() {        
        $('#tambah-transportir-modal2').modal('show');
  });

  $(document).on('click', 'input[id^="check-all-br2"]' ,function() {
        if($(this).is(":checked")){
            $('input[id^="chk-br2box"]').prop('checked', true);
        }else{
            $('input[id^="chk-br2box"]').prop('checked', false);
        }  
  });

  // tombol tambah baris2
   $( "#btn-add-row-br2" ).click(function() {
      //  debugger;
      len = $('#fixed-table2 tr:last').attr('id');           

      if (typeof len == 'undefined'){
         var i = 0;     
         var baris= 0;
      }else{
         var i = parseInt(len) + 1;    
         var baris = $('input[id^="input-br2kode"]').length; 
      }
      
      $('#tbl-input-row-br2').append(' <tr id="'+i+'">'
                              +'<td class="bottom">'
                                  +'<input id="chk-br2box'+i+'" type="checkbox" />'
                              +'</td>'
                              +'<td>'
                                  +'<input type="hidden" id="hid-br2kode'+i+'"  name="hid_br2_kode[]"  class="form-control detail" style="width:150px;" >'
                                  +'<div class="input-group custom-search-form">'
                                  +'<input id="input-br2kode'+i+'"  name="br2_kode[]" readonly class="form-control detail " style="width:80px;" >'
                                    +'<span class="input-group-btn">'
                                            +'<button <?php echo $disabled; ?> id="btn-transportir2" class="btn btn-default btn-modal" type="button" url="<?php echo site_url('sales/get_transportir_detail'); ?>" label="List Transportir" attr-required="#kode_pt" attr-coloumn="kode_pt" attr-table="kode_transportir#nama_transportir#tujuan#harga" attr-target="list_transport2_'+i+'">'
                                                +'<i class="fa fa-chevron-down"></i>'
                                            +'</button>'
                                    +'</span>'
                                  +'</div>'
                              +'</td>'
                              +'<td>'
                                 +'<input id="input-br2nama'+i+'" name="br2_nama[]" readonly class="form-control detail">'
                              +'</td>'
                              +'<td>'
                                 +'<input id="input-br2tujuan'+i+'" name="br2_tujuan[]" readonly class="form-control detail" style="width:150px;">'
                              +'</td>'
                              +'<td>'
                                 +'<input id="input-br2qty'+i+'" name="br2_qty[]" class="form-control detail currency" value="0" style="width:100px;text-align:right">'
                              +'</td>'
                              +'<td>'
                                 +'<input id="input-br2harga'+i+'" name="br2_harga[]" readonly class="form-control detail currency" value="0" style="width:150px;text-align: right">'
                              +'</td>'
                              +'<td>'
                                 +'<input id="input-br2subtotal'+i+'" name="br2_subtotal[]" readonly value="0" class="form-control detail currency" style="width:150px;text-align:right">'
                              +'</td>'
                          +'</tr>');

      var jum = parseInt(baris)+1;
      $('#jml').html('Jumlah Baris :'+jum);
      load_masking();
       $('.dataTables_scrollBody').scrollTop(99999999);
  });
  
  //hapus detail_br2
     $('#btn-remove-row-br2').click(function() {
        $('input[id^="chk-br2box"]:checked').closest('tr').remove();

          var len = $('#fixed-table2').length; //$('#fixed-table1 tr:last').attr('id');
          var jum = parseInt(len);
          $('#jml').html('Jumlah Baris :'+jum);
          calculateHargaTransportirKedua();
          //calculateHargaKedua();
     });
//////////////////////////////////////////////////////////////////////////////////

////////////////////tambahTransportir3/////////////////////////////////////////////////////

  $("#btn-tambah-transportir3").click(function() {        
        $('#tambah-transportir-modal3').modal('show');
  });

  $(document).on('click', 'input[id^="check-all-br3"]' ,function() {
        if($(this).is(":checked")){
            $('input[id^="chk-br3box"]').prop('checked', true);
        }else{
            $('input[id^="chk-br3box"]').prop('checked', false);
        }  
  });

  // tombol tambah baris3
   $( "#btn-add-row-br3" ).click(function() {
      //  debugger;
      len = $('#fixed-table3 tr:last').attr('id');           

      if (typeof len == 'undefined'){
         var i = 0;     
         var baris= 0;
      }else{
         var i = parseInt(len) + 1;    
         var baris = $('input[id^="input-br3kode"]').length; 
      }
      
      $('#tbl-input-row-br3').append(' <tr id="'+i+'">'
                              +'<td class="bottom">'
                                  +'<input id="chk-br3box'+i+'" type="checkbox" />'
                              +'</td>'
                              +'<td>'
                                  +'<input type="hidden" id="hid-br3kode'+i+'"  name="hid_br3_kode[]"  class="form-control detail" style="width:150px;" >'
                                  +'<div class="input-group custom-search-form">'
                                  +'<input id="input-br3kode'+i+'"  name="br3_kode[]" readonly class="form-control detail " style="width:80px;" >'
                                    +'<span class="input-group-btn">'
                                            +'<button <?php echo $disabled; ?> id="btn-transportir3" class="btn btn-default btn-modal" type="button" url="<?php echo site_url('sales/get_transportir_detail'); ?>" label="List Transportir" attr-required="#kode_pt" attr-coloumn="kode_pt" attr-table="kode_transportir#nama_transportir#tujuan#harga" attr-target="list_transport3_'+i+'">'
                                                +'<i class="fa fa-chevron-down"></i>'
                                            +'</button>'
                                    +'</span>'
                                  +'</div>'
                              +'</td>'
                              +'<td>'
                                 +'<input id="input-br3nama'+i+'" name="br3_nama[]" readonly class="form-control detail">'
                              +'</td>'
                              +'<td>'
                                 +'<input id="input-br3tujuan'+i+'" name="br3_tujuan[]" readonly class="form-control detail" style="width:150px;">'
                              +'</td>'
                              +'<td>'
                                 +'<input id="input-br3qty'+i+'" name="br3_qty[]" class="form-control detail currency" value="0" style="width:100px;text-align:right">'
                              +'</td>'
                              +'<td>'
                                 +'<input id="input-br3harga'+i+'" name="br3_harga[]" readonly value="0" class="form-control detail currency" style="width:150px;text-align:right">'
                              +'</td>'
                              +'<td>'
                                 +'<input id="input-br3subtotal'+i+'" name="br3_subtotal[]" readonly class="form-control detail currency" value="0" style="width:150px;text-align:right">'
                              +'</td>'
                          +'</tr>');

      var jum = parseInt(baris)+1;
      $('#jml').html('Jumlah Baris :'+jum);
      load_masking();

       $('.dataTables_scrollBody').scrollTop(99999999);
  });
  
  //hapus detail_br3
     $('#btn-remove-row-br3').click(function() {
        $('input[id^="chk-br3box"]:checked').closest('tr').remove();

          var len = $('#fixed-table3').length; //$('#fixed-table1 tr:last').attr('id');
          var jum = parseInt(len);
          $('#jml').html('Jumlah Baris :'+jum);
          calculateHargaTransportirKetiga();
          //calculateHargaKeTiga();
     });
//////////////////////////////////////////////////////////////////////////////////

    $(document).on('click', '#global-sel-id tr' ,function() {
        var row = $(this).find('td').map(function() {
           return $(this).text();
        }).get();

        var modal = $('#global-sel-id').attr('modal');
        if (modal == 'site_list') {
            if (typeof row[3] !== "undefined") {
                $('#kode_pt').val($.trim(row[0]));
                get_site_name('<?php echo site_url("accounting/get_accounting_pt_name"); ?>',$.trim(row[0]),$.trim(row[1]));
                no_lokasi = $.trim(row[2]);
                $('#global-modal').modal('hide')
            }
        }else if (modal == 'list_currency') {
            if (typeof row[0] !== "undefined") {
                $('#kode_uang').val($.trim(row[0]));
                $('#global-modal').modal('hide');
            }
        }else if (modal.indexOf('list_buyer') >= 0) {
            if (typeof row[0] !== "undefined") {
                var index = modal.replace('list_buyer','');
                $('#kode_buyer'+index).val($.trim(row[0]));
                $('#nama_buyer'+index).val($.trim(row[1]));
                $('#global-modal').modal('hide');
            }
        }else if (modal.indexOf('npk_list') >= 0) {
            if (typeof row[0] !== "undefined") {
                var index = modal.replace('npk_list','');
                $('#kode_npk'+index).val($.trim(row[0]));
                $('#nama_npk'+index).val($.trim(row[1]));
                $('#global-modal').modal('hide');
            }
        }else if (modal.indexOf('list_transport1_') >= 0) {
            if (typeof row[0] !== "undefined") {
                var index = modal.replace('list_transport1_','');
                $('#input-br1kode'+index).val($.trim(row[0]));
                $('#input-br1nama'+index).val($.trim(row[1]));
                $('#input-br1tujuan'+index).val($.trim(row[2]));
                $('#input-br1harga'+index).autoNumeric('set',$.trim(row[3]));
                $('#global-modal').modal('hide');
                //calculateHargaTransportirPertama();
            }
        }else if (modal.indexOf('list_transport2_') >= 0) {
            if (typeof row[0] !== "undefined") {
                var index = modal.replace('list_transport2_','');
                $('#input-br2kode'+index).val($.trim(row[0]));
                $('#input-br2nama'+index).val($.trim(row[1]));
                $('#input-br2tujuan'+index).val($.trim(row[2]));
                $('#input-br2harga'+index).autoNumeric('set',$.trim(row[3]));
                $('#global-modal').modal('hide');
                //calculateHargaTransportirKedua();
            }
        }else if (modal.indexOf('list_transport3_') >= 0) {
            if (typeof row[0] !== "undefined") {
                var index = modal.replace('list_transport3_','');
                $('#input-br3kode'+index).val($.trim(row[0]));
                $('#input-br3nama'+index).val($.trim(row[1]));
                $('#input-br3tujuan'+index).val($.trim(row[2]));
                $('#input-br3harga'+index).autoNumeric('set',$.trim(row[3]));
                $('#global-modal').modal('hide');
                //calculateHargaTransportirKetiga();
            }
        }
    });

    $(document).on('focusout',"input[id^='kode_uang']" ,function() {
        $(this).val($(this).val().toUpperCase());
    })

    $(document).on('click',"input[id^='optionLokasi']" ,function() {
        var len = $('#table-body').length;
        var sat = $('#table-body tr:first').find('td:nth-child(4)').find('input:text').val();
        if (len > 1 || (sat != "" && sat != '-')) {
            jAlert("HAPUS DETAIL TERLEBIH DAHULU","Warning");
            return false;
        }else{
            reset_text_field(1);
        }
    })

    $(document).on('click',".btn-close1" ,function() {

        if(validasiQtyTransportir1() && handleValidate1()) {
            $('#tambah-transportir-modal1').modal('hide');
        }

    })

    $(document).on('click',".btn-close2" ,function() {
        if(validasiQtyTransportir2() && handleValidate2()) {
            $('#tambah-transportir-modal2').modal('hide');
        }
    })

    $(document).on('click',".btn-close3" ,function() {

        if(validasiQtyTransportir3() && handleValidate3()) {
            $('#tambah-transportir-modal3').modal('hide');
        }

    })
    
    $("#btn-proses").click(function() {
        var site_id = $('#kode_pt').val();
        var no_akhir = 0;
        if (typeof site_id === "undefined" || site_id.length == 0) {
            jAlert('KODE PT KOSONG!','Warning');
            return false;
        }else{
            var url = '<?php echo site_url("sales/get_last_so"); ?>/'+site_id;
            $.ajax({ // ajax call starts
                type : 'POST',
                url: url, // JQuery loads serverside.php
                dataType: 'json', // Choosing a JSON datatype
                data: null,
                success: function(data) // Variable data contains the data we get from serverside
                {   
                    var n = data.soData.length;
                    var zero = new Padder(3);
                    if (n != 0) {
                        $.each(data.soData, function(i,row){
                            no_akhir = parseInt(row.no_akhir)+1;
                        });
                    }else{
                        no_akhir = 1;
                    }

                    var zero2 = new Padder(2);
                    var user_id = zero2.pad($('#user').val());
                    var site_id = $('#kode_pt').val();
                    var month = $('#month').val();
                    var year = $('#year').val();

                    var lokasi = $('input[id^="optionLokasi"]:checked').val();
                    var full_kode = 'SO.'+zero.pad(no_akhir)+'.'+lokasi+'/'+site_id+'/'+month+'-'+year+'.'+no_lokasi+'-'+user_id;
                    $('#kode_so').val(full_kode);
                    $('#btn-proses').prop('disabled',true);
                }
            });
        }
    });
    
    $(document).on('click',"input[id^='optionBarang']" ,function() {
       var idx = $(this).closest('tr').attr('index');
        $('#kode_hidden'+idx).val($(this).val());
        
        if(jQuery.inArray($(this).val(),check) != -1){
            $('#kode_hidden'+idx).val('');
            jAlert('Jenis Barang sudah ada','Warning');
            return false;
        }
        populate_barang();
    });

    $(document).on('change',"input[id^='qty']" ,function() {
        calculateHargaPertama();
        calculateHargaKedua();
        calculateHargaKeTiga();
        hitungSisaBayar1();
        hitungSisaBayar2();
        hitungSisaBayar3();
    });

    $(document).on('change',"input[id^='harga1']" ,function() {
        calculateHargaPertama();
        hitungSisaBayar1();
    });

    $(document).on('change',"input[id^='harga2']" ,function() {
        calculateHargaKedua();
        hitungSisaBayar1();
    });

    $(document).on('change',"input[id^='harga3']" ,function() {
        calculateHargaKeTiga();
        hitungSisaBayar1();
    });

    //atur_jenis_pengiriman
    $(document).on('change',"#jenis_pengiriman" ,function() {
        atur_jenis_pengiriman();
    });

    $(document).on('change',"#disc1" ,function() {
        calculateHargaPertama();
        hitungSisaBayar1();
    });

    $(document).on('change',"#disc2" ,function() {
        calculateHargaKedua();
        hitungSisaBayar2();
    });

    $(document).on('change',"#disc3" ,function() {
        calculateHargaKeTiga();
        hitungSisaBayar3();
    });

    $(document).on('change',"input[id^='input-br1qty']" ,function() {
        var total_batas_qty = 0;
        var total_qty = 0;

        $("input[id^='qty']").each(function(x,cow) {
            total_batas_qty += parseFloat($(this).autoNumeric('get'));
        });

        $("input[id^='input-br1qty']").each(function(x,cow) {
            total_qty += parseFloat($('#input-br1qty'+x).autoNumeric('get'));
            if(total_qty<=total_batas_qty){
                calculateHargaTransportirPertama();
                calculateHargaPertama();
            } else {
                if(total_batas_qty > 0) {
                  jAlert('TOTAL QTY TIDAK BOLEH MELEBIHI ' + total_batas_qty,'Warning');
                } else {
                  jAlert('ISI QTY BARANG TERLEBIH DAHULU','Warning');
                }
                
                $('#input-br1subtotal'+x).autoNumeric('set', 0);
            }
        });
    });

    $(document).on('change',"input[id^='input-br2qty']" ,function() {
        var total_batas_qty = 0;
        var total_qty = 0;

        $("input[id^='qty']").each(function(x,cow) {
            total_batas_qty += parseFloat($(this).autoNumeric('get'));
        });

        $("input[id^='input-br2qty']").each(function(x,cow) {
            total_qty += parseFloat($('#input-br2qty'+x).autoNumeric('get'));
            if(total_qty<=total_batas_qty){
                calculateHargaTransportirKedua();
                calculateHargaKedua();
            } else {
                jAlert('TOTAL QTY TIDAK BOLEH MELEBIHI ' + total_batas_qty,'Warning');
                $('#input-br2subtotal'+x).autoNumeric('set', 0);
            }
        });
    });

    $(document).on('change',"input[id^='input-br3qty']" ,function() {
        var total_batas_qty = 0;
        var total_qty = 0;

        $("input[id^='qty']").each(function(x,cow) {
            total_batas_qty += parseFloat($(this).autoNumeric('get'));
        });

        $("input[id^='input-br3qty']").each(function(x,cow) {
            total_qty += parseFloat($('#input-br3qty'+x).autoNumeric('get'));
            if(total_qty<=total_batas_qty){
                calculateHargaTransportirKetiga();
                //calculateHargaKeTiga();
            } else {
                jAlert('TOTAL QTY TIDAK BOLEH MELEBIHI ' + total_batas_qty,'Warning');
                $('#input-br3subtotal'+x).autoNumeric('set', 0);
            }
        });
    });

    $(document).on('change',"#ppn" ,function() {
        calculateHargaPertama();
        calculateHargaKedua();
        calculateHargaKeTiga();
    });

    $(document).on('keyup',"#uang_muka1", function() {
        hitungSisaBayar1();
    });

    $(document).on('keyup',"#uang_muka2", function() {
        hitungSisaBayar2();
    });

    $(document).on('keyup',"#uang_muka3", function() {
        hitungSisaBayar3();
    });

    $(document).on('change',"#periode1" ,function() {
        var len = $('#table-body').length;
        var sat = $('#table-body tr:first').find('td:nth-child(4)').find('input:text').val();
        if (len > 1 || (sat != "" && sat != '-')) {
            jAlert("HAPUS DETAIL TERLEBIH DAHULU","Warning");
            return false;
        }
    })

    $(document).on('change',"#periode2" ,function() {
        var len = $('#table-body').length;
        var sat = $('#table-body tr:first').find('td:nth-child(4)').find('input:text').val();
        if (len > 1 || (sat != "" && sat != '-')) {
            jAlert("HAPUS DETAIL TERLEBIH DAHULU","Warning");
            return false;
        }
    })



//end//
});

var check = new Array();
var no_lokasi = 0;

function atur_jenis_pengiriman() {
    var jns_kirim = $('#jenis_pengiriman').val();
    if(jns_kirim == 'Loco') {
        $('#btn-tambah-transportir1').attr('disabled', true);
        $('#btn-tambah-transportir2').attr('disabled', true);
        $('#btn-tambah-transportir3').attr('disabled', true);
    } else {
        $('#btn-tambah-transportir1').attr('disabled', false);
        $('#btn-tambah-transportir2').attr('disabled', false);
        $('#btn-tambah-transportir3').attr('disabled', false);
    }
}

// tooltip demo
function load_masking(){
    $('input[id^="gt_harga"],input[id^="input-br1qty"],input[id^="input-br2qty"],input[id^="input-br3qty"],input[id^="input-br1harga"],input[id^="input-br2harga"],input[id^="input-br3harga"],input[id^="input-br1subtotal"],input[id^="input-br2subtotal"],input[id^="input-br3subtotal"],input[id^="harga1"],input[id^="harga2"],input[id^="harga3"],input[id^="qty"],input[id^="disc"],input[id^="total_heading"],input[id^="ppn"],input[id^="total_transport"],input[id^="uang_muka"],input[id^="sisa_bayar"]').autoNumeric('init', {aSep: '.', aDec: ','});  
}

function reset_text_field(level){
    if (level == '1') {
        $('#kode_pt').val('');
        $('#nama_pt').val('');
    }

    $('#kode_so').val('');
    $('#kode_buyer1').val('');
    $('#kode_buyer2').val('');
    $('#kode_buyer3').val('');
    $('#nama_buyer1').val('');
    $('#nama_buyer2').val('');
    $('#nama_buyer3').val('');
    $('#disc1').autoNumeric('set', '0');
    $('#disc2').autoNumeric('set', '0');
    $('#disc3').autoNumeric('set', '0');
    $('#total_heading1').autoNumeric('set', '0');
    $('#total_heading2').autoNumeric('set', '0');
    $('#total_heading3').autoNumeric('set', '0');
    $('#total_transport1').autoNumeric('set', '0');
    $('#total_transport2').autoNumeric('set', '0');
    $('#total_transport3').autoNumeric('set', '0');
    $('#btn-proses').removeAttr('disabled');
    reset_data();
}

function calculateHargaPertama(){
    var harga = 0;
    var ppn = 0;
    var value = 0;
    var gt_harga1 =0;
    $("input[id^='harga1']").each(function(x,cow) {
        var qty = $('#qty'+x).autoNumeric('get');
        harga += (parseFloat($(this).autoNumeric('get'))*parseFloat(qty));
    });

    var total_transport1 = $('#total_transport1').autoNumeric('get');

    disc = harga * parseFloat($('#disc1').autoNumeric('get'))/100;
    value = harga - disc;

    //ppn = value * parseFloat($('#ppn').autoNumeric('get'))/100;
    harga = harga - disc - ppn;
    $('#total_heading1').autoNumeric('set', harga);

    gt_harga1 = harga - total_transport1;
    $('#gt_harga1').autoNumeric('set', gt_harga1);
}

function calculateHargaKedua(){
    var harga = 0;
    var ppn = 0;
    var value = 0;
    var gt_harga2 = 0;
    $("input[id^='harga2']").each(function(x,cow) {
        var qty = $('#qty'+x).autoNumeric('get');
        harga += (parseFloat($(this).autoNumeric('get'))*parseFloat(qty));
    });

    var total_transport2 = $('#total_transport2').autoNumeric('get');

    disc = harga * parseFloat($('#disc2').autoNumeric('get'))/100;
    value = harga - disc;

    //ppn = value * parseFloat($('#ppn').autoNumeric('get'))/100;
    harga = harga - disc - ppn;
    $('#total_heading2').autoNumeric('set', harga);

    gt_harga2 = harga - total_transport2;
    $('#gt_harga2').autoNumeric('set', gt_harga2);
}

function calculateHargaKeTiga(){
    var harga = 0;
    var ppn = 0;
    var value = 0;
    var gt_harga3 = 0;
    $("input[id^='harga3']").each(function(x,cow) {
        var qty = $('#qty'+x).autoNumeric('get');
        harga += (parseFloat($(this).autoNumeric('get'))*parseFloat(qty));
    });

    var total_transport3 = $('#total_transport3').autoNumeric('get');

    disc = harga * parseFloat($('#disc3').autoNumeric('get'))/100;
    value = harga - disc;

    //ppn = value * parseFloat($('#ppn').autoNumeric('get'))/100;
    harga = harga - disc - ppn;
    $('#total_heading3').autoNumeric('set', harga);

    gt_harga3 = harga - total_transport3;
    $('#gt_harga3').autoNumeric('set', gt_harga3);
}

function hitungSisaBayar1() {
    var sisa_bayar = 0;
    var harga = 0;
    var harga_min_disc = 0;

    $("input[id^='harga1']").each(function(x,cow) {
        var qty = $('#qty'+x).autoNumeric('get');
        harga += (parseFloat($(this).autoNumeric('get'))*parseFloat(qty));
    });
    var disc = harga * parseFloat($('#disc1').autoNumeric('get'))/100;
    harga_min_disc = harga - disc;

    var uang_muka  = parseFloat($('#uang_muka1').autoNumeric('get'));
    sisa_bayar = harga_min_disc-uang_muka;
    $('#sisa_bayar1').autoNumeric('set', sisa_bayar);    
}

function hitungSisaBayar2() {
    var sisa_bayar = 0;
    var harga = 0;
    var harga_min_disc = 0;

    $("input[id^='harga2']").each(function(x,cow) {
        var qty = $('#qty'+x).autoNumeric('get');
        harga += (parseFloat($(this).autoNumeric('get'))*parseFloat(qty));
    });
    var disc = harga * parseFloat($('#disc2').autoNumeric('get'))/100;
    harga_min_disc = harga - disc;

    var uang_muka  = parseFloat($('#uang_muka2').autoNumeric('get'));
    sisa_bayar = harga_min_disc-uang_muka;
    $('#sisa_bayar2').autoNumeric('set', sisa_bayar);    
}

function hitungSisaBayar3() {
    var sisa_bayar = 0;
    var harga = 0;
    var harga_min_disc = 0;

    $("input[id^='harga3']").each(function(x,cow) {
        var qty = $('#qty'+x).autoNumeric('get');
        harga += (parseFloat($(this).autoNumeric('get'))*parseFloat(qty));
    });
    var disc = harga * parseFloat($('#disc3').autoNumeric('get'))/100;
    harga_min_disc = harga - disc;

    var uang_muka  = parseFloat($('#uang_muka3').autoNumeric('get'));
    sisa_bayar = harga_min_disc-uang_muka;
    $('#sisa_bayar3').autoNumeric('set', sisa_bayar);    
}

function handleValidate1() {
    var result = true;

    var row = 1;
    $("input[id^='input-br1kode']").each(function(x,cow) {
         row = x+1;

         var kode_transportir = $('#input-br1kode'+x).val();
         var subtotal = parseFloat($('#input-br1subtotal'+x).val());

         if(kode_transportir == '') {
            jAlert("KODE TRANSPORTIR ROW Ke-" + row + " TIDAK BOLEH KOSONG","Warning");
            result = false;
         }

         if(subtotal <= 0) {
            jAlert("SUBTOTAL ROW Ke-" + row + " TIDAK BOLEH 0"  ,"Warning");
            result = false;
         }

    });

    return result;
}

function handleValidate2() {
    var result = true;

    var row = 1;
    $("input[id^='input-br2kode']").each(function(x,cow) {
         row = x+1;

         var kode_transportir = $('#input-br2kode'+x).val();
         var subtotal = parseFloat($('#input-br2subtotal'+x).val());

         if(kode_transportir == '') {
            jAlert("KODE TRANSPORTIR ROW Ke-" + row + " TIDAK BOLEH KOSONG","Warning");
            result = false;
         }

         if(subtotal <= 0) {
            jAlert("SUBTOTAL ROW Ke-" + row + " TIDAK BOLEH 0"  ,"Warning");
            result = false;
         }

    });

    return result;
}

function handleValidate3() {
    var result = true;

    var row = 1;
    $("input[id^='input-br3kode']").each(function(x,cow) {
         row = x+1;

         var kode_transportir = $('#input-br3kode'+x).val();
         var subtotal = parseFloat($('#input-br3subtotal'+x).val());

         if(kode_transportir == '') {
            jAlert("KODE TRANSPORTIR ROW Ke-" + row + " TIDAK BOLEH KOSONG","Warning");
            result = false;
         }

         if(subtotal <= 0) {
            jAlert("SUBTOTAL ROW Ke-" + row + " TIDAK BOLEH 0"  ,"Warning");
            result = false;
         }

    });

    return result;
}

function validasiQtyTransportir1() {
    var result = true;

    var total_batas_qty=0;
    var total_qty=0;
    var selisih=0;

    $("input[id^='qty']").each(function(x,cow) {
        total_batas_qty += parseFloat($(this).autoNumeric('get'));
    });

    $("input[id^='input-br1qty']").each(function(x,cow) {
        total_qty += parseFloat($('#input-br1qty'+x).autoNumeric('get'));
    });
    selisih = total_batas_qty-total_qty;
    
    if(total_qty<total_batas_qty) {
        jAlert('Total Qty Kurang ' + selisih + ' !','Warning');
        return false;
    }
    return result;
}

function validasiQtyTransportir2() {
    var result = true;

    var total_batas_qty=0;
    var total_qty=0;
    var selisih=0;

    $("input[id^='qty']").each(function(x,cow) {
        total_batas_qty += parseFloat($(this).autoNumeric('get'));
    });

    $("input[id^='input-br2qty']").each(function(x,cow) {
        total_qty += parseFloat($('#input-br2qty'+x).autoNumeric('get'));
    });
    selisih = total_batas_qty-total_qty;
    
    if(total_qty<total_batas_qty) {
        jAlert('Total Qty Kurang ' + selisih + ' !','Warning');
        return false;
    }
    return result;
}

function validasiQtyTransportir3() {
    var result = true;

    var total_batas_qty=0;
    var total_qty=0;
    var selisih=0;

    $("input[id^='qty']").each(function(x,cow) {
        total_batas_qty += parseFloat($(this).autoNumeric('get'));
    });

    $("input[id^='input-br3qty']").each(function(x,cow) {
        total_qty += parseFloat($('#input-br3qty'+x).autoNumeric('get'));
    });
    selisih = total_batas_qty-total_qty;
    
    if(total_qty<total_batas_qty) {
        jAlert('Total Qty Kurang ' + selisih + ' !','Warning');
        return false;
    }
    return result;
}

function calculateHargaTransportirPertama(){
    var total_biaya_transport = 0 ;
    var gt_harga1 = 0;
     $("input[id^='input-br1subtotal']").each(function(x,cow) {
          var qty = parseFloat($('#input-br1qty'+x).autoNumeric('get'));
          var harga = parseFloat($('#input-br1harga'+x).autoNumeric('get'));
          var subtotal = harga * qty;
          $('#input-br1subtotal'+x).autoNumeric('set', subtotal);
          total_biaya_transport += parseFloat($(this).autoNumeric('get'));
      });

      $('#total_transport1').autoNumeric('set', total_biaya_transport);
      var total_heading1 = parseFloat($('#total_heading1').autoNumeric('get'));

      gt_harga1 = total_heading1-total_biaya_transport;

      $('#gt_harga1').autoNumeric('set', gt_harga1);
}

function calculateHargaTransportirKedua(){
    var total_biaya_transport = 0 ;
    var gt_harga2 = 0;
    $("input[id^='input-br2subtotal']").each(function(x,cow) {
        var qty = parseFloat($('#input-br2qty'+x).autoNumeric('get'));
        var harga = parseFloat($('#input-br2harga'+x).autoNumeric('get'));
        var subtotal = harga * qty;
        $('#input-br2subtotal'+x).autoNumeric('set', subtotal);
        total_biaya_transport += parseFloat($(this).autoNumeric('get'));
    });
    $('#total_transport2').autoNumeric('set', total_biaya_transport);
    var total_heading2 = parseFloat($('#total_heading2').autoNumeric('get'));

      gt_harga2 = total_heading2-total_biaya_transport;

      $('#gt_harga2').autoNumeric('set', gt_harga2);
}

function calculateHargaTransportirKetiga(){
     var total_biaya_transport = 0 ;
     var gt_harga3 = 0;
    $("input[id^='input-br3subtotal']").each(function(x,cow) {
        var qty = parseFloat($('#input-br3qty'+x).autoNumeric('get'));
        var harga = parseFloat($('#input-br3harga'+x).autoNumeric('get'));
        var subtotal = harga * qty;
        $('#input-br3subtotal'+x).autoNumeric('set', subtotal);
        total_biaya_transport += parseFloat($(this).autoNumeric('get'));
    });
    $('#total_transport3').autoNumeric('set', total_biaya_transport);
    var total_heading3 = parseFloat($('#total_heading3').autoNumeric('get'));

      gt_harga3 = total_heading3-total_biaya_transport;

      $('#gt_harga3').autoNumeric('set', gt_harga3);
}

function populate_barang(){
    check = new Array();
    $('#table-body').find('input:radio:checked').each(function(x,cow) {
        check.push($(this).val());
    });
}

function reset_total_buyer(){
    $('#total_heading1').autoNumeric('set', '0');
    $('#total_heading2').autoNumeric('set', '0');
    $('#total_heading3').autoNumeric('set', '0');
}

function remove_row(){
    $('input[id^="chk-box"]:checked').closest('tr').remove();
    if ($('input[id^="chk-box"]').closest('table tr').length == 0) {
        //reset_data();
    };

    var len = $('#table-body tr').length;
    var jum = parseInt(len);
    $('#jml').html('Jumlah Baris :'+jum);
}

function reset_data(){
    $('#table-body').html("");
    var data = ['checked','','','','','-','0','0','0','0','1'];
    append_table(0,data);

    $('#jml').html('Jumlah Baris :'+1);
    load_masking();
}

function complete_transaction(){
    $('.form-submit :input').not('#btn-batal,#btn-new,button[id^="btn-print"]').attr('disabled','disabled');
    $('#blok-key').show();
    $("button[id^='btn-sync']").each(function(){
        var id = $(this).attr('id');
        update_notlock('#'+id,2);
    });
    // $(".primary-key").each(function(){
    //     var value = $(this).val();
    //     $(this).next().val(value);
    // });
}

function reset_transaction(){

    $('.form-submit :input').not('#btn-proses').removeAttr('disabled');
    $('#blok-key').hide();
    $("button[id^='btn-sync']").each(function(){
        var id = $(this).attr('id');
        update_notlock('#'+id,1);
    });
    atur_jenis_pengiriman();
}

function replicate_hidden(button){
    var value = $(button).closest('tr').find('.primary-key').val();
    $(button).closest('tr').find('.hidden-key').val(value);
}

</script>
<h1 class="page-header">Sales Order</h1>
<h5><a href="<?php echo site_url('sales');?>">Sales</a> / Sales order</h5>
<div class="panel panel-default">
    <div class="panel-heading header-container">
        <div class="row">
            <div class="col-sm-12 col-md-12 col-lg-12 col-xs-12">
                <div class="form-inline">
                    <center>
                        <label style="font-size:24px;" class="header-label">Sales Order</label>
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
        <form role="form" method="POST" action="<?php echo site_url('sales/proses_detail_so'); ?>"   class="form-submit" name="" sync="sync">
            <!--##-->
            <!-- Modal tambah transportir1 -->
            <div class="modal fade" id="tambah-transportir-modal1" data-backdrop="static" tabindex="-1" role="dialog" aria-labelledby="global-modal-label" aria-hidden="true">
                <div class="modal-dialog" style="width:1228px;">
                    <div id="global-modal-content" class="modal-content">
                        <div class="modal-header">
                            <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
                            <h4 class="modal-title">Data Transportir 1</h4>
                            <div>&nbsp;</div>    
                        </div>
                        <div id="modal-container">
                            <div class="modal-body" >
                                <table id="fixed-table1"  class="table table-bordered table-hover tbl-det-br"  style="margin-bottom:-5px;">
                                    <thead>
                                        <tr>
                                            <th style="width:10px;"><input type="checkbox" id="check-all-br1"/></th>         
                                                        
                                            <th style="width:100px">Kode</th>
                                            <th>Nama Transportir</th>
                                            <th style="width:150px">Tujuan</th>
                                            <th style="width:50px;text-align:right">Qty</th>
                                            <th style="width:100px;text-align:right">Harga</th>
                                            <th style="width:100px;text-align:right">Subtotal</th>
                                        </tr>
                                    </thead>
                                    <tbody id="tbl-input-row-br1">
                                        <?php if (isset($countDetTransportir1) && $countDetTransportir1 > 0) { 
                                foreach ($detail_transportir1 as $key => $value) { 
                            ?>
                            <tr id="<?php echo $key; ?>">
                                <td class="bottom">
                                    <input id="chk-br1box<?php echo $key; ?>" type="checkbox" />
                                </td>
                                <td>
                                    <input type="hidden" id="hid-br1kode<?php echo $key; ?>"  name="hid_br1_kode[]"  class="form-control detail" style="width:150px;" >
                                    <div class="input-group custom-search-form">
                                        <input id="input-br1kode<?php echo $key; ?>" name="br1_kode[]" readonly class="form-control detail " style="width:80px;" value="<?php echo (isset($value->kode_transportir) ? $value->kode_transportir : '0') ?>">
                                        <span class="input-group-btn">
                                            <button id="btn-transportir1" class="btn btn-default btn-modal" type="button" url="<?php echo site_url('sales/get_transportir_detail'); ?>" label="List Transportir" attr-required="#kode_pt" attr-coloumn="kode_pt" attr-table="kode_transportir#nama_transportir#tujuan#harga" attr-target="list_transport1_<?php echo $key; ?>">
                                                <i class="fa fa-chevron-down"></i>
                                            </button>
                                        </span>
                                    </div>
                                </td>
                                <td>
                                   <input id="input-br1nama<?php echo $key; ?>" name="br1_nama[]"  class="form-control detail" readonly value="<?php echo (isset($value->nama_transportir) ? $value->nama_transportir : '') ?>">
                                </td>
                                <td>
                                   <input id="input-br1tujuan<?php echo $key; ?>" name="br1_tujuan[]"  class="form-control detail" readonly style="width:150px;" value="<?php echo (isset($value->tujuan) ? $value->tujuan : '') ?>">
                                </td>
                                <td>
                                   <input id="input-br1qty<?php echo $key; ?>" name="br1_qty[]"  class="form-control detail currency" style="width:100px;text-align:right" value="<?php echo (isset($value->qty) ? $value->qty : '0') ?>">
                                </td>
                                <td>
                                   <input id="input-br1harga<?php echo $key; ?>" name="br1_harga[]"  class="form-control detail currency" readonly style="width:150px;text-align:right" value="<?php echo (isset($value->harga) ? $value->harga : '0') ?>">
                                </td>
                                <td>
                                   <input id="input-br1subtotal<?php echo $key; ?>" name="br1_subtotal[]"  class="form-control detail currency" readonly style="width:150px;text-align:right" value="<?php echo (isset($value->subtotal) ? $value->subtotal : '0') ?>">
                                </td>
                            </tr>
                            <?php }
                            } else {
                            ?>
                                        <tr id="0">
                                            <td class="bottom">
                                                <input id="chk-br1box0" type="checkbox" />
                                            </td>
                                            <td>
                                                <input type="hidden" id="hid-br1kode0"  name="hid_br1_kode[]"  class="form-control detail" style="width:150px;" >
                                                <div class="input-group custom-search-form">
                                                    <input id="input-br1kode0"  name="br1_kode[]" readonly class="form-control detail " style="width:80px;">
                                                    <span class="input-group-btn">
                                                        <button id="btn-transportir1" class="btn btn-default btn-modal" type="button" url="<?php echo site_url('sales/get_transportir_detail'); ?>" label="List Transportir" attr-required="#kode_pt" attr-coloumn="kode_pt" attr-table="kode_transportir#nama_transportir#tujuan#harga" attr-target="list_transport1_0">
                                                            <i class="fa fa-chevron-down"></i>
                                                        </button>
                                                    </span>
                                                </div>
                                            </td>
                                            <td>
                                               <input id="input-br1nama0" name="br1_nama[]"  class="form-control detail" readonly>
                                            </td>
                                            <td>
                                               <input id="input-br1tujuan0" name="br1_tujuan[]"  class="form-control detail" readonly style="width:150px;">
                                            </td>
                                            <td>
                                               <input id="input-br1qty0" name="br1_qty[]"  class="form-control detail currency" style="width:100px;text-align:right" value="0">
                                            </td>
                                            <td>
                                               <input id="input-br1harga0" name="br1_harga[]"  class="form-control detail currency" value="0" readonly style="width:150px;text-align:right">
                                            </td>
                                            <td>
                                               <input id="input-br1subtotal0" name="br1_subtotal[]"  class="form-control detail currency" value="0" readonly style="width:150px;text-align:right">
                                            </td>
                                        </tr>
                              <?php } ?>
                                    </tbody>
                                </table>
                                <div class="row">  &nbsp;</div>
                                <button title="Tambah baris" id="btn-add-row-br1" type="button" class="btn btn-primary btn-sm" data-toggle="tooltip" data-placement="top" title="Tambah Baris" <?php if (isset($flag) && $flag=='2'){echo trim('disabled="disabled"');}?>>
                                    <p class="fa fa-plus" style="margin:0 0 0px;"></p>
                                </button>
                            </div>

                            <div class="modal-footer">
                                <button type="button" class="btn btn-default btn-sm btn-close1" >Keluar</button>
                                <button id="btn-remove-row-br1" type="button" name="input-br1kode" head="input-site-id2" class="btn btn-danger btn-sm " style="background-color:#dd4b39;" >Hapus Detail </button>
                                <!--<button id="btnBatalSetup-br1" type="button" class="btn btn-warning btn-sm" style="background-color:#C26304;" name="urlBatalBr#input-site-id2">Batal Simpan</button>-->
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- Modal tambah transportir2 -->
            <div class="modal fade" id="tambah-transportir-modal2" data-backdrop="static" tabindex="-1" role="dialog" aria-labelledby="global-modal-label" aria-hidden="true">
                <div class="modal-dialog" style="width:1228px;">
                    <div id="global-modal-content" class="modal-content">
                        <div class="modal-header">
                            <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
                            <h4 class="modal-title">Data Transportir 2</h4>
                            <div>&nbsp;</div>    
                        </div>
                        <div id="modal-container">
                            <div class="modal-body" >
                             
                                <table id="fixed-table2"  class="table table-bordered table-hover tbl-det-br"  style="margin-bottom:-5px;">
                                    <thead>
                                        <tr>
                                            <th style="width:10px;"><input type="checkbox" id="check-all-br2"/></th>                  
                                            <th style="width:100px">Kode</th>
                                            <th>Nama Transportir</th>
                                            <th style="width:150px">Tujuan</th>
                                            <th style="width:50px;text-align:right">Qty</th>
                                            <th style="width:100px;text-align:right">Harga</th>
                                            <th style="width:100px;text-align:right">Subtotal</th>
                                        </tr>
                                    </thead>
                                    <tbody id="tbl-input-row-br2">
                                        <?php if (isset($countDetTransportir2) && $countDetTransportir2 > 0) { 
                                            foreach ($detail_transportir2 as $key => $value) { 
                                        ?>
                                        <tr id="<?php echo $key; ?>">
                                            <td class="bottom">
                                                <input id="chk-br2box<?php echo $key; ?>" type="checkbox" />
                                            </td>
                                            <td>
                                                <input type="hidden" id="hid-br2kode<?php echo $key; ?>"  name="hid_br2_kode[]"  class="form-control detail" style="width:150px;" >
                                                <div class="input-group custom-search-form">
                                                    <input id="input-br2kode<?php echo $key; ?>" name="br2_kode[]" readonly class="form-control detail " style="width:80px;" value="<?php echo (isset($value->kode_transportir) ? $value->kode_transportir : '0') ?>">
                                                    <span class="input-group-btn">
                                                        <button id="btn-transportir2" class="btn btn-default btn-modal" type="button" url="<?php echo site_url('sales/get_transportir_detail'); ?>" label="List Transportir" attr-required="#kode_pt" attr-coloumn="kode_pt" attr-table="kode_transportir#nama_transportir#tujuan#harga" attr-target="list_transport2_<?php echo $key; ?>">
                                                            <i class="fa fa-chevron-down"></i>
                                                        </button>
                                                    </span>
                                                </div>
                                            </td>
                                            <td>
                                               <input id="input-br2nama<?php echo $key; ?>" name="br2_nama[]"  class="form-control detail" readonly value="<?php echo (isset($value->nama_transportir) ? $value->nama_transportir : '') ?>">
                                            </td>
                                            <td>
                                               <input id="input-br2tujuan<?php echo $key; ?>" name="br2_tujuan[]"  class="form-control detail" readonly style="width:150px;" value="<?php echo (isset($value->tujuan) ? $value->tujuan : '') ?>">
                                            </td>
                                            <td>
                                               <input id="input-br2qty<?php echo $key; ?>" name="br2_qty[]"  class="form-control detail currency" style="width:100px;text-align:right" value="<?php echo (isset($value->qty) ? $value->qty : '0') ?>">
                                            </td>
                                            <td>
                                               <input id="input-br2harga<?php echo $key; ?>" name="br2_harga[]"  class="form-control detail currency" readonly style="width:150px;text-align:right" value="<?php echo (isset($value->harga) ? $value->harga : '0') ?>">
                                            </td>
                                            <td>
                                               <input id="input-br2subtotal<?php echo $key; ?>" name="br2_subtotal[]"  class="form-control detail currency" readonly style="width:150px;text-align:right" value="<?php echo (isset($value->subtotal) ? $value->subtotal : '0') ?>">
                                            </td>
                                        </tr>
                                        <?php }
                                        } else {
                                        ?>
                                        <tr id="0">
                                            <td class="bottom">
                                                <input id="chk-br2box0" type="checkbox" />
                                            </td>
                                            <td>
                                                <input type="hidden" id="hid-br2kode0"  name="hid_br2_kode[]"  class="form-control detail" style="width:150px;" >
                                                <div class="input-group custom-search-form">
                                                    <input id="input-br2kode0"  name="br2_kode[]" readonly class="form-control detail " style="width:80px;" >
                                                    <span class="input-group-btn">
                                                        <button <?php echo $disabled; ?> id="btn-transportir2" class="btn btn-default btn-modal" type="button" url="<?php echo site_url('sales/get_transportir_detail'); ?>" label="List Transportir" attr-required="#kode_pt" attr-coloumn="kode_pt" attr-table="kode_transportir#nama_transportir#tujuan#harga" attr-target="list_transport2_0">
                                                            <i class="fa fa-chevron-down"></i>
                                                        </button>
                                                    </span>
                                                </div>
                                            </td>
                                            <td>
                                               <input id="input-br2nama0" name="br2_nama[]"  class="form-control detail" readonly>
                                            </td>
                                            <td>
                                               <input id="input-br2tujuan0" name="br2_tujuan[]"  class="form-control detail" readonly style="width:150px;">
                                            </td>
                                            <td>
                                               <input id="input-br2qty0" name="br2_qty[]"  class="form-control detail currency" style="width:100px;text-align:right" value="0">
                                            </td>
                                            <td>
                                               <input id="input-br2harga0" name="br2_harga[]"  class="form-control detail currency" readonly style="width:150px;text-align: right" value="0">
                                            </td>
                                            <td>
                                               <input id="input-br2subtotal0" name="br2_subtotal[]"  class="form-control detail currency" readonly style="width:150px;text-align:right" value="0">
                                            </td>
                                        </tr>
                                        <?php } ?>
                                    </tbody>
                                </table>
                                <div class="row">  &nbsp;</div>
                                <button title="Tambah baris" id="btn-add-row-br2" type="button" class="btn btn-primary btn-sm" data-toggle="tooltip" data-placement="top" title="Tambah Baris" <?php if (isset($flag) && $flag=='2'){echo trim('disabled="disabled"');}?>>
                                    <p class="fa fa-plus" style="margin:0 0 0px;"></p>
                                </button>
                            </div>

                            <div class="modal-footer">
                                <button type="button" class="btn btn-default btn-sm btn-close2">Keluar</button>
                                <button id="btn-remove-row-br2" type="button" name="input-br2kode" head="input-site-id2" class="btn btn-danger btn-sm " style="background-color:#dd4b39;" >Hapus Detail </button>
                                <!--<button id="btnBatalSetup-br2" type="button" class="btn btn-warning btn-sm" style="background-color:#C26304;" name="urlBatalBr#input-site-id2">Batal Simpan</button>-->
                            </div>
                            
                        </div>
                    </div>
                </div>
            </div>
            <!-- Modal tambah transportir3 -->
            <div class="modal fade" id="tambah-transportir-modal3" data-backdrop="static" tabindex="-1" role="dialog" aria-labelledby="global-modal-label" aria-hidden="true">
                <div class="modal-dialog" style="width:1228px;">
                    <div id="global-modal-content" class="modal-content">
                        <div class="modal-header">
                            <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
                            <h4 class="modal-title">Data Transportir 3</h4>
                            <div>&nbsp;</div>    
                        </div>
                        <div id="modal-container">
                            <div class="modal-body" >
                                <table id="fixed-table3"  class="table table-bordered table-hover tbl-det-br"  style="margin-bottom:-5px;">
                                    <thead>
                                        <tr>
                                            <th style="width:10px;"><input type="checkbox" id="check-all-br3"/></th>         
                                                        
                                            <th style="width:100px">Kode</th>
                                            <th>Nama Transportir</th>
                                            <th style="width:150px">Tujuan</th>
                                            <th style="width:50px;text-align:right">Qty</th>
                                            <th style="width:100px;text-align:right">Harga</th>
                                            <th style="width:100px;text-align:right">Subtotal</th>
                                        </tr>
                                    </thead>
                                    <tbody id="tbl-input-row-br3">
                                        <?php if (isset($countDetTransportir3) && $countDetTransportir3 > 0) { 
                                            foreach ($detail_transportir3 as $key => $value) { 
                                        ?>
                                        <tr id="<?php echo $key; ?>">
                                            <td class="bottom">
                                                <input id="chk-br3box<?php echo $key; ?>" type="checkbox" />
                                            </td>
                                            <td>
                                                <input type="hidden" id="hid-br3kode<?php echo $key; ?>"  name="hid_br3_kode[]"  class="form-control detail" style="width:150px;" >
                                                <div class="input-group custom-search-form">
                                                    <input id="input-br3kode<?php echo $key; ?>" name="br3_kode[]" readonly class="form-control detail " style="width:80px;" value="<?php echo (isset($value->kode_transportir) ? $value->kode_transportir : '0') ?>">
                                                    <span class="input-group-btn">
                                                        <button id="btn-transportir3" class="btn btn-default btn-modal" type="button" url="<?php echo site_url('sales/get_transportir_detail'); ?>" label="List Transportir" attr-required="#kode_pt" attr-coloumn="kode_pt" attr-table="kode_transportir#nama_transportir#tujuan#harga" attr-target="list_transport3_<?php echo $key; ?>">
                                                            <i class="fa fa-chevron-down"></i>
                                                        </button>
                                                    </span>
                                                </div>
                                            </td>
                                            <td>
                                               <input id="input-br3nama<?php echo $key; ?>" name="br3_nama[]"  class="form-control detail" readonly value="<?php echo (isset($value->nama_transportir) ? $value->nama_transportir : '') ?>">
                                            </td>
                                            <td>
                                               <input id="input-br3tujuan<?php echo $key; ?>" name="br3_tujuan[]"  class="form-control detail" readonly style="width:150px;" value="<?php echo (isset($value->tujuan) ? $value->tujuan : '') ?>">
                                            </td>
                                            <td>
                                               <input id="input-br3qty<?php echo $key; ?>" name="br3_qty[]"  class="form-control detail currency" style="width:100px;text-align:right" value="<?php echo (isset($value->qty) ? $value->qty : '0') ?>">
                                            </td>
                                            <td>
                                               <input id="input-br3harga<?php echo $key; ?>" name="br3_harga[]"  class="form-control detail currency" readonly style="width:150px;text-align:right" value="<?php echo (isset($value->harga) ? $value->harga : '0') ?>">
                                            </td>
                                            <td>
                                               <input id="input-br3subtotal<?php echo $key; ?>" name="br3_subtotal[]"  class="form-control detail currency" readonly style="width:150px;text-align:right" value="<?php echo (isset($value->subtotal) ? $value->subtotal : '0') ?>">
                                            </td>
                                        </tr>
                                        <?php }
                                        } else {
                                        ?>
                                        <tr id="0">
                                            <td class="bottom">
                                                <input id="chk-br3box0" type="checkbox" />
                                            </td>
                                            
                                            <td>
                                                <!--<input id="input-br3kode0"  name="br3_kode[]"   class="form-control detail " style="width:100px;" >-->
                                                <input type="hidden" id="hid-br3kode0"  name="hid_br3_kode[]"  class="form-control detail" style="width:150px;" >
                                                <div class="input-group custom-search-form">
                                                    <input id="input-br3kode0"  name="br3_kode[]" readonly class="form-control detail " style="width:80px;" >
                                                    <span class="input-group-btn">
                                                        <button <?php echo $disabled; ?> id="btn-transportir3" class="btn btn-default btn-modal" type="button" url="<?php echo site_url('sales/get_transportir_detail'); ?>" label="List Transportir" attr-required="#kode_pt" attr-coloumn="kode_pt" attr-table="kode_transportir#nama_transportir#tujuan#harga" attr-target="list_transport3_0">
                                                            <i class="fa fa-chevron-down"></i>
                                                        </button>
                                                    </span>
                                                </div>
                                            </td>
                                            <td>
                                               <input id="input-br3nama0" name="br3_nama[]"  class="form-control detail" readonly>
                                            </td>
                                            <td>
                                               <input id="input-br3tujuan0" name="br3_tujuan[]"  class="form-control detail" readonly style="width:150px;">
                                            </td>
                                            <td>
                                               <input id="input-br3qty0" name="br3_qty[]"  class="form-control detail currency" style="width:100px;text-align:right" value="0">
                                            </td>
                                            <td>
                                               <input id="input-br3harga0" name="br3_harga[]"  class="form-control detail currency" value="0" readonly style="width:150px;text-align: right">
                                            </td>
                                            <td>
                                               <input id="input-br3subtotal0" name="br3_subtotal[]"  class="form-control detail currency" readonly style="width:150px;text-align:right" value="0">
                                            </td>
                                        </tr>
                                        <?php } ?>
                                    </tbody>
                                </table>
                                <div class="row">  &nbsp;</div>
                                <button title="Tambah baris" id="btn-add-row-br3" type="button" class="btn btn-primary btn-sm " data-toggle="tooltip" data-placement="top" title="Tambah Baris" <?php if (isset($flag) && $flag=='2'){echo trim('disabled="disabled"');}?>>
                                    <p class="fa fa-plus" style="margin:0 0 0px;"></p>
                                </button>
                            </div>

                            <div class="modal-footer">
                                <button type="button" class="btn btn-default btn-sm btn-close3">Keluar</button>
                                <button id="btn-remove-row-br3" type="button" name="input-br3kode" head="input-site-id2" class="btn btn-danger btn-sm " style="background-color:#dd4b39;" >Hapus Detail </button>
                                <!--<button id="btnBatalSetup-br3" type="button" class="btn btn-warning btn-sm" style="background-color:#C26304;" name="urlBatalBr#input-site-id2">Batal Simpan</button>-->
                            </div>
                            
                        </div>
                    </div>
                </div>
            </div>
            <div id="top-modul">
                <input id="modul" value="trans" style="display:none;"/>
                <input id="h_flag" value="<?php if(isset($h_flag)){ echo $h_flag; }else{ echo '1'; }?>" style="display:none;"/>
                <input id="method" name="method" value="insert:all" style="display:none;"/>
                <input id="u_delete" style="display:none;" value="<?php echo site_url("sales/trans_sales_order"); ?>">
                <input id="user" style="display:none;" value="<?php echo $this->session->userdata['logged_in']['iduser']; ?>">
                <input id="month" style="display:none;" value="<?php echo date("m"); ?>">
                <input id="year" style="display:none;" value="<?php echo  date("Y"); ?>">
            </div>
            <!--##--> 
            <div class="row-fluid">
                 <div id="head-modul">
                    <!--TOP COL-->
                    <div class="col-sm-12 col-md-12 col-lg-12 col-xs-12">
                        <div class="pembungkus">
                            <div class="row">
                                <div class="col-sm-12 col-md-12 col-lg-12 col-xs-12">
                                    <div class="form-inline pembungkus-lokasi" style="float:left;">
                                        <label>Domisili : </label>
                                        <div class="form-group">
                                        <?php 
                                        $lokasi_1 = '';
                                        $lokasi_2 = 'checked';
                                        if (isset($lokasi)){
                                            if ($lokasi == 1) {
                                                $lokasi_1 = 'checked';
                                                $lokasi_2 = '';
                                            }
                                        }
                                        ?>
                                            <label class="radio-inline">
                                                <input type="radio" name="optionLokasi" id="optionLokasi1" value="1" <?php echo $lokasi_1; ?>>HO
                                            </label>
                                            <label class="radio-inline">
                                                <input type="radio" name="optionLokasi" id="optionLokasi2" value="2" <?php echo $lokasi_2; ?>>SITE
                                            </label>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="separator">&nbsp;</div>
                        <div class="row">
                            <div class="col-sm-2 col-md-3 col-lg-2 col-xs-2">
                                <div class="form-group">
                                    <label>PT/SITE</label>
                                    <div class="input-group custom-search-form">
                                        <input class="form-control" id="kode_pt" name="kode_pt" readonly="readonly" value="<?php if(isset($kode_pt)){ echo $kode_pt; } ?>">
                                        <span class="input-group-btn">
                                            <button <?php echo $disabled; ?> id="btn-pt" class="btn btn-default btn-modal" type="button" url="<?php echo site_url('accounting/list_site'); ?>" label="PT/SITE" attr-option="1" attr-table="kode_pt#no_lokasi#area#nama_pt#option_level" attr-hidden="no_lokasi#option_level" attr-target="site_list" >
                                                <i class="fa fa-chevron-down"></i>
                                            </button>
                                        </span>
                                </div>
                                </div>
                            </div>
                            <div class="col-sm-10 col-md-9 col-lg-10 col-xs-10">
                                <label>&nbsp;</label>
                                <div class="form-group">
                                    <input class="form-control" readonly="readonly" id="nama_pt" value="<?php if(isset($site['nama_pt'])){ echo $site_fullname." - ".$site['nama_pt']; } ?>">
                                </div>
                            </div>
                        </div>
                        <div class="separator">&nbsp;</div>
                        <div class="separator">&nbsp;</div>
                    </div>
                    <!--LEFT COL-->
                    <div class="col-sm-6 col-md-6 col-lg-6 col-xs-6">
                        <div class="row">
                            <div class="col-sm-4 col-md-5 col-lg-4 col-xs-4">
                                <div class="form-group">
                                    <label>Tanggal</label>
                                    <input id="tgl_transaksi"  name="tgl_transaksi" class="form-control datetime" value="<?php if(isset($tgl_so)){ echo $tgl_so; }else{ echo date('d/m/Y'); }?>" <?php echo $disabled; ?>/>
                                </div>
                            </div>
                            <div class="col-sm-4 col-md-5 col-lg-4 col-xs-4">
                                <div class="form-group">
                                    <label>Mata Uang</label>
                                    <select id="kode_uang" <?php echo $disabled ?> name="kode_uang" class="form-control">
                                    <?php
                                        $mata_uang = $this->db->get('sales.master_mata_uang');
                                        foreach ($mata_uang->result() as $row_uang) {     
                                             if($row_uang->nama_mata_uang == (isset($mata_uang)?$mata_uang:'Rupiah')) {
                                                $selected = 'selected="selected"';
                                             } else {
                                                $selected = '';
                                             }
                                             echo '<option value='.$row_uang->nama_mata_uang.' '.$selected.' >'.$row_uang->nama_mata_uang.'</option>';
                                         } 
                                    ?>
                                </select>
                                </div>
                            </div>
                        </div>
                        <div class="separator">&nbsp;</div>
                        <div class="row">
                            <div class="col-sm-9 col-md-7 col-lg-9 col-xs-9">
                                <label>Nomor SO.</label>
                                <input id="kode_so" name="kode_so" class="form-control" readonly="readonly" value="<?php if(isset($no_so)){ echo $no_so; } ?>">
                            </div>
                            <div class="col-sm-2 col-md-2 col-lg-2 col-xs-2">
                                <label style="visibility:hidden;">empty&nbsp;</label>
                                <button id="btn-proses" type="button" class="btn btn-success btn-sm proses" <?php if(isset($no_so)){ echo 'disabled="disabled"'; } ?> <?php echo $disabled; ?>>Proses No SO. </button>
                            </div>
                        </div>
                        <div class="separator">&nbsp;</div>
                        <div class="row">
                            <div class="col-sm-4 col-md-5 col-lg-4 col-xs-4">
                                <label>Periode SO.</label>
                                <input id="periode1" name="periode1" class="form-control datetime" value="<?php if(isset($awal_kontrak)){ echo $awal_kontrak; }else{ echo date('d/m/Y'); }?>" <?php echo $disabled; ?>/>
                            </div>
                            <div class="col-sm-1 col-md-2 col-lg-1 col-xs-1" style="padding-top:25px;">
                                <label>&nbsp;</label>
                                <label>s.d</label>
                            </div>
                            <div class="col-sm-4 col-md-5 col-lg-4 col-xs-4">
                                <label>&nbsp;</label>
                                <input id="periode2" name="periode2" class="form-control datetime" value="<?php if(isset($akhir_kontrak)){ echo $akhir_kontrak; }else{ echo date('d/m/Y'); }?>" <?php echo $disabled; ?>/>
                            </div>
                        </div>
                        <div style="margin-top:10px" class="separator">&nbsp;</div>
                        <div class="pembungkus">
                          <div class="row">
                              <div class="col-sm-6 col-md-6 col-lg-6 col-xs-6">
                                <div class="form-inline pembungkus-lokasi" style="float:left;">
                                        <label>Status PPN : </label>
                                        <div class="form-group" id="statusppn">
                                        <?php 
                                        if (isset($status_ppn)){
                                            if ($status_ppn == 't') {
                                                $status_ppn1 = 'checked';
                                                $status_ppn2 = '';
                                            }else{
                                                $status_ppn1 = '';
                                                $status_ppn2 = 'checked';
                                            }
                                        ?>
                                            <label class="radio-inline">
                                                <input type="radio" name="status_ppn" class="detail" id="status_ppn1" value="t" <?php echo $status_ppn1; ?> <?php echo $disabled;?>>PPN
                                            </label>
                                            <label class="radio-inline">
                                                <input type="radio" name="status_ppn" class="detail" id="status_ppn2" value="f" <?php echo $status_ppn2; ?> <?php echo $disabled;?>>NON PPN
                                            </label>
                                        <?php }else{ ?>
                                            <label class="radio-inline">
                                                <input type="radio" name="status_ppn" class="detail" id="status_ppn1" value="t" >PPN
                                            </label>
                                            <label class="radio-inline">
                                                <input type="radio" name="status_ppn" class="detail" id="status_ppn2" value="f" checked>NON PPN
                                            </label>
                                        <?php } ?>

                                        </div>
                                    </div>
                                </div>
                                <div class="col-sm-6 col-md-6 col-lg-6 col-xs-6">
                                <div class="form-inline pembungkus-cabay" style="float:left;">
                                        <label>Bayar Dimuka : </label>
                                        <div class="form-group" id="cara_bayar">
                                        <?php 
                                        if (isset($cara_bayar)){
                                            if ($cara_bayar == '2') {
                                                $cara_bayar1 = 'checked';
                                                $cara_bayar2 = '';
                                            }else{
                                                $cara_bayar1 = '';
                                                $cara_bayar2 = 'checked';
                                            }
                                        ?>
                                            <label class="radio-inline">
                                                <input type="radio" name="cara_bayar" class="detail" id="cara_bayar1" value="2" <?php echo $cara_bayar1; ?> <?php echo $disabled;?>>YA
                                            </label>
                                            <label class="radio-inline">
                                                <input type="radio" name="cara_bayar" class="detail" id="cara_bayar2" value="1" <?php echo $cara_bayar2; ?> <?php echo $disabled;?>>TIDAK
                                            </label>
                                        <?php }else{ ?>
                                            <label class="radio-inline">
                                                <input type="radio" name="cara_bayar" class="detail" id="cara_bayar1" value="2">YA
                                            </label>
                                            <label class="radio-inline">
                                                <input type="radio" name="cara_bayar" class="detail" id="cara_bayar2" value="1" checked>TIDAK
                                            </label>
                                        <?php } ?>

                                        </div>
                                    </div>
                                </div>
                            </div>       
                        </div>
                        <div style="margin-top:10px" class="separator">&nbsp;</div>
                        <div class="row">
                            <div class="col-sm-6 col-md-6 col-lg-6 col-xs-6">
                                <label>Jenis Pengiriman Barang</label>
                                <select id="jenis_pengiriman" <?php echo $disabled ?> name="jenis_pengiriman" class="form-control">
                                <?php
                                    $jns_kirim = array('Franco','Loco');
                                    foreach ($jns_kirim as $jp) {     
                                         if($jp == (isset($jenis_pengiriman)?$jenis_pengiriman:'Franco')) {
                                            $selected = 'selected="selected"';
                                         } else {
                                            $selected = '';
                                         }
                                         echo '<option value='.$jp.' '.$selected.' >'.$jp.'</option>';
                                     } 
                                ?>
                                </select>
                            </div>
                            <div class="col-sm-3 col-md-3 col-lg-3 col-xs-3">
                                <label>Toleransi Qty</label>
                                <input id="toleransi_qty" name="toleransi_qty" class="form-control" value="<?php if(isset($toleransi_qty)){ echo $toleransi_qty; }else{ echo '2'; }?>" <?php echo $disabled; ?>/>
                            </div>
                            <div class="col-sm-3 col-md-3 col-lg-3 col-xs-3" style="padding-top:25px;">
                                <label>% (persen)</label> 
                            </div>
                        </div>
                        <div style="margin-top:10px" class="separator">&nbsp;</div>
                        <div class="row">
                            <div class="col-sm-12 col-md-12 col-lg-12 col-xs-12">
                                <label>Syarat Penyerahan</label>
                                <textarea name="syarat_penyerahan" class="form-control n_need" rows="10" style="height:150px;" <?php echo $disabled; ?>><?php if(isset($syarat_penyerahan)){ echo $syarat_penyerahan; } ?></textarea>
                            </div>
                        </div>
                        <div style="margin-top:10px" class="separator">&nbsp;</div>
                        <div class="row">
                            <div class="col-sm-12 col-md-12 col-lg-12 col-xs-12">
                                <label>Pembayaran</label>
                                <textarea name="syarat_pembayaran" class="form-control n_need" rows="10" style="height:150px;" <?php echo $disabled; ?>><?php if(isset($syarat_pembayaran)){ echo $syarat_pembayaran; } ?></textarea>
                            </div>
                        </div>
                        <div style="margin-top:10px" class="separator">&nbsp;</div>
                        <div class="row">
                            <div class="col-sm-12 col-md-12 col-lg-12 col-xs-12">
                                <label>Mutu</label>
                                <textarea name="mutu" class="form-control n_need" rows="10" style="height:150px;" <?php echo $disabled; ?>><?php if(isset($mutu)){ echo $mutu; } ?></textarea>
                            </div>
                        </div>
                        <div style="margin-top:10px" class="separator">&nbsp;</div>
                        <div class="row">
                            <div class="col-sm-12 col-md-12 col-lg-12 col-xs-12">
                                <label>Keterangan</label>
                                <textarea name="keterangan_heading" class="form-control n_need" rows="10" style="height:180px;" <?php echo $disabled; ?>><?php if(isset($keterangan)){ echo $keterangan; } ?></textarea>
                            </div>
                        </div>
                    </div>
                    <!--RIGHT COL-->
                    <div class="col-sm-6 col-md-6 col-lg-6 col-xs-6">
                        <div class="pembungkus">
                            <div class="row">
                                <div class="col-sm-4 col-md-4 col-lg-4 col-xs-4">
                                    <div class="form-group">
                                        <label>Buyer - 1</label>
                                        <div class="input-group custom-search-form">
                                            <input  id="kode_buyer1" name="kode_buyer1" attr="1" readonly="readonly" class="form-control" value="<?php if(isset($buyer_1)){ echo $buyer_1; } ?>">
                                            <span class="input-group-btn">
                                                <button <?php echo $disabled; ?> id="btn-buyer1" class="btn btn-default btn-modal" type="button" url="<?php echo site_url('sales/get_suplier_detail'); ?>" label="List Buyer" attr-required="#kode_pt" attr-param="tipe=1" attr-coloumn="kode_pt" attr-table="kode_suplier#nama_suplier" attr-target="list_buyer1">
                                                    <i class="fa fa-chevron-down"></i>
                                                </button>
                                            </span>
                                         </div>
                                    </div>
                                </div>
                                <div class="col-sm-6 col-md-6 col-lg-6 col-xs-6">
                                    <label>&nbsp;</label>
                                    <div class="form-group">
                                        <input id="nama_buyer1" class="form-control n_need" readonly="readonly" value="<?php if(isset($nama_suplier1)){ echo $nama_suplier1; }?>">
                                    </div>
                                </div>
                                <div class="col-sm-1 col-md-1 col-lg-1 col-xs-1">
                                    <label>OK</label>
                                    <input type="radio" name="optionBuyer" id="optionBuyer1" value="1" <?php if(isset($user)){ if($user =='1'){ echo 'checked';} }else{ echo "checked";} ?> hecked="checked" <?php echo $disabled; ?>>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-sm-4 col-md-4 col-lg-4 col-xs-4">
                                    <label>Discount</label>
                                    <div class="form-group input-group">
                                        <input id="disc1" name="disc1" class="form-control number-field" value="<?php if(isset($disc_1)){ echo $disc_1; }else{ echo '0';} ?>" <?php echo $disabled; ?>>
                                        <span class="input-group-addon">%</span>
                                    </div>
                                </div>
                                <div class="col-sm-6 col-md-6 col-lg-6 col-xs-6">
                                    <label>Total Harga</label>
                                    <div class="form-group">
                                        <input id="total_heading1" name="total_heading1" class="form-control number-field" readonly="readonly" value="<?php if(isset($harga_b1)){ echo $harga_b1; }else{ echo '0';} ?>">
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-sm-4 col-md-4 col-lg-4 col-xs-4" style="visibility:hidden">
                                    <label>Persentase Uang Muka</label>
                                    <div class="form-group input-group">
                                        <input id="persen_dp1" name="persen_dp1" class="form-control number-field" value="<?php if(isset($persen_dp1)){ echo $persen_dp1; }else{ echo '0';} ?>" <?php echo $disabled; ?>>
                                        <span class="input-group-addon">%</span>
                                    </div>
                                </div>
                                <div class="col-sm-6 col-md-6 col-lg-6 col-xs-6">
                                    <label>Uang Muka</label>
                                    <div class="form-group">
                                        <input id="uang_muka1" name="uang_muka1" class="form-control number-field" value="<?php if(isset($uang_muka1)){ echo $uang_muka1; }else{ echo '0';} ?>" <?php echo $disabled; ?>>
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-sm-4 col-md-4 col-lg-4 col-xs-4">
                                    <label></label>
                                    <div class="form-group input-group"></div>
                                </div>
                                <div class="col-sm-6 col-md-6 col-lg-6 col-xs-6">
                                    <label>Sisa Pembayaran</label>
                                    <div class="form-group">
                                        <input id="sisa_bayar1" name="sisa_bayar1" class="form-control number-field" readonly="readonly" value="<?php if(isset($sisa_bayar1)){ echo $sisa_bayar1; }else{ echo '0';} ?>">
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-sm-4 col-md-4 col-lg-4 col-xs-4">
                                    <label></label>
                                    <div class="form-group input-group">
                                        <button <?php echo $disabled; ?> id="btn-tambah-transportir1" type="button" class="btn btn-warning btn-sm tambahTransportir">Transport Detail</button>
                                    </div>
                                </div>
                                <div class="col-sm-6 col-md-6 col-lg-6 col-xs-6">
                                    <label>Total Biaya Transport</label>
                                    <div class="form-group">
                                        <input id="total_transport1" name="total_transport1" class="form-control number-field" readonly="readonly" value="<?php echo (isset($total_biaya_transport1) ? $total_biaya_transport1 : '0') ?>">
                                    </div>
                                </div>
                            </diV>
                            <div class="row">
                                <div class="col-sm-4 col-md-4 col-lg-4 col-xs-4">
                                    <label></label>
                                    <div class="form-group input-group">
                                        <!--<button <?php echo $disabled; ?> id="btn-tambah-transportir1" type="button" class="btn btn-warning btn-sm tambahTransportir">Transport Detail</button>-->
                                    </div>
                                </div>
                                <div class="col-sm-6 col-md-6 col-lg-6 col-xs-6">
                                    <label>Total Harga - Total Biaya Transport</label>
                                    <div class="form-group">
                                        <input id="gt_harga1" name="gt_harga1" class="form-control number-field" readonly="readonly" value="<?php echo (isset($gt_harga1) ? $gt_harga1 : '0') ?>">
                                    </div>
                                </div>
                            </diV>
                        </div>
                        <div class="separator">&nbsp;</div>
                        <div class="pembungkus">
                            <div class="row">
                                <div class="col-sm-4 col-md-4 col-lg-4 col-xs-4">
                                    <div class="form-group">
                                        <label>Buyer - 2</label>
                                        <div class="input-group custom-search-form">
                                            <input id="kode_buyer2" name="kode_buyer2" attr="2" readonly="readonly" class="form-control" value="<?php if(isset($buyer_2)){ echo $buyer_2; } ?>">
                                            <span class="input-group-btn">
                                                <button <?php echo $disabled; ?> id="btn-buyer2" class="btn btn-default btn-modal" type="button" url="<?php echo site_url('sales/get_suplier_detail'); ?>" label="List Buyer" attr-required="#kode_pt" attr-param="tipe=1" attr-coloumn="kode_pt" attr-table="kode_suplier#nama_suplier" attr-target="list_buyer2">
                                                    <i class="fa fa-chevron-down"></i>
                                                </button>
                                            </span>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-sm-6 col-md-6 col-lg-6 col-xs-6">
                                    <label>&nbsp;</label>
                                    <div class="form-group">
                                        <input id="nama_buyer2" class="form-control n_need" readonly="readonly" value="<?php if(isset($nama_suplier2)){ echo $nama_suplier2; }?>">
                                    </div>
                                </div>
                                <div class="col-sm-1 col-md-1 col-lg-1 col-xs-1">
                                    <div class="form-group">
                                        <label>&nbsp;</label>
                                        <div class="input-group custom-search-form">
                                            <input type="radio" name="optionBuyer" id="optionBuyer2" value="2" <?php if(isset($user)){ if($user =='2'){ echo 'checked';} }?> <?php echo $disabled; ?>>
                                        </div>
                                    </div> 
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-sm-4 col-md-4 col-lg-4 col-xs-4">
                                    <label>Discount</label>
                                    <div class="form-group input-group">
                                        <input id="disc2" name="disc2" class="form-control number-field" value="<?php if(isset($disc_2)){ echo $disc_2; }else{ echo '0';} ?>" <?php echo $disabled; ?>>
                                        <span class="input-group-addon">%</span>
                                    </div>
                                </div>
                                <div class="col-sm-6 col-md-6 col-lg-6 col-xs-6">
                                    <label>Total Harga</label>
                                    <div class="form-group">
                                        <input id="total_heading2" name="total_heading2" readonly="readonly" class="form-control number-field" value="<?php if(isset($harga_b2)){ echo $harga_b2; }else{ echo '0';} ?>">
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-sm-4 col-md-4 col-lg-4 col-xs-4" style="visibility:hidden">
                                    <label>Persentase Uang Muka</label>
                                    <div class="form-group input-group">
                                        <input id="persen_dp2" name="persen_dp1" class="form-control number-field" value="<?php if(isset($persen_dp2)){ echo $persen_dp2; }else{ echo '0';} ?>" <?php echo $disabled; ?>>
                                        <span class="input-group-addon">%</span>
                                    </div>
                                </div>
                                <div class="col-sm-6 col-md-6 col-lg-6 col-xs-6">
                                    <label>Uang Muka</label>
                                    <div class="form-group">
                                        <input id="uang_muka2" name="uang_muka2" class="form-control number-field" value="<?php if(isset($uang_muka2)){ echo $uang_muka2; }else{ echo '0';} ?>" <?php echo $disabled; ?>>
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-sm-4 col-md-4 col-lg-4 col-xs-4">
                                    <label></label>
                                    <div class="form-group input-group"></div>
                                </div>
                                <div class="col-sm-6 col-md-6 col-lg-6 col-xs-6">
                                    <label>Sisa Pembayaran</label>
                                    <div class="form-group">
                                        <input id="sisa_bayar2" name="sisa_bayar2" class="form-control number-field" readonly="readonly" value="<?php if(isset($sisa_bayar2)){ echo $sisa_bayar2; }else{ echo '0';} ?>">
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-sm-4 col-md-4 col-lg-4 col-xs-4">
                                    <label></label>
                                    <div class="form-group input-group">
                                        <button <?php echo $disabled; ?> id="btn-tambah-transportir2" type="button" class="btn btn-warning btn-sm tambahTransportir">Transport Detail</button>
                                    </div>
                                </div>
                                <div class="col-sm-6 col-md-6 col-lg-6 col-xs-6">
                                    <label>Total Biaya Transport</label>
                                    <div class="form-group">
                                        <input id="total_transport2" name="total_transport2" class="form-control number-field" readonly="readonly" value="<?php echo (isset($total_biaya_transport2) ? $total_biaya_transport2 : '0') ?>">
                                    </div>
                                </div>
                            </diV>
                            <div class="row">
                                <div class="col-sm-4 col-md-4 col-lg-4 col-xs-4">
                                    <label></label>
                                    <div class="form-group input-group">
                                        <!--<button <?php echo $disabled; ?> id="btn-tambah-transportir1" type="button" class="btn btn-warning btn-sm tambahTransportir">Transport Detail</button>-->
                                    </div>
                                </div>
                                <div class="col-sm-6 col-md-6 col-lg-6 col-xs-6">
                                    <label>Total Harga - Total Biaya Transport</label>
                                    <div class="form-group">
                                        <input id="gt_harga2" name="gt_harga2" class="form-control number-field" readonly="readonly" value="<?php echo (isset($gt_harga2) ? $gt_harga2 : '0') ?>">
                                    </div>
                                </div>
                            </diV>
                        </div>
                        <div class="separator">&nbsp;</div>
                        <div class="pembungkus">
                            <div class="row">
                                <div class="col-sm-4 col-md-4 col-lg-4 col-xs-4">
                                    <div class="form-group">
                                        <label>Buyer - 3</label>
                                        <div class="input-group custom-search-form">
                                            <input id="kode_buyer3" name="kode_buyer3" attr="3" class="form-control" readonly="readonly" value="<?php if(isset($buyer_3)){ echo $buyer_3; } ?>">
                                            <span class="input-group-btn">
                                                <button <?php echo $disabled; ?> id="btn-buyer3" class="btn btn-default btn-modal" type="button" url="<?php echo site_url('sales/get_suplier_detail'); ?>" label="List Buyer" attr-required="#kode_pt" attr-param="tipe=1" attr-coloumn="kode_pt" attr-table="kode_suplier#nama_suplier" attr-target="list_buyer3">
                                                    <i class="fa fa-chevron-down"></i>
                                                </button>
                                            </span>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-sm-6 col-md-6 col-lg-6 col-xs-6">
                                    <label>&nbsp;</label>
                                    <div class="form-group">
                                        <input id="nama_buyer3"  class="form-control n_need" readonly="readonly" value="<?php if(isset($nama_suplier3)){ echo $nama_suplier3; }?>">
                                    </div>
                                </div>
                                <div class="col-sm-1 col-md-1 col-lg-1 col-xs-1">
                                    <div class="form-group">
                                        <label>&nbsp;</label>
                                        <div class="input-group custom-search-form">
                                            <input type="radio" name="optionBuyer" id="optionBuyer3" value="3" <?php if(isset($user)){ if($user =='3'){ echo 'checked';} }?> <?php echo $disabled; ?>>
                                        </div>
                                    </div> 
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-sm-4 col-md-4 col-lg-4 col-xs-4">
                                    <label>Discount</label>
                                    <div class="form-group input-group">
                                        <input id="disc3" name="disc3" class="form-control number-field" value="<?php if(isset($disc_3)){ echo $disc_3; }else{ echo '0';} ?>" <?php echo $disabled; ?>>
                                        <span class="input-group-addon">%</span>
                                    </div>
                                </div>
                                <div class="col-sm-6 col-md-6 col-lg-6 col-xs-6">
                                    <label>Total Harga</label>
                                    <div class="form-group">
                                        <input id="total_heading3" name="total_heading3" class="form-control number-field" readonly="readonly" value="<?php if(isset($harga_b3)){ echo $harga_b3; }else{ echo '0';} ?>">
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-sm-4 col-md-4 col-lg-4 col-xs-4" style="visibility:hidden">
                                    <label>Persentase Uang Muka</label>
                                    <div class="form-group input-group">
                                        <input id="persen_dp2" name="persen_dp1" class="form-control number-field" value="<?php if(isset($persen_dp2)){ echo $persen_dp2; }else{ echo '0';} ?>" <?php echo $disabled; ?>>
                                        <span class="input-group-addon">%</span>
                                    </div>
                                </div>
                                <div class="col-sm-6 col-md-6 col-lg-6 col-xs-6">
                                    <label>Uang Muka</label>
                                    <div class="form-group">
                                        <input id="uang_muka3" name="uang_muka3" class="form-control number-field" value="<?php if(isset($uang_muka3)){ echo $uang_muka3; }else{ echo '0';} ?>" <?php echo $disabled; ?>>
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-sm-4 col-md-4 col-lg-4 col-xs-4">
                                    <label></label>
                                    <div class="form-group input-group"></div>
                                </div>
                                <div class="col-sm-6 col-md-6 col-lg-6 col-xs-6">
                                    <label>Sisa Pembayaran</label>
                                    <div class="form-group">
                                        <input id="sisa_bayar3" name="sisa_bayar3" class="form-control number-field" readonly="readonly" value="<?php if(isset($sisa_bayar3)){ echo $sisa_bayar3; }else{ echo '0';} ?>">
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-sm-4 col-md-4 col-lg-4 col-xs-4">
                                    <label></label>
                                    <div class="form-group input-group">
                                        <button <?php echo $disabled; ?> id="btn-tambah-transportir3" type="button" class="btn btn-warning btn-sm tambahTransportir">Transport Detail</button>
                                    </div>
                                </div>
                                <div class="col-sm-6 col-md-6 col-lg-6 col-xs-6">
                                    <label>Total Biaya Transport</label>
                                    <div class="form-group">
                                        <input id="total_transport3" name="total_transport3" class="form-control number-field" readonly="readonly" value="<?php echo (isset($total_biaya_transport3) ? $total_biaya_transport3 : '0') ?>">
                                    </div>
                                </div>
                            </diV>
                            <div class="row">
                                <div class="col-sm-4 col-md-4 col-lg-4 col-xs-4">
                                    <label></label>
                                    <div class="form-group input-group">
                                        <!--<button <?php echo $disabled; ?> id="btn-tambah-transportir1" type="button" class="btn btn-warning btn-sm tambahTransportir">Transport Detail</button>-->
                                    </div>
                                </div>
                                <div class="col-sm-6 col-md-6 col-lg-6 col-xs-6">
                                    <label>Total Harga - Total Biaya Transport</label>
                                    <div class="form-group">
                                        <input id="gt_harga3" name="gt_harga3" class="form-control number-field" readonly="readonly" value="<?php echo (isset($gt_harga3) ? $gt_harga3 : '0') ?>">
                                    </div>
                                </div>
                            </diV>
                        </div>
                        <div class="separator">&nbsp;</div>
                    </div>
                </div>
        </div>
        <div class="row">&nbsp;</div>
        <div class="col-sm-12 col-md-12 col-lg-12 col-xs-12" style="margin-top:20px">
            <div class="row" id="table-row">
                <table id="table-fixed" class="table table-bordered table-hover"  style="margin-bottom:-5px;width:1263px">
                    <thead>
                        <tr>
                            <th style="width:100px;">
                                <input type="checkbox" id="check-all"/>
                            </th>
                            <th></th>
                            <th>Jenis Barang</th>
                            <th>Satuan</th>
                            <th style="text-align:right">Qty</th>
                            <th style="text-align:right">Harga 1</th>
                            <th style="text-align:right">Harga 2</th>
                            <th style="text-align:right">Harga 3</th>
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
                                <input id="chk-box<?php echo $key; ?>" type="checkbox"/>
                                <div id="flag<?php echo $key; ?>" value="<?php echo $value->flag; ?>" class="flag"></div>
                            </td>
                            <td> 
                                <button  <?php echo $disabled; ?> id="btn-sync<?php echo $key; ?>" type="button" class="btn btn-sync btn-sm" attr-coloumn="kode_pt#kode_pr#tgl_transaksi" attr-data="#head-modul :input" <?php echo $c; ?>>
                                    <p id="sync<?php echo $key; ?>" class="fa  fa-rotate-right" style="margin:0 0 0px;<?php echo $f1; ?>"></p>
                                    <p id="de-sync<?php echo $key; ?>" class="fa  fa-refresh" style="margin:0 0 0px;<?php echo $f2; ?>" ></p>
                                </button>
                            </td>
                            <td style="width:220px;">
                                <select <?php echo $disabled; ?> class="form-control" name="optionBarang[]" style="height:35px">
                                  <?php
                                    foreach ($produk as $row) {
                                        $selected = '';
                                        if($row->kode_produk == $value->jenis_barang) {
                                          $selected = 'selected="selected"';
                                        }
                                        echo '<option style="height:150px" value="' . $row->kode_produk . '"'.$selected.'> ' . $row->inisial . ' </option>';
                                    }
                                  ?>
                                </select>
                            </td>
                            <td><input <?php echo $disabled; ?> id="satuan<?php echo $key; ?>" name="satuan[]" class="form-control" maxlength="10" value="<?php if(isset($value->satuan)){ echo $value->satuan; } ?>"></td>
                            <td><input <?php echo $disabled; ?> id="qty<?php echo $key; ?>" name="qty[]" class="form-control number-field" value="<?php if(isset($value->jumlah)){ echo $value->jumlah; }else{ echo '0'; } ?>"></td>
                            <td><input <?php echo $disabled; ?> id="harga1<?php echo $key; ?>" name="harga1[]" class="form-control number-field" type="text" value="<?php if(isset($value->satuan_b1_harga)){ echo $value->satuan_b1_harga; }else{ echo '0'; } ?>"/></td>
                            <td><input <?php echo $disabled; ?> id="harga2<?php echo $key; ?>" name="harga2[]" class="form-control number-field" type="text" value="<?php if(isset($value->satuan_b2_harga)){ echo $value->satuan_b2_harga; }else{ echo '0'; } ?>"/></td>
                            <td><input <?php echo $disabled; ?> id="harga3<?php echo $key; ?>" name="harga3[]" class="form-control number-field" type="text" value="<?php if(isset($value->satuan_b3_harga)){ echo $value->satuan_b3_harga; }else{ echo '0'; } ?>"/></td>
                        </tr>   
                        <?php } ?>
                        <?php }else{ ?>
                        <tr index="0">
                            <td>
                                <input id="chk-box0" type="checkbox"/>
                                <div id="flag0" value="1" class="flag"></div>
                            </td>
                            <td> 
                                <button id="btn-sync0" type="button" class="btn btn-sync btn-sm" attr-coloumn="kode_pt#kode_pr#tgl_transaksi" attr-data="#head-modul :input">
                                    <p id="sync0" class="fa  fa-rotate-right" style="margin:0 0 0px;"></p>
                                    <p id="de-sync0" class="fa  fa-refresh" style="margin:0 0 0px;display:none;" ></p>
                                </button>
                            </td>
                            <td style="width:220px;">
                                <select class="form-control" name="optionBarang[]" style="height:35px">
                                  <?php
                                    foreach ($produk as $row) {
                                        echo '<option value="' . $row->kode_produk . '"> ' . $row->inisial . ' </option>';
                                    }
                                  ?>
                                </select>
                            </td>
                            <td><input id="satuan0" name="satuan[]" class="form-control" value="-"></td>
                            <td><input id="qty0" name="qty[]" class="form-control number-field" value="0"></td>
                            <td><input id="harga10" name="harga1[]" class="form-control number-field" value="0" type="text" /></td>
                            <td><input id="harga20" name="harga2[]" class="form-control number-field" value="0" type="text" /></td>
                            <td><input id="harga30" name="harga3[]" class="form-control number-field" value="0" type="text" /></td>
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
        <div class="row lower-container">
             <div class="col-sm-2 col-md-4 col-lg-2 col-xs-2">
                    <div class="form-group">
                        <label>Disetujui,</label>
                        <div class="input-group custom-search-form">
                            <input <?php echo $disabled; ?> class="form-control" id="kode_npk1" name="kode_npk1" placeholder="NPK" value="<?php if(isset($npk_setuju)){ echo $npk_setuju; } ?>">
                            <span class="input-group-btn">
                                <button <?php echo $disabled; ?> id="btn-npk1" class="btn btn-default btn-modal" type="button" url="<?php echo site_url('payroll/get_biodata_short'); ?>" label="LIST NPK" attr-required="#kode_pt" attr-coloumn="kode_pt" attr-table="no_npk#nama#nama_jabatan" attr-target="npk_list1" attr-param="util_auth=1">
                                    <i class="fa fa-chevron-down"></i>
                                </button>
                            </span>
                        </div>
                        <div class="form-group">
                            <label>&nbsp;</label>
                            <input class="form-control" id="nama_npk1" name="nama_npk1" value="<?php if(isset($nama_setuju)){ echo $nama_setuju; }?>" placeholder="Nama" readonly="readonly">
                        </div>
                    </div>
                </div>
                <div class="col-sm-2 col-md-4 col-lg-2 col-xs-2">
                    <div class="form-group">
                        <label>Disetujui,</label>
                        <div class="input-group custom-search-form">
                            <input <?php echo $disabled; ?> class="form-control" id="kode_npk2" name="kode_npk2" placeholder="NPK" value="<?php if(isset($npk_setuju2)){ echo $npk_setuju2; } ?>">
                            <span class="input-group-btn">
                                <button <?php echo $disabled; ?> id="btn-npk2" class="btn btn-default btn-modal" type="button" url="<?php echo site_url('payroll/get_biodata_short'); ?>" label="LIST NPK" attr-required="#kode_pt" attr-coloumn="kode_pt" attr-table="no_npk#nama#nama_jabatan" attr-target="npk_list2" attr-param="util_auth=1">
                                    <i class="fa fa-chevron-down"></i>
                                </button>
                            </span>
                        </div>
                        <div class="form-group">
                            <label>&nbsp;</label>
                            <input class="form-control" id="nama_npk2" name="nama_npk2" value="<?php if(isset($nama_setuju2)){ echo $nama_setuju2; }?>" placeholder="Nama" readonly="readonly">
                        </div>
                    </div>
                </div>
                <div class="col-sm-2 col-md-4 col-lg-2 col-xs-2">
                    <div class="form-group">
                        <label>Dibuat oleh,</label>
                        <div class="input-group custom-search-form">
                            <input readonly class="form-control" id="kode_npk3" name="kode_npk3" placeholder="NPK" value="<?php echo (isset($npk_pembuat) ? $npk_pembuat : $this->session->userdata['logged_in']['npk']) ?>">
                            <span class="input-group-btn">
                                <button disabled id="btn-npk3" class="btn btn-default btn-modal" type="button" url="<?php echo site_url('payroll/get_biodata_short'); ?>" label="LIST NPK" attr-required="#kode_pt" attr-coloumn="kode_pt" attr-table="no_npk#nama#nama_jabatan" attr-target="npk_list3" attr-param="util_auth=1">
                                    <i class="fa fa-chevron-down"></i>
                                </button>
                            </span>
                        </div>
                        <div class="form-group">
                            <label>&nbsp;</label>
                            <input class="form-control" id="nama_npk3" name="nama_npk3" value="<?php echo (isset($nama_pembuat) ? $nama_pembuat : $this->session->userdata['logged_in']['nama']) ?>" placeholder="Nama" readonly="readonly">
                        </div>
                    </div>
                </div>
        </div>
        <div class="row">&nbsp;</div>
        <div class="row button-container">
            <div class="col-sm-9 col-md-9 col-lg-9 col-xs-9">
                <button style='display:none' <?php echo $disabled; ?> id="btn-add-row" type="button" class="btn btn-primary btn-sm" data-toggle="tooltip" data-placement="top" title="Tambah Baris">
                    <p class="fa fa-plus" style="margin:0 0 0px;"></p>
                </button>
                <button id='btn-print1' type="button" class="btn btn-primary btn-sm" attr-url="<?php echo site_url("sales/cetak_so"); ?>" attr-coloumn="kode_pt#kode_so" modul="report#1" style="margin-left:20px;" data-toggle="tooltip" data-placement="top" title="Cetak ke layar">
                    <p class="fa fa-file-text" style="margin:0 0 0px;"></p>
                </button>
                <button id='btn-print3' type="button" class="btn btn-primary btn-sm" attr-url="<?php echo site_url("sales/cetak_so"); ?>" attr-coloumn="kode_pt#kode_so" modul="report#2" style="margin-left:20px;" data-toggle="tooltip" data-placement="top" title="Cetak ke layar">
                    Cetak Kontrak
                </button>
                <button id='btn-print2' type="button" class="btn btn-warning btn-sm" attr-url="<?php echo site_url("sales/cetak_detail_transportir"); ?>" attr-coloumn="kode_pt#kode_so" modul="report#1" style="margin-left:20px;" data-toggle="tooltip" data-placement="top" title="Cetak detail transportir">
                    <p class="fa fa-file-text" style="margin:0 0 0px;"></p>
                </button>
                <button id="btn-new" type="button" class="btn btn-primary btn-sm" url="<?php echo site_url('sales/trans_sales_order'); ?>" data-toggle="tooltip" data-placement="top" title="Transaksi Baru">
                    <p class="fa fa-pencil" style="margin:0 0 0px;"></p>
                </button>
                <button <?php echo $disabled; ?> id="btn-delete" type="button" class="btn btn-danger btn-sm" url="<?php echo site_url('sales/trans_sales_order'); ?>" data-toggle="tooltip" data-placement="top" title="Hapus transaksi" attr-data="#kode_pt,#kode_so,#tgl_transaksi">
                    <p class="fa fa-trash-o" style="margin:0 0 0px;"></p>
                </button>
                <button <?php echo $disabled; ?> id="btn-save" toogle="disable" type="button" class="btn btn-primary btn-sm" data-toggle="tooltip" data-placement="top" title="Simpan Semua" attr-coloumn="kode_pt#kode_so">
                    <p class="fa fa-save" style="margin:0 0 0px;"></p>
                </button>
            </div>
            <div class="col-sm-3 col-md-3 col-lg-3 col-xs-3">
                <button <?php echo $disabled; ?> id="btn-hapus" role="long" type="button" class="btn btn-danger btn-sm" style="background-color:#dd4b39;" attr-coloumn="kode_pt" attr-data="#kode_pt,#kode_so,#tgl_transaksi">Hapus Detail </button>
                <button id="btn-batal" role="long" type="button" class="btn btn-warning btn-sm" style="background-color:#C26304;" attr-coloumn="kode_pt" attr-data="#kode_pt,#kode_so,#tgl_transaksi">Batal Simpan</button>
            </div>
        </div>
                 
    </div>
</div>
</form>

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