<?php
/**
 * Daftar Master Biodata (PDF, landscape).
 * Dikelompokkan per PT lalu departemen, satu baris per orang.
 * Data: $result, $filter, $dicetak_oleh (lihat payroll->_laporan_master_biodata).
 */
class PDFDaftarBiodata extends PDF
{
	// judul, lebar (mm), perataan
	var $kol = array(
		array('No', 9, 'C'), array('NPK', 20, 'C'), array('Nama', 43, 'L'), array('L/P', 9, 'C'),
		array('Tempat, Tgl. Lahir', 38, 'L'), array('No. KTP', 28, 'C'), array('No. HP', 24, 'L'),
		array('Jabatan', 38, 'L'), array('Lokasi', 26, 'L'), array('Status', 16, 'C'),
		array('Tgl. Masuk', 19, 'C'), array('Ket.', 15, 'C'),
	);
	var $infoFilter = '';
	var $dicetakOleh = '';
	var $grup = '';
	var $adaTabel = true;

	function __construct($orientation = 'L', $unit = 'mm', $format = 'A4')
	{
		// berkas font/helvetica*.php memakai format FPDF baru, jadi lebar hurufnya didaftarkan manual
		global $fpdf_charwidths;
		foreach (array('' => 'helvetica', 'B' => 'helveticab') as $gaya => $berkas) {
			include FCPATH . 'font/' . $berkas . '.php';
			$fpdf_charwidths['helvetica' . $gaya] = $cw;
		}
		parent::__construct($orientation, $unit, $format);
	}

	function enc($s)
	{
		$s = preg_replace('/\s+/', ' ', trim($s));
		$out = @iconv('UTF-8', 'windows-1252//TRANSLIT', $s);
		return $out === false ? $s : $out;
	}

	/** Teks dipotong supaya tidak keluar dari kolom. */
	function muat($s, $w)
	{
		$s = $this->enc($s);
		if ($this->GetStringWidth($s) <= $w - 2) return $s;
		while ($s !== '' && $this->GetStringWidth($s . '..') > $w - 2) $s = substr($s, 0, -1);
		return rtrim($s) . '..';
	}

	function Header()
	{
		$this->siapDrawLogo(6, 5, 38);
		$this->SetTextColor(21, 77, 49);
		$this->SetFont('helvetica', 'B', 14);
		$this->SetXY(26, 6);
		$this->Cell(150, 6, 'Daftar Master Biodata', 0, 0, 'L');
		$this->SetTextColor(100, 115, 107);
		$this->SetFont('helvetica', '', 7.5);
		$this->SetXY(26, 12.5);
		$this->MultiCell(190, 3.6, $this->enc($this->infoFilter), 0, 'L');
		$this->SetXY(221, 7);
		$this->Cell(70, 4, 'Dicetak: ' . date('d/m/Y H:i'), 0, 0, 'R');
		$this->SetXY(221, 11);
		$this->Cell(70, 4, $this->enc('Oleh: ' . $this->dicetakOleh), 0, 0, 'R');
		$this->SetDrawColor(31, 107, 69);
		$this->SetLineWidth(0.5);
		$this->Line(6, 22, 291, 22);
		$this->SetLineWidth(0.1);
		$this->SetXY(6, 25);
		if ($this->adaTabel) $this->judulKolom();
	}

	function judulKolom()
	{
		$this->SetFillColor(31, 107, 69);
		$this->SetTextColor(255, 255, 255);
		$this->SetFont('helvetica', 'B', 7.5);
		$this->SetX(6);
		foreach ($this->kol as $k) $this->Cell($k[1], 7, $k[0], 0, 0, $k[2], 1);
		$this->SetXY(6, $this->GetY() + 7);
		if ($this->grup !== '') $this->barisGrup($this->grup . ' (lanjutan)');
	}

	function barisGrup($teks, $kanan = '')
	{
		$this->SetFillColor(231, 243, 236);
		$this->SetTextColor(21, 77, 49);
		$this->SetFont('helvetica', 'B', 7.5);
		$this->SetX(6);
		$this->Cell(225, 6, $this->muat($teks, 225), 0, 0, 'L', 1);
		$this->Cell(60, 6, $kanan, 0, 0, 'R', 1);
		$this->SetXY(6, $this->GetY() + 6);
	}

	function ruang($tinggi)
	{
		if ($this->GetY() + $tinggi > 196) $this->AddPage('L');
	}

