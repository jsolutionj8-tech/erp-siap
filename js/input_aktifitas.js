 $(document).ready(function() {
    $("#btnSimpanAkt").on("click", function() {

    $(".group").removeAttr('disabled');
    $('#selectedRow').val('-1');
    $('.form-submitBr').trigger('submit',['returnHid','budget','']); 
    $(".group").attr('disabled','disabled'); 
    $(".detail").removeAttr('disabled');                  
    });

    $(document).on('click', 'button[id^="btn-aktifitas"]' ,function() {
        $('#tbl-input-row2').html('');
        $('#input-lokasi').val("");
        var index = $(this).closest("tr").index();
        $("#temp-index-akt").val(index);
        var site_id = $("#input-site-id").val();
        var site_name = $("#input-site-name").val();
        var tahun = $("#input-tahun").val();       
        var bulan = $("#input-bulan").val(); 
        var perkiraan =  $("#input-account"+index).val(); 
        var nama_perkiraan =  $("#input-desc"+index).val();  
        perkiraan = perkiraan.replace(new RegExp("-", 'g'),"");
        if (typeof site_id === "undefined" || site_id.length == 0) {
             jAlert('Site belum diisi!','warning');
            return false;
        }
        if (typeof tahun === "undefined" || tahun.length == 0) {
             jAlert('Tahun belum diisi!','warning');
            return false;
        }
        if (typeof bulan === "undefined" || bulan.length == 0) {
             jAlert('Bulan belum diisi!','warning');
            return false;
        }
        $("#input-site-id2").val(site_id);
        $("#input-site-name2").val(site_name);
        $("#bulan2").val(bulan);
        $("#tahun2").val(tahun);
        $('#aktifitas-modal').modal('show');
        $(".head-aktifitas").val("List Aktifitas untuk perkiraan ("+nama_perkiraan+")");
        //loadSaldo(site_id,bulan,tahun,perkiraan);

    });

     var table2 = $("#fixed-table2").DataTable({
        "scrollY":"250px",
        "scrollX":"0px",
        "scrollCollapse": false,
        "paging": false,
        "bFilter": false, 
        "bInfo": false,
        "bSort": false,
        "bAutoWidth": false,
        //"bAutoWidth": false // Disable the auto width calculation 
    });    
    $(window).resize( function () {
        table2.columns.adjust();
    }); 

     $(document).on('click', 'input[id^="check-all-br"]' ,function() {
        if($(this).is(":checked")){
            $('input[id^="chk-brbox"]').prop('checked', true);
        }else{
            $('input[id^="chk-brbox"]').prop('checked', false);
        }  
    });

     $(document).on('change', 'input[id^="input-brqty"],input[id^="input-brharga"]' ,function() {
        var index = $(this).closest("tr").index();
        var qty = $("#input-brqty"+index).val();
        qty = qty.replace(/\./g,'');   
        var harga = $("#input-brharga"+index).val();
        harga = harga.replace(/\./g,''); 
        var total = parseInt(qty) * parseInt(harga);
        $('#total') 
        $("#input-brtotal"+index).autoNumeric('set', total);
        hitungTotalAktivitas();

     });

});


