<?php
/**
 * Rincian aktivitas harian per karyawan (PDF), dikelompokkan per kemandoran.
 * Data: $baris (laporan_payroll_model->baris_upah_detail), $judul, $filter, $dicetak_oleh.
 */
$info = array();
foreach ($filter as $label => $isi) $info[] = $label . ': ' . $isi;
$angka = function ($n, $d = 0) { return PDFLaporan::angka($n, $d); };
$qty = function ($n) { return PDFLaporan::angka($n, $n == round($n) ? 0 : 2); };

$p = new PDFLaporan();
$p->SetTitle($judul);
$p->judul = $judul;
$p->info = implode('  |  ', $info);
$p->dicetakOleh = $dicetak_oleh;
$p->ukuran = 6.5;
$p->kol = array(array('No', 8, 'C'), array('Tanggal', 16, 'C'), array('Blok', 16, 'L'), array('Kode', 15, 'L'), array('Pekerjaan', 47, 'L'),
	array('HK', 9, 'R'), array('Nilai HK', 17, 'R'), array('Hasil', 20, 'R'), array('Premi', 15, 'R'), array('T. Jabatan', 14, 'R'),
	array('Puding+Mkn', 16, 'R'), array('Lembur', 15, 'R'), array('Pinalti', 13, 'R'), array('Jumlah', 18, 'R'), array('SKB / Barang', 46, 'L'));

$jumlahkan = array('hk', 'nilai_hk', 'premi', 't_jabatan', 'puding', 'lembur', 'pinalti', 'jumlah', 'transport', 'bpjs');
$nol = array_fill_keys($jumlahkan, 0.0);
$total = $nol;
$orang = array();
$grup = array(); // mandor => karyawan => baris
foreach ($baris as $b) {
	$grup[$b['kode_pt'] . '|' . $b['mandor']][$b['npk']][] = $b;
	foreach ($jumlahkan as $k) $total[$k] += $b[$k];
	$orang[$b['npk']] = true;
}
// transport dan BPJS bersifat bulanan: masuk di baris jumlah, bukan di tiap hari
$ringkas = function ($label, $t, $tinggi, $latar) use ($p, $angka) {
	$catatan = array();
	if ($t['transport'] != 0) $catatan[] = '+ Transport ' . $angka($t['transport']);
	if ($t['bpjs'] != 0) $catatan[] = '- BPJS ' . $angka($t['bpjs']);
	$p->baris(array('', '', '', '', $label, $angka($t['hk'], 1), $angka($t['nilai_hk']), '', $angka($t['premi']), $angka($t['t_jabatan']),
		$angka($t['puding']), $angka($t['lembur']), $angka($t['pinalti']), $angka($t['jumlah'] + $t['transport'] - $t['bpjs']), implode(' ', $catatan)), $tinggi, 'B', $latar);
};

foreach ($grup as $karyawan) {
	$satu = reset($karyawan);
	$satu = $satu[0];
	$nama = 'Kemandoran: ' . ($satu['nama_mandor'] != '' ? $satu['nama_mandor'] : 'tanpa nama') . ' (' . ($satu['mandor'] != '' ? $satu['mandor'] : '-') . ')';
	$p->grup = '';
	$p->AddPage('L');
	$p->barisGrup($nama, count($karyawan) . ' orang ');
	$p->grup = $nama;
	$tm = $nol;
	foreach ($karyawan as $npk => $hari) {
		$p->ruang(15);
		$p->SetFont('helvetica', 'B', 7);
		$p->SetTextColor(21, 77, 49);
		$p->SetX(6);
		$p->Cell(285, 5.5, $p->enc($npk . '  -  ' . ($hari[0]['nama'] != '' ? $hari[0]['nama'] : 'tanpa nama')), 0, 0, 'L');
		$p->SetXY(6, $p->GetY() + 5.5);
		$tk = $nol;
		foreach ($hari as $i => $b) {
			$p->ruang(4.6);
			$barang = $b['nama_barang'] != '' ? $b['nama_barang'] : $b['barcode'];
			if ($barang != '') $barang .= ' (' . $qty($b['qty_barang']) . ')';
			$hasil = $b['fisik'] != 0 ? $qty($b['fisik']) . ' ' . trim($b['satuan'], '- ') : '';
			$p->baris(array($i + 1, $b['tanggal'], $b['blok'], $b['kode_aktivitas'], $b['pekerjaan'], $angka($b['hk'], 1), $angka($b['nilai_hk']), $hasil,
				$angka($b['premi']), $angka($b['t_jabatan']), $angka($b['puding']), $angka($b['lembur']), $angka($b['pinalti']), $angka($b['jumlah']),
				trim($b['no_skb'] . ' ' . $barang)), 4.6, '', $i % 2 ? array(247, 249, 248) : null);
			foreach ($jumlahkan as $k) $tk[$k] += $b[$k];
		}
		$p->ruang(5);
		$p->garis(190, 203, 196);
		$ringkas('Jumlah', $tk, 5, null);
		foreach ($jumlahkan as $k) $tm[$k] += $tk[$k];
	}
	$p->ruang(6.5);
	$ringkas('Total kemandoran', $tm, 6.5, array(231, 243, 236));
}

$p->grup = '';
$p->ruang(11);
$p->SetXY(6, $p->GetY() + 4);
$ringkas('Total ' . count($orang) . ' orang', $total, 7, array(207, 230, 217));

$p->Output('rincian_upah_' . date('Ymd_Hi') . '.pdf', 'I');
