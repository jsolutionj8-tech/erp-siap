<?php
/**
 * Rekap Daftar Upah (PDF). Satu kemandoran mulai di halaman baru karena lembarnya ditandatangani per kemandoran.
 * Data: $baris, $kolom, $status, $judul, $filter, $dicetak_oleh (lihat payroll->_laporan_upah).
 */
$bulanan = $status == '1';
$lebar = $bulanan
	? array('hk' => 12, 'gpok' => 25, 'tunjangan' => 24, 'lembur' => 22, 'uang_pisah' => 22, 'uang_cuti' => 22, 'potongan_lain' => 24, 'bpjs' => 21, 'jumlah' => 26)
	: array('hk' => 9, 'nilai_hk' => 18, 'premi' => 16, 't_jabatan' => 14, 't_transport' => 13, 'puding' => 13, 't_makan' => 13, 'lembur' => 14,
		'pinalti' => 12, 'bpjs' => 14, 'p_kop' => 13, 'p_makan' => 14, 'p_pinjaman' => 13, 'jumlah' => 19);
$depan = $bulanan ? 59 : 62; // No + NPK + Nama

$info = array();
foreach ($filter as $label => $isi) $info[] = $label . ': ' . $isi;

$p = new PDFLaporan();
$p->SetTitle($judul);
$p->judul = $judul;
$p->info = implode('  |  ', $info);
$p->dicetakOleh = $dicetak_oleh;
$p->kol = array(array('No', 8, 'C'), array('NPK', 18, 'C'), array('Nama', $depan - 26, 'L'));
$kel = array('' => $depan);
foreach ($kolom as $k => $d) {
	$p->kol[] = array($d[0], $lebar[$k], 'R');
	$kel[$d[1]] = (isset($kel[$d[1]]) ? $kel[$d[1]] : 0) + $lebar[$k];
}
$ttd = PDFLaporan::LEBAR - $depan - array_sum($lebar);
$p->kol[] = array('Tanda Tangan', $ttd, 'C');
foreach ($kel as $nama => $w) $p->kelompok[] = array($nama, $w);
$p->kelompok[] = array('', $ttd);

$nol = array_fill_keys(array_keys($kolom), 0.0);
$mandor = array();
$total = $nol;
$orang = array();
foreach ($baris as $b) {
	$g = $b['kode_pt'] . '|' . $b['mandor'];
	if (!isset($mandor[$g])) $mandor[$g] = array('baris' => array(), 'total' => $nol, 'nama' => $b['nama_mandor'], 'npk' => $b['mandor']);
	$mandor[$g]['baris'][] = $b;
	foreach ($kolom as $k => $d) {
		$mandor[$g]['total'][$k] += $b[$k];
		$total[$k] += $b[$k];
	}
	$orang[$b['npk']] = true;
}

$sel = function ($b) use ($kolom) {
	$isi = array();
	foreach ($kolom as $k => $d) $isi[] = PDFLaporan::angka($b[$k], $d[2]);
	return $isi;
};

foreach ($mandor as $m) {
	$nama = 'Kemandoran: ' . ($m['nama'] != '' ? $m['nama'] : 'tanpa nama') . ' (' . ($m['npk'] != '' ? $m['npk'] : '-') . ')';
	$p->grup = '';
	$p->AddPage('L');
	$p->barisGrup($nama, count($m['baris']) . ' orang ');
	$p->grup = $nama;
	foreach ($m['baris'] as $i => $b) {
		$p->ruang(8);
		$no = $i + 1;
		$p->baris(array_merge(array($no, $b['npk'], $b['nama']), $sel($b), array('')), 8);
		// nomor tanda tangan selang-seling kiri dan kanan supaya tidak bertumpuk
		$p->SetFont('helvetica', '', 6.5);
		$p->SetTextColor(91, 106, 98);
		$p->SetXY(291 - $ttd + ($no % 2 ? 1 : $ttd / 2), $p->GetY() - 5);
		$p->Cell($ttd / 2, 5, $no . ' ...............', 0, 0, 'L');
		$p->SetXY(6, $p->GetY() + 5);
		$p->garis();
	}
	$p->ruang(37); // total + kotak tanda tangan tetap satu halaman
	$p->baris(array_merge(array('', '', 'Total'), $sel($m['total']), array('')), 7, 'B', array(231, 243, 236));
	$p->tandaTangan($bulanan);
}

