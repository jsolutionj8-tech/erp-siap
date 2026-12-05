<?php

Class Global_model extends CI_Model {

    public function dateDiff($awal){
      // $hitunghari["awal"] = $awal;
      // $hitunghari["akhir"] = date("d-m-Y");
      // $lahir = $hitunghari["awal"];
      // $selisih = (strtotime ($hitunghari["akhir"]) - strtotime ($lahir));
      // $hitunghari['tahun'] = floor ($selisih / 31536000);
      // $hitunghari['bulan'] = floor (($selisih % 31536000) / 2592000);
      // return $hitunghari;


      	$date1 = $awal;
		$date2 = date("Y-m-d");

		$diff = abs(strtotime($date2) - strtotime($date1));

		$hitunghari['tahun'] = floor($diff / (365*60*60*24));
		$hitunghari['bulan'] =floor(($diff - $hitunghari['tahun'] * 365*60*60*24) / (30*60*60*24));
		$hitunghari['hari'] = floor(($diff - $hitunghari['tahun'] * 365*60*60*24 - $hitunghari['bulan']*30*60*60*24)/ (60*60*24));

		return $hitunghari;
    }
}
?>