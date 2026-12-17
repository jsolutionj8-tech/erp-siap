<?php
/**
 * Rekap daftar upah per mandor untuk satu BAHK (PDF).
 * Data: $baris (satu per mandor, lihat payroll->_cetakan_upah), $kolom, $status, $judul, $filter, $dicetak_oleh.
 */
$bulanan = $status == '1';
$lebar = $bulanan
	? array('hk' => 14, 'gpok' => 26, 'tunjangan' => 24, 'lembur' => 22, 'uang_pisah' => 22, 'uang_cuti' => 22, 'potongan_lain' => 24, 'bpjs' => 22, 'jumlah' => 27)
	: array('hk' => 13, 'nilai_hk' => 21, 'premi' => 19, 't_jabatan' => 16, 't_transport' => 14, 'puding' => 13, 't_makan' => 16, 'lembur' => 17,
		'pinalti' => 14, 'bpjs' => 17, 'p_kop' => 14, 'p_makan' => 15, 'p_pinjaman' => 15, 'jumlah' => 22);
$depan = PDFLaporan::LEBAR - array_sum($lebar); // No + NPK + Mandor + Orang

$info = array();
foreach ($filter as $label => $isi) $info[] = $label . ': ' . $isi;
$p = new PDFLaporan();
$p->SetTitle($judul);
$p->judul = $judul;
$p->info = implode('  |  ', $info);
$p->dicetakOleh = $dicetak_oleh;
$p->kol = array(array('No', 7, 'C'), array('Mandor', $depan - 18, 'L'), array('Orang', 11, 'R'));
$kel = array('' => $depan);
foreach ($kolom as $k => $d) {
	$p->kol[] = array($d[0], $lebar[$k], 'R');
	$kel[$d[1]] = (isset($kel[$d[1]]) ? $kel[$d[1]] : 0) + $lebar[$k];
}
foreach ($kel as $nama => $w) $p->kelompok[] = array($nama, $w);

$p->AddPage('L');
$total = array_fill_keys(array_keys($kolom), 0.0);
$orang = 0;
$sel = function ($b) use ($kolom) {
	$isi = array();
	foreach ($kolom as $k => $d) $isi[] = PDFLaporan::angka($b[$k], $d[2]);
	return $isi;
};
foreach ($baris as $i => $b) {
	$p->ruang(6);
	$nama = $b['nama_mandor'] != '' ? $b['nama_mandor'] : ($b['mandor'] != '' ? $b['mandor'] : 'Tanpa mandor');
	$p->baris(array_merge(array($i + 1, $nama, $b['orang']), $sel($b)), 6, '', $i % 2 ? array(247, 249, 248) : null);
	$orang += $b['orang'];
	foreach ($total as $k => $n) $total[$k] += $b[$k];
}
$p->ruang(36);
$p->baris(array_merge(array('', 'Total', $orang), $sel($total)), 7, 'B', array(231, 243, 236));
$p->tandaTangan($bulanan);
$p->Output('rekap_upah_mandor_' . date('Ymd_Hi') . '.pdf', 'I');
