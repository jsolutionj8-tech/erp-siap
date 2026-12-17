<?php
/**
 * Slip gaji, slip tunjangan & potongan lain, slip bonus/THR (PDF). Dua slip per lembar A4, dipisah garis potong.
 * Data: $baris (lihat laporan_payroll_model->isi_slip), $judul, $tanggal, $nama_pt, $dicetak_oleh.
 */
$terbilang = function ($n) use (&$terbilang) {
	$n = (int) $n;
	$satuan = array('', 'satu', 'dua', 'tiga', 'empat', 'lima', 'enam', 'tujuh', 'delapan', 'sembilan', 'sepuluh', 'sebelas');
	if ($n < 12) return $satuan[$n];
	if ($n < 20) return $satuan[$n - 10] . ' belas';
	if ($n < 100) return $satuan[intdiv($n, 10)] . ' puluh ' . $terbilang($n % 10);
	if ($n < 200) return 'seratus ' . $terbilang($n - 100);
	if ($n < 1000) return $satuan[intdiv($n, 100)] . ' ratus ' . $terbilang($n % 100);
	if ($n < 2000) return 'seribu ' . $terbilang($n - 1000);
	if ($n < 1000000) return $terbilang(intdiv($n, 1000)) . ' ribu ' . $terbilang($n % 1000);
	if ($n < 1000000000) return $terbilang(intdiv($n, 1000000)) . ' juta ' . $terbilang($n % 1000000);
	return $terbilang(intdiv($n, 1000000000)) . ' miliar ' . $terbilang($n % 1000000000);
};

$p = new PDFSlip();
$p->SetTitle($judul);

$teks = function ($x, $y, $w, $isi, $rata = 'L', $gaya = '', $ukuran = 8, $warna = array(31, 42, 36)) use ($p) {
	$p->SetFont('helvetica', $gaya, $ukuran);
	$p->SetTextColor($warna[0], $warna[1], $warna[2]);
	$p->SetXY($x, $y);
	$p->Cell($w, 5, $p->muat($isi, $w), 0, 0, $rata);
};
$redup = array(91, 106, 98);