function loadSaldo(site_id,bulan,tahun,perkiraan,kode_blok){
    perkiraan = perkiraan.replace(new RegExp("-", 'g'),"");
    $("#temp-perkiraan").val(perkiraan);
    var url = $("#loadAktivitas").val();
    param ="kode_pt="+site_id+"&bulan="+bulan+"&tahun="+tahun+"&perkiraan="+perkiraan+"&kode_blok="+kode_blok;
    $.ajax({ // ajax call starts
        url: url , // JQuery loads serverside.php
        dataType: 'json', // Choosing a JSON datatype
        data: param,
        type:'POST',
        success: function(data) // Variable data contains the data we get from serverside
        { 
            var dor     =   new Array;
            var n = data.data.length;   
            if (n > 0){         
                $('#tbl-input-row2').html('');    
                
                $.each(data.data, function(i,row){
                    flag_budget = row.flag_budget;
                    if (row.flag_budget == '2'){
                        sync="display:none;";
                        de_sync="";
                        color = "style='background-color:#009900'";
                    }else{
                        sync="";
                        de_sync="display:none;";
                        color = "style='background-color:#CC0000'";
                    }

                    if (row.level == '5'){
                        disabled="";
                        class_id = 'detail';
                    }else{
                        disabled="disabled";
                        class_id = 'group';
                    }

                    if(row.satuan == null){
                        row.satuan=0;
                    }
                    if(row.jumlah_qb == null){
                        row.jumlah_qb =0;
                    }
                    if(row.harga_b == null){
                        row.harga_b=0;
                    }
                    $('#tbl-input-row2').append('<tr id="'+i+'">'
                                +'<td class="bottom">'
                                    +'<input id="chk-brbox'+i+'" type="checkbox" />'
                                +'</td>'
                 
                                +'<td>'
                                   +'<input id="input-brkode-aktv'+i+'" name="aktivitas[]" readonly="readonly" class="form-control detail activity"  style="cursor:pointer !important;width:150px;" value="'+row.kode_activity+'">'
                                +'</td>'
                                +'<td>'
                                    +'<input id="input-brdesc'+i+'" name="description[]" readonly="readonly" class="form-control detail " style="width:400px;" value="'+row.nama_activity+'">'
                                +'</td>'
                                +'<td>'
                                    +'<input id="input-brsts'+i+'" name="status[]" readonly="readonly" class="form-control detail " style="width:50px;" value="'+row.status+'">'
                                +'</td>'
                                +'<td>'
                                    +'<input id="input-brsatuan'+i+'" name="satuan[]" readonly="readonly" class="form-control detail " style="width:60px;" value="'+row.satuan+'">'
                                +'</td>'
                                +'<td>'
                                    +'<input id="input-brqty'+i+'" name="qty[]" class="form-control '+class_id+' currency " style="width:120px;text-align:right;" value="'+row.jumlah_qb+'" '+disabled+'>'
                                     +'<input type="hidden" id="hidden-brqty'+i+'" name="hidden_qty[]" class="form-control '+class_id+' currency" style="width:120px;text-align:right;" value="'+row.jumlah_qb+'" '+disabled+'>'
                                +'</td>'
                                +'<td>'
                                    +'<input id="input-brharga'+i+'" name="harga[]" class="form-control '+class_id+' currency" style="width:120px;text-align:right;" value="'+row.harga_b+'" '+disabled+'>'
                                    
                                +'</td>'
                                +'<td>'
                                    +'<input id="input-brtotal'+i+'" name="total[]" readonly="readonly" class="form-control detail currency" style="width:120px;text-align:right;" value="'+row.total_b+'">'
                                    +'<input type="hidden" id="hidden-brtotal'+i+'" name="hidden_total[]" readonly="readonly" class="form-control detail currency" style="width:120px;text-align:right;" value="'+row.total_b+'">'
                                    
                                +'</td>'                       
                            +'</tr>');
                }); 
                //loadNumber();
                loadDelimiter();
     

            }
          $(".backdrop2").css("display","none");
          $(".modals2").css("display","none");            
            
        }
    }); 
}

function hitungTotalAktivitas(){
    var id = $("#temp-index-akt").val();
    var GrandTotal=0;
    var id_group = 0;
    $("input[id^='input-brtotal']").each(function(){

      var index = $(this).closest("tr").attr('id');
      var sts = $("#input-brsts"+index).val();
      if(sts == 'D'){
          total = this.value;
          total = total.replace(/\./g,'');    
          GrandTotal += parseInt(total); 
      }else{
        id_group  = index;
      }
            
    }); 

    // var koreksi = $("#input-jumlah"+$("#temp-index-akt").val()).autoNumeric('get');
    // var saldo_akhir = parseFloat(GrandTotal) + parseFloat(koreksi);

    $("#input-brtotal"+id_group).autoNumeric('set', GrandTotal);
    // $("#input-saldo-awal"+$("#temp-index-akt").val()).autoNumeric('set', GrandTotal);
    // $("#input-saldo-akhir"+$("#temp-index-akt").val()).autoNumeric('set', saldo_akhir);
}
    

