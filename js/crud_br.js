 $(document).ready(function() {
        // simpan seluruh


     $(document).on('click',"button[id^='btn-brsync']" ,function() {

        EnabledDetail();
        enabledHeading();
        var empty = '';
        var tableName = "";
        tableName = "#tbl-input-row2";
        $(tableName).find('input:text').each(function() {
            if ($(this).val().length == 0) {
                empty='ado';
            };
        });

       // if (empty == 'ado') {
           // alert('field ada yg kosong');
            //return false;
        //}else{
        var action = $(this).attr('act');
        if (typeof action == 'undefined' && action !='setup'){
            var action ="";
                   
        }
        $('#last-npk').val('');
        $('#selectedRow').val($(this).closest('tr').index());
        var index = $('#selectedRow').val();
     
        $('.form-submitBr').attr('sync',$(this).attr('id'));
        $('.form-submitBr').trigger('submit',['returnHid','',action]); 
           
           
        
        
    });

     $('#btnBatalSetup-br').click(function(){
        var index="";
        var confirms = confirm('Apakah anda yakin akan melakukan batal simpan?');
        if (confirms) {        
            
            var explode = $(this).attr('name').split('#');
            var param ="";    
                     
            for (var x = 2 ; x <= explode.length; x++) {
                var is_option = explode[x-1].search("option");
                if (is_option < 0){
                    var isi = $("#"+explode[x-1]).val();    
                }else{
                    var isi = $('input[id^="'+explode[x-1]+'"]:checked').val();
                }  
                if (param != "") {
                    param +="&";
                };
                param +='id'+(x-1)+"="+isi;  
            }
            var url =  $("#"+explode[0]).val();

              var idIndex =[];
              $('#fixed-table2 input:checkbox').each(function(){    
                if(this.checked){
                    var i=x-1;
                    var paramDetail="";   
                    index = $(this).closest("tr").index();
                    idIndex.push(index);
                    var countTD = $(this).closest("tr").find('td').length;                    
                    for (var j = 1 ; j <= countTD-1; j++) {

                        var hidField = $(this).closest("tr").children("td:eq("+j+")").find(':nth-child(2)');
                        
                        var value = hidField.val();

                        if ((typeof value != "undefined") && (value != "")){                       
                            var idparam = i; 
                            paramDetail +='&id'+idparam+"="+hidField.val();  
                            i++;
                        }                
                    }; 
         
                    var fixparam = param + paramDetail;
                    $.ajax({ 
                    type:'POST',// ajax call starts
                    url: url, // JQuery loads serverside.php
                    dataType: 'json', // Choosing a JSON datatype
                    data: fixparam,
                    success: function(out) // Variable data contains the data we get from serverside
                    { 
                        var output=out.output;
                        if(output != 'true') {
                           alert('Gagal batal simpan!...');                        
                        }else{                            
                          $('input[type="checkbox"]:checked').closest("tr").find('.detail').removeAttr("disabled");
                          idIndex.forEach(function(index) {
                             is_show_sync(true,'3',index);
                          });
                          
                        }                 
                        paramDetail="";  
                        i=0; 

                    }  
                    });          
                   
                }
            });

            
            return false;
        }else{
            return false;
        }
    });

    //hapus detail
     $('#btn-remove-row-br').click(function(){
        var confirms = confirm('Apakah anda yakin akan menghapus data ini?');
        if (confirms) {        
            
            var url        = $("#urlDeleteBr").val();
            var input      = $(this).attr('name');
            var id_heading = $(this).attr('head');

            var i=0;
              $('#fixed-table2 input:checkbox').each(function(){    
                var param ='';        
                if(this.checked){
                    var index = $(this).closest("tr").index();
                    var clsTotal = $(".total"+index).val();
                    var subtotal=0;
                    if (typeof clsTotal !='undefined'){
                        subtotal = $(".total"+index).val();
                        subtotal = subtotal.replace(/\./g,'');    
                    }                   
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
                        //cek apabila id heading lebih dari satu
                        var count_input = id_heading.indexOf("#");  
                    }
                    
                    if (count_input <= 0 ){
                        param += "&id_heading="+$("#"+id_heading).val();
                    }else{
                        var explode = id_heading.split('#');
                        
                        for (var x = 1 ; x <= explode.length; x++) {
                            var is_option = explode[x-1].search("option");
                            if (is_option < 0){
                                var isi = $("#"+explode[x-1]).val();    
                            }else{
                                var isi = $('input[id^="'+explode[x-1]+'"]:checked').val();
                            }  
                            
                            param +='&id_heading'+x+"="+isi;  
                        }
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
                           alert('Gagal hapus detail!...');                        
                        }else{
                            
                            var rowCount = $('#tbl-input-row2 tr').length;
                  
                            //set total setelah dikurang
                            var jenis = $("#input-jenis"+index).val();
                            var total = $("#total").val();
                            //cek apabila ada total
                            if (typeof total != 'undefined' ){
                                //cek apabila ada biaya kirim
                                if (typeof jenis != 'undefined' && jenis == '99'){
                                    //apabila jenis 99 yang di kurangi adalah total biaya kirim
                                    total = $("#biaya-kirim").val();
                                    total = total.replace(/\./g,'');
                                    GrandTotal = parseInt(total) - parseInt(subtotal);
                                    $('#biaya-kirim').val(number_format(GrandTotal,0,',',',')); 
                                }else{
                                     total = $("#total").val();
                                     total = total.replace(/\./g,'');
                                     GrandTotal = parseInt(total) - parseInt(subtotal);
                                     $('#total').val(number_format(GrandTotal,0,',',',')); 
                                }
                            
                                // delete row
                                var terbilang = '# '+$.trim(to_text(GrandTotal))+' # ('+$('#input-uang-id').val()+')';
                                $('#input-terbilang-id').val(terbilang);
                            }
                            $('input[type="checkbox"]:checked').closest("tr").remove();
                            var baris = $('input[id^="'+input+'"]').length;
                       
                            $('#jml').html('Jumlah Baris :'+baris);
                            if (rowCount == 0){                                
                                enabledHeading();
                            }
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
 });