$slip = function ($s, $atas) use ($p, $teks, $redup, $terbilang, $judul, $tanggal, $nama_pt) {
	// kepala
	$p->siapDrawLogo(12, $atas + 8, 32);
	$teks(29, $atas + 8, 100, isset($s['judul']) ? $s['judul'] : $judul, 'L', 'B', 14, array(21, 77, 49));
	$teks(29, $atas + 14, 110, $nama_pt, 'L', '', 8, $redup);
	$teks(138, $atas + 8, 60, isset($s['tanggal']) ? 'Tanggal' : 'Periode', 'R', '', 7.5, $redup);
	$teks(138, $atas + 13, 60, isset($s['tanggal']) ? $s['tanggal'] : $tanggal, 'R', 'B', 9);
	$p->SetDrawColor(31, 107, 69);
	$p->SetLineWidth(0.5);
	$p->Line(12, $atas + 22, 198, $atas + 22);
	$p->SetLineWidth(0.1);

	// identitas
	$mandor = $s['nama_mandor'] != '' ? $s['nama_mandor'] . ' (' . $s['mandor'] . ')' : ($s['mandor'] != '' ? $s['mandor'] : '-');
	$identitas = array(array('Nama', $s['nama'], 'NPK', $s['npk']), array('Jabatan', $s['jabatan'] != '' ? $s['jabatan'] : '-', 'Mandor', $mandor));
	if (isset($s['hk'])) $identitas[0][] = 'HK';
	foreach ($identitas as $i => $d) {
		$y = $atas + 24 + $i * 5;
		$teks(12, $y, 18, $d[0], 'L', '', 8, $redup);
		$teks(30, $y, 72, $d[1], 'L', 'B', 8);
		$teks(108, $y, 18, $d[2], 'L', '', 8, $redup);
		$teks(126, $y, isset($d[4]) ? 40 : 72, $d[3], 'L', 'B', 8);
		if (isset($d[4])) $teks(166, $y, 32, $d[4] . ' ' . PDFLaporan::angka($s['hk'], 1), 'R', 'B', 8);
	}

	// pendapatan dan potongan berdampingan; komponen nol tidak ditampilkan
	$nol = function ($n) { return round($n) != 0; };
	$sisi = array(array('Pendapatan', array_filter($s['pendapatan'], $nol), 12), array('Potongan', array_filter($s['potongan'], $nol), 108));
	$n = max(count($sisi[0][1]), count($sisi[1][1]), 4);
	$y0 = $atas + 37;
	$total = array();
	foreach ($sisi as $d) {
		$p->SetFillColor(31, 107, 69);
		$p->Rect($d[2], $y0, 90, 6, 'F');
		$teks($d[2], $y0 + 0.5, 90, $d[0], 'L', 'B', 8, array(255, 255, 255));
		$y = $y0 + 7;
		foreach ($d[1] as $label => $nilai) {
			$teks($d[2], $y, 58, $label);
			$teks($d[2] + 58, $y, 32, PDFLaporan::angka($nilai), 'R');
			$y += 5;
		}
		if (count($d[1]) == 0) $teks($d[2], $y, 90, 'Tidak ada', 'L', '', 8, $redup);
		$yt = $y0 + 8 + $n * 5;
		$p->SetFillColor(231, 243, 236);
		$p->Rect($d[2], $yt, 90, 6, 'F');
		$total[] = array_sum($s[strtolower($d[0])]);
		$teks($d[2], $yt + 0.5, 50, 'Total ' . strtolower($d[0]), 'L', 'B');
		$teks($d[2] + 50, $yt + 0.5, 40, PDFLaporan::angka(end($total)), 'R', 'B');
	}

	// yang diterima
	$bersih = round($total[0] - $total[1]);
	$y = $y0 + 17 + $n * 5;
	$p->SetFillColor(21, 77, 49);
	$p->Rect(12, $y, 186, 9, 'F');
	$teks(13, $y + 2, 80, 'Jumlah diterima', 'L', 'B', 9, array(255, 255, 255));
	$teks(107, $y + 2, 90, 'Rp ' . PDFLaporan::angka($bersih), 'R', 'B', 13, array(255, 255, 255));
	$kata = ucfirst(trim(preg_replace('/\s+/', ' ', ($bersih < 0 ? 'minus ' : '') . ($bersih == 0 ? 'nol' : $terbilang(abs($bersih))) . ' rupiah')));
	$p->SetFont('helvetica', '', 8);
	$p->SetTextColor(31, 42, 36);
	$p->SetXY(12, $y + 10.5);
	$p->MultiCell(186, 3.8, 'Terbilang: ' . $kata, 0, 'L');
	if ($s['catatan'] != '') {
		$p->SetFont('helvetica', '', 7);
		$p->SetTextColor($redup[0], $redup[1], $redup[2]);
		$p->SetXY(12, $p->GetY() + 0.5);
		$p->MultiCell(186, 3.4, $s['catatan'], 0, 'L');
	}

	// tanda tangan di bagian bawah slip
	$y = $atas + 124;
	foreach (array(array(12, 'Dibuat oleh'), array(138, 'Diterima oleh')) as $i => $d) {
		$teks($d[0], $y, 60, $d[1], 'C', '', 8, $redup);
		$p->SetDrawColor(190, 203, 196);
		$p->Line($d[0] + 8, $y + 16, $d[0] + 52, $y + 16);
		$teks($d[0], $y + 16, 60, $i ? $s['nama'] : 'Kerani', 'C', '', 8);
	}
};

foreach (array_values($baris) as $i => $s) {
	if ($i % 2 == 0) $p->AddPage('P');
	$slip($s, $i % 2 ? 148.5 : 0);
	if ($i % 2 == 0) {
		$p->SetDrawColor(190, 203, 196);
		for ($x = 4; $x < 206; $x += 4) $p->Line($x, 148.5, $x + 2, 148.5); // garis potong
	}
}

$p->Output(trim(preg_replace('/[^a-z]+/', '_', strtolower($judul)), '_') . '_' . date('Ymd_Hi') . '.pdf', 'I');
