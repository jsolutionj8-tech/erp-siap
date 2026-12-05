
$(document).ready(function() {

  <!-- start kebutuhan biodata -->
  //event ketika close modal
  $('#myModal').on('hidden.bs.modal', function () {
    // do something…
    $("input[type='text']").val("");
          $("input[type='input']").val("");
          $(".select").val("-");
          $(".text").val("");
          $(".number").val("0");
          var fullDate = new Date();
          var twoDigitMonth = ((fullDate.getMonth().length+1) === 1)? (fullDate.getMonth()+1) : '0' + (fullDate.getMonth()+1);
          var currentDate = fullDate.getDate() + "/" + twoDigitMonth + "/" + fullDate.getFullYear();
          $(".date").val(currentDate);
          $("#blah").attr('src',$("#urlnoPic").val());
          $("#aksi").val('insert');
    })

   // label mask date
   $("#mulaikontrak").mask("99/99/9999",{placeholder:"dd/mm/yyyy"});
   $("#akhirkontrak").mask("99/99/9999",{placeholder:"dd/mm/yyyy"});
   $("#tgllahir").mask("99/99/9999",{placeholder:"dd/mm/yyyy"});
   $("#pkp").mask("99/99/9999",{placeholder:"dd/mm/yyyy"});
   $("#tglmasuk").mask("99/99/9999",{placeholder:"dd/mm/yyyy"});
   $("#tglangkat").mask("99/99/9999",{placeholder:"dd/mm/yyyy"});
   $("#tglkeluar").mask("99/99/9999",{placeholder:"dd/mm/yyyy"});
   $("#tglpinjaman").mask("99/99/9999",{placeholder:"dd/mm/yyyy"});

   //generate npk
   $("#genNPK").click(function(){
      var tglmasuk = $("#tglmasuk").val();
      substryear = tglmasuk.substring(8,10)
      substrmonth =  tglmasuk.substring(3,5)

      var genYear = substryear +""+substrmonth;
      //alert(genYear);
      var url = $("#urlGen").val();
      var data = 'firstSTR='+ genYear;
      $.ajax({
        type:'POST',
        dataType: "json",
        url:  url,
        data: data,
        success:function(out) {
          var npk=out.npk;
          $("#npk").val(npk);
        }
      });

      
    });

   //only number allowed
   $(".number").keydown(function (e) {
        // Allow: backspace, delete, tab, escape, enter and .
        if ($.inArray(e.keyCode, [46, 8, 9, 27, 13, 110, 190]) !== -1 ||
             // Allow: Ctrl+A
            (e.keyCode == 65 && e.ctrlKey === true) || 
             // Allow: home, end, left, right
            (e.keyCode >= 35 && e.keyCode <= 39)) {
                 // let it happen, don't do anything
                 return;
        }
        // Ensure that it is a number and stop the keypress
        if ((e.shiftKey || (e.keyCode < 48 || e.keyCode > 57)) && (e.keyCode < 96 || e.keyCode > 105)) {
            e.preventDefault();
        }
    });

   // popup lokasi
    $( "#input-site-id" ).click(function() {
        $('#global-modal').modal('show'); 
    });
    //event ketika lokasi dipilih
    $('#tbl-sel-id tr').click(function (event) {
      var id = $(this).attr('id');
      var name = $(this).attr('attrname');
      if (typeof id !== "undefined") {
          $('#input-site-id').val($.trim(id));
          $('#input-site-name').html("=> "+$.trim(name));
          $('#global-modal').modal('hide');
          $('.modal').css('overflow-y','scroll');
          //$('#myModal').modal('show');
      }
    });

    //image
    function readURL(input) {
        if (input.files && input.files[0]) {
            var reader = new FileReader();
            
            reader.onload = function (e) {
                $('#blah').attr('src', e.target.result);
                $("#imageBio").val(e.target.result);
            }
            
            reader.readAsDataURL(input.files[0]);
        }
    }
    
    $("#imgInp").change(function(){
        readURL(this);
    });

    function convertDate(dateStr){
      if (dateStr !=null){
        year = dateStr.substr(0,4);
        month = dateStr.substr(5,2);
        date = dateStr.substr(8,2);
        return date+"/"+month+"/"+year;
      }else{
        conDate = "";
        return conDate;
      }
    }
    //munculkan form edit
   $(".editBio").click(function(){
 
        var url=$(this).attr('name');
        $.ajax({
        type:'POST',
        dataType: "json",
        url:  url,
        success:function(out) {   
          tglmasuk = convertDate(out[0]["tgl_masuk"]);    
          tglangkat = convertDate(out[0]["tgl_angkat"]);    
          tglkeluar = convertDate(out[0]["tgl_keluar"]);  
          awal_kontrak = convertDate(out[0]["awal_kontrak"]);  
          akhir_kontrak = convertDate(out[0]["akhir_kontrak"]);  
          pkp = convertDate(out[0]["tgl_npwp"]);
          tgllahir = convertDate(out[0]["tgl_lahir"]);
          tglpinjaman = convertDate(out[0]["sd_pinjaman"]);
          
          $("#aksi").val('edit');
          $("#input-site-id").val(out[0]["kode_pt"]); 
          $("#npk").val(out[0]["no_npk"]);
          $("#dept"+out[0]["kode_dept"]).attr('checked', true);
          $("#ktp").val(out[0]["no_ktp"]);
          $("#nama").val(out[0]["nama"]);
          $("#alamat").val(out[0]["alamat_1"]);
          $("#kota").val(out[0]["alamat_3"]);
          $("#propinsi").val(out[0]["alamat_4"]);
          $("#kodepos").val(out[0]["pos_home"]);
          $("#telepon").val(out[0]["telpon"]);
          $("#hp").val(out[0]["hp"]);
          $("#email").val(out[0]["e_mail"]);
          $("#bagian").val(out[0]["bagian"]);
          $("#tempat_lahir").val(out[0]["tempat_lahir"]);
          $("#tgllahir").val(tgllahir);
          $("#tglmasuk").val(tglmasuk);
          $("#tglangkat").val(tglangkat);
          $("#tglkeluar").val(tglkeluar);
          $("#jeniskelamin"+out[0]["jenis_kelamin"]).attr('checked', true);
          $("#status"+out[0]["status_karyawan"]).attr('checked', true);
          $("#mulaikontrak").val(awal_kontrak);
          $("#akhirkontrak").val(akhir_kontrak);      
          $("#pendidikan"+[0]["pendidikan"]).attr('checked', true);
          $("#gol").val([0]["golongan"]);
          $("#npwp").val(out[0]["no_npwp"]);
          $("#pkp").val(pkp);
          $("#kodeposnpwp").val(out[0]["pos_npwp"]);
          $("#norek").val(out[0]["no_rekening"]);
          $("#bank").val(out[0]["nama_bank"]);
          $("#atasnama").val(out[0]["an_bank"]);
          $("#alamatnpwp").val(out[0]["al_npwp_1"]);
          $("#kotanpwp").val(out[0]["al_npwp_3"]);
          $("#propinsinpwp").val(out[0]["al_npwp_4"]);
          $("#statusaktifitas"+out[0]["status_gaji"]);
          $("#gapok").val(out[0]["gaji_pokok"]);
          $("#tjabatan").val(out[0]["t_jabatan"]);
          $("#tmakan").val(out[0]["t_makan"]);
          $("#tjmkk").val(out[0]["t_jmkk"]);
          $("#tjht").val(out[0]["t_jht"]);
          $("#ppinjaman").val(out[0]["p_pinjaman"]);
          $("#tglpinjaman").val(tglpinjaman);
          $("#piuransp").val(out[0]["p_sp"]);
          $("#pkoperasi").val(out[0]["p_kop"]);
          $("#pmakan").val(out[0]["p_makan"]);
          $("#pjmkk").val(out[0]["p_jmkk"]);
          $("#pjht").val(out[0]["p_jht"]);
       
          if ((out[0]["foto"] != "") && (out[0]["foto"] != null)){
              $("#blah").attr('src', out[0]["foto"]);
              $("#imgBio").val(out[0]["foto"]);
          }
          
          $("#myModal").modal('show');
        }
      }); 
    });
    <!-- end kebutuhan biodata -->

});