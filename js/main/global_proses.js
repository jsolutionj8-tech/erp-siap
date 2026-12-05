$(document).ready(function() {
   $("#btn-add-row").click(function() {
      add_row();
   });

   $("#btn-save").click(function(event) {
      $('#method').val('insert:all');

      var coloumn = $(this).attr('attr-coloumn');
      coloumn = coloumn ? coloumn.split(' ').slice(-1)[0] : '';
      coloumn = coloumn.split('#');

      if (typeof component_validation !== 'undefined' && $.isFunction(component_validation)) {
         var result = component_validation(coloumn);
         if (result == false) {
            return false;
         };
      }

      var component = new Array();
      $(".form-submit :input").each(function(i,val){
         if ($(this).attr('disabled') == 'disabled') {
            component.push($(this).attr('id'));  
         };
      });
        
      $(".form-submit :input").removeAttr('disabled');
      if ($(this).attr('is-media') !== "undefined" && $(this).attr('is-media') == '1') { 
         var data_submit = $('.form-submit')[0];
         form_data = new FormData(data_submit);
         var cache = false;
         var contentType = false;
         var processData = false;
      } else {
         form_data = $('.form-submit').serialize();
         var cache = true;
         var contentType = "application/x-www-form-urlencoded; charset=UTF-8";
         var processData = true;
      }

      event.preventDefault();
      $(".backdrop").css("display","block");
      $(".modals").css("display","block");
      $.ajax({ // ajax call starts
         type : 'POST',
         url: $('.form-submit').attr('action'), // JQuery loads serverside.php
         dataType: 'json', // Choosing a JSON datatype
         data: form_data,
         cache: cache,
         contentType: contentType,
         processData: processData,
         success: function(data) // Variable data contains the data we get from serverside
         {   

            if(data.output == 'true'){
               if (typeof complete_transaction !== 'undefined' && $.isFunction(complete_transaction)) {
                  complete_transaction();
               }
                jAlert('Data berhasil diproses','Warning');
            }else{
               if(data.output.indexOf('used') >= 0){
                  jAlert('Kode '+ data.output.replace('used','') +' sudah digunakan','Warning');
               }else if(data.output == 'not-elegible'){
                  jAlert('Belum bisa mengajukan benefit!','Warning');
               }else if(data.output == 'date-elegible'){
                  jAlert('Belum bisa mengajukan benefit ditanggal sekarang!','Warning');
               }else if(data.output == 'golongan') {
                  jAlert('Golongan karyawan belum memiliki fasilitas pengobatan','Warning');
               }else if(data.output == 'masakerja') {
                  jAlert('Masa Kerja karyawan belum mencukupi','Warning');
               }else if(data.output== 'lasttrans') {
                  jAlert('Nilai sudah melebihi plafond','Warning');
               }else if(data.output == 'limited_opname') {
                  jAlert('Transaksi tidak bisa dilakukan karena sudah ada proses Stock Opname, Gunakan tanggal setelah periode ','Warning');
               }else if(data.output == 'not_post') {
                        jAlert('Data pada pada tanggal sebelumnya belum diposting, posting transaksi pada tanggal sebelumnya terlebih dahulu!','Alert');
               }else if(data.output == 'approved'){
                    jAlert("Data sudah diapprove, tidak bisa batal simpan","warning");
                }else if(data.output == 'empty_activity') {
                  if (typeof data.no_trans == 'undefined'){
                     jAlert('Kede Activity belum dimasukkan !','Alert');
                  }else{
                     jAlert('Kode activity pada transaksi =  '+data.no_trans+' belum dimasukkan !','Alert');                
                  }
                  
                  $(".backdrop").css("display","none");
                  $(".modals").css("display","none");
               }else if(data.output == 'empty_auto_jurnal') {
                  if (typeof data.no_trans == 'undefined'){
                     jAlert('Jurnal Otomatis Belum Disetting !','Alert');
                  }else{
                     jAlert('Jurnal Otomatis dengan kode transaksi='+data.no_trans+' belum disetting !','Alert');                 
                  }
                  
                  $(".backdrop").css("display","none");
                  $(".modals").css("display","none");
               }else if(data.output == 'empty_barcode_mutasi') {
                      jAlert("Barcode mutasi harus diisi apabila mutasi antar PT!!!",'Warning');
               }else{
                  jAlert("Error! "+data.output,"WARNING");
               }

               $.each(component, function( key, value ) {
                  $('#'+value).attr('disabled','disabled');
               });
            }
            $(".backdrop").css("display","none");
            $(".modals").css("display","none");
         },error: function(XMLHttpRequest, textStatus, errorThrown) {
            $.each(component, function( key, value ) {
               $('#'+value).attr('disabled','disabled');
            });
            jAlert("Error "+errorThrown,'WARNING');
            $(".backdrop").css("display","none");
            $(".modals").css("display","none");
         }   
      });
      return false;
   });

   $("#btn-batal").click(function() {
       var method= 'update';
            $('#method').val('update'); 
            var coloumn = $(this).attr('attr-coloumn');
            coloumn = coloumn ? coloumn.split(' ').slice(-1)[0] : '';
            coloumn = coloumn.split('#');

            if (typeof component_validation !== 'undefined' && $.isFunction(component_validation)) {
               var result = component_validation(coloumn);
               if (result == false) {
                  return false;
               };
            }

            var component = new Array();
            $(".form-submit :input").each(function(i,val){
               if ($(this).attr('disabled') == 'disabled') {
                  component.push($(this).attr('id'));  
               };
            });

            if (typeof checkbox_validation !== 'undefined' && $.isFunction(checkbox_validation)) {
               var result = checkbox_validation(method);
               if (result == false) {
                  return false;
               };
            }
           
            var param = $('#top-modul :input').serialize()+'&'
                    +$($(this).attr('attr-data')).serialize()+'&'
                    +$('input[id^="chk-box"]:checked').closest('tr').find('input').serialize();

      jConfirm('Apakah anda yakin akan melakukan batal simpan?', 'Confirmation Dialog', function(r) {        
         if(r){

            $.ajax({ // ajax call starts
               type : 'POST',
               url: $('.form-submit').attr('action'), // JQuery loads serverside.php
               dataType: 'json', // Choosing a JSON datatype
               data: param,
               success: function(data) // Variable data contains the data we get from serverside
               {   
                  if(data.output == 'true'){
                     if (typeof reset_transaction !== 'undefined' && $.isFunction(reset_transaction)) {

                        $.each(component, function( key, value ) {
                           
                           $('#'+value).attr('disabled','disabled');
                        });
                        reset_transaction();
                     }
                  }else if(data.output == 'approved'){
                      $.each(component, function( key, value ) {
                        $('#'+value).attr('disabled','disabled');
                     });
                     jAlert("Data sudah diapprove, tidak bisa batal simpan","warning");
                  }else if(data.output == 'not_post') {
                     jAlert('Data pada pada tanggal sebelumnya belum diposting, posting transaksi pada tanggal sebelumnya terlebih dahulu!','Alert');
                  }else{
                     $.each(component, function( key, value ) {

                        $('#'+value).attr('disabled','disabled');
                     });
                     jAlert("Error! "+data.output,"WARNING");
                  }
               },error: function(XMLHttpRequest, textStatus, errorThrown) {
                  $.each(component, function( key, value ) {
                     $('#'+value).attr('disabled','disabled');
                  });
                  jAlert("Error! "+errorThrown,'WARNING');
                  $(".backdrop").css("display","none");
                  $(".modals").css("display","none");
               } 
            });
         } else {
            return false;
         }
      });
   });

   $("#btn-hapus").click(function() {
      var method = 'hapus';
      $('#method').val('hapus');

      var coloumn = $(this).attr('attr-coloumn');
      coloumn = coloumn ? coloumn.split(' ').slice(-1)[0] : '';
      coloumn = coloumn.split('#');

      if (typeof component_validation !== 'undefined' && $.isFunction(component_validation)) {
         var result = component_validation(coloumn);
         if (result == false) {
            return false;
         };
      }

      var blockKey = $('#blok-key').css('display');
      if (typeof blockKey !== 'undefined' && blockKey !== 'none') {
         jAlert('Batal simpan terlebih dahulu','WARNING');
         return false;
      }

      var component = new Array();
      $(".form-submit :input").each(function(i,val){
         if ($(this).attr('disabled') == 'disabled') {
            component.push($(this).attr('id'));  
         };
      });

      if (typeof checkbox_validation !== 'undefined' && $.isFunction(checkbox_validation)) {
         var result = checkbox_validation(method);
         if (result == false) {
            return false;
         };
      }

      var param = $('#top-modul :input').serialize()+'&'
                 +$($(this).attr('attr-data')).serialize()+'&'
                 +$('input[id^="chk-box"]:checked').closest('tr').find('input').serialize();

       jConfirm('Apakah anda yakin akan menghapus data ini?', 'Confirmation Dialog', function(r) {
         if(r){
               $.ajax({ // ajax call starts
               type : 'POST',
               url: $('.form-submit').attr('action'), // JQuery loads serverside.php
               dataType: 'json', // Choosing a JSON datatype
               data: param,
               success: function(data) // Variable data contains the data we get from serverside
               {   
                  if(data.output == 'true'){
                     if (typeof remove_row !== 'undefined' && $.isFunction(remove_row)) {
                        $.each(component, function( key, value ) {
                           $('#'+value).attr('disabled','disabled');
                        });
                        remove_row();
                     }
                  }else if (data.output == 'is_trans') {
                     var val = data.val;
                     $.each(component, function( key, value ) {
                        $('#'+value).attr('disabled','disabled');
                     });
                     jAlert('Master '+val+' sudah dipakai di transaksi','Warning');
                  }else{
                     $.each(component, function( key, value ) {
                        $('#'+value).attr('disabled','disabled');
                     });
                     jAlert("Error! "+data.output,"WARNING");
                  }
               },error: function(XMLHttpRequest, textStatus, errorThrown) {
                  $.each(component, function( key, value ) {
                     $('#'+value).attr('disabled','disabled');
                  });
                  jAlert("Error! "+errorThrown,'WARNING');
                  $(".backdrop").css("display","none");
                  $(".modals").css("display","none");
               } 
            });
         }
      });
   });

   $("#btn-delete").click(function() {
      $('#method').val('delete');
      var url_delete = $(this).attr('url');
      var blockKey = $('#blok-key').css('display');
      var attr_not = $(this).attr('not');
      if (typeof blockKey !== 'undefined' && blockKey !== 'none' && typeof attr_not === 'undefined') {
         jAlert('Batal simpan terlebih dahulu','WARNING');
         return false;
      }

      var sat = $('#table-body tr').find('.primary-key').val();
      var len = $('#table-body tr').length;
      
      if (len > 1 && (sat != "" || sat != "-")) {
         jAlert('Hapus detail terlebih dahulu', 'Warning');
         return false;
      }

      $(".form-submit :input").removeAttr('disabled');
      var component = new Array();
      $(".form-submit :input").each(function(i,val){
         if ($(this).attr('disabled') == 'disabled') {
            component.push($(this).attr('id'));  
         };
      });

      $(".form-submit :input").removeAttr('disabled');

      var param = $('#top-modul :input').serialize()+'&'
                 +$($(this).attr('attr-data')).serialize();

      jConfirm('Apakah anda yakin akan menghapus semua data ini?', 'Confirmation Dialog', function(r) {
         if(r){
            $.ajax({ // ajax call starts
               type : 'POST',
               url: $('.form-submit').attr('action'), // JQuery loads serverside.php
               dataType: 'json', // Choosing a JSON datatype
               data: param,
               success: function(data) // Variable data contains the data we get from serverside
               {   
                  if(data.output == 'true'){
                     window.open(url_delete,"_self");
                  }else{
                     $.each(component, function( key, value ) {
                        $('#'+value).attr('disabled','disabled');
                     });
                     jAlert("Error! "+data.output,"WARNING");
                  }
               },error: function(XMLHttpRequest, textStatus, errorThrown) {
                  $.each(component, function( key, value ) {
                     $('#'+value).attr('disabled','disabled');
                  });
                  jAlert("Error! "+errorThrown,'WARNING');
                  $(".backdrop").css("display","none");
                  $(".modals").css("display","none");
               } 
            }); 
         }
      });
   });

   $(document).on('click',"button[id^='btn-sync']" ,function() {
      $('#method').val('insert:row');

      var coloumn = $(this).attr('attr-coloumn');
      var isDouble = $(this).attr('is-double');
      var isLock = $(this).attr('is-lock');
      var id = $(this).attr('id');
      var exParam = "";
      coloumn = coloumn ? coloumn.split(' ').slice(-1)[0] : '';
      coloumn = coloumn.split('#');

      if (typeof component_validation !== 'undefined' && $.isFunction(component_validation)) {
         var result = component_validation(coloumn);
         if (result == false) {
            return false;
         };
      }

      var component = new Array();
      $(".form-submit :input").each(function(i,val){
         if ($(this).attr('disabled') == 'disabled') {
            component.push($(this).attr('id'));  
         };
      });

      $(".form-submit :input").removeAttr('disabled'); 
      if (typeof isDouble !== 'undefined') {
         exParam = '&'+$('#'+id).closest('tr').next().find('input').serialize();
      }

      var param = $('#top-modul :input').serialize()+'&'
                 +$($('#'+id).attr('attr-data')).serialize()+'&'
                 +$('#'+id).closest('tr').find('input,textarea,select,file').serialize()
                 +exParam+"&sync="+$(this).closest('tr').attr('index')+"&"+$('.lower-container :input').serialize();

      $.ajax({ // ajax call starts
         type : 'POST',
         url: $('.form-submit').attr('action'), // JQuery loads serverside.php
         dataType: 'json', // Choosing a JSON datatype
         data: param,
         success: function(data) // Variable data contains the data we get from serverside
         {   
            if(data.output == 'true'){
               $.each(component, function( key, value ) {
                  $('#'+value).attr('disabled','disabled');
               });

               if (typeof isLock !== 'undefined') {
                  if (typeof isDouble !== 'undefined') {
                     update_lock('#'+id,'2');
                     next_lock('#'+id,'2');
                  }else{
                     update_lock('#'+id,'2');
                  }
               }else{
                  update_notlock('#'+id,'2');
               }

               if (typeof replicate_hidden !== 'undefined' && $.isFunction(replicate_hidden)) {
                  replicate_hidden('#'+id);
               }
            }else if(data.output == 'used'){
               jAlert('Kode sudah digunakan','Warning');
            }else if(data.output == 'empty_activity') {
                  if (typeof data.no_trans == 'undefined'){
                     jAlert('Kede Activity belum dimasukkan !','Alert');
                  }else{
                     jAlert('Kode activity pada transaksi =  '+data.no_trans+' belum dimasukkan !','Alert');                
                  }
                  
                  $(".backdrop").css("display","none");
                  $(".modals").css("display","none");
               }else{
               $.each(component, function( key, value ) {
                  $('#'+value).attr('disabled','disabled');
               });
               jAlert("Error! "+data.output,"WARNING");
            }
         },error: function(XMLHttpRequest, textStatus, errorThrown) {
            $.each(component, function( key, value ) {
               $('#'+value).attr('disabled','disabled');
            });
            jAlert("Error! "+errorThrown,'WARNING');
            $(".backdrop").css("display","none");
         } 
      });
   });

   $('button[id^="btn-print"]').click(function(event) {
      var url = $(this).attr('attr-url');
      var coloumn = $(this).attr('attr-coloumn');
      var blockKey = $('#blok-key').css('display');

      if (typeof blockKey !== 'undefined') {
         if (blockKey == 'none') {
            jAlert('Simpan terlebih dahulu','WARNING');
            return false; 
         }
      }

      //if (coloumn.length > 0) {
         coloumn = coloumn ? coloumn.split(' ').slice(-1)[0] : '';
         coloumn = coloumn.split('#');

         if (typeof component_validation !== 'undefined' && $.isFunction(component_validation)) {
            var result = component_validation(coloumn);
            if (result == false) {
               return false;
            };
         }

         var form = $('<form class="report-form" action="' + url + '" method="post" target="_blank"></form>');
         $('body').append(form);
         $('<input name="modul" type="text" value="'+$(this).attr('modul')+'" />').appendTo('.report-form');
         for (var i = 0; i < coloumn.length; i++) {
            var is_option = coloumn[i].search("option");
            if (is_option < 0){
                var isi = $("#"+coloumn[i]).val();    
            }else{
                var isi = $('input[id^="'+coloumn[i]+'"]:checked').val();
            }  
    
            $('<input name="'+coloumn[i]+'" type="text" value="'+isi+'" />').appendTo('.report-form');
         };
         form.submit();
         $('body .report-form').remove(); 
      //}

   });

   $("#btn-posting").click(function(event) {
      $('#method').val('posting');

      var coloumn = $(this).attr('attr-coloumn');
      coloumn = coloumn ? coloumn.split(' ').slice(-1)[0] : '';
      coloumn = coloumn.split('#');

      if (typeof component_validation !== 'undefined' && $.isFunction(component_validation)) {
         var result = component_validation(coloumn);
         if (result == false) {
            return false;
         };
      }

      var component = new Array();
      $(".form-submit :input").each(function(i,val){
         if ($(this).attr('disabled') == 'disabled') {
            component.push($(this).attr('id'));  
         };
      });
        
      $(".form-submit :input").removeAttr('disabled');
      var redirect =$(this).attr('redirect');
      event.preventDefault();

      jConfirm('Apakah anda yakin memposting data ini?', 'Confirmation Dialog', function(r) {
         if(r){
               
               $.ajax({ // ajax call starts
                  type : 'POST',
                  url: $('.form-submit').attr('action'), // JQuery loads serverside.php
                  dataType: 'json', // Choosing a JSON datatype
                  data: $('.form-submit').serialize(),
                  success: function(data) // Variable data contains the data we get from serverside
                  {   

                     if(data.output == 'posted'){
                        if (typeof complete_transaction !== 'undefined' && $.isFunction(complete_transaction)) {
                           complete_transaction();
                        }

                        jAlert('Data berhasil diposting','Warning');
                        
                        window.open(redirect,"_self");
                     }else{
                        if(data.output == 'not_approved'){
                           jAlert('Transaksi belum disetujui !!!','Warning');
                        }else{
                           jAlert("Error! "+data.output,"WARNING");
                        }

                        $.each(component, function( key, value ) {
                           $('#'+value).attr('disabled','disabled');
                        });
                     }
                     $(".backdrop").css("display","none");
                     $(".modals").css("display","none");
                  },error: function(XMLHttpRequest, textStatus, errorThrown) {
                     $.each(component, function( key, value ) {
                        $('#'+value).attr('disabled','disabled');
                     });
                     jAlert("Error "+errorThrown,'WARNING');
                     $(".backdrop").css("display","none");
                     $(".modals").css("display","none");
                  }   
               });
         }
         $.each(component, function( key, value ) {
            $('#'+value).attr('disabled','disabled');
         });
      });
      return false;
   });

});