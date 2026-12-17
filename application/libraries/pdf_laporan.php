<?php
/**
 * PDF laporan A4 landscape bergaya ERP-SIAP: kepala, judul kolom berulang, baris grup, footer.
 * Muat dengan require_once setelah $this->load->library('fpdf').
 */
class PDFLaporan extends PDF
{
	const KIRI = 6;
	const LEBAR = 285;
	const BAWAH = 197;

	var $judul = '';
	var $info = '';
	var $dicetakOleh = '';
	var $kol = array();       // array(array(judul, lebar mm, perataan), ...); total lebar 285
	var $kelompok = array();  // baris judul atas: array(array(teks, lebar), ...)
	var $grup = '';
	var $ukuran = 7;

	function __construct()
	{
		// berkas font/helvetica*.php memakai format FPDF baru, jadi lebar hurufnya didaftarkan manual
		global $fpdf_charwidths;
		foreach (array('' => 'helvetica', 'B' => 'helveticab') as $gaya => $berkas) {
			include FCPATH . 'font/' . $berkas . '.php';
			$fpdf_charwidths['helvetica' . $gaya] = $cw;
		}
		parent::__construct('L', 'mm', 'A4');
		$this->SetAuthor('ERP-SIAP');
		$this->SetMargins(self::KIRI, 25, self::KIRI, 8);
		$this->SetAutoPageBreak(false);
	}

	static function angka($n, $desimal = 0)
	{
		$s = number_format((float) $n, $desimal, ',', '.');
		return $s === '-0' ? '0' : $s;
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
		$this->siapDrawLogo(self::KIRI, 5, 38);
		$this->SetTextColor(21, 77, 49);
		$this->SetFont('helvetica', 'B', 14);
		$this->SetXY(26, 6);
		$this->Cell(190, 6, $this->enc($this->judul), 0, 0, 'L');
		$this->SetTextColor(91, 106, 98);
		$this->SetFont('helvetica', '', 7.5);
		$this->SetXY(26, 12.5);
		$this->MultiCell(195, 3.6, $this->enc($this->info), 0, 'L');
		$this->SetXY(221, 7);
		$this->Cell(70, 4, 'Dicetak: ' . date('d/m/Y H:i'), 0, 0, 'R');
		$this->SetXY(221, 11);
		$this->Cell(70, 4, $this->enc('Oleh: ' . $this->dicetakOleh), 0, 0, 'R');
		$this->SetDrawColor(31, 107, 69);
		$this->SetLineWidth(0.5);
		$this->Line(6, 22, 291, 22);
		$this->SetLineWidth(0.1);
		$this->SetXY(6, 25);
		if (count($this->kol)) $this->judulKolom();
	}

	function judulKolom()
	{
		$this->SetTextColor(255, 255, 255);
		$this->SetFont('helvetica', 'B', 7);
		if (count($this->kelompok)) {
			$this->SetFillColor(21, 77, 49);
			foreach ($this->kelompok as $k) $this->Cell($k[1], 5, $k[0], 0, 0, 'C', 1);
			$this->SetXY(self::KIRI, $this->GetY() + 5);
		}
		$this->SetFillColor(31, 107, 69);
		foreach ($this->kol as $k) $this->Cell($k[1], 6, $k[0], 0, 0, $k[2], 1);
		$this->SetXY(self::KIRI, $this->GetY() + 6);
		if ($this->grup !== '') $this->barisGrup($this->grup . ' (lanjutan)');
	}

	function barisGrup($teks, $kanan = '', $tinggi = 6)
	{
		$this->SetFillColor(231, 243, 236);
		$this->SetTextColor(21, 77, 49);
		$this->SetFont('helvetica', 'B', 7.5);
		$this->SetX(self::KIRI);
		$this->Cell(205, $tinggi, $this->muat($teks, 205), 0, 0, 'L', 1);
		$this->Cell(80, $tinggi, $kanan, 0, 0, 'R', 1);
		$this->SetXY(self::KIRI, $this->GetY() + $tinggi);
	}

	/** Satu baris tabel. $gaya: '' biasa, 'B' tebal; $latar: null atau array(r,g,b). */
	function baris($isi, $tinggi = 5, $gaya = '', $latar = null)
	{
		$this->SetFont('helvetica', $gaya, $this->ukuran);
		$this->SetTextColor(31, 42, 36);
		if ($latar) $this->SetFillColor($latar[0], $latar[1], $latar[2]);
		$this->SetX(self::KIRI);
		foreach ($this->kol as $i => $k) {
			$this->Cell($k[1], $tinggi, $this->muat($isi[$i], $k[1]), 0, 0, $k[2], $latar ? 1 : 0);
		}
		$this->SetXY(self::KIRI, $this->GetY() + $tinggi);
	}

	function garis($r = 223, $g = 230, $b = 226)
	{
		$this->SetDrawColor($r, $g, $b);
		$this->Line(self::KIRI, $this->GetY(), self::KIRI + self::LEBAR, $this->GetY());
	}

	function ruang($tinggi)
	{
		if ($this->GetY() + $tinggi > self::BAWAH) $this->AddPage('L');
	}

	/** Kotak tanda tangan daftar upah, tinggi 29 mm termasuk jarak. */
	function tandaTangan($bulanan)
	{
		$this->SetXY(self::KIRI, $this->GetY() + 4);
		$this->SetDrawColor(190, 203, 196);
		$this->SetTextColor(31, 42, 36);
		$this->SetFillColor(231, 243, 236);
		$this->SetFont('helvetica', 'B', 7);
		foreach (array(array('Diketahui', 47.5), array('Disetujui', 142.5), array('Diperiksa Oleh', 47.5), array('Dibuat Oleh', 47.5)) as $a) {
			$this->Cell($a[1], 5, $a[0], 1, 0, 'C', 1);
		}
		$this->SetXY(self::KIRI, $this->GetY() + 5);
		for ($i = 0; $i < 6; $i++) $this->Cell(47.5, 15, '', 1, 0);
		$this->SetXY(self::KIRI, $this->GetY() + 15);
		$this->SetFont('helvetica', '', 7);
		foreach (array('Project Manager', 'KTU', 'SPI', 'Ka. Kebun / Teknik', $bulanan ? 'Ka. Afdeling' : 'Ast. Afdeling', 'Kerani') as $t) {
			$this->Cell(47.5, 5, $t, 1, 0, 'C');
		}
	}

	function Footer()
	{
		$this->SetDrawColor(223, 230, 226);
		$this->Line(6, 200, 291, 200);
		$this->SetTextColor(91, 106, 98);
		$this->SetFont('helvetica', '', 7);
		$this->SetXY(6, 201);
		$this->Cell(140, 4, $this->enc('ERP-SIAP  |  ' . $this->judul), 0, 0, 'L');
		$this->SetXY(151, 201);
		$this->Cell(140, 4, 'Halaman ' . $this->PageNo() . ' / {nb}', 0, 0, 'R');
	}
}

/** Slip A4 tegak, dua slip per halaman; seluruh isi digambar oleh view. */
class PDFSlip extends PDFLaporan
{
	function Header()
	{
	}

	function Footer()
	{
	}
}
