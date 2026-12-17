
$(document).ready(function() {

    loadDelimiter();
    loadNumber();
    $('.currency').autoNumeric('init', {mDec:'',aSep: '.', aDec: ','});

    $( "#bag_button" ).click(function() {
       showAllrow("tbl-sel-id-bag");
      $('#bagian-modal').modal('show'); 
    });
    $('#tbl-sel-id-bag tr').click(function (event) {
        var id = $(this).attr('id');
        var name = $(this).attr('attrname');

        if (typeof id !== "undefined") {
            $('#bagian').val($.trim(id));
            $('#bagian-modal').modal('hide');
             $('.modal').css('overflow-y','scroll');
        }
        var param   = $(this).attr('id');
    });

    $( "#pendidikan" ).click(function() {
       showAllrow("tbl-sel-pendidikan");
      $('#pendidikan-modal').modal('show'); 
    });

    $('#tbl-sel-id-pendidikan tr').click(function (event) {
        var id = $(this).attr('id');
        var name = $(this).attr('attrname');

        if (typeof id !== "undefined") {
            $('#pendidikan').val($.trim(id));
            $('#pendidikan-modal').modal('hide');
             $('.modal').css('overflow-y','scroll');
        }
        var param   = $(this).attr('id');
    });

  $( "#direktorat_button" ).click(function() {
       showAllrow("tbl-sel-id-direktorat");
      $('#direktorat-modal').modal('show'); 
    });
    $('#tbl-sel-id-direktorat tr').click(function (event) {
        var id = $(this).attr('id');
        var name = $(this).attr('attrname');

        if (typeof id !== "undefined") {
            $('#direktorat').val($.trim(id));
            $('#nama_direktorat').val($.trim(name));
            $('#direktorat-modal').modal('hide');
             $('.modal').css('overflow-y','scroll');
        }
        var param   = $(this).attr('id');
    });

    $( "#divisi_button" ).click(function() {
       showAllrow("tbl-sel-id-divisi");
      $('#divisi-modal').modal('show'); 
    });
    $('#tbl-sel-id-divisi tr').click(function (event) {
        var id = $(this).attr('id');
        var name = $(this).attr('attrname');

        if (typeof id !== "undefined") {
            $('#divisi').val($.trim(id));
            $('#nama_divisi').val($.trim(name));
            $('#divisi-modal').modal('hide');
             $('.modal').css('overflow-y','scroll');
        }
        var param   = $(this).attr('id');
    });

    $( "#kodebagian_button" ).click(function() {
       showAllrow("tbl-sel-id-kodebagian");
      $('#kodebagian-modal').modal('show'); 
    });
    $('#tbl-sel-id-kodebagian tr').click(function (event) {
        var id = $(this).attr('id');
        var name = $(this).attr('attrname');

        if (typeof id !== "undefined") {
            $('#kodebagian').val($.trim(id));
            $('#nama_kodebagian').val($.trim(name));
            $('#kodebagian-modal').modal('hide');
            $('.modal').css('overflow-y','scroll');
        }
        var param   = $(this).attr('id');
    });
    $( "#dept_button" ).click(function() {
       showAllrow("tbl-sel-id-dept");
      $('#dept-modal').modal('show'); 
    });

    $('#tbl-sel-id-dept tr').click(function (event) {
        var id = $(this).attr('id');
        var name = $(this).attr('attrname');

        if (typeof id !== "undefined") {
            $('#dept').val($.trim(id));
            $('#nama_dept').val($.trim(name));
            $('#dept-modal').modal('hide');
            $('.modal').css('overflow-y','scroll');
        }
        var param   = $(this).attr('id');
    });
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
          $("#imageBio").val('');
          $("#blok-key").hide();           
          $( ":link").removeAttr('disabled');
          $( ":input").removeAttr('disabled');
          $( ":button").removeAttr('disabled');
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



   // popup lokasi
    $( "#btn-sites" ).click(function() {
      showAllrow("tbl-sel-id");
        $('#kodept-modal').modal('show'); 
    });
    //event ketika lokasi dipilih
    $('#tbl-sel-id tr').click(function (event) {
      var id = $(this).attr('id');
      var name = $(this).attr('attrname');
      if (typeof id !== "undefined") {
          $('#input-site-id').val($.trim(id));
          $('#input-site-name').html("&nbsp;&nbsp;&nbsp; => "+$.trim(name));
          $('#kodept-modal').modal('hide');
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

    $("#tjkk").change(function(){

        var isi = this.value;
        $("#pjkk").val(isi);
    });

    $("#tjkm").change(function(){
        var isi = this.value;
        $("#pjkm").val(isi);
    });

     $("#tjht").change(function(){
        var isi = this.value;
        $("#pjht").val(isi);
    });

   $("#tjks").change(function(){
        var isi = this.value;
        $("#pjks").val(isi);
    });

   $("#tjp").change(function(){
        var isi = this.value;
        $("#pjp_prs").val(isi);
    });

 
    //munculkan form edit
   $(".editBio").click(function(){
 
        var url=$(this).attr('name');
        $.ajax({
        type:'POST',
        dataType: "json",
        url:  url,
        success:function(out) {   
          if (out[0]["flagbio"] == '2'){
            $("#blok-key").show();           
            $( ":link" ).attr('disabled','disabled');
            $( ":input" ).attr('disabled','disabled');
            $( ":button" ).attr('disabled','disabled');
            $( "#btn-modal" ).removeAttr('disabled');
            $( "#btnBatal" ).removeAttr('disabled');
            $( "#btnNew" ).removeAttr('disabled');
            $( "#tambah" ).removeAttr('disabled');
            $( ".close" ).removeAttr('disabled');
            $( ".search" ).removeAttr('disabled');
            $( "#search" ).removeAttr('disabled');

            // $( "#btn-pengalaman" ).removeAttr('disabled');
            // $( "#btn-fadd1" ).removeAttr('disabled');
            // $( "#btn-fclean1" ).removeAttr('disabled');
            // $( "#btn-fsave1" ).removeAttr('disabled');
            // $( "#btn-fdestroy1" ).removeAttr('disabled');
            $( ":checkbox" ).removeAttr('disabled');
            $( "#table-body :input" ).removeAttr('disabled');
          }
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
          $("#input-site-name").html("&nbsp;&nbsp;&nbsp;=> "+out[0]["nama_pt"]);       
          $("#npk").val(out[0]["no_npk"]);
          
          $("#ktp").val(out[0]["no_ktp"]);
          $("#nama").val(out[0]["nama"]);
          $("#alamat").val(out[0]["alamat_1_bio"]);
          $("#kota").val(out[0]["alamat_3"]);
          $("#propinsi").val(out[0]["alamat_4"]);
          $("#kodepos").val(out[0]["pos_home"]);
          $("#telepon").val(out[0]["telponuser"]);
          $("#hp").val(out[0]["hp"]);
          $("#email").val(out[0]["e_mail"]);
          $("#bagian").val(out[0]["bagian"]);
    		  $("#nama_jbtn").val(out[0]["nama_jabatan"]);
    		  $("#fakultas").val(out[0]["fakultas"]);
    		  $("#darah"+out[0]["gol_darah"]).attr('checked', true);
    		  $("#agama"+out[0]["agama"]).attr('checked', true);
          $("#tempatlahir").val(out[0]["tempat_lahir"]);
          $("#tgllahir").val(tgllahir);
          $("#tglmasuk").val(tglmasuk);
          $("#tglangkat").val(tglangkat);
          $("#tglkeluar").val(tglkeluar);
          $("#jeniskelamin"+out[0]["jenis_kelamin"]).attr('checked', true);
          $("#lokasi2"+out[0]["lokasi"]).attr('checked', true);
          $("#status_kawin"+out[0]["sts_kawin"]).attr('checked', true);
          $("#status_makan"+out[0]["sts_makan"]).attr('checked', true);
          $("#status"+out[0]["status_karyawan"]).attr('checked', true);
          $("#status_biodata" + ((out[0]["status_biodata"] || 'KARYAWAN').toUpperCase())).prop('checked', true);
          $("#status_jabatan"+out[0]["sts_jabatan"]).attr('checked', true);
          $("#mulaikontrak").val(awal_kontrak);
          $("#akhirkontrak").val(akhir_kontrak);      
          $("#pendidikan").val(out[0]["pendidikan"]);
          if(out[0]["kode_golongan"] ==''){
              golongan = '-';
          }else{
             golongan = out[0]["kode_golongan"] ;
          }
          $('#gol option[value='+golongan+']').attr('selected','selected');
             $("#npwp").val(out[0]["no_npwp"]);
          $("#pkp").val(pkp);
          $("#kodeposnpwp").val(out[0]["pos_npwp"]);
          $("#norek").val(out[0]["no_rekening"]);
          $("#bank").val(out[0]["nama_bank"]);
          $("#atasnama").val(out[0]["an_bank"]);
          $("#alamatnpwp").val(out[0]["al_npwp_1"]);
          $("#kotanpwp").val(out[0]["al_npwp_3"]);
          $("#propinsinpwp").val(out[0]["al_npwp_4"]);
          $("#statusaktifitas"+out[0]["status_gaji"]).prop('checked', true);

          $("#gapok").val(number_format(out[0]["gaji_pokok"],0,',','.'));
          $("#tjabatan").val(number_format(out[0]["t_jabatan"],0,',','.'));
          $("#tmakan").val(number_format(out[0]["t_makan"],0,',','.'));
          $("#tjks").val(out[0]["t_jks_prs"].replace('.', ','));
          $("#tjht").val(out[0]["t_jht_prs"].replace('.', ','));
          $("#tjkk").val(out[0]["t_jkk_prs"].replace('.', ','));
          $("#tjkm").val(out[0]["t_jkm_prs"].replace('.', ','));
          $("#tjp").val(out[0]["t_jp_prs"].replace('.', ','));
          $("#ppinjaman").val(number_format(out[0]["p_pinjaman"],0,',','.'));
          $("#tglpinjaman").val(tglpinjaman);
          $("#piuransp").val(number_format(out[0]["p_sp"],0,',','.'));
          $("#pkoperasi").val(number_format(out[0]["p_kop"],0,',','.'));
          $("#pmakan").val(number_format(out[0]["p_makan"],0,',','.'));
          $("#pjks").val(out[0]["p_jks_prs"].replace('.', ','));
          $("#pjht").val(out[0]["p_jht_prs"].replace('.', ','));
          $("#pjkk").val(out[0]["p_jkk_prs"].replace('.', ','));
          $("#pjkm").val(out[0]["p_jkm_prs"].replace('.', ','));
          $("#pjkskry").val(out[0]["p_jks_kry"].replace('.', ','));
          $("#pjhtkry").val(out[0]["p_jht_kry"].replace('.', ','));
		      $("#pjp_prs").val(out[0]["p_jp_prs"].replace('.', ','));
          $("#pjp_kry").val(out[0]["p_jp_kry"].replace('.', ','));
          $("#npkatasan").val(out[0]["npk_mandor"]);
          $("#transport").val((number_format(out[0]["t_transport"],0,',','.')));
          $("#status_transport"+out[0]["sts_transport"]).attr('checked', true);
          $("#direktorat").val(out[0]["direktorat"]);
          $("#divisi").val(out[0]["divisi"]);
          $("#nama_direktorat").val(out[0]["nama_direktorat"]);
          $("#nama_divisi").val(out[0]["nama_divisi"]);
          $("#dept").val(out[0]["kode_dept"]);
          $("#lokasi").val(out[0]["dept"]);
          $("#nama_lokasi").val(out[0]["nama_lokasi"]);
          $("#nama_jabatan").val(out[0]["nama_jabatan"]);
          $("#nama_dept").val(out[0]["nama_dept"]);
          $("#kodebagian").val(out[0]["kode_bagian"]);
          $("#nama_kodebagian").val(out[0]["nama_bagian"]);
          $("#tgl_direktorat").val(out[0]["tgldirektorat"]);
          $("#tgl_divisi").val(out[0]["tgldivisi"]);
          $("#tgl_dept").val(out[0]["tgldept"]);
          $("#tgl_jabatan").val(out[0]["tglbagian"]);

          if (out[0]["nama_mandor"] != null){
             $("#namaatasan").html(" ==> "+out[0]["nama_mandor"]);
          }
    
       
          if ((out[0]["foto"] != "") && (out[0]["foto"] != null)){
              $("#blah").attr('src', out[0]["foto"]);
              $("#imageBio").val(out[0]["foto"]);
          }
          $("#npk").attr("readonly","readonly");
          $("#genNPK").attr("disabled","disabled");
          $("#myModal").modal('show');
        }
      }); 
    });

 // simpan seluruh
    $("#btnSimpan").on("click", function() {  
      var npk = $("#npk").val();
      if (npk ==''){
        alert("NPK tidak boleh kosong");
	  }else{
        $('.form-submit').trigger('submit',['bio','','']);  
      }      
       
    });
    $("#tglmasuk").keydown(function (e) {
      var aksi = $("#aksi").val();
      if($.trim(aksi) != 'edit'){
        $("#npk").val('');
      }
    }); 

    
    $("#btnBatal").on("click", function() {        
        $("#blok-key").hide();           
        $( ":link" ).removeAttr('disabled','disabled');
        $( ":input" ).removeAttr('disabled','disabled');
        $( ":button" ).removeAttr('disabled','disabled');
    });

    $("#btnNew,#tambah").on("click", function() {  
   
        var fullDate = new Date()
        var twoDigitMonth = ((fullDate.getMonth().length+1) === 1)? (fullDate.getMonth()+1) : '0' + (fullDate.getMonth()+1);
        var currentDate = fullDate.getDate() + "/" + twoDigitMonth + "/" + fullDate.getFullYear(); 
        $("#blok-key").hide();           
        $( ":link" ).removeAttr('disabled','disabled');
        $( ":input" ).removeAttr('disabled','disabled');
        $( ":button" ).removeAttr('disabled','disabled');
        $("input[type='text']").val("");
        $("#input-site-name").html("");
        $("#input-site-id").val("");
        $(".number").val('0');
        $("#aksi").val('insert');
        $("#status_biodataKARYAWAN").prop('checked', true);
        $("#imageBio").val('');
        $("#blah").attr('src',$("#urlnoPic").val());
        $("#npk").removeAttr("readonly","readonly");
        $("#genNPK").removeAttr("disabled","disabled");
        // $("input[class='form-control date']").val(currentDate);
        // $("#tglkeluar").val('');
    });

});