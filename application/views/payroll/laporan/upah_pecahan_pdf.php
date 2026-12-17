<?php
/**
 * Pecahan uang per karyawan (PDF), satu kemandoran per halaman baru, ditutup ringkasan kebutuhan uang tunai.
 * Data: $baris dari laporan_payroll_model->baris_upah, $status, $judul, $filter, $dicetak_oleh.
 */
$pecahan = array(100000, 50000, 20000, 10000, 5000, 2000, 1000, 500, 100);
$pecah = function ($jumlah) use ($pecahan) {
	$sisa = max(0, (int) round($jumlah));
	$isi = array();
	foreach ($pecahan as $n) {
		$isi[] = intdiv($sisa, $n);
		$sisa %= $n;
	}
	$isi[] = $sisa;
	return $isi;
};
$tulis = function ($isi) {
	return array_map(function ($n) { return $n == 0 ? '-' : PDFLaporan::angka($n); }, $isi);
};

$info = array();
foreach ($filter as $label => $isi) $info[] = $label . ': ' . $isi;
$p = new PDFLaporan();
$p->SetTitle($judul);
$p->judul = $judul;
$p->info = implode('  |  ', $info);
$p->dicetakOleh = $dicetak_oleh;
$p->kol = array(array('No', 10, 'C'), array('NPK', 22, 'C'), array('Nama', 62, 'L'), array('HK', 14, 'R'), array('Jumlah (Rp)', 29, 'R'));
foreach ($pecahan as $n) $p->kol[] = array(PDFLaporan::angka($n), 15, 'R');
$p->kol[] = array('Sisa', 13, 'R');
$p->kelompok = array(array('', 137), array('Lembar / keping', 135), array('< 100', 13));

$mandor = array();
foreach ($baris as $b) $mandor[$b['kode_pt'] . '|' . $b['mandor']][] = $b;
$kosong = array_fill(0, count($pecahan) + 1, 0);
$ringkas = array();
foreach ($mandor as $orang) {
	$nama = 'Kemandoran: ' . ($orang[0]['nama_mandor'] != '' ? $orang[0]['nama_mandor'] : 'tanpa nama') . ' (' . ($orang[0]['mandor'] != '' ? $orang[0]['mandor'] : '-') . ')';
	$p->grup = '';
	$p->AddPage('L');
	$p->barisGrup($nama, count($orang) . ' orang ');
	$p->grup = $nama;
	$t = array('hk' => 0, 'jumlah' => 0, 'isi' => $kosong, 'b' => $orang[0], 'n' => count($orang));
	foreach ($orang as $i => $b) {
		$p->ruang(6);
		$isi = $pecah($b['jumlah']);
		$p->baris(array_merge(array($i + 1, $b['npk'], $b['nama'], PDFLaporan::angka($b['hk'], 1), PDFLaporan::angka($b['jumlah'])), $tulis($isi)), 6, '', $i % 2 ? array(247, 249, 248) : null);
		$t['hk'] += $b['hk'];
		$t['jumlah'] += $b['jumlah'];
		foreach ($isi as $k => $n) $t['isi'][$k] += $n;
	}
	$p->ruang(36);
	$p->baris(array_merge(array('', '', 'Total', PDFLaporan::angka($t['hk'], 1), PDFLaporan::angka($t['jumlah'])), $tulis($t['isi'])), 7, 'B', array(231, 243, 236));
	$p->tandaTangan($status == '1');
	$ringkas[] = $t;
}

// ---- ringkasan ----
$p->grup = '';
$p->judul = $judul . ' - Ringkasan';
$p->kol[1][0] = 'NPK Mandor';
$p->kol[2][0] = 'Kemandoran';
$p->AddPage('L');
$total = array('hk' => 0, 'jumlah' => 0, 'isi' => $kosong);
foreach ($ringkas as $i => $t) {
	$p->ruang(6);
	$nama = ($t['b']['nama_mandor'] != '' ? $t['b']['nama_mandor'] : '-') . ' (' . $t['n'] . ' orang)';
	$p->baris(array_merge(array($i + 1, $t['b']['mandor'], $nama, PDFLaporan::angka($t['hk'], 1), PDFLaporan::angka($t['jumlah'])), $tulis($t['isi'])), 6, '', $i % 2 ? array(247, 249, 248) : null);
	$total['hk'] += $t['hk'];
	$total['jumlah'] += $t['jumlah'];
	foreach ($t['isi'] as $k => $n) $total['isi'][$k] += $n;
}
$p->ruang(7);
$p->baris(array_merge(array('', '', 'Total', PDFLaporan::angka($total['hk'], 1), PDFLaporan::angka($total['jumlah'])), $tulis($total['isi'])), 7, 'B', array(231, 243, 236));

// uang tunai yang harus disiapkan
$p->kol = $p->kelompok = array();
$p->ruang(12 + 6 * (count($pecahan) + 3));
$y = $p->GetY() + 6;
$sel = function ($y, $isi, $gaya, $latar, $warna) use ($p) {
	$p->SetFont('helvetica', $gaya, 8);
	$p->SetTextColor($warna[0], $warna[1], $warna[2]);
	if ($latar) $p->SetFillColor($latar[0], $latar[1], $latar[2]);
	$p->SetXY(6, $y);
	foreach (array(50, 35, 45) as $i => $w) $p->Cell($w, 6, $isi[$i], 0, 0, $i ? 'R' : 'L', $latar ? 1 : 0);
};
$gelap = array(31, 42, 36);
$sel($y, array('Uang tunai yang disiapkan', 'Lembar / keping', 'Nilai (Rp)'), 'B', array(31, 107, 69), array(255, 255, 255));
$nilai = 0;
foreach ($pecahan as $i => $n) {
	$nilai += $total['isi'][$i] * $n;
	$sel($y += 6, array('Pecahan ' . PDFLaporan::angka($n), PDFLaporan::angka($total['isi'][$i]), PDFLaporan::angka($total['isi'][$i] * $n)), '', null, $gelap);
}
$sisa = end($total['isi']);
$sel($y += 6, array('Sisa di bawah Rp100', '', PDFLaporan::angka($sisa)), '', null, $gelap);
$sel($y += 6, array('Total', '', PDFLaporan::angka($nilai + $sisa)), 'B', array(231, 243, 236), $gelap);

$p->Output('pecahan_uang_' . date('Ymd_Hi') . '.pdf', 'I');