// ---- halaman ringkasan ----
$p->kol = array(array('No', 10, 'C'), array('NPK Mandor', 26, 'C'), array('Kemandoran', 79, 'L'), array('Orang', 20, 'R'), array('HK', 25, 'R'),
	array('Pendapatan', 42, 'R'), array('Potongan', 41, 'R'), array('Jumlah Diterima', 42, 'R'));
$p->kelompok = array();
$p->grup = '';
$p->judul = $judul . ' - Ringkasan';
$p->ukuran = 8;
$p->AddPage('L');
$bagi = function ($t) use ($kolom) {
	$r = array('Pendapatan' => 0, 'Potongan' => 0);
	foreach ($kolom as $k => $d) if (isset($r[$d[1]])) $r[$d[1]] += $t[$k];
	return $r;
};
$no = 0;
foreach ($mandor as $m) {
	$p->ruang(6);
	$r = $bagi($m['total']);
	$no++;
	$p->baris(array($no, $m['npk'], $m['nama'] != '' ? $m['nama'] : '-', count($m['baris']), PDFLaporan::angka($m['total']['hk'], 1),
		PDFLaporan::angka($r['Pendapatan']), PDFLaporan::angka($r['Potongan']), PDFLaporan::angka($m['total']['jumlah'])), 6, '', $no % 2 ? null : array(247, 249, 248));
}
$r = $bagi($total);
$p->ruang(7);
$p->baris(array('', '', 'Total (' . count($orang) . ' orang)', count($baris), PDFLaporan::angka($total['hk'], 1), PDFLaporan::angka($r['Pendapatan']),
	PDFLaporan::angka($r['Potongan']), PDFLaporan::angka($total['jumlah'])), 7, 'B', array(231, 243, 236));

// rincian komponen, pendapatan dan potongan berdampingan
$p->kol = array();
$p->ruang(66);
$kotak = function ($x, $y, $judulKotak, $isi, $totalKotak) use ($p) {
	$p->SetXY($x, $y);
	$p->SetFillColor(31, 107, 69);
	$p->SetTextColor(255, 255, 255);
	$p->SetFont('helvetica', 'B', 8);
	$p->Cell(90, 6, $judulKotak, 0, 0, 'L', 1);
	$p->SetTextColor(31, 42, 36);
	$p->SetFillColor(231, 243, 236);
	$isi['Total ' . strtolower($judulKotak)] = $totalKotak;
	$n = count($isi);
	foreach ($isi as $label => $nilai) {
		$y += 6;
		$n--;
		$p->SetFont('helvetica', $n ? '' : 'B', 8);
		$p->SetXY($x, $y);
		$p->Cell(50, 6, $label, 0, 0, 'L', $n ? 0 : 1);
		$p->Cell(40, 6, PDFLaporan::angka($nilai), 0, 0, 'R', $n ? 0 : 1);
	}
};
$y = $p->GetY() + 7;
foreach (array('Pendapatan' => 6, 'Potongan' => 103) as $jenis => $x) {
	$isi = array();
	foreach ($kolom as $k => $d) if ($d[1] == $jenis) $isi[$d[0]] = $total[$k];
	$kotak($x, $y, $jenis, $isi, $r[$jenis]);
}
$p->SetFillColor(21, 77, 49);
$p->SetTextColor(255, 255, 255);
$p->SetXY(200, $y);
$p->SetFont('helvetica', '', 8);
$p->Cell(91, 8, '  Jumlah yang diterima (Rp)', 0, 0, 'L', 1);
$p->SetXY(200, $y + 8);
$p->SetFont('helvetica', 'B', 16);
$p->Cell(91, 12, PDFLaporan::angka($total['jumlah']) . ' ', 0, 0, 'R', 1);

$p->Output('rekap_daftar_upah_' . date('Ymd_Hi') . '.pdf', 'I');
