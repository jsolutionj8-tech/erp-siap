$(document).ready(function() {
    loadDelimiter();
    changeLabel();
    $("#input-tgl-ba").mask("99/99/9999",{placeholder:"dd/mm/yyyy"});
    $("#periodeAwal").mask("99/99/9999",{placeholder:"dd/mm/yyyy"});
    $("#periodeAkhir").mask("99/99/9999",{placeholder:"dd/mm/yyyy"});
    $('#total').autoNumeric('init', {aSep: '.', aDec: ','});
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

       
  
    $(".cetak_bulanan").hide();
    $(".cetak_aktivitas").show();
    if ($("#aksi").val() == "edit"){
      if ($("#optionsRadiosInline1").is(':checked')){
        $("#table-temp1").hide();
        $("#table-temp2").show();
        $(".cetak_bulanan").show();
        $(".cetak_aktivitas").hide();
      }else{
        $("#table-temp1").show();
        $("#table-temp2").hide();
        $(".cetak_bulanan").hide();
        $(".cetak_aktivitas").show();
      }
    }
    $("input[id^='optionsRadiosInline']").click(function (event) {
      if ($("#optionsRadiosInline1").is(':checked')){
        $("#table-temp1").hide();
        $("#table-temp2").show();
        $(".cetak_bulanan").show();
        $(".cetak_aktivitas").hide();
      
      }else{
        $("#table-temp1").show();
        $("#table-temp2").hide();
        $(".cetak_bulanan").hide();
        $(".cetak_aktivitas").show();
      }
    });



    // $( "#input-site-id" ).click(function() {
    //   showAllrow("tbl-sel-id");
    //   $('#global-modal').modal('show'); 
    // });

    

    // $('#tbl-sel-id tr').click(function (event) {
    //      $("#input-bahk-id").val("");
    //     var id = $(this).attr('id');
    //     var name = $(this).attr('attrname');

    //     if (typeof id !== "undefined") {
    //         $('#input-site-id').val($.trim(id));
    //         $('#input-site-name').val($.trim(name));
    //         $('#global-modal').modal('hide');
    //     }
    //     var param   = $(this).attr('id');
    // });

   //generate npk
   $("#genBAHK").click(function(){

      var site = $("#input-site-id").val();
   
      if (site ==''){
        alert('Pilih site terlebih dahulu !!!');
      }else{
          var tglmasuk = $("#input-tgl-ba").val();
          substryear = tglmasuk.substring(6,10)
          substrmonth =  tglmasuk.substring(3,5)

          var genYear =  substrmonth+"-"+substryear;
          //alert(genYear);
          var url = $("#urlGen").val();
          var data = 'site='+ site+"&date_ba="+genYear;
          $.ajax({
            type:'POST',
            dataType: "json",
            url:  url,
            data: data,
            success:function(out) {

              var noba=out.noba;
              $("#input-bahk-id").val(noba);
            }
          });
        }
      
    });

   $("#prosesGaji").click( function (event) {
        $(".backdrop2").css("display","block");
        $(".modals2").css("display","block");
        var url =$('#urlProses').val();  
        var site_id = $('#input-site-id').val();
        var noBAHK = $('#input-bahk-id').val();
        var tglBA = $('#input-tgl-ba').val();
        var periodeAwal = $('#periodeAwal').val();
        var periodeAkhir = $('#periodeAkhir').val();
        var status1 = $('#optionsRadiosInline1').is(':checked');
        var status2 = $('#optionsRadiosInline2').is(':checked');
        var lokasi = $('input[id^="optionlokasi2"]:checked').val();

        if (status1 == true){
            status = '1';           
            $("#table-temp2").css('display','block');
            $("#table-temp1").css('display','none');            
            $('#body2-mandor-sel-id').html('');      
        }else{
            status = '2';
            $("#table-temp2").css('display','none');
            $("#table-temp1").css('display','block');
            $('#body1-mandor-sel-id').html('');
        }
        if (site_id == ""){
            alert("Pilih lokasi terlebih dahulu !!!");
        }else if(noBAHK == ""){
            alert("Isi no. BAHK terlebih dahulu !!!");
        }else if(tglBA == ""){
            alert("Isi tgl. BA terlebih dahulu !!!");
        }else if ((periodeAwal == "")&&(periodeAwal == "")){
            alert("Isi Periode awal dan akhir terlebih dahulu !!!");
        }else if ((status1 == false)&&(status2 == false)){
            alert("Isi status aktifitas terlebih dahulu !!!");
        }else{
            data = "status="+status+"&site_id="+site_id+"&noBAHK="+noBAHK+"&tglBA="+tglBA+"&periodeAwal="+periodeAwal+"&periodeAkhir="+periodeAkhir+"&lokasi="+lokasi;
            $.ajax({ 
                url: url+'/'+status,
                dataType: 'json', 
                data: data,
                type:'POST',
                success: function(data) 
                {   
                    var output=data.output;
                    if(output == 'notsave') {
                        if (typeof data.msg == 'undefined'){
                            jAlert('Transaksi belum disimpan !','Alert');
                        }else{
                            jAlert('Transaksi harian berikut: <br> '+data.msg+' belum disimpan !','Alert');                     
                        }
                    }else if(output == 'not_approved') {
                        if (typeof data.msg == 'undefined'){
                            jAlert('Transaksi belum disetujui !','Alert');
                        }else{
                            jAlert('Transaksi harian berikut: <br>'+data.msg+' belum disetujui !','Alert');                     
                        }
                    }else if(output == 'not_posting') {
                        if (typeof data.msg == 'undefined'){
                            jAlert('Transaksi belum diposting !','Alert');
                        }else{
                            jAlert('Transaksi harian berikut: <br>'+data.msg+' belum diposting !','Alert');                     
                        }
                    }else{
                      html="";
                      html2="";
                      var dor     =   new Array;
                      var n = data.data.length;

                      if (n != 0) {
                      
                          var j=0;
                          var total=0;
                          $.each(data.data, function(i,row){
                              j++;
                              if (status == '2' ){                                
                                  if (row.nilai_hk != null){
                                    subTotal = parseFloat(row.makan) + parseFloat(row.nilai_hk) + parseFloat(row.premi) + parseFloat(row.puding) + parseFloat(row.lembur) + parseFloat(row.t_jabatan) + parseFloat(row.t_transport) -  parseFloat(row.pinalti);    
                                  } 
                                   //var pudding = parseFloat(row.makan) + parseFloat(row.puding) ;
                            
                                   $('#body1-mandor-sel-id').append('<tr>'
                                          +'<td>'
                                              +'<input class="form-control" readonly="readonly"  style="width:150px;  text-align:center;" name="kode_activity[]" value="'+row.kode_activity+'">'
                                          +'</td>'
                                           +'<td>'
                                               +'<input class="form-control" readonly="readonly"  style="width:500px; " name="nama_activity[]" value="'+row.nama_pekerjaan+'">'
                                          +'</td>'
                                           +'<td>'
                                               +'<input class="form-control" readonly="readonly"  style="width:100px; text-align:center;" name="kode_blok[]" value="'+row.kode_blok+'">'
                                          +'</td>'
                                         +'<td>'
                                               +'<input class="form-control" readonly="readonly"  style="width:50px; text-align:center;" name="tm[]" value="'+row.tm+'">'
                                          +'</td>'
                                          +'<td>'
                                             +' <input class="form-control" readonly="readonly"  style="width:60px; text-align:right;"  name="hk[]" id="hk" value="'+number_format(row.hk, 1, ',', '.' )+'">'
                                         +'</td>'                                     
                                         +' <td>'
                                              +'<input class="form-control" readonly="readonly" style="width:100px; text-align:right;"  name="nilai_hk[]" id="nilai_hk" value="'+number_format(row.nilai_hk, 0, ',', '.' )+'">'
                                          +'</td>'
                                           +' <td>'
                                              +'<input class="form-control" readonly="readonly" style="width:100px; text-align:right;"  name="fisik[]" id="fisik" value="'+number_format(row.fisik_hasil, 2, ',', '.' )+'">'
                                          +'</td>'
                                          +'<td>'
                                             +' <input class="form-control" readonly="readonly" style="width:100px; text-align:center;" name="satuan[]" id="satuan" value="'+row.satuan+'">'
                                          +'</td>' 
                                           +'<td>'
                                             +' <input class="form-control" readonly="readonly" style="width:100px; text-align:right;" name="jabatan[]" id="nupremimeric" value="'+number_format(row.t_jabatan, 0, ',', '.' )+'">'
                                          +'</td>' 
                                           +'<td>'
                                             +' <input class="form-control" readonly="readonly" style="width:100px; text-align:right;" name="transport[]" id="nupremimeric" value="'+number_format(row.t_transport, 0, ',', '.' )+'">'
                                          +'</td>'   
                                          +'<td>'
                                             +' <input class="form-control" readonly="readonly" style="width:100px; text-align:right;" name="premi[]" id="nupremimeric" value="'+number_format(row.premi, 0, ',', '.' )+'">'
                                          +'</td>' 
                                          +'<td>'
                                             +' <input class="form-control" readonly="readonly" style="width:100px; text-align:right;" name="puding[]" id="puding" value="'+number_format(row.pudding, 0, ',', '.' )+'">'
                                          +'</td>'
                                          +'<td>'
                                             +' <input class="form-control" readonly="readonly" style="width:100px; text-align:right;" name="makan[]" id="makan" value="'+number_format(row.makan, 0, ',', '.' )+'">'
                                          +'</td>'
                                          +'<td>'
                                             +' <input class="form-control" readonly="readonly" style="width:100px; text-align:right;" name="lembur[]" id="lembur" value="'+number_format(row.lembur, 0, ',', '.' )+'">'
                                          +'</td>'
                                          +'<td>'
                                             +' <input class="form-control" readonly="readonly" style="width:100px; text-align:right;" name="pinalti[]" id="pinalti" value="'+number_format(row.pinalti, 0, ',', '.' )+'">'
                                             +' <input type="hidden" class="form-control" readonly="readonly" style="width:100px; text-align:right;" name="bulan_tanam[]" id="bulan_tanam" value="'+row.bulan_tanam+'">'
                                             +' <input type="hidden" class="form-control" readonly="readonly" style="width:100px; text-align:right;" name="tahun_tanam[]" id="tahun_tanam" value="'+row.tahun_tanam+'">'
                                             +' <input type="hidden" class="form-control" readonly="readonly" style="width:100px; text-align:right;" name="periode_panen[]" id="periode_panen" value="'+row.periode_panen+'">'
                                          +'</td>'                                                            
                                      +'</tr>');
                              }else if (status == '1' ){               
                                //if(row.tgl_keluar == null){
                                  var gapok = row.gaji_pokok;
                                  var tunjangan =parseFloat(row.t_jabatan) + parseFloat(row.t_makan) + parseFloat(row.tt_jkk_prs) + parseFloat(row.tt_jkm_prs) + parseFloat(row.tt_jht_prs) + parseFloat(row.tt_jks_prs) + parseFloat(row.tt_jp_prs) + parseFloat(row.t_transport) + parseFloat(row.tunjangan_lain_harian) + parseFloat(row.tunjangan_lain_bulanan);
                                  var potongan = parseFloat(row.tp_jkk_prs) + parseFloat(row.tp_jkm_prs) + parseFloat(row.tp_jht_prs) + parseFloat(row.tp_jks_prs) + parseFloat(row.tp_jks_kry) + parseFloat(row.tp_jht_kry) + parseFloat(row.tp_jp_prs) + parseFloat(row.tp_jp_kry) + parseFloat(row.pinjaman) +parseFloat(row.sp) + parseFloat(row.makan) + parseFloat(row.koperasi) + parseFloat(row.potongan_lain_harian) + parseFloat(row.potongan_lain_bulanan)  ;
                                  subTotal = parseFloat(row.gaji_pokok) + parseFloat(tunjangan) + parseFloat(row.lembur) - parseFloat(potongan);    
                                // }else{
                                //   var gapok =0;
                                //   var tunjangan =0;
                                //   var potongan = 0;
                                //   subTotal = 0;    
                                // }            

                                //debugger;
                               
                                $('#body2-mandor-sel-id').append(' <tr>'
                                          +'<td>'
                                              +'<input class="form-control" readonly="readonly"  style="width:150px;   " name="no_npk[]" value="'+row.no_npk+'">'
                                          +'</td>'
                                           +'<td>'
                                               +'<input class="form-control" readonly="readonly"  style="width:250px; " name="nama[]" value="'+row.nama+'">'
                                          +'</td>'
                                          +'<td>'
                                               +'<input class="form-control" readonly="readonly"  style="width:50px; " name="hk[]" value="'+row.hk+'">'
                                          +'</td>'
                                          +'<td>'
                                             +' <input class="form-control" readonly="readonly"  style="width:100px; text-align:right;" name="lokasi[]" value="'+number_format(gapok, 0, ',', '.' )+'">'
                                         +'</td>'                                     
                                         +' <td>'
                                              +'<input class="form-control" readonly="readonly" style="width:150px; text-align:right;"  name="tunjangan[]" value="'+number_format(tunjangan, 0, ',', '.' )+'">'
                                          +'</td>'
                                          +'<td>'
                                             +' <input class="form-control" readonly="readonly" style="width:100px; text-align:right;" name="potongan[]" value="'+number_format(potongan, 0, ',', '.' )+'">'
                                          +'</td>'    
                                          +'<td>'
                                             +' <input class="form-control" readonly="readonly" style="width:100px; text-align:right;" name="lembur[]" id="lembur" value="'+number_format(row.lembur, 0, ',', '.' )+'">'
                                          +'</td>'
                                          +'<td>'
                                             +' <input class="form-control currency detail"  style="width:100px; text-align:right;" name="uang_pisah[]" id="uang_pisah" value="0">'
                                          +'</td>'
                                          +'<td>'
                                             +' <input class="form-control currency detail"  style="width:100px; text-align:right;" name="uang_cuti[]" id="uang_cuti" value="0">'
                                          +'</td>'
                                          +'<td>'
                                             +' <input class="form-control" readonly="readonly" style="width:100px; text-align:right;" name="subtotal[]" id="subtotal" value="'+number_format(subTotal, 0, ',', '.' )+'">'
                                          +'</td>'                                                             
                                      +'</tr>');
                              }                           
                              total += subTotal;
                          }); 
                          //$('input[^="nilai_hk"]').autoNumeric('init', {aSep: '.', aDec: ','});
                          //$('#body-mandor-sel-id').html(html);
                         // $('#body2-mandor-sel-id').html(html2);
                          $('#jml').html("Jumlah Baris :"+j);
                          
                          $("#tutupBuku").removeAttr('disabled');
                          var total = Math.round(total);
                          $('#txtTotal').val(total);
                          $('#total').autoNumeric('set', total); 
                          loadDelimiter();
                          //autoNumeric();
                    
                      }else{
                        alert('Tidak ada transaksi aktifitas pada periode'+ periodeAwal +' s/d '+periodeAkhir);
                      }
                    }
                    $(".backdrop2").css("display","none");
                    $(".modals2").css("display","none");
                }
            }); 
        };
    });
    
  $("#tutupBuku ").click(function() {
    $(".backdrop").css("display","block");
    $(".modals").css("display","block");
    var url =$('#urlTB').val();  
    var site =$('#input-site-id').val();  
    var no_ba =$('#input-bahk-id').val();
    var tgl_ba =$('#input-tgl-ba').val(); 
    var periodeAwal =$('#periodeAwal').val(); 
    var periodeAkhir =$('#periodeAkhir').val(); 
    var lokasi = $('input[id^="optionlokasi2"]:checked').val();
    var status_gaji = $('input[id^="optionsRadiosInline"]:checked').val();
    data = "site="+site+"&no_ba="+no_ba+"&periodeAwal="+periodeAwal+"&periodeAkhir="+periodeAkhir+"&tgl_ba="+tgl_ba+"&lokasi="+lokasi+"&status_gaji="+status_gaji;
    jConfirm('Proses clossing akan dilakukan!...', 'Confirmation Dialog', function(r) {
      if(r){
      $.ajax({ 
          url: url,
          dataType: 'json', 
          data: data,
          type:'POST',
          success: function(out) 
          {   
        
              var output=out.output;
              if(output == 'empty') {
                 jAlert("Data tidak bisa di Clossing karena data belum disimpan...!","Warning");
              }else if (output == 'true') {
                jAlert("Tutup Buku Berhasil diproses...!","Warning");
              }else if (output == 'false') {
                jAlert("Tutup Buku gagal diproses...!","Warning");
              }else if (output == 'duplicate') {
                jAlert("Data transaksi sudah tutup buku...!","Warning");
              }else if (output == 'notsave') {
                jAlert("Cek data terlebih dahulu, terdapat data yang belum disimpan","Warning");
              }else if (output == 'not_approved') {
                jAlert("Data belum disetujui","Warning");
              }
              $(".backdrop").css("display","none");
              $(".modals").css("display","none");
          }  
      }); 
    } 
    });
    $(".backdrop").css("display","none");
    $(".modals").css("display","none");
  });
  
   $("a[id^='cetak-action']").click(function() {
    if($("#genBAHK").is(':enabled'))
    {
        alert('Simpan proses gaji terlebih dahulu...!');
        return false;

    }
      var url =$('#urlCetak').val();  
      var site_id = $('#input-site-id').val();
      var noBAHK = $('#input-bahk-id').val();
      var periodeAwal = $('#periodeAwal').val();
      var periodeAkhir = $('#periodeAkhir').val();
      var type = $(this).attr('name');
      var status1 = $('#optionsRadiosInline1').is(':checked');
      var status2 = $('#optionsRadiosInline2').is(':checked');

      if (status1 == true){
          status = '1';     
      }else{
          status = '2';
      }   
      periodeAwal = periodeAwal.replace(new RegExp("/", 'g'),"-");
      periodeAkhir = periodeAkhir.replace(new RegExp("/", 'g'),"-");    
      noBAHK = noBAHK.replace(new RegExp("/", 'g'),"_");
     
      var url = url+'/'+noBAHK+'/'+periodeAwal+'/'+periodeAkhir+'/'+status+'/'+type;
      window.open(url);
  });

   $(document).on('change',"input[id^='uang_']" ,function() {
        var gapok = $(this).closest("tr").children("td:eq(3)").find(':nth-child(1)').val().split('.').join("");;
        var tunjangan = $(this).closest("tr").children("td:eq(4)").find(':nth-child(1)').val().split('.').join("");;
        var potongan = $(this).closest("tr").children("td:eq(5)").find(':nth-child(1)').val().split('.').join("");;
        var lembur = $(this).closest("tr").children("td:eq(6)").find(':nth-child(1)').val().split('.').join("");;
        var uang_pisah = $(this).closest("tr").children("td:eq(7)").find(':nth-child(1)').val().split('.').join("");
        var uang_cuti = $(this).closest("tr").children("td:eq(8)").find(':nth-child(1)').val().split('.').join("");

        subtotal = parseFloat(gapok) + parseFloat(tunjangan) + parseFloat(lembur) + parseFloat(uang_pisah) + parseFloat(uang_cuti) - parseFloat(potongan) ;

        $(this).closest("tr").children("td:eq(9)").find(':nth-child(1)').val(number_format(subtotal, 0, ',', '.' ));
       calculate();
    });
});


function changeLabel(){
  var status = $('input[name=statusAktifitas]:checked').val();
  if(status=='1'){
      $(".lbl-td1").html('Diketahui');
      $(".lbl-td2").html('Disetujui');
      $(".lbl-td3").html('Diperiksa');
      $(".lbl-td4").html('Diperiksa');
      $(".lbl-td5").html('Dibuat');
  }else{
    $(".lbl-td1").html('Diketahui');
    $(".lbl-td2").html('Disetujui');
    $(".lbl-td3").html('Disetujui');
    $(".lbl-td4").html('Disetujui');
    $(".lbl-td5").html('Disetujui');
  }
}

function calculate(){
    var total = 0;

    $("input[id^='subtotal']").each(function(){
         total += parseFloat($(this).val().split('.').join(""));       
    });
   
    $('#total').autoNumeric('set',total);
    $('#txtTotal').val(total);

}



    
