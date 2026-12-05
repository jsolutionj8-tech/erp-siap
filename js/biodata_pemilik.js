$(document).ready(function() {
    loadDelimiter();
    $("#img2").hide();
    $("#img3").hide();
    $("#img4").hide();
    $("#img5").hide();
    $("#img6").hide();
    $("#img7").hide();
    $("#img8").hide();
      //image


    $("#btnSimpans").on("click", function() {
        var no_ktp = $("#no_ktp").val();
        if (no_ktp.length != 16) {
            jAlert('No KTP harus 16 digit','Warning');
            return false;             
        }else{
          EnabledDetail();
          enabledHeading();    
          $('#selectedRow').val('-1');
          $('.form-submit').trigger('submit',['returnHid','submit','']);   
        }
               

    });
    function readURL(input,queue) {
        if (input.files && input.files[0]) {
            var reader = new FileReader();
            
            reader.onload = function (e) {
                $('#blah'+queue).attr('src', e.target.result);
                 $("#imageBio"+queue).val(e.target.result);
            }
            
            reader.readAsDataURL(input.files[0]);
        }
    }
    
    $("button[id^='foto']").click(function(){
        var id = $(this).attr('queue');
        for (var i = 1; i <= 8; i++) {
            if (id == i){
                $("#img"+i).show();
            }else{
                $("#img"+i).hide();
            }
        };

    });
    $("input[id^='imgInp']").change(function(){
        var queue = $(this).attr('queue');
        readURL(this,queue);
    });

    $('#cetak-action').click(function() {
        if($("#no_ktp").val() == '')
        {
            alert('Simpan biodata terlebih dahulu');
            return false;
    
        }else{
            var no_ktp = $('#no_ktp').val();
            no_ktp = no_ktp.replace(new RegExp("/", 'g'),"_");
            var url =$("#urlCetak").val();
           
            var url = url+'/'+no_ktp;
            window.open(url);
        }
    });

    $(document).on('change',"#tgl_lahir" ,function() {

        var tgl_lahir = $("#tgl_lahir").val();
        var d = new Date();
        var  now = d.getDate()+'/'+(d.getMonth()+1)+'/'+d.getFullYear();
        var umur =datediff(tgl_lahir,now,'years');
        $("#umur").val(umur);
    });
});