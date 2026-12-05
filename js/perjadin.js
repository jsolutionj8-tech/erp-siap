$(document).ready(function() {
    loadDelimiter();
    loadDate();
    $(document).on('change', 'input[id^="check-hc"]' ,function() {
       
        if(this.checked) {
            $(this).closest('tr').find('input[id^="chck_hc"]').val('t');
        }else{
            $(this).closest('tr').find('input[id^="chck_hc"]').val('f');

        }
        var index = $(this).closest("tr").attr('id');
        $("#input-qtyplan"+index+",#input-qtyreal"+index).focusout();
    });
     $(document).on('change',"input[id^='input-tanggal-mulai'],input[id^='input-tanggal-akhir']" ,function() {
        var tanggal_mulai = $("#input-tanggal-mulai").val();
        var tanggal_akhir = $("#input-tanggal-akhir").val();
    
        var selisih = datediff(tanggal_mulai,tanggal_akhir,'days');

        $("#hari_kalender").val(parseFloat(selisih)+1);
    });

    $("#btn-proses-id").click(function() {
       
        var site_id = $('#input-site-id').val();

        var url = $("#urlGen").val();

       
        var no_akhir = 0;
        if (typeof site_id === "undefined" || site_id.length == 0) {
            alert('Site masih kosong!');
            return false;
        }


        var len = $('#tbl-input-row').length;
        var sat = $('#tbl-input-row tr:first').find('td:nth-child(4)').find('input:text').val();
  
        if (len >= 1  && sat != "-" && typeof sat != 'undefined') {
            alert("Hapus detail terlebih dahulu");
            return false;
        }else{
            $.ajax({ // ajax call starts
            url: url+'/'+site_id, // JQuery loads serverside.php
            dataType: 'json', // Choosing a JSON datatype
            data: null,
            success: function(data) // Variable data contains the data we get from serverside
            { 
                var dor     =   new Array;
                var n = data.data.length;
                var zero = new Padder(3);
                if (n != 0) {
                    $.each(data.data, function(i,row){
                        no_akhir = parseInt(row.no_akhir)+1;
                    });
                }else{
                    no_akhir = 1;
                }

                var zero2 = new Padder(2);
                var user_id = zero2.pad($('#input-user-id').val());
                var no_dl = $("#no_dl").val();
                var lokasi = $('input[id^="optionLokasi"]:checked').val();
                var status = $('input[name=optionStatus]:checked').val();

                if(status =='1'){
                  var full_kode = 'DL.'+zero.pad(no_akhir)+'/'+site_id+'/'+$('#input-month-id').val()+'-'+$('#input-year-id').val()+'-'+user_id;
                  $('#input-dl-id').val(full_kode);
                }else{
                  var full_kode = 'DK.'+zero.pad(no_akhir)+'/'+site_id+'/'+$('#input-month-id').val()+'-'+$('#input-year-id').val()+'-'+user_id;
                  $('#no_deklarasi').val(full_kode);
                  loadData(no_dl);
                }
                
                disabledHeading();
            }
            });
        } 
    });


    $(document).on('focusout',"input[id^='input-qtyplan'],input[id^='input-hargaplan']" ,function() {
        var index = $(this).closest("tr").index();
        var qty = $("#input-qtyplan"+index).val();
        var harga= $("#input-hargaplan"+index).val();
        harga =harga.replace(/\./g, '');
         qty =qty.replace(/\,/g, '.');
        var total =qty * harga;
        $("#input-totalplan"+index).autoNumeric('set', total);
        var grandtotal=0;

        $("input[id^='input-totalplan']").each(function(){
          var index = $(this).closest("tr").attr('id');
          var hc   = $("#chck_hc"+index).val();
          if(hc=='f'){
            subtotal = this.value;
            subtotal = subtotal.replace(/\./g,'');    
            grandtotal += parseInt(subtotal);  
          }             
        });


        $("#input-tplan").autoNumeric('set', grandtotal);  
        var tplan =  $("#input-tplan").val();
        tplan =tplan.replace(/\./g, '');
        var treal =  $("#input-treal").val();
        treal =treal.replace(/\./g, '');
        var tsisa = tplan - treal;
        $("#input-tsisa").autoNumeric('set', tsisa);    
        var tsisa =  $("#input-tsisa").val();
        tsisa =tsisa.replace(/\./g, '');
        var terbilang = to_text(tsisa);
        $("#input-terbilang-id").val(terbilang+" Rupiah");       
    });

    $(document).on('focusout',"input[id^='input-qtyreal'],input[id^='input-hargareal']" ,function() {
       var index = $(this).closest("tr").index();
       var qty = $("#input-qtyreal"+index).val();
       var harga= $("#input-hargareal"+index).val();
       qty =qty.replace(/\,/g, '.');
       harga =harga.replace(/\./g, '');
       var total =qty * harga;
       $("#input-totalreal"+index).autoNumeric('set', total);
       var grandtotal=0;
       $("input[id^='input-totalreal']").each(function(){
        var index = $(this).closest("tr").attr('id');
          var hc   = $("#chck_hc"+index).val();
          if(hc=='f'){
            subtotal = this.value;
            subtotal = subtotal.replace(/\./g,'');    
            grandtotal += parseInt(subtotal);
          }     
        }); 
        $("#input-treal").autoNumeric('set', grandtotal);    
        var tplan =  $("#input-tplan").val();
        tplan =tplan.replace(/\./g, '');
        var treal =  $("#input-treal").val();
        treal =treal.replace(/\./g, '');
        var tsisa = tplan - treal;
        $("#input-tsisa").autoNumeric('set', tsisa);     
        var tsisa =  $("#input-tsisa").val();
        tsisa =tsisa.replace(/\./g, '');
        var terbilang = to_text(tsisa);
        $("#input-terbilang-id").val(terbilang+" Rupiah");
    });

    $('#cetak-action').click(function() {
        var status = $('input[name=optionStatus]:checked').val();
        if(status=='1'){
          var no_transaksi= $('#input-dl-id').val();
        }else{
          var no_transaksi= $('#no_deklarasi').val();
        }
        
        no_transaksi = no_transaksi.replace(new RegExp("/", 'g'),"_");
        var url =$("#urlCetak").val();
        if ($('#optionStatus1').is(':checked')) {
          var type='1';
        }else{
          var type='2';
        }
       
        var url = url+'/'+no_transaksi+'/'+type;
        window.open(url);  
    });
    
    $( "#btn-add-row" ).click(function() {
            var kode_pt = $("#input-site-id").val();
    
            //debugger;
            len = $('#fixed-table tr:last').attr('id');           

            if (typeof len == 'undefined'){
               var i = 0;     
               var baris= 0;
            }else{
               var i = parseInt(len) + 1;    
               var baris = $('input[id^="input-kodedl"]').length; 
            }
            

            $('#tbl-input-row').append('<tr id="'+i+'">'
                                        +'<td class="bottom">'
                                            +'<input id="chk-box'+i+'" type="checkbox" class="detail" />'
                                        +'</td>'
                                        +'<td> '
                                            +'<button id="btn-sync'+i+'" type="button" class="btn btn-sync btn-sm detail" value="0"  >'
                                                +'<p id="sync'+i+'" class="fa  fa-rotate-right" style="margin:0 0 0px;"></p>'
                                                +'<p id="de-sync'+i+'" class="fa  fa-refresh" style="margin:0 0 0px;display:none;" ></p>'
                                            +'</button>'
                                        +'</td>'       
                                        +'<td>'
                                        +'    <div class="input-group custom-search-form">'
                                        +'        <input class="form-control heading" id="kode_pt'+i+'"  name="kode_pt_dt[]" style="background-color:white !important;width:100px" '
                                        +'            value="'+kode_pt+'" >'
                                        +'        <span class="input-group-btn">'
                                        +'            <button id="btn-site-dt" class="btn btn-default" type="button" >'
                                        +'                <i class="fa fa-chevron-down"></i>'
                                        +'            </button>'
                                        +'        </span>'
                                        +'    </div>'
                                        +'</td>  '                     
                                        +'<td> '                                                                              
                                            +'<div class="input-group custom-search-form">'
                                                +'<input id="input-kodedl'+i+'"  name="kodedl[]"   class="form-control detail notempty" style="cursor:pointer !important;width:50px;"   value="-"> '                      
                                                +'<input type="hidden" id="hid-kodedl'+i+'"  name="hid_kodedl[]"  class="form-control" style="width:150px;" >'
                                                +'<span class="input-group-btn">'
                                                    +'<button id="btn-kodedl'+i+'" class="btn btn-default detail" type="button" >'
                                                        +'<i class="fa fa-chevron-down"></i>'
                                                    +'</button>'
                                                +'</span>'
                                            +'</div>    '
                                        +'</td>'
                                        +'<td>'
                                            +'<div class="input-group custom-search-form">'
                                                +'<input id="input-item-perjadin'+i+'"  name="item_perjadin[]"  class="form-control detail  notempty" style="width:200px;"  value="-">'
                                                +'<input type="hidden" id="hid-item-perjadin'+i+'"  name="hid_item_perjadin[]"  class="form-control" style="width:150px;" >'
                                                +'<span class="input-group-btn">'
                                                    +'<button id="btn-item-perjadin" class="btn btn-default detail" type="button" >'
                                                        +'<i class="fa fa-chevron-down"></i>'
                                                    +'</button>'
                                                +'</span>'
                                            +'</div>'
                                        +'</td>'
                                        +'<td>'
                                           +'<input id="input-qtyplan'+i+'"  name="qty_plan[]"  class="form-control detail" style="width:75px;"  value="0">'
                                        +'</td>'
                                        +'<td>'
                                           +'<input id="input-qtyreal'+i+'" readonly name="qty_real[]"  class="form-control detail" style="width:75px;"   value="0">'
                                        +'</td>'
                                        +'<td>'
                                           +'<div class="input-group custom-search-form">'
                                                +'<input id="input-satuan'+i+'"  name="satuan[]"  class="centering form-control detail  notempty" style="width:75px;"  value="-">'                    
                                                +'<span class="input-group-btn">'
                                                    +'<button id="btn-satuan'+i+'" class="btn btn-default detail" type="button" >'
                                                        +'<i class="fa fa-chevron-down"></i>'
                                                    +'</button>'
                                                +'</span>'
                                            +'</div>'
                                        +'</td>'
                                        +'<td>'
                                           +'<input id="input-hargaplan'+i+'"  name="harga_plan[]"  class="form-control detail currency" style="text-align:right;width:100px;"  value="0">'
                                        +'</td>'
                                        +'<td>'
                                           +'<input id="input-hargareal'+i+'" readonly name="harga_real[]"  class="form-control detail currency" style="text-align:right;width:100px;"   value="0">'
                                       +' </td>'
                                        +'<td>'
                                           +'<input id="input-totalplan'+i+'"  name="total_plan[]"  readonly="readonly" class="form-control detail currency total'+i+'" style="text-align:right;width:100px;"  value="0">'
                                           +'<input type="hidden" id="hid-input-totalplan'+i+'"  name="hid_total_plan[]"  readonly="readonly" class="form-control detail " style="width:100px;"  value="0">'
                                        +'</td>'
                                        +'<td>'
                                           +'<input id="input-totalreal'+i+'"  name="total_real[]"  readonly="readonly" class="form-control detail currency total2'+i+'" style="text-align:right;width:100px;"   value="0">'
                                           +'<input type="hidden" id="hid-input-totalreal'+i+'"  name="hid_total_real[]"  readonly="readonly" class="form-control detail  " style="width:100px;"   value="0">'
                                        +'</td>'
                                        +'<td>'
                                        +'   <input id="check-hc'+i+'" type="checkbox"  class="detail"  />'
                                        +'    <input id="chck_hc'+i+'" name="hc[]" value="f" style="display:none;"/>'
                                        +'</td> '
          
                                    +'</tr>');
            loadDelimiter();
            var jum = parseInt(baris)+1;
            $('#jml').html('Jumlah Baris :'+jum);


         $('.dataTables_scrollBody').scrollTop(99999999);
    });

    function loadData(no_dl){
  $(".backdrop2").css("display","block");
  $(".modals2").css("display","block");
  //alert('change detected');
  var url = $("#urlLoadPerjadin").val();
  var param = "no_dl="+no_dl;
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
                $('#tbl-input-row').html('');    
                var html = "";
            
                $.each(data.data, function(i,row){
                  if(row.mflag_hr =='t'){
                    checked_hc = 'checked';
                  }else{
                    checked_hc = '';
                  }

                   $('#tbl-input-row').append('<tr id="'+i+'">'
                                        +'<td class="bottom">'
                                            +'<input id="chk-box'+i+'" type="checkbox" class="detail" />'
                                        +'</td>'
                                        +'<td> '
                                            +'<button id="btn-sync'+i+'" type="button" class="btn btn-sync btn-sm detail" value="0"  >'
                                                +'<p id="sync'+i+'" class="fa  fa-rotate-right" style="margin:0 0 0px;"></p>'
                                                +'<p id="de-sync'+i+'" class="fa  fa-refresh" style="margin:0 0 0px;display:none;" ></p>'
                                            +'</button>'
                                        +'</td>'
                                        +'<td>'
                                        +'    <div class="input-group custom-search-form">'
                                        +'        <input class="form-control heading" id="kode_pt'+i+'"  name="kode_pt_dt[]" style="background-color:white !important;width:100px" '
                                        +'            value="'+row.kode_pt+'" >'
                                        +'        <span class="input-group-btn">'
                                        +'            <button id="btn-site-dt" class="btn btn-default" type="button" >'
                                        +'                <i class="fa fa-chevron-down"></i>'
                                        +'            </button>'
                                        +'        </span>'
                                        +'    </div>'
                                        +'</td>  '  

                                        +'<td> '                                                                              
                                            +'<div class="input-group custom-search-form">'
                                                +'<input readonly id="input-kodedl'+i+'"  name="kodedl[]"   class="form-control detail notempty" style="cursor:pointer !important;width:50px;"   value="'+row.kode_kelompok+'"> '                      
                                                +'<input type="hidden" id="hid-kodedl'+i+'"  name="hid_kodedl[]"  class="form-control" style="width:150px;" value="'+row.kode_kelompok+'">'
                                                +'<span  class="input-group-btn">'
                                                    +'<button disabled id="btn-kodedl'+i+'" class="btn btn-default detail" type="button" >'
                                                        +'<i class="fa fa-chevron-down"></i>'
                                                    +'</button>'
                                                +'</span>'
                                            +'</div>    '
                                        +'</td>'
                                        +'<td>'
                                            +'<div class="input-group custom-search-form">'
                                                +'<input readonly id="input-item-perjadin'+i+'"  name="item_perjadin[]"  class="form-control detail  notempty" style="width:200px;"  value="'+row.item+'">'
                                                +'<input type="hidden" id="hid-item-perjadin'+i+'"  name="hid_item_perjadin[]"  class="form-control" style="width:150px;" value="'+row.item+'">'
                                                +'<span class="input-group-btn">'
                                                    +'<button disabled id="btn-item-perjadin" class="btn btn-default detail" type="button" >'
                                                        +'<i class="fa fa-chevron-down"></i>'
                                                    +'</button>'
                                                +'</span>'
                                            +'</div>'
                                        +'</td>'
                                        +'<td>'
                                           +'<input readonly id="input-qtyplan'+i+'"  name="qty_plan[]"  class="form-control detail" style="width:75px;"  value="'+row.qty_plan+'">'
                                        +'</td>'
                                        +'<td>'
                                           +'<input id="input-qtyreal'+i+'"  name="qty_real[]"  class="form-control detail" style="width:75px;"   value="0">'
                                        +'</td>'
                                        +'<td>'
                                           +'<div class="input-group custom-search-form">'
                                                +'<input readonly id="input-satuan'+i+'"  name="satuan[]"  class="centering form-control detail  notempty" style="width:75px;"  value="'+row.satuan+'">'                    
                                                +'<span class="input-group-btn">'
                                                    +'<button disabled id="btn-satuan'+i+'" class="btn btn-default detail" type="button" >'
                                                        +'<i class="fa fa-chevron-down"></i>'
                                                    +'</button>'
                                                +'</span>'
                                            +'</div>'
                                        +'</td>'
                                        +'<td>'
                                           +'<input readonly id="input-hargaplan'+i+'"  name="harga_plan[]"  class="form-control detail currency" style="text-align:right;width:100px;"  value="'+row.harga_plan+'">'
                                        +'</td>'
                                        +'<td>'
                                           +'<input id="input-hargareal'+i+'"  name="harga_real[]"  class="form-control detail currency" style="text-align:right;width:100px;"   value="0">'
                                       +' </td>'
                                        +'<td>'
                                           +'<input id="input-totalplan'+i+'"  name="total_plan[]"  readonly="readonly" class="form-control detail currency total'+i+'" style="text-align:right;width:100px;" value="'+row.jumlah_plan+'">'
                                           +'<input type="hidden" id="hid-input-totalplan'+i+'"  name="hid_total_plan[]"  readonly="readonly" class="form-control detail " style="width:100px;"  value="'+row.jumlah_plan+'">'
                                        +'</td>'
                                        +'<td>'
                                           +'<input id="input-totalreal'+i+'"  name="total_real[]"  readonly="readonly" class="form-control detail currency total2'+i+'" style="text-align:right;width:100px;"   value="0">'
                                           +'<input type="hidden" id="hid-input-totalreal'+i+'"  name="hid_total_real[]"  readonly="readonly" class="form-control detail  " style="width:100px;"   value="0">'
                                        +'</td>'
                                        +'<td>'
                                        +'   <input id="check-hc'+i+'" disabled type="checkbox"  class="detail"  '+checked_hc+'/>'
                                        +'    <input id="chck_hc'+i+'" name="hc[]" value="'+row.mflag_hr+'" style="display:none;"/>'
                                        +'</td> '
          
                                    +'</tr>');
                });  
                loadDelimiter();

                len = $('#fixed-table tr:last').attr('id');           
                if (typeof len == 'undefined' ){
                    len = -1;
                }
                $("input[id^='input-qty']").focusout();
                var jum = parseInt(len)+1;
                $('#jml').html('Jumlah Baris :'+jum);
                $('body').scrollTop(99999999);
            }
          $(".backdrop2").css("display","none");
          $(".modals2").css("display","none");            
            
        }
    }); 

}
})

 function load_gol_dl(index){
        var npknya = $('#input-npk-id').val();
        var kode_kel = $('#input-kodedl'+index).val();
        var url = $('#urlListHarga').val();
        var param = 'npknya='+ npknya+'&kode_kel='+ kode_kel; 
       
     $.ajax({ // ajax call starts
            type : 'POST',
            url: url, // JQuery loads serverside.php
            dataType: 'json', // Choosing a JSON datatype
            data: param,
            success: function(out) // Variable data contains the data we get from serverside
            {   var n = out.data.length;
              // debugger;
                         if (n != 0) {
                                var gol = out.data[0].golongan;
                               if(gol !== "undefined")
                                    {    

                                        var harganya  = out.data[0].harga;
                                        $("#input-hargaplan"+index).autoNumeric('set', harganya);
                                        $("#input-qtyplan"+index).trigger('focusout');
                                       // $('#input-hargaplan'+index).val(harganya);
                                    }
                            else {
                                         $("#input-hargaplan"+index).val('0')
                                         $("#input-qtyplan"+index).trigger('focusout');  
                            }
                    }else
                        {
 
                            //jAlert('Golongan Belum di SETUP, silahkan hubungi HRD...','Warning');
                              $("#input-hargaplan"+index).val('0')
                              $("#input-qtyplan"+index).trigger('focusout');  
                            return false;   
                        }
                           
            }
        });   
    }



