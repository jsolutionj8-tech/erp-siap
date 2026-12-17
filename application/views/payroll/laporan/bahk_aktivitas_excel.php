<?php
/** Aktivitas per BAHK ke Excel. Data sama dengan bahk_aktivitas_pdf.php. */
$x = $this->xlsx_sederhana;
$kol = array('afdeling' => array('Afdeling', 10, 0), 'kode' => array('Kode Aktivitas', 14, 0), 'pekerjaan' => array('Pekerjaan', 42, 0));
if ($rinci) $kol += array('blok' => array('Blok', 12, 0), 'satuan' => array('Satuan', 8, 0));
foreach ($kolom as $k => $d) $kol[$k] = array(trim($d[3] . ' ' . $d[0]), $d[3] != '' ? 26 : 14, $d[2] ? 3 : 2);
$info = array();
foreach ($filter as $label => $isi) $info[] = $label . ': ' . $isi;

$judulKolom = $gaya = $tebal = $lebar = $total = array();
foreach ($kol as $k => $d) {
	$judulKolom[] = $d[0];
	$lebar[] = $d[1];
	$gaya[] = $d[2];
	$tebal[] = $d[2] ? $d[2] + 4 : 5;
	$total[$k] = $d[2] ? 0.0 : '';
}
$x->mulai($lebar, 4);
$x->baris(array($judul), 4);
$x->baris(array(implode('  |  ', $info)));
$x->baris(array('Dibuat ' . date('d/m/Y H:i') . ' oleh ' . $dicetak_oleh));
$x->baris($judulKolom, 1);
foreach ($baris as $b) {
	$isi = array();
	foreach ($kol as $k => $d) {
		$isi[] = $b[$k];
		if ($total[$k] !== '') $total[$k] += $b[$k];
	}
	$x->baris($isi, $gaya);
}
$total['afdeling'] = 'Total';
$x->baris($total, $tebal);
$x->kirim('aktivitas_bahk_' . date('Ymd_Hi') . '.xlsx', 'Aktivitas BAHK');
