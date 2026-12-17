$(document).ready(function() {
   // Judul kelompok PT tidak boleh dipilih: hentikan klik sebelum sampai ke handler halaman
   $('#global-sel-id').on('click', 'tr.pt-header', function(e) {
      e.stopPropagation();
   });

  $(document).on('click',".btn-modal" ,function() {

      showAllrow("global-sel-id");
      var url = $(this).attr('url');
      var attr_target = $(this).attr('attr-target');
      var attr_option = $(this).attr('attr-option');
      var label = $(this).attr('label');
      var attr_param = $(this).attr('attr-param');
      var data = $($(this).attr("attr-required")).serialize();
      var attr_empty = $(this).attr("attr-empty");
      var open = $(this).attr("open");
      

      var coloumn = $(this).attr('attr-coloumn');
      coloumn = coloumn ? coloumn.split(' ').slice(-1)[0] : '';
      coloumn = coloumn.split('#');

      if (typeof component_validation !== 'undefined' && $.isFunction(component_validation)) {
         var result = component_validation(coloumn);
         if (result == false) {
            return false;
         };
      }
      
      if (typeof data === 'undefined') {
         data = "";
      }

      if (typeof attr_param !== 'undefined' && attr_param != "") {
         data = data+'&'+attr_param;
      }

      if (typeof open !== 'undefined' && open != "") {
         data = data+'&open=true';
      }

      var table = $(this).attr('attr-table');
      table = table ? table.split(' ').slice(-1)[0] : '';
      table = table.split('#');


      var hidden = $(this).attr('attr-hidden');
      hidden = hidden ? hidden.split(' ').slice(-1)[0] : '';
      hidden = hidden.split('#'); 

      $.ajax({ // ajax call starts
         type : 'POST',
         url: url, // JQuery loads serverside.php
         dataType: 'json', // Choosing a JSON datatype
         data: data,
         success: function(data) // Variable data contains the data we get from serverside
         {   
       
             var dor =  new Array;
             var n = data.data.length;

             if (n != 0) {
                $('#global-modal-label').text(label);
                $('#global-sel-id').html('');
                $('#global-sel-id').append('<tbody>');
               
                if (typeof attr_empty !== 'undefined' && attr_param != "") {
                  var html = "<tr>";
                  for (var i = 0; i < table.length; i++) {
                    html += "<td>&nbsp;</td>";
                  }
                  html += "</tr>";
                }else{
                  var html = "";
                }
                
                 $.each(data.data, function(i,row){


                    //debugger;
                 
                     if (row.is_header) {
                         // induk PT yang hanya jadi judul kelompok (lihat fetch_site_popup)
                         html += '<tr class="pt-header" style="background-color:#dff0d8; cursor:not-allowed;">';
                     }else if (typeof attr_option === 'undefined') {
                         html += '<tr>';
                     }else if(attr_option == '1'){
                         if ($.trim(row.option_level) == 0 || $.trim(row.option_level) == 1 || $.trim(row.option_level) == 2){
                             html += '<tr style="background-color:#dff0d8; cursor:not-allowed;">';
                         }else{
                             html += '<tr>';
                         }
                     }else if(attr_option == '2'){
                         if ($.trim(row.option_level) == 0 || $.trim(row.option_level) == 1 || $.trim(row.option_level) == 2 || $.trim(row.option_level) == 3 || $.trim(row.option_level) == 4){
                             html += '<tr style="background-color:#dff0d8; cursor:not-allowed;">';
                         }else{
                             html += '<tr>';
                         }
                      }else if(attr_option == '3'){
                         html += '<tr>';
                     }

            
                     $.each(row, function(col,val){ 
                         
                         if(jQuery.inArray(col, table) !== -1){
                             if (typeof attr_option === 'undefined') {
                                 if(jQuery.inArray(col, hidden) !== -1){
                                     html += "<td style='display:none;'>"+$.trim(val)+"</td>";
                                 }else{
                                     html += "<td>"+$.trim(val)+"</td>";  
                                 }
                                 
                             }else if(attr_option == '1'){
                                 //debugger;

                                 if(jQuery.inArray(col, hidden) !== -1){
                                     html += "<td style='display:none;'>"+$.trim(val)+"</td>";
                                 }else{

                                     if (col == 'nama_pt') {
                                         if (row.option_level == 0) {
                                             html += "<td>"+$.trim(val)+"</td>";
                                         };
                                         
                                         if(row.option_level == 1){
                                             html += "<td style='padding-left:45px;'>"+$.trim(val)+"</td>";
                                         }

                                         if(row.option_level == 2){
                                             html += "<td style='padding-left:65px;'>"+$.trim(val)+"</td>";
                                         }

                                         if(row.option_level == 3){
                                             html += "<td style='padding-left:85px;'>"+$.trim(val)+"</td>";
                                         }  
                                     }else{
                                         html += "<td>"+$.trim(val)+"</td>";
                                     }
                                     
                                 }

                             }else if(attr_option == '2'){
                                 //debugger;

                                 if(jQuery.inArray(col, hidden) !== -1){
                                     html += "<td style='display:none;'>"+$.trim(val)+"</td>";
                                 }else{
                                  
                                    if (col == 'nama_activity' || col == 'nama_perkiraan') {
                                       if(row.option_level == 0 || row.option_level == 1 || row.option_level == 2){
                                          html += "<td>"+$.trim(val)+"</td>";
                                       }

                                       if(row.option_level == 3){
                                           html += "<td style='padding-left:45px;'>"+$.trim(val)+"</td>";
                                       }

                                       if(row.option_level == 4){
                                           html += "<td style='padding-left:65px;'>"+$.trim(val)+"</td>";
                                       }

                                       if(row.option_level == 5){
                                           html += "<td style='padding-left:85px;'>"+$.trim(val)+"</td>";
                                       }  
                                   }else{
                                       html += "<td>"+$.trim(val)+"</td>";
                                   }
                                     
                                 }
                                 //blok
                             }else if(attr_option == '3'){

                                if(col=='tm'){
                                  if(val === null || $.trim(val) === ''){
                                      isi = '-';
                                  }else if($.trim(val) == '-2'){
                                      isi = 'TBM 1';
                                  }else if($.trim(val) == '-1'){
                                      isi = 'TBM 2';
                                  }else if($.trim(val) == '0'){
                                      isi = 'TBM 3';
                                  }else{
                                    isi="TM "+val;
                                  }
                                }else{
                                  isi=val;
                                }
                                  
                                if(jQuery.inArray(col, hidden) !== -1){
                                     html += "<td style='display:none;'>"+$.trim(isi)+"</td>";
                                 }else{                                    
                                     html += "<td>"+$.trim(isi)+"</td>";  
                                 }
                             }
                             
                         };

                     });   

                     html += '</tr>';
                      
                 });
                 $('#global-sel-id').attr('modal',attr_target);
                 $('#global-sel-id').append(html);
                 $('#global-sel-id').append('</tbody>');
                 $('#global-modal').modal('show');
             }else{
                 jAlert(label+' KOSONG!','Warning');
             }
         },
         error: function(XMLHttpRequest, textStatus, errorThrown) {
             jAlert("Error "+errorThrown,'WARNING');
             $(".backdrop").css("display","none");
             $(".modals").css("display","none");
         } 
      });
   });
    
   $(document).on('click',"button[id^='btn-bulan']" ,function() {

      $('#global-modal-label').text('Bulan');
      $('#global-sel-id').html('');
      $('#global-sel-id').append('<tbody>');
      $('#global-sel-id').append('<tr><td>01</td><td>Januari</td></tr>');
      $('#global-sel-id').append('<tr><td>02</td><td>Februari</td></tr>');
      $('#global-sel-id').append('<tr><td>03</td><td>Maret</td></tr>');
      $('#global-sel-id').append('<tr><td>04</td><td>April</td></tr>');
      $('#global-sel-id').append('<tr><td>05</td><td>Mei</td></tr>');
      $('#global-sel-id').append('<tr><td>06</td><td>Juni</td></tr>');
      $('#global-sel-id').append('<tr><td>07</td><td>Juli</td></tr>');
      $('#global-sel-id').append('<tr><td>08</td><td>Agustus</td></tr>');
      $('#global-sel-id').append('<tr><td>09</td><td>September</td></tr>');
      $('#global-sel-id').append('<tr><td>10</td><td>Oktober</td></tr>');
      $('#global-sel-id').append('<tr><td>11</td><td>November</td></tr>');
      $('#global-sel-id').append('<tr><td>12</td><td>Desember</td></tr>');
      $('#global-sel-id').attr('modal','bulan_list');
      $('#global-sel-id').append('</tbody>');
      $('#global-modal').modal('show');           
   });

   $(document).on('click',"button[id^='btn-tahun']" ,function() {
      $('#global-modal-label').text('Tahun');
      $('#global-sel-id').html('');
      $('#global-sel-id').append('<tbody>');
         var tahun = 2010; 
         for (var i = 1; i <= 100; i++) {  
            $('#global-sel-id').append('<tr><td>'+tahun+'</td></tr>');
            tahun++;
      };

      $('#global-sel-id').attr('modal','tahun_list');
      $('#global-sel-id').append('</tbody>');
      $('#global-modal').modal('show');       
   });

   $("#btn-tipe").click(function() {
      $('#global-modal-label').text('Jenis Barang');
      $('#global-sel-id').html('');
      $('#global-sel-id').append('<tbody>');
      var bagian = ['INVENTORY','ASSET'];
      for (var i = 1; i <= 2; i++) {
         $('#global-sel-id').append('<tr><td>'+i+'</td><td>'+bagian[i-1]+'</td></tr>');
      };
      $('#global-sel-id').append('</tbody>');
      $('#global-modal').modal('show');
      $('#global-sel-id').attr('modal','jenis_barang');
   });

   $("#btn-organisasi").click(function() {
      $('#global-modal-label').text('Jenis Organisasi');
      $('#global-sel-id').html('');
      $('#global-sel-id').append('<tbody>');
      var bagian = ['DIREKTORAT','DIVISI','DEPARTEMEN','BAGIAN','GOLONGAN','JABATAN'];
      for (var i = 1; i <= 6; i++) {
         $('#global-sel-id').append('<tr><td>'+i+'</td><td>'+bagian[i-1]+'</td></tr>');
      };
      $('#global-sel-id').append('</tbody>');
      $('#global-modal').modal('show');
      $('#global-sel-id').attr('modal','list_organisasi');
   });


   // $(document).on('click',"button[id^='btn-bagian']", function() {
   //      var attr_option = $(this).attr('attr-option');
   //      var bagian = ['TANAMAN','TEKNIK','UMUM','PABRIK','CSR'];
   //      var index = $(this).attr('id').replace('btn-bagian','');

   //      if (typeof attr_option !== 'undefined') {
   //          bagian = ['TANAMAN','TEKNIK','UMUM','PABRIK','CSR','SEMUA'];
   //      };

   //      $('#global-modal-label').text('BAGIAN LIST');
   //      $('#global-sel-id').html('');
   //      $('#global-sel-id').append('<tbody>');
        
   //      for (var i = 1; i <= bagian.length; i++) {
   //        $('#global-sel-id').append('<tr><td>'+i+'</td><td>'+bagian[i-1]+'</td></tr>');
   //      };
   //      $('#global-sel-id').append('</tbody>');
   //      $('#global-sel-id').attr('modal','bagian_list'+index);
   //      $('#global-modal').modal('show');
   //  });

  $(document).on('click',"button[id^='btn-transaksi']", function() {
      var transaksi = ['MUTASI','KELUAR','PROMOSI','PENGANGKATAN','DEMOSI','MUTASI & PROMOSI','MUTASI & PENGANGKATAN','MUTASI & DEMOSI','PENSIUN','ROTASI','ACTING'];
      $('#global-modal-label').text('JENIS TRANSAKSI LIST');
      $('#global-sel-id').html('');
      $('#global-sel-id').append('<tbody>');
      
      for (var i = 1; i <= transaksi.length; i++) {
        $('#global-sel-id').append('<tr><td>'+i+'</td><td>'+transaksi[i-1]+'</td></tr>');
      };
      $('#global-sel-id').append('</tbody>');
      $('#global-sel-id').attr('modal','list_transaksi');
      $('#global-modal').modal('show');
  });

  $(document).on('click',"button[id^='btn-status']" ,function() {
    var jenis = ['KONTRAK','TETAP','KHL','KHT'];

    $('#global-modal-label').text('STATUS LIST');
    $('#global-sel-id').html('');
    $('#global-sel-id').append('<tbody>');
    
    for (var i = 1; i <= 4; i++) {
        $('#global-sel-id').append('<tr><td>'+i+'</td><td>'+jenis[i-1]+'</td></tr>');
    };
    $('#global-sel-id').append('</tbody>');
    $('#global-sel-id').attr('modal','list_status');
    $('#global-modal').modal('show');
  });

  $(document).on('click',"button[id^='btn-tempat']" ,function() {
    var jenis = ['HO','SITE'];

    $('#global-modal-label').text('TEMPAT LIST');
    $('#global-sel-id').html('');
    $('#global-sel-id').append('<tbody>');
    
    for (var i = 1; i <= 2; i++) {
        $('#global-sel-id').append('<tr><td>'+i+'</td><td>'+jenis[i-1]+'</td></tr>');
    };
    $('#global-sel-id').append('</tbody>');
    $('#global-sel-id').attr('modal','list_tempat');
    $('#global-modal').modal('show');
  });

  
  


});