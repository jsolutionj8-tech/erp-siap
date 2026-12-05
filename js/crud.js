$(document).ready(function() {
        //resize table    
    var table1 = $("#fixed-table").DataTable({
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
        table1.columns.adjust();
    }); 


    // simpan seluruh
    $("#btnSimpan").on("click", function() {
        var act = $(this).attr('act');

        if ((act !='' ) && (typeof act !='undefined')){
            if (act.indexOf("#") >0){
                var explode = act.split('#');
                for (var x = 2 ; x <= explode.length; x++) {
                   var isi = $("#"+explode[x-1]).val();
                    if(isi == ''){
                        jAlert("Heading isi terlebih dahulu","Warning");
                        return false;
                    }
                }
            } if (act == 'balance'){
                var selisih = $("#selisih").val();
                if (selisih != '0'){
                    jAlert("Tidak bisa diproses masih ada selisih","Warning");
                }else{
                    EnabledDetail();
                    enabledHeading();    
                    $('#selectedRow').val('-1');
                    $('.form-submit').trigger('submit',['returnHid','submit','']);
                }
            }else{
                var isi = $("#"+act).val();
                if(isi == ''){
                    jAlert(act+" isi terlebih dahulu","Warning");
                    return false;
                }else{
                    EnabledDetail();
                    enabledHeading();    
                    $('#selectedRow').val('-1');
                    $('.form-submit').trigger('submit',['returnHid','submit','']);    
                }
            }
        }else{
            EnabledDetail();
            enabledHeading();    
            $('#selectedRow').val('-1');
            $('.form-submit').trigger('submit',['returnHid','submit','']);    
        }
                 
    });

    //batal simpan    
    $("#btnBatal").on("click", function() {

        
        $(".backdrop").css("display","block");
        $(".modals").css("display","block");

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
  
        //var param =  "id1="+$('#'+explode[1]).val()+"&id2="+$('#'+explode[2]).val()+"&id3="+$('#'+explode[3]).val();
  
        $.ajax({ 
        type:'POST',// ajax call starts
        url: url, // JQuery loads serverside.php
        dataType: 'json', // Choosing a JSON datatype
        data: param,
        success: function(out) // Variable data contains the data we get from serverside
        { 
            var output=out.output;
            if(output == 'true') {
                
                EnabledDetail();
                $("p[id^='de-sync-a']").hide();
                $("p[id^='sync-a']").show();
                $("p[id^='de-sync']").hide();
                $("p[id^='sync']").show();
               
                $("button[id^='btn-sync']").css("background-color","#CC0000");
                // buat transaksi JM    
                $("input[id^='input-sts']").trigger('change');    
                if (typeof complete_transaction !== 'undefined' && $.isFunction(complete_transaction)) {
                  complete_transaction();
               }
               $("#flag").val('1');   
               $("#blok-key").css('display','none');   
                
            }else if (output == 'closed'){
                jAlert('Data sudah tutup buku !...','Warning');
            }else if (output == 'posted'){
                jAlert('Tidak bisa batal simpan,data sudah diposting !...','Warning');
            }else if(output == 'approved'){
                jAlert("Data sudah diapprove, tidak bisa batal simpan","warning");
            }else if(output == 'limited_opname'){
                jAlert('Transaksi tidak bisa dilakukan karena sudah ada proses Stock Opname, Gunakan tanggal setelah periode ','Warning');
            }else{
                jAlert(output,'Warning');
            }  
            $(".backdrop").css("display","none");
            $(".modals").css("display","none");                  
        }  
        });        
     });
    
    //hapus detail
     $('#btn-remove-row').click(function(){
        var index = $(this).closest('tr')
        var custom = $(this).attr('custom');
        var modul = $(this).attr('modul');
        if (typeof custom == 'undefined'){
            var custom ="";
        }

        if (typeof modul == 'undefined'){
            var modul ="";
        }
  
        var confirms = confirm('Apakah anda yakin akan menghapus data ini?');
        if (confirms) {        
            
            var url        = $("#urlDelete").val();
            var input      = $(this).attr('name');
            var id_heading = $(this).attr('head');
            var subtotal=0;
            var subtotal2=0;
            var i=0;

              $('#fixed-table input:checkbox').each(function(){    
                var param ='';        
                if(this.checked){
                    var index = $(this).closest("tr").attr('id');
                    var clsTotal = $(".total"+index).val();
                    
                    if (typeof clsTotal !='undefined'){
                        subtotal = $(".total"+index).val();
                        subtotal = subtotal.replace(/\./g,'');    
                    }                   
                    var clsTotal2 = $(".total2"+index).val();
                    
                    if (typeof clsTotal2 !='undefined'){
                        subtotal2 = $(".total2"+index).val();
                        subtotal2 = subtotal2.replace(/\./g,'');    
                    }                   
                    var i=1;
                    var countTD = $(this).closest("tr").find('td').length;                    
                    for (var j = 1 ; j <= countTD-1; j++) {

                        var hidField = $(this).closest("tr").children("td:eq("+j+")").find(':nth-child(2)');
                        
                        var value = hidField.val();
                        var hiddenField = hidField.attr('type');
                        if ((typeof value != "undefined") && (typeof hiddenField != "undefined")){                       
                            if (param != "") {
                                param +="&"
                            };
                            var idparam = i; 
                            isi = hidField.val();
                            isi = isi.replace("&", "`");
                            param +='id'+idparam+"="+isi;  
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
                       // debugger;
                        if(output == 'false') {
                           jAlert('Gagal hapus detail!...','Warning');                        
                        }else if (output == 'is_trans') {
                            var val = out.val;
                            jAlert('Master '+val+' sudah dipakai di transaksi','Warning');
                        }else{                            
                            

                            if (typeof remove_row !== 'undefined' && $.isFunction(remove_row)) {
                              remove_row();
                           }else{
         
                                //set total setelah dikurang
                                var jenis = $("#input-jenis"+index).val();
                                var total = $("#total").val();
                                var cek = $("#input-cek").val();
                                var tunai = $("#input-tunai").val();
                                var plan = $("#input-tplan").val();
                                var is_debit_kredit = $("#input-debit"+index).val();
                                //cek apabila ada total

                                if (typeof total != 'undefined' ){
                                    //cek apabila ada biaya kirim
                                    if (typeof jenis != 'undefined' && jenis == '99'){
                                        //apabila jenis 99 yang di kurangi adalah total biaya kirim
                                        total = $("#biaya-kirim").val();
                                        total = total.replace(/\./g,'');
                                        GrandTotal = parseInt(total) - parseInt(subtotal);
                                        $('#biaya-kirim').val(number_format(GrandTotal,0,',','.')); 
                                    }else{

                                         total = $("#total").val();
                                         total = total.replace(/\./g,'');
                                         GrandTotal = parseInt(total) - parseInt(subtotal);
                                         $('#total').val(number_format(GrandTotal,0,',','.')); 
                                         if (typeof cek != 'undefined'){
                                            $("#input-cek").val("0");
                                            $("#input-tunai").val(number_format(GrandTotal,0,',','.'));
                                         }
                                    }
                                
                                    // delete row
                                    var terbilang = '# '+$.trim(to_text(GrandTotal))+' # ('+$('#input-uang-id').val()+')';
                                    $('#input-terbilang-id').val(terbilang);
                                }else if (typeof plan != 'undefined'){
                                    total_plan = $("#input-tplan").val();
                                    total_plan = total_plan.replace(/\./g,'');
                                    GrandTotal_plan = parseInt(total_plan) - parseInt(subtotal);
                                    $("#input-tplan").autoNumeric('set', GrandTotal_plan);

                                    total_real = $("#input-treal").val();
                                    total_real = total_real.replace(/\./g,'');
                                    GrandTotal_real = parseInt(total_real) - parseInt(subtotal2);
                                    $("#input-treal").autoNumeric('set', GrandTotal_real);

                                    var plan = $("#input-tplan").val();
                                    plan = plan.replace(/\./g,'');
                                    var real = $("#input-treal").val();
                                    real = real.replace(/\./g,'');
                                    GrandTotal_sisa = parseInt(plan) - parseInt(real);
                                    $("#input-tsisa").autoNumeric('set', GrandTotal_sisa);



                                }
                                if (custom == 'multiple_row'){      
                                    $('input[id^="chk-box"]:checked').each(function(i,row) {
                                        $('input[type="checkbox"]:checked').closest("tr").next().next().next().remove();
                                        $('input[type="checkbox"]:checked').closest("tr").next().next().remove();
                                        $('input[type="checkbox"]:checked').closest("tr").next().remove();
                                        $('input[type="checkbox"]:checked').closest("tr").remove();      
                                    });   
                                }else{
                             
                                    //$('input[id^="chk-box"]:checked').each(function(i,row) {
                                        $("#chk-box"+index).closest('tr').remove();       
                                   // });
                                    
                                      
                                }

                                if (typeof is_debit_kredit != 'undefined'  || modul=='PP'){
                                    hitung_total();
                                }
                                //pp
                                        
                                                    
                                var baris = $('input[id^="'+input+'"]').length;
                           
                                $('#jml').html('Jumlah Baris :'+baris);
                                var rowCount = $('#tbl-input-row tr').length;
                                if (rowCount == 0){                                
                                    enabledHeading();
                                    $('#tbl-input-row').html("");
                                    $('#tbl-input-row-br').html(""); 
                                    $( "#btn-add-row" ).trigger( "click" );
                                }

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

    //hapus detail seluruh
    $('#btn-remove-row-all').click(function(){
        var confirms = confirm('Apakah anda yakin akan menghapus data ini?');
            if (confirms) {  
            $(".backdrop").css("display","block");
            $(".modals").css("display","block");   
            var url = $("#urlDeleteSeluruh").val();
            var explode = $(this).attr('name').split('#');
            var param ="";
            for (var x = 1 ; x <= explode.length; x++) {
                 var is_option = explode[x-1].search("option");
                if (is_option < 0){
                    var isi = $("#"+explode[x-1]).val();    
                }else{
                    var isi = $('input[id^="'+explode[x-1]+'"]:checked').val();
                }  
                
                       
                if (param != "") {
                    param +="&"
                }
               param +='id'+x+"="+isi;  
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
                       jAlert('Gagal Batal simpan','Warning');                        
                    }else{
                        $('#tbl-input-row').html("");
                        $('#body1-mandor-sel-id').html("");
                        $('#body2-mandor-sel-id').html("");
                        $('#jml').html('Jumlah Baris : 0');
                        enabledHeading();
                        $('#total').val(number_format(0,0,',',','));
                        $('#biaya-kirim').val(number_format(0,0,',',','));
                        $('#input-terbilang-id').val(number_format(0,0,',',','));
                        $('#txtTotal').val('0');
                        $('#input-terbilang').val("");
                        $('#input-tunai').val("");
                        $('#input-cek').val("");
                       
                    }     
                    $(".backdrop").css("display","none");
                    $(".modals").css("display","none");   
                }  
            });
        }else{
            return false;
        }
    });

    //button sync
     $(document).on('click',"button[id^='btn-sync']" ,function() {
        EnabledDetail();
        enabledHeading();
        var empty = '';
        var tableName = "";
        tableName = "#tbl-input-row";
        $(tableName).find('input:text').each(function() {
            if ($(this).val().length == 0) {
                empty='ado';
            };
        });

       // if (empty == 'ado') {
           // jAlert('field ada yg kosong');
            //return false;
        //}else{
        var action = $(this).attr('act');
        if (typeof action == 'undefined' && (action !='setup' || action !='setup_multiple_row')){
            var action ="";
                   
        }
        $('#last-npk').val('');

        $('#selectedRow').val($(this).closest('tr').attr('id'));
        var index = $('#selectedRow').val();
     
        $('.form-submit').attr('sync',$(this).attr('id'));
        $('.form-submit').trigger('submit',['returnHid','',action]); 
           
        disabledHeading();    
        
    });

     //hapus heading
     $('#btn-delete').click(function(){
        
        var confirms = confirm('Apakah anda yakin akan menghapus data ini?');
        if (confirms) {  
            var url = $("#urlDeleteHeading").val();
            var primary  = $(this).attr('name');
            var explode = primary.split('##');
            var param="";            
            for (var x = 1 ; x <= explode.length; x++) {
                var is_option = explode[x-1].search("option");
                if (is_option < 0){
                    var isi = $("#"+explode[x-1]).val();    
                }else{
                    var isi = $('input[id^="'+explode[x-1]+'"]:checked').val();
                }  
                if(isi != ""){
                    param +='&id'+x+"="+isi;  
                }
                
            }
            var redirect =$(this).attr('redirect');
            $.ajax({ 
                    type:'POST',// ajax call starts
                    url: url, // JQuery loads serverside.php
                    dataType: 'json', // Choosing a JSON datatype
                    data: param,
                    success: function(out) // Variable data contains the data we get from serverside
                    { 
                        var output=out.output;
                        if (output == 'isdetail'){
                            jAlert('Hapus detail terlebih dahulu...','Warning');
                        }else if (output == 'true'){
                            jAlert('Data berhasil dihapus !...','Warning');
                            window.open(redirect,"_self");
                        }else if (output == 'closed'){
                            jAlert('Tidak dapat menghapus data, Data sudah tutup buku !...','Warning');
                        } else {
                            jAlert('Gagal hapus menghapus data!...','Warning');                        
                        }      

                    }  
                    }); 
        }
    });

    //hapus detail
    $('#btnBatalSetup').click(function(){
        var index="";
        var custom = $(this).attr('custom');
        if (typeof custom == 'undefined'){
            var custom ="";
        }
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
              $('#fixed-table input:checkbox').each(function(){    
                if(this.checked){
                    var i=x-1;
                    var paramDetail="";   
                    index = $(this).closest("tr").attr('id');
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

                        if(output == 'false') {
                           jAlert('Gagal batal simpan!...','Warning');                        
                        }else if(output == 'approved'){
                            jAlert("Data sudah diapprove, tidak bisa batal simpan","warning");
                        }else{              
                          if (custom == 'multiple_row'){
                            $('input[type="checkbox"]:checked').closest("tr").find('.detail').removeAttr("disabled");  
                            $('input[type="checkbox"]:checked').closest("tr").next().find('.detail').removeAttr("disabled");  
                            $('input[type="checkbox"]:checked').closest("tr").next().next().find('.detail').removeAttr("disabled");  
                            $('input[type="checkbox"]:checked').closest("tr").next().next().next().find('.detail').removeAttr("disabled"); 
                            $('input[type="checkbox"]:checked').closest("tr").next().next().next().next().find('.detail').removeAttr("disabled");  
                          }else{
                            $('input[type="checkbox"]:checked').closest("tr").find('.detail').removeAttr("disabled");  
                          }                
                          
                          idIndex.forEach(function(index) {
                             is_show_sync(true,'2',index);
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
});