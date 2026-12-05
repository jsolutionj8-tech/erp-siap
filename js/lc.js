$(document).ready(function() { 
    //load data awal
    //loadData();
    $("#input-bulan").mask("99",{placeholder:"dd"});
    $("#input-tahun").mask("9999",{placeholder:"yyyy"});

     // init DataTabels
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
    
    $( "#input-site-id,#btn-site" ).click(function() {
      showAllrow("tbl-sel-id");
      $('#global-modal').modal('show'); 
    });   

    $('#tbl-sel-id tr').click(function (event) {
        var id = $(this).attr('id');
        var name = $(this).attr('attrname');

        if (typeof id !== "undefined") {
            $('#input-site-id').val($.trim(id));
            $('#input-site-name').val($.trim(name));
            $('#global-modal').modal('hide');
            loadData();
        }
        var param   = $(this).attr('id');
    });

    //modal lahan
    $(document).on('click', 'input[id^="input-lahan"]' ,function() {
        $("#temp-id-lahan").val($(this).attr('id'));
        $('#lahan-modal').modal('show');         
    });

    $(document).on('click', '#tbl-sel-lahan tr' ,function() {   
   
        var id = $(this).attr('id');
        var name = $(this).attr('attrname');
       
        if (typeof id !== "undefined") {            
            
            var tempid = $('#temp-id-lahan').val();

            var tempFrom = tempid;
            var toRemove = 'input-lahan';
            var result = tempFrom.replace(toRemove,'');
            $('#'+tempid).val(id);
            $('#input-lahan'+result).val(name);
            $('#lahan-name'+result).val(id);
            $('#lahan-modal').modal('hide'); 
            $('#temp-id-lahan').val('');
          
        };     
       $('#lahan-modal').modal('hide');
     });

    //modal dept
    $(document).on('click', 'input[id^="input-dept"]' ,function() {
        $("#temp-id-dept").val($(this).attr('id'));
        $('#dept-modal').modal('show');         
    });
     $(document).on('click', '#tbl-sel-dept tr' ,function() {   
   
        var id = $(this).attr('id');
        var name = $(this).attr('attrname');
       
        if (typeof id !== "undefined") {            
            
            var tempid = $('#temp-id-dept').val();

            var tempFrom = tempid;
            var toRemove = 'input-dept';
            var result = tempFrom.replace(toRemove,'');
            $('#'+tempid).val(id);
            $('#input-dept'+result).val(name);
            $('#dept-name'+result).val(id);
            $('#dept-modal').modal('hide'); 
            $('#temp-id-dept').val('');
          
        };     
       $('#dept-modal').modal('hide');
     });

    $( 'button[id^="input-potensi-tanam"]' ).click(function() {
      if ($(this).attr('name') == 'potensi'){
            $("#potensi-tanam").show();
            $("#potensi-seluruh-tanam").hide(); 
      }else{
        $("#potensi-tanam").hide();
        $("#potensi-seluruh-tanam").show();   
      }

      $('#potensi-modal').modal('show'); 
    });   

    $( "#input-umurtanam,#btn-umurtanam" ).click(function() {
        showAllrow("tbl-sel-tm");
        var site_id = $('#input-site-id').val();
        var url = $("#urlUmur").val();
        $.ajax({ // ajax call starts
            url: url+'/'+site_id, // JQuery loads serverside.php
            dataType: 'json', // Choosing a JSON datatype
            data: null,
            success: function(data) // Variable data contains the data we get from serverside
            { 
                var dor     =   new Array;
                var n = data.data.length;
                if (n != 0) {
                    $('#tm').html('');
                    j=-2;
                    $.each(data.data, function(i,row){
                        $("#tm").append('<tr id="'+j+'" attrname="'+row.umur_bulan_awal+'">'
                                            +'<td >'+j+'</td>'
                                            +'<td align="left">'+row.umur_tahun+'</td>  '  
                                        +'</tr>');  
                        j++;
                    });
                   $('#tm-modal').modal('show'); 
                }
            }
        });  
      
    });   

    // onchange loaddata
     $(document).on('click', '#tbl-sel-tm tr' ,function() {
        var id = $(this).attr('id');   
        var attr = $(this).attr('attrname');        
        if (typeof id !== "undefined") {
            $('#input-bulantanam').val(attr);
            $('#input-umurtanam').val(id);
            $('#tm-modal').modal('hide');
        }
        loadData();
    });
    // onchange loaddata
    $("#input-afdeling,#input-bulan,#input-tahun").change(function(){
        loadData();
    });

    //hitung potensi
    $('#potensi-tanam').click(function (event){
        var perhitungan = $("#perhitungan").val();
        if (perhitungan != ''){
        if (confirm('Proses potensi block akan dijalankan?.. ?')) {
            $(".backdrop").css("display","block");
            $(".modals").css("display","block");
            var url = $("#urlPotensi").val();
            var site = $("#input-site-id").val();
            var afdelling = $("#input-afdeling").val();
            var bulan_panen = $("#input-bulantanam").val();
            var tahun_panen = $("#input-umurtanam").val();
           
                var data = 'site='+ site+"&afdelling="+afdelling+"&bulan_panen="+bulan_panen+"&tahun_panen="+tahun_panen+"&perhitungan="+perhitungan;
                $.ajax({
                type:'POST',
                dataType: "json",
                url:  url,
                data: data,
                success:function(out) {
                   var output=out.output;
                   if (output == 'true') {
                        alert("Proses perhitungan potensi selesai dilakukan...");
                    }else{
                        alert(output);
                    }
                    $('#potensi-modal').modal('hide');
                    $(".backdrop").css("display","none");
                    $(".modals").css("display","none"); 
                }      
                });   
            }
               
        }else{
            alert('Isi terlebih dahulu metode perhitungan');
        }   
              
    }); 

    //hitung potensi seluruh
    $('#potensi-seluruh-tanam').click(function (event){
        var perhitungan = $("#perhitungan").val();
        if (perhitungan != ''){
          if (confirm('Proses potensi block akan dijalankan?.. ?')) {
            $(".backdrop").css("display","block");
            $(".modals").css("display","block");
            var url = $("#urlPotensiSeluruh").val();
            var site = $("#input-site-id").val();
            var afdelling = $("#input-afdeling").val();
            
            var data = 'site='+ site+"&afdelling="+afdelling+"&perhitungan="+perhitungan;
            $.ajax({
            type:'POST',
            dataType: "json",
            url:  url,
            data: data,
            success:function(out) {
               var output=out.output;
               if (output == 'true') {
                    alert("Proses perhitungan potensi selesai dilakukan...");
                }else{
                    alert(output);
                }
                $('#potensi-modal').modal('hide');
                $(".backdrop").css("display","none");
                $(".modals").css("display","none");  
            }  
               
            });   
            }
        }else{
            alert('Isi terlebih dahulu metode perhitungan');
        }   
         
    }); 



    //tambah baris
    $( "#btn-add-row" ).click(function() {        
        len = $('#fixed-table tr:last').attr('id');
        var baris = $('input[id^="input-pokok"]').length;
        var i = parseInt(len) + 1;
        var jum = parseInt(baris)+1;
         $('#body1-mandor-sel-id').append('<tr id="'+i+'">'
                                        +'<td align="center" valign="center" style="width:30px;">'
                                            +'<input type="checkbox" id="input-input_chbox_'+i+'"/>'
                                        +'</td>'
                                        +'<td>'
                                        +'<button id="btn-sync-a'+i+'" type="button" class="btn btn-primary btn-sm" value="'+i+'">'
                                            +'<p id="sync-a'+i+'" class="fa  fa-rotate-right" style="margin:0 0 0px;"></p>'
                                            +'<p id="de-sync-a'+i+'" class="fa  fa-refresh" style="margin:0 0 0px;display:none;" ></p>'                                        +'</td>'
                                        +'<td> <input class="form-control" name="identitas[]" id="input-identitas'+i+'" style=" background-color:white !important;width:100px;" >'
                                            +'<input type="hidden" id="hidden-identitas'+i+'" ></td>'
                                        +'<td><input class="form-control"  name="blok[]" id="input-blok'+i+'" style=" background-color:white !important;width:100px;" >'
                                            +'<input type="hidden" id="hidden-blok'+i+'" ></td>'
                                        +'<td><input class="form-control number"  name="luas[]" id="input-luas'+i+'" style=" background-color:white !important;width:100px;" ></td>'
                                        +'<td><input class="form-control number"  name="pokok[]" id="input-pokok'+i+'" style=" background-color:white !important;width:100px;" ></td>'
                                        +'<td><input class="form-control"  name="sph[]" readonly="readonly" id="input-sph'+i+'" style=" background-color:white !important;width:100px;" readonly="readonly"></td>'
                                        +'<td><input class="form-control number"  name="bulan[]" id="input-bulan'+i+'" style=" background-color:white !important;width:50px;" >'
                                            +'<input type="hidden" id="hidden-bulan'+i+'"></td>'
                                        +'<td><input class="form-control number"  name="tahun[]" id="input-tahun'+i+'" style=" background-color:white !important;width:60px;" >'
                                            +'<input type="hidden" id="hidden-tahun'+i+'" ></td>'
                                        +'<td><input class="form-control"  name="panen[]" readonly="readonly" id="input-panen'+i+'" style=" background-color:white !important;width:100px;" readonly="readonly" ></td>'

                                        +'<td>'
                                            +'<input class="form-control"  id="input-tanam'+i+'" style="width:100px;" disabled>'
                                            
                                        +'</td>'
                                        +'<td>'
                                            +'<input class="form-control"  id="input-sisip'+i+'" style=";width:100px;" disabled>'
                                            
                                        +'</td>'
                                        +'<td>'
                                            +'<input class="form-control"  id="input-mati'+i+'" style="width:100px;" disabled>'
                                            
                                        +'</td>'
                                        +'<td>'
                                            +'<input class="form-control"  id="input-panen'+i+'" style="width:100px;" disabled>'
                                            
                                        +'</td>'
                                        
                                    +'</tr>'); 
        $('#jml').html('Jumlah Baris :'+jum);
        loadNumber();      
        $('.dataTables_scrollBody').scrollTop(99999999);
        

    });

    // on change detail
    $(document).on('change', 'input[id^="input-luas"],input[id^="input-pokok"],input[id^="input-bulan"],input[id^="input-tahun"]' ,function() {
        var luas = $(this).closest("tr").children("td:eq(4)").find("input").val();
        var pokok = $(this).closest("tr").children("td:eq(5)").find("input").val();
        var bulan = $(this).closest("tr").children("td:eq(7)").find("input").val();
        var tahun = $(this).closest("tr").children("td:eq(8)").find("input").val();

        if ((luas != '') && (pokok != '') && (luas != '0,00') && (pokok != '0,00')){
            var sph =  parseInt(pokok) / parseInt(luas) ;
            $(this).closest("tr").children("td:eq(6)").find("input").val(Math.round(sph));
        }
        // if((bulan != '') && (tahun != '') && (bulan != '-') && (tahun != '-')){
        //         var tanggal = tahun+"-"+bulan+"-"+"01";
          
        //         var now = new Date(tanggal);
        //         var bulantanam = $("#input-bulantanam").val();               
        //         now.setMonth( now.getMonth() + parseInt(bulantanam));
        //         //now.setDate(now.getDate()+(bulantanam*30));
        //         var d = now.getDate();
        //         var m =  now.getMonth();
        //         m += 1;  // JavaScript months are 0-11
        //         var y = now.getFullYear();
        //         var panen = d + "/" + m + "/" + y;
        //         $(this).closest("tr").children("td:eq(9)").find("input").val(panen);
        // }


    });
    
    $(document).on('click',"button[id^='btn-sync']" ,function() {
        $(".backdrop2").css("display","block");
        $(".modals2").css("display","block");
        var url = $("#urlPost").val();
        var site = $("#input-site-id").val();
        var id =  $(this).closest("tr").attr('id');
        var identitas = $(this).closest("tr").children("td:eq(2)").find("input").val();
        var blok = $(this).closest("tr").children("td:eq(3)").find("input").val();
        var luas = $(this).closest("tr").children("td:eq(4)").find("input").val();
        var pokok = $(this).closest("tr").children("td:eq(5)").find("input").val();
        var sph = $(this).closest("tr").children("td:eq(6)").find("input").val();
        var bulan = $(this).closest("tr").children("td:eq(7)").find("input").val();
        var tahun = $(this).closest("tr").children("td:eq(8)").find("input").val();
        var lahan = $(this).closest("tr").children("td:eq(10)").find("input[id^='lahan-name']").val();
        var dept = $(this).closest("tr").children("td:eq(11)").find("input[id^='dept-name']").val();

        var hid_identitas = $(this).closest("tr").children("td:eq(2)").find("input[id^='hidden-identitas']").val();
        var hid_blok = $(this).closest("tr").children("td:eq(3)").find("input[id^='hidden-blok']").val();
        var hid_bulan = $(this).closest("tr").children("td:eq(7)").find("input[id^='hidden-bulan']").val();
        var hid_tahun = $(this).closest("tr").children("td:eq(8)").find("input[id^='hidden-tahun']").val();

        if((bulan != '') && (tahun != '') && (bulan != '-') && (tahun != '-')){
            var periode = tahun+"-"+bulan+"-"+"01";
        }else{
            var periode = ""; 
        }
        
        /*if($("#input-chbox"+id).is(':checked')){
            var proses = "TRUE";
        }else{
            var proses = "FALSE";
        }*/
        var data = 'site='+ site+"&blok="+blok+"&identitas="+identitas+"&luas="+luas+"&pokok="+pokok+"&bulan="+bulan+"&tahun="+tahun+"&periode="+periode+"&sph="+sph+"&lahan="+lahan+"&dept="+dept;
        var data2 = 'hid_identitas='+hid_identitas+'&hid_blok='+hid_blok+'&hid_bulan='+hid_bulan+'&hid_tahun='+hid_tahun
        var param = data+"&"+data2;
       
        $.ajax({
            type:'POST',
            dataType: "json",
            url:  url,
            data: param,
            success:function(out) {
                var output=out.output;
                if(output == 'duplicate'){
                    alert("Data gagal ditambahkan, terjadi duplikasi data!.");
                }else{
                    $("#hidden-identitas"+id).val(identitas);
                    $("#hidden-blok"+id).val(blok);
                    $("#hidden-bulan"+id).val(bulan);
                    $("#hidden-tahun"+id).val(tahun);
                    is_show_sync(false,'2',id);
                }
             
                
                $(".backdrop2").css("display","none");
                $(".modals2").css("display","none"); 
            }
        });

    });
//remove row
    $('#btn-remove-rows').click(function(){
        var msg="";
        var baris = $('input[id^="input-pokok"]').length;
        $(".backdrop2").css("display","block");
        $(".modals2").css("display","block");
        var confirms = confirm('Apakah anda yakin akan menghapus data ini?');
        if (confirms) { 
            var i=0;
              $('#fixed-table input[id^="input-input_chbox_"]').each(function(){
                var id =  $(this).closest("tr").attr('id');   
                if(this.checked){
                    i++;

                    var url = $("#urlDelete").val();
                    var site = $("#input-site-id").val();
                    var id =  $(this).closest("tr").attr('id');
                    var blok = $(this).closest("tr").children("td:eq(3)").find("input").val();
                    var identitas = $(this).closest("tr").children("td:eq(2)").find("input").val();
                    var bulan = $(this).closest("tr").children("td:eq(7)").find("input").val();
                    var tahun = $(this).closest("tr").children("td:eq(8)").find("input").val();
                    var data = 'site='+ site+"&blok="+blok+"&identitas="+identitas+"&bulan="+bulan+"&tahun="+tahun;

                    $.ajax({
                        type:'POST',
                        dataType: "json",
                        url:  url,
                        data: data,
                        success:function(out) {
                            var output=out.output;
                            if(output == 'true'){
                                $('input[id^="input-input_chbox_"]:checked').closest("tr").remove();
                                msg ="true";
                            }
                        }
                    });
                    
                }
            });
            alert("Data berhasil di hapus");
        }
        $(".backdrop2").css("display","none");
        $(".modals2").css("display","none");
        var jum = parseInt(baris)-i;
        $('#jml').html('Jumlah Baris :'+jum);
        return false;
    });      
    
    $(".grafikblok").hide();
    $('#btn-grafik').click(function(){
 
        $(".formMaster").hide();
        $(".grafikblok").show();
        $("#kodeptGraf").html(": "+$("#input-site-id").val());
        $("#namaptGraf").html(": "+$("#input-site-name").val());
        $("#afdGraf").html(": "+$("#input-afdeling").val());
        $("#tahunGraf").html(": "+$("#tahunPotensi").val());
        var param ="site="+$("#input-site-id").val()+"&tahun="+ $("#tahunPotensi").val()+"&afdelling="+$("#input-afdeling").val();
        var urlGraph = $("#urlGraph").val();
        var json = (function () {
            var json = null;
            $.ajax({
                async: false,
                global: false,
                url: urlGraph,
                data:param,
                type:'POST',
                dataType: "json",
                'success': function (data) {
                    json = data;
                
                }
            });

            return json;
        })
        ();
        $("#graph").html("");

        Morris.Line({
          element: 'graph',
   
          data: json,
          xkey: 'periode',
          ykeys: ['potensi', 'realisasi'],
          labels: ['Potensi', 'Realisasi'],

          xLabelFormat: function (x) {
                  var IndexToMonth = [ "Jan", "Feb", "Mar", "Apr", "Mei", "Jun", "Jul", "Agu", "Sep", "Okt", "Nov", "Des" ];
                  var month = IndexToMonth[ x.getMonth() ];
                  var year = x.getFullYear();
                  return year + ' ' + month;
              },
          dateFormat: function (x) {
                  var IndexToMonth = [ "Jan", "Feb", "Mar", "Apr", "Mei", "Jun", "Jul", "Agu", "Sep", "Okt", "Nov", "Des" ];
                  var month = IndexToMonth[ new Date(x).getMonth() ];
                  var year = new Date(x).getFullYear();
                  return year + ' ' + month;
              },
          resize: true
      });

     });
    $('#btn-back').click(function(){
        $(".grafikblok").hide();
        $(".formMaster").show();
    })

    $("#btn-print").click(function(){
        var mode = 'iframe'; // popup
        var close = mode == "popup";
        var options = { mode : mode, popClose : close};
        $("#graph").printArea( options );
    });

});