	function Footer()
	{
		$this->SetDrawColor(223, 230, 226);
		$this->Line(6, 200, 291, 200);
		$this->SetTextColor(100, 115, 107);
		$this->SetFont('helvetica', '', 7);
		$this->SetXY(6, 201);
		$this->Cell(140, 4, 'ERP-SIAP  |  Laporan Master Biodata', 0, 0, 'L');
		$this->SetXY(151, 201);
		$this->Cell(140, 4, 'Halaman ' . $this->PageNo() . ' / {nb}', 0, 0, 'R');
	}
}

$angka = function ($n) { return number_format($n, 0, ',', '.'); };
$info = array();
foreach ($filter as $label => $isi) $info[] = $label . ': ' . $isi;

$p = new PDFDaftarBiodata('L', 'mm', 'A4');
$p->SetTitle('Daftar Master Biodata');
$p->SetAuthor('ERP-SIAP');
$p->infoFilter = count($info) ? implode('  |  ', $info) : 'Semua data sesuai hak akses PT';
$p->dicetakOleh = $dicetak_oleh;
$p->adaTabel = count($result) > 0;
$p->SetMargins(6, 25, 6, 8);
$p->SetAutoPageBreak(false);
$p->AddPage('L');

if (count($result) == 0) {
	$p->SetTextColor(31, 42, 36);
	$p->SetFont('helvetica', 'B', 12);
	$p->SetXY(6, 70);
	$p->Cell(285, 8, 'Tidak ada data biodata yang cocok', 0, 0, 'C');
	$p->SetFont('helvetica', '', 9);
	$p->SetXY(6, 78);
	$p->Cell(285, 6, 'Ubah atau kosongkan sebagian filter, lalu cetak kembali.', 0, 0, 'C');
} else {
	$namaGrup = function ($r) {
		$pt = trim($r['kode_pt']) != '' ? trim($r['kode_pt']) . ' - ' . trim($r['nama_pt']) : 'Tanpa PT';
		$dep = trim($r['nama_departemen']);
		return $pt . '   /   ' . ($dep != '' ? $dep : 'Tanpa departemen');
	};
	$jumlah = array();
	$total = array('aktif' => 0, 'L' => 0, 'P' => 0);
	foreach ($result as $r) {
		$g = $namaGrup($r);
		$jumlah[$g] = isset($jumlah[$g]) ? $jumlah[$g] + 1 : 1;
		if ($r['status_aktif'] == 'Aktif') $total['aktif']++;
		if (stripos($r['jenis_kelamin'], 'laki') === 0) $total['L']++;
		elseif (stripos($r['jenis_kelamin'], 'perempuan') === 0) $total['P']++;
	}

	$no = 0;
	$grup = null;
	foreach ($result as $r) {
		$g = $namaGrup($r);
		if ($g !== $grup) {
			$p->grup = '';
			$p->ruang(12);
			$p->barisGrup($g, $angka($jumlah[$g]) . ' orang ');
			$p->grup = $grup = $g;
			$baris = 0;
		}
		$p->ruang(5);
		$no++;
		$jk = strtoupper(substr(trim($r['jenis_kelamin']), 0, 1));
		$p->SetFont('helvetica', '', 7);
		$lahir = trim($r['tempat_lahir']);
		if ($r['tgl_lahir'] != '') { // yang dipotong tempatnya, bukan tanggalnya
			$lahir = $lahir == '' ? $r['tgl_lahir'] : $p->muat($lahir, $p->kol[4][1] - $p->GetStringWidth(', ' . $r['tgl_lahir']) - 0.2) . ', ' . $r['tgl_lahir'];
		}
		$isi = array($angka($no), $r['npk'], $r['nama'], $jk, $lahir, $r['no_ktp'], $r['hp'], $r['nama_jabatan'],
			$r['nama_lokasi'], $r['status_karyawan'], $r['tgl_masuk'], $r['status_aktif']);
		$p->SetTextColor(31, 42, 36);
		$p->SetFillColor(247, 249, 248);
		$p->SetX(6);
		foreach ($p->kol as $i => $k) {
			if ($i == 11 && $r['status_aktif'] == 'Keluar') $p->SetTextColor(180, 35, 24);
			$p->Cell($k[1], 5, $p->muat($isi[$i], $k[1]), 0, 0, $k[2], $baris % 2);
		}
		$p->SetXY(6, $p->GetY() + 5);
		$baris++;
	}

	$p->grup = '';
	$p->ruang(12);
	$n = count($result);
	$p->SetXY(6, $p->GetY() + 2);
	$p->barisGrup('Total ' . $angka($n) . ' orang', 'Aktif ' . $angka($total['aktif']) . '  |  Keluar ' . $angka($n - $total['aktif'])
		. '  |  L ' . $angka($total['L']) . '  |  P ' . $angka($total['P']) . ' ');
}

$p->Output('daftar_master_biodata_' . date('Ymd_Hi') . '.pdf', 'I');
