<?php
/** Daftar Upah ke Excel. Data sama dengan versi PDF (lihat payroll->_laporan_upah). */
$x = $this->xlsx_sederhana;
// kunci => array(judul, lebar, gaya)
$kol = array('kode_pt' => array('Kode PT', 9, 0), 'mandor' => array('NPK Mandor', 13, 0), 'nama_mandor' => array('Mandor', 26, 0),
	'npk' => array('NPK', 13, 0), 'nama' => array('Nama', 28, 0));
if (isset($per_mandor)) {
	unset($kol['npk'], $kol['nama']);
	$kol['orang'] = array('Orang', 8, 2);
}
if ($rincian) {
	$kol += array('tanggal' => array('Tanggal', 11, 0), 'blok' => array('Blok', 11, 0), 'kode_aktivitas' => array('Kode Aktivitas', 14, 0),
		'pekerjaan' => array('Pekerjaan', 38, 0), 'hk' => array('HK', 7, 3), 'nilai_hk' => array('Nilai HK', 13, 2), 'fisik' => array('Hasil', 10, 3),
		'satuan' => array('Satuan', 8, 0), 'premi' => array('Premi', 12, 2), 't_jabatan' => array('T. Jabatan', 12, 2), 'puding' => array('Puding + Makan', 14, 2),
		'lembur' => array('Lembur', 12, 2), 'pinalti' => array('Pinalti', 11, 2), 'jumlah' => array('Jumlah Harian', 14, 2),
		'transport' => array('Transport (bulanan)', 18, 2), 'bpjs' => array('BPJS (bulanan)', 15, 2), 'no_skb' => array('No. SKB', 20, 0),
		'barcode' => array('Barcode', 14, 0), 'nama_barang' => array('Nama Barang', 28, 0), 'qty_barang' => array('Qty Barang', 11, 3), 'id_posting' => array('User Posting', 13, 0));
} else {
	foreach ($kolom as $k => $d) $kol[$k] = array($d[0], $k == 'hk' ? 8 : 14, $d[2] ? 3 : 2);
}
$info = array();
foreach ($filter as $label => $isi) $info[] = $label . ': ' . $isi;

$judulKolom = $gaya = $tebal = $lebar = $total = array();
foreach ($kol as $k => $d) {
	$judulKolom[] = $d[0];
	$lebar[] = $d[1];
	$gaya[] = $d[2];
	$tebal[] = $d[2] ? $d[2] + 4 : 5;
	$total[$k] = $d[2] && $k != 'fisik' && $k != 'qty_barang' ? 0.0 : ''; // satuan hasil dan barang berbeda-beda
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
$total['kode_pt'] = 'Total';
$x->baris($total, $tebal);
$x->kirim(($rincian ? 'rincian_upah_' : 'rekap_daftar_upah_') . date('Ymd_Hi') . '.xlsx', 'Daftar Upah');