function loadData(){
    // $(".backdrop2").css("display","block");
    // $(".modals2").css("display","block");
    var url = $("#urlData").val();
    var site = $("#input-site-id").val();
    if (typeof site === "undefined" || site.length == 0) {
         jAlert('Site belum diisi!','warning');
        return false;
    }
    var afdelling = $("#input-afdeling").val();
    var bulan = $("#input-bulan").val();
    var tahun = $("#input-tahun").val();
    var tm = $("#input-umurtanam").val();

    var data = 'site='+ site+"&afdelling="+afdelling+"&bulan="+bulan+"&tahun="+tahun+"&tm="+tm;
      $.ajax({
        type:'POST',
        dataType: "json",
        url:  url,
        data: data,
        success:function(data) {
           $('#body1-mandor-sel-id').html(''); 
           j=0;
           $.each(data.data, function(i,row){
            //var tanggal = row.tahun_tanam+'-'+row.bulan_tanam+'-01';
    
            if (row.periode != null ){
                // a = row.periode;
                // var tanggal = a.substring(0,10);
                // var now = new Date(tanggal);
                // var bulantanam = $("#input-bulantanam").val();               
                // now.setMonth( now.getMonth() + parseInt(bulantanam));
                // //now.setDate(now.getDate()+(bulantanam*30));
                // var d = now.getDate();
                // var m =  now.getMonth();
                // m += 1;  // JavaScript months are 0-11
                // var y = now.getFullYear();
                // var panen = d + "/" + m + "/" + y;
                panen = row.periode_panen;
            }else{
                panen ='';
            }
       
            if (row.status_proses == 't'){
                proses = 'checked';
            }else{
                proses = '';
            }
         
            var luas =$.trim(row.luas);

            if (luas.indexOf(".") >= 0){
                 luas =parseFloat(luas).toFixed(2);
            } 

            if (row.inti_plasma == '1'){
               var lahan = 'INTI';
            }else if (row.inti_plasma == '2'){
                var lahan = 'PLASMA';
            }

            if (row.dept == '1'){
               var dept = 'TANAMAN';
            }else if (row.dept == '2'){
                var dept = 'TEKNIK';
            }if (row.dept == '3'){
               var dept = 'UMUM';
            }else if (row.dept == '4'){
                var dept = 'PABRIK';
            }if (row.dept == '5'){
               var dept = 'CSR';
            }else if (row.dept == '6'){
                var dept = 'GIS';
            }else if (row.dept == '7'){
                var dept = 'SPI';
            }
   
            j++;
                $('#body1-mandor-sel-id').append('<tr id="'+j+'">'
                                        +'<td align="center" valign="center" style="width:30px;">'
                                            +'<input type="checkbox" id="input-input_chbox_'+j+'"/>'
                                        +'</td>'
                                        +'<td>' 
                                       +'<button id="btn-sync-a'+j+'" type="button" class="btn btn-primary btn-sm" value="'+j+'">'
                                            +'<p id="sync-a'+j+'" class="fa  fa-rotate-right" style="margin:0 0 0px;display:none;"></p>'
                                            +'<p id="de-sync-a'+j+'" class="fa  fa-refresh" style="margin:0 0 0px;" ></p>'
                                       +'</td>'
                                        +'<td><input class="form-control" name="identitasi[]" id="input-identitas'+j+'" style=" background-color:white !important;width:100px;" value="'+$.trim(row.kode_identitas)+'">'
                                           +'<input type="hidden" id="hidden-identitas'+j+'" value="'+$.trim(row.kode_identitas)+'"></td>'
                                        +'<td><input class="form-control"  name="blok[]" id="input-blok'+j+'" style=" background-color:white !important;width:100px;" value="'+$.trim(row.kode_blok)+'">'
                                            +'<input type="hidden" id="hidden-blok'+j+'" value="'+$.trim(row.kode_blok)+'"></td>'
                                        +'<td><input class="form-control number"  name="luas[]" id="input-luas'+j+'" style=" background-color:white !important;width:100px;" value="'+luas+'"></td>'
                                        +'<td><input class="form-control number"  name="pokok[]" id="input-pokok'+j+'" style=" background-color:white !important;width:100px;" value="'+$.trim(row.pokok)+'"></td>'
                                        +'<td><input class="form-control"  name="sph[]" readonly="readonly" id="input-sph'+j+'" style=" background-color:white !important;width:100px;" value="'+$.trim(Math.round(row.sph))+'"></td>'
                                        +'<td><input class="form-control number"  name="bulan[]" id="input-bulan'+j+'" style=" background-color:white !important;width:50px;" value="'+$.trim(row.bulan_tanam)+'">'
                                            +'<input type="hidden" id="hidden-bulan'+j+'" value="'+$.trim(row.bulan_tanam)+'"></td>'
                                        +'<td><input class="form-control number"  name="tahun[]" id="input-tahun'+j+'" style=" background-color:white !important;width:60px;" value="'+$.trim(row.tahun_tanam)+'">'
                                            +'<input type="hidden" id="hidden-tahun'+j+'" value="'+$.trim(row.tahun_tanam)+'"></td>'
                                        +'<td><input class="form-control"  name="panen0[]" readonly="readonly" id="input-panen'+j+'" style=" background-color:white !important;width:100px;" value="'+$.trim(panen)+'"></td>'
                                       +'<td>'
                                            +'<input class="form-control"  id="input-tanam'+i+'" style="width:100px;" value="'+$.trim(row.tanam)+'" disabled>'
                                            
                                        +'</td>'
                                        +'<td>'
                                            +'<input class="form-control"  id="input-sisip'+i+'" style="width:100px;" value="'+$.trim(row.sisip)+'" disabled>'
                                            
                                        +'</td>'
                                        +'<td>'
                                            +'<input class="form-control"  id="input-mati'+i+'" style="width:100px;" value="'+$.trim(row.mati)+'" disabled>'
                                            
                                        +'</td>'
                                        +'<td>'
                                            +'<input class="form-control"  id="input-panen'+i+'" style="width:100px;" value="'+$.trim(row.panen)+'" disabled>'
                                            
                                        +'</td>'
                                    
                                    +'</tr>');
            is_show_sync(false,'2',j);
           });
            $("#jml").html('Jumlah Baris : '+j);
            // $(".backdrop2").css("display","none");
            // $(".modals2").css("display","none");
        loadNumber();
        //loadInputDate();
        }

        });
      
    
}
