<?php
function explode_time($time) { //explode time and convert into seconds
        $time = explode(':', $time);
        $time = $time[0] * 3600 + $time[1] * 60;
        return $time;
}

function second_to_hhmm($time) { //convert seconds to hh:mm
        $hour = floor($time / 3600);
        $minute = strval(floor(($time % 3600) / 60));
        if ($minute == 0) {
            $minute = "00";
        } else {
            $minute = $minute;
        }
        $time = $hour . ":" . $minute;
        return $time;
}

function masking_act($param){
    $kode = "";
    $string = str_split($param);
    if (strlen($param) == '0') {
      return '';
    }else if($param == '-'){
      return '-';
    }else{
      foreach ($string as $key => $value) {
          if ($key == 0 ) {
              $kode .= $value.'-';
          }else{
              if ($key+1 == 3 || $key+1 == 5 | $key+1 == 7) {
                  $kode .= $value.'-';
              }else{
                  $kode .= $value;
              }
          }
      }
      return $kode;
    }

}

function masking_perk($param){
    $kode = "";
    $string = str_split($param);
    if (strlen($param) == '0') {
      return '';
    }else if($param == '-'){
      return '-';
    }else{
      foreach ($string as $key => $value) {
          if ($key == 0 || $key == 1) {
              $kode .= $value.'-';
          }else{
              if ($key+1 == 4 || $key+1 == 6) {
                  $kode .= $value.'-';
              }else{
                  $kode .= $value;
              }
          }
      }
      return $kode;
    }
}

function terbilang($x) {
  $abil = array("", "SATU", "DUA", "TIGA", "EMPAT", "LIMA", "ENAM", "TUJUH", "DELAPAN", "SEMBILAN", "SEPULUH", "SEBELAS");
  if ($x < 12)
    return " " . $abil[$x];
  elseif ($x < 20)
    return Terbilang($x - 10) . "BELAS";
  elseif ($x < 100)
    return Terbilang($x / 10) . " PULUH" . Terbilang($x % 10);
  elseif ($x < 200)
    return " SERATUS" . Terbilang($x - 100);
  elseif ($x < 1000)
    return Terbilang($x / 100) . " RATUS" . Terbilang($x % 100);
  elseif ($x < 2000)
    return " SERIBU" . Terbilang($x - 1000);
  elseif ($x < 1000000)
    return Terbilang($x / 1000) . " RIBU" . Terbilang($x % 1000);
  elseif ($x < 1000000000)
    return Terbilang($x / 1000000) . " JUTA" . Terbilang($x % 1000000);
}

function dept_name($dept){
  if ($dept == '1') {
      $dept_name = 'TANAMAN';
  }else if ($dept == '2'){
      $dept_name = 'TEKNIK';
  }else if ($dept == '3'){
      $dept_name = 'UMUM';
  }else if ($dept == '4'){
      $dept_name = 'PABRIK';
  }else if ($dept == '5'){
      $dept_name = 'CSR';
  }
  return $dept_name;
}

function format_number($string){
  return number_format($string, 0 ,",", ".");
}

function format_date($string){
  $arr = explode('-',$string);
  return $arr[2].'/'.$arr[1].'/'.$arr[0];
}

function month_to_string($string){
  $bagian = array('Januari','Februari','Maret','April','Mei','Juni','Juli','Agustus','September','Oktober','November','Desember');
  $index = intval($string);
  return $bagian[$index-1];      
}

function calculate_day($date1,$date2){

    $d1 = explode('/', $date1);
    $d2 = explode('/', $date2);
    $tgl1 = $d1[2]."/".$d1[1]."/".$d1[0]; 
    $tgl2 = $d2[2]."/".$d2[1]."/".$d2[0];  

    $pecah1 = explode("/", $tgl1);
    $date1 = $pecah1[2];
    $month1 = $pecah1[1];
    $year1 = $pecah1[0];



    $pecah2 = explode("/", $tgl2);

    $date2 = $pecah2[2];

    $month2 = $pecah2[1];

    $year2 =  $pecah2[0];


    $jd1 = GregorianToJD($month1, $date1, $year1);

    $jd2 = GregorianToJD($month2, $date2, $year2);



    $selisih = $jd2 - $jd1 + 1;

    return $selisih;

  }

   function diff_hour($date_str){
    $time = strtotime($date_str);
    $y = date('Y',$time);
    $m = date('m',$time);
    $d = date('d',$time);
    $h = date('H',$time);
    $i = date('i',$time);
    $s = date('s',$time);


    
        // tentukan waktu tujuan
    $waktu_tujuan = mktime($h,$i,$s,$m,$d,$y);

    // tentukan waktu saat ini
    $waktu_sekarang = mktime(date("H"), date("i"), date("s"), date("m"), date("d"), date("Y"));
    // hitung selisih kedua waktu
    $selisih_waktu = $waktu_sekarang - $waktu_tujuan;

    // Untuk menghitung jumlah dalam satuan hari:
    $jumlah_menit = floor($selisih_waktu/60);



    return $jumlah_menit;
  }

?>