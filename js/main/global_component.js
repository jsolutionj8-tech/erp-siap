$(document).ready(function() {

  var table = $("#table-fixed").DataTable({
     "scrollY":"420px",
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
    table.columns.adjust();
  });

  $(document).on('change','#table-body :input:not([type="checkbox"])' ,function() {
    var i = $(this).closest('tr').attr('index');
    if (typeof i == 'undefined'){
      var i = $(this).closest('tr').attr('id');
    }

    var btn = 'btn-sync'+i;

    $('#'+btn).css("background-color","#CC0000");
    $('#'+btn).children(':eq(0)').css("display","");
    $('#'+btn).children(':eq(1)').css("display","none");
  });

  $(document).on('focusout','.datetime' ,function() {
    var date = $(this).val();
    var date_valid = date_validator(date);
    if (!date_valid) {
        var zero = new Padder(2);
        var d = new Date();
        var time = zero.pad(d.getDate()) + "/" + zero.pad(d.getMonth()+1) + "/" + d.getFullYear();
        
        $(this).val(time);
        jAlert('DateFormat tidak sesuai!','Warning');
        return false;
    }
  });
});

function Padder(len, pad) {
   if (len === undefined) {
      len = 1;
   }else if (pad === undefined) {
      pad = '0';
   }

   var pads = '';
   while (pads.length < len) {
      pads += pad;
   }

   this.pad = function (what) {
      var s = what.toString();
      return pads.substring(0, pads.length - s.length) + s;
   };
}

function update_lock(btn,flag){

    if (flag == 1) {
        $(btn).children(':eq(0)').css("display","");
        $(btn).children(':eq(1)').css("display","none");
        if (btn.indexOf('btn-sync') > 0){
         $(btn).css("background-color","#CC0000");
        }

        $(btn).closest('tr').find('input,button,textarea,select').removeAttr('disabled');
    }else{
        $(btn).children(':eq(0)').css("display","none");
        $(btn).children(':eq(1)').css("display","");

        if (btn.indexOf('btn-sync')>0) {
         $(btn).css("background-color","#009900");
        }
        $(btn).closest('tr').find('input,button,textarea,select').not('input[id^="chk-box"]').attr('disabled','disabled');
    }
}

function update_notlock(btn,flag){
    if (flag == 1) {
        $(btn).children(':eq(0)').css("display","");
        $(btn).children(':eq(1)').css("display","none");
        $(btn).css("background-color","#CC0000");
    }else{
        $(btn).children(':eq(0)').css("display","none");
        $(btn).children(':eq(1)').css("display","");
        $(btn).css("background-color","#009900");
    }
}

function next_lock(btn,flag){
    if (flag == '1') {
        $(btn).closest('tr').next().find('input,button').removeAttr('disabled');
    }else{
        $(btn).closest('tr').next().find('input,button').not('input[id^="chk-box"]').attr('disabled','disabled');
    }
}

function component_validation(coloumn){
   var toReturn;

   var err = {'kode_pt': 'Kode PT', 'kode_jenis': 'Kode Jenis', 'kode_spb': 'Nomer SPB', 'kode_sk': 'Nomer SK', 
              'kode_departemen': 'Kode OJT/Departemen','kode_pengobatan': 'Kode Pengobatan', 'kode_skb' : 'Kode SKB'
              ,'kode_npk': 'NPK','kode_golongan': 'Golongan', 'no_transaksi' : 'No Transaksi', 'tgl_surat' : 'Tanggal Transaksi', 'kode_surat' : 'Kode Surat'
              , 'nama_satuan' : 'Satuan', 'kode_lokasi' : 'Lokasi', 'kode_tm' : 'TM', 'kode_akt' : 'Kode Aktivitas', 'bulan' : 'Bulan', 'tahun' : 'Tahun', 'jenis_akt' : 'Jenis Aktivitas','kode_transaksi' : 'No Transaksi'
              ,'kode_ppb' : 'No PPB','kode_pr' : 'No PR','kode_so' : 'No SO','kode_do' : 'No DO','kode_sj' : 'No SJ','kode_mandor' : 'Mandor','Statusnya':'Status','afdelling':'Afdelling'
              ,'kode_suplier1':'Kode supplier pertama'};

   $.each(coloumn, function(i,col){
      var value = $('#'+col).val();
      if(col != 'no_adj'){
          if ((value == "" && value.length == 0) || value == "-") {
             toReturn = false;
             jAlert("Input "+err[col.replace(/\d+/g, '')]+" tidak boleh kosong!","WARNING");
             return false;
          }
      }
   });

    if (toReturn == false) {
      return false;
    }else{
      return true;
    }
}

