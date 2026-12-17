<?php
/**
 * Aktivitas per BAHK (PDF): dikelompokkan per afdeling; bila $rinci, tiap aktivitas diikuti bloknya.
 * Data: $baris dan $kolom dari laporan_payroll_model->aktivitas_bahk, $rinci, $judul, $filter, $dicetak_oleh.
 */
$info = array();
foreach ($filter as $label => $isi) $info[] = $label . ': ' . $isi;
$p = new PDFLaporan();
$p->SetTitle($judul);
$p->judul = $judul;
$p->info = implode('  |  ', $info);
$p->dicetakOleh = $dicetak_oleh;

$depan = PDFLaporan::LEBAR;
foreach ($kolom as $d) $depan -= $d[1];
$adaSatuan = $rinci;
$p->kol = array(array('No', 8, 'C'), array('Kode', 19, 'C'), array($rinci ? 'Pekerjaan / Blok' : 'Pekerjaan', $depan - 27 - ($adaSatuan ? 12 : 0), 'L'));
if ($adaSatuan) $p->kol[] = array('Sat.', 12, 'C');
$kel = array('' => $depan);
foreach ($kolom as $d) {
	$p->kol[] = array($d[0], $d[1], 'R');
	$kel[$d[3]] = (isset($kel[$d[3]]) ? $kel[$d[3]] : 0) + $d[1];
}
if (count($kel) > 1) foreach ($kel as $nama => $w) $p->kelompok[] = array($nama, $w);

$nol = array_fill_keys(array_keys($kolom), 0.0);
$afdeling = array();
foreach ($baris as $b) {
	$a = $b['afdeling'];
	$k = $b['kode'] . '|' . $b['pekerjaan'];
	if (!isset($afdeling[$a])) $afdeling[$a] = array('total' => $nol, 'aktivitas' => array());
	if (!isset($afdeling[$a]['aktivitas'][$k])) $afdeling[$a]['aktivitas'][$k] = array('total' => $nol, 'blok' => array());
	foreach ($nol as $n => $x) {
		$afdeling[$a]['aktivitas'][$k]['total'][$n] += $b[$n];
		$afdeling[$a]['total'][$n] += $b[$n];
	}
	$afdeling[$a]['aktivitas'][$k]['blok'][] = $b;
}
$isi = function ($no, $kode, $nama, $satuan, $nilai) use ($kolom, $adaSatuan) {
	$r = array($no, $kode, $nama);
	if ($adaSatuan) $r[] = $satuan;
	foreach ($kolom as $k => $d) $r[] = PDFLaporan::angka($nilai[$k], $d[2]);
	return $r;
};

$p->AddPage('L');
$total = $nol;
foreach ($afdeling as $kode => $a) {
	$nama = 'Afdeling / Lokasi ' . ($kode !== '' ? $kode : '-');
	$p->grup = '';
	$p->ruang(20);
	$p->barisGrup($nama, count($a['aktivitas']) . ' aktivitas ');
	$p->grup = $nama;
	$no = 0;
	foreach ($a['aktivitas'] as $k) {
		$b = $k['blok'][0];
		$p->ruang($rinci ? 10.5 : 5.5);
		$p->baris($isi(++$no, $b['kode'], $b['pekerjaan'], '', $k['total']), 5.5, $rinci ? 'B' : '', $rinci ? array(247, 249, 248) : null);
		if ($rinci) {
			foreach ($k['blok'] as $b) {
				$p->ruang(5);
				$p->baris($isi('', '', '    ' . $b['blok'], $b['satuan'], $b), 5);
			}
		}
		$p->garis();
	}
	$p->ruang($a === end($afdeling) ? 15 : 6); // total keseluruhan tidak sendirian di halaman baru
	$p->baris($isi('', '', 'Total ' . $nama, '', $a['total']), 6, 'B', array(231, 243, 236));
	$p->SetXY(6, $p->GetY() + 2);
	foreach ($total as $n => $x) $total[$n] += $a['total'][$n];
}
$p->grup = '';
$p->ruang(7);
$p->baris($isi('', '', 'Total keseluruhan', '', $total), 7, 'B', array(205, 229, 215));
$p->Output('aktivitas_bahk_' . date('Ymd_Hi') . '.pdf', 'I');