function checkbox_validation(method){
  var blockKey = $('#blok-key').css('display');
  if (typeof blockKey === 'undefined') {
    var checkCount = $('input[id^="chk-box"]:checked').length;
    if (checkCount > 0) {
      var status = $('input[id^="chk-box"]:checked').closest('tr').find('p[id^="sync"]').css('display');
      if (status == 'none' && method == 'hapus') {
        jAlert("Batal simpan terlebih dahulu",'WARNING');
        return false;
      }else{
        $(".form-submit :input").removeAttr('disabled'); 
        return true;
      }   
    }else{
      jAlert('Tidak ada data yang dipilih','WARNING');
      return false;
    }
  }else{
    $(".form-submit :input").removeAttr('disabled');
  }
}

function IsNumeric(input){
    var RE = /^-{0,1}\d*\,{0,1}\d+$/;
    return (RE.test(input));
}


function datediff(start,end) {
  var start = new Date(parseDMY(start));
  var end = new Date(parseDMY(end));
  var diff = new Date(end-start);
  return parseInt(diff/1000/60/60/24)+1;
}

function parseDMY(value) {
    var date = value.split("/");
    var d = parseInt(date[0], 10),
        m = parseInt(date[1], 10),
        y = parseInt(date[2], 10);
    return new Date(y, m - 1, d);
}

function date_validator(str){
  var zero = new Padder(2);
  var d = new Date(parseDMY(str));
  return str === zero.pad(d.getDate())+'/'+zero.pad(d.getMonth()+1)+'/'+d.getFullYear();
}

function reset_date(){
    var zero = new Padder(2);
    var d = new Date();
    var time = zero.pad(d.getDate()) + "/" + zero.pad(d.getMonth()+1) + "/" + d.getFullYear();
    $('#tgl_register').val(time);
}

function check_detail(){
    var toReturn;

    var len = $('#table-body tr').length;
    // var $nonempty = $('#table-body tr:first').find('.primary-key').filter(function() {
    //     return this.value != ''
    // });

    // if (len > 1 || ($nonempty.val() != "" && $nonempty.val() != '-')) {
    //     jAlert("HAPUS DETAIL TERLEBIH DAHULU","Warning");
    //     return false;
    //     toReturn = false;
    // }

    $('#table-body tr:first').find('.primary-key').filter(function() {

      if (($(this).val() != "" && $(this).val() != '-')) {
          jAlert("HAPUS DETAIL TERLEBIH DAHULU","Warning");
          toReturn = false;
          return false;
      }
    });

    if (toReturn == false) {
        return false;
    }else{
        return true;
    }
}

function calculate_hour(hour1,hour2) {
  var d = new Date();
  var  now = (d.getMonth()+1)+'/'+d.getDate()+'/'+d.getFullYear();
  var start_actual_time  =  now+" "+$('#'+hour2).val();
  var end_actual_time    =  now+" "+$('#'+hour1).val();

  start_actual_time = new Date(start_actual_time);
  end_actual_time = new Date(end_actual_time);

  var diff = end_actual_time - start_actual_time;

  var diffSeconds = diff/1000;
  var HH = Math.floor(diffSeconds/3600);
  var MM = Math.floor(diffSeconds%3600)/60;

  var formatted = ((HH < 10)?("0" + HH):HH) + ":" + ((MM < 10)?("0" + MM):MM);

  return formatted;
}